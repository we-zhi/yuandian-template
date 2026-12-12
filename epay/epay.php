<!DOCTYPE html>
<html lang="zh-cn">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<title>正在跳转支付界面...</title>
</head>
<?php
include("../confing/common.php");
require_once("epay/submit.class.php");
$type = isset($_POST['type']) ? trim((string)$_POST['type']) : '';  //支付方式
$out_trade_no = isset($_POST['out_trade_no']) ? trim((string)$_POST['out_trade_no']) : '';//支付单号
if ($out_trade_no === '') {
    exit('订单号不能为空');
}
$row = $DB->prepare_getrow("select * from qingka_wangke_pay where `out_trade_no`=? limit 1", [$out_trade_no]);
if (!$row) {
    exit('订单不存在');
}
$DB->prepare_query("update `qingka_wangke_pay` set `type`=? where `out_trade_no`=?", [$type, $out_trade_no]);

//构造请求的参数数组
$parameter = array(
	"pid" => trim($alipay_config['partner']),
	"type" => $type,
	"notify_url"	=> 'https://'.$row['domain'].'/epay/notify_url.php',
	"return_url"	=> 'https://'.$row['domain'].'/epay/return_url.php',
	"out_trade_no"	=> $row['out_trade_no'],
	"name"	=> $row['name'],
	"money"	=> $row['money'],
	"sitename"	=> $row['domain']
);

//建立请求
$alipaySubmit = new AlipaySubmit($alipay_config);
$html_text = $alipaySubmit->buildRequestForm($parameter);
echo $html_text;
?>
</body>
</html>
