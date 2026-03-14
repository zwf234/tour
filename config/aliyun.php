<?php

return [
    // 阿里云短信配置
    'sms_access_key_id' => env('ALIYUN.SMS_ACCESS_KEY_ID', 'your_access_key_id'),
    'sms_access_key_secret' => env('ALIYUN.SMS_ACCESS_KEY_SECRET', 'your_access_key_secret'),
    'sms_sign_name' => env('ALIYUN.SMS_SIGN_NAME', 'your_sign_name'),
    'sms_template_code' => env('ALIYUN.SMS_TEMPLATE_CODE', 'your_template_code'),
];
