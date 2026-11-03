<template>
  <!-- 试题解析组件 -->
  <view class="analysis-section">
    <!-- 按顺序显示四个功能区域 -->
    <view>
      <!-- 章节区域 -->
      <view class="section-block">
        <view class="section-header">
          <text class="tn-icon-folder tn-color-indigo tn-margin-right-xs" />
          <text class="section-title tn-text-bold tn-text-lg">
            章节信息
          </text>
        </view>
        <view class="content-wrapper tn-padding-left-sm tn-padding-right-sm">
          <view
            v-if="formattedChapter"
            class="chapter-info"
          >
            <text>{{ formattedChapter }}</text>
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
    </view>
      
    <!-- 试题解析区域 -->
    <view class="section-block">
      <view class="section-header">
        <text class="tn-icon-notebook tn-color-blue tn-margin-right-xs" />
        <text class="section-title tn-text-bold tn-text-lg">
          试题解析
        </text>
      </view>
      <view class="content-wrapper tn-padding-left-sm tn-padding-right-sm">
        <mp-html
          v-if="analysis"
          class="chapter-info"
          :content="analysis"
          :lazy-load="true"
        />
        <view v-else class="no-content">
          <text class="tn-color-grey">
            暂无解析内容
          </text>
        </view>
      </view>
    </view>

    <!-- 举一反三入口（解析后、名师点评前，VIP专享） -->
    <view class="section-block extension-entry-block">
      <view class="extension-entry" @click="$emit('extension')">
        <view class="extension-entry__icon-wrap">
          <text class="tn-icon-book extension-entry__icon" />
        </view>
        <view class="extension-entry__info">
          <view class="extension-entry__title-row">
            <text class="extension-entry__title">举一反三</text>
            <view class="extension-entry__vip-badge">
              <text class="extension-entry__vip-text">VIP</text>
            </view>
          </view>
          <text class="extension-entry__desc">同知识点强化练习，巩固本题考点</text>
        </view>
        <view class="extension-entry__go">
          <text class="extension-entry__go-text">去练习</text>
          <text class="tn-icon-right extension-entry__go-icon" />
        </view>
      </view>
    </view>

    <!-- 名师点评区域 -->
    <view class="section-block">
      <view class="section-header">
        <text class="tn-icon-education tn-color-cyan--dark tn-margin-right-xs" />
        <text class="section-title tn-text-bold tn-text-lg">
          名师点评
        </text>
      </view>
      <view class="content-wrapper tn-padding-left-sm tn-padding-right-sm">
        <mp-html
          v-if="commentaries"
          class="chapter-info"
          :content="commentaries"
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
      
    <!-- 知识点区域 -->
    <view class="section-block">
      <view class="section-header">
        <text class="tn-icon-tip tn-color-purple tn-margin-right-xs" />
        <text class="section-title tn-text-bold tn-text-lg">
          考核知识点
        </text>
      </view>
      <view class="content-wrapper tn-padding-left-sm tn-padding-right-sm">
        <view
          v-if="knowledge && (Array.isArray(knowledge) ? knowledge.length > 0 : true)" 
          class="knowledge-tags"
        >
          <view class="tn-tag-content  tn-text-justify">
            <view v-for="(item, index) in knowledge" 
            :key="index" 
            class="tn-tag-content__item tn-margin-right tn-margin-bottom-xs tn-round tn-text-sm" 
            :class="['tn-color-white', $tn.color.getRandomColorClass('bg')+'--dark']"
            @click="handleKnowledgeClick(item)"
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
    
    <!-- 知识点弹窗 -->
    <tn-popup 
      v-model="showKnowledgePopup" 
      mode="center"
      width="80%"
      :border-radius="20"
      :safe-area-inset-bottom="true"
    >
      <view class="knowledge-popup">
        <view class="popup-title">
          <text class="tn-text-bold tn-text-xl">
            {{ currentKnowledge.title }}
          </text>
        </view>
        <scroll-view class="popup-content" scroll-y="true">
          <view class="popup-content__inner">
            <mp-html class="tn-text-df" :content="currentKnowledge.content"/>
          </view>
        </scroll-view>
        <view class="popup-footer">
          <tn-button 
            size="sm" 
            fontSize="32"
            shape="round"
            width="100%"
            @click="showKnowledgePopup = false"
          >
            关闭
          </tn-button>
        </view>
      </view>
    </tn-popup>
  </view>
</template>

