<?php

namespace think {
    class App {
        public static function run() {
            // 简单的应用运行逻辑
            $controller = 'Index';
            $action = 'index';
            
            // 解析URL
            $path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '';
            $path = trim($path, '/');
            
            if ($path) {
                $parts = explode('/', $path);
                $controller = ucfirst($parts[0]);
                $action = isset($parts[1]) ? $parts[1] : 'index';
            }
            
            // 实例化控制器
            $controllerClass = 'app\\controller\\' . $controller;
            if (class_exists($controllerClass)) {
                $obj = new $controllerClass();
                if (method_exists($obj, $action)) {
                    return $obj->$action();
                }
            }
            
            // 返回404
            http_response_code(404);
            echo '404 Not Found';
        }
        
        public function send() {
            // 发送响应
        }
    }
    
    class Controller {
        protected function initialize() {
            // 初始化
        }
        
        protected function view($template = '', $data = []) {
            // 简单的视图渲染
            $viewPath = __DIR__ . '/../app/view/';
            $template = $template ?: 'index/index';
            $templateFile = $viewPath . $template . '.html';
            
            if (file_exists($templateFile)) {
                extract($data);
                include $templateFile;
            } else {
                echo 'View not found: ' . $templateFile;
            }
        }
        
        protected function redirect($url) {
            header('Location: ' . $url);
            exit;
        }
        
        protected function json($data) {
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
        
        public function __get($name) {
            if ($name === 'request') {
                return new \think\Request();
            }
            return null;
        }
    }
    
    class Request {
        public function controller() {
            return 'Index';
        }
        
        public function action() {
            return 'index';
        }
        
        public function param($name = null) {
            if ($name) {
                return isset($_REQUEST[$name]) ? $_REQUEST[$name] : null;
            }
            return $_REQUEST;
        }
    }
    
    namespace facade {
        class Route {
            public static function get($route, $action) {
                // 模拟路由注册
            }
            
            public static function post($route, $action) {
                // 模拟路由注册
            }
            
            public static function group($prefix, $callback) {
                // 模拟路由组
                call_user_func($callback);
            }
        }
        
        class Request {
            public static function isPost() {
                return $_SERVER['REQUEST_METHOD'] === 'POST';
            }
            
            public static function param($name = null) {
                if ($name) {
                    return isset($_REQUEST[$name]) ? $_REQUEST[$name] : null;
                }
                return $_REQUEST;
            }
            
            public static function post() {
                return $_POST;
            }
        }
        
        class Session {
            public static function get($name) {
                return isset($_SESSION[$name]) ? $_SESSION[$name] : null;
            }
            
            public static function set($name, $value) {
                $_SESSION[$name] = $value;
            }
            
            public static function delete($name) {
                unset($_SESSION[$name]);
            }
        }
    }
}

// 简单的自动加载实现
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class) . '.php';
    $paths = [
        __DIR__ . '/../app/',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path . $file)) {
            require $path . $file;
            return;
        }
    }
});

// 模拟session函数
if (!function_exists('session')) {
    function session($name = null, $value = null) {
        if ($name === null) {
            return $_SESSION;
        } elseif ($value === null) {
            return isset($_SESSION[$name]) ? $_SESSION[$name] : null;
        } else {
            $_SESSION[$name] = $value;
            return $value;
        }
    }
}

// 模拟app\model\User类
namespace app\model {
    class User {
        public static function find($id) {
            // 模拟查找用户
            return (object)[
                'id' => $id,
                'name' => 'Test User',
                'phone' => '13800138000',
                'openid' => 'test_openid',
                'invite_code' => 'TESTCODE',
                'parent_id' => 0
            ];
        }
    }
}

// 启动会话
session_start();