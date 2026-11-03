<?php
declare(strict_types=1);
/**
 * This file is part of exam-basic.
 *
 * (c) exam-basic Contributors
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

namespace app\api\logic;

use app\common\enum\IntegralEnum;
use app\common\logic\BaseLogic;
use app\common\model\user\User;
use app\common\model\exam\TenantIntegralSettings;
use app\common\model\exam\TenantUserIntegralLog;
use think\facade\Cache;
use think\facade\Db;
use think\facade\Log;

class IntegralLogic extends BaseLogic
{
    // 缓存前缀
    protected const CACHE_PREFIX = 'integral_';
    // 缓存时间（秒）
    protected const CACHE_TIME = 3600;
    // 积分明细缓存版本号存活时间（秒），需长于 CACHE_TIME
    protected const LIST_VERSION_TIME = 86400;
    
    /**
     * 增加用户积分
     * @param int $userId 用户 id
     * @param int $action 动作类型 1-增加 2-减少
     * @param int $integralType 积分类型
     * @param float $integral 积分数量
     * @param string $remark 积分备注
     * @param array $extra 积分扩展
     * @return bool
     */
    public static function addIntegral(int $userId, int $action, int $integralType, float $integral, string $remark = '', array $extra = [], bool $notify = true): bool
    {
        // 数据验证
        if (!in_array($action, [1, 2])) {
            Log::error('积分动作类型错误: ' . $action);
            return false;
        }
        
        if ($integral <= 0) {
            Log::error('积分数量必须大于0: ' . $integral);
            return false;
        }
        
        Db::startTrans();
        try {
            if (!self::applyIntegralChange($userId, $action, $integralType, $integral, $remark, $extra, $notify)) {
                Db::rollback();
                return false;
            }
            Db::commit();
            return true;
        } catch (\Exception $exception) {
            Db::rollback();
            Log::error('操作积分失败: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * 在已开启的事务中执行积分变更（调用方负责 startTrans/commit）
     */
    private static function applyIntegralChange(int $userId, int $action, int $integralType, float $integral, string $remark = '', array $extra = [], bool $notify = true): bool
    {
        // 先锁定用户拿到当前积分，算出变更后余额
        $user = User::where('id', $userId)->lock(true)->findOrFail();
        $beforeIntegral = (float)$user->integral;
        $afterIntegral = $beforeIntegral + ($action == 1 ? $integral : -$integral);

        // 扣减后为负数一律拒绝：业务上积分不允许欠账，且部分环境 integral 列为 UNSIGNED 会直接报错
        if ($afterIntegral < 0) {
            Log::warning('积分余额不足，已拒绝变更', [
                'user_id' => $userId,
                'action' => $action,
                'integral' => $integral,
                'before' => $beforeIntegral,
            ]);
            self::setError('积分不足');
            return false;
        }

        // 创建积分记录（带变更后余额）
        $userIntegralModel = TenantUserIntegralLog::create([
            'tenant_id'     => request()->tenantId,
            'user_id'       => $userId,
            'action'        => $action, // 1-增加积分，2-减少积分
            'change_amount' => $integral,
            'balance_after' => $afterIntegral,
            'change_type'   => $integralType, // 变动类型 (IntegralEnum)
            'action_type'   => 1, // 用户操作（API端全部为用户触发）
            'title'         => IntegralEnum::IntegralTitle($integralType),
            'remark'        => $remark,
            'extra'         => json_encode($extra, JSON_UNESCAPED_UNICODE),
        ]);

        // 更新用户积分
        $user->integral = $afterIntegral;
        if (empty($userIntegralModel->getKey()) || !$user->save()) {
            return false;
        }

        // 登录/注册赠送积分等场景由调用方发更丰富的合并消息，跳过自动通知
        if ($notify) {
            \app\common\logic\user\MessageService::integralChangeNotify(
                $userId,
                $action == 1 ? '增加' : '减少',
                $integral,
                IntegralEnum::IntegralTitle($integralType)
            );
        }

        // 清除缓存
        self::clearUserIntegralCache($userId);
        return true;
    }

    /**
     * 答题积分结算：锁用户行后统计当日已得积分，再按日上限裁剪发放。
     * 锁覆盖“查询当日累计 + 写入流水”全过程，避免并发交卷突破上限。
     * @return array{daily_integral_limit: float, today_integral: float, awarded_integral: float, remaining_integral: float}
     */
    public static function addExamIntegralWithDailyCap(int $userId, float $integral, string $remark = ''): array
    {
        // 日上限直接读库：积分设置缓存没有 TTL，迁移/直改库后仍会读到旧值（0=不限），
        // 会让上限失效；每次答题结算多一次带索引的查询，换取口径实时准确
        $limit = (float)(TenantIntegralSettings::where('tenant_id', '=', (int)request()->tenantId)
            ->value('daily_integral_limit') ?? 50);

        $result = [
            'daily_integral_limit' => $limit,
            'today_integral'       => 0,
            'awarded_integral'     => 0,
            'remaining_integral'   => 0,
        ];

        if ($integral <= 0) {
            // 本卷没算出积分也要回传当日进度，交卷提示才能显示“已获得 x/上限”
            $today = self::todayExamIntegral($userId);
            $result['today_integral'] = $today;
            $result['remaining_integral'] = $limit > 0 ? max(0, $limit - $today) : 0;
            return $result;
        }

        Db::startTrans();
        try {
            // 锁定用户行，串行化同一用户的积分结算
            User::where('id', $userId)->lock(true)->findOrFail();

            $today = self::todayExamIntegral($userId);

            $award = $limit > 0 ? max(0, min($integral, $limit - $today)) : $integral;

            $result['today_integral'] = $today + $award;
            $result['awarded_integral'] = $award;
            $result['remaining_integral'] = $limit > 0 ? max(0, $limit - $today - $award) : 0;

            if ($award > 0 && !self::applyIntegralChange(
                $userId,
                1,
                IntegralEnum::User_EXAMINATION,
                $award,
                $remark
            )) {
                Db::rollback();
                $result['today_integral'] = $today;
                $result['awarded_integral'] = 0;
                $result['remaining_integral'] = $limit > 0 ? max(0, $limit - $today) : 0;
                return $result;
            }

            Db::commit();
        } catch (\Throwable $e) {
            Db::rollback();
            Log::error('答题积分结算失败: ' . $e->getMessage());
            $result['today_integral'] = 0;
            $result['awarded_integral'] = 0;
            $result['remaining_integral'] = 0;
        }

        return $result;
    }

    /**
     * 统计用户当日已通过答题发放的积分（含被日上限裁剪后的实发值）
     */
    private static function todayExamIntegral(int $userId): float
    {
        return (float)TenantUserIntegralLog::query()
            ->where('tenant_id', '=', request()->tenantId)
            ->where('user_id', '=', $userId)
            ->where('action', '=', 1)
            ->where('create_time', '>=', strtotime(date('Y-m-d')))
            ->where('change_type', '=', IntegralEnum::User_EXAMINATION)
            ->sum('change_amount');
    }

    /**
     * 积分明细
     * @param array $params
     * @return array
     */
    public static function integralList(array $params): array
    {
        try {
            // 参数校验
            if (empty($params['user_id'])) {
                throw new \Exception('用户ID不能为空');
            }
            
            $userId = (int)$params['user_id'];
            $pageNo = max(1, (int)($params['page_no'] ?? 1));
            $pageSize = max(1, min(100, (int)($params['page_size'] ?? 20))); // 限制每页最大条数
            $actionType = (int)($params['action'] ?? 0);
            
            // 构建缓存键（v4：键带用户级版本号，积分变动只需递增版本即可让旧明细失效）
            $cacheKey = self::CACHE_PREFIX . 'list_v4_' . self::listVersion($userId) . '_' . $userId . '_' . $actionType . '_' . $pageNo . '_' . $pageSize;
            
            // 尝试从缓存获取
            $cachedData = Cache::get($cacheKey);
            if (!empty($cachedData)) {
                return $cachedData;
            }
            
            // 构建查询（用 DB facade 绕开模型 toArray 可能丢字段）
            $query = Db::name('tenant_user_integral_log')
                ->where('tenant_id', (int)(request()->tenantId ?? 0))
                ->where('user_id', $userId);
            
            // 条件过滤
            if ($actionType > 0) {
                $query->where('action', $actionType);
            }
            
            // 字段选择和分页查询
            $paginate = $query->field([
                'title', 'action_type', 'action', 'change_amount', 'balance_after',
                'change_type', 'remark', 'create_time'
            ])->order('create_time', 'desc')
              ->paginate([
                  'page' => $pageNo, 
                  'list_rows' => $pageSize
              ]);
            
            $items = [];
            foreach ($paginate->items() as $row) {
                $items[] = [
                    'title'          => $row['title'] ?? '',
                    'action_type'    => $row['action_type'] ?? 2,
                    'action'         => $row['action'] ?? 0,
                    'change_amount'  => $row['change_amount'] ?? 0,
                    'balance_after'  => $row['balance_after'] ?? 0,
                    'change_type'    => $row['change_type'] ?? 0,
                    'remark'         => $row['remark'] ?? '',
                    'create_time'    => !empty($row['create_time']) ? date('Y-m-d H:i', (int)$row['create_time']) : '',
                ];
            }
            
            // 构建返回数据
            $result = [
                'lists'     => $items,
                'page_no'   => $paginate->currentPage(),
                'page_size' => $pageSize,
                'count'     => $paginate->total(),
                'extend'    => [
                    'user_integral' => self::userIntegral($userId)
                ]
            ];
            
            // 缓存结果
            Cache::set($cacheKey, $result, self::CACHE_TIME);
            
            return $result;
        } catch (\Exception $e) {
            // 记录错误日志
            Log::error('查询积分明细失败: ' . $e->getMessage());
            $uid = isset($params['user_id']) ? (int)$params['user_id'] : 0;
            return [
                'lists'     => [],
                'page_no'   => max(1, (int)($params['page_no'] ?? 1)),
                'page_size' => max(1, min(100, (int)($params['page_size'] ?? 20))),
                'count'     => 0,
                'extend'    => [
                    'user_integral' => self::userIntegral($uid)
                ]
            ];
        }
    }

    /**
     * 查询用户总结积分
     * @param int $userId
     * @return string
     */
    public static function userIntegral(int $userId): string
    {
        // 构建缓存键
        $cacheKey = self::CACHE_PREFIX . 'user_integral_' . $userId;
        
        // 尝试从缓存获取
        $cachedIntegral = Cache::get($cacheKey);
        if (!empty($cachedIntegral)) {
            return $cachedIntegral;
        }
        
        try {
            $userIntegral = (new User())->where('id', $userId)->value('integral');
            $formattedIntegral = number_format((float)$userIntegral, 2);
            
            // 缓存结果
            Cache::set($cacheKey, $formattedIntegral, self::CACHE_TIME);
            
            return $formattedIntegral;
        } catch (\Exception $e) {
            Log::error('查询用户积分失败: ' . $e->getMessage());
            return '0.00';
        }
    }
    
    /**
     * 积分明细缓存的用户级版本号
     * 明细分页键无法枚举，失效时递增版本号即可让全部旧键不可达（旧键由自身 TTL 回收）
     */
    private static function listVersion(int $userId): int
    {
        $key = self::CACHE_PREFIX . 'list_ver_' . $userId;
        $version = (int)Cache::get($key);
        if ($version > 0) {
            return $version;
        }
        // TTL 必须长于明细缓存，否则版本重置后可能重新命中旧明细
        Cache::set($key, 1, self::LIST_VERSION_TIME);
        return 1;
    }

    /**
     * 清除用户积分相关缓存
     * @param int $userId 用户ID
     * @return void
     */
    public static function clearUserIntegralCache(int $userId): void
    {
        // 清除用户积分缓存（与 userIntegral() 的读键保持一致）
        Cache::delete(self::CACHE_PREFIX . 'user_integral_' . $userId);

        // 清除用户积分明细缓存：递增版本号，让该用户的所有分页键失效
        $key = self::CACHE_PREFIX . 'list_ver_' . $userId;
        Cache::set($key, self::listVersion($userId) + 1, self::LIST_VERSION_TIME);
    }

    /**
     * 从用户表查询用户积分列表（用于积分排行榜）和我的积分
     * @return array
     */
    public static function userIntegralRanking(int $userId): array
    {
        try {
            $userIntegral = (new User())->field([
                'id', 'nickname', 'avatar', 'integral'
            ])->order('integral', 'desc')
            ->limit(100)
            ->select();
            $userIntegral['me'] = (new User())->field([
                'id', 'nickname', 'avatar', 'integral'
            ])->where('id', $userId)->find();
            
            return $userIntegral->toArray();
        } catch (\Exception $e) {
            Log::error('查询用户积分排行榜失败: ' . $e->getMessage());
            return [];
        }
    }
}