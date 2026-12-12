<?php
include('../confing/common.php');
$redis = new Redis();

try {
    $redis->connect("127.0.0.1", "6379", 1);
    echo date('Y-m-d H:i:s') . " - Redis连接成功\n";
} catch (Exception $e) {
    echo date('Y-m-d H:i:s') . " - Redis连接失败: " . $e->getMessage() . "\n";
    exit;
}

$totalPushed = 0;

try {
    $redis->select(6);
    if ($redis->llen('oidblpt') == 0) {
        $count = 0;
        $orders = $DB->query("SELECT oid, addtime FROM qingka_wangke_order 
                             WHERE dockstatus=1 
                             AND status NOT IN ('已完成', '平时分', '已暂停', '待考试', '平时分中', '待处理', '上号中', '已提交', '补刷中', '等待下周', '进行中')
                             AND addtime > DATE_SUB(NOW(), INTERVAL 30 DAY)
                             ORDER BY oid ASC");
        
        foreach ($orders as $order) {
            $redis->lPush("oidblpt", $order['oid']);
            $count++;
        }
        echo "oidblpt队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "oidblpt队列异常: " . $e->getMessage() . "\n";
}

try {
    $redis->select(9);
    if ($redis->llen('oidjxz') == 0) {
        $count = 0;
        $orders = $DB->query("SELECT oid FROM qingka_wangke_order 
                             WHERE dockstatus=1 AND status='进行中' 
                             ORDER BY oid ASC");
        foreach ($orders as $order) {
            $redis->lPush("oidjxz", $order['oid']);
            $count++;
        }
        echo "oidjxz队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "oidjxz队列异常: " . $e->getMessage() . "\n";
}

try {
    $redis->select(8);
    if ($redis->llen('oidsjxz') == 0) {
        $count = 0;
        $orders = $DB->query("SELECT oid FROM qingka_wangke_order 
                             WHERE dockstatus!=4 
                             ORDER BY oid DESC LIMIT 60");
        foreach ($orders as $order) {
            $redis->lPush("oidsjxz", $order['oid']);
            $count++;
        }
        echo "oidsjxz队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "oidsjxz队列异常: " . $e->getMessage() . "\n";
}

try {
    $redis->select(7);
    if ($redis->llen('oidsydcl') == 0) {
        $count = 0;
        $orders = $DB->query("SELECT oid FROM qingka_wangke_order 
                             WHERE dockstatus=1 
                             AND status IN ('待处理', '上号中', '待上号', '已提取', '已提交', '登录中', '考试中', '补刷中')
                             ORDER BY oid ASC");
        foreach ($orders as $order) {
            $redis->lPush("oidsydcl", $order['oid']);
            $count++;
        }
        echo "oidsydcl队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "oidsydcl队列异常: " . $e->getMessage() . "\n";
}

try {
    $redis->select(10);
    if ($redis->llen('oidstdks') == 0) {
        $count = 0;
        $orders = $DB->query("SELECT oid FROM qingka_wangke_order 
                             WHERE status IN ('待考试', '平时分', '等待下周', '平时分中', '已暂停')
                             ORDER BY oid ASC");
        foreach ($orders as $order) {
            $redis->lPush("oidstdks", $order['oid']);
            $count++;
        }
        echo "oidstdks队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "oidstdks队列异常: " . $e->getMessage() . "\n";
}

try {
    $redis->select(10);
    if ($redis->llen('addoid') == 0) {
        $redis->del('addoid');
        $count = 0;
        
        $DB->query("UPDATE qingka_wangke_order SET dockstatus = 5 WHERE dockstatus = 0");
        
        $orders = $DB->query("SELECT oid FROM qingka_wangke_order 
                             WHERE dockstatus = 5 
                             ORDER BY oid DESC");
        foreach ($orders as $order) {
            $redis->lPush("addoid", $order['oid']);
            $count++;
        }
        echo "addoid队列入队: {$count}条\n";
        $totalPushed += $count;
    }
} catch (Exception $e) {
    echo "addoid队列异常: " . $e->getMessage() . "\n";
}

$redis->close();
echo "本次总入队订单: {$totalPushed}条\n";
echo "========================================\n";
?>