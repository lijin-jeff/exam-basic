<template>
  <view class="page" :style="themeVars + ';max-height:100vh;'">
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
        <text class="tn-text-bold tn-text-xl tn-color-white">
          {{ htmlname }}
        </text>
      </tn-nav-bar>
    </view>
    <view
      :style="{paddingTop: vuex_custom_bar_height + 'px'}"
    >
      <!-- 科目切换组件 -->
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
      <!-- 内容区域 -->
      <view class="tab-content">
        <!-- 已消灭的错题和全部错题统计 -->
        <view class="stats-section-top tn-bg-white tn-radius tn-shadow-sm tn-margin-bottom tn-flex tn-flex-row-between tn-flex-col-center">
            <view class="stats-item-success tn-flex-1 tn-padding tn-margin-right-sm tn-radius tn-text-center">
              <text class="stats-label tn-text-center tn-text-md">
                已消灭的错题： {{ errorStats.eliminated_errors }}
              </text>
            </view>
            <view class="stats-item-error tn-flex-1 tn-padding tn-radius tn-text-center">
              <text class="stats-label tn-text-center tn-text-md">
                全部错题：{{ errorStats.total_errors }}
              </text>
            </view>
        </view>
        
        <!-- 顶部滑动tab组件 -->
        <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-bg-white tn-margin-bottom-sm" style="flex-wrap: wrap;">
          <tn-tabs-swiper 
            ref="tabsSwiper"
            :list="innerTabs" 
            :current="innerCurrentTabIndex"
            :active-color="mainColor"
            :inactive-color="'#666666'"
            class="tn-flex-1 tn-text-lg"
            :swiper-config="{duration: 300, circular: false}"
            @change="onInnerTabChange"
          />
          <!-- 打印错题按钮 -->
          <view class="print-btn-container tn-margin-right-sm">
            <text class="tn-icon-vip tn-color-orangeyellow"></text>
            <tn-button
              type="primary"
              size="md"
              shape="round"
              padding="0 10rpx"
              margin="0 0 20rpx 0"
              fontSize="24"
              @click="onPrintErrorClick"
            >
              打印错题
            </tn-button>
            <!-- 排序图标和选择器 -->
            <text v-if="innerCurrentTabIndex === 0" class="tn-icon-sort tn-padding-sm tn-color-gray" @click="showSortSelect = true"></text>
            <tn-select
              v-model="showSortSelect"
              mode="single"
              :list="sortOptions"
              @confirm="onSortConfirm"
              :searchShow="false"
            />

          </view>
          <!-- 错题自动消除开关和排序功能 -->
          <view class="tn-flex tn-flex-row-right tn-items-center tn-padding-horizontal tn-margin-right-sm" style="width: 100%; margin-top: -20rpx;">
            <view class="tn-flex tn-flex-row-right tn-items-center">
              <text class="on-auto-text tn-color-gray tn-margin-right-xs">{{ autoEliminateSwitch ? '答对2次后移出我的错题' : '答对1次后移出我的错题' }}</text>
              <tn-switch 
                v-model="autoEliminateSwitch" 
                :activeColor="mainColor"
                size="29"
                @change="onAutoEliminateSwitchChange"
              />
            </view>
          </view>
        </view>
        

        
        <!-- 滑动内容区域 -->
        <swiper
          ref="swiper"
          class="inner-swiper tn-bg-white tn-radius tn-shadow-sm"
          :current="innerCurrentTabIndex"
          :duration="300"
          :circular="false"
          :vertical="false"
          @change="onInnerSwiperChange"
          @animationfinish="onInnerSwiperAnimationFinish"
        >
          <!-- 高频错题 -->
            <swiper-item>
              <view class="type-list-section">
                <!-- 高频错题列表 -->
                <scroll-view
                  class="list-container"
                  scroll-y
                  @scrolltolower="onScrollToLower"
                  @refresherrefresh="onRefresherRefresh"
                  :refresher-enabled="true"
                  :refresher-threshold="80"
                  :refresher-triggered="refresherTriggered"
                  refresher-default-style="black"
                >
                  <!-- 加载中状态：覆盖整个列表区域 -->
                  <view v-if="loading" class="loading-container tn-margin-top-lg tn-text-center">
                    <tn-loading
                      mode="spinner"
                      text="加载中..."
                    />
                  </view>
                  
                  <!-- 非加载中状态 -->
                  <view v-else>
                    <!-- 如果有数据，显示列表 -->
                    <view class="time-line__wrap tn-padding">
                    <view
                      v-if="collectData && collectData.length > 0"
                      class="error-timeline"
                    >
                      <view
                        v-for="(item, index) in collectData"
                        :key="item.question_uid"
                        class="error-timeline__item"
                      >
                        <view class="time-line-item__node error-timeline__node">
                          <view v-if="item.error_count > 0" class="time-line-item__node--icon time-line-item__node--error-count">
                            {{ item.error_count }}
                          </view>
                        </view>
                        <view class="time-line-item__content tn-flex tn-flex-row">
                          <view class="time-line-item__content__left tn-flex-1">
                            <view class="time-line-item__content__title tn-flex tn-flex-row tn-items-center">
                              <text>{{ item.exam_type_name }}</text>
                              <view v-if="item.is_high_frequency || item.error_count >= 2" class="high-frequency-badge tn-margin-left-xs tn-flex tn-items-center tn-justify-center">
                                高频错题
                              </view>
                            </view>
                            <view class="time-line-item__content__desc">
                              <text class="tn-text-gray">难度：{{ ['', '简单', '中等', '困难'][item.exam_level || 0] }} | 分值：{{ item.score || 0 }} | 错误次数：{{ item.error_count || 0 }}</text>
                            </view>
                            <view class="time-line-item__content__desc tn-margin-top-xs">
                              <text class="tn-text-gray">{{ item.title_text }}</text>
                            </view>
                            <view class="time-line-item__content__desc tn-margin-top-xs">
                              <text class="tn-color-success">正确答案：{{ item.correct_answer_text }}</text>
                            </view>
                            <view class="time-line-item__content__time tn-margin-top-xs">
                              最近做题时间：{{ item.update_time || item.create_time }}
                            </view>
                          </view>
                          <view class="time-line-item__content__right tn-flex tn-flex-row-center tn-flex-col-center tn-margin-left-xs">
                            <view
                              class="list-view-btn"
                              :style="{ backgroundColor: mainColor }"
                              hover-class="list-view-btn--hover"
                              @click="showActionSheetMenu('all', item.question_uid, index)"
                            >
                              查看
                            </view>
                          </view>
                        </view>
                      </view>
                    </view>
                    </view>
                    <!-- 空状态：区分加载失败与确实没有错题，并给出下一步入口 -->
                    <view
                      v-if="collectData.length === 0"
                      class="error-empty"
                    >
                      <tn-empty
                        mode="list"
                        :text="loadFailed ? '错题数据加载失败' : '暂无高频错题数据'"
                      />
                      <view class="error-empty__desc">
                        {{ loadFailed ? '网络不太顺畅，稍后重试' : '做题时答错的题目会在这里汇总' }}
                      </view>
                      <tn-button
                        :background-color="mainColor"
                        plain
                        :border="true"
                        width="300rpx"
                        height="76rpx"
                        padding="0"
                        @click="loadFailed ? retryHighFrequency() : goQuestionLib()"
                      >
                        <text class="tn-text-df">
                          {{ loadFailed ? '重新加载' : '去刷题' }}
                        </text>
                      </tn-button>
                    </view>
                    
                    <!-- 加载更多：只有当有数据时显示，根据状态显示不同内容 -->
                    <view v-else class="load-more-container tn-padding-bottom">
                      <tn-load-more 
                        :status="loading ? 'loading' : (hasMoreData ? 'loadmore' : 'nomore')" 
                        loadingIconType="flower"
                        :loadText="{
                          loadmore: '上拉加载更多',
                          loading: '加载中...',
                          nomore: '没有更多数据啦'
                        }"
                        fontColor="#666"
                        :fontSize="28"
                      />
                    </view>
                  </view>
                </scroll-view>
              </view>
            </swiper-item>
          <!-- 按题型 -->
          <swiper-item>
            <view class="type-list-section">
              <!-- 题型列表 -->
              <view>
                <view
                  v-for="(type, index) in typeTabs.slice(1)"
                  :key="index"
                  class="type-item tn-flex tn-flex-row-between tn-flex-col-center tn-radius tn-bg-white tn-shadow-sm"
                  hover-class="type-item-hover"
                  @click="showActionSheetMenu('type', type.value, index)"
                >
                  <text class="type-name tn-text-lg tn-text-bold">
                    {{ type.name }}
                  </text>
                  <view class="type-count tn-flex tn-flex-row-center tn-items-center">
                    <text class="count-number tn-text-lg tn-text-bold tn-color-warning">
                      {{ type.count || 0 }}
                    </text>
                    <text class="tn-icon-right tn-margin-left-xs tn-color-gray tn-text-xl" />
                  </view>
                </view>
              </view>
            </view>
          </swiper-item>
        
          <!-- 按章节 -->
          <swiper-item>
            <view class="tab-content chapter-tab-content tn-bg-gray-light">
              <!-- 章节列表 -->
              <scroll-view
                class="list-container tn-padding"
                scroll-y
              >
                <!-- 加载状态 -->
                <view
                  v-if="loadingChapter && isFirstLoadChapter"
                  class="loading-container tn-margin-top-lg tn-text-center"
                >
                  <tn-loading
                    mode="spinner"
                    text="加载中..."
                  />
                </view>
              
                <!-- 空状态 -->
                <view
                  v-else-if="!loadingChapter && chapterList.length === 0"
                  class="empty-container tn-margin-top-lg"
                >
                  <tn-empty
                    mode="list"
                    text="暂无章节数据"
                  />
                </view>
              
                <!-- 章节列表 -->
                <view v-else>
                  <view
                    v-for="(group, groupIndex) in chapterList"
                    :key="group._key"
                    class="group-item tn-bg-white tn-radius tn-shadow-sm tn-margin-bottom"
                  >
                    <view
                      class="group-header"
                      :class="{ expanded: expandedMap[group._key] }"
                    >
                      <view class="group-header-content">
                        <view
                          class="group-title-section"
                          @click="menuExpend(groupIndex)"
                        >
                          <text
                            class="arrow-icon"
                          :class="expandedMap[group._key] ? 'tn-icon-reduce-circle-fill tn-text-xxl tn-color-blue' : 'tn-icon-add-fill tn-text-xxl tn-color-blue'"
                          />
                          <text class="group-title">
                            {{ group.title }}
                          </text>
                        </view>
                        <!-- 一级章节统计数据显示在标题下方 -->
                        <!-- 错题统计数据 -->
                        <view class="group-stats-under-title">
                          <view class="stats-item" hover-class="stats-item-hover">
                            <text class="stats-icon tn-icon tn-icon-close-circle" />
                            <text class="stats-text">
                              错题数: {{ group.error_count || 0 }}
                            </text>
                          </view>
                        </view>
                      </view>
                      <view
                        class="chapter-btn"
                        hover-class="chapter-btn--hover"
                        @click.stop="showActionSheetMenu('chapter', group.uid, groupIndex)"
                      >
                        纠错
                      </view>
                    </view>
                  
                    <!-- 子章节列表 -->
                    <view
                      v-if="expandedMap[group._key] && group.has_children"
                      class="children-list tn-margin-left-lg tn-strip-top-min"
                    >
                      <view
                        v-for="(item, itemIndex) in group.children"
                        :key="item._key"
                        class="list-item-vertical"
                        hover-class="list-item-vertical-hover"
                      >
                        <div class="item-header">
                          <view class="item-header-content">
                            <view
                              class="item-title-section"
                              :class="{ 'has-children': item.has_children }"
                              @click="toggleChildChapter(item)"
                            >
                              <text
                                v-if="item.has_children"
                                class="child-arrow"
                              :class="expandedMap[item._key] ? 'tn-icon-reduce-circle tn-text-xl tn-color-blue' : 'tn-icon-add-circle tn-text-xl tn-color-blue'"
                              />
                              <text class="item-title">
                                {{ item.title }}
                              </text>
                            </view>
                            <!-- 错题统计数据 -->
                            <view class="group-stats-under-title item-stats-under-title">
                              <view class="stats-item" hover-class="stats-item-hover">
                                <text class="stats-text">
                                  错题数: {{ item.error_count || 0 }}
                                </text>
                              </view>
                            </view>
                          </view>
                          <view
                              class="chapter-btn"
                              hover-class="chapter-btn--hover"
                              @click.stop="showActionSheetMenu('chapter', item.uid, itemIndex)"
                            >
                            纠错
                          </view>
                        </div>
                      
                        <!-- 三级子章节列表 -->
                        <view
                          v-if="expandedMap[item._key] && item.has_children"
                          class="grandchildren-container"
                        >
                          <view
                            v-for="(subItem, subItemIndex) in item.children" :key="subItem._key"
                            class="grandchild-item-vertical"
                            hover-class="grandchild-item-vertical-hover">
                            <div class="item-header">
                              <view class="item-header-content">
                                <view
                                  class="item-title-section"
                                  :class="{ 'has-children': subItem.has_children }"
                                  @click="toggleChildChapter(subItem)"
                                >
                                  <text
                                    v-if="subItem.has_children"
                                    :class="expandedMap[subItem._key] ? 'tn-icon-reduce-circle tn-text-xl tn-color-blue' : 'tn-icon-add-circle tn-text-xl tn-color-blue'"
                                  />
                                  <text class="item-title grandchild-title">
                                    {{ subItem.title }}
                                  </text>
                                </view>
                                <!-- 错题统计数据 -->
                                <view class="group-stats-under-title item-stats-under-title">
                                  <view class="stats-item" hover-class="stats-item-hover">
                                    <text class="stats-text">
                                      错题数: {{ subItem.error_count || 0 }}
                                    </text>
                                  </view>
                                </view>
                              </view>
                              <view
                                 class="chapter-btn"
                                hover-class="chapter-btn--hover"
                                @click.stop="showActionSheetMenu('chapter', subItem.uid, subItemIndex)"
                              >
                                纠错
                              </view>
                            </div>
                          </view>
                        </view>
                      </view>
                    </view>
                  </view>
                </view>
              </scroll-view>
            </view>
          </swiper-item>
        </swiper>
      
        <!-- 操作菜单 -->
        <tn-action-sheet
          v-model="showActionSheet"
          :list="actionSheetList"
          :cancel-btn="true"
          :cancel-text="'取消'"
          @click="onActionSheetClick"
          @close="onActionSheetClose"
        />
      </view>
    </view>
  </view>
