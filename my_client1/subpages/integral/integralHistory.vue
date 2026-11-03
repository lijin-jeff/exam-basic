<template>
  <!-- 积分明细 -->
  <view class="page tn-safe-area-inset-bottom" :style="themeVars">
    <view class="tn-navbg" :style="{height: vuex_custom_bar_height + 'px'}">
      <tn-nav-bar fixed alpha customBack>
        <template #back>
          <view class="tn-custom-nav-bar__back">
            <text
              class="icon tn-icon-left tn-color-white"
              @click="goBack"
            ></text>
            <text
              class="icon tn-icon-home-capsule-fill tn-color-white tn-margin-left-sm"
              @click="goHome"
            ></text>
          </view>
        </template>
        <view class="tn-custom-nav-bar__content">
          <text class="tn-text-bold tn-text-xl tn-color-white">{{ integralName }}明细</text>
        </view>
      </tn-nav-bar>
    </view>

    <view  :style="{paddingTop: vuex_custom_bar_height + 'px'}"> </view>
    <view class="integral-wrap top-background">
      <!-- 波浪背景 -->
      <view class="tnwave waveAnimation">
        <view class="waveWrapperInner bgTop">
          <view
            class="wave waveTop"
            style="background-image: url('data:image/png;base64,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')"
          ></view>
        </view>
        <view class="waveWrapperInner bgMiddle">
          <view
            class="wave waveMiddle"
            style="background-image: url('data:image/png;base64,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')"
          ></view>
        </view>
        <view class="waveWrapperInner bgBottom">
          <view
            class="wave waveBottom"
            style="background-image: url('data:image/png;base64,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')"
          ></view>
        </view>
      </view>
      
      <view
          :style="{background: `linear-gradient(to bottom, ${mainColor} 0%, ${darkMainColor} 100%)`, zIndex: 2}"
        >
        <!-- 积分汇总信息 -->
        <view class="integral-summary tn-padding tn-padding-top-lg">
          <view class="tn-flex tn-flex-col-center tn-text-center">
            <view class="tn-text-bold tn-text-xxl tn-color-white">当前总{{ integralName }}</view>
            <view class="tn-text-bold tn-text-4xl tn-color-white tn-padding-top-sm">{{ integral }}</view>
            <view class="tn-margin-top-xs">
              <text class="icon tn-icon-refresh tn-color-white" @click="refresh"></text>
            </view>
          </view>
        </view>
        <!-- 积分选项卡 -->
        <view class="tn-margin-horizontal-lg tn-flex tn-flex-row tn-items-center" style="height: 60rpx; position: relative; z-index: 10;">
          <tn-tabs
            :list="tabList"
            :active-color="'#fff'"
            :inactive-color="'rgba(255, 255, 255, 0.6)'"
            :current="currentTab"
            name="title"
            @change="tabChange"
            bg-color="transparent"
            line-width="30rpx"
            line-color="#fff"
            font-size="32rpx"
            height="80rpx"
            style="flex: 1;"
          />
          <view class="tn-margin-right">
            <text 
              class="tn-text-sm tn-color-white tn-opacity-80"
              @click="integralHelp"
              style="text-decoration: underline; cursor: pointer; z-index: 100;"
            >
              {{ integralName }}说明
            </text>
          </view>
        </view>
      </view>
    </view>
    <!-- 积分列表 -->
    <scroll-view 
      class="integral-list tn-padding-horizontal-lg" 
      style="margin-top: 0;"
      scroll-y="true"
      scroll-with-animation="true"
      refresher-enabled="true"
      :refresher-triggered="refresherTriggered"
      @refresherrefresh="onRefresherRefresh"
      @scrolltolower="onScrollToLower"
    >
      <!-- 空状态 -->
      <tn-empty 
        v-if="integralList.length === 0 && !loading" 
        mode="list"
        :text="'暂无' + integralName + '记录'"
        :custom-style="'margin:' + rpxSize(20) + ';'"
      />
      <view v-else>
        <view 
          v-for="(item, index) in integralList" 
          :key="index"
          class="tn-flex tn-flex-row-between tn-strip-bottom-min tn-padding"
        >
          <view class="tn-flex-1">
            <view class="tn-mb-2">
              <text class="tn-text-base tn-text-bold" user-select="true">
                {{ item.title }}
              </text>
            </view>
            <view>
              <text class="tn-text-sm tn-color-gray-600" user-select="true">
                {{ item.create_time }}
              </text>
            </view>
          </view>
          <view class="integral-right tn-text-right">
            <text 
              class="tn-text-bold tn-text-lg" 
              :class="item.action === 1 ? 'tn-color-green' : 'tn-color-orangered'"
              user-select="true"
            >
              {{ item.action === 1 ? '+' : '-' }}{{ item.change_amount }}
            </text>
            <view class="tn-text-xs tn-color-gray-500 tn-margin-top-xs" user-select="true">剩余{{ integralName }} {{ item.balance_after !== undefined && item.balance_after !== null ? item.balance_after : '--' }}</view>
          </view>
        </view>
        
        <!-- 加载更多 -->
        <view class="load-more-container tn-margin-top">
          <tn-load-more 
            :status="loading ? 'loading' : (hasMore ? 'loadmore' : 'nomore')" 
            loadingIconType="flower"
            :loadText="{
              loadmore: '上拉加载更多',
              loading: '加载中...',
              nomore: '没有更多数据啦'
            }"
            fontColor="#666"
            :fontSize="28"
          />
        </view>
      </view>
    <view style="padding-bottom: 120rpx;"></view>
    </scroll-view>
        <!-- 消息&数据 -->
    <view class="tn-flex tn-flex-row-between tn-footerfixed" style="position: fixed; bottom: 20rpx; left: 0; right: 0; z-index: 999;">
        <view class="tn-flex-1 justify-content-item tn-margin-xs tn-text-center">
          <tn-button 
            class="tn-flex tn-flex-col-center tn-padding-sm tn-margin-sm bottom-button"
            backgroundColor="tn-cool-bg-color-12"
            fontColor="#fff"
            padding="40rpx 0"
            width="100%"
            shadow 
            font-bold
            @click="gotoRanking"
          >
            <text class="tn-icon-sword tn-padding-right-xs tn-color-white"></text>
            <text class="tn-color-white">{{ integralName }}排行</text>
          </tn-button>
        </view> 
          <!-- 周边兑换按钮 -->
        <view class="tn-flex-1 justify-content-item tn-margin-xs tn-text-center">
          <tn-button 
              class="tn-flex tn-flex-col-center tn-padding-sm tn-margin-sm bottom-button"
              backgroundColor="tn-cool-bg-color-13"
              fontColor="#fff"
              padding="40rpx 0"
              width="100%"
              shadow 
              font-bold
              @click="gotoRedeem"
            >
              <text class="tn-icon-gift tn-padding-right-xs tn-color-white"></text>
              <text class="tn-color-white">周边兑换</text>
            </tn-button>
          </view>
        </view>

    <!-- 积分说明弹窗 - 移到main容器内部 -->
    <tn-popup
      v-model="showIntegralHelp"
      mode="bottom"
      :safeAreaInsetBottom="true"
      :borderRadius="20"
      :zIndex="9999"
    >
      <view class="popup-header tn-padding tn-text-center">
        <text class="tn-text-lg tn-text-bold">{{ integralName }}说明</text>
      </view>
      <view class="popup-content tn-padding-horizontal tn-padding">
        <mp-html
          :selectable="true"
          :content="integralContent"
        />
      </view>
      <view class="tn-padding-horizontal tn-margin">
        <tn-button
          width="100%"
          height="70rpx"
          font-size="30rpx"
          backgroundColor="tn-cool-bg-color-9"
          fontColor="#fff"
          @click="closeIntegralHelpPopup"
          :style="{boxSizing: 'border-box'}"
        >
          关闭弹窗
        </tn-button>
      </view>
    </tn-popup>
  </view>
