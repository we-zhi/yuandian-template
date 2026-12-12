<?php
function daddslashes($string, $force = 0, $strip = FALSE)
{
	// PHP 8 已移除 get_magic_quotes_gpc()，此处做兼容判断，避免致命错误
	!defined("MAGIC_QUOTES_GPC") && define("MAGIC_QUOTES_GPC", function_exists('get_magic_quotes_gpc') ? get_magic_quotes_gpc() : 0);
	if (!MAGIC_QUOTES_GPC || $force) {
		if (is_array($string)) {
			foreach ($string as $key => $val) {
				$string[$key] = daddslashes($val, $force, $strip);
			}
		} else {
			$string = addslashes($strip ? stripslashes($string) : $string);
		}
	}
	return $string;
}
function filter_sql_injection($input) {
    $input = preg_replace('/\bselect\b/i', '', $input);
    $input = preg_replace('/\binsert\b/i', '', $input);
    $input = preg_replace('/\bupdate\b/i', '', $input);
    $input = preg_replace('/\bunion\b/i', '', $input);
    $input = preg_replace('/\bdelete\b/i', '', $input);
    $input = preg_replace('/\bdrop\b/i', '', $input);
    $input = preg_replace('/\btruncate\b/i', '', $input);
    $input = preg_replace('/\bor\b/i', '', $input);
    $input = preg_replace('/\band\b/i', '', $input);
    $input = preg_replace('/[\/\\\#]/i', '', $input);
    return $input;
}
function real_ip($trustedProxies = [])
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (isset($_SERVER['HTTP_CF_CONNECTING_IP']) && 
        filter_var($_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $forwardedIps = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ipChain = array_reverse(array_map('trim', $forwardedIps));
        foreach ($ipChain as $proxyIp) {
            if (filter_var($proxyIp, FILTER_VALIDATE_IP)) {
                if (empty($trustedProxies) || !in_array($proxyIp, $trustedProxies, true)) {
                    return $proxyIp;
                }
            }
        }
    }
    $headers = [
        'HTTP_X_REAL_IP',
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR'
    ];
    foreach ($headers as $header) {
        if (isset($_SERVER[$header]) && filter_var($_SERVER[$header], FILTER_VALIDATE_IP)) {
            return $_SERVER[$header];
        }
    }
    return $ip;
}

