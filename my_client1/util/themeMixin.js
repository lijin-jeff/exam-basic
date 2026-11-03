/**
 * 主题色刷新 mixin（在 main.js 全局注册）
 *
 * 背景：getApp().globalData 非响应式。若页面/组件在 data() 里以快照方式取主题色
 * （mainColor: getApp().globalData.mainColor），当冷启动直达、或主题异步返回晚于创建时，
 * 会停留在默认色不更新。
 *
 * 方案：
 *  - 页面：onShow 时从 globalData 重新读取（覆盖快照过期）。
 *  - 组件（无 onShow）：监听 App 在拉到主题后广播的 uni.$emit('themeUpdated') 事件同步。
 * 只处理 data 中已声明的主题字段（'x' in this.$data），computed/prop 自动跳过，避免写计算属性报错。
 */
import { buildThemeVars } from './themeColor.js'
import { themeState } from './themeStore.js'

const THEME_FIELDS = ['mainColor', 'subColor', 'mainBtnColor', 'subBtnColor']

function hasThemeData(vm) {
  const data = vm && vm.$data
  if (!data) return false
  return THEME_FIELDS.some((k) => k in data)
}

export default {
  computed: {
    // 供页面根节点 :style="themeVars" 使用：主色/辅色 + 运行时派生的浅/深色 CSS 变量
    // 依赖响应式 themeState，主题变化时自动重算 → 绑定页即时重绘（无需重编译）
    themeVars() {
      return buildThemeVars(themeState.mainColor, themeState.subColor, themeState.navColors)
    },
    // 供组件属性（如图鸟 loading 的 color）使用：这类属性走内联 style，不能吃 CSS 变量
    themeMainColor() {
      return themeState.mainColor
    }
  },
  methods: {
    // 从 globalData 重新读取主题色到本组件/页面 data 中已声明的字段
    _applyTheme() {
      try {
        const app = typeof getApp === 'function' ? getApp() : null
        const gd = (app && app.globalData) || {}
        const data = this.$data
        if (!data) return
        if ('mainColor' in data) this.mainColor = gd.mainColor || '#42B476'
        if ('subColor' in data) this.subColor = gd.subColor || '#0FC18B'
        if ('mainBtnColor' in data) this.mainBtnColor = gd.mainBtnColor || '#FFFFFF'
        if ('subBtnColor' in data) this.subBtnColor = gd.subBtnColor || '#FFFFFF'
      } catch (e) {
        // 主题刷新失败不影响页面，静默忽略
      }
    }
  },
  mounted() {
    // 组件无 onShow，靠全局事件在主题异步返回后同步（页面也会收到，幂等无害）
    if (hasThemeData(this)) {
      this._themeHandler = () => this._applyTheme()
      uni.$on('themeUpdated', this._themeHandler)
    }
  },
  beforeDestroy() {
    if (this._themeHandler) {
      uni.$off('themeUpdated', this._themeHandler)
      this._themeHandler = null
    }
  },
  onShow() {
    // 页面显示时刷新（覆盖冷启动直达深链的快照过期）
    this._applyTheme()
  }
}
