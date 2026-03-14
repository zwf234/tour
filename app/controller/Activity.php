<?php

namespace app\controller;

use app\BaseController;
use app\model\Activity;
use app\model\Order;
use app\model\Insurance;
use app\model\Commission;
use app\model\User;
use think\facade\Request;
use Overtrue\Wechat\Payment\Application;

class Activity extends BaseController
{
    protected $payment;
    
    public function __construct()
    {
        parent::__construct();
        $this->payment = new Application([
            'app_id' => config('wechat.app_id'),
            'mch_id' => config('wechat.mch_id'),
            'key' => config('wechat.api_key'),
            'notify_url' => config('pay.notify_url'),
        ]);
    }
    
    public function index()
    {
        $futureActivities = Activity::where('start_time', '>', time())->order('start_time', 'asc')->select();
        $pastActivities = Activity::where('end_time', '<', time())->order('end_time', 'desc')->select();
        
        return view('activity/index', [
            'futureActivities' => $futureActivities,
            'pastActivities' => $pastActivities
        ]);
    }
    
    public function detail($id)
    {
        $activity = Activity::with('teachers')->find($id);
        return view('activity/detail', ['activity' => $activity]);
    }
    
    public function报名()
    {
        if (!$this->user) {
            return redirect('/auth/wechatLogin?redirect=' . urlencode('/activity/报名/' . Request::param('id')));
        }
        
        $activityId = Request::param('id');
        $activity = Activity::find($activityId);
        
        if (Request::isPost()) {
            $data = Request::post();
            
            // 创建订单
            $order = Order::create([
                'user_id' => $this->user->id,
                'activity_id' => $activityId,
                'amount' => $activity->price,
                'status' => 0,
                'order_no' => date('YmdHis') . rand(1000, 9999)
            ]);
            
            // 自动生成保险
            Insurance::create([
                'order_id' => $order->id,
                'name' => $data['name'],
                'id_card' => $data['id_card'],
                'phone' => $data['phone']
            ]);
            
            // 处理分销佣金
            $this->handleCommission($order);
            
            // 微信支付
            $result = $this->payment->order->unify([
                'body' => $activity->title,
                'out_trade_no' => $order->order_no,
                'total_fee' => $order->amount * 100,
                'trade_type' => 'JSAPI',
                'openid' => $this->user->openid,
            ]);
            
            if ($result['return_code'] == 'SUCCESS' && $result['result_code'] == 'SUCCESS') {
                $prepayId = $result['prepay_id'];
                $config = $this->payment->jssdk->sdkConfig($prepayId);
                return $this->success('支付参数获取成功', $config);
            } else {
                return $this->error('支付参数获取失败');
            }
        }
        
        return view('activity/报名', ['activity' => $activity]);
    }
    
    protected function handleCommission($order)
    {
        $user = $order->user;
        
        // 一级分销
        if ($user->parent_id) {
            $parent = User::find($user->parent_id);
            Commission::create([
                'user_id' => $parent->id,
                'order_id' => $order->id,
                'amount' => $order->amount * 0.1, // 10%佣金
                'level' => 1
            ]);
            
            // 二级分销
            if ($parent->parent_id) {
                $grandparent = User::find($parent->parent_id);
                Commission::create([
                    'user_id' => $grandparent->id,
                    'order_id' => $order->id,
                    'amount' => $order->amount * 0.05, // 5%佣金
                    'level' => 2
                ]);
            }
        }
    }
    
    public function payNotify()
    {
        $response = $this->payment->handlePaidNotify(function ($message, $fail) {
            $order = Order::where('order_no', $message['out_trade_no'])->find();
            if (!$order) {
                return $fail('订单不存在');
            }
            
            if ($message['return_code'] == 'SUCCESS' && $message['result_code'] == 'SUCCESS') {
                $order->status = 1;
                $order->save();
                return true;
            } else {
                return $fail('支付失败');
            }
        });
        
        return $response;
    }
    
    public function share($id)
    {
        $activity = Activity::find($id);
        $posterUrl = $this->generatePoster($activity);
        return view('activity/share', ['activity' => $activity, 'posterUrl' => $posterUrl]);
    }
    
    protected function generatePoster($activity)
    {
        // 生成海报逻辑
        // 这里可以使用GD库或其他图像处理库生成海报
        return '/uploads/poster/' . $activity->id . '.png';
    }
}