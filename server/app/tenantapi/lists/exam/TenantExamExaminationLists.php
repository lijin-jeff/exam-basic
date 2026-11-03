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
use app\common\model\exam\TenantExamExamination;
use app\common\model\exam\TenantExamPaper;
use app\common\utils\CategoryTreeUtil;


/**
 * 考试管理列表
 * Class TenantExamExaminationLists
 * @package app\platform\listsexam
 */
class TenantExamExaminationLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public function setSearch(): array
    {
        // library_category_uid 不在此做等值匹配：试卷多挂在二级科目分类上，选一级时需展开子孙分类
        return [
            '='      => ['is_show', 'privilege', 'submit_count_type', 'library_uid'],
            '%like%' => ['title'],
            ">="     => ['start_time'],
            "<="     => ['end_time'],
        ];
    }


    /**
     * @notes 获取考试管理列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public function lists(): array
    {
        try {
            return $this->searchQuery()
            ->with(['paper' => function ($query) {
                $query->field(['uid', 'title', 'paper_type']);
            }])
            ->field(['id', 'title', 'library_uid', 'library_category_uid', 'score', 'sort', 'is_show', 'create_time', 'start_time', 'end_time', 'privilege', 'exam_time', 'exam_submit_type', 'login_style', 'content', 'paper_uid', 'image'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
        } catch (\Exception $e) {
            // 记录日志
            \think\facade\Log::error('获取考试管理列表失败: ' . $e->getMessage());
            return [];
        }
    }


    /**
     * @notes 获取考试管理数量
     * @return int
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public function count(): int
    {
        try {
            return $this->searchQuery()->count();
        } catch (\Exception $e) {
            // 记录日志
            \think\facade\Log::error('获取考试管理数量失败: ' . $e->getMessage());
            return 0;
        }
    }


    /**
     * @notes 带分类筛选的查询对象，lists 与 count 共用，保证总数与列表口径一致
     * @return \think\db\Query
     */
    private function searchQuery()
    {
        $query = TenantExamExamination::where($this->searchWhere);

        $categoryUidRaw = $this->params['library_category_uid'] ?? '';
        $categoryUid = is_string($categoryUidRaw) ? trim($categoryUidRaw) : '';
        if ('' !== $categoryUid) {
            // 自身及全部子孙分类一并命中
            $query->whereIn('library_category_uid', CategoryTreeUtil::subtreeUids(TenantExamCategory::class, $categoryUid));
        }

        // 考试本身不存类型，历年真题(2)/模拟考试(1)由绑定试卷决定：
        // 按类型筛选时只保留绑定了对应类型试卷的考试，未绑定试卷的考试不参与任何类型
        $paperTypeRaw = $this->params['paper_type'] ?? 0;
        $paperType = is_scalar($paperTypeRaw) ? (int)$paperTypeRaw : 0;
        if (in_array($paperType, [1, 2], true)) {
            $paperUids = TenantExamPaper::query()->where('paper_type', $paperType)->column('uid');
            $query->whereIn('paper_uid', $paperUids ?: ['']);
        }

        return $query;
    }

}