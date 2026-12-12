<?php

@header('Content-Type: text/html; charset=UTF-8');
include("../confing/common.php");
require_once("epay/notify.class.php");
$alipayNotify = new AlipayNotify($alipay_config);
$verify_result = $alipayNotify->verifyReturn();

if($verify_result) {
    $out_trade_no = $_GET['out_trade_no'];
    $trade_no = $_GET['trade_no'];
    $trade_status = $_GET['trade_status'];
    $type = $_GET['type'];
    $money = $_GET['money'];
    $money3 = 0; // 初始化赠送金额

    // 获取订单信息，确定货币类型
    $orderInfo = $DB->prepare_getrow("SELECT currency_type FROM qingka_wangke_pay WHERE out_trade_no=? limit 1", [$out_trade_no]);
    $currency_type = $orderInfo ? $orderInfo['currency_type'] : 'points';
    $currency_name = $currency_type == 'coin' ? '金币' : '积分';
    
    // ---------------------- 扩展：赠送金额计算逻辑开始 ----------------------
    $today = intval(date("w")); // 当前星期（0=周日，1=周一，...，6=周六）
    
    // 1. 获取配置（增加容错处理，避免无配置时报错）
    // 活动总开关（默认关闭）
    $activitySwitchRow = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_switch'");
    $activitySwitch = $activitySwitchRow ? intval($activitySwitchRow['k']) : 0;
    
    // 活动日期（格式：1,2,4 代表周一、周二、周四）
    $activityDaysRow = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_days'");
    $activityDays = $activityDaysRow ? $activityDaysRow['k'] : '';
    
    // 活动倍率范围（格式：1.1,1.7 代表1.1~1.7倍）
    $activityRateRow = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_rate'");
    $activityRate = $activityRateRow ? $activityRateRow['k'] : '';
    
    // 活动最低充值金额（默认0，无门槛）
    $activityMinMoneyRow = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_min_money'");
    $activityMinMoney = $activityMinMoneyRow ? floatval($activityMinMoneyRow['k']) : 0;
    
    // 普通充值规则（JSON格式：{"100":0.05,"200":0.1} 代表100元赠5%，200元赠10%）
    $normalRulesRow = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_normal_rules'");
    $normalRules = $normalRulesRow ? json_decode($normalRulesRow['k'], true) : [];
    $normalRules = is_array($normalRules) ? $normalRules : []; // 确保是数组
    
    // 2. 解析配置参数
    $activityDaysArr = $activityDays ? array_map('intval', explode(',', $activityDays)) : []; // 转为整数数组
    $activityRateArr = $activityRate ? array_map('floatval', explode(',', $activityRate)) : [1.1, 1.7]; // 默认1.1~1.7倍
    $isActivityDay = $activitySwitch == 1 && in_array($today, $activityDaysArr); // 是否活动日
    $isMeetMinMoney = $money >= $activityMinMoney; // 是否满足最低充值金额
    
    // 3. 计算最终赠送金额
    if ($currency_type == 'coin') {
        // 金币充值：1:1无赠送
        $money3 = 0;
    } else {
        // 积分充值：按原有逻辑计算赠送
        if ($activitySwitch == 1 && $isActivityDay && $isMeetMinMoney) {
            // 活动日逻辑：随机倍率（精确到0.1）
            $minRate = min($activityRateArr[0], $activityRateArr[1]); // 防止配置倒序
            $maxRate = max($activityRateArr[0], $activityRateArr[1]);
            $randomRate = mt_rand($minRate * 10, $maxRate * 10) / 10; // 生成0.1精度的随机数
            $money3 = round($money * ($randomRate - 1), 2); // 赠送金额=本金*(倍率-1)
        } else {
            // 非活动日/不满足条件：按普通档位计算（从高到低匹配）
            krsort($normalRules); // 按充值金额降序排序，优先匹配高档位
            foreach ($normalRules as $ruleMoney => $ruleRate) {
                $ruleMoney = floatval($ruleMoney);
                $ruleRate = floatval($ruleRate);
                if ($money >= $ruleMoney && $ruleRate > 0) {
                    $money3 = round($money * $ruleRate, 2);
                    break; // 匹配到最高档位后退出循环
                }
            }
        }
    }
    // ---------------------- 扩展：赠送金额计算逻辑结束 ----------------------
    
    // 获取订单和用户信息
    $srow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_pay WHERE out_trade_no=? limit 1 for update", [$out_trade_no]);
    if (!$srow) {
        exit('订单不存在');
    }
    $userrow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=?", [$srow['uid']]);
    if (!$userrow) {
        exit('用户不存在');
    }

    // 根据货币类型更新对应的余额
    if ($currency_type == 'coin') {
        $current_balance = isset($userrow['coin']) ? $userrow['coin'] : 0;
        $new_balance = $current_balance + $money; // 金币1:1充值，无赠送
        $cg = "用户[{$userrow['user']}]成功充值{$money}金币! ";
        $showText = "恭喜尊敬的用户，充值{$money}金币成功！";
    } else {
        $money1 = $userrow['money'];
        $new_balance = $money1 + $money + $money3; // 积分充值，有赠送
        if ($money3 != 0) {
            $cg = "用户[{$userrow['user']}]成功充值{$money}积分；本次赠送{$money3}积分! ";
            $showText = "恭喜尊敬的用户，充值{$money}积分，赠送{$money3}积分！";
        } else {
            $cg = "用户[{$userrow['user']}]成功充值{$money}积分! ";
            $showText = "恭喜尊敬的用户，充值{$money}积分成功！";
        }
    }
    
    $money2 = $new_balance;
    if($_GET['trade_status'] == 'TRADE_FINISHED' || $_GET['trade_status'] == 'TRADE_SUCCESS') {
        if(intval($srow['status']) === 0 && floatval($srow['money']) === floatval($money)) {
            $link = $DB->link;
            mysqli_begin_transaction($link);
            try {
                // 条件更新订单状态，确保只会有一个回调完成入账
                $DB->prepare_query("update `qingka_wangke_pay` set `status`='1',`endtime`=?,`trade_no`=? where `out_trade_no`=? and `status`='0'", [$date, $trade_no, $out_trade_no]);
                if (mysqli_affected_rows($link) !== 1) {
                    mysqli_rollback($link);
                    echo '订单已处理，请勿重复刷新';
                    exit;
                }

                if ($currency_type == 'coin') {
                    // 更新金币余额；zcz 与异步回调保持一致，按本次到账金额累加
                    if ($DB->prepare_query("update `qingka_wangke_user` set `coin`=?,`zcz`=zcz+? where uid=?", [$new_balance, (float)$money, $userrow['uid']]) === false) {
                        throw new Exception('更新金币余额失败');
                    }
                    wlog($userrow['uid'],"在线充值","用户[{$userrow['user']}]在线充值了{$money}金币",$money);
                } else {
                    // 更新积分余额；zcz 只累加本次到账金额，不能累加充值后的完整余额
                    $increment = (float)$money + (float)$money3;
                    if ($DB->prepare_query("update `qingka_wangke_user` set `money`=?,`zcz`=zcz+? where uid=?", [$new_balance, $increment, $userrow['uid']]) === false) {
                        throw new Exception('更新积分余额失败');
                    }
                    wlog($userrow['uid'],"在线充值","用户[{$userrow['user']}]在线充值了{$money}积分",$money);
                    if ($money3 != 0) {
                        wlog($userrow['uid'],"在线充值","用户[{$userrow['user']}]充值金额达标赠送{$money3}积分",$money3);
                    }
                }
                mysqli_commit($link);
            } catch (Throwable $e) {
                mysqli_rollback($link);
                echo '充值处理失败，请稍后重试';
                exit;
            }
            
            // 发送充值成功通知
            $user_settings_sql = "SELECT user_settings FROM qingka_wangke_user WHERE uid = ?";
            $user_settings_result = $DB->prepare_getrow($user_settings_sql, [$userrow['uid']]);
            
            if ($user_settings_result && !empty($user_settings_result['user_settings'])) {
                $user_settings = json_decode($user_settings_result['user_settings'], true);
                if ($user_settings && isset($user_settings['recharge_success_notification']) && $user_settings['recharge_success_notification']) {
                    $title = "充值成功通知";
                    $content = "【{$userrow['name']}】您好！\n\n";
                    $content .= "充值成功！\n";
                    $content .= "💰 充值金额：{$money} 元\n";
                    if ($money3 != 0) {
                        $content .= "🎁 赠送金额：{$money3} 元\n";
                    }
                    $content .= "💳 当前余额：" . ($money2) . " 元\n";
                    $content .= "⏰ 充值时间：" . date('Y-m-d H:i:s') . "\n\n";
                    $content .= "感谢您的使用！";
                    
                    tuisong($userrow['uid'], "recharge_success", $title, $content);
                }
            }
            
            // 充值成功页面
            echo '
            <!DOCTYPE html>
            <html lang="zh-CN">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>充值成功</title>
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    body, html {
                        width: 100%;
                        height: 100%;
                        background: #ffffff;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        font-family: "PingFang SC", "Microsoft YaHei", sans-serif;
                    }
                    .container {
                        text-align: center;
                        padding: 2rem;
                        max-width: 800px;
                        width: 90%;
                    }
                    .success-title {
                        font-size: clamp(2rem, 6vw, 3.5rem);
                        color: #e63946;
                        margin-bottom: 1.5rem;
                        font-weight: 700;
                        letter-spacing: -0.5px;
                        background: linear-gradient(90deg, #e63946, #ff8fa3);
                        -webkit-background-clip: text;
                        background-clip: text;
                        color: transparent;
                        text-shadow: 0 2px 10px rgba(230, 57, 70, 0.1);
                    }
                    .success-message {
                        font-size: clamp(1.1rem, 3vw, 1.5rem);
                        color: #333333;
                        margin-bottom: 2.5rem;
                        line-height: 1.6;
                        font-weight: 500;
                    }
                    .back-btn {
                        background: #4CAF50;
                        color: white;
                        border: none;
                        padding: 0.9rem 3rem;
                        border-radius: 8px;
                        font-size: clamp(1rem, 2vw, 1.2rem);
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.2);
                    }
                    .back-btn:hover {
                        background: #43a047;
                        transform: translateY(-2px);
                        box-shadow: 0 6px 16px rgba(76, 175, 80, 0.3);
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <h1 class="success-title">充值成功</h1>
                    <p class="success-message">'.$showText.'</p>
                    <button class="back-btn" onclick="window.location.href=\'../index/pay\'">返回充值页</button>
                </div>
            </body>
            </html>
            ';
            exit;
        } else {
            // 重复充值处理
            $DB->prepare_query("update `qingka_wangke_pay` set `status`='1',`endtime`=?,`trade_no`=? where `out_trade_no`=?", [$date, $trade_no, $out_trade_no]);
            wlog($userrow['uid'],"在线充值","重复刷新--用户[{$userrow['user']}]在线充值了{$money}积分",$money);
            
            // 重复提示页面
            echo '
            <!DOCTYPE html>
            <html lang="zh-CN">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>提示</title>
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    body, html {
                        width: 100%;
                        height: 100%;
                        background: #ffffff;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        font-family: "PingFang SC", "Microsoft YaHei", sans-serif;
                    }
                    .container {
                        text-align: center;
                        padding: 2rem;
                        max-width: 800px;
                        width: 90%;
                    }
                    .info-title {
                        font-size: clamp(2rem, 6vw, 3.5rem);
                        color: #457b9d;
                        margin-bottom: 1.5rem;
                        font-weight: 700;
                        letter-spacing: -0.5px;
                        background: linear-gradient(90deg, #457b9d, #61a5c2);
                        -webkit-background-clip: text;
                        background-clip: text;
                        color: transparent;
                        text-shadow: 0 2px 10px rgba(69, 123, 157, 0.1);
                    }
                    .info-message {
                        font-size: clamp(1.1rem, 3vw, 1.5rem);
                        color: #333333;
                        margin-bottom: 2.5rem;
                        line-height: 1.6;
                        font-weight: 500;
                    }
                    .back-btn {
                        background: #457b9d;
                        color: white;
                        border: none;
                        padding: 0.9rem 3rem;
                        border-radius: 8px;
                        font-size: clamp(1rem, 2vw, 1.2rem);
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 12px rgba(69, 123, 157, 0.2);
                    }
                    .back-btn:hover {
                        background: #3d6b8a;
                        transform: translateY(-2px);
                        box-shadow: 0 6px 16px rgba(69, 123, 157, 0.3);
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <h1 class="info-title">提示</h1>
                    <p class="info-message">已充值，请勿重复刷新</p>
                    <button class="back-btn" onclick="window.location.href=\'../index/pay\'">返回充值页</button>
                </div>
            </body>
            </html>
            ';
            exit;
        }
    } else {
        echo "trade_status=".$_GET['trade_status'];
    }
} else {
    // 充值失败页面
    echo '
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>充值失败</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body, html {
                width: 100%;
                height: 100%;
                background: #ffffff;
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: "PingFang SC", "Microsoft YaHei", sans-serif;
            }
            .container {
                text-align: center;
                padding: 2rem;
                max-width: 800px;
                width: 90%;
            }
            .error-title {
                font-size: clamp(2rem, 6vw, 3.5rem);
                color: #6b7280;
                margin-bottom: 1.5rem;
                font-weight: 700;
                letter-spacing: -0.5px;
                background: linear-gradient(90deg, #6b7280, #9ca3af);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                text-shadow: 0 2px 10px rgba(107, 114, 128, 0.1);
            }
            .error-message {
                font-size: clamp(1.1rem, 3vw, 1.5rem);
                color: #333333;
                margin-bottom: 2.5rem;
                line-height: 1.6;
                font-weight: 500;
            }
            .back-btn {
                background: #6b7280;
                color: white;
                border: none;
                padding: 0.9rem 3rem;
                border-radius: 8px;
                font-size: clamp(1rem, 2vw, 1.2rem);
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(107, 114, 128, 0.2);
            }
            .back-btn:hover {
                background: #5b6270;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(107, 114, 128, 0.3);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1 class="error-title">充值失败</h1>
            <p class="error-message">很抱歉，充值过程中出现错误，请稍后重试</p>
            <button class="back-btn" onclick="window.location.href=\'../index/index\'">返回首页</button>
        </div>
    </body>
    </html>
    ';
    exit;
}

?>

