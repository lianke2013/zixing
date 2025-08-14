<?php

namespace app\admin\controller;

use app\BaseController;
use think\facade\View;
use think\facade\Session;
use think\facade\Request;
use think\facade\Log;
use app\admin\model\Admin;

class Login extends BaseController
{
    /**
     * 登录页面
     * @return string|\think\response\Redirect
     */
    public function index()
    {
        Log::info('Login page accessed', [
            'session_admin_id' => Session::get('admin_id'),
            'session_all' => Session::all(),
            'request_url' => Request::url(),
            'request_pathinfo' => Request::pathinfo()
        ]);
        
        // 如果已登录，直接跳转到后台首页
        if (Session::has('admin_id')) {
            Log::info('User already logged in, redirecting to admin index');
            return redirect('/admin/index/index');
        }
        
        Log::info('Displaying login page');
        return View::fetch('login/index');
    }

    /**
     * 处理登录请求
     * @return \think\response\Json
     */
    public function login()
    {
        Log::info('Login request received', [
            'method' => Request::method(),
            'is_post' => Request::isPost(),
            'params' => Request::param()
        ]);
        
        if (!Request::isPost()) {
            Log::warning('Login request with wrong method', [
                'method' => Request::method()
            ]);
            return json(['code' => 1, 'msg' => '请求方式错误']);
        }

        // 处理JSON请求
        if (strpos(Request::header('content-type'), 'application/json') !== false) {
            $rawData = Request::raw();
            $data = json_decode($rawData, true);
            if (is_array($data)) {
                $username = isset($data['username']) ? $data['username'] : '';
                $password = isset($data['password']) ? $data['password'] : '';
                $verify = isset($data['verify']) ? $data['verify'] : '';
            } else {
                $username = Request::param('username');
                $password = Request::param('password');
                $verify = Request::param('verify');
            }
        } else {
            $username = Request::param('username');
            $password = Request::param('password');
            $verify = Request::param('verify');
        }

        // 使用 new 实例化模型，提高可读性和清晰度

        Log::info('Login attempt', [
            'username' => $username
        ]);

        // 验证码校验
        if (!captcha_check($verify)) {
            Log::warning('Captcha verification failed', [
                'verify' => $verify
            ]);
            return result(1, '验证码错误');
        }

        // 验证管理员账户
        $adminModel = new \app\admin\model\Admin();
        $result = $adminModel->checkLogin($username, $password);
        
        if ($result['code'] === 0) {
            Log::info('Login successful', [
                'admin_id' => $result['data']['id'],
                'admin_name' => $result['data']['nickname'] ?: $result['data']['username']
            ]);
            
            Session::set('admin_id', $result['data']['id']);
            Session::set('admin_name', $result['data']['nickname'] ?: $result['data']['username']);
            Session::set('admin_avatar', $result['data']['avatar'] ?: '/static/admin/images/avatar.png');
            return result(0, '登录成功');
        } else {
            Log::warning('Login failed', [
                'username' => $username,
                'reason' => $result['msg']
            ]);
            return result(1, $result['msg']);
        }
    }

    /**
     * 退出登录
     * @return \think\response\Redirect
     */
    public function logout()
    {
        Log::info('User logout', [
            'admin_id' => Session::get('admin_id')
        ]);
        
        Session::clear();
        return redirect('/admin/login/index');
    }
}