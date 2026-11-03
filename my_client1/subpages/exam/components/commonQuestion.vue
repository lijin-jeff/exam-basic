<template>
  <view class="common-question-container" :style="themeVars">
    <!-- 自定义导航栏 -->
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
      <tn-nav-bar fixed alpha customBack>
      <view
        slot="back"
        class="tn-custom-nav-bar__back"
      >
        <text
          class="icon tn-icon-left"
          @click="handleGoBack"
        />
        <text
          class="icon tn-icon-home-capsule-fill"
          @click="handleGoHome"
        />
      </view>
      
      <view class="nav-title tn-flex tn-flex-col-center tn-flex-row-center">
        <text class="tn-text-bold tn-text-xl tn-color-white">
          {{ currentMode === 'normal' ? '答题模式' : currentMode === 'reviewOnly' ? '背题模式' : '学练结合' }}
        </text>
      </view>
      
      <view
        slot="right"
        class="nav-right"
      >
        <text
          class="tn-icon-setting tn-color-white"
          @click="handleModeSwitch"
        />
      </view>
    </tn-nav-bar>
    </view>

    <!-- 页面加载动画 -->
    <view v-if="isPageLoading" class="page-loading-overlay">
      <view class="loading-content">
        <tn-loading 
          mode="circle"
          :show="true"
          text="加载题目中..."
          :size="60"
          :color="mainColor"
        />
      </view>
    </view>

    <!-- 题目区域 -->
    <view
      class="question-area"
      :style="{paddingTop: vuex_custom_bar_height + 'px'}"
      :class="{ 'content-loaded': isContentLoaded }"
      v-if="!isPageLoading"
    >
      <!-- 答题进度 -->
      <view 
        class="progress-container tn-padding-xs tn-bg-white"
      >
        <view class="tn-flex-row tn-justify-content-between tn-align-items-center tn-margin-bottom-xs">
          <text class="tn-text-sm tn-color-gray">答题进度</text>
          <text class="tn-text-sm">
            {{ displayQuestionIndex + 1 }}/{{ totalQuestionCount || swiperList.length || 0 }}
          </text>
        </view>
        <tn-line-progress 
          :percent="(totalQuestionCount || swiperList.length) > 0 ? (displayQuestionIndex + 1) / (totalQuestionCount || swiperList.length) * 100 : 0"
          stroke-width="6"
          :activeColor="mainColor"
          background-color="#e5e7eb"
        />
      </view>
      <!-- 3-item window 滑动窗口 -->
      <swiper
        v-if="swiperList.length > 0"
        :current="swiperCurrentIndex"
        :disable-touch="disableSwipe"
        class="question-swiper"
        @change="handleSwiperChange"
        @touchstart="handleSwiperStart"
        @touchend="handleSwiperEnd"
      >
        <swiper-item v-for="(q, idx) in swiperList" :key="q.uid">
          <!-- 窗口内且已加载：渲染完整题目 -->
          <scroll-view
            v-if="shouldRenderQuestion(idx) && !q.isPlaceholder"
            scroll-y
            class="question-scroll-view"
          >
            <view
              class="question-content"
              :class="{
                'question-content--with-submit': !isMockExam && swiperList.length > 0 && swiperCurrentIndex >= swiperList.length - 1,
                'question-content--with-mock-footer': isMockExam
              }"
            >
              <!-- 题干区域（包含点赞、收藏、分享按钮） -->
              <view class="question-header tn-bg-white tn-padding-md tn-radius-lg tn-shadow-sm">
                <!-- 点赞、收藏、分享\纠错按钮组 -->
                <view class="action-buttons tn-flex tn-flex-row tn-flex-wrap-nowrap tn-align-items-center tn-justify-content-between" style="width: 100%;">
                  <!-- 左侧按钮：点赞、收藏（胶囊样式，扩大点击热区） -->
                  <view class="q-action-group">
                    <!-- 点赞按钮 -->
                    <view
                      class="q-action q-action--like"
                      :class="{ 'is-active': q.is_like }"
                      hover-class="q-action--pressed"
                      hover-stay-time="80"
                      @click="handleLike(q)"
                    >
                      <text class="q-action__icon" :class="q.is_like ? 'tn-icon-like-fill' : 'tn-icon-like'" />
                      <text class="q-action__text">{{ q.like_count || 0 }}</text>
                    </view>
                    
                    <!-- 收藏按钮 -->
                    <view
                      class="q-action q-action--collect"
                      :class="{ 'is-active': q.is_collection }"
                      hover-class="q-action--pressed"
                      hover-stay-time="80"
                      @click="handleCollect(q)"
                    >
                      <text class="q-action__icon" :class="q.is_collection ? 'tn-icon-star-fill' : 'tn-icon-star'" />
                      <text class="q-action__text">{{ q.collect_count || 0 }}</text>
                    </view>
                  </view>
                  <!-- 答题时间显示 ，isExamination=true 显示倒计时，否则显示答题时长-->
                  <view class="q-timer">
                    <!-- 倒计时模式 -->
                    <tn-count-down v-if="isExamination" mode="countdown" :timestamp="examTimeInSeconds" autoplay />
                     <!-- 计时模式 -->
                    <tn-count-down v-else mode="countup" autoplay />
                  </view>
                  <view class="q-action-group">
                  <!-- 分享按钮：微信下用原生 open-type="share" 直接唤起转发，省掉「先开菜单再引导点右上角」这一步 -->
                  <!-- #ifdef MP-WEIXIN -->
                  <button
                    class="q-action q-action--ghost q-action--share"
                    open-type="share"
                    @click="prepareShare(q)"
                  >
                    <text class="q-action__icon tn-icon-share" />
                    <text class="q-action__text">分享</text>
                  </button>
                  <!-- #endif -->
                  <!-- #ifndef MP-WEIXIN -->
                  <view class="q-action q-action--ghost" hover-class="q-action--pressed" @click="handleShare(q)">
                    <text class="q-action__icon tn-icon-share" />
                    <text class="q-action__text">分享</text>
                  </view>
                  <!-- #endif -->
                  <!-- 右侧按钮：纠错 -->
                  <view class="q-action q-action--ghost" hover-class="q-action--pressed" @click="handleCorrection(q)">
                    <text class="q-action__icon tn-icon-topics" />
                    <text class="q-action__text">纠错</text>
                  </view>
                  </view>
                </view>
              </view>
              
              <!-- 通用题目标题显示区域 -->
              <view class="question-title-area tn-bg-white tn-padding-md tn-radius-lg tn-shadow-sm tn-margin-top-sm">
                <view style="display: flex; align-items: center;">
                  <text class="question-number tn-text-bold tn-text-lg">
                    {{ idx + 1 }}.
                  </text>
                  <text class="question-type-tag" :style="{ color: mainColor }">
                    [{{ q ? getQuestionTypeName(q.exam_type) : '未知题型' }}]
                  </text>
                  <view
                    v-if="q && q.score"
                    class="question-score tn-text-sm tn-color-gray tn-margin-left-sm"
                  >
                    ({{ q.score }}分)
                  </view>
                  <view v-if="q && q.exam_level" class="question-level" style="margin-left: auto;">
                    <tn-rate 
                      :value="q.exam_level" 
                      count="5" 
                      allow-half="true"
                      :activeColor="mainColor"
                      :disabled="true"
                    ></tn-rate>
                  </view>
                </view>
                <view class="tn-margin-top-sm tn-text-justify">
                  <view style="display: inline-block;" class="tn-margin-bottom-xs">
                    <view 
                      v-for="(label, i) in labelList(q)" 
                      :key="i" 
                      class="blogger__desc__label tn-margin-bottom-xs tn-round tn-text-sm tn-text-bold"
                      :class="[q ? getLabelColorClass('color', q.uid, i) : '', q ? getLabelColorClass('bg', q.uid, i) + '--light' : '']"
                      style="display: inline-block; margin-bottom: 0;"
                    >
                      <text class="blogger__desc__label--prefix">#</text> 
                      <text class="tn-text-md">{{ label.title }}</text>
                    </view>
                  </view>
                  <mp-html v-if="q && (q.title || '').includes('<')" :content="q.title || ''" lazy-load />
                  <view v-else class="stem-plain-text">{{ q ? (q.title || '') : '' }}</view>
                </view>
              </view>

              <!-- 题型组件渲染区 -->
              <view class="question-type-component">
                <!-- 单选题 -->
                <keep-alive max="5">
                  <radio-option
                    v-if="q && q.exam_type === 1"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    @option-selected="handleOptionSelected"
                    @answer-shown="handleAnswerShown"
                    @next-question="handleNextQuestion"
                  />
                </keep-alive>
                
                <!-- 多选题 -->
                <keep-alive max="5">
                  <check-box-option
                    v-if="q && q.exam_type === 2"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    @option-selected="handleOptionSelected"
                    @answer-shown="handleAnswerShown"
                    @submit="handleMultipleSubmit"
                    @next-question="handleNextQuestion"
                  />
                </keep-alive>
                
                <!-- 判断题 -->
                <keep-alive max="5">
                  <judge-option
                    v-if="q && q.exam_type === 3"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    @option-selected="handleOptionSelected"
                    @answer-shown="handleAnswerShown"
                    @next-question="handleNextQuestion"
                  />
                </keep-alive>
                
                <!-- 填空题 -->
                <keep-alive max="5">
                  <fill-option
                    v-if="q && q.exam_type === 4"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    @answer-change="handleAnswerChange"
                    @answer-shown="handleAnswerShown"
                    @submit="handleFillSubmit"
                  />
                </keep-alive>
                
                <!-- 问答题 -->
                <keep-alive max="5">
                  <write-option
                    v-if="q && q.exam_type === 5"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    @answer-change="handleAnswerChange"
                    @answer-input="handleAnswerInput"
                    @answer-shown="handleAnswerShown"
                    @submit="handleEssaySubmit"
                  />
                </keep-alive>
                
                <!-- 案例题 -->
                <keep-alive max="5">
                  <compound-option
                    v-if="q && q.exam_type === 6"
                    :key="q.uid"
                    :question="q"
                    :question-index="idx"
                    :current-mode="currentMode"
                    :show-title="false"
                    :is-last-question="idx === swiperList.length - 1"
                    :total-questions="swiperList.length"
                    @option-selected="handleOptionSelected"
                    @answer-input="handleAnswerInput"
                    @answer-shown="handleAnswerShown"
                    @submit="handleCompoundSubmit"
                    @next-question="handleNextQuestion"
                  />
                </keep-alive>
              </view>

              <!-- 三大核心组件区域 -->
              <view class="core-components" :key="q.uid">
                <!-- 作答显示组件（问答题和案例题不显示） -->
                <view 
                  v-if="shouldShowAnswerDisplay(q) " 
                  class="component-wrapper tn-margin-bottom-sm"
                >
                  <keep-alive>
                    <answer-display 
                      :key="q.uid"
                      :question="q"
                      :question-id="q.uid"
                      :show-result="q.is_submitted || q.forceShowAnswer"
                    />
                  </keep-alive>
                </view>

                <!-- 试题解析组件（答题模式全程隐藏，其他模式在提交后显示） -->
                <view 
                  v-if="shouldShowAnalysis(q) " 
                  class="component-wrapper tn-margin-bottom-sm"
                >
                  <keep-alive>
                    <analysis-section
                      :key="q.uid"
                      :question-id="q.uid"
                      :question-name="q.title || ''"
                      :chapter="q.chapter"
                      :analysis="q.analysis || ''"
                      :commentaries="q.commentaries || ''"
                      :knowledge="q.Knowledge"
                      @extension="openExtension(q)"
                    />
                  </keep-alive>
                </view>

                <!-- 做题笔记组件（答题模式全程隐藏） -->
                <view 
                  v-if="shouldShowComment(q) " 
                  class="component-wrapper tn-margin-bottom-sm"
                >
                  <keep-alive>
                    <comment-section 
                      :key="q.uid"
                      :question-uid="q.uid"
                      :library-uid="q.library_uid"
                      :category-uid="selectedCategoryUid"
                      :current-mode="currentMode"
                      :active="idx === swiperCurrentIndex"
                      @note-added="handleNoteAdded"
                      @note-liked="handleNoteLiked"
                    />
                  </keep-alive>
                </view>
              </view>
            </view>
          </scroll-view>
          <!-- 窗口内但数据仍是占位符：显示加载态，并触发即时拉取 -->
          <view v-else-if="shouldRenderQuestion(idx)" class="question-loading">
            <tn-loading mode="circle" />
            <text class="question-loading__text">题目加载中…</text>
          </view>
          <view v-else class="question-placeholder" style="width: 100%; height: 100%;"></view>
        </swiper-item>
      </swiper>
    </view>

    <!-- 底部操作栏 -->
    <view class="bottom-toolbar">
      <!-- 业务页自定义底栏（如模拟考试的计时+提交），与通用底栏同层排列，避免固定定位互相覆盖 -->
      <view v-if="$slots.examFooter" class="toolbar-slot-row">
        <slot name="examFooter" />
      </view>

      <!-- 主操作：仅最后一题且可提交时出现，独立整行，避免与“下一题”同位置误触；模拟考试使用自己的提交入口 -->
      <view
        v-if="!isMockExam && !submitButtonDisabled && swiperList.length > 0 && swiperCurrentIndex >= swiperList.length - 1"
        class="toolbar-submit-row"
      >
        <view
          class="toolbar-submit"
          hover-class="toolbar-submit--pressed"
          hover-stay-time="80"
          @click="handleSubmitExam"
        >提交答题</view>
      </view>

      <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-padding-sm">
        <!-- 答题卡按钮 -->
        <view
          class="toolbar-btn"
          :class="{ 'disabled': questionParams.questions_type === 0 && currentMode === 'reviewOnly' }"
          @click="handleShowAnswerCard"
        >
          <text class="tn-icon-cardbag tn-text-lg" />
          <text class="toolbar-text">
            答题卡
          </text>
        </view>

        <!-- 导航按钮组 -->
        <view class="tn-flex tn-flex-row-center">
          <tn-button
            size="sm"
            padding="30rpx 40rpx"
            height="60rpx"
            fontColor="tn-color-white"
            :backgroundColor="swiperCurrentIndex === 0 ? 'tn-bg-gray' : 'tn-cool-bg-color-6'"
            :disabled="swiperCurrentIndex === 0"
            :aria-label="swiperCurrentIndex === 0 ? '已是第一题' : '上一题'"
            @click="handlePrevQuestion"
          >
            {{ swiperCurrentIndex === 0 ? '已是第一题' : '上一题' }}
          </tn-button>
          
          <view class="question-progress">
            <text class="tn-text-bold">
              {{ displayQuestionIndex + 1 }}
            </text>
            <text class="tn-text-sm tn-color-gray">
              /{{ totalQuestionCount || swiperList.length || 0 }}
            </text>
          </view>
          
          <tn-button
            size="sm"
            padding="30rpx 40rpx"
            height="60rpx"
            fontColor="tn-color-white"
            :backgroundColor="swiperCurrentIndex >= swiperList.length - 1 ? 'tn-bg-gray' : 'tn-cool-bg-color-9'"
            :disabled="swiperCurrentIndex >= swiperList.length - 1"
            :aria-label="swiperCurrentIndex >= swiperList.length - 1 ? '已是最后一题' : '下一题'"
            @click="handleNextQuestion"
          >
            {{ swiperCurrentIndex >= swiperList.length - 1 ? '已是最后一题' : '下一题' }}
          </tn-button>
        </view>

        <!-- 次要操作：看答案（与主提交分离） -->
        <view
          class="toolbar-btn"
          :class="{ 'disabled': currentMode !== 'learnPractice' || questionParams.questions_type === 0 }"
          @click="handleShowAnswer()"
        >
          <text class="tn-icon-eye tn-text-lg" />
          <text class="toolbar-text">看答案</text>
        </view>
      </view>
    </view>

    <!-- 答题卡弹窗 -->
    <answer-card 
      v-model="showAnswerCard"
      :question-list="simplifiedQuestionList || swiperList || []"
      :current-index="displayQuestionIndex || 0"
      :answered-count="answeredCount || 0"
      :total-count="(simplifiedQuestionList || swiperList) ? (simplifiedQuestionList || swiperList).length : 0"
      :show-result="currentMode !== 'normal'"
      :submit-disabled="submitButtonDisabled"
      @examChange="handleQuestionChange"
      @save-progress="handleSaveProgress"
      @submit-exam="handleSubmitExam"
    />

    <!-- 模式切换弹窗 -->
    <tn-popup 
      v-model="showModeSwitch" 
      mode="bottom"
      height="50%"
      :border-radius="30"
      :safe-area-inset-bottom="true"
    >
      <view class="mode-switch-popup">
        <view class="popup-title tn-padding">
          <text class="tn-text-bold tn-text-xl">
            选择做题模式
          </text>
        </view>
        
        <view class="mode-list tn-padding">
          <!-- 答题模式 -->
          <view 
            class="mode-item"
            :class="{ 'active': currentMode === 'normal' }"
            @click="switchMode('normal')"
          >
            <view class="mode-icon">
              <text class="tn-icon-edit-pen tn-text-xl" />
            </view>
            <view class="mode-info">
              <text class="mode-name tn-text-bold">
                答题模式
              </text>
              <text class="mode-desc tn-text-sm tn-color-gray">
                模拟真实答题环境，答题后不可修改答案且全程隐藏解析和笔记
              </text>
            </view>
            <view
              v-if="currentMode === 'normal'"
              class="mode-check"
            >
              <text class="tn-icon-check-circle-fill tn-color-blue" />
            </view>
          </view>

          <!-- 学练结合模式 -->
          <view 
            class="mode-item tn-margin-top"
            :class="{ 'active': currentMode === 'learnPractice' }"
            @click="switchMode('learnPractice')"
          >
            <view class="mode-icon">
              <text class="tn-icon-book tn-text-xl" />
            </view>
            <view class="mode-info">
              <text class="mode-name tn-text-bold">
                学练结合
              </text>
              <text class="mode-desc tn-text-sm tn-color-gray">
                答题后显示解析和笔记，支持修改答案，适合学习巩固
              </text>
            </view>
            <view
              v-if="currentMode === 'learnPractice'"
              class="mode-check"
            >
              <text class="tn-icon-check-circle-fill tn-color-blue" />
            </view>
          </view>

          <!-- 背题模式 -->
          <view 
            class="mode-item tn-margin-top"
            :class="{ 'active': currentMode === 'reviewOnly' }"
            @click="switchMode('reviewOnly')"
          >
            <view class="mode-icon">
              <text class="tn-icon-eye tn-text-xl" />
            </view>
            <view class="mode-info">
              <text class="mode-name tn-text-bold">
                背题模式
              </text>
              <text class="mode-desc tn-text-sm tn-color-gray">
                进入即显示正确答案、解析和笔记，仅供复习查看，不可答题
              </text>
            </view>
            <view
              v-if="currentMode === 'reviewOnly'"
              class="mode-check"
            >
              <text class="tn-icon-check-circle-fill tn-color-blue" />
            </view>
          </view>
        </view>
      </view>
    </tn-popup>

    <!-- 举一反三答题面板 -->
    <tn-popup
      v-model="extensionState.visible"
      mode="bottom"
      height="85%"
      :border-radius="30"
      :safe-area-inset-bottom="true"
      :mask-closeable="false"
    >
      <view class="extension-panel">
        <!-- 头部：标题 + 进度 + 关闭 -->
        <view class="extension-panel__header">
          <text class="extension-panel__title">举一反三</text>
          <view class="extension-panel__progress">
            <text class="extension-panel__progress-text">{{ extensionState.finished ? extensionState.list.length : extensionState.index + 1 }}/{{ extensionState.list.length || '...' }}</text>
          </view>
          <view class="extension-panel__close" @click="closeExtension">
            <text class="tn-icon-close tn-text-xl" />
          </view>
        </view>

        <!-- 进度条 -->
        <view class="extension-panel__bar">
          <view
            class="extension-panel__bar-inner"
            :style="{ width: extensionProgressPercent + '%' }"
          />
        </view>

        <!-- 加载中 -->
        <view v-if="extensionState.loading" class="extension-panel__loading">
          <text class="tn-icon-loading extension-panel__loading-icon" />
          <text class="extension-panel__loading-text">正在加载同知识点练习题…</text>
        </view>

        <!-- 结果统计 -->
        <scroll-view v-else-if="extensionState.finished" scroll-y class="extension-panel__body">
          <view class="extension-result">
            <text class="extension-result__emoji">{{ extensionCorrectCount === extensionState.list.length ? '🎉' : (extensionCorrectCount * 2 > extensionState.list.length ? '👍' : '💪') }}</text>
            <text class="extension-result__title">练习完成</text>
            <view class="extension-result__stats">
              <view class="extension-result__stat">
                <text class="extension-result__num">{{ extensionState.list.length }}</text>
                <text class="extension-result__label">总题数</text>
              </view>
              <view class="extension-result__stat">
                <text class="extension-result__num extension-result__num--right">{{ extensionCorrectCount }}</text>
                <text class="extension-result__label">答对</text>
              </view>
              <view class="extension-result__stat">
                <text class="extension-result__num extension-result__num--wrong">{{ extensionState.list.length - extensionCorrectCount }}</text>
                <text class="extension-result__label">答错</text>
              </view>
              <view class="extension-result__stat">
                <text class="extension-result__num extension-result__num--rate">{{ extensionAccuracy }}%</text>
                <text class="extension-result__label">正确率</text>
              </view>
            </view>
            <view class="extension-result__list">
              <view
                v-for="(eq, i) in extensionState.list"
                :key="eq.uid"
                class="extension-result__item"
                @click="viewExtensionResult(i)"
              >
                <text
                  class="extension-result__item-mark"
                  :class="extensionState.results[i] ? 'extension-result__item-mark--right' : 'extension-result__item-mark--wrong'"
                >{{ extensionState.results[i] ? '✓' : '✗' }}</text>
                <text class="extension-result__item-index">{{ i + 1 }}</text>
                <text class="extension-result__item-title">{{ extensionStripTags(eq.title) }}</text>
                <text class="tn-icon-right extension-result__item-arrow" />
              </view>
            </view>
            <view class="extension-panel__footer-btns">
              <view class="extension-btn extension-btn--ghost" @click="closeExtension">
                <text>返回</text>
              </view>
              <view class="extension-btn extension-btn--primary" @click="restartExtension">
                <text>再做一次</text>
              </view>
            </view>
          </view>
        </scroll-view>

        <!-- 答题区 -->
        <scroll-view v-else-if="currentExtensionQuestion" scroll-y class="extension-panel__body">
          <view class="extension-q">
            <view class="extension-q__meta">
              <text class="extension-q__type">[{{ currentExtensionQuestion.exam_type_name || getQuestionTypeName(currentExtensionQuestion.exam_type) }}]</text>
              <text
                v-if="extensionState.results[extensionState.index] !== undefined"
                class="extension-q__feedback"
                :class="extensionState.results[extensionState.index] ? 'extension-q__feedback--right' : 'extension-q__feedback--wrong'"
              >{{ extensionState.results[extensionState.index] ? '回答正确' : '回答错误' }}</text>
            </view>
            <view class="extension-q__title">
              <mp-html :content="currentExtensionQuestion.title || ''" lazy-load />
            </view>
            <!-- 选项 -->
            <view class="extension-q__options">
              <view
                v-for="(opt, i) in currentExtensionQuestionList()"
                :key="i"
                class="extension-opt"
                :class="extensionOptionClass(opt, i)"
                @click="selectExtensionOption(opt)"
              >
                <text class="extension-opt__check">{{ opt.check }}</text>
                <view class="extension-opt__title">
                  <mp-html :content="opt.title || ''" lazy-load />
                </view>
                <text
                  v-if="extensionOptionIcon(opt)"
                  class="extension-opt__icon"
                  :class="extensionOptionIcon(opt) === 'right' ? 'extension-opt__icon--right' : 'extension-opt__icon--wrong'"
                >{{ extensionOptionIcon(opt) === 'right' ? '✓' : '✗' }}</text>
              </view>
            </view>
            <!-- 答案与解析（作答后显示） -->
            <view v-if="extensionState.results[extensionState.index] !== undefined" class="extension-q__analysis">
              <view class="extension-q__answer-row">
                <text class="extension-q__answer-label">正确答案：</text>
                <text class="extension-q__answer-value">{{ currentExtensionQuestion.answer_str || '-' }}</text>
                <text class="extension-q__answer-mine">我的答案：{{ extensionMyAnswerText }}</text>
              </view>
              <view v-if="currentExtensionQuestion.analysis" class="extension-q__analysis-body">
                <text class="extension-q__analysis-title">解析</text>
                <mp-html :content="currentExtensionQuestion.analysis || ''" lazy-load />
              </view>
            </view>
          </view>
        </scroll-view>

        <!-- 底部导航 -->
        <view v-if="!extensionState.loading && !extensionState.finished" class="extension-panel__footer">
          <view
            class="extension-nav-btn"
            :class="{ 'extension-nav-btn--disabled': extensionState.index === 0 }"
            @click="prevExtensionQuestion"
          >
            <text class="tn-icon-left-arrow" />
            <text>上一题</text>
          </view>
          <view v-if="extensionState.results[extensionState.index] === undefined" class="extension-nav-btn extension-nav-btn--primary" @click="submitExtensionAnswer">
            <text>提交答案</text>
          </view>
          <view v-else-if="extensionState.index < extensionState.list.length - 1" class="extension-nav-btn extension-nav-btn--primary" @click="nextExtensionQuestion">
            <text>下一题</text>
            <text class="tn-icon-right-arrow" />
          </view>
          <view v-else class="extension-nav-btn extension-nav-btn--primary" @click="finishExtension">
            <text>完成练习</text>
          </view>
        </view>
      </view>
    </tn-popup>

    <!-- 举一反三 VIP 提示弹窗 -->
    <tn-modal
      v-model="showExtensionVipModal"
      :width="'75%'"
      title="VIP功能"
      content="举一反三为VIP专享功能，开通VIP会员即可使用"
      :button="[
        { text: '暂不开通', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '立即开通', backgroundColor: mainColor, fontColor: '#FFFFFF' }
      ]"
      :maskCloseable="false"
      @click="handleExtensionVipModalClick"
      @cancel="showExtensionVipModal = false"
    />

    <!-- 插槽：特殊功能区域 -->
    <slot name="special-features" />
    <slot name="footer" />

    <!-- 综合确认提交模态框 -->
    <tn-modal 
      v-model="showConfirmModal"
      title="确认提交"
      :content="confirmModalContent || ''"
      :button="[
        {
          text: '取消',
          backgroundColor: 'tn-bg-gray--light',
          fontColor: '#333333'
        },
        {
          text: '确认',
          backgroundColor: mainColor || '#42B476',
          fontColor: '#FFFFFF'
        }
      ]"
      :radius="16"
      :mask-closeable="false"
      @click="handleModalClick"
    />
    
    <!-- 结果模态框 -->
    <tn-modal 
      v-model="showResultModal"
      title="答题结果"
      :custom="true"
      :showCloseBtn="false"
      :maskCloseable="false"
    >
      <!-- 自定义内容，支持换行 -->
      <view class="result-content">
        <mp-html :content="resultMessage || ''" lazy-load />
      </view>
      <!-- 自定义按钮 -->
      <view class="result-buttons">
        <view
          class="result-btn result-btn-primary"
          :style="{backgroundColor: mainColor || '#42B476'}"
          hover-class="result-btn-hover"
          @click="handleResultAnalysis"
        >
          查看解析
        </view>
        <view
          class="result-btn result-btn-primary"
          :style="{backgroundColor: mainColor || '#42B476'}"
          hover-class="result-btn-hover"
          @click="handleResultRestart"
        >
          再练一次
        </view>
        <view
          class="result-btn result-btn-gray"
          hover-class="result-btn-hover"
          @click="handleResultGoHome"
        >
          返回首页
        </view>
      </view>
    </tn-modal>

    <!-- 自动交卷失败：只给“重试交卷”，不给取消，避免时间到了却没交卷 -->
    <tn-modal
      v-model="showTimeoutFailModal"
      title="交卷失败"
      :content="timeoutFailMessage || ''"
      :button="[
        {
          text: '重试交卷',
          backgroundColor: mainColor || '#42B476',
          fontColor: '#FFFFFF'
        }
      ]"
      :radius="16"
      :mask-closeable="false"
      @click="handleTimeoutRetry"
    />

    <!-- 切换模式确认弹窗 -->
    <tn-modal
      v-model="showModeConfirmModal"
      title="提示"
      content="切换模式将重新加载题目，是否继续？"
      :button="[
        { text: '取消', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '继续', backgroundColor: mainColor || '#42B476', fontColor: '#FFFFFF' }
      ]"
      :radius="16"
      :mask-closeable="false"
      @click="handleModeConfirmClick"
    />

    <!-- 扩展练习未作答确认弹窗 -->
    <tn-modal
      v-model="showUnfinishedConfirmModal"
      title="提示"
      :content="unfinishedConfirmContent"
      :button="[
        { text: '继续作答', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '查看结果', backgroundColor: mainColor || '#42B476', fontColor: '#FFFFFF' }
      ]"
      :radius="16"
      :mask-closeable="false"
      @click="handleUnfinishedConfirmClick"
    />

    <!-- 提交加载动画 -->
    <view v-if="isSubmitting" class="submit-loading-overlay">
      <view class="submit-loading-content">
        <tn-loading 
          mode="circle"
          :show="true"
          text="正在提交..."
        />
      </view>
    </view>
  </view>
