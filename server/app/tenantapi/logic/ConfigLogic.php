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

namespace app\tenantapi\logic;

use app\common\model\dict\TenantDictData;
use app\common\model\dict\TenantDictType;
use app\common\service\ConfigService;
use app\common\service\{FileService};
use think\facade\Cache;

/**
 * 配置类逻辑层
 * Class ConfigLogic
 * @package app\tenantapi\logic
 */
class ConfigLogic
{
    /**
     * @notes 获取配置
     * @return array
     * @author 段誉
     * @date 2021/12/31 11:03
     */
    public static function getConfig(): array
    {
        // 积分自定义名称：优先缓存（TenantIntegralSettingsLogic edit/add 时会写缓存），
        // 缓存 miss 时回退查库，最终兜底默认值"积分"
        $tenantId = request()->tenantId;
        $integralTextCustom = '积分';
        $cached = Cache::get('tenant_integral_settings_' . $tenantId);
        if ($cached && is_array($cached) && !empty($cached['integral_text_custom'])) {
            $integralTextCustom = (string)$cached['integral_text_custom'];
        } else {
            $row = \app\common\model\exam\TenantIntegralSettings::where('tenant_id', $tenantId)->find();
            if ($row && !empty($row['integral_text_custom'])) {
                $integralTextCustom = (string)$row['integral_text_custom'];
            }
        }

        $config = [
            // 文件域名
            'oss_domain' => FileService::getFileUrl(),

            // 网站名称
            'web_name' => ConfigService::get('tenant', 'name'),
            // 网站图标
            'web_favicon' => FileService::getFileUrl(ConfigService::get('tenant', 'web_favicon')),
            // 网站logo
            'web_logo' => FileService::getFileUrl(ConfigService::get('tenant', 'web_logo')),
            // 登录页
            'login_image' => FileService::getFileUrl(ConfigService::get('tenant', 'login_image')),

            // 版权信息
            'copyright_config' => ConfigService::get('copyright', 'config', []),

            // 积分自定义名称（租户端后台界面统一动态替换）
            'integral_text_custom' => $integralTextCustom,
        ];
        return $config;
    }


    /**
     * @notes 根据类型获取字典类型
     * @param $type
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 段誉
     * @date 2022/9/27 19:09
     */
    public static function getDictByType($type)
    {
        if (!is_string($type)) {
            return [];
        }
        
        $typeArray = explode(',', $type);
        $lists = TenantDictData::whereIn('type_value', $typeArray)
            ->where('tenant_id', request()->tenantId)
            ->where('status', 1)
            ->select()->toArray();

        if (empty($lists)) {
            return [];
        }

        $result = [];
        foreach ($typeArray as $item) {
            foreach ($lists as $dict) {
                if ($dict['type_value'] == $item) {
                    $result[$item][] = $dict;
                }
            }
        }

        // 附带字典类型级别的 relation_config（供前端级联筛选使用）
        $relations = TenantDictType::whereIn('type', $typeArray)
            ->where('tenant_id', request()->tenantId)
            ->whereNotNull('relation_config')
            ->column('relation_config', 'type');
        foreach ($relations as $t => $config) {
            $decoded = json_decode($config, true);
            if ($decoded && json_last_error() === JSON_ERROR_NONE) {
                $result['__relations'][$t] = $decoded;
            }
        }

        return $result;
    }



}