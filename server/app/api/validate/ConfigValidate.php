<?php
declare(strict_types=1);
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

namespace app\api\validate;

use app\common\validate\BaseValidate;

class ConfigValidate extends BaseValidate
{
    protected $rule = [
        'client'   => 'require',
        'position' => 'require',
        'type'     => 'require',
    ];

    protected $message = [
        'client.require'   => '平台参数缺失',
        'position.require' => '平台参数缺失',
        'type.require'     => '类型参数缺失',
    ];

    /**
     * 图片配置验证
     * @return ConfigValidate
     * @link 精解析答题
     * @email 精解析答题.com
     * @date 2025/5/2 18:06
   精解析答题精解析答题 <精解析答题.com>
     */
    public function scenePlatform(): ConfigValidate
    {
        return $this->only(['platform', 'type', 'client']);
    }
}