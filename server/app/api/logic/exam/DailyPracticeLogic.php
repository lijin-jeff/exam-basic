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

namespace app\api\logic\exam;

use app\common\logic\BaseLogic;
use app\api\logic\IntegralLogic;
use app\common\enum\IntegralEnum;
use app\common\model\exam\TenantExamExaminationHistory;
use app\common\model\exam\TenantExamQuestion;
use app\common\model\exam\TenantExamQuestionCollection;
use app\common\model\exam\TenantUserExamProgress;
use app\common\model\exam\TenantIntegralSettings;
use app\common\service\FileService;
use app\common\utils\RandomPickUtil;
use think\facade\Cache;
use think\facade\Db;

/**
 * 每日一练业务逻辑
 * questions_type = 3
 */
class DailyPracticeLogic extends BaseLogic
{
    const QUESTION_COUNT = 10;
    const INTEGRAL_REWARD = 30;
    const QUESTIONS_TYPE = 3;

    const CACHE_QUESTION_KEY = 'daily_q';
    const CACHE_TTL = 86400; // 24h

    // 出题策略枚举
    const STRATEGY_RANDOM       = 0; // 随机（默认）
    const STRATEGY_WRONG_FIRST  = 1; // 错题优先
    const STRATEGY_COLLECT_FIRST= 2; // 收藏优先
    const STRATEGY_MIXED        = 3; // 错题+收藏混合

    /**
     * 获取租户每日一练配置（含兜底默认值）
     */
    public static function getConfig(int $tenantId = 0, int $userId = 0): array
    {
        $tenantId = $tenantId ?: (request()->tenantId ?? 0);
        $cacheKey = 'tenant_integral_settings_' . $tenantId;

        $settings = Cache::get($cacheKey);
        if (!$settings) {
            $model = TenantIntegralSettings::where('tenant_id', $tenantId)->find();
            $settings = $model ? $model->toArray() : [];
            if (!empty($settings)) {
                Cache::set($cacheKey, $settings);
            }
        } elseif (!is_array($settings)) {
            $settings = $settings->toArray();
        }

        $cfg = [
            'enabled'         => (int)($settings['daily_practice_enabled'] ?? 1),
            'question_cnt'    => (int)($settings['daily_practice_question_count'] ?? self::QUESTION_COUNT),
            'integral_reward' => (int)($settings['daily_practice_integral_reward'] ?? self::INTEGRAL_REWARD),
            'makeup_integral' => (int)($settings['daily_practice_makeup_integral'] ?? 0),
            'strategy'        => (int)($settings['daily_practice_strategy'] ?? self::STRATEGY_RANDOM),
            'reset_time'      => $settings['daily_practice_reset_time'] ?? '00:00',
            'vip_strategies'  => self::parseVipStrategies($settings['daily_practice_vip_strategies'] ?? null),
        ];

        // 用户级覆盖（question_count=0 或 strategy=255 表示跟随租户）
        if ($userId > 0) {
            $userRow = Db::name('user_daily_practice_settings')
                ->where('user_id', $userId)
                ->find();
            if ($userRow) {
                if (!empty($userRow['question_count'])) {
                    $cfg['question_cnt'] = (int)$userRow['question_count'];
                }
                if ((int)$userRow['strategy'] !== 255) {
                    $cfg['strategy'] = (int)$userRow['strategy'];
                }
            }
        }

        return $cfg;
    }

    /**
     * 解析租户配置的 VIP 策略列表（默认 [1,2,3]；0-随机抽取恒免费，不允许配置）
     */
    public static function parseVipStrategies(array|string|null $raw): array
    {
        if (is_string($raw)) {
            $raw = json_decode($raw, true);
        }
        if (!is_array($raw)) {
            return [1, 2, 3];
        }
        return array_values(array_unique(array_filter(array_map('intval', $raw), fn($v) => in_array($v, [1, 2, 3], true))));
    }

    /**
     * 读取用户个人设置（带租户默认兜底，前端展示用）
     * @return array ['question_count' => 10, 'strategy' => 0, 'has_custom' => bool]
     */
    public static function getUserSettings(int $userId): array
    {
        $tenantCfg = self::getConfig(0, 0);
        $row = Db::name('user_daily_practice_settings')->where('user_id', $userId)->find();

        // exam_mode 合法值白名单（对应 commonQuestion.vue examStore.switchMode）
        $modeWhitelist = ['normal', 'learnPractice', 'reviewOnly'];

        if (!$row) {
            return [
                'question_count' => $tenantCfg['question_cnt'],
                'strategy'       => $tenantCfg['strategy'],
                'exam_mode'      => 'learnPractice', // 默认学练结合
                'has_custom'     => false,
                'follow_tenant'  => true,
                'vip_strategies' => $tenantCfg['vip_strategies'],
            ];
        }
        $mode = !empty($row['exam_mode']) ? (string)$row['exam_mode'] : 'learnPractice';
        if (!in_array($mode, $modeWhitelist, true)) {
            $mode = 'learnPractice';
        }
        return [
            'question_count' => !empty($row['question_count']) ? (int)$row['question_count'] : $tenantCfg['question_cnt'],
            'strategy'       => (int)$row['strategy'] !== 255 ? (int)$row['strategy'] : $tenantCfg['strategy'],
            'exam_mode'      => $mode,
            'has_custom'     => true,
            'follow_tenant'  => empty($row['question_count']) && (int)$row['strategy'] === 255,
            'vip_strategies' => $tenantCfg['vip_strategies'],
        ];
    }

