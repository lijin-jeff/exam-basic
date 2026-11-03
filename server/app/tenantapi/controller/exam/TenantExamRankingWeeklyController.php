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
use app\tenantapi\lists\exam\TenantExamRankingWeeklyLists;
use app\tenantapi\logic\exam\TenantExamRankingWeeklyLogic;
use app\tenantapi\validate\exam\TenantExamRankingWeeklyValidate;


/**
 * tenantRankingWeekly控制器
 * Class TenantExamRankingWeeklyController
 * @package app\tenantapi\controller\exam
 */
class TenantExamRankingWeeklyController extends BaseAdminController
{


    /**
     * @notes 获取tenantRankingWeekly列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function lists()
    {
        return $this->dataLists(new TenantExamRankingWeeklyLists());
    }


    /**
     * @notes 添加tenantRankingWeekly
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function add()
    {
        $params = (new TenantExamRankingWeeklyValidate())->post()->goCheck('add');
        $result = TenantExamRankingWeeklyLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingWeeklyLogic::getError());
    }


    /**
     * @notes 编辑tenantRankingWeekly
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function edit()
    {
        $params = (new TenantExamRankingWeeklyValidate())->post()->goCheck('edit');
        $result = TenantExamRankingWeeklyLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingWeeklyLogic::getError());
    }


    /**
     * @notes 删除tenantRankingWeekly
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function delete()
    {
        $params = (new TenantExamRankingWeeklyValidate())->post()->goCheck('delete');
        TenantExamRankingWeeklyLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取tenantRankingWeekly详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function detail()
    {
        $params = (new TenantExamRankingWeeklyValidate())->goCheck('detail');
        $result = TenantExamRankingWeeklyLogic::detail($params);
        return $this->data($result);
    }


}