<template>
  <view class="container" :style="themeVars">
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
		<view class="tn-flex tn-flex-col-center tn-flex-row-center">
			<text class="tn-text-bold tn-text-xl tn-color-white">
			章节练习
			</text>
		</view>
		</tn-nav-bar>
	</view>

	<!-- 数据统计区域 -->
    <view  class="stats-section" :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <view class="stats-grid">
        <!-- 我的作答题目 -->
        <view class="stat-item" hover-class="stat-item-hover">
          <view class="stat-value primary">
            {{ overallStats.total_answers }}/{{ overallStats.total_questions }}
          </view>
          <view class="stat-label">
            我的作答
          </view>
        </view>

        <!-- 我的错题 -->
        <view class="stat-item" hover-class="stat-item-hover">
          <view class="stat-value error">
          {{ overallStats.eliminated_errors }}/{{ overallStats.total_errors }}
          </view>
          <view class="stat-label">
            我的错题
          </view>
        </view>

        <!-- 我的正确率 -->
        <view class="stat-item" hover-class="stat-item-hover">
          <view class="stat-value success">
           {{ overallStats.overall_accuracy }}%
          </view>
          <view class="stat-label">
            我的正确率
          </view>
        </view>
      </view>
    </view>

    <!-- 列表 -->
    <scroll-view
      class="list-container"
      scroll-y
    >
      <!-- 加载状态 -->
      <div v-if="loading && isFirstLoad" class="loading-container">
        <tn-loading
          mode="circle"
          :size="60"
          color="#5B7FE8"
        />
        <text class="loading-text">
          正在加载章节数据...
        </text>
      </div>
      
      <!-- 加载失败：提供重试入口 -->
      <div v-else-if="!loading && loadError" class="empty-container">
        <div class="empty-content">
          <text class="empty-text">章节加载失败，请检查网络后重试</text>
          <view class="retry-btn" hover-class="retry-btn--hover" @click="retryLoad">
            重新加载
          </view>
        </div>
      </div>

      <!-- 空状态 -->
      <div v-else-if="!loading && chapertList.length === 0" class="empty-container">
        <div class="empty-content">
          <tn-empty
            mode="list"
            text="暂无章节数据"
            icon-color="#5B7FE8"
            icon-size="80"
          />
          <text class="empty-tip">请检查题库设置或联系管理员</text>
        </div>
      </div>
      
      <!-- 章节列表 -->
      <view v-else>
        <view
                  v-for="(group, groupIndex) in chapertList"
                  :key="group._key"
                  class="group-item"
                  hover-class="group-item-hover"
                >
                  <view
                    class="group-header"
                    :class="{ 'expanded': expandedMap[group._key] }"
                    hover-class="group-header-hover"
                  >
                    <view class="group-header-content">
                      <view
                        class="group-title-section"
                        @click="menuExpend(groupIndex)"
                      >
                        <text
                          :class="expandedMap[group._key] ? 'tn-icon-reduce-circle-fill tn-text-xxl tn-color-blue' : 'tn-icon-add-fill tn-text-xxl tn-color-blue'"
                        />
                        <text class="group-title tn-margin-left-sm">
                          {{ group.title }}
                        </text>
                      </view>
                      <!-- 一级章节统计数据显示在标题下方 -->
                      <view class="group-stats-under-title">
                        <!-- 答题进度 -->
                        <view class="stats-item" hover-class="stats-item-hover">
                          <text class="stats-icon"></text>
                          <text class="stats-text">
                            {{ group.done_count || 0 }}/{{ group.total_count || group.exam_count || 0 }}
                          </text>
                        </view>
                        
                        <!-- 正确率 -->
                        <view class="stats-item" hover-class="stats-item-hover">
                          <text class="accuracy-text" :class="group.accuracyClass">
                            正确率 {{ group.formattedAccuracy }}%
                          </text>
                        </view>
                      </view>
                    </view>
                    <view
                      class="chapter-btn"
                      :class="group.has_progress ? 'chapter-btn--continue' : 'chapter-btn--practice'"
                      hover-class="chapter-btn--hover"
                      @click.stop="questionWrite(group)"
                    >
                      {{ group.has_progress ? '继续' : '练习' }}
                    </view>
                  </view>
          
          <!-- 子章节列表 -->
          <view
            v-if="expandedMap[group._key] && group.has_children"
            class="children-list"
          >
            <!-- 第二级章节 -->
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
                      :class="expandedMap[item._key] ? 'tn-icon-reduce-circle tn-text-xl tn-color-blue' : 'tn-icon-add-circle tn-text-xl tn-color-blue'"
                    />
                    <text class="item-title tn-margin-left-sm">
                      {{ item.title }}
                    </text>
                  </view>
                  <view class="group-stats-under-title item-stats-under-title">
                    <!-- 答题进度 -->
                    <view class="stats-item" hover-class="stats-item-hover">
                      <text class="stats-icon"></text>
                      <text class="stats-text">
                      {{ Math.min(item.done_count || 0, item.total_count || item.exam_count || 0) }}/{{ item.total_count || item.exam_count || 0 }}
                    </text>
                    </view>
                    
                    <!-- 正确率 -->
                    <view class="stats-item" hover-class="stats-item-hover">
                      <text class="accuracy-text" :class="item.accuracyClass">
                        正确率 {{ item.formattedAccuracy }}%
                      </text>
                    </view>
                  </view>
                </view>
                <view
                  class="chapter-btn"
                  :class="item.has_progress ? 'chapter-btn--continue' : 'chapter-btn--practice'"
                  hover-class="chapter-btn--hover"
                  @click.stop="questionWrite(item)"
                >
                  {{ item.has_progress ? '继续' : '练习' }}
                </view>
              </div>
              
              <!-- 第三级章节（孙子章节） -->
              <view
                v-if="expandedMap[item._key] && item.has_children"
                class="grandchildren-container"
              >
                <view
                  v-for="(grandchild, grandchildIndex) in item.children"
                  :key="grandchild._key"
                  class="grandchild-item-vertical"
                  hover-class="grandchild-item-vertical-hover"
                >
                  <div class="item-header">
                    <view class="item-header-content">
                      <view
                        class="item-title-section"
                        :class="{ 'has-children': grandchild.has_children }"
                        @click="toggleChildChapter(grandchild)"
                      >
                        <text
                          v-if="grandchild.has_children"
                      	  :class="expandedMap[grandchild._key] ? 'tn-icon-reduce-circle tn-text-xl tn-color-blue' : 'tn-icon-add-circle tn-text-xl tn-color-blue'"
                        />
                        <text class="item-title grandchild-title">
                          {{ grandchild.title }}
                        </text>
                      </view>
                      <view class="group-stats-under-title item-stats-under-title">
                        <!-- 答题进度 -->
                        <view class="stats-item" hover-class="stats-item-hover">
                          <text class="stats-icon"></text>
                          <text class="stats-text">
                            {{ Math.min(grandchild.done_count || 0, grandchild.total_count || grandchild.exam_count || 0) }}/{{ grandchild.total_count || grandchild.exam_count || 0 }}
                          </text>
                        </view>
                        
                        <!-- 正确率 -->
                        <view class="stats-item" hover-class="stats-item-hover">
                          <text class="accuracy-text" :class="grandchild.accuracyClass">
                            正确率 {{ grandchild.formattedAccuracy }}%
                          </text>
                        </view>
                      </view>
                    </view>
                    <view
                      class="chapter-btn"
                      :class="grandchild.has_progress ? 'chapter-btn--continue' : 'chapter-btn--practice'"
                      hover-class="chapter-btn--hover"
                      @click.stop="questionWrite(grandchild)"
                    >
                      {{ grandchild.has_progress ? '继续' : '练习' }}
                    </view>
                  </div>
                  
                  <!-- 第四级章节（曾孙子章节） -->
                  <view
                    v-if="expandedMap[grandchild._key] && grandchild.has_children"
                    class="great-grandchildren-container"
                  >
                    <view
                      v-for="(greatGrandchild, greatGrandchildIndex) in grandchild.children"
                      :key="greatGrandchild._key"
                      class="great-grandchild-item-vertical"
                      hover-class="great-grandchild-item-vertical-hover"
                    >
                      <div class="item-header">
                        <view class="item-header-content">
                          <view
                            class="item-title-section"
                            :class="{ 'has-children': greatGrandchild.has_children }"
                            @click="toggleChildChapter(greatGrandchild)"
                          >
                            <text
                              v-if="greatGrandchild.has_children"
                              :class="expandedMap[greatGrandchild._key] ? 'tn-icon-reduce-circle tn-text-xl tn-color-blue' : 'tn-icon-add-circle tn-text-xl tn-color-blue'"
                            />
                            <text class="item-title great-grandchild-title">
                              {{ greatGrandchild.title }}
                            </text>
                          </view>
                          <view class="group-stats-under-title item-stats-under-title">
                            <!-- 答题进度 -->
                            <view class="stats-item" hover-class="stats-item-hover">
                              <text class="stats-icon"></text>
                              <text class="stats-text">
                                {{ Math.min(greatGrandchild.done_count || 0, greatGrandchild.total_count || greatGrandchild.exam_count || 0) }}/{{ greatGrandchild.total_count || greatGrandchild.exam_count || 0 }}
                              </text>
                            </view>
                            
                            <!-- 正确率 -->
                            <view class="stats-item" hover-class="stats-item-hover">
                              <text class="accuracy-text" :class="greatGrandchild.accuracyClass">
                                正确率 {{ greatGrandchild.formattedAccuracy }}%
                              </text>
                            </view>
                          </view>
                        </view>
                        <view
                          class="chapter-btn"
                          :class="greatGrandchild.has_progress ? 'chapter-btn--continue' : 'chapter-btn--practice'"
                          hover-class="chapter-btn--hover"
                          @click.stop="questionWrite(greatGrandchild)"
                        >
                          {{ greatGrandchild.has_progress ? '继续' : '练习' }}
                        </view>
                      </div>
                    </view>
                  </view>
                </view>
              </view>
            </view>
          </view>
          
          <!-- 空状态 -->
          <view
            v-if="expandedMap[group._key] && !group.has_children"
            class="empty-children"
          >
            <text class="empty-text">
              暂无子章节
            </text>
          </view>
        </view>
      </view>
    </scroll-view>

    <!-- 继续练习确认弹窗 -->
    <tn-modal
      v-model="showResumeModal"
      :width="'75%'"
      title="继续本章练习"
      :content="resumeModalContent"
      :button="[
        { text: '重新开始', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '继续', backgroundColor: mainColor, fontColor: '#FFFFFF' }
      ]"
      :maskCloseable="false"
      :showCloseBtn="true"
      @click="handleResumeModalClick"
      @cancel="handleResumeModalCancel"
    />
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import { getUserInfo } from '@/util/userStore.js'
	import { hasExamProgress, getExamProgress, clearExamProgress, pickUserId, getProgressUserId, getChapterProgressUidSet, getProgressResumeText } from '@/util/examProgressManager.js'
	import ExamDataAdapter from '@/util/examDataAdapter.js'
	import { resolveLibraryUid } from '@/util/currentSubject.js'
	export default {
		name: 'QuestionChapter',
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				uid: '', // 题库uid
				chapertList: [],
				loading: false, // 加载状态
				isFirstLoad: true, // 是否首次加载
				loadError: false, // 是否加载失败（提供重试入口）
				questions_type: 1, // 做题类型1-章节练习
				// 展开状态独立存放，避免深层 $set 触发整组子树重传
				expandedMap: {},
				// 继续练习确认弹窗
				showResumeModal: false,
				resumeModalContent: '',
				pendingResumeResolve: null,
				// 整体统计数据
				overallStats: {
					eliminated_errors: 0,
					total_questions: 0,
					total_errors: 0,
					overall_accuracy: 0,
					total_answers: 0,
				}
			};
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
			// 题库 uid 优先取链上参数（后端题库菜单用 uid，装修直链/分享可能用 library_uid、paper_uid）；
			// 装修宫格配出的直链不带参数，此时回退取「顶部科目 tab 已选中科目」的题库
			this.uid = resolveLibraryUid(option)
			// 回退仍拿不到时不能发请求：chapterList 的 uid 是题库编号，空值会被后端校验拦下并报「试题不能为空」这种误导文案
			if (!this.uid) {
				this.loading = false
				this.isFirstLoad = false
				this.$func.showToast('未获取到当前科目题库，请先在首页选择题库')
				return
			}
			this.fetchQuestionChapter()
		},
		methods: {
			// 处理继续练习确认弹窗的点击事件
			handleResumeModalClick(event) {
				this.showResumeModal = false
				this.resolveResume(event.index === 1)
			},
			// 关闭弹窗（右上角关闭）：等同重新开始
			handleResumeModalCancel() {
				this.resolveResume(false)
			},
			// 结算继续练习的确认结果（幂等，避免关闭事件重复触发）
			resolveResume(confirmed) {
				const resolve = this.pendingResumeResolve
				this.pendingResumeResolve = null
				if (resolve) resolve(!!confirmed)
			},
			// 进度作用域：本章的 key 含题库 uid + 章节 uid
			_progressScope(userId, chapterUid) {
				return {
					userId: userId || '',
					questionsType: parseInt(this.questions_type) || 0,
					libraryUid: this.uid || '',
					chapterUid: chapterUid || ''
				}
			},

			questionWrite(row) {
				// 修复：区分“练习”和“继续”
				if (row.has_progress) {
					// 有进度：直接跳转到做题页面，恢复进度
					this.continueChapterPractice(row)
				} else {
					// 没有进度：跳转到设置页面
					this.$func.navigatorTo('/subpages/exam/questionSetting?uid=' + this.uid + '&chapter_uid=' + row.uid + '&paper_uid=' + this.uid + '&question_count=' + row.total_count + '&questions_type=' + this.questions_type)
				}
			},
					
			// 继续章节练习：直接跳转到做题页面并恢复进度
			async continueChapterPractice(chapter) {
				try {
					// 获取用户信息
					const userInfo = await getUserInfo()
					const userId = pickUserId(userInfo)
							
					// 从缓存中读取进度（作用域含题库 uid，跨题库不会串进度）
					const scope = this._progressScope(userId, chapter.uid)
					const progress = getExamProgress(scope)
					const questionList = progress ? (progress.questions || progress.questionList || []) : []
							
					if (!progress || questionList.length === 0) {
						uni.showToast({
							title: '进度数据异常，请重新开始',
							icon: 'none'
						})
						// 清除无效缓存
						clearExamProgress(scope)
						// 跳转到设置页面
						this.$func.navigatorTo('/subpages/exam/questionSetting?uid=' + this.uid + '&chapter_uid=' + chapter.uid + '&paper_uid=' + this.uid + '&question_count=' + chapter.total_count + '&questions_type=' + this.questions_type)
						return
					}
														
					// 直接跳转会跳过进度确认，先展示“上次保存时间/剩余时长”，让用户确认继续的是哪一次
					const confirmed = await new Promise((resolve) => {
						this.pendingResumeResolve = resolve
						this.resumeModalContent = getProgressResumeText(progress)
						this.showResumeModal = true
					})
					if (!confirmed) {
						clearExamProgress(scope)
						this.$func.navigatorTo('/subpages/exam/questionSetting?uid=' + this.uid + '&chapter_uid=' + chapter.uid + '&paper_uid=' + this.uid + '&question_count=' + chapter.total_count + '&questions_type=' + this.questions_type)
						return
					}
											
					// 将进度数据保存到全局状态，供 commonQuestion.vue 使用
					getApp().globalData.savedProgress = progress
					getApp().globalData.shouldRestoreProgress = true
							
					// 设置 examSettings，优先用存档里的答题参数，保证恢复后题库维度与进度 key 一致
					const savedSettings = progress.questionParams || progress.examSettings || {}
					getApp().globalData.currentExamSettings = {
						...savedSettings,
						uid: savedSettings.uid || savedSettings.library_uid || this.uid,
						chapter_uid: chapter.uid,
						paper_uid: savedSettings.paper_uid || this.uid,
						question_count: savedSettings.question_count || chapter.total_count,
						questions_type: progress.questionsType || this.questions_type,
						mode: progress.currentMode || savedSettings.mode || 'learnPractice'
					}
										
					// questionSetting.vue 会检测到 restore 参数，直接显示 commonQuestion 组件并恢复进度
					this.$func.navigatorTo(
						'/subpages/exam/questionSetting?uid=' + this.uid + 
						'&chapter_uid=' + chapter.uid + 
						'&paper_uid=' + this.uid + 
						'&question_count=' + chapter.total_count + 
						'&questions_type=' + this.questions_type +
						'&restore=true'
					)
				} catch (error) {
					console.error('[章节练习] 继续练习失败:', error)
					if (!this.$func.isRequestError(error)) {
						uni.showToast({
							title: '加载进度失败',
							icon: 'none'
						})
					}
				}
			},
			// 展开/折叠一级章节：展开时懒注入子级数据并查询其进度
			menuExpend(index) {
				const group = this.chapertList[index]
				if (!group) return
				const next = !this.expandedMap[group._key]
				this.$set(this.expandedMap, group._key, next)
				if (next) this.injectChildren(group)
			},
			// 切换子章节展开/折叠状态
		toggleChildChapter(item) {
			if (!item || !item.has_children) return
			const next = !this.expandedMap[item._key]
			this.$set(this.expandedMap, item._key, next)
			if (next) this.injectChildren(item)
		},
			// 下拉刷新开始
			onRefresh() {
				this.fetchQuestionChapter()
			},
			// 加载失败后重试
			retryLoad() {
				if (this.loading) return
				this.loadError = false
				this.isFirstLoad = true
				this.fetchQuestionChapter()
			},
			// 下拉刷新恢复
			onRefresherRestore() {
				// 可以添加一些恢复状态的逻辑
			},
			// 下拉刷新被中断
			onRefresherAbort() {
				// 可以添加一些中断处理的逻辑
			},
			// 判断单章节是否有答题进度：索引先做 O(1) 预筛，只有命中候选才读真实记录校验；
			// 索引不可用（历史数据/读取失败）时回落到逐章节读存储
			checkChapterProgress(chapterUid) {
				if (!chapterUid || !this._progressUserId) return false
				if (this._progressSet && !this._progressSet.has(String(chapterUid))) return false
				return hasExamProgress({
					userId: this._progressUserId,
					questionsType: parseInt(this.questions_type) || 0,
					libraryUid: this.uid || '',
					chapterUid
				})
			},
			// 展开时才注入子级数据：首屏 data 只含一级章节，降低 setData 体积
			injectChildren(node) {
				if (!node || node.children) return
				const cached = this._childrenCache && this._childrenCache[node._key]
				if (!cached || !cached.length) return
				// 注入前补齐直接子级的正确率与进度，避免注入后多次 $set 触发重传
				cached.forEach(child => {
					if (child.formattedAccuracy === null) {
						child.formattedAccuracy = this.formatAccuracy(child._accuracy)
						child.accuracyClass = this.getAccuracyClass(child._accuracy)
						delete child._accuracy
					}
					if (!child.progress_checked) {
						child.has_progress = this.checkChapterProgress(child.uid)
						child.progress_checked = true
					}
				})
				this.$set(node, 'children', cached)
			},
			async fetchQuestionChapter() {
				// 题库 uid 缺失时直接空结束，不发无效请求（装修直链、下拉刷新等路径均可能走到这里）
				if (!this.uid) {
					this.loading = false;
					this.isFirstLoad = false;
					return;
				}
				// 避免重复加载
				if (this.loading) {
					return;
				}
				this.loading = true
				try {
					// 章节列表单独请求：不再被 getUserInfo 的网络刷新拖慢首屏
					const res = await this.$api.apiQuestionChapterList({ uid: this.uid })

					if (res.code === 1) {
						if (!res.data || !Array.isArray(res.data)) {
							console.warn('[章节练习] 返回数据格式异常:', res.data);
							this.chapertList = [];
							this.$func.showToast('数据格式异常');
							this.loadError = true;
							this.loading = false;
							this.isFirstLoad = false;
							return res;
						}

						// 进度用户标识：优先同步读取（无网络），冷启动无缓存时才回落到接口
						let userId = getProgressUserId()
						if (!userId) {
							try {
								userId = pickUserId(await getUserInfo())
							} catch (_) {}
						}
						this._progressUserId = userId
						// 一次读取进度索引得到有进度的章节集合，后续判断都是 O(1)
						this._progressSet = getChapterProgressUidSet({
							userId,
							questionsType: parseInt(this.questions_type) || 0,
							libraryUid: this.uid
						})

						// 一次递归完成字段裁剪，子级数据缓存在非响应式对象里（正确率延迟到展开时格式化）
						this._childrenCache = {}
						this._nodeSeq = 0
						const chapertList = this.normalizeChapters(res.data)

						// 首屏只查一级章节进度
						chapertList.forEach(item => {
							item.has_progress = this.checkChapterProgress(item.uid)
							item.progress_checked = true
						})

						this.expandedMap = {}
						this.loadError = false
						this.loading = false;
						this.isFirstLoad = false;

						// 赋值数据：data 中只有一级，子级展开时才注入
						this.chapertList = chapertList;

						// 异步加载整体统计数据，不阻塞主流程
						this.fetchLibraryStats();
					} else {
						console.error('[章节练习] API返回错误:', res.msg);
						this.$func.showToast(res.msg || '加载失败');
						this.loadError = true;
						// API错误时也要关闭loading
						this.loading = false;
						this.isFirstLoad = false;
					}
					return res;
				} catch (err) {
					console.error('[章节练习] 加载失败:', err);
					if (!this.$func.isRequestError(err)) {
						this.$func.showToast('加载失败，请重试');
					}
					this.loadError = true;
					// 错误时也要关闭loading
					this.loading = false;
					this.isFirstLoad = false;
					throw err;
				} finally {
					// finally块中不再重复设置（已在成功分支中设置）
				}
			},
						
			// 获取题库整体统计数据
			async fetchLibraryStats() {
				if (!this.uid) return;
				try {
					// 统计为非关键数据：静默请求（不弹错误框），5xx/网络抖动重试一次
					let res = null;
					for (let attempt = 0; attempt < 2; attempt++) {
						try {
							res = await this.$api.apiQuestionLibraryStats({uid: this.uid}, { silentError: true });
							break;
						} catch (e) {
							if (attempt === 1) throw e;
							await new Promise(resolve => setTimeout(resolve, 400));
						}
					}
					if (res && res.code === 1 && res.data) {
						this.overallStats = {
							eliminated_errors: res.data.eliminated_errors || 0,
							total_answers: res.data.total_answers || 0,
							total_questions: res.data.total_questions || 0,
							total_errors: res.data.total_errors || 0,
							overall_accuracy: res.data.overall_accuracy || 0
						};
					} else {
						console.warn('[章节练习] 统计数据加载失败:', res && res.msg);
						// 失败保留上一次结果，不刷成 0
					}
				} catch (err) {
					// 统计数据加载失败不影响主流程，保持上一次结果
					console.warn('[章节练习] 统计数据加载失败:', err);
				}
			},
			
			// 一次递归完成：字段白名单裁剪、子级数据缓存（不进入响应式 data）
			// 只有首屏要渲染的一级章节才立即格式化正确率，子级延迟到展开时再算
			normalizeChapters(chapters) {
				if (!Array.isArray(chapters)) {
					console.error('[章节练习] normalizeChapters 参数错误:', chapters);
					return [];
				}
				return chapters.map(item => this.normalizeChapterNode(item, true));
			},

			normalizeChapterNode(item, withStats) {
				const uid = item.uid || item.id || '';
				const key = uid ? String(uid) : 'n' + (++this._nodeSeq);
				const accuracy = item.accuracy || 0;
				const node = {
					_key: key,
					uid,
					title: item.title || '',
					total_count: Number(item.total_count || item.exam_count || 0),
					done_count: Number(item.done_count || 0),
					formattedAccuracy: withStats ? this.formatAccuracy(accuracy) : null,
					accuracyClass: withStats ? this.getAccuracyClass(accuracy) : null,
					has_children: false,
					has_progress: false,
					progress_checked: false
				};
				if (!withStats) node._accuracy = accuracy;
				const children = Array.isArray(item.children) ? item.children : [];
				if (children.length) {
					node.has_children = true;
					// 子级先挂到非响应式缓存，展开时才注入 data
					this._childrenCache[key] = children.map(child => this.normalizeChapterNode(child, false));
				}
				return node;
			},
			
			/**
			 * 格式化正确率显示（使用数据适配器统一处理）
			 * @param {Number|String} accuracy - 正确率值
			 * @returns {String} 格式化后的正确率
			 */
			formatAccuracy(accuracy) {
				try {
					if (accuracy === null || accuracy === undefined || accuracy === '') {
						return '0.0';
					}
							
					// 使用适配器的类型安全处理
					const stats = ExamDataAdapter.formatStatistics({
						accuracy_rate: accuracy
					})
							
					// 保留一位小数
					return stats.accuracy_rate.toFixed(1);
				} catch (e) {
					console.error('formatAccuracy error:', e, accuracy);
					return '0.0';
				}
			},
			
			/**
			 * 根据正确率获取样式类（使用适配器统一处理）
			 * @param {Number|String} accuracy - 正确率值
			 * @returns {String} CSS类名
			 */
			getAccuracyClass(accuracy) {
				try {
					// 使用适配器的类型安全处理
					const stats = ExamDataAdapter.formatStatistics({
						accuracy_rate: accuracy
					})
					const numAccuracy = stats.accuracy_rate
							
					if (numAccuracy === 0) {
						return 'accuracy-none'; // 未答题
					} else if (numAccuracy < 60) {
						return 'accuracy-low'; // 低于60%
					} else if (numAccuracy < 80) {
						return 'accuracy-medium'; // 60-80%
					} else {
						return 'accuracy-high'; // 80%以上
					}
				} catch (e) {
					console.error('getAccuracyClass error:', e, accuracy);
					return 'accuracy-none';
				}
			}
		}
	}
