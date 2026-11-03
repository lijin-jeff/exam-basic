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


namespace app\common\enum;


/**
 * 管理后台登录终端
 * Class terminalEnum
 * @package app\common\enum
 */
class AdminTerminalEnum
{
    const PC = 1;
    const MOBILE = 2;

    const PLATFORM = '__saas__platform__';
    const TENANT = '__saas__tenant__';
    const USER = '__saas__user__';

    /**
     * @notes 是否为租户端
     * @return bool
     * @author JXDN
     * @date 2024/09/04 16:44
     */
    public static function isTenant()
    {
        return request()->source === self::TENANT;
    }

    /**
     * @notes 是否为平台端
     * @return bool
     * @author JXDN
     * @date 2024/09/04 16:44
     */
    public static function isPlatform()
    {
        return request()->source === self::PLATFORM;
    }

    /**
     * @notes 是否为用户端
     * @return bool
     * @author JXDN
     * @date 2024/09/04 16:44
     */
    public static function isUser()
    {
        return request()->source === self::USER;
    }
}