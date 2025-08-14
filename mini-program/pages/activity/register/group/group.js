Page({
  data: {
    activityId: null,
    activityName: '',
    groups: []
  },

  onLoad: function (options) {
    // 获取活动ID
    const activityId = options.id || 1;
    this.setData({
      activityId: activityId
    });
    
    // 加载活动信息和组别
    this.loadActivityGroups(activityId);
  },

  // 加载活动组别信息
  loadActivityGroups: function (activityId) {
    // 实际开发中应该调用API获取数据
    // 这里使用模拟数据
    const activityName = '2023北京马拉松';
    const groups = [
      {
        id: 1,
        name: '全程马拉松',
        distance: '42.195公里',
        condition: '无',
        limit: 3000,
        registered: 2850,
        fee: 200,
        isFull: false
      },
      {
        id: 2,
        name: '半程马拉松',
        distance: '21.0975公里',
        condition: '无',
        limit: 5000,
        registered: 4820,
        fee: 150,
        isFull: false
      },
      {
        id: 3,
        name: '欢乐跑',
        distance: '5公里',
        condition: '无',
        limit: 10000,
        registered: 10000,
        fee: 80,
        isFull: true
      }
    ];

    this.setData({
      activityName: activityName,
      groups: groups
    });
  },

  // 选择组别
  selectGroup: function (e) {
    const groupId = e.currentTarget.dataset.id;
    const isFull = e.currentTarget.dataset.full;
    
    if (isFull) {
      wx.showToast({
        title: '该组别人数已满',
        icon: 'none'
      });
      return;
    }
    
    // 跳转到填写报名信息页面
    wx.navigateTo({
      url: `/pages/activity/register/info/info?activityId=${this.data.activityId}&groupId=${groupId}`
    });
  }
});