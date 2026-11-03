<template>
    <div>
        <el-card class="!border-none mb-4" shadow="never">
            <el-form class="mb-[-16px]" :model="queryParams" inline>
                <el-form-item label="用户ID" prop="user_id">
                    <el-input
                        class="w-[140px]"
                        v-model="queryParams.user_id"
                        clearable
                        placeholder="精确匹配"
                    />
                </el-form-item>
                <el-form-item label="用户" prop="user_keyword">
                    <el-input
                        class="w-[180px]"
                        v-model="queryParams.user_keyword"
                        clearable
                        placeholder="昵称/用户编号"
                        @keyup.enter="resetPage"
                    />
                </el-form-item>
                <el-form-item label="统计日期" prop="date_start">
                    <el-date-picker
                        class="!w-[260px]"
                        v-model="dateRange"
                        type="daterange"
                        value-format="YYYY-MM-DD"
                        range-separator="-"
                        start-placeholder="开始日期"
                        end-placeholder="结束日期"
                        clearable
                    />
                </el-form-item>
                <el-form-item label="名次">
                    <el-input
                        class="w-[88px]"
                        v-model="queryParams.ranking_min"
                        clearable
                        placeholder="起始"
                    />
                    <span class="mx-1">-</span>
                    <el-input
                        class="w-[88px]"
                        v-model="queryParams.ranking_max"
                        clearable
                        placeholder="结束"
                    />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="handleReset">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <el-button
                v-perms="['exam.tenant_exam_ranking_daily/delete']"
                :disabled="!selectData.length"
                @click="handleDelete(selectData)"
            >
                删除
            </el-button>
            <div class="mt-4">
                <el-table
                    :key="tableKey"
                    :data="pager.lists"
                    @selection-change="handleSelectionChange"
                    @sort-change="handleSortChange"
                >
                    <el-table-column type="selection" width="55" />
                    <el-table-column
                        label="名次"
                        prop="ranking"
                        width="90"
                        align="center"
                        sortable="custom"
                    >
                        <template #default="{ row }">
                            <el-tag
                                v-if="row.ranking >= 1 && row.ranking <= 3"
                                :type="rankTagType(row.ranking)"
                                effect="dark"
                                round
                            >
                                {{ row.ranking }}
                            </el-tag>
                            <span v-else>{{ row.ranking }}</span>
                        </template>
                    </el-table-column>
                    <el-table-column label="用户" min-width="190">
                        <template #default="{ row }">
                            <div class="flex items-center">
                                <el-avatar :size="28" :src="row.user_avatar" class="mr-2" />
                                <div class="leading-tight">
                                    <div class="truncate">{{ row.user_nickname || '-' }}</div>
                                    <div class="text-xs text-gray-400">
                                        {{ row.user_sn || '-' }} / ID {{ row.user_id }}
                                    </div>
                                </div>
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column
                        label="答题数"
                        prop="total_count"
                        width="100"
                        align="center"
                        sortable="custom"
                    />
                    <el-table-column
                        label="答对数"
                        prop="correct_count"
                        width="100"
                        align="center"
                        sortable="custom"
                    />
                    <el-table-column
                        label="正确率"
                        prop="accuracy"
                        width="110"
                        align="center"
                        sortable="custom"
                    >
                        <template #default="{ row }">
                            {{ Number(row.accuracy || 0).toFixed(2) }}%
                        </template>
                    </el-table-column>
                    <el-table-column
                        label="积分"
                        prop="integral"
                        width="100"
                        align="center"
                        sortable="custom"
                    />
                    <el-table-column label="统计日期" prop="create_date" width="120" />
                    <el-table-column label="操作" width="120" fixed="right">
                        <template #default="{ row }">
                            <el-button
                                v-perms="['exam.tenant_exam_ranking_daily/edit']"
                                type="primary"
                                link
                                @click="handleEdit(row)"
                            >
                                编辑
                            </el-button>
                            <el-button
                                v-perms="['exam.tenant_exam_ranking_daily/delete']"
                                type="danger"
                                link
                                @click="handleDelete(row.id)"
                            >
                                删除
                            </el-button>
                        </template>
                    </el-table-column>
                </el-table>
            </div>
            <div class="flex mt-4 justify-end">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>
        <edit-popup v-if="showEdit" ref="editRef" @success="getLists" @close="showEdit = false" />
    </div>
</template>

<script lang="ts" setup name="tenantExamRankingDailyLists">
import {
    apiTenantExamRankingDailyDelete,
    apiTenantExamRankingDailyLists
} from '@/api/exam/rank/tenant_exam_ranking'
import { usePaging } from '@/hooks/usePaging'
import feedback from '@/utils/feedback'

import EditPopup from './edit.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()
// 是否显示编辑框
const showEdit = ref(false)

// 查询条件
const queryParams = reactive<any>({
    user_id: '',
    user_keyword: '',
    date_start: '',
    date_end: '',
    ranking_min: '',
    ranking_max: '',
    field: '',
    order_by: ''
})

// 统计日期区间，拆成起止两个查询字段
const dateRange = ref<any>([])
watch(dateRange, (val) => {
    queryParams.date_start = val?.[0] || ''
    queryParams.date_end = val?.[1] || ''
})

// 表格重建标识，重置时清空表头排序状态
const tableKey = ref(0)

// 选中数据
const selectData = ref<any[]>([])

// 表格选择后回调事件
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 名次前三名标色
const rankTagType = (ranking: number) => {
    if (ranking === 1) return 'danger'
    if (ranking === 2) return 'warning'
    return 'success'
}

// 表格排序（服务端排序）
const handleSortChange = ({ prop, order }: any) => {
    queryParams.field = order ? prop : ''
    queryParams.order_by = order === 'ascending' ? 'asc' : order === 'descending' ? 'desc' : ''
    resetPage()
}

// 分页相关
const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiTenantExamRankingDailyLists,
    params: queryParams
})

// 重置查询条件
const handleReset = () => {
    dateRange.value = []
    pager.page = 1
    tableKey.value++
    resetParams()
}

// 编辑
const handleEdit = async (data: any) => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('edit')
    editRef.value?.setFormData(data)
}

// 删除
const handleDelete = async (id: number | any[]) => {
    await feedback.confirm('确定要删除？')
    await apiTenantExamRankingDailyDelete({ id })
    getLists()
}

getLists()
</script>
