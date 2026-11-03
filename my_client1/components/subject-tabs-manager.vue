<template>
  <view>
    <!-- 水平排列的tab和图标（纯弹窗模式下隐藏） -->
    <view v-if="showTabs" class="libtablist tn-flex tn-flex-row-between tn-flex-col-center tn-padding-left tn-padding-right">
      <view class="tn-flex-1" style="overflow: hidden;">
        <tn-tabs :list="filteredScrollList" :current="current" @change="onTabChange" barWidth="80" gutter="30" activeColor="#000000" isScroll="true" bold="true"
          :fontSize="32">
        </tn-tabs>
      </view>
      <view class="tn-margin-left" style="margin-left: 20rpx;" @click="onManagerClick">
          <text class="tn-icon-align tn-text-4xl"></text>
      </view>
    </view>

    <!-- 科目管理弹窗 -->
    <tn-popup v-model="localVisible" mode="bottom" :closeOnClickOverlay="true" :closeOnPressEscape="true" @close="onPopupClose">
      <view class="custom-navbar" :class="{ 'custom-navbar--light': lightHeader }">
        <view class="nav-btn nav-btn--left" @click="handleClose">
          <text class="tn-icon-left nav-back-icon"></text>
        </view>
        <view class="nav-title">
          <text class="nav-title-text">{{ title }}</text>
        </view>
        <view class="nav-btn nav-btn--right" @click="handleSave">
          <text class="nav-save-text">完成</text>
        </view>
      </view>
      
      <view class="business-content">
        <scroll-view class="subject-scroll" scroll-y :style="scrollViewStyle">
          <view class="subject-scroll__inner">
          <view v-if="parentCategoryName" class="parent-category-bar">
            <text class="parent-category-bar__tag">上级科目 - </text>
            <text class="parent-category-bar__name">{{ parentCategoryName }}</text>
          </view>

          <view class="subject-section subject-section--mine">
            <view class="section-header">
              <view class="section-indicator section-indicator--mine"></view>
              <text class="section-icon tn-icon-star-fill"></text>
              <text class="section-title">我的科目</text>
              <text class="section-count">{{ localMySubjects.length }}</text>
            </view>
            <view class="section-desc">已选科目 · 可拖动排序或点击 × 移除</view>
            
            <!-- 拖拽容器 -->
            <view 
              v-if="localMySubjects.length > 0" 
              class="my-subjects-drag-container"
              ref="dragContainer"
            >
              <!-- 修复：使用简单key值，兼容非H5平台 -->
              <view
                v-for="(subject, index) in localMySubjects"
                :key="index"
                class="subject-item subject-item-add drag-subject-item"
                @touchstart="handleTouchStart($event, index)"
                @touchmove.stop.prevent="handleTouchMove($event, index)"
                @touchend="handleTouchEnd($event, index)"
                @touchcancel="handleTouchEnd($event, index)"
                :class="{
                  'subject-item--light': lightHeader,
                  'dragging': (dragState.isTouchDragging || dragState.isSorting) && dragState.currentIndex === index
                }"
                :style="{
                  transform: (dragState.isTouchDragging || dragState.isSorting) && dragState.currentIndex === index
                    ? 'translate(' + dragState.shiftX + 'px, ' + dragState.shiftY + 'px) scale(1.05)'
                    : 'none',
                  zIndex: (dragState.isTouchDragging || dragState.isSorting) && dragState.currentIndex === index ? 100 : 'auto',
                  position: (dragState.isTouchDragging || dragState.isSorting) && dragState.currentIndex === index ? 'relative' : 'static',
                  opacity: dragState.isTouchDragging && dragState.currentIndex === index ? 0.85 : 1,
                  transition: dragState.isSorting && !dragState.isTouchDragging && dragState.currentIndex === index ? 'transform 0.2s ease' : 'none'
                }"
              >
                <view class="subject-item-text">{{ subject.name }}</view>
                <view class="subject-item-delete" @click.stop="handleRemove(index)">
                  <text class="tn-icon-close tn-text-sm"></text>
                </view>
              </view>
            </view>
              
            <view v-if="localMySubjects.length === 0" class="empty-subjects tn-padding tn-text-center">
              暂无科目，点击下方科目添加
            </view>
          </view>
          
          <view class="subject-section subject-section--all">
            <view class="section-header">
              <view class="section-indicator section-indicator--all"></view>
              <text class="section-icon tn-icon-grid-fill"></text>
              <text class="section-title">全部科目</text>
              <text class="section-count">{{ allSubjects.length }}</text>
            </view>
            <view class="section-desc">点击 ＋ 添加到我的科目</view>
            
            <view class="all-subjects tn-padding">
              <view v-if="loading" class="loading-question-lib tn-margin tn-flex tn-flex-col tn-items-center tn-justify-center w-full">
                <tn-loading type="cycle" :color="mainColor" />
                <text class="loading-text tn-margin-top">加载中...</text>
              </view>
              
              <view v-else-if="!loading && allSubjects.length === 0" class="empty-question-lib tn-margin tn-flex tn-flex-col tn-items-center tn-justify-center w-full">
                <tn-empty mode="list" text="暂无科目" text-size="28" />
              </view>

              <template v-else>
                <!-- 主科目分组 -->
                <view v-if="mainSubjects.length > 0" class="subject-group">
                  <view class="subject-group__header">
                    <view class="subject-group__dot subject-group__dot--main"></view>
                    <text class="subject-group__label">主科目</text>
                    <text class="subject-group__count">{{ mainSubjects.length }}</text>
                  </view>
                  <view class="tn-flex tn-flex-wrap">
                    <view
                      v-for="(subject, index) in mainSubjects"
                      :key="index"
                      class="subject-item subject-item-add tn-margin-xs"
                      :class="{
                        'subject-item--light': lightHeader,
                        'subject-item-added': isSubjectAdded((subject && subject.id) || (subject && subject.uid))
                      }"
                      @click="handleAdd(subject)"
                    >
                      <view class="subject-item-text">{{ subject.name || subject.title || '未命名科目' }}</view>
                      <view class="subject-item-add-icon">
                        <text v-if="!isSubjectAdded((subject && subject.id) || (subject && subject.uid))" class="tn-icon-plus tn-text-sm"></text>
                        <text v-else class="tn-icon-check tn-text-sm"></text>
                      </view>
                    </view>
                  </view>
                </view>

                <!-- 公共科目分组 -->
                <view v-if="commonSubjects.length > 0" class="subject-group">
                  <view class="subject-group__header">
                    <view class="subject-group__dot subject-group__dot--common"></view>
                    <text class="subject-group__label">公共科目</text>
                    <text class="subject-group__count">{{ commonSubjects.length }}</text>
                  </view>
                  <view class="tn-flex tn-flex-wrap">
                    <view
                      v-for="(subject, index) in commonSubjects"
                      :key="index"
                      class="subject-item subject-item-add tn-margin-xs"
                      :class="{
                        'subject-item--light': lightHeader,
                        'subject-item-added': isSubjectAdded((subject && subject.id) || (subject && subject.uid))
                      }"
                      @click="handleAdd(subject)"
                    >
                      <view class="subject-item-text">{{ subject.name || subject.title || '未命名科目' }}</view>
                      <view class="subject-item-add-icon">
                        <text v-if="!isSubjectAdded((subject && subject.id) || (subject && subject.uid))" class="tn-icon-plus tn-text-sm"></text>
                        <text v-else class="tn-icon-check tn-text-sm"></text>
                      </view>
                    </view>
                  </view>
                </view>
              </template>
            </view>
          </view>
          </view>
        </scroll-view>
      </view>
    </tn-popup>
  </view>
