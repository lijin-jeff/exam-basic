<template>
    <div class="flex flex-col flex-1">
        <div class="color-select flex flex-1">
            <el-color-picker
                v-model="color"
                :predefine="predefineColors"
                :disabled="disabled"
            ></el-color-picker>
            <el-input
                v-model="inputValue"
                class="mx-[10px] flex-1"
                type="text"
                placeholder="#01BEFF"
                :disabled="disabled"
                @change="handleInput"
            ></el-input>
            <el-button type="text" :disabled="disabled" @click="reset">重置</el-button>
        </div>
        <!-- 跟随主题色开关：打开即置空该字段，小程序端按「组件值 > 主题色 > 系统默认」回退 -->
        <div v-if="showFollow" class="flex items-center mt-[6px]">
            <el-switch
                v-model="isFollow"
                size="small"
                :disabled="disabled"
                @change="handleFollowChange"
            />
            <span class="text-xs text-txt-secondary ml-[6px]">跟随主题色</span>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useVModel } from '@vueuse/core'
import { ref, watch } from 'vue'

const props = defineProps({
    modelValue: {
        type: String,
        default: ''
    },
    resetColor: {
        type: String,
        default: ''
    },
    // 是否显示「跟随主题色」开关（可跟随主题色的组件色字段才打开）
    showFollow: {
        type: Boolean,
        default: false
    },
    // 关闭「跟随主题色」时的回填色（用各组件原本的默认色，避免回填成主色）
    fallbackColor: {
        type: String,
        default: ''
    },
    disabled: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits<{
    (event: 'update:modelValue', value: string): void
}>()

const color = useVModel(props, 'modelValue', emit)
const predefineColors = ['#FF2C3C', '#f7971e', '#fa444d', '#e0a356', '#2f80ed', '#2ec840']

// 输入框展示值与色值双向同步：取色器改动即时回填，手动输入在 change（失焦/回车）时校验后回写
const inputValue = ref('')
watch(
    color,
    (val) => {
        inputValue.value = val || ''
    },
    { immediate: true }
)

// 手动输入容错：自动补 #、支持 3/6 位十六进制、统一大写；非法输入回退当前色值
const handleInput = () => {
    const raw = (inputValue.value || '').trim()
    if (!raw) {
        color.value = ''
        return
    }
    const hex = raw.startsWith('#') ? raw : `#${raw}`
    if (!/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(hex)) {
        inputValue.value = color.value || ''
        return
    }
    // 3 位简写展开为 6 位：小程序端存在 hex + '1A' 拼透明度（8 位 hex）的用法，必须保证存 6 位
    color.value =
        hex.length === 4
            ? '#' + hex.slice(1).split('').map((c) => c + c).join('').toUpperCase()
            : hex.toUpperCase()
    inputValue.value = color.value
}

const reset = () => {
    color.value = props.resetColor
}

// 「跟随主题色」= 字段为空（''）；关闭开关时回填最近一次的非空颜色或组件默认色
const isFollow = ref(!props.modelValue)
const lastColor = ref(props.modelValue || '')
watch(
    () => props.modelValue,
    (val) => {
        if (val) {
            lastColor.value = val
            isFollow.value = false
        } else {
            isFollow.value = true
        }
    }
)
const handleFollowChange = (val: boolean | string | number) => {
    if (val) {
        color.value = ''
        return
    }
    color.value = lastColor.value || props.fallbackColor || props.resetColor || '#42B476'
}
</script>
