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

use app\common\service\ConfigService;
use think\facade\Cache;

class FileService
{

    /**
     * @notes 存储配置缓存键（租户终端按租户隔离，平台终端保持原键）
     * @param string $key
     * @return string
     */
    public static function storageCacheKey(string $key): string
    {
        if (!\app\common\enum\AdminTerminalEnum::isPlatform()) {
            $tenantId = request()->tenantId ?? 0;
            if (!empty($tenantId)) {
                return $key . '_' . $tenantId;
            }
        }
        return $key;
    }

    /**
     * @notes 清理当前终端上下文的存储配置缓存
     * @return void
     */
    public static function clearStorageCache(): void
    {
        Cache::delete(self::storageCacheKey('STORAGE_DEFAULT'));
        Cache::delete(self::storageCacheKey('STORAGE_ENGINE'));
    }

    /**
     * @notes 清理全部租户上下文的存储配置缓存（平台预设变更后调用，
     *        否则停留在系统预设模式的租户仍会命中旧缓存）
     * @return void
     */
    public static function clearAllTenantStorageCache(): void
    {
        $baseKeys = ['STORAGE_DEFAULT', 'STORAGE_ENGINE'];
        foreach (\app\common\model\tenant\Tenant::column('id') as $tenantId) {
            foreach ($baseKeys as $key) {
                Cache::delete($key . '_' . $tenantId);
            }
        }
    }

    /**
     * @notes 补全路径
     * @param string $uri
     * @param string $type
     * @return string
     * @author 段誉
     * @date 2021/12/28 15:19
     * @remark
     * 场景一:补全域名路径,仅传参$uri;
     *      例: FileService::getFileUrl('uploads/img.png');
     *      返回 http://www.likeadmin.localhost/uploads/img.png
     *
     * 场景二:补全获取web根目录路径, 传参$uri 和 $type = public_path;
     *      例: FileService::getFileUrl('uploads/img.png', 'public_path');
     *      返回 /project-services/likeadmin/server/public/uploads/img.png
     *
     * 场景三:获取当前储存方式的域名
     *      例: FileService::getFileUrl();
     *      返回 http://www.likeadmin.localhost/
     */
    public static function getFileUrl(string $uri = '', string $type = '') : string
    {
        if (strstr($uri, 'http://'))  return $uri;
        if (strstr($uri, 'https://')) return $uri;

        $default = Cache::get(self::storageCacheKey('STORAGE_DEFAULT'));
        if (!$default) {
            $default = ConfigService::get('storage', 'default', 'local');
            Cache::set(self::storageCacheKey('STORAGE_DEFAULT'), $default);
        }

        if ($default === 'local') {
            if($type == 'public_path') {
                return public_path(). $uri;
            }
            $domain = request()->domain();
            $imageStyle = '';
        } else {
            $storage = Cache::get(self::storageCacheKey('STORAGE_ENGINE'));
            if (!$storage) {
                $storage = ConfigService::get('storage', $default);
                Cache::set(self::storageCacheKey('STORAGE_ENGINE'), $storage);
            }
            $domain = $storage ?  $storage['domain'] : '';
            $imageStyle = $storage ? trim((string)($storage['image_style'] ?? '')) : '';
        }

        return self::appendImageStyle(self::format($domain, $uri), $uri, $imageStyle);
    }

    /**
     * @notes 按云存储图片样式接口追加处理参数（如七牛 imageView2/2/w/800）
     * @param string $url
     * @param string $uri
     * @param string $style
     * @return string
     */
    private static function appendImageStyle(string $url, string $uri, string $style): string
    {
        if ('' === $style) {
            return $url;
        }
        // 仅对可被云存储处理的静态图片生效，避免动图/图标被处理坏
        $path = (string)(parse_url($uri, PHP_URL_PATH) ?: '');
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return $url;
        }
        // 去掉地址中残留的旧样式，保证修改样式后立即生效且不叠加
        $url = preg_replace('/\?.*$/', '', $url);
        return $url . '?' . ltrim($style, '?&');
    }

    /**
     * @notes 转相对路径
     * @param $uri
     * @return mixed
     * @author 张无忌
     * @date 2021/7/28 15:09
     */
    public static function setFileUrl($uri)
    {
        $default = ConfigService::get('storage', 'default', 'local');
        if ($default === 'local') {
            $domain = request()->domain();
        } else {
            $storage = ConfigService::get('storage', $default);
            $domain = $storage['domain'] ?? '';
        }
        $uri = $domain ? str_replace($domain.'/', '', $uri) : $uri;
        // 去掉展示图片时追加的样式参数，避免样式被写回素材/配置地址
        if (!preg_match('#^https?://#i', $uri)) {
            $uri = preg_replace('/\?.*$/', '', $uri);
        }
        return $uri;
    }


    /**
     * @notes 格式化url
     * @param $domain
     * @param $uri
     * @return string
     * @author 段誉
     * @date 2022/7/11 10:36
     */
    public static function format($domain, $uri)
    {
        // 处理域名
        $domainLen = strlen($domain);
        $domainRight = substr($domain, $domainLen -1, 1);
        if ('/' == $domainRight) {
            $domain = substr_replace($domain,'',$domainLen -1, 1);
        }

        // 处理uri
        $uriLeft = substr($uri, 0, 1);
        if('/' == $uriLeft) {
            $uri = substr_replace($uri,'',0, 1);
        }

        return trim($domain) . '/' . trim($uri);
    }

}