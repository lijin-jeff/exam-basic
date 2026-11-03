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
 * 评论点赞模型
 * Class TenantExamCommentLike
 * @package app\common\model\exam
 */
class TenantExamCommentLike extends BaseModel
{
    
    protected $name = 'tenant_exam_comment_like';
    
    //通过comment_id关联点赞的评论
    public function comment() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\exam\TenantExamComment::class, 'id', 'comment_id');
    }
    
    /**
     * @notes 通过评论qid关联题目
     * @return \think\model\relation\HasOne
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function question() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\exam\TenantExamQuestion::class, 'id', 'qid');
    }

    //通过评论qid关联文章
    public function article() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\article\Article::class, 'id', 'qid');
    }

    /**
     * @notes 通过评论user_id关联用户
     * @return \think\model\relation\HasOne
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function user(): \think\model\relation\HasOne
    {
        // 限定字段：with('user') 不能把 mobile/password 等敏感列一起带出（B7 同类）
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,sn,nickname,avatar');
    }

}