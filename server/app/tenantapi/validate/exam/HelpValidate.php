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
use app\common\model\exam\Help;

/**
 * 帮助中心验证
 * Class HelpValidate
 * @package app\tenantapi\validate\exam
 */
class HelpValidate extends BaseValidate
{
    protected $rule = [
        'id' => 'require|checkHelp',
        'title' => 'require|length:1,255',
        'is_show' => 'require|in:0,1',
    ];

    protected $message = [
        'id.require' => 'id不能为空',
        'title.require' => '标题不能为空',
        'title.length' => '标题长度须在1-255位字符',
    ];

    /**
     * @notes  添加场景
     * @return HelpValidate
     * @author heshihu
     * @date 2022/2/22 9:57
     */
    public function sceneAdd()
    {
        return $this->remove(['id'])
            ->remove('id','require|checkHelp');
    }

    /**
     * @notes  详情场景
     * @return HelpValidate
     * @author heshihu
     * @date 2022/2/22 10:15
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  更改状态场景
     * @return HelpValidate
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public function sceneStatus()
    {
        return $this->only(['id', 'is_show']);
    }

    public function sceneEdit()
    {
    }

    /**
     * @notes  删除场景
     * @return HelpValidate 
     * @author heshihu
     * @date 2022/2/22 10:17
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  检查指定帮助中心是否存在
     * @param $value
     * @return bool|string
     * @author heshihu
     * @date 2022/2/22 10:11
     */
    public function checkHelp($value)
    {
        $help = Help::findOrEmpty($value);
        if ($help->isEmpty()) {
            return '帮助中心不存在';
        }
        return true;
    }

}