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

/**
 * 选项正确标记（is_check）归一化
 * ------------------------------------------------------------------
 * 22 个采集脚本和后台录入组件各写各的，同一含义在选项 JSON 里出现过
 * "1" / "0" / 1 / 0 / true / false / "" / 缺字段 共 8 种表示。
 * 展示端一半用 === '1' 比较（认不出 1 和 true），一半用 JS 真值判断
 * （字符串 '0' 为真，会把所有错误选项标高亮），所以两头都不对。
 * 统一口径：出入参一律为字符串 "1" / "0"，判定只走本类。
 *
 * 只统一表示、不改语义：存量 option.is_check 与 answer 冲突时，2026-10-27 的原文裁决
 * 结果是 40:1 倒向 is_check，所以已有标记一律按原值保留；只有选项完全不带标记时
 * 才回落 answer 推导，避免把更可信的标记覆盖掉。
 * Class ExamOptionCheckUtil
 * @package app\common\utils
 */
class ExamOptionCheckUtil
{

    /**
     * @notes 判断单个选项是否为正确答案，兼容历史各种表示
     * @param mixed $option 单个选项数组，优先读 is_check，无该键时回落 is_correct
     * @return bool
     */
    public static function isCorrect(mixed $option): bool
    {
        if (!is_array($option)) {
            return false;
        }
        foreach (['is_check', 'is_correct'] as $field) {
            if (!array_key_exists($field, $option)) {
                continue;
            }
            return self::flagToBool($option[$field]);
        }
        return false;
    }

    /**
     * @notes 选项标记列表统一为字符串 "1" / "0"，案例题子选项一并递归处理
     * @param mixed $options 选项数组，非数组原样返回
     * @param array $answers 答案字母列表，仅在选项自身不带任何标记时用于回落推导
     * @return mixed
     */
    public static function normalizeOptions(mixed $options, array $answers = []): mixed
    {
        if (!is_array($options)) {
            return $options;
        }
        foreach ($options as &$option) {
            if (!is_array($option)) {
                continue;
            }
            $option['is_check'] = self::resolve($option, $answers) ? '1' : '0';
            if (!empty($option['children']) && is_array($option['children'])) {
                $option['children'] = self::normalizeOptions($option['children']);
            }
        }
        unset($option);
        return $options;
    }

    /**
     * @notes 题目列表内每题的选项标记统一为 "1" / "0"（试卷快照、考试历史用）
     * @param mixed $questions 题目数组，非数组原样返回
     * @return mixed
     */
    public static function normalizeQuestions(mixed $questions): mixed
    {
        if (!is_array($questions)) {
            return $questions;
        }
        foreach ($questions as &$question) {
            if (!is_array($question) || !isset($question['option'])) {
                continue;
            }
            $answers = in_array((int)($question['exam_type'] ?? 0), [1, 2, 3], true)
                ? self::answerTokens($question['answer'] ?? null)
                : [];
            $question['option'] = self::normalizeOptions($question['option'], $answers);
        }
        unset($question);
        return $questions;
    }

    /**
     * @notes 答案字段解析为大写字母数组，兼容 JSON 数组、逗号分隔串与单值
     * @param mixed $answer
     * @return array
     */
    public static function answerTokens(mixed $answer): array
    {
        if (is_array($answer)) {
            $tokens = $answer;
        } else {
            $text = trim((string)$answer);
            if ($text === '' || strcasecmp($text, 'null') === 0) {
                return [];
            }
            $decoded = json_decode($text, true);
            if (is_array($decoded)) {
                $tokens = $decoded;
            } else {
                // 采集脚本留下的 “A、B”“A,B”“A B” 三种多答案写法
                $tokens = preg_split('/[,，、\s]+/u', $text) ?: [];
            }
        }
        $tokens = array_map(fn($token) => is_array($token) ? '' : strtoupper(trim((string)$token)), $tokens);
        return array_values(array_unique(array_filter($tokens, fn($token) => $token !== '')));
    }

    /**
     * @notes 取选项的正确性：自身标记优先，完全无标记时才按答案推导
     */
    private static function resolve(array $option, array $answers): bool
    {
        foreach (['is_check', 'is_correct'] as $field) {
            if (array_key_exists($field, $option)) {
                return self::flagToBool($option[$field]);
            }
        }
        if (empty($answers)) {
            return false;
        }
        $check = strtoupper(trim((string)($option['check'] ?? '')));
        return $check !== '' && in_array($check, $answers, true);
    }

    /**
     * @notes 单值标记转布尔：仅 1 / "1" / "true" / true 记为正确，其余（0、"0"、""、null）均为否
     */
    private static function flagToBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return $value == 1;
        }
        if (is_string($value)) {
            return in_array(strtolower(trim($value)), ['1', 'true'], true);
        }
        return false;
    }
}
