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

namespace app\common\utils;

use app\common\model\exam\TenantExamQuestion;

/**
 * 试卷题目排序
 * ------------------------------------------------------------------
 * 历年真题按“题型优先 + 真题题号”排序，而不是单纯按题号：
 *  1、只按 real_no 排序时，若题库把案例题编在前面，卷面会先出现案例题；
 *  2、卷面统一顺序为 单选(1) → 多选(2) → 判断(3) → 填空(4) → 问答(5) → 案例(6) → 完形填空(7)；
 *  3、同一题型内按 real_no 升序，real_no 为 0 的题排该题型末尾，题号相同按 id 升序。
 * Class ExamQuestionSortUtil
 * @package app\common\utils
 */
class ExamQuestionSortUtil
{

    /**
     * @notes 按题型与真题题号排序
     * @param array $questionList 试卷题目列表，需包含 uid / exam_type，可选 real_no、id
     * @return array
     */
    public static function sortByTypeAndRealNo(array $questionList): array
    {
        if (empty($questionList)) {
            return $questionList;
        }

        $questionUids = array_values(array_unique(array_filter(array_column($questionList, 'uid'))));
        $realNoMap = [];
        if (!empty($questionUids)) {
            $rows = TenantExamQuestion::query()
                ->whereIn('uid', $questionUids)
                ->field(['uid', 'real_no'])
                ->select()
                ->toArray();
            foreach ($rows as $row) {
                // uid 由数字串构成，作数组键会被 PHP 归一为 int，统一转字符串避免取不到值
                $realNoMap[strval($row['uid'])] = (int)$row['real_no'];
            }
        }

        usort($questionList, static function ($a, $b) use ($realNoMap) {
            return self::compareByTypeAndRealNo($a, $b, $realNoMap);
        });

        return $questionList;
    }


    /**
     * @notes 纯比较器：题型优先，同题型按真题题号，题号相同按 id
     * @param array $a 题目 A
     * @param array $b 题目 B
     * @param array<string, int> $realNoMap uid => 真题题号（数据库口径优先于列表自带 real_no）
     * @return int
     */
    public static function compareByTypeAndRealNo(array $a, array $b, array $realNoMap = []): int
    {
        $typeA = (int)($a['exam_type'] ?? 0);
        $typeB = (int)($b['exam_type'] ?? 0);
        if ($typeA !== $typeB) {
            return $typeA <=> $typeB;
        }

        $realNoA = $realNoMap[strval($a['uid'] ?? '')] ?? (int)($a['real_no'] ?? 0);
        $realNoB = $realNoMap[strval($b['uid'] ?? '')] ?? (int)($b['real_no'] ?? 0);
        if (($realNoA > 0) !== ($realNoB > 0)) {
            return $realNoA > 0 ? -1 : 1;
        }
        if ($realNoA !== $realNoB) {
            return $realNoA <=> $realNoB;
        }
        return (int)($a['id'] ?? 0) <=> (int)($b['id'] ?? 0);
    }
}
