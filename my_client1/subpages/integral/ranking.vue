<template>
  <view class="template-ranking tn-safe-area-inset-bottom">
    <!-- 顶部自定义导航 -->
    <tn-nav-bar
      fixed
      alpha
      custom-back
    >
      <template #back>
        <view
          class="tn-custom-nav-bar__back"
          @click="goBack"
        >
          <text class="icon tn-icon-left" />
          <text class="icon tn-icon-home-capsule-fill" />
        </view>
      </template>
    </tn-nav-bar>
    
    <!-- 流星-->
    <view class="tn-satr">
      <view class="sky" />
      <view class="stars">
        <view class="falling-stars">
          <view class="star-fall" />
          <view class="star-fall" />
          <view class="star-fall" />
          <view class="star-fall" />
        </view>
        <view class="small-stars">
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
        </view>
        <view class="medium-stars">
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
          <view class="star" />
        </view>
      </view>
    </view>
    
    
    <view class="top-backgroup">
      <image
        src="/static/honor.png"
        mode="widthFix"
        class="backgroud-image"
      />
    </view>
    
    <!-- 加载状态 -->
    <view
      v-if="loading"
      class="loading-container"
    >
      <tn-loading
        type="flower"
        color="#fff"
        size="large"
      />
      <text class="loading-text">
        加载中...
      </text>
    </view>
    
    <!-- 错误提示 -->
    <view
      v-else-if="error"
      class="error-container"
    >
      <text class="error-text">
        {{ error }}
      </text>
      <tn-button
        type="primary"
        size="small"
        @click="fetchRankingData"
      >
        重试
      </tn-button>
    </view>
    
    <!-- 数据展示 -->
    <view v-else>
      <!-- 头像用户信息 -->
      <view class="tn-flex tn-flex-row-around">
        <view
          v-for="(item, index) in topThree"
          :key="index"
          class="user-info__container justify-content-item"
        >
          <view
            :class="['user-info__avatar-' + ['two', 'one', 'three'][index]]"
            class="tn-flex-col-center tn-flex-row-center"
          >
            <view
              class="tn-shadow-blur"
              :style="'background-image:url(' + item.userAvatar + ');width: ' + rpxSize([140, 180, 120][index]) + ';height: ' + rpxSize([140, 180, 120][index]) + ';background-size: cover;'"
            />
          </view>
          <view
            :class="['user-info__nick-name-' + ['two', 'one', 'three'][index]]"
            class="clamp-text-1"
          >
            {{ item.userName }}
          </view>
          <view
            :class="['user-info__nick-number-' + ['two', 'one', 'three'][index]]"
            class="clamp-text-1"
            style="margin-left: -8rpx;"
          >
            <text class="tn-icon-sword tn-padding-right-xs" /> {{ item.collectionCount }}
          </view>
        </view>
      </view>

      <!-- 组件对应可选项容器 -->
      <view
        class=""
        style="background-color: rgba(255,255,255,1);position: relative;color: #3A4F72;border-radius: 50rpx 50rpx 0 0;margin-top: 21vh;padding: 20rpx 10rpx 130rpx 10rpx;"
      >
        <view
          class=""
          style="padding-top: 20rpx;"
        >
          <view class="nav_title--wrap">
            <view class="nav_title tn-cool-bg-color-15">
              <text class="tn-icon-sword tn-padding-right-sm tn-text-xxl" />
              <text class="tn-text-xl">
              {{ integralName }}榜单 · 全球排行
              </text>
              <text class="tn-icon-sword tn-padding-left-sm tn-text-xxl" />
            </view>
          </view>
        </view>
        <block
          v-for="(item,index) in content"
          :key="index"
        >
          <view class="tn-flex tn-flex-row-between tn-flex-col-center tn-margin">
            <view class="justify-content-item tn-margin-top">
              <view class="tn-flex tn-flex-row-center tn-flex-col-center">
                <view class="tn-flex tn-flex-row-center tn-padding-right">
                  <text
                    class="tn-text-bold tn-text-xxl"
                    style="color: #B0B7C6;"
                  >
                    {{ item.userNumber }}
                  </text>
                </view>
                <view class="tn-flex tn-flex-row-center tn-flex-col-center">
                  <view class="avatar-all">
                    <view
                      class="tn-shadow-blur"
                      :style="'background-image:url('+ item.userAvatar + ');width:' + rpxSize(80) + ';height:' + rpxSize(80) + ';background-size: cover;'"
                    />
                  </view>
                  <view class="tn-padding-right tn-text-ellipsis">
                    <view class="tn-padding-right tn-padding-left-sm tn-text-bold tn-text-lg clamp-text-1" style="width: 280rpx;">
                      {{ item.userName }}
                    </view>
                    <view
                      class="tn-padding-right tn-padding-left-sm"
                      :class="[`tn-color-${item.color}`]"
                    >
                      <text>{{ item.desc }}</text>
                    </view>
                  </view>
                </view>
              </view>
            </view>
            <view class="justify-content-item tn-flex-row-center tn-margin-top">
              <text class="tn-text-xl tn-padding-right">
                {{ item.collectionCount }}
              </text>
            </view>
          </view>
        </block>
      </view>  
      
          
      <!-- 当前用户排名 -->
      <view
        v-if="currentUser"
        class="tabbar footerfixed dd-glass"
        @click="tn('/subpages/integral/integralHistory')"
      >
        <view class="tn-flex tn-flex-row-between tn-flex-col-center">
          <view class="justify-content-item tn-margin-top">
            <view class="tn-flex tn-flex-row-center tn-flex-col-center">
              <view class="tn-flex tn-flex-row-center tn-padding-right tn-padding-left">
                <text
                  class="tn-text-bold tn-text-xxl"
                  style="color: #B0B7C6;"
                >
                  {{ currentUser.rank }}
                </text>
              </view>
              <view class="tn-flex tn-flex-row-center tn-flex-col-center">
                <view class="avatar-all">
                  <view
                    class="tn-shadow-blur"
                    :style="'background-image:url(' + currentUser.avatar + ');width:' + rpxSize(80) + ';height:' + rpxSize(80) + ';background-size: cover;'"
                  />
                </view>
                <view class="tn-padding-right tn-text-ellipsis">
                  <view class="tn-padding-right tn-padding-left-sm tn-text-bold tn-text-lg clamp-text-1" style="width: 280rpx;">
                    {{ currentUser.nickname }}
                  </view>
                  <view class="tn-padding-right tn-padding-left-sm tn-color-grey">
                    <text>{{ currentUser.duanweiName }}</text>
                  </view>
                </view>
              </view>
            </view>
          </view>
          <view class="justify-content-item tn-flex-row-center tn-margin-top tn-padding-right">
            <text class="tn-text-xl tn-padding-right">
              {{ currentUser.integral }}
            </text>
          </view>
        </view>
      </view>
      
      <!-- 我的排名 -->
      <view
        v-else
        class="tabbar footerfixed dd-glass"
        @click="tn('/subpages/integral/integralHistory')"
      >
        <view class="tn-flex tn-flex-row-between tn-flex-col-center">
          <view class="justify-content-item tn-margin-top">
            <view class="tn-flex tn-flex-row-center tn-flex-col-center">
              <view class="tn-flex tn-flex-row-center tn-padding-right tn-padding-left">
                <text
                  class="tn-text-bold tn-text-xxl"
                  style="color: #B0B7C6;"
                >
                  100+
                </text>
              </view>
              <view class="tn-flex tn-flex-row-center tn-flex-col-center">
                <view class="avatar-all">
                  <view
                    class="tn-shadow-blur"
                    :style="'background-image:url(' + (userInfo.avatar || 'data:image/png;base64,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') + '); width:' + rpxSize(80) + '; height:' + rpxSize(80) + '; background-size: cover;'"
                  />
                </view>
                <view class="tn-padding-right tn-text-ellipsis">
                  <view class="tn-padding-right tn-padding-left-sm tn-text-bold tn-text-lg clamp-text-1" style="width: 240rpx;">
                    {{ userInfo.nickname || '匿名用户' }}
                  </view>
                  <view class="tn-padding-right tn-padding-left-sm" :class="['tn-color-' + (duanweiColorMapping[userInfo.duanwei_id || 0] || 'grey')]">
                    <text>{{ duanwei[userInfo.duanwei_id || 0] || '暂无段位' }}</text>
                  </view>
                </view>
              </view>
            </view>
          </view>
          <view class="justify-content-item tn-flex-row-center tn-margin-top tn-padding-right">
            <text class="tn-text-xl tn-padding-right">
              {{ userInfo.integral || 0 }}
            </text>
          </view>
        </view>
      </view>
    </view>
  </view>
