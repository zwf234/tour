<?php

return [
    // 应用名称
    'app_name' => '小学生研学平台',
    // 应用版本
    'app_version' => '1.0.0',
    // 应用调试模式
    'app_debug' => env('APP_DEBUG', true),
    // 应用环境
    'app_env' => env('APP_ENV', 'development'),
    // 应用时区
    'app_timezone' => env('APP.DEFAULT_TIMEZONE', 'Asia/Shanghai'),
    // 应用语言
    'app_lang' => 'zh-cn',
    // 应用密钥
    'app_key' => 'your_app_key',
    // 自动加载映射
    'autoload_map' => [],
    // 自动加载配置
    'autoload_config' => [],
    // 类名映射
    'class_map' => [],
    // 行为扩展定义
    'behavior' => [],
    // 异常处理
    'exception' => [
        'type' => '\app\exception\Handle',
    ],
    // 错误处理
    'error' => [
        'type' => '\app\exception\Error',
    ],
];
