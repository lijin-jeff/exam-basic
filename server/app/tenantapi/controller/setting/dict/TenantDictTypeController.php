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

namespace app\tenantapi\controller\setting\dict;

use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\lists\setting\dict\TenantDictTypeLists;
use app\tenantapi\logic\setting\dict\TenantDictTypeLogic;
use app\tenantapi\validate\setting\dict\TenantDictTypeValidate;


/**
 * 字典类型
 * Class TenantDictTypeController
 * @package app\tenantapi\controller\setting\dict
 */
class TenantDictTypeController extends BaseAdminController
{


    /**
     * @notes 获取字典类型列表
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 15:50
     */
    public function lists()
    {
        return $this->dataLists(new TenantDictTypeLists());
    }


    /**
     * @notes 添加字典类型
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 16:24
     */
    public function add()
    {
        $params = (new TenantDictTypeValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        TenantDictTypeLogic::add($params);
        return $this->success('添加成功', [], 1, 1);
    }


    /**
     * @notes 编辑字典类型
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 16:25
     */
    public function edit()
    {
        $params = (new TenantDictTypeValidate())->post()->goCheck('edit');
        $params['tenant_id'] = $this->tenantId;
        TenantDictTypeLogic::edit($params);
        return $this->success('编辑成功', [], 1, 1);
    }


    /**
     * @notes 删除字典类型
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 16:25
     */
    public function delete()
    {
        $params = (new TenantDictTypeValidate())->post()->goCheck('delete');
        TenantDictTypeLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取字典详情
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 16:25
     */
    public function detail()
    {
        $params = (new TenantDictTypeValidate())->goCheck('detail');
        $result = TenantDictTypeLogic::detail($params);
        return $this->data($result);
    }


    /**
     * @notes 获取字典类型数据
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 段誉
     * @date 2022/10/13 10:46
     */
    public function all()
    {
        $result = TenantDictTypeLogic::getAllData();
        return $this->data($result);
    }


}