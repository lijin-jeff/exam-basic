<template>
  <view class="container" :style="themeVars">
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
		<view class="tn-flex tn-flex-col-center tn-flex-row-center">
			<text class="tn-text-bold tn-text-xl tn-color-white">
			题库主页
			</text>
		</view>
		</tn-nav-bar>
	</view>

    <view class="page-body" :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- Banner：仅在有有效图片时渲染，避免空图占位撑出大片灰块 -->
      <view v-if="bannerList.length > 0" class="banner">
        <tn-swiper
          :list="bannerList"
          :height="320"
          :radius="20"
          mode="round"
        />
      </view>

      <!-- 题库信息 -->
      <view class="info-section">
        <view v-if="detailState === 'loading'" class="info-skeleton">
          <view class="skeleton-cover" />
          <view class="skeleton-main">
            <view class="skeleton-line skeleton-line--title" />
            <view class="skeleton-line" />
          </view>
        </view>
        <view v-else-if="detailState === 'error'" class="info-error">
          <text class="info-error__text">题库信息加载失败</text>
          <view
            class="info-error__btn"
            hover-class="info-error__btn--pressed"
            @click="fetchQuestionDetail"
          >重新加载</view>
        </view>
        <view v-else class="info-content">
          <image
            v-if="questionContent.image"
            class="info-cover"
            :src="questionContent.image"
            mode="aspectFill"
          />
          <view v-else class="info-cover info-cover--empty">
            <text class="info-cover__icon tn-icon tn-icon-book" />
          </view>
          <view class="info-main">
            <view class="info-title">{{ questionContent.title || '题库' }}</view>
            <view class="meta-info">
              <text class="meta-item">{{ questionContent.create_time || '时间未知' }}</text>
              <text class="meta-dot">·</text>
              <text class="meta-item">{{ questionCount }} 题</text>
              <text class="meta-dot">·</text>
              <text class="meta-item">来源 {{ questionContent.author || '官方' }}</text>
            </view>
          </view>
        </view>
      </view>

      <!-- 题库练习 -->
      <view class="practice-section">
        <view class="section-head">
          <text class="section-title">功能总览</text>
          <text class="section-sub">选择练习方式开始刷题</text>
        </view>
        <view v-if="menuItems.length > 0" class="grid">
          <view
            v-for="(item, index) in menuItems"
            :key="index"
            class="grid-item"
            hover-class="grid-item--pressed"
            hover-stay-time="80"
            @click="handleGridItemClick(item)"
          >
            <view class="grid-icon">
              <text
                class="tn-icon"
                :class="'tn-icon-' + (item.icon || 'help')"
                :style="{color: item.iconColor || '#4A90E2'}"
              />
            </view>
            <view class="grid-body">
              <text class="grid-title">{{ item.title || '功能' }}</text>
              <text class="grid-desc">{{ item.desc || '暂无描述' }}</text>
            </view>
          </view>
        </view>
        <view v-else class="no-data">
          <text>暂无可用功能</text>
        </view>
      </view>

      <view class="page-bottom-space" />
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import { resolveLibraryUid } from '@/util/currentSubject.js'
	export default {
		name: 'QuestionLib',
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				customerWechat: getApp().globalData.customerWechat,
				bannerList: [],
				questionUid: '',
				questionCount: 0, // 题库总题数				
				questionContent: {},
				practiceItems: [],
				detailState: 'loading' // loading / success / error
			}
		},
		computed: {
			// 只有带跳转地址（或顺序练习类型）的菜单项才可渲染/点击
			menuItems() {
				return (this.practiceItems || []).filter(item => item && (item.url || item.questions_type === 8))
			}
		},
		onLoad(option) {
		// 题库 uid：列表/搜索/分享入口带 uid；装修宫格直链不带参数时回退取当前科目题库
		this.questionUid = resolveLibraryUid(option)
		// 参数验证：回退后仍取不到题库才拦截返回
		if (!this.questionUid) {
			this.detailState = 'error'
			this.$func.showToast('题库信息错误')
			setTimeout(() => {
				uni.navigateBack()
			}, 1500)
			return
		}
		
		// 并行处理 API 请求，提高加载速度
		Promise.all([
			this.fetchQuestionDetail(),
			this.fetchQuestionMenu(),
			this.fetchBanner()
		]).finally(() => {
			// 所有请求完成后，可以在这里添加额外的处理逻辑
		})
		
		// 页面加载时开启分享功能（必须调用，否则非按钮组件无法触发分享）		
		// // 添加环境判断，确保只在微信小程序环境中执行		
		// // #ifdef MP-WEIXIN
		try {
			wx.showShareMenu({
				withShareTicket: true,
				menus: ['shareAppMessage', 'shareTimeline'] // 支持好友和朋友圈
			})
		} catch (error) {
			console.warn('开启分享功能失败', error)
		}
		// #endif
	},
		methods: {
			fetchQuestionDetail() {
				// 显示加载状态				
				uni.showLoading({
					title: '加载中..',
					mask: true
				})
				this.detailState = 'loading'
				
				// 题库详情走 questionlib/questionLibDetail；此前误用试题详情接口，必然取不到题库数据
				return this.$api.apiQuestionLibDetail({
					uid: this.questionUid
				}).then(res => {
					uni.hideLoading()
					if (res && res.code === 1 && res.data && res.data.uid) {
						this.questionContent = res.data
						this.questionCount = res.data.question_count || 0
						this.detailState = 'success'
					} else {
						this.detailState = 'error'
						this.$func.showToast((res && res.msg) || '获取题库信息失败')
					}
				}).catch(error => {
					uni.hideLoading()
					console.error('获取题库信息失败:', error)
					this.detailState = 'error'
					if (!this.$func.isRequestError(error)) {
						this.$func.showToast('网络错误，请检查网络连接后重试')
					}
				})
			},
			fetchQuestionMenu() {
				return this.$api.apiQuestionMenu({
					uid: this.questionUid
				}).then(res => {
					if (res.code === 1 && res.data) {
						this.practiceItems = Array.isArray(res.data) ? res.data : []
					} else {
						console.warn('获取功能菜单失败:', res.msg)
						this.practiceItems = []
					}
				}).catch(error => {
					console.error('获取功能菜单失败:', error)
					this.practiceItems = []
				})
			},
			fetchBanner() {
				return this.$api.apiImageConfig({
					type: 'image_banner',
					position: 'exam_menu_top',
					client: this.$func.currentPlatform()
				}).then(res => {
					if (res && res.code === 1 && res.data) {
						this.bannerList = (Array.isArray(res.data) ? res.data : [])
							.map(item => ({
								...item,
								// 确保image字段是字符串而不是对象
								image: typeof item.image === 'string' ? item.image : (item.image && item.image.url ? item.image.url : ''),
								// 添加默认标题，防止显示空值
								title: item.title || '题库推荐'
							}))
							// 无有效图源的轮播不渲染，避免只剩一片灰底和指示点
							.filter(item => !!item.image)
					} else {
						this.bannerList = []
					}
				}).catch(error => {
					console.error('获取Banner失败:', error)
					this.bannerList = []
				})
			},
			goBack() {
				uni.navigateBack();
			},
			
			handleGridItemClick(row) {
				if (!row) { return }
				if (row.questions_type === 8) {
					const url = `/subpages/exam/questionSetting?uid=${this.questionUid}&questions_type=${row.questions_type}&question_count=${this.questionCount}`
					this.$func.navigatorTo(url)
				} else if (row.url) {
					this.$func.navigatorTo(row.url)
				}
			},  
		triggerShare() {
			// 主动调用分享功能（需先通过 wx.showShareMenu 开启）
		},
		// 添加onShareAppMessage生命周期方法，这是微信小程序分享的标准方法		
		onShareAppMessage() {
			// 数据验证
			const title = this.questionContent && this.questionContent.title 
				? `分享题库 - ${this.questionContent.title}` 
				: '分享题库';
				
			const imageUrl = this.questionContent && this.questionContent.image 
				? this.questionContent.image 
				: 'https://datiqiniu.allpp.cn/static/userinfo_avatar.png';
				
			return {
				title,
				imageUrl,
				path: '/subpages/exam/questionContent?uid=' + this.questionUid,
			}
		},
		// 分享到朋友圈的自定义内容（可选）
		onShareTimeline() {
			// 数据验证
			const title = this.questionContent && this.questionContent.title 
				? `分享题库 - ${this.questionContent.title}` 
				: '分享题库';
				
			const imageUrl = this.questionContent && this.questionContent.image 
				? this.questionContent.image 
				: 'https://datiqiniu.allpp.cn/static/userinfo_avatar.png';
				
			return {
				title,
				imageUrl,
				path: '/subpages/exam/questionContent?uid=' + this.questionUid,
			};
		},
	},
}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	.container {
		min-height: 100vh;
		background-color: #F5F7FA;
	}
	.page-body {
		position: relative;
		z-index: 1;
	}

	/* 轮播：与卡片同宽，避免贴边 */
	.banner {
		padding: 20rpx 24rpx 0;
	}

	/* 题库信息卡 */
	.info-section {
		margin: 20rpx 24rpx;
		padding: 28rpx;
		background-color: #FFFFFF;
		border-radius: 20rpx;
		box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);
	}
	.info-content {
		display: flex;
		align-items: center;
	}
	.info-cover {
		flex-shrink: 0;
		width: 112rpx;
		height: 112rpx;
		margin-right: 24rpx;
		border-radius: 16rpx;
		background-color: #F2F5F9;
	}
	.info-cover--empty {
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.info-cover__icon {
		font-size: 48rpx;
		color: #C8D0DA;
	}
	.info-main {
		flex: 1;
		min-width: 0;
	}
	.info-title {
		font-size: 34rpx;
		font-weight: 600;
		color: #1F2937;
		line-height: 1.4;
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
	}
	.meta-info {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		margin-top: 12rpx;
		font-size: 24rpx;
		color: #9AA3AF;
	}
	.meta-item {
		max-width: 100%;
	}
	.meta-dot {
		margin: 0 10rpx;
		color: #D0D5DD;
	}

	/* 信息骨架屏 */
	.info-skeleton {
		display: flex;
		align-items: center;
	}
	.skeleton-cover {
		width: 112rpx;
		height: 112rpx;
		margin-right: 24rpx;
		border-radius: 16rpx;
		background: #F2F4F7;
	}
	.skeleton-main {
		flex: 1;
	}
	.skeleton-line {
		height: 24rpx;
		width: 55%;
		margin-top: 16rpx;
		border-radius: 12rpx;
		background: #F2F4F7;
	}
	.skeleton-line--title {
		height: 34rpx;
		width: 80%;
		margin-top: 0;
	}

	/* 信息加载失败 */
	.info-error {
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 24rpx 0;
	}
	.info-error__text {
		font-size: 28rpx;
		color: #6B7280;
	}
	.info-error__btn {
		margin-top: 20rpx;
		padding: 12rpx 40rpx;
		font-size: 26rpx;
		color: #FFFFFF;
		background: var(--theme-main, #{$view-theme});
		border-radius: 999rpx;
	}
	.info-error__btn--pressed {
		opacity: 0.85;
	}

	/* 功能总览 */
	.practice-section {
		margin: 0 24rpx;
		padding: 28rpx;
		background-color: #FFFFFF;
		border-radius: 20rpx;
		box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);
	}
	.section-head {
		margin-bottom: 24rpx;
	}
	.section-title {
		display: block;
		font-size: 32rpx;
		font-weight: 600;
		color: #1F2937;
	}
	.section-sub {
		display: block;
		margin-top: 8rpx;
		font-size: 24rpx;
		color: #9AA3AF;
	}
	.grid {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}
	.grid-item {
		display: flex;
		align-items: center;
		width: calc(50% - 10rpx);
		margin-bottom: 20rpx;
		padding: 24rpx;
		box-sizing: border-box;
		background: #F7F9FC;
		border-radius: 16rpx;
	}
	.grid-item--pressed {
		background: #EEF2F7;
	}
	.grid-icon {
		flex-shrink: 0;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 64rpx;
		height: 64rpx;
		margin-right: 16rpx;
		background: #FFFFFF;
		border-radius: 16rpx;
		font-size: 34rpx;
	}
	.grid-body {
		flex: 1;
		min-width: 0;
	}
	.grid-title {
		display: block;
		font-size: 28rpx;
		font-weight: 500;
		color: #303133;
		line-height: 1.4;
	}
	.grid-desc {
		display: block;
		margin-top: 6rpx;
		font-size: 22rpx;
		color: #9AA3AF;
		line-height: 1.4;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.no-data {
		display: flex;
		justify-content: center;
		align-items: center;
		padding: 60rpx 0;
		font-size: 26rpx;
		color: #9AA3AF;
	}

	.page-bottom-space {
		height: calc(40rpx + env(safe-area-inset-bottom));
	}
</style>


