<template>
  <!-- 操作按钮区：微信在线客服（open-type=contact）+ 问题反馈（open-type=feedback）
       仅在微信小程序环境由页面通过条件编译引入 -->
  <view class="action-area">
    <button
      class="action-btn action-btn--primary"
      open-type="contact"
      :style="{ background: btnColor }"
    >
      <text class="tn-icon-service-fill action-btn__icon" />
      <text>微信在线客服</text>
    </button>
    <button
      class="action-btn action-btn--ghost"
      open-type="feedback"
      :style="{ borderColor: btnColor }"
    >
      <text class="tn-icon-tip-fill action-btn__icon action-btn__icon--theme" :style="{ color: btnColor }" />
      <text :style="{ color: btnColor }">问题反馈</text>
    </button>
  </view>
</template>

<script>
export default {
  name: 'ServiceActions',
  props: {
    // 按钮主题色（装修配置优先、留空回退主题色主色）
    btnColor: { type: String, default: '' }
  }
}
</script>

<style lang="scss" scoped>
.action-area {
  margin-top: 10rpx;
}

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

.action-btn__icon--theme {
  color: inherit;
}
</style>
