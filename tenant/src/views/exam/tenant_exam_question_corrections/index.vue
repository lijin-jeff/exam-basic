<template>
    <div>
        <el-card class="!border-none mb-4" shadow="never">
            <el-form class="mb-[-16px]" :model="queryParams" inline>
                <el-form-item label="题目ID">
                    <el-input
                        class="w-[200px]"
                        v-model="queryParams.question_uid"
                        clearable
                        placeholder="请输入题目ID"
                    />
                </el-form-item>
                <el-form-item label="题干关键词">
                    <el-input
                        class="w-[220px]"
                        v-model="queryParams.question_name"
                        clearable
                        placeholder="请输入题干关键词"
                    />
                </el-form-item>
                <el-form-item label="纠错类型">
                    <el-select
                        class="w-[150px]"
                        v-model="queryParams.correction_type"
                        clearable
                        placeholder="全部类型"
                    >
                        <el-option
                            v-for="item in correctionTypeOptions"
                            :key="item"
                            :label="item"
                            :value="item"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="回复状态">
                    <el-select
                        class="w-[130px]"
                        v-model="queryParams.reply_status"
                        clearable
                        placeholder="全部"
                    >
                        <el-option label="已回复" value="1" />
                        <el-option label="未回复" value="0" />
                    </el-select>
                </el-form-item>
                <el-form-item label="用户ID">
                    <el-input
                        class="w-[150px]"
                        v-model="queryParams.user_id"
                        clearable
                        placeholder="请输入用户ID"
                    />
                </el-form-item>
                <el-form-item label="用户昵称">
                    <el-input
                        class="w-[160px]"
                        v-model="queryParams.user_nickname"
                        clearable
                        placeholder="请输入用户昵称"
                    />
                </el-form-item>
                <el-form-item label="纠错原因">
                    <el-input
                        class="w-[200px]"
                        v-model="queryParams.correction_reason"
                        clearable
                        placeholder="请输入纠错原因"
                    />
                </el-form-item>
                <el-form-item label="提交时间">
                    <el-date-picker
                        class="!w-[250px]"
                        v-model="createRange"
                        type="daterange"
                        value-format="YYYY-MM-DD"
                        start-placeholder="开始日期"
                        end-placeholder="结束日期"
                        clearable
                    />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="handleReset">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <div class="flex items-center gap-3">
                <el-button
                    v-perms="['exam.tenant_exam_question_corrections/delete']"
                    :disabled="!selectData.length"
                    @click="handleDelete(selectData)"
                >
                    批量删除
                </el-button>
                <span v-if="selectData.length" class="text-sm text-tx-secondary">
                    已选 {{ selectData.length }} 项
                </span>
            </div>
            <div class="mt-4">
                <el-table
                    :key="tableKey"
                    :data="pager.lists"
                    row-key="id"
                    stripe
                    border
                    @selection-change="handleSelectionChange"
                    @sort-change="handleSortChange"
                >
                    <el-table-column type="selection" width="55" align="center" />
                    <el-table-column label="题目" min-width="280">
                        <template #default="{ row }">
                            <div class="flex flex-col gap-1">
                                <el-tooltip
                                    :content="row.question_name"
                                    placement="top"
                                    :disabled="!row.question_name"
                                >
                                    <span class="line-clamp-2">{{ row.question_name || '-' }}</span>
                                </el-tooltip>
                                <div class="flex items-center gap-2">
                                    <el-button
                                        v-perms="['exam.tenant_exam_question/lists']"
                                        type="primary"
                                        link
                                        size="small"
                                    >
                                        <router-link
                                            :to="{
                                                path: getRoutePath(
                                                    'exam.tenant_exam_question/lists'
                                                ),
                                                query: {
                                                    uid: row.question_uid,
                                                    library_uid: row.library_uid
                                                }
                                            }"
                                        >
                                            UID: {{ row.question_uid }}
                                        </router-link>
                                    </el-button>
                                    <el-button
                                        type="info"
                                        link
                                        size="small"
                                        :icon="CopyDocument"
                                        @click="copyQuestionUid(row.question_uid)"
                                    />
                                </div>
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column
                        label="题型"
                        prop="exam_type"
                        width="90"
                        align="center"
                        sortable="custom"
                    >
                        <template #default="{ row }">
                            <el-tag :type="getExamTypeTagType(row.exam_type)" size="small">
                                {{ getExamTypeName(row.exam_type) }}
                            </el-tag>
                        </template>
                    </el-table-column>
                    <el-table-column label="纠错类型" width="150">
                        <template #default="{ row }">
                            <div class="flex flex-wrap gap-1">
                                <el-tag
                                    v-for="type in row.correction_type"
                                    :key="type"
                                    type="danger"
                                    size="small"
                                    effect="plain"
                                >
                                    {{ type }}
                                </el-tag>
                                <span v-if="!row.correction_type?.length" class="text-tx-secondary"
                                    >-</span
                                >
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column label="纠错原因" min-width="180">
                        <template #default="{ row }">
                            <el-tooltip
                                :content="row.correction_reason"
                                placement="top"
                                :disabled="!row.correction_reason"
                            >
                                <span class="line-clamp-2">{{ row.correction_reason || '-' }}</span>
                            </el-tooltip>
                        </template>
                    </el-table-column>
                    <el-table-column label="图片" width="70" align="center">
                        <template #default="{ row }">
                            <el-image
                                v-if="row.correction_images?.length"
                                class="w-[36px] h-[36px] rounded"
                                :src="getImageUrl(row.correction_images[0])"
                                :preview-src-list="row.correction_images.map(getImageUrl)"
                                preview-teleported
                                fit="cover"
                            />
                            <span v-else class="text-tx-secondary">-</span>
                        </template>
                    </el-table-column>
                    <el-table-column label="用户" width="150">
                        <template #default="{ row }">
                            <div class="flex flex-col gap-1">
                                <el-button
                                    v-perms="['user.user/detail']"
                                    type="primary"
                                    link
                                    size="small"
                                >
                                    <router-link
                                        :to="{
                                            path: getRoutePath('user.user/detail'),
                                            query: { id: row.user_id }
                                        }"
                                    >
                                        {{ row.user_nickname || '-' }}
                                    </router-link>
                                </el-button>
                                <span class="text-xs text-tx-secondary">ID: {{ row.user_id }}</span>
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column label="平台反馈" min-width="210">
                        <template #default="{ row }">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-2">
                                    <el-tag
                                        :type="row.is_replied ? 'success' : 'warning'"
                                        size="small"
                                    >
                                        {{ row.is_replied ? '已回复' : '未回复' }}
                                    </el-tag>
                                    <span
                                        v-if="row.feedback_time"
                                        class="text-xs text-tx-secondary"
                                    >
                                        {{ row.feedback_time }}
                                    </span>
                                </div>
                                <el-tooltip
                                    :content="row.platform_feedback"
                                    placement="top"
                                    :disabled="!row.platform_feedback"
                                >
                                    <span class="text-xs text-tx-secondary line-clamp-2">
                                        {{ row.platform_feedback || '暂无反馈' }}
                                    </span>
                                </el-tooltip>
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column
                        label="提交时间"
                        prop="create_time"
                        width="160"
                        align="center"
                        sortable="custom"
                    />
                    <el-table-column label="操作" width="170" fixed="right" align="center">
                        <template #default="{ row }">
                            <el-button
                                type="primary"
                                link
                                @click="handleViewDetail(row)"
                                :icon="View"
                            >
                                详情
                            </el-button>
                            <el-button
                                v-perms="['exam.tenant_exam_question_corrections/edit']"
                                type="success"
                                link
                                @click="handleQuickReply(row)"
                                :icon="ChatDotRound"
                            >
                                回复
                            </el-button>
                            <el-button
                                v-perms="['exam.tenant_exam_question_corrections/delete']"
                                type="danger"
                                link
                                @click="handleDelete(row.id)"
                                :icon="Delete"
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

        <!-- 查看详情弹窗 -->
        <el-dialog
            v-model="showDetailDialog"
            width="820px"
            title="纠错详情"
            :close-on-click-modal="false"
        >
            <div v-loading="detailLoading">
                <el-descriptions :column="2" border v-if="currentDetail">
                    <el-descriptions-item label="纠错ID">
                        {{ currentDetail.id }}
                    </el-descriptions-item>
                    <el-descriptions-item label="提交时间">
                        {{ currentDetail.create_time }}
                    </el-descriptions-item>
                    <el-descriptions-item label="题库UID">
                        {{ currentDetail.library_uid || '-' }}
                    </el-descriptions-item>
                    <el-descriptions-item label="题目ID">
                        <el-button
                            v-perms="['exam.tenant_exam_question/lists']"
                            type="primary"
                            link
                            size="small"
                        >
                            <router-link
                                :to="{
                                    path: getRoutePath('exam.tenant_exam_question/lists'),
                                    query: {
                                        uid: currentDetail.question_uid,
                                        library_uid: currentDetail.library_uid
                                    }
                                }"
                            >
                                {{ currentDetail.question_uid }}
                            </router-link>
                        </el-button>
                        <el-button
                            type="info"
                            link
                            size="small"
                            @click="copyQuestionUid(currentDetail.question_uid)"
                            :icon="CopyDocument"
                        />
                    </el-descriptions-item>
                    <el-descriptions-item label="题目名称" :span="2">
                        {{ currentDetail.question_name || '-' }}
                    </el-descriptions-item>
                    <el-descriptions-item label="题型">
                        <el-tag :type="getExamTypeTagType(currentDetail.exam_type)" size="small">
                            {{ getExamTypeName(currentDetail.exam_type) }}
                        </el-tag>
                    </el-descriptions-item>
                    <el-descriptions-item label="纠错类型">
                        <div class="flex flex-wrap gap-1">
                            <el-tag
                                v-for="type in currentDetail.correction_type"
                                :key="type"
                                type="danger"
                                size="small"
                                effect="plain"
                            >
                                {{ type }}
                            </el-tag>
                            <span v-if="!currentDetail.correction_type?.length">-</span>
                        </div>
                    </el-descriptions-item>
                    <el-descriptions-item label="纠错图片" :span="2">
                        <div
                            v-if="currentDetail.correction_images?.length"
                            class="flex flex-wrap gap-2"
                        >
                            <el-image
                                v-for="(img, index) in currentDetail.correction_images"
                                :key="img"
                                class="w-[80px] h-[80px] rounded"
                                :src="getImageUrl(img)"
                                :preview-src-list="currentDetail.correction_images.map(getImageUrl)"
                                :initial-index="index"
                                preview-teleported
                                fit="cover"
                            />
                        </div>
                        <span v-else class="text-tx-secondary">无</span>
                    </el-descriptions-item>
                    <el-descriptions-item label="纠错原因" :span="2">
                        <div class="whitespace-pre-wrap">
                            {{ currentDetail.correction_reason || '-' }}
                        </div>
                    </el-descriptions-item>
                    <el-descriptions-item label="用户昵称">
                        {{ currentDetail.user_nickname || '-' }}
                    </el-descriptions-item>
                    <el-descriptions-item label="用户ID">
                        <el-button v-perms="['user.user/detail']" type="primary" link size="small">
                            <router-link
                                :to="{
                                    path: getRoutePath('user.user/detail'),
                                    query: { id: currentDetail.user_id }
                                }"
                            >
                                {{ currentDetail.user_id }}
                            </router-link>
                        </el-button>
                    </el-descriptions-item>
                    <el-descriptions-item label="平台反馈" :span="2">
                        <div v-if="showFeedbackEditor" class="mt-2">
                            <el-input
                                v-model="feedbackForm.platform_feedback"
                                type="textarea"
                                placeholder="请输入平台反馈内容"
                                maxlength="1000"
                                show-word-limit
                                :rows="4"
                            />
                        </div>
                        <div v-else class="whitespace-pre-wrap">
                            {{ currentDetail.platform_feedback || '暂无反馈' }}
                        </div>
                    </el-descriptions-item>
                    <el-descriptions-item label="反馈时间" :span="2">
                        {{ currentDetail.feedback_time || '未反馈' }}
                    </el-descriptions-item>
                </el-descriptions>
            </div>
            <template #footer>
                <div class="flex justify-end gap-2">
                    <el-button @click="showDetailDialog = false">关闭</el-button>
                    <el-button
                        v-if="!showFeedbackEditor"
                        v-perms="['exam.tenant_exam_question_corrections/edit']"
                        type="primary"
                        @click="handleEditFeedback"
                        :icon="EditPen"
                    >
                        编辑反馈
                    </el-button>
                    <el-button
                        v-if="showFeedbackEditor"
                        type="success"
                        :loading="feedbackSaving"
                        @click="handleSaveFeedback"
                        :icon="Check"
                    >
                        保存反馈
                    </el-button>
                    <el-button
                        v-if="showFeedbackEditor"
                        type="warning"
                        @click="handleCancelFeedback"
                        :icon="Close"
                    >
                        取消编辑
                    </el-button>
                    <el-button
                        type="danger"
                        @click="handleDeleteFromDetail"
                        v-perms="['exam.tenant_exam_question_corrections/delete']"
                        :icon="Delete"
                    >
                        删除此纠错
                    </el-button>
                </div>
            </template>
        </el-dialog>
    </div>