</template>

<script>
let _catTreeCache = null
let _catTreePromise = null

export default {
  name: 'SubjectTabsManager',
  props: {
    scrollList: { type: Array, default: () => [] },
    current: { type: Number, default: 0 },
    visible: { type: Boolean, default: false },
    mySubjects: { type: Array, default: () => [] },
    allSubjects: { type: Array, default: () => [] },
    loading: { type: Boolean, default: false },
    title: { type: String, default: '编辑科目' },
    mainColor: { type: String, default: '#42B476' },
    storageKey: { type: String, default: '' },
    autoSave: { type: Boolean, default: false },
    showToast: { type: Boolean, default: true },
    longPressTime: { type: Number, default: 300 },
    showTabs: { type: Boolean, default: true },
    lightHeader: { type: Boolean, default: false },
    parentCategoryUid: { type: [String, Number], default: '' },
    // 可选：父页面已有的 categoryTree 数据（避免组件重复请求 apiQuestionCategoryTree）
    categoryTree: { type: Array, default: null }
  },
  data() {
    return {
      localMySubjects: this.mySubjects.filter(subject => subject && typeof subject === 'object' && (subject.id || subject.uid) && (subject.name || subject.title)),
      localVisible: this.visible,
      catMap: {},
      parentCategoryName: '',
      localEnrichedList: [],
      // 弹窗内容可视高度：跟随内容自适应，超出屏幕时封顶
      scrollHeight: 0,
      dragState: {
        isTouchDragging: false,
        isLongPressTriggered: false,
        isSorting: false,
        startIndex: -1,
        currentIndex: -1,
        itemRects: [],
        shiftX: 0,
        shiftY: 0,
        startX: 0,
        startY: 0,
        longPressTimer: null
      }
    }
  },
  computed: {
    filteredScrollList() {
      if (!Array.isArray(this.scrollList)) {
        return [{ name: '无考试科目' }]
      }
      const filtered = this.scrollList.filter(item => item && typeof item === 'object' && item.name)
      return filtered.length ? filtered : [{ name: '无考试科目' }]
    },
    mainSubjects() {
      return this.localEnrichedList.filter(s => Number(s.is_public) === 0)
    },
    commonSubjects() {
      return this.localEnrichedList.filter(s => Number(s.is_public) === 1)
    },
    scrollViewStyle() {
      return this.scrollHeight ? { height: this.scrollHeight + 'px' } : {}
    },
  },
  watch: {
    mySubjects: {
      handler(newVal) {
        this.localMySubjects = newVal.filter(subject => subject && typeof subject === 'object' && (subject.id || subject.uid) && (subject.name || subject.title))
        this.updateScrollHeight()
      },
      deep: true
    },
    visible: {
      handler(newVal) {
        this.localVisible = newVal
        if (newVal) this.updateScrollHeight()
      },
      immediate: true
    },
    allSubjects: {
      handler() { this._rebuildEnriched() },
      immediate: true,
      deep: true
    },
    catMap() { this._rebuildEnriched() },
    parentCategoryUid: {
      handler() {
        this._buildCatMap()
      },
      immediate: true
    },
    categoryTree: {
      handler() {
        this._buildCatMap()
      }
    }
  },
  beforeUnmount() {
    this.clearLongPressTimer();
  },
  methods: {
    resolveSubjectsList(targetUid) {
      if (!targetUid) return Promise.resolve([])
      const fetchTree = this.categoryTree && Array.isArray(this.categoryTree) && this.categoryTree.length > 0
        ? Promise.resolve({ data: this.categoryTree })
        : this._fetchCatTree()
      return Promise.all([
        fetchTree.catch(() => ({ data: [] })),
        this.$api && this.$api.apiQuestionLib
          ? this.$api.apiQuestionLib({ category_uid: targetUid }).catch(() => ({ code: 0, data: { lists: [] } }))
          : Promise.resolve({ code: 0, data: { lists: [] } })
      ]).then(([catRes, libRes]) => {
        const tree = (catRes && catRes.data && Array.isArray(catRes.data)) ? catRes.data : []
        const find = (nodes, uid) => {
          for (const n of nodes) {
            if (n.uid === uid || n.value === uid) return n
            if (Array.isArray(n.children)) { const f = find(n.children, uid); if (f) return f }
          }
          return null
        }
        const category = find(tree, targetUid)
        const children = category && Array.isArray(category.children) ? category.children.filter(c => c && (c.uid || c.value)) : []
        if (children.length > 0) {
          const resolvedChildren = children.map(c => ({
            ...c, id: c.value || c.uid || '', uid: c.value || c.uid || '',
            name: c.label || c.title || c.name || '未命名',
            is_public: Number(c.is_public) || 0,
            category_uid: c.value || c.uid,
            // 显式兜底 library_uid，与首页 resolveQuestionLibList 对齐
            // 避免后端 categoryTree children 缺 library_uid 时 auto-save 写入空对象
            library_uid: c.library_uid || '',
          }))
          // 自动修复 storage 里已存的 myQuestionLibList 对象缺失 library_uid 的问题
          this._reconcileStorageWithResolvedList(resolvedChildren, targetUid)
          return resolvedChildren
        }
        const raw = (libRes && libRes.code === 1) ? (libRes.data.lists || []) : []
        const resolved = raw.map(item => ({
          ...item, id: item.id || item.uid || '', uid: item.uid || '',
          name: item.title || item.name || '未命名',
          // 显式兜底 library_uid，与首页 resolveQuestionLibList 对齐
          library_uid: item.uid || item.library_uid || '',
        }))
        // 自动修复 storage 里已存的 myQuestionLibList 对象缺失 library_uid 的问题
        this._reconcileStorageWithResolvedList(resolved, targetUid)
        return resolved
      })
    },
    /**
     * 扫描 storage 中 {storageKey} 存的科目列表，用 resolvedList（刚从后端解析、一定带 library_uid）
     * 按 id/uid 匹配回填缺失的 library_uid，并写回 storage。
     * 一次修复所有老版本 storage 里缺 library_uid 的对象，后续页面都受益。
     */
    _reconcileStorageWithResolvedList(resolvedList, targetUid) {
      if (!resolvedList || !resolvedList.length || !this.storageKey) return
      // storageKey 是 prop 里的字面量字符串（如 'myQuestionLibList'+selectedCategoryUid）
      // 外部页面可能把它拼成 'myQuestionLibList'+uid 的形式传入
      // 组件里存的 this.storageKey 只是 prop 值，直接用就行
      const storageKey = this.storageKey
      if (!storageKey) return
      try {
        const saved = uni.getStorageSync(storageKey)
        if (!Array.isArray(saved) || saved.length === 0) return
        // 构建 id → library_uid 映射
        const uidMap = {}
        for (const r of resolvedList) {
          const k = r.id || r.uid || ''
          const v = r.library_uid || ''
          if (k && v) uidMap[k] = v
        }
        let changed = false
        const reconciled = saved.map(s => {
          if (!s || s.library_uid) return s
          const k = s.id || s.uid || ''
          if (k && uidMap[k]) {
            changed = true
            return { ...s, library_uid: uidMap[k] }
          }
          return s
        })
        if (changed) {
          uni.setStorageSync(storageKey, reconciled)
        }
      } catch (e) { /* ignore */ }
    },
    _rebuildEnriched() {
      if (!Array.isArray(this.allSubjects)) { this.localEnrichedList = []; return }
      this.localEnrichedList = this.allSubjects.map(s => {
        if (!s) return null
        if (s.category_uid && this.catMap[s.category_uid] !== undefined) {
          return { ...s, is_public: this.catMap[s.category_uid] }
        }
        const raw = s.is_public !== undefined && s.is_public !== null ? Number(s.is_public) : 0
        return { ...s, is_public: raw }
      }).filter(Boolean)
      this.updateScrollHeight()
    },
    // 内容少时贴合内容高度，内容多时封顶为视口 60% 并允许内部滚动
    updateScrollHeight() {
      this.$nextTick(() => {
        setTimeout(() => {
          // 视口高度以页面根容器（height:100vh）实测为准：PC 端 getSystemInfoSync().windowHeight 可能返回过期值
          uni.createSelectorQuery().select('.template-screen').boundingClientRect((screen) => {
            const viewportHeight = screen && screen.height ? Math.floor(screen.height) : 0
            if (!viewportHeight) return
            uni.createSelectorQuery().in(this).select('.subject-scroll__inner').boundingClientRect((rect) => {
              if (!rect || !rect.height) return
              const maxHeight = Math.max(120, Math.floor(viewportHeight * 0.6))
              this.scrollHeight = Math.min(Math.ceil(rect.height), maxHeight)
            }).exec()
          }).exec()
        }, 60)
      })
    },
    _fetchCatTree() {
      if (_catTreeCache) return Promise.resolve(_catTreeCache)
      if (_catTreePromise) return _catTreePromise
      _catTreePromise = Promise.resolve()
        .then(() => {
          if (this.$api && this.$api.apiQuestionCategoryTree) {
            return this.$api.apiQuestionCategoryTree()
          }
          return null
        })
        .catch(() => null)
        .then(res => {
          _catTreeCache = res || null
          _catTreePromise = null
          return _catTreeCache
        })
      return _catTreePromise
    },
    _buildCatMap() {
      if (!this.parentCategoryUid) {
        this.catMap = {}
        this.parentCategoryName = ''
        return
      }
      const buildFromTree = (tree) => {
        const map = {}
        const targetUid = String(this.parentCategoryUid)
        // 查找目标节点，同时记录其顶层祖先 label（即一级科目）
        const find = (nodes, rootLabel) => {
          for (const n of nodes) {
            if (!n) continue
            const label = n.label || n.title || n.name || ''
            if (String(n.uid || '') === targetUid || String(n.value || '') === targetUid) return { node: n, rootLabel }
            if (Array.isArray(n.children)) {
              const hit = find(n.children, rootLabel || label)
              if (hit) return hit
            }
          }
          return null
        }
        const hit = find(tree || [], '')
        if (hit) {
          const nodeLabel = hit.node.label || hit.node.title || hit.node.name || ''
          // 命中顶层节点 → 自身即一级科目；命中子节点 → 取顶层祖先
          this.parentCategoryName = hit.rootLabel || nodeLabel
          for (const c of (hit.node.children || [])) map[c.value || c.uid] = Number(c.is_public) || 0
        } else {
          this.parentCategoryName = ''
        }
        this.catMap = map
      }
      if (this.categoryTree && Array.isArray(this.categoryTree) && this.categoryTree.length > 0) {
        buildFromTree(this.categoryTree)
      } else {
        this._fetchCatTree().then(res => {
          const tree = (res && res.data && Array.isArray(res.data)) ? res.data : []
          buildFromTree(tree)
        })
      }
    },
    // 基础方法
    onTabChange(index) { this.$emit('tab-change', index) },
    onManagerClick() { this.$emit('manager-click') },
    onPopupClose() { this.$emit('update:visible', false); this.$emit('close') },
    handleClose() { this.localVisible = false; this.$emit('update:visible', false); this.$emit('close') },
    
    handleSave() {
      this.storageKey && uni.setStorageSync(this.storageKey, this.localMySubjects);
      this.localVisible = false;
      this.$emit('update:visible', false);
      this.$emit('close');
      this.showSuccessToast('保存成功');
      this.$emit('save', this.localMySubjects);
    },
    
    handleRemove(index) {
      this.localMySubjects.splice(index, 1);
      this.autoSave && this.storageKey && uni.setStorageSync(this.storageKey, this.localMySubjects);
      this.$emit('remove', index, [...this.localMySubjects]);
    },
    
    handleAdd(subject) {
      const processedSubject = {
        id: subject.id || subject.uid || Date.now().toString(), // 确保有唯一id
        name: subject.name || subject.title || '未命名科目',
        ...subject
      };
      
      if (!this.isSubjectAdded(processedSubject.id)) {
        this.localMySubjects.push(processedSubject);
        this.autoSave && this.storageKey && uni.setStorageSync(this.storageKey, this.localMySubjects);
        this.$emit('add', processedSubject, [...this.localMySubjects]);
      }
    },
    
    isSubjectAdded(subjectId) {
      return this.localMySubjects.some(item => item.id === subjectId);
    },
    
    showSuccessToast(message) {
      if (this.showToast) {
        if (getApp()?.globalData?.$func?.showToast) {
          getApp().globalData.$func.showToast(message);
        } else {
          uni.showToast({ title: message, icon: 'success' });
        }
      }
    },

    // ===================== 核心拖拽逻辑（保持优化后版本） =====================
    clearLongPressTimer() {
      if (this.dragState.longPressTimer) {
        clearTimeout(this.dragState.longPressTimer);
        this.dragState.longPressTimer = null;
      }
    },

    handleTouchStart(event, index) {
      try {
        this.clearLongPressTimer();

        // 兼容多端触摸事件
        const touch = event.touches?.[0] || event.changedTouches?.[0];
        if (!touch) return;

        // 记录起始位置
        const startX = touch.clientX || touch.pageX || 0;
        const startY = touch.clientY || touch.pageY || 0;

        // 初始化拖拽状态
        this.dragState = {
          ...this.dragState,
          isTouchDragging: false,
          isLongPressTriggered: false,
          startIndex: index,
          currentIndex: index,
          itemRects: [],
          shiftX: 0,
          shiftY: 0,
          startX,
          startY
        };

        // 实测各科目位置（长按 300ms 内完成，供精确计算跟手位移与换位）
        uni.createSelectorQuery().in(this)
          .selectAll('.drag-subject-item')
          .boundingClientRect((rects) => {
            if (Array.isArray(rects) && rects.length === this.localMySubjects.length && this.dragState.startIndex === index) {
              this.dragState.itemRects = rects;
            }
          }).exec();

        // 长按触发
        this.dragState.longPressTimer = setTimeout(() => {
          this.dragState.isLongPressTriggered = true;
          uni.showToast({ title: '可拖动调整顺序', icon: 'none', duration: 1000 });
        }, this.longPressTime);

      } catch (e) {
        console.error('触摸开始异常:', e);
        this.clearLongPressTimer();
      }
    },

    handleTouchMove(event, index) {
      try {
        // 前置校验（触摸事件始终派发在按下时的节点上，忽略 index 参数，以 dragState 为准）
        if (!this.dragState.isLongPressTriggered || this.dragState.startIndex === -1) return;

        // 阻止默认行为
        event.preventDefault?.();

        const touch = event.touches?.[0] || event.changedTouches?.[0];
        if (!touch) return;

        // 计算手指偏移量
        const currentX = touch.clientX || touch.pageX || 0;
        const currentY = touch.clientY || touch.pageY || 0;
        const offsetX = currentX - this.dragState.startX;
        const offsetY = currentY - this.dragState.startY;

        // 触发拖拽状态
        if (!this.dragState.isTouchDragging) {
          const moveDistance = Math.sqrt(offsetX * offsetX + offsetY * offsetY);
          if (moveDistance > 5) {
            this.dragState.isTouchDragging = true;
          } else {
            return;
          }
        }

        const rects = this.dragState.itemRects;
        if (!Array.isArray(rects) || rects.length !== this.localMySubjects.length) {
          // 位置未就绪时仅跟手
          this.dragState.shiftX = offsetX;
          this.dragState.shiftY = offsetY;
          return;
        }

        const fromRect = rects[this.dragState.startIndex];
        const curRect = rects[this.dragState.currentIndex];
        if (!fromRect || !curRect) return;

        // 跟手位移 = 手指偏移 - 槽位偏移（槽位变化时保持视觉位置连续）
        this.dragState.shiftX = offsetX - (curRect.left - fromRect.left);
        this.dragState.shiftY = offsetY - (curRect.top - fromRect.top);

        // 以拖拽物中心点就近匹配目标槽位（须比当前槽位更近，防止抖动）
        const dragCenterX = fromRect.left + fromRect.width / 2 + offsetX;
        const dragCenterY = fromRect.top + fromRect.height / 2 + offsetY;
        const distTo = (rect) => {
          const dx = rect.left + rect.width / 2 - dragCenterX;
          const dy = rect.top + rect.height / 2 - dragCenterY;
          return dx * dx + dy * dy;
        };
        const selfDist = distTo(curRect);
        let targetIndex = -1;
        let minDist = selfDist;
        rects.forEach((rect, i) => {
          if (i === this.dragState.currentIndex) return;
          const dist = distTo(rect);
          if (dist < minDist) {
            minDist = dist;
            targetIndex = i;
          }
        });

        // 实时换位：数组立即重排，其它科目围绕手指流动
        if (targetIndex !== -1 && targetIndex !== this.dragState.currentIndex) {
          const newSubjects = [...this.localMySubjects];
          const [moved] = newSubjects.splice(this.dragState.currentIndex, 1);
          newSubjects.splice(targetIndex, 0, moved);
          this.localMySubjects = newSubjects;
          this.dragState.currentIndex = targetIndex;

          // 换位后按新槽位重算跟手位移，保持视觉连续
          const newRect = rects[targetIndex];
          this.dragState.shiftX = offsetX - (newRect.left - fromRect.left);
          this.dragState.shiftY = offsetY - (newRect.top - fromRect.top);
        }

      } catch (e) {
        console.error('触摸移动异常:', e);
      }
    },

    handleTouchEnd(event, index) {
      try {
        this.clearLongPressTimer();

        if (!this.dragState.isLongPressTriggered || !this.dragState.isTouchDragging) {
          this.resetDragState();
          return;
        }

        // 数组在拖动过程中已完成重排，这里只做平滑归位
        const moved = this.dragState.currentIndex !== this.dragState.startIndex;
        this.dragState.isSorting = true;
        this.dragState.isTouchDragging = false;
        this.dragState.shiftX = 0;
        this.dragState.shiftY = 0;

        if (moved) {
          this.$emit('sort', [...this.localMySubjects]);
          this.autoSave && this.storageKey && uni.setStorageSync(this.storageKey, this.localMySubjects);
        }

        // 归位动画结束后重置
        setTimeout(() => {
          this.resetDragState();
        }, 220);

      } catch (e) {
        console.error('触摸结束异常:', e);
        this.resetDragState();
      }
    },

    resetDragState() {
      this.dragState = {
        isTouchDragging: false,
        isLongPressTriggered: false,
        isSorting: false,
        startIndex: -1,
        currentIndex: -1,
        itemRects: [],
        shiftX: 0,
        shiftY: 0,
        startX: 0,
        startY: 0,
        longPressTimer: null
      };
    }
  }
}
</script>

