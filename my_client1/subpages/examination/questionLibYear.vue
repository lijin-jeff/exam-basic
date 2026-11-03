<template>
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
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
			历年真题
			</text>
		</view>
		</tn-nav-bar>
	</view>
    <view :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- 顶部搜索 -->
      <view
        class="search-box"
        :style="{top: vuex_custom_bar_height + 'px'}"
      >
        <view class="acea-row row-middle relative search-item">
          <input
            v-model="queryParams.title"
            type="text"
            placeholder-class="tn-icon-search plaClass"
            placeholder="搜索试卷..."
            class="input"
            confirm-type="search"
            @confirm="search"
          >
          <view
            class="search-btn absolute"
            @click="search"
          >
            搜索
          </view>
        </view>
      </view>
      <view class="exam-ul">
        <block
          v-for="(it, index) in newsList"
          :key="index"
        >
          <view
            class="tn-flex exam-li mt-10"
            @click="tl('/subpages/examination/examinationContent?uid=' + it.uid)"
          >
            <view class="txt tn-flex tn-flex-direction-column">
              <view class="fs-16 tn-text-ellipsis-2 news-title">
                {{ it.title }}
              </view>
              <view class="acea-row row-middle tn-color-gray">
                <view v-if="it.paper && it.paper.option_count">
                  <text class="tn-icon-bookmark" />
                  <text class="ml-5">{{ it.paper.option_count }}题</text>
                </view>
                <view v-if="it.score" class="tn-margin-left-sm">
                  <text class="tn-icon-time" />
                  <text class="ml-5">满分{{ it.score }}分</text>
                </view>
              </view>
            </view>
            <view class="img-wrap">
              <image
                v-if="it.image"
                :src="it.image"
                class="pic"
                mode="aspectFill"
              />
              <view v-else class="pic pic-placeholder">真题</view>
            </view>
          </view>
        </block>
      </view>
      <!-- 资源列表为空开始-->
      <view
        v-if="newsList.length === 0"
        :style="{paddingTop: vuex_custom_bar_height * 2 + 'px'}"
      >
        <tn-empty
          mode="list"
          text="暂无资源"
        />
      </view>
      <!-- 资源列表为空结束 -->
      <view class="tn-tabbar-height" />
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	export default {
		name: 'questionLibYear',
		components: {},
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				queryParams: {
					page_no: 1,
					page_size: 20,
					title: '',
					paper_type: 2
				},
				showCategoryMenu: false,
				newsList: [],
				resourceCategory: [],
				loading: false
			}
		},
		onLoad(option) {
			this.queryParams.title = option.title || ''
			this.fetchData()
		},
		methods: {
			tl(url) {
				this.$func.navigatorTo(url)
			},
			search() {
				this.queryParams.page_no = 1
				this.newsList = []
				this.fetchData()
			},
			fetchData() {
				if (this.loading) return
				this.loading = true
				this.$api.apiExaminationList(this.queryParams).then(res => {
					this.loading = false
					if (res.code !== 1) {
						this.$func.showToast(res.msg)
						return
					}
					const list = res.data?.lists || []
					if (this.queryParams.page_no === 1) {
						this.newsList = list
					} else {
						this.newsList.push(...list)
					}
					this.queryParams.page_no += 1
				}).catch(() => {
					this.loading = false
				})
			},
			goBack() {
				uni.navigateBack()
			},
			goHome() {
				uni.reLaunch({ url: '/pages/index/index' })
			}
		},
		onReachBottom() {
			this.fetchData()
		}
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	::v-deep .plaClass {
		color: #999;
		text-align: start;
	}

	.news-title {
		letter-spacing: 1rpx;
		font-size: 30rpx;
	}

	.search-box {
		// top: 0;
		left: 0;
		position: fixed;
		z-index: 2;
		width: 100vw;
		background: #fff;
		padding: 10rpx;
		display: flex;
		align-items: center;

		.search-item {
			width: 100%;

			.input {
				width: 100% !important;
				padding-left: 30rpx;
				padding-right: 150rpx;
				margin-left: 10rpx;
				height: 60rpx;
				background: #f4f4f4;
				border-radius: 40rpx;
			}

			.search-btn {
				width: 100rpx;
				height: 50rpx;
				line-height: 50rpx;
				text-align: center;
				right: 10rpx;
				font-size: 12px;
				background: var(--theme-main, #{$view-theme});
				color: #fff;
				border-radius: 50rpx;
			}
		}

	}

	.exam-ul {
		padding-top: 70rpx;
		width: 98%;
		margin-left: 1%;

		.exam-li {
			background: #fff;
			border-radius: 10rpx;
			padding: 20rpx;
			// height: 240rpx;
			position: relative;

			.txt {
				width: calc(100% - 200rpx);
				justify-content: space-between;
			}

			.pic {
				width: 200rpx;
				height: 150rpx;
				border-radius: 10rpx;
			}
		}

	}

	.fs-16 {
		font-size: 30rpx;
	}
</style>

