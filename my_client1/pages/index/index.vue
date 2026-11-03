<template>
  <!-- 页面根容器：Vue2 要求单一根节点，内含背景层 + 内容层 -->
  <view class="page-root" :style="themeVars">
    <!-- 背景层：fixed 全屏，独立于内容层 -->
    <view class="bg-contaniner" :class="bgContaninerClass" :style="decoPageBg"></view>

    <view class="template-screen tn-safe-area-inset-bottom" :style="pageRootStyle">
    <!-- 骨架屏：微信官方骨架屏风格（sk-* 灰块占位 + 微光动画），布局对齐首屏真实结构 -->
    <view v-if="pageLoading" class="sk-container">
      <!-- 顶部导航栏 -->
      <view v-if="!vuex_is_pc" class="sk-navbar" :style="{ paddingTop: (vuex_custom_bar_height || 0) + 'px' }">
        <view class="sk-navbar__inner">
          <view class="sk-navbar__avatar sk-pseudo sk-pseudo-circle"></view>
          <view class="sk-navbar__search sk-pseudo">
            <view class="sk-navbar__search-icon sk-pseudo sk-pseudo-circle"></view>
            <view class="sk-line sk-navbar__search-text"></view>
          </view>
        </view>
      </view>

      <!-- 轮播图 -->
      <view class="sk-swiper sk-image"></view>

      <!-- 考试科目 + 倒计时 -->
      <view class="sk-exam">
        <view class="sk-exam__left">
          <view class="sk-line sk-exam__title"></view>
          <view class="sk-line sk-exam__select"></view>
        </view>
        <view class="sk-exam__countdown">
          <view class="sk-exam__badge sk-pseudo"></view>
          <view class="sk-line sk-exam__days"></view>
        </view>
      </view>

      <!-- 科目切换 tabs -->
      <view class="sk-tabs">
        <view class="sk-tabs__list">
          <view class="sk-tabs__item sk-pseudo" v-for="n in 4" :key="n"></view>
        </view>
        <view class="sk-tabs__more sk-pseudo sk-pseudo-circle"></view>
      </view>

      <!-- 数据统计 -->
      <view class="sk-stats">
        <view class="sk-stats__item" v-for="n in 3" :key="n">
          <view class="sk-line sk-stats__value"></view>
          <view class="sk-line sk-stats__label"></view>
        </view>
      </view>

      <!-- 中部 banner -->
      <view class="sk-banner sk-image"></view>

      <!-- 功能菜单列表 -->
      <view class="sk-menu">
        <view class="sk-menu__item" v-for="n in 4" :key="n">
          <view class="sk-menu__icon sk-pseudo"></view>
          <view class="sk-menu__text">
            <view class="sk-line sk-menu__title"></view>
            <view class="sk-line sk-menu__desc"></view>
          </view>
          <view class="sk-menu__arrow sk-pseudo sk-pseudo-circle"></view>
        </view>
      </view>

      <!-- 图标宫格 -->
      <view class="sk-grid">
        <view class="sk-grid__cell" v-for="n in 4" :key="n">
          <view class="sk-grid__icon sk-pseudo sk-pseudo-circle"></view>
        </view>
      </view>

      <!-- 底部 tabbar -->
      <view class="sk-tabbar">
        <view class="sk-tabbar__item" v-for="n in 3" :key="n">
          <view class="sk-tabbar__icon sk-pseudo sk-pseudo-circle"></view>
          <view class="sk-line sk-tabbar__label"></view>
        </view>
      </view>
    </view>
    
    <!-- 实际内容：加载完成后显示 -->
    <view v-else>
      <page-b v-if="currentIndex === 1"  ref="pageB" :selectedCategoryUid="selectedCategoryUid"/>
      <page-e v-if="currentIndex === 4"  ref="pageE" :user="userInfoCache"/>
      <view v-if="currentIndex === 0" class="home-content">
    <!-- 顶部自定义导航 -->
    <!-- <tn-nav-bar fixed alpha customBack>
      <view slot="back" class='tn-custom-nav-bar__back'
        @click="goBack">
        <text class='icon tn-icon-left'></text>
        <text class='icon tn-icon-home-capsule-fill'></text>
      </view>
    </tn-nav-bar> -->
 
    <!-- 顶部自定义导航 -->
    <tn-nav-bar
      v-if="!vuex_is_pc"
      fixed
      pc-column
      :is-back="false"
      :bottom-shadow="false"
      :alpha="true"
    >
      <view class="custom-nav tn-flex tn-flex-col-center tn-flex-row-left">
        <!-- 返回按钮 -->
        <view class="custom-nav__back">
          <view
            class="logo-pic tn-shadow-blur"
            :style="'background-image:url('+ (userInfo.avatar || 'data:image/png;base64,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') +')'"
            @click="tl('/subpages/user/set')"
          >
            <view class="logo-image" />
          </view> 
          <!-- <view class="tn-icon-left"></view> -->
        </view>
        <!-- 装修 page-meta 页面标题 -->
        <view v-if="decoPageMeta && ((Number(decoPageMeta.title_type) === 1 && decoPageMeta.title) || (Number(decoPageMeta.title_type) === 2 && decoPageMeta.title_img))" class="custom-nav__title">
          <image v-if="Number(decoPageMeta.title_type) === 2" class="custom-nav__title-img" :src="fullImage(decoPageMeta.title_img)" mode="aspectFit" />
          <text v-else class="custom-nav__title-text" :class="{'custom-nav__title-text--dark': Number(decoPageMeta.text_color) === 2}">{{ decoPageMeta.title }}</text>
        </view>
        <!-- 搜索框 -->
        <view v-if="decoFlags.search" class="custom-nav__search tn-flex tn-flex-col-center tn-flex-row-center"  @click="tl('/pages/index/search')">
          <view class="custom-nav__search__box tn-flex tn-flex-col-center tn-flex-row-left tn-color-gray--dark" :class="'custom-nav__search__box--' + decoVariants.search">
            <view class="custom-nav__search__icon tn-icon-search" />
            <view class="tn-padding-left-xs">
              {{ decoFlags.searchPlaceholder || '好想搜点什么' }}
            </view>
          </view>
        </view>
      </view>
    </tn-nav-bar>
    
   
    <view :style="{paddingTop: (vuex_is_pc ? 0 : vuex_custom_bar_height) + 'px'}"></view>

    <!-- 首屏接口失败：页面内联错误态 + 重试，避免并发失败时连续弹模态打断 -->
    <view v-if="firstScreenError && !pageLoading" class="home-error-tip">
      <text class="tn-icon-warning home-error-tip__icon"></text>
      <text class="home-error-tip__text">部分内容加载失败，请检查网络后重试</text>
      <text class="home-error-tip__retry" @click="retryFirstScreen">重试</text>
    </view>

    <!-- 区块容器不再加 tn-margin-xs：左右/上下间距统一由各区块自身 margin（sectionStyle，默认 5px）控制。
         否则父级 margin(5px) 会与区块 margin_x(5px) 水平叠加成 10px，而垂直方向相邻区块 margin 折叠仍为 5px，导致左右是上下的两倍、间距不统一，也与租户端预览（无此包裹层）不一致 -->
    <view style="padding-top:5px">
    <view v-for="sec in decoRenderSections" :key="sec" class="deco-sec" :style="sectionStyle(sec)">
    <!-- notice：公告栏（图鸟 tn-row-notice 风格，多条轮播） -->
    <template v-if="sec === 'notice'">
    <tn-notice-bar
      v-if="decoNoticeList.length"
      :list="noticeTextList"
      :mode="decoNoticeCfg.mode || 'vertical'"
      :circular="decoNoticeCfg.circular !== false"
      :duration="Number(decoNoticeCfg.duration) || 4000"
      :speed="Number(decoNoticeCfg.speed) || 160"
      :left-icon="decoNoticeCfg.show_left_icon !== false"
      :left-icon-name="decoNoticeCfg.left_icon || 'sound'"
      :right-icon="decoNoticeCfg.show_right_icon !== false"
      :right-icon-name="decoNoticeCfg.right_icon || 'right'"
      :radius="10"
      :background-color="noticeBarBg"
      :font-color="noticeBarFont"
      :right-icon-color="noticeBarArrowColor"
      @click="onNoticeItemClick($event)"
      @clickLeft="onNoticeItemClick($event || decoNoticeList[0])"
      @clickRight="onNoticeItemClick($event || decoNoticeList[0])"
    />
    </template>
    <!-- banner：轮播图（effect3d=false：关闭 3D 两侧留边，避免 banner 图比其它区块多内缩 ~25px 导致左右不对齐，并与租户端扁平预览一致） -->
    <template v-if="sec === 'banner'">
    <view v-if="swiperList.length > 0">
      <tn-swiper
        :list="swiperList"
        :height="bannerRenderHeight"
        :effect3d="false"
        :title="true"
        mode="round"
        @click="onSwiperClick"
      />
    </view> 
    </template>
    <!-- nav：装修导航菜单 -->
    <template v-if="sec === 'nav'">
    <view v-if="decoMenuList.length > 0" class="deco-nav-wrap">
      <!-- 分页模式（style===2 且多页） -->
      <swiper
        v-if="decoNavStyle === 2 && decoNavPages.length > 1"
        class="deco-nav-swiper"
        :style="'height:' + rpxSize(decoNavShowLine * 150)"
        :indicator-dots="true"
        indicator-active-color="#ffffff"
        indicator-color="rgba(255,255,255,0.4)"
        :circular="true"
      >
        <swiper-item v-for="(page, pi) in decoNavPages" :key="pi">
          <view class="deco-nav tn-flex tn-flex-wrap">
            <view
              v-for="(item, index) in page"
              :key="index"
              :class="['deco-nav__item', decoVariants.nav === 'card' ? 'deco-nav__item--card' : '']"
              :style="decoNavColStyle"
              @click="onBannerClick(item)"
            >
              <image class="deco-nav__img" :src="item.image" mode="aspectFit" />
              <view v-if="decoVariants.nav !== 'icon'" class="deco-nav__title">{{ item.title }}</view>
            </view>
          </view>
        </swiper-item>
      </swiper>
      <!-- 固定/单页模式 -->
      <view v-else class="deco-nav tn-flex tn-flex-wrap">
        <view
          v-for="(item, index) in decoMenuList"
          :key="index"
          :class="['deco-nav__item', decoVariants.nav === 'card' ? 'deco-nav__item--card' : '']"
          :style="decoNavColStyle"
          @click="onBannerClick(item)"
        >
          <image class="deco-nav__img" :src="item.image" mode="aspectFit" />
          <view v-if="decoVariants.nav !== 'icon'" class="deco-nav__title">{{ item.title }}</view>
        </view>
      </view>
    </view> 
    </template>
    <!-- exam-card：考试选择和考试倒计时 -->
    <template v-if="sec === 'exam-card'">
    <view class="exam-section" :class="{ 'exam-section--card': decoVariants.examCard === 'card' }">
      <view class="exam-container tn-flex tn-flex-row-between tn-flex-col-center">
        <!-- 考试标题和选择 -->
        <view class="exam-title-section tn-flex tn-flex-row-center tn-flex-col-bottom">
          <view class="exam-title">
            {{ websiteShop_name }}
          </view>
          <view class="tn-flex tn-flex-row-center">
            <view 
              class="exam-select-text tn-flex tn-flex-row-center tn-flex-col-center" 
              @click="openBusinessPage"
            >
              <text>{{ (selectedCategory && selectedCategoryUid) ? selectedCategory : (selectedExam ? selectedExam.text : '请选择考试科目') }}</text>
              <text class="tn-icon-sequence tn-margin-left-xs" style="display: flex; align-items: center;" />
            </view>
          </view>
        </view>
        <!-- 考试倒计时 -->
        <view v-if="decoFlags.examCard.showCountdown" class="exam-countdown tn-flex tn-flex-row-center tn-flex-col-center" :style="{ border: rpxSize(1) + ' solid ' + examBadgeBg }" @click="navigateToCountdownDetail">
          <view class="countdown-label tn-text-xs tn-border-radius-sm">
            距离考试
          </view>
          <view class="countdown-days tn-text-xl tn-font-bold" :style="{ backgroundColor: examBadgeBg, color: examBadgeFont }">
            {{ countdownDays }}天
          </view>
        </view>
      </view>
    </view>



    </template>
    <!-- subject-tabs：科目切换 -->
    <template v-if="sec === 'subject-tabs'">
    <subject-tabs-manager
      :scroll-list="scrollList"
      :current="current"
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
      :category-tree="categoryList"
      @tab-change="tabChange"
      @manager-click="showSubjectPopup = true"
      @close="showSubjectPopup = false"
      @save="handleSubjectSave"
      @add="handleSubjectAdd"
      @remove="handleSubjectRemove"
    />

    	</template>
    	    <!-- stats：数据统计区域 -->
    	    <template v-if="sec === 'stats'">
    <view class="stats-section">
      <!-- 奖杯图标：点击弹出压屏窗 -->
      <view 
        v-if="decoFlags.stats.showPrize"
                class="stats-prize-icon"
        @click="showLandscape = true"
      >
        <text class="tn-icon-gift tn-margin-left-xs" :style="{ backgroundColor: statsIconBg, color: subBtnColor, fontSize: rpxSize(36), display: 'flex', alignItems: 'center', borderRadius: '25%' }"></text>
      </view>
      
      <view class="stats-grid" :class="{ 'stats-grid--gradient': decoVariants.stats === 'gradient' }">
        <!-- 我的作答题目 -->
        <view class="stat-item" hover-class="stat-item-hover">
          <view class="stat-value primary" :style="{ color: decoVariants.stats === 'gradient' ? '#FFFFFF' : statsValueColor }">
            {{ overallStats.total_answers }}/{{ overallStats.total_questions }}
          </view>
          <view class="stat-label">
            作答/总题
          </view>
        </view>

        <!-- 我的错题 -->
        <view class="stat-item" hover-class="stat-item-hover">
          <view class="stat-value error">
           {{ overallStats.eliminated_errors }}/{{ overallStats.total_errors }}
          </view>
          <view class="stat-label">
            消灭/错题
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

    </template>
    <!-- middle-banner：首页中间广告 -->
    <template v-if="sec === 'middle-banner'">
    <view 
      v-if="middleBanner" 
      class="tn-flex tn-flex-wrap"
      >
      <view
        class="tn-flex-1"
        style="width: 100%;"
        @click.stop="onBannerClick(middleBanner)">
        <view v-if="middleBanner.image" class="image-piccapsule tn-shadow-blur" :style="'background-image:url('+ middleBanner.image + ');'">
           <view class="image-capsule">
           </view>
        </view> 
      </view>
    </view>
    </template>
    <!-- menu-list：功能菜单列表 -->
    <template v-if="sec === 'menu-list'">

      <!-- 功能菜单列表 -->
      <view class="tn-flex tn-flex-wrap tn-flex-col-center tn-flex-row-between" :style="{ gap: decoMenuListGap + 'px' }">
      <block
        v-for="(item, index) in finalMenuTopList"
        :key="index"
      >
        <view class="tn-info__item tn-flex tn-flex-direction-row tn-flex-col-center tn-flex-row-between job-shadow" :class="{ 'tn-info__item--full': decoVariants.menuList === 'list', 'tn-info__item--gradient': decoVariants.menuList === 'gradient' }" :style="{ ...(decoVariants.menuList === 'gradient' ? { background: cardGradients[index % cardGradients.length] } : { backgroundColor: '#ffffff' }), width: menuColWidth, margin: '0' }"  
        @click.stop="onBannerClick(item)">
          <view class="tn-info__item__left tn-flex tn-flex-direction-row tn-flex-col-center tn-flex-row-left">
            <view
              class="tn-info__item__left--icon tn-flex tn-flex-col-center tn-flex-row-center tn-color-white"
              :style="{ backgroundColor: decoVariants.menuList === 'gradient' ? 'rgba(255,255,255,0.28)' : (item.iconColor || mainColor) }"
            >
              <text :class="[`tn-icon-${item.icon}`]" />
            </view>
            <view class="tn-info__item__left__content">
              <view class="tn-info__item__left__content--title">
                {{ item.title }}
              </view>
              <view class="tn-info__item__left__content--data tn-padding-top-xs">
                {{ item.desc }}
              </view>
            </view>
          </view>
          <view class="tn-info__item__right">
            <view class="tn-info__item__right--icon">
              <view class="tn-icon-right" />
            </view>
          </view>
        </view>
      </block>
    </view>
    
    </template>
        <!-- middle-image：首页中间图片菜单 -->
        <template v-if="sec === 'middle-image'">
      <view  class="tn-flex tn-flex-wrap tn-padding-top-xs tn-padding-bottom-xs job-shadow" style="background-color: #ffffff;">
        <block v-if="finalMiddleImageList && finalMiddleImageList.length >= 3">
        <view 
            class="tn-flex-2"  
            @click.stop="onBannerClick(finalMiddleImageList[0])"
         >
          <view class="image-pic tn-margin-right tn-shadow-blur" :style="'background-image:url('+ finalMiddleImageList[0].image + ');'">
            <view class="image-tuniao1">
            </view>
          </view> 
        </view>
        <view class="tn-flex-1" @click.stop="onBannerClick(finalMiddleImageList[1])">
          <view class="image-pic tn-shadow-blur" :style="'background-image:url('+ finalMiddleImageList[1].image + ');'">
            <view class="image-tuniao2">
            </view>
          </view> 
          <view class="tn-flex-1" @click.stop="onBannerClick(finalMiddleImageList[2])">
          <view class="image-pic tn-margin-top-sm tn-shadow-blur" :style="'background-image:url('+ finalMiddleImageList[2].image + ');'">
            <view class="image-tuniao3">
            </view>
          </view> 
          </view>
        </view>
        </block>
      </view>
    
    </template>
    <!-- grid-menu：图标宫格菜单（tuniao-ui tn-grid 组件） -->
    <template v-if="sec === 'grid-menu'">
    <view class="grid-menu__wrap job-shadow" style="background-color: #ffffff;">
      <tn-grid :col="gridMenuCol" align="center" hover-class="none">
        <block
          v-for="(item, index) in finalMenuList"
          :key="index"
        >
          <tn-grid-item :style="{ width: gridColWidth }">
            <view class="grid-menu__item" @tap.stop="onBannerClick(item)">
              <view class="icon16__item--icon tn-flex tn-flex-row-center tn-flex-col-center">
                <view
                  v-if="decoVariants.gridMenu === 'circle' || decoVariants.gridMenu === 'square'"
                  class="grid-menu__block-icon tn-flex tn-flex-row-center tn-flex-col-center tn-color-white"
                  :class="[
                    'tn-icon-' + item.icon,
                    decoVariants.gridMenu === 'square' ? 'grid-menu__block-icon--square' : ''
                  ]"
                  :style="{ background: cardGradients[index % cardGradients.length] }"
                />
                <view
                  v-else
                  class="tn-cool-color-icon16"
                  :class="[$tn.color.getRandomCoolBgClass(index) + ' tn-icon-' + item.icon]"
                />
              </view>
              <view class="tn-color-black tn-text-md tn-text-center grid-menu__title">
                {{ item.title }}
              </view>
            </view>
          </tn-grid-item>
        </block>
      </tn-grid>
    </view>
    </template>
    <!-- news：最新资讯（文章接口实时数据，无文章时整块隐藏） -->
    <template v-if="sec === 'news'">
    <view v-if="newsList.length" class="news-section">
      <view class="news-section__head">
        <view class="news-section__bar" :style="{ backgroundColor: mainColor }" />
        <view class="news-section__title">{{ newsTitle }}</view>
        <view v-if="newsShowMore" class="news-section__more" @click="tl('/subpages/news/articleList')">
          更多 <text class="tn-icon-right" style="font-size: 22rpx;" />
        </view>
      </view>
      <view
        v-for="(item, index) in newsList"
        :key="index"
        class="news-card job-shadow"
        hover-class="news-card--hover"
        :hover-stay-time="150"
        @click="tl('/subpages/news/content?id=' + item.id)"
      >
        <view class="news-card__main">
          <view class="news-card__title">{{ item.title }}</view>
          <view class="news-card__desc">{{ item.desc }}</view>
          <view class="news-card__meta">
            <text v-if="item.author">{{ item.author }}</text>
            <text class="tn-icon-like-lack news-card__meta-icon" />
            <text>{{ item.click || 0 }}</text>
          </view>
        </view>
        <image
          v-if="item.image && decoVariants.news !== 'list'"
          class="news-card__img"
          :src="item.image"
          mode="aspectFill"
        />
      </view>
    </view>
    </template>
    <!-- blank：空白块（高度+背景色占位间距） -->
    <template v-if="sec === 'blank'">
    <view
      v-if="decoBlank"
      class="deco-blank"
      :style="{ height: (decoBlank.height || 0) + 'px', backgroundColor: decoBlank.bg_color || 'transparent' }"
    ></view>
    </template>
    <!-- ad：流量主广告（微信 <ad> 组件按广告位ID渲染；仅小程序端，激励/插屏等非内联类型不占位） -->
    <template v-if="sec === 'ad'">
    <!-- #ifdef MP-WEIXIN -->
    <view v-if="decoAd && decoAd.ad_unit_id" class="deco-ad">
      <ad
        :unit-id="decoAd.ad_unit_id"
        :ad-type="decoAd.ad_type === 'video' ? 'video' : 'banner'"
        ad-intervals="30"
        ad-theme="white"
      ></ad>
    </view>
    <!-- #endif -->
    </template>
    </view>
    </view>

    <!-- 公告详情弹窗（tn-modal 标准模式，title/content/button + 装修配置的颜色/文本） -->
    <tn-modal
      v-model="showNoticeModal"
      :title="noticeModalTitle"
      :content="noticeModalContent"
      :button="noticeModalButtons"
      :radius="16"
      width="80%"
      :maskCloseable="true"
      @click="onNoticeModalBtn"
    />
  
  <!-- 🎨 第一步：一级科目选择弹窗 -->
  <tn-popup v-model="showCategoryList" mode="bottom" :closeBtn="false" :closeOnClickOverlay="hasSelectedExamType" :closeOnPressEscape="hasSelectedExamType">
      <!-- 📋 白色导航栏 -->
      <view class="popup-header">
        <!-- ⬅️ 返回按钮（灰色箭头） -->
        <view class="popup-header__back" @click="closeCategoryList">
          <text class="tn-icon-left popup-header__icon"></text>
        </view>
        <!-- 📝 标题 -->
        <text class="popup-header__title">选择考试类型</text>
        <!-- 占位，保持标题居中 -->
        <view class="popup-header__placeholder"></view>
      </view>
      <!-- 📱 内容区域（弹层已盖在自绘 tabbar 之上，无需再让位） -->
      <view class="popup-body">
        <!-- 🔍 搜索条 -->
        <view class="search-wrap">
          <view class="exam-search">
            <text class="tn-icon-search exam-search__icon" @click="onExamSearchConfirm"></text>
            <input
              class="exam-search__input"
              type="text"
              v-model="examSearchKey"
              placeholder="搜索考试名称"
              placeholder-class="exam-search__placeholder"
              confirm-type="search"
              @input="onExamSearchInput"
              @confirm="onExamSearchConfirm"
            />
          </view>
        </view>

        <!-- 💡 当前选择提示 -->
        <view v-if="hasSelectedExamType && selectedCategory" class="current-exam-tip">
          <text class="current-exam-tip__emoji">💡</text>
          <text class="current-exam-tip__label">当前选择：</text>
          <text class="current-exam-tip__name">{{ selectedCategory }}</text>
        </view>

        <scroll-view scroll-y class="popup-scroll" :style="categoryScrollHeight ? 'height: ' + categoryScrollHeight + 'px' : ''">
          <view class="popup-scroll__inner">
            <!-- ⏳ 加载中状态 -->
            <view v-if="loading" class="loading-container" style="padding-top: 60rpx;">
              <tn-loading type="cycle" color="#999" />
            </view>

            <!-- 🏷️ 考试类型列表（图鸟风格：分组标题 + 渐变emoji图标卡片） -->
            <view v-if="!loading && filteredCategoryList.length > 0" class="exam-list">
              <view v-for="(group, gIndex) in filteredCategoryGroups" :key="gIndex">
                <view class="exam-group-title">{{ group.category }}</view>
                <view
                  v-for="(item, index) in group.items"
                  :key="index"
                  class="exam-item"
                  hover-class="exam-item-hover"
                  @click="selectLevelOne(item, index)"
                >
                  <view class="exam-item__icon" :style="{ background: item.iconBg }">
                    <text class="exam-item__icon-text">{{ item.icon }}</text>
                  </view>
                  <view class="exam-item__info">
                    <view class="exam-item__name-row">
                      <text class="exam-item__name">{{ item.label || '未命名' }}</text>
                      <text v-if="item.is_recommend" class="exam-item__hot">HOT</text>
                      <text v-if="item.isCurrent" class="exam-item__current">当前</text>
                    </view>
                    <text class="exam-item__sub">{{ item.sub }}</text>
                  </view>
                  <text class="tn-icon-right exam-item__arrow"></text>
                </view>
              </view>
            </view>

            <!-- 🔍 搜索无结果 -->
            <view v-if="!loading && !error && categoryList.length > 0 && filteredCategoryList.length === 0" class="exam-empty-search">
              <text class="tn-icon-search exam-empty-search__icon"></text>
              <text class="exam-empty-search__text">未找到“{{ examSearchKey }}”相关考试</text>
            </view>

            <!-- 📭 空状态 -->
            <view v-if="!loading && !error && categoryList.length === 0" class="empty-container" style="padding-top: 60rpx;">
              <tn-empty mode="list" text="暂无考试科目" text-size="28" />
            </view>

            <!-- ❌ 加载失败 -->
            <view v-if="!loading && error && categoryList.length === 0" class="empty-container" style="padding-top: 60rpx;">
              <tn-empty mode="network" text="加载失败" text-size="28" />
              <view class="retry-button tn-button tn-button--primary tn-button--small" @click="fetchCategory">
                重试
              </view>
            </view>
          </view>
        </scroll-view>
      </view>
  </tn-popup>
  <!-- 🎨 第一步弹窗结束 -->
    <view class="tn-padding-xl"></view>
    <view class="tn-padding-xl"></view>
