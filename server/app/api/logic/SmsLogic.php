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

namespace app\api\logic;

use app\common\enum\notice\NoticeEnum;
use app\common\logic\BaseLogic;
use think\facade\Cache;


/**
 * 短信逻辑
 * Class SmsLogic
 * @package app\api\logic
 */
class SmsLogic extends BaseLogic
{
    /**
     * 同一来源 IP 在当前租户下的发送上限（条）
     * 发送接口免登录，只限号码会让换号/换 IP 的轰炸与号段枚举继续可行
     */
    const IP_HOUR_LIMIT = 10;
    const IP_DAY_LIMIT = 30;

    /**
     * @notes 发送验证码
     * @param $params
     * @return false|mixed
     * @author 段誉
     * @date 2022/9/15 16:17
     */
    public static function sendCode($params)
    {
        try {
            $scene = NoticeEnum::getSceneByTag($params['scene']);
            if (empty($scene)) {
                throw new \Exception('场景值异常');
            }

            self::ipLimit();

            $result = event('Notice',  [
                'scene_id' => $scene,
                'params' => [
                    'mobile' => $params['mobile'],
                    // random_int 而非 mt_rand：后者是可复原序列的伪随机，4 位码猜中即可接管账号
                    'code' => random_int(1000, 9999),
                ]
            ]);

            return $result[0];

        } catch (\Exception $e) {
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 按来源 IP 限流
     *        发送口免登录，号码维度（SmsDriver::sendLimit）限不住换号轰炸与号段枚举
     * @throws \Exception
     */
    private static function ipLimit(): void
    {
        $tenantId = (int)request()->tenantId;
        $ip = (string)request()->ip();

        $windows = [
            ['sms_ip_hour_' . $tenantId . '_' . $ip, 3600, self::IP_HOUR_LIMIT],
            ['sms_ip_day_' . $tenantId . '_' . $ip, 86400, self::IP_DAY_LIMIT],
        ];

        foreach ($windows as [$key, $ttl, $max]) {
            // File 驱动的 inc() 会把新建键写成永不过期，先按窗口时长建键再自增
            if (!Cache::has($key)) {
                Cache::set($key, 0, $ttl);
            }
            if ((int)Cache::inc($key) > $max) {
                throw new \Exception('操作过于频繁，请稍后再试');
            }
        }
    }

}