</template>

<script lang="ts" setup name="tenantExamQuestionCorrectionsLists">
import {
    ChatDotRound,
    Check,
    Close,
    CopyDocument,
    Delete,
    EditPen,
    View
} from '@element-plus/icons-vue'

import {
    apiTenantExamQuestionCorrectionsDelete,
    apiTenantExamQuestionCorrectionsDetail,
    apiTenantExamQuestionCorrectionsEdit,
    apiTenantExamQuestionCorrectionsLists
} from '@/api/exam/tenant_exam_question_corrections'
import { usePaging } from '@/hooks/usePaging'
import { getRoutePath } from '@/router'
import useAppStore from '@/stores/modules/app'
import feedback from '@/utils/feedback'

const { getImageUrl } = useAppStore()

// 纠错类型可选项
const correctionTypeOptions = ['错别字', '答案有误', '解析有误', '图片模糊', '其他错误']

// 详情弹窗状态
const showDetailDialog = ref(false)
const detailLoading = ref(false)
const currentDetail = ref<any>(null)

// 反馈编辑相关状态
const showFeedbackEditor = ref(false)
const feedbackSaving = ref(false)
const feedbackForm = reactive({
    platform_feedback: ''
})

// 查询条件
const queryParams = reactive<any>({
    question_uid: '',
    question_name: '',
    correction_type: '',
    reply_status: '',
    user_id: '',
    user_nickname: '',
    correction_reason: '',
    create_start: '',
    create_end: '',
    field: '',
    order_by: ''
})