</view>
    <!-- 底部tabbar start-->
    <!-- 装修态：后台“底部导航”驱动；主页 tab 保留凸起大圆；配置无效时回退下方硬编码 -->
    <view v-if="decoTabbar" class="tabbar footerfixed">
      <view
        class="action"
        v-for="(item, index) in decoTabbar.list"
        :key="index"
        @click="onDecoTabClick(item)"
      >
        <!-- 图标突出项（后台「底部导航」开启“图标突出”）：复用 .bar-circle 凸起大圆样式，圆内换成装修图 -->
        <template v-if="item.is_prominent">
          <view
            class="bar-circle tn-shadow-blur"
            :style="{ background: decoTabActiveColor, color: mainBtnColor, boxShadow: '0 0 ' + rpxSize(20) + ' 0 ' + decoCircleGlow(decoTabActiveColor) }"
          >
            <image v-if="decoIconIsImage(item)" :src="decoIconValue(item)" />
            <view v-else-if="decoIconClass(item)" :class="decoIconClass(item)" />
            <view v-else :class="isDecoTabActive(item) ? 'tn-icon-reload-home-fill' : 'tn-icon-reload-home'" />
          </view>
        </template>
        <view v-else class="bar-icon">
          <image v-if="decoIconIsImage(item)" :src="decoIconValue(item)" />
          <view
            v-else
            :class="decoIconClass(item) || 'tn-icon-home'"
            :style="{ color: isDecoTabActive(item) ? decoTabActiveColor : decoTabInactiveColor, fontSize: rpxSize(50), lineHeight: rpxSize(50) }"
          />
        </view>
        <view :style="{ color: isDecoTabActive(item) ? decoTabActiveColor : decoTabInactiveColor }">
          {{ item.name }}
        </view>
      </view>
    </view>
    <!-- 回退态：原硬编码 3 项 tabbar，零行为变化 -->
    <view v-else class="tabbar footerfixed">
      <view class="action"  @click="menuClick(1)">
        <view class="bar-icon">
          <!-- <view class="tn-icon-level">
          </view> -->
          <image
            class=""
            :src="currentIndex === 1 ? '/static/tabbar/information_tncur.png': '/static/tabbar/information_tn.png'"
          />
        </view>
        <view class="tn-color-gray">
          资源
        </view>
      </view>
      <view class="action"  @click="menuClick(0)">
        <view class="bar-circle tn-shadow-blur tn-cool-bg-color-9">
          <view :class="[currentIndex === 0 ? 'tn-icon-reload-home-fill' : 'tn-icon-reload-home', 'tn-color-white']" />
          <!-- <image class="" src='https://resource.tuniaokj.com/images/tabbar/information_tn.png'></image> -->
        </view>
        <view class="tn-color-gray">做题</view>
      </view>
      <view class="action" @click="menuClick(4)">
        <view class="bar-icon">
          <!-- <view class="tn-icon-signpost tn-color-gray--dark">
          </view> -->
          <image
            class=""
            :src="currentIndex === 4 ? '/static/tabbar/my_tncur.png' : '/static/tabbar/my_tn.png'"
          />
        </view>
        <view class="tn-color-gray">
          我的
        </view>
      </view>
    </view>
      <!-- 底部tabbar end-->
    </view>
    <!-- 实际内容结束 -->
    
    <!-- 压屏窗（装修 popup 优先，图片素材 home_tip 回退） -->
    <tn-landscape 
      v-if="landscapeImage"
      :show="showLandscape" 
      :close-btn="true"
      :close-position="landscapeClosePos"
      @close="showLandscape = false"
    >
      <image 
        :src="landscapeImage" 
        mode="widthFix" 
        style="width: 80vw; border-radius: 10rpx;"
        @click="onLandscapeClick"
      />
    </tn-landscape>
  </view>
    <!-- 微信隐私授权弹窗：首页为启动页，保证全生命周期可响应隐私接口授权 -->
    <!-- #ifdef MP-WEIXIN -->
    <privacy-popup ref="privacyComponent" />
    <!-- #endif -->
  </view>
</template>

