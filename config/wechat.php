<?php

return [
    // 公众号配置
    'app_id' => env('WECHAT.APP_ID', 'your_app_id'),
    'app_secret' => env('WECHAT.APP_SECRET', 'your_app_secret'),
    // 微信支付配置
    'mch_id' => env('WECHAT.MCH_ID', 'your_mch_id'),
    'api_key' => env('WECHAT.API_KEY', 'your_api_key'),
    // 回调地址
    'redirect_uri' => env('WECHAT.REDIRECT_URI', 'http://your_domain/auth/wechatCallback'),
    // 支付回调地址
    'notify_url' => env('PAY.NOTIFY_URL', 'http://your_domain/api/pay/notify'),
];
