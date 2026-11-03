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

use app\common\cache\WebScanLoginCache;
use app\common\logic\BaseLogic;
use app\common\enum\LoginEnum;
use app\common\enum\user\UserTerminalEnum;
use app\common\model\user\User;
use app\common\service\ConfigService;
use app\common\service\FileService;
use app\common\service\wechat\WeChatConfigService;
use app\common\service\wechat\WeChatOaService;
use app\common\service\wechat\WeChatRequestService;
use app\api\service\{UserTokenService, WechatUserService};
use app\common\enum\{YesNoEnum, IntegralEnum};
use app\api\logic\IntegralLogic;
use app\common\service\{
    wechat\WeChatMnpService
};
use app\common\model\user\{UserAuth};
use think\facade\{Db, Config};

/**
 * 登录逻辑
 * Class LoginLogic
 * @package app\api\logic
 */
class LoginLogic extends BaseLogic
{

    /**
     * @notes 账号密码注册
     * @param array $params
     * @return bool
     * @author 段誉
     * @date 2022/9/7 15:37
     */
    public static function register(array $params)
    {
        try {
            $userSn = User::createUserSn();
            $passwordSalt = Config::get('project.unique_identification');
            $password = create_password($params['password'], $passwordSalt);
            $avatar = ConfigService::get('default_image', 'user_avatar');

            $userModel = User::create([
                'sn' => $userSn,
                'tenant_id' => request()->tenantId,
                'avatar' => $avatar,
                'nickname' => '用户' . $userSn,
                'account' => $params['account'],
                'mobile' => $params['account'],
                'password' => $password,
                'channel' => $params['channel'],
            ]);
            // 注册赠送积分
            $registerIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER);
            if ($registerIntegral > 0) {
                IntegralLogic::addIntegral(
                    $userModel->getKey(),           // $userId
                    1,                               // $action: 1-增加积分
                    IntegralEnum::User_REGISTER,     // $integralType
                    $registerIntegral,               // $integral
                    IntegralEnum::IntegralTitle(IntegralEnum::User_REGISTER) // $remark
                );
            }
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 账号/手机号登录，手机号验证码
     * @param $params
     * @return array|false
     * @author 段誉
     * @date 2022/9/6 19:26
     */
    public static function login(array $params): bool|array
    {
        try {
            // 账号/手机号 密码登录
            $where = ['account|mobile' => $params['account']];
            if ($params['scene'] == LoginEnum::MOBILE_CAPTCHA) {
                //手机验证码登录
                $where = ['mobile' => $params['account']];
            }
    
            $user = User::where($where)->findOrEmpty();
            if ($user->isEmpty()) {
                throw new \Exception('用户不存在');
            }
    
            // 更新登录信息并赠送积分
            self::updateLoginInfo($user->id);
    
            //设置token
            $userInfo = UserTokenService::setToken($user, $params['terminal']);
    
            //返回登录信息
            $avatar = $user->avatar ?: Config::get('project.default_image.user_avatar');
            $avatar = FileService::getFileUrl($avatar);
            // 验证是否微信小程序授权
            $needMp = false;
            if ((int)$params['terminal'] === UserTerminalEnum::WECHAT_MMP) {
                $userAuth = UserAuth::where('user_id', '=', $user->id)->column(['openid']);
                if (empty($userAuth)) $needMp = true;
            }
            
            // 添加基本信息
            $userInfo['nickname'] = $userInfo['nickname'];
            $userInfo['sn'] = $userInfo['sn'];
            $userInfo['avatar'] = $avatar;
            $userInfo['need_mp'] = $needMp;
            
            // 使用统一方法扩展登录返回数据
            return self::extendLoginInfo($userInfo, $user->id);
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 退出登录
     * @param $userInfo
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 段誉
     * @date 2022/9/16 17:56
     */
    public static function logout(array $userInfo): bool
    {
        //token不存在，不注销
        if (!isset($userInfo['token'])) {
            return false;
        }

        //设置token过期
        return UserTokenService::expireToken($userInfo['token']);
    }


    /**
     * @notes 获取微信请求code的链接
     * @param string $url
     * @return string
     * @author 段誉
     * @date 2022/9/20 19:47
     */
    public static function codeUrl(string $url)
    {
        return (new WeChatOaService())->getCodeUrl($url);
    }


    /**
     * @notes 公众号登录
     * @param array $params
     * @return array|false
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @author 段誉
     * @date 2022/9/20 19:47
     */
    public static function oaLogin(array $params)
    {
        Db::startTrans();
        try {
            //通过code获取微信 openid
            $response = (new WeChatOaService())->getOaResByCode($params['code']);
            $userServer = new WechatUserService($response, UserTerminalEnum::WECHAT_OA);
            $userInfo = $userServer->getResopnseByUserInfo()->authUserLogin()->getUserInfo();

            // 更新登录信息 - 必须放在检查新用户之前，否则首次登录判断会失效
            self::updateLoginInfo($userInfo['id']);

            // 检查是否为新用户，如果是则赠送注册积分
            $user = User::findOrEmpty($userInfo['id']);
            if (!$user->isEmpty() && $user->is_new_user == YesNoEnum::YES) {
                // 注册赠送积分
                $registerIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER);
                if ($registerIntegral > 0) {
                    IntegralLogic::addIntegral(
                        $user->getKey(),                  // $userId
                        1,                                 // $action: 1-增加积分
                        IntegralEnum::User_REGISTER,       // $integralType
                        $registerIntegral,                 // $integral
                        IntegralEnum::IntegralTitle(IntegralEnum::User_REGISTER) // $remark
                    );
                }
                
                // 更新为老用户
                $user->is_new_user = YesNoEnum::NO;
                $user->save();
            }

            // 使用统一方法扩展登录返回数据
            $userInfo = self::extendLoginInfo($userInfo, $userInfo['id']);
            
            Db::commit();
            return $userInfo;

        } catch (\Exception $e) {
            Db::rollback();
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 小程序-静默登录
     * @param array $params
     * @return array|false
     * @author 段誉
     * @date 2022/9/20 19:47
     */
    public static function silentLogin(array $params)
    {
        Db::startTrans();
        try {
            //通过code获取微信 openid
            $response = (new WeChatMnpService())->getMnpResByCode($params['code']);
            $userServer = new WechatUserService($response, UserTerminalEnum::WECHAT_MMP);
            
            // 尝试获取用户信息（不验证账号）
            $userServer->getResopnseByUserInfo();
            $userInfo = $userServer->getUserInfo(false);

            // 判断用户是否存在且有效
            if (!empty($userInfo) && isset($userInfo['id']) && $userInfo['id'] > 0) {
                // 更新登录信息（包含每日首次登录积分）
                self::updateLoginInfo($userInfo['id']);
                
                Db::commit();
                return $userInfo;
            }
            
            // 用户不存在，静默创建用户
            $userInfo = $userServer->authUserLogin()->getUserInfo();
            
            // 再次验证用户是否创建成功
            if (empty($userInfo) || !isset($userInfo['id']) || $userInfo['id'] <= 0) {
                throw new \Exception('用户创建失败');
            }
            
            // 更新登录信息 - 必须放在检查新用户之前，否则首次登录判断会失效
            self::updateLoginInfo($userInfo['id']);
            
            // 检查是否为新用户，如果是则赠送注册积分
            $user = User::findOrEmpty($userInfo['id']);
            if (!$user->isEmpty() && $user->is_new_user == YesNoEnum::YES) {
                // 注册赠送积分
                $registerIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER);
                if ($registerIntegral > 0) {
                    IntegralLogic::addIntegral(
                        $user->getKey(),
                        1,
                        IntegralEnum::User_REGISTER,
                        $registerIntegral,
                        IntegralEnum::IntegralTitle(IntegralEnum::User_REGISTER)
                    );
                }
                
                $user->is_new_user = YesNoEnum::NO;
                $user->save();
            }
            
            // 使用统一方法扩展登录返回数据
            $userInfo = self::extendLoginInfo($userInfo, $userInfo['id']);

            Db::commit();
            return $userInfo;
        } catch (\Exception  $e) {
            Db::rollback();
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 小程序-授权登录
     * @param array $params
     * @return array|false
     * @author 段誉
     * @date 2022/9/20 19:47
     */
    public static function mnpLogin(array $params)
    {
        Db::startTrans();
        try {
            //通过code获取微信 openid
            $response = (new WeChatMnpService())->getMnpResByCode($params['code']);
            $userServer = new WechatUserService($response, UserTerminalEnum::WECHAT_MMP);
            $userInfo = $userServer->getResopnseByUserInfo()->authUserLogin()->getUserInfo();

            // 更新登录信息（包含每日首次登录积分） - 必须放在检查新用户之前，否则首次登录判断会失效
            self::updateLoginInfo($userInfo['id']);

            // 检查是否为新用户，如果是则赠送注册积分
            $user = User::findOrEmpty($userInfo['id']);
            if (!$user->isEmpty() && $user->is_new_user == YesNoEnum::YES) {
                // 注册赠送积分
                $registerIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER);
                if ($registerIntegral > 0) {
                    IntegralLogic::addIntegral(
                        $user->getKey(),                  // $userId
                        1,                                 // $action: 1-增加积分
                        IntegralEnum::User_REGISTER,       // $integralType
                        $registerIntegral,                 // $integral
                        IntegralEnum::IntegralTitle(IntegralEnum::User_REGISTER) // $remark
                    );
                }
                
                // 更新为老用户
                $user->is_new_user = YesNoEnum::NO;
                $user->save();
            }
            
            // 使用统一方法扩展登录返回数据
            $userInfo = self::extendLoginInfo($userInfo, $userInfo['id']);

            Db::commit();
            return $userInfo;
        } catch (\Exception  $e) {
            Db::rollback();
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 扩展登录返回数据，添加积分、会员状态和消息相关信息
     * @param array $userInfo - 基础用户信息
     * @param int $userId - 用户ID
     * @return array - 扩展后的用户信息
     * @author 段誉
     * @date 2026/01/16
     */
    public static function extendLoginInfo(array $userInfo, int $userId): array
    {
        // 扩展返回数据，包含积分、会员状态和消息相关信息
        $userInfo['integral_info'] = [
            'total_integral' => \app\api\logic\IntegralLogic::userIntegral($userId),
            'today_login_integral' => IntegralEnum::IntegralAmount(IntegralEnum::User_LOGIN),
            'register_integral' => IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER)
        ];
        
        // 会员状态
        $user = User::findOrEmpty($userId);
        if (!$user->isEmpty()) {
            $userInfo['vip_state'] = $user->vip_state;
            $userInfo['vip_endTime'] = $user->vip_endTime;
        } else {
            $userInfo['vip_state'] = 0;
            $userInfo['vip_endTime'] = 0;
        }

        // 前端管理员标识：与 vip_state 同层补齐，保证各登录出口（账号密码/小程序授权/静默登录）返回结构一致
        // 账号密码登录的 $userInfo 来自 UserTokenCache 的 token 缓存，其字段白名单原本不含 is_admin，
        // 缺失会让小程序 saveUserInfo 的 `is_admin || 0` 兜底把管理员写成普通用户，导致管理入口不显示
        $userInfo['is_admin'] = !$user->isEmpty() ? (int)$user->is_admin : 0;

        $userInfo['message_info'] = [
            'unread_count' => \app\common\logic\user\MessageService::getUnreadCount($userId)
        ];
        
        return $userInfo;
    }
    
    /**
     * @notes 更新登录信息
     * @param $userId
     * @throws \Exception
     * @author 段誉
     * @date 2022/9/20 19:46
     */
    public static function updateLoginInfo(int $userId): void
    {
        $user = User::findOrEmpty($userId);
        if ($user->isEmpty()) {
            throw new \Exception('用户不存在');
        }

        // 保存原有的登录时间，用于判断是否首次登录
        $lastLoginTime = $user->login_time;
        
        // 确保登录时间是整数类型的时间戳
        if (!is_int($lastLoginTime)) {
            $lastLoginTime = is_string($lastLoginTime) ? strtotime($lastLoginTime) : 0;
        }
        
        // 更新登录信息
        $time = time();
        $user->login_time = $time;
        $user->login_ip = request()->ip();
        $user->update_time = $time;
        $user->save();
        
        // 每日首次登录赠送积分 + 发送合并系统消息（不再依赖 IntegralLogic 自动发的积分消息）
        $todayStart = strtotime(date('Y-m-d'));
        
        // 判断是否今天首次登录：上次登录时间为0（从未登录）或者上次登录在今天之前
        if ($lastLoginTime == 0 || $lastLoginTime < $todayStart) {
            try {
                // 获取积分设置
                $loginIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_LOGIN);
                
                if ($loginIntegral > 0) {
                    $granted = IntegralLogic::addIntegral(
                        $user->getKey(),
                        1,
                        IntegralEnum::User_LOGIN,
                        $loginIntegral,
                        IntegralEnum::IntegralTitle(IntegralEnum::User_LOGIN),
                        [],
                        false  // 跳过 IntegralLogic 自动发的积分消息，改用下面的合并消息
                    );

                    // 成功赠送后发一条合并消息：登录成功 + 赠送 N 积分
                    if ($granted) {
                        \app\common\logic\user\MessageService::createMessage(
                            $userId,
                            \app\common\model\user\UserMessage::TYPE_SYSTEM,
                            '每日首次登录奖励',
                            '欢迎回来！今日首次登录已为您赠送 ' . $loginIntegral . ' 积分',
                            ['login_integral' => $loginIntegral],
                            'login_welcome'
                        );
                    }
                }
            } catch (\Exception $e) {
                \think\facade\Log::error('登录积分处理异常: ' . $e->getMessage());
            }
        }
    }


    /**
     * @notes 小程序端绑定微信
     * @param array $params
     * @return bool
     * @author 段誉
     * @date 2022/9/20 19:46
     */
    public static function mnpAuthLogin(array $params)
    {
        try {
            //通过code获取微信openid
            $response = (new WeChatMnpService())->getMnpResByCode($params['code']);
            $response['user_id'] = $params['user_id'];
            $response['terminal'] = UserTerminalEnum::WECHAT_MMP;

            return self::createAuth($response);

        } catch (\Exception  $e) {
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 公众号端绑定微信
     * @param array $params
     * @return bool
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @author 段誉
     * @date 2022/9/16 10:43
     */
    public static function oaAuthLogin(array $params)
    {
        try {
            //通过code获取微信openid
            $response = (new WeChatOaService())->getOaResByCode($params['code']);
            $response['user_id'] = $params['user_id'];
            $response['terminal'] = UserTerminalEnum::WECHAT_OA;

            return self::createAuth($response);

        } catch (\Exception  $e) {
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 生成授权记录
     * @param $response
     * @return bool
     * @throws \Exception
     * @author 段誉
     * @date 2022/9/16 10:43
     */
    public static function createAuth(mixed $response): array|bool
    {
        //先检查openid是否有记录
        $isAuth = UserAuth::where('openid', '=', $response['openid'])->findOrEmpty();
        if (!$isAuth->isEmpty()) {
            throw new \Exception('该微信已被绑定');
        }

        if (isset($response['unionid']) && !empty($response['unionid'])) {
            //在用unionid找记录，防止生成两个账号，同个unionid的问题
            $userAuth = UserAuth::where(['unionid' => $response['unionid']])
                ->findOrEmpty();
            if (!$userAuth->isEmpty() && $userAuth->user_id != $response['user_id']) {
                throw new \Exception('该微信已被绑定');
            }
        }

        //如果没有授权，直接生成一条微信授权记录
        UserAuth::create([
            'user_id' => $response['user_id'],
            'openid' => $response['openid'],
            'unionid' => $response['unionid'] ?? '',
            'session_key' => (string)($response['session_key'] ?? ''),
            'terminal' => $response['terminal'],
        ]);
        return true;
    }


    /**
     * @notes 获取扫码登录地址
     * @return array|false
     * @author 段誉
     * @date 2022/10/20 18:23
     */
    public static function getScanCode(string $redirectUri): array|false
    {
        try {
            $config = WeChatConfigService::getOpConfig();
            $appId = $config['app_id'];
            $redirectUri = UrlEncode($redirectUri);

            // 设置有效时间标记状态, 超时扫码不可登录
            $state = MD5(time().rand(10000, 99999));
            (new WebScanLoginCache())->setScanLoginState($state);

            // 扫码地址
            $url = WeChatRequestService::getScanCodeUrl($appId, $redirectUri, $state);
            return ['url' => $url];

        } catch (\Exception $e) {
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 网站扫码登录
     * @param $params
     * @return array|false
     * @author 段誉
     * @date 2022/10/21 10:28
     */
    public static function scanLogin(array $params): bool|array
    {
        Db::startTrans();
        try {
            // 通过code 获取 access_token,openid,unionid等信息
            $userAuth = WeChatRequestService::getUserAuthByCode($params['code']);

            if (empty($userAuth['openid']) || empty($userAuth['access_token'])) {
                throw new \Exception('获取用户授权信息失败');
            }

            // 获取微信用户信息
            $response = WeChatRequestService::getUserInfoByAuth($userAuth['access_token'], $userAuth['openid']);

            // 生成用户或更新用户信息
            $userServer = new WechatUserService($response, UserTerminalEnum::PC);
            $userInfo = $userServer->getResopnseByUserInfo()->authUserLogin()->getUserInfo();

            // 更新登录信息 - 必须放在检查新用户之前，否则首次登录判断会失效
            self::updateLoginInfo($userInfo['id']);

            // 检查是否为新用户，如果是则赠送注册积分
            $user = User::findOrEmpty($userInfo['id']);
            if (!$user->isEmpty() && $user->is_new_user == YesNoEnum::YES) {
                // 注册赠送积分
                $registerIntegral = IntegralEnum::IntegralAmount(IntegralEnum::User_REGISTER);
                if ($registerIntegral > 0) {
                    IntegralLogic::addIntegral(
                        $user->getKey(),                  // $userId
                        1,                                 // $action: 1-增加积分
                        IntegralEnum::User_REGISTER,       // $integralType
                        $registerIntegral,                 // $integral
                        IntegralEnum::IntegralTitle(IntegralEnum::User_REGISTER) // $remark
                    );
                }
                
                // 更新为老用户
            $user->is_new_user = YesNoEnum::NO;
            $user->save();
        }
        
        // 使用统一方法扩展登录返回数据
        $userInfo = self::extendLoginInfo($userInfo, $userInfo['id']);

        Db::commit();
        return $userInfo;

        } catch (\Exception $e) {
            Db::rollback();
            self::$error = $e->getMessage();
            return false;
        }
    }


    /**
     * @notes 更新用户信息
     * @param array $params
     * @param int $userId
     * @return int
     * @author 段誉
     * @date 2023/2/22 11:19
     */
    public static function updateUser(array $params, int $userId): int
    {
        return User::where(['id' => $userId])->update([
                'nickname'    => $params['nickname'],
                'avatar'      => FileService::setFileUrl($params['avatar']),
                'is_new_user' => YesNoEnum::NO,
                'remark'      => $params['remark'],
                'sex'         => $params['sex'],
                'update_time' => time()
            ]) > 0;
    }
}