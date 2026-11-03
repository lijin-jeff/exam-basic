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

namespace app\tenantapi\logic\exam\countdown;

use app\common\logic\BaseLogic;
use app\common\model\exam\TenantExamCategory;
use app\common\model\exam\countdown\TenantExamCountdown;
use app\common\model\user\UserSubscribe;
use app\common\logic\user\MessageService;
use think\Exception;

/**
 * 倒计时管理逻辑
 * Class CountdownLogic
 * @package app\tenantapi\logic\exam\countdown
 */
class CountdownLogic extends BaseLogic
{
    
    /**
     * 获取倒计时详情
     * @param int $id
     * @return array
     */
    public static function detail(int $id): array
    {
        $detail = TenantExamCountdown::findOrEmpty($id)->toArray();
        if (empty($detail)) {
            throw new Exception('倒计时不存在');
        }
        
        // 计算剩余天数
        $detail['days'] = TenantExamCountdown::calculateDays($detail['target_date']);
        
        // 获取订阅数量
        $detail['follow_count'] = UserSubscribe::where(
            ['related_id' => $id, 'type' => 'countdown']
            )->count();
        
        return $detail;
    }
    
    /**
     * 添加倒计时
     * @param array $params
     * @return bool
     */
    public static function add(array $params): bool
    {
        $countdown = new TenantExamCountdown();
        $countdown->title = $params['title'];
        $countdown->target_date = $params['target_date'];
        $countdown->description = $params['description'] ?? '';
        $countdown->sort = (int)($params['sort'] ?? 0);
        $countdown->status = (int)($params['status'] ?? 1);
        $countdown->tenant_id = $params['tenant_id'] ?? '';
        
        return $countdown->save();
    }
    
    /**
     * 编辑倒计时
     * @param array $params
     * @return bool
     */
    public static function edit(array $params): bool
    {
        $id = (int)$params['id'];
        $countdown = TenantExamCountdown::findOrEmpty($id);
        
        if ($countdown->isEmpty()) {
            throw new Exception('倒计时不存在');
        }
        
        $oldTargetDate = $countdown->target_date;
        
        $countdown->title = $params['title'];
        $countdown->target_date = $params['target_date'];
        $countdown->description = $params['description'] ?? '';
        $countdown->sort = (int)($params['sort'] ?? 0);
        $countdown->status = (int)($params['status'] ?? 1);
        $countdown->tenant_id = $params['tenant_id'] ?? $countdown->tenant_id;
        
        $result = $countdown->save();
        
        // 同步更新关联分类的考试时间
        if ($result && !empty($countdown->category_uid) && $oldTargetDate !== $params['target_date']) {
            $examTime = strtotime($params['target_date']);
            if ($examTime) {
                TenantExamCategory::where('uid', $countdown->category_uid)->update([
                    'exam_time' => $examTime,
                ]);
            }
        }
        
        return $result;
    }
    
    /**
     * 删除倒计时
     * @param int $id
     * @return bool
     */
    public static function delete(int $id): bool
    {
        $countdown = TenantExamCountdown::findOrEmpty($id);
        
        if ($countdown->isEmpty()) {
            throw new Exception('倒计时不存在');
        }
        
        // 开启事务
        TenantExamCountdown::startTrans();
        
        try {
            // 删除倒计时
            $countdown->delete();
            
            // 删除订阅记录
            UserSubscribe::where(
                ['related_id' => $id, 'type' => 'countdown']
                )->delete();
            
            // 提交事务
            TenantExamCountdown::commit();
            return true;
        } catch (\Exception $e) {
            // 回滚事务
            TenantExamCountdown::rollback();
            throw $e;
        }
    }
    
    
    /**
     * 更新倒计时状态
     * @param array $params
     * @return bool
     */
    public static function updateStatus(array $params): bool
    {
        $id = (int)$params['id'];
        $status = (int)$params['status'];
        
        $countdown = TenantExamCountdown::findOrEmpty($id);
        
        if ($countdown->isEmpty()) {
            throw new Exception('倒计时不存在');
        }

        $oldStatus = (int)$countdown->status;
        $countdown->status = $status;
        $result = $countdown->save();

        // 下架倒计时 → 通知关注了该倒计时的用户
        if ($oldStatus != 1 && $status == 0) {
            try {
                $userIds = UserSubscribe::where('type', 'countdown')
                    ->where('related_id', $id)
                    ->where('subscribe_status', 1)
                    ->column('user_id');
                foreach ($userIds as $uid) {
                    MessageService::createMessage(
                        (int)$uid,
                        \app\common\model\user\UserMessage::TYPE_SYSTEM,
                        '倒计时已下架',
                        '您关注的倒计时「' . mb_substr($countdown->title, 0, 30) . '」已下架',
                        [
                            'countdown_id' => $id,
                            'title'        => $countdown->title,
                        ],
                        'countdown_offline'
                    );
                }
            } catch (\Throwable $e) {
                \think\facade\Log::warning('倒计时下架通知写入失败: ' . $e->getMessage());
            }
        }

        return $result;
    }
}