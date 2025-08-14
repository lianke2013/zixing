<?php /*a:2:{s:52:"D:\0729\zixing\admin\app\admin\view\login\index.html";i:1755163031;s:52:"D:\0729\zixing\admin\app\admin\view\layout\base.html";i:1755162352;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>赛事管理平台</title>
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="/static/admin/lib/layui/css/layui.css" media="all">
    <link rel="stylesheet" href="/static/admin/css/style.css" media="all">
    
</head>
<body>
    
<div class="login-container">
    <div class="login-form">
        <h1 class="login-title">赛事管理平台</h1>
        <form class="layui-form">
            <div class="login-item">
                <label>用户名</label>
                <input type="text" name="username" placeholder="请输入用户名" lay-verify="required" class="layui-input" autocomplete="username">
            </div>
            <div class="login-item">
                <label>密码</label>
                <input type="password" name="password" placeholder="请输入密码" lay-verify="required" class="layui-input" autocomplete="current-password">
            </div>
            <div class="login-item">
                <label>验证码</label>
                <div class="verify-code">
                    <input type="text" name="verify" placeholder="请输入验证码" lay-verify="required" class="layui-input">
                    <img id="captcha" src="/captcha" alt="验证码" onclick="this.src='/captcha?t='+Math.random();">
                </div>
            </div>
            <div class="login-item">
                <button type="button" class="login-btn" lay-submit lay-filter="login">登录</button>
            </div>
        </form>
    </div>
</div>

    
    <script src="/static/admin/lib/layui/js/layui.js"></script>
    <script src="/static/admin/js/common.js"></script>
    
<script>
layui.use(['form'], function(){
    var form = layui.form;
    
    //监听提交
    form.on('submit(login)', function(data){
        // 发送登录请求
        fetch('/admin/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data.field)
        })
        .then(response => response.json())
        .then(result => {
            if (result.code === 0) {
                // 登录成功
                layui.layer.msg('登录成功', {icon: 1}, function(){
                    window.location.href = '/admin/index';
                });
            } else {
                // 登录失败
                layui.layer.msg(result.msg, {icon: 2});
                // 刷新验证码
                document.getElementById('captcha').src = '/captcha?t=' + Math.random();
            }
        })
        .catch(error => {
            layui.layer.msg('登录请求失败', {icon: 2});
            console.error('Error:', error);
        });
        
        return false; //阻止表单跳转
    });
});
</script>

</body>
</html>