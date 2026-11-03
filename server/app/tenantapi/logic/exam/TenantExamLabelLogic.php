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
use app\common\model\exam\TenantExamLabel;


/**
 * 题库标签逻辑
 * Class TenantExamLabelLogic
 * @package app\tenantapi\logic\exam
 */
class TenantExamLabelLogic extends BaseLogic
{


    /**
     * 查询分类
     * @param array $params
     * @return array
     */
    public static function labelList(array $params): array
    {
        return TenantExamLabel::where([
            ['tenant_id', '=', $params['tenant_id']],
            ['library_uid', '=', $params['library_uid']],
            ['is_show', '=', 1]
        ])->column(["uid", "title"]);
    }

    /**
     * @notes 添加题库标签（支持批量添加）
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function add(array $params): bool
    {
        try {
            // 分割标签名称，支持多行输入
            $titles = array_filter(array_map('trim', explode(PHP_EOL, $params['title'])));
            
            // 验证输入
            if (empty($titles)) {
                self::setError('请输入标签名称');
                return false;
            }
            
            // 准备批量插入数据
            $insertData = [];
            foreach ($titles as $title) {
                if (empty($title)) continue;
                
                $insertData[] = [
                    'title'                   => $title,
                    'is_show'                 => $params['is_show'],
                    'sort'                    => $params['sort'],
                    'default_checked'         => (int)($params['default_checked'] ?? 0),
                    'is_filter'               => (int)($params['is_filter'] ?? 1),
                    'uid'                     => uid(),
                    'tenant_id'               => $params['tenant_id'],
                    "library_uid"             => $params['library_uid'] ?? '0',
                    'create_time'             => time(),
                    'update_time'             => time()
                ];
            }
            
            // 批量插入
            if (!empty($insertData)) {
                $result = TenantExamLabel::insertAll($insertData);
                return $result !== false;
            }
            
            return false;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑题库标签
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function edit(array $params): bool
    {
        try {
            // 只更新实际传入的字段（兼容列表页开关的 partial update）
            $allowed = ['title', 'is_show', 'sort', 'default_checked', 'is_filter', 'library_uid'];
            $update = [];
            foreach ($allowed as $field) {
                if (isset($params[$field])) {
                    $update[$field] = $field === 'default_checked' || $field === 'is_filter'
                        ? (int)$params[$field]
                        : $params[$field];
                }
            }
            if (empty($update)) return true;
            // 更新时间：字段值未变化时受影响行数为 0，会被误判为保存失败
            $update['update_time'] = time();
            $row = TenantExamLabel::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update($update);
            return $row > 0;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除题库标签
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function delete(array $params): bool
    {
        if (is_array($params["id"])) {
            return TenantExamLabel::whereIn("id", $params["id"])->where([   
                ['tenant_id', '=', $params['tenant_id']],
            ])->update(['delete_time' => time()]) > 0;
        }
        return TenantExamLabel::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']],
            ])->update(['delete_time' => time()]) > 0;
    }


    /**
     * @notes 获取题库标签详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/04/01 01:51
     */
    public static function detail($params): array
    {
        //print_r($params);
        $query = TenantExamLabel::where([
            ['id', '=', $params['id']],
            ['tenant_id', '=', $params['tenant_id']],
            ["library_uid", "=", $params["library_uid"]]
        ]);
        //print_r($query->find()->toArray());
        //echo $query->getLastSql();
        return $query->find()->toArray();
    }

}