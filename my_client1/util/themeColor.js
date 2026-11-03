/**
 * 主题色派生工具：由主色/辅色推导出浅/深变体，供 CSS 变量注入使用。
 * 目的：让页面里原本写死的浅色底/深色态（如 $tn-main-lighter/-dark、渐变尾色）
 * 也能随「前端风格」主色变化，而不需要后台逐个下发派生色。
 */

function hexToRgb(hex) {
  if (!hex || typeof hex !== 'string') return null
  let h = hex.trim().replace('#', '')
  if (h.length === 3) h = h.split('').map((c) => c + c).join('')
  if (h.length !== 6) return null
  const n = parseInt(h, 16)
  if (isNaN(n)) return null
  return [(n >> 16) & 255, (n >> 8) & 255, n & 255]
}

function rgbToHex(r, g, b) {
  const to = (v) => ('0' + Math.max(0, Math.min(255, Math.round(v))).toString(16)).slice(-2)
  return '#' + to(r) + to(g) + to(b)
}

/** 与白色按比例混合（p 越大越浅），用于浅色背景/标签 */
export function mixWhite(hex, p) {
  const rgb = hexToRgb(hex)
  if (!rgb) return hex
  return rgbToHex(rgb[0] + (255 - rgb[0]) * p, rgb[1] + (255 - rgb[1]) * p, rgb[2] + (255 - rgb[2]) * p)
}

/** 与黑色按比例混合（p 越大越深），用于深色态/渐变尾色 */
export function mixBlack(hex, p) {
  const rgb = hexToRgb(hex)
  if (!rgb) return hex
  return rgbToHex(rgb[0] * (1 - p), rgb[1] * (1 - p), rgb[2] * (1 - p))
}

/** hex → rgba 字符串，供画布等不支持 CSS 变量的场景使用 */
export function hexToRgba(hex, alpha) {
  const rgb = hexToRgb(hex)
  if (!rgb) return hex
  return 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',' + alpha + ')'
}

function rgbToHsl(r, g, b) {
  r /= 255; g /= 255; b /= 255
  const max = Math.max(r, g, b)
  const min = Math.min(r, g, b)
  const l = (max + min) / 2
  let h = 0
  let s = 0
  if (max !== min) {
    const d = max - min
    s = l > 0.5 ? d / (2 - max - min) : d / (max + min)
    if (max === r) h = (g - b) / d + (g < b ? 6 : 0)
    else if (max === g) h = (b - r) / d + 2
    else h = (r - g) / d + 4
    h /= 6
  }
  return [h, s, l]
}

function hueOf(hex) {
  const rgb = hexToRgb(hex)
  if (!rgb) return -1
  const hsl = rgbToHsl(rgb[0], rgb[1], rgb[2])
  if (hsl[1] < 0.12) return -1
  return hsl[0] * 360
}

/** 色相环上的最短夹角（0~180 度） */
function hueGap(a, b) {
  const d = Math.abs(a - b) % 360
  return d > 180 ? 360 - d : d
}

// 主色/辅色都接近黑白灰时色相无意义，用这套冷色渐变兜底
const NEUTRAL_NAV_COLORS = ['#31C9E8', '#3D7EFF', '#3646FF', '#5F4FD9', '#892FE8', '#E72F8C']

/**
 * 图鸟 UI 内置彩色色板（tuniao-ui/theme.scss 的 $tn-color-*），按色相升序排成色环。
 * 顶部导航渐变取「主色在环上最近一格的相邻几色」，比手工旋转色相更贴近设计语言。
 * 注意：后台「前端风格」的 tenant/src/views/decoration/style/nav-colors.ts 有一份同内容副本，改动需同步。
 */
const TUNIAO_COLOR_WHEEL = [
  { name: '红', hex: '#E83A30' },
  { name: '橙红', hex: '#FF7043' },
  { name: '橙', hex: '#FFA726' },
  { name: '橙黄', hex: '#FFCA28' },
  { name: '黄', hex: '#FFF420' },
  { name: '黄绿', hex: '#D5EB00' },
  { name: '嫩绿', hex: '#A4E82F' },
  { name: '绿', hex: '#31E749' },
  { name: '青绿', hex: '#24F083' },
  { name: '蓝绿', hex: '#2DE8BD' },
  { name: '天蓝', hex: '#31C9E8' },
  { name: '蓝', hex: '#3D7EFF' },
  { name: '靛蓝', hex: '#3646FF' },
  { name: '蓝紫', hex: '#5F4FD9' },
  { name: '紫', hex: '#892FE8' },
  { name: '紫红', hex: '#E72F8C' }
]

const NAV_STOP_COUNT = 6

function isHexColor(v) {
  return typeof v === 'string' && /^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(v.trim())
}

/**
 * 取色环中与主色色相最接近的一格，从该格前一格开始沿环连续取 6 色，
 * 使主色落在渐变靠前的位置，同时获得 6 个可辨的邻近色。
 * 主色接近黑白灰（无色相）时返回空数组。
 */
function tuniaoNearbyColors(hex) {
  const wheel = TUNIAO_COLOR_WHEEL
  const target = hueOf(hex)
  if (target < 0) return []
  let best = 0
  let bestGap = Infinity
  for (let i = 0; i < wheel.length; i++) {
    const gap = hueGap(hueOf(wheel[i].hex), target)
    if (gap < bestGap) {
      bestGap = gap
      best = i
    }
  }
  const start = (best - 1 + wheel.length) % wheel.length
  const out = []
  for (let i = 0; i < NAV_STOP_COUNT; i++) out.push(wheel[(start + i) % wheel.length].hex)
  return out
}

/** 按主色（无色相时退到辅色）推导顶部渐变的 6 个色标 */
function themeNavColors(main, sub) {
  const byMain = tuniaoNearbyColors(main)
  if (byMain.length) return byMain
  const bySub = tuniaoNearbyColors(sub)
  return bySub.length ? bySub : NEUTRAL_NAV_COLORS.slice()
}

/** 后台下发的顶部渐变色数组：过滤非法值，够 6 个才用下发值，否则按主题色推导 */
function resolveNavColors(navColors, main, sub) {
  const list = Array.isArray(navColors) ? navColors.filter(isHexColor).map((c) => c.trim()) : []
  if (list.length >= NAV_STOP_COUNT) return list.slice(0, NAV_STOP_COUNT)
  return themeNavColors(main, sub)
}

/**
 * 生成注入到页面根节点的 CSS 变量声明串。
 * 各变量在 SCSS 中以 var(--theme-main-lighter, 兜底) 使用，绑定失败即回退原色。
 */
export function buildThemeVars(main, sub, navColors) {
  const m = main || '#42B476'
  const s = sub || '#0FC18B'
  const stops = resolveNavColors(navColors, m, s)
  const vars = [
    '--theme-main:' + m,
    '--theme-sub:' + s,
    '--theme-main-soft:' + mixWhite(m, 0.18),
    '--theme-main-light:' + mixWhite(m, 0.6),
    '--theme-main-lighter:' + mixWhite(m, 0.9),
    '--theme-main-dark:' + mixBlack(m, 0.2)
  ]
  for (let i = 0; i < NAV_STOP_COUNT; i++) {
    vars.push('--theme-nav-' + (i + 1) + ':' + stops[i % stops.length])
  }
  return vars.join(';')
}
