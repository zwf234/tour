<?php

namespace app\controller;

use app\BaseController;
use app\model\User;
use app\model\Commission;
use app\model\Order;
use think\facade\Request;

class User extends BaseController
{
    public function center()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=/user/center');
        }
        
        $totalCommission = Commission::where('user_id', $this->user->id)->sum('amount');
        $commissionCount = Commission::where('user_id', $this->user->id)->count();
        $orderCount = Order::where('user_id', $this->user->id)->count();
        
        return view('user/center', [
            'user' => $this->user,
            'totalCommission' => $totalCommission,
            'commissionCount' => $commissionCount,
            'orderCount' => $orderCount
        ]);
    }
    
    public function commissions()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=/user/commissions');
        }
        
        $commissions = Commission::where('user_id', $this->user->id)->with('order.activity')->order('create_time', 'desc')->paginate(10);
        
        return view('user/commissions', [
            'commissions' => $commissions
        ]);
    }
    
    public function team()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=/user/team');
        }
        
        $firstLevel = User::where('parent_id', $this->user->id)->count();
        $secondLevel = User::where('parent_id', 'in', function($query) {
            $query->table('user')->where('parent_id', $this->user->id)->field('id');
        })->count();
        
        $teamMembers = User::where('parent_id', $this->user->id)->with('children')->select();
        
        return view('user/team', [
            'firstLevel' => $firstLevel,
            'secondLevel' => $secondLevel,
            'teamMembers' => $teamMembers
        ]);
    }
    
    public function orders()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=/user/orders');
        }
        
        $orders = Order::where('user_id', $this->user->id)->with('activity')->order('create_time', 'desc')->paginate(10);
        
        return view('user/orders', [
            'orders' => $orders
        ]);
    }
    
    public function generateInviteCode()
    {
        if (!$this->user) {
            return $this->error('请先登录');
        }
        
        return $this->success('获取邀请码成功', [
            'invite_code' => $this->user->invite_code,
            'invite_url' => 'http://your_domain/auth/wechatLogin?invite_code=' . $this->user->invite_code
        ]);
    }
    
    public function profile()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=/user/profile');
        }
        
        if (Request::isPost()) {
            $data = Request::post();
            $this->user->save($data);
            return $this->success('个人信息更新成功');
        }
        
        return view('user/profile', ['user' => $this->user]);
    }
}