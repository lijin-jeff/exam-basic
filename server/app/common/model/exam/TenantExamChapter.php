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
use think\model\relation\HasMany;


/**
 * 题库章节模型
 * Class TenantExamChapter
 * @package app\common\model\exam
 */
class TenantExamChapter extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_chapter';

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
     * 获取父类
     * @return \think\model\relation\BelongsTo
     * @author 精解析答题
     * @date 2024/4/21 00:51
     */
    public function parent(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(self::class, "parent_uid", "uid")
            ->where('is_show', 1)
            ->field('uid,title,parent_uid')
            ->with(['parent' => function ($query) {
                $query->where('is_show', 1)->field('uid,title');
            }]);
    }

    /**
     * 子级章节
     * @param $value
     * @param $data
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @date 2025/5/10 03:24
     */
    public function getChildrenChapterAttr($value, $data): array
    {
        return self::query()->where([
            ['parent_uid', '=', $data['uid']],
            ['is_show', '=', 1]
        ])->append(['exam_count'])->field(['uid', 'title', 'parent_uid'])->select()->toArray();
    }

    /**
     * 查询章节下的试题总数
     * @param $value
     * @param $data
     * @return int
     * @throws \think\db\exception\DbException
     * @date 2025/5/10 03:27
     */
    public function getExamCountAttr($value, $data): int
    {
        return TenantExamQuestion::query()->where([
            ['chapter_uid', '=', $data['uid']],
            ['is_show', '=', 1]
        ])->count();
    }
}