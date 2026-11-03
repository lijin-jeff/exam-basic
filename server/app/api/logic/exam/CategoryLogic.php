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

namespace app\api\logic\exam;

use app\common\logic\BaseLogic;
use app\common\model\exam\TenantExamCategory;

class CategoryLogic extends BaseLogic
{
    /**
     * 考试分类树
     * @return array
     * @date 2025/5/2 23:53
     * @author 精解析答题 
     */
    public static function categoryTree(): array
    {
        $items = TenantExamCategory::where([
            ["parent_uid", "=", ""],
            ["is_show", "=", 1],
        ])->with(["children" => function ($query) {
            $query->where("is_show", 1)
                ->field(["parent_uid", "uid", "title as label", "exam_time", "is_public", "is_recommend", "is_show"])
                ->order(['sort' => 'desc', 'id' => 'asc'])
                ->append(["category_count"]);
        }])->field(["parent_uid", "uid", "title as label", "exam_time", "is_public", "is_recommend", "is_show"])
            ->order(['sort' => 'desc', 'id' => 'asc'])
            ->append(["category_count"])->select()->toArray();

        // 追加每个二级 category 关联的 library_uid（同时过滤掉关联 library 被禁用的项）
        $categoryUids = [];
        foreach ($items as $item) {
            if (!empty($item['children'])) {
                foreach ($item['children'] as $child) {
                    $categoryUids[] = $child['uid'];
                }
            }
        }
        $libraryMap = [];
        if (!empty($categoryUids)) {
            $libRows = \think\facade\Db::name('tenant_exam_library')
                ->where('tenant_id', '=', (int)(request()->tenantId ?? 0))
                ->whereIn('category_uid', $categoryUids)
                ->where('is_show', 1)
                ->whereNull('delete_time')
                ->column('uid', 'category_uid');
            $libraryMap = $libRows; // category_uid => library_uid
        }

        foreach ($items as $key => $value) {
            $items[$key]["value"] = $value["uid"];
            // 父级题库数量 = 自身 + 子级合计
            $totalCount = (int)($value["category_count"] ?? 0);
            $filteredChildren = [];
            foreach ($value["children"] as $k => $v) {
                // 跳过关联 library 被禁用或不存在的二级分类
                if (empty($libraryMap[$v['uid']])) {
                    continue;
                }
                $totalCount += (int)($v["category_count"] ?? 0);
                $v["value"] = $v["uid"];
                // 追加 library_uid（前端统计接口用）
                $v["library_uid"] = $libraryMap[$v['uid']];
                unset($v["uid"]);
                $filteredChildren[] = $v;
            }
            $items[$key]["children"] = $filteredChildren;
            $items[$key]["category_count"] = $totalCount;
            unset($items[$key]["uid"]);
        }
        // 移除没有可见子项的一级分类
        $items = array_values(array_filter($items, function ($item) {
            return !empty($item['children']);
        }));
        return $items;
    }
}