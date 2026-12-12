<?php
/**
 * 高级美化版 - 支付成功同步跳转页面 (兼容版)
 * 文件路径：shop/lib/return_url.php
 */

// 1. 获取易支付传回来的参数
$out_trade_no = isset($_GET['out_trade_no']) ? htmlspecialchars($_GET['out_trade_no']) : ''; // 订单号
$money = isset($_GET['money']) ? htmlspecialchars($_GET['money']) : '0.00'; // 支付金额
$trade_status = isset($_GET['trade_status']) ? $_GET['trade_status'] : '';

// 2. 判断是否支付成功 (简化判断，只要跳回来带成功状态就行)
$is_success = ($trade_status == 'TRADE_SUCCESS');

// 3. 获取跳转地址（安全修复 2026-11-25：不再使用 $_SERVER['HTTP_HOST']，防 Host 头注入跳钓鱼站）
$home_url = ""; // 空 = 根相对路径，跟随当前域名
$order_url = "/gget"; // 查阅订单路径

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>支付结果</title>
    <link rel="stylesheet" href="../static/css/vant.min.css"/>
    <style>
        body { background-color: #f7f8fa; margin: 0; font-family: sans-serif; height: 100vh; display: flex; flex-direction: column; }
        /* 顶部绿色背景 */
        .header-bg { height: 160px; background: linear-gradient(135deg, #09bb07 0%, #07c160 100%); border-radius: 0 0 20px 20px; }
        /* 结果卡片 */
        .result-card { width: 92%; max-width: 400px; background: #fff; border-radius: 16px; padding: 35px 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin: -80px auto 20px; text-align: center; box-sizing: border-box; }
        .status-title { font-size: 22px; font-weight: bold; color: #323233; margin: 15px 0 5px; }
        .status-money { font-size: 30px; font-weight: bold; color: #ee0a24; margin-bottom: 20px; }
        .status-money::before { content: '¥'; font-size: 18px; margin-right: 2px; }
        .order-info { text-align: left; background: #f9f9f9; border-radius: 10px; padding: 15px; margin: 20px 0; font-size: 14px; color: #646566; }
        .info-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .button-group { display: flex; gap: 12px; margin-top: 25px; }
        .van-button { flex: 1; font-weight: bold; height: 44px; border-radius: 8px; }
        [v-cloak] { display: none; }
    </style>
</head>
<body>
    <div id="app" v-cloak>
        <div class="header-bg"></div>
        <div class="result-card">
            <van-icon :name="isSuccess ? 'checked' : 'clock'" :color="isSuccess ? '#07c160' : '#1989fa'" size="80"></van-icon>
            
            <div class="status-title">{{ isSuccess ? '支付成功' : '等待确认' }}</div>
            
            <div v-if="isSuccess" class="status-money"><?php echo $money; ?></div>

            <div class="order-info">
                <div class="info-row"><span>订单编号</span><span><?php echo $out_trade_no; ?></span></div>
                <div class="info-row"><span>交付状态</span><span :style="{color: isSuccess ? '#07c160' : '#1989fa'}">{{ isSuccess ? '已入库，排队中' : '同步中' }}</span></div>
            </div>

            <div class="button-group">
                <van-button type="success" @click="goHome">回到首页</van-button>
                <van-button plain type="info" @click="goOrder">查阅订单</van-button>
            </div>
        </div>
    </div>

    <script src="../static/js/vue.min.js"></script>
    <script src="../static/js/vant.min.js"></script>
    <script>
        new Vue({
            el: '#app',
            data: {
                isSuccess: <?php echo $is_success ? 'true' : 'false'; ?>
            },
            methods: {
                goHome() { window.location.href = '<?php echo $home_url; ?>'; },
                goOrder() { window.location.href = '<?php echo $order_url; ?>'; }
            }
        });
    </script>
</body>
</html>