    /**
     * 保存用户个人设置
     * @return bool|string 成功返回 true，VIP 策略受限返回错误信息
     */
    public static function saveUserSettings(int $userId, array $params)
    {
        // 服务端校验：非会员不得选用 VIP 策略（vip_state=3 为有效会员，与前端 checkVipStatusSync 口径一致）
        if (isset($params['strategy'])) {
            $strategy = (int)$params['strategy'];
            $vipStrategies = self::getConfig()['vip_strategies'];
            if (in_array($strategy, $vipStrategies, true)) {
                $vipState = (int)Db::name('user')->where('id', $userId)->value('vip_state');
                if ($vipState !== 3) {
                    return '该出题策略为会员专享，开通会员后可使用';
                }
            }
        }
        $data = [
            'question_count' => (int)($params['question_count'] ?? 0),
            'strategy'       => isset($params['strategy']) ? (int)$params['strategy'] : 255,
            'update_time'    => date('Y-m-d H:i:s'),
        ];
        // exam_mode 白名单校验后保存
        if (isset($params['exam_mode'])) {
            $modeWhitelist = ['normal', 'learnPractice', 'reviewOnly'];
            $mode = (string)$params['exam_mode'];
            if (in_array($mode, $modeWhitelist, true)) {
                $data['exam_mode'] = $mode;
            }
        }
        $exists = Db::name('user_daily_practice_settings')->where('user_id', $userId)->find();
        if ($exists) {
            Db::name('user_daily_practice_settings')->where('user_id', $userId)->update($data);
        } else {
            $data['user_id'] = $userId;
            $data['create_time'] = date('Y-m-d H:i:s');
            Db::name('user_daily_practice_settings')->insert($data);
        }
        return true;
    }

    /**
     * 计算指定时间戳所属的"业务日"起止（按每日重置时间）
     * 例：resetTime=08:00，当前 06:00 → 属于上一个业务日 [昨天08:00, 今天08:00)
     * @param int $ts 秒级时间戳，0=当前
     * @param string $resetTime "HH:mm"
     * @return array [startSec, endSec] 左闭右开
     */
    public static function getDayBounds(int $ts = 0, string $resetTime = '00:00'): array
    {
        $ts = $ts ?: time();
        $reset = $resetTime ?: '00:00';
        list($rh, $rm) = explode(':', $reset);
        $rh = str_pad((int)$rh, 2, '0', STR_PAD_LEFT);
        $rm = str_pad((int)$rm, 2, '0', STR_PAD_LEFT);

        $todayReset = strtotime(date('Y-m-d', $ts) . " $rh:$rm:00");
        if ($ts < $todayReset) {
            // 还没到今天的重置点 → 属于上一个业务日
            return [$todayReset - 86400, $todayReset];
        }
        return [$todayReset, $todayReset + 86400];
    }

    /**
     * 把毫秒时间戳归属于某个"业务日"的标识串（用于 cache key、连续打卡分组）
     */
    private static function dayKey(int $ts, string $resetTime): string
    {
        [$start] = self::getDayBounds($ts, $resetTime);
        return date('Y-m-d', $start);
    }

    /**
     * 检查用户今日是否已完成每日一练
     * 修复：submit_time=0 的"进行中"记录不算完成，只有 submit_time>0 的完整提交才算
     */
    public static function isCompletedToday(int $userId, string $libraryUid): bool
    {
        $cfg = self::getConfig();
        [$startSec, $endSec] = self::getDayBounds(0, $cfg['reset_time']);
        return TenantExamExaminationHistory::where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->where('submit_time', '>', 0)
            ->whereBetween('create_time', [$startSec * 1000, $endSec * 1000])
            ->count() > 0;
    }

