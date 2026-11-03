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

namespace app\tenantapi\logic;


use app\common\logic\BaseLogic;
use app\common\model\file\TenantFile;
use app\common\model\file\TenantFileCate;
use app\common\service\ConfigService;
use app\common\service\storage\Driver as StorageDriver;

/**
 * 文件逻辑层
 * Class FileLogic
 * @package app\tenantapi\logic
 */
class FileLogic extends BaseLogic
{
    /**
     * @notes 移动文件
     * @param $params
     * @author 张无忌
     * @date 2021/7/28 15:29
     */
    public static function move($params)
    {
        (new TenantFile())->whereIn('id', $params['ids'])
            ->update([
                'cid' => $params['cid'],
                'update_time' => time()
            ]);
    }

    /**
     * @notes 重命名文件
     * @param $params
     * @author 张无忌
     * @date 2021/7/29 17:16
     */
    public static function rename($params)
    {
        (new TenantFile())->where('id', $params['id'])
            ->update([
                'name' => $params['name'],
                'update_time' => time()
            ]);
    }

    /**
     * @notes 批量删除文件
     * @param $params
     * @author 张无忌
     * @date 2021/7/28 15:41
     */
    public static function delete($params)
    {
        $result = TenantFile::whereIn('id', $params['ids'])->select();
        // 按"默认引擎 + 该引擎配置"组合驱动：空 name 取整组配置恒为 null，
        // 会让云端文件永远落到本地驱动上删除，且本地删除对不存在的文件也返回 true
        $default = ConfigService::get('storage', 'default', 'local');
        $StorageDriver = new StorageDriver([
            'default' => $default,
            'engine'  => 'local' === $default ? ['local' => []] : [$default => ConfigService::get('storage', $default) ?: []],
        ]);
        $deleted = [];
        $failed = [];
        foreach ($result as $item) {
            // 云端删除失败时保留记录，否则对象失去可追溯入口，变成永久孤儿
            if ($StorageDriver->delete($item['uri'])) {
                $deleted[] = $item['id'];
                continue;
            }
            // 对象本就不存在时视为已删除，否则这类历史记录永远清不掉
            $error = strtolower((string)$StorageDriver->getError());
            if (str_contains($error, 'no such file') || str_contains($error, 'does not exist') || str_contains($error, 'nosuchkey')) {
                $deleted[] = $item['id'];
            } else {
                $failed[] = $item['name'] ?: $item['uri'];
            }
        }
        if (!empty($deleted)) {
            TenantFile::destroy($deleted);
        }
        if (!empty($failed)) {
            self::setError('以下文件删除失败：' . implode('、', $failed));
            return false;
        }
        return true;
    }

    /**
     * @notes 添加文件分类
     * @param $params
     * @author 张无忌
     * @date 2021/7/28 11:32
     */
    public static function addCate($params)
    {
        TenantFileCate::create([
            'type' => $params['type'],
            'pid' => $params['pid'],
            'name' => $params['name']
        ]);
    }

    /**
     * @notes 编辑文件分类
     * @param $params
     * @author 张无忌
     * @date 2021/7/28 14:03
     */
    public static function editCate($params)
    {
        TenantFileCate::update([
            'name' => $params['name'],
            'update_time' => time()
        ], ['id' => $params['id']]);
    }

    /**
     * @notes 删除文件分类
     * @param $params
     * @author 张无忌
     * @date 2021/7/28 14:21
     */
    public static function delCate($params)
    {
        $fileModel = new TenantFile();
        $cateModel = new TenantFileCate();

        $cateIds = self::getCateIds($params['id']);
        array_push($cateIds, $params['id']);

        // 删除分类及子分类
        $cateModel->whereIn('id', $cateIds)->update(['delete_time' => time()]);

        // 删除文件
        $fileIds = $fileModel->whereIn('cid', $cateIds)->column('id');

        if (!empty($fileIds)) {
            self::delete(['ids' => $fileIds]);
        }
    }


    /**
     * @notes 获取所有分类id
     * @param $parentId
     * @param array $cateArr
     * @return array
     * @author 段誉
     * @date 2024/2/7 15:03
     */
    public static function getCateIds($parentId, array $cateArr = []): array
    {
        $childIds = TenantFileCate::where(['pid' => $parentId])->column('id');

        if (empty($childIds)) {
            return $childIds;
        } else {
            $allChildIds = $childIds;
            foreach ($childIds as $childId) {
                $allChildIds = array_merge($allChildIds, static::getCateIds($childId, $cateArr));
            }
            return $allChildIds;
        }
    }

}