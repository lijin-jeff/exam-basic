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


use app\common\model\user\User;
use app\common\validate\BaseValidate;

/**
 * 用户验证
 * Class TenantValidate
 * @package app\tenantapi\validate\user
 */
class UserValidate extends BaseValidate
{

    protected $rule = [
        'id' => 'require|checkUser',
        'field' => 'require|checkField',
        'value' => 'require',
    ];

    protected $message = [
        'id.require' => '请选择用户',
        'field.require' => '请选择操作',
        'value.require' => '请输入内容',
    ];


    /**
     * @notes 详情场景
     * @return UserValidate
     * @author 段誉
     * @date 2022/9/22 16:35
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 用户信息校验
     * @param $value
     * @param $rule
     * @param $data
     * @return bool|string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 段誉
     * @date 2022/9/22 17:03
     */
    public function checkUser($value, $rule, $data)
    {
        $userIds = is_array($value) ? $value : [$value];

        foreach ($userIds as $item) {
            if (!User::find($item)) {
                return '用户不存在！';
            }
        }
        return true;
    }


    /**
     * @notes 校验是否可更新信息
     * @param $value
     * @param $rule
     * @param $data
     * @return bool|string
     * @author 段誉
     * @date 2022/9/22 16:37
     */
    public function checkField($value, $rule, $data)
    {
        $allowField = ['account', 'sex', 'mobile', 'real_name', 'is_admin', 'is_disable', 'integral','auto_eliminate_threshold','vip_state','vip_endTime','remark'];   

        if (!in_array($value, $allowField)) {
            return '用户信息不允许更新';
        }

        switch ($value) {
            case 'account':
                //验证手机号码是否存在
                $account = User::where([
                    ['id', '<>', $data['id']],
                    ['account', '=', $data['value']]
                ])->findOrEmpty();

                if (!$account->isEmpty()) {
                    return '账号已被使用';
                }
                break;

            case 'mobile':
                // B7：详情/列表默认回掩码，避免管理员把 "138****5678" 原样提交回写覆盖真实号码
                if (false !== strpos((string)$data['value'], '*')) {
                    return '手机号为打码显示，请输入完整号码后再保存';
                }

                if (false == $this->validate($data['value'], 'mobile', $data)) {
                    return '手机号码格式错误';
                }

                //验证手机号码是否存在
                $mobile = User::where([
                    ['id', '<>', $data['id']],
                    ['mobile', '=', $data['value']]
                ])->findOrEmpty();

                if (!$mobile->isEmpty()) {
                    return '手机号码已存在';
                }
                break;

            case 'integral':
                // 行内编辑可直达积分：负数或超出 decimal(10,2) 的值会污染所有积分判定
                if (!is_numeric($data['value']) || (float)$data['value'] < 0 || (float)$data['value'] > 99999999.99) {
                    return '积分需为 0-99999999.99 之间的数字';
                }
                break;

            case 'vip_state':
                // 全系统按 vip_state=3 判定有效会员，脏值会让会员权益/发放逻辑走进未知分支
                if (!in_array((int)$data['value'], [1, 2, 3], true)) {
                    return '会员状态只能是 1-未激活、2-已过期、3-已激活';
                }
                break;

            case 'vip_endTime':
                if (!preg_match('/^\d+$/', (string)$data['value'])) {
                    return '会员到期时间需为 0 或正整数时间戳';
                }
                break;

            case 'is_disable':
                if (!in_array((string)$data['value'], ['0', '1'], true)) {
                    return '封禁状态只能是 0-正常、1-封禁';
                }
                break;
        }
        return true;
    }


}