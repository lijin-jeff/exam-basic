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
namespace app\common\model\exam;

use app\common\model\BaseModel;

/**
 * 用户答题进度模型
 * Class TenantUserExamProgress
 * @package app\common\model\exam
 */
class TenantUserExamProgress extends BaseModel
{
    protected $name = 'tenant_user_exam_progress';

    /**
     * 进度数据访问器 - 自动解析JSON
     * @param mixed $value
     * @return array
     */
    public function getProgressDataAttr(mixed $value): array
    {
        if (empty($value)) {
            return [];
        }
        
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return is_array($value) ? $value : [];
    }

    /**
     * 进度数据修改器 - 自动转换为JSON
     * @param mixed $value
     * @return string
     */
    public function setProgressDataAttr(mixed $value): string
    {
        if (empty($value)) {
            return '{}';
        }
        
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        
        return is_string($value) ? $value : '{}';
    }

    /**
     * 时间戳访问器 - 统一为13位毫秒时间戳
     * @param mixed $value
     * @return int
     */
    public function getUpdatedAtAttr(mixed $value): int
    {
        if (empty($value)) {
            return 0;
        }
        
        // 如果是10位时间戳，转换为13位
        if (is_numeric($value) && $value < 10000000000) {
            return $value * 1000;
        }
        
        return (int)$value;
    }

    /**
     * 时间戳访问器 - 统一为13位毫秒时间戳
     * @param mixed $value
     * @return int
     */
    public function getCreatedAtAttr(mixed $value): int
    {
        if (empty($value)) {
            return 0;
        }
        
        // 如果是10位时间戳，转换为13位
        if (is_numeric($value) && $value < 10000000000) {
            return $value * 1000;
        }
        
        return (int)$value;
    }
}
