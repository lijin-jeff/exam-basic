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

namespace app\api\controller\exam;

use app\api\controller\BaseApiController;
use app\api\lists\exam\HelpLists;
use app\api\logic\exam\HelpLogic;

class HelpController extends BaseApiController
{
    public array $notNeedLogin = ['helpList', 'helpContent'];

    /**
     * 帮助中心列表
     * @email 
     * @link 
     * @author 精解析答题
     * @return \think\response\Json
     */
    public function helpList(): \think\response\Json
    {
        return $this->success('帮助中心列表查询成功', (new HelpLists())->lists());
    }

    /**
     * 帮助中心详情
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function helpContent(): \think\response\Json
    {
       $params = $this->request->param();
        return $this->success('帮助中心详情查询成功', HelpLogic::helpContent($params));
    }

}