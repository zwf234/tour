<?php

namespace app\controller;

use app\BaseController;
use app\model\User;
use think\facade\Request;
use think\facade\Session;
use Overtrue\Wechat\OfficialAccount;

class Auth extends BaseController
{
    protected $officialAccount;
    
    public function __construct()
    {
        parent::__construct();
        $this->officialAccount = new OfficialAccount([
            'app_id' => config('wechat.app_id'),
            'secret' => config('wechat.app_secret'),
        ]);
    }
    
    public function wechatLogin()
    {
        // 检查后台设置是否启用微信登录
        $settings = cache('settings') ?: [];
        if (!isset($settings['wechat_login']) || !$settings['wechat_login']) {
            return $this->error('微信登录功能未启用');
        }
        
        $redirectUrl = Request::param('redirect', '/');
        $oauth = $this->officialAccount->oauth;
        $url = $oauth->redirect(env('WECHAT.REDIRECT_URI', 'http://your_domain/auth/wechatCallback') . '?redirect=' . urlencode($redirectUrl))->getTargetUrl();
        return redirect($url);
    }
    
    public function wechatCallback()
    {
        $oauth = $this->officialAccount->oauth;
        $user = $oauth->user();
        
        $openid = $user->getId();
        $wechatUser = $user->getOriginal();
        
        $existUser = User::where('openid', $openid)->find();
        if (!$existUser) {
            $existUser = User::create([
                'openid' => $openid,
                'nickname' => $wechatUser['nickname'],
                'avatar' => $wechatUser['headimgurl'],
                'parent_id' => Request::param('invite_code') ? User::where('invite_code', Request::param('invite_code'))->value('id') : 0,
                'invite_code' => $this->generateInviteCode()
            ]);
        }
        
        Session::set('user_id', $existUser->id);
        $redirect = Request::param('redirect', '/');
        return redirect($redirect);
    }
    
    public function sendSms()
    {
        // 检查后台设置是否启用手机号登录
        $settings = cache('settings') ?: [];
        if (!isset($settings['phone_login']) || !$settings['phone_login']) {
            return $this->error('手机号登录功能未启用');
        }
        
        $phone = Request::param('phone');
        $code = rand(100000, 999999);
        
        // 对接阿里云短信接口
        $client = new \AlibabaCloud\Client\AlibabaCloud();
        $client->accessKeyClient(config('aliyun.sms_access_key_id'), config('aliyun.sms_access_key_secret'))
              ->regionId('cn-hangzhou')
              ->asDefaultClient();
        
        try {
            $result = \AlibabaCloud\Client\Request\V20170525\SendSmsRequest::new()
                ->withPhoneNumbers($phone)
                ->withSignName(config('aliyun.sms_sign_name'))
                ->withTemplateCode(config('aliyun.sms_template_code'))
                ->withTemplateParam(json_encode(['code' => $code]))
                ->request();
            
            session('sms_code_' . $phone, $code);
            return $this->success('短信发送成功');
        } catch (\Exception $e) {
            return $this->error('短信发送失败');
        }
    }
    
    public function phoneLogin()
    {
        // 检查后台设置是否启用手机号登录
        $settings = cache('settings') ?: [];
        if (!isset($settings['phone_login']) || !$settings['phone_login']) {
            return $this->error('手机号登录功能未启用');
        }
        
        $phone = Request::param('phone');
        $code = Request::param('code');
        
        if (session('sms_code_' . $phone) != $code) {
            return $this->error('验证码错误');
        }
        
        $existUser = User::where('phone', $phone)->find();
        if (!$existUser) {
            $existUser = User::create([
                'phone' => $phone,
                'parent_id' => Request::param('invite_code') ? User::where('invite_code', Request::param('invite_code'))->value('id') : 0,
                'invite_code' => $this->generateInviteCode()
            ]);
        }
        
        Session::set('user_id', $existUser->id);
        return $this->success('登录成功');
    }
    
    protected function generateInviteCode()
    {
        $code = strtoupper(substr(md5(uniqid()), 0, 6));
        if (User::where('invite_code', $code)->find()) {
            return $this->generateInviteCode();
        }
        return $code;
    }
    
    public function logout()
    {
        Session::delete('user_id');
        return redirect('/');
    }
}