</template>

<script>
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
export default {
  name: 'QuestionError',
  components: {SubjectTabsManager},
  mixins: [template_page_mixin],
  data() {
    return {
      htmlname: '我的错题',
      mainColor: getApp().globalData.mainColor,
      // 科目管理
      showSubjectPopup: false, // 控制科目管理弹窗显示/隐藏
      loadingQuestionLib: false, // 加载状态
      questionLibList: [], // 全部科目列表
      myQuestionLibList: [], // 我的科目列表
      scrollList: [], // 科目切换标签列表
      currentSubjectIndex: 0, // 当前选中的科目索引
      selectedCategoryUid: uni.getStorageSync('selectedCategoryUid'), // 从本地存储中恢复分类ID
      // 错题统计数据
      errorStats: {
        total_errors: 0,
        eliminated_errors: 0,
        elimination_rate: 0
      },
      // 题型统计数据
      typeStats: [],
      // 章节统计数据
      chapterStats: [],
      currentTabIndex: 0,
      // 分类相关数据
      totalDataCount: {}, // 存储每个tab的总数据量
      tabs: [], // 做题类型选项卡
      // 章节相关数据
      chapterTabs: [
        { name: '全部章节', value: 'all' }
      ],
      activeChapterIndex: 0,
      activeChapter: 'all',
      // 章节列表数据（data 中只放一级节点，子级展开时懒注入）
      chapterList: [],
      // 展开状态独立存放，避免深层 $set 触发整组子树重传
      expandedMap: {},
      loadingChapter: false,
      isFirstLoadChapter: true,
      // 题型分类数据
      typeTabs: [],
      activeTypeIndex: 0,
      activeType: 'all',
      examTypeMap: {}, // 题型映射关系
      // 内部滑动tab数据
      innerTabs: [
        { name: '高频错题', value: 'high_error' },
        { name: '按题型', value: 'type' },
        { name: '按章节', value: 'chapter' }
      ],
      innerCurrentTabIndex: 0,
      // 错题数据：按做题类型存储
      errorData: {}, // 错题列表，按做题类型存储
      collectData: [], // 高频错题列表
      loadFailed: false, // 高频错题加载失败标记
      hasMoreData: true, // 是否还有更多数据
      loading: false, // 加载状态
      pageNo: 1, // 当前页码
      refresherTriggered: false, // 下拉刷新触发状态
      dictData: [], // 字典数据
      queryParams: {
        page_no: 1,
        page_size: 20, // 分页大小
        uid: '', // 题库ID
        exam_type: '', // 题型
        questions_type: '', // 做题类型
        chapter_uid: '', // 章节ID
      },
      // 错误信息
      errorMsg: '',
      // actionSheet相关数据
      showActionSheet: false,
      selectedErrorItem: null,
      actionSheetList: [
        { text: '查看（背题模式）', color: '#1890ff', fontSize: 28 },
        { text: '消灭（学练结合）', color: '#ff4d4f', fontSize: 28 },
      ],
      // 自动消除错题开关
      autoEliminateSwitch: true,
      // 排序相关数据
      showSortSelect: false,
      sortOptions: [
        { value: 'error_count', label: '错误次数' },
        { value: 'update_time', label: '做题时间' },
        { value: 'exam_type', label: '题型' },
        { value: 'exam_level', label: '难度' },
      ],
      selectedSort: null,
      sortDirection: 'desc', // 默认排序方向
      currentSortField: 'error_count', // 当前排序字段
    }
  },
  computed: {
  },
  onLoad(option) {
    // 检查登录状态，未登录时跳转登录页（只检查一次）
    const { isUserLoggedIn, navigateToLogin } = require('@/util/userStore.js')
    if (!isUserLoggedIn()) {
      this._redirectingToLogin = true
      uni.showToast({
        title: '请先登录',
        icon: 'none'
      })
      setTimeout(() => {
        navigateToLogin('', { rebuild: true })
      }, 500)
      return
    }
    
    // 获取题库ID
    this.queryParams.uid = option.uid || '';
    // 从本地存储中恢复用户选择的科目（内部会在列表变化时自动触发 fetchErrorStats + fetchHighFrequencyErrors）
    this.restoreUserSubjects();
    
    // 从本地存储中恢复自动消除错题开关状态（先本地即时显示，再用服务端权威值校正）
    const threshold = uni.getStorageSync('autoEliminateThreshold');
    if (threshold === 1) {
      this.autoEliminateSwitch = false;
    } else {
      this.autoEliminateSwitch = true;
    }
    // 服务端 auto_eliminate_threshold 才是消灭判定的实际依据，跨设备/清缓存后以此为准
    this.$api.apiUserInfo().then(res => {
      if (res.code === 1 && res.data && res.data.auto_eliminate_threshold != null) {
        const serverVal = Number(res.data.auto_eliminate_threshold);
        this.autoEliminateSwitch = serverVal !== 1;
        uni.setStorageSync('autoEliminateThreshold', serverVal);
      }
    }).catch(() => {});
    
  },
  onShow() {
    if (this._redirectingToLogin) return
    const newCategoryUid = uni.getStorageSync('selectedCategoryUid');
    const categoryChanged = newCategoryUid && newCategoryUid !== this.selectedCategoryUid;
    if (categoryChanged) {
      this.selectedCategoryUid = newCategoryUid;
      this.loadQuestionLibList();
    }
    this.restoreUserSubjects();
    // 首次进入由 onLoad 负责加载；此后每次显示（如答题页消灭错题后返回）刷新统计与高频错题
    if (!this._inited) {
      this._inited = true;
      // 首屏兜底：restoreUserSubjects 走的是默认科目列表（没发统计请求）时补一次
      if (this.queryParams.uid && (categoryChanged || !this._statsFetched)) {
        this.fetchErrorStats();
        if (this.innerCurrentTabIndex === 0) this.fetchHighFrequencyErrors();
      }
      return;
    }
    this.fetchErrorStats();
    // 不重置页码/加载态：列表刷新由 fetchHighFrequencyErrors 内部按第 1 页覆盖，
    // 避免强行解锁 loading 后与飞行中的请求并发、响应乱序覆盖列表
    this.fetchHighFrequencyErrors(false);
  },
  methods: {
    // 返回上一页
    goBack() {
      uni.navigateBack();
    },
    // 内部选项卡切换事件
    onInnerTabChange(index) {
      this.innerCurrentTabIndex = index;
      // 切换标签时重置所有查询参数，避免参数交叉影响
      this.resetQueryParams();
      
      // 切换到高频错题标签时加载数据
      if (index === 0) {
        // 重置高频错题数据状态，确保每次切换都能重新加载
        this.hasMoreData = true;
        this.pageNo = 1;
        this.fetchHighFrequencyErrors();
      }
    },
    // 监听内部swiper切换
    onInnerSwiperChange(e) {
      const index = e.detail.current;
      this.innerCurrentTabIndex = index;
      // 切换标签时重置所有查询参数，避免参数交叉影响
      this.resetQueryParams();
    },
    // 内部swiper动画结束事件
    onInnerSwiperAnimationFinish(e) {
      const index = e.detail.current;
      // 根据Tuniao UI文档要求，必须将组件的current参数设置为animationfinish中的返回值
      this.innerCurrentTabIndex = index;
      // 切换标签时重置所有查询参数，避免参数交叉影响
      this.resetQueryParams();
    },
    // 重置查询参数
    resetQueryParams() {
      // 重置所有查询条件
      this.queryParams.chapter_uid = '';
      this.queryParams.exam_type = '';
      this.queryParams.questions_type = '';
    },
    // 根据选项卡类型获取错题列表
    getTabErrorList(type) {
      // 如果是"全部"类型，直接返回专门为"all"类型存储的数据
      // 不再合并其他标签的数据，以确保正确显示API返回的所有数据
      return this.errorData[type] || [];
    },

    // 显示操作菜单
    showActionSheetMenu(active, type, itemIndex) {
      // 根据类型检查是否有错题数据
      let hasErrors = false
      let errorTip = ''
      
      if (active === 'chapter') {
        // 检查章节错题（在完整章节树里查找，data 中的 chapterList 只含一级）
        const chapter = this.findChapterInList(this._chapterTree || this.chapterList, type)
        if (chapter && chapter.error_count > 0) {
          hasErrors = true
        } else {
          errorTip = '该章节暂无错题'
        }
      } else if (active === 'type') {
        // 检查题型错题（API返回的 type_stats 使用 total_errors 字段）
        const typeStat = this.errorStats.type_stats?.find(item => item.exam_type === type)
        if (typeStat && typeStat.total_errors > 0) {
          hasErrors = true
        } else {
          const typeInfo = this.typeTabs.find(item => item.value === type)
          errorTip = `${typeInfo?.name || '该题型'}暂无错题`
        }
      }else{//高频错题操作
        hasErrors = true
      }
      
      // 如果没有错题，显示提示并返回
      if (!hasErrors) {
        uni.showToast({
          title: errorTip || '暂无错题数据',
          icon: 'none',
          duration: 2000
        })
        return
      }
      
      // 重置选中项
      this.selectedErrorItem = null;
      // 重置操作菜单状态
      this.actionSheetList.forEach(item => item.disabled = false);

      if (active === 'chapter') {
        // 根据章节ID获取对应的错题ID
        // 从errorStats中获取直接统计数据
        const chapterStat = this.errorStats.chapter_stats?.find(item => item.chapter_uid === type);
        let questionUids = chapterStat?.question_uid || '';
        
        // 在完整章节树里获取该章节及其所有子章节的错题ID
        const chapterFromList = this.findChapterInList(this._chapterTree || this.chapterList, type);
        if (chapterFromList) {
          // 获取该章节及其所有子章节的错题ID
          const allQuestionUids = this.getAllQuestionUidsFromChapter(chapterFromList);
          if (allQuestionUids.length > 0) {
            questionUids = allQuestionUids.join(',');
          }
        }
        
        this.selectedErrorItem = questionUids;
      } else if (active === 'type'){
        // 根据题型ID获取对应的错题ID
        const typeStat = this.errorStats.type_stats?.find(item => item.exam_type === type);
        this.selectedErrorItem = typeStat?.question_uid || '';
      }else{//高频错题操作，错题
        this.selectedErrorItem = type;
        this.actionSheetList[1].disabled = true;
      }
      // 显示操作菜单
      this.showActionSheet = true;
    },
    
    // 格式化错题ID，处理各种复杂格式
    formatQuestionUids(uid) {
      if (!uid) return '';
      
      // 如果是数组，处理数组元素
      if (Array.isArray(uid)) {
        // 处理数组中每个元素，去除URL编码、引号和特殊字符
        const processedUids = uid.map(item => {
          // 转换为字符串
          let strItem = String(item);
          // 解码URL编码
          strItem = decodeURIComponent(strItem);
          // 去除引号、+号和空白字符
          strItem = strItem.replace(/["'+\s]/g, '');
          // 去除前后的空白字符
          return strItem.trim();
        }).filter(item => item.length > 0);
        // 去重并转换为逗号分隔字符串
        return [...new Set(processedUids)].join(',');
      } else if (typeof uid === 'string') {
        // 如果是字符串，处理类似数组的字符串格式
        if (uid.startsWith('[') && uid.endsWith(']')) {
          // 处理类似[%2269247304c5445%22,+%2268799fde6d2c4%22]的字符串格式
          // 解码URL编码
          let decoded = decodeURIComponent(uid);
          // 去除前后的方括号
          decoded = decoded.slice(1, -1);
          // 分割为数组
          const uidArray = decoded.split(',');
          // 处理每个元素
          const processedUids = uidArray.map(item => {
            // 去除引号、+号和空白字符
            return item.replace(/["'+\s]/g, '').trim();
          }).filter(item => item.length > 0);
          // 去重并转换为逗号分隔字符串
          return [...new Set(processedUids)].join(',');
        } else {
          // 普通字符串，直接返回
          return uid;
        }
      } else {
        // 其他类型，转换为字符串
        return String(uid);
      }
    },
    
    // 在章节列表中查找指定ID的章节
    findChapterInList(chapters, chapterId) {
      for (let i = 0; i < chapters.length; i++) {
        const chapter = chapters[i];
        if (chapter.uid === chapterId) {
          return chapter;
        }
        if (chapter.children && chapter.children.length > 0) {
          const found = this.findChapterInList(chapter.children, chapterId);
          if (found) {
            return found;
          }
        }
      }
      return null;
    },
    
    // 获取章节及其所有子章节的错题ID
    getAllQuestionUidsFromChapter(chapter) {
      const questionUids = [];
      
      // 从errorStats中获取当前章节的直接错题ID
      const chapterStat = this.errorStats.chapter_stats?.find(item => item.chapter_uid === chapter.uid);
      if (chapterStat?.question_uid) {
        const directUids = chapterStat.question_uid.split(',');
        questionUids.push(...directUids.filter(uid => uid.trim() !== ''));
      }
      
      // 递归处理子章节
      if (chapter.children && chapter.children.length > 0) {
        for (let i = 0; i < chapter.children.length; i++) {
          const childUids = this.getAllQuestionUidsFromChapter(chapter.children[i]);
          questionUids.push(...childUids);
        }
      }
      
      // 去重
      return [...new Set(questionUids)];
    },
    // 章节变化事件
    onChapterChange(param) {
      let chapterValue = 'all';
      if (typeof param === 'object' && param !== null) {
        chapterValue = param.value;
      }
      this.activeChapter = chapterValue;
      // 设置章节ID，重置其他查询条件
      this.queryParams.chapter_uid = chapterValue === 'all' ? '' : chapterValue;
      // 重置其他查询条件
      this.queryParams.exam_type = '';
      this.queryParams.questions_type = '';
      // 重置分页和数据
      Object.keys(this.errorData).forEach(type => {
        this.errorData[type] = [];
      });
      this.pageNo = 1;
      this.hasMoreData = true;
      // 更新错题统计数据
      this.fetchErrorStats();
    },

    // 展开/折叠章节（手风琴：只保留一个一级章节展开）
    menuExpend(groupIndex) {
      const currentChapter = this.chapterList[groupIndex];
      if (!currentChapter) return;
      const next = !this.expandedMap[currentChapter._key];
      // 折叠其它一级章节
      this.chapterList.forEach((chapter, i) => {
        if (i !== groupIndex && this.expandedMap[chapter._key]) {
          this.$set(this.expandedMap, chapter._key, false);
        }
      });
      this.$set(this.expandedMap, currentChapter._key, next);
      if (next) this.injectChapterChildren(currentChapter);
    },
    // 切换子章节展开/折叠状态
    toggleChildChapter(item) {
      if (!item || !item.has_children) return;
      const next = !this.expandedMap[item._key];
      this.$set(this.expandedMap, item._key, next);
      if (next) this.injectChapterChildren(item);
    },


    // 获取错题统计数据
    fetchErrorStats() {
      // 竞态防护：只接受最后一次请求的响应，避免 onShow 与切换科目并发时旧响应覆盖新树
      const seq = this._statsSeq = (this._statsSeq || 0) + 1;
      this._statsFetched = true;
      // 章节 tab 的加载态：首次加载时才显示整块 loading
      this.loadingChapter = true;
      try {
        
        this.$api.apiErrorStats({
          uid: this.queryParams.uid,
        }).then(res => {
          if (seq !== this._statsSeq) return;
          if (res.code === 1) {
            this.errorStats = res.data || {
              total_errors: 0,
              eliminated_errors: 0,
              type_stats: [],
              chapter_stats: []
            };
            
            // 存储题型和章节统计数据
            this.typeStats = res.data.type_stats || [];
            this.chapterStats = res.data.chapter_stats || [];
            
            // 更新题型选项卡的错题数量
            this.updateTypeTabsCount();
            // 更新章节列表的错题统计
            this.updateChapterStats();
          } else {
            console.error('获取错题统计数据失败:', res.msg || '未知错误');
          }
          this.loadingChapter = false;
          this.isFirstLoadChapter = false;
        }).catch(err => {
          if (seq !== this._statsSeq) return;
          console.error('获取错题统计数据请求失败:', err);
          this.loadingChapter = false;
          this.isFirstLoadChapter = false;
        });
      } catch (err) {
        console.error('获取错题统计数据异常:', err);
        this.loadingChapter = false;
        this.isFirstLoadChapter = false;
      }
    },
    // 操作菜单点击事件
    onActionSheetClick(index) {
      this.showActionSheet = false;

      // 准备传递给commonQuestion.vue的参数
      const examSettings = {
        uid: this.queryParams.uid,
        analysis_quid: this.selectedErrorItem,
        question_count: this.selectedErrorItem.split(',').length,
        questions_error: 1,
        questions_type: 5, // 5表示错题练习（API需要此参数）
      }
      if (index === 0) {
        // 消灭错题
        examSettings['mode'] = 'reviewOnly'
        examSettings['practice_mode'] = 3
        
      } else if (index === 1) {
        // 查看错题
        examSettings['mode'] = 'learnPractice'
        examSettings['practice_mode'] = 1
      }
      
      // 重置选中的项
      this.selectedErrorItem = null
      
      // 直接跳转到答题页面，不需要经过设置步骤
      uni.navigateTo({
        url: '/subpages/exam/components/commonQuestion?examSettings=' + encodeURIComponent(JSON.stringify(examSettings))
      })
    },
    // 操作菜单关闭事件
    onActionSheetClose() {
      // 重置选中的错题项
      this.selectedErrorItem = null;
    },  
    // 排序确认事件
    onSortConfirm(e) {
      // 获取选中的排序字段
      this.currentSortField = e[0].value;
      // 保存当前选中的排序条件
      this.selectedSort = e[0];
      // 关闭选择器
      this.showSortSelect = false;
      // 重置高频错题数据状态，确保重新加载
      this.hasMoreData = true;
      this.pageNo = 1;
      // 重新加载数据
      this.fetchHighFrequencyErrors(false);
    },
    // 更新题型选项卡的错题数量
    updateTypeTabsCount() {
      // 如果API返回了题型统计数据，直接使用这些数据构建题型列表
      if (this.typeStats && this.typeStats.length > 0) {
        // 创建新的题型列表
        const newTypeTabs = [{ name: '全部题型', value: 'all', count: this.errorStats.total_errors }];
        
        // 添加各个题型到列表
        this.typeStats.forEach(stat => {
          newTypeTabs.push({
            name: stat.exam_type_name,
            value: stat.exam_type,
            count: stat.total_errors
          });
          
          // 为题型创建映射，便于后续使用
          this.examTypeMap[stat.exam_type] = stat.exam_type_name;
        });
        
        // 更新题型列表
        this.typeTabs = newTypeTabs;
        return;
      }
      
      // 如果typeTabs为空，等待题型数据加载完成后再更新
      if (!this.typeTabs || this.typeTabs.length === 0) return;
      
      // 创建题型统计数据映射，便于快速查找
      const typeStatsMap = {};
      this.typeStats.forEach(stat => {
        typeStatsMap[stat.exam_type] = stat;
      });
      
      // 更新题型选项卡的错题数量
      this.typeTabs.forEach((tab, index) => {
        if (tab.value === 'all') {
          // 全部题型的数量为总错题数
          this.$set(this.typeTabs[index], 'count', this.errorStats.total_errors);
        } else {
          // 其他题型的数量为对应题型的错题数
          const stat = typeStatsMap[tab.value] || { total_errors: 0 };
          this.$set(this.typeTabs[index], 'count', stat.total_errors);
        }
      });
    },
    
    // 更新章节列表的错题统计
    updateChapterStats() {
      // 如果API返回了章节统计数据，直接使用这些数据构建章节树
      if (this.chapterStats && this.chapterStats.length > 0) {
        this.buildChapterTree();
        return;
      }
      // 没有章节统计数据：重置章节树与缓存
      this._chapterTree = [];
      this._chapterNodeMap = {};
      this._chapterTreeUid = '';
      this.chapterList = [];
    },
    
    // 递归计算上级章节的汇总数据（在非响应式树上直接赋值，避免 $set 触发整树 diff）
    calculateParentChapterStats(chapters) {
      if (!chapters || chapters.length === 0) return;
      
      // 从最底层子章节开始计算，逐级向上汇总
      for (let i = 0; i < chapters.length; i++) {
        const chapter = chapters[i];
        
        // 递归处理子章节
        if (chapter.children && chapter.children.length > 0) {
          this.calculateParentChapterStats(chapter.children);
          
          // 计算当前章节的汇总数据
          let totalErrors = 0;
          let totalEliminated = 0;
          
          // 遍历所有直接子章节，汇总错题数和已消灭错题数
          for (let j = 0; j < chapter.children.length; j++) {
            const child = chapter.children[j];
            totalErrors += parseInt(child.error_count || 0);
            totalEliminated += parseInt(child.eliminated_count || 0);
          }
          
          chapter.error_count = totalErrors;
          chapter.eliminated_count = totalEliminated;
        }
      }
    },
    
    // 根据API返回的chapter_stats构建章节树（整树放非响应式缓存，data 只放一级）
    buildChapterTree() {
      // 如果没有章节统计数据，直接返回
      if (!this.chapterStats || this.chapterStats.length === 0) return;
      
      const uid = String(this.queryParams.uid || '');
      // 同一题库：只刷新统计数值并保留展开状态，避免每次 onShow 都重建整树
      if (this._chapterTreeUid === uid && this._chapterTree && this._chapterTree.length) {
        this.refreshChapterStats();
        return;
      }
      
      // 创建章节映射，便于快速查找
      const chapterMap = {};
      // 创建根章节数组
      const rootChapters = [];
      
      // 首先将所有章节添加到映射中
      this.chapterStats.forEach(chapter => {
        const key = String(chapter.chapter_uid);
        chapterMap[key] = {
          _key: key,
          uid: chapter.chapter_uid,
          parent_uid: chapter.chapter_parent_uid,
          title: chapter.chapter_name,
          children: [],
          has_children: false,
          error_count: chapter.total_errors || 0,
          eliminated_count: chapter.eliminated_errors || 0
        };
      });
      
      // 然后构建章节树
      this.chapterStats.forEach(chapter => {
        const currentChapter = chapterMap[String(chapter.chapter_uid)];
        const parent = chapterMap[String(chapter.chapter_parent_uid)];
        if (chapter.chapter_parent_uid === '0' || !parent) {
          // 如果是根章节，直接添加到根章节数组
          rootChapters.push(currentChapter);
        } else {
          // 否则添加到父章节的children数组中
          parent.children.push(currentChapter);
        }
      });
      
      // 构建后逐级汇总上级章节数据
      this.calculateParentChapterStats(rootChapters);
      
      // 登记整树节点（展开时 O(1) 取子级），data 中只注入一级
      this._chapterNodeMap = {};
      rootChapters.forEach(node => this.cacheChapterNodes(node));
      this._chapterTree = rootChapters;
      this._chapterTreeUid = uid;
      this.chapterList = rootChapters.map(node => this.toChapterViewNode(node));
      this.expandedMap = {};
    },
    
    // 递归登记树节点，供展开时按 _key 直接取子级
    cacheChapterNodes(node) {
      const children = node.children || [];
      node.has_children = children.length > 0;
      this._chapterNodeMap[node._key] = node;
      children.forEach(child => this.cacheChapterNodes(child));
    },
    
    // 同一题库刷新统计：更新整树数值，只重建当前可见（一级 + 已展开）节点
    refreshChapterStats() {
      const statMap = {};
      this.chapterStats.forEach(stat => {
        statMap[String(stat.chapter_uid)] = stat;
      });
      
      const applyStats = (nodes) => {
        nodes.forEach(node => {
          const stat = statMap[String(node.uid)] || {};
          node.error_count = stat.total_errors || 0;
          node.eliminated_count = stat.eliminated_errors || 0;
          if (node.children && node.children.length) {
            applyStats(node.children);
            let totalErrors = 0;
            let totalEliminated = 0;
            node.children.forEach(child => {
              totalErrors += parseInt(child.error_count || 0);
              totalEliminated += parseInt(child.eliminated_count || 0);
            });
            node.error_count = totalErrors;
            node.eliminated_count = totalEliminated;
          }
        });
      };
      applyStats(this._chapterTree);
      
      // 重建可见节点，展开状态沿用 expandedMap
      this.chapterList = this._chapterTree.map(node => this.toChapterViewNode(node));
      const rebuildVisible = (views) => {
        views.forEach(view => {
          if (!this.expandedMap[view._key]) return;
          const treeNode = this._chapterNodeMap[view._key];
          if (!treeNode || !treeNode.children || !treeNode.children.length) return;
          const childViews = treeNode.children.map(child => this.toChapterViewNode(child));
          this.$set(view, 'children', childViews);
          rebuildVisible(childViews);
        });
      };
      rebuildVisible(this.chapterList);
    },
    
    // 把树节点转成可渲染视图对象（不带 children，避免整树进入响应式 data）
    toChapterViewNode(node) {
      return {
        _key: node._key,
        uid: node.uid,
        parent_uid: node.parent_uid,
        title: node.title,
        error_count: node.error_count || 0,
        eliminated_count: node.eliminated_count || 0,
        has_children: !!node.has_children
      };
    },
    
    // 展开时才把子级注入 data，缩小单次 setData 体积
    injectChapterChildren(node) {
      if (!node || node.children) return;
      const treeNode = this._chapterNodeMap && this._chapterNodeMap[node._key];
      if (!treeNode || !treeNode.children || !treeNode.children.length) return;
      this.$set(node, 'children', treeNode.children.map(child => this.toChapterViewNode(child)));
    },
    
    // 题型项点击事件
    onTypeItemClick(type) {
      // 设置当前题型
      this.activeType = type.value;
      this.queryParams.exam_type = type.value === 'all' ? '' : type.value;
      
    },
    
    // 章节项点击事件
    onChapterItemClick(chapter) {
      // 设置当前章节
      this.activeChapter = chapter.uid;
      this.queryParams.chapter_uid = chapter.uid;

    },
    // 查看错题
    viewErrorItem(item) {
      uni.showToast({ title: '查看错题功能暂未实现', icon: 'none' });
    },
    // 打印错题按钮点击事件
    onPrintErrorClick() {
      uni.showToast({ title: '正在开发中', icon: 'none' });
    },
    // 自动消除错题开关变化事件
    onAutoEliminateSwitchChange(value) {
      // 将开关状态保存到本地存储
      this.$api.apiUpdateUserEliminateThreshold({
        auto_eliminate_threshold: value ? 2 : 1
      }).then(res => {
        if (res.code === 1) {
          uni.showToast({ title: '设置成功', icon: 'success' });
        } else {
          uni.showToast({ title: res.msg || '设置失败', icon: 'none' });
        }
      }).catch(err => {
        uni.showToast({ title: '请求失败', icon: 'none' });
      });
      uni.setStorageSync('autoEliminateThreshold', value ? 2 : 1);
    },
    
    // 显示科目管理弹窗
    showSubjectManager() {
      // 加载科目列表数据
      this.loadQuestionLibList();
      // 显示弹窗
      this.showSubjectPopup = true;
    },
    
    // 下拉刷新事件处理
    onRefresherRefresh() {
      // 重置页码和数据状态
      this.hasMoreData = true;
      this.pageNo = 1;
      // 正在加载：只标记待刷新，由当前请求结束后补一次，避免刷新指示器卡住不消失
      if (this.loading) {
        this._pendingRefresh = true;
        return;
      }
      this.refresherTriggered = true;
      this.fetchHighFrequencyErrors(false);
    },
    
    // 科目切换事件处理
    onSubjectTabChange(index) {
      this.currentSubjectIndex = index;
      uni.setStorageSync('selectedTabIndex' + this.selectedCategoryUid, index);
      // 切换科目时，根据新选中的科目更新题库ID
      if (this.myQuestionLibList.length > 0 && index < this.myQuestionLibList.length) {
        this.queryParams.uid = this.myQuestionLibList[index].library_uid || this.myQuestionLibList[index].id || this.myQuestionLibList[index].uid;
        uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
      }
      // 更新错题统计数据
      this.fetchErrorStats();
      // 初始化加载高频错题数据
      this.fetchHighFrequencyErrors();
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
          if (this.myQuestionLibList.length === 0) {
            this.myQuestionLibList = list.slice(0, 2);
            this.updateScrollList();
          }
          this.loadingQuestionLib = false;
          // 首屏没有本地科目时，科目列表加载完成后补一次题库请求（否则页面一直停在空态）
          if (!this.queryParams.uid) {
            const sub = this.myQuestionLibList[this.currentSubjectIndex];
            const uid = sub && (sub.library_uid || sub.id || sub.uid);
            if (uid) {
              this.queryParams.uid = uid;
              uni.setStorageSync('knowledgeCurrentSubjectUid', uid);
              this.fetchErrorStats();
              if (this.innerCurrentTabIndex === 0) this.fetchHighFrequencyErrors();
            }
          }
        }).catch(() => { this.loadingQuestionLib = false });
      };
      this.$refs.stm ? run() : this.$nextTick(run);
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
    
    // 格式化正确答案
    formatCorrectAnswer(answer) {
      if (!answer) return '无';
      
      try {
        // 尝试解析JSON字符串
        let parsedAnswer = answer;
        if (typeof answer === 'string') {
          if (answer.startsWith('[') && answer.endsWith(']')) {
            parsedAnswer = JSON.parse(answer);
          }
        }
        
        // 如果是数组，转换为中文格式
        if (Array.isArray(parsedAnswer)) {
          return parsedAnswer.join('、');
        }
        
        // 如果是字符串，直接返回
        return String(parsedAnswer);
      } catch (error) {
        // 如果解析失败，直接返回原字符串
        return String(answer);
      }
    },
    
    // 保存用户选择的科目到本地存储
    saveSubjectsToStorage(subjects) {
      // 获取当前选中的分类ID
      let selectedCategoryUid = uni.getStorageSync('selectedCategoryUid');
      // 如果没有分类ID，使用默认值或从其他地方获取
      if (!selectedCategoryUid) {
        // 尝试从index.vue使用的默认值获取，或者使用当前选中的科目ID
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
    
    // 从本地存储中恢复用户选择的科目
    restoreUserSubjects() {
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
          // 仅在列表实际变化时同步全局 knowledge key，避免每次 onShow 都产生同步写
          if (!isSameList) {
            uni.setStorageSync('knowledgeMySubjects', savedQuestionLibList);
            const savedUids = (savedQuestionLibList || []).map((s) => s.id || s.uid || s.library_uid).filter(Boolean);
            uni.setStorageSync('knowledgeCategoryUids', savedUids);
          }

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
            this.queryParams.uid = newUid;
            // 只在题库真正变化时写全局当前科目，避免 onShow 每次都同步写
            if (uidChanged) uni.setStorageSync('knowledgeCurrentSubjectUid', newUid);
          }

          // 只在变化时才重新加载列表数据，避免 onShow 每次都不必要地刷
          if (!isSameList || uidChanged || indexChanged) {
            this.pageNo = 1;
            this.hasMoreData = true;
            this.loading = false;
            this.collectData = [];
            this.fetchErrorStats();
            if (this.innerCurrentTabIndex === 0) {
              this.fetchHighFrequencyErrors();
            }
          }
        } else {
          // 如果本地没有保存的科目，加载默认科目列表
          this.loadQuestionLibList();
        }
      } else {
        // 如果没有选中的分类ID，加载默认科目列表
        this.loadQuestionLibList();
      }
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
          this.queryParams.uid = this.myQuestionLibList[this.currentSubjectIndex].library_uid || this.myQuestionLibList[this.currentSubjectIndex].id || this.myQuestionLibList[this.currentSubjectIndex].uid;
          uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
        }
      }
    },
    
    // 失败重试：重置分页后重新拉取高频错题
    retryHighFrequency() {
      this.pageNo = 1;
      this.hasMoreData = true;
      this.fetchHighFrequencyErrors();
    },
    // 空态 CTA：去题库刷题
    goQuestionLib() {
      uni.navigateTo({ url: '/subpages/examination/questionLib' });
    },
    // 获取高频错题数据
    fetchHighFrequencyErrors(isLoadMore = false) {
      // 确保collectData始终是数组，无论之前状态如何
      if (!Array.isArray(this.collectData)) {
        this.collectData = [];
      }

      // 避免重复请求（必须在推进请求序号之前判断，否则会丢弃飞行中的有效响应）
      if (this.loading) return;

      // 竞态防护：只接受最后一次请求的响应，避免 onShow 与下拉刷新并发时旧响应覆盖新列表
      const seq = this._errorListSeq = (this._errorListSeq || 0) + 1;
      
      // 设置加载状态
      this.loading = true;
      this.loadFailed = false;

      // 重置页码
      const currentPageNo = isLoadMore ? this.pageNo : 1;

      try {
        // 构建API请求参数
        const apiParams = {
          uid: this.queryParams.uid,
          page_no: currentPageNo,
          page_size: this.queryParams.page_size,
          is_high_frequency: 1, // 标记为高频错题请求
          // 添加排序参数
          order_field: this.currentSortField,
          order_direction: this.sortDirection
        };
        
        // 调用API获取高频错题数据
        this.$api.apiQuestionErrorList(apiParams).then(res => {
          if (seq !== this._errorListSeq) return;
          if (res.code === 1) {
            if (!res.data || !res.data.list || res.data.list.length === 0) {
              // 如果返回数据为空
              if (!isLoadMore) {
                // 只有首次加载时才清空列表
                this.collectData = [];
              }
              // 无论是否加载更多，都设置为没有更多数据
              this.hasMoreData = false;
              return;
            }
            const resultData = res.data.list || [];
            // 处理返回数据
            const processedData = resultData.map(item => ({
              ...item,
              exam_type_name: this.examTypeMap[item.exam_type] || item.exam_type_name || '未知题型',
              eliminated_status: item.eliminated_status || 0,
              error_count: item.error_count || 0, // 确保error_count存在
              // 预计算展示字段，避免模板每次重渲染都跑正则与答案解析
              title_text: String(item.title || '').replace(/<[^>]*>/g, ''),
              correct_answer_text: this.formatCorrectAnswer(item.correct_answer || '无')
            }));
            
            // 更新高频错题列表
            if (isLoadMore) {
              // 加载更多，追加数据
              this.collectData = [...this.collectData, ...processedData];
            } else {
              // 重新加载，替换数据
              this.collectData = processedData;
            }
            
            // 判断是否还有更多数据：如果返回的数据小于每页大小，说明没有更多数据
            this.hasMoreData = resultData.length >= this.queryParams.page_size;
            // 页码跟随本次请求的页推进，避免外部不重置 pageNo 时跳到错误页
            if (this.hasMoreData) this.pageNo = currentPageNo + 1;
          } else {
            // API返回错误
            this.loadFailed = true;
            uni.showToast({
              title: res.msg || '获取高频错题数据失败',
              icon: 'none'
            });
            console.error('获取高频错题数据失败:', res.msg || '未知错误');
            // API返回错误时，设置为没有更多数据
            this.hasMoreData = false;
          }
        }).catch(err => {
          if (seq !== this._errorListSeq) return;
          // 请求失败
          this.loadFailed = true;
          if (!this.$func.isRequestError(err)) {
            uni.showToast({
              title: '网络错误，请重试',
              icon: 'none'
            });
          }
          console.error('获取高频错题数据请求失败:', err);
          // 请求失败时，设置为没有更多数据
          this.hasMoreData = false;
        }).finally(() => {
          if (seq !== this._errorListSeq) return;
          // 无论成功失败，都关闭加载状态
          this.loading = false;
          // 结束下拉刷新动画
          this.refresherTriggered = false;
          // 加载过程中发起的下拉刷新：结束后补一次
          if (this._pendingRefresh) {
            this._pendingRefresh = false;
            this.fetchHighFrequencyErrors(false);
          }
        });
      } catch (err) {
        // 代码执行异常
        uni.showToast({
          title: '获取高频错题数据异常',
          icon: 'none'
        });
        console.error('获取高频错题数据异常:', err);
        // 确保关闭加载状态
        this.loading = false;
        this.hasMoreData = false;
        // 结束下拉刷新动画
        this.refresherTriggered = false;
      }
    },
    
    // 上拉加载更多
    onScrollToLower() {
      if (this.hasMoreData && !this.loading) {
        this.fetchHighFrequencyErrors(true);
      }
    }
  }
}
</script>

