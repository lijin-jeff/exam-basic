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

namespace app\common\model;

use app\common\cache\TenantAdminTokenCache;
use app\common\enum\AdminTerminalEnum;
use app\common\model\tenant\Tenant;
use app\common\service\FileService;
use think\facade\Request;
use think\Model;

/**
 * 基础模型
 * Class BaseModel
 * @package app\common\model
 */
class BaseModel extends Model
{
    // 定义全局的查询范围
    protected $globalScope = ['tenantId'];

    private static bool $hasTenantId = false;

    // 不需要检查分表的范围
    private static $notCheckTables = ['tenant', 'recharge_order', 'refund_record', 'official_account_reply', 'config', 'hot_search', 'operation_log'];

    /**
     * @notes 公共处理图片，补全路径
     * @param $value
     * @return string
     * @author 张无忌
     * @date 2021/9/10 11:02
     */
    public function getImageAttr($value): string
    {
        $value = $value ?? '';
        return trim($value) ? FileService::getFileUrl($value) : '';
    }

    /**
     * @notes 公共图片处理,去除图片域名
     * @param $value
     * @return mixed|string
     * @author 张无忌
     * @date 2021/9/10 11:04
     */
    public function setImageAttr($value): mixed
    {
        $value = $value ?? '';
        return trim($value) ? FileService::setFileUrl($value) : '';
    }

    /**
     * @notes 增加全局
     * @param $query
     * @return void
     * @author yfdong
     * @date 2024/09/03 22:45
     */
    public static function scopeTenantId($query): void
    {
        $tenantId = self::checkTenant() ?: self::checkUser();
        // 获取当前查询模型表名
        $table = $query->getTable();
        // 获取对应表字段
        $fields = $query->getConnection()->getTableInfo($table, 'fields');
        // 判断是否存在 tenant_id 字段
        $hasTenantId = in_array('tenant_id', $fields);
        //去除表前缀
        $tableNoPrefix = str_replace(env('database.prefix', 'la_'), '', $table);
        // 来自租户端或者用户端，平台端查询租户就需要进行全局租户信息替换
        if ($tenantId || ($hasTenantId && isset(\request()->tenantId))) {
            static $tenantCache = [];
            if(!$tenantId){
                $tenantId = \request()->tenantId;
            }
            // 分表全局控制
            if (!in_array($tableNoPrefix, self::$notCheckTables)) {
                // 根据租户唯一标识获取对应表是否存在，使用静态缓存避免重复查询
                if (!isset($tenantCache[$tenantId])) {
                    $tenant = Tenant::query()->where('id', $tenantId)->find();
                    $tenantCache[$tenantId] = $tenant ? $tenant->toArray() : [];
                }
                $tenantInfo = $tenantCache[$tenantId];
                // 租户分表策略
                if (!empty($tenantInfo) && $tenantInfo['tactics'] == 1) {
                    $sn = (string)$tenantInfo['sn'];
                    if (!Tenant::isSafeSn($sn)) {
                        // sn 处在 SQL 的表名位置，非法值一律不拼表名，回落主表（主表同样按 tenant_id 过滤）
                        static $badSnLogged = [];
                        if (!isset($badSnLogged[$tenantId])) {
                            $badSnLogged[$tenantId] = true;
                            \think\facade\Log::error('租户编号非法，已跳过分表并回落主表查询 (tenant_id=' . $tenantId . ')');
                        }
                    } else {
                        $shardTable = $table . '_' . $sn;
                        //判断对应表是否存在
                        $newQuery = $query->getConnection()->getTableInfo($shardTable);
                        if ($newQuery) {
                            // 分表存在
                            $query->table($shardTable);
                            $table = $shardTable;
                        } else {
                            // 分表缺失时回落主表：主表同样按 tenant_id 过滤，不会串租户；
                            // 抛异常会让该租户整条业务线 500（试题域本就未建分表），这里只告警。
                            static $missingShardLogged = [];
                            if (!isset($missingShardLogged[$shardTable])) {
                                $missingShardLogged[$shardTable] = true;
                                \think\facade\Log::warning('租户分表缺失，已回落主表查询: ' . $shardTable . ' (tenant_id=' . $tenantId . ')');
                            }
                        }
                    }
                }
            }
            // 判断是否存在 tenant_id 字段
            if ($hasTenantId) {
                self::$hasTenantId = true;
                $query->where($table . '.tenant_id', $tenantId);
            }
        }
    }

    /**
     * @notes 插入语句前置处理
     * @param $model
     * @return void
     * @author JXDN
     * @date 2024/09/04 15:48
     */
    public static function onBeforeInsert($model): void
    {
        $tenantId = self::checkTenant() ?: self::checkUser();
        if ($tenantId) {
            if (self::$hasTenantId) {
                $model->tenant_id = $tenantId;
            }
        }
    }

    /**
     * @notes 更新语句前置处理
     * @param $model
     * @return void
     * @author JXDN
     * @date 2024/09/04 15:48
     */
    public static function onBeforeUpdate($model): void
    {
        $tenantId = self::checkTenant() ?: self::checkUser();
        if ($tenantId) {
            if (self::$hasTenantId) {
                $model->tenant_id = $tenantId;
            }
        }
    }

    /**
     * @notes 判断是否为租户端
     * @return false|mixed|void
     * @author JXDN
     * @date 2024/09/04 16:01
     */
    private static function checkTenant()
    {
        $token = Request::header('token');
        if (AdminTerminalEnum::isTenant() && $token !== "null") {
            $tenant_id = \request()->tenantId;
            if ($tenant_id) {
                return $tenant_id;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    /**
     * @notes 判断是否为用户端
     * @return false|mixed|void
     * @author JXDN
     * @date 2024/09/04 16:01
     */
    private static function checkUser()
    {
        if (AdminTerminalEnum::isUser()) {
            $tenant_id = \request()->tenantId;
            if ($tenant_id) {
                return $tenant_id;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}