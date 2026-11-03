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
use app\tenantapi\lists\exam\TenantExamCommentLists;
use app\tenantapi\logic\exam\TenantExamCommentLogic;
use app\tenantapi\validate\exam\TenantExamCommentValidate;


/**
 * comment控制器
 * Class TenantExamCommentController
 * @package app\tenantapi\controller\exam
 */
class TenantExamCommentController extends BaseAdminController
{


    /**
     * @notes 获取comment列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function lists(): \think\response\Json   
    {
        $params = $this->request->param();
        return $this->dataLists(new TenantExamCommentLists($params));
    }


    /**
     * @notes 添加comment
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function add(): \think\response\Json
    {
        $params = (new TenantExamCommentValidate())->post()->goCheck('add');
        $result = TenantExamCommentLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamCommentLogic::getError());
    }


    /**
     * @notes 编辑comment
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantExamCommentValidate())->post()->goCheck('edit');
        $result = TenantExamCommentLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamCommentLogic::getError());
    }


    /**
     * @notes 删除comment
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantExamCommentValidate())->post()->goCheck('delete');
        TenantExamCommentLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取comment详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025-07-19 23:21
     */
    public function detail(): \think\response\Json
    {
        $params = (new TenantExamCommentValidate())->goCheck('detail');
        $result = TenantExamCommentLogic::detail($params);
        return $this->data($result);
    }
    
    
    /**
     * @notes 变更评论显示状态（列表行内直接切换）
     * @return \think\response\Json
     */
    public function status(): \think\response\Json
    {
        $params = (new TenantExamCommentValidate())->post()->goCheck('status');
        $result = TenantExamCommentLogic::changeStatus($params);
        if (true === $result) {
            return $this->success('操作成功', [], 1, 1);
        }
        return $this->fail(TenantExamCommentLogic::getError());
    }


}