    /**
     * 获取今日状态
     */
    public static function getTodayStatus(int $userId, string $libraryUid): array
    {
        $cfg = self::getConfig();
        [$startSec, $endSec] = self::getDayBounds(0, $cfg['reset_time']);

        // 今日是否已完成（Bug1 修复：不再用 error_count 过滤，有记录=完整提交=完成）
        $completed = self::isCompletedToday($userId, $libraryUid);

        // 今日最佳成绩（如已完成）
        $bestRecord = null;
        if ($completed) {
            $bestRecord = TenantExamExaminationHistory::where('user_uid', $userId)
                ->where('questions_type', self::QUESTIONS_TYPE)
                ->where('library_uid', $libraryUid)
                ->whereBetween('create_time', [$startSec * 1000, $endSec * 1000])
                ->order('user_score', 'desc')
                ->find();
        }

        // 连续打卡 + 总打卡天数
        $streakData = self::calcCheckinStreak($userId, $libraryUid);

        // 今日答题进度（Bug2 修复：检查 update_time 是否今天，不是今天视为过期进度）
        $progress = self::getValidProgress($userId, $libraryUid);

        $questions = [];
        if ($progress) {
            $pd = $progress->progress_data;
            $questions = $pd['questions'] ?? [];
        }

        return [
            'completed'   => $completed,
            'best_score'  => $bestRecord ? $bestRecord->user_score : 0,
            'correct_cnt' => $bestRecord ? $bestRecord->correct_count : 0,
            'error_cnt'   => $bestRecord ? $bestRecord->error_count : 0,
            'streak_days' => $streakData['streak'],
            'total_days'  => $streakData['total'],
            'questions'   => $questions,
            'has_progress' => !empty($progress),
            'current_index' => $progress ? $progress->current_index : 0,
            'answered_count' => $progress ? $progress->answered_count : 0,
            'question_count' => self::getConfig(0, $userId)['question_cnt'],
        ];
    }

    /**
     * 生成今日题目（每日固定一套，Redis SETNX 锁死 24h）
     */
    public static function generateTodayQuestions(int $userId, string $libraryUid): array
    {
        // Bug3 修复：已完成则不允许再刷
        if (self::isCompletedToday($userId, $libraryUid)) {
            self::setError('今日每日一练已完成');
            return [];
        }

        $cfg = self::getConfig(0, $userId);
        $todayKey = self::dayKey(time(), $cfg['reset_time']);
        // key 包含 question_cnt + strategy，改题量/改策略后自动失效，不会命中旧缓存
        $cacheKey = self::CACHE_QUESTION_KEY . ':v2:' . $libraryUid . ':' . $todayKey . ':' . $cfg['question_cnt'] . ':' . $cfg['strategy'];

        $cached = Cache::get($cacheKey);
        if (!empty($cached)) {
            return $cached;
        }

        $questionCnt = $cfg['question_cnt'];

        $questions = self::buildQuestionSet($userId, $libraryUid, $cfg);

        if (empty($questions)) {
            self::setError('题库暂无可用题目，请检查题目是否已发布');
            return [];
        }

        // 确保用户今日有一条"进行中"的 history 记录（生成题目即落库）
        // 提交时 handleSubmit 会用 updateRecordOnSubmit 补得分/正确率/submit_time
        $recordId = self::ensureTodayRecord($userId, $libraryUid, count($questions));

        // 确保用户也能拿到自己那套（每日固定）
        Cache::set($cacheKey, $questions, self::CACHE_TTL);

        return [
            'questions'  => $questions,
            'record_id'  => $recordId,
        ];
    }

    /**
     * 按策略选题（单选/多选/判断），返回排序后的题目数组。
     * 供 generateTodayQuestions（今日）与 makeUp（补卡日）复用，二者独立选题互不影响。
     */
    private static function buildQuestionSet(int $userId, string $libraryUid, array $cfg): array
    {
        $questionCnt = $cfg['question_cnt'];
        $strategy    = $cfg['strategy'];

        // 按策略构建条件：条件用闭包按需生成，随机抽取只取 id 再回捞整行，
        // 避免 RAND() 把 option/answer/analysis 等大字段搬进临时表排序
        $queryFields = ['uid', 'exam_type', 'title', 'option', 'answer', 'analysis', 'score'];
        $questionFactory = static function () use ($libraryUid) {
            return TenantExamQuestion::where('library_uid', $libraryUid)
                ->where('is_show', 1)
                ->whereIn('exam_type', [1, 2, 3]);
        };

        $mixedStrategy = ($strategy === self::STRATEGY_WRONG_FIRST || $strategy === self::STRATEGY_COLLECT_FIRST || $strategy === self::STRATEGY_MIXED);
        if ($mixedStrategy) {
            $preferUids = [];

            // 错题 UID
            if ($strategy === self::STRATEGY_WRONG_FIRST || $strategy === self::STRATEGY_MIXED) {
                $errorRows = TenantExamExaminationHistory::where('user_uid', $userId)
                    ->where('library_uid', $libraryUid)
                    ->field('error_option_uid')
                    ->select()
                    ->toArray();
                foreach ($errorRows as $row) {
                    $uids = $row['error_option_uid'] ?? [];
                    if (is_string($uids)) $uids = json_decode($uids, true);
                    if (is_array($uids)) $preferUids = array_merge($preferUids, $uids);
                }
                $preferUids = array_values(array_unique($preferUids));
            }

            // 收藏 UID
            if ($strategy === self::STRATEGY_COLLECT_FIRST || $strategy === self::STRATEGY_MIXED) {
                $collectUids = TenantExamQuestionCollection::where('user_uid', $userId)
                    ->where('library_uid', $libraryUid)
                    ->column('question_uid');
                if (!empty($collectUids)) $preferUids = array_values(array_unique(array_merge($preferUids, $collectUids)));
            }

            if (!empty($preferUids)) {
                // 优先从错题/收藏里抽，不够的再补随机
                $preferCount = min(count($preferUids), $questionCnt);
                $preferBatch = RandomPickUtil::rows(
                    static function () use ($libraryUid, $preferUids) {
                        return TenantExamQuestion::where('library_uid', $libraryUid)
                            ->whereIn('uid', $preferUids)
                            ->where('is_show', 1)
                            ->whereIn('exam_type', [1, 2, 3]);
                    },
                    $preferCount,
                    $queryFields
                );

                $collectedUids = array_column($preferBatch, 'uid');
                $remaining = $questionCnt - count($preferBatch);

                $randomBatch = [];
                if ($remaining > 0) {
                    $excludedUids = $collectedUids;
                    $randomBatch = RandomPickUtil::rows(
                        static function () use ($libraryUid, $excludedUids) {
                            $query = TenantExamQuestion::where('library_uid', $libraryUid)
                                ->where('is_show', 1)
                                ->whereIn('exam_type', [1, 2, 3]);
                            if (!empty($excludedUids)) {
                                $query->whereNotIn('uid', $excludedUids);
                            }
                            return $query;
                        },
                        $remaining,
                        $queryFields
                    );
                }

                $questions = array_merge($preferBatch, $randomBatch);
            } else {
                // 没有错题/收藏 → 降级随机
                $questions = RandomPickUtil::rows($questionFactory, $questionCnt, $queryFields);
            }
        } else {
            // 策略 0：纯随机
            $questions = RandomPickUtil::rows($questionFactory, $questionCnt, $queryFields);
        }

        if (empty($questions)) {
            return [];
        }

        // 按题型排序：单选(1) → 判断(3) → 多选(2) → 其他 → 案例(6) 在最后
        $typeOrder = [1 => 0, 3 => 1, 2 => 2];
        usort($questions, function ($a, $b) use ($typeOrder) {
            $ta = (int)($a['exam_type'] ?? 99);
            $tb = (int)($b['exam_type'] ?? 99);
            if ($ta === 6 && $tb !== 6) return 1;
            if ($tb === 6 && $ta !== 6) return -1;
            $oa = $typeOrder[$ta] ?? 10;
            $ob = $typeOrder[$tb] ?? 10;
            if ($oa !== $ob) return $oa - $ob;
            return 0;
        });

        return $questions;
    }

