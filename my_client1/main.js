import App from './App'
import store from './store'

import Vue from 'vue'

// 生产环境关闭 console 输出（保留 error 用于捕获真实错误）
// eslint-disable-next-line no-undef
if (typeof process !== 'undefined' && process.env && process.env.NODE_ENV === 'production') {
  const noop = () => {}
  console.log = noop
  console.warn = noop
  // console.error 保留，便于线上捕获真实错误
  console.info = noop
  console.debug = noop
}

Vue.config.productionTip = false
App.mpType = 'app'

// 引入全局TuniaoUI
import TuniaoUI from 'tuniao-ui'
Vue.use(TuniaoUI)

// 图鸟模板项目组件源码里用 $t.xxx，当前项目挂的是 $tn，加别名兼容
Vue.prototype.$t = Vue.prototype.$tn
uni.$t = uni.$tn

// 引入TuniaoUI提供的vuex简写方法
let vuexStore = require('@/store/$tn.mixin.js')
Vue.mixin(vuexStore)

// 引入TuniaoUI对小程序分享的mixin封装
let mpShare = require('tuniao-ui/libs/mixin/mpShare.js')
Vue.mixin(mpShare)

// 全局主题色刷新 mixin：页面 onShow 从 globalData 重读主题色，覆盖 data() 快照过期
import themeMixin from '@/util/themeMixin.js'
Vue.mixin(themeMixin)

// PC 尺度换算：样式表由构建脚本处理，动态 :style 里的 rpx 用模板方法 rpxSize(n)
import pcScaleMixin from '@/util/pcScale.js'
Vue.mixin(pcScaleMixin)

//挂载全局方法
import func from '@/util/function.js'
Vue.prototype.$func = func

// 引入request
import $api from '@/util/index.js';
Vue.prototype.$api = $api;

const app = new Vue({
  store,
  ...App
})

app.$mount()