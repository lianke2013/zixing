<?php
/**
 * 系统安装脚本
 * 用于初始化数据库表结构和基础数据
 */

// 定义应用目录
define('APP_PATH', __DIR__ . '/app/');

// 定义根目录
define('ROOT_PATH', __DIR__);

// 检查是否已安装
if (file_exists(ROOT_PATH . '/install.lock')) {
    die("系统已安装，请勿重复执行安装脚本。\n如需重新安装，请删除 install.lock 文件。\n");
}

// 引入自动加载文件
require ROOT_PATH . '/vendor/autoload.php';

use think\App;
use think\facade\Db;

echo "开始安装赛事管理系统...\n";

try {
    // 初始化应用
    $app = new App();
    
    // 加载数据库配置
    $dbConfig = include ROOT_PATH . '/config/database.php';
    
    // 设置数据库连接
    $config = $dbConfig['connections']['mysql'];
    
    echo "正在连接数据库...\n";
    
    // 创建数据库连接
    $dsn = "mysql:host={$config['hostname']};port={$config['hostport']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    
    // 创建数据库（如果不存在）
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` CHARACTER SET {$config['charset']}");
    
    echo "数据库连接成功！\n";
    
    // 重新连接到指定数据库
    $dsn = "mysql:host={$config['hostname']};port={$config['hostport']};dbname={$config['database']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    
    // 执行数据库迁移
    echo "开始创建数据表...\n";
    
    // 创建管理员表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_admin` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
      `password` varchar(64) NOT NULL DEFAULT '' COMMENT '密码',
      `nickname` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
      `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '头像',
      `email` varchar(100) NOT NULL DEFAULT '' COMMENT '邮箱',
      `mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
      `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1:正常 2:禁用',
      `last_login_time` datetime DEFAULT NULL COMMENT '最后登录时间',
      `last_login_ip` varchar(45) NOT NULL DEFAULT '' COMMENT '最后登录IP',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
      PRIMARY KEY (`id`),
      UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';
    ";
    $pdo->exec($sql);
    
    // 创建赛事表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_event` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `name` varchar(100) NOT NULL DEFAULT '' COMMENT '赛事名称',
      `description` text NOT NULL COMMENT '赛事描述',
      `content` text NOT NULL COMMENT '赛事详情',
      `main_image` varchar(255) NOT NULL DEFAULT '' COMMENT '主图',
      `sub_images` text NOT NULL COMMENT '辅图(多个用逗号分隔)',
      `organizer` varchar(100) NOT NULL DEFAULT '' COMMENT '主办方',
      `contact` varchar(20) NOT NULL DEFAULT '' COMMENT '联系电话',
      `meeting_point` varchar(255) NOT NULL DEFAULT '' COMMENT '集合点',
      `start_time` datetime NOT NULL COMMENT '赛事开始时间',
      `end_time` datetime NOT NULL COMMENT '赛事结束时间',
      `registration_start` datetime NOT NULL COMMENT '报名开始时间',
      `registration_end` datetime NOT NULL COMMENT '报名结束时间',
      `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1:进行中 2:已结束 3:已关闭',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='赛事表';
    ";
    $pdo->exec($sql);
    
    // 创建赛事组别表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_event_group` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `event_id` int(11) unsigned NOT NULL COMMENT '赛事ID',
      `name` varchar(50) NOT NULL DEFAULT '' COMMENT '组别名称',
      `distance` varchar(20) NOT NULL DEFAULT '' COMMENT '里程',
      `start_location` varchar(255) NOT NULL DEFAULT '' COMMENT '开始签到地点',
      `end_location` varchar(255) NOT NULL DEFAULT '' COMMENT '结束打卡地点',
      `checkpoints` text NOT NULL COMMENT '中途打卡点(多个用逗号分隔)',
      `interval_time` int(11) NOT NULL DEFAULT '0' COMMENT '间隔时间(分钟)',
      `fee` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '报名费',
      `max_participants` int(11) NOT NULL DEFAULT '0' COMMENT '最大参与人数',
      `min_participants` int(11) NOT NULL DEFAULT '0' COMMENT '最少参与人数',
      `condition` varchar(255) NOT NULL DEFAULT '' COMMENT '报名条件',
      `certificate` text NOT NULL COMMENT '证书模板',
      `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
      PRIMARY KEY (`id`),
      KEY `event_id` (`event_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='赛事组别表';
    ";
    $pdo->exec($sql);
    
    // 创建用户表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_user` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `openid` varchar(64) NOT NULL DEFAULT '' COMMENT '微信openid',
      `unionid` varchar(64) NOT NULL DEFAULT '' COMMENT '微信unionid',
      `nickname` varchar(100) NOT NULL DEFAULT '' COMMENT '昵称',
      `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '头像',
      `gender` tinyint(1) NOT NULL DEFAULT '0' COMMENT '性别 0:未知 1:男 2:女',
      `mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
      `realname` varchar(50) NOT NULL DEFAULT '' COMMENT '真实姓名',
      `id_card` varchar(20) NOT NULL DEFAULT '' COMMENT '身份证号',
      `emergency_contact` varchar(50) NOT NULL DEFAULT '' COMMENT '紧急联系人',
      `emergency_mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '紧急联系人电话',
      `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态 1:正常 2:禁用',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
      PRIMARY KEY (`id`),
      UNIQUE KEY `openid` (`openid`),
      UNIQUE KEY `mobile` (`mobile`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';
    ";
    $pdo->exec($sql);
    
    // 创建报名表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_registration` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `event_id` int(11) unsigned NOT NULL COMMENT '赛事ID',
      `event_group_id` int(11) unsigned NOT NULL COMMENT '赛事组别ID',
      `user_id` int(11) unsigned NOT NULL COMMENT '用户ID',
      `realname` varchar(50) NOT NULL DEFAULT '' COMMENT '真实姓名',
      `mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
      `id_card` varchar(20) NOT NULL DEFAULT '' COMMENT '身份证号',
      `emergency_contact` varchar(50) NOT NULL DEFAULT '' COMMENT '紧急联系人',
      `emergency_mobile` varchar(20) NOT NULL DEFAULT '' COMMENT '紧急联系人电话',
      `participants` int(11) NOT NULL DEFAULT '1' COMMENT '报名人数',
      `fee` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '报名费用',
      `status` tinyint(1) NOT NULL DEFAULT '3' COMMENT '状态 1:已取消 2:待支付 3:已支付',
      `payment_no` varchar(100) NOT NULL DEFAULT '' COMMENT '支付订单号',
      `payment_time` datetime DEFAULT NULL COMMENT '支付时间',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
      PRIMARY KEY (`id`),
      KEY `event_id` (`event_id`),
      KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='报名表';
    ";
    $pdo->exec($sql);
    
    // 创建签到记录表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_checkin` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `event_id` int(11) unsigned NOT NULL COMMENT '赛事ID',
      `user_id` int(11) unsigned NOT NULL COMMENT '用户ID',
      `registration_id` int(11) unsigned NOT NULL COMMENT '报名ID',
      `type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '类型 1:起点签到 2:中途打卡 3:终点打卡',
      `location` varchar(255) NOT NULL DEFAULT '' COMMENT '签到地点',
      `longitude` decimal(10,6) NOT NULL DEFAULT '0.000000' COMMENT '经度',
      `latitude` decimal(10,6) NOT NULL DEFAULT '0.000000' COMMENT '纬度',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      PRIMARY KEY (`id`),
      KEY `event_id` (`event_id`),
      KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='签到记录表';
    ";
    $pdo->exec($sql);
    
    // 创建证书表
    $sql = "
    CREATE TABLE IF NOT EXISTS `zs_certificate` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
      `event_id` int(11) unsigned NOT NULL COMMENT '赛事ID',
      `user_id` int(11) unsigned NOT NULL COMMENT '用户ID',
      `registration_id` int(11) unsigned NOT NULL COMMENT '报名ID',
      `name` varchar(100) NOT NULL DEFAULT '' COMMENT '证书名称',
      `image` varchar(255) NOT NULL DEFAULT '' COMMENT '证书图片',
      `content` text NOT NULL COMMENT '证书内容',
      `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
      PRIMARY KEY (`id`),
      KEY `event_id` (`event_id`),
      KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='证书表';
    ";
    $pdo->exec($sql);
    
    echo "数据表创建完成！\n";
    
    // 插入初始管理员数据
    echo "正在初始化管理员账户...\n";
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `zs_admin` WHERE `username` = ?");
    $stmt->execute(['admin']);
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $stmt = $pdo->prepare("
            INSERT INTO `zs_admin` (`username`, `password`, `nickname`, `email`, `mobile`, `status`) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            'admin',
            md5('admin123'),
            '超级管理员',
            'admin@example.com',
            '13800138000',
            1
        ]);
        echo "管理员账户初始化成功，默认用户名: admin, 密码: admin123\n";
    } else {
        echo "管理员账户已存在，跳过初始化\n";
    }
    
    // 创建安装锁文件
    file_put_contents(ROOT_PATH . '/install.lock', date('Y-m-d H:i:s'));
    
    echo "赛事管理系统安装完成！\n";
    echo "后台访问地址: http://yourdomain/admin\n";
    echo "管理员账号: admin\n";
    echo "管理员密码: admin123 (请尽快修改密码)\n";
    
} catch (Exception $e) {
    die("安装过程中发生错误: " . $e->getMessage() . "\n");
}