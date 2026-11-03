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

/**
 * 校验演示环境
 * Class CheckDemoMiddleware
 * @package app\tenantapi\http\middleware
 */
class CheckDemoMiddleware
{

    // 允许post的接口
    protected $ablePost = [
        'login/account',
        'login/logout',
    ];

    public function handle($request, \Closure $next)
    {
        if ($request->method() != 'POST') {
            return $next($request);
        }

        $accessUri = strtolower($request->controller() . '/' . $request->action());
        if (!in_array($accessUri, $this->ablePost) && env('project.demo_env')) {
            return JsonService::fail('演示环境不支持修改数据，请下载源码本地部署体验');
        }

        return $next($request);
    }

}