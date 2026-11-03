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

namespace app\api\controller;

use app\common\cache\UserTokenCache;
use app\common\controller\BaseLikeAdminController;
use app\common\enum\AdminTerminalEnum;

class BaseApiController extends BaseLikeAdminController
{
    protected int $userId = 0;
    protected array $userInfo = [];

    public function initialize()
    {
        $this->request->source = AdminTerminalEnum::USER;
        if (isset($this->request->userInfo) && $this->request->userInfo) {
            $this->userInfo = $this->request->userInfo;
            $this->userId = $this->request->userInfo['user_id'];
        }
    }

    /**
     * @notes 当前登录用户是否为管理员（服务端强校验，以 DB 为准，避免登录缓存 is_admin 陈旧导致越权）
     * @return bool
     */
    protected function isAdmin(): bool
    {
        if ($this->userId <= 0) {
            return false;
        }
        $isAdmin = \app\common\model\user\User::where('id', $this->userId)->value('is_admin');
        return (int)$isAdmin === 1;
    }

    /**
     * @notes 断言管理员，非管理员直接返回失败响应（调用方需 return 其结果）
     * @return \think\response\Json|null 通过返回 null，否则返回错误响应
     */
    protected function guardAdmin()
    {
        if ($this->isAdmin()) {
            return null;
        }
        return $this->fail('无权限操作');
    }
}