</template>

<script>
// 同步组件导入
import RadioOption from './questionTypes/RadioOption.vue'
import CheckBoxOption from './questionTypes/CheckBoxOption.vue'
import JudgeOption from './questionTypes/JudgeOption.vue'
import FillOption from './questionTypes/FillOption.vue'
import WriteOption from './questionTypes/WriteOption.vue'
import CompoundOption from './questionTypes/CompoundOption.vue'

// 核心组件 - 同步加载
import AnswerDisplay from './questionCommons/AnswerDisplay.vue'
import AnalysisSection from './questionCommons/AnalysisSection.vue'
import CommentSection from './questionCommons/note.vue'
import AnswerCard from './questionCommons/AnswerCard.vue'
import { getUserInfo, checkVipStatusSync } from '@/util/userStore.js'
import { autoSaveExamProgress, saveExamProgress, clearExamProgress, flushExamProgress, cancelPendingExamProgress, cleanExpiredCache, getProgressUserId, pickUserId, formatProgressSavedAt } from '@/util/examProgressManager.js'
import ExamDataAdapter from '@/util/examDataAdapter.js'
import examStore from '../stores/examStore.vue2.js'

export default {
  name: 'CommonQuestionPage',
  components: {
    RadioOption,
    CheckBoxOption,
    JudgeOption,
    FillOption,
    WriteOption,
    CompoundOption,
    AnswerDisplay,
    AnalysisSection,
    CommentSection,
    AnswerCard
  },
  data() {
    // 从全局状态获取currentExamSettings和本地存储获取questionParams
    const savedQuestionParams = getApp().globalData.currentExamSettings || uni.getStorageSync('questionParams') || {}
    return {
      mainColor: getApp().globalData.mainColor,
      // 切换模式确认弹窗
      showModeConfirmModal: false,
      pendingSwitchMode: '',
      // 扩展练习未作答确认弹窗
      showUnfinishedConfirmModal: false,
      unfinishedConfirmContent: '',
      // 优先使用本地存储的数据，如果本地存储为空则使用全局状态
      questionParams: savedQuestionParams,
      questionType: savedQuestionParams.questionType,
      examTime: savedQuestionParams.exam_time || 0,
      // 当前分享的题目信息
      currentShareQuestion: null,
      // 新增：独立页面初始化标志
      shouldStartNewPractice: false,
      savedProgress: null,
      // 🔑 新增：本地题目列表，用于临时存储题目数据
      localQuestionList: [],
      // 🔑 新增：总题数
      totalQuestionCount: 0,
      // 🔑 新增：题型比例配置
      ratioParams: {
        1: 30, // 单选题 30%
        2: 20, // 多选题 20%
        3: 10, // 判断题 10%
        4: 10, // 填空题 10%
        5: 15, // 问答题 15%
        6: 15  // 案例题 15%
      },
      chunkIndex : 0,
      chunkSize : 20,
      // 🔑 新增：点赞、收藏、分享防重复点击和防抖状态
      isLiking: {}, // 点赞加载状态，以 question.uid 为 key
      likeDebounceTimer: null, // 点赞防抖定时器
      shareDebounceTimer: null, // 分享防抖定时器
      isProgrammaticJump: false, // 程序化跳转标志（用于区分 handleSwiperChange）
      programmaticTarget: null, // 程序化跳转的目标索引；change 事件命中它才算跳转完成
      _swipeActive: false,       // 手势进行中：冻结 shouldRenderQuestion 窗口，避免快速滑动时销毁 DOM 导致回弹
      _swipeStartIdx: 0,         // 手势起点索引（冻结窗口时用来算绝对范围）
      preloadConfig: {
        enabled: true,
        chunkSize: 10,
        preloadDistance: 1, // 预加载距离（题目数量）- 修复：从2减少到1，避免重复请求
        minPreloadTime: 1000, // 最小预加载间隔（毫秒）
        maxPreloadChunks: 3 // 最大预加载块数
      },
      preloadState: {
        isPreloading: false,
        lastPreloadTime: 0,
        preloadQueue: [],
        userSpeed: 0, // 用户浏览速度（题目/秒）
        preloadedChunks: new Set() // 已预加载的块索引集合，避免重复预加载
      },
      // 🔑 新增：加载状态标志，防止重复加载
      isLoading: false,
      // 🔑 新增：精简题目列表，用于答题卡显示
      simplifiedQuestionList: null,
      // 🔑 新增：缓存的题目结构信息，用于避免重复调用 API
      cachedQuestionStructure: null,
      // 🔑 新增：已加载的题块索引集合，防止重复加载
      loadedChunks: new Set(),
      isInputFocused: false,
      isPageLoading: true,
      isContentLoaded: false,
      // 本次提交是否查看过答案或处于背题模式，后端据此不计分/积分/排行
      submitAnswerRevealed: false,
      // 超时自动交卷：防重复触发、失败重试弹窗与提交防重锁
      timeoutSubmitTriggered: false,
      showTimeoutFailModal: false,
      timeoutFailMessage: '',
      submitLocked: false,
      // ============ 举一反三状态 ============
      showExtensionVipModal: false,
      extensionSourceQuestion: null,
      extensionState: {
        visible: false,
        loading: false,
        list: [],
        index: 0,
        answers: {},   // { [index]: [选中的check数组] }
        results: {},   // { [index]: true/false }
        finished: false
      }
    }
  },
  computed: {
    // ===== 举一反三计算属性 =====
    currentExtensionQuestion() {
      const st = this.extensionState
      return (st.list && st.list.length) ? st.list[st.index] : null
    },
    extensionCorrectCount() {
      const st = this.extensionState
      return st.list.reduce((acc, _q, i) => acc + (st.results[i] ? 1 : 0), 0)
    },
    extensionAccuracy() {
      const total = this.extensionState.list.length
      if (!total) return 0
      return Math.round((this.extensionCorrectCount / total) * 100)
    },
    extensionProgressPercent() {
      const total = this.extensionState.list.length
      if (!total) return 0
      const answered = Object.keys(this.extensionState.results).length
      return Math.round((answered / total) * 100)
    },
    extensionMyAnswerText() {
      const st = this.extensionState
      const picked = st.answers[st.index]
      if (!picked || !picked.length) return '-'
      return [...picked].sort().join('、')
    },
    // 用于界面显示的题号索引
    displayQuestionIndex() {
      return this.swiperCurrentIndex;
    },
    
    // 代理 store 状态到组件 computed
    swiperList() {
      // 直接从 examStore 中获取 swiperList
      const list = examStore.state.swiperList || []
      
      // 如果 list 为空，但 localQuestionList 不为空，返回 localQuestionList
      if (list.length === 0 && this.localQuestionList.length > 0) {
        return this.localQuestionList.filter(Boolean)
      }
      
      // 防御：setSwiperList 可能混入 null/undefined（API 合并、占位符替换等），
      // Vue diff / .find 遍历数组时对 undefined 读 .id 会炸
      return list.filter(Boolean)
    },
    
    swiperCurrentIndex: {
      get() {
        const index = examStore.state.swiperCurrentIndex;
        return typeof index === 'number' ? index : 0;
      },
      set(val) {
        examStore.setCurrentIndex(val)
      }
    },
    
    currentMode() {
      return examStore.state.currentMode || 'learnPractice'
    },
    
    showAnswerCard: {
      get() {
        return examStore.state.showAnswerCard || false
      },
      set(val) {
        examStore.setState({ showAnswerCard: val })
      }
    },
    
    showModeSwitch: {
      get() {
        return examStore.state.showModeSwitch || false
      },
      set(val) {
        examStore.setState({ showModeSwitch: val })
      }
    },
    
    disableSwipe() {
      // 🔑 关键修复：弹窗存在时全局禁用滑动
      const isModalOpen = this.showAnswerCard || this.showModeSwitch || this.showConfirmModal || this.showResultModal;
      return examStore.state.disableSwipe || isModalOpen || false;
    },
    
    answeredCount() {
      const count = examStore.state.answeredCount;
      return typeof count === 'number' ? count : 0;
    },
    
    submitButtonDisabled() {
      return (this.questionParams.questions_type === 0 && this.currentMode === 'reviewOnly') || this.submitLocked;
    },
    
    isMockExam() {
      return this.questionType === 'mock' || (this.questionParams && this.questionParams.questionType === 'mock');
    },
    
    examTimeInSeconds() {
      return examStore.state.examTimeInSeconds
    },
    
    isExamination() {
      return examStore.state.isExamination
    },
    
    seconds: {
      get() {
        return examStore.state.seconds
      },
      set(val) {
        examStore.setState({ seconds: val })
      }
    },
    
    timerId() {
      return examStore.state.timerId
    },
    
    showConfirmModal: {
      get() {
        return examStore.state.showConfirmModal
      },
      set(val) {
        examStore.setState({ showConfirmModal: val })
      }
    },
    
    showResultModal: {
      get() {
        return examStore.state.showResultModal
      },
      set(val) {
        examStore.setState({ showResultModal: val })
      }
    },
    
    resultMessage() {
      return examStore.state.resultMessage
    },
    
    confirmModalContent: {
      get() {
        return examStore.state.confirmModalContent
      },
      set(val) {
        examStore.setState({ confirmModalContent: val })
      }
    },
    
    selectedCategoryUid() {
      return examStore.state.selectedCategoryUid
    },
    
    shouldRestoreOnMount: {
      get() {
        return examStore.state.shouldRestoreOnMount
      },
      set(val) {
        examStore.setState({ shouldRestoreOnMount: val })
      }
    },
    
    isSubmitting: {
      get() {
        return examStore.state.isSubmitting
      },
      set(val) {
        examStore.setState({ isSubmitting: val })
      }
    },
    
    // 修改 currentQuestion 计算属性
    currentQuestion() {
      // 首先尝试从 swiperList 获取，因为 swiperList 是完整的题目列表
      const currentIndex = this.swiperCurrentIndex;
      const safeIndex = Math.max(0, Math.min(currentIndex, this.swiperList.length - 1));
      let question = this.swiperList[safeIndex] || {};
      
      
      // 如果从 swiperList 获取失败，再尝试从本地题目列表获取
      if (!question.uid && this.localQuestionList.length > 0) {
        const localSafeIndex = Math.max(0, Math.min(currentIndex, this.localQuestionList.length - 1));
        question = this.localQuestionList[localSafeIndex] || {};
        
      }
      
      // 如果 currentQuestion 为空，返回第一个题目
      if (!question.uid && this.swiperList.length > 0) {
        for (let i = 0; i < this.swiperList.length; i++) {
          const item = this.swiperList[i];
          if (item && item.uid) {
            question = item;
            break;
          }
        }
      }
      
      return question;
    },
    
    progressPercent() {
      return examStore.getProgressPercent()
    },
    
    isLastQuestion() {
      return examStore.getIsLastQuestion()
    },
    
    isFirstQuestion() {
      return examStore.getIsFirstQuestion()
    }
  },
  onLoad(option) {
    // “再练一次”通过 globalData 中转完整参数，避免长 URL 超限
    if (option.restart === '1') {
      const app = getApp();
      const pendingSettings = app && app.globalData && app.globalData.restartExamSettings;
      if (pendingSettings) {
        option.examSettings = JSON.stringify(pendingSettings);
        app.globalData.restartExamSettings = null;
      }
    }
    // 从页面参数获取examSettings，支持JSON字符串和直接对象
    let examSettings = {}
    let parseSuccess = false
    
    // 首先检查是否存在examSettings参数
    if (option.examSettings) {
      try {
        // 获取原始examSettings值
        let examSettingsValue = option.examSettings
        
        // 确保examSettingsValue是字符串
        if (typeof examSettingsValue === 'string') {
          // 首先尝试URL解码，因为参数可能被encodeURIComponent编码过
          try {
            examSettingsValue = decodeURIComponent(examSettingsValue)
          } catch (decodeError) {
            console.error('URL解码examSettings失败:', decodeError)
            // 解码失败时，继续使用原始值
          }
          
          // 然后解析为对象
          examSettings = JSON.parse(examSettingsValue)
        } else {
          // 如果已经是对象，直接使用
          examSettings = examSettingsValue
        }
        
        // 确保examSettings是对象
        if (typeof examSettings === 'object' && examSettings !== null) {
          parseSuccess = true
        } else {
          // 如果解析结果不是对象，尝试使用option中的其他参数
          examSettings = { ...option }
          delete examSettings.examSettings // 移除原始的examSettings参数
        }
      } catch (e) {
        console.error('解析examSettings失败:', e)
        // 解析失败时，尝试从option中提取必要参数
        examSettings = { ...option }
        delete examSettings.examSettings // 移除原始的examSettings参数
      }
    } else {
      // 没有examSettings参数时，尝试使用整个option对象
      examSettings = option
    }
    // 关联真题“全部查看”UID 串较长时经 globalData 中转，URL 只带标记
    if (examSettings.view_all_handoff) {
      try {
        const app = getApp()
        const handoff = app && app.globalData && app.globalData.knowledgeViewAllHandoff
        if (handoff && handoff.key === examSettings.view_all_handoff && handoff.analysis_quid) {
          const uids = String(handoff.analysis_quid).split(',').map(s => s.trim()).filter(Boolean)
          if (uids.length) {
            examSettings.analysis_quid = uids.join(',')
            examSettings.question_count = uids.length
          }
          app.globalData.knowledgeViewAllHandoff = null
        }
      } catch (e) {}
      delete examSettings.view_all_handoff
    }
    // 修复：处理从 questionChapter.vue 直接跳转的场景
    if (option.restore === 'true') {
      // 从全局状态读取进度数据
      const savedProgress = getApp().globalData.savedProgress
      const shouldRestore = getApp().globalData.shouldRestoreProgress
      const selectedCategoryUid = uni.getStorageSync('selectedCategoryUid')
      examStore.setState({ selectedCategoryUid })
      if (shouldRestore && savedProgress) {
        
        // 设置标志，在 mounted 中执行恢复
        this.shouldRestoreOnMount = true
        this.savedProgress = savedProgress
        
        // 从保存的进度中获取总题数
        if (savedProgress.examSettings && savedProgress.examSettings.question_count) {
          this.totalQuestionCount = savedProgress.examSettings.question_count
        }
        
        // 清除全局状态
        getApp().globalData.shouldRestoreProgress = false
        getApp().globalData.savedProgress = null
      }
    } else {
      // 无论parseSuccess与否，都使用examSettings初始化，确保this.questionParams有值
      this.questionParams = { ...examSettings }
      // 从examSettings获取总题数
      if (examSettings.question_count) {
        this.totalQuestionCount = examSettings.question_count
      }
      // isExamination 现在通过 store 管理，不需要直接赋值
      // this.isExamination = this.questionParams.isExamination || false
      // 立即更新questionType和examTime，避免watch异步更新导致的问题
      this.questionType = this.questionParams.questionType
      this.examTime = this.questionParams.exam_time || 0
      this.shouldStartNewPractice = true
    }
    
    // 保存examSettings到本地存储，作为备选方案
    if (parseSuccess && Object.keys(examSettings).length > 0) {
      // 只保存必要的字段，避免循环引用
      const safeExamSettings = {
        questions_type: examSettings.questions_type || examSettings.questionsType || 0,
        chapter_uid: examSettings.chapter_uid || examSettings.chapterUid || '',
        uid: examSettings.uid || examSettings.library_uid || '',
        paper_uid: examSettings.paper_uid || '',
        exam_time: examSettings.exam_time || 0,
        questionType: examSettings.questionType,
        question_count: examSettings.question_count,
        isExamination: examSettings.isExamination || false
      };
      uni.setStorageSync('questionParams', safeExamSettings)
    }
    
    // 确保selectedCategoryUid有值
    const selectedCategoryUid = uni.getStorageSync('selectedCategoryUid')
    examStore.setState({ selectedCategoryUid })

    // 秒开：拿到参数后立刻用“上一页预置的题目”渲染，让首帧就带题目，
    // 避免先空一屏“加载中”再切换（恢复进度场景不介入，避免覆盖旧进度）
    if (!(getApp().globalData && getApp().globalData.shouldRestoreProgress)) {
      this._seedPreloadedQuestion()
    }
  },
  async mounted() {
    // 清理过期缓存（🔑 优化：不阻塞题目加载流程）
    getUserInfo().then(userInfo => {
      cleanExpiredCache(pickUserId(userInfo));
    }).catch(error => {
      console.error('清理过期缓存失败:', error);
    });
    
    // 从 questionParams 获取答题设置
    const examSettings = this.questionParams
    if (examSettings && examSettings.mode) {
      examStore.switchMode(examSettings.mode)
    }

    // 启动定期内存清理
    this.scheduleMemoryCleanup();
    
    // 启动空闲时间预加载
    // 延迟启动，避免与startNewPractice方法中的调用重复
    setTimeout(() => {
      this.scheduleIdlePreload();
    }, 1000);
    
    // exam_time 的解析与倒计时锚点统一在开局处建立（startNewPractice / restoreProgress），
    // 此处不再重复设值，避免多次重锚把剩余时长拉回满
    
    // 保存初始 questionParams 到本地存储
    if (Object.keys(this.questionParams).length > 0) {
      // 只保存必要的字段，避免循环引用
      const safeQuestionParams = {
        questions_type: this.questionParams.questions_type || this.questionParams.questionsType || 0,
        chapter_uid: this.questionParams.chapter_uid || this.questionParams.chapterUid || '',
        uid: this.questionParams.uid || this.questionParams.library_uid || '',
        paper_uid: this.questionParams.paper_uid || '',
        exam_time: this.questionParams.exam_time || 0,
        questionType: this.questionParams.questionType,
        isExamination: this.questionParams.isExamination || false
      };
      uni.setStorageSync('questionParams', safeQuestionParams);
    }
    
    // 修复：确保selectedCategoryUid始终有值
    const selectedCategoryUid = uni.getStorageSync('selectedCategoryUid')
    examStore.setState({ selectedCategoryUid })
    
    // 修复：处理直接跳转的场景
    if (this.shouldRestoreOnMount && this.savedProgress) {
      // 使用本地保存的进度数据
      this.restoreProgress(this.savedProgress)
    } else if (this.shouldStartNewPractice) {
      // 直接调用startNewPractice加载题目，不再依赖外部调用
      this.startNewPractice()
    } else {
      // 🔑 新增：默认分支，当shouldRestoreOnMount和shouldStartNewPractice都为false时，调用startNewPractice
      // 这样至少会尝试加载题目，而不是一直显示加载动画
      this.startNewPractice()
    }
    
    // 启动计时器
    this.startTimer()

    // 作为组件被嵌入页面时不触发页面钩子，改用 App 前后台广播校正墙钟
    this._onAppForeground = () => this.resyncExamClock()
    uni.$on('appWillEnterForeground', this._onAppForeground)
    
    // 结束渲染监控
    this.$nextTick(() => {
      // 延迟兜底刷新：仅当首屏内容尚未就绪时才强制刷新，
      // 正常加载完成后不再重复整屏重渲染（避免 swiper 内 mp-html/倒计时被重建，造成一次 ~800ms 卡顿）
      setTimeout(() => {
        if (!this.isContentLoaded) {
          this.$forceUpdate()
        }
      }, 500)
    })
  },
  onReady() {
    // 页面首帧渲染完成后，关闭“点完到答题页”期间的原生 loading
    try { uni.hideLoading() } catch (e) {}
  },
  onHide() {
    // 页面切后台：立刻落盘待保存进度，防止小程序杀进程时丢掉当前题
    this.flushProgress()
    // 挂起前按墙钟校正一次，避免 interval 被冻结后无人触发超时交卷
    this.resyncExamClock()
  },
  // 页面卸载：同上，同步写入
  onUnload() {
    this.flushProgress()
  },
  beforeDestroy() {
    // 解除 App 前后台广播监听
    if (this._onAppForeground) {
      uni.$off('appWillEnterForeground', this._onAppForeground)
      this._onAppForeground = null
    }
    // 作为子组件嵌入（每日一练/模拟考试）时不会触发页面钩子，靠销毁前兜底落盘
    this.flushProgress()
    this.teardownQuestionState()
  },
  watch: {
    questionParams: {
      handler(newVal) {
        if (newVal && Object.keys(newVal).length > 0) {
          // 只保存必要的字段，避免循环引用
          const safeQuestionParams = {
            questions_type: newVal.questions_type || newVal.questionsType || 0,
            chapter_uid: newVal.chapter_uid || newVal.chapterUid || '',
            uid: newVal.uid || newVal.library_uid || '',
            paper_uid: newVal.paper_uid || '',
            exam_time: newVal.exam_time || 0,
            questionType: newVal.questionType,
            isExamination: newVal.isExamination || false
          };
          uni.setStorageSync('questionParams', safeQuestionParams);
          // 及时更新questionType，确保它始终有有效值
          this.questionType = newVal.questionType;
          // 更新examTime，确保倒计时正确
          this.examTime = newVal.exam_time || 0;
        }
      },
      deep: true, // 深度监听，确保对象内部变化也能被捕获
      immediate: true // 立即执行，初始化时就保存
    },
    // 监听examTime变化：只剩“时长被清空”这一种需要收回倒计时状态的情况，
    // 剩余时长与截止锚点由 resetExamClock（开局）/ restoreProgress（续档）统一建立
    examTime: {
      handler(newVal) {
        if (this.parseExamTimeToSeconds(newVal) > 0) return
        examStore.setState({
          examTimeInSeconds: 0,
          isExamination: false,
          examDeadlineTs: 0
        })
      },
      immediate: true
    }
  },
  methods: {
    // 把考试时长配置解析为秒数：
    // 字符串支持 "时:分:秒"/"分:秒"/"秒"，数字按分钟处理（与既有口径保持一致）
    parseExamTimeToSeconds(examTime) {
      if (!examTime) return 0
      if (typeof examTime === 'string') {
        const timeParts = examTime.split(':').map(Number)
        if (timeParts.length === 3) {
          return timeParts[0] * 3600 + timeParts[1] * 60 + timeParts[2]
        }
        if (timeParts.length === 2) {
          return timeParts[0] * 60 + timeParts[1]
        }
        return Number(examTime) || 0
      }
      return Number(examTime) * 60
    },
    // 获取题目类型名称
    getQuestionTypeName(examType) {
      const typeMap = {
        1: '单选题',
        2: '多选题',
        3: '判断题',
        4: '填空题',
        5: '问答题',
        6: '案例题',
        7: '完形填空'
      }
      return typeMap[examType] || '题目'
    },
    
    // 🔑 关键方法：如果当前题是占位符，加载该题目
    async loadCurrentQuestionIfNeeded(index) {
      const question = this.swiperList[index];
      if (!question || !question.isPlaceholder) return;
      
      // 计算需要加载的块
      const chunkSize = this.preloadConfig?.chunkSize || 10;
      const chunkIndex = Math.floor(index / chunkSize);
      
      // 该块已经加载过
      if (this.loadedChunks.has(chunkIndex)) {
        return;
      }
            
      try {
        // fetchQuestionList 内部已做同块去重与跨块排队，可安全并发调用
        await this.fetchQuestionList(chunkIndex, chunkSize);
      } catch (error) {
        console.error('[loadCurrentQuestionIfNeeded] 失败:', error);
      }
    },
    
    // 构建API调用参数
    buildApiParams(chunkIndex, chunkSize) {
      // 转换参数格式
      const params = {
        ...this.questionParams,
        uid: this.questionParams.uid || this.questionParams.library_uid || this.questionParams.questionLibraryUid || '',
        // 将is_rand转换为random_type
        random_type: this.questionParams.is_rand || this.questionParams.random_type || 2,
        // 将exam_type从逗号分隔的字符串转换为数组
        exam_type: this.questionParams.exam_type,
        question_count: this.questionParams.question_count || 50,
        offset: chunkIndex * chunkSize,
        limit: chunkSize
      };
      
      // 🔑 比例选题（questions_type=8）：统一附加 ratio_params，
      // 保证结构接口与首块并行请求携带相同参数、选题集合与题序一致
      if (params.questions_type == 8 || params.questions_type === '8') {
        params.ratio_params = this.convertRatioParams(this.questionParams.ratio_params || this.ratioParams);
      }
      
      // 移除可能存在的is_rand参数，避免混淆
      delete params.is_rand;
      
      return params;
    },
    
    // 转换ratio_params格式
    convertRatioParams(ratioParams) {
      if (!ratioParams) return {};
      if (typeof ratioParams === 'object') return ratioParams;
      
      try {
        // 尝试解码URL编码的字符串
        const decodedRatioParams = decodeURIComponent(ratioParams);
        // 尝试解析JSON字符串
        return JSON.parse(decodedRatioParams);
      } catch (e) {
        console.error('转换ratio_params失败:', e);
        return {};
      }
    },
    
    // 转换exam_type格式
    convertExamType(examType) {
      if (!examType) return [];
      if (Array.isArray(examType)) return examType;
      if (typeof examType === 'string') {
        return examType.split(',').filter(item => item.trim() !== '');
      }
      return [];
    },
    
    // 获取所有题目结构信息（用于构建题目索引和答题卡）
    getQuestionStructure(chunkIndex = 0, chunkSize = 10) {
      return new Promise((resolve, reject) => {
        // 检查是否有缓存的题目结构信息
        if (this.cachedQuestionStructure) {
          resolve(this.cachedQuestionStructure);
          return;
        }
        
        // 使用统一的参数构建方法
        const params = this.buildApiParams(chunkIndex, chunkSize);
        if(params.questions_type == 8 || params.questions_type == '8'){
          params.ratio_params = this.convertRatioParams(this.questionParams.ratio_params || this.ratioParams);
        }
        
        this.$api.getQuestionStructure(params).then(res => {
          if (res.code === 1) {
            // 缓存题目结构信息，避免重复调用 API
            this.cachedQuestionStructure = res.data;
            resolve(res.data);
          } else {
            reject(res.msg);
          }
        }).catch(err => {
          console.error('获取题目结构信息失败:', err);
          // 失败时使用 totalQuestionCount 构建占位符列表作为备用方案
          if (this.totalQuestionCount > 0) {
            // 构建占位符列表，确保索引范围正确
            const structure = Array.from({ length: this.totalQuestionCount }, (_, index) => ({
              uid: `placeholder_${index}`,
              exam_type: 0
            }));
            resolve(structure);
          } else if (this.swiperList && this.swiperList.length > 0) {
            const structure = this.swiperList.map(item => ({
              uid: item.uid,
              exam_type: item.exam_type
            }));
            resolve(structure);
          } else {
            reject(err);
          }
        });
      });
    },
    
    // 检查题目是否已答
    checkIfAnswered(uid) {
      const question = this.swiperList.find(q => q && q.uid === uid);
      return question ? question.is_answered || (question.user_answer && question.user_answer.length > 0) : false;
    },
    
    // 获取用户答案
    getUserAnswer(uid) {
      const question = this.swiperList.find(q => q && q.uid === uid);
      return question ? question.user_answer : null;
    },
    
    // 获取题目正确性
    getQuestionCorrectness(uid) {
      const question = this.swiperList.find(q => q && q.uid === uid);
      return question ? question.is_correct : undefined;
    },

    // 由完整题目列表构建答题卡所需的精简结构（考试卷整卷返回时使用）
    buildSimplifiedQuestionList(list) {
      return (list || [])
        .filter(q => q && q.uid && !q.isPlaceholder)
        .map(item => ({
          uid: item.uid,
          exam_type: item.exam_type,
          is_answered: this.checkIfAnswered(item.uid),
          user_answer: this.getUserAnswer(item.uid),
          is_correct: this.getQuestionCorrectness(item.uid)
        }))
    },
    
    // 显示答题卡
    handleShowAnswerCard() {
      this._clickedQuestionIndex = -1
      // 考试卷的题目结构已随整卷下发，直接本地构建，避免再触发一次题库全表扫描
      const isExaminationPaper = this.questionParams.questionType === 'examination'
        || Number(this.questionParams.questions_type) === 2
      if (isExaminationPaper) {
        if (!this.simplifiedQuestionList || !this.simplifiedQuestionList.length) {
          this.simplifiedQuestionList = this.buildSimplifiedQuestionList(this.swiperList)
        }
        this.showAnswerCard = true
        return
      }
      // 移除阻止执行的条件判断，确保总是执行 getQuestionStructure 方法
      
      // 获取题目结构信息
      this.getQuestionStructure().then(structure => {
        
        // 构建精简的题目列表（包含uid和题型）
        const simplifiedQuestionList = structure.map((item, index) => ({
          uid: item.uid,
          exam_type: item.exam_type,
          // 保持与原有结构兼容的字段
          is_answered: this.checkIfAnswered(item.uid),
          user_answer: this.getUserAnswer(item.uid),
          is_correct: this.getQuestionCorrectness(item.uid)
        }))
        
        // 存储精简题目列表用于答题卡显示
        this.simplifiedQuestionList = simplifiedQuestionList
        // 显示答题卡
        this.showAnswerCard = true
      }).catch(err => {
        console.error('获取题目结构信息失败:', err)
        // 失败时使用原有方式，确保功能可用性
        this.simplifiedQuestionList = null
        
        // 确保已加载所有题目
        if (this.totalQuestionCount > 0 && this.swiperList.length < this.totalQuestionCount) {
          
          // 计算还需要加载的块数
          const remainingChunks = Math.ceil((this.totalQuestionCount - this.swiperList.length) / chunkSize)
          
          // 立即加载第一块剩余题目
          const currentChunkIndex = Math.floor(this.swiperList.length / chunkSize)
          this.preloadNextChunk(currentChunkIndex, chunkSize)
          
          // 延迟显示答题卡，确保题目加载完成
          setTimeout(() => {
            this.showAnswerCard = true
          }, 2000) // 延迟2秒，确保至少加载一块题目
        } else {
          // 题目已加载完成，直接显示答题卡
          this.showAnswerCard = true
        }
      })
    },
    
    // 去除HTML标签
    stripHtmlTags(html) {
      if (!html) return ''
      return html.replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ').trim()
    },
    
    labelList(item) {
      return (item && item.label_data) || []
    },
    
    currentExtensionQuestionList() {
      return (this.currentExtensionQuestion && this.currentExtensionQuestion.option) || []
    },
    
    // 获取标签颜色类（基于题目uid和标签索引，确保颜色稳定不变）
    getLabelColorClass(type, questionUid, labelIndex) {
      const colorTypes = ['red', 'orangeyellow', 'orangered', 'green', 'cyan', 'blue', 'purple', 'orangered']
      const colorCount = colorTypes.length
      // 使用题目uid和标签索引的组合生成稳定索引
      const uidNum = String(questionUid).split('').reduce((acc, char) => acc + char.charCodeAt(0), 0)
      const stableIndex = (uidNum + labelIndex) % colorCount
      return 'tn-' + type + '-' + colorTypes[stableIndex]
    },
    
    // 恢复保存的进度数据
    restoreProgress(progressData) {
      try {
        // 设置加载状态
        this.isPageLoading = true;
        this.isContentLoaded = false;
        
        // 修复：兼容两种数据结构 - questions(旧) 和 questionList(新)
        const questionList = progressData.questions || progressData.questionList || [];
        
        if (Array.isArray(questionList) && questionList.length > 0) {
          
          // 直接使用缓存的题目列表
          examStore.setSwiperList(questionList)
          
          // 🔑 关键修复：从缓存恢复后初始化 simplifiedQuestionList
          if (Array.isArray(questionList) && questionList.length > 0) {
            // 根据缓存的题目列表构建 simplifiedQuestionList
            const simplifiedQuestionList = questionList.map((item, index) => ({
              uid: item.uid,
              exam_type: item.exam_type,
              // 保持与原有结构兼容的字段
              is_answered: this.checkIfAnswered(item.uid),
              user_answer: this.getUserAnswer(item.uid),
              is_correct: this.getQuestionCorrectness(item.uid)
            }));
            
            // 存储精简题目列表用于答题卡显示
            this.simplifiedQuestionList = simplifiedQuestionList;
          }
          
          // 修复：恢复 questionParams（兼容两种字段名）
          let savedParams = progressData.questionParams || progressData.examSettings || {};
          
          
          if (savedParams && typeof savedParams === 'object' && Object.keys(savedParams).length > 0) {
            // 重要：直接替换，不要使用 Object.assign，避免嵌套
            this.questionParams = { ...savedParams }
            
            // 修复：强制覆盖 questions_type （从顶层字段获取，确保正确）
            if (progressData.questionsType !== undefined) {
              this.questionParams.questions_type = progressData.questionsType
            }
            
            // 修复：强制覆盖 chapter_uid
            if (progressData.chapterUid !== undefined) {
              this.questionParams.chapter_uid = progressData.chapterUid
            }
            
            // 修复：强制覆盖题库/试卷 uid，保证恢复后的作用域与进度缓存 key 一致
            if (progressData.libraryUid) {
              this.questionParams.uid = progressData.libraryUid
              this.questionParams.library_uid = progressData.libraryUid
            }
            if (progressData.paperUid) {
              this.questionParams.paper_uid = progressData.paperUid
            }
            
            // 修复：保存恢复的 questionParams 到本地存储，避免丢失
            // 只保存必要的字段，避免循环引用
            const safeQuestionParams = {
              questions_type: this.questionParams.questions_type || this.questionParams.questionsType || 0,
              chapter_uid: this.questionParams.chapter_uid || this.questionParams.chapterUid || '',
              uid: this.questionParams.uid || this.questionParams.library_uid || '',
              paper_uid: this.questionParams.paper_uid || '',
              exam_time: this.questionParams.exam_time || 0,
              questionType: this.questionParams.questionType,
              isExamination: this.questionParams.isExamination || false
            };
            uni.setStorageSync('questionParams', safeQuestionParams);
          }
          
          // 修复：恢复当前索引（兼容两种字段名）
          const currentIndex = progressData.currentIndex !== undefined 
            ? progressData.currentIndex 
            : progressData.currentQuestionIndex;
          
          if (currentIndex !== undefined) {
            this.programmaticJumpTo(currentIndex);
          }
          
          // 修复：恢复答题模式（兼容两种数据源）
          const mode = progressData.currentMode || progressData.examSettings?.mode;
          if (mode !== undefined) {
            examStore.switchMode(mode)
          }
          
          // 修复：恢复倒计时状态——改由墙钟锚点推导，避免恢复后剩余时长回满或漏计
          const savedElapsed = progressData.seconds !== undefined
            ? progressData.seconds
            : progressData.totalTime;
          const savedExamTime = progressData.examTime !== undefined ? progressData.examTime : this.examTime;
          if (progressData.examTime !== undefined) {
            this.examTime = progressData.examTime
          }
          const totalExamTimeSeconds = this.parseExamTimeToSeconds(savedExamTime)
          const elapsedSeconds = Math.max(0, Number(savedElapsed) || 0)
          // 起始时刻按“已用时长按存档值”回推：离线期间不计入用时，避免 submit_time 被拉爆
          const restoredStartTs = Date.now() - elapsedSeconds * 1000
          // 截止时间优先取存档值（考试时长在离线期间同样消耗），旧存档没有时按 起始时刻+总时长 推导
          const restoredDeadlineTs = Number(progressData.examDeadlineTs)
            || (totalExamTimeSeconds > 0 ? restoredStartTs + totalExamTimeSeconds * 1000 : 0)

          this.timeoutSubmitTriggered = false
          this.submitLocked = false
          examStore.setState({
            seconds: elapsedSeconds,
            answerStartTs: restoredStartTs,
            examDeadlineTs: restoredDeadlineTs,
            examTimeInSeconds: restoredDeadlineTs
              ? Math.max(0, Math.ceil((restoredDeadlineTs - Date.now()) / 1000))
              : Math.max(0, Number(progressData.examTimeInSeconds) || 0),
            isExamination: totalExamTimeSeconds > 0 || restoredDeadlineTs > 0
          })
          // 重新计算已答题数
          this.calculateAnsweredCount()
          // 标记内容已加载
          this.isContentLoaded = true;
          // 按锚点复核一次：若存档的考试时间已到期，恢复后直接走超时自动交卷
          // （须在 isContentLoaded 置位后调用，否则会被自动交卷的“题目未就绪”门闩挡到下一秒）
          this.resyncExamClock()
          // 延迟隐藏加载动画，确保内容平滑显示
          setTimeout(() => {
            this.isPageLoading = false;
          }, 300);
          
          // 显示恢复成功提示：带上存档的保存时间，让用户知道恢复到的是哪一次
          const savedAtText = formatProgressSavedAt(progressData.savedAt)
          uni.showToast({
            title: savedAtText ? `已恢复 ${savedAtText} 的进度` : '进度已恢复',
            icon: 'none',
            duration: 1500
          })
        } else {
          // 标记内容已加载
          this.isContentLoaded = true;
          // 隐藏加载动画
          setTimeout(() => {
            this.isPageLoading = false;
          }, 300);
          
          uni.showToast({
            title: '进度数据异常，开始新练习',
            icon: 'none',
            duration: 1500
          })
          
          // 开始新练习
          this.startNewPractice()
        }
      } catch (error) {
          console.error('恢复进度失败:', error);
          // 标记内容已加载
          this.isContentLoaded = true;
          // 隐藏加载动画
          setTimeout(() => {
            this.isPageLoading = false;
          }, 300);
          
          uni.showToast({
          title: '恢复进度失败，开始新练习',
          icon: 'none',
          duration: 2000
        })
        
        // 开始新练习
        this.startNewPractice()
      }
    },
    
    // 确认模态框确认按钮回调
    handleConfirmSubmit() {
      // 关闭模态框
      this.showConfirmModal = false;
      if (this.confirmModalResolve) {
        this.confirmModalResolve();
        // 重置引用
        this.confirmModalResolve = null;
        this.confirmModalReject = null;
      }
    },
    // 确认模态框取消按钮回调
    handleCancelSubmit() {
      // 关闭模态框
      this.showConfirmModal = false;
      if (this.confirmModalReject) {
        this.confirmModalReject(new Error('用户取消提交'));
        // 重置引用
        this.confirmModalResolve = null;
        this.confirmModalReject = null;
      }
    },
    
    // 秒开：消费上一页（知识点详情）预置的题目数据，先用它立即渲染，
    // 之后仍会正常拉取刷新对账（最终数据来源不变）
    _seedPreloadedQuestion() {
      let pre = null
      try {
        const app = getApp()
        if (app && app.globalData) {
          pre = app.globalData.preloadedQuestion
          app.globalData.preloadedQuestion = null
        }
      } catch (e) {}
      if (!pre) return false
      try {
        const preUid = String(pre.uid || pre.id || '')
        if (!preUid) return false
        // 仅当本次进入的目标题目包含该题（去查看=单题）时才秒开，避免串题
        const aq = String((this.questionParams && this.questionParams.analysis_quid) || '')
        const targets = aq.split(',').map(s => s.trim()).filter(Boolean)
        if (targets.length && !targets.includes(preUid)) return false
        const list = this.initQuestionList([pre])
        if (!list || !list.length) return false
        examStore.setState({ swiperCurrentIndex: 0 })
        examStore.setSwiperList(list)
        this.isPageLoading = false
        this.isContentLoaded = true
        return true
      } catch (e) {
        console.warn('[seedPreloadedQuestion]', e)
        return false
      }
    },

    // 开始新练习（从 API 加载题目）
    async startNewPractice() {
      // 秒开：优先用预置题目先渲染，命中则不显示整页 loading，避免白屏闪烁
      this._seedPreloadedQuestion()
      const hasSeededReal = Array.isArray(this.swiperList) && this.swiperList.some(q => q && !q.isPlaceholder && q.uid)
      if (!hasSeededReal) {
        this.isPageLoading = true;
        this.isContentLoaded = false;
      }

      const chunkSize = 10;

      // 新开局按墙钟重新锚定倒计时（计时器由 mounted 统一启动）
      this.resetExamClock(this.parseExamTimeToSeconds(this.examTime))

      // 🔑 并行方案前置清理：清空旧的精简列表，
      // 防止首块请求误带上一轮的 question_uids 走错接口分支
      this.simplifiedQuestionList = [];

      // 考试卷（真题/模考）的题目全部来自试卷 option_content 快照，与题库表无关：
      // getQuestionStructure 会拿考试 uid 当题库 uid 查询，恒为空且题库表无 library_uid 索引
      // 会走全表扫描 + filesort，这里直接跳过结构请求，避免白跑一次重查询并拖住首屏
      const isExaminationPaper = this.questionParams.questionType === 'examination'
        || Number(this.questionParams.questions_type) === 2;
      // 🔑 优化：并行发起结构请求与首块题目请求（两接口选题种子参数一致，题序可校对）
      // 先重置块标记，保证首块请求走无 uids 的顺序接口
      this.loadedChunks.delete(0);
      const structurePromise = isExaminationPaper ? Promise.resolve([]) : this.getQuestionStructure();
      const firstChunkPromise = this.fetchQuestionList(0, chunkSize);

      let structure;
      try {
        structure = await structurePromise;
      } catch (err) {
        console.error('[startNewPractice] 降级加载:', err);
        // 降级方案：等待首块结果，用其返回的总题数初始化占位符列表
        await firstChunkPromise.catch(() => {});
        if (this.totalQuestionCount > 0 && this.swiperList.length < this.totalQuestionCount) {
          const initialPlaceholderList = Array.from({ length: this.totalQuestionCount }, (_, index) => {
            if (index < this.swiperList.length && this.swiperList[index] && !this.swiperList[index].isPlaceholder) {
              return this.swiperList[index];
            }
            return {
              uid: `placeholder_${index}`,
              isPlaceholder: true,
              exam_type: 0
            };
          });
          examStore.setSwiperList(initialPlaceholderList);
        }
        setTimeout(() => {
          this.isPageLoading = false;
          this.isContentLoaded = true;
        }, 2000);
        return;
      }

      // 构建精简的题目列表（包含uid和题型）
      const simplifiedQuestionList = structure.map((item, index) => ({
        uid: item.uid,
        exam_type: item.exam_type,
        // 保持与原有结构兼容的字段
        is_answered: this.checkIfAnswered(item.uid),
        user_answer: this.getUserAnswer(item.uid),
        is_correct: this.getQuestionCorrectness(item.uid)
      }));
      // 存储精简题目列表用于答题卡显示
      this.simplifiedQuestionList = simplifiedQuestionList;

      // 🔑 关键修复：初始化 swiperList 为包含所有占位符的列表
      // 这样 swiperList.length 就等于总题数，索引才能正确对应
      // 优化：首块请求先返回时，复用已加载的真实题目，避免覆盖后退化为占位符
      const existingRealMap = new Map();
      (this.swiperList || []).forEach(q => {
        if (q && !q.isPlaceholder && q.uid) {
          existingRealMap.set(String(q.uid), q);
        }
      });
      const initialPlaceholderList = simplifiedQuestionList.map(item => {
        const realQuestion = existingRealMap.get(String(item.uid));
        return realQuestion ? realQuestion : {
          uid: item.uid,
          isPlaceholder: true,
          exam_type: item.exam_type
        };
      });
      examStore.setSwiperList(initialPlaceholderList);

      // 🔑 关键修复：先标记块为已加载，防止重复加载
      this.loadedChunks.add(0);

      try {
        // 等待并行发出的首块结果
        await firstChunkPromise;

        // 考试卷整卷一次返回：直接用真实题目构建答题卡结构。
        // 结构清单为空时原校对逻辑会判定“首块与结构不一致”，从而重复下载一次整卷，
        // 且追加合并会把题目拼成两倍，必须在此提前结束流程
        if (isExaminationPaper) {
          this.simplifiedQuestionList = this.buildSimplifiedQuestionList(this.swiperList)
          this.totalQuestionCount = this.swiperList.length
          this.$nextTick(() => {
            this.isContentLoaded = true
            this.isPageLoading = false
          })
          return;
        }

        // 🔑 校对：首块题目 uid 顺序必须与结构列表前 10 个一致（种子漂移时不一致）
        const expectedUids = simplifiedQuestionList.slice(0, chunkSize).map(item => String(item.uid));
        // 结构接口失败兜底会返回 placeholder_ 假 uid，此时首块已独立拉到真实题，
        // 不可用假 uid 重拉覆盖，否则首块会变空
        const structureIsFallback = expectedUids.length > 0 && expectedUids[0].startsWith('placeholder_');
        const loadedFirstChunk = this.swiperList.slice(0, chunkSize)
          .filter(q => q && !q.isPlaceholder)
          .map(q => String(q.uid));
        // 🔑 仅按 uid 集合比对（不比对顺序）：合并逻辑已按 uid 把题目放回结构顺序的位置，
        // 只要集合一致（题目齐全）就不算错；仅当集合不同（真正的种子漂移/选题不一致）才重拉，
        // 避免“顺序差异”这类非致命情况触发整块重拉 + 整页二次渲染，导致进入答题页明显变慢。
        const expectedSet = new Set(expectedUids);
        const matched = expectedUids.length === loadedFirstChunk.length &&
          loadedFirstChunk.every(uid => expectedSet.has(uid));
        if (!matched && !structureIsFallback) {
          console.warn('[startNewPractice] 首块与结构不一致，按 uids 重拉首块');
          this.loadedChunks.delete(0);
          await this.fetchQuestionList(0, chunkSize);
          this.loadedChunks.add(0);
        }

        // 强制更新组件状态，确保内容正确渲染
        this.$nextTick(() => {
          // 加载完成后，标记内容已加载
          this.isContentLoaded = true;
          // 立即隐藏加载动画
          this.isPageLoading = false;
        });
      } catch (err) {
        console.error('[startNewPractice] 加载第一块题目失败:', err);
        // 加载失败时也隐藏加载动画，避免长时间显示
        setTimeout(() => {
          this.isPageLoading = false;
          this.isContentLoaded = true;
        }, 2000);
      }
    },
    
    // 模态框按钮点击事件处理
    handleModalClick(event) {
      // 根据按钮索引判断是确认还是取消操作
      if (event.index === 1) {
        // 确认按钮（索引1）
        this.handleConfirmSubmit();
      } else if (event.index === 0) {
        // 取消按钮（索引0）
        this.handleCancelSubmit();
      }
    },
    // 结果模态框"查看解析"按钮点击事件
    handleResultAnalysis() {
      // 关闭模态框并清掉结果态，避免传入页面后残留旧结果弹窗
      this.showResultModal = false;
      examStore.setState({ resultMessage: '', showResultModal: false });
      
      // 每日一练没有考试历史 history_id，用提交返回的记录 uid 打开解析
      const examParams = this.questionParams || {};
      const isDaily = examParams.questionType === 'daily' || Number(examParams.questions_type) === 3;
      if (isDaily) {
        const recordUid = examParams.record_id;
        if (!recordUid) {
          this.$func.showToast('暂无解析记录');
          return;
        }
        this.$func.redirectTo(
          '/subpages/examHistory/history/analysis?uid=' + recordUid +
          '&examination_uid=' + encodeURIComponent(examParams.library_uid || examParams.uid || '')
        );
        return;
      }
      
      // 跳转至analysis.vue
      this.navigateToAnalysis();
    },
    
    // 结果模态框"再练一次"按钮点击事件
    handleResultRestart() {
      this.showResultModal = false;
      examStore.setState({ resultMessage: '', showResultModal: false });
      
      // 清掉上一卷的题目与索引，避免新页面复用旧题对象（含已选答案/已提交状态）
      this.clearQuestionData();
      try {
        getApp().globalData.preloadedQuestion = null;
      } catch (e) {}
      
      // 清掉上一次会话态，避免复用旧记录/旧答案
      const restartParams = { ...(this.questionParams || {}) };
      delete restartParams.record_id;
      delete restartParams.userAnswers;
      delete restartParams.is_make_up;
      delete restartParams.make_up_date;
      delete restartParams.view_all_handoff;
      delete restartParams.restore;
      
      // 每日一练（含补卡）回 daily 页统一校验与选题，避免重复打卡/覆盖旧记录
      const isDaily = restartParams.questionType === 'daily' || Number(restartParams.questions_type) === 3;
      if (isDaily) {
        uni.redirectTo({
          url: '/subpages/exam/daily?library_uid=' + encodeURIComponent(restartParams.library_uid || restartParams.uid || '') +
            (restartParams.mode ? '&exam_mode=' + restartParams.mode : '')
        });
        return;
      }
      
      // 完整参数走 globalData 中转，避免 ratio_params/analysis_quid 拼 URL 超长
      const app = getApp();
      app.globalData.restartExamSettings = restartParams;
      uni.redirectTo({ url: '/subpages/exam/components/commonQuestion?restart=1' });
    },
    
    // 结果模态框"返回首页"按钮点击事件
    handleResultGoHome() {
      this.showResultModal = false;
      examStore.setState({ resultMessage: '', showResultModal: false });
      this.handleGoHome();
    },
    
    // 跳转到答题结果分析页面
    navigateToAnalysis() {
      // 跳转到analysis.vue页面
      this.$func.redirectTo('/subpages/examHistory/history/analysis?id=' + this.history_id);
    },
    // 无条件重锚时钟（新开局用）：剩余时长回到总时长
    resetExamClock(totalSeconds) {
      const now = Date.now()
      this.timeoutSubmitTriggered = false
      this.submitLocked = false
      examStore.setState({
        answerStartTs: now,
        examDeadlineTs: totalSeconds > 0 ? now + totalSeconds * 1000 : 0,
        examTimeInSeconds: totalSeconds > 0 ? totalSeconds : 0,
        isExamination: totalSeconds > 0
      })
    },
    // 由墙钟锚点推导已用/剩余时长：回前台、恢复进度后调用，剩余为 0 时直接自动交卷
    resyncExamClock() {
      const { isExamination, examDeadlineTs, answerStartTs } = examStore.state
      if (answerStartTs) {
        const elapsed = Math.max(0, Math.floor((Date.now() - answerStartTs) / 1000))
        if (elapsed !== examStore.state.seconds) examStore.setState({ seconds: elapsed })
      }
      if (!isExamination || !examDeadlineTs) return
      const remaining = Math.max(0, Math.ceil((examDeadlineTs - Date.now()) / 1000))
      if (remaining !== examStore.state.examTimeInSeconds) {
        examStore.setState({ examTimeInSeconds: remaining })
      }
      if (remaining <= 0) this.handleTimeoutSubmit()
    },
    // 启动计时器
    startTimer() {
      // 清除之前的计时器（如果存在）
      if (this.timerId) {
        clearInterval(this.timerId)
        examStore.setState({ timerId: null })
      }
      // 锚点由开局（resetExamClock）/续档（restoreProgress）建立，这里只负责按秒复核
      const timerId = setInterval(() => {
        // 已用与剩余时长全部由墙钟推导：后台挂起导致 interval 不走字时，回前台首个 tick 即自动对齐
        this.resyncExamClock()

        // 超时交卷已触发（或题目仍未就绪时继续走字，等就绪后由 resyncExamClock 补触发）后停止计时
        if (this.timeoutSubmitTriggered) {
          timerId && clearInterval(timerId)
          examStore.setState({ timerId: null })
        }
      }, 1000);

      examStore.setState({ timerId })
    },
    // 销毁前清理（由顶层 beforeDestroy 调用）
    teardownQuestionState() {
      // 复位本实例打开过的全局弹窗可见性：这些标志存在 examStore，而 examStore.resetAll()
      // 全项目无人调用。交卷后不点结果弹窗直接返回，showResultModal 会一直残留 true，
      // 下一张卷进来就被 isModalOpen 判成“弹窗开着”而禁掉切题手势。
      // 这几个弹窗都是带遮罩的单操作入口（按钮回调先置 false 再跳转），
      // 栈里其他页面不会留着打开的弹窗，所以按“属主销毁即复位”处理是安全的
      examStore.setState({
        showResultModal: false,
        showConfirmModal: false,
        showAnswerCard: false,
        showModeSwitch: false
      })

      // 确认框的挂起 Promise 随实例作废；不调用 reject，避免销毁后再往全局 store 写值
      this.confirmModalResolve = null
      this.confirmModalReject = null

      // 清除计时器
      if (this.timerId) {
        clearInterval(this.timerId)
        examStore.setState({ timerId: null })
      }

      // 取消 store 订阅
      if (this.unsubscribe) {
        this.unsubscribe();
      }

      // 清理预加载状态
      this.clearPreloadState();

      // 清理防抖定时器
      this.clearDebounceTimers();

      // 清理缓存
      this.clearComponentCache();

      // 清理题目数据
      this.clearQuestionData();

      // 清理内存
      this.garbageCollect();
    },
    
    // 清理预加载状态
    clearPreloadState() {
      this.preloadState.isPreloading = false;
      this.preloadState.preloadQueue = [];
      this.preloadState.lastPreloadTime = 0;
    },
    
    // 清理防抖定时器
    clearDebounceTimers() {
      if (this.likeDebounceTimer) {
        clearTimeout(this.likeDebounceTimer);
        this.likeDebounceTimer = null;
      }
      if (this.shareDebounceTimer) {
        clearTimeout(this.shareDebounceTimer);
        this.shareDebounceTimer = null;
      }
    },
    
    // 清理组件缓存
    clearComponentCache() {
      // 清除本地缓存的题目数据
      try {
        const keys = uni.getStorageInfoSync().keys;
        keys.forEach(key => {
          if (key.startsWith('data_processor_')) {
            uni.removeStorageSync(key);
          }
        });
      } catch (error) {
        console.error('清除本地缓存失败:', error);
      }
    },
    
    // 清理题目数据
    clearQuestionData() {
      // 清除 store 中的题目列表
      examStore.setSwiperList([]);
      
      // 重置状态
      examStore.setState({
        swiperCurrentIndex: 0,
        answeredCount: 0,
        _cachedCurrentQuestion: null,
        _cachedQuestionIndex: -1
      });
    },
    
    // 内存垃圾回收
    garbageCollect() {
      // 强制垃圾回收（如果支持）
      if (typeof gc === 'function') {
        try {
          gc();
        } catch (error) {
          console.error('垃圾回收失败:', error);
        }
      }
      
      // 清理不需要的引用
      this.currentShareQuestion = null;
      this.savedProgress = null;
      this.isLiking = {};
    },
    
    // 定期清理内存
    scheduleMemoryCleanup() {
      // 每5分钟清理一次内存
      this.memoryCleanupTimer = setInterval(() => {
        this.clearComponentCache();
        this.garbageCollect();
      }, 5 * 60 * 1000);
    },    // 获取题目列表
    // 对外入口：同一块复用同一 Promise；不同块串行排队。
    // 旧实现用 isLoading 直接 return，会把并发请求静默丢弃，
    // 导致答题卡跨块跳转、快速连滑到未加载区时误判"加载失败"或永久停在加载态
    fetchQuestionList(chunkIndex = 0, chunkSize = 10) {
      if (!this._chunkInflight) this._chunkInflight = new Map();
      const key = chunkIndex + '_' + chunkSize;
      const existing = this._chunkInflight.get(key);
      if (existing) return existing;

      this._fetchQueue = (this._fetchQueue || Promise.resolve())
        .catch(() => {})
        .then(() => this._runFetchQuestionList(chunkIndex, chunkSize));
      this._chunkInflight.set(key, this._fetchQueue);
      const clear = () => this._chunkInflight.delete(key);
      this._fetchQueue.then(clear, clear);
      return this._fetchQueue;
    },

    async _runFetchQuestionList(chunkIndex, chunkSize) {
      try {
        // 设置加载状态
        this.isLoading = true
        if (chunkIndex === 0) {
          uni.showLoading({ title: '加载中...' })
        }
        
        
        let apiMethod = ''
        // 使用统一的参数构建方法
        let params = {
          // ✅ 修改：如果存在 simplifiedQuestionList，按指定索引范围获取题目UID
          ...(this.simplifiedQuestionList && this.simplifiedQuestionList.length > 0 && 
            chunkIndex !== undefined && chunkSize !== undefined) 
            ? {
                // 计算要获取的题目索引范围
                question_start_index: chunkIndex * chunkSize,
                question_end_index: Math.min((chunkIndex + 1) * chunkSize, this.simplifiedQuestionList.length),
                // 获取对应范围内的题目UID列表
                question_uids: this.simplifiedQuestionList
                  .slice(chunkIndex * chunkSize, Math.min((chunkIndex + 1) * chunkSize, this.simplifiedQuestionList.length))
                  .map(item => item.uid)
              }
            : this.buildApiParams(chunkIndex, chunkSize)
        }
        
        // ✅ 根据是否有 question_uids 参数决定使用哪个 API 方法
        if (params.question_uids && params.question_uids.length > 0) {
          apiMethod = 'apiQuestionOrderListByUids';
        } else {
          // 根据题目类型选择不同的API
          const questionType = this.questionType || this.questionParams.questionType
          switch (questionType) {
            // 模考试题
            case 'mock':
              apiMethod = 'apiMockExaminationList'
              break
            // 正式考试（在线考试）
            case 'examination':
              apiMethod = 'apiExaminationQuestionList'
              break
            default:
              // 其他的（收藏、错题、顺序、章节练习等）全部默认按顺序获取题目
              apiMethod = 'apiQuestionOrderList'
          }
        }

        const res = await this.$api[apiMethod](params)
        
        // 从 API 返回结果获取总题数，确保总是使用最新的总题数
        if (res && res.data && res.data.total) {
          if (this.totalQuestionCount !== res.data.total) {
            this.totalQuestionCount = res.data.total;
          } 
        }
        
        
        if (res && res.code === 1 && res.data) {
          // 确保传递给processQuestionList的是有效的数组
          let rawQuestionList = []
          if (Array.isArray(res.data.list)) {
            rawQuestionList = res.data.list
          } else if (Array.isArray(res.data)) {
            rawQuestionList = res.data
          } else {
            console.warn('API返回的数据不是数组:', res.data)
            rawQuestionList = []
          }
          
          // 使用initQuestionList方法处理原始题目数据
          const questionList = this.initQuestionList(rawQuestionList)

          // 只有当题目列表非空时才更新
          if (questionList.length > 0) {
            // 🔑 关键修复：标记该块为已加载
            this.loadedChunks.add(chunkIndex);
            
            // 🔑 关键修复：所有加载都使用相同的合并逻辑，保持索引一致
            const currentList = examStore.state.swiperList || []
            
            // 🔑 关键修复：直接使用所有新题目，在合并时替换占位符
            // 不再限制题目数量，因为我们要替换占位符而不是添加新题目
            const finalQuestionList = questionList
            
            if (finalQuestionList.length > 0) {
              
              // 🔑 关键修复：使用所有新题目（不去重），在合并时替换占位符
              if (this.simplifiedQuestionList && this.simplifiedQuestionList.length > 0) {
                // 步骤1：为每个新题目添加其在 simplifiedQuestionList 中的目标索引
                const questionsWithIndex = finalQuestionList.map(newQuestion => {
                  const targetIndex = this.simplifiedQuestionList.findIndex(item => item.uid === newQuestion.uid);
                  return {
                    question: newQuestion,
                    targetIndex: targetIndex
                  };
                });
                
                // 步骤2：按照 targetIndex 升序排序，确保顺序插入
                questionsWithIndex.sort((a, b) => a.targetIndex - b.targetIndex);
                
                // 步骤3：创建已有题目的 Map，便于快速查找
                const existingQuestionsMap = new Map();
                for (const question of currentList) {
                  if (question && question.uid) {
                    existingQuestionsMap.set(question.uid, question);
                  }
                }
                
                // 步骤4：按 simplifiedQuestionList 顺序重建列表
                const mergedList = [];
                let newQuestionsIndex = 0;
                
                for (let i = 0; i < this.simplifiedQuestionList.length; i++) {
                  const simplifiedQuestion = this.simplifiedQuestionList[i];
                  let added = false;
                  
                  // 检查该位置是否有新题目需要插入
                  while (newQuestionsIndex < questionsWithIndex.length && 
                         questionsWithIndex[newQuestionsIndex].targetIndex === i) {
                    mergedList.push(questionsWithIndex[newQuestionsIndex].question);
                    newQuestionsIndex++;
                    added = true;
                  }
                  
                  // 检查该位置是否已有题目（使用 Map 查找）
                  if (!added && existingQuestionsMap.has(simplifiedQuestion.uid)) {
                    mergedList.push(existingQuestionsMap.get(simplifiedQuestion.uid));
                    added = true;
                  }
                  
                  // 如果该位置没有题目，添加占位符（保持索引一致）
                  if (!added) {
                    mergedList.push({
                      uid: simplifiedQuestion.uid,
                      isPlaceholder: true,
                      question: null
                    });
                  }
                }
                
                // 步骤5：处理在 simplifiedQuestionList 中找不到的题目（追加到末尾）
                while (newQuestionsIndex < questionsWithIndex.length) {
                  if (questionsWithIndex[newQuestionsIndex].targetIndex === -1) {
                    mergedList.push(questionsWithIndex[newQuestionsIndex].question);
                  }
                  newQuestionsIndex++;
                }
                
                // 🔑 关键修复：在替换 swiperList 前，记录当前题目的 uid
                const currentQuestionUid = this.swiperList[this.swiperCurrentIndex]?.uid;
                
                
                examStore.setSwiperList(mergedList);
                
                // 🔑 关键修复：在替换 swiperList 后，重新定位当前题目的索引
                if (currentQuestionUid) {
                  const newIndex = mergedList.findIndex(item => item.uid === currentQuestionUid);
                  if (newIndex !== -1 && newIndex !== this.swiperCurrentIndex) {
                    // 数据合并引发的索引重定位属于程序化跳转，否则 swiper 的 change 会被误判为手势
                    this.programmaticJumpTo(newIndex);
                  }
                }
              } else {
                // 如果没有 simplifiedQuestionList，回退到原来的追加逻辑
                examStore.setSwiperList([...currentList, ...finalQuestionList]);
              }
            }
          }

          // 只有当题目列表非空时才计算已答题数量
          if (questionList.length > 0) {
            examStore.calculateAnsweredCount()
          }
          
          // 确保数据更新后触发重新渲染
          this.$nextTick(() => {

            if (chunkIndex === 0) {
              // 仅在当前索引无效时才归零：
              // 若在恢复进度/用户已滑动后无条件 setCurrentIndex(0)，会把 swiper 强行拉回第一题，
              // 与用户手势或已恢复的进度冲突，表现为"自动来回切换"
              const cur = examStore.state.swiperCurrentIndex;
              const listLen = examStore.state.swiperList.length;
              if (!(cur >= 0 && cur < listLen)) {
                examStore.setCurrentIndex(0);
              }
              // 清除缓存并强制重新计算 currentQuestion
              examStore.clearComputedCache();
              this.fixDataSync();
            }
            
            // 预加载下一块题目：当返回的数据长度大于0时就预加载
            // 避免API返回空数据时的无限循环，但要确保加载完所有题目
            // 当chunkIndex为0时，不要预加载下一块题目，因为smartPreload方法会在1秒后执行，会根据当前进度进行预加载
            if (questionList.length > 0 && chunkIndex !== 0) {
              // 检查是否还有未加载的题目
              const currentListLength = examStore.state.swiperList.length
              const hasMoreQuestions = !this.totalQuestionCount || currentListLength < this.totalQuestionCount
              
              if (hasMoreQuestions) {
                this.preloadNextChunk(chunkIndex + 1, chunkSize)
              }
            }
            
            // 移除自动加载剩余题块的逻辑，避免连锁预加载
            // 预加载应该由smartPreload方法根据用户行为触发，而不是自动批量加载
          })
        } else {
          console.warn('API返回失败:', {
            code: res?.code,
            msg: res?.msg
          });
          this.$func.showToast(res.msg || '获取题目失败')
        }
      } catch (error) {
        console.error('题目加载异常:', error);
        if (!this.$func.isRequestError(error)) {
          this.$func.showToast('加载失败，请重试')
        }
      } finally {
        this.isLoading = false
        if (chunkIndex === 0) {
          uni.hideLoading()
        }
      }
    },
    
    // 预加载下一块题目
    preloadNextChunk(chunkIndex, chunkSize) {
      if (!this.preloadConfig.enabled) return
      
      // 检查预加载间隔
      const now = Date.now()
      if (now - this.preloadState.lastPreloadTime < this.preloadConfig.minPreloadTime) {
        return
      }
      
      // 检查是否正在预加载
      if (this.preloadState.isPreloading) {
        // 添加到预加载队列，避免重复添加
        if (!this.preloadState.preloadQueue.includes(chunkIndex)) {
          this.preloadState.preloadQueue.push(chunkIndex)
        }
        return
      }
      
      // 检查是否已经在预加载队列中
      if (this.preloadState.preloadQueue.includes(chunkIndex)) {
        return
      }
      
      // 检查目标块的所有题目是否都已经在 swiperList 中（且不是占位符）
      const chunkStartNum = chunkIndex * chunkSize;
      const chunkEndNum = Math.min(chunkStartNum + chunkSize, this.simplifiedQuestionList.length);
      let loadedCount = 0;
      for (let i = chunkStartNum; i < chunkEndNum; i++) {
        const uid = this.simplifiedQuestionList[i]?.uid;
        // 🔑 关键修复：只统计非占位符的题目
        const item = this.swiperList.find(item => item.uid === uid);
        if (uid && item && !item.isPlaceholder) {
          loadedCount++;
        }
      }
      if (loadedCount === chunkEndNum - chunkStartNum) {
        return;
      }
      
      // 检查是否超过总题数
      const expectedStartIndex = chunkIndex * chunkSize;
      if (this.totalQuestionCount > 0 && expectedStartIndex >= this.totalQuestionCount) {
        return
      }
      
      // 执行预加载
      this.executePreload(chunkIndex, chunkSize)
    },
    
    // 预加载上一个题块
    preloadPreviousChunk(chunkIndex, chunkSize) {
      if (!this.preloadConfig.enabled) return
      
      // 检查预加载间隔
      const now = Date.now()
      if (now - this.preloadState.lastPreloadTime < this.preloadConfig.minPreloadTime) {
        return
      }
      
      // 检查是否正在预加载
      if (this.preloadState.isPreloading) {
        // 添加到预加载队列，避免重复添加
        if (!this.preloadState.preloadQueue.includes(chunkIndex)) {
          this.preloadState.preloadQueue.push(chunkIndex)
        }
        return
      }
      
      // 检查是否已经在预加载队列中
      if (this.preloadState.preloadQueue.includes(chunkIndex)) {
        return
      }
      
      // 检查是否是第一块，第一块不需要加载上一个块
      if (chunkIndex < 0) {
        return
      }
      
      // 🔑 关键修复：检查目标块的所有题目是否都已经在 swiperList 中且不是占位符
      const chunkStartNum = chunkIndex * chunkSize;
      const chunkEndNum = Math.min(chunkStartNum + chunkSize, this.simplifiedQuestionList.length);
      let loadedCount = 0;
      for (let i = chunkStartNum; i < chunkEndNum; i++) {
        const uid = this.simplifiedQuestionList[i]?.uid;
        // 🔑 关键修复：只统计非占位符的题目
        const item = this.swiperList.find(item => item.uid === uid);
        if (uid && item && !item.isPlaceholder) {
          loadedCount++;
        }
      }
      if (loadedCount === chunkEndNum - chunkStartNum) {
        return;
      }
      
      // 检查是否超过总题数
      const expectedStartIndex = chunkIndex * chunkSize;
      if (this.totalQuestionCount > 0 && expectedStartIndex >= this.totalQuestionCount) {
        return
      }
      
      // 执行预加载
      this.executePreload(chunkIndex, chunkSize)
    },
    
    // 执行预加载
    async executePreload(chunkIndex, chunkSize) {
      try {
        // 检查是否已经加载过该块
        const currentListLength = this.swiperList.length
        
        // 检查是否超过总题数
        if (this.totalQuestionCount > 0 && chunkIndex * chunkSize >= this.totalQuestionCount) {
          // 处理队列中的下一个任务
          this.processPreloadQueue(chunkSize)
          return
        }
        
        // 当currentListLength为0时，只有当chunkIndex为0时才预加载（第一次加载）
        // 避免刚进入页面时重复加载
        if (currentListLength === 0) {
          if (chunkIndex !== 0) {
            // 处理队列中的下一个任务
            this.processPreloadQueue(chunkSize)
            return
          }
        } else if (chunkIndex * chunkSize < currentListLength) {
          // 检查该块是否都是非占位符
          const chunkStart = chunkIndex * chunkSize;
          const chunkEnd = Math.min(chunkStart + chunkSize, this.swiperList.length);
          let hasPlaceholder = false;
          for (let i = chunkStart; i < chunkEnd; i++) {
            if (this.swiperList[i]?.isPlaceholder) {
              hasPlaceholder = true;
              break;
            }
          }
          if (!hasPlaceholder) {
            // 该块已加载且没有占位符，跳过
            this.processPreloadQueue(chunkSize)
            return
          }
          // 有占位符，继续加载
        }
        
        this.preloadState.isPreloading = true
        this.preloadState.lastPreloadTime = Date.now()
        
        await this.fetchQuestionList(chunkIndex, chunkSize)
        
        // 预加载完成后，处理队列中的下一个任务
        this.processPreloadQueue(chunkSize)
      } catch (error) {
        console.error('预加载题目失败:', error)
        // 即使失败也处理队列中的下一个任务
        this.processPreloadQueue(chunkSize)
      } finally {
        this.preloadState.isPreloading = false
      }
    },
    
    // 处理预加载队列
    processPreloadQueue(chunkSize) {
      if (this.preloadState.preloadQueue.length > 0) {
        const nextChunkIndex = this.preloadState.preloadQueue.shift()
        this.executePreload(nextChunkIndex, chunkSize)
      }
    },
    
    // 智能预加载 - 基于用户浏览速度
    smartPreload(currentIndex) {
      if (!this.preloadConfig.enabled) return
      
      // 计算需要预加载的块索引
      const chunkSize = this.preloadConfig.chunkSize
      const currentChunkIndex = Math.floor(currentIndex / chunkSize)
      const preloadDistance = this.calculatePreloadDistance()
      
      // 只有当currentIndex接近当前块末尾时，才预加载下一块
      // 避免在块开始位置就预加载，导致重复请求
      // 优化触发条件：只有当距离块末尾不足1题时才预加载，减少重复请求
      const distanceToChunkEnd = (currentChunkIndex + 1) * chunkSize - currentIndex
      
      // 检查是否已经为当前块预加载过
      if (!this.preloadState.preloadedChunks) {
        this.preloadState.preloadedChunks = new Set()
      }
      
      // 增强边界检查：确保不会预加载不存在的块
      if (!this.swiperList || this.swiperList.length === 0) {
        return;
      }
      
      // 🔑 修复：根据总题数计算总块数，而不是根据当前已加载的题目数
      const totalChunks = Math.ceil(this.totalQuestionCount  / chunkSize);
      
      // 当距离块末尾不足2题时触发预加载（第9题时开始加载），提升用户体验
      if (distanceToChunkEnd <= 2 && !this.preloadState.preloadedChunks.has(currentChunkIndex) && currentChunkIndex < totalChunks - 1) {
        // 标记当前块为已预加载
        this.preloadState.preloadedChunks.add(currentChunkIndex)
        
        // 预加载当前块后面的几个块
        // 只预加载下一块，避免过度预加载
        const chunkIndex = currentChunkIndex + 1
        if (chunkIndex < totalChunks) {
          this.preloadNextChunk(chunkIndex, chunkSize)
        }
      }
      
      // 计算距离块开始位置的距离，用于预加载上一个题块
      const distanceToChunkStart = currentIndex - currentChunkIndex * chunkSize
      
      
      // 🔑 关键修复：当距离块开始位置不足2题时触发预加载（第1题时开始加载），提升用户体验
      // 并且确保当前块不是第一块，且未预加载过
      if (distanceToChunkStart <= 2 && !this.preloadState.preloadedChunks.has(currentChunkIndex) && currentChunkIndex > 0) {
        // 标记当前块为已预加载（上一块）
        this.preloadState.preloadedChunks.add(currentChunkIndex)
        
        // 预加载上一个块
        const chunkIndex = currentChunkIndex - 1
        if (chunkIndex >= 0) {
          this.preloadPreviousChunk(chunkIndex, chunkSize)
        }
      }
    },
    
    // 计算预加载距离 - 基于用户浏览速度
    calculatePreloadDistance() {
      // 根据用户浏览速度调整预加载距离
      const baseDistance = this.preloadConfig.preloadDistance
      // 修复：限制速度因子，避免过度预加载
      const speedFactor = Math.min(this.preloadState.userSpeed * 1, 1) // 速度因子最大为1
      return Math.max(baseDistance, Math.round(baseDistance + speedFactor))
    },
    
    // 更新用户浏览速度
    updateUserSpeed(startIndex, endIndex, timeSpent) {
      if (timeSpent === 0) return
      
      const distance = Math.abs(endIndex - startIndex)
      const speed = distance / (timeSpent / 1000) // 题目/秒
      
      // 平滑更新速度
      this.preloadState.userSpeed = (this.preloadState.userSpeed * 0.7) + (speed * 0.3)
    },
    
    // 空闲时间预加载
    scheduleIdlePreload() {
      if (!this.preloadConfig.enabled) return
      
      // 使用 requestIdleCallback 或 setTimeout 模拟
      const idleCallback = typeof requestIdleCallback === 'function' ? requestIdleCallback : setTimeout
      
      idleCallback(() => {
        // 🔑 关键修复：使用 displayQuestionIndex 而不是 swiperCurrentIndex 来触发预加载
        this.smartPreload(this.displayQuestionIndex)
      }, 0)
    },
    
    // 初始化题目列表
    initQuestionList(list) {
      
      return list.map((item, index) => {
        // 确保题目有uid字段
        if (!item.uid) {
          item.uid = `question_${index}_${Date.now()}`
        }
        
        // 解析option字段（如果是JSON字符串）
        if (typeof item.option === 'string') {
          try {
            item.option = JSON.parse(item.option);
          } catch (e) {
            console.warn('[题目初始化] 解析option字段失败:', item.uid, item.option);
            item.option = [];
          }
        }
        
        // 确保option是数组
        if (!Array.isArray(item.option)) {
          item.option = [];
        }
        
        // 确保每个选项都有必要的字段
        item.option = item.option.map((opt, idx) => ({
          check: opt.check || String.fromCharCode(65 + idx),
          title: opt.title || '',
          is_selected: false,
          status: 'default',
          ...opt,
          // 放在展开之后，避免把历史混用的 "1"/1/true/"" 原样带回本地模型
          is_check: ExamDataAdapter.isOptionCorrect(opt.is_check) ? '1' : '0'
        }));
        
        // 初始化题目状态
        item.is_selected = false
        item.is_submitted = false // 所有模式下都初始化为未提交，背题模式下也需要用户手动提交
        item.is_correct = undefined
        item.is_like = item.is_like || false
        item.is_collection = item.is_collection || false
        item.like_count = item.like_count || 0
        item.collect_count = item.collect_count || 0
        
        // 处理用户答案：从questionParams中获取userAnswers并应用到题目
        let userAnswerArray = [];
        if (this.questionParams && this.questionParams.userAnswers) {
          // 将item.uid转换为字符串格式，确保与userAnswers中的key匹配
          const questionUidStr = String(item.uid);
          if (this.questionParams.userAnswers[questionUidStr]) {
            let userAnswer = this.questionParams.userAnswers[questionUidStr];
            // 确保userAnswer是数组格式
            const rawUserAnswerArray = Array.isArray(userAnswer) ? userAnswer : [userAnswer];
            
            // 初始化最终用户答案数组
            userAnswerArray = [];
            
            // 处理每个用户答案，支持字符串化的JSON格式
            rawUserAnswerArray.forEach(rawAnswer => {
              if (typeof rawAnswer === 'string') {
                // 尝试解析JSON格式的用户答案，支持双字符串化的情况
                let parsedAnswer = rawAnswer;
                let parseAttempts = 0;
                const maxParseAttempts = 2;
                
                // 尝试解析最多2次，处理双字符串化的情况
                while (typeof parsedAnswer === 'string' && parseAttempts < maxParseAttempts) {
                  try {
                    parsedAnswer = JSON.parse(parsedAnswer);
                    parseAttempts++;
                  } catch (e) {
                    break;
                  }
                }
                
                // 处理解析结果
                if (Array.isArray(parsedAnswer)) {
                  // 解析后是数组，合并到最终数组
                  userAnswerArray = userAnswerArray.concat(parsedAnswer);
                } else {
                  // 其他类型，直接添加到最终数组
                  userAnswerArray.push(String(parsedAnswer));
                }
              } else {
                // 非字符串类型，直接添加到最终数组
                userAnswerArray.push(String(rawAnswer));
              }
            });
            
            // 处理字符串格式的答案列表：如 "C, D, E" -> ["C", "D", "E"]
            if (userAnswerArray.length === 1 && typeof userAnswerArray[0] === 'string') {
              const answerStr = userAnswerArray[0];
              
              // 优先处理JSON数组格式，如 "["D"]" -> ["D"]
              if (answerStr.startsWith('[') && answerStr.endsWith(']')) {
                try {
                  const parsed = JSON.parse(answerStr);
                  if (Array.isArray(parsed)) {
                    userAnswerArray = parsed;
                  }
                } catch (e) {
                  // 解析失败，继续处理其他情况
                }
              } 
              // 处理逗号分隔的答案列表
              else if (answerStr.includes(',') || answerStr.includes('，') || answerStr.includes('、')) {
                // 支持多种分隔符
                userAnswerArray = answerStr.split(/[,，、]/)
                  .map(ans => ans.trim())
                  .filter(ans => ans !== '');
              }
            }
          }
        }
        
        // 解析正确答案并设置选项的is_correct字段
        if (item.answer && item.option && Array.isArray(item.option)) {
          let correctAnswers = [];
          
          // 处理不同格式的正确答案
          if (Array.isArray(item.answer)) {
            // 直接使用数组格式答案
            correctAnswers = item.answer;
          } else if (typeof item.answer === 'string') {
            const answerStr = item.answer.trim();
            
            if (answerStr.startsWith('[') && answerStr.endsWith(']')) {
              // 处理JSON数组格式，如 '["D","E","C"]' -> ["D","E","C"]
              try {
                correctAnswers = JSON.parse(answerStr);
              } catch (e) {
                // 解析失败，尝试按分隔符分割
                correctAnswers = answerStr
                  .slice(1, -1)
                  .replace(/["']/g, '')
                  .split(/[,，、]/)
                  .map(ans => ans.trim())
                  .filter(ans => ans !== '');
              }
            } else {
              // 处理字符串格式，如 'D,E,C' 或 'D、E、C'
              correctAnswers = answerStr
                .split(/[,，、]/)
                .map(ans => ans.trim())
                .filter(ans => ans !== '');
            }
          }
          
          // 确保correctAnswers是数组
          correctAnswers = Array.isArray(correctAnswers) ? correctAnswers : [correctAnswers];
          
          // 标准化正确答案：去除空格，转换为大写
          const normalizedCorrectAnswers = correctAnswers
            .map(ans => String(ans).trim().toUpperCase())
            .filter(ans => ans !== '');
          
          // 设置选项的is_correct字段
          item.option.forEach(opt => {
            if (opt && opt.check) {
              const normalizedCheck = String(opt.check).trim().toUpperCase();
              opt.is_correct = normalizedCorrectAnswers.includes(normalizedCheck);
            }
          });
        }
        
        // 根据题型设置正确的user_answer格式
        // 单选题(1)和判断题(3)：字符串格式
        // 多选题(2)：数组格式
        // 问答题(4,5)和案例题(6)：字符串格式
        if (item.exam_type === 1 || item.exam_type === 3) {
          // 单选题和判断题，使用字符串格式
          // 如果userAnswerArray是数组且有多个元素，取第一个；否则转换为字符串
          const finalAnswer = userAnswerArray.length > 0 ? String(userAnswerArray[0]) : '';
          // 清理字符串，去除可能的括号和引号
          const cleanedAnswer = finalAnswer.replace(/[\[\]"]/g, '').trim();
          item.user_answer = cleanedAnswer || undefined;
        } else if (item.exam_type === 2) {
          // 多选题，使用数组格式
          // 清理数组元素，去除可能的括号和引号
          const cleanedArray = userAnswerArray.map(ans => String(ans).replace(/[\[\]"]/g, '').trim()).filter(item => item !== '');
          item.user_answer = cleanedArray.length > 0 ? cleanedArray : undefined;
        } else {
          // 其他题型（问答题、案例题等），使用字符串格式
          // 清理字符串，去除可能的括号和引号
          const finalAnswer = userAnswerArray.length > 0 ? userAnswerArray.join(',').replace(/[\[\]"]/g, '') : '';
          const cleanedAnswer = finalAnswer.replace(/\s*/g, '').replace(/[，、]/g, ',').trim();
          item.user_answer = cleanedAnswer || undefined;
        }
        
        // 检查是否是案例题（exam_type=6），如果是，为子试题应用用户答案
        if (item.exam_type === 6 && item.option && Array.isArray(item.option)) {
          // 遍历案例题的子试题
          item.option.forEach(subQuestion => {
            if (subQuestion.uid) {
              const subUidStr = String(subQuestion.uid);
              if (this.questionParams.userAnswers[subUidStr]) {
                let subUserAnswer = this.questionParams.userAnswers[subUidStr];
                // 确保子试题的user_answer始终是数组格式
                const rawSubAnswerArray = Array.isArray(subUserAnswer) ? subUserAnswer : [subUserAnswer];
                
                // 处理每个子答案，支持字符串化的JSON格式和逗号分隔格式
                let finalSubAnswerArray = [];
                rawSubAnswerArray.forEach(rawSubAnswer => {
                  if (typeof rawSubAnswer === 'string') {
                    // 处理字符串格式的答案列表：如 "C, D, E" -> ["C", "D", "E"]
                    if (rawSubAnswer.includes(',') || rawSubAnswer.includes('，') || rawSubAnswer.includes('、')) {
                      // 支持多种分隔符
                      const splitAnswers = rawSubAnswer.split(/[,，、]/)
                        .map(ans => ans.trim())
                        .filter(ans => ans !== '');
                      finalSubAnswerArray = finalSubAnswerArray.concat(splitAnswers);
                    } else {
                      finalSubAnswerArray.push(rawSubAnswer);
                    }
                  } else {
                    finalSubAnswerArray.push(String(rawSubAnswer));
                  }
                });
                
                subQuestion.user_answer = finalSubAnswerArray;
              }
              
              // 解析案例题子试题的正确答案，支持字符串化的JSON数组格式
              let subCorrectAnswerArray = [];
              if (Array.isArray(subQuestion.answer)) {
                subCorrectAnswerArray = subQuestion.answer;
              } else if (typeof subQuestion.answer === 'string') {
                // 尝试解析JSON格式的答案，支持双字符串化的JSON（如："["D"]" 或 ""["D"]""）
                let parsedAnswer = subQuestion.answer;
                let parseAttempts = 0;
                const maxParseAttempts = 2;
                
                // 尝试解析最多2次，处理双字符串化的情况
                while (typeof parsedAnswer === 'string' && parseAttempts < maxParseAttempts) {
                  try {
                    parsedAnswer = JSON.parse(parsedAnswer);
                    parseAttempts++;
                  } catch (e) {
                    break;
                  }
                }
                
                // 处理解析结果
                if (Array.isArray(parsedAnswer)) {
                  subCorrectAnswerArray = parsedAnswer;
                } else if (typeof parsedAnswer === 'string') {
                  // 解析后是单个字符串，如 "D"，转换为数组
                  subCorrectAnswerArray = [parsedAnswer];
                } else {
                  // 其他类型，直接转换为数组
                  subCorrectAnswerArray = [String(parsedAnswer)];
                }
                
                // 最后的处理：如果解析结果还是字符串且包含逗号或顿号，尝试分割
                if (typeof subCorrectAnswerArray[0] === 'string' && 
                    (subCorrectAnswerArray[0].includes(',') || subCorrectAnswerArray[0].includes('、'))) {
                  // 支持多种分隔符：逗号、顿号、空格
                  subCorrectAnswerArray = subCorrectAnswerArray[0].split(/[,，、]/).map(ans => ans.trim());
                }
                } else {
                  // 其他类型，直接转换为数组
                  subCorrectAnswerArray = [String(subQuestion.answer)];
                }
                






                  
              }
            });
          }
        // 初始化选项状态
        if (item.option && Array.isArray(item.option)) {
          // 解析正确答案 - 支持字符串化的JSON数组格式
          let correctAnswerArray = [];
          if (Array.isArray(item.answer)) {
            correctAnswerArray = item.answer;
          } else if (typeof item.answer === 'string') {
            // 尝试解析JSON格式的答案，支持双字符串化的JSON（如："["D"]" 或 ""["D"]""）
            let parsedAnswer = item.answer;
            let parseAttempts = 0;
            const maxParseAttempts = 2;
            
            // 尝试解析最多2次，处理双字符串化的情况
            while (typeof parsedAnswer === 'string' && parseAttempts < maxParseAttempts) {
              try {
                parsedAnswer = JSON.parse(parsedAnswer);
                parseAttempts++;
              } catch (e) {
                break;
              }
            }
            
            // 处理解析结果
            if (Array.isArray(parsedAnswer)) {
              correctAnswerArray = parsedAnswer;
            } else if (typeof parsedAnswer === 'string') {
              // 解析后是单个字符串，如 "D"，转换为数组
              correctAnswerArray = [parsedAnswer];
            } else {
              // 其他类型，直接转换为数组
              correctAnswerArray = [String(parsedAnswer)];
            }
            
            // 最后的处理：如果解析结果还是字符串且包含逗号，尝试分割
            if (typeof correctAnswerArray[0] === 'string' && correctAnswerArray[0].includes(',')) {
              correctAnswerArray = correctAnswerArray[0].split(',').map(ans => ans.trim());
            } else if (typeof correctAnswerArray[0] === 'string' && correctAnswerArray[0].includes('、')) {
              // 处理中文顿号分隔的情况
              correctAnswerArray = correctAnswerArray[0].split('、').map(ans => ans.trim());
            }
          } else {
            // 其他类型，直接转换为数组
            correctAnswerArray = [String(item.answer)];
          }
          





            
          
          item.option.forEach(opt => {
            // 初始化状态
            opt.is_user_correct = false
            opt.is_user_wrong = false
            // 保留之前设置的is_correct值，不覆盖
            opt.is_selected = false
            
            // 标记正确答案，支持模糊比较
            for (const correctAnswer of correctAnswerArray) {
              // 标准化正确答案和选项值：去除首尾空格，转换为小写
              const normalizedCorrectAnswer = String(correctAnswer).trim().toLowerCase();
              const normalizedOptCheck = String(opt.check).trim().toLowerCase();
              
              // 模糊比较：包含即正确
              if (normalizedCorrectAnswer.includes(normalizedOptCheck) || normalizedOptCheck.includes(normalizedCorrectAnswer)) {
                opt.is_correct = true;
                break; // 找到匹配的正确答案，跳出循环
              }
            }
            
            // 应用用户答案到选项状态
            if (userAnswerArray.length > 0) {
              // 遍历用户答案数组
              userAnswerArray.forEach(userAnswer => {
                // 处理用户答案可能是字符串的情况
                const userAnswers = typeof userAnswer === 'string' ? userAnswer.split(/[,，、]/) : [userAnswer];
                
                // 遍历分割后的用户答案
                userAnswers.forEach(ans => {
                  // 标准化用户答案和选项值：去除首尾空格，转换为小写
                  const normalizedAns = String(ans).trim().toLowerCase();
                  const normalizedOptCheck = String(opt.check).trim().toLowerCase();
                  
                  // 模糊比较：包含即正确
                  if (normalizedAns.includes(normalizedOptCheck) || normalizedOptCheck.includes(normalizedAns)) {
                    opt.is_selected = true
                    // 判断用户选择是否正确
                    if (opt.is_correct) {
                      opt.is_user_correct = true
                    } else {
                      opt.is_user_wrong = true
                    }
                  }
                });
              });
            }
          })
          
          // 添加题目整体正确性判断逻辑
          if (item.exam_type === 2) {
            // 多选题：使用排序后比较的方式判断正确性
            const userSelected = item.option
              .filter(opt => opt.is_selected)
              .map(opt => String(opt.check).trim().toUpperCase())
              .filter(Boolean)
              .sort();
            
            const correctAnswers = item.option
              .filter(opt => opt.is_correct)
              .map(opt => String(opt.check).trim().toUpperCase())
              .filter(Boolean)
              .sort();
            
            // 比较排序后的数组是否完全一致
            item.is_correct = JSON.stringify(userSelected) === JSON.stringify(correctAnswers);
          } else if (item.exam_type === 1 || item.exam_type === 3) {
            // 单选题和判断题：只有一个正确选项，只要用户选择了正确选项就正确
            const userSelectedCorrect = item.option.some(opt => opt.is_selected && opt.is_correct);
            const userSelectedWrong = item.option.some(opt => opt.is_selected && !opt.is_correct);
            
            item.is_correct = userSelectedCorrect && !userSelectedWrong;
          }
        }
        
        // 背题模式：设置默认值确保组件完整显示
        if (this.currentMode === 'reviewOnly') {
          this.markCorrectAnswers(item)
          // 背题模式下，强制设置is_correct为true，确保答案显示正确
          item.is_correct = true
          // 背题模式已直接展示答案，提交时按“已看答案”处理
          item.answerRevealed = true
          // 注意：背题模式下不要设置is_submitted = true，否则提交按钮会被隐藏
          // item.is_submitted = true // 移除这行代码，确保提交按钮能正常显示和响应
        }
        
        return item;
      });
    },
    
    // 标记正确答案（背题模式）
    markCorrectAnswers(question) {
      // 添加对question参数的检查，避免TypeError
      if (!question || !question.answer) return;
      
      // 优先保留用户答案，只有在没有用户答案时才使用正确答案
      if (!question.user_answer || question.user_answer.length === 0) {
        // 将正确答案赋值给user_answer
        if (question.answer) {
          // 确保user_answer始终是数组格式，与后端期望一致
          question.user_answer = Array.isArray(question.answer) 
            ? question.answer 
            : [question.answer]
        }
      }
      
      // 标记正确选项（仅适用于有选项的题型）
      if (question.option && Array.isArray(question.option)) {
        // 解析正确答案，支持双字符串化的JSON数组格式
        let correctAnswerArray = [];
        if (Array.isArray(question.answer)) {
          correctAnswerArray = question.answer;
        } else if (typeof question.answer === 'string') {
          // 尝试解析JSON格式的答案，支持双字符串化的JSON（如："["D"]" 或 ""["D"]""）
          let parsedAnswer = question.answer;
          let parseAttempts = 0;
          const maxParseAttempts = 2;
          
          // 尝试解析最多2次，处理双字符串化的情况
          while (typeof parsedAnswer === 'string' && parseAttempts < maxParseAttempts) {
            try {
              parsedAnswer = JSON.parse(parsedAnswer);
              parseAttempts++;
            } catch (e) {
              break;
            }
          }
          
          // 处理解析结果
          if (Array.isArray(parsedAnswer)) {
            correctAnswerArray = parsedAnswer;
          } else if (typeof parsedAnswer === 'string') {
            // 解析后是单个字符串，如 "D"，转换为数组
            correctAnswerArray = [parsedAnswer];
          } else {
            // 其他类型，直接转换为数组
            correctAnswerArray = [String(parsedAnswer)];
          }
          
          // 最后的处理：如果解析结果还是字符串且包含逗号或顿号，尝试分割
          if (typeof correctAnswerArray[0] === 'string') {
            const answerStr = correctAnswerArray[0];
            if (answerStr.includes(',') || answerStr.includes('，') || answerStr.includes('、')) {
              correctAnswerArray = answerStr.split(/[,，、]/).map(ans => ans.trim());
            }
          }
        } else {
          // 其他类型，直接转换为数组
          correctAnswerArray = [String(question.answer)];
        }
        
        question.option.forEach(opt => {
          // 先重置选项状态
          opt.is_correct = false;
          opt.is_selected = false;
          
          // 遍历用户答案，标记用户选择的选项
          if (question.user_answer) {
            const userAnswers = Array.isArray(question.user_answer) ? question.user_answer : [question.user_answer];
            for (const userAnswer of userAnswers) {
              // 标准化用户答案和选项值：去除首尾空格，转换为小写
              const normalizedUserAnswer = String(userAnswer).trim().toLowerCase();
              const normalizedOptCheck = String(opt.check).trim().toLowerCase();
              
              // 模糊比较：包含即选中
              if (normalizedUserAnswer.includes(normalizedOptCheck) || normalizedOptCheck.includes(normalizedUserAnswer)) {
                opt.is_selected = true;
                break;
              }
            }
          }
          
          // 遍历正确答案数组，标记正确选项
          for (const correctAnswer of correctAnswerArray) {
            // 标准化正确答案和选项值：去除首尾空格，转换为小写
            const normalizedCorrectAnswer = String(correctAnswer).trim().toLowerCase();
            const normalizedOptCheck = String(opt.check).trim().toLowerCase();
            
            // 模糊比较：包含即正确
            if (normalizedCorrectAnswer.includes(normalizedOptCheck) || normalizedOptCheck.includes(normalizedCorrectAnswer)) {
              opt.is_correct = true;
              break; // 找到匹配的正确答案，跳出循环
            }
          }
        });
        
        // 计算题目整体的is_correct值
        if (question.exam_type === 2) {
          // 多选题：使用排序后比较的方式判断正确性
          const userSelected = question.option
            .filter(opt => opt.is_selected)
            .map(opt => String(opt.check).trim().toUpperCase())
            .filter(Boolean)
            .sort();
          
          const correctAnswers = question.option
            .filter(opt => opt.is_correct)
            .map(opt => String(opt.check).trim().toUpperCase())
            .filter(Boolean)
            .sort();
          
          // 比较排序后的数组是否完全一致
          question.is_correct = JSON.stringify(userSelected) === JSON.stringify(correctAnswers);
        } else if (question.exam_type === 1 || question.exam_type === 3) {
          // 单选题和判断题：只有一个正确选项，只要用户选择了正确选项就正确
          const userSelectedCorrect = question.option.some(opt => opt.is_selected && opt.is_correct);
          const userSelectedWrong = question.option.some(opt => opt.is_selected && !opt.is_correct);
          
          question.is_correct = userSelectedCorrect && !userSelectedWrong;
        }
      }
    },
    
    // 计算已答题数量
    calculateAnsweredCount() {
      examStore.calculateAnsweredCount()
    },
    
    // 只渲染当前题及前后 2 题的重内容（O(1) 重 DOM），其余走轻量占位
    // 阈值 2 = 快速连滑时给渲染管线留 1 题缓冲，避免撞空白
    shouldRenderQuestion(idx) {
      // 手势进行中：冻结窗口到 "起点 ± 2"，不让 DOM 被销毁
      // 否则快速右滑时 item 0 从窗口内被踢掉 → 空壳高度坍缩 → swiper 回弹
      const center = this._swipeActive ? this._swipeStartIdx : this.swiperCurrentIndex;
      return Math.abs(idx - center) <= 2;
    },

    // 手势开始：冻结渲染窗口到当前中心，避免滑动中 v-if 销毁 swiper-item 内部 DOM
    handleSwiperStart() {
      this._swipeActive = true;
      this._swipeStartIdx = this.swiperCurrentIndex;
    },
    // 手势结束：给 300ms 延迟再解冻——覆盖微信 swiper change 的异步触发 + 动画收尾
    // 如果立即解冻，change 触发后 swiperCurrentIndex 更新，窗口立刻变，DOM 还是会在动画过程中被销毁
    handleSwiperEnd() {
      setTimeout(() => { this._swipeActive = false; }, 300);
    },
    
    // swiper 滑动结束处理
    handleSwiperChange(e) {
      const landedIdx = e.detail.current;

      // 程序化跳转期间到达的 change
      if (this.isProgrammaticJump) {
        if (landedIdx === this.programmaticTarget || landedIdx === this.swiperCurrentIndex) {
          // 跳转成功落地（或 :current 已生效、target 被后续跳转覆盖）→ 清标志
          this.isProgrammaticJump = false;
          this.programmaticTarget = null;
          if (this._jumpGuardTimer) {
            clearTimeout(this._jumpGuardTimer);
            this._jumpGuardTimer = null;
          }
        } else {
          // 落地位置既不是目标也不是 :current → 用户在跳转期间主动滑动。
          // 必须采纳用户手势，否则 :current 会把 swiper 拉回，形成来回弹跳
          if (this._jumpGuardTimer) {
            clearTimeout(this._jumpGuardTimer);
            this._jumpGuardTimer = null;
          }
          this.isProgrammaticJump = false;
          this.programmaticTarget = null;
          this.triggerAutoSave();
          this.swiperCurrentIndex = landedIdx;
          this.forceShowAnswer = false;
          this.smartPreload(landedIdx);
          // 落地点若是未加载的占位符，即时拉取该块，避免卡在加载态
          this.loadCurrentQuestionIfNeeded(landedIdx);
        }
        return;
      }

      if (landedIdx === this.swiperCurrentIndex) return;
      this.triggerAutoSave();
      // setter 写入 Vue.observable store，响应式链路自动重渲染受影响的 v-if，无需 $forceUpdate
      this.swiperCurrentIndex = landedIdx;
      this.forceShowAnswer = false;
      this.smartPreload(landedIdx);
      this.loadCurrentQuestionIfNeeded(landedIdx);
    },

    // 程序化跳转统一入口：记录目标索引，等 swiper 的 change 命中它才算完成
    // 相比裸布尔标志，目标索引是自愈的——残留旧目标会被下一次跳转覆盖，
    // 且配合超时兜底与"采纳用户手势"分支，不会吞掉真实滑动（"来回弹跳"的根因）
    programmaticJumpTo(index) {
      this.isProgrammaticJump = true;
      this.programmaticTarget = index;
      this.swiperCurrentIndex = index;
      // 跳转目标若是占位符，即时拉取该块（幂等：内部已判 isPlaceholder / loadedChunks / isLoading）
      this.loadCurrentQuestionIfNeeded(index);
      // 兜底：uni-app swiper 程序化改 :current 在部分平台不触发 change 事件，
      // 若超时仍未命中，强制清除标志，避免永久卡死吞掉后续真实手势
      if (this._jumpGuardTimer) clearTimeout(this._jumpGuardTimer);
      this._jumpGuardTimer = setTimeout(() => {
        this.isProgrammaticJump = false;
        this.programmaticTarget = null;
        this._jumpGuardTimer = null;
      }, 400);
    },
    
    // 选项选择事件
    handleOptionSelected(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        this.$forceUpdate();
        // 选完即存，杀进程不再丢当前题
        this.triggerAutoSave();
      }
    },
    
    // 答案显示事件统一处理
    handleAnswerShown(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        // 强制更新组件状态，确保参考答案、解析、笔记等内容正确显示
        this.$forceUpdate();
        this.triggerAutoSave();
      }
    },
    
    // 多选题提交
    handleMultipleSubmit(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        // 强制更新组件状态，确保参考答案、解析、笔记等内容正确显示
        this.$forceUpdate();
        this.triggerAutoSave();
      }
    },
    
    // 填空题提交
    handleFillSubmit(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        // 强制更新组件状态，确保参考答案、解析、笔记等内容正确显示
        this.$forceUpdate();
        this.triggerAutoSave();
      }
    },
    
    // 问答题提交
    handleEssaySubmit(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        // 强制更新组件状态，确保参考答案、解析、笔记等内容正确显示
        this.$forceUpdate();
        this.triggerAutoSave();
      }
    },
    
    // 案例题提交
    handleCompoundSubmit(data) {
      const { questionIndex, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, question);
        // 强制更新组件状态，确保参考答案、解析、笔记等内容正确显示
        this.$forceUpdate();
        this.triggerAutoSave();
      }
    },
    
    // 笔记添加成功回调
    handleNoteAdded(data) {
      uni.showToast({
        title: '笔记发布成功',
        icon: 'success',
        duration: 1500
      })
    },
    
    // 笔记点赞成功回调
    handleNoteLiked(data) {
      // 可以在这里添加点赞后的逻辑，例如刷新笔记列表
      // 暂时只是接收通知，不显示 Toast提示，因为 comment-section 组件已经显示过了
    },
    
    // 视图兜底：组件与 store 的题目列表长度不同步时强制刷新
    fixDataSync() {

      // 如果组件中的数据与store中的数据不同步，强制同步
      if (this.swiperList.length !== examStore.state.swiperList.length) {
        this.$forceUpdate();
      }

      // 检查 store 中的题目列表是否为空，但组件认为有数据
      if (examStore.state.swiperList.length === 0 && this.swiperList.length > 0) {
        this.$forceUpdate();
      }

      // 检查组件中的题目列表是否为空，但 store 认为有数据
      if (this.swiperList.length === 0 && examStore.state.swiperList.length > 0) {
        this.$forceUpdate();
      }
    },
    
    // 答案变化事件
    handleAnswerChange(data) {
      const { questionIndex, answer, question } = data
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, {
          ...question,
          user_answer: answer
        });
        this.triggerAutoSave();
      }
    },
    
    // 处理答案输入事件（用于问答题和案例题）
    handleAnswerInput(data) {
      const { questionIndex, answer, question, isFocused } = data
      
      // 🔑 关键修复：根据输入框聚焦状态控制滑动
      if (isFocused !== undefined) {
        this.isInputFocused = isFocused;
      }
      
      if (question && question.uid) {
        examStore.updateQuestion(question.uid, {
          ...question,
          user_answer: answer
        });
      }
    },
    
    // 上一题
    // 🔑 新增：按钮点击防抖和连续点击计数
    _checkButtonClickThrottle() {
      const now = Date.now();

      // 初始化连续点击计数
      if (!this._buttonClickCount) {
        this._buttonClickCount = 0;
      }

      // 检查是否超过3次连续点击
      if (this._buttonClickCount >= 3) {
        // 禁用1秒
        if (now - this._lastButtonClickTime < 1000) {
          uni.showToast({
            title: '点击过于频繁，请稍后再试',
            icon: 'none',
            duration: 1000
          });
          return false;
        }
        // 重置计数
        this._buttonClickCount = 0;
      }

      // 300ms 防抖
      if (this._lastButtonClickTime && now - this._lastButtonClickTime < 300) {
        this._buttonClickCount++;
        return false;
      }

      // 通过检查，重置计数并更新时间
      this._buttonClickCount = 0;
      this._lastButtonClickTime = now;
      return true;
    },

    handlePrevQuestion(withAnimation = false) {
      try {
        // 🔑 增强防抖处理
        if (!this._checkButtonClickThrottle()) {
          return;
        }

        // 🔑 关键修复：基于 displayQuestionIndex 计算上一题，确保和题号显示一致
        const currentQuestionNum = this.displayQuestionIndex;
        const prevQuestionNum = currentQuestionNum - 1;

        // 🔑 增强边界检查：已经是第一题，显示提示
        if (currentQuestionNum <= 0) {
          uni.showToast({
            title: '已是第一题',
            icon: 'none',
            duration: 1000
          });
          return;
        }

        // 🔑 增强边界检查：确保上一题索引在有效范围内
        if (prevQuestionNum >= 0 && this.simplifiedQuestionList && this.simplifiedQuestionList[prevQuestionNum]) {
          const prevUid = this.simplifiedQuestionList[prevQuestionNum].uid;
          const prevIndex = this.swiperList.findIndex(item => item.uid === prevUid);

          if (prevIndex !== -1) {
            // 自动保存当前题的进度
            this.triggerAutoSave();
            
            // 标记程序化跳转，handleSwiperChange 忽略
            this.programmaticJumpTo(prevIndex);
          }
        }
      } catch (error) {
        console.error('上一题切换错误:', error);
      }
    },

    // 下一题
    handleNextQuestion(withAnimation = false) {
      try {
        // 🔑 增强防抖处理
        if (!this._checkButtonClickThrottle()) {
          return;
        }

        // 🔑 增强边界检查：确保 simplifiedQuestionList 存在且是一个数组
        if (!this.simplifiedQuestionList || !Array.isArray(this.simplifiedQuestionList) || !('length' in this.simplifiedQuestionList)) {
          console.error('simplifiedQuestionList 未初始化或格式不正确:', this.simplifiedQuestionList);
          return;
        }

        // 🔑 关键修复：基于 displayQuestionIndex 计算下一题，确保和题号显示一致
        const currentQuestionNum = this.displayQuestionIndex;
        const nextQuestionNum = currentQuestionNum + 1;

        // 🔑 增强边界检查：已经是最后一题，显示提示并引导提交
        if (currentQuestionNum >= this.simplifiedQuestionList.length - 1) {
          uni.showToast({
            title: '已是最后一题',
            icon: 'none',
            duration: 1500
          });
          return;
        }

        // 🔑 增强边界检查：确保下一题索引在有效范围内
        if (nextQuestionNum < this.simplifiedQuestionList.length && this.simplifiedQuestionList[nextQuestionNum]) {
          const nextUid = this.simplifiedQuestionList[nextQuestionNum].uid;
          const nextIndex = this.swiperList.findIndex(item => item.uid === nextUid);

          if (nextIndex !== -1) {
            // 自动保存当前题的进度
            this.triggerAutoSave();
            
            // 标记程序化跳转，handleSwiperChange 忽略
            this.programmaticJumpTo(nextIndex);
          }
        }
      } catch (error) {
        console.error('下一题切换错误:', error);
      }
    },
    
    // 🔑 新增：统一切换题目入口方法
    // 所有题目切换（滑动/点击/答题卡）均通过此方法
    async updateQuestionIndex(targetIndex, options = {}) {
      const {
        source = 'unknown', // 切换来源：'slide', 'button', 'answerCard'
        needSave = true,    // 是否需要保存当前进度
        showLoading = false // 是否显示加载状态
      } = options;

      try {
        // 边界检查
        if (targetIndex < 0 || targetIndex >= this.swiperList.length) {
          console.error('[updateQuestionIndex] 索引超出范围:', targetIndex);
          return false;
        }

        // 检查是否是边界题
        const isFirst = targetIndex === 0;
        const isLast = targetIndex === this.swiperList.length - 1;

        // 边界提示
        if (isFirst && source === 'button') {
          uni.showToast({ title: '已是第一题', icon: 'none', duration: 1000 });
          return false;
        }
        if (isLast && source === 'button') {
          uni.showToast({ title: '已是最后一题，请提交', icon: 'none', duration: 1500 });
          return false;
        }

        // 保存当前进度
        if (needSave) {
          this.triggerAutoSave();
        }

        // 检查目标题目是否已加载
        const targetQuestion = this.swiperList[targetIndex];
        if (targetQuestion && !targetQuestion.isPlaceholder) {
          // 题目已加载，直接跳转
          this.programmaticJumpTo(targetIndex);
          this.showAnswerCard = false;
          return true;
        } else {
          // 题目未加载，需要异步加载
          if (showLoading) {
            uni.showLoading({ title: '加载题目中...' });
          }

          const targetQuestionUid = this.simplifiedQuestionList[targetIndex]?.uid;

          const success = await this.loadQuestionAndJump(targetIndex, targetQuestionUid);
          return success;
        }
      } catch (error) {
        console.error('[updateQuestionIndex] 切换题目错误:', error);
        return false;
      }
    },

    // 答题卡切换题目（调用统一切换方法）
    handleQuestionChange(index) {
      // 使用统一切换方法
      this.updateQuestionIndex(index, {
        source: 'answerCard',
        needSave: true,
        showLoading: true
      });
    },
    
    // 加载题目并跳转
    async loadQuestionAndJump(index, targetQuestionUid) {
      try {
        uni.showLoading({ title: '加载题目中...' });
        
        // 计算需要加载的块
        const chunkSize = this.preloadConfig.chunkSize || 10;
        const chunkIndex = Math.floor(index / chunkSize);
        
        // 加载题目
        await this.fetchQuestionList(chunkIndex, chunkSize);
        
        uni.hideLoading();
        
        // 加载完成后，直接使用传入的 index 作为目标索引
        // 因为 fetchQuestionList 会按照 simplifiedQuestionList 的顺序重建列表
        // 所以 index 就是目标题目在 swiperList 中的正确位置
        const targetQuestion = this.swiperList[index];
        
        
        if (targetQuestion && !targetQuestion.isPlaceholder) {
          this.programmaticJumpTo(index);
          this.showAnswerCard = false;
        } else {
          console.error('[loadQuestionAndJump] 加载后仍未找到题目或仍是占位符:', targetQuestionUid);
          uni.showToast({ title: '题目加载失败', icon: 'none' });
        }
      } catch (err) {
        console.error('[loadQuestionAndJump] 加载题目失败:', err);
        uni.hideLoading();
        uni.showToast({ title: '题目加载失败', icon: 'none' });
      }
    },
    
    // 🔑 新增：滑动到左边界时加载上一块题目
    async loadPreviousChunkIfNeeded(targetQuestionNum = null) {
      try {
        // 🔑 防止重复加载
        if (this.isLoading) {
          return;
        }
        
        // 使用传入的目标题号，如果没有则使用当前显示的题号
        const currentIndex = targetQuestionNum !== null ? targetQuestionNum : this.displayQuestionIndex;
        const chunkSize = this.preloadConfig.chunkSize || 10;
        const currentChunkIndex = Math.floor(currentIndex / chunkSize);
        
        // 如果当前是第一块，不需要加载
        if (currentChunkIndex <= 0) {
          return;
        }
        
        // 计算上一块的索引
        const previousChunkIndex = currentChunkIndex - 1;
        
        // 检查上一块的所有题目是否都已经在 swiperList 中
        const chunkStartNum = previousChunkIndex * chunkSize;
        const chunkEndNum = Math.min(chunkStartNum + chunkSize, this.simplifiedQuestionList.length);
        let loadedCount = 0;
        for (let i = chunkStartNum; i < chunkEndNum; i++) {
          const uid = this.simplifiedQuestionList[i]?.uid;
          if (uid && this.swiperList.some(item => item.uid === uid)) {
            loadedCount++;
          }
        }
        if (loadedCount === chunkEndNum - chunkStartNum) {
          return;
        }
                
        // 显示加载提示
        uni.showLoading({ title: '加载题目中...' });
        
        // 加载上一块题目
        await this.fetchQuestionList(previousChunkIndex, chunkSize);
        
        uni.hideLoading();
        
        
        // 🔑 修复：不再强制跳转到上一块的最后一个题
        // 让 handleSwiperChange 根据滑动方向正确计算目标题号
        
      } catch (error) {
        console.error('[loadPreviousChunkIfNeeded] 加载失败:', error);
        uni.hideLoading();
        uni.showToast({ title: '加载失败', icon: 'none' });
      }
    },
    
    // 🔑 新增：滑动到右边界时加载下一块题目
    async loadNextChunkIfNeeded(targetQuestionNum = null) {
      try {
        // 🔑 防止重复加载
        if (this.isLoading) {
          return;
        }
        
        // 使用传入的目标题号，如果没有则使用当前显示的题号
        const currentIndex = targetQuestionNum !== null ? targetQuestionNum : this.displayQuestionIndex;
        const chunkSize = this.preloadConfig.chunkSize || 10;
        const currentChunkIndex = Math.floor(currentIndex / chunkSize);
        
        // 计算总块数
        const totalChunks = Math.ceil(this.totalQuestionCount / chunkSize);
        
        // 如果当前是最后一块，不需要加载
        if (currentChunkIndex >= totalChunks - 1) {
          return;
        }
        
        // 计算下一块的索引
        const nextChunkIndex = currentChunkIndex + 1;
        
        // 检查下一块的所有题目是否都已经在 swiperList 中
        const chunkStartNum = nextChunkIndex * chunkSize;
        const chunkEndNum = Math.min(chunkStartNum + chunkSize, this.simplifiedQuestionList.length);
        let loadedCount = 0;
        for (let i = chunkStartNum; i < chunkEndNum; i++) {
          const uid = this.simplifiedQuestionList[i]?.uid;
          if (uid && this.swiperList.some(item => item.uid === uid)) {
            loadedCount++;
          }
        }
        if (loadedCount === chunkEndNum - chunkStartNum) {
          return;
        }
                
        // 显示加载提示
        uni.showLoading({ title: '加载题目中...' });
        
        // 加载下一块题目
        await this.fetchQuestionList(nextChunkIndex, chunkSize);
        
        uni.hideLoading();
        
        
      } catch (error) {
        console.error('[loadNextChunkIfNeeded] 加载失败:', error);
        uni.hideLoading();
        uni.showToast({ title: '加载失败', icon: 'none' });
      }
    },
    
    // 进度作用域：题库维度必须参与缓存 key，否则 A 题库的进度会被恢复到 B 题库
    // userId 统一走 manager 的 pickUserId 口径，避免与恢复入口取值规则不一致写成两个 key
    _progressScope() {
      const p = this.questionParams || {};
      return {
        userId: getProgressUserId(),
        questionsType: Number(p.questions_type || p.questionsType) || 0,
        libraryUid: p.uid || p.library_uid || p.questionLibraryUid || '',
        paperUid: p.paper_uid || '',
        chapterUid: p.chapter_uid || p.chapterUid || ''
      };
    },

    // 构造落盘的进度数据：时长按已用秒数落盘，恢复后剩余时长不会回满也不漏计
    _buildProgressData() {
      const elapsedSeconds = Number(examStore.state.seconds) || 0;
      return {
        ...this._progressScope(),
        questionList: this.swiperList, // 传引用，克隆由 manager 在防抖结束后处理
        currentQuestionIndex: this.swiperCurrentIndex,
        elapsedSeconds,
        examDeadlineTs: examStore.state.examDeadlineTs || 0,
        examSettings: {
          mode: this.currentMode,
          ...this.questionParams
        }
      };
    },
    
    // 保存进度
    async handleSaveProgress() {
      // 已交卷（或提交在途）时不再写进度，否则会把已交卷的卷子又存成“未完成”
      // 只看实例级 submitLocked：showResultModal 在 store 里，交卷后直接返回会残留 true 锁死下一张卷
      if (this.submitLocked) return
      try {
        // 同步保存（手动触发时应立即保存）
        const result = saveExamProgress(this._buildProgressData(), true);
            
        if (result) {
          uni.showToast({
            title: '进度已保存',
            icon: 'success',
            duration: 1500
          })
        } else {
          throw new Error('Save failed');
        }
      } catch (error) {
          console.error('[进度保存] 手动保存失败:', error);
          uni.showToast({
          title: '保存失败，请重试',
          icon: 'none',
          duration: 2000
        })
      }
    },
    
    // 自动保存进度（静默保存，不显示提示）
    async autoSaveProgress() {
      // 统一调用 triggerAutoSave 即可，内部已实现防抖和性能优化
      await this.triggerAutoSave();
    },
    
    // 强制落盘待保存进度：页面 onHide/onUnload 与父页转发都走这里，避免杀进程丢当前题
    flushProgress() {
      return flushExamProgress();
    },
    
    // 清除答题进度缓存
    async clearExamProgress() {
      try {
        // 先丢弃在途的防抖自动保存：否则它会在清除之后落盘，把已交卷的进度又写回来，
        // 下次进入仍提示“继续练习”，同一份卷子可能被二次提交（只丢本作用域，不动别的题库）
        cancelPendingExamProgress(this._progressScope());
        // 使用统一的缓存管理函数（按作用域精确清除，不动其他题库的进度）
        clearExamProgress(this._progressScope());
      } catch (error) {
        console.error('清除答题进度缓存失败:', error);
      }
    },
    
    // 触发自动保存（带防抖）
    async triggerAutoSave() {
      try {
        // 已交卷（或提交在途）时禁止再落进度：否则防抖到点会把刚清掉的进度写回“未完成”
        if (this.submitLocked) return;
        // 验证必要数据
        
        if (!this.questionParams || Object.keys(this.questionParams).length === 0) {

          return;
        }
        
        if (!this.questionParams.questions_type && !this.questionParams.questionsType) {
          return;
        }
        
        if (!this.swiperList || this.swiperList.length === 0) {

          return;
        }
        
        // 作用域不完整（无用户或无题库/试卷维度）时写入的 key 无法安全恢复，跳过并只留一次痕
        const scope = this._progressScope();
        if (!scope.userId || (!scope.libraryUid && !scope.paperUid)) {
          if (!this._scopeSkipNoted) {
            this._scopeSkipNoted = true;
            console.warn('[进度保存] 作用域不完整（缺用户或题库/试卷维度），本次会话不再保存进度');
          }
          return;
        }
        
        // 验证索引有效性
        const listLength = this.swiperList.length;
        const currentIndex = this.swiperCurrentIndex;
        if (currentIndex < 0 || currentIndex >= listLength) {
          console.warn('[进度保存] 索引越界', { currentIndex, listLength });
          return;
        }
        
        // 调用examProgressManager的自动保存方法（带防抖）
        await autoSaveExamProgress(this._buildProgressData());
      } catch (error) {
        console.error('自动保存进度失败:', error);
      }
    },
    
    // 点赞功能
    async handleLike(question) {
      // 🔑 参数校验：防止 question 为 undefined 或缺少 uid
      if (!question || !question.uid) {
        console.error('[handleLike] 参数错误:', {
          question,
          swiperCurrentIndex: this.swiperCurrentIndex,
          swiperList: this.swiperList
        });
        uni.showToast({
          title: '题目信息加载失败，请刷新',
          icon: 'none',
          duration: 2000
        });
        return;
      }
      
      // 防止重复点击
      if (this.isLiking[question.uid]) {
        return
      }
      
      // 防抖处理
      if (this.likeDebounceTimer) {
        clearTimeout(this.likeDebounceTimer)
      }
      
      this.likeDebounceTimer = setTimeout(async () => {
        try {
          // 设置加载状态
          this.$set(this.isLiking, question.uid, true)
          
          // 调用API点赞接口
          const res = await this.$api.apiAddQuestionLike({
            library_uid: question.library_uid,
            question_uid: question.uid,
            action: question.is_like ? 2 : 1 // 1点赞，2取消点赞
          })
          
          if (res && res.code === 1) {
            // 更新本地状态（红色/灰色切换）
            const newLikeStatus = !question.is_like
            this.$set(question, 'is_like', newLikeStatus)
            this.$set(question, 'like_count', newLikeStatus ? (question.like_count + 1) : Math.max(0, question.like_count - 1))
            
            // 显示成功提示
            uni.showToast({
              title: newLikeStatus ? '点赞成功' : '已取消点赞',
              icon: 'success',
              duration: 1500
            })
          } else {
            throw new Error(res.msg || '操作失败')
          }
        } catch (error) {
          console.error('点赞操作失败:', error);
          if (!this.$func.isRequestError(error)) {
            uni.showToast({
              title: error.message || '点赞失败，请重试',
              icon: 'none',
              duration: 2000
            })
          }
        } finally {
          // 清除加载状态
          this.$set(this.isLiking, question.uid, false)
        }
      }, 300) // 300ms防抖
    },
    
    // 收藏功能（实心星+黄色/空心星+灰色切换）
    async handleCollect(question) {
      // 🔑 参数校验：防止 question 为 undefined 或缺少必要属性
      if (!question || !question.uid) {
        console.error('[handleCollect] 参数错误:', {
          question,
          swiperCurrentIndex: this.swiperCurrentIndex,
          swiperList: this.swiperList
        });
        uni.showToast({
          title: '题目信息加载失败，请刷新',
          icon: 'none',
          duration: 2000
        });
        return;
      }
      
      try {
        // 调用API收藏接口
        const res = await this.$api.apiQuestionCollection({
            library_uid: question.library_uid,
            question_uid: question.uid,
            exam_type: question.exam_type || '',
            chapter_uid: question.chapter.uid ||'',
            exam_type_name: question.exam_type_name || '',
            title: question.title || '',
            exam_level: question.exam_level || '',
            score: question.score || '',
            correct_answer: question.answer || '',
            action: question.is_collection ? 2 : 1 // 1收藏，2取消收藏
        })
        
        if (res && res.code === 1) {
          // 更新本地状态（实心星黄色/空心星灰色切换）
          this.$set(question, 'is_collection', !question.is_collection)
          this.$set(question, 'collect_count', question.is_collection ? (question.collect_count + 1) : Math.max(0, question.collect_count - 1))
          
          // 本地缓存收藏状态
          const cachedCollections = uni.getStorageSync('questionCollections') || {}
          if (question.is_collection) {
            cachedCollections[question.uid] = true
          } else {
            delete cachedCollections[question.uid]
          }
          uni.setStorageSync('questionCollections', cachedCollections)
          
          // 显示成功提示
          uni.showToast({
            title: question.is_collection ? '收藏成功' : '已取消收藏',
            icon: 'success',
            duration: 1500
          })
        } else {
          throw new Error(res.msg || '操作失败')
        }
      } catch (error) {
        console.error('收藏操作失败:', error);
        if (!this.$func.isRequestError(error)) {
          uni.showToast({
            title: error.message || '收藏失败，请重试',
            icon: 'none',
            duration: 2000
          })
        }
      }
    },
    
    // 分享（非微信环境：提示到微信内使用）
    handleShare(question) {
      if (!question) {
        console.error('[handleShare] 参数错误:', question);
        uni.showToast({
          title: '题目信息加载失败',
          icon: 'none',
          duration: 2000
        });
        return;
      }
      uni.showModal({
        title: '提示',
        content: '请在微信中打开小程序后使用分享功能',
        showCancel: false,
        confirmText: '我知道了'
      })
    },
    // 微信分享前准备：组件内 onShareAppMessage 不会被小程序回调，
    // 转发内容由页面级 onShareAppMessage 读取 $tn.mpShare，这里把当前题目写进去
    prepareShare(question) {
      if (!question) return
      this.currentShareQuestion = question
      // #ifdef MP-WEIXIN
      const typeName = this.getQuestionTypeName(question.exam_type)
      const questionTitle = this.stripHtmlTags(question.title).substring(0, 30)
      let path = '/pages/index/index'
      if (this.questionParams && this.questionParams.uid) {
        const params = [
          `library_uid=${this.questionParams.uid}`,
          `question_uid=${question.uid}`,
          `questions_type=${this.questionParams.questions_type || 0}`
        ]
        path = `/pages/index/index?${params.join('&')}`
      }
      this.$tn.mpShare = {
        title: `${typeName}：${questionTitle}${questionTitle.length >= 30 ? '...' : ''}`,
        path,
        imageUrl: question.cover_image || '',
        share: true
      }
      // #endif
    },
    
    // 看答案（强制显示）
    handleShowAnswer() {
      if (this.currentMode === 'normal') {
        uni.showToast({
          title: '答题模式下无法查看答案',
          icon: 'none',
          duration: 2000
        })
        return
      }
      
      // 获取当前题目索引，直接从swiperList获取题目对象
      const questionIndex = this.swiperCurrentIndex
      const currentQuestion = this.swiperList[questionIndex]
      
      if (!currentQuestion) {
        uni.showToast({
          title: '题目信息加载失败',
          icon: 'none',
          duration: 2000
        })
        return
      }
      
      // 设置为已提交状态（使用$set确保响应式）
      this.$set(currentQuestion, 'forceShowAnswer', true)
      this.$set(currentQuestion, 'is_submitted', true)
      this.$set(currentQuestion, 'is_correct', true)
      // 标记为已看答案，提交时按不计分处理
      this.$set(currentQuestion, 'answerRevealed', true)
      
      // 标记正确答案
      this.markCorrectAnswers(currentQuestion)
      
      // 根据题型设置用户答案为正确答案
      if (currentQuestion.exam_type === 1 || currentQuestion.exam_type === 2 || currentQuestion.exam_type === 3) {
        // 单选、多选、判断题：设置选项状态
        if (currentQuestion.option && Array.isArray(currentQuestion.option)) {
          currentQuestion.option.forEach((opt, optIndex) => {
            if (currentQuestion.answer.includes(opt.check)) {
              // 正确答案：使用$set标记为已选中且正确
              this.$set(currentQuestion.option[optIndex], 'is_selected', true)
              this.$set(currentQuestion.option[optIndex], 'is_user_correct', true)
              // 移除status字段，只使用is_selected和is_user_correct
              // this.$set(currentQuestion.option[optIndex], 'status', 'correct')
            }
          })
        }
        // user_answer已经在markCorrectAnswers中正确设置，不需要重复设置
      } else if (currentQuestion.exam_type === 4 || currentQuestion.exam_type === 5) {
        // 填空题、问答题：确保user_answer是正确格式
        // user_answer已经在markCorrectAnswers中设置，这里只需要确保答案是数组格式
        if (!Array.isArray(currentQuestion.user_answer)) {
          this.$set(currentQuestion, 'user_answer', [currentQuestion.user_answer])
        }
      } else if (currentQuestion.exam_type === 6) {
        // 案例题：标记所有子题的正确答案
        if (currentQuestion.option && Array.isArray(currentQuestion.option)) {
          currentQuestion.option.forEach((subQuestion, subIndex) => {
            if (subQuestion.option && Array.isArray(subQuestion.option)) {
              subQuestion.option.forEach((opt, optIndex) => {
                if (subQuestion.answer && subQuestion.answer.includes(opt.check)) {
                  this.$set(currentQuestion.option[subIndex].option[optIndex], 'is_selected', true)
                  this.$set(currentQuestion.option[subIndex].option[optIndex], 'is_user_correct', true)
                  // 移除status字段，只使用is_selected和is_user_correct
                  // this.$set(currentQuestion.option[subIndex].option[optIndex], 'status', 'correct')
                }
              })
            }
            // 设置子题用户答案
            const subAnswer = Array.isArray(subQuestion.answer) ? subQuestion.answer[0] : subQuestion.answer
            this.$set(currentQuestion.option[subIndex], 'selectedAnswer', subAnswer)
            this.$set(currentQuestion.option[subIndex], 'selectedAnswers', Array.isArray(subQuestion.answer) ? subQuestion.answer : [subQuestion.answer])
          })
        }
      }
      
      // 使用响应式更新替代强制更新
      // reactiveUpdater.smartUpdate(this, 'question', this.currentQuestion);
      // 看答案后的状态（forceShowAnswer/answerRevealed）同样要进进度，恢复后才能复现
      this.triggerAutoSave();
    },
    
    // 纠错
    handleCorrection(question) {
      // 🔑 参数校验
      if (!question || !question.uid) {
        console.error('[handleCorrection] 参数错误:', {
          question,
          swiperCurrentIndex: this.swiperCurrentIndex
        });
        uni.showToast({
          title: '题目信息加载失败，请刷新',
          icon: 'none',
          duration: 2000
        });
        return;
      }
      
      this.$func.navigatorTo(`/subpages/examOther/correctionForm?question_uid=${question.uid}`);
    },
    
    // 模式切换
    handleModeSwitch() {
      this.showModeSwitch = true
    },
    
    // 切换模式
    switchMode(mode) {
      if (mode === this.currentMode) {
        this.showModeSwitch = false
        return
      }
      
      this.pendingSwitchMode = mode
      this.showModeConfirmModal = true
    },

    // 处理切换模式确认弹窗的点击事件
    handleModeConfirmClick(event) {
      this.showModeConfirmModal = false
      const mode = this.pendingSwitchMode
      this.pendingSwitchMode = ''
      if (event.index !== 1 || !mode) return
      examStore.switchMode(mode)
      examStore.setState({ showModeSwitch: false })
      this.fetchQuestionList()
    },
    
    // 返回上一页
    handleGoBack() {
      uni.navigateBack()
    },
    
    // 兼容字符串/数组答案，避免对数组调用trim报错
    normalizeAnswerText(value) {
      if (Array.isArray(value)) {
        return value
          .map(item => String(item == null ? '' : item).trim())
          .filter(item => item !== '')
      }
      return value == null ? '' : String(value).trim()
    },
    
    // 供父页“重新作答”复位交卷锁：只放开再次提交的入口，不清题目、不动进度缓存
    // （交卷锁成功路径不自动释放，否则父页的重新作答会被自己的禁用挡死）
    resetSubmitLock() {
      this.submitLocked = false
    },

    // 时间已到：跳过人工确认直接交卷，失败只允许重试不允许放弃
    handleTimeoutSubmit() {
      if (this.timeoutSubmitTriggered) return
      // 题目尚未就绪（进页面即判定超时/正在加载）：不交空卷，等后续 tick 再触发
      if (!this.isContentLoaded || !Array.isArray(this.swiperList) || this.swiperList.length === 0) return
      this.timeoutSubmitTriggered = true

      if (this.timerId) {
        clearInterval(this.timerId)
        examStore.setState({ timerId: null })
      }
      // 用户可能正停留在确认框上：reject 会让 handleSubmitExam 静默退出，不弹错误提示
      if (this.showConfirmModal) {
        this.showConfirmModal = false
        if (this.confirmModalReject) {
          this.confirmModalReject(new Error('时间已到，自动交卷'))
          this.confirmModalResolve = null
          this.confirmModalReject = null
        }
      }

      this.submitAnswerRevealed = this.computeAnswerRevealedFlag()
      uni.showToast({ title: '时间已到，正在自动交卷', icon: 'none', duration: 2000 })
      this.performSubmit().catch(error => {
        this.timeoutFailMessage = (error && error.message) || '自动交卷失败，请检查网络后重试'
        this.showTimeoutFailModal = true
      })
    },
    // 自动交卷失败后的重试：仅这一个入口，不提供取消
    handleTimeoutRetry() {
      this.showTimeoutFailModal = false
      this.performSubmit().catch(error => {
        this.timeoutFailMessage = (error && error.message) || '自动交卷失败，请检查网络后重试'
        this.showTimeoutFailModal = true
      })
    },

    // 本次提交是否按“已看答案/背题”处理（确认交卷与超时自动交卷共用同一口径）
    computeAnswerRevealedFlag() {
      return this.currentMode === 'reviewOnly'
        || this.swiperList.some(question => question.forceShowAnswer === true || question.answerRevealed === true)
    },

    // 提交答题
    async handleSubmitExam() {
      // 提交在途或已交卷：忽略再次点击（底栏与答题卡是两个按钮实例，只能靠状态锁统一拦）。
      // 否则请求期间重复点击会叠开确认框，点确定后 performSubmit 静默 return，表现为“交了但没反应”。
      // 判据只用实例级 submitLocked：showResultModal 存在全局 store 且无人复位，
      // 交卷后不点结果弹窗直接返回会让下一张卷的交卷按钮一进来就失灵
      if (this.submitLocked) return
      try {
        // 计算已答题数量和未答题数量
        const totalQuestions = this.swiperList.length;
        const answeredQuestions = this.swiperList.filter(question => {
          // 检查案例题（exam_type === 6）的作答状态
          if (question.exam_type === 6) {
            // 案例题：检查是否有子题且所有子题都已作答
            if (question.option && Array.isArray(question.option)) {
              // 检查所有子题是否都已作答
              const allSubQuestionsAnswered = question.option.every(subItem => {
                if (!subItem) return false;
                
                // 检查子题是否有选中的选项或用户答案
                const hasSelectedOption = (subItem.selectedAnswer || (subItem.selectedAnswers && subItem.selectedAnswers.length > 0));
                const hasUserAnswer = this.normalizeAnswerText(subItem.user_answer).length > 0;
                return hasSelectedOption || hasUserAnswer;
              });
              return allSubQuestionsAnswered;
            }
            return false;
          }
          
          // 检查其他题型的作答状态
          const hasSelectedOption = question.option && Array.isArray(question.option) && 
                                   question.option.some(opt => opt.is_selected);
          const hasUserAnswer = question.user_answer && question.user_answer.length > 0;
          return hasSelectedOption || hasUserAnswer;
        }).length;
        const unansweredQuestions = totalQuestions - answeredQuestions;
        
        // 1. 不管是否有未答题，都允许用户提交
        // 本次提交只要看过答案（含背题模式），整卷按不计分处理
        const answerRevealed = this.computeAnswerRevealedFlag();
        this.submitAnswerRevealed = answerRevealed;

        // 弹出确认提交对话框
        let confirmContent = unansweredQuestions > 0
          ? `还有${unansweredQuestions}题未作答，确定要提交答题吗？提交后将无法修改答案`
          : '确定要提交答题吗？提交后将无法修改答案';
        if (answerRevealed) {
          confirmContent += '；你已查看答案或处于背题模式，本次提交只保留答题记录，不计分、不计积分、不计排行榜';
        }
        this.confirmModalContent = confirmContent;
        this.showConfirmModal = true;
        
        try {
          // 等待用户确认
          await new Promise((resolve, reject) => {
            this.confirmModalResolve = resolve;
            this.confirmModalReject = reject;
          });
        } catch (error) {
          this.showConfirmModal = false;
          return;
        }
        
        // 用户确认后，执行提交逻辑
        await this.performSubmit();
      } catch (error) {
        console.error('提交答题失败:', error);
        uni.showToast({
          title: error.message || '提交过程中出现错误，请检查网络后重试',
          icon: 'none',
          duration: 3000
        });
      }
    },
    
    // 执行实际的提交逻辑
    async performSubmit() {
      // 手动/超时/重试可能并发进入，只放行第一次；成功后不再释放锁，失败才释放供重试
      if (this.submitLocked) return
      this.submitLocked = true
      try {
        // 处理所有题目，包括案例题和其他题型
        const questionListWithUserAnswer = this.swiperList
          // 为每个题目添加user_answer字段
          .map(question => {
            let user_answer = [];
            let is_correct = false; // 重新计算is_correct
            const textAnswer = this.normalizeAnswerText(question.user_answer);
            
            // 特殊处理案例题（exam_type === 6）
            if (question.exam_type === 6) {
              // 案例题：收集所有子题的答案
              if (question.option && Array.isArray(question.option)) {
                user_answer = question.option.map(subItem => {
                  let answer = [];
                  const subTextAnswer = this.normalizeAnswerText(subItem.user_answer);
                  
                  if (subItem.selectedAnswer) {
                    // 单选子题
                    answer = [subItem.selectedAnswer];
                  } else if (subItem.selectedAnswers && subItem.selectedAnswers.length > 0) {
                    // 多选子题
                    answer = subItem.selectedAnswers;
                  } else if (subTextAnswer.length > 0) {
                    // 填空或问答子题
                    answer = Array.isArray(subTextAnswer) ? subTextAnswer : [subTextAnswer];
                  }
                  
                  // 确保子题的answer不为空
                  if (Array.isArray(answer) && answer.length === 0) {
                    answer = [''];
                  }
                  
                  return { sub_question_uid: subItem.uid, answer: answer };
                });
              }
              
              // 确保案例题的user_answer不为空
              if (!Array.isArray(user_answer) || user_answer.length === 0) {
                user_answer = [{ sub_question_uid: '', answer: [''] }];
              }
              // 案例题is_correct由后端判断，前端不处理
              is_correct = false;
            } 
            // 处理问答题（exam_type === 5）
            else if (question.exam_type === 5) {
              // 确保user_answer为数组格式，且不为空
              if (textAnswer.length > 0) {
                user_answer = Array.isArray(textAnswer) ? textAnswer : [textAnswer];
              } else {
                user_answer = [''];
              }
              // 问答题is_correct由后端判断，前端不处理
              is_correct = false;
            }
            // 处理填空题（exam_type === 4）
            else if (question.exam_type === 4) {
              // 确保user_answer为数组格式，且不为空
              if (textAnswer.length > 0) {
                user_answer = Array.isArray(textAnswer) ? textAnswer : [textAnswer];
              } else {
                user_answer = [''];
              }
              // 填空题is_correct由后端判断，前端不处理
              is_correct = false;
            }
            // 处理其他题型（单选、多选、判断题）
            else {
              // 优先使用已有的user_answer字段（背题模式和看答案按钮会设置）
              if (question.user_answer) {
                user_answer = question.user_answer;
              }
              // 否则从选项中收集用户选择的答案，同时兼容option和options字段
              else {
                // 兼容不同的数据结构：option和options字段
                const questionOptions = question.option || [];
                if (Array.isArray(questionOptions)) {
                  // 使用filter和map更高效地收集选中的答案
                  // 同时检查is_selected属性，确保正确收集选中的选项
                  user_answer = questionOptions
                    .filter(opt => opt && (opt.is_selected === true || opt.is_correct === true)) // 背题模式下的正确选项is_correct为true
                    .map(opt => opt.check); // 提取选中选项的check值
                } else {
                  user_answer = [];
                }
              }
              
              // 确保单选、多选、判断题的user_answer不为空且格式正确
              // 对于单选、多选、判断题，使用前端计算的is_correct值
              // 不强制设置为false，保留前端的判断结果，让用户能立即看到是否正确
              // 后端仍然会根据user_answer重新判断，前端的判断只是为了提供即时反馈
              is_correct = question.is_correct;
            }
            
            // 确保所有题型的user_answer格式正确，放在所有条件分支之后执行
            // 1. 处理嵌套数组问题：如果user_answer是数组且第一个元素也是数组，直接使用第一个元素
            if (Array.isArray(user_answer) && user_answer.length === 1 && Array.isArray(user_answer[0])) {
              user_answer = user_answer[0];
            }
            // 2. 确保是数组格式
            else if (!Array.isArray(user_answer)) {
              user_answer = [user_answer];
            }
            // 3. 处理字符串格式的JSON数组：如 "["D"]" -> ["D"]
            else if (user_answer.length === 1 && typeof user_answer[0] === 'string' && 
                     (user_answer[0].startsWith('[') || user_answer[0].startsWith('{'))) {
              try {
                const parsed = JSON.parse(user_answer[0]);
                if (Array.isArray(parsed)) {
                  user_answer = parsed;
                }
              } catch (e) {
                // 解析失败，保留原格式
              }
            }
            // 4. 处理字符串格式的答案列表：如 "C, D, E" -> ["C", "D", "E"]
            else if (user_answer.length === 1 && typeof user_answer[0] === 'string' && 
                     (user_answer[0].includes(',') || user_answer[0].includes('，') || user_answer[0].includes('、'))) {
              // 支持多种分隔符
              user_answer = user_answer[0].split(/[,，、]/)
                .map(ans => ans.trim())
                .filter(ans => ans !== '');
            }
            // 5. 移除数组中的undefined和null值
            user_answer = user_answer.filter(item => item !== undefined && item !== null);
            // 6. 如果是空数组，设置为包含空字符串的数组，确保不为空
            if (user_answer.length === 0) {
              user_answer = [''];
            }
            
            // 返回带有user_answer和is_correct的题目对象
            return {
              ...question,
              user_answer: user_answer,
              is_correct: is_correct // 重新计算的is_correct，简单题型设为false让后端判断
            };
          });
        
        // 准备提交数据
        // 确保所有user_answer都是JSON字符串格式，不是数组对象
        // 同时只保留必要字段，不提交is_correct，让后端根据user_answer判断
        
        const finalOptionList = questionListWithUserAnswer.map((question, index) => {
          try {
            // 修复：清理 option 字段，只保留后端需要的基本信息
            // 从缓存恢复的题目可能包含完整的原始数据，需要过滤
            let cleanedOption = [];
            // 兼容不同的数据结构：option和options字段
            const questionOptions = question.option || [];
            if (Array.isArray(questionOptions)) {
              cleanedOption = questionOptions.map(opt => {
                if (!opt) return {};
                // 只保留is_selected字段，移除status字段
                const isSelected = opt.status === 'selected' || opt.is_selected === true || opt.is_correct === true;
                return {
                  check: opt.check,
                  is_selected: isSelected,
                  // 案例题子题特殊字段
                  selectedAnswer: opt.selectedAnswer,
                  selectedAnswers: opt.selectedAnswers,
                  user_answer: opt.user_answer,
                  uid: opt.uid  // 案例题子题UID
                  // 移除status字段，只保留is_selected
                };
              });
            }
            
            // 只保留后端需要的字段
            const result = {
              uid: question.uid,
              exam_type: question.exam_type,
              user_answer: question.user_answer,
              options: cleanedOption  // 使用清理后的选项数据
            };
            
            // 数据验证
            if (!result.uid) {
              console.warn(`第${index + 1}题缺少uid，使用默认值`);
              result.uid = `default_${index}`;
            }
            if (!Array.isArray(result.user_answer)) {
              console.warn(`第${index + 1}题user_answer格式错误，转换为数组`);
              result.user_answer = [result.user_answer];
            }
            if (!Array.isArray(result.options)) {
              console.warn(`第${index + 1}题options格式错误，转换为数组`);
              result.options = [];
            }
            
            return result;
          } catch (e) {

            throw e;
          }
        });
        
        const optionJson = JSON.stringify(finalOptionList);        
        // 已用时长由墙钟推导（后台挂起时 setInterval 不走字，累加值会偏小）；兜 1 秒避免被判“未完成”
        const elapsedSeconds = Math.max(1, Math.floor((Date.now() - (examStore.state.answerStartTs || Date.now())) / 1000))
        const submitData = {
          uid: this.questionParams.uid || '', // 使用questionParams.uid作为uid
          questions_type: this.questionParams.questions_type || 0, // 答题类型
          options: optionJson, // 答题选项
          submit_time: elapsedSeconds, // 答题用时（秒）
          exam_time: this.examTime, // 考试总时间，单位为分钟
          // 看答案/背题交卷：后端据此置零得分与积分，并排除排行榜
          answer_revealed: this.submitAnswerRevealed ? 1 : 0
          // 移除冗余字段：options_type（与questions_type重复）、questionParams、record_id
          // （record_id 仅每日一练预插记录需要，已在 apiDailySubmit 分支单独透传）
        };
        
        // 参数验证
        if (!questionListWithUserAnswer || questionListWithUserAnswer.length === 0) {
          throw new Error('没有可提交的题目');
        }
        
        // 显示加载动画
        this.isSubmitting = true;

        // 每日一练走专用提交：除交卷积分外还要发打卡奖励（共用当日上限），
        // 并用 record_id 回写生成题目时预插的“进行中”记录，避免重复落库
        const isDailyPractice = this.questionParams.questionType === 'daily'
          || Number(this.questionParams.questions_type) === 3;
        const result = isDailyPractice
          ? await this.$api.apiDailySubmit({
              uid: submitData.uid,
              library_uid: submitData.uid,
              options: submitData.options,
              submit_time: submitData.submit_time,
              record_id: this.questionParams.record_id || 0,
              answer_revealed: submitData.answer_revealed
            })
          : await this.$api.apiSubmitExamination(submitData);

        // 响应数据验证
        if (!result || typeof result !== 'object') {
          throw new Error('服务器响应格式错误，请检查网络或稍后重试');
        }
        
        if (result.code === 1) {
          // 交卷成功即刻收口：标记已提交、回写记录 id、清进度、直接出结果框。
          // 原先这三件事压在 1 秒延迟里，窗口内选项仍能改、答题卡仍能存进度，
          // 显示会与已落库的答案不一致；被微信回收还会让进度残留，下次进入再交一次
          this.swiperList.forEach(question => {
            question.is_submitted = true;
          });
          
          // 保存服务器返回的记录ID，用于后续跳转到分析页面
          if (result.data && (result.data.uid || result.data.record_id)) {
            // 保存到questionParams中，供handleResultConfirm方法使用
            this.questionParams.record_id = result.data.uid || result.data.record_id;
          }
          
          // 清除答题进度缓存（内部已 try/catch，不阻塞结果弹窗）
          this.clearExamProgress();
          
          // 保存结果消息用于模态框显示
          // 将换行符替换为HTML换行标签，确保在mp-html组件中正确显示
          examStore.setState({ resultMessage: (result.data.msg || '提交成功').replace(/\n/g, '<br/>') });
          this.history_id = result.data.history_id || 0;
          // 使用v-model控制tn-modal组件显示
          this.showResultModal = true;
          
          // 触发父组件的提交成功事件，便于外部组件处理
          this.$emit('submit-success', result.data);
        } else {
          // 错误码处理
          throw new Error(result.msg || '提交失败，请稍后重试');
        }
      } catch (error) {
        // 失败释放提交锁，供“重试交卷”再次发起；成功路径保持锁定防重复落库
        this.submitLocked = false;
        throw error;
      } finally {
        // 加载状态统一在这里收口（成功/失败/异常都只走这一处）
        this.isSubmitting = false;
      }
    },
    
    // 返回首页
    handleGoHome() {
      uni.reLaunch({ url: '/pages/index/index' })
    },
    
    // Toast提示
    showToast(message) {
      this.$func.showToast(message)
    },
    
    // 判断是否显示作答显示组件
    shouldShowAnswerDisplay(question) {
      // 如果 question 为 undefined，返回 false
      if (!question) {
        return false
      }
      
      // 问答题和案例题不显示
      if (question.exam_type === 5 || question.exam_type === 6) {
        return false
      }
      
      // 答题模式全程隐藏（点击“看答案”除外）
      if (this.currentMode === 'normal' && !question.forceShowAnswer) {
        return false
      }
      
      // 学练模式：提交后或点击“看答案”后显示
      if (this.currentMode === 'learnPractice') {
        return question.is_submitted || question.forceShowAnswer
      }
      
      // 背题模式：直接显示
      if (this.currentMode === 'reviewOnly') {
        return true
      }
      
      return false
    },
    
    // 判断是否显示试题解析
    shouldShowAnalysis(question) {
      // 如果 question 为 undefined，返回 false
      if (!question) {
        return false
      }
      
      // 答题模式全程隐藏（点击“看答案”除外）
      if (this.currentMode === 'normal' && !question.forceShowAnswer) {
        return false
      }
      
      // 学练模式：提交后或点击“看答案”后显示
      if (this.currentMode === 'learnPractice') {
        return question.is_submitted || question.forceShowAnswer
      }
      
      // 背题模式：直接显示
      if (this.currentMode === 'reviewOnly') {
        return true
      }
      
      return false
    },
    // 判断是否显示做题笔记
    shouldShowComment(question) {
      // 如果 question 为 undefined，返回 false
      if (!question) {
        return false
      }
      
      // 答题模式全程隐藏
      if (this.currentMode === 'normal' && !question.forceShowAnswer) {
        return false
      }
          
      // 学练模式：提交后或点击"看答案"后显示
      if (this.currentMode === 'learnPractice') {
        return question.is_submitted || question.forceShowAnswer
      }
          
      // 背题模式：直接显示
      if (this.currentMode === 'reviewOnly') {
        return true
      }
          
      return false
    },
    
    // 微信小程序分享功能 - 好友分享
    onShareAppMessage(res) {
      const question = this.currentShareQuestion || this.currentQuestion
      const shareInfo = {
        title: '我正在做这道题，快来试试！',
        path: '/pages/index/index',
        imageUrl: ''
      }
        
      // 如果有题目信息，添加到分享标题和封面
      if (question) {
        // 优化分享标题：显示题目类型和题库名称
        const typeName = this.getQuestionTypeName(question.exam_type)
        const questionTitle = this.stripHtmlTags(question.title).substring(0, 30)
        shareInfo.title = `${typeName}：${questionTitle}${questionTitle.length >= 30 ? '...' : ''}`
          
        // 设置分享封面图
        if (question.cover_image) {
          shareInfo.imageUrl = question.cover_image
        }
          
        // 构造分享路径：跳转到首页，带上题库UID和题目UID参数
        if (this.questionParams && this.questionParams.uid) {
          const params = [
            `library_uid=${this.questionParams.uid}`,
            `question_uid=${question.uid}`,
            `questions_type=${this.questionParams.questions_type || 0}`
          ]
          shareInfo.path = `/pages/index/index?${params.join('&')}`
        }
      }
        
      // 记录分享事件（可选）

        
      return shareInfo
    },
  
  // 微信小程序分享功能 - 朋友圈分享
    onShareTimeline(res) {
      const question = this.currentShareQuestion || this.currentQuestion
      const shareInfo = {
        title: '我正在做这道题，快来试试！',
        query: '',
        imageUrl: ''
      }
        
      // 如果有题目信息，添加到分享标题和封面
      if (question) {
        // 优化分享标题
        const typeName = this.getQuestionTypeName(question.exam_type)
        const questionTitle = this.stripHtmlTags(question.title).substring(0, 30)
        shareInfo.title = `${typeName}：${questionTitle}${questionTitle.length >= 30 ? '...' : ''}`
          
        // 设置分享封面图
        if (question.cover_image) {
          shareInfo.imageUrl = question.cover_image
        }
          
        // 构造分享查询参数
        if (this.questionParams && this.questionParams.uid) {
          const params = [
            `library_uid=${this.questionParams.uid}`,
            `question_uid=${question.uid}`,
            `questions_type=${this.questionParams.questions_type || 0}`
          ]
          shareInfo.query = params.join('&')
        }
      }
        
      // 记录分享事件（可选）

        
      return shareInfo
    },
  
  // 加载更多题目（分块加载）
    loadMoreQuestions() {
      const remainingQuestions = examStore.state.remainingQuestions || [];
      if (remainingQuestions.length > 0) {
        const loadChunkSize = 5; // 每次加载5个题目
        const newQuestions = remainingQuestions.slice(0, loadChunkSize);
        const newRemainingQuestions = remainingQuestions.slice(loadChunkSize);
        
        // 合并到现有题目列表
        const currentQuestions = examStore.state.swiperList || [];
        const updatedQuestions = currentQuestions.concat(newQuestions);
        
        examStore.setSwiperList(updatedQuestions);
        examStore.setState({ remainingQuestions: newRemainingQuestions });
                
        // 强制触发响应式更新
        this.$forceUpdate();
      }
    },
  
  // 检查是否需要加载更多题目
    checkLoadMoreQuestions() {
      const currentIndex = this.swiperCurrentIndex;
      const currentListLength = this.swiperList.length;
      const remainingQuestions = examStore.state.remainingQuestions || [];
      
      // 当接近当前列表末尾时，加载更多题目
      if (currentIndex >= currentListLength - 2 && remainingQuestions.length > 0) {
        this.loadMoreQuestions();
      }
    },

    // ==================== 举一反三 ====================
    // 点击入口：VIP校验 → 拉取同知识点题
    async openExtension(question) {
      if (!question || !question.uid) return
      if (!checkVipStatusSync()) {
        this.showExtensionVipModal = true
        return
      }
      this.extensionSourceQuestion = question
      this.$set(this.extensionState, 'visible', true)
      this.$set(this.extensionState, 'loading', true)
      this.$set(this.extensionState, 'finished', false)
      this.$set(this.extensionState, 'list', [])
      this.$set(this.extensionState, 'index', 0)
      this.$set(this.extensionState, 'answers', {})
      this.$set(this.extensionState, 'results', {})
      try {
        const res = await this.$api.apiExtensionQuestions({ question_uid: question.uid })
        if (res && res.code === 1 && Array.isArray(res.data) && res.data.length) {
          const list = res.data.map(q => ({
            ...q,
            option: Array.isArray(q.option) ? q.option : []
          }))
          this.$set(this.extensionState, 'list', list)
        } else {
          this.$set(this.extensionState, 'visible', false)
          uni.showToast({ title: (res && res.msg) || '暂无同知识点的练习题', icon: 'none' })
        }
      } catch (e) {
        console.error('openExtension', e)
        this.$set(this.extensionState, 'visible', false)
        if (!this.$func.isRequestError(e)) {
          uni.showToast({ title: '加载失败，请稍后重试', icon: 'none' })
        }
      } finally {
        this.$set(this.extensionState, 'loading', false)
      }
    },
    handleExtensionVipModalClick(event) {
      if (event.index === 1) {
        uni.showToast({ title: '当前版本未提供会员功能', icon: 'none' })
      }
      this.showExtensionVipModal = false
    },
    closeExtension() {
      this.$set(this.extensionState, 'visible', false)
    },
    // 选择选项（未提交前可改）
    selectExtensionOption(opt) {
      const st = this.extensionState
      if (st.results[st.index] !== undefined) return // 已提交锁定
      const q = st.list[st.index]
      if (!q) return
      const check = opt.check
      let picked = (st.answers[st.index] || []).slice()
      if (q.exam_type === 2) {
        // 多选：切换选中
        const pos = picked.indexOf(check)
        if (pos > -1) picked.splice(pos, 1)
        else picked.push(check)
      } else {
        // 单选/判断：替换
        picked = [check]
      }
      this.$set(st.answers, st.index, picked)
    },
    // 提交当前扩展题并即时判分
    submitExtensionAnswer() {
      const st = this.extensionState
      const q = st.list[st.index]
      if (!q) return
      const picked = st.answers[st.index] || []
      if (!picked.length) {
        uni.showToast({ title: '请先选择答案', icon: 'none' })
        return
      }
      const correctSet = this.extensionAnswerSet(q.answer_str)
      const pickedSet = [...picked].sort().join(',')
      const isRight = pickedSet === correctSet
      this.$set(st.results, st.index, isRight)
    },
    extensionAnswerSet(answerStr) {
      if (!answerStr) return ''
      const cleaned = String(answerStr).replace(/[、,，\s]/g, '')
      const letters = cleaned
        .split('')
        .filter(c => /[A-Za-z]/i.test(c))
        .map(c => c.toUpperCase())
        .sort()
        .join(',')
      // 字母型答案（单选/多选）；非字母（如判断题"对/错"）回退原值
      return letters || cleaned
    },
    // 选项样式类
    extensionOptionClass(opt, oidx) {
      const st = this.extensionState
      const submitted = st.results[st.index] !== undefined
      const picked = st.answers[st.index] || []
      const cls = []
      if (picked.indexOf(opt.check) > -1) cls.push('extension-opt--selected')
      if (submitted) {
        const correctSet = this.extensionAnswerSet(st.list[st.index] ? st.list[st.index].answer_str : '')
        if (correctSet.split(',').indexOf(opt.check) > -1) cls.push('extension-opt--right')
        else if (picked.indexOf(opt.check) > -1) cls.push('extension-opt--wrong')
      }
      return cls
    },
    extensionOptionIcon(opt) {
      const st = this.extensionState
      if (st.results[st.index] === undefined) return ''
      const q = st.list[st.index]
      if (!q) return ''
      const correctSet = this.extensionAnswerSet(q.answer_str)
      const picked = st.answers[st.index] || []
      if (correctSet.split(',').indexOf(opt.check) > -1) return 'right'
      if (picked.indexOf(opt.check) > -1) return 'wrong'
      return ''
    },
    prevExtensionQuestion() {
      const st = this.extensionState
      if (st.index > 0) this.$set(st, 'index', st.index - 1)
    },
    nextExtensionQuestion() {
      const st = this.extensionState
      if (st.index < st.list.length - 1) this.$set(st, 'index', st.index + 1)
    },
    viewExtensionResult(idx) {
      const st = this.extensionState
      this.$set(st, 'finished', false)
      this.$set(st, 'index', idx)
    },
    finishExtension() {
      const st = this.extensionState
      const answered = Object.keys(st.results).length
      if (answered < st.list.length) {
        this.unfinishedConfirmContent = `还有${st.list.length - answered}题未作答，确定查看结果吗？`
        this.showUnfinishedConfirmModal = true
        return
      }
      this.$set(st, 'finished', true)
    },
    // 处理扩展练习未作答确认弹窗的点击事件
    handleUnfinishedConfirmClick(event) {
      this.showUnfinishedConfirmModal = false
      if (event.index === 1) this.$set(this.extensionState, 'finished', true)
    },
    restartExtension() {
      const q = this.extensionSourceQuestion
      this.$set(this.extensionState, 'finished', false)
      if (q) this.openExtension(q)
    },
    extensionStripTags(html) {
      if (!html) return ''
      return String(html).replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ').trim()
    },
  }
}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";
.common-question-container {
  width: 100%;
  height: 100vh;
  background-color: #F8F9FA;
}

.nav-title {
  flex: 1;
  text-align: center;
}

.nav-right {
  padding: 0 20rpx;
  font-size: 40rpx;
}

/* 确保导航栏显示 */
::v-deep .tn-nav-bar {
  height: 88rpx;
  line-height: 88rpx;
}

::v-deep .tn-nav-bar__content {
  height: 88rpx;
  line-height: 88rpx;
}

.question-area {
  height: calc(100vh - 180rpx);
}

.question-swiper {
  height: 100%;
}

.question-scroll-view {
  height: 100%;
  -webkit-overflow-scrolling: touch;
}

.question-content {
  padding-bottom: 120rpx;
}

.question-content--with-submit {
  padding-bottom: 200rpx;
}

.question-content--with-mock-footer {
  padding-bottom: 240rpx;
}

/* 窗口内占位符的加载态 */
.question-loading {
  height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.question-loading__text {
  margin-top: 20rpx;
  font-size: 26rpx;
  color: #999;
}

/* 移除动画样式 */

/* 页面加载动画样式 */
.page-loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 99999;
  transition: opacity 0.4s ease-in-out;
}

.loading-content {
  text-align: center;
}

/* 去掉入场淡入：v-show 已控制显隐，额外 opacity:0+0.4s 过渡会让已加载后仍空白一段 */
.question-area {
  opacity: 1;
  transform: none;
}

.question-area.content-loaded {
  opacity: 1;
  transform: none;
}

.question-header {
  border-radius: 16rpx;
}

.action-buttons {
  padding-top: 20rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  flex-wrap: nowrap;
  min-width: 0;
}

.action-buttons > view:nth-child(1) {
  display: flex;
  align-items: center;
  flex-wrap: nowrap;
  flex-shrink: 1;
  min-width: 0;
  margin-right: 10rpx;
}

.action-buttons > view:nth-child(2) {
  display: flex;
  align-items: center;
  flex-shrink: 0;
}

/* 题干顶栏操作：点赞/收藏胶囊（扩大热区、强化激活态），分享/纠错保持次要视觉 */
.q-action-group {
  display: flex;
  align-items: center;
  flex-shrink: 0;
}
.q-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 64rpx;
  padding: 0 16rpx;
  transition: all 0.2s ease;
}
.q-action + .q-action {
  margin-left: 12rpx;
}
.q-action__icon {
  font-size: 32rpx;
  line-height: 1;
  color: #8A94A6;
}
.q-action__text {
  margin-left: 8rpx;
  font-size: 30rpx;
  line-height: 1;
  color: #6B7280;
}
.q-action--pressed {
  opacity: 0.8;
}
/* 已点赞：红底红字，实心图标 */
.q-action--like.is-active {
  background: #FFF1F0;
  border-color: #FFD6D6;
}
.q-action--like.is-active .q-action__icon,
.q-action--like.is-active .q-action__text {
  color: #F04142;
}
/* 已收藏：金底金字，实心星标 */
.q-action--collect.is-active {
  background: #FFF8E6;
  border-color: #FFE4A8;
}
.q-action--collect.is-active .q-action__icon,
.q-action--collect.is-active .q-action__text {
  color: #ED9D00;
}
/* 分享/纠错：无底色次要按钮 */
.q-action--ghost {
  padding: 0 8rpx;
  border-color: transparent;
  background: transparent;
}
.q-action--ghost .q-action__icon,
.q-action--ghost .q-action__text {
  color: #8A94A6;
}
/* open-type=share 的原生 button：重置默认边框/底色/行高 */
.q-action--share {
  margin: 0;
  line-height: 1;
  font-size: inherit;
  background: transparent;
}
.q-action--share::after {
  border: none;
}
/* 计时器 */
.q-timer {
  flex-shrink: 1;
  min-width: 0;
  padding: 8rpx 16rpx;
  border-radius: 32rpx;
  background: #F7F8FA;
  font-size: 24rpx;
  color: #6B7280;
}

