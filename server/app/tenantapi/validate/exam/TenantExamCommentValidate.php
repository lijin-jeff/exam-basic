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

namespace app\tenantapi\validate\exam;


use app\common\validate\BaseValidate;


/**
 * comment验证器
 * Class TenantExamCommentValidate
 * @package app\tenantapi\validate\exam
 */
class TenantExamCommentValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'user_id' => 'require',
        'qid' => 'require',
        'content' => 'require',
        'comments' => 'require',
        'likes' => 'require',
        'ip' => 'require',
        'subscribe' => 'require',
        'create_time' => 'require',
        'update_time' => 'require',
        'status' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'user_id' => '用户ID',
        'qid' => '试题ID',
        'content' => '内容',
        'comments' => '评论数',
        'likes' => '点赞数',
        'ip' => 'IP地址',
        'subscribe' => '订阅',
        'create_time' => '创建时间',
        'update_time' => '更新时间',
        'status' => '状态',
    ];


    /**
     * @notes 添加场景
     * @return TenantExamCommentValidate
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function sceneAdd()
    {
        return $this->only(['user_id','qid','content','comments','likes','ip','subscribe','create_time','update_time','status']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamCommentValidate
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function sceneEdit()
    {
        return $this->only(['id','user_id','qid','content','comments','likes','ip','subscribe','create_time','update_time','status']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamCommentValidate
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamCommentValidate
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 状态变更场景（列表行内直接切换显示状态）
     * @return TenantExamCommentValidate
     */
    public function sceneStatus()
    {
        return $this->only(['id', 'status']);
    }

}