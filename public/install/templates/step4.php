<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>小学生研学网站 - 安装步骤4：安装完成</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            width: 90%;
            max-width: 600px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            background: #f5f5f5;
        }
        .step.completed {
            background: #4caf50;
            color: white;
        }
        .success {
            background: #e8f5e8;
            color: #2e7d32;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
        }
        .info {
            margin-bottom: 20px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .info h3 {
            margin-top: 0;
            color: #333;
        }
        .info p {
            margin: 5px 0;
        }
        .button-group {
            text-align: center;
            margin-top: 30px;
        }
        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            margin: 0 10px;
        }
        button:hover {
            background: #5a6fd8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>小学生研学网站安装</h1>
        
        <div class="step-indicator">
            <div class="step completed">环境检查</div>
            <div class="step completed">数据库配置</div>
            <div class="step completed">网站配置</div>
            <div class="step completed">安装完成</div>
        </div>
        
        <?php if (isset($success) && $success): ?>
            <div class="success">
                <h2>安装成功！</h2>
                <p>小学生研学网站已成功安装完成。</p>
            </div>
            
            <div class="info">
                <h3>访问信息</h3>
                <p><strong>前台地址：</strong> <a href="/" target="_blank">http://<?php echo $_SERVER['HTTP_HOST']; ?>/</a></p>
                <p><strong>后台地址：</strong> <a href="/admin/login" target="_blank">http://<?php echo $_SERVER['HTTP_HOST']; ?>/admin/login</a></p>
                <p><strong>管理员账号：</strong> <?php echo $_SESSION['site_config']['admin_user']; ?></p>
                <p><strong>管理员密码：</strong> <?php echo $_SESSION['site_config']['admin_pass']; ?></p>
            </div>
            
            <div class="info">
                <h3>后续操作</h3>
                <p>1. 登录后台，在设置中配置微信和阿里云短信相关参数</p>
                <p>2. 添加研学活动和带队老师</p>
                <p>3. 根据需要调整网站设置</p>
            </div>
            
            <div class="button-group">
                <a href="/" target="_blank"><button>访问前台</button></a>
                <a href="/admin/login" target="_blank"><button>登录后台</button></a>
            </div>
        <?php else: ?>
            <div class="error">
                <h2>安装失败</h2>
                <p>安装过程中出现错误：<?php echo isset($_SESSION['install_error']) ? $_SESSION['install_error'] : '未知错误'; ?></p>
                <p>请检查配置后重新安装。</p>
            </div>
            
            <div class="button-group">
                <a href="install.php?step=1"><button>重新安装</button></a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>