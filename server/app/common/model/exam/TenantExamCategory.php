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
use app\common\model\exam\TenantExamLibrary;
use think\model\concern\SoftDelete;
use think\model\relation\BelongsTo;
use think\model\relation\HasMany;


/**
 * 题库分类模型
 * Class ExamCategory
 * @package app\common\model\exam
 */
class TenantExamCategory extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_category';

    protected $deleteTime = 'delete_time';

    /**
     * 获取子类
     * @return HasMany
     * @author 精解析答题
     * @date 2024/4/21 00:51
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, "parent_uid", "uid");
    }

    /**
     * 获取父级分类
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, "parent_uid", "uid")
            ->field('uid,title');
    }

    /**
     * @notes 分类下的题库数量
     * @param mixed $value
     * @param array $data
     * @return int
     * @date 2024/4/21 00:51
     */
    public function getCategoryCountAttr($value, array $data): int
    {
        return TenantExamLibrary::where(['category_uid' => $data['uid']])->count('id');
    }

}