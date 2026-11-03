<template>
    <div class="exam-container flex gap-4 h-full">
        <el-card class="exam-aside !border-none w-[160px] shrink-0" shadow="never">
            <el-menu class="exam-menu !border-r-0" :default-active="menuType">
                <el-menu-item index="category" @select="menuChange">
                    <el-icon><Collection /></el-icon>
                    <span>题库分类</span>
                </el-menu-item>
                <el-menu-item index="library" @select="menuChange">
                    <el-icon><Notebook /></el-icon>
                    <span>题库管理</span>
                </el-menu-item>
            </el-menu>
        </el-card>
        <div class="exam-main flex-1 min-w-0">
            <ExamCategory v-if="menuType === 'category'" />
            <ExamLibrary v-else-if="menuType === 'library'" />
        </div>
    </div>
</template>

<script lang="ts" setup name="examIndex">
import { Collection, Notebook } from '@element-plus/icons-vue'

import ExamCategory from './exam_category/index.vue'
import ExamLibrary from './tenant_exam_library/index.vue'

const menuType = ref('category')

const menuChange = (index: string) => {
    menuType.value = index
}
</script>
