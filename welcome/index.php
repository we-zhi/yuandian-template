<?php
require_once __DIR__ . '/../confing/common.php';

@header('Content-Type: text/html; charset=UTF-8');

$enabled = isset($conf['welcome_enabled']) ? (string)$conf['welcome_enabled'] : '0';
if ($enabled !== '1') {
    header('Location: /index/index');
    exit;
}

$enterUrl = isset($conf['welcome_enter_url']) && $conf['welcome_enter_url'] !== '' ? (string)$conf['welcome_enter_url'] : '/index/index';
// 查询入口固定使用当前站点域名下的查单页。
$orderUrl = '/get/';
$siteName = isset($conf['sitename']) ? (string)$conf['sitename'] : '欢迎使用';

$active = isset($conf['welcome_active_template']) ? basename((string)$conf['welcome_active_template']) : '';

$tplDir = __DIR__ . '/templates';
$templatePath = '';
if ($active !== '') {
    $candidate = realpath($tplDir . DIRECTORY_SEPARATOR . $active);
    $tplReal = realpath($tplDir);
    if ($candidate && $tplReal && strpos($candidate, $tplReal) === 0 && is_file($candidate)) {
        $templatePath = $candidate;
    }
}

if ($templatePath === '') {
    header('Location: /index/index');
    exit;
}

$html = @file_get_contents($templatePath);
if ($html === false || $html === '') {
    header('Location: /index/index');
    exit;
}

$repl = [
    '{{ENTER_URL}}' => htmlspecialchars($enterUrl, ENT_QUOTES),
    '{{ORDER_URL}}' => htmlspecialchars($orderUrl, ENT_QUOTES),
    '{{SITE_NAME}}' => htmlspecialchars($siteName, ENT_QUOTES),
];

echo strtr($html, $repl);
