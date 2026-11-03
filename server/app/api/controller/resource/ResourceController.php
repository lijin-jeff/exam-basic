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
namespace app\api\controller\resource;

use app\api\controller\BaseApiController;
use app\api\logic\resource\ResourceLogic;
use app\api\validate\CommonValidate;

class ResourceController extends BaseApiController
{
    public array $notNeedLogin = ['categoryList', 'resourceContent', 'resourceList'];

    /**
     * 资源分类树
     * @return \think\response\Json
     */
    public function categoryList(): \think\response\Json
    {
        $params = $this->request->param();
        return $this->success('分类查询成功', ResourceLogic::categoryList($params));
    }

    /**
     * 资源列表
     * @email 
     * @link 
     * @author 精解析答题
     * @return \think\response\Json
     */
    public function resourceList(): \think\response\Json
    {

       $params = (new CommonValidate())->get()->goCheck('page');
        return $this->success('资源查询成功', ResourceLogic::resourceList($params));
    }

    /**
     * 资源详情
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function resourceContent(): \think\response\Json
    {
       $params = (new CommonValidate())->get()->goCheck('uid');
       $params['user_uid'] = $this->userId;
        return $this->success('资源查询成功', ResourceLogic::resourceContent($params));
    }

    /**
     * 资源下载
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function resourceDownload(): \think\response\Json
    {
       $params = (new CommonValidate())->get()->goCheck('uid');
       $params['user_uid'] = $this->userId;
       $result = ResourceLogic::resourceDownload($params);
       if ($result) {
           return $this->success('资源下载成功', $result);
       }
       return $this->fail(ResourceLogic::getError());
    }

    /**
     * 签发激励视频广告一次性下载 token（登录后调用，绑定 user+resource，120s 有效）
     * 广告播完前端再调 resourceDownload 并带上 ad_token
     * @return \think\response\Json
     */
    public function issueAdToken(): \think\response\Json
    {
       $params = (new CommonValidate())->get()->goCheck('uid');
       $params['user_uid'] = $this->userId;
       $result = ResourceLogic::adIssueToken($params);
       if ($result) {
           return $this->success('ok', $result);
       }
       return $this->fail(ResourceLogic::getError());
    }
    
    /**
     * 积分下载资源
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function resourceDownloadPoints(): \think\response\Json
    {
       $params = (new CommonValidate())->get()->goCheck('uid');
       $params['user_uid'] = $this->userId;
        $result = ResourceLogic::resourceDownloadPoints($params);
        if($result) {
            return $this->success('资源下载成功', $result);
        }
        return $this->fail(ResourceLogic::getError());
    }

    /**
     * 资源收藏
     * @return \think\response\Json
     * @link 
     * @email 
     * @author 精解析答题
     */
    public function resourceCollection(): \think\response\Json
    {
       $params = (new CommonValidate())->post()->goCheck('uid');
       $params['user_uid'] = $this->userId;
        if (ResourceLogic::resourceCollection($params)) {
            return $this->success('收藏成功');
        }
        return $this->fail(ResourceLogic::getError());
    }
}