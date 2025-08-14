<?php

namespace app\admin\model;

use think\Model;

class User extends Model
{
    // 设置字段信息
    protected $schema = [
        'id'                => 'int',
        'openid'            => 'string',
        'unionid'           => 'string',
        'nickname'          => 'string',
        'avatar'            => 'string',
        'gender'            => 'int',
        'mobile'            => 'string',
        'realname'          => 'string',
        'id_card'           => 'string',
        'emergency_contact' => 'string',
        'emergency_mobile'  => 'string',
        'status'            => 'int',
        'create_time'       => 'datetime',
        'update_time'       => 'datetime',
    ];

    // 设置只读字段
    protected $readonly = ['create_time'];

    // 设置查询类型
    protected $type = [
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];

    // 获取器 - 性别
    public function getGenderTextAttr($value, $data)
    {
        $gender = [0 => '未知', 1 => '男', 2 => '女'];
        return $gender[$data['gender']] ?? '未知';
    }

    // 获取器 - 状态
    public function getStatusTextAttr($value, $data)
    {
        $status = [1 => '正常', 2 => '禁用'];
        return $status[$data['status']] ?? '未知';
    }

    // 关联报名信息
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'user_id', 'id');
    }

    // 关联签到记录
    public function checkins()
    {
        return $this->hasMany(Checkin::class, 'user_id', 'id');
    }

    // 关联证书
    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'user_id', 'id');
    }
}