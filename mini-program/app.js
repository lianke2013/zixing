App({
  globalData: {
    userInfo: null,
    token: null,
    hasLogin: false
  },

  onLaunch: function () {
    // 小程序初始化时执行
    console.log('小程序启动')
  },

  // 登录方法
  login: function (callback) {
    // 检查是否已登录
    if (this.globalData.hasLogin) {
      callback && callback()
      return
    }

    // 实现微信授权登录逻辑
    wx.login({
      success: res => {
        // 发送 res.code 到后台换取 openId, sessionKey, unionId
        // 这里需要调用后端API完成登录
        console.log('微信登录成功', res)
        // 示例：模拟登录成功
        this.globalData.hasLogin = true
        callback && callback()
      },
      fail: err => {
        console.error('微信登录失败', err)
        wx.showToast({
          title: '登录失败',
          icon: 'none'
        })
      }
    })
  },

  // 检查登录状态
  checkLogin: function () {
    return this.globalData.hasLogin
  }
})