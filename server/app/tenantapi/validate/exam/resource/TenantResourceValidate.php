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
 * 资源管理验证器
 * Class TenantResourceValidate
 * @package app\platform\validate\resource
 */
class TenantResourceValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'           => 'require',
        'title'        => 'require',
        'is_show'      => 'require',
        'sort'         => 'require',
        'image'        => 'require',
        'remark'       => 'require',
        'category_uid' => 'require',
        'author'       => 'require',
        'free_state'   => 'require',
        'year'         => 'require',
        'file_url'     => 'require'
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'           => 'id',
        'title'        => '资源名称',
        'is_show'      => '上架装',
        'sort'         => '显示权重',
        'image'        => '资源封面',
        'remark'       => '资源描述',
        'category_uid' => '资源分类',
        'author'       => '资源作者',
        'free_state'   => '付费状态',
        'year'         => '资源年份',
        'file_url'     => '附件资源',
    ];


    /**
     * @notes 添加场景
     * @return TenantResourceValidate
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function sceneAdd(): TenantResourceValidate
    {
        return $this->only(['title', 'is_show', 'sort', 'image', 'remark', 'category_parent_uid', 'category_uid', 'exam_category_uid', 'author', 'free_state', 'integral', 'year', 'file_input_type', 'file_url']);
    }


    /**
     * @notes 编辑场景
     * @return TenantResourceValidate
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function sceneEdit(): TenantResourceValidate
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'image', 'remark', 'category_parent_uid', 'category_uid', 'exam_category_uid', 'author', 'free_state', 'integral', 'year', 'file_input_type', 'file_url']);
    }


    /**
     * @notes 删除场景
     * @return TenantResourceValidate
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function sceneDelete(): TenantResourceValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantResourceValidate
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function sceneDetail(): TenantResourceValidate
    {
        return $this->only(['id']);
    }

    /**
     * @notes 复制场景
     * @return TenantResourceValidate
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function sceneCopy(): TenantResourceValidate
    {
        return $this->only(['id']);
    }

    /**
     * @notes 批量修改附件链接场景
     * @return TenantResourceValidate
     * @author 精解析答题
     */
    public function sceneBatchUpdateFileUrl(): TenantResourceValidate
    {
        return $this->only(['id', 'file_url']);
    }

}