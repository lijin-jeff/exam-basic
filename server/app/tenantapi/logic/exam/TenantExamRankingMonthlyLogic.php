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


use app\common\model\exam\TenantExamRankingMonthly;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * tenantRankingMonthly逻辑
 * Class TenantExamRankingMonthlyLogic
 * @package app\tenantapi\logic\exam
 */
class TenantExamRankingMonthlyLogic extends BaseLogic
{


    /**
     * @notes 添加tenantRankingMonthly
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            TenantExamRankingMonthly::create([

            ]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑tenantRankingMonthly
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            // 仅更新实际提交的指标，避免未传字段被置空
            $data = [];
            foreach (['correct_count', 'total_count', 'accuracy', 'integral', 'ranking'] as $field) {
                if (array_key_exists($field, $params)) {
                    $data[$field] = $params[$field];
                }
            }
            if (empty($data)) {
                self::setError('没有可更新的字段');
                return false;
            }

            TenantExamRankingMonthly::where('id', $params['id'])->update($data);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除tenantRankingMonthly
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public static function delete(array $params): bool
    {
        return TenantExamRankingMonthly::destroy($params['id']);
    }


    /**
     * @notes 获取tenantRankingMonthly详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/08/24 10:49
     */
    public static function detail($params): array
    {
        return TenantExamRankingMonthly::findOrEmpty($params['id'])->toArray();
    }
}