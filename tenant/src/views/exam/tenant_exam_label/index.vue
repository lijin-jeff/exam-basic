<template>
    <div>
        <el-card class="!border-none" shadow="never">
            <el-page-header content="标签管理" @back="$router.back()" />
        </el-card>
        <el-card class="!border-none mb-4" shadow="never" :body-style="{ padding: 10 + 'px' }">
            <el-form class="mb-[-16px] margin-bottom20" :model="queryParams" inline>
                <el-form-item label="标签名称" prop="title">
                    <el-input class="w-[280px]" v-model="queryParams.title" clearable placeholder="请输入标签名称" />
                </el-form-item>
                <el-form-item label="所属题库" prop="library_uid">
                    <el-select class="w-[280px]" v-model="queryParams.library_uid" placeholder="请选择所属题库" filterable>
                        <el-option
                            v-for="item in libraryList"
                            :key="item.uid"
                            :label="item.title"
                            :value="item.uid"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <div>
                <el-button v-perms="['exam.tenant_exam_label/add']" type="primary" @click="handleAdd">
                    <template #icon>
                        <icon name="el-icon-Plus" />
                    </template>
                    新增
                </el-button>
                <el-button
                    v-perms="['exam.tenant_exam_label/delete']"
                    :disabled="!selectData.length"
                    @click="handleDelete(selectData)"
                >
                    删除
                </el-button>
            </div>
            <div class="mt-4">
                <el-table
                    :data="pager.lists"
                    style="width: 100%; margin-bottom: 20px"
                    row-key="id"
                    @selection-change="handleSelectionChange"
                    :default-expand-all="false"
                    :tree-props="{ children: 'children', hasChildren: 'hasChildren' }"
                    stripe
                    empty-text="暂无标签数据"
                >
                    <el-table-column type="selection" width="45" align="center" />
                    <el-table-column label="标签名称" prop="title" show-overflow-tooltip min-width="160" align="left" />
                    <el-table-column label="所属题库" prop="library_uid" min-width="120" align="center">
                        <template #default="{ row }">
                            <el-tag :type="row.library_uid == '0' ? 'success' : 'info'" size="small">
                                {{ row.library_uid == '0' ? '公共' : row.library?.title || '未关联' }}
                            </el-tag>
                        </template>
                    </el-table-column>
                    <el-table-column label="显示状态" prop="is_show" width="100" align="center">
                        <template #default="{ row }">
                            <el-switch
                                v-model="row.is_show"
                                :active-value="1"
                                :inactive-value="0"
                                @change="(v) => handleStatusChange(v, row)"
                            />
                        </template>
                    </el-table-column>
                    <el-table-column label="权重" prop="sort" width="140" align="center">
                        <template #default="{ row }">
                            <el-input-number
                                v-model="row.sort"
                                :min="0"
                                :max="100"
                                :step="1"
                                size="small"
                                controls-position="right"
                                @change="(v, pv) => handleSortChange(v, pv, row)"
                            />
                        </template>
                    </el-table-column>
                    <el-table-column label="默认选中" prop="default_checked" width="100" align="center">
                        <template #default="{ row }">
                            <el-switch
                                v-model="row.default_checked"
                                :active-value="1"
                                :inactive-value="0"
                                @change="(v) => handleDefaultCheckedChange(v, row)"
                            />
                        </template>
                    </el-table-column>
                    <el-table-column label="筛选标签" prop="is_filter" width="100" align="center">
                        <template #default="{ row }">
                            <el-switch
                                v-model="row.is_filter"
                                :active-value="1"
                                :inactive-value="0"
                                @change="(v) => handleIsFilterChange(v, row)"
                            />
                        </template>
                    </el-table-column>
                    <el-table-column label="操作" width="130" align="center" fixed="right">
                        <template #default="{ row }">
                            <div class="flex items-center gap-1 flex-nowrap">
                                <el-button v-perms="['exam.tenant_exam_label/edit']" type="primary" link @click="handleEdit(row)">编辑</el-button>
                                <el-button v-perms="['exam.tenant_exam_label/delete']" type="danger" link @click="handleDelete(row.id)">删除</el-button>
                            </div>
                        </template>
                    </el-table-column>
                </el-table>
            </div>
            <div class="flex mt-4 justify-end">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>

        <edit-popup
            v-if="showEdit"
            ref="editRef"
            :dict-data="dictData"
            @success="getLists"
            @close="showEdit = false"
        />
    </div>
</template>

<script lang="ts" setup name="tenantExamLabelLists">
import { nextTick, reactive, ref, shallowRef } from 'vue'
import { useRoute } from 'vue-router'

import { apiTenantExamLabelDelete, apiTenantExamLabelEdit, apiTenantExamLabelLists } from '@/api/exam/tenant_exam_label'
import { apiTenantExamLibraryLists } from '@/api/exam/tenant_exam_library'
import { useDictData } from '@/hooks/useDictOptions'
import { usePaging } from '@/hooks/usePaging'
import feedback from '@/utils/feedback'

import EditPopup from './edit.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()
const showEdit = ref(false)
const route = useRoute()

const queryParams = reactive({
    title: '',
    is_show: '',
    library_uid: route.query.library_uid || '0'
})

const libraryList = ref<any[]>([])

const selectData = ref<any[]>([])
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

const handleSortChange = async (value: number | undefined, prevValue: number | undefined, row: any) => {
    if (value === undefined || value === prevValue) return
    try {
        await apiTenantExamLabelEdit({ id: row.id, sort: value })
        feedback.msgSuccess('权重已更新')
    } catch (e) {
        row.sort = prevValue
    }
}

const handleStatusChange = async (value: string | number | boolean, row: any) => {
    const v = Number(value)
    const prev = v === 1 ? 0 : 1
    try {
        await apiTenantExamLabelEdit({ id: row.id, is_show: v })
    } catch (e) {
        row.is_show = prev
    }
}

const handleDefaultCheckedChange = async (value: string | number | boolean, row: any) => {
    const v = Number(value)
    const prev = v === 1 ? 0 : 1
    try {
        await apiTenantExamLabelEdit({ id: row.id, default_checked: v })
    } catch (e) {
        row.default_checked = prev
    }
}

const handleIsFilterChange = async (value: string | number | boolean, row: any) => {
    const v = Number(value)
    const prev = v === 1 ? 0 : 1
    try {
        await apiTenantExamLabelEdit({ id: row.id, is_filter: v })
    } catch (e) {
        row.is_filter = prev
    }
}

const { dictData } = useDictData('show_status')

const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiTenantExamLabelLists,
    params: queryParams
})

const handleAdd = async () => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('add')
}

const handleEdit = async (data: any) => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('edit')
    editRef.value?.setFormData(data)
}

const handleDelete = async (id: number | any[]) => {
    await feedback.confirm('确定要删除？')
    await apiTenantExamLabelDelete({ id })
    getLists()
}

const fetchLibraryList = async () => {
    try {
        const params = { category_uid: '' }
        const res = await apiTenantExamLibraryLists(params)
        const lists = res?.lists || []
        lists.unshift({ uid: '0', title: '公共标签' })
        libraryList.value = lists
    } catch (error) {
        console.error('获取题库列表失败:', error)
        libraryList.value = [{ uid: '0', title: '公共标签' }]
    }
}

fetchLibraryList()
getLists()
</script>
