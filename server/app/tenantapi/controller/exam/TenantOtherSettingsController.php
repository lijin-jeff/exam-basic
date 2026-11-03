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
use app\tenantapi\logic\exam\TenantOtherSettingsLogic;
use app\tenantapi\validate\exam\TenantQuestionSettingsValidate;


/**
 * otherSetting控制器
 * Class TenantOtherSettingsController
 * @package app\tenantapi\controller\exam
 */
class TenantOtherSettingsController extends BaseAdminController
{

    /**
     * @notes 编辑otherSetting
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function edit()
    {
        $params = $this->request->param();
        $params['tenant_id'] = $this->tenantId;
        $resultdetail = TenantOtherSettingsLogic::detail($params);
        if (empty($resultdetail['id'])) {
            $result = TenantOtherSettingsLogic::add($params);
        } else {
            // 兜底：确保 edit 一定有 id（即使前端没传）
            $params['id'] = $resultdetail['id'];
            $result = TenantOtherSettingsLogic::edit($params);
        }
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantOtherSettingsLogic::getError());
    }

    /**
     * @notes 获取otherSetting详情
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function detail()
    {
        $params['tenant_id'] = $this->tenantId;
        $result = TenantOtherSettingsLogic::detail($params);
        return $this->data($result);
    }

    /**
     * @notes 编辑问题设置
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function editQuestionSetting()
    {
        $params = $this->request->param();
        $params['tenant_id'] = $this->tenantId;
        $validate = new TenantQuestionSettingsValidate();
        if (!$validate->scene('edit')->check($params)) {
            return $this->fail($validate->getError());
        }
        $result = TenantOtherSettingsLogic::editQuestionSetting($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantOtherSettingsLogic::getError());
    }

    /**
     * @notes 问题设置详情
     * @return \think\response\Json
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public function questionSettingDetail()
    {
        $params = $this->request->param();
        $params['tenant_id'] = $this->tenantId;
        $result = TenantOtherSettingsLogic::detailQuestionSetting($params);
        return $this->data($result);
    }
}