</template>

<script>
import { themeState } from '@/util/themeStore.js'
import template_page_mixin from '@/libs/mixin/template_page_mixin.js'

export default {
  name: 'IntegralHistory',
  mixins: [template_page_mixin],
  // 启用下拉刷新
  onPullDownRefresh() {
    this.initData()
  },
  data() {
    return {
      showIntegralHelp: false,
      mainErrorColor: getApp().globalData.mainErrorColor,
      tabList: [
        { title: '全部' },
        { title: '增加' },
        { title: '减少' }
      ],
      currentTab: 0,
      integral: '0.00',
      integralList: [],
      loading: false,
      hasMore: true,
      searchWhere: {
        page_no: 1,
        page_size: 20,
        action: 0
      },
      integralContent: '',
      refresherTriggered: false

    }
  },
  computed: {
    integralName() { return getApp().globalData.integralName || '积分' },
    mainColor() {
      return themeState.mainColor
    },
    darkMainColor() {
      return this.darkenColor(this.mainColor, 10)
    }
  },
  onLoad() {
    // #ifdef MP-WEIXIN
    this.$tn.mpShare = {
      share: false
    }
    if (!this.$tn.mpShare.share) {
      uni.hideShareMenu()
    }
    // #endif
  },
  onShow() {
    this.initData()
    // 从全局数据中获取积分规则
    const integralRes = getApp().globalData.integralRes
    // 尝试多种可能的数据结构获取积分规则
    this.integralContent = integralRes?.user_integral_rule
  },
  methods: {
      /**
       * 跳转到积分排行页面
       */
      gotoRanking() {
        uni.navigateTo({url: '/subpages/integral/ranking'})
      },
      
      /**
       * 周边兑换入口
       * 兑换页仍是演示模板、未接业务，直接拦截避免进入后无任何可点项
       */
      gotoRedeem() {
        uni.showToast({ title: '周边兑换暂未开放', icon: 'none' })
      },
      
      /**
       * 将颜色变暗
       * @param {string} color - 原始颜色值，如 #05CA8D
       * @param {number} percent - 变暗百分比，0-100
       * @returns {string} 变暗后的颜色值
       */
      darkenColor(color, percent) {
      // 移除 # 号
      color = color.replace('#', '');
      
      // 将 hex 转换为 RGB
      const r = parseInt(color.substring(0, 2), 16);
      const g = parseInt(color.substring(2, 4), 16);
      const b = parseInt(color.substring(4, 6), 16);
      
      // 计算变暗后的 RGB 值
      const factor = (100 - percent) / 100;
      const newR = Math.floor(r * factor);
      const newG = Math.floor(g * factor);
      const newB = Math.floor(b * factor);
      
      // 将 RGB 转换为 hex
      const newColor = `#${newR.toString(16).padStart(2, '0')}${newG.toString(16).padStart(2, '0')}${newB.toString(16).padStart(2, '0')}`;
      
      return newColor;
    },
    
    /**
     * 初始化数据
     */
    initData() {
      this.searchWhere.page_no = 1
      this.integralList = []
      this.hasMore = true
      this.fetchUserIntegral()
    },
    // 返回上一页
			goBack() {
				uni.navigateBack()
			},
    /**
     * 刷新数据
     */
    refresh() {
      this.initData()
    },
    
    /**
     * 积分说明
     */
    integralHelp() {
      this.showIntegralHelp = true
    },
    
    /**
     * 关闭积分说明弹窗
     */
    closeIntegralHelpPopup() {
      this.showIntegralHelp = false
    },
    
    /**
     * 切换标签
     */
    tabChange(e) {
      this.currentTab = e
      this.initData()
    },
    
    /**
     * 触底加载更多
     */
    onScrollToLower() {
      if (this.hasMore && !this.loading) {
        this.fetchUserIntegral()
      }
    },
    /**
     * 下拉刷新
     */
    onRefresherRefresh() {
      this.refresherTriggered = true
      this.initData()
    },
    
    /**
     * 页面跳转
     * @param {string} url - 跳转地址
     */
    tn(url) {
      this.$func.navigatorTo(url)
    },
    
    /**
     * 获取用户积分
     */
    async fetchUserIntegral() {
      if (this.loading) return
      
      this.loading = true
      // tab: 0=全部(不过滤), 1=增加(action=1), 2=减少(action=2)
      this.searchWhere.action = this.currentTab === 0 ? 0 : this.currentTab
      
      try {
        const res = await this.$api.apiUserIntegralList(this.searchWhere)
        if (res.code === 1) {
          if (this.searchWhere.page_no === 1) {
            this.integralList = res.data.lists
          } else {
            this.integralList.push(...res.data.lists)
          }
          
          // 更新总积分
          if (res.data.extend?.user_integral) {
            this.integral = res.data.extend.user_integral
          }
          
          // 判断是否还有更多数据
          this.hasMore = res.data.lists.length >= this.searchWhere.page_size
          if (this.hasMore) {
            this.searchWhere.page_no += 1
          }
        } else {
          this.$func.showToast(res.msg || '获取' + this.integralName + '明细失败')
        }
      } catch (error) {
        if (!this.$func.isRequestError(error)) {
          this.$func.showToast('获取' + this.integralName + '明细失败')
        }
      } finally {
        this.loading = false
        // 停止下拉刷新动画
        this.refresherTriggered = false
        uni.stopPullDownRefresh()
      }
    }
  },
  
  /**
   * 触底加载更多
   */
  onReachBottom() {
    if (this.hasMore && !this.loading) {
      this.fetchUserIntegral()
    }
  },
}
</script>

