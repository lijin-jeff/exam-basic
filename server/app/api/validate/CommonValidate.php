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

class CommonValidate extends BaseValidate
{
    protected $rule = [
        'page_no'   => 'require|number|min:1',
        'page_size' => 'require|number|min:1|max:20',
        'uid'       => 'require',
    ];

    protected $message = [
        'page_no.require'   => '页数不能为空',
        'page_no.number'    => '页数格式错误',
        'page_no.min'       => '格式格式错误',
        'page_size.require' => '分页不能为空',
        'page_size.number'  => '分页格式错误',
        'page_size.min'     => '分页格式错误',
        'page_size.max'     => '分页格式错误',
        'uid.require'       => '编号不能为空',
    ];

    public function scenePage(): CommonValidate
    {
        return $this->only(['page_no', 'page_size']);
    }

    public function sceneUid(): CommonValidate
    {
        return $this->only(['uid']);
    }
}