<script>
  import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import PageE from '@/pages/page/user.vue'
	import pageB from '@/pages/page/resource.vue'
	import SubjectTabsManager from '@/components/subject-tabs-manager.vue'
	import PrivacyPopup from '@/components/privacy-popup/privacy-popup.vue'
	import { getUserInfo, getUserInfoSync, isUserLoggedIn } from '@/util/userStore.js'
	import ApiCache from '@/util/apiCache.js'
	import { dataCache } from '@/util/performance.js'
	import { themeState } from '@/util/themeStore.js'
	import { decoState } from '@/util/decoStore.js'
	import { parseDecorate, parseDecorateList, orderedSections, sectionFlags, resolveVariant, mapBannerToSwiper, mapNavToMenu, mapSingleBanner, mapMenuList, mapMiddleImage, mapGridMenu, mapNotice, isStockImage, fullImage, navigateDecorate, buildSectionStyle, parseDecorateMeta } from '@/util/decorate.js'
	import { CONTENT_MAX_WIDTH, getWindowWidth } from '@/util/pcScale.js'

	export default {
		name: 'NavFooter',
		components: {
		PageE,
		pageB,
		SubjectTabsManager,
		PrivacyPopup
	},
    mixins: [template_page_mixin],
    data() {
      return {
        // 压屏窗显示状态
        showLandscape: false,
        // 压屏窗本次页面生命周期是否已判定过（避免每次 onShow 都重复弹）
        landscapeChecked: false,
        // 首屏请求失败（走页面内联错误态 + 重试，不弹模态打断）
        firstScreenError: false,
        // 压屏窗配置数据（从后台获取）
        tipList: {},
        // 页面加载状态（首次加载）
        pageLoading: true,
        activeCategory: 0,
        websiteShop_name: getApp().globalData.sysConfig.website.shop_name || '答题平台',
        scrollIntoView: '', // 用于控制scroll-view滚动到指定位置
        categoryList: [],
        // 考试类型搜索关键字
        examSearchKey: '',
        // 数据加载状态
        loading: false,
        // 题库列表加载状态
        loadingQuestionLib: false,
        // 加载错误信息
        error: '',
        // 选中的题库分类名称
        selectedCategory: null,
        // 选中的题库分类ID
        selectedCategoryUid: null,
        // 考试类型选择弹窗控制
        showCategoryList: false,
        // 考试类型弹窗内容可视高度（自适应内容，超出屏幕时封顶）
        categoryScrollHeight: 0,
        // 是否已选择考试类型
        hasSelectedExamType: false,
        // 强制选择考试类型弹窗
        forceShowExamType: false,
        swiperList: [],
        // 装修导航菜单（首页 nav widget 映射，为空时不渲染）
        decoMenuList: [],
        // nav 布局元信息（来自装修 content）：每行数量/展示样式(1固定 2分页)/行数
        decoNavPerLine: 5,
        decoNavShowLine: 2,
        decoNavStyle: 1,
        // 首页装修：有序区块 key（默认全量顺序，装修加载后按 widget 顺序覆盖）
        decoSections: [
          'search',
          'banner',
          'nav',
          'exam-card',
          'subject-tabs',
          'stats',
          'middle-banner',
          'menu-list',
          'middle-image',
          'grid-menu'
        ],
        // 首页装修：各区块 styles（name → styles，供 sectionStyle 读取边距/圆角）
        decoStylesMap: {},
        // 首页装修：各区块 content（name → content，供组件级颜色覆盖读取）
        decoContentMap: {},
        // 首页装修：各区块显隐/子开关标志（缺省全 true，保证存量租户零回归）
        decoFlags: {
          search: true,
          examCard: { show: true, showCountdown: true },
          subjectTabs: true,
          stats: { show: true, showPrize: true }
        },
        // 首页装修：各区块样式模板（后台"样式模板"选项；未知/缺省回退 default，旧版小程序天然降级）
        decoVariants: {
          banner: 'default',
          nav: 'default',
          examCard: 'default',
          stats: 'default',
          menuList: 'default',
          gridMenu: 'default',
          news: 'default'
        },
        // 公告栏：装修 notice widget 数据（多条时 noticeIndex 轮播）
        decoNoticeList: [],
        decoNoticeCfg: {},
        noticeIndex: 0,
        noticeTimer: null,
        // 公告详情弹窗（点击公告栏弹出）
        showNoticeModal: false,
        currentNotice: null,
        // 首页弹窗：装修 popup widget 数据（优先于图片素材 home_tip 压屏窗）
        decoPopup: null,
        // 最新资讯：文章接口实时拉取（无数据时区块隐藏）
        newsList: [],
        newsTitle: '最新资讯',
        newsLimit: 5,
        newsShowMore: true,
        // 首页装修：menu-list/middle-image/grid-menu 的装修数据（为空回退 api/imageConfig）
        decoMenuListData: [],
        decoMenuListGap: 5,
        decoMiddleImageData: null,
        decoGridMenuData: null,
        // 首页装修：空白块 / 流量主广告（无对应 widget 时为 null，区块不渲染）
        decoBlank: null,
        decoAd: null,
        // 首页装修：page-meta（页面标题/背景配置，null 表示未配置，回退默认）
        decoPageMeta: null,
        // 考试选择和倒计时数据
        examOptions: [],
        selectedExam: { value: '1', text: '一级建造师' },
        countdownDays: 277,
        top: 0,
        currentIndex: 0,
        userInfoCache: null,
        menuTopList: [],
        menuList: [],
        // 首页中间广告（胶囊 banner）
        middleBanner: {},
        // 首页中间图片菜单（瀑布流入口）
        middleImageList: [],
        // 卡片渐变配色（参考图鸟模板 tn-info__item）
        cardGradients: [
          'linear-gradient(135deg, #01BEFF, #00E5FF)',
          'linear-gradient(135deg, #FBBD12, #FF9800)',
          'linear-gradient(135deg, #31E749, #24BA97)',
          'linear-gradient(135deg, #892FE8, #5F4FD9)',
          'linear-gradient(135deg, #FF7043, #E83A30)',
          'linear-gradient(135deg, #3D7EFF, #3646FF)',
          'linear-gradient(135deg, #00FFC8, #2DE88D)',
          'linear-gradient(135deg, #FF71D2, #E72F8C)'
        ],
        current: 0,
        scrollList: [],
        // 科目管理弹窗
        showSubjectPopup: false,
        // 我的题库列表 - 默认选中questionLibList的前1个
        myQuestionLibList: [],
        // 全部题库列表 - 初始数据结构，API返回后会替换为真实数据
        questionLibList: [],
        // 题库列表的默认数据，当API调用失败时使用
        defaultQuestionLibList: [
          {uid: '1', name: '默认科目1' },
          {uid: '2', name: '默认科目2' },
          {uid: '3', name: '默认科目3' },
          {uid: '4', name: '默认科目4' },
        ],
        // 整体统计数据
			overallStats: {
				eliminated_errors: 0,
				total_questions: 0,
				total_errors: 0,
				overall_accuracy: 0,
				total_answers: 0,
			},
			// 统计数据请求去重：同一题库 uid 请求进行中不再重复发起
			statsLoadingUid: '',
			// 统计数据请求序号：切换科目后丢弃旧响应
			statsReqSeq: 0,
        // 关键数据加载状态（用于控制骨架屏）
        loadingCategory: true,
        loadingConfigs: true,
        loadingQuestionMenu: true
      }
    },
    computed: {
      // 使用计算属性实时获取globalData中的配置数据
      // 使用响应式 themeState，主题变化时首页内联绑定即时重绘
      mainColor() {
        return themeState.mainColor || '#42B476'
      },
      // 辅助色（由后台“前端风格”装修配置下发）
      subColor() {
        return themeState.subColor || '#0FC18B'
      },
      // 主色/辅色上的文字颜色（保证对比度，默认白）
      mainBtnColor() {
        return themeState.mainBtnColor || '#FFFFFF'
      },
      subBtnColor() {
        return themeState.subBtnColor || '#FFFFFF'
      },
      // 组件级颜色覆盖（装修配置优先，留空回退主题色）
      examBadgeBg() {
        return (this.decoContentMap['exam-card'] || {}).badge_bg_color || this.subColor
      },
      examBadgeFont() {
        return (this.decoContentMap['exam-card'] || {}).badge_text_color || this.subBtnColor
      },
      statsValueColor() {
        return (this.decoContentMap.stats || {}).value_color || this.mainColor
      },
      statsIconBg() {
        return (this.decoContentMap.stats || {}).icon_color || this.subColor
      },
      // 底部导航装修配置（响应式源 decoStore：App 启动同步 hydrate 缓存、接口返回即写入；null 时回退硬编码 tabbar）
      decoTabbar() {
        return decoState.tabbar
      },
      // 装修 tabbar 颜色决策：主题色优先（与知识点链路一致），装修 selected_color 兜底
      decoTabActiveColor() {
        return this.mainColor || (this.decoTabbar && this.decoTabbar.style.selected_color) || '#42B476'
      },
      decoTabInactiveColor() {
        return (this.decoTabbar && this.decoTabbar.style.default_color) || '#AAAAAA'
      },
      // bg-contaniner modifier class：动画→--animated 保留 ::before，静态→--custom 禁用动画
      bgContaninerClass() {
        const pm = this.decoPageMeta
        if (!pm) return ''
        return pm.animated ? 'bg-contaniner--animated' : 'bg-contaniner--custom'
      },
      // template-screen 根容器背景样式：覆盖 page 默认灰色背景
      // 返回 CSS 字符串：:style 绑定标识符时编译器会原样写入 {{}}，返回对象在小程序端不生效（同 decoPageBg 口径）
      pageRootStyle() {
        const pm = this.decoPageMeta
        if (!pm) return ''
        // bg_type=3 动画背景 / bg_type=1 静态颜色：根容器设底色
        if (pm.animated || Number(pm.bg_type) === 1) {
          const c = pm.bg_color || (pm.animated ? '#01BEFF' : '')
          return c ? 'background-color:' + c + ';' : ''
        }
        // bg_type=2 静态图片：根容器白色兜底（fixed bg-contaniner 层会覆盖背景图）
        return 'background-color:#ffffff;'
      },
      // page-meta 背景层样式：bg_type=3 动画 / bg_type=1 静态色 / bg_type=2 静态图
      // 返回 CSS 字符串（小程序端 :style 字符串最稳，避免对象序列化歧义）
      decoPageBg() {
        const pm = this.decoPageMeta
        if (!pm) return 'background-color:#01BEFF;'
        // bg_type=3 动画背景：底色 + 可选覆盖图（::before 动画由 CSS 层自动显示）
        if (pm.animated) {
          let s = 'background-color:' + (pm.bg_color || this.mainColor) + ';'
          if (pm.bg_image) {
            s += 'background-image:url(' + fullImage(pm.bg_image) + ');background-size:cover;background-position:center top;background-repeat:no-repeat;'
          }
          return s
        }
        // bg_type=2 静态图片
        if (Number(pm.bg_type) === 2 && pm.bg_image) {
          return 'background-image:url(' + fullImage(pm.bg_image) + ');background-size:cover;background-position:center top;background-repeat:no-repeat;background-color:transparent;'
        }
        // bg_type=1 静态颜色
        if (Number(pm.bg_type) === 1 && pm.bg_color) {
          return 'background-color:' + pm.bg_color + ';background-image:none;'
        }
        return 'background-color:' + this.mainColor + ';'
      },
      // banner 样式模板高度：default=常规 large=大屏 full=通栏
      decoBannerHeight() {
        if (this.decoVariants.banner === 'large') return 500
        if (this.decoVariants.banner === 'full') return 420
        return 350
      },
      // 宽窗下 banner 高度随内容列等比缩放：固定 rpx 高度在 414 列里会被拉扁（图片 aspectFill 裁切）
      bannerRenderHeight() {
        const h = this.decoBannerHeight
        const w = getWindowWidth()
        if (w < 750) return this.rpxSize(h)
        return Math.round((Math.min(w, CONTENT_MAX_WIDTH) * h) / 750) + 'px'
      },
      // 压屏窗展示图：装修 popup 优先，home_tip 图片素材回退
      landscapeImage() {
        if (this.decoPopup) return this.decoPopup.image
        return this.tipList && this.tipList.image ? this.tipList.image : ''
      },
      // 压屏窗关闭按钮位置（1=右上 2=左上 3=底部）
      landscapeClosePos() {
        const pos = this.decoPopup
          ? this.decoPopup.close_position
          : Number(this.tipList && this.tipList.close_position) || 1
        return pos === 2 ? 'leftTop' : pos === 3 ? 'bottom' : 'rightTop'
      },
      // nav 每列宽度（按 per_line）；返回字符串，避免 :style 绑定对象在小程序端失效
      decoNavColStyle() {
        const per = this.decoNavPerLine > 0 ? this.decoNavPerLine : 5
        return 'width:' + (100 / per) + '%;'
      },
      // nav 分页（style===2 且超出单页容量时切页）
      decoNavPages() {
        const list = this.decoMenuList || []
        if (this.decoNavStyle !== 2) return [list]
        const per = this.decoNavPerLine > 0 ? this.decoNavPerLine : 5
        const lines = this.decoNavShowLine > 0 ? this.decoNavShowLine : 2
        const pageSize = per * lines
        if (list.length <= pageSize) return [list]
        const pages = []
        for (let i = 0; i < list.length; i += pageSize) pages.push(list.slice(i, i + pageSize))
        return pages
      },
      // 参与渲染的区块：过滤掉循环内无模板/内容为空的区块，避免空壳 view 套用边距产生幽灵间距
      decoRenderSections() {
        return (this.decoSections || []).filter((sec) => this.sectionHasContent(sec))
      },
      // 功能菜单列表：装修 menu-list 有数据用装修，否则回退 api home_menu_top(menuTopList)
      finalMenuTopList() {
        return this.decoMenuListData && this.decoMenuListData.length
          ? this.decoMenuListData
          : this.menuTopList
      },
      // 菜单列宽：双列时按间距扣减，单列(list) 100%（与租户端预览 calc 同规则）
      menuColWidth() {
        if (this.decoVariants.menuList === 'list') return '100%'
        const gap = this.decoMenuListGap || 0
        return `calc((100% - ${gap}px) / 2)`
      },
      // 中部三图：装修 middle-image 配齐三张用装修，否则回退 imageConfig(middleImageList)
      finalMiddleImageList() {
        return this.decoMiddleImageData ? this.decoMiddleImageData : this.middleImageList
      },
      // 图标宫格：装修 grid-menu 有数据用装修，否则回退 api home_menu(menuList)
      finalMenuList() {
        return this.decoGridMenuData && this.decoGridMenuData.list && this.decoGridMenuData.list.length
          ? this.decoGridMenuData.list
          : this.menuList
      },
      // 宫格每行几列（tn-grid 的 col prop）
      gridMenuCol() {
        return this.decoGridMenuData && this.decoGridMenuData.perLine > 0 ? this.decoGridMenuData.perLine : 4
      },
      // 宫格列宽度百分比（tn-grid-item 在微信小程序需要手动 style.width）
      gridColWidth() {
        return 100 / this.gridMenuCol + '%'
      },
      // 公告栏颜色（读租户配置，缺省回退变体默认）
      noticeBarBg() {
        const c = this.decoNoticeCfg || {}
        return c.bg_color || '#fdf6ec'
      },
      noticeBarFont() {
        const c = this.decoNoticeCfg || {}
        return c.font_color || '#e6a23c'
      },
      noticeBarArrowColor() {
        const c = this.decoNoticeCfg || {}
        return c.arrow_color && c.arrow_color !== 'auto' ? c.arrow_color : this.noticeBarFont
      },
      // 直接传纯文本数组给 tn-notice-bar（避免其内部按 valueName 提取时取空导致不显示）
      noticeTextList() {
        return (this.decoNoticeList || []).map((i) => (i && i.text) || '')
      },
      // 公告弹窗按钮（自定义内容模式）：文本/宽/高/圆角/背景/文字色
      noticeModalBtnText() {
        const c = this.decoNoticeCfg || {}
        return c.popup_button_text || '知道了'
      },
      noticeModalBtnStyle() {
        const c = this.decoNoticeCfg || {}
        const w = Number(c.popup_button_width) > 0 ? Number(c.popup_button_width) : 200
        const h = Number(c.popup_button_height) > 0 ? Number(c.popup_button_height) : 44
        const rr = Number(c.popup_button_radius)
        const r = isNaN(rr) ? 22 : rr
        return {
          width: w + 'px',
          height: h + 'px',
          lineHeight: h + 'px',
          borderRadius: r + 'px',
          backgroundColor: c.popup_button_bg_color || this.mainColor,
          color: c.popup_button_font_color || this.mainBtnColor
        }
      },
      // 公告弹窗：标题/内容/按钮（有链接时展示“查看详情”）
      noticeModalTitle() {
        return (this.decoNoticeCfg && this.decoNoticeCfg.popup_title) || '公告'
      },
      noticeModalContent() {
        // 优先用该条公告的独立弹窗内容 popup_content，留空则回退用公告条文字 text
        if (!this.currentNotice) return ''
        return this.currentNotice.popup_content || this.currentNotice.text || ''
      },
      noticeModalButtons() {
        const c = this.decoNoticeCfg || {}
        const link = this.currentNotice && this.currentNotice.link
        const hasLink = link && link.path
        // 装修配置里的按钮颜色和文本（缺省回退主题色）
        const btnBg = c.popup_button_bg_color || this.mainColor
        const btnFont = c.popup_button_font_color || this.mainBtnColor
        const btnText = c.popup_button_text || (hasLink ? '查看详情' : '知道了')
        if (hasLink) {
          return [
            { text: btnText, shape: 'round', backgroundColor: btnBg, fontColor: btnFont }
          ]
        }
        return [{ text: btnText, shape: 'round', backgroundColor: btnBg, fontColor: btnFont }]
      },
      // 用户信息（优先从 userInfoCache 获取，自动响应变化）
      userInfo() {
        // 如果有缓存，优先使用
        if (this.userInfoCache && Object.keys(this.userInfoCache).length > 0) {
          return this.userInfoCache
        }
        
        // 最后降级到 globalData
        return getApp().globalData.userInfo || {}
      },
      // 第一步弹窗：按关键字过滤考试类型列表，并标记当前选中项（自身或其子科目被选中）
      // 关键字同时匹配一级考试类型与其下二级科目（如搜“机电”应命中“一级建造师”）
      // 二级科目存的是短名（如“机电”），用户常搜完整科目名（“机电工程”“实务”），
      // 需把关键字拆成词组逐段匹配，任一段命中一级或二级即保留该考试
      filteredCategoryList() {
        const key = (this.examSearchKey || '').trim()
        // 拆出长度≥2的词段（如“机电工程”→[“机电”,“工程”]），单字关键字退化为整串匹配
        const tokens = key.length >= 2 ? (key.match(/[\u4e00-\u9fa5A-Za-z0-9]{2,}/g) || [key]) : [key]
        const match = (label) => {
          const text = label || ''
          if (!key) return false
          if (text.indexOf(key) !== -1 || (key.length >= 2 && key.indexOf(text) !== -1)) return true
          return tokens.some((t) => text.indexOf(t) !== -1)
        }
        const list = key
          ? this.categoryList.filter((item) =>
              match(item.label) ||
              (Array.isArray(item.children) && item.children.some((child) => match(child.label))))
          : this.categoryList
        return list.map((item) => {
          const isCurrent = item.value === this.selectedCategoryUid ||
            (Array.isArray(item.children) && item.children.some((child) => child.value === this.selectedCategoryUid))
          return { ...item, isCurrent }
        })
      },
      // 第一步弹窗：按分组名聚合（如 一级建造师/二级建造师 → 建造师）
      filteredCategoryGroups() {
        const groups = []
        const map = {}
        this.filteredCategoryList.forEach((item) => {
          const category = item.groupName || item.label
          if (!map[category]) {
            map[category] = { category, items: [] }
            groups.push(map[category])
          }
          map[category].items.push(item)
        })
        return groups
      },
    },

    watch: {
      // 列表渲染或搜索结果变化后重新测量，避免固定高度留白
      filteredCategoryGroups() {
        this.updateCategoryScrollHeight()
      }
    },
    
    // 页面加载时执行
    async onLoad(options) {
      // 初始化用户信息（从本地存储加载）
      this.initUserInfo()
      
      // 处理分享参数：如果有 category_uid 参数，优先使用
      if (options && options.category_uid) {
        this.selectedCategoryUid = options.category_uid
        // 保存到本地存储
        uni.setStorageSync('selectedCategoryUid', options.category_uid)
      } else {
        // 从本地存储中恢复数据
        this.selectedCategoryUid = uni.getStorageSync('selectedCategoryUid')
      }
      
      const storedCategory = uni.getStorageSync('selectedCategory'+this.selectedCategoryUid)
      // 确保 selectedCategory 是字符串类型，防止显示 [object Object]
      this.selectedCategory = typeof storedCategory === 'string' ? storedCategory : null
      
      // 从本地存储中恢复用户选择的科目
        const savedQuestionLibList = uni.getStorageSync('myQuestionLibList'+this.selectedCategoryUid)
        if (savedQuestionLibList && Array.isArray(savedQuestionLibList)) {
          this.myQuestionLibList = savedQuestionLibList
          // 同步到全局 key，供知识点库等跨页面读取
          uni.setStorageSync('knowledgeMySubjects', savedQuestionLibList)
          // knowledgeCategoryUids 存 category.uid（分类筛选用）
          const savedUids = (savedQuestionLibList || []).map((s) => s.id || s.uid).filter(Boolean)
          uni.setStorageSync('knowledgeCategoryUids', savedUids)
          // 从本地存储中恢复选中的tab索引
          const savedTabIndex = uni.getStorageSync('selectedTabIndex'+this.selectedCategoryUid)
          if (savedTabIndex !== '' && savedTabIndex !== null && typeof savedTabIndex !== 'undefined') {
            this.current = parseInt(savedTabIndex)
          }
          // 同步 knowledgeCurrentSubjectUid（用 library_uid，题库查询用）
          const curSub = savedQuestionLibList[this.current] || savedQuestionLibList[0]
          const curLibUid = curSub && (curSub.library_uid || curSub.uid || curSub.id)
          if (curLibUid) {
            uni.setStorageSync('knowledgeCurrentSubjectUid', curLibUid)
          }
      } else {
        // 确保myQuestionLibList始终是数组
        this.myQuestionLibList = []
      }
      
      this.websiteShop_name = getApp().globalData.shopName || getApp().globalData.sysConfig?.website?.shop_name || '答题平台'
      
      // 初始化已选择考试类型状态
      this.hasSelectedExamType = !!(this.selectedCategoryUid && this.selectedCategory)
      
      if(this.hasSelectedExamType){
        // 关闭弹出层
        this.showCategoryList = false
      } else {
        // 强制显示考试类型选择弹窗
        this.showCategoryList = true
        this.forceShowExamType = true
      }
      
      this.fetchCategory()
      // 使用Promise.all()并行获取所有配置，提高效率
      this.fetchAllConfigs()
      // 在数据恢复后调用fetchQuestionMenu
      this.fetchQuestionMenu()
      // 调用获取题库列表的方法
      this.fetchQuestionList()
      // 注意：fetchLibraryStats 已移至 fetchQuestionList 的 finally 中调用
      
      // 性能优化：并行加载数据，加载完成后隐藏骨架屏
      this.loadPageData()
      
      // P2：骨架屏隐藏门控——关键数据全部就绪即隐藏；并加最长兜底时间，避免某个请求卡住导致长时间白屏
      const skeletonStart = Date.now()
      const MAX_SKELETON_MS = 6000
      const checkAllDataLoaded = () => {
        const done = !this.loadingCategory && !this.loadingConfigs && !this.loadingQuestionLib && !this.loadingQuestionMenu
        if (done || Date.now() - skeletonStart > MAX_SKELETON_MS) {
          this.pageLoading = false
        } else {
          setTimeout(checkAllDataLoaded, 80)
        }
      }
      checkAllDataLoaded()
      // 公告栏多条轮播：4s 切换一次，取模循环
      this.noticeTimer = setInterval(() => {
        if (this.decoNoticeList.length > 1) this.noticeIndex++
      }, 4000)
    },
    // 页面卸载：清理公告轮播定时器
    onUnload() {
      if (this.noticeTimer) {
        clearInterval(this.noticeTimer)
        this.noticeTimer = null
      }
    },
    // 页面显示时执行
    onShow() {
      // 压屏窗只在本次页面生命周期内判定一次，避免从答题/详情页返回时被「每次进入都弹」重复打断
      if (!this.landscapeChecked) {
        this.landscapeChecked = true
        this.checkLandscapeDisplay();
      }
      
      // 1. 更新用户信息，确保从登录页面返回时能刷新
      this.fetchUserBasicInfo();
      
      // 如果当前在用户Tab，刷新未读消息数量
      if (this.currentIndex === 4) {
        this.$nextTick(() => {
          if (this.$refs.pageE) {
            this.$refs.pageE.fetchUnreadMessageCount();
          }
        });
      }
      
      // 重新获取分类ID，确保获取最新的
      this.selectedCategoryUid = uni.getStorageSync('selectedCategoryUid')
      // 重新获取分类名称，并确保是字符串类型
      const storedCategory = uni.getStorageSync('selectedCategory'+this.selectedCategoryUid)
      this.selectedCategory = typeof storedCategory === 'string' ? storedCategory : null
      
      // 从本地存储中恢复最新的科目数据，确保在其他页面修改后能及时更新
      const savedQuestionLibList = uni.getStorageSync('myQuestionLibList'+this.selectedCategoryUid)
      if (savedQuestionLibList && Array.isArray(savedQuestionLibList)) {
        this.myQuestionLibList = savedQuestionLibList
        // 同步到全局 key，供知识点库等跨页面读取
        uni.setStorageSync('knowledgeMySubjects', savedQuestionLibList)
        // knowledgeCategoryUids 存 category.uid（分类筛选用）
        const savedUids = (savedQuestionLibList || []).map((s) => s.id || s.uid).filter(Boolean)
        uni.setStorageSync('knowledgeCategoryUids', savedUids)
        // 从本地存储中恢复选中的tab索引
        const savedTabIndex = uni.getStorageSync('selectedTabIndex'+this.selectedCategoryUid)
        if (savedTabIndex !== '' && savedTabIndex !== null && typeof savedTabIndex !== 'undefined') {
          this.current = parseInt(savedTabIndex)
        }
        // 同步 knowledgeCurrentSubjectUid（用 library_uid，题库查询用）
        const curSub = savedQuestionLibList[this.current] || savedQuestionLibList[0]
        const curLibUid = curSub && (curSub.library_uid || curSub.uid || curSub.id)
        if (curLibUid) {
          uni.setStorageSync('knowledgeCurrentSubjectUid', curLibUid)
        }
        // 更新顶部的scrollList
        this.updateScrollList()
        // 调用fetchQuestionMenu更新菜单数据，确保当前选中的科目菜单是最新的
        this.fetchQuestionMenu()
        // 刷新统计数据，确保跨页面返回时是最新的
        this.fetchLibraryStats()
      } else {
        // 确保myQuestionLibList始终是数组
        this.myQuestionLibList = []
        // 更新顶部的scrollList
        this.updateScrollList()
        this.fetchLibraryStats()
      }
    },
    created() {
      // fetchQuestionMenu方法已移到onLoad中执行，确保数据恢复后再调用
    },
    methods: {
      // 暴露工具函数给模板
      fullImage,

      // 页面刷新方法，用于navigateBackAndRefresh调用
      onRefresh() {
        // 刷新用户信息
        this.fetchUserBasicInfo();
      },
      
      // 页面触底事件处理
      onReachBottom() {
        try {
          // 只在对应页面显示时调用其onReachBottom方法
          if (this.currentIndex === 1 && this.$refs.pageB) {
            this.$refs.pageB.onReachBottom && this.$refs.pageB.onReachBottom();
          } else if (this.currentIndex === 4 && this.$refs.pageE) {
            this.$refs.pageE.onReachBottom && this.$refs.pageE.onReachBottom();
          }
        } catch (error) {
          console.error('页面触底事件处理失败:', error);
        }
      },
      
      // 检查是否应该显示压屏窗（装修 popup 优先：后台「首页弹窗」组件配置了图片时忽略 home_tip）
      checkLandscapeDisplay() {
        // 已经弹出则不再重复判定（装修数据异步就绪时会补一次判定）
        if (this.showLandscape) return
        if (this.decoPopup) {
          const mode = Number(this.decoPopup.show_type) || 2
          if (mode === 1) {
            // 不自动弹出
            return
          } else if (mode === 2) {
            // 每次进入都弹出
            this.showLandscape = true
          } else if (mode === 3) {
            // 每天首次进入弹出
            const today = new Date().toLocaleDateString()
            if (uni.getStorageSync('deco_popup_last_show_date') !== today) {
              this.showLandscape = true
              uni.setStorageSync('deco_popup_last_show_date', today)
            }
          }
          return
        }
        // 如果没有配置数据或没有图片，不显示
        if (!this.tipList || !this.tipList.image) {
          return;
        }
        
        const displayMode = parseInt(this.tipList.display_mode || '1');
        
        if (displayMode === 1) {
          // 1-不自动展示（点击才弹出）
          return;
        } else if (displayMode === 2) {
          // 2-每次进入都弹出
          this.showLandscape = true;
        } else if (displayMode === 3) {
          // 3-每天首次进入弹出
          const today = new Date().toLocaleDateString();
          const lastShowDate = uni.getStorageSync('landscape_last_show_date');
          
          if (lastShowDate !== today) {
            this.showLandscape = true;
            // 记录今天已显示
            uni.setStorageSync('landscape_last_show_date', today);
          }
        }
      },
      // 性能优化：页面数据加载
      async loadPageData() {
        try {
          // 移除重复的轮播图请求，使用fetchAllConfigs中的轮播图数据
          // 等待题库列表加载完成
          await new Promise((resolve) => {
            const checkLoading = setInterval(() => {
              if (!this.loadingQuestionLib) {
                clearInterval(checkLoading)
                resolve()
              }
            }, 100)
          })
          
          // 不再手动设置pageLoading状态，由定时器统一管理
        } catch (error) {
          console.error('页面数据加载失败:', error)
          // 即使失败也会由定时器统一管理pageLoading状态
        }
      },
      
      // 初始化用户信息（同步加载）
      initUserInfo() {
        try {
          // 从本地存储加载用户信息
          const userInfo = getUserInfoSync()
          if (userInfo && Object.keys(userInfo).length > 0) {
            this.userInfoCache = userInfo
            // 同步到 globalData
            getApp().globalData.userInfo = userInfo
          } else {
            this.userInfoCache = {}
          }
        } catch (error) {
          console.error('初始化用户信息失败:', error)
          this.userInfoCache = {}
        }
      },
      
      closeCategoryList() {
       // 只有已选择考试类型才能关闭弹窗
       if (this.hasSelectedExamType) {
         this.showCategoryList = false
       }
      },
      // 搜索框输入：小程序端原生 input 在中文输入法（拼音合成）过程中 v-model 可能不生效，
      // 需显式监听 @input 从 e.detail.value 同步关键字，实时过滤才能随输入更新
      onExamSearchInput(e) {
        this.examSearchKey = (e && e.detail && e.detail.value) || ''
      },
      // 搜索框回车/点搜索图标：只收起键盘，让出下方已实时过滤的列表供点选
      // 不弹提示——toast 会盖住要点的结果；也不隐式选中——selectLevelOne 会切换考试类型、
      // 清跨科目缓存并重拉题库，那种副作用只能由点击列表项触发
      onExamSearchConfirm() {
        uni.hideKeyboard()
      },
      // tab选项卡切换题库
      tabChange(index) {
        this.current = index
        // 将当前选中的tab索引存入本地缓存
        uni.setStorageSync('selectedTabIndex' + this.selectedCategoryUid, index)
        // 切换tab时同步 knowledgeCurrentSubjectUid（用 library_uid 做题库查询用）
        const current = this.myQuestionLibList[index] || this.myQuestionLibList[0]
        const libUid = current && (current.library_uid || current.uid || current.id)
        if (libUid) {
          uni.setStorageSync('knowledgeCurrentSubjectUid', libUid)
        }
        // 切换tab时刷新倒计时天数
        this.updateCountdownForSelectedCategory()
        // 切换tab时同步 fetchQuestionMenu，更新菜单数据
        this.fetchQuestionMenu()
        // 切换tab时同步刷新统计数据
        this.fetchLibraryStats()
      },
      fetchQuestionMenu() {
            // 设置加载状态为true
            this.loadingQuestionMenu = true
            // 支持两种场景：
            // 1. 分类选择场景：使用分类下的第一个tab的UID
            // 2. tab切换场景：使用选中tab的UID
            let selectedSubjectId = ''
            
            // 如果myQuestionLibList中有数据，优先使用选中的tab的UID或第一个tab的UID
            if (this.myQuestionLibList && this.myQuestionLibList.length > 0) {
                // 获取当前选中的tab或第一个tab
                const targetSubject = this.myQuestionLibList[this.current] || this.myQuestionLibList[0]
                // 优先用 library_uid（真正的题库 uid），其次回退到 id/uid
                selectedSubjectId = (targetSubject && (targetSubject.library_uid || targetSubject.id || targetSubject.uid)) || ''
            } 
            
            // 如果myQuestionLibList中没有数据或没有有效ID，使用selectedCategoryUid作为备选
            if (!selectedSubjectId && this.selectedCategoryUid) {
                selectedSubjectId = this.selectedCategoryUid
            }
            
            // 参数验证
            if (!selectedSubjectId) {
                console.warn('fetchQuestionMenu: 科目ID为空', 'current:', this.current, 'myQuestionLibList:', this.myQuestionLibList, 'selectedCategoryUid:', this.selectedCategoryUid)
                this.loadingQuestionMenu = false
                return
            }
            
            this.$api.apiQuestionMenu({
                uid: selectedSubjectId
            }, { silentError: true }).then((res) => {
                if (res.code === 1 && res.data) {
                    this.menuTopList = Array.isArray(res.data) ? res.data : []
                } else {
                    console.warn('获取功能菜单失败:', res.msg)
                    this.menuTopList = []
                }
            }).catch((error) => {
                console.error('获取功能菜单失败:', error)
                this.firstScreenError = true
                this.menuTopList = []
            }).finally(() => {
                this.loadingQuestionMenu = false
            })
        },
      // 考试选择变化处理
      onExamChange(value) {
        // 根据选择的值找到对应的选项对象
        const selectedOption = this.examOptions.find((option) => option.value === value)
        if (selectedOption) {
          this.selectedExam = selectedOption
        }
      },
      // 打开选择考试页面
      openBusinessPage() {
        // 不修改 selectedCategory，直接打开弹窗，并重置搜索关键字
        this.examSearchKey = ''
        this.showCategoryList = true
        this.updateCategoryScrollHeight()
      },
      // 考试类型弹窗内容高度：按内容自适应，最高占视口 60%
      updateCategoryScrollHeight() {
        this.$nextTick(() => {
          setTimeout(() => {
            // 视口高度以 .template-screen（height:100vh）实测为准：
            // PC 端 uni.getSystemInfoSync().windowHeight 可能返回过期值（实测 667），封顶会算得过矮
            uni.createSelectorQuery().in(this).select('.template-screen').boundingClientRect((screen) => {
              const viewportHeight = screen && screen.height ? Math.floor(screen.height) : 0
              if (!viewportHeight) return
              uni.createSelectorQuery().in(this).select('.popup-scroll__inner').boundingClientRect((rect) => {
                if (!rect || !rect.height) return
                const maxHeight = Math.max(120, Math.floor(viewportHeight * 0.6))
                this.categoryScrollHeight = Math.min(Math.ceil(rect.height), maxHeight)
              }).exec()
            }).exec()
          }, 60)
        })
      },
      fetchCategory() {
      // 设置加载状态为true
      this.loading = true
      this.loadingCategory = true
      // 清除之前的错误信息
      this.error = ''
      // P1：缓存优先——先用上次缓存的分类树渲染（不清空），避免白屏；随后异步刷新覆盖
      const cachedCategory = dataCache.get('home_categoryTree')
      if (Array.isArray(cachedCategory) && cachedCategory.length) {
        this.processCategoryData(cachedCategory)
      } else {
        this.categoryList = []
      }
      
      
      this.$api.apiQuestionCategoryTree({ silentError: true }).then((res) => {
        
        // 数据格式验证
        if (res && res.data && Array.isArray(res.data)) {
          // 缓存分类树（持久化，供下次冷启动秒开）
          dataCache.set('home_categoryTree', res.data, 30 * 60 * 1000, true)
          // 数据格式正确，处理数据
          this.processCategoryData(res.data)
          // categoryList 加载完成后补做一次 questionLibList 层级解析
          // 解决与 fetchQuestionList 并行时 categoryList 尚未就绪的竞态
          if (this.selectedCategoryUid) {
            const newList = this.resolveQuestionLibList([])
            // 仅当 children 映射结果比当前 questionLibList 更符合预期时替换
            // （通过 _source='category' 判断是 children 映射）
            if (newList.length > 0 && newList[0]._source === 'category') {
              this.questionLibList = newList
              // 同步清理可能混在 myQuestionLibList 中的旧 uid
              this.reconcileMySubjects()
            }
          }
        } else {
          // 数据格式错误
          throw new Error('数据格式错误，预期为数组')
        }
      }).catch((error) => {
        console.error('获取分类数据失败', error)
        // 首屏接口失败不弹模态，交由页面顶部内联错误态 + 重试
        this.firstScreenError = true
        // 确保分类列表为空
        this.categoryList = []
      }).finally(() => {
        // 无论成功还是失败，都设置加载状态为false
        this.loading = false
        this.loadingCategory = false
      })
    },
    // 首屏内联错误重试：清空错误态后重跑首屏并发接口
    retryFirstScreen() {
      this.firstScreenError = false
      this.fetchCategory()
      this.fetchAllConfigs()
      this.fetchQuestionMenu()
      this.fetchQuestionList()
    },
    // 新增：使用Promise.all()并行获取所有配置，提高效率
    async fetchAllConfigs() {
      this.loadingConfigs = true
      try {
        const client = this.$func.currentPlatform()
        const [bannerRes, menuRes, tipRes, middleBannerRes, middleImageRes, decorateRes] = await Promise.all([
          this.$api.apiImageConfig({ type: 'image_banner', position: 'home_top', client }, { silentError: true }),
          this.$api.apiImageConfig({ type: 'image_menu', position: 'home_menu', client }, { silentError: true }),
          this.$api.apiImageConfig({ type: 'image_banner', position: 'home_tip', client }, { silentError: true }),
          this.$api.apiImageConfig({ type: 'image_banner', position: 'home_middle_banner', client }, { silentError: true }),
          this.$api.apiImageConfig({ type: 'image_banner', position: 'home_middle_image', client }, { silentError: true }),
          // 装修接口单独兜底，失败不能拖垮整页配置加载
          this.$api.apiDecorate({ type: 1 }, { silentError: true }).catch(() => null),
        ])
        
        // 更新数据（imageConfig 作为默认/回退来源）
        this.swiperList = bannerRes.data || []
        this.menuList = menuRes.data || []
        this.tipList = tipRes.data && tipRes.data[0] ? tipRes.data[0] : {}
        this.middleBanner = middleBannerRes.data[0] || {}
        this.middleImageList = middleImageRes.data || []
        this.decoMenuList = []
        // 装修数据重置为回退态（缺对应 widget / 解析失败时保留 api/imageConfig）
        this.decoMenuListData = []
        this.decoMenuListGap = 5
        this.decoMiddleImageData = null
        this.decoGridMenuData = null

        // 装修数据覆盖通用营销位：缺对应 widget / 解析失败一律保留上面的 imageConfig 回退，保证不白屏
        const deco = parseDecorate(decorateRes && decorateRes.data)
        // page-meta：页面标题/背景配置（后端 meta 字段，与 data widget 数组分离返回）
        // 注意：decorateRes 是 { code, data: { type, name, data, meta }, msg } 包装层
        // 所以 parseDecorateMeta 要传 decorateRes.data，跟 parseDecorate 一致
        this.decoPageMeta = parseDecorateMeta(decorateRes && decorateRes.data)
        // 注：uni.setBackgroundColor 在微信小程序端不支持动态修改，改用 template-screen 根容器 backgroundColor 覆盖
        const decoBanner = deco.banner ? mapBannerToSwiper(deco.banner) : []
        if (decoBanner.length) this.swiperList = decoBanner
        const decoMiddle = deco['middle-banner'] ? mapSingleBanner(deco['middle-banner']) : null
        if (decoMiddle) this.middleBanner = decoMiddle
        if (deco.nav) {
          this.decoMenuList = mapNavToMenu(deco.nav)
          this.decoNavPerLine = Number(deco.nav.per_line) > 0 ? Number(deco.nav.per_line) : 5
          this.decoNavShowLine = Number(deco.nav.show_line) > 0 ? Number(deco.nav.show_line) : 2
          this.decoNavStyle = Number(deco.nav.style) === 2 ? 2 : 1
        }

        // 首页全区块装修：按 widget 顺序渲染 + 显隐/子开关 + 各区块数据回退
        const decoList = parseDecorateList(decorateRes && decorateRes.data)
        this.decoSections = orderedSections(decoList)
        this.decoFlags = sectionFlags(decoList)
        // 各区块 styles 映射（边距/圆角），供模板 sectionStyle 使用
        const stylesMap = {}
        decoList.forEach((w) => { if (w && w.name) stylesMap[w.name] = w.styles || {} })
        this.decoStylesMap = stylesMap
        // 各区块 content 映射（组件级颜色覆盖读取）
        const contentMap = {}
        decoList.forEach((w) => { if (w && w.name) contentMap[w.name] = w.content || {} })
        this.decoContentMap = contentMap
        // 样式模板 variant 解析（非法值回退 default）
        this.decoVariants = {
          search: resolveVariant(deco.search, ['default', 'capsule', 'gray', 'outline', 'square']),
          banner: resolveVariant(deco.banner, ['default', 'large', 'full']),
          nav: resolveVariant(deco.nav, ['default', 'icon', 'card']),
          examCard: resolveVariant(deco['exam-card'], ['default', 'card']),
          stats: resolveVariant(deco.stats, ['default', 'gradient']),
          menuList: resolveVariant(deco['menu-list'], ['default', 'list', 'gradient']),
          gridMenu: resolveVariant(deco['grid-menu'], ['default', 'circle', 'square']),
          news: resolveVariant(deco.news, ['default', 'list'])
        }
        // 公告栏数据（无 notice widget 或无有效公告时区块不渲染）
        this.decoNoticeList = deco.notice ? mapNotice(deco.notice) : []
        this.decoNoticeCfg = deco.notice || {}
        // 首页弹窗（出厂占位图/未配置视为无效，回退 home_tip 压屏窗）
        this.decoPopup = null
        if (deco.popup && deco.popup.image && !isStockImage(deco.popup.image)) {
          this.decoPopup = {
            image: fullImage(deco.popup.image),
            link: deco.popup.link || null,
            show_type: Number(deco.popup.show_type) || 2,
            close_position: Number(deco.popup.close_position) || 1
          }
          // 装修数据异步就绪，补一次弹屏窗判定（onShow 时可能尚未加载）
          this.checkLandscapeDisplay()
        }
        // 最新资讯配置（标题/条数/更多入口），数据始终从文章接口拉取
        if (deco.news) {
          this.newsTitle = deco.news.title || '最新资讯'
          this.newsLimit = Number(deco.news.limit) > 0 ? Math.min(Number(deco.news.limit), 10) : 5
          this.newsShowMore = Number(deco.news.show_more === undefined || deco.news.show_more) !== 0
        }
        this.fetchNews()
        if (deco['menu-list']) {
          const ml = mapMenuList(deco['menu-list'])
          if (ml.length) this.decoMenuListData = ml
          if (deco['menu-list']) {
            const g = deco['menu-list'].gap
            this.decoMenuListGap = g === undefined || g === null || g === '' ? 5 : Number(g) || 0
          }
        }
        if (deco['middle-image']) {
          const mi = mapMiddleImage(deco['middle-image'])
          if (mi) this.decoMiddleImageData = mi
        }
        if (deco['grid-menu']) {
          const gm = mapGridMenu(deco['grid-menu'])
          if (gm.list.length) this.decoGridMenuData = gm
        }
        // 空白块：高度 + 背景色
        if (deco.blank) {
          this.decoBlank = {
            height: Number(deco.blank.height) > 0 ? Number(deco.blank.height) : 10,
            bg_color: deco.blank.bg_color || 'transparent'
          }
        }
        // 流量主广告：类型 + 广告位ID（未填 unit-id 时不渲染）
        if (deco.ad) {
          this.decoAd = {
            ad_type: deco.ad.ad_type || 'banner',
            ad_unit_id: deco.ad.ad_unit_id || ''
          }
        }
      } catch (error) {
        console.error('获取配置失败:', error)
        // 首屏接口失败不弹模态，交由页面顶部内联错误态 + 重试
        this.firstScreenError = true
        // 失败时使用默认值，确保页面正常显示
        this.swiperList = []
        this.menuList = []
        this.tipList = {}
        this.middleBanner = {}
        this.middleImageList = []
        this.decoMenuList = []
        // 装修态回退默认：全量顺序 + 全显示 + 无装修数据（走 api/imageConfig）
        this.decoSections = orderedSections([])
        this.decoFlags = sectionFlags([])
        this.decoStylesMap = {}
        this.decoContentMap = {}
        this.decoVariants = { search: 'default', banner: 'default', nav: 'default', examCard: 'default', stats: 'default', menuList: 'default', gridMenu: 'default', news: 'default' }
        this.decoNoticeList = []
        this.decoNoticeCfg = {}
        this.decoPopup = null
        this.newsList = []
        this.decoMenuListData = []
        this.decoMenuListGap = 5
        this.decoMiddleImageData = null
        this.decoGridMenuData = null
        this.decoBlank = null
        this.decoAd = null
      } finally {
        this.loadingConfigs = false
      }
    },
    
    // 保留原有方法，确保兼容性
    fetchBanner() {
      // 使用 ApiCache 获取轮播图（缓存30分钟）
      return ApiCache.getBanner(
        () => this.$api.apiImageConfig({
          type: 'image_banner',
          position: 'home_top',
          client: this.$func.currentPlatform()
        }),
        {
          type: 'image_banner',
          position: 'home_top',
          client: this.$func.currentPlatform()
        }
      ).then((res) => {
        this.swiperList = res.data || []
        return res
      })
    },
    fetchTopMenu() {
      return this.$api.apiImageConfig({
        type: 'image_menu',
        position: 'home_menu_top',
        client: this.$func.currentPlatform()
      }).then((res) => {
        this.menuTopList = res.data || []
        return res
      })
    },
    fetchMenu() {
      return this.$api.apiImageConfig({
        type: 'image_menu',
        position: 'home_menu',
        client: this.$func.currentPlatform()
      }).then((res) => {
        this.menuList = res.data || []
        return res
      })
    },
    // 处理分类数据，保留exam_time属性
    processCategoryData(data) {
      // emoji 图标 + 渐变配色按考试类型关键词映射（对齐原型 exam-select.html）
      const iconMap = [
        { key: '一级建造', emoji: '🏛️', bg: 'linear-gradient(135deg, #01BEFF, #00E5FF)' },
        { key: '建造师', emoji: '🏗️', bg: 'linear-gradient(135deg, #01BEFF, #00E5FF)' },
        { key: '造价', emoji: '💰', bg: 'linear-gradient(135deg, #FBBD12, #FF9800)' },
        { key: '安全', emoji: '🛡️', bg: 'linear-gradient(135deg, #31E749, #24BA97)' },
        { key: '监理', emoji: '📋', bg: 'linear-gradient(135deg, #892FE8, #5F4FD9)' },
        { key: '消防', emoji: '🔥', bg: 'linear-gradient(135deg, #FF7043, #E83A30)' },
        { key: '咨询', emoji: '📈', bg: 'linear-gradient(135deg, #3D7EFF, #3646FF)' },
        { key: '规划', emoji: '🗺️', bg: 'linear-gradient(135deg, #00FFC8, #2DE88D)' },
        { key: '建筑师', emoji: '🏢', bg: 'linear-gradient(135deg, #FF71D2, #E72F8C)' }
      ]
      // 未命中关键词时的兜底渐变（蓝/橙/绿/紫 轮换）
      const fallbackBgList = [
        'linear-gradient(135deg, #01BEFF, #00E5FF)',
        'linear-gradient(135deg, #FBBD12, #FF9800)',
        'linear-gradient(135deg, #31E749, #24BA97)',
        'linear-gradient(135deg, #892FE8, #5F4FD9)'
      ]
      // 数据转换和验证
      const processedData = data.map((item, index) => {
        // 处理子分类，确保每个子分类有label和value属性，并保留所有原始属性
        const processedChildren = Array.isArray(item.children) ? item.children.map((child) => ({
          ...child, // 保留所有原始属性，包括exam_time
          label: child.label || child.title || '未命名分类', // 使用label或title作为显示文本
          value: child.value || child.uid || '' // 使用value或uid作为唯一标识
        })) : []

        const label = item.label || item.title || '未命名分类'
        const matched = iconMap.find((m) => label.indexOf(m.key) !== -1)
        // 分组名：剥离级别前缀（一级建造师 → 建造师）
        const groupName = label.replace(/^(一级|二级|三级|初级|中级|高级)+/g, '').replace(/^注册/g, '') || label
        const libCount = parseInt(item.category_count) || 0
        // 副标题（对齐原型 "3个专业方向 · 知识点 200+" 格式，数量为0的部分不展示）
        const parts = []
        if (processedChildren.length > 0) {
          parts.push(processedChildren.length + '个专业方向')
        }
        if (libCount > 0) {
          parts.push('题库 ' + libCount + '个')
        }
        const sub = parts.length > 0 ? parts.join(' · ') : '暂无题库'
        // 返回处理后的分类数据，保留所有原始属性，并附加展示字段
        return {
          ...item, // 保留所有原始属性，包括exam_time
          label, // 使用label或title作为显示文本
          icon: matched ? matched.emoji : label.substring(0, 1), // emoji图标，未命中时用首字
          iconBg: matched ? matched.bg : fallbackBgList[index % fallbackBgList.length], // 渐变色块背景
          groupName, // 分组名
          sub, // 副标题
          children: processedChildren
        }
      })
      
      // 更新分类列表
      this.categoryList = processedData
      
      // 🎨 根据已选中的二级分类，更新一级分类的选中状态
      if (this.selectedCategoryUid) {
        this.initActiveCategory()
        this.updateCountdownForSelectedCategory()
      }
    },
    
    // 🎨 初始化一级分类的选中状态，使其跟随二级分类
    initActiveCategory() {
      if (!this.selectedCategoryUid || !this.categoryList.length) return
      
      this.categoryList.forEach((category, index) => {
        if (category.children && category.children.some((child) => child.value === this.selectedCategoryUid)) {
          this.activeCategory = index
        }
      })
    },
    
    // 计算倒计时天数
    calculateCountdown(examTime) {
      if (!examTime) {
        // 如果没有考试时间，设置为0
        this.countdownDays = 0
        return
      }
      
      // 转换为时间戳（如果是字符串）
      const timestamp = typeof examTime === 'string' ? parseInt(examTime) : examTime
      
      // 获取当前时间戳（秒）
      const now = Math.floor(Date.now() / 1000)
      
      // 计算时间差（秒）
      const diffSeconds = timestamp - now
      
      if (diffSeconds <= 0) {
        // 考试已结束
        this.countdownDays = 0
        return
      }
      
      // 计算天数差（向上取整）
      const days = Math.ceil(diffSeconds / (24 * 60 * 60))
      this.countdownDays = days
    },
    
    // 为已选中的分类更新倒计时
    updateCountdownForSelectedCategory() {
      // 优先从当前选中的 tab 科目拿 exam_time
      let examTime = null
      const curSub = this.myQuestionLibList && this.myQuestionLibList[this.current]
      if (curSub && curSub.exam_time) {
        examTime = curSub.exam_time
      } else {
        // 回退：遍历所有分类和子分类，找到对应的 selectedCategoryUid
        for (const category of this.categoryList) {
          // 先看 selectedCategoryUid 自身有没有 exam_time（一级科目）
          if (category.value === this.selectedCategoryUid && category.exam_time) {
            examTime = category.exam_time
            break
          }
          // 检查子分类
          for (const child of category.children) {
            if ((child.value || child.uid) === this.selectedCategoryUid && child.exam_time) {
              examTime = child.exam_time
              break
            }
          }
          if (examTime) break
        }
        // 还没找到 → 一级科目下取第一个有 exam_time 的子科目
        if (!examTime) {
          for (const category of this.categoryList) {
            if (category.value === this.selectedCategoryUid) {
              const childWithExam = (category.children || []).find(ch => ch.exam_time)
              if (childWithExam) { examTime = childWithExam.exam_time }
              break
            }
          }
        }
      }
      // 计算倒计时
      this.calculateCountdown(examTime)
    },
    // 选中一级科目（第一步弹窗）
    selectLevelOne(item, index) {
      const children = item.children || []
      if (children.length > 0) {
        // 有二级 → 直接设置该一级为 selectedCategoryUid，让 subject-tabs-manager 加载并弹出内置编辑弹窗
        this.selectLevelTwo({
          label: item.label,
          value: item.value,
          exam_time: item.exam_time,
        }, true)
      } else {
        // 没有二级 → 直接选一级本身（一级自身就是 category 节点）
        this.selectLevelTwo({
          label: item.label,
          value: item.value,
          exam_time: item.exam_time,
        }, false)
      }
    },
    
    // 选中二级科目（第一步弹窗直接选，或方案A：第一步选完一级直接走）
    async selectLevelTwo(item, autoOpenPopup = false) {
      // 赋值选中的科目名称和ID
      this.selectedCategory = item.label || '未命名科目'
      this.selectedCategoryUid = item.value || ''
      
      // 本地持久化存储
      uni.setStorageSync('selectedCategory'+this.selectedCategoryUid, this.selectedCategory)
      uni.setStorageSync('selectedCategoryUid', this.selectedCategoryUid)

      // 切换考试类型时，清理知识点库的全局缓存，避免跨考试类型串科目
      // 知识点库 loadLists 优先读 knowledgeMySubjects（无后缀），必须清掉旧值
      uni.removeStorageSync('knowledgeMySubjects')
      uni.removeStorageSync('knowledgeCategoryUids')
      uni.removeStorageSync('knowledgeSubjectsCache')
      
      // 更新已选择考试类型状态
      this.hasSelectedExamType = true
      this.forceShowExamType = false
      
      // 计算并更新倒计时天数
      this.calculateCountdown(item.exam_time)
      
      // 从本地存储中恢复该考试类型对应的已保存科目
      const savedQuestionLibList = uni.getStorageSync('myQuestionLibList'+this.selectedCategoryUid)
      if (savedQuestionLibList && Array.isArray(savedQuestionLibList)) {
        this.myQuestionLibList = savedQuestionLibList
      } else {
        this.myQuestionLibList = []
      }
      
      // 调用获取题库菜单的方法
      this.fetchQuestionMenu()
      // 调用获取题库列表的方法
      await this.fetchQuestionList()
      // 关闭第一步弹窗
      this.showCategoryList = false
      // 同步 knowledgeCategoryUids，确保 review.vue / stats.vue 能拿到过滤条件
      this.syncKnowledgeCategoryUids(this.myQuestionLibList)
      // 方案A：有二级科目时自动弹出 subject-tabs-manager 的编辑弹窗
      if (autoOpenPopup) {
        this.showSubjectPopup = true
      }
    },
    // 同步科目ID列表到 knowledgeCategoryUids（供 review.vue / stats.vue 跨页面读取）
    syncKnowledgeCategoryUids(subjects) {
      const ids = (Array.isArray(subjects) ? subjects : [])
        .map((s) => s && (s.id || s.uid || s.value))
        .filter(Boolean)
      const extra = this.selectedCategoryUid ? [this.selectedCategoryUid] : []
      const merged = [...new Set([...extra, ...ids])]
      if (merged.length > 0) {
        uni.setStorageSync('knowledgeCategoryUids', merged)
      }
    },
    tl(url) {
			this.$func.navigatorTo(url)
		},
    // 轮播图点击：仅装修来源（带 link）才跳转，保留 imageConfig 轮播原有无跳转行为
    onSwiperClick(index) {
      const item = this.swiperList && this.swiperList[index]
      if (item && item.link) navigateDecorate(item.link, (u) => this.tl(u))
    },
    // 营销位点击：兼容装修数据(带 link 对象) 与 imageConfig 数据(带 url 字符串)
    onBannerClick(item) {
      if (!item) return
      if (item.link) {
        navigateDecorate(item.link, (u) => this.tl(u))
        return
      }
      if (item.url) {
        this.tl(item.url + (item.url.includes('?') ? '&' : '?') + 'exam_category_uid=' + this.selectedCategoryUid)
      }
    },
    // 区块外层样式（边距/圆角，读租户端该组件 styles 配置；未配置返回空对象无回归）
    sectionStyle(sec) {
      return buildSectionStyle(this.decoStylesMap && this.decoStylesMap[sec])
    },
    // 区块是否有可见内容（与各模板自身 v-if 条件一致）；search 在导航栏渲染、循环内无模板→恒 false
    sectionHasContent(sec) {
      switch (sec) {
        case 'search': return false
        case 'notice': return !!(this.decoNoticeList && this.decoNoticeList.length)
        case 'banner': return !!(this.swiperList && this.swiperList.length)
        case 'nav': return !!(this.decoMenuList && this.decoMenuList.length)
        case 'middle-banner': return !!(this.middleBanner && this.middleBanner.image)
        case 'middle-image': return !!(this.finalMiddleImageList && this.finalMiddleImageList.length >= 3)
        case 'menu-list': return !!(this.finalMenuTopList && this.finalMenuTopList.length)
        case 'grid-menu': return !!(this.finalMenuList && this.finalMenuList.length)
        case 'news': return !!(this.newsList && this.newsList.length)
        case 'blank': return !!this.decoBlank
        case 'ad': return !!(this.decoAd && this.decoAd.ad_unit_id)
        // exam-card / subject-tabs / stats 等恒渲染
        default: return true
      }
    },
    async fetchUserBasicInfo() {
	try {
		// 检查登录状态，未登录时不调用API
		if (!isUserLoggedIn()) {
			// 尝试从本地缓存获取用户信息
			const localUserInfo = getUserInfoSync()
			this.userInfoCache = localUserInfo;
			return;
		}
		
		// 登录状态下，优先从本地存储获取用户信息，因为登录成功后userInfo已保存到本地存储
		const localUserInfo = getUserInfoSync()
		if (localUserInfo && Object.keys(localUserInfo).length > 0) {
			this.userInfoCache = localUserInfo;
			return;
		}
		
		// 如果本地存储没有，尝试从API获取
		const userInfo = await getUserInfo(true); // 强制从 API 刷新
		if (userInfo && Object.keys(userInfo).length > 0) {
			this.userInfoCache = userInfo;
		} else {
			console.warn('无法获取用户信息');
			this.userInfoCache = {};
		}
	} catch (error) {
		console.error('获取用户信息失败:', error);
		// 发生错误时，尝试从本地存储获取
		const localUserInfo = getUserInfoSync()
		this.userInfoCache = localUserInfo;
	}
	},
    menuClick(index) {
		// 如果是切换到"我的"页面（index === 4），先检查登录状态
		// if (index === 4) {
		// 	// 使用统一的登录检查方法
		// 	if (!isUserLoggedIn()) {
		// 		// 未登录，跳转到登录页面
		// 		uni.navigateTo({
		// 			url: "/subpages/user/login"
		// 		})
		// 		return
		// 	}
		// 	// 已登录，刷新用户信息
		// 	this.fetchUserBasicInfo()
		// }
		
		this.currentIndex = index

		if (this.currentIndex === 4) {
        // 使用nextTick确保组件渲染完成后再调用方法
        this.$nextTick(() => {
          // 调用PageE组件的方法
          if (this.$refs.pageE) {
            this.$refs.pageE.fetchWebsiteConfig();
            // 获取未读消息数量
            this.$refs.pageE.fetchUnreadMessageCount();
          }
        })
		} else if (this.currentIndex === 1) {
        // 使用nextTick确保组件渲染完成后再调用方法
        this.$nextTick(() => {
          // 调用pageB组件的方法，传入当前选中的分类ID
          if (this.$refs.pageB) {
            this.$refs.pageB.fetchResourceList(this.selectedCategoryUid)
          }
        })
      }
	},

      // 最新资讯：文章列表接口拉取（失败/无数据时区块隐藏，不影响其他区块）
      fetchNews() {
        const limit = Math.min(Math.max(Number(this.newsLimit) || 5, 1), 10)
        this.$api.apiArticleList({ page_no: 1, page_size: limit }, { silentError: true }).then(res => {
          this.newsList = (res && res.data && res.data.lists) || []
        }).catch(() => {
          this.newsList = []
        })
      },
      // 压屏窗点击：装修 popup 走装修链接分发，home_tip 走原 url 拼接
      onLandscapeClick() {
        if (this.decoPopup) {
          if (this.decoPopup.link && this.decoPopup.link.path) {
            this.showLandscape = false
            navigateDecorate(this.decoPopup.link, this.tl)
          }
          return
        }
        if (this.tipList && this.tipList.url) this.tl('/' + this.tipList.url)
      },
      // 公告栏点击：跳转当前展示公告的链接（未配置链接不响应）
      onNoticeClick() {
        if (!this.decoNoticeList.length) return
        const cur = this.decoNoticeList[this.noticeIndex % this.decoNoticeList.length]
        if (cur && cur.link && cur.link.path) {
          navigateDecorate(cur.link, this.tl)
        }
      },
      // 点击公告栏：按 click_action 分支（popup 弹窗 / link 直接跳 / none 无），缺省 popup
      onNoticeItemClick(item) {
        const notice = item && typeof item === 'object' ? item : this.decoNoticeList[item]
        if (!notice) return
        const action = (this.decoNoticeCfg && this.decoNoticeCfg.click_action) || 'popup'
        if (action === 'none') return
        if (action === 'link') {
          if (notice.link && notice.link.path) navigateDecorate(notice.link, (u) => this.tl(u))
          return
        }
        this.currentNotice = notice
        this.showNoticeModal = true
      },
      // 关闭公告详情弹窗（自定义内容模式的单按钮）
      closeNoticeModal() {
        this.showNoticeModal = false
      },
      // 公告弹窗按钮：index 1（有链接时的“查看详情”）跳转，其余关闭（tn-modal click 回传 { index }）
      onNoticeModalBtn(e) {
        const index = e && typeof e === 'object' ? Number(e.index) : Number(e)
        const link = this.currentNotice && this.currentNotice.link
        if (index === 1 && link && link.path) {
          navigateDecorate(link, (u) => this.tl(u))
        }
        this.showNoticeModal = false
      },
      // 装修 tab 项 → 首页内嵌 tab 索引（0 做题 / 1 资源 page-b / 4 我的 page-e）；未命中返回 -1 走页面跳转
      decoTabMenuIndex(item) {
        if (!item || !item.path) return -1
        const map = {
          '/pages/index/index': 0,
          '/subpages/resource/resourceList': 1,
          '/pages/page/user': 4
        }
        return map[item.path] !== undefined ? map[item.path] : -1
      },
      // 装修 tab 是否为当前选中态（内嵌 tab 按 currentIndex 判定；外部页面项恒为非激活）
      isDecoTabActive(item) {
        const menuIndex = this.decoTabMenuIndex(item)
        if (menuIndex === -1) return false
        return this.currentIndex === menuIndex
      },
      // 装修 tab 当前态图标值（选中/未选中）
      decoIconValue(item) {
        return this.isDecoTabActive(item) ? item.selected : item.unselected
      },
      // 图标值含 '/' 视为图片 URL，否则为 tn-icon 字体图标名（与 tn-tabbar 判定一致）
      decoIconIsImage(item) {
        const v = this.decoIconValue(item)
        return !!v && String(v).indexOf('/') !== -1
      },
      decoIconClass(item) {
        const v = this.decoIconValue(item)
        return v ? 'tn-icon-' + v : ''
      },
      // 凸起圆光晕：把主题 hex 色转 rgba(alpha .5)，使 box-shadow 也跟随主题色
      decoCircleGlow(hex) {
        const m = /^#?([0-9a-f]{6})$/i.exec(String(hex || '').trim())
        if (!m) return 'rgba(0, 122, 255, 0.5)'
        const n = parseInt(m[1], 16)
        return `rgba(${(n >> 16) & 255}, ${(n >> 8) & 255}, ${n & 255}, 0.5)`
      },
      // 装修 tabbar 点击：内嵌 tab 走原 menuClick 联动，其余复用装修链接分发（带防抖的 navigatorTo）
      onDecoTabClick(item) {
        if (!item) return
        const menuIndex = this.decoTabMenuIndex(item)
        if (menuIndex !== -1) {
          this.menuClick(menuIndex)
          return
        }
        navigateDecorate(item.link, (u) => this.tl(u))
      },
      
      // 微信小程序分享功能 - 好友分享
      onShareAppMessage(res) {
        // 默认分享信息
        const shareInfo = {
          title: `${this.websiteShop_name} - ${this.selectedCategory || '答题平台'}`,
          path: '/pages/index/index',
          imageUrl: this.swiperList.length > 0 ? this.swiperList[0].image : ''
        }
        
        // 如果有选中的考试类型，添加到分享路径
        if (this.selectedCategoryUid) {
          shareInfo.path = `/pages/index/index?category_uid=${this.selectedCategoryUid}`
          shareInfo.title = `${this.websiteShop_name} - ${this.selectedCategory}`
        }
        
        return shareInfo
      },
      
      // 微信小程序分享功能 - 朋友圈分享
      onShareTimeline(res) {
        const shareInfo = {
          title: `${this.websiteShop_name} - ${this.selectedCategory || '答题平台'}`,
          query: '',
          imageUrl: this.swiperList.length > 0 ? this.swiperList[0].image : ''
        }
        
        // 如果有选中的考试类型，添加到分享查询参数
        if (this.selectedCategoryUid) {
          shareInfo.query = `category_uid=${this.selectedCategoryUid}`
        }
        
        return shareInfo
      },
      
      // 跳转到倒计时详情页
      navigateToCountdownDetail() {
        let targetUid = this.selectedCategoryUid
        // 优先从当前选中的 tab 科目拿 uid（二级科目）
        const curSub = this.myQuestionLibList && this.myQuestionLibList[this.current]
        if (curSub) {
          targetUid = curSub.value || curSub.uid || curSub.id || targetUid
        } else if (this.categoryList && this.categoryList.length) {
          // 回退：一级科目下找第一个有 exam_time 的子科目
          const topMatch = this.categoryList.find(c => c.value === this.selectedCategoryUid)
          if (topMatch && topMatch.children && topMatch.children.length) {
            const childWithExam = topMatch.children.find(ch => ch.exam_time)
            if (childWithExam) targetUid = childWithExam.value || childWithExam.uid
          }
        }
        uni.navigateTo({ url: '/subpages/countdown/detail?category_uid=' + targetUid })
      },
      
      // 科目管理弹窗方法
      // 关闭科目弹窗
      closeSubjectPopup() {
        this.showSubjectPopup = false
      },
      
      // 处理保存科目事件
      handleSubjectSave(subjects) {
        // 保存用户选择的科目到本地存储，确保下次打开应用时能记住选择
        uni.setStorageSync('myQuestionLibList'+this.selectedCategoryUid, subjects)
        // 同步到全局 key，供 knowledge/index 等跨页面读取
        uni.setStorageSync('knowledgeMySubjects', subjects)
        // 同步 knowledgeCategoryUids
        this.syncKnowledgeCategoryUids(subjects)
        
        // 更新本地科目列表
        this.myQuestionLibList = [...subjects]
        
        // 保存成功后更新顶部的scrollList
        this.updateScrollList()
        // 科目变化后按当前科目重算倒计时（exam_time 随科目不同）
        this.updateCountdownForSelectedCategory()
        
      },
      
      // 处理添加科目事件
      handleSubjectAdd(subject, subjects) {
        // 保存到本地存储
        uni.setStorageSync('myQuestionLibList'+this.selectedCategoryUid, subjects)
        uni.setStorageSync('knowledgeMySubjects', subjects)
        // 同步 knowledgeCategoryUids
        this.syncKnowledgeCategoryUids(subjects)
        // 更新本地科目列表
        this.myQuestionLibList = [...subjects]
        // 更新scrollList
        this.updateScrollList()
        // 科目变化后按当前科目重算倒计时
        this.updateCountdownForSelectedCategory()
      },
      
      // 处理删除科目事件
      handleSubjectRemove(index, subjects) {
        // 保存到本地存储
        uni.setStorageSync('myQuestionLibList'+this.selectedCategoryUid, subjects)
        uni.setStorageSync('knowledgeMySubjects', subjects)
        // 同步 knowledgeCategoryUids
        this.syncKnowledgeCategoryUids(subjects)
        // 更新本地科目列表
        this.myQuestionLibList = [...subjects]
        // 更新scrollList
        this.updateScrollList()
        // 科目变化后按当前科目重算倒计时
        this.updateCountdownForSelectedCategory()
      },
      fetchQuestionList() {
        // 添加加载状态
        this.loadingQuestionLib = true;
        // P1：缓存优先——先用上次缓存的题库列表渲染，避免白屏；随后异步刷新覆盖
        const qlCacheKey = 'home_questionLib_' + (this.selectedCategoryUid || '')
        const cachedLib = dataCache.get(qlCacheKey)
        if (Array.isArray(cachedLib)) {
          this.questionLibList = this.resolveQuestionLibList(cachedLib);
          if (this.myQuestionLibList.length === 0) {
            this.updateMyQuestionLibList();
          } else {
            this._reconcileLibraryUids();
            this.updateScrollList();
          }
        }
			this.$api.apiHotQuestionLib({
        category_uid: this.selectedCategoryUid,
        is_show: 1,
				page_no: 1,
				page_size: 20
			}, { silentError: true }).then((res) => {
				// 检查API返回的数据结构是否正确，增加兼容性处理
				let libraryList = [];
				if (res && res.code === 1 && res.data && Array.isArray(res.data.lists)) {
				  libraryList = res.data.lists;
				}
				// 缓存题库原始列表（持久化）
				if (libraryList.length) dataCache.set(qlCacheKey, libraryList, 10 * 60 * 1000, true);
				// 根据 category 层级智能选择数据源：有二级用二级 category，无二级用 library
				this.questionLibList = this.resolveQuestionLibList(libraryList);
              
              // 只有当myQuestionLibList为空时，才设置默认值
              // 如果已经有保存的科目列表，则保留不变
              if (this.myQuestionLibList.length === 0) {
                // 默认选中前1个题库到myQuestionLibList
                this.updateMyQuestionLibList();
              } else {
                // 已有缓存：按新 questionLibList 补 library_uid 字段（旧缓存可能没有）
                this._reconcileLibraryUids();
                this.updateScrollList();
              }
			}).catch((error) => {
				// API调用失败时，使用默认数据
				console.error('获取题库列表失败:', error)
				this.firstScreenError = true
				this.questionLibList = this.resolveQuestionLibList([]);
				// 只有当myQuestionLibList为空时，才设置默认值
              // 如果已经有保存的科目列表，则保留不变
              if (this.myQuestionLibList.length === 0) {
                // 默认选中前1个题库到myQuestionLibList
                this.updateMyQuestionLibList();
              } else {
                // 已经有保存的科目列表，更新scrollList以确保UI正确显示
                this.updateScrollList();
              }
			}).finally(() => {
              // 移除加载状态
              this.loadingQuestionLib = false;
              
              // 题库列表加载完成后，加载统计数据
              this.fetchLibraryStats();
              // 题库/科目列表就绪后重算倒计时，避免选完考试类型仍停留在 0 天
              this.updateCountdownForSelectedCategory();
            });
		},

    /**
     * 旧缓存兜底：myQuestionLibList 里的科目可能没有 library_uid 字段（之前版本），
     * 按 questionLibList（刚从后端 categoryTree 拿到，已带 library_uid）按 id 匹配回填，
     * 然后同步 storage，保证后续页面用的都是正确的 library_uid。
     */
    _reconcileLibraryUids() {
      if (!this.myQuestionLibList.length || !this.questionLibList.length) return;
      // 构建 category.id → library_uid 映射
      const uidMap = {};
      for (const q of this.questionLibList) {
        const k = q.id || q.value || q.uid;
        if (k && q.library_uid) uidMap[k] = q.library_uid;
      }
      let changed = false;
      this.myQuestionLibList = this.myQuestionLibList.map((s) => {
        const k = s.id || s.uid;
        if (k && !s.library_uid && uidMap[k]) {
          changed = true;
          return { ...s, library_uid: uidMap[k] };
        }
        return s;
      });
      if (changed) {
        uni.setStorageSync('myQuestionLibList'+this.selectedCategoryUid, this.myQuestionLibList);
        // 同步全局 storage
        const curLib = this.myQuestionLibList[this.current] || this.myQuestionLibList[0];
        const curLibUid = curLib && (curLib.library_uid || curLib.uid || curLib.id);
        if (curLibUid) uni.setStorageSync('knowledgeCurrentSubjectUid', curLibUid);
        uni.setStorageSync('knowledgeMySubjects', this.myQuestionLibList);
      }
    },

    /**
     * 根据当前 category 的层级决定 questionLibList 数据源：
     * - 若 selectedCategoryUid 对应的 category 有 children（是一级节点）→ 用 children 作为可选科目（二级优先）
     * - 若无 children（是叶子节点）→ 用 library 表数据
     * - 兜底 → defaultQuestionLibList
     */
    resolveQuestionLibList(libraryList) {
      const category = this.findCategoryByUid(this.categoryList, this.selectedCategoryUid);
      const children = category && Array.isArray(category.children)
        ? category.children.filter((c) => c && (c.uid || c.value))
        : [];
      if (children.length > 0) {
        // 有二级 category → 用 children 作为主/公共科目（后端已带 is_public 字段）
        return children.map((c) => ({
          ...c,
          id: c.uid || c.value || '',
          // library_uid 用于统计接口和每日一练跳转（后端 categoryTree 已追加）
          library_uid: c.library_uid || '',
          name: c.label || c.title || c.name || '未命名科目',
          exam_time: c.exam_time,
          parent_uid: category && category.uid ? category.uid : '',
          is_public: Number(c.is_public) || 0,
          _source: 'category'
        }));
      }
      // 叶子节点（二级 category 或无子级的一级）→ 用 library
      if (libraryList.length > 0) {
        return libraryList.map((item) => ({
          ...item,
          id: item.id || item.uid || '',
          library_uid: item.uid || item.library_uid || '',
          name: item.name || item.title || '未命名科目',
          exam_time: item.exam_time,
          category_uid: item.category_uid,
          _source: 'library'
        }));
      }
      return this.defaultQuestionLibList;
    },

    // 递归在 category 树中查找指定 uid 的节点
    findCategoryByUid(list, uid) {
      if (!Array.isArray(list) || !uid) return null;
      for (const item of list) {
        if (item.uid === uid || item.value === uid) return item;
        if (Array.isArray(item.children)) {
          const found = this.findCategoryByUid(item.children, uid);
          if (found) return found;
        }
      }
      return null;
    },

    /**
     * questionLibList 替换为 children（二级 category）后，清理 myQuestionLibList 中不匹配的旧 uid。
     * 解决 storage 里存的是 library uid，现在 questionLibList 变成 category children 的对不上问题。
     */
    reconcileMySubjects() {
      if (!this.questionLibList || this.questionLibList.length === 0) return;
      const validIds = new Set(
        this.questionLibList
          .map((s) => s && (s.id || s.uid))
          .filter(Boolean)
      );
      let reconciled = this.myQuestionLibList.filter(
        s => s && validIds.has(s.id || s.uid)
      );
      // 如果清理后为空，取 questionLibList 前 2 个自动选中
      if (reconciled.length === 0) {
        reconciled = this.questionLibList.slice(0, 2);
      }
      this.myQuestionLibList = reconciled;
      const storageKey = 'myQuestionLibList' + this.selectedCategoryUid;
      uni.setStorageSync(storageKey, reconciled);
      uni.setStorageSync('knowledgeCategoryUids', reconciled.map((s) => s.id || s.uid).filter(Boolean));
      this.updateScrollList();
    },
			
			// 更新我的题库列表，默认选中前1个并保存到本地存储
			updateMyQuestionLibList() {
				// 清空当前我的题库列表
				this.myQuestionLibList = []
				
				// 只选中前1个题库
				const selectedCount = Math.min(1, this.questionLibList.length)
				for (let i = 0; i < selectedCount; i++) {
					// 添加题库到我的题库列表
					// 必须保留 library_uid 等字段：统计接口与每日一练都用 library_uid，
					// 只存 id/name 会导致统计接口传入科目 uid 而查不到题库
					this.myQuestionLibList.push({
						...this.questionLibList[i],
						id: this.questionLibList[i].id || this.questionLibList[i].uid,
						library_uid: this.questionLibList[i].library_uid || '',
						name: this.questionLibList[i].name || this.questionLibList[i].title
					})
				}
				
				// 保存默认科目到本地存储，确保其他页面能读取到
				if (this.myQuestionLibList.length > 0 && this.selectedCategoryUid) {
					uni.setStorageSync('myQuestionLibList'+this.selectedCategoryUid, this.myQuestionLibList)
					uni.setStorageSync('knowledgeMySubjects', this.myQuestionLibList)
					// 同步 knowledgeCategoryUids
					this.syncKnowledgeCategoryUids(this.myQuestionLibList)
				}
				
				// 根据选中的题库更新scrollList
				this.updateScrollList()
				// 调用fetchQuestionMenu加载默认题库菜单
				this.fetchQuestionMenu()
			},
			
			// 根据选中的题库更新scrollList
			updateScrollList() {
				// 确保myQuestionLibList是数组
				if (!Array.isArray(this.myQuestionLibList)) {
					this.scrollList = []
					return
				}
				
				// 根据myQuestionLibList生成scrollList
				this.scrollList = this.myQuestionLibList.map((subject) => ({
					name: subject.name
				}))
				
				// 确保current索引在有效范围内
				if (this.current >= this.scrollList.length) {
					this.current = Math.max(0, this.scrollList.length - 1)
				}
			},
      // 获取题库整体统计数据
			async fetchLibraryStats() {
				try {
					// 初始化默认值
					let stats = {
						eliminated_errors: 0,
						total_questions: 0,
						total_errors: 0,
						overall_accuracy: 0,
						total_answers: 0,
					};

					const uid = this.resolveStatsLibraryUid();

					if (!uid) {
						console.warn('[首页] 没有选中的题库，使用默认统计数据');
						this.overallStats = stats;
						return;
					}

					// 同一题库请求进行中，避免 onShow / 题库列表加载完成等多处触发重复请求
					const uidKey = String(uid);
					if (this.statsLoadingUid === uidKey) return;
					this.statsLoadingUid = uidKey;
					const seq = ++this.statsReqSeq;

					try {
						// 调用API获取统计数据：500/网络抖动时重试一次，避免瞬时故障把数据打成 0
						let res = null
						for (let attempt = 0; attempt < 2; attempt++) {
							try {
								res = await this.$api.apiQuestionLibraryStats({uid: uid}, { silentError: true });
								break
							} catch (e) {
								if (attempt === 1) throw e
								await new Promise(resolve => setTimeout(resolve, 400))
							}
						}
						// 切换科目后旧响应直接丢弃
						if (seq !== this.statsReqSeq) return;
						if (res && res.code === 1 && res.data) {
							stats = {
								eliminated_errors: res.data.eliminated_errors || 0,
								total_questions: res.data.total_questions || 0,
								total_errors: res.data.total_errors || 0,
								overall_accuracy: res.data.overall_accuracy || 0,
								total_answers: res.data.total_answers || 0,
							};
						} else {
							console.warn('[首页] 统计数据加载失败:', res && res.msg);
							// 保留上一次成功结果，避免失败时把统计刷成 0
							return
						}
					} catch (apiErr) {
						// 统计数据属于非关键数据，失败保持上一次结果即可
						if (seq === this.statsReqSeq) console.warn('[首页] 统计数据API调用失败:', apiErr);
						return
					} finally {
						if (this.statsLoadingUid === uidKey) this.statsLoadingUid = '';
					}

					if (seq !== this.statsReqSeq) return;
					// 更新统计数据
					this.overallStats = stats;
				} catch (err) {
					console.error('[首页] 统计数据加载失败:', err);
					// 统计数据加载失败，使用默认值
					this.overallStats = {
						eliminated_errors: 0,
						total_questions: 0,
						total_errors: 0,
						overall_accuracy: 0,
						total_answers: 0,
					};
				}
			},

			// 解析当前选中科目的题库 uid：优先 library_uid；
			// 旧缓存缺 library_uid 时从题库列表 / 分类树回填，避免把科目 uid 当题库 uid 请求导致接口报错
			resolveStatsLibraryUid() {
				const currentLibrary = this.myQuestionLibList[this.current] || this.myQuestionLibList[0];
				if (!currentLibrary) return '';
				if (currentLibrary.library_uid) return currentLibrary.library_uid;

				const key = currentLibrary.id || currentLibrary.uid;
				// 1. 从题库列表（后端 categoryTree 已带 library_uid）按 id 匹配回填
				if (key) {
					const matched = (this.questionLibList || []).find(item => {
						const itemKey = item.id || item.value || item.uid;
						return itemKey && String(itemKey) === String(key) && item.library_uid;
					});
					if (matched) {
						currentLibrary.library_uid = matched.library_uid;
						if (this.selectedCategoryUid) {
							uni.setStorageSync('myQuestionLibList' + this.selectedCategoryUid, this.myQuestionLibList);
						}
						return matched.library_uid;
					}
					// 2. 从 categoryList 节点反查
					const matchedCat = this.findCategoryByUid(this.categoryList, key);
					if (matchedCat && matchedCat.library_uid) {
						currentLibrary.library_uid = matchedCat.library_uid;
						if (this.selectedCategoryUid) {
							uni.setStorageSync('myQuestionLibList' + this.selectedCategoryUid, this.myQuestionLibList);
						}
						return matchedCat.library_uid;
					}
				}

				// 3. 回退到科目标识（保持原有行为）
				return key || '';
			},
    },

  }
