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
namespace app\common\model\decorate;


use app\common\model\BaseModel;


/**
 * 装修配置-页面
 * Class DecorateTabbar
 * @package app\common\model\decorate
 */
class DecoratePage extends BaseModel
{

    /**
     * @notes 获取指定类型当前生效的页面配置行（多页面装修：同类型可多行，is_use=1 为生效页）
     * 无生效标记时回退该类型 id 最小的行，保证小程序链路零改动兼容
     * @param int $type
     * @return static|\think\model\Model|null
     */
    public static function getEffectivePage(int $type)
    {
        $page = self::where(['type' => $type, 'is_use' => 1])->order('id asc')->findOrEmpty();
        if (!$page->isEmpty()) {
            return $page;
        }
        return self::where(['type' => $type])->order('id asc')->findOrEmpty();
    }


    /**
     * @notes 获取当前生效的首页配置行（getEffectivePage(1) 语义别名）
     * @return static|\think\model\Model|null
     */
    public static function getEffectiveHome()
    {
        return self::getEffectivePage(1);
    }
}