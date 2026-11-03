<template>
  <!-- 页面根容器：Vue2 要求单一根节点，内含背景层 + 内容层 -->
  <view class="page-root" :style="themeVars">
    <!-- 背景层（租户端「页面设置」page-meta 驱动；未配置时保持原白底观感） -->
    <view class="bg-contaniner" :class="bgContaninerClass" :style="decoPageBg"></view>

    <view class="components-time-line">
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
      <view class="tn-flex tn-flex-col-center tn-flex-row-center ">
        <text class="tn-text-bold tn-text-xl tn-color-white">
          在线客服
        </text>
      </view>
    </tn-nav-bar>
	</view>	

    <!-- 页面内容：区块按装修保存序渲染（客服卡/公告/轮播）；整页无装修时 orderedServiceItems 返回原版默认槽位，零回归；
         用 block+key 而非 template v-for，编译后带 wx:key 消除 WXML 性能提示 -->
    <view :style="{paddingTop: vuex_custom_bar_height + 'px'}" :class="['page-body', decoWidgetList.length ? '' : 'page-body--legacy']">
      <block v-for="(sec, secIdx) in decoRenderItems" :key="secIdx">
      <!-- 客服区块（装修 customer-service 驱动，未配置时回退原硬编码）：拆分为三个自包含展示组件，页面只负责编排与传值 -->
      <view v-if="sec.name === 'customer-service'" class="service-block" :style="cardStyle">
        <service-qrcode-card
          :title="cardTitle"
          :qrcode="qrCodeSrc"
          :remark="remarkText"
          :radius-style="cardRadiusStyle"
          @preview="imagePreview"
        />
        <service-contact-card
          :wechat="wechatValue"
          :mobile="hotlineValue"
          :time="serviceTimeValue"
          :icon-color="serviceIconColor"
          :radius-style="cardRadiusStyle"
          @copy="copyWechat"
          @call="callService"
        />
        <!-- #ifdef MP-WEIXIN -->
        <service-actions :btn-color="serviceBtnColor" />
        <!-- #endif -->
      </view>

      <!-- 以下为拆分后的三个独立装修组件（新页默认用它们；旧 customer-service 分支保留兼容存量页） -->
      <!-- service-qrcode：客服二维码 -->
      <view v-if="sec.name === 'service-qrcode'" class="service-block" :style="secStyle(sec, 'service-qrcode')">
        <service-qrcode-card
          :title="sqTitle"
          :qrcode="sqSrc"
          :remark="sqRemark"
          :radius-style="secRadiusStyle(sec, 'service-qrcode')"
          @preview="previewImage(sqSrc)"
        />
      </view>

      <!-- service-list：新口径=单行（row_type 驱动，一个实例一行）；存量三行数据（无 row_type）回退旧整卡 -->
      <view v-if="sec.name === 'service-list'" class="service-block" :style="secStyle(sec, 'service-list')">
        <service-row
          v-if="sec.widget && sec.widget.content && sec.widget.content.row_type"
          :type="sec.widget.content.row_type"
          :label="sec.widget.content.row_label || ''"
          :value="rowValueOf(sec)"
          :icon="sec.widget.content.row_icon || ''"
          :icon-color="rowIconColorOf(sec)"
          :radius-style="secRadiusStyle(sec, 'service-list')"
          :link="sec.widget.content.link || null"
          @copy="copyText($event)"
          @call="callNumber($event)"
          @navigate="onDecoLinkNavigate($event)"
        />
        <service-contact-card
          v-else
          :wechat="slWechat"
          :mobile="slMobile"
          :time="slTime"
          :icon-color="slIconColor"
          :radius-style="secRadiusStyle(sec, 'service-list')"
          @copy="copyText(slWechat)"
          @call="callNumber(slMobile)"
        />
      </view>

      <!-- service-button：按钮（微信在线客服/问题反馈），仅微信小程序环境 -->
      <!-- #ifdef MP-WEIXIN -->
      <!-- service-button：新口径=单按钮（btn_action 驱动，一个实例一个按钮）；存量双按钮数据回退旧按钮区 -->
      <view v-if="sec.name === 'service-button'" class="service-block" :style="secStyle(sec, 'service-button')">
        <service-one-button
          v-if="sec.widget && sec.widget.content && sec.widget.content.btn_action"
          :text="sec.widget.content.btn_text || ''"
          :action="sec.widget.content.btn_action"
          :btn-style-name="sec.widget.content.btn_style || 'solid'"
          :icon="sec.widget.content.btn_icon || ''"
          :color="btnColorOf(sec)"
          :link="sec.widget.content.link || null"
          @navigate="onDecoLinkNavigate($event)"
        />
        <service-actions v-else :btn-color="btnColorOf(sec)" />
      </view>
      <!-- #endif -->

      <!-- notice：装修公告栏（与个人中心同口径 tn-notice-bar） -->
      <view v-if="sec.name === 'notice' && decoNoticeList.length" :style="secStyle(sec, 'notice')">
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
          :background-color="decoNoticeCfg.bg_color || '#FDF6EC'"
          :font-color="decoNoticeCfg.font_color || '#E6A23C'"
          :right-icon-color="noticeBarArrowColor"
          @click="onDecoNoticeClick($event)"
          @clickLeft="onDecoNoticeClick($event || decoNoticeList[0])"
          @clickRight="onDecoNoticeClick($event || decoNoticeList[0])"
        />
      </view>

      <!-- banner：装修轮播广告（多图 swiper，与个人中心同口径） -->
      <view v-if="sec.name === 'banner' && decoBannerList.length" :style="secStyle(sec, 'banner')">
        <tn-swiper
          :list="decoBannerList"
          :height="decoBannerHeight"
          :effect3d="false"
          :title="true"
          mode="round"
          @click="onDecoBannerClick"
        />
      </view>
      </block>
    </view>
    </view>
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import { parseDecorateMeta, parseDecorateList, buildSectionStyle, fullImage, orderedServiceItems, mapNotice, mapBannerToSwiper, navigateDecorate } from '@/util/decorate.js'
	import { themeState } from '@/util/themeStore.js'
	import ServiceQrcodeCard from './components/service/ServiceQrcodeCard.vue'
	import ServiceContactCard from './components/service/ServiceContactCard.vue'
	import ServiceActions from './components/service/ServiceActions.vue'
	import ServiceRow from './components/service/ServiceRow.vue'
	import ServiceOneButton from './components/service/ServiceOneButton.vue'
	export default {
		name: 'ComponentsTimeline',
		mixins: [template_page_mixin],
		components: {
			ServiceQrcodeCard,
			ServiceContactCard,
			ServiceActions,
			ServiceRow,
			ServiceOneButton
		},
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				mobile: getApp().globalData.mobile,
				serviceQrCode: getApp().globalData.serviceQrCode || 'https://datiqiniu.allpp.cn/static/qrCode.png',
				customerWechat: getApp().globalData.customerWechat || 'customerWechat',
				// 装修数据（type=3 客服页面，免登录）
				decoPageMeta: null,
				decoWidgetList: [],
				decoStylesMap: {}
			}
		},
		computed: {
			// bg-contaniner modifier class：动画→--animated 保留 ::before；其余→--custom 禁用动画
			bgContaninerClass() {
				const pm = this.decoPageMeta
				if (!pm) return 'bg-contaniner--custom'
				return pm.animated ? 'bg-contaniner--animated' : 'bg-contaniner--custom'
			},
			// 背景层样式：动画/静态色/静态图 三模式；未配置时保持原白底观感（返回 CSS 字符串，小程序端最稳）
			decoPageBg() {
				const pm = this.decoPageMeta
				if (!pm) return 'background-color:#ffffff;'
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
				return 'background-color:#ffffff;'
			},
			// customer-service widget 内容（装修配置；缺组件/被隐藏返回 null 触发回退）
			decoService() {
				const list = this.decoWidgetList || []
				const w = list.find((x) => x && x.name === 'customer-service')
				if (!w) return null
				if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return null
				const c = w.content || {}
				return {
					title: c.title || '',
					qrcode: c.qrcode ? fullImage(c.qrcode) : '',
					remark: c.remark || '',
					mobile: c.mobile || '',
					time: c.time || '',
					wechat: c.wechat || '',
					icon_color: c.icon_color || '',
					btn_color: c.btn_color || ''
				}
			},
			// 主题色图标颜色（装修配置优先，留空回退主题色主色）
			serviceIconColor() {
				return (this.decoService && this.decoService.icon_color) || this.mainColor
			},
			// 按钮颜色（装修配置优先，留空回退主题色主色）
			serviceBtnColor() {
				return (this.decoService && this.decoService.btn_color) || this.mainColor
			},
			// 二维码图：装修优先，回退 globalData 兜底图
			qrCodeSrc() {
				return (this.decoService && this.decoService.qrcode) || this.serviceQrCode
			},
			// 卡片头部标题（装修 title）
			cardTitle() {
				return (this.decoService && this.decoService.title) || ''
			},
			// 二维码下方文案（装修 remark 优先）
			remarkText() {
				return (this.decoService && this.decoService.remark) || '扫码添加客服微信 · 点击可放大预览'
			},
			// 客服热线（装修 mobile 优先）
			hotlineValue() {
				return (this.decoService && this.decoService.mobile) || this.mobile || '--'
			},
			// 客服微信号（装修配置优先，回退 globalData）
			wechatValue() {
				return (this.decoService && this.decoService.wechat) || this.customerWechat || ''
			},
			// 服务时间（装修 time 优先）
			serviceTimeValue() {
				return (this.decoService && this.decoService.time) || '每日 9:30 - 19:00'
			},
			// ====== 拆分后的三个独立组件内容（缺组件/被隐藏返回 null，字段回退 globalData） ======
			decoQrcode() {
				return this._wc('service-qrcode')
			},
			decoList() {
				return this._wc('service-list')
			},
			decoButton() {
				return this._wc('service-button')
			},
			// 二维码组件：标题/图片/提示
			sqTitle() {
				return (this.decoQrcode && this.decoQrcode.title) || ''
			},
			sqSrc() {
				return this.decoQrcode && this.decoQrcode.qrcode ? fullImage(this.decoQrcode.qrcode) : this.serviceQrCode
			},
			sqRemark() {
				return (this.decoQrcode && this.decoQrcode.remark) || '扫码添加客服微信 · 点击可放大预览'
			},
			// 列表组件：客服微信/热线/服务时间/图标色
			slWechat() {
				return (this.decoList && this.decoList.wechat) || this.customerWechat || ''
			},
			slMobile() {
				return (this.decoList && this.decoList.mobile) || this.mobile || '--'
			},
			slTime() {
				return (this.decoList && this.decoList.time) || '每日 9:30 - 19:00'
			},
			slIconColor() {
				return (this.decoList && this.decoList.icon_color) || this.mainColor
			},
			// 按钮组件：按钮色
			sbBtnColor() {
				return (this.decoButton && this.decoButton.btn_color) || this.mainColor
			},
			// 参与渲染的区块项：[{ name, widget }]，按装修保存序且**同名多实例不归并**（按钮/列表每次添加=一个独立条目）；
			// 整页无装修时返回原版默认槽位（widget=null 走回退），零回归
			decoRenderItems() {
				return orderedServiceItems(this.decoWidgetList)
			},
			// ====== notice / banner（与个人中心同口径） ======
			decoNoticeList() {
				const w = (this.decoWidgetList || []).find((x) => x && x.name === 'notice')
				if (!w) return []
				if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return []
				return mapNotice(w.content)
			},
			decoNoticeCfg() {
				const w = (this.decoWidgetList || []).find((x) => x && x.name === 'notice')
				return w && w.content ? w.content : {}
			},
			noticeTextList() {
				return this.decoNoticeList.map((item) => item.text)
			},
			noticeBarArrowColor() {
				const c = this.decoNoticeCfg
				const font = c.font_color || '#E6A23C'
				return c.arrow_color && c.arrow_color !== 'auto' ? c.arrow_color : font
			},
			decoBannerList() {
				const w = (this.decoWidgetList || []).find((x) => x && x.name === 'banner')
				if (!w) return []
				if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return []
				return mapBannerToSwiper(w.content)
			},
			decoBannerHeight() {
				const w = (this.decoWidgetList || []).find((x) => x && x.name === 'banner')
				if (!w || !w.content) return 280
				if (w.content.variant === 'large') return 420
				if (w.content.variant === 'full') return 320
				return 280
			},
			// 区块边距/圆角（租户端该组件 styles 配置；未配置默认 5px，与首页规则一致）
			cardStyle() {
				return buildSectionStyle(this.decoStylesMap && this.decoStylesMap['customer-service'])
			},
			// 白卡圆角：区块是无底色容器，圆角裁切看不到效果，故把配置的 radius 直接作用到卡片上（与租户端预览同规则）
			cardRadiusStyle() {
				const s = (this.decoStylesMap && this.decoStylesMap['customer-service']) || {}
				const pick = (k) => {
					const raw = s[k]
					return raw === undefined || raw === null || raw === '' ? 5 : Number(raw) || 0
				}
				const rt = pick('radius_top')
				const rb = pick('radius_bottom')
				return 'border-top-left-radius:' + rt + 'px;border-top-right-radius:' + rt + 'px;border-bottom-left-radius:' + rb + 'px;border-bottom-right-radius:' + rb + 'px;'
			}
		},
		onLoad() {
			this.fetchDecorate()
			// #ifdef MP-WEIXIN
			this.$tn.mpShare = {
				share: true,
			}
			if (!this.$tn.mpShare.share) {
				uni.hideShareMenu()
			} else {
				uni.showShareMenu({
					withShareTicket: true,
					menus: ['shareAppMessage', 'shareTimeline']
				})
			}
			// #endif
		},
		methods: {
			/**
			 * 各区块外层边距/圆角（与个人中心同口径）；带参函数必须是 method，放 computed 会被求值成字符串导致 not a function
			 */
			sectionStyle(name) {
				return buildSectionStyle(this.decoStylesMap && this.decoStylesMap[name])
			},
			/**
			 * 获取客服页面装修数据（type=3，免登录）：page-meta 背景 + widget 列表
			 */
			async fetchDecorate() {
				try {
					const res = await this.$api.apiDecorate({ type: 3 }).catch(() => null)
					if (res && res.data) {
						this.decoPageMeta = parseDecorateMeta(res.data)
						this.decoWidgetList = parseDecorateList(res.data)
						const stylesMap = {}
						this.decoWidgetList.forEach((w) => { if (w && w.name) stylesMap[w.name] = w.styles || {} })
						this.decoStylesMap = stylesMap
					}
				} catch (e) {
					console.warn('[客服页] 装修数据获取失败:', e)
				}
			},
			/**
			 * 返回上一页
			 */
			goBack() {
				uni.navigateBack()
			},
			
			// 复制微信
			copyWechat() {
				this.$func.setClipboardData(this.wechatValue)
			},
			/** 取指定 widget 的 content（不存在/禁用/隐藏返回 null） */
			_wc(name) {
				const w = (this.decoWidgetList || []).find((x) => x && x.name === name)
				if (!w) return null
				if (w.disabled === 1 || Number((w.content || {}).enabled) === 0) return null
				return w.content || {}
			},
			/** 按组件 styles 算白卡圆角串（与 cardRadiusStyle 同规则，默认 5px） */
			radiusStyleFor(name) {
				const s = (this.decoStylesMap && this.decoStylesMap[name]) || {}
				const pick = (k) => {
					const raw = s[k]
					return raw === undefined || raw === null || raw === '' ? 5 : Number(raw) || 0
				}
				const rt = pick('radius_top')
				const rb = pick('radius_bottom')
				return 'border-top-left-radius:' + rt + 'px;border-top-right-radius:' + rt + 'px;border-bottom-left-radius:' + rb + 'px;border-bottom-right-radius:' + rb + 'px;'
			},
			/** 多实例区块外层边距/圆角：优先取本实例 widget 的 styles（按钮/列表可添加多次，各实例独立配置），无装修态回退 name 映射 */
			secStyle(sec, name) {
				const s = (sec && sec.widget && sec.widget.styles) || (this.decoStylesMap && this.decoStylesMap[name]) || null
				return buildSectionStyle(s)
			},
			/** 多实例白卡圆角串：同上按本实例 styles 取 */
			secRadiusStyle(sec, name) {
				const s = (sec && sec.widget && sec.widget.styles) || (this.decoStylesMap && this.decoStylesMap[name]) || {}
				const pick = (k) => {
					const raw = s[k]
					return raw === undefined || raw === null || raw === '' ? 5 : Number(raw) || 0
				}
				const rt = pick('radius_top')
				const rb = pick('radius_bottom')
				return 'border-top-left-radius:' + rt + 'px;border-top-right-radius:' + rt + 'px;border-bottom-left-radius:' + rb + 'px;border-bottom-right-radius:' + rb + 'px;'
			},
			/** 单行列表：内容留空按行类型回退配置（wechat→客服微信号 / phone→热线号码） */
			rowValueOf(sec) {
				const c = (sec && sec.widget && sec.widget.content) || {}
				if (c.row_value) return c.row_value
				if (c.row_type === 'phone') return this.mobile || '--'
				if (c.row_type === 'wechat') return this.customerWechat || ''
				return ''
			},
			/** 单行列表：图标色（留空回退主题主色） */
			rowIconColorOf(sec) {
				const c = (sec && sec.widget && sec.widget.content) || {}
				return c.icon_color || this.mainColor
			},
			/** 单按钮/存量双按钮：按钮主题色（留空回退主题主色） */
			btnColorOf(sec) {
				const c = (sec && sec.widget && sec.widget.content) || {}
				return c.btn_color || this.mainColor
			},
			/** 装修链接对象跳转（单按钮 navigate / 单行 link 共用） */
			onDecoLinkNavigate(link) {
				if (link) navigateDecorate(link)
			},
			/** 预览指定图 */
			previewImage(url) {
				if (url) uni.previewImage({ urls: [url] })
			},
			/** 复制指定文本 */
			copyText(t) {
				if (t) this.$func.setClipboardData(t)
			},
			/** 拨打指定号码 */
			callNumber(n) {
				if (n && n !== '--') uni.makePhoneCall({ phoneNumber: n })
			},
			/** 装修 notice 公告栏点击（与个人中心 onUserNoticeClick 同口径） */
			onDecoNoticeClick(e) {
				const list = this.decoNoticeList || []
				if (!list.length) return
				const notice = typeof e === 'number' ? list[e % list.length] : (e && typeof e === 'object' ? e : list[0])
				if (!notice) return
				const cfg = this.decoNoticeCfg || {}
				if (cfg.click_action === 'link' && notice.link) {
					navigateDecorate(notice.link)
				} else if (cfg.click_action !== 'none') {
					this.$tn.modal({
						title: cfg.popup_title || '公告',
						content: notice.popup_content || notice.text,
						showCancelButton: false,
						confirmText: cfg.popup_button_text || '知道了',
						confirmColor: cfg.popup_button_font_color || themeState.mainBtnColor || '#FFFFFF',
						confirmBackground: cfg.popup_button_bg_color || this.mainColor
					})
				}
			},
			/** 装修 banner 轮播点击 */
			onDecoBannerClick(item) {
				if (!item || !item.link) return
				navigateDecorate(item.link)
			},
			/**
			 * 预览二维码图片（装修配置优先，回退 globalData 兜底图）
			 */
			imagePreview() {
				if (this.qrCodeSrc) {
					uni.previewImage({
						urls: [this.qrCodeSrc]
					})
				}
			},
			
			/**
			 * 拨打电话
			 */
			callService() {
				uni.makePhoneCall({
					phoneNumber: this.hotlineValue
				})
			},
			// 分享给朋友
			onShareAppMessage() {
				return {
					title: '在线客服',
					path: '/subpages/common/serviceQrCode',
					imageUrl: this.qrCodeSrc || '',
					desc: '在线客服联系方式'
				}
			},
			// 分享到朋友圈
			onShareTimeline() {
				return {
					title: '在线客服',
					query: '',
					imageUrl: this.qrCodeSrc || ''
				}
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

	/* 内容层：置于固定背景层之上，自身透明以露出装修背景 */
	.components-time-line {
		position: relative;
		z-index: 1;
		background-color: transparent;
	}

	/* 客服区块（承载组件边距/圆角）；内部卡片自带阴影，故不裁切 */
	.service-block {
		overflow: visible !important;
	}

	/* 有装修时页面容器不提供左右内边距：区块水平间距完全由租户端配置的 margin_x 驱动（sectionStyle/cardStyle），与编辑器画布同口径 */
	.page-body {
		padding: 0 0 30rpx;
	}
	/* 整页无装修时恢复原版 30rpx 左右内边距（零回归） */
	.page-body--legacy {
		padding-left: 30rpx;
		padding-right: 30rpx;
	}
	/* 卡片/信息行/按钮等具体样式已随组件拆分下沉至 components/service/*（含共用 service.scss） */
</style>

