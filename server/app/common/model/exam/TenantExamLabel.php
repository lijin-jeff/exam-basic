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
 * 题库标签模型
 * Class TenantExamLabel
 * @package app\common\model\exam
 */
class TenantExamLabel extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_label';

    protected $deleteTime = 'delete_time';

    /**
     * 获取题库内容
     * @return \think\model\relation\BelongsTo
     */
    public function library(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamLibrary::class, 'library_uid', 'uid');
    }

    /**
     * 查询标签下的试题总数
     * @param $value
     * @param $data
     * @return int
     * @throws \think\db\exception\DbException
     * @author 精解析答题 <>
     * @link 
     * @email 
     * @date 2025/5/10 03:27
     */
    public function getExamCountAttr($value, $data): int
    {
        return TenantExamQuestion::query()->where([
            ['label_uid', '=', $data['uid']],
            ['is_show', '=', 1]
        ])->count();
    }
}