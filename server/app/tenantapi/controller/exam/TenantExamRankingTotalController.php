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
use app\tenantapi\lists\exam\TenantExamRankingTotalLists;
use app\tenantapi\logic\exam\TenantExamRankingTotalLogic;
use app\tenantapi\validate\exam\TenantExamRankingTotalValidate;


/**
 * tenantRankingTotal控制器
 * Class TenantExamRankingTotalController
 * @package app\tenantapi\controller\exam
 */
class TenantExamRankingTotalController extends BaseAdminController
{


    /**
     * @notes 获取tenantRankingTotal列表
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function lists()
    {
        return $this->dataLists(new TenantExamRankingTotalLists());
    }


    /**
     * @notes 添加tenantRankingTotal
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function add()
    {
        $params = (new TenantExamRankingTotalValidate())->post()->goCheck('add');
        $result = TenantExamRankingTotalLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingTotalLogic::getError());
    }


    /**
     * @notes 编辑tenantRankingTotal
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function edit()
    {
        $params = (new TenantExamRankingTotalValidate())->post()->goCheck('edit');
        $result = TenantExamRankingTotalLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingTotalLogic::getError());
    }


    /**
     * @notes 删除tenantRankingTotal
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function delete()
    {
        $params = (new TenantExamRankingTotalValidate())->post()->goCheck('delete');
        TenantExamRankingTotalLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取tenantRankingTotal详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function detail()
    {
        $params = (new TenantExamRankingTotalValidate())->goCheck('detail');
        $result = TenantExamRankingTotalLogic::detail($params);
        return $this->data($result);
    }


}