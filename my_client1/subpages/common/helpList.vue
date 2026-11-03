<template>
  <view class="template-help tn-safe-area-inset-bottom" :style="themeVars">
    <!-- 顶部自定义导航（.tn-navbg 自带渐变动画底，白色标题可直接显示） -->
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
      <tn-nav-bar fixed alpha customBack>
        <template #back>
          <view class="tn-custom-nav-bar__back">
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
        <view class="tn-flex tn-flex-col-center tn-flex-row-center">
          <text class="tn-text-bold tn-text-xl tn-color-white">
            在线帮助
          </text>
        </view>
      </tn-nav-bar>
    </view>

    <view
      class="help-body"
      :style="{paddingTop: vuex_custom_bar_height + 'px'}"
    >
      <!-- 分组标题：参考图鸟圈子模板的「分组名 + 条目 + 右箭头 + 间隔线」结构 -->
      <view class="help-group">
        <text class="help-group__title">常见问题</text>
        <text
          v-if="!loading && !loadError && helpList.length"
          class="help-group__count"
        >
          共 {{ helpList.length }} 条
        </text>
      </view>

      <!-- 加载态：行内骨架占位，不再用全屏 uni.showLoading 遮罩 -->
      <view
        v-if="loading"
        class="help-card"
      >
        <view
          v-for="n in 4"
          :key="n"
          class="help-row help-row--skeleton"
        >
          <view class="help-skeleton__index" />
          <view class="help-skeleton__line" />
        </view>
      </view>

      <!-- 失败态：给出重试入口，避免整页空白 -->
      <view
        v-else-if="loadError"
        class="help-state"
      >
        <tn-empty
          mode="network"
          text="加载失败，请稍后重试"
          text-size="28"
        />
        <view
          class="help-retry"
          @click="fetchHelpList"
        >
          重新加载
        </view>
      </view>

      <!-- 空态 -->
      <view
        v-else-if="helpList.length === 0"
        class="help-state"
      >
        <tn-empty
          mode="list"
          text="暂无帮助文档"
          text-size="28"
        />
      </view>

      <!-- 列表 -->
      <view
        v-else
        class="help-card"
      >
        <view
          v-for="(item, index) in helpList"
          :key="index"
          class="help-row"
          @click="goContent(item)"
        >
          <view class="help-row__index">
            {{ index + 1 }}
          </view>
          <view class="help-row__title">
            {{ item.title }}
          </view>
          <view class="help-row__arrow tn-icon-right" />
        </view>
      </view>
    </view>

    <!-- 底部客服条：未配置客服微信时不渲染，避免出现点了没内容的空白热区 -->
    <view
      v-if="customerWechat"
      class="help-contact tn-flex tn-flex-row-between tn-flex-col-center tn-padding tn-bg-white"
      @click="showModal"
    >
      <view class="tn-flex tn-flex-col-center tn-flex-row-left help-contact__left">
        <view class="user-pic">
          <view class="user-image">
            <view
              class="tn-shadow-blur"
              :style="'background-image:url(' + defaultAvatar + ');width:' + rpxSize(100) + ';height:' + rpxSize(100) + ';background-size:cover;'"
            />
          </view>
        </view>
        <view class="tn-padding-right tn-color-black">
          <view class="tn-padding-right tn-padding-left-sm">
            <text class="tn-text-lg tn-text-bold">
              {{ customerName }}
            </text>
            <text class="tn-padding-left-sm">
              {{ customerPosition }}
            </text>
          </view>
          <view class="tn-padding-right tn-padding-top-xs tn-padding-left-sm tn-text-ellipsis">
            <text class="tn-color-black tn-text-bold">
              {{ customerCompany }}
            </text>
          </view>
        </view>
      </view>
      <view class="help-contact__btn tn-flex tn-flex-col-center tn-flex-row-center tn-text-center">
        <view>
          <text
            class="tn-icon-wechat-fill help-contact__icon"
            style="font-size: 50rpx;"
          />
        </view>
        <view>
          <text class="tn-text-sm">
            联系客服
          </text>
        </view>
      </view>
    </view>

    <tn-modal
      v-model="show1"
      :custom="true"
    >
      <view class="custom-modal-content">
        <image
          :src="serviceQrCode"
          mode="aspectFill"
          style="width: 100%;"
          @tap="previewQRCodeImage"
        />
        <view
          class="tn-text-center tn-padding-top"
          @click="copyWechat"
        >
          <text>
            客服微信：{{ customerWechat }}
          </text>
          <text class="tn-color-blue--disabled tn-padding-left-xs tn-text-df tn-icon-copy" />
        </view>
        <view class="tn-text-center tn-padding-top tn-text-lg">
          点击上图，可识别微信二维码
        </view>
      </view>
    </tn-modal>

    <view class="tn-tabbar-height" />
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'

	export default {
		name: 'TemplateHelp',
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				serviceQrCode: getApp().globalData.serviceQrCode,
				customerWechat: getApp().globalData.customerWechat,
				customerName: getApp().globalData.customerName,
				customerCompany: getApp().globalData.customerCompany,
				customerPosition: getApp().globalData.customerPosition,
				copyright: getApp().globalData.copyRight,
				defaultAvatar: getApp().globalData.defaultAvatar,
				show1: false,
				// 帮助文档列表（接口返回平铺结构 {id, image, title, create_time}，无分类字段）
				// 之前这里放了一条「分类名称/文章标题」的假数据，接口返回前会先渲染出假条目
				helpList: [],
				loading: true,
				loadError: false,
			}
		},
		onLoad() {
			this.fetchHelpList()
			// #ifdef MP-WEIXIN
			this.$tn.mpShare = {
				share: true,
			}
			if (!this.$tn.mpShare.share) {
				uni.hideShareMenu()
			} else {
				uni.showShareMenu({
					withShareTicket: true,
					menus: ['shareAppMessage', 'shareTimeline']
				})
			}
			// #endif
		},
		onShow() {
			// 客服配置由 App 启动时异步下发，data 里的快照可能取到空值，每次显示补一次
			this.refreshCustomerInfo()
		},
		methods: {
			// 刷新客服相关全局配置（globalData 非响应式，需显式回写）
			refreshCustomerInfo() {
				const g = getApp().globalData || {}
				if (g.serviceQrCode) this.serviceQrCode = g.serviceQrCode
				if (g.customerWechat) this.customerWechat = g.customerWechat
				if (g.customerName) this.customerName = g.customerName
				if (g.customerCompany) this.customerCompany = g.customerCompany
				if (g.customerPosition) this.customerPosition = g.customerPosition
				if (g.defaultAvatar) this.defaultAvatar = g.defaultAvatar
			},
			// 获取帮助文档列表
			fetchHelpList() {
				this.loading = true
				this.loadError = false
				// apiHelpList 内部已 catch 并返回 { code: -1, data: [] }，
				// 因此这里必须判 code，否则失败会被当成「暂无数据」
				this.$api.apiHelpList().then(res => {
					if (res && res.code === 1 && Array.isArray(res.data)) {
						this.helpList = res.data
						this.loadError = false
					} else {
						this.helpList = []
						this.loadError = true
					}
					this.loading = false
				}).catch(() => {
					this.helpList = []
					this.loading = false
					this.loadError = true
				})
			},
			// 进入帮助详情
			goContent(item) {
				if (!item || !item.id) return
				uni.navigateTo({
					url: '/subpages/common/helpContent?id=' + item.id,
					fail: () => uni.showToast({ title: '打开失败', icon: 'none' })
				})
			},
			// 复制微信
			copyWechat() {
				this.$func.setClipboardData(this.customerWechat)
			},
			// 预览客服二维码
			previewQRCodeImage() {
				this.$func.previewQRCodeImage()
			},
			// 弹出模态框
			showModal() {
				this.openModal()
			},
			// 打开模态框
			openModal() {
				this.show1 = true
			}
		},
		// 注意：onShareAppMessage / onShareTimeline 是页面生命周期，必须与 methods 同级；
		// 之前写在 methods 内部不会被小程序识别，分享配置实际不生效
		onShareAppMessage() {
			return {
				title: '在线帮助',
				path: '/subpages/common/helpList',
				imageUrl: '',
				desc: '在线帮助文档分享'
			}
		},
		onShareTimeline() {
			return {
				title: '在线帮助',
				query: '',
				imageUrl: ''
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

	.help-body {
		min-height: 60vh;
	}

	/* 分组标题 */
	.help-group {
		display: flex;
		flex-direction: row;
		align-items: center;
		justify-content: space-between;
		padding: 30rpx 30rpx 16rpx;
	}

	.help-group__title {
		font-size: 32rpx;
		font-weight: bold;
		color: #333333;
	}

	.help-group__count {
		font-size: 24rpx;
		color: #999999;
	}

	/* 列表卡片 */
	.help-card {
		background-color: #FFFFFF;
		border-radius: 20rpx;
		margin: 0 24rpx;
		padding: 0 24rpx;
		box-shadow: 0rpx 0rpx 40rpx 0rpx rgba(0, 0, 0, 0.04);
	}

	.help-row {
		display: flex;
		flex-direction: row;
		align-items: center;
		min-height: 100rpx;
		border-bottom: 1rpx solid #F8F9FB;
	}

	.help-row:last-child {
		border-bottom: none;
	}

	.help-row:active {
		background-color: #F7F8FA;
	}

	/* 序号圆徽：主题色跟随后台「前端风格」，CSS 变量缺失时用 $view-theme 兜底 */
	.help-row__index {
		flex-shrink: 0;
		width: 44rpx;
		height: 44rpx;
		line-height: 44rpx;
		margin-right: 20rpx;
		border-radius: 50%;
		text-align: center;
		font-size: 24rpx;
		color: #FFFFFF;
		background-color: var(--theme-main, #{$view-theme});
	}

	.help-row__title {
		flex: 1;
		min-width: 0;
		font-size: 28rpx;
		color: #333333;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.help-row__arrow {
		flex-shrink: 0;
		margin-left: 16rpx;
		font-size: 26rpx;
		color: #BBBBBB;
	}

	/* 骨架行 */
	.help-row--skeleton {
		background-color: transparent;
	}

	.help-skeleton__index {
		flex-shrink: 0;
		width: 44rpx;
		height: 44rpx;
		margin-right: 20rpx;
		border-radius: 50%;
		background-color: #F0F1F5;
	}

	.help-skeleton__line {
		flex: 1;
		height: 28rpx;
		border-radius: 8rpx;
		background-color: #F0F1F5;
	}

	/* 空态 / 失败态 */
	.help-state {
		padding: 60rpx 0 40rpx;
	}

	.help-retry {
		margin: 30rpx auto 0;
		width: 220rpx;
		height: 68rpx;
		line-height: 68rpx;
		text-align: center;
		font-size: 26rpx;
		color: #FFFFFF;
		border-radius: 100rpx;
		background-color: var(--theme-main, #{$view-theme});
	}

	.help-retry:active {
		opacity: 0.85;
	}

	/* 用户头像 */
	.user-image {
		width: 90rpx;
		height: 90rpx;
		position: relative;
	}

	.user-pic {
		background-size: cover;
		background-repeat: no-repeat;
		background-position: top;
		border-radius: 50%;
		overflow: hidden;
		background-color: #FFFFFF;
	}

	/* 底部客服条 */
	.help-contact {
		position: fixed;
		background-color: rgba(255, 255, 255, 0.92);
		box-shadow: 0rpx 0rpx 30rpx 0rpx rgba(0, 0, 0, 0.07);
		bottom: 0;
		width: 100%;
		transition: all 0.25s ease-out;
		z-index: 100;
	}

	/* 头像与文字之间留出自适应间距，避免窄屏挤压 */
	.help-contact__left {
		flex: 1;
		min-width: 0;
	}

	.help-contact__icon {
		color: #1AAD19;
	}

	.help-contact__btn {
		flex-shrink: 0;
		padding-left: 20rpx;
	}

	/* 底部占位：客服条隐藏时也不需要留白 */
	.tn-tabbar-height {
		min-height: 120rpx;
		height: calc(140rpx + env(safe-area-inset-bottom) / 2);
		height: calc(140rpx + constant(safe-area-inset-bottom));
	}
</style>