<script>
export default {
  name: 'AnalysisSection',
  props: {
    // 题目ID
    questionId: {
      type: String,
      default: ''
    },
    // 题目名称
    questionName: {
      type: String,
      default: ''
    },
    // 章节信息
    chapter: {
      type: [String, Object],
      default: ''
    },
    // 解析内容
    analysis: {
      type: String,
      default: ''
    },
    // 名师点评
    commentaries: {
      type: String,
      default: ''
    },
    // 知识点对象或数组
    knowledge: {
      type: [Object, Array, String],
      default: null
    },
  },
  data() {
    return {
      editAnalysis: this.analysis || '',
      editCommentaries: this.commentaries || '',
      editKnowledgeTitle: this.getKnowledgeTitle(),
      editChapter: this.formatChapter(this.chapter) || '',
      showKnowledgePopup: false,
      currentKnowledge: {
        title: '',
        content: ''
      }
    }
  },
  computed: {
    // 知识点标题
    knowledgeTitle() {
      if (!this.knowledge) return ''
      if (typeof this.knowledge === 'object') return this.knowledge.title || ''
      return String(this.knowledge)
    },
    
    // 知识点内容
    knowledgeContent() {
      if (!this.knowledge) return ''
      if (typeof this.knowledge === 'object') return this.knowledge.content || ''
      return ''
    },
    
    // 格式化后的章节显示文本
    formattedChapter() {
      return this.formatChapter(this.chapter)
    }
  },
  watch: {
    analysis: {
      handler(newVal) {
          this.editAnalysis = newVal;
      },
      immediate: true
    },
    commentaries: {
      handler(newVal) {
          this.editCommentaries = newVal;
      },
      immediate: true
    },
    knowledge: {
      handler(newVal) {
          this.editKnowledgeTitle = this.getKnowledgeTitle(newVal)
      },
      immediate: true,
      deep: true
    },
    chapter: {
      handler(newVal) {
          this.editChapter = this.formatChapter(newVal);
      },
      immediate: true,
      deep: true
    },
  },
  methods: {
    // 安全获取知识点标题
    getKnowledgeTitle(knowledge = this.knowledge) {
      if (!knowledge) return ''
      if (Array.isArray(knowledge)) return knowledge.join(',')
      if (typeof knowledge === 'object') return knowledge.title || ''
      return String(knowledge)
    },
    
    // 格式化章节路径
    formatChapter(chapterData = this.chapter) {
      if (!chapterData) return ''
      if (typeof chapterData === 'string') return chapterData
      
      // 处理对象类型的章节数据
      const chapters = []
      
      // 修复：递归获取所有父级章节标题（支持对象格式）
      const collectParentChapters = (parentData) => {
        if (!parentData) return
        
        // 处理数组格式（向下兼容）
        if (Array.isArray(parentData)) {
          parentData.forEach(parent => {
            if (parent && parent.title) {
              chapters.push(parent.title)
              if (parent.parent) {
                collectParentChapters(parent.parent)
              }
            }
          })
        }
        // 处理对象格式（当前后端返回的格式）
        else if (typeof parentData === 'object' && parentData.title) {
          chapters.push(parentData.title)
          // 递归处理父级的父级
          if (parentData.parent) {
            collectParentChapters(parentData.parent)
          }
        }
      }
      
      // 添加父级章节（按从根到父的顺序）
      if (chapterData.parent) {
        collectParentChapters(chapterData.parent)
      }
      
      // 反转数组确保从根到当前章节的顺序
      chapters.reverse()
      
      // 添加当前章节标题
      if (chapterData.title) {
        chapters.push(chapterData.title)
      }

      // 用 > 连接章节路径
      return chapters.join(' > ')
    },    
    // 处理知识点点击
    handleKnowledgeClick(knowledgeItem) {
      if (knowledgeItem && typeof knowledgeItem === 'object' && knowledgeItem.content) {
        this.currentKnowledge = {
          title: knowledgeItem.title,
          content: knowledgeItem.content
        }
        this.showKnowledgePopup = true
      }
    },
    
    // 保存章节信息
    saveChapter() {
      this.$emit('save-chapter', this.editChapter);
    },
    
    // 保存解析
    saveAnalysis() {
      this.$emit('save-analysis', this.editAnalysis);
    },
    
    // 保存名师点评
    saveCommentaries() {
      this.$emit('save-commentaries', this.editCommentaries);
    },
    
    // 保存知识点
    saveKnowledge() {
      // 将逗号分隔的字符串转换为标签数组
      const tags = this.editKnowledgeTitle.split(',').map(tag => tag.trim()).filter(tag => tag);
      this.$emit('save-knowledge', tags.length > 1 ? tags : tags[0] || '');
    },
    
    // 取消编辑
    cancelEdit() {
      this.$emit('cancel-edit');
    }
  }
}
</script>

<style scoped lang="scss">
.analysis-section {
  background-color: #F8F9FA;
  overflow: hidden;
  box-shadow: 0 4rpx 20rpx rgba(0, 0, 0, 0.05);
  margin-bottom: 20rpx;
}

/* 举一反三入口 */
.extension-entry-block {
  padding: 24rpx 30rpx;
}

