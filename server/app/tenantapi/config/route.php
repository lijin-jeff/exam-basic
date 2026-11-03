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

return [
    'middleware' => [
        // 初始化
        app\tenantapi\http\middleware\InitMiddleware::class,
        // 登录验证
        app\tenantapi\http\middleware\LoginMiddleware::class,
        // 权限认证
        app\tenantapi\http\middleware\AuthMiddleware::class,
        // 演示模式 - 禁止提交数据
        app\tenantapi\http\middleware\CheckDemoMiddleware::class,
        // 演示模式 - 不返回敏感数据
        app\tenantapi\http\middleware\EncryDemoDataMiddleware::class,
    ],
];
