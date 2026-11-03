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
            <el-form
                class="ls-form"
                ref="formRef"
                :rules="rules"
                :model="formData"
                label-width="84px"
            >
                <el-form-item label="字典类型" prop="type_id">
                    <el-select
                        v-model="formData.type_id"
                        placeholder="请选择字典类型"
                        :disabled="mode === 'edit'"
                        @change="onTypeChange"
                    >
                        <el-option
                            v-for="item in dictTypes"
                            :key="item.id"
                            :label="`${item.name}（${item.type}）`"
                            :value="item.id"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="数据名称" prop="name">
                    <el-input v-model="formData.name" placeholder="请输入数据名称" clearable />
                </el-form-item>
                <el-form-item label="数据值" prop="value">
                    <el-input v-model="formData.value" placeholder="请输入数据值" clearable />
                </el-form-item>
                <el-form-item label="排序" prop="sort">
                    <div>
                        <el-input-number v-model="formData.sort" :min="0" :max="9999" />
                        <div class="form-tips">数值越大越排前</div>
                    </div>
                </el-form-item>
                <el-form-item label="状态" required prop="status">
                    <el-radio-group v-model="formData.status">
                        <el-radio :value="1">正常</el-radio>
                        <el-radio :value="0">停用</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="备注" prop="remark">
                    <el-input
                        v-model="formData.remark"
                        type="textarea"
                        :autosize="{ minRows: 4, maxRows: 6 }"
                        clearable
                        maxlength="200"
                        show-word-limit
                    />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>
<script lang="ts" setup>
import type { FormInstance } from 'element-plus'

import { dictDataAdd, dictDataDetail, dictDataEdit, dictTypeLists } from '@/api/setting/dict'
import Popup from '@/components/popup/index.vue'

const emit = defineEmits(['success', 'close'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const mode = ref('add')
const popupTitle = computed(() => {
    return mode.value == 'edit' ? '编辑字典数据' : '新增字典数据'
})

// 字典类型下拉
const dictTypes = ref<any[]>([])
const loadDictTypes = async () => {
    try {
        const data = await dictTypeLists({ page_type: 0 })
        dictTypes.value = data?.lists || []
    } catch {
        // 字典类型拉取失败时下拉为空，不阻断表单填写
    }
}

const formData = reactive({
    id: '',
    type_value: '',
    name: '',
    value: '',
    sort: 0,
    status: 1,
    remark: '',
    type_id: 0
})

const rules = {
    type_id: [
        {
            required: true,
            message: '请选择字典类型',
            trigger: ['change']
        }
    ],
    name: [
        {
            required: true,
            message: '请输入数据名称',
            trigger: ['blur']
        }
    ],
    value: [
        {
            required: true,
            message: '请输入数据值',
            trigger: ['blur']
        }
    ]
}

const onTypeChange = (val: number) => {
    const found = dictTypes.value.find(t => t.id === val)
    formData.type_value = found?.type || ''
}

// 重置表单数据
const resetFormData = () => {
    formData.id = ''
    formData.type_value = ''
    formData.name = ''
    formData.value = ''
    formData.sort = 0
    formData.status = 1
    formData.remark = ''
    formData.type_id = 0
}

const handleSubmit = async () => {
    await formRef.value?.validate()
    mode.value == 'edit' ? await dictDataEdit(formData) : await dictDataAdd(formData)
    popupRef.value?.close()
    emit('success')
}

const handleClose = () => {
    emit('close')
}

const open = async (type = 'add') => {
    mode.value = type
    resetFormData()
    await loadDictTypes()
    formRef.value?.clearValidate()
    popupRef.value?.open()
}

const setFormData = (data: Record<any, any>) => {
    for (const key in formData) {
        if (data[key] != null && data[key] != undefined) {
            //@ts-ignore
            formData[key] = data[key]
        }
    }
    // 如果只传了 type_id 但没传 type_value，自动补
    if (data.type_id && !data.type_value) {
        const found = dictTypes.value.find(t => t.id === data.type_id)
        if (found) formData.type_value = found.type
    }
}

const getDetail = async (row: Record<string, any>) => {
    const data = await dictDataDetail({ id: row.id })
    setFormData(data)
}

defineExpose({
    open,
    setFormData,
    getDetail
})
</script>
