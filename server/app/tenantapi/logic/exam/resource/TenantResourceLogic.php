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
declare (strict_types=1);

namespace app\tenantapi\logic\exam\resource;


use app\common\logic\BaseLogic;
use app\common\model\resource\TenantResource;
use app\common\model\resource\TenantResourceCategory;
use app\common\service\ContentSecurityService;
use think\facade\Db;


/**
 * 资源管理逻辑
 * Class TenantResourceLogic
 * @package app\platform\logic\resource
 */
class TenantResourceLogic extends BaseLogic
{


    /**
     * @notes 添加资源管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public static function add(array $params): bool
    {
        // 资源说明由富文本编辑器写入，未净化的脚本会在编辑器回显时执行
        ContentSecurityService::sanitizeParams($params, ['remark']);
        try {
            TenantResource::create([
                'title'        => $params['title'],
                'is_show'      => $params['is_show'],
                'sort'         => $params['sort'],
                'image'        => $params['image'],
                'remark'       => $params['remark'],
                'category_parent_uid' => self::resolveCategoryParentUid($params['category_uid'] ?? '', $params['category_parent_uid'] ?? ''),
                'category_uid' => $params['category_uid'],
                'exam_category_uid' => $params['exam_category_uid'],
                'author'       => $params['author'],
                'free_state'   => $params['free_state'],
                'integral'     => empty($params['integral']) ? 0 : $params['integral'],
                'year'         => $params['year'],
                'file_input_type' => $params['file_input_type'],
                'file_url'     => $params['file_url'],
                'uid'          => uid(),
                'tenant_id'    => $params['tenant_id'],
            ]);
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑资源管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public static function edit(array $params): bool
    {
        ContentSecurityService::sanitizeParams($params, ['remark']);
        try {
            TenantResource::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update([
                'title'        => $params['title'],
                'is_show'      => $params['is_show'],
                'sort'         => $params['sort'],
                'image'        => $params['image'],
                'remark'       => $params['remark'],
                'category_parent_uid' => self::resolveCategoryParentUid($params['category_uid'] ?? '', $params['category_parent_uid'] ?? ''),
                'category_uid' => $params['category_uid'],
                'exam_category_uid' => $params['exam_category_uid'],
                'author'       => $params['author'],
                'free_state'   => $params['free_state'],
                'file_input_type' => $params['file_input_type'],
                'file_url'     => $params['file_url'],
                'integral'     => empty($params['integral']) ? 0 : $params['integral'],
                'year'         => $params['year']
            ]);
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 按分类树解析父级分类uid
     * 不直接信任前端提交的 category_parent_uid：一旦为空或错乱，列表按一级分类展示、
     * 小程序端按一级分类筛选都会丢数据，故以分类自身的 parent_uid 为准
     * @param mixed $categoryUid
     * @param mixed $fallback
     * @return string
     */
    private static function resolveCategoryParentUid($categoryUid, $fallback = ''): string
    {
        if (is_string($categoryUid) && trim($categoryUid) !== '') {
            $parentUid = TenantResourceCategory::where('uid', trim($categoryUid))->value('parent_uid');
            // 分类存在时以其 parent_uid 为准（一级分类为空字符串属于正常情况）
            if (!is_null($parentUid)) {
                return is_scalar($parentUid) ? strval($parentUid) : '';
            }
        }
        return is_string($fallback) ? trim($fallback) : '';
    }


    /**
     * @notes 删除资源管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public static function delete(array $params): bool
    {
        return TenantResource::destroy($params['id']);
    }


    /**
     * @notes 获取资源管理详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public static function detail($params): array
    {
        return TenantResource::query()->where([
            ['id', '=', $params['id']],
        ])->findOrEmpty();
    }
    /**
     * @notes 复制和批量复制资源管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public static function copy(array $params): bool
    {
        try {
            $resourceIds = $params['id'];
            $tenantId = $params['tenant_id'];
            // 确保 $resourceIds 是数组
            if (!is_array($resourceIds)) {
                $resourceIds = [$resourceIds];
            }
            // 复制资源
            foreach ($resourceIds as $resourceId) {
                $resource = TenantResource::query()->where([
                    ['id', '=', $resourceId],
                    ['tenant_id', '=', $tenantId]
                ])->findOrEmpty();
                if ($resource->isEmpty()) {
                    continue;
                }
                $resourceData = $resource->toArray();
                // 移除 id 字段，让 MySQL 自动生成自增 ID
                unset($resourceData['id']);
                // 为新资源生成新的 uid
                $resourceData['uid'] = uid();
                // 重新设置 create_time 和 update_time 为当前时间戳
                $currentTime = time();
                $resourceData['create_time'] = $currentTime;
                $resourceData['update_time'] = $currentTime;
                // 重置统计字段
                $resourceData['view_count'] = 0;
                $resourceData['download_count'] = 0;
                $resourceData['tenant_id'] = $tenantId;
                TenantResource::create($resourceData);
            }
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    } 

    /**
     * @notes 批量修改资源附件链接
     * @param array $params
     * @return bool
     * @author 精解析答题
     */
    public static function batchUpdateFileUrl(array $params): bool
    {
        try {
            $resourceIds = $params['id'];
            if (!is_array($resourceIds)) {
                $resourceIds = [$resourceIds];
            }
            $resourceIds = array_values(array_filter(array_map('intval', $resourceIds)));
            if (empty($resourceIds)) {
                self::setError('请选择要修改的资源');
                return false;
            }
            $affected = TenantResource::where('tenant_id', '=', $params['tenant_id'])
                ->whereIn('id', $resourceIds)
                ->update([
                    'file_input_type' => (int)$params['file_input_type'],
                    'file_url'        => trim((string)$params['file_url'])
                ]);
            if (!$affected) {
                self::setError('没有资源被更新，请检查选择是否属于当前租户');
                return false;
            }
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }
}