<?php
declare(strict_types=1);

namespace app\common\logic;

use think\facade\Db;

/**
 * 租户通知开关服务
 *
 * 消息通知统一开关表：la_tenant_exam_other_settings.notification_switches (JSON)
 * 结构：{ scene_key: { name: string, enabled: bool } }
 *
 * 所有业务通知（站内信/写 UserMessage）发送前必须调本服务检查开关。
 * 微信订阅消息（Command 扫 → 微信推送）是用户主动授权通道，不受本开关控制。
 */
class NotificationSwitchesService
{
    /**
     * 场景注册表（前端 Tab 下拉 + 后端校验统一来源）
     *
     * @var array<string, array{name: string, group: string, default_enabled: bool}>
     */
    public const SCENES = [
        'login_welcome'         => ['name' => '登录欢迎消息',         'group' => '账户',     'default_enabled' => true],
        'integral_change'       => ['name' => '积分变动通知',         'group' => '积分',     'default_enabled' => true],
        'comment_interaction'   => ['name' => '评论互动（回复/点赞/赞赏）', 'group' => '互动', 'default_enabled' => true],
        'payment_success'       => ['name' => '支付成功（充值/会员）',  'group' => '支付',     'default_enabled' => true],
        'refund_success'        => ['name' => '退款到账通知',         'group' => '支付',     'default_enabled' => true],
        'vip_activation'        => ['name' => '会员开通（积分/激活码）', 'group' => '会员',   'default_enabled' => true],
        'vip_expire_remind'     => ['name' => '会员到期提醒',         'group' => '会员',     'default_enabled' => true],
        'admin_audit'           => ['name' => '评论/纠错审核结果',     'group' => '审核',     'default_enabled' => true],
        'admin_adjust'          => ['name' => '管理员积分/余额调整',   'group' => '管理操作', 'default_enabled' => true],
        'countdown_offline'     => ['name' => '关注的倒计时下架',     'group' => '关注',     'default_enabled' => true],
        'daily_review_expired'  => ['name' => '每日复习任务过期',     'group' => '学习',     'default_enabled' => true],
        'daily_review_remind'   => ['name' => '每日复习定时提醒',     'group' => '学习',     'default_enabled' => true],
        'knowledge_new_content' => ['name' => '新知识点推荐',         'group' => '学习',     'default_enabled' => true],
        'weekly_summary'        => ['name' => '每周学习周报',         'group' => '学习',     'default_enabled' => true],
        'version_update'        => ['name' => '版本更新通知',         'group' => '产品',     'default_enabled' => true],
        'wechat_subscribe_sync' => ['name' => '微信订阅消息同步站内信', 'group' => '产品',   'default_enabled' => true],
    ];

    /**
     * 批量缓存
     * @var array
     */
    private static array $cache = [];

    /**
     * 读取租户通知开关（带全量默认值兜底）
     *
     * @param int $tenantId
     * @return array<string, array{name: string, enabled: bool}>
     */
    public static function getSwitches(int $tenantId): array
    {
        if (isset(self::$cache[$tenantId])) {
            return self::$cache[$tenantId];
        }

        $row = Db::name('tenant_exam_other_settings')
            ->where('tenant_id', $tenantId)
            ->find();

        $rawSwitches = [];
        if ($row && !empty($row['notification_switches'])) {
            $decoded = json_decode($row['notification_switches'], true);
            if (is_array($decoded)) {
                $rawSwitches = $decoded;
            }
        }

        $result = [];
        foreach (self::SCENES as $key => $meta) {
            $result[$key] = [
                'name'    => $meta['name'],
                'group'   => $meta['group'],
                'enabled' => (bool)($rawSwitches[$key]['enabled'] ?? $meta['default_enabled']),
            ];
        }

        self::$cache[$tenantId] = $result;
        return $result;
    }

    /**
     * 检查指定场景是否开启
     *
     * @param int    $tenantId
     * @param string $sceneKey 见 self::SCENES 的 key
     * @return bool
     */
    public static function isEnabled(int $tenantId, string $sceneKey): bool
    {
        // 未注册的场景默认允许（兼容未来新增）
        if (!isset(self::SCENES[$sceneKey])) {
            return true;
        }
        $switches = self::getSwitches($tenantId);
        return (bool)($switches[$sceneKey]['enabled'] ?? self::SCENES[$sceneKey]['default_enabled']);
    }

    /**
     * 写租户通知开关（后端保存配置时调用）
     * tenantId 来自请求上下文（tenantapi 中间件注入）
     *
     * @param int   $tenantId
     * @param array $switches 前端传来的 { scene_key: { enabled: bool } }
     * @return bool
     */
    public static function saveSwitches(int $tenantId, array $switches): bool
    {
        // 合并前端值 + 保留全量场景
        $merged = [];
        foreach (self::SCENES as $key => $meta) {
            $merged[$key] = [
                'name'    => $meta['name'],
                'enabled' => (bool)($switches[$key]['enabled'] ?? $meta['default_enabled']),
            ];
        }

        $affected = Db::name('tenant_exam_other_settings')
            ->where('tenant_id', $tenantId)
            ->update([
                'notification_switches' => json_encode($merged, JSON_UNESCAPED_UNICODE),
            ]);

        // 清理缓存
        unset(self::$cache[$tenantId]);
        return $affected !== false;
    }
}
