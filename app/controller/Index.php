<?php

namespace app\controller;

use app\BaseController;
use app\model\Activity;

class Index extends BaseController
{
    public function index()
    {
        $activities = Activity::where('start_time', '>', time())->order('start_time', 'asc')->limit(5)->select();
        return view('index', ['activities' => $activities]);
    }
}