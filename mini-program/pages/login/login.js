Page({
  handleWechatLogin(e) {
    if (e.detail.code) {
      wx.login({
        success: (loginRes) => {
          wx.request({
            url: 'https://your-api-domain.com/login',
            method: 'POST',
            data: {
              code: loginRes.code,
              encryptedData: e.detail.encryptedData,
              iv: e.detail.iv
            },
            success(res) {
              if (res.data.success) {
                wx.setStorageSync('token', res.data.token)
                wx.setStorageSync('userInfo', res.data.userInfo)
                wx.navigateBack()
              }
            }
          })
        }
      })
    }
  }
})