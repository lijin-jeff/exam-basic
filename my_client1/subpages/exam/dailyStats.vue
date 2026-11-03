<template>
  <view class="stats-wrap" :style="themeVars">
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
            每日一练
          </text>
        </view>
      </tn-nav-bar>
	  </view>

    <scroll-view scroll-y class="main-scroll" :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <!-- 加载态 -->
      <view v-if="loading" class="center-tip">
        <tn-loading mode="spinner" text="加载中..." :color="mainColor" />
      </view>

      <template v-else-if="statsData">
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
            :storage-key="'myQuestionLibList'+(selectedCategoryUid||'')"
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

        <view class="subject-spacer" style="height: 100rpx"></view>

        <!-- Hero 卡片（带设置入口） -->
        <view class="hero-card">
          <view class="hero-setting-btn" @click="openSettingsPopup"><text class="tn-icon tn-icon-set" /></view>
          <view class="hero-decor hero-decor--top" />
          <view class="hero-decor hero-decor--bottom" />
          <view class="hero-streak">
            <view class="hero-streak__line1">
              连续打卡 <text class="hero-streak__num">{{ statsData.streak_days }}</text> 天，累计 <text class="hero-streak__num">{{ statsData.total_checkin || 0 }}</text> 天
            </view>
            <view class="hero-streak__line2">
              <view class="hero-streak__avatars">
                <template v-if="heroAvatars.length">
                  <image
                    v-for="(a, hi) in heroAvatars"
                    :key="hi"
                    :src="a"
                    class="hero-streak__avatar"
                    mode="aspectFill"
                    :style="{ left: rpxSize(hi * 26), 'z-index': 3 - hi }"
                  />
                </template>
                <template v-else>
                  <view class="hero-streak__avatar hero-streak__avatar--1" />
                  <view class="hero-streak__avatar hero-streak__avatar--2" />
                  <view class="hero-streak__avatar hero-streak__avatar--3" />
                </template>
                <text class="hero-streak__avatar-more">···</text>
              </view>
              <text class="hero-streak__crowd">{{ statsData.month_user_count || 0 }} 人已成功打卡</text>
            </view>
          </view>
          <view class="hero-title">每日一练</view>
          <view class="hero-sub">每天 {{ settingsData.questionCount || 10 }} 道题，轻松巩固知识点</view>
          <view class="hero-stats">
            <view class="hero-stat">
              <view class="hero-stat__num">{{ statsData.total_practice_times }}</view>
              <view class="hero-stat__label">总练习</view>
            </view>
            <view class="hero-stat">
              <view class="hero-stat__num">{{ statsData.overall_accuracy }}%</view>
              <view class="hero-stat__label">正确率</view>
            </view>
            <view class="hero-stat">
              <view class="hero-stat__num">{{ statsData.total_checkin }}</view>
              <view class="hero-stat__label">总打卡</view>
            </view>
          </view>
          <view class="hero-btn-wrap">
            <view
              class="hero-btn"
              :class="{ 'is-done': statsData.today_completed }"
              @click="goPractice"
            >
              {{ statsData.today_completed ? '今日您已打卡' : '开始练习' }}
            </view>
          </view>
        </view>

          <!-- 快捷入口 -->
          <view class="card">
            <view class="card-header">
              <text class="card-title">学习工具</text>
            </view>
            <view class="card-body">
              <view class="quick-entry">
                <view class="quick-entry__item" @click="goPage('/subpages/examError/questionError')">
                  <view class="quick-entry__icon icon-1"><text class="tn-icon tn-icon-notebook" /></view>
                  <view class="quick-entry__label">错题本</view>
                </view>
                <view class="quick-entry__item" @click="goPage('/subpages/examCollection/questionCollection')">
                  <view class="quick-entry__icon icon-2"><text class="tn-icon tn-icon-star-fill" /></view>
                  <view class="quick-entry__label">收藏题</view>
                </view>
                <view class="quick-entry__item" @click="goPage('/subpages/examHistory/examinationHistory')">
                  <view class="quick-entry__icon icon-3"><text class="tn-icon tn-icon-menu-list" /></view>
                  <view class="quick-entry__label">答题历史</view>
                </view>
              </view>
            </view>
          </view>

          <!-- 打卡日历 -->
          <view class="calendar-card">
            <view class="calendar-header">
              <view class="calendar-title">打卡日历</view>
              <view class="calendar-nav">
                <view class="calendar-nav-btn" :class="{ disabled: calendarLoading }" @click="!calendarLoading && prevMonth()"><text class="tn-icon tn-icon-left" /></view>
                <view class="calendar-nav-label">{{ yearMonthLabel }}</view>
                <view class="calendar-nav-btn" :class="{ disabled: calendarLoading }" @click="!calendarLoading && nextMonth()"><text class="tn-icon tn-icon-right" /></view>
              </view>
            </view>
            <!-- 月份切换时的局部 loading 遮罩（不影响其他卡片） -->
            <view v-if="calendarLoading" class="calendar-loading-mask">
              <tn-loading mode="circle" :color="mainColor" />
            </view>
            <view class="calendar-weekdays">
              <text v-for="w in weekLabels" :key="w" class="calendar-weekday">{{ w }}</text>
            </view>
            <view class="calendar-days">
              <view
                v-for="(d, i) in calendarCells"
                :key="i"
                class="calendar-day"
                :class="{
                  empty: !d || !d.day,
                  'status-empty': d && d.status === 'empty' && !d.canMakeUp,
                  'status-done': d && d.status === 'done',
                  'status-today': d && d.status === 'today',
                  'status-makeup': d && d.canMakeUp,
                }"
                @click="handleDayClick(d)"
              >
                <text v-if="d && d.day" class="calendar-day__num">{{ d.day }}</text>
                <text v-if="d && d.canMakeUp" class="calendar-day__badge">补</text>
              </view>
            </view>
            <view class="calendar-legend">
              <view class="calendar-legend__item">
                <text class="calendar-legend__dot calendar-legend__dot--done" />
                <text>已打卡</text>
              </view>
              <view class="calendar-legend__item">
                <text class="calendar-legend__dot calendar-legend__dot--empty" />
                <text>未打卡</text>
              </view>
              <view class="calendar-legend__item">
                <text class="calendar-legend__dot calendar-legend__dot--makeup" />
                <text>可补卡</text>
              </view>
              <view class="calendar-legend__item">
                <text class="calendar-legend__dot calendar-legend__dot--today" />
                <text>今天</text>
              </view>
            </view>
          </view>

          <!-- 打卡排行 -->
          <view class="card leaderboard-card">
            <view class="card-header">
              <view class="leaderboard-title-row">
                <text class="card-title">排行榜</text>
                <text class="leaderboard-question tn-icon tn-icon-help" @click="showLeaderboardRule" />
              </view>
              <text class="leaderboard-update">每日0点更新</text>
            </view>
            <view v-if="statsData.leaderboard && statsData.leaderboard.length" class="leaderboard-list">
              <view v-for="(item, li) in statsData.leaderboard" :key="item.rank" class="leaderboard-row">
                <view :class="['leaderboard-medal', 'leaderboard-medal--' + item.rank]">
                  <text class="leaderboard-medal__num">{{ item.rank }}</text>
                  <view :class="['leaderboard-medal__ribbon', 'leaderboard-medal__ribbon--l', 'leaderboard-medal__ribbon--' + item.rank]" />
                  <view :class="['leaderboard-medal__ribbon', 'leaderboard-medal__ribbon--r', 'leaderboard-medal__ribbon--' + item.rank]" />
                </view>
                <image v-if="item.avatar" :src="item.avatar" class="leaderboard-avatar" mode="aspectFill" @error="onAvatarError(li)" />
                <view v-else class="leaderboard-avatar leaderboard-avatar--fallback" />
                <text class="leaderboard-name">{{ item.nickname || '用户' }}</text>
                <text class="leaderboard-days">{{ item.checkin_days }}天</text>
                <text class="leaderboard-qcount">{{ item.total_questions }}道</text>
              </view>
            </view>
            <tn-empty v-else mode="list" text="暂无排行数据" />
          </view>

          <!-- 最近练习 -->
          <view class="card">
            <view class="card-header">
              <text class="card-title">最近练习</text>
              <text class="card-more" @click="goPage('/subpages/examHistory/examinationHistory?questions_type=3&uid=' + libraryUid)">全部 <text class="tn-icon tn-icon-right" /></text>
            </view>
            <view class="record-list">
              <tn-empty v-if="!statsData.recent_records || statsData.recent_records.length === 0" mode="list" text="暂无练习记录" />
              <view
                v-for="(r, idx) in statsData.recent_records"
                :key="idx"
                class="record-item"
                @click="goRecordDetail(r)"
              >
                <view class="record-row1">
                  <text class="record-row1__title">{{ r.title || '每日一练' }}</text>
                  <text class="record-row1__accuracy" :class="accuracyClass(r.accuracy)">{{ r.accuracy }}%</text>
                </view>
                <view class="record-row2">
                  <text>{{ r.day_label }}{{ getWeekText(r.date_str, r.week_label) ? ' ' + getWeekText(r.date_str, r.week_label) : '' }} · {{ r.question_count }}题 · {{ formatDuration(r.duration) }} · 答对{{ r.correct }}题 · 答错{{ r.error }}题</text>
                </view>
              </view>
            </view>
          </view>

          <view class="bottom-space" />
      </template>

      <!-- 首屏未取到数据（未登录/请求失败）：给出空态与重试入口，避免整页留白 -->
      <view v-else class="empty-state">
        <tn-empty mode="list" text="暂无数据" />
        <view class="empty-state__retry" :style="{ color: mainColor, borderColor: mainColor }" @click="retryLoad">重新加载</view>
      </view>

      <!-- 打卡设置弹窗（图鸟 tn-popup） -->
      <tn-popup v-model="showSettingsPopup" mode="bottom" height="80%" :mask-closeable="true" :border-radius="24">
        <view class="settings-popup">
          <view class="settings-popup__header">
            <view class="settings-popup__title"><text class="tn-icon tn-icon-set" /> 打卡设置</view>
            <text class="settings-popup__close tn-icon tn-icon-close" @click="showSettingsPopup = false" />
          </view>

          <view class="section-title">每日题量</view>
          <view class="count-selector">
            <view
              v-for="cnt in countOptions"
              :key="cnt"
              class="count-option"
              :class="{ active: settingsData.questionCount === cnt }"
              @click="settingsData.questionCount = cnt"
            >{{ cnt }}题</view>
          </view>

          <view class="section-title">出题策略</view>
          <view class="strategy-list">
            <view
              v-for="s in strategyOptions"
              :key="s.value"
              class="strategy-card"
              :class="{ active: settingsData.strategy === s.value }"
              @click="handleStrategySelect(s.value)"
            >
              <view class="strategy-card__icon"><text class="tn-icon" :class="s.icon" /></view>
              <view class="strategy-card__info">
                <view class="strategy-card__name">
                  {{ s.name }}
                  <text v-if="isVipStrategy(s.value)" class="strategy-card__vip-tag">会员</text>
                </view>
                <view class="strategy-card__desc">{{ s.desc }}</view>
              </view>
              <view class="strategy-card__check">
                <text
                  class="tn-icon"
                  :class="settingsData.strategy === s.value ? 'tn-icon-check' : 'tn-icon-circle'"
                  :style="{ color: settingsData.strategy === s.value ? mainColor : '#CCCCCC' }"
                />
              </view>
            </view>
          </view>

          <view class="section-title">做题模式</view>
          <view class="strategy-list">
            <view
              v-for="m in examModeOptions"
              :key="m.value"
              class="strategy-card"
              :class="{ active: settingsData.examMode === m.value }"
              @click="settingsData.examMode = m.value"
            >
              <view class="strategy-card__icon"><text class="tn-icon" :class="m.icon" /></view>
              <view class="strategy-card__info">
                <view class="strategy-card__name">{{ m.name }}</view>
                <view class="strategy-card__desc">{{ m.desc }}</view>
              </view>
              <view class="strategy-card__check">
                <text
                  class="tn-icon"
                  :class="settingsData.examMode === m.value ? 'tn-icon-check' : 'tn-icon-circle'"
                  :style="{ color: settingsData.examMode === m.value ? mainColor : '#CCCCCC' }"
                />
              </view>
            </view>
          </view>

          <view class="section-title">提醒</view>
          <view class="settings-section">
            <view class="settings-item">
              <view class="settings-item__info">
                <view class="settings-item__name">打卡提醒</view>
                <view class="settings-item__desc">每日定时推送练习提醒</view>
              </view>
              <tn-switch :value="settingsData.reminderOn" :size="40" :activeColor="mainColor" @change="toggleReminder" />
            </view>
            <picker
              v-if="settingsData.reminderOn"
              mode="time"
              :value="settingsData.reminderTime"
              @change="onReminderTimeChange"
            >
              <view class="settings-item">
                <view class="settings-item__info">
                  <view class="settings-item__name">提醒时间</view>
                  <view class="settings-item__desc">每天在该时间推送提醒</view>
                </view>
                <view class="reminder-time-pill">
                  <text class="reminder-time-pill__icon tn-icon tn-icon-clock" />
                  <text class="reminder-time-pill__text">{{ settingsData.reminderTime }}</text>
                  <text class="reminder-time-pill__arrow tn-icon tn-icon-right" />
                </view>
              </view>
            </picker>
          </view>

          <view class="save-btn-wrap">
            <view
              class="popup-btn popup-btn--gradient"
              hover-class="popup-btn--pressed"
              @click="doSaveSettings"
            >保存</view>
          </view>
        </view>
      </tn-popup>

      <!-- 排行榜规则弹窗（图鸟 tn-popup） -->
      <tn-popup v-model="showLeaderboardRulePopup" mode="center" width="560rpx" :mask-closeable="true" :border-radius="24">
        <view class="rule-popup">
          <view class="rule-popup__title">排行榜规则</view>
          <view class="rule-popup__list">
            <view class="rule-popup__item">
              <text class="rule-popup__num">1</text>
              <text class="rule-popup__text">根据最近30天做题情况进行排序</text>
            </view>
            <view class="rule-popup__item">
              <text class="rule-popup__num">2</text>
              <text class="rule-popup__text">优先按照打卡天数排序，天数相同则按照做题数量排序</text>
            </view>
            <view class="rule-popup__item">
              <text class="rule-popup__num">3</text>
              <text class="rule-popup__text">排行榜每日0点更新</text>
            </view>
          </view>
          <view
            class="popup-btn"
            hover-class="popup-btn--pressed"
            @click="showLeaderboardRulePopup = false"
          >知道了</view>
        </view>
      </tn-popup>

      <!-- 开始练习确认弹窗（图鸟 tn-popup） -->
      <tn-popup v-model="showPracticeConfirmPopup" mode="center" width="560rpx" :mask-closeable="true" :border-radius="24">
        <view class="rule-popup">
          <view class="rule-popup__title">开始每日一练</view>
          <view class="practice-confirm__tip">确认开始今天的练习吗？</view>
          <view class="practice-confirm__info">
            <view class="practice-confirm__row">
              <text class="practice-confirm__label">题量</text>
              <text class="practice-confirm__val">{{ settingsData.questionCount || 10 }} 题</text>
            </view>
            <view class="practice-confirm__row">
              <text class="practice-confirm__label">策略</text>
              <text class="practice-confirm__val">{{ getStrategyLabel(settingsData.strategy) }}</text>
            </view>
            <view class="practice-confirm__row">
              <text class="practice-confirm__label">模式</text>
              <text class="practice-confirm__val">{{ getModeLabel(settingsData.examMode) }}</text>
            </view>
            <view v-if="settingsData.strategy !== 0" class="practice-confirm__notice">
              <text class="practice-confirm__notice-text"><text class="tn-icon tn-icon-pushpin" /> 所选策略题目不足时，将随机选题补齐至 {{ settingsData.questionCount || 10 }} 题</text>
            </view>
          </view>
          <view class="practice-confirm__btns">
            <view
              class="practice-confirm__btn practice-confirm__btn--cancel"
              hover-class="practice-confirm__btn--pressed"
              @click="showPracticeConfirmPopup = false"
            >取消</view>
            <view
              class="practice-confirm__btn practice-confirm__btn--primary"
              hover-class="practice-confirm__btn--pressed"
              @click="confirmPractice"
            >开始练习</view>
          </view>
        </view>
      </tn-popup>

      <!-- VIP 功能提示弹窗 -->
      <tn-modal
        v-model="showVipModal"
        :width="'75%'"
        title="VIP功能"
        content="此出题策略为VIP专享功能，开通VIP会员即可使用"
        :button="[
          { text: '暂不开通', backgroundColor: '#F5F5F5', fontColor: '#333333' },
          { text: '立即开通', backgroundColor: mainColor, fontColor: '#FFFFFF' }
        ]"
        :maskCloseable="false"
        @click="handleVipModalClick"
        @cancel="showVipModal = false"
      />
      <!-- 今日已完成提示（图鸟 tn-modal） -->
      <tn-modal
        v-model="showCompletedModal"
        title="提示"
        content="您今日已完成打卡，可以进行其他练习"
        :button="dailyCompletedButtons"
        @click="onCompletedModalClick"
      />
      <!-- 补卡确认（图鸟 tn-modal） -->
      <tn-modal
        v-model="showMakeUpModal"
        title="补卡确认"
        :content="'确定要补卡 ' + makeupDate + ' 吗？需完成当日练习题目后才记为打卡，补卡不计算' + integralName + '。'"
        :button="makeUpModalButtons"
        @click="onMakeUpModalClick"
      />
    </scroll-view>
  </view>
