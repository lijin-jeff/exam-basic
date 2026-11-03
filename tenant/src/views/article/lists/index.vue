<template>
    <div class="article-lists">
        <el-card class="!border-none" shadow="never">
            <el-form ref="formRef" class="mb-[-16px]" :model="queryParams" :inline="true">
                <el-form-item label="文章标题">
                    <el-input
                        class="w-[280px]"
                        v-model="queryParams.title"
                        placeholder="请输入文章标题"
                        clearable
                        @keyup.enter="resetPage"
                    />
                </el-form-item>
                <el-form-item label="所属题库" class="w-[280px]">
                    <!-- 题库分类是树形结构，用 cascader 才能选到二级科目 -->
                    <el-cascader
                        v-model="queryParams.exam_category_uid"
                        :options="examCategoryList"
                        :props="examCascaderProps"
                        placeholder="请选择所属题库"
                        style="width: 100%"
                        clearable
                        filterable
                        @change="handleChangeExamCategory"
                    />
                </el-form-item>
                <el-form-item label="栏目名称" class="w-[280px]">
                    <el-select v-model="queryParams.cid">
                        <el-option label="全部" value />
                        <el-option
                            v-for="item in optionsData.article_cate"
                            :key="item.id"
                            :label="item.name"
                            :value="item.id"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="文章状态" class="w-[280px]">
                    <el-select v-model="queryParams.is_show">
                        <el-option label="全部" value />
                        <el-option label="显示" :value="1" />
                        <el-option label="隐藏" :value="0" />
                    </el-select>
                </el-form-item>
                <!-- 是否是外部链接 -->
                <el-form-item label="是否是外部链接" class="w-[280px]">
                    <el-select v-model="queryParams.is_external_link">
                        <el-option label="全部" value />
                        <el-option label="是" :value="1" />
                        <el-option label="否" :value="0" />
                    </el-select>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none mt-4" shadow="never">
            <div>
                <router-link
                    v-perms="['article.article/add', 'article.article/add:edit']"
                    :to="{
                        path: getRoutePath('article.article/add:edit')
                    }"
                >
                    <el-button type="primary" class="mb-4">
                        <template #icon>
                            <icon name="el-icon-Plus" />
                        </template>
                        发布文章
                    </el-button>
                </router-link>
            </div>
            <el-table size="large" v-loading="pager.loading" :data="pager.lists" @sort-change="handleSortChange">
                <el-table-column label="ID" prop="id" min-width="80" sortable="custom" />
                <el-table-column label="封面" min-width="100">
                    <template #default="{ row }">
                        <image-contain
                            v-if="row.image"
                            :src="row.image"
                            :width="60"
                            :height="45"
                            :preview-src-list="[row.image]"
                            preview-teleported
                            fit="contain"
                        />
                    </template>
                </el-table-column>
                <el-table-column
                    label="标题"
                    prop="title"
                    min-width="160"
                    show-tooltip-when-overflow
                />
                <el-table-column label="所属题库" min-width="140" show-overflow-tooltip>
                    <template #default="{ row }">
                        {{ row.exam_category_full_title || row.exam_category_title || '-' }}
                    </template>
                </el-table-column>
                <el-table-column label="栏目" prop="cate_name" min-width="100" />
                <el-table-column label="作者" prop="author" min-width="120" />
                <el-table-column label="浏览量" prop="click" min-width="100" />
                <el-table-column label="状态" min-width="100">
                    <template #default="{ row }">
                        <el-switch
                            :disabled="!hasPermission(['article.article/updateStatus'])"
                            v-model="row.is_show"
                            :active-value="1"
                            :inactive-value="0"
                            @change="changeStatus($event, row.id)"
                        />
                    </template>
                </el-table-column>
                <el-table-column label="排序" prop="sort" min-width="100" sortable="custom" />
                <el-table-column label="发布时间" prop="create_time" min-width="120" sortable="custom" />
                <el-table-column
                    v-if="
                        hasPermission(['article.article/edit', 'article.article/add:edit']) ||
                        hasPermission(['article.article/delete'])
                    "
                    label="操作"
                    width="120"
                    fixed="right"
                >
                    <template #default="{ row }">
                        <el-button
                            v-perms="['article.article/edit', 'article.article/add:edit']"
                            type="primary"
                            link
                        >
                            <router-link
                                :to="{
                                    path: getRoutePath('article.article/add:edit'),
                                    query: {
                                        id: row.id
                                    }
                                }"
                            >
                                编辑
                            </router-link>
                        </el-button>
                        <el-button
                            v-perms="['article.article/delete']"
                            type="danger"
                            link
                            @click="handleDelete(row.id)"
                        >
                            删除
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>
            <div class="flex justify-end mt-4">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>
    </div>
</template>
<script lang="ts" setup name="articleLists">
import { articleCateAll, articleDelete, articleLists, articleStatus } from '@/api/article'
import { apiExamCategoryTree } from '@/api/exam/exam_category'
import { useDictOptions } from '@/hooks/useDictOptions'
import { usePaging } from '@/hooks/usePaging'
import { getRoutePath } from '@/router'
import feedback from '@/utils/feedback'
import { hasPermission } from '@/utils/perm'

const queryParams = reactive({
    title: '',
    cid: '',
    is_show: '',
    exam_category_uid: '',
    is_external_link: '',
    field: '',
    order_by: ''
})

// 表头点击排序
const handleSortChange = ({ prop, order }: { prop: string; order: string | null }) => {
    if (!order) {
        queryParams.field = ''
        queryParams.order_by = ''
    } else {
        queryParams.field = prop
        queryParams.order_by = order === 'descending' ? 'desc' : 'asc'
    }
    resetPage()
}

const { pager, getLists, resetPage, resetParams } = usePaging({
    fetchFun: articleLists,
    params: queryParams
})

const { optionsData } = useDictOptions<{
    article_cate: any[]
}>({
    article_cate: {
        api: articleCateAll
    }
})

// 题库分类相关
const examCategoryList = reactive<any[]>([])

// 树形筛选：允许选择任意一级，选中值直接取节点 uid
const examCascaderProps = {
    value: 'uid',
    label: 'title',
    children: 'children',
    checkStrictly: true,
    emitPath: false
}

const handleChangeExamCategory = (value: any) => {
    queryParams.exam_category_uid = value || ''
}

// 获取题库分类数据
const fetchExamCategoryList = async () => {
    try {
        const res = await apiExamCategoryTree()
        examCategoryList.length = 0
        examCategoryList.push(...(res || []))
    } catch (error) {
        console.error('获取题库分类失败:', error)
    }
}

const changeStatus = async (is_show: any, id: number) => {
    try {
        await articleStatus({ id, is_show })
        getLists()
    } catch (error) {
        getLists()
    }
}

const handleDelete = async (id: number) => {
    await feedback.confirm('确定要删除？')
    await articleDelete({ id })
    getLists()
}

onActivated(() => {
    getLists()
})

// 初始化获取题库分类数据
fetchExamCategoryList()

getLists()
</script>

<style scoped>
:deep(.el-table .cell) {
    white-space: nowrap;
}
</style>