.action-btn {
  display: flex;
  align-items: center;
  padding: 8rpx 16rpx;
  border-radius: 8rpx;
  transition: all 0.3s;
  flex-shrink: 1;
  min-width: 0;
  white-space: nowrap;
  
  // 修复：将标签选择器 text 改为通用选择器
  .tn-icon-like,
  .tn-icon-like-fill,
  .tn-icon-star,
  .tn-icon-star-fill,
  .tn-icon-share,
  .tn-icon-topics {
    font-size: 30rpx;
  }
  
  .action-text {
    font-size: 26rpx;
    margin-left: 6rpx;
    color: #666666;
  }
  
  /* 移除:active伪类，使用小程序内置的hover-*属性代替 */
}

/* open-type=share 的原生 button：重置 button 默认底色/边框/行高，保持与其它 action-btn 一致 */
.action-btn.share-btn {
  background-color: transparent;
  border: none;
  height: auto;
  line-height: 1;
  font-size: inherit;
  margin: 0;
  padding: 8rpx 16rpx;
}

.action-btn.share-btn::after {
  border: none;
}

.action-buttons .tn-margin-left {
  margin-left: 8rpx;
}

.action-buttons .tn-margin-right {
  margin-right: 8rpx;
}

.component-wrapper {
  background-color: #FFFFFF;
}

