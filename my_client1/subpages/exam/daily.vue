<template>
  <view class="daily-wrap">
    <!-- 加载态：拉题完成前不渲染 commonQuestion -->
    <view v-if="loadingStatus" class="center-tip">
      <tn-loading mode="spinner" text="加载中..." :color="mainColor" />
    </view>

    <!-- 今日已完成（拦截入口） -->
    <tn-empty v-else-if="intercepted" mode="list" :text="interceptMsg" />

    <!-- 加载失败：严禁在此状态下渲染 commonQuestion，否则组件会读到 storage 残留的 questionParams（错误题型）走通用分支 -->
    <tn-empty v-else-if="loadFailed" mode="list" :text="failMsg" />

    <!-- commonQuestion 只有在 dailyQuestions 准备好后才渲染 -->
    <common-question
      v-else-if="dailyQuestions.length > 0"
      ref="commonQuestionRef"
      :library-uid="libraryUid"
      :daily-questions="dailyQuestions"
    />
    <!-- 今日已完成提示（图鸟 tn-modal） -->
    <tn-modal
      v-model="showCompletedModal"
      title="提示"
      content="您今日已完成打卡，可以进行其他练习"
      :button="completedModalButtons"
      @click="onCompletedModalClick"
    />
    <!-- 未完成进度继续确认 -->
    <tn-modal
      v-model="showResumeModal"
      title="继续练习"
      :content="resumeModalContent"
      :button="resumeModalButtons"
      @click="onResumeModalClick"
    />
  </view>
</template>

<script>
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
import commonQuestion from './components/commonQuestion.vue'
import { getUserInfo } from '@/util/userStore.js'
import { getExamProgress, clearExamProgress, pickUserId, getProgressResumeText } from '@/util/examProgressManager.js'
import { resolveLibraryUid } from '@/util/currentSubject.js'

