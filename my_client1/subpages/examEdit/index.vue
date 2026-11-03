<template>
  <view class="common-question-container" :style="themeVars">
    <!-- 自定义导航栏 -->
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
		
		<view class="nav-title tn-flex tn-flex-col-center tn-flex-row-center">
			<text class="tn-text-bold tn-text-xl tn-color-white">
			试题列表
			</text>
		</view>
		</tn-nav-bar>
	</view>

    <!-- 搜索区域 -->
    <view
      class="search-area"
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
          @save="(subjects) => { saveSubjectsToStorage(subjects); myQuestionLibList = [...subjects]; updateScrollList() }"
          @add="(subject, subjects) => { saveSubjectsToStorage(subjects); myQuestionLibList = [...subjects]; updateScrollList() }"
          @remove="(index, subjects) => { saveSubjectsToStorage(subjects); myQuestionLibList = [...subjects]; updateScrollList() }"
        />
		
      <view class="search-box tn-padding-xs tn-bg-white">
        <view class="tn-flex tn-flex-row-center tn-flex-col-center">
          <view class="search-input-wrapper tn-flex tn-flex-row-center tn-flex-col-center">
            <text class="tn-icon-search tn-color-gray tn-margin-right-sm" />
            <input
              v-model="queryParams.keywords"
              type="text"
              placeholder="搜索点什么呢"
              class="search-input"
              confirm-type="search"
              @confirm="search"
            >
			<tn-button 
            size="sm" 
            shape="round"
			padding="30rpx 40rpx"
            backgroundColor="tn-cool-bg-color-9"
            font-color="tn-color-white"
            class="tn-margin-left"
            @click="search"
          >
            搜索
          </tn-button>
          </view>
          
        </view>
      </view>

	  <!-- 筛选和排序容器 -->
      <view class="filter-sort-container tn-flex tn-flex-row-center tn-flex-col-center tn-bg-white tn-padding-xs">
        
        <!-- 题型筛选 -->
        <view class="filter-item tn-flex tn-flex-row tn-align-center">
          <tn-tag
            :type="typeFilter ? 'primary' : 'default'"
            @click="showTypeSelect = true"
            backgroundColor="#F5F7FA"
            class="filter-value-tag"
            fontSize="24"
            shape="round"
            size="sm"
          >
            {{ currentTypeLabel }}
          </tn-tag>
        </view>
		<!-- 难度筛选 -->
        <view class="filter-item tn-flex tn-flex-row tn-align-center">
          <tn-tag
            :type="levelFilter ? 'primary' : 'default'"
            @click="showLevelSelect = true"
            backgroundColor="#F5F7FA"
            class="filter-value-tag"
            fontSize="24"
            shape="round"
            size="sm"
          >
            {{ currentLevelLabel }}
          </tn-tag>
        </view>
		<!-- 章节筛选 -->
        <view class="filter-item tn-flex tn-flex-row tn-align-center">
          <tn-tag
            :type="chapterFilter ? 'primary' : 'default'"
            @click="showChapterSelect = true"
            backgroundColor="#F5F7FA"
            class="filter-value-tag"
            fontSize="24"
            shape="round"
            size="sm"
          >
            {{ currentChapterLabel }}
          </tn-tag>
        </view>
		<!-- 排序方式 -->
        <view class="filter-item tn-flex tn-flex-row tn-align-center">
          <tn-tag
            :type="sortBy !== 'default' ? 'primary' : 'default'"
            @click="showSortSelect = true"
            backgroundColor="#F5F7FA"
            class="filter-value-tag"
            fontSize="24"
            shape="round"
            size="sm"
          >
            {{ currentSortLabel }}
          </tn-tag>
        </view>
      </view>
      
      <!-- 筛选和排序选择器 -->
      <tn-select
        v-model="showTypeSelect"
        :searchShow="false"
        :list="typeFilterOptions"
        @confirm="onTypeSelectConfirm"
        @cancel="showTypeSelect = false"
        title="选择题型"
      />
      
      <tn-select
        v-model="showLevelSelect"
        :searchShow="false"
        :list="levelFilterOptions"
        @confirm="onLevelSelectConfirm"
        @cancel="showLevelSelect = false"
        title="选择难度"
      />
      
      <tn-select
        v-model="showChapterSelect"
        mode="multi-auto"
        :list="chapterFilterOptions"
        @confirm="onChapterSelectConfirm"
        @cancel="showChapterSelect = false"
        title="选择章节"
      />
      
      <tn-select
        v-model="showSortSelect"
        :searchShow="false"
        :list="sortOptions"
        @confirm="onSortSelectConfirm"
        @cancel="showSortSelect = false"
        title="选择排序方式"
      />
    </view>

	<!-- 添加按钮开始 -->
	<!-- 压屏窗-->
    <tn-landscape :show="show2" @close="closeLandscape" closePosition="bottom" :closeSize="60">
      <view class="tn-flex" style="margin-bottom: 100rpx;padding-top: 46vh;">
        <view class="tn-flex-1 tn-margin-sm tn-radius" @click="navCreate">
          <view class="tn-flex tn-flex-direction-column tn-flex-row-center tn-flex-col-center">
            <view class="icon9__item--icon tn-flex tn-flex-row-center tn-flex-col-center tn-shadow-blur tn-bg-cyan tn-color-white">
              <view class="tn-icon-add-fill"></view>
            </view>  
            <view class="tn-color-white tn-text-sm tn-text-center">
              <text class="tn-text-ellipsis">创建试题</text>
            </view>
          </view>
        </view>
        <view class="tn-flex-1 tn-margin-sm tn-radius" @click="navBuild">
          <view class="tn-flex tn-flex-direction-column tn-flex-row-center tn-flex-col-center">
            <view class="icon9__item--icon tn-flex tn-flex-row-center tn-flex-col-center tn-shadow-blur tn-bg-blue tn-color-white">
              <view class="tn-icon-folder-add-fill"></view>
            </view>  
            <view class="tn-color-white tn-text-sm tn-text-center">
              <text class="tn-text-ellipsis">文本导入</text>
            </view>
          </view>
        </view>
      </view>
    </tn-landscape>
	<view class="edit tnxuanfu" @tap="showLandscape">
      <view class="bg0 pa">
        <view class="bg1">
          <image src="/static/my6.png" class="button-shop shadow"></image>
        </view>
      </view>
      <view class="hx-box pa">
        <view class="pr">
          <view class="hx-k1 pa0">
            <view class="span"></view>
          </view>
          <view class="hx-k2 pa0">
            <view class="span"></view>
          </view>
          <view class="hx-k3 pa0">
            <view class="span"></view>
          </view>
          <view class="hx-k4 pa0">
            <view class="span"></view>
          </view>
          <view class="hx-k5 pa0">
            <view class="span"></view>
          </view>
          <view class="hx-k6 pa0">
            <view class="span"></view>
          </view>
        </view>
      </view>
    </view>
	<!-- 添加按钮结束 -->

    <!-- 题目列表区域 -->
    <view class="question-list-container">
      <view class="tn-padding">
        <block
          v-for="(item, index) in questionList"
          :key="item.uid"
        >
          <view class="question-item tn-bg-white tn-padding tn-margin-bottom tn-border-radius tn-shadow-sm">
            <!-- 题目内容 -->
            <view class="question-content tn-margin-bottom">
              <view class="tn-margin-bottom-sm">
                <view
                  class="title-text"
                  v-html="item.title.replace(/<[^>]*>/g, '')"
                />
              </view>
              <view class="tn-flex tn-align-items-center tn-margin-bottom">
                <view class="=tn-text-sm tn-color-gray">
                  题型:{{ item.exam_type_name }}
                </view>
                <view class="tn-text-sm tn-color-gray tn-margin-left-sm">
                  难度:{{ ['', '简单', '中等', '困难'][item.exam_level] || '未设置' }}
                </view>
                <view class="tn-text-sm tn-color-gray tn-margin-left">
                  分值:{{ item.score }}分
                </view>
                <view :class="['tn-text-sm tn-margin-left-sm', item.is_show === 1 ? 'tn-color-green' : 'tn-color-red']">
                  状态:{{ item.is_show === 1 ? '显示' : '隐藏' }}
                </view>
              </view>
            </view>
            
            <!-- 选项区域 -->
            <view class="question-options tn-margin-bottom">
              <!-- 普通试题选项 -->
              <template v-if="item.exam_type !== 6">
                <view
                  v-for="(v, k) in (item.option || []).filter(isRealOption)"
                  :key="k"
                  class="option-item tn-margin-bottom-xs tn-padding-xs tn-border-radius"
                  :class="{'option-correct': isOptionCorrect(v), 'option-selected': v.is_selected}"
                >
                  <text class="option-check">
                    {{ v.check + `、` }}
                  </text>
                  <view
                    class="option-text"
                    v-html="v.title.replace(/<[^>]*>/g, '')"
                  />
                </view>
              </template>
              
              <!-- 案例题特殊处理 -->
              <template v-else>
                <view
                  v-for="(subQuestion, index) in item.option"
                  :key="index"
                  class="case-sub-question tn-margin-bottom tn-padding tn-bg-white tn-border-radius"
                >
                  <view class="sub-question-title tn-margin-bottom-sm">
                    <text class="tn-text-bold">
                      第{{ index + 1 }}题：
                    </text>
                    <view v-html="subQuestion.title.replace(/<[^>]*>/g, '')" />
                  </view>
                  
                  <!-- 子试题的选项 -->
                  <view class="sub-question-options tn-margin-left">
                    <!-- 普通选择题/判断题 -->
                    <template v-if="subQuestion.exam_type == '1' || subQuestion.exam_type == 1 || subQuestion.exam_type == '2' || subQuestion.exam_type == 2 || subQuestion.exam_type == '3' || subQuestion.exam_type == 3">
                      <view
                        v-for="(childOption, childIndex) in (subQuestion.children || []).filter(isRealOption)"
                        :key="childIndex"
                        class="option-item tn-margin-bottom-xs tn-padding-xs tn-border-radius"
                        :class="{'option-correct': isOptionCorrect(childOption), 'option-selected': childOption.is_selected}"
                      >
                        <text class="option-check">
                          {{ childOption.check + `、` }}
                        </text>
                        <view
                          class="option-text"
                          v-html="childOption.title.replace(/<[^>]*>/g, '')"
                        />
                      </view>
                    </template>
                    
                    <!-- 问答题 - 不显示选项序号 -->
                    <template v-else>
                      <view
                        v-for="(childOption, childIndex) in (subQuestion.children || []).filter(isRealOption)"
                        :key="childIndex"
                        class="option-item tn-margin-bottom-xs tn-padding-xs tn-border-radius"
                        :class="{'option-correct': isOptionCorrect(childOption), 'option-selected': childOption.is_selected}"
                      >
                        <view
                          class="option-text"
                          v-html="childOption.title.replace(/<[^>]*>/g, '')"
                        />
                      </view>
                    </template>
                  </view>
                  
                  <!-- 子试题的答案内容 -->
                  <view class="sub-question-answer tn-margin-top-sm tn-color-gray tn-text-sm">
                    <text class="tn-text-bold">
                      参考答案：
                    </text>
                    <view
                      v-if="subQuestion.answerContent"
                      v-html="subQuestion.answerContent"
                    />
                    <view v-else>
                      {{ subQuestion.answer || '' }}
                    </view>
                  </view>
                </view>
              </template>
            </view>
            
            <!-- 操作按钮组 -->
            <view class="action-buttons tn-flex tn-flex-row-between tn-padding-top-xs tn-border-solids-top">
              <view class="tn-flex tn-flex-row-left">
                <!-- 点赞按钮 -->
                <view
                  class="action-btn"
                  @click="handleLike(item, index)"
                >
                  <text :class="item.is_like ? 'tn-icon-like-fill tn-color-red' : 'tn-icon-like tn-color-gray'" />
                  <text
                    class="action-text"
                    :class="{ 'tn-color-red': item.is_like }"
                  >
                    {{ item.like_count || 0 }}
                  </text>
                </view>
                
                <!-- 收藏按钮 -->
                <view
                  class="action-btn tn-margin-left"
                  @click="questionCollection(item, item.is_collection ? 2 : 1, index)"
                >
                  <text :class="item.is_collection ? 'tn-icon-star-fill tn-color-orangeyellow' : 'tn-icon-star tn-color-gray'" />
                  <text
                    class="action-text"
                    :class="{ 'tn-color-orangeyellow': item.is_collection }"
                  >
                    {{ item.collect_count || 0 }}
                  </text>
                </view>
              </view>
              
              <view class="tn-flex tn-flex-row-right">
                <!-- 解析按钮 -->
                <view
                  class="action-btn"
                  @click="openAnalysisPop(item)"
                >
                  <text class="tn-icon-info tn-color-blue" />
                  <text class="action-text tn-color-blue">
                    查看解析
                  </text>
                </view>
                
                <!-- 操作按钮 -->
                <view
                  class="action-btn"
                  @click="openActionSheet(item)"
                >
                  <text class="tn-icon-edit-form tn-color-grey" />
                  <text class="action-text tn-color-grey">
                    操作
                  </text>
                </view>
              </view>
            </view>
          </view>
        </block>
      </view>
      
      <!-- 空状态 -->
      <view
        v-if="questionList.length === 0"
        class="empty-state tn-padding tn-text-center tn-color-gray"
      >
        <text class="tn-icon-information-circle tn-text-3xl tn-margin-bottom" />
        <text class="tn-block tn-margin-bottom-sm">
          暂无搜索结果
        </text>
        <text class="tn-text-sm">
          请尝试其他关键词
        </text>
      </view>
    </view>

    <!-- 试题解析弹窗 -->
    <tn-popup
      v-model="showExamAnsy"
      mode="bottom"
      width="100%"
      height="70%"
      close-icon-size="60"
      border-radius="20 20 0 0"
      @close="closeAnalysisPop"
    >
      <view class="tn-padding">
        <view class="tn-flex tn-flex-row-between tn-align-items-center tn-margin-bottom">
          <view class="tn-text-lg tn-text-bold">
            {{ showAnalysisTitle }}
          </view>
          <text
            class="tn-icon-close tn-color-gray"
            @click="closeAnalysisPop"
          />
        </view>
        
        <!-- 整合AnalysisSection组件的完整功能 -->
        <view class="analysis-section">
          <!-- 章节信息 -->
          <view class="section-block">
            <view class="section-header">
              <text class="tn-margin-right-xs" />
              <text class="section-title tn-text-bold tn-text-lg">
                章节信息
              </text>
            </view>
            <view class="content-wrapper tn-padding">
              <view
                v-if="currentQuestion && currentQuestion.chapter"
                class="chapter-info"
              >
                <text class="tn-icon-folder tn-color-indigo tn-margin-right-xs" />
                <text>
                  <!-- 显示完整的父子章节路径 -->
                  <template v-if="currentQuestion.chapter.parent && currentQuestion.chapter.parent.title">
                    {{ currentQuestion.chapter.parent.title }} / 
                  </template>
                  {{ currentQuestion.chapter.title }}
                </text>
              </view>
              <view
                v-else
                class="no-content"
              >
                <text class="tn-color-grey">
                  暂无章节信息
                </text>
              </view>
            </view>
          </view>
          
          <!-- 试题解析 -->
          <view class="section-block">
            <view class="section-header">
              <text class="tn-margin-right-xs" />
              <text class="section-title tn-text-bold tn-text-lg">
                试题解析
              </text>
            </view>
            <view class="content-wrapper tn-padding">
              <mp-html
                v-if="currentQuestion && currentQuestion.analysis"
                :content="currentQuestion.analysis"
                :lazy-load="true"
              />
              <view
                v-else
                class="no-content"
              >
                <text class="tn-color-grey">
                  暂无解析内容
                </text>
              </view>
            </view>
          </view>
          
          <!-- 名师点评 -->
          <view class="section-block">
            <view class="section-header">
              <text class="tn-margin-right-xs" />
              <text class="section-title tn-text-bold tn-text-lg">
                名师点评
              </text>
            </view>
            <view class="content-wrapper tn-padding">
              <mp-html
                v-if="currentQuestion && currentQuestion.commentaries"
                :content="currentQuestion.commentaries"
                :lazy-load="true"
              />
              <view
                v-else
                class="no-content"
              >
                <text class="tn-color-grey">
                  暂无名师点评
                </text>
              </view>
            </view>
          </view>
          
          <!-- 知识点 -->
          <view class="section-block">
            <view class="section-header">
              <text class="tn-margin-right-xs" />
              <text class="section-title tn-text-bold tn-text-lg">
                知识点
              </text>
            </view>
            <view class="content-wrapper tn-padding">
              <view
				v-if="currentQuestion.Knowledge && currentQuestion.Knowledge.length > 0" 
				class="knowledge-tags"
				>
				<view class="tn-tag-content tn-text-justify">
					<view v-for="(item, index) in currentQuestion.Knowledge" 
					:key="index" 
					class="tn-tag-content__item tn-margin-right tn-round tn-text-sm tn-text-bold" 
					:class="[$tn.color.getRandomColorClass('color', index),$tn.color.getRandomColorClass('bg', index)+'--light']"
					>
					<text class="tn-tag-content__item--prefix">#</text> {{ item.title }}
					</view>
				</view>
				</view>
              <view
                v-else
                class="no-content"
              >
                <text class="tn-color-grey">
                  暂无知识点关联
                </text>
              </view>
            </view>
          </view>
        </view>
      </view>
    </tn-popup>

    <!-- 试题反馈弹窗 -->
    <tn-popup
      v-model="showExamFeek"
      mode="center"
      width="90%"
      close-icon-size="60"
      :showCloseBtn="true"
      border-radius="12"
      @close="closeExamFeek"
    >
      <view class="tn-padding">
        <!-- 表单标题 -->
        <view class="form-header tn-margin-bottom">
          <text class="tn-text-bold tn-text-lg">
            试题纠错
          </text>
          <text class="tn-text-sm tn-color-gray">
            请填写详细纠错信息，以便我们更快验证并解决问题
          </text>
        </view>
        
        <!-- 表单内容 -->
        <tn-form
          ref="errorForm"
          :model="model"
          :error-type="errorType"
          :label-position="labelPosition"
        >
          <tn-form-item label="类型" prop="correction_type" :labelPosition="labelPosition" :labelAlign="labelAlign">
            <tn-checkbox-group v-model="model.correction_type" :width="checkboxWidth" :wrap="checkboxWrap" @change="checkboxGroupChange">
              <tn-checkbox v-for="(item, index) in checkboxList" :key="index" :activeColor="mainColor" :name="item.name" :disabled="item.disabled">{{ item.name }}</tn-checkbox>
            </tn-checkbox-group>
          </tn-form-item>
          
          <!-- 纠错原因 -->
          <tn-form-item label="内容" prop="desc" :labelPosition="labelPosition" :labelAlign="labelAlign">
            <tn-input v-model="model.desc" type="textarea" class="comment-textarea" placeholder="请输入详细纠错内容，以便我们更快验证并解决问题"></tn-input>
          </tn-form-item>
        </tn-form>
        
        <!-- 提交按钮 -->
        <view class="submit-btn-container tn-margin">
          <tn-button 
            backgroundColor="tn-cool-bg-color-6" 
            font-color="#FFFFFF"
            width="100%"
            :loading="submitting"
            :round="true"
            size="lg"
            @click="submitFeedback"
          >
            {{ submitting ? '提交中...' : '提交' }}
          </tn-button>
        </view>
      </view>
    </tn-popup>
    
    <!-- 操作菜单 -->
    <tn-action-sheet
      v-model="showActionSheet"
      :list="actionSheetList"
      @click="handleActionSheetClick"
      :tips="{ text: '请选择操作' }"
    />

    <!-- 文本导入弹窗 -->
    <tn-popup
      v-model="textImportVisible"
      mode="bottom"
      width="100%"
      height="80%"
      close-icon-size="60"
      border-radius="20 20 0 0"
    >
      <view class="tn-padding">
        <view class="tn-text-lg tn-text-bold tn-margin-bottom-sm">文本导入试题</view>
        <view class="tn-text-xs tn-color-gray tn-margin-bottom">
          每题用 <text class="tn-color-blue">===</text> 分隔，支持单选/多选/判断题<br>
          <text class="tn-color-gray">格式示例：</text><br>
          ===<br>
          单选题<br>
          题干: 下列哪个是...<br>
          A. 选项A<br>B. 选项B<br>C. 选项C<br>D. 选项D<br>
          答案: A<br>
          解析: 选A因为...<br>
          ===<br>
          判断题<br>
          题干: 地球是平的<br>
          答案: 错误
        </view>
        <textarea
          v-model="textImportContent"
          placeholder="请按格式粘贴试题..."
          style="width: 100%; height: 500rpx; border: 1px solid #ddd; border-radius: 10rpx; padding: 20rpx; font-size: 28rpx;"
          :disabled="textImportParsing"
        />
        <view class="tn-flex tn-flex-row tn-margin-top-sm tn-gap-sm">
          <tn-button
            flex
            plain
            @click="textImportVisible = false"
            :disabled="textImportParsing"
          >取消</tn-button>
          <tn-button
            flex
            background-color="#F1C68E"
            :disabled="textImportParsing || !textImportContent.trim()"
            @click="submitTextImport"
          >
            {{ textImportParsing ? '导入中...' : '开始导入' }}
          </tn-button>
        </view>
      </view>
    </tn-popup>

    <!-- 删除试题确认弹窗 -->
    <tn-modal
      v-model="showDeleteModal"
      :width="'75%'"
      title="确认删除"
      content="确定要删除这道试题吗？删除后不可恢复。"
      :button="[
        { text: '取消', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '确定删除', backgroundColor: '#F56C6C', fontColor: '#FFFFFF' }
      ]"
      :maskCloseable="false"
      :showCloseBtn="true"
      @click="handleDeleteModalClick"
    />
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import ExamDataAdapter from '@/util/examDataAdapter.js'
	import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
	export default {
		name: 'QuestionSearch',
		components: {
			SubjectTabsManager
		},
		mixins: [template_page_mixin],
		data() {
			return {
			showExamFeek: false,
			showExamAnsy: false,
			examAnsy: '', // 试题解析
			showAnalysisTitle: '试题解析', // 弹窗标题
			currentQuestion: {}, // 当前查看解析的题目信息
			currentFeedbackQuestion: {}, // 当前反馈的题目信息
			mainColor: getApp().globalData.mainColor || '#42B476', // 默认主色背景
			// 删除试题确认弹窗
			showDeleteModal: false,
			deleteTargetUid: '',
			// 科目管理
			showSubjectPopup: false, // 控制科目管理弹窗显示/隐藏
			loadingQuestionLib: false, // 加载状态
			questionLibList: [], // 全部科目列表
			myQuestionLibList: [], // 我的科目列表
			scrollList: [], // 科目切换标签列表
			currentSubjectIndex: 0, // 当前选中的科目索引
			selectedCategoryUid: uni.getStorageSync('selectedCategoryUid'), // 从本地存储中恢复分类ID
			queryParams: {
				page_no: 1,
				page_size: 20,
				keywords: '',
				uid: 0
			},
			// 文本导入
			textImportVisible: false,
			textImportContent: '',
			textImportParsing: false,
			questionList: [],
			totalCount: 0, // 总数据量
			isLoading: false, // 是否正在加载
			// 筛选和排序
			typeFilter: '', // 题型筛选
			levelFilter: '', // 难度筛选
			chapterFilter: '', // 章节筛选
			sortBy: 'default', // 排序方式
			// 筛选选项
			typeFilterOptions: [
				{ label: '全部题型', value: '' }
			],
			levelFilterOptions: [
				{ label: '全部难度', value: '' }
			],
			chapterFilterOptions: [
				{ label: '全部章节', value: '' }
			],
			// 排序选项
			sortOptions: [
				{ label: '默认排序', value: 'default' },
				{ label: '收藏数', value: 'collect_count' },
				{ label: '点赞数', value: 'like_count' },
				{ label: '总做题人次', value: 'do_count' },
				{ label: '答对次数', value: 'correct_count' },
				{ label: '正确率', value: 'correct_rate' }
			],
			// 选择器显示状态
			showStatusSelect: false,
			showTypeSelect: false,
			showLevelSelect: false,
			showChapterSelect: false,
			showSortSelect: false,
			// 操作菜单
			showActionSheet: false,
			actionSheetList: [
				{ text: '隐藏/显示', color: '#606266' },
				{ text: '编辑', color: '#409EFF' },
				{ text: '删除', color: '#F56C6C' }
			],
			currentActionItem: null,
			/* 压屏窗*/
			show2: false,
			maskCloseable: true,
			// 反馈表单数据
			model: {
				correction_type: [],
				desc: ''
			},
			// 表单配置
			errorType: 'message',
			labelPosition: 'left',
			labelAlign: 'left',
			checkboxWidth: '100%',
			checkboxWrap: true,
			// 提交状态
			submitting: false,
			// 纠错类型选项
			checkboxList: [
				{ name: '题干错误', disabled: false },
				{ name: '选项错误', disabled: false },
				{ name: '答案错误', disabled: false },
				{ name: '解析错误', disabled: false },
				{ name: '其他错误', disabled: false }
			]
		}
		},
		computed: {
			// 当前选中的题型标签
			currentTypeLabel() {
				const option = this.typeFilterOptions.find(item => item.value === this.typeFilter);
				return option ? option.label : '题型';
			},
			// 当前选中的难度标签
			currentLevelLabel() {
				const option = this.levelFilterOptions.find(item => item.value === this.levelFilter);
				return option ? option.label : '难度';
			},
			// 当前选中的章节标签
			currentChapterLabel() {
				const option = this.chapterFilterOptions.find(item => item.value === this.chapterFilter);
				return option ? option.label : '试题章节';
			},
			// 当前选中的排序标签
			currentSortLabel() {
				const option = this.sortOptions.find(item => item.value === this.sortBy);
				return option ? option.label : '排序方式';
			}
		},
		onLoad(option) {
			this.queryParams.uid = option.uid || ''
			// #ifdef MP-WEIXIN
			this.$tn.mpShare = {
				share: false,
			}
			if (!this.$tn.mpShare.share) {
				uni.hideShareMenu()
			}
			// #endif
			// 加载字典数据（题型和难度）
			this.loadDictData();
			// 从本地存储中恢复用户选择的科目
			this.restoreUserSubjects();
		},
		onShow() {
			const newCategoryUid = uni.getStorageSync('selectedCategoryUid');
			const categoryChanged = newCategoryUid && newCategoryUid !== this.selectedCategoryUid;
			if (categoryChanged) {
				this.selectedCategoryUid = newCategoryUid;
				this.loadQuestionLibList();
			}
			// 每次 onShow 都恢复最新科目列表（已增强：同步全局 knowledge 存储 + tabIndex 恢复 + 变化检测，变化时内部自动触发 loadFilterOptions + fetchExamList）
			this.restoreUserSubjects();
		},
		methods: {
			// 正确答案高亮判定：兼容历史 is_check 的 "1"/1/true 等多种写法
			isOptionCorrect(opt) {
				return ExamDataAdapter.isOptionCorrect(opt && opt.is_check)
			},
			// 过滤掉空选项与编辑器占位符（如“请输入试题选项”），避免多出一行无效选项
			isRealOption(opt) {
				if (!opt) return false
				const raw = String(opt.title == null ? '' : opt.title)
				// 含图片/公式的合法选项即使无纯文本也保留
				if (/<img|<image|src=|<eq|formula/i.test(raw)) return true
				const t = raw.replace(/<[^>]*>/g, '').trim()
				if (!t) return false
				const placeholders = ['请输入试题选项', '请输入选项', '请输入选项内容', '请输入试题题干', '请输入题干']
				return placeholders.indexOf(t) === -1
			},
			// 返回上一页
			goBack() {
				uni.navigateBack()
			},
			
			// 搜索功能
			search() {
				this.queryParams.page_no = 1
				this.questionList = []
				this.totalCount = 0
				this.fetchExamList()
			},
			// 获取题目列表
			fetchExamList() {
				// 检查是否正在加载或已加载完所有数据
				if (this.isLoading || (this.totalCount > 0 && this.questionList.length >= this.totalCount)) {
					return
				}
				
				this.isLoading = true
				uni.showLoading({
					title: '努力加载中...',
					mask: true
				})
				
				// 构建带有筛选和排序参数的请求参数
				const requestParams = {
					...this.queryParams,
					exam_type: this.typeFilter,
					exam_level: this.levelFilter,
					chapter_uid: this.chapterFilter,
					sort_by: this.sortBy,
					is_edit: true
				}
				
				// 使用正确的API方法名，参考commonQuestion.vue中的API调用方式
				this.$api.apiQuestionSearchList(requestParams).then(res => {
					uni.hideLoading()
					this.isLoading = false
					if (res && res.code === 1) {
						// 确保res.data存在且结构正确
						if (res.data) {
							// 更新总数据量
							this.totalCount = res.data.count || 0
							
							// 确保res.data.lists存在且是数组
							if (res.data.lists && Array.isArray(res.data.lists)) {
								// 处理返回的数据，添加answer_str字段
								const processedList = res.data.lists.map(item => {
									// 使用数据适配器统一处理答案解析
									const answerArray = ExamDataAdapter.normalizeAnswer(item.answer)
																		// 单选/多选/判断题：后端 searchOptionList 不返回 is_check，这里依据正确答案给选项打标，供列表高亮
																		if (item.exam_type !== 6 && Array.isArray(item.option)) {
																			item.option.forEach(opt => {
																				if (opt && answerArray.indexOf(String(opt.check == null ? '' : opt.check).trim()) !== -1) {
																					opt.is_check = '1'
																				}
																			})
																		}
																
									// 生成answer_str，去除HTML标签
									item.answer_str = answerArray.map(answer => {
										// 去除HTML标签
										return answer.replace(/<[^>]+>/g, '')
									}).join(',')
																
									// 案例题特殊处理：将答案数组与子试题关联
									if (item.exam_type === 6 && Array.isArray(item.option)) {
										item.option.forEach((subQuestion, index) => {
											// 为每个子试题添加对应的答案
											if (answerArray[index] !== undefined) {
												let subAnswer = answerArray[index]
												// 去除HTML标签
												subAnswer = subAnswer.replace(/<[^>]+>/g, '')
												subQuestion.answer = subAnswer
											} else {
												subQuestion.answer = ''
											}
										})
									}
									
									// 确保is_collection、is_like、like_count、collect_count有默认值
									item.is_collection = item.is_collection || false
									item.is_like = item.is_like || false
									// 如果已经收藏，collect_count至少为1
									item.collect_count = item.collect_count || (item.is_collection ? 1 : 0)
									// 如果已经点赞，like_count至少为1
									item.like_count = item.like_count || (item.is_like ? 1 : 0)
									
									return item
								})
								
								this.questionList.push(...processedList)
								// 只有当还有更多数据时，才增加页码
								if (this.questionList.length < this.totalCount) {
									this.queryParams.page_no += 1
								}
							}
						} else {
							// 处理数据格式错误
							this.$func.showToast('数据格式错误')
						}
					} else {
						this.$func.showToast(res.msg || '请求失败，请稍后重试')
					}
				}).catch(error => {
					uni.hideLoading()
					this.isLoading = false
					console.error('请求错误:', error)
					this.$func.showToast('网络错误，请检查网络连接')
				})
			},
			// 收藏/取消收藏
			async questionCollection(row, action, index) {
				try {
					// 检查参数是否完整
					if (!row || !row.uid) {
						console.error('收藏操作参数不完整:', { row });
						this.$func.showToast('操作失败，请稍后重试');
						return;
					}
					
					const params = {
						uid: this.queryParams.uid,
						question_uid: row.uid,
						action: action,
						exam_type: row.exam_type || 0,
						exam_type_name: row.exam_type_name || '',
						chapter_uid: row.chapter_uid || '',
						title: row.title || '',
						exam_level: row.exam_level || 0,
						score: row.score || 0,
						correct_answer: row.answer_str || ''
					};
					
					const res = await this.$api.apiQuestionCollection(params);
					
					// 检查res是否存在
					if (res && res.code === 1) {
						this.$func.showToast(res.msg);
						if (this.questionList && this.questionList[index] !== undefined) {
							if (action === 1) {
								this.questionList[index].is_collection = true;
								this.questionList[index].collect_count = (this.questionList[index].collect_count || 0) + 1;
							} else {
								this.questionList[index].is_collection = false;
								this.questionList[index].collect_count = Math.max(0, (this.questionList[index].collect_count || 0) - 1);
							}
						}
					} else {
						this.$func.showToast(res?.msg || '操作失败，请稍后重试');
					}
				} catch (error) {
					console.error('收藏操作失败:', error);
					if (!this.$func.isRequestError(error)) {
						this.$func.showToast('操作失败，请稍后重试');
					}
				}
			},
			// 显示解析
			openAnalysisPop(row) {
				this.showExamAnsy = true
				this.examAnsy = row.analysis || ''
				this.currentQuestion = {
					...row,
					// 确保knowledge是数组格式
					knowledge: row.knowledge ? (Array.isArray(row.knowledge) ? row.knowledge : [row.knowledge]) : []
				}
			},
			// 关闭解析
			closeAnalysisPop() {
				this.showExamAnsy = false
			},
			// 点赞功能
			async handleLike(row, index) {
				try {
					const res = await this.$api.apiAddQuestionLike({
						library_uid: this.queryParams.uid,
						question_uid: row.uid,
						action: row.is_like ? 2 : 1 // 1点赞，2取消点赞
					})
					if (res.code === 1) {
						if (row.is_like) {
							this.questionList[index].is_like = false
							this.questionList[index].like_count = Math.max(0, (this.questionList[index].like_count || 0) - 1)
						} else {
							this.questionList[index].is_like = true
							this.questionList[index].like_count = (this.questionList[index].like_count || 0) + 1
						}
						this.$func.showToast(res.msg)
					}
				} catch (error) {
					console.error('点赞操作失败:', error)
					if (!this.$func.isRequestError(error)) {
						this.$func.showToast('操作失败，请稍后重试')
					}
				}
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
					this.queryParams.uid = this.myQuestionLibList[index].library_uid || this.myQuestionLibList[index].id || this.myQuestionLibList[index].uid;
					uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
					// 加载筛选选项数据
					this.loadFilterOptions();
				}
				// 重置搜索数据状态，确保切换科目后能重新加载数据
				this.queryParams.page_no = 1;
				this.questionList = [];
				this.totalCount = 0;
				// 初始化加载搜索数据
				this.fetchExamList();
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
							this.queryParams.uid = newUid;
							uni.setStorageSync('knowledgeCurrentSubjectUid', newUid);
						}

						// 只在变化时才重新加载列表数据，避免 onShow 每次都不必要地刷
						if (!isSameList || uidChanged || indexChanged) {
							this.queryParams.page_no = 1;
							this.questionList = [];
							this.totalCount = 0;
							this.loadFilterOptions();
							this.fetchExamList();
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
				// 同步到知识点库全局 key，确保跨页面一致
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
				
				// 如果scrollList为空，添加一个默认项
				if (this.scrollList.length === 0) {
					this.scrollList = [{ name: '无考试科目' }];
				}
				
				// 确保currentSubjectIndex索引在有效范围内
				if (this.currentSubjectIndex >= this.scrollList.length) {
					this.currentSubjectIndex = Math.max(0, this.scrollList.length - 1);
					// 如果有科目，更新题库ID
					if (this.myQuestionLibList[this.currentSubjectIndex]) {
						this.queryParams.uid = this.myQuestionLibList[this.currentSubjectIndex].library_uid || this.myQuestionLibList[this.currentSubjectIndex].id || this.myQuestionLibList[this.currentSubjectIndex].uid;
						uni.setStorageSync('knowledgeCurrentSubjectUid', this.queryParams.uid);
						// 更新科目后，重新获取搜索数据
						this.fetchExamList();
					}
				}
			},
			
			// 筛选和排序相关方法
			
			// 题型选择确认
			onTypeSelectConfirm(values) {
				if (values && values.length > 0) {
					this.typeFilter = values[0].value;
					this.refreshExamList();
				}
			},
			
			// 难度选择确认
			onLevelSelectConfirm(values) {
				if (values && values.length > 0) {
					this.levelFilter = values[0].value;
					this.refreshExamList();
				}
			},
			
			// 章节选择确认
			onChapterSelectConfirm(values) {
				if (values && values.length > 0) {
					// 对于多列联动模式，取最后一列的值，因为最后一列才是用户最终选择的子章节
					const lastValue = values[values.length - 1];
					this.chapterFilter = lastValue.value;
					this.refreshExamList();
				}
			},
			
			// 排序选择确认
			onSortSelectConfirm(values) {
				if (values && values.length > 0) {
					this.sortBy = values[0].value;
					this.refreshExamList();
				}
			},
			
			// 刷新试题列表
			refreshExamList() {
				this.queryParams.page_no = 1;
				this.questionList = [];
				this.totalCount = 0;
				this.fetchExamList();
			},
			
			// 加载筛选选项数据
			loadFilterOptions() {
				// 确保有题库ID
				if (!this.queryParams.uid) {
					return;
				}
				
				// 从服务器获取章节数据
				this.$api.apiQuestionChapterList({ uid: this.queryParams.uid }).then(res => {
					if (res && res.code === 1) {
						// 更新章节筛选选项
						if (res.data && Array.isArray(res.data)) {
							// 处理章节数据，转换为多列联动模式所需的格式
							function processChaptersForMultiAuto(chapters) {
								return chapters.map(chapter => {
									// 处理章节标题过长的问题，限制长度
									let displayTitle = chapter.title;
									if (displayTitle.length > 20) {
										displayTitle = displayTitle.substring(0, 20) + '...';
									}
									
									const processedChapter = {
										label: displayTitle,
										value: chapter.uid
									};
									
									// 递归处理子章节
									if (chapter.children && chapter.children.length > 0) {
										processedChapter.children = processChaptersForMultiAuto(chapter.children);
									}
									
									return processedChapter;
								});
							}
							
							// 开始处理章节数据
							this.chapterFilterOptions = processChaptersForMultiAuto(res.data);
						}
					}
				}).catch(error => {
					console.error('获取章节数据失败:', error);
				});
			},
			
			// 显示操作菜单
			openActionSheet(item) {
				this.currentActionItem = item;
				this.showActionSheet = true;
			},
			
			// 处理操作菜单点击
		handleActionSheetClick(index) {
			const action = this.actionSheetList[index].text;
			const item = this.currentActionItem;
			
			switch (action) {
				case '隐藏/显示':
					this.handleHideQuestion(item);
					break;
				case '编辑':
					this.handleEditQuestion(item);
					break;
				case '添加':
					this.handleAddQuestion();
					break;
				case '删除':
					this.handleDeleteQuestion(item);
					break;
			}
			
			this.showActionSheet = false;
			this.currentActionItem = null;
		},
		
		// 处理编辑试题
		handleEditQuestion(item) {
			if (!item || !item.uid) {
				this.$func.showToast('参数错误');
				return;
			}
			uni.navigateTo({
				url: '/subpages/examEdit/edit?uid=' + this.queryParams.uid + '&id=' + item.uid + '&exam_type=' + (item.exam_type || 1)
			});
		},
		
		// 处理添加试题
		handleAddQuestion() {
			uni.navigateTo({
				url: '/subpages/examEdit/edit?uid=' + this.queryParams.uid
			});
		},
		// 处理隐藏/显示试题
		handleHideQuestion(item) {
			if (!item || !item.uid) {
				this.$func.showToast('参数错误');
				return;
			}
			
			// 确定目标状态：当前显示则隐藏，当前隐藏则显示
			const targetShowStatus = item.is_show === 1 ? 0 : 1;
			const actionText = targetShowStatus === 0 ? '隐藏' : '显示';
			
			uni.showLoading({ title: '处理中...' });
			
			this.$api.apiExamQuestionShowToggle({
				uid: item.uid,
				is_show: targetShowStatus
			}).then(res => {
				uni.hideLoading();
				if (res && res.code === 1) {
					this.$func.showToast(actionText + '成功');
					// 更新本地数据列表
					const index = this.questionList.findIndex(q => q.uid === item.uid);
					if (index !== -1) {
						// 更新状态而不是移除
						this.questionList[index].is_show = targetShowStatus;
					}
				} else {
					this.$func.showToast(actionText + '失败');
				}
			}).catch(error => {
				uni.hideLoading();
				console.error(actionText + '试题失败:', error);
				this.$func.showToast('网络错误，请稍后重试');
			});
		},
		// 处理删除试题
		handleDeleteQuestion(item) {
			if (!item || !item.uid) {
				this.$func.showToast('参数错误');
				return;
			}
			
			// 显示确认弹窗
			this.deleteTargetUid = item.uid
			this.showDeleteModal = true
		},
		// 处理删除确认弹窗的点击事件
		handleDeleteModalClick(event) {
			this.showDeleteModal = false
			if (event.index !== 1) return
			const uid = this.deleteTargetUid
			this.deleteTargetUid = ''
			uni.showLoading({ title: '处理中...' });
			this.$api.apiExamQuestionDelete({
				uid: uid
			}).then(res => {
				uni.hideLoading();
				if (res && res.code === 1) {
					this.$func.showToast('删除成功');
					// 更新本地数据列表
					const index = this.questionList.findIndex(q => q.uid === uid);
					if (index !== -1) {
						this.questionList.splice(index, 1);
					}
				} else {
					this.$func.showToast(res.msg || '删除失败');
				}
			}).catch(error => {
				uni.hideLoading();
				console.error('删除试题失败:', error);
				this.$func.showToast('网络错误，请稍后重试');
			});
		},
			// 弹出压屏窗
			showLandscape() {
				this.openLandscape()
			},
			// 打开压屏窗
			openLandscape() {
				// wx.vibrateLong();
				this.show2 = true
			},
			// 关闭压屏窗
			closeLandscape() {
				this.show2 = false
			},
			
			// 加载字典数据（题型和难度）
			loadDictData() {
				// 获取题型数据
				this.$api.getDictData({ type: 'exam_type' }).then(res => {
					if (res && res.code === 1) {
						if (res.data && Array.isArray(res.data)) {
							const typeOptions = res.data.map(item => ({
								label: item.name,
								value: item.value
							}));
							this.typeFilterOptions = [{ label: '全部题型', value: '' }, ...typeOptions];
						}
					}
				}).catch(error => {
					console.error('获取题型数据失败:', error);
				});
				
				// 获取难度数据
				this.$api.getDictData({ type: 'exam_level' }).then(res => {
					if (res && res.code === 1) {
						if (res.data && Array.isArray(res.data)) {
							const levelOptions = res.data.map(item => ({
								label: item.name,
								value: item.value
							}));
							this.levelFilterOptions = [{ label: '全部难度', value: '' }, ...levelOptions];
						}
					}
				}).catch(error => {
					console.error('获取难度数据失败:', error);
				});
			},
			
			// 导航到创建试题页面
			navCreate() {
				uni.navigateTo({
					url: '/subpages/examEdit/edit?uid=' + this.queryParams.uid
				});
			},
			
			navBuild() {
				this.textImportContent = ''
				this.textImportVisible = true
			},

			// 解析粘贴文本为结构化题目数组
			parseImportText(raw) {
				if (!raw || !raw.trim()) return []
				const blocks = raw.split(/==+/).map(s => s.trim()).filter(Boolean)
				const questions = []
				for (const block of blocks) {
					const lines = block.split('\n').map(l => l.trim()).filter(Boolean)
					if (lines.length < 2) continue
					const firstLine = lines[0]
					// 题型判定
					let examType = 1
					if (/(多|选择)/.test(firstLine)) examType = 2
					else if (/(判断|对错|true|false)/i.test(firstLine)) examType = 3
					else if (/(单选|single)/.test(firstLine)) examType = 1
					// 跳过题型行，找题干
					let title = ''
					let analysis = ''
					const options = []
					let answerRaw = ''
					const optionRe = /^([A-D])[.．、\s]+(.+)/
					const titleRe = /^题干[::\s]+(.+)/
					const answerRe = /^答案[::\s]+(.+)/
					const analysisRe = /^(解析|分析)[::\s]+(.+)/
					for (let i = 1; i < lines.length; i++) {
						const line = lines[i]
						const m = line.match(optionRe)
						if (m) {
							options.push({ key: m[1], value: m[2] })
							continue
						}
						const tm = line.match(titleRe)
						if (tm) { title = tm[1]; continue }
						const am = line.match(answerRe)
						if (am) { answerRaw = am[1].trim(); continue }
						const nm = line.match(analysisRe)
						if (nm) { analysis = nm[2]; continue }
						// 若没匹配任何关键字，且还没设题干，则视为题干
						if (!title) title = line
					}
					if (!title) continue
					// 转换答案格式
					let answerStr = ''
					let correctAnswer = ''
					if (examType === 1) {
						answerStr = answerRaw.charAt(0) || 'A'
						correctAnswer = answerStr
					} else if (examType === 2) {
						answerStr = answerRaw.replace(/\s+/g, '').toUpperCase().split('').sort().join(',')
						correctAnswer = answerStr
					} else if (examType === 3) {
						const ans = /(正确|对|true|是)/i.test(answerRaw) ? 1 : 0
						answerStr = String(ans)
						correctAnswer = ans === 1 ? '正确' : '错误'
					}
					const question = {
						title,
						exam_type: examType,
						exam_level: 1,
						score: 10,
						integral: 1,
						library_uid: this.queryParams.uid,
						analysis,
						answer: answerStr,
						correct_answer: correctAnswer,
						is_show: 1,
					}
					// 选项
					if (examType === 1 || examType === 2) {
						const letters = ['A', 'B', 'C', 'D', 'E', 'F']
						for (let i = 0; i < letters.length; i++) {
							const opt = options.find(o => o.key === letters[i])
							question['option_' + (i + 1)] = opt ? opt.value : ''
						}
					}
					questions.push(question)
				}
				return questions
			},

			async submitTextImport() {
				const questions = this.parseImportText(this.textImportContent)
				if (questions.length === 0) {
					this.$func.showToast('未解析到有效试题，请检查格式')
					return
				}
				this.textImportParsing = true
				let successCount = 0, failCount = 0
				for (const q of questions) {
					try {
						const res = await this.$api.apiExamQuestionAdd(q)
						if (res && res.code === 1) successCount++
						else failCount++
					} catch (e) { failCount++ }
				}
				this.textImportParsing = false
				this.textImportVisible = false
				this.$func.showToast(`导入完成：成功 ${successCount} 条，失败 ${failCount} 条`)
				// 刷新列表
				this.queryParams.page_no = 1
				this.questionList = []
				this.fetchExamList()
			},
			
			// 复选框组变化
			checkboxGroupChange(e) {
				this.model.correction_type = e.detail.value;
			},
			
			// 提交反馈
			submitFeedback() {
				if (!this.model.correction_type || this.model.correction_type.length === 0) {
					uni.showToast({ title: '请选择纠错类型', icon: 'none' });
					return;
				}
				
				if (!this.model.desc.trim()) {
					uni.showToast({ title: '请输入纠错内容', icon: 'none' });
					return;
				}
				
				this.submitting = true;
				
				try {
					// 这里可以添加提交反馈的API调用
					// 模拟API调用
					setTimeout(() => {
						this.submitting = false;
						uni.showToast({ title: '提交成功', icon: 'success' });
						this.showExamFeek = false;
						this.model = {
							correction_type: [],
							desc: ''
						};
					}, 1000);
				} catch (error) {
					console.error('提交反馈失败:', error);
					this.submitting = false;
					if (!this.$func.isRequestError(error)) {
						uni.showToast({ title: '提交失败，请重试', icon: 'none' });
					}
				}
			}
		},
		onReachBottom() {
			this.fetchExamList()
		},
		
	}