</script>

/* 全局样式 - 动画定义 */
<style lang="scss">
  @-webkit-keyframes bg {
    0% {
      background-position: 0 0;
    }
    100% {
      background-position: 0 -300rpx;
    }
  }
  
  @keyframes bg {
    0% {
      background-position: 0 0;
    }
    100% {
      background-position: 0 -300rpx;
    }
  }
</style>

<style lang="scss" scoped>
  /* 装修导航菜单（nav widget） */
  .deco-nav-wrap {
    margin: 0;
    background-color: #ffffff;
    border-radius: 12rpx;
    overflow: hidden;
    box-sizing: border-box;
  }
  /* 区块默认间距基线（类样式微信可靠生效；内联 :style 若生效会覆盖它，未生效时兜底 5px） */
  .deco-sec {
    margin: 0 5px 5px 5px;
  }
  /* 空白块 / 流量主广告（高度/背景由内联样式下发） */
  .deco-blank {
    width: 100%;
  }
  .deco-ad {
    width: 100%;
    overflow: hidden;
  }
  .deco-nav-swiper {
    width: 100%;
  }
  .deco-nav {
    padding: 12rpx 0;
    box-sizing: border-box;
  }
  .deco-nav__item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 12rpx 0;
    box-sizing: border-box;
  }
  .deco-nav__img {
    width: 64rpx;
    height: 64rpx;
  }
  .deco-nav__title {
    margin-top: 10rpx;
    font-size: 24rpx;
    color: #333;
  }

  /* 考试选择和倒计时样式 */
  .exam-section {
    margin: 0;
    padding: 10rpx;
    color  : #f0f9ff;
    border-radius: 12rpx;
    min-height: 120rpx;
    display: flex;
    align-items: stretch;
  }
  
  .exam-container {
    width: 100%;
    flex: 1;
    align-items: center;
  }
  
  .exam-title-section {
    display: flex;
    height: 100%;
    gap: 10rpx;
    align-items: flex-end;
  }
  
  .exam-title {
    font-size: 40rpx;
    font-weight: bold;
    flex-shrink: 0;
    white-space: nowrap;
  }
  
  .exam-select {
    font-size: 24rpx;
  }
  
  .exam-select-text {
    font-size: 28rpx;
    flex-shrink: 0;
    white-space: nowrap;
  }
  
  .exam-countdown {
    display: flex;
    justify-content: center;
    //竖向排列
    width: 113rpx;
    flex-direction: column;
    gap: 5rpx;
    border: 1rpx solid #f6f6f6;
    border-radius: 8rpx;
  }
  .libtablist {
    width: 100%;
    align-items: center;
    background-color: #ffffff;
    box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
    border-radius: 10rpx;
    margin-bottom: 0;
  }
  
  .countdown-label {
    font-size: 22rpx;
    color: #fff;
    padding: 4rpx 10rpx;
    border-radius: 8rpx;
  }
  
  .countdown-days {
    min-width: 113rpx;
    font-size: 24rpx;
    font-weight: bold;
    color: var(--theme-main, #42B476);
    background-color: #fff;
    padding: 4rpx;
    text-align: center;
    border-radius: 8rpx;
  }
  /* 自定义导航栏内容 start */
    .custom-nav {
      height: 100%;
      
      &__back {
        margin: auto 5rpx;
        font-size: 40rpx;
        margin-right: 10rpx;
        margin-left: 30rpx;
        /* 5% 的槽位小于 65rpx 头像，rpx 未压缩时会横向溢出压住搜索框 */
        flex: 0 0 auto;
        overflow: hidden;
      }
      
      &__title {
        flex-shrink: 0;
        margin-right: 10rpx;
        
        &-img {
          height: 60rpx;
          /* 导航条内容区仅 44px，rpx 放大时标题图会向下压住科目选择器 */
          max-height: 44px;
          max-width: 200rpx;
          display: block;
        }
        
        &-text {
          font-size: 32rpx;
          font-weight: 600;
          color: #FFFFFF;
          white-space: nowrap;
          max-width: 280rpx;
          overflow: hidden;
          text-overflow: ellipsis;
          
          &--dark {
            color: #333333;
          }
        }
      }
      
      &__search {
        flex-basis: 60%;
        width: 100%;
        height: 100%;
        
        &__box {
          width: 100%;
          height: 70%;
          padding: 10rpx 0;
          margin: 0 30rpx;
          border-radius: 60rpx 60rpx 0 60rpx;
          font-size: 24rpx;
          background-color: rgba(255,255,255,0.2);
          /* 样式模板变体（与租户端 search content.vue 同步）：default 保持上方叶形半透明胶囊 */
          &--capsule {
            justify-content: center;
            border-radius: 60rpx;
            background-color: #ffffff;
            color: #999999;
          }
          &--gray {
            border-radius: 60rpx;
            background-color: #f5f6fa;
            color: #aaaaaa;
          }
          &--outline {
            border-radius: 60rpx;
            background-color: transparent;
            border: 1rpx solid rgba(255,255,255,0.7);
            color: #ffffff;
          }
          &--square {
            border-radius: 16rpx;
            background-color: #ffffff;
            color: #999999;
          }
        }
        
        &__icon {
          padding-right: 10rpx;
          margin-left: 20rpx;
          font-size: 30rpx;
        }
        
        &__text {
          color: #FFFFFF;
          margin-left: 20rpx;
        }
        }
      }
    /* 自定义导航栏内容 end */
    
    /*logo start */
    .logo-image{
      width: 65rpx;
      height: 65rpx;
      max-width: 44px;
      max-height: 44px;
      position: relative;
    }
    .logo-pic{
      width: 65rpx;
      height: 65rpx;
      max-width: 44px;
      max-height: 44px;
      overflow: hidden;
      background-size: cover;
      background-repeat:no-repeat;
      // background-attachment:fixed;
      background-position:top;
      border-radius: 50%;
    }
    

  /* 信息展示 start */
  .tn-info {
    
    &__container {
      margin-top: 40rpx;
    }
    
    &__item {
      width: 48%;
      margin: 10rpx 0rpx;
      padding: 30rpx 20rpx;
      border-radius: 10rpx;
      
      &__left {
        
        &--icon {
          width: 60rpx;
          height: 60rpx;
          border-radius: 50%;
          font-size: 40rpx;
          margin-right: 15rpx;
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
            background-image: url(data:image/png;base64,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);
          }
        }
        
        &__content {
          font-size: 28rpx;
          
          &--data {
            margin-top: 5rpx;
            font-weight: bold;
          }
        }
      }
      
      &__right {
        &--icon {
          font-size: 30rpx;
          opacity: 0.5;
        }
      }
    }
  }
  .job-shadow{
      box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
      border-radius: 10rpx;
  }
  /* 信息展示 end */
  
  /* 图标容器16 start */
  .tn-cool-color-icon16{
    // background-image: -webkit-linear-gradient(135deg, #ED1C24, #FECE12);   16
    // background-image: linear-gradient(135deg, #ED1C24, #FECE12);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    -webkit-text-fill-color: transparent;
  }
    .icon16 {
      &__item {
        // width: 30%;
        background-color: #FFFFFF;
        border-radius: 10rpx;
        padding: 0rpx;
        margin: 0rpx;
        transform: scale(1);
        transition: transform 0.3s linear;
        transform-origin: center center;
        
        &--icon {
          width: 80rpx;
          height: 80rpx;
          font-size: 70rpx;
          border-radius: 50%;
          margin-bottom: 18rpx;
          position: relative;
          z-index: 1;
        }
      }
    }
  /* 图标容器16 end */
  
  /* 底部tabbar start*/
  .footerfixed{
   position: fixed;
   width: 100%;
   bottom: 0;
   z-index: 999;
   background-color: #FFFFFF;
   box-shadow: 0rpx 0rpx 30rpx 0rpx rgba(0, 0, 0, 0.07);
  }
  
  .tabbar {
    display: flex;
    align-items: center;
    min-height: 110rpx;
    justify-content: space-between;
    padding: 0;
    height: calc(110rpx + env(safe-area-inset-bottom) / 2);
    padding-bottom: calc(env(safe-area-inset-bottom) / 2);
  }
  
  .tabbar .action {
    font-size: 22rpx;
    position: relative;
    flex: 1;
    text-align: center;
    padding: 0;
    display: block;
    height: auto;
    line-height: 1;
    margin: 0;
    overflow: initial;
  }
  
  .tabbar .action .bar-icon {
    width: 100rpx;
    position: relative;
    display: block;
    height: auto;
    margin: 0 auto 10rpx;
    text-align: center;
    font-size: 42rpx;
    // line-height: 50rpx;
  }
  
  .tabbar .action .bar-icon image {
    width: 50rpx;
    height: 50rpx;
    display: inline-block;
  }
  
  .tabbar .action .bar-circle {
    position: relative;
    display: block;
    margin: -30rpx auto 10rpx;
    text-align: center;
    font-size: 52rpx;
    line-height: 90rpx;
    width: 90rpx !important;
    height: 90rpx !important;
    overflow: hidden;
    border-radius: 50%;
    box-shadow: 0rpx 0rpx 20rpx 0rpx rgba(231, 47, 140, 0.5);
  }
  
  .tabbar .action .bar-circle image {
    width: 60rpx;
    height: 60rpx;
    display: inline-block;
    margin: 15rpx auto 15rpx;
  }
  .business-content {
  display: flex;
  flex: 1;
  overflow: hidden;

  .left-panel {
    width: 160rpx;
    background-color: #f6f6f6;
    border-right: 1rpx solid #f6f6f6;

    .category-scroll {
      height: 100%;
      -webkit-overflow-scrolling: touch;
    }

    .category-item {
      padding: 30rpx 0;
      font-size: 28rpx;
      color: #333333;
      border-left: 4rpx solid transparent;
      transition: all 0.3s ease;
      text-align: center;

      &.active {
        background-color: #ffffff;
        color: var(--theme-main, #42B476);
        border-left-color: var(--theme-main, #42B476);
        font-weight: 1000;
      }

      &.category-item-hover {
        background-color: #ffffff;
      }
    }
  }

  .right-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    background-color: #ffffff;

    .content-scroll {
      height: calc(100% - 0rpx);
      padding: 20rpx 24rpx;
      box-sizing: border-box;
      -webkit-overflow-scrolling: touch;
    }

    .category-section {
      margin-bottom: 30rpx;
    }

    .section-title {
      font-size: 30rpx;
      font-weight: bold;
      color: #333333;
      margin-bottom: 20rpx;
      padding: 16rpx 0;
      border-bottom: 1rpx solid #f6f6f6;
    }

    .content-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20rpx 16rpx;
      background-color: #f6f6f6;
      border-radius: 8rpx;
      margin-bottom: 12rpx;
      transition: all 0.2s ease;

      &.content-item-hover {
        background-color: #f6f6f6;
        transform: scale(0.98);
      }

      .item-text {
        font-size: 28rpx;
        color: #333333;
        flex: 1;
      }

      .item-arrow {
        font-size: 40rpx;
        color: #a5a5a5;
        margin-left: 12rpx;
      }
    }
    }
  }

    /* 🎯 弹窗头部（对齐图1：白底 + 灰色字 + 灰色返回箭头 + 右占位） */
    .popup-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 88rpx;
      padding: 0 20rpx;
      background-color: #ffffff;
      border-bottom: 1rpx solid #F5F5F5;
    }
    .popup-header__back {
      width: 72rpx;
      height: 72rpx;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .popup-header__icon {
      font-size: 40rpx;
      color: #333333;
    }
    .popup-header__title {
      font-size: 32rpx;
      font-weight: 600;
      color: #1A1A1A;
    }
    .popup-header__placeholder {
      width: 72rpx;
    }

    /* 弹层内容区最高占视口 60%：内容少时贴合内容，内容多时由下方 scroll-view 内部滚动 */
    .popup-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      max-height: 60vh;
      background-color: #F8F7F8;
    }

    /* 🔍 搜索条（原型 .search-wrap + .tn-search） */
    .search-wrap {
      padding: 24rpx 32rpx;
      background-color: #ffffff;
      flex-shrink: 0;
    }
    .exam-search {
      display: flex;
      align-items: center;
      background-color: #F0F0F0;
      border-radius: 999rpx;
      padding: 14rpx 28rpx;
    }
    .exam-search__icon {
      font-size: 28rpx;
      color: #999999;
      margin-right: 16rpx;
      flex-shrink: 0;
    }
    .exam-search__input {
      flex: 1;
      font-size: 26rpx;
      color: #080808;
      background-color: transparent;
    }
    .exam-search__placeholder {
      color: #CCCCCC;
    }

    /* 💡 当前选择提示（原型 .current-exam-tip，图鸟蓝浅底） */
    .current-exam-tip {
      margin: 24rpx 32rpx 0;
      padding: 18rpx 28rpx;
      border-radius: 10rpx;
      background-color: #E6F9FF;
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }
    .current-exam-tip__emoji {
      font-size: 24rpx;
      margin-right: 12rpx;
      line-height: 1;
    }
    .current-exam-tip__label {
      font-size: 24rpx;
      color: #0198CC;
    }
    .current-exam-tip__name {
      font-size: 24rpx;
      color: #0198CC;
      font-weight: 600;
    }

    /* flex 子项 + min-height:0：父级 max-height 生效时能拿到确定高度，scroll-view 才会滚动；
       JS 实测内容高度后会用内联 height 覆盖（内容少时贴合内容） */
    .popup-scroll {
      flex: 1 1 auto;
      min-height: 0;
      -webkit-overflow-scrolling: touch;
    }

    /* 🎯 考试类型卡片列表（原型 .exam-list + .exam-item） */
    .exam-list {
      padding: 24rpx 32rpx 48rpx;
    }
    .exam-group-title {
      font-size: 22rpx;
      color: #999999;
      padding: 16rpx 8rpx;
      font-weight: 500;
    }
    .exam-item {
      display: flex;
      align-items: center;
      background-color: #ffffff;
      border-radius: 28rpx;
      padding: 32rpx;
      margin-bottom: 20rpx;
      box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.04);
      transition: all 0.15s ease;

      &.exam-item-hover {
        transform: scale(0.98);
        background-color: #FAFAFA;
      }

      &__icon {
        width: 88rpx;
        height: 88rpx;
        border-radius: 10rpx;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 28rpx;
        flex-shrink: 0;
      }

      &__icon-text {
        font-size: 44rpx;
        color: #ffffff;
        font-weight: 600;
        line-height: 1;
      }

      &__info {
        flex: 1;
        min-width: 0;
      }

      &__name-row {
        display: flex;
        align-items: center;
      }

      &__name {
        font-size: 28rpx;
        color: #080808;
        font-weight: 500;
      }

      &__hot {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #FF7043, #FF5252);
        color: #ffffff;
        font-size: 20rpx;
        padding: 2rpx 12rpx;
        border-radius: 999rpx;
        margin-left: 12rpx;
        font-weight: 500;
        flex-shrink: 0;
      }

      &__current {
        display: inline-flex;
        align-items: center;
        background-color: #E6F9FF;
        color: #0198CC;
        font-size: 22rpx;
        padding: 4rpx 20rpx;
        border-radius: 999rpx;
        margin-left: 12rpx;
        font-weight: 500;
        flex-shrink: 0;
      }

      &__sub {
        font-size: 22rpx;
        color: #999999;
        margin-top: 6rpx;
      }

      &__arrow {
        font-size: 28rpx;
        color: #CCCCCC;
        margin-left: 16rpx;
        flex-shrink: 0;
      }
    }

    /* 🔍 搜索无结果（原型 .empty-search） */
    .exam-empty-search {
      padding: 120rpx 48rpx;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;

      &__icon {
        font-size: 88rpx;
        color: #CCCCCC;
        margin-bottom: 24rpx;
        opacity: 0.6;
      }

      &__text {
        font-size: 24rpx;
        color: #999999;
      }
    }

    .empty-state {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 400rpx;
      font-size: 28rpx;
      color: #999999;
    }
    
    .empty-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 100rpx 0;
      width: 100%;
    }
    
    /* 加载状态样式 */
    .loading-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 200rpx;
    }

  /* 自定义导航栏样式 - 简单直接的布局 */
  .custom-navbar {
    position: relative;
    width: 100%;
    height: 88rpx;
    z-index: 999;
    background-color: var(--theme-main, #42B476);
  }
  
  .navbar-content {
    position: relative;
    width: 100%;
    height: 100%;
    padding: 0 30rpx;
  }
  
  /* 使用grid布局确保水平排列 */
  .navbar-content {
    display: grid !important;
    grid-template-columns: 120rpx 1fr 120rpx !important;
    align-items: center !important;
  }
  
  /* 直接设置每个元素的位置 */
  .navbar-left {
    grid-column: 1;
    display: flex;
    align-items: center;
  }
  
  .navbar-center {
    grid-column: 2;
    text-align: center;
  }
  
  .navbar-right {
    grid-column: 3;
    text-align: right;
  }
  
  .navbar-back-icon {
    font-size: 36rpx;
    margin-right: 10rpx;
  }
  
  .navbar-back-text {
    font-size: 28rpx;
  }
  
  .navbar-title {
    font-size: 36rpx;
    font-weight: bold;
  }
  
  .navbar-action-text {
    font-size: 32rpx;
    font-weight: 500;
  }
    
    .loading-text {
      margin-top: 20rpx;
      font-size: 28rpx;
      color: #999999;
    }
    
    /* 错误状态样式 */
    .error-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 100rpx 0;
      width: 100%;
    }
    
    .error-text {
      font-size: 28rpx;
      color: #ff4d4f;
      margin-bottom: 20rpx;
      text-align: center;
      padding: 0 40rpx;
    }
    
    /* 重试按钮样式 */
    .retry-button {
      margin-top: 20rpx;
      padding: 20rpx 40rpx;
    }

