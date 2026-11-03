<template>
  <!-- 单按钮组件（service-button 新口径）：一个实例=一个按钮
       contact/feedback 用微信 button open-type；navigate 走装修链接分发
       仅在微信小程序环境由页面通过条件编译引入 -->
  <button
    v-if="action === 'contact'"
    class="action-btn"
    :class="isGhost ? 'action-btn--ghost' : 'action-btn--primary'"
    open-type="contact"
    :style="btnStyle"
  >
    <text v-if="iconName" class="action-btn__icon" :class="'tn-icon-' + iconName" />
    <text>{{ text || '按钮' }}</text>
  </button>
  <button
    v-else-if="action === 'feedback'"
    class="action-btn"
    :class="isGhost ? 'action-btn--ghost' : 'action-btn--primary'"
    open-type="feedback"
    :style="btnStyle"
  >
    <text v-if="iconName" class="action-btn__icon" :class="'tn-icon-' + iconName" />
    <text>{{ text || '按钮' }}</text>
  </button>
  <view
    v-else
    class="action-btn"
    :class="isGhost ? 'action-btn--ghost' : 'action-btn--primary'"
    :style="btnStyle"
    @click="$emit('navigate', link)"
  >
    <text v-if="iconName" class="action-btn__icon" :class="'tn-icon-' + iconName" />
    <text>{{ text || '按钮' }}</text>
  </view>
</template>

<script>
// 动作类型 → 默认字体图标（与租户端 service-button/content.vue 同表）
const ACTION_DEFAULT_ICON = {
  contact: 'service-fill',
  feedback: 'tip-fill',
  navigate: ''
}
export default {
  name: 'ServiceOneButton',
  props: {
    // 按钮文案
    text: { type: String, default: '' },
    // 动作：contact=客服会话 / feedback=问题反馈 / navigate=跳转链接
    action: { type: String, default: 'contact' },
    // 外观：solid=实心 / ghost=描边
    btnStyleName: { type: String, default: 'solid' },
    // 字体图标名（tn-icon-{icon}），留空按动作默认
    icon: { type: String, default: '' },
    // 按钮主题色（已回退主题主色后传入）
    color: { type: String, default: '' },
    // navigate 动作的装修链接对象
    link: { type: [Object, String], default: null }
  },
  computed: {
    isGhost() {
      return this.btnStyleName === 'ghost'
    },
    iconName() {
      return this.icon || ACTION_DEFAULT_ICON[this.action] || ''
    },
    // 实心：底色+白字；描边：白底+边框/文字主题色（与租户端预览同规则）
    // 返回样式字符串：微信对 computed 返回对象的 :style 绑定可能不生效（同 buildSectionStyle 踩坑记录）
    btnStyle() {
      const c = this.color || '#42B476'
      return this.isGhost
        ? 'background:#ffffff;border-color:' + c + ';color:' + c + ';'
        : 'background:' + c + ';color:#ffffff;'
    }
  }
}
</script>

<style lang="scss" scoped>
.action-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 92rpx;
  line-height: 92rpx;
  border-radius: 46rpx;
  font-size: 30rpx;
  margin-bottom: 24rpx;

  &::after {
    border: none;
  }
}

.action-btn--primary {
  color: #fff;
}

.action-btn--ghost {
  background: #fff;
  border: 2rpx solid;
}

.action-btn__icon {
  font-size: 34rpx;
  margin-right: 12rpx;
}
</style>
