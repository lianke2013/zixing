// 公共JS文件

layui.define(['layer', 'form'], function(exports){
    var $ = layui.$;
    var layer = layui.layer;
    var form = layui.form;
    
    // 全局配置
    try {
        if ($ && $.ajaxSetup) {
            $.ajaxSetup({
                dataType: 'json',
                error: function(xhr, status, error) {
                    if (layer && layer.msg) {
                        layer.msg('请求失败: ' + error, {icon: 2});
                    } else {
                        alert('请求失败: ' + error);
                    }
                }
            });
        }
    } catch(e) {
        console.log('Ajax setup error:', e);
    }
    
    // 删除确认
    try {
        $(document).on('click', '.btn-delete', function() {
            var url = $(this).data('url');
            var title = $(this).data('title') || '确定要删除吗？';
            
            if (layer && layer.confirm) {
                layer.confirm(title, {icon: 3, title: '提示'}, function(index){
                    // 发送删除请求
                    $.post(url, function(res){
                        if(res.code === 0){
                            if (layer && layer.msg) {
                                layer.msg(res.msg, {icon: 1}, function(){
                                    location.reload();
                                });
                            } else {
                                alert(res.msg);
                                location.reload();
                            }
                        } else {
                            if (layer && layer.msg) {
                                layer.msg(res.msg, {icon: 2});
                            } else {
                                alert(res.msg);
                            }
                        }
                    });
                });
            } else {
                if (confirm(title)) {
                    // 简化版确认逻辑
                    alert('简化版确认逻辑，实际项目中应实现完整功能');
                }
            }
        });
    } catch(e) {
        console.log('Delete button event error:', e);
    }
    
    // 状态切换
    try {
        $(document).on('click', '.btn-status', function() {
            var url = $(this).data('url');
            var status = $(this).data('status');
            var text = status == 1 ? '启用' : '禁用';
            
            if (layer && layer.confirm) {
                layer.confirm('确定要' + text + '吗？', {icon: 3, title: '提示'}, function(index){
                    $.post(url, {status: status}, function(res){
                        if(res.code === 0){
                            if (layer && layer.msg) {
                                layer.msg(res.msg, {icon: 1}, function(){
                                    location.reload();
                                });
                            } else {
                                alert(res.msg);
                                location.reload();
                            }
                        } else {
                            if (layer && layer.msg) {
                                layer.msg(res.msg, {icon: 2});
                            } else {
                                alert(res.msg);
                            }
                        }
                    });
                });
            } else {
                if (confirm('确定要' + text + '吗？')) {
                    // 简化版确认逻辑
                    alert('简化版确认逻辑，实际项目中应实现完整功能');
                }
            }
        });
    } catch(e) {
        console.log('Status button event error:', e);
    }
    
    // 导出功能
    try {
        $(document).on('click', '.btn-export', function() {
            var url = $(this).data('url');
            if (layer && layer.msg) {
                layer.msg('正在导出，请稍候...', {icon: 16, time: 0, shade: 0.3});
            } else {
                alert('正在导出，请稍候...');
            }
            window.location.href = url;
        });
    } catch(e) {
        console.log('Export button event error:', e);
    }
    
    // 搜索功能
    try {
        $(document).on('click', '.btn-search', function() {
            var url = $(this).data('url') || window.location.href;
            var params = [];
            
            $('.search-form input, .search-form select').each(function(){
                var name = $(this).attr('name');
                var value = $(this).val();
                if(name && value){
                    params.push(name + '=' + encodeURIComponent(value));
                }
            });
            
            if(params.length > 0){
                url += (url.indexOf('?') > -1 ? '&' : '?') + params.join('&');
            }
            
            window.location.href = url;
        });
    } catch(e) {
        console.log('Search button event error:', e);
    }
    
    // 重置搜索
    try {
        $(document).on('click', '.btn-reset', function() {
            $('.search-form input, .search-form select').each(function(){
                var type = this.tagName.toLowerCase();
                if(type === 'input'){
                    $(this).val('');
                } else if(type === 'select'){
                    $(this).prop('selectedIndex', 0);
                }
            });
        });
    } catch(e) {
        console.log('Reset button event error:', e);
    }
    
    exports('common', {});
});