Page({
  data: {
    participatedActivities: []
  },

  onLoad: function () {
    this.loadParticipatedActivities();
  },

  onShow: function () {
    // 页面显示时刷新数据
    this.loadParticipatedActivities();
  },

  // 加载参与的活动
  loadParticipatedActivities: function () {
    // 实际开发中应该调用API获取数据
    // 这里使用模拟数据
    const activities = [
      {
        id: 1,
        image: '/images/activity1.jpg',
        name: '2023北京马拉松',
        time: '2023-10-15',
        registrationTime: '2023-08-01 ~ 2023-09-30',
        group: '全程马拉松',
        status: '报名成功',
        statusColor: '#00bfff'
      },
      {
        id: 2,
        image: '/images/activity2.jpg',
        name: '上海半程马拉松',
        time: '2023-11-20',
        registrationTime: '2023-09-01 ~ 2023-11-10',
        group: '半程马拉松',
        status: '已完成',
        statusColor: '#52c41a'
      },
      {
        id: 3,
        image: '/images/activity3.jpg',
        name: '广州城市定向赛',
        time: '2023-09-10',
        registrationTime: '2023-07-01 ~ 2023-08-30',
        group: '团队组',
        status: '未参赛',
        statusColor: '#999999'
      }
    ];

    this.setData({
      participatedActivities: activities
    });
  },

  // 跳转到活动详情
  navigateToDetail: function (e) {
    const id = e.currentTarget.dataset.id;
    wx.navigateTo({
      url: `/pages/profile/myParticipated/detail/detail?id=${id}`
    });
  }
});