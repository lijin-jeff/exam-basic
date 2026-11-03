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
use app\api\lists\exam\VersionUpdateLists;
use app\api\logic\exam\VersionUpdateLogic;

class VersionUpdateController extends BaseApiController
{
    public array $notNeedLogin = ['versionUpdateList', 'versionUpdateContent'];

    /**
     * 版本更新列表
     * @email 
     * @link 
     * @author 精解析答题
     * @return \think\response\Json
     */
    public function versionUpdateList(): \think\response\Json   
    {
        return $this->success('版本更新列表查询成功', (new VersionUpdateLists())->lists());
    }

    /**
     * 版本更新详情
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function versionUpdateContent(): \think\response\Json
    {
       $params = $this->request->param();
        return $this->success('版本更新详情查询成功', VersionUpdateLogic::versionUpdateContent($params));
    }

    /**
     * 版本更新订阅状态
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function versionUpdateSubscribeStatus(): \think\response\Json
    {
        $params = $this->request->param();
        $params['user_uid'] = $this->userId;
        return $this->success('版本更新订阅状态查询成功', ['status' => VersionUpdateLogic::versionUpdateSubscribeStatus($params)]);
    }

}