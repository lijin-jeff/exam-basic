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
			资源列表
			</text>
		</view>
		</tn-nav-bar>
	</view>
    <!-- 顶部搜索 -->
    <view
      class="search-box"
      :style="{paddingTop: vuex_custom_bar_height+ 10 + 'px', position: 'fixed', zIndex: 2, width: '100%'}"
    >
      <text
        class="tn-icon-menu-classify fs-22"
        style="color: #8b9aae;"
        @click="openSubjectMenu"
      />
      <view class="acea-row row-middle relative search-item">
        <input
          v-model="queryParams.keywords"
          type="text"
          placeholder-class="plaClass"
          placeholder="搜索资源"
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
    <!-- 资源列表 -->
    <scroll-view
      class="resource-list-container"
	  :style="{paddingTop: vuex_custom_bar_height+ 40 + 'px'}"
      scroll-y
      @scrolltolower="onScrollToLower"
      @refresherrefresh="onRefresherRefresh"
      :refresher-enabled="true"
      :refresher-threshold="80"
      :refresher-triggered="refresherTriggered"
      refresher-default-style="black"
    >
      <view class="content-container" >
        <block v-for="(it, index) in resourceList" :key="index">
          <view class="article-shadow tn-margin-sm"  @click="tl('/subpages/resource/content?uid=' + it.uid)">
            <view class="tn-flex">
              <view class="image-pic tn-margin-sm" :style="'background-image:url(' + it.image + ')'">
                <view class="image-article">
                </view>
              </view>
              <view class="tn-margin-sm tn-padding-top-xs" style="width: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                <view>
                  <view class="tn-text-bold clamp-text-2">
                    [{{ it.category ? it.category.title : '未分类' }}]{{ it.title }}
                  </view>
                  <!-- 资源状态角标 -->
                  <view class="tag-row">
                    <text v-if="it.free_state === '1'" class="tag tag-free">免费</text>
                    <text v-else-if="it.free_state === '2'" class="tag tag-pay">💎 {{ it.integral || 0 }}积分</text>
                    <text v-else-if="it.free_state === '3'" class="tag tag-vip">👑 VIP免费</text>
                  </view>
                </view>
            <view class="justify-content-item tn-color-gray--dark">
              <text class="tn-icon-eye tn-padding-right-xs"></text>
              <text class="tn-padding-right">{{ it.view_count }}</text>
              <text class="tn-icon-download tn-padding-right-xs"></text>
              <text class="tn-padding-right">{{ it.download_count }}</text>
                <text class="tn-icon-calendar tn-padding-right-xs" />
              <text>{{ it.year + `年` }}</text>
            </view>
              </view>
            </view>
          </view>
        </block>
      </view>
      
      <!-- 资源列表为空开始-->
      <view
        v-if="resourceList.length === 0"
        class="empty-container"
      >
        <tn-empty
          mode="list"
          text="暂无资源"
        />
      </view>
      <!-- 资源列表为空结束 -->
      
      <!-- 加载状态显示 -->
      <view class="loading-status">
        <!-- 加载中 -->
        <view v-if="loading" class="loading-item">
          <tn-loading size="small" />
          <text class="loading-text">加载中...</text>
        </view>
        
        <!-- 加载失败 -->
        <view v-else-if="loadingError" class="loading-item error-item" @click="retryLoad">
          <tn-color-icon name="warning-circle" size="20" color="#ff6b6b" />
          <text class="error-text">加载失败，点击重试</text>
        </view>
        
        <!-- 无更多数据 -->
        <view v-else-if="noMoreData" class="loading-item no-more-item">
          <text class="no-more-text">——没有更多数据了——</text>
        </view>
      </view>
      
      <view class="tn-tabbar-height" />
    </scroll-view>
    <!-- 选择器（科目筛选：级联 一级→二级）-->
    <view class="">
      <tn-select
        v-model="showCategoryMenu"
        mode="multi-auto"
        value-name="value"
        label-name="label"
        child-name="children"
        :list="categoryTree"
        title="选择科目"
        :searchShow="false"
        :defaultValue="defaultSelector"
        @confirm="subjectConfirm"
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
					keywords: '',
          exam_category_uid: '',
				},
				showCategoryMenu: false,
				defaultSelector: [0, 0],
				resourceList: [],
				// 科目筛选相关
				selectedCategoryUid: uni.getStorageSync('selectedCategoryUid') || '',
				subjectList: [],
				categoryTree: [],
				// 加载状态管理
				loading: false,
				loadingError: false,
				noMoreData: false,
				// 下拉刷新状态
				refresherTriggered: false,
				// 防抖计时器
				debounceTimer: null,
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
			// 优先恢复当前选中科目，无缓存时回退路由传参
			this.initSubject(option)
		},
		created() {
			// 数据获取移至onLoad，确保参数已初始化
		},
		methods: {
			// 点科目图标 → 先算好 defaultSelector（长度对齐 columnNum），再弹
			openSubjectMenu() {
				if (!this.categoryTree.length) {
					this.loadSubjects().then(() => this.openSubjectMenu())
					return
				}
				const uid = String(this.queryParams.exam_category_uid || '')
				let l1 = 0, l2 = 0
				for (let i = 0; i < this.categoryTree.length; i++) {
					const p = this.categoryTree[i]
					if (uid && String(p.value) === uid) { l1 = i; l2 = 0; break }
					const children = p.children || []
					for (let j = 0; j < children.length; j++) {
						if (uid && String(children[j].value) === uid) { l1 = i; l2 = j; break }
					}
				}
				// 再用首页 selectedCategoryUid + selectedTabIndex 精确定位二级
				const homeUid = uni.getStorageSync('selectedCategoryUid') || ''
				if (homeUid) {
					const tabIdx = parseInt(uni.getStorageSync('selectedTabIndex' + homeUid), 10)
					if (!isNaN(tabIdx) && tabIdx >= 0) {
						for (let i = 0; i < this.categoryTree.length; i++) {
							if (String(this.categoryTree[i].value) === String(homeUid)) {
								l1 = i
								const children = this.categoryTree[i].children || []
								if (tabIdx < children.length) l2 = tabIdx
								break
							}
						}
					}
				}
				const hasChildren = this.categoryTree[0] && this.categoryTree[0].children && this.categoryTree[0].children.length > 0
				this.defaultSelector = hasChildren ? [l1, l2] : [l1]
				this.showCategoryMenu = true
			},
			// 初始化科目：默认选中首页 storage 的考试科目，路由传参优先
			initSubject(option) {
				this.loadSubjects().then(() => {
					const homeUid = uni.getStorageSync('selectedCategoryUid') || ''
					const routeUid = option.exam_category_uid || ''
					const uid = homeUid || routeUid || ''
					this.queryParams.exam_category_uid = uid
					this.fetchResourceList()
				})
			},
			// 加载分类树（一级→二级级联，给 tn-select multi-auto 用）
			loadSubjects() {
				return this.$api.apiQuestionCategoryTree().then(res => {
					const tree = (res && res.data && Array.isArray(res.data)) ? res.data : []
					this.categoryTree = tree.map(p => ({
						label: p.label || p.title || p.name,
						value: p.value || p.uid || p.id || '',
						children: (p.children || []).map(c => ({
							label: c.label || c.title || c.name,
							value: c.value || c.uid || c.id || ''
						}))
					}))
				}).catch(() => {
					this.categoryTree = []
				})
			},
			// 科目确认事件（multi-auto 回传路径数组，取最后一级 uid）
			subjectConfirm(e) {
				if (!e || !e.length) return
				const selected = e[e.length - 1]
				const uid = selected && selected.value || ''
				this.queryParams.exam_category_uid = uid
				this.showCategoryMenu = false
				this.search()
			},
			fetchResourceList() {
        // 防止重复请求
        if (this.loading || this.noMoreData) {
          return Promise.resolve()
        }
        
        // 设置加载状态（exam_category_uid 为空时不过滤，展示全部资源）
        this.loading = true
        this.loadingError = false
        
        return new Promise((resolve, reject) => {
          this.$api.apiResourceList(this.queryParams).then(res => {
            // 加载成功
            this.loading = false
            this.loadingError = false
            
            const newData = res.data.lists || []
            if (newData.length > 0) {
              this.resourceList.push(...newData)
              // 当返回的数据量小于 page_size 时，表示没有更多数据了
              if (newData.length < this.queryParams.page_size) {
                this.noMoreData = true
              } else {
                this.queryParams.page_no += 1
              }
            } else {
              // 没有更多数据
              this.noMoreData = true
            }
            resolve(res)
          }).catch(err => {
            // 加载失败
            console.error('获取资源列表失败:', err)
            this.loading = false
            this.loadingError = true
            reject(err)
          })
        })
      },
			search() {
				this.queryParams.page_no = 1
				this.resourceList = []
				this.noMoreData = false
				this.loadingError = false
				this.fetchResourceList()
			},
			// 滚动到底部加载更多
			onScrollToLower() {
				// 防抖处理，避免频繁触发
				if (this.debounceTimer) {
					clearTimeout(this.debounceTimer)
				}
				this.debounceTimer = setTimeout(() => {
					this.fetchResourceList()
				}, 300)
			},
			// 下拉刷新
			onRefresherRefresh() {
				// 设置刷新状态
				this.refresherTriggered = true
				
				// 重置分页参数和数据
				this.queryParams.page_no = 1
				this.resourceList = []
				this.noMoreData = false
				this.loadingError = false
				
				// 重新加载数据
				this.fetchResourceList().finally(() => {
					// 关闭刷新状态
					this.refresherTriggered = false
				})
			},
			// 重试加载
			retryLoad() {
				this.fetchResourceList()
			},
			// 点击资源
			tl(url) {
				this.$func.navigatorTo(url)
			}
		},
		onReachBottom() {
			this.fetchResourceList()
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
		left: 0;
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

  /*资讯列表 start*/
  /* 资讯主图 start*/
  .image-article {
    border-radius: 8rpx;
    border: 1rpx solid #F8F7F8;
    width: 150rpx;
    height: 150rpx;
    position: relative;
  }

  .image-pic {
    background-size: cover;
    background-repeat: no-repeat;
    background-position: top;
    border-radius: 10rpx;
  }

  .article-shadow {
	background-color: #fff;
    border-radius: 15rpx;
    box-shadow: 0rpx 0rpx 50rpx 0rpx rgba(0, 0, 0, 0.07);
  }

  /* 文字截取*/
  .clamp-text-1 {
    -webkit-line-clamp: 1;
    line-clamp: 1;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    text-overflow: ellipsis;
    overflow: hidden;
  }

  .clamp-text-2 {
    -webkit-line-clamp: 2;
    line-clamp: 2;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    text-overflow: ellipsis;
    overflow: hidden;
  }

	.fs-16 {
		font-size: 30rpx;
	}

  /* 页面容器 */
  .page {
    height: 100vh;
    width: 100vw;
    overflow: hidden;
    position: relative;
  }

  /* 宽窗下容器跟随内容列：100vw 会撑破 page 的左右内边距 */
  @media (min-width: 750px) {
    .page {
      width: 100%;
    }
  }

  /* 资源列表容器 */
  .resource-list-container {
    height: 100vh;
    width: 100%;
    position: relative;
  }

  /* 空状态容器 */
  .empty-container {
    padding-top: 30vh;
    padding-bottom: 30vh;
  }

  /* 加载状态样式 */
  .loading-status {
    padding: 20rpx 0;
    width: 100%;
  }

  .loading-item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20rpx 0;
    font-size: 24rpx;
    color: #999;
  }

  .loading-text {
    margin-left: 10rpx;
  }

  .error-item {
    color: #ff6b6b;
    cursor: pointer;
  }

  .error-icon {
    margin-right: 10rpx;
  }

  .no-more-item {
    color: #ccc;
  }

  /* 资源状态角标 */
  .tag-row {
    margin-top: 8rpx;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
  }
  .tag {
    display: inline-block;
    padding: 4rpx 14rpx;
    font-size: 22rpx;
    border-radius: 20rpx;
    line-height: 1.4;
    margin-right: 8rpx;
  }
  .tag-free {
    background: #EAF7EE;
    color: #22c55e;
  }
  .tag-pay {
    background: #FEF3E2;
    color: #FB9012;
  }
  .tag-vip {
    background: linear-gradient(135deg, #fff5d6, #ffe7a8);
    color: #D4920A;
    font-weight: 600;
  }

</style>