<style scoped lang="scss">	@import "@/scss/custom_nav_bar.scss";
/* 基本样式 */
/* 高频错题样式 */
.high-frequency-badge {
  font-size: 20rpx;
  background-color: #ff4d4f;
  color: white;
  padding: 4rpx 10rpx;
  border-radius: 10rpx;
  font-weight: bold;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* 时间线容器样式 */

.time-line-item__node {
  position: relative;
  width: 44rpx;
  height: 44rpx;
  display: flex;
  align-items: center;
  justify-content: center;
}

.time-line-item__node--icon {
  font-size: 44rpx;
  line-height: 44rpx;
  text-align: center;
  color: #909399;
}

.time-line-item__node--error-count {
  position: absolute;
  background-color: #ff4d4f;
  color: white;
  font-size: 20rpx;
  font-weight: bold;
  width: 38rpx;
  height: 38rpx;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2rpx solid white;
  z-index: 10;
}

/* 高频错题时间线：原生节点替代 tn-time-line/tn-time-line-item，去掉每项 2 个自定义组件实例 */
.error-timeline {
  padding-left: 40rpx;
  position: relative;

  &::before {
    content: '';
    position: absolute;
    width: 1px;
    left: 0;
    top: 12rpx;
    bottom: 0;
    border-left: 1px solid #AAAAAA;
    transform-origin: 0 0;
    transform: scaleX(0.5);
  }
}

.error-timeline__item {
  position: relative;
  width: 100%;
  margin-bottom: 32rpx;
}

/* 覆盖 .time-line-item__node 的 relative，让错误次数 badge 压在竖线上 */
.error-timeline__node {
  position: absolute;
  top: 12rpx;
  left: -40rpx;
  transform: translateX(-50%);
  z-index: 1;
}

/* 列表"查看"按钮：原生 view 替代 tn-button */
.list-view-btn {
  min-width: 100rpx;
  height: 48rpx;
  line-height: 48rpx;
  font-size: 24rpx;
  padding: 0 24rpx;
  border-radius: 24rpx;
  text-align: center;
  color: #ffffff;
  background-color: var(--theme-main, #{$view-theme});
}

.list-view-btn--hover {
  opacity: 0.85;
}

/* 时间线内容样式 */
.time-line-item__content__title {
  font-weight: bold;
  font-size: 28rpx;
  color: #303133;
  margin-bottom: 8rpx;
  display: flex;
  align-items: center;
}

.time-line-item__content__desc {
  font-size: 26rpx;
  line-height: 1.5;
  color: #606266;
  margin-bottom: 8rpx;
  word-break: break-all;
}

.time-line-item__content__time {
  font-size: 24rpx;
  color: #909399;
}


::v-deep .tn-time-line-item::before {
  content: '';
  position: absolute;
  width: 2rpx;
  height: 100%;
  left: 22rpx;
  top: 44rpx;
  background-color: #e4e7ed;
  z-index: 1;
}

::v-deep .tn-time-line-item:last-child::before {
  height: 0;
}

/* 时间线节点容器样式 */
::v-deep .tn-time-line-item__node {
  width: 44rpx;
  height: 44rpx;
  left: 0;
  top: 0;
  z-index: 2;
  background: transparent;
  box-shadow: none;
  margin: 0;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* 调整时间线内容容器 */
::v-deep .tn-time-line-item__content {
  margin-top: 0;
  min-height: 0;
  padding: 0;
  background: transparent;
  border-radius: 0;
  box-shadow: none;
}

/* 空状态和没有更多数据样式优化 */
.empty-state-container {
  padding: 40rpx 0;
  text-align: center;
}

.no-more-data {
  font-size: 28rpx;
  color: #666;
  text-align: center;
  padding: 20rpx 0;
  margin-top: 20rpx;
}

::v-deep .exam-swiper {
  min-height: calc(100vh - 260rpx);
  display: flex;
  overflow: hidden;
}

/* 滑动内容区域样式 */
.inner-swiper {
  height: calc(100vh - 120rpx);
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

.tab-content {
  min-height: 100%;
  display: flex;
  flex-direction: column;
}

/* 分类选择器样式 */
.category-selector {
  background-color: #fff;
  border-radius: 16rpx;
  margin-left: -16rpx;
  box-shadow: 0 4rpx 12rpx rgba(0, 0, 0, 0.08);
}

/* 错题列表样式 */
.exam-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  padding-bottom: 20rpx;
  min-height: 300rpx;
}

	.exam-ul {
		width: 98%;
		max-height: 100%;
		overflow-y: auto;

		.exam-li {
			background: #fff;
			border-radius: 10rpx;
			padding: 15rpx;
			/* 减小最小高度 */
			min-height: 120rpx;
			position: relative;
			/* 减小行间距 */
			margin-bottom: 10rpx;
			/* 添加阴影效果 */
			box-shadow: 0 2rpx 8rpx rgba(0, 0, 0, 0.05);

			.txt {
				/* 调整宽度，为右侧按钮留出空间 */
				justify-content: space-between;
			}

			/* 按钮容器样式 */
			.btn-container {
				/* 固定在右侧 */
				position: absolute;
				right: 15rpx;
				/* 垂直居中 */
				top: 50%;
				transform: translateY(-50%);
				/* 固定宽度，确保按钮对齐 */
				width: 120rpx;
				/* 按钮间距 */
				gap: 10rpx;
			}

			/* 单个按钮样式 */
			.btn-item {
				/* 确保按钮居中显示 */
				text-align: center;
			}
		}

	}

	.fs-16 {
		font-size: 30rpx;
	}

	/* 移除不再使用的样式 */
	.exam-list-btn {
		display: none;
	}

/* 空状态样式优化 */
.error-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 40rpx 0;
}

.error-empty__desc {
  margin: 12rpx 0 32rpx;
  font-size: 26rpx;
  color: #999999;
}

.empty-container {
  margin-top: 40rpx !important;
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}


/* 章节列表样式 */
.chapter-tab-content {
  background-color: #f5f7fa;
  height: calc(100vh - 320rpx);
  display: flex;
  flex-direction: column;
}

.list-container {
  box-sizing: border-box;
  height: 100%;
  -webkit-overflow-scrolling: touch;
}

.group-item {
  margin-bottom: 20rpx;
  border-radius: 12rpx;
  overflow: hidden;
  background: #ffffff;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.06);
}

.group-header {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 20rpx;
  background-color: #ffffff;
  padding: 20rpx;
  border-radius: 12rpx;
  cursor: pointer;
}

/* 分组头部内容区 - 包含标题和统计 */
.group-header-content {
  display: flex;
  flex-direction: column;
  flex: 1;
  gap: 8rpx;
  min-width: 0; /* 确保文本省略能正常工作 */
  overflow: hidden; /* 防止内容溢出 */
}

/* 分组标题区域 */
.group-title-section {
  display: flex;
  align-items: center;
  flex: 1;
  min-width: 0; /* 确保文本省略能正常工作 */
  overflow: hidden; /* 防止内容溢出 */
}

/* 箭头图标 */
.arrow-icon {
  color: #909399;
   margin:0 20rpx 0 0;
  width: 44rpx;
  height: 44rpx;
  text-align: center;
  transition: all 0.3s ease;
  font-size: 44rpx;
}

.arrow-icon.tn-icon-up-triangle {
  transform: rotate(180deg);
}

.group-header.expanded .arrow-icon {
  transform: rotate(0deg);
}

/* 分组标题 */
.group-title {
  color: #303133;
  font-size: 30rpx;
  line-height: 40rpx;
  flex: 1;
}

/* 一级章节标题下方的统计数据 */
.group-stats-under-title {
  display: flex;
  align-items: center;
  gap: 24rpx;
  width: 100%;
  flex-wrap: wrap;
}

/* 统计项样式 */
.stats-item {
  display: flex;
  align-items: center;
  gap: 6rpx;
  padding: 0 16rpx;
  background: linear-gradient(135deg, #f5f7fa 0%, #fafbfc 100%);
  border-radius: 20rpx;
  transition: all 0.3s ease;
  flex: 1;
  text-align: center;
}

.stats-item-hover {
  transform: scale(0.98);
  opacity: 0.9;
}

/* 统计图标：字体图标替代 emoji，颜色与「全部错题」统计一致，避免各端 emoji 渲染差异 */
.stats-icon {
  flex-shrink: 0;
  font-size: 28rpx;
  line-height: 1;
  color: #f56c6c;
}

/* 统计文本 */
.stats-text {
  color: #606266;
  font-size: 24rpx;
  line-height: 1.4;
  font-weight: 500;
}

/* 子章节列表 */
.children-list {
  background-color: #fafafa;
  border-top: 1rpx solid #f0f0f0;
  border-bottom-left-radius: 12rpx;
  border-bottom-right-radius: 12rpx;
  overflow: hidden;
}

/* 垂直布局列表项 - 二级章节 */
.list-item-vertical {
  display: flex;
  flex-direction: column;
  background-color: #ffffff;
  padding: 10rpx 20rpx;
  transition: all 0.3s ease;
}

.list-item-vertical-hover {
  background-color: #f8f9fa;
}

.list-item-vertical:not(:last-child) {
  border-bottom: 1rpx solid #ededed;
}

/* 垂直布局列表项 - 三级章节 */
.grandchild-item-vertical {
  display: flex;
  flex-direction: column;
  background-color: #ffffff;
  padding: 10rpx 0;
  transition: all 0.3s ease;
  border-bottom: 1rpx solid #ededed;
}

.grandchild-item-vertical-hover {
  background-color: #f8f9fa;
}

.grandchild-item-vertical:last-child {
  border-bottom: none;
}

/* 子章节头部容器（二级、三级通用） */
.item-header {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 20rpx;
  background-color: #ffffff;
  padding: 10rpx 0;
}

/* 子章节内容区 - 包含标题和统计 */
.item-header-content {
  display: flex;
  flex-direction: column;
  flex: 1;
  gap: 8rpx;
  min-width: 0; /* 确保文本省略能正常工作 */
  overflow: hidden; /* 防止内容溢出 */
}

/* 项标题区域 */
.item-title-section {
  display: flex;
  align-items: center;
  margin-bottom: 0;
  min-width: 0; /* 确保文本省略能正常工作 */
  overflow: hidden; /* 防止内容溢出 */
}

/* 子项箭头 */
.child-arrow {
  color: #c0c4cc;
  margin:0 20rpx 0 0;
  width: 44rpx;
  height: 44rpx;
  text-align: center;
  font-size: 44rpx;
  transition: all 0.3s ease;
}

/* 子项标题 */
.item-title {
  color: #606266;
  font-size: 28rpx;
  line-height: 42rpx;
  flex: 1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* 孙子章节标题 */
.grandchild-title {
  font-size: 28rpx;
  color: #909399;
  line-height: 40rpx;
}

/* 二级、三级章节的统计数据 */
.item-stats-under-title {
  display: flex;
  align-items: center;
  gap: 20rpx;
  width: 100%;
  left: 30rpx;
}

/* 孙子章节容器 */
.grandchildren-container {
  background-color: #fafafa;
  margin-left: 40rpx;
  overflow: hidden;
  margin-bottom: 0;
}

/* 纠错按钮：原生 view 替代 tn-button，避免每节点一个自定义组件实例 */
.chapter-btn {
  min-width: 100rpx;
  height: 48rpx;
  line-height: 48rpx;
  font-size: 24rpx;
  padding: 0 24rpx;
  border-radius: 24rpx;
  text-align: center;
  color: #ffffff;
  background-color: var(--theme-main, #{$view-theme});
  transition: all 0.3s ease;
  align-self: center;
  flex-shrink: 0;
}

.chapter-btn--hover {
  opacity: 0.85;
}

.group-header-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  margin-bottom: 12rpx;
}

/* 统计数据样式 */
.stats-section-top {
  padding: 20rpx;
  background-color: #ffffff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20rpx;
  border-radius: 12rpx;
  box-shadow: 0 2rpx 8rpx rgba(0, 0, 0, 0.06);
}

.stats-item-success {
  background-color: #f0f9eb;
  color: #67c23a;
  margin-right: 10rpx;
}

.stats-item-error {
  background-color: #fef0f0;
  color: #f56c6c;
  margin-left: 10rpx;
}

/* 错题统计样式 */
.group-error-stats {
  font-size: 26rpx;
  margin-bottom: 10rpx;
}

.error-count-text {
  font-weight: 500;
}

.elimination-rate-text {
  font-weight: 500;
}
.on-auto-text {
  font-size: 22rpx;
}
/* 消除率颜色 */
.tn-color-green {
  color: #67c23a;
}

/* 导航栏右侧按钮样式 */
.nav-right {
  display: flex;
  align-items: center;
}

/* 题型项样式增强 */
.type-item {
  cursor: pointer;
  transition: all 0.3s ease;
  margin-bottom: 16rpx;
  padding: 24rpx 20rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.08);
}

.type-item-hover {
  opacity: 0.8;
  transform: scale(0.98);
}

/* 类型名称样式 */
.type-name {
  flex: 1;
  text-align: left;
  margin-right: 16rpx;
}

/* 类型计数样式 */
.type-count {
  gap: 8rpx;
}

.count-number {
  font-weight: 600;
  letter-spacing: 1rpx;
}

/* 题型列表容器 */
/* 基本样式 */
page {
  height: 100%;
  background-color: #f5f7fa;
}

/* 页面容器样式 */
.page {
  height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

/* 内容容器样式 */
.page > view:nth-child(2) {
  flex: 1;
  display: flex;
  flex-direction: column;
}

/* 选项卡内容区域 */
.tab-content {
  flex: 1;
  display: flex;
  flex-direction: column;
}

/* 滑动内容区域样式 */
.inner-swiper {
  flex: 1;
}

/* 题型列表区域样式 */
.type-list-section {
  height: 100%;
  overflow: visible;
  display: flex;
  flex-direction: column;
}

/* 滚动容器样式 */
.list-container {
  flex: 1;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

/* 章节列表样式 */
.chapter-tab-content {
  background-color: #f5f7fa;
  flex: 1;
  display: flex;
  flex-direction: column;
}
</style>
