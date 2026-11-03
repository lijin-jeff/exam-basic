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

namespace app\tenantapi\validate\exam\countdown;

use app\common\validate\BaseValidate;
use app\common\model\exam\countdown\TenantExamCountdown;

/**
 * 倒计时验证器
 * Class CountdownValidate
 * @package app\tenantapi\validate\exam\countdown
 */
class CountdownValidate extends BaseValidate
{
    protected $rule = [
        'id' => 'require|checkCountdown',
        'title' => 'require|length:1,255',
        'target_date' => 'require|date',
        'status' => 'require|in:0,1',
        'sort' => 'number',
    ];

    protected $message = [
        'id.require' => 'id不能为空',
        'title.require' => '标题不能为空',
        'title.length' => '标题长度须在1-255位字符',
        'target_date.require' => '目标日期不能为空',
        'target_date.date' => '目标日期格式不正确',
        'status.require' => '状态不能为空',
        'status.in' => '状态值不合法',
        'sort.number' => '排序必须为数字',
    ];

    /**
     * @notes  添加场景
     * @return CountdownValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneAdd()
    {
        return $this->only(['title', 'target_date', 'description', 'status', 'sort']);
    }

    /**
     * @notes  详情场景
     * @return CountdownValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  更改状态场景
     * @return CountdownValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneStatus()
    {
        return $this->only(['id', 'status']);
    }

    /**
     * @notes  编辑场景
     * @return CountdownValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneEdit()
    {
        return $this->only(['id', 'title', 'target_date', 'description', 'status', 'sort']);
    }

    /**
     * @notes  删除场景
     * @return CountdownValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  检查指定倒计时是否存在
     * @param $value
     * @return bool|string
     * @author likeadmin
     * @date 2024/01/08
     */
    public function checkCountdown($value)
    {
        $countdown = TenantExamCountdown::findOrEmpty($value);
        if ($countdown->isEmpty()) {
            return '倒计时不存在';
        }
        return true;
    }
}
