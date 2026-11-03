<template>
    <!-- 判断题 -->
    <div>
        <el-form label-width="100px" :model="formData" ref="formRef" :rules="formRules">
            <el-form-item label="试题章节" prop="chapter_uid">
                <el-tree-select
                    v-model="formData.chapter_uid"
                    :data="chapterList"
                    clearable
                    filterable
                    node-key="uid"
                    :props="{
                        label: 'title',
                        children: 'children'
                    }"
                    :default-expand-all="false"
                    placeholder="请选择试题章节"
                    check-strictly
                    style="width: 100%"
                    @change="handleChapterChange"
                />
            </el-form-item>
            <el-form-item label="试题标签" prop="label_uid">
                <el-select
                    clearable
                    multiple
                    placeholder="请选择试题标签（可多选，非必选）"
                    v-model="formData.label_uid"
                    style="width: 100%"
                >
                    <el-option
                        v-for="item in labelList"
                        :key="item.value"
                        :value="item.value"
                        :label="item.label"
                    >
                    </el-option>
                </el-select>
            </el-form-item>
            <el-form-item label="试题题干" prop="title">
                <exam-editor v-model="formData.title" :height="150" width="100%" />
            </el-form-item>
            <el-form-item label="显示权重" prop="sort">
                <div style="width: 100%">
                    <el-input-number
                        :min="0"
                        :step="1"
                        v-model="formData.sort"
                        style="width: 100%"
                        clearable
                        placeholder="请输入"
                    />
                    <div class="form-tips">默认为0， 只能为大于0的整数。值越大越排前显示。</div>
                </div>
            </el-form-item>
            <el-form-item label="真题题号" prop="real_no">
                <div style="width: 100%">
                    <el-input-number
                        :min="0"
                        :step="1"
                        v-model="formData.real_no"
                        style="width: 100%"
                        clearable
                        placeholder="填写历年真题中的题号，0表示非真题"
                    />
                    <div class="form-tips">仅数字；用于历年真题组卷时排序。0表示非真题。</div>
                </div>
            </el-form-item>
            <el-form-item label="试题积分" prop="integral">
                <div style="width: 100%">
                    <el-input-number
                        :min="0"
                        :max="100"
                        :step="0.5"
                        style="width: 100%"
                        v-model="formData.integral"
                        clearable
                        placeholder="请输入"
                    />
                    <div class="form-tips">
                        默认为0， 可以为0-100之间的小数（如1.0、1.5、2.0、2.5）。
                    </div>
                </div>
            </el-form-item>
            <el-form-item label="试题分值" prop="score">
                <div style="width: 100%">
                    <el-input-number
                        :min="0"
                        :max="100"
                        :step="0.5"
                        style="width: 100%"
                        v-model="formData.score"
                        clearable
                        placeholder="请输入"
                    />
                    <div class="form-tips">默认为2，可以为2-100之间的小数（如2.0、2.5、3.0）。</div>
                </div>
            </el-form-item>
            <el-form-item label="启用状态" prop="is_show">
                <el-radio-group v-model="formData.is_show" placeholder="请选择">
                    <el-radio
                        v-for="(item, index) in dictData.show_status"
                        :key="index"
                        :value="parseInt(item.value)"
                        :label="parseInt(item.value)"
                    >
                        {{ item.name }}
                    </el-radio>
                </el-radio-group>
            </el-form-item>
            <el-form-item label="试题难度" prop="exam_level">
                <el-radio-group v-model="formData.exam_level" placeholder="请选择试题难度">
                    <el-radio
                        v-for="(item, index) in dictData.exam_level"
                        :key="index"
                        :value="parseInt(item.value)"
                        :label="parseInt(item.value)"
                    >
                        {{ item.name }}
                    </el-radio>
                </el-radio-group>
            </el-form-item>
            <el-form-item label="试题解析" prop="analysis">
                <editor v-model="formData.analysis" :height="300" width="100%" />
            </el-form-item>
            <el-form-item label="名师点评" prop="commentaries">
                <editor v-model="formData.commentaries" :height="300" width="100%" />
            </el-form-item>
            <el-form-item label="试题答案">
                <el-radio-group @change="optionCheck" v-model="formData.selectAnswer">
                    <div class="padding-right20 display-flex-start-center">
                        <el-radio
                            v-for="(item, index) in formData.option"
                            :key="item.check + index"
                            :value="item.check"
                            :label="item.title"
                            size="large"
                            name="option_check"
                        />
                    </div>
                </el-radio-group>
            </el-form-item>
            <div class="display-flex-start-center">
                <el-button type="primary" @click="saveForm">保存试题</el-button>
                <el-button type="warning">重置数据</el-button>
            </div>
        </el-form>
    </div>
