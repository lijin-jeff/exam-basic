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

use app\common\model\exam\TenantExamKnowledge;
use app\common\validate\BaseValidate;


/**
 * 试题管理验证器
 * Class TenantExamQuestionValidate
 * @package app\platform\validate\exam
 */
class TenantExamQuestionValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'                      => 'require',
        'library_uid' => 'require',
        'title'                   => 'require|checkTitle',
        'option'                  => 'require',
        'integral'                => 'require',
        'score'                   => 'require',
        'answer'                  => 'require',
        'exam_type'               => 'require|in:1,2,3,4,5,6,7,8',
        'sort'                    => 'require',
        'is_show'                 => 'require',
        'exam_level'                   => 'require',
        // 真题题号：非必填（ThinkPHP 中除 require/must 外的规则在值为 null 或空字符串时会自动跳过，
        // 框架并没有 optional 规则，写 'optional|xxx' 会被当成正则 /^optional$/ 导致恒校验失败）
        'real_no'                 => 'integer|egt:0',
        'knowledge_uid'           => 'array|max:3',
        'label_uid'               => 'array|max:3',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'                      => 'id',
        'library_uid' => '试题题库',
        'title'                   => '试题题干',
        'option'                  => '试题选项',
        'integral'                => '试题积分',
        'score'                   => '试题分值',
        'exam_type'               => '试题题型',
        'sort'                    => '显示权重',
        'is_show'                 => '显示状态',
        'exam_level'                   => '试题难度',
        'real_no'                 => '真题题号',
        'knowledge_uid'           => '试题关联知识点',
        'label_uid'               => '试题关联标签',
    ];

    /**
     * @return TenantExamQuestionValidate
     * @link 
     * @email 
     * @date 2025/4/13 02:56
     * @author 精解析答题 <>
     */
    public function sceneList(): TenantExamQuestionValidate
    {
        return $this->only(["library_uid"]);
    }

    /**
     * @notes 添加场景
     * @return TenantExamQuestionValidate
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function sceneAdd(): TenantExamQuestionValidate
    {
        return $this->only(['library_uid', 'title', 'option', 'integral', 'score', 'exam_type', 'sort', 'is_show', 'exam_level', 'real_no']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamQuestionValidate
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function sceneEdit(): TenantExamQuestionValidate
    {
        return $this->only(['id', 'library_uid', 'title', 'option', 'integral', 'score', 'exam_type', 'sort', 'is_show', 'exam_level', 'real_no']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamQuestionValidate
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function sceneDelete(): TenantExamQuestionValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamQuestionValidate
     * @author 精解析答题
     * @date 2025/04/10 19:22
     */
    public function sceneDetail(): TenantExamQuestionValidate
    {
        return $this->only(['id']);
    }

    /**
     * @param $value
     * @return bool|string
     * @link 
     * @email 
     * @date 2025/4/13 03:47
     * @author 精解析答题 <>
     */
    public function checkTitle($value)
    {
        $title = strip_tags(html_entity_decode($value));
        if (empty($title)) {
            return "试题题干不能为空";
        }
        return true;
    }

}