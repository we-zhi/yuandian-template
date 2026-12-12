<?php
$configPath = __DIR__ . '/confing/db.php';

if (!file_exists($configPath)) {
    header('Location: /install/');
    exit;
}

require_once __DIR__ . '/confing/common.php';

$welcomeEnabled = isset($conf['welcome_enabled']) ? (string)$conf['welcome_enabled'] : '0';
if ($welcomeEnabled === '1') {
    header('Location: /welcome/');
    exit;
}

header('Location: /index/index');
exit;