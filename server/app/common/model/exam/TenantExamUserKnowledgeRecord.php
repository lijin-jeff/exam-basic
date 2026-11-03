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
 * 用户知识点学习记录模型
 * Class TenantExamUserKnowledgeRecord
 * @package app\common\model\exam
 */
class TenantExamUserKnowledgeRecord extends BaseModel
{
    use SoftDelete;

    protected $name = 'tenant_exam_user_knowledge_record';

    protected $deleteTime = 'delete_time';

    /**
     * 关联知识点
     * @return \think\model\relation\BelongsTo
     */
    public function knowledge(): \think\model\relation\BelongsTo
    {
        return $this->belongsTo(TenantExamKnowledge::class, 'knowledge_uid', 'uid');
    }
}
