<?php
declare(strict_types=1);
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

namespace app\api\validate\exam;

use app\common\validate\BaseValidate;

class QuestionValidate extends BaseValidate
{
    protected $rule = [
        'uid'             => 'require',
        'question_count' => 'require|number',
        'chapter_uid'    => 'require',
        'library_uid'    => 'require',
        'question_uid'   => 'require',
        'action'         => 'require|in:1,2',
        'category_uid'   => 'require',
        'is_show'        => 'require|in:0,1',
    ];

    protected $message = [
        'uid.require'             => '试题不能为空',
        'question_count.require' => '试题数量不能为空',
        'question_count.number'  => '试题数量必须为数字',
        'chapter_uid.require'    => '章节编号不能为空',
        'library_uid.require'    => '题库编号不能为空',
        'question_uid.require'   => '试题编号不能为空',
        'action.require'         => '操作类型不能为空',
        'action.in'              => '操作类型错误',
        'category_uid.require'   => '题库分类编号不能为空',
        'is_show.require'        => '显示状态不能为空',
        'is_show.in'             => '显示状态错误',
    ];

    /**
     * 收藏试题
     * @return QuestionValidate
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function sceneCollection(): QuestionValidate
    {
        return $this->only(['library_uid', 'question_uid', 'action']);
    }

    /**
     * 错题移除
     * @return QuestionValidate
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function sceneError(): QuestionValidate
    {
        return $this->only(['library_uid', 'question_uid']);
    }

    /**
     * 题库详情等类型的验证
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneDetail(): QuestionValidate
    {
        return $this->only(['uid']);
    }

    /**
     * 我的纠错列表
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneMyErrorCorrectList(): QuestionValidate
    {
        return $this->only(['library_uid', 'category_uid']);
    }

    /**
     * 随机练习试题列表
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneRand(): QuestionValidate
    {
        return $this->only(['uid', 'question_count']);
    }

    /**
     * 顺序练习试题列表
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneOrder(): QuestionValidate
    {
        return $this->only(['uid']);
    }

    /**
     * 章节练习试题列表
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneChapter(): QuestionValidate
    {
        return $this->only(['uid', 'chapter_uid']);
    }

    /**
     * 显示隐藏试题
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneShow(): QuestionValidate
    {
        return $this->only(['uid', 'is_show']);
    }

    /**
     * 删除试题
     * @return QuestionValidate
     * @link 
     * @email 
     * @date 2025/5/3 23:58
     * @author 精解析答题 <>
     */
    public function sceneDelete(): QuestionValidate
    {
        return $this->only(['uid']);
    }
}