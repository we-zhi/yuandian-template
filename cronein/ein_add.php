<?php
/**
 * 新增订单处理进程 - 常驻进程
 */
include('../confing/common.php');
$redis = new Redis();

ini_set('memory_limit', '128M');
set_time_limit(0);
ignore_user_abort(true);

try {
    $redis->connect("127.0.0.1", "6379", 1);
    $redis->select(10);
    echo date('Y-m-d H:i:s') . " - 新增订单处理进程启动成功\n";
} catch (Exception $e) {
    die("Redis连接失败: " . $e->getMessage() . "\n");
}

$processedCount = 0;
$lastLogTime = time();

while (true) {
    $oid = $redis->lpop('addoid');
    
    if ($oid === false) {
        sleep(2);
        continue;
    }
    
    try {
        $order = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order WHERE `oid`=?", [$oid]);
        
        if (!$order) {
            echo "订单 {$oid} 不存在，跳过\n";
            continue;
        }
        
        if ($order['dockstatus'] != 5) {
            echo "订单 {$oid} 状态错误(dockstatus={$order['dockstatus']})，跳过\n";
            continue;
        }
        
        $errorMsg = null;
        if (empty($order['user']) || $order['user'] == "1") {
            $errorMsg = "请检查账号";
        } elseif (empty($order['school'])) {
            $errorMsg = "请检查学校名字";
        } elseif ($order['kcname'] == "账号密码错误") {
            $errorMsg = "请检查账号密码";
        }
        
        if ($errorMsg) {
            $DB->prepare_query(
                "UPDATE qingka_wangke_order SET `status`=?, `dockstatus`=2 WHERE oid=?",
                [$errorMsg, $order['oid']]
            );
            echo "订单 {$oid} 验证失败: {$errorMsg}\n";
            continue;
        }
        
        $result = addWk($order['oid']);
        
        if ($result['code'] == '1') {
            $DB->prepare_query(
                "UPDATE qingka_wangke_order SET `status`='上号中', `dockstatus`=1, `yid`=? WHERE oid=?",
                [$result['yid'], $order['oid']]
            );
            $processedCount++;
            echo "订单 {$oid} 处理成功\n";
        } else {
            $DB->prepare_query(
                "UPDATE qingka_wangke_order SET `dockstatus`=2 WHERE oid=?",
                [$order['oid']]
            );
            echo "订单 {$oid} 处理失败: {$result['msg']}\n";
        }
        
        if ($processedCount % 10 == 0) {
            echo "已处理新增订单数: {$processedCount}\n";
        }
        
        sleep(1);
        
    } catch (Exception $e) {
        echo "订单 {$oid} 处理异常: " . $e->getMessage() . "\n";
    }
    
    if (time() - $lastLogTime > 600) {
        echo date('Y-m-d H:i:s') . " - 新增订单处理进程运行中，已处理: {$processedCount}\n";
        $lastLogTime = time();
    }
}
?>