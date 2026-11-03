<template>
  <view class="template-news tn-safe-area-inset-bottom" :style="themeVars">
    <!-- 顶部自定义导航 -->
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
      <tn-nav-bar fixed alpha customBack>
        <template #back>
          <view
            class="tn-custom-nav-bar__back"
            style="width:200rpx;"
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
            图文详情
          </text>
        </view>
      </tn-nav-bar>
    </view>

    <!-- 内容区域开始-->
    <view
      class="tn-margin-top-xs"
      :style="{paddingTop: vuex_custom_bar_height + 'px'}"
    >
      <!-- 返回顶部按钮 -->
      <tn-fab 
        v-if="showBackToTop" 
        :bottom="120" 
        :right="20" 
        :show-mask="false" 
        :btn-list="backToTopBtnList" 
        @click="handleFabBtnClick"
      />
			
      <view class="nav_title--wrap">
        <view class="nav_title tn-padding-sm">
          {{ articleContent.title || '加载中..' }}
        </view>
      </view>

      <view class="tn-flex tn-flex-wrap tn-margin-left-sm tn-margin-right-sm tn-color-grey">
        <view class="tn-padding-right-lg">
          <text class="tn-icon-eye" />
          <text class="">
            {{ articleContent.click || 0 }}
          </text>
        </view>
        <view class="tn-padding-right-lg">
          <text class="tn-icon-my-simple" />
          <text class="">
            {{ articleContent.author || '未知作者' }}
          </text>
        </view>
        <view>
          <text class="tn-icon-calendar" />
          <text class="">
            {{ articleContent.create_time || '' }}
          </text>
        </view>
      </view>

      <view
        class="tn-padding-right-sm tn-padding-left-sm tn-margin-top-sm"
      >
        <mp-html
          v-if="articleContent.content"
          :content="articleContent.content"
          @parse="onHtmlParse"
        />
        <view
          v-else
          class="tn-text-center tn-padding-xl tn-color-grey"
        >
          <text
            class="tn-icon-loading tn-text-lg"
            style="display: block;margin-bottom: 10rpx;"
          />
          内容加载中..
        </view>
      </view>
      <view
        v-if="articleContent.is_external_link === 1 && articleContent.external_link"
        class="external-link-container"
      >
        <tn-button
          type="primary"
          shape="round"
          size="large"
          :backgroundColor="computedMainColor"
          fontColor="#FFFFFF"
          shadow
          @click="openExternalLink"
        >
          <text class="tn-icon-external-link tn-margin-right-xs"></text>
          点击跳转外部链接
        </tn-button>
      </view>
    </view>
    <!-- 内容区域结束 -->

    <!-- 底部菜单开始-->
    <view
      class="tn-flex"
      style="height: 100rpx; width: 100%; line-height: 100rpx; position: fixed; bottom: 0rpx;left: 0; right: 0; margin-left: auto; margin-right: auto; max-width: var(--app-column-width, 414px);background-color: #fff;z-index: 1024;"
    >
      <view
        class="tn-flex tn-flex-col-center"
        style="width: 50%;font-size: 30rpx;"
      >
        <view class="tn-flex tn-flex-direction-row tn-padding-left-lg">
          <text class="tn-icon-my-add tn-text-bold" />
        </view>
        <view class="tn-padding-left-sm">
          <text>{{ articleContent.author || '' }}</text>
        </view>
      </view>
      <view
        class="tn-flex tn-flex-col-center tn-flex-row-right"
        style="width: 45%; line-height: 40rpx; text-align: center;"
      >
        <!-- <view
          class="bottom-menu"
          @click="subscribe"
        >
          <view class="bottom-menu--icon">
            <text class="tn-icon-notice" />
          </view>
          <view class="bottom-menu--text">
            <text>订阅</text>
          </view>
        </view> -->
        <view
          class="bottom-menu"
          @click="handleCollection"
        >
          <view class="bottom-menu--icon">
            <text
              v-if="articleContent.collect"
              class="tn-icon-star-fill tt-text-main-color"
            />
            <text
              v-else
              class="tn-icon-star"
            />
          </view>
          <view class="bottom-menu--text">
            <text>在看</text>
          </view>
        </view>
        <view
          class="bottom-menu"
          @click="openCommentPopup(0)"
        >
          <view class="bottom-menu--icon">
            <text class="tn-icon-message" />
          </view>
          <view class="bottom-menu--text">
            <text>写留言</text>
          </view>
        </view>
      </view>
      <view class="tn-margin-bottom-xl" />
    </view>
    <!-- 底部菜单结束 -->

    <!-- 评论区域开始-->
    <view
      class="tn-margin"
      style="padding-bottom: 120rpx;"
    >
	<!-- 评论列表头 -->
      <view class="comment-title tn-padding-sm tn-text-center tn-text-df tn-text-bold tn-color-black">
       —— 评论列表 ——
      </view>
      <!-- 评论列表 -->
      <view v-if="commentList.length > 0">
        <view
          v-for="(comment, index) in commentList"
          :key="comment.id"
          class="comment-item"
        >
          <view v-if="comment.pid == 0">
            <!-- 图标logo/头像 -->
            <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-margin-top-xl">
              <view class="justify-content-item">
                <view class="tn-flex tn-flex-col-center tn-flex-row-left">
                  <view class="logo-pic tn-shadow">
                    <view class="logo-image">
                      <view
                        class="tn-shadow-blur"
                        :style="'width:' + rpxSize(60) + ';height:' + rpxSize(60) + ';background-size: cover;background-image: url(' + (comment.user.avatar || 'data:image/png;base64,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') + ')'"
                        @click="tl('/subpages/user/userdata')"
                      />
                    </view>
                  </view>
                  <view
                    class="tn-padding-right tn-padding-left-sm"
                    @click="openCommentPopup(comment.id)"
                  >
                    <view class="tn-padding-right tn-text-df tn-text-bold tn-color-black">
                      {{ comment.user.nickname || '匿名用户' }}
                    </view>
                    <view
                      class="tn-padding-right tn-text-ellipsis tn-text-xs tn-color-gray"
                      style="padding-top: 5rpx;"
                    >
                      {{ comment.create_time || '' }}
                    </view>
                  </view>
                </view>
              </view>
              <!-- 主评论点赞-->
              <view 
                class="justify-content-item tn-flex-row-center tn-flex-col-center tn-color-gray comment-like-btn" 
                style="z-index: 10; padding: 10rpx 20rpx;"
                @click="handleLike(comment.id, comment.qid, index)"
              >
                <view class="tn-text-center">
                  <!-- 合并条件判断，使用动态class切换点赞状态-->
                  <text :class="[ 'tn-padding-xs', { 'tn-icon-like-fill tn-color-red': comment.user_like, 'tn-icon-like-lack tn-color-gray': !comment.user_like }]" />
                </view>
                <view class="tn-text-center">
                  <text :class="['tn-text-xs', { 'tn-color-red': comment.user_like }]">
                    {{ comment.likes || 0 }}
                  </text>
                </view>
              </view>
            </view>
            <!-- 评论内容 -->
            <view
              class=""
              style="word-break: break-word;margin: 20rpx 30rpx 10rpx 80rpx;"
              @click="openCommentPopup(comment.id)"
            >
              {{ comment.content }}
            </view>
            
            <!-- 点赞用户列表（显示前5名） -->
            <view 
              v-if="comment.like_users && comment.like_users.length > 0" 
              class="like-users-container"
              style="margin: 10rpx 30rpx 20rpx 80rpx;"
            >
              <view class="tn-flex tn-flex-row-left tn-flex-col-center">
                <text class="tn-icon-like-fill tn-color-red tn-text-xs" style="margin-right: 10rpx;" />
                <view class="tn-flex tn-flex-wrap">
                  <text 
                    v-for="(liker, likerIndex) in comment.like_users" 
                    :key="liker.user_id"
                    class="tn-text-xs tn-color-gray"
                  >
                    {{ liker.nickname }}<text v-if="likerIndex < comment.like_users.length - 1">、</text>
                  </text>
                  <text 
                    v-if="comment.likes > 5" 
                    class="tn-text-xs tn-color-gray"
                  >
                    等{{ comment.likes }}人点赞
                  </text>
                  <text 
                    v-else-if="comment.like_users.length > 0" 
                    class="tn-text-xs tn-color-gray"
                  >
                    点赞
                  </text>
                </view>
              </view>
            </view>
          </view>
          <!-- 若存在父评论，展示回复内容-->
          <view v-if="comment.children && comment.children.length > 0">
            <!-- 使用ReadMore组件实现折叠，超过3个子评论时折叠 -->
            <tn-read-more
              v-if="comment.children.length > 3"
              :show-height="calculateChildrenHeight(comment.children.slice(0, 3))"
              show-more-text="展开更多回复"
              show-less-text="收起回复"
              font-size="24"
              text-color="#909399"
            >
              <view
                v-for="(child, childIndex) in comment.children"
                :key="child.id"
                class="tn-bg-gray--light tn-padding-sm"
                style="margin: 20rpx 30rpx 30rpx 80rpx;border-radius: 10rpx;"
              >
                <text class="tn-text-bold tn-padding-right-xs">
                  {{ child.user.nickname || '匿名用户' }}:
                </text>
                <text style="line-height: 40rpx;word-break: break-word;">
                  {{ child.content }}
                </text>
                <view class="tn-flex tn-flex-row-between tn-margin-top-xs">
                  <view
                    class="justify-content-item tn-text-xs tn-color-gray"
                    style="padding-top: 5rpx;"
                  >
                    {{ child.create_time || '' }}
                  </view>
                  <!-- 子评论点赞- 传递父评论和子评论索引 -->
                  <view
                    class="justify-content-item tn-text-xs tn-color-gray"
                    @click="handleLike(child.id, child.qid, {parentIndex: index, childIndex: childIndex})"
                  >
                    <text :class="['tn-padding-xs', { 'tn-color-red': child.user_like }]">
                      {{ child.likes || 0 }}
                    </text>
                    <text :class="['tn-icon-like-lack', { 'tn-icon-like-fill tn-color-red': child.user_like }]" />
                  </view>
                </view>
                
                <!-- 子评论点赞用户列表 -->
                <view 
                  v-if="child.like_users && child.like_users.length > 0" 
                  class="like-users-container"
                  style="margin-top: 10rpx;"
                >
                  <view class="tn-flex tn-flex-row-left tn-flex-col-center">
                    <text class="tn-icon-like-fill tn-color-red tn-text-xs" style="margin-right: 8rpx;" />
                    <view class="tn-flex tn-flex-wrap">
                      <text 
                        v-for="(liker, likerIndex) in child.like_users" 
                        :key="liker.user_id"
                        class="tn-text-xs tn-color-gray"
                        style="font-size: 22rpx;"
                      >
                        {{ liker.nickname }}<text v-if="likerIndex < child.like_users.length - 1">、</text>
                      </text>
                      <text 
                        v-if="child.likes > 5" 
                        class="tn-text-xs tn-color-gray"
                        style="font-size: 22rpx;"
                      >
                        等{{ child.likes }}人
                      </text>
                    </view>
                  </view>
                </view>
              </view>
            </tn-read-more>
            
            <!-- 子评论不超过3个时直接显示 -->
            <view v-else>
              <view
                v-for="(child, childIndex) in comment.children"
                :key="child.id"
                class="tn-bg-gray--light tn-padding-sm"
                style="margin: 20rpx 30rpx 30rpx 80rpx;border-radius: 10rpx;"
              >
                <text class="tn-text-bold tn-padding-right-xs">
                  {{ child.user.nickname || '匿名用户' }}:
                </text>
                <text style="line-height: 40rpx;word-break: break-word;">
                  {{ child.content }}
                </text>
                <view class="tn-flex tn-flex-row-between tn-margin-top-xs">
                  <view
                    class="justify-content-item tn-text-xs tn-color-gray"
                    style="padding-top: 5rpx;"
                  >
                    {{ child.create_time || '' }}
                  </view>
                  <!-- 子评论点赞- 传递父评论和子评论索引 -->
                  <view
                    class="justify-content-item tn-text-xs tn-color-gray"
                    @click="handleLike(child.id, child.qid, {parentIndex: index, childIndex: childIndex})"
                  >
                    <text :class="['tn-padding-xs', { 'tn-color-red': child.user_like }]">
                      {{ child.likes || 0 }}
                    </text>
                    <text :class="['tn-icon-like-lack', { 'tn-icon-like-fill tn-color-red': child.user_like }]" />
                  </view>
                </view>
                
                <!-- 子评论点赞用户列表 -->
                <view 
                  v-if="child.like_users && child.like_users.length > 0" 
                  class="like-users-container"
                  style="margin-top: 10rpx;"
                >
                  <view class="tn-flex tn-flex-row-left tn-flex-col-center">
                    <text class="tn-icon-like-fill tn-color-red tn-text-xs" style="margin-right: 8rpx;" />
                    <view class="tn-flex tn-flex-wrap">
                      <text 
                        v-for="(liker, likerIndex) in child.like_users" 
                        :key="liker.user_id"
                        class="tn-text-xs tn-color-gray"
                        style="font-size: 22rpx;"
                      >
                        {{ liker.nickname }}<text v-if="likerIndex < child.like_users.length - 1">、</text>
                      </text>
                      <text 
                        v-if="child.likes > 5" 
                        class="tn-text-xs tn-color-gray"
                        style="font-size: 22rpx;"
                      >
                        等{{ child.likes }}人
                      </text>
                    </view>
                  </view>
                </view>
              </view>
            </view>
          </view>
        </view>
				
        <!-- LoadMore组件 -->
        <tn-load-more 
          v-if="hasMoreComments || loadingComments" 
          :status="loadingComments ? 'loading' : 'loadmore'" 
          :load-text="loadText" 
          @click="onCommentLoadMore"
        />
				
        <!-- 没有更多数据时显示-->
        <tn-load-more 
          v-else 
          status="nomore" 
          :load-text="loadText" 
        />
      </view>
			
      <!-- 空状态-->
      <view
        v-else-if="!loadingComments"
        class="tn-text-center tn-padding-xl tn-color-grey"
      >
        <text
          class="tn-icon-comment tn-text-lg"
          style="display: block;margin-bottom: 10rpx;"
        />
        暂无评论，快来抢沙发吧~
      </view>
			
      <!-- 初始加载中状态-->
      <view
        v-if="loadingComments && commentList.length === 0"
        class="tn-text-center tn-padding-xl tn-color-grey"
      >
        <text
          class="tn-icon-loading tn-text-lg"
          style="display: block;margin-bottom: 10rpx;"
        />
        评论加载中...
      </view>
    </view>
    <!-- 评论区域结束 -->

    <!-- 评论输入框 -->
    <tn-popup
      v-model="popupshow"
      mode="bottom"
      height="650rpx"
    >
      <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-padding-top tn-margin">
        <view class="tn-flex justify-content-item">
          <view
            class="tn-bg-black tn-color-white tn-text-center"
            :style="'border-radius:' + rpxSize(100) + ';margin-right:' + rpxSize(8) + ';width:' + rpxSize(45) + ';height:' + rpxSize(45) + ';line-height:' + rpxSize(45)"
          >
            <!-- 用户头像 -->
            <view class="avatar-all">
              <view
                class="tn-shadow-blur"
                :style="'border-radius:' + rpxSize(100) + ';width:' + rpxSize(45) + ';height:' + rpxSize(45) + ';background-size: cover;background-image: url(' + userAvatar + ')'"
              />
            </view>
          </view>
          <view class="tn-text-lg tn-padding-right-xs tn-text-bold">
            想说点什么?
          </view>
        </view>
        <view class="justify-content-item tn-text-df tn-color-grey">
          <text class="tn-padding-xs">
            {{ commentContent.length }}/500
          </text>
          <text class="tn-icon-keyboard-circle" />
        </view>
      </view>
      <view
        class="tn-margin tn-bg-gray--light tn-padding"
        style="border-radius: 10rpx;"
      >
        <textarea
          v-model="commentContent"
          maxlength="500"
          placeholder="说点什么?, 万一火了..."
          placeholder-style="color:#AAAAAA"
        />
      </view>
      <!-- 提交按钮 -->
      <view
        class="tn-padding-sm"
        style="display: flex;justify-content: space-between;"
      >
        <tn-button
          shape="round"
          background-color="tn-cool-bg-color-15--reverse"
          width="100%"
          shadow
          @click="popupshow = false"
        >
          <text
            class="tn-color-white"
            hover-class="tn-hover"
            :hover-stay-time="150"
          >
            取消
          </text>
        </tn-button>
        <tn-button
          shape="round"
          background-color="tn-cool-bg-color-9"
          width="100%"
          shadow
          :disabled="!commentContent.trim() || submittingComment"
          @click="submitComment"
        >
          <text
            class="tn-color-white"
            hover-class="tn-hover"
            :hover-stay-time="150"
          >
            {{ submittingComment ? '发送中...' : '发送' }}
          </text>
        </tn-button>
      </view>
    </tn-popup>
  </view>