</template>

<script>
  import template_page_mixin from '@/libs/mixin/template_page_mixin.js'
  import { getUserInfoSync } from '@/util/userStore.js'
  export default {
    name: 'TemplateRanking',
    mixins: [template_page_mixin],
    data(){
      return {
        content: [], // 排行榜数据
        loading: true, // 加载状态
        error: '', // 错误信息
        topThree: [], // 前三名数据
        currentUser: null, // 当前用户排名信息
        userInfo: {}, // 当前用户信息
        duanwei: {
          1: '最强王者',
          2: '傲视宗师',
          3: '超凡大师',
          4: '璀璨钻石',
          5: '华贵铂金',
          6: '荣耀黄金',
          7: '不屈白银',
          8: '英勇黄铜',
          9: '坚韧黑铁',
          0: '暂无段位'
        },
        duanweiColorMapping: {
          1: 'orangeyellow',
          2: 'indigo',
          3: 'brown',
          4: 'grey',
          5: 'grey',
          6: 'grey',
          7: 'grey',
          8: 'grey',
          9: 'grey',
          0: 'grey'
        }
      }
    },
    onLoad() {
      // 从本地存储获取当前用户信息
      this.userInfo = getUserInfoSync()
      // 计算用户段位
      this.userInfo.duanwei_id = this.calculateDuanweiByIntegral(this.userInfo.integral)
      this.fetchRankingData()
    },
    computed: {
      integralName() { return getApp().globalData.integralName || '积分' }
    },
    methods: {
      // 返回上一页
      goBack() {
        uni.navigateBack()
      },
      
      // 获取排行榜数据
      async fetchRankingData() {
        this.loading = true
        this.error = ''
        try {
          const res = await this.$api.apiUserIntegralRanking()
          if (res.code === 1) {
            // 处理API响应数据
            this.handleRankingData(res.data)
          } else {
            this.error = res.msg || '获取排行榜数据失败'
          }
        } catch (err) {
          console.error('获取排行榜数据异常:', err)
          this.error = '网络错误，请稍后重试'
        } finally {
          this.loading = false
        }
      },
      
      // 根据积分计算段位ID
      calculateDuanweiByIntegral(integral) {
        const integralNum = parseFloat(integral) || 0;
        if (integralNum >= 10000) {
          return 1; // 最强王者
        } else if (integralNum >= 8000) {
          return 2; // 傲视宗师
        } else if (integralNum >= 6000) {
          return 3; // 超凡大师
        } else if (integralNum >= 4000) {
          return 4; // 璀璨钻石
        } else if (integralNum >= 2500) {
          return 5; // 华贵铂金
        } else if (integralNum >= 1500) {
          return 6; // 荣耀黄金
        } else if (integralNum >= 800) {
          return 7; // 不屈白银
        } else if (integralNum >= 300) {
          return 8; // 英勇黄铜
        } else if (integralNum > 0) {
          return 9; // 坚韧黑铁
        } else {
          return 0; // 暂无段位
        }
      },
      
      // 处理排行榜数据
      handleRankingData(data) {
        // API返回的数据格式：data 是对象，直接包含排行榜数据和当前用户信息
        const { me, ...rest } = data || {}
        
        // 处理排行榜数据：将对象转换为数组
        let rankingList = Object.keys(rest)
          .map(key => rest[key])
          .filter(item => typeof item === 'object' && item.integral) // 过滤有效数据
          .sort((a, b) => parseFloat(b.integral) - parseFloat(a.integral)) // 按积分降序排序

        // 分离前三名数据
        const originalTopThree = rankingList.slice(0, 3).map((item, index) => {
          const duanweiId = this.calculateDuanweiByIntegral(item.integral);
          return {
            userAvatar: item.avatar || '/static/userinfo_avatar.png',
            userName: item.nickname || '匿名用户',
            collectionCount: item.integral || 0,
            duanwei_id: duanweiId,
            duanweiName: this.duanwei[duanweiId] || '暂无段位'
          }
        })
        // 调整前三名顺序：第二名、第一名、第三名，确保第一名在中间
        if (originalTopThree.length === 3) {
          this.topThree = [
            originalTopThree[1], // 第二名
            originalTopThree[0], // 第一名
            originalTopThree[2]  // 第三名
          ]
        } else {
          this.topThree = originalTopThree
        }
        
        // 处理剩余排名数据
        this.content = rankingList.map((item, index) => {
          const rank = index + 1
          const duanweiId = this.calculateDuanweiByIntegral(item.integral);
          
          return {
            userAvatar: item.avatar || '/static/userinfo_avatar.png',
            userNumber: rank < 10 ? `0${rank}` : `${rank}`,
            userName: item.nickname || '匿名用户',
            date: new Date().getFullYear() + '年' + (new Date().getMonth() + 1) + '月' + new Date().getDate() + '日',
            desc: this.duanwei[duanweiId] || '暂无段位',
            color: this.duanweiColorMapping[duanweiId] || 'grey',
            mainImage: [],
            viewUser: {
              latestUserAvatar: [{src: '/static/userinfo_avatar.png'},],
              viewUserCount: Math.floor(Math.random() * 100) + 10
            },
            collectionCount: item.integral || 0,
            commentCount: Math.floor(Math.random() * 50) + 10,
            likeCount: Math.floor(Math.random() * 100) + 10
          }
        })
        
        // 使用API返回的"me"字段作为当前用户信息
        if (me) {
          const userInfo = getUserInfoSync()
          const currentUserRank = rankingList.findIndex(item => item.id == me.id) + 1
          const duanweiId = this.calculateDuanweiByIntegral(me.integral);
          this.currentUser = {
            rank: currentUserRank > 0 ? currentUserRank : '100+',
            duanweiName: this.duanwei[duanweiId] || '暂无段位',
            avatar: me.avatar || userInfo.avatar || '/static/userinfo_avatar.png',
            nickname: me.nickname || userInfo.nickname || '匿名用户',
            integral: me.integral || userInfo.integral || 0
          }
        } else if (this.userInfo) {
          // 如果没有me字段，使用本地用户信息
          const duanweiId = this.calculateDuanweiByIntegral(this.userInfo.integral);
          this.currentUser = {
            rank: '100+',
            duanweiName: this.duanwei[duanweiId] || '暂无段位',
            avatar: this.userInfo.avatar || '/static/userinfo_avatar.png',
            nickname: this.userInfo.nickname || '匿名用户',
            integral: this.userInfo.integral || 0
          }
        }
      },
      
      // 跳转
      tn(e) {
        uni.navigateTo({
          url: e,
        });
      },
    }
  }