.extension-entry {
  display: flex;
  align-items: center;
  padding: 24rpx 28rpx;
  background: linear-gradient(135deg, #EAF6FF 0%, #F5FBFF 100%);
  border: 1rpx solid #D6ECFF;
  border-radius: 16rpx;
  box-shadow: 0 4rpx 16rpx rgba(1, 190, 255, 0.08);

  &:active {
    transform: scale(0.99);
    opacity: 0.92;
  }

  &__icon-wrap {
    width: 72rpx;
    height: 72rpx;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--theme-main, #01BEFF) 0%, var(--theme-main-dark, #0F8FE0) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  &__icon {
    font-size: 38rpx;
    color: #FFFFFF;
  }

  &__info {
    flex: 1;
    margin-left: 20rpx;
    min-width: 0;
  }

  &__title-row {
    display: flex;
    align-items: center;
  }

  &__title {
    font-size: 30rpx;
    font-weight: 700;
    color: #1A1A1A;
  }

  &__vip-badge {
    margin-left: 12rpx;
    padding: 2rpx 12rpx;
    border-radius: 20rpx;
    background: linear-gradient(135deg, #FFD76F 0%, #F5A623 100%);
  }

  &__vip-text {
    font-size: 20rpx;
    font-weight: 700;
    color: #7A4B00;
    letter-spacing: 1rpx;
  }

  &__desc {
    display: block;
    margin-top: 6rpx;
    font-size: 24rpx;
    color: #7A8899;
  }

  &__go {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    margin-left: 12rpx;
  }

  &__go-text {
    font-size: 26rpx;
    font-weight: 600;
    color: var(--theme-main, #01BEFF);
  }

  &__go-icon {
    font-size: 24rpx;
    color: var(--theme-main, #01BEFF);
    margin-left: 2rpx;
  }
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
  font-size: 32rpx;
  flex: 1;
}

/* 内容包装器样式 */
.content-wrapper {
  background-color: #FFFFFF;
  border-left: none;
  margin-bottom: 0;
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

/* 编辑模式样式 */
.edit-mode .analysis-textarea,
.edit-mode .comment-textarea,
.edit-mode .knowledge-input,
.edit-mode .chapter-input {
  width: 100%;
  border-radius: 10rpx;
  transition: all 0.3s ease;
  border: 1rpx solid #E9ECEF;
  min-height: 200rpx;
}

.edit-mode .analysis-textarea:focus,
.edit-mode .comment-textarea:focus,
.edit-mode .knowledge-input:focus,
.edit-mode .chapter-input:focus {
  border-color: var(--theme-main, #42B476);
  box-shadow: 0 0 0 2rpx var(--theme-main-light, #CCE0FF);
}

.edit-mode .edit-actions {
  gap: 20rpx;
  margin-top: 16rpx;
}

/* 空内容样式 */
.no-content {
  padding: 20rpx 0;
  text-align: center;
  color: #999;
}


.tn-color-grey {
  cursor: pointer;
  transition: all 0.3s ease;
}

/* 章节信息样式 */
.chapter-info {
  font-size: 28rpx;
  color: #333;
  padding: 16rpx 0;
  display: flex;
  align-items: center;
  line-height: 2;
}

/* 知识点标签样式 */
.knowledge-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 20rpx;
  padding: 20rpx 0;
  
  .tag-prefix,
  .tag-suffix {
    color: inherit;
    font-weight: bold;
    margin: 0 4rpx;
  }
}

.knowledge-tag {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* 知识点弹窗样式 */
.knowledge-popup {
  background-color: #FFFFFF;
  border-radius: 20rpx;
  overflow: hidden;

  .popup-title {
    padding: 30rpx;
    text-align: center;
    border-bottom: 1rpx solid #F0F0F0;
  }

  /* 正文必须自带确定高度才会滚动：外层 tn-popup 的 scroll-view 在 auto 高度父盒上不会裁切 */
  .popup-content {
    max-height: 52vh;
    -webkit-overflow-scrolling: touch;
    line-height: 1.8;
  }

  /* 内边距落在滚动内容上：放在 scroll-view 自身时末行会贴死底部分割线 */
  .popup-content__inner {
    padding: 30rpx 30rpx 40rpx;
  }

  .popup-footer {
    padding: 24rpx 30rpx 30rpx;
    text-align: center;
    border-top: 1rpx solid #F0F0F0;
  }
}

/* 响应式设计 */
@media screen and (max-width: 375px) {
  .section-header {
    padding: 16rpx 20rpx;
  }
  
  .section-title {
    font-size: 30rpx;
  }
}

@media screen and (min-width: 414px) {
  .section-block {
    margin-bottom: 40rpx;
  }
  
  .section-header {
    padding: 24rpx 36rpx;
  }
}
  /* 标签内容 start*/
  .tn-tag-content {
    &__item {
      display: inline-block;
      line-height: 45rpx;
      padding: 5rpx 20rpx;
      
      &--prefix {
        padding-right: 10rpx;
      }  
    }
  }
  /* 标签内容 end*/
</style>