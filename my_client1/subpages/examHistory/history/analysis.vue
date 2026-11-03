<template>
  <view>
    <view class="page tn-safe-area-inset-bottom" :style="themeVars">
    <view class="tn-navbg report-navbg" :style="{height: vuex_custom_bar_height + 'px', background: mainColor}">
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
        <view class="tn-flex tn-flex-col-center tn-flex-row-center">
          <text class="tn-text-bold tn-text-xl tn-color-white">练习报告</text>
        </view>
      </tn-nav-bar>
	</view>
    <view class="page-content">
      <!-- 顶部标题区 -->
      <view
        class="report-hero"
        :style="{paddingTop: vuex_custom_bar_height + 'px', backgroundColor: mainColor}"
      >
        <view class="hero-blob hero-blob-1"></view>
        <view class="hero-blob hero-blob-2"></view>
        <view class="hero-inner">
          <view class="hero-title-row">
            <text class="hero-title">{{examTitle}}</text>
            <view class="hero-share" hover-class="hero-share-hover" @click="shareReport">
              <text class="tn-icon-share hero-share-icon"></text>
              <text class="hero-share-text">分享</text>
            </view>
          </view>
          <text class="hero-sub" v-if="submitTime">交卷时间 {{submitTime}}</text>
        </view>
      </view>

      <!-- 成绩总览 -->
      <view class="main-card">
        <!-- 弧形进度环 - 正确率 -->
        <view class="accuracy-section">
          <view class="progress-ring">
            <view class="ring-track"></view>
            <view class="ring-progress" :style="{background: getProgressGradient()}"></view>
            <view class="ring-hole">
              <text class="accuracy-percentage">{{resultData.accuracy}}<text class="accuracy-unit">%</text></text>
              <text class="accuracy-label-text">— 正确率 —</text>
            </view>
            <view class="ring-gap"></view>
          </view>
          <text class="progress-desc">答对 {{resultData.correct_count}} / {{resultData.total_count}} 题</text>
        </view>

        <!-- 统计数据行 -->
        <view class="stats-row">
          <view class="stat-col">
            <text class="stat-label">练习时间</text>
            <text class="stat-value">{{practiceTime}}</text>
          </view>
          <view class="stat-divider"></view>
          <view class="stat-col">
            <text class="stat-label">我的错题</text>
            <text class="stat-value">{{resultData.error_count}}</text>
          </view>
          <view class="stat-divider"></view>
          <view class="stat-col">
            <text class="stat-label">本次答题数</text>
            <text class="stat-value">{{resultData.total_count}}</text>
          </view>
        </view>
      </view>
      
      <!-- 看答案/背题提交提示 -->
      <view class="revealed-tip" v-if="isAnswerRevealed">
        <text class="tn-icon-info tn-margin-right-xs"></text>
        <text>本记录为看答案/背题提交，仅保留答题明细，不计分、不计积分、不参与排行榜</text>
      </view>

      <!-- 薄弱知识点 -->
      <view class="section-card weak-card" v-if="knowledgeTotal > 0">
        <view class="weak-card-head">
          <view class="weak-card-title">
            <text class="tn-icon-warning weak-warn-icon"></text>
            <text>薄弱知识点</text>
          </view>
          <text class="weak-card-desc">共{{knowledgeTotal}}个知识点，其中{{weakKnowledgeCount}}个薄弱知识点</text>
        </view>

        <view class="weak-list" v-if="weakKnowledgePreview.length > 0">
          <view
            class="weak-item"
            v-for="(item, idx) in weakKnowledgePreview"
            :key="idx"
          >
            <view class="weak-info">
              <view class="weak-tag" :class="'weak-tag-' + item.level">{{item.levelName}}</view>
              <text class="weak-name">{{item.name}}</text>
              <text class="weak-sub">共{{item.total}}题 答错{{item.error}}题</text>
            </view>
            <view class="weak-rate" :class="'weak-rate-' + item.level">
              <text>{{item.accuracy}}%</text>
            </view>
          </view>
        </view>
        <view class="weak-empty" v-else>本次知识点已全部掌握，继续保持</view>
      </view>
      
      <!-- 答题卡 -->
      <view class="answer-card" v-if="questionList.length > 0 && groupedQuestions.length > 0">
        <view class="card-header">
          <text class="card-title">答题卡</text>
          <view class="status-legend">
            <view class="legend-item">
              <view class="legend-dot correct-dot"></view>
              <text class="legend-text">正确</text>
            </view>
            <view class="legend-item">
              <view class="legend-dot half-dot"></view>
              <text class="legend-text">半对</text>
            </view>
            <view class="legend-item">
              <view class="legend-dot error-dot"></view>
              <text class="legend-text">错误</text>
            </view>
            <view class="legend-item">
              <view class="legend-dot undone-dot"></view>
              <text class="legend-text">未做</text>
            </view>
          </view>
        </view>
        
        <!-- 按题型分组显示答题卡 -->
        <view  v-if="groupedQuestions.length > 0">
          <block v-for="(group, groupIndex) in visibleAnswerGroups" :key="groupIndex">
            <view class="type-group">
              <text class="type-title">{{group.typeName}}</text>
              <view class="answer-numbers">
                <view 
                  class="answer-number" 
                  v-for="(q, qIndex) in group.questions" 
                  :key="qIndex"
                  :class="[!q.user_answer || q.user_answer === '-' ? 'undone' : (q.exam_type === 5 || q.exam_type === 6 ? 'correct' : (q.is_half_correct ? 'half' : (q.is_correct ? 'correct' : 'error')))]"
                  hover-class="answer-number-hover"
                  @click="scrollToQuestion(q.originalIndex)">
                  <text>{{q.displayNumber}}</text>
                </view>
              </view>
            </view>
          </block>
        </view>

        <!-- 展开/收起 -->
        <view class="answer-card-toggle" v-if="questionList.length > 12" @click="answerCardExpanded = !answerCardExpanded">
          <text>{{answerCardExpanded ? '收起' : '展开'}}</text>
          <text class="tn-icon-down answer-toggle-arrow" :class="{'answer-toggle-arrow-up': answerCardExpanded}"></text>
        </view>
      </view>

      <!-- 学情雷达 -->
      <view class="section-card radar-card" v-if="questionList.length > 0">
        <view class="section-head">
          <text class="section-title">学情雷达</text>
          <view class="section-link" @click="showChart">
            <text>详细分析</text>
            <text class="tn-icon-right section-link-arrow"></text>
          </view>
        </view>
        <view class="radar-wrap">
          <view class="radar-label radar-label-top">
            <text class="radar-label-text">正确率</text>
            <text class="radar-label-value">{{resultData.accuracy}}%</text>
          </view>
          <view class="radar-label radar-label-left-top">
            <text class="radar-label-text">掌握知识点数量</text>
            <text class="radar-label-value">{{knowledgeMastered}}/{{knowledgeTotal}}</text>
          </view>
          <view class="radar-label radar-label-right-top">
            <text class="radar-label-text">答题时间</text>
            <text class="radar-label-value">{{radarTimeText}}</text>
          </view>
          <view class="radar-label radar-label-left-bottom">
            <text class="radar-label-text">基础水平</text>
            <text class="radar-label-value">{{levelText}}</text>
          </view>
          <view class="radar-label radar-label-right-bottom">
            <text class="radar-label-text">完成度</text>
            <text class="radar-label-value">{{completionRate}}%</text>
          </view>
          <canvas
            id="reportRadar"
            canvas-id="reportRadar"
            class="radar-canvas"
            :style="{width: radarSizePx + 'px', height: radarSizePx + 'px'}"
          ></canvas>
        </view>
      </view>

      <!-- 学习建议 -->
      <view class="section-card advice-card" v-if="questionList.length > 0">
        <text class="section-title">学习建议</text>
        <text class="advice-main">{{adviceSummary}}</text>
        <text class="advice-subtitle">建议你可以：</text>
        <view class="advice-list">
          <view class="advice-item" v-for="(tip, i) in adviceList" :key="i">
            <text class="advice-text">{{i + 1}}. {{tip}}</text>
          </view>
        </view>
        <text class="advice-source">以上建议基于本次答题数据生成</text>
      </view>
      
      <!-- 答题详情列表 -->
      <view class="question-list" v-if="questionList.length > 0">
        <view class="section-title">题目解析</view>
        <block v-for="(question, index) in questionList" :key="index">
          <view 
            :id="'question-item-' + index"
            class="question-item" 
            :class="{ 'question-correct': question.is_correct, 'question-error': !question.is_correct }">
            <view class="question-header">
              <view class="question-number" :style="{backgroundColor: question.is_correct ? '#52c41a' : '#ff4d4f'}">{{index + 1}}</view>
              <view class="question-info">
                <mp-html class="question-title" :content="question.title"></mp-html>
                <view class="question-meta">
                  <text class="meta-item">
                    <text class="meta-label">题型：</text>
                    <text class="meta-value">{{question.exam_type_name}}</text>
                  </text>
                  <text class="meta-item">
                    <text class="meta-label">难度：</text>
                    <text class="meta-value difficulty-level" :class="'exam_level-' + question.exam_level">{{['', '简单', '中等', '困难'][question.exam_level] || '未知'}}</text>
                  </text>
                  <text class="meta-item">
                    <text class="meta-label">分值：</text>
                    <text class="meta-value">{{question.score || 0}}分</text>
                  </text>
                </view>
              </view>
              <view class="question-status" :class="question.is_correct ? 'status-correct' : 'status-error'">
                <text class="tn-icon-success-circle" v-if="question.is_correct"></text>
                <text class="tn-icon-close-circle" v-else></text>
              </view>
            </view>
            
            <view class="question-content">
              <!-- 普通题显示逻辑 -->
              <template v-if="!question.is_case_question">
                <!-- 选项列表 - 根据题型显示不同样式 -->
                <view class="option-list" v-if="question.options && question.options.length > 0">
                  <view class="option-item" 
                        v-for="(option, optIndex) in question.options" 
                        :key="optIndex"
                        :class="{ 
                          'option-selected': option.is_selected, 
                          'option-correct': option.is_correct,
                          'option-wrong': option.is_selected && !option.is_correct,
                          'essay-option': [5, 6].includes(question.exam_type) // 5=填空题, 6=问答题
                        }">
                      <!-- 非问答题显示序号，问答题不显示 -->
                      <view class="option-letter" v-if="![5, 6].includes(question.exam_type)">{{getOptionLabel(optIndex)}}</view>
                      <mp-html class="option-content" :content="option.content"></mp-html>
                  </view>
                </view>
                
                <!-- 用户回答 - 根据题型显示不同标签 -->
                <view class="user-answer" v-if="question.user_answer">
                  <text class="answer-label">{{[5, 6].includes(question.exam_type) ? '用户回答：' : '用户选择：'}}</text>
                  <mp-html class="answer-value-html" :content="question.user_answer"></mp-html>
                </view>
                
                <!-- 正确答案 -->
                <view class="correct-answer" v-if="question.correct_answer">
                  <text class="answer-label">正确答案：</text>
                  <mp-html class="answer-value-html" :content="question.correct_answer"></mp-html>
                </view>
              </template>
              
              <!-- 案例题子试题显示逻辑 -->
              <template v-else-if="question.is_case_question && question.sub_questions.length > 0">
                <view class="case-sub-questions">
                  <view class="sub-question" 
                        v-for="(subQ, subIdx) in question.sub_questions" 
                        :key="subIdx"
                        :class="{ 
                          'sub-question-correct': subQ.is_correct, 
                          'sub-question-error': !subQ.is_correct
                        }">
                    <!-- 子试题标题 -->
                    <view class="sub-question-title">
                      <text class="sub-question-number">子题 {{subQ.case_index}}：</text>
                      <mp-html class="sub-question-content" :content="subQ.title"></mp-html>
                      <text class="sub-question-score">({{subQ.score}}分)</text>
                    </view>
                    
                    <!-- 子试题选项（如果有） -->
                    <view class="sub-option-list" v-if="subQ.children && subQ.children.length > 0">
                      <view class="sub-option-item" 
                            v-for="(childOpt, childIdx) in subQ.children" 
                            :key="childIdx"
                            :class="{ 
                              'sub-option-selected': subQ.is_selected || subQ.status === 'selected', 
                              'sub-option-correct': subQ.is_correct || isOptionCorrect(subQ.is_check),
                              'sub-option-wrong': (subQ.is_selected || subQ.status === 'selected') && !(subQ.is_correct || isOptionCorrect(subQ.is_check)),
                              'sub-essay-option': [5, 6].includes(subQ.exam_type) // 5=填空题, 6=问答题
                            }">
                        <!-- 非问答题显示序号，问答题不显示 -->
                        <view class="sub-option-letter" v-if="![5, 6].includes(subQ.exam_type)">{{getOptionLabel(childIdx)}}</view>
                        <mp-html class="sub-option-content" :content="childOpt.title"></mp-html>
                      </view>
                    </view>
                    
                    <!-- 子试题用户回答 -->
                    <view class="sub-user-answer" v-if="subQ.user_answer">
                      <text class="answer-label">{{[5, 6].includes(subQ.exam_type) ? '用户回答：' : '用户选择：'}}</text>
                      <text class="answer-value">{{subQ.user_answer}}</text>
                    </view>
                    
                    <!-- 子试题正确答案 -->
                    <view class="sub-correct-answer" v-if="subQ.correct_answer">
                      <text class="answer-label">正确答案：</text>
                      <mp-html class="sub-answer-value-html" :content="subQ.correct_answer"></mp-html>
                    </view>
                  </view>
                </view>
              </template>
              
              <!-- 解析 - 适用于所有题型 -->
              <view class="answer-analysis" v-if="question.analysis">
                <text class="analysis-label">解析：</text>
                <view class="analysis-content">
                  <mp-html :content="question.analysis"></mp-html>
                </view>
              </view>
            </view>
          </view>
        </block>
      </view>
      
      <!-- 加载状态 -->
      <view class="loading-container" v-if="isLoading">
        <text class="tn-icon-loading tn-text-xl"></text>
        <text class="tn-margin-top-sm">加载中...</text>
      </view>
      
      <!-- 空状态 -->
      <view class="empty-container" v-if="!isLoading && questionList.length === 0">
        <tn-empty mode="list" text="暂无答题数据"></tn-empty>
      </view>
      
      <!-- 底部按钮 -->
      <view class="bottom-buttons" v-if="questionList.length > 0">
        <view
          class="bottom-btn bottom-btn-outline"
          :style="{borderColor: mainColor, color: mainColor}"
          hover-class="bottom-btn-hover"
          @click="showQuestionCommonBtn('error')"
        >
          <text>错题解析</text>
        </view>
        <view
          class="bottom-btn bottom-btn-primary"
          :style="{backgroundColor: mainColor}"
          hover-class="bottom-btn-hover"
          @click="showQuestionCommonBtn('all')"
        >
          <text>全部解析</text>
        </view>
      </view>
    </view>
    <!-- 返回顶部按钮 -->
    <view 
      v-if="showBackToTop" 
      class="back-to-top-btn"
      :style="{backgroundColor: mainColor}"
      hover-class="back-to-top-btn-hover"
      @click="handleFabBtnClick"
    >
      <text class="tn-icon-up tn-color-white tn-text-xl"></text>
    </view>
      
  </view>
