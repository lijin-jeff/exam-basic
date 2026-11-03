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

namespace app\tenantapi\validate\exam;


use app\common\validate\BaseValidate;


/**
 * 试卷管理验证器
 * Class TenantExamPaperValidate
 * @package app\platform\validate\exam
 */
class TenantExamPaperValidate extends BaseValidate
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
        'is_rand' => 'require',
        'image'   => 'require',
        'remark'  => 'require',
        // 试卷类型：非必填（框架并没有 optional 规则，'optional|xxx' 会被当成正则 /^optional$/ 导致恒校验失败）
        'paper_type' => 'in:1,2',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'      => 'id',
        'title'   => '试卷名称',
        'is_show' => '启用状态',
        'sort'    => '显示权重',
        'is_rand' => '随机状态',
        'image'   => '试卷封面',
        'remark'  => '试卷描述',
        'paper_type' => '试卷类型',
    ];


    /**
     * @notes 添加场景
     * @return TenantExamPaperValidate
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public function sceneAdd()
    {
        return $this->only(['title', 'is_show', 'sort', 'is_rand', 'image', 'remark', 'paper_type']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamPaperValidate
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public function sceneEdit()
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'is_rand', 'image', 'remark', 'paper_type']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamPaperValidate
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamPaperValidate
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}