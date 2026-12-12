<?php
include 'confing/iwkmon.php';
include 'confing/permission.php';
$redis = new Redis();
$redis->connect("127.0.0.1", "6379");
// 优先使用$_POST，然后尝试解析JSON
$post_data = $_POST;
if (empty($post_data)) {
    $json_data = json_decode(file_get_contents('php://input'), true);
    if (is_array($json_data)) {
        $post_data = $json_data;
    }
}
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : (isset($post_data['act']) ? daddslashes($post_data['act']) : (isset($_POST['act']) ? daddslashes($_POST['act']) : null));

// 邮件类型转换函数
function getEmailTypeName($type) {
    $typeMap = [
        'notification' => '系统通知',
        'announcement' => '公告通知',
        'promotion' => '活动推广',
        'maintenance' => '维护通知',
        'test' => '测试邮件',
        'other' => '其他'
    ];
    return $typeMap[$type] ?? '系统通知';
}

// 简化的邮件发送函数 - 直接发送HTML内容
function sendEmailDirect($to, $subject, $html_content)
{
    global $conf;
    
    // 从数据库配置中读取SMTP配置
    $smtp_config = [
        'smtp_host' => $conf['smtp_host'] ?? '', 
        'smtp_port' => intval($conf['smtp_port'] ?? 465), 
        'smtp_secure' => $conf['smtp_secure'] ?? 'ssl', 
        'smtp_user' => $conf['smtp_user'] ?? '', 
        'smtp_pass' => $conf['smtp_pass'] ?? '', 
        'smtp_from' => $conf['smtp_from'] ?? $conf['smtp_user'] ?? '', 
        'smtp_from_name' => $conf['smtp_from_name'] ?? '系统邮件'
    ];
    
    // 如果发件人地址为空，使用SMTP用户名作为发件人
    if (empty($smtp_config['smtp_from'])) {
        $smtp_config['smtp_from'] = $smtp_config['smtp_user'];
    }
    
    if (empty($smtp_config['smtp_host'])) {
        return ['success' => false, 'error' => 'SMTP配置未设置，请在系统设置中配置SMTP'];
    }
    
    if (empty($smtp_config['smtp_from'])) {
        return ['success' => false, 'error' => '发件人邮箱未设置，请检查SMTP配置'];
    }
    
    // 检查PHPMailer是否存在
    $phpmailer_paths = [
        __DIR__ . '/PHPMailer/src/PHPMailer.php',
        __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php',
        __DIR__ . '/../PHPMailer/src/PHPMailer.php',
        __DIR__ . '/index/PHPMailer/src/PHPMailer.php',
        __DIR__ . '/assets/PHPMailer/src/PHPMailer.php',
        __DIR__ . '/lib/PHPMailer/src/PHPMailer.php',
    ];
    
    $phpmailer_found = false;
    $phpmailer_dir = '';
    
    foreach ($phpmailer_paths as $path) {
        if (file_exists($path)) {
            $phpmailer_dir = dirname($path);
            try {
                require_once $phpmailer_dir . '/PHPMailer.php';
                require_once $phpmailer_dir . '/SMTP.php';
                require_once $phpmailer_dir . '/Exception.php';
                $phpmailer_found = true;
                break;
            } catch (Exception $e) {
                continue;
            }
        }
    }
    
    if (!$phpmailer_found) {
        return ['success' => false, 'error' => 'PHPMailer未找到，请检查PHPMailer安装'];
    }
    
    // 使用PHPMailer发送邮件
    try {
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
        
        // 设置发件人 - 添加验证
        if (!filter_var($smtp_config['smtp_from'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => '发件人邮箱格式无效：' . $smtp_config['smtp_from']];
        }
        
        $mailer->setFrom($smtp_config['smtp_from'], $smtp_config['smtp_from_name']);
        $mailer->addAddress($to);
        $mailer->addCustomHeader('X-Mailer', 'System Notification Service');
        $mailer->addCustomHeader('X-Priority', '3');
        $mailer->addCustomHeader('X-MSMail-Priority', 'Normal');
        $mailer->addCustomHeader('Importance', 'Normal');
        $mailer->addReplyTo($smtp_config['smtp_from'], '请勿回复');
        
        $mailer->isHTML(true);
        $mailer->Subject = $subject;
        $mailer->Body = $html_content;
        
        $mailer->send();
        return ['success' => true, 'error' => ''];
        
    } catch (Exception $e) {
        return ['success' => false, 'error' => '邮件发送失败：' . $e->getMessage()];
    }
}

// 邮件发送函数 - 从数据库读取SMTP配置
function sendEmail($to, $scene, $code)
{
    global $conf;
    
    // 加载模板加载器
    require_once __DIR__ . '/mail/loader.php';
    // 从数据库配置中读取SMTP配置
    $smtp_config = ['smtp_host' => $conf['smtp_host'] ?? '', 'smtp_port' => intval($conf['smtp_port'] ?? 465), 'smtp_secure' => $conf['smtp_secure'] ?? 'ssl', 'smtp_user' => $conf['smtp_user'] ?? '', 'smtp_pass' => $conf['smtp_pass'] ?? '', 'smtp_from' => $conf['smtp_from'] ?? '', 'smtp_from_name' => $conf['smtp_from_name'] ?? '系统邮件'];
    // 调试信息
    error_log('SMTP配置读取结果: ' . json_encode($smtp_config));
    if (empty($smtp_config['smtp_host'])) {
        error_log('SMTP配置为空或smtp_host未设置');
        return ['success' => false, 'error' => 'SMTP配置未设置，请在系统设置中配置SMTP'];
    }
    // 完全按照smtp.php的PHPMailer路径检查逻辑
    $phpmailer_paths = [
        __DIR__ . '/PHPMailer/src/PHPMailer.php',
        // 根目录下的PHPMailer
        __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php',
        // Composer安装
        __DIR__ . '/../PHPMailer/src/PHPMailer.php',
        // 上级目录
        __DIR__ . '/index/PHPMailer/src/PHPMailer.php',
        // index目录
        __DIR__ . '/assets/PHPMailer/src/PHPMailer.php',
        // assets目录
        __DIR__ . '/lib/PHPMailer/src/PHPMailer.php',
    ];
    $phpmailer_found = false;
    $phpmailer_dir = '';
    $debug_info = [];
    foreach ($phpmailer_paths as $path) {
        $debug_info[] = $path . ' - ' . (file_exists($path) ? '存在' : '不存在');
        error_log('检查PHPMailer路径: ' . $path . ' - ' . (file_exists($path) ? '存在' : '不存在'));
        if (file_exists($path)) {
            $phpmailer_dir = dirname($path);
            try {
                require_once $phpmailer_dir . '/PHPMailer.php';
                require_once $phpmailer_dir . '/SMTP.php';
                require_once $phpmailer_dir . '/Exception.php';
                $phpmailer_found = true;
                error_log('PHPMailer加载成功: ' . $path);
                break;
            } catch (Exception $e) {
                $debug_info[] = "加载失败: " . $e->getMessage();
                error_log('PHPMailer加载失败: ' . $e->getMessage());
            }
        }
    }
    error_log('PHPMailer是否找到: ' . ($phpmailer_found ? '是' : '否'));
    if (!$phpmailer_found) {
        // PHPMailer未找到，返回详细错误信息
        $sendErr = "PHPMailer未找到。搜索路径:\n" . implode("\n", $debug_info);
        error_log('PHPMailer未找到: ' . $sendErr);
        return ['success' => false, 'error' => $sendErr];
    }
    // 使用PHPMailer发送邮件 - 完全按照smtp.php的逻辑
    try {
        error_log('开始使用PHPMailer发送邮件');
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
        error_log('SMTP配置: Host=' . $smtp_config['smtp_host'] . ', Port=' . $smtp_config['smtp_port'] . ', User=' . $smtp_config['smtp_user']);
        $mailer->CharSet = 'UTF-8';
        $mailer->setFrom($smtp_config['smtp_from'], $smtp_config['smtp_from_name']);
        $mailer->addAddress($to);
        // 添加邮件头信息提高可信度
        $mailer->addCustomHeader('X-Mailer', 'System Notification Service');
        $mailer->addCustomHeader('X-Priority', '3');
        $mailer->addCustomHeader('X-MSMail-Priority', 'Normal');
        $mailer->addCustomHeader('Importance', 'Normal');
        $mailer->addReplyTo($smtp_config['smtp_from'], '请勿回复');
        // 使用模板加载器获取邮件内容
        $variables = [
            'CODE' => $code,
            'TIME' => date('Y年m月d日 H:i')
        ];
        
        // 设置邮件主题和内容
        $mailer->Subject = getEmailSubject($scene);
        $mailer->isHTML(true);
        
        // 加载HTML模板
        $html_template = loadEmailTemplate($scene, $variables);
        if ($html_template === false) {
            error_log('无法加载HTML模板: ' . $scene);
            return ['success' => false, 'error' => '邮件模板加载失败'];
        }
        $mailer->Body = $html_template;
        $mailer->send();
        error_log('邮件发送成功到: ' . $to . ' - 主题: ' . $mailer->Subject);
        error_log('SMTP服务器响应: 邮件已提交到SMTP服务器');
        return ['success' => true, 'debug' => 'SMTP服务器已接受邮件'];
    } catch (\Throwable $e) {
        error_log('邮件发送失败: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}
$php_Self = substr($_SERVER['PHP_SELF'], strripos($_SERVER['PHP_SELF'], "/") + 1);
if ($php_Self != "apisub.php") {
    $msg = '%E6%96%87%E4%BB%B6%E9%94%99%E8%AF%AF';
    $msg = urldecode($msg);
    exit(json_encode(['code' => -1, 'msg' => $msg]));
}
switch ($act) {
    case 'gonggaolist':
    $searchQuery = trim($_POST['searchQuery']);
    $statusFilter = trim($_POST['statusFilter']);
    $addtime1 = trim($_POST['addtime']);
    $addtime2 = trim($_POST['addtime']);
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 10;
    $offset = ($page - 1) * $limit;
    $params = [];
    $sql1 = "WHERE 1=1";
    if ($userrow['uid'] != '1') {
        $sql1 = "WHERE uid=?";
        $params[] = $userrow['uid'];
    }
    if (!empty($searchQuery)) {
        $sql1 .= " AND (title LIKE ? OR content LIKE ?)";
        $params[] = "%" . $searchQuery . "%";
        $params[] = "%" . $searchQuery . "%";
    }
    if (!empty($statusFilter)) {
        $sql1 .= " AND status=?";
        $params[] = $statusFilter;
    }
    if ($addtime1 != '' && $addtime2 != '') {
        $sql1 .= " AND time > ? AND time < ?";
        $params[] = $addtime1;
        $params[] = $addtime2;
    }
    $total = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_gonggao {$sql1}", $params);
    $sql = "SELECT * FROM qingka_wangke_gonggao {$sql1} ORDER BY id DESC LIMIT {$limit} OFFSET {$offset}";
    $a = $DB->prepare_query($sql, $params);
    $data = [];
    if ($a) {
        $result = $a->get_result();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $a->close();
    }
    $responseData = array('code' => 1, 'data' => $data, 'total' => $total);
    exit(json_encode($responseData));
    break;
    
case 'gonggao':
    // 安全处理HTML和Markdown的函数
    function sanitize_html($html) {
        // 先移除 style/script（包含其内容），避免 strip_tags 去标签但保留 CSS/JS 文本导致前端“显示代码”
        $html = preg_replace('/<style\b[^>]*>[\s\S]*?<\/style>/i', '', $html);
        $html = preg_replace('/<script\b[^>]*>[\s\S]*?<\/script>/i', '', $html);

        // 允许的安全HTML标签
        $allowed_tags = '<p><br><strong><b><em><i><u><s><strike><del><ins><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><pre><code><a><img><table><thead><tbody><tr><th><td><div><span><hr>';
        $allowed_attrs = ['href', 'title', 'alt', 'src', 'width', 'height', 'class', 'id', 'target'];
        
        // 先使用strip_tags过滤标签，但保留允许的标签
        $html = strip_tags($html, $allowed_tags);
        
        // 移除危险的事件处理器和javascript协议
        $html = preg_replace('/\s*on\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);
        $html = preg_replace('/\s*on\w+\s*=\s*[^\s>]*/i', '', $html);
        $html = preg_replace('/javascript:/i', '', $html);
        $html = preg_replace('/data:/i', '', $html);
        $html = preg_replace('/vbscript:/i', '', $html);
        
        // 清理样式中的危险内容
        $html = preg_replace('/style\s*=\s*["\'][^"\']*expression[^"\']*["\']/i', '', $html);
        $html = preg_replace('/style\s*=\s*["\'][^"\']*javascript:[^"\']*["\']/i', '', $html);
        
        // 确保所有链接都有安全的target属性
        $html = preg_replace('/<a\s+([^>]*)>/i', '<a $1 target="_blank" rel="noopener noreferrer">', $html);
        
        // 限制图片大小，防止过大的图片
        $html = preg_replace_callback('/<img\s+([^>]*)>/i', function($matches) {
            $attrs = $matches[1];
            // 如果没有width或height，添加最大宽度限制
            if (!preg_match('/\b(width|height)\s*=/i', $attrs)) {
                $attrs .= ' style="max-width: 100%; height: auto;"';
            }
            return '<img ' . $attrs . '>';
        }, $html);
        
        return $html;
    }
    
    function parse_markdown_safe($markdown) {
        // 简单的Markdown到HTML转换（安全版本）
        // 只支持基本的Markdown语法，避免执行任意代码
        
        // 标题
        $markdown = preg_replace('/^### (.*?)$/m', '<h3>$1</h3>', $markdown);
        $markdown = preg_replace('/^## (.*?)$/m', '<h2>$1</h2>', $markdown);
        $markdown = preg_replace('/^# (.*?)$/m', '<h1>$1</h1>', $markdown);
        
        // 粗体和斜体
        $markdown = preg_replace('/\*\*\*(.*?)\*\*\*/', '<strong><em>$1</em></strong>', $markdown);
        $markdown = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $markdown);
        $markdown = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $markdown);
        
        // 链接 [text](url)
        $markdown = preg_replace('/\[([^\]]+)\]\(([^\)]+)\)/', '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>', $markdown);
        
        // 图片 ![alt](url)
        $markdown = preg_replace('/!\[([^\]]*)\]\(([^\)]+)\)/', '<img src="$2" alt="$1" style="max-width: 100%; height: auto;">', $markdown);
        
        // 列表
        $markdown = preg_replace('/^\*\s+(.*?)$/m', '<li>$1</li>', $markdown);
        $markdown = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $markdown);
        
        // 换行（两个空格或空行）
        $markdown = preg_replace('/\n\n/', '</p><p>', $markdown);
        $markdown = '<p>' . $markdown . '</p>';
        
        // 清理多余的p标签
        $markdown = preg_replace('/<p><\/p>/', '', $markdown);
        $markdown = preg_replace('/<p>(<[^>]+>)/', '$1', $markdown);
        $markdown = preg_replace('/(<\/[^>]+>)<\/p>/', '$1', $markdown);
        
        // 代码块（行内代码）
        $markdown = preg_replace('/`([^`]+)`/', '<code>$1</code>', $markdown);
        
        return $markdown;
    }
    
    $title = strip_tags(trim($_POST['title'] ?? ''));
    $content = trim($_POST['content'] ?? '');
    $content_format = isset($_POST['content_format']) ? $_POST['content_format'] : 'html'; // html 或 markdown
    $status = isset($_POST['status']) ? $_POST['status'] : '1';
    $zhiding = isset($_POST['zhiding']) ? $_POST['zhiding'] : '0';
    $type = isset($_POST['type']) ? $_POST['type'] : 'add';
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    // 规范化并校验开关字段，避免非法值导致状态异常
    $status = (string)$status;
    $zhiding = (string)$zhiding;
    if ($status !== '0' && $status !== '1') $status = '1';
    if ($zhiding !== '0' && $zhiding !== '1') $zhiding = '0';
    
    // 验证标题
    if (empty($title)) {
        exit('{"code":-1,"msg":"标题不能为空"}');
    }
    if (strlen($title) > 200) {
        exit('{"code":-1,"msg":"标题不能超过200字"}');
    }
    
    // 验证内容
    if (empty($content)) {
        exit('{"code":-1,"msg":"公告内容不能为空"}');
    }
    
    // 计算纯文本长度（去除HTML/Markdown标记）
    $text_only = strip_tags($content);
    $text_only = preg_replace('/[#*`\[\]()!]/', '', $text_only); // 移除Markdown标记
    $text_length = mb_strlen($text_only, 'UTF-8');
    
    if ($text_length > 3000) {
        exit('{"code":-1,"msg":"字数超过限制（3000字以内）"}');
    }
    
    // 根据格式处理内容
    if ($content_format === 'markdown') {
        $content = parse_markdown_safe($content);
        $content_format = 'html'; // 存储时转换为HTML
    }
    
    // 安全过滤HTML
    $content = sanitize_html($content);
    
    // 转义标题，防止XSS
    $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    
    $date = date('Y-m-d H:i:s');
    if ($type == 'add') {
        $sql = "INSERT INTO `qingka_wangke_gonggao` (`title`, `content`, `time`, `uid`, `status`, `zhiding`) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [$title, $content, $date, $userrow['uid'], $status, $zhiding];
    } else if ($type == 'edit') {
        $sql = "UPDATE `qingka_wangke_gonggao` SET `title` = ?, `content` = ?, `status` = ?, `zhiding` = ? WHERE `id` = ?";
        $params = [$title, $content, $status, $zhiding, $id];
    } else {
        exit('{"code":-1,"msg":"无效的操作类型"}');
    }
    if ($DB->prepare_query($sql, $params)) {
        exit('{"code":1,"msg":"公告' . ($type == 'add' ? '新增' : '修改') . '成功"}');
    } else {
        exit('{"code":-1,"msg":"公告' . ($type == 'add' ? '新增' : '修改') . '失败"}');
    }
    break;
    
    case 'gonggaoshan':
        $id = trim($_POST['id']);
        $sql = "select * from qingka_wangke_gonggao where id=?";
        $b = $DB->prepare_getrow($sql, [$id]);
        if ($userrow['uid'] != $b['uid'] && $userrow['uid'] != '1') {
            exit('{"code":-1,"msg":"该公告不是你的！无法删除！"}');
        }
        $sql = "delete from qingka_wangke_gonggao where id=?";
        $DB->prepare_query($sql, [$id]);
        exit('{"code":1,"msg":"删除成功！"}');
        break;
        
case 'showgonggao':
    $uuid = $userrow['uuid'];
    $data = [];
    $unreadCount = 0;
    $readKey = 'gonggao_read:' . $uuid;
    $sql = "SELECT id, zhiding, title, content, time, uid FROM qingka_wangke_gonggao WHERE status = 1 AND (uid = ? OR uid = 1) ORDER BY zhiding DESC, time DESC";
    $params = [$uuid];
    $stmt = $DB->prepare_query($sql, $params);
    if ($stmt) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $isRead = false;
            try {
                $isRead = $redis->sIsMember($readKey, (string)$row['id']) ? true : false;
            } catch (\Throwable $e) {
                $isRead = false;
            }
            if (!$isRead) $unreadCount++;
            $data[] = [
                'id' => $row['id'],
                'zhiding' => $row['zhiding'],
                'title' => $row['title'],
                'content' => $row['content'],
                'shenfen' => ($row['uid'] == 1) ? '全站通知' : '上级通知',
                'time' => $row['time'],
                'is_read' => $isRead ? 1 : 0,
            ];
        }
        $stmt->close();
    }
    $data = ['code' => 1, 'data' => $data, 'unread_count' => $unreadCount];
    exit(json_encode($data));
    break;
    
case 'searchgonggao':
    $uuid = $userrow['uuid'];
    $searchQuery = trim($_GET['keyword'] ?? $_POST['keyword'] ?? '');
    $data = [];
    $unreadCount = 0;
    $readKey = 'gonggao_read:' . $uuid;
    $sql = "SELECT id, zhiding, title, content, time, uid FROM qingka_wangke_gonggao WHERE status = 1 AND (uid = ? OR uid = 1)";
    $params = [$uuid];
    
    if (!empty($searchQuery)) {
        $sql .= " AND (title LIKE ? OR content LIKE ?)";
        $params[] = "%" . $searchQuery . "%";
        $params[] = "%" . $searchQuery . "%";
    }
    
    $sql .= " ORDER BY zhiding DESC, time DESC";
    
    $stmt = $DB->prepare_query($sql, $params);
    if ($stmt) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $isRead = false;
            try {
                $isRead = $redis->sIsMember($readKey, (string)$row['id']) ? true : false;
            } catch (\Throwable $e) {
                $isRead = false;
            }
            if (!$isRead) $unreadCount++;
            $data[] = [
                'id' => $row['id'],
                'zhiding' => $row['zhiding'],
                'title' => $row['title'],
                'content' => $row['content'],
                'shenfen' => ($row['uid'] == 1) ? '全站通知' : '上级通知',
                'time' => $row['time'],
                'is_read' => $isRead ? 1 : 0,
            ];
        }
        $stmt->close();
    }
    $response = ['code' => 1, 'data' => $data, 'unread_count' => $unreadCount];
    exit(json_encode($response));
    break;

