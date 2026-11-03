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

namespace app\tenantapi\lists\exam\resource;


use app\tenantapi\lists\BaseAdminDataLists;
use app\common\lists\ListsSearchInterface;
use app\common\model\resource\TenantResource;
use app\common\model\resource\TenantResourceCategory;
use app\common\utils\CategoryTreeUtil;


/**
 * 资源管理列表
 * Class TenantResourceLists
 * @package app\platform\lists\exam\resource
 */
class TenantResourceLists extends BaseAdminDataLists implements ListsSearchInterface
{

    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function setSearch(): array
    {
        // category_uid 不在此做等值匹配：资源挂在二级分类上，按一级分类筛选时需展开为
        // 「自身 + 全部子孙」，否则等值匹配必然无结果，见 searchQuery()
        return [
            '='      => ['is_show', 'free_state', 'year'],
            '%like%' => ['title', 'author'],
        ];
    }


    /**
     * @notes 获取资源管理列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function lists(): array
    {
        // 排序白名单校验：仅允许指定字段与升降序，非法值回退默认排序 id desc
        $orderMap = [
            'sort' => 'sort',
            'integral' => 'integral',
            'year' => 'year',
            'create_time' => 'create_time',
            'update_time' => 'update_time',
            'id' => 'id',
        ];
        // strict_types 下防数组入参强转报错
        $orderFieldRaw = $this->request->param('order_field', '');
        $orderTypeRaw = $this->request->param('order_type', '');
        $orderField = is_string($orderFieldRaw) ? $orderFieldRaw : '';
        $orderType = strtolower(is_string($orderTypeRaw) ? $orderTypeRaw : '') === 'asc' ? 'asc' : 'desc';

        $order = ['id' => 'desc'];
        if (isset($orderMap[$orderField])) {
            $order = [$orderMap[$orderField] => $orderType, 'id' => 'desc'];
        }

        $list = $this->searchQuery()
            ->with([
                'category' => function ($query) {
                    $query->field(['uid', 'title']);
                },
                'categoryParent' => function ($query) {
                    $query->field(['uid', 'title']);
                },
                'examCategory' => function ($query) {
                    $query->field(['uid', 'title']);
            }])
            ->field(['id', 'uid', 'title', 'is_show', 'sort', 'create_time', 'update_time', 'image', 'remark', 'category_parent_uid', 'category_uid', 'exam_category_uid','author', 'free_state', 'integral', 'year', 'file_input_type', 'file_url'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order($order)
            ->select()
            ->toArray();

        // 一级分类展示不依赖冗余字段 category_parent_uid（历史数据可能为空），直接按分类树向上回溯拼接
        foreach ($list as &$item) {
            $item['category_full_title'] = CategoryTreeUtil::titlePath(TenantResourceCategory::class, strval($item['category_uid'] ?? ''));
        }
        unset($item);

        return $list;
    }


    /**
     * @notes 获取资源管理数量
     * @return int
     * @author 精解析答题
     * @date 2025/06/17 00:37
     */
    public function count(): int
    {
        return $this->searchQuery()->count();
    }


    /**
     * @notes 带分类筛选的查询对象，lists 与 count 共用，保证总数与列表口径一致
     * @return \think\db\Query
     */
    private function searchQuery()
    {
        $query = TenantResource::where($this->searchWhere);
        $categoryUidRaw = $this->params['category_uid'] ?? '';
        // strict_types 下防数组入参强转报错
        $categoryUid = is_string($categoryUidRaw) ? trim($categoryUidRaw) : '';
        if ('' !== $categoryUid) {
            $query->whereIn('category_uid', CategoryTreeUtil::subtreeUids(TenantResourceCategory::class, $categoryUid));
        }
        return $query;
    }

}