// 导航栏右侧图标样式
.nav-right {
  display: flex;
  align-items: center;
  gap: 12rpx;
  margin-right: 16rpx;

  .nav-icon {
    width: 40rpx;
    height: 40rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24rpx;
    color: #ffffff;
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transition: all 0.2s ease;

    &.hover-class {
      background-color: rgba(255, 255, 255, 0.3);
    }
  }
}

/* 科目管理弹窗样式优化 */
.subject-section {
  margin: 20rpx;
  padding: 30rpx;
  background-color: #ffffff;
  border-radius: 16rpx;
  box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, 0.08);
}

.section-title-text {
  font-size: 32rpx;
  font-weight: bold;
  color: #333333;
  margin-bottom: 12rpx;
  text-align: center;
}

.section-desc {
  font-size: 24rpx;
  color: #999999;
  margin-bottom: 30rpx;
  text-align: center;
}

/* 我的科目样式 */
.my-subjects {
  display: flex;
  flex-wrap: wrap;
  gap: 16rpx;
  padding: 0;
}

.subject-item {
  display: inline-flex;
  align-items: center;
  background-color: #f5f5f5;
  border-radius: 10rpx;
  padding: 16rpx 24rpx;
  font-size: 28rpx;
  color: #333333;
  position: relative;
}

