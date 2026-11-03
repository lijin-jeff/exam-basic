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
use app\common\model\exam\Help;
use app\common\service\FileService;
use app\common\service\ContentSecurityService;
use Exception;
use think\facade\Db;

/**
 * 帮助管理逻辑
 * Class HelpLogic
 * @package app\tenantapi\logic\exam
 */
class HelpLogic extends BaseLogic
{

    /**
     * @notes  添加帮助
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 9:57
     */
    public static function add(array $params)
    {
        // 正文由富文本编辑器写入，回填编辑器时未净化的脚本会直接在后台会话执行
        ContentSecurityService::sanitizeParams($params, ['title', 'content']);
        try {
            Help::create([
                'title'         => $params['title'],
                'tenant_id'     => $params['tenant_id'],
                'author'        => $params['author'] ?? '', //作者
                'sort'          => $params['sort'] ?? 0, // 排序
                'click_virtual' => $params['click_virtual'] ?? 0,
                'image'         => $params['image'] ? FileService::setFileUrl($params['image']) : '',
                'is_show'       => $params['is_show'],
                'content'       => $params['content'] ?? '',
            ]);
            return true;
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes  编辑帮助
     * @param array $params
     * @return bool
     * @author heshihu
     * @date 2022/2/22 10:12
     */
    public static function edit(array $params): bool
    {
        ContentSecurityService::sanitizeParams($params, ['title', 'content']);
        try {
            Help::update([
                'title'         => $params['title'],
                'author'        => $params['author'] ?? '', //作者
                'sort'          => $params['sort'] ?? 0, // 排序
                'click_virtual' => $params['click_virtual'] ?? 0,
                'image'         => $params['image'] ? FileService::setFileUrl($params['image']) : '',
                'is_show'       => $params['is_show'],
                'content'       => $params['content'] ?? '',
            ], ['id' => $params['id']]);
            return true;
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes  删除帮助
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 10:17
     */
    public static function delete(array $params)
    {
        Help::destroy($params['id']);
    }

    /**
     * @notes  查看帮助详情
     * @param $params
     * @return array
     * @author heshihu
     * @date 2022/2/22 10:15
     */
    public static function detail($params): array
    {
        return Help::findOrEmpty($params['id'])->toArray();
    }

    /**
     * @notes  更改帮助状态
     * @param array $params
     * @return false|void
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public static function updateStatus(array $params)
    {
        try {
            Help::update([
                'is_show' => $params['is_show']
            ], ['id' => $params['id']]);
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }

    /**
     * @notes 初始化租户帮助列表
     * @param mixed $tenant_id
     * @return void
     * @throws Exception
     * @author yfdong
     * @date 2024/09/10 20:59
     */
    public static function initialization(mixed $tenant_id): void
    {
        Db::startTrans();
        try {
            $helpField = 'tenant_id,title,image,author,content,click_virtual,click_actual,is_show,sort';

            $templateHelp = Help::where('tenant_id', 0)->field($helpField)->select()->toArray();

            foreach ($templateHelp as $item) {  
                $item['tenant_id'] = $tenant_id;
                Help::create($item);
            }
            Db::commit();
        } catch (Exception) {
            Db::rollback();
            throw new Exception('帮助初始化失败');
        }
    }
}