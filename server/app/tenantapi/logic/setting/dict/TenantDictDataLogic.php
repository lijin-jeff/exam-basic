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

namespace app\tenantapi\logic\setting\dict;

use app\common\logic\BaseLogic;
use app\common\model\dict\TenantDictData;
use app\common\model\dict\TenantDictType;


/**
 * 字典数据逻辑
 * Class TenantDictDataLogic
 * @package app\tenantapi\logic\setting\dict    
 */
class TenantDictDataLogic extends BaseLogic
{

    /**
     * @notes 添加编辑
     * @param array $params
     * @return TenantDictData|\think\Model
     * @author 段誉
     * @date 2022/6/20 17:13
     */
    public static function save(array $params)
    {
        $data = [
            'tenant_id' => $params['tenant_id'],
            'name' => $params['name'],
            'value' => $params['value'],
            'sort' => $params['sort'] ?? 0,
            'status' => $params['status'],
            'remark' => $params['remark'] ?? '',
        ];

        if (!empty($params['id'])) {
            return TenantDictData::where(['id' => $params['id']])->update($data);
        } else {
            $dictType = TenantDictType::findOrEmpty($params['type_id']);
            $data['type_id'] = $params['type_id'];
            $data['type_value'] = $dictType['type'];
            return TenantDictData::create($data);
        }
    }


    /**
     * @notes 删除字典数据
     * @param array $params
     * @return bool
     * @author 段誉
     * @date 2022/6/20 17:01
     */
    public static function delete(array $params)
    {
        return TenantDictData::destroy($params['id']);
    }


    /**
     * @notes 获取字典数据详情
     * @param $params
     * @return array
     * @author 段誉
     * @date 2022/6/20 17:01
     */
    public static function detail($params): array
    {
        return TenantDictData::findOrEmpty($params['id'])->toArray();
    }


}