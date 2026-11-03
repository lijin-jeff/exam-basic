<template>
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
		<tn-nav-bar fixed alpha customBack>
		<template #back>
			<view class="tn-custom-nav-bar__back">
			<text
				class="icon tn-icon-left tn-color-white"
				@click="goBack"
			/>
			<text
				class="icon tn-icon-home-capsule-fill tn-color-white tn-margin-left-sm"
				@click="goHome"
			/>
			</view>
		</template>
		<text class="tn-text-bold tn-text-xl tn-color-white">
			答题历史
		</text>
		</tn-nav-bar>
	</view>
    <view class="content-container" :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- 固定在顶部的科目切换组件 -->
      <view class="subject-manager-fixed" :style="{top: vuex_custom_bar_height + 'px'}">
        <subject-tabs-manager
          ref="stm"
          :scroll-list="scrollList"
          :current="currentSubjectIndex"
          :visible="showSubjectPopup"
          :my-subjects="myQuestionLibList"
          :all-subjects="questionLibList"
          :loading="loadingQuestionLib"
          :title="'编辑科目'"
          :main-color="mainColor"
          :storage-key="'myQuestionLibList'+selectedCategoryUid"
          :auto-save="true"
          :show-toast="true"
          :parent-category-uid="selectedCategoryUid"
          @tab-change="onSubjectTabChange"
          @manager-click="showSubjectManager"
          @close="showSubjectPopup = false"
          @save="handleSubjectsSave"
          @add="handleSubjectsAdd"
          @remove="handleSubjectsRemove"
        />
      </view>
      <!-- 固定在顶部的选项卡容器 -->
      <view class="tabs-fixed-container" :style="{top: (vuex_custom_bar_height + 50) + 'px'}">
        <!-- TabsSwiper 选项卡-->
        <tn-tabs-swiper 
          :list="tabs" 
          :current="currentTabIndex"
          :active-color="mainColor"
          :inactive-color="'#666666'"
          count="count"
          :badge-offset="[24, 18]"
          @change="onTabChange"
        />
      </view>
			
      <!-- 内容区域 -->
      <swiper
        class="exam-swiper"
        :current="currentTabIndex"
        @change="onSwiperChange"
      >
        <swiper-item
          v-for="(tab, index) in tabs"
          :key="index"
        >
          <!-- 空状态-->
          <view
            v-if="getTabHistoryList(tab.value).length === 0 && !loading[tab.value]"
            class="empty-container"
          >
            <tn-empty
              mode="list"
              text="暂无该类型答题历史"
            />
          </view>
          <view v-else>
            <scroll-view 
              class="exam-ul" 
              scroll-y 
              :scroll-into-view="scrollIntoView[tab.value]"
              scroll-with-animation
              :enable-back-to-top="true"
              @scrolltolower="onScrollToLower(tab.value)"
            >
              <block
                v-for="(it, itemIndex) in getTabHistoryList(tab.value)"
                :key="itemIndex"
                :id="'examItem-' + tab.value + '-' + itemIndex"
              >
                <view class="exam-li">
                  <view class="exam-li__head">
                    <text class="exam-li__title">{{ it.title ? it.title : '无标题' }}</text>
                    <text
                      v-if="getAccuracy(it) !== null"
                      class="exam-li__badge"
                      :class="'level-' + getAccuracyLevel(it)"
                    >
                      正确率 {{ getAccuracy(it) }}%
                    </text>
                  </view>

                  <view class="exam-li__meta">
                    <view class="meta-item">
                      <text class="tn-icon-time meta-icon" />
                      <text>{{ it.submit_time }}</text>
                    </view>
                    <view class="meta-divider"></view>
                    <view class="meta-item meta-correct">
                      <text class="tn-icon-success-circle" />
                      <text>{{ it.correct_count || 0 }}</text>
                    </view>
                    <view class="meta-item meta-error">
                      <text class="tn-icon-close-circle" />
                      <text>{{ it.error_count || 0 }}</text>
                    </view>
                  </view>

                  <view class="exam-li__stats">
                    <view class="stat-chip">
                      <text class="chip-label">得分</text>
                      <text class="chip-value score">{{ formatNum(it.user_score) }}</text>
                      <text v-if="it.paper_score > 0" class="chip-total">/ {{ formatNum(it.paper_score) }}</text>
                    </view>
                    <view class="stat-chip" v-if="it.user_integral > 0">
                      <text class="chip-label">积分</text>
                      <text class="chip-value integral">+{{ formatNum(it.user_integral) }}</text>
                    </view>
                    <view class="stat-chip" v-if="(it.questions_type == 2 || it.questions_type == 7) && it.basic_score > 0">
                      <text class="chip-label">基础分</text>
                      <text class="chip-value">{{ formatNum(it.basic_score) }}</text>
                    </view>
                  </view>

                  <view class="exam-li__actions">
                    <view
                      class="action-btn action-primary"
                      :style="{backgroundColor: actionPrimaryColor}"
                      hover-class="action-btn-hover"
                      @click.stop="submitDetail(tab.value, itemIndex)"
                    >
                      答题结果
                    </view>
                    <view
                      class="action-btn action-ghost"
                      :style="{backgroundColor: actionGhostBg, color: actionPrimaryColor}"
                      hover-class="action-btn-hover"
                      @click.stop="showDesc(tab.value, itemIndex)"
                    >
                      图表统计
                    </view>
                  </view>
                </view>
              </block>
              <!-- 加载更多提示 -->
              <view class="load-more-container">
                <tn-load-more 
                  :status="loading[tab.value] ? 'loading' : (!hasMoreData[tab.value] ? 'nomore' : 'loadmore')"
                  :loading-icon-color="mainColor"
                  :load-text="{
                    loadmore: '上拉加载更多',
                    loading: '加载中...',
                    nomore: '没有更多了'
                  }"
                  font-color="#999999"
                />
              </view>
            </scroll-view>
          </view>
        </swiper-item>
      </swiper>
      <!-- 增加底部占位空间，确保加载更多组件能完整显示 -->

    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
	import ExamDataAdapter from '@/util/examDataAdapter.js'
	import { mixBlack, mixWhite } from '@/util/themeColor.js'
