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
declare (strict_types=1);

namespace app\tenantapi\validate\exam\resource;


use app\common\validate\BaseValidate;


/**
 * 资源分类验证器
 * Class TenantResourceCategoryValidate
 * @package app\platform\validate\resource
 */
class TenantResourceCategoryValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'      => 'require',
        'title'   => 'require',
        'is_show' => 'require',
        'sort'    => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'      => 'id',
        'title'   => '分类名称',
        'is_show' => '显示状态',
        'sort'    => '显示权重',
    ];


    /**
     * @notes 添加场景
     * @return TenantResourceCategoryValidate
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function sceneAdd(): TenantResourceCategoryValidate
    {
        return $this->only(['title', 'is_show', 'sort', 'parent_uid', 'exam_category_uid', 'image']);
    }


    /**
     * @notes 编辑场景
     * @return TenantResourceCategoryValidate
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function sceneEdit(): TenantResourceCategoryValidate
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'parent_uid', 'exam_category_uid', 'image']);
    }


    /**
     * @notes 删除场景
     * @return TenantResourceCategoryValidate
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function sceneDelete(): TenantResourceCategoryValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantResourceCategoryValidate
     * @author 精解析答题
     * @date 2025/06/16 23:36
     */
    public function sceneDetail(): TenantResourceCategoryValidate
    {
        return $this->only(['id']);
    }

}