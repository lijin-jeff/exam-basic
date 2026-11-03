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

namespace app\tenantapi\logic\exam;


use app\common\model\exam\TenantSettingBanner;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * tenantSettingBanner逻辑
 * Class TenantSettingBannerLogic
 * @package app\tenantapi\logic\exam
 */
class TenantSettingBannerLogic extends BaseLogic
{
    /**
     * @notes 添加tenantSettingBanner
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            $client = implode(',', $params['client']);
            $url = json_encode($params['url']);
            TenantSettingBanner::create([
                'uid' => uid(),
                'tenant_id' => $params['tenant_id'],
                'title' => $params['title'],
                'is_show' => $params['is_show'],
                'sort' => $params['sort'],
                'position' => $params['position'],
                'client' => $client,
                'image' => $params['image'],
                'image_type' => $params['image_type'],
                'url' =>  $url,
                'icon' => $params['icon'],
                'close_position' => intval($params['close_position']),
                'display_mode' => intval($params['display_mode']),
            ]);
    
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑tenantSettingBanner
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            $client = implode(',', $params['client']);
            $url = json_encode($params['url']);
            TenantSettingBanner::where('id', $params['id'])->update([
                'title' => $params['title'],
                'is_show' => $params['is_show'],
                'sort' => $params['sort'],
                'position' => $params['position'],
                'client' => $client,//数组
                'image' => $params['image'],
                'image_type' => $params['image_type'],
                'url' =>  $url,//数组
                'icon' => $params['icon'],
                'close_position' => intval($params['close_position']),
                'display_mode' => intval($params['display_mode']),
            ]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除tenantSettingBanner
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public static function delete(array $params): bool
    {
        return TenantSettingBanner::destroy($params['id']);
    }


    /**
     * @notes 获取tenantSettingBanner详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2025/08/19 08:53
     */
    public static function detail($params): array
    {
        $data = TenantSettingBanner::findOrEmpty('tenant_id', $params['tenant_id'])->toArray();
        
        // 正确的方式：修改特定字段而不是覆盖整个数组
        if (isset($data['client'])) {
            $data['client'] = !empty($data['client']) ? explode(',', $data['client']) : [];
        }
        
        if (isset($data['url'])) {
            $data['url'] = !empty($data['url']) ? explode(',', $data['url']) : [];
        }
        return $data;
    }
}