// 提交时间区间，拆成起止两个查询字段
const createRange = ref<any>([])
watch(createRange, (val) => {
    queryParams.create_start = val?.[0] || ''
    queryParams.create_end = val?.[1] || ''
})

// 表格重建标识，重置时清空表头排序状态
const tableKey = ref(0)

// 选中数据
const selectData = ref<any[]>([])

// 表格选择后回调事件
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 分页相关
const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiTenantExamQuestionCorrectionsLists,
    params: queryParams
})

// 表格排序（服务端排序）
const handleSortChange = ({ prop, order }: any) => {
    queryParams.field = order ? prop : ''
    queryParams.order_by = order === 'ascending' ? 'asc' : order === 'descending' ? 'desc' : ''
    resetPage()
}

// 重置查询条件
const handleReset = () => {
    createRange.value = []
    pager.page = 1
    tableKey.value++
    resetParams()
}

// 获取题型名称
const getExamTypeName = (type: number) => {
    const typeMap: Record<number, string> = {
        1: '单选题',
        2: '多选题',
        3: '判断题',
        4: '填空题',
        5: '问答题',
        6: '案例题'
    }
    return typeMap[type] || '未知题型'
}

// 获取题型标签类型
const getExamTypeTagType = (
    type: number
): 'success' | 'warning' | 'info' | 'danger' | 'primary' | undefined => {
    const typeMap: Record<number, 'success' | 'warning' | 'info' | 'danger' | 'primary'> = {
        1: 'primary',
        2: 'success',
        3: 'warning',
        4: 'danger',
        5: 'info',
        6: 'primary'
    }
    return typeMap[type]
}