export default {
  name: 'DailyPractice',
  mixins: [template_page_mixin],
  components: { commonQuestion },
  data() {
    return {
      libraryUid: '',
      // 补卡模式：非空时走 makeUp 接口选题（跳过"今日已完成"拦截）
      makeupDate: '',
      // 做题模式：从 dailyStats 设置传入，默认 learnPractice（学练结合）
      examMode: 'learnPractice',
      loadingStatus: true,
      intercepted: false,
      interceptMsg: '',
      // 加载失败标记：为 true 时模板不渲染 commonQuestion，防止读到 storage 残留参数
      loadFailed: false,
      failMsg: '',
      // 预拉好的题目（长度严格 = 后端返回题量）
      dailyQuestions: [],
      // 主题色（后台“前端风格”下发，mixin onShow 刷新），用于加载态 spinner
      mainColor: getApp().globalData.mainColor || '#42B476',
      // 弹窗（图鸟 tn-modal）
      showCompletedModal: false,
      showResumeModal: false,
      pendingProgress: null,
      pendingUserId: '',
      pendingAnsweredCount: 0,
    }
  },
  computed: {
    completedModalButtons() {
      return [{ text: '好的', backgroundColor: this.mainColor, fontColor: '#FFFFFF' }]
    },
    resumeModalButtons() {
      return [
        { text: '重新开始', fontColor: '#8d8d8d', plain: true },
        { text: '继续答题', backgroundColor: this.mainColor, fontColor: '#FFFFFF' },
      ]
    },
    // 继续练习弹窗文案：上次保存时间 + 已答题数（每日一练不限时）
    resumeModalContent() {
      return getProgressResumeText(this.pendingProgress) ||
        `您有未完成的每日一练（已答 ${this.pendingAnsweredCount} 题），是否继续？`
    },
  },
  onLoad(opts) {
    // 题库 uid：首页/打卡页跳转带 library_uid；装修宫格直链不带参数时
    // 回退取「顶部科目 tab 已选中科目」的题库（与其他页面同口径）
    this.libraryUid = resolveLibraryUid(opts)
    this.makeupDate = opts.makeup_date || ''
    if (opts.exam_mode) this.examMode = opts.exam_mode
    if (!this.libraryUid) {
      // 走页面已有的失败态，否则只剩 toast、整页空白
      uni.showToast({ title: '未获取到当前科目题库', icon: 'none' })
      this.loadFailed = true
      this.failMsg = '未获取到题库，请先在首页选择题库后重试'
      this.loadingStatus = false
      return
    }
    if (this.makeupDate) {
      this._enterMakeUp(this.makeupDate)
    } else {
      this._checkAndEnter()
    }
  },
  // commonQuestion 在此作为子组件使用，页面钩子不会自动下发，需显式转发强制落盘
  onHide() {
    this._flushChildProgress()
  },
  onUnload() {
    this._flushChildProgress()
  },
  methods: {
    _flushChildProgress() {
      const child = this.$refs.commonQuestionRef
      if (child && typeof child.flushProgress === 'function') {
        child.flushProgress()
      }
    },
    // ============ 补卡模式：调 makeUp 接口选题+预插"进行中"补卡记录，完成提交后才记打卡 ============
    async _enterMakeUp(dateStr) {
      try {
        const res = await this.$api.apiDailyMakeUp({
          library_uid: this.libraryUid,
          date: dateStr,
        })
        if (res.code !== 1) {
          // 防重复/超窗口等校验失败：提示后返回，不渲染答题组件
          uni.showToast({ title: res.msg || '补卡失败', icon: 'none', duration: 2000 })
          setTimeout(() => uni.navigateBack(), 1500)
          return
        }
        const questions = (res.data && res.data.questions) || []
        if (!questions.length) {
          this.intercepted = true
          this.interceptMsg = '暂无可用题目，无法补卡'
          this.loadingStatus = false
          return
        }
        // 清残留，防止 commonQuestion 的 data() 读错值
        uni.removeStorageSync('questionParams')

        const recordId = (res.data && res.data.record_id) || 0
        // 注意：补卡 record_id 不写 daily_record_id_ storage，避免污染当日练习的提交链路；
        // commonQuestion 提交时优先读 questionParams.record_id（下方 globalData 已注入）
        getApp().globalData.currentExamSettings = {
          uid: this.libraryUid,
          library_uid: this.libraryUid,
          questions_type: 3,
          questionType: 'daily',
          exam_time: 0,
          question_count: (res.data && res.data.question_cnt) || questions.length,
          record_id: recordId, // 补卡"进行中"记录，提交时 UPDATE 补得分+打卡状态
          is_make_up: 1,
          make_up_date: dateStr,
          mode: this.examMode,
        }
        this.dailyQuestions = questions
        this.loadingStatus = false
      } catch (e) {
        if (!this.$func.isRequestError(e)) {
          uni.showToast({ title: '网络错误', icon: 'none' })
        }
        this.loadFailed = true
        this.failMsg = '加载失败，请返回重试'
        this.loadingStatus = false
      }
    },

    onCompletedModalClick() {
      this.showCompletedModal = false
      uni.navigateBack()
    },
    onResumeModalClick(e) {
      this.showResumeModal = false
      const idx = e ? Number(e.index) : 1
      if (idx === 1 && this.pendingProgress) {
        this._restoreFromProgress(this.pendingProgress)
      } else {
        clearExamProgress(this._progressScope(this.pendingUserId))
        this._fetchFreshQuestions()
      }
    },

    // 每日一练进度作用域：题库维度参与缓存 key，跨题库不再串进度
    _progressScope(userId) {
      return {
        userId: userId || '',
        questionsType: 3,
        libraryUid: this.libraryUid || ''
      }
    },

    async _checkAndEnter() {
      try {
        // 1. 已完成拦截
        const res = await this.$api.apiDailyStatus({ library_uid: this.libraryUid })
        if (res.code === 1 && res.data && res.data.completed) {
          this.loadingStatus = false
          this.showCompletedModal = true
          return
        }

        // 2. 本地进度检查（退出后再次进入：优先恢复未完成的进度）
        const userInfo = await getUserInfo()
        const userId = pickUserId(userInfo)
        const scope = this._progressScope(userId)
        // 缓存 key 已含题库维度，读到的进度必然属于当前题库，无需再手工比对 library_uid
        const progress = getExamProgress(scope)
        if (progress && Array.isArray(progress.questionList) && progress.questionList.length) {
          const savedAt = progress.savedAt || 0
          const savedDate = savedAt ? new Date(savedAt).toDateString() : ''
          const todayDate = new Date().toDateString()
          if (savedDate === todayDate) {
            // 今日有未完成进度：弹确认
            const answeredCnt = progress.questionList.filter(
              (q) => q && (q.user_answer || q.is_answered),
            ).length
            this.loadingStatus = false
            this.pendingProgress = progress
            this.pendingUserId = userId
            this.pendingAnsweredCount = answeredCnt
            this.showResumeModal = true
            return
          }
          // 非今日旧进度：静默清除（后端按 dayKey 算业务日，前端先按自然日兜底校验）
          clearExamProgress(scope)
        }

        // 3. 正常拉题
        this._fetchFreshQuestions()
      } catch (e) {
        console.warn('[daily] _checkAndEnter 异常:', e)
        this._fetchFreshQuestions()
      }
    },

    // 从本地进度恢复答题
    _restoreFromProgress(progress) {
      uni.removeStorageSync('questionParams')
      const recordId =
        (progress.examSettings && progress.examSettings.record_id) ||
        uni.getStorageSync('daily_record_id_' + this.libraryUid) ||
        0
      getApp().globalData.currentExamSettings = {
        uid: this.libraryUid,
        library_uid: this.libraryUid,
        questions_type: 3,
        questionType: 'daily',
        // 每日一练不限时；totalTime 是已用秒数，误当 exam_time 用会被解析成分钟并凭空生成倒计时
        exam_time: 0,
        question_count: progress.questionList.length,
        record_id: recordId,
        mode: (progress.examSettings && progress.examSettings.mode) || this.examMode,
      }
      // 让 commonQuestion.vue mounted 顶部能读到并触发 restoreProgress()
      getApp().globalData.savedProgress = progress
      getApp().globalData.shouldRestoreProgress = true
      this.dailyQuestions = progress.questionList
      this.loadingStatus = false
    },

    // 调用后端拉一套新题（或命中缓存返回同日固定题组）
    async _fetchFreshQuestions() {
      try {
        const qRes = await this.$api.apiDailyQuestions({ library_uid: this.libraryUid })
        let questions = (qRes && qRes.data && qRes.data.questions) || []
        if (!questions.length) {
          questions = await this._fetchRandomFallback()
        }
        if (!questions.length) {
          this.intercepted = true
          this.interceptMsg = '今日暂无可用题目'
          this.loadingStatus = false
          return
        }
        uni.removeStorageSync('questionParams')
        const backendCnt = (qRes && qRes.data && qRes.data.question_cnt) || questions.length || 0
        const recordId = (qRes && qRes.data && qRes.data.record_id) || 0
        uni.setStorageSync('daily_record_id_' + this.libraryUid, recordId)
        getApp().globalData.currentExamSettings = {
          uid: this.libraryUid,
          library_uid: this.libraryUid,
          questions_type: 3,
          questionType: 'daily',
          exam_time: 0,
          question_count: backendCnt,
          record_id: recordId,
          mode: this.examMode,
        }
        this.dailyQuestions = questions
        this.loadingStatus = false
      } catch (e) {
        // 网络失败也尝试随机降级
        const fallback = await this._fetchRandomFallback()
        if (fallback.length) {
          uni.removeStorageSync('questionParams')
          uni.setStorageSync('daily_record_id_' + this.libraryUid, 0)
          getApp().globalData.currentExamSettings = {
            uid: this.libraryUid,
            library_uid: this.libraryUid,
            questions_type: 3,
            questionType: 'daily',
            exam_time: 0,
            question_count: fallback.length,
            record_id: 0,
            mode: this.examMode,
          }
          this.dailyQuestions = fallback
          this.loadingStatus = false
          return
        }
        uni.showToast({ title: '网络错误', icon: 'none' })
        this.loadFailed = true
        this.failMsg = '加载失败，请返回重试'
        this.loadingStatus = false
      }
    },

    // 默认策略降级：从题库随机选题（仅限选择题/判断题/多选题，与每日一练题型口径一致）
    // 每一路失败都在 catch 里 console.warn 出真实原因，便于开发者工具排查
    async _fetchRandomFallback() {
      let cnt = 10
      try {
        const s = await this.$api.apiDailyUserSettings()
        const c = s && s.data && (s.data.question_count || s.data.question_cnt)
        if (c) cnt = parseInt(c) || cnt
      } catch (e) {}

      // 关键：生产后端 QuestionlibLogic.php 可能版本落后，不能假设它支持 uid 参数映射
      // 同时传 uid 和 library_uid 双保险，不传 exam_type 让后端不做额外过滤
      const fetchParams = {
        uid: this.libraryUid,
        library_uid: this.libraryUid,
        question_count: cnt,
        page: 1,
        limit: cnt
      }

      // 第一优先：randOptionList（后端真随机）
      try {
        const res = await this.$api.apiQuestionRandList(fetchParams)
        const questions = this._extractAndFilter(res)
        if (questions.length) return questions
      } catch (e) {
        console.warn('[daily] randOptionList 失败:', e && (e.errMsg || e.message) || e)
      }

      // 第二优先：orderOptionList（顺序题列表后端几乎必部署），前端 Fisher-Yates 洗牌模拟随机
      // 注意：不传 exam_type——线上后端 exam_type 过滤可能有 bug，前端自己过滤
      try {
        const res = await this.$api.apiQuestionOrderList(fetchParams)
        const questions = this._extractAndFilter(res)
        if (questions.length) {
          // 就地洗牌
          for (let i = questions.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [questions[i], questions[j]] = [questions[j], questions[i]]
          }
          return questions
        }
      } catch (e) {
        console.warn('[daily] orderOptionList 失败:', e && (e.errMsg || e.message) || e)
      }

      // 第三优先：直接调 questionLibDetail 查题库详情，如果有题则用 apiQuestionOrderListByUids 取所有 UIDs
      try {
        const detail = await this.$api.apiQuestionLibDetail({ uid: this.libraryUid })
        if (detail && detail.code === 1 && Array.isArray(detail.data && detail.data.question_uids) && detail.data.question_uids.length) {
          const uids = detail.data.question_uids.slice(0, cnt)
          const res = await this.$api.apiQuestionOrderListByUids({ question_uids: uids })
          const questions = this._extractAndFilter(res)
          if (questions.length) return questions
        }
      } catch (e) {
        console.warn('[daily] questionLibDetail 失败:', e && (e.errMsg || e.message) || e)
      }

      uni.showToast({ title: '降级失败，请检查题库是否有题', icon: 'none', duration: 2500 })
      return []
    },

    // 从多种返回包装里取出题数组，并过滤为每日一练客观题型
    _extractAndFilter(res) {
      const d = (res && res.data) || {}
      let raw = []
      if (Array.isArray(d)) raw = d
      else if (Array.isArray(d.list)) raw = d.list
      else if (Array.isArray(d.lists)) raw = d.lists
      else if (Array.isArray(d.data)) raw = d.data
      if (!raw.length) return []
      const objective = raw.filter(q => [1, 2, 3].includes(parseInt(q.exam_type)))
      return objective.length ? objective : raw
    },
  },
}
</script>

<style lang="scss" scoped>
.daily-wrap {
  min-height: 100vh;
  background: #F7F8FA;
}
.center-tip {
  padding-top: 200rpx;
  display: flex;
  justify-content: center;
}
</style>
