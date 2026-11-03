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
use app\tenantapi\lists\exam\TenantExamLibraryLists;
use app\tenantapi\validate\exam\TenantExamLibraryValidate;
use app\tenantapi\logic\exam\TenantExamLibraryLogic;


/**
 * 题库管理控制器
 * Class TenantExamLibraryController
 * @package app\tenantapi\controller\exam
 */
class TenantExamLibraryController extends BaseAdminController
{


    /**
     * @notes 获取题库管理列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public function lists(): \think\response\Json
    {
        return $this->dataLists(new TenantExamLibraryLists());
    }


    /**
     * @notes 添加题库管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public function add(): \think\response\Json
    {
        $params = (new TenantExamLibraryValidate())->post()->goCheck('add');
        $result = TenantExamLibraryLogic::add(array_merge($params, $this->tenantInfo));
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamLibraryLogic::getError());
    }


    /**
     * @notes 编辑题库管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantExamLibraryValidate())->post()->goCheck('edit');
        $result = TenantExamLibraryLogic::edit(array_merge($params, $this->tenantInfo));
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamLibraryLogic::getError());
    }


    /**
     * @notes 删除题库管理
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantExamLibraryValidate())->post()->goCheck('delete');
        $result = TenantExamLibraryLogic::delete(array_merge($params, $this->tenantInfo));
        if (true !== $result) {
            return $this->fail(TenantExamLibraryLogic::getError() ?: '删除失败');
        }
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取题库管理详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public function detail(): \think\response\Json
    {
        $params = (new TenantExamLibraryValidate())->goCheck('detail');
        $result = TenantExamLibraryLogic::detail(array_merge($params, $this->tenantInfo));
        return $this->data($result);
    }

    /**
     * @notes 题库导出
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2026/01/18
     */
    public function export(): \think\response\Json
    {
        return $this->dataLists(new TenantExamLibraryLists());
    }

    /**
     * @notes 题库导入
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2026/01/18
     */
    public function import(): \think\response\Json
    {
        $file = $this->request->file('file');
        if (empty($file)) {
            return $this->fail('请选择要导入的文件');
        }
        
        $result = TenantExamLibraryLogic::import($file, $this->tenantId);
        return $this->success('', $result);
    }


}