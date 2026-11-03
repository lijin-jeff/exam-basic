<template>
  <view class="template-content tn-safe-area-inset-bottom" :style="themeVars">
    <!-- 顶部自定义导航（.tn-navbg 自带渐变动画底） -->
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
          <text class="tn-text-bold tn-text-xl tn-color-white help-nav-title">
            {{ viewTitle }}
          </text>
        </view>
      </tn-nav-bar>
    </view>

    <view
      class="help-body"
      :style="{paddingTop: vuex_custom_bar_height + 'px'}"
    >
      <!-- 加载态 -->
      <view
        v-if="loading"
        class="help-card"
      >
        <view class="help-skeleton__title" />
        <view class="help-skeleton__line" />
        <view
          v-for="n in 5"
          :key="n"
          class="help-skeleton__text"
        />
      </view>

      <!-- 失败态：可重试 -->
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
          @click="reload"
        >
          重新加载
        </view>
      </view>

      <!-- 无内容（含 id 无效、文档已隐藏） -->
      <view
        v-else-if="!content.content"
        class="help-state"
      >
        <tn-empty
          mode="list"
          text="内容不存在或已下架"
          text-size="28"
        />
        <view
          class="help-back"
          @click="backToList"
        >
          返回帮助中心
        </view>
      </view>

      <!-- 正文卡片 -->
      <view
        v-else
        class="help-card"
      >
        <view class="help-title">
          {{ content.title }}
        </view>
        <view
          v-if="metaText"
          class="help-meta"
        >
          {{ metaText }}
        </view>
        <view
          v-if="metaText"
          class="help-divider"
        />
        <!-- 富文本：mp-html 已处理图片自适应与域名补全（后端 content 获取器已拼接文件域名） -->
        <mp-html :content="content.content" />
      </view>

      <!-- 兜底转化入口：帮助没解决时引导到装修好的客服页，避免在本页重复实现客服弹窗 -->
      <view
        v-if="!loading && content.content"
        class="help-feedback"
        @click="goService"
      >
        <text class="help-feedback__icon tn-icon-service-fill" />
        <text class="help-feedback__text">问题没解决？联系在线客服</text>
        <text class="help-feedback__arrow tn-icon-right" />
      </view>
    </view>

    <view class="tn-tabbar-height" />
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'

	export default {
		name: 'TemplateContent',
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				// 详情接口返回 {id,title,image,author,content,click_virtual,click_actual,create_time,update_time}
				// 之前默认值写着「文章标题 / <p>文章内容</p>」，接口返回前会闪出假内容
				content: {
					id: '',
					title: '',
					content: '',
					author: '',
					create_time: '',
					update_time: '',
					click_actual: 0,
					click_virtual: 0,
				},
				searchWhere: {},
				sence: '', // service_content:用户服务协议，privacy_content:用户隐私协议
				loading: true,
				loadError: false,
			}
		},
		computed: {
			// 协议场景下接口不返回标题，按 sence 兜底文案
			viewTitle() {
				if (this.content.title) return this.content.title
				if (this.sence === 'privacy_content') return '用户隐私协议'
				if (this.sence === 'service_content') return '用户服务协议'
				return '帮助详情'
			},
			// 协议接口 type 入参：后端拼的是 agreement.{type}_title / _content，
			// 所以合法值是 privacy / service（与 policyContent.vue 同约定）。
			// 旧写法直接把 sence（privacy_content）当 type 传，会去查 privacy_content_content 拿空内容；
			// 且调的是从未定义的 this.$api.apiPrivacyContent，一进协议分支就 TypeError
			policyType() {
				if (this.sence === 'privacy_content' || this.sence === 'privacy') return 'privacy'
				if (this.sence === 'service_content' || this.sence === 'service') return 'service'
				return this.sence
			},
			// 作者 · 更新时间 · 浏览量（浏览量后端未 append click 字段，前端按实际+虚拟合计）
			metaText() {
				const c = this.content || {}
				const parts = []
				if (c.author) parts.push(c.author)
				const t = c.update_time || c.create_time
				if (t) parts.push('更新于 ' + t)
				const views = Number(c.click_actual || 0) + Number(c.click_virtual || 0)
				if (views > 0) parts.push(views + ' 次浏览')
				return parts.join(' · ')
			}
		},
		onLoad(params) {
			const opt = params || {}
			this.searchWhere.id = opt.id || ''
			this.sence = opt.sence || ''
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
			this.loadContent()
		},
		methods: {
			loadContent() {
				this.loading = true
				this.loadError = false
				if (this.sence !== '') {
					this.getPrivacyContent()
					return
				}
				// apiHelpContent 在缺 id 时是 Promise.reject，页面此前没有 catch，
				// 装修直链/分享链接不带 id 进来会产生未捕获异常且整页卡在加载态
				if (!this.searchWhere.id) {
					this.loading = false
					this.loadError = false
					this.content = { ...this.content, title: '', content: '' }
					return
				}
				this.getDocumentContent()
			},
			reload() {
				this.loadContent()
			},
			getDocumentContent() {
				this.$api.apiHelpContent(this.searchWhere).then(res => {
					// 接口失败时 util 层返回 { code: -1, data: {} }，
					// 旧写法 if (res && res.data) 对空对象也成立，会把正文清成空且无提示
					if (res && res.code === 1 && res.data && res.data.content) {
						this.content = res.data
						this.loadError = false
					} else {
						this.loadError = !(res && res.code === 1)
						this.content = { ...this.content, content: '' }
					}
					this.loading = false
				}).catch(() => {
					this.loading = false
					this.loadError = true
				})
			},
			getPrivacyContent() {
				this.$api.apiPolicyContent({
					type: this.policyType
				}).then(res => {
					if (res && res.code === 1 && res.data && res.data.content) {
						this.content = {
							...this.content,
							content: res.data.content,
							title: res.data.title || this.viewTitle,
						}
						this.loadError = false
					} else {
						this.loadError = !(res && res.code === 1)
						this.content = { ...this.content, content: '' }
					}
					this.loading = false
				}).catch(() => {
					this.loading = false
					this.loadError = true
				})
			},
			backToList() {
				const pages = getCurrentPages()
				if (pages && pages.length > 1) {
					uni.navigateBack({ delta: 1 })
				} else {
					uni.redirectTo({ url: '/subpages/common/helpList' })
				}
			},
			goService() {
				uni.navigateTo({
					url: '/subpages/common/serviceQrCode',
					fail: () => uni.showToast({ title: '打开失败', icon: 'none' })
				})
			}
		},
		onShareAppMessage() {
			return {
				title: '向你分享' + this.content.title + '快去阅读',
				desc: '向你分享' + this.content.title + '快去阅读',
				path: `/subpages/common/helpContent?id=${this.searchWhere.id}&sence=${this.sence}`,
			}
		},
		onShareTimeline() {
			return {
				title: '向你分享' + this.content.title + '快去阅读',
				desc: '向你分享' + this.content.title + '快去阅读',
				query: `id=${this.searchWhere.id}&sence=${this.sence}`
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

	/* 导航标题过长时省略，避免挤出胶囊按钮 */
	.help-nav-title {
		max-width: 420rpx;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.help-body {
		min-height: 60vh;
		padding-bottom: 40rpx;
	}

	/* 正文卡片 */
	.help-card {
		background-color: #FFFFFF;
		border-radius: 20rpx;
		margin: 24rpx;
		padding: 32rpx 28rpx;
		box-shadow: 0rpx 0rpx 40rpx 0rpx rgba(0, 0, 0, 0.04);
	}

	.help-title {
		font-size: 34rpx;
		font-weight: bold;
		color: #333333;
		line-height: 1.5;
	}

	.help-meta {
		margin-top: 14rpx;
		font-size: 24rpx;
		color: #999999;
	}

	.help-divider {
		width: 100%;
		height: 1rpx;
		background-color: #F0F1F5;
		margin: 24rpx 0;
	}

	/* 骨架 */
	.help-skeleton__title {
		width: 50%;
		height: 36rpx;
		border-radius: 8rpx;
		background-color: #F0F1F5;
		margin-bottom: 20rpx;
	}

	.help-skeleton__line {
		width: 35%;
		height: 24rpx;
		border-radius: 8rpx;
		background-color: #F0F1F5;
		margin-bottom: 30rpx;
	}

	.help-skeleton__text {
		width: 100%;
		height: 24rpx;
		border-radius: 8rpx;
		background-color: #F5F6F8;
		margin-bottom: 18rpx;
	}

	/* 空态 / 失败态 */
	.help-state {
		padding: 80rpx 0 40rpx;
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

	.help-back {
		margin: 30rpx auto 0;
		width: 240rpx;
		height: 68rpx;
		line-height: 68rpx;
		text-align: center;
		font-size: 26rpx;
		color: #666666;
		border-radius: 100rpx;
		background-color: #F2F3F5;
	}

	/* 客服引导条 */
	.help-feedback {
		display: flex;
		flex-direction: row;
		align-items: center;
		background-color: #FFFFFF;
		border-radius: 20rpx;
		margin: 0 24rpx;
		padding: 26rpx 28rpx;
		box-shadow: 0rpx 0rpx 40rpx 0rpx rgba(0, 0, 0, 0.04);
	}

	.help-feedback:active {
		background-color: #F7F8FA;
	}

	.help-feedback__icon {
		flex-shrink: 0;
		font-size: 34rpx;
		margin-right: 16rpx;
		color: var(--theme-main, #{$view-theme});
	}

	.help-feedback__text {
		flex: 1;
		min-width: 0;
		font-size: 28rpx;
		color: #333333;
	}

	.help-feedback__arrow {
		flex-shrink: 0;
		margin-left: 16rpx;
		font-size: 26rpx;
		color: #BBBBBB;
	}

	.tn-tabbar-height {
		min-height: 40rpx;
		height: calc(40rpx + env(safe-area-inset-bottom) / 2);
	}
</style>
