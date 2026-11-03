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
 * corrections验证器
 * Class TenantExamQuestionCorrectionsValidate
 * @package app\tenantapi\validate\exam
 */
class TenantExamQuestionCorrectionsValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'question_uid' => 'require',
        'question_name' => 'require',
        'correction_reason' => 'require',
        'user_id' => 'require',
        'user_nickname' => 'require',
        'platform_feedback' => 'max:1000',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'question_uid' => '题目ID',
        'question_name' => '题目名称',
        'correction_reason' => '纠错原因',
        'user_id' => '用户ID',
        'user_nickname' => '用户昵称',
        'platform_feedback' => '平台反馈',
    ];


    /**
     * @notes 添加场景
     * @return TenantExamQuestionCorrectionsValidate
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function sceneAdd()
    {
        return $this->only(['question_uid','question_name','correction_reason','user_id','user_nickname']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamQuestionCorrectionsValidate
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function sceneEdit()
    {
        return $this->only(['id','platform_feedback']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamQuestionCorrectionsValidate
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamQuestionCorrectionsValidate
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}