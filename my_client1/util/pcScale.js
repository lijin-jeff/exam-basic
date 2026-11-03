/**
 * PC 尺度（宽屏窗口）下的 rpx 换算
 * ------------------------------------------------------------------
 * 样式表里的 rpx 由构建脚本 scripts/pc-wxss-scale.js 折成 px；
 * 但 JS 动态绑定的 :style 值（头像尺寸、banner 高度等）构建期读不到，
 * 这里用同一断点、同一系数做换算：宽屏返回 px，手机端原样返回 rpx。
 * 断点 750 + 系数 0.5：设计稿 750rpx = 375 逻辑 px，按手机视觉尺寸渲染；
 * 若按 1:1 折成 px，等同于把 750 宽设计稿铺到电脑窗口，字号/图标整体翻倍。
 *
 * 用法：模板里 rpxSize(80) / rpxSize('32rpx') / rpxSize(decoBannerHeight)
 */

import Vue from 'vue'
import { getPlatformDeviceInfo } from './platformInfo.js'

const WIDE_WIDTH = 750
// 1rpx 折算后的物理 px：375 设计基准 = 750rpx / 2
const WIDE_FACTOR = 0.5

function readWidth() {
  try {
    return Number((getPlatformDeviceInfo() || {}).windowWidth) || 0
  } catch (e) {
    return 0
  }
}

// 响应式：rpxSize 在渲染期读取 state.width，窗口宽度变化时用到它的组件会重渲染
const state = typeof Vue.observable === 'function'
  ? Vue.observable({ width: readWidth() })
  : { width: readWidth() }

export function initPcScale() {
  if (typeof uni === 'undefined' || typeof uni.onWindowResize !== 'function') return
  uni.onWindowResize((res) => {
    const size = (res && res.size) || {}
    const width = Number(size.windowWidth) || readWidth()
    if (width && width !== state.width) state.width = width
  })
}

export function rpxSize(value) {
  // 带其它单位/表达式（%、px、auto、calc…）原样透传，避免手机端把 100% 改写成 100rpx
  if (typeof value === 'string' && value.trim() && !/^-?\d*\.?\d+(rpx)?$/i.test(value.trim())) return value
  const num = parseFloat(value)
  if (!Number.isFinite(num)) return value
  if (state.width < WIDE_WIDTH) return num + 'rpx'
  const px = num * WIDE_FACTOR
  return (Number.isInteger(px) ? px : Math.round(px * 100) / 100) + 'px'
}

/** 多值字符串（如 '10rpx 18rpx'、'26rpx 0'）里的每个 rpx 都换算 */
export function rpxStyle(value) {
  if (typeof value !== 'string' || state.width < WIDE_WIDTH) return value
  return value.replace(/(-?\d*\.?\d+)rpx\b/g, (m, num) => {
    const v = parseFloat(num) * WIDE_FACTOR
    return (Number.isInteger(v) ? v : Math.round(v * 100) / 100) + 'px'
  })
}

/** 样式对象逐项做 rpx 换算 */
export function rpxStyleObject(style) {
  if (!style || state.width < WIDE_WIDTH) return style
  const out = {}
  for (const key of Object.keys(style)) out[key] = rpxStyle(style[key])
  return out
}

/**
 * 数值版换算：返回 px 数字，供 JS 里的位置/尺寸计算使用
 * 与 uni.upx2px 的区别：宽窗下按 0.5 系数折算，与样式表里的 rpx 覆盖保持一致
 */
export function rpxPx(value) {
  const num = parseFloat(value)
  if (!Number.isFinite(num)) return 0
  const width = state.width || readWidth()
  if (width >= WIDE_WIDTH) return num * WIDE_FACTOR
  return width ? (num * width) / 750 : num
}

// 宽窗内容列宽（px）：与 App.vue 的 --app-column-width 保持一致
export const CONTENT_MAX_WIDTH = 414

/** 当前窗口宽度：读 observable 的 state.width，在 computed 里调用可随窗口尺寸变化重算 */
export function getWindowWidth() {
  return state.width || readWidth()
}

export default {
  methods: { rpxSize, rpxStyle, rpxStyleObject, rpxPx }
}
