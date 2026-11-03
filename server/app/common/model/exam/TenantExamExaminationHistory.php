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

class TenantExamExaminationHistory extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_examination_history';

    protected $deleteTime = 'delete_time';

    public function examination(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo('app\common\model\exam\TenantExamExamination', 'examination_uid', 'uid');
    }

    /**
     * @notes 关联用户信息
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function user(): \think\model\relation\HasOne
    {
        return $this->hasOne('app\common\model\user\User', 'id', 'user_uid')
            ->field('id,nickname,avatar,sn');
    }

    /**
     * @notes 关联题库信息
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function library()
    {
        return $this->hasOne('app\common\model\exam\TenantExamLibrary', 'uid', 'examination_uid')
            ->field('uid,title');
    }

    /**
     * @notes 关联试卷信息
     * @return \think\model\relation\HasOne
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function paper()
    {
        return $this->hasOne('app\common\model\exam\TenantExamExamination', 'uid', 'paper_uid')
            ->field('uid,title');
    }

    /**
     * @notes 获取器-考试时间格式化
     * @param $value
     * @return string
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function getCreateTimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', substr($value, 0, 10)) : '';
    }

    /**
     * @notes 获取器-提交时间格式化
     * @param $value
     * @return string
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function getSubmitTimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', substr($value, 0, 10)) : '';
    }

    /**
     * @notes 获取器-正确率
     * @param $value
     * @return string
     * @author 精解析答题
     * @date 2026/01/01
     */
    public function getAccuracyRateAttr($value)
    {
        return number_format((float)$value, 2);
    }

}