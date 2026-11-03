<template>
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
    <!-- 顶部自定义导航开始-->
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
      <tn-nav-bar fixed alpha customBack>
        <template #back>
          <view
            class="tn-custom-nav-bar__back"
          >
            <text
              class="icon tn-icon-left"
              @click="goBack"
            />
            <text
              class="icon tn-icon-home-capsule-fill"
              @click="goHome"
            />
          </view>
        </template>
        <view class="tn-flex tn-flex-col-center tn-flex-row-center ">
          <text class="tn-text-bold tn-text-xl tn-color-white">
            资源预览
          </text>
        </view>
      </tn-nav-bar>
    </view>

    <!-- 内容区域开始-->
    <view class="tn-margin-top-xs"  :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- 加载中 -->
      <view v-if="loading" class="tn-flex tn-flex-col-center tn-flex-row-center tn-height-lg">
        <tn-loading type="circular-ring" :color="themeMainColor"></tn-loading>
        <text class="tn-margin-left-sm tn-color-grey">加载中...</text>
      </view>
      
      <!-- 图片预览 -->
      <view v-else-if="isImage" class="preview-image-container">
        <image 
          :src="previewUrl" 
          mode="aspectFit" 
          class="preview-image"
          @load="onImageLoad"
          @error="onImageError"
        />
      </view>
      
      <!-- 文档预览：下载后交给系统组件打开，避免 web-view 业务域名依赖 -->
      <view v-else-if="isDocument" class="tn-flex tn-flex-col-center tn-flex-row-center tn-height-lg">
        <text class="tn-icon-file-text tn-text-grey tn-text-2xl"></text>
        <text class="tn-margin-top-sm tn-color-grey">文档已打开</text>
        <view class="tn-flex tn-margin-top">
          <tn-button type="primary" plain size="small" @click="reopenDocument">再次打开</tn-button>
          <tn-button type="primary" plain size="small" class="tn-margin-left-sm" @click="copyPreviewUrl">复制链接</tn-button>
          <tn-button type="primary" plain size="small" class="tn-margin-left-sm" @click="goBack">返回</tn-button>
        </view>
      </view>

      <!-- 不支持的预览类型 -->
      <view v-else class="tn-flex tn-flex-col-center tn-flex-row-center tn-height-lg">
        <text class="tn-icon-file-text tn-text-grey tn-text-2xl"></text>
        <text class="tn-margin-top-sm tn-color-grey">暂不支持此类型资源的预览</text>
        <view class="tn-flex tn-margin-top">
          <tn-button type="primary" plain size="small" @click="copyPreviewUrl">复制链接</tn-button>
          <tn-button type="primary" plain size="small" class="tn-margin-left-sm" @click="goBack">返回</tn-button>
        </view>
      </view>
    </view>
    <!-- 内容区域结束 -->
  </view>
</template>

<script>
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'

export default {
  components: {
  },
  mixins: [template_page_mixin],
  data() {
    return {
      previewUrl: '',
      title: '',
      loading: true,
      isImage: false,
      isDocument: false
    }
  },
  onLoad(params) {
    // 获取预览链接和标题
    this.previewUrl = decodeURIComponent(params.url || '')
    this.title = decodeURIComponent(params.title || '资源预览')

    // 检测预览类型
    this.isImage = this.isImageUrl(this.previewUrl)
    this.isDocument = !this.isImage && this.isDocumentUrl(this.previewUrl)

    // 文档下载后交给系统组件打开，避免依赖 web-view 业务域名
    if (this.isDocument) {
      this.openDocument()
      return
    }

    // 延迟设置loading为false，避免页面闪烁
    setTimeout(() => {
      this.loading = false
    }, 300)
  },
  methods: {
    // 去掉查询参数与 hash，避免签名 URL 影响后缀判断
    getUrlPath(url) {
      return String(url || '').split('?')[0].split('#')[0].toLowerCase()
    },

    // 检测是否为图片链接
    isImageUrl(url) {
      if (!url) return false
      const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp']
      const path = this.getUrlPath(url)
      return imageExtensions.some(ext => path.endsWith(ext))
    },

    // 检测是否为 openDocument 支持的文档
    isDocumentUrl(url) {
      if (!url) return false
      const documentExtensions = ['.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.pdf']
      const path = this.getUrlPath(url)
      return documentExtensions.some(ext => path.endsWith(ext))
    },

    // 下载并打开文档
    openDocument() {
      if (!this.previewUrl) {
        this.loading = false
        this.isDocument = false
        return
      }

      this.loading = true
      uni.showLoading({ title: '正在打开', mask: true })
      uni.downloadFile({
        url: this.previewUrl,
        success: (res) => {
          if (res.statusCode !== 200) {
            this.handleDocumentError('下载失败，链接已复制')
            return
          }
          uni.openDocument({
            filePath: res.tempFilePath,
            fileType: this.getUrlPath(this.previewUrl).split('.').pop(),
            showMenu: true,
            success: () => {
              this.loading = false
            },
            fail: () => {
              this.handleDocumentError('打开失败，链接已复制')
            }
          })
        },
        fail: () => {
          this.handleDocumentError('下载失败，链接已复制')
        },
        complete: () => {
          uni.hideLoading()
        }
      })
    },

    reopenDocument() {
      this.openDocument()
    },

    handleDocumentError(message) {
      this.loading = false
      this.isDocument = false
      this.copyPreviewUrl(message)
    },

    copyPreviewUrl(message) {
      if (!this.previewUrl) {
        uni.showToast({ title: '资源链接为空', icon: 'none' })
        return
      }
      const toastText = typeof message === 'string' ? message : '链接已复制'
      uni.setClipboardData({
        data: this.previewUrl,
        success: () => {
          uni.showToast({ title: toastText, icon: 'none' })
        }
      })
    },

    // 图片加载成功
    onImageLoad() {
      this.loading = false
    },

    // 图片加载失败
    onImageError() {
      console.error('图片加载失败')
      this.loading = false
      this.isImage = false
    }
  }
}
</script>

<style lang="scss" scoped>
  @import "@/scss/custom_nav_bar.scss";
  
  .preview-image-container {
    width: 100%;
    min-height: calc(100vh - var(--custom-bar-height, 0px));
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f5f5f5;
  }
  
  .preview-image {
    width: 100%;
    max-height: calc(100vh - var(--custom-bar-height, 0px) - 20px);
  }
</style>
