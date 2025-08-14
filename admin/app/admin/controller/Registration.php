<?php

namespace app\admin\controller;

use app\BaseController;
use think\facade\View;
use think\facade\Request;
use app\admin\model\Registration as RegistrationModel;

class Registration extends BaseController
{
    /**
     * 报名列表
     * @return string
     */
    public function index()
    {
        return View::fetch();
    }

    /**
     * 获取报名列表数据
     * @return \think\response\Json
     */
    public function getList()
    {
        $page = Request::param('page', 1);
        $limit = Request::param('limit', 15);
        $event_name = Request::param('event_name', '');
        $status = Request::param('status', '');

        $where = [];
        if ($event_name) {
            $where[] = ['e.name', 'like', '%' . $event_name . '%'];
        }
        if ($status) {
            $where[] = ['r.status', '=', $status];
        }

        $result = RegistrationModel::getList($where, $page, $limit);
        return layui_table_result(0, 'success', $result['count'], $result['data']);
    }

    /**
     * 导出报名信息
     * @return void
     */
    public function export()
    {
        // 实际开发中这里需要实现导出Excel功能
        return result(0, '导出功能开发中');
    }

    /**
     * 报名详情
     * @param int $id
     * @return string
     */
    public function detail($id)
    {
        // 获取报名详情
        $registration = RegistrationModel::with(['event', 'group', 'user'])->find($id);
        if (!$registration) {
            return abort(404, '报名信息不存在');
        }

        View::assign('registration', $registration);
        return View::fetch();
    }

    /**
     * 审核报名
     * @param int $id
     * @return \think\response\Json
     */
    public function audit($id)
    {
        $status = Request::param('status');
        $registration = RegistrationModel::find($id);
        
        if (!$registration) {
            return result(1, '报名信息不存在');
        }
        
        $registration->status = $status;
        $registration->save();
        
        return result(0, '审核成功');
    }
}