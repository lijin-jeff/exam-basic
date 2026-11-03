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
        <view class="nav-type-tab">
          <view
            class="nav-type-item"
            :class="{ active: queryParams.paper_type === 2 }"
            @click="switchPaperType(2)"
          >历年真题</view>
          <view
            class="nav-type-item"
            :class="{ active: queryParams.paper_type === 1 }"
            @click="switchPaperType(1)"
          >模拟考试</view>
        </view>
      </tn-nav-bar>
    </view>
    <!-- 背景纹理层与内容层必须分开：.bg-contaniner 是 position:fixed + z-index:0 的全屏层，
         内容层需 position:relative + z-index:1 才能压在它之上（与首页 .home-content 同口径）。
         此前两者同层且内容非定位，按 CSS 绘制顺序纹理层会盖住 tab 行的白底卡片与
         科目管理图标，只剩 tn-tabs 内部定位的文字露出，造成与首页样式不一致 -->
    <view class="bg-contaniner tn-bg-blue"></view>
    <view class="page-content" :style="{paddingTop: vuex_custom_bar_height + 'px'}">

		<subject-tabs-manager
			ref="stm"
			:scroll-list="libTabs"
			:current="currentTab"
			:visible="showSubjectPopup"
			:my-subjects="myLibList"
			:all-subjects="libList"
			:loading="loadingQuestionLib"
			:title="'编辑科目'"
			:main-color="mainColor"
			:storage-key="'myQuestionLibList'+queryParams.library_category_uid"
			:auto-save="true"
			:show-toast="true"
			:parent-category-uid="queryParams.library_category_uid"
			@tab-change="onLibTabChange"
			@manager-click="showSubjectPopup = true"
			@close="showSubjectPopup = false"
			@save="handleLibSave"
			@add="handleLibAdd"
			@remove="handleLibRemove"
		/>

	  <view class="" style="padding-top: 20rpx;">
      <block v-for="(it, index) in questionList" :key="index">
        <view class="article-shadow tn-margin-sm">
          <view class="tn-flex">
            <view class="image-pic tn-margin-sm" :style="'background-image:url(' + it.image + ')'">
              <view class="image-article">
              </view>
            </view>
            <view class="tn-margin-sm" style="width: 100%;">
              <view class="tn-text-lg tn-text-bold clamp-text-1">
                <text v-if="paperTypeValue(it) === 2" class="type-tag type-tag--real">历年真题</text>
                <text v-else-if="paperTypeValue(it) === 1" class="type-tag type-tag--mock">模拟考试</text>
                <text  v-if="it.privilege === 2" class="vip-tag">
                VIP
               </text>
              {{ it.title }}
              </view>
              <view class="tn-padding-top-xs tn-text-sm tn-color-gray">
                <view class="tn-padding-bottom-xs">
                  <text class="tn-icon-time tn-padding-right-xs"></text>
                  <text>考试时长：{{ it.exam_time }}</text>
                </view>
                <view class="">
                  <text class="tn-icon-data tn-padding-right-xs"></text>
                   <text>考试总分: {{ it.score || 0 }}分</text>
                </view>
                <!-- <view class="tn-padding-bottom-xs"> 
                  <text class="tn-icon-date tn-padding-right-xs"></text>
                  <text>开始时间：{{ it.start_time }}</text>
                </view>
                <view class="tn-padding-bottom-xs"> 
                  <text class="tn-icon-date tn-padding-right-xs"></text>
                  <text>结束时间：{{ it.end_time }}</text>
                </view> -->
              </view>
              <view class="tn-flex tn-flex-row-between tn-flex-col-center">
                  <view class="justify-content-item tn-text-center">
                    <!-- status=0，status=1，status=2，status=3 分别对应不存在 未开始，已结束 ，进行中-->
                    <view 
                      class="tn-inline-flex tn-items-center tn-px-2 tn-py-1 tn-radius-full tn-font-medium tn-text-sm" 
                      :class="[
                        it.status.status === 0 ? 'tn-color-gray' : '',
                        it.status.status === 1 ? 'tn-color-yellow' : '',
                        it.status.status === 2 ? 'tn-color-red' : '',
                        it.status.status === 3 ? 'tn-color-green' : ''
                      ]">
                      <text class="tn-icon-bookmark tn-mr-1"></text>
                      {{ it.status.text }}
                    </view>
                  </view>
                  <view class="tn-flex-shrink-0">
                    <tn-button 
                      size="sm" 
                      :plain="false" 
                      backgroundColor="tn-cool-bg-color-14"
                      font-color="#fff"
                      @click="tl('/subpages/examination/examinationContent?uid=' + it.uid)"
                    >
                      查看详情
                    </tn-button>
                  </view>
                </view>
            </view>
          </view>
        </view>
      </block>
    </view>

      <!-- 分页到底提示 -->
      <view v-if="questionList.length > 0 && !hasMore" class="list-end">没有更多了</view>
	
      <!-- 资源列表为空开始-->
      <view
        v-if="questionList.length === 0"
        :style="{paddingTop: vuex_custom_bar_height * 2 + 'px'}"
      >
        <tn-empty
          mode="list"
          text="暂无考试"
        />
      </view>
      <!-- 资源列表为空结束 -->
      <view class="tn-tabbar-height" />
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
	export default {
		name: 'PageB',
		components: { SubjectTabsManager },
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				queryParams: {
					page_no: 1,
					page_size: 20,
					title: '',
					library_category_uid: '',
          lib_uid: '',
          paper_type: 2,
				},
				showSubjectPopup: false,
				showLibMenu: false,
				loadingQuestionLib: false,
				loadingMore: false,
				hasMore: true,
				reqSeq: 0,
				questionList: [],
				libList: [],
				myLibList: [],
				currentTab: 0,
			}
		},
		computed: {
			libTabs() {
				return this.myLibList.map(lib => ({
					name: lib.name || lib.title || '未命名',
					uid: lib.uid || lib.id
				}))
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

      // 考试分类 uid：正常入口由首页/题库跳转带 exam_category_uid；装修宫格直链不带参数时
      // 回退取首页当前选中的考试分类 selectedCategoryUid（与首页 subject-tabs-manager 同口径，
      // 能直接复用其已写入的 myQuestionLibList<uid>）。
      // 不兜底时 targetUid 为空，resolveSubjectsList('') 直接 return []，
      // 科目 tab 只能显示回退项“无考试科目”，列表也拉不到任何试卷
      this.queryParams.library_category_uid = option.exam_category_uid || uni.getStorageSync('selectedCategoryUid') || ''
      if (option.paper_type !== undefined && option.paper_type !== '') {
        this.queryParams.paper_type = parseInt(option.paper_type) || 2
      }
			this.fetchtLibList()
		},
		methods: {
			// 从本地存储恢复 myLibList / currentTab / lib_uid，并做变化检测
			// 返回 true 表示内容有变化（需要刷新 questionList）
			restoreMyLibFromStorage() {
				const targetUid = this.queryParams.library_category_uid
				const storageKey = 'myQuestionLibList' + targetUid
				const saved = uni.getStorageSync(storageKey)
				if (!Array.isArray(saved) || saved.length === 0) return false

				// 变化检测：对比 saved 与当前列表
				const isSameList = this.myLibList.length === saved.length &&
					saved.every((s, i) => {
						const cur = this.myLibList[i];
						if (!cur) return false;
						return (cur.uid || cur.id) === (s.uid || s.id);
					});

				this.myLibList = saved

				// 同步到全局 key
				uni.setStorageSync('knowledgeMySubjects', saved)
				const uids = (saved || []).map(s => s.id || s.uid).filter(Boolean)
				uni.setStorageSync('knowledgeCategoryUids', uids)

				// 优先用持久化的 tab 索引恢复，其次回退到 knowledgeCurrentSubjectUid
				let newTab = 0
				const savedTabIdx = parseInt(uni.getStorageSync('selectedTabIndex' + targetUid) || '0')
				if (savedTabIdx >= 0 && savedTabIdx < this.myLibList.length) {
					newTab = savedTabIdx
				} else {
					const currentUid = uni.getStorageSync('knowledgeCurrentSubjectUid') || ''
					if (currentUid) {
						const matched = this.myLibList.findIndex(
							s => String(s.uid || s.id || '') === String(currentUid)
						)
						if (matched >= 0) newTab = matched
					}
				}
				const tabChanged = this.currentTab !== newTab
				this.currentTab = newTab

				let uidChanged = false
				if (this.myLibList.length > 0) {
					const lib = this.myLibList[this.currentTab]
					const newUid = lib.uid || lib.id || ''
					uidChanged = this.queryParams.lib_uid !== newUid
					if (newUid) {
						this.queryParams.lib_uid = newUid
						uni.setStorageSync('knowledgeCurrentSubjectUid', newUid)
					}
				}
				return !isSameList || tabChanged || uidChanged
			},

			onLibTabChange(index) {
				this.currentTab = index
				uni.setStorageSync('selectedTabIndex' + this.queryParams.library_category_uid, index)
				if (!this.myLibList[index]) return
				const lib = this.myLibList[index]
				const newUid = lib.uid || lib.id || ''
				if (newUid === this.queryParams.lib_uid) return
				this.queryParams.lib_uid = newUid
				uni.setStorageSync('knowledgeCurrentSubjectUid', newUid)
				this.queryParams.page_no = 1
				this.questionList = []
				this.fetchQuestionLibList()
			},
			switchPaperType(type) {
				if (this.queryParams.paper_type === type) return
				this.queryParams.paper_type = type
				this.queryParams.page_no = 1
				this.questionList = []
				this.fetchQuestionLibList()
			},
			// 考试绑定的试卷类型：1 模拟考试 2 历年真题；未绑定试卷返回 0
			paperTypeValue(it) {
				return Number(it && it.paper ? it.paper.paper_type : 0)
			},
			search() {
				this.queryParams.page_no = 1
				this.questionList = []
				this.fetchQuestionLibList()
			},
			fetchtLibList() {
				this.loadingQuestionLib = true
				const targetUid = this.queryParams.library_category_uid
				const run = () => {
					const stm = this.$refs.stm;
					if (!stm) { this.loadingQuestionLib = false; return }
					stm.resolveSubjectsList(targetUid).then(list => {
						this.libList = list
						const storageKey = 'myQuestionLibList' + targetUid
						// storage 为空时初始化默认科目（取第 1 个，与首页同口径）
						const saved = uni.getStorageSync(storageKey)
						if (!Array.isArray(saved) || saved.length === 0) {
							// 默认只选中第 1 个科目，与首页保持一致：首页首次初始化走
							// updateMyQuestionLibList（selectedCount = Math.min(1, len)），
							// 这里原先取 3 个，导致同一分类下本页的科目 tab 比首页多、默认选中也不同
							this.myLibList = this.libList.slice(0, 1)
							uni.setStorageSync(storageKey, this.myLibList)
						}
						// 统一走 restoreMyLibFromStorage 恢复 tabIndex / lib_uid
						this.restoreMyLibFromStorage()
						this.queryParams.page_no = 1
						this.questionList = []
						this.fetchQuestionLibList()
						this.loadingQuestionLib = false
					}).catch(() => { this.loadingQuestionLib = false })
				}
				this.$refs.stm ? run() : this.$nextTick(run)
			},
			handleLibSave(subjects) {
				const storageKey = 'myQuestionLibList' + this.queryParams.library_category_uid
				uni.setStorageSync(storageKey, subjects)
				uni.setStorageSync('knowledgeMySubjects', subjects)
				const uids = (subjects || []).map(s => s.id || s.uid).filter(Boolean)
				uni.setStorageSync('knowledgeCategoryUids', uids)
				this.myLibList = [...subjects]
				if (this.currentTab >= this.myLibList.length) {
					this.currentTab = Math.max(0, this.myLibList.length - 1)
				}
				uni.setStorageSync('selectedTabIndex' + this.queryParams.library_category_uid, this.currentTab)
				if (this.myLibList.length > 0) {
					const lib = this.myLibList[this.currentTab]
					const newUid = lib.uid || lib.id || ''
					if (newUid && newUid !== this.queryParams.lib_uid) {
						this.queryParams.lib_uid = newUid
						uni.setStorageSync('knowledgeCurrentSubjectUid', newUid)
						this.queryParams.page_no = 1
						this.questionList = []
						this.fetchQuestionLibList()
					}
				}
			},
			handleLibAdd(subject, subjects) {
				const storageKey = 'myQuestionLibList' + this.queryParams.library_category_uid
				uni.setStorageSync(storageKey, subjects)
				uni.setStorageSync('knowledgeMySubjects', subjects)
				const uids = (subjects || []).map(s => s.id || s.uid).filter(Boolean)
				uni.setStorageSync('knowledgeCategoryUids', uids)
				this.myLibList = [...subjects]
			},
			handleLibRemove(index, subjects) {
				const storageKey = 'myQuestionLibList' + this.queryParams.library_category_uid
				uni.setStorageSync(storageKey, subjects)
				uni.setStorageSync('knowledgeMySubjects', subjects)
				const uids = (subjects || []).map(s => s.id || s.uid).filter(Boolean)
				uni.setStorageSync('knowledgeCategoryUids', uids)
				this.myLibList = [...subjects]
				if (index < this.currentTab) {
					this.currentTab -= 1
				}
				if (this.currentTab >= this.myLibList.length) {
					this.currentTab = Math.max(0, this.myLibList.length - 1)
				}
				uni.setStorageSync('selectedTabIndex' + this.queryParams.library_category_uid, this.currentTab)
				if (this.myLibList.length > 0) {
					const lib = this.myLibList[this.currentTab]
					const newUid = lib.uid || lib.id || ''
					if (newUid && newUid !== this.queryParams.lib_uid) {
						this.queryParams.lib_uid = newUid
						uni.setStorageSync('knowledgeCurrentSubjectUid', newUid)
						this.queryParams.page_no = 1
						this.questionList = []
						this.fetchQuestionLibList()
					}
				} else {
					this.queryParams.lib_uid = ''
					this.questionList = []
					this.fetchQuestionLibList()
				}
			},
			fetchQuestionLibList() {
				const firstPage = this.queryParams.page_no === 1
				// 非首屏（触底加载）时去重，并尊重"没有更多"
				if (!firstPage && (this.loadingMore || !this.hasMore)) return
				if (firstPage) this.hasMore = true
				const seq = ++this.reqSeq
				this.loadingMore = true
				if (firstPage) {
					uni.showLoading({
						title: '努力加载中'
					})
				}
				this.$api.apiExaminationList(this.queryParams).then(res => {
          // 切换科目/类型后旧请求返回直接丢弃，避免脏数据混入新列表
          if (seq !== this.reqSeq) return
          if(res.code === 1){
            const lists = (res.data && Array.isArray(res.data.lists)) ? res.data.lists : []
            if (lists.length > 0) this.questionList.push(...lists)
            // 不足一页说明已到末页，避免触底后重复请求空页
            if (lists.length < this.queryParams.page_size) this.hasMore = false
            this.queryParams.page_no += 1
          }
          // 非成功码保留已有分页数据，不清空列表
				}).catch(() => {
          // 请求失败时保留已有数据，避免整页被清空
        }).finally(() => {
          if (seq !== this.reqSeq) return
          if (firstPage) uni.hideLoading()
          this.loadingMore = false
        })
			},
			tl(url) {
				this.$func.navigatorTo(url)
			}
		},
		onShow() {
			// 每次 onShow 都从 storage 恢复最新科目列表，检测变化后再刷新列表
			const changed = this.restoreMyLibFromStorage()
			if (changed) {
				this.queryParams.page_no = 1
				this.questionList = []
				this.fetchQuestionLibList()
			}
		},
		onReachBottom() {
			this.fetchQuestionLibList()
		}
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	/* 内容层抬到 .bg-contaniner（fixed, z-index:0）之上，与首页 .home-content 同口径 */
	.page-content {
		position: relative;
		z-index: 1;
	}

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

	.nav-type-tab {
		display: inline-flex;
		flex-shrink: 0;
		align-items: center;
		padding: 4rpx;
		background: rgba(255,255,255,0.22);
		border-radius: 40rpx;
		backdrop-filter: blur(6rpx);
		overflow: hidden;
		.nav-type-item {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 8rpx 22rpx;
			font-size: 24rpx;
			line-height: 1.2;
			color: rgba(255,255,255,0.85);
			border-radius: 32rpx;
			white-space: nowrap;
			transition: all .2s ease;
			&.active {
				background: #fff;
				color: #1D4ED8;
				font-weight: 600;
				box-shadow: 0 2rpx 10rpx rgba(0,0,0,0.2);
			}
		}
	}

	::v-deep .tn-custom-nav-bar__back {
		height: 100%;
		display: flex;
		align-items: center;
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

	/* 分页到底提示 */
	.list-end {
		text-align: center;
		font-size: 24rpx;
		color: #999999;
		padding: 20rpx 0 40rpx;
	}

  /* 资讯主图 start*/
  .image-article {
    border-radius: 10rpx;
    border: 1rpx solid #F8F7F8;
    width: 250rpx;
    position: relative;
    height: 160rpx;
  }

  .image-pic {
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    border-radius: 10rpx;
    width: 250rpx;
    height: 160rpx;
    flex-shrink: 0;
  }

  .article-shadow {
    background-color: #fff;
    border-radius: 15rpx;
    box-shadow: var(--tn-shadow-md);
    transition: var(--tn-transition);
    overflow: hidden;
  }

  .article-shadow:hover {
    transform: translateY(-4rpx);
    box-shadow: var(--tn-shadow-lg);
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

  /* 标签内容 start*/
  .tn-tag-content {
    &__item {
      display: inline-block;
      line-height: 35rpx;
      padding: 5rpx 25rpx;

      &--prefix {
        padding-right: 10rpx;
      }
    }
  }
	.vip-tag {
		background: linear-gradient(135deg, #FBBD12, #FF71D2);
		color: white;
		font-size: 20rpx;
		padding: 4rpx 12rpx;
		border-radius: 12rpx;
		display: inline-block;
		vertical-align: middle;
		margin: 4rpx;
		text-transform: uppercase;
		letter-spacing: 1rpx;
		box-shadow: var(--tn-shadow-sm);
	}

	/* 考试类型标签：与右侧 tab 的历年真题/模拟考试口径一致 */
	.type-tag {
		color: #fff;
		font-size: 20rpx;
		padding: 4rpx 12rpx;
		border-radius: 12rpx;
		display: inline-block;
		vertical-align: middle;
		margin: 4rpx;
		letter-spacing: 1rpx;
		box-shadow: var(--tn-shadow-sm);
	}

	.type-tag--real {
		background: linear-gradient(135deg, #FF9F1C, #F35B04);
	}

	.type-tag--mock {
		background: linear-gradient(135deg, #4A90E2, #1D4ED8);
	}
  
	.fs-16 {
		font-size: 30rpx;
	}
</style>

