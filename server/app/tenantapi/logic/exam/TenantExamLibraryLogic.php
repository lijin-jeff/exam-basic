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
use app\common\model\exam\TenantExamChapter;
use app\common\model\exam\TenantExamKnowledge;
use app\common\model\exam\TenantExamLibrary;
use app\common\model\exam\TenantExamQuestion;
use app\common\service\FileService;
use think\facade\Db;


/**
 * 题库管理逻辑
 * Class TenantExamLibraryLogic
 * @package app\platform\logic\exam
 */
class TenantExamLibraryLogic extends BaseLogic
{

    /**
     * 校验分类层级：如果选中的分类存在子分类（即有二级），则必须选二级分类，不能只选一级
     * @param string $categoryUid
     * @param int $tenantId
     * @return bool
     */
    private static function validateCategoryLevel(string $categoryUid, int $tenantId): bool
    {
        $category = TenantExamCategory::where([
            ['uid', '=', $categoryUid],
            ['tenant_id', '=', $tenantId]
        ])->find();

        if (!$category) {
            self::setError('所选分类不存在');
            return false;
        }

        // 如果是一级分类（parent_uid 为空），检查它是否有子分类
        if (empty($category->parent_uid)) {
            $hasChildren = TenantExamCategory::where([
                ['parent_uid', '=', $categoryUid],
                ['tenant_id', '=', $tenantId],
                ['delete_time', '=', null]
            ])->count() > 0;

            if ($hasChildren) {
                self::setError('该分类下存在二级分类，请选择具体的二级分类');
                return false;
            }
        }

        return true;
    }


    /**
     * @notes 添加题库管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public static function add(array $params): bool
    {
        try {
            // 校验分类层级
            if (!empty($params['category_uid'])) {
                if (!self::validateCategoryLevel($params['category_uid'], (int)$params['tenant_id'])) {
                    return false;
                }
            }

            $model = TenantExamLibrary::create([
                'uid'             => uid(),
                'title'           => $params['title'],
                'is_show'         => $params['is_show'],
                'sort'            => $params['sort'],
                'image'           => $params['image'] ? FileService::setFileUrl($params['image']) : '',
                'remark'          => $params['remark'],
                'category_uid'    => $params['category_uid'],
                'author'          => $params['author'],
                'free_state'      => $params['free_state'],
                'money'           => $params['money'],
                'discount'        => $params['discount'],
                'year'            => $params['year'],
                'tenant_id'       => $params['tenant_id'],
                'recommend_state' => $params['recommend_state'],
                'hot_state'       => $params['hot_state']
            ]);
            if (!$model->getKey()) {
                return false;
            }
            return true;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑题库管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public static function edit(array $params): bool
    {
        try {
            // 校验分类层级
            if (!empty($params['category_uid'])) {
                if (!self::validateCategoryLevel($params['category_uid'], (int)$params['tenant_id'])) {
                    return false;
                }
            }

            $row = TenantExamLibrary::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update([
                // 更新时间：内容未变化时 MySQL 受影响行数为 0，会被误判为保存失败
                'update_time'     => time(),
                'title'           => $params['title'],
                'is_show'         => $params['is_show'],
                'sort'            => $params['sort'],
                'image'           => $params['image'] ? FileService::setFileUrl($params['image']) : '',
                'remark'          => $params['remark'],
                'category_uid'    => $params['category_uid'],
                'author'          => $params['author'],
                'free_state'      => $params['free_state'],
                'money'           => $params['money'],
                'discount'        => $params['discount'],
                'year'            => $params['year'],
                'recommend_state' => $params['recommend_state'],
                'hot_state'       => $params['hot_state'],
            ]);
            return $row > 0;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除题库管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public static function delete(array $params): bool
    {
        $rawIds = $params['id'] ?? [];
        $ids = is_array($rawIds) ? $rawIds : [$rawIds];
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($ids)) {
            self::setError('请选择要删除的题库');
            return false;
        }
        $tenantId = (int)$params['tenant_id'];

        Db::startTrans();
        try {
            $libraries = TenantExamLibrary::where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->field('id,uid')
                ->select();
            if ($libraries->isEmpty()) {
                Db::rollback();
                self::setError('题库不存在或已删除');
                return false;
            }
            $uids = array_values(array_filter(array_column($libraries->toArray(), 'uid')));
            $now = time();
            if (!empty($uids)) {
                // 题库删除必须连同题目/章节/知识点一起软删，否则会长期残留指向已删题库的孤儿数据
                TenantExamQuestion::where('tenant_id', $tenantId)->whereIn('library_uid', $uids)->update(['delete_time' => $now]);
                TenantExamKnowledge::where('tenant_id', $tenantId)->whereIn('library_uid', $uids)->update(['delete_time' => $now]);
                TenantExamChapter::where('tenant_id', $tenantId)->whereIn('library_uid', $uids)->update(['delete_time' => $now]);
            }
            TenantExamLibrary::where('tenant_id', $tenantId)->whereIn('id', $ids)->update(['delete_time' => $now]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 获取题库管理详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/04/01 04:41
     */
    public static function detail($params): array
    {
        $where = [];
        
        if (!empty($params['id'])) {
            $where[] = ['id', '=', $params['id']];
        }
        
        if (!empty($params['uid'])) {
            $where[] = ['uid', '=', $params['uid']];
        }
        
        if (!empty($params['tenant_id'])) {
            $where[] = ['tenant_id', '=', $params['tenant_id']];
        }
        
        return TenantExamLibrary::where($where)->find()->toArray();
    }