</script>

<style scoped lang="scss">
	@import "@/scss/custom_nav_bar.scss";

	/* 顶部导航占位在 flex 布局中不参与压缩 */
	.tn-navbg {
		flex-shrink: 0;
	}

	.container {
		background-color: #f5f7fa;
		height: 100vh;
		display: flex;
		flex-direction: column;
		overflow: hidden;
		font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
		font-size: 28rpx;
		color: #333333;
	}

	/* 列表容器：flex 撑满剩余空间，scroll-view 必须有确定高度才能滚动 */
	.list-container {
		flex: 1;
		height: 0;
		min-height: 0;
		padding: 20rpx;
		box-sizing: border-box;
		-webkit-overflow-scrolling: touch;
	}

	/* 加载状态 */
	.loading-container {
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		gap: 20rpx;
		padding: 120rpx 0;
		background-color: #ffffff;
		margin: 20rpx;
		border-radius: 16rpx;
		box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.06);
	}

	.loading-text {
		font-size: 26rpx;
		color: #909399;
	}

	/* 空状态 */
	.empty-container {
		display: flex;
		justify-content: center;
		align-items: center;
		padding: 100rpx 20rpx;
		background-color: #ffffff;
		margin: 20rpx;
		border-radius: 16rpx;
		box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.06);
	}

	.empty-content {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 16rpx;
	}

	.empty-tip {
		font-size: 24rpx;
		color: #999999;
		text-align: center;
		line-height: 36rpx;
	}

	/* 加载失败重试按钮 */
	.retry-btn {
		margin-top: 12rpx;
		padding: 12rpx 48rpx;
		border-radius: 999rpx;
		background-color: var(--theme-main, #{$view-theme});
		color: #ffffff;
		font-size: 26rpx;
		line-height: 40rpx;
	}

	.retry-btn--hover {
		opacity: 0.85;
	}

	/* 分组项*/
	.group-item {
		margin-bottom: 20rpx;
		border-radius: 16rpx;
		overflow: hidden;
		background: #ffffff;
		box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.08);
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

		&:hover {
			transform: translateY(-2rpx);
			box-shadow: 0 6rpx 20rpx rgba(0, 0, 0, 0.12);
		}

		&.group-item-hover {
			transform: translateY(0);
			box-shadow: 0 2rpx 10rpx rgba(0, 0, 0, 0.06);
		}
	}

	/* 分组头部 */
	.group-header {
		display: flex;
		flex-direction: row;
		align-items: center;
		justify-content: space-between;
		gap: 20rpx;
		background-color: #ffffff;
		padding: 16rpx 20rpx;
		cursor: pointer;
		transition: all 0.3s ease;

		&.group-header-hover {
			background-color: #fafafa;
		}

		&.expanded {
			border-bottom-left-radius: 0;
			border-bottom-right-radius: 0;
			box-shadow: none;
		}
	}

	/* 分组头部内容区 - 包含标题和统计 */
	.group-header-content {
		display: flex;
		flex-direction: column;
		flex: 1;
		gap: 8rpx;
		padding: 2rpx 0;
		min-width: 0;
	}

	/* 分组标题区域 */
	.group-title-section {
		display: flex;
		align-items: center;
		flex: 1;
	}
	
	/* 所有层级的标题区域都垂直居中 */
	.item-title-section,
	.grandchild-title-section,
	.great-grandchild-title-section {
		display: flex;
		align-items: center;
		flex: 1;
	}
	
	/* 子章节头部容器（二级、三级、四级通用） */
	.item-header {
		display: flex;
		flex-direction: row;
		align-items: center;
		justify-content: space-between;
		gap: 20rpx;
		background-color: #ffffff;
		padding: 16rpx 20rpx;
	}
	
	/* 子章节内容区 - 包含标题和统计 */
	.item-header-content {
		display: flex;
		flex-direction: column;  /* 垂直布局，包含标题和统计 */
		flex: 1;  /* 占据剩余空间 */
		gap: 8rpx;
	}

	/* 箭头图标 */
	.arrow-icon {
		color: #909399;
		margin-right: 16rpx;
		width: 32rpx;
		height: 32rpx;
		text-align: center;
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		font-size: 32rpx;
		transform-origin: center;

		&.tn-icon-up-triangle {
			transform: rotate(180deg);
		}
	}

	.group-header.expanded .arrow-icon {
		color: var(--theme-main, #{$view-theme});
		transform: rotate(0deg);
	}

	/* 分组标题 */
	.group-title {
		color: #303133;
		font-size: 32rpx;
		line-height: 44rpx;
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
	
	/* 统计项 */
	.stats-item {
		display: flex;
		align-items: center;
		gap: 6rpx;
		padding: 8rpx 16rpx;
		background: linear-gradient(135deg, #f5f7fa 0%, #fafbfc 100%);
		border-radius: 20rpx;
		transition: all 0.3s ease;
		
		&.stats-item-hover {
			transform: scale(0.98);
			opacity: 0.9;
		}
	}
	
	/* 统计图标 */
	.stats-icon {
		font-size: 24rpx;
		line-height: 1;
	}

	/* 统计数据 */
	.group-stats {
		display: flex;
		align-items: center;
		gap: 20rpx;
	}

	/* 已做/总题数 */
	.stats-text {
		color: #606266;
		font-size: 24rpx;
		line-height: 1.4;
		font-weight: 500;
	}

	/* 正确率 */
	.accuracy-text {
		font-size: 24rpx;
		line-height: 1.4;
		font-weight: 600;
		transition: color 0.3s ease;
		
		/* 未答题 */
		&.accuracy-none {
			color: #909399;
		}
		
		/* 低于60% */
		&.accuracy-low {
			color: #F56C6C;
		}
		
		/* 60-80% */
		&.accuracy-medium {
			color: #E6A23C;
		}
		
		/* 80%以上 */
		&.accuracy-high {
			color: #67C23A;
		}
	}

	/* 练习/继续按钮：用原生 view 替代 tn-button，避免每节点一个自定义组件实例 */
	.chapter-btn {
		flex-shrink: 0;
		padding: 8rpx 28rpx;
		border-radius: 999rpx;
		color: #ffffff;
		font-size: 24rpx;
		line-height: 36rpx;
		white-space: nowrap;
	}

	.chapter-btn--practice {
		background-color: var(--theme-main, #{$view-theme});
	}

	.chapter-btn--continue {
		background: linear-gradient(135deg, var(--theme-main, #42B476) 0%, var(--theme-main-light, #66b1ff) 100%);
	}

	.chapter-btn--hover {
		opacity: 0.85;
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
		background-color: #fafafa;
		transition: all 0.3s ease;
		margin: 4rpx 0;

		&.list-item-vertical-hover {
			background-color: #f0f0f0;
		}

		&:not(:last-child) {
			border-bottom: 1rpx solid #f0f0f0;
		}
	}

	/* 垂直布局列表项 - 三级章节 */
	.grandchild-item-vertical {
		display: flex;
		background-color:#ffffff;
		flex-direction: column;
		padding-left: 40rpx;

		&.grandchild-item-vertical-hover {
			background-color: #e8e8e8;
		}

		&:last-child {
			border-bottom: none;
		}
	}

	/* 垂直布局列表项 - 四级章节 */
	.great-grandchild-item-vertical {
		display: flex;
		background-color:#ffffff;
		flex-direction: column;
		padding-left: 60rpx;

		&.great-grandchild-item-vertical-hover {
			background-color: #e0e0e0;
		}

		&:last-child {
			border-bottom: none;
		}
	}



	/* 子项箭头 */
	.child-arrow {
		color: #c0c4cc;
		margin-right: 16rpx;
		width: 32rpx;
		height: 32rpx;
		text-align: center;
		font-size: 32rpx;
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		transform-origin: center;
	}

	/* 子项标题 */
	.item-title {
		color: #606266;
		font-size: 30rpx;
		line-height: 42rpx;
		flex: 1;
	}

	/* 孙子章节标题 */
	.grandchild-title {
		font-size: 28rpx;
		color: #909399;
		font-weight: 400;
		line-height: 40rpx;
	}

	/* 曾孙子章节标题 */
	.great-grandchild-title {
		font-size: 26rpx;
		color: #909399;
		font-weight: 400;
		line-height: 38rpx;
	}

	/* 二级、三级和四级章节的统计数据 - 统一与一级章节样式 */
	.item-stats-under-title {
		display: flex;
		align-items: center;
		gap: 20rpx;
		width: 100%;
	}

	/* 空提示 */
	.empty-children {
		padding: 32rpx 30rpx;
		background-color: #fafafa;
		border-top: 1rpx solid #f0f0f0;
		border-bottom-left-radius: 16rpx;
		border-bottom-right-radius: 16rpx;
	}

	.empty-text {
		color: #909399;
		font-size: 28rpx;
		text-align: center;
		line-height: 40rpx;
	}

	/* 有子章节的样式 */
	.item-header.has-children {
		cursor: pointer;
	}

	/* 孙子章节容器 */
	.grandchildren-container {
		background-color: transparent;
		overflow: hidden;
	}

	/* 曾孙子章节容器 */
	.great-grandchildren-container {
		background-color: transparent;
		overflow: hidden;
	}
	/* 数据统计区域 start */
  .stats-section {
    flex-shrink: 0;
    .stats-grid {
      display: flex;
      justify-content: space-between;
      margin: 20rpx;
      padding: 0;
      gap: 20rpx;
      
      .stat-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16rpx;
        padding: 24rpx 20rpx;
        background: linear-gradient(135deg, #F5F7FA 0%, #E4ECF7 100%);
        border-radius: 16rpx;
        box-shadow: 0 4rpx 12rpx rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1rpx solid rgba(255, 255, 255, 0.8);
        
        &:hover,
        &.stat-item-hover {
          transform: translateY(-4rpx);
          box-shadow: 0 8rpx 24rpx rgba(91, 127, 232, 0.15);
          background: linear-gradient(135deg, #E4ECF7 0%, #D1E0FA 100%);
        }
        
        .stat-value {
          font-size: 32rpx;
          font-weight: bold;
          letter-spacing: 2rpx;
          
          &.primary {
            color: #5B7FE8;
          }
          
          &.success {
            color: #52C988;
          }
          
          &.error {
            color: #FF6B81;
          }
        }
        
        .stat-label {
          font-size: 24rpx;
          color: #666666;
          letter-spacing: 1rpx;
          font-weight: 500;
        }
      }
    }
}
	/* 数据统计区域 end */
</style>