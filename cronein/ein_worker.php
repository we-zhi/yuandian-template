<?php
/**
 * 订单处理工作进程 - 常驻进程
 */
include('../confing/common.php');
$redis = new Redis();

ini_set('memory_limit', '256M');
set_time_limit(0);
ignore_user_abort(true);

try {
    $redis->connect("127.0.0.1", "6379", 1);
    echo date('Y-m-d H:i:s') . " - 订单处理进程启动成功\n";
} catch (Exception $e) {
    die("Redis连接失败: " . $e->getMessage() . "\n");
}

$queueConfigs = [
    ['name' => 'plztoid', 'db' => 0],
    ['name' => 'oidsydcl', 'db' => 7],
    ['name' => 'oidjxz', 'db' => 9],
    ['name' => 'oidblpt', 'db' => 6],
    ['name' => 'oidstdks', 'db' => 10],
    ['name' => 'oidsjxz', 'db' => 8]
];

$processedCount = 0;
$lastLogTime = time();

while (true) {
    $foundOrder = false;
    
    foreach ($queueConfigs as $config) {
        $queueName = $config['name'];
        $redis->select($config['db']);
        
        $batchSize = 20;
        $oids = [];
        
        for ($i = 0; $i < $batchSize; $i++) {
            $oid = $redis->lpop($queueName);
            if (!$oid) break;
            $oids[] = $oid;
            $foundOrder = true;
        }
        
        if (empty($oids)) continue;
        
        echo "处理队列 {$queueName} 的 " . count($oids) . " 个订单\n";
        
        foreach ($oids as $oid) {
            try {
                $result = processCx($oid);
                $updateSuccess = false;
                
                if (is_array($result) && !empty($result)) {
                    foreach ($result as $item) {
                        if ($item['code'] == 1 && isset($item['kcname'])) {
                            $updateData = [
                                'name' => $DB->escape($item['name'] ?? ''),
                                'yid' => $DB->escape($item['yid'] ?? ''),
                                'status' => $DB->escape($item['status_text'] ?? ''),
                                'courseStartTime' => $DB->escape($item['kcks'] ?? ''),
                                'courseEndTime' => $DB->escape($item['kcjs'] ?? ''),
                                'examStartTime' => $DB->escape($item['ksks'] ?? ''),
                                'examEndTime' => $DB->escape($item['ksjs'] ?? ''),
                                'process' => $DB->escape($item['process'] ?? ''),
                                'remarks' => $DB->escape($item['remarks'] ?? '')
                            ];
                            
                            $where = sprintf(
                                "user='%s' AND kcname='%s' AND oid='%s'",
                                $DB->escape($item['user'] ?? ''),
                                $DB->escape($item['kcname'] ?? ''),
                                $DB->escape($oid)
                            );
                            
                            $setClause = [];
                            foreach ($updateData as $key => $value) {
                                $setClause[] = "`{$key}`='{$value}'";
                            }
                            
                            $sql = "UPDATE qingka_wangke_order SET " . implode(', ', $setClause) . " WHERE {$where}";
                            $updateSuccess = $DB->query($sql);
                            
                            if ($updateSuccess) break;
                        }
                    }
                }
                
                if ($updateSuccess) {
                    $processedCount++;
                    if ($processedCount % 100 == 0) {
                        echo "已处理订单数: {$processedCount}\n";
                    }
                } else {
                    $DB->query("UPDATE qingka_wangke_order SET `process`='获取失败' WHERE `oid`='{$DB->escape($oid)}'");
                }
                
                usleep(100000);
                
            } catch (Exception $e) {
                echo "订单 {$oid} 处理异常: " . $e->getMessage() . "\n";
            }
        }
        
        usleep(500000);
    }
    
    if (time() - $lastLogTime > 300) {
        echo date('Y-m-d H:i:s') . " - 进程运行中，已处理订单: {$processedCount}\n";
        $lastLogTime = time();
    }
    
    if (!$foundOrder) {
        sleep(mt_rand(3, 5));
    }
}
?>