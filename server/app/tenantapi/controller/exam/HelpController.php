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

namespace app\tenantapi\controller\exam;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\exam\HelpLists;
use app\tenantapi\logic\exam\HelpLogic;
use app\tenantapi\validate\exam\HelpValidate;

/**
 * 帮助中心控制器
 * Class HelpController
 * @package app\tenantapi\controller\exam
 */
class HelpController extends BaseAdminController
{

    /**
     * @notes  查看帮助中心列表
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 9:47
     */
    public function lists()
    {
        return $this->dataLists(new HelpLists());
    }

    /**
     * @notes  添加帮助中心
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 9:57
     */
    public function add()
    {

        $params = (new HelpValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        $result = HelpLogic::add($params);        
        if (false === $result) {
            return $this->fail(HelpLogic::getError());
        }
        return $this->success('添加成功', [], 1, 1);
    }

    /**
     * @notes  编辑帮助中心
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 10:12
     */
    public function edit()
    {
        $params = (new HelpValidate())->post()->goCheck('edit');
        $result = HelpLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(HelpLogic::getError());
    }

    /**
     * @notes  删除帮助中心
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 10:17
     */
    public function delete()
    {
        $params = (new HelpValidate())->post()->goCheck('delete');
        HelpLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }

    /**
     * @notes  帮助中心详情
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 10:15
     */
    public function detail()
    {
        $params = (new HelpValidate())->goCheck('detail');
        $result = HelpLogic::detail($params);
        return $this->data($result);
    }


    /**
     * @notes  更改帮助中心状态
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public function updateStatus()
    {
        $params = (new HelpValidate())->post()->goCheck('status');
        $result = HelpLogic::updateStatus($params);
        if (false === $result) {
            return $this->fail(HelpLogic::getError());
        }
        return $this->success('修改成功', [], 1, 1);
    }


}