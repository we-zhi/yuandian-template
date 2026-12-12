<?php
//.本插件由 奇策云 提供，在此感谢！！
// 批量查单并为未完成/未取消的订单匹配远程ID，更新到订单表的 yid 字段
// 同时新增并使用 yid_updated 标记字段避免重复更新，提高性能
//更新数据库语句UPDATE qingka_wangke_order SET yid = ?, yid_updated = 1 WHERE oid = ?
require_once __DIR__ . '/confing/common.php';

header('Content-Type: text/plain; charset=utf-8');
// 安全修复 2026-11-25：cron 入口鉴权，需携带正确 key 才能执行
$cronKeyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", ['cron_key_upyid']);
if (!$cronKeyRow || !isset($_GET['key']) || !hash_equals((string)$cronKeyRow['k'], (string)$_GET['key'])) {
    http_response_code(403);
    exit('forbidden');
}

// 辅助：确保 URL 带协议
function ensure_http_scheme($url) {
    $url = trim($url);
    if ($url === '') return $url;
    if (stripos($url, 'http://') === 0 || stripos($url, 'https://') === 0) {
        return $url;
    }
    return 'http://' . $url;
}

// 1) 确保订单表存在 yid_updated 标记字段
$hasFlag = $DB->prepare_count(
    "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?",
    [$dbname, 'qingka_wangke_order', 'yid_updated']
);
if ((int)$hasFlag === 0) {
    // 添加字段，默认 0（未更新）
    $DB->query("ALTER TABLE qingka_wangke_order ADD COLUMN yid_updated TINYINT(1) NOT NULL DEFAULT '0' COMMENT '已更新yid标记'");
}

// 2) 查询未完成/未取消且未更新过的订单
$pendingStmt = $DB->prepare_query(
    "SELECT oid, hid, user, kcname, addtime FROM qingka_wangke_order WHERE status <> '已完成' AND status <> '已取消' AND yid_updated = 0",
    []
);

if ($pendingStmt === false) {
    echo "执行状态：失败\n原因：查询订单失败";
    exit;
}

$result = $pendingStmt->get_result();

$successCount = 0;
$failCount = 0;
$successOids = [];
$failOids = [];

while ($order = $result->fetch_assoc()) {
    $oid = (int)$order['oid'];
    $hid = (int)$order['hid'];
    $username = (string)$order['user'];
    $kcname = (string)$order['kcname'];
    $orderDay = substr((string)$order['addtime'], 0, 10); // 取日期部分 YYYY-MM-DD

    // 获取货源信息
    $source = $DB->prepare_getrow(
        "SELECT url, user, pass FROM qingka_wangke_huoyuan WHERE hid = ? LIMIT 1",
        [$hid]
    );

    if (!$source || empty($source['url'])) {
        $failCount++;
        $failOids[] = $oid;
        continue;
    }

    $baseUrl = ensure_http_scheme($source['url']);
    $apiUrl = rtrim($baseUrl, '/') . '/api.php?act=chadan';

    // 仅按需求传 username 参数
    $postData = [
        'username' => $username,
    ];

    // 发起请求（get_url 来自 Checkorder/configuration.php，已由 common.php 引入）
    $response = get_url($apiUrl, $postData);
    $json = json_decode($response, true);

    if (!is_array($json) || !isset($json['code']) || (int)$json['code'] !== 1 || !isset($json['data']) || !is_array($json['data'])) {
        $failCount++;
        $failOids[] = $oid;
        continue;
    }

    $matched = false;
    foreach ($json['data'] as $item) {
        $itemKcname = isset($item['kcname']) ? (string)$item['kcname'] : '';
        $itemAddtime = isset($item['addtime']) ? (string)$item['addtime'] : '';
        $itemDay = substr($itemAddtime, 0, 10);

        if ($itemKcname === $kcname && $itemDay !== '' && $orderDay !== '' && $itemDay === $orderDay) {
            $yid = isset($item['id']) ? (string)$item['id'] : '';
            if ($yid !== '') {
                // 更新订单 yid + 标记
                $updateStmt = $DB->prepare_query(
                    "UPDATE qingka_wangke_order SET yid = ?, yid_updated = 1 WHERE oid = ?",
                    [$yid, $oid]
                );

                if ($updateStmt !== false) {
                    $successCount++;
                    $successOids[] = $oid;
                    $matched = true;
                    break;
                }
            }
        }
    }

    if (!$matched) {
        $failCount++;
        $failOids[] = $oid;
    }
}

// 3) 文本输出统计
echo "执行状态：成功\n";
echo "成功处理订单数：{$successCount}\n";
echo "失败订单数：{$failCount}\n";
echo "成功OID：" . (empty($successOids) ? '无' : implode(',', $successOids)) . "\n";
echo "失败OID：" . (empty($failOids) ? '无' : implode(',', $failOids)) . "\n";

?>