</template>

<script>
	import { themeState } from '@/util/themeStore.js'
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	
	export default {
		name: 'TemplateNews',
		components: {
	},
		mixins: [template_page_mixin],
		onReachBottom() {
			// 页面滚动到底部时自动触发加载更多评论
			this.onCommentLoadMore();
		},
		onPullDownRefresh() {
			// 下拉刷新时重新加载内容		this.onRefresh();
		},
		data() {
			return {
				popupshow: false,
				commentId: 0,
				liking: false, 
				groupAvatarList: [],
				groupList: [],
				searchWhere: { // 文章查询条件
					id: '',
					type: 2,
				},
				relArticleContent: [], // 相关文章列表
				articleContent: {},
				commentContent: '',
				commentList: [],
				loadingComments: false,
				submittingComment: false,
				collecting: false, // 用于收藏操作的节流控制				
				userAvatar: '/static/userinfo_avatar.png', // 默认头像
				showBackToTop: false,
				hasMoreComments: true,
				refreshingComments: false,
				
				// 返回顶部按钮配置
				backToTopBtnList: [
					{
						icon: 'totop-fill',
						iconSize: 60,
						bgColor: themeState.mainColor || '#42B476',
						textColor: '#FFF',
						text: ''
					}
				],
				
				// 添加loadingContent状态变量				
				loadingContent: false,
				
				// LoadMore组件的文本配置				
				loadText: {
					loadmore: '点击加载更多',
					loading: '正在加载中..',
					nomore: '没有更多评论了'
				},
				page_no: 1,
				page_size: 20,
			}
		},
		computed: {
			computedMainColor() {
				// 避免每次渲染都访问全局数据
				return themeState.mainColor || '#42B476';
			}
		},
		onLoad(params) {
			this.searchWhere.id = params.id || ''
			this.searchWhere.type = params.type || 2
			// 获取用户信息
			this.userAvatar = uni.getStorageSync("avatar") || '/static/userinfo_avatar.png'
			this.fetchContent()
		},
		onPageScroll(e) {
			// 监听页面滚动，控制返回顶部按钮显示			
			this.showBackToTop = e.scrollTop > 300;
		},
		methods: {
			// 返回顶部
			backToTop() {
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 300
				});
			},
			
			// 计算子评论高度（用于 ReadMore 组件）
			calculateChildrenHeight(children) {
				// 每个子评论项的预估高度：大约 120rpx
				// 包括：padding(tn-padding-sm) + 内容 + margin + 点赞区域
				const itemHeight = 120; // rpx
				return children.length * itemHeight;
			},
			// 处理悬浮按钮点击事件
			handleFabBtnClick(data) {
				// 点击返回顶部按钮
				if (data && data.index === 0) {
					this.backToTop();
				}
			},
			
			// 刷新页面
			// 修改 onRefresh 方法
			onRefresh() {
			  // 不在这里立即停止下拉刷新，而是在数据加载完成后停止
			  this.fetchContent(true); // 增加参数表示是通过下拉刷新触发			
			  },
			
			// 修改 fetchContent 方法
			fetchContent(isPullRefresh = false) {
			  // 添加加载状态节流控制			  
			  if (this.loadingContent) {
			    return;
			  }
			  
			  this.loadingContent = true;
			  
			  if (!isPullRefresh) {
			    uni.showLoading({
			      title: "努力加载中...",
			      icon: "none"
			    })
			  }
			  
			  this.$api.apiArticleContent(this.searchWhere).then(res => {
			    if (res.code === 1) {
			      this.articleContent = res.data
			      // 文章加载成功后获取评论列表，下拉刷新时传入true重置评论
			      this.getCommentList(isPullRefresh)
			      return
			    }
			    this.$func.showToast(res.msg || '获取文章内容失败')
			  }).catch(error => {
			    console.error('获取文章内容失败:', error)
			    this.$func.showToast('网络请求失败，请稍后重试')
			  }).finally(() => {
			    if (!isPullRefresh) {
			      uni.hideLoading()
			    }
			    // 在请求完成后停止下拉刷新动画
			    if (isPullRefresh) {
			      uni.stopPullDownRefresh();
			    }
			    this.loadingContent = false;
			  })
			},
			
			// 评论加载更多
			onCommentLoadMore() {
			  if (!this.loadingComments && this.hasMoreComments) {
			    // 立即设置加载状态，防止快速连续触发			    
				this.loadingComments = true;
			    this.getCommentList();
			  }
			},
			
			// 获取评论列表
			getCommentList(refresh = false) {
			  
			  // 双重检查加载状态			  
			  if (!refresh && this.loadingComments) {
			    return;
			  }
			  
			  // 如果没有更多数据且不是刷新，则不再请求			  
			  if (!this.hasMoreComments && !refresh) {
			    return;
			  }
			  
			  // 刷新时重置分页			  
			  if (refresh) {
			    this.hasMoreComments = true;
			    this.refreshingComments = true;
			  } else if (!this.loadingComments) {
			    // 非刷新模式且未设置加载状态时才设置			   
				 this.loadingComments = true;
			  }

			  
			  this.$api.apiCommonCommentList({
			    qid: this.searchWhere.id,
			    type: this.searchWhere.type,
			    page_no: this.page_no++,
			    page_size: this.page_size,
			  }).then(res => {
			    if (res.code === 1) {
			      const newComments = res.data.lists || [];
			      
			      // 刷新时替换数据，加载更多时追加数据			      
				  if (refresh) {
			        this.commentList = newComments;
			      } else {
			        this.commentList = [...this.commentList, ...newComments];
			      }
			      
			      // 判断是否还有更多数据
			      this.hasMoreComments = newComments.length === this.pageSize;
			      

			    } else {
			      if (refresh) {
			        this.commentList = [];
			      }
			      this.$func.showToast(res.msg || '获取评论列表失败');
			    }
			  }).catch(error => {
			    if (refresh) {
			      this.commentList = [];
			    }
			    if (!this.$func.isRequestError(error)) {
			      this.$func.showToast('网络请求失败，请稍后重试');
			    }
			  }).finally(() => {
			    this.loadingComments = false;
			    this.refreshingComments = false;
			  })
			},
			
			// 评论刷新
			onCommentRefresh() {
				this.getCommentList(true)
			},
			
			// 返回上一页			
			goBack() {
				uni.navigateBack()
			},
			
			// 跳转
			tl(url) {
				this.$func.navigatorTo(url)
			},
			
			// 订阅消息（走统一 handleSubscribeMessage 入口）
			subscribe() {
				if (this.$func.currentPlatform() !== 'wechat_mini') {
					this.$func.showToast('订阅支持微信小程序')
					return
				}
				const templates = this.$store.state.vuex_subscribe_templates || [];
				const tmplIds = templates.slice(0, 3).map(item => item.template_id).filter(Boolean);
				const templateData = {
					thing1: { value: this.articleContent.title || '' },
					thing2: { value: '文章有更新会通知您' },
					time3: { value: this.$func.timeFormat(Date.now(), 'Y-m-d H:i') }
				};
				this.$func.handleSubscribeMessage({
					tmplIds,
					apiCall: this.$api.apiSubscribe,
					apiParams: {
						type: 'news_update',
						related_id: this.searchWhere.id || 0,
						subscribe_status: 1,
					},
					templateData,
				});
			},
			// 收藏/取消收藏
			handleCollection() {
				if (this.articleContent.collect === false) {
					this.$api.apiArticleAddCollect({
						id: this.searchWhere.id,
					}).then(res => {
						this.$func.showToast(res.msg)
						if (res.code === 1) {
							this.articleContent.collect = true
							this.$func.showToast('收藏成功')
						}
					})
				} else if (this.articleContent.collect === true) {
					this.$api.apiArticleCancelCollect({
						id: this.searchWhere.id,
					}).then(res => {
						this.$func.showToast(res.msg)
						if (res.code === 1) {
							this.articleContent.collect = false
							this.$func.showToast('取消收藏成功')
						}
					})
				}

			},
			
			// 点赞/取消点赞
			handleLike(commentId, qid, index) {
			  
			  try {
			    // 首先检查参数是否有效			    
				if (!qid) {
			      console.error('点赞参数无效:', {commentId, qid});
			      this.$func.showToast('参数错误');
			      return;
			    }
			    
			    // 判断是文章点赞还是评论点赞			    
				if (!commentId) {
			      // 文章点赞逻辑
			      if (this.articleContent && this.articleContent.like === false) {
			        this.$api.apiCommonAddLike({
			          type: this.searchWhere.type,
			          qid: qid,
			        }).then(res => {
			          if (res.code === 1) {
			            this.articleContent.like = true
			            this.$func.showToast('点赞成功')
			          } else {
			            this.$func.showToast(res.msg)
			          }
			        })
			      } else if (this.articleContent && this.articleContent.like === true) {
			        this.$api.apiCommonCancelLike({
			          type: this.searchWhere.type,
			          qid: qid,
			        }).then(res => {
			          if (res.code === 1) {
			            this.articleContent.like = false
			            this.$func.showToast('取消点赞成功')
			          } else {
			            this.$func.showToast(res.msg)
			          }
			        })
			      }
			    } else {
			      // 评论点赞逻辑
			      // 先检查commentList是否存在且有效			      
				  if (!this.commentList || !Array.isArray(this.commentList)) {
			        console.error('评论列表数据无效');
			        this.$func.showToast('数据加载中，请稍后重试');
			        return;
			      }
			      
			      // 判断是否是子评论
			      const isChildComment = typeof index === 'object' && index.parentIndex !== undefined;
			      
			      // 找到要更新的评论
			      let targetComment = null;
			      let parentComment = null;
			      
			      // 检查index是否为undefined
			      if (index === undefined) {
			        console.error('评论索引未提供', {commentId, qid});
			        this.$func.showToast('操作失败，请刷新页面重试');
			        return;
			      }
			      
			      // 尝试获取目标评论
			      if (isChildComment) {
			        // 检查父评论和子评论索引是否有效
			        if (typeof index.parentIndex === 'number' && 
			            index.parentIndex >= 0 && 
			            index.parentIndex < this.commentList.length) {
			          parentComment = this.commentList[index.parentIndex];
			          // 确保父评论存在children数组
			          if (parentComment && 
			              Array.isArray(parentComment.children) && 
			              typeof index.childIndex === 'number' && 
			              index.childIndex >= 0 && 
			              index.childIndex < parentComment.children.length) {
			            targetComment = parentComment.children[index.childIndex];
			          }
			        }
			      } else {
			        // 为主评论添加索引有效性检查			        
					if (typeof index === 'number' && index >= 0 && index < this.commentList.length) {
			          targetComment = this.commentList[index];
			        }
			      }
			      
			      // 在访问user_like前检查targetComment是否存在
			      if (!targetComment) {
			        console.error('未找到目标评论', {isChildComment, index, commentId});
			        this.$func.showToast('评论数据不存在或已更新，请刷新页面重试');
			        return;
			      }
			      
			      
			      // 执行点赞或取消点赞操作			      
				  if (targetComment.user_like === false) {
			        this.$api.apiCommonAddLike({
			          comment_id: commentId,
			          type: this.searchWhere.type,
			          qid: qid,
			        }).then(res => {
			          try {
			            if (res.code === 1) {
			              // 更新评论的点赞状态，增加安全检查			              
						  if (isChildComment && parentComment) {
			                if (parentComment.children && parentComment.children[index.childIndex]) {
			                  this.$set(parentComment.children[index.childIndex], 'user_like', true);
			                  this.$set(parentComment.children[index.childIndex], 'likes', (parentComment.children[index.childIndex].likes || 0) + 1);
			                }
			              } else if (typeof index === 'number' && index < this.commentList.length) {
			                this.$set(this.commentList[index], 'user_like', true);
			                this.$set(this.commentList[index], 'likes', (this.commentList[index].likes || 0) + 1);
			              }
			              this.$func.showToast('点赞成功')
			            } else {
			              this.$func.showToast(res.msg)
			            }
			          } catch (error) {
			            console.error('更新点赞状态失败:', error);
			          }
			        })
			      } else {
			        this.$api.apiCommonCancelLike({
			          comment_id: commentId,
			          type: this.searchWhere.type,
			          qid: qid,
			        }).then(res => {
			          try {
			            if (res.code === 1) {
			              // 更新评论的点赞状态，增加安全检查			              
						  if (isChildComment && parentComment) {
			                if (parentComment.children && parentComment.children[index.childIndex]) {
			                  this.$set(parentComment.children[index.childIndex], 'user_like', false);
			                  this.$set(parentComment.children[index.childIndex], 'likes', Math.max(0, (parentComment.children[index.childIndex].likes || 0) - 1));
			                }
			              } else if (typeof index === 'number' && index < this.commentList.length) {
			                this.$set(this.commentList[index], 'user_like', false);
			                this.$set(this.commentList[index], 'likes', Math.max(0, (this.commentList[index].likes || 0) - 1));
			              }
			              this.$func.showToast('取消点赞成功')
			            } else {
			              this.$func.showToast(res.msg)
			            }
			          } catch (error) {
			            console.error('更新取消点赞状态失败:', error);
			          }
			        })
			      }
			    }
			  } catch (error) {
			    console.error('点赞操作发生异常:', error);
			    if (!this.$func.isRequestError(error)) {
			      this.$func.showToast('操作失败，请重试');
			    }
			  }
			},
			openExternalLink() {
        // 外部链接，使用微信官方提供的API打开公众号文章
					wx.openOfficialAccountArticle({
						url: this.articleContent.external_link,
						fail: function(err) {
							console.error('打开外部链接失败', err)
							// 失败时可以给出提示
							uni.showToast({
								title: '打开链接失败',
								icon: 'none'
							})
						}
					})
			},
			// 打开评论弹窗
			openCommentPopup(commentId) {
				//判断是否登录
				this.$api.apiUserInfo().then(res => {
					if (res.code === 1) {
						this.userInfo = res.data
						this.commentId = commentId;
						this.popupshow = true;
						return
					}
					this.$func.showToast(res.msg)
				})
			},
			
			// 提交评论
			submitComment() {
				if(!this.commentContent) {
					this.$func.showToast('请输入评论内容')
					return
				}
				if(this.commentContent.length > 250) {
					this.$func.showToast('评论内容不能超过250字符')
					return
				}
				this.$api.apiCommonAddComment({
					qid: this.searchWhere.id,
					pid: this.commentId,
					type: this.searchWhere.type,
					content: this.commentContent
				}).then(res => {
					if (res.code === 1) {
						this.$func.showToast('评论成功')
						this.commentContent = ''
						this.popupshow = false
						this.getCommentList(true)
						return
					}
					this.$func.showToast(res.msg)
				}).catch(error => {
					console.error('提交评论失败:', error);
					this.$func.showToast('网络请求失败，请稍后重试');
				})
			}
		},
		
		// 分享配置
		onShareAppMessage() {
			return {
				title: this.articleContent.title || '精彩内容分享',
				desc: this.articleContent.abstract || '',
				path: '/subpages/news/content?id=' + this.searchWhere.id,
				imageUrl: this.articleContent.image || ''
			}
		},
		
		onShareTimeline() {
			return {
				title: this.articleContent.title || '精彩内容分享',
				desc: this.articleContent.abstract || '',
				path: '/subpages/news/content?id=' + this.searchWhere.id,
				imageUrl: this.articleContent.image || ''
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

	.template-news {
		background-color: #fff;
	}

		// 底部操作按钮开始	
	.bottom-menu {
		width: 25%;

		&--icon {
			font-size: 34rpx;
		}

		&--text {
			font-size: 20rpx;
		}
	}

	// 底部操作按钮结束
	/* 标题 start */
	.nav_title {
		-webkit-background-clip: text;

		&--wrap {
			position: relative;
			display: flex;
			font-size: 30rpx;
			align-items: center;
			background-image: url('data:image/png;base64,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');
			background-size: cover;
		}
	}
	/* 标题 end */
	/* 评论项样式*/
	.comment-item {
		position: relative;
		padding-bottom: 20rpx;
		&:not(:last-child) {
			border-bottom: 1px solid #f0f0f0;
		}
	}

  /* 外部链接按钮容器样式 */
  .external-link-container {
    display: flex;
    justify-content: center;
    margin: 40rpx 0;
    padding: 20rpx;
  }

  /* 点赞按钮样式优化 */
  .comment-like-btn {
    cursor: pointer;
    transition: all 0.3s ease;
    
    &.hover-class {
      opacity: 0.7; // 添加点击效果
      transform: scale(0.95);
    }
  }
  
  /* 确保点赞按钮在最上层 */
  .justify-content-item {
    position: relative;
  }
  
  /* 点赞用户列表样式 */
  .like-users-container {
    background-color: #f8f8f8;
    padding: 15rpx 20rpx;
    border-radius: 8rpx;
    line-height: 1.6;
  }
</style>

