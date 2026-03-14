<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>小学生研学网站 - 安装步骤3：网站配置</title>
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
        .step.active {
            background: #667eea;
            color: white;
        }
        .step.completed {
            background: #4caf50;
            color: white;
        }
        form {
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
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
        }
        button:hover {
            background: #5a6fd8;
        }
        .back-link {
            display: inline-block;
            margin-right: 10px;
            color: #667eea;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>小学生研学网站安装</h1>
        
        <div class="step-indicator">
            <div class="step completed">环境检查</div>
            <div class="step completed">数据库配置</div>
            <div class="step active">网站配置</div>
            <div class="step">安装完成</div>
        </div>
        
        <h2>网站配置</h2>
        
        <form method="post" action="install.php?step=3">
            <div class="form-group">
                <label for="site_name">网站名称</label>
                <input type="text" id="site_name" name="site_name" value="小学生研学网站" required>
            </div>
            
            <div class="form-group">
                <label for="admin_user">管理员用户名</label>
                <input type="text" id="admin_user" name="admin_user" value="admin" required>
            </div>
            
            <div class="form-group">
                <label for="admin_pass">管理员密码</label>
                <input type="password" id="admin_pass" name="admin_pass" required>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="install.php?step=2" class="back-link">上一步</a>
                <button type="submit">进入下一步</button>
            </div>
        </form>
    </div>
</body>
</html>