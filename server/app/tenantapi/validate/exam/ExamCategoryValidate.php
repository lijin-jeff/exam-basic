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
 * 题库分类验证器
 * Class ExamCategoryValidate
 * @package app\platform\validate\exam
 */
class ExamCategoryValidate extends BaseValidate
{

    /**
     * 设置校验规则
     * @var string[]
     */
    protected $rule = [
        'id'           => 'require',
        'title'        => 'require',
        'is_show'      => 'require|integer',
        'sort'         => 'require',
        'is_recommend' => 'require',
        'is_public'    => 'integer|in:0,1',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id'           => 'id',
        'title'        => '科目名称',
        'is_show'      => '启用状态',
        'sort'         => '显示权重',
        'is_recommend' => '是否推荐',
        'is_public'    => '是否公共科目',
    ];


    /**
     * @notes 添加场景
     * @return ExamCategoryValidate
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function sceneAdd(): ExamCategoryValidate
    {
        return $this->only(['title', 'is_show', 'sort', 'is_recommend', 'is_public']);
    }


    /**
     * @notes 编辑场景
     * @return ExamCategoryValidate
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function sceneEdit(): ExamCategoryValidate
    {
        return $this->only(['id', 'title', 'is_show', 'sort', 'is_recommend', 'is_public']);
    }


    /**
     * @notes 删除场景
     * @return ExamCategoryValidate
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function sceneDelete(): ExamCategoryValidate
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return ExamCategoryValidate
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public function sceneDetail(): ExamCategoryValidate
    {
        return $this->only(['id']);
    }

        /**
     * @notes  更改状态场景
     * @return ExamCategoryValidate
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public function sceneStatus(): ExamCategoryValidate
    {
        return $this->only(['id', 'uid', 'is_show']);
    }

    /**
     * @notes  切换公共科目场景
     * @return ExamCategoryValidate
     */
    public function scenePublic(): ExamCategoryValidate
    {
        return $this->only(['id', 'uid', 'is_public']);
    }
}