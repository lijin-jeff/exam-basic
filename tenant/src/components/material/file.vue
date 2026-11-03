<template>
    <div>
        <div
            class="file-item relative"
            :style="{ height: height || fileSize, width: width || fileSize }"
        >
            <el-image class="image" v-if="type == 'image'" fit="contain" :src="uri"></el-image>
            <video class="video" v-else-if="type == 'video'" :src="uri"></video>
            <el-image class="image" v-else :src="fileIconUrl"></el-image>
            <div
                v-if="type == 'video'"
                class="absolute left-1/2 top-1/2 translate-x-[-50%] translate-y-[-50%] rounded-full w-5 h-5 flex justify-center items-center bg-[rgba(0,0,0,0.3)]"
            >
                <icon name="el-icon-CaretRight" :size="18" color="#fff" />
            </div>
            <slot></slot>
        </div>
    </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue'

import useAppStore from '@/stores/modules/app'

export default defineComponent({
    props: {
        // 图片地址
        uri: {
            type: String
        },
        // 图片尺寸
        fileSize: {
            type: String,
            default: '100px'
        },
        // 选择器尺寸-宽度（不传则是使用size
        width: {
            type: String,
            default: ''
        },
        // 选择器尺寸-高度（不传则是使用size
        height: {
            type: String,
            default: ''
        },
        // 文件类型
        type: {
            type: String,
            default: 'image'
        }
    },
    setup() {
        const appStore = useAppStore()
        // 非图片文件占位图：域名取后台配置的存储域名（oss_domain），不写死外部 CDN
        const fileIconUrl = computed(
            () => `${appStore.config.oss_domain || ''}/uploads/images/common/file_icon.png`
        )
        return { fileIconUrl }
    },
    emits: ['close']
})
</script>

<style scoped lang="scss">
.file-item {
    box-sizing: border-box;
    position: relative;
    border-radius: 4px;
    overflow: hidden;
    @apply bg-br-extra-light border border-br-extra-light;
    .image,
    .video {
        display: block;
        box-sizing: border-box;
        width: 100%;
        height: 100%;
    }
}
</style>
