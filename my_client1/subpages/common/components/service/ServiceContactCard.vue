<template>
  <!-- 列表组件（tn-list-cell 风格）：客服微信（复制）/ 客服热线（拨号）/ 服务时间 -->
  <view class="service-card" :style="radiusStyle">
    <view class="info-row" @click="$emit('copy')">
      <view class="row-left">
        <view class="row-icon-wrap row-icon-wrap--green">
          <text class="row-icon tn-icon-wechat-fill" />
        </view>
        <text class="row-label">客服微信</text>
      </view>
      <view class="row-right">
        <text class="row-value">{{ wechat }}</text>
        <text class="copy-btn">复制</text>
      </view>
    </view>
    <view class="info-row" @tap="$emit('call')">
      <view class="row-left">
        <view class="row-icon-wrap row-icon-wrap--theme" :style="{ background: iconColor + '1A' }">
          <text class="row-icon tn-icon-phone" :style="{ color: iconColor }" />
        </view>
        <text class="row-label">客服热线</text>
      </view>
      <view class="row-right">
        <text class="row-value">{{ mobile }}</text>
        <text class="row-arrow tn-icon-right" />
      </view>
    </view>
    <view class="info-row">
      <view class="row-left">
        <view class="row-icon-wrap row-icon-wrap--orange">
          <text class="row-icon tn-icon-time" />
        </view>
        <text class="row-label">服务时间</text>
      </view>
      <view class="row-right">
        <text class="row-value row-value--gray">{{ time }}</text>
      </view>
    </view>
  </view>
</template>

<script>
export default {
  name: 'ServiceContactCard',
  props: {
    // 客服微信号
    wechat: { type: String, default: '' },
    // 客服热线号码
    mobile: { type: String, default: '' },
    // 服务时间文案
    time: { type: String, default: '' },
    // 主题色图标颜色（客服热线图标，装修配置优先、留空回退主题色主色）
    iconColor: { type: String, default: '' },
    // 白卡圆角样式串（由页面按装修 styles 计算后传入）
    radiusStyle: { type: String, default: '' }
  }
}
</script>

<style lang="scss" scoped>
@import './service.scss';

.row-icon-wrap--green {
  background: rgba(7, 193, 96, 0.1);

  .row-icon {
    color: #07c160;
  }
}

.copy-btn {
  font-size: 24rpx;
  color: #fff;
  padding: 8rpx 24rpx;
  border-radius: 30rpx;
  background: #07c160;
  margin-left: 16rpx;
}

.row-icon-wrap--orange {
  background: rgba(255, 152, 0, 0.1);

  .row-icon {
    color: #ff9800;
  }
}

.row-arrow {
  font-size: 26rpx;
  color: #ccc;
  margin-left: 10rpx;
}
</style>