export default {
	name: 'Exam',
	components: {SubjectTabsManager},
	mixins: [template_page_mixin],
	data() {
			return {
				mainColor: getApp().globalData.mainColor,
				currentTabIndex: 0,
				tabs: [],
				historyData: {}, // 按类型存储历史记录
				hasMoreData: {}, // 跟踪每个tab是否还有更多数据
				totalDataCount: {}, // 存储每个tab的总数据量
				queryParams: {
					page_no: 1,
					page_size: 10, // 分页大小
					keywords: '',
					questions_type: '', // 添加考试类型参数
					uid: '', // 题库ID
				},
				dictData: [], // 存储字典数据
				loading: {}, // 按类型存储加载状态
				pageNo: {}, // 按类型存储页码
				scrollIntoView: {}, // 用于控制滚动到指定元素
				// 科目管理
				showSubjectPopup: false, // 控制科目管理弹窗显示/隐藏
				loadingQuestionLib: false, // 加载状态
				questionLibList: [], // 全部科目列表
				myQuestionLibList: [], // 我的科目列表
				scrollList: [], // 科目切换标签列表
				currentSubjectIndex: 0, // 当前选中的科目索引
				selectedCategoryUid: uni.getStorageSync('selectedCategoryUid'), // 从本地存储中恢复分类ID
			};
		},
	computed: {
		// 主按钮底色：主题色加深，保证白字对比度
		actionPrimaryColor() {
			return mixBlack(this.mainColor || '#42B476', 0.4);
		},
		// 次要按钮底色：主题色淡化
		actionGhostBg() {
			return mixWhite(this.mainColor || '#42B476', 0.9);
		}
	},
	onLoad(option) {
		// #ifdef MP-WEIXIN
		this.$tn.mpShare = {
			share: false,
		}
		if (!this.$tn.mpShare.share) {
			uni.hideShareMenu()
		}
		// #endif
		// 获取题库ID
		this.queryParams.uid = option.uid || '';
		// 若由外部页面（如每日一练统计）显式传入 uid，则锁定，避免被 restoreUserSubjects 用 id||uid 口径覆盖
		this._lockedUid = !!option.uid;
		// 预筛选做题类型（如 questions_type=3 每日一练）
		this._prefilterType = option.questions_type ? String(option.questions_type) : '';
		
		// 并行执行API调用，减少加载时间
		Promise.all([
			this.restoreUserSubjects(),
			this.fetchDictData()
		]).catch(err => {
			console.error('页面初始化失败:', err);
		});
	},
	
	// 分享给朋友
	onShareAppMessage(res) {
		return {
			title: '我的答题历史',
			path: `/pages/index/index`
		}
	},
	
	// 分享到朋友圈
	onShareTimeline() {
		return {
			title: '我的答题历史',
			query: ``
		}
	},
		onShow() {
			const newCategoryUid = uni.getStorageSync('selectedCategoryUid');
			const categoryChanged = newCategoryUid && newCategoryUid !== this.selectedCategoryUid;
			if (categoryChanged) {
				this.selectedCategoryUid = newCategoryUid;
				this.loadQuestionLibList();
			}
			this.restoreUserSubjects().then(() => {
				const info = this._restoreInfo;
				const subjectChanged = !!(info && (!info.isSameList || info.uidChanged || info.indexChanged));
				// category 变化 或 科目列表/选中索引/uid 变化时，重置并重新加载所有 tab 数据
				if (categoryChanged || subjectChanged) {
					this.tabs.forEach(tab => {
						this.$set(this.historyData, tab.value, []);
						this.$set(this.hasMoreData, tab.value, true);
						this.$set(this.totalDataCount, tab.value, 0);
						this.$set(this.loading, tab.value, false);
						this.pageNo[tab.value] = 1;
					});
					if (this.tabs.length > 0) {
						const currentType = this.tabs[this.currentTabIndex].value;
						this.fetchData(currentType);
					}
				} else if (this.tabs.length > 0) {
					const currentType = this.tabs[this.currentTabIndex].value;
					if (!this.historyData[currentType] || this.historyData[currentType].length === 0) {
						this.fetchData(currentType);
					}
				}
			});
		},
		methods: {
			// scroll-view 滚动到底部事件
			onScrollToLower(type) {
				// 只有在有更多数据且不在加载中的情况下才请求
				if (this.hasMoreData[type] && !this.loading[type]) {
					this.fetchData(type, true);
				}
			},
			// 监听swiper切换
			onSwiperChange(e) {
				const index = e.detail.current;
				this.currentTabIndex = index;
				const type = this.tabs[index].value;
				// 如果该类型还没有数据，则加载
				if (!this.historyData[type] || this.historyData[type].length === 0) {
					this.fetchData(type);
				}
			},
			// 获取字典数据
		fetchDictData() {
		// 返回Promise，以便在Promise.all中使用
		return new Promise((resolve, reject) => {
			this.$api.getDictData({ type: 'questions_type' }).then(res => {
				if (res.code === 1) {
					// 确保 res.data 是数组类型
					this.dictData = Array.isArray(res.data) ? res.data : [];
					// 设置选项卡，在最前面添加“全部”选项
					this.tabs = [
						{ name: '全部', value: 'all', count: 0 }
					].concat(this.dictData.map(item => ({
						name: item.name,
						value: item.value,
						count: 0
					})));
					// 初始化每个类型的数据容器和状态标记
							this.$set(this.historyData, 'all', []); // 初始化“全部”类型的数据容器
							this.$set(this.hasMoreData, 'all', true); // 初始化是否有更多数据的标记
							this.$set(this.totalDataCount, 'all', 0); // 初始化总数据量
							this.$set(this.loading, 'all', false); // 初始化加载状态
							this.$set(this.scrollIntoView, 'all', ''); // 初始化滚动位置
							this.dictData.forEach(item => {
								this.$set(this.historyData, item.value, []);
								this.$set(this.hasMoreData, item.value, true);
								this.$set(this.totalDataCount, item.value, 0);
								this.$set(this.loading, item.value, false); // 初始化加载状态
								this.$set(this.scrollIntoView, item.value, ''); // 初始化滚动位置
							});
					// 优化：懒加载策略 - 只加载当前激活的tab数据，避免并发请求
					// 如果有预筛选类型（如从每日一练跳过来带 questions_type=3），定位到对应 tab
					if (this._prefilterType) {
						const targetIdx = this.tabs.findIndex(t => t.value === this._prefilterType)
						if (targetIdx >= 0) {
							this.currentTabIndex = targetIdx
						}
					}
					if (this.tabs.length > 0) {
						// 只加载当前选中的tab
						const currentType = this.tabs[this.currentTabIndex].value;
						if (!this.historyData[currentType] || this.historyData[currentType].length === 0) {
							this.fetchData(currentType);
						}
					}
					resolve();
				} else {
					// API调用失败，确保 tabs 仍然是数组
					if (!Array.isArray(this.tabs)) {
						this.tabs = [];
					}
					this.$func.showToast(res.msg || '获取题型列表失败');
					resolve();
				}
			}).catch(err => {
				// 网络错误，确保 tabs 仍然是数组
				if (!Array.isArray(this.tabs)) {
					this.tabs = [];
				}
				console.error('获取题型字典失败:', err);
				this.$func.showToast('网络错误，请重试');
				reject(err);
			})
		});
		},
			// 根据选项卡类型获取历史记录
		getTabHistoryList(type) {
			// 如果是"全部"类型，直接返回专门为"all"类型存储的数据
			// 不再合并其他标签的数据，以确保正确显示API返回的所有数据
			return this.historyData[type] || [];
		},
		// 选项卡切换事件
		onTabChange(index) {
			this.currentTabIndex = index;
			const type = this.tabs[index].value;
			// 如果该类型还没有数据，则加载
			if (!this.historyData[type] || this.historyData[type].length === 0) {
				this.fetchData(type);
			}
		},
		// 加载数据
			fetchData(type, isLoadMore = false) {
			// 如果已经在加载中，或者没有更多数据，则不重复加载
			if (this.loading[type] || !this.hasMoreData[type]) return Promise.resolve();
			
			// 防抖优化：如果不是加载更多，且已经有数据，则直接返回（避免重复请求）
			if (!isLoadMore && this.historyData[type] && this.historyData[type].length > 0) {
				return Promise.resolve();
			}
			
			// 创建并返回一个Promise，便于异步控制
			return new Promise((resolve, reject) => {
				// 快速失败，避免不必要的计算
				if (!this.tabs.length) {
					resolve();
					return;
				}
				
				this.$set(this.loading, type, true);
				
				// 为每个标签类型维护独立的页码
				if (!this.pageNo) {
					this.pageNo = {};
				}
				if (!this.pageNo[type]) {
					this.pageNo[type] = 1;
				}
				
				// 计算当前请求的页码
				// 对于加载更多，使用当前页码；对于重新加载，使用1
				const currentRequestPage = isLoadMore ? this.pageNo[type] : 1;
				
				// 创建独立的请求参数，避免并行请求时参数被覆盖
				const requestParams = {
					page_no: currentRequestPage,
					page_size: this.queryParams.page_size,
					keywords: this.queryParams.keywords,
					questions_type: type === 'all' ? '' : type,
					uid: this.queryParams.uid,
					//examination_uid: this.myQuestionLibList[this.currentSubjectIndex]?.id || 1, // 取当前选中科目的 id 或 uid 作为考试分类筛选条件
				};
				
				// 如果不是加载更多，则重置数据和页码
				if (!isLoadMore) {
					this.$set(this.historyData, type, []);
					this.$set(this.hasMoreData, type, true); // 重置是否有更多数据的标志
					this.pageNo[type] = 1; // 重置页码为1
				}
				
				// 只在第一次加载和用户主动触发时显示loading
				if (!isLoadMore && this.historyData[type].length === 0) {
					uni.showLoading({
						title: '加载中...',
						icon: 'none'
					})
				}
				
				this.$api.apiExaminationHistory(requestParams).then(res => {
					if (res.code === 1) {
						// 优化：利用extend字段一次性更新所有tab的count统计
						if (res.data.extend && Array.isArray(res.data.extend)) {
							// 计算全部类型的总数量
							let totalCount = 0;
							// 批量更新tabs和totalDataCount，减少Vue更新次数
							const tabsToUpdate = [...this.tabs];
							const totalDataCountToUpdate = {...this.totalDataCount};
							
							res.data.extend.forEach(item => {
								if (item.questions_type !== undefined && item.count !== undefined) {
									totalCount += item.count;
									// 更新对应题型的count
									const typeTabIndex = tabsToUpdate.findIndex(tab => tab.value == item.questions_type);
									if (typeTabIndex !== -1) {
										tabsToUpdate[typeTabIndex].count = item.count;
										totalDataCountToUpdate[item.questions_type] = item.count;
									}
								}
							});
							
							// 更新"全部"选项卡的count
							const allTabIndex = tabsToUpdate.findIndex(tab => tab.value === 'all');
							if (allTabIndex !== -1) {
								tabsToUpdate[allTabIndex].count = totalCount;
								totalDataCountToUpdate.all = totalCount;
							}
							
							// 批量更新，减少Vue更新次数
							this.tabs = tabsToUpdate;
							this.totalDataCount = totalDataCountToUpdate;
						}
						
						// 使用适配器处理历史数据（统一时间戳格式）
						const formattedLists = (res.data.lists || []).map(item => {
							return {
								...item,
								// 统一时间戳格式
								submit_time: this.formatSubmitTime(item.submit_time || item.create_time)
							}
						})
						
						// 添加到对应类型的数据列表中
						if (isLoadMore) {
							// 直接添加新数据，减少不必要的DOM操作
							this.historyData[type].push(...formattedLists);
						} else {
							this.$set(this.historyData, type, formattedLists);
						}
						
						// 判断是否还有更多数据
						const hasMore = res.data.lists && res.data.lists.length === this.queryParams.page_size;
						this.$set(this.hasMoreData, type, hasMore);
						
						// 因为页码是下一次请求时使用的
						this.pageNo[type] = currentRequestPage + 1;
					} else {
						this.$func.showToast(res.msg);
						// API调用失败，设置为没有更多数据
						this.$set(this.hasMoreData, type, false);
					}
					resolve(res);
				}).catch(error => {
					reject(error);
					// 请求失败，设置为没有更多数据
					this.$set(this.hasMoreData, type, false);
				}).finally(() => {
					this.$set(this.loading, type, false);
					uni.hideLoading();
				})
			});
			},
				// 科目管理相关方法
				// 显示科目管理弹窗
				showSubjectManager() {
					// 加载科目列表数据
					this.loadQuestionLibList();
					// 显示弹窗
					this.showSubjectPopup = true;
				},
				
				// 科目切换事件处理
				onSubjectTabChange(index) {
					this.currentSubjectIndex = index;
					uni.setStorageSync('selectedTabIndex' + this.selectedCategoryUid, index);
					// 切换科目时，根据新选中的科目更新题库ID
					if (this.myQuestionLibList.length > 0 && index < this.myQuestionLibList.length) {
						// 用户主动切换科目，释放外部传入的 uid 锁
						this._lockedUid = false;
						this.queryParams.uid = this.myQuestionLibList[index].library_uid || this.myQuestionLibList[index].id || this.myQuestionLibList[index].uid;
						uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
					}
					// 优化：重置所有标签页的数据和状态
					this.tabs.forEach(tab => {
						this.$set(this.historyData, tab.value, []);
						this.$set(this.hasMoreData, tab.value, true);
						this.$set(this.totalDataCount, tab.value, 0);
						this.$set(this.loading, tab.value, false);
						this.pageNo[tab.value] = 1;
						// 重置选项卡的徽章数量
						const tabIndex = this.tabs.findIndex(t => t.value === tab.value);
						if (tabIndex !== -1) {
							this.$set(this.tabs[tabIndex], 'count', 0);
						}
					});
					// 优化：只加载当前激活的标签页数据，其他tab切换时再加载
					if (this.tabs.length > 0) {
						const currentType = this.tabs[this.currentTabIndex].value;
						this.fetchData(currentType);
					}
				},
				
				// 从本地存储中恢复用户选择的科目
		restoreUserSubjects() {
			// 返回Promise，以便在Promise.all/then中使用
			return new Promise((resolve, reject) => {
				try {
					// 获取当前选中的分类ID
					const selectedCategoryUid = uni.getStorageSync('selectedCategoryUid');
					if (selectedCategoryUid) {
						// 从本地存储中获取用户选择的科目
						const savedQuestionLibList = uni.getStorageSync('myQuestionLibList' + selectedCategoryUid);
						if (savedQuestionLibList && Array.isArray(savedQuestionLibList) && savedQuestionLibList.length > 0) {
							// 变化检测：对比 saved 与当前列表是否一致
							const isSameList = this.myQuestionLibList.length === savedQuestionLibList.length &&
								savedQuestionLibList.every((s, i) => {
									const cur = this.myQuestionLibList[i];
									if (!cur) return false;
									return (cur.library_uid || cur.uid || cur.id) === (s.library_uid || s.uid || s.id);
								});
							let uidChanged = false;
							let indexChanged = false;
							let newUid = '';

							// 更新我的科目列表
							this.myQuestionLibList = savedQuestionLibList;
							// 同步到全局 knowledge key，与首页对齐
							uni.setStorageSync('knowledgeMySubjects', savedQuestionLibList);
							const savedUids = (savedQuestionLibList || []).map((s) => s.id || s.uid || s.library_uid).filter(Boolean);
							uni.setStorageSync('knowledgeCategoryUids', savedUids);

							// 优先用持久化的 tab 索引恢复选中，其次回退到 knowledgeCurrentSubjectUid 匹配
							const savedTabIndex = uni.getStorageSync('selectedTabIndex' + this.selectedCategoryUid);
							let newIndex = 0;
							if (savedTabIndex !== '' && savedTabIndex !== null && typeof savedTabIndex !== 'undefined') {
								newIndex = parseInt(savedTabIndex);
							} else {
								const currentUid = uni.getStorageSync('knowledgeCurrentSubjectUid') || '';
								if (currentUid) {
									const matched = this.myQuestionLibList.findIndex(
										s => String(s.library_uid || '') === String(currentUid) || String(s.id || s.uid || '') === String(currentUid)
									);
									if (matched >= 0) newIndex = matched;
								}
							}
							// 边界保护：确保索引不越界
							if (newIndex >= this.myQuestionLibList.length) newIndex = Math.max(0, this.myQuestionLibList.length - 1);
							const prevIndex = this.currentSubjectIndex;
							this.currentSubjectIndex = newIndex;
							indexChanged = prevIndex !== newIndex;

							// 更新科目切换标签列表
							this.updateScrollList();
							// 如果有科目，更新题库ID
							if (this.myQuestionLibList[this.currentSubjectIndex]) {
								newUid = this.myQuestionLibList[this.currentSubjectIndex].library_uid || this.myQuestionLibList[this.currentSubjectIndex].id || this.myQuestionLibList[this.currentSubjectIndex].uid;
								if (newUid && String(this.queryParams.uid || '') !== String(newUid)) {
									uidChanged = true;
								}
								if (!this._lockedUid) {
									this.queryParams.uid = newUid;
								}
								uni.setStorageSync('knowledgeCurrentSubjectUid', newUid);
							}

							// 变化检测结果传给 onShow/onLoad，用于决定是否刷新列表
							this._restoreInfo = { isSameList, uidChanged, indexChanged };
							resolve();
						} else {
							// 如果本地没有保存的科目，加载默认科目列表
							this.loadQuestionLibList();
							this._restoreInfo = null;
							resolve();
						}
					} else {
						// 如果没有选中的分类ID，加载默认科目列表
						this.loadQuestionLibList();
						this._restoreInfo = null;
						resolve();
					}
				} catch (error) {
					console.error('恢复用户科目失败:', error);
					reject(error);
				}
			});
		},
				
				// 科目保存事件处理
				handleSubjectsSave(subjects) {
					this.saveSubjectsToStorage(subjects)
					this.myQuestionLibList = [...subjects]
					this.updateScrollList()
				},
				// 科目添加事件处理
				handleSubjectsAdd(subject, subjects) {
					this.saveSubjectsToStorage(subjects)
					this.myQuestionLibList = [...subjects]
					this.updateScrollList()
				},
				// 科目移除事件处理
				handleSubjectsRemove(index, subjects) {
					this.saveSubjectsToStorage(subjects)
					this.myQuestionLibList = [...subjects]
					this.updateScrollList()
				},
				// 保存用户选择的科目到本地存储
				saveSubjectsToStorage(subjects) {
					// 获取当前选中的分类ID
					let selectedCategoryUid = uni.getStorageSync('selectedCategoryUid');
					// 如果没有分类ID，使用默认值或从其他地方获取
					if (!selectedCategoryUid) {
						// 尝试从当前选中的科目ID获取
						selectedCategoryUid = this.myQuestionLibList[0]?.id || this.myQuestionLibList[0]?.uid || 'default';
						// 保存分类ID到本地存储
						uni.setStorageSync('selectedCategoryUid', selectedCategoryUid);
					}
					// 保存用户选择的科目到本地存储
					uni.setStorageSync('myQuestionLibList' + selectedCategoryUid, subjects);
					uni.setStorageSync('knowledgeMySubjects', subjects);
					const uids = (subjects || []).map(s => s.id || s.uid).filter(Boolean);
					uni.setStorageSync('knowledgeCategoryUids', uids);
				},
				
				// 加载科目列表
				loadQuestionLibList() {
					if (this.loadingQuestionLib) return;
					this.loadingQuestionLib = true;
					const run = () => {
						const stm = this.$refs.stm;
						if (!stm) { this.loadingQuestionLib = false; return }
						stm.resolveSubjectsList(this.selectedCategoryUid).then(list => {
							this.questionLibList = list;
							if (this.myQuestionLibList.length === 0) { this.myQuestionLibList = list.slice(0, 2); this.updateScrollList(); }
							this.loadingQuestionLib = false;
						}).catch(() => { this.loadingQuestionLib = false });
					};
					this.$refs.stm ? run() : this.$nextTick(run);
				},
				
				// 更新科目切换标签列表
				updateScrollList() {
					// 根据myQuestionLibList生成scrollList
					this.scrollList = this.myQuestionLibList.map(subject => ({
						name: subject.name
					}));
					
					// 确保currentSubjectIndex索引在有效范围内
					if (this.currentSubjectIndex >= this.scrollList.length) {
						this.currentSubjectIndex = Math.max(0, this.scrollList.length - 1);
						// 如果有科目，更新题库ID
						if (this.myQuestionLibList[this.currentSubjectIndex]) {
							if (!this._lockedUid) {
								this.queryParams.uid = this.myQuestionLibList[this.currentSubjectIndex].library_uid || this.myQuestionLibList[this.currentSubjectIndex].id || this.myQuestionLibList[this.currentSubjectIndex].uid;
							}
							uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
						}
					}
				},
			// 跳转题库答题结果
			submitDetail(type, index) {
				const item = this.historyData[type][index];
				// 使用uid作为唯一标识符
				this.$func.navigatorTo('/subpages/examHistory/history/analysis?uid=' + item.uid + '&examination_uid=' + this.queryParams.uid);
			},
			// 答题分析
			showDesc(type, index) {
				const item = this.historyData[type][index];
				// 使用uid作为唯一标识符
				this.$func.navigatorTo('/subpages/examHistory/history/chart?uid=' + item.uid + '&examination_uid=' + this.queryParams.uid);
			},
			// 本次答题正确率（无从判断时返回 null）
			getAccuracy(item) {
				const correct = Number(item && item.correct_count) || 0;
				const error = Number(item && item.error_count) || 0;
				const total = correct + error;
				return total > 0 ? Math.round((correct / total) * 100) : null;
			},
			// 正确率颜色档位
			getAccuracyLevel(item) {
				const accuracy = this.getAccuracy(item);
				if (accuracy === null || accuracy >= 85) return 'high';
				if (accuracy >= 60) return 'mid';
				return 'low';
			},
			// 数值展示：去掉无意义的小数位
			formatNum(value) {
				const num = Number(value);
				if (!isFinite(num)) return '0';
				return Number.isInteger(num) ? String(num) : String(parseFloat(num.toFixed(2)));
			},
			goBack() {
				uni.navigateBack()
			},
					
			// 格式化提交时间（使用数据适配器统一处理）
			formatSubmitTime(timestamp) {
				if (!timestamp) return '-'
						
				// 如果已经是格式化的日期字符串（包含 . 或 -），直接返回
				if (typeof timestamp === 'string' && (timestamp.includes('.') || timestamp.includes('-') || timestamp.includes('/'))) {
					return timestamp
				}
						
				try {
					// 使用适配器统一时间戳为 13 位
					const normalized = ExamDataAdapter.normalizeTimestamp(timestamp)
					const date = new Date(normalized)
							
					if (isNaN(date.getTime())) {
						console.warn('[答题历史] 无效的时间戳:', timestamp)
						return '-'
					}
							
					const year = date.getFullYear()
					const month = String(date.getMonth() + 1).padStart(2, '0')
					const day = String(date.getDate()).padStart(2, '0')
					const hour = String(date.getHours()).padStart(2, '0')
					const minute = String(date.getMinutes()).padStart(2, '0')
							
					return `${year}.${month}.${day} ${hour}:${minute}`
				} catch (error) {
					console.error('[答题历史] 时间格式化失败:', error)
					return '-'
				}
			},
		},
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	.page {
		background: #F4F6FA;
		min-height: 100vh;
	}

	::v-deep .plaClass {
		color: #999;
		text-align: start;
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

.exam-swiper {
		/* 恢复固定高度，确保swiper能正确显示 */
		min-height: calc(100vh - 60rpx);
		/* 使用flex布局让内容自适应 */
		display: flex;
		overflow: hidden;
	}
	
	/* 确保swiper-item能正确显示内容 */
	.exam-swiper swiper-item {
		height: 100%;
		display: flex;
		flex-direction: column;
	}
	
	.subject-manager-fixed {
		/* 固定在顶部 */
		position: fixed;
		/* 确保宽度为100% */
		width: 100%;
		/* 背景色，避免内容透传 */
		background-color: #ffffff;
		/* 确保在内容之上 */
		z-index: 100;
	}

	.tabs-fixed-container {
		/* 固定在顶部 */
		position: fixed;
		/* 确保宽度为100% */
		width: 100%;
		/* 背景色，避免内容透传 */
		background-color: #ffffff;
		/* 确保在内容之上 */
		z-index: 90;
		/* 添加底部阴影，增强视觉效果 */
		box-shadow: 0 2rpx 8rpx rgba(0, 0, 0, 0.05);
	}
	
	/* 为内容区域添加padding-top，避免被固定选项卡遮挡 */
	.exam-swiper {
		/* 添加顶部padding，避免内容被固定选项卡和科目切换组件遮挡 */
		padding-top: 170rpx;
	}
	
	.exam-ul {
		/* 设置高度，预留足够空间显示加载更多 */
		height: calc(100vh - 260rpx);
		/* 移除不必要的overflow-y，scroll-view本身有滚动功能 */
		/* 避免滚动条影响布局 */
		padding: 16rpx 24rpx;
		-webkit-overflow-scrolling: touch;
		
		.exam-li {
			background: #fff;
			border-radius: 24rpx;
			padding: 24rpx;
			margin-bottom: 20rpx;
			box-shadow: 0 6rpx 24rpx rgba(31, 45, 84, 0.06);
		}

		.exam-li__head {
			display: flex;
			align-items: center;
			justify-content: space-between;
		}

		.exam-li__title {
			flex: 1;
			min-width: 0;
			font-size: 30rpx;
			font-weight: 600;
			line-height: 42rpx;
			color: #1F2D54;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}

		.exam-li__badge {
			flex-shrink: 0;
			margin-left: 16rpx;
			padding: 4rpx 16rpx;
			border-radius: 999rpx;
			font-size: 22rpx;
			font-weight: 600;
			line-height: 32rpx;
		}

		.exam-li__badge.level-high {
			background: #E7F8EE;
			color: #2FA96B;
		}

		.exam-li__badge.level-mid {
			background: #FFF3E2;
			color: #C97A00;
		}

		.exam-li__badge.level-low {
			background: #FDECEE;
			color: #FF6B7A;
		}

		.exam-li__meta {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			margin-top: 8rpx;
			font-size: 24rpx;
			color: #9AA3B5;
		}

		.meta-item {
			display: flex;
			align-items: center;
		}

		.meta-icon {
			margin-right: 6rpx;
		}

		.meta-divider {
			width: 1rpx;
			height: 24rpx;
			background: #E9EDF5;
			margin: 0 18rpx;
		}

		.meta-correct {
			color: #35B86B;
		}

		.meta-error {
			color: #FF6B7A;
			margin-left: 20rpx;
		}

		.exam-li__stats {
			display: flex;
			flex-wrap: wrap;
			margin-top: 16rpx;
		}

		.stat-chip {
			display: flex;
			align-items: center;
			padding: 8rpx 16rpx;
			margin-right: 12rpx;
			margin-bottom: 8rpx;
			border-radius: 10rpx;
			background: #F6F8FC;
			font-size: 22rpx;
		}

		.chip-label {
			color: #9AA3B5;
			margin-right: 8rpx;
		}

		.chip-value {
			color: #1F2D54;
			font-size: 24rpx;
			font-weight: 600;
		}

		.chip-value.score {
			color: #E8830C;
		}

		.chip-value.integral {
			color: #2FA96B;
		}

		.chip-total {
			margin-left: 4rpx;
			font-size: 22rpx;
			color: #9AA3B5;
		}

		.exam-li__actions {
			display: flex;
			margin-top: 24rpx;
		}

		.action-btn {
			flex: 1;
			min-width: 0;
			height: 60rpx;
			border-radius: 30rpx;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 26rpx;
			font-weight: 500;
			white-space: nowrap;
		}

		.action-primary {
			color: #ffffff;
		}

		.action-ghost {
			margin-left: 20rpx;
		}

		.action-btn-hover {
			opacity: 0.85;
		}
		
		/* 确保加载更多提示在底部显示 */
		.load-more-tip {
			margin-top: 10rpx;
			margin-bottom: 20rpx;
			text-align: center;
		}
		
		/* 加载更多容器样式 */
		.load-more-container {
			margin-top: 10rpx;
			margin-bottom: 20rpx;
			text-align: center;
			width: 100%;
			padding: 20rpx 0;
		}

	}

	/* 移除不再使用的样式 */
	.exam-list-btn {
		display: none;
	}
	
	/* 加载更多提示样式 */
	.load-more-tip {
		text-align: center;
		padding: 30rpx 0;
		font-size: 26rpx;
		color: #999;
	}
	
	/* 空状态容器 */
	.empty-container {
		min-height: 400rpx;
		display: flex;
		align-items: center;
		justify-content: center;
	}
</style>

