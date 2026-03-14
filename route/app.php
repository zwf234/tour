<?php

use think\facade\Route;

// 前端路由
Route::get('/', 'Index/index');

// 认证路由
Route::group('auth', function() {
    Route::get('wechatLogin', 'Auth/wechatLogin');
    Route::get('wechatCallback', 'Auth/wechatCallback');
    Route::post('sendSms', 'Auth/sendSms');
    Route::post('phoneLogin', 'Auth/phoneLogin');
    Route::get('logout', 'Auth/logout');
});

// 活动路由
Route::group('activity', function() {
    Route::get('index', 'Activity/index');
    Route::get('detail/:id', 'Activity/detail');
    Route::get('报名/:id', 'Activity/报名');
    Route::post('报名/:id', 'Activity/报名');
    Route::get('share/:id', 'Activity/share');
    Route::post('payNotify', 'Activity/payNotify');
});

// 用户路由
Route::group('user', function() {
    Route::get('center', 'User/center');
    Route::get('commissions', 'User/commissions');
    Route::get('team', 'User/team');
    Route::get('orders', 'User/orders');
    Route::get('profile', 'User/profile');
    Route::post('profile', 'User/profile');
    Route::post('generateInviteCode', 'User/generateInviteCode');
});

// 老师路由
Route::group('teacher', function() {
    Route::get('index', 'Teacher/index');
    Route::get('detail/:id', 'Teacher/detail');
    Route::post('evaluate', 'Teacher/evaluate');
    Route::post('like/:id', 'Teacher/like');
});

// 后台路由
Route::group('admin', function() {
    Route::get('login', 'Admin/login');
    Route::post('login', 'Admin/login');
    Route::get('index', 'Admin/index');
    Route::get('orders', 'Admin/orders');
    Route::get('insurances', 'Admin/insurances');
    Route::get('commissions', 'Admin/commissions');
    Route::get('activities', 'Admin/activities');
    Route::post('activities', 'Admin/activities');
    Route::get('teachers', 'Admin/teachers');
    Route::post('teachers', 'Admin/teachers');
    Route::get('users', 'Admin/users');
    Route::get('settings', 'Admin/settings');
    Route::post('settings', 'Admin/settings');
    Route::get('logout', 'Admin/logout');
});