<style lang="scss" scoped>
.libtablist {
  width: 100%;
  align-items: center;
  background-color: #ffffff;
  box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
  border-radius: 10rpx;
  margin: 0;
  min-width: 100%;
  flex-basis: 100%;
  flex-shrink: 0;
}

/* 科目管理弹窗：内容区最高占视口 60%，内容多时由 scroll-view 内部滚动 */
.business-content {
  display: flex;
  flex-direction: column;
  max-height: 60vh;
  background-color: #f5f5f5;
}

/* flex 子项 + min-height:0：父级 max-height 生效时能拿到确定高度，scroll-view 才会滚动；
   JS 实测内容高度后会用内联 height 覆盖（内容少时贴合内容） */
.subject-scroll {
  flex: 1 1 auto;
  min-height: 0;
  -webkit-overflow-scrolling: touch;
}

.parent-category-bar {
  display: flex;
  align-items: center;
  margin: 24rpx 24rpx 0;
  padding: 20rpx 24rpx;
  background: #ffffff;
  border-radius: 16rpx;
  box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);

  &__tag {
    flex-shrink: 0;
    font-size: 22rpx;
    color: var(--theme-main, #42B476);
    background: var(--theme-main-lighter, rgba(59, 130, 246, 0.1));
    padding: 4rpx 12rpx;
    border-radius: 8rpx;
    margin-right: 12rpx;
  }

  &__name {
    flex: 1;
    font-size: 28rpx;
    font-weight: 600;
    color: #1A1A1A;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
}

.subject-section {
  margin: 24rpx;
  background: #ffffff;
  border-radius: 16rpx;
  box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);
  overflow: hidden;
  &--mine {
    .section-indicator { background: linear-gradient(180deg, var(--theme-main, #42B476), var(--theme-main-dark, #1D4ED8)); }
    .section-icon { color: var(--theme-main, #42B476); }
    .section-title { color: #1A1A1A; }
  }

  &--all {
    margin-top: 0;
    .section-indicator { background: linear-gradient(180deg, #94A3B8, #64748B); }
    .section-icon { color: #64748B; }
    .section-title { color: #1A1A1A; }
  }
}

.section-header {
  display: flex;
  align-items: center;
  padding: 28rpx 24rpx 8rpx;
  gap: 12rpx;
}

.section-indicator {
  width: 6rpx;
  height: 28rpx;
  border-radius: 3rpx;
  flex-shrink: 0;
}

.section-icon {
  font-size: 28rpx;
  line-height: 1;
}

.section-title {
  font-size: 30rpx;
  font-weight: 600;
  color: #1A1A1A;
  flex: 1;
}

.section-count {
  font-size: 24rpx;
  color: #999999;
  background: #F2F3F5;
  padding: 4rpx 14rpx;
  border-radius: 20rpx;
  font-weight: 400;
}

.section-desc {
  font-size: 24rpx;
  color: #999999;
  padding: 0 24rpx 20rpx;
  line-height: 1.5;
}

.empty-subjects {
  padding: 32rpx 24rpx;
  color: #BBBBBB;
  font-size: 26rpx;
}

.my-subjects-drag-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-start;
  padding: 0 20rpx 20rpx 20rpx;
  box-sizing: border-box;
  position: relative;
  min-height: 100rpx;
}

.subject-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20rpx;
  background-color: #f5f5f5;
  border-radius: 12rpx;
  margin: 10rpx;
  box-sizing: border-box;
  user-select: none;
  -webkit-user-select: none;
  cursor: grab;
  min-height: 70rpx;
  min-width: 120rpx;
}

.subject-item-text {
  font-size: 28rpx;
  color: #333333;
  flex: 1;
  line-height: 1.2;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.subject-item-delete {
  margin-left: 16rpx;
  color: #ff4d4f;
}

.subject-item-add {
  background-color: var(--theme-main-lighter, #e8f4ff);
  color: var(--theme-main, #42B476);
  cursor: pointer;
  transition: all 0.3s ease;
  width: auto;
  min-width: 0;
}

.subject-item-added {
  background-color: #f6ffed;
  color: #52c41a;
}

.subject-item-add-icon {
  margin-left: 16rpx;
}

.empty-subjects {
  width: 100%;
  text-align: center;
  color: #999999;
  font-size: 28rpx;
  padding: 40rpx 0;
}

.loading-question-lib,
.empty-question-lib {
  width: 100%;
  padding: 60rpx 0;
}

.loading-text {
  margin-top: 20rpx;
  font-size: 28rpx;
  color: #999999;
}

.tn-tabs__bar {
  margin-left: -20rpx !important;
}

.tn-tabs__slider {
  left: 20rpx !important;
}

.tn-tabs__item--active {
  margin-left: 0 !important;
}

/* 拖拽样式 */
.subject-item.dragging {
  box-shadow: 0 8rpx 30rpx rgba(0, 0, 0, 0.15);
  pointer-events: none;
}

/* 顶部导航栏 */
.custom-navbar {
  height: 88rpx;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 30rpx;
  position: relative;

  &--light {
    border-bottom: 1rpx solid #EEEEEE;

    .nav-back-icon { color: #333333; }
    .nav-title-text { color: #1A1A1A; }
    .nav-save-text { color: #1A1A1A; }
  }
}

.nav-btn {
  width: 140rpx;
  height: 100%;
  display: flex;
  align-items: center;

  &--left { justify-content: flex-start; }
  &--right { justify-content: flex-end; }
}

.nav-back-icon {
  font-size: 40rpx;
  line-height: 1;
}

.nav-title {
  flex: 1;
  display: flex;
  justify-content: center;
}

.nav-title-text {
  font-size: 32rpx;
  font-weight: 600;
  max-width: 400rpx;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.nav-save-text {
  font-size: 28rpx;
}

/* ===================== light 模式（图2 风格） ===================== */
.subject-item.subject-item--light {
  background-color: #ffffff;
  border-radius: 999rpx;
  box-shadow: 0 2rpx 8rpx rgba(0, 0, 0, 0.08);

  .subject-item-delete { color: #666666; }
  .subject-item-add-icon { color: #666666; }
}

.subject-item.subject-item--light.subject-item-added {
  background-color: #ffffff;

  .subject-item-add-icon { color: #52c41a; }
}

/* ===================== 主/公共科目分组 ===================== */
.subject-group {
  padding: 12rpx 0;

  &__header {
    display: flex;
    align-items: center;
    gap: 10rpx;
    padding: 16rpx 12rpx 10rpx;
  }

  &__dot {
    width: 14rpx;
    height: 14rpx;
    border-radius: 50%;
    flex-shrink: 0;

    &--main { background: var(--theme-main, #42B476); }
    &--common { background: #F59E0B; }
  }

  &__label {
    font-size: 26rpx;
    font-weight: 600;
    color: #333333;
    line-height: 1;
  }

  &__count {
    font-size: 22rpx;
    color: #999999;
    background: #F2F3F5;
    padding: 2rpx 12rpx;
    border-radius: 16rpx;
    line-height: 1.4;
    margin-left: 4rpx;
  }
}
</style>