</template>

<script>
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
import request from '@/util/request'
import appConfig from '@/util/appConfig'
import { checkVipStatusSync, isUserLoggedIn } from '@/util/userStore.js'

export default {
  name: 'DailyPracticeStats',
  components: { SubjectTabsManager },
  mixins: [template_page_mixin],
  data() {
    return {
      libraryUid: '',
      yearMonth: '',
      loading: true,          // 首屏加载（控制整页骨架/loading）
      calendarLoading: false, // 月份切换时只控制日历区域
      statsData: null,
      // 单独存当月日历数据，月份切换只更新这块
      calendarData: {
        days_in_month: 0,
        calendar: {},
      },
      // ===== 科目切换相关（抄自 examHistory 最小集）=====
      selectedCategoryUid: uni.getStorageSync('selectedCategoryUid'),
      myQuestionLibList: [],
      questionLibList: [],
      showSubjectPopup: false,
      currentSubjectIndex: 0,
      scrollList: [],
      loadingQuestionLib: false,
      mainColor: getApp().globalData.mainColor || '#42B476',
      // ===== 设置弹窗 =====
      showSettingsPopup: false,
      showLeaderboardRulePopup: false,
      showPracticeConfirmPopup: false,
      showVipModal: false,
      // 确认弹窗（图鸟 tn-modal）
      showCompletedModal: false,
      showMakeUpModal: false,
      makeupDate: '',
      // 租户配置的需 VIP 策略列表（loadSettings 下发；兜底 [1,2,3]）
      vipStrategies: [1, 2, 3],
      // 设置数据（从 vuex 或后端配置初始化）
      settingsData: {
        questionCount: 10,
        strategy: 0,
        examMode: 'learnPractice',
        reminderOn: false,
        reminderTime: '20:00',
        autoWrongBook: true,
        autoSave: true,
      },
      countOptions: [5, 10, 20, 30, 50],
      examModeOptions: [
        { value: 'normal', name: '答题模式', icon: 'tn-icon-edit-write', desc: '模拟真实考试，答题后不可修改答案，全程隐藏解析' },
        { value: 'learnPractice', name: '学练结合', icon: 'tn-icon-book', desc: '答完一题即可查看解析和笔记，适合边做边学' },
        { value: 'reviewOnly', name: '背题模式', icon: 'tn-icon-eye', desc: '直接显示全部答案和解析，适合快速复习记忆' },
      ],
      strategyOptions: [
        { value: 0, name: '随机抽取', icon: 'tn-icon-dice-five', desc: '从题库中随机抽取题目' },
        { value: 1, name: '错题优先', icon: 'tn-icon-notebook-fill', desc: '优先抽取错题和收藏题' },
        { value: 2, name: '收藏优先', icon: 'tn-icon-star-fill', desc: '优先抽取用户收藏的题目' },
        { value: 3, name: '错题+收藏混合', icon: 'tn-icon-menu-sorts', desc: '错题和收藏题混合抽取' },
      ],
      weekLabels: ['日', '一', '二', '三', '四', '五', '六'],
    }
  },
  computed: {
    // tn-modal 按钮
    dailyCompletedButtons() {
      return [{ text: '好的', backgroundColor: this.mainColor, fontColor: '#FFFFFF' }]
    },
    makeUpModalButtons() {
      return [
        { text: '算了', fontColor: '#8d8d8d', plain: true },
        { text: '去补卡', backgroundColor: this.mainColor, fontColor: '#FFFFFF' },
      ]
    },
    integralName() { return getApp().globalData.integralName || '积分' },
    // 订阅模板列表（App 启动时已拉取存 Vuex）
    subscribeTemplates() {
      return this.$store.state.vuex_subscribe_templates || []
    },
    yearMonthLabel() {
      if (!this.yearMonth) return ''
      const [y, m] = this.yearMonth.split('-')
      return `${y}年${parseInt(m)}月`
    },
    // Hero 区"打卡氛围"头像：取排行榜前 3 位有效头像
    heroAvatars() {
      const lb = (this.statsData && this.statsData.leaderboard) || []
      return lb.map(i => i.avatar).filter(Boolean).slice(0, 3)
    },
    calendarCells() {
      if (!this.statsData || !this.calendarData.days_in_month) return []
      const [y, m] = this.yearMonth.split('-').map(Number)
      const firstDay = new Date(y, m - 1, 1)
      let startWeek = firstDay.getDay() // 0=周日
      const daysInMonth = this.calendarData.days_in_month
      const calMap = this.calendarData.calendar || {}
      const cells = []
      for (let i = 0; i < startWeek; i++) cells.push(null)
      const now = new Date()
      const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`
      const todayTs = new Date(todayStr).getTime() // 今天 0 点时间戳
      for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${this.yearMonth}-${String(d).padStart(2, '0')}`
        const done = !!calMap[dateStr]
        const isToday = dateStr === todayStr
        const dayTs = new Date(dateStr).getTime()
        // 能否补卡：过去日期 + 未打卡 + 在 7 天窗口内
        const daysDiff = Math.floor((todayTs - dayTs) / 86400000)
        const canMakeUp = !isToday && !done && daysDiff > 0 && daysDiff <= 7
        const status = isToday ? 'today' : (done ? 'done' : 'empty')
        cells.push({ day: d, done, isToday, status, canMakeUp })
      }
      return cells
    },
  },
  onLoad(opts) {
    this.libraryUid = opts.library_uid || ''
    this.yearMonth = opts.year_month || this._getYM()
    // 恢复用户科目列表 → 加载完后拉统计数据 + 设置
    this.restoreUserSubjects().finally(() => {
      this._subjectsInited = true
      this.loadData()
      this.loadSettings()
    })
  },
  onShow() {
    // onLoad 首次恢复科目时由 restoreUserSubjects 自行拉数据，避免重复请求
    if (!this._subjectsInited) return
    // 未登录进本页：首屏接口 401 跳登录，登录成功后 navigateBack 回到本页实例仍在但数据为空，
    // 且下面的科目同步分支不会触发（列表未变），不补拉就永远白屏
    if (!this.statsData && !this.loading && isUserLoggedIn()) {
      this.retryLoad()
      return
    }
    // 首页/其他页面可能已修改科目列表，每次显示时静默同步（不清空当前数据，避免闪屏）
    const savedCategoryUid = uni.getStorageSync('selectedCategoryUid')
    const categoryChanged = savedCategoryUid && String(savedCategoryUid) !== String(this.selectedCategoryUid)
    if (categoryChanged) this.selectedCategoryUid = savedCategoryUid
    const savedList = uni.getStorageSync('myQuestionLibList' + (this.selectedCategoryUid || ''))
    if (Array.isArray(savedList) && savedList.length > 0
      && (categoryChanged || JSON.stringify(savedList) !== JSON.stringify(this.myQuestionLibList))) {
      this.myQuestionLibList = savedList
      this.updateScrollList()
      // 当前选中科目可能已被删除/换考试类型，重新对齐 libraryUid
      const cur = this.myQuestionLibList[this.currentSubjectIndex]
      const newUid = (cur && (cur.id || cur.uid)) || (this.myQuestionLibList[0] && (this.myQuestionLibList[0].id || this.myQuestionLibList[0].uid)) || ''
      if (newUid && (categoryChanged || String(newUid) !== String(this.libraryUid))) {
        this.libraryUid = newUid
        this.currentSubjectIndex = this.myQuestionLibList.findIndex(s => String(s.id || s.uid) === String(newUid))
        if (this.currentSubjectIndex < 0) this.currentSubjectIndex = 0
        this.yearMonth = this._getYM()
        this.loadData()
        return
      }
    }

    // —— 答题完成返回后静默刷新 ——
    // 标记由 commonQuestion._handleDailyResultConfirm 在 navigateBack 前写入
    // 刷新内容：Hero 累计打卡/正确率 + 当前月日历（今日格子变成已打卡状态）
    // silent=true：不显示 loading，避免返回首页时闪屏
    const refreshKey = 'daily_refresh_needed_' + (this.libraryUid || '')
    const refreshAt = uni.getStorageSync(refreshKey)
    if (refreshAt && (Date.now() - refreshAt < 30 * 60 * 1000)) {
      uni.removeStorageSync(refreshKey)
      // 重置月份为当前月（用户可能在上月视图里答完题）
      this.yearMonth = this._getYM()
      this.loadData(true)
      // 同步刷新设置（题库策略/题数可能因 VIP 状态变化需要重新拉）
      this.loadSettings()
    }
  },
  watch: {},
  methods: {
    goBack() { uni.navigateBack() },
    goHome() { uni.reLaunch({ url: '/pages/index/index' }) },
    _getYM(offset = 0) {
      const d = new Date()
      d.setMonth(d.getMonth() + offset)
      return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`
    },
    // 上一月：setMonth 自动处理跨年/跨月（如 2026-01 → 2025-12）
    prevMonth() {
      const [y, m] = this.yearMonth.split('-').map(Number)
      const d = new Date(y, m - 1, 1) // 0-based: m-1 就是当前月，setMonth(d.getMonth() - 1) 会回到上一月
      d.setMonth(d.getMonth() - 1)
      this.yearMonth = this._fmtYM(d)
      this.loadCalendarOnly()
    },
    // 下一月
    nextMonth() {
      const [y, m] = this.yearMonth.split('-').map(Number)
      const d = new Date(y, m - 1, 1)
      d.setMonth(d.getMonth() + 1)
      this.yearMonth = this._fmtYM(d)
      this.loadCalendarOnly()
    },
    // 把 Date 格式化成 "YYYY-MM"
    _fmtYM(date) {
      return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`
    },
    // 首屏重来一遍：科目恢复（libraryUid 可能因未登录没取到）+ 统计 + 设置
    retryLoad() {
      this.restoreUserSubjects().finally(() => {
        this.loadData()
        this.loadSettings()
      })
    },
    async loadData(silent = false) {
      if (!silent) this.loading = true
      try {
        const res = await this.$api.apiDailyStats({
          library_uid: this.libraryUid,
          year_month: this.yearMonth,
        })
        if (res.code === 1) {
          // 累计统计（Hero 卡片用，跟月份无关，全程不重拉）
          this.statsData = {
            streak_days: res.data.streak_days,
            total_checkin: res.data.total_checkin,
            total_practice_times: res.data.total_practice_times,
            overall_accuracy: res.data.overall_accuracy,
            month_user_count: res.data.month_user_count,
            recent_records: res.data.recent_records,
            today_completed: !!(res.data.today_completed ?? false),
            leaderboard: Array.isArray(res.data.leaderboard)
              ? res.data.leaderboard.map(item => ({ ...item, avatar: this._normalizeAvatar(item.avatar) }))
              : [],
          }
          // 当月日历数据（月份切换时只更新这块）
          this.calendarData = {
            days_in_month: res.data.days_in_month,
            calendar: res.data.calendar,
          }
        }
      } catch (e) {
        if (!silent && !this.$func.isRequestError(e)) uni.showToast({ title: '网络错误', icon: 'none' })
      } finally {
        if (!silent) this.loading = false
      }
    },
    // 月份切换专用：只更新 calendarData，Hero/累计值不动
    async loadCalendarOnly() {
      this.calendarLoading = true
      try {
        const res = await this.$api.apiDailyStats({
          library_uid: this.libraryUid,
          year_month: this.yearMonth,
        })
        if (res.code === 1) {
          // Vue 响应式替换，calendarCells computed 自动重算
          this.calendarData = {
            days_in_month: res.data.days_in_month,
            calendar: res.data.calendar,
          }
          // 打卡人数随月份变化
          if (this.statsData) {
            this.statsData.month_user_count = res.data.month_user_count
          }
        }
      } catch (e) {
        if (!this.$func.isRequestError(e)) uni.showToast({ title: '网络错误', icon: 'none' })
      } finally {
        this.calendarLoading = false
      }
    },
    // 从后端读取用户自定义设置（没有自定义则返回租户默认）
    async loadSettings() {
      try {
        const res = await this.$api.apiDailyUserSettings()
        if (res.code === 1 && res.data) {
          this.settingsData.questionCount = res.data.question_count ?? 10
          this.settingsData.strategy = res.data.strategy ?? 0
          if (res.data.exam_mode) this.settingsData.examMode = res.data.exam_mode
          this.settingsData.hasCustom = res.data.has_custom ?? false
          this.settingsData.followTenant = res.data.follow_tenant ?? true
          // 租户配置的 VIP 策略列表（0-随机抽取恒免费，后端已过滤）
          if (Array.isArray(res.data.vip_strategies)) {
            this.vipStrategies = res.data.vip_strategies
          }
        }
      } catch (e) {}
      // 提醒时间仅本地保存（后端不存）；开关态先取本地做乐观初值
      const cached = uni.getStorageSync('daily_practice_settings')
      if (cached) {
        if (cached.reminderOn !== undefined) this.settingsData.reminderOn = cached.reminderOn
        if (cached.reminderTime) this.settingsData.reminderTime = cached.reminderTime
      }
      // 开关态以后端订阅记录为权威纠正：旧版本 toggle 纯本地，存在"显示已开启但从未真正订阅"
      // 的脏状态，cron 扫不到 → 提醒永不触发。进页面回读一次，让 UI 不再骗人。
      this._syncReminderFromServer()
    },
    // 打卡提醒订阅模板 ID（全局共享池，取前 3 个，与 countdown 一致）
    _reminderTmplIds() {
      return (this.subscribeTemplates || []).slice(0, 3).map(t => t.template_id).filter(Boolean)
    },
    _saveReminderLocal() {
      uni.setStorageSync('daily_practice_settings', {
        reminderOn: this.settingsData.reminderOn,
        reminderTime: this.settingsData.reminderTime,
      })
    },
    // 从后端回读真实订阅态（权威）。注意：apiGetSubscribeStatus 会把 related_id=0 误判为
    // 缺参而 reject，故这里直接用 request.get 绕过校验；query 参数须包在 config.params 里。
    _syncReminderFromServer() {
      request.get('api/subscribe/status', { params: { type: 'daily_practice' } }).then(res => {
        if (res && res.code === 1 && res.data) {
          this.settingsData.reminderOn = res.data.is_followed === 1
          this._saveReminderLocal()
        }
      }).catch(() => {})
    },
    toggleReminder() {
      const target = !this.settingsData.reminderOn
      // 关闭：直接通知后端删除订阅记录
      if (!target) {
        this.$api.apiSubscribe({ type: 'daily_practice', related_id: 0, subscribe_status: 0 })
          .then(res => {
            if (res && res.code === 1) {
              this.settingsData.reminderOn = false
              this._saveReminderLocal()
              this.$func.showToast('已关闭打卡提醒')
            } else {
              this._syncReminderFromServer()
            }
          })
          .catch(() => this._syncReminderFromServer())
        return
      }
      // 开启：走微信订阅授权。传 isSubscribed:true 抑制 handleSubscribeMessage 内部的
      // fire-and-forget apiCall，改由 successCallback 自己订阅并以后端结果定态，避免竞态。
      const tmplIds = this._reminderTmplIds()
      if (!tmplIds.length) {
        this.$func.showToast('暂无可用的订阅模板，请联系管理员')
        return
      }
      this.$func.handleSubscribeMessage({
        tmplIds,
        apiCall: this.$api.apiSubscribe,
        apiParams: { type: 'daily_practice', related_id: 0, subscribe_status: 1 },
        isSubscribed: true,
        successCallback: (result) => {
          this.$api.apiSubscribe({
            type: 'daily_practice',
            related_id: 0,
            subscribe_status: 1,
            subscribe_results: JSON.stringify((result && result.subscribeResults) || {}),
          }).then(res => {
            if (res && res.code === 1) {
              this.settingsData.reminderOn = true
              this._saveReminderLocal()
            } else {
              this._syncReminderFromServer()
            }
          }).catch(() => this._syncReminderFromServer())
        },
        failCallback: () => this._syncReminderFromServer(),
      })
    },
    onReminderTimeChange(e) {
      this.settingsData.reminderTime = e.detail.value
      this._saveReminderLocal()
    },
    // 每日续订：一次性订阅每次授权仅可推送一次，故用户每天点"开始练习"时静默续一天授权。
    // 必须在 tap 同步栈调用；不弹引导、不打断，complete 里再跳转。
    // 关键：授权 accept 后必须回写后端把 is_pushed 归 0，否则 cron（只扫 is_pushed=0）永远推不到。
    _renewDailySubscribe(cb) {
      if (!this.settingsData.reminderOn) { cb(); return }
      const tmplIds = this._reminderTmplIds()
      if (!tmplIds.length) { cb(); return }
      uni.requestSubscribeMessage({
        tmplIds,
        success: (res) => {
          const results = {}
          let accepted = false
          for (const id in res) {
            if (id === 'errMsg') continue
            results[id] = res[id]
            if (['accept', 'acceptWithAudio', 'acceptWithAlert'].indexOf(res[id]) >= 0) accepted = true
          }
          if (accepted) {
            this.$api.apiSubscribe({
              type: 'daily_practice',
              related_id: 0,
              subscribe_status: 1,
              subscribe_results: JSON.stringify(results),
            }).catch(() => {})
          }
          cb()
        },
        fail: () => cb(),
      })
    },
    // 打卡设置弹窗入口
    // 🔑 修复竞态：必须等 loadSettings 完成后再弹窗。否则用户先点"20题"，
    // 迟到的接口响应会把 questionCount 覆盖回库里的旧值(10)，保存时丢配置
    async openSettingsPopup() {
      await this.loadSettings()
      this.showSettingsPopup = true
    },
    async doSaveSettings() {
      try {
        const res = await this.$api.apiDailySaveUserSettings({
          question_count: this.settingsData.questionCount,
          strategy: this.settingsData.strategy,
          exam_mode: this.settingsData.examMode,
        })
        // 后端拦截非会员选 VIP 策略（HTTP 200 + code=0，拦截器不 reject，需手动判断）
        if (!res || res.code !== 1) {
          if (res && res.code === 0 && this.isVipStrategy(this.settingsData.strategy)) {
            this.showVipModal = true
          } else {
            uni.showToast({ title: (res && res.msg) || '保存失败', icon: 'none' })
          }
          return
        }
        uni.setStorageSync('daily_practice_settings', {
          reminderOn: this.settingsData.reminderOn,
          reminderTime: this.settingsData.reminderTime,
        })
        uni.showToast({ title: '保存成功', icon: 'success' })
        this.showSettingsPopup = false
      } catch (e) {
        if (!this.$func.isRequestError(e)) uni.showToast({ title: '保存失败', icon: 'none' })
      }
    },
    showLeaderboardRule() {
      this.showLeaderboardRulePopup = true
    },
    // ===== 出题策略 VIP 限制 =====
    isVipStrategy(val) {
      return this.vipStrategies.includes(val)
    },
    handleStrategySelect(val) {
      // 免费策略或已是会员：直接切换
      if (!this.isVipStrategy(val) || checkVipStatusSync()) {
        this.settingsData.strategy = val
        return
      }
      this.showVipModal = true
    },
    handleVipModalClick(event) {
      if (event.index === 1) {
        uni.showToast({ title: '当前版本未提供会员功能', icon: 'none' })
      }
      this.showVipModal = false
    },
    getStrategyLabel(val) {
      const opt = this.strategyOptions.find(s => s.value === val)
      return opt ? opt.name : '随机抽取'
    },
    getModeLabel(val) {
      const opt = this.examModeOptions.find(m => m.value === val)
      return opt ? opt.name : '学练结合'
    },
    onCompletedModalClick() {
      this.showCompletedModal = false
    },
    onMakeUpModalClick(e) {
      this.showMakeUpModal = false
      if (e && Number(e.index) === 1 && this.makeupDate) this._doMakeUp(this.makeupDate)
    },
    goPractice() {
      // 后端 stats 返回的 today_completed=true 表示今日已提交过（= 已完成打卡）
      if (this.statsData.today_completed) {
        this.showCompletedModal = true
        return
      }
      this.showPracticeConfirmPopup = true
    },
    confirmPractice() {
      this.showPracticeConfirmPopup = false
      // 一次性订阅每天需重新授权：借"开始练习"这次 tap 静默续订，complete 后再跳转
      const mode = this.settingsData.examMode || 'learnPractice'
      const go = () => uni.navigateTo({ url: `/subpages/exam/daily?library_uid=${this.libraryUid}&exam_mode=${mode}` })
      this._renewDailySubscribe(go)
    },
    goPage(url) {
      uni.navigateTo({ url })
    },
    goRecordDetail(r) {
      if (!r || !r.uid) return
      uni.navigateTo({ url: `/subpages/examHistory/history/analysis?uid=${r.uid}&examination_uid=${this.libraryUid}` })
    },
    // 头像相对路径（如 uploads/xxx）拼接 baseUrl，已是完整 URL 或空值则原样返回
    _normalizeAvatar(avatar) {
      if (!avatar) return ''
      if (/^(https?:)?\/\//.test(avatar) || avatar.startsWith('data:')) return avatar
      return appConfig.baseUrl + (avatar.startsWith('/') ? avatar.slice(1) : avatar)
    },
    // 头像加载失败时清空，回退到占位底色
    onAvatarError(index) {
      const list = this.statsData && this.statsData.leaderboard
      if (!list || !list[index]) return
      this.$set(list[index], 'avatar', '')
    },
    // ========== 科目切换相关（最小集）==========
    updateScrollList() {
      this.scrollList = this.myQuestionLibList.map(s => ({
        id: s.id || s.uid,
        name: s.name || s.title || '未知科目',
      }))
    },
    restoreUserSubjects() {
      return new Promise((resolve) => {
        try {
          const savedCategoryUid = uni.getStorageSync('selectedCategoryUid')
          const libUid = this.libraryUid || uni.getStorageSync('knowledgeCurrentSubjectUid')
          if (savedCategoryUid) this.selectedCategoryUid = savedCategoryUid
          const savedList = uni.getStorageSync('myQuestionLibList' + (this.selectedCategoryUid || ''))
          if (savedList && Array.isArray(savedList) && savedList.length > 0) {
            this.myQuestionLibList = savedList
            // 同步到全局 knowledge key，与首页对齐
            uni.setStorageSync('knowledgeMySubjects', savedList)
            const uids = (savedList || []).map(s => s.library_uid || s.id || s.uid).filter(Boolean)
            uni.setStorageSync('knowledgeCategoryUids', uids)
            this.updateScrollList()
            // 优先用持久化的 tab 索引恢复选中，其次回退到 libraryUid 匹配
            const savedTabIndex = uni.getStorageSync('selectedTabIndex' + (this.selectedCategoryUid || ''))
            let newIndex = -1
            if (savedTabIndex !== '' && savedTabIndex !== null && typeof savedTabIndex !== 'undefined') {
              newIndex = parseInt(savedTabIndex)
              if (newIndex >= this.myQuestionLibList.length) newIndex = -1
            }
            if (newIndex < 0 && libUid) {
              newIndex = this.myQuestionLibList.findIndex(s =>
                String(s.library_uid || '') === String(libUid) || String(s.id || s.uid) === String(libUid)
              )
            }
            if (newIndex >= 0) this.currentSubjectIndex = newIndex
            if (this.myQuestionLibList[this.currentSubjectIndex]) {
              this.libraryUid = this.myQuestionLibList[this.currentSubjectIndex].library_uid || this.myQuestionLibList[this.currentSubjectIndex].id || this.myQuestionLibList[this.currentSubjectIndex].uid
              uni.setStorageSync('knowledgeCurrentSubjectUid', this.libraryUid)
            }
            resolve()
          } else {
            this.loadQuestionLibList().then(resolve).catch(resolve)
          }
        } catch (e) {
          resolve()
        }
      })
    },
    async loadQuestionLibList() {
      this.loadingQuestionLib = true
      try {
        const res = await this.$api.apiTenantQuestionLibLists({ pageSize: 200 })
        if (res.code === 1 && res.data?.list?.length) {
          this.questionLibList = res.data.list
          // 取前 5 个当默认"我的科目"
          if (!this.myQuestionLibList.length) {
            this.myQuestionLibList = this.questionLibList.slice(0, 5)
            this.updateScrollList()
          }
          // 如果 libraryUid 为空，取第一个
          if (!this.libraryUid && this.myQuestionLibList[0]) {
            this.libraryUid = this.myQuestionLibList[0].library_uid || this.myQuestionLibList[0].id || this.myQuestionLibList[0].uid
          }
        }
      } catch (e) {}
      this.loadingQuestionLib = false
    },
    showSubjectManager() {
      this.loadQuestionLibList()
      this.showSubjectPopup = true
    },
    onSubjectTabChange(index) {
      this.currentSubjectIndex = index
      // 持久化当前 tab 索引，与首页 tabChange 对齐
      uni.setStorageSync('selectedTabIndex' + this.selectedCategoryUid, index)
      if (this.myQuestionLibList[index]) {
        this.libraryUid = this.myQuestionLibList[index].library_uid || this.myQuestionLibList[index].id || this.myQuestionLibList[index].uid
        uni.setStorageSync('knowledgeCurrentSubjectUid', this.libraryUid)
        // 切科目 → 整页数据重拉
        this.yearMonth = this._getYM()
        this.loading = true
        this.loadData()
      }
    },
    handleSubjectsSave(subjects) {
      this.myQuestionLibList = [...subjects]
      this.updateScrollList()
      const key = 'myQuestionLibList' + (this.selectedCategoryUid || '')
      uni.setStorageSync(key, subjects)
      // 与首页/其他页面一致，同步全局 key，保证知识点库等下游页面口径统一
      uni.setStorageSync('knowledgeMySubjects', subjects)
      const uids = (subjects || []).map(s => s.library_uid || s.id || s.uid).filter(Boolean)
      uni.setStorageSync('knowledgeCategoryUids', uids)
    },
    handleSubjectsAdd(subject, subjects) {
      this.handleSubjectsSave(subjects)
    },
    handleSubjectsRemove(index, subjects) {
      this.handleSubjectsSave(subjects)
      if (this.currentSubjectIndex >= subjects.length) {
        this.currentSubjectIndex = Math.max(0, subjects.length - 1)
      }
      if (subjects[this.currentSubjectIndex]) {
        this.libraryUid = subjects[this.currentSubjectIndex].library_uid || subjects[this.currentSubjectIndex].id || subjects[this.currentSubjectIndex].uid
        this.loading = true
        this.loadData()
      }
    },
    // 点击日历格子：过去 7 天内未打卡 → 补卡；其他 → 提示
    handleDayClick(d) {
      if (!d || !d.day) return
      const dateStr = `${this.yearMonth}-${String(d.day).padStart(2, '0')}`
      if (d.canMakeUp) {
        // 可补卡日期（7 天窗口内）
        this._confirmMakeUp(dateStr)
      } else if (d.status === 'empty' && !d.isToday) {
        // 不可补卡的过去日期（超过 7 天）
        uni.showToast({ title: '超过补卡天数限制（仅可补最近 7 天）', icon: 'none' })
      } else if (d.status === 'empty' && d.isToday) {
        uni.showToast({ title: '今天还没打卡，快去完成每日一练吧！', icon: 'none' })
      } else if (d.done) {
        uni.showToast({ title: `${dateStr} 已打卡`, icon: 'none' })
      }
    },
    // 弹补卡确认框
    _confirmMakeUp(dateStr) {
      this.makeupDate = dateStr
      this.showMakeUpModal = true
    },
    // 跳转补卡答题页：由 daily.vue 调 makeUp 接口选题+预插"进行中"记录，完成提交后才记打卡
    _doMakeUp(dateStr) {
      const mode = this.settingsData.examMode || 'learnPractice'
      uni.navigateTo({
        url: `/subpages/exam/daily?library_uid=${this.libraryUid}&makeup_date=${dateStr}&exam_mode=${mode}`,
      })
    },
    // 由 date_str(YYYY-MM-DD) 计算星期，返回"星期日"~"星期六"
    // 用 split + new Date(y, m-1, d) 数字构造，规避 iOS/Safari 无法解析日期字符串的问题
    getWeekText(dateStr, fallback) {
      let idx = -1
      if (dateStr && typeof dateStr === 'string' && dateStr.indexOf('-') > 0) {
        const parts = dateStr.split('-')
        const y = parseInt(parts[0], 10)
        const mo = parseInt(parts[1], 10)
        const da = parseInt(parts[2], 10)
        if (y && mo && da) idx = new Date(y, mo - 1, da).getDay()
      }
      // 兜底：用后端 week_label，%7 同时兼容 0-6(新) 与 1-7(旧ISO,周日=7)
      if (idx < 0) {
        const wl = parseInt(fallback, 10)
        if (!isNaN(wl)) idx = wl % 7
      }
      if (idx < 0 || idx > 6) return ''
      return '星期' + this.weekLabels[idx]
    },
    formatDuration(sec) {
      if (!sec) return '--'
      const m = Math.floor(sec / 60)
      const s = sec % 60
      return `${m}分${s > 0 ? s + '秒' : ''}`
    },
    accuracyClass(acc) {
      if (acc >= 80) return 'text-success'
      if (acc >= 60) return 'text-warning'
      return 'text-danger'
    },
  },
}
</script>

