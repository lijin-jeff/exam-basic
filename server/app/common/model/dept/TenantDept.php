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

namespace app\common\model\dept;

use app\common\model\auth\TenantAdminDept;
use app\common\model\BaseModel;
use think\Exception;
use think\model\concern\SoftDelete;


/**
 * 部门模型
 * Class Dept
 * @package app\common\model\article
 */
class TenantDept extends BaseModel
{

    use SoftDelete;

    protected $deleteTime = 'delete_time';

    /**
     * @notes 初始化管理员部门信息
     * @param mixed $tenantId
     * @param mixed $managerId
     * @return void
     * @throws Exception
     * @author yfdong
     * @date 2024/09/12 21:43
     */
    public static function initialization(mixed $tenantId, mixed $managerId)
    {
        $field = "tenant_id,name,pid,sort,leader,mobile,status";
        $tenantDept = TenantDept::where(['tenant_id' => 0])->field($field)->findOrEmpty()->toArray();
        if($tenantDept){
            $tenantDept['tenant_id'] = $tenantId;
            $dept = TenantDept::create($tenantDept);
            //添加对应的部门关联关系
            $tenantAdminDept ['admin_id'] = $managerId;
            $tenantAdminDept ['dept_id'] = $dept['id'];
            TenantAdminDept::create($tenantAdminDept);
        }else{
            throw new Exception("部门模板缺失");
        }
    }

    /**
     * @notes 状态描述
     * @param $value
     * @param $data
     * @return string
     * @author 段誉
     * @date 2022/5/25 18:03
     */
    public function getStatusDescAttr($value, $data)
    {
        return $data['status'] ? '正常' : '停用';
    }

}