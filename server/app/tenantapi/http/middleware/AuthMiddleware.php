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

namespace app\tenantapi\http\middleware;

use app\common\service\JsonService;
use app\common\{
    cache\TenantAdminAuthCache
};
use think\facade\Log;
use think\helper\Str;

/**
 * 权限验证中间件
 * Class AuthMiddleware
 * @package app\tenantapi\http\middleware
 */
class AuthMiddleware
{
    /**
     * @notes 权限验证
     * @param $request
     * @param \Closure $next
     * @return mixed
     * @author 令狐冲
     * @date 2021/7/2 19:29
     */
    public function handle($request, \Closure $next)
    {
        //不登录访问，无需权限验证
        if ($request->controllerObject->isNotNeedLogin()) {
            return $next($request);
        }

        if ($request->adminInfo['login_ip'] != request()->ip()) {
            return JsonService::fail('ip地址发生变化，请重新登录', [], -1);
        }

        //系统默认超级管理员，无需权限验证
        // root 会经缓存/会话往返，取回时可能是字符串 "1"；默认拒绝口径下若判不出 root，
        // 超级管理员（通常没有角色，授予集合为空）会被全部接口 403 锁死。
        if (1 === (int)($request->adminInfo['root'] ?? 0)) {
            return $next($request);
        }
        $adminAuthCache = new TenantAdminAuthCache(
            $request->adminInfo['admin_id'],
            (int)($request->adminInfo['tenant_id'] ?? 0)
        );

        // 当前访问路径
        $accessUri = strtolower($request->controller() . '/' . $request->action());
        // 全部路由
        $allUri = $this->formatUrl($adminAuthCache->getAllUri());

        // 未登记的权限节点一律拒绝。
        // 旧口径是"访问的 uri 不在权限表里就不校验"，等于每个新增接口默认对所有租户管理员开放；
        // 需要放开的接口必须先在【菜单/权限】登记节点，再由角色勾选。
        if (!in_array($accessUri, $allUri)) {
            $this->denyLog($request, $accessUri, '权限节点未登记');
            return JsonService::fail('权限不足，无法访问或操作');
        }

        // 当前管理员拥有的路由权限
        $AdminUris = $adminAuthCache->getAdminUri() ?? [];
        $AdminUris = $this->formatUrl($AdminUris);

        if (in_array($accessUri, $AdminUris)) {
            return $next($request);
        }
        $this->denyLog($request, $accessUri, '角色未授予该权限节点');
        return JsonService::fail('权限不足，无法访问或操作');
    }


    /**
     * @notes 记录拒绝原因，便于运维定位需要登记的权限节点
     * @param $request
     * @param string $accessUri
     * @param string $reason
     * @return void
     */
    protected function denyLog($request, string $accessUri, string $reason)
    {
        Log::warning('[tenantapi][authz] 访问被拒绝：' . $accessUri . '（' . $reason . '）', [
            'admin_id'  => $request->adminInfo['admin_id'] ?? 0,
            'tenant_id' => $request->adminInfo['tenant_id'] ?? ($request->tenantId ?? 0),
            'uri'       => $accessUri,
            'reason'    => $reason,
            'ip'        => $request->ip(),
        ]);
    }


    /**
     * @notes 格式化URL
     * @param array $data
     * @return array|string[]
     * @author 段誉
     * @date 2022/7/7 15:39
     */
    public function formatUrl(array $data)
    {
        return array_map(function ($item) {
            return strtolower(Str::camel($item));
        }, $data);
    }

}