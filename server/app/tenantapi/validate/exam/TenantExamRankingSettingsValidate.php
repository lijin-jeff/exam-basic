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
 * rankingSettings验证器
 * Class TenantExamRankingSettingsValidate
 * @package app\tenantapi\validate\exam
 */
class TenantExamRankingSettingsValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'number',
        'ranking_type' => 'require|array|min:1',
        'ranking_dimension' => 'require|min:1',
        'display_top_count' => 'require|number|between:10,100',
        'reset_time_day' => 'require',
        'reset_time_week' => 'require',
        'reset_time_month' => 'require',
        'reset_time_total' => 'require',
        'reward_rule' => 'require',
        'is_show' => 'require|in:0,1',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'ID',
        'ranking_type' => '排行榜类型',
        'ranking_dimension' => '显示维度',
        'display_top_count' => '展示数量',
        'reset_time_day' => '日榜重置时间',
        'reset_time_week' => '周榜重置时间',
        'reset_time_month' => '月榜重置时间',
        'reset_time_total' => '总榜重置时间',   
        'reward_rule' => '奖励规则',
        'is_show' => '是否启用',
    ];


    /**
     * @notes 添加场景
     * @return TenantExamRankingSettingsValidate
     * @author 精解析答题
     * @date 2025/08/24 13:16
     */
    public function sceneAdd()
    {
        return $this->only(['ranking_type','ranking_dimension','display_top_count','reset_time_day','reset_time_week','reset_time_month','reset_time_total','reward_rule','is_show']);
    }


    /**
     * @notes 编辑场景
     * @return TenantExamRankingSettingsValidate
     * @author 精解析答题
     * @date 2025/08/24 13:16
     */
    public function sceneEdit()
    {
        return $this->only(['id','ranking_type','ranking_dimension','display_top_count','reset_time_day','reset_time_week','reset_time_month','reset_time_total','reward_rule','is_show']);
    }


    /**
     * @notes 删除场景
     * @return TenantExamRankingSettingsValidate
     * @author 精解析答题
     * @date 2025/08/24 13:16
     */
    public function sceneDelete()
    {
        return $this->only(['id'])->append(['id' => 'require|number']);
    }

}