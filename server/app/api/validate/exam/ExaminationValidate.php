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

class ExaminationValidate extends BaseValidate
{
    protected $rule = [
        // 模拟考试提交配置
        'score'              => 'require',
        'option_type_config' => 'require',
        'exam_time'          => 'require|number',
        'checkbox_type'      => 'require|in:1,2',
        'option_type'        => 'require|in:1,2',
        'library_uid'       => 'require',
    ];

    protected $message = [
        'score.require'              => '及格分数不能为空',
        'option_type_config.require' => '题型配置不能为空',
        'exam_time.require'          => '考试时间不能为空',
        'exam_time.number'           => '考试时间格式不正确',
        'checkbox_type.require'      => '多选题得分模式不能为空',
        'checkbox_type.in'           => '多选题得分模式格式错误',
        'option_type.require'        => '选项顺序不能为空',
        'option_type.in'             => '选项顺序格式错误',
        'library_uid.require'       => '题库编号不能为空',
    ];

    /**
     * 模拟考试配置提交
     * @return ExaminationValidate
     */
    public function sceneMock(): ExaminationValidate
    {
        return $this->only(['score', 'option_type_config', 'exam_time', 'checkbox_type', 'option_type', 'library_uid']);
    }
}