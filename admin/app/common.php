<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 流年 <liu21st@gmail.com>
// +----------------------------------------------------------------------

// 应用公共文件

/**
 * layui 数据表格返回数据格式
 * @param int $code
 * @param string $msg
 * @param int $count
 * @param array $data
 * @return \think\response\Json
 */
function layui_table_result($code = 0, $msg = '', $count = 0, $data = []) {
    return json([
        'code'  => $code,
        'msg'   => $msg,
        'count' => $count,
        'data'  => $data,
    ]);
}

/**
 * 通用返回结果
 * @param int $code
 * @param string $msg
 * @param array $data
 * @return \think\response\Json
 */
function result($code = 0, $msg = '', $data = []) {
    return json([
        'code' => $code,
        'msg'  => $msg,
        'data' => $data,
    ]);
}

/**
 * 生成密码
 * @param $password
 * @param string $salt
 * @return string
 */
function create_password($password, $salt = '') {
    return md5(md5($password) . $salt);
}

/**
 * 获取客户端IP地址
 * @param int $type 返回类型 0 返回IP地址 1 返回IPV4地址数字
 * @param bool $adv 是否进行高级模式获取（有可能被伪装）
 * @return mixed
 */
function get_client_ip($type = 0, $adv = false) {
    $type      = $type ? 1 : 0;
    static $ip = null;
    if (null !== $ip) {
        return $ip[$type];
    }

    if ($adv) {
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $arr = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $pos = array_search('unknown', $arr);
            if (false !== $pos) {
                unset($arr[$pos]);
            }
            $ip = trim(current($arr));
        } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    // IP地址合法验证
    $long = sprintf("%u", ip2long($ip));
    $ip   = $long ? [$ip, $long] : ['0.0.0.0', 0];
    return $ip[$type];
}

/**
 * 记录调试日志
 * @param string $message
 * @param array $context
 * @return void
 */
function debug_log($message, $context = []) {
    if (config('app.app_debug')) {
        \think\facade\Log::debug($message, $context);
    }
}