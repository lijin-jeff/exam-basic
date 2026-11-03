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
use app\common\service\ConfigService;
use app\common\service\FileService;


/**
 * 装修配置-底部导航
 * Class DecorateTabbar
 * @package app\common\model\decorate
 */
class DecorateTabbar extends BaseModel
{
    // 设置json类型字段
    protected $json = ['link'];

    // 设置JSON数据返回数组
    protected $jsonAssoc = true;


    /**
     * @notes 获取底部导航列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 段誉
     * @date 2022/9/23 12:07
     */
    public static function getTabbarLists()
    {
        $tabbar = self::select()->toArray();

        if (empty($tabbar)) {
           return $tabbar;
        }

        foreach ($tabbar as &$item) {
            $item['is_show'] = (int)($item['is_show'] ?? 1);
            if (!empty($item['selected']) && self::isIconPath($item['selected'])) {
                $item['selected'] = FileService::getFileUrl($item['selected']);
            }
            if (!empty($item['unselected']) && self::isIconPath($item['unselected'])) {
                $item['unselected'] = FileService::getFileUrl($item['unselected']);
            }
        }

        return $tabbar;
    }

    /**
     * @notes 按导航类型获取底部导航列表
     * 混合存储：优先读 ConfigService 的 list_{type}（租户在后台保存的装修配置），
     * 首页(type=1)未配置时回退旧表种子数据，知识点首页(type=2)未配置时返回空（前端回退硬编码）。
     * @param int $type 1-首页底部导航 2-知识点首页底部导航
     * @return array
     */
    public static function getTabbarListsByType($type = 1)
    {
        $type = (int)$type ?: 1;
        $list = ConfigService::get('tabbar', 'list_' . $type, null);
        if (is_array($list)) {
            foreach ($list as &$item) {
                if (!empty($item['selected']) && self::isIconPath($item['selected'])) {
                    $item['selected'] = FileService::getFileUrl($item['selected']);
                }
                if (!empty($item['unselected']) && self::isIconPath($item['unselected'])) {
                    $item['unselected'] = FileService::getFileUrl($item['unselected']);
                }
                $item['is_prominent'] = (int)($item['is_prominent'] ?? 0);
                // is_show 统一转 int，避免存为字符串/布尔时前端 el-switch(active-value=1) 误显示为关
                $item['is_show'] = (int)($item['is_show'] ?? 1);
                // 图标来源回显：值含 '/' 为图片(1)，非空不含 '/' 为字体图标名(2)，空值默认图片编辑器(1)
                $item['icon_type'] = (int)($item['icon_type'] ?? (
                    (self::isIconPath($item['selected'] ?? '') || self::isIconPath($item['unselected'] ?? '')) ? 1
                    : ((($item['selected'] ?? '') !== '' || ($item['unselected'] ?? '') !== '') ? 2 : 1)
                ));
            }
            unset($item);
            return $list;
        }
        // 未保存过配置：返回与小程序端现有底部导航一致的种子结构（图标留空，前端仍回退硬编码）
        return self::defaultSeed($type);
    }

    /**
     * @notes 未配置时的默认种子：同步小程序端现有底部导航（名称/链接/突出项）。
     * 图标 selected/unselected 留空，由租户在后台上传；小程序端因图标为空仍回退硬编码，导航永不空。
     * @param int $type 1-首页底部导航 2-知识点首页底部导航
     * @return array
     */
    protected static function defaultSeed($type = 1)
    {
        $link = function ($path, $name) {
            return ['path' => $path, 'name' => $name, 'type' => 'mini_exam'];
        };
        if ((int)$type === 2) {
            // 知识点首页：与 my_client1/util/knowledgeTabbar.js 的 knowledgeTabbarFallback 一致
            return [
                ['name' => '首页', 'selected' => '', 'unselected' => '', 'link' => $link('/pages/index/index', '首页'), 'is_show' => 1, 'is_prominent' => 0],
                ['name' => '知识点库', 'selected' => '', 'unselected' => '', 'link' => $link('/subpages/knowledge/index', '知识点库'), 'is_show' => 1, 'is_prominent' => 0],
                ['name' => '每日复习', 'selected' => '', 'unselected' => '', 'link' => $link('/subpages/knowledge/review', '每日复习'), 'is_show' => 1, 'is_prominent' => 0],
                ['name' => '学习统计', 'selected' => '', 'unselected' => '', 'link' => $link('/subpages/knowledge/stats', '学习统计'), 'is_show' => 1, 'is_prominent' => 0],
                ['name' => '我的', 'selected' => '', 'unselected' => '', 'link' => $link('/subpages/knowledge/profile', '个人中心（我的）'), 'is_show' => 1, 'is_prominent' => 0],
            ];
        }
        // 首页：与 my_client1/pages/index/index.vue 回退态 3 项一致（做题为凸起突出大圆；我的=个人中心 user.vue）
        return [
            ['name' => '资源', 'selected' => '', 'unselected' => '', 'link' => $link('/subpages/resource/resourceList', '资源列表'), 'is_show' => 1, 'is_prominent' => 0],
            ['name' => '做题', 'selected' => '', 'unselected' => '', 'link' => $link('/pages/index/index', '首页'), 'is_show' => 1, 'is_prominent' => 1],
            ['name' => '我的', 'selected' => '', 'unselected' => '', 'link' => $link('/pages/page/user', '个人中心（我的）'), 'is_show' => 1, 'is_prominent' => 0],
        ];
    }

    /**
     * @notes 是否为图片路径/URL（含 '/'）；字体图标名不含 '/' 不做域名转换
     * @param mixed $v
     * @return bool
     */
    protected static function isIconPath($v): bool
    {
        return $v !== '' && $v !== null && strpos((string)$v, '/') !== false;
    }

    /**
     * @notes 按导航类型获取底部导航颜色样式
     * @param int $type 1-首页 2-知识点首页
     * @return array
     */
    public static function getTabbarStyleByType($type = 1)
    {
        $type = (int)$type ?: 1;
        $style = ConfigService::get('tabbar', 'style_' . $type, null);
        if (is_array($style) && !empty($style)) {
            return $style;
        }
        // 首页兼容旧 style 键
        if ($type === 1) {
            return ConfigService::get('tabbar', 'style', config('project.decorate.tabbar_style'));
        }
        return config('project.decorate.tabbar_style');
    }
}