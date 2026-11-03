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

namespace app\tenantapi\lists\exam;


use app\tenantapi\lists\BaseAdminDataLists;
use app\common\model\exam\TenantExamRankingTotal;
use app\common\model\user\User;
use app\common\lists\ListsSearchInterface;


/**
 * tenantRankingTotal列表
 * Class TenantExamRankingTotalLists
 * @package app\tenantapi\lists\exam
 */
class TenantExamRankingTotalLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * 允许排序的字段，其余参数一律忽略，避免拼接出非法列名
     */
    private const SORT_FIELDS = ['ranking', 'correct_count', 'total_count', 'accuracy', 'integral', 'id'];

    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function setSearch(): array
    {
        // 仅保留等值条件，时间区间/名次区间/用户关键词在 searchQuery 中拼接
        return [
            '=' => ['user_id'],
        ];
    }


    /**
     * @notes 获取tenantRankingTotal列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function lists(): array
    {
        $lists = $this->searchQuery()
            ->with(['user' => function ($query) {
                $query->field('id,nickname,avatar,sn');
            }])
            ->field(['id', 'user_id', 'correct_count', 'total_count', 'accuracy', 'integral', 'ranking', 'create_time', 'update_time'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order($this->resolveOrder(['ranking' => 'asc', 'id' => 'asc']))
            ->select()
            ->toArray();

        foreach ($lists as &$item) {
            $item['user_nickname'] = $item['user']['nickname'] ?? '';
            $item['user_avatar'] = $item['user']['avatar'] ?? '';
            $item['user_sn'] = $item['user']['sn'] ?? '';
            unset($item['user']);
        }
        unset($item);

        return $lists;
    }


    /**
     * @notes 获取tenantRankingTotal数量
     * @return int
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public function count(): int
    {
        return $this->searchQuery()->count();
    }


    /**
     * @notes 列表与总数共用的查询对象，保证筛选口径一致
     * @return \think\db\Query
     */
    private function searchQuery()
    {
        $query = TenantExamRankingTotal::where($this->searchWhere);

        // 记录时间区间（create_time 为 datetime）
        $timeStart = trim((string)($this->params['start_time'] ?? ''));
        $timeEnd = trim((string)($this->params['end_time'] ?? ''));
        if ('' !== $timeStart) {
            $query->where('create_time', '>=', $timeStart);
        }
        if ('' !== $timeEnd) {
            $query->where('create_time', '<=', $timeEnd);
        }

        // 名次区间
        $rankMin = trim((string)($this->params['ranking_min'] ?? ''));
        $rankMax = trim((string)($this->params['ranking_max'] ?? ''));
        if ('' !== $rankMin) {
            $query->where('ranking', '>=', (int)$rankMin);
        }
        if ('' !== $rankMax) {
            $query->where('ranking', '<=', (int)$rankMax);
        }

        // 用户昵称/编号模糊匹配
        $keyword = trim((string)($this->params['user_keyword'] ?? ''));
        if ('' !== $keyword) {
            $userIds = User::query()
                ->where(function ($q) use ($keyword) {
                    $q->where('nickname', 'like', '%' . $keyword . '%')
                        ->whereOr('sn', 'like', '%' . $keyword . '%');
                })
                ->column('id');
            $query->whereIn('user_id', $userIds ?: [0]);
        }

        return $query;
    }


    /**
     * @notes 解析列表排序：字段白名单 + 默认序兜底，保证同分同序
     * @param array $default
     * @return array
     */
    private function resolveOrder(array $default): array
    {
        $field = trim((string)($this->params['field'] ?? ''));
        $order = strtolower(trim((string)($this->params['order_by'] ?? '')));
        if (!in_array($field, self::SORT_FIELDS, true) || !in_array($order, ['asc', 'desc'], true)) {
            return $default;
        }

        $result = [$field => $order];
        foreach ($default as $key => $value) {
            if ($key !== $field) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

}