    /**
     * 用户进行中的每日一练记录（submit_time=0 表示进行中）
     * 存在则返回其 id，不存在则 create 一条，保证租户端 tenant_daily_record 能实时看到用户进入答题
     * @param int $targetTs 0=今日；>0=补卡，传目标业务日起点秒级时间戳（调用方按 reset_time 算好）
     */
    private static function ensureTodayRecord(int $userId, string $libraryUid, int $totalCount, int $targetTs = 0): int
    {
        // 业务日边界（按 config reset_time 算零点）
        $cfg = self::getConfig();
        $now = time();
        if ($targetTs > 0) {
            // 补卡：$targetTs 即目标业务日起点，终点 = 起点 + 86400
            $bs = $targetTs;
            $be = $bs + 86400;
        } else {
            [$rh, $rm] = explode(':', $cfg['reset_time'] ?: '00:00');
            $rh = str_pad((int)$rh, 2, '0', STR_PAD_LEFT);
            $rm = str_pad((int)$rm, 2, '0', STR_PAD_LEFT);
            $bs = strtotime(date('Y-m-d', $now) . " {$rh}:{$rm}:00");
            if ($now < $bs) $bs = strtotime('-1 day', $bs); // 零点后若还没到 reset_time，算前一业务日
            $be = $bs + 86400;
        }

        $tenantId = request()->tenantId ?? 0;
        $existing = TenantExamExaminationHistory::where('user_uid', $userId)
            ->where('library_uid', $libraryUid)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->whereBetween('create_time', [$bs * 1000, $be * 1000])
            ->find();

        if ($existing) {
            return (int)$existing->id;
        }

        $isMakeUp = $targetTs > 0 ? 1 : 0;
        $record = TenantExamExaminationHistory::create([
            'uid'            => uid(),
            'tenant_id'      => $tenantId,
            'library_uid'    => $libraryUid,
            'user_uid'       => $userId,
            'questions_type' => self::QUESTIONS_TYPE,
            'total_count'    => $totalCount,
            'correct_count'  => 0,
            'error_count'    => 0,
            'options_count'  => 0,
            'user_score'     => 0,
            'integral_score' => 0,
            'accuracy_rate'  => 0,
            'submit_time'    => 0,   // 0 = 进行中
            'is_make_up'     => $isMakeUp,
            'is_rand'        => 1,
            'paper_uid'      => '',
            'examination_uid' => '',
            'paper_score'    => 0,
            'paper_time'     => '00:00:00',
            'basic_score'    => 0,
            'error_option_uid'   => json_encode([], JSON_UNESCAPED_UNICODE),
            'correct_option_uid' => json_encode([], JSON_UNESCAPED_UNICODE),
            'title'          => date('Y-m-d', $bs) . '每日一练' . ($isMakeUp ? '-补卡' : ''),
            // 补卡记录 create_time 落在目标业务日中间，保证连续打卡/日历倒推能命中
            'create_time'    => ($isMakeUp ? (int)(($bs + $be) / 2) : $now) * 1000,
            'update_time'    => $now,
        ]);

        return $record ? (int)$record->id : 0;
    }

