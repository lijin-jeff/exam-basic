<template>
  <view class="page-template tn-safe-area-inset-bottom" :style="themeVars">
    <!-- 顶部自定义导航开始-->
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
        <view class="tn-flex tn-flex-col-center tn-flex-row-center ">
          <text class="tn-text-bold tn-text-xl tn-color-white">
            资源详情
          </text>
        </view>
      </tn-nav-bar>
    </view>

    <!-- 内容区域开始-->
    <view class="tn-margin-top-xs"  :style="{paddingTop: vuex_custom_bar_height + 'px'}">
      <view class="nav_title--wrap">
        <view class="nav_title tn-padding-sm">
          {{ resourceContent.title }}
        </view>
      </view>
      <view class="tn-flex tn-flex-wrap tn-margin-left-sm tn-margin-right-sm tn-color-grey tn-margin-top-sm">
        <view class="tn-padding-right-lg">
          <text class="tn-icon-eye" />
          <text class="tn-padding-left-xs">
            {{ resourceContent.view_count }}
          </text>
        </view>
        <view class="tn-padding-right-lg">
          <text class="tn-icon-my-simple" />
          <text class="tn-padding-left-xs">
            {{ resourceContent.author }}
          </text>
        </view>
        <view class="tn-padding-right-lg">
          <text class="tn-icon-calendar" />
          <text class="tn-padding-left-xs">
            {{ resourceContent.year + `年` }}
          </text>
        </view>
        <view class="tn-padding-right-lg" v-if="resourceContent.purchase_state">
          <text class="tn-icon-success tn-color-green" />
          <text class="tn-padding-left-xs tn-color-green">
            已购买
          </text>
        </view>
        <view class="tn-padding-right-lg" v-else-if="resourceContent.free_state === '2'">
          <text class="tn-icon-price-tag tn-color-orange" />
          <text class="tn-padding-left-xs tn-color-orange">
            {{ resourceContent.integral }}积分
          </text>
        </view>
        <view class="tn-padding-right-lg" v-else-if="resourceContent.free_state === '3'">
          <text class="tn-icon-vip tn-color-gold" />
          <text class="tn-padding-left-xs tn-color-gold">
            会员免费
          </text>
        </view>
        <view class="tn-padding-right-lg" v-else>
          <text class="tn-icon-free tn-color-green" />
          <text class="tn-padding-left-xs tn-color-green">
            免费
          </text>
        </view>
      </view>

      <view
        class="tn-padding-right-sm tn-padding-left-sm tn-margin-top-sm"
        style="padding-bottom: 110rpx;"
      >
        <mp-html :content="resourceContent.remark" />
      </view>
    </view>
    <!-- 内容区域结束 -->

    <!-- 资源预览区域 -->
    <view v-if="resourceContent.preview_url || resourceContent.cover" class="tn-padding-sm">
      <view class="tn-text-center tn-text-lg tn-margin-bottom-sm">资源预览</view>
      <view class="preview-container tn-border tn-border-grey tn-radius-lg tn-overflow-hidden">
        <image 
          v-if="resourceContent.cover" 
          :src="resourceContent.cover" 
          mode="aspectFit" 
          class="preview-image"
          @tap="previewResource"
        />
        <view v-else class="no-preview tn-flex tn-flex-col-center tn-justify-center tn-align-center tn-height-lg">
          <text class="tn-icon-file-text tn-text-grey tn-text-2xl"></text>
          <text class="tn-text-grey tn-margin-top-sm">暂无预览图</text>
        </view>
      </view>
      <view v-if="resourceContent.preview_url" class="tn-text-center tn-margin-top-sm">
        <tn-button @click="previewResource" size="small" type="primary" plain>
          <text class="tn-icon-eye tn-margin-right-xs"></text>
          查看完整预览
        </tn-button>
      </view>
    </view>

    <!-- 底部菜单开始-->
    <view
      class="tn-flex"
      style="height: 100rpx; width: 100%; line-height: 100rpx; position: fixed; bottom: 0rpx;left: 0; right: 0; margin-left: auto; margin-right: auto; max-width: var(--app-column-width, 414px);background-color: #fff;"
    >
      <view
        class="tn-flex tn-flex-col-center"
        style="width: 50%;font-size: 30rpx;"
        @click="showModal"
      >
        <view class="tn-flex tn-flex-direction-row tn-padding-left-lg">
          <!-- <image src="/static/customer.png" style="width: 60rpx; height:60rpx;"></image> -->
          <text class="tn-icon-my-add tn-text-bold" />
        </view>
        <view class="tn-padding-left-sm">
          <text>联系客服</text>
        </view>
      </view>
      <view
        class="tn-flex tn-flex-col-center tn-flex-row-right"
        style="width: 45%; line-height: 40rpx; text-align: center;"
      >
        <!-- <view class="bottom-menu" @click="submitCollection(1)">
					<view class="bottom-menu--icon">
						<text v-if="resourceContent.is_click" class="tn-icon-praise-fill tt-text-main-color"></text>
						<text v-else class="tn-icon-praise"></text>
					</view>
					<view class="bottom-menu--text">
						<text>{{resourceContent.click_count}}</text>
					</view>
				</view> -->
        <!-- <view
          class="bottom-menu"
          @click="subscribleMessage"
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
          @click="submitCollection()"
        >
          <view class="bottom-menu--icon">
            <text
              v-if="resourceContent.collection_state"
              class="tn-icon-star-fill" :style="{color: mainColor}"
            />
            <text
              v-else
              class="tn-icon-star"
            />
          </view>
          <view class="bottom-menu--text">
            <text>收藏</text>
          </view>
        </view>
        <view
          class="bottom-menu"
          @click="downloadClick"
        >
          <view class="bottom-menu--icon">
            <text class="tn-icon-download" />
          </view>
          <view class="bottom-menu--text">
            <text>下载</text>
          </view>
        </view>
      </view>
    </view>
    <!-- 底部菜单结束 -->
    <!-- 联系客服模态框 -->
    <tn-modal
      v-model="show1"
      :custom="true"
    >
      <view class="custom-modal-content">
        <image
          :src="serviceQrCode"
          mode="aspectFill"
          style="width: 100%;"
          @tap="previewQRCodeImage"
        />
        <view
          class="tn-text-center tn-padding-top"
          @click="copyWechat"
        >
          <text class="">
            客服微信：{{ customerWechat }}
          </text>
          <text class="tn-color-blue--disabled tn-padding-left-xs tn-text-df tn-icon-copy" />
        </view>
        <view class="tn-text-center tn-padding-top tn-text-lg">
          点击上图，可识别微信二维码
        </view>
      </view>
    </tn-modal>
    
    <!-- 操作菜单组件 -->
    <tn-action-sheet
      v-model="showActionSheet"
      :list="actionSheetOptions"
      @click="handleActionSheetClick"
      :tips="{ text: '下载方式选择' }"
      :cancelBtn="true"
    />
    
    <!-- 积分下载模态框 -->
    <tn-modal
      v-model="showPointsModal"
      :title="pointsModalContent.title"
      :content="pointsModalContent.content"
      :button="pointsModalContent.button"
      @click="handlePointsModalClick"
    />
    
    <!-- 会员专属资源提示模态框 -->
    <tn-modal
      v-model="showVipResourceModal"
      :width="'75%'"
      title="会员专属资源"
      content="本资源为会员专属免费下载内容，开通会员即可免费下载全部资源"
      :button="[
        { text: '稍后再说', backgroundColor: '#F5F5F5', fontColor: '#333333' },
        { text: '立即开通', backgroundColor: mainColor, fontColor: '#FFFFFF' }
      ]"
      :maskCloseable="false"
      :showCloseBtn="true"
      @click="handleVipResourceModalClick"
    />

    <!-- 广告下载模态框 -->
    <tn-modal
      v-model="showAdModal"
      :title="adModalContent.title"
      :content="adModalContent.content"
      :button="adModalContent.button"
      @click="handleAdModalClick"
    />
    
    <!-- 激励视频广告-->
    <!-- 微信小程序广告无需预加载，仅在需要时显示 -->
    <RewardedVideoAd
      v-if="showAd"
      :ad-unit-id="rewardedAdUnitId"
      button-text="观看广告获取奖励"
      @ad-loaded="handleAdLoaded"
      @ad-error="handleAdError"
      @ad-close="handleAdClose"
      @ad-complete="handleAdComplete"
    />
    <!-- 激励视频广告-->
    <!-- 保存图片前的隐私授权兜底 -->
    <!-- #ifdef MP-WEIXIN -->
    <privacy-popup />
    <!-- #endif -->
  </view>
