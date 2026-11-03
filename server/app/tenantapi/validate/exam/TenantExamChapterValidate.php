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
 * 题库章节验证器
 * Class TenantExamChapterValidate
 * @package app\platform\validate\exam
 */
class TenantExamChapterValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'                      => 'require',
        'title'                   => 'require',
        'is_show'                 => 'require',
        'sort'                    => 'require',
        'library_uid' => "require",
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'                      => '数据编号',
        'title'                   => '章节名称',
        'is_show'                 => '显示状态',
        'sort'                    => '显示权重',
        'library_uid' => '题库编号'
    ];


    /**
     * @notes 添加场景
     * @return TenantExamChapterValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneAdd(): TenantExamChapterValidate
    {
        return $this->only(['title', 'is_show', 'sort', 'library_uid']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamChapterValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneEdit(): TenantExamChapterValidate
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'library_uid']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamChapterValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneDelete(): TenantExamChapterValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamChapterValidate
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function sceneDetail(): TenantExamChapterValidate
    {
        return $this->only(['id']);
    }

}