    /**
     * 提交时补全"进行中"记录的得分/正确率/提交时间
     * 如果 recordId 存在且能查到记录，走 UPDATE；否则返回 false 让上层走 submitExamination 的 INSERT 兜底
     */
    public static function updateRecordOnSubmit(int $recordId, array $data): bool
    {
        if ($recordId <= 0) return false;
        $record = TenantExamExaminationHistory::find($recordId);
        if (!$record) return false;

        $allowed = ['total_count', 'correct_count', 'error_count', 'options_count',
                    'user_score', 'integral_score', 'accuracy_rate', 'submit_time',
                    'options', 'correct_option_uid', 'error_option_uid', 'update_time'];
        $update = array_intersect_key($data, array_flip($allowed));
        if (empty($update)) return false;

        $update['update_time'] = time();
        $record->save($update);
        return true;
    }

    /**
     * 获取有效的答题进度（Bug2：零点后旧进度视为过期）
     */
    private static function getValidProgress(int $userId, string $libraryUid): ?TenantUserExamProgress
    {
        $progress = TenantUserExamProgress::where('user_id', $userId)
            ->where('library_uid', $libraryUid)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->find();

        if (!$progress) return null;

        $cfg = self::getConfig();
        $updateTs = is_numeric($progress->updated_at) && strlen((string)$progress->updated_at) >= 13
            ? (int)($progress->updated_at / 1000)
            : (int)$progress->updated_at;

        if (self::dayKey($updateTs, $cfg['reset_time']) !== self::dayKey(time(), $cfg['reset_time'])) {
            TenantUserExamProgress::where('id', $progress->id)->delete();
            return null;
        }

        return $progress;
    }

    /**
     * 计算连续打卡天数 + 总打卡天数
     * Bug1 修复：不再用 error_count > 0 过滤，有记录就是完成
     */
    public static function calcCheckinStreak(int $userId, string $libraryUid): array
    {
        $cfg = self::getConfig();
        $resetTime = $cfg['reset_time'];
        $tenantId  = (int)(request()->tenantId ?? 0);

        $records = Db::name('tenant_exam_examination_history')
            ->where('tenant_id', $tenantId)
            ->where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->where('submit_time', '>', 0) // 仅完整提交才算打卡（进行中/补卡未答题不命中）
            ->field('create_time')
            ->order('create_time', 'desc')
            ->select()
            ->toArray();

        if (empty($records)) {
            return ['streak' => 0, 'total' => 0];
        }

        $completedDays = [];
        foreach ($records as $r) {
            $ts = is_numeric($r['create_time']) && strlen((string)$r['create_time']) >= 13
                ? (int)($r['create_time'] / 1000)
                : (int)$r['create_time'];
            $completedDays[self::dayKey($ts, $resetTime)] = true;
        }
        $total = count($completedDays);

        // 从今天倒推连续业务日
        $streak = 0;
        [$todayStart] = self::getDayBounds(time(), $resetTime);
        $cursorKey = self::dayKey($todayStart, $resetTime);
        while (isset($completedDays[$cursorKey])) {
            $streak++;
            [$prevStart] = self::getDayBounds($todayStart - 86400, $resetTime);
            $cursorKey = self::dayKey($prevStart, $resetTime);
            $todayStart = $prevStart;
        }

        return ['streak' => $streak, 'total' => $total];
    }

