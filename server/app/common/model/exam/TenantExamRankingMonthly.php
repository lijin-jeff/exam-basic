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

namespace app\common\model\exam;


use app\common\model\BaseModel;
use think\model\concern\SoftDelete;


/**
 * tenantRankingMonthly模型
 * Class TenantExamRankingMonthly
 * @package app\common\model\exam
 */
class TenantExamRankingMonthly extends BaseModel
{
    use SoftDelete;
    protected $name = 'tenant_exam_ranking_monthly';
    protected $deleteTime = 'delete_time';

    /**
     * 关联查询，通过user_id查询用户最新的姓名和头像
     * @param $userId
     * @return \think\model\relation\BelongsTo
     * @author 精解析答题
     * @date 2025/12/20
     */
    public function user(): \think\model\relation\HasOne
    {
        return $this->hasOne(\app\common\model\user\User::class, 'id', 'user_id')
            ->field('id,nickname,avatar');
    }
}