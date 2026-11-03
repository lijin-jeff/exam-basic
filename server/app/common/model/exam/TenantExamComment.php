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
 * comment模型
 * Class TenantExamComment
 * @package app\common\model\exam
 */
class TenantExamComment extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_comment';
    
    protected $deleteTime = 'delete_time';

    
    /**
     * @notes 通过评论qid关联题目
     * @return \think\model\relation\HasOne
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function question() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\exam\TenantExamQuestion::class, 'uid', 'qid')
            ->field('uid,title');
    }

    //通过评论qid关联文章
    public function article() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\article\Article::class, 'id', 'qid')
            ->field('id,title');
    }

     //通过评论qid关联资源
    public function resource() : \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\resource\TenantResource::class, 'uid', 'qid')
            ->field('uid,title');
    }

    /**
     * @notes 通过评论user_id关联用户
     * @return \think\model\relation\HasOne
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function user(): \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,nickname,avatar');
    }

    /**
     * @notes 通过评论pid关联父评论
     * @return \think\model\relation\HasMany
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function children(): \think\model\relation\HasMany
    {
        return $this->hasMany(self::class, 'pid', 'id');
    }

}