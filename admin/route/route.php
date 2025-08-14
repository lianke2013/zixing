<?php
use think\facade\Route;

// 默认路由到admin应用
Route::get('/', function () {
    return redirect('/admin');
});

// 验证码路由
Route::get('captcha/[:id]', '\\think\\captcha\\CaptchaController@index');

// admin应用路由
Route::group('admin', function () {
    Route::get('/', 'Index/index');
    Route::get('/index', 'Index/index');
    Route::get('/console', 'Index/console');
    Route::get('/userinfo', 'Index/userinfo');
    
    // 登录相关路由
    Route::get('/login', 'Login/index');
    Route::post('/login', 'Login/login');
    Route::get('/logout', 'Login/logout');
});