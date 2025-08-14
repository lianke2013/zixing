<?php

namespace app\admin\middleware;

use think\facade\Session;
use think\facade\Request;
use think\facade\Log;

class Auth
{
    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        // 记录请求信息用于调试
        Log::info('Auth middleware processing', [
            'url' => $request->url(),
            'pathinfo' => $request->pathinfo(),
            'controller' => $request->controller(),
            'action' => $request->action(),
            'session_admin_id' => Session::get('admin_id'),
            'session_all' => Session::all()
        ]);

        // 如果访问的是登录相关页面，直接放行
        if (strtolower($request->controller()) === 'login') {
            Log::info('Accessing login controller, skip auth check');
            return $next($request);
        }

        // 验证是否已登录
        if (!Session::has('admin_id')) {
            Log::info('User not logged in, redirecting to login page');
            return redirect('/admin/login/index');
        }

        Log::info('User authenticated, proceeding to next middleware');
        return $next($request);
    }
}