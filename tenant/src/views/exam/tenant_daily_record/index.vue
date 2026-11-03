<template>
    <div>
        <!-- Hero 统计卡片 -->
        <el-row :gutter="16" class="mb-4">
            <el-col :span="6">
                <el-card shadow="hover" class="stat-card">
                    <div class="stat-item">
                        <div class="stat-label">总打卡人次</div>
                        <div class="stat-value">{{ stats.total }}</div>
                    </div>
                </el-card>
            </el-col>
            <el-col :span="6">
                <el-card shadow="hover" class="stat-card">
                    <div class="stat-item">
                        <div class="stat-label">今日完成人数</div>
                        <div class="stat-value">{{ stats.todayCount }}</div>
                    </div>
                </el-card>
            </el-col>
            <el-col :span="6">
                <el-card shadow="hover" class="stat-card">
                    <div class="stat-item">
                        <div class="stat-label">补卡人次</div>
                        <div class="stat-value text-orange-500">{{ stats.makeUpCount }}</div>
                    </div>
                </el-card>
            </el-col>
            <el-col :span="6">
                <el-card shadow="hover" class="stat-card">
                    <div class="stat-item">
                        <div class="stat-label">平均正确率</div>
                        <div class="stat-value text-green-600">{{ stats.avgAccuracy }}%</div>
                    </div>
                </el-card>
            </el-col>
        </el-row>

        <el-card class="!border-none mb-4" shadow="never">
            <el-form class="mb-[-16px]" :model="queryParams" inline>
                <el-form-item label="题库" prop="library_uid">
                    <el-select style="width: 160px" v-model="queryParams.library_uid" clearable placeholder="全部">
                        <el-option v-for="(item, index) in libraryList" :key="index" :label="item.title" :value="item.uid" />
                    </el-select>
                </el-form-item>
                <el-form-item label="补卡状态" prop="is_make_up">
                    <el-select style="width: 120px" v-model="queryParams.is_make_up" clearable placeholder="全部">
                        <el-option label="真实打卡" :value="0" />
                        <el-option label="补卡" :value="1" />
                    </el-select>
                </el-form-item>
                <el-form-item label="提交时间" prop="submit_time">
                    <daterange-picker
                        v-model:startTime="queryParams.submit_start_time"
                        v-model:endTime="queryParams.submit_end_time"
                    />
                </el-form-item>
                <el-form-item label="用户" prop="user_uid">
                    <el-input class="w-[200px]" v-model="queryParams.user_uid" clearable placeholder="用户ID/昵称" />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>

        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <el-table :data="pager.lists" @selection-change="handleSelectionChange">
                <el-table-column type="selection" width="55" />
                <el-table-column label="ID" prop="id" width="70" />
                <el-table-column label="用户" min-width="160">
                    <template #default="{ row }">
                        <div class="flex items-center">
                            <el-avatar :size="24" :src="row.user_avatar" class="mr-2" />
                            <div>
                                <div>{{ row.user_nickname || '-' }}</div>
                                <div class="text-xs text-gray-400">SN: {{ row.user_sn || '-' }}</div>
                            </div>
                        </div>
                    </template>
                </el-table-column>
                <el-table-column label="题库" prop="library_title" min-width="140" show-overflow-tooltip />
                <el-table-column label="得分" width="120">
                    <template #default="{ row }">
                        <span :class="row.user_score >= 60 ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'">
                            {{ row.user_score }}<span class="text-gray-400 text-xs">/{{ row.paper_score }}</span>
                        </span>
                    </template>
                </el-table-column>
                <el-table-column label="正确/错误" width="110">
                    <template #default="{ row }">
                        <span class="text-green-600">{{ row.correct_count ?? 0 }}</span>
                        <span class="text-gray-300 mx-1">/</span>
                        <span class="text-red-600">{{ row.error_count ?? 0 }}</span>
                    </template>
                </el-table-column>
                <el-table-column label="正确率" width="90">
                    <template #default="{ row }">
                        <el-progress
                            :percentage="row.accuracy_rate || 0"
                            :stroke-width="8"
                            :color="(row.accuracy_rate || 0) >= 80 ? '#22c55e' : (row.accuracy_rate || 0) >= 60 ? '#f59e0b' : '#ef4444'"
                        />
                    </template>
                </el-table-column>
                <el-table-column label="题量" width="80">
                    <template #default="{ row }">{{ row.total_count ?? 0 }}</template>
                </el-table-column>
                <el-table-column label="补卡" width="90">
                    <template #default="{ row }">
                        <el-tag v-if="row.is_make_up == 1" type="warning" size="small" effect="dark">补卡</el-tag>
                        <el-tag v-else type="success" size="small" effect="plain">真实</el-tag>
                    </template>
                </el-table-column>
                <el-table-column label="提交时间" width="160">
                    <template #default="{ row }">{{ row.exam_submit_time || '-' }}</template>
                </el-table-column>
                <el-table-column label="操作" width="100" fixed="right">
                    <template #default="{ row }">
                        <el-button type="danger" link @click="handleDelete(row.id)">删除</el-button>
                    </template>
                </el-table-column>
            </el-table>
            <div class="flex mt-4 justify-end">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>
    </div>
</template>

<script lang="ts" setup name="tenantDailyRecord">
import { onMounted, reactive, ref, watch } from 'vue'

import { apiTenantExamLibraryLists } from '@/api/exam/tenant_exam_library'
import { apiTenantExamRecordDelete, apiTenantExamRecordLists } from '@/api/exam/tenant_exam_record'
import { usePaging } from '@/hooks/usePaging'
import feedback from '@/utils/feedback'

const queryParams = reactive({
    questions_type: 3, // 固定每日一练
    library_uid: '',
    user_uid: '',
    is_make_up: undefined as number | undefined,
    submit_start_time: '',
    submit_end_time: '',
})

const selectData = ref<any[]>([])
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 统计卡片
const stats = reactive({
    total: 0,
    todayCount: 0,
    makeUpCount: 0,
    avgAccuracy: '0',
})

// 题库下拉
const libraryList = ref<any[]>([])
const getLibraryList = async () => {
    await apiTenantExamLibraryLists({}).then((res: any) => {
        libraryList.value = [...res.lists]
    })
}

const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiTenantExamRecordLists,
    params: queryParams,
})

// 计算统计
const calcStats = () => {
    const lists: any[] = pager.lists || []
    stats.total = pager.total || 0
    stats.makeUpCount = lists.filter((r: any) => r.is_make_up == 1).length
    const today = new Date().toISOString().slice(0, 10)
    stats.todayCount = lists.filter((r: any) => (r.exam_submit_time || '').startsWith(today)).length
    const rates = lists
        .filter((r: any) => r.total_count > 0 && r.is_make_up != 1)
        .map((r: any) => Number(r.accuracy_rate) || 0)
    stats.avgAccuracy = rates.length ? (rates.reduce((a, b) => a + b, 0) / rates.length).toFixed(1) : '0'
}

watch(() => pager.lists, calcStats, { deep: true })

const handleDelete = async (id: number | any[]) => {
    await feedback.confirm('确定要删除此记录？')
    await apiTenantExamRecordDelete({ id })
    getLists()
}

onMounted(() => {
    getLibraryList()
})

getLists()
</script>

<style scoped>
.stat-card { border-radius: 12px; }
.stat-item { text-align: center; padding: 8px 0; }
.stat-label { font-size: 13px; color: #999; margin-bottom: 8px; }
.stat-value { font-size: 28px; font-weight: 700; color: #303133; }
.text-orange-500 { color: #f97316; }
.text-green-600 { color: #059669; }
</style>
