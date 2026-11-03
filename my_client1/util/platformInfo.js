/**
 * 设备/平台信息兼容层
 *
 * 微信小程序基础库 3.17.2 起，wx.getSystemInfoSync() / wx.getSystemInfo / uni.getSystemInfoSync()
 * 均标记为 deprecated，调用时会刷屏告警。微信官方替代 API：
 *   - getDeviceInfo()   → brand / model / system / platform
 *   - getWindowInfo()   → windowWidth / windowHeight / pixelRatio / screenWidth / statusBarHeight / safeArea...
 *   - getAppBaseInfo()  → version / language / SDKVersion / theme / enableDebug...
 *
 * 三 API 均为**同步**，且可用 uni.* 调用（非微信端 uni 会自行适配）。
 * 此处提供 getPlatformDeviceInfo() 合并三者返回，字段口径与旧 getSystemInfoSync 保持一致，
 * 业务代码一处替换即可消除微信端告警；非微信端继续走 uni.getSystemInfoSync() 无 deprecation 风险。
 */

/**
 * 获取合并后的设备/窗口/应用信息（单次同步调用，字段兼容旧 getSystemInfoSync）
 * @returns {Object} 包含 brand / model / system / platform / windowWidth / windowHeight /
 *                   statusBarHeight / screenWidth / screenHeight / pixelRatio / safeArea /
 *                   language / version / SDKVersion / theme 等字段
 */
export function getPlatformDeviceInfo() {
  // #ifdef MP-WEIXIN
  try {
    // 用 uni.* 让编译器自动条件化：MP-WEIXIN 下 uni 会代理到 wx
    const dev = uni.getDeviceInfo ? uni.getDeviceInfo() : {}
    const win = uni.getWindowInfo ? uni.getWindowInfo() : {}
    const base = uni.getAppBaseInfo ? uni.getAppBaseInfo() : {}
    return {
      ...dev,
      ...win,
      ...base,
      // 兼容旧字段名别名（个别旧代码可能依赖 windowHeight 等）
      windowWidth: win.windowWidth,
      windowHeight: win.windowHeight,
      statusBarHeight: win.statusBarHeight,
      screenWidth: win.screenWidth,
      screenHeight: win.screenHeight,
      pixelRatio: win.pixelRatio,
      safeArea: win.safeArea,
    }
  } catch (e) {
    // 极端兜底（低基础库/非微信端老版本）
    // eslint-disable-next-line no-console
    console.warn('[platformInfo] 新 API 不可用，回退 uni.getSystemInfoSync', e)
    // #endif
    return uni.getSystemInfoSync() || {}
    // #ifdef MP-WEIXIN
  }
  // #endif

  // #ifndef MP-WEIXIN
  return uni.getSystemInfoSync() || {}
  // #endif
}

/**
 * 仅获取 uni 运行端标识（mp-weixin / app-plus / h5 / mp-alipay ...）
 * 用 process.env.UNI_PLATFORM：uni-app 在编译时通过 DefinePlugin 注入的全局常量，
 * 零运行时开销，且不会触发任何 deprecation warning。
 */
export function getPlatform() {
  return (process.env.UNI_PLATFORM || '').toLowerCase() || ''
}

/**
 * 仅获取 platform + system（判断 iOS / Android / Harmony / macOS）
 */
export function getPlatformAndSystem() {
  // #ifdef MP-WEIXIN
  try {
    const dev = uni.getDeviceInfo ? uni.getDeviceInfo() : {}
    const platform = (dev.platform || '').toLowerCase() || ''
    const system = (dev.system || '').toLowerCase() || ''
    return { platform, system }
  } catch (e) {
    return { platform: '', system: '' }
  }
  // #endif
  // #ifndef MP-WEIXIN
  try {
    const sys = uni.getSystemInfoSync() || {}
    return {
      platform: (sys.platform || '').toLowerCase() || '',
      system: (sys.system || '').toLowerCase() || '',
    }
  } catch (e) {
    return { platform: '', system: '' }
  }
  // #endif
}