</template>

<script>
	import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
	import RewardedVideoAd from "./ad/RewardedVideoAd.vue"
	import { checkVipStatusSync } from '@/util/userStore.js'
	export default {
		components: {
			RewardedVideoAd
		},
		mixins: [template_page_mixin],
		data() {
			return {
				mainColor: getApp().globalData.mainColor,
				serviceQrCode: getApp().globalData.serviceQrCode,
				customerWechat: getApp().globalData.customerWechat,
				uid: '',
				showAd: false,
				show1: false,
				resourceContent: {},
				// 用户积分
				userPoints: 0,
				// 广告配置：1-会员免广告，2-全部用户免广告
				adConfig: getApp().globalData.otherSettings.adConfig || 2,
				// 操作菜单状态
				showActionSheet: false,
				// 操作菜单选项
				actionSheetOptions: [],
				// 积分下载模态框相关
				showPointsModal: false,
				// 会员专属资源提示弹窗
				showVipResourceModal: false,
				pointsModalContent: {
					title: '',
					content: '',
					button: [
						{
							text: '📺 看广告免费下载',
							backgroundColor: '#E6E6E6',
							fontColor: '#333333'
						},
						{
							text: '✅ 确认支付',
							backgroundColor: getApp().globalData.mainColor || '#42B476',
							fontColor: '#FFFFFF'
						}
					]
				},
				// 广告下载模态框相关
				showAdModal: false,
				adModalContent: {
					title: '广告下载',
					content: '',
					button: [
						{
							text: '开通会员',
							backgroundColor: '#E6E6E6',
							fontColor: '#333333'
						},
						{
							text: '确认下载',
							backgroundColor: getApp().globalData.mainColor || '#42B476',
							fontColor: '#FFFFFF'
						}
					]
				},
				// 激励视频广告单元ID，从全局配置获取或使用默认值
				rewardedAdUnitId: getApp().globalData.otherSettings.rewardedAdUnitId || 'adunit-f42d23471e903ed9'
			}
		},
		onLoad(params) {
			this.uid = params.uid
			// #ifdef MP-WEIXIN
			this.$tn.mpShare = {
				share: true,
			}
			if (!this.$tn.mpShare.share) {
				uni.hideShareMenu()
			}
			// #endif
			this.fetchResourceContent()
			// 初始化积分下载弹窗默认文案（使用租户自定义名称）
			this.pointsModalContent.title = '💎 ' + this.integralName + '下载'
			this.pointsModalContent.content = '使用 0 ' + this.integralName + '下载该资源，一次支付，终身免费下载！\n\n如果' + this.integralName + '不足，你还可以选择观看广告免费下载。'
		},
		computed: {
			integralName() { return getApp().globalData.integralName || '积分' },
		},
		methods: {
			// 广告加载成功
			handleAdLoaded() {
				uni.hideLoading()
			},
			// 广告加载失败
			handleAdError(error) {
				this.showAd = false;
				uni.hideLoading();
				console.error("激励视频广告加载失败", error);
				this.showDownloadFallback()
			},
			// 广告关闭（用户未完整观看）
			handleAdClose() {
				this.showAd = false;
				this.showDownloadFallback('未看完广告无法解锁，可重新观看或选择其他方式')
			},
			// 广告不可用时的备用路径，保证用户至少有一条出路
			showDownloadFallback(tip = '广告暂时无法加载，可重新观看或开通会员免广告下载') {
				if (this.resourceContent.free_state === '2') {
					// 积分资源：直接回到「积分 / 重看广告」二选一
					this.actionSheetOptions = [
						{
							text: `💎 使用${this.integralName}下载 (${this.resourceContent.integral}${this.integralName})`,
							value: 'points',
							desc: '一次支付，终身免费下载'
						},
						{
							text: '📺 重新观看广告免费下载',
							value: 'ad',
							desc: '无需积分，观看广告即可下载'
						}
					]
					this.showActionSheet = true
					return
				}
				// 免费资源：复用广告弹窗，按钮仍是「开通会员 / 观看广告」
				this.adModalContent.content = tip
				this.showAdModal = true
			},
			// 广告播放完成（用户完整观看）
			async handleAdComplete() {
				this.showAd = false;
				uni.showLoading({ title: '校验中...', mask: true });
				try {
					// 后端签发一次性 ad_token（绑定 user+resource，120s 有效）
					const tokenRes = await this.$api.apiResourceIssueAdToken({ uid: this.uid });
					if (tokenRes.code !== 1 || !tokenRes.data?.ad_token) {
						uni.hideLoading();
						this.$func.showToast(tokenRes.msg || '广告凭证签发失败');
						return;
					}
					uni.hideLoading();
					// 带上 token 下载，后端校验后放行并消费 token（一次性）
					this.fetchResourceUrl(tokenRes.data.ad_token);
				} catch (e) {
					uni.hideLoading();
					console.error('issueAdToken failed:', e);
					if (!this.$func.isRequestError(e)) {
						this.$func.showToast('网络异常，请稍后重试');
					}
				}
			},
			// 复制微信
			copyWechat() {
				this.$func.setClipboardData(this.customerWechat)
			},
			// 预览作者图片
			previewQRCodeImage() {
				this.$func.showServiceImage()
			},
			
			// 弹出模态框
			showModal(event) {
				this.openModal()
			},
			// 打开模态框
			openModal() {
				this.show1 = true
			},
			subscribleMessage() {
				if (this.$func.currentPlatform() !== 'wechat_mini') {
					this.$func.showToast('订阅支持微信小程序')
					return
				}
				const templates = this.$store.state.vuex_subscribe_templates || [];
				const tmplIds = templates.slice(0, 3).map(item => item.template_id).filter(Boolean);
				const templateData = {
					thing1: { value: this.resourceContent.title || '' },
					thing2: { value: '资源有更新会通知您' },
					time3: { value: this.$func.timeFormat(Date.now(), 'Y-m-d H:i') }
				};
				this.$func.handleSubscribeMessage({
					tmplIds,
					apiCall: this.$api.apiSubscribe,
					apiParams: {
						type: 'resource_update',
						related_id: this.resourceContent.id || 0,
						subscribe_status: 1,
					},
					templateData,
				});
			},
			submitCollection(type) {
				if (this.resourceContent.collection_state) {
					this.$func.showToast("你已收藏")
					return
				}
				this.$api.apiResourceCollection({
					uid: this.uid,
				}).then(res => {
					this.$func.showToast(res.msg)
					if (res.code === 1) {
						this.resourceContent.collection_state = true
					}
				})
			},
			downloadClick() {
				// 检查是否已购买该资源，如果已购买直接下载
				if (this.resourceContent.purchase_state) {
					this.$func.showToast('该资源已购买，正在为您准备下载链接')
					this.fetchResourceUrl()
					return
				}
				
				// 会员专属免费资源（free_state=3）：仅有效会员可直接下载
				if (this.resourceContent.free_state === '3') {
					const isVip = checkVipStatusSync()
					if (isVip) {
						this.$func.showToast('正在为会员准备下载链接')
						this.fetchResourceUrl()
					} else {
						// 使用图鸟 UI 弹窗，与页面其它下载弹窗保持一致
						this.showVipResourceModal = true
					}
				}
				
				// 检查是否为付费积分下载（free_state=2）
				if (this.resourceContent.free_state === '2') {
					// 设置操作菜单选项，添加更明确的描述
					this.actionSheetOptions = [
						{
							text: `💎 使用积分下载 (${this.resourceContent.integral}积分)`,
							value: 'points',
						
desc: '一次支付，终身免费下载'
						},
						{
							text: `📺 观看广告免费下载`,
							value: 'ad',
						
desc: '无需积分，观看广告即可下载'
						}
					]
					// 显示操作菜单
					this.showActionSheet = true
					return
				}
				
				// 免费资源（free_state=1）：走广告配置判断
				const isVip = checkVipStatusSync()
				
				if (this.adConfig == 2 || (this.adConfig == 1 && isVip)) {
					// 全部用户免广告或会员免广告，直接下载
					this.$func.showToast('正在为您准备下载链接')
					this.fetchResourceUrl()
					return
				}
				
				// 非会员用户或未开启免广告，需要观看广告
				this.adModalContent.content = '仅会员免广告下载，其他用户需观看广告'
				this.showAdModal = true
			},
			fetchResourceUrl(adToken = '') {
				uni.showLoading({
					title: '正在生成下载链接',
					mask: true
				})
				const params = { uid: this.uid }
				if (adToken) params.ad_token = adToken
				this.$api.apiResourceDownload(params).then(result => {
					uni.hideLoading()
					if (result.code == 1) {
						this.openDownloadLink(result.data.file_url)
					} else {
						this.$func.showToast(result.msg || '生成下载链接失败，请稍后重试')
					}
				}).catch(err => {
					uni.hideLoading()
					this.$func.showToast('网络请求失败，请检查网络连接后重试')
					console.error('获取下载链接失败:', err)
				})
			},
			// 操作菜单点击事件处理
			handleActionSheetClick(index) {
				// 关闭操作菜单
				this.showActionSheet = false
				
				const option = this.actionSheetOptions[index]
				if (option.value === 'points') {
					// 确保resourceContent已加载
					if (!this.resourceContent || !this.resourceContent.integral) {
						this.$func.showToast('资源信息加载中，请稍后重试')
						return
					}
					// 检查积分是否足够
			if (parseFloat(this.userPoints) < parseFloat(this.resourceContent.integral)) {
				this.$func.showToast(`${this.integralName}不足，您当前有 ${this.userPoints} ${this.integralName}，需要 ${this.resourceContent.integral} ${this.integralName}`)
				// 自动切换到广告下载选项
				this.adModalContent.content = `您的${this.integralName}不足，观看广告即可免费下载`
				this.showAdModal = true
				return
			}
					// 更新积分下载模态框内容，显示用户当前积分
					this.pointsModalContent.content = `您当前有 ${this.userPoints} ${this.integralName}，使用 ${this.resourceContent.integral} ${this.integralName}下载该资源，一次支付，终身免费下载！\n\n如果取消，你还可以选择观看广告免费下载。`
					// 显示积分下载模态框
					this.showPointsModal = true
				} else if (option.value === 'ad') {
					// 设置广告下载模态框内容
					this.adModalContent.content = this.adConfig == 2 ? '此资源，全部用户免广告可直接下载' : '仅会员免广告下载，其他用户需观看广告'
					// 显示广告下载模态框
					this.showAdModal = true
				}
			},
			// 会员专属资源模态框点击事件处理
			handleVipResourceModalClick(event) {
				this.showVipResourceModal = false
				if (event.index === 1) {
					uni.showToast({ title: '当前版本未提供会员功能', icon: 'none' })
				}
			},
			// 积分下载模态框点击事件处理
			handlePointsModalClick(event) {
				// 关闭模态框
				this.showPointsModal = false
				
				if (event.index === 0) {
					// 看广告下载
					uni.showLoading({
						title: '广告加载中',
						mask: true
					})
					this.showAd = true
				} else if (event.index === 1) {
					// 确认支付，使用积分下载
					this.downloadByPoints()
				}
			},
			// 广告下载模态框点击事件处理
			handleAdModalClick(event) {
				// 关闭模态框
				this.showAdModal = false
				
				if (event.index === 0) {
					// 开通会员入口在开源版中不提供
					uni.showToast({ title: '当前版本未提供会员功能', icon: 'none' })
				} else if (event.index === 1) {
					// 确认下载，观看广告
					uni.showLoading({
						title: '广告加载中',
						mask: true
					})
					this.showAd = true
				}
			},
			// 积分下载方法
		downloadByPoints() {
			// 确保积分支付后不会弹出广告
			this.showAd = false
			uni.showLoading({
				title: '💎 积分扣除中',
				mask: true
			})
			
			this.$api.apiResourceDownloadPoints({
				uid: this.uid
			}).then(result => {
				uni.hideLoading()
				// 确保积分支付后不会弹出广告
				this.showAd = false
				if (result.code == 1) {
					this.openDownloadLink(result.data.file_url)
					// 更新用户积分
					this.userPoints = parseFloat(this.userPoints) - parseFloat(this.resourceContent.integral)
				} else {
					this.$func.showToast(result.msg || '积分下载失败，请稍后重试')
				}
			}).catch(err => {
				uni.hideLoading()
				this.$func.showToast('网络请求失败，请检查网络连接后重试')
				console.error('积分下载失败:', err)
			})
		},
			// 下载链接落地：能打开就打开，不能打开就保存，都不行再复制
			openDownloadLink(url) {
				if (!url) {
					this.$func.showToast('下载链接无效')
					return
				}
				// #ifdef H5
				const win = window.open(url, '_blank')
				// 浏览器拦截弹窗时降级为复制
				if (!win) this.$func.setClipboardData(url, '链接已复制，请到浏览器打开')
				return
				// #endif

				// #ifdef APP-PLUS
				uni.showLoading({ title: '开始下载', mask: true })
				const task = plus.downloader.createDownload(url, {}, (d, status) => {
					uni.hideLoading()
					if (status === 200) {
						plus.runtime.openFile(d.filename)
					} else {
						this.$func.setClipboardData(url, '下载失败，链接已复制')
					}
				})
				task.start()
				return
				// #endif

				// #ifdef MP-WEIXIN
				// 小程序仅支持打开文档类文件，其余类型只能复制后到外部打开
				if (/\.(docx?|xlsx?|pptx?|pdf)$/i.test(url)) {
					uni.showLoading({ title: '正在下载', mask: true })
					uni.downloadFile({
						url,
						success: (res) => {
							uni.hideLoading()
							if (res.statusCode === 200) {
								uni.openDocument({
									filePath: res.tempFilePath,
									showMenu: true,
									fail: () => this.$func.setClipboardData(url, '链接已复制，请到浏览器打开')
								})
							} else {
								this.$func.setClipboardData(url, '链接已复制，请到浏览器打开')
							}
						},
						fail: () => {
							uni.hideLoading()
							this.$func.setClipboardData(url, '链接已复制，请到浏览器打开')
						}
					})
					return
				}
				this.$func.setClipboardData(url, '链接已复制，请到浏览器打开')
				// #endif
			},
			fetchResourceContent() {
				uni.showLoading({
					title: '努力加载中',
					mask: true
				})
				this.$api.apiResourceContent({
					uid: this.uid
				}).then(res => {
					uni.hideLoading()
					this.resourceContent = res.data
					// 获取用户积分信息
					this.fetchUserPoints()
				})
			},
			// 获取用户积分
			fetchUserPoints() {
				this.$api.apiUserInfo().then(res => {
					if (res.code === 1) {
						this.userPoints = res.data.integral || 0
					}
				})
			},
			// 预览资源
			previewResource() {
				if (this.resourceContent.preview_url) {
					// 如果有预览链接，打开预览页面
					uni.navigateTo({
						url: `/subpages/resource/preview?url=${encodeURIComponent(this.resourceContent.preview_url)}&title=${encodeURIComponent(this.resourceContent.title)}`
					})
				} else if (this.resourceContent.cover) {
					// 如果只有封面图，预览图片
					uni.previewImage({
						urls: [this.resourceContent.cover]
					})
				} else {
					this.$func.showToast('暂无预览资源');
				}
			}
		},
		onShareAppMessage() {
			return {
				title: this.resourceContent.title,
				imageUrl: this.resourceContent.cover,
				desc: this.resourceContent.title,
				path: '/subpages/resource/content?uid=' + this.resourceContent.uid,
				bgImgUrl: this.cover,
			}
		},
		onShareTimeline() {
			return {
				title: this.resourceContent.title,
				imageUrl: this.resourceContent.cover,
				desc: this.resourceContent.title,
				path: '/subpages/resource/content?uid=' + this.resourceContent.uid,
				bgImgUrl: this.resourceContent.cover,
			}
		}
	}
</script>

<style lang="scss" scoped>
	@import "@/scss/custom_nav_bar.scss";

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
	.nav_title {
		-webkit-background-clip: text;
		background-clip: text;

		&--wrap {
			position: relative;
			display: flex;
			// height: 120rpx;
			font-size: 30rpx;
			align-items: center;
			// justify-content: center;
			// font-weight: bold;
			background-image: url('data:image/png;base64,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');
			background-size: cover;
		}
	}
	
	// 资源预览样式
	.preview-container {
		width: 100%;
		min-height: 300rpx;
		background-color: #f5f5f5;
		
		.preview-image {
			width: 100%;
			height: 400rpx;
			background-color: #fff;
		}
		
		.no-preview {
			padding: 50rpx;
		}
	}
	
	.page-template {
		min-height: 100vh;
		// background-color: #E6FBFB;
	}
</style>

