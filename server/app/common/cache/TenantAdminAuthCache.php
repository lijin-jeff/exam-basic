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

namespace app\common\cache;

use app\tenantapi\logic\auth\AuthLogic;


/**
 * 管理员权限缓存
 * Class AdminAuthCache
 * @package app\common\cache
 */
class TenantAdminAuthCache extends BaseCache
{

    private string $prefix         = 'tenant_auth_';
    private mixed  $authConfigList = [];
    private string $cacheMd5Key    = '';          //权限文件MD5的key
    private string $cacheAllKey    = '';          //全部权限的key
    private string $cacheUrlKey    = '';          //管理员的url缓存key
    private string $authMd5        = '';          //权限文件MD5的值
    private mixed $adminId         = '';
    private int $tenantId          = 0;           //权限缓存的租户维度


    public function __construct($adminId = '', int $tenantId = 0)
    {
        parent::__construct();

        $this->adminId = $adminId;
        // 菜单表按租户分表，权限集合是"每个租户一套"；键名不带租户维度时会跨租户串权限，
        // 且 A 租户写入的集合会让 B 租户每次都判 md5 不一致而反复清缓存。
        $this->tenantId = $tenantId > 0 ? $tenantId : (int)(request()->tenantId ?? 0);
        // 全部权限
        $this->authConfigList = AuthLogic::getAllAuth();
        // 当前权限配置文件的md5
        $this->authMd5 = md5(json_encode($this->authConfigList));

        $this->cacheMd5Key = $this->prefix . 'md5_t' . $this->tenantId;
        $this->cacheAllKey = $this->prefix . 'all_t' . $this->tenantId;
        $this->cacheUrlKey = $this->prefix . 'url_t' . $this->tenantId . '_' . $this->adminId;

        $cacheAuthMd5 = $this->get($this->cacheMd5Key);
        $cacheAuth = $this->get($this->cacheAllKey);
        //权限配置和缓存权限对比，不一样说明权限配置文件已修改，清理缓存
        if ($this->authMd5 !== $cacheAuthMd5 || empty($cacheAuth)) {
            $this->deleteTag();
        }
    }


    /**
     * @notes 获取管理权限uri
     * @param $adminId
     * @return array|mixed
     * @author 令狐冲
     * @date 2021/8/19 15:27
     */
    public function getAdminUri()
    {
        //从缓存获取，直接返回
        $urisAuth = $this->get($this->cacheUrlKey);
        if ($urisAuth) {
            return $urisAuth;
        }

        //获取角色关联的菜单id(菜单或权限)
        $urisAuth = AuthLogic::getAuthByAdminId($this->adminId);
        if (empty($urisAuth)) {
            return [];
        }

        $this->set($this->cacheUrlKey, $urisAuth, 3600);

        //保存到缓存并读取返回
        return $urisAuth;
    }


    /**
     * @notes 获取全部权限uri
     * @return array|mixed
     * @author cjhao
     * @date 2021/9/13 11:41
     */
    public function getAllUri()
    {
        $cacheAuth = $this->get($this->cacheAllKey);
        if ($cacheAuth) {
            return $cacheAuth;
        }
        // 获取全部权限
        $authList = AuthLogic::getAllAuth();
        //保存到缓存并读取返回
        $this->set($this->cacheMd5Key, $this->authMd5);
        $this->set($this->cacheAllKey, $authList);
        return $authList;
    }


    /**
     * @notes 清理管理员缓存
     * @return bool
     * @author cjhao
     * @date 2021/10/13 18:47
     */
    public function clearAuthCache()
    {
        if ($this->tenantId > 0) {
            $this->clear($this->cacheUrlKey);
            return true;
        }
        // 平台端代管租户账号时可能取不到租户维度，无法定位带租户的键名；
        // 这里整类清一次（与角色变更同口径），避免旧权限在缓存里残留一小时。
        return $this->deleteTag();
    }


}