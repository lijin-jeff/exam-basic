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

namespace app\tenantapi\validate\dept;

use app\common\model\auth\TenantAdminJobs;
use app\common\model\dept\TenantJobs;
use app\common\validate\BaseValidate;



/**
 * 岗位验证
 * Class JobsValidate
 * @package app\tenantapi\validate\dept
 */
class JobsValidate extends BaseValidate
{
    protected $rule = [
        'id' => 'require|checkJobs',
        'name' => 'require|unique:'.TenantJobs::class.'|length:1,50',
        'code' => 'require|unique:'.TenantJobs::class,
        'status' => 'require|in:0,1',
        'sort' => 'egt:0',
    ];

    protected $message = [
        'id.require' => '参数缺失',
        'name.require' => '请填写岗位名称',
        'name.length' => '岗位名称长度须在1-50位字符',
        'name.unique' => '岗位名称已存在',
        'code.require' => '请填写岗位编码',
        'code.unique' => '岗位编码已存在',
        'sort.egt' => '排序值不正确',
        'status.require' => '请选择岗位状态',
        'status.in' => '岗位状态值错误',
    ];


    /**
     * @notes 添加场景
     * @return JobsValidate
     * @author 段誉
     * @date 2022/5/26 9:53
     */
    public function sceneAdd()
    {
        return $this->remove('id', true);
    }


    /**
     * @notes 详情场景
     * @return JobsValidate
     * @author 段誉
     * @date 2022/5/26 9:53
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }


    public function sceneEdit()
    {
    }


    /**
     * @notes 删除场景
     * @return JobsValidate
     * @author 段誉
     * @date 2022/5/26 9:54
     */
    public function sceneDelete()
    {
        return $this->only(['id'])->append('id', 'checkAbleDetele');
    }


    /**
     * @notes 校验岗位
     * @param $value
     * @return bool|string
     * @author 段誉
     * @date 2022/5/26 9:55
     */
    public function checkJobs($value)
    {
        $jobs = TenantJobs::findOrEmpty($value);
        if ($jobs->isEmpty()) {
            return '岗位不存在';
        }
        return true;
    }


    /**
     * @notes 校验能否删除
     * @param $value
     * @return bool|string
     * @author 段誉
     * @date 2022/5/26 14:22
     */
    public function checkAbleDetele($value)
    {
        $check = TenantAdminJobs::where(['jobs_id' => $value])->findOrEmpty();
        if (!$check->isEmpty()) {
            return '已关联管理员，暂不可删除';
        }
        return true;
    }

}