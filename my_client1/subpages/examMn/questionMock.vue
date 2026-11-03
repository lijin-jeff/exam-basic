<template>
  <common-question 
    ref="commonQuestionRef"
    page-title="模拟考试" 
    questionType="mock"
    :question-params="{uid: questionUid}"
  >
    <!-- 模拟考试特有底部提交区域 -->
    <template #examFooter>
      <view
        class="submit-area"
      >
        <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-padding-left tn-padding-right">
          <view style="width: 70%;">
            {{ formattedTime }}
          </view>
          <view style="width: 30%;">
            <tn-button
              width="100%"
              font-color="#fff"
              :background-color="mainColor"
              :disabled="submitBlocked"
              @click="submitExam"
            >
              提交作答
            </tn-button>
          </view>
        </view>
      </view>
    </template>
  </common-question>
</template>

<script>
import commonQuestion from '@/subpages/exam/components/commonQuestion.vue'
export default {
  name: 'QuestionMock',
  components: {
    commonQuestion
  },
  data() {
    return {
      questionUid: '',
      mainColor: getApp().globalData.mainColor,
      showSubmitResult: false, // 答题结果弹窗
      showSubmitTitle: '答题结果', // 答题结果弹窗标题
      showSubmitContent: '', // 答题结果提示内容
      button: [ // 答题结果按钮
        {
          text: '重新作答',
          backgroundColor: 'tn-bg-indigo',
          fontColor: '#FFFFFF',
        },
        {
          text: '返回首页',
          backgroundColor: getApp().globalData.mainColor,
          fontColor: '#FFFFFF'
        }
      ],
      seconds: 0,
      timerId: null,
      mockSubmitting: false, // 提交请求在途
      mockSubmitted: false, // 已成功交卷：结果弹窗关掉后也不再放行，只有明确“重新作答”才重置
      config: {},
      childComponent: null
    }
  },
  computed: {
    // 交卷入口统一禁用条件：本页请求在途/已交卷，或子组件已自行交卷（手动确认、时间到自动交卷）
    // 判据只用实例级 submitLocked：子组件的 showResultModal 存在全局 store 且无人复位，
    // 别的题库交卷后残留 true 会让本页提交按钮一进来就失灵
    submitBlocked() {
      if (this.mockSubmitting || this.mockSubmitted) return true
      const child = this.childComponent
      return !!(child && child.submitLocked)
    },
    formattedTime() {
      const hours = Math.floor(this.seconds / 3600);
      const minutes = Math.floor((this.seconds % 3600) / 60);
      const secs = this.seconds % 60;
      return [hours, minutes, secs]
        .map(v => v.toString().padStart(2, '0'))
        .join(':');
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
    this.questionUid = option.uid || ''
    
    // 检测 restore 参数，如果为 true 则恢复进度
    const shouldRestore = option.restore === 'true'
    
    // 延迟执行，确保组件已挂载
    setTimeout(() => {
      // 修复：使用 ref 获取子组件
      this.childComponent = this.$refs.commonQuestionRef
      
      if (this.childComponent) {
        // 如果需要恢复进度
        if (shouldRestore) {
          const savedProgress = getApp().globalData.savedProgress
          if (savedProgress) {
            this.childComponent.restoreProgress(savedProgress)
            // 清除全局状态
            getApp().globalData.savedProgress = null
            getApp().globalData.shouldRestoreProgress = false
          }
        } else {
          // 修复：如果不是恢复进度，则加载新题目
          this.childComponent.startNewPractice()
        }
        // 开始计时器
        this.startTimer()
      } else {
        console.error('[模拟考试] 未找到 childComponent')
      }
    }, 100)
  },
  // commonQuestion 在此作为子组件使用，页面钩子不会自动下发，需显式转发强制落盘
  onHide() {
    this._flushChildProgress()
  },
  onUnload() {
    this._flushChildProgress()
  },
  // Vue2 的销毁钩子是 beforeDestroy，此前的 beforeUnmount 从未执行，计时器与进度落盘都漏了
  beforeDestroy() {
    clearInterval(this.timerId)
    this._flushChildProgress()
  },
  methods: {
    _flushChildProgress() {
      const child = this.childComponent || this.$refs.commonQuestionRef
      if (child && typeof child.flushProgress === 'function') {
        child.flushProgress()
      }
    },
    // 提交作答
    submitExam() {
      // 本通道走 apiMockExaminationSave，不受子组件 submitLocked 保护，必须自己挡重复：
      // 此前结果弹窗关掉后按钮仍可点，同一张卷子会重复落库
      if (this.submitBlocked) return
      // 子组件的题目列表挂在 swiperList 上，读 questionList 恒为空、只会报“题目数据获取失败”
      const questionList = (this.childComponent && this.childComponent.swiperList) || []
      if (!questionList.length) {
        this.$func.showToast('题目数据获取失败')
        return
      }
      
      questionList.forEach((value, index) => {
        let user_answer = []
        value.option.forEach((v, k) => {
          if (v.is_selected) {
            user_answer.push(v.check)
          }
        })
        value.user_answer = user_answer
      })
      
      this.mockSubmitting = true
      uni.showLoading({
        title: '结果结算中...',
        mask: true
      })
      
      this.$api.apiMockExaminationSave({
        option: JSON.stringify(questionList),
        time: this.seconds,
        history_uid: this.questionUid
      }).then(res => {
        this.mockSubmitting = false
        uni.hideLoading()
        if (res.code === 1) {
          this.mockSubmitted = true
          this.showSubmitResult = true
          this.showSubmitContent = res.data.msg
          this.config = res.data.config
          return
        }
        this.$func.showToast(res.msg)
      }).catch((error) => {
        // 请求层失败走 reject：不接住会一直卡在 mask loading，且提交标记永不释放
        this.mockSubmitting = false
        uni.hideLoading()
        // 请求层错误已由 request.js 统一弹窗（原因 + 重试），这里不再重复提示
        if (!this.$func.isRequestError(error)) {
          this.$func.showToast('提交失败，请检查网络后重试')
        }
      })
    },
    clickModalConfirm(event) {
      this.showSubmitResult = false
      if (event.index === 0) {
        // 明确“重新作答”才放行再次提交：本页标记和子组件的交卷锁都要复位，
        // 只清本页会让按钮继续被 child.submitLocked 禁用，重新作答变成死路
        this.mockSubmitted = false
        const child = this.childComponent || this.$refs.commonQuestionRef
        if (child && typeof child.resetSubmitLock === 'function') {
          child.resetSubmitLock()
        }
      }
      if (event.index === 1 && this.config.library_uid) {
        this.$func.redirectTo('/subpages/exam/questionContent?uid=' + this.config.library_uid)
      }
    },
    startTimer() {
      this.timerId = setInterval(() => {
        this.seconds++
      }, 1000);
    }
  }
}
</script>

<style lang="scss" scoped>
.submit-area {
  padding: 12rpx 0 16rpx;
  background-color: #FFFFFF;
}
</style>

