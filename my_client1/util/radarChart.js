/**
 * 学情雷达绘制（五维）
 * @param {string} canvasId 画布 id
 * @param {Object} vm 组件/页面实例
 * @param {number} size 画布边长（px）
 * @param {number[]} values 各维度得分（0-100），顺序：顶部、右上、右下、左下、左上
 */
import { themeState } from './themeStore.js'
import { hexToRgba } from './themeColor.js'

export default function drawRadarChart(canvasId, vm, size, values) {
  if (!size || !Array.isArray(values) || values.length === 0) return
  const ctx = uni.createCanvasContext(canvasId, vm)
  // 画布不支持 CSS 变量，直接取响应式主题色
  const mainColor = themeState.mainColor || '#42B476'
  const subColor = themeState.subColor || '#0FC18B'
  const center = size / 2
  const radius = size * 0.36
  const axisCount = values.length
  const pointAt = (index, scale) => {
    const angle = (-90 + index * (360 / axisCount)) * Math.PI / 180
    return {
      x: center + Math.cos(angle) * radius * scale,
      y: center + Math.sin(angle) * radius * scale
    }
  }

  // 网格
  for (let level = 5; level >= 1; level--) {
    ctx.beginPath()
    for (let i = 0; i < axisCount; i++) {
      const point = pointAt(i, level / 5)
      if (i === 0) {
        ctx.moveTo(point.x, point.y)
      } else {
        ctx.lineTo(point.x, point.y)
      }
    }
    ctx.closePath()
    ctx.setStrokeStyle('#E9EDF5')
    ctx.setLineWidth(1)
    ctx.stroke()
  }

  // 轴线
  for (let i = 0; i < axisCount; i++) {
    const point = pointAt(i, 1)
    ctx.beginPath()
    ctx.moveTo(center, center)
    ctx.lineTo(point.x, point.y)
    ctx.setStrokeStyle('#EEF1F7')
    ctx.setLineWidth(1)
    ctx.stroke()
  }

  // 数据区域
  ctx.beginPath()
  for (let i = 0; i < axisCount; i++) {
    const point = pointAt(i, Math.max(0, Math.min(100, values[i])) / 100)
    if (i === 0) {
      ctx.moveTo(point.x, point.y)
    } else {
      ctx.lineTo(point.x, point.y)
    }
  }
  ctx.closePath()
  const gradient = ctx.createLinearGradient(center, center - radius, center, center + radius)
  gradient.addColorStop(0, hexToRgba(mainColor, 0.40))
  gradient.addColorStop(1, hexToRgba(subColor, 0.40))
  ctx.setFillStyle(gradient)
  ctx.fill()
  ctx.setStrokeStyle(mainColor)
  ctx.setLineWidth(2)
  ctx.stroke()

  // 顶点
  for (let i = 0; i < axisCount; i++) {
    const point = pointAt(i, Math.max(0, Math.min(100, values[i])) / 100)
    ctx.beginPath()
    ctx.arc(point.x, point.y, 3, 0, Math.PI * 2)
    ctx.setFillStyle(mainColor)
    ctx.fill()
  }

  ctx.draw()
}