</view>
</template>

<script>
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
import ExamDataAdapter from '@/util/examDataAdapter.js'
import { buildAdviceSummary, buildAdviceList } from '@/util/examAdvice.js'
import drawRadarChart from '@/util/radarChart.js'
import { rpxPx } from '@/util/pcScale.js'

export default {
  name: 'QuestionAnalysis',
  mixins: [template_page_mixin],
  data() {
    return {
      mainColor: getApp().globalData.mainColor,
      uid: '',
      examination_uid: '',
      id: 0,
      isLoading: false,
      examTitle: '建设工程经济每日一练', // 考试标题
      submitTime: '', // 提交时间
      practiceTime: '00:00', // 练习时长
      practiceSeconds: 0, // 练习时长（秒）
      resultData: {
        correct_count: 0,
        error_count: 0,
        total_count: 0,
        accuracy: 0
      },
      questionList: [],
      groupedQuestions: [], // 按题型分组的题目
      answerCardExpanded: false, // 答题卡展开状态
      knowledgeTotal: 0, // 本次涉及知识点总数
      knowledgeMastered: 0, // 已掌握知识点数
      weakKnowledgeCount: 0, // 薄弱知识点数
      weakKnowledgeList: [], // 薄弱知识点明细
      radarSizePx: 0, // 雷达图尺寸（px）
      showBackToTop: false,
      errorOptionUid: '',
      allQuestionUid: '',
      selectedErrorItem: null,
      isAnswerRevealed: false // 看答案/背题提交，仅回看明细
    }
  },
  computed: {
    // 获取进度条渐变色
    getProgressGradient() {
      return () => {
        const accuracy = Math.max(0, Math.min(100, this.resultData.accuracy || 0))
        const angle = accuracy * 3.6
        const half = angle / 2
        let colors = ['#FF8A8A', '#FFB4A2']
        if (accuracy >= 80) {
          colors = ['#2ED8B6', '#6BE06B']
        } else if (accuracy >= 60) {
          colors = ['#FFB547', '#FFD166']
        }
        return 'conic-gradient(from -' + half + 'deg, ' + colors[0] + ' 0deg, ' + colors[1] + ' ' + angle + 'deg, transparent ' + angle + 'deg 360deg)'
      }
    },
    // 答题卡折叠展示（默认最多展示 12 个题号）
    visibleAnswerGroups() {
      if (this.answerCardExpanded) return this.groupedQuestions
      let rest = 12
      const result = []
      for (let i = 0; i < this.groupedQuestions.length; i++) {
        if (rest <= 0) break
        const group = this.groupedQuestions[i]
        const questions = group.questions.slice(0, rest)
        result.push({ typeName: group.typeName, questions })
        rest -= questions.length
      }
      return result
    },
    // 薄弱知识点预览（最多 5 条）
    weakKnowledgePreview() {
      return this.weakKnowledgeList.slice(0, 5)
    },
    // 完成度：已作答题数 / 总题数
    completionRate() {
      const total = this.resultData.total_count || this.questionList.length
      if (!total || this.questionList.length === 0) return 0
      const answered = this.questionList.filter(q => q.user_answer && q.user_answer !== '-').length
      return Math.min(100, Math.round((answered / total) * 100))
    },
    // 基础水平文案
    levelText() {
      const accuracy = this.resultData.accuracy || 0
      if (accuracy >= 80) return '优秀'
      if (accuracy >= 60) return '良好'
      if (accuracy >= 40) return '一般'
      return '薄弱'
    },
    // 雷达图答题时间文案
    radarTimeText() {
      const seconds = this.practiceSeconds || 0
      if (seconds < 60) return `${seconds}秒`
      if (seconds < 3600) return `${Math.floor(seconds / 60)}分${seconds % 60}秒`
      return `${Math.floor(seconds / 3600)}小时${Math.floor((seconds % 3600) / 60)}分钟`
    },
    // 各题型正确率
    typeAccuracy() {
      const map = {}
      this.questionList.forEach(q => {
        const name = q.exam_type_name || '未知题型'
        if (!map[name]) map[name] = { name, total: 0, correct: 0 }
        map[name].total++
        if (q.is_correct) map[name].correct++
      })
      return Object.values(map).map(item => ({
        ...item,
        accuracy: item.total > 0 ? Math.round((item.correct / item.total) * 100) : 0
      }))
    },
    // 雷达图各维度得分（0-100），顺序：顶部、右上、右下、左下、左上
    radarValues() {
      const accuracy = this.resultData.accuracy || 0
      const mastery = this.knowledgeTotal > 0 ? Math.round((this.knowledgeMastered / this.knowledgeTotal) * 100) : 0
      const total = this.resultData.total_count || 0
      const avgSeconds = total > 0 && this.practiceSeconds > 0 ? this.practiceSeconds / total : 0
      const speed = avgSeconds > 0 ? Math.round(Math.max(20, Math.min(100, 110 - avgSeconds))) : 20
      const level = accuracy >= 80 ? 90 : (accuracy >= 60 ? 70 : (accuracy >= 40 ? 45 : 20))
      return [accuracy, speed, this.completionRate, level, mastery]
    },
    // 学习建议概述（按正确率档位区分）
    adviceSummary() {
      return buildAdviceSummary({
        accuracy: this.resultData.accuracy,
        typeAccuracy: this.typeAccuracy,
        weakNames: this.weakKnowledgeList.map(item => item.name),
        weakKnowledgeCount: this.weakKnowledgeCount,
        knowledgeTotal: this.knowledgeTotal
      })
    },
    // 学习建议条目（按正确率档位区分）
    adviceList() {
      return buildAdviceList({
        accuracy: this.resultData.accuracy,
        errorCount: this.resultData.error_count,
        weakestName: this.weakKnowledgeList[0] ? this.weakKnowledgeList[0].name : '',
        typeAccuracy: this.typeAccuracy,
        knowledgeTotal: this.knowledgeTotal,
        weakKnowledgeCount: this.weakKnowledgeCount
      })
    }
  },
  onLoad(option) {
    this.uid = option.uid || ''
    this.examination_uid = option.examination_uid || ''
    this.id = option.id || 0
    // 雷达图使用 rpx 换算后的像素尺寸绘制
    this.radarSizePx = rpxPx(440)
    // 只有当uid或id有一个时请求数据
    if (this.uid || this.id) {
      this.fetchResultData()
    }
  },
  
  // 分享给朋友
  onShareAppMessage(res) {
    return {
      title: `我的${this.examTitle}成绩单 - 正确率${this.resultData.accuracy}%`,
      path: `/pages/index/index`
    }
  },
  
  // 分享到朋友圈
  onShareTimeline() {
    return {
      title: `我的${this.examTitle}成绩单 - 正确率${this.resultData.accuracy}%`,
      query: ``
    }
  },
  onPageScroll(e) {
			// 监听页面滚动，控制返回顶部按钮显示			
			this.showBackToTop = e.scrollTop > 300;
	},
  methods: {
    // 正确答案高亮判定：兼容历史 is_check 的 "1"/1/true 等多种写法
    isOptionCorrect(value) {
      return ExamDataAdapter.isOptionCorrect(value)
    },

    goBack() {
      uni.navigateBack()
    },
    
    handleFabBtnClick() {
      uni.pageScrollTo({
        scrollTop: 0,
        duration: 300
      })
    },
    getOptionLabel(index) {
      return String.fromCharCode(65 + index)
    },
    
    fetchResultData() {
      this.isLoading = true
      uni.showLoading({
        title: '加载中',
        icon: 'none'
      })
      
      // 使用考试历史详情API获取单条记录详情
      this.$api.apiExaminationHistoryDetail({
        uid: this.uid,
        id: this.id
      }).then(res => {
        if (res.code === 1 && res.data) {
          const mockRecord = res.data
          // error_option_uid 可能是字符串或数组，需要处理
          if (Array.isArray(mockRecord.error_option_uid)) {
            this.errorOptionUid = mockRecord.error_option_uid.join(',') || ''
          } else {
            this.errorOptionUid = mockRecord.error_option_uid || ''
          }
          this.resultData.correct_count = mockRecord.correct_count || 0
          this.resultData.error_count = mockRecord.error_count || 0
          // 看答案/背题记录的正确/错误数被清零，用后端给的总题数兜底
          this.resultData.total_count = mockRecord.total_count
            || (this.resultData.correct_count + this.resultData.error_count)
          this.resultData.accuracy = this.resultData.total_count > 0 ? Math.round((this.resultData.correct_count / this.resultData.total_count) * 100) : 0
          this.isAnswerRevealed = Number(mockRecord.is_answer_revealed) === 1
          
          // 设置考试标题
          this.examTitle = mockRecord.title || '练习报告'
          
          // 格式化提交时间 - 处理多种可能的字段名
          const submitTimeValue = mockRecord.submit_time || mockRecord.submitTime || mockRecord.create_time || mockRecord.createTime
          
          // 如果提交时间只是纯时间，尝试使用创建时间的日期部分
          const createTimeValue = mockRecord.create_time || mockRecord.createTime
          this.submitTime = this.formatSubmitTime(submitTimeValue, createTimeValue)
          
          // 格式化练习时长 - 处理多种可能的字段名
          const durationValue = mockRecord.practice_duration || mockRecord.duration || mockRecord.time_used || 0
          this.practiceSeconds = parseInt(durationValue, 10) || 0
          this.practiceTime = this.formatPracticeTime(durationValue)
          
          // 递归解析JSON函数，处理多重编码
          const recursiveParseJson = (data, maxAttempts = 3) => {
            let parsed = data
            for (let i = 0; i < maxAttempts; i++) {
              if (typeof parsed !== 'string') break
              try {
                parsed = JSON.parse(parsed)
              } catch (e) {
                break
              }
            }
            return parsed
          }
          
          // 获取该次答题的详细题目信息
          if (mockRecord.options) {
            try {
              // 解析options JSON字符串为数组（处理多重JSON编码）
              let optionsList = mockRecord.options
              // 递归解析，最多尝试3次
              optionsList = recursiveParseJson(optionsList)
                            
                            
              // 确保 optionsList 是数组
              if (!Array.isArray(optionsList)) {
                this.isLoading = false
                uni.hideLoading()
                return
              }
              
              // 提取所有uid值，并过滤掉空值
              const questionUids = optionsList.map(item => item.uid).filter(uid => uid).join(',')
              this.allQuestionUid = questionUids
              if (!questionUids) {
                this.isLoading = false
                uni.hideLoading()
                return
              }
              
              // 传递用户的答题记录给fetchQuestionDetails
              this.fetchQuestionDetails(questionUids, optionsList)
            } catch (e) {
              this.isLoading = false
              uni.hideLoading()
            }
          } else if (mockRecord.examination_uid) {
            // 兼容旧版本，当options不存在时使用examination_uid
            this.fetchQuestionDetails(mockRecord.examination_uid)
          } else {
            this.isLoading = false
            uni.hideLoading()
          }
        } else {
          this.$func.showToast('获取数据失败')
          this.isLoading = false
          uni.hideLoading()
        }
      }).catch(error => {
        this.$func.showToast('网络错误，请重试')
        this.isLoading = false
        uni.hideLoading()
      })
    },
    
    fetchQuestionDetails(questionUids, userAnswers) {
      if (!questionUids) {
        this.isLoading = false
        uni.hideLoading()
        return
      }

      // 看答案/背题提交的 correct_count、error_count 均为 0，
      // 若直接传 total_count=0 后端会生成 LIMIT 0,0 而查不到任何题目，
      // 导致答题明细无法回看；此时按实际题目 uid 数量取全量
      const uidCount = String(questionUids).split(',').filter(uid => uid).length

      // 获取题库中的所有题目
      this.$api.apiQuestionOrderList({
        analysis_quid: questionUids,
        question_count: this.resultData.total_count || uidCount,
        page_no: 1,
        page_size: 999
      }).then(res => {
        if (res.code === 1 && res.data) {
          // 处理两种可能的响应格式：res.data.list 或 res.data是一个数组
          const questionList = (res.data.list || res.data || [])
          if (Array.isArray(questionList) && questionList.length > 0) {
            const processedList = this.processQuestionList(questionList, userAnswers)
            // 使用 Vue.set 确保响应式更新
            this.$set(this, 'questionList', processedList)
            // 处理完题目后，按题型分组
            this.groupQuestionsByType()
            // 统计本次知识点掌握情况
            this.analyzeKnowledgePoints()
            // 绘制学情雷达
            this.initRadar()
          } else {
            this.isLoading = false
            uni.hideLoading()
          }
        } else {
          this.isLoading = false
          uni.hideLoading()
        }
        this.isLoading = false
        uni.hideLoading()
      }).catch(error => {
        this.isLoading = false
        uni.hideLoading()
      })
    },
    
    processQuestionList(questions, userAnswers = []) {
      const result = ExamDataAdapter.processQuestionList(questions, userAnswers)
      return result
    },
    
    // 格式化提交时间
    formatSubmitTime(timestamp, fallbackDate) {
      if (!timestamp) return ''
      
      // 如果已经是完整的日期时间字符串，直接返回
      if (typeof timestamp === 'string' && (timestamp.includes('-') || timestamp.includes('/'))) {
        return timestamp
      }
      
      // 处理纯时间字符串（如 "22:47:12"）
      if (typeof timestamp === 'string' && timestamp.includes(':') && !timestamp.includes('-') && !timestamp.includes('/')) {
        const baseDate = fallbackDate 
          ? new Date(ExamDataAdapter.normalizeTimestamp(fallbackDate))
          : new Date()
        
        if (!isNaN(baseDate.getTime())) {
          const year = baseDate.getFullYear()
          const month = String(baseDate.getMonth() + 1).padStart(2, '0')
          const day = String(baseDate.getDate()).padStart(2, '0')
          return `${year}.${month}.${day} ${timestamp.substring(0, 5)}`
        }
      }
      
      // 使用适配器统一时间戳为 13 位
      const normalizedTimestamp = ExamDataAdapter.normalizeTimestamp(timestamp)
      const date = new Date(normalizedTimestamp)
      
      if (isNaN(date.getTime())) {
        return ''
      }
      
      const year = date.getFullYear()
      const month = String(date.getMonth() + 1).padStart(2, '0')
      const day = String(date.getDate()).padStart(2, '0')
      const hour = String(date.getHours()).padStart(2, '0')
      const minute = String(date.getMinutes()).padStart(2, '0')
      
      return `${year}.${month}.${day} ${hour}:${minute}`
    },
    
    // 格式化练习时长
    formatPracticeTime(seconds) {
      // ✅ 先转换为数字再判断
      if (typeof seconds === 'string') {
        seconds = parseInt(seconds, 10)
      }
      
      // ✅ 使用严格的数字验证
      if (!seconds || isNaN(seconds) || seconds <= 0) {
        return '00:00'
      }
      
      const hours = Math.floor(seconds / 3600)
      const minutes = Math.floor((seconds % 3600) / 60)
      const secs = Math.floor(seconds % 60)
      if (hours > 0) {
        return `${hours}:${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`
      }
      return `${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`
    },

    // 统计本次答题涉及的知识点掌握情况
    analyzeKnowledgePoints() {
      const map = {}
      this.questionList.forEach(q => {
        const knowledgeList = Array.isArray(q.knowledge) ? q.knowledge : []
        knowledgeList.forEach(k => {
          const name = (k && (k.title || k.name)) || ''
          if (!name) return
          const key = k.uid || name
          if (!map[key]) {
            map[key] = { uid: k.uid || '', name, total: 0, correct: 0, error: 0 }
          }
          map[key].total++
          if (q.is_correct) {
            map[key].correct++
          } else {
            map[key].error++
          }
        })
      })

      const list = Object.values(map).map(item => {
        const accuracy = item.total > 0 ? Math.round((item.correct / item.total) * 100) : 0
        let level = 'weak'
        let levelName = '未掌握'
        if (accuracy >= 100) {
          level = 'mastered'
          levelName = '已掌握'
        } else if (accuracy >= 60) {
          level = 'half'
          levelName = '待巩固'
        }
        return { ...item, accuracy, level, levelName }
      }).sort((a, b) => a.accuracy - b.accuracy || b.total - a.total)

      this.knowledgeTotal = list.length
      this.knowledgeMastered = list.filter(item => item.accuracy >= 100).length
      this.weakKnowledgeList = list.filter(item => item.accuracy < 100)
      this.weakKnowledgeCount = this.weakKnowledgeList.length
    },

    // 初始化学情雷达
    initRadar() {
      if (!this.radarSizePx) {
        this.radarSizePx = rpxPx(440)
      }
      this.$nextTick(() => {
        setTimeout(() => this.drawRadar(), 60)
      })
    },

    // 绘制五维雷达图
    drawRadar() {
      drawRadarChart('reportRadar', this, this.radarSizePx, this.radarValues)
    },

    // 按题型分组题目
    groupQuestionsByType() {
      const groups = {}
      this.questionList.forEach((q, index) => {
        const typeKey = q.exam_type || 0
        const typeName = q.exam_type_name || '未知题型'
        
        if (!groups[typeKey]) {
          groups[typeKey] = {
            typeName: typeName,
            questions: []
          }
        }
        
        groups[typeKey].questions.push({
          ...q,
          originalIndex: index,
          displayNumber: index + 1  // 修改为全局连续编号，与做题页面保持一致
        })
      })
      
      const groupedArray = Object.values(groups)
      // 使用 Vue.set 确保响应式更新
      this.$set(this, 'groupedQuestions', groupedArray)
    },
    
    // 滚动到指定题目
    scrollToQuestion(index) {
      const query = uni.createSelectorQuery().in(this)
      query.select('#question-item-' + index).boundingClientRect()
      query.selectViewport().scrollOffset()
      query.exec((res) => {
        if (res[0]) {
          const scrollTop = res[0].top + res[1].scrollTop - 100
          uni.pageScrollTo({
            scrollTop: scrollTop,
            duration: 300
          })
        }
      })
    },
    // 点击跳转做题页面
    showQuestionCommonBtn(active) {
      // 准备传递给commonQuestion.vue的参数
      let questionUids = []
      this.selectedErrorItem = null
      if (active === 'error') {
        // active === 'error'，表示错题题目，此处应获取本次答题所有错题的uid
        if (this.errorOptionUid) {
          // 尝试解析 JSON 字符串，如果失败则按逗号分割
          try {
            const parsed = JSON.parse(this.errorOptionUid)
            questionUids = Array.isArray(parsed) ? parsed.filter(uid => uid) : []
          } catch (e) {
            questionUids = this.errorOptionUid.split(',').filter(uid => uid)
          }
        }
      } else {
        // 否则active === 'all'，表示全部题目，此处应获取本次答题所有题目的uid
        if (this.allQuestionUid) {
          try {
            const parsed = JSON.parse(this.allQuestionUid)
            questionUids = Array.isArray(parsed) ? parsed.filter(uid => uid) : []
          } catch (e) {
            questionUids = this.allQuestionUid.split(',').filter(uid => uid)
          }
        }
      }
      
      // 验证是否有有效的题目
      if (questionUids.length === 0) {
        uni.showToast({
          title: active === 'error' ? '暂无错题' : '暂无题目',
          icon: 'none'
        })
        return
      }
      
      // 将数组转换为逗号分隔的字符串
      const joinedString = questionUids.join(',')
      this.selectedErrorItem = joinedString
      
      // 收集用户答案
      const userAnswers = {};
      
      // 根据questionUids从questionList中找到对应的问题，提取用户答案
      questionUids.forEach(uid => {
        // 确保uid为字符串类型
        const uidStr = String(uid);
        const question = this.questionList.find(q => String(q.uid) === uidStr);
        if (question) {
          // 使用字符串作为userAnswers的key，确保与commonQuestion组件中的处理一致
          // 收集用户答案，即使是'-'也收集，后续由commonQuestion处理
          userAnswers[uidStr] = question.user_answer;
          
          // 检查是否是案例题（exam_type=6），如果是，收集子试题的答案
          if (question.exam_type === 6 && question.option && Array.isArray(question.option)) {
            // 遍历案例题的子试题
            question.option.forEach(subQuestion => {
              if (subQuestion.uid) {
                const subUidStr = String(subQuestion.uid);
                userAnswers[subUidStr] = subQuestion.user_answer;
              }
            });
          }
        }
      });
      


      

      const examSettings = {
        history_uid: this.uid,
        history_id: this.id,
        analysis_quid: joinedString,
        question_count: questionUids.length,
        questions_error: 1,
        questions_type: 0, // 0表示错题解析
        mode: 'reviewOnly', // 背题模式
        practice_mode: 3,
        userAnswers: userAnswers, // 添加用户答案
        active: active // 添加active参数，标识是全部解析还是错题解析
      }
      
      // 重置选中的错题项
      this.selectedErrorItem = null
      
      // 直接跳转到答题页面，不需要经过设置步骤
      uni.navigateTo({
        url: '/subpages/exam/components/commonQuestion?examSettings=' + encodeURIComponent(JSON.stringify(examSettings))
      })
    },
    
    // 分享报告
    shareReport() {
      // 微信小程序环境：直接触发分享菜单
      // #ifdef MP-WEIXIN
      uni.showShareMenu({
        withShareTicket: true,
        menus: ['shareAppMessage', 'shareTimeline'],
        success: () => {
          // 提示用户点击右上角分享
          uni.showModal({
            title: '分享成绩单',
            content: '请点击右上角「...」按钮，选择分享给朋友或分享到朋友圈',
            showCancel: false,
            confirmText: '我知道了'
          })
        },
        fail: (err) => {
            uni.showToast({
              title: '分享功能开启失败',
              icon: 'none'
            })
          }
      })
      // #endif
      
      // 非微信小程序环境：提示不支持
      // #ifndef MP-WEIXIN
      uni.showToast({
        title: '当前环境不支持分享',
        icon: 'none'
      })
      // #endif
    },
    
    // 查看错题解析
    viewErrorAnalysis() {
      // 跳转到错题解析页面，或者滚动到第一道错题
      const firstErrorIndex = this.questionList.findIndex(q => !q.is_correct && q.user_answer !== '-')
      if (firstErrorIndex !== -1) {
        this.scrollToQuestion(firstErrorIndex)
      } else {
        uni.showToast({
          title: '没有错题',
          icon: 'none'
        })
      }
    },
    
    showChart() {
      this.$func.navigatorTo('/subpages/examHistory/history/chart?id=' + this.id);
    }
  }
}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";
.page {
  background: #F4F6FA;
  min-height: 100vh;
}

