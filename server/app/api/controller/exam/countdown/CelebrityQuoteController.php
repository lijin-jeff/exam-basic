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

namespace app\api\controller\exam\countdown;

use app\api\controller\BaseApiController;
use app\api\logic\exam\countdown\CelebrityQuoteLogic;
use think\response\Json;

/**
 * 倒计时-名人名言控制器
 * Class CelebrityQuoteController
 * @package app\api\controller\exam\countdown 
 */
class CelebrityQuoteController extends BaseApiController
{
     public array $notNeedLogin = ['random', 'lists'];
    /**
     * 获取随机倒计时-名人名言
     * @return Json
     */
    public function random(): Json
    {
        $quote = CelebrityQuoteLogic::random();
        return $this->success('获取随机倒计时-名人名言成功', $quote['data']);
    }
    
    /**
     * 获取倒计时-名人名言列表  
     * @return Json
     */
    public function lists(): Json
    {
        $params = $this->request->get();
        $result = CelebrityQuoteLogic::lists($params);
        return $this->success('获取名人名言列表成功', $result['data']);
    }
}