<?php

namespace app\tenantapi\logic;

use app\common\logic\BaseLogic;
use app\common\model\exam\TenantExamExaminationHistory;
use app\common\model\exam\TenantExamKnowledge;
use app\common\model\exam\TenantExamLibrary;
use app\common\model\exam\TenantExamQuestion;
use app\common\model\exam\TenantExamRecord;
use app\common\model\exam\TenantExamReviewConfig;
use app\common\model\exam\TenantExamReviewTask;
use app\common\model\exam\TenantExamUserKnowledgeDailyStat;
use app\common\model\exam\TenantExamUserKnowledgeRecord;
use app\common\model\user\User;
use app\common\service\ConfigService;
use app\common\service\FileService;
use think\facade\Db;


/**
 * 工作台
 * Class WorkbenchLogic
 * @package app\tenantapi\logic
 */
class WorkbenchLogic extends BaseLogic
{
    /**
     * @notes 工作套
     * @param $adminInfo
     * @return array
     * @author 段誉
     * @date 2021/12/29 15:58
     */
    public static function index()
    {
        return [
            'version' => self::versionInfo(),
            'today'   => self::today(),
            'menu'    => self::menu(),
            'visitor' => self::visitor(),
            'mastery' => self::mastery(),
            'streak_ranking' => self::dailyStreakRanking(),
        ];
    }


    /**
     * @notes 常用功能
     * @return array[]
     * @author 段誉
     * @date 2021-12-29 16:40
     */
    public static function menu(): array
    {
        // page 为页面标识（对应 views/exam/<page> 及菜单 perms 前缀），前端据此解析真实路由，避免 url 与动态菜单路径不一致导致 404
        return [
            ['name' => '题库管理',   'page' => 'tenant_exam_library',        'url' => '/exam/tenant_exam_library'],
            ['name' => '知识点列表', 'page' => 'tenant_exam_knowledge',      'url' => '/exam/library/tenant_exam_knowledge'],
            ['name' => '章节管理',   'page' => 'tenant_exam_chapter',        'url' => '/exam/tenant_exam_chapter'],
            ['name' => '复习配置',   'page' => 'tenant_exam_review_config',  'url' => '/exam/tenant_exam_review_config'],
            ['name' => '排行榜',     'page' => 'tenant_exam_ranking_total',  'url' => '/exam/tenant_exam_ranking_total'],
            ['name' => '答题记录',   'page' => 'tenant_exam_record',         'url' => '/exam/tenant_exam_record'],
        ];
    }


    /**
     * @notes 版本信息
     * @return array
     * @author 段誉
     * @date 2021/12/29 16:08
     */
    public static function versionInfo(): array
    {
        return [
            'version' => config('project.version'),
            'website' => config('project.website.url'),
            'name' => ConfigService::get('tenant', 'name'),
            'based' => 'vue3.x、ElementUI、MySQL',
            'channel' => [
                'website' => '',
                'gitee' => '',
            ]
        ];
    }


    /**
     * @notes 今日数据
     * @return int[]
     * @author 段誉
     * @date 2021/12/29 16:15
     */
    public static function today(): array
    {
        $todayStart = strtotime('today');
        $todayEnd   = strtotime('tomorrow');

        // 今日答题数
        $todayExamCount = TenantExamRecord::whereBetween('create_time', [$todayStart, $todayEnd])->count();
        // 总答题数
        $totalExamCount = TenantExamRecord::count();

        // 今日练习时长（秒转分钟）
        $todayDuration = TenantExamUserKnowledgeDailyStat::whereBetween('stat_date', [$todayStart, $todayEnd])->sum('study_duration');
        $todayDuration = round($todayDuration / 60);

        // 今日复习完成数
        $todayReviewDone = TenantExamReviewTask::whereBetween('review_time', [$todayStart, $todayEnd])
            ->where('status', 1)
            ->count();

        // 今日新增用户
        $todayNewUser = User::where('create_time', '>=', $todayStart)->count();
        $totalUsers   = User::count();

        // 题库/试题/知识点/已掌握 总量
        $totalLibrary    = TenantExamLibrary::count();
        $totalQuestion   = TenantExamQuestion::count();
        $totalKnowledge  = TenantExamKnowledge::count();
        // 已掌握：review_level >= 默认配置 mastered_rounds(5)
        $defaultConfig   = TenantExamReviewConfig::where('is_default', 1)->find();
        $masteredRounds  = $defaultConfig ? (int)$defaultConfig->mastered_rounds : 5;
        $totalMastered   = TenantExamUserKnowledgeRecord::where('review_level', '>=', $masteredRounds)->count();

        return [
            'time'               => date('Y-m-d H:i:s'),
            'today_exam_count'   => $todayExamCount,
            'total_exam_count'   => $totalExamCount,
            'today_duration'     => $todayDuration,
            'total_library'      => $totalLibrary,
            'today_review_done'  => $todayReviewDone,
            'total_question'     => $totalQuestion,
            'today_new_user'     => $todayNewUser,
            'total_users'        => $totalUsers,
            'total_knowledge'    => $totalKnowledge,
            'total_mastered'     => $totalMastered,
        ];
    }


