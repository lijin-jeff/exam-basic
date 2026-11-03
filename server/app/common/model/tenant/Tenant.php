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


namespace app\common\model\tenant;


use app\common\enum\YesNoEnum;
use app\common\model\BaseModel;
use app\common\model\user\User;
use app\common\service\FileService;
use think\model\concern\SoftDelete;
use think\facade\Request;

/**
 * 用户模型
 * Class User
 * @package app\common\model\user
 */
class Tenant extends BaseModel
{
    use SoftDelete;

    protected $deleteTime = 'delete_time';

    /**
     * @notes 关联用户模型
     * @author 段誉
     * @date 2022/9/22 16:03
     */
    public function users()
    {
        // 限定字段：整行关联会把学员的 mobile/password 一起带出（B7 同类）
        return $this->hasMany(User::class, 'tenant_id', 'id')
            ->field('id,tenant_id,sn,nickname,avatar');
    }

    /**
     * @notes 搜索器-用户信息
     * @param $query
     * @param $value
     * @param $data
     * @author 段誉
     * @date 2022/9/22 16:12
     */
    public function searchKeywordAttr($query, $value, $data)
    {
        if ($value) {
            $query->where('sn|name|tel|domain_alias', 'like', '%' . $value . '%');
        }
    }

    /**
     * @notes 搜索器-注册时间
     * @param $query
     * @param $value
     * @param $data
     * @author 段誉
     * @date 2022/9/22 16:13
     */
    public function searchCreateTimeStartAttr($query, $value, $data)
    {
        if ($value) {
            $query->where('create_time', '>=', strtotime($value));
        }
    }


    /**
     * @notes 搜索器-注册时间
     * @param $query
     * @param $value
     * @param $data
     * @author 段誉
     * @date 2022/9/22 16:13
     */
    public function searchCreateTimeEndAttr($query, $value, $data)
    {
        if ($value) {
            $query->where('create_time', '<=', strtotime($value));
        }
    }

    /**
     * @notes 头像获取器 - 用于头像地址拼接域名
     * @param $value
     * @return string
     * @author Tab
     * @date 2021/7/17 14:28
     */
    public function getAvatarAttr($value)
    {
        return empty($value) ? FileService::getFileUrl(config('project.tenant.admin_avatar')) : FileService::getFileUrl(trim($value, '/'));
    }

    /**
     * @notes 生成用户编码
     * @param $prefix
     * @param $length
     * @return string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author JXDN
     * @date 2024/09/03 14:32
     */
    public static function createUserSn($prefix = '', $length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz0123456789'; // 字母和数字的字符集
        $rand_str = '';
        for ($i = 0; $i < $length; $i++) {
            $rand_str .= $characters[mt_rand(0, strlen($characters) - 1)];
        }
        $sn = $prefix . $rand_str;

        // 检查是否存在相同的sn
        if (Tenant::where(['sn' => $sn])->find()) {
            return self::createUserSn($prefix, $length); // 递归重新生成
        }

        return $sn;
    }

    /**
     * @notes 租户编号是否可安全用于拼接表名
     *        sn 会进入 <table>_<sn> 分表名与建表脚本的表名位置，那里不能参数化，
     *        所以写入前校验一次、读取拼接前再校验一次。
     * @param string $sn
     * @return bool
     */
    public static function isSafeSn(string $sn): bool
    {
        return (bool)preg_match('/^[a-zA-Z0-9_]{2,32}$/', $sn);
    }

    /**
     * @notes 校验并返回租户编号，非法直接拒绝
     * @param string $sn
     * @return string
     * @throws \InvalidArgumentException
     */
    public static function checkSn(string $sn): string
    {
        if (!self::isSafeSn($sn)) {
            throw new \InvalidArgumentException('租户编号格式非法：只能使用字母、数字、下划线，长度 2-32');
        }
        return $sn;
    }

}