function get_ip_city($ip)
{
	$url = "http://ip.taobao.com/service/getIpInfo.php?ip=";
	@($data = file_get_contents($url . $ip));
	$arr = json_decode($data, true);
	if (array_key_exists("code", $arr) && $arr["code"] == 0) {
		if ($arr["data"]["city"]) {
			$location = $arr["data"]["region"] . $arr["data"]["city"];
		} else {
			$location = $arr["data"]["region"];
		}
	}
	if ($location) {
		return $location;
	} else {
		return false;
	}
}
function getSubstr($str, $leftStr, $rightStr)
{
	$left = strpos($str, $leftStr);
	$right = strpos($str, $rightStr, $left);
	if ($left < 0 or $right < $left) {
		return '';
	}
	return substr($str, $left + strlen($leftStr), $right - $left - strlen($leftStr));
}
function authcode($string, $operation = "DECODE", $key = '', $expiry = 0)
{
	// ENCRYPT_KEY 在部分入口未被定义，PHP 8 下使用未定义常量会直接致命错误；
	// 取值为常量名本身，与 PHP 7 下「未定义常量当字符串」的旧行为完全一致，
	// 因此历史已签发的 admin_token 仍然有效。
	if (!defined('ENCRYPT_KEY')) {
		define('ENCRYPT_KEY', 'ENCRYPT_KEY');
	}
	$ckey_length = 4;
	$key = md5($key ? $key : ENCRYPT_KEY);
	$keya = md5(substr($key, 0, 16));
	$keyb = md5(substr($key, 16, 16));
	$keyc = $ckey_length ? $operation == "DECODE" ? substr($string, 0, $ckey_length) : substr(md5(microtime()), -$ckey_length) : '';
	$cryptkey = $keya . md5($keya . $keyc);
	$key_length = strlen($cryptkey);
	$string = $operation == "DECODE" ? base64_decode(substr($string, $ckey_length)) : sprintf("%010d", $expiry ? $expiry + time() : 0) . substr(md5($string . $keyb), 0, 16) . $string;
	$string_length = strlen($string);
	$result = '';
	$box = range(0, 255);
	$rndkey = array();
	for ($i = 0; $i <= 255; $i++) {
		$rndkey[$i] = ord($cryptkey[$i % $key_length]);
	}
	$j = $i = 0;
	while ($i < 256) {
		$j = ($j + $box[$i] + $rndkey[$i]) % 256;
		$tmp = $box[$i];
		$box[$i] = $box[$j];
		$box[$j] = $tmp;
		$i++;
	}
	$a = $j = $i = 0;
	while ($i < $string_length) {
		$a = ($a + 1) % 256;
		$j = ($j + $box[$a]) % 256;
		$tmp = $box[$a];
		$box[$a] = $box[$j];
		$box[$j] = $tmp;
		$result .= chr(ord($string[$i]) ^ $box[($box[$a] + $box[$j]) % 256]);
		$i++;
	}
	if ($operation == "DECODE") {
		// 解密失败时 $result 可能是二进制乱码或长度不足，
		// PHP 8 下 substr 结果参与算术运算会抛 TypeError（致命错误，整站 500）。
		// 这里先做长度与数字校验，非法则直接返回空串。
		$head = substr($result, 0, 10);
		if (strlen($result) < 26 || !ctype_digit($head)) {
			return '';
		}
		if ((($head == 0) || ($head - time() > 0)) && substr($result, 10, 16) == substr(md5(substr($result, 26) . $keyb), 0, 16)) {
			return substr($result, 26);
		} else {
			return '';
		}
	} else {
		return $keyc . str_replace("=", '', base64_encode($result));
	}
}
function getNonceStr($code)
{
	for ($i = 0; $i > 10; $i++) {
		$code .= mt_rand(1000);
	}
	$nonceStrTemp = md5($code);
	$nonce_str = mb_substr($nonceStrTemp, 5, 37);
	return $nonce_str;
}
function random($length, $numeric = 0)
{
	$seed = base_convert(md5(microtime() . $_SERVER["DOCUMENT_ROOT"]), 16, $numeric ? 10 : 35);
	$seed = $numeric ? str_replace("0", '', $seed) . "012340567890" : $seed . "zZ" . strtoupper($seed);
	$hash = '';
	$max = strlen($seed) - 1;
	for ($i = 0; $i < $length; $i++) {
		$hash .= $seed[mt_rand(0, $max)];
	}
	return $hash;
}
function showmsg($content = "未知的异常", $type = 4, $back = false, $back_name = false)
{
	switch ($type) {
		case 1:
			$panel = "success";
			break;
		case 2:
			$panel = "info";
			break;
		case 3:
			$panel = "warning";
			break;
		case 4:
			$panel = "danger";
			break;
	}
	echo "<div class=\"container\" style=\"padding-top:70px;\"> <div class=\"col-xs-12 col-sm-10 col-lg-8 center-block\" style=\"float: none;\">";
	echo "<div class=\"panel panel-" . $panel . "\">\r\n      <div class=\"panel-heading\">\r\n        <h3 class=\"panel-title\">提示信息</h3>\r\n        </div>\r\n        <div class=\"panel-body\">";
	echo $content;
	if ($back) {
		if ($back_name) {
			echo "<hr/><a href=\"" . $back . "\"><< " . $back_name . "</a>";
		} else {
			echo "<hr/><a href=\"" . $back . "\"><< 返回列表</a>";
		}
		echo "<br/><a href=\"javascript:history.back(-1)\"><< 返回上一页</a>";
	} else {
		echo "<hr/><a href=\"javascript:history.back(-1)\"><< 返回上一页</a>";
	}
	echo "</div>\r\n    </div>";
}
function merge_spaces($string)
{
	return preg_replace("/\\s+/", " ", $string);
}
function alert($a, $wz = false)
{
	if ($wz == '') {
		$wz = $_SERVER["SCRIPT_NAME"];
	}
	exit("<script language='javascript'>layer.alert('{$a}',function(){window.location.href='{$wz}'});</script>");
}
function jsonReturn($code, $msg, $extra = null)
{
	$data = array("code" => $code, "msg" => $msg);
	if (!is_null($extra)) {
		$data['data'] = $extra;
	}
	return exit(json_encode($data));
}
function get_curl($url, $post = 0, $referer = 0, $cookie = 0, $header = 0, $ua = 0, $nobaody = 0)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	$httpheader[] = "Accept: */*";
	$httpheader[] = "Accept-Encoding: gzip,deflate,sdch";
	$httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
	$httpheader[] = "Connection: close";
	curl_setopt($ch, CURLOPT_TIMEOUT, 30);
	if ($post) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
	}
	curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);
	if ($header) {
		curl_setopt($ch, CURLOPT_HEADER, TRUE);
	}
	if ($cookie) {
		curl_setopt($ch, CURLOPT_COOKIE, $cookie);
	}
	if ($referer) {
		if ($referer == 1) {
			curl_setopt($ch, CURLOPT_REFERER, "http://m.qzone.com/infocenter?g_f=");
		} else {
			curl_setopt($ch, CURLOPT_REFERER, $referer);
		}
	}
	if ($ua) {
		curl_setopt($ch, CURLOPT_USERAGENT, $ua);
	} else {
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 Safari/537.36");
	}
	if ($nobaody) {
		curl_setopt($ch, CURLOPT_NOBODY, 1);
	}
	curl_setopt($ch, CURLOPT_ENCODING, "gzip");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	$ret = curl_exec($ch);
	curl_close($ch);
	return $ret;
}
function get_url($url, $post = false, $cookie = false, $header = false)
{
	$ch = curl_init();
	if ($header) {
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	} else {
		curl_setopt($ch, CURLOPT_HEADER, 0);
	}
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/67.0.3396.62 Safari/537.36");
	if ($post) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
	}
	if ($cookie) {
		curl_setopt($ch, CURLOPT_COOKIE, $cookie);
	}
	$result = curl_exec($ch);
	curl_close($ch);
	return $result;
}
function get_url2($url, $post = false, $cookie = false, $header = false)
{
	$ch = curl_init();
	if ($header) {
		curl_setopt($ch, CURLOPT_HEADER, 1);
	} else {
		curl_setopt($ch, CURLOPT_HEADER, 0);
	}
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_USERAGENT, "application/json;charset=UTF-8 user-agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.25 Safari/537.36 Core/1.70.3741.400 QQBrowser/10.5.3863.400");
	if ($post) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
	}
	if ($cookie) {
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("content-type:application/json;charset=UTF-8"));
		curl_setopt($ch, CURLOPT_COOKIE, $cookie);
	}
	$result = curl_exec($ch);
	curl_close($ch);
	return $result;
}
function get_url3($url, $post = false, $cookie = false, $header = false)
{
	$ch = curl_init();
	if ($header) {
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
	} else {
		curl_setopt($ch, CURLOPT_HEADER, 0);
	}
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_USERAGENT, $header);
	if ($post) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
	}
	if ($cookie) {
		curl_setopt($ch, CURLOPT_HTTPHEADER, array("content-type:application/json;charset=UTF-8"));
		curl_setopt($ch, CURLOPT_COOKIE, $cookie);
	}
	$result = curl_exec($ch);
	curl_close($ch);
	return $result;
}
function wlog($uid, $type, $text, $money) {
    global $DB;
    global $clientip;
    $current_time = date('Y-m-d H:i:s');
    $sql = "UPDATE qingka_wangke_zhiya_records SET status=0 WHERE endtime < ? AND endtime IS NOT NULL";
    $DB->prepare_query($sql, [$current_time]);
    $sql = "SELECT money FROM qingka_wangke_user WHERE uid = ?";
    $params = [$uid];
    $user = $DB->prepare_getrow($sql, $params);
    $smoney = $user ? $user["money"] : 0; 
    $sql = "INSERT INTO qingka_wangke_log (uid, type, text, money, smoney, ip) VALUES (?, ?, ?, ?, ?, ?)";
    $params = [$uid, $type, $text, $money, $smoney, $clientip];
    $DB->prepare_query($sql, $params);
}

