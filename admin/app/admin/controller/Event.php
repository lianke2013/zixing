<?php

namespace app\admin\controller;

use app\BaseController;
use think\facade\View;
use think\facade\Request;
use app\admin\model\Event as EventModel;
use app\admin\model\EventGroup as EventGroupModel;

class Event extends BaseController
{
    /**
     * 赛事列表
     * @return string
     */
    public function index()
    {
        return View::fetch();
    }

    /**
     * 获取赛事列表数据
     * @return \think\response\Json
     */
    public function getList()
    {
        $page = Request::param('page', 1);
        $limit = Request::param('limit', 15);
        $name = Request::param('name', '');
        $status = Request::param('status', '');

        $where = [];
        if ($name) {
            $where[] = ['name', 'like', '%' . $name . '%'];
        }
        if ($status) {
            $where[] = ['status', '=', $status];
        }

        $result = EventModel::getList($where, $page, $limit);
        return layui_table_result(0, 'success', $result['count'], $result['data']);
    }

    /**
     * 添加赛事
     * @return string
     */
    public function add()
    {
        if (Request::isPost()) {
            $data = Request::post();
            // 这里处理添加逻辑
            return result(0, '添加成功');
        }

        return View::fetch();
    }

    /**
     * 编辑赛事
     * @param int $id
     * @return string
     */
    public function edit($id)
    {
        if (Request::isPost()) {
            $data = Request::post();
            // 这里处理编辑逻辑
            return result(0, '编辑成功');
        }

        // 获取赛事信息
        $event = EventModel::find($id);
        if (!$event) {
            return abort(404, '赛事不存在');
        }

        View::assign('event', $event);
        return View::fetch();
    }

    /**
     * 删除赛事
     * @param int $id
     * @return \think\response\Json
     */
    public function delete($id)
    {
        $event = EventModel::find($id);
        if (!$event) {
            return result(1, '赛事不存在');
        }

        // 这里处理删除逻辑
        return result(0, '删除成功');
    }

    /**
     * 赛事组别管理
     * @param int $event_id
     * @return string
     */
    public function groups($event_id)
    {
        $event = EventModel::find($event_id);
        if (!$event) {
            return abort(404, '赛事不存在');
        }

        View::assign('event', $event);
        return View::fetch();
    }

    /**
     * 获取赛事组别列表
     * @param int $event_id
     * @return \think\response\Json
     */
    public function getGroups($event_id)
    {
        $groups = EventGroupModel::getGroupsByEvent($event_id);
        return layui_table_result(0, 'success', count($groups), $groups);
    }
}