.subject-item-text {
  margin-right: 20rpx;
}

.subject-item-delete {
  font-size: 24rpx;
  color: #999999;
  cursor: pointer;
  padding: 4rpx;
}

.empty-subjects {
  width: 100%;
  text-align: center;
  color: #999999;
  font-size: 26rpx;
  padding: 40rpx 0;
}

/* 全部科目样式 */
.all-subjects {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20rpx;
  padding: 0;
}

.subject-item-add {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  background-color: #ffffff;
  border: 2rpx solid #e5e5e5;
  border-radius: 12rpx;
  padding: 24rpx;
  font-size: 28rpx;
  color: #333333;
  cursor: pointer;
  transition: all 0.2s ease;
  
  &.hover-class {
    background-color: #f5f5f5;
  }
}

.subject-item-added {
  border-color: var(--theme-main, #42B476);
  color: var(--theme-main, #42B476);
}

.subject-item-add-icon {
  font-size: 24rpx;
  color: #999999;
}

.subject-item-added .subject-item-add-icon {
  color: var(--theme-main, #42B476);
}

/* 文本居中辅助类 */
.text-center {
  text-align: center;
}

/* 加载状态样式 */
.loading-question-lib {
  grid-column: 1 / -1;
  padding: 60rpx 0;
}

/* 空状态样式 */
.empty-question-lib {
  grid-column: 1 / -1;
  padding: 60rpx 0;
}  
  /* 科目管理弹窗样式 */
  /* 自定义导航栏右侧内容 */
  .custom-nav-right {
    padding-right: 20rpx;
  }
  
  /* 科目滚动容器 */
  .subject-scroll {
    height: 100%;
    padding-bottom: 20rpx;
  }
  
  /* 科目区域 */
  .subject-section {
    padding: 20rpx;
  }
  
  /* 区域标题 */
  .section-title-text {
    font-size: 32rpx;
    font-weight: bold;
    margin-bottom: 10rpx;
    color: #333;
  }
  
  /* 区域描述 */
  .section-desc {
    font-size: 24rpx;
    color: #999;
    margin-bottom: 20rpx;
  }
  
  /* 我的科目列表 */
  .my-subjects {
    padding: 10rpx 0;
  }
  
  /* 全部科目列表 */
  .all-subjects {
    padding: 10rpx 0;
  }
  
  /* 科目项 */
  .subject-item {
    position: relative;
    display: flex;
    align-items: center;
    padding: 15rpx 40rpx 15rpx 20rpx;
    background-color: #f0f0f0;
    border-radius: 30rpx;
    font-size: 28rpx;
    color: #333;
  }
  
  /* 科目项文本 */
  .subject-item-text {
    white-space: nowrap;
  }
  
  /* 科目项删除按钮 */
  .subject-item-delete {
    position: absolute;
    right: 10rpx;
    top: 50%;
    transform: translateY(-50%);
    width: 30rpx;
    height: 30rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgba(0, 0, 0, 0.1);
    border-radius: 50%;
    color: #999;
  }
  
  /* 添加科目项 */
  .subject-item-add {
    background-color: #fff;
    border: 1rpx solid #e0e0e0;
    padding: 15rpx 40rpx 15rpx 20rpx;
    transition: all 0.3s ease;
  }
  
  /* 添加科目项悬停效果 */
  .subject-item-add.hover-class {
    background-color: #f5f5f5;
    transform: scale(0.98);
  }
  
  /* 已添加的科目项 */
  .subject-item-added {
    background-color: #e8f5e9;
    border-color: #4caf50;
    color: #4caf50;
  }
  
  /* 科目项添加图标 */
  .subject-item-add-icon {
    position: absolute;
    right: 10rpx;
    top: 50%;
    transform: translateY(-50%);
    width: 30rpx;
    height: 30rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgba(0, 0, 0, 0.05);
    border-radius: 50%;
    color: #999;
  }
  
  /* 已添加科目项的图标 */
  .subject-item-added .subject-item-add-icon {
    background-color: #4caf50;
    color: #fff;
  }
  
  /* 空科目状态 */
  .empty-subjects {
    padding: 40rpx;
    font-size: 24rpx;
    color: #999;
    text-align: center;
    width: 100%;
  }
  // 数据统计区域 start
  .stats-section {
    margin: 0;
    position: relative; // 为奖杯图标提供定位基准
    
    // 奖杯图标样式（数据统计区域右上角）
    .stats-prize-icon {
      position: absolute;
      top: 10rpx;
      right: 10rpx;
      width: 44rpx;
      height: 44rpx;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 10;
    }
    
    .stats-grid {
      display: flex;
      justify-content: space-between;
	    background-color: #ffffff;
      border-radius: 10rpx;
      padding: 15rpx;
      
      gap: 10rpx;
      
      .stat-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16rpx;
        padding: 10rpx;
        border-radius: 12rpx;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        
        &.stat-item-hover {
          transform: translateY(-4rpx);
          box-shadow: 0 8rpx 24rpx rgba(0, 0, 0, 0.1);
        }
        
        .stat-value {
          font-size: 40rpx;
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
          font-size: 28rpx;
          letter-spacing: 1rpx;
        }
      }
    }
}
	/* 数据统计区域 end */

/* ==================== 骨架屏样式（微信官方骨架屏风格：灰块占位 + 微光动画） ==================== */
.sk-container {
  position: relative;
  box-sizing: border-box;
  min-height: 100vh;
  padding-bottom: 130rpx;
  background-color: #F5F6F8;
  overflow: hidden;
}

/* 灰块占位基础样式 + 微光动画（chiaroscuro） */
.sk-pseudo,
.sk-image,
.sk-line {
  background-color: #EBEDF0;
  animation: sk-chiaroscuro 1.4s ease-in-out infinite;
}
.sk-pseudo-circle {
  border-radius: 50%;
}
.sk-image {
  border-radius: 16rpx;
}
.sk-line {
  height: 28rpx;
  border-radius: 8rpx;
}

@keyframes sk-chiaroscuro {
  0%   { opacity: 1; }
  50%  { opacity: 0.55; }
  100% { opacity: 1; }
}

/* 顶部导航栏 */
.sk-navbar {
  background-color: #FFFFFF;
}
.sk-navbar__inner {
  display: flex;
  align-items: center;
  height: 88rpx;
  padding: 0 24rpx;
}
.sk-navbar__avatar {
  width: 64rpx;
  height: 64rpx;
  flex-shrink: 0;
}
.sk-navbar__search {
  flex: 1;
  display: flex;
  align-items: center;
  height: 60rpx;
  margin-left: 20rpx;
  padding: 0 24rpx;
  border-radius: 30rpx;
}
.sk-navbar__search-icon {
  width: 30rpx;
  height: 30rpx;
  flex-shrink: 0;
}
.sk-navbar__search-text {
  width: 180rpx;
  height: 26rpx;
  margin-left: 16rpx;
}

/* 轮播图 */
.sk-swiper {
  height: 340rpx;
  margin: 24rpx;
}

/* 考试科目 + 倒计时 */
.sk-exam {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8rpx 30rpx 20rpx;
}
.sk-exam__left {
  flex: 1;
  min-width: 0;
}
.sk-exam__title {
  width: 220rpx;
  height: 40rpx;
}
.sk-exam__select {
  width: 300rpx;
  height: 28rpx;
  margin-top: 16rpx;
}
.sk-exam__countdown {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-shrink: 0;
  margin-left: 20rpx;
}
.sk-exam__badge {
  width: 120rpx;
  height: 34rpx;
  border-radius: 8rpx;
}
.sk-exam__days {
  width: 90rpx;
  height: 42rpx;
  margin-top: 12rpx;
}

/* 科目切换 tabs */
.sk-tabs {
  display: flex;
  align-items: center;
  padding: 8rpx 24rpx;
}
.sk-tabs__list {
  flex: 1;
  display: flex;
  align-items: center;
  overflow: hidden;
}
.sk-tabs__item {
  width: 100rpx;
  height: 40rpx;
  margin-right: 24rpx;
  border-radius: 8rpx;
  flex-shrink: 0;
}
.sk-tabs__more {
  width: 44rpx;
  height: 44rpx;
  margin-left: 12rpx;
  flex-shrink: 0;
}

/* 数据统计 */
.sk-stats {
  display: flex;
  align-items: center;
  padding: 16rpx 30rpx 24rpx;
}
.sk-stats__item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.sk-stats__value {
  width: 150rpx;
  height: 46rpx;
}
.sk-stats__label {
  width: 110rpx;
  height: 24rpx;
  margin-top: 14rpx;
}

/* 中部 banner */
.sk-banner {
  height: 180rpx;
  margin: 0 24rpx 20rpx;
}

/* 功能菜单列表 */
.sk-menu {
  padding: 0 24rpx;
}
.sk-menu__item {
  display: flex;
  align-items: center;
  padding: 24rpx;
  margin-bottom: 20rpx;
  background-color: #FFFFFF;
  border-radius: 16rpx;
}
.sk-menu__icon {
  width: 80rpx;
  height: 80rpx;
  border-radius: 16rpx;
  flex-shrink: 0;
}
.sk-menu__text {
  flex: 1;
  min-width: 0;
  margin-left: 24rpx;
}
.sk-menu__title {
  width: 180rpx;
  height: 32rpx;
}
.sk-menu__desc {
  width: 260rpx;
  height: 24rpx;
  margin-top: 16rpx;
}
.sk-menu__arrow {
  width: 32rpx;
  height: 32rpx;
  flex-shrink: 0;
}

/* 图标宫格 */
.sk-grid {
  display: flex;
  align-items: center;
  margin: 0 24rpx;
  padding: 24rpx 0;
  background-color: #FFFFFF;
  border-radius: 16rpx;
}
.sk-grid__cell {
  flex: 1;
  display: flex;
  justify-content: center;
}
.sk-grid__icon {
  width: 88rpx;
  height: 88rpx;
}

/* 底部 tabbar */
.sk-tabbar {
  position: fixed;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 10;
  display: flex;
  align-items: center;
  height: 110rpx;
  background-color: #FFFFFF;
  box-shadow: 0 -2rpx 12rpx rgba(0, 0, 0, 0.04);
}
.sk-tabbar__item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.sk-tabbar__icon {
  width: 48rpx;
  height: 48rpx;
}
.sk-tabbar__label {
  width: 60rpx;
  height: 22rpx;
  margin-top: 12rpx;
}

/* PC 端骨架屏适配 */
@media (min-width: 750px) {
  .sk-container {
    max-width: 960px;
    margin: 0 auto;
  }

  .sk-tabbar {
    max-width: 960px;
    margin: 0 auto;
  }
}

/* ==================== PC 端适配样式 ==================== */

/* 基础容器样式 - 移动端 */
.template-screen {
  height: 100vh;
  overflow: auto;
  position: relative;
  z-index: 1;
  background-color: transparent !important;
}

/* 首页内容层：确保在 bg-contaniner (fixed + z-index:0) 之上。
   注意不能设 z-index：会生成层叠上下文，把弹层（tn-popup z-index 29091）困在 z-index:1 里，
   反而被同级的自绘 tabbar（z-index 999）盖住，导致底部弹层被遮挡。 */
.home-content {
  position: relative;
  background-color: transparent !important;
}

/* 首屏内联错误提示条 */
.home-error-tip {
  display: flex;
  align-items: center;
  margin: 5px;
  padding: 16rpx 20rpx;
  border-radius: 12rpx;
  background-color: #FFF3F3;
  color: #E83A30;
  font-size: 24rpx;
}

.home-error-tip__text {
  flex: 1;
  margin: 0 12rpx;
}

.home-error-tip__retry {
  font-weight: bold;
  text-decoration: underline;
}

/* PC 端容器：宽窗下内容列收成手机宽度并居中（与 1rpx=0.5px 的 375 基准配套） */
@media (min-width: 750px) {
  .template-screen {
    max-width: var(--app-column-width, 414px);
    margin: 0 auto;
  }

  /* 底部自绘导航是 .template-screen 的兄弟节点，需单独限宽居中，否则会横跨整屏 */
  .tabbar.footerfixed {
    left: 0;
    right: 0;
    margin: 0 auto;
    max-width: var(--app-column-width, 414px);
  }
  
  /* 轮播图只保留圆角：横向间距交给区块自身 margin，避免在 414 列里二次内缩 */
  .tn-swiper {
    border-radius: 16rpx;
    overflow: hidden;
  }
  
  /* 头部、考试卡、统计卡沿用手机端间距与布局；
     此前的 40rpx 水平内缩和网格内边距是为 960 宽桌面列准备的，会与手机列叠加 */
  
  /* PC 端卡片悬停效果 */
  .menu-box:hover {
    transform: translateY(-4rpx);
    box-shadow: 0 8rpx 24rpx rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
  }
  
  /* PC 端统计项悬停 */
  .stat-item:hover {
    transform: translateY(-4rpx);
    box-shadow: 0 8rpx 24rpx rgba(0, 0, 0, 0.1);
  }
  
  /* PC 端科目管理弹窗 */
  .subject-popup-content {
    max-width: 800px;
    margin: 0 auto;
  }
  
  /* PC 端科目列表网格 */
  .subject-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250rpx, 1fr));
    gap: 16rpx;
  }
}

