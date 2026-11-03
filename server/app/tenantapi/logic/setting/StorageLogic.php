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

namespace app\tenantapi\logic\setting;

use app\common\logic\BaseLogic;
use app\common\service\ConfigService;
use app\common\service\FileService;

/**
 * 租户存储设置逻辑层
 * Class StorageLogic
 * @package app\tenantapi\logic\setting
 */
class StorageLogic extends BaseLogic
{
    /**
     * @notes 租户自行配置支持的存储引擎（不支持本地存储）
     */
    public const CLOUD_ENGINES = ['qiniu', 'aliyun', 'qcloud'];


    /**
     * @notes 是否使用系统预设存储
     * @return bool
     */
    public static function isUseSystem(): bool
    {
        return ConfigService::tenantUseSystemPreset('storage');
    }


    /**
     * @notes 获取存储配置模式
     * @return array
     */
    public static function getMode(): array
    {
        return ['use_system' => self::isUseSystem() ? 1 : 0];
    }


    /**
     * @notes 设置存储配置模式
     * @param $params
     * @return bool
     */
    public static function setMode($params)
    {
        $useSystem = (string)($params['use_system'] ?? '') === '0' ? 0 : 1;
        ConfigService::set('storage', 'use_system', (string)$useSystem);
        // 模式切换后当前租户的存储缓存口径失效
        FileService::clearStorageCache();
        return true;
    }


    /**
     * @notes 存储引擎列表
     * @return array[]
     */
    public static function lists()
    {
        // 自行配置模式下不允许使用本地存储，只可选择云存储引擎
        $default = ConfigService::get('storage', 'default', '');

        $data = [
            [
                'name' => '七牛云存储',
                'path' => '存储在七牛云，请前往七牛云开通存储服务',
                'engine' => 'qiniu',
                'status' => $default == 'qiniu' ? 1 : 0
            ],
            [
                'name' => '阿里云OSS',
                'path' => '存储在阿里云，请前往阿里云开通存储服务',
                'engine' => 'aliyun',
                'status' => $default == 'aliyun' ? 1 : 0
            ],
            [
                'name' => '腾讯云COS',
                'path' => '存储在腾讯云，请前往腾讯云开通存储服务',
                'engine' => 'qcloud',
                'status' => $default == 'qcloud' ? 1 : 0
            ]
        ];
        return $data;
    }


    /**
     * @notes 存储设置详情
     * @param $param
     * @return mixed
     */
    public static function detail($param)
    {
        if (!in_array($param['engine'], self::CLOUD_ENGINES)) {
            self::setError('不支持的存储方式，请选择合适的存储引擎');
            return false;
        }

        $default = ConfigService::get('storage', 'default', '');

        // 七牛云存储
        $qiniu = ConfigService::get('storage', 'qiniu', [
            'bucket' => '',
            'access_key' => '',
            'secret_key' => '',
            'domain' => '',
            'image_style' => '',
            'status' => $default == 'qiniu' ? 1 : 0
        ]);

        // 阿里云存储
        $aliyun = ConfigService::get('storage', 'aliyun', [
            'bucket' => '',
            'access_key' => '',
            'secret_key' => '',
            'domain' => '',
            'image_style' => '',
            'status' => $default == 'aliyun' ? 1 : 0
        ]);

        // 腾讯云存储
        $qcloud = ConfigService::get('storage', 'qcloud', [
            'bucket' => '',
            'region' => '',
            'access_key' => '',
            'secret_key' => '',
            'domain' => '',
            'image_style' => '',
            'status' => $default == 'qcloud' ? 1 : 0
        ]);

        $data = [
            'qiniu' => $qiniu,
            'aliyun' => $aliyun,
            'qcloud' => $qcloud
        ];
        $result = $data[$param['engine']];
        // 存量配置没有该字段时补空，避免前端回显 undefined
        $result['image_style'] = $result['image_style'] ?? '';
        if ($param['engine'] == $default) {
            $result['status'] = 1;
        } else {
            $result['status'] = 0;
        }
        return $result;
    }


    /**
     * @notes 设置存储参数
     * @param $params
     * @return bool
     */
    public static function setup($params)
    {
        if (!in_array($params['engine'], self::CLOUD_ENGINES)) {
            self::setError('不支持的存储方式，请选择合适的存储引擎');
            return false;
        }

        $default = ConfigService::get('storage', 'default', '');
        if ($params['status'] == 1) { //状态为开启
            ConfigService::set('storage', 'default', $params['engine']);
        } elseif ($default == $params['engine']) {
            // 关闭当前引擎会没有存储落点，不再回落本地存储
            self::setError('请先开启其他存储引擎，再关闭当前引擎');
            return false;
        }

        $imageStyle = is_string($params['image_style'] ?? null) ? trim($params['image_style']) : '';

        switch ($params['engine']) {
            case 'qiniu':
                ConfigService::set('storage', 'qiniu', [
                    'bucket' => $params['bucket'] ?? '',
                    'access_key' => $params['access_key'] ?? '',
                    'secret_key' => $params['secret_key'] ?? '',
                    'domain' => $params['domain'] ?? '',
                    'image_style' => $imageStyle
                ]);
                break;
            case 'aliyun':
                ConfigService::set('storage', 'aliyun', [
                    'bucket' => $params['bucket'] ?? '',
                    'access_key' => $params['access_key'] ?? '',
                    'secret_key' => $params['secret_key'] ?? '',
                    'domain' => $params['domain'] ?? '',
                    'image_style' => $imageStyle
                ]);
                break;
            case 'qcloud':
                ConfigService::set('storage', 'qcloud', [
                    'bucket' => $params['bucket'] ?? '',
                    'region' => $params['region'] ?? '',
                    'access_key' => $params['access_key'] ?? '',
                    'secret_key' => $params['secret_key'] ?? '',
                    'domain' => $params['domain'] ?? '',
                    'image_style' => $imageStyle
                ]);
                break;
        }

        FileService::clearStorageCache();
        return true;
    }


    /**
     * @notes 切换状态
     * @param $params
     * @return bool
     */
    public static function change($params)
    {
        if (!in_array($params['engine'], self::CLOUD_ENGINES)) {
            self::setError('不支持的存储方式，请选择合适的存储引擎');
            return false;
        }

        $default = ConfigService::get('storage', 'default', '');
        if ($default == $params['engine']) {
            // 不再回落本地存储：关闭当前引擎需先开启另一个引擎
            self::setError('请先开启其他存储引擎，再关闭当前引擎');
            return false;
        }
        ConfigService::set('storage', 'default', $params['engine']);
        FileService::clearStorageCache();
        return true;
    }
}
