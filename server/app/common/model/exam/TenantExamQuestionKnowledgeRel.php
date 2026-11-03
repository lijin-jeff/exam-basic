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

namespace app\common\model\exam;

use app\common\model\BaseModel;
use think\model\concern\SoftDelete;

/**
 * 题目-知识点多对多关联模型
 * Class TenantExamQuestionKnowledgeRel
 * @package app\common\model\exam
 */
class TenantExamQuestionKnowledgeRel extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_question_knowledge_rel';

    protected $deleteTime = 'delete_time';

    /**
     * 按题目当前 knowledge_uid 全量同步关联表（幂等差异写入）
     * 题目新增/编辑/导入后调用，保证知识点详情「关联真题」的 rel 数据源与题目实时一致。
     *
     * @param string       $questionUid  题目 uid
     * @param string|array $knowledgeUid 逗号分隔多值串，或知识点 uid 数组
     * @param int          $tenantId
     * @return void
     */
    public static function syncByQuestion(string $questionUid, $knowledgeUid, int $tenantId): void
    {
        if ($questionUid === '' || $tenantId <= 0) {
            return;
        }
        $want = self::normalizeKnowledgeUids($knowledgeUid);

        // 含软删行一并取出：唯一索引 (tenant_id, question_uid, knowledge_uid) 不区分 delete_time，
        // 重新关联只能复活旧行，再插会撞唯一键。
        $rows = self::withTrashed()
            ->where([
                ['tenant_id', '=', $tenantId],
                ['question_uid', '=', $questionUid],
            ])
            ->field(['id', 'knowledge_uid', 'delete_time'])
            ->select()
            ->toArray();

        $now = time();
        $active = [];
        foreach ($rows as $row) {
            $kid = (string)$row['knowledge_uid'];
            if (empty($row['delete_time'])) {
                $active[$kid] = (int)$row['id'];
                continue;
            }
            if (in_array($kid, $want, true)) {
                self::withTrashed()->where('id', (int)$row['id'])->update([
                    'delete_time' => null,
                    'update_time' => $now,
                ]);
                $active[$kid] = (int)$row['id'];
            }
        }

        // 1) 解除已从题目移除的关联
        foreach ($active as $kid => $id) {
            if (!in_array((string)$kid, $want, true)) {
                self::where('id', $id)->update(['delete_time' => $now, 'update_time' => $now]);
            }
        }

        // 2) 补写新增关联（与项目其它 rel 表一致，用 insert 显式写入时间戳）
        foreach ($want as $kid) {
            if (isset($active[$kid])) {
                continue;
            }
            self::query()->insert([
                'uid'           => uid(),
                'tenant_id'     => $tenantId,
                'question_uid'  => $questionUid,
                'knowledge_uid' => $kid,
                'is_core'       => 1,
                'create_time'   => $now,
                'update_time'   => $now,
            ]);
        }
    }

    /**
     * 题目删除时同步软删其全部知识点关联
     *
     * @param string $questionUid 题目 uid
     * @param int    $tenantId
     * @return void
     */
    public static function deleteByQuestion(string $questionUid, int $tenantId): void
    {
        if ($questionUid === '' || $tenantId <= 0) {
            return;
        }
        self::where([
            ['tenant_id', '=', $tenantId],
            ['question_uid', '=', $questionUid],
        ])->update(['delete_time' => time(), 'update_time' => time()]);
    }

    /**
     * 知识点 uid 归一化：兼容逗号分隔串与数组，去空去重
     *
     * @param string|array $knowledgeUid
     * @return array
     */
    public static function normalizeKnowledgeUids($knowledgeUid): array
    {
        $parts = is_array($knowledgeUid) ? $knowledgeUid : explode(',', (string)$knowledgeUid);
        $out = [];
        foreach ($parts as $part) {
            $part = trim((string)$part);
            if ($part !== '' && !in_array($part, $out, true)) {
                $out[] = $part;
            }
        }
        return $out;
    }

    /**
     * 关联知识点
     * @return \think\model\relation\BelongsTo
     */
    public function knowledge(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamKnowledge::class, 'knowledge_uid', 'uid');
    }

    /**
     * 关联题目
     * @return \think\model\relation\BelongsTo
     */
    public function question(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamQuestion::class, 'question_uid', 'uid');
    }
}
