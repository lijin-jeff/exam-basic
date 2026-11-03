<?php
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

namespace app\tenantapi\logic\exam;


use app\common\model\exam\TenantUserIntegralLog;
use app\common\logic\BaseLogic;
use app\common\logic\user\MessageService;
use app\common\model\user\User;
use think\facade\Db;


/**
 * integral逻辑
 * Class TenantUserIntegralLogLogic
 * @package app\tenantapi\logic\exam
 */
class TenantUserIntegralLogLogic extends BaseLogic
{


    /**
     * @notes 添加integral
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            $userId = (int)($params['user_id'] ?? 0);
            $changeAmount = (float)($params['change_amount'] ?? 0);
            if ($userId <= 0 || $changeAmount <= 0) {
                Db::rollback();
                self::setError('积分变动数量必须大于 0');
                return false;
            }
            $isInc = (int)($params['action'] ?? 1) === 1;

            // 锁用户行后同步账户积分：此前只写流水不改 user.integral，后台“加积分”实际不生效
            $user = User::where('id', $userId)->lock(true)->findOrEmpty();
            if ($user->isEmpty()) {
                Db::rollback();
                self::setError('用户不存在');
                return false;
            }
            $current = (float)$user->integral;
            if (!$isInc && $current < $changeAmount) {
                Db::rollback();
                self::setError('用户当前积分不足，无法扣减');
                return false;
            }
            $balanceAfter = $isInc ? $current + $changeAmount : $current - $changeAmount;
            $user->integral = $balanceAfter;
            if (!$user->save()) {
                Db::rollback();
                self::setError('更新用户积分失败');
                return false;
            }

            TenantUserIntegralLog::create([
                'tenant_id' => $params['tenant_id'],
                'user_id' => $userId,
                'action' => (int)($params['action'] ?? 1),
                'change_amount' => $changeAmount,
                'balance_after' => $balanceAfter,
                'remark' => $params['remark'] ?? '',
                'extra' => $params['extra'] ?? null,
                'title' => $params['title'],
                'change_type' => $params['change_type'],
                'action_type' => $params['action_type'],
            ]);

            // 管理员调整积分 → 通知用户
            try {
                MessageService::createMessage(
                    $userId,
                    \app\common\model\user\UserMessage::TYPE_SYSTEM,
                    $isInc ? '积分到账' : '积分变动',
                    '管理员为您' . ($isInc ? '增加' : '扣减') . '了 ' . $changeAmount . ' 积分' .
                        (!empty($params['remark']) ? '，备注：' . mb_substr($params['remark'], 0, 50) : ''),
                    [
                        'change_amount' => $changeAmount,
                        'remark'        => $params['remark'] ?? '',
                        'source'        => 'admin_adjust',
                    ],
                    $isInc ? 'integral_admin_inc' : 'integral_admin_dec'
                );
            } catch (\Throwable $e) {
                \think\facade\Log::warning('管理员积分调整通知写入失败: ' . $e->getMessage());
            }

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑integral
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            $log = TenantUserIntegralLog::where('id', $params['id'])->lock(true)->findOrEmpty();
            if ($log->isEmpty()) {
                Db::rollback();
                self::setError('积分记录不存在');
                return false;
            }
            // 用户/方向/数量决定了账户余额，允许修改会让流水与 user.integral 对不上：
            // 需要更正时先删除（删除会同步冲正余额）再重新添加
            if ((int)$params['user_id'] !== (int)$log->user_id
                || (int)$params['action'] !== (int)$log->action
                || abs((float)$params['change_amount'] - (float)$log->change_amount) > 0.0001) {
                Db::rollback();
                self::setError('不支持修改积分记录的用户、方向或数量，请删除后重新添加');
                return false;
            }
            TenantUserIntegralLog::where([
                ['id', '=', $log->id],
                ['tenant_id', '=', $log->tenant_id],
            ])->update([
                'remark' => $params['remark'] ?? '',
                'extra' => $params['extra'] ?? null,
                'title' => $params['title'],
                'change_type' => $params['change_type'],
                'action_type' => $params['action_type'],
            ]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除积分流水：同时冲正账户积分，避免流水与余额不一致
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public static function delete(array $params): bool
    {
        Db::startTrans();
        try {
            $log = TenantUserIntegralLog::where('id', $params['id'])->lock(true)->findOrEmpty();
            if ($log->isEmpty()) {
                Db::rollback();
                self::setError('积分记录不存在');
                return false;
            }
            $user = User::where('id', $log->user_id)->lock(true)->findOrEmpty();
            if ($user->isEmpty()) {
                Db::rollback();
                self::setError('用户不存在');
                return false;
            }
            $amount = (float)$log->change_amount;
            $isInc = (int)$log->action === 1;
            $current = (float)$user->integral;
            // 删除“增加”记录要扣回，删除“扣减”记录要补回
            $after = $isInc ? $current - $amount : $current + $amount;
            if ($after < 0) {
                Db::rollback();
                self::setError('用户当前积分不足以冲正该记录');
                return false;
            }
            $user->integral = $after;
            if (!$user->save()) {
                Db::rollback();
                self::setError('冲正用户积分失败');
                return false;
            }
            $log->delete();

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 获取integral详情
     * @param $params
     * @return array
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public static function detail(array $params): array
    {
        return TenantUserIntegralLog::findOrEmpty($params['id'])->toArray();
    }
}