    /**
     * @notes 访问数
     * @return array
     * @author 段誉
     * @date 2021/12/29 16:57
     */
    public static function visitor(): array
    {
        // 15 天内每天独立答题用户数
        $records = TenantExamRecord::where('create_time', '>=', strtotime('-14 days'))
            ->fieldRaw("FROM_UNIXTIME(create_time, '%m-%d') AS day, COUNT(DISTINCT user_uid) AS cnt")
            ->group('day')
            ->select()
            ->toArray();

        $map = [];
        foreach ($records as $r) {
            $map[$r['day']] = (int)$r['cnt'];
        }

        $num  = [];
        $date = [];
        for ($i = 14; $i >= 0; $i--) {
            $d = date('m-d', strtotime("-{$i} days"));
            $date[] = $d;
            $num[]  = $map[$d] ?? 0;
        }

        return [
            'date' => $date,
            'list' => [['name' => '答题人数', 'data' => $num]],
        ];
    }
    public static function mastery(): array
    {
        // 总知识点数（当前租户）
        $totalKnowledge = TenantExamKnowledge::count();

        // 已掌握知识点：review_level >= 配置的 mastered_rounds
        $defaultConfig  = TenantExamReviewConfig::where('is_default', 1)->find();
        $masteredRounds = $defaultConfig ? (int)$defaultConfig->mastered_rounds : 5;

        // 学习中 / 已掌握 的用户-知识点记录（去重 knowledge_uid）
        $learningKnowledge = TenantExamUserKnowledgeRecord::where('review_level', '>', 0)
            ->column('knowledge_uid');
        $learningKnowledge = array_unique($learningKnowledge);
        $learningCount     = count($learningKnowledge);

        $masteredKnowledge = TenantExamUserKnowledgeRecord::where('review_level', '>=', $masteredRounds)
            ->column('knowledge_uid');
        $masteredKnowledge = array_unique($masteredKnowledge);
        $masteredCount     = count($masteredKnowledge);

        // 未学习 = 总 - 学习中
        $unlearnedCount = max(0, $totalKnowledge - $learningCount);

        return [
            'total'    => $totalKnowledge,
            'categories' => ['已掌握', '学习中', '未学习'],
            'list'     => [
                ['name' => '已掌握', 'value' => $masteredCount],
                ['name' => '学习中', 'value' => max(0, $learningCount - $masteredCount)],
                ['name' => '未学习', 'value' => $unlearnedCount],
            ],
        ];
    }

    /**
     * 连续打卡排行榜（每日一练）
     * 取今日已打卡的用户，按连续打卡天数倒序，TOP10
     */
    public static function dailyStreakRanking(): array
    {
        $QUESTIONS_TYPE_DAILY = 3;
        $todayMs    = strtotime('today') * 1000;
        $tomorrowMs = strtotime('tomorrow') * 1000;

        // 今日完成每日一练的用户
        $todayUsers = TenantExamExaminationHistory::where('questions_type', $QUESTIONS_TYPE_DAILY)
            ->whereBetween('create_time', [$todayMs, $tomorrowMs])
            ->whereNull('delete_time')
            ->group('user_uid')
            ->column('user_uid');

        if (empty($todayUsers)) {
            return [];
        }

        // 收集这些用户近 365 天的每日一练记录
        $oneYearAgoMs = strtotime('-365 days') * 1000;
        $allRecords = Db::name('tenant_exam_examination_history')
            ->where('tenant_id', (int)(request()->tenantId ?? 0))
            ->where('questions_type', $QUESTIONS_TYPE_DAILY)
            ->whereIn('user_uid', $todayUsers)
            ->where('create_time', '>=', $oneYearAgoMs)
            ->whereNull('delete_time')
            ->field('user_uid, create_time')
            ->select()
            ->toArray();

        // 按 user_uid 分组收集打卡日期（去重：同天多次提交只算一天）
        $userDates = [];
        foreach ($allRecords as $r) {
            $ts = is_numeric($r['create_time']) && strlen((string)$r['create_time']) >= 13
                ? (int)($r['create_time'] / 1000)
                : (int)$r['create_time'];
            $date = date('Y-m-d', $ts);
            $userDates[$r['user_uid']][$date] = true;
        }

        // 计算每个用户的连续打卡天数（从今天倒推）
        $today = date('Y-m-d');
        $ranking = [];
        foreach ($userDates as $uid => $dates) {
            $streak = 0;
            $cursor = $today;
            while (isset($dates[$cursor])) {
                $streak++;
                $cursor = date('Y-m-d', strtotime($cursor . ' -1 day'));
            }
            if ($streak > 0) {
                $ranking[] = ['user_uid' => $uid, 'streak' => $streak];
            }
        }

        // 按 streak 倒序取 TOP10
        usort($ranking, fn($a, $b) => $b['streak'] <=> $a['streak']);
        $top10 = array_slice($ranking, 0, 10);

        // 取用户信息（user_uid 存的是 user.id）
        $uids = array_column($top10, 'user_uid');
        $users = User::whereIn('id', $uids)->column('nickname,avatar', 'id');

        foreach ($top10 as &$item) {
            $uidInt = (int)$item['user_uid'];
            $item['nickname'] = $users[$uidInt]['nickname'] ?? '匿名用户';
            $item['avatar']   = $users[$uidInt]['avatar'] ?? '';
        }
        unset($item);

        return $top10;
    }

}