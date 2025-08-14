<?php

namespace app\admin\model;

use think\Model;

class EventGroup extends Model
{
    // 设置字段信息
    protected $schema = [
        'id'                => 'int',
        'event_id'          => 'int',
        'name'              => 'string',
        'distance'          => 'string',
        'start_location'    => 'string',
        'end_location'      => 'string',
        'checkpoints'       => 'text',
        'interval_time'     => 'int',
        'fee'               => 'float',
        'max_participants'  => 'int',
        'min_participants'  => 'int',
        'condition'         => 'string',
        'certificate'       => 'text',
        'sort'              => 'int',
        'create_time'       => 'datetime',
        'update_time'       => 'datetime',
    ];

    // 设置JSON字段
    protected $json = ['checkpoints', 'certificate'];

    // 设置只读字段
    protected $readonly = ['create_time'];

    // 设置查询类型
    protected $type = [
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];

    // 关联赛事
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    // 关联报名信息
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_group_id', 'id');
    }

    /**
     * 获取指定赛事的组别列表
     * @param int $event_id
     * @return array
     */
    public static function getGroupsByEvent($event_id)
    {
        $list = self::where('event_id', $event_id)->order('sort', 'asc')->select();
        
        // 获取每个组别的报名人数
        foreach ($list as $item) {
            $item->participants = $item->registrations()->count();
        }
        
        return $list;
    }
}