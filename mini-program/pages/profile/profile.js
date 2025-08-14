Page({
  data: {
    hasLogin: false,
    userInfo: {
      avatar: '/images/default_avatar.png',
      nickname: '未登录'
    },
    menuItems: [
      {
        id: 'published',
        title: '我发布的',
        icon: '/images/icon_published.png',
        url: '/pages/profile/myPublished/myPublished'
      },
      {
        id: 'participated',
        title: '我参与的',
        icon: '/images/icon_participated.png',
        url: '/pages/profile/myParticipated/myParticipated'
      },
      {
        id: 'orders',
        title: '我的订单',
        icon: '/images/icon_orders.png',
        url: '/pages/profile/myOrders/myOrders'
      },
      {
        id: 'certificates',
        title: '我的证书',
        icon: '/images/icon_certificates.png',
        url: '/pages/profile/myCertificates/myCertificates'
      },
      {
        id: 'contact',
        title: '联系平台',
        icon: '/images/icon_contact.png',
        url: ''
      },
      {
        id: 'protocol',
        title: '用户协议',
        icon: '/images/icon_protocol.png',
        url: ''
      },
      {
        id: 'settings',
        title: '设置',
        icon: '/images/icon_settings.png',
        url: '/pages/profile/settings/settings'
      }
    ]
  },

  onLoad: function () {
    // 检查登录状态
    const app = getApp()
    this.setData({
      hasLogin: app.globalData.hasLogin
    })
    
    if (app.globalData.hasLogin) {
      this.setData({
        userInfo: {
          avatar: '/images/avatar.jpg',
          nickname: '张三'
        }
      })
    }
  },

  // 跳转到登录页
  goToLogin: function () {
    wx.navigateTo({
      url: '/pages/login/login'
    })
  },

  // 退出登录
  logout: function () {
    wx.showModal({
      title: '提示',
      content: '确定要退出登录吗？',
      success: (res) => {
        if (res.confirm) {
          const app = getApp()
          app.globalData.hasLogin = false
          this.setData({
            hasLogin: false,
            userInfo: {
              avatar: '/images/default_avatar.png',
              nickname: '未登录'
            }
          })
          wx.showToast({
            title: '已退出登录',
            icon: 'none'
          })
        }
      }
    })
  },

  // 菜单项点击
  onMenuItemTap: function (e) {
    const id = e.currentTarget.dataset.id
    const url = e.currentTarget.dataset.url
    
    // 检查是否需要登录
    if (!this.data.hasLogin && id !== 'settings') {
      wx.showModal({
        title: '提示',
        content: '该功能需要登录后使用',
        confirmText: '去登录',
        success: (res) => {
          if (res.confirm) {
            wx.navigateTo({
              url: '/pages/login/login'
            })
          }
        }
      })
      return
    }
    
    // 特殊处理联系平台和用户协议
    switch (id) {
      case 'contact':
        this.showContactModal()
        break
      case 'protocol':
        wx.navigateTo({
          url: '/pages/profile/protocol/protocol'
        })
        break
      default:
        if (url) {
          wx.navigateTo({
            url: url
          })
        }
    }
  },

  // 显示联系平台弹窗
  showContactModal: function () {
    wx.showModal({
      title: '联系平台',
      content: '联系电话：400-888-8888',
      confirmText: '拨打',
      success: (res) => {
        if (res.confirm) {
          wx.makePhoneCall({
            phoneNumber: '400-888-8888'
          })
        }
      }
    })
  }
})