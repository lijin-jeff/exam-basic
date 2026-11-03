<template>
    <div class="tn-icon-picker flex items-center">
        <div
            class="tn-trigger"
            :class="{ 'is-disabled': disabled }"
            :title="modelValue || '选择字体图标'"
            @click="open"
        >
            <i v-if="modelValue" :class="'tn-icon-' + modelValue" />
            <icon v-else name="el-icon-Plus" :size="16" />
        </div>
        <el-button v-if="modelValue && !disabled" link type="primary" class="ml-2" @click="clear">
            清空
        </el-button>

        <el-dialog
            v-model="visible"
            title="选择字体图标（tn-icon）"
            width="720px"
            append-to-body
        >
            <el-input v-model="keyword" placeholder="搜索图标名或中文关键词（如：客服、二维码、tel）" clearable class="mb-3" />
            <div class="tn-grid">
                <div
                    v-for="e in filtered"
                    :key="e.name"
                    class="tn-cell"
                    :class="{ active: e.name === modelValue }"
                    :title="e.name"
                    @click="pick(e.name)"
                >
                    <i :class="'tn-icon-' + e.name" />
                    <span class="tn-name">{{ e.name }}</span>
                    <span v-if="e.zh" class="tn-zh">{{ e.zh }}</span>
                </div>
                <div v-if="!filtered.length" class="w-full py-6 text-center text-tx-secondary">
                    无匹配图标
                </div>
            </div>
            <template #footer>
                <el-button @click="visible = false">取消</el-button>
            </template>
        </el-dialog>
    </div>
</template>

<script lang="ts" setup>
// 引入 tn-icon 字体（字形来自 alicdn，与小程序同源），使后台可可视化预览/选择字体图标
import '@/assets/tnicon/iconfont.css'

import { tnIconNames } from '@/assets/tnicon/names'
import { tnIconTokenZh } from '@/assets/tnicon/zh'

const props = defineProps({
    modelValue: { type: String, default: '' },
    disabled: { type: Boolean, default: false }
})
const emit = defineEmits<{
    (e: 'update:modelValue', v: string): void
    (e: 'change', v: string): void
}>()

const visible = ref(false)
const keyword = ref('')

// 归一化：忽略大小写、连字符、下划线与空格，实现模糊匹配（如 "servicefill" 命中 "service-fill"）
const normalize = (s: string) => (s || '').toLowerCase().replace(/[\s\-_]/g, '')

// 每个图标：name=英文名，zh=中文关键词（按 '-' 分词翻译），hay=归一化检索文本（英文名 + 中文）
const entries = tnIconNames.map((name) => {
    const zh = name
        .split('-')
        .map((t) => tnIconTokenZh[t] || '')
        .filter(Boolean)
        .join(' ')
    return { name, zh, hay: normalize(name + ' ' + zh) }
})

const filtered = computed(() => {
    const kws = keyword.value
        .trim()
        .toLowerCase()
        .split(/\s+/)
        .filter(Boolean)
    if (!kws.length) return entries
    // 多关键词 AND 匹配；中文/英文、完整/部分均可命中（连字符与空格不敏感）
    return entries.filter((e) => kws.every((k) => e.hay.includes(normalize(k))))
})

const open = () => {
    if (!props.disabled) visible.value = true
}
const pick = (n: string) => {
    emit('update:modelValue', n)
    emit('change', n)
    visible.value = false
}
const clear = () => {
    emit('update:modelValue', '')
    emit('change', '')
}
</script>

<style scoped>
.tn-trigger {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px dashed var(--el-border-color);
    border-radius: 4px;
    background: var(--el-fill-color-light);
    cursor: pointer;
    font-size: 26px;
    line-height: 1;
    color: var(--el-text-color-regular);
}
.tn-trigger:hover {
    border-color: var(--el-color-primary);
    color: var(--el-color-primary);
}
.tn-trigger.is-disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.tn-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    max-height: 420px;
    overflow: auto;
}
.tn-cell {
    width: 84px;
    padding: 6px 4px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    border: 1px solid var(--el-border-color);
    border-radius: 4px;
    cursor: pointer;
}
.tn-cell:hover {
    border-color: var(--el-color-primary);
}
.tn-cell i {
    font-size: 20px;
    line-height: 1;
}
.tn-cell .tn-name {
    font-size: 10px;
    color: var(--el-text-color-secondary);
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tn-cell .tn-zh {
    font-size: 10px;
    line-height: 1.2;
    color: var(--el-text-color-placeholder);
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tn-cell.active .tn-zh {
    color: inherit;
}
.tn-cell.active {
    border-color: var(--el-color-primary);
    color: var(--el-color-primary);
}
</style>
