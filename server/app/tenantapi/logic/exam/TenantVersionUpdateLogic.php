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

use app\common\logic\BaseLogic;
use app\common\model\exam\TenantVersionUpdate;
use app\common\logic\user\MessageService;
use Exception;
use think\facade\Db;

/**
 * 版本更新管理逻辑
 * Class TenantVersionUpdateLogic
 * @package app\tenantapi\logic\exam
 */
class TenantVersionUpdateLogic extends BaseLogic
{

    /**
     * @notes  添加版本更新
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 9:57
     */
    public static function add(array $params)
    {
        try {
            // 处理发布时间
            $release_time = null;
            if ($params['status'] == 1) {
                if (!empty($params['release_time'])) {
                    // 如果提供了发布时间字符串，转换为时间戳
                    $release_time = strtotime($params['release_time']);
                    // 如果strtotime转换失败，使用当前时间
                    if ($release_time === false) {
                        $release_time = time();
                    }
                } else {
                    // 否则使用当前时间
                    $release_time = time();
                }
            }
            TenantVersionUpdate::create([
                'version'       => $params['version'],
                'tenant_id'     => $params['tenant_id'],
                'info'          => $params['info'],
                'status'        => $params['status'],
                'release_time'  => $release_time,
            ]);

            // 发布时 → 写站内信（微信订阅消息由 VersionUpdateNotification Command 定时扫推送）
            if ($params['status'] == 1 && $release_time) {
                MessageService::versionUpdateNotify($params['version'], $params['info'] ?? '', $release_time, $params['tenant_id']);
            }

            return true;
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes  编辑帮助
     * @param array $params
     * @return bool
     * @author heshihu
     * @date 2022/2/22 10:12
     */
    public static function edit(array $params): bool
    {
        try {
            // 获取原始版本信息，检查状态变化
            $originalVersion = TenantVersionUpdate::find($params['id']);
            if (!$originalVersion) {
                self::setError('版本更新不存在');
                return false;
            }

            // 处理发布时间
            $release_time = null;
            if ($params['status'] == 1) {
                if (!empty($params['release_time'])) {
                    // 如果提供了发布时间字符串，转换为时间戳
                    $release_time = strtotime($params['release_time']);
                    // 如果strtotime转换失败，使用当前时间
                    if ($release_time === false) {
                        $release_time = time();
                    }
                } else {
                    // 否则使用当前时间
                    $release_time = time();
                }
            }

            TenantVersionUpdate::update([
                'version'       => $params['version'],
                'info'          => $params['info'],
                'status'        => $params['status'],
                'release_time'  => $release_time,
            ], ['id' => $params['id']]);

            // 状态从非发布改为发布 → 写站内信（微信订阅消息由 Command 定时扫）
            if ($params['status'] == 1 && $originalVersion['status'] != 1 && $release_time) {
                MessageService::versionUpdateNotify($params['version'], $params['info'] ?? '', $release_time, $originalVersion['tenant_id']);
            }

            return true;
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes  删除版本更新 
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 10:17
     */
    public static function delete(array $params)
    {
        TenantVersionUpdate::destroy($params['id']);
    }

    /**
     * @notes  查看版本更新详情
     * @param $params
     * @return array
     * @author heshihu
     * @date 2022/2/22 10:15
     */
    public static function detail(array $params): array
    {
        return TenantVersionUpdate::findOrEmpty($params['id'])->toArray();
    }

    /**
     * @notes  更改版本更新状态
     * @param array $params
     * @return false|void
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public static function updateStatus(array $params)
    {
        try {
            // 获取原始版本信息，检查状态变化
            $originalVersion = TenantVersionUpdate::find($params['id']);
            if (!$originalVersion) {
                self::setError('版本更新不存在');
                return false;
            }

            $release_time = null;
            if ($params['status'] == 1) {
                if (!empty($params['release_time'])) {
                    // 如果提供了发布时间字符串，转换为时间戳
                    $release_time = strtotime($params['release_time']);
                    // 如果strtotime转换失败，使用当前时间
                    if ($release_time === false) {
                        $release_time = time();
                    }
                } else {
                    // 否则使用当前时间
                    $release_time = time();
                }
            }

            TenantVersionUpdate::update([
                'status'        => $params['status'],
                'release_time'  => $release_time,
            ], ['id' => $params['id']]);

            // 状态从非发布改为发布 → 写站内信（微信订阅消息由 Command 定时扫）
            if ($params['status'] == 1 && $originalVersion['status'] != 1 && $release_time) {
                MessageService::versionUpdateNotify($originalVersion['version'], $originalVersion['info'] ?? '', $release_time, $originalVersion['tenant_id']);
            }
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }

    /**
     * @notes 初始化租户版本更新列表
     * @param mixed $tenant_id
     * @return void
     * @throws Exception
     * @author yfdong
     * @date 2024/09/10 20:59
     */
    public static function initialization(mixed $tenant_id): void
    {
        Db::startTrans();
        try {
            $versionUpdateField = 'tenant_id,title,image,author,content,click_virtual,click_actual,is_show,sort';

            $templateVersionUpdate = TenantVersionUpdate::where('tenant_id', 0)->field($versionUpdateField)->select()->toArray();

            foreach ($templateVersionUpdate as $item) {  
                $item['tenant_id'] = $tenant_id;
                TenantVersionUpdate::create($item);
            }
            Db::commit();
        } catch (Exception) {
            Db::rollback();
            throw new Exception('版本更新初始化失败');
        }
    }
}