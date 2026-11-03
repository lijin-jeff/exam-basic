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
use app\common\model\exam\TenantUserIntegralLog;
use app\common\lists\ListsSearchInterface;


/**
 * integral列表
 * Class TenantUserIntegralLogLists
 * @package app\tenantapi\listsexam
 */
class TenantUserIntegralLogLists extends BaseAdminDataLists implements ListsSearchInterface 
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function setSearch(): array
    {
        return [
            '=' => ['tenant_id', 'user_id', 'action', 'change_amount', 'remark', 'extra', 'title', 'change_type', 'action_type'],
        ];
    }


    /**
     * @notes 获取integral列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function lists(): array
    {
        return TenantUserIntegralLog::where($this->searchWhere)
            ->field(['id', 'user_id', 'action', 'change_amount', 'remark', 'create_time', 'title', 'change_type', 'action_type'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
    }


    /**
     * @notes 获取integral数量
     * @return int
     * @author 精解析题库
     * @date 2025/08/26 09:14
     */
    public function count(): int
    {
        return TenantUserIntegralLog::where($this->searchWhere)->count();
    }

}