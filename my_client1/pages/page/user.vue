<template>
  <!-- 页面根容器：Vue2 要求单一根节点，内含背景层 + 内容层 -->
  <view class="page-root" :style="themeVars">
    <!-- 背景层：fixed 全屏，独立于内容层 -->
    <view class="bg-contaniner" :class="bgContaninerClass" :style="decoPageBg"></view>

    <view class="page-e tn-safe-area-inset-bottom" :style="pageRootStyle">
    <!-- 顶部自定义导航 -->
	<view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
		<tn-nav-bar fixed alpha customBack pc-column>
		<view class="tn-flex tn-flex-col-center tn-flex-row-center ">
			<text class="tn-text-bold tn-text-xl tn-color-white">
			{{ projectName }}
			</text>
		</view>
		</tn-nav-bar>
	</view>

    <!-- 顶部背景：装修配置优先，回退默认渐变 -->
    <view class="top-backgroup" :style="topBgStyle"></view>

    <!-- 有装修数据时不再叠加页面左右 15px：区块间距完全由租户端配置的边距（sectionStyle）驱动，与编辑器画布同口径；
         整页无装修时保留原版 tn-margin-left/right（回退卡片自身无 margin，零回归） -->
    <view
      :class="decoWidgetList.length ? '' : 'tn-margin-left tn-margin-right'"
      :style="{paddingTop: vuex_custom_bar_height + 10 + 'px'}"
    >
      <!-- 区块按装修保存序渲染（与租户端画布拖拽顺序一致）：整页无装修时 orderedUserSections 返回原版默认顺序，零回归；
           用 block+key 而非 template v-for，编译后带 wx:key 消除 WXML 性能提示 -->
      <block v-for="(sec, secIdx) in decoRenderSections" :key="secIdx">
      <!-- 用户信息卡片（装修 user-info 完整配置驱动） -->
      <view
        v-if="sec === 'user-info' && decoUserInfoConf"
        class="tn-flex tn-flex-row-between tn-flex-col-center user-info-card"
        :style="userInfoSectionStyle"
      >
        <!-- user-info 自定义背景层（覆盖 page top-backgroup） -->
        <view class="user-info-bg" :style="userInfoBgStyle">
          <!-- 动画层 -->
          <view v-if="decoUserInfoConf.bg_type === 3 && decoUserInfoConf.bg_animate" class="tnwave waveAnimation">
            <view class="waveWrapperInner bgTop">
              <view class="wave waveTop" style="background-image: url('data:image/png;base64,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')" />
            </view>
            <view class="waveWrapperInner bgMiddle">
              <view class="wave waveMiddle" style="background-image: url('data:image/png;base64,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')" />
            </view>
            <view class="waveWrapperInner bgBottom">
              <view class="wave waveBottom" style="background-image: url('data:image/png;base64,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')" />
            </view>
          </view>
        </view>

        <!-- 左侧用户信息 -->
        <view class="tn-flex tn-flex-col-center tn-flex-row-left" style="position: relative; z-index: 1;">
          <!-- 头像 -->
          <view
            v-if="decoUserInfoConf.show_avatar"
            class="logo-pic tn-shadow"
            @click="handleAvatarClick"
          >
            <view class="logo-image" :style="avatarWrapStyle">
              <image
                class="avatar-img"
                :src="currentUserInfo.avatar || '/static/userinfo_avatar.png'"
                :style="avatarInnerStyle"
                mode="aspectFill"
              />
            </view>
          </view>

          <!-- 用户信息 -->
          <view class="tn-padding-left-sm">
            <!-- 未登录状态 -->
            <template v-if="!isUserLoggedIn()">
              <text class="tn-text-bold" :style="{ fontSize: rpxSize(decoUserInfoConf.nickname_fontsize), color: decoUserInfoConf.nickname_color }">
                游客
              </text>
			             <tn-button
                class="tn-margin-top-xs"
                shape="round"
                background-color="#FFFFFF"
                :color="mainColor"
                padding="6rpx 20rpx"
                width="auto"
                :style="{ fontSize: rpxSize(24), fontWeight: 'bold' }"
                @click="handleAvatarClick"
              >
                {{ decoUserInfoConf.login_btn_text }}
              </tn-button>
              <view class="tn-margin-top-xs">
                <text
                  class="tn-text-sm"
                  :style="{ color: decoUserInfoConf.nickname_color, opacity: 0.85 }"
                >
                  {{ decoUserInfoConf.login_prompt_text }}
                </text>
              </view>
            </template>

            <!-- 已登录状态 -->
            <template v-else>
              <!-- 昵称和会员状态 -->
              <view class="tn-flex tn-flex-row tn-flex-wrap tn-align-items-center" style="gap: 12rpx;">
                <text
                  v-if="decoUserInfoConf.show_nickname"
                  class="tn-text-bold"
                  :style="{ fontSize: rpxSize(decoUserInfoConf.nickname_fontsize), color: decoUserInfoConf.nickname_color, whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis', maxWidth: rpxSize(360) }"
                >
                  {{ currentUserInfo.nickname || currentUserInfo.account || currentUserInfo.mobile || currentUserInfo.sn || '登录用户' }}
                </text>
              </view>

              <!-- 编号和积分 -->
              <view
                class="tn-flex tn-flex-row tn-flex-wrap tn-align-items-center tn-margin-top-sm"
                @click="handleNumberClick"
                style="gap: 20rpx;"
              >
                <view v-if="decoUserInfoConf.show_sn && currentUserInfo.sn" class="tn-flex tn-flex-row tn-align-items-center">
                  <text class="tn-color-white tn-text-xs">
                    编号: {{ currentUserInfo.sn }}
                  </text>
                  <text class="tn-padding-left-xs tn-text-sm tn-icon-copy tn-color-white" />
                </view>
                <view v-if="decoUserInfoConf.show_integral" class="tn-flex tn-flex-row tn-align-items-center">
                  <text class="tn-color-white tn-text-xs">
                    {{ integralName }}：{{ currentUserInfo.integral || 0 }}
                  </text>
                </view>
              </view>
            </template>
          </view>
        </view>

        <!-- 右侧功能按钮 -->
        <view class="tn-flex tn-flex-row tn-align-items-center" style="position: relative; z-index: 1;">
          <!-- 消息按钮 -->
          <view
            v-if="decoUserInfoConf.show_msg_icon && isUserLoggedIn()"
            @click="tn('/subpages/user/message')"
            class="tn-flex tn-flex-row-center tn-flex-col-center"
            style="position: relative; width: 50rpx; height: 50rpx;"
          >
            <view :class="'tn-icon-' + decoUserInfoConf.msg_icon + ' tn-color-white'" style="font-size: 50rpx;" />
            <tn-badge
              v-if="unreadMessageCount > 0"
              :absolute="true"
              :translateCenter="true"
              backgroundColor="#FF3B30"
              fontColor="#FFFFFF"
              :radius="25"
              :fontSize="15"
            >
              {{ unreadMessageCount > 99 ? '99+' : unreadMessageCount }}
            </tn-badge>
          </view>

          <!-- 设置按钮 -->
          <view
            v-if="decoUserInfoConf.show_settings_icon && isUserLoggedIn()"
            @click="tn('/subpages/user/set')"
            class="tn-flex tn-flex-row-center tn-flex-col-center"
            style="width: 50rpx; height: 50rpx; margin-left: 20rpx;"
          >
            <view :class="'tn-icon-' + decoUserInfoConf.settings_icon + ' tn-color-white'" style="font-size: 50rpx;" />
          </view>
        </view>
      </view>

      <!-- notice：装修公告栏（复用 tn-notice-bar，多条轮播） -->
      <view v-if="sec === 'notice' && decoNoticeList.length" :style="sectionStyle('notice')">
      <tn-notice-bar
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
        @click="onUserNoticeClick($event)"
        @clickLeft="onUserNoticeClick($event || decoNoticeList[0])"
        @clickRight="onUserNoticeClick($event || decoNoticeList[0])"
      />
      </view>

      <!-- user-banner：装修个人中心广告图 -->
      <view v-if="sec === 'user-banner' && decoUserBanner" :style="sectionStyle('user-banner')" @click.stop="onUserBannerClick">
        <view
          class="image-piccapsule tn-shadow-blur"
          :style="'background-image:url('+ decoUserBanner.image + '); height:' + rpxSize(180) + ';'"
        >
          <view class="image-capsule" />
        </view>
      </view>

      <!-- banner：装修轮播广告（多图 swiper） -->
      <view v-if="sec === 'banner' && decoBannerList.length > 0" :style="sectionStyle('banner')">
        <tn-swiper
          :list="decoBannerList"
          :height="bannerRenderHeight"
          :effect3d="false"
          :title="true"
          mode="round"
          @click="onUserBannerSwiperClick"
        />
      </view>

      <!-- my-service：装修九宫格菜单（有装修数据优先，无则回退硬编码） -->
      <template v-if="sec === 'my-service'">
      <template v-if="decoMyServiceList && decoMyServiceList.length > 0">
        <view :style="sectionStyle('my-service')">
        <view class="tn-flex tn-flex-wrap tn-margin-top-xs tn-padding-sm job-shadow" style="background-color: #ffffff;">
          <block v-for="(item, index) in decoMyServiceList" :key="index">
            <view style="width: 25%;" @click.stop="onMyServiceClick(item)">
              <view class="tn-flex tn-flex-direction-column tn-flex-row-center tn-flex-col-center tn-padding-sm">
                <view class="tn-shadow-sm tn-flex tn-flex-row-center tn-flex-col-center" style="width: 76rpx; height: 76rpx; border-radius: 24rpx; overflow: hidden;">
						<!-- 字体图标（装修配置）：显式配色走纯色，未配色按 index 定色取渐变（与租户端预览同表，所见即所得） -->
                  <view
                    v-if="item.icon"
                    :class="item.iconColor
                      ? 'tn-icon-' + item.icon
                      : ['tn-cool-color-icon16', coolBgClass(index) + ' tn-icon-' + item.icon]"
                    :style="item.iconColor
                      ? 'color:' + item.iconColor + ';font-size:' + rpxSize(56) + ';line-height:' + rpxSize(60) + ';'
                      : 'font-size:' + rpxSize(56) + ';line-height:' + rpxSize(60) + ';'"
                  />
                  <image v-else :src="item.image" mode="aspectFill" style="width: 100%; height: 100%;" />
                </view>
                <view class="tn-color-black tn-text-md tn-text-center tn-margin-top-xs" :style="{ color: myServiceNameColor }">
                  <text class="tn-text-ellipsis">{{ item.title }}</text>
                </view>
              </view>
            </view>
          </block>
        </view>
        </view>
      </template>
      <template v-else>
        <!-- 更多信息：硬编码回退（装修数据就绪且确无配置时才显示，避免首帧闪变） -->
        <view v-if="decoLoaded && !decoWidgetList.length" class="tn-flex tn-flex-wrap tn-margin-top-xs tn-padding-sm job-shadow" style="background-color: #ffffff;">
          <block v-for="(item, index) in userTopList" :key="index">
            <view style="width: 25%;" @click.stop="handleMenuClick(item)">
              <view class="tn-flex tn-flex-direction-column tn-flex-row-center tn-flex-col-center tn-padding-sm">
                <view class="icon16__item--icon tn-flex tn-flex-row-center tn-flex-col-center">
                  <!-- 回退分支与装修分支/租户端预览同口径：按 index 定色渐变 + 70rpx 图标尺寸（icon16__item--icon 在本项目无样式定义，需内联补齐） -->
                  <view class="tn-cool-color-icon16" :class="[coolBgClass(index) + ' tn-icon-' + item.icon]" style="font-size: 70rpx; line-height: 80rpx;" />
                </view>
                <view class="tn-color-black tn-text-md tn-text-center" :style="{ color: myServiceNameColor }">
                  <text class="tn-text-ellipsis">{{ item.title }}</text>
                </view>
              </view>
            </view>
          </block>
        </view>
      </template>
      </template>

      <!-- 更多信息（装修 user-menu：每个实例一个独立卡片块，无配置时回退硬编码列表） -->
      <template v-if="sec === 'user-menu'">
      <template v-if="decoMoreInfoBlocks">
        <view
          v-for="(block, bi) in decoMoreInfoBlocks"
          :key="block.id"
          :style="blockMenuStyle(block)"
        >
          <tn-list-cell
            v-for="(item, index) in block.items"
            :key="index"
            :hover="true"
            :unlined="true"
            :radius="true"
            :font-size="30"
          >
            <button
              class="tn-flex tn-flex-col-center tn-button--clear-style"
              :open-type="moreInfoOpenType(item)"
              @tap="onMoreInfoClick(item)"
            >
              <view
                class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
                :style="{color: item.icon_color || mainColor}"
              >
                <view :class="'tn-icon-' + item.icon" />
              </view>
              <view class="tn-margin-left-sm tn-flex-1">
                {{ moreInfoTitle(item) }}
              </view>
              <view
                v-if="moreInfoRight(item)"
                class="tn-margin-left-sm tn-color-wallpaper tn-text-sm tn-padding-left-xs tn-padding-right-xs tn-bg-gray--light tn-round"
              >
                {{ moreInfoRight(item) }}
              </view>
              <view v-else class="tn-color-gray tn-icon-right" />
            </button>
          </tn-list-cell>
        </view>
      </template>
      <template v-else-if="decoLoaded">
      <!-- 更多信息-->
      <view v-if="!decoWidgetList.length" class="tn-margin-top">
		<tn-list-cell v-if="currentUserInfo.is_admin == 1"
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="tn('/subpages/examEdit/index?uid=' + questionLibrary)"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-edit-write-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              试题管理
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="handleIntegralClick"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-funds-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              {{ integralName }}明细
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="tn('/subpages/examOther/questionRank')"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-trophy-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              刷题排行榜
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="handleCountdownClick"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-time-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              我的倒计时
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="tn('/subpages/common/serviceQrCode')"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-plane-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              商务合作
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="tn('/subpages/common/helpList')"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-ticket-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              在线帮助
            </view>
            <view class="tn-color-gray tn-icon-right" />
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="tn('/subpages/common/update')"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-message-fill" />
            </view>
            <view
              class="tn-flex tn-flex-row-between"
              style="width: 100%;"
            >
              <view class="tn-margin-left-sm">
                更新订阅
              </view>
              <view class="tn-color-gray tn-icon-right" />
            </view>
          </view>
        </tn-list-cell>
      </view>

      <view class="tn-margin-top">
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
        >
          <button
            class="tn-flex tn-flex-col-center tn-button--clear-style"
            open-type="contact"
          >
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-service-fill" />
            </view>
            <view
              class="tn-flex tn-flex-row-between"
              style="width: 100%;"
            >
              <view class="tn-margin-left-sm">
                在线客服
              </view>
              <view class="tn-color-gray tn-icon-right" />
            </view>
          </button>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
        >
          <button
            class="tn-flex tn-flex-col-center tn-button--clear-style"
            open-type="feedback"
          >
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-tip-fill" />
            </view>
            <view
              class="tn-flex tn-flex-row-between"
              style="width: 100%;"
            >
              <view class="tn-margin-left-sm">
                问题反馈
              </view>
              <view class="tn-color-gray tn-icon-right" />
            </view>
          </button>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="copyWechat()"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-tel-circle-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              技术热线
            </view>
            <view
              class="tn-margin-left-sm tn-color-wallpaper tn-text-sm tn-padding-left-xs tn-padding-right-xs tn-bg-gray--light tn-round"
            >
              {{ customerWechat }}
            </view>
          </view>
        </tn-list-cell>
        <tn-list-cell
          :hover="true"
          :unlined="true"
          :radius="true"
          :font-size="30"
          @tap="handleLoginOutClick"
        >
          <view class="tn-flex tn-flex-col-center">
            <view
              class="icon1__item--icon tn-flex tn-flex-row-center tn-flex-col-center"
              :style="{color: mainColor}"
            >
              <view class="tn-icon-my-simple-fill" />
            </view>
            <view class="tn-margin-left-sm tn-flex-1">
              {{ isUserLoggedIn() ? '退出登录' : '马上登录' }}
            </view>
            <view
              class="tn-margin-left-sm tn-color-wallpaper tn-text-sm tn-padding-left-xs tn-padding-right-xs tn-bg-gray--light tn-round"
            />
          </view>
        </tn-list-cell>
      </view>
      </template>
      </template>
      </block>
    </view>

    <view class="tn-text-center tn-margin-top-xl tn-padding-bottom">
      <view>
        <text class="tn-icon-copyright" />
        <text >
          {{ copyright }}
        </text>
      </view>
    </view>
    <view class="tn-tabbar-height" />
  </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import messageApi from '@/util/api/message.js'
	import { clearUserInfo, isUserLoggedIn, getUserInfo, getUserInfoSync, navigateToLogin } from '@/util/userStore.js'
	import { parseDecorateMeta, parseDecorateList, mapNavToMenu, mapSingleBanner, mapBannerToSwiper, mapNotice, mapUserMenu, navigateDecorate, fullImage, buildSectionStyle, orderedUserSections, coolBgClass } from '@/util/decorate.js'
	import { CONTENT_MAX_WIDTH, getWindowWidth } from '@/util/pcScale.js'

	// 装修数据模块级缓存：PageE 由首页 v-if 重建，每次切到「我的」都会重新 mounted 并请求装修接口。
	// 缓存上一次解析结果，重建时首帧直接渲染装修版，消除「先硬编码、再闪变为装修版」；后续请求只做静默刷新。
	let decorateCache = null

	export default {
		name: 'PageE',
		mixins: [template_page_mixin],
		props: {
			user: {
				required: false,
				type: Object,
				default: () => ({})
			},
		},
		data() {
			const cache = decorateCache
			return {
				loginStatus: 2, // 1登录2未登录
				websiteConfig: null, // 网站配置信息
				projectName: '会员中心', // 项目名称
				unreadMessageCount: 0, // 未读消息总数
				userInfo: {}, // 用户信息，用于存储登录后的用户数据
				needRefresh: false, // 是否需要刷新数据
				questionLibrary: '', // 当前题库
				userTopList: [], // 菜单列表
				decoPageMeta: cache ? cache.meta : null, // 装修 page-meta（页面标题/背景配置）
				decoWidgetList: cache ? cache.list : [], // 装修 widget 原始数组（用于 sectionFlags 逻辑）
				decoStylesMap: cache ? cache.stylesMap : {}, // 装修各组件 styles（边距/圆角）映射，供 sectionStyle 使用
				// 装修数据是否已就绪：未就绪时不渲染任何装修区块（也不渲染硬编码回退），
				// 避免首帧先出现回退内容、接口返回后再闪变为装修版
				decoLoaded: !!cache,
			}
		},
		computed: {
			integralName() {
				return getApp().globalData.integralName || '积分'
			},
			// 使用计算属性实时获取globalData中的配置数据
			mainColor() {
				const color = getApp().globalData.mainColor;
				// 确保返回的是字符串类型，避免null或undefined
				return typeof color === 'string' && color.trim() !== '' ? color : '#42B476';
			},
			// 辅助色（由后台“前端风格”装修配置下发）
			subColor() {
				const color = getApp().globalData.subColor;
				return typeof color === 'string' && color.trim() !== '' ? color : '#0FC18B';
			},
			// 主色上的文字颜色（保证对比度）
			mainBtnColor() {
				const color = getApp().globalData.mainBtnColor;
				return typeof color === 'string' && color.trim() !== '' ? color : '#FFFFFF';
			},
			customerWechat() {
				return getApp().globalData.customerWechat || getApp().globalData.otherSettings?.customer_wechat || 'xxhw1314'
			},
			copyright() {
				return getApp().globalData.copyRight || getApp().globalData.otherSettings?.copyright || 'Copyright © 2025 exam-basic'
			},
			// 实时获取最新的用户信息，优先使用组件内的userInfo数据
			currentUserInfo() {
				// 如果组件内userInfo不为空，直接返回
				if (this.userInfo && typeof this.userInfo === 'object' && Object.keys(this.userInfo).length > 0) {
					return this.userInfo;
				}
				
				// 如果组件内userInfo为空，尝试从本地存储获取
				const localUserInfo = getUserInfoSync();
				if (localUserInfo && typeof localUserInfo === 'object' && Object.keys(localUserInfo).length > 0) {
					return localUserInfo;
				}
				
				// 如果本地存储也没有，尝试从globalData获取
				try {
					const app = getApp();
					if (app && app.globalData && app.globalData.userInfo && typeof app.globalData.userInfo === 'object' && Object.keys(app.globalData.userInfo).length > 0) {
						return app.globalData.userInfo;
					}
				} catch (error) {
					console.error('[currentUserInfo] 从globalData获取userInfo失败:', error);
				}
				
				// 如果都没有，返回空对象
				return {};
			},
			// bg-contaniner modifier class：动画→--animated 保留 ::before，静态→--custom 禁用动画
		bgContaninerClass() {
			const pm = this.decoPageMeta
			// 装修未就绪：按静态模式禁用纹理动画，避免首帧闪出动画层
			if (!pm) return this.decoLoaded ? '' : 'bg-contaniner--custom'
			return pm.animated ? 'bg-contaniner--animated' : 'bg-contaniner--custom'
		},
		// page-e 根容器背景样式：覆盖 page 默认灰色背景
		// 返回 CSS 字符串：:style 绑定标识符时编译器会原样写入插值，返回对象在小程序端不生效（同 decoPageBg 口径）
		pageRootStyle() {
			const pm = this.decoPageMeta
			if (!pm) return ''
			if (pm.animated || Number(pm.bg_type) === 1) {
				const c = pm.bg_color || (pm.animated ? this.mainColor : '')
				return c ? 'background-color:' + c + ';' : ''
			}
			return 'background-color:#ffffff;'
		},
		// 背景层样式：动画/静态色/静态图 三模式（返回 CSS 字符串，小程序端最稳）
		decoPageBg() {
			const pm = this.decoPageMeta
			if (!pm) {
				// 装修未就绪时背景层保持透明（露出页面灰底）：此处若铺主色，进页面会先看到整屏主题色再闪回正常页面
				if (!this.decoLoaded) return ''
				return 'background-color:' + this.mainColor + ';'
			}
			if (pm.animated) {
				let s = 'background-color:' + (pm.bg_color || this.mainColor) + ';'
				if (pm.bg_image) {
					s += 'background-image:url(' + fullImage(pm.bg_image) + ');background-size:cover;background-position:center top;background-repeat:no-repeat;'
				}
				return s
			}
			if (Number(pm.bg_type) === 2 && pm.bg_image) {
				return 'background-image:url(' + fullImage(pm.bg_image) + ');background-size:cover;background-position:center top;background-repeat:no-repeat;background-color:transparent;'
			}
			if (Number(pm.bg_type) === 1 && pm.bg_color) {
				return 'background-color:' + pm.bg_color + ';background-image:none;'
			}
			return 'background-color:' + this.mainColor + ';'
		},
		// 顶部 420rpx 区域：装修背景色 → 回退默认渐变（返回 CSS 字符串）
		topBgStyle() {
			const pm = this.decoPageMeta
			const defaultGradient = 'background:linear-gradient(180deg, ' + this.mainColor + ' 0%, ' + this.mainColor + '00 100%);'
			// 装修未就绪时不预铺主色渐变，避免顶部整块色带闪变
			if (!pm) return this.decoLoaded ? defaultGradient : 'background:transparent;'
			if (pm.animated) {
				const c = pm.bg_color || this.mainColor
				return 'background:linear-gradient(180deg, ' + c + ' 0%, ' + c + '00 100%);'
			}
			if (Number(pm.bg_type) === 1 && pm.bg_color) {
				const c = pm.bg_color
				return 'background:linear-gradient(180deg, ' + c + ' 0%, ' + c + '00 100%);'
			}
			if (Number(pm.bg_type) === 2) {
				return 'background:transparent;'
			}
			return defaultGradient
		},
		// 参与渲染的区块序列：按装修保存序（与租户端画布拖拽顺序一致）；整页无装修时返回原版默认顺序，零回归
		decoRenderSections() {
			// 首帧装修数据未就绪：不渲染区块，避免先展示硬编码回退再闪变为装修版
			if (!this.decoLoaded) return []
			return orderedUserSections(this.decoWidgetList)
		},
		// ====== 装修 widget 映射（type=2 个人中心专用组件） ======
		// my-service widget → 九宫格菜单 [{ image, title, link }]，空时回退硬编码 userTopList
		decoMyServiceList() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'my-service')
			if (!w) return null
			// disabled=1 或 enabled=0 → 不渲染
			if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return null
			const mapped = mapNavToMenu(w.content)
			return mapped && mapped.length > 0 ? mapped : null
		},
		// my-service 名称颜色（装修配置优先，留空回退主题色主色）
		myServiceNameColor() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'my-service')
			return ((w && w.content) || {}).name_color || this.mainColor
		},
		// user-banner widget → 单图广告 { image, link }
		decoUserBanner() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'user-banner')
			if (!w) return null
			if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return null
			return mapSingleBanner(w.content)
		},
		// user-info widget → 完整配置对象；enabled=0 时返回 null（回退硬编码）
		decoUserInfoConf() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'user-info')
			// 未找到 widget 时 c 为空对象，走下面同一套默认映射（保持原有外观）
			// disabled=1 是旧版隐藏字段的历史遗留：骨架组件不再据此回退，隐藏语义由 content.enabled（眼睛按钮）承担
			const c = (w && w.content) || {}
			if (w && Number(c.enabled) === 0) return null
			return {
				// 未登录样式
				login_btn_text: c.login_btn_text || '立即登录',
				login_prompt_text: c.login_prompt_text || '登录后查看更多功能',
				// 背景
				// bg_type：0=跟随页面背景(默认透明，同原版) 1=静态颜色 2=静态图片 3=动画背景
				bg_type: Number(c.bg_type) || 0,
				bg_color: c.bg_color || this.mainColor,
				bg_image: c.bg_image || '',
				bg_animate: Number(c.bg_animate) !== 0,
				// 头像
				avatar_size: c.avatar_size || '120rpx',
				avatar_style: c.avatar_style || 'circle',
				show_avatar: Number(c.show_avatar) !== 0,
				// 昵称
				nickname_fontsize: c.nickname_fontsize || '36rpx',
				nickname_color: c.nickname_color || '#FFFFFF',
				show_nickname: Number(c.show_nickname) !== 0,
				// 图标（装修可配，tn-icon 体系；默认与原小程序硬编码 notice/install 一致）
				msg_icon: c.msg_icon || 'notice',
				settings_icon: c.settings_icon || 'install',
				show_settings_icon: Number(c.show_settings_icon) !== 0,
				show_msg_icon: Number(c.show_msg_icon) !== 0,
				// 信息
				show_integral: Number(c.show_integral) !== 0,
				show_sn: Number(c.show_sn) !== 0,
				// 边距
				margin_top: c.margin_top || '-380rpx',
				padding: c.padding || '25rpx'
			}
		},
		// ====== user-info 辅助 computed ======
		// 头像样式统一返回「样式字符串」：微信对 :style 绑定 computed 返回的对象可能不生效（同 decorate.js buildSectionStyle 踩坑记录），
		// 一旦失效 <image> 会按小程序默认 320x240 渲染，被圆形容器裁切后看起来“被放得很大且模糊”
		// 头像外层容器样式（尺寸/圆角跟随装修配置）：.logo-image 类固定 120rpx + overflow hidden，
		// 不内联覆盖的话 avatar_size 配大也会被容器裁切，与租户端预览不一致
		avatarWrapStyle() {
			const conf = this.decoUserInfoConf
			if (!conf) return ''
			const size = conf.avatar_size || '120rpx'
			let radius = '50%'
			if (conf.avatar_style === 'rounded') radius = '16rpx'
			if (conf.avatar_style === 'square') radius = '4rpx'
			return this.rpxStyle('width:' + size + ';height:' + size + ';border-radius:' + radius + ';')
		},
		// 头像内层样式（尺寸由 .avatar-img 100% 跟随容器，这里只管圆角）
		avatarInnerStyle() {
			const conf = this.decoUserInfoConf
			if (!conf) return ''
			let radius = '50%'
			if (conf.avatar_style === 'rounded') radius = '16rpx'
			if (conf.avatar_style === 'square') radius = '4rpx'
			return this.rpxStyle('border-radius:' + radius + ';')
		},
		// user-info 卡片背景（四模式）；返回 CSS 字符串，避免 :style 绑定对象在小程序端失效
		userInfoBgStyle() {
			const conf = this.decoUserInfoConf
			if (!conf) return ''
			const bgType = conf.bg_type
			// 0/未设置：透明，透出页面 top-backgroup 纹理背景（与原小程序个人中心一致）
			if (!bgType) {
				return 'background:transparent;'
			}
			if (bgType === 2) {
				return conf.bg_image
					? 'background-image:url(' + fullImage(conf.bg_image) + ');background-size:cover;background-position:center;'
					: 'background:' + (conf.bg_color || this.mainColor) + ';'
			}
			// bgType === 1 静态色 / bgType === 3 动画模式：用底色作底色层（wave 层叠在上面）
			return 'background:' + (conf.bg_color || this.mainColor) + ';'
		},
		// user-info 外层样式：区块边距/圆角（sectionStyle）+ 组件自身的顶部偏移/内边距
		userInfoSectionStyle() {
			const conf = this.decoUserInfoConf || {}
			let css = buildSectionStyle(this.decoStylesMap && this.decoStylesMap['user-info'])
			// 覆盖 buildSectionStyle 的 margin-top:0，按组件配置上移卡片（负值）
			css += 'margin-top:' + (conf.margin_top || '-380rpx') + ';'
			css += 'padding:' + (conf.padding || '25rpx') + ';'
			return this.rpxStyle(css)
		},
		// ====== notice 公告栏 ======
		decoNoticeList() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'notice')
			if (!w) return []
			if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return []
			return mapNotice(w.content)
		},
		decoNoticeCfg() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'notice')
			return w && w.content ? w.content : {}
		},
		noticeTextList() {
			return this.decoNoticeList.map((item) => item.text)
		},
		noticeBarBg() {
			const c = this.decoNoticeCfg
			return c.bg_color || '#FDF6EC'
		},
		noticeBarFont() {
			const c = this.decoNoticeCfg
			return c.font_color || '#E6A23C'
		},
		noticeBarArrowColor() {
			const c = this.decoNoticeCfg
			return c.arrow_color && c.arrow_color !== 'auto' ? c.arrow_color : this.noticeBarFont
		},
		// ====== banner 轮播广告 ======
		decoBannerList() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'banner')
			if (!w) return []
			if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return []
			return mapBannerToSwiper(w.content)
		},
		decoBannerHeight() {
			const list = this.decoWidgetList || []
			const w = list.find((x) => x && x.name === 'banner')
			if (!w || !w.content) return 280
			if (w.content.variant === 'large') return 420
			if (w.content.variant === 'full') return 320
			return 280
		},
		// 宽窗下 banner 高度随内容列等比缩放，避免固定 rpx 高度在 414 列里被拉扁
		bannerRenderHeight() {
			const h = this.decoBannerHeight
			const w = getWindowWidth()
			if (w < 750) return this.rpxSize(h)
			return Math.round((Math.min(w, CONTENT_MAX_WIDTH) * h) / 750) + 'px'
		},
		// ====== user-menu 更多信息列表 ======
		// 新口径：每个实例=一行独立白卡（content 顶层单行字段）；存量多行 data[] 实例仍按旧卡片渲染；
		// 可添加多个实例=多行/多卡；disabled=1 / enabled=0 / 无可见项时跳过该实例，全部无内容返回 null → 回退硬编码列表
		decoMoreInfoBlocks() {
			const list = this.decoWidgetList || []
			const widgets = list.filter((x) => x && x.name === 'user-menu')
			if (!widgets.length) return null
			const isAdmin = this.currentUserInfo.is_admin == 1
			const isLogin = this.isUserLoggedIn()
			const blocks = []
			for (const w of widgets) {
				if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) continue
				const c = w.content || {}
				const gf = Number(c.group_filter) || 0
				let raw = Array.isArray(c.data) && c.data.length ? c.data : []
				// 旧数据：group_filter 仅用于旧混合分组兼容过滤
				if (raw.length && gf) raw = raw.filter((item) => !item.group || Number(item.group) === gf)
				// 新口径：无 data 且顶层有标题/图标 → 单行实例（字段名与行对象一致，打包成 data 走同一解析）
				if (!raw.length && (c.title || c.icon)) raw = [c]
				if (!raw.length) continue
				const mapped = mapUserMenu({ data: raw, enabled: 1 }, { isAdmin, isLogin })
				if (mapped && mapped.length) {
					blocks.push({ id: w.id || 'user-menu-' + blocks.length, items: mapped, styles: w.styles || null })
				}
			}
			return blocks.length > 0 ? blocks : null
		}
	},
	watch: {
			// 监听props中的user属性变化，及时更新组件内的userInfo
			user: {
				handler(newUser) {
					if (newUser && Object.keys(newUser).length > 0) {
						this.userInfo = { ...newUser };
						this.loginStatus = 1;
					}
				},
				deep: true,
				immediate: true
			}
		},
		// 组件生命周期 - 挂载完成
		mounted() {
			// 页面装修 page-meta（个人中心 type=2，免登录）
			this.fetchDecorateMeta()
			
			// 2. 获取当前题库
			this.questionLibrary = uni.getStorageSync('selectedCategoryUid') || '';
			
			// 3. 初始化用户信息：优先使用 props 传递的 user 属性
			if (this.user && Object.keys(this.user).length > 0) {
				this.userInfo = { ...this.user };
				this.loginStatus = 1;
			}

			// 1. 检查是否需要刷新数据（从其他页面返回时）
			if (this.needRefresh) {
				this.needRefresh = false
				this.handleRefresh()
			} else {
				// 2. 直接调用 updateUserInfo 获取最新的用户信息
				this.updateUserInfo()
			}
			// 调用 fetchUserMenu 获取菜单数据
			this.fetchUserMenu();
			// 获取未读消息数量
			this.fetchUnreadMessageCount();
		},
		// 页面显示时刷新用户信息（处理从登录页返回的情况）
		onShow() {
			// 延迟 100ms 执行，确保登录已完成
			setTimeout(() => {
				this.updateUserInfo()
				// 获取未读消息数量
				this.fetchUnreadMessageCount()
			}, 100)
		},
		// 组件销毁：清理装修加载看门狗，避免定时器回调写到已销毁实例
		beforeDestroy() {
			if (this._decoLoadTimer) {
				clearTimeout(this._decoLoadTimer)
				this._decoLoadTimer = null
			}
		},
		methods: {
			/**
			 * 区块外层样式（边距/圆角，读租户端该组件 styles 配置；未配置默认 5px，与首页 sectionStyle 同规则）
			 */
			sectionStyle(name) {
				return buildSectionStyle(this.decoStylesMap && this.decoStylesMap[name])
			},
			/** user-menu 卡片块外层样式：优先取本实例自己的 styles（单行化后每行一个实例，各实例边距可独立配置），
			 * 无则回退 name 映射；竖向间隙仅由下边距驱动（与全局单 margin 模型一致，去掉旧 tn-margin-top 叠加） */
			blockMenuStyle(block) {
				const s = (block && block.styles) || (this.decoStylesMap && this.decoStylesMap['user-menu'])
				return buildSectionStyle(s)
			},
			/** 按 index 取固定渐变色号类名（与租户端预览共用同一张映射表，供模板使用） */
			coolBgClass(index) {
				return coolBgClass(index)
			},
			/**
			 * 获取个人中心装修数据（type=2，免登录）：page-meta 背景 + widget 列表
			 * 请求失败/返回空时自动重试一次：否则一次抖动会让整轮会话都停在硬编码菜单上
			 */
			async fetchDecorateMeta(retried) {
				// 看门狗：接口迟迟不返回（弱网/超时）时最多让页面空白 3s，之后先渲染回退内容
				if (!retried && !this.decoLoaded) {
					this._decoLoadTimer = setTimeout(() => {
						if (!this.decoLoaded) {
							console.warn('[个人中心] 装修接口超时未返回，先渲染回退内容')
							this.decoLoaded = true
						}
					}, 3000)
				}
				try {
					const res = await this.$api.apiDecorate({ type: 2 }).catch((err) => {
						console.warn('[个人中心] 装修接口请求失败:', err)
						return null
					})
					if (res && res.data) {
						const meta = parseDecorateMeta(res.data)
						const list = parseDecorateList(res.data)
						// 各组件 styles（边距/圆角）映射，供模板 sectionStyle 使用
						const stylesMap = {}
						list.forEach((w) => { if (w && w.name) stylesMap[w.name] = w.styles || {} })
						this.decoPageMeta = meta
						this.decoWidgetList = list
						this.decoStylesMap = stylesMap
						this.decoLoaded = true
						if (this._decoLoadTimer) {
							clearTimeout(this._decoLoadTimer)
							this._decoLoadTimer = null
						}
						decorateCache = { meta, list, stylesMap }
						return
					}
					if (!retried) {
						setTimeout(() => this.fetchDecorateMeta(true), 800)
					} else {
						console.warn('[个人中心] 装修数据为空，回退硬编码菜单:', res)
						this.decoLoaded = true
					}
				} catch (e) {
					console.warn('[个人中心] 装修数据获取失败:', e)
					this.decoLoaded = true
				}
			},
			/**
			 * 获取网站配置信息
			 */
			async fetchWebsiteConfig() {
				try {
					// 从App.vue的globalData中获取配置信息
					const otherSettings = getApp().globalData.otherSettings
				} catch (error) {
					console.error('[fetchWebsiteConfig] 获取网站配置失败:', error)
				}
			},
			/**
			 * 页面跳转
			 * @param {string} url - 跳转地址
			 */
			tn(url) {
				this.$func.navigatorTo(url)
			},
			/**
			 * 处理菜单点击事件
			 * @param {Object} item - 菜单项数据
			 */
			handleMenuClick(item) {
				// 检查questionLibrary类型，确保正确获取uid
				let uid = '';
				if (typeof this.questionLibrary === 'object' && this.questionLibrary) {
					uid = this.questionLibrary.uid || '';
				} else if (typeof this.questionLibrary === 'string') {
					uid = this.questionLibrary;
				}
				
				// 构建完整URL
				let url = item.url;
				if (uid) {
					url += (url.includes('?') ? '&' : '?') + 'uid=' + uid;
				}
				
				// 调用跳转方法
				this.tn(url);
			},
			/** 装修 my-service 九宫格点击 → navigateDecorate 处理 link 对象 */
			onMyServiceClick(item) {
				if (!item) return
				// mapNavToMenu 映射后的结构带 link 字段
				if (item.link) {
					navigateDecorate(item.link, (u) => this.tn(u))
				} else if (item.url) {
					this.tn(item.url)
				}
			},
			/** 装修 user-menu 项点击 → 按 action 分派（contact/feedback 由 button open-type 唤起） */
			onMoreInfoClick(item) {
				if (!item) return
				const action = item.action || 'link'
				if (action === 'contact' || action === 'feedback') return
				if (action === 'copy_wechat') {
					this.copyWechat()
					return
				}
				if (action === 'login') {
					this.handleLoginOutClick()
					return
				}
				// link：替换 {questionLibrary} 占位符后跳转
				const link = item.link
				if (!link) return
				let resolved = link
				const raw = JSON.stringify(link)
				if (raw.indexOf('{questionLibrary}') !== -1) {
					const uid = (typeof this.questionLibrary === 'object' && this.questionLibrary)
						? (this.questionLibrary.uid || '')
						: (this.questionLibrary || '')
					try {
						resolved = JSON.parse(raw.replace(/\{questionLibrary\}/g, uid))
					} catch (e) {
						resolved = link
					}
				}
				navigateDecorate(resolved, (u) => this.tn(u))
			},
			/** user-menu 项 open-type（在线客服/问题反馈走微信按钮能力，其余为空） */
			moreInfoOpenType(item) {
				if (!item) return ''
				return item.action === 'contact' || item.action === 'feedback' ? item.action : ''
			},
			/** user-menu 项标题（dynamic_text=login_state 时按登录状态切换文案） */
			moreInfoTitle(item) {
				if (!item) return ''
				if (item.dynamic_text === 'login_state') {
					return this.isUserLoggedIn() ? '退出登录' : '马上登录'
				}
				return item.title || ''
			},
			/** user-menu 项右侧文案（静态 right_text 优先，dynamic_text=customer_wechat 时显示客服微信号） */
			moreInfoRight(item) {
				if (!item) return ''
				if (item.right_text) return item.right_text
				if (item.dynamic_text === 'customer_wechat') return this.customerWechat
				return ''
			},
			/** 装修 user-banner 广告图点击 */
			onUserBannerClick() {
				if (!this.decoUserBanner) return
				navigateDecorate(this.decoUserBanner.link, (u) => this.tn(u))
			},
			/** 装修 notice 公告栏点击 */
			onUserNoticeClick(e) {
				const list = this.decoNoticeList || []
				if (!list.length) return
				// tn-notice-bar 传入的是 index 或 item 对象
				const notice = typeof e === 'number' ? list[e % list.length] : (e && typeof e === 'object' ? e : list[0])
				if (!notice) return
				const cfg = this.decoNoticeCfg || {}
				if (cfg.click_action === 'link' && notice.link) {
					navigateDecorate(notice.link, (u) => this.tn(u))
				} else if (cfg.click_action !== 'none') {
					// popup 弹窗（默认）或无配置
					this.$tn.modal({
						title: cfg.popup_title || '公告',
						content: notice.popup_content || notice.text,
						showCancelButton: false,
						confirmText: cfg.popup_button_text || '知道了',
						confirmColor: cfg.popup_button_font_color || this.mainBtnColor,
						confirmBackground: cfg.popup_button_bg_color || this.mainColor
					})
				}
			},
			/** 装修 banner 轮播广告点击 */
			onUserBannerSwiperClick(item) {
				if (!item || !item.link) return
				navigateDecorate(item.link, (u) => this.tn(u))
			},
			async fetchUserMenu() {
				try {
					// 获取当前平台
					let client = 'wechat_mini'; // 默认值
					if (this.$func && typeof this.$func.currentPlatform === 'function') {
						client = this.$func.currentPlatform();
					}
					
					// 构建请求参数
					const requestParams = {
						type: 'image_menu',
						position: 'user_top',
						client: client
					};
					
					// 执行API调用
					if (this.$api && typeof this.$api.apiImageConfig === 'function') {
						const res = await this.$api.apiImageConfig(requestParams);
						
						// 处理响应数据
						if (res.code === 1 && res.data) {
							this.userTopList = Array.isArray(res.data) ? res.data : [];
						} else {
							this.userTopList = [];
						}
						
						// 强制更新视图
						this.$forceUpdate();
						
						return res;
					} else {
						this.userTopList = [];
						return Promise.reject(new Error('$api.apiImageConfig 方法不存在'));
					}
				} catch (error) {
					// 确保菜单数据为空数组，避免页面出错
					this.userTopList = [];
					this.$forceUpdate();
					
					return Promise.reject(error);
				}
			},
			/**
			 * 复制微信号
			 */
			copyWechat() {
				this.$func.setClipboardData(this.customerWechat)
			},
			/**
			 * 复制用户编号
			 * @param {string} sn - 用户编号
			 */
			copyUid(sn) {
				this.$func.setClipboardData(String(sn))
			},
			/**
			 * 处理头像点击事件
			 */
			handleAvatarClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/user/set');
				} else {
					navigateToLogin('/subpages/user/set');
				}
			},
			/**
			 * 处理编号点击事件
			 */
			handleNumberClick() {
				if (this.isUserLoggedIn() && this.currentUserInfo.sn) {
					this.copyUid(this.currentUserInfo.sn);
				}
			},
			/**
			 * 处理答题历史点击事件
			 */
			handleExamHistoryClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/examHistory/examinationHistory?uid=' + this.questionLibrary['uid']);
				} else {
					navigateToLogin('/subpages/examHistory/examinationHistory?uid=' + this.questionLibrary['uid']);
				}
			},
			/**
			 * 处理我的收藏点击事件
			 */
			handleCollectionClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/examCollection/questionCollection?uid=' + this.questionLibrary['uid']);
				} else {
					navigateToLogin('/subpages/examCollection/questionCollection?uid=' + this.questionLibrary['uid']);
				}
			},
			/**
			 * 处理我的错题点击事件
			 */
			handleErrorClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/examError/questionError?uid=' + this.questionLibrary['uid']);
				} else {
					navigateToLogin('/subpages/examError/questionError?uid=' + this.questionLibrary['uid']);
				}
			},
			/**
			 * 处理积分明细点击事件
			 */
			handleIntegralClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/integral/integralHistory');
				} else {
					navigateToLogin('/subpages/integral/integralHistory');
				}
			},
			/**
			 * 处理我的倒计时点击事件
			 */
			handleCountdownClick() {
				if (this.isUserLoggedIn()) {
					this.tn('/subpages/countdown/followList');
				} else {
					navigateToLogin('/subpages/countdown/followList');
				}
			},
			/**
			 * 处理页面刷新，用于onRefresh和needRefresh调用
			 */
			handleRefresh() {
				// 强制刷新用户信息
				this.updateUserInfo()
					.then(() => {
						// 刷新未读消息数量
						this.fetchUnreadMessageCount()
						// 强制更新视图
						this.$forceUpdate()
					})
				.catch((error) => {
						console.error('刷新页面数据失败:', error)
					})
			},
			/**
			 * 更新用户信息
			 */
			async updateUserInfo() {
				try {
					// 1. 获取 token
					const loginData = uni.getStorageSync('login');
					const app = getApp();
					
					// 兼容新旧版本的 token 存储格式
					let token = '';
					if (typeof loginData === 'string') {
						// 旧版本：直接存储 token 字符串
						token = loginData;
					} else if (loginData && typeof loginData === 'object' && loginData.token) {
						// 新版本：存储的是包含 token 的对象
						token = loginData.token;
					}
					
					// 记录更新开始
					
					// 2. 只要 token 存在，就尝试获取用户信息
					if (token && typeof token === 'string' && token.trim() !== '') {
						// 优先从服务器获取最新的用户信息（强制刷新）
						let userInfoFromServer = {};
						try {
							userInfoFromServer = await getUserInfo(true);
						} catch (serverError) {
							// 服务器获取失败时，从本地存储获取用户信息
							userInfoFromServer = getUserInfoSync()
						}
						if (userInfoFromServer && typeof userInfoFromServer === 'object' && Object.keys(userInfoFromServer).length > 0) {
							// 确保 integral 和 vip_state 字段存在，避免显示为 0 或 undefined
						const userInfoWithDefaults = {
							...userInfoFromServer,
							integral: userInfoFromServer.integral || 0,
							vip_state: userInfoFromServer.vip_state || 0,
							vip_endTime: userInfoFromServer.vip_endTime || null
						};
							
							// 使用展开运算符创建新对象，确保触发 Vue 响应式更新
							this.userInfo = { ...userInfoWithDefaults };
							this.loginStatus = 1;
						}
						else {
							// 如果服务器返回的用户信息为空，尝试从本地存储获取
							const localUserInfo = getUserInfoSync();
							if (localUserInfo && typeof localUserInfo === 'object' && Object.keys(localUserInfo).length > 0) {
								const userInfoWithDefaults = {
									...localUserInfo,
									integral: localUserInfo.integral || 0,
									vip_state: localUserInfo.vip_state || 0,
									vip_endTime: localUserInfo.vip_endTime || null
								};
								this.userInfo = { ...userInfoWithDefaults };
								this.loginStatus = 1;
							} else {
								// 本地也没有用户信息，但 token 存在，可能是 API 调用失败
								// 从 globalData 获取用户信息作为最后的降级方案
								const globalUserInfo = app.globalData?.userInfo || {};
								if (globalUserInfo && Object.keys(globalUserInfo).length > 0) {
									const userInfoWithDefaults = {
										...globalUserInfo,
										integral: globalUserInfo.integral || 0,
										vip_state: globalUserInfo.vip_state || 0,
										vip_endTime: globalUserInfo.vip_endTime || null
									};
									this.userInfo = { ...userInfoWithDefaults };
									this.loginStatus = 1;
								} else {
									// 所有途径都失败，保持登录状态但用户信息为空，等待后续刷新
									this.loginStatus = 1;
									this.userInfo = {};
								}
							}
						}
						
						// 确保globalData也同步更新
						if (app && app.globalData) {
							app.globalData.userInfo = this.userInfo;
							app.globalData.loginToken = token;
						}
					} else {
						// 未登录状态
						this.userInfo = {};
						this.loginStatus = 2;
						
						// 确保globalData也同步更新
						if (app && app.globalData) {
							app.globalData.userInfo = {};
							app.globalData.loginToken = '';
						}
					}
					
					// 3. 强制更新视图，确保所有绑定的数据都能及时刷新
					this.$nextTick(() => {
						this.$forceUpdate();
					});
					
					return this.userInfo;
				} catch (error) {
					console.error('更新用户信息失败:', error);
					// 发生错误时，尝试从本地存储获取用户信息，避免显示"登录用户"
					const localUserInfo = getUserInfoSync();
					if (localUserInfo && typeof localUserInfo === 'object' && Object.keys(localUserInfo).length > 0) {
						// 确保 integral、vip_state 和 vip_endTime 字段存在，避免显示异常
								const userInfoWithDefaults = {
									...localUserInfo,
									integral: localUserInfo.integral || 0,
									vip_state: localUserInfo.vip_state || 0,
									vip_endTime: localUserInfo.vip_endTime || null
								};
						this.userInfo = { ...userInfoWithDefaults };
						this.loginStatus = 1;
						
						// 确保 globalData 也同步更新
						const app = getApp();
						if (app && app.globalData) {
							app.globalData.userInfo = this.userInfo;
							// 兼容新旧版本的 token 存储格式
							const loginData = uni.getStorageSync('login');
							if (typeof loginData === 'string') {
								app.globalData.loginToken = loginData;
							} else if (loginData && typeof loginData === 'object' && loginData.token) {
								app.globalData.loginToken = loginData.token;
							}
						}
					}
					
					// 强制更新视图
					this.$nextTick(() => {
						this.$forceUpdate();
					});

					return this.userInfo;
				}
			},
			/**
		 * 检查用户是否已登录
		 * @returns {boolean} 是否已登录
		 */
		isUserLoggedIn() {
			try {
				// 1. 检查 token 是否存在，这是最核心的登录标识
				const loginData = uni.getStorageSync('login');
				
				// 兼容新旧版本的 token 存储格式
				let token = '';
				if (typeof loginData === 'string') {
					// 旧版本：直接存储 token 字符串
					token = loginData;
				} else if (loginData && typeof loginData === 'object' && loginData.token) {
					// 新版本：存储的是包含 token 的对象
					token = loginData.token;
				}
				
				if (!(token && typeof token === 'string' && token.trim() !== '')) {
					return false;
				}
				
				// 2. 只要 token 存在，就认为用户已登录，简化登录状态检测
				return true;
			} catch (error) {
				console.error('isUserLoggedIn: 检查登录状态失败:', error);
				return false;
			}
		},
			/**
			 * 处理登录/退出登录按钮点击事件
			 */
			handleLoginOutClick() {
				if (this.isUserLoggedIn()) {
					this.loginOut();
				} else {
					navigateToLogin();
				}
			},
			/**
			 * 退出登录
			 */
			loginOut() {
			// 使用统一的清除用户信息函数
			clearUserInfo()
			// 强制更新用户信息
			this.updateUserInfo()
			this.$func.showToast("退出成功")
			this.loginStatus = 2
			// 强制更新视图
			this.$forceUpdate()
			// 跳转回首页
			this.$func.navigatorTo('/pages/index/index')
		},
			/**
			 * 获取未读消息数量
			 */
			async fetchUnreadMessageCount() {
				try {
					const res = await messageApi.apiMessageUnreadCount()
					
					if (res && res.code === 1 && res.data) {
						// 直接使用API返回的total字段
						this.unreadMessageCount = res.data.total || 0
					} else {
						console.error('[fetchUnreadMessageCount] 响应数据异常:', res)
						this.unreadMessageCount = 0
					}
				} catch (error) {
					console.error('[fetchUnreadMessageCount] 获取失败:', error)
					this.unreadMessageCount = 0
				}
			},
			unixtimeToDate(unixtime) {
				const date = new Date(unixtime * 1000)
				const year = date.getFullYear()
				const month = date.getMonth() + 1
				const day = date.getDate()
				return `${year}-${month}-${day}`
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

	.tn-button--clear-style {
		text-align: left;
		line-height: inherit;
		padding: 0;
		margin: 0;
		background: transparent;
		border: none;
	}

	.icon1__item--icon {
		width: 48rpx;
		height: 48rpx;
		line-height: 48rpx;
		font-size: 44rpx;
	}

	.page-e {
		max-height: 100vh;
		position: relative;
		z-index: 1;
		background-color: transparent !important;
	}

	/* 宽窗内容列：与 rpx 0.5 基准配套，按手机宽度居中（.bg-contaniner 背景层保持全屏） */
	@media (min-width: 750px) {
		.page-e {
			max-width: var(--app-column-width, 414px);
			margin-left: auto;
			margin-right: auto;
		}
	}

	.tn-color-wallpaper {
		color: #1D2541;
	}

	/* 顶部背景 start */
	.top-backgroup {
		height: 420rpx;
		z-index: 0;
		position: relative;
	}

	/* 顶部背景 end */

	/* user-banner 装修广告图：与首页 index.vue 同名类同定义（scoped 不跨页共享，缺失时背景图按原尺寸渲染会被“放得很大”裁切） */
	.image-piccapsule {
		background-size: cover;
		background-repeat: no-repeat;
		background-position: top;
		border-radius: 10rpx;
		background-color: #FFFFFF;
	}

	/* 用户头像 start */
	.logo-image {
		width: 120rpx;
		height: 120rpx;
		position: relative;
		overflow: hidden;
		border-radius: 50%;
	}

	/* 头像图始终铺满容器：无定义时 <image> 按小程序默认 320x240 渲染会撑爆容器被裁切成“放大模糊”效果 */
	.avatar-img {
		width: 100%;
		height: 100%;
	}

	.logo-pic {
		background-size: cover;
		background-repeat: no-repeat;
		background-position: top;
		border: 4rpx solid #FFFFFF;
		box-shadow: 0rpx 4rpx 20rpx 0rpx rgba(0, 0, 0, 0.2);
		border-radius: 50%;
		transition: transform 0.2s ease;
	}

	.logo-pic.hover-class {
		transform: scale(0.95);
	}

	/* 图标容器 start */
	.icon12__item--icon {
		width: 70rpx;
		height: 70rpx;
		font-size: 40rpx;
		margin-bottom: 12rpx;
	}

	/* 背景波浪高度 */
	.button-number {
		width: 100%;
		height: 140rpx;
		border-radius: 20rpx;
		position: relative;
		z-index: 1;
		overflow: hidden;
		transition: transform 0.2s ease, box-shadow 0.2s ease;
	}

	.button-number.hover-class {
		transform: scale(0.98);
		box-shadow: 0rpx 2rpx 10rpx 0rpx rgba(0, 0, 0, 0.1) !important;
	}

	/* 动态背景波浪 - 简化版本 */
	@keyframes move_wave {
		0% {
			transform: translateX(0) scaleY(1);
		}
		50% {
			transform: translateX(-25%) scaleY(1);
		}
		100% {
			transform: translateX(-50%) scaleY(1);
		}
	}

	.tnwave {
		overflow: hidden;
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		top: 0;
		margin: auto;
		z-index: -1;
		border-radius: 15rpx;
	}

	.waveWrapperInner {
		position: absolute;
		width: 100%;
		overflow: hidden;
		height: 100%;
	}

	.wave {
		position: absolute;
		left: 0;
		width: 200%;
		height: 100%;
		background-repeat: repeat no-repeat;
		background-position: 0 bottom;
		transform-origin: center bottom;
	}

	.bgTop {
		opacity: 0.1;
	}

	.waveTop {
		background-size: 50% 45px;
	}

	.waveAnimation .waveTop {
		animation: move_wave 4s linear infinite;
	}

	.bgMiddle {
		opacity: 0.2;
	}

	.waveMiddle {
		background-size: 50% 40px;
	}

	.waveAnimation .waveMiddle {
		animation: move_wave 3.5s linear infinite;
	}

	.bgBottom {
		opacity: 0.3;
	}

	.waveBottom {
		background-size: 50% 35px;
	}

	.waveAnimation .waveBottom {
		animation: move_wave 2s linear infinite;
	}

	/* 底部悬浮按钮 start*/
    .tn-tabbar-height {
    	min-height: 120rpx;
    	height: calc(140rpx + env(safe-area-inset-bottom));
    }

    /* 响应式设计 */
    @media (max-width: 375rpx) {
    	.logo-image {
    		width: 100rpx;
    		height: 100rpx;
    	}
    	
    	.button-number {
    		height: 160rpx;
    		flex-direction: column;
    		justify-content: center;
    		align-items: center;
    		gap: 16rpx;
    		padding: 20rpx 0;
    	}
    	
    	.top-backgroup {
    		height: 400rpx;
    	}
    }

    /* 卡片阴影效果 */
    .tn-shadow-lg {
    	box-shadow: 0rpx 8rpx 32rpx 0rpx rgba(0, 0, 0, 0.12);
    }

    /* 圆角样式 */
    .tn-round-lg {
    	border-radius: 20rpx;
    }

  /* 图标容器16 start */
 .job-shadow{
      box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.07);
      border-radius: 20rpx;
  }
  /* 信息展示 end */
  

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
          width: 54rpx;
          height: 54rpx;
          font-size:50rpx;
          border-radius: 50%;
          position: relative;
          z-index: 1;
        }
      }
    }
  /* 图标容器16 end */

  /* user-info 装修背景层 */
  .user-info-card {
    position: relative;
    overflow: hidden;
  }
  .user-info-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
    pointer-events: none;
  }
</style>