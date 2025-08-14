<?php

namespace app\admin\model;

use think\Model;

class Admin extends Model
{
    // 设置字段信息
    protected $schema = [
        'id'                => 'int',
        'username'          => 'string',
        'password'          => 'string',
        'nickname'          => 'string',
        'avatar'            => 'string',
        'email'             => 'string',
        'mobile'            => 'string',
        'status'            => 'int',
        'last_login_time'   => 'datetime',
        'last_login_ip'     => 'string',
        'create_time'       => 'datetime',
        'update_time'       => 'datetime',
    ];

    // 设置只读字段
    protected $readonly = ['create_time'];

    // 设置查询类型
    protected $type = [
        'last_login_time' => 'datetime',
        'create_time'     => 'datetime',
        'update_time'     => 'datetime',
    ];

    // 获取器 - 状态
    public function getStatusTextAttr($value, $data)
    {
        $status = [1 => '正常', 2 => '禁用'];
        return $status[$data['status']] ?? '未知';
    }

    /**
     * 验证管理员登录
     * @param string $username
     * @param string $password
     * @return array
     */
    public static function checkLogin($username, $password)
    {
        $admin = self::where('username', $username)->find();
        
        if (!$admin) {
            return ['code' => 1, 'msg' => '用户名不存在'];
        }
        
        if ($admin->status != 1) {
            return ['code' => 1, 'msg' => '账户已被禁用'];
        }
        
        if ($admin->password != md5($password)) {
            return ['code' => 1, 'msg' => '密码错误'];
        }
        
        // 更新最后登录时间和IP
        $admin->last_login_time = date('Y-m-d H:i:s');
        $admin->last_login_ip = request()->ip();
        $admin->save();
        
        return ['code' => 0, 'msg' => '登录成功', 'data' => $admin];
    }
}