.page-content {
  padding-bottom: 220rpx;
}

// 顶部标题区
.report-hero {
  position: relative;
  overflow: hidden;
  padding: 0 32rpx 150rpx;
}

.hero-blob {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.12);
}

.hero-blob-1 {
  width: 320rpx;
  height: 320rpx;
  right: -90rpx;
  top: -40rpx;
}

.hero-blob-2 {
  width: 230rpx;
  height: 230rpx;
  left: -80rpx;
  bottom: 30rpx;
  background: rgba(255, 255, 255, 0.08);
}

.hero-inner {
  position: relative;
  z-index: 1;
  display: flex;
  flex-direction: column;
  padding-top: 10rpx;
}

.hero-title-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.hero-title {
  flex: 1;
  min-width: 0;
  font-size: 34rpx;
  color: #ffffff;
  font-weight: 600;
  line-height: 48rpx;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.hero-share {
  display: flex;
  align-items: center;
  flex-shrink: 0;
  margin-left: 20rpx;
  padding: 6rpx 20rpx;
  border-radius: 999rpx;
  background: rgba(255, 255, 255, 0.18);
}

.hero-share-hover {
  opacity: 0.8;
}

.hero-share-icon {
  font-size: 24rpx;
  color: #ffffff;
  margin-right: 6rpx;
}

.hero-share-text {
  font-size: 24rpx;
  color: #ffffff;
}

.hero-sub {
  font-size: 24rpx;
  color: rgba(255, 255, 255, 0.75);
  margin-top: 10rpx;
}

// 主卡片
.main-card {
  background: #ffffff;
  border-radius: 28rpx;
  margin: -110rpx 24rpx 24rpx;
  padding: 40rpx 24rpx 0;
  box-shadow: 0 12rpx 40rpx rgba(31, 45, 84, 0.10);
  position: relative;
  z-index: 2;
}

.revealed-tip {
  display: flex;
  align-items: flex-start;
  margin: 0 24rpx 24rpx;
  padding: 20rpx 24rpx;
  border-radius: 16rpx;
  background: #fff7e6;
  color: #ad6800;
  font-size: 24rpx;
  line-height: 1.5;
}

// 弧形进度环
.accuracy-section {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.progress-ring {
  width: 330rpx;
  height: 330rpx;
  position: relative;
  margin-bottom: 16rpx;
}

.ring-track,
.ring-progress {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: 50%;
}

.ring-track {
  background: #EFF2F7;
}

.ring-hole {
  position: absolute;
  top: 36rpx;
  left: 36rpx;
  right: 36rpx;
  bottom: 36rpx;
  background: #ffffff;
  border-radius: 50%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.ring-gap {
  position: absolute;
  bottom: -4rpx;
  left: 50%;
  width: 52rpx;
  height: 52rpx;
  margin-left: -26rpx;
  background: #ffffff;
  border-radius: 50%;
}

.accuracy-percentage {
  font-size: 68rpx;
  font-weight: 700;
  color: #1F2D54;
  line-height: 1;
}

.accuracy-unit {
  font-size: 34rpx;
  font-weight: 700;
}

.accuracy-label-text {
  font-size: 24rpx;
  color: #9AA3B5;
  margin-top: 14rpx;
  letter-spacing: 2rpx;
}

.progress-desc {
  font-size: 24rpx;
  color: #9AA3B5;
}

// 统计数据行
.stats-row {
  display: flex;
  align-items: center;
  margin-top: 36rpx;
  padding: 28rpx 0 32rpx;
  border-top: 2rpx solid #F2F4F8;
}

.stat-col {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;

  .stat-label {
    font-size: 24rpx;
    color: #9AA3B5;
    margin-bottom: 12rpx;
  }

  .stat-value {
    font-size: 38rpx;
    font-weight: 700;
    color: #1F2D54;
  }
}

.stat-divider {
  width: 2rpx;
  height: 56rpx;
  background: #EEF1F6;
}

// 通用卡片
.section-card {
  background: #ffffff;
  border-radius: 28rpx;
  margin: 0 24rpx 24rpx;
  padding: 32rpx 28rpx;
  box-shadow: 0 8rpx 28rpx rgba(31, 45, 84, 0.06);
}

.section-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12rpx;
}

.section-title {
  font-size: 32rpx;
  font-weight: 700;
  color: #1F2D54;
}

.section-link {
  display: flex;
  align-items: center;
  font-size: 24rpx;
  color: #9AA3B5;
}

.section-link-arrow {
  margin-left: 4rpx;
  font-size: 22rpx;
}

// 薄弱知识点
.weak-card {
  position: relative;
  overflow: hidden;
  padding-top: 36rpx;
}

.weak-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 6rpx;
  background: linear-gradient(90deg, #FF8A65, #FFC46B);
}

.weak-card-head {
  display: flex;
  flex-direction: column;
}

.weak-card-title {
  display: flex;
  align-items: center;
  font-size: 32rpx;
  font-weight: 700;
  color: #1F2D54;
}

.weak-warn-icon {
  color: #FF7A45;
  font-size: 32rpx;
  margin-right: 12rpx;
}

.weak-card-desc {
  font-size: 24rpx;
  color: #9AA3B5;
  margin-top: 12rpx;
}

.weak-list {
  margin-top: 20rpx;
}

.weak-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 24rpx;
  border-radius: 20rpx;
  margin-bottom: 16rpx;
  background: linear-gradient(135deg, #F7F9FE 0%, #F1F5FD 100%);
}

.weak-item-hover {
  opacity: 0.85;
}

.weak-info {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

.weak-tag {
  align-self: flex-start;
  padding: 4rpx 16rpx;
  border-radius: 8rpx;
  font-size: 20rpx;
  color: #ffffff;
  margin-bottom: 12rpx;
}

.weak-tag-weak {
  background: #FF7A7A;
}

.weak-tag-half {
  background: #FFB547;
}

.weak-tag-mastered {
  background: #2FBF8F;
}

.weak-name {
  font-size: 28rpx;
  font-weight: 600;
  color: #1F2D54;
  line-height: 40rpx;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.weak-sub {
  font-size: 22rpx;
  color: #9AA3B5;
  margin-top: 8rpx;
}

.weak-rate {
  width: 96rpx;
  height: 96rpx;
  border-radius: 50%;
  flex-shrink: 0;
  margin-left: 20rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24rpx;
  font-weight: 600;
  border: 2rpx solid transparent;
}

.weak-rate-weak {
  color: #FF7A7A;
  border-color: rgba(255, 122, 122, 0.35);
  background: rgba(255, 122, 122, 0.08);
}

.weak-rate-half {
  color: #D98A00;
  border-color: rgba(255, 181, 71, 0.45);
  background: rgba(255, 181, 71, 0.10);
}

.weak-rate-mastered {
  color: #2FBF8F;
  border-color: rgba(47, 191, 143, 0.35);
  background: rgba(47, 191, 143, 0.08);
}

.weak-empty {
  padding: 30rpx 0;
  text-align: center;
  font-size: 24rpx;
  color: #9AA3B5;
}

.weak-more {
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 12rpx -28rpx -32rpx;
  padding: 26rpx 0;
  border-top: 2rpx solid #F2F4F8;
  font-size: 24rpx;
  color: #7A869A;
}

.weak-more-arrow {
  font-size: 22rpx;
  margin-left: 6rpx;
}

// 学情雷达
.radar-wrap {
  position: relative;
  height: 560rpx;
  margin-top: 8rpx;
  display: flex;
  align-items: center;
  justify-content: center;
}

.radar-canvas {
  display: block;
}

.radar-label {
  position: absolute;
  display: flex;
  flex-direction: column;
  width: 200rpx;
}

.radar-label-text {
  font-size: 22rpx;
  color: #9AA3B5;
  line-height: 32rpx;
}

.radar-label-value {
  font-size: 30rpx;
  font-weight: 600;
  color: #1F2D54;
  margin-top: 4rpx;
}

.radar-label-top {
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  align-items: center;
  text-align: center;
}

.radar-label-left-top {
  top: 74rpx;
  left: 0;
  align-items: flex-start;
}

.radar-label-right-top {
  top: 74rpx;
  right: 0;
  align-items: flex-end;
  text-align: right;
}

.radar-label-left-bottom {
  bottom: 0;
  left: 0;
  align-items: flex-start;
}

.radar-label-right-bottom {
  bottom: 0;
  right: 0;
  align-items: flex-end;
  text-align: right;
}

// 学习建议
.advice-main {
  display: block;
  font-size: 26rpx;
  line-height: 46rpx;
  color: #4A5568;
  margin-top: 24rpx;
}

.advice-subtitle {
  display: block;
  font-size: 26rpx;
  line-height: 46rpx;
  color: #4A5568;
  margin-top: 28rpx;
}

.advice-list {
  margin-top: 2rpx;
}

.advice-item {
  display: block;
}

.advice-text {
  display: block;
  font-size: 26rpx;
  line-height: 46rpx;
  color: #4A5568;
}

.advice-source {
  display: block;
  text-align: center;
  font-size: 22rpx;
  color: #C4CBD8;
  margin-top: 28rpx;
  letter-spacing: 1rpx;
}

// 答题卡
.answer-card {
  background: #ffffff;
  border-radius: 28rpx;
  margin: 0 24rpx 24rpx;
  padding: 32rpx 28rpx;
  box-shadow: 0 8rpx 28rpx rgba(31, 45, 84, 0.06);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 26rpx;
}

.card-title {
  font-size: 32rpx;
  font-weight: 700;
  color: #1F2D54;
}

.status-legend {
  display: flex;
  gap: 20rpx;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 8rpx;
}

.legend-dot {
  width: 18rpx;
  height: 18rpx;
  border-radius: 50%;
}

.legend-dot.correct-dot {
  background: #52c41a;
}

.legend-dot.half-dot {
  background: #20C6B7;
}

.legend-dot.error-dot {
  background: #ff9aa2;
}

.legend-dot.undone-dot {
  background: #d9d9d9;
}

.legend-text {
  font-size: 22rpx;
  color: #8A94A6;
}

.type-group {
  margin-bottom: 26rpx;
}

.type-group:last-child {
  margin-bottom: 0;
}

.type-title {
  font-size: 26rpx;
  color: #4A5568;
  font-weight: 500;
  margin-bottom: 20rpx;
  display: block;
}

.answer-numbers {
  display: flex;
  flex-wrap: wrap;
  gap: 20rpx;
}

.answer-number {
  width: 80rpx;
  height: 80rpx;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28rpx;
  font-weight: 500;
  transition: all 0.3s ease;
}

.answer-number.correct {
  background: #E4F8EC !important;
  color: #35B86B !important;
}

.answer-number.half {
  background: #E2F7F5 !important;
  color: #14AFA2 !important;
}

.answer-number.error {
  background: #FDEBED !important;
  color: #FF7A8A !important;
}

.answer-number.undone {
  background: #F5F6F8 !important;
  color: #A8B0BF !important;
}

.answer-number-hover {
  transform: scale(0.95);
}

.answer-card-toggle {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 8rpx;
  padding-top: 22rpx;
  font-size: 24rpx;
  color: #7A869A;
}

.answer-toggle-arrow {
  margin-left: 6rpx;
  font-size: 20rpx;
  transition: transform 0.2s ease;
}

.answer-toggle-arrow-up {
  transform: rotate(180deg);
}

// 题目列表区域优化

.question-list {
  background: #fff;
  padding: 32rpx 28rpx;
  margin: 0 24rpx 24rpx;
  border-radius: 28rpx;
  box-shadow: 0 8rpx 28rpx rgba(31, 45, 84, 0.06);
  
  .section-title {
    font-size: 32rpx;
    font-weight: 700;
    color: #1F2D54;
    margin-bottom: 26rpx;
  }
  
  .question-item {
    padding: 25rpx 0;
    border-bottom: 1rpx solid #f5f5f5;
    
    &:last-child {
      border-bottom: none;
    }
  }
  
  .question-header {
      display: flex;
      align-items: flex-start;
      margin-bottom: 20rpx;
      
      .question-number {
        width: 50rpx;
        height: 50rpx;
        border-radius: 50%;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24rpx;
        font-weight: bold;
        margin-right: 15rpx;
        flex-shrink: 0;
      }
      
      .question-info {
        flex: 1;
      }
      
      .question-title {
        font-size: 28rpx;
        color: #333;
        line-height: 40rpx;
        word-break: break-word;
        margin-bottom: 10rpx;
      }
      
      .question-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20rpx;
        margin-bottom: 10rpx;
      }
      
      .meta-item {
        display: inline-flex;
        align-items: center;
        font-size: 22rpx;
      }
      
      .meta-label {
        color: #999;
        margin-right: 4rpx;
      }
      
      .meta-value {
        color: #666;
        font-weight: 500;
      }
      
      .difficulty-level {
        &.exam_level-1 {
          color: #52c41a;
        }
        &.exam_level-2 {
          /* 原 #faad14 在白底上仅 1.90:1，作为“难度”正文文字读不清；
             换 #9A6200 后 ≥4.8:1，且与其余三档同为“语义状态色”、不依赖主题色。
             注：本文件的 conic-gradient / background / border-left 里的 #faad14 是图形面积色，
             不改（改了会与图例色不一致，且非文本图形要的是 3:1） */
          color: #9A6200;
        }
        &.exam_level-3 {
          color: #ff4d4f;
        }
      }
      
      .question-status {
        margin-left: 15rpx;
        font-size: 30rpx;
        
        &.status-correct {
          color: #52c41a;
        }
        
        &.status-error {
          color: #ff4d4f;
        }
      }
    }
  
  .question-content {
    padding-left: 30rpx;
    
    .question-desc {
      font-size: 26rpx;
      color: #666;
      margin-bottom: 20rpx;
      line-height: 40rpx;
    }
  }
  
  .option-list {
    margin-bottom: 20rpx;
    
    .option-item {
          display: flex;
          align-items: flex-start;
          padding: 15rpx 20rpx;
          margin-bottom: 12rpx;
          background-color: #f9f9f9;
          border-radius: 12rpx;
          border: 2rpx solid transparent;
          transition: all 0.3s ease;
          
          &.option-selected {
            background-color: var(--theme-main-lighter, #e6f7ff);
            border-color: var(--theme-main, #42B476);
          }
          
          &.option-correct {
            background-color: #f6ffed;
            border-color: #52c41a;
          }
          
          &.option-wrong {
            background-color: #fff2f0;
            border-color: #ff4d4f;
          }
          
          // 问答题和填空题的特殊样式
          &.essay-option {
            background-color: #f0f8ff;
            border-color: #d4e6ff;
            
            .option-content {
              flex: 1;
              margin-left: 0;
            }
          }
          
          .option-letter {
            width: 40rpx;
            height: 40rpx;
            border-radius: 50%;
            background-color: #ddd;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24rpx;
            font-weight: bold;
            margin-right: 15rpx;
            flex-shrink: 0;
          }
          
          .option-content {
            flex: 1;
            font-size: 26rpx;
            color: #666;
            line-height: 38rpx;
            word-break: break-word;
          }
        }
  }
  
  .user-answer,
  .correct-answer {
    font-size: 26rpx;
    margin-bottom: 20rpx;
    padding: 15rpx 20rpx;
    background-color: #f5f5f5;
    border-radius: 8rpx;
    
    .answer-label {
      color: #666;
      font-weight: bold;
      margin-right: 10rpx;
    }
    
    .answer-value {
      color: var(--theme-main, #42B476);
      font-weight: bold;
    }
    
    .answer-value-html {
      display: inline-flex;
      color: var(--theme-main, #42B476);
      font-weight: bold;
    }
  }
  
  .answer-analysis {
    margin-top: 20rpx;
    padding: 20rpx;
    background-color: #fffbe6;
    border-left: 4rpx solid #faad14;
    border-radius: 8rpx;
    
    .analysis-label {
      color: #666;
      font-weight: bold;
      display: block;
      margin-bottom: 10rpx;
    }
    
    .analysis-content {
      color: #666;
      font-size: 26rpx;
      line-height: 40rpx;
      word-break: break-word;
    }
  }
  
  /* 案例题样式 */
  .case-sub-questions {
    margin-top: 20rpx;
    padding: 0 0 20rpx 0;
  }
  
  .sub-question {
    margin-bottom: 30rpx;
    padding: 20rpx;
    background-color: #fafafa;
    border-radius: 12rpx;
    border: 2rpx solid #e8e8e8;
    
    &:last-child {
      margin-bottom: 0;
    }
    
    &.sub-question-correct {
      border-color: #b7eb8f;
      background-color: #f6ffed;
    }
    
    &.sub-question-error {
      border-color: #ffccc7;
      background-color: #fff2f0;
    }
  }
  
  .sub-question-title {
    display: flex;
    align-items: flex-start;
    margin-bottom: 15rpx;
    font-size: 26rpx;
    font-weight: bold;
    color: #333;
    
    .sub-question-number {
      margin-right: 10rpx;
      color: var(--theme-main, #42B476);
    }
    
    .sub-question-content {
      flex: 1;
      line-height: 36rpx;
    }
    
    .sub-question-score {
      margin-left: 10rpx;
      font-size: 22rpx;
      /* 小字分值文字，#faad14 on 白 = 1.90:1 → 压深至 5.10:1 */
      color: #9A6200;
      font-weight: normal;
    }
  }
  
  .sub-option-list {
    margin-bottom: 15rpx;
  }
  
  .sub-option-item {
    display: flex;
    align-items: flex-start;
    padding: 12rpx 16rpx;
    margin-bottom: 10rpx;
    background-color: #fff;
    border-radius: 8rpx;
    border: 1rpx solid #f0f0f0;
    
    &:last-child {
      margin-bottom: 0;
    }
    
    &.sub-option-selected {
      background-color: #e6f7ff;
      border-color: #91d5ff;
    }
    
    &.sub-option-correct {
      background-color: #f6ffed;
      border-color: #b7eb8f;
    }
    
    &.sub-option-wrong {
      background-color: #fff2f0;
      border-color: #ffccc7;
    }
    
    // 子试题问答题和填空题的特殊样式
    &.sub-essay-option {
      background-color: #f0f8ff;
      border-color: #d4e6ff;
      
      .sub-option-content {
        flex: 1;
        margin-left: 0;
      }
    }
  }
  
  .sub-option-letter {
    width: 36rpx;
    height: 36rpx;
    border-radius: 50%;
    background-color: #ddd;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20rpx;
    font-weight: bold;
    margin-right: 12rpx;
    flex-shrink: 0;
  }
  
  .sub-option-content {
    flex: 1;
    font-size: 24rpx;
    color: #595959;
    line-height: 34rpx;
  }
  
  .sub-user-answer,
  .sub-correct-answer {
    font-size: 24rpx;
    margin-bottom: 12rpx;
    padding: 12rpx 16rpx;
    background-color: #f9f9f9;
    border-radius: 8rpx;
    
    .answer-label {
      color: #999;
      font-weight: bold;
      margin-right: 10rpx;
    }
    
    .sub-answer-value-html {
      display: inline-block;
      color: var(--theme-main, #42B476);
      font-weight: bold;
    }
    
    .answer-value {
      color: var(--theme-main, #42B476);
      font-weight: bold;
    }
  }
}

.loading-container,
.empty-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 100rpx 20rpx;
  color: #999;
}

.loading-container {
  animation: spin 1s linear infinite;
  
  text {
    display: block;
  }
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.bottom-buttons {
  padding: 20rpx 28rpx calc(20rpx + env(safe-area-inset-bottom));
  background: #ffffff;
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  display: flex;
  gap: 24rpx;
  z-index: 100;
  box-shadow: 0 -4rpx 20rpx rgba(31, 45, 84, 0.06);

  .bottom-btn {
    flex: 1;
    height: 88rpx;
    border-radius: 44rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30rpx;
    font-weight: 500;
  }

  .bottom-btn-outline {
    background: #ffffff;
    border: 2rpx solid transparent;
  }

  .bottom-btn-primary {
    color: #ffffff;
  }

  .bottom-btn-hover {
    opacity: 0.85;
  }
}

// 返回顶部按钮
.back-to-top-btn {
  position: fixed;
  bottom: calc(160rpx + env(safe-area-inset-bottom));
  right: 24rpx;
  width: 90rpx;
  height: 90rpx;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4rpx 12rpx rgba(0, 0, 0, 0.15);
  z-index: 999;
  transition: all 0.3s ease;
  
  /* 宽窗下返回顶部按钮跟随内容列右边界（24rpx 按 0.5 折算为 12px） */
  @media (min-width: 750px) {
    right: calc((100% - var(--app-column-width, 414px)) / 2 + 12px);
  }
  
  &.back-to-top-btn-hover {
    transform: scale(0.9);
  }
}
</style>
