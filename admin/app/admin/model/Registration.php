<?php

namespace app\admin\model;

use think\Model;

class Registration extends Model
{
    // 设置字段信息
    protected $schema = [
        'id'                  => 'int',
        'event_id'            => 'int',
        'event_group_id'      => 'int',
        'user_id'             => 'int',
        'realname'            => 'string',
        'mobile'              => 'string',
        'id_card'             => 'string',
        'emergency_contact'   => 'string',
        'emergency_mobile'    => 'string',
        'participants'        => 'int',
        'fee'                 => 'float',
        'status'              => 'int',
        'payment_no'          => 'string',
        'payment_time'        => 'datetime',
        'create_time'         => 'datetime',
        'update_time'         => 'datetime',
    ];

    // 设置只读字段
    protected $readonly = ['create_time'];

    // 设置查询类型
    protected $type = [
        'payment_time' => 'datetime',
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];

    // 获取器 - 状态
    public function getStatusTextAttr($value, $data)
    {
        $status = [1 => '已取消', 2 => '待支付', 3 => '已支付'];
        return $status[$data['status']] ?? '未知';
    }

    // 关联赛事
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    // 关联赛事组别
    public function group()
    {
        return $this->belongsTo(EventGroup::class, 'event_group_id', 'id');
    }

    // 关联用户
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * 获取报名列表
     * @param array $where
     * @param int $page
     * @param int $limit
     * @return array
     */
    public static function getList($where = [], $page = 1, $limit = 15)
    {
        $query = self::where($where);
        
        // 关联赛事、组别和用户信息
        $query->with(['event', 'group', 'user']);
        
        $count = $query->count();
        $list = $query->page($page, $limit)->order('id', 'desc')->select();
        
        return ['count' => $count, 'data' => $list];
    }
}