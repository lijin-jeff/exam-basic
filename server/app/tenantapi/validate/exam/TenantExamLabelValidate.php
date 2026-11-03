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
 * 题库标签验证器
 * Class TenantExamLabelValidate
 * @package app\platform\validate\exam
 */
class TenantExamLabelValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'                      => 'require',
        'title'                   => 'max:32',
        'is_show'                 => 'in:0,1',
        'sort'                    => 'integer|between:0,1000',
        'default_checked'         => 'in:0,1',
        'is_filter'               => 'in:0,1',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'                      => '数据编号',
        'title'                   => '标签名称',
        'is_show'                 => '显示状态',
        'sort'                    => '显示权重',
        'default_checked'         => '默认选中',
        'is_filter'               => '筛选标签',

    ];


    /**
     * @notes 添加场景
     * @return TenantExamLabelValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneAdd(): TenantExamLabelValidate
    {
        return $this->only(['title', 'is_show', 'sort', 'default_checked', 'is_filter'])
            ->append(['title' => 'require', 'is_show' => 'require', 'sort' => 'require']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamLabelValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneEdit(): TenantExamLabelValidate
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'default_checked', 'is_filter'])
            ->append(['id' => 'require']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamLabelValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneDelete(): TenantExamLabelValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamLabelValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneDetail(): TenantExamLabelValidate
    {
        return $this->only(['id']);
    }

}