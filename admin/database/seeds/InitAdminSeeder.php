<?php

use think\migration\Seeder;
use app\admin\model\Admin;

class InitAdminSeeder extends Seeder
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * http://docs.phinx.org/en/latest/seeding.html
     */
    public function run()
    {
        // 初始化管理员账户
        $admin = Admin::where('username', 'admin')->find();
        
        if (!$admin) {
            $admin = new Admin();
            $admin->username = 'admin';
            $admin->password = md5('admin123'); // 默认密码 admin123
            $admin->nickname = '超级管理员';
            $admin->email = 'admin@example.com';
            $admin->mobile = '13800138000';
            $admin->status = 1;
            $admin->save();
            
            echo "管理员账户初始化成功，默认用户名: admin, 密码: admin123\n";
        } else {
            echo "管理员账户已存在\n";
        }
    }
}