function tuisong($uid, $type, $title, $text) {
    global $DB;
    $type_to_setting = [
        'login' => 'login_notification',
        'work_order' => 'work_order_notification',
        'announcement' => 'announcement_notification',
        'balance' => 'balance_warning',
        'supply_balance' => 'supply_balance_warning',
        'supply_update' => 'supply_update_notification',
        'invite_register' => 'invite_register_notification',
        'password_change' => 'password_change_notification',
        'login_failed' => 'login_failed_notification',
        'daily_data' => 'daily_data_notification',
        'order_complete' => 'order_complete_notification',
        'order_failed' => 'order_failed_notification',
        'low_balance' => 'low_balance_warning',
        'recharge_success' => 'recharge_success_notification',
        'internship_order' => 'internship_order_notification',
        'case_order' => 'case_order_notification',
        'internship_status' => 'internship_status_notification',
        'case_status' => 'case_status_notification',
        'test' => 'test_notification'
    ];
    if (!isset($type_to_setting[$type])) {
        return '无效的推送类型';
    }
    $setting_key = $type_to_setting[$type];
    $sql = "SELECT tuisongtoken, user_settings FROM qingka_wangke_user WHERE uid = ?";
    $params = [$uid];
    $user = $DB->prepare_getrow($sql, $params);
    if (!$user) {
        return '用户不存在';
    }
    $token = trim($user['tuisongtoken']);
    if (empty($token)) {
        return '无推送token，无法推送';
    }
    if ($type !== 'test') {
        $settings_json = $user['user_settings'];
        $settings = json_decode($settings_json, true);
        if (!is_array($settings)) {
            return '用户设置解析失败';
        }
        if (empty($settings[$setting_key])) {
            return '用户未开启此推送功能，无需推送';
        }
    }
    $push_url = "https://push.showdoc.com.cn/server/api/push/{$token}?title=" . urlencode($title) . "&content=" . urlencode($text);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $push_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HEADER, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    // 记录推送历史
    $status = 'failed';
    $response_text = $response;
    
    if ($error) {
        $response_text = '网络错误: ' . $error;
    } else {
        $result = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $response_text = '返回数据不是有效JSON: ' . $response;
        } elseif (isset($result['error_code']) && $result['error_code'] == 0) {
            $status = 'success';
        } else {
            $err_msg = $result['error_message'] ?? '未知错误';
            $err_code = $result['error_code'] ?? '未知错误码';
            $response_text = "[{$err_code}] {$err_msg}";
        }
    }
    
    // 插入推送日志
    $log_sql = "INSERT INTO qingka_wangke_push_log (uid, type, title, content, status, response, addtime) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $log_params = [$uid, $type, $title, $text, $status, $response_text, date('Y-m-d H:i:s')];
    $DB->prepare_query($log_sql, $log_params);
    
    if ($error) {
        return '推送失败: 网络错误 - ' . $error;
    }
    $result = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return '推送失败: 返回数据不是有效JSON - ' . $response;
    }
    if (isset($result['error_code']) && $result['error_code'] == 0) {
        return '推送成功';
    } else {
        $err_msg = $result['error_message'] ?? '未知错误';
        $err_code = $result['error_code'] ?? '未知错误码';
        return "推送失败: [{$err_code}] {$err_msg}";
    }
}