<style lang="scss" scoped>
@import "@/scss/custom_nav_bar.scss";
$top-bg-height: 320rpx;

// 胶囊导航栏样式
.tn-custom-nav-bar__back {
  width: 100%;
  height: 100%;
  position: relative;
  display: flex;
  justify-content: space-evenly;
  align-items: center;
  box-sizing: border-box;
  background-color: rgba(0, 0, 0, 0.15);
  border-radius: 1000rpx;
  border: 1rpx solid rgba(255, 255, 255, 0.5);
  color: #FFFFFF;
  font-size: 18px;
  
  .icon {
    display: block;
    flex: 1;
    margin: auto;
    text-align: center;
  }
  
  &:before {
    content: " ";
    width: 1rpx;
    height: 110%;
    position: absolute;
    top: 22.5%;
    left: 0;
    right: 0;
    margin: auto;
    transform: scale(0.5);
    transform-origin: 0 0;
    pointer-events: none;
    box-sizing: border-box;
    opacity: 0.7;
    background-color: #FFFFFF;
  }
}

// 内容容器样式
.tn-custom-nav-bar__content {
  position: absolute;
  text-align: center;
  left: 0;
  right: 0;
  bottom: 0;
  margin: auto;
  font-size: 32rpx;
  text-overflow: ellipsis;
  white-space: nowrap;
  overflow: hidden;
}

