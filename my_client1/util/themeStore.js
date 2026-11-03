/**
 * 响应式主题状态（Vue.observable）
 *
 * 背景：getApp().globalData 非响应式，主题色变化后已渲染页面不会自动重绘。
 * 方案：用 Vue.observable 存主题色，作为响应式数据源；mixin 的 themeVars 与
 * 需要即时刷新的 computed 依赖它，主题更新时自动重算并触发视图更新。
 */
import Vue from 'vue'

export const themeState = Vue.observable({
  mainColor: '#42B476',
  subColor: '#0FC18B',
  mainBtnColor: '#FFFFFF',
  subBtnColor: '#FFFFFF',
  // 顶部导航渐变色（后台「前端风格」下发，空则由 themeColor 按主色在图鸟色环上推导）
  navColors: []
})

/**
 * 更新响应式主题（仅覆盖传入的非空字段）
 * @param {Object} s { mainColor, subColor, mainBtnColor, subBtnColor, navColors }
 */
export function setThemeState(s = {}) {
  if (!s) return
  if (s.mainColor) themeState.mainColor = s.mainColor
  if (s.subColor) themeState.subColor = s.subColor
  if (s.mainBtnColor) themeState.mainBtnColor = s.mainBtnColor
  if (s.subBtnColor) themeState.subBtnColor = s.subBtnColor
  if (Array.isArray(s.navColors) && s.navColors.length) themeState.navColors = s.navColors
}
