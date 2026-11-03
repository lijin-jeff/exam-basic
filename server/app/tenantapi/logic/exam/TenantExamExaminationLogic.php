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
use app\common\model\exam\TenantExamExamination;
use app\common\model\exam\TenantExamPaper;
use app\common\service\ContentSecurityService;
use think\facade\Db;


/**
 * 考试管理逻辑
 * Class TenantExamExaminationLogic
 * @package app\platform\logic\exam
 */
class TenantExamExaminationLogic extends BaseLogic
{


    /**
     * @notes 添加考试管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public static function add(array $params): bool
    {
        // 考试说明由富文本编辑器写入，未净化的脚本会在编辑器回显时执行
        ContentSecurityService::sanitizeParams($params, ['content']);
        try {
            $model = TenantExamExamination::create([
                'uid'                => uid(),
                'title'              => $params['title'],
                'library_uid'        => $params['library_uid'],
                'library_category_uid' => $params['library_category_uid'],
                'score'              => $params['score'],
                'content'            => $params['content'],
                'sort'               => $params['sort'],
                'is_show'            => $params['is_show'],
                'admin_id'           => $params['admin_id'],
                'tenant_id'          => $params['tenant_id'],
                'start_time'         => $params['start_time'],
                'end_time'           => $params['end_time'],
                'privilege'          => $params['privilege'],
                'exam_time'          => $params['exam_time'],
                'image'              => $params['image'],
                'exam_submit_type'   => $params['exam_submit_type'],
                'submit_count_value' => $params['submit_count_value'],
                'login_style'        => $params['login_style']
            ]);
            if (!empty($model->getKey())) {
                return true;
            }
            return false;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑考试管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public static function edit(array $params): bool
    {
        ContentSecurityService::sanitizeParams($params, ['content']);
        try {
            $result = TenantExamExamination::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']],
            ])->update([
                'title'              => $params['title'],
                'library_uid'        => $params['library_uid'],
                'library_category_uid' => $params['library_category_uid'],
                'score'              => $params['score'],
                'content'            => $params['content'],
                'sort'               => $params['sort'],
                'is_show'            => $params['is_show'],
                'start_time'         => $params['start_time'],
                'end_time'           => $params['end_time'],
                'image'              => $params['image'],
                'privilege'          => $params['privilege'],
                'exam_time'          => $params['exam_time'],
                'exam_submit_type'   => $params['exam_submit_type'],
                'submit_count_value' => $params['submit_count_value'],
                'login_style'        => $params['login_style']
            ]);
            // 编辑内容与库中一致时 update() 返回影响行数 0，但仍算成功；
            // 用「执行成功」而非「行数>0」判定，否则只点保存不改字段会误报「系统错误」
            return false !== $result;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除考试管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public static function delete(array $params): bool
    {
        if (is_array($params["id"])) {
            return TenantExamExamination::whereIn("id", $params["id"])->where([
                    ['tenant_id', '=', $params['tenant_id']]
                ])->update(['delete_time' => time()]) > 0;
        }
        return TenantExamExamination::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update(['delete_time' => time()]) > 0;
    }


    /**
     * @notes 获取考试管理详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/04/13 21:43
     */
    public static function detail($params): array
    {
        return TenantExamExamination::where([
            ['id', '=', $params['id']],
            ['tenant_id', '=', $params['tenant_id']]
        ])->with(['paper' => function ($query) {
            // 编辑弹窗用 detail 回显时也要能读到试卷名称与类型，否则只读类型行会显示“未绑定”
            $query->field(['uid', 'title', 'paper_type']);
        }])->find()->toArray();
    }

    /**
     * 绑定试卷
     * @param array $params
     * @return bool
     */
    public static function savePaper(array $params): bool
    {
        try {
            $examId = (int)($params['id'] ?? 0);
            $paperId = (int)($params['paper_id'] ?? 0);
            $tenantId = (int)($params['tenant_id'] ?? 0);
            if ($examId <= 0) {
                self::setError('考试参数错误');
                return false;
            }
            if ($paperId <= 0) {
                self::setError('请选择试卷');
                return false;
            }

            $exam = TenantExamExamination::query()->where([
                ['id', '=', $examId],
                ['tenant_id', '=', $tenantId]
            ])->findOrEmpty();
            if ($exam->isEmpty()) {
                self::setError('考试不存在');
                return false;
            }

            $paper = TenantExamPaper::query()->where([
                ['id', '=', $paperId],
                ['tenant_id', '=', $tenantId]
            ])->findOrEmpty();
            if ($paper->isEmpty()) {
                self::setError('试卷不存在或已删除');
                return false;
            }

            // 重复绑定同一份试卷直接视为成功：update 影响行数为 0 不应被判为失败
            if ((string)$exam['paper_uid'] === (string)$paper['uid']) {
                return true;
            }

            TenantExamExamination::query()->where([
                ['id', '=', $examId],
                ['tenant_id', '=', $tenantId]
            ])->update(['paper_uid' => $paper['uid']]);

            return true;
        } catch (\Exception $exception) {
            self::setError($exception->getMessage());
            return false;
        }
    }
}