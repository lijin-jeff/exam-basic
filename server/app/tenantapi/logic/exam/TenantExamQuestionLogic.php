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
use app\common\model\exam\TenantExamLibrary;
use app\common\model\exam\TenantExamQuestion;
use app\common\model\exam\TenantExamQuestionKnowledgeRel;
use app\common\service\ContentSecurityService;
use app\common\utils\ExamOptionCheckUtil;
use think\facade\Cache;
use think\facade\Db;
use app\common\model\exam\TenantExamLabel;


/**
 * 试题管理逻辑
 * Class TenantExamQuestionLogic
 * @package app\platform\logic\exam
 */
class TenantExamQuestionLogic extends BaseLogic

{
    /**
     * @notes 富文本字段入库前净化
     * 题面/选项/解析在后台是 v-html、在小程序是 rich-text 渲染，不净化就是存储型 XSS；
     * 后台录入与文本导入都走这里，避免只在展示端 strip 导致公式图片被误删。
     */
    private static function sanitizeRichText(array &$params): void
    {
        ContentSecurityService::sanitizeParams(
            $params,
            ['title', 'analysis', 'commentaries'],
            ['option', 'answer']
        );
    }

    /**
     * @notes 添加试题管理
     * @param array $params
     * @return bool
     * @date 2025/04/10 19:22
     */
    public static function add(array $params): bool
    {
        self::sanitizeRichText($params);
        try {
            // 标题重复检查（同题库、同租户下）
            $force = !empty($params['force']);
            if (!$force) {
                $exists = TenantExamQuestion::where([
                    ['library_uid', '=', $params['library_uid']],
                    ['tenant_id', '=', $params['tenant_id']],
                    ['title', '=', trim($params['title'])],
                    ['delete_time', '=', null],
                ])->findOrEmpty();
                if (!$exists->isEmpty()) {
                    self::setError('相同标题的试题已存在');
                    return false;
                }
            }

            $model = TenantExamQuestion::create([
                'uid'                     => uid(),
                'library_uid' => $params['library_uid'],
                'title'                   => trim($params['title']),
                'option'                  => json_encode(ExamOptionCheckUtil::normalizeOptions($params['option']), JSON_UNESCAPED_UNICODE),
                'integral'                => $params['integral'],
                'score'                   => $params['score'],
                'answer'                  => isset($params['answer']) && !empty($params['answer']) ? json_encode($params['answer'], JSON_UNESCAPED_UNICODE) : null,
                'analysis'                => $params['analysis'],
                'commentaries'            => $params['commentaries'],
                'exam_type'               => $params['exam_type'],
                'sort'                    => $params['sort'],
                'real_no'                 => (int)($params['real_no'] ?? 0),
                'is_show'                 => $params['is_show'],
                'exam_level'                   => $params['exam_level'],
                'admin_id'                => $params['admin_id'],
                'tenant_id'               => $params['tenant_id'],
                'chapter_uid'             => $params['chapter_uid'] ?? '',
                'knowledge_uid'             => $params['knowledge_uid'] ?? '',
                'label_uid'             => $params['label_uid'] ?? '',
            ]);
            if (!empty($model->getKey())) {
                // 同步题目 → 知识点关联表，知识点详情「关联真题」以此为数据源。
                // 题目已落库，关联同步失败不回滚（下次编辑会再次校正），仅记录日志避免误报添加失败。
                try {
                    TenantExamQuestionKnowledgeRel::syncByQuestion(
                        (string)$model->uid,
                        $params['knowledge_uid'] ?? '',
                        (int)$params['tenant_id']
                    );
                } catch (\Exception $syncException) {
                    \think\facade\Log::error('题目知识点关联同步失败: ' . $syncException->getMessage());
                }
                return true;
            }
            return false;
        } catch (\Exception $e) {
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑试题管理
     * @param array $params
     * @return bool
     * @author 答题
     * @date 2025/04/10 19:22
     */
    public static function edit(array $params): bool
    {
        self::sanitizeRichText($params);
        Db::startTrans();
        try {
            // 编辑前先取 uid：syncByQuestion 需要题目 uid 定位关联行
            $questionUid = (string)TenantExamQuestion::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->value('uid');

            TenantExamQuestion::where([
                ['id', '=', $params['id']],
                ['tenant_id', '=', $params['tenant_id']]
            ])->update([
                'library_uid' => $params['library_uid'],
                'title'                   => trim($params['title']),
                'option'                  => json_encode(ExamOptionCheckUtil::normalizeOptions($params['option']), JSON_UNESCAPED_UNICODE),
                'integral'                => $params['integral'],
                'score'                   => $params['score'],
                'answer'                  => isset($params['answer']) && !empty($params['answer']) ? json_encode($params['answer'], JSON_UNESCAPED_UNICODE) : null,
                'analysis'                => $params['analysis'],
                'commentaries'            => $params['commentaries'],
                'exam_type'               => $params['exam_type'],
                'sort'                    => $params['sort'],
                'real_no'                 => (int)($params['real_no'] ?? 0),
                'is_show'                 => $params['is_show'],
                'exam_level'                   => $params['exam_level'],
                'admin_id'                => $params['admin_id'],
                'chapter_uid'             => $params['chapter_uid'],
                'knowledge_uid'             => $params['knowledge_uid'],
                'label_uid'             => $params['label_uid'],
            ]);

            if ($questionUid !== '') {
                // 按新的 knowledge_uid 差异同步关联表：新增补写、移除软删
                TenantExamQuestionKnowledgeRel::syncByQuestion(
                    $questionUid,
                    $params['knowledge_uid'] ?? '',
                    (int)$params['tenant_id']
                );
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
     * @notes 删除试题管理
     * @param array $params
     * @return bool
     * @date 2025/04/10 19:22
     */
    public static function delete(array $params): bool
    {
        $buildModel = TenantExamQuestion::where([
            ["tenant_id", "=", $params["tenant_id"]]
        ]);
        if (is_array($params["id"])) {
            $buildModel->whereIn("id", $params["id"]);
        } else {
            $buildModel->where("id", $params["id"]);
        }
        // 软删前先取 uid：题目删除后其知识点关联一并失效，避免脏关联残留
        $questionUids = $buildModel->column('uid');
        if (empty($questionUids)) {
            return false;
        }

        $deleteModel = TenantExamQuestion::where([
            ["tenant_id", "=", $params["tenant_id"]]
        ]);
        if (is_array($params["id"])) {
            $deleteModel->whereIn("id", $params["id"]);
        } else {
            $deleteModel->where("id", $params["id"]);
        }
        $result = $deleteModel->update(['delete_time' => time()]) > 0;
        if ($result) {
            foreach ($questionUids as $questionUid) {
                TenantExamQuestionKnowledgeRel::deleteByQuestion((string)$questionUid, (int)$params['tenant_id']);
            }
        }
        return $result;
    }


    /**
     * @notes 获取试题管理详情
     * @param $params
     * @return array
     * @date 2025/04/10 19:22
     */
    public static function detail($params): array
    {
        
        $question = TenantExamQuestion::where([
            ["tenant_id", "=", $params["tenant_id"]],
            ["id", "=", $params["id"]],
        ])->findOrEmpty()->toArray();
       
        if(isset($question["label_uid"]) && !empty($question["label_uid"])){
            $labelUids = array_filter(explode(',', $question["label_uid"]));
            $question["labels"] = TenantExamLabel::query()
                ->whereIn('uid', $labelUids)
                ->field(['uid', 'title'])
                ->select()->toArray();
        }else{
            $question["labels"] = [];
        }

        if(isset($question["knowledge_uid"]) && !empty($question["knowledge_uid"])){
            $knowledgeUids = array_filter(explode(',', $question["knowledge_uid"]));
            $question["knowledge"] = \app\common\model\exam\TenantExamKnowledge::query()
                ->whereIn('uid', $knowledgeUids)
                ->field(['uid', 'title'])
                ->select()->toArray();
        }else{
            $question["knowledge"] = [];
        }
    
      
        // option 的 is_check 已由 TenantExamQuestion::getOptionAttr 统一为 "1"/"0"，
        // 这里不再二次覆盖：存量标记与 answer 冲突时原文裁决倒向 is_check（40:1），
        // 以 answer 反标会把更可信的标记改错，且后台编辑页的 answer 正是从 is_check 推出的。

        // 确保数值类型正确，避免字符串类型的数值
        // integral和score是decimal(6,2)类型，应转换为float保留小数精度
        $question['integral'] = isset($question['integral']) ? (float)$question['integral'] : 0;
        $question['score'] = isset($question['score']) ? (float)$question['score'] : 0;
        // 其他整数类型字段转换为int
        $question['sort'] = isset($question['sort']) ? (int)$question['sort'] : 0;
        $question['exam_level'] = isset($question['exam_level']) ? (int)$question['exam_level'] : 0;
        $question['is_show'] = isset($question['is_show']) ? (int)$question['is_show'] : 1;
        $question['exam_type'] = isset($question['exam_type']) ? (int)$question['exam_type'] : 1;
        
        //$question->label_uid = explode(',', $question->label_uid ?? '');
        \think\facade\Log::debug('Question detail: ' . json_encode($question));
        return $question;
    }

    /**
     * @notes 文本类型试题添加
     * @param array $params
     * @return bool
     * @date 2025/4/13 04:08
     */
    public static function textAdd(array $params): bool
    {
        $key = "text_input" . $params["tenant_id"] . $params["admin_id"];
        if (Cache::get($key)) {
            self::setError("请求处理中，请稍后再试。");
            return false;
        }
        Cache::set($key, 1, 20);
        try {
            $content = self::examContentHandle($params["content"]);
            $examType = array_column($content, "exam_type");
            if (count($examType) === 0) {
                self::setError("试题类型项存在错误，请确认。");
                return false;
            }
            $examType = array_unique($examType);
            if (in_array(0, $examType)) {
                self::setError("试题中存在不支持的类型，请确认。");
                return false;
            }
            $examList = [];
            Db::startTrans();
            foreach ($content as $item) {
                $examList[] = [
                    'uid'                     => uid(),
                    'library_uid' => $params['library_uid'],
                    'title'                   => "<p>" . $item["title"] . "</p>",
                    'option'                  => json_encode(ExamOptionCheckUtil::normalizeOptions($item["option"]), JSON_UNESCAPED_UNICODE),
                    'integral'                => 1,
                    'score'                   => 2,
                    'answer'                  => json_encode($item["answer"], JSON_UNESCAPED_UNICODE),
                    'exam_type'               => $item['exam_type'],
                    'analysis'                => "<p>" . $item['analysis'] . "</p>",
                    'commentaries'            => "<p>" . $item['commentaries'] . "</p>",
                    'sort'                    => 1,
                    'is_show'                 => 1,
                    'exam_level'                   => 1,
                    'admin_id'                => $params['admin_id'],
                    'chapter_uid'             => $params['chapter_uid'] ?? '',
                    'knowledge_uid'             => $params['knowledge_uid'] ?? '',
                    'label_uid'             => $params['label_uid'] ?? '',
                    'tenant_id'               => $params['tenant_id'],
                    'create_time'             => time(),
                    'update_time'             => time(),
                ];
            }
            // 文本导入拼出来的题面/解析同样是富文本，批量落库前统一净化
            // （option/answer 此时已是 JSON 字符串，sanitizeJson 会解开内层再回写）
            array_walk($examList, static function (array &$row): void {
                ContentSecurityService::sanitizeParams(
                    $row,
                    ['title', 'analysis', 'commentaries'],
                    ['option', 'answer']
                );
            });
            $row = Db::name(TenantExamQuestion::query()->getName())->insertAll($examList);
            if ($row) {
                // insertAll 绕过模型事件，逐条补写知识点关联
                foreach ($examList as $examItem) {
                    TenantExamQuestionKnowledgeRel::syncByQuestion(
                        (string)$examItem['uid'],
                        $params['knowledge_uid'] ?? '',
                        (int)$params['tenant_id']
                    );
                }
                Db::commit();
                Cache::delete($key);
                return true;
            }
            Db::rollback();
            Cache::delete($key);
            return false;
        } catch (\Exception $exception) {
            self::setError($exception->getMessage());
            Cache::delete($key);
            return false;
        }
    }

    private static function examContentHandle(string $content): array
    {
        $blocks = preg_split('/\n\s*\n/', $content, -1, PREG_SPLIT_NO_EMPTY);
        $result = [];
        foreach ($blocks as $block) {
            $lines = explode("\n", trim($block));
            $data = [
                'title'     => '',
                'option'    => [],
                'answer'    => [],
                'analysis'  => '',
                'commentaries'  => '',
                'exam_type' => 0,
            ];
            foreach ($lines as $line) {
                $line = trim($line);
                // 用 mb_substr 按字符偏移（避免 substr 按 UTF-8 字节偏移留尾巴）
                if (str_starts_with($line, '题目：') || str_starts_with($line, '题目:')) {
                    $data['title'] = trim(mb_substr($line, 3), " ：");
                } elseif (preg_match('/^([A-Z])[\.:、]\s*(.+)/u', $line, $matches)) {
                    // 支持 A. / A: / A、 三种分隔符，字母可到 Z
                    $check = $matches[1];
                    $data['option'][] = [
                        'check'    => $check,
                        'title'    => $matches[2],
                        'is_check' => '0'
                    ];
                } elseif (str_starts_with($line, '答案：') || str_starts_with($line, '答案:')) {
                    // 先存原始字符串，等 exam_type 确定后再按类型拆分
                    $answerRaw = trim(mb_substr($line, 3), " ：");
                } elseif (str_starts_with($line, '题型：') || str_starts_with($line, '题型:')) {
                    $type = trim(mb_substr($line, 3), " ：");
                    $data['exam_type'] = match ($type) {
                        '单选题' => 1,
                        '多选题' => 2,
                        '判断题' => 3,
                        '填空题' => 4,
                        '问答题' => 5,
                        '案例题' => 6,
                        default => 0,
                    };
                } elseif (str_starts_with($line, '解释：') || str_starts_with($line, '解释:')) {
                    $data['analysis'] = trim(mb_substr($line, 3), " ：");
                }
            }

            // 根据 exam_type 解析答案（延后到 exam_type 确定后）
            // 单选(1)/多选(2)/判断(3)：按中文顿号拆分字母数组
            // 填空(4)/问答(5)/案例(6)：长文本答案不拆分，直接包成单元素数组
            $answerRaw = $answerRaw ?? '';
            if (in_array($data['exam_type'], [1, 2, 3], true)) {
                $data['answer'] = $answerRaw !== '' ? explode("、", $answerRaw) : [];
            } else {
                $data['answer'] = $answerRaw !== '' ? [$answerRaw] : [];
            }

            // 标记正确选项（统一用字符串 "1"/"0"，和 AI/手动录入路径保持一致）
            foreach ($data["option"] as &$v) {
                $v['is_check'] = in_array($v['check'], $data['answer']) ? '1' : '0';
            }
            unset($v);
            $result[] = $data;
        }
        return $result;
    }

    /**
     * 根据题库 id 查询试题
     * @param array $params
     * @return array
     */
    public static function questionListByLibrary(array $params): array
    {
        $id = $params['id'];
        $tenantId = $params['tenant_id'];
        $uid = TenantExamLibrary::query()->whereIn('id', $id)->column(['uid']);
        $questionItems = TenantExamQuestion::query()->whereIn('library_uid', $uid)->where([
            ['tenant_id', '=', $tenantId],
            ['is_show', '=', 1]
        ])->field(['title', 'option', 'integral', 'score', 'analysis','commentaries', 'uid', 'exam_type'])->select()->toArray();
        
        // 确保数值类型正确，避免字符串类型的数值
        foreach ($questionItems as &$item) {
            // integral和score是decimal(6,2)类型，应转换为float保留小数精度
            $item['integral'] = (float)$item['integral'];
            $item['score'] = (float)$item['score'];
        }
        unset($item);

        $data = [
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 1,
                'exam_type'    => '单选题'
            ],
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 2,
                'exam_type'    => '多选题'
            ],
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 3,
                'exam_type'    => '判断题'
            ],
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 5,
                'exam_type'    => '问答题'
            ],
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 4,
                'exam_type'    => '填空题'
            ],
            [
                'total_score'  => 0,
                'total_number' => 0,
                'score'        => 2.0,
                'value'        => 6,
                'exam_type'    => '案例题'
            ],
        ];
        $total = [
            'exam_count' => 0,
            'exam_score' => 0,
        ];
        foreach ($questionItems as $key => $value) {
            $total['exam_count'] += 1;
            $total['exam_score'] += $value['score'];
            $examType = (int)$value['exam_type'];
            
            // 确保数值类型正确，避免字符串类型的数值
            // integral和score是decimal(6,2)类型，应转换为float保留小数精度
            $value['integral'] = (float)$value['integral'];
            $value['score'] = (float)$value['score'];
            $value['exam_type'] = $examType;
            
            // 题型名称映射
            $typeNames = [
                1 => '单选题',
                2 => '多选题',
                3 => '判断题',
                4 => '填空题',
                5 => '问答题',
                6 => '案例题'
            ];
            
            $value['exam_type_text'] = $typeNames[$examType] ?? '未知题型';
            $questionItems[$key] = $value;
            
            // 统计各题型数据（exam_type值对应data数组索引 = exam_type - 1）
            if ($examType >= 1 && $examType <= 6) {
                $dataIndex = $examType - 1;
                $data[$dataIndex]['total_number'] += 1;
                $data[$dataIndex]['total_score'] += $value['score'];
            }
        }
        return [
            'total'     => $total,
            'data'      => $data,
            'exam_list' => $questionItems
        ];
    }
}