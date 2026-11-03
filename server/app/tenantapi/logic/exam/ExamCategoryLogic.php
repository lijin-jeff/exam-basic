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

namespace app\tenantapi\logic\exam;


use app\common\logic\BaseLogic;
use app\common\model\exam\TenantExamCategory;
use app\common\model\exam\TenantExamLibrary;
use app\common\model\exam\countdown\TenantExamCountdown;
use app\common\utils\CategoryTreeUtil;


/**
 * 题库分类逻辑
 * Class ExamCategoryLogic
 * @package app\platform\logic\exam
 */
class ExamCategoryLogic extends BaseLogic
{
    /**
     * 查询一级分类
     * @param array $params
     * @return array
     * @date 2025/4/1 02:58
     * @author 精解析答题 
     */
    public static function parentList(array $params): array
    {
        return TenantExamCategory::where([
            ['tenant_id', '=', $params['tenant_id']],
            ["parent_uid", "=", '']
        ])->order(['sort' => 'desc', 'id' => 'asc'])->column(["uid", "title"]);
    }

    /**
     * @notes 处理倒计时插入和更新
     * @param array $params 包含tenant_id, title, sort等参数
     * @param int $exam_time 考试时间戳
     * @param string $category_uid 分类UID
     * @return void
     * @author 精解析答题
     * @date 2026/01/09
     */
    private static function handleCountdown(array $params, int $exam_time, string $category_uid): void
    {
        try {
            if (empty($category_uid)) {
                return;
            }
            
            if ($exam_time <= 0) {
                return;
            }
            
            $targetDate = date('Y-m-d', $exam_time);
            $targetTimestamp = strtotime($targetDate . ' 23:59:59');

            
            // BaseModel有全局作用域tenantId，会自动添加tenant_id条件
            // 所以这里只需要添加category_uid条件
            $existingCountdown = TenantExamCountdown::where('category_uid', $category_uid)->find();
            

            if ($existingCountdown) {
                if ($targetTimestamp > time()) {
                    $existingCountdown->target_date = $targetDate;
                    $existingCountdown->title = $params['title'] . '考试';
                    $existingCountdown->sort = (int)($params['sort'] ?? 0);
                    $existingCountdown->save();
                } else {
                    $existingCountdown->delete();
                    TenantExamCountdown::create([
                        'target_date' => $targetDate,
                        'title' => $params['title'] . '考试',
                        'sort' => (int)($params['sort'] ?? 0),
                        'category_uid' => $category_uid,
                        'status' => 1,
                    ]);
                }
            } else {
                TenantExamCountdown::create([
                    'target_date' => $targetDate,
                    'title' => $params['title'] . '考试',
                    'sort' => (int)($params['sort'] ?? 0),
                    'category_uid' => $category_uid,
                    'status' => 1,
                ]);
            }
        } catch (\Exception $e) {
            \think\facade\Log::error('处理倒计时异常：' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    /**
     * @notes 添加题库分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function add(array $params): bool
    {
        try {
            // 处理考试时间
            $exam_time = !empty($params['exam_time']) ? strtotime($params['exam_time']) : 0;

            // 父级口径归一：与 edit() 一致，一级科目统一存空串，避免写入裸 '0' 导致一级查询漏数据
            $parentUid = CategoryTreeUtil::normalizeUid($params['parent_uid'] ?? '');
            
            $model = TenantExamCategory::create([
                'title'        => $params['title'],
                'is_show'      => $params['is_show'],
                'sort'         => $params['sort'],
                'cover'        => $params['cover'],
                'is_recommend' => $params['is_recommend'],
                'icon'         => $params['icon'],
                'is_public'    => $params['is_public'] ?? 0,
                'uid'          => uid(),
                "parent_uid"   => $parentUid,
                'tenant_id'    => $params['tenant_id'],
                'exam_time'    => $exam_time,
            ]);
            
            if (!$model->getKey()) {
                return false;
            }
            
            // 创建分类后，自动创建一个默认题库挂到该分类下
            try {
                TenantExamLibrary::create([
                    'uid'             => uid(),
                    'title'           => $params['title'] . '（默认题库）',
                    'is_show'         => 0,
                    'sort'            => 0,
                    'image'           => '',
                    'remark'          => '分类创建时自动生成的默认题库',
                    'category_uid'    => $model->uid,
                    'author'          => '精解析答题',
                    'free_state'      => 2,
                    'money'           => 0,
                    'discount'        => 0,
                    'year'            => 0,
                    'tenant_id'       => $params['tenant_id'],
                    'recommend_state' => 0,
                    'hot_state'       => 0,
                ]);
            } catch (\Exception $e) {
                \think\facade\Log::warning('创建分类默认题库失败：' . $e->getMessage());
            }
            
            //exam_time插入倒计时表
            if ($exam_time) {
                self::handleCountdown($params, $exam_time, $model->uid);
            }
            
            return true;
        } catch (\think\exception\ValidateException $e) {
            // 记录验证错误日志
            \think\facade\Log::error('题库分类添加验证失败：' . $e->getError());
            self::setError($e->getError());
            return false;
        } catch (\Exception $e) {
            // 记录异常错误日志
            \think\facade\Log::error('题库分类添加异常失败：' . $e->getMessage());
            self::setError('添加失败：' . $e->getMessage());
            return false;
        }       
    }


    /**
     * @notes 编辑题库分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function edit(array $params): bool
    {
        try {
            // 处理考试时间
            $exam_time = !empty($params['exam_time']) ? strtotime($params['exam_time']) : 0;

            // 父级口径归一：'0' / NULL / 空串统一存空串，前端回显与一级分类查询才能对上
            $parentUid = CategoryTreeUtil::normalizeUid($params['parent_uid'] ?? '');

            // 成环校验：不能把自己或自己的子孙科目设为上级科目
            $currentUid = strval(TenantExamCategory::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->value('uid'));
            if ('' !== $parentUid && CategoryTreeUtil::isInSubtree(TenantExamCategory::class, $currentUid, $parentUid)) {
                self::setError('不能将自身或其子科目设置为上级科目');
                return false;
            }

            // 更新分类信息
            $row = TenantExamCategory::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update([
                'title'        => $params['title'],
                'is_show'      => $params['is_show'],
                'sort'         => $params['sort'],
                'cover'        => $params['cover'],
                'is_recommend' => $params['is_recommend'],
                'icon'         => $params['icon'],
                'is_public'    => $params['is_public'] ?? 0,
                "parent_uid"   => $parentUid,
                'exam_time'    => $exam_time,
            ]);
            
            // 无论是否更新了数据，只要exam_time有效就处理倒计时
            if ($exam_time) {
                self::handleCountdown($params, $exam_time, $params['uid']);
            }
            
            // $row >= 0 表示操作成功，0 表示没有数据被修改
            return $row >= 0;
        } catch (\Exception $e) {
            self::setError('编辑失败：' . $e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除题库分类
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function delete(array $params): bool
    {
        if (is_array($params["id"])) {
            return TenantExamCategory::whereIn("id", $params["id"])->where([
                    ['tenant_id', '=', $params['tenant_id']]
                ])->update(['delete_time' => time()]) > 0;
        }
        return TenantExamCategory::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update(['delete_time' => time()]) > 0;
    }


    /**
     * @notes 获取题库分类详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function detail($params): array
    {
        $where = [];
        if (isset($params['id'])) {
            $where[] = ['id', '=', $params['id']];
        }
        if (isset($params['uid'])) {
            $where[] = ['uid', '=', $params['uid']];
        }
        $where[] = ['tenant_id', '=', $params['tenant_id']];
        $data = TenantExamCategory::where($where)->find();
        if (!$data) {
            return [];
        }
        $result = $data->toArray();
        // 将exam_time时间戳转换为日期字符串格式
        if (!empty($result['exam_time'])) {
            $result['exam_time'] = date('Y-m-d', $result['exam_time']);
        } else {
            $result['exam_time'] = '';
        }
        return $result;
    }

    /**
     * 分类树
     * @param array $params
     * @return array
     * @link 
     * @date 2024/4/21 00:45
     * @author 精解析答题
     */
    public static function categoryTree(array $params): array
    {
        $items = TenantExamCategory::where([
            ['tenant_id', '=', $params['tenant_id']],
            ["parent_uid", "=", ""]
        ])->with(["children" => function ($query) {
            $query->field(["uid", "parent_uid", "title"])->order(['sort' => 'desc', 'id' => 'asc']);
        }])->field(["uid", "parent_uid", "title"])
            ->order(['sort' => 'desc', 'id' => 'asc'])
            ->select()->toArray();
        
        foreach ($items as $key => $value) {
            foreach ($value["children"] as $k => $v) {
                unset($items[$key]["children"][$k]["parent_uid"]);
            }
        }
        
        return $items;
    }

      /**
     * @notes  更改题库分类状态
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function updateStatus(array $params): bool
    {
        TenantExamCategory::update([
            'is_show' => $params['is_show']
        ], ['id' => $params['id'], 'uid' => $params['uid']]);
        //同时将子分类的状态更改为与父分类相同
        TenantExamCategory::where([
            ['parent_uid', '=', $params['uid']],
        ])->update([
            'is_show' => $params['is_show']
        ]);
        return true;                                                               
    }

    /**
     * @notes  切换是否公共科目
     * @param array $params
     * @return bool
     */
    public static function updatePublic(array $params): bool
    {
        TenantExamCategory::update([
            'is_public' => (int)$params['is_public']
        ], ['id' => $params['id'], 'uid' => $params['uid']]);
        return true;
    }

}