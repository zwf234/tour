<?php
/**
 * 小学生研学网站安装脚本
 */

session_start();

// 安装步骤
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// 检查是否已安装
if (file_exists('../installed.lock')) {
    echo '<h1>网站已安装</h1>';
    echo '<p>如果需要重新安装，请删除 installed.lock 文件后再次访问本页面。</p>';
    exit;
}

// 步骤1：环境检查
if ($step == 1) {
    $errors = [];
    
    // 检查PHP版本
    if (version_compare(PHP_VERSION, '8.0.0', '<')) {
        $errors[] = 'PHP版本需要8.0.0或更高';
    }
    
    // 检查扩展
    $extensions = ['pdo', 'pdo_mysql', 'mbstring', 'curl', 'gd'];
    foreach ($extensions as $ext) {
        if (!extension_loaded($ext)) {
            $errors[] = '缺少PHP扩展：' . $ext;
        }
    }
    
    // 检查目录权限
    $dirs = ['../public', '../runtime', '../public/uploads'];
    foreach ($dirs as $dir) {
        if (!is_writable($dir)) {
            $errors[] = '目录 ' . $dir . ' 不可写';
        }
    }
    
    if (empty($errors)) {
        $_SESSION['step1_passed'] = true;
        $next_step = 2;
    } else {
        $next_step = 1;
    }
    
    include 'install/templates/step1.php';
}

// 步骤2：数据库配置
elseif ($step == 2) {
    if (!isset($_SESSION['step1_passed'])) {
        header('Location: install.php?step=1');
        exit;
    }
    
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $db_host = $_POST['db_host'];
        $db_port = $_POST['db_port'];
        $db_name = $_POST['db_name'];
        $db_user = $_POST['db_user'];
        $db_pass = $_POST['db_pass'];
        
        // 测试数据库连接
        try {
            $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $_SESSION['db_config'] = [
                'host' => $db_host,
                'port' => $db_port,
                'name' => $db_name,
                'user' => $db_user,
                'pass' => $db_pass
            ];
            
            $_SESSION['step2_passed'] = true;
            header('Location: install.php?step=3');
            exit;
        } catch (PDOException $e) {
            $error = '数据库连接失败：' . $e->getMessage();
        }
    }
    
    include 'install/templates/step2.php';
}

// 步骤3：网站配置
elseif ($step == 3) {
    if (!isset($_SESSION['step2_passed'])) {
        header('Location: install.php?step=2');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $_SESSION['site_config'] = [
            'site_name' => $_POST['site_name'],
            'admin_user' => $_POST['admin_user'],
            'admin_pass' => $_POST['admin_pass']
        ];
        
        $_SESSION['step3_passed'] = true;
        header('Location: install.php?step=4');
        exit;
    }
    
    include 'install/templates/step3.php';
}

// 步骤4：安装完成
elseif ($step == 4) {
    if (!isset($_SESSION['step3_passed'])) {
        header('Location: install.php?step=3');
        exit;
    }
    
    // 执行安装
    $success = install();
    
    if ($success) {
        // 创建安装锁文件
        file_put_contents('../installed.lock', date('Y-m-d H:i:s'));
        
        // 清理会话
        session_destroy();
    }
    
    include 'install/templates/step4.php';
}

/**
 * 执行安装
 */
function install() {
    try {
        // 获取配置
        $db_config = $_SESSION['db_config'];
        $site_config = $_SESSION['site_config'];
        
        // 连接数据库
        $dsn = "mysql:host={$db_config['host']};port={$db_config['port']};dbname={$db_config['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $db_config['user'], $db_config['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // 读取数据库文件
        $sql_file = '../database.sql';
        $sql = file_get_contents($sql_file);
        
        // 执行SQL语句，忽略表已存在的错误
        $sql_statements = explode(';', $sql);
        foreach ($sql_statements as $statement) {
            $statement = trim($statement);
            if ($statement) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    // 忽略表已存在的错误
                    if (strpos($e->getMessage(), 'Table already exists') === false) {
                        throw $e;
                    }
                }
            }
        }
        
        // 读取测试数据
        $test_sql_file = '../database_test.sql';
        if (file_exists($test_sql_file)) {
            $test_sql = file_get_contents($test_sql_file);
            $test_statements = explode(';', $test_sql);
            foreach ($test_statements as $statement) {
                $statement = trim($statement);
                if ($statement) {
                    try {
                        $pdo->exec($statement);
                    } catch (PDOException $e) {
                        // 忽略重复插入的错误
                        if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                            throw $e;
                        }
                    }
                }
            }
        }
        
        // 更新配置文件
        updateConfig($db_config, $site_config);
        
        return true;
    } catch (Exception $e) {
        $_SESSION['install_error'] = $e->getMessage();
        return false;
    }
}

/**
 * 更新配置文件
 */
function updateConfig($db_config, $site_config) {
    $env_content = "APP_DEBUG = false

[APP]
DEFAULT_TIMEZONE = Asia/Shanghai

[DATABASE]
TYPE = mysql
HOSTNAME = {$db_config['host']}
DATABASE = {$db_config['name']}
USERNAME = {$db_config['user']}
PASSWORD = {$db_config['pass']}
HOSTPORT = {$db_config['port']}
CHARSET = utf8mb4
DEBUG = false

[WECHAT]
APP_ID = your_app_id
APP_SECRET = your_app_secret
MCH_ID = your_mch_id
API_KEY = your_api_key

[ALIYUN]
SMS_ACCESS_KEY_ID = your_access_key_id
SMS_ACCESS_KEY_SECRET = your_access_key_secret
SMS_SIGN_NAME = your_sign_name
SMS_TEMPLATE_CODE = your_template_code

[PAY]
NOTIFY_URL = http://your_domain/api/pay/notify";
    
    file_put_contents('../.env', $env_content);
}
?>