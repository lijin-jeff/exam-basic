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
namespace app\api\logic\resource;

use app\common\logic\BaseLogic;
use app\common\model\resource\TenantResource;
use app\common\model\resource\TenantResourceCategory;
use app\common\model\resource\TenantResourceCollect;
use app\api\logic\IntegralLogic;
use app\common\enum\{IntegralEnum};
use app\common\model\exam\TenantExamCategory;
use app\common\model\exam\TenantUserIntegralLog;
use think\facade\Cache;
use think\facade\Db;

class ResourceLogic extends BaseLogic
{
    /**
     * 资源分类树
     * @return array
     */
    public static function categoryList(array $params): array
    {
        $items = TenantResourceCategory::where([
            ["parent_uid", "=", ""],
            ["exam_category_uid", "=", $params['exam_category_uid']]
        ])->with(["children" => function ($query) {
            $query->field(["parent_uid", "uid", "title as label"]);
        }])->field(["parent_uid", "uid", "title as label"])->select()->toArray();
        foreach ($items as $key => $value) {
            $items[$key]["value"] = $value["uid"];
            foreach ($value["children"] as $k => $v) {
                $items[$key]["children"][$k]["value"] = $v["uid"];
                unset($items[$key]["children"][$k]["uid"]);
            }
            unset($items[$key]["uid"]);
        }
        return $items;
    }

    /**
     * 资源列表
     * @param array $params
     * @return array
     */
    public static function resourceList(array $params): array
    {
        $pageNo = (int)(isset($params['page_no']) ? $params['page_no'] : 1);
        $pageSize = (int)(isset($params['page_size']) ? $params['page_size'] : 20);
        $pageSize = min($pageSize, 20);
        //print_r($params);exit;


       try {
        $examCategoryFilter = null;
        if (!empty($params['exam_category_uid'])) {
            $uid = $params['exam_category_uid'];
            $childUids = TenantExamCategory::query()
                ->where('parent_uid', '=', $uid)
                ->whereNull('delete_time')
                ->column('uid');
            $examCategoryFilter = !empty($childUids)
                ? ['in', $childUids]
                : ['=', $uid];
        }
        $items = TenantResource::query()->where([['is_show', '=', 1]])
            ->where(function ($query) use ($params, $examCategoryFilter) {
                if ($examCategoryFilter !== null) {
                    $query->where('exam_category_uid', $examCategoryFilter[0], $examCategoryFilter[1]);
                }
                if (!empty($params['category_parent_uid'])) {
                    $query->where('category_parent_uid', '=', $params['category_parent_uid']);
                }
                if (!empty($params['category_uid'])) {
                    $query->where('category_uid', '=', $params['category_uid']);
                }
                if (!empty($params['keywords'])) {
                    $query->whereLike('title', '%' . $params['keywords'] . '%');
                }
            })
            ->with(['category' => function ($query) {
                $query->field(['uid', 'title']);
            }])
            ->field(['uid', 'category_parent_uid', 'category_uid', 'exam_category_uid','title', 'image', 'year', 'free_state', 'integral', 'view_count', 'download_count','remark', 'update_time'])
            ->paginate([
                'list_rows' => $pageSize,
                'page'      => $pageNo
            ]);
        } catch (\Exception $e) {
            \think\facade\Log::error('分类查询异常：' . $e->getMessage() . ' 查询条件：' . json_encode($params));
            throw new \think\Exception('数据加载失败，请稍后重试');
        }

        $lists = $items->items();
        // 积分资源（free_state=2）展示积分：租户统一设置 > 资源自身 integral
        $tenantPoints = IntegralEnum::IntegralAmount(IntegralEnum::DOWNLOAD_INTEGRAL);
        foreach ($lists as &$item) {
            if ($item['free_state'] == 2 && $tenantPoints > 0) {
                $item['integral'] = $tenantPoints;
            }
        }
        unset($item);

        return [
            'lists'     => $lists,
            'page_no'   => $pageNo,
            'page_size' => $pageSize,
            'count'     => $items->total(),
            'extend'    => []
        ];
    }

