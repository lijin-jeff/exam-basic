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

namespace app\common\model\user;

use app\common\model\BaseModel;

/**
 * 用户消息模型
 * Class UserMessage
 * @package app\common\model\user
 */
class UserMessage extends BaseModel
{
    protected $name = 'user_message';
    
    // 禁用租户ID全局作用域（消息表是用户维度，不需要租户隔离）
    protected $globalScope = [];

    // 消息类型常量
    const TYPE_COMMENT_REPLY = 1;    // 评论回复
    const TYPE_COMMENT_LIKE = 2;     // 评论点赞
    const TYPE_COMMENT_REWARD = 3;   // 评论赞赏
    const TYPE_SYSTEM = 4;           // 系统通知

    // 子类型常量
    const SUBTYPE_ARTICLE_COMMENT = 'article_comment';      // 文章评论
    const SUBTYPE_QUESTION_COMMENT = 'question_comment';    // 试题评论
    const SUBTYPE_INTEGRAL_CHANGE = 'integral_change';      // 积分变化
    const SUBTYPE_VIP_REMIND = 'vip_remind';                // 会员提醒
    const SUBTYPE_VIP_CHANGE = 'vip_change';                // 会员变更
    const SUBTYPE_WEEKLY_SUMMARY = 'weekly_summary';        // 每周总结
    const SUBTYPE_RESOURCE_ADD = 'resource_add';            // 资料添加
    const SUBTYPE_ARTICLE_ADD = 'article_add';              // 文章添加
    const SUBTYPE_QUESTION_ADD = 'question_add';            // 试题添加
    const SUBTYPE_VERSION_UPDATE = 'version_update';          // 版本更新

    /**
     * @notes 获取器 - extra字段JSON解析
     */
    public function getExtraAttr($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    /**
     * @notes 修改器 - extra字段JSON编码
     */
    public function setExtraAttr($value)
    {
        return is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
    }

    /**
     * @notes 关联发送者用户信息
     */
    public function sender()
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'sender_id')
            ->field('id,nickname,avatar')
            ->bind(['sender_nickname' => 'nickname', 'sender_avatar' => 'avatar']);
    }

    /**
     * @notes 关联接收者用户信息
     */
    public function receiver()
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,nickname,avatar');
    }
}
