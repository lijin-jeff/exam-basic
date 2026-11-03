<template>
    <div class="edit-popup">
        <popup
            ref="popupRef"
            :title="popupTitle"
            :async="true"
            width="550px"
            @confirm="handleSubmit"
            @close="handleClose"
        >
            <el-form ref="formRef" :model="formData" label-width="90px" :rules="formRules">
                <template v-if="mode === 'edit'">
                    <el-form-item label="用户昵称">
                        <el-input :model-value="formData.user_nickname" disabled />
                    </el-form-item>
                    <el-form-item v-if="formData.type === 1" label="关联试题">
                        <el-input :model-value="formData.qid_title" disabled />
                    </el-form-item>
                    <el-form-item v-if="formData.type === 2" label="关联文章">
                        <el-input :model-value="formData.qid_title" disabled />
                    </el-form-item>
                    <el-form-item v-if="formData.type === 3" label="关联资源">
                        <el-input :model-value="formData.qid_title" disabled />
                    </el-form-item>
                </template>
                <el-form-item label="评论内容" prop="content">
                    <el-input
                        v-model="formData.content"
                        clearable
                        placeholder="请输入评论内容"
                        type="textarea"
                        :rows="4"
                    />
                </el-form-item>
                <el-form-item label="状态" prop="status">
                    <el-switch
                        v-model="formData.status"
                        :active-value="1"
                        :inactive-value="0"
                    />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>

<script lang="ts" setup name="tenantExamCommentEdit">
import type { FormInstance } from 'element-plus'
import type { PropType } from 'vue'

import {
    apiTenantExamCommentAdd,
    apiTenantExamCommentDetail,
    apiTenantExamCommentEdit,
} from '@/api/exam/tenant_exam_comment'
import Popup from '@/components/popup/index.vue'

defineProps({
    dictData: {
        type: Object as PropType<Record<string, any[]>>,
        default: () => ({})
    }
})
const emit = defineEmits(['success', 'close'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const mode = ref('add')

// 弹窗标题
const popupTitle = computed(() => {
    return mode.value == 'edit' ? '编辑评论' : '新增评论'
})

// 表单数据
const formData = reactive({
    id: '',
    user_id: '',
    qid: '',
    pid: '',
    type: 1,
    content: '',
    ip: '',
    status: 1 as number | string,
    user_nickname: '',
    qid_title: ''
})

// 重置表单数据
const resetFormData = () => {
    formData.id = ''
    formData.user_id = ''
    formData.qid = ''
    formData.pid = ''
    formData.type = 1
    formData.content = ''
    formData.ip = ''
    formData.status = 1
    formData.user_nickname = ''
    formData.qid_title = ''
}

// 表单验证
const formRules = reactive<any>({
    content: [
        {
            required: true,
            message: '请输入评论内容',
            trigger: ['blur']
        }
    ],
    status: [
        {
            required: true,
            message: '请选择状态',
            trigger: ['blur']
        }
    ]
})

// 获取详情
const setFormData = async (data: Record<any, any>) => {
    if (mode.value === 'edit' && data.id) {
        try {
            const detail = await apiTenantExamCommentDetail({ id: data.id })
            Object.assign(formData, detail)
            if (formData.content) {
                formData.content = formData.content.replace(/<[^>]*>/g, '')
            }
        } catch (error) {
            Object.assign(formData, data)
        }
    } else {
        Object.assign(formData, data)
    }
}

// 提交按钮
const handleSubmit = async () => {
    await formRef.value?.validate()
    const submitData: Record<string, any> = { ...formData }
    // 过滤只读展示字段
    delete submitData.user_nickname
    delete submitData.qid_title
    mode.value == 'edit'
        ? await apiTenantExamCommentEdit(submitData)
        : await apiTenantExamCommentAdd(submitData)
    popupRef.value?.close()
    emit('success')
}

//打开弹窗
const open = (type = 'add') => {
    mode.value = type
    resetFormData()
    formRef.value?.clearValidate()
    popupRef.value?.open()
}

// 关闭回调
const handleClose = () => {
    emit('close')
}

defineExpose({
    open,
    setFormData
})
</script>
