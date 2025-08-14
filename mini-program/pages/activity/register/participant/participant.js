Page({
  data: {
    requiredCount: 1,
    selectedCount: 0,
    participants: [],
    selectedParticipants: [],
    showAddForm: false,
    newParticipant: {
      name: '',
      gender: 'male',
      phone: '',
      idCard: '',
      emergencyContact: '',
      emergencyPhone: ''
    },
    errors: {}
  },

  onLoad: function (options) {
    const requiredCount = parseInt(options.count) || 1;
    const selectedCount = parseInt(options.selected) || 0;
    
    this.setData({
      requiredCount: requiredCount,
      selectedCount: selectedCount
    });
    
    this.loadParticipants();
  },

  // 加载已保存的报名人
  loadParticipants: function () {
    // 实际开发中应该从本地存储或API获取数据
    // 这里使用模拟数据
    const participants = [
      {
        id: 1,
        name: '张三',
        gender: 'male',
        phone: '13800138000',
        idCard: '110101199001011234',
        emergencyContact: '李四',
        emergencyPhone: '13900139000'
      },
      {
        id: 2,
        name: '王五',
        gender: 'male',
        phone: '13800138001',
        idCard: '110101199101011235',
        emergencyContact: '赵六',
        emergencyPhone: '13900139001'
      },
      {
        id: 3,
        name: '李梅',
        gender: 'female',
        phone: '13800138002',
        idCard: '110101199201011236',
        emergencyContact: '王芳',
        emergencyPhone: '13900139002'
      }
    ];
    
    this.setData({
      participants: participants
    });
  },

  // 显示添加表单
  showAddForm: function () {
    this.setData({
      showAddForm: true,
      newParticipant: {
        name: '',
        gender: 'male',
        phone: '',
        idCard: '',
        emergencyContact: '',
        emergencyPhone: ''
      },
      errors: {}
    });
  },

  // 隐藏添加表单
  hideAddForm: function () {
    this.setData({
      showAddForm: false
    });
  },

  // 表单输入事件
  onInput: function (e) {
    const field = e.currentTarget.dataset.field;
    const value = e.detail.value;
    
    this.setData({
      [`newParticipant.${field}`]: value,
      [`errors.${field}`]: ''
    });
  },

  // 性别选择
  onGenderChange: function (e) {
    this.setData({
      'newParticipant.gender': e.detail.value
    });
  },

  // 验证表单
  validateForm: function () {
    const participant = this.data.newParticipant;
    const errors = {};
    let isValid = true;
    
    // 验证姓名
    if (!participant.name.trim()) {
      errors.name = '请输入姓名';
      isValid = false;
    }
    
    // 验证手机号
    const phoneRegex = /^1[3-9]\d{9}$/;
    if (!participant.phone.trim()) {
      errors.phone = '请输入手机号';
      isValid = false;
    } else if (!phoneRegex.test(participant.phone)) {
      errors.phone = '请输入正确的手机号';
      isValid = false;
    }
    
    // 验证身份证号
    const idCardRegex = /^\d{17}[\dXx]$/;
    if (!participant.idCard.trim()) {
      errors.idCard = '请输入身份证号';
      isValid = false;
    } else if (!idCardRegex.test(participant.idCard)) {
      errors.idCard = '请输入正确的身份证号';
      isValid = false;
    }
    
    // 验证紧急联系人
    if (!participant.emergencyContact.trim()) {
      errors.emergencyContact = '请输入紧急联系人';
      isValid = false;
    }
    
    // 验证紧急联系人电话
    if (!participant.emergencyPhone.trim()) {
      errors.emergencyPhone = '请输入紧急联系人电话';
      isValid = false;
    } else if (!phoneRegex.test(participant.emergencyPhone)) {
      errors.emergencyPhone = '请输入正确的手机号';
      isValid = false;
    }
    
    this.setData({
      errors: errors
    });
    
    return isValid;
  },

  // 保存新报名人
  saveParticipant: function () {
    if (!this.validateForm()) {
      return;
    }
    
    const newParticipant = this.data.newParticipant;
    newParticipant.id = Date.now(); // 生成临时ID
    
    const participants = this.data.participants;
    participants.unshift(newParticipant);
    
    this.setData({
      participants: participants,
      showAddForm: false
    });
    
    wx.showToast({
      title: '添加成功',
      icon: 'success'
    });
  },

  // 选择报名人
  selectParticipant: function (e) {
    const id = e.currentTarget.dataset.id;
    const participants = this.data.participants;
    const selectedParticipants = this.data.selectedParticipants;
    
    // 查找选中的报名人
    const participant = participants.find(p => p.id === id);
    if (!participant) return;
    
    // 检查是否已选择
    const index = selectedParticipants.findIndex(p => p.id === id);
    
    if (index > -1) {
      // 已选择，取消选择
      selectedParticipants.splice(index, 1);
    } else {
      // 未选择，添加到选择列表
      if (selectedParticipants.length >= this.data.requiredCount) {
        wx.showToast({
          title: `最多选择${this.data.requiredCount}人`,
          icon: 'none'
        });
        return;
      }
      selectedParticipants.push(participant);
    }
    
    this.setData({
      selectedParticipants: selectedParticipants
    });
  },

  // 确认选择
  confirmSelection: function () {
    if (this.data.selectedParticipants.length !== this.data.requiredCount) {
      wx.showToast({
        title: `请选择${this.data.requiredCount}人`,
        icon: 'none'
      });
      return;
    }
    
    // 将选择结果传回上一页
    const pages = getCurrentPages();
    const prevPage = pages[pages.length - 2];
    
    prevPage.setData({
      selectedParticipants: this.data.selectedParticipants
    });
    
    wx.navigateBack();
  }
});