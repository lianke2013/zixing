Page({
  data: {
    activity: {
      id: 1,
      images: [
        '/images/activity1.jpg',
        '/images/activity2.jpg',
        '/images/activity3.jpg'
      ],
      name: '2023北京马拉松',
      status: '报名进行中',
      organizer: '北京市体育局',
      meetingPoint: '天安门广场',
      time: '2023-10-15 08:00',
      registrationTime: '2023-08-01 00:00 ~ 2023-09-30 23:59',
      description: '北京马拉松是中国最具影响力的马拉松赛事之一，被誉为"国马"。赛事从天安门广场出发，途经长安街、西单、金融街、西直门、中关村等北京标志性地段，最终抵达奥林匹克森林公园。'
    },
    groups: [
      {
        id: 1,
        name: '全程马拉松',
        distance: '42.195公里',
        condition: '无',
        limit: 3000,
        registered: 2850,
        fee: 200
      },
      {
        id: 2,
        name: '半程马拉松',
        distance: '21.0975公里',
        condition: '无',
        limit: 5000,
        registered: 4820,
        fee: 150
      },
      {
        id: 3,
        name: '欢乐跑',
        distance: '5公里',
        condition: '无',
        limit: 10000,
        registered: 9200,
        fee: 80
      }
    ],
    detailImages: [
      '/images/detail1.jpg',
      '/images/detail2.jpg',
      '/images/detail3.jpg'
    ],
    currentImageIndex: 0,
    showContactModal: false,
    organizerPhone: '138****8888'
  },

  onLoad: function (options) {
    // 实际开发中通过options.id获取赛事详情
    console.log('赛事ID:', options.id)
  },

  // 图片轮播改变事件
  onImageChange: function (e) {
    this.setData({
      currentImageIndex: e.detail.current
    })
  },

  // 显示联系主办方弹窗
  showContactModal: function () {
    this.setData({
      showContactModal: true
    })
  },

  // 隐藏联系主办方弹窗
  hideContactModal: function () {
    this.setData({
      showContactModal: false
    })
  },

  // 点击立即报名
  registerNow: function () {
    wx.navigateTo({
      url: '/pages/activity/register/group/group'
    })
  },

  // 导航功能
  navigate: function () {
    wx.showToast({
      title: '导航功能开发中',
      icon: 'none'
    })
  },

  // 分享功能
  onShareAppMessage: function () {
    return {
      title: this.data.activity.name,
      path: '/pages/activity/detail/detail?id=' + this.data.activity.id
    }
  }
})