.bottom-toolbar {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background-color: #FFFFFF;
  box-shadow: 0 -4rpx 20rpx rgba(0, 0, 0, 0.05);
  z-index: 100;
}

/* 宽窗下内容根与提交栏一起按内容列居中（组件内样式，app.wxss 的全局类进不到组件内部） */
@media (min-width: 750px) {
  .common-question-container {
    margin-left: auto;
    margin-right: auto;
    max-width: var(--app-column-width, 414px);
  }

  .bottom-toolbar {
    left: 0;
    right: 0;
    margin-left: auto;
    margin-right: auto;
    max-width: var(--app-column-width, 414px);
  }
}

.toolbar-submit-row {
  padding: 12rpx 20rpx 0;
  display: flex;
}
/* 提交按钮：整行等宽，避免 tn-button 百分比宽度在小程序端塌陷导致文字换行/挤压 */
.toolbar-submit {
  flex: 1;
  height: 72rpx;
  line-height: 72rpx;
  text-align: center;
  font-size: 28rpx;
  font-weight: 600;
  color: #FFFFFF;
  white-space: nowrap;
  background: #E83A30;
  border-radius: 12rpx;
}
.toolbar-submit--pressed {
  opacity: 0.85;
}

.toolbar-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 10rpx 20rpx;
  
  .toolbar-text {
    font-size: 24rpx;
    color: #666666;
    margin-top: 4rpx;
  }
}

