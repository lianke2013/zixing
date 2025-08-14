Page({
  data: {
    activityId: null,
    activity: null,
    checkInRecords: [],
    showRecords: false
  },

  onLoad: function (options) {
    const activityId = options.id;
    this.setData({
      activityId: activityId
    });
    
    this.loadActivityDetail(activityId);
  },

  // 加载活动详情
  loadActivityDetail: function (activityId) {
    // 实际开发中应该调用API获取数据
    // 这里使用模拟数据
    let activity = null;
    let checkInRecords = [];
    
    if (activityId == 1) {
      activity = {
        id: 1,
        image: '/images/activity1.jpg',
        name: '2023北京马拉松',
        time: '2023-10-15',
        registrationTime: '2023-08-01 ~ 2023-09-30',
        group: '全程马拉松',
        status: '报名成功',
        statusColor: '#00bfff',
        description: '北京马拉松是中国最具影响力的马拉松赛事之一，被誉为"国马"。赛事从天安门广场出发，途经长安街、西单、金融街、西直门、中关村等北京标志性地段，最终抵达奥林匹克森林公园。'
      };
      // 未开始的赛事没有打卡记录
      checkInRecords = [];
    } else if (activityId == 2) {
      activity = {
        id: 2,
        image: '/images/activity2.jpg',
        name: '上海半程马拉松',
        time: '2023-11-20',
        registrationTime: '2023-09-01 ~ 2023-11-10',
        group: '半程马拉松',
        status: '已完成',
        statusColor: '#52c41a',
        description: '上海半程马拉松是上海市一年一度的大型路跑赛事，赛道途经上海市区多个标志性建筑，包括外滩、人民广场等。'
      };
      // 已完成的赛事有打卡记录
      checkInRecords = [
        {
          type: '开始签到',
          time: '2023.11.20 08:00:15',
          location: '上海市人民广场'
        },
        {
          type: '中途打卡',
          time: '2023.11.20 09:15:32',
          location: '外滩'
        },
        {
          type: '结束打卡',
          time: '2023.11.20 10:30:45',
          location: '世纪公园'
        }
      ];
    } else if (activityId == 3) {
      activity = {
        id: 3,
        image: '/images/activity3.jpg',
        name: '广州城市定向赛',
        time: '2023-09-10',
        registrationTime: '2023-07-01 ~ 2023-08-30',
        group: '团队组',
        status: '未参赛',
        statusColor: '#999999',
        description: '广州城市定向赛是一项结合了体育与城市探索的活动，参赛者需要在规定时间内，按照地图指引，到达城市中的各个检查点。'
      };
      // 未参赛的赛事没有打卡记录
      checkInRecords = [];
    }

    this.setData({
      activity: activity,
      checkInRecords: checkInRecords,
      showRecords: checkInRecords.length > 0
    });
  },

  // 切换打卡记录显示状态
  toggleRecords: function () {
    this.setData({
      showRecords: !this.data.showRecords
    });
  }
});