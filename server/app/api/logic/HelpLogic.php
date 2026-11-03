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
namespace app\api\logic\exam;

use app\common\logic\BaseLogic;
use app\common\model\exam\Help;
use think\facade\Db;

class HelpLogic extends BaseLogic
{

    /**
     * 帮助中心详情
     * @param array $params
     * @return array
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function helpContent(array $params): array
    {
        $help = Help::query()->where([
            ['id', '=', $params['id']],
            ['is_show', '=', 1]
        ])->findOrEmpty();
        if ($help->isEmpty()) return [];
        Help::query()->where([
            ['id', '=', $params['id']]
        ])->update(['click_actual' => Db::raw('click_actual + 1')]);
        $help = $help->toArray();
        return $help;
    }

}
