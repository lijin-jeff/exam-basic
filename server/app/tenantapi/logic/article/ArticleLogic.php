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

namespace app\tenantapi\logic\article;

use app\common\logic\BaseLogic;
use app\common\model\article\Article;
use app\common\model\article\ArticleCate;
use app\common\service\FileService;
use app\common\service\ContentSecurityService;
use Exception;
use think\facade\Db;

/**
 * 资讯管理逻辑
 * Class ArticleLogic
 * @package app\tenantapi\logic\article
 */
class ArticleLogic extends BaseLogic
{

    /**
     * @notes  添加资讯
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 9:57
     */
    public static function add(array $params)
    {
        // 正文/摘要为富文本，外链会被当 href 渲染，统一净化后再入库
        ContentSecurityService::sanitizeParams($params, ['title', 'desc', 'abstract', 'content', 'external_link']);
        Article::create([
            'exam_category_uid' => $params['exam_category_uid'],
            'title'         => $params['title'],
            'desc'          => $params['desc'] ?? '',
            'author'        => $params['author'] ?? '', //作者
            'sort'          => $params['sort'] ?? 0, // 排序
            'abstract'      => $params['abstract'], // 文章摘要
            'click_virtual' => $params['click_virtual'] ?? 0,
            'image'         => $params['image'] ? FileService::setFileUrl($params['image']) : '',
            'cid'           => $params['cid'],
            'is_show'       => $params['is_show'], // 是否显示
            'is_external_link' => $params['is_external_link'] ?? 0, // 是否外部链接
            'external_link' => $params['external_link'] ?? '', // 外部链接
            'content'       => $params['content'] ?? '',
        ]);
    }


    /**
     * @notes  编辑资讯
     * @param array $params
     * @return bool
     * @author heshihu
     * @date 2022/2/22 10:12
     */
    public static function edit(array $params): bool
    {
        ContentSecurityService::sanitizeParams($params, ['title', 'desc', 'abstract', 'content', 'external_link']);
        try {
            Article::update([
                'exam_category_uid' => $params['exam_category_uid'],
                'title'         => $params['title'],
                'desc'          => $params['desc'] ?? '', // 简介
                'author'        => $params['author'] ?? '', //作者
                'sort'          => $params['sort'] ?? 0, // 排序
                'abstract'      => $params['abstract'], // 文章摘要
                'click_virtual' => $params['click_virtual'] ?? 0,
                'image'         => $params['image'] ? FileService::setFileUrl($params['image']) : '',
                'cid'           => $params['cid'],
                'is_show'       => $params['is_show'], // 是否显示
                'is_external_link' => $params['is_external_link'] ?? 0, // 是否外部链接
                'external_link' => $params['external_link'] ?? '', // 外部链接
                'content'       => $params['content'] ?? '',
            ], ['id' => $params['id']]);
            return true;
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes  删除资讯
     * @param array $params
     * @author heshihu
     * @date 2022/2/22 10:17
     */
    public static function delete(array $params)
    {
        Article::destroy($params['id']);
    }

    /**
     * @notes  查看资讯详情
     * @param $params
     * @return array
     * @author heshihu
     * @date 2022/2/22 10:15
     */
    public static function detail($params): array
    {
        return Article::findOrEmpty($params['id'])->toArray();
    }

    /**
     * @notes  更改资讯状态
     * @param array $params
     * @return false|void
     * @author heshihu
     * @date 2022/2/22 10:18
     */
    public static function updateStatus(array $params)
    {
        try {
            Article::update([
                'is_show' => $params['is_show']
            ], ['id' => $params['id']]);
        } catch (Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }

    /**
     * @notes 初始化租户文章列表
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
            $articleField = 'tenant_id,cid,title,desc,abstract,image,author,content,click_virtual,click_actual,is_show,sort';
            $articleCateField = 'id,tenant_id,name,sort,is_show';

            $templateArticle = Article::where('tenant_id', 0)->field($articleField)->select()->toArray();
            $templateArticleCate = ArticleCate::where('tenant_id', 0)->field($articleCateField)->select()->toArray();

            foreach ($templateArticle as $item) {
                $item['tenant_id'] = $tenant_id;
                foreach ($templateArticleCate as $citem) {
                    if ($item['cid'] === $citem['id']) {
                        $citem['tenant_id'] = $tenant_id;
                        unset($citem['id']);
                        $cate = ArticleCate::create($citem);
                        $item['cid'] = $cate->id;
                    }
                }
                Article::create($item);
            }
            Db::commit();
        } catch (Exception) {
            Db::rollback();
            throw new Exception('文章初始化失败');
        }
    }
}