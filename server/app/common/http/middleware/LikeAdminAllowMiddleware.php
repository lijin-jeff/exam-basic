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

namespace app\common\http\middleware;

use app\common\model\tenant\Tenant;
use app\common\service\JsonService;
use Closure;
use think\facade\Config;

/**
 * 自定义跨域中间件
 * Class LikeAdminAllowMiddleware
 * @package app\common\http\middleware
 */
class LikeAdminAllowMiddleware
{
    /**
     * 允许的请求头常量
     */
    private const ALLOWED_HEADERS = [
        'Authorization', 'Sec-Fetch-Mode', 'DNT', 'X-Mx-ReqToken', 'Keep-Alive', 'User-Agent',
        'If-Match', 'If-None-Match', 'If-Unmodified-Since', 'X-Requested-With', 'If-Modified-Since',
        'Cache-Control', 'Content-Type', 'Accept-Language', 'Origin', 'Accept-Encoding', 'Access-Token',
        'token', 'version',
    ];

    /**
     * @notes 跨域处理
     * @param $request
     * @param Closure $next
     * @param array|null $header
     * @return mixed|\think\Response|\think\response\Json|\think\response\View
     * @author JXDN
     * @date 2024/09/11 14:11
     */
    public function handle($request, Closure $next, ?array $header = [])
    {
        // 设置跨域头
        $this->setCorsHeaders($request);

        // 如果是OPTIONS请求，直接返回响应
        if (strtoupper($request->method()) === 'OPTIONS') {
            return response();
        }

        // 安装检测
        $install = file_exists(root_path() . '/config/install.lock');
        if (!$install) {
            return JsonService::fail('程序未安装', [], -2);
        }

        // 单租户模式：配置了 fixed_tenant_id 就跳过域名/子域名解析，所有请求固定到该租户
        $fixedTenantId = (int)Config::get('project.fixed_tenant_id', 0);
        if ($fixedTenantId > 0) {
            $request->tenantId = $fixedTenantId;
            $request->tenantSn = (string)Config::get('project.fixed_tenant_sn', '');
            return $next($request);
        }

        // 获取租户信息
        $tenantModel = new Tenant();
        $domain = preg_replace('/^https?:\/\/|\/$/', '', $request->domain());
        $pathSegments = explode('/', $request->pathinfo());
        $firstSegment = $pathSegments[0];
        // 处理API请求
        if (str_contains($firstSegment, 'api')) {
            if ($firstSegment !== 'platformapi') {
                return $this->handleTenantAccess($tenantModel, $domain, $request, $next);
            }else{
                // 统一捕获请求中的租户id查询参数
                $params = $request->param();
                if (isset($params['tenant_id']) || isset($params['tenantId'])) {
                    $request->tenantId = $params['tenant_id'] ?? $params['tenantId'];
                }
                return $next($request);
            }
        } else {
            // 处理页面请求
            if ($firstSegment !== 'platform') {
                return $this->handleTenantAccess($tenantModel, $domain, $request, $next, true);
            } else {
                if ($domain !== Config::get('project.http_host')) {
                    return view(app()->getRootPath() . 'public/error/platform/404.html');
                }else{
                    // 统一捕获请求中的租户id查询参数
                    $params = $request->param();
                    if (isset($params['tenant_id']) || isset($params['tenantId'])) {
                        $request->tenantId = $params['tenant_id'] ?? $params['tenantId'];
                    }
                    return $next($request);
                }
            }
        }

        return $next($request);
    }

    /**
     * 设置跨域头
     *
     * 原先固定回 Access-Control-Allow-Origin: * 且同时带 Allow-Credentials: true，
     * 该组合浏览器直接判为无效，等于任何站点都能带 token 打接口。
     * 改为：仅当 Origin 命中白名单（本站 host / 配置的额外域名）时回显该 Origin。
     */
    private function setCorsHeaders($request)
    {
        $origin = (string)$request->header('origin', '');
        if ($origin === '' || !$this->isAllowedOrigin($origin, $request)) {
            return;
        }

        $headers = [
            'Access-Control-Allow-Origin'      => $origin,
            'Vary'                             => 'Origin',
            'Access-Control-Allow-Headers'     => implode(', ', self::ALLOWED_HEADERS),
            'Access-Control-Allow-Methods'     => 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
            'Access-Control-Max-Age'           => '1728000',
            'Access-Control-Allow-Credentials' => 'true',
        ];

        foreach ($headers as $key => $value) {
            header("$key: $value");
        }
    }

    /**
     * @notes Origin 白名单：同域 + project.cors.allow_hosts 配置的域名（支持后缀匹配）
     */
    private function isAllowedOrigin(string $origin, $request): bool
    {
        $host = parse_url($origin, PHP_URL_HOST);
        if (!$host) {
            return false;
        }
        $host = strtolower($host);

        // 后台/PC 与 API 同源的场景直接放行
        if ($host === strtolower((string)$request->host(true))) {
            return true;
        }

        $allowed = array_filter(array_map('trim', (array)Config::get('project.cors.allow_hosts', [])));
        foreach ($allowed as $allow) {
            $allow = strtolower($allow);
            if ($host === $allow) {
                return true;
            }
            // 以点开头视为后缀匹配，如 '.example.com' 放行 a.example.com
            if (str_starts_with($allow, '.') && str_ends_with($host, $allow)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @notes 处理租户访问逻辑
     * @param Tenant $tenantModel
     * @param string $domain
     * @param $request
     * @param Closure $next
     * @param bool $isPage
     * @return mixed|\think\Response|\think\response\Json|\think\response\View
     * @author JXDN
     * @date 2024/09/11 14:06
     */
    private function handleTenantAccess(Tenant $tenantModel, string $domain, $request, Closure $next, bool $isPage = false)
    {
        // 通过别名访问租户
        $tenant = $tenantModel->where(['domain_alias' => $domain])->findOrEmpty();
        if (!$tenant->isEmpty() && $tenant->disable === 0 && $tenant->domain_alias_enable === 0) {
            $request->tenantId = $tenant->id;
            $request->tenantSn = $tenant->sn;
            return $next($request);
        } elseif (!$tenant->isEmpty()) {
            return $this->tenantDisabledResponse($isPage);
        }

        // 通过子域名访问租户
        $request->tenantSn = $request->subDomain();
        $tenant = $tenantModel->where(['sn' => $request->tenantSn])->findOrEmpty();
        if (!$tenant->isEmpty()) {
            if ($tenant->disable === 0) {
                $request->tenantId = $tenant->id;
                return $next($request);
            } else {
                return $this->tenantDisabledResponse($isPage);
            }
        }

        // 租户不存在或域名错误
        return $isPage ? view(app()->getRootPath() . 'public/error/tenant/404.html') : JsonService::fail('接口域名错误或租户不存在', [], 4, 0);
    }

    /**
     * @notes 返回租户停用的响应
     * @param bool $isPage
     * @return \think\response\Json|\think\response\View
     * @author JXDN
     * @date 2024/09/11 14:06
     */
    private function tenantDisabledResponse(bool $isPage)
    {
        return $isPage ? view(app()->getRootPath() . 'public/error/tenant/403.html') : JsonService::fail('该租户已停用', [], 3, 0);
    }
}
