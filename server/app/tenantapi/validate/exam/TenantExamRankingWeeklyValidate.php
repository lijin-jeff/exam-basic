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

namespace app\tenantapi\validate\exam;


use app\common\validate\BaseValidate;


/**
 * tenantRankingWeekly验证器
 * Class TenantExamRankingWeeklyValidate
 * @package app\tenantapi\validate\exam
 */
class TenantExamRankingWeeklyValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'correct_count' => 'integer|egt:0',
        'total_count' => 'integer|egt:0',
        'accuracy' => 'float|between:0,100',
        'integral' => 'integer|egt:0',
        'ranking' => 'integer|egt:0',
        'week_start_date' => 'date',
        'week_end_date' => 'date',
        'week_number' => 'integer|between:1,53',
        'year' => 'integer|egt:2000',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'correct_count' => '答对题数',
        'total_count' => '答题总数',
        'accuracy' => '正确率',
        'integral' => '积分',
        'ranking' => '排名',
    ];


    /**
     * @notes 编辑场景
     * @return TenantExamRankingWeeklyValidate
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function sceneEdit()
    {
        return $this->only(['id', 'correct_count', 'total_count', 'accuracy', 'integral', 'ranking']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamRankingWeeklyValidate
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return TenantExamRankingWeeklyValidate
     * @author likeadmin
     * @date 2025/08/24 10:48
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}