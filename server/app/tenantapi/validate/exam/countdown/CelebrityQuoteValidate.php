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
use app\common\model\exam\countdown\TenantExamCelebrityQuote;

/**
 * 名人名言验证器
 * Class CelebrityQuoteValidate
 * @package app\tenantapi\validate\exam\countdown
 */
class CelebrityQuoteValidate extends BaseValidate
{
    protected $rule = [
        'id' => 'require|checkCelebrityQuote',
        'content' => 'require|length:1,500',
        'category' => 'length:0,50',
    ];

    protected $message = [
        'id.require' => 'id不能为空',
        'content.require' => '内容不能为空',
        'content.length' => '内容长度须在1-500位字符',
        'category.length' => '分类长度不能超过50位字符',
    ];

    /**
     * @notes  添加场景
     * @return CelebrityQuoteValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneAdd()
    {
        return $this->only(['content', 'category']);
    }

    /**
     * @notes  详情场景
     * @return CelebrityQuoteValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  编辑场景
     * @return CelebrityQuoteValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneEdit()
    {
        return $this->only(['id', 'content', 'category']);
    }

    /**
     * @notes  删除场景
     * @return CelebrityQuoteValidate
     * @author likeadmin
     * @date 2024/01/08
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }

    /**
     * @notes  检查指定名人名言是否存在
     * @param $value
     * @return bool|string
     * @author likeadmin
     * @date 2024/01/08
     */
    public function checkCelebrityQuote($value)
    {
        $quote = TenantExamCelebrityQuote::findOrEmpty($value);
        if ($quote->isEmpty()) {
            return '名人名言不存在';
        }
        return true;
    }
}
