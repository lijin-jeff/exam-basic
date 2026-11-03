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

namespace app\tenantapi\lists\exam\countdown;

use app\tenantapi\lists\BaseAdminDataLists;
use app\common\lists\ListsSearchInterface;

use app\common\model\exam\countdown\TenantExamCelebrityQuote;

/**
 * 名人名言列表
 * Class CelebrityLists
 * @package app\tenantapi\lists\exam\countdown
 */
class CelebrityLists extends BaseAdminDataLists implements ListsSearchInterface
{
    /**
     * @notes 设置搜索条件
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['content'],
            '%like%' => ['category'],
        ];
    }
    
    /**
     * @notes 设置支持排序字段
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function setSortFields(): array
    {
        return ['id' => 'id', 'create_time' => 'create_time', 'update_time' => 'update_time'];
    }
    
    /**
     * @notes 设置默认排序
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function setDefaultOrder(): array
    {
        return ['id' => 'desc'];
    }
    
    /**
     * @notes 获取列表数据
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function lists(): array
    {
        $list = TenantExamCelebrityQuote::where($this->searchWhere)
            ->limit($this->limitOffset, $this->limitLength)
            ->order($this->sortOrder)
            ->select()
            ->toArray();
        
        return $this->format($list);
    }
    
    /**
     * @notes 获取总数
     * @return int
     * @author likeadmin
     * @date 2024/01/08
     */
    public function count(): int
    {
        return TenantExamCelebrityQuote::where($this->searchWhere)->count();
    }
    
    /**
     * @notes 处理列表数据
     * @param array $list
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function format(array $list): array
    {
        $result = [];
        if (!empty($list)) {
            foreach ($list as $item) {
                $result[] = [
                    'id' => $item['id'],
                    'content' => $item['content'],
                    'category' => $item['category'] ?? '',
                    'create_time' => $item['create_time'],
                    'update_time' => $item['update_time'],
                ];
            }
        }
        return $result;
    }
    
    /**
     * @notes 扩展数据
     * @return array
     * @author likeadmin
     * @date 2024/01/08
     */
    public function extend()
    {
        return [];
    }
}