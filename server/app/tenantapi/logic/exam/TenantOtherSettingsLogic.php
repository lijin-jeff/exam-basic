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


use app\common\model\exam\TenantOtherSettings;
use app\common\model\exam\TenantQuestionSettings;
use app\common\logic\BaseLogic;
use app\common\logic\NotificationSwitchesService;
use think\facade\Cache;
use think\facade\Db;


/**
 * otherSetting逻辑
 * Class TenantOtherSettingsLogic
 * @package app\tenantapi\logic\exam
 */
class TenantOtherSettingsLogic extends BaseLogic
{


    /**
     * @notes 添加otherSetting
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            TenantOtherSettings::create([
                'tenant_id' => $params['tenant_id'],
                'customer_qrcode' => $params['customer_qrcode'],
                'customer_wechat' => $params['customer_wechat'],
                'copyright' => $params['copyright'],
                'customer_name' => $params['customer_name'],
                'customer_company' => $params['customer_company'],
                'customer_position' => $params['customer_position'],
                'customer_mobile' => $params['customer_mobile'],
                'template_id' => $params['template_id'],
                'adConfig' => $params['adConfig'],
                'homeRedirect' => $params['homeRedirect'],
                'notification_switches' => isset($params['notification_switches']) ? (is_string($params['notification_switches']) ? $params['notification_switches'] : json_encode($params['notification_switches'], JSON_UNESCAPED_UNICODE)) : null,
                'extension_question_count' => max(1, min(10, (int)($params['extension_question_count'] ?? 3))),
            ]);

            // 存入缓存
            $tenantId = (int)$params['tenant_id'];
            \think\facade\Cache::set('tenant_other_settings_' . request()->tenantId, $params);
            Cache::delete('tenant_other_settings_' . $tenantId);
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑otherSetting
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            $updateData = [
                'customer_qrcode' => $params['customer_qrcode'] ?? '',
                'customer_wechat' => $params['customer_wechat'] ?? '',
                'copyright' => $params['copyright'] ?? '',
                'customer_name' => $params['customer_name'] ?? '',
                'customer_company' => $params['customer_company'] ?? '',
                'customer_position' => $params['customer_position'] ?? '',
                'customer_mobile' => $params['customer_mobile'] ?? '',
                'template_id' => $params['template_id'] ?? '',
                'adConfig' => $params['adConfig'] ?? '',
                'homeRedirect' => $params['homeRedirect'] ?? '',
            ];

            // 举一反三题目数量上限（1-10）
            if (isset($params['extension_question_count'])) {
                $updateData['extension_question_count'] = max(1, min(10, (int)$params['extension_question_count']));
            }
            
            // 通知开关（统一走 Service 校验 + 缓存清理）
            if (isset($params['notification_switches'])) {
                $raw = is_string($params['notification_switches'])
                    ? json_decode($params['notification_switches'], true)
                    : $params['notification_switches'];
                if (is_array($raw)) {
                    NotificationSwitchesService::saveSwitches((int)($params['tenant_id'] ?? request()->tenantId), $raw);
                }
            }
            
            // 乐观锁：带上读取时的 update_time，避免多管理员并发保存互相覆盖
            $where = [['id', '=', $params['id']]];
            $version = (string)($params['update_time'] ?? '');
            if ($version !== '') {
                $where[] = ['update_time', '=', $version];
            }
            $affected = TenantOtherSettings::where($where)->update($updateData);
            if ($version !== '') {
                $currentVersion = TenantOtherSettings::where('id', $params['id'])->value('update_time');
                if ($affected === 0 && (string)$currentVersion !== $version) {
                    throw new \Exception('配置已被其他管理员修改，请刷新页面后重新保存');
                }
            }

            // 清 likeadmin 缓存（同请求内 detail 不能读到旧值）
            $tenantId = (int)($params['tenant_id'] ?? request()->tenantId);
            Cache::delete('tenant_other_settings_' . $tenantId);
            \think\facade\Cache::set('tenant_other_settings_' . request()->tenantId, $params);
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }




    /**
     * @notes 获取otherSetting详情
     * @param $params
     * @return array
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function detail(array $params): array
    {
        $data = TenantOtherSettings::where('tenant_id', $params['tenant_id'])->findOrEmpty()->toArray();

        // 反序列化 JSON 字段，方便前端直接使用
        foreach (['notification_switches'] as $jsonField) {
            if (!empty($data[$jsonField]) && is_string($data[$jsonField])) {
                $decoded = json_decode($data[$jsonField], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data[$jsonField] = $decoded;
                }
            }
        }

        // notification_switches 全量兜底（未配置过的租户，给前端完整场景列表 + 默认开启）
        $switches = NotificationSwitchesService::getSwitches((int)($params['tenant_id'] ?? 0));
        $data['notification_switches'] = $switches;

        return $data;
    }

    /**
     * @notes 添加问题设置
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function addQuestionSetting(array $params): bool
    {
        Db::startTrans();
        try {
            TenantQuestionSettings::create([
                'tenant_id' => $params['tenant_id'],
                'customer_qrcode' => $params['customer_qrcode'],
                'customer_wechat' => $params['customer_wechat'],
                'copyright' => $params['copyright'],
                'customer_name' => $params['customer_name'],
                'customer_company' => $params['customer_company'],
                'customer_position' => $params['customer_position'],
                'customer_mobile' => $params['customer_mobile'],
                'template_id' => $params['template_id'],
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
     * @notes 编辑问题设置
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function editQuestionSetting(array $params): bool
    {
        Db::startTrans();
        try {
            TenantQuestionSettings::where('id', $params['id'])
            ->where('tenant_id', $params['tenant_id'])
            ->update([
                'customer_qrcode' => $params['customer_qrcode'],
                'customer_wechat' => $params['customer_wechat'],
                'copyright' => $params['copyright'],
                'customer_name' => $params['customer_name'],
                'customer_company' => $params['customer_company'],
                'customer_position' => $params['customer_position'],    
                'customer_mobile' => $params['customer_mobile'],
                'template_id' => $params['template_id'],
                'adConfig' => $params['adConfig'],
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
     * @notes 获取问题设置详情
     * @param array $params
     * @return array
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function detailQuestionSetting(array $params): array
    {
        return TenantQuestionSettings::where('tenant_id', $params['tenant_id'])->findOrEmpty()->toArray();
    }
}