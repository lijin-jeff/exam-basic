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
namespace app\api\lists\exam;

use app\api\lists\BaseApiDataLists;
use app\common\model\exam\TenantVersionUpdate;

class VersionUpdateLists extends BaseApiDataLists
{



    /**
     * 获取版本更新列表
     * @param array $params
     * @return array
     */
    public function lists(): array
    {
        $lists = TenantVersionUpdate::query()
            ->where([
                ['status', '=', 1]
            ])
            ->field(['id', 'version', 'info', 'status', 'release_time', 'create_time'])
            ->order('id desc, release_time desc')
            ->select()
            ->toArray();
        return $lists;
    }

    /**
     * 获取数据总数
     * @return int
     */
    public function count(): int
    {
        return TenantVersionUpdate::query()
            ->where([
                ['status', '=', 1]
            ])
            ->count();
    }
}
