Page({
  data: {
    isSuccess: false,
    countdown: 3
  },

  onLoad: function (options) {
    const status = options.status || 'fail';
    
    this.setData({
      isSuccess: status === 'success'
    });
    
    // 开始倒计时
    this.startCountdown();
  },

  // 倒计时
  startCountdown: function () {
    const timer = setInterval(() => {
      let count = this.data.countdown;
      count--;
      
      if (count <= 0) {
        clearInterval(timer);
        this.navigateBack();
      } else {
        this.setData({
          countdown: count
        });
      }
    }, 1000);
  },

  // 返回赛事列表
  navigateBack: function () {
    if (this.data.isSuccess) {
      // 支付成功，跳转到我参与的页面
      wx.switchTab({
        url: '/pages/profile/profile',
        success: () => {
          wx.navigateTo({
            url: '/pages/profile/myParticipated/myParticipated'
          });
        }
      });
    } else {
      // 支付失败，返回赛事列表
      wx.switchTab({
        url: '/pages/activity/list/list'
      });
    }
  },

  // 查看我参与的
  viewMyParticipated: function () {
    wx.switchTab({
      url: '/pages/profile/profile',
      success: () => {
        wx.navigateTo({
          url: '/pages/profile/myParticipated/myParticipated'
        });
      }
    });
  },

  // 重新支付
  retryPayment: function () {
    wx.navigateBack();
  }
});