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

namespace app\tenantapi\controller;

use app\common\controller\BaseLikeAdminController;
use app\common\enum\AdminTerminalEnum;

/**
 * 管理元控制器基类
 * Class BaseAdminController
 * @package app\tenantapi\controller
 */
class BaseAdminController extends BaseLikeAdminController
{
    protected int   $adminId    = 0;

    protected int   $tenantId   = 0;
    protected int   $chapterId   = 0;
    protected array $adminInfo  = [];
    protected array $tenantInfo = [];

    public function initialize(): void
    {
        $this->request->source = AdminTerminalEnum::TENANT;
        if (isset($this->request->adminInfo) && $this->request->adminInfo) {
            $this->adminInfo  = $this->request->adminInfo;
            $this->adminId    = $this->request->adminInfo['admin_id'];
            $this->tenantId   = $this->request->adminInfo['tenant_id'];
            $this->tenantInfo = [
                "admin_id"  => $this->adminId,
                "tenant_id" => $this->tenantId
            ];
        }
    }

}