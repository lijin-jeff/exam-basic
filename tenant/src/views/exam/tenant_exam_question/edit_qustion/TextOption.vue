<!-- 文本导入 -->
<template>
    <div>
        <div class="margin-bottom20" style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap">
            <div style="display: flex; align-items: center; gap: 8px">
                <span style="font-weight: 500">所属章节：</span>
                <el-tree-select
                    v-model="formData.chapter_uid"
                    :data="chapterOptions"
                    :props="{ label: 'title', value: 'uid', children: 'children' }"
                    placeholder="请选择章节（可选）"
                    clearable
                    check-strictly
                    :render-after-expand="false"
                    style="width: 260px"
                />
            </div>
        </div>
        <div class="margin-bottom20" style="display: flex">
            <div style="width: 50%">
                <div class="tip-head-title">
                    <el-button type="primary" icon="InfoFilled" link disabled>编辑区</el-button>
                </div>
                <el-input
                    type="textarea"
                    v-model="formData.content"
                    :autosize="{ minRows: 40, maxRows: 40 }"
                    :placeholder="placeholder"
                    resize="none"
                    :show-word-limit="true"
                    maxlength="65535"
                />
            </div>
            <div style="width: 50%; padding-left: 20px">
                <div class="tip-head-title">
                    <el-button type="primary" icon="View" link disabled>预览区</el-button>
                </div>
                <el-input
                    type="textarea"
                    v-model="formData.content"
                    :autosize="{ minRows: 40, maxRows: 40 }"
                    :placeholder="placeholder"
                    resize="none"
                    :show-word-limit="true"
                    maxlength="65535"
                    :disabled="true"
                />
            </div>
        </div>
        <div class="display-flex-start-center">
            <el-button type="primary" @click="saveForm" :loading="saving">保存试题</el-button>
            <el-button type="warning" @click="formData.content = ''">重置数据</el-button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'
import { onMounted, reactive, ref } from 'vue'

import { apiTenantExamChapterTree } from '@/api/exam/tenant_exam_chapter'
import { apiTenantExamQuestionTextAdd } from '@/api/exam/tenant_exam_question'

interface Props {
    libraryUid: string
}
const props = defineProps<Props>()
const saving = ref(false)
const chapterOptions = ref<any[]>([])

// 加载章节树
const loadChapterList = async () => {
    try {
        const res = await apiTenantExamChapterTree({ library_uid: props.libraryUid })
        if (res && res.lists) {
            chapterOptions.value = res.lists
        }
    } catch (e) {
        console.error('获取章节列表失败:', e)
    }
}
onMounted(loadChapterList)
const placeholder = `下面是文本录入的试题格式，目前只支持单选题、多选题和判断题。每一道试题之间，需要换行。

题目：下列属于行政行为的是（ ）
A. 某县民政局建办公楼的行为
B. 某县民政局起诉建筑公司违约的行为
C. 某县民政局越权处罚违约的建筑公司的行为
D. 某县民政局依建筑合同奖励建筑公司的行为
答案：A
题型：单选题
解释：行政行为是指行政主体行使行政职权，作出的能够产生行政法律效果的行为。。

题目：下列属于行政行为的是（ ）
A. 某县民政局建办公楼的行为
B. 某县民政局起诉建筑公司违约的行为
C. 某县民政局越权处罚违约的建筑公司的行为
D. 某县民政局依建筑合同奖励建筑公司的行为
答案：A、B
题型：多选题
解释：行政行为是指行政主体行使行政职权，作出的能够产生行政法律效果的行为。。

题目：夏天小孩适合在河塘中游泳（ ）
A. 正确
B. 错误
答案：A
题型：判断题
解释：河塘水深，小孩应原理河塘。
`

const formData = reactive({
    chapter_uid: '',
    library_uid: props.libraryUid,
    content: ''
})

const saveForm = async () => {
    if (!formData.content || !formData.content.trim()) {
        ElMessage.warning('请输入试题内容')
        return
    }
    saving.value = true
    try {
        const res = await apiTenantExamQuestionTextAdd({ ...formData, sort: 1, is_show: 1 })
        if (res && res.code === 1) {
            ElMessage.success('批量录入成功')
            formData.content = ''
        } else {
            ElMessage.error(res?.msg || '保存失败')
        }
    } catch (e: any) {
        ElMessage.error('保存失败：' + (e?.msg || e?.message || '未知错误'))
    } finally {
        saving.value = false
    }
}
</script>

<style scoped>
.child-component {
    border: 1px solid #eee;
    padding: 20px;
    margin: 10px;
}

.tip-head-title {
    font-size: 30px;
}
</style>
