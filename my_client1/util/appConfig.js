/**
 * 应用全局配置
 * 集中管理硬编码常量，便于多环境切换和安全维护
 */

let _baseUrl = null

function getBaseUrl() {
  if (_baseUrl !== null) return _baseUrl
  try {
    // 优先 H5 运行时注入
    if (typeof window !== 'undefined' && window.__APP_CONFIG__ && window.__APP_CONFIG__.baseUrl) {
      _baseUrl = window.__APP_CONFIG__.baseUrl
      return _baseUrl
    }
  } catch (e) {}
  try {
    // 其次本地存储覆盖（调试/灰度）
    const stored = typeof uni !== 'undefined' ? uni.getStorageSync('app_base_url') : null
    if (stored && stored.trim()) {
      _baseUrl = stored.trim()
      return _baseUrl
    }
  } catch (e) {}
  // 兜底
  _baseUrl = 'https://cx4vmw1d.allpp.cn/'
  return _baseUrl
}

export default {
  /** API 基址（懒加载，支持运行时覆盖） */
  get baseUrl() { return getBaseUrl() },

  /** 租户ID（当前单租户） */
  tenantId: 1,

  /** 用户识别码 */
  userCode: 'Mg==',

  // 注：豆包 AI 识别 Key 不在此硬编码（小程序包体可解，等同于公开）。
  // 识别统一走后端 api/exam.ai/recognize，租户级 AI 配置由 apiExamAiConfig() 运行时下发。
}
