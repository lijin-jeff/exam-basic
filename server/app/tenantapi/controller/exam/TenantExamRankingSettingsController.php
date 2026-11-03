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


use app\common\model\exam\TenantExamRankingSettings;
use app\tenantapi\controller\BaseAdminController;
use app\tenantapi\logic\exam\TenantExamRankingSettingsLogic;
use app\tenantapi\validate\exam\TenantExamRankingSettingsValidate;


/**
 * rankSetting控制器
 * Class TenantExamRankingSettingsController
 * @package app\tenantapi\controller\exam
 */
class TenantExamRankingSettingsController extends BaseAdminController
{
    /**
     * @notes 编辑rankSetting
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 13:16
     */
    public function edit()
    {
        // 获取所有参数，包括数组类型的参数
        $params = $this->request->param();
        $params['tenant_id'] = $this->tenantId;
        
        // 验证参数
        $validate = new TenantExamRankingSettingsValidate();
        $scene = isset($params['id']) ? 'edit' : 'add';
        
        if (!$validate->scene($scene)->check($params)) {
            return $this->fail($validate->getError());
        }
        
        // 修复：直接使用模型查询，确保每个租户只有一条记录
        $existingRecord = TenantExamRankingSettings::where('tenant_id', $params['tenant_id'])->find();
        
        if ($existingRecord) {
            // 已有记录，执行编辑
            $params['id'] = $existingRecord->id;
            $result = TenantExamRankingSettingsLogic::edit($params);
        } else {
            // 没有记录，执行添加
            $result = TenantExamRankingSettingsLogic::add($params);
        }
        
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(TenantExamRankingSettingsLogic::getError());
    }

    /**
     * @notes 获取rankSetting详情
     * @return \think\response\Json
     * @author 精解析答题
     * @date 2025/08/24 13:16
     */
    public function detail()
    {
        $params['tenant_id'] = $this->tenantId;
        $result = TenantExamRankingSettingsLogic::detail($params);
        return $this->data($result);
    }

}