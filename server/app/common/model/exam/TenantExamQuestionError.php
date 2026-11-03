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
use app\common\model\exam\TenantExamQuestionErrorLog;
use think\model\concern\SoftDelete;


class TenantExamQuestionError extends BaseModel
{
    use  SoftDelete;

    protected $name = 'tenant_exam_question_error';

    protected $deleteTime = 'delete_time';

    // 定义关联模型
    public function examLibrary()
    {
        return $this->hasOne(TenantExamLibrary::class, 'uid', 'library_uid');
    }

    //查询已消灭错题的数量
    public function getEliminatedErrorCountAttr($value, $data): int
    {
        try {
            return TenantExamQuestionErrorLog::query()->where([
                ['question_error_uid', '=', $data['id']],
                ['new_status', '=', 1] // 只统计已消灭状态的记录
            ])->count();
        } catch (\Exception $e) {
            \think\facade\Log::error('获取已消灭错题数量失败: ' . $e->getMessage());
            return 0;
        }
    }
    
    // 定义与消灭日志的关联关系
    public function errorEliminateLogs()
    {
        return $this->hasMany(TenantExamQuestionErrorLog::class, 'question_error_uid', 'id');
    }
}