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
 * 评论赞赏模型
 * Class TenantExamCommentReward
 * @package app\common\model\exam
 */
class TenantExamCommentReward extends BaseModel
{
    protected $name = 'tenant_exam_comment_reward';

    // 赞赏类型常量
    const TYPE_QUESTION = 1;  // 试题评论赞赏
    const TYPE_ARTICLE = 2;   // 文章评论赞赏

    /**
     * @notes 关联评论信息
     */
    public function comment()
    {
        return $this->hasOne(\app\common\model\exam\TenantExamComment::class, 'id', 'comment_id')
            ->field('id,user_id,content,qid,type');
    }

    /**
     * @notes 关联赞赏者用户信息
     */
    public function user()
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,nickname,avatar');
    }

    /**
     * @notes 关联被赞赏者用户信息
     */
    public function commentUser()
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'comment_user_id')
            ->field('id,nickname,avatar');
    }

    /**
     * @notes 关联试题信息
     */
    public function question()
    {
        return $this->hasOne(\app\common\model\exam\TenantExamQuestion::class, 'id', 'qid')
            ->field('id,title');
    }

    /**
     * @notes 关联文章信息
     */
    public function article()
    {
        return $this->hasOne(\app\common\model\article\Article::class, 'id', 'qid')
            ->field('id,title');
    }
}