    /**
     * 资源详情
     * @param array $params
     * @return array
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function resourceContent(array $params): array
    {
        $resource = TenantResource::query()->where([
            ['uid', '=', $params['uid']],
            ['is_show', '=', 1]
        ])->field(['id', 'uid', 'title', 'remark', 'free_state', 'integral', 'author', 'year', 'view_count', 'download_count'])->findOrEmpty();
        if ($resource->isEmpty()) return [];
        TenantResource::query()->where([
            ['uid', '=', $params['uid']]
        ])->update(['view_count' => Db::raw('view_count + 1')]);
        $resource = $resource->toArray();
        // 积分资源展示积分：租户统一设置 > 资源自身 integral（保持与 resourceDownloadPoints 扣费一致）
        if ($resource['free_state'] == 2) {
            $tenantPoints = IntegralEnum::IntegralAmount(IntegralEnum::DOWNLOAD_INTEGRAL);
            if ($tenantPoints > 0) {
                $resource['integral'] = $tenantPoints;
            }
        }
        $resource['collection_state'] = false;
        $resource['purchase_state'] = false;
        if (!empty($params['user_uid'])) {
            // 检查用户是否收藏了该资源
            $collection = TenantResourceCollect::query()->where([
                ['resource_uid', '=', $params['uid']],
                ['user_uid', '=', $params['user_uid']]
            ])->value('id');
            if (!empty($collection)) $resource['collection_state'] = true;
            // 检查用户是否购买过此资源
            $purchase = TenantUserIntegralLog::query()->where([
                ['change_type', '=', IntegralEnum::DOWNLOAD_INTEGRAL],
                ['user_id', '=', $params['user_uid']],
               ["extra->resource_uid", "=", $params['uid']]
            ])->value('id');
            if (!empty($purchase)) $resource['purchase_state'] = true;
        }
        return $resource;
    }

    /**
     * 下载资源（已购买 / VIP / 免费资源专用，积分资源未购买且非 VIP 请走 resourceDownloadPoints）
     * @param array $params 需包含 uid、user_uid（Controller 注入）
     * @return array|false 成功 ['file_url'=>...]，失败返回 false（错误在 self::getError()）
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function resourceDownload(array $params): array|false
    {
        $resource = TenantResource::query()->where([
            ['uid', '=', $params['uid']],
            ['is_show', '=', 1]
        ])->field(['file_url', 'free_state', 'integral', 'title'])->findOrEmpty();
        if ($resource->isEmpty()) {
            self::setError('资源不存在');
            return false;
        }
        $resource = $resource->toArray();

        // 免费资源：直接放行
        if ($resource['free_state'] != 2) {
            return ['file_url' => $resource['file_url']];
        }

        // 积分资源（free_state = 2）：需要身份校验
        if (empty($params['user_uid'])) {
            self::setError('请登录后再下载该资源');
            return false;
        }

        // 1. 已购买（之前积分扣过）→ 放行
        $purchase = TenantUserIntegralLog::query()->where([
            ['change_type', '=', IntegralEnum::DOWNLOAD_INTEGRAL],
            ['user_id', '=', $params['user_uid']],
            ['extra->resource_uid', '=', $params['uid']]
        ])->value('id');
        if (!empty($purchase)) {
            return ['file_url' => $resource['file_url']];
        }

        // 2. 有效会员（vip_state=3 且未过期）→ 免积分放行
        $user = \app\common\model\user\User::query()
            ->where(['id' => $params['user_uid']])
            ->field(['vip_state', 'vip_endTime'])
            ->findOrEmpty();
        if (!$user->isEmpty() && (int)$user->vip_state === 3 && (int)$user->vip_endTime > time()) {
            return ['file_url' => $resource['file_url']];
        }

        // 3. 激励视频广告一次性 token → 消费后放行（120s 内有效，一次后删除）
        if (!empty($params['ad_token'])) {
            $cacheKey = 'ad_token_' . $params['user_uid'] . '_' . $params['uid'];
            $cachedToken = Cache::get($cacheKey);
            if (!empty($cachedToken) && hash_equals((string)$cachedToken, (string)$params['ad_token'])) {
                Cache::delete($cacheKey); // 一次性消费
                return ['file_url' => $resource['file_url']];
            }
        }

        // 4. 其他情况（未购买、非 VIP、无有效广告 token）→ 拒绝，引导用户走积分接口或看广告
        self::setError('该资源为积分资源，请使用积分下载或观看广告');
        return false;
    }

    /**
     * 签发激励视频广告一次性 token
     * 用于防止用户跳过激励视频直接调用下载接口
     *
     * 注意：服务端无法验证"用户是否真的完整看完广告"，此 token 的作用是防止
     * 不接入激励视频的第三方脚本/攻击者直接调用 resourceDownload 绕过流程。
     * 真正的广告完整性校验依赖前端激励视频 SDK 的 onAdComplete 回调。
     *
     * @param array $params 需包含 uid（资源 uid）、user_uid（登录用户）
     * @return array|false ['ad_token' => 'xxx', 'expire' => 120]
     */
    public static function adIssueToken(array $params): array|false
    {
        if (empty($params['user_uid'])) {
            self::setError('请先登录');
            return false;
        }
        if (empty($params['uid'])) {
            self::setError('资源参数缺失');
            return false;
        }

        // 资源必须存在且未下架
        $resource = TenantResource::query()->where([
            ['uid', '=', $params['uid']],
            ['is_show', '=', 1],
        ])->field(['uid', 'title'])->findOrEmpty();
        if ($resource->isEmpty()) {
            self::setError('资源不存在');
            return false;
        }

        // 已免费 / 已购买 / VIP 没必要走广告 token，直接放行即可
        // （这三类在 resourceDownload 里已经放行，token 是给需要广告解锁的积分资源准备的）
        $cacheKey = 'ad_token_' . $params['user_uid'] . '_' . $params['uid'];
        $token = bin2hex(random_bytes(16));
        Cache::set($cacheKey, $token, 120); // 120s 有效

        return ['ad_token' => $token, 'expire' => 120];
    }

