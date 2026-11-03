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
declare (strict_types=1);

namespace app\api\http\middleware;


use app\common\cache\UserTokenCache;
use app\common\service\JsonService;
use app\api\service\UserTokenService;
use think\facade\Config;

class LoginMiddleware
{
    /**
     * @notes 登录验证
     * @param $request
     * @param \Closure $next
     * @return mixed|\think\response\Json
     * @author 令狐冲
     * @date 2021/7/1 17:33
     */
    public function handle($request, \Closure $next)
    {
        $token = $request->header('Authorization');
        //判断接口是否免登录
        $isNotNeedLogin = $request->controllerObject->isNotNeedLogin();

        //不直接判断$isNotNeedLogin结果，使不需要登录的接口通过，为了兼容某些接口可以登录或不登录访问
        if (empty($token) && !$isNotNeedLogin) {
            //没有token并且该地址需要登录才能访问, 指定show为0，前端不弹出此报错
            return JsonService::fail('请求参数缺token', [], 0, 0, 401);
        }
        // 免登录接口（如支付回调）不会带 Authorization 头，header() 返回 null；
        // strict_types 下 str_replace 收到 null 会抛 TypeError，必须转成字符串
        $token    = trim(str_replace('Bearer', '', (string)$token));
        $userInfo = (new UserTokenCache())->getUserInfo($token);

        if (empty($userInfo) && !$isNotNeedLogin) {
            //token过期无效并且该地址需要登录才能访问
            return JsonService::fail('登录超时，请重新登录', [], -1, 0, 401);
        }

        //token临近过期，自动续期
        if ($userInfo) {
            //获取临近过期自动续期时长
            $beExpireDuration = Config::get('project.user_token.be_expire_duration');
            //token续期
            if (time() > ($userInfo['expire_time'] - $beExpireDuration)) {
                $result = UserTokenService::overtimeToken($token);
                //续期失败（数据表被删除导致）
                if (empty($result)) {
                    return JsonService::fail('登录过期', [], -1, 0, 401);
                }
            }
            if ((int)$userInfo['tenant_id'] !== (int)$request->tenantId) {
                if (!$isNotNeedLogin) {
                    UserTokenService::expireToken($token);
                    return JsonService::fail('非该站点用户禁止访问', [], -1, 0, 401);
                }
                // 免登录接口不能直接拒绝（访客、支付/消息回调都要能进来），
                // 但必须丢弃这份外站 token 的身份：否则下面的 $request->userId
                // 会变成别的租户的 user_id，控制器按它读写就是跨租户越权
                $userInfo = [];
            }
        }

        //给request赋值，用于控制器
        $request->userInfo = $userInfo;
        $request->userId   = $userInfo['user_id'] ?? 0;

        return $next($request);
    }

}