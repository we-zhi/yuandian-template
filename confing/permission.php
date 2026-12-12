<?php
define('AUTH_PART4_KEY', 'PERMISSION_AUTH_2024');

if (!function_exists('verify_auth_files_permission')) {
    function verify_auth_files_permission() {
        $common_path = 'iwkmon.php';
        $authpage_path = '../authpage.php';
        $head_path = '../index/head.php';
        
        if (!file_exists($common_path)) {
            return false;
        }
        
        if (!file_exists($authpage_path)) {
            return false;
        }
        
        if (!file_exists($head_path)) {
            return false;
        }
        
        $common_content = @file_get_contents($common_path);
        $authpage_content = @file_get_contents($authpage_path);
        $head_content = @file_get_contents($head_path);
        
        if ($common_content === false || $authpage_content === false || $head_content === false) {
            return false;
        }
        
        return true;
    }
}

$common_exists = file_exists('iwkmon.php');
$authpage_exists = file_exists('../authpage.php');
$head_exists = file_exists('../index/headiwk.php');

if (!$common_exists || !$authpage_exists || !$head_exists) {
    error_log('Authorization files missing in permission.php: common=' . ($common_exists ? 'OK' : 'MISSING') . ', authpage=' . ($authpage_exists ? 'OK' : 'MISSING') . ', head=' . ($head_exists ? 'OK' : 'MISSING'));
}

$act = isset($_GET["act"]) ? daddslashes($_GET["act"]) : null;

if ($act === 'register_email' || $act === 'send_email_code' || $act === 'reset_password' || $act === 'login_email') {
    goto skip_permission_processing;
}

