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
use app\tenantapi\lists\exam\TenantExamRecordLists;
use app\tenantapi\logic\exam\TenantExamRecordLogic;
use app\tenantapi\validate\exam\TenantExamRecordValidate;


/**
 * 做题记录表控制器
 * Class TenantExamRecordController
 * @package app\tenantapi\controller\exam
 */
class TenantExamRecordController extends BaseAdminController
{


    /**
     * @notes 获取做题记录表列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function lists(): \think\response\Json
    {
        return $this->dataLists(new TenantExamRecordLists());
    }


    /**
     * @notes 添加做题记录表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function add(): \think\response\Json
    {
        $params = (new TenantExamRecordValidate())->post()->goCheck('add');
        // 补租户信息：逻辑层落库需要 tenant_id，缺失会写出空租户或直接报错
        $params = array_merge($params, $this->tenantInfo);
        $result = TenantExamRecordLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
            return $this->fail(TenantExamRecordLogic::getError());
    }


    /**
     * @notes 编辑做题记录表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function edit(): \think\response\Json
    {
        $params = (new TenantExamRecordValidate())->post()->goCheck('edit');
        $params = array_merge($params, $this->tenantInfo);
        $result = TenantExamRecordLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamRecordLogic::getError());
    }


    /**
     * @notes 删除做题记录表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function delete(): \think\response\Json
    {
        $params = (new TenantExamRecordValidate())->post()->goCheck('delete');
        $result = TenantExamRecordLogic::delete($params);
        if (!$result) {
            return $this->fail(TenantExamRecordLogic::getError() ?: '删除失败');
        }
        return $this->success('删除成功');
    }


    /**
     * @notes 获取做题记录表详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/07/19 14:47
     */
    public function detail()
    {
        $params = (new TenantExamRecordValidate())->goCheck('detail');
        $result = TenantExamRecordLogic::detail($params);
        return $this->data($result);
    }


}