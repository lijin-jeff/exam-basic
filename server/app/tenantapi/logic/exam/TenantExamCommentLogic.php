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


use app\common\model\exam\TenantExamComment;
use app\common\logic\BaseLogic;
use app\common\logic\user\MessageService;
use think\facade\Db;


/**
 * comment逻辑
 * Class TenantExamCommentLogic
 * @package app\tenantapi\logic\exam
 */
class TenantExamCommentLogic extends BaseLogic
{


    /**
     * @notes 添加comment
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            TenantExamComment::create([
                'user_id' => $params['user_id'],
                'qid' => $params['qid'],
                'pid' => $params['pid'],
                'content' => $params['content'],
                'ip' => $params['ip'],
                'subscribe' => $params['subscribe'],
                'status' => $params['status'],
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
     * @notes 编辑comment
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            $old = TenantExamComment::findOrEmpty($params['id']);
            if ($old->isEmpty()) {
                Db::rollback();
                self::setError('评论不存在');
                return false;
            }

            TenantExamComment::where('id', $params['id'])->update([
                'user_id' => $params['user_id'] ?? $old->user_id,
                'qid' => $params['qid'] ?? $old->qid,
                'pid' => $params['pid'] ?? $old->pid,
                'content' => $params['content'] ?? $old->content,
                'comments' => $params['comments'] ?? $old->comments,
                'likes' => $params['likes'] ?? $old->likes,
                'ip' => $params['ip'] ?? $old->ip,
                'subscribe' => $params['subscribe'] ?? $old->subscribe,
                'create_time' => $params['create_time'] ?? $old->create_time,
                'update_time' => $params['update_time'] ?? $old->update_time,
                'delete_time' => $params['delete_time'] ?? $old->delete_time,
                'status' => $params['status'] ?? $old->status,
            ]);

            // 管理员审核评论 → 通知评论作者
            try {
                $newStatus = (int)($params['status'] ?? 0);
                $oldStatus = (int)($old->status ?? 0);
                if ($newStatus !== $oldStatus) {
                    $userId = (int)$old->user_id;
                    if ($userId > 0) {
                        $statusMap = [0 => '待审核', 1 => '审核通过', 2 => '已拒绝'];
                        $statusText = $statusMap[$newStatus] ?? '状态已更新';
                        MessageService::createMessage(
                            $userId,
                            \app\common\model\user\UserMessage::TYPE_SYSTEM,
                            '评论审核结果',
                            '您发布的评论已' . $statusText,
                            [
                                'comment_id' => $old->id,
                                'qid'        => $old->qid,
                                'new_status' => $newStatus,
                            ],
                            'comment_audit_result'
                        );
                    }
                }
            } catch (\Throwable $e) {
                \think\facade\Log::warning('评论审核通知写入失败: ' . $e->getMessage());
            }

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 变更评论显示状态（列表行内直接切换，仅更新 status）
     * @param array $params
     * @return bool
     */
    public static function changeStatus(array $params): bool
    {
        Db::startTrans();
        try {
            $old = TenantExamComment::findOrEmpty($params['id']);
            if ($old->isEmpty()) {
                Db::rollback();
                self::setError('评论不存在');
                return false;
            }

            $newStatus = (int)$params['status'];
            $oldStatus = (int)$old->status;
            if ($newStatus === $oldStatus) {
                Db::commit();
                return true;
            }

            TenantExamComment::where('id', $params['id'])->update([
                'status'      => $newStatus,
                'update_time' => time(),
            ]);

            // 管理员审核评论 → 通知评论作者
            try {
                $userId = (int)$old->user_id;
                if ($userId > 0) {
                    $statusMap = [0 => '待审核', 1 => '审核通过', 2 => '已拒绝'];
                    $statusText = $statusMap[$newStatus] ?? '状态已更新';
                    MessageService::createMessage(
                        $userId,
                        \app\common\model\user\UserMessage::TYPE_SYSTEM,
                        '评论审核结果',
                        '您发布的评论已' . $statusText,
                        [
                            'comment_id' => $old->id,
                            'qid'        => $old->qid,
                            'new_status' => $newStatus,
                        ],
                        'comment_audit_result'
                    );
                }
            } catch (\Throwable $e) {
                \think\facade\Log::warning('评论审核通知写入失败: ' . $e->getMessage());
            }

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除comment
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2025-07-19 23:21
     */
    public static function delete(array $params): bool
    {
        return TenantExamComment::destroy($params['id']);
    }


    /**
     * @notes 获取comment详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2025/07/19 23:21
     */
    public static function detail(array $params): array
    {
        $data = TenantExamComment::with(['user', 'question', 'article', 'resource'])
            ->findOrEmpty($params['id'])
            ->toArray();

        if (!empty($data['content'])) {
            $data['content'] = strip_tags($data['content']);
        }
        $data['user_nickname'] = $data['user']['nickname'] ?? '未知用户';
        switch ($data['type'] ?? 1) {
            case 1:
                $data['qid_title'] = $data['question']['title'] ?? '试题不存在';
                break;
            case 2:
                $data['qid_title'] = $data['article']['title'] ?? '文章不存在';
                break;
            case 3:
                $data['qid_title'] = $data['resource']['title'] ?? '资源不存在';
                break;
            default:
                $data['qid_title'] = '';
        }
        // 关联标题去除 HTML 标记，避免编辑回显时展示富文本标签
        if (!empty($data['qid_title'])) {
            $data['qid_title'] = trim(strip_tags(html_entity_decode($data['qid_title'], ENT_QUOTES, 'UTF-8')));
        }
        unset($data['user'], $data['question'], $data['article'], $data['resource']);

        return $data;
    }
}