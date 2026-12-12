<?php
error_reporting(0);
define('IN_CRONLITE', true);
define('ROOT', dirname(__FILE__).'/');
// $verification 定义在 db.php 中，必须先加载再取 SYS_KEY，否则恒为空串
if (is_file(ROOT.'db.php')) {
	include_once ROOT.'db.php';
}
define('SYS_KEY', isset($verification) ? $verification : '');
$password_hash = '!@#%!s?';
// 安全修复 2026-11-25：$secure 用于下方 setcookie，本文件此前未定义（恒为 null）
$secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

date_default_timezone_set("PRC");
$date = date("Y-m-d H:i:s");
$jtdate = date("Y-m-d");
$tomorrow = date("Y-m-d", strtotime("+1 day"));
$ztdate = date("Y-m-d", strtotime("-1 day"));
$qtdate = date("Y-m-d", strtotime("-2 day"));
$wqtdate = date("Y-m-d", strtotime("-3 day"));
$wwqtdate = date("Y-m-d", strtotime("-4 day"));
$wwwqtdate = date("Y-m-d", strtotime("-5 day"));
$wwwwqtdate = date("Y-m-d", strtotime("-6 day"));
session_start();
$scriptpath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$sitepath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
$siteurl = ($_SERVER['SERVER_PORT'] == '443' ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].$sitepath.'/';
if (!isset($port)) $port = '3306';

require_once ROOT.'config.php';
if (is_file(ROOT.'360safe/360webscan.php')) {
    require_once ROOT.'360safe/360webscan.php';
}
if (is_file(ROOT.'../epay/epay/epay.config.php')) { include_once ROOT.'../epay/epay/epay.config.php'; }
include_once ROOT.'../Checkorder/configuration.php';

$DB = new DB($host, $user, $pwd, $dbname, $port);

$sql1 = $DB->prepare_query("SELECT * FROM `qingka_wangke_config`", []);
$result = $sql1->get_result();
$conf = [];
while ($row = $DB->fetch($result)) {
    $conf[$row['v']] = $row['k'];
}

$alipay_config['sign_type'] = strtoupper('MD5');
$alipay_config['input_charset'] = strtolower('utf-8');
$alipay_config['transport'] = 'http';
$alipay_config['apiurl'] = $conf['epay_api'];
$alipay_config['partner'] = $conf['epay_pid'];
$alipay_config['key'] = $conf['epay_key'];

if (!defined('IN_CRONLITE')) exit();

$clientip = real_ip();
$islogin = 0;
if (isset($_COOKIE["admin_token"])) {
    $token = authcode($_COOKIE['admin_token'], 'DECODE', SYS_KEY);
    // 安全修复 2026-11-25：token 解码容错——无效/空 token 时置空，避免 list() 解包残缺导致 $sid 未定义
    if ($token === '' || strpos($token, "\t") === false) {
        $user = '';
        $sid = '';
    } else {
        list($user, $sid) = explode("\t", $token, 2);
    }
    $udata = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
    if ($udata) {
        $session = md5($udata['user'] . $udata['pass'] . $password_hash);
        if ($session == $sid) {
            if ($udata["active"] == 0) {
                setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
                exit("{\"code\":-1,\"msg\":\"账号已被封禁 请重新登录\"}");
            }
            if ((float)$udata["money"] - 0.1 >= (float)$udata["zcz"]) {
                $sql = "UPDATE qingka_wangke_user SET active=0 WHERE uid=?";
                $DB->prepare_query($sql, [$udata["uid"]]);
                setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
                exit("{\"code\":-1,\"msg\":\"余额不合法 已封禁账户 请重新登录\"}");
            }
            $DB->prepare_query("UPDATE qingka_wangke_user SET endtime = ?, ip = ? WHERE user = ?", [$date, $clientip, $user]);
            $islogin = 1;
            $userrow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE user = ? LIMIT 1", [$user]);
        }
    }
}

$redis = new Redis();
$redis->connect("127.0.0.1", "6379");
?>