</template>

<script setup lang="ts">
import type { FormInstance } from 'element-plus'
import { ElMessage } from 'element-plus'

import { apiTenantExamChapterTree } from '@/api/exam/tenant_exam_chapter'
import { apiTenantExamLabelLists } from '@/api/exam/tenant_exam_label'
import {
    apiTenantExamQuestionAdd,
    apiTenantExamQuestionDetail,
    apiTenantExamQuestionEdit
} from '@/api/exam/tenant_exam_question'
import { useDictData } from '@/hooks/useDictOptions'
import { ExamOptionCheck } from '@/utils/enums'
import { isOptionChecked } from '@/utils/util'
interface Props {
    id?: number
    libraryUid: string
    isCopy?: boolean
}

const props = withDefaults(defineProps<Props>(), {
    isCopy: false
})

const emit = defineEmits(['success'])
const chapterList = reactive<any[]>([])
const labelList = reactive<any[]>([])

interface OptionItem {
    check: ExamOptionCheck
    title: string
    is_check: boolean
}

const formData = reactive({
    id: props.id || 0,
    library_uid: props.libraryUid,
    title: '',
    integral: 0,
    score: 2,
    analysis: '',
    commentaries: '',
    is_show: 1,
    sort: 0,
    real_no: 0,
    exam_level: 1,
    selectAnswer: '',
    exam_type: 3,
    chapter_uid: '',
    knowledge_uid: [] as string[],
    label_uid: [] as string[],
    answer: [] as string[],
    option: [
        {
            check: ExamOptionCheck.A,
            title: '正确',
            is_check: true
        },
        {
            check: ExamOptionCheck.B,
            title: '错误',
            is_check: false
        }
    ] as OptionItem[]
})
const { dictData } = useDictData('show_status,exam_level')
const formRef = shallowRef<FormInstance>()
const formRules = reactive<any>({
    title: [
        {
            required: true,
            message: '请输入试题题干',
            trigger: ['blur']
        }
    ],
    is_show: [
        {
            required: true,
            message: '请选择试题显示状态',
            trigger: ['blur']
        }
    ],
    sort: [
        {
            required: true,
            message: '请输入试题显示权重',
            trigger: ['blur']
        }
    ],
    // 试题积分，默认0分
    integral: [
        { required: true, message: '请输入试题积分', trigger: ['blur'] },
        { type: 'number', min: 0, max: 100, message: '积分范围为0-100', trigger: ['blur'] }
    ],
    score: [
        {
            required: true,
            message: '请输入试题分值',
            trigger: ['blur']
        },
        {
            type: 'number',
            message: '请输入大于等于2的数字',
            min: 2,
            max: 100
        }
    ],
    answer: [
        {
            required: true,
            message: '请选勾选题答案',
            trigger: ['blur']
        },
        {
            validator: (rule: any, value: string[], callback: any) => {
                if (value.length < 1) {
                    callback(new Error('请选勾选题答案'))
                } else {
                    callback()
                }
            },
            trigger: ['blur', 'change']
        }
    ],
    exam_level: [
        {
            required: true,
            message: '请勾选试题难度',
            trigger: ['blur']
        }
    ],
    chapter_uid: [{ required: true, message: '请选择试题章节', trigger: ['change'] }]
})

watch(
    () => props.id,
    (newValue, oldValue) => {
        console.log('新值:', newValue)
        console.log('旧值:', oldValue)
        if (newValue !== oldValue) {
            fetchQuestionDetail()
        }
    }
)

// 去除字符串首尾的空行和空格
// 去除字符串首尾的空行和空格，包括HTML空段落
const trimContent = (content: string): string => {
    if (!content) return content
    // 去除首尾空格和空行
    let trimmed = content.replace(/^[\s\n]+|[\s\n]+$/g, '')
    // 去除首尾的空段落（<p><br></p> 或 <p></p>）
    trimmed = trimmed.replace(/^(<p>\s*(<br\s*\/?>)?\s*<\/p>\s*)+/i, '')
    trimmed = trimmed.replace(/(\s*<p>\s*(<br\s*\/?>)?\s*<\/p>)+$/i, '')
    return trimmed
}

