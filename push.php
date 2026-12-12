<?php
/**
 * 使用方法：
 * 1. 每日数据推送：http://域名/push_cron.php?act=daily_push
 * 2. 余额预警推送：http://域名/push_cron.php?act=balance_warning
 * 3. 货源余额预警：http://域名/push_cron.php?act=supply_warning
 * 4. API余额预警：http://域名/push_cron.php?act=api_balance_warning
 */

include 'confing/common.php';
// 安全修复 2026-11-25：cron 入口鉴权，需携带正确 key 才能执行
$cronKeyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", ['cron_key_push']);
if (!$cronKeyRow || !isset($_GET['key']) || !hash_equals((string)$cronKeyRow['k'], (string)$_GET['key'])) {
    http_response_code(403);
    exit('forbidden');
}

// 获取操作类型
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;

// 记录执行日志
function logPushTask($task_name, $message) {
    global $DB;
    $sql = "INSERT INTO qingka_wangke_log (uid, type, content, money, addtime) VALUES (1, ?, ?, 0, NOW())";
    $DB->prepare_query($sql, ["推送任务-{$task_name}", $message]);
}

switch ($act) {
    case 'daily_push':
        // 每日数据推送任务
        echo "开始执行每日数据推送任务...\n";
        
        // 获取昨天的日期
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $start_time = $yesterday . ' 00:00:00';
        $end_time = $yesterday . ' 23:59:59';
        
        // 获取所有开启了每日数据通知的用户
        $sql = "SELECT uid, name, user, tuisongtoken, user_settings FROM qingka_wangke_user WHERE tuisongtoken IS NOT NULL AND tuisongtoken != '' AND user_settings IS NOT NULL AND user_settings != ''";
        $result = $DB->query($sql);
        $notification_count = 0;
        
        while ($row = $DB->fetch($result)) {
            $uid = $row['uid'];
            $user_name = $row['name'];
            
            // 解析用户设置
            $settings = json_decode($row['user_settings'], true);
            if (!$settings || !isset($settings['daily_data_notification']) || !$settings['daily_data_notification']) {
                continue;
            }
            
            // 统计昨天的订单数据
            $order_sql = "SELECT COUNT(*) as order_count, SUM(fees) as total_fees FROM qingka_wangke_order WHERE uid = ? AND addtime BETWEEN ? AND ?";
            $order_result = $DB->prepare_getrow($order_sql, [$uid, $start_time, $end_time]);
            $order_count = $order_result['order_count'] ?? 0;
            $total_fees = $order_result['total_fees'] ?? 0;
            
            // 统计昨天的余额消费数据
            $balance_sql = "SELECT SUM(ABS(money)) as total_consumed FROM qingka_wangke_log WHERE uid = ? AND money < 0 AND addtime BETWEEN ? AND ?";
            $balance_result = $DB->prepare_getrow($balance_sql, [$uid, $start_time, $end_time]);
            $total_consumed = $balance_result['total_consumed'] ?? 0;
            
            // 构建通知内容
            $title = "每日数据统计 - {$yesterday}";
            $content = "【{$user_name}】您好！\n\n";
            $content .= "昨日({$yesterday})数据统计：\n";
            $content .= "📊 订单数量：{$order_count} 单\n";
            $content .= "💰 订单消费：{$total_fees} 元\n";
            $content .= "💸 总余额消费：{$total_consumed} 元\n\n";
            $content .= "感谢您的使用！";
            
            // 发送通知
            tuisong($uid, "daily_data", $title, $content);
            
            // 记录日志
            wlog($uid, "每日数据通知", "定时任务发送昨日数据统计通知", 0);
            $notification_count++;
        }
        
        echo "每日数据推送任务执行完成！共发送 {$notification_count} 条通知\n";
        logPushTask("每日数据推送", "成功发送 {$notification_count} 条每日数据通知");
        break;
        
    case 'balance_warning':
        // 用户余额预警推送任务
        echo "开始执行用户余额预警推送任务...\n";
        
        $warning_threshold = 10; // 余额低于10元时预警
        $sql = "SELECT uid, name, money, tuisongtoken, user_settings FROM qingka_wangke_user WHERE money < ? AND tuisongtoken IS NOT NULL AND tuisongtoken != ''";
        $result = $DB->prepare_query($sql, [$warning_threshold]);
        $warning_count = 0;
        
        while ($row = $DB->fetch($result)) {
            $uid = $row['uid'];
            $user_name = $row['name'];
            $balance = $row['money'];
            
            // 检查用户是否开启了余额预警
            $settings = json_decode($row['user_settings'], true);
            if (!$settings || !isset($settings['low_balance_warning']) || !$settings['low_balance_warning']) {
                continue;
            }
            
            // 检查是否已经推送过预警（避免重复推送）
            $check_sql = "SELECT id FROM qingka_wangke_push_log WHERE uid = ? AND type = 'low_balance' AND addtime > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
            $check_result = $DB->prepare_getrow($check_sql, [$uid]);
            
            if (!$check_result) {
                $title = "余额不足预警";
                $content = "【{$user_name}】您好！\n\n";
                $content .= "您的账户余额不足，当前余额：{$balance} 元\n";
                $content .= "建议及时充值，以免影响正常使用。\n\n";
                $content .= "预警时间：" . date('Y-m-d H:i:s');
                
                tuisong($uid, "low_balance", $title, $content);
                $warning_count++;
            }
        }
        
        echo "用户余额预警推送完成，共发送 {$warning_count} 条预警通知\n";
        logPushTask("用户余额预警", "成功发送 {$warning_count} 条余额预警通知");
        break;
        
    case 'supply_warning':
        // 货源余额预警推送任务（仅站长）
        echo "开始执行货源余额预警推送任务...\n";
        
        $warning_threshold = 50; // 货源余额低于50元时预警
        $sql = "SELECT hid, name, money FROM qingka_wangke_huoyuan WHERE money < ?";
        $result = $DB->prepare_query($sql, [$warning_threshold]);
        $warning_count = 0;
        
        while ($row = $DB->fetch($result)) {
            $hid = $row['hid'];
            $supply_name = $row['name'];
            $balance = $row['money'];
            
            // 获取站长设置
            $admin_sql = "SELECT uid, tuisongtoken, user_settings FROM qingka_wangke_user WHERE uid = 1";
            $admin_result = $DB->prepare_getrow($admin_sql, []);
            
            if ($admin_result) {
                $settings = json_decode($admin_result['user_settings'], true);
                if ($settings && isset($settings['supply_balance_warning']) && $settings['supply_balance_warning']) {
                    // 检查是否已经推送过预警
                    $check_sql = "SELECT id FROM qingka_wangke_push_log WHERE uid = 1 AND type = 'supply_balance' AND content LIKE ? AND addtime > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
                    $check_result = $DB->prepare_getrow($check_sql, ["%货源【{$supply_name}】余额不足%"]);
                    
                    if (!$check_result) {
                        $title = "货源余额不足预警";
                        $content = "站长您好！\n\n";
                        $content .= "货源【{$supply_name}】余额不足，当前余额：{$balance} 元\n";
                        $content .= "建议及时充值，以免影响订单处理。\n\n";
                        $content .= "预警时间：" . date('Y-m-d H:i:s');
                        
                        tuisong(1, "supply_balance", $title, $content);
                        $warning_count++;
                    }
                }
            }
        }
        
        echo "货源余额预警推送完成，共发送 {$warning_count} 条预警通知\n";
        logPushTask("货源余额预警", "成功发送 {$warning_count} 条货源余额预警通知");
        break;
        
    case 'api_balance_warning':
        // API余额预警推送任务
        echo "开始执行API余额预警推送任务...\n";
        
        $warning_threshold = 20; // API余额低于20元时预警
        $sql = "SELECT uid, name, money, tuisongtoken, user_settings FROM qingka_wangke_user WHERE money < ? AND tuisongtoken IS NOT NULL AND tuisongtoken != ''";
        $result = $DB->prepare_query($sql, [$warning_threshold]);
        $warning_count = 0;
        
        while ($row = $DB->fetch($result)) {
            $uid = $row['uid'];
            $user_name = $row['name'];
            $balance = $row['money'];
            
            // 检查用户是否开启了API余额预警
            $settings = json_decode($row['user_settings'], true);
            if (!$settings || !isset($settings['balance_warning']) || !$settings['balance_warning']) {
                continue;
            }
            
            // 检查是否已经推送过预警（避免重复推送）
            $check_sql = "SELECT id FROM qingka_wangke_push_log WHERE uid = ? AND type = 'balance' AND addtime > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
            $check_result = $DB->prepare_getrow($check_sql, [$uid]);
            
            if (!$check_result) {
                $title = "API余额不足预警";
                $content = "【{$user_name}】您好！\n\n";
                $content .= "您的API余额不足，当前余额：{$balance} 元\n";
                $content .= "建议及时充值，以免影响API调用。\n\n";
                $content .= "预警时间：" . date('Y-m-d H:i:s');
                
                tuisong($uid, "balance", $title, $content);
                $warning_count++;
            }
        }
        
        echo "API余额预警推送完成，共发送 {$warning_count} 条预警通知\n";
        logPushTask("API余额预警", "成功发送 {$warning_count} 条API余额预警通知");
        break;
        
    case 'test':
        // 测试推送功能
        echo "开始执行推送功能测试...\n";
        
        // 获取管理员信息
        $admin_sql = "SELECT uid, name, tuisongtoken FROM qingka_wangke_user WHERE uid = 1";
        $admin_result = $DB->prepare_getrow($admin_sql, []);
        
        if ($admin_result && !empty($admin_result['tuisongtoken'])) {
            $title = "推送功能测试";
            $content = "【{$admin_result['name']}】您好！\n\n";
            $content .= "这是一条推送功能测试消息。\n";
            $content .= "如果您收到此消息，说明推送功能正常工作。\n\n";
            $content .= "测试时间：" . date('Y-m-d H:i:s');
            
            tuisong(1, "test", $title, $content);
            echo "推送功能测试完成！已向管理员发送测试消息\n";
            logPushTask("推送测试", "成功发送推送功能测试消息");
        } else {
            echo "推送功能测试失败！管理员未设置推送Token\n";
            logPushTask("推送测试", "测试失败：管理员未设置推送Token");
        }
        break;
        
    default:
        echo "推送计划任务处理文件\n";
        echo "可用的操作类型：\n";
        echo "1. daily_push - 每日数据推送\n";
        echo "2. balance_warning - 用户余额预警\n";
        echo "3. supply_warning - 货源余额预警\n";
        echo "4. api_balance_warning - API余额预警\n";
        echo "5. test - 推送功能测试\n";
        echo "\n使用方法：http://域名/push_cron.php?act=操作类型\n";
        break;
}

echo "\n推送任务执行完成！\n";
?>
