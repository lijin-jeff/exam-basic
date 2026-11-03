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
 * tenantSettingBanner验证器
 * Class TenantSettingBannerValidate
 * @package app\tenantapi\validate\exam
 */
class TenantSettingBannerValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'uid' => 'require',
        'title' => 'require',
        'is_show' => 'require',
        'sort' => 'require',
        'position' => 'require',
        'client' => 'require',
        'image_type' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'title' => 'title',
        'is_show' => 'is_show',
        'sort' => 'sort',
        'position' => '位置',
        'client' => '平台',
        'image_type' => '类型',
    ];


    /**
     * @notes 添加场景
     * @return TenantSettingBannerValidate
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function sceneAdd()
    {
        return $this->only(['title','is_show','sort','position','client','image_type']);
    }


    /**
     * @notes 编辑场景
     * @return TenantSettingBannerValidate
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function sceneEdit()
    {
        return $this->only(['id','title','is_show','sort','position','client','image_type']);
    }


    /**
     * @notes 删除场景
     * @return TenantSettingBannerValidate
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantSettingBannerValidate
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}