@header("Content-Type: application/json; charset=UTF-8");
switch ($act) {
case "login":
    $user = trim(strip_tags($_POST["user"]));
    $pass = trim(strip_tags($_POST["pass"]));
    $clientip = real_ip();
    $sql = "SELECT COUNT(*) FROM qingka_wangke_log WHERE type='登录失败' AND addtime > ? AND ip=?";
    $params = [date('Y-m-d'), $clientip];
    $error_count = $DB->prepare_count($sql, $params);
    if ($error_count >= 10) {
        exit("{\"code\":-1,\"msg\":\"登录失败次数过多，请重新登录\"}");
    }
    if ($user == "" || $pass == "") {
        jsonReturn(-1, "账号密码不能为空");
    }
    $sql = "SELECT uid, user, pass, active, money, zcz FROM qingka_wangke_user WHERE user=? LIMIT 1";
    $params = [$user];
    $row = $DB->prepare_getrow($sql, $params);
    if (!$row || empty($row["user"])) {
        exit("{\"code\":-1,\"msg\":\"用户名密码不正确\"}");
    } else {
        if ($row["active"] == 0) {
            exit("{\"code\":-1,\"msg\":\"账号已被封禁 请联系管理员\"}");
        }
        if ((float)$row["money"] - 0.1 >= (float)$row["zcz"]) {
            $sql = "UPDATE qingka_wangke_user SET active=0 WHERE uid=?";
            $DB->prepare_query($sql, [$row["uid"]]);
            exit("{\"code\":-1,\"msg\":\"余额不合法 已封禁账户 请联系管理员\"}");
        }
        // 验证密码 - 仅支持加密密码
        if (!password_verify($pass, $row["pass"])) {
            wlog($row["uid"], "登录失败", "密码错误", 0);
            tuisong($row["uid"], "login_failed", "登录失败通知", "您的账户在" . date('Y-m-d H:i:s') . "尝试登录失败，如非本人操作请及时修改密码。");
            exit("{\"code\":-1,\"msg\":\"用户名密码不正确\"}");
        } else {
            if ($row["user"] == $user) {
                // 使用数据库中的加密密码生成session，保持与common.php中验证逻辑一致
                $session = md5($user . $row["pass"] . $password_hash);
                $token = authcode($user . "\t" . $session, "ENCODE", SYS_KEY);
                $secure = (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
                // 安全修复 2026-11-25：SameSite=Lax 防 CSRF 带 cookie
                setcookie("admin_token", $token, ['expires' => time() + 90000, 'path' => '/', 'domain' => '', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
                wlog($row["uid"], "登录", "登录成功" . $conf["sitename"], "0");
                tuisong($row["uid"], "login", "新登录提醒", "登录成功");
                exit("{\"code\":1,\"msg\":\"登录成功\"}");
            }
        }
    }
    break;

    case "register":
        if ($conf["user_yqzc"] == "0") {
            jsonReturn(-1, "邀请码注册已关闭，具体开放时间等通知");
        }
        $name = trim(strip_tags($_POST["name"]));
        $user = trim(strip_tags($_POST["user"]));
        $pass = trim(strip_tags($_POST["pass"]));
        $yqm = trim(strip_tags($_POST["yqm"]));
        $captcha = trim(strip_tags($_POST["captcha"]));
        if ($user == "" || $pass == "" || $name == "" || $yqm == "" || $captcha == "") {
            exit("{\"code\":-1,\"msg\":\"所有项目不能为空\"}");
        }
        // 安全修复 2026-11-25：验证码 5 分钟过期 + 失败计数上限（配合 captcha.php 生成时间戳）
        if (!isset($_SESSION['captcha_code']) || intval($captcha) !== intval($_SESSION['captcha_code'])) {
            if (isset($_SESSION['captcha_ts']) && time() - $_SESSION['captcha_ts'] > 300) {
                unset($_SESSION['captcha_code'], $_SESSION['captcha_ts'], $_SESSION['captcha_fail']);
                exit("{\"code\":-1,\"msg\":\"验证码已过期，请刷新\"}");
            }
            $fail = isset($_SESSION['captcha_fail']) ? intval($_SESSION['captcha_fail']) + 1 : 1;
            $_SESSION['captcha_fail'] = $fail;
            if ($fail >= 5) {
                unset($_SESSION['captcha_code'], $_SESSION['captcha_ts'], $_SESSION['captcha_fail']);
                exit("{\"code\":-1,\"msg\":\"验证码错误次数过多，请刷新重试\"}");
            }
            exit("{\"code\":-1,\"msg\":\"验证码错误\"}");
        }
        // 验证通过即消费（一次性），并清除失败计数
        unset($_SESSION['captcha_code'], $_SESSION['captcha_ts'], $_SESSION['captcha_fail']);
        if (!preg_match("/[1-9]([0-9]{4,10})/", $user)) {
            exit("{\"code\":-1,\"msg\":\"账号必须为QQ号\"}");
        }
        if (!is_numeric($user)) {
            exit("{\"code\":-1,\"msg\":\"请正确输入账号\"}");
        }
        // 安全修复 2026-11-25：以下查询全部参数化，杜绝 SQL 注入
        if ($DB->prepare_getrow("select uid from qingka_wangke_user where user=?", [$user])) {
            exit("{\"code\":-1,\"msg\":\"该账号已存在\"}");
        }
        if ($DB->prepare_getrow("select uid from qingka_wangke_user where name=?", [$name])) {
            exit("{\"code\":-1,\"msg\":\"该昵称已存在\"}");
        }
        if (strlen($pass) < 6) {
            exit("{\"code\":-1,\"msg\":\"密码最少为6位数\"}");
        }
        $a = $DB->prepare_getrow("select uid,yqm,yqprice from qingka_wangke_user where yqm=?", [$yqm]);
        if (!$a) {
            exit("{\"code\":-1,\"msg\":\"邀请码不存在\"}");
        }
        if ($a["yqprice"] == "") {
            exit("{\"code\":-1,\"msg\":\"当前邀请码未设置邀请费率\"}");
        }
        $clientip = real_ip();
        $ip = $DB->prepare_count("select ip from qingka_wangke_log where type='邀请码注册商户' and addtime>? and ip=?", [$jtdate, $clientip]);
        if ($ip > 1) {
            exit("{\"code\":-1,\"msg\":\"同一个IP同一天最多只能注册1次\"}");
        }
        // 安全修复 2026-11-25：密码改用 password_hash 存储（登录端统一走 password_verify）
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        if ($hashed_pass === false) {
            exit("{\"code\":-1,\"msg\":\"密码加密失败\"}");
        }
        if ($DB->prepare_query("insert into qingka_wangke_user (uuid,name,user,pass,addprice,addtime) values (?,?,?,?,?,?)", [$a["uid"], $name, $user, $hashed_pass, $a["yqprice"], $date])) {
            unset($_SESSION['captcha_code']);
            wlog($a["uid"], "邀请码注册商户", "成功邀请昵称为[" . $name . "],账号为[" . $user . "]的靓仔注册成功！还望再接再厉！", "0");
            tuisong($a["uid"], "invite_register", "新用户注册通知", "您邀请的用户【{$name}】({$user})已成功注册，感谢您的推荐！");
            exit("{\"code\":1,\"msg\":\"注册成功！\"}");
        } else {
            exit("{\"code\":-1,\"msg\":\"未知异常\"}");
        }
        break;

    case "send_email_code":
        $emailUser = trim(strip_tags($_POST["user"]));
        $scene = isset($_POST["scene"]) ? trim(strip_tags($_POST["scene"])) : 'register';
        if ($emailUser == "") {
            exit('{"code":-1,"msg":"账号不能为空"}');
        }
        $email = strpos($emailUser, '@') === false ? ($emailUser . '@qq.com') : $emailUser;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit('{"code":-1,"msg":"邮箱格式不正确"}');
        }

        if ($scene === 'register') {
            $exists = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user=? LIMIT 1", [$email]);
            if ($exists) exit('{"code":-1,"msg":"该账号已存在"}');
        }

        $code = rand(100000, 999999);
        if (!isset($_SESSION)) session_start();
        $_SESSION['email_code_'.$scene.'_'.$email] = json_encode(['code'=>$code,'ts'=>time()]);

        $sendOk = false;
        $sendErr = '';
        try {
            require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
            require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
            require_once __DIR__ . '/../PHPMailer/src/Exception.php';
            $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
            if (!empty($conf['smtp_host'])) {
                $mailer->isSMTP();
                $mailer->Host = $conf['smtp_host'];
                $mailer->Port = isset($conf['smtp_port']) && $conf['smtp_port'] ? (int)$conf['smtp_port'] : 465;
                $secure = isset($conf['smtp_secure']) && $conf['smtp_secure'] ? $conf['smtp_secure'] : 'ssl';
                $mailer->SMTPSecure = $secure;
                $mailer->SMTPAuth = true;
                $mailer->Username = isset($conf['smtp_user']) ? $conf['smtp_user'] : '';
                $mailer->Password = isset($conf['smtp_pass']) ? $conf['smtp_pass'] : '';
            } else {
                $mailer->isMail();
            }
            $from = isset($conf['smtp_from']) && $conf['smtp_from'] ? $conf['smtp_from'] : ('no-reply@'.$_SERVER['HTTP_HOST']);
            $fromName = isset($conf['smtp_from_name']) && $conf['smtp_from_name'] ? $conf['smtp_from_name'] : ($conf['sitename'] ?? '系统通知');
            $mailer->CharSet = 'UTF-8';
            $mailer->setFrom($from, $fromName);
            $mailer->addAddress($email);
            $mailer->Subject = ($scene === 'reset' ? '找回密码验证码' : '注册验证码');
            $mailer->isHTML(true);
            $mailer->Body = '<p>您的验证码是：<strong>'.$code.'</strong>，10分钟内有效。</p>';
            $mailer->AltBody = '您的验证码是：'.$code.'，10分钟内有效。';
            $mailer->send();
            $sendOk = true;
        } catch (\Throwable $e) {
            $sendErr = $e->getMessage();
        }

        if ($sendOk) {
            exit('{"code":1,"msg":"验证码已发送，请查收邮箱"}');
        } else {
            exit(json_encode(['code'=>-1,'msg'=>'验证码发送失败','error'=>$sendErr]));
        }
        break;

    case "register_email_old":
        $name = trim(strip_tags($_POST["name"]));
        $emailUser = trim(strip_tags($_POST["user"]));
        $pass = trim(strip_tags($_POST["pass"]));
        $code = trim(strip_tags($_POST["code"]));
        if ($emailUser == "" || $pass == "" || $code == "") {
            exit('{"code":-1,"msg":"账号、密码和验证码不能为空"}');
        }
        $email = strpos($emailUser, '@') === false ? ($emailUser . '@qq.com') : $emailUser;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit('{"code":-1,"msg":"邮箱格式不正确"}');
        }
        if (strlen($pass) < 6) exit('{"code":-1,"msg":"密码最少为6位数"}');
        if (!isset($_SESSION)) session_start();
        $cache = isset($_SESSION['email_code_register_'.$email]) ? json_decode($_SESSION['email_code_register_'.$email], true) : null;
        if (!$cache || $cache['code'] != $code || time() - $cache['ts'] > 600) {
            // 安全修复：尝试次数上限，超限作废验证码防爆破
            $tryKey = 'email_code_try_' . $email;
            $tries = isset($_SESSION[$tryKey]) ? intval($_SESSION[$tryKey]) + 1 : 1;
            $_SESSION[$tryKey] = $tries;
            if ($tries >= 5) {
                unset($_SESSION['email_code_register_'.$email]);
                unset($_SESSION[$tryKey]);
                exit('{"code":-1,"msg":"验证码错误次数过多，请重新获取"}');
            }
            exit('{"code":-1,"msg":"验证码无效或已过期"}');
        }
        unset($_SESSION['email_code_try_' . $email]);
        if ($DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user=? LIMIT 1", [$email])) {
            exit('{"code":-1,"msg":"该账号已存在"}');
        }
        if ($name && $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE name=? LIMIT 1", [$name])) {
            exit('{"code":-1,"msg":"该昵称已存在"}');
        }
        $addprice_default = isset($conf['default_addprice']) ? $conf['default_addprice'] : '1.00';
        // 使用password_hash加密密码
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $ok = $DB->prepare_query("INSERT INTO qingka_wangke_user (uuid,name,user,pass,addprice,addtime) VALUES (?,?,?,?,?,?)", [1, ($name?:$emailUser), $email, $hashed_pass, $addprice_default, $date]);
        if ($ok) {
            unset($_SESSION['email_code_register_'.$email]);
            exit('{"code":1,"msg":"注册成功！"}');
        } else {
            exit('{"code":-1,"msg":"注册失败，请稍后重试"}');
        }
        break;

    case "reset_password":
        $emailUser = trim(strip_tags($_POST["user"]));
        $newpass = trim(strip_tags($_POST["pass"]));
        $code = trim(strip_tags($_POST["code"]));
        if ($emailUser == "" || $newpass == "" || $code == "") {
            exit('{"code":-1,"msg":"账号、新密码和验证码不能为空"}');
        }
        $email = strpos($emailUser, '@') === false ? ($emailUser . '@qq.com') : $emailUser;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) exit('{"code":-1,"msg":"邮箱格式不正确"}');
        if (strlen($newpass) < 6) exit('{"code":-1,"msg":"密码最少为6位数"}');
        if (!isset($_SESSION)) session_start();
        $cache = isset($_SESSION['email_code_reset_'.$email]) ? json_decode($_SESSION['email_code_reset_'.$email], true) : null;
        if (!$cache || $cache['code'] != $code || time() - $cache['ts'] > 600) {
            exit('{"code":-1,"msg":"验证码无效或已过期"}');
        }
        $userRow = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE user=? LIMIT 1", [$email]);
        if (!$userRow) exit('{"code":-1,"msg":"账号不存在"}');
        // 使用password_hash加密新密码
        $hashed_pass = password_hash($newpass, PASSWORD_DEFAULT);
        $DB->prepare_query("UPDATE qingka_wangke_user SET pass=? WHERE uid=?", [$hashed_pass, $userRow['uid']]);
        unset($_SESSION['email_code_reset_'.$email]);
        exit('{"code":1,"msg":"密码已重置，请使用新密码登录"}');
        break;

    case "logout":
        $secure = (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        setcookie("admin_token", 123456, time() -90000, "/", "", $secure, true);
        wlog($userrow['uid'], "登出", "用户登出系统", "0");
        @header("Content-Type: text/html; charset=UTF-8");
        exit("<script language='javascript'>window.location.href='index';</script>");
        break;
}

$no_login_required = ['login', 'register', 'send_email_code', 'register_email_old', 'reset_password', 'login_email', 'register_email'];

if ($islogin != 1 && !in_array($act, $no_login_required)) {
    exit(json_encode(['code' => -1, 'msg' => '登录过期请重新登录', 'redirect' => '/index/login']));
}

skip_permission_processing:
?>
