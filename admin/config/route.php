<?php
// +----------------------------------------------------------------------
// | 路由设置
// +----------------------------------------------------------------------

return [
    // pathinfo分隔符
    'pathinfo_depr'        => '/',
    // URL伪静态后缀
    'url_html_suffix'      => 'html',
    // URL普通方式参数 用于自动生成
    'url_common_param'     => true,
    // 是否开启路由延迟解析
    'url_lazy_route'       => false,
    // 是否强制使用路由
    'url_route_must'       => false,
    // 合并路由规则
    'route_rule_merge'     => false,
    // 路由是否完全匹配
    'route_complete_match' => false,
    // 访问控制器层名称
    'controller_layer'     => 'controller',
    // 空控制器名
    'empty_controller'     => 'Error',
    // 是否使用控制器后缀
    'controller_suffix'    => false,
    // 默认的路由变量规则
    'default_route_pattern' => '[\w\.]+',
    // 是否开启请求缓存 true自动缓存 支持设置请求缓存规则
    'request_cache_key'    => false,
    // 请求缓存有效期
    'request_cache_expire' => null,
    // 全局请求缓存排除规则
    'request_cache_except' => [],
    // 默认控制器名
    'default_controller'   => 'Index',
    // 默认操作名
    'default_action'       => 'index',
    // 操作方法后缀
    'action_suffix'        => '',
    // 非法操作名跳转地址
    'illegal_action_jump'  => '',
    // 非法控制器名跳转地址
    'illegal_controller_jump' => '',
    // 是否开启路由缓存
    'route_cache'          => false,
    // 路由缓存KEY规则
    'route_cache_key'      => '',
    // 路由缓存有效期
    'route_cache_expire'   => 0,
    // 路由缓存前缀
    'route_cache_prefix'   => '',
    // 是否开启路由解析缓存
    'route_parse_cache'    => false,
    // 路由解析缓存KEY规则
    'route_parse_cache_key' => '',
    // 路由解析缓存有效期
    'route_parse_cache_expire' => 0,
    // 路由解析缓存前缀
    'route_parse_cache_prefix' => '',
];