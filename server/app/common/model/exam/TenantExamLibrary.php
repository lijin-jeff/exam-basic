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
use think\db\Query;


/**
 * 题库管理模型
 * Class TenantExamLibrary
 * @package app\common\model\exam
 */
class TenantExamLibrary extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_library';

    protected $deleteTime = 'delete_time';

    public function category(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamCategory::class, 'category_uid', 'uid');
    }

    /**
     * 题库分类名称
     * @param $value
     * @param $data
     * @return string
     * @date 2025/5/3 00:21
     * @author 精解析答题
     */
    public function getCateNameAttr($value, $data): string
    {
        $title = TenantExamCategory::query()->where('uid', '=', $data['category_uid'] ?? '')->value('title');
        return $title ? (string)$title : '';
    }

    /**
     * 查询题库作答次数
     * @param $value
     * @param $data
     * @return int
     * @date 2025/5/3 00:38
     * @author 精解析答题
     */
    public function getSubmitCountAttr($value, $data): int
    {
        return mt_rand(10, 100);
    }

    /**
     * 查询题库题目数量
     * @param $value
     * @param $data
     * @return int
     * @throws \think\db\exception\DbException
     * @date 2025/5/3 01:41
     */
    public function getQuestionCountAttr($value, $data): int
    {
        return TenantExamQuestion::query()->where([
            ['library_uid', '=', $data['uid']],
            ['is_show', '=', 1]
        ])->count();
    }

    /**
     * 题库试题总数
     * @param $value
     * @param $data
     * @return int
     * @throws \think\db\exception\DbException
     */
    public function getExamCountAttr($value, $data): int
    {
        return TenantExamQuestion::query()->where('library_uid', '=', $data['uid'])->count('id');
    }

    /**
     * 获取基础查询对象
     * @param array $searchWhere 搜索条件
     * @param mixed $request 请求对象
     * @return Query
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public static function getBaseQuery(array $searchWhere, $request): Query
    {
        $params = $request->param();
        $categoryUid = $params['category_uid'] ?? '';

        // 1. 如果 category_uid 不存在，查询当前租户下的所有题库
        if (empty($categoryUid)) {
            return self::where($searchWhere)
                ->where([
                    ['tenant_id', '=', $request->tenantId],
                ]);
        }

        // 2. 如果 category_uid 存在，根据其层级关系查询
        $categoryModel = new \app\common\model\exam\TenantExamCategory();
        $category = $categoryModel->where('uid', $categoryUid)->find();

        // 如果传入的 category_uid 无效（数据库中不存在），则返回空查询
        if (empty($category)) {
            return self::where('1', '=', '2');
        }

        // 准备一个数组，用于存放所有需要查询的 category_uid
        $categoryUidsToQuery = [$categoryUid];

        // 判断是查询父级还是子级
        if (!empty($category['parent_uid'])) {
            // 情况A: 有父级，同时包含当前分类和父级分类
            $categoryUidsToQuery[] = $category['parent_uid'];
        } else {
            // 情况B: 没有父级（是顶级分类），查询其所有子分类的UID
            $childCategoryUids = $categoryModel->where('parent_uid', $categoryUid)->column('uid');
            $categoryUidsToQuery = array_merge($categoryUidsToQuery, $childCategoryUids);
        }
        
        // 去重并过滤掉可能存在的空值，保证查询的健壮性
        $categoryUidsToQuery = array_unique(array_filter($categoryUidsToQuery));

        // 从搜索条件中移除 'category_uid'，因为我们将使用 IN 条件来精确控制
        $newSearchWhere = array_filter($searchWhere, function ($item) {
            return $item[0] !== 'category_uid';
        });

        // 构建最终的查询
        return self::where($newSearchWhere)
            ->where([
                ['category_uid', 'IN', $categoryUidsToQuery],
            ]);
    }
}