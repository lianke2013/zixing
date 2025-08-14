Page({
  data: {
    authenticated: false,
    password: '',
    publishedEvents: [
      {
        id: 1,
        image: '/images/activity1.jpg',
        name: '2023北京马拉松',
        publishTime: '2023-07-15',
        status: '报名进行中', // 报名进行中/报名结束/赛事关闭
        groups: [
          { name: '全程马拉松', registered: 2850, limit: 3000 },
          { name: '半程马拉松', registered: 4820, limit: 5000 }
        ]
      },
      {
        id: 2,
        image: '/images/activity2.jpg',
        name: '上海半程马拉松',
        publishTime: '2023-08-20',
        status: '报名结束',
        groups: [
          { name: '半程马拉松', registered: 5000, limit: 5000 }
        ]
      }
    ]
  },

  // 输入密码
  onPasswordInput: function (e) {
    this.setData({
      password: e.detail.value
    })
  },

  // 确认密码
  confirmPassword: function () {
    if (this.data.password === '99887766') {
      this.setData({
        authenticated: true
      })
      wx.showToast({
        title: '验证成功',
        icon: 'success'
      })
    } else {
      wx.showToast({
        title: '验证失败',
        icon: 'none'
      })
    }
  },

  // 返回个人中心
  goBack: function () {
    wx.navigateBack()
  },

  // 发布新活动
  publishNewEvent: function () {
    wx.navigateTo({
      url: '/pages/profile/myPublished/publish/step1/step1'
    })
  },

  // 查看赛事详情
  viewEventDetail: function (e) {
    const id = e.currentTarget.dataset.id
    wx.navigateTo({
      url: '/pages/profile/myPublished/detail/detail?id=' + id
    })
  },

  // 关闭赛事
  closeEvent: function (e) {
    const index = e.currentTarget.dataset.index
    const event = this.data.publishedEvents[index]
    
    // 如果有人报名，显示提示
    const hasRegistrations = event.groups.some(group => group.registered > 0)
    
    if (hasRegistrations) {
      wx.showModal({
        title: '提示',
        content: '该赛事已有人员报名，确定要关闭吗？',
        success: (res) => {
          if (res.confirm) {
            this.confirmCloseEvent(index)
          }
        }
      })
    } else {
      wx.showModal({
        title: '确认',
        content: '确定要关闭该赛事吗？',
        success: (res) => {
          if (res.confirm) {
            this.confirmCloseEvent(index)
          }
        }
      })
    }
  },

  // 确认关闭赛事
  confirmCloseEvent: function (index) {
    // 实际开发中需要调用API关闭赛事
    const updatedEvents = [...this.data.publishedEvents]
    updatedEvents[index].status = '赛事关闭'
    
    this.setData({
      'publishedEvents': updatedEvents
    })
    
    wx.showToast({
      title: '赛事已关闭',
      icon: 'none'
    })
  },

  // 下载二维码
  downloadQRCode: function (e) {
    wx.showToast({
      title: '下载二维码功能开发中',
      icon: 'none'
    })
  }
})