<?php
$act = isset($_GET["act"]) ? daddslashes($_GET["act"]) : null;
@header("Content-Type: application/json; charset=UTF-8");
if ($islogin != 1) {
    exit(json_encode(['code' => -1, 'msg' => '登录过期请重新登录', 'redirect' => '/index/login']));
}
?>