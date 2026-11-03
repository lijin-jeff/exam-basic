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
use app\common\model\exam\TenantVersionUpdate;
use app\common\model\user\UserSubscribe;
use think\facade\Db;

class VersionUpdateLogic extends BaseLogic
{

    /**
     * 版本更新详情
     * @param array $params
     * @return array
     * @link 
     * @email 
     * @author 精解析答题
     */
    public static function versionUpdateContent(array $params): array
    {
        $versionUpdate = TenantVersionUpdate::query()->where([
            ['id', '=', $params['id']],
            ['status', '=', 1]
        ])->findOrEmpty();
        if ($versionUpdate->isEmpty()) return [];
        $versionUpdate = $versionUpdate->toArray();
        return $versionUpdate;
    }

    /**
     * 版本更新订阅状态
     * @param array $params
     * @return array
     * @link 
     * @email 
     * @author 精解析答题
     */

    public static function versionUpdateSubscribeStatus(array $params): int
    {
        $userId = $params['user_uid'] ?? 0;
        $isFollowed =  UserSubscribe::where([
            'user_id' => $userId,
            'type' => 'version_update',
            'subscribe_status' => 1,
            'is_pushed' => 0
        ])->findOrEmpty();
        return $isFollowed->isEmpty() ? 0 : 1;
    }
}
