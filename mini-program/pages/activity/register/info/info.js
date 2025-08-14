Page({
  data: {
    activityId: null,
    groupId: null,
    activity: null,
    group: null,
    participantCount: 1,
    participants: [],
    totalFee: 0,
    showNotice: false
  },

  onLoad: function (options) {
    const activityId = options.activityId;
    const groupId = options.groupId;
    
    this.setData({
      activityId: activityId,
      groupId: groupId
    });
    
    this.loadActivityAndGroupInfo(activityId, groupId);
  },

  // 加载活动和组别信息
  loadActivityAndGroupInfo: function (activityId, groupId) {
    // 实际开发中应该调用API获取数据
    // 这里使用模拟数据
    const activity = {
      id: activityId,
      name: '2023北京马拉松',
      notice: '1. 报名成功后不可退款\n2. 请确保个人信息真实有效\n3. 赛事当天需携带身份证原件\n4. 未成年人需监护人陪同参赛'
    };
    
    const group = {
      id: groupId,
      name: '全程马拉松',
      fee: 200
    };
    
    this.setData({
      activity: activity,
      group: group,
      totalFee: group.fee
    });
  },

  // 显示报名须知
  showNotice: function () {
    this.setData({
      showNotice: true
    });
  },

  // 隐藏报名须知
  hideNotice: function () {
    this.setData({
      showNotice: false
    });
  },

  // 增加报名人数
  increaseCount: function () {
    if (this.data.participantCount >= 50) {
      wx.showToast({
        title: '最多可报名50人',
        icon: 'none'
      });
      return;
    }
    
    const newCount = this.data.participantCount + 1;
    const newTotalFee = this.data.group.fee * newCount;
    
    this.setData({
      participantCount: newCount,
      totalFee: newTotalFee
    });
  },

  // 减少报名人数
  decreaseCount: function () {
    if (this.data.participantCount <= 1) {
      return;
    }
    
    const newCount = this.data.participantCount - 1;
    const newTotalFee = this.data.group.fee * newCount;
    
    // 如果减少人数，自动移除最后一个报名人
    if (this.data.participants.length > newCount) {
      const newParticipants = this.data.participants.slice(0, newCount);
      this.setData({
        participants: newParticipants
      });
    }
    
    this.setData({
      participantCount: newCount,
      totalFee: newTotalFee
    });
  },

  // 添加报名人
  addParticipant: function () {
    wx.navigateTo({
      url: `/pages/activity/register/participant/participant?count=${this.data.participantCount}&selected=${this.data.participants.length}`
    });
  },

  // 删除报名人
  deleteParticipant: function (e) {
    const index = e.currentTarget.dataset.index;
    const participants = this.data.participants;
    participants.splice(index, 1);
    
    this.setData({
      participants: participants
    });
  },

  // 返回上一页
  goBack: function () {
    wx.showModal({
      title: '提示',
      content: '返回将清空已填写的报名信息，确定返回吗？',
      success: (res) => {
        if (res.confirm) {
          wx.navigateBack();
        }
      }
    });
  },

  // 提交报名
  submitRegistration: function () {
    if (this.data.participants.length < this.data.participantCount) {
      wx.showToast({
        title: `请添加${this.data.participantCount}名报名人`,
        icon: 'none'
      });
      return;
    }
    
    // 调用支付接口
    wx.showLoading({
      title: '正在发起支付',
    });
    
    // 模拟支付过程
    setTimeout(() => {
      wx.hideLoading();
      
      // 模拟调用微信支付
      wx.showModal({
        title: '微信支付',
        content: `支付金额：¥${this.data.totalFee}`,
        cancelText: '取消',
        confirmText: '确认支付',
        success: (res) => {
          if (res.confirm) {
            // 支付成功
            wx.redirectTo({
              url: `/pages/activity/register/result/result?status=success`
            });
          } else {
            // 支付失败
            wx.redirectTo({
              url: `/pages/activity/register/result/result?status=fail`
            });
          }
        }
      });
    }, 1000);
  },

  // 页面返回时接收选择的报名人
  onShow: function () {
    const pages = getCurrentPages();
    const currentPage = pages[pages.length - 1];
    
    if (currentPage.data.selectedParticipants) {
      this.setData({
        participants: currentPage.data.selectedParticipants
      });
      // 清除数据，避免重复设置
      currentPage.data.selectedParticipants = null;
    }
  }
});