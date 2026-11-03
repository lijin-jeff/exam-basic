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

namespace app\api\controller\exam;

use app\api\controller\BaseApiController;
use app\api\logic\exam\DailyPracticeLogic;
use app\api\logic\exam\ExaminationLogic;
use think\facade\Validate;

class DailyPracticeController extends BaseApiController
{
    public array $notNeedLogin = [];

    /**
     * 检查每日一练是否启用
     * fail() 只产出响应、不会中断执行，所以关闭时必须由调用方把响应 return 出去
     * @return \think\response\Json|null 未启用时返回拦截响应，启用时返回 null
     */
    private function checkEnabled(): ?\think\response\Json
    {
        $config = DailyPracticeLogic::getConfig();
        if (!$config['enabled']) {
            return $this->fail('每日一练功能暂未开放');
        }
        return null;
    }

    /**
     * 获取今日状态
     */
    public function status(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        $data = DailyPracticeLogic::getTodayStatus($this->userId, $libraryUid);
        return $this->success('获取成功', $data);
    }

    /**
     * 获取/生成今日题目
     */
    public function questions(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        $result = DailyPracticeLogic::generateTodayQuestions($this->userId, $libraryUid);
        if (empty($result) || empty($result['questions'])) {
            return $this->fail(DailyPracticeLogic::getError() ?: '获取题目失败');
        }
        return $this->success('获取成功', [
            'questions'      => $result['questions'],
            'question_cnt'   => count($result['questions']),
            'library_uid'    => $libraryUid,
            'questions_type' => DailyPracticeLogic::QUESTIONS_TYPE,
            'record_id'      => $result['record_id'] ?? 0, // 生成题目即落库，返回 id 供提交时 UPDATE
        ]);
    }

    /**
     * 保存答题进度（复用 ExaminationLogic::saveProgress）
     */
    public function save(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $params = $this->request->param();
        $params['user_uid'] = $this->userId;
        $params['questions_type'] = DailyPracticeLogic::QUESTIONS_TYPE;
        $ok = ExaminationLogic::saveProgress($params);
        if ($ok) {
            return $this->success('保存成功');
        }
        return $this->fail(ExaminationLogic::getError() ?: '保存失败');
    }

    /**
     * 加载答题进度
     */
    public function load(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        $data = ExaminationLogic::loadProgress([
            'user_uid'       => $this->userId,
            'library_uid'    => $libraryUid,
            'questions_type' => DailyPracticeLogic::QUESTIONS_TYPE,
        ]);
        return $this->success('获取成功', $data);
    }

    /**
     * 提交答题（含打卡 + 积分）
     */
    public function submit(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        $options    = $this->request->param('options', []);
        $submitTime = (int)$this->request->param('submit_time', 0);
        $recordId   = (int)$this->request->param('record_id', 0);
        $answerRevealed = (int)$this->request->param('answer_revealed', 0);
        if (empty($libraryUid)) {
            // 兼容 commonQuestion 传 uid 字段（questionParams.uid 即 library_uid）
            $libraryUid = $this->request->param('uid', '');
        }
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        if (empty($options)) {
            return $this->fail('答题数据不能为空');
        }
        // 兼容 commonQuestion 传 JSON 字符串（performSubmit 里 options 被 JSON.stringify）
        if (is_string($options)) {
            $decoded = json_decode($options, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $options = $decoded;
            }
        }
        $result = DailyPracticeLogic::handleSubmit($this->userId, $libraryUid, $options, $submitTime, $recordId, $answerRevealed);
        if (!empty($result)) {
            return $this->success('提交成功', $result);
        }
        return $this->fail(DailyPracticeLogic::getError() ?: '提交失败');
    }

    /**
     * 打卡统计（日历）
     */
    public function stats(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        $yearMonth  = $this->request->param('year_month', date('Y-m'));
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        $data = DailyPracticeLogic::getCheckinStats($this->userId, $libraryUid, $yearMonth);
        return $this->success('获取成功', $data);
    }

    /**
     * 读取用户个人每日一练设置
     */
    public function userSettings(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $data = DailyPracticeLogic::getUserSettings($this->userId);
        return $this->success('获取成功', $data);
    }

    /**
     * 保存用户个人每日一练设置
     */
    public function saveUserSettings(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $params = $this->request->post();
        // question_count=0 或 strategy=255 表示跟随租户
        $result = DailyPracticeLogic::saveUserSettings($this->userId, $params);
        if ($result !== true) {
            return $this->fail($result);
        }
        return $this->success('保存成功');
    }

    /**
     * 补卡：选题 + 预插"进行中"补卡记录，返回题目供答题；完成提交后才记打卡（不算积分）
     */
    public function makeUp(): \think\response\Json
    {
        if ($disabled = $this->checkEnabled()) {
            return $disabled;
        }
        $libraryUid = $this->request->param('library_uid', '');
        $dateStr    = $this->request->param('date', '');
        if (empty($libraryUid)) {
            return $this->fail('题库UID不能为空');
        }
        if (empty($dateStr)) {
            return $this->fail('补卡日期不能为空');
        }
        $result = DailyPracticeLogic::makeUp($this->userId, $libraryUid, $dateStr);
        if (!empty($result)) {
            return $this->success('获取成功', $result);
        }
        return $this->fail(DailyPracticeLogic::getError() ?: '补卡失败');
    }
}
