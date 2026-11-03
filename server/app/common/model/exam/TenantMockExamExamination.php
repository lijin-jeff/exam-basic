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

namespace app\common\model\exam;


use app\common\model\BaseModel;
use think\model\concern\SoftDelete;


/**
 * 考试管理模型
 * Class TenantExamExamination
 * @package app\common\model\exam
 */
class TenantMockExamExamination extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_mock_examination';

    protected $deleteTime = 'delete_time';

    /**
     * 题库信息
     * @return \think\model\relation\BelongsTo
     */
    public function question(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamLibrary::class, 'question_uid', 'uid');
    }

    /**
     * 处理错题选项格式
     * @param $value
     * @return array
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function getErrorOptionAttr($value): array
    {
        if (empty($value)) return [];
        return json_decode($value, true);
    }
}