</script>

<style scoped lang="scss">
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

	/* 搜索区域样式 */
	.search-area {
		width: 100%;
		background-color: #ededed;
	}

	.search-box {
		box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
	}

	.search-input-wrapper {
		flex: 1;
		background-color: #ededed;
		border-radius: 50rpx;
		padding-left: 30rpx;
		height: 65rpx;
		box-sizing: border-box;
	}

	.search-input {
		flex: 1;
		font-size: 28rpx;
		background-color: transparent;
		border: none;
		outline: none;
		color: #333;
		height: 50rpx;
		line-height: 50rpx;
	}

	.search-input::placeholder {
		color: #999;
	}

	/* 题目列表样式 */
	.question-list-container {
		width: 100%;
		background-color: #F8F9FA;
		min-height: calc(100vh - 200rpx);
	}

	.question-item {
		transition: all 0.3s ease;
	}

	/* 移除:active伪类，使用小程序内置的hover-*属性代替 */

	/* 选项样式 */
	.option-item {
		transition: all 0.2s ease;
		background-color: #F8F9FA;
		display: flex;
		align-items: flex-start;
		flex-direction: row;
	}

	.option-correct {
		background-color: #E6F7EF;
		border: 1px solid #4CAF50;
	}

	.option-selected {
		background-color: #E3F2FD;
		border: 1px solid #2196F3;
	}

	.option-check {
		font-weight: bold;
		margin-right: 10rpx;
		flex-shrink: 0;
		width: 40rpx;
	}

	.option-text {
		flex: 1;
		word-break: break-word;
	}

	/* 案例题样式 */
	.case-sub-question {
		border: 1px solid #E6F7EF;
		background-color: #F0F9F4;
	}

	.sub-question-title {
		font-weight: bold;
		color: #2E7D32;
	}

	.sub-question-options {
		margin-left: 20rpx;
	}

	.sub-question-answer {
		padding: 10rpx;
		background-color: #E6F7EF;
		border-radius: 4rpx;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		display: flex;
		align-items: center;
	}

	/* 确保参考答案在一行显示 */
	.sub-question-answer view {
		display: inline;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		flex: 1;
	}

	/* 参考答案允许换行（之前强制 nowrap 会导致长答案溢出不换行） */
	.sub-question-answer text {
		display: inline;
		white-space: normal;
		word-break: break-word;
	}

	/* 第一个子试题答案同样允许换行 */
	.case-sub-question:first-child .sub-question-answer {
		white-space: normal;
		word-break: break-word;
	}

	/* 操作按钮样式 */
	.action-buttons {
		margin-top: 10rpx;
	}

	.action-btn {
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 10rpx 20rpx;
		border-radius: 50rpx;
		transition: all 0.2s ease;
	}

	/* 移除:active伪类，使用小程序内置的hover-*属性代替 */

	.action-text {
		font-size: 24rpx;
		margin-left: 5rpx;
	}

	/* 空状态样式 */
	.empty-state {
		padding: 100rpx 0;
	}

	/* 底部安全边距 */
	.tn-tabbar-height {
		min-height: 30rpx;
		height: calc(40rpx + env(safe-area-inset-bottom) / 2);
		height: calc(40rpx + constant(safe-area-inset-bottom));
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
	
	/* 解析弹窗样式 */
	.analysis-section {
		background-color: #F8F9FA;
		overflow: hidden;
		max-height: calc(100% - 100rpx);
		overflow-y: auto;
		-webkit-overflow-scrolling: touch;
	}
	
	.section-block {
		background-color: #FFFFFF;
		box-shadow: 0 2rpx 10rpx rgba(0, 0, 0, 0.03);
		overflow: hidden;
		transition: all 0.3s ease;
	}
	
	.section-header {
		background-color: #F8F9FA;
		padding: 20rpx 30rpx;
		display: flex;
		align-items: center;
		justify-content: space-between;
	}
	
	.section-title {
		color: #333333;
		font-size: 30rpx;
		flex: 1;
	}
	
	.content-wrapper {
		padding: 20rpx;
		background-color: #FFFFFF;
	}
	
	/* 富文本样式优化 */
	.mp-html img {
		max-width: 100% !important;
		height: auto !important;
		border-radius: 8rpx;
		margin: 16rpx 0;
	}
	
	.mp-html p {
		margin-bottom: 16rpx;
		line-height: 1.6;
		color: #333333;
	}
	
	.mp-html pre {
		background-color: #f5f5f5;
		padding: 16rpx;
		border-radius: 8rpx;
		overflow-x: auto;
		-webkit-overflow-scrolling: touch;
		font-size: 28rpx;
		margin: 16rpx 0;
	}
	
	/* 空内容样式 */
	.no-content {
		padding: 40rpx 0;
		text-align: center;
		color: #999;
	}
	
	/* 章节信息样式 */
	.chapter-info {
		font-size: 30rpx;
		color: #333;
		padding: 16rpx 0;
		display: flex;
		align-items: center;
		line-height: 1.5;
	}
	
  /* 标签内容 start*/
  .tn-tag-content {
    &__item {
      display: inline-block;
      line-height: 45rpx;
      padding: 5rpx 20rpx;
	  margin: 10rpx;
      
      &--prefix {
        padding-right: 10rpx;
      }  
    }
  }
  /* 标签内容 end*/
  
  /* 反馈表单样式 */
  .form-header {
    padding: 10rpx 0;
    
    > text:first-child {
      display: block;
      margin-bottom: 10rpx;
    }
  }
  
  .submit-btn-container {
    padding-top: 0rpx;
  }
  
  /* 优化textarea样式 */
  .tn-input--textarea {
    min-height: 150rpx;
    max-height: 250rpx;
    border-radius: 12rpx;
  }
  
  .comment-textarea {
    width: 100%;
    height: 150rpx;
    resize: none;
    overflow: hidden;
    font-size: 28rpx;
    line-height: 1.5;
  }
  
  /* 优化表单间距 */
  .tn-form-item {
    margin: 0 0 20rpx 0;
    
    &__label {
      font-weight: bold;
    }
  }

    /* 筛选和排序容器 */
  .filter-sort-container {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
  }
  
  /* 筛选项样式 */
  .filter-item {
    display: flex;
    flex-direction: row;
    align-items: center;
  }
  
  /* 筛选标签样式 */
  .filter-label {
    font-size: 28rpx;
    color: #606266;
    white-space: nowrap;
  }
  
  /* 筛选值标签样式 */
  .filter-value-tag {
    margin: 0;
    padding: 12rpx 24rpx;
    font-size: 28rpx;
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 120rpx;
  }
  
  .filter-value-tag.hover-class {
    opacity: 0.8;
  }


    /* 图标容器9 start */
  .icon9 {
    &__item {
      width: 30%;
      background-color: #FFFFFF;
      border-radius: 10rpx;
      padding: 30rpx;
      margin: 20rpx 10rpx;
      transform: scale(1);
      transition: transform 0.3s linear;
      transform-origin: center center;
      
      &--icon {
        width: 110rpx;
        height: 110rpx;
        font-size: 65rpx;
        border-radius: 50%;
        margin: 20rpx 40rpx;
        position: relative;
        z-index: 1;
        
        &::after {
          content: " ";
          position: absolute;
          z-index: -1;
          width: 100%;
          height: 100%;
          left: 0;
          bottom: 0;
          border-radius: inherit;
          opacity: 1;
          transform: scale(1, 1);
          background-size: 100% 100%;
          background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJYAAACWCAQAAACWCLlpAAAFVElEQVR42u3djVIaSRAH8F35EgVCiIACgkE9CEKMIqWJ5SWWCaVGr4iJvP+b/FNwHgcB1tnd6XFntrsfAPjV7mxPz+xgoUueR4haZoQCrC62GEs824zlJtcYSzxLjCWeDcZy80S0GUs8E4wlninGEs8sY4nnBmOJZ4GxAoYFG3EkkURMb6xNBVCbOJx83iEK0ssVU64sRNCY+8w9yVymDPDYXfipNT2xXpNSZZZ+blJHrDQpVl3JFN6M6Q46Sz93V0esFVKsD0r6HYqoWsTDu1FXVoUY662S/r8Z02ikl37yqm5YR7QjlsPzsKpfnVVXMCtcwV/z45WOFfwrRZPo4tTcsIO8jhPptsr+O2JIIEG0Bs6drCBhHSLCWOG7rsix2kasFyrCyloWY4nlW8tiLLHsGDS0E2MdI2NZjBWQ1RxzsHYsi7HEcteogoEUa89QKstCUzJVzViq8UpuU+ITsGiZHYhgX1JdlbHMD9ioSBjUo1ZYAhmH5aTn8kBNLzRYt2MFRx5uvoLBQ7ojWBzbU33s57KJXEihJmAreIM9x2vsGO9QMmKztrRBP408qthHEy100EIT+6iiiIxx3QQODg4ODg4ODg4ODg4ODg4OJQEbK4ggiihi44wigkjIO3dTPJFxQ2ob+zhY3skLO1Icb7CDA7HOcHiZUqig5W69IYxMSZS9rWSFbeDOLXiTmrEWDOGbPlZGw4M1hjr0v0EhDLfeBt7L2fhiOtW62ydeSLEQQVXu3jOT66i27D2Npo5TJRzL3wBqIlVU0uY887GwKv/2MxQLaRn1VCiwkPWwGS+cWMhRDOpGYiFLTWUMFtK0N6BBWEg6nHLEWH/UVR0VVAZgwV5wrApjLcEqKTsurav/wH7MWKJNmLY6Kt2xtlVSaY2FNbVUemM1GEt8etNlLNHqqsVYAb6u9MVqMJYo1fpLUOmKVWMsUaoVNQ0ZM7BevwyVnlh1xhKvsD4wlihW6qWodMTaYixxrD3GEsd6z1jivdEuY4liJRnLzQIFYwW7NaMr1sbcT/iES/TxHQP8xCOGT/mIH7jHDa5wgV5YsQqTr36Gr7ib4nHKAfo4Dx9WEV2c4hsGQkiz+RN9nIYJq45bD0zTeef9GtOrP9rAV59U/4F9NBgLiafGzJUUrFH2cWIkFvKTfX2X0rCGeHB7QwYfKj6z/+qLRKxRXhmEhcwf+9ovJGMNcWsIFvJzu6/OpWONhvsTYizYSCCFFBJUh0Ms3NN3SoA1xD0pFiIoo/6UZYpzS1Fe8pWHJHlLibU1oRplSTrV5tKvPCDi+kaEhcgM1SilXlvIOXzlGyKsIS5osOJzWHGpDT6ntyUuybAenutPePs5sTmsmMTGsfPJMKdkWENcU2DZ2Jmh2pH3RBR4CfwHIddHigE+O4Ml7b/mhJZQ+4RYdzR1Vhq1MVQNaYnjlcg/tXwixHK8tvz9NFtuQer4FFRRPjwzbtHU3qMD4GwP9IKHfkls1Mzn4/LJj3wo+6m2r7r9axm8Ep7S9gR7797yszqsVa/DvqvTGK4JsW7UYa1NsHIuazc3jbgzQqwHdVj/F6zrLtsx7pq8N4RcPWUDPFIooUJ6E/57bT2qLh+C0uazPbw931c9pQ7O6o37pakeHtQ+D4PTa/ey7Pl3OLE2PK4S35JgXQYbq+gRi+ZWDDhW2fN2DYr1ni/BxvLzavhV2J6G/v7mVHaBeh5sLL/nftxLxToLNpbf9yZ6UntcJ8HGyvvEksk1CPheBxe9LHqu66BjyXkZoId/KBdbdZ5IL8oTfPdJ9UuDLUcSjwzra7Vg4QmrIPFdiM/4JbtsGOVvF6CylFLX8QoAAAAASUVORK5CYII=);
        }
      }
    }
  }
  

  /* 按钮 */
  .edit {
    bottom: 300rpx;
    right: 75rpx;
    position: fixed;
    z-index: 9999;
  }

  /* 宽窗下悬浮按钮跟随内容列右边界（75rpx / 5rpx 按 0.5 折算为 37.5px / 2.5px） */
  @media (min-width: 750px) {
    .edit {
      right: calc((100% - var(--app-column-width, 414px)) / 2 + 37.5px);
    }

    .button-shop {
      left: calc((100% - var(--app-column-width, 414px)) / 2 + 2.5px);
    }
  }
  
  
  .pa,
  .pa0 {
    position: absolute
  }
  
  .pa0 {
    left: 0;
    top: 0
  }
  
  
  .bg0 {
    width: 100rpx;
    height: 100rpx;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
  
  .bg1 {
    width: 100%;
    height: 100%;
  }

  .hx-box {
    top: 50%;
    left: 50%;
    width: 100rpx;
    height: 100rpx;
    transform-style: preserve-3d;
    transform: translate(-50%, -50%) rotateY(75deg) rotateZ(10deg);
  }
  
  .hx-box .pr {
    width: 100rpx;
    height: 100rpx;
    transform-style: preserve-3d;
    animation: hxz 20s linear infinite;
  }
  
  @keyframes hxz {
    0% {
      transform: rotateX(0deg);
    }
  
    100% {
      transform: rotateX(-360deg);
    }
  }

  .hx-box .pr .pa0 {
    width: 100rpx;
    height: 100rpx;
    /* border: 4px solid #5ec0ff; */
    border-radius: 1000px;
  }
  
  .hx-box .pr .pa0 .span {
    display: block;
    width: 100%;
    height: 100%;
    background: url(data:image/png;base64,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Graxg23cwA3souePDXCIQxziECciIv4ipdYqIuIzW8UubuIWbuImNn3YFU5wilO8xQBneIeh+Jg+NrCFTfyAbWxjGz0fNsAbvMEbvMYRLkVEfEal1ioi4gvpYRc7uIFt7GAHa/7cFAMMMMA5zjHEBYY4xwWmvh1drGEdfayhj3WsYxOb2ETXn7vACU5wimOc4AgjERFfQKm1iohYQD1sYwdb2MIWNrGFvk93hQuMMMIII1xhhBEmGKHFFWaYYIIpxmjNm2LifUvomtdgGV0sYQkdrKBBD0vooYcV9NBDDz2sYcWnG2KAM5zhDGc4wSlGIiIWTKm1ioj4CnWxhU1soI919NFHH+voo+PbMcMQQ5xjiCHOMcQ7DHCGqYiIr0yptYqI+Mb10EMPPfTQQw89rKKLFTToocEyltBFF13zOlj2vjFm5k0xxRQTjNFihBZXmOISI4wwwggjjDDCSETEN6zUWkVERERELIJGRERERMSCaERERERELIhGRERERMSCaERERERELIhGRERERMSCaERERERELIhGRERERMSCaERERERELIhGRERERMSCaERERERELIh/AcwPotKs4+3nAAAAAElFTkSuQmCC) no-repeat center center;
    background-size: 100% 100%;
    animation: hx 4s linear infinite;
  }
  
  @keyframes hx {
    to {
      transform: rotate(360deg);
    }
  }
  
  .hx-k1 {
    transform: rotateX(-60deg) rotateZ(-60deg)
  }
  
  .hx-k2 {
    transform: rotateX(-30deg) rotateZ(-30deg)
  }
  
  .hx-k3 {
    transform: rotateX(0deg) rotateZ(0deg)
  }
  
  .hx-k4 {
    transform: rotateX(30deg) rotateZ(30deg)
  }
  
  .hx-k5 {
    transform: rotateX(60deg) rotateZ(60deg)
  }
  
  .hx-k6 {
    transform: rotateX(90deg) rotateZ(90deg)
  }

  /* 悬浮 */
  .tnxuanfu{
    animation: suspension 3s ease-in-out infinite;
  }
  
  @keyframes suspension {
    0%, 100% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-0.8rem);
    }
  }
  /* 悬浮按钮 */
  .button-shop {
    width: 90rpx;
    height: 90rpx;
    display: flex;
    flex-direction: row;
    position: fixed;
    left: 5rpx;
    top: 5rpx;
    z-index: 1001;
    border-radius: 100px;
    opacity: 0.9;
  }
  
  .pa {
    position: absolute
  }

</style>

