/**
 * 页面状态缓存工具
 * 用于自绘 TabBar 架构下，页面通过 redirectTo 切换时保留 UI 状态
 *
 * 用法：
 *   import pageState from '@/util/pageState'
 *
 *   // 页面 data 里
 *   data() { return { ...pageState.restore('knowledge_index', { foo: 'default' }) } }
 *
 *   // 页面 onHide / 跳转前
 *   onHide() { pageState.save('knowledge_index', this, ['foo', 'scrollTop']) }
 */

const PREFIX = 'page_state_'

export default {
  /**
   * 保存当前页面的指定字段到 storage
   * @param {string} key 页面唯一标识
   * @param {Object} ctx this 上下文
   * @param {string[]} fields 要缓存的字段名列表
   */
  save(key, ctx, fields) {
    if (!key || !ctx || !fields) return
    const state = {}
    fields.forEach(f => {
      try {
        const v = ctx[f]
        // 跳过函数和非 JSON-safe 的值
        if (typeof v === 'function') return
        // Vue 可能有 getter/setter，用 JSON 验证可序列化
        JSON.stringify(v)
        state[f] = v
      } catch (e) {
        // 不可序列化的字段跳过
      }
    })
    if (Object.keys(state).length > 0) {
      try {
        uni.setStorageSync(PREFIX + key, state)
      } catch (e) {
        console.warn('pageState.save failed', e)
      }
    }
  },

  /**
   * 从 storage 恢复页面状态
   * @param {string} key 页面唯一标识
   * @param {Object} defaults 默认值（缓存缺失时返回）
   * @returns {Object} 合并后的状态对象
   */
  restore(key, defaults = {}) {
    try {
      const cached = uni.getStorageSync(PREFIX + key)
      if (cached && typeof cached === 'object' && Object.keys(cached).length > 0) {
        return { ...defaults, ...cached }
      }
    } catch (e) {}
    return { ...defaults }
  },

  /**
   * 清除指定页面缓存
   */
  clear(key) {
    try { uni.removeStorageSync(PREFIX + key) } catch (e) {}
  },

  /**
   * 清除所有页面缓存
   */
  clearAll() {
    try {
      const info = uni.getStorageInfoSync()
      if (!info || !info.keys) return
      info.keys.forEach(k => {
        if (k && k.indexOf(PREFIX) === 0) {
          uni.removeStorageSync(k)
        }
      })
    } catch (e) {}
  }
}
