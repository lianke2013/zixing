Page({
  data: {
    hasLogin: false,
    hasEvent: false,
    hasAuthorizedLocation: false,
    showLocationModal: false,
    event: {
      name: '2023北京马拉松',
      participant: {
        name: '张三',
        group: '全程马拉松',
        team: '跑团A'
      }
    },
    checkinRecords: [
      {
        time: '2023.10.15 08:30:25',
        location: '起点'
      },
      {
        time: '2023.10.15 10:15:42',
        location: '中途打卡点1'
      }
    ],
    showRecords: false
  },

  onLoad: function () {
    // 检查登录状态
    const app = getApp()
    this.setData({
      hasLogin: app.globalData.hasLogin
    })
    
    // 检查是否有赛事
    this.checkEvent()
    
    // 检查位置授权
    this.checkLocationAuthorization()
  },

  // 检查是否有赛事
  checkEvent: function () {
    // 实际开发中应该从服务器获取当前用户的赛事信息
    this.setData({
      hasEvent: true
    })
  },

  // 检查位置授权
  checkLocationAuthorization: function () {
    wx.getSetting({
      success: (res) => {
        if (res.authSetting['scope.userLocation']) {
          this.setData({
            hasAuthorizedLocation: true
          })
        } else {
          this.setData({
            showLocationModal: true
          })
        }
      }
    })
  },

  // 位置授权
  authorizeLocation: function () {
    wx.authorize({
      scope: 'scope.userLocation',
      success: () => {
        this.setData({
          hasAuthorizedLocation: true,
          showLocationModal: false
        })
        wx.showToast({
          title: '位置授权成功',
          icon: 'none'
        })
      },
      fail: () => {
        wx.showModal({
          title: '提示',
          content: '需要位置权限才能进行签到，请在设置中开启',
          showCancel: true,
          confirmText: '去设置',
          success: (res) => {
            if (res.confirm) {
              wx.openSetting()
            }
          }
        })
      }
    })
  },

  // 拒绝位置授权
  denyLocation: function () {
    this.setData({
      showLocationModal: false
    })
  },

  // 显示打卡记录
  showCheckinRecords: function () {
    this.setData({
      showRecords: true
    })
  },

  // 隐藏打卡记录
  hideCheckinRecords: function () {
    this.setData({
      showRecords: false
    })
  },

  // 开始签到
  startCheckin: function () {
    if (!this.data.hasAuthorizedLocation) {
      wx.showToast({
        title: '请先授权位置信息',
        icon: 'none'
      })
      return
    }
    
    // 实际开发中需要获取用户当前位置并判断是否在签到范围内
    wx.showToast({
      title: '开始签到成功',
      icon: 'none'
    })
  },

  // 结束打卡
  endCheckin: function () {
    if (!this.data.hasAuthorizedLocation) {
      wx.showToast({
        title: '请先授权位置信息',
        icon: 'none'
      })
      return
    }
    
    // 实际开发中需要获取用户当前位置并判断是否在打卡范围内
    // 添加打卡记录
    const newRecord = {
      time: this.formatTime(new Date()),
      location: '终点'
    }
    
    this.setData({
      'checkinRecords': [...this.data.checkinRecords, newRecord]
    })
    
    wx.showToast({
      title: '打卡成功',
      icon: 'none'
    })
  },

  // 格式化时间
  formatTime: function (date) {
    const year = date.getFullYear()
    const month = date.getMonth() + 1
    const day = date.getDate()
    const hour = date.getHours()
    const minute = date.getMinutes()
    const second = date.getSeconds()
    
    return `${year}.${month.toString().padStart(2, '0')}.${day.toString().padStart(2, '0')} ${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}:${second.toString().padStart(2, '0')}`
  }
})