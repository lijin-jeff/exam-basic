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



/**
 * corrections模型
 * Class TenantExamQuestionCorrections
 * @package app\common\model\exam
 */
class TenantExamQuestionCorrections extends BaseModel
{
    
    protected $name = 'tenant_exam_question_corrections';
    
    protected $json = ['correction_type'];

    // JSON 字段取出为关联数组，缺省 false 时会被转成 stdClass，导致列表与详情取不到值
    protected $jsonAssoc = true;

    
    /**
     * @notes 关联question_id
     * @return \think\model\relation\HasOne
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function question_uid()
    {
        return $this->hasOne(\app\common\model\exam\TenantExamQuestion::class, 'id', 'question_uid');
    }

    /**
     * @notes 关联user_id
     * @return \think\model\relation\HasOne
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function user_id()
    {
        // 限定字段：整行关联会把 mobile/password 等敏感列一起带出（B7 同类）
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,sn,nickname,avatar');
    }

}