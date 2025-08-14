Page({
  data: {
    status: 'success' // 或 'fail'
  },
  handleBack() {
    wx.navigateBack()
  }
})