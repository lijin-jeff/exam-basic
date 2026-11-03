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

namespace app\api\controller\exam;

use app\api\controller\BaseApiController;
use app\api\logic\exam\QuestionEditLogic;
use app\api\validate\exam\QuestionValidate;

/**
 * 租户试题管理控制器
 * Class QuestionEditController
 * @package app\api\controller\exam
 */
class QuestionEditController extends BaseApiController
{

    /**
     * @notes 添加试题
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function questionAdd()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = $this->request->param();
        $params['tenant_id'] = request()->tenantId;
        try {
            if (QuestionEditLogic::add($params)) {
                return $this->success('添加试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    
    /**
     * @notes 编辑试题
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function questionEdit()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = $this->request->param();
        $params['tenant_id'] = request()->tenantId;
        
        try {
            if (QuestionEditLogic::edit($params)) {
                return $this->success('编辑试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    // 隐藏试题
    public function questionShow()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = (new QuestionValidate())->post()->goCheck('show');
        $params['tenant_id'] = request()->tenantId;
        try {
            if (QuestionEditLogic::questionShow($params)) {
                return $this->success('隐藏试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes 删除试题
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function questionDelete()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = (new QuestionValidate())->post()->goCheck('delete');
        $params['tenant_id'] = request()->tenantId;
        
        try {
            if (QuestionEditLogic::delete($params)) {
                return $this->success('删除试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
    
    /**
     * @notes 批量删除试题
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function batchDelete()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = (new QuestionValidate())->post()->goCheck('batchDelete');
        $params['tenant_id'] = request()->tenantId;
        
        try {
            if (QuestionEditLogic::batchDelete($params)) {
                return $this->success('批量删除试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }


    /**
     * @notes 文本批量导入试题
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function textAdd()
    {
        if (!$this->isAdmin()) {
            return $this->fail('无权限操作');
        }
        $params = (new QuestionValidate())->post()->goCheck('textAdd');
        $params['tenant_id'] = request()->tenantId;
        $params['uid'] = $this->userId;
        
        try {
            if (QuestionEditLogic::textAdd($params)) {
                return $this->success('批量导入试题成功');
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    /**
     * @notes 试题详情
     * @return \think\response\Json
     * @date 2026/01/25
     */
    public function questionDetail()
    {
        // 只读接口，且被用户端（题库首页/搜索/消息跳题/模拟考）复用，不加管理员闸门
        $params = (new QuestionValidate())->get()->goCheck('detail');
        $params['tenant_id'] = request()->tenantId;
        
        try {
            $result = QuestionEditLogic::questionDetail($params);
            if ($result) {
                return $this->success('获取试题详情成功', $result);
            }
            return $this->fail(QuestionEditLogic::getError());
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
}