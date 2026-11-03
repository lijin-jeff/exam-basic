<template>
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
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
			题库列表
			</text>
		</view>
		</tn-nav-bar>
    </view>
    <view class="page-body" :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- 顶部搜索：固定导航下方，用等高占位撑开列表，避免遮挡首条 -->
      <view
        class="search-box"
        :style="{top: vuex_custom_bar_height + 'px'}"
      >
        <view
          class="search-box__category"
          hover-class="search-box__category--pressed"
          @click="showCategoryMenu = true"
        >
          <text class="tn-icon-menu" />
        </view>
        <view class="search-box__field">
          <text class="search-box__icon tn-icon-search" />
          <input
            v-model="queryParams.title"
            type="text"
            placeholder-class="plaClass"
            placeholder="搜索题库"
            class="search-box__input"
            confirm-type="search"
            @confirm="search"
          >
        </view>
        <view
          class="search-box__btn"
          hover-class="search-box__btn--pressed"
          @click="search"
        >搜索</view>
      </view>
      <view class="search-placeholder" />

      <view class="lib-list">
        <view
          v-for="it in questionList"
          :key="it.uid"
          class="lib-card"
          hover-class="lib-card--pressed"
          hover-stay-time="80"
          @click="tl('/subpages/exam/questionContent?uid=' + it.uid)"
        >
          <image
            v-if="it.image && !it._coverError"
            class="lib-cover"
            :src="it.image"
            mode="aspectFill"
            lazy-load
            @error="onCoverError(it)"
          />
          <view v-else class="lib-cover lib-cover--empty">
            <text class="lib-cover__icon tn-icon tn-icon-book" />
          </view>
          <view class="lib-main">
            <view class="lib-title clamp-text-2">{{ it.title }}</view>
            <view class="lib-meta">
              <view class="lib-meta__item lib-meta__item--subject">
                <text class="lib-meta__label">科目</text>
                <text class="lib-meta__value">{{ cateText(it) }}</text>
              </view>
              <view class="lib-meta__item lib-meta__item--time">
                <text class="lib-meta__icon tn-icon-time" />
                <text>{{ it.create_time || '--' }}</text>
              </view>
            </view>
          </view>
          <text class="lib-arrow tn-icon-right" />
        </view>
      </view>

      <!-- 首屏加载 -->
      <view v-if="loading && questionList.length === 0" class="list-tip">
        <tn-loading type="cycle" :color="themeMainColor" />
        <text class="list-tip__text">正在加载题库...</text>
      </view>
      <!-- 加载失败 -->
      <view v-else-if="loadError && questionList.length === 0" class="list-error">
        <text class="list-error__text">题库加载失败</text>
        <view
          class="list-error__btn"
          hover-class="list-error__btn--pressed"
          @click="search"
        >重新加载</view>
      </view>
      <!-- 空状态 -->
      <view v-else-if="!loading && questionList.length === 0" class="list-empty">
        <tn-empty
          mode="list"
          :text="queryParams.title ? '没有找到相关题库' : '暂无题库'"
        />
      </view>

      <!-- 加载更多提示 -->
      <view
        v-if="questionList.length > 0"
        class="load-more"
      >
        <text class="tn-color-gray">{{ loadMoreText }}</text>
      </view>
      
      <view class="tn-tabbar-height" />
    </view>
    <!-- 选择项-->
    <view class="">
      <tn-select
        v-model="showCategoryMenu"
        value-name="value"
        label-name="label"
        mode="multi-auto"
        :list="category"
        @confirm="categoryConfirm"
      />
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	export default {
		name: 'PageB',
		components: {},
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				queryParams: {
					page_no: 1,
					page_size: 20,
					title: '',
					cate_uid: '',
				},
				showCategoryMenu: false,
				questionList: [],
				category: [],
				// 分页状态
				loading: false, // 加载中
				hasMore: true, // 是否还有更多数据
				loadError: false, // 首屏/重新加载失败
			}
		},
		computed: {
			loadMoreText() {
				if (this.loading) return '加载中...'
				return this.hasMore ? '上拉加载更多' : '没有更多了'
			}
		},
		onLoad(option) {
			// #ifdef MP-WEIXIN
			this.$tn.mpShare = {
				share: true,
			}
			if (!this.$tn.mpShare.share) {
				uni.hideShareMenu()
			}
			// #endif
			this.fetchtCategory()
			this.fetchQuestionLibList()
		},
		methods: {
			search() {
				this.queryParams.page_no = 1
				this.questionList = []
				this.hasMore = true
				this.loadError = false
				this.fetchQuestionLibList()
			},
			categoryConfirm(e) {
				if (e.length) this.queryParams.cate_uid = e[e.length - 1].value
				this.search()
			},
			fetchtCategory() {
				this.$api.apiQuestionCategoryTree().then((res) => {
					if (res && res.code === 1) this.category = res.data || []
				}).catch(() => {})
			},
			// 封面加载失败时回退到占位图标，避免 image 无有效图源时撑出空白
			onCoverError(item) {
				if (item) item._coverError = true
			},
			fetchQuestionLibList() {
				// 防止重复加载
				if (this.loading || !this.hasMore) {
					return
				}
				
				this.loading = true
				this.loadError = false
				
				return this.$api.apiQuestionLib(this.queryParams).then(res => {
					if (!res || res.code !== 1) {
						throw new Error((res && res.msg) || '题库加载失败')
					}
					const newData = (res.data && res.data.lists) || []
					this.questionList.push(...newData)
					
					// 判断是否还有更多数据
					if (newData.length < this.queryParams.page_size) {
						this.hasMore = false
					} else {
						this.queryParams.page_no += 1
					}
				}).catch(err => {
					console.error('加载题库失败:', err)
					this.loadError = true
					// 请求层错误已由拦截器统一提示，避免重复
					if (!this.$func.isRequestError(err)) {
						this.$func.showToast((err && err.message) || '题库加载失败')
					}
				}).finally(() => {
					this.loading = false
				})
			},
			tl(url) {
				this.$func.navigatorTo(url)
			},
			// 科目展示：一级科目 / 二级科目
			cateText(item) {
				const first = item.cate_parent_name || ''
				const second = item.cate_name || ''
				if (first && second) return `${first} / ${second}`
				return first || second || '未分类'
			}
		},
		onReachBottom() {
			this.fetchQuestionLibList()
		}
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	::v-deep .plaClass {
		color: #999;
		text-align: start;
	}

	.page-body {
		position: relative;
		z-index: 1;
		min-height: 100vh;
		background: #F5F7FA;
	}

	/* 搜索栏：导航下方固定 */
	.search-box {
		position: fixed;
		left: 0;
		right: 0;
		z-index: 2;
		display: flex;
		align-items: center;
		padding: 16rpx 24rpx;
		background: #FFFFFF;
		box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.04);
	}
	.search-box__category {
		flex-shrink: 0;
		width: 64rpx;
		height: 64rpx;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-right: 12rpx;
		font-size: 36rpx;
		color: #8B9AAE;
	}
	.search-box__category--pressed {
		opacity: 0.6;
	}
	.search-box__field {
		flex: 1;
		min-width: 0;
		display: flex;
		align-items: center;
		height: 72rpx;
		padding: 0 24rpx;
		background: #F5F7FA;
		border-radius: 36rpx;
	}
	.search-box__icon {
		flex-shrink: 0;
		margin-right: 12rpx;
		font-size: 30rpx;
		color: #B0B8C4;
	}
	.search-box__input {
		flex: 1;
		min-width: 0;
		height: 100%;
		font-size: 28rpx;
		color: #303133;
	}
	.search-box__btn {
		flex-shrink: 0;
		width: 120rpx;
		height: 72rpx;
		margin-left: 16rpx;
		line-height: 72rpx;
		text-align: center;
		font-size: 26rpx;
		color: #FFFFFF;
		background: var(--theme-main, #{$view-theme});
		border-radius: 36rpx;
	}
	.search-box__btn--pressed {
		opacity: 0.85;
	}
	/* 与固定搜索栏等高，避免遮住首条题库 */
	.search-placeholder {
		height: 104rpx;
	}

	.lib-list {
		padding: 20rpx 24rpx 0;
	}
	.lib-card {
		display: flex;
		align-items: center;
		padding: 24rpx;
		margin-bottom: 20rpx;
		background: #FFFFFF;
		border-radius: 20rpx;
		box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);
	}
	.lib-card--pressed {
		background: #F7F9FC;
	}
	.lib-cover {
		flex-shrink: 0;
		width: 160rpx;
		height: 120rpx;
		margin-right: 20rpx;
		border-radius: 12rpx;
		background: #F2F5F9;
	}
	.lib-cover--empty {
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.lib-cover__icon {
		font-size: 48rpx;
		color: #C8D0DA;
	}
	.lib-main {
		flex: 1;
		min-width: 0;
	}
	.lib-title {
		font-size: 30rpx;
		font-weight: 600;
		color: #1F2937;
		line-height: 1.45;
		letter-spacing: 0.5rpx;
	}
	/* 标题最多两行，避免长标题把卡片撑高 */
	.clamp-text-2 {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		word-break: break-all;
	}
	.lib-meta {
		display: flex;
		flex-direction: column;
		margin-top: 12rpx;
		font-size: 24rpx;
		color: #9AA3AF;
	}
	.lib-meta__item {
		display: flex;
		align-items: center;
		min-width: 0;
	}
	.lib-meta__icon {
		flex-shrink: 0;
		margin-right: 6rpx;
		font-size: 24rpx;
		color: #B7C0CC;
	}
	/* 所属科目：浅色标签 + 一级/二级科目，与题库标题区分开 */
	.lib-meta__item--subject {
		flex-shrink: 1;
		min-width: 0;
		padding: 2rpx 12rpx 2rpx 0;
	}
	.lib-meta__item--time {
		margin-top: 6rpx;
	}
	.lib-meta__label {
		flex-shrink: 0;
		margin-right: 8rpx;
		padding: 2rpx 10rpx;
		font-size: 20rpx;
		line-height: 1.4;
		color: var(--theme-main, #{$view-theme});
		background: var(--theme-main-lighter, #E6F9FF);
		border-radius: 6rpx;
	}
	.lib-meta__value {
		flex: 1;
		min-width: 0;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
		color: #6B7280;
	}
	.lib-arrow {
		flex-shrink: 0;
		margin-left: 8rpx;
		font-size: 26rpx;
		color: #C8D0DA;
	}

	.list-tip {
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 120rpx 0;
	}
	.list-tip__text {
		margin-top: 20rpx;
		font-size: 26rpx;
		color: #9AA3AF;
	}
	.list-error {
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 120rpx 0;
	}
	.list-error__text {
		font-size: 28rpx;
		color: #6B7280;
	}
	.list-error__btn {
		margin-top: 24rpx;
		padding: 12rpx 40rpx;
		font-size: 26rpx;
		color: #FFFFFF;
		background: var(--theme-main, #{$view-theme});
		border-radius: 999rpx;
	}
	.list-error__btn--pressed {
		opacity: 0.85;
	}
	.list-empty {
		padding-top: 80rpx;
	}

	.load-more {
		text-align: center;
		padding: 30rpx 0;
		font-size: 26rpx;
	}</style>

