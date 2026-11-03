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

namespace app\tenantapi\controller\exam\countdown;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\exam\countdown\CountdownLists;
use app\tenantapi\logic\exam\countdown\CountdownLogic;
use app\tenantapi\validate\exam\countdown\CountdownValidate;

/**
 * 倒计时控制器
 * Class CountdownController
 * @package app\tenantapi\controller\exam\countdown
 */
class CountdownController extends BaseAdminController
{

    /**
     * @notes  查看倒计时列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function lists(): \think\response\Json     
    {
        return $this->dataLists(new CountdownLists($this->tenantId));
    }

    /**
     * @notes  添加倒计时
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function add(): \think\response\Json     
    {
        $params = (new CountdownValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        try {
            CountdownLogic::add($params);        
            return $this->success('添加成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  编辑倒计时
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function edit(): \think\response\Json     
    {
        $params = (new CountdownValidate())->post()->goCheck('edit');
        try {
            CountdownLogic::edit($params);
            return $this->success('编辑成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  删除倒计时
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function delete(): \think\response\Json     
    {
        $params = (new CountdownValidate())->post()->goCheck('delete');
        try {
            CountdownLogic::delete($params['id']);
            return $this->success('删除成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  倒计时详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function detail(): \think\response\Json     
    {
        $params = (new CountdownValidate())->goCheck('detail');
        try {
            $result = CountdownLogic::detail($params['id']);
            return $this->data($result);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes  更改倒计时状态
     * @return \think\response\Json
     * @author likeadmin
     * @date 2024/01/08
     */
    public function updateStatus(): \think\response\Json     
    {
        $params = (new CountdownValidate())->post()->goCheck('status');
        try {
            $result = CountdownLogic::updateStatus($params);
            return $this->success('修改成功', [], 1, 1);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
}