/* 禁用状态样式 */
.toolbar-btn.disabled {
  opacity: 0.4;
  pointer-events: none;
}

.question-progress {
  margin: 18rpx 10rpx;
  font-size: 28rpx;
}

.mode-switch-popup {
  padding: 20rpx 0;
}

.popup-title {
  text-align: center;
  border-bottom: 1rpx solid #F0F0F0;
  padding-bottom: 20rpx;
}

.mode-list {
  padding-top: 20rpx;
}

.mode-item {
  display: flex;
  align-items: center;
  padding: 30rpx 20rpx;
  background-color: #F8F9FA;
  border-radius: 16rpx;
  transition: all 0.3s;
  
  &.active {
    background-color: var(--theme-main-lighter, #E6F7FF);
    border: 2rpx solid var(--theme-main, #42B476);
  }
  
  .mode-icon {
    width: 80rpx;
    height: 80rpx;
    background-color: #FFFFFF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20rpx;
  }
  
  .mode-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    
    .mode-name {
      font-size: 32rpx;
      margin-bottom: 8rpx;
    }
    
    .mode-desc {
      line-height: 1.5;
    }
  }
  
  .mode-check {
    font-size: 48rpx;
  }
}

// 点赞和收藏用户列表样式
.users-info-container {
  width: 100%;
  background-color: #f8f8f8;
  padding: 15rpx 20rpx;
  border-radius: 8rpx;
  
  .users-row {
    line-height: 1.6;
  }
}

// 结果模态框自定义内容样式
.result-content {
  padding: 40rpx 0;
  font-size: 28rpx;
  line-height: 1.5;
  text-align: left;
  white-space: pre-line;
}

// 结果模态框按钮样式
.result-buttons {
  display: flex;
  align-items: center;
  padding: 24rpx 0 0;
  margin-top: 24rpx;
}

.result-btn {
  flex: 1;
  min-width: 0;
  height: 78rpx;
  line-height: 78rpx;
  text-align: center;
  font-size: 28rpx;
  font-weight: 500;
  border-radius: 12rpx;
  white-space: nowrap;
}

.result-btn-primary {
  color: #ffffff;
}

.result-btn-gray {
  background: #F2F3F5;
  color: #333333;
}

.result-btn + .result-btn {
  margin-left: 16rpx;
}

.result-btn-hover {
  opacity: 0.85;
}

// 响应式适配
@media screen and (max-width: 375px) {
  .action-buttons {
    // 保持水平排列，不使用column
    
    .action-btn {
      padding: 6rpx 12rpx; // 减小按钮内边距
      
      // 修复：将标签选择器 text 改为通用选择器
      .tn-icon-like,
      .tn-icon-like-fill,
      .tn-icon-star,
      .tn-icon-star-fill,
      .tn-icon-share,
      .tn-icon-topics {
        font-size: 28rpx; // 减小图标大小
      }
      
      .action-text {
        font-size: 24rpx; // 减小文字大小
        margin-left: 4rpx; // 减小文字与图标间距
      }
    }
  }
}

/* 提交加载动画样式 */
.submit-loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.submit-loading-content {
  background-color: white;
  padding: 40rpx;
  border-radius: 16rpx;
  box-shadow: 0 4rpx 12rpx rgba(0, 0, 0, 0.15);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

/* 题目标题区域样式 */
.stem-plain-text {
  display: block;
  line-height: 1.7;
  word-break: break-word;
}

.question-title-area {
    padding: 20rpx;
  .question-header {
    
    .question-number {
      font-weight: bold;
      font-size: 32rpx;
      margin-right: 10rpx;
    }
    
    .question-type-tag {
      font-weight: bold;
      font-size: 28rpx;
      margin-right: 10rpx;
    }
    
    .question-score {
      color: #FF6B6B;
      font-size: 26rpx;
    }
  }
  
  .question-text {
    line-height: 1.6;
    font-size: 28rpx;
  }
}

.blogger {
    &__desc {
      line-height: 45rpx;
      
      &__label {
        padding: 0 20rpx;
        &--prefix {
          padding-right: 10rpx;
        }
      }
    }
  }

/* ==================== 举一反三面板 ==================== */
@keyframes extension-spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
.extension-panel {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: #F7F8FA;

  &__header {
    display: flex;
    align-items: center;
    padding: 28rpx 32rpx 16rpx;
    background: #FFFFFF;
  }

  &__title {
    font-size: 34rpx;
    font-weight: 700;
    color: #1A1A1A;
  }

  &__progress {
    margin-left: auto;
    margin-right: 24rpx;
  }

  &__progress-text {
    font-size: 26rpx;
    color: var(--theme-main, #01BEFF);
    font-weight: 600;
  }

  &__close {
    width: 56rpx;
    height: 56rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
  }

  &__bar {
    height: 6rpx;
    background: #E9EEF3;
  }

  &__bar-inner {
    height: 100%;
    background: linear-gradient(90deg, var(--theme-main, #01BEFF) 0%, var(--theme-main-dark, #0F8FE0) 100%);
    transition: width 0.3s ease;
  }

  &__loading {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }

  &__loading-icon {
    font-size: 56rpx;
    color: var(--theme-main, #01BEFF);
    animation: extension-spin 1s linear infinite;
  }

  &__loading-text {
    margin-top: 20rpx;
    font-size: 26rpx;
    color: #999;
  }

  &__body {
    flex: 1;
    min-height: 0;
  }

  &__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20rpx 32rpx;
    background: #FFFFFF;
    border-top: 1rpx solid #EEF1F4;
  }

  &__footer-btns {
    display: flex;
    justify-content: space-between;
    gap: 24rpx;
    padding: 30rpx 8rpx 10rpx;
  }
}

.extension-nav-btn {
  flex: 1;
  height: 80rpx;
  margin: 0 8rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 40rpx;
  background: #FFFFFF;
  border: 1rpx solid #D6E0EA;
  font-size: 28rpx;
  color: #333;

  text {
    margin: 0 4rpx;
  }

  &--primary {
    background: linear-gradient(135deg, var(--theme-main, #01BEFF) 0%, var(--theme-main-dark, #0F8FE0) 100%);
    color: #FFFFFF;
    border: none;
    font-weight: 600;
  }

  &--disabled {
    opacity: 0.4;
  }
}

.extension-btn {
  flex: 1;
  height: 80rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 40rpx;
  font-size: 28rpx;

  &--ghost {
    background: #FFFFFF;
    border: 1rpx solid #D6E0EA;
    color: #333;
  }

  &--primary {
    background: linear-gradient(135deg, var(--theme-main, #01BEFF) 0%, var(--theme-main-dark, #0F8FE0) 100%);
    color: #FFFFFF;
    font-weight: 600;
  }
}

/* 答题区 */
.extension-q {
  padding: 24rpx 32rpx;

  &__meta {
    display: flex;
    align-items: center;
    margin-bottom: 16rpx;
  }

  &__type {
    font-size: 26rpx;
    color: var(--theme-main, #01BEFF);
    font-weight: 600;
  }

  &__feedback {
    margin-left: auto;
    font-size: 26rpx;
    font-weight: 700;

    &--right { color: #52c41a; }
    &--wrong { color: #ff4d4f; }
  }

  &__title {
    font-size: 30rpx;
    line-height: 1.6;
    color: #1A1A1A;
    background: #FFFFFF;
    padding: 24rpx;
    border-radius: 16rpx;
  }

  &__options {
    margin-top: 20rpx;
  }

  &__analysis {
    margin-top: 24rpx;
    background: #FFFFFF;
    border-radius: 16rpx;
    padding: 24rpx;
  }

  &__answer-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    font-size: 26rpx;
    padding-bottom: 16rpx;
    border-bottom: 1rpx dashed #EEF1F4;
  }

  &__answer-label {
    color: #999;
  }

  &__answer-value {
    color: #52c41a;
    font-weight: 700;
    margin-right: 32rpx;
  }

  &__answer-mine {
    color: #666;
  }

  &__analysis-body {
    margin-top: 16rpx;
    font-size: 26rpx;
    color: #555;
    line-height: 1.7;
  }

  &__analysis-title {
    display: block;
    font-weight: 700;
    color: #1A1A1A;
    margin-bottom: 8rpx;
  }
}

.extension-opt {
  display: flex;
  align-items: center;
  padding: 22rpx 24rpx;
  margin-bottom: 16rpx;
  background: #FFFFFF;
  border: 1rpx solid #EEF1F4;
  border-radius: 14rpx;

  &__check {
    width: 48rpx;
    height: 48rpx;
    line-height: 48rpx;
    text-align: center;
    border-radius: 50%;
    background: #F0F3F7;
    color: #666;
    font-size: 26rpx;
    font-weight: 600;
    flex-shrink: 0;
    margin-right: 18rpx;
  }

  &__title {
    flex: 1;
    font-size: 28rpx;
    color: #333;
    line-height: 1.5;
  }

  &__icon {
    font-size: 34rpx;
    margin-left: 12rpx;

    &--right { color: #52c41a; }
    &--wrong { color: #ff4d4f; }
  }

  &--selected {
    border-color: var(--theme-main, #01BEFF);
    background: var(--theme-main-lighter, #F0FAFF);

    .extension-opt__check {
      background: var(--theme-main, #01BEFF);
      color: #FFFFFF;
    }
  }

  &--right {
    border-color: #52c41a;
    background: #F3FBF0;

    .extension-opt__check {
      background: #52c41a;
      color: #FFFFFF;
    }
  }

  &--wrong {
    border-color: #ff4d4f;
    background: #FEF2F2;

    .extension-opt__check {
      background: #ff4d4f;
      color: #FFFFFF;
    }
  }
}

/* 结果统计 */
.extension-result {
  padding: 40rpx 32rpx;
  text-align: center;

  &__emoji {
    font-size: 80rpx;
  }

  &__title {
    display: block;
    margin-top: 12rpx;
    font-size: 34rpx;
    font-weight: 700;
    color: #1A1A1A;
  }

  &__stats {
    display: flex;
    justify-content: space-around;
    margin: 36rpx 0;
    background: #FFFFFF;
    border-radius: 16rpx;
    padding: 30rpx 0;
  }

  &__stat {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  &__num {
    font-size: 44rpx;
    font-weight: 700;
    color: #1A1A1A;

    &--right { color: #52c41a; }
    &--wrong { color: #ff4d4f; }
    &--rate { color: var(--theme-main, #01BEFF); }
  }

  &__label {
    margin-top: 8rpx;
    font-size: 24rpx;
    color: #999;
  }

  &__list {
    background: #FFFFFF;
    border-radius: 16rpx;
    overflow: hidden;
  }

  &__item {
    display: flex;
    align-items: center;
    padding: 24rpx 28rpx;
    border-bottom: 1rpx solid #F2F4F7;

    &:last-child { border-bottom: none; }
  }

  &__item-mark {
    width: 40rpx;
    font-size: 30rpx;
    font-weight: 700;
    text-align: center;

    &--right { color: #52c41a; }
    &--wrong { color: #ff4d4f; }
  }

  &__item-index {
    width: 40rpx;
    font-size: 26rpx;
    color: #999;
  }

  &__item-title {
    flex: 1;
    font-size: 26rpx;
    color: #333;
    margin-left: 12rpx;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  &__item-arrow {
    font-size: 24rpx;
    color: #C4CCD4;
    margin-left: 12rpx;
  }
}
</style>