</script>

<style lang="scss" scoped>
  /* 背景*/
  .template-ranking {
    margin: 0;
    width: 100%;
    height: 100%;
    /* background: linear-gradient(-120deg, #5969f6, #0976ea, #01BEFF, #00F5D4); */
    background: linear-gradient(-120deg, #F15BB5, #9A5CE5, #01BEFF, #00F5D4);
    /* background: linear-gradient(-120deg,  #9A5CE5, #01BEFF, #00F5D4, #43e97b); */
    /* background: linear-gradient(-120deg,#c471f5, #ec008c, #ff4e50,#f9d423); */
    /* background: linear-gradient(-120deg, #0976ea, #c471f5, #f956b6, #ea7e0a); */
    background-size: 500% 500%;
    animation: gradientBG 15s ease infinite;
  }
  
  @keyframes gradientBG {
    0% {
      background-position: 0% 50%;
    }
  
    50% {
      background-position: 100% 50%;
    }
  
    100% {
      background-position: 0% 50%;
    }
  }
  /* 胶囊*/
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
  
  /* 标题 start */
  .nav_title {
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    
    &--wrap {
      position: relative;
      display: flex;
      height: 120rpx;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      background-image: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAu4AAAB4CAYAAACtvXe9AAAnQklEQVR42u2da4wk13Xf/+dW90z37LxnXyRFakhuFL1sWpIly5RNyVBiG0iMOA8kkPUhSBAJDvQhgD4kSBwFCZxYsWzLZhAZgmg4CGBBMGJHz3xzYMUWKVmytHpTlPgQV+Ryn/PeeXbfkw91avZusbunp7uqp6r6/wNqe6anp3b6dj1+99xzzxVVBSGEEEIIIaTYODYBIYQQQgghFHdCCCGEEEIIxZ0QQgghhJDxoDboL760+Z5JAEsABMA6gK0BdjMNYA6AArgJYG+Ub16++ZcD/d75t30vs7/hxuf+3kje65+84x/zaE+xPfkRNgJ5Ge9/6jE2Ajk2+j95PcmtbQVA3QEigABad9BIACfxCxygTqHOA04Bib9WUcApFACS7yMPhQI1Dy8KOA9AoOL7/nuuv+n62H8m73rNpbF6v1+WJ8sv7gDOAJiwr8+awG8e4/dnbB/h/l4ourRnzem/++lcBZ7CTgghhBBSDYZJlZEOIj/b5+/OpqS90/4qL+1pgU8kntJOCCGEEELSDBNxXwFwLu2f9rhxhLSf7rK/sSeLCDyFnRBCCCGE4h5yC8CNDhLeS967SfsN21/uFDHanpXAU9gJIYQQQiju3dhIyXovee8l7RuU9t4Cf5TEU9oJIYQQQiju/ci7dshZP23Pb9pE1E7Sfv2YE1rHStq7SXwo8BT2sWbCOsTbthFCCCGE4n4kmza5NC3nZwA0rexjmhuU9uEE/qNbH+cRPN6csq1GcSeEEEKqT5YLMG2YjKfpJu1MjyEkm/NX2BSEEEJI9allvL8kbWapS6fA20JLjLQT0schbOdTNzT1SAghhJAK43LY52aPYfttSjshfTEL4O4uI1bH7ZyftnkmhBBCCKG438EMgKkuP5uiQJCiMLX3viL/eU0A9SGlu2ZrLUwBmOMnTgghhFDcQ5IVUV2P/+84K6wSMq6sAGjZ10tdIu9yhLSfBRDZ96ts0qN5/1OPsREIIYSMhbh3q9O+1eG505R3UgQKHHU/AHAVQDs4Z6b7PI8Taa8FnYBb/LQp7YQQQijuOKJO+zV77CTvTJshlPfe8v6SPXaS900AOwDWg+fqAM6npH2LnzKlnRBCCMUdQXpMmrBO+2aXUpFMmyGkNy3r/LasesxC8LN9+1kYTV8IzmtKOyGEEEJxv0PaT3eR9nSd9m513pk2Q0hvDgBc6RBd78SOCT2lnRBCCInngzWsWEOt7G9mmDdw6hjSHso7OvzeacvlZR4uIZ1JIu8hc5Ya403o2za6tcnmIoQQQgALDp8DMGHpps+Wef2TYcR98ZjSfpS8L2Yl7qzhTsYgenA6VXa1EaTUEEIIISSuynbaglywx6jM98phxD3dW7l+jEhfssLqmR77I2ScONUjZUwt7SVJfZmyTQHsWhShbr+/Yq+ZCCayakr6vXWSD9jshBBCKkjNCqCcSbmuy2kNo1KI+3XryYgN0x83n3bThGLOHm9m8YYYbSclFvfJI16zFUQMEiFfsdGqRlCzHfbcRI8Od63LnBNCCCGk7CzaVrNAlbeAl9i9cX8cxX0PwOUh//+tLCfQUdpHfux420rP1N77sD35kZP8E9Zs6E46RMiRGs3atQ6vs9KPibDvp86tU8Hva0ret3kIx7AUJCGFDmjsVOU+Q45FfcBRYQFwl1VYE3PVK/b1K8sebUcVZtdS2k+MBwHcbRHfGzZiskt5H5j9IM3lKHZtlGsukPbt1PySLVaVobSTEd6D/un7oH/0+2yIbDkNRQTV54PF6Mg4fO7xKHItuLcln3+rR2r1hAn7vIn6ji1kuGP7S1JFJ8t8f6yEuI+rtP/q9Lvx0a2Pn+SJFVn+2JlAFm/Ytl7GeQsFiLz3y5oJ/KRFJRhBp7STE0YjYSNkS1PaWkfkHgTwwzKnN+SIs1zu7VHOW/rEk/fhXa+5lNful4Kg1JT5xr5Fzw9s2wnue85845y1hTMfuRa8pmXbxDjnuFPag4uLHUTjwil7z2mmbVu2E+RmEI0vzQW3oPI+Y9tWEFnf7TDKMWORhVVWmKG0E1JyP6lbZ6gBkQsAnhuze20/3APgNZa6/O0KvB+x+9op+97bc5PBPDBv8t2yNNIDc49TQfGFF1P3wDDdarJDWmqpemqU9u4s2kmxeMTF5adsaGZcWOrzonsOwOsAPALgLQAeKMtiW1N77yvSnzNtbV43Ke/FnHWqzlYpFY7SnqscOTZDRjfUd/1LwAm3bLap5GuNnKqgppE8GFTLIreDNXIS99ZPPHlfHrvV1Jola1YMZSUoGe6C69eCuUYi+psAXjKZT4t5K+gcjGUd96pLeyOQ8Uk7YPa6iFINwBsBfCOr6jj9ckLpMuka/Lt9COWsbQ/YCZWk1KwUtSxhQSLv00F7t+0iFv5syp7bDy5yyUz6s6ztTmk/gqYdV0y1yso66uwHZXgPVgAiXkWdA7w6rbsHAPzIRhXJ7UjyicwByCllZiflFTfsnqYm3cm9L6nJPmmPq5bT3urSTq1UwKKUk55LKe4jSo9Jt029i7jPBz3AnwDwrQ4rXFaJqMPowlfthEgWOlgKShZ2om6zvu8KZDNJqeGqn3dGUpLRjYMOF6RZa8t20GFMJtwsBqMeVynvpAPO8j3VbpRcSyOLC+Q/eC9an2YHMYvYyWFJrGTuQPLo9T47dq+OQeflFTZn7Hq3vmKf+0kCOWUpInENwH0WUV9L/d1rttUCCa8HawR1VMegcxMx4l5eaU+kx/dxMhx+f+XxV8ef/ORdOP2G/zOnfg+uvpAcGD8O4Ds2VFNFllJD69tBzuEV22AjEYnEHzWEN2/bBeschbnx41pJYDqQ9laXyLnvcqyG8h7ZBfs6F1wiaTEKvm4y6p7lnZWTVIfGx9FWu7ipWGlbBQROIMB5je/hL1a403nW5ozB8tevDHiev8Uef2TBxTKwZSPJSaWYTk7VOkZQSoN7YM38r5STncd5TG/RerL3dFmoph8mt6/+r/ntq3+M/bUnwmvH62zfI+FXp989anEP6ZYatA7gGQBfBvAXAL7bZ+R30spM/jiAdwB4k/W6ZQyPz+TCdHUA6d4KykvWxmwORkeYJnMHTTvXkotWg3MiSIGow6GmLj4qNYJXh0vewSfxVY2306hhedQuc+arZ0b1X90IOtSvN5E/7nn+5qCYRNlGKBK/mB/C0+7sDsZb1GFFVYp7HmQYba8FdT7rJu+Tx9zHpESn7tfWpoNvYX/ja9D2HQGrV9viOFVjqcOF5Sj2bcb7twD8P0ut+WEfdVTFetr3juEw/prNq7gyRKR8yy58rbLX2CeZ0khF2xOmKe8Z3WD+zr+AOs9t8K0ZPyoUCojuAFgTp88pfAuRB5wCzgPi59TphVEfuyOS920AF+36LQAesvTHkCjwmvR5/ubgXP96CdN41+3+5TIKPt2yfSVu8UCHLILiX1/G9LratpSMyUAQz5skJXnse3bA1OwxzG+fBHA+mnzF4YRMN3EW4iYR5KJdG9XQ8wgnp06nJqG2B5ggpPY7qwCetv0lufGLwUXouJ2DqrGR0X5u2XE41vnLjLYfMmWbBtc+DQI503a8sF72sERsgmGOU1WND8746NzRSOFUbqngGTjcr6oTAoVCoOKnALzK7ilVO3Z3bOT6J61yykNWCCOJnl+zSPxLqfP8LUGk/eKAaTZ9kWNNd2/Bp3NBrvswn+8ugEvmGk2L4t9l398MSktS3AuI2kF/d9AGSS7wC/bzlkWJG/Zhh2WEzgKI3MTpBuCherA9Of/WFyC1KxW/4aWryaxmMCt713IUXwx61T+R6gGfmLgXfEEmOcbxTmkfXyzhAKf60Elnr6O4D2scjgt9DnxhU2lAAIVKIK9AKwKAXRX/NCAPqGgTXpP6IJNweBWAZys4X2Pf5PtNJpwPAfgzu//esHTU8F78UFCV5+t5SvsIWA3SWmaH9AE1Od+zfS2YvE+a101bimmhV1UtzfBADpVkEjE/SMVIJPWarVRetiQ3v9bWdza2X/qjH9x64bEvWy9u5De7EZeCTIt71kLtrQ1d6jmW/eot5KwGQo7q4HWroqBDdgoJycFMtAmnUInTYVR0W0XRrh/eig/g/NMquola/Dqteaj4uoq+qizrhRyTHQB/bffDF1LnbjqAtmmv/8aopD2nmu7Je1ux97uQQcBZTdyvW8ruTXsu6RjcO+Tcx9wpRcQ9x/KPLTuoz5gsrvURQU56uPMHt57ctQ//8GqSVJw5/7bvVU3aa1YpJk9xR4cc+pWy1lodARs2JLrFpiA9aNtNfMfm9EwHneNOC5EcsDOYxY2LTTggEyoajwyJqKp6uI5BsTacf1Yh90GwGNebESDW+ActmHazYm2za/J+FN+2zvpIh31yTJnZsMDhhMn1Skb73bcUo5vmHjNBFZsF6yRdL9oIZOHFfQQ12w8s8n6clbS2LHf48PXXv/rzd7wgEfhceegDo/wollJRuK2cJjzmHdU/NgVOl9lmCT8ywPVuzTrhnaLw3RaaI8exq8//d+a4D3HJTRw8Pjh1R3zXASBV0ecBPRDBOVVAoKLx3fyVJmEvjWk7ViVXSyx9T3IMKuxb+vSmCftMkLorRSs5WmhxH9FCS4cXgJxfnzm//I1fx6dGJ++jEOpOZQvHcWIqIXlf6zZN3sOAxSZr/WfUwIy2D0MDEk86jcu3Y0ejwEGbbUT7L1vf77IXfwCRezQp+R5Xfb9bIBMWfS/Dh1IH8Dcsj71Tb+WmpXf0+15O28TO9Kh1ZFHsF0owot00mUYQNM2DJFX3INVpmCjasVNYcc9J2jvVKt4dclXJWqrSCipafq9TCkse/0d4sdpmGUNCcqFtN8EZ+36H0p4N24//HotqDnPv99KMF7aPV7dX1X5HFa/D+QMAy1B1yZ1EgdNQ1G3SaqaSeuarZ3D9TdezltS7UuIYMmvi3ldTAnhjMCG9U0dgw0bgMiGHNJkoqOGeVLHLOm0lWX110a6HkUXbW9Y2hVvNfZwuL4td6oCqDYMMcjBM2CSGTifEWk5yexLMpiZqtHKaMDpIjfiRUPDqMoQMQhJdqgWrH5NhpZ0MhYo2IXZXFQ94edmx2WruorbbcemVNRX9gQgeVKB2WE9SMAfgbwL4wZCBurzZAvA9m4fiU8LtLN/6ONHfp20On3SQ91slSLWcNv8Qc6osr1M1E/UpG3101uZtc7cb1taFSzkqpLjnFG2f7dErbQ4o7s0e1RdmKyTu6TSZlZyGjgqX307KzS9ubuG7d79r5P/vay9/oixNtDPA4nOku3SyEYZjUpw6tSR1gRwMMBJ0yzv/fQAXAJkUZ5nyKqcAvEZiec9sJDfjqLu3QGImh6ONMjw7ig8up0mpSeGQ/YwmGrugesycpSYlHrxhHZmNopfDHaeI+3qQJxXSHqIXt2O/H3X5/6rCKIR6VFH9gWHUvXzSflKkOwsFFvkDVm3Khltf/B0W0RyephfgULa97g44yXcXkT4F4IJCp+APU28m1emr4fF0ltW4ckiZOUo+q37OSocUmYMM9rloW5K3ribqN2z/pUgXHCdxX7WhoXpq1cDdIYZC9m1yRyO1z4NR9NhGNDF1osNoRR4ltkYV1SeU9hMT+YIKPFcKygCN2P/JQtzjuaUaX/yddE3l2L7rBiTOgQcgEA9MrM/c0SlV8U8J9EF1Mou4uiQUWkMkr5I4Ep1ZfveI5P18PJKAFQDf7SGor7NKLN8YxTyxHKLtjdSE1CxWEq8HnYF9y13fyHGyK8U9I/ZzEOp2GT/4Y5DOO9/MqVzc0gg6B4TSToEnmbP5td/khNQMEC9NTYpAxlNTO46Gt5q7HbNU9+c24+dVkhx4750+DegrAZyO9wlRaATIBas2c60k8n4WwI/Z1zOpn4VReAfgFfb1WwF8Oc9c9hykXUzak4DoyhHeVu8zUh4F61fcKHMqs+Ol4o4PNc/XZ8oIy0COYsJofUSLOw3N1N77eKZQ2jMTeEJI4O1OGxCFdz7Wa6c76hTh1mr2FzdqNfbgJ/ehtbZC9Idwehm2j3hVVi9wfjmQ3MzkPSdpf8i+3gPwreBnDwB4JBi1bgP4un3dAPCmvOax5JTXPh2M8q+btCe13BuW6rIA4G4rDnKPldBcOGLF58ii7b7sixYyRhB/kGeDlVP7GZKZtSEXb731kU5kGKG0y4jy20cV1SeU9sLJO6Pv5Wbj4geZ254Nk3HOS3zrUdEDUbmjAkyruQvxx443NtTpAgQLomqRfIE6FVFAIXeL+AkonitoeuZ5AK+3r28B+Grq/nje2u5scH++YvL+BhPhn8478p5l3ycIKk8AuNdcNbJHTQm62uvvssh7txvBVNDxKTWFE/cRL7pUt4O+Fgjk1hETP1yq3vh5W5mtijWQ51LHSCunSbfpzgHTZEilpT0t8JT38sJKMpnRvK1jCqjshG3bnjhWfCzJkV5Q0aZALQ1eIKLqoSJx5wCWmrMEwU4BV1k9E0j7NoCvdRDPpHOT9pYr9vo3WgW8NwP4SsHlvZZyjqng6wMbTdgzWT+wr529bhrAKwE81+U9Jvtql31yb6HEfcTSPmFDLS51YGiqfRqpRZqSA2YieM09AC4XvYRQBkK9b8NUqxlGJqRsZSBZXYbSTnknALD+zf/ChNMsxT28scjt/HZfb/Vzx2nYSPgCnDYRR9fj9VNFkn3acwqFeBvdXVHBqngpYn335N64axLea6Jppxa6ahNUH7JUk3MmtpnwiSfvyzpdpmUFP84GVfsSWRcT8rq5SJjXX7eUp1PmY5dSHZyw7GOr4LX8yyXuI8TZAexSB8y14OCvmdjX7GeX7VHtdWGkPtnfixUr07TUocf6RmuHFYuMXx+ywzI7oqg+obRT3klmrH3n1094plPFUGlAAXGwSjF9lWlOZH0egmYcoVeIxHfiOBkGIuIR14aHiuiGqqyK+FW0XeYCd/0NmcadnrP03ZtDVIdJ3GWhgCMKndi21WG7lb1MfCP82YH517KlDd1rbdcOxD3xvdIXEymMuI842i72QSI4ANLpLpNB+9Ts+1Zw4LxkPTsXHBhVynSc7DBzPTxuztr2GotaJBK/ccxofKdoO8eeyVhJeyjvYN47GT9EnW+IChSaRMhjca+1AS9pWZ8DMO/FN8WsXyXxfwhUAKfxdxBV6CZEV+GwhmJG1ruxe4wFmXr5x7Usq+eMiOMGQfcBPA/gfjtG7rPIeztYeEmrsEr0uEbckyVt503Wrw4wdHJgQzrnTNrXKlYP2dvy0GfsItnrojBj27K1442g3NJR0fhSrpbKdBlKe94CT3kvLqtP/iemyGRLExBR8Xar8ftwGt5PJ+1+PaeiTRGNo/ICQASqqiIQK+kOhaoINhVYE2jZZH1Qj+MRGafHvGBpM1M2YfWypTa7IdftobgXgDWLFPshIrxJCo2r4CImB9Z7fd6Ok0WT+KXUCqedjqnztsHSXm6akKcr9nSK6q/w2kPGWdop7yXAcVAwYxqxbseLJFlUdNKCRnNw2rgdPIqnk+rhkofx79laTFsiWAWwXnFZD9mwiZmbPIwAKzByxeR93mR+KvCa0p+8414OspdsyxHfJ+gYrDzYSg21zVqkfKlD/fU0c7Y9YNH3ROJvdsih36jgBF9Caae8V4iV7/8Hln/Mnma8NJJZlWAGijkRQDUpEInDpZkEEofLYmffEoc1VaxDx0bWQ54C8COK+x2sWfnIuywrwgfOx4h7hTk44vtxZsO2Zy1NaCkQ+XqP35uwE+kuuwanL7I3ytQITJehtFPex0zan/4AExJyQRpQi7jHQu4SiVdnq53ejpOqim5BsQaHjTGKrPdyFRZ0eDmr5rhLQRrRHiPu1WbPem1NG7bjgkDdLxpXbJMgGn+6x+RWdJggnKu4P7rzK/nseOdX8J75t/EooLRT3gkZDKfQSYugx2buACvhbqVgoBBsiWJdgQ3B2Ms6ORpv8xdrVlFnvyqjEhT33jDf+nio9fzXATxjEfZE4hePON72+1y1tjjSbjy29jjlndJOea84N5/5AFNk8qFxaOzudu66xjHSTSjWIdiASptNRQbgxaDa3W4V3hDFneTJvk3evWyRkwUbtlqyyTR33BfLKO2Ud0o75X1McJ5tkA/NeG6pAFBVwS2orIto4WX9f8/+xsuffAb42Qffy0+1WFQq/5/ZemRUqI1g/ADAlwB8AcD3LD3G55EmMyppD+WdUNpHIe9ktNx87tfYCPnREGALoi9C9ClbfGe16JMIO0q78ZfPfIyfKqG4k8qxa/VWvw7g87Z4U+mhvFPaKe8VjDqIcstvu2wL5ZRmLZRe0k55JxR3Mg74AVZJ68moo+2Ud0o75Z2QwfpFZfpj+5F2yjuhuBNSEmmnvFPaKe+EVJPjSDvlnVDcCSmJtFPeKe2Ud0Io7ZR3QnEnpCTSTnmntFPeCaG0U94JxZ2Qkkg75Z3STnknhNJOeSdZcuJ13Kc+l9y039DX68U7wDs4L0ArgngH0eRrgfMueC5+rbQU0o43tDykrVAA137p//IIoLSPTN5Z553SPgp5Z513Qoon7aG8s847GYbcI+5Tn9vquZ0kZz/7Th4BlPaRyjuhtI9C3gkhxZP2UN4JKaS4n7SY9yvvyUYo7ZR3SjvlnRBKe95Q3ofnr37tnfirf/1zFPdxkvZOEk8o7ZR3SjvlnRBKO+W9mHzxN34BX/yPf/u2wI+ZvOci7mWUdsp7OWQ92crOuMo7pZ3yTgilnfI+KE/89i92fH6c5D1zcS+ztFPeiy3sVWPc5J3STnknhNJOeR+ojR59Jx7/8M/3fM24yHum4l4Faae8F0/aq8y4yDulnfJOSFH55PQHT15MKe8d+fxHfxZ/8ZF39P36cZD3zMS9StIeyjsFntJOeae0U94JqaCwz3wQn5z5YGH+Hsp7Str/4OGBfq/q8i6qOtAvvrT5nhMR9izruA/LSdWB/9RDH6C0V5Aq1nmntBcP1nk/Pjd++O/YCLmKiAACAApVAVQgooAKoIh/pgLR5NvgeS8QAVRvfx27ghy+BN6edPa8Cj516r8Wtj3KVOd96ZsLme7PtSNIO4K0HFw7AlpR/Fzy6B1kX4F9D3fggQPfdV8/9aE/z+zv+rI8WZg2HzjiXoQ67CcNo/GU9iypWuSd0l5MGHkn48wnp36z0NKOEkXes5b2rKlq5L3G07iE8v4Qpb3K8l6FyDulvfjyzsg7GTc+1fhQaf7Woq+wWnRpD+U9y8h7EXA8lcvHe//zE5T2iss7pZ2MQt4JGQthn/oQPjX1odL93UWNvJdF2kN5r1L0feAc9/VPnMxFv0g57ifNx/79w6V/D5T17pQx8k5pLx+MvB8Nc9zzFpH8ctw/3fityrRTESLweUt7ljnumR6jv/X7FHeK+/jK+4hlvQZgDsA6gBYlntJOyHE5+8T9bISSifunJ367km11kvI+ikg7xb2PNhrT68QygGleLkcv7CcQYfcAZgCcAzBR1rYrevoMpZ1UmWsPP8dGKBFVlXacYPpM2dJjqt3RHbeI+4FfhuACFN+H4FIVPsSP/dufLrSsF4DzAKbs6+sANsv6WRcx8k5pJ+MCI+95iUg2EffP1H9n1H/6ffY4cpcYZeR9lNLOiDvF/U5xP/DLcHIB8fXhhtbk61W58D32/rdQ1nvcb1MjLNcAlNY2iyTvlPa+mLEtqeK1Y53HXTYN5Z1kI+6frp2ItIfiXkl5H3WkneJ+NONUDnJZ6y6WdgGgWDj8ilRR1kOiDiK/B+CglJ20gpSMpLQfSQPAfIcUrab9bAvABoA2m6o8XHv4Ocp7gTiBKDsA3GtbKPEYtbznXTKS6TFF7eiOQcTdeSyr11janSQdeyjw11Bdq8qH+Qf/6s2U9Q4deLvApuV9F8DlMn/eJynvlPae1G1C9KngObWOYmTHZHLh9Sbvm2y2ckF5z1JEBou4f6b24ZOUdkkWZg04kcg7coi+n5S0M+J+NJWPuAuwrJFegBNAFGrXAoECKksqsgZSRWFPaHSQ9uT5KQDb/EQp7Rl2EmdN2iUl5+sm6DWLwjdvX6IwZ99vWhoNKQGMvJ8cn4k+fFL/dTrSril5f2Ug8COl16TV40o9I+1F7+hWOuIeLcPpBXjpcH4pAKxrzX+lSh/oH77nrZT1O7kHwGSXn90CcLXMn/eoo+6U9q5Mm5DXUheZrS6lSJsm7PVUut42gDWTfVICKO9ZiEj/EffPRL9bFGmXIM2tFjwHAM+fVOR9WHk/aWlnxP1oqhtx97Kskbf0GB/POoe0oRpB4gsAgDmo1CDaqsrb/uePfSkzea/A4khzPaQdR/ysFIwy353S3lPaz4QRAYucr9lcik7s2JZMXHWB0E8AWAGwz6YlJOaz7ndP8r9/RUraYdL+Hfv69amR3WWT+OeL0n79lJH85Vv/hgdaCaikuCtwW9qt/6uqbYFcVODVAp32QFJCakHiEoGVoYKrkZ7B8T+jUwCWxuH471bjvYwrr5aU+UDaWybs/fZyNi3KPhuULI2sM7DCpi0+TJkZgbTL7xVR2r8bzE35tsl7eE9J0mae5yeYGxMayU+i7p7I+z8Sinu+0g7nLwjuyDJtQ3BRvazB+RUvmIYKFAoRLHmplrhXkBlLKbjW5+qnc31Ie+XJMhrPaHtf11EP4MoAK/S2Aaza781WOahCyLGF/WSNqR9pTzrglPcRS7uvu7eL1wULdIzNTapSNwcBlhHpBVWNfV0AgbQBvQjv1rTehkBXoLgvqeugwKJGTCctAQ27iG5YhHK3w7E8ZSdwg81FRhsvONSLYUo7tlL7JCWBUfccpB2PnvSf8ArbEJzfLQBPdqkCFcp7nfKer7TrhHu7AAs+/nDOUdzLybJG/sJhqSgAUG0rcFG8iyvHuDY8ZBWqCohInOg+BZUGRLkYSvFxlpYwbxfQlglOZMeyYxPdSRZRd0bb+xL38BhtD3F8EzLWfA6PFiEvIZT25Bxv95D2tLz/WGrCapLz/kN+whlIe03eDocFRTzOqcA5rbWfyfM/jSju2Us7In/Bq0Ic4lnpom0AF6Xt7ij3KNC2RroO6HwclVcAWITKZZ4PhaXd4bypZXD8cuEbkgXCJiCMug/PZ/W/FeHPSEs7gvSYfqIYmwC+lZJ3BJF3yvsQ0u5d++0QWUAyTzFSiOLsOC2oWQFx12WNcAE+HjBRKBChDS8XRW/XaG837ijusALo/O17ri5qzVdG3L/y2X+GN//S/6jScboXTNzLer+Vp9vk1X740+gh3ir6uAixCQgZVtofLcKfMay0h/LeKW1mmfI+hLRH7UcgWIDG0u718AI8AWBhXCb0l13clzXSCyIecAJVD1hOuzi3hnYcCNtbXEe0G1T+U7kpDg/EL1eI6KJAMGhNe5I7WzmJO3NASBYw4k4ARt0Hl3Y8WsW3pcEjrxFDSrtG7UcgsgjzNH3Zsjw4R3Ev/hmxLLW45KMHAFVA0BbRi2i7tVZjD3B6OAO13dyH27O3K7IBRUsj1GxdhwmFnxEIlx0vrrjPW33rrNinuBNCCAl4wR7DSakRgNceM+o+0yFVBhZpL2S0vcA13GNpBxYAiVfoksN7+ETyMSlwTqP2kxT34rIMpxfUpNw+RA/FxXbk17q9q3ZzD9HOJKCq3ukqJF40xXax6KEU9+JyA8DdGe+PEEIyhVH3Ssm7DiDvMx0mp8KqylDajyntqLUf8YqFODnGGlP0mqpcBPALyUckwGlr81bVD9DSiXtSpz18Il4tWZwCrxaVFYiuALKq0PbL5X0frhVBgRVRnPG20rIHFuG0MuWavvRn78Zb/9bHq3Ss7tow2GIG+1rpUE6SkAwuT0NNeA7r0nJonZBiyHvoS689orLMTIda7grgEqX9+NLunbdIexJUBxR6HcAXpFVraa29BWDaYriRCE7bWhoU9+Igh9JulWMO728a3/OmNa7jfZ8CKirrEKxAcBOqG0kmlI/aEC831SWpUYL44FAHSGWKuldQ3teCkpCDsmr7IUfAianHJrIb9+aAv9tkE1YDRt0rJe/3dpD373Y4z0NpD/PaKe0DSLvWAmlPIrTxCupf8LV2C5MHcO3oaiLuiJfUPE9x74G6k5jIqTeg6m2CwgIE0Z0FHexcsZETVZ2H6DwgD8TDJ7JqFWVu+rrflrbbFUEj/sDhrNIMlxkvNisADizyfpzSqm37XaZDkazZM+kWW7G3aZ3D/T5//5StmOpS+ySEFE/eow7yno60h+kxhRzJL3SkPfKPxAE6TQ89TivwBgBXAVzTyF9V6IPBa875qPpVnsuWKrMFwRZULyFSUWAeikUIFgHMiln7YXEYl7i8AooagDMiOGOds12NvMNh9B4Q6KJqtcT9iT//J3j45/64asftpq2eOmsXzF7Hcctev8G67f3DaPuxuAHgfFD2bcq2DQDrPY67BoC5VLk4BXDLfpeUGEbdKyXv0kHeXwfgO/b96zoEkijtA0l7+xGozIuLI7Be9TC7XRVTIno/gPvN27ZgsXZVUVGds+tqpVNhy1tVRqEisqqiqwCegfM1hSyqYlEiXVQvcflAUYhYOk1ceSY+B0UbUEuaSv4VXVSpXknIx7/wj/C2n/mTqr2ttqW93LII52RKgA4sarlzjMgnIYPQAnDZUrhmg+dnAoEPRbxur5tK1YA/sNftsEkJKRQ/ssdO8t7JpQor7QCgrrAZwQLgaQBnIXJO1Tfgkri7tyKBliatAoVOx6swKeDiGoEal4V8vsoHY1VWToUKWvB6DcA19QAi37B0ikUFlgCtB4qOROpvj2gpAJm1m+oBr1OlYZ9iTgqAt1SsLcvLbAY393mT9DW7vsylJp+qjQptcjEnQkoh79LDoS5VXRxzZC8pmam1NlQxD8FZKM4JcEYFUZI98/JlUhUaV5ehuJcX2QX0MoDL1ruckTitZglxik2cpS8eohLPe4hzbBZFcLVqrfH4E/8Qb3v4T3lZICT/juRVE/dw7YEJAGcDUU/Ytih7i01HSCnkPZ02Q2nPjzXbvq+RdxqXfDwL4JwCCwI4DeKvogoVnKti5sSYiHvYEVNAZBOCTQWeh2hcmUQsIi86m9xNRbCoqJ64E0JGyo5tsx0mnorlYG6wLCkhpeOSPd7b4flLbJ7c8ACu2fZtFT8B4Kw6nBPgnCqm1QECTEFltsrzhGpjewAIVpIKMipalzjSvqhAs6oFlL/wpb+Pn3nrJ3n6EzI6NmwexoxNmlJLp7nFpiGkEvIulPYTYd8mDseVf5yeskj8eYguUNwrjgAHcZRdrwrXPSGEZEubawcQUll5B6W9ENwC8Kxt1XZWVc6FIoQQQgghpOg4NgEhhBBCCCEUd0IIIYQQQgjFnRBCCCGEEIo7IYQQQgghhOJOCCGEEEIIobgTQgghhBBCcSeEEEIIIYRQ3AkhhBBCCCEUd0IIIYQQQijuhBBCCCGEEIo7IYQQQggh48j/B2PqS6EEpAtCAAAAAElFTkSuQmCC');
      background-size: cover;
    }
  }
  /* 标题 end */
  
  /* 图标 start */
  
  
  /* 用户信息 start */
    .user-info {
      &__container {
        margin-top: -10vh;
      }
      
      &__avatar-one {
        margin-top: -90rpx;
        width: 180rpx;
        height: 180rpx;
        border: 8rpx solid rgba(255,255,255,0.05);
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.15);
      }
      &__avatar-two {
        width: 140rpx;
        height: 140rpx;
        border: 8rpx solid rgba(255,255,255,0.05);
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.15);
      }
      &__avatar-three {
        margin-top: 60rpx;
        width: 120rpx;
        height: 120rpx;
        border: 8rpx solid rgba(255,255,255,0.05);
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.15);
      }
      
      &__nick-name-one {
        width: 180rpx;
        color: #FFFFFF;
        margin-top: 26rpx;
        font-size: 26rpx;
        font-weight: 600;
        text-align: center;
      }
      &__nick-name-two {
        width: 140rpx;
        color: #FFFFFF;
        margin-top: 26rpx;
        font-size: 24rpx;
        font-weight: 600;
        text-align: center;
      }
      &__nick-name-three {
        width: 120rpx;
        color: #FFFFFF;
        margin-top: 26rpx;
        font-size: 24rpx;
        font-weight: 600;
        text-align: center;
      }
      &__nick-number-one {
        width: 180rpx;
        color: #FFFFFF;
        margin-top: 13rpx;
        font-size: 26rpx;
        font-weight: 600;
        text-align: center;
      }
      &__nick-number-two {
        width: 140rpx;
        color: #FFFFFF;
        margin-top: 13rpx;
        font-size: 24rpx;
        font-weight: 600;
        text-align: center;
      }
      &__nick-number-three {
        width: 120rpx;
        color: #FFFFFF;
        margin-top: 13rpx;
        font-size: 24rpx;
        font-weight: 600;
        text-align: center;
      }
    }
    .avatar-all {
      width: 80rpx;
      height: 80rpx;
      border: 4rpx solid rgba(255,255,255,0.05);
      border-radius: 50%;
      overflow: hidden;
      box-shadow: 0rpx 0rpx 80rpx 0rpx rgba(0, 0, 0, 0.15);
    }
  /* 用户信息 end */
  
  
  /* 文字截取*/
  .clamp-text-1 {
    -webkit-line-clamp: 1;
    line-clamp: 1;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    text-overflow: ellipsis;
    overflow: hidden;
  }

  .clamp-text-2 {
    -webkit-line-clamp: 2;
    line-clamp: 2;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    text-overflow: ellipsis;
    overflow: hidden;
  }
  
  /* 顶部背景图 start */
  .top-backgroup {
    opacity: 0.8;
    height: 350rpx;
    z-index: -1;
    padding-top: 27vh;
    
    .backgroud-image {
      width: 100%;
      height: 350rpx;
      z-index: -1;
    }
  }
  /* 顶部背景图 end */
  
  /* 流星*/
  .tn-satr {
    position: fixed;
    width: 100%;
    height: 600px;
    overflow: hidden;
    flex-shrink: 0;
    z-index: 999;
  }
  
  .stars {
    position: absolute;
    z-index: 1;
    width: 100%;
    height: 400px;
  }
  
  .star {
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0px 0px 6px 0px rgba(255, 255, 255, 0.8);
  }
  
  .small-stars .star {
    position: absolute;
    width: 3px;
    height: 3px;
  }
  .small-stars .star:nth-child(2n) {
    opacity: 0;
    -webkit-animation: star-blink 1.2s linear infinite alternate;
            animation: star-blink 1.2s linear infinite alternate;
  }
  .small-stars .star:nth-child(1) {
    left: 40px;
    bottom: 50px;
  }
  .small-stars .star:nth-child(2) {
    left: 200px;
    bottom: 40px;
  }
  .small-stars .star:nth-child(3) {
    left: 60px;
    bottom: 120px;
  }
  .small-stars .star:nth-child(4) {
    left: 140px;
    bottom: 250px;
  }
  .small-stars .star:nth-child(5) {
    left: 400px;
    bottom: 300px;
  }
  .small-stars .star:nth-child(6) {
    left: 170px;
    bottom: 80px;
  }
  .small-stars .star:nth-child(7) {
    left: 200px;
    bottom: 360px;
    -webkit-animation-delay: .2s;
            animation-delay: .2s;
  }
  .small-stars .star:nth-child(8) {
    left: 250px;
    bottom: 320px;
  }
  .small-stars .star:nth-child(9) {
    left: 300px;
    bottom: 340px;
  }
  .small-stars .star:nth-child(10) {
    left: 130px;
    bottom: 320px;
    -webkit-animation-delay: .5s;
            animation-delay: .5s;
  }
  .small-stars .star:nth-child(11) {
    left: 230px;
    bottom: 330px;
    -webkit-animation-delay: 7s;
            animation-delay: 7s;
  }
  .small-stars .star:nth-child(12) {
    left: 300px;
    bottom: 360px;
    -webkit-animation-delay: .3s;
            animation-delay: .3s;
  }
  @-webkit-keyframes star-blink {
    50% {
      width: 3px;
      height: 3px;
      opacity: 1;
    }
  }
  @keyframes star-blink {
    50% {
      width: 3px;
      height: 3px;
      opacity: 1;
    }
  }
  .medium-stars .star {
    position: absolute;
    width: 3px;
    height: 3px;
    opacity: 0;
    -webkit-animation: star-blink 1.2s ease-in infinite alternate;
            animation: star-blink 1.2s ease-in infinite alternate;
  }
  .medium-stars .star:nth-child(1) {
    left: 300px;
    bottom: 50px;
  }
  .medium-stars .star:nth-child(2) {
    left: 400px;
    bottom: 40px;
    -webkit-animation-delay: .4s;
            animation-delay: .4s;
  }
  .medium-stars .star:nth-child(3) {
    left: 330px;
    bottom: 300px;
    -webkit-animation-delay: .2s;
            animation-delay: .2s;
  }
  .medium-stars .star:nth-child(4) {
    left: 460px;
    bottom: 300px;
    -webkit-animation-delay: .9s;
            animation-delay: .9s;
  }
  .medium-stars .star:nth-child(5) {
    left: 300px;
    bottom: 150px;
    -webkit-animation-delay: 1.2s;
            animation-delay: 1.2s;
  }
  .medium-stars .star:nth-child(6) {
    left: 440px;
    bottom: 120px;
    -webkit-animation-delay: 1s;
            animation-delay: 1s;
  }
  .medium-stars .star:nth-child(7) {
    left: 200px;
    bottom: 140px;
    -webkit-animation-delay: .8s;
            animation-delay: .8s;
  }
  .medium-stars .star:nth-child(8) {
    left: 30px;
    bottom: 480px;
    -webkit-animation-delay: .3s;
            animation-delay: .3s;
  }
  .medium-stars .star:nth-child(9) {
    left: 460px;
    bottom: 400px;
    -webkit-animation-delay: 1.2s;
            animation-delay: 1.2s;
  }
  .medium-stars .star:nth-child(10) {
    left: 150px;
    bottom: 10px;
    -webkit-animation-delay: 1s;
            animation-delay: 1s;
  }
  .medium-stars .star:nth-child(11) {
    left: 420px;
    bottom: 450px;
    -webkit-animation-delay: 1.2s;
            animation-delay: 1.2s;
  }
  .medium-stars .star:nth-child(12) {
    left: 340px;
    bottom: 180px;
    -webkit-animation-delay: 1.1s;
            animation-delay: 1.1s;
  }
  
  .star-fall {
    position: relative;
    border-radius: 2px;
    width: 80px;
    height: 2px;
    overflow: hidden;
    -webkit-transform: rotate(-20deg);
            transform: rotate(-20deg);
  }
  .star-fall:after {
    content: "";
    position: absolute;
    width: 50px;
    height: 2px;
    background: -webkit-gradient(linear, right top, left top, from(rgba(0, 0, 0, 0)), to(rgba(255, 255, 255, 0.4)));
    background: linear-gradient(to left, rgba(0, 0, 0, 0) 0%, rgba(255, 255, 255, 0.4) 100%);
    left: 100%;
    -webkit-animation: star-fall 3.6s linear infinite;
            animation: star-fall 3.6s linear infinite;
  }
  
  .star-fall:nth-child(1) {
    left: 80px;
    bottom: -100px;
  }
  .star-fall:nth-child(1):after {
    -webkit-animation-delay: 2.4s;
            animation-delay: 2.4s;
  }
  
  .star-fall:nth-child(2) {
    left: 200px;
    bottom: -200px;
  }
  .star-fall:nth-child(2):after {
    -webkit-animation-delay: 2s;
            animation-delay: 2s;
  }
  
  .star-fall:nth-child(3) {
    left: 430px;
    bottom: -50px;
  }
  .star-fall:nth-child(3):after {
    -webkit-animation-delay: 3.6s;
            animation-delay: 3.6s;
  }
  
  .star-fall:nth-child(4) {
    left: 400px;
    bottom: 100px;
  }
  .star-fall:nth-child(4):after {
    -webkit-animation-delay: .2s;
            animation-delay: .2s;
  }
  
  @-webkit-keyframes star-fall {
    20% {
      left: -100%;
    }
    100% {
      left: -100%;
    }
  }
  
  @keyframes star-fall {
    20% {
      left: -100%;
    }
    100% {
      left: -100%;
    }
  }


  /* 底部 start*/
  .footerfixed{
   position: fixed;
   width: 100%;
   bottom: 0;
   z-index: 999;
   background-color: rgba(255,255,255,0.5);
   box-shadow: 0rpx 0rpx 30rpx 0rpx rgba(0, 0, 0, 0.07);
  }
  
  .tabbar {
    align-items: center;
    min-height: 130rpx;
    padding: 0;
    height: calc(130rpx + env(safe-area-inset-bottom) / 2);
    padding-bottom: calc(30rpx + env(safe-area-inset-bottom) / 2);
    padding-left: 10rpx;
    padding-right: 10rpx;
  }
  
    /* 毛玻璃*/
  .dd-glass {
     width: 100%;
     backdrop-filter: blur(20rpx);
    -webkit-backdrop-filter: blur(20rpx);
  }
  
  /* 加载状态 */
  .loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 60vh;
    color: #fff;
  }
  
  .loading-text {
    margin-top: 20rpx;
    font-size: 28rpx;
    color: #fff;
  }
  
  /* 错误提示 */
  .error-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 60vh;
    color: #fff;
  }
  
  .error-text {
    margin-bottom: 30rpx;
    font-size: 32rpx;
    color: #fff;
  }
  
</style>