/* 横屏模式优化 */
@media (orientation: landscape) and (max-width: 1024px) {
  .exam-container {
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
  }
  
  .stats-grid {
    display: flex;
    flex-direction: row;
  }
}
  /* 胶囊banner*/
  .image-capsule{
    padding: 90rpx 0rpx;
    font-size: 40rpx;
    font-weight: 300;
    position: relative;
    border: 1px #ffffff solid;
    border-radius: 10rpx;
    margin: 0;
  }
  .image-piccapsule{
    background-size: cover;
    background-repeat:no-repeat;
    // background-attachment:fixed;
    background-position:top;
    border-radius: 10rpx;
    background-color: #FFFFFF;
  }
  /* 热门图片 start*/
  .image-tuniao1{
    padding: 165rpx 0rpx;
    font-size: 40rpx;
    font-weight: 300;
    position: relative;
    border-radius: 10rpx;
  }
  .image-tuniao2{
    padding: 80rpx 0rpx;
    font-size: 40rpx;
    font-weight: 300;
    position: relative;
    border-radius: 10rpx;
    margin-bottom: 15rpx;
  }
  .image-tuniao3{
    padding: 80rpx 0rpx;
    font-size: 40rpx;
    font-weight: 300;
    position: relative;
    border-radius: 10rpx;
  }
  .image-pic{
    background-size: cover;
    background-repeat:no-repeat;
    // background-attachment:fixed;
    background-position:top;
    border-radius: 10rpx;
    margin: 10rpx;
  }

  /* 装修样式模板变体（decoVariants）start */
  /* nav card：每项带浅色卡片底 */
  .deco-nav__item--card {
    background-color: #f7f8fa;
    border-radius: 12rpx;
  }
  /* exam-card card：白色卡片底，标题改深色 */
  .exam-section--card {
    background-color: #ffffff;
    box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
  }
  .exam-section--card .exam-title {
    color: #101010;
  }
  .exam-section--card .exam-select-text {
    color: #666666;
  }
  /* stats gradient：主色渐变卡，文字反白（需两级选择器压过 .stats-section .stats-grid 白底） */
  .stats-section .stats-grid--gradient {
    background: linear-gradient(135deg, var(--theme-main, #42b476), var(--theme-sub, #0fc18b));
  }
  .stats-section .stats-grid--gradient .stat-label {
    color: #ffffff;
  }
  /* menu-list 卡片基础样式（补齐卡片布局，确保白色背景/圆角/双列宽度稳定渲染） */
  .tn-info__item {
    width: 48.5%;
    box-sizing: border-box;
    padding: 24rpx 20rpx;
    margin-bottom: 20rpx;
    border-radius: 12rpx;
    background-color: #ffffff;
    color: #333333;
  }
  /* menu-list list：单列列表 */
  .tn-info__item--full {
    width: 100%;
  }
  /* grid-menu 宫格（tuniao-ui tn-grid + tn-grid-item） */
  .grid-menu__wrap {
    padding: 24rpx 12rpx;
    box-sizing: border-box;
  }
  .grid-menu__item {
    padding: 20rpx 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100%;
  }
  .grid-menu__title {
    margin-top: 12rpx;
    font-size: 28rpx;
    line-height: 1.4;
  }
  /* grid-menu circle/square 变体：渐变色块 + 白色图标 */
  .grid-menu__block-icon {
    width: 80rpx;
    height: 80rpx;
    border-radius: 50%;
    font-size: 44rpx;
  }
  .grid-menu__block-icon--square {
    border-radius: 16rpx;
  }
  /* 装修样式模板变体 end */

  /* 公告栏 notice start（图鸟 tn-row-notice 风格） */
  .notice-bar {
    display: flex;
    align-items: center;
    margin: 20rpx 0;
    padding: 16rpx 20rpx;
    background-color: #fdf6ec;
    border-radius: 10rpx;
    color: #e6a23c;
    font-size: 26rpx;
  }
  .notice-bar__icon {
    font-size: 30rpx;
    margin-right: 12rpx;
    flex-shrink: 0;
  }
  .notice-bar__body {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    height: 34rpx;
  }
  .notice-bar__text {
    height: 34rpx;
    line-height: 34rpx;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    animation: notice-fade 0.4s ease;
  }
  @keyframes notice-fade {
    from { opacity: 0; transform: translateY(10rpx); }
    to { opacity: 1; transform: translateY(0); }
  }
  .notice-bar__count {
    font-size: 22rpx;
    margin: 0 10rpx;
    opacity: 0.8;
    flex-shrink: 0;
  }
  .notice-bar__arrow {
    font-size: 24rpx;
    opacity: 0.6;
    flex-shrink: 0;
  }
  .notice-bar--card {
    background-color: #ffffff;
    box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
  }
  /* 公告栏 end */

  /* 最新资讯 news start（图鸟文章列表风格：标题栏蓝竖条 + 图文卡片） */
  .news-section {
    margin: 0;
  }
  .news-section__head {
    display: flex;
    align-items: center;
    padding: 0 10rpx 16rpx;
  }
  .news-section__bar {
    width: 8rpx;
    height: 32rpx;
    border-radius: 4rpx;
    margin-right: 12rpx;
  }
  .news-section__title {
    font-size: 32rpx;
    font-weight: bold;
    color: #ffffff;
    flex: 1;
  }
  .news-section__more {
    display: flex;
    align-items: center;
    font-size: 24rpx;
    color: rgba(255, 255, 255, 0.85);
  }
  .news-card {
    display: flex;
    background-color: #ffffff;
    border-radius: 10rpx;
    padding: 20rpx;
    margin-bottom: 16rpx;
  }
  .news-card--hover {
    transform: scale(0.98);
    opacity: 0.9;
  }
  .news-card__main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .news-card__title {
    font-size: 28rpx;
    font-weight: 600;
    color: #101010;
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    line-clamp: 2;
  }
  .news-card__desc {
    margin-top: 8rpx;
    font-size: 24rpx;
    color: #999999;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
  }
  .news-card__meta {
    margin-top: 12rpx;
    font-size: 22rpx;
    color: #999999;
    display: flex;
    align-items: center;
  }
  .news-card__meta-icon {
    margin: 0 6rpx 0 16rpx;
    font-size: 24rpx;
  }
  .news-card__img {
    width: 200rpx;
    height: 150rpx;
    border-radius: 10rpx;
    margin-left: 16rpx;
    flex-shrink: 0;
  }
  /* 最新资讯 end */

  /* menu-list gradient 变体：文字反白 */
  .tn-info__item--gradient .tn-info__item__left__content--title,
  .tn-info__item--gradient .tn-info__item__left__content--data {
    color: #ffffff;
  }
  .tn-info__item--gradient .tn-info__item__right--icon {
    color: #ffffff;
    opacity: 0.7;
  }

  /* 电脑端图标字号收一档：返回/箭头 40→32、搜索 28→24、考试类型图标 44→36、导航搜索 30→26 */
  @media (min-width: 750px) {
    .popup-header__icon {
      font-size: 32rpx;
    }

    .exam-search__icon {
      font-size: 24rpx;
    }

    .exam-item .item-arrow {
      font-size: 32rpx;
    }

    .exam-item__icon-text {
      font-size: 36rpx;
    }

    .custom-nav__search__icon {
      font-size: 26rpx;
    }

    /* 底部 tabbar 图标收一档：两侧 50→44，凸起圆内 52→46 / 图 60→52 */
    .tabbar .action .bar-icon {
      font-size: 38rpx;
    }

    .tabbar .action .bar-icon image {
      width: 44rpx;
      height: 44rpx;
    }

    /* 装修态图标用内联 font-size，需 !important 覆盖 */
    .tabbar .action .bar-icon [class*='tn-icon-'] {
      font-size: 44rpx !important;
      line-height: 44rpx !important;
    }

    .tabbar .action .bar-circle {
      font-size: 46rpx;
    }

    .tabbar .action .bar-circle image {
      width: 52rpx;
      height: 52rpx;
    }
  }
</style>