    /**
     * 打卡统计（日历 + 汇总）
     */
    public static function getCheckinStats(int $userId, string $libraryUid, string $yearMonth): array
    {
        // Db::name() 不走 BaseModel 的 tenantId 全局范围，而 library_uid 由客户端传入；
        // 本方法内的原生查询必须自带租户条件，否则可越库读到其它租户的打卡人数与排行榜身份。
        $tenantId = (int)(request()->tenantId ?? 0);

        $startTs = strtotime($yearMonth . '-01 00:00:00');
        $endTs   = strtotime(date('Y-m-t', $startTs) . ' 23:59:59', $startTs);
        $startMs = $startTs * 1000;
        $endMs   = $endTs * 1000;

        $records = Db::name('tenant_exam_examination_history')
            ->where('tenant_id', $tenantId)
            ->where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->whereBetween('create_time', [$startMs, $endMs])
            ->where('submit_time', '>', 0) // 仅完整提交才算打卡，进行中记录（含补卡未答完）不点亮日历
            ->whereNull('delete_time')
            ->field('create_time, user_score, correct_count, error_count')
            ->order('create_time', 'desc')
            ->select()
            ->toArray();

        $calendarMap = [];
        foreach ($records as $r) {
            $ts = is_numeric($r['create_time']) && strlen((string)$r['create_time']) >= 13
                ? (int)($r['create_time'] / 1000)
                : (int)$r['create_time'];
            $day = date('Y-m-d', $ts);
            if (!isset($calendarMap[$day]) || $calendarMap[$day]['score'] < $r['user_score']) {
                $calendarMap[$day] = [
                    'score'   => (float)$r['user_score'],
                    'correct' => (int)$r['correct_count'],
                    'error'   => (int)$r['error_count'],
                ];
            }
        }

        $totalRecords = count($records);
        $totalCorrect = array_sum(array_column($records, 'correct_count'));
        $totalErrors  = array_sum(array_column($records, 'error_count'));
        $accuracy = ($totalCorrect + $totalErrors) > 0
            ? round($totalCorrect / ($totalCorrect + $totalErrors) * 100, 1)
            : 0;

        $streakData = self::calcCheckinStreak($userId, $libraryUid);

        // 总数据（不限月份）
        $allStats = Db::name('tenant_exam_examination_history')
            ->where('tenant_id', $tenantId)
            ->where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->where('submit_time', '>', 0) // 进行中记录不计入练习次数/正确率
            ->whereNull('delete_time')
            ->field('COUNT(*) as cnt, SUM(correct_count) as corr, SUM(error_count) as err, SUM(total_count) as total_q')
            ->find();
        $totalPracticeTimes = (int)($allStats['cnt'] ?? 0);
        $totalCorrectAll    = (int)($allStats['corr'] ?? 0);
        $totalErrorsAll     = (int)($allStats['err'] ?? 0);
        $totalQuestions     = (int)($allStats['total_q'] ?? 0);
        $overallAccuracy = ($totalCorrectAll + $totalErrorsAll) > 0
            ? round($totalCorrectAll / ($totalCorrectAll + $totalErrorsAll) * 100, 1)
            : 0;

        // 最近练习（最近 10 条提交记录）
        $recentRaw = Db::name('tenant_exam_examination_history')
            ->where('tenant_id', $tenantId)
            ->where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->whereNull('delete_time')
            ->field('uid, create_time, correct_count, error_count, practice_duration, total_count, accuracy_rate, title')
            ->order('create_time', 'desc')
            ->limit(10)
            ->select()
            ->toArray();
        $recentRecords = [];
        foreach ($recentRaw as $r) {
            $ts = is_numeric($r['create_time']) && strlen((string)$r['create_time']) >= 13
                ? (int)($r['create_time'] / 1000)
                : (int)$r['create_time'];
            $recentRecords[] = [
                'uid'        => (string)($r['uid'] ?? ''),
                'date_str'   => date('Y-m-d', $ts),
                'day_label'  => self::dayLabel($ts),
                'week_label' => (int)date('N', $ts) % 7, // 0=周日~6=周六，与前端 weekLabels 下标对齐
                'title'      => (string)($r['title'] ?? ''),
                'question_count' => (int)($r['total_count'] ?? $r['correct_count'] + $r['error_count']),
                'correct'    => (int)$r['correct_count'],
                'error'      => (int)$r['error_count'],
                'accuracy'   => (float)($r['accuracy_rate'] ?? 0),
                'duration'   => (int)($r['practice_duration'] ?? 0),
            ];
        }

        // 当月该题库已有多少用户打卡（与日历同区间：自然月）
        $monthUserCount = (int)Db::name('tenant_exam_examination_history')
            ->where('tenant_id', $tenantId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->whereBetween('create_time', [$startMs, $endMs])
            ->where('submit_time', '>', 0) // 仅完整提交才算成功打卡
            ->whereNull('delete_time')
            ->group('user_uid')
            ->count();

        // 今日该用户是否已完成打卡（提交过 = 已完成；"仅生成题未提交"不算完成）
        $todayCompleted = self::isCompletedToday($userId, $libraryUid);

        // 排行榜 Top3 — 最近30天，先按打卡天数 DESC，同天数按做题数 DESC
        $leaderboardSince = (time() - 30 * 86400) * 1000;
        $leaderboardRaw = Db::name('tenant_exam_examination_history')
            ->alias('h')
            ->leftJoin('user u', 'u.id = h.user_uid')
            ->where('h.tenant_id', $tenantId)
            ->where('h.questions_type', self::QUESTIONS_TYPE)
            ->where('h.library_uid', $libraryUid)
            ->whereNull('h.delete_time')
            ->where('h.submit_time', '>', 0) // 仅完整提交计入打卡天数
            ->where('h.create_time', '>=', $leaderboardSince)
            ->fieldRaw("h.user_uid, u.nickname, u.avatar,
                        SUM(h.total_count) AS total_questions,
                        COUNT(DISTINCT FROM_UNIXTIME(FLOOR(h.create_time/1000), '%Y-%m-%d')) AS checkin_days")
            ->group('h.user_uid, u.nickname, u.avatar')
            ->order('checkin_days', 'DESC')
            ->order('total_questions', 'DESC')
            ->limit(3)
            ->select()
            ->toArray();

        $leaderboard = [];
        foreach ($leaderboardRaw as $idx => $lb) {
            $leaderboard[] = [
                'rank'            => $idx + 1,
                'user_uid'        => $lb['user_uid'],
                'nickname'        => (string)($lb['nickname'] ?? ''),
                'avatar'          => !empty($lb['avatar']) ? FileService::getFileUrl((string)$lb['avatar']) : '',
                'checkin_days'    => (int)$lb['checkin_days'],
                'total_questions' => (int)$lb['total_questions'],
            ];
        }

        return [
            'year_month'      => $yearMonth,
            'days_in_month'   => (int)date('t', $startTs),
            'calendar'        => $calendarMap,
            'total_records'   => $totalRecords,
            'total_correct'   => $totalCorrect,
            'total_errors'    => $totalErrors,
            'accuracy'        => $accuracy,
            'streak_days'     => $streakData['streak'],
            'total_checkin'   => $streakData['total'],
            // 总数据（不限月份，Hero 用）
            'total_practice_times' => $totalPracticeTimes,
            'total_questions'      => $totalQuestions,
            'overall_accuracy'     => $overallAccuracy,
            // 打卡氛围数据（按月统计，随 year_month 参数变化）
            'month_user_count'       => $monthUserCount,
            // 今日该用户是否已完成打卡（前端据此把"开始练习"改成"你已答题"并拦截重复进入）
            'today_completed'      => $todayCompleted,
            // 最近练习
            'recent_records'   => $recentRecords,
            'leaderboard'      => $leaderboard,
        ];
    }

    /**
     * 友好的日期标签（今天/昨天/MM-DD）
     */
    private static function dayLabel(int $ts): string
    {
        $today = date('Y-m-d');
        $d = date('Y-m-d', $ts);
        if ($d === $today) return '今天';
        if ($d === date('Y-m-d', strtotime('-1 day'))) return '昨天';
        return date('m-d', $ts);
    }

    /**
     * 处理提交（包装 ExaminationLogic::submitExamination + 打卡 + 积分）
     * @param int $recordId 生成题目时预插的 history 记录 id，submitExamination 若能找到则走 UPDATE
     */
    public static function handleSubmit(int $userId, string $libraryUid, array $answers, int $submitTime = 0, int $recordId = 0, int $answerRevealed = 0): array
    {
        // 记录级校验：record_id 必须归属当前用户 + 本题库 + 每日一练，且未完成（防重复提交/异常提交）
        $record = null;
        if ($recordId > 0) {
            $record = TenantExamExaminationHistory::find($recordId);
            if (!$record
                || (int)$record->user_uid !== $userId
                || (string)$record->library_uid !== $libraryUid
                || (int)$record->questions_type !== self::QUESTIONS_TYPE) {
                self::setError('答题记录不存在或无权提交');
                return [];
            }
            if ((int)$record->submit_time > 0) {
                self::setError('该练习已完成，不可重复提交');
                return [];
            }
        }

        // 补卡提交：目标业务日≠今日，不受"今日已完成"限制
        $isMakeUp = $record && (int)($record->is_make_up ?? 0) === 1;

        // Bug3 修复：前置检查——已经完整提交过就不允许再提交（仅当日练习）
        if (!$isMakeUp && self::isCompletedToday($userId, $libraryUid)) {
            self::setError('今日每日一练已完成，不可重复提交');
            return [];
        }

        $user = \app\common\model\user\User::find($userId);
        if (!$user) {
            self::setError('用户不存在');
            return [];
        }

        $submitData = [
            'uid'            => $libraryUid,
            'user_uid'       => $userId,
            'questions_type' => self::QUESTIONS_TYPE,
            'options'        => $answers,
            'submit_time'    => $submitTime,
            'is_rand'        => 1,
            'record_id'      => $recordId, // 传给 submitExamination，有则 UPDATE 进行中记录
            'answer_revealed' => $answerRevealed === 1 ? 1 : 0,
        ];

        $result = ExaminationLogic::submitExamination($submitData);
        if (empty($result)) {
            self::setError(ExaminationLogic::getError() ?: '提交失败');
            return [];
        }

        // Bug3 修复：不再删除今日 Redis 缓存，防止绕过"已完成"判定后重拉题
        // （generateTodayQuestions 前置检查 isCompletedToday 已挡住，缓存保留能让用户继续查题）

        // 清理答题进度（已提交）；补卡记录与今日无关，不清理今日进度
        if (!$isMakeUp) {
            TenantUserExamProgress::where('user_id', $userId)
                ->where('library_uid', $libraryUid)
                ->where('questions_type', self::QUESTIONS_TYPE)
                ->delete();
        }

        // 打卡成功 → 加积分（补卡走独立的"补卡积分"配置，默认 0 即不赠送）
        // 看答案提交同样发放打卡奖励，但与交卷奖励共用当日答题积分上限
        $cfg = self::getConfig();
        $integralReward = $isMakeUp ? (int)$cfg['makeup_integral'] : (int)$cfg['integral_reward'];

        $capResult = [
            'daily_integral_limit' => 0,
            'today_integral'       => 0,
            'awarded_integral'     => 0,
            'remaining_integral'   => 0,
        ];
        if ($integralReward > 0) {
            $capResult = IntegralLogic::addExamIntegralWithDailyCap(
                $userId,
                $integralReward,
                $isMakeUp ? '每日一练补卡奖励' : '每日一练打卡奖励'
            );
        }

        $result['integral_reward'] = $capResult['awarded_integral'];
        $result['daily_integral_limit'] = $capResult['daily_integral_limit'];
        $result['today_integral'] = $capResult['today_integral'];
        $result['remaining_integral'] = $capResult['remaining_integral'];

        // 交卷提示里只含答题积分，打卡奖励单独补一句，避免用户以为奖励没到账
        if ($capResult['awarded_integral'] > 0) {
            $label = $isMakeUp ? '补卡奖励' : '今日打卡奖励';
            $result['msg'] = ($result['msg'] ?? '') . "\n" . $label . '积分+' . $capResult['awarded_integral'] . '（与答题积分共用每日上限）。';
        } elseif ($integralReward > 0 && $capResult['daily_integral_limit'] > 0) {
            $result['msg'] = ($result['msg'] ?? '') . "\n今日答题积分已达每日上限，打卡奖励未重复发放。";
        }

        // 返回打卡/连续天数
        $streakData = self::calcCheckinStreak($userId, $libraryUid);
        $result['is_checked_in'] = true;
        $result['is_make_up']    = $isMakeUp ? 1 : 0;
        $result['streak_days']   = $streakData['streak'];
        $result['total_days']    = $streakData['total'];

        return $result;
    }

    /**
     * 补卡：点击补卡 → 独立选题 → 预插"进行中"补卡记录 → 返回题目+record_id，
     * 用户完成答题提交（handleSubmit）后才真正记录打卡状态；补卡不给积分。
     * 防重复：目标业务日已有完整提交记录（submit_time>0）直接报错；
     *         已有"进行中"记录则复用该记录 + 补卡缓存题目，继续答题即可。
     */
    public static function makeUp(int $userId, string $libraryUid, string $dateStr): array
    {
        // 1. 日期格式校验
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
            self::setError('日期格式错误');
            return [];
        }

        $cfg = self::getConfig(0, $userId);
        // 补卡最多回溯 7 天（含今天之前）
        $maxBackDays = 7;
        [$todayStart] = self::getDayBounds(0, $cfg['reset_time']);
        $dateTs = strtotime($dateStr);
        if ($dateTs >= $todayStart) {
            self::setError('不能补卡今天或未来');
            return [];
        }
        $diffDays = floor(($todayStart - $dateTs) / 86400);
        if ($diffDays > $maxBackDays) {
            self::setError("只能补卡最近 {$maxBackDays} 天内的打卡");
            return [];
        }

        // 2. 目标业务日边界（reset_time 口径）
        //    resetTime=08:00 时，补卡 10-03 → 业务日边界应是 [10-03 08:00, 10-04 08:00)
        [$rh, $rm] = explode(':', $cfg['reset_time'] ?: '00:00');
        $rh = str_pad((int)$rh, 2, '0', STR_PAD_LEFT);
        $rm = str_pad((int)$rm, 2, '0', STR_PAD_LEFT);
        $bs = strtotime("{$dateStr} {$rh}:{$rm}:00");
        $be = $bs + 86400;

        // 3. 防重复：该业务日是否已有记录
        $existing = TenantExamExaminationHistory::where('user_uid', $userId)
            ->where('questions_type', self::QUESTIONS_TYPE)
            ->where('library_uid', $libraryUid)
            ->whereBetween('create_time', [$bs * 1000, $be * 1000])
            ->find();
        if ($existing && (int)$existing->submit_time > 0) {
            self::setError('那天已经打过卡了');
            return [];
        }

        // 4. 独立选题（与今日套题互不影响）；"进行中"记录复用时优先读补卡缓存
        $cacheKey = self::CACHE_QUESTION_KEY . ':makeup:v2:' . $libraryUid . ':' . $dateStr . ':' . $cfg['question_cnt'] . ':' . $cfg['strategy'];
        $questions = Cache::get($cacheKey);
        if (!is_array($questions) || empty($questions)) {
            $questions = self::buildQuestionSet($userId, $libraryUid, $cfg);
            if (empty($questions)) {
                self::setError('题库暂无可用题目，无法补卡');
                return [];
            }
            Cache::set($cacheKey, $questions, $maxBackDays * 86400);
        }

        // 5. 预插/复用"进行中"补卡记录（is_make_up=1、create_time 落目标业务日，提交后即打卡记录）
        $recordId = self::ensureTodayRecord($userId, $libraryUid, count($questions), $bs);

        return [
            'record_id'      => $recordId,
            'questions'      => $questions,
            'question_cnt'   => count($questions),
            'make_up_date'   => $dateStr,
            'library_uid'    => $libraryUid,
            'questions_type' => self::QUESTIONS_TYPE,
            'is_make_up'     => true,
        ];
    }
}
