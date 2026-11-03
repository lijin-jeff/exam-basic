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


use app\common\model\exam\TenantIntegralSettings;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * integralSetting逻辑
 * Class TenantIntegralSettingsLogic
 * @package app\tenantapi\logic\exam
 */
class TenantIntegralSettingsLogic extends BaseLogic
{


    /**
     * @notes 添加integralSetting
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            TenantIntegralSettings::create([
                'tenant_id' => $params['tenant_id'],
                'integral_text_custom' => $params['integral_text_custom'],
                'user_integral_rule' => $params['user_integral_rule'],
                'daily_integral_limit' => $params['daily_integral_limit'],
                'register_integral' => $params['register_integral'],
                'login_integral' => $params['login_integral'],
                'subscribe_integral' => $params['subscribe_integral'],
                'share_integral' => $params['share_integral'],
                'invite_user_integral' => $params['invite_user_integral'],
                'download_integral' => $params['download_integral'],
                'integral_count_rule' => $params['integral_count_rule'],
                'daily_practice_enabled' => $params['daily_practice_enabled'] ?? 1,
                'daily_practice_question_count' => $params['daily_practice_question_count'] ?? 10,
                'daily_practice_integral_reward' => $params['daily_practice_integral_reward'] ?? 30,
                'daily_practice_makeup_integral' => $params['daily_practice_makeup_integral'] ?? 0,
                'daily_practice_strategy' => $params['daily_practice_strategy'] ?? 0,
                'daily_practice_vip_strategies' => self::normalizeVipStrategies($params['daily_practice_vip_strategies'] ?? null),
            ]);

            Db::commit();
            // 插入时将积分设置存入缓存redis，供前端调用
            $integralSettings = TenantIntegralSettings::where('tenant_id', $params['tenant_id'])->findOrEmpty()->toArray();
            cache('tenant_integral_settings_' . $params['tenant_id'], $integralSettings);

            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑integralSetting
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
                'integral_text_custom' => $params['integral_text_custom'],
                'user_integral_rule' => $params['user_integral_rule'],
                'daily_integral_limit' => $params['daily_integral_limit'],
                'register_integral' => $params['register_integral'],
                'login_integral' => $params['login_integral'],
                'subscribe_integral' => $params['subscribe_integral'],
                'share_integral' => $params['share_integral'],
                'invite_user_integral' => $params['invite_user_integral'],
                'download_integral' => $params['download_integral'],
                'integral_count_rule' => $params['integral_count_rule'],
                'daily_practice_enabled' => $params['daily_practice_enabled'] ?? 1,
                'daily_practice_question_count' => $params['daily_practice_question_count'] ?? 10,
                'daily_practice_integral_reward' => $params['daily_practice_integral_reward'] ?? 30,
                'daily_practice_makeup_integral' => $params['daily_practice_makeup_integral'] ?? 0,
                'daily_practice_strategy' => $params['daily_practice_strategy'] ?? 0,
                'update_time' => date('Y-m-d H:i:s'),
            ];
            // 仅当请求携带该字段时才更新，避免其他入口（如积分设置页）保存时把 VIP 策略重置为默认
            if (isset($params['daily_practice_vip_strategies'])) {
                $updateData['daily_practice_vip_strategies'] = self::normalizeVipStrategies($params['daily_practice_vip_strategies']);
            }

            // 乐观锁：带上读取时的 update_time，避免多管理员并发保存互相覆盖
            $where = [['id', '=', $params['id']]];
            $version = (string)($params['update_time'] ?? '');
            if ($version !== '') {
                $where[] = ['update_time', '=', $version];
            }
            $affected = TenantIntegralSettings::where($where)->update($updateData);
            if ($version !== '') {
                $currentVersion = TenantIntegralSettings::where('id', $params['id'])->value('update_time');
                if ($affected === 0 && (string)$currentVersion !== $version) {
                    throw new \Exception('积分配置已被其他管理员修改，请刷新页面后重新保存');
                }
            }

            Db::commit();
            // 更新时将积分设置存入缓存redis，供前端调用
            $integralSettings = TenantIntegralSettings::where('tenant_id', $params['tenant_id'])->findOrEmpty()->toArray();
            cache('tenant_integral_settings_' . $params['tenant_id'], $integralSettings);

            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }




    /**
     * @notes 获取integralSetting详情
     * @param $params
     * @return array
     * @author 精解析题库
     * @date 2025/08/26 09:13
     */
    public static function detail(array $params): array
    {
        $data = TenantIntegralSettings::where('tenant_id', $params['tenant_id'])->findOrEmpty()->toArray();
        // vip_strategies 反序列化为数组，方便前端直接使用
        if (!empty($data['daily_practice_vip_strategies']) && is_string($data['daily_practice_vip_strategies'])) {
            $decoded = json_decode($data['daily_practice_vip_strategies'], true);
            $data['daily_practice_vip_strategies'] = json_last_error() === JSON_ERROR_NONE ? $decoded : [1, 2, 3];
        }
        return $data;
    }

    /**
     * 规范化 VIP 策略配置：仅允许 1/2/3（0-随机抽取恒为免费策略），返回 JSON 字符串
     */
    private static function normalizeVipStrategies($raw): string
    {
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }
        if (!is_array($raw)) {
            $raw = [1, 2, 3];
        }
        $allowed = array_values(array_unique(array_filter(array_map('intval', $raw), fn($v) => in_array($v, [1, 2, 3], true))));
        return json_encode($allowed, JSON_UNESCAPED_UNICODE);
    }
}