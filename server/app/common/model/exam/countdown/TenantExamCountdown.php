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

namespace app\common\model\exam\countdown;


use app\common\model\BaseModel;

/**
 * 倒计时模型
 * Class TenantExamCountdown
 * @package app\common\model\exam\countdown
 */
class TenantExamCountdown extends BaseModel
{
    // 设置表名
    protected $name = 'tenant_exam_countdown';
    
    // 自动写入时间戳
    protected $autoWriteTimestamp = true;
    
    // 时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    
    /**
     * 计算倒计时天数
     * @param string $targetDate
     * @return int
     */
    public static function calculateDays($targetDate)
    {
        $targetTimestamp = strtotime($targetDate);
        $nowTimestamp = time();
        
        if ($targetTimestamp <= $nowTimestamp) {
            return 0;
        }
        
        $diffSeconds = $targetTimestamp - $nowTimestamp;
        return ceil($diffSeconds / (24 * 60 * 60));
    }
}