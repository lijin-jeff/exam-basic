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
use app\tenantapi\lists\exam\TenantExamQuestionCorrectionsLists;
use app\tenantapi\logic\exam\TenantExamQuestionCorrectionsLogic;
use app\tenantapi\validate\exam\TenantExamQuestionCorrectionsValidate;


/**
 * corrections控制器
 * Class TenantExamQuestionCorrectionsController
 * @package app\tenantapi\controller\exam
 */
class TenantExamQuestionCorrectionsController extends BaseAdminController
{


    /**
     * @notes 获取corrections列表
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function lists()
    {
        return $this->dataLists(new TenantExamQuestionCorrectionsLists());
    }


    /**
     * @notes 添加corrections
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function add()
    {
        $params = (new TenantExamQuestionCorrectionsValidate())->post()->goCheck('add');
        $result = TenantExamQuestionCorrectionsLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamQuestionCorrectionsLogic::getError());
    }


    /**
     * @notes 编辑corrections
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function edit()
    {
        $params = (new TenantExamQuestionCorrectionsValidate())->post()->goCheck('edit');
        $result = TenantExamQuestionCorrectionsLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamQuestionCorrectionsLogic::getError());
    }


    /**
     * @notes 删除corrections
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function delete()
    {
        $params = (new TenantExamQuestionCorrectionsValidate())->post()->goCheck('delete');
        TenantExamQuestionCorrectionsLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取corrections详情
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public function detail()
    {
        $params = (new TenantExamQuestionCorrectionsValidate())->goCheck('detail');
        $result = TenantExamQuestionCorrectionsLogic::detail($params);
        return $this->data($result);
    }


}