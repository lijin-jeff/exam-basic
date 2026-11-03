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
 * integralSetting验证器
 * Class TenantIntegralSettingsValidate
 * @package app\tenantapi\validate\exam
 */
class TenantIntegralSettingsValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
    ];


    /**
     * @notes 添加场景
     * @return TenantIntegralSettingsValidate
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function sceneAdd()
    {
        return $this->remove('id', true);
    }


    /**
     * @notes 编辑场景
     * @return TenantIntegralSettingsValidate
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function sceneEdit()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 删除场景
     * @return TenantIntegralSettingsValidate
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantIntegralSettingsValidate
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}