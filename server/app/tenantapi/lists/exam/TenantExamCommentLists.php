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

namespace app\tenantapi\lists\exam;


use app\tenantapi\lists\BaseAdminDataLists;
use app\common\model\exam\TenantExamComment;
use app\common\lists\ListsSearchInterface;


/**
 * comment列表
 * Class TenantExamCommentLists
 * @package app\tenantapi\listsexam
 */
class TenantExamCommentLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function setSearch(): array
    {
        return [
            '=' => ['user_id', 'qid', 'pid', 'ip', 'status'],
            'like' => ['content'],
        ];
    }


    /**
     * @notes 获取comment列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function lists(): array
    {
        $params = $this->params;
        $params['type'] = $params['params']['type'] ?? 1;
        $lists = TenantExamComment::where($this->searchWhere)
            ->where('type', $params['type'])
            ->with(['user', 'question', 'article', 'resource'])
            ->field(['id', 'type', 'user_id', 'qid', 'pid', 'content', 'comments', 'likes', 'ip', 'create_time', 'status', 'library_uid'])
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();

        $tree = linear_to_tree($lists, 'children', 'id', 'pid');
        self::enrichList($tree);

        return $tree;
    }

    private static function enrichList(array &$list): void
    {
        foreach ($list as &$item) {
            if (!empty($item['content'])) {
                $item['content'] = strip_tags($item['content']);
            }
            $item['user_nickname'] = $item['user']['nickname'] ?? '未知用户';
            $item['qid_title'] = '';
            switch ($item['type']) {
                case 1:
                    $item['qid_title'] = $item['question']['title'] ?? '试题不存在';
                    break;
                case 2:
                    $item['qid_title'] = $item['article']['title'] ?? '文章不存在';
                    break;
                case 3:
                    $item['qid_title'] = $item['resource']['title'] ?? '资源不存在';
                    break;
            }
            // 标题去除 HTML 标签，避免列表中展示富文本标记
            if (!empty($item['qid_title'])) {
                $item['qid_title'] = trim(strip_tags(html_entity_decode($item['qid_title'], ENT_QUOTES, 'UTF-8')));
            }
            unset($item['user'], $item['question'], $item['article'], $item['resource']);
            if (!empty($item['children'])) {
                self::enrichList($item['children']);
            }
        }
        unset($item);
    }


    /**
     * @notes 获取comment数量
     * @return int
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public function count(): int
    {
        $type = $this->params['params']['type'] ?? 1;
        return TenantExamComment::where($this->searchWhere)
            ->where('type', $type)
            ->count();
    }

}