    /**
     * 积分下载资源
     * @param array $params
     * @return array|false
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function resourceDownloadPoints(array $params): array|false
    {
        // 检查用户是否登录
        if(empty($params['user_uid'])) {
            self::setError('请先登录');
            return false;
        }
        
        // 获取资源信息
        $resource = TenantResource::query()->where([
            ['uid', '=', $params['uid']],
            ['is_show', '=', 1]
        ])->field(['file_url', 'free_state', 'integral', 'title'])->findOrEmpty();
        
        if($resource->isEmpty()) {
            self::setError('资源不存在');
            return false;
        }
        
        $resource = $resource->toArray();
        
        // 检查是否为付费资源
        if($resource['free_state'] != 2) {
            self::setError('该资源不需要积分下载');
            return false;
        }
        
        // 检查用户积分
        $user = \app\common\model\user\User::query()->where([
            ['id', '=', $params['user_uid']]
        ])->field(['integral', 'id'])->findOrEmpty();
        
        if($user->isEmpty()) {
            self::setError('用户不存在');
            return false;
        }
        
        $user = $user->toArray();

        // 积分消耗优先级：租户统一设置的下载消耗积分 > 资源自身 integral 字段
        $tenantPoints = IntegralEnum::IntegralAmount(IntegralEnum::DOWNLOAD_INTEGRAL);
        $resourcePoints = (float)$resource['integral'];
        $needPoints = $tenantPoints > 0 ? $tenantPoints : $resourcePoints;
        if ($needPoints <= 0) {
            $needPoints = 0;
        }

        if($user['integral'] < $needPoints) {
            self::setError('积分不足，请先获取积分');
            return false;
        }
        
        // 扣除积分并更新下载次数
        Db::startTrans();
        try {
            // 使用IntegralLogic::addIntegral方法扣除积分
            // 参数说明：用户ID, 动作类型(2-减少), 积分类型(假设为1-资源下载), 积分数量, 备注, 扩展数据
            $integralResult = IntegralLogic::addIntegral(
                $user['id'], // 用户ID
                2, // 动作类型：2-减少积分
                IntegralEnum::DOWNLOAD_INTEGRAL, // 积分类型：7为资源下载
                $needPoints, // 积分数量
                '下载资源：' . $resource['title'], // 备注
                ['resource_uid' => $params['uid']] // 扩展数据
            );
            
            if(!$integralResult) {
                Db::rollback();
                self::setError('积分扣除失败，请稍后重试');
                return false;
            }
            
            // 更新资源下载次数
            TenantResource::query()->where([
                ['uid', '=', $params['uid']]
            ])->update(['download_count' => Db::raw('download_count + 1')]);
            
            Db::commit();
            return ['file_url' => $resource['file_url']];
        } catch (\Exception $e) {
            Db::rollback();
            self::setError('积分扣除失败，请稍后重试');
            return false;
        }
    }

    /**
     * 资源收藏
     * @param array $params
     * @return bool
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function resourceCollection(array $params): bool
    {
        try {
            TenantResourceCollect::create([
                'resource_uid' => $params['uid'],
                'user_uid'     => $params['user_uid']
            ]);
            return true;
        } catch (\Exception $exception) {
            $str = "";
            preg_match("/t_tenant_resource_collect.idx_ur/", $exception->getMessage(), $str);
            if (!empty($str)) {
                self::setError('已收藏');
            } else {
                self::setError($exception->getMessage());
            }
        }
        return false;
    }
}
