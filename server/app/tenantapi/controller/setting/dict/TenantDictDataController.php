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
use app\tenantapi\lists\setting\dict\TenantDictDataLists;
use app\tenantapi\logic\setting\dict\TenantDictDataLogic;
use app\tenantapi\validate\setting\dict\TenantDictDataValidate;


/**
 * 字典数据
 * Class DictDataController
 * @package app\tenantapi\controller\setting\dict
 */
class TenantDictDataController extends BaseAdminController
{

    /**
     * @notes 获取字典数据列表
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 16:35
     */
    public function lists()
    {
        return $this->dataLists(new TenantDictDataLists());
    }


    /**
     * @notes 添加字典数据
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 17:13
     */
    public function add()
    {
        $params = (new TenantDictDataValidate())->post()->goCheck('add');
        $params['tenant_id'] = $this->tenantId;
        TenantDictDataLogic::save($params);
        return $this->success('添加成功', [], 1, 1);
    }


    /**
     * @notes 编辑字典数据
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 17:13
     */
    public function edit()
    {
        $params = (new TenantDictDataValidate())->post()->goCheck('edit');
        $params['tenant_id'] = $this->tenantId;
        TenantDictDataLogic::save($params);
        return $this->success('编辑成功', [], 1, 1);
    }


    /**
     * @notes 删除字典数据
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 17:13
     */
    public function delete()
    {
        $params = (new TenantDictDataValidate())->post()->goCheck('id');
        TenantDictDataLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取字典详情
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/6/20 17:14
     */
    public function detail()
    {
        $params = (new TenantDictDataValidate())->goCheck('id');
        $result = TenantDictDataLogic::detail($params); 
        return $this->data($result);
    }


}