<style lang="scss" scoped>
@import "@/scss/custom_nav_bar.scss";
.stats-wrap { min-height: 100vh; background: #F7F8FA; }
.main-scroll { height: 100vh; }
.center-tip { padding-top: 200rpx; display: flex; justify-content: center; }
.empty-state { padding-top: 120rpx; display: flex; flex-direction: column; align-items: center; }
.empty-state__retry {
  margin-top: 24rpx;
  padding: 12rpx 48rpx;
  border: 2rpx solid;
  border-radius: 40rpx;
  font-size: 28rpx;
}
.bottom-space { height: 48rpx; }

/* ============ 固定顶部科目切换 ============ */
.subject-manager-fixed {
  position: fixed;
  left: 0;
  right: 0;
  z-index: 99;
  background: #fff;
  box-shadow: 0 2rpx 12rpx rgba(0,0,0,0.04);
}
.subject-spacer {
  flex-shrink: 0;
}

/* ============ Hero 卡片 ============ */
.hero-card {
  background: linear-gradient(135deg, var(--theme-main-soft, #8B9BF0) 0%, var(--theme-main, #667EEA) 100%);
  border-radius: 32rpx;
  padding: 48rpx 40rpx;
  color: #fff;
  margin: 24rpx;
  position: relative;
  overflow: hidden;
}
.hero-setting-btn {
  position: absolute;
  top: 24rpx;
  right: 24rpx;
  width: 56rpx;
  height: 56rpx;
  border-radius: 50%;
  background: rgba(255,255,255);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28rpx;
  color: var(--theme-main, #667EEA);
  z-index: 3;
}
.hero-setting-btn:active {
  background: rgba(255,255,255,0.35);
}
.hero-decor {
  position: absolute;
  border-radius: 50%;
  background: rgba(255,255,255,0.1);
}
.hero-decor--top {
  top: -40rpx; right: -40rpx;
  width: 200rpx; height: 200rpx;
}
.hero-decor--bottom {
  bottom: -60rpx; left: -30rpx;
  width: 160rpx; height: 160rpx;
  background: rgba(255,255,255,0.08);
}
.hero-streak {
  display: flex;
  gap: 8rpx;
  font-size: 24rpx;
  margin-bottom: 16rpx;
  position: relative;
  z-index: 1;
}
.hero-streak {
  display: flex;
  flex-direction: column;
  gap: 12rpx;
  margin-bottom: 28rpx;
  position: relative;
  z-index: 1;
}
.hero-streak__line1 {
  font-size: 28rpx;
  color: rgba(255,255,255,0.9);
  line-height: 1.5;
}
.hero-streak__num {
  font-size: 40rpx;
  font-weight: 800;
  color: #fff;
  margin: 0 4rpx;
}
.hero-streak__line2 {
  display: flex;
  gap: 16rpx;
}
.hero-streak__avatars {
  display: flex;
  position: relative;
  height: 40rpx;
}
.hero-streak__avatar {
  width: 40rpx;
  height: 40rpx;
  border-radius: 50%;
  background: rgba(255,255,255,0.25);
  border: 2rpx solid rgba(255,255,255,0.5);
  position: absolute;
  top: 0;
}
.hero-streak__avatar--1 { left: 0;   z-index: 3; }
.hero-streak__avatar--2 { left: 26rpx; z-index: 2; }
.hero-streak__avatar--3 { left: 52rpx; z-index: 1; }
.hero-streak__avatar-more {
  margin-left: 80rpx;
  font-size: 22rpx;
  color: rgba(255,255,255,0.6);
  letter-spacing: 2rpx;
}
.hero-streak__crowd {
  font-size: 24rpx;
  color: rgba(255,255,255,0.85);
}
.hero-title {
  font-size: 48rpx;
  font-weight: 700;
  margin-bottom: 8rpx;
  position: relative;
  z-index: 1;
}
.hero-sub {
  font-size: 24rpx;
  opacity: 0.85;
  margin-bottom: 32rpx;
  position: relative;
  z-index: 1;
}
.hero-stats {
  display: flex;
  gap: 32rpx;
  position: relative;
  z-index: 1;
}
.hero-stat { text-align: center; flex: 1; }
.hero-stat__num {
  font-size: 40rpx;
  font-weight: 700;
}
.hero-stat__label {
  font-size: 22rpx;
  opacity: 0.8;
  margin-top: 4rpx;
}
.hero-btn-wrap { margin-top: 40rpx; position: relative; z-index: 1; }
.hero-btn {
  background: #fff;
  color: var(--theme-main, #667EEA);
  text-align: center;
  padding: 24rpx;
  border-radius: 48rpx;
  font-weight: 600;
  font-size: 30rpx;
  box-shadow: 0 8rpx 24rpx rgba(0,0,0,0.15);
}
.hero-btn.is-done {
  background: rgba(34, 197, 94, 0.12);
  color: #22C55E;
  box-shadow: none;
  border: 2rpx solid rgba(34, 197, 94, 0.3);
}

/* ============ 通用卡片 ============ */
.card {
  background: #fff;
  border-radius: 24rpx;
  margin: 0 24rpx 24rpx;
  overflow: hidden;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 28rpx 32rpx 16rpx;
}
.card-title { font-size: 30rpx; font-weight: 600; color: #333; }
.card-more { font-size: 26rpx; color: #999; }
.card-body { padding: 0 32rpx 28rpx; }

/* ============ 快捷入口 ============ */
.quick-entry {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24rpx;
}
.quick-entry__item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12rpx;
}
.quick-entry__icon {
  width: 88rpx; height: 88rpx;
  border-radius: 24rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 40rpx;
  color: #fff;
}
.icon-1 { background: linear-gradient(135deg, #667EEA, #764BA2); }
.icon-2 { background: linear-gradient(135deg, #F093FB, #F5576C); }
.icon-3 { background: linear-gradient(135deg, #4FACFE, #00F2FE); }
.icon-4 { background: linear-gradient(135deg, #43E97B, #38F9D7); }
.quick-entry__label { font-size: 22rpx; color: #666; }

/* ============ 日历 ============ */
.calendar-card {
  background: #fff;
  border-radius: 24rpx;
  padding: 32rpx;
  margin: 0 24rpx 24rpx;
  position: relative;
  overflow: hidden;
}
/* 月份切换 loading 遮罩 */
.calendar-loading-mask {
  position: absolute;
  inset: 0;
  background: rgba(255, 255, 255, 0.75);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10;
  border-radius: 24rpx;
}
.calendar-nav-btn.disabled {
  opacity: 0.5;
  pointer-events: none;
}
.calendar-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24rpx;
}
.calendar-title { font-size: 30rpx; font-weight: 600; color: #333; }
.calendar-nav { display: flex; align-items: center; gap: 24rpx; }
.calendar-nav-btn {
  width: 48rpx; height: 48rpx;
  border-radius: 50%;
  background: #F5F6FA;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28rpx;
  color: #666;
}
.calendar-nav-label { font-size: 26rpx; font-weight: 500; color: #333; }
.calendar-weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  text-align: center;
  margin-bottom: 16rpx;
}
.calendar-weekday { font-size: 22rpx; color: #999; }
.calendar-days {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 4rpx;
}
.calendar-day {
  aspect-ratio: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 26rpx;
  border-radius: 12rpx;
  color: #333;
}
.calendar-day__num {
  font-size: 26rpx;
  line-height: 1;
}
/* ========== 状态背景 + 数字颜色 ========== */
/* 未打卡：极淡灰底 + 灰字 */
.calendar-day.status-empty {
  background: #F3F4F6;
}
.calendar-day.status-empty .calendar-day__num {
  color: #B0B3B8;
}
/* 已打卡：淡绿底 + 深绿字（最常见） */
.calendar-day.status-done {
  background: #DCFCE7;
}
.calendar-day.status-done .calendar-day__num {
  color: #16A34A;
  font-weight: 600;
}
/* 今天（未打卡）：深紫实底 + 白字 */
.calendar-day.status-today {
  background: var(--theme-main, #667EEA);
}
.calendar-day.status-today .calendar-day__num {
  color: #fff;
  font-weight: 700;
}
/* 今天且已打卡 → 仍是深紫底最醒目，不覆盖 */
.calendar-day.empty {
  visibility: hidden;
}
/* 可补卡：淡橙底 + 右下"补"角标（在 7 天补卡窗口内） */
.calendar-day.status-makeup {
  background: #FEF3C7;
  position: relative;
}
.calendar-day.status-makeup .calendar-day__num {
  color: #D97706;
}
.calendar-day__badge {
  position: absolute;
  right: -4rpx;
  bottom: -4rpx;
  font-size: 16rpx;
  line-height: 1;
  padding: 4rpx 6rpx;
  border-radius: 6rpx 0 6rpx 0;
  background: #F59E0B;
  color: #fff;
  font-weight: 600;
}
.calendar-legend__dot--makeup { background: #FEF3C7; border: 1rpx solid #F59E0B; }
.calendar-legend {
  display: flex;
  justify-content: center;
  gap: 32rpx;
  margin-top: 24rpx;
  padding-top: 24rpx;
  border-top: 1rpx solid #F0F0F0;
  font-size: 22rpx;
  color: #999;
}
.calendar-legend__item {
  display: flex;
  align-items: center;
  gap: 8rpx;
}
.calendar-legend__dot {
  width: 20rpx; height: 20rpx;
  border-radius: 4rpx;
}
.calendar-legend__dot--done  { background: #DCFCE7; border: 1rpx solid #16A34A; }
.calendar-legend__dot--empty { background: #F3F4F6; border: 1rpx solid #D1D5DB; }
.calendar-legend__dot--today { background: var(--theme-main, #667EEA); }

/* ============ 打卡排行榜 ============ */
.leaderboard-card { padding: 24rpx 28rpx; }
.leaderboard-title-row { display: flex; align-items: center; gap: 10rpx; }
.leaderboard-question {
  width: 32rpx; height: 32rpx;
  border-radius: 50%;
  background: #F3F4F6;
  color: #9CA3AF;
  font-size: 22rpx;
  display: flex; align-items: center; justify-content: center;
}
.leaderboard-update { font-size: 22rpx; color: #9CA3AF; }
.leaderboard-list { display: flex; flex-direction: column; gap: 28rpx; padding: 20rpx 0 8rpx; }
.leaderboard-row {
  display: flex;
  align-items: center;
  gap: 16rpx;
  position: relative;
}
.leaderboard-medal {
  position: relative;
  width: 56rpx; height: 56rpx;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4rpx 12rpx rgba(0,0,0,0.12);
}
.leaderboard-medal__num { font-size: 30rpx; font-weight: 900; color: #fff; }
.leaderboard-medal__ribbon {
  position: absolute;
  bottom: -18rpx;
  width: 0; height: 0;
  border-left: 14rpx solid transparent;
  border-right: 14rpx solid transparent;
}
.leaderboard-medal__ribbon--l {
  left: 6rpx;
  transform: rotate(-20deg);
}
.leaderboard-medal__ribbon--r {
  right: 6rpx;
  transform: rotate(20deg);
}
.leaderboard-medal--1 { background: linear-gradient(135deg, #FFD700, #F59E0B); }
.leaderboard-medal--2 { background: linear-gradient(135deg, #E5E7EB, #9CA3AF); }
.leaderboard-medal--3 { background: linear-gradient(135deg, #F59E0B, #B45309); }
.leaderboard-medal__ribbon--1 { border-top: 18rpx solid #F97316; }
.leaderboard-medal__ribbon--2 { border-top: 18rpx solid #3B82F6; }
.leaderboard-medal__ribbon--3 { border-top: 18rpx solid #92400E; }
.leaderboard-avatar {
  width: 64rpx; height: 64rpx;
  border-radius: 50%;
  flex-shrink: 0;
  background: #F3F4F6;
}
.leaderboard-avatar--fallback { background: linear-gradient(135deg, #E5E7EB, #D1D5DB); }
.leaderboard-name {
  flex: 1;
  font-size: 28rpx;
  color: #1F2937;
  font-weight: 500;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.leaderboard-days {
  width: 96rpx;
  flex-shrink: 0;
  text-align: right;
  font-size: 26rpx;
  color: var(--theme-main, #667EEA);
  font-weight: 700;
}
.leaderboard-qcount {
  width: 96rpx;
  flex-shrink: 0;
  text-align: right;
  font-size: 26rpx;
  color: #6B7280;
}

/* ============ 数据概览条 ============ */
.stats-bar {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rpx;
  background: #E8E8E8;
  border-radius: 24rpx;
  overflow: hidden;
  margin: 0 24rpx 24rpx;
}
.stats-bar__item {
  background: #fff;
  padding: 28rpx 16rpx;
  text-align: center;
}
.stats-bar__num {
  font-size: 36rpx;
  font-weight: 700;
  color: #333;
}
.stats-bar__label {
  font-size: 22rpx;
  color: #999;
  margin-top: 4rpx;
}

/* ============ 最近练习 ============ */
.record-list { padding: 0 32rpx 8rpx; }
.empty-tip {
  padding: 48rpx 0;
  text-align: center;
  font-size: 26rpx;
  color: #999;
}
.record-item {
  padding: 24rpx 0;
  border-bottom: 1rpx solid #F0F0F0;
}
.record-item:last-child { border-bottom: none; }
.record-row1 {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10rpx;
}
.record-row1__title {
  flex: 1;
  font-size: 28rpx;
  font-weight: 600;
  color: #333;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  margin-right: 16rpx;
}
.record-row1__accuracy {
  font-size: 28rpx;
  font-weight: 700;
  flex-shrink: 0;
}
.record-row1__accuracy.text-success { color: #52C41A; }
.record-row1__accuracy.text-warning { color: #FAAD14; }
.record-row1__accuracy.text-danger { color: #FF4D4F; }
.record-row2 {
  font-size: 22rpx;
  color: #999;
  line-height: 1.4;
}

/* ============ 设置 Tab ============ */
.section-title {
  font-size: 22rpx;
  color: #999;
  padding: 16rpx 32rpx;
  letter-spacing: 2rpx;
}
.settings-section {
  background: #fff;
  border-radius: 24rpx;
  margin: 0 24rpx 24rpx;
  overflow: hidden;
}
.settings-item {
  display: flex;
  align-items: center;
  padding: 28rpx 32rpx;
  border-bottom: 1rpx solid #F0F0F0;
}
.settings-item:last-child { border-bottom: none; }
.settings-item__info { flex: 1; }
.settings-item__name {
  font-size: 28rpx;
  color: #333;
  margin-bottom: 4rpx;
}
.settings-item__desc {
  font-size: 22rpx;
  color: #999;
}

/* 题量选择 */
.count-selector {
  display: flex;
  gap: 16rpx;
  flex-wrap: wrap;
  padding: 0 32rpx 24rpx;
}
.count-option {
  padding: 12rpx 28rpx;
  border: 2rpx solid #E0E0E0;
  border-radius: 40rpx;
  font-size: 24rpx;
  background: #fff;
  color: #666;
}
.count-option.active {
  background: rgba(102,126,234,0.1);
  border-color: var(--theme-main, #667EEA);
  color: var(--theme-main, #667EEA);
  font-weight: 600;
}

/* 出题策略 */
.strategy-list { padding: 0 24rpx 24rpx; display: flex; flex-direction: column; gap: 16rpx; }
.strategy-card {
  display: flex;
  align-items: center;
  padding: 24rpx;
  border: 2rpx solid #F0F0F0;
  border-radius: 20rpx;
  gap: 20rpx;
  background: #fff;
}
.strategy-card.active {
  border-color: var(--theme-main, #667EEA);
  background: rgba(102,126,234,0.04);
}
.strategy-card__icon {
  width: 56rpx; height: 56rpx;
  border-radius: 16rpx;
  background: #F5F6FA;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32rpx;
  flex-shrink: 0;
}
.strategy-card.active .strategy-card__icon { background: rgba(102,126,234,0.15); }
.strategy-card__info { flex: 1; }
.strategy-card__name {
  font-size: 28rpx;
  font-weight: 500;
  color: #333;
  margin-bottom: 4rpx;
}
.strategy-card__vip-tag {
  display: inline-block;
  margin-left: 10rpx;
  padding: 0 12rpx;
  font-size: 20rpx;
  font-weight: 400;
  line-height: 32rpx;
  color: #B8860B;
  background: linear-gradient(135deg, #FFF3D6 0%, #FFE4A6 100%);
  border-radius: 8rpx;
  vertical-align: middle;
}
.strategy-card__desc {
  font-size: 22rpx;
  color: #999;
}

/* 单选指示（图鸟图标） */
.strategy-card__check {
  width: 40rpx; height: 40rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32rpx;
  flex-shrink: 0;
}

/* 提醒时间 pill */
.reminder-time-pill {
  display: flex;
  align-items: center;
  gap: 8rpx;
  padding: 10rpx 20rpx;
  background: #F0F2FF;
  border-radius: 32rpx;
  border: 1rpx solid #C7CDFB;
}
.reminder-time-pill__icon { font-size: 24rpx; }
.reminder-time-pill__text {
  font-size: 28rpx;
  color: var(--theme-main, #667EEA);
  font-weight: 600;
  letter-spacing: 1rpx;
}
.reminder-time-pill__arrow {
  font-size: 32rpx;
  color: var(--theme-main, #667EEA);
  margin-left: 4rpx;
}

.save-btn-wrap { padding: 24rpx 24rpx 0; }

/* ============ 打卡设置弹窗 ============ */
/* 设置弹窗改用图鸟 tn-popup（底部），移除自定义遮罩样式 */
.settings-popup {
  width: 100%;
  background: #fff;
  border-radius: 32rpx 32rpx 0 0;
  padding: 32rpx 32rpx 64rpx;
}
.settings-popup__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24rpx;
}
.settings-popup__title {
  font-size: 32rpx;
  font-weight: 600;
  color: #333;
}
.settings-popup__close {
  font-size: 32rpx;
  color: #999;
  padding: 8rpx 16rpx;
}

/* ============ 排行榜规则弹窗 ============ */
/* 规则/确认弹窗改用图鸟 tn-popup（居中），移除自定义遮罩样式 */
.rule-popup {
  width: 560rpx;
  background: #fff;
  border-radius: 24rpx;
  padding: 40rpx 40rpx 32rpx;
}
.rule-popup__title {
  font-size: 32rpx;
  font-weight: 700;
  color: #1F2937;
  text-align: center;
  margin-bottom: 32rpx;
}
.rule-popup__list {
  display: flex;
  flex-direction: column;
  gap: 24rpx;
  margin-bottom: 36rpx;
}
.rule-popup__item {
  display: flex;
  align-items: flex-start;
  gap: 16rpx;
}
.rule-popup__num {
  flex-shrink: 0;
  width: 36rpx;
  height: 36rpx;
  border-radius: 50%;
  background: var(--theme-main, #667EEA);
  color: #fff;
  font-size: 22rpx;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 2rpx;
}
.rule-popup__text {
  flex: 1;
  font-size: 26rpx;
  color: #374151;
  line-height: 1.6;
}
/* ============ 开始练习确认弹窗 ============ */
.practice-confirm__tip {
  font-size: 28rpx;
  color: #374151;
  text-align: center;
  margin-bottom: 32rpx;
}
.practice-confirm__info {
  background: #F9FAFB;
  border-radius: 16rpx;
  padding: 24rpx 28rpx;
  margin-bottom: 40rpx;
}
.practice-confirm__row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12rpx 0;
}
.practice-confirm__row + .practice-confirm__row {
  border-top: 1rpx solid #E5E7EB;
}
.practice-confirm__label {
  font-size: 26rpx;
  color: #6B7280;
}
.practice-confirm__val {
  font-size: 26rpx;
  color: #1F2937;
  font-weight: 600;
}
.practice-confirm__notice {
  margin-top: 12rpx;
  padding: 16rpx 20rpx;
  background: #FFF7ED;
  border-radius: 8rpx;
}
.practice-confirm__notice-text {
  font-size: 24rpx;
  color: #C2410C;
  line-height: 1.5;
}
.practice-confirm__btns {
  display: flex;
  align-items: center;
}
.practice-confirm__btn {
  flex: 1;
  min-width: 0;
  height: 88rpx;
  line-height: 88rpx;
  text-align: center;
  font-size: 30rpx;
  font-weight: 600;
  white-space: nowrap;
  border-radius: 44rpx;
}
.practice-confirm__btn + .practice-confirm__btn {
  margin-left: 24rpx;
}
.practice-confirm__btn--cancel {
  color: #6B7280;
  background: #F3F4F6;
}
.practice-confirm__btn--primary {
  color: #FFFFFF;
  background: var(--theme-main, #667EEA);
}
.practice-confirm__btn--pressed {
  opacity: 0.85;
}

/* 弹窗主按钮（保存/知道了）：避免 tn-button 在弹窗容器内宽度塌陷 */
.popup-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 88rpx;
  box-sizing: border-box;
  font-size: 30rpx;
  font-weight: 600;
  color: #FFFFFF;
  border-radius: 44rpx;
  background: var(--theme-main, #667EEA);
}
.popup-btn--gradient {
  background: linear-gradient(135deg, var(--theme-main-soft, #8B9BF0) 0%, var(--theme-main, #667EEA) 100%);
}
.popup-btn--pressed {
  opacity: 0.88;
}
</style>
