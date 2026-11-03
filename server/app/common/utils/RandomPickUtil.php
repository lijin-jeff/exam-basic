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

/**
 * 随机抽题工具（并发性能：消除 orderRaw('RAND()') 的整行 filesort）
 * ------------------------------------------------------------------
 * 原来的写法 `...->field([title, option, answer, analysis])->orderRaw('RAND()')->limit(n)->select()`
 * 会让 MySQL 给候选集每一行求 RAND() 并把整行（含 text/json 大字段）搬进临时表排序，
 * 题库越大越明显：并发下 DB CPU 被打满、慢查询堆积。
 * 这里改成两步：
 *   1) 只取 id 列（命中 (tenant_id, library_uid, ...) 覆盖索引，不回表、不排大字段）；
 *   2) 在 PHP 侧洗牌取前 n 个，再按 id 回捞整行并按抽取顺序回排。
 * 候选集超过 POOL_CAP 时退回 SQL 侧随机，但同样只对 id 排序，不搬运整行。
 * Class RandomPickUtil
 * @package app\common\utils
 */
class RandomPickUtil
{
    /**
     * 候选 id 池上限：超过则认为池子过大，改由数据库侧对 id 做随机排序，
     * 避免一次把几十万个主键读进 PHP 内存。
     */
    private const POOL_CAP = 20000;

    /**
     * @notes 随机抽取主键 id
     * @param callable $queryFactory 每次调用返回一条「只带筛选条件、不带 field/order/limit」的新查询
     *                               （必须用闭包，同一查询对象执行后条件会被框架重置）
     * @param int $count 抽取条数
     * @param int $seed 大于 0 时结果可复现：同一批业务参数在「题目列表」与「结构接口」得到相同题序
     * @return array
     * @author 精解析答题
     * @date 2026-10-24
     */
    public static function ids(callable $queryFactory, int $count, int $seed = 0): array
    {
        if ($count <= 0) {
            return [];
        }
        $pool = $queryFactory()->limit(self::POOL_CAP + 1)->column('id');
        $pool = array_values(array_filter($pool, static function ($v): bool {
            return is_numeric($v);
        }));

        if (count($pool) <= self::POOL_CAP) {
            return array_slice(self::seededShuffle($pool, $seed), 0, $count);
        }

        // 池子超出上限：退回数据库侧随机，但只排序 id 列（仍是覆盖索引，不搬整行）
        $randExpr = $seed > 0 ? 'RAND(' . abs($seed) . ')' : 'RAND()';
        return $queryFactory()->orderRaw($randExpr)->limit($count)->column('id');
    }

    /**
     * @notes 随机抽取整行数据，返回顺序与抽取顺序一致
     * @param callable $queryFactory 同 ids()，返回只带筛选条件的新查询
     * @param int $count
     * @param array|null $fields 需要的字段列表，与原 select 保持一致
     * @param int $seed
     * @param string $pk 主键字段名
     * @return array
     * @author 精解析答题
     * @date 2026-10-24
     */
    public static function rows(callable $queryFactory, int $count, ?array $fields = null, int $seed = 0, string $pk = 'id'): array
    {
        $ids = self::ids($queryFactory, $count, $seed);
        if (empty($ids)) {
            return [];
        }
        $query = $queryFactory()->whereIn($pk, $ids);
        if (!empty($fields)) {
            $query = $query->field($fields);
        }
        return self::reorder($ids, $query->select()->toArray(), $pk);
    }

    /**
     * @notes 按 id 顺序回排查询结果（whereIn 回来的顺序由数据库决定，不能直接用）
     * @param array $ids
     * @param array $rows
     * @param string $pk
     * @return array
     * @author 精解析答题
     * @date 2026-10-24
     */
    public static function reorder(array $ids, array $rows, string $pk = 'id'): array
    {
        $indexed = [];
        foreach ($rows as $row) {
            if (is_array($row) && isset($row[$pk])) {
                $indexed[(string)$row[$pk]] = $row;
            }
        }
        $result = [];
        foreach ($ids as $id) {
            $key = (string)$id;
            if (isset($indexed[$key])) {
                $result[] = $indexed[$key];
                unset($indexed[$key]);
            }
        }
        return $result;
    }

    /**
     * @notes 确定性洗牌（Fisher-Yates + xorshift32 局部随机源）
     *        不用 srand()/mt_srand()：那会改动进程级随机序列，同请求内其他随机逻辑会跟着变，
     *        seed=0 时才用系统随机播种。
     * @param array $items
     * @param int $seed
     * @return array
     * @author 精解析答题
     * @date 2026-10-24
     */
    public static function seededShuffle(array $items, int $seed = 0): array
    {
        $items = array_values($items);
        $n = count($items);
        if ($n < 2) {
            return $items;
        }

        $seed = abs($seed);
        if ($seed === 0) {
            $seed = (int)(mt_rand(1, 0x7FFFFFFF) ^ (getmypid() << 16) ^ ((int)(microtime(true) * 1000) & 0xFFFF));
        }
        // xorshift32 状态非 0 才有周期
        $state = $seed & 0xFFFFFFFF;
        if ($state === 0) {
            $state = 0x9E3779B9;
        }

        for ($i = $n - 1; $i > 0; $i--) {
            $state ^= ($state << 13) & 0xFFFFFFFF;
            $state &= 0xFFFFFFFF;
            $state ^= ($state >> 17);
            $state ^= ($state << 5) & 0xFFFFFFFF;
            $state &= 0xFFFFFFFF;
            $j = $state % ($i + 1);
            $tmp = $items[$i];
            $items[$i] = $items[$j];
            $items[$j] = $tmp;
        }
        return $items;
    }
}
