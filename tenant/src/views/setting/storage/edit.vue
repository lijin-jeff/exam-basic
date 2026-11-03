<template>
    <div class="edit-popup">
        <popup
            ref="popupRef"
            title="设置存储"
            :async="true"
            width="550px"
            @confirm="handleSubmit"
            @close="handleClose"
        >
            <el-form ref="formRef" :model="formData" label-width="120px" :rules="formRules">
                <el-form-item label="存储方式" prop="engine">
                    <div>
                        <el-radio checked>{{ getStorageInfo?.name }} </el-radio>
                        <div class="form-tips">{{ getStorageInfo?.tips }}</div>
                    </div>
                </el-form-item>
                <el-form-item label=" 存储空间名称" prop="bucket">
                    <div class="flex-1">
                        <el-input
                            v-model="formData.bucket"
                            placeholder="请输入存储空间名称(Bucket)"
                            clearable
                        />
                    </div>
                </el-form-item>
                <el-form-item label="ACCESS_KEY" prop="access_key">
                    <el-input
                        v-model="formData.access_key"
                        placeholder="请输入ACCESS_KEY(AK)"
                        clearable
                    />
                </el-form-item>
                <el-form-item label="SECRET_KEY" prop="secret_key">
                    <el-input
                        v-model="formData.secret_key"
                        placeholder="请输入SECRET_KEY(SK)"
                        clearable
                    />
                </el-form-item>
                <el-form-item label="空间域名" prop="domain">
                    <div class="flex-1">
                        <div>
                            <el-input
                                v-model="formData.domain"
                                placeholder="请输入空间域名(Domain)"
                                clearable
                            />
                        </div>
                        <div class="form-tips">
                            请补全http://或https://，例如https://static.cloud.com
                        </div>
                    </div>
                </el-form-item>
                <el-form-item label="图片样式接口" prop="image_style">
                    <div class="flex-1">
                        <el-input
                            v-model="formData.image_style"
                            :placeholder="imageStylePlaceholder"
                            clearable
                        />
                        <div class="form-tips">
                            填写后访问图片时自动在地址后追加该参数（自动补?），留空则返回原图；仅对
                            jpg/png/webp 生效
                        </div>
                    </div>
                </el-form-item>
                <el-form-item
                    v-if="formData.engine == StorageEnum.QCLOUD"
                    label="REGION"
                    prop="region"
                >
                    <el-input v-model="formData.region" placeholder="请输入region" clearable />
                </el-form-item>
                <el-form-item label="状态" prop="status">
                    <el-radio-group v-model="formData.status">
                        <el-radio :value="0">关闭</el-radio>
                        <el-radio :value="1">开启</el-radio>
                    </el-radio-group>
                    <div class="form-tips">仅支持云存储，请先开启一个存储引擎再关闭其他引擎。</div>
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>
<script lang="ts" setup>
import type { FormInstance } from 'element-plus'

import { storageSetup } from '@/api/setting/storage'
import { storageDetail } from '@/api/setting/storage'
import Popup from '@/components/popup/index.vue'

enum StorageEnum {
    QINIU = 'qiniu', // 七牛云
    ALIYUN = 'aliyun', // 阿里云OSS
    QCLOUD = 'qcloud' // 腾讯云OSS
}

const emit = defineEmits(['success'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const formData = reactive({
    engine: '',
    bucket: '',
    access_key: '',
    secret_key: '',
    domain: '',
    image_style: '',
    region: '', // 腾讯云需要
    status: 0
})

const storageArr = [
    {
        name: '七牛云存储',
        type: StorageEnum.QINIU,
        tips: '切换七牛云存储后，素材库需要重新上传至七牛云'
    },
    {
        name: '阿里云OSS',
        type: StorageEnum.ALIYUN,
        tips: '切换阿里云OSS后，素材库需要重新上传至阿里云OSS'
    },
    {
        name: '腾讯云OSS',
        type: StorageEnum.QCLOUD,
        tips: '切换腾讯云OSS后，素材库需要重新上传至腾讯云OSS'
    }
]

const formRules = {
    bucket: [
        {
            required: true,
            message: '请输入存储空间名称',
            trigger: 'blur'
        }
    ],
    access_key: [
        {
            required: true,
            message: '请输入ACCESS_KEY',
            trigger: 'blur'
        }
    ],
    secret_key: [
        {
            required: true,
            message: '请输入SECRET_KEY',
            trigger: 'blur'
        }
    ],
    domain: [
        {
            required: true,
            message: '请输入空间域名',
            trigger: 'blur'
        }
    ],
    region: [
        {
            required: true,
            message: '请输入REGION',
            trigger: 'blur'
        }
    ]
}

const getStorageInfo = computed(() => {
    return storageArr.find((item) => item.type == formData.engine)
})

const imageStylePlaceholder = computed(() => {
    switch (formData.engine) {
        case StorageEnum.QINIU:
            return '如：imageView2/2/w/800'
        case StorageEnum.ALIYUN:
            return '如：x-oss-process=image/resize,w_800'
        case StorageEnum.QCLOUD:
            return '如：imageMogr2/thumbnail/800x'
        default:
            return '请输入图片样式接口'
    }
})

const handleSubmit = async () => {
    await formRef.value?.validate()
    await storageSetup(formData)
    popupRef.value?.close()
    emit('success')
}

const getDetail = async () => {
    const data = await storageDetail({
        engine: formData.engine
    })
    for (const key in data) {
        //@ts-ignore
        formData[key] = data[key]
    }
}

const open = (type: string) => {
    formData.engine = type
    popupRef.value?.open()
    getDetail()
}

const handleClose = () => {
    formRef.value?.resetFields()
}

defineExpose({
    open
})
</script>
