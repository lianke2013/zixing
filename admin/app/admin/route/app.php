<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2019 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

use think\facade\Route;

// 后台默认路由
Route::get('/', 'Index/index');

// 登录路由
Route::get('/login', 'Login/index');
Route::post('/login', 'Login/login');
Route::get('/logout', 'Login/logout');

// 首页相关路由
Route::get('/index', 'admin/index/index');
Route::get('/console', 'admin/index/console');
Route::get('/userinfo', 'admin/index/userinfo');

return [];