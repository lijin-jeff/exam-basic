/**
 * 响应式底部导航装修状态（Vue.observable）
 *
 * 背景：globalData.sysConfig 非响应式，各页面原先在 onLoad/onShow 手动读一次 decoTabbar，
 * 冷启动时 api/index/config 尚未返回，首屏先渲染硬编码回退 tabbar（默认样式），
 * 配置到达后也不重绘，须等下次 onShow 才切换装修态。
 * 方案：用响应式 store 作 tabbar 装修配置唯一源；App 启动时同步 hydrate 持久化缓存、
 * 接口返回后写入 store，页面 computed 依赖 store，配置就绪即即时重绘。
 */
import Vue from 'vue'
import { mapTabbarConfig } from './decorate.js'

export const decoState = Vue.observable({
  // 首页导航（type=1：tabbar/style），null 时页面回退硬编码 tabbar
  tabbar: null
})

/**
 * 依据 sysConfig（api/index/config 的 data）重算导航装修状态；
 * 配置无效/未配置时 mapTabbarConfig 返回 null，消费端回退硬编码 tabbar，导航永不空。
 * @param {Object} sysConfig
 */
export function refreshDecoState(sysConfig) {
  try {
    decoState.tabbar = mapTabbarConfig(sysConfig || {})
  } catch (e) {
    decoState.tabbar = null
  }
}
