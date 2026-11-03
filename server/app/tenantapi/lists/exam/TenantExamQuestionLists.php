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
use app\common\model\exam\TenantExamQuestion;
use think\facade\Log;
use app\common\model\exam\TenantExamLabel;
use app\common\model\exam\TenantExamChapter;

/**
 * 试题管理列表
 * Class TenantExamQuestionLists
 * @package app\platform\listsexam
 */
class TenantExamQuestionLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return array
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function setSearch(): array
    {
        return [
            '='      => ['exam_type', 'is_show', 'exam_level', 'library_uid', 'chapter_uid', 'uid'],
            '%like%' => ['title'],
            'in' => ['label_uid', 'knowledge_uid'],
        ];
    }


    /**
     * @notes 获取试题管理列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function lists(): array
    {
        // 1. 处理章节查询，包含下级章节
        $searchWhere = [];
        foreach ($this->searchWhere as $key => $value) {
            if (is_array($value)) {
                $searchWhere[] = $value;
            } else {
                $searchWhere[] = [$key, '=', $value];
            }
        }
        
        // 临时存储需要特殊处理的条件
        $chapterUid = null;
        $labelUids = [];
        $knowledgeUids = [];
        
        // 查找章节、标签、知识点筛选条件
        foreach ($searchWhere as $key => $condition) {
            if (!is_array($condition) || count($condition) !== 3) continue;
            [$field, $op, $val] = $condition;
            if ($field === 'chapter_uid' && $op === '=') {
                $chapterUid = $val;
                unset($searchWhere[$key]);
            } elseif ($field === 'label_uid' && $op === 'in') {
                $labelUids = is_array($val) ? $val : explode(',', $val);
                unset($searchWhere[$key]);
            } elseif ($field === 'knowledge_uid' && $op === 'in') {
                $knowledgeUids = is_array($val) ? $val : explode(',', $val);
                unset($searchWhere[$key]);
            }
        }
        
        // 章节筛选：递归获取所有子章节ID
        if (!empty($chapterUid)) {
            $getAllChapterUids = function ($parentUid) use (&$getAllChapterUids) {
                $uids = [$parentUid];
                $children = TenantExamChapter::query()->where([
                    ['parent_uid', '=', $parentUid],
                    ['is_show', '=', 1]
                ])->column('uid');
                foreach ($children as $childUid) {
                    $uids = array_merge($uids, $getAllChapterUids($childUid));
                }
                return $uids;
            };
            $chapterUids = $getAllChapterUids($chapterUid);
            $searchWhere[] = ['chapter_uid', 'IN', $chapterUids];
        }
        
        // 2. 执行查询
        try {
            $items = TenantExamQuestion::where($searchWhere);
            
            // label_uid / knowledge_uid 是逗号分隔字符串，必须用 FIND_IN_SET
            foreach (array_filter($labelUids) as $uid) {
                $items->whereRaw("FIND_IN_SET(?, label_uid)", [$uid]);
            }
            foreach (array_filter($knowledgeUids) as $uid) {
                $items->whereRaw("FIND_IN_SET(?, knowledge_uid)", [$uid]);
            }
            
            $items = $items
                ->field(['id', 'uid', 'title', 'option', 'integral', 'score', 'answer', 'exam_type', 'sort', 'real_no', 'is_show', 
                         'create_time', 'exam_level', 'chapter_uid', 'knowledge_uid', 'label_uid'])
                ->append(["knowledge"])
                ->limit($this->limitOffset, $this->limitLength)
                ->order(['id' => 'desc'])
                ->select()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('获取试题列表失败: ' . $e->getMessage());
            return [];
        }
        //print_r($items);
        // 0. 先收集所有 label_uid，批量查一次 label 表（N+1 优化）
        $allLabelUids = [];
        foreach ($items as $item) {
            if (!empty($item["label_uid"])) {
                $allLabelUids = array_merge($allLabelUids, explode(',', $item["label_uid"]));
            }
        }
        $allLabelUids = array_values(array_unique(array_filter($allLabelUids)));
        $labelMap = [];
        if (!empty($allLabelUids)) {
            $labelMap = TenantExamLabel::query()->whereIn('uid', $allLabelUids)
                ->column('*', 'uid');
        }

        // 2. 优化循环处理，避免引用变量风险
        foreach ($items as $key => $item) {
            // 3. 添加空值检查和默认值
            $title = $item["title"] ?? '';
            $items[$key]["title"] = strip_tags(html_entity_decode($title));
            
            // 4. 处理answer字段可能为非数组的情况
            $answer = $item["answer"] ?? [];
            $items[$key]["answer"] = strip_tags(html_entity_decode(is_array($answer) ? implode(",", $answer) : (string)$answer));
            
            // 5. 从预查的 labelMap 取数据，避免循环内查 DB
            if (!empty($item["label_uid"])) {
                $uids = explode(',', $item["label_uid"]);
                $items[$key]["labels"] = array_values(array_intersect_key($labelMap, array_flip($uids)));
            } else {
                $items[$key]["labels"] = [];
            }
        }
        return $items;
    }


    /**
     * @notes 获取试题管理数量
     * @return int
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function count(): int
    {
        $searchWhere = [];
        foreach ($this->searchWhere as $key => $value) {
            if (is_array($value)) {
                $searchWhere[] = $value;
            } else {
                $searchWhere[] = [$key, '=', $value];
            }
        }

        $chapterUid = null;
        $labelUids = [];
        $knowledgeUids = [];

        foreach ($searchWhere as $key => $condition) {
            if (!is_array($condition) || count($condition) !== 3) continue;
            [$field, $op, $val] = $condition;
            if ($field === 'chapter_uid' && $op === '=') {
                $chapterUid = $val;
                unset($searchWhere[$key]);
            } elseif ($field === 'label_uid' && $op === 'in') {
                $labelUids = is_array($val) ? $val : explode(',', $val);
                unset($searchWhere[$key]);
            } elseif ($field === 'knowledge_uid' && $op === 'in') {
                $knowledgeUids = is_array($val) ? $val : explode(',', $val);
                unset($searchWhere[$key]);
            }
        }

        if (!empty($chapterUid)) {
            $getAllChapterUids = function ($parentUid) use (&$getAllChapterUids) {
                $uids = [$parentUid];
                $children = TenantExamChapter::query()->where([
                    ['parent_uid', '=', $parentUid],
                    ['is_show', '=', 1]
                ])->column('uid');
                foreach ($children as $childUid) {
                    $uids = array_merge($uids, $getAllChapterUids($childUid));
                }
                return $uids;
            };
            $searchWhere[] = ['chapter_uid', 'IN', $getAllChapterUids($chapterUid)];
        }

        $query = TenantExamQuestion::where($searchWhere);
        foreach (array_filter($labelUids) as $uid) {
            $query->whereRaw("FIND_IN_SET(?, label_uid)", [$uid]);
        }
        foreach (array_filter($knowledgeUids) as $uid) {
            $query->whereRaw("FIND_IN_SET(?, knowledge_uid)", [$uid]);
        }
        return $query->count();
    }

}