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

namespace app\tenantapi\validate\user;

use app\common\enum\user\AccountLogEnum;
use app\common\model\user\User;
use app\common\validate\BaseValidate;

/**
 * 调整用户钱包验证器
 * Class AdjustUserMoney
 * @package app\tenantapi\validate\user
 */
class AdjustUserMoney extends BaseValidate
{

    protected $rule = [
        'user_id' => 'require',
        'action' => 'require|in:' . AccountLogEnum::INC . ',' .AccountLogEnum::DEC,
        'num' => 'require|gt:0|checkMoney',
        'remark' => 'max:128',
    ];

    protected $message = [
        'id.require' => '请选择用户',
        'action.require' => '请选择调整类型',
        'action.in' => '调整类型错误',
        'num.require' => '请输入调整数量',
        'num.gt' => '调整余额必须大于零',
        'remark' => '备注不可超过128个符号',
    ];


    protected function checkMoney($vaule, $rule, $data)
    {
        $user = User::find($data['user_id']);
        if (empty($user)) {
            return '用户不存在';
        }

        if (1 == $data['action']) {
            return true;
        }

        $surplusMoeny = $user->user_money - $vaule;
        if ($surplusMoeny < 0) {
            return '用户可用余额仅剩' . $user->user_money;
        }

        return true;
    }


}