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
use app\common\model\exam\TenantExamQuestionCorrections;
use app\common\lists\ListsSearchInterface;


/**
 * corrections列表
 * Class TenantExamQuestionCorrectionsLists
 * @package app\tenantapi\listsexam
 */
class TenantExamQuestionCorrectionsLists extends BaseAdminDataLists implements ListsSearchInterface
{

    private const SORT_FIELDS = ['id', 'create_time', 'feedback_time', 'exam_type'];


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function setSearch(): array
    {
        return [
            '=' => ['question_uid', 'user_id', 'exam_type'],
            '%like%' => ['question_name', 'correction_reason', 'user_nickname'],
        ];
    }


    /**
     * @notes 获取corrections列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function lists(): array
    {
        $list = $this->searchQuery()
            ->field(['id', 'library_uid', 'question_uid', 'question_name', 'exam_type', 'correction_type', 'correction_reason', 'correction_image', 'user_id', 'user_nickname', 'platform_feedback', 'feedback_time', 'create_time'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order($this->resolveOrder(['id' => 'desc']))
            ->select()
            ->toArray();

        foreach ($list as &$item) {
            $item['question_name'] = $this->plainText($item['question_name'] ?? '', 100);
            $item['correction_reason'] = $this->plainText($item['correction_reason'] ?? '', 200);
            $item['correction_type'] = $this->normalizeTypes($item['correction_type'] ?? []);
            $item['correction_images'] = $this->splitImages((string)($item['correction_image'] ?? ''));
            $item['is_replied'] = !empty($item['platform_feedback']);
            unset($item['correction_image']);
        }
        unset($item);

        return $list;
    }


    /**
     * @notes 获取corrections数量
     * @return int
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function count(): int
    {
        return $this->searchQuery()->count();
    }


    /**
     * @notes 列表与统计共用的查询条件
     * @return \think\db\Query
     */
    private function searchQuery()
    {
        $query = TenantExamQuestionCorrections::where($this->searchWhere);

        // 纠错类型（JSON 数组列，精确匹配数组元素）
        $correctionType = trim((string)($this->params['correction_type'] ?? ''));
        if ($correctionType !== '') {
            $query->whereRaw('JSON_CONTAINS(correction_type, ?)', [json_encode($correctionType, JSON_UNESCAPED_UNICODE)]);
        }

        // 回复状态：1-已回复，0-未回复
        $replyStatus = (string)($this->params['reply_status'] ?? '');
        if ($replyStatus === '1') {
            $query->where('platform_feedback', '<>', '');
        } elseif ($replyStatus === '0') {
            $query->where(function ($sub) {
                $sub->whereNull('platform_feedback')->whereOr('platform_feedback', '');
            });
        }

        // 提交时间区间
        $createStart = trim((string)($this->params['create_start'] ?? ''));
        $createEnd = trim((string)($this->params['create_end'] ?? ''));
        if ($createStart !== '' && $createEnd !== '') {
            $query->whereBetween('create_time', [$createStart . ' 00:00:00', $createEnd . ' 23:59:59']);
        } elseif ($createStart !== '') {
            $query->where('create_time', '>=', $createStart . ' 00:00:00');
        } elseif ($createEnd !== '') {
            $query->where('create_time', '<=', $createEnd . ' 23:59:59');
        }

        return $query;
    }


    /**
     * @notes 解析排参，非法字段回退默认排序
     * @param array $default
     * @return array
     */
    private function resolveOrder(array $default): array
    {
        $field = trim((string)($this->params['field'] ?? ''));
        $orderBy = strtolower(trim((string)($this->params['order_by'] ?? '')));
        if (!in_array($field, self::SORT_FIELDS, true) || !in_array($orderBy, ['asc', 'desc'], true)) {
            return $default;
        }
        $result = [$field => $orderBy];
        foreach ($default as $key => $value) {
            if ($key !== $field) {
                $result[$key] = $value;
            }
        }
        return $result;
    }


    /**
     * @notes 题干转纯文本并截断
     * @param string $html
     * @param int $length
     * @return string
     */
    private function plainText(string $html, int $length = 0): string
    {
        if ($html === '') {
            return '';
        }
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string)preg_replace('/\s+/u', ' ', $text));
        if ($length > 0 && mb_strlen($text, 'UTF-8') > $length) {
            $text = mb_substr($text, 0, $length, 'UTF-8') . '...';
        }
        return $text;
    }


    /**
     * @notes 纠错类型统一为字符串数组
     * @param mixed $types
     * @return array
     */
    private function normalizeTypes($types): array
    {
        if ($types instanceof \stdClass) {
            $types = get_object_vars($types);
        }
        if (is_string($types)) {
            $decoded = json_decode($types, true);
            $types = is_array($decoded) ? $decoded : ($types === '' ? [] : [$types]);
        }
        if (!is_array($types)) {
            return [];
        }
        return array_values(array_filter(array_map('strval', $types), function ($item) {
            return $item !== '';
        }));
    }


    /**
     * @notes 纠错图片拆分（兼容逗号/竖线分隔）
     * @param string $images
     * @return array
     */
    private function splitImages(string $images): array
    {
        if ($images === '') {
            return [];
        }
        $result = preg_split('/[,|]/', $images) ?: [];
        return array_values(array_filter(array_map('trim', $result), function ($item) {
            return $item !== '';
        }));
    }

}