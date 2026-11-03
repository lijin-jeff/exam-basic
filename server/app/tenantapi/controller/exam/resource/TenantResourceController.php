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
declare (strict_types=1);

namespace app\tenantapi\controller\exam\resource;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\exam\resource\TenantResourceLists;
use app\tenantapi\logic\exam\resource\TenantResourceLogic;
use app\tenantapi\validate\exam\resource\TenantResourceValidate;


/**
 * 资源管理控制器
 * Class TenantResourceController
 * @package app\tenantapi\controller\exam\resource
 */
class TenantResourceController extends BaseAdminController
{


    /**
     * @notes 获取资源管理列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function lists(): \think\response\Json
    {
        return $this->dataLists(new TenantResourceLists($this->tenantId));
    }


    /**
     * @notes 添加资源管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function add(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantResourceLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantResourceLogic::getError());
    }


    /**
     * @notes 编辑资源管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->post()->goCheck('edit');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantResourceLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantResourceLogic::getError());
    }


    /**
     * @notes 删除资源管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->post()->goCheck('delete');
        TenantResourceLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取资源管理详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function detail(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->goCheck('detail');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantResourceLogic::detail($params);
        return $this->data($result);
    }
    
    /**
     * @notes 批量复制资源管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function copy(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->post()->goCheck('copy');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantResourceLogic::copy($params);
        if (true === $result) {
            return $this->success('批量复制成功', [], 1, 1);
        }
        return $this->fail(TenantResourceLogic::getError());
    }


    /**
     * @notes 批量修改资源附件链接
     * @return \think\response\Json
     * @author 精解析答题
     */
    public function batchUpdateFileUrl(): \think\response\Json
    {
        $params = (new TenantResourceValidate())->post()->goCheck('batchUpdateFileUrl');
        $params['tenant_id'] = $this->tenantId;
        $result = TenantResourceLogic::batchUpdateFileUrl($params);
        if (true === $result) {
            return $this->success('批量修改附件链接成功', [], 1, 1);
        }
        return $this->fail(TenantResourceLogic::getError());
    }


}