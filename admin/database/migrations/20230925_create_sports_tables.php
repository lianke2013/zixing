<?php

use think\migration\Migrator;
use think\migration\db\Column;

class CreateSportsTables extends Migrator
{
    public function up()
    {
        // 创建管理员表
        $table = $this->table('admin', ['engine' => 'InnoDB', 'comment' => '管理员表']);
        $table->addColumn('username', 'string', ['limit' => 50, 'default' => '', 'comment' => '用户名'])
            ->addColumn('password', 'string', ['limit' => 64, 'default' => '', 'comment' => '密码'])
            ->addColumn('nickname', 'string', ['limit' => 50, 'default' => '', 'comment' => '昵称'])
            ->addColumn('avatar', 'string', ['limit' => 255, 'default' => '', 'comment' => '头像'])
            ->addColumn('email', 'string', ['limit' => 100, 'default' => '', 'comment' => '邮箱'])
            ->addColumn('mobile', 'string', ['limit' => 20, 'default' => '', 'comment' => '手机号'])
            ->addColumn('status', 'boolean', ['limit' => 1, 'default' => 1, 'comment' => '状态 1:正常 2:禁用'])
            ->addColumn('last_login_time', 'datetime', ['null' => true, 'comment' => '最后登录时间'])
            ->addColumn('last_login_ip', 'string', ['limit' => 45, 'default' => '', 'comment' => '最后登录IP'])
            ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => true, 'comment' => '更新时间'])
            ->addIndex(['username'], ['unique' => true])
            ->create();

        // 创建赛事表
        $table = $this->table('event', ['engine' => 'InnoDB', 'comment' => '赛事表']);
        $table->addColumn('name', 'string', ['limit' => 100, 'default' => '', 'comment' => '赛事名称'])
            ->addColumn('description', 'text', ['comment' => '赛事描述'])
            ->addColumn('content', 'text', ['comment' => '赛事详情'])
            ->addColumn('main_image', 'string', ['limit' => 255, 'default' => '', 'comment' => '主图'])
            ->addColumn('sub_images', 'text', ['comment' => '辅图(多个用逗号分隔)'])
            ->addColumn('organizer', 'string', ['limit' => 100, 'default' => '', 'comment' => '主办方'])
            ->addColumn('contact', 'string', ['limit' => 20, 'default' => '', 'comment' => '联系电话'])
            ->addColumn('meeting_point', 'string', ['limit' => 255, 'default' => '', 'comment' => '集合点'])
            ->addColumn('start_time', 'datetime', ['comment' => '赛事开始时间'])
            ->addColumn('end_time', 'datetime', ['comment' => '赛事结束时间'])
            ->addColumn('registration_start', 'datetime', ['comment' => '报名开始时间'])
            ->addColumn('registration_end', 'datetime', ['comment' => '报名结束时间'])
            ->addColumn('status', 'boolean', ['limit' => 1, 'default' => 1, 'comment' => '状态 1:进行中 2:已结束 3:已关闭'])
            ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => true, 'comment' => '更新时间'])
            ->create();

        // 创建赛事组别表
        $table = $this->table('event_group', ['engine' => 'InnoDB', 'comment' => '赛事组别表']);
        $table->addColumn('event_id', 'integer', ['signed' => false, 'comment' => '赛事ID'])
            ->addColumn('name', 'string', ['limit' => 50, 'default' => '', 'comment' => '组别名称'])
            ->addColumn('distance', 'string', ['limit' => 20, 'default' => '', 'comment' => '里程'])
            ->addColumn('start_location', 'string', ['limit' => 255, 'default' => '', 'comment' => '开始签到地点'])
            ->addColumn('end_location', 'string', ['limit' => 255, 'default' => '', 'comment' => '结束打卡地点'])
            ->addColumn('checkpoints', 'text', ['comment' => '中途打卡点(多个用逗号分隔)'])
            ->addColumn('interval_time', 'integer', ['default' => 0, 'comment' => '间隔时间(分钟)'])
            ->addColumn('fee', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0, 'comment' => '报名费'])
            ->addColumn('max_participants', 'integer', ['default' => 0, 'comment' => '最大参与人数'])
            ->addColumn('min_participants', 'integer', ['default' => 0, 'comment' => '最少参与人数'])
            ->addColumn('condition', 'string', ['limit' => 255, 'default' => '', 'comment' => '报名条件'])
            ->addColumn('certificate', 'text', ['comment' => '证书模板'])
            ->addColumn('sort', 'integer', ['default' => 0, 'comment' => '排序'])
            ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => true, 'comment' => '更新时间'])
            ->addIndex(['event_id'])
            ->create();

        // 创建用户表
        $table = $this->table('user', ['engine' => 'InnoDB', 'comment' => '用户表']);
        $table->addColumn('openid', 'string', ['limit' => 64, 'default' => '', 'comment' => '微信openid'])
        ->addColumn('unionid', 'string', ['limit' => 64, 'default' => '', 'comment' => '微信unionid'])
        ->addColumn('nickname', 'string', ['limit' => 100, 'default' => '', 'comment' => '昵称'])
        ->addColumn('avatar', 'string', ['limit' => 255, 'default' => '', 'comment' => '头像'])
        ->addColumn('gender', 'boolean', ['limit' => 1, 'default' => 0, 'comment' => '性别 0:未知 1:男 2:女'])
        ->addColumn('mobile', 'string', ['limit' => 20, 'default' => '', 'comment' => '手机号'])
        ->addColumn('realname', 'string', ['limit' => 50, 'default' => '', 'comment' => '真实姓名'])
        ->addColumn('id_card', 'string', ['limit' => 20, 'default' => '', 'comment' => '身份证号'])
        ->addColumn('emergency_contact', 'string', ['limit' => 50, 'default' => '', 'comment' => '紧急联系人'])
        ->addColumn('emergency_mobile', 'string', ['limit' => 20, 'default' => '', 'comment' => '紧急联系人电话'])
        ->addColumn('status', 'boolean', ['limit' => 1, 'default' => 1, 'comment' => '状态 1:正常 2:禁用'])
        ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
        ->addColumn('update_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => true, 'comment' => '更新时间'])
        ->addIndex(['openid'], ['unique' => true])
        ->addIndex(['mobile'], ['unique' => true])
        ->create();

        // 创建报名表
        $table = $this->table('registration', ['engine' => 'InnoDB', 'comment' => '报名表']);
        $table->addColumn('event_id', 'integer', ['signed' => false, 'comment' => '赛事ID'])
        ->addColumn('event_group_id', 'integer', ['signed' => false, 'comment' => '赛事组别ID'])
        ->addColumn('user_id', 'integer', ['signed' => false, 'comment' => '用户ID'])
        ->addColumn('realname', 'string', ['limit' => 50, 'default' => '', 'comment' => '真实姓名'])
        ->addColumn('mobile', 'string', ['limit' => 20, 'default' => '', 'comment' => '手机号'])
        ->addColumn('id_card', 'string', ['limit' => 20, 'default' => '', 'comment' => '身份证号'])
        ->addColumn('emergency_contact', 'string', ['limit' => 50, 'default' => '', 'comment' => '紧急联系人'])
        ->addColumn('emergency_mobile', 'string', ['limit' => 20, 'default' => '', 'comment' => '紧急联系人电话'])
        ->addColumn('participants', 'integer', ['default' => 1, 'comment' => '报名人数'])
        ->addColumn('fee', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0, 'comment' => '报名费用'])
        ->addColumn('status', 'boolean', ['limit' => 1, 'default' => 3, 'comment' => '状态 1:已取消 2:待支付 3:已支付'])
        ->addColumn('payment_no', 'string', ['limit' => 100, 'default' => '', 'comment' => '支付订单号'])
        ->addColumn('payment_time', 'datetime', ['null' => true, 'comment' => '支付时间'])
        ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
        ->addColumn('update_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => true, 'comment' => '更新时间'])
        ->addIndex(['event_id'])
        ->addIndex(['user_id'])
        ->create();

        // 创建签到记录表
        $table = $this->table('checkin', ['engine' => 'InnoDB', 'comment' => '签到记录表']);
        $table->addColumn('event_id', 'integer', ['signed' => false, 'comment' => '赛事ID'])
        ->addColumn('user_id', 'integer', ['signed' => false, 'comment' => '用户ID'])
        ->addColumn('registration_id', 'integer', ['signed' => false, 'comment' => '报名ID'])
        ->addColumn('type', 'boolean', ['limit' => 1, 'default' => 1, 'comment' => '类型 1:起点签到 2:中途打卡 3:终点打卡'])
        ->addColumn('location', 'string', ['limit' => 255, 'default' => '', 'comment' => '签到地点'])
        ->addColumn('longitude', 'decimal', ['precision' => 10, 'scale' => 6, 'default' => 0, 'comment' => '经度'])
        ->addColumn('latitude', 'decimal', ['precision' => 10, 'scale' => 6, 'default' => 0, 'comment' => '纬度'])
        ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
        ->addIndex(['event_id'])
        ->addIndex(['user_id'])
        ->create();

        // 创建证书表
        $table = $this->table('certificate', ['engine' => 'InnoDB', 'comment' => '证书表']);
        $table->addColumn('event_id', 'integer', ['signed' => false, 'comment' => '赛事ID'])
        ->addColumn('user_id', 'integer', ['signed' => false, 'comment' => '用户ID'])
        ->addColumn('registration_id', 'integer', ['signed' => false, 'comment' => '报名ID'])
        ->addColumn('name', 'string', ['limit' => 100, 'default' => '', 'comment' => '证书名称'])
        ->addColumn('image', 'string', ['limit' => 255, 'default' => '', 'comment' => '证书图片'])
        ->addColumn('content', 'text', ['comment' => '证书内容'])
        ->addColumn('create_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])
        ->addIndex(['event_id'])
        ->addIndex(['user_id'])
        ->create();
    }

    public function down()
    {
        // 删除表
        $this->dropTable('certificate');
        $this->dropTable('checkin');
        $this->dropTable('registration');
        $this->dropTable('user');
        $this->dropTable('event_group');
        $this->dropTable('event');
        $this->dropTable('admin');
    }
}