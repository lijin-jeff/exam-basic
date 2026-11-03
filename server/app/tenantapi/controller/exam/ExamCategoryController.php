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


use app\tenantapi\lists\exam\ExamCategoryLists;
use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\logic\exam\ExamCategoryLogic;
use app\tenantapi\validate\exam\ExamCategoryValidate;


/**
 * 题库分类控制器
 * Class ExamCategoryController
 * @package app\platform\controller\exam
 */
class ExamCategoryController extends BaseAdminController
{
    /**
     * 获取一级分类
     * @return \think\response\Json
     * @date 2025/4/1 03:00
     * @author 精解析答题
     */
    public function parentList(): \think\response\Json
    {
        return $this->success('查询成功', ExamCategoryLogic::parentList(['tenant_id' => $this->tenantId]));
    }

    /**
     * @notes 获取题库分类列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function lists(): \think\response\Json
    {
        return $this->dataLists(new ExamCategoryLists($this->tenantId));
    }


    /**
     * @notes 添加题库分类
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function add(): \think\response\Json
    {
        $params = (new ExamCategoryValidate())->post()->goCheck('add');
        $result = ExamCategoryLogic::add(array_merge($params, ['tenant_id' => $this->tenantId]));
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(ExamCategoryLogic::getError());
    }


    /**
     * @notes 编辑题库分类
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function edit(): \think\response\Json
    {
        $params = (new ExamCategoryValidate())->post()->goCheck('edit');
        $result = ExamCategoryLogic::edit(array_merge($params, ['tenant_id' => $this->tenantId]));
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(ExamCategoryLogic::getError());
    }


    /**
     * @notes 删除题库分类
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function delete(): \think\response\Json
    {
        $params = (new ExamCategoryValidate())->post()->goCheck('delete');
        ExamCategoryLogic::delete(array_merge($params, ['tenant_id' => $this->tenantId]));
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取题库分类详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function detail(): \think\response\Json
    {
        $params = (new ExamCategoryValidate())->goCheck('detail');
        $result = ExamCategoryLogic::detail(array_merge($params, ['tenant_id' => $this->tenantId]));
        return $this->data($result);
    }

    /**
     * 题库分类树
     * @return \think\response\Json
     * @date 2025/4/1 03:42
     * @author 精解析答题 
     */

    public function categoryTree(): \think\response\Json
    {
        return $this->success('题库分类获取成功', ExamCategoryLogic::categoryTree(['tenant_id' => $this->tenantId]));
    }


        /**
     * @notes  更改题库分类启用状态
     * @return \think\response\Json
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public function updateStatus()
    {
        //print_r($this->request->post());exit;
        $params = (new ExamCategoryValidate())->post()->goCheck('status');
        //print_r($params);exit;
        $result = ExamCategoryLogic::updateStatus($params);
        if (false === $result) {
            return $this->fail(ExamCategoryLogic::getError());
        }
        return $this->success('修改成功', [], 1, 1);
    }

    /**
     * @notes  切换是否公共科目
     * @return \think\response\Json
     */
    public function updatePublic()
    {
        $params = (new ExamCategoryValidate())->post()->goCheck('public');
        $result = ExamCategoryLogic::updatePublic($params);
        if (false === $result) {
            return $this->fail(ExamCategoryLogic::getError());
        }
        return $this->success('修改成功', [], 1, 1);
    }

}