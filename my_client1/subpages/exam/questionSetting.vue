<template>
  <view class="container" :style="themeVars">
    <!-- 做题设置页面 -->
    <view class="setting-container">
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
            做题设置
          </text>
        </view>
        <template #right>
        </template>
      </tn-nav-bar>
	  </view>

      <!-- 主体内容 -->
      <scroll-view
        scroll-y
        class="main-content"
        :style="{paddingTop: vuex_custom_bar_height + 'px'}"
      >
        <!-- 题型设置 -->
        <view class="section question-type-section">
          <view class="header-row">
            <tn-list-cell
              class="header-cell"
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list__left" style="width:100%;">
                <view class="section-header tn-flex tn-flex-row-between tn-flex-col-center">
                  <text>题型</text>
                  <view class="section-right-save tn-flex tn-flex-row tn-flex-col-center">
                    <text class="section-right-save__label">保存设置</text>
                    <tn-switch
                      v-model="saveSettingsToStorage"
                      :activeColor="mainColor"
                      :size="30"
                    />
                  </view>
                </view>
              </view>
            </tn-list-cell>
          </view>
          <tn-checkbox-group
            v-model="selectedQuestionTypes"
            @change="checkboxGroupChange"
          >
            <tn-checkbox
              v-for="(item, index) in questionTypes"
              :key="index"
              :name="item.name"
              :activeColor="mainColor"
            >
              {{ item.name }}
            </tn-checkbox>
          </tn-checkbox-group>

          <view class="header-row">
            <tn-list-cell
              class="header-cell"
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list__left">
                类型
              </view>
            </tn-list-cell>
          </view>
          <tn-radio-group
            v-model="questionTypeValue"
            @change="onQuestionTypeChange"
          >
            <tn-radio
              v-for="(item, index) in questionTypeList"
              :key="index"
              :name="item.name"
              :activeColor="mainColor"
              borderColor="#AAAAAA"
              :disabled="item.disabled"
            >
              {{ item.name }}
            </tn-radio>
          </tn-radio-group>

          <view class="header-row">
            <tn-list-cell
              class="header-cell"
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list__left">
                模式
              </view>
            </tn-list-cell>
          </view>
          <tn-radio-group
            v-model="practiceModeValue"
            @change="onPracticeModeChange"
          >
            <tn-radio
              v-for="(item, index) in practiceModeList"
              :key="index"
              :name="item.name"
              :disabled="item.disabled"
              :activeColor="mainColor"
              borderColor="#AAAAAA"
            >
              {{ item.name }}
            </tn-radio>
          </tn-radio-group>

          <view class="header-row">
            <tn-list-cell
              class="header-cell"
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list__left">
                难易程度
              </view>
            </tn-list-cell>
          </view>
          <tn-radio-group
            v-model="examLevelValue"
            @change="onExamLevelChange"
          >
            <tn-radio
              v-for="(item, index) in examLevelList"
              :key="index"
              :name="item.name"
              :disabled="item.disabled"
              :activeColor="mainColor"
              borderColor="#AAAAAA"
            >
              {{ item.name }}
            </tn-radio>
          </tn-radio-group>

          <view v-if="labelList.length > 0" class="header-row">
            <tn-list-cell
              class="header-cell"
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list__left">
                <view class="tn-flex tn-flex-row-between tn-flex-col-center" style="width:100%;">
                  <text>试题标签</text>
                  <view class="label-actions tn-flex tn-flex-col-center tn-flex-row tn-flex-col-center" style="gap:20rpx;">
                    <view class="no-paper-switch-wrap tn-flex tn-flex-row tn-flex-col-center">
                      <text class="no-paper-switch-label tn-text-sm">不做真题</text>
                      <tn-switch
                        v-model="excludePastYearPapers"
                        :activeColor="mainColor"
						:size="30"
                      />
                    </view>
                  </view>
                </view>
              </view>
            </tn-list-cell>
          </view>
          <view v-if="labelList.length > 0" class="label-checkbox-wrap">
			<!-- <view class="label-actions" style="margin-top:16rpx;">
              <tn-button
                :background-color="isAllLabelsSelected ? '#eeeeee' : mainColor"
                :color="isAllLabelsSelected ? '#666' : '#fff'"
                :size="'mini'"
                :border="false"
                :font-weight="400"
                :padding="'8rpx 20rpx'"
                @click="toggleAllLabels"
              >{{ isAllLabelsSelected ? '取消全选' : '全选' }}</tn-button>
            </view> -->
            <tn-checkbox-group v-model="selectedLabels">
              <tn-checkbox
                :name="'__all__'"
                :activeColor="mainColor"
              >
                全部标签
              </tn-checkbox>
              <tn-checkbox
                v-for="(item, index) in labelList"
                :key="item.uid"
                :name="item.uid"
                :activeColor="mainColor"
              >
                {{ item.title }}
              </tn-checkbox>
            </tn-checkbox-group>
          </view>
          <view v-if="labelList.length > 0 && selectedLabels.length === 0" class="label-empty-tip">
            未勾选标签时按全部题目计算（含真题）
          </view>

          <view class="header-row">
            <tn-list-cell
              padding="26rpx 0;"
              unlined="true"
            >
              <view class="list-icon-text">
                <view class="list__left">
                  <view class="list__left__text">
                    数量
                  </view>
                </view>
                <view class="list__right">
                  <view class="tn-text-sm tn-color-gray">
                    {{ SelectCount }} / {{ questionCount }}
                  </view>
                </view>
              </view>
            </tn-list-cell>
            <view
              v-if="countChecked && SelectCount === 0"
              class="count-empty-tip"
            >
              当前范围无题目，请更换章节/题型或把题量改为“全部”
            </view>
          </view>
          <tn-radio-group
            v-model="questionCountValue"
            @change="onQuestionCountChange"
          >
            <tn-radio
              v-for="(item, index) in questionCountList"
              :key="index"
              :name="item.name"
              :disabled="item.disabled"
              :activeColor="mainColor"
              borderColor="#AAAAAA"
            >
              {{ item.name }}
            </tn-radio>
          </tn-radio-group>
        </view>

        <view class="section settings-section">
          <view class="setting-item">
            <view class="label-group">
              <text class="label">
                随机选题
              </text>
              <text class="vip-tag">
                VIP
              </text>
              <text class="description">
                从题库中随机选题
              </text>
            </view>
            <view @click.stop="handleSwitchClick">
              <switch
                :checked="randomSelect"
                :loading="switchLoading"
                :color="mainColor"
                style="transform:scale(0.8)"
                disabled
              />
            </view>
          </view>
        </view>

        <!-- 规则说明 -->
        <view class="rule-description">
          <view>规则说明</view>
          <view>1. 题数说明：相同类型的试题，题数不能超过该类型下的总题数</view>
          <view>2. 随机选题：开启后，返回的试题，顺序将被随机打乱</view>
        </view>

        <view class="tn-padding-xl" />
      </scroll-view>

      <!-- 底部操作栏-->
      <view class="bottom-bar">
        <view
          class="history-link"
          @click="switchHistory"
        >
          <text class="history-icon tn-icon-time" />
          <text>做题记录</text>
        </view>
        <button
          class="start-button"
          type="primary"
          @click="submitConfig"
        >
          开始做题
        </button>
      </view>
      
      <!-- 继续练习弹窗 -->
      <tn-modal
        v-model="showContinueModal"
		:showCloseBtn="true"
        :width="'75%'"
        title="继续练习"
        :content="continueModalContent"
        :button="[
          { text: '取消', backgroundColor: '#F5F5F5', fontColor: '#333333' },
          { text: '继续', backgroundColor: mainColor, fontColor: '#FFFFFF' }
        ]"
        :mask-closeable="false"
        @click="handleContinueModalClick"
      />
      
      <!-- VIP 功能提示弹窗 -->
      <tn-modal
        v-model="showVipModal"
        :width="'75%'"
        title="VIP功能"
        content="此功能为VIP专享功能，开通VIP会员即可使用"
        :button="[
          { text: '暂不开通', backgroundColor: '#F5F5F5', fontColor: '#333333' },
          { text: '立即开通', backgroundColor: mainColor, fontColor: '#FFFFFF' }
        ]"
        :maskCloseable="false"
        @click="handleVipModalClick"
        @cancel="handleVipModalCancel"
      />
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	
	import { getQuestionTypeValue } from '@/util/questionTypeManager.js'
	import { checkVipStatusSync, getUserInfo } from '@/util/userStore.js'
	import { hasExamProgress, getExamProgress, clearExamProgress, pickUserId, getProgressResumeText } from '@/util/examProgressManager.js'
	import { resolveLibraryUid } from '@/util/currentSubject.js'
	export default {
		name: 'QuestionMnSetting',
		
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				questionTypes: [],
				selectedQuestionTypes: [], // 存储选中的题型
				selectedQuestionTypesValue: [1,2,3,4,5,6], // 存储选中的题型值
				totalCount: 0, // 总题数
				randomSelect: false,
				shuffleOptions: true,
				priorityUnattempted: false,
				questionLibUid: '',
				questionsType: '',
				SelectCount: 0, // 已选择的题数
				countChecked: false, // 可选题数是否已拿到首次结果，避免初始 0 误提示
				questionCount: 0, // 可选题数（展示用分母，随筛选口径由接口实时刷新）
				chapterUid: 0, // 章节ID
				
				// 继续练习相关
			showContinueModal: false, // 是否显示继续练习弹窗
			savedProgress: null, // 保存的进度数据
			
			// switch 异步控制相关
			switchLoading: false, // 开关加载状态
			controlStatus: false, // 防止watch无限循环的中间变量
			
			// VIP 提示相关
			showVipModal: false, // 是否显示 VIP 提示弹窗
			vipModalConfirm: false, // 记录 VIP 提示弹窗的确认结果
				
				// 分别为不同的单选组定义不同的value变量和列表数据
				questionTypeValue: '未做',
				questionTypeList: [
					{ name: '全部', disabled: false },
					{ name: '未做', disabled: false },
					{ name: '已做', disabled: false },
					{ name: '错题', disabled: false },
				],
				practiceModeValue: '学练结合',
				practiceModeList: [
					{ name: '学练结合', disabled: false },
					{ name: '答题模式', disabled: false },
					{ name: '背题模式', disabled: false }
				],
				examLevelValue: '全部',
				examLevelList: [
					{ name: '全部', disabled: false },
					{ name: '简单', disabled: false },
					{ name: '中等', disabled: false },
					{ name: '困难', disabled: false },
				],
				questionCountValue: '全部',
				questionCountList: [
					{ name: '全部', disabled: false },
					{ name: '5题', disabled: false },
					{ name: '10题', disabled: false },
					{ name: '20题', disabled: false },
					{ name: '50题', disabled: false },
				],
				selecte_type: 1,
				exam_type: 0,
				question_count: 0,
				practice_mode: 1,
				exam_level: 0, // 0 表示全部难度
				is_rand: 2, // 2 表示默认关闭随机抽题
				labelList: [],
				selectedLabels: [],
				// 保存设置开关：打开后自动把当前题库的所有选项存 storage，下次进入自动恢复
				saveSettingsToStorage: true,
				// 不做真题开关：打开后过滤掉标题含"真题"的标签（默认打开）
				excludePastYearPapers: true,
			}
		},
		computed: {
			isAllLabelsSelected() {
				if (this.labelList.length === 0) return false
				const re = /真题/
				const targetUids = this.labelList
					.filter(item => !this.excludePastYearPapers || !re.test(item.title || ''))
					.map(item => item.uid)
				if (targetUids.length === 0) return false
				return targetUids.every(uid => this.selectedLabels.includes(uid))
			},
			// 继续练习弹窗文案：上次保存时间 + 已答题数（本入口不限时，无剩余时长）
			continueModalContent() {
				return getProgressResumeText(this.savedProgress) || '你有保存的练习，是否继续上次？'
			},
		},
		watch: {
			// 保存设置开关切换 → 存全局偏好；不清题库缓存（用户再打开还能恢复）
			saveSettingsToStorage() {
				this.saveSaveSwitch()
				if (this.saveSettingsToStorage) this.persistSettings()
			},
			// 不做真题开关：打开取消真题标签，关闭自动勾选真题标签
			excludePastYearPapers(val) {
				if (this._applyingDefaults) return
				const re = /真题/
				this._paperLabelUids = this.labelList.filter(i => re.test(i.title || '')).map(i => i.uid)
				if (this._paperLabelUids.length) {
					if (val) {
						// 打开：当前是「全部标签」或空选时先展开成全量，再剔除真题标签
						const base = (this.selectedLabels.includes('__all__') || this.selectedLabels.length === 0)
							? this.labelList.map(i => i.uid)
							: this.selectedLabels
						const filtered = base.filter(uid => !this._paperLabelUids.includes(uid))
						const current = this.selectedLabels.filter(uid => uid !== '__all__')
						if (this.selectedLabels.includes('__all__') || filtered.length !== current.length) {
							this.selectedLabels = filtered
							return // 交给 selectedLabels 的 watch 统一保存与统计
						}
					} else if (this.selectedLabels.length && !this.selectedLabels.includes('__all__')) {
						// 关闭：补回真题标签；勾满后由 selectedLabels 的 watch 自动补「全部标签」
						const merged = [...new Set([...this.selectedLabels, ...this._paperLabelUids])]
						if (merged.length !== this.selectedLabels.length) {
							this.selectedLabels = merged
							return
						}
					}
				}
				if (this.saveSettingsToStorage) this.persistSettings()
				this.updateSelectedQuestionCount()
			},
			// 以下选项变化 → 存 storage
			selectedQuestionTypesValue() { if (this.saveSettingsToStorage) this.persistSettings() },
			questionTypeValue() { if (this.saveSettingsToStorage) this.persistSettings() },
			practiceModeValue() { if (this.saveSettingsToStorage) this.persistSettings() },
			examLevelValue() { if (this.saveSettingsToStorage) this.persistSettings() },
			questionCountValue() { if (this.saveSettingsToStorage) this.persistSettings() },
			selectedLabels(val, oldVal) {
				if (this._applyingDefaults) return
				const labels = Array.isArray(val) ? val : []
				const prev = Array.isArray(oldVal) ? oldVal : []
				const uids = this.labelList.map(i => i.uid)
				const hasAll = labels.includes('__all__')
				const prevHasAll = prev.includes('__all__')
				// 勾选「全部标签」→ 把后面的具体标签全部勾上（全量由 __all__ 标记，提交时不过滤标签）
				if (hasAll && !prevHasAll) {
					if (uids.some(uid => !labels.includes(uid))) {
						this.selectedLabels = ['__all__', ...uids]
						return
					}
				}
				// 已勾「全部标签」时取消某个具体标签 → 同步取消「全部标签」
				if (hasAll && prevHasAll && uids.some(uid => prev.includes(uid) && !labels.includes(uid))) {
					this.selectedLabels = labels.filter(uid => uid !== '__all__')
					return
				}
				// 主动取消「全部标签」→ 清空全部勾选（空选 = 全部题目）
				if (!hasAll && prevHasAll && uids.every(uid => labels.includes(uid))) {
					this.selectedLabels = []
					return
				}
				// 具体标签被逐个勾满 → 自动补上「全部标签」
				if (!hasAll && uids.length && uids.every(uid => labels.includes(uid))) {
					this.selectedLabels = ['__all__', ...uids]
					return
				}
				// 空选 = 全部题目（含真题）：同步关闭「不做真题」
				if (labels.length === 0) {
					if (this.excludePastYearPapers) {
						this.excludePastYearPapers = false
						return // 交给 excludePastYearPapers 的 watch 统一保存与统计
					}
					if (this.saveSettingsToStorage) this.persistSettings()
					this.updateSelectedQuestionCount()
					return
				}
				// 双向联动：勾选真题 → 关闭「不做真题」；取消真题 → 打开「不做真题」
				if (this._paperLabelUids.length) {
					const hasPaper = labels.some(uid => this._paperLabelUids.includes(uid))
					if (hasPaper && this.excludePastYearPapers) {
						this.excludePastYearPapers = false
						return // 交给 excludePastYearPapers 的 watch 统一保存与统计
					}
					if (!hasPaper && !this.excludePastYearPapers) {
						this.excludePastYearPapers = true
						return
					}
				}
				if (this.saveSettingsToStorage) this.persistSettings()
				this.updateSelectedQuestionCount()
			},
		},
		onShow() {
			// 检查是否有待加载的答题设置（来自 analysis/questionError/questionCollection 页面）
		const examSettings = getApp().globalData.currentExamSettings
		// 检测是否有错题、收藏等特殊参数
		if (examSettings && (examSettings.analysis_quid)) {
			// 参数已随 URL 传给答题页，消费后立即清空，避免返回/再次进入设置页时重复自动跳转
			getApp().globalData.currentExamSettings = null
					
			// 跳转到答题页面
			uni.navigateTo({
				url: '/subpages/exam/components/commonQuestion?examSettings=' + encodeURIComponent(JSON.stringify(examSettings))
			});
			return
		}
					
			if (this.needRefresh) {
				// 执行数据刷新操作
				this.loadData()
				// 重置标记
				this.needRefresh = false
			}
		},
		onRefresh() {
		// 执行数据刷新操作
		this.loadData()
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
			// 题库 uid：装修宫格/分享直链不带参数时，回退取「顶部科目 tab 已选中科目」的题库
			this.questionLibUid = resolveLibraryUid(option)
			// questions_type：本页作为「顺序练习」入口时后端菜单固定传 8，章节练习跳转则显式传 1；
			// 装修直链不带该参时按顺序练习口径默认 8，避免 questions_type 为空导致进页不加载
			this.questionsType = option.questions_type || '8'
			// 总题数占位：真实分母由 fetchTotalQuestionCount 回填。注意 URL 值在「章节练习」入口
			// 传的是章节题数、在「顺序练习」入口传的是题库总题数，口径不统一，不能当作最终值
			this.questionCount = option.question_count || 0
			this.chapterUid = option.chapter_uid

			// 先恢复"保存设置"全局开关，影响后续所有 persist/load 行为
			this.loadSaveSwitch()
			
			if (option.showQuestion === 'true') {
				this.showQuestion = true
			}
			// 说明：此处曾有 option.restore === 'true' 分支，通过
			// $children.find(child => child.$options.name === 'CommonQuestion') 调 restoreProgress。
			// 该分支的执行体本身无效：本页未 import 也未渲染 commonQuestion 组件（其 name 实为
			// 'CommonQuestionPage'），find 恒为 undefined，只会打出 console.error；
			// showQuestion / shouldRestoreProgress 也未在 data 声明且模板未使用，赋值无效果。
			// 注意入口是真实存在的：questionChapter.vue「继续练习」会带 &restore=true 进来，
			// 删除后行为差异为：不再提前 return，本页会正常执行下方 fetchQuestionType 等初始化；
			// globalData.savedProgress / shouldRestoreProgress 仍保留，由 commonQuestion 页面 onLoad 消费。
			
			if (this.questionLibUid) {
				// 分母（本题库全部题目数）单独取一次并固定，与带筛选的 count 互不影响
				this.fetchTotalQuestionCount()
				// 题型与标签并行请求，避免标签串在题型请求之后才加载；两者都返回后再恢复持久化设置
				Promise.all([this.fetchQuestionType(), this.fetchLabels()]).then(() => this.applyLabelDefaults())
				this.updateSelectedQuestionCount()
			}

			// 如果是 questions_type=8，检查是否有保存的进度
			if (this.questionsType == '8') {
				this.checkSavedProgress()
			}
		},
	methods: {
			// ========== storage 持久化 ==========
			// 全局开关（不按题库分桶，用户一个偏好全题库生效）
			_switchKey() { return 'questionSetting_saveSwitch' },
			// 选项按题库分桶
			_persistKey() { return `questionSetting_${this.questionLibUid || 'default'}` },

			persistSettings() {
				if (!this.saveSettingsToStorage || !this.questionLibUid) return
				try {
					uni.setStorageSync(this._persistKey(), {
						selectedQuestionTypesValue: this.selectedQuestionTypesValue,
						questionTypeValue: this.questionTypeValue,
						practiceModeValue: this.practiceModeValue,
						examLevelValue: this.examLevelValue,
						questionCountValue: this.questionCountValue,
						selectedLabels: this.selectedLabels,
						excludePastYearPapers: this.excludePastYearPapers,
					})
				} catch (_) {}
			},
			loadSaveSwitch() {
				try {
					const val = uni.getStorageSync(this._switchKey())
					if (val === true || val === false) this.saveSettingsToStorage = val
				} catch (_) {}
			},
			saveSaveSwitch() {
				try { uni.setStorageSync(this._switchKey(), !!this.saveSettingsToStorage) } catch (_) {}
			},
			loadPersistedSettings() {
				if (!this.questionLibUid) return false
				try {
					const saved = uni.getStorageSync(this._persistKey())
					if (!saved || typeof saved !== 'object') return false
					const savedTypeValues = Array.isArray(saved.selectedQuestionTypesValue)
						? saved.selectedQuestionTypesValue.map(String)
						: []
					if (savedTypeValues.length) {
						this.selectedQuestionTypesValue = savedTypeValues
						this.selectedQuestionTypes = this.questionTypes
							.filter(t => savedTypeValues.includes(String(getQuestionTypeValue(t.name, this.questionTypes))))
							.map(t => t.name)
					}
					if (saved.questionTypeValue) this.questionTypeValue = saved.questionTypeValue
					if (saved.practiceModeValue) this.practiceModeValue = saved.practiceModeValue
					if (saved.examLevelValue) this.examLevelValue = saved.examLevelValue
					if (saved.questionCountValue) this.questionCountValue = saved.questionCountValue
					if (Array.isArray(saved.selectedLabels)) {
						this._hasSavedLabels = true
						const validUids = [...this.labelList.map(i => i.uid), '__all__']
						this.selectedLabels = saved.selectedLabels.filter(uid => validUids.includes(uid))
					} else {
						this._hasSavedLabels = false
					}
					if (typeof saved.excludePastYearPapers === 'boolean') {
						this.excludePastYearPapers = saved.excludePastYearPapers
						const re = /真题/
						const yearUids = this.labelList.filter(i => re.test(i.title || '')).map(i => i.uid)
						if (this.excludePastYearPapers) {
							this.selectedLabels = this.selectedLabels.filter(uid => !yearUids.includes(uid))
						} else if (yearUids.length && this.selectedLabels.length) {
							// 仅在已有具体标签勾选时补齐真题标签；空选代表「全部题目」，不回填
							this.selectedLabels = [...new Set([...this.selectedLabels, ...yearUids])]
						}
					}
					return true
				} catch (_) { return false }
			},

			// 进度作用域：题库维度参与缓存 key，跨题库不再串进度
			_progressScope(userId) {
				return {
					userId: userId || '',
					questionsType: parseInt(this.questionsType) || 0,
					libraryUid: this.questionLibUid || '',
					chapterUid: this.chapterUid || ''
				}
			},

			// 检查是否有保存的练习进度
			async checkSavedProgress() {
				try {
					// 获取用户ID
					const userInfo = await getUserInfo();
					const userId = pickUserId(userInfo);
					
					// 使用统一的进度管理工具检查进度
					const scope = this._progressScope(userId);
					const hasProgress = hasExamProgress(scope);
									
					if (hasProgress) {
						// 获取保存的进度
						const progress = getExamProgress(scope);
										
						// 修复：兼容 questions 和 questionList 两种结构
						const questionList = progress?.questions || progress?.questionList || [];
										
						if (progress && questionList.length > 0) {
							this.savedProgress = progress;
							// 显示继续练习弹窗
							this.showContinueModal = true;
						} else {
							clearExamProgress(scope);
						}
					}
				} catch (error) {
					console.error('[做题设置] 检查保存进度失败:', error);
				}
			},
			
			// 处理继续练习弹窗的点击事件
			handleContinueModalClick(event) {				
				if (event.index === 0) {
					// 点击“取消”或关闭弹窗
					this.handleCancelContinue()
				} else if (event.index === 1) {
					// 点击“继续”
					this.handleContinuePractice()
				}
			},
			
			// 处理 VIP 提示弹窗的点击事件
			handleVipModalClick(event) {
				if (event.index === 1) {
					// 用户点击“立即开通”
					this.vipModalConfirm = true;
					uni.showToast({ title: '当前版本未提供会员功能', icon: 'none' });
				} else {
					// 用户点击“暂不开通”，确保开关状态为关闭
					this.vipModalConfirm = false;
					// 直接设置开关状态为关闭
					this.randomSelect = false;
					this.is_rand = 2;
				}
				// 关闭弹窗
				this.showVipModal = false;
				// 调用 resolve 函数返回结果
				if (this.vipModalResolve) {
					this.vipModalResolve(this.vipModalConfirm);
					// 清空 resolve 函数引用
					this.vipModalResolve = null;
				}
			},
			
			// 处理 VIP 提示弹窗的取消事件
			handleVipModalCancel() {
				// 点击遮罩层关闭弹窗，视为取消，确保开关状态为关闭
				this.vipModalConfirm = false;
				// 直接设置开关状态为关闭
				this.randomSelect = false;
				this.is_rand = 2;
				this.showVipModal = false;
				// 调用 resolve 函数返回结果
				if (this.vipModalResolve) {
					this.vipModalResolve(this.vipModalConfirm);
					// 清空 resolve 函数引用
					this.vipModalResolve = null;
				}
			},
			
			// 显示 VIP 提示弹窗
			showVipRequiredDialog() {
				return new Promise((resolve) => {
					// 保存 resolve 函数，以便在弹窗关闭时调用
					this.vipModalResolve = resolve;
					// 显示弹窗
					this.showVipModal = true;
				});
			},
			
			// 已取消继续练习：清除旧进度，留在本页重新设置
			async handleCancelContinue() {
				this.showContinueModal = false;
				uni.showToast({
					title: '已取消继续练习，可重新设置',
					icon: 'none',
					duration: 1500
				});
				// 清除当前用户当前练习类型的进度缓存
				try {
					const userInfo = await getUserInfo();
					const userId = pickUserId(userInfo);
					
					clearExamProgress(this._progressScope(userId));
					this.savedProgress = null;
				} catch (error) {
					console.error('[做题设置] 清除进度缓存失败:', error);
				}
			},
			
			// 继续上次的练习
			handleContinuePractice() {
				this.showContinueModal = false
				
				if (this.savedProgress) {
					// 保存到全局状态，供答题页面恢复使用
					getApp().globalData.savedProgress = this.savedProgress
					getApp().globalData.shouldRestoreProgress = true
					
					// 跳转到独立的答题页面，带上restore参数
			uni.navigateTo({
				url: '/subpages/exam/components/commonQuestion?restore=true'
			});
				}
			},
			
			// 题型选择改变事件
			checkboxGroupChange(e) {
				// 使用统一的题型管理工具转换题型名称为值
				if (e) {
					this.selectedQuestionTypesValue = []
				}
				e.forEach((typeName) => {
					const typeValue = getQuestionTypeValue(typeName, this.questionTypes)
					if (typeValue) {
						this.selectedQuestionTypesValue.push(typeValue)
					}
				})
				// 同步更新每个选项的checked状态
				this.questionTypes.forEach((item) => {
					item.checked = this.selectedQuestionTypes.includes(item.name)
					
				})
				// 更新已选择的题型
				this.updateSelectedQuestionCount()
			},
			
			// 获取选项对应的数值（用于API调用）
			getOptionValue(textValue, valueMap) {
				return valueMap[textValue] || textValue
			},
			
			// 不同单选组的change事件处理
			onQuestionTypeChange(e) {
				this.questionTypeValue = e
				this.updateSelectedQuestionCount()
			},
			
			onPracticeModeChange(e) {
				this.practiceModeValue = e
				this.updateSelectedQuestionCount()
			},
			
			onExamLevelChange(e) {
				this.examLevelValue = e
				this.updateSelectedQuestionCount()
			},
			
			onQuestionCountChange(e) {
				this.questionCountValue = e,
				this.updateSelectedQuestionCount()
			},

			/**
			 * 取「总题数」（展示用分母）：本题库下的全部题目数，
			 * 不受章节限定、也不受题型/难度/标签/范围筛选影响，进页取一次后全程固定。
			 * 复用 selectedQuestionCount 接口但只传结构性空参：后端 chapter_uid/exam_type/
			 * exam_level/label_uid 均走 !empty 判定，传 0/'' 即不加过滤；
			 * selecte_type 必须传 1（后端直接拿该键做 switch，缺省会走 default 返回 0）。
			 */
			fetchTotalQuestionCount() {
				if (!this.questionLibUid || this._totalLoading) return
				this._totalLoading = true
				this.$api.apiSelectedQuestionCount({
					uid: this.questionLibUid,
					selecte_type: 1,
					exam_type: '',
					exam_level: 0,
					question_count: 99999,
					chapter_uid: 0,
					label_uid: '',
					exclude_label_uid: ''
				}).then(res => {
					this._totalLoading = false
					if (res && res.code === 1 && res.data && Number(res.data.count) > 0) {
						this.questionCount = Number(res.data.count)
					}
				}).catch(err => {
					// 失败保留 URL 占位值，不阻断主流程；允许后续重试
					this._totalLoading = false
					console.warn('[答题设置] 获取总题数失败:', err)
				})
			},
			
			// 统一更新已选择的题型
			updateSelectedQuestionCount(labelUids = null) {
				// 竞态防护：仅接受最后一次请求的响应，乱序返回的旧响应直接丢弃
				const seq = this._countSeq = (this._countSeq || 0) + 1
				// 新一轮计算未完成前不再沿用上一次的 0 题结论
				this.countChecked = false
				const valueMap = {
					'全部': 1,
					'未做': 2,
					'已做': 3,
					'错题': 4
				}
				this.selecte_type = valueMap[this.questionTypeValue]

				const ModevalueMap = {
					'学练结合': 1,
					'答题模式': 2,
					'背题模式': 3
				}
				this.practice_mode = ModevalueMap[this.practiceModeValue]
				
				const LevelvalueMap = {
					'全部': 0,
					'简单': 1,
					'中等': 2,
					'困难': 3
				}
				this.exam_level = LevelvalueMap[this.examLevelValue]

				const countMap = {
					'全部': 99999,
					'5题': 5,
					'10题': 10,
					'20题': 20,
					'50题': 50,
				}
				this.question_count = countMap[this.questionCountValue]
				this.exam_type = this.selectedQuestionTypesValue.join(',')
				const sourceLabels = Array.isArray(labelUids) ? labelUids : this.selectedLabels
				// 含「全部标签」= 不过滤标签，label_uid 必须传空（数组里此时带上了所有具体标签）
				const allLabelsSelected = sourceLabels.includes('__all__')
				const labelUidParam = allLabelsSelected ? '' : sourceLabels.filter(n => n !== '__none__').join(',')
				// 同步更新已选择的题型（返回 Promise，便于开始做题前等待计数结果）
				return this.$api.apiSelectedQuestionCount({
					uid: this.questionLibUid,
					exam_type: this.exam_type, 
					selecte_type: this.selecte_type,
					exam_level: this.exam_level,
					question_count: this.question_count,
					chapter_uid: this.chapterUid,
					label_uid: labelUidParam,
					// 不做真题：仅在按具体标签筛选时生效；不过滤标签时连真题排除也不传
					exclude_label_uid: (labelUidParam && this.excludePastYearPapers && this._paperLabelUids && this._paperLabelUids.length)
						? this._paperLabelUids.join(',') : ''
				}).then(res => {
					// 丢弃过期响应（用户已再次切换，seq 已前进）
					if (seq !== this._countSeq) return
					if (res && res.code === 1) {
						this.countChecked = true
						// 如果用户选择的是"全部"，则使用API返回的题数
						// 否则使用用户选择的题数
						if (this.questionCountValue === '全部') {
							this.SelectCount = res.data.count
						} else {
							// 用户选择了具体数量，SelectCount 直接使用用户选择的值
							this.SelectCount = this.question_count
						}
						// 分母 questionCount 是「本题库全部题目数」，与章节/题型/难度/标签/范围无关，
						// 由 fetchTotalQuestionCount 进页取一次后固定，此处绝不拿带筛选的可选题数去改它
						// （旧逻辑在分母为 0 时用首次响应填一次并永久冻结，那次响应默认勾了“真题”类标签
						// 只命中 480 题，而后续筛选放宽到 1166 题，就出现了「已选 1166 / 总 480」的倒挂）。
						// 这里只在分母仍为空（首屏且总数请求未回/失败）时兜底，并保证不出现分子 > 分母。
						if (!this.questionCount) {
							this.questionCount = Math.max(res.data.count, this.SelectCount)
						} else if (this.SelectCount > this.questionCount) {
							this.questionCount = this.SelectCount
						}
						
						// 动态更新题目数量选择器的可选范围
						const availableCount = res.data.count;
						this.questionCountList.forEach(item => {
							const itemCount = countMap[item.name];
							// "全部"选项始终可用
							if (item.name === '全部') {
								item.disabled = false;
							} else {
								// 其他选项只有当可用题数大于等于该选项值时才可用
								item.disabled = availableCount < itemCount;
							}
						});
						
						// 自动调整默认值：如果当前选择的数量超出可用范围，选择最接近的可用选项
						if (this.questionCountValue !== '全部') {
							const currentCount = countMap[this.questionCountValue];
							if (currentCount > availableCount) {
								// 找到小于等于可用题数的最大选项
								const availableOptions = this.questionCountList.filter(item => 
									item.name !== '全部' && countMap[item.name] <= availableCount
								);
								if (availableOptions.length > 0) {
									// 按数量降序排序，选择最大的可用选项
									availableOptions.sort((a, b) => countMap[b.name] - countMap[a.name]);
									this.questionCountValue = availableOptions[0].name;
									this.question_count = countMap[this.questionCountValue];
									this.SelectCount = this.question_count;
								} else {
									// 如果没有可用的具体数量选项，切换到"全部"
									this.questionCountValue = '全部';
									this.question_count = countMap[this.questionCountValue];
									this.SelectCount = availableCount;
								}
							}
						}
					}
				}).catch(err => {
					console.error('获取已选题数失败', err)
				})
			},
			async submitConfig() { // 开始做题
				// 关闭继续练习弹窗（如果正在显示）
				if (this.showContinueModal) {
					this.showContinueModal = false
				}

				// 计数未返回时先等一次，避免带 0 题进入答题页（接口失败不阻断）
				if (!this.countChecked) {
					await this.updateSelectedQuestionCount()
				}
				// 仅在确认过题数且为 0 时拦截
				if (this.countChecked && this.SelectCount <= 0) {
					uni.showToast({
						title: '当前范围暂无题目，请调整后重试',
						icon: 'none'
					})
					return
				}
				
				// 准备传递给commonQuestion.vue的参数
				const allLabelsSelected = this.selectedLabels.includes('__all__')
				const labelUidParam = allLabelsSelected ? '' : this.selectedLabels.filter(n => n !== '__none__').join(',')
			const examSettings = {
				uid: this.questionLibUid,
				mode: this.practice_mode === 1 ? 'learnPractice' : this.practice_mode === 2 ? 'normal' : 'reviewOnly',
				question_count: this.SelectCount > 0 ? this.SelectCount : this.question_count,
				exam_type: this.exam_type,
				selecte_type: this.selecte_type,
				exam_level: this.exam_level,
				practice_mode: this.practice_mode,
				is_rand: this.is_rand,
				questions_type: this.questionsType,
				chapter_uid: this.chapterUid,
				label_uid: labelUidParam,
				// 「全部标签」与空选都不做标签过滤，也不传真题排除
				exclude_label_uid: (labelUidParam && this.excludePastYearPapers && this._paperLabelUids && this._paperLabelUids.length)
					? this._paperLabelUids.join(',') : ''
			}
				
				// 先清旧进度再跳转，避免晚到的清理把新会话刚写入的进度删掉
				try {
					const userInfo = await getUserInfo();
					const userId = pickUserId(userInfo);
					const scope = this._progressScope(userId);
					if (hasExamProgress(scope)) {
						clearExamProgress(scope);
						this.savedProgress = null;
						uni.showToast({
							title: '已清除旧进度，开始新练习',
							icon: 'success',
							duration: 1500
						});
					}
				} catch (error) {
					console.error('清除旧进度失败:', error);
				}
				
				// 跳转到独立的答题页面
		uni.navigateTo({
			url: '/subpages/exam/components/commonQuestion?examSettings=' + encodeURIComponent(JSON.stringify(examSettings))
		});
			},
			
			switchHistory() {
				this.$func.navigatorTo('/subpages/examHistory/examinationHistory?uid=' + this.questionLibUid)
			},
			onSwitchChange(key, event) {
				this[key] = event.detail.value;
			},
			// 处理开关点击事件
			handleSwitchClick() {
				// 计算新的开关状态
				const newState = !this.randomSelect;
				
				// 如果是要开启开关，检查VIP权限
				if (newState) {
					if (!this.checkVipStatus()) {
						// 非VIP用户，显示VIP提示
						this.showVipModal = true;
						return;
					}
				}
				
				// VIP用户或关闭开关，直接更新状态
				this.randomSelect = newState;
				this.is_rand = newState ? 1 : 2;
			},
			fetchQuestionType() {
				return this.$api.apiQuestionTypeList({
					uid: this.questionLibUid
				}).then(res => {
					this.questionTypes = res.data.exam_type_list || []
					this.questionTypes.forEach((value, index) => {
						value.score = 1
						value.count = 1
						value.checked = true // 初始化选中状态
					})
       				 this.selectedQuestionTypes = this.questionTypes.map(item => item.name)
					// 用接口返回的题型列表反算值，避免沿用硬编码 1~6 导致 exam_type 与实际题型不符
					this.selectedQuestionTypesValue = this.questionTypes
						.map(item => getQuestionTypeValue(item.name, this.questionTypes))
						.filter(Boolean)
				}).catch(err => {
					console.error('获取题型失败:', err)
					this.$func.showToast('获取题型失败，请重试')
				})
			},
			fetchLabels() {
				return this.$api.apiLabelList({
					library_uid: this.questionLibUid
				}).then(res => {
					const list = Array.isArray(res && res.data) ? res.data : []
					// 只使用后端真实标签：前端伪标签 __none__ 未确认后端支持，传给 label_uid 可能筛出 0 题
					this.labelList = [...list]
					const re = /真题/
					// 真题标签 uid 始终保留，供反向联动与提交时反向排除使用
					this._paperLabelUids = list.filter(i => re.test(i.title || '')).map(i => i.uid)
				}).catch(err => {
					console.error('获取标签失败:', err)
					this._paperLabelUids = []
				})
			},
			// 题型与标签都返回后再恢复持久化设置：题型值→名称的映射依赖题型列表
			applyLabelDefaults() {
				this._applyingDefaults = true
				const restored = this.loadPersistedSettings()
				const paperUids = this._paperLabelUids || []
				const validUids = this.labelList.map(i => i.uid)
				// 「全部标签」= 该标记 + 所有具体标签（UI 上全选，提交时按不过滤处理）
				const allLabels = ['__all__', ...validUids]
				// 旧缓存里可能是失效 uid 或空数组，先过滤成有效选择
				const saved = (this.selectedLabels || []).filter(uid => uid === '__all__' || validUids.includes(uid))
				if (!restored || !this._hasSavedLabels || saved.length === 0 || saved.includes('__all__')) {
					// 首次进入 / 旧缓存无有效标签 / 勾了「全部标签」：一律默认全部标签，不做标签过滤
					this.selectedLabels = allLabels
					this.excludePastYearPapers = false
				} else if (this.excludePastYearPapers) {
					const kept = saved.filter(uid => !paperUids.includes(uid))
					if (kept.length) {
						this.selectedLabels = kept
					} else {
						// 勾的标签全被「不做真题」排除光：退回全部标签，避免 0 题
						this.selectedLabels = allLabels
						this.excludePastYearPapers = false
					}
				} else {
					this.selectedLabels = saved
				}
				this._applyingDefaults = false
				if (this.saveSettingsToStorage) this.persistSettings()
				this.updateSelectedQuestionCount()
			},
			toggleAllLabels() {
				if (this.isAllLabelsSelected) {
					this.selectedLabels = []
				} else {
					const re = /真题/
					this.selectedLabels = this.labelList
						.filter(item => !this.excludePastYearPapers || !re.test(item.title || ''))
						.map(item => item.uid)
				}
			},
			onSwitchChangeSelect(key, event) {
				const newValue = event.detail.value;
				
				// 如果是随机选题开关，检查 VIP 权限
				if (key === 'randomSelect' && newValue === true) {
					if (!this.checkVipStatus()) {
						// 非 VIP 用户，显示 VIP 需求对话框
						this.showVipRequiredDialog().then((confirmed) => {
							if (!confirmed) {
								// 用户取消，恢复开关未开启状态
								this.$nextTick(() => {
									this[key] = false;
								});
							}
						});
						return; // 不立即更新状态
					}
				}
				// 更新状态
				this[key] = newValue;
				// 更新is_rand
				this.is_rand = this.randomSelect ? 1 : 2;
			},

			/**
			 * 检查用户VIP状态
			 * 使用统一的用户管理工具，带有自动降级策略
			 * @returns {boolean} - true表示有VIP权限，false表示无VIP权限
			 */
			checkVipStatus() {
				return checkVipStatusSync()
			},
			// 返回首页
			handleGoHome() {
		uni.reLaunch({ url: '/pages/index/index' })
		},
		}
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	.container {
		display: flex;
		flex-direction: column;
		height: 100vh;
		background-color: #f8f8f8;
		font-size: 30rpx;
	}

	.main-content {
		flex-grow: 1;
		padding-bottom: 140rpx;
		box-sizing: border-box;
		-webkit-overflow-scrolling: touch;
	}

	.section {
		background-color: #fff;
		margin: 20rpx;
		border-radius: 16rpx;
		padding: 0 30rpx;
	}

	/* 题型设置 */
	.question-type-section {
		padding-top: 20rpx;
		padding-bottom: 10rpx;
	}

	.header-row {
		align-items: center;
		padding: 15rpx 0;
		color: #999;
		font-size: 26rpx;
		padding-bottom: 10rpx;
	}

	.header-cell {
		text-align: center;
	}

	/* 考试设置 */
	.settings-section {
		padding: 0;
	}

	.setting-item {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 30rpx;
		border-bottom: 1rpx solid #f0f0f0;

		&:last-child {
			border-bottom: none;
		}
	}

	.label {
		color: #333;
		font-size: 30rpx;
	}

	.label-group {
		display: flex;
		flex-direction: row;
		align-items: flex-start;

		.label {
			margin-bottom: 5rpx;
		}

		.description {
			font-size: 24rpx;
			color: #999;
		}
	}

	.vip-tag {
		background-color: #FFF0E6;
		/* 原 #FF9900 在浅橙底上仅 1.92:1（VIP 标识文字）→ 换 #AD4B00 后 4.98:1。
		   用固定橙而非主题色：VIP 语义色应与主题无关，且租户换任何主色都不影响达标 */
		color: #AD4B00;
		font-size: 20rpx;
		padding: 2rpx 8rpx;
		border-radius: 4rpx;
		margin-left: 10rpx;
		display: inline-block;
		vertical-align: middle;
		margin-bottom: 5rpx;
	}

	.label-group .label+.vip-tag {
		margin-left: 10rpx;
	}

	/* 规则说明 */
	.rule-description {
		padding: 20rpx 30rpx;
		font-size: 26rpx;
		color: #999;
		line-height: 1.6;
		background-color: #f8f8f8;
	}

	.label-checkbox-wrap {
		display: flex;
		flex-wrap: wrap;
		max-height: 360rpx;
		overflow-y: auto;
		padding: 4rpx 16rpx 20rpx 0;
		::v-deep .tn-checkbox {
			margin: 8rpx 16rpx 8rpx 0;
		}
	}

	/* 全不选提示：空 label_uid 后端不过滤，实际按全部题目计算 */
	.label-empty-tip {
		width: 100%;
		margin-top: 8rpx;
		font-size: 22rpx;
		color: #E6A23C;
	}

	/* "题型"section 右上角保存设置开关 */
	.section-right-save {
		display: flex;
		flex-direction: row;
		align-items: center;
		gap: 10rpx;
	}
	.section-right-save__label {
		font-size: 22rpx;
		color: #999;
	}
	.section-header {
		width: 100%;
	}

	.no-paper-switch-wrap {
		display: flex;
		flex-direction: row;
		align-items: center;
		gap: 10rpx;
	}
	.no-paper-switch-label {
		font-size: 24rpx;
		color: #999;
	}

	.label-actions {
		display: flex;
		align-items: center;
	}

	/* 底部操作栏*/
	.bottom-bar {
		position: fixed;
		bottom: 0;
		left: 0;
		right: 0;
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 20rpx 30rpx;
		padding-bottom: calc(20rpx + constant(safe-area-inset-bottom));
		padding-bottom: calc(20rpx + env(safe-area-inset-bottom));
		background-color: #fff;
		border-top: 1rpx solid #eee;
		z-index: 10;
	}

	.history-link {
		display: flex;
		flex-direction: column;
		align-items: center;
		font-size: 22rpx;
		color: #666;
	}

	.history-icon {
		font-size: 40rpx;
		margin-bottom: 5rpx;
	}

	.start-button {
		flex-grow: 1;
		margin-left: 30rpx;
		height: 80rpx;
		line-height: 80rpx;
		font-size: 32rpx;
		background-color: var(--theme-main, #{$view-theme});
		border-radius: 40rpx;
	}

.list {
    &__left {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      
      &__icon, &__image {
        margin-right: 18rpx;
      }
    }
    
    &__right {
      display: flex;
      align-items: center;
      justify-content: flex-end;
    }
  }
    .list-icon-text {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .count-empty-tip {
    padding: 0 8rpx 12rpx;
    font-size: 24rpx;
    color: #E8A33D;
  }
</style>