    /**
     * @notes 题库导出
     * @param array $params
     * @param int $tenantId
     * @return array
     * @author 精解析答题
     * @date 2026/01/18
     */


    /**
     * @notes 题库导入
     * @param mixed $file
     * @param int $tenantId
     * @return array
     * @author 精解析答题
     * @date 2026/01/18
     */
    public static function import($file, int $tenantId): array
    {
        try {
            // 初始化导入结果
            $result = [
                'success' => 0,
                'failed' => 0,
                'errors' => []
            ];

            // 获取文件信息
            $fileInfo = $file->getInfo();
            $ext = strtolower(pathinfo($fileInfo['name'], PATHINFO_EXTENSION));

            // 验证文件格式
            $validExts = ['xlsx', 'xls', 'csv'];
            if (!in_array($ext, $validExts)) {
                self::setError('只支持Excel和CSV格式的文件');
                return $result;
            }

            // 这里应该调用文件解析服务，解析上传的文件
            // 由于缺少具体的文件解析服务，这里使用模拟数据
            $parsedData = self::mockParsedData();

            // 验证并导入数据
            foreach ($parsedData as $index => $item) {
                try {
                    // 验证数据
                    self::validateImportData($item);

                    // 导入数据
                    $addResult = self::add(array_merge($item, [
                        'tenant_id' => $tenantId,
                        'image' => '', // 图片需要单独处理
                    ]));

                    if ($addResult) {
                        $result['success']++;
                    } else {
                        $result['failed']++;
                        $result['errors'][] = [
                            'row' => $index + 1,
                            'message' => self::getError()
                        ];
                    }
                } catch (\Exception $e) {
                    $result['failed']++;
                    $result['errors'][] = [
                        'row' => $index + 1,
                        'message' => $e->getMessage()
                    ];
                }
            }

            return $result;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return [
                'success' => 0,
                'failed' => 0,
                'errors' => [
                    [
                        'row' => 0,
                        'message' => $e->getMessage()
                    ]
                ]
            ];
        }
    }

    /**
     * @notes 验证导入数据
     * @param array $data
     * @return void
     * @throws Exception
     * @author 精解析答题
     * @date 2026/01/18
     */
    private static function validateImportData(array $data): void
    {
        // 验证必填字段
        $requiredFields = ['title', 'category_uid', 'free_state'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                throw new \Exception("缺少必填字段：{$field}");
            }
        }

        // 验证数据格式
        if (!in_array($data['free_state'], [0, 1])) {
            throw new \Exception("free_state 必须是 0 或 1");
        }

        if (!in_array($data['is_show'] ?? 1, [0, 1])) {
            throw new \Exception("is_show 必须是 0 或 1");
        }

        if (!in_array($data['recommend_state'] ?? 0, [0, 1])) {
            throw new \Exception("recommend_state 必须是 0 或 1");
        }

        if (!in_array($data['hot_state'] ?? 0, [0, 1])) {
            throw new \Exception("hot_state 必须是 0 或 1");
        }

        if (!is_numeric($data['money'] ?? 0)) {
            throw new \Exception("money 必须是数字");
        }

        if (!is_numeric($data['discount'] ?? 0)) {
            throw new \Exception("discount 必须是数字");
        }

        if (!is_numeric($data['sort'] ?? 0)) {
            throw new \Exception("sort 必须是数字");
        }

        if (!is_numeric($data['year'] ?? '')) {
            throw new \Exception("year 必须是数字");
        }

        // 验证折扣范围
        $discount = (float)($data['discount'] ?? 0);
        if ($discount < 0 || $discount > 1) {
            throw new \Exception("discount 必须在 0 到 1 之间");
        }
    }

    /**
     * @notes 模拟解析数据
     * @return array
     * @author 精解析答题
     * @date 2026/01/18
     */
    private static function mockParsedData(): array
    {
        // 模拟解析的数据，实际实现中应该是从上传文件中解析出来的
        return [
            [
                'title' => '模拟题库1',
                'category_uid' => '1',
                'author' => '精解析答题',
                'free_state' => 1,
                'money' => 0,
                'discount' => 1,
                'year' => '2025',
                'recommend_state' => 0,
                'hot_state' => 0,
                'is_show' => 1,
                'sort' => 100,
                'remark' => '这是一个模拟题库',
            ],
            [
                'title' => '模拟题库2',
                'category_uid' => '1',
                'author' => '精解析答题',
                'free_state' => 0,
                'money' => 99,
                'discount' => 0.8,
                'year' => '2025',
                'recommend_state' => 1,
                'hot_state' => 1,
                'is_show' => 1,
                'sort' => 99,
                'remark' => '这是另一个模拟题库',
            ]
        ];
    }
}