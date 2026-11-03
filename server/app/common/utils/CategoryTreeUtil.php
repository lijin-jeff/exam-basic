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

namespace app\common\utils;

use think\facade\Log;

/**
 * 树形分类（uid / parent_uid / title 结构）公共处理
 * ------------------------------------------------------------------
 * 统一解决两类反复出现的问题：
 *  1、按上级节点筛选时，等值匹配不到挂在子级上的数据（选一级分类查不出结果）；
 *  2、列表只展示末级名称，看不到上级路径（一级分类不显示）。
 * 分类表数据量小，整表读一次后在内存中展开/回溯，单次请求内做静态缓存，避免逐行查询。
 * Class CategoryTreeUtil
 * @package app\common\utils
 */
class CategoryTreeUtil
{

    /**
     * 一级节点的 parent_uid 历史上存在 '' / '0' / NULL 三种写法，统一按“无上级”处理
     * @var string[]
     */
    private const ROOT_MARKERS = ['0'];

    /**
     * 分类映射缓存：模型类名 => [uid => ['title' => string, 'parent_uid' => string]]
     * @var array<string, array<string, array<string, string>>>
     */
    private static array $maps = [];


    /**
     * @notes 自身及全部子孙节点 uid，用于把“选上级”的筛选展开为可命中子级数据
     * @param string $modelClass 分类模型类名（继承 BaseModel，租户与软删除由全局作用域保证）
     * @param string $uid 选中的分类 uid
     * @return array
     */
    public static function subtreeUids(string $modelClass, string $uid): array
    {
        $uid = self::normalizeUid($uid);
        if ('' === $uid) {
            return [];
        }

        $map = self::map($modelClass);
        if (empty($map)) {
            // 分类表异常时降级为“仅自身”，等价于旧的等值匹配，不影响其余筛选条件
            return [$uid];
        }

        $childrenMap = [];
        foreach ($map as $nodeUid => $node) {
            $childrenMap[strval($node['parent_uid'])][] = strval($nodeUid);
        }

        $uids = [$uid];
        // uid 由 uniqid() 生成，可能是纯数字，作数组键会被归一为 int，统一转字符串再判重，
        // 既保证脏数据成环时每个节点最多处理一次，也避免 int/string 混比漏判
        $visited = [$uid => true];
        $queue = [$uid];
        while (!empty($queue)) {
            $current = strval(array_shift($queue));
            foreach ($childrenMap[$current] ?? [] as $childUid) {
                $childUid = strval($childUid);
                if (!isset($visited[$childUid])) {
                    $visited[$childUid] = true;
                    $uids[] = $childUid;
                    $queue[] = $childUid;
                }
            }
        }
        return $uids;
    }


    /**
     * @notes 由指定节点向上回溯的完整名称路径，如「一建建造师 / 法规」
     * @param string $modelClass 分类模型类名
     * @param string $uid 分类 uid
     * @param string $separator 层级分隔符
     * @return string
     */
    public static function titlePath(string $modelClass, string $uid, string $separator = ' / '): string
    {
        $uid = self::normalizeUid($uid);
        if ('' === $uid) {
            return '';
        }

        $map = self::map($modelClass);
        $titles = [];
        $visited = [];
        $current = $uid;
        while ('' !== $current && !isset($visited[$current])) {
            $visited[$current] = true;
            if (!isset($map[$current])) {
                // 上级已被删除时保留已解析到的部分，不整体丢弃，避免名称反而变空
                break;
            }
            if ('' !== $map[$current]['title']) {
                array_unshift($titles, strval($map[$current]['title']));
            }
            $current = strval($map[$current]['parent_uid']);
        }
        return implode($separator, $titles);
    }


    /**
     * @notes 判断 targetUid 是否落在 uid 自身或其子孙范围内（含自身），用于“选父级”的成环校验
     * @param string $modelClass 分类模型类名
     * @param string $uid 当前节点 uid
     * @param string $targetUid 拟设置的父级 uid
     * @return bool
     */
    public static function isInSubtree(string $modelClass, string $uid, string $targetUid): bool
    {
        $uid = self::normalizeUid($uid);
        $targetUid = self::normalizeUid($targetUid);
        if ('' === $uid || '' === $targetUid) {
            return false;
        }
        return in_array($targetUid, self::subtreeUids($modelClass, $uid), true);
    }


    /**
     * @notes 一级（根）节点的 parent_uid 取值集合，供查询条件直接使用，
     *  避免只按 '' 或只按 '0' 过滤而漏掉另一类写法的历史数据
     * @return string[]
     */
    public static function rootMarkers(): array
    {
        return array_merge([''], self::ROOT_MARKERS);
    }


    /**
     * @notes 清空缓存（长驻进程或单测场景使用）
     * @return void
     */
    public static function clearCache(): void
    {
        self::$maps = [];
    }


    /**
     * @notes 读取并缓存分类映射
     * @return array
     */
    private static function map(string $modelClass): array
    {
        if (isset(self::$maps[$modelClass])) {
            return self::$maps[$modelClass];
        }

        $map = [];
        try {
            $rows = $modelClass::field(['uid', 'title', 'parent_uid'])->select()->toArray();
            foreach ($rows as $row) {
                $nodeUid = self::normalizeUid($row['uid'] ?? '');
                if ('' === $nodeUid) {
                    continue;
                }
                $map[$nodeUid] = [
                    'title' => strval($row['title'] ?? ''),
                    'parent_uid' => self::normalizeUid($row['parent_uid'] ?? ''),
                ];
            }
        } catch (\Throwable $e) {
            // 表结构缺字段等异常不阻断列表页，按“无法展开”降级
            Log::error('CategoryTreeUtil 加载分类失败[' . $modelClass . ']: ' . $e->getMessage());
        }

        self::$maps[$modelClass] = $map;
        return $map;
    }


    /**
     * @notes 归一化 uid，把 '0' / NULL / 空串统一视为“无上级”，写入与回显均用此口径
     * @param mixed $value
     * @return string
     */
    public static function normalizeUid($value): string
    {
        if (!is_scalar($value)) {
            return '';
        }
        $uid = trim((string)$value);
        return in_array($uid, self::ROOT_MARKERS, true) ? '' : $uid;
    }
}
