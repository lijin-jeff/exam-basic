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
use app\common\model\exam\Help;

class HelpLists extends BaseApiDataLists
{


    public function lists(): array
    {
        $lists = Help::query()
            ->where([
                ['is_show', '=', 1]
            ])
            ->field(['id', 'image', 'title', 'create_time'])
            ->order('sort desc,id desc')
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
        return Help::query()
            ->where([
                ['is_show', '=', 1]
            ])
            ->count();
    }
}
