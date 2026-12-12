<?php
include 'confing/common.php';
// 安全修复 2026-11-25：cron 入口鉴权，需携带正确 key 才能执行
$cronKeyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", ['cron_key_daily']);
if (!$cronKeyRow || !isset($_GET['key']) || !hash_equals((string)$cronKeyRow['k'], (string)$_GET['key'])) {
    http_response_code(403);
    exit('forbidden');
}
// 获取昨天的日期
$yesterday = date('Y-m-d', strtotime('-1 day'));
$start_time = $yesterday . ' 00:00:00';
$end_time = $yesterday . ' 23:59:59';
// 获取所有开启了每日数据通知的用户
$sql = "SELECT uid, name, user FROM qingka_wangke_user WHERE user_settings IS NOT NULL AND user_settings != ''";
$result = $DB->query($sql);
while ($row = $DB->fetch($result)) {
    $uid = $row['uid'];
    $user_name = $row['name'];
    // 解析用户设置
    $settings_sql = "SELECT user_settings FROM qingka_wangke_user WHERE uid = ?";
    $settings_result = $DB->prepare_getrow($settings_sql, [$uid]);
    if (!$settings_result || empty($settings_result['user_settings'])) {
        continue;
    }
    $settings = json_decode($settings_result['user_settings'], true);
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
    $content .= "感谢您的使用！";
    // 发送通知
    tuisong($uid, "daily_data", $title, $content);
    // 记录日志
    wlog($uid, "每日数据通知", "发送昨日数据统计通知", 0);
}
echo "每日数据通知发送完成！\n";