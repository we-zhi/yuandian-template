<?php
@header('Content-Type: text/html; charset=UTF-8');
include("../confing/common.php");
require_once("epay/notify.class.php");
$alipayNotify = new AlipayNotify($alipay_config);
$verify_result = $alipayNotify->verifyNotify();
if($verify_result) {
	$out_trade_no = $_GET['out_trade_no'];
	$trade_no = $_GET['trade_no'];
	$trade_status = $_GET['trade_status'];
	$name = $_GET['name'];
    $money = $_GET['money'];
    $pid = $_GET['pid'];
	$type = $_GET['type'];
	// 安全修复 2026-11-25：参数化 SQL + 事务 + status 条件更新，防注入与并发双花
	$srow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_pay WHERE out_trade_no=? limit 1 for update", [$out_trade_no]);

    if (($trade_status == 'TRADE_SUCCESS' || $trade_status == 'TRADE_FINISHED') && $srow && intval($srow['status']) == 0 && floatval($srow['money']) == floatval($money)) {
        $now = date('Y-m-d H:i:s');
        $link = $DB->link;
        mysqli_begin_transaction($link);
        try {
            // 原子扣状态：仅当 status='0' 时置为 1，affected=1 才继续，防并发重复加钱
            $DB->prepare_query("update `qingka_wangke_pay` set `status`='1',`endtime`=?,`trade_no`=? where `out_trade_no`=? and `status`='0'", [$now, $trade_no, $out_trade_no]);
            if (mysqli_affected_rows($link) !== 1) {
                mysqli_rollback($link);
                echo "success";
                exit;
            }
            $currency_type = isset($srow['currency_type']) && $srow['currency_type'] ? $srow['currency_type'] : 'points';
            $userrow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=?", [$srow['uid']]);
            if(!$userrow) {
                throw new Exception('用户不存在');
            }
            $money_val = floatval($money);
            $money3 = 0;
            if ($currency_type == 'coin') {
                $current_balance = isset($userrow['coin']) ? floatval($userrow['coin']) : 0;
                $new_balance = $current_balance + $money_val;
                $DB->prepare_query("update `qingka_wangke_user` set `coin`=?,`zcz`=zcz+? where uid=?", [$new_balance, $money_val, $userrow['uid']]);
                wlog($userrow['uid'], "在线充值", "用户[{$userrow['user']}]在线充值了{$money_val}金币", $money_val);
            } else {
                $today = intval(date("w"));
                $activitySwitchRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v = ?", ['recharge_activity_switch']);
                $activitySwitch = $activitySwitchRow ? intval($activitySwitchRow['k']) : 0;

                $activityDaysRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v = ?", ['recharge_activity_days']);
                $activityDays = $activityDaysRow ? $activityDaysRow['k'] : '';
                $activityDaysArr = $activityDays ? array_map('intval', explode(',', $activityDays)) : [];
                $isActivityDay = ($activitySwitch == 1) && in_array($today, $activityDaysArr, true);

                $activityMinMoneyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v = ?", ['recharge_activity_min_money']);
                $activityMinMoney = $activityMinMoneyRow ? floatval($activityMinMoneyRow['k']) : 0;
                $isMeetMinMoney = $money_val >= $activityMinMoney;

                $activityRateRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v = ?", ['recharge_activity_rate']);
                $activityRate = $activityRateRow ? $activityRateRow['k'] : '';
                $activityRateArr = $activityRate ? array_map('floatval', explode(',', $activityRate)) : [1.1, 1.7];

                $normalRulesRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v = ?", ['recharge_normal_rules']);
                $normalRules = $normalRulesRow ? json_decode($normalRulesRow['k'], true) : [];
                $normalRules = is_array($normalRules) ? $normalRules : [];
                if ($activitySwitch == 1 && $isActivityDay && $isMeetMinMoney) {
                    $minRate = min($activityRateArr[0], $activityRateArr[1]);
                    $maxRate = max($activityRateArr[0], $activityRateArr[1]);
                    $randomRate = mt_rand(intval($minRate * 10), intval($maxRate * 10)) / 10.0;
                    $money3 = round($money_val * ($randomRate - 1), 2);
                } else {
                    krsort($normalRules);
                    foreach ($normalRules as $ruleMoney => $ruleRate) {
                        if ($money_val >= floatval($ruleMoney) && floatval($ruleRate) > 0) {
                            $money3 = round($money_val * floatval($ruleRate), 2);
                            break;
                        }
                    }
                }
                $current_balance = isset($userrow['money']) ? floatval($userrow['money']) : 0;
                $new_balance = $current_balance + $money_val + $money3;
                $increment = $money_val + $money3;
                $DB->prepare_query("update `qingka_wangke_user` set `money`=?,`zcz`=zcz+? where uid=?", [$new_balance, $increment, $userrow['uid']]);
                wlog($userrow['uid'], "在线充值", "用户[{$userrow['user']}]在线充值了{$money_val}积分", $money_val);
                if ($money3 > 0) {
                    wlog($userrow['uid'], "在线充值", "用户[{$userrow['user']}]充值金额达标赠送{$money3}积分", $money3);
                }
            }
            mysqli_commit($link);
            echo "success";
        } catch (Exception $e) {
            mysqli_rollback($link);
            echo "fail";
        }
    } else {
        $now = date('Y-m-d H:i:s');
        $DB->prepare_query("update `qingka_wangke_pay` set `endtime`=?,`trade_no`=? where `out_trade_no`=?", [$now, $trade_no, $out_trade_no]);
        echo "success";
    }
} else {
    echo "fail";
}