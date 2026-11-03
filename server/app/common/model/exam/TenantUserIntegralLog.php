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
use think\model\concern\SoftDelete;

/**
 * 积分日志模型
 * Class TenantUserIntegralLog
 * @package app\common\model\exam
 */
class TenantUserIntegralLog extends BaseModel
{
    // 软删除支持
    use SoftDelete;
    
    protected $name = 'tenant_user_integral_log';
    
    // 软删除字段
    protected $deleteTime = 'delete_time';
    
}