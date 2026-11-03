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

namespace app\common\service;

use app\common\cache\TenantAdminAuthCache;
use think\helper\Str;

class MobileMaskService
{
    /** 查看明文的权限节点，需与菜单表 perms 一致 */
    const PERM_VIEW = 'user.user/mobile';

    /** 列表/导出默认展示的打码字段 */
    const DEFAULT_FIELDS = ['mobile'];

    /** 日志正文参与正则打码的最大长度（operation_log 的 text 列上限） */
    const LOG_TEXT_LIMIT = 65535;


    /**
     * @notes 手机号打码：保留前3后4，中间用 * 填充
     * @param mixed $mobile
     * @return string
     */
    public static function mask($mobile): string
    {
        $mobile = trim((string)$mobile);
        if ($mobile === '') {
            return '';
        }
        $len = strlen($mobile);
        if ($len <= 7) {
            return str_repeat('*', $len);
        }
        return substr($mobile, 0, 3) . str_repeat('*', $len - 7) . substr($mobile, -4);
    }


    /**
     * @notes 批量打码列表行
     * @param array $rows
     * @param array $fields
     * @return array
     */
    public static function maskRows(array $rows, array $fields = self::DEFAULT_FIELDS): array
    {
        foreach ($rows as &$row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($fields as $field) {
                if (array_key_exists($field, $row)) {
                    $row[$field] = self::mask($row[$field] ?? '');
                }
            }
        }
        unset($row);
        return $rows;
    }


    /**
     * @notes 管理员是否有权查看手机号明文
     *        与 tenantapi AuthMiddleware 同口径：root 直通，其余按已授予的 perms 节点匹配。
     *        权限节点尚未入库时这里返回 false，即"默认拒绝"，避免未注册的敏感接口变成免鉴权接口。
     *        平台端（adminInfo 无 tenant_id）没有注册过明文权限节点，非 root 一律走默认拒绝，
     *        否则会拿租户端的权限缓存去判定平台管理员，跨域串权限。
     * @param array $adminInfo
     * @return bool
     */
    public static function canView(array $adminInfo): bool
    {
        if (1 === (int)($adminInfo['root'] ?? 0)) {
            return true;
        }
        if (!isset($adminInfo['tenant_id'])) {
            return false;
        }
        $adminId = (int)($adminInfo['admin_id'] ?? 0);
        if ($adminId <= 0) {
            return false;
        }
        $adminUris = (new TenantAdminAuthCache($adminId, (int)$adminInfo['tenant_id']))->getAdminUri() ?? [];
        $target = strtolower(Str::camel(self::PERM_VIEW));
        foreach ($adminUris as $uri) {
            if (strtolower(Str::camel((string)$uri)) === $target) {
                return true;
            }
        }
        return false;
    }


    /**
     * @notes 关键词在手机号维度允许的匹配方式
     *        打码列表 + 手机号模糊搜索 = 按位试探：管理员可以用 "%1"、"%13"… 十来个请求把
     *        一个号码逐位还原出来，脱敏形同失效。所以只放行两种不新增信息的匹配：
     *        完整号码等值（本来就得知道号码）、后 4 位后缀（掩码本身已露出后 4 位）。
     * @param string $keyword
     * @return array|null [操作符, 匹配值]，null 表示手机号维度不参与本次搜索
     */
    public static function mobileMatch(string $keyword): ?array
    {
        $keyword = trim($keyword);
        if (preg_match('/^1[3-9]\d{9}$/', $keyword)) {
            return ['=', $keyword];
        }
        if (preg_match('/^\d{4}$/', $keyword)) {
            return ['like', '%' . $keyword];
        }
        return null;
    }


    /**
     * @notes 拼出 (编号|昵称|账号 模糊) OR (手机号按 mobileMatch 规则) 的查询分组
     *        调用方把它作为 where 数组里的一个闭包元素使用，保证与其它条件之间仍是 AND。
     * @param \think\db\Query $query
     * @param string $keyword
     * @param array $fuzzyFields 可带表别名前缀，如 ['u.sn','u.nickname']
     * @param string $mobileField 手机号字段（可带别名）
     * @return void
     */
    public static function whereKeyword($query, string $keyword, array $fuzzyFields, string $mobileField): void
    {
        $keyword = trim($keyword);
        if ($keyword === '' || empty($fuzzyFields)) {
            return;
        }
        $match = self::mobileMatch($keyword);
        $fields = implode('|', $fuzzyFields);
        $query->where(function ($q) use ($keyword, $fields, $mobileField, $match) {
            $q->where($fields, 'like', '%' . $keyword . '%');
            if (null !== $match) {
                $q->whereOr($mobileField, $match[0], $match[1]);
            }
        });
    }


    /**
     * @notes 递归打码数组内的手机号（操作日志的 params 用）
     * @param mixed $data
     * @return mixed
     */
    public static function redactMixed($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::redactMixed($value);
            }
            return $data;
        }
        if (is_string($data)) {
            return self::redact($data);
        }
        return $data;
    }


    /**
     * @notes 文本内的大陆手机号打码，用于操作日志落库前脱敏
     *        日志里存明文等于给"有日志读取权限的人"开了批量导出学员手机号的口子。
     * @param mixed $text
     * @return string
     */
    public static function redact($text): string
    {
        $text = (string)$text;
        if ($text === '') {
            return '';
        }
        if (strlen($text) > self::LOG_TEXT_LIMIT) {
            $text = substr($text, 0, self::LOG_TEXT_LIMIT);
        }
        $masked = preg_replace_callback(
            '/(?<!\d)(1[3-9]\d)\d{4}(\d{4})(?!\d)/',
            function ($matches) {
                return $matches[1] . '****' . $matches[2];
            },
            $text
        );
        return $masked ?? $text;
    }
}
