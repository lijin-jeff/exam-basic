<template>
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
		<tn-nav-bar fixed alpha customBack>
		<view class="tn-flex tn-flex-col-center tn-flex-row-center">
			<text class="tn-text-bold tn-text-xl tn-color-white">
			资源列表
			</text>
		</view>
		</tn-nav-bar>
	</view>
	<view>
	<view class="top-backgroup"></view>
      <!-- 顶部搜索 -->
      <view  class="search-box" :style="{paddingTop: vuex_custom_bar_height+ 10 + 'px', position: 'fixed', zIndex: 2, width: '100%'}">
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
        <view class="content-container">
          <block v-for="(it, index) in resourceList" :key="index">
            <navigator :url="'/subpages/resource/content?uid=' + it.uid" class="article-shadow tn-margin-sm">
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
            </navigator>
          </block>
        </view>
        
        <!-- 资源列表为空提示 -->
        <view
          v-if="resourceList.length === 0"
          :style="{paddingTop: vuex_custom_bar_height * 2 + 'px'}"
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
        
      </scroll-view>
    </view>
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
	import { themeState } from '@/util/themeStore.js'
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	export default {
		name: 'PageB',
		components: {},
		mixins: [template_page_mixin],
		props: {
			selectedCategoryUid: {
				type: String,
				default: ''
			}
		},
		data() {
			return {
				queryParams: {
					page_no: 1,
					page_size: 20,
					keywords: '',
					category_parent_uid: '',
					category_uid: '',
					exam_category_uid: '',
				},
				showCategoryMenu: false,
				defaultSelector: [0, 0],
				resourceList: [],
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
		computed: {
			// 使用计算属性实时获取globalData中的配置数据
			mainColor() {
				return themeState.mainColor || '#42B476'
			}
		},
		mounted() {
			this.loadSubjects().then(() => {
				// 只同步初始值（tn-select 默认选中用），首页 index.vue 会通过 fetchResourceList(uid) 发请求
				const homeUid = this.selectedCategoryUid || uni.getStorageSync('selectedCategoryUid') || ''
				if (homeUid) {
					this.queryParams.exam_category_uid = homeUid
				}
			})
		},
		created() {
			this.loadSubjects()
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
				// 用户手选科目优先于父组件 prop，直接重置加载，不走 search()（会被 selectedCategoryUid 覆盖）
				this.queryParams.page_no = 1
				this.resourceList = []
				this.noMoreData = false
				this.loadingError = false
				this.fetchResourceList()
			},
			fetchResourceList(exam_category_uid) {
				// 防止重复请求
				if (this.loading || this.noMoreData) {
				return Promise.resolve()
				}
				
				if (exam_category_uid) {
				// 当传入新的分类ID时，重置分页参数并清空现有列表
				if (this.queryParams.exam_category_uid !== exam_category_uid) {
					this.queryParams.exam_category_uid = exam_category_uid
					this.queryParams.page_no = 1
					this.resourceList = []
					this.noMoreData = false
					this.loadingError = false
				}
				} else {
				// 如果没有传入分类ID，确保page_no至少为1
				if (this.queryParams.page_no < 1) {
					this.queryParams.page_no = 1
				}
				}
				
				// 设置加载状态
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
				// 保留当前科目筛选（exam_category_uid），关键词搜索不重置科目
				this.fetchResourceList()
			},
			// 点击资源
				tl(url) {
					this.$func.navigatorTo(url)
				},
				// 重试加载
				retryLoad() {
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
					
					// 重新加载数据（不传参，保留当前科目筛选）
					this.fetchResourceList().finally(() => {
						// 关闭刷新状态
						this.refresherTriggered = false
					})
				}
			},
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

	/* 宽窗下内容根与搜索栏按内容列居中（本页作为首页内嵌组件时，app.wxss 的类选择器进不到组件内部） */
	@media (min-width: 750px) {
		.page {
			margin-left: auto;
			margin-right: auto;
			max-width: var(--app-column-width, 414px);
		}

		.search-box {
			left: 0;
			right: 0;
			margin-left: auto;
			margin-right: auto;
			max-width: var(--app-column-width, 414px);
		}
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
    // background-attachment:fixed;
    background-position: top;
    border-radius: 10rpx;
  }

  .article-shadow {
	background-color: #fff;
    border-radius: 15rpx;
    box-shadow: 0rpx 0rpx 50rpx 0rpx rgba(0, 0, 0, 0.07);
    display: block;
    text-decoration: none;
    color: inherit;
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

  /* 资源列表容器 */
  .resource-list-container {
    height: calc(100vh - var(--vuex-custom-bar-height, 0px) - 10px);
    width: 100%;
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

