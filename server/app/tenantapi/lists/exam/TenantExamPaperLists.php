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

namespace app\tenantapi\lists\exam;

use app\tenantapi\lists\BaseAdminDataLists;
use app\common\model\exam\TenantExamPaper;
use app\common\lists\ListsSearchInterface;


/**
 * 试卷管理列表
 * Class TenantExamPaperLists
 * @package app\platform\listsexam
 */
class TenantExamPaperLists extends BaseAdminDataLists implements ListsSearchInterface
{
    /**
     * @notes 获取试卷管理列表总数
     * @return int
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public function count(): int
    {
        try {
            return TenantExamPaper::where($this->searchWhere)
                ->count();
        } catch (\Exception $e) {
            \think\facade\Log::error('获取试卷数量失败: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * @notes 设置搜索条件
     */
    public function setSearch(): array
    {
        return [
            '='      => ['is_show', 'is_rand', 'id', 'paper_type'],
            '%like%' => ['title', 'uid'],
        ];
    }

    /**
     * @notes 获取试卷管理列表
     */
    public function lists(): array
    {
        try {
            $lists = TenantExamPaper::where($this->searchWhere)
                ->field([
                    'id', 'uid', 'title', 'is_show', 'paper_type', 'sort',
                    'create_time', 'update_time', 'is_rand', 'image',
                    'option_count', 'option_score', 'remark'
                ])
                ->limit($this->limitOffset, $this->limitLength)
                ->order(['sort' => 'desc', 'id' => 'desc'])
                ->select()
                ->toArray();
            
            // 格式化数据
            foreach ($lists as &$item) {
                $item['option_count'] = $item['option_count'] ?? 0;
                $item['option_score'] = $item['option_score'] ?? '0.00';
                $item['image'] = $item['image'] ?? '';
            }
            
            return $lists;
        } catch (\Exception $e) {
            \think\facade\Log::error('获取试卷列表失败: ' . $e->getMessage());
            return [];
        }
    }
}