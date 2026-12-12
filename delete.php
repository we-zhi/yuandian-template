<?php
include('./confing/common.php');
// 安全修复 2026-11-25：cron 入口鉴权，需携带正确 key 才能执行
$cronKeyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", ['cron_key_delete']);
if (!$cronKeyRow || !isset($_GET['key']) || !hash_equals((string)$cronKeyRow['k'], (string)$_GET['key'])) {
    http_response_code(403);
    exit('forbidden');
}

// ==============================
// 从数据库读取配置
// ==============================
$autoBanEnabled    = ($conf['auto_ban_enabled'] ?? 1) == 1;   // 自动封禁功能开关
$autoDeleteEnabled = ($conf['auto_delete_enabled'] ?? 1) == 1;   // 自动删除功能开关
$autoUnbanEnabled  = ($conf['auto_unban_enabled'] ?? 0) == 1;   // 自动解封功能开关

// 获取时间限制配置
$startHour = intval($conf['auto_start_hour'] ?? 0);
$endHour = intval($conf['auto_end_hour'] ?? 5);
$executeInterval = intval($conf['auto_execute_interval'] ?? 180); // 默认3分钟

// ==============================
// 时间限制：根据配置的时间段执行
// ==============================
$nowHour = intval(date('H')); 
if ($nowHour < $startHour || $nowHour > $endHour) {
    echo "当前不在指定时间内（{$startHour}:00-{$endHour}:59），已跳过\r\n";
    exit;
}

// ==============================
// 锁定限制：根据配置的间隔时间执行
// ==============================
$lockFile = __DIR__ . '/cron.lock';
if (file_exists($lockFile)) {
    $lastExecution = intval(file_get_contents($lockFile));
    if ((time() - $lastExecution) < ($executeInterval * 60)) { // 转换为秒
        echo "{$executeInterval}分钟之内只能执行1次\r\n";
        exit;
    }
}
file_put_contents($lockFile, time());

// 设置默认时区为亚洲上海时间，确保所有时间计算正确
date_default_timezone_set('Asia/Shanghai');

// 获取当前时间戳（以上海时间为准）
$currentTime = time();

// 获取规则配置
$banHours = intval($conf['ban_hours'] ?? 24);
$deleteHours = intval($conf['delete_hours'] ?? 72);
$balanceThreshold = floatval($conf['balance_threshold'] ?? 1);

// 初始化封禁、删除和解封计数器
$bannedCount   = 0;
$deletedCount  = 0;
$unbannedCount = 0;

/*
 * ====================================================
 * 自动封禁阶段（可配置时间规则）
 * ====================================================
 * 针对所有非管理员且状态正常（active = '1'）的用户，
 * 分为两种初始状态：
 *   1. 下级代理用户：开户时总充值（zcz） = '1' 且余额（money）原本为 '1'
 *   2. 邀请码注册用户：开户时总充值（zcz） = '0' 且余额（money）原本为 '0'
 * 考虑到可能存在消费情况，当余额小于等于配置阈值时，依然视为初始状态。
 * 如果注册时间超过配置的小时数仍保持初始状态，则自动封禁（更新 active 为 '0'）。
 * 日志仅记录给该用户的上级（uuid），管理员可以查看所有日志。
 */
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
                // 封禁：更新 active 为 '0'
                $DB->query("UPDATE qingka_wangke_user SET active = '0' WHERE uid = '{$uid}'");
                $bannedCount++;
                // 根据总充值状态判断用户类型（下级代理用户 zcz=1，邀请码注册用户 zcz=0）
                $typeStr = (floatval($user['zcz']) == 1) ? "下级代理" : "邀请码注册";
                $logType = "自动封禁";
                $logText = "封禁{$typeStr}用户：UID：{$uid}，原因：开户后{$banHours}小时内未充值或消费导致余额低于阈值";
                $logIP   = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'CLI';
                // 如果用户上级（uuid）存在，则记录日志给上级，使用上级当前余额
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

/*
 * ====================================================
 * 自动删除阶段（可配置时间规则）
 * ====================================================
 * 针对所有非管理员且已被封禁（active = '0'）的用户，
 * 并且仍处于初始状态：
 *   1. 下级代理用户：总充值（zcz） = '1' 且余额（money）原本为 '1'
 *   2. 邀请码注册用户：总充值（zcz） = '0' 且余额（money）原本为 '0'
 * 同样考虑到消费情况，当余额小于等于配置阈值时，依然视为初始状态。
 * 如果注册时间超过配置的小时数，则自动删除该用户。
 * 日志仅记录给该用户的上级（uuid）。
 */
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
                $logIP   = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'CLI';
                // 如果用户上级（uuid）存在，则记录日志给上级，使用上级当前余额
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

/*
 * ====================================================
 * 自动解封阶段（可配置开关）
 * ====================================================
 * 针对所有非管理员且已被封禁（active = '0'）的用户，
 * 如果他们的实时余额（money）和总充值（zcz）均大于配置阈值，
 * 则认为用户已经完成充值，可以自动解封（更新 active 为 '1'）。
 * 日志仅记录给该用户的上级（uuid）。
 */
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
                $logIP   = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'CLI';
                // 如果用户上级（uuid）存在，则记录日志给上级，使用上级当前余额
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

// 输出本次计划任务执行结果
echo "计划任务执行完毕，共封禁用户：{$bannedCount} 个，删除用户：{$deletedCount} 个";
if ($autoUnbanEnabled) {
    echo "，自动解封用户：{$unbannedCount} 个";
}
echo "。\r\n";
?>
