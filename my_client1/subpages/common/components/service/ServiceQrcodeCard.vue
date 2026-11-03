<template>
  <!-- 二维码卡片：标题 + 二维码图（点击预览）+ 提示文案 -->
  <view class="service-card" :style="radiusStyle">
    <view v-if="title" class="card-title">{{ title }}</view>
    <view class="qr-wrap" @click="$emit('preview')">
      <image class="qrcode-image" :src="qrcode" mode="aspectFit" />
    </view>
    <view class="qr-tip">{{ remark }}</view>
  </view>
</template>

<script>
export default {
  name: 'ServiceQrcodeCard',
  props: {
    // 卡片头部标题
    title: { type: String, default: '' },
    // 二维码图片地址
    qrcode: { type: String, default: '' },
    // 二维码下方提示文案
    remark: { type: String, default: '' },
    // 白卡圆角样式串（由页面按装修 styles 计算后传入）
    radiusStyle: { type: String, default: '' }
  }
}
</script>

<style lang="scss" scoped>
@import './service.scss';

.card-title {
  text-align: center;
  font-size: 32rpx;
  font-weight: 500;
  color: #101010;
  padding: 26rpx 0;
  border-bottom: 2rpx solid #f5f5f5;
}

.qr-wrap {
  display: flex;
  justify-content: center;
  padding: 20rpx 0;
}

.qrcode-image {
  width: 420rpx;
  height: 420rpx;
}

.qr-tip {
  text-align: center;
  font-size: 26rpx;
  color: #999;
}
</style>
