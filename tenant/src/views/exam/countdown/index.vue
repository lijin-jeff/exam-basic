<template>
    <div>
        <!-- 页面头部 -->
        <el-card class="!border-none" shadow="never">
            <el-page-header content="倒计时管理" @back="$router.back()" />
        </el-card>

        <!-- 查询卡片 -->
        <el-card class="!border-none mb-4" shadow="never" :body-style="{ padding: 10 + 'px' }">
            <el-form class="mb-[-16px] margin-bottom20" :model="queryParams" inline>
                <el-form-item label="标题" prop="keyword">
                    <el-input
                        class="w-[280px]"
                        v-model="queryParams.keyword"
                        clearable
                        placeholder="请输入标题搜索"
                    />
                </el-form-item>
                <el-form-item label="状态" prop="status">
                    <el-select
                        class="w-[200px]"
                        v-model="queryParams.status"
                        clearable
                        placeholder="请选择状态"
                    >
                        <el-option label="启用" value="1" />
                        <el-option label="禁用" value="0" />
                    </el-select>
                </el-form-item>
                <el-form-item label="排序方式" prop="field">
                    <el-select
                        class="w-[200px]"
                        v-model="queryParams.field"
                        placeholder="请选择排序方式"
                        @change="onSortFieldChange"
                    >
                        <el-option label="默认排序（sort desc）" value="" />
                        <el-option label="按目标日期" value="target_date" />
                        <el-option label="按创建时间" value="create_time" />
                        <el-option label="按更新时间" value="update_time" />
                        <el-option label="按ID" value="id" />
                    </el-select>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>

        <!-- 数据卡片 -->
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <div>
                <el-button type="primary" @click="handleAdd">
                    <template #icon>
                        <el-icon><Plus /></el-icon>
                    </template>
                    新增倒计时
                </el-button>
            </div>

            <!-- 数据表格 -->
            <el-table
                :data="pager.lists"
                style="width: 100%; margin-bottom: 20px"
                row-key="id"
                size="large"
                @sort-change="handleSortChange"
            >
                <el-table-column prop="id" label="ID" width="100" align="center" sortable="custom" />
                <el-table-column prop="title" label="标题" min-width="150" align="left" />
                <el-table-column prop="target_date" label="目标日期" width="160" align="center" sortable="custom" />
                <el-table-column prop="days" label="剩余天数" width="100" align="center" />
                <el-table-column prop="follow_count" label="关注人数" width="100" align="center" />
                <el-table-column prop="sort" label="排序" width="100" align="center" sortable="custom" />
                <el-table-column prop="status" label="状态" width="100" align="center">
                    <template #default="{ row }">
                        <el-switch
                            v-model="row.status"
                            :active-value="1"
                            :inactive-value="0"
                            @change="handleStatusChange(row)"
                            size="large"
                        />
                    </template>
                </el-table-column>
                <el-table-column prop="create_time" label="创建时间" width="180" align="center" sortable="custom" />
                <el-table-column prop="update_time" label="更新时间" width="180" align="center" />
                <el-table-column label="操作" width="180" fixed="right" align="center">
                    <template #default="{ row }">
                        <div class="flex items-center justify-center gap-2">
                            <el-button
                                type="primary"
                                size="small"
                                @click="handleEdit(row)"
                                class="flex items-center gap-1"
                            >
                                <el-icon><Edit /></el-icon>编辑
                            </el-button>
                            <el-button
                                type="danger"
                                size="small"
                                @click="handleDelete(row.id)"
                                class="flex items-center gap-1"
                            >
                                <el-icon><Delete /></el-icon>删除
                            </el-button>
                        </div>
                    </template>
                </el-table-column>
            </el-table>

            <!-- 分页区域 -->
            <div class="flex mt-4 justify-end">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>

        <!-- 编辑弹窗 -->
        <edit-popup v-if="showEdit" ref="editRef" @success="getLists" @close="showEdit = false" />
    </div>
</template>

<script setup lang="ts">
import { Delete, Edit, Plus } from '@element-plus/icons-vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { nextTick, reactive, ref, shallowRef } from 'vue'

import { countdownDelete, countdownLists, countdownUpdateStatus } from '@/api/exam/countdown'
import Pagination from '@/components/pagination/index.vue'
import { usePaging } from '@/hooks/usePaging'

import EditPopup from './edit.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()
// 是否显示编辑框
const showEdit = ref(false)

// 查询条件
const queryParams = reactive({
    keyword: '',
    status: '',
    field: '' as string,
    order_by: '' as string
})

// 表格排序映射（表头 prop → 后端 field 值）
const propToField: Record<string, string> = {
    id: 'id',
    target_date: 'target_date',
    sort: 'sort',
    create_time: 'create_time',
    update_time: 'update_time'
}

// 下拉排序方式变更：固定降序
const onSortFieldChange = () => {
    if (queryParams.field) {
        queryParams.order_by = 'desc'
    } else {
        queryParams.order_by = ''
    }
    resetPage()
}

// 表头点击排序
const handleSortChange = ({ prop, order }: { prop: string; order: string | null }) => {
    if (!order) {
        queryParams.field = ''
        queryParams.order_by = ''
    } else {
        queryParams.field = propToField[prop] || prop
        queryParams.order_by = order === 'descending' ? 'desc' : 'asc'
    }
    resetPage()
}

// 表格数据
const { pager, getLists, resetPage, resetParams } = usePaging({
    fetchFun: countdownLists,
    params: queryParams
})

// 添加
const handleAdd = async () => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('add')
}

// 编辑
const handleEdit = async (row: any) => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('edit')
    editRef.value?.setFormData(row)
}

// 删除
const handleDelete = async (id: number) => {
    await ElMessageBox.confirm('确定要删除该倒计时吗？', '提示', {
        type: 'warning'
    })
    try {
        const res = await countdownDelete({ id })
        if (res.code === 1) {
            ElMessage.success('删除成功')
            getLists()
        }
    } catch (error) {
        // 取消删除操作不做处理
    }
}

// 更新状态
const handleStatusChange = async (row: any) => {
    try {
        const res = await countdownUpdateStatus({
            id: row.id,
            status: row.status
        })
        if (res.code === 1) {
            ElMessage.success('状态更新成功')
        }
    } catch (error) {
        // 恢复原状态
        row.status = row.status === 1 ? 0 : 1
    }
}

// 初始化
getLists()
</script>

<style scoped>
.countdown-page {
    min-height: calc(100vh - 2rem);
    background-color: #f5f7fa;
}

:deep(.el-table .cell) {
    white-space: nowrap;
}

.query-form {
    .el-form-item {
        margin-bottom: 0;
    }
}

.operation-column .el-button {
    margin: 0;
    padding: 0 8px;
    font-size: 13px;
}

/* 响应式设计优化 */
@media (max-width: 768px) {
    .countdown-page {
        padding: 1rem;
    }
}
</style>
