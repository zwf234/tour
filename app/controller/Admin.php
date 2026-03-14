<?php

namespace app\controller;

use app\BaseController;
use app\model\Order;
use app\model\Insurance;
use app\model\Commission;
use app\model\Activity;
use app\model\Teacher;
use app\model\User;
use think\facade\Request;
use think\facade\Session;

class Admin extends BaseController
{
    public function initialize()
    {
        parent::initialize();
        if (!Session::get('admin_id')) {
            return redirect('/admin/login');
        }
    }
    
    public function login()
    {
        if (Request::isPost()) {
            $username = Request::param('username');
            $password = Request::param('password');
            
            if ($username == 'admin' && $password == '123456') {
                Session::set('admin_id', 1);
                return redirect('/admin/index');
            } else {
                return $this->error('用户名或密码错误');
            }
        }
        
        return view('admin/login');
    }
    
    public function index()
    {
        $orderCount = Order::count();
        $commissionCount = Commission::sum('amount');
        $userCount = User::count();
        $activityCount = Activity::count();
        
        return view('admin/index', [
            'orderCount' => $orderCount,
            'commissionCount' => $commissionCount,
            'userCount' => $userCount,
            'activityCount' => $activityCount
        ]);
    }
    
    public function orders()
    {
        $orders = Order::with('user', 'activity')->order('create_time', 'desc')->paginate(10);
        return view('admin/orders', ['orders' => $orders]);
    }
    
    public function insurances()
    {
        $insurances = Insurance::with('order.user')->order('create_time', 'desc')->paginate(10);
        return view('admin/insurances', ['insurances' => $insurances]);
    }
    
    public function commissions()
    {
        $commissions = Commission::with('user', 'order.activity')->order('create_time', 'desc')->paginate(10);
        return view('admin/commissions', ['commissions' => $commissions]);
    }
    
    public function activities()
    {
        if (Request::isPost()) {
            $data = Request::post();
            if (Request::param('id')) {
                $activity = Activity::find(Request::param('id'));
                $activity->save($data);
            } else {
                Activity::create($data);
            }
            return $this->success('操作成功');
        }
        
        $activities = Activity::order('create_time', 'desc')->paginate(10);
        return view('admin/activities', ['activities' => $activities]);
    }
    
    public function teachers()
    {
        if (Request::isPost()) {
            $data = Request::post();
            if (Request::param('id')) {
                $teacher = Teacher::find(Request::param('id'));
                $teacher->save($data);
            } else {
                Teacher::create($data);
            }
            return $this->success('操作成功');
        }
        
        $teachers = Teacher::order('create_time', 'desc')->paginate(10);
        return view('admin/teachers', ['teachers' => $teachers]);
    }
    
    public function users()
    {
        $users = User::with('parent')->order('create_time', 'desc')->paginate(10);
        return view('admin/users', ['users' => $users]);
    }
    
    public function settings()
    {
        if (Request::isPost()) {
            $data = Request::post();
            // 保存设置到缓存
            cache('settings', $data);
            // 同时更新配置文件
            $this->updateConfig($data);
            return $this->success('设置保存成功');
        }
        
        // 获取当前设置
        $settings = cache('settings') ?: [];
        return view('admin/settings', ['settings' => $settings]);
    }
    
    protected function updateConfig($data)
    {
        // 更新微信配置
        if (isset($data['wechat_app_id'])) {
            config('wechat.app_id', $data['wechat_app_id']);
        }
        if (isset($data['wechat_app_secret'])) {
            config('wechat.app_secret', $data['wechat_app_secret']);
        }
        
        // 更新阿里云配置
        if (isset($data['aliyun_access_key_id'])) {
            config('aliyun.sms_access_key_id', $data['aliyun_access_key_id']);
        }
        if (isset($data['aliyun_access_key_secret'])) {
            config('aliyun.sms_access_key_secret', $data['aliyun_access_key_secret']);
        }
        if (isset($data['sms_sign_name'])) {
            config('aliyun.sms_sign_name', $data['sms_sign_name']);
        }
        if (isset($data['sms_template_code'])) {
            config('aliyun.sms_template_code', $data['sms_template_code']);
        }
    }
    
    public function logout()
    {
        Session::delete('admin_id');
        return redirect('/admin/login');
    }
}