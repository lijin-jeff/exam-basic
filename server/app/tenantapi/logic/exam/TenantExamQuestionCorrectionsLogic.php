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


use app\common\model\exam\TenantExamQuestionCorrections;
use app\common\logic\BaseLogic;
use app\common\logic\user\MessageService;
use think\facade\Db;


/**
 * corrections逻辑
 * Class TenantExamQuestionCorrectionsLogic
 * @package app\tenantapi\logic\exam
 */
class TenantExamQuestionCorrectionsLogic extends BaseLogic
{


    /**
     * @notes 添加corrections
     * @param array $_params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public static function add(array $_params): bool
    {
        Db::startTrans();
        try {
            TenantExamQuestionCorrections::create([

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
     * @notes 编辑corrections
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            $record = TenantExamQuestionCorrections::findOrEmpty($params['id']);
            if ($record->isEmpty()) {
                Db::rollback();
                self::setError('纠错记录不存在');
                return false;
            }

            $feedback = trim((string)($params['platform_feedback'] ?? ''));

            TenantExamQuestionCorrections::where('id', $params['id'])->update([
                'platform_feedback' => $feedback,
                'feedback_time' => $feedback === '' ? null : date('Y-m-d H:i:s')
            ]);

            // 站内信：租户审核了用户的纠错提交
            try {
                $userId = (int)$record->user_id;
                if ($userId > 0 && $feedback !== '') {
                    MessageService::createMessage(
                        $userId,
                        \app\common\model\user\UserMessage::TYPE_SYSTEM,
                        '纠错审核结果',
                        '您提交的错题纠错已收到平台回复：' . mb_substr($feedback, 0, 100),
                        [
                            'correction_id' => $record->id,
                            'question_name' => $record->question_name,
                        ],
                        'question_correct_feedback'
                    );
                }
            } catch (\Throwable $e) {
                \think\facade\Log::warning('纠错审核站内信写入失败: ' . $e->getMessage());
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
     * @notes 删除corrections
     * @param array $params
     * @return bool
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public static function delete(array $params): bool
    {
        return TenantExamQuestionCorrections::destroy($params['id']);
    }


    /**
     * @notes 获取corrections详情
     * @param $params
     * @return array
     * @author 精解析题库
     * @date 2025/08/05 23:16
     */
    public static function detail(array $params): array
    {
        $data = TenantExamQuestionCorrections::findOrEmpty($params['id'])->toArray();
        if (!empty($data['question_name'])) {
            $data['question_name'] = html_entity_decode(strip_tags($data['question_name']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $data['question_name'] = trim((string)preg_replace('/\s+/u', ' ', $data['question_name']));
        }

        $types = $data['correction_type'] ?? [];
        if ($types instanceof \stdClass) {
            $types = get_object_vars($types);
        }
        if (is_string($types)) {
            $decoded = json_decode($types, true);
            $types = is_array($decoded) ? $decoded : ($types === '' ? [] : [$types]);
        }
        $data['correction_type'] = is_array($types) ? array_values(array_filter(array_map('strval', $types), function ($item) {
            return $item !== '';
        })) : [];

        $images = (string)($data['correction_image'] ?? '');
        $data['correction_images'] = $images === '' ? [] : array_values(array_filter(array_map('trim', preg_split('/[,|]/', $images) ?: []), function ($item) {
            return $item !== '';
        }));
        $data['is_replied'] = !empty($data['platform_feedback']);

        return $data;
    }
}