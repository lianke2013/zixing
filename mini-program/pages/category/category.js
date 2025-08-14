Page({
  data: {
    categories: [
      { id: 1, name: '体育' },
      { id: 2, name: '文化' },
      { id: 3, name: '娱乐' }
    ]
  },
  handleCategoryTap(e) {
    const id = e.currentTarget.dataset.id
    // 跳转到对应分类的活动列表
  }
})