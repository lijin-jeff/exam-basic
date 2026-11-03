<?php
declare(strict_types=1);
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

namespace app\api\lists\exam;

use app\api\lists\BaseApiDataLists;
use app\common\model\exam\TenantExamCategory;
use app\common\model\exam\TenantExamLibrary;

class QuestionlibLists extends BaseApiDataLists
{

    public function setSearch(): array
    {
        return [
        ];
    }

    public function queryWhere(): array
    {
        $where[] = ['is_show', '=', 1];
        $params = request()->param();
        if (!empty($params['recommend_state'])) {
            $where[] = ['recommend_state', '=', $params['recommend_state']];
        }
        if (!empty($params['hot_state'])) {
            $where[] = ['hot_state', '=', $params['hot_state']];
        }
        if (!empty($params['cate_uid'])) {
            $where[] = ['category_uid', '=', $params['cate_uid']];
        }
        if (!empty($params['title'])) {
            $where[] = ['title', 'like', '%' . $params['title'] . '%'];
        }
        if (!empty($params['category_uid'])) {
            $where[] = ['category_uid', '=', $params['category_uid']];
        }
        return $where;
    }

    /**
     * @notes 题库列表
     * @return array
     * @date 2025/5/3 00:01
     * @author 精解析答题
     */
    public function lists(): array
    {
        $request = request();
        $lists = TenantExamLibrary::getBaseQuery($this->queryWhere(), $request)
            ->field(['uid', 'image', 'title', 'category_uid', 'create_time'])
            ->append(['submit_count'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order('sort desc,id desc')
            ->select()
            ->toArray();

        // 批量补全科目：category_uid 为二级科目，parent_uid 为一级科目
        $cateUids = array_values(array_unique(array_filter(array_column($lists, 'category_uid'))));
        $cateMap = $cateUids
            ? TenantExamCategory::whereIn('uid', $cateUids)->column('title,parent_uid', 'uid')
            : [];
        $parentUids = array_values(array_unique(array_filter(array_column($cateMap, 'parent_uid'))));
        $parentMap = $parentUids
            ? TenantExamCategory::whereIn('uid', $parentUids)->column('title', 'uid')
            : [];

        foreach ($lists as &$item) {
            $cate = $cateMap[$item['category_uid']] ?? [];
            $item['cate_name'] = $cate['title'] ?? '';
            $item['cate_parent_name'] = !empty($cate['parent_uid']) ? ($parentMap[$cate['parent_uid']] ?? '') : '';
            $item['create_time'] = date('Y-m-d', strtotime($item['create_time']));
        }
        unset($item);

        return $lists;
    }

    /**
     * @return int
     * @date 2025/5/3 00:01
     * @author 精解析答题
     */
    public function count(): int
    {
        $request = request();
        return TenantExamLibrary::getBaseQuery($this->queryWhere(), $request)->count();
    }
}
