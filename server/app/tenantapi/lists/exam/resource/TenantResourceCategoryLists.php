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

namespace app\tenantapi\lists\exam\resource;


use app\tenantapi\lists\BaseAdminDataLists;
use app\common\model\exam\TenantExamCategory;
use app\common\model\resource\TenantResourceCategory;
use app\common\lists\ListsSearchInterface;
use app\common\utils\CategoryTreeUtil;


/**
 * 资源分类列表
 * Class TenantResourceCategoryLists
 * @package app\platform\listsresource
 */
class TenantResourceCategoryLists extends BaseAdminDataLists implements ListsSearchInterface
{
    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function setSearch(): array
    {
        // exam_category_uid 不在此做等值匹配：一级资源分类本身不挂题库分类，需连同子分类一并判断，见 matchedCategoryUids()
        return [
            '='      => ['is_show'],
            '%like%' => ['title'],
        ];
    }


    /**
     * @notes 获取资源分类列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function lists(): array
    {
        try {
            // 按题库分类筛选：先算出命中的父级与子级，无命中时直接返回空，避免带出全部分类
            $matched = $this->matchedCategoryUids();
            if (null !== $matched && empty($matched['top'])) {
                return [];
            }

            // 1. 获取所有符合条件的分类数据（一级节点兼容 '' 与 '0' 两种写法）
            $query = TenantResourceCategory::where($this->searchWhere)
                ->whereIn('parent_uid', CategoryTreeUtil::rootMarkers());
            if (null !== $matched) {
                $query->whereIn('uid', $matched['top']);
            }

            $data = $query
                ->with([
                    "children" => function ($query) use ($matched) {
                        $query->append(['category_count']);
                        $query->with([
                            'examCategory' => function ($q) {
                                $q->field(['uid', 'title']);
                            }
                        ]);
                        if (null !== $matched) {
                            // 子分类只保留命中项，空集合时用占位值保证查不出数据
                            $query->whereIn('uid', $matched['children'] ?: ['']);
                        }
                    },
                    "examCategory" => function ($query) {
                        $query->field(['uid', 'title']);
                    }
                ])
                ->field(['id', 'exam_category_uid', 'title', 'is_show', 'sort', 'parent_uid', 'create_time', 'update_time', 'image', 'uid'])
                ->order(['id' => 'desc'])
                ->select()
                ->toArray();

            return $data;
        } catch (\Exception $e) {
            // 记录异常信息，可根据实际需求修改异常处理逻辑
            throw new \RuntimeException('获取资源分类列表失败: ' . $e->getMessage(), 500);
        }
    }


    /**
     * @notes 获取资源分类数量
     * @return int
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function count(): int
    {
        try {
            $matched = $this->matchedCategoryUids();
            if (null !== $matched && empty($matched['top'])) {
                return 0;
            }

            // 与 lists() 同一口径（含一级节点判定），保证分页总数与列表一致
            $query = TenantResourceCategory::where($this->searchWhere)
                ->whereIn('parent_uid', CategoryTreeUtil::rootMarkers());
            if (null !== $matched) {
                $query->whereIn('uid', $matched['top']);
            }
            return $query->count();
        } catch (\Exception $e) {
            // 记录异常信息，可根据实际需求修改异常处理逻辑
            throw new \RuntimeException('获取资源分类数量失败: ' . $e->getMessage(), 500);
        }
    }


    /**
     * @notes 按题库分类筛选命中的分类 uid 集合，未筛选时返回 null
     *        一级资源分类本身不挂题库分类（exam_category_uid 为空），命中只能来自子分类，
     *        所以要同时算出「要展示的父级」与「要展开的子级」，否则按题库分类筛选必然为空
     * @return array|null
     */
    private function matchedCategoryUids(): ?array
    {
        $categoryUidRaw = $this->params['exam_category_uid'] ?? '';
        $categoryUid = is_string($categoryUidRaw) ? trim($categoryUidRaw) : '';
        if ('' === $categoryUid) {
            return null;
        }

        // 选中一级题库分类时展开其全部子分类，保证挂在二级题库下的资源分类也能命中
        $examUids = CategoryTreeUtil::subtreeUids(TenantExamCategory::class, $categoryUid);
        $children = [];
        $top = [];
        if (!empty($examUids)) {
            $hitRows = TenantResourceCategory::whereIn('exam_category_uid', $examUids)
                ->field(['uid', 'parent_uid'])
                ->select()
                ->toArray();
            $rootMarkers = CategoryTreeUtil::rootMarkers();
            foreach ($hitRows as $row) {
                $uid = strval($row['uid'] ?? '');
                $parentUid = strval($row['parent_uid'] ?? '');
                if ('' === $uid) {
                    continue;
                }
                $children[] = $uid;
                // 命中项本身就是一级分类时取其自身，否则取其父级以保留树形结构
                $top[] = in_array($parentUid, $rootMarkers, true) ? $uid : $parentUid;
            }
        }

        return [
            'top' => array_values(array_unique($top)),
            'children' => array_values(array_unique($children)),
        ];
    }


}