<template>
    <div>
        <el-card class="!border-none" shadow="never">
            <el-page-header content="章节管理" @back="$router.back()" />
        </el-card>
        <el-card class="!border-none mb-4" shadow="never" :body-style="{ padding: 10 + 'px' }">
            <el-form class="mb-[-16px] margin-bottom20" :model="queryParams" inline>
                <el-form-item label="章节名称" prop="title">
                    <el-input
                        class="w-[280px]"
                        v-model="queryParams.title"
                        clearable
                        placeholder="请输入章节名称"
                    />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                    <!-- 导出功能 -->
                    <export-data
                        class="ml-2.5"
                        :params="queryParams"
                        :page-size="pager.size"
                        :fetch-fun="apiTenantExamChapterExport"
                    />
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <div>
                <el-button
                    v-perms="['exam.tenant_exam_chapter/add']"
                    type="primary"
                    @click="handleAdd"
                >
                    <template #icon>
                        <icon name="el-icon-Plus" />
                    </template>
                    新增
                </el-button>
                <el-button
                    v-perms="['exam.tenant_exam_chapter/add']"
                    type="success"
                    @click="handleImport"
                >
                    <template #icon>
                        <icon name="el-icon-Upload" />
                    </template>
                    导入章节
                </el-button>
                <el-button
                    v-perms="['exam.tenant_exam_chapter/delete']"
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
                    empty-text="暂无章节数据"
                >
                    <el-table-column type="selection" width="55" align="center" />
                    <el-table-column label="章节名称" prop="title" min-width="320" align="left">
                        <template #default="{ row }">
                            <!-- 必须用 inline-flex：EP 的树形展开图标与插槽内容同属一个 .cell，
                                 块级容器会换行，把展开图标挤到上一行；不加 max-w-full，
                                 避免算上展开图标后超出可用宽度再次换行 -->
                            <div class="inline-flex items-center align-middle leading-snug">
                                <el-icon
                                    class="mr-1.5 flex-shrink-0"
                                    :size="16"
                                    :color="
                                        row.children && row.children.length ? '#409eff' : '#a8abb2'
                                    "
                                >
                                    <Folder v-if="row.children && row.children.length" />
                                    <Document v-else />
                                </el-icon>
                                <span class="whitespace-pre-wrap break-words">{{ row.title }}</span>
                                <el-tag
                                    v-if="row.children && row.children.length"
                                    class="ml-2 flex-shrink-0"
                                    type="info"
                                    size="small"
                                    effect="plain"
                                >
                                    {{ row.children.length }} 个子章节
                                </el-tag>
                            </div>
                        </template>
                    </el-table-column>
                    <el-table-column label="显示状态" prop="is_show" width="120" align="center">
                        <template #default="{ row }">
                            <el-tag :type="row.is_show === 1 ? 'success' : 'info'" size="small">
                                {{ row.is_show === 1 ? '显示' : '隐藏' }}
                            </el-tag>
                        </template>
                    </el-table-column>
                    <el-table-column label="显示权重" prop="sort" width="120" align="center" />
                    <el-table-column
                        label="创建时间"
                        prop="create_time"
                        width="180"
                        align="center"
                        show-overflow-tooltip
                    />
                    <el-table-column
                        label="更新时间"
                        prop="update_time"
                        width="180"
                        align="center"
                        show-overflow-tooltip
                    />
                    <el-table-column label="操作" width="160" fixed="right" align="center">
                        <template #default="{ row }">
                            <!-- 第一行：知识点、试题（间距交给 EP 默认的相邻按钮 margin，不再叠加 space-x） -->
                            <div class="flex flex-wrap items-center justify-center mb-1">
                                <el-button
                                    v-perms="['exam.tenant_exam_knowledge/lists']"
                                    type="success"
                                    link
                                    size="small"
                                    :disabled="row.children && row.children.length > 0"
                                    @click="handleKnowledge(row)"
                                    :title="
                                        row.children && row.children.length > 0
                                            ? '只有末级章节可以添加知识点'
                                            : '管理知识点'
                                    "
                                >
                                    知识点
                                </el-button>
                                <el-button
                                    v-perms="['exam.tenant_exam_question/index']"
                                    type="primary"
                                    link
                                    size="small"
                                    @click="handleTest(row)"
                                >
                                    试题
                                </el-button>
                            </div>
                            <!-- 第二行：新增、编辑、删除 -->
                            <div class="flex flex-wrap items-center justify-center">
                                <el-button
                                    v-perms="['exam.tenant_exam_chapter/add']"
                                    type="success"
                                    link
                                    size="small"
                                    @click="handleAdd(row)"
                                    :title="`在 '${row.title}' 下新增子章节`"
                                >
                                    新增
                                </el-button>
                                <el-button
                                    v-perms="['exam.tenant_exam_chapter/edit']"
                                    type="primary"
                                    link
                                    size="small"
                                    @click="handleEdit(row)"
                                >
                                    编辑
                                </el-button>
                                <el-button
                                    v-perms="['exam.tenant_exam_chapter/delete']"
                                    type="danger"
                                    link
                                    size="small"
                                    @click="handleDelete(row.id)"
                                >
                                    删除
                                </el-button>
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
        <import-popup
            v-if="showImport"
            ref="importRef"
            @success="getLists"
            @close="showImport = false"
        />
    </div>
</template>

<script lang="ts" setup name="tenantExamChapterLists">
import { Document, Folder } from '@element-plus/icons-vue'

import {
    apiTenantExamChapterDelete,
    apiTenantExamChapterExport,
    apiTenantExamChapterLists
} from '@/api/exam/tenant_exam_chapter'
import ExportData from '@/components/export-data/index.vue'
import { useDictData } from '@/hooks/useDictOptions'
import { usePaging } from '@/hooks/usePaging'
import feedback from '@/utils/feedback'

import EditPopup from './edit.vue'
import ImportPopup from './import.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()
const importRef = shallowRef<InstanceType<typeof ImportPopup>>()
// 是否显示编辑框
const showEdit = ref(false)
// 是否显示导入框
const showImport = ref(false)
const route = useRoute()
const router = useRouter()
// 查询条件
const queryParams = reactive({
    title: '',
    is_show: '',
    library_uid: route.query.library_uid
})

// 选中数据
const selectData = ref<any[]>([])

// 表格选择后回调事件
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 获取字典数据
const { dictData } = useDictData('show_status')

// 分页相关
const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiTenantExamChapterLists,
    params: queryParams
})

// 添加
const handleAdd = async (row?: any) => {
    showEdit.value = true
    await nextTick()
    // 重置表单数据
    editRef.value?.setFormData({
        id: '',
        title: '',
        is_show: 1,
        sort: 100,
        // 顶级章节用空串，与后端写入口径一致（不再用数字 0）
        parent_uid: row?.uid || ''
    })
    editRef.value?.open('add')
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
    await apiTenantExamChapterDelete({ id })
    getLists()
}

// 导入章节
const handleImport = async () => {
    showImport.value = true
    await nextTick()
    const libraryUid = route.query.library_uid
    if (libraryUid && typeof libraryUid === 'string') {
        importRef.value?.open(libraryUid)
    } else {
        feedback.msgError('请选择题库')
    }
}

getLists()

const handleKnowledge = (data: any) => {
    router.push({
        path: '/exam/library/tenant_exam_knowledge',
        query: {
            chapter_uid: data.uid
        }
    })
}

const handleTest = (data: any) => {
    router.push({
        path: '/exam/library/question',
        query: {
            chapter_uid: data.uid,
            library_uid: route.query.library_uid
        }
    })
}
</script>
