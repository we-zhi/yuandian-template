<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 安装锁：安装成功后写入 install.lock，防止被重复安装覆盖数据
// 安全修复 2026-11-25：移除 ?force 参数旁路，重装必须物理删除锁文件与 db.php
$lockFile = __DIR__ . '/install.lock';
if (file_exists($lockFile)) {
    header('Content-Type: text/html; charset=UTF-8');
    die('系统已安装。如需重新安装，请先删除 install/install.lock 与 confing/db.php。');
}
if (file_exists('../confing/db.php')) {
    die('系统已安装，如需重新安装请删除 confing/db.php 文件');
}
if (isset($_POST['action'])) {
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    
    try {
        switch ($_POST['action']) {
            case 'check_env':
                $result = checkEnvironment();
                break;
            case 'cleanup_rewrite_probe':
                $result = cleanupRewriteProbe($_POST);
                break;
            case 'test_db':
                $result = testDatabase($_POST);
                break;
            case 'install':
                $result = installSystem($_POST);
                break;
            default:
                $result = ['status' => false, 'message' => '未知操作'];
        }
        
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => '服务器错误: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    } catch (Error $e) {
        echo json_encode(['status' => false, 'message' => '服务器错误: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
function checkEnvironment() {
    $result = [
        'php_version' => ['status' => false, 'message' => ''],
        'mysql_version' => ['status' => false, 'message' => ''],
        'redis_status' => ['status' => false, 'message' => ''],
        'extensions' => []
    ];
    $phpVersion = PHP_VERSION;
    if (version_compare($phpVersion, '7.3.0', '>=')) {
        $result['php_version'] = ['status' => true, 'message' => "PHP {$phpVersion} (满足要求)"];
    } else {
        $result['php_version'] = ['status' => false, 'message' => "PHP {$phpVersion} (需要 >= 7.3.0)"];
    }
    if (function_exists('mysqli_connect')) {
        try {
            $mysqli = @new mysqli('localhost', 'root', '', '', 3306);
            if (!$mysqli->connect_error) {
                $version = $mysqli->server_info;
                $mysqli->close();
                if (version_compare($version, '5.6.0', '>=')) {
                    $result['mysql_version'] = ['status' => true, 'message' => "MySQL {$version} (满足要求)"];
                } else {
                    $result['mysql_version'] = ['status' => false, 'message' => "MySQL {$version} (需要 >= 5.6.0)"];
                }
            } else {
                $result['mysql_version'] = ['status' => true, 'message' => 'MySQL扩展可用 (无法获取版本)'];
            }
        } catch (Exception $e) {
            $result['mysql_version'] = ['status' => true, 'message' => 'MySQL扩展可用 (无法获取版本)'];
        }
    } else {
        $result['mysql_version'] = ['status' => false, 'message' => 'MySQL扩展不可用'];
    }
    if (class_exists('Redis')) {
        $result['redis_status'] = ['status' => true, 'message' => 'Redis扩展可用'];
    } else {
        $result['redis_status'] = ['status' => false, 'message' => 'Redis扩展不可用'];
    }
    $requiredExtensions = ['opcache', 'redis'];
    foreach ($requiredExtensions as $ext) {
        if ($ext === 'opcache') {
            $opcacheLoaded = false;
            $opcacheMessage = '';
            if (extension_loaded('Zend OPcache') || extension_loaded('opcache')) {
                $opcacheLoaded = true;
                $opcacheMessage = '已安装';
            }
            if (!$opcacheLoaded && function_exists('opcache_get_status')) {
                $opcacheLoaded = true;
                $opcacheMessage = '已安装 (通过函数检测)';
            }
            if (!$opcacheLoaded && ini_get('opcache.enable')) {
                $opcacheLoaded = true;
                $opcacheMessage = '已安装 (通过配置检测)';
            }
            
            if ($opcacheLoaded) {
                $result['extensions'][$ext] = ['status' => true, 'message' => $opcacheMessage];
            } else {
                $result['extensions'][$ext] = ['status' => false, 'message' => '未安装'];
            }
        } else {
            if (extension_loaded($ext)) {
                $result['extensions'][$ext] = ['status' => true, 'message' => '已安装'];
            } else {
                $result['extensions'][$ext] = ['status' => false, 'message' => '未安装'];
            }
        }
    }
    
    $result['rewrite'] = prepareRewriteProbe();
    
    return $result;
}
function prepareRewriteProbe() {
    foreach (glob(__DIR__ . '/rewrite-probe-*.php') ?: [] as $stale) {
        @unlink($stale);
    }

    $probeFile = 'rewrite-probe-' . substr(md5(uniqid('', true)), 0, 12) . '.php';
    $probeName = basename($probeFile, '.php');
    $probePath = __DIR__ . '/' . $probeFile;
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/install/'));
    $probePathUrl = rtrim($scriptDir, '/') . '/' . $probeName;

    if (@file_put_contents($probePath, 'ok') === false) {
        return [
            'status' => false,
            'configured' => false,
            'message' => '无法写入伪静态检测文件，请检查 install 目录权限',
            'rule' => rewriteRuleText()
        ];
    }

    return [
        'status' => false,
        'configured' => false,
        'probe_name' => $probeName,
        'probe_path' => $probePathUrl,
        'message' => '未检测到伪静态配置',
        'rule' => rewriteRuleText()
    ];
}
function cleanupRewriteProbe($data) {
    $name = isset($data['probe_name']) ? (string)$data['probe_name'] : '';
    if (!preg_match('/^rewrite-probe-[a-f0-9]{12}$/', $name)) {
        return ['status' => false, 'message' => '无效的检测文件'];
    }
    @unlink(__DIR__ . '/' . $name . '.php');
    return ['status' => true, 'message' => '已清理'];
}
function rewriteRuleText() {
    return "location / {\n    try_files \$uri \$uri/ \$uri.php\$is_args\$args;\n}";
}
function testDatabase($data) {
    $host = $data['db_host'] ?? 'localhost';
    $port = $data['db_port'] ?? '3306';
    $username = $data['db_username'] ?? '';
    $password = $data['db_password'] ?? '';
    $database = $data['db_database'] ?? '';
    
    try {
        $mysqli = new mysqli($host, $username, $password, '', $port);
        
        if ($mysqli->connect_error) {
            $errorMsg = $mysqli->connect_error;
            if (strpos($errorMsg, 'Access denied') !== false) {
                return ['status' => false, 'message' => '数据库用户名或密码错误'];
            } elseif (strpos($errorMsg, 'Unknown database') !== false) {
                return ['status' => false, 'message' => '数据库不存在'];
            } elseif (strpos($errorMsg, 'Can\'t connect') !== false) {
                return ['status' => false, 'message' => '无法连接到数据库服务器，请检查主机地址和端口'];
            } else {
                return ['status' => false, 'message' => '数据库连接失败: ' . $errorMsg];
            }
        }
        $result = $mysqli->query("SHOW DATABASES LIKE '{$database}'");
        if ($result->num_rows == 0) {
            if (!$mysqli->query("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                return ['status' => false, 'message' => '创建数据库失败: ' . $mysqli->error];
            }
        }
        
        $mysqli->close();
        return ['status' => true, 'message' => '数据库连接成功'];
        
    } catch (Exception $e) {
        return ['status' => false, 'message' => '数据库连接失败: ' . $e->getMessage()];
    }
}
function normalizeAdminAccount($account) {
    if ($account === '') return '';
    $account = trim($account);
    if (stripos($account, '@qq.com') === false) {
        if (strpos($account, '@') !== false) {
            if (substr_compare($account, '@qq.com', -8, 8, true) !== 0) {
                $accountParts = explode('@', $account, 2);
                $account = $accountParts[0] . '@qq.com';
            }
        } else {
            $account .= '@qq.com';
        }
    }
    return strtolower($account);
}
function installSystem($data) {
    $host = $data['db_host'] ?? 'localhost';
    $port = $data['db_port'] ?? '3306';
    $username = $data['db_username'] ?? '';
    $password = $data['db_password'] ?? '';
    $database = $data['db_database'] ?? '';
    $rawAdminAccount = trim($data['admin_account'] ?? '');
    $adminAccount = normalizeAdminAccount($rawAdminAccount);
    $adminPassword = $data['admin_password'] ?? '';
    
    if ($adminAccount === '' || $adminPassword === '') {
        return ['status' => false, 'message' => '请填写管理员账号与密码'];
    }
    if (strlen($adminPassword) < 6) {
        return ['status' => false, 'message' => '管理员密码至少需要6位'];
    }
    if (!filter_var($adminAccount, FILTER_VALIDATE_EMAIL) && !preg_match('/^[\w\-@.]+$/u', $adminAccount)) {
        return ['status' => false, 'message' => '管理员账号只能包含字母、数字及常见符号或邮箱'];
    }
    
    try {
        $mysqli = new mysqli($host, $username, $password, $database, $port);
        $mysqli->set_charset('utf8mb4');
        
        if ($mysqli->connect_error) {
            return ['status' => false, 'message' => '数据库连接失败: ' . $mysqli->connect_error];
        }
        $sqlFile = __DIR__ . '/database.sql';
        if (!file_exists($sqlFile)) {
            return ['status' => false, 'message' => '数据库文件不存在'];
        }
        
        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            return ['status' => false, 'message' => '读取数据库文件失败'];
        }
        $statements = explode(';', $sql);
        $successCount = 0;
        $errorCount = 0;
        $totalStatements = 0;
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement) && strpos($statement, '--') !== 0) {
                $totalStatements++;
            }
        }
        
        $currentStatement = 0;
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (empty($statement) || strpos($statement, '--') === 0) {
                continue;
            }
            
            $currentStatement++;
            $tableName = '';
            if (preg_match('/CREATE TABLE `?([^`\s]+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
            } elseif (preg_match('/INSERT INTO `?([^`\s]+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
            }
            
            if ($mysqli->query($statement)) {
                $successCount++;
                if ($tableName) {
                    error_log("Success: Created/Inserted into table: {$tableName}");
                }
            } else {
                $errorCount++;
                error_log("SQL Error: " . $mysqli->error . " SQL: " . substr($statement, 0, 100) . "...");
            }
        }

        createAdminUser($mysqli, $adminAccount, $adminPassword);
        $configContent = generateConfigFile($host, $port, $username, $password, $database);
        $configPath = '../confing/db.php';
        
        if (file_put_contents($configPath, $configContent) === false) {
            return ['status' => false, 'message' => '创建配置文件失败'];
        }

        // 写入安装锁，防止重复安装覆盖数据
        @file_put_contents(__DIR__ . '/install.lock', date('Y-m-d H:i:s') . " installed\n");

        $mysqli->close();
        
        return [
            'status' => true, 
            'message' => "安装完成！成功执行 {$successCount} 条SQL语句" . ($errorCount > 0 ? "，{$errorCount} 条失败" : '') . "，共处理 {$totalStatements} 条语句",
            'admin_info' => [
                'account' => $adminAccount,
                'password' => $adminPassword,
                'second_password' => '见 confing/db.php 中的 $verification'
            ]
        ];
        
    } catch (Exception $e) {
        return ['status' => false, 'message' => '安装失败: ' . $e->getMessage()];
    }
}
function createAdminUser($mysqli, $account, $password) {
    if (!$mysqli->query("TRUNCATE TABLE `qingka_wangke_user`")) {
        $mysqli->query("DELETE FROM `qingka_wangke_user`");
        $mysqli->query("ALTER TABLE `qingka_wangke_user` AUTO_INCREMENT = 1");
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    if ($hashedPassword === false) {
        throw new Exception('管理员密码加密失败');
    }

    try {
        $randomKey = bin2hex(random_bytes(16));
    } catch (Exception $e) {
        $randomKey = md5(uniqid((string)mt_rand(), true));
    }

    $uuid = 1;

    $name = '管理员';
    $empty = '';
    $money = 3000.00;
    $coin = 3000.00;
    $zcz = '5000';
    $addprice = '0.20';
    $yqm = '';
    $yqprice = '0';
    $notice = '';
    $tuisongtoken = '';
    $now = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $grade = 'admin';
    $active = '1';
    $khqx = 0;
    $userSettings = '{}';

    $stmt = $mysqli->prepare("INSERT INTO `qingka_wangke_user` (`uuid`,`user`,`pass`,`name`,`qq_openid`,`nickname`,`faceimg`,`money`,`coin`,`zcz`,`addprice`,`key`,`yqm`,`yqprice`,`notice`,`tuisongtoken`,`addtime`,`endtime`,`ip`,`grade`,`active`,`khqx`,`user_settings`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    if (!$stmt) {
        throw new Exception('管理员创建失败: ' . $mysqli->error);
    }

    $types = 'issssssddsd' . str_repeat('s', 10) . 'is';
    if (!$stmt->bind_param(
        $types,
        $uuid,
        $account,
        $hashedPassword,
        $name,
        $empty,
        $empty,
        $empty,
        $money,
        $coin,
        $zcz,
        $addprice,
        $randomKey,
        $yqm,
        $yqprice,
        $notice,
        $tuisongtoken,
        $now,
        $now,
        $ip,
        $grade,
        $active,
        $khqx,
        $userSettings
    )) {
        $stmt->close();
        throw new Exception('管理员创建失败: ' . $stmt->error);
    }

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        throw new Exception('管理员创建失败: ' . $error);
    }

    $stmt->close();
    return true;
}
function generateConfigFile($host, $port, $username, $password, $database) {
    // 安全二次验证密码 SYS_KEY：每次安装随机生成，避免全站同一密钥
    $verification = bin2hex(random_bytes(16));
    return "<?php
/**
 * 数据库配置文件
 * 由安装程序自动生成
 */
\$host = '{$host}'; 
\$port = {$port}; 
\$user = '{$username}'; //数据库用户名
\$dbname = '{$database}';  //数据库名
\$pwd = '{$password}';  //密码
\$verification='{$verification}';//安全二次验证密码（随机生成，勿泄露）
?>";
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网课系统 - 安装程序</title>
    <!-- 安装程序依赖：全部本地化，避免 CDN 超时导致安装页白屏 -->
    <link rel="stylesheet" href="../assets/css/element.css"/>
    <script src="../assets/js/vue.min.js"></script>
    <script src="../assets/js/element.js"></script>
    <style>
        :root {
            --primary: #409eff;
            --success: #67c23a;
            --danger: #f56c6c;
            --muted: #909399;
            --card-radius: 0;
            --card-shadow: 0 14px 40px rgba(31, 45, 61, 0.08);
            --bg: #eef2f7;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            font-family: 'Source Han Sans', 'PingFang SC', 'Microsoft YaHei', sans-serif;
            margin: 0;
            color: #303133;
            line-height: 1.6;
            background: var(--bg);
            min-height: 100vh;
            overflow-x: hidden;
            scrollbar-width: none;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            width: 0;
            height: 0;
        }
        *::-webkit-scrollbar {
            width: 0;
            height: 0;
        }
        #app {
            min-height: 100vh;
            background: linear-gradient(180deg, #f9fbff 0%, #eef2f7 100%);
        }
        .container {
            width: min(1200px, 100%);
            margin: 0 auto;
            padding: 48px 24px 80px;
        }
        .page-title {
            text-align: center;
            margin-bottom: 32px;
        }
        .page-title h1 {
            margin: 0 0 8px;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 600;
            color: #1f2d3d;
        }
        .page-title p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }
        .el-steps {
            margin-bottom: 32px;
        }
        .el-step__title {
            font-size: 14px;
            font-weight: 500;
        }
        .step-card {
            border-radius: var(--card-radius);
            border: 1px solid #ebeef5;
            box-shadow: var(--card-shadow);
            margin-bottom: 28px;
        }
        .step-card .el-card__header {
            border-bottom: 1px solid #f2f4f8;
            padding: 20px 24px;
        }
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2d3d;
        }
        .step-card .el-card__body {
            padding: 24px;
        }
        .check-item,
        .extension-item {
            background: #f9fbff;
            border-radius: 0;
            padding: 20px;
            border: 1px solid #edf0f7;
            text-align: center;
            transition: transform 0.2s ease, border-color 0.2s ease;
            margin-bottom: 16px;
        }
        .check-item:hover,
        .extension-item:hover {
            transform: translateY(-2px);
            border-color: #d8e8ff;
        }
        .step-actions {
            margin-top: 10px;
            padding-top: 20px;
            border-top: 1px solid #f0f2f5;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            flex-wrap: nowrap;
            align-items: center;
        }
        .step-actions .el-button {
            min-width: 110px;
        }
        .el-form-item__label {
            font-weight: 600;
            color: #303133;
        }
        .admin-tip {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }
        .rewrite-guide {
            margin-bottom: 24px;
            padding: 18px 20px;
            background: #fff7e6;
            border: 1px solid #ffd591;
            border-radius: 0;
        }
        .rewrite-guide h3 {
            margin: 0 0 10px;
            color: #d48806;
            font-size: 17px;
        }
        .rewrite-guide p {
            margin: 0 0 10px;
            color: #8c5b00;
            line-height: 1.7;
        }
        .rewrite-guide pre {
            margin: 0 0 10px;
            padding: 14px 16px;
            background: #1f2d3d;
            color: #e6f7ff;
            border-radius: 0;
            font-family: Monaco, Menlo, Consolas, monospace;
            font-size: 13px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-all;
        }
        .rewrite-guide .rewrite-note {
            margin: 0;
            font-size: 13px;
            color: #8c5b00;
        }
        .section-title {
            margin: 12px 0 24px;
            font-weight: 600;
            color: #1f2d3d;
            border-left: 4px solid var(--primary);
            padding-left: 12px;
        }
        .install-progress {
            margin: 10px 0 30px;
        }
        .el-progress-bar__outer {
            border-radius: 0;
            height: 10px;
            background-color: #eff2f6;
        }
        .el-progress-bar__inner {
            border-radius: 0;
            background-color: var(--primary);
        }
        .install-details {
            margin-top: 18px;
            background: #f8fbff;
            border-radius: 0;
            padding: 16px 20px;
            border: 1px solid #e3eaf5;
        }
        .install-details p {
            margin: 6px 0;
        }
        .install-details strong {
            color: #1f2d3d;
        }
        .status-hint {
            margin-top: 10px;
            color: var(--muted);
            font-size: 13px;
        }
        .result-panel {
            text-align: center;
            padding: 10px 0 20px;
        }
        .result-panel h2 {
            font-size: clamp(22px, 2.5vw, 30px);
            margin-bottom: 10px;
            color: #1f2d3d;
        }
        .result-panel p {
            margin: 0;
            color: var(--muted);
        }
        .admin-info {
            margin: 24px auto;
            background: #f5fbff;
            border-radius: 0;
            padding: 20px;
            border: 1px solid #e0f2ff;
            max-width: 520px;
        }
        .admin-info p {
            margin: 10px 0;
            font-size: 15px;
        }
        .admin-info p strong {
            color: #1f2d3d;
        }
        .result-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .install-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 16px;
        }
        .install-modal__mask {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(2px);
        }
        .install-modal__panel {
            position: relative;
            background: #fff;
            border-radius: 0;
            width: min(460px, calc(100vw - 32px));
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            overflow: hidden;
            animation: modal-pop 0.2s ease;
        }
        .install-modal__header {
            padding: 18px 20px 10px;
            font-weight: 600;
            font-size: 18px;
            color: #1f2d3d;
        }
        .install-modal__body {
            padding: 10px 20px 20px;
            overflow-y: auto;
            line-height: 1.7;
            color: #606266;
            font-size: 15px;
        }
        .install-modal__footer {
            padding: 14px 20px 20px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-wrap: wrap;
            border-top: 1px solid #f2f4f8;
        }
        .install-modal__footer .el-button {
            min-width: 120px;
        }
        @keyframes modal-pop {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @media (max-width: 768px) {
            .install-modal {
                padding: 12px;
            }
            .install-modal__panel {
                width: calc(100vw - 20px);
                max-height: calc(100vh - 20px);
            }
            .install-modal__header {
                padding: 14px 16px 8px;
                font-size: 16px;
            }
            .install-modal__body {
                padding: 10px 16px 16px;
                font-size: 14px;
            }
            .install-modal__footer {
                padding: 12px 16px 16px;
                flex-direction: column;
            }
            .install-modal__footer .el-button {
                width: 100%;
            }
        }
        @media (max-width: 1024px) {
            .container {
                padding: 32px 20px 60px;
            }
            .step-card .el-card__body {
                padding: 20px;
            }
        }
        @media (max-width: 768px) {
            .container {
                padding: 24px 16px 50px;
            }
            .step-card {
                margin-bottom: 20px;
            }
            .el-steps {
                margin-bottom: 24px;
            }
            .step-actions .el-button {
                flex: 1;
                min-width: 0;
            }
            .step-actions {
                justify-content: space-between;
            }
        }
        @media (max-width: 480px) {
            .page-title {
                margin-bottom: 24px;
            }
            .step-card .el-card__body {
                padding: 16px;
            }
            .check-item,
            .extension-item {
                padding: 14px;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="container">
            <div class="page-title">
                <h1>网课系统安装程序</h1>
                <p>请按照提示逐步完成部署，系统将自动处理所需配置</p>
            </div>
            <el-steps :active="currentStep" finish-status="success" align-center>
                <el-step title="伪静态与环境检查"></el-step>
                <el-step title="数据库配置"></el-step>
                <el-step title="安装系统"></el-step>
                <el-step title="安装完成"></el-step>
            </el-steps>
            <el-card v-show="currentStep === 0" class="step-card">
                <div slot="header">
                    <span class="card-title">环境检查</span>
                </div>
                
                <div v-if="!checking && envCheck.rewrite && !envCheck.rewrite.configured" class="rewrite-guide">
                    <h3>请先配置伪静态</h3>
                    <p>未检测到伪静态规则，安装无法继续。请在宝塔面板打开「网站 → 设置 → 伪静态」，粘贴以下规则并保存后重新检测：</p>
                    <pre>{{ envCheck.rewrite && envCheck.rewrite.rule }}</pre>
                    <p class="rewrite-note">Apache 请配置等价的重写规则。规则生效后，再点击“重新检查环境”。</p>
                </div>

                <div style="margin-bottom: 20px;">
                    <h3>基础环境</h3>
                    <el-row :gutter="20">
                        <el-col :xs="24" :sm="8" :md="8" :lg="8" :xl="8">
                            <div class="check-item">
                                <div style="font-weight: 600; margin-bottom: 8px;">PHP版本</div>
                                <el-tag :type="envCheck.php_version.status ? 'success' : 'danger'">
                                    {{ envCheck.php_version.message }}
                                </el-tag>
                            </div>
                        </el-col>
                        <el-col :xs="24" :sm="8" :md="8" :lg="8" :xl="8">
                            <div class="check-item">
                                <div style="font-weight: 600; margin-bottom: 8px;">MySQL版本</div>
                                <el-tag :type="envCheck.mysql_version.status ? 'success' : 'danger'">
                                    {{ envCheck.mysql_version.message }}
                                </el-tag>
                            </div>
                        </el-col>
                        <el-col :xs="24" :sm="8" :md="8" :lg="8" :xl="8">
                            <div class="check-item">
                                <div style="font-weight: 600; margin-bottom: 8px;">Redis扩展</div>
                                <el-tag :type="envCheck.redis_status.status ? 'success' : 'danger'">
                                    {{ envCheck.redis_status.message }}
                                </el-tag>
                            </div>
                        </el-col>
                        <el-col :xs="24" :sm="8" :md="8" :lg="8" :xl="8">
                            <div class="check-item">
                                <div style="font-weight: 600; margin-bottom: 8px;">伪静态</div>
                                <el-tag :type="envCheck.rewrite && envCheck.rewrite.status ? 'success' : 'danger'">
                                    {{ envCheck.rewrite && envCheck.rewrite.message }}
                                </el-tag>
                            </div>
                        </el-col>
                    </el-row>
                </div>

                <div style="margin-bottom: 20px;">
                    <h3>PHP扩展检查</h3>
                    <el-row :gutter="20">
                        <el-col :xs="24" :sm="8" :md="8" :lg="8" :xl="8" v-for="(status, ext) in envCheck.extensions" :key="ext">
                            <div class="extension-item">
                                <div style="font-weight: 600; margin-bottom: 8px;">{{ ext }}</div>
                                <el-tag :type="status.status ? 'success' : 'danger'">
                                    {{ status.status ? '✓' : '✗' }}
                                </el-tag>
                            </div>
                        </el-col>
                    </el-row>
                </div>

                <div class="step-actions">
                    <el-button type="primary" @click="checkEnvironment" :loading="checking">
                        重新检查环境
                    </el-button>
                    <el-button type="success" @click="nextStep" :disabled="!canProceed">
                        下一步
                    </el-button>
                </div>
            </el-card>
            <el-card v-show="currentStep === 1" class="step-card">
                <div slot="header">
                    <span class="card-title">数据库配置</span>
                </div>

                <el-form :model="dbForm" :rules="dbRules" ref="dbForm" label-width="120px" label-position="top">
                    <el-row :gutter="20">
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="数据库主机" prop="db_host">
                                <el-input v-model="dbForm.db_host" placeholder="localhost"></el-input>
                            </el-form-item>
                        </el-col>
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="端口" prop="db_port">
                                <el-input-number v-model="dbForm.db_port" :min="1" :max="65535" style="width: 100%;"></el-input-number>
                            </el-form-item>
                        </el-col>
                    </el-row>
                    <el-row :gutter="20">
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="用户名" prop="db_username">
                                <el-input v-model="dbForm.db_username" placeholder="请输入数据库用户名"></el-input>
                            </el-form-item>
                        </el-col>
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="密码" prop="db_password">
                                <el-input v-model="dbForm.db_password" type="password" placeholder="请输入数据库密码"></el-input>
                            </el-form-item>
                        </el-col>
                    </el-row>
                    <el-form-item label="数据库名" prop="db_database">
                        <el-input v-model="dbForm.db_database" placeholder="请输入数据库名"></el-input>
                    </el-form-item>
                </el-form>

                <div class="section-title">管理员账号</div>
                <el-form :model="adminForm" :rules="adminRules" ref="adminForm" label-width="120px" label-position="top">
                    <el-form-item label="管理员账号" prop="admin_account">
                        <el-input v-model="adminForm.admin_account" placeholder="请输入管理员账号（支持邮箱或常用字符）"></el-input>
                    </el-form-item>
                    <el-row :gutter="20">
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="管理员密码" prop="admin_password">
                                <el-input v-model="adminForm.admin_password" type="password" placeholder="至少6位，建议包含字母和数字"></el-input>
                            </el-form-item>
                        </el-col>
                        <el-col :xs="24" :sm="12" :md="12" :lg="12" :xl="12">
                            <el-form-item label="确认管理员密码" prop="admin_password_confirm">
                                <el-input v-model="adminForm.admin_password_confirm" type="password" placeholder="请再次输入管理员密码"></el-input>
                            </el-form-item>
                        </el-col>
                    </el-row>
                    <p class="admin-tip">管理员密码仅用于首次登录，请妥善保存。</p>
                </el-form>

                <div class="step-actions">
                    <el-button @click="prevStep">
                        上一步
                    </el-button>
                    <el-button type="info" @click="testDatabase" :loading="testing">
                        测试连接
                    </el-button>
                    <el-button type="success" @click="nextStep" :disabled="!dbTested">
                        下一步
                    </el-button>
                </div>
            </el-card>
            <el-card v-show="currentStep === 2" class="step-card">
                <div slot="header">
                    <span class="card-title">安装系统</span>
                </div>

                <div class="install-progress">
                    <el-progress :percentage="installProgress" :status="installStatus"></el-progress>
                    <div class="install-details">
                        <p><strong>当前步骤:</strong> {{ currentInstallStep }}</p>
                        <p><strong>执行状态:</strong> {{ installMessage }}</p>
                        <p class="status-hint" v-if="installFinished">安装已完成，如需再次执行请返回上一步重新校验配置。</p>
                    </div>
                </div>

                <div class="step-actions">
                    <el-button @click="prevStep" :disabled="installing">
                        上一步
                    </el-button>
                    <el-button type="success" @click="handleInstallClick" :loading="installing" :disabled="installing || installFinished">
                        开始安装
                    </el-button>
                </div>
            </el-card>
            <el-card v-show="currentStep === 3" class="step-card">
                <div slot="header">
                    <span class="card-title">安装完成</span>
                </div>

                <div class="result-panel">
                    <h2>安装成功</h2>
                    <p>系统已成功部署，您可以立即登录后台</p>
                    <div class="admin-info" v-if="adminInfo">
                        <h3 style="margin-top: 0; color: #1f2d3d;">管理员登录信息</h3>
                        <p v-if="displayAdminAccount"><strong>管理员账号：</strong>{{ displayAdminAccount }}</p>
                        <p v-else><strong>管理员账号：</strong>{{ adminInfo.account }}</p>
                        <p><strong>管理员密码：</strong>{{ adminInfo.password }}</p>
                    </div>
                    <div class="result-actions">
                        <el-button type="primary" @click="goToSystem">进入系统</el-button>
                        <el-button @click="currentStep = 1">返回配置</el-button>
                    </div>
                </div>
            </el-card>

            <div class="install-modal" v-if="authorDialogVisible">
                <div class="install-modal__mask"></div>
                <div class="install-modal__panel" role="dialog" aria-modal="true" aria-label="使用说明">
                    <div class="install-modal__header">使用说明</div>
                    <div class="install-modal__body">
                        <p style="color:#909399;font-size:13px;line-height:1.9;margin:0;">
                            本安装程序已停更，不再提供官方维护与技术支持。<br>
                            后续版本与二开更新由源点论坛维护，可前往
                            <a href="http://bbs.oeon.cc" target="_blank" rel="noopener"
                               style="color:#909399;text-decoration:underline;">源点论坛</a>
                            查看。
                        </p>
                    </div>
                    <div class="install-modal__footer">
                        <el-button type="primary" @click="authorDialogVisible = false">我已了解</el-button>
                    </div>
                </div>
            </div>

            <div class="install-modal" v-if="confirmNewDbDialogVisible">
                <div class="install-modal__mask"></div>
                <div class="install-modal__panel" role="dialog" aria-modal="true" aria-label="数据库初始化确认">
                    <div class="install-modal__header">数据库初始化确认</div>
                    <div class="install-modal__body">
                        <p>请确认当前填写的数据库为 <strong>全新且未包含旧数据</strong> 的数据库。</p>
                        <p>安装过程将创建必要的数据表并写入初始数据，若数据库内存在旧数据可能导致无法正常使用。</p>
                        <p>若您已确认数据库为全新状态，请点击下方按钮继续安装。</p>
                    </div>
                    <div class="install-modal__footer">
                        <el-button @click="confirmNewDbDialogVisible = false">返回检查</el-button>
                        <el-button type="primary" @click="confirmNewDatabase" :loading="installing">确认全新数据库</el-button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        new Vue({
            el: '#app',
            data() {
                const validateAdminAccount = (rule, value, callback) => {
                    if (!value) {
                        return callback(new Error('请输入管理员账号'));
                    }
                    const pattern = /^[\w\-@.]+$/u;
                    if (!pattern.test(value)) {
                        return callback(new Error('管理员账号仅支持字母、数字及常见符号或邮箱'));
                    }
                    callback();
                };
                const validateAdminPassword = (rule, value, callback) => {
                    if (!value) {
                        return callback(new Error('请输入管理员密码'));
                    }
                    if (value.length < 6) {
                        return callback(new Error('管理员密码至少需要6位'));
                    }
                    callback();
                };
                const validateAdminPasswordConfirm = (rule, value, callback) => {
                    if (!value) {
                        return callback(new Error('请再次输入管理员密码'));
                    }
                    if (value !== this.adminForm.admin_password) {
                        return callback(new Error('两次输入的密码不一致'));
                    }
                    callback();
                };
                return {
                    currentStep: 0,
                    envCheck: {
                        php_version: { status: false, message: '检查中...' },
                        mysql_version: { status: false, message: '检查中...' },
                        redis_status: { status: false, message: '检查中...' },
                        extensions: {}
                    },
                    checking: false,
                    dbForm: {
                        db_host: 'localhost',
                        db_port: 3306,
                        db_username: '',
                        db_password: '',
                        db_database: ''
                    },
                    dbRules: {
                        db_host: [{ required: true, message: '请输入数据库主机', trigger: 'blur' }],
                        db_port: [{ required: true, message: '请输入端口号', trigger: 'blur' }],
                        db_username: [{ required: true, message: '请输入数据库用户名', trigger: 'blur' }],
                        db_database: [{ required: true, message: '请输入数据库名', trigger: 'blur' }]
                    },
                    adminForm: {
                        admin_account: '',
                        admin_password: '',
                        admin_password_confirm: ''
                    },
                    adminRules: {
                        admin_account: [
                            { required: true, message: '请输入管理员账号', trigger: 'blur' },
                            { validator: validateAdminAccount, trigger: 'blur' }
                        ],
                        admin_password: [
                            { validator: validateAdminPassword, trigger: 'blur' }
                        ],
                        admin_password_confirm: [
                            { validator: validateAdminPasswordConfirm, trigger: 'blur' }
                        ]
                    },
                    testing: false,
                    dbTested: false,
                    installProgress: 0,
                    installStatus: '',
                    currentInstallStep: '准备安装...',
                    installMessage: '等待开始安装',
                    installing: false,
                    installFinished: false,
                    adminInfo: null,
                    displayAdminAccount: '',
                    authorDialogVisible: true,
                    confirmNewDbDialogVisible: false
                }
            },
            
            computed: {
                canProceed() {
                    if (!this.envCheck.rewrite || !this.envCheck.rewrite.configured) {
                        return false;
                    }
                    if (!this.envCheck.php_version.status || 
                        !this.envCheck.mysql_version.status || 
                        !this.envCheck.redis_status.status) {
                        return false;
                    }
                    
                    for (const ext in this.envCheck.extensions) {
                        if (!this.envCheck.extensions[ext].status) {
                            return false;
                        }
                    }
                    return true;
                }
            },
            
            mounted() {
                this.checkEnvironment();
            },
            
            methods: {
                async checkEnvironment() {
                    this.checking = true;
                    try {
                        const response = await this.sendRequest('check_env');
                        this.envCheck = response;

                        const rewrite = response.rewrite;
                        if (rewrite && rewrite.probe_path) {
                            const configured = await this.probeRewrite(rewrite.probe_path);
                            if (configured) {
                                rewrite.status = true;
                                rewrite.configured = true;
                                rewrite.message = '伪静态已配置';
                            }
                            try {
                                await this.sendRequest('cleanup_rewrite_probe', { probe_name: rewrite.probe_name || '' });
                            } catch (error) {
                                // 清理失败不影响结果
                            }
                        }
                        
                        if (this.canProceed) {
                            this.$message.success('环境检查通过，可以继续安装');
                        } else {
                            this.$message.error('环境检查未通过，请检查缺少的组件');
                        }
                    } catch (error) {
                        this.$message.error('环境检查失败: ' + error.message);
                    } finally {
                        this.checking = false;
                    }
                },
                async probeRewrite(probePath) {
                    try {
                        const res = await fetch(probePath, {
                            method: 'GET',
                            cache: 'no-store',
                            credentials: 'omit'
                        });
                        if (res.ok) {
                            const body = (await res.text()).trim();
                            return body === 'ok';
                        }
                    } catch (error) {
                        // 忽略网络错误，返回未配置
                    }
                    return false;
                },
                
                async testDatabase() {
                    try {
                        await this.$refs.dbForm.validate();
                    } catch (error) {
                        this.$message.error('请填写完整的数据库配置信息');
                        return;
                    }
                    
                    this.testing = true;
                    try {
                        const response = await this.sendRequest('test_db', this.dbForm);
                        
                        if (response.status) {
                            this.$message.success(response.message);
                            this.dbTested = true;
                        } else {
                            this.$message.error(response.message);
                            this.dbTested = false;
                        }
                    } catch (error) {
                        this.$message.error('测试连接失败: ' + error.message);
                        this.dbTested = false;
                    } finally {
                        this.testing = false;
                    }
                },
                
                async handleInstallClick() {
                    if (this.installing || this.installFinished) {
                        return;
                    }
                    try {
                        await this.$refs.dbForm.validate();
                        await this.$refs.adminForm.validate();
                        this.confirmNewDbDialogVisible = true;
                    } catch (error) {
                        this.$message.error('请完善数据库与管理员信息');
                    }
                },
                
                confirmNewDatabase() {
                    this.confirmNewDbDialogVisible = false;
                    this.startInstall();
                },
                
                async startInstall() {
                    try {
                        await this.$refs.dbForm.validate();
                        await this.$refs.adminForm.validate();
                    } catch (error) {
                        this.$message.error('请完善数据库与管理员信息');
                        return;
                    }
                    this.installing = true;
                    this.installFinished = false;
                    this.displayAdminAccount = this.adminForm.admin_account.trim();
                    this.installProgress = 0;
                    this.installStatus = '';
                    this.currentInstallStep = '准备安装...';
                    this.installMessage = '正在初始化安装程序...';
                    
                    try {
                        await this.simulateInstallation();
                        
                        const payload = {
                            ...this.dbForm,
                            admin_account: this.adminForm.admin_account,
                            admin_password: this.adminForm.admin_password
                        };
                        const response = await this.sendRequest('install', payload);
                        
                        if (response.status) {
                            this.adminInfo = response.admin_info || null;
                            this.installProgress = 100;
                            this.installStatus = 'success';
                            this.currentInstallStep = '安装完成';
                            this.installMessage = response.message;
                            this.installFinished = true;
                            this.$message.success('安装成功！');
                            
                            this.$nextTick(() => {
                                this.currentStep = 3;
                            });
                        } else {
                            this.installStatus = 'exception';
                            this.installMessage = response.message;
                            this.$message.error('安装失败: ' + response.message);
                        }
                    } catch (error) {
                        this.installStatus = 'exception';
                        this.installMessage = '安装失败: ' + error.message;
                        this.$message.error('安装失败: ' + error.message);
                    } finally {
                        this.installing = false;
                        if (!this.installFinished) {
                            this.installFinished = false;
                        }
                    }
                },
                
                async simulateInstallation() {
                    const steps = [
                        { progress: 10, step: '连接数据库', message: '正在连接数据库...' },
                        { progress: 20, step: '创建数据表', message: '正在创建数据表结构...' },
                        { progress: 40, step: '创建表: qingka_wangke_user', message: '正在创建用户表...' },
                        { progress: 50, step: '创建表: qingka_wangke_order', message: '正在创建订单表...' },
                        { progress: 60, step: '创建表: qingka_wangke_class', message: '正在创建课程表...' },
                        { progress: 70, step: '创建表: qingka_wangke_config', message: '正在创建配置表...' },
                        { progress: 80, step: '插入初始数据', message: '正在插入初始数据...' },
                        { progress: 90, step: '生成配置文件', message: '正在生成配置文件...' },
                        { progress: 95, step: '完成安装', message: '正在完成安装...' }
                    ];
                    
                    for (const step of steps) {
                        await this.delay(800);
                        this.installProgress = step.progress;
                        this.currentInstallStep = step.step;
                        this.installMessage = step.message;
                    }
                },
                
                delay(ms) {
                    return new Promise(resolve => setTimeout(resolve, ms));
                },
                
                nextStep() {
                    if (this.currentStep < 3) {
                        this.currentStep++;
                    }
                },
                
                prevStep() {
                    if (this.currentStep > 0) {
                        this.currentStep--;
                    }
                },
                
                goToSystem() {
                    window.location.href = '../index.php';
                },
                
                async sendRequest(action, data = {}) {
                    const formData = new FormData();
                    formData.append('action', action);
                    
                    for (const [key, value] of Object.entries(data)) {
                        formData.append(key, value);
                    }

                    const response = await fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    return result;
                }
            }
        });
    </script>
</body>
</html>
