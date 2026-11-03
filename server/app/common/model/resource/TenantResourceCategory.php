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
declare (strict_types=1);

namespace app\common\model\resource;


use app\common\model\BaseModel;
use think\model\concern\SoftDelete;
use think\model\relation\HasMany;


/**
 * 资源分类模型
 * Class TenantResourceCategory
 * @package app\common\model\resource
 */
class TenantResourceCategory extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_resource_category';

    protected $deleteTime = 'delete_time';

    public function children(): HasMany
    {
        return $this->hasMany(self::class, "parent_uid", "uid");
    }
    
    /**
     * 所属题库分类
     * @return \think\model\relation\BelongsTo
     */
    public function examCategory()
    {
        return $this->belongsTo(\app\common\model\exam\TenantExamCategory::class, 'exam_category_uid', 'uid');
    }
    
     /**
     * 获取所属题库分类名称
     * @param $value
     * @param $data
     * @return mixed|string
     */
    public function getExamCategoryTitleAttr($value, $data)
    {
        if (isset($this->examCategory) && $this->examCategory) {
            return $this->examCategory->title;
        }
        return '';
    }
}