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
use app\tenantapi\logic\exam\TenantIntegralSettingsLogic;


/**
 * integralSetting控制器
 * Class TenantIntegralSettingsController
 * @package app\tenantapi\controller\exam
 */
class TenantIntegralSettingsController extends BaseAdminController
{

    /**
     * @notes 编辑integralSetting
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function edit()
    {
        $params = $this->request->param();
        $params['tenant_id'] = $this->tenantId;
        $resultdetail = TenantIntegralSettingsLogic::detail($params);
        if (empty($resultdetail['id'])) {
            $result = TenantIntegralSettingsLogic::add($params);    
        } else {
            $result = TenantIntegralSettingsLogic::edit($params);
        }
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantIntegralSettingsLogic::getError());
    }

    /**
     * @notes 获取integralSetting详情
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function detail()
    {
        $params['tenant_id'] = $this->tenantId;
        $result = TenantIntegralSettingsLogic::detail($params);
        return $this->data($result);
    }


}