.integral-history {
  background-color: #f5f5f5;
  min-height: 100vh;
}

.top-background {
  position: relative;
  
  .integral-summary {
    display: flex;
    justify-content: center;
    align-items: center;
  }
}

.integral-list {
    background-color: #fff;
    border-radius: 15rpx;
    box-shadow: 0 0 10rpx rgba(0, 0, 0, 0.05);
    padding: 0;
    overflow: hidden;
    height: calc(100vh - 320rpx);
    -webkit-overflow-scrolling: touch;
    
    .integral-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        
        &__left {
            flex: 1;
        }
        
        &__right {
            flex-shrink: 0;
        }
    }
    
    .load-more-container {
        height: 80rpx;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20rpx 0;
    }
}

// 间隔线样式
.tn-strip-bottom-min {
  width: 100%;
  border-bottom: 1rpx solid #F8F9FB;
}

// 文本换行样式
.tn-word-wrap {
  word-wrap: break-word;
  white-space: normal;
  overflow: hidden;
}

.popup-header {
  border-bottom: 1px solid #F8F9FB;
}

.popup-content {
  max-height: 50vh;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
}

  /* 翘边阴影*/
  .shadow-warp {
  	position: relative;
  	box-shadow: 0 10rpx 10rpx rgba(0, 0, 0, 0.01);
  }
  
  .shadow-warp:before,
  .shadow-warp:after {
  	position: absolute;
  	content: "";
  	top: 20rpx;
  	bottom: 30rpx;
  	left: 20rpx;
  	width: 50%;
  	box-shadow: 0 30rpx 20rpx rgba(0, 0, 0, 0.2);
  	transform: rotate(-3deg);
  	z-index: -1;
  }
  
  .shadow-warp:after {
  	right: 20rpx;
  	left: auto;
  	transform: rotate(3deg);
  }
  	/* 动态背景波浪 - 简化版本 */
	@keyframes move_wave {
		0% {
			transform: translateX(0) scaleY(1);
		}
		50% {
			transform: translateX(-25%) scaleY(1);
		}
		100% {
			transform: translateX(-50%) scaleY(1);
		}
	}

	.tnwave {
		overflow: hidden;
		position: absolute;
		left: 0;
		right: 0;
		top: 0;
		height: 100%;
		z-index: 0;
	}

	.waveWrapperInner {
		position: absolute;
		width: 100%;
		overflow: hidden;
		height: 100%;
	}

	.wave {
		position: absolute;
		left: 0;
		width: 200%;
		height: 100%;
		background-repeat: repeat no-repeat;
		background-position: 0 bottom;
		transform-origin: center bottom;
	}
  	.bgTop {
		opacity: 0.1;
	}

	.waveTop {
		background-size: 50% 65px;
	}

	.waveAnimation .waveTop {
		animation: move_wave 4s linear infinite;
	}

	.bgMiddle {
		opacity: 0.2;
	}

	.waveMiddle {
		background-size: 50% 60px;
	}

	.waveAnimation .waveMiddle {
		animation: move_wave 3.5s linear infinite;
	}

	.bgBottom {
		opacity: 0.3;
	}

	.waveBottom {
		background-size: 50% 45px;
	}

	.waveAnimation .waveBottom {
		animation: move_wave 2s linear infinite;
	}

</style>

