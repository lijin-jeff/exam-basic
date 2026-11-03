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

namespace app\common\model\user;

use app\common\model\BaseModel;

/**
 * 用户订阅模型
 * Class UserSubscribe
 * @package app\common\model\user
 */
class UserSubscribe extends BaseModel
{
    protected $name = 'user_subscribe';
    
    // 启用租户ID全局作用域
    protected $globalScope = ['tenant'];

        // 主键字段
    protected $pk = 'id';
    
    // 自动写入时间戳（tp8 默认识别 int 类型的 create_time/update_time）
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    // 字段类型转换（确保时间戳等字段类型正确）
    protected $type = [
        'subscribe_time' => 'integer',
        'is_pushed'      => 'boolean',
        'create_time'    => 'integer',
        'update_time'    => 'integer',
        'tenant_id'      => 'integer',
    ];
}

