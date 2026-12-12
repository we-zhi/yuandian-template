<?php
include('../confing/iwkmon.php');
if (!$islogin) {
    exit('{"code":-1,"msg":"请先登录"}');
}
if ($userrow['uid'] != 1) {
    exit('{"code":-1,"msg":"权限不足，需要管理员权限"}');
}
$smtp_config = [
    'smtp_host' => $conf['smtp_host'] ?? '',                    // SMTP主机，例如：smtp.qq.com
    'smtp_port' => intval($conf['smtp_port'] ?? 465),           // SMTP端口，SSL通常用465，TLS用587
    'smtp_secure' => $conf['smtp_secure'] ?? 'ssl',             // 加密方式：ssl 或 tls
    'smtp_user' => $conf['smtp_user'] ?? '',                    // SMTP用户名（邮箱地址）
    'smtp_pass' => $conf['smtp_pass'] ?? '',                    // SMTP密码或授权码
    'smtp_from' => $conf['smtp_from'] ?? '',                    // 发件人邮箱
    'smtp_from_name' => $conf['smtp_from_name'] ?? '系统邮件'   // 发件人名称
];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'save_config':
            $new_config = [
                'smtp_host' => trim($_POST['smtp_host'] ?? ''),
                'smtp_port' => intval($_POST['smtp_port'] ?? 465),
                'smtp_secure' => trim($_POST['smtp_secure'] ?? 'ssl'),
                'smtp_user' => trim($_POST['smtp_user'] ?? ''),
                'smtp_pass' => trim($_POST['smtp_pass'] ?? ''),
                'smtp_from' => trim($_POST['smtp_from'] ?? ''),
                'smtp_from_name' => trim($_POST['smtp_from_name'] ?? '系统邮件')
            ];
            
            // 基本验证
            if (empty($new_config['smtp_host'])) {
                exit('{"code":-1,"msg":"请输入SMTP主机"}');
            }
            if (empty($new_config['smtp_user'])) {
                exit('{"code":-1,"msg":"请输入SMTP用户名"}');
            }
            if (empty($new_config['smtp_pass'])) {
                exit('{"code":-1,"msg":"请输入SMTP密码"}');
            }
            if (empty($new_config['smtp_from'])) {
                exit('{"code":-1,"msg":"请输入发件人邮箱"}');
            }
            
            try {
                // 保存到数据库
                $config_fields = ['smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'smtp_pass', 'smtp_from', 'smtp_from_name'];
                
                foreach ($config_fields as $field) {
                    // 使用 REPLACE INTO 语句，如果存在则更新，不存在则插入
                    $sql = "REPLACE INTO `qingka_wangke_config` (`v`, `k`) VALUES (?, ?)";
                    $params = [$field, $new_config[$field]];
                    $DB->prepare_query($sql, $params);
                }
                
                exit('{"code":1,"msg":"SMTP配置保存成功"}');
            } catch (Exception $e) {
                exit('{"code":-1,"msg":"保存失败: ' . $e->getMessage() . '"}');
            }
            break;
            
        case 'test_smtp':
            $test_email = trim($_POST['test_email'] ?? '');
            if (empty($test_email) || !filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
                exit('{"code":-1,"msg":"请输入有效的测试邮箱"}');
            }
            
            if (empty($smtp_config['smtp_host'])) {
                exit('{"code":-1,"msg":"请先保存SMTP配置"}');
            }
            
            // 测试邮件发送
            $sendOk = false;
            $sendErr = '';
            try {
                // 检查PHPMailer是否存在
                $phpmailer_paths = [
                    __DIR__ . '/../PHPMailer/src/PHPMailer.php',           // 根目录下的PHPMailer
                    __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php', // Composer安装
                    __DIR__ . '/../../PHPMailer/src/PHPMailer.php',        // 上级目录
                    __DIR__ . '/PHPMailer/src/PHPMailer.php',              // 当前目录
                    __DIR__ . '/../assets/PHPMailer/src/PHPMailer.php',    // assets目录
                    __DIR__ . '/../lib/PHPMailer/src/PHPMailer.php'        // lib目录
                ];
                
                $phpmailer_found = false;
                $phpmailer_dir = '';
                $debug_info = [];
                
                foreach ($phpmailer_paths as $path) {
                    $debug_info[] = $path . ' - ' . (file_exists($path) ? '存在' : '不存在');
                    if (file_exists($path)) {
                        $phpmailer_dir = dirname($path);
                        try {
                            require_once $phpmailer_dir . '/PHPMailer.php';
                            require_once $phpmailer_dir . '/SMTP.php';
                            require_once $phpmailer_dir . '/Exception.php';
                            $phpmailer_found = true;
                            break;
                        } catch (Exception $e) {
                            $debug_info[] = "加载失败: " . $e->getMessage();
                        }
                    }
                }
                
                if (!$phpmailer_found) {
                    // PHPMailer未找到，显示调试信息
                    $sendErr = "PHPMailer未找到。搜索路径:\n" . implode("\n", $debug_info);
                    exit('{"code":-1,"msg":"PHPMailer未找到","error":"' . addslashes($sendErr) . '"}');
                } else {
                    $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
                    $mailer->SMTPDebug = 0;
                    
                    $mailer->isSMTP();
                    $mailer->Host = $smtp_config['smtp_host'];
                    $mailer->Port = $smtp_config['smtp_port'];
                    $mailer->SMTPSecure = $smtp_config['smtp_secure'];
                    $mailer->SMTPAuth = true;
                    $mailer->Username = $smtp_config['smtp_user'];
                    $mailer->Password = $smtp_config['smtp_pass'];
                    $mailer->Timeout = 10;
                
                    $mailer->CharSet = 'UTF-8';
                    $mailer->setFrom($smtp_config['smtp_from'], $smtp_config['smtp_from_name']);
                    $mailer->addAddress($test_email);
                    $mailer->Subject = 'SMTP配置测试邮件';
                    $mailer->isHTML(true);
                    $mailer->Body = '<h3>SMTP配置测试</h3><p>如果您收到这封邮件，说明SMTP配置正确！</p><p>测试时间：' . date('Y-m-d H:i:s') . '</p>';
                    $mailer->AltBody = 'SMTP配置测试 - 如果您收到这封邮件，说明SMTP配置正确！测试时间：' . date('Y-m-d H:i:s');
                    
                    $mailer->send();
                    $sendOk = true;
                }
            } catch (\Throwable $e) {
                $sendErr = $e->getMessage();
            }
            
            if ($sendOk) {
                exit('{"code":1,"msg":"测试邮件发送成功，请检查邮箱"}');
            } else {
                exit('{"code":-1,"msg":"测试邮件发送失败","error":"' . $sendErr . '"}');
            }
            break;
            
        default:
            exit('{"code":-1,"msg":"未知操作"}');
    }
}

// 如果没有POST请求，重定向到系统设置页面
header('Location: webest.php#smtppz');
exit();
?>