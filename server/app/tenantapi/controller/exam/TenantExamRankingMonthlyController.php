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
use app\tenantapi\lists\exam\TenantExamRankingMonthlyLists;
use app\tenantapi\logic\exam\TenantExamRankingMonthlyLogic;
use app\tenantapi\validate\exam\TenantExamRankingMonthlyValidate;


/**
 * tenantRankingMonthly控制器
 * Class TenantExamRankingMonthlyController
 * @package app\tenantapi\controller\exam
 */
class TenantExamRankingMonthlyController extends BaseAdminController
{


    /**
     * @notes 获取tenantRankingMonthly列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function lists()
    {
        return $this->dataLists(new TenantExamRankingMonthlyLists());
    }


    /**
     * @notes 添加tenantRankingMonthly
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function add()
    {
        $params = (new TenantExamRankingMonthlyValidate())->post()->goCheck('add');
        $result = TenantExamRankingMonthlyLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingMonthlyLogic::getError());
    }


    /**
     * @notes 编辑tenantRankingMonthly
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function edit()
    {
        $params = (new TenantExamRankingMonthlyValidate())->post()->goCheck('edit');
        $result = TenantExamRankingMonthlyLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingMonthlyLogic::getError());
    }


    /**
     * @notes 删除tenantRankingMonthly
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function delete()
    {
        $params = (new TenantExamRankingMonthlyValidate())->post()->goCheck('delete');
        TenantExamRankingMonthlyLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取tenantRankingMonthly详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function detail()
    {
        $params = (new TenantExamRankingMonthlyValidate())->goCheck('detail');
        $result = TenantExamRankingMonthlyLogic::detail($params);
        return $this->data($result);
    }


}