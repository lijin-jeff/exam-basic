<script>
import Vue from 'vue'
import store from '@/store/index.js'
import updateCustomBarInfo from '@/tuniao-ui/libs/function/updateCustomBarInfo.js'
import configApi from '@/util/api/config.js'
import ApiCache from '@/util/apiCache.js'
import { dataCache } from '@/util/performance.js'
import { setThemeState } from '@/util/themeStore.js'
import { cleanupLegacyExamProgress } from '@/util/examProgressManager.js'
import { refreshDecoState } from '@/util/decoStore.js'
import { initPcScale } from '@/util/pcScale.js'
import { getPlatformDeviceInfo } from '@/util/platformInfo.js'

export default {
  globalData: {
    showAd: false,
    defaultAvatar: 'https://datiqiniu.allpp.cn/static/userinfo_avatar.png',
    mainColor: "#42B476",
    mainErrorColor: "#E83A30",
    // 辅助色与按钮文字色（由后台“前端风格”装修配置覆盖，下为默认值）
    subColor: "#0FC18B",
    mainBtnColor: "#FFFFFF",
    subBtnColor: "#FFFFFF",
    // 顶部导航渐变色（后台下发主题色附近的几色，空则由图鸟色环按主色推导）
    navColors: [],
    mobile: '1234567890',//客服手机号，可以后台设置。会被接口数据覆盖
    serviceQrCode: 'https://datiqiniu.allpp.cn/static/qrCode.png', // 默认值，，可以后台设置。会被接口数据覆盖
    otherSettings: {},// 其他配置项，用于存储其他自定义配置
    integralRes: '',// 积分配置，用于显示用户积分规则
    sysConfig: { website: {} },// 系统配置项，用于存储系统配置
    customerWechat: '',//客服微信号，可以后台设置。会被接口数据覆盖
    customerName: '',//客服姓名，可以后台设置。会被接口数据覆盖
    customerCompany: '',//客服公司，可以后台设置。会被接口数据覆盖
    customerPosition: '',//客服职位，可以后台设置。会被接口数据覆盖
    adConfig: '',// 免广告配置，用于控制广告显示
    copyRight: '',// 底部版权信息
    // 豆包AI识别：小程序不持有也不下发 API Key，识别统一走后端 exam/ai 代理（密钥仅存服务端），避免源码写死泄露
    doubaoApiKey: '',
    // 用户信息
    userInfo: {},
    // 添加网站配置相关字段
    shopName: '',
    h5Favicon: '',
    shopLogo: '',
    domain: ''
  },
  data() {
    return {
      // 配置缓存管理
      configCache: {
        // 缓存有效期（30天）
        expiry: 30 * 24 * 60 * 60 * 1000,
        // 缓存数据
        data: {
          sysConfig: null,
          integralRes: null,
          otherSettings: null
        },
        // 缓存时间戳
        timestamps: {
          sysConfig: 0,
          integralRes: 0,
          otherSettings: 0
        }
      },
      // 请求状态标志，防止重复请求
      isRequesting: {
        sysConfig: false,
        integralRes: false,
        otherSettings: false
      }
    }
  },
  onLaunch: function() {
    // 性能优化：启动时的异步初始化
    this.initApp()
    
    // 初始化PC端特有能力
    this.initPCCapabilities()
    // PC 尺度：监听窗口宽度，供模板里的 rpxSize() 选择 px/rpx
    initPcScale()
    
    // 将需要外部调用的方法挂载到globalData中
    this.globalData.fetchOtherSettings = this.fetchOtherSettings
    this.globalData.fetchAllConfigs = this.fetchAllConfigs
  },
  
  onShow: function() {
    // 前台/重新进入时刷新主题色，使后台改“前端风格”后无需重新编译即可生效
    if (this.fetchThemeStyle) this.fetchThemeStyle().catch(() => {})
    // 广播回前台：答题页据此按墙钟校正倒计时（组件被嵌入页面时不触发页面钩子，只能靠全局广播）
    uni.$emit('appWillEnterForeground')
  },
  
  methods: {
    // 性能优化：应用初始化
    initApp() {
      // 0. 先用上次缓存的主题色同步设值，保证冷启动首屏即正确（避免闪默认色）
      this.hydrateThemeFromCache()
      // 0.1 同步 hydrate sysConfig 持久化缓存，首屏底部导航即用装修态（避免闪默认硬编码 tabbar）
      this.hydrateSysConfigFromCache()
      // 0.2 清理旧版无题库维度的答题进度缓存（这类进度可能跨题库恢复，必须作废）
      cleanupLegacyExamProgress()
      // 1. 先初始化设备信息（同步）
      this.initDeviceInfo()
      
        this.fetchAllConfigs().catch(err => {
          console.error('配置初始化失败:', err)
        })
      
      // 冷启动同步一次用户信息（含 is_admin 等权限字段），修正陈旧的本地权限缓存
      // 未登录时方法内部会直接返回，不发请求（避免 401 被拦截器跳登录页）
      this.fetchUserInfo().catch(err => {
        console.warn('启动时同步用户信息失败:', err)
      })
      
      // #ifdef MP-WEIXIN
        this.checkUpdate()
      // #endif
    },
    
    // 性能优化：初始化设备信息（使用新API）
    initDeviceInfo() {
      try {
        let deviceInfo
        let platform
        let system
        
        // #ifdef MP-WEIXIN
        // 微信小程序：使用新的API替代已废弃的 getSystemInfoSync
        deviceInfo = uni.getSystemInfoSync()
        const systemInfo = wx.getSystemSetting()
        // 优先使用systemInfo中的信息，确保能正确检测鸿蒙系统
        platform = (systemInfo.platform || deviceInfo.platform)?.toLowerCase() || ''
        system = (systemInfo.system || deviceInfo.system)?.toLowerCase() || ''
        // 额外检查是否为鸿蒙系统（微信小程序环境下的特殊处理）
        if (platform === 'android' && (system.includes('harmony') || system.includes('鸿蒙'))) {
          platform = 'harmony'
        }
        // #endif
        
        // #ifndef MP-WEIXIN
        // 非微信平台：使用传统 API
        deviceInfo = uni.getSystemInfoSync()
        platform = deviceInfo.platform?.toLowerCase() || ''
        system = deviceInfo.system?.toLowerCase() || ''
        // #endif
        
        // 判断是否为ios设备
        if (platform.indexOf('ios') != -1 && (system.indexOf('ios') != -1 || system.indexOf('macos') != -1)) {
          Vue.prototype.SystemPlatform = 'apple'
        } else if (platform.indexOf('android') != -1 && system.indexOf('android') != -1) {
          Vue.prototype.SystemPlatform = 'android'
        } else if (platform.indexOf('harmony') != -1 || system.indexOf('harmony') != -1) {
          Vue.prototype.SystemPlatform = 'harmony'
        } else {
          Vue.prototype.SystemPlatform = 'devtools'
        }
        // #ifdef MP-WEIXIN
        // PC 导航接管状态（窗口尺寸变化时由 initPCCapabilities 重算）
        this.syncPcNavState()
        // #endif
      } catch (e) {
        console.error('获取设备信息失败:', e)
      }
      
      // 获取状态栏信息
      updateCustomBarInfo().then((res) => {
        store.commit('$tStore', {
          name: 'vuex_status_bar_height',
          value: res.statusBarHeight
        })
        store.commit('$tStore', {
          name: 'vuex_custom_bar_height',
          // PC 大屏用系统导航栏，自定义导航高度置 0，自动坍缩各页 tn-navbg 占位与 paddingTop
          value: store.state.vuex_is_pc ? 0 : res.customBarHeight
        })
      })
    },
    
    // 性能优化：检查更新（更新不触碰本地数据；失败提供手动重试）
    checkUpdate(isRetry = false) {
      if (!wx.canIUse('getUpdateManager')) {
        return
      }
      
      // 重试时重新获取实例并重新注册回调（微信不支持解绑，重复注册以最后一次为准）
      const updateManager = wx.getUpdateManager()
      if (!updateManager) return
      
      updateManager.onCheckForUpdate((res) => {
        if (!res.hasUpdate) {
          if (isRetry) uni.showToast({ title: '已是最新版本', icon: 'none' })
          return
        }
        
        updateManager.onUpdateReady(() => {
          uni.showModal({
            title: '更新提示',
            content: '新版本已下载完成，重启后生效，本地数据与登录状态不受影响',
            confirmText: '立即重启',
            cancelText: '稍后',
            success: (res) => {
              if (res.confirm) updateManager.applyUpdate()
            }
          })
        })
        
        updateManager.onUpdateFailed(() => {
          uni.showModal({
            title: '更新失败',
            content: '新版本下载失败，请检查网络后重试；若多次失败，可彻底关闭小程序进程后重新打开',
            confirmText: '重试',
            cancelText: '稍后',
            success: (res) => {
              if (res.confirm) this.checkUpdate(true)
            }
          })
        })
      })
    },

    // 检查缓存是否有效
    isCacheValid(cacheKey) {
      const now = Date.now()
      return this.configCache.data[cacheKey] && 
             (now - this.configCache.timestamps[cacheKey]) < this.configCache.expiry
    },
    
    // 统一配置获取方法
    async fetchConfig(apiFunc, cacheKey, dataMap = {}, specialMapping = null) {
      // 禁用本地缓存，确保每次都从API获取最新数据
      // 问题：缓存可能保存了无效数据，导致后续请求不发出
      
      // 防止重复请求
      if (this.isRequesting[cacheKey]) {
        // 等待当前请求完成
        return new Promise((resolve) => {
          const check = setInterval(() => {
            if (!this.isRequesting[cacheKey]) {
              clearInterval(check)
              resolve(this.configCache.data[cacheKey] || null)
            }
          }, 100)
        })
      }
      
      try {
        // 设置请求状态为true
        this.isRequesting[cacheKey] = true
        
        // 获取配置数据
        const result = await apiFunc()
        // 严格检查result格式
        if (!result || typeof result !== 'object') {
          console.error(`${cacheKey} API返回结果格式错误:`, result)
          return result
        }
        
        // 只保存有效的数据到缓存
        if (result.data && typeof result.data === 'object') {
          // 更新缓存
          this.configCache.data[cacheKey] = result
          this.configCache.timestamps[cacheKey] = Date.now()
          
          const updates = {}
          
          // 基础映射
          for (const [apiKey, globalKey] of Object.entries(dataMap)) {
            const value = result.data[apiKey]
            if (value !== undefined) {
              updates[globalKey] = value
            }
          }
          
          // 特殊映射处理
          if (specialMapping && typeof specialMapping === 'function') {
            specialMapping(result.data, updates)
          }
          
          // 一次性更新globalData，减少响应式更新次数
          if (Object.keys(updates).length > 0) {
            Object.assign(this.globalData, updates)
            // 打印更新后的globalData
          }
        } else {
          console.warn(`${cacheKey} API返回结果中缺少data字段或data不是对象:`, result)
          // 无效数据不保存到缓存
          this.configCache.data[cacheKey] = null
        }
        
        return result
      } catch (error) {
        console.error(`获取${cacheKey}失败:`, error)
        // 缓存无效时返回null，否则返回缓存数据
        return this.configCache.data[cacheKey] || null
      } finally {
        // 设置请求状态为false
        this.isRequesting[cacheKey] = false
      }
    },
    
    // 并行获取所有配置，提高首屏加载速度
    async fetchAllConfigs() {
        // 并行获取所有配置，减少等待时间
        await Promise.all([
          this.fetchIntegralConfig(),
          this.fetchOtherSettings(),
          this.fetchSystemConfig(),
          this.fetchThemeStyle()
        ])
    },

    // 获取系统风格（主题色/辅助色），覆盖 globalData.mainColor / subColor
    async fetchThemeStyle() {
      try {
        const result = await configApi.getDecorateStyle()
        const raw = result && result.data && result.data.data
        if (!raw) return
        const style = typeof raw === 'string' ? JSON.parse(raw) : raw
        if (style && typeof style === 'object') {
          this.applyThemeStyle(style)
          // 缓存供下次冷启动同步首值
          try { uni.setStorageSync('themeStyle', style) } catch (e) {}
        }
      } catch (error) {
        console.error('获取系统风格失败:', error)
      }
    },

    // 应用主题色到 globalData 并广播（globalData 非响应式，页面靠 onShow、组件靠 themeUpdated 事件同步）
    applyThemeStyle(style) {
      if (!style || typeof style !== 'object') return
      if (style.main_color) this.globalData.mainColor = style.main_color
      if (style.aux_color) this.globalData.subColor = style.aux_color
      if (style.main_btn_color) this.globalData.mainBtnColor = style.main_btn_color
      if (style.aux_btn_color) this.globalData.subBtnColor = style.aux_btn_color
      const navColors = Array.isArray(style.nav_colors)
        ? style.nav_colors.filter((c) => typeof c === 'string' && /^#[0-9a-fA-F]{3,8}$/.test(c.trim())).map((c) => c.trim())
        : []
      if (navColors.length) this.globalData.navColors = navColors
      // 同步响应式主题源，驱动 :style="themeVars" 页面即时重绘
      setThemeState({
        mainColor: this.globalData.mainColor,
        subColor: this.globalData.subColor,
        mainBtnColor: this.globalData.mainBtnColor,
        subBtnColor: this.globalData.subBtnColor,
        navColors: this.globalData.navColors
      })
      uni.$emit('themeUpdated')
    },

    // 冷启动同步读上次缓存的主题色，先于异步请求上屏，避免首屏闪默认色
    hydrateThemeFromCache() {
      try {
        const cached = uni.getStorageSync('themeStyle')
        if (cached && typeof cached === 'object') this.applyThemeStyle(cached)
      } catch (e) {}
    },

    // 冷启动同步读 sysConfig 持久化缓存（dataCache persist），先于异步请求写入 globalData 与装修 store
    hydrateSysConfigFromCache() {
      try {
        const cached = dataCache.get('sysConfig')
        const payload = cached && cached.data
        if (payload && typeof payload === 'object') {
          this.applySysConfig(payload)
          refreshDecoState(payload)
        }
      } catch (e) {}
    },

    // sysConfig 写入 globalData（网站信息映射），缓存 hydrate 与接口回包共用
    applySysConfig(data) {
      if (!data || typeof data !== 'object') return
      const websiteData = data.website || {}
      this.globalData.shopName = websiteData.shop_name || ''
      this.globalData.h5Favicon = websiteData.h5_favicon || ''
      this.globalData.shopLogo = websiteData.shop_logo || ''
      this.globalData.domain = data.domain || ''
      this.globalData.sysConfig.website = websiteData
      this.globalData.sysConfig = data
    },
    
    // 获取积分配置
    fetchIntegralConfig() {
      return this.fetchConfig(
        configApi.getIntegralSettings,
        'integralRes',
        {},
        (data) => {
          // 直接更新globalData，避免不必要的映射
          this.globalData.integralRes = data
        }
      )
    },
    
    // 获取其他设置
    fetchOtherSettings() {
      return this.fetchConfig(
        configApi.getOtherSettings,
        'otherSettings',
        {
          'customer_qrcode': 'serviceQrCode',
          'customer_wechat': 'customerWechat',
          'copyright': 'copyRight',
          'customer_name': 'customerName',
          'customer_company': 'customerCompany',
          'customer_position': 'customerPosition',
          'customer_mobile': 'mobile',
          'member_settings': 'member_settings',
          'adConfig': 'adConfig'
        },
        (data, updates) => {
          // 将完整的otherSettings数据更新到globalData中
          this.globalData.otherSettings = data
        }
      )
    },
    
    // 获取系统配置
    fetchSystemConfig() {
      // 恢复使用ApiCache，确保缓存机制正常工作
      return this.fetchConfig(
        () => ApiCache.getSysConfig(configApi.getSysConfig),
        'sysConfig',
        {},
        (data) => {
          // 处理网站配置
          this.applySysConfig(data)
          // 同步响应式装修源，已渲染页面的底部导航即时切换装修态（无需等下次 onShow）
          refreshDecoState(data)
        }
      )
    },
    
    // 检查用户信息是否已缓存
    async fetchUserInfo() {
      try {
        // 统一走 userStore 的强制刷新：内部已做登录判定 + is_admin 等字段兜底 + 写入本地缓存与 globalData
        const { refreshUserInfo } = await import('@/util/userStore.js')
        const userInfo = await refreshUserInfo({ force: true })
        
        if (userInfo && Object.keys(userInfo).length > 0) {
          return userInfo
        }
        
        console.warn('未获取到用户信息（可能未登录或接口异常）')
        return null
      } catch (error) {
        console.error('获取用户信息失败:', error)
        return null
      }
    },
    
    // 获取应用全局配置数据 - 兼容旧方法调用
    fetchGlobalConfig() {
      return Promise.all([
        this.fetchIntegralConfig(),
        this.fetchOtherSettings()
      ])
    },
    
    // 获取系统配置数据 - 兼容旧方法调用
    fetchSysConfig() {
      return this.fetchSystemConfig()
    },
    
    // PC 导航接管：微信 PC 客户端且窗口 ≥1024 时隐藏自定义导航，改用系统标题栏 + 系统返回。
    // 尺度/布局断点是 750（util/pcScale.js、scripts/pc-wxss-scale.js、页面 @media），
    // 导航单独保持 1024：降到 750 会把首页顶部的头像/搜索栏一并隐藏。
    syncPcNavState() {
      try {
        const info = getPlatformDeviceInfo()
        const platform = (info.platform || '').toLowerCase()
        const width = Number(info.windowWidth) || 0
        const isPC = (platform === 'windows' || platform === 'mac' || platform === 'macos') && width >= 1024
        store.commit('$tStore', { name: 'vuex_is_pc', value: isPC })
      } catch (error) {
        console.error('PC 导航状态计算失败:', error)
      }
    },

    // 初始化PC端特有能力
    initPCCapabilities() {
      // #ifdef MP-WEIXIN
      // 监听窗口大小变化：跨断点后立即重算导航接管状态与导航栏高度，
      // 避免 CSS 已切到 PC 布局、JS 仍按手机形态渲染
      wx.onWindowResize((res) => {
        this.syncPcNavState()
        updateCustomBarInfo().then((info) => {
          store.commit('$tStore', { name: 'vuex_status_bar_height', value: info.statusBarHeight })
          store.commit('$tStore', { name: 'vuex_custom_bar_height', value: info.customBarHeight })
        }).catch(() => {})
        // 可以在这里触发全局事件，通知其他页面窗口大小变化
        this.$emit('windowResize', res.size)
      })
      
      // 获取系统信息，判断是否为PC端
      try {
        const deviceInfo = getPlatformDeviceInfo()
        // 存储设备信息到globalData
        this.globalData.deviceInfo = deviceInfo
        // 判断是否为PC端
        const platform = (deviceInfo.platform || '').toLowerCase()
        this.globalData.isPC = platform === 'windows' || platform === 'mac' || platform === 'macos'
      } catch (error) {
        console.error('获取设备信息失败:', error)
      }
      // #endif
    }
  }
}
</script>

<style lang="scss">
  /* 注意要写在第一行，同时给style标签加入lang="scss"属性 */
  @import './tuniao-ui/index.scss';
  @import './tuniao-ui/iconfont.css';

  /* 宽窗内容列宽：与 375 设计基准（1rpx=0.5px）配套，页面内容按手机宽度居中。
     样式侧统一用 var(--app-column-width)；JS 侧同名常量见 util/pcScale.js 的 CONTENT_MAX_WIDTH */
  page {
    --app-column-width: 414px;
  }

  @media (min-width: 750px) {
    /* 页面内容列：微信端 page 内边距不会收窄子元素宽度，只会把整块内容右移，
       因此改为给各页根容器统一限宽居中（下表覆盖全部页面根节点类名） */
    .page-root,
    .page,
    .container,
    .page-wrap,
    .common-question-container,
    .countdown-list-page,
    .follow-list,
    .countdown-detail,
    .daily-wrap,
    .stats-wrap,
    .my-note-list-page,
    .note-detail-page,
    .my-correction-list-page,
    .page-template,
    .components-time-line,
    .member-page,
    .page-column-root,
    .template-content,
    .template-help,
    .template-product,
    .template-ranking,
    .template-money,
    .template-news,
    .template-pay,
    .template-order,
    .template-message,
    .template-login {
      margin-left: auto;
      margin-right: auto;
      max-width: var(--app-column-width, 414px);
    }

    /* 固定底栏：统一与内容列对齐。命中的都是各页 fixed + bottom 的操作条 */
    .tn-footerfixed,
    .footerfixed,
    .bottom-bar,
    .sibling-bar,
    .bottom-action,
    .footer,
    .mastery-bar,
    .button-group,
    .bottom-buttons,
    .help-contact,
    .reply-input-bar {
      left: 0;
      right: 0;
      margin-left: auto;
      margin-right: auto;
      max-width: var(--app-column-width, 414px);
    }

    /* 全屏固定背景层：page 内边距会让无 left/right 的 fixed 元素按静态位置偏移，这里固定到视口 */
    .top-backgroup {
      left: 0;
      right: 0;
    }

    /* 固定顶栏：搜索条、tab 条、消息头、订单头 */
    .search-box,
    .tabs-fixed-container,
    .subject-manager-fixed,
    .tn-message-fixed,
    .order--wrap,
    .sk-tabbar,
    .switch-bar,
    /* 排行榜固定装饰层：宽度 100% 且无 left/right，不收窄会横向溢出 */
    .tn-satr {
      left: 0;
      right: 0;
      margin-left: auto;
      margin-right: auto;
      max-width: var(--app-column-width, 414px);
    }

    /* 授权页全屏遮罩：100vw 会撑破内容列 */
    .login-page {
      width: 100%;
    }
  }

  .tt-text-main-color {
		color: var(--theme-main, #{$view-theme});
	}

	/* 底部安全边距 start*/
	.tn-tabbar-height {
		min-height: 100rpx;
		height: calc(100rpx + env(safe-area-inset-bottom) / 2);
		height: calc(100rpx + constant(safe-area-inset-bottom));
	}

</style>
