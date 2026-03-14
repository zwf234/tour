<?php

namespace app;

use think\Controller;

class BaseController extends Controller
{
    protected $user;
    
    protected function initialize()
    {
        parent::initialize();
        $this->checkLogin();
    }
    
    protected function checkLogin()
    {
        $user_id = session('user_id');
        if ($user_id) {
            $this->user = \app\model\User::find($user_id);
        }
    }
    
    protected function success($msg = '操作成功', $data = [], $code = 200)
    {
        return json([
            'code' => $code,
            'msg' => $msg,
            'data' => $data
        ]);
    }
    
    protected function error($msg = '操作失败', $code = 400)
    {
        return json([
            'code' => $code,
            'msg' => $msg
        ]);
    }
}