case 'markgonggao_read':
    $uuid = $userrow['uuid'];
    $id = trim($_POST['id'] ?? $post_data['id'] ?? '');
    if ($id === '' || !preg_match('/^\d+$/', $id)) {
        exit(json_encode(['code' => -1, 'msg' => '参数错误']));
    }
    $readKey = 'gonggao_read:' . $uuid;
    try {
        $redis->sAdd($readKey, (string)$id);
    } catch (\Throwable $e) {
        exit(json_encode(['code' => -1, 'msg' => '标记失败']));
    }
    exit(json_encode(['code' => 1, 'msg' => '已读']));
    break;
    
    //数据中心模块
    case 'moneylog':
        $date = $_POST['date'];
        if (empty($date) || !preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $date)) {
            exit(json_encode(['code' => 0, 'msg' => 'Invalid date format']));
        }
        $start_time = $date . ' 00:00:00';
        $end_time = $date . ' 23:59:59';
        $sql_conditions = "addtime BETWEEN ? AND ? AND CAST(money AS DECIMAL(10,2)) < 0";
        $params = [$start_time, $end_time];
        if ($userrow['uid'] != '1') {
            $sql_conditions .= " AND uid=?";
            $params[] = $userrow['uid'];
        }
        $sql = "SELECT type, SUM(CAST(money AS DECIMAL(10,2))) AS usemoney \r\n            FROM qingka_wangke_log \r\n            WHERE {$sql_conditions} \r\n            GROUP BY type \r\n            ORDER BY type ASC";
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt === false) {
            exit(json_encode(['code' => 0, 'msg' => 'Database query failed']));
        }
        $result = $stmt->get_result();
        $data = [];
        while ($row = $DB->fetch($result)) {
            $data[] = ['type' => $row['type'], 'usemoney' => $row['usemoney']];
        }
        $stmt->close();
        $response = ['code' => 1, 'msg' => '查询成功', 'data' => $data];
        exit(json_encode($response));
        break;
    case 'orderlog':
        $date = $_POST['date'];
        if (empty($date) || !preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $date)) {
            exit(json_encode(['code' => 0, 'msg' => 'Invalid date format']));
        }
        $start_time = $date . ' 00:00:00';
        $end_time = $date . ' 23:59:59';
        $sql_conditions = "addtime BETWEEN ? AND ?";
        $params = [$start_time, $end_time];
        if ($userrow['uid'] != '1') {
            $sql_conditions .= " AND uid=?";
            $params[] = $userrow['uid'];
        }
        $sql = "SELECT ptname, COUNT(*) AS order_count \r\n            FROM qingka_wangke_order \r\n            WHERE {$sql_conditions} \r\n            GROUP BY ptname \r\n            ORDER BY ptname ASC";
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt === false) {
            exit(json_encode(['code' => 0, 'msg' => 'Database query failed']));
        }
        $result = $stmt->get_result();
        $data = [];
        while ($row = $DB->fetch($result)) {
            $data[] = ['ptname' => $row['ptname'], 'order_count' => (int) $row['order_count']];
        }
        $stmt->close();
        $response = ['code' => 1, 'msg' => '查询成功', 'data' => $data];
        exit(json_encode($response));
        break;
    //获取置顶分类
    case 'getpinnedcategories':
        $sql = "SELECT id, name, text FROM qingka_wangke_fenlei WHERE status=1 AND pinned=1 ORDER BY sort DESC";
        $stmt = $DB->prepare_query($sql, []);
        $data = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        $response = ['code' => 1, 'msg' => '查询成功', 'data' => $data];
        exit(json_encode($response));
        break;
    //订单提交模块
    case 'getclassfl':
        $fenlei = trim($_POST['id'] ?? '');
        $keyword = trim($_POST['keyword'] ?? '');

        $cache_enabled = isset($redis) && $redis instanceof Redis;
        $cache_key = null;
        if ($cache_enabled) {
            $cache_key = 'getclassfl:' . $userrow['uid'] . ':' . md5(json_encode([
                'fenlei' => $fenlei,
                'keyword' => $keyword,
            ]));
            try {
                $cached_payload = $redis->get($cache_key);
                if ($cached_payload) {
                    $cached = json_decode($cached_payload, true);
                    if (is_array($cached) && isset($cached['data'])) {
                        exit(json_encode(['code' => 1, 'data' => $cached['data']]));
                    }
                }
            } catch (Exception $e) {
                $cache_enabled = false;
            }
        }

        $fenleixinxi = ['text' => '全部分类'];
        $fenleiAdvancedMode = '0';
        if ($fenlei !== '') {
            $fenlei_info = $DB->prepare_getrow("SELECT text, advanced_mode FROM qingka_wangke_fenlei WHERE id = ?", [$fenlei]);
            if ($fenlei_info) {
                $fenleixinxi = $fenlei_info;
                $fenleiAdvancedMode = isset($fenlei_info['advanced_mode']) ? (string)$fenlei_info['advanced_mode'] : '0';
            }
        }

        $where = "status=1";
        $params = [];
        if ($fenlei !== '') {
            if ($fenlei === '99') {
                $uid = $userrow['uid'];
                $favorites = $redis->sMembers("user_favorites:{$uid}");
                $favorites = array_values(array_filter(array_map('intval', $favorites)));
                if (empty($favorites)) {
                    exit(json_encode(['code' => 1, 'data' => []]));
                }
                $placeholders = implode(',', array_fill(0, count($favorites), '?'));
                $where .= " AND cid IN ({$placeholders})";
                $params = array_merge($params, $favorites);
            } else {
                $where .= " AND fenlei=?";
                $params[] = $fenlei;
            }
        }

        if ($keyword !== '') {
            $where .= " AND name LIKE ?";
            $params[] = "%{$keyword}%";
        }

        $sql = "SELECT sort,cid,name,price,content,fenlei,yunsuan,docking,config,remarks FROM qingka_wangke_class WHERE {$where} ORDER BY cid ASC";
        $stmt = $DB->prepare_query($sql, $params);

        $rows = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $stmt->close();
        }

        if (empty($rows)) {
            exit(json_encode(['code' => 1, 'data' => []]));
        }

        $category_ids = array_values(array_unique(array_map('intval', array_column($rows, 'fenlei'))));
        $product_ids = array_values(array_unique(array_map('intval', array_column($rows, 'cid'))));
        $advancedModeMap = [];
        $advStmt = $DB->prepare_query("SELECT id, advanced_mode FROM qingka_wangke_fenlei");
        if ($advStmt) {
            $advResult = $advStmt->get_result();
            while ($advRow = $advResult->fetch_assoc()) {
                $advancedModeMap[(string)$advRow['id']] = isset($advRow['advanced_mode']) ? (string)$advRow['advanced_mode'] : '0';
            }
            $advStmt->close();
        }
        
        // 按分类的质押映射 [category_id => ['rate' => discount_rate, 'type' => discount_type]]
        $zhiya_category_map = [];
        if (!empty($category_ids)) {
            $placeholders = implode(',', array_fill(0, count($category_ids), '?'));
            $zhiya_params = array_merge([$userrow['uid']], $category_ids);
            $zhiya_sql = "SELECT zc.category_id, zc.discount_rate, zc.discount_type, zr.id FROM qingka_wangke_zhiya_records zr LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id = zr.config_id WHERE zr.uid=? AND zr.status=1 AND zc.type=1 AND zc.category_id IN ({$placeholders}) ORDER BY zr.id DESC";
            $zhiya_stmt = $DB->prepare_query($zhiya_sql, $zhiya_params);
            if ($zhiya_stmt) {
                $zhiya_result = $zhiya_stmt->get_result();
                while ($zhiya_row = $zhiya_result->fetch_assoc()) {
                    $cat_id = (int)$zhiya_row['category_id'];
                    if ($cat_id && !isset($zhiya_category_map[$cat_id]) && $zhiya_row['discount_rate'] > 0) {
                        $zhiya_category_map[$cat_id] = [
                            'rate' => $zhiya_row['discount_rate'],
                            'type' => intval($zhiya_row['discount_type'] ?? 1)
                        ];
                    }
                }
                $zhiya_stmt->close();
            }
        }
        
        // 按商品的质押映射 [product_id => ['rate' => discount_rate, 'type' => discount_type]]
        $zhiya_product_map = [];
        if (!empty($product_ids)) {
            $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
            $zhiya_params = array_merge([$userrow['uid']], $product_ids);
            $zhiya_sql = "SELECT zc.product_id, zc.discount_rate, zc.discount_type, zr.id FROM qingka_wangke_zhiya_records zr LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id = zr.config_id WHERE zr.uid=? AND zr.status=1 AND zc.type=2 AND zc.product_id IN ({$placeholders}) ORDER BY zr.id DESC";
            $zhiya_stmt = $DB->prepare_query($zhiya_sql, $zhiya_params);
            if ($zhiya_stmt) {
                $zhiya_result = $zhiya_stmt->get_result();
                while ($zhiya_row = $zhiya_result->fetch_assoc()) {
                    $prod_id = (int)$zhiya_row['product_id'];
                    if ($prod_id && !isset($zhiya_product_map[$prod_id]) && $zhiya_row['discount_rate'] > 0) {
                        $zhiya_product_map[$prod_id] = [
                            'rate' => $zhiya_row['discount_rate'],
                            'type' => intval($zhiya_row['discount_type'] ?? 1)
                        ];
                    }
                }
                $zhiya_stmt->close();
            }
        }

        $data = [];
        foreach ($rows as $row) {
            if ($row['yunsuan'] == "*") {
                $price1 = round($row['price'] * $userrow['addprice'], 2);
            } elseif ($row['yunsuan'] == "+") {
                $price1 = round($row['price'] + $userrow['addprice'], 2);
            } else {
                $price1 = round($row['price'] * $userrow['addprice'], 2);
            }

            $price3 = $price1;
            $has_zhiya = false;
            $category_id = (int)$row['fenlei'];
            $product_id = (int)$row['cid'];
            
            // 优先使用按商品的质押，其次使用按分类的质押
            if (isset($zhiya_product_map[$product_id])) {
                $zhiya_info = $zhiya_product_map[$product_id];
                if ($zhiya_info['type'] == 1) {
                    // 乘法折扣
                    $price3 = round($price1 * $zhiya_info['rate'], 2);
                } else {
                    // 减法折扣
                    $price3 = round($price1 - $zhiya_info['rate'], 2);
                }
                $price3 = max(0, $price3);
                $has_zhiya = true;
            } elseif (isset($zhiya_category_map[$category_id])) {
                $zhiya_info = $zhiya_category_map[$category_id];
                if ($zhiya_info['type'] == 1) {
                    // 乘法折扣
                    $price3 = round($price1 * $zhiya_info['rate'], 2);
                } else {
                    // 减法折扣
                    $price3 = round($price1 - $zhiya_info['rate'], 2);
                }
                $price3 = max(0, $price3);
                $has_zhiya = true;
            }

            $price = $price1;
            $final_name = $row['name'];
            if ($has_zhiya && $price3 < $price1) {
                $price = $price3;
                $final_name = "【质押优惠】{$row['name']}";
            }

            $content = "#当前分类:" . ($fenlei !== '' ? $fenlei : '全部') . " #商品ID:" . $row['cid'] . " <br> " . $row['content'];
            $fenleixin = $fenleixinxi['text'] ?? '';
            $data[] = [
                'sort' => $row['sort'],
                'cid' => $row['cid'],
                'name' => $final_name,
                'price' => $price,
                'content' => $content,
                'categoryIntro' => $fenleixin,
                'fenlei' => $row['fenlei'],
                'docking' => $row['docking'],
                'advanced_mode' => isset($advancedModeMap[(string)$row['fenlei']]) ? $advancedModeMap[(string)$row['fenlei']] : $fenleiAdvancedMode,
                'config' => isset($row['config']) ? $row['config'] : '',
                'remarks' => isset($row['remarks']) ? $row['remarks'] : ''
            ];
        }

        usort($data, function ($a, $b) {
            if ($a['sort'] == $b['sort']) {
                return $b['cid'] <=> $a['cid'];
            }
            return $a['sort'] <=> $b['sort'];
        });

        if ($cache_enabled && $cache_key) {
            try {
                $redis->setex($cache_key, 60, json_encode(['data' => $data], JSON_UNESCAPED_UNICODE));
            } catch (Exception $e) {
                // ignore cache write failures
            }
        }

        exit(json_encode(['code' => 1, 'data' => $data]));
        break;
    case 'get':
        $cid = trim(strip_tags(daddslashes($_POST['cid'])));
        $userinfo = daddslashes($_POST['userinfo']);
        $hash = daddslashes($_POST['hash']);
        $rs = $DB->get_row("select * from qingka_wangke_class where cid='{$cid}' limit 1 ");
        $kms = str_replace(array("\r\n", "\r", "\n"), "[br]", $userinfo);
        $info = explode("[br]", $kms);
        $key = 'AES_Encryptwords';
        $iv = '0123456789abcdef';
        $hash = openssl_decrypt($hash, 'aes-128-cbc', $key, 0, $iv);
        if (empty($_SESSION['addsalt']) || $hash != $_SESSION['addsalt']) {
            exit('{"code":-1,"msg":"验证失败，请刷新页面重试"}');
        }
        for ($i = 0; $i < count($info); $i++) {
            $str = merge_spaces(trim($info[$i]));
            $userinfo2 = explode(" ", $str);
            //分割
            if (count($userinfo2) > 2) {
                $result = getWk($rs['queryplat'], $rs['getnoun'], trim($userinfo2[0]), trim($userinfo2[1]), trim($userinfo2[2]), $rs['name']);
            } else {
                $result = getWk($rs['queryplat'], $rs['getnoun'], "自动识别", trim($userinfo2[0]), trim($userinfo2[1]), $rs['name']);
            }
            $userinfo3 = trim($userinfo2[0] . " " . $userinfo2[1] . " " . $userinfo2[2]);
            $result['userinfo'] = $userinfo3;
            wlog($userrow['uid'], "查课", "{$rs['name']}-查课信息：{$userinfo3}", 0);
        }
        exit(json_encode($result));
        break;
    case 'add':
        $course_id = trim(strip_tags(daddslashes($_POST['cid'])));
        $input_data = daddslashes($_POST['data']);
        $client_ip = real_ip();
        $post_config = isset($_POST['config']) ? trim((string)$_POST['config']) : '';
        $post_city = trim(strip_tags(isset($_POST['city']) ? (string)$_POST['city'] : ''));
        $post_advanced_remarks = trim(strip_tags(isset($_POST['remarks']) ? (string)$_POST['remarks'] : ''));
        $course_row = $DB->get_row("SELECT * FROM qingka_wangke_class WHERE cid='{$course_id}' LIMIT 1");
        if (empty($course_id) || empty($input_data)) {
            exit('{"code":-1,"msg":"请选择课程"}');
        }
        // 计算初始单价
        $base_price = $course_row['price'];
        $user_add_price = $userrow['addprice'];
        if ($course_row['yunsuan'] == "*") {
            $unit_price = round($base_price * $user_add_price, 2);
        } elseif ($course_row['yunsuan'] == "+") {
            $unit_price = round($base_price + $user_add_price, 2);
        } else {
            $unit_price = round($base_price * $user_add_price, 2);
        }
        $original_unit_price = $unit_price;
        // 保存初始单价用于后续比较
        // 处理质押价格（始终基于原价计算）
        $pledge_price = $unit_price;
        $zhiya_row = $DB->get_row("SELECT zr.*, zc.discount_rate
        FROM qingka_wangke_zhiya_records zr
        LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id
        WHERE zr.uid='{$userrow['uid']}'
        AND zc.category_id='{$course_row['fenlei']}'
        AND zr.status=1
        ORDER BY zr.id DESC LIMIT 1");
        if ($zhiya_row && $zhiya_row['discount_rate'] > 0) {
            $pledge_price = round($unit_price * $zhiya_row['discount_rate'], 2);
            $pledge_price = max(0, $pledge_price);
            // 确保价格不小于0
        }
        // 选择最终价格（质押优先）
        $final_unit_price = $unit_price;
        if ($zhiya_row && $zhiya_row['discount_rate'] > 0) {
            $final_unit_price = $pledge_price;
        }

        // 检查单价和用户加成
        if ($final_unit_price <= 0 || $user_add_price < 0.1) {
            exit('{"code":-1,"msg":"大佬，我得罪不起您，我小本生意，有哪里得罪之处，还望多多包涵"}');
        }
        // 计算总费用
        $total_cost = count($input_data) * $final_unit_price;
        if ($userrow['money'] < $total_cost) {
            // 检查是否开启了余额不足预警
            $user_settings_sql = "SELECT user_settings FROM qingka_wangke_user WHERE uid = ?";
            $user_settings_result = $DB->prepare_getrow($user_settings_sql, [$userrow['uid']]);
            if ($user_settings_result && !empty($user_settings_result['user_settings'])) {
                $user_settings = json_decode($user_settings_result['user_settings'], true);
                if ($user_settings && isset($user_settings['low_balance_warning']) && $user_settings['low_balance_warning']) {
                    $title = "余额不足预警";
                    $content = "【{$userrow['name']}】您好！\n\n";
                    $content .= "您的账户余额不足！\n";
                    $content .= "💰 当前余额：{$userrow['money']} 元\n";
                    $content .= "💸 需要金额：{$total_cost} 元\n";
                    $content .= "⏰ 预警时间：" . date('Y-m-d H:i:s') . "\n\n";
                    $content .= "请及时充值！";
                    tuisong($userrow['uid'], "low_balance", $title, $content);
                }
            }
            exit('{"code":-1,"msg":"余额不足"}');
        }
        $miaoshua = 0;
        foreach ($input_data as $row) {
            $userinfo = $row['userinfo'];
            $user_name = $row['userName'];
            $userinfo = explode(" ", $userinfo);
            // 分割账号密码
            if (count($userinfo) > 2) {
                $school = $userinfo[0];
                $user = $userinfo[1];
                $pass = $userinfo[2];
            } else {
                $school = "自动识别";
                $user = $userinfo[0];
                $pass = $userinfo[1];
            }
            $course_instance_id = $row['data']['id'];
            $course_name = $row['data']['name'];
            $course_end_time = $row['data']['kcjs'];
            $config = isset($row['data']['config']) ? trim((string)$row['data']['config']) : $post_config;
            $city = isset($row['data']['city']) ? trim(strip_tags((string)$row['data']['city'])) : $post_city;
            $advanced_remarks = isset($row['data']['remarks']) ? trim(strip_tags((string)$row['data']['remarks'])) : $post_advanced_remarks;
            // 检查是否重复下单
            $order_check = $DB->get_row("SELECT * FROM qingka_wangke_order \r\n            WHERE ptname='{$course_row['name']}' \r\n            AND school='{$school}' \r\n            AND user='{$user}' \r\n            AND pass='{$pass}' \r\n            AND kcid='{$course_instance_id}' \r\n            AND kcname='{$course_name}'");
            if ($order_check) {
                $dock_status = '3';
                // 重复下单
            } elseif ($course_row['docking'] == 0) {
                $dock_status = '99';
            } else {
                $dock_status = '0';
            }
            // 插入订单
            $insert_success = $DB->prepare_query("INSERT INTO qingka_wangke_order (uid, cid, hid, ptname, school, name, user, pass, kcid, kcname, courseEndTime, fees, noun, miaoshua, config, city, advanced_remarks, addtime, ip, dockstatus) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", [
                $userrow['uid'], $course_row['cid'], $course_row['docking'], $course_row['name'], $school, $user_name, $user, $pass, $course_instance_id, $course_name, $course_end_time, $final_unit_price, $course_row['noun'], $miaoshua, $config, $city, $advanced_remarks, $date, $client_ip, $dock_status
            ]);
            if ($insert_success) {
                $DB->query("UPDATE qingka_wangke_user SET money = money - '{$final_unit_price}' WHERE uid='{$userrow['uid']}' LIMIT 1");
                wlog($userrow['uid'], "添加任务", " {$course_row['name']} {$user} {$pass} {$course_name} 扣除{$final_unit_price}积分！", -$final_unit_price);
            }
        }
        if ($insert_success) {
            exit('{"code":1,"msg":"提交成功"}');
        } else {
            exit('{"code":-1,"msg":"提交失败"}');
        }
        break;
    case 'cronlog':
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 200;
        include_once __DIR__ . '/confing/cron_helper.php';
        $entries = cronReadLogEntries($limit);
        jsonReturn(1, '获取成功', $entries);
        break;
    case 'add_pl':
        $cid = trim(strip_tags($_POST["cid"]));
        $data = $_POST["userinfo"];
        $num = $_POST["num"];
        // Fetch class details
        $sql = "SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1";
        $class_row = $DB->prepare_getrow($sql, [$cid]);
        // Calculate base price
        $base_price = $class_row['price'];
        $operation = $class_row['yunsuan'];
        $user_addprice = $userrow['addprice'];
        if ($operation == "*") {
            $unit_price = round($base_price * $user_addprice, 2);
        } elseif ($operation == "+") {
            $unit_price = round($base_price + $user_addprice, 2);
        } else {
            $unit_price = round($base_price * $user_addprice, 2);
        }
        $original_unit_price = $unit_price;
        // Fetch discount price
        $sql = "SELECT zr.*, zc.discount_rate
        FROM qingka_wangke_zhiya_records zr
        LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id
        WHERE zr.uid=?
        AND zc.category_id=?
        AND zr.status=1
        ORDER BY zr.id DESC LIMIT 1";
        $discount_row = $DB->prepare_getrow($sql, [$userrow['uid'], $class_row['fenlei']]);
        $discount_price = $unit_price;
        if ($discount_row && $discount_row['discount_rate'] > 0) {
            $discount_price = round($unit_price * $discount_row['discount_rate'], 2);
        }
        // Determine final unit price - 质押优先，密价权重在质押之后
        $final_unit_price = $original_unit_price;
        if ($discount_row && $discount_row['discount_rate'] > 0) {
            $final_unit_price = max(0, $discount_price);
        } elseif ($special_price_row) {
            $final_unit_price = $special_price;
        }
        // Ensure final price doesn't exceed original (but allow special prices and discounts to be lower)
        if (!$special_price_row && !($discount_row && $discount_row['discount_rate'] > 0)) {
            $final_unit_price = min($final_unit_price, $original_unit_price);
        }
        // Validate price and user balance
        if ($final_unit_price <= 0 || $user_addprice < 0.1) {
            exit('{"code":-1,"msg":"大佬，我得罪不起您，我小本生意，有哪里得罪之处，还望多多包涵"}');
        }
        // Process user info
        $processed_info = [];
        for ($i = 0; $i < $num; $i++) {
            $userinfo_a = trim($data[$i]);
            $userinfo_k = preg_replace("/\\s(?=\\s)/", "\\1", $userinfo_a);
            $userinfo = explode(" ", $userinfo_k);
            if (!preg_match("/[-\xff]/", $userinfo[0])) {
                if (!empty($userinfo[0])) {
                    array_unshift($userinfo, "自动识别");
                }
            }
            if (preg_match("/[-\xff]/", $userinfo[2])) {
                exit("{\"code\":-1,\"msg\": \"格式错误，请修改后重新提交！！！\"}");
            }
            if (empty($userinfo[3]) || $userinfo[3] == NULL || $userinfo[3] == " ") {
                exit("{\"code\":-1,\"msg\": \"格式错误，请修改后重新提交！！！\"}");
            }
            for ($j = 3; $j < count($userinfo); $j++) {
                $processed_info[] = [$userinfo[0], $userinfo[1], $userinfo[2], $userinfo[$j]];
            }
        }
        // Calculate total cost
        $total_cost = count($processed_info) * $final_unit_price;
        if ($userrow["money"] < $total_cost) {
            exit("{\"code\":-1,\"msg\": \"余额不足！\"}");
        }
        // Process order
        $date = date('Y-m-d H:i:s');
        $clientip = $_SERVER['REMOTE_ADDR'];
        $userName = htmlspecialchars($userrow['name']);
        $kcid = 0;
        $kcjs = 0;
        $miaoshua = 0;
        foreach ($processed_info as $info) {
            $school = $info[0];
            $user = $info[1];
            $pass = $info[2];
            $kcname = $info[3];
            $sql = "SELECT * FROM qingka_wangke_order WHERE ptname=? AND school=? AND user=? AND pass=? AND kcid=? AND kcname=?";
            $params = [$class_row["name"], $school, $user, $pass, $kcid, $kcname];
            $dockstatus = $DB->prepare_getrow($sql, $params) ? "3" : ($class_row["docking"] == 0 ? "99" : "0");
            $sql = "INSERT INTO qingka_wangke_order (uid,cid,hid,ptname,school,name,user,pass,kcid,kcname,courseEndTime,fees,noun,miaoshua,addtime,ip,dockstatus) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $params = [$userrow["uid"], $class_row["cid"], $class_row["docking"], $class_row["name"], $school, $userName, $user, $pass, $kcid, $kcname, $kcjs, $final_unit_price, $class_row["noun"], $miaoshua, $date, $clientip, $dockstatus];
            if ($DB->prepare_query($sql, $params)) {
                $sql = "UPDATE qingka_wangke_user SET money=money-? WHERE uid=? LIMIT 1";
                $DB->prepare_query($sql, [$final_unit_price, $userrow["uid"]]);
                wlog($userrow["uid"], "批量提交", " " . $class_row["name"] . " " . $school . " " . $user . " " . $pass . " " . $kcname . " ", -1 * $final_unit_price);
            }
        }
        exit("{\"code\":1,\"msg\":\"成功提交 " . count($processed_info) . " 门课程,扣费" . $total_cost . "元！！！\"}");
        break;
    case "loglist1":
        $page = intval($_POST["page"]);
        $pagesize = 25;
        $pageu = ($page - 1) * $pagesize;
        $params = [];
        $sql = " WHERE type='批量提交'";
        if ($userrow["uid"] != "1") {
            $sql .= " AND uid=?";
            $params[] = $userrow["uid"];
        }
        // 查询数据
        $sql_select = "SELECT * FROM qingka_wangke_log " . $sql . " ORDER BY id DESC LIMIT ?, ?";
        $params_select = array_merge($params, [$pageu, $pagesize]);
        $stmt = $DB->prepare_query($sql_select, $params_select);
        $data = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            $stmt->close();
        }
        // 查询总数
        $sql_count = "SELECT COUNT(*) FROM qingka_wangke_log " . $sql;
        $count1 = $DB->prepare_count($sql_count, $params);
        $last_page = ceil($count1 / $pagesize);
        $data = array("code" => 1, "data" => $data, "current_page" => (int) $page, "last_page" => $last_page);
        exit(json_encode($data));
        break;
    case 'add_favorite':
        $cid = intval($_POST['cid']);
        $uid = $userrow['uid'];
        $redis->sAdd("user_favorites:{$uid}", $cid);
        exit(json_encode(array('code' => 1, 'msg' => '收藏成功')));
        break;
    case 'remove_favorite':
        $cid = intval($_POST['cid']);
        $uid = $userrow['uid'];
        $redis->sRem("user_favorites:{$uid}", $cid);
        exit(json_encode(array('code' => 1, 'msg' => '移除成功')));
        break;
    case 'shareclass':
        $cid = intval($_POST['cid']);
        $a = $DB->get_row("SELECT * FROM qingka_wangke_class WHERE cid='{$cid}'");
        $b = $DB->get_row("SELECT * FROM qingka_wangke_fenlei WHERE id='{$a['fenlei']}'");
        $price = $a['price'] * 0.2;
        $message = "向你分享了一个宝藏好物，位于分类：" . $a['fenlei'] . "【" . $b['name'] . "】产品名：" . $a['name'] . "顶级价：【" . $price . "】产品介绍： 【" . $a['content'] . "】最近卖爆了！还在犹豫什么快来下单吧！";
        exit(json_encode(array('code' => 1, 'msg' => $message)));
        break;
    //订单列表模块
    case 'orderlist':
        $cx = daddslashes($_POST['cx']);
        $page = trim(strip_tags(daddslashes($_POST['page'])));
        $pagesize = trim(strip_tags($cx['pagesize']));
        $pageu = ($page - 1) * $pagesize;
        $school = trim(strip_tags($cx['school']));
        $qq = trim(strip_tags($cx['qq']));
        $status_text = trim(strip_tags($cx['status_text']));
        $dock = trim(strip_tags($cx['dock']));
        $cid = trim(strip_tags($cx['cid']));
        $oid = trim(strip_tags($cx['oid']));
        $uid = trim(strip_tags($cx['uid']));
        $hid = trim(strip_tags($cx['hid']));
        $remarks = trim(strip_tags($cx['remarks']));
        $kcname = trim(strip_tags($cx['kcname']));
        $mima = trim(strip_tags($cx['mima']));
        $start_time = trim(strip_tags($cx['dateRange'][0] ?? ''));
        // New start time
        $end_time = trim(strip_tags($cx['dateRange'][1] ?? ''));
        // New end time
        // 构建 SQL 查询和参数数组 - 同时查询网课订单和病例订单
        $sql = "SELECT oid, uid, cid, hid, yid, ptname as name, school, user, pass, phone, kcid, kcname, courseStartTime, courseEndTime, examStartTime, examEndTime, chapterCount, unfinishedChapterCount, cookie, fees, noun, miaoshua, addtime, ip, dockstatus, loginstatus, status, process, bsnum, remarks, score, shichang, updatetime, 'wangke' as order_type FROM qingka_wangke_order WHERE 1=1";
        $count_sql = "SELECT COUNT(*) FROM qingka_wangke_order WHERE 1=1";
        $params = [];
        $count_params = [];
        if ($userrow['uid'] != '1') {
            $sql .= " AND uid = ?";
            $count_sql .= " AND uid = ?";
            $params[] = $userrow['uid'];
            $count_params[] = $userrow['uid'];
        }
        if ($kcname != '') {
            $sql .= " AND kcname LIKE ?";
            $count_sql .= " AND kcname LIKE ?";
            $params[] = "%{$kcname}%";
            $count_params[] = "%{$kcname}%";
        }
        if ($cid != '') {
            $sql .= " AND cid = ?";
            $count_sql .= " AND cid = ?";
            $params[] = $cid;
            $count_params[] = $cid;
        }
        if ($qq != '') {
            $sql .= " AND user = ?";
            $count_sql .= " AND user = ?";
            $params[] = $qq;
            $count_params[] = $qq;
        }
        if ($oid != '') {
            $sql .= " AND oid = ?";
            $count_sql .= " AND oid = ?";
            $params[] = $oid;
            $count_params[] = $oid;
        }
        if ($uid != '') {
            $sql .= " AND uid = ?";
            $count_sql .= " AND uid = ?";
            $params[] = $uid;
            $count_params[] = $uid;
        }
        if ($status_text != '') {
            $sql .= " AND status LIKE ?";
            $count_sql .= " AND status LIKE ?";
            $params[] = "%{$status_text}%";
            $count_params[] = "%{$status_text}%";
        }
        if ($dock != '') {
            $sql .= " AND dockstatus = ?";
            $count_sql .= " AND dockstatus = ?";
            $params[] = $dock;
            $count_params[] = $dock;
        }
        if ($hid != '') {
            $sql .= " AND hid = ?";
            $count_sql .= " AND hid = ?";
            $params[] = $hid;
            $count_params[] = $hid;
        }
        if ($remarks != '') {
            $sql .= " AND remarks LIKE ?";
            $count_sql .= " AND remarks LIKE ?";
            $params[] = "%{$remarks}%";
            $count_params[] = "%{$remarks}%";
        }
        if ($mima != '') {
            $sql .= " AND pass = ?";
            $count_sql .= " AND pass = ?";
            $params[] = $mima;
            $count_params[] = $mima;
        }
        if ($school != '') {
            $sql .= " AND school LIKE ?";
            $count_sql .= " AND school LIKE ?";
            $params[] = "%{$school}%";
            $count_params[] = "%{$school}%";
        }
        if ($start_time != '' && $end_time != '') {
            $sql .= " AND addtime > ? AND addtime < ?";
            $count_sql .= " AND addtime > ? AND addtime < ?";
            $params[] = $start_time;
            $params[] = $end_time;
            $count_params[] = $start_time;
            $count_params[] = $end_time;
        }
        // 添加排序和分页
        $sql .= " ORDER BY oid DESC LIMIT ?, ?";
        $params[] = (int) $pageu;
        $params[] = (int) $pagesize;
        // 执行查询
        $stmt = $DB->prepare_query($sql, $params);
        $data = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                if ($row['name'] == '' || $row['name'] == 'undefined') {
                    $row['name'] = 'null';
                }
                $data[] = $row;
            }
        }
        // 执行计数查询
        $count_stmt = $DB->prepare_query($count_sql, $count_params);
        $total_count = 0;
        if ($count_stmt) {
            $count_result = $count_stmt->get_result();
            $total_count = $count_result->fetch_row()[0];
        }
        $last_page = ceil($total_count / $pagesize);
        // 取最大页数
        $response = array('code' => 1, 'data' => $data, "current_page" => (int) $page, "last_page" => $last_page, "uid" => (int) $userrow['uid'], "total_count" => $total_count);
        exit(json_encode($response));
        break;
    case 'bs':
        $oid = trim(strip_tags(daddslashes($_GET['oid'])));
        $b = $DB->get_row("select hid,cid,dockstatus,status from qingka_wangke_order where oid='{$oid}' ");
        if ($b['status'] == "已退款") {
            jsonReturn(-1, "都已经退款了，你还补个蛋的单！");
        }
        if ($b['status'] == "已取消") {
            jsonReturn(-1, "订单都已经取消了，你还补个蛋的单！");
        } else {
            $b = budanWk($oid);
            if ($b['code'] == 1) {
                $DB->query("update qingka_wangke_order set status='补刷中',`dockstatus`=1,`bsnum`=bsnum+1 where oid='{$oid}' ");
                jsonReturn(1, $b['msg']);
            } else {
                $DB->query("update qingka_wangke_order set status='补刷失败' where oid='{$oid}' ");
                jsonReturn(-1, $b['msg']);
            }
        }
        break;
    case 'zt':
        $oid = trim(strip_tags(daddslashes($_GET['oid'])));
        $b = $DB->get_row("select hid,cid,dockstatus from qingka_wangke_order where oid='{$oid}' ");
        if ($b['dockstatus'] == '99') {
            jsonReturn(1, "我的订单");
        } else {
            $b = ztWk($oid);
            if ($b['code'] == 1) {
                $DB->query("update qingka_wangke_order set status='已停止',`bsnum`=bsnum+1 where oid='{$oid}' ");
                wlog($userrow['uid'], "暂停", "暂停订单: {$oid}", 0);
                jsonReturn(1, $b['msg']);
            } else {
                jsonReturn(-1, $b['msg']);
            }
        }
        break;
    case 'uporder':
        $oid = trim($_GET['oid']);
        $sql = "SELECT * FROM qingka_wangke_order WHERE oid = ?";
        $row = $DB->prepare_getrow($sql, [$oid]);
        if ($row['dockstatus'] == '99') {
            jsonReturn(1, '实时进度无需更新');
        } elseif ($row['dockstatus'] != '1' and $row['dockstatus'] != '4') {
            jsonReturn(-1, '订单尚未提交至上游');
        }
        $result = processCx($oid);
        foreach ($result as $item) {
            // 获取更新前的订单状态
            $old_status = $row['status'];
            $new_status = $item['status_text'];
            $sql = "UPDATE qingka_wangke_order SET `name` = ?, `yid` = ?, `status` = ?, `courseStartTime` = ?, `courseEndTime` = ?, `examStartTime` = ?, `examEndTime` = ?, `process` = ?, `remarks` = ? WHERE `user` = ? AND `kcname` = ? AND `oid` = ?";
            $params = [$item['name'], $item['yid'], $item['status_text'], $item['kcks'], $item['kcjs'], $item['ksks'], $item['ksjs'], $item['process'], $item['remarks'], $item['user'], $item['kcname'], $oid];
            $DB->prepare_query($sql, $params);
            // 检查是否需要发送订单状态通知
            if ($old_status != $new_status) {
                // 获取用户设置
                $user_settings_sql = "SELECT user_settings FROM qingka_wangke_user WHERE uid = ?";
                $user_settings_result = $DB->prepare_getrow($user_settings_sql, [$row['uid']]);
                if ($user_settings_result && !empty($user_settings_result['user_settings'])) {
                    $user_settings = json_decode($user_settings_result['user_settings'], true);
                    // 订单完成通知
                    if ($new_status == '已完成' && $user_settings && isset($user_settings['order_complete_notification']) && $user_settings['order_complete_notification']) {
                        // 检查是否已经推送过此订单的完成通知
                        $check_push_sql = "SELECT id FROM qingka_wangke_push_log WHERE uid = ? AND type = 'order_complete' AND content LIKE ? AND addtime > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
                        $check_push_result = $DB->prepare_getrow($check_push_sql, [$row['uid'], "%订单【{$oid}】已完成%"]);
                        
                        if (!$check_push_result) {
                            $title = "订单完成通知";
                            $content = "您的订单【{$oid}】已完成！\n";
                            $content .= "课程：{$item['kcname']}\n";
                            $content .= "账号：{$item['user']}\n";
                            $content .= "进度：{$item['process']}\n";
                            $content .= "完成时间：" . date('Y-m-d H:i:s') . "\n";
                            $content .= "感谢您的使用！";
                            tuisong($row['uid'], "order_complete", $title, $content);
                        }
                    }
                    // 订单失败通知
                    if (in_array($new_status, ['失败', '补刷失败', '获取失败']) && $user_settings && isset($user_settings['order_failed_notification']) && $user_settings['order_failed_notification']) {
                        // 检查是否已经推送过此订单的失败通知
                        $check_push_sql = "SELECT id FROM qingka_wangke_push_log WHERE uid = ? AND type = 'order_failed' AND content LIKE ? AND addtime > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
                        $check_push_result = $DB->prepare_getrow($check_push_sql, [$row['uid'], "%订单【{$oid}】处理失败%"]);
                        
                        if (!$check_push_result) {
                            $title = "订单失败通知";
                            $content = "您的订单【{$oid}】处理失败！\n";
                            $content .= "课程：{$item['kcname']}\n";
                            $content .= "账号：{$item['user']}\n";
                            $content .= "进度：{$item['process']}\n";
                            $content .= "失败原因：{$new_status}\n";
                            $content .= "失败时间：" . date('Y-m-d H:i:s') . "\n";
                            $content .= "如有问题请联系客服！";
                            tuisong($row['uid'], "order_failed", $title, $content);
                        }
                    }
                }
            }
        }
        exit('{"code":1,"msg":"同步成功"}');
        break;
    case 'plzt':
        $redis = new Redis();
        $redis->connect("127.0.0.1", "6379");
        $sex = daddslashes($_POST['sex']);
        $rediscode = $redis->ping();
        if ($rediscode == true) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $redis->lPush("plztoid", $oid);
                $DB->query("update qingka_wangke_order set status='待更新' where oid='{$oid}' ");
            }
            wlog($userrow['uid'], "批量同步状态", "批量同步状态入队成功，共入队{$i}条", 0);
            jsonReturn(1, "批量同步状态入队成功，共入队{$i}条，请耐心等待同步");
        } else {
            jsonReturn(-1, "入队失败");
        }
        break;
    case 'plbs':
        $redis = new Redis();
        $redis->connect("127.0.0.1", "6379");
        $sex = daddslashes($_POST['sex']);
        $rediscode = $redis->ping();
        if ($rediscode == true) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $redis->lPush("plbsoid", $oid);
                $DB->query("update qingka_wangke_order set status='待更新' where oid='{$oid}' ");
            }
            wlog($userrow['uid'], "批量补刷", "批量补刷入队成功，共入队{$i}条", 0);
            jsonReturn(1, "批量补刷入队成功，共入队{$i}条，请耐心等待补刷成功");
        } else {
            jsonReturn(-1, "入队失败");
        }
        break;
    case 'plmiaoshua':
        $redis = new Redis();
        $redis->connect("127.0.0.1", "6379");
        $sex = daddslashes($_POST['sex']);
        $rediscode = $redis->ping();
        if ($rediscode == true) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $redis->lPush("plmiaoshuaoid", $oid);
                $DB->query("update qingka_wangke_order set status='待更新' where oid='{$oid}' ");
            }
            wlog($userrow['uid'], "批量转秒", "批量转秒成功，共入队{$i}条", 0);
            jsonReturn(1, "批量转秒入队成功，共入队{$i}条，请耐心等待转秒完成");
        } else {
            jsonReturn(-1, "入队失败");
        }
        break;
    case 'pltx':
        $redis = new Redis();
        $redis->connect("127.0.0.1", "6379");
        $sex = daddslashes($_POST['sex']);
        $rediscode = $redis->ping();
        if ($rediscode == true) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $redis->lPush("pltxoid", $oid);
                $DB->query("update qingka_wangke_order set status='待更新' where oid='{$oid}' ");
            }
            wlog($userrow['uid'], "批量停止", "批量补刷停止成功，共入队{$i}条", 0);
            jsonReturn(1, "批量停止入队成功，共入队{$i}条，请耐心等待停止完成");
        } else {
            jsonReturn(-1, "入队失败");
        }
        break;
    case 'duijie':
        $oid = trim($_GET['oid']);
        $b = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order WHERE oid=? LIMIT 1", [$oid]);
        if ($userrow['uid'] != 1) {
            exit('{"code":-2,"msg":"无权限"}');
        }
        $d = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=?", [$b['cid']]);
        $result = addWk($oid);
        if ($result['code'] == '1') {
            $DB->prepare_query("UPDATE qingka_wangke_order SET `hid`=?,`status`='进行中',`dockstatus`=1,`yid`=? WHERE oid=?", [$d['docking'], $result['yid'], $oid]);
        } else {
            $DB->prepare_query("UPDATE qingka_wangke_order SET `dockstatus`=2 WHERE oid=?", [$oid]);
        }
        exit(json_encode($result, true));
        break;
    case 'ms':
        $oid = trim(strip_tags(daddslashes($_GET['oid'])));
        $b = $DB->get_row("select cid,dockstatus from qingka_wangke_order where oid='{$oid}' ");
        if ($b['dockstatus'] == '99') {
            jsonReturn(1, "我的订单");
        } else {
            $b = msWk($oid);
            if ($b['code'] == 1) {
                $DB->query("update qingka_wangke_user set money=money-0.01 where uid='{$userrow['uid']}' limit 1 ");
                wlog($userrow['uid'], "秒刷", "订单{$oid}成功提交扣除0.01", -0.01);
                jsonReturn(1, $b['msg']);
            } else {
                jsonReturn(-1, $b['msg']);
            }
        }
        break;
    case 'xgmm':
        $xgmm = trim(strip_tags($_GET['xgmm']));
        $oid = $_GET['oid'];
        if (empty($xgmm)) {
            jsonReturn(-1, "密码不能为空");
        }
        if (strlen($xgmm) < 3) {
            jsonReturn(-1, "密码长度至少为3位");
        } else {
            $b = xgmm($oid, $xgmm);
            if ($b['code'] == 1) {
                $sql = "UPDATE qingka_wangke_order SET pass = ? WHERE oid = ?";
                $params = [$xgmm, $oid];
                $DB->prepare_query($sql, $params);
                $sql = "update qingka_wangke_user set money=money-0.05 where uid=? limit 1 ";
                $params = [$userrow['uid']];
                $DB->prepare_query($sql, $params);
                wlog($userrow['uid'], "修改密码", "订单{$oid}修改密码成功扣除0.05", -0.01);
                jsonReturn(1, $b['msg']);
            } else {
                jsonReturn(-1, $b['msg']);
            }
        }
        break;
    case 'qx_order':
        $oid = trim($_GET['oid']);
        $sql = "SELECT * FROM qingka_wangke_order WHERE oid = ?";
        $row = $DB->prepare_getrow($sql, [$oid]);
        if ($row['uid'] != $userrow['uid'] && $userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        } else {
            $sql = "UPDATE qingka_wangke_order SET `status` = '已取消', `dockstatus` = 4 WHERE oid = ?";
            $DB->prepare_query($sql, [$oid]);
            jsonReturn(1, "取消成功");
        }
        break;
    case 'status_order':
        $a = trim($_GET['a']);
        $sex = $_POST['sex'];
        $type = trim($_POST['type']);
        if ($userrow['uid'] == 0) {
            jsonReturn(-1, "老铁，您还没有登录哦！");
        }
        if ($userrow['uid'] == 1) {
            if ($type == 1) {
                $sql = "`status`=?";
            } elseif ($type == 2) {
                $sql = "`dockstatus`=?";
            } else {
                jsonReturn(-1, "无效的操作类型");
            }
        } else {
            if ($type != 1) {
                jsonReturn(-1, "您无权限修改此字段");
            }
            $sql = "`status`=?";
        }
        try {
            foreach ($sex as $oid) {
                $oid = intval($oid);
                if ($oid <= 0) {
                    continue;
                }
                $whereClause = $userrow['uid'] == 1 ? "oid=?" : "uid=? AND oid=?";
                $updateSql = "UPDATE qingka_wangke_order SET {$sql} WHERE {$whereClause}";
                if ($userrow['uid'] == 1) {
                    $params = [$a, $oid];
                } else {
                    $params = [$a, $userrow['uid'], $oid];
                }
                $stmt = $DB->prepare_query($updateSql, $params);
                if (!$stmt) {
                    throw new Exception("更新失败");
                }
                $stmt->close();
            }
            jsonReturn(1, "修改成功");
        } catch (Exception $e) {
            jsonReturn(-1, "未知异常：" . $e->getMessage());
        }
        break;
    case 'tk':
        $sex = daddslashes($_POST['sex']);
        if ($userrow['uid'] == 1) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $order = $DB->get_row("select * from qingka_wangke_order where oid='{$oid}' ");
                $user = $DB->get_row("select * from qingka_wangke_user where uid='{$order['uid']}' ");
                $DB->query("update qingka_wangke_user set money=money+'{$order['fees']}' where uid='{$user['uid']}'");
                $DB->query("update qingka_wangke_order set status='已退款',dockstatus='4' where oid='{$oid}'");
                wlog($user['uid'], "订单退款", "订单ID：{$order['oid']} 订单信息：{$order['user']}{$order['kcname']}被管理员退款", "+{$order['fees']}");
            }
            exit('{"code":1,"msg":"选择的订单已批量退款！可在日志中查看！"}');
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'sc':
        $sex = daddslashes($_POST['sex']);
        if ($userrow['uid'] == 1) {
            for ($i = 0; $i < count($sex); $i++) {
                $oid = $sex[$i];
                $order = $DB->get_row("select * from qingka_wangke_order where oid='{$oid}' ");
                $user = $DB->get_row("select * from qingka_wangke_user where uid='{$order['uid']}' ");
                $DB->query("delete from qingka_wangke_order where oid='{$oid}'");
                wlog($user['uid'], "删除订单信息", "订单ID：{$order['oid']} 订单信息：{$order['user']}{$order['kcname']}被管理员删除", "+0");
            }
            exit('{"code":1,"msg":"选择的订单已批量删除！"}');
        } else {
            exit('{"code":-1,"msg":"别乱搞，单子丢了钱你赔吗？"}');
        }
        break;
    //账号统计
    case 'userquery':
        $cx = $_POST['cx'];
        $page = max(1, (int) $_POST['page']);
        $pagesize = max(1, (int) ($cx['pagesize'] ?? 10));
        $pageu = ($page - 1) * $pagesize;
        $cid = trim($cx['cid'] ?? '');
        $school = trim($cx['school'] ?? '');
        $kcname = trim($cx['kcname'] ?? '');
        if ($userrow['uid'] != '1') {
            $base_sql = "WHERE uid = ?";
            $base_params = [$userrow['uid']];
        } else {
            $base_sql = "WHERE 1=1";
            $base_params = [];
        }
        $conditions = [];
        if (!empty($cid)) {
            $conditions[] = "cid = ?";
            $base_params[] = (int) $cid;
        }
        if (!empty($school)) {
            $conditions[] = "school LIKE ?";
            $base_params[] = "%" . $school . "%";
        }
        if (!empty($kcname)) {
            $conditions[] = "kcname LIKE ?";
            $base_params[] = "%" . $kcname . "%";
        }
        if (!empty($conditions)) {
            $base_sql .= " AND " . implode(" AND ", $conditions);
        }
        $query_sql = "SELECT \r\n                user,\r\n                MAX(school) AS school,\r\n                MAX(pass) AS pass,\r\n                COUNT(user) AS count\r\n              FROM qingka_wangke_order\r\n              {$base_sql}\r\n              GROUP BY user\r\n              ORDER BY MAX(oid) DESC\r\n              LIMIT {$pageu}, {$pagesize}";
        $stmt = $DB->prepare_query($query_sql, $base_params);
        $result = $stmt->get_result();
        $count_sql = "SELECT COUNT(DISTINCT user) AS total FROM qingka_wangke_order {$base_sql}";
        $total_count = $DB->prepare_count($count_sql, $base_params);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = ['school' => $row['school'] ?: 'null', 'user' => $row['user'] ?: 'null', 'pass' => $row['pass'] ?: 'null', 'count' => (int) $row['count']];
        }
        $stmt->close();
        
        // 如果是导出操作，记录日志
        if (isset($_POST['exportAll']) && $_POST['exportAll'] === true) {
            $exportContent = $_POST['exportContent'] ?? '1';
            $contentType = ['1' => '学校+账号+密码+科目数', '2' => '学校+账号+密码', '3' => '账号+密码'][$exportContent] ?? '未知格式';
            wlog($userrow['uid'], "数据导出", "导出用户数据，格式：{$contentType}，共{$total_count}条记录", 0);
        }
        
        exit(json_encode(['code' => 1, 'data' => $data, 'current_page' => (int) $page, 'last_page' => ceil($total_count / $pagesize), 'total_count' => $total_count]));
        break;
    //账号核对
    case 'orderusertest':
        $cid = trim($_POST['cid']);
        $userinfo = $_POST['userinfo'];
        $result = array();
        $sql_condition = $userrow['uid'] != '1' ? "uid = ?" : "1=1";
        $params = $userrow['uid'] != '1' ? [$userrow['uid']] : [];
        $sql = "SELECT oid FROM qingka_wangke_order WHERE " . $sql_condition;
        if ($cid != '') {
            $sql .= " AND cid = ?";
            $params[] = $cid;
        }
        $userinfo2 = explode(" ", $userinfo);
        $user = count($userinfo2) > 2 ? trim($userinfo2[1]) : trim($userinfo2[0]);
        $sql .= " AND user = ?";
        $params[] = $user;
        $row = $DB->prepare_getrow($sql, $params);
        if ($row) {
            $result['code'] = 1;
            $result['data'] = '存在';
        } else {
            $result['code'] = -1;
            $result['data'] = '不存在';
        }
        exit(json_encode($result));
        break;
    //kcid比对
    case 'kcidlist':
        // 安全修复 2026-11-25：page/limit 强制整数化，杜绝 LIMIT 子句注入（addslashes 对无引号数字无效）
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = max(1, min(100, intval($_GET['limit'] ?? 20)));
        $pageu = ($page - 1) * $limit;
        //当前界面
        if ($userrow['uid'] == 1) {
            $a = $DB->query("select * from qingka_wangke_order order by oid desc limit {$pageu},{$limit}");
            $count = $DB->count("select count(*) from qingka_wangke_order");
        } else {
            $a = $DB->query("select * from qingka_wangke_order  where uid='{$userrow['uid']}' order by oid desc limit {$pageu},{$limit}");
            $count = $DB->count("select count(*) from qingka_wangke_order  where uid='{$userrow['uid']}'");
        }
        while ($row = $DB->fetch($a)) {
            $data[] = array('oid' => $row['oid'], 'ptname' => $row['ptname'], 'user' => $row['user'], 'kcname' => $row['kcname'], 'kcid' => $row['kcid'], 'addtime' => $row['addtime'], 'status' => $row['status']);
        }
        //array_multisort($sort, SORT_ASC, $rate, SORT_ASC, $data);
        $data = array('code' => 1, 'data' => $data, "count" => $count);
        exit(json_encode($data));
        break;
    //我的上级
    case 'uuidinfo':
        if ($userrow['uuid'] == 1) {
            $uuid = $DB->get_row("select addprice,endtime from qingka_wangke_user where uid='{$userrow['uuid']}'");
            $data = array('code' => 1, 'msg' => '查询成功', 'money' => '站长信息无权查看！', 'zcz' => '站长信息无权查看！', 'addprice' => $uuid['addprice'], 'yqm' => '站长信息无权查看！', 'addtime' => '站长信息无权查看！', 'endtime' => $uuid['endtime'], 'dailishu' => '站长信息无权查看！');
        } else {
            $uuid = $DB->get_row("select * from qingka_wangke_user where uid='{$userrow['uuid']}'");
            $dltj = $DB->count("select count(uid) from qingka_wangke_user where uuid='{$userrow['uuid']}'");
            $data = array('code' => 1, 'msg' => '查询成功', 'money' => round($uuid['money'], 2), 'zcz' => $uuid['zcz'], 'addprice' => $uuid['addprice'], 'yqm' => $uuid['yqm'], 'addtime' => $uuid['addtime'], 'endtime' => $uuid['endtime'], 'dailishu' => $dltj);
        }
        exit(json_encode($data));
        break;
    //代理管理
    case 'adduser':
        if ($conf['user_htkh'] == '0') {
            jsonReturn(-1, "暂停开户，具体开放时间等通知");
        }
        parse_str(daddslashes($_POST['data']), $row);
        $type = daddslashes($_POST['type']);
        $row['user'] = trim($row['user']);
        $row['pass'] = trim($row['pass']);
        if (empty($row['name']) || empty($row['user']) || empty($row['pass']) || empty($row['addprice'])) {
            exit('{"code":-2,"msg":"所有项目不能为空"}');
        }
        if (!preg_match('/[1-9]([0-9]{4,10})/', $row['user'])) {
            exit('{"code":-1,"msg":"账号必须为QQ号"}');
        }
        // 自动添加@qq.com后缀
        if (strpos($row['user'], '@') === false) {
            $row['user'] = $row['user'] . '@qq.com';
        }
        // 使用预处理查询判断账号是否存在
        $sql = "SELECT * FROM qingka_wangke_user WHERE user = ?";
        $params = [$row['user']];
        $existingUser = $DB->prepare_getrow($sql, $params);
        if ($existingUser) {
            exit('{"code":-1,"msg":"该账号已存在"}');
        }
        // 使用预处理查询判断昵称是否存在
        $sql = "SELECT * FROM qingka_wangke_user WHERE name = ?";
        $params = [$row['name']];
        $existingName = $DB->prepare_getrow($sql, $params);
        if ($existingName) {
            exit('{"code":-1,"msg":"该昵称已存在"}');
        }
        // 标准化为两位小数的整数分，避免浮点取模及 '0.95' 字符串比较误差。
        $rateText = trim((string)$row['addprice']);
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $rateText)) {
            jsonReturn(-1, "费率格式不合法，请使用最多两位小数");
        }
        $rateCents = (int)round((float)$rateText * 100);
        if (abs(((float)$rateText * 100) - $rateCents) > 0.00001 || $rateCents % 5 !== 0) {
            jsonReturn(-1, "请输入单价为0.05的倍数");
        }
        $parentRateCents = (int)round((float)$userrow['addprice'] * 100);
        if ($rateCents < $parentRateCents) {
            jsonReturn(-1, "费率不能比自己低哦");
        }
        // 可开户费率范围按现有等级放宽，支持 0.95 等合法0.05档位。
        if ($rateCents < 5 || $rateCents > 100) {
            jsonReturn(-1, "费率不合法！");
        }
        $row['addprice'] = number_format($rateCents / 100, 2, '.', '');
        $cz = 0;
        $h = $DB->query("select * from qingka_wangke_dengji");
        while ($row1 = $DB->fetch($h)) {
            if ($row['addprice'] == $row1['rate']) {
                if ($row1['addkf'] == 1) {
                    $cz = $row1['money'];
                }
            }
        }
        $kochu = round($cz * ($userrow['addprice'] / $row['addprice']), 2);
        $kochu2 = $kochu + $conf['user_ktmoney'];
        if ($type != 1) {
            jsonReturn(1, "开通扣{$conf['user_ktmoney']}积分开户费，并自动给下级充值{$cz}积分，将扣除{$kochu}余额");
        }
        if ($userrow['money'] >= $kochu2) {
            // 使用password_hash加密密码
            $hashed_pass = password_hash($row['pass'], PASSWORD_DEFAULT);
            // 使用预处理插入新用户
            $sql = "INSERT INTO qingka_wangke_user (uuid, user, pass, name, addprice, addtime) VALUES (?, ?, ?, ?, ?, ?)";
            $params = [$userrow['uid'], $row['user'], $hashed_pass, $row['name'], $row['addprice'], $date];
            $DB->prepare_query($sql, $params);
            // 使用预处理更新用户余额
            $sql = "UPDATE qingka_wangke_user SET money = money - ? WHERE uid = ?";
            $params = [$conf['user_ktmoney'], $userrow['uid']];
            $DB->prepare_query($sql, $params);
            wlog($userrow['uid'], "添加商户", "添加商户{$row['user']}成功!扣费{$conf['user_ktmoney']}积分!", "-{$conf['user_ktmoney']}");
            if ($cz != 0) {
                // 使用预处理更新下级用户金额
                $sql = "UPDATE qingka_wangke_user SET money = ?, zcz = zcz + ? WHERE user = ?";
                $params = [$cz, $cz, $row['user']];
                $DB->prepare_query($sql, $params);
                // 使用预处理更新上级用户金额
                $sql = "UPDATE qingka_wangke_user SET money = money - ? WHERE uid = ?";
                $params = [$kochu, $userrow['uid']];
                $DB->prepare_query($sql, $params);
                wlog($userrow['uid'], "代理充值", "成功给账号为[{$row['user']}]的靓仔充值{$cz}积分,扣除{$kochu}积分", -$kochu);
                $is = $DB->get_row("select uid from qingka_wangke_user where user='{$row['user']}' limit 1");
                wlog($is['uid'], "上级充值", "你上面的靓仔[{$userrow['name']}]成功给你充值{$cz}积分", +$cz);
            }
            exit('{"code":1,"msg":"添加成功"}');
        } else {
            jsonReturn(-1, "余额不足开户，开户需扣除开户费{$conf['user_ktmoney']}积分，及余额{$kochu}积分");
        }
        break;
    case 'khcz':
        if ($userrow['khqx'] != 1 && $userrow['uid'] != 1) {
            exit('{"code":-1,"msg":"您没有跨户权限"}');
        }
        if ($userrow['uuid'] != 1) {
            exit('{"code":-1,"msg":"你想干嘛"}');
        }
        $uid = trim(strip_tags(daddslashes($_POST['uid'])));
        $money = trim(strip_tags(daddslashes($_POST['money'])));
        if (!preg_match('/^(-)?[0-9.]+$/', $money)) {
            exit('{"code":-1,"msg":"充值金额不合法"}');
        }
        if ($money < ($conf['khcz_min_amount'] ?? 20) && $userrow['uid'] != 1) {
            exit('{"code":-1,"msg":"跨户充值' . ($conf['khcz_min_amount'] ?? 20) . '起"}');
        }
        // 使用预处理查询目标用户
        $sql = "SELECT * FROM qingka_wangke_user WHERE uid = ? LIMIT 1";
        $params = [$uid];
        $row = $DB->prepare_getrow($sql, $params);
        if ($userrow['uid'] == $uid) {
            exit('{"code":-1,"msg":"自己不能给自己充值哦"}');
        }
        $kochu = round($money * ($userrow['addprice'] / $row['addprice']), 2);
        if ($userrow['money'] < $kochu) {
            exit('{"code":-1,"msg":"您当前积分不足,无法充值"}');
        }
        if ($kochu == 0) {
            exit('{"code":-1,"msg":"你在干你妈臭逼呢？"}');
        }
        $wdkf = round($userrow['money'] - $kochu, 2);
        $xjkf = round($row['money'] + $money, 2);
        // 使用预处理更新用户余额
        $sql1 = "UPDATE qingka_wangke_user SET money = ? WHERE uid = ?";
        $params1 = [$wdkf, $userrow['uid']];
        $DB->prepare_query($sql1, $params1);
        $sql2 = "UPDATE qingka_wangke_user SET money = ?, zcz = zcz + ? WHERE uid = ?";
        $params2 = [$xjkf, $money, $uid];
        $DB->prepare_query($sql2, $params2);
        wlog($userrow['uid'], "代理充值", "成功给账号为[{$row['user']}]的靓仔充值{$money}积分,扣除{$kochu}积分", -$kochu);
        wlog($row['uid'], "跨户充值", "{$userrow['name']}成功给你充值{$money}积分", +$money);
        exit('{"code":1,"msg":"充值' . $money . '积分成功,实际扣费' . $kochu . '积分"}');
        break;
    case 'userlist':
        $keyword = trim(strip_tags(daddslashes($_POST['keyword'])));
        $page = trim(daddslashes($_POST['page']));
        $pagesize = 10;
        $pageu = ($page - 1) * $pagesize;
        // 当前界面
        $sql = "WHERE 1=1";
        $params = [];
        if ($userrow['uid'] != '1') {
            $sql .= " AND uuid=?";
            $params[] = $userrow['uid'];
        }
        if ($keyword !== "") {
            $likeValue = "%{$keyword}%";
            $sql .= " AND (uid = ? OR user LIKE ? OR name LIKE ? OR yqm LIKE ? OR addprice LIKE ? OR money LIKE ? OR uuid = ?)";
            $params[] = $keyword;
            $params[] = $likeValue;
            $params[] = $likeValue;
            $params[] = $likeValue;
            $params[] = $likeValue;
            $params[] = $likeValue;
            $params[] = $keyword;
        }
        $sql_select = "SELECT * FROM qingka_wangke_user {$sql} ORDER BY uid DESC LIMIT {$pageu}, {$pagesize}";
        $a = $DB->prepare_query($sql_select, $params);
        $result = $a->get_result();
        $sql_count = "SELECT COUNT(*) FROM qingka_wangke_user {$sql}";
        $count_stmt = $DB->prepare_query($sql_count, $params);
        $count_result = $count_stmt->get_result();
        $count_row = $count_result->fetch_row();
        $count1 = $count_row[0];
        $count_stmt->close();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            // 确保所有必要字段都有默认值
            $row['pass'] = "这还能让你知道？";
            $row['zcz'] = isset($row['zcz']) ? $row['zcz'] : '0';
            $row['yqm'] = isset($row['yqm']) ? $row['yqm'] : '';
            $row['active'] = isset($row['active']) ? $row['active'] : '1';
            $row['khqx'] = isset($row['khqx']) ? $row['khqx'] : '0';
            $row['endtime'] = isset($row['endtime']) ? $row['endtime'] : '';
            if ($row['key'] != '0') {
                $row['key'] = '1';
            }
            $order_sql = "SELECT COUNT(oid) FROM qingka_wangke_order WHERE uid=?";
            $order_params = [$row['uid']];
            $dd = $DB->prepare_count($order_sql, $order_params);
            $row['dd'] = $dd;
            $data[] = $row;
        }
        $a->close();
        $last_page = ceil($count1 / $pagesize);
        // 取最大页数
        $data = array('code' => 1, 'data' => $data, "current_page" => (int) $page, "last_page" => $last_page);
        exit(json_encode($data));
        break;
    case 'szyqm':
        $uid = trim($_POST['uid']);
        $yqm = trim($_POST['yqm']);
        if (strlen($yqm) < 4) {
            jsonReturn(-1, "邀请码最少4位，且必须为数字");
        }
        if (!is_numeric($yqm)) {
            jsonReturn(-1, "请正确输入邀请码，必须为数字");
        }
        if ($DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE yqm = ?", [$yqm])) {
            jsonReturn(-1, "该邀请码已被使用，请换一个");
        }
        $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid = ?", [$uid]);
        if ($userrow['uid'] == '1') {
            $DB->prepare_query("UPDATE qingka_wangke_user SET yqm = ? WHERE uid = ?", [$yqm, $uid]);
            wlog($userrow['uid'], "设置邀请码", "给下级设置邀请码{$yqm}成功", '0');
            jsonReturn(1, "设置成功");
        } elseif ($userrow['uid'] == $a['uuid']) {
            $DB->prepare_query("UPDATE qingka_wangke_user SET yqm = ? WHERE uid = ?", [$yqm, $uid]);
            wlog($userrow['uid'], "设置邀请码", "给下级设置邀请码{$yqm}成功", '0');
            jsonReturn(1, "设置成功");
        } else {
            jsonReturn(-1, "无权限");
        }
        break;
    case 'adddjlist':
        $a = $DB->query("select * from qingka_wangke_dengji where status=1 and rate>='{$userrow['addprice']}' order by sort desc");
        while ($row = $DB->fetch($a)) {
            $data[] = array('sort' => $row['sort'], 'name' => $row['name'], 'rate' => $row['rate']);
        }
        foreach ($data as $key => $row) {
            $sort[$key] = $row['sort'];
            $name[$key] = $row['name'];
            $rate[$key] = $row['rate'];
        }
        array_multisort($sort, SORT_ASC, $rate, SORT_ASC, $data);
        $data = array('code' => 1, 'data' => $data);
        exit(json_encode($data));
        break;
    case 'userjk':
        $uid = trim(strip_tags(daddslashes($_POST['uid'] ?? '')));
        $money = trim(strip_tags(daddslashes($_POST['money'] ?? '')));
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $money) || (float)$money <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '充值金额不合法']));
        }
        if ((float)$money < 1 && (int)$userrow['uid'] !== 1) {
            exit(json_encode(['code' => -1, 'msg' => '最低充值1积分']));
        }
        $target = $DB->prepare_getrow("SELECT uid, uuid, user, money FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
        if (!$target) jsonReturn(-1, "代理不存在");
        if ((int)$target['uuid'] !== (int)$userrow['uid'] && (int)$userrow['uid'] !== 1) {
            jsonReturn(-1, "该用户不是你的下级，无法充值");
        }
        if ((int)$target['uid'] === (int)$userrow['uid']) jsonReturn(-1, "自己不能给自己充值哦");

        // 上级实扣与下级到账一致，不按费率比例加价。
        $charge = round((float)$money, 2);
        if ((float)$userrow['money'] < $charge) jsonReturn(-1, "余额不足，需要{$charge}积分");
        $newParentBalance = round((float)$userrow['money'] - $charge, 2);
        $newChildBalance = round((float)$target['money'] + $charge, 2);
        $DB->query("START TRANSACTION");
        try {
            $parentLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$userrow['uid']]);
            $childLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$uid]);
            if (!$parentLock || !$childLock || (float)$parentLock['money'] < $charge) {
                $DB->query("ROLLBACK");
                jsonReturn(-1, "余额不足或用户状态已变化，请重试");
            }
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? WHERE uid=?", [$charge, $userrow['uid']]);
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=money+?, zcz=zcz+? WHERE uid=?", [$charge, $charge, $uid]);
            $DB->query("COMMIT");
        } catch (Throwable $e) {
            $DB->query("ROLLBACK");
            jsonReturn(-1, "充值失败，请重试");
        }
        wlog($userrow['uid'], "代理充值", "给代理{$target['user']}充值{$charge}积分，实扣{$charge}积分", -$charge);
        wlog($target['uid'], "上级充值", "{$userrow['name']}给你充值{$charge}积分", +$charge);
        exit(json_encode(['code' => 1, 'msg' => "充值{$charge}积分成功，实际扣费{$charge}积分"]));
        break;
    case 'userkc':
        $uid = trim(strip_tags(daddslashes($_POST['uid'])));
        $money = trim(strip_tags(daddslashes($_POST['money'])));
        if (!preg_match('/^[0-9.]+$/', $money)) {
            exit('{"code":-1,"msg":"扣除金额不合法"}');
        }
        if ($money <= 0) {
            exit('{"code":-1,"msg":"扣除金额必须大于0"}');
        }
        $row = $DB->get_row("select * from qingka_wangke_user where uid='{$uid}' limit 1");
        if (!$row) {
            exit('{"code":-1,"msg":"用户不存在"}');
        }
        if ($row['uuid'] != $userrow['uid'] && $userrow['uid'] != 1) {
            exit('{"code":-1,"msg":"该用户不是你的下级,无法扣除余额"}');
        }
        if ($userrow['uid'] == $uid) {
            exit('{"code":-1,"msg":"自己不能给自己扣款哦"}');
        }
        if ($row['money'] < $money) {
            exit('{"code":-1,"msg":"该用户余额不足,当前余额:' . $row['money'] . '积分"}');
        }
        // 扣除下级余额
        $new_balance = round($row['money'] - $money, 2);
        $DB->query("update qingka_wangke_user set money='{$new_balance}' where uid='{$uid}'");
        // 记录日志
        wlog($userrow['uid'], "余额扣除", "成功扣除账号为[{$row['user']}]的余额{$money}积分", 0);
        wlog($row['uid'], "余额扣除", "{$userrow['name']}扣除你的余额{$money}积分", -$money);
        exit('{"code":1,"msg":"成功扣除' . $money . '积分,该用户剩余余额:' . $new_balance . '积分"}');
        break;
    case 'userkc1':
        $uid = trim(strip_tags(daddslashes($_POST['uid'] ?? '')));
        $money = trim(strip_tags(daddslashes($_POST['money'] ?? '')));
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $money) || (float)$money <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '金额不合法']));
        }
        $target = $DB->prepare_getrow("SELECT uid, uuid, user, money FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
        if (!$target) jsonReturn(-1, "用户不存在");
        if ((int)$target['uuid'] !== (int)$userrow['uid'] && (int)$userrow['uid'] !== 1) jsonReturn(-1, "该用户不是你的下级，无法处理");
        if ((int)$target['uid'] === (int)$userrow['uid']) jsonReturn(-1, "不能操作自己的账户");
        $amount = round((float)$money, 2);
        if ((float)$userrow['money'] < $amount) jsonReturn(-1, "余额不足，需要{$amount}积分");
        $DB->query("START TRANSACTION");
        try {
            $parentLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$userrow['uid']]);
            $childLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$uid]);
            if (!$parentLock || !$childLock || (float)$parentLock['money'] < $amount) {
                $DB->query("ROLLBACK");
                jsonReturn(-1, "余额不足或用户状态已变化，请重试");
            }
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? WHERE uid=?", [$amount, $userrow['uid']]);
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=money+?, zcz=zcz+? WHERE uid=?", [$amount, $amount, $uid]);
            $DB->query("COMMIT");
        } catch (Throwable $e) {
            $DB->query("ROLLBACK");
            jsonReturn(-1, "操作失败，请重试");
        }
        wlog($userrow['uid'], "代理充值", "给代理{$target['user']}充值{$amount}积分，实扣{$amount}积分", -$amount);
        wlog($target['uid'], "上级充值", "{$userrow['name']}给你充值{$amount}积分", +$amount);
        exit(json_encode(['code' => 1, 'msg' => "充值{$amount}积分成功，实际扣费{$amount}积分"]));
        break;
    case 'usergj':
        parse_str(daddslashes($_POST['data'] ?? ''), $formData);
        $uid = trim((string)($formData['uid'] ?? ''));
        $addprice = trim((string)($formData['addprice'] ?? ''));
        $type = trim((string)($_POST['type'] ?? ''));
        if ($uid === '' || !ctype_digit($uid) || !preg_match('/^\d+(?:\.\d{1,2})?$/', $addprice)) {
            jsonReturn(-1, "费率或用户编号不合法");
        }
        $uid = (int)$uid;
        $rateCents = (int)round((float)$addprice * 100);
        if (abs((float)$addprice * 100 - $rateCents) > 0.00001 || $rateCents % 5 !== 0 || $rateCents < 5 || $rateCents > 100) {
            jsonReturn(-1, "费率需为0.05的倍数，范围0.05至1.00");
        }
        $target = $DB->prepare_getrow("SELECT uid, uuid, user, name, addprice, money FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
        if (!$target) jsonReturn(-1, "代理不存在");
        $isAdmin = (int)$userrow['uid'] === 1;
        if ((int)$target['uuid'] !== (int)$userrow['uid'] && !$isAdmin) jsonReturn(-1, "只能修改自己的直属代理费率");
        if ($uid === (int)$userrow['uid']) jsonReturn(-1, "自己不能给自己改价哦");
        $parentRateCents = (int)round((float)$userrow['addprice'] * 100);
        if (!$isAdmin && $rateCents < $parentRateCents) jsonReturn(-1, "下级费率不能低于上级费率");
        if ((float)$addprice == (float)$target['addprice']) jsonReturn(-1, "该代理已经是{$addprice}费率");

        // 站长(uid=1)改价只更新费率，不重算余额、不收费、不自动给下级充值。
        if ($isAdmin) {
            if ($type !== '1') {
                jsonReturn(1, "确认将代理 {$target['name']} 的费率改为{$addprice}？账户余额不会变动");
            }
            $normalizedRate = number_format($rateCents / 100, 2, '.', '');
            $stmt = $DB->prepare_query("UPDATE qingka_wangke_user SET addprice=? WHERE uid=?", [$normalizedRate, $uid]);
            if (!$stmt || $stmt->affected_rows !== 1) jsonReturn(-1, "费率更新失败，请刷新后重试");
            wlog($userrow['uid'], "修改费率", "站长修改代理{$target['name']}费率为{$normalizedRate}，账户余额未变动", 0);
            wlog($uid, "修改费率", "站长将你的费率修改为{$normalizedRate}，账户余额未变动", 0);
            jsonReturn(1, "费率修改成功，账户余额未变动");
        }

        // 普通上级保留既有改价逻辑，包括按比例调整余额、自动充值与手续费。
        if ($addprice > $target['addprice']) jsonReturn(-1, "下调费率，请联系管理员");
        if ($addprice < '0.2') jsonReturn(-1, "你在干什么？");
        $newChildBalance = round((float)$target['money'] / (float)$target['addprice'] * (float)$addprice, 2);
        $balanceDelta = round($newChildBalance - (float)$target['money'], 2);
        $cz = 0;
        $h = $DB->query("SELECT * FROM qingka_wangke_dengji");
        while ($level = $DB->fetch($h)) {
            if ((float)$addprice == (float)$level['rate'] && (int)$level['gjkf'] === 1) $cz = (float)$level['money'];
        }
        $kochu = round($cz * ((float)$userrow['addprice'] / (float)$addprice), 2);
        $rateChangeFee = 1.00;
        $required = round($kochu + $newChildBalance + $rateChangeFee, 2);
        if ($type !== '1') {
            jsonReturn(1, "改价需1积分手续费；代理余额按比例调整为{$newChildBalance}，自动充值{$cz}积分，上级另扣{$kochu}积分");
        }
        if ((float)$userrow['money'] < $required) {
            jsonReturn(-1, "余额不足，改价需手续费1积分、余额调整{$newChildBalance}积分及自动充值扣款{$kochu}积分");
        }
        $DB->query("START TRANSACTION");
        try {
            $parentLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$userrow['uid']]);
            $targetLock = $DB->prepare_getrow("SELECT money FROM qingka_wangke_user WHERE uid=? FOR UPDATE", [$uid]);
            if (!$parentLock || !$targetLock || (float)$parentLock['money'] < $required) {
                $DB->query("ROLLBACK");
                jsonReturn(-1, "余额不足或账户状态已变化，请刷新后重试");
            }
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? WHERE uid=?", [$rateChangeFee + $kochu, $userrow['uid']]);
            $DB->prepare_query("UPDATE qingka_wangke_user SET money=?, addprice=? WHERE uid=?", [$newChildBalance, number_format($rateCents / 100, 2, '.', ''), $uid]);
            if ($cz != 0) $DB->prepare_query("UPDATE qingka_wangke_user SET money=money+?, zcz=zcz+? WHERE uid=?", [$cz, $cz, $uid]);
            $DB->query("COMMIT");
        } catch (Throwable $e) {
            $DB->query("ROLLBACK");
            jsonReturn(-1, "改价失败，请重试");
        }
        wlog($userrow['uid'], "修改费率", "修改代理{$target['name']}费率为{$addprice}，扣除1积分手续费，余额按比例调整", -$rateChangeFee - $kochu);
        wlog($uid, "修改费率", "{$userrow['name']}将你的费率修改为{$addprice}，余额已按比例调整", $balanceDelta + $cz);
        if ($cz != 0) {
            wlog($userrow['uid'], "代理充值", "成功给账号为[{$target['user']}]的靓仔充值{$cz}积分,扣除{$kochu}积分", -$kochu);
            wlog($uid, "上级充值", "{$userrow['name']}给你充值{$cz}积分", +$cz);
        }
        jsonReturn(1, "费率修改成功");
        break;
    case 'user_czmm':
        $uid = trim(strip_tags(daddslashes($_POST['uid'])));
        if ($userrow['uid'] == $uid) {
            jsonReturn(-1, "自己不能给自己重置哦");
        }
        // 使用参数化查询
        $sql = "SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1";
        $row = $DB->prepare_getrow($sql, [$uid]);
        if ($row['uuid'] != $userrow['uid'] && $userrow['uid'] != 1) {
            exit('{"code":-1,"msg":"该用户你的不是你的下级,无法重置"}');
        } else {
            // 使用password_hash加密默认密码
            $default_pass = '1234567';
            $hashed_pass = password_hash($default_pass, PASSWORD_DEFAULT);
            $sql2 = "UPDATE qingka_wangke_user SET pass=? WHERE uid=?";
            $DB->prepare_query($sql2, [$hashed_pass, $uid]);
            wlog($row['uid'], "重置密码", "成功重置UID为{$uid}的密码为1234567", 0);
            jsonReturn(1, "成功重置密码为1234567");
        }
        break;
    case 'user_delete':
        $uid = trim((string)($_POST['uid'] ?? ''));
        if ($uid === '' || !ctype_digit($uid)) jsonReturn(-1, "用户UID无效");
        $uid = (int)$uid;
        if ($uid <= 1 || $uid === (int)$userrow['uid']) jsonReturn(-1, "该用户不能删除");
        $target = $DB->prepare_getrow("SELECT uid, uuid, user, name FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
        if (!$target) jsonReturn(-1, "代理不存在或已删除");
        if ((int)$target['uuid'] !== (int)$userrow['uid'] && (int)$userrow['uid'] !== 1) jsonReturn(-1, "只能删除自己的直属代理");
        $childCount = (int)$DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_user WHERE uuid=?", [$uid]);
        if ($childCount > 0) jsonReturn(-1, "该代理仍有下级，请先处理其下级代理");
        $deleted = $DB->prepare_query("DELETE FROM qingka_wangke_user WHERE uid=? AND uuid=?", [$uid, $target['uuid']]);
        if (!$deleted || $deleted->affected_rows !== 1) jsonReturn(-1, "删除失败，请刷新后重试");
        wlog($userrow['uid'], "删除代理", "删除直属代理 UID {$uid}（{$target['user']} / {$target['name']}）", 0);
        jsonReturn(1, "代理已删除");
        break;
    case 'user_ban':
        $uid = $_POST['uid'];
        $active = $_POST['active'];
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        if ((string)$userrow['uid'] === (string)$uid) {
            jsonReturn(-1, "你封你牛魔呢？瞎啊");
        }
        if ($active == 1) {
            $a = 0;
            $b = "封禁商户";
        } else {
            $a = 1;
            $b = "解封商户";
        }
        $sql = "UPDATE qingka_wangke_user SET active = ? WHERE uid = ?";
        $params = [$a, $uid];
        $DB->prepare_query($sql, $params);
        wlog($userrow['uid'], $b, "{$b}[UID {$uid}]成功", 0);
        jsonReturn(1, "操作成功");
        break;
    case 'khqx':
        $uid = $_POST['uid'];
        $active = $_POST['khqx'];
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid = ?", [$uid]);
        if ($row['uuid'] != 1) {
            jsonReturn(-1, "只能给直属用户开通跨户权限");
        }
        if ($active == 1) {
            $a = 0;
            $b = "关闭商户跨户充值权限";
        } else {
            $a = 1;
            $b = "开通商户跨户充值权限";
        }
        $sql = "UPDATE qingka_wangke_user SET khqx = ? WHERE uid = ?";
        $params = [$a, $uid];
        $DB->prepare_query($sql, $params);
        wlog($userrow['uid'], $b, "{$b}[UID {$uid}]成功", 0);
        jsonReturn(1, "{$b}成功");
        break;
    //用户信息
    case 'userinfo':
        if ($islogin != 1) {
            exit('{"code":-10,"msg":"请先登录"}');
        }
        $a = $DB->get_row("select uid,user,notice from qingka_wangke_user where uid='{$userrow['uuid']}' ");
        $dd = $DB->count("select count(oid) from qingka_wangke_order where uid='{$userrow['uid']}' ");
        if ($userrow['addprice'] < 0.1) {
            $DB->query("update qingka_wangke_user set addprice='1' where uid='{$userrow['uid']}' ");
            jsonReturn(-9, "大佬，我得罪不起您啊，有什么做的不好的地方尽管提出来，我小本生意，经不起折腾，还望多多包涵");
        }
        if ($userrow['uid'] != 1) {
            if ((int) $userrow['money'] - (int) '0.1' > (int) $userrow['zcz']) {
                $DB->query("update qingka_wangke_user set money='{$zcz}',active='0' where uid='{$userrow['uid']}' ");
                jsonReturn(-9, "账号异常，请联系你老大");
            }
        }
        $djname = $DB->get_row("select name from qingka_wangke_dengji where rate='{$userrow['addprice']}' ");
        $dlzs = $DB->count("select count(uid) from qingka_wangke_user where uuid='{$userrow['uid']}' ");
        $dldl = $DB->count("select count(uid) from qingka_wangke_user where uuid='{$userrow['uid']}' and endtime>'{$jtdate}' ");
        $dlzc = $DB->count("select count(uid) from qingka_wangke_user where uuid='{$userrow['uid']}' and addtime>'{$jtdate}' ");
        $jrjd = $DB->count("select count(uid) from qingka_wangke_order where uid='{$userrow['uid']}' and addtime>'{$jtdate}' ");
        $dailitongji = array('dlzc' => $dlzc, 'dldl' => $dldl, 'dlxd' => $dlxd, 'dlzs' => $dlzs, 'jrjd' => $jrjd);
        $data = array('code' => 1, 'msg' => '查询成功', 'name' => $userrow['name'], 'uid' => $userrow['uid'], 'user' => $userrow['user'], 'money' => round($userrow['money'], 2), 'coin' => round(isset($userrow['coin']) ? $userrow['coin'] : 0, 2), 'addprice' => $userrow['addprice'], 'djname' => $djname['name'], 'key' => $userrow['key'], 'sjuser' => $a['user'], 'dd' => $dd, 'zcz' => $userrow['zcz'], 'yqm' => $userrow['yqm'], 'yqprice' => $userrow['yqprice'], 'addtime' => $userrow['addtime'], 'dailitongji' => $dailitongji);
        exit(json_encode($data));
        break;
    case 'yqprice':
        $yqprice = trim(strip_tags(daddslashes($_POST['yqprice'])));
        $input_yqm = trim(strip_tags(daddslashes($_POST['yqm'])));
        if (!is_numeric($yqprice)) {
            jsonReturn(-1, "请正确输入费率，必须为数字");
        }
        if ($yqprice < $userrow['addprice']) {
            jsonReturn(-1, "下级默认费率不能比你低哦");
        }
        if ($yqprice < 0.2) {
            jsonReturn(-1, "邀请费率最低设置为0.25");
        }
        if ($yqprice * 100 % 5 != 0) {
            jsonReturn(-1, "邀请费率必须为0.05的倍数");
        }
        $has_input_yqm = $input_yqm != "";
        $has_original_yqm = $userrow['yqm'] != "";
        if ($has_input_yqm) {
            if (strlen($input_yqm) > 8) {
                jsonReturn(-1, "邀请码过长，不能超过8位");
            }
            if (!preg_match('/^[a-zA-Z0-9]+$/', $input_yqm)) {
                jsonReturn(-1, "邀请码只能包含数字和字母");
            }
            $sql = "SELECT uid FROM qingka_wangke_user WHERE yqm = ?";
            $result = $DB->prepare_getrow($sql, [$input_yqm]);
            if ($result) {
                jsonReturn(-1, "该邀请码已被使用，请更换其他邀请码");
            }
            $yqm = $input_yqm;
        } else {
            if ($has_original_yqm) {
                $yqm = $userrow['yqm'];
            } else {
                $yqm = random(5, 5);
                $sql = "SELECT uid FROM qingka_wangke_user WHERE yqm = ?";
                $result = $DB->prepare_getrow($sql, [$yqm]);
                if ($result) {
                    $yqm = random(6, 5);
                }
            }
        }
        if (!$has_original_yqm && !$has_input_yqm) {
            $deduct = 1;
        } elseif ($has_original_yqm && !$has_input_yqm) {
            $deduct = 0;
        } elseif ($has_original_yqm && $has_input_yqm) {
            $deduct = 5;
        } else {
            $deduct = 6;
        }
        if ($userrow['money'] < $deduct) {
            jsonReturn(-1, "余额不足{$deduct}元，无法操作");
        }
        $update_sql = "UPDATE qingka_wangke_user SET yqprice = ?";
        $params = [$yqprice];
        if ($yqm != $userrow['yqm']) {
            $update_sql .= ", yqm = ?";
            $params[] = $yqm;
        }
        if ($deduct > 0) {
            $update_sql .= ", money = money - ?";
            $params[] = $deduct;
        }
        $update_sql .= " WHERE uid = ?";
        $params[] = $userrow['uid'];
        $DB->prepare_query($update_sql, $params);
        $action = $userrow['yqm'] == "" ? "开通" : "修改";
        wlog($userrow['uid'], "{$action}邀请码", "用户{$action}邀请码（{$yqm}）成功!扣费{$deduct}积分", "-{$deduct}");
        if ($deduct == 0) {
            jsonReturn(1, "设置成功");
        } else {
            jsonReturn(1, "{$action}成功! 扣除 {$deduct} 积分");
        }
        break;
    case 'ktapi':
        $type = trim(strip_tags(daddslashes($_GET['type'])));
        $uid = trim(strip_tags(daddslashes($_GET['uid'])));
        $key = random(32);
        $key_md5 = md5($key);
        if ($type == 1) {
            if ($userrow['money'] < 200) {
                if ($userrow['money'] >= 10) {
                    $sql = "update qingka_wangke_user set `key`=?, `money`=`money`-10 where uid=?";
                    $params = [$key_md5, $userrow['uid']];
                    $DB->prepare_query($sql, $params);
                    wlog($userrow['uid'], "开通接口", "开通接口成功!扣费10积分", '-10');
                    exit(json_encode(['code' => 1, 'msg' => "花费10积分开通接口成功", 'key' => $key, 'keymd5' => $key_md5]));
                } else {
                    exit(json_encode(['code' => -1, 'msg' => "余额不足"]));
                }
            } else {
                $sql = "update qingka_wangke_user set `key`=? where uid=?";
                $params = [$key_md5, $userrow['uid']];
                $DB->prepare_query($sql, $params);
                wlog($userrow['uid'], "开通接口", "免费开通接口成功!", '0');
                exit(json_encode(['code' => 1, 'msg' => "免费开通成功", 'key' => $key, 'keymd5' => $key_md5]));
            }
        } elseif ($type == 2) {
            if ($userrow['money'] < 5) {
                wlog($userrow['uid'], "开通接口", "尝试给下级UID{$uid}开通接口失败! 原因：余额不足", '0');
                exit(json_encode(['code' => -2, 'msg' => "余额不足以开通"]));
            } else {
                if (empty($uid)) {
                    exit(json_encode(['code' => -2, 'msg' => "uid不能为空"]));
                }
                $sql1 = "update qingka_wangke_user set `key`=? where uid=?";
                $params1 = [$key_md5, $uid];
                $DB->prepare_query($sql1, $params1);
                $sql2 = "update qingka_wangke_user set `money`=`money`-5 where uid=?";
                $params2 = [$userrow['uid']];
                $DB->prepare_query($sql2, $params2);
                wlog($userrow['uid'], "开通接口", "给下级代理UID{$uid}开通接口成功!扣费5积分", '-5');
                wlog($uid, "开通接口", "你上级给你开通API接口成功!", '0');
                exit(json_encode(['code' => 1, 'msg' => "花费5积分开通成功"]));
            }
        } elseif ($type == 3) {
            if ($userrow['key'] == "0") {
                exit(json_encode(['code' => -1, 'msg' => "请先开通key"]));
            } elseif ($userrow['key'] != "") {
                $sql = "update qingka_wangke_user set `key`=? where uid=?";
                $params = [$key_md5, $userrow['uid']];
                $DB->prepare_query($sql, $params);
                wlog($userrow['uid'], "开通接口", "更换接口成功", '0');
                exit(json_encode(['code' => 1, 'msg' => "获取成功", 'key' => $key, 'keymd5' => $key_md5]));
            }
        } elseif ($type == 4) {
            if ($userrow['key'] == "0") {
                exit(json_encode(['code' => -1, 'msg' => "请先开通key"]));
            } elseif ($userrow['key'] != "") {
                $sql = "update qingka_wangke_user set `key`='0' where uid=?";
                $params = [$userrow['uid']];
                $DB->prepare_query($sql, $params);
                wlog($userrow['uid'], "关闭接口", "关闭接口成功", '0');
                exit(json_encode(['code' => 1, 'msg' => "已关闭"]));
            }
        }
        exit(json_encode(['code' => -2, 'msg' => "未知异常"]));
        break;
    case 'get_user_ips':
        $uid = $userrow['uid'];
        $result = $DB->query("\r\n        SELECT ip, MAX(addtime) AS last_addtime, GROUP_CONCAT(type SEPARATOR ', ') AS types\r\n        FROM qingka_wangke_log\r\n        WHERE uid = '{$uid}'\r\n        GROUP BY ip\r\n        ORDER BY last_addtime DESC\r\n        LIMIT 9\r\n    ");
        $ips = array();
        while ($row = $DB->fetch($result)) {
            $type = $row['types'];
            if (mb_strlen($type, 'UTF-8') > 25) {
                $type = mb_substr($type, 0, 24, 'UTF-8') . '';
            }
            $ips[] = array('ip' => $row['ip'], '最后使用时间' => $row['last_addtime'], '操作内容' => $type);
        }
        exit(json_encode(array("code" => 1, "ips" => $ips)));
        break;
    case 'passwd':
        $oldpass = trim(strip_tags(daddslashes($_POST['oldpass'])));
        $newpass = trim(strip_tags(daddslashes($_POST['newpass'])));
        
        // 验证旧密码 - 仅支持加密密码
        if (!password_verify($oldpass, $userrow['pass'])) {
            exit('{"code":-1,"msg":"原密码错误"}');
        }
        if ($newpass == '') {
            exit('{"code":-1,"msg":"新密码不能为空"}');
        }
        if (strlen($newpass) < 6) {
            exit('{"code":-1,"msg":"新密码至少6位"}');
        }
        
        // 使用password_hash加密新密码
        $hashed_newpass = password_hash($newpass, PASSWORD_DEFAULT);
        $sql = "UPDATE `qingka_wangke_user` SET `pass` =? WHERE `uid`=?";
        if ($DB->prepare_query($sql, [$hashed_newpass, $userrow['uid']])) {
            wlog($userrow['uid'], "修改密码", "用户修改登录密码", "0");
            // 发送修改密码通知
            tuisong($userrow['uid'], "password_change", "密码修改通知", "您的账户密码已成功修改，如非本人操作请及时联系管理员。");
            exit('{"code":1,"msg":"修改成功,请牢记密码"}');
        } else {
            exit('{"code":-1,"msg":"修改失败"}');
        }
        break;
    //充值模块
    case 'pay':
        $zdpay = $conf['zdpay'];
        $money = trim(strip_tags($_POST['money']));
        $currency_type = trim(strip_tags($_POST['currency_type']));
        // 验证货币类型
        if (!in_array($currency_type, ['points', 'coin'])) {
            $currency_type = 'points';
            // 默认积分
        }
        $currency_name = $currency_type == 'coin' ? '金币' : '积分';
        $name = $currency_name . "充值-" . $money . "";
        if (!preg_match('/^[0-9.]+$/', $money)) {
            exit('{"code":-1,"msg":"订单金额不合法"}');
        }
        if ($money < $zdpay) {
            jsonReturn(-1, "在线充值最低{$zdpay}{$currency_name}");
        }
        $sql = "select * from qingka_wangke_user where uid=?";
        $params = [$userrow['uuid']];
        $row = $DB->prepare_getrow($sql, $params);
        if ($row['uid'] == '1') {
            $out_trade_no = date("YmdHis") . rand(111, 999);
            $wz = $_SERVER['HTTP_HOST'];
            $sql = "insert into `qingka_wangke_pay` (`out_trade_no`,`uid`,`num`,`name`,`money`,`currency_type`,`ip`,`addtime`,`domain`,`status`) values (?,?,?,?,?,?,?,?,?,?)";
            $params = [$out_trade_no, $userrow['uid'], $money, $name, $money, $currency_type, $clientip, $date, $wz, '0'];
            if ($DB->prepare_query($sql, $params)) {
                exit('{"code":1,"msg":"生成订单成功！","out_trade_no":"' . $out_trade_no . '","need":"' . $money . '"}');
            } else {
                exit('{"code":-1,"msg":"生成订单失败！"}');
            }
        } else {
            jsonReturn(-1, "请您根据上面的信息联系上家充值。");
        }
        break;
    case 'paylist':
        // 安全修复 2026-11-25：page/limit 强制整数化，杜绝 LIMIT 子句注入
        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = max(1, min(100, intval($_GET['limit'] ?? 20)));
        $pageu = ($page - 1) * $limit;
        //当前界面
        $a = $DB->query("select * from qingka_wangke_pay order by oid desc limit {$pageu},{$limit}");
        $count = $DB->count("select count(*) from qingka_wangke_pay");
        while ($row = $DB->fetch($a)) {
            if ($row['status'] == 0) {
                $row['status'] = '未支付';
            } elseif ($row['status'] == 1) {
                $row['status'] = '已支付';
            }
            if ($row['type'] == "alipay") {
                $row['type'] = "支付宝";
            } elseif ($row['type'] = "vxpay") {
                $row['type'] = "微信";
            } elseif ($row['type'] = "qqpay") {
                $row['type'] = "QQ";
            }
            if ($row['endtime'] == '') {
                $row['endtime'] = "支付未完成";
            }
            $data[] = array('oid' => $row['oid'], 'out_trade_no' => $row['out_trade_no'], 'addtime' => $row['addtime'], 'type' => $row['type'], 'uid' => $row['uid'], 'endtime' => $row['endtime'], 'name' => $row['name'], 'money' => $row['money'], 'status' => $row['status'], 'ip' => $row['ip']);
        }
        //array_multisort($sort, SORT_ASC, $rate, SORT_ASC, $data);
        $data = array('code' => 1, 'data' => $data, "count" => $count);
        exit(json_encode($data));
        break;
    //质押系统
    case 'zhiyalist':
        $page = isset($post_data['page']) ? intval($post_data['page']) : 1;
        $limit = isset($post_data['limit']) ? intval($post_data['limit']) : 10;
        $need_page = isset($post_data['need_page']) ? intval($post_data['need_page']) : 1;
        $where = " WHERE 1=1";
        if (isset($post_data['status'])) {
            $status = intval($post_data['status']);
            $where .= " AND a.status='{$status}'";
        }
        $total = $DB->count("SELECT COUNT(*) FROM qingka_wangke_zhiya_config a {$where}");
        $data = [];
        if ($need_page) {
            $offset = ($page - 1) * $limit;
            $limit_sql = "LIMIT {$offset},{$limit}";
        } else {
            $limit_sql = "";
        }
        $query = $DB->query("SELECT a.*,b.name as category_name,c.name as product_name 
                        FROM qingka_wangke_zhiya_config a 
                        LEFT JOIN qingka_wangke_fenlei b ON b.id=a.category_id 
                        LEFT JOIN qingka_wangke_class c ON c.cid=a.product_id 
                        {$where} 
                        ORDER BY a.id DESC {$limit_sql}");
        while ($row = $DB->fetch($query)) {
            $row['type'] = intval($row['type'] ?? 1);
            $row['discount_type'] = intval($row['discount_type'] ?? 1);
            $row['no_refund'] = intval($row['no_refund'] ?? 0);
            $data[] = $row;
        }
        $result = ['code' => 1, 'data' => $data];
        if ($need_page) {
            $result['current_page'] = intval($page);
            $result['last_page'] = ceil($total / $limit);
            $result['total'] = intval($total);
            $result['per_page'] = intval($limit);
        }
        exit(json_encode($result));
        break;
    case 'zhiya_config':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $data = $post_data['data'];
        $active = trim($post_data['active']);
        $type = intval($data['type'] ?? 1);
        $category_id = intval($data['category_id'] ?? 0);
        $product_id = intval($data['product_id'] ?? 0);
        $amount = floatval($data['amount']);
        $discount_rate = floatval($data['discount_rate']);
        $discount_type = intval($data['discount_type'] ?? 1);
        $days = intval($data['days']);
        $allowed_uids = trim($data['allowed_uids'] ?? '');
        $no_refund = intval($data['no_refund'] ?? 0);
        $id = intval($data['id']);
        if ($active == '1') {
            $sql = "INSERT INTO qingka_wangke_zhiya_config (type, category_id, product_id, amount, discount_rate, discount_type, days, allowed_uids, no_refund, status, addtime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '1', NOW())";
            $params = [$type, $category_id, $product_id, $amount, $discount_rate, $discount_type, $days, $allowed_uids, $no_refund];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                wlog($userrow['uid'], '添加质押', "管理员添加质押配置，金额{$amount}元", 0);
                jsonReturn(1, "添加成功");
            } else {
                jsonReturn(-1, "添加失败");
            }
        } elseif ($active == '2') {
            $sql = "UPDATE qingka_wangke_zhiya_config SET type=?, category_id=?, product_id=?, amount=?, discount_rate=?, discount_type=?, days=?, allowed_uids=?, no_refund=? WHERE id=?";
            $params = [$type, $category_id, $product_id, $amount, $discount_rate, $discount_type, $days, $allowed_uids, $no_refund, $id];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                wlog($userrow['uid'], '修改质押', "管理员修改质押配置，金额{$amount}元", 0);
                jsonReturn(1, "修改成功");
            } else {
                jsonReturn(-1, "修改失败");
            }
        } elseif ($active == '3') {
            $sql = "SELECT COUNT(*) FROM qingka_wangke_zhiya_records WHERE config_id=? AND status=1";
            $params = [$id];
            $count = $DB->prepare_count($sql, $params);
            if ($count > 0) {
                jsonReturn(-1, "该配置下有正在使用的质押记录，无法删除");
            }
            $sql = "DELETE FROM qingka_wangke_zhiya_config WHERE id=?";
            $params = [$id];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                wlog($userrow['uid'], '删除质押', "管理员删除质押配置", 0);
                jsonReturn(1, "删除成功");
            } else {
                jsonReturn(-1, "删除失败");
            }
        } elseif ($active == '4') {
            $status = intval($data['status']);
            if ($status == 0) {
                $sql = "SELECT COUNT(*) FROM qingka_wangke_zhiya_records WHERE config_id=? AND status=1";
                $params = [$id];
                $count = $DB->prepare_count($sql, $params);
                if ($count > 0) {
                    jsonReturn(-1, "该配置下有正在使用的质押记录，无法禁用");
                }
            }
            $sql = "UPDATE qingka_wangke_zhiya_config SET status=? WHERE id=?";
            $params = [$status, $id];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                wlog($userrow['uid'], '质押状态', "管理员更新质押配置状态", 0);
                jsonReturn(1, "状态更新成功");
            } else {
                jsonReturn(-1, "状态更新失败");
            }
        }
        break;
    case 'user_zhiya':
        $config_id = intval($post_data['config_id']);
        $exists = $DB->get_row("SELECT * FROM qingka_wangke_zhiya_records 
                            WHERE uid='{$userrow['uid']}' AND config_id='{$config_id}' AND status=1");
        if ($exists) {
            jsonReturn(-1, "您已经质押过该配置且尚未到期，请勿重复质押");
        }
        $config = $DB->get_row("SELECT * FROM qingka_wangke_zhiya_config WHERE 
                        id='{$config_id}' AND status=1");
        if (!$config) {
            jsonReturn(-1, "质押配置不存在");
        }
        // 检查UID限制
        if (!empty($config['allowed_uids'])) {
            $allowed_uids_arr = array_map('trim', explode(',', $config['allowed_uids']));
            if (!in_array($userrow['uid'], $allowed_uids_arr)) {
                jsonReturn(-1, "您没有权限使用该质押配置");
            }
        }
        if ($userrow['money'] < $config['amount']) {
            jsonReturn(-1, "余额不足");
        }
        $DB->query('BEGIN');
        try {
            $DB->query("UPDATE qingka_wangke_user SET money=money-{$config['amount']} WHERE uid='{$userrow['uid']}'");
            $addtime = date('Y-m-d H:i:s');
            $datetime = new DateTime($addtime);
            $datetime->modify("+" . $config['days'] . " days");
            $endtime = $datetime->format('Y-m-d H:i:s');
            $DB->query("INSERT INTO qingka_wangke_zhiya_records (uid,config_id,status,money,addtime,endtime) \r\n                    VALUES ('{$userrow['uid']}','{$config['id']}','1',{$config['amount']},'{$addtime}','{$endtime}')");
            wlog($userrow['uid'], '用户质押', "用户进行质押，扣除{$config['amount']}元", -$config['amount']);
            $DB->query('COMMIT');
            jsonReturn(1, "质押成功");
        } catch (Exception $e) {
            $DB->query('ROLLBACK');
            jsonReturn(-1, "质押失败，请重试");
        }
        break;
    case 'my_zhiya':
        $page = isset($post_data['page']) ? intval($post_data['page']) : 1;
        $limit = isset($post_data['limit']) ? intval($post_data['limit']) : 10;
        $offset = ($page - 1) * $limit;
        $total = $DB->count("SELECT COUNT(*) FROM qingka_wangke_zhiya_records WHERE uid='{$userrow['uid']}'");
        $data = [];
        $query = $DB->query("SELECT a.*,c.name as category_name,d.name as product_name,b.type,b.category_id,b.product_id,b.amount,b.discount_rate,b.discount_type,b.days,b.no_refund 
                        FROM qingka_wangke_zhiya_records a 
                        LEFT JOIN qingka_wangke_zhiya_config b ON b.id=a.config_id 
                        LEFT JOIN qingka_wangke_fenlei c ON c.id=b.category_id 
                        LEFT JOIN qingka_wangke_class d ON d.cid=b.product_id 
                        WHERE a.uid='{$userrow['uid']}'
                        ORDER BY a.id DESC LIMIT {$offset},{$limit}");
        while ($row = $DB->fetch($query)) {
            $row['status'] = intval($row['status']);
            $row['type'] = intval($row['type'] ?? 1);
            $row['discount_type'] = intval($row['discount_type'] ?? 1);
            $row['no_refund'] = intval($row['no_refund'] ?? 0);
            $data[] = $row;
        }
        exit(json_encode(['code' => 1, 'data' => $data, 'current_page' => intval($page), 'last_page' => ceil($total / $limit), 'total' => intval($total), 'per_page' => intval($limit)]));
        break;
    case 'my_zhiya_del':
        $record_id = intval($post_data['record_id']);
        $record = $DB->get_row("SELECT * FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
        if (!$record) {
            jsonReturn(-1, "无质押记录");
        }
        if ($userrow['uid'] != $record['uid']) {
            jsonReturn(-1, "兄弟，你是谁啊");
        }
        $current_time = time();
        $addtime = strtotime($record['addtime']);
        $endtime = $record['endtime'] ? strtotime($record['endtime']) : null;
        if ($endtime && $current_time < $endtime) {
            jsonReturn(-1, "质押时间未结束，无法解押");
        }
        // 获取质押配置，检查奸商模式
        $config = $DB->get_row("SELECT no_refund FROM qingka_wangke_zhiya_config WHERE id='{$record['config_id']}' LIMIT 1");
        $no_refund = intval($config['no_refund'] ?? 0);
        if ($no_refund == 1) {
            // 奸商模式：到期不返还
            $DB->query("DELETE FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
            wlog($record['uid'], '取消质押', "用户手动取消项目质押（奸商模式，不退还金额）", 0);
            jsonReturn(1, "质押已到期，该配置为奸商模式，不退还质押金额");
        } else {
            // 正常模式：到期返还
            $DB->query("UPDATE qingka_wangke_user SET money=money+{$record['money']} WHERE uid='{$record['uid']}'");
            $DB->query("DELETE FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
            wlog($record['uid'], '取消质押', "用户手动取消项目质押，退还金额{$record['money']}元", $record['money']);
            jsonReturn(1, "手动退押成功，已退还{$record['money']}元余额");
        }
        break;
    case 'my_zhiya_addtime':
        $record_id = intval($post_data['record_id']);
        $adddate = intval($post_data['date']);
        $record = $DB->get_row("SELECT * FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
        if (!$record) {
            jsonReturn(-1, "无质押记录");
        }
        if ($userrow['uid'] != $record['uid']) {
            jsonReturn(-1, "兄弟，你是谁啊");
        }
        if ($adddate <= 0) {
            jsonReturn(-1, "增加的天数必须大于0");
        }
        if (empty($record['endtime'])) {
            jsonReturn(-1, "获取结束日期错误");
        }
        $config = $DB->get_row("SELECT amount, days FROM qingka_wangke_zhiya_config WHERE id='{$record['config_id']}' LIMIT 1");
        if (!$config) {
            jsonReturn(-1, "质押配置不存在，无法续期");
        }
        $config_days = intval($config['days']);
        $config_amount = floatval($config['amount']);
        if ($config_days <= 0 || $config_amount <= 0) {
            jsonReturn(-1, "质押配置参数异常，无法续期");
        }
        $per_day_cost = round($config_amount / $config_days, 4);
        $extend_cost = round($per_day_cost * $adddate, 2);
        if ($extend_cost <= 0) {
            jsonReturn(-1, "续期金额计算异常");
        }
        if ($userrow['money'] < $extend_cost) {
            jsonReturn(-1, "余额不足，续期需扣除{$extend_cost}元");
        }
        $endtime = strtotime($record['endtime']);
        if ($endtime === false) {
            jsonReturn(-1, "结束日期格式错误");
        }
        $current_time = time();
        $new_endtime = $endtime + $adddate * 24 * 60 * 60;
        $new_endtime_str = date('Y-m-d H:i:s', $new_endtime);
        $updates = "endtime='{$new_endtime_str}'";
        if ($new_endtime > $current_time) {
            $updates .= ", status=1";
        }
        $DB->query('BEGIN');
        try {
            $DB->query("UPDATE qingka_wangke_user SET money=money-{$extend_cost} WHERE uid='{$record['uid']}'");
            $DB->query("UPDATE qingka_wangke_zhiya_records SET {$updates} WHERE id='{$record_id}'");
            wlog($record['uid'], '增加质押时间', "用户续期{$adddate}天，扣费{$extend_cost}元，新的解押时间{$new_endtime_str}", -$extend_cost);
            $DB->query('COMMIT');
            jsonReturn(1, "成功增加质押时间{$adddate}天，扣费{$extend_cost}元，新的解押时间{$new_endtime_str}");
        } catch (Exception $e) {
            $DB->query('ROLLBACK');
            jsonReturn(-1, "续期失败，请稍后再试");
        }
        break;
    case 'get_zhiya_users':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $config_id = intval($post_data['config_id']);
        $data = [];
        $query = $DB->query("SELECT a.*,b.user,c.days \r\n                        FROM qingka_wangke_zhiya_records a \r\n                        LEFT JOIN qingka_wangke_user b ON b.uid=a.uid \r\n                        LEFT JOIN qingka_wangke_zhiya_config c ON c.id=a.config_id \r\n                        WHERE a.config_id='{$config_id}' \r\n                        ORDER BY a.id DESC");
        while ($row = $DB->fetch($query)) {
            $data[] = $row;
        }
        exit(json_encode(['code' => 1, 'data' => $data]));
        break;
    case 'cancel_zhiya_record':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $record_id = intval($post_data['record_id']);
        $record = $DB->get_row("SELECT * FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
        if (!$record) {
            jsonReturn(-1, "无质押记录");
        }
        if ($record['status'] == 2) {
            jsonReturn(-1, "该质押已到期或已取消");
        }
        $DB->query("UPDATE qingka_wangke_user SET money=money+{$record['money']} WHERE uid='{$record['uid']}'");
        $DB->query("DELETE FROM qingka_wangke_zhiya_records WHERE id='{$record_id}'");
        wlog($record['uid'], '取消质押', "管理员取消项目质押，退还金额{$record['money']}元", $record['money']);
        jsonReturn(1, "取消质押成功，已退还{$record['money']}元");
        break;
    case 'get_categories':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $query = $DB->query("SELECT id,name FROM qingka_wangke_fenlei WHERE status=1 ORDER BY sort ASC");
        $data = array();
        while ($row = $DB->fetch($query)) {
            $data[] = $row;
        }
        exit(json_encode(['code' => 1, 'msg' => 'success', 'data' => $data]));
        break;
    case 'get_products':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限");
        }
        $query = $DB->query("SELECT cid,name FROM qingka_wangke_class WHERE status=1 ORDER BY sort ASC, cid DESC");
        $data = array();
        while ($row = $DB->fetch($query)) {
            $data[] = $row;
        }
        exit(json_encode(['code' => 1, 'msg' => 'success', 'data' => $data]));
        break;
    //日志系统
    case 'loglist':
        $page = trim(strip_tags(daddslashes(trim($_POST['page']))));
        $type = trim(strip_tags(daddslashes(trim($_POST['type']))));
        $types = trim(strip_tags(daddslashes(trim($_POST['types']))));
        $qq = trim(strip_tags(daddslashes(trim($_POST['qq']))));
        $pagesize = 20;
        $pageu = ($page - 1) * $pagesize;
        $sql_conditions = "1=1";
        $params = [];
        if ($userrow['uid'] != '1') {
            $sql_conditions .= " AND uid=?";
            $params[] = $userrow['uid'];
        }
        if ($type != '') {
            $sql_conditions .= " AND type LIKE ?";
            $params[] = "%{$type}%";
        }
        if ($types != '') {
            if ($types == '1') {
                $sql_conditions .= " AND uid=?";
                $params[] = $qq;
            } elseif ($types == '2') {
                $sql_conditions .= " AND text LIKE ?";
                $params[] = "%{$qq}%";
            } elseif ($types == '3') {
                $sql_conditions .= " AND money LIKE ?";
                $params[] = "%{$qq}%";
            } elseif ($types == '4') {
                $sql_conditions .= " AND addtime=?";
                $params[] = $qq;
            }
        }
        $sql = "SELECT * FROM qingka_wangke_log WHERE {$sql_conditions} ORDER BY id DESC LIMIT ?, ?";
        $params[] = $pageu;
        $params[] = $pagesize;
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt === false) {
            exit(json_encode(['code' => 0, 'msg' => 'Database query failed']));
        }
        $result = $stmt->get_result();
        $data = [];
        while ($row = $DB->fetch($result)) {
            $data[] = $row;
        }
        $stmt->close();
        $count_sql = "SELECT COUNT(*) FROM qingka_wangke_log WHERE {$sql_conditions}";
        $count = $DB->prepare_count($count_sql, array_slice($params, 0, -2));
        // 移除 LIMIT 参数
        $last_page = ceil($count / $pagesize);
        $response = ['code' => 1, 'data' => $data, 'current_page' => (int) $page, 'last_page' => $last_page];
        exit(json_encode($response));
        break;
    //推送设置
    case 'saveUserSetting':
        $settings = ['login_notification' => intval($_POST['login_notification'] ?? 0), 'work_order_notification' => intval($_POST['work_order_notification'] ?? 0), 'announcement_notification' => intval($_POST['announcement_notification'] ?? 0), 'balance_warning' => intval($_POST['balance_warning'] ?? 0), 'supply_balance_warning' => intval($_POST['supply_balance_warning'] ?? 0), 'supply_update_notification' => intval($_POST['supply_update_notification'] ?? 0), 'invite_register_notification' => intval($_POST['invite_register_notification'] ?? 0), 'password_change_notification' => intval($_POST['password_change_notification'] ?? 0), 'login_failed_notification' => intval($_POST['login_failed_notification'] ?? 0), 'daily_data_notification' => intval($_POST['daily_data_notification'] ?? 0), 'order_complete_notification' => intval($_POST['order_complete_notification'] ?? 0), 'order_failed_notification' => intval($_POST['order_failed_notification'] ?? 0), 'low_balance_warning' => intval($_POST['low_balance_warning'] ?? 0), 'recharge_success_notification' => intval($_POST['recharge_success_notification'] ?? 0)];
        $settings_json = json_encode($settings);
        $sql = "UPDATE `qingka_wangke_user` SET `user_settings`=? WHERE `uid`=?";
        $result = $DB->prepare_query($sql, [$settings_json, $userrow['uid']]);
        if ($result) {
            exit('{"code":1,"msg":"用户设置保存成功"}');
        } else {
            exit('{"code":-1,"msg":"用户设置保存失败"}');
        }
        break;
    case 'getUserSetting':
        $sql = "SELECT `user_settings` FROM `qingka_wangke_user` WHERE `uid`=?";
        $result = $DB->prepare_getrow($sql, [$userrow['uid']]);
        if ($result) {
            $settings = json_decode($result['user_settings'], true);
            if (!$settings) {
                $settings = ['login_notification' => 0, 'work_order_notification' => 0, 'announcement_notification' => 0, 'balance_warning' => 0, 'supply_balance_warning' => 0, 'supply_update_notification' => 0, 'invite_register_notification' => 0, 'password_change_notification' => 0, 'login_failed_notification' => 0, 'daily_data_notification' => 0, 'order_complete_notification' => 0, 'order_failed_notification' => 0, 'low_balance_warning' => 0, 'recharge_success_notification' => 0];
            }
            exit(json_encode(['code' => 1, 'settings' => $settings]));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '获取用户设置失败']));
        }
        break;
    case 'savePushToken':
        $token = trim($_GET['token']);
        $sql = "UPDATE `qingka_wangke_user` SET `tuisongtoken`=? WHERE `uid`=?";
        $result = $DB->prepare_query($sql, [$token, $userrow['uid']]);
        if ($result) {
            exit('{"code":1,"msg":"推送Token保存成功"}');
        } else {
            exit('{"code":-1,"msg":"推送Token保存失败"}');
        }
        break;
    case 'getPushToken':
        $sql = "SELECT `tuisongtoken` FROM `qingka_wangke_user` WHERE `uid`=?";
        $token = $DB->prepare_getrow($sql, [$userrow['uid']]);
        if ($token) {
            exit(json_encode(['code' => 1, 'token' => $token['tuisongtoken']]));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '暂未设置推送token']));
        }
        break;
    case 'testPushToken':
        tuisong($userrow['uid'], "test", "推送测试", "这是一条测试信息");
        exit('{"code":1,"msg":"已发送测试信息，请查收"}');
        break;
    //上级迁移
    case 'sjqy':
        $uuid = daddslashes($_POST['uid']);
        $yqm = daddslashes($_POST['yqm']);
        if (empty($uuid) || empty($yqm)) {
            exit('{"code":0,"msg":"所有项目不能为空"}');
        }
        if ($conf['sjqykg'] == 0) {
            exit('{"code":0,"msg":"管理员未打开迁移功能"}');
        } elseif ($conf['sjqykg'] == 1) {
            $sql = "SELECT * FROM qingka_wangke_user WHERE uid = ? LIMIT 1";
            $params = [$uuid];
            $row = $DB->prepare_getrow($sql, $params);
            if ($row) {
                if ($yqm == $row['yqm']) {
                    $sql1 = "SELECT * FROM qingka_wangke_user WHERE uid = ? LIMIT 1";
                    $params1 = [$userrow['uid']];
                    $row1 = $DB->prepare_getrow($sql1, $params1);
                    if ($row1['uuid'] != $uuid) {
                        if ($row1['uid'] != $uuid) {
                            $sql_update = "UPDATE qingka_wangke_user SET `uuid` = ? WHERE uid = ?";
                            $params_update = [$uuid, $userrow['uid']];
                            $result_update = $DB->prepare_query($sql_update, $params_update);
                            if ($result_update) {
                                jsonReturn(1, "迁移成功,您已迁移至[UID{$uuid}]的名下");
                            } else {
                                jsonReturn(-1, "迁移失败,未知错误");
                            }
                        } else {
                            jsonReturn(-1, "禁止填写自己的UID");
                        }
                    } else {
                        jsonReturn(-1, "该用户已经是你的上级了");
                    }
                } else {
                    jsonReturn(-1, "非该用户邀请码，请重新输入");
                }
            } else {
                jsonReturn(-1, "UID不存在，请重新输入");
            }
        }
        break;
    case 'get_scroll_notice':
        global $DB;
        $result = $DB->query("SELECT k FROM qingka_wangke_config WHERE v = 'scroll_notice'");
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $scroll_notice = $row['k'];
            $response = array('code' => 1, 'data' => $scroll_notice);
        } else {
            $response = array('code' => -1, 'msg' => '未找到滚动公告信息');
        }
        exit(json_encode($response));
        break;
    case 'update_scroll_notice':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "你没有权限进行此操作");
        }
        $new_notice = $_POST['scroll_notice'] ?? '';
        global $DB;
        $sql = "UPDATE qingka_wangke_config SET k=? WHERE v='scroll_notice'";
        if ($DB->prepare_query($sql, [$new_notice]) !== false) {
            // 记录系统配置修改日志
            wlog($userrow['uid'], "系统配置", "修改滚动公告配置", 0);
            jsonReturn(1, "滚动公告更新成功");
        } else {
            jsonReturn(-1, "滚动公告更新失败: " . $DB->error());
        }
        break;
    // 1. 获取充值活动配置（供后台页面加载当前配置）
    case 'get_recharge_config':
        global $DB;
        // 读取所有活动相关配置
        $configKeys = ['recharge_activity_switch', 'recharge_activity_days', 'recharge_activity_rate', 'recharge_normal_rules', 'recharge_activity_min_money'];
        $rechargeConfig = [];
        foreach ($configKeys as $key) {
            $row = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = '{$key}' limit 1");
            $rechargeConfig[$key] = $row ? $row['k'] : '';
        }
        // 普通规则JSON转数组（方便前端显示）
        $rechargeConfig['recharge_normal_rules_arr'] = !empty($rechargeConfig['recharge_normal_rules']) ? json_decode($rechargeConfig['recharge_normal_rules'], true) : [];
        exit(json_encode(['code' => 1, 'data' => $rechargeConfig]));
        break;
    // 2. 更新充值活动配置（仅管理员可操作，uid=1）
    case 'update_recharge_config':
        global $DB, $userrow;
        // 验证管理员权限
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限操作，仅管理员可配置活动");
        }
        // 接收前端传参（需过滤特殊字符，防止SQL注入）
        $switch = intval($_POST['recharge_activity_switch']);
        // 活动开关
        $days = daddslashes($_POST['recharge_activity_days']);
        // 开启星期（逗号分隔）
        $rate = daddslashes($_POST['recharge_activity_rate']);
        // 倍率范围（逗号分隔）
        $minMoney = daddslashes($_POST['recharge_activity_min_money']);
        // 最低参与金额
        $normalRules = daddslashes($_POST['recharge_normal_rules']);
        // 普通规则（JSON字符串）
        // 批量更新配置
        $updateData = ['recharge_activity_switch' => $switch, 'recharge_activity_days' => $days, 'recharge_activity_rate' => $rate, 'recharge_activity_min_money' => $minMoney, 'recharge_normal_rules' => $normalRules];
        foreach ($updateData as $configKey => $configValue) {
            $DB->prepare_query("UPDATE qingka_wangke_config SET k = ? WHERE v = ?", [$configValue, $configKey]);
        }
        // 记录系统配置修改日志
        wlog($userrow['uid'], "系统配置", "修改充值活动配置", 0);
        jsonReturn(1, "充值活动配置更新成功");
        break;
    // 手动触发每日数据通知（仅管理员可用）
    case 'trigger_daily_notification':
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "无权限操作，仅管理员可触发");
        }
        // 获取昨天的日期
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $start_time = $yesterday . ' 00:00:00';
        $end_time = $yesterday . ' 23:59:59';
        $notification_count = 0;
        // 获取所有开启了每日数据通知的用户
        $sql = "SELECT uid, name, user FROM qingka_wangke_user WHERE user_settings IS NOT NULL AND user_settings != ''";
        $result = $DB->query($sql);
        while ($row = $DB->fetch($result)) {
            $uid = $row['uid'];
            $user_name = $row['name'];
            // 解析用户设置
            $settings_sql = "SELECT user_settings FROM qingka_wangke_user WHERE uid = ?";
            $settings_result = $DB->prepare_getrow($settings_sql, [$uid]);
            if (!$settings_result || empty($settings_result['user_settings'])) {
                continue;
            }
            $settings = json_decode($settings_result['user_settings'], true);
            if (!$settings || !isset($settings['daily_data_notification']) || !$settings['daily_data_notification']) {
                continue;
            }
            // 统计昨天的订单数据
            $order_sql = "SELECT COUNT(*) as order_count, SUM(fees) as total_fees FROM qingka_wangke_order WHERE uid = ? AND addtime BETWEEN ? AND ?";
            $order_result = $DB->prepare_getrow($order_sql, [$uid, $start_time, $end_time]);
            $order_count = $order_result['order_count'] ?? 0;
            $total_fees = $order_result['total_fees'] ?? 0;
            // 统计昨天的余额消费数据
            $balance_sql = "SELECT SUM(ABS(money)) as total_consumed FROM qingka_wangke_log WHERE uid = ? AND money < 0 AND addtime BETWEEN ? AND ?";
            $balance_result = $DB->prepare_getrow($balance_sql, [$uid, $start_time, $end_time]);
            $total_consumed = $balance_result['total_consumed'] ?? 0;
            // 构建通知内容
            $title = "每日数据统计 - {$yesterday}";
            $content = "【{$user_name}】您好！\n\n";
            $content .= "昨日({$yesterday})数据统计：\n";
            $content .= "📊 订单数量：{$order_count} 单\n";
            $content .= "💰 订单消费：{$total_fees} 元\n";
            $content .= "💸 总余额消费：{$total_consumed} 元\n\n";
            $content .= "感谢您的使用！";
            // 发送通知
            tuisong($uid, "daily_data", $title, $content);
            // 记录日志
            wlog($uid, "每日数据通知", "手动触发发送昨日数据统计通知", 0);
            $notification_count++;
        }
        jsonReturn(1, "成功发送 {$notification_count} 条每日数据通知");
        break;
    // 获取推送历史
    case 'getPushHistory':
        $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
        $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 20;
        $type = trim($_POST['type'] ?? '');
        $status = trim($_POST['status'] ?? '');
        $keyword = trim($_POST['keyword'] ?? '');
        $start_date = trim($_POST['start_date'] ?? '');
        $end_date = trim($_POST['end_date'] ?? '');
        $offset = ($page - 1) * $limit;
        $params = [];
        $sql1 = "WHERE 1=1";
        // 如果不是管理员，只能查看自己的推送记录
        if ($userrow['uid'] != '1') {
            $sql1 = "WHERE uid=?";
            $params[] = $userrow['uid'];
        }
        if (!empty($type)) {
            $sql1 .= " AND type=?";
            $params[] = $type;
        }
        if (!empty($status)) {
            $sql1 .= " AND status=?";
            $params[] = $status;
        }
        if (!empty($keyword)) {
            $sql1 .= " AND (title LIKE ? OR content LIKE ?)";
            $params[] = "%" . $keyword . "%";
            $params[] = "%" . $keyword . "%";
        }
        if (!empty($start_date) && !empty($end_date)) {
            $sql1 .= " AND addtime BETWEEN ? AND ?";
            $params[] = $start_date . ' 00:00:00';
            $params[] = $end_date . ' 23:59:59';
        }
        // 获取总数
        $total = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_push_log {$sql1}", $params);
        // 获取数据
        $sql = "SELECT * FROM qingka_wangke_push_log {$sql1} ORDER BY addtime DESC LIMIT {$limit} OFFSET {$offset}";
        $result = $DB->prepare_query($sql, $params);
        $data = [];
        if ($result) {
            $result_data = $result->get_result();
            while ($row = $result_data->fetch_assoc()) {
                $data[] = $row;
            }
            $result->close();
        }
        // 获取统计数据
        $stats_params = [];
        $stats_sql = "WHERE 1=1";
        if ($userrow['uid'] != '1') {
            $stats_sql = "WHERE uid=?";
            $stats_params[] = $userrow['uid'];
        }
        $stats = ['total' => $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_push_log {$stats_sql}", $stats_params), 'success' => $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_push_log {$stats_sql} AND status='success'", $stats_params), 'failed' => $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_push_log {$stats_sql} AND status='failed'", $stats_params), 'today' => $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_push_log {$stats_sql} AND DATE(addtime) = CURDATE()", $stats_params)];
        exit(json_encode(['code' => 1, 'data' => $data, 'total' => $total, 'stats' => $stats]));
        break;
    // 实习提交相关API
    // 发卡系统API
    case 'get_faka_goods':
        $sql = "SELECT * FROM qingka_faka_goods WHERE status=1 ORDER BY sort DESC, id DESC";
        $result = $DB->prepare_query($sql);
        $data = [];
        if ($result) {
            $result_data = $result->get_result();
            while ($row = $result_data->fetch_assoc()) {
                $data[] = $row;
            }
            $result->close();
        }
        exit(json_encode(['code' => 1, 'data' => $data]));
        break;
    case 'buy_faka_goods':
        $goods_id = intval($post_data['goods_id']);
        // 获取商品信息
        $goods = $DB->prepare_getrow("SELECT * FROM qingka_faka_goods WHERE id=? AND status=1", [$goods_id]);
        if (!$goods) {
            exit(json_encode(['code' => 0, 'msg' => '商品不存在或已下架']));
        }
        // 检查库存
        if ($goods['stock'] <= 0) {
            exit(json_encode(['code' => 0, 'msg' => '商品库存不足']));
        }
        // 检查用户余额
        if ($userrow['coin'] < $goods['price']) {
            exit(json_encode(['code' => 0, 'msg' => '金币余额不足']));
        }
        // 开始事务
        $DB->query("START TRANSACTION");
        try {
            // 扣除用户金币
            $new_balance = $userrow['coin'] - $goods['price'];
            $DB->prepare_query("UPDATE qingka_wangke_user SET coin=? WHERE uid=?", [$new_balance, $userrow['uid']]);
            // 减少库存
            $DB->prepare_query("UPDATE qingka_faka_goods SET stock=stock-1 WHERE id=?", [$goods_id]);
            // 创建订单
            $order_no = 'FK' . date('YmdHis') . rand(1000, 9999);
            $addtime = time();
            $DB->prepare_query("INSERT INTO qingka_faka_orders (order_no, uid, goods_id, goods_name, price, delivery_content, status, addtime) VALUES (?, ?, ?, ?, ?, ?, 1, ?)", [$order_no, $userrow['uid'], $goods_id, $goods['name'], $goods['price'], $goods['delivery_content'], $addtime]);
            // 提交事务
            $DB->query("COMMIT");
            exit(json_encode(['code' => 1, 'msg' => '购买成功', 'data' => ['delivery_content' => $goods['delivery_content'], 'new_balance' => $new_balance]]));
        } catch (Exception $e) {
            // 回滚事务
            $DB->query("ROLLBACK");
            exit(json_encode(['code' => 0, 'msg' => '购买失败，请重试']));
        }
        break;
    case 'get_admin_faka_goods':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        $sql = "SELECT * FROM qingka_faka_goods ORDER BY sort DESC, id DESC";
        $result = $DB->prepare_query($sql);
        $data = [];
        if ($result) {
            $result_data = $result->get_result();
            while ($row = $result_data->fetch_assoc()) {
                $data[] = $row;
            }
            $result->close();
        }
        exit(json_encode(['code' => 1, 'data' => $data]));
        break;
    case 'save_faka_goods':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        $id = intval($post_data['id']);
        $name = trim($post_data['name']);
        $image = trim($post_data['image']);
        $description = trim($post_data['description']);
        $price = floatval($post_data['price']);
        $stock = intval($post_data['stock']);
        $delivery_content = trim($post_data['delivery_content']);
        $status = intval($post_data['status']);
        $sort = intval($post_data['sort']);
        if (empty($name) || $price < 0 || $stock < 0 || empty($delivery_content)) {
            exit(json_encode(['code' => 0, 'msg' => '请填写完整信息']));
        }
        $addtime = time();
        if ($id > 0) {
            // 更新商品
            $DB->prepare_query("UPDATE qingka_faka_goods SET name=?, image=?, description=?, price=?, stock=?, delivery_content=?, status=?, sort=?, updatetime=? WHERE id=?", [$name, $image, $description, $price, $stock, $delivery_content, $status, $sort, $addtime, $id]);
            $msg = '商品更新成功';
        } else {
            // 添加商品
            $DB->prepare_query("INSERT INTO qingka_faka_goods (name, image, description, price, stock, delivery_content, status, sort, addtime, updatetime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$name, $image, $description, $price, $stock, $delivery_content, $status, $sort, $addtime, $addtime]);
            $msg = '商品添加成功';
        }
        exit(json_encode(['code' => 1, 'msg' => $msg]));
        break;
    case 'get_faka_goods_detail':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        $id = intval($_GET['id']);
        $goods = $DB->prepare_getrow("SELECT * FROM qingka_faka_goods WHERE id=?", [$id]);
        if (!$goods) {
            exit(json_encode(['code' => 0, 'msg' => '商品不存在']));
        }
        exit(json_encode(['code' => 1, 'data' => $goods]));
        break;
    case 'delete_faka_goods':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        $id = intval($post_data['id']);
        $goods = $DB->prepare_getrow("SELECT image FROM qingka_faka_goods WHERE id=?", [$id]);
        if ($goods && $goods['image'] && file_exists('../' . $goods['image'])) {
            unlink('../' . $goods['image']);
        }
        $DB->prepare_query("DELETE FROM qingka_faka_goods WHERE id=?", [$id]);
        exit(json_encode(['code' => 1, 'msg' => '商品删除成功']));
        break;
    case 'get_admin_faka_orders':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        $sql = "SELECT * FROM qingka_faka_orders ORDER BY id DESC LIMIT 50";
        $result = $DB->prepare_query($sql);
        $data = [];
        if ($result) {
            $result_data = $result->get_result();
            while ($row = $result_data->fetch_assoc()) {
                $data[] = $row;
            }
            $result->close();
        }
        exit(json_encode(['code' => 1, 'data' => $data]));
        break;
    case 'login':
        $user = trim($post_data['user'] ?? '');
        $pass = trim($post_data['pass'] ?? '');
        if (empty($user) || empty($pass)) {
            exit(json_encode(['code' => -1, 'msg' => '账号密码不能为空']));
        }
        $userinfo = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
        if (!$userinfo) {
            exit(json_encode(['code' => -1, 'msg' => '账号不存在']));
        }
        // 验证密码 - 仅支持加密密码
        if (!password_verify($pass, $userinfo['pass'])) {
            exit(json_encode(['code' => -1, 'msg' => '密码错误']));
        }
        if ($userinfo['active'] == 0) {
            exit(json_encode(['code' => -1, 'msg' => '账号已被封禁']));
        }
        $session = md5($userinfo['user'] . $userinfo['pass'] . $password_hash);
        $token = authcode($userinfo['user'] . "\t" . $session, 'ENCODE', SYS_KEY);
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        // 安全修复 2026-11-25：SameSite=Lax 防 CSRF 带 cookie
        setcookie("admin_token", $token, ['expires' => time() + 86400 * 7, 'path' => '/', 'domain' => '', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        $DB->prepare_query("UPDATE qingka_wangke_user SET endtime = ?, ip = ? WHERE uid = ?", [$date, $clientip, $userinfo['uid']]);
        exit(json_encode(['code' => 1, 'msg' => '登录成功']));
        break;
    case 'send_email_code':
        $user = trim($post_data['user'] ?? '');
        $scene = trim($post_data['scene'] ?? 'register');
        // register 或 reset
        if (empty($user)) {
            exit(json_encode(['code' => -1, 'msg' => '请输入邮箱地址']));
        }
        if (strpos($user, '@') === false && strlen($user) >= 5 && strlen($user) <= 15) {
            $user = $user . '@qq.com';
        }
        if (!filter_var($user, FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['code' => -1, 'msg' => '邮箱格式不正确']));
        }
        if ($scene == 'register') {
            $exists = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
            if ($exists) {
                exit(json_encode(['code' => -1, 'msg' => '该邮箱已被注册']));
            }
        } elseif ($scene == 'reset') {
            $exists = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
            if (!$exists) {
                exit(json_encode(['code' => -1, 'msg' => '该邮箱未注册']));
            }
        } elseif ($scene == 'login') {
            $exists = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
            if (!$exists) {
                exit(json_encode(['code' => -1, 'msg' => '该邮箱未注册']));
            }
        }
        // 安全修复 2026-11-25：发送频控——单邮箱 60s 冷却 + 每日上限 + 单IP每日上限（防邮件轰炸）
        $sendTsKey = "email_code:sent_ts:{$scene}:{$user}";
        $lastSent = intval($redis->get($sendTsKey) ?: 0);
        if ($lastSent && (time() - $lastSent) < 60) {
            exit(json_encode(['code' => -1, 'msg' => '发送过于频繁，请 60 秒后再试']));
        }
        $mailCountKey = "email_code:send_count:{$user}";
        $mailCount = intval($redis->get($mailCountKey) ?: 0);
        if ($mailCount >= 5) {
            exit(json_encode(['code' => -1, 'msg' => '该邮箱今日发送次数已达上限']));
        }
        $ip = real_ip();
        $ipCountKey = "email_code:send_ip:{$ip}";
        $ipCount = intval($redis->get($ipCountKey) ?: 0);
        if ($ipCount >= 20) {
            exit(json_encode(['code' => -1, 'msg' => '当前IP发送过于频繁，请稍后再试']));
        }
        // 若上一枚验证码仍在有效期（5分钟），拒绝重复发送，防止覆盖后爆破窗口重置
        $activeKey = "email_code:{$scene}:{$user}";
        if ($redis->exists($activeKey)) {
            exit(json_encode(['code' => -1, 'msg' => '验证码已发送，请查收邮箱']));
        }
        $code = sprintf('%06d', mt_rand(0, 999999));
        $redis_key = "email_code:{$scene}:{$user}";
        $redis->setex($redis_key, 300, $code);
        // 安全修复：发送成功后更新计数器
        $redis->setex($sendTsKey, 300, time());
        $redis->setex($mailCountKey, 86400, $mailCount + 1);
        $redis->setex($ipCountKey, 86400, $ipCount + 1);
        error_log('准备发送邮件到: ' . $user . ', 场景: ' . $scene . ', 验证码: ' . $code);
        $result = sendEmail($user, $scene, $code);
        error_log('邮件发送结果: ' . json_encode($result));
        if ($result['success']) {
            exit(json_encode(['code' => 1, 'msg' => '验证码已发送，请查收邮件']));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '邮件发送失败：' . $result['error']]));
        }
        break;
    case 'register_email':
        $name = trim($post_data['name'] ?? '');
        $user = trim($post_data['user'] ?? '');
        $pass = trim($post_data['pass'] ?? '');
        $code = trim($post_data['code'] ?? '');
        $yqm = trim($post_data['yqm'] ?? '');
        if (isset($conf['user_yqzc']) && $conf['user_yqzc'] === '0') {
            exit(json_encode(['code' => -1, 'msg' => '邀请码注册已关闭，敬请留意通知']));
        }
        if (empty($name) || empty($user) || empty($pass) || empty($code)) {
            exit(json_encode(['code' => -1, 'msg' => '所有字段都不能为空']));
        }
        if (strpos($user, '@') === false && strlen($user) >= 5 && strlen($user) <= 15) {
            $user = $user . '@qq.com';
        }
        if (!filter_var($user, FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['code' => -1, 'msg' => '邮箱格式不正确']));
        }
        if (strlen($pass) < 6) {
            exit(json_encode(['code' => -1, 'msg' => '密码至少6位']));
        }
        $exists = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
        if ($exists) {
            exit(json_encode(['code' => -1, 'msg' => '该邮箱已被注册']));
        }
        $redis_key = "email_code:register:{$user}";
        $stored_code = $redis->get($redis_key);
        if (!$stored_code || $stored_code != $code) {
            // 安全修复：尝试次数上限，超限作废验证码防爆破
            $tryKey = "email_code:attempts:register:{$user}";
            $tries = intval($redis->incr($tryKey));
            $redis->expire($tryKey, 300);
            if ($tries >= 5) {
                $redis->del($redis_key);
                $redis->del($tryKey);
                exit(json_encode(['code' => -1, 'msg' => '验证码错误次数过多，请重新获取']));
            }
            exit(json_encode(['code' => -1, 'msg' => '验证码错误或已过期']));
        }
        if (empty($yqm)) {
            exit(json_encode(['code' => -1, 'msg' => '请输入邀请码']));
        }
        if (strlen($yqm) < 4) {
            exit(json_encode(['code' => -1, 'msg' => '邀请码最少4位，且必须为数字']));
        }
        if (!is_numeric($yqm)) {
            exit(json_encode(['code' => -1, 'msg' => '请正确输入邀请码，必须为数字']));
        }
        $inviter = $DB->prepare_getrow("SELECT uid, yqprice FROM qingka_wangke_user WHERE yqm = ? AND active = 1 LIMIT 1", [$yqm]);
        if (!$inviter) {
            exit(json_encode(['code' => -1, 'msg' => '邀请码不存在或已失效']));
        }
        if ($inviter['yqprice'] == "" || $inviter['yqprice'] == "0") {
            exit(json_encode(['code' => -1, 'msg' => '当前邀请码未设置邀请费率']));
        }
        $inviter_uid = $inviter['uid'];
        // 使用password_hash加密密码
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $result = $DB->prepare_query("INSERT INTO qingka_wangke_user (user, pass, name, money, addtime, ip, active, yqm, uuid, addprice) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$user, $hashed_pass, $name, 0, $date, $clientip, 1, '', $inviter_uid, $inviter['yqprice']]);
        if ($result) {
            $redis->del($redis_key);
            // 记录注册成功日志
            $new_user_id = $DB->insert_id();
            wlog($inviter_uid, "邀请码注册商户", "成功邀请昵称为[{$name}],账号为[{$user}]的靓仔注册成功！还望再接再厉！", "0");
            wlog($new_user_id, "用户注册", "通过邀请码[{$yqm}]成功注册账号", "0");
            exit(json_encode(['code' => 1, 'msg' => '注册成功，请登录']));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '注册失败，请重试']));
        }
        break;
    case 'login_email':
        $user = trim($post_data['user'] ?? '');
        $code = trim($post_data['code'] ?? '');
        if (empty($user) || empty($code)) {
            exit(json_encode(['code' => -1, 'msg' => '邮箱和验证码不能为空']));
        }
        // 自动补全QQ邮箱
        if (strpos($user, '@') === false && strlen($user) >= 5 && strlen($user) <= 15) {
            $user = $user . '@qq.com';
        }
        if (!filter_var($user, FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['code' => -1, 'msg' => '邮箱格式不正确']));
        }
        // 验证验证码
        $redis_key = "email_code:login:{$user}";
        $stored_code = $redis->get($redis_key);
        if (!$stored_code || $stored_code != $code) {
            // 安全修复：尝试次数上限，超限作废验证码防爆破
            $tryKey = "email_code:attempts:login:{$user}";
            $tries = intval($redis->incr($tryKey));
            $redis->expire($tryKey, 300);
            if ($tries >= 5) {
                $redis->del($redis_key);
                $redis->del($tryKey);
                exit(json_encode(['code' => -1, 'msg' => '验证码错误次数过多，请重新获取']));
            }
            exit(json_encode(['code' => -1, 'msg' => '验证码错误或已过期']));
        }
        // 检查用户是否存在
        $userinfo = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
        if (!$userinfo) {
            exit(json_encode(['code' => -1, 'msg' => '该邮箱未注册']));
        }
        // 检查账号状态
        if ($userinfo['active'] == 0) {
            exit(json_encode(['code' => -1, 'msg' => '账号已被封禁']));
        }
        // 检查余额合法性
        if ((float) $userinfo['money'] - 0.1 >= (float) $userinfo['zcz']) {
            $DB->prepare_query("UPDATE qingka_wangke_user SET active=0 WHERE uid=?", [$userinfo['uid']]);
            exit(json_encode(['code' => -1, 'msg' => '余额不合法 已封禁账户 请联系管理员']));
        }
        // 生成登录token
        $session = md5($userinfo['user'] . $userinfo['pass'] . $password_hash);
        $token = authcode($userinfo['user'] . "\t" . $session, 'ENCODE', SYS_KEY);
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        // 安全修复 2026-11-25：SameSite=Lax 防 CSRF 带 cookie
        setcookie("admin_token", $token, ['expires' => time() + 86400 * 7, 'path' => '/', 'domain' => '', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        // 更新用户登录信息
        $DB->prepare_query("UPDATE qingka_wangke_user SET endtime = ?, ip = ? WHERE uid = ?", [$date, $clientip, $userinfo['uid']]);
        // 记录登录日志
        wlog($userinfo['uid'], "登录", "邮箱验证码登录成功" . $conf["sitename"], "0");
        // 发送登录通知
        tuisong($userinfo['uid'], "login", "登录提醒", "邮箱验证码登录成功");
        // 清除验证码
        $redis->del($redis_key);
        exit(json_encode(['code' => 1, 'msg' => '登录成功']));
        break;
    case 'reset_password':
        $user = trim($post_data['user'] ?? '');
        $code = trim($post_data['code'] ?? '');
        $pass = trim($post_data['pass'] ?? '');
        if (empty($user) || empty($code) || empty($pass)) {
            exit(json_encode(['code' => -1, 'msg' => '所有字段都不能为空']));
        }
        if (strpos($user, '@') === false && strlen($user) >= 5 && strlen($user) <= 15) {
            $user = $user . '@qq.com';
        }
        if (!filter_var($user, FILTER_VALIDATE_EMAIL)) {
            exit(json_encode(['code' => -1, 'msg' => '邮箱格式不正确']));
        }
        if (strlen($pass) < 6) {
            exit(json_encode(['code' => -1, 'msg' => '密码至少6位']));
        }
        $userinfo = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
        if (!$userinfo) {
            exit(json_encode(['code' => -1, 'msg' => '该邮箱未注册']));
        }
        $redis_key = "email_code:reset:{$user}";
        $stored_code = $redis->get($redis_key);
        if (!$stored_code || $stored_code != $code) {
            // 安全修复：尝试次数上限，超限作废验证码防爆破
            $tryKey = "email_code:attempts:reset:{$user}";
            $tries = intval($redis->incr($tryKey));
            $redis->expire($tryKey, 300);
            if ($tries >= 5) {
                $redis->del($redis_key);
                $redis->del($tryKey);
                exit(json_encode(['code' => -1, 'msg' => '验证码错误次数过多，请重新获取']));
            }
            exit(json_encode(['code' => -1, 'msg' => '验证码错误或已过期']));
        }
        // 使用password_hash加密新密码
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $result = $DB->prepare_query("UPDATE qingka_wangke_user SET pass = ? WHERE user = ?", [$hashed_pass, $user]);
        if ($result) {
            $redis->del($redis_key);
            exit(json_encode(['code' => 1, 'msg' => '密码重置成功，请使用新密码登录']));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '密码重置失败，请重试']));
        }
        break;
    case 'get_scroll_notice':
        $notice = $conf['scroll_notice'] ?? '欢迎使用本系统！';
        exit(json_encode(['code' => 1, 'data' => $notice]));
        break;
        
    // 自动管理相关API
    case 'get_auto_logs':
        // 检查管理员权限
        if($userrow['uid'] != 1){
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        $limit = intval($post_data['limit'] ?? 50);
        $limit = max(1, min(100, $limit)); // 限制在1-100之间
        
        $result = $DB->query("SELECT * FROM qingka_wangke_log 
                             WHERE type IN ('自动封禁', '自动删除', '自动解封') 
                             ORDER BY addtime DESC 
                             LIMIT {$limit}");
        
        $logs = [];
        if ($result) {
            while ($row = $DB->fetch($result)) {
                $logs[] = $row;
            }
        }
        
        exit(json_encode(['code' => 1, 'data' => $logs]));
        break;
        
    case 'clear_auto_logs':
        // 检查管理员权限
        if($userrow['uid'] != 1){
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        $result = $DB->query("DELETE FROM qingka_wangke_log 
                             WHERE type IN ('自动封禁', '自动删除', '自动解封')");
        
        if($result !== false){
            exit(json_encode(['code' => 1, 'msg' => '日志清空成功']));
        } else {
            exit(json_encode(['code' => -1, 'msg' => '日志清空失败']));
        }
        break;
        
    case 'execute_auto_management':
        // 检查管理员权限
        if($userrow['uid'] != 1){
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        // 设置默认时区
        date_default_timezone_set('Asia/Shanghai');
        $currentTime = time();
        
        // 初始化计数器
        $bannedCount = 0;
        $deletedCount = 0;
        $unbannedCount = 0;
        
        // 获取配置
        $autoBanEnabled = ($conf['auto_ban_enabled'] ?? 1) == 1;
        $autoDeleteEnabled = ($conf['auto_delete_enabled'] ?? 1) == 1;
        $autoUnbanEnabled = ($conf['auto_unban_enabled'] ?? 0) == 1;
        $banHours = intval($conf['ban_hours'] ?? 24);
        $deleteHours = intval($conf['delete_hours'] ?? 72);
        $balanceThreshold = floatval($conf['balance_threshold'] ?? 1);
        
        // 自动封禁
        if ($autoBanEnabled) {
            $banTimeLimit = $banHours * 3600;
            $queryBan = "SELECT uid, uuid, addtime, money, zcz FROM qingka_wangke_user 
                         WHERE uid <> 1 AND active = '1' 
                         AND ((zcz = '1' AND money <= '{$balanceThreshold}') OR (zcz = '0' AND money <= '{$balanceThreshold}'))";
            $usersBan = $DB->query($queryBan);
            if ($usersBan) {
                foreach ($usersBan as $user) {
                    $uid = $user['uid'];
                    $regTime = strtotime($user['addtime']);
                    if (!$regTime) continue;
                    if (($currentTime - $regTime) > $banTimeLimit) {
                        $DB->query("UPDATE qingka_wangke_user SET active = '0' WHERE uid = '{$uid}'");
                        $bannedCount++;
                        
                        $typeStr = (floatval($user['zcz']) == 1) ? "下级代理" : "邀请码注册";
                        $logType = "自动封禁";
                        $logText = "封禁{$typeStr}用户：UID：{$uid}，原因：开户后{$banHours}小时内未充值或消费导致余额低于阈值";
                        $logIP = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'MANUAL';
                        
                        if (!empty($user['uuid']) && intval($user['uuid']) > 0) {
                            $parentRow = $DB->get_row("SELECT money FROM qingka_wangke_user WHERE uid = '{$user['uuid']}' LIMIT 1");
                            $parentMoney = $parentRow ? $parentRow['money'] : "0";
                            $logQuery = "INSERT INTO qingka_wangke_log (uid, type, text, money, smoney, ip) 
                                         VALUES ('{$user['uuid']}', '{$logType}', '{$logText}', '0', '{$parentMoney}', '{$logIP}')";
                            $DB->query($logQuery);
                        }
                    }
                }
            }
        }
        
        // 自动删除
        if ($autoDeleteEnabled) {
            $deleteTimeLimit = $deleteHours * 3600;
            $queryDel = "SELECT uid, uuid, addtime, money, zcz FROM qingka_wangke_user 
                         WHERE uid <> 1 AND active = '0'
                         AND ((zcz = '1' AND money <= '{$balanceThreshold}') OR (zcz = '0' AND money <= '{$balanceThreshold}'))";
            $usersDel = $DB->query($queryDel);
            if ($usersDel) {
                foreach ($usersDel as $user) {
                    $uid = $user['uid'];
                    $regTime = strtotime($user['addtime']);
                    if (!$regTime) continue;
                    if (($currentTime - $regTime) > $deleteTimeLimit) {
                        $DB->query("DELETE FROM qingka_wangke_user WHERE uid = '{$uid}'");
                        $deletedCount++;
                        
                        $typeStr = (floatval($user['zcz']) == 1) ? "下级代理" : "邀请码注册";
                        $logType = "自动删除";
                        $logText = "删除{$typeStr}用户：UID：{$uid}，原因：封禁后{$deleteHours}小时内仍未充值或消费导致余额低于阈值";
                        $logIP = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'MANUAL';
                        
                        if (!empty($user['uuid']) && intval($user['uuid']) > 0) {
                            $parentRow = $DB->get_row("SELECT money FROM qingka_wangke_user WHERE uid = '{$user['uuid']}' LIMIT 1");
                            $parentMoney = $parentRow ? $parentRow['money'] : "0";
                            $logQuery = "INSERT INTO qingka_wangke_log (uid, type, text, money, smoney, ip) 
                                         VALUES ('{$user['uuid']}', '{$logType}', '{$logText}', '0', '{$parentMoney}', '{$logIP}')";
                            $DB->query($logQuery);
                        }
                    }
                }
            }
        }
        
        // 自动解封
        if ($autoUnbanEnabled) {
            $queryUnban = "SELECT uid, uuid, addtime, money, zcz FROM qingka_wangke_user 
                           WHERE uid <> 1 AND active = '0'";
            $usersUnban = $DB->query($queryUnban);
            if ($usersUnban) {
                foreach ($usersUnban as $user) {
                    if (floatval($user['money']) > $balanceThreshold && floatval($user['zcz']) > $balanceThreshold) {
                        $uid = $user['uid'];
                        $DB->query("UPDATE qingka_wangke_user SET active = '1' WHERE uid = '{$uid}'");
                        $unbannedCount++;
                        
                        $typeStr = (floatval($user['zcz']) == 1) ? "下级代理" : "邀请码注册";
                        $logType = "自动解封";
                        $logText = "解封{$typeStr}用户：UID：{$uid}，原因：充值成功（余额与总充值均超过{$balanceThreshold}）";
                        $logIP = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'MANUAL';
                        
                        if (!empty($user['uuid']) && intval($user['uuid']) > 0) {
                            $parentRow = $DB->get_row("SELECT money FROM qingka_wangke_user WHERE uid = '{$user['uuid']}' LIMIT 1");
                            $parentMoney = $parentRow ? $parentRow['money'] : "0";
                            $logQuery = "INSERT INTO qingka_wangke_log (uid, type, text, money, smoney, ip)
                                         VALUES ('{$user['uuid']}', '{$logType}', '{$logText}', '0', '{$parentMoney}', '{$logIP}')";
                            $DB->query($logQuery);
                        }
                    }
                }
            }
        }
        
        $result = [
            'bannedCount' => $bannedCount,
            'deletedCount' => $deletedCount,
            'unbannedCount' => $unbannedCount,
            'executeTime' => date('Y-m-d H:i:s')
        ];
        
        exit(json_encode(['code' => 1, 'msg' => '自动管理任务执行完成', 'data' => $result]));
        break;

    // 获取统计数据
    case 'getStats':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        $jtdate = date('Y-m-d 00:00:00');
        $yesterday = date('Y-m-d', strtotime("-1 day"));
        $seven_days_ago = date('Y-m-d', strtotime("-7 days"));
        
        // 优化查询，使用聚合函数减少数据库往返
        $stats = [
            'total_users' => $DB->count("SELECT COUNT(*) FROM qingka_wangke_user"),
            'today_new_users' => $DB->count("SELECT COUNT(*) FROM qingka_wangke_user WHERE addtime > '$jtdate'"),
            'today_orders' => $DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE addtime > '$jtdate'"),
            'today_sales' => $DB->count("SELECT COALESCE(SUM(fees), 0) FROM qingka_wangke_order WHERE addtime > '$jtdate'"),
            'agent_balance' => $DB->count("SELECT COALESCE(SUM(money), 0) FROM qingka_wangke_user WHERE uid != 1"),
            'today_online_recharge' => $DB->count("SELECT COALESCE(SUM(money), 0) FROM qingka_wangke_log WHERE type='在线充值' AND addtime > '$jtdate'"),
            'today_total_recharge' => $DB->count("SELECT COALESCE(SUM(money), 0) FROM qingka_wangke_log WHERE type='上级充值' AND addtime > '$jtdate'"),
            'yesterday_orders' => $DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE DATE(addtime) = '$yesterday'"),
            'last_7_days_orders' => $DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE DATE(addtime) >= '$seven_days_ago'")
        ];
        
        exit(json_encode(['code' => 1, 'msg' => '获取成功', 'data' => $stats]));
        break;

    // 获取排行榜数据（分页）
    case 'getRankings':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = max(1, min(50, (int)($_GET['limit'] ?? 10))); // 限制每页最多50条
        $offset = ($page - 1) * $limit;
        
        // 获取总数
        $total_query = "SELECT COUNT(DISTINCT o.uid) FROM qingka_wangke_order AS o 
                       JOIN qingka_wangke_user AS u ON o.uid = u.uid 
                       WHERE YEARWEEK(o.addtime, 1) = YEARWEEK(NOW(), 1)";
        $total = $DB->count($total_query);
        
        // 获取分页数据
        $query = "SELECT u.uid AS uid, COUNT(o.uid) AS order_count 
                  FROM qingka_wangke_order AS o 
                  JOIN qingka_wangke_user AS u ON o.uid = u.uid 
                  WHERE YEARWEEK(o.addtime, 1) = YEARWEEK(NOW(), 1) 
                  GROUP BY o.uid 
                  ORDER BY order_count DESC 
                  LIMIT $offset, $limit";
        
        $result = $DB->query($query);
        $rankings = [];
        if ($result) {
            while ($row = $DB->fetch($result)) {
                $rankings[] = $row;
            }
        }
        
        exit(json_encode(['code' => 1, 'msg' => '获取成功', 'data' => $rankings, 'total' => $total]));
        break;

    // 获取平台统计数据
    case 'getPlatformStats':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '权限不足']));
        }
        
        $jtdate = date('Y-m-d 00:00:00');
        
        // 优化查询，使用LEFT JOIN减少查询次数
        $query = "SELECT c.cid, c.name, 
                         COALESCE(today_stats.today_count, 0) as today,
                         COALESCE(total_stats.total_count, 0) as total
                  FROM qingka_wangke_class c
                  LEFT JOIN (
                      SELECT cid, COUNT(*) as today_count 
                      FROM qingka_wangke_order 
                      WHERE addtime > '$jtdate' 
                      GROUP BY cid
                  ) today_stats ON c.cid = today_stats.cid
                  LEFT JOIN (
                      SELECT cid, COUNT(*) as total_count 
                      FROM qingka_wangke_order 
                      GROUP BY cid
                  ) total_stats ON c.cid = total_stats.cid
                  WHERE c.status != 0 
                  ORDER BY c.cid";
        
        $result = $DB->query($query);
        $platformStats = [];
        if ($result) {
            while ($row = $DB->fetch($result)) {
                $platformStats[] = [
                    'cid' => $row['cid'],
                    'name' => $row['name'],
                    'today' => (int)$row['today'],
                    'total' => (int)$row['total']
                ];
            }
        }
        
        exit(json_encode(['code' => 1, 'msg' => '获取成功', 'data' => $platformStats]));
        break;

    // 邮件群发模块
    case 'get_user_list_for_email':
        // 检查管理员权限
        if (!isset($userrow) || $userrow['uid'] != 1) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '权限不足，需要管理员权限'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            // 确保输出干净的JSON
            ob_clean();
            
            // 使用与现有代码相同的查询方法，包含uuid字段
            $sql = "SELECT uid, uuid, user, name, money, addtime, active FROM qingka_wangke_user ORDER BY uid DESC";
            $stmt = $DB->prepare_query($sql);
            $result = $stmt->get_result();
            
            $userList = [];
            while ($user = $result->fetch_assoc()) {
                $userList[] = [
                    'uid' => intval($user['uid']),
                    'uuid' => intval($user['uuid']),
                    'user' => $user['user'] ?: '未知账号',
                    'name' => $user['name'] ?: '未设置昵称',
                    'money' => number_format(floatval($user['money']), 2),
                    'addtime' => $user['addtime'] ?: '未知时间',
                    'active' => intval($user['active'])
                ];
            }
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 1, 'msg' => '获取成功', 'data' => $userList, 'count' => count($userList)], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '获取用户列表失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'test_user_data':
        // 完全独立的测试接口
        try {
            // 直接使用DB对象查询
            $sql = "SELECT uid, user, name, money, addtime, active FROM qingka_wangke_user ORDER BY uid DESC";
            $result = $DB->prepare_query($sql);
            
            $response = [
                'code' => 1,
                'msg' => '测试成功',
                'raw_result' => $result,
                'count' => is_array($result) ? count($result) : 0,
                'is_array' => is_array($result),
                'is_null' => is_null($result),
                'type' => gettype($result)
            ];
            
            exit(json_encode($response, JSON_UNESCAPED_UNICODE));
        } catch (Exception $e) {
            exit(json_encode(['code' => 0, 'msg' => '测试失败：' . $e->getMessage()]));
        }
        break;

    case 'simple_user_list':
        // 最简单的用户列表接口
        try {
            // 确保输出干净的JSON
            ob_clean();
            
            // 使用与现有代码相同的查询方法，包含uuid字段
            $sql = "SELECT uid, uuid, user, name, money, addtime, active FROM qingka_wangke_user ORDER BY uid DESC";
            $stmt = $DB->prepare_query($sql);
            $result = $stmt->get_result();
            
            $userList = [];
            while ($user = $result->fetch_assoc()) {
                $userList[] = [
                    'uid' => intval($user['uid']),
                    'uuid' => intval($user['uuid']),
                    'user' => $user['user'] ?: '未设置昵称',
                    'name' => $user['name'] ?: '未设置昵称',
                    'money' => number_format(floatval($user['money']), 2),
                    'addtime' => $user['addtime'] ?: '未知时间',
                    'active' => intval($user['active'])
                ];
            }
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 1, 'msg' => '获取成功', 'data' => $userList, 'count' => count($userList)], JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '获取失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'test_simple':
        // 最简单的测试接口 - 返回硬编码数据
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'code' => 1,
            'msg' => '测试成功',
            'data' => [
                [
                    'uid' => 1,
                    'user' => 'admin@test.com',
                    'name' => '管理员',
                    'money' => '100.00',
                    'addtime' => '2024-01-01 00:00:00',
                    'active' => 1
                ],
                [
                    'uid' => 2,
                    'user' => 'user@test.com',
                    'name' => '测试用户',
                    'money' => '50.00',
                    'addtime' => '2024-01-02 00:00:00',
                    'active' => 1
                ]
            ],
            'count' => 2
        ], JSON_UNESCAPED_UNICODE);
        exit;
        break;

    case 'debug_user_data':
        // 调试接口 - 直接返回原始数据
        if (!isset($userrow) || $userrow['uid'] != 1) {
            exit(json_encode(['code' => 0, 'msg' => '权限不足']));
        }
        
        try {
            // 获取所有用户数据
            $sql = "SELECT * FROM qingka_wangke_user ORDER BY uid DESC";
            $users = $DB->prepare_query($sql);
            
            // 也测试简单查询
            $simple_sql = "SELECT COUNT(*) as total FROM qingka_wangke_user";
            $count_result = $DB->prepare_getrow($simple_sql);
            
            exit(json_encode([
                'code' => 1, 
                'msg' => '调试数据', 
                'raw_data' => $users,
                'count' => count($users),
                'total_count' => $count_result['total'] ?? 0,
                'sql_test' => 'SELECT * FROM qingka_wangke_user ORDER BY uid DESC'
            ]));
        } catch (Exception $e) {
            exit(json_encode(['code' => 0, 'msg' => '调试失败：' . $e->getMessage()]));
        }
        break;

    case 'send_test_email':
        // 检查管理员权限
        if ($userrow['uid'] != 1) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '权限不足'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $subject = trim($_POST['subject']);
        $content = trim($_POST['content']);
        $type = trim($_POST['type']);
        
        if (empty($subject) || empty($content)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '邮件主题和内容不能为空'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            // 确保输出干净的JSON
            ob_clean();
            
            // 获取管理员邮箱
            $admin_email = $conf['admin_email'] ?? $userrow['user'];
            
            // 构建邮件内容
            $email_content = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>
                        <h2 style='color: #333; margin: 0 0 10px 0;'>" . htmlspecialchars($subject) . "</h2>
                        <p style='color: #666; margin: 0; font-size: 14px;'>邮件类型：" . getEmailTypeName($type) . "</p>
                    </div>
                    <div style='line-height: 1.6; color: #333;'>
                        " . $content . "
                    </div>
                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;'>
                        此邮件由系统自动发送，请勿回复。
                    </div>
                </div>
            ";
            
            // 发送测试邮件 - 直接使用HTML内容
            $result = sendEmailDirect($admin_email, $subject, $email_content);
            
            header('Content-Type: application/json; charset=utf-8');
            if ($result['success']) {
                echo json_encode(['code' => 1, 'msg' => '测试邮件发送成功'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['code' => 0, 'msg' => '测试邮件发送失败：' . $result['error']], JSON_UNESCAPED_UNICODE);
            }
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '发送失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'check_smtp_config':
        // 检查SMTP配置
        try {
            ob_clean();
            
            $smtp_config = [
                'smtp_host' => $conf['smtp_host'] ?? '', 
                'smtp_port' => intval($conf['smtp_port'] ?? 465), 
                'smtp_secure' => $conf['smtp_secure'] ?? 'ssl', 
                'smtp_user' => $conf['smtp_user'] ?? '', 
                'smtp_pass' => $conf['smtp_pass'] ?? '', 
                'smtp_from' => $conf['smtp_from'] ?? $conf['smtp_user'] ?? '', 
                'smtp_from_name' => $conf['smtp_from_name'] ?? '系统邮件'
            ];
            
            // 如果发件人地址为空，使用SMTP用户名作为发件人
            if (empty($smtp_config['smtp_from'])) {
                $smtp_config['smtp_from'] = $smtp_config['smtp_user'];
            }
            
            $issues = [];
            
            if (empty($smtp_config['smtp_host'])) {
                $issues[] = 'SMTP服务器地址未设置';
            }
            
            if (empty($smtp_config['smtp_user'])) {
                $issues[] = 'SMTP用户名未设置';
            }
            
            if (empty($smtp_config['smtp_pass'])) {
                $issues[] = 'SMTP密码未设置';
            }
            
            if (empty($smtp_config['smtp_from'])) {
                $issues[] = '发件人邮箱未设置';
            } elseif (!filter_var($smtp_config['smtp_from'], FILTER_VALIDATE_EMAIL)) {
                $issues[] = '发件人邮箱格式无效：' . $smtp_config['smtp_from'];
            }
            
            header('Content-Type: application/json; charset=utf-8');
            if (empty($issues)) {
                echo json_encode([
                    'code' => 1, 
                    'msg' => 'SMTP配置正常', 
                    'config' => [
                        'host' => $smtp_config['smtp_host'],
                        'port' => $smtp_config['smtp_port'],
                        'secure' => $smtp_config['smtp_secure'],
                        'user' => $smtp_config['smtp_user'],
                        'from' => $smtp_config['smtp_from'],
                        'from_name' => $smtp_config['smtp_from_name']
                    ]
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'code' => 0, 
                    'msg' => 'SMTP配置有问题', 
                    'issues' => $issues,
                    'config' => $smtp_config
                ], JSON_UNESCAPED_UNICODE);
            }
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '检查失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'test_email_simple':
        // 最简单的邮件发送测试 - 不涉及数据库
        try {
            ob_clean();
            
            $email = trim($_POST['email']);
            $subject = trim($_POST['subject']);
            $content = trim($_POST['content']);
            
            if (empty($email) || empty($subject) || empty($content)) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['code' => 0, 'msg' => '邮件信息不完整'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // 构建简单的邮件内容
            $email_content = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>
                        <h2 style='color: #333; margin: 0 0 10px 0;'>" . htmlspecialchars($subject) . "</h2>
                        <p style='color: #666; margin: 0; font-size: 14px;'>邮件类型：测试邮件</p>
                    </div>
                    <div style='line-height: 1.6; color: #333;'>
                        " . $content . "
                    </div>
                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;'>
                        此邮件由系统自动发送，请勿回复。
                    </div>
                </div>
            ";
            
            // 发送邮件
            $result = sendEmailDirect($email, $subject, $email_content);
            
            header('Content-Type: application/json; charset=utf-8');
            if ($result['success']) {
                echo json_encode(['code' => 1, 'msg' => '邮件发送成功'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['code' => 0, 'msg' => '邮件发送失败：' . $result['error']], JSON_UNESCAPED_UNICODE);
            }
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '发送失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'send_single_email':
        // 检查管理员权限
        if ($userrow['uid'] != 1) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '权限不足'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $uid = intval($_POST['uid']);
        $email = trim($_POST['email']);
        $subject = trim($_POST['subject']);
        $content = trim($_POST['content']);
        $type = trim($_POST['type']);
        
        if (empty($email) || empty($subject) || empty($content)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '邮件信息不完整'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            // 确保输出干净的JSON
            ob_clean();
            
            // 构建邮件内容
            $email_content = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>
                        <h2 style='color: #333; margin: 0 0 10px 0;'>" . htmlspecialchars($subject) . "</h2>
                        <p style='color: #666; margin: 0; font-size: 14px;'>邮件类型：" . getEmailTypeName($type) . "</p>
                    </div>
                    <div style='line-height: 1.6; color: #333;'>
                        " . $content . "
                    </div>
                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;'>
                        此邮件由系统自动发送，请勿回复。
                    </div>
                </div>
            ";
            
            // 发送邮件 - 直接使用HTML内容
            $result = sendEmailDirect($email, $subject, $email_content);
            
            header('Content-Type: application/json; charset=utf-8');
            if ($result['success']) {
                // 暂时不记录日志，避免数据库表不存在的问题
                echo json_encode(['code' => 1, 'msg' => '邮件发送成功'], JSON_UNESCAPED_UNICODE);
            } else {
                // 暂时不记录日志，避免数据库表不存在的问题
                echo json_encode(['code' => 0, 'msg' => '邮件发送失败：' . $result['error']], JSON_UNESCAPED_UNICODE);
            }
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '发送失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;

    case 'save_email_template':
        // 检查管理员权限
        if ($userrow['uid'] != 1) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '权限不足'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $name = trim($_POST['name']);
        $subject = trim($_POST['subject']);
        $content = trim($_POST['content']);
        $type = trim($_POST['type']);
        
        if (empty($name) || empty($subject) || empty($content)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '模板信息不完整'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            // 确保输出干净的JSON
            ob_clean();
            
            // 检查模板是否已存在
            $check_sql = "SELECT id FROM qingka_wangke_email_template WHERE name = ?";
            $exists = $DB->prepare_getrow($check_sql, [$name]);
            
            header('Content-Type: application/json; charset=utf-8');
            if ($exists) {
                // 更新现有模板
                $update_sql = "UPDATE qingka_wangke_email_template SET subject = ?, content = ?, type = ?, updatetime = NOW() WHERE name = ?";
                $DB->prepare_query($update_sql, [$subject, $content, $type, $name]);
                echo json_encode(['code' => 1, 'msg' => '模板更新成功'], JSON_UNESCAPED_UNICODE);
            } else {
                // 创建新模板
                $insert_sql = "INSERT INTO qingka_wangke_email_template (name, subject, content, type, addtime, updatetime) VALUES (?, ?, ?, ?, NOW(), NOW())";
                $DB->prepare_query($insert_sql, [$name, $subject, $content, $type]);
                echo json_encode(['code' => 1, 'msg' => '模板保存成功'], JSON_UNESCAPED_UNICODE);
            }
            exit;
        } catch (Exception $e) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['code' => 0, 'msg' => '保存失败：' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
        break;
        
        case 'download_resource_list':
        if ($islogin != 1) {
            exit(json_encode(['code' => -10, 'msg' => '请先登录']));
        }
        $list_sql = "SELECT id, title, description, file_url, required_points, status, created_at, updated_at FROM qingka_wangke_download_resource WHERE status = 1 ORDER BY id DESC";
        $stmt = $DB->prepare_query($list_sql);
        $resources = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['required_points'] = (float) $row['required_points'];
                $resources[] = $row;
            }
            $stmt->close();
        }
        exit(json_encode(['code' => 1, 'data' => $resources, 'user_points' => (float) $userrow['money']]));
        break;
    case 'download_resource_download':
        if ($islogin != 1) {
            exit(json_encode(['code' => -10, 'msg' => '请先登录']));
        }
        $resource_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($resource_id <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '资源ID无效']));
        }
        $resource = $DB->prepare_getrow("SELECT id, title, file_url, required_points, status FROM qingka_wangke_download_resource WHERE id = ? LIMIT 1", [$resource_id]);
        if (!$resource || intval($resource['status']) !== 1) {
            exit(json_encode(['code' => -1, 'msg' => '资源不存在或已下架']));
        }
        $required_points = (float) $resource['required_points'];
        $user_points = (float) $userrow['money'];
        if ($user_points < $required_points) {
            exit(json_encode(['code' => -1, 'msg' => '积分不足，无法下载该资源', 'required_points' => $required_points, 'user_points' => $user_points]));
        }
        exit(json_encode(['code' => 1, 'msg' => '验证通过，正在跳转下载', 'download_url' => $resource['file_url']]));
        break;
    case 'download_resource_admin_list':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '无权限']));
        }
        $status_filter = isset($_POST['status']) && $_POST['status'] !== '' ? intval($_POST['status']) : null;
        $keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';
        $conditions = [];
        $params = [];
        if ($status_filter !== null) {
            $conditions[] = 'status = ?';
            $params[] = $status_filter;
        }
        if ($keyword !== '') {
            $conditions[] = '(title LIKE ? OR description LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
        }
        $where_sql = empty($conditions) ? '' : 'WHERE ' . implode(' AND ', $conditions);
        $admin_list_sql = "SELECT id, title, description, file_url, required_points, status, created_at, updated_at FROM qingka_wangke_download_resource {$where_sql} ORDER BY id DESC";
        $stmt = $DB->prepare_query($admin_list_sql, $params);
        $admin_resources = [];
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['required_points'] = (float) $row['required_points'];
                $row['status'] = intval($row['status']);
                $admin_resources[] = $row;
            }
            $stmt->close();
        }
        exit(json_encode(['code' => 1, 'data' => $admin_resources]));
        break;
    case 'download_resource_create':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '无权限']));
        }
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $file_url = trim($_POST['file_url'] ?? '');
        $required_points = isset($_POST['required_points']) ? floatval($_POST['required_points']) : 0;
        $status = isset($_POST['status']) ? intval($_POST['status']) : 1;
        if ($title === '' || $file_url === '') {
            exit(json_encode(['code' => -1, 'msg' => '资源名称和下载链接不能为空']));
        }
        if ($required_points < 0) {
            exit(json_encode(['code' => -1, 'msg' => '所需积分不能为负数']));
        }
        $insert_stmt = $DB->prepare_query("INSERT INTO qingka_wangke_download_resource (title, description, file_url, required_points, status) VALUES (?, ?, ?, ?, ?)", [$title, $description, $file_url, $required_points, $status]);
        if ($insert_stmt) {
            $insert_stmt->close();
            wlog($userrow['uid'], '新增下载资源', "新增资源：{$title}", 0);
            exit(json_encode(['code' => 1, 'msg' => '资源创建成功']));
        }
        exit(json_encode(['code' => -1, 'msg' => '资源创建失败，请重试']));
        break;
    case 'download_resource_update':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '无权限']));
        }
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $file_url = trim($_POST['file_url'] ?? '');
        $required_points = isset($_POST['required_points']) ? floatval($_POST['required_points']) : 0;
        $status = isset($_POST['status']) ? intval($_POST['status']) : 1;
        if ($id <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '资源ID无效']));
        }
        if ($title === '' || $file_url === '') {
            exit(json_encode(['code' => -1, 'msg' => '资源名称和下载链接不能为空']));
        }
        if ($required_points < 0) {
            exit(json_encode(['code' => -1, 'msg' => '所需积分不能为负数']));
        }
        $exists = $DB->prepare_getrow("SELECT id FROM qingka_wangke_download_resource WHERE id = ? LIMIT 1", [$id]);
        if (!$exists) {
            exit(json_encode(['code' => -1, 'msg' => '资源不存在']));
        }
        $update_stmt = $DB->prepare_query("UPDATE qingka_wangke_download_resource SET title = ?, description = ?, file_url = ?, required_points = ?, status = ? WHERE id = ?", [$title, $description, $file_url, $required_points, $status, $id]);
        if ($update_stmt) {
            $update_stmt->close();
            wlog($userrow['uid'], '更新下载资源', "更新资源ID：{$id}", 0);
            exit(json_encode(['code' => 1, 'msg' => '资源更新成功']));
        }
        exit(json_encode(['code' => -1, 'msg' => '资源更新失败，请稍后再试']));
        break;
    case 'download_resource_delete':
        if ($userrow['uid'] != 1) {
            exit(json_encode(['code' => -1, 'msg' => '无权限']));
        }
        $delete_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($delete_id <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '资源ID无效']));
        }
        $delete_resource = $DB->prepare_getrow("SELECT id, title FROM qingka_wangke_download_resource WHERE id = ? LIMIT 1", [$delete_id]);
        if (!$delete_resource) {
            exit(json_encode(['code' => -1, 'msg' => '资源不存在']));
        }
        $delete_stmt = $DB->prepare_query("DELETE FROM qingka_wangke_download_resource WHERE id = ?", [$delete_id]);
        if ($delete_stmt) {
            $delete_stmt->close();
            wlog($userrow['uid'], '删除下载资源', "删除资源：{$delete_resource['title']}", 0);
            exit(json_encode(['code' => 1, 'msg' => '资源删除成功']));
        }
        exit(json_encode(['code' => -1, 'msg' => '资源删除失败，请稍后再试']));
        break;
        case 'coin_to_points':
        if ($islogin != 1) {
            exit(json_encode(['code' => -10, 'msg' => '请先登录']));
        }

        $amount_raw = $post_data['amount'] ?? ($_POST['amount'] ?? null);
        if ($amount_raw === null || $amount_raw === '') {
            exit(json_encode(['code' => -1, 'msg' => '请输入转换数量']));
        }

        if (!is_numeric($amount_raw)) {
            exit(json_encode(['code' => -1, 'msg' => '请输入正确的数量']));
        }

        $amount = round(floatval($amount_raw), 2);
        if ($amount <= 0) {
            exit(json_encode(['code' => -1, 'msg' => '转换数量必须大于0']));
        }

        // 事务 + 行锁，防止并发重复扣款
        $DB->query("START TRANSACTION");
        try {
            $stmt = $DB->prepare_query("SELECT money, coin FROM qingka_wangke_user WHERE uid = ? FOR UPDATE", [$userrow['uid']]);
            if ($stmt === false) {
                $DB->query("ROLLBACK");
                exit(json_encode(['code' => -1, 'msg' => '系统繁忙，请重试']));
            }
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if (!$row) {
                $DB->query("ROLLBACK");
                exit(json_encode(['code' => -1, 'msg' => '用户不存在']));
            }

            $coin = round(floatval($row['coin'] ?? 0), 2);
            $money = round(floatval($row['money'] ?? 0), 2);
            if ($coin < $amount) {
                $DB->query("ROLLBACK");
                exit(json_encode(['code' => -1, 'msg' => '金币余额不足']));
            }

            $stmt2 = $DB->prepare_query("UPDATE qingka_wangke_user SET coin = coin - ?, money = money + ? WHERE uid = ?", [$amount, $amount, $userrow['uid']]);
            if ($stmt2 === false) {
                $DB->query("ROLLBACK");
                exit(json_encode(['code' => -1, 'msg' => '转换失败，请重试']));
            }
            $stmt2->close();

            if (function_exists('wlog')) {
                wlog($userrow['uid'], '金币转积分', "金币转积分：{$amount}（1:1）", -$amount);
            }

            $DB->query("COMMIT");
            $new_coin = round($coin - $amount, 2);
            $new_money = round($money + $amount, 2);
            exit(json_encode(['code' => 1, 'msg' => '转换成功', 'data' => ['coin' => $new_coin, 'money' => $new_money]]));
        } catch (Exception $e) {
            $DB->query("ROLLBACK");
            exit(json_encode(['code' => -1, 'msg' => '转换失败，请重试']));
        }
        break;
}
