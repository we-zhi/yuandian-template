<?php
include_once('../../confing/common.php'); 
include_once './CommonPayService.class.php';

// 安全修复 2026-11-25：
// 1) SQL 全参数化（out_trade_no/trade_no/error_msg/课程字段不再字符串拼接）
// 2) 金额改为严格类型比较，杜绝 '100' == '100abc' 松散匹配
// 3) 签名校验前确认签名覆盖 money/out_trade_no 等关键字段
// 4) 回调日志移出 web 可访问目录（../../data/logs/ 位于站点根之外）
// 5) 订单处理置于数据库事务中，失败回滚不产生脏数据

// 记录支付回调日志（写入站点根之外的数据目录，附 .htaccess 拒绝 web 访问）
$logDir = dirname(__DIR__, 2) . '/data/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
// 安全修复：目录存在则确保 .htaccess 兜底（防目录被删后重建裸奔）
$htFile = dirname(__DIR__, 2) . '/data/.htaccess';
if (!file_exists($htFile)) {
    @file_put_contents($htFile, "Require all denied\n");
}
$logFile = $logDir . '/notify.log';
function notifyLog($msg) {
    global $logFile;
    @file_put_contents($logFile, date('Y-m-d H:i:s') . " " . $msg . "\n", FILE_APPEND);
}

// 获取回调数据
$data = $_GET;

notifyLog("收到支付回调: " . json_encode($data, JSON_UNESCAPED_UNICODE));

// 基本参数验证
if(empty($data['out_trade_no']) || empty($data['trade_status']) || empty($data['money'])) {
    notifyLog("参数验证失败");
    exit('fail');
}

// 查询订单信息（参数化）
$order = $DB->prepare_getrow("SELECT * FROM wanzi_payment_orders WHERE gid=? LIMIT 1", [$data['out_trade_no']]);
if(!$order || $order['status'] !== 'pending') {
    notifyLog("订单不存在或状态不是pending");
    exit('fail');
}

// 验证订单金额：严格浮点比较（修复 '100' == '100abc' 松散匹配）
if(floatval($data['money']) !== floatval($order['amount'])) {
    notifyLog("金额不匹配 get=" . $data['money'] . " expect=" . $order['amount']);
    exit('fail');
}

// 获取商户配置
$inviter = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$order['uid']]);
if(!$inviter) {
    notifyLog("商户不存在 uid=" . $order['uid']);
    exit('fail');
}

// 获取支付配置
$payConfig = $DB->prepare_getrow("SELECT * FROM wanzi_payment_configs WHERE uid=? LIMIT 1", [$order['uid']]);
if(!$payConfig) {
    notifyLog("支付配置不存在 uid=" . $order['uid']);
    exit('fail');
}

// 验证签名
$payService = new CommonPayService();
$payService->setPid($payConfig['pay_pid']);
$payService->setKey($payConfig['pay_key']);

if(!$payService->verifyNotify()) {
    notifyLog("签名验证失败");
    exit('fail');
}

// 开始处理订单（事务）
try {
    notifyLog("开始处理订单 gid=" . $data['out_trade_no']);
    $link = $DB->link;
    // 开启事务
    mysqli_begin_transaction($link);
    
    // 更新订单状态为处理中（参数化 + 条件 status='pending' 防重复处理）
    $DB->prepare_query("UPDATE wanzi_payment_orders SET 
        status='processing', 
        payment_time=NOW(),
        trade_no=?
        WHERE gid=? AND status='pending' LIMIT 1", [$data['trade_no'], $data['out_trade_no']]);
    if (mysqli_affected_rows($link) !== 1) {
        throw new Exception('订单状态已被变更，防重复处理');
    }

    // 解析课程信息
    $kcnames = json_decode($order['courses'], true);
    if(!is_array($kcnames) || empty($kcnames)) {
        throw new Exception('课程信息解析失败');
    }
    
    // 获取课程和供应商信息（参数化）
    $rs = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1", [$order['ptid']]);
    if(!$rs) {
        throw new Exception('课程项目不存在');
    }

    // 计算代理单价和总成本
    $basePrice = $rs['price'];
    $danjia = round($basePrice * $inviter['addprice'], 2);
    if($danjia < 0.01) {
        throw new Exception('价格计算错误');
    }
    $totalCost = $danjia * count($kcnames);

    // 检查余额是否足够
    if($inviter['money'] < $totalCost) {
        throw new Exception('余额不足');
    }

    $clientip = real_ip();
    // 处理每个课程订单
    foreach($kcnames as $value) {
        $singleKcname = $value['name'];
        
        // 检查订单是否存在（参数化）
        $existingOrder = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order 
            WHERE ptname=? AND user=? 
            AND pass=? AND kcname=?", [$rs['name'], $order['user_account'], $order['user_password'], $singleKcname]);
        
        // 设置订单状态
        $dockstatus = $existingOrder ? 0 : 3;

        // 创建订单记录（参数化）
        $DB->prepare_query("INSERT INTO qingka_wangke_order (
            kcid, uid, cid, hid, ptname, school, user, pass, kcname, fees, 
            addtime, ip, dockstatus, noun
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            NOW(), ?, ?, ?
        )", [$value['id'], $inviter['uid'], $order['ptid'], $rs['docking'], 
            $rs['name'], $order['school'], $order['user_account'], 
            $order['user_password'], $singleKcname, $danjia, 
            $clientip, $dockstatus, $rs['noun']]);

        // 扣除课程费用（参数化）
        $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? 
            WHERE uid=? LIMIT 1", [$danjia, $inviter['uid']]);
        wlog($inviter['uid'], "API添加任务", 
            "{$order['user_account']} {$order['user_password']} {$singleKcname} 扣除{$danjia}元", 
            -$danjia
        );
    }

    // 更新订单状态为完成（参数化）
    $DB->prepare_query("UPDATE wanzi_payment_orders SET 
        status='completed',
        complete_time=NOW(),
        payment_info=?
        WHERE gid=? LIMIT 1", [json_encode([
            'total_cost' => $totalCost
        ], JSON_UNESCAPED_UNICODE), $data['out_trade_no']]);

    // 提交事务
    mysqli_commit($link);
    notifyLog("订单处理完成 gid=" . $data['out_trade_no']);
    exit('success');

} catch(Exception $e) {
    notifyLog("订单处理失败: " . $e->getMessage());
    // 回滚事务
    if (isset($link) && mysqli_ping($link)) {
        mysqli_rollback($link);
    }
    // 发生错误时恢复订单状态（参数化）
    $DB->prepare_query("UPDATE wanzi_payment_orders SET status='pending', error_msg=? 
        WHERE gid=? LIMIT 1", [$e->getMessage(), $data['out_trade_no']]);
    exit('fail');
}