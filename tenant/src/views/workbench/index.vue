<template>
    <div class="workbench">
        <div class="lg:flex">
            <el-card class="!border-none mb-4 lg:mr-4 lg:w-[350px]" shadow="never">
                <template #header>
                    <span class="card-title">版本信息</span>
                </template>
                <div>
                    <div class="flex leading-9">
                        <div class="w-20">平台名称</div>
                        <span>{{ workbenchData.version.name }}</span>
                    </div>
                    <div class="flex leading-9">
                        <div class="w-20">当前版本</div>
                        <span>{{ workbenchData.version.version }}</span>
                    </div>
                    <div class="flex leading-9">
                        <div class="w-20">技术栈</div>
                        <span>{{ workbenchData.version.based }}</span>
                    </div>
                </div>
            </el-card>
            <el-card class="!border-none mb-4 flex-1" shadow="never">
                <template #header>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="card-title">今日数据</span>
                            <span class="text-tx-secondary text-xs ml-4">
                                更新时间：{{ workbenchData.today.time }}
                            </span>
                        </div>
                        <el-button text :loading="loading" @click="getData">刷新</el-button>
                    </div>
                </template>

                <div class="flex flex-wrap">
                    <div v-for="stat in todayStats" :key="stat.label" class="w-1/2 md:w-1/4">
                        <div class="leading-10">{{ stat.label }}</div>
                        <div class="text-6xl">{{ stat.value }}</div>
                        <div class="text-tx-secondary text-xs">{{ stat.sublabel }}</div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t flex flex-wrap text-sm gap-x-6 gap-y-2">
                    <span>知识点总数：<b>{{ workbenchData.today.total_knowledge }}</b></span>
                    <span>已掌握知识点：<b>{{ workbenchData.today.total_mastered }}</b></span>
                </div>
            </el-card>
        </div>
        <div class="function mb-4">
            <el-card class="flex-1 !border-none" shadow="never">
                <template #header>
                    <span>常用功能</span>
                </template>
                <div class="flex flex-wrap">
                    <div
                        v-for="(item, idx) in menuItems"
                        class="md:w-[12.5%] w-1/4 flex flex-col items-center"
                        :key="item.page || item.url"
                    >
                        <router-link :to="item.path" class="mb-3 flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-medium"
                                :style="{ background: menuColors[idx % menuColors.length] }"
                            >
                                {{ item.name.slice(0, 2) }}
                            </div>
                            <div class="mt-2">{{ item.name }}</div>
                        </router-link>
                    </div>
                </div>
            </el-card>
        </div>
        <div class="lg:flex gap-4">
            <el-card class="!border-none mb-4 lg:mb-0 w-full lg:w-2/3" shadow="never">
                <template #header>
                    <span>近15日答题人数趋势</span>
                </template>
                <div>
                    <vCharts style="height: 350px" :option="visitorOption" :autoresize="true" />
                </div>
            </el-card>
            <div class="w-full lg:w-1/3 flex flex-col gap-4">
                <el-card class="!border-none flex-1" shadow="never">
                    <template #header>
                        <div class="flex items-center justify-between">
                            <span>🔥 连续打卡 TOP10</span>
                            <router-link
                                v-if="rankingPath"
                                :to="rankingPath"
                                class="text-primary text-xs no-underline"
                            >查看排行榜</router-link>
                            <span v-else class="text-tx-secondary text-xs">每日一练</span>
                        </div>
                    </template>
                    <div>
                        <div
                            v-if="streakRanking.length === 0"
                            class="py-12 text-center text-tx-secondary text-sm"
                        >
                            今日暂无打卡记录
                        </div>
                        <div v-else class="streak-list">
                            <div
                                v-for="(item, idx) in streakRanking"
                                :key="item.user_uid"
                                class="streak-item flex items-center py-2"
                            >
                                <div
                                    class="streak-rank w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mr-3 flex-shrink-0"
                                    :class="{
                                        'bg-yellow-400 text-white': idx === 0,
                                        'bg-gray-300 text-white': idx === 1,
                                        'bg-orange-300 text-white': idx === 2,
                                        'bg-gray-100 text-gray-500': idx >= 3
                                    }"
                                >{{ idx + 1 }}</div>
                                <el-avatar
                                    :size="32"
                                    :src="item.avatar || undefined"
                                    class="mr-3 flex-shrink-0"
                                >{{ (item.nickname || '匿').slice(0, 1) }}</el-avatar>
                                <div class="flex-1 min-w-0">
                                    <div class="truncate text-sm">{{ item.nickname || '匿名用户' }}</div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="text-orange-500 font-bold">{{ item.streak }}</span>
                                    <span class="text-tx-secondary text-xs ml-1">天</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </el-card>
                <el-card class="!border-none" shadow="never">
                    <template #header>
                        <span>知识点掌握分布</span>
                    </template>
                    <div>
                        <vCharts style="height: 240px" :option="masteryOption" :autoresize="true" />
                    </div>
                </el-card>
            </div>
        </div>
    </div>
</template>

<script lang="ts" setup name="workbench">
import vCharts from 'vue-echarts'
import { useRouter } from 'vue-router'

import { getWorkbench } from '@/api/app'
import { MenuEnum } from '@/enums/appEnums'
import useSettingStore from '@/stores/modules/setting'

interface StreakItem {
    user_uid: number | string
    streak: number
    nickname?: string
    avatar?: string
}

interface MenuItem {
    name: string
    page?: string
    url: string
}

