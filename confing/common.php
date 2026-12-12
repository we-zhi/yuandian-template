<?php
// if($php_Self!="configuration.php"){
//   exit(json_encode(['code' => -1, 'msg' => "文件错误"])); 
// }
//error_reporting(E_ALL); ini_set("display_errors", 1);
error_reporting(0);
define('IN_CRONLITE', true);
define('ROOT', dirname(__FILE__).'/');//返回当前文件路径的 路径部分,就是取当前目录
// $verification 定义在 db.php 中，必须先加载再取 SYS_KEY，否则恒为空串
if (is_file(ROOT.'db.php')) {
	include_once ROOT.'db.php';
}
define('SYS_KEY', isset($verification) ? $verification : '');
date_default_timezone_set("PRC");
$date = date("Y-m-d H:i:s");
$jtdate=date("Y-m-d");
$ztdate=date("Y-m-d",strtotime("-1 day"));
// 若调用方在 include 本文件前声明 IWK_SESSION_READONLY，则以只读（共享锁）方式打开 session。
// 用途：shopapi.php 的 serve 等高频轮询接口，避免排他锁互相排队。
// 未声明时行为与原来完全一致（排他锁），不影响全站其它页面。
if (defined('IWK_SESSION_READONLY') && IWK_SESSION_READONLY) {
    if (PHP_VERSION_ID >= 70300) {
        session_start(array('read_and_close' => true));
    } else {
        session_start();
        session_write_close();
    }
} else {
    session_start();
}
if(is_file(ROOT.'360safe/360webscan.php')){//360网站卫士
    require_once(ROOT.'360safe/360webscan.php');
}
require ROOT.'config.php';
$scriptpath=str_replace('\\','/',$_SERVER['SCRIPT_NAME']);
$sitepath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
$siteurl = ($_SERVER['SERVER_PORT'] == '443' ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].$sitepath.'/';
if(!isset($port))$port='3306';
//连接数据库
include_once(ROOT."config.php");
$DB=new DB($host,$user,$pwd,$dbname,$port);
if (is_file(ROOT."../epay/epay/epay.config.php")) { include ROOT."../epay/epay/epay.config.php"; } 
$sql1=$DB->query("SELECT * FROM `qingka_wangke_config`");
while($row=$DB->fetch($sql1)){
	$conf[$row['v']]=$row['k'];
}
$password_hash='!@#%!s?';
include ROOT."../Checkorder/configuration.php";     
$alipay_config['sign_type']    = strtoupper('MD5');
$alipay_config['input_charset']= strtolower('utf-8');
$alipay_config['transport']    = 'http';
$alipay_config['apiurl']        = $conf['epay_api'];
$alipay_config['partner']		= $conf['epay_pid'];
$alipay_config['key']			= $conf['epay_key'];
if(!defined('IN_CRONLITE'))exit();
$my=isset($_GET['my'])?$_GET['my']:null;
$clientip=real_ip();
//$city=get_ip_city($clientip);
if(isset($_COOKIE["admin_token"]))
{
	$token=authcode(($_COOKIE['admin_token']), 'DECODE', SYS_KEY);
	// token 无效时 authcode 返回空串，此处必须容错，
	// 否则 $sid 未定义 + $udata 为 false 会导致后续致命错误（整站 500）
	if($token === '' || strpos($token, "\t") === false){
		unset($_COOKIE['admin_token']);
	}else{
		list($user, $sid) = explode("\t", $token, 2);
		$user = daddslashes($DB->escape($user)); // 过滤用户输入
		$udata = $DB->get_row("SELECT * FROM qingka_wangke_user WHERE user='$user' limit 1");
		if(!$udata){
			unset($_COOKIE['admin_token']);
		}else{
			$session=md5($udata['user'].$udata['pass'].$password_hash);
			if($session==$sid) {
				$DB->query("UPDATE qingka_wangke_user SET endtime='$date',ip='$clientip' WHERE user = '$user' ");
				$islogin=1;
				$userrow = $DB->get_row("SELECT * FROM qingka_wangke_user WHERE user='$user' limit 1");
				if($udata['active']==0){
					@header('Content-Type: text/html; charset=UTF-8');
					exit('您的账号已被封禁！');
				}
			}
		}
	}
}
?>