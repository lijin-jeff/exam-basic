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
declare (strict_types=1);

namespace app\tenantapi\logic\exam;


use app\common\model\exam\TenantExamExamination;
use app\common\model\exam\TenantExamPaper;
use app\common\logic\BaseLogic;
use app\common\service\ContentSecurityService;
use app\common\utils\ExamOptionCheckUtil;
use app\common\utils\ExamQuestionSortUtil;
use think\facade\Db;


/**
 * 试卷管理逻辑
 * Class TenantExamPaperLogic
 * @package app\platform\logic\exam
 */
class TenantExamPaperLogic extends BaseLogic
{


    /**
     * @notes 添加试卷管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public static function add(array $params): bool
    {
        // 试卷备注由富文本编辑器写入，未净化的脚本会在编辑器回显时执行
        ContentSecurityService::sanitizeParams($params, ['remark']);
        Db::startTrans();
        try {
            TenantExamPaper::create([
                'uid'       => uid(),
                'title'     => $params['title'],
                'is_show'   => $params['is_show'],
                'paper_type' => (int)($params['paper_type'] ?? 1),
                'sort'      => $params['sort'],
                'is_rand'   => $params['is_rand'],
                'image'     => $params['image'],
                'remark'    => $params['remark']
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
     * @notes 编辑试卷管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public static function edit(array $params): bool
    {
        ContentSecurityService::sanitizeParams($params, ['remark']);
        Db::startTrans();
        try {
            $paper = TenantExamPaper::query()->where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->findOrEmpty();
            if ($paper->isEmpty()) {
                self::setError('试卷不存在');
                Db::rollback();
                return false;
            }

            $paperType = (int)($params['paper_type'] ?? 1);
            TenantExamPaper::where('id', $params['id'])->update([
                'title'     => $params['title'],
                'is_show'   => $params['is_show'],
                'paper_type' => $paperType,
                'sort'      => $params['sort'],
                'is_rand'   => $params['is_rand'],
                'image'     => $params['image'],
                'remark'    => $params['remark']
            ]);

            // 由非历年真题改为历年真题时立即按题型与真题题号重排，避免要再进组卷页保存一次才生效
            if ($paperType === 2 && (int)$paper['paper_type'] !== 2) {
                $examList = json_decode($paper['option_content'] ?? '[]', true);
                if (!empty($examList) && is_array($examList)) {
                    TenantExamPaper::where('id', $params['id'])->update([
                        'option_content' => json_encode(ExamOptionCheckUtil::normalizeQuestions(ExamQuestionSortUtil::sortByTypeAndRealNo($examList)), JSON_UNESCAPED_UNICODE)
                    ]);
                }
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
     * @notes 删除试卷管理
     * @param array $params
     * @return bool
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public static function delete(array $params): bool
    {
        $ids = is_array($params['id']) ? $params['id'] : [$params['id']];
        $paperUids = TenantExamPaper::query()->whereIn('id', $ids)->column('uid');
        if (!empty($paperUids)) {
            // 试卷被考试引用时禁止删除，否则考试会留下指向已删除试卷的悬挂 paper_uid，学生进入无题可答
            $boundCount = TenantExamExamination::query()->whereIn('paper_uid', $paperUids)->count();
            if ($boundCount > 0) {
                self::setError('该试卷已被 ' . $boundCount . ' 个考试绑定，请先解除绑定后再删除');
                return false;
            }
        }
        return TenantExamPaper::destroy($params['id']);
    }

    /**
     * 试卷试题详情
     * @param array $prams
     * @return array
     */
    public static function paperDetail(array $params): array
    {
        $paperDetail = TenantExamPaper::query()->where([
            ['id', '=', $params['id']],
            ['tenant_id', '=', $params['tenant_id']]
        ])->field(['title', 'paper_type', 'option_count', 'option_score', 'option_config', 'option_content'])->findOrEmpty();
        
        // 默认题型结构（支持6种题型）
        $defaultData = [
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 1,
                'exam_type' => '单选题'
            ],
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 2,
                'exam_type' => '多选题'
            ],
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 3,
                'exam_type' => '判断题'
            ],
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 4,
                'exam_type' => '填空题'
            ],
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 5,
                'exam_type' => '问答题'
            ],
            [
                'total_score' => 0,
                'total_number' => 0,
                'score' => 2.0,
                'value' => 6,
                'exam_type' => '案例题'
            ],
        ];
        
        if ($paperDetail->isEmpty()) {
            return [
                'title' => '',
                'paper_type' => 0,
                'total' => [
                    'exam_count' => 0,
                    'exam_score' => 0,
                ],
                'data' => $defaultData,
                'exam_list' => []
            ];
        }
        
        // 如果有配置数据，返回完整信息
        if (!empty($paperDetail['option_config'])) {
            return [
                'title' => $paperDetail['title'],
                'paper_type' => (int)$paperDetail['paper_type'],
                'total' => [
                    'exam_count' => $paperDetail['option_count'],
                    'exam_score' => $paperDetail['option_score'],
                ],
                'data' => json_decode($paperDetail['option_config'], true),
                'exam_list' => ExamOptionCheckUtil::normalizeQuestions(json_decode($paperDetail['option_content'], true) ?? [])
            ];
        }
        
        // 没有配置数据，返回默认结构
        return [
            'title' => $paperDetail['title'],
            'paper_type' => (int)$paperDetail['paper_type'],
            'total' => [
                'exam_count' => 0,
                'exam_score' => 0,
            ],
            'data' => $defaultData,
            'exam_list' => []
        ];
    }

    /**
     * @notes 获取试卷管理详情
     * @param $params
     * @return array
     * @author 精解析答题
     * @date 2025/06/10 13:57
     */
    public static function detail($params): array
    {
        return TenantExamPaper::findOrEmpty($params['id'])->toArray();
    }

    /**
     * 保存试卷组卷数据
     * @return bool
     */
    public static function savePaper(array $params): bool
    {
        try {
            // 验证必要参数
            if (!isset($params['id']) || !isset($params['tenant_id'])) {
                self::setError('参数错误');
                return false;
            }
            
            // 验证试卷是否存在
            $paper = TenantExamPaper::query()->where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->findOrEmpty();
            
            if ($paper->isEmpty()) {
                self::setError('试卷不存在');
                return false;
            }
            
            // 准备更新数据
            // 转换 exam_type 为数字类型
            $exam_list = $params['exam_list'] ?? [];
            foreach ($exam_list as &$item) {
                $item['exam_type'] = (int) $item['exam_type'];
            }
            unset($item);
            
            // 再次强制转换所有exam_type为数字类型，确保万无一失
            array_walk_recursive($exam_list, function (&$value, $key) {
                if ($key === 'exam_type') {
                    $value = (int) $value;
                }
            });

            // 历年真题（paper_type=2）按题型与真题题号排序
            if ((int)$paper['paper_type'] === 2 && !empty($exam_list)) {
                $exam_list = ExamQuestionSortUtil::sortByTypeAndRealNo($exam_list);
            }

            $updateData = [
                'option_count' => $params['total']['exam_count'] ?? 0,
                'option_score' => $params['total']['exam_score'] ?? 0,
                'option_config' => json_encode($params['data'] ?? [], JSON_UNESCAPED_UNICODE),
                'option_content' => json_encode(ExamOptionCheckUtil::normalizeQuestions($exam_list), JSON_UNESCAPED_UNICODE),
            ];
            
            // 执行更新
            $result = TenantExamPaper::query()->where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update($updateData);
            
            return $result !== false;
        } catch (\Exception $exception) {
            self::setError($exception->getMessage());
            return false;
        }
    }
}