const settingStore = useSettingStore()
const router = useRouter()

const menuColors = ['#409eff', '#67c23a', '#e6a23c', '#f56c6c', '#909399', '#b37feb']

const loading = ref(false)
const version = ref<Record<string, any>>({ name: '', version: '', based: '' })
const today = ref<Record<string, any>>({})
const menu = ref<MenuItem[]>([])
const streakRanking = ref<StreakItem[]>([])
const mastery = ref<Record<string, any>>({ total: 0, list: [] })

// 趋势图数据源（仅存原始数据，图表配置由 computed 派生）
const visitorDates = ref<string[]>([])
const visitorCounts = ref<number[]>([])

// 今日数据四宫格，与后端 today 字段一一对应
const todayStats = computed(() => [
    { label: '今日答题数', value: today.value.today_exam_count, sublabel: `累计：${today.value.total_exam_count ?? 0}` },
    { label: '今日练习时长(分)', value: today.value.today_duration, sublabel: `题库：${today.value.total_library ?? 0}` },
    { label: '今日复习完成', value: today.value.today_review_done, sublabel: `试题：${today.value.total_question ?? 0}` },
    { label: '今日新增用户', value: today.value.today_new_user, sublabel: `累计：${today.value.total_users ?? 0}` }
])

// 已注册的菜单页路由（含 perms），只算一次，供常用功能与排行榜入口复用
const menuRoutes = computed(() => router.getRoutes().filter((r) => r.meta?.type === MenuEnum.MENU))

// 常用功能跳转路径：后端返回的 url 是写死的，可能与动态菜单实际注册的路径不一致导致 404
// 优先按页面标识/perms 解析真实路径；解析不到回退 url；两者都不可用（无权限/未注册）则隐藏入口
const resolveMenuPath = (item: MenuItem) => {
    if (item.page) {
        const route =
            menuRoutes.value.find((r) => r.path.includes(item.page!)) ||
            menuRoutes.value.find((r) => r.meta?.perms?.startsWith(`${item.page}/`))
        if (route) return route.path
        return ''
    }
    return menuRoutes.value.some((r) => r.path === item.url) ? item.url : ''
}

const menuItems = computed(() =>
    menu.value.map((item) => ({ ...item, path: resolveMenuPath(item) })).filter((item) => !!item.path)
)

// 排行榜入口（打卡卡片右上角跳转，未授权时隐藏）
const rankingPath = computed(
    () => resolveMenuPath({ name: '排行榜', page: 'tenant_exam_ranking_total', url: '' }) ||
        resolveMenuPath({ name: '排行榜', url: '/exam/tenant_exam_ranking_total' })
)

// 主题色变化时图表配置自动重建，无需手工 clear/setOption
const visitorOption = computed(() => ({
    xAxis: { type: 'category', data: visitorDates.value },
    yAxis: { type: 'value', minInterval: 1 },
    legend: { data: ['答题人数'] },
    tooltip: { trigger: 'axis' },
    series: [
        {
            name: '答题人数',
            data: visitorCounts.value,
            type: 'line',
            smooth: true,
            color: settingStore.theme,
            lineStyle: { color: settingStore.theme, width: 2 },
            areaStyle: {
                color: {
                    type: 'linear',
                    x: 0,
                    y: 0,
                    x2: 0,
                    y2: 1,
                    colorStops: [
                        { offset: 0, color: settingStore.theme },
                        { offset: 1, color: settingStore.theme }
                    ]
                },
                opacity: 0.1
            }
        }
    ]
}))

const masteryColors = ['#67c23a', '#e6a23c', '#c0c4cc']
const masteryOption = computed(() => ({
    tooltip: { trigger: 'item' },
    legend: { bottom: 0 },
    series: [
        {
            type: 'pie',
            radius: ['58%', '80%'],
            center: ['50%', '44%'],
            avoidLabelOverlap: true,
            itemStyle: { borderRadius: 6, borderColor: '#fff', borderWidth: 2 },
            label: { show: false },
            data: (mastery.value.list || []).map((item: any, idx: number) => ({
                ...item,
                itemStyle: { color: masteryColors[idx % masteryColors.length] }
            }))
        }
    ],
    graphic: [
        {
            type: 'text',
            left: 'center',
            top: '38%',
            style: {
                text: `${mastery.value.total ?? 0}\n知识点总数`,
                textAlign: 'center',
                fontSize: 13,
                fontWeight: 'bold',
                lineHeight: 22,
                fill: settingStore.theme
            }
        }
    ]
}))

const getData = async () => {
    loading.value = true
    try {
        const res: any = await getWorkbench()
        version.value = res.version ?? {}
        today.value = res.today ?? {}
        menu.value = res.menu ?? []
        streakRanking.value = res.streak_ranking ?? []
        mastery.value = res.mastery ?? { total: 0, list: [] }

        // 近15日答题人数趋势：后端已按时间升序（15天前→今天）返回，直接使用
        // 注意不可再 reverse，否则 X 轴会变成今天在最左、15天前在最右（platform 端后端是降序才需 reverse，勿混用）
        visitorDates.value = res.visitor?.date ?? []
        visitorCounts.value = res.visitor?.list?.[0]?.data ?? []
    } finally {
        loading.value = false
    }
}

// 保持模板中 workbenchData.x 引用不变（版本/今日数据卡片）
const workbenchData = computed(() => ({
    version: version.value,
    today: today.value
}))

onMounted(() => {
    getData()
})
</script>

<style lang="scss" scoped></style>
