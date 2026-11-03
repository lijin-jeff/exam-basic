<template>
  <!-- 单行列表组件（service-list 新口径）：一个实例=一行
       wechat=展示值+复制 / phone=号码+拨号 / text=纯文本 / link=文案+箭头跳转 -->
  <view class="service-card" :style="radiusStyle">
    <view class="info-row" @click="onRowClick">
      <view class="row-left">
        <view class="row-icon-wrap" :style="iconWrapStyle">
          <text class="row-icon" :class="'tn-icon-' + iconName" :style="iconColorStyle" />
        </view>
        <text class="row-label">{{ label || '列表' }}</text>
      </view>
      <view class="row-right">
        <text class="row-value" :class="type === 'text' ? 'row-value--gray' : ''">{{ value }}</text>
        <text v-if="type === 'wechat'" class="copy-btn">复制</text>
        <text v-else-if="type === 'phone' || type === 'link'" class="row-arrow tn-icon-right" />
      </view>
    </view>
  </view>
</template>

<script>
// 行类型 → 默认字体图标（与租户端 service-list/content.vue 同表）
const TYPE_DEFAULT_ICON = {
  wechat: 'wechat-fill',
  phone: 'phone',
  text: 'time',
  link: 'right'
}
export default {
  name: 'ServiceRow',
  props: {
    // 行类型：wechat=复制微信号 / phone=拨打电话 / text=纯文本 / link=可跳转
    type: { type: String, default: 'wechat' },
    label: { type: String, default: '' },
    value: { type: String, default: '' },
    // 字体图标名，留空按类型默认
    icon: { type: String, default: '' },
    // 主题色图标颜色（phone/link；已回退主色后传入）
    iconColor: { type: String, default: '' },
    // 白卡圆角样式串（页面按装修 styles 计算后传入）
    radiusStyle: { type: String, default: '' },
    // link 类型的装修链接对象
    link: { type: [Object, String], default: null }
  },
  computed: {
    iconName() {
      return this.icon || TYPE_DEFAULT_ICON[this.type] || 'right'
    },
    // 图标圈底色：wechat 微信绿 / text 橙 / phone、link 主题色 10% 底（字符串样式，微信端稳）
    iconWrapStyle() {
      if (this.type === 'wechat') return 'background:rgba(7,193,96,0.1);'
      if (this.type === 'text') return 'background:rgba(255,152,0,0.1);'
      return 'background:' + (this.iconColor || '#42B476') + '1A;'
    },
    iconColorStyle() {
      if (this.type === 'wechat') return 'color:#07c160;'
      if (this.type === 'text') return 'color:#ff9800;'
      return 'color:' + (this.iconColor || '#42B476') + ';'
    }
  },
  methods: {
    onRowClick() {
      if (this.type === 'wechat') this.$emit('copy', this.value)
      else if (this.type === 'phone') this.$emit('call', this.value)
      else if (this.type === 'link') this.$emit('navigate', this.link)
      // text：无交互
    }
  }
}
</script>

<style lang="scss" scoped>
@import './service.scss';

/* 单行卡与租户端预览对齐：预览卡竖向无内边距、无下外边距，
   行间距只由 .info-row 上下内边距（26rpx）与区块 margin_bottom（默认 5px）驱动 */
.service-card {
  padding: 0 20rpx;
  margin-bottom: 0;
}

.copy-btn {
  font-size: 24rpx;
  color: #fff;
  padding: 8rpx 24rpx;
  border-radius: 30rpx;
  background: #07c160;
  margin-left: 16rpx;
}

.row-arrow {
  font-size: 26rpx;
  color: #ccc;
  margin-left: 10rpx;
}
</style>
