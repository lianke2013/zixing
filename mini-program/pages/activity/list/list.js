Page({
  data: {
    searchText: '',
    activities: [],
    filteredActivities: []
  },

  onLoad: function () {
    this.loadActivities()
  },

  // 模拟加载赛事数据
  loadActivities: function () {
    // 实际开发中这里应该调用后端API获取数据
    const activities = [
      {
        id: 1,
        image: '/images/activity1.jpg',
        name: '2023北京马拉松',
        time: '2023-10-15',
        registrationTime: '2023-08-01 ~ 2023-09-30',
        minFee: 200,
        status: '进行中'
      },
      {
        id: 2,
        image: '/images/activity2.jpg',
        name: '上海半程马拉松',
        time: '2023-11-20',
        registrationTime: '2023-09-01 ~ 2023-11-10',
        minFee: 150,
        status: '进行中'
      },
      {
        id: 3,
        image: '/images/activity3.jpg',
        name: '广州城市定向赛',
        time: '2023-09-10',
        registrationTime: '2023-07-01 ~ 2023-08-30',
        minFee: 100,
        status: '已结束'
      }
    ]

    this.setData({
      activities: activities,
      filteredActivities: activities
    })
  },

  // 搜索框输入事件
  onSearchInput: function (e) {
    const value = e.detail.value
    this.setData({
      searchText: value
    })
    this.filterActivities(value)
  },

  // 清除搜索文本
  clearSearchText: function () {
    this.setData({
      searchText: '',
      filteredActivities: this.data.activities
    })
  },

  // 过滤赛事列表
  filterActivities: function (keyword) {
    if (!keyword) {
      this.setData({
        filteredActivities: this.data.activities
      })
      return
    }

    const filtered = this.data.activities.filter(activity => 
      activity.name.includes(keyword)
    )

    this.setData({
      filteredActivities: filtered
    })
  },

  // 跳转到赛事详情页
  navigateToDetail: function (e) {
    const id = e.currentTarget.dataset.id
    const status = e.currentTarget.dataset.status
    
    if (status === '已结束') {
      wx.showToast({
        title: '该赛事已结束',
        icon: 'none'
      })
      return
    }
    
    wx.navigateTo({
      url: '/pages/activity/detail/detail?id=' + id
    })
  }
})