include('ckjk.php');include('xdjk.php');
function get_cookie($url, $data)
{
    $ch = curl_init();curl_setopt($ch, CURLOPT_URL, $url);  
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);  curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; MSIE 5.01; Windows NT 5.0)');  curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
    //curl_setopt($curl, CURLOPT_AUTOREFERER, 1);    
    curl_setopt($ch, CURLOPT_POST, 1);             
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);    curl_setopt($ch, CURLOPT_TIMEOUT, 30);         curl_setopt($ch, CURLOPT_HEADER, 1);         
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  
    $output = curl_exec($ch); curl_close($ch);
  $cki =   (preg_match_all('|Set-Cookie: (.*);|U', $output));
     if($cki == 1 ){
         preg_match_all('|Set-Cookie: (.*);|U', $output, $arr); 
     }else{
         preg_match_all('|set-cookie: (.*);|U', $output, $arr);  
     }
    $cookies = implode(';', $arr[1]);
 return $cookies;
}
include('jdjk.php');include('bsjk.php');include('ztjk.php');include('msjk.php');include('xgjk.php');
function post($url, $data, $header = [])
{
      
    $ch = curl_init(); 
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30); curl_setopt($ch, CURLOPT_USERAGENT, isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/68.0.3440.106 Safari/537.36');
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}