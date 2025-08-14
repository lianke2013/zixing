<?php

namespace app\admin\model;

use think\Model;

class Event extends Model
{
    // 设置字段信息
    protected $schema = [
        'id'                   => 'int',
        'name'                 => 'string',
        'description'          => 'text',
        'content'              => 'text',
        'main_image'           => 'string',
        'sub_images'           => 'text',
        'organizer'            => 'string',
        'contact'              => 'string',
        'meeting_point'        => 'string',
        'start_time'           => 'datetime',
        'end_time'             => 'datetime',
        'registration_start'   => 'datetime',
        'registration_end'     => 'datetime',
        'status'               => 'int',
        'create_time'          => 'datetime',
        'update_time'          => 'datetime',
    ];

    // 设置JSON字段
    protected $json = ['sub_images'];

    // 设置只读字段
    protected $readonly = ['create_time'];

    // 设置查询类型
    protected $type = [
        'start_time'         => 'datetime',
        'end_time'           => 'datetime',
        'registration_start' => 'datetime',
        'registration_end'   => 'datetime',
        'create_time'        => 'datetime',
        'update_time'        => 'datetime',
    ];

    // 获取器 - 状态
    public function getStatusTextAttr($value, $data)
    {
        $status = [1 => '进行中', 2 => '已结束', 3 => '已关闭'];
        return $status[$data['status']] ?? '未知';
    }

    // 获取器 - 报名状态
    public function getRegistrationStatusAttr($value, $data)
    {
        $now = time();
        $start = strtotime($data['registration_start']);
        $end = strtotime($data['registration_end']);

        if ($now < $start) {
            return '未开始';
        } elseif ($now > $end) {
            return '已结束';
        } else {
            return '进行中';
        }
    }

    // 关联赛事组别
    public function groups()
    {
        return $this->hasMany(EventGroup::class, 'event_id', 'id');
    }

    // 关联报名信息
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id', 'id');
    }

    /**
     * 获取赛事列表
     * @param array $where
     * @param int $page
     * @param int $limit
     * @return array
     */
    public static function getList($where = [], $page = 1, $limit = 15)
    {
        $query = self::where($where);
        
        $count = $query->count();
        $list = $query->page($page, $limit)->order('id', 'desc')->select();
        
        // 获取每个赛事的报名人数
        foreach ($list as $item) {
            $item->participants = $item->registrations()->count();
        }
        
        return ['count' => $count, 'data' => $list];
    }
}