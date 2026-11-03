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

namespace app\tenantapi\lists\exam;

use app\tenantapi\lists\BaseAdminDataLists;
use app\common\lists\ListsSearchInterface;
use app\common\model\exam\TenantExamCategory;


/** 
 * 题库分类列表
 * Class ExamCategoryLists
 * @package app\platform\listsexam
 */
class ExamCategoryLists extends BaseAdminDataLists implements ListsSearchInterface
{
    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function setSearch(): array
    {
        return [
            '='      => ['is_show', 'is_recommend', 'is_public'],
            '%like%' => ['title'],
        ];
    }


    /**
     * @notes 获取题库分类列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function lists(): array
    {
        try {
           $data = TenantExamCategory::where($this->searchWhere)
                ->with(["children" => function ($query) {
                   $query->order(['sort' => 'desc', 'id' => 'asc'])->append(['category_count']);
                }])
                ->where([
                    ['parent_uid', '=', '']
                 ])
                ->field(['id', 'uid', 'title', 'exam_time', 'is_show', 'sort', 'cover', 'is_recommend', 'is_public', 'icon', "parent_uid"])
                ->limit($this->limitOffset, $this->limitLength)
                // 与小程序端分类树保持同一排序口径：显示权重降序，权重相同按创建先后升序
                ->order(['sort' => 'desc', 'id' => 'asc'])
                ->append(['category_count'])
                ->select()
                ->toArray();
                // 考试时间的时间戳转换为格式化时间，递归处理所有层级
                function formatExamTime(&$items) {
                    foreach ($items as &$item) {
                        $item['exam_time'] = $item['exam_time'] ? date('Y-m-d', $item['exam_time']) : '';
                        // 递归处理子分类
                        if (isset($item['children']) && is_array($item['children'])) {
                            formatExamTime($item['children']);
                        }
                    }
                }
                
                formatExamTime($data);
                return $data;
        } catch (\Exception $e) {
            \think\facade\Log::error('分类查询异常：' . $e->getMessage() . ' 查询条件：' . json_encode($this->searchWhere));
            throw new \think\Exception('数据加载失败，请稍后重试');
        }
    }

    /**
     * @notes 获取题库分类数量
     * @return int
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function count(): int
    {
        try {
           // print_r($this->searchWhere);
            return TenantExamCategory::where($this->searchWhere)->where([
                ["parent_uid", "=", ""]
            ])->with(["children" => function ($query) {
                $query->count();
            }])->count();
        } catch (\Exception $e) {
            \think\facade\Log::error('分类数量查询异常：' . $e->getMessage() . ' 查询条件：' . json_encode($this->searchWhere));
            throw new \think\Exception('数据加载失败，请稍后重试');
        }
    }

}