// 查看详情
const handleViewDetail = async (row: any) => {
    showFeedbackEditor.value = false
    feedbackForm.platform_feedback = ''
    currentDetail.value = { ...row }
    showDetailDialog.value = true
    detailLoading.value = true
    try {
        const data = await apiTenantExamQuestionCorrectionsDetail({ id: row.id })
        currentDetail.value = { ...row, ...data }
        feedbackForm.platform_feedback = data.platform_feedback || ''
    } catch {
        feedback.msgError('详情加载失败')
    } finally {
        detailLoading.value = false
    }
}

// 编辑反馈
const handleEditFeedback = () => {
    feedbackForm.platform_feedback = currentDetail.value?.platform_feedback || ''
    showFeedbackEditor.value = true
}

// 列表快捷回复：打开详情并直接进入编辑态
const handleQuickReply = async (row: any) => {
    await handleViewDetail(row)
    handleEditFeedback()
}

// 保存反馈
const handleSaveFeedback = async () => {
    if (feedbackSaving.value) return
    feedbackSaving.value = true
    try {
        await apiTenantExamQuestionCorrectionsEdit({
            id: currentDetail.value.id,
            platform_feedback: feedbackForm.platform_feedback
        })
        feedback.msgSuccess('反馈保存成功')
        const data = await apiTenantExamQuestionCorrectionsDetail({ id: currentDetail.value.id })
        currentDetail.value = { ...currentDetail.value, ...data }
        feedbackForm.platform_feedback = data.platform_feedback || ''
        showFeedbackEditor.value = false
        getLists()
    } finally {
        feedbackSaving.value = false
    }
}

// 取消编辑反馈
const handleCancelFeedback = () => {
    // 恢复原始值
    feedbackForm.platform_feedback = currentDetail.value.platform_feedback || ''
    showFeedbackEditor.value = false
}

// 从详情弹窗删除
const handleDeleteFromDetail = async () => {
    if (!currentDetail.value) return
    await feedback.confirm('确定要删除此纠错记录？')
    await apiTenantExamQuestionCorrectionsDelete({ id: currentDetail.value.id })
    showDetailDialog.value = false
    currentDetail.value = null
    getLists()
    feedback.msgSuccess('删除成功')
}

// 复制题目UID
const copyQuestionUid = async (questionUid: string) => {
    try {
        await navigator.clipboard.writeText(questionUid)
        feedback.msgSuccess('复制成功')
    } catch {
        feedback.msgError('复制失败，请手动复制')
    }
}

// 删除
const handleDelete = async (id: number | any[]) => {
    await feedback.confirm('确定要删除？')
    await apiTenantExamQuestionCorrectionsDelete({ id })
    getLists()
}

getLists()
</script>