const saveForm = async () => {
    //console.log('saveForm', formData)
    // await formRef.value?.validate()
    const data = { ...formData } as any
    await formRef.value?.validate((valid: boolean) => {
        if (valid) {
            // 去除editor和exam-editor组件输入数据的首尾空格和空行
            data.title = trimContent(data.title)
            data.analysis = trimContent(data.analysis)
            data.commentaries = trimContent(data.commentaries)

            if (Array.isArray(data.label_uid)) {
                data.label_uid = data.label_uid.join(',')
            }
            if (Array.isArray(data.knowledge_uid)) {
                data.knowledge_uid = data.knowledge_uid.join(',')
            }
            
            // 根据isCopy和id判断操作类型
            if (props.isCopy) {
                // 复制操作，强制调用新增API
                data.id = 0
                apiTenantExamQuestionAdd(data)
            } else if (props.id) {
                // 编辑操作，保留原id
                apiTenantExamQuestionEdit(data)
            } else {
                // 新增操作，id设为0
                data.id = 0
                apiTenantExamQuestionAdd(data)
            }
            
            emit('success', data)
        } else {
            console.log('error submit!!', data)
        }
    })
}

const optionCheck = (check: string | number | boolean | undefined) => {
    formData.answer = [check as string]
}

interface QuestionDetailRes {
    option?: Array<{
        check: ExamOptionCheck
        title: string
        is_check: boolean
    }>
    knowledge_uid?: string | string[]
    label_uid?: string | string[]
    [key: string]: any
}

const fetchQuestionDetail = async () => {
    try {
        const res = (await apiTenantExamQuestionDetail({ id: props.id })) as QuestionDetailRes
        // 检查 res 是否存在
        if (res) {
            // 合并数据，确保数值类型正确
            Object.assign(formData, {
                ...res,
                // 确保积分和其他数值字段为数字类型
                integral: Number(res.integral) || 0,
                score: Number(res.score) || 2,
                sort: Number(res.sort) || 0,
                exam_level: Number(res.exam_level) || 1,
                real_no: Number(res.real_no) || 0,
                is_show: Number(res.is_show) || 1
            })
            // 检查 res.option 是否存在且为数组
            if (res.option && Array.isArray(res.option)) {
                // 根据is_check状态构建选中数组
                formData.answer = res.option
                    .filter((item: any) => isOptionChecked(item.is_check))
                    .map((item: any) => item.check)
                // 正确赋值 selectAnswer
                if (formData.answer.length > 0) {
                    formData.selectAnswer = formData.answer[0]
                }
                // 更新选项数据
                formData.option = res.option
            }

            // 处理知识点数据
            if (typeof res.knowledge_uid === 'string') {
                formData.knowledge_uid = res.knowledge_uid
                    .split(',')
                    .map((item: string) => item.trim())
            } else if (Array.isArray(res.knowledge_uid)) {
                formData.knowledge_uid = res.knowledge_uid
            } else {
                formData.knowledge_uid = []
            }

            // 处理标签数据
            if (typeof res.label_uid === 'string') {
                formData.label_uid = res.label_uid.split(',').map((item: string) => item.trim())
            } else if (Array.isArray(res.label_uid)) {
                formData.label_uid = res.label_uid
            }

            // 加载章节列表
            await fetchChapterList()
        }
    } catch (error) {
        console.error('获取试题详情失败:', error)
        ElMessage.error('获取试题详情失败')
    }
}

const fetchChapterList = async () => {
    try {
        const res = await apiTenantExamChapterTree({ library_uid: formData.library_uid })
        // 必须先清空再写入：Object.assign 到定长数组不会删除多余索引，
        // 换题库后旧章节会残留成可选项
        const lists = res?.lists || res?.data?.lists || []
        chapterList.length = 0
        chapterList.push(...lists)
    } catch (error) {
        console.error('获取章节数据失败:', error)
    }
}
// 处理章节选择变化
const handleChapterChange = (value: any) => {
    if (value) {
        formData.chapter_uid = value
        formData.knowledge_uid = []
    } else {
        console.error('chapter_uid赋值失败:')
    }
}

// 获取标签列表
const fetchLabelList = async () => {
    try {
        const res = await apiTenantExamLabelLists({
            library_uid: formData.library_uid
        })
        labelList.splice(0, labelList.length)
        if (res?.lists && Array.isArray(res.lists)) {
            res.lists.forEach((item: any) => {
                labelList.push({
                    label: item?.title || '',
                    value: item?.uid || ''
                })
            })
        } else {
            ElMessage.warning('未获取到标签数据')
        }
    } catch (error) {
        console.error('获取标签列表失败:', error)
        ElMessage.error('获取标签失败') // 新增：错误提示
    }
}
fetchLabelList()
fetchChapterList()
//判断如果是编辑，则加载试题详情
if (props.id) {
    fetchQuestionDetail()
}
</script>

<style scoped></style>
