<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2019 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

// [ 应用入口文件 ]

// 检测PHP环境
if (version_compare(PHP_VERSION, '7.2.5', '<')) {
    die('require PHP > 7.2.5 !');
}

// 定义应用目录
define('APP_PATH', __DIR__ . '/../app/');

// 定义根目录
define('ROOT_PATH', __DIR__ . '/../');

// 加载Composer自动加载文件
require __DIR__ . '/../vendor/autoload.php';

// 执行HTTP应用并响应
try {
    $http = (new think\App())->http;
    $response = $http->run();
    $response->send();
    $http->end($response);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}