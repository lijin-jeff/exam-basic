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

declare(strict_types=1);

namespace app\common\service;

use app\common\enum\AdminTerminalEnum;
use app\common\model\Config;
use app\common\model\TenantConfig;

class ConfigService
{
    /**
     * @notes 租户选"系统预设"时回落平台端配置：键为配置 type，值为控制开关所在的分组
     */
    public const PRESET_TYPES = ['storage' => 'storage', 'sms' => 'notice'];

    /**
     * @notes 设置配置值
     * @param $type
     * @param $name
     * @param $value
     * @return mixed
     * @author 段誉
     * @date 2021/12/27 15:00
     */
    public static function set(string $type, string $name, $value)
    {
        $original = $value;
        if (is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        $options = [
            'type' => $type,
            'name' => $name,
            'value' => $value,
        ];
        $query = ['type' => $type, 'name' => $name];

        if(!AdminTerminalEnum::isPlatform()) {
            $options['tenant_id'] = request()->tenantId;
            $query['tenant_id'] = request()->tenantId;
        }
        $data = (!AdminTerminalEnum::isPlatform() ? new TenantConfig() : new Config())->where($query)->findOrEmpty();

        if ($data->isEmpty()) {

            (!AdminTerminalEnum::isPlatform() ? new TenantConfig() : new Config())->create($options);
        } else {
            $data->value = $value;
            $data->save();
        }

        // 返回原始值
        return $original;
    }

    /**
     * @notes 获取配置值
     * @param string $type
     * @param string $name
     * @param null $default_value
     * @return array|int|mixed|string
     * @author Tab
     * @date 2021/7/15 15:16
     */
    public static function get(string $type, string $name = '', $default_value = null)
    {
        // 初始化查询条件
        $query = ['type' => $type, 'name' => $name];
        // 租户处于系统预设时，存储与短信配置回落平台端
        $presetType = self::PRESET_TYPES[$type] ?? null;
        if ($presetType !== null && self::tenantUseSystemPreset($presetType)) {
            $configClass = new Config();
        }else{
            // 根据是否为平台决定查询类
            $configClass = AdminTerminalEnum::isPlatform() ? new Config() : new TenantConfig();
            // 判断是否为租户端
            if (!AdminTerminalEnum::isPlatform()) {
                $query['tenant_id'] = request()->tenantId;
            }
        }
        if (!empty($name)) {
            // 查询配置值
            $value = $configClass->where($query)->value('value');
            // 处理 JSON 数据
            if ($value !== null) {
                $json = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $value = $json;
                }
            }
            // 返回配置值
            if ($value !== null) {
                // 处理特殊值
                if ($value === 0 || $value === '0') {
                    return $value;
                }
                return $value;
            }
            // 返回默认值
            if ($default_value !== null) {
                return $default_value;
            }
            // 返回本地配置文件中的值
            return config('project.' . $type . '.' . $name);
        }
        // 返回默认值或本地配置文件中的值
        return $default_value !== null ? $default_value : config('project.' . $type . '.' . $name);
    }

    /**
     * @notes 租户是否使用系统预设配置（开关行缺失时默认预设）
     * @param string $type 配置分组（storage/notice）
     * @return bool
     */
    public static function tenantUseSystemPreset(string $type): bool
    {
        if (AdminTerminalEnum::isPlatform()) {
            return true;
        }
        $tenantId = request()->tenantId ?? 0;
        if (empty($tenantId)) {
            // 无租户上下文（命令行等）沿用平台配置口径
            return true;
        }
        $value = TenantConfig::where(['tenant_id' => $tenantId, 'type' => $type, 'name' => 'use_system'])->value('value');
        // 只有显式写 '0' 才是自行配置；行缺失或空值一律按系统预设（fail-closed），
        // 否则存量租户升级后立刻掉进"自行配置"分支：既看不到预设拦截，也读不到存储配置
        return !($value === '0' || $value === 0);
    }
}