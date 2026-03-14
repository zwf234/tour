<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>小学生研学网站 - 安装步骤1：环境检查</title>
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
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .success {
            background: #e8f5e8;
            color: #2e7d32;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .check-item {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
        }
        .check-item.success {
            background: #e8f5e8;
            color: #2e7d32;
        }
        .check-item.error {
            background: #ffebee;
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>小学生研学网站安装</h1>
        
        <div class="step-indicator">
            <div class="step active">环境检查</div>
            <div class="step">数据库配置</div>
            <div class="step">网站配置</div>
            <div class="step">安装完成</div>
        </div>
        
        <h2>环境检查</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h3>检查失败：</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="success">
                <h3>检查通过：</h3>
                <div class="check-item success">PHP版本：<?php echo PHP_VERSION; ?> (满足要求)</div>
                <div class="check-item success">所需扩展：全部已安装</div>
                <div class="check-item success">目录权限：全部可写</div>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <form method="post" action="install.php?step=2">
                <button type="submit" <?php if (!empty($errors)) echo 'disabled'; ?>>进入下一步</button>
            </form>
        </div>
    </div>
</body>
</html>