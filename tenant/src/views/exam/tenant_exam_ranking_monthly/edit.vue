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
                <el-form-item label="用户ID">
                    <el-input v-model="formData.user_id" disabled />
                </el-form-item>
                <el-form-item label="统计月份">
                    <el-input :model-value="monthText" disabled />
                </el-form-item>
                <el-form-item label="答题总数" prop="total_count">
                    <el-input-number
                        class="!w-full"
                        v-model="formData.total_count"
                        :min="0"
                        :precision="0"
                        :controls="false"
                    />
                </el-form-item>
                <el-form-item label="答对题数" prop="correct_count">
                    <el-input-number
                        class="!w-full"
                        v-model="formData.correct_count"
                        :min="0"
                        :precision="0"
                        :controls="false"
                    />
                </el-form-item>
                <el-form-item label="正确率(%)" prop="accuracy">
                    <el-input-number
                        class="!w-full"
                        v-model="formData.accuracy"
                        :min="0"
                        :max="100"
                        :precision="2"
                        :controls="false"
                    />
                </el-form-item>
                <el-form-item label="积分" prop="integral">
                    <el-input-number
                        class="!w-full"
                        v-model="formData.integral"
                        :min="0"
                        :precision="0"
                        :controls="false"
                    />
                </el-form-item>
                <el-form-item label="排名" prop="ranking">
                    <el-input-number
                        class="!w-full"
                        v-model="formData.ranking"
                        :min="0"
                        :precision="0"
                        :controls="false"
                    />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>

<script lang="ts" setup name="tenantExamRankingMonthlyEdit">
import type { FormInstance } from 'element-plus'

import { apiTenantExamRankingMonthlyEdit } from '@/api/exam/rank/tenant_exam_ranking'
import Popup from '@/components/popup/index.vue'

const emit = defineEmits(['success', 'close'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const mode = ref('add')

// 弹窗标题
const popupTitle = computed(() => {
    return '编辑每月答题排行榜（按月更新）'
})

// 表单数据
const formData = reactive({
    id: '',
    user_id: '',
    year: '',
    month: '',
    total_count: 0,
    correct_count: 0,
    accuracy: 0,
    integral: 0,
    ranking: 0
})

// 统计月份展示
const monthText = computed(() => {
    if (!formData.year || !formData.month) return '-'
    return `${formData.year}-${String(formData.month).padStart(2, '0')}`
})

// 表单验证
const formRules = reactive<any>({
    total_count: [{ required: true, message: '请输入答题总数', trigger: ['blur'] }],
    correct_count: [{ required: true, message: '请输入答对题数', trigger: ['blur'] }],
    accuracy: [{ required: true, message: '请输入正确率', trigger: ['blur'] }],
    integral: [{ required: true, message: '请输入积分', trigger: ['blur'] }],
    ranking: [{ required: true, message: '请输入排名', trigger: ['blur'] }]
})

// 重置表单数据
const resetFormData = () => {
    formData.id = ''
    formData.user_id = ''
    formData.year = ''
    formData.month = ''
    formData.total_count = 0
    formData.correct_count = 0
    formData.accuracy = 0
    formData.integral = 0
    formData.ranking = 0
}

// 获取详情
const setFormData = async (data: Record<any, any>) => {
    for (const key in formData) {
        if (data[key] != null && data[key] != undefined) {
            //@ts-ignore
            formData[key] = data[key]
        }
    }
}

// 提交按钮
const handleSubmit = async () => {
    await formRef.value?.validate()
    const data = { ...formData }
    await apiTenantExamRankingMonthlyEdit(data)
    popupRef.value?.close()
    emit('success')
}

// 打开弹窗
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
