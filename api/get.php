<?php
/**
 * 对接接口入口：/api/get.php?act=xxx
 * ------------------------------------------------------------
 * 为「平台对接」文档页提供对外接口，协议与根目录 api.php 的 29 系一致，
 * 便于上下游系统按 /api/get.php?act=add 的地址直接对接。
 *
 * act 说明：
 *   add     下单（必填 uid/key/platform/school/user/pass/kcid/kcname）
 *   get     查课（必填 uid/key/platform/school/user/pass）
 *   chadan  查单（uid/key/user）
 *   jindu   查询进度（uid/key/user）
 *   bs      课程补刷（uid/key/oid）
 *
 * 说明：鉴权、计费、下单逻辑全部复用根目录 api.php，避免出现两套计费口径。
 *      通过“转发到 ../api.php”实现，本文件只做参数归一化。
 */

// ---- 统一输入：兼容 JSON body / form-data / GET ----
$rawInput = file_get_contents('php://input');
$jsonBody = json_decode($rawInput, true);
if (!is_array($jsonBody)) {
    $jsonBody = array();
}

$act = isset($_GET['act']) ? trim((string)$_GET['act']) : '';
if ($act === '' && isset($jsonBody['act'])) {
    $act = trim((string)$jsonBody['act']);
}

// 允许的 act
$allowed = array('add', 'get', 'chadan', 'jindu', 'bs', 'zt', 'ms', 'xgmm', 'budan', 'getclass', 'getmoney', 'addweek', 'chadan2', 'plchadan');
if (!in_array($act, $allowed, true)) {
    @header('Content-Type: application/json; charset=UTF-8');
    exit(json_encode(array('code' => -1, 'msg' => '未知接口 act：' . $act), JSON_UNESCAPED_UNICODE));
}

// ---- 参数归一化：把 JSON/GET 参数注入 $_POST，供 api.php 读取 ----
$params = array_merge($_GET, $jsonBody);
unset($params['act']);
foreach ($params as $k => $v) {
    if (is_array($v) || is_object($v)) {
        continue;
    }
    if (!isset($_POST[$k])) {
        $_POST[$k] = $v;
    }
}

// api.php 依据 $_GET['act'] 分发
$_GET['act'] = $act;

// ---- 转发执行 ----
$apiFile = dirname(__DIR__) . '/api.php';
if (!is_file($apiFile)) {
    @header('Content-Type: application/json; charset=UTF-8');
    exit(json_encode(array('code' => -1, 'msg' => '接口核心文件 api.php 不存在'), JSON_UNESCAPED_UNICODE));
}

// 保证 api.php 以被包含的方式运行（其内部用 exit 结束，不影响输出）
require $apiFile;
