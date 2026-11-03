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
use app\tenantapi\lists\exam\TenantExamQuestionLists;
use app\tenantapi\logic\exam\TenantExamQuestionLogic;
use app\tenantapi\validate\exam\TenantExamQuestionValidate;


/**
 * 试题管理控制器
 * Class TenantExamQuestionController
 * @package app\tenantapi\controller\exam
 */
class TenantExamQuestionController extends BaseAdminController
{
    /**
     * @notes 获取试题管理列表
     * @return \think\response\Json
     * @date 2025/04/10 19:22
     */
    public function lists(): \think\response\Json
    {
        (new TenantExamQuestionValidate())->get()->goCheck("list");
        return $this->dataLists(new TenantExamQuestionLists($this->tenantId));
    }


    /**
     * @notes 添加试题管理
     * @return \think\response\Json
     * @date 2025/04/10 19:22
     */
    public function add(): \think\response\Json
    {
        //print_r($this->request->all());
        $params = (new TenantExamQuestionValidate())->post()->goCheck('add');
        
        $result = TenantExamQuestionLogic::add(array_merge($params, $this->tenantInfo));
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamQuestionLogic::getError());
    }


    /**
     * @notes 编辑试题管理
     * @return \think\response\Json
     * @date 2025/04/10 19:22
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantExamQuestionValidate())->post()->goCheck('edit');
        $result = TenantExamQuestionLogic::edit(array_merge($params, $this->tenantInfo));
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamQuestionLogic::getError());
    }


    /**
     * @notes 删除试题管理
     * @return \think\response\Json
     * @date 2025/04/10 19:22
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantExamQuestionValidate())->post()->goCheck('delete');
        TenantExamQuestionLogic::delete(array_merge($params, $this->tenantInfo));
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取试题管理详情
     * @return \think\response\Json
     * @date 2025/04/10 19:22
     */
    public function detail(): \think\response\Json
    {
        $params = (new TenantExamQuestionValidate())->goCheck('detail');
        //print_r($params);exit;
        $result = TenantExamQuestionLogic::detail(array_merge($params, $this->tenantInfo));
        return $this->data($result);
    }

    /**
     * 文本批量导入
     * @return \think\response\Json
     */
    public function textAdd(): \think\response\Json
    {
        $result = TenantExamQuestionLogic::textAdd(array_merge($this->request->all(), $this->tenantInfo));
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamQuestionLogic::getError());
    }

    /**
     * 通过题库 id 查询试题
     * @return \think\response\Json
     */
    public function questionListByLibrary(): \think\response\Json
    {
        return $this->success('查询成功', TenantExamQuestionLogic::questionListByLibrary(array_merge($this->request->all(), $this->tenantInfo)));
    }
}