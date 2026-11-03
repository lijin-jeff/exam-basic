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
use app\tenantapi\lists\exam\TenantExamLabelLists;
use app\tenantapi\logic\exam\TenantExamLabelLogic;
use app\tenantapi\validate\exam\TenantExamLabelValidate;

/**
 * 题库标签控制器
 * Class TenantExamLabelController
 * @package app\platform\controller\exam
 */
class TenantExamLabelController extends BaseAdminController
{


    /**
     * @notes 获取题库标签列表  
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function lists(): \think\response\Json
    {
       // print_r($this->tenantId);exit;
        return $this->dataLists(new TenantExamLabelLists($this->tenantId));
    }


    /**
     * @notes 添加题库标签
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function add(): \think\response\Json
    {
        $params = (new TenantExamLabelValidate())->post()->goCheck('add');
        $result = TenantExamLabelLogic::add(array_merge($params, ['tenant_id' => $this->tenantId]));
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamLabelLogic::getError());
    }


    /**
     * @notes 编辑题库标签
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantExamLabelValidate())->post()->goCheck('edit');
        $result = TenantExamLabelLogic::edit(array_merge($params, ['tenant_id' => $this->tenantId]));
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamLabelLogic::getError());
    }


    /**
     * @notes 删除题库标签
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantExamLabelValidate())->post()->goCheck('delete');
        $result = TenantExamLabelLogic::delete(array_merge($params, ['tenant_id' => $this->tenantId]));
        if (true === $result) {
            return $this->success('删除成功', [], 1, 1);
        }
        return $this->fail(TenantExamLabelLogic::getError());
    }


    /**
     * @notes 获取题库标签详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/12 15:53
     */
    public function detail(): \think\response\Json
    {
        $params = (new TenantExamLabelValidate())->goCheck('detail');
        //print_r($this->tenantId);
        $result = TenantExamLabelLogic::detail(array_merge($params, ['tenant_id' => $this->tenantId]));
        //print_r($result);
        return $this->data($result);
    }

}