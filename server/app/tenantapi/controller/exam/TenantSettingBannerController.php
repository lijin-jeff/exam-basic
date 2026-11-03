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

use app\common\model\tenant\Tenant;
use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\exam\TenantSettingBannerLists;
use app\tenantapi\logic\exam\TenantSettingBannerLogic;
use app\tenantapi\validate\exam\TenantSettingBannerValidate;


/**
 * tenantBanner控制器
 * Class TenantSettingBannerController
 * @package app\tenantapi\controller\exam
 */
class TenantSettingBannerController extends BaseAdminController
{


    /**
     * @notes 获取tenantBanner列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function lists()
    {
       // print_r($this->request->param());
        return $this->dataLists(new TenantSettingBannerLists());
    }


    /**
     * @notes 添加tenantBanner
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function add()
    {
        $params = (new TenantSettingBannerValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantSettingBannerLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantSettingBannerLogic::getError());
    }


    /**
     * @notes 编辑tenantBanner
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function edit()
    {
        $params = (new TenantSettingBannerValidate())->post()->goCheck('edit');
        $result = TenantSettingBannerLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantSettingBannerLogic::getError());
    }


    /**
     * @notes 删除tenantBanner
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function delete()
    {
        $params = (new TenantSettingBannerValidate())->post()->goCheck('delete');
        TenantSettingBannerLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取tenantBanner详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public function detail()
    {
        $params = (new TenantSettingBannerValidate())->goCheck('detail');
        $result = TenantSettingBannerLogic::detail($params);
        return $this->data($result);
    }


}