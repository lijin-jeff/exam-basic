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

namespace app\tenantapi\lists\article;

use app\tenantapi\lists\BaseAdminDataLists;
use app\common\lists\ListsSearchInterface;
use app\common\lists\ListsSortInterface;
use app\common\model\article\Article;
use app\common\model\exam\TenantExamCategory;
use app\common\utils\CategoryTreeUtil;

/**
 * 资讯列表
 * Class ArticleLists
 * @package app\tenantapi\lists\article
 */
class ArticleLists extends BaseAdminDataLists implements ListsSearchInterface, ListsSortInterface
{

    /**
     * @notes  设置搜索条件
     * @return array
     * @author heshihu
     * @date 2022/2/8 18:39
     */
    public function setSearch(): array
    {
        // 搜索条件，
        // exam_category_uid 不在此做等值匹配：文章多挂在二级科目分类上，选一级时需展开子孙分类
        return [
            '%like%' => ['title'],
            '=' => ['cid', 'is_show', 'is_external_link']

        ];
    }

    /**
     * @notes  设置支持排序字段
     * @return array
     * @author heshihu
     * @date 2022/2/8 18:39
     */
    public function setSortFields(): array
    {
        // 支持排序的字段
        return ['create_time' => 'create_time', 'id' => 'id', 'sort' => 'sort'];
    }

    /**
     * @notes  设置默认排序
     * @return array
     * @author heshihu
     * @date 2022/2/9 15:08
     */
    public function setDefaultOrder(): array
    {
        return ['sort' => 'desc', 'id' => 'desc'];
    }

    /**
     * @notes  获取管理列表
     * @return array
     * @author heshihu
     * @date 2022/2/21 17:11
     */
    public function lists(): array
    {

        $ArticleLists = $this->searchQuery()
            ->with(['examCategory'])
            ->append(['cate_name', 'click', 'exam_category_title'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order($this->sortOrder)
            ->select()
            ->toArray();

        // 所属题库补全上级路径，避免只显末级科目名
        foreach ($ArticleLists as &$item) {
            $item['exam_category_full_title'] = CategoryTreeUtil::titlePath(TenantExamCategory::class, strval($item['exam_category_uid'] ?? ''));
        }
        unset($item);

        return $ArticleLists;
    }


    /**
     * @notes 带题库分类筛选的查询对象，lists 与 count 共用，保证总数与列表口径一致
     * @return \think\db\Query
     */
    private function searchQuery()
    {
        $query = Article::where($this->searchWhere);

        $categoryUidRaw = $this->params['exam_category_uid'] ?? '';
        $categoryUid = is_string($categoryUidRaw) ? trim($categoryUidRaw) : '';
        if ('' !== $categoryUid) {
            $query->whereIn('exam_category_uid', CategoryTreeUtil::subtreeUids(TenantExamCategory::class, $categoryUid));
        }

        return $query;
    }

    /**
     * @notes  获取数量
     * @return int
     * @author heshihu
     * @date 2022/2/9 15:12
     */
    public function count(): int
    {
        return $this->searchQuery()->count();
    }

    public function extend()
    {
        return [];
    }
}