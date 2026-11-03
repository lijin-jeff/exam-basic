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

namespace app\tenantapi\validate\setting\dict;


use app\common\model\dict\TenantDictData;
use app\common\model\dict\TenantDictType;
use app\common\validate\BaseValidate;

/**
 * 字典类型验证
 * Class TenantDictTypeValidate
 * @package app\tenantapi\validate\setting\dict 
 */
class TenantDictTypeValidate extends BaseValidate
{
    
    protected $rule = [
        'id' => 'require|checkDictType',
        'name' => 'require|length:1,255',
        'type' => 'require|unique:' . TenantDictType::class,
        'status' => 'require|in:0,1',
        'remark' => 'max:200',
    ];


    protected $message = [
        'id.require' => '参数缺失',
        'name.require' => '请填写字典名称',
        'name.length' => '字典名称长度须在1~255位字符',
        'type.require' => '请填写字典类型',
        'type.unique' => '字典类型已存在',
        'status.require' => '请选择状态',
        'remark.max' => '备注长度不能超过200',
    ];


    /**
     * @notes 添加场景
     * @return TenantDictTypeValidate
     * @author 段誉
     * @date 2022/6/20 16:00
     */
    public function sceneAdd()
    {
        return $this->remove('id', true);
    }


    /**
     * @notes 详情场景
     * @return TenantDictTypeValidate
     * @author 段誉
     * @date 2022/6/20 16:00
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
     * @return TenantDictTypeValidate
     * @author 段誉
     * @date 2022/6/20 16:03
     */
    public function sceneDelete()
    {
        return $this->only(['id'])
            ->append('id', 'checkAbleDelete');
    }



    /**
     * @notes 检查字典类型是否存在
     * @param $value
     * @return bool|string
     * @author 段誉
     * @date 2022/6/20 16:04
     */
    protected function checkDictType($value)
    {
        $dictType = TenantDictType::findOrEmpty($value);
        if ($dictType->isEmpty()) {
            return '字典类型不存在';
        }
        return true;
    }



    /**
     * @notes 验证是否可删除
     * @param $value
     * @return bool|string
     * @author 段誉
     * @date 2022/6/20 16:04
     */
    protected function checkAbleDelete($value)
    {
        $dictData = TenantDictData::whereIn('type_id', $value)->select();

        foreach ($dictData as $item) {
            if (!empty($item)) {
                return '字典类型已被使用，请先删除绑定该字典类型的数据';
            }
        }

        return true;
    }



}