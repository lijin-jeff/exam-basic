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


use app\common\model\resource\TenantResourceCategory;
use app\common\logic\BaseLogic;
use app\common\utils\CategoryTreeUtil;
use think\facade\Db;


/**
 * 资源分类逻辑
 * Class TenantResourceCategoryLogic
 * @package app\platform\logic\resource
 */
class TenantResourceCategoryLogic extends BaseLogic
{
    /**
     * 资源分类
     * @param array $params
     * @return array
     */
    public static function parentList(array $params): array
    {
        $where = [];
        if (!empty($params['exam_category_uid'])) {
            $where[] = ['exam_category_uid', '=', $params['exam_category_uid']];
        }
        return TenantResourceCategory::where($where)
        ->where([
            ['tenant_id', '=', $params['tenant_id']]
        ])
        // 一级节点的 parent_uid 历史上有 '' 与 '0' 两种写法，只按其一过滤会漏分类
        ->whereIn("parent_uid", CategoryTreeUtil::rootMarkers())->column(["uid", "title"]);
    }

    /**
     * @notes 添加资源分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public static function add(array $params): bool
    {
        try {
            $isSecond = !empty($params['parent_uid']) && $params['parent_uid'] !== '0';
            TenantResourceCategory::create([
                'uid'        => uid(),
                'exam_category_uid' => $isSecond ? ($params['exam_category_uid'] ?? '') : '',
                'title'      => $params['title'],
                'is_show'    => $params['is_show'],
                'sort'       => $params['sort'],
                'parent_uid' => $isSecond ? $params['parent_uid'] : '',
                'image'      => $params['image'],
                'tenant_id'  => $params['tenant_id'],
            ]);
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑资源分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public static function edit(array $params): bool
    {
        try {
            // 父级口径归一：'0' / NULL / 空串统一存空串，前端回显与列表查询才能对上
            $parentUid = CategoryTreeUtil::normalizeUid($params['parent_uid'] ?? '');
            $isSecond = '' !== $parentUid;

            // 成环校验：不能把自己或自己的子孙分类设为上级分类
            $currentUid = strval(TenantResourceCategory::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->value('uid'));
            if ($isSecond && CategoryTreeUtil::isInSubtree(TenantResourceCategory::class, $currentUid, $parentUid)) {
                self::setError('不能将自身或其子分类设置为上级分类');
                return false;
            }

            $newExamUid = $isSecond ? ($params['exam_category_uid'] ?? '') : '';
            TenantResourceCategory::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update([
                'exam_category_uid' => $newExamUid,
                'title'      => $params['title'],
                'is_show'    => $params['is_show'],
                'sort'       => $params['sort'],
                'parent_uid' => $parentUid,
                'image'      => $params['image']
            ]);
            // 级联同步资源表：该分类下的资源 exam_category_uid 跟着分类走
            if ($isSecond && $newExamUid) {
                $categoryUid = TenantResourceCategory::where('id', $params['id'])->value('uid');
                if ($categoryUid) {
                    \app\common\model\resource\TenantResource::where([
                        ['category_uid', '=', $categoryUid]
                    ])->update(['exam_category_uid' => $newExamUid]);
                }
            }
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除资源分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public static function delete(array $params): bool
    {
        return TenantResourceCategory::destroy($params['id']);
    }


    /**
     * @notes 获取资源分类详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public static function detail($params): array
    {
        return TenantResourceCategory::query()->where([
            ['id', '=', $params['id']],
            ['tenant_id', '=', $params['tenant_id']]
        ])->findOrEmpty();
    }

    /**
     * 分类树
     * @param array $params
     * @return array
     * @link 精解析答题
     * @date 2024/4/21 00:45
     * @author 精解析答题
     */
    public static function categoryTree(array $params): array
    {
        $items = TenantResourceCategory::where([
            ['tenant_id', '=', $params['tenant_id']],
        ])
            // 一级节点的 parent_uid 历史上有 '' 与 '0' 两种写法，只按其一过滤会漏分类
            ->whereIn("parent_uid", CategoryTreeUtil::rootMarkers())
            ->with(["children" => function ($query) {
            $query->field(["uid", "parent_uid", "title", "exam_category_uid"]); // 添加exam_category_uid字段
        }])->field(["uid", "parent_uid", "title", "exam_category_uid"])->select()->toArray();
        
        // 只移除子分类的parent_uid字段，保留uid字段
        foreach ($items as $key => $value) {
            foreach ($value["children"] as $k => $v) {
                unset($items[$key]["children"][$k]["parent_uid"]); // 只移除不必要的parent_uid字段
            }
        }
        
        return $items;
    }
}