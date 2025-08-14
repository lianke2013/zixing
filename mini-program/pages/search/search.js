Page({
  data: {
    keyword: '',
    results: []
  },
  handleInput(e) {
    this.setData({ keyword: e.detail.value })
  },
  handleSearch() {
    // 调用搜索API
  }
})