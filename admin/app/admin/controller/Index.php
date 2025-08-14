<?php

namespace app\admin\controller;

use app\BaseController;
use think\facade\View;
use think\facade\Session;
use think\facade\Request;
use think\facade\Log;

class Index extends BaseController
{
    /**
     * 后台首页
     * @return string|\think\response\Redirect
     */
    public function index()
    {
        // 记录详细信息用于调试
        Log::info('Admin index page accessed', [
            'session_admin_id' => Session::get('admin_id'),
            'session_all' => Session::all(),
            'request_url' => Request::url(),
            'request_pathinfo' => Request::pathinfo()
        ]);
        
        // 暂时移除登录检查以便调试
        // 检查用户是否已登录
        // if (!Session::has('admin_id')) {
        //     Log::info('User not logged in, redirecting to login page');
        //     return redirect('/admin/login/index');
        // }
        
        Log::info('Displaying admin index page', [
            'admin_id' => Session::get('admin_id')
        ]);
        
        return View::fetch('index/index');
    }

    /**
     * 控制台页面
     * @return string|\think\response\Redirect
     */
    public function console()
    {
        // 记录详细信息用于调试
        Log::info('Console page accessed', [
            'session_admin_id' => Session::get('admin_id'),
            'session_all' => Session::all()
        ]);
        
        // 暂时移除登录检查以便调试
        // 检查用户是否已登录
        // if (!Session::has('admin_id')) {
        //     Log::info('User not logged in, redirecting to login page');
        //     return redirect('/admin/login/index');
        // }
        
        Log::info('Displaying console page', [
            'admin_id' => Session::get('admin_id')
        ]);
        
        return View::fetch('index/console');
    }

    /**
     * 用户信息
     * @return string|\think\response\Redirect
     */
    public function userinfo()
    {
        // 记录详细信息用于调试
        Log::info('Userinfo page accessed', [
            'session_admin_id' => Session::get('admin_id'),
            'session_all' => Session::all()
        ]);
        
        // 暂时移除登录检查以便调试
        // 检查用户是否已登录
        // if (!Session::has('admin_id')) {
        //     Log::info('User not logged in, redirecting to login page');
        //     return redirect('/admin/login/index');
        // }
        
        Log::info('Displaying userinfo page', [
            'admin_id' => Session::get('admin_id')
        ]);
        
        return View::fetch('index/userinfo');
    }
}