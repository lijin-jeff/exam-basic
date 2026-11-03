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
use app\tenantapi\lists\exam\TenantUserIntegralLogLists;
use app\tenantapi\logic\exam\TenantUserIntegralLogLogic;
use app\tenantapi\validate\exam\TenantUserIntegralLogValidate;


/**
 * integral控制器
 * Class TenantUserIntegralLogController
 * @package app\tenantapi\controller\exam
 */
class TenantUserIntegralLogController extends BaseAdminController
{


    /**
     * @notes 获取integral列表
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function lists()
    {
        return $this->dataLists(new TenantUserIntegralLogLists());
    }


    /**
     * @notes 添加integral
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function add()
    {
        $params = (new TenantUserIntegralLogValidate())->post()->goCheck('add');
        // 租户信息由中间件注入，逻辑层需要 tenant_id 落库
        $params = array_merge($params, $this->tenantInfo);
        $result = TenantUserIntegralLogLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantUserIntegralLogLogic::getError());
    }


    /**
     * @notes 编辑integral
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function edit()
    {
        $params = (new TenantUserIntegralLogValidate())->post()->goCheck('edit');
        $params = array_merge($params, $this->tenantInfo);
        $result = TenantUserIntegralLogLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantUserIntegralLogLogic::getError());
    }


    /**
     * @notes 删除integral
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function delete()
    {
        $params = (new TenantUserIntegralLogValidate())->post()->goCheck('delete');
        TenantUserIntegralLogLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取integral详情
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function detail()
    {
        $params = (new TenantUserIntegralLogValidate())->goCheck('detail');
        $result = TenantUserIntegralLogLogic::detail($params);
        return $this->data($result);
    }


}