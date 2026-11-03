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
namespace app\tenantapi\logic\user;

use app\common\enum\user\AccountLogEnum;
use app\common\enum\user\UserTerminalEnum;
use app\common\logic\AccountLogLogic;
use app\common\logic\BaseLogic;
use app\common\logic\user\MessageService;
use app\common\model\user\User;
use app\common\service\MobileMaskService;
use think\facade\Db;

/**
 * 用户逻辑层
 * Class TenantLogic
 * @package app\tenantapi\logic\user
 */
class UserLogic extends BaseLogic
{

    /**
     * @notes 用户详情
     *        出口默认打码手机号：逐条翻详情同样能批量拿号码，所以明文必须由调用方按权限显式打开。
     * @param int $userId
     * @param bool $plainMobile 调用方确认管理员持有 user.user/mobile 节点时传 true
     * @return array
     * @author 段誉
     * @date 2022/9/22 16:32
     */
    public static function detail(int $userId, bool $plainMobile = false): array
    {
        $field = [
            'id', 'sn', 'account', 'nickname', 'avatar', 'real_name',
            'sex', 'mobile', 'create_time', 'login_time', 'channel',
            'user_money', 'integral', 'vip_state', 'vip_endTime', 'is_disable', 'is_admin'
        ];

        $user = User::where(['id' => $userId])->field($field)
            ->findOrEmpty();

        $user['channel'] = UserTerminalEnum::getTermInalDesc($user['channel']);
        $plain = $user->getData('mobile');
        $user['mobile'] = MobileMaskService::mask($plain);
        $user->sexCode = $user->getData('sex');
        $detail = $user->toArray();
        if ($plainMobile) {
            $detail['mobile'] = is_null($plain) ? '' : (string)$plain;
        }
        return $detail;
    }


    /**
     * @notes 取单个学员的手机号明文
     *        只在 user.user/mobile 权限节点下调用；返回明文，不落日志（日志由监听器统一打码）。
     * @param int $userId
     * @return string|false 不存在返回 false
     */
    public static function getPlainMobile(int $userId)
    {
        $mobile = User::where(['id' => $userId])->value('mobile');
        if (is_null($mobile)) {
            return false;
        }
        return (string)$mobile;
    }


    /**
     * @notes 更新用户信息
     * @param array $params
     * @return User
     * @author 段誉
     * @date 2022/9/22 16:38
     */
    public static function setUserInfo(array $params)
    {
        return User::update([
            $params['field'] => $params['value']
        ], ['id' => $params['id']]);
    }


    /**
     * @notes 调整用户余额
     * @param array $params
     * @return bool|string
     * @author 段誉
     * @date 2023/2/23 14:25
     */
    public static function adjustUserMoney(array $params)
    {
        Db::startTrans();
        try {
            // 余额是"读-算-写"，必须锁用户行：否则并发调整会互相覆盖，校验出的余额下限也会失效
            $user = User::where('id', $params['user_id'])->lock(true)->findOrEmpty();
            if ($user->isEmpty()) {
                Db::rollback();
                return '用户不存在';
            }

            $num = (float)($params['num'] ?? 0);
            if ($num <= 0) {
                Db::rollback();
                return '调整数量必须大于零';
            }

            if (AccountLogEnum::INC == $params['action']) {
                //调整可用余额
                $user->user_money = (float)$user->user_money + $num;
                if (!$user->save()) {
                    Db::rollback();
                    return '调整余额失败，请稍后重试';
                }
                //记录日志
                AccountLogLogic::add(
                    $user->id,
                    AccountLogEnum::UM_INC_ADMIN,
                    AccountLogEnum::INC,
                    $params['num'],
                    '',
                    $params['remark'] ?? ''
                );

                // 管理员加余额 → 通知用户
                try {
                    MessageService::createMessage(
                        (int)$user->id,
                        \app\common\model\user\UserMessage::TYPE_SYSTEM,
                        '余额到账',
                        '管理员为您增加了 ' . $params['num'] . ' 元余额' .
                            (!empty($params['remark']) ? '，备注：' . mb_substr($params['remark'], 0, 50) : ''),
                        [
                            'amount' => $params['num'],
                            'remark' => $params['remark'] ?? '',
                            'source' => 'admin_adjust_money',
                        ],
                        'money_admin_inc'
                    );
                } catch (\Throwable $e) {
                    \think\facade\Log::warning('管理员余额调整通知写入失败: ' . $e->getMessage());
                }
            } else {
                // user_money 是 UNSIGNED：锁行后重新判定余额下限，避免并发扣减把余额扣成负数
                if ((float)$user->user_money < $num) {
                    Db::rollback();
                    return '用户可用余额仅剩' . $user->user_money;
                }
                $user->user_money = (float)$user->user_money - $num;
                if (!$user->save()) {
                    Db::rollback();
                    return '调整余额失败，请稍后重试';
                }
                //记录日志
                AccountLogLogic::add(
                    $user->id,
                    AccountLogEnum::UM_DEC_ADMIN,
                    AccountLogEnum::DEC,
                    $params['num'],
                    '',
                    $params['remark'] ?? ''
                );

                // 管理员扣余额 → 通知用户
                try {
                    MessageService::createMessage(
                        (int)$user->id,
                        \app\common\model\user\UserMessage::TYPE_SYSTEM,
                        '余额变动',
                        '管理员为您扣减了 ' . $params['num'] . ' 元余额' .
                            (!empty($params['remark']) ? '，备注：' . mb_substr($params['remark'], 0, 50) : ''),
                        [
                            'amount' => $params['num'],
                            'remark' => $params['remark'] ?? '',
                            'source' => 'admin_adjust_money',
                        ],
                        'money_admin_dec'
                    );
                } catch (\Throwable $e) {
                    \think\facade\Log::warning('管理员余额扣减通知写入失败: ' . $e->getMessage());
                }
            }

            Db::commit();
            return true;

        } catch (\Exception $e) {
            Db::rollback();
            return $e->getMessage();
        }
    }

}