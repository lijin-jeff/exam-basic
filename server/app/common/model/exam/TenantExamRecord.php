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
 * 做题记录表模型
 * Class TenantExamRecord
 * @package app\common\model\exam
 */
class TenantExamRecord extends BaseModel
{
    use SoftDelete;
    protected $name = 'tenant_exam_mock_examination';
    protected $deleteTime = 'delete_time';

    /**
     * @notes 关联用户uid
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function user()
    {
        // 限定字段：with('user') 不能把 mobile/password 等敏感列一起带出（B7 同类）
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_uid')
            ->field('id,sn,nickname,avatar');
    }

    /**
     * @notes 关联题库试题uid
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function question()
    {
        return $this->hasOne(\app\common\model\exam\TenantExamQuestion::class, 'uid', 'question_uid');
    }

    /**
     * @notes 关联题库uid
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function library()
    {
        return $this->hasOne(\app\common\model\exam\TenantExamLibrary::class, 'uid', 'library_uid');
    }

}