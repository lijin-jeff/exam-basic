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

namespace app\tenantapi\validate\exam;


use app\common\validate\BaseValidate;


/**
 * integral验证器
 * Class TenantUserIntegralLogValidate
 * @package app\tenantapi\validate\exam
 */
class TenantUserIntegralLogValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'user_id' => 'require',
        'action' => 'require',
        'change_amount' => 'require',
        'title' => 'require',
        'change_type' => 'require',
        'action_type' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'user_id' => '用户ID',
        'action' => '动作',
        'change_amount' => '变动数量',
        'title' => '积分名称',
        'change_type' => '变动类型',
        'action_type' => '操作类型',
    ];


    /**
     * @notes 添加场景
     * @return TenantUserIntegralLogValidate
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function sceneAdd()
    {
        return $this->only(['user_id','action','change_amount','title','change_type','action_type']);
    }


    /**
     * @notes 编辑场景
     * @return TenantUserIntegralLogValidate
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function sceneEdit()
    {
        return $this->only(['id','user_id','action','change_amount','title','change_type','action_type']);
    }


    /**
     * @notes 删除场景
     * @return TenantUserIntegralLogValidate
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantUserIntegralLogValidate
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}