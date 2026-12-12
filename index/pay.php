<?php
include('headiwk.php');
$uid = $userrow['uid'];
if ($userrow['uuid'] != 1) {
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#111827;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px;display:flex;flex-direction:column;gap:24px}
.section-card{border:1px solid #e5e7eb;border-radius:3px;padding:20px;background:linear-gradient(135deg,rgba(241,245,249,.9),#fff)}
.user-panel{display:flex;align-items:center;gap:18px}
.user-panel img{width:72px;height:72px;border-radius:3px;box-shadow:0 6px 16px rgba(15,23,42,.15)}
.user-panel .meta{display:flex;flex-direction:column;gap:6px;font-size:14px;color:#475569}
.user-panel .meta .greeting{font-size:18px;font-weight:600;color:#111827}
.user-panel .accent{font-weight:600}
.accent-red{color:#ef4444}
.accent-green{color:#10b981}
.accent-amber{color:#f59e0b}
.status-board{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px}
.status-item{border:1px solid rgba(148,163,184,.4);border-radius:3px;padding:18px;background:#fff;box-shadow:0 6px 16px rgba(15,23,42,.04)}
.status-label{font-size:14px;color:#64748b}
.status-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:3px;font-size:13px;font-weight:600;margin-left:8px}
.status-active{background:rgba(16,185,129,.15);color:#047857}
.status-inactive{background:rgba(248,113,113,.18);color:#b91c1c}
.status-details{margin-top:12px;font-size:13px;line-height:1.7;color:#475569}
.form-section{display:flex;flex-direction:column;gap:16px}
.field-label{font-size:14px;font-weight:600;color:#1f2937;margin-bottom:6px}
.currency-options{display:flex;flex-wrap:wrap;gap:12px}
.currency-pill{display:flex;align-items:center;gap:6px;padding:10px 16px;border-radius:3px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;font-size:14px;font-weight:600;color:#475569;transition:.2s;white-space:nowrap}
.currency-pill input{accent-color:#2563eb}
.currency-pill.active{border-color:rgba(37,99,235,.50);background:rgba(37,99,235,.12);box-shadow:none;color:#2563eb}
.inline-form{display:flex;gap:10px;flex-wrap:nowrap;align-items:center}
.terminal-input{flex:1 1 auto;min-width:160px;padding:12px 16px;border:1px solid #d1d5db;border-radius:3px;background:rgba(248,250,252,.75);font-size:15px;transition:border .2s;white-space:nowrap}
.terminal-input:focus{outline:none;border-color:#2563eb;background:#fff}
:root{--pay-primary:#2563eb;--pay-muted:#606266;--pay-success:#10b981;--pay-danger:#ef4444;--pay-border:#e5e7eb}
.primary-btn{padding:12px 22px;border-radius:3px;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--pay-primary);font-weight:600;box-shadow:none;text-shadow:none;cursor:pointer;transition:.2s}
.primary-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);transform:none;opacity:1}
.primary-btn:disabled{opacity:.5;cursor:not-allowed}
.notice{font-size:13px;line-height:1.8;color:#475569;background:rgba(59,130,246,.08);border-radius:3px;padding:16px;border:1px solid rgba(59,130,246,.2)}
.payment-modal{display:none}
.payment-options{padding:10px}
.payment-title{font-size:16px;font-weight:600;color:#111827;text-align:center;margin-bottom:10px}
.payment-amount{text-align:center;font-size:28px;font-weight:700;color:#0f172a;margin-bottom:20px}
.payment-radio-group{display:flex;flex-direction:column;gap:12px}
.payment-radio-label{display:flex;align-items:center;gap:10px;padding:10px 14px;border:1px solid #e5e7eb;border-radius:3px;cursor:pointer}
.payment-radio{accent-color:#2563eb}
.payment-option{font-size:14px;font-weight:600;color:#1f2937}
.submit-btn{width:100%;margin-top:18px}
.table-section{border:1px solid #e5e7eb;border-radius:3px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.06);padding:20px}
.table-title{font-size:18px;font-weight:600;margin-bottom:14px;color:#0f172a}
.table-scroll{overflow-x:auto;scrollbar-width:none;-ms-overflow-style:none}
.table-scroll::-webkit-scrollbar{display:none}
.terminal-table{width:100%;border-collapse:collapse;min-width:960px}
.terminal-table th{background:#f8fafc;padding:12px;font-size:13px;color:#475569;text-align:left;border-bottom:1px solid #e5e7eb}
.terminal-table td{padding:12px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#1f2937}
.badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:3px;font-size:12px;font-weight:600}
.bg-success{background:rgba(34,197,94,.16);color:#15803d}
.bg-danger{background:rgba(248,113,113,.18);color:#b91c1c}

:root{--pay-dark-bg:#2f343c;--pay-dark-surface:#3a404a;--pay-dark-surface-2:#414957;--pay-dark-border-1:rgba(255,255,255,.10);--pay-dark-border-2:rgba(255,255,255,.08);--pay-dark-text:#e5e7eb;--pay-dark-text-strong:#ffffff;--pay-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--pay-dark-bg);color:var(--pay-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--pay-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--pay-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .section-card,
html[data-theme='dark'] .section-card{background:rgba(255,255,255,.04);border-color:var(--pay-dark-border-1)}
html.iwk-theme-dark .user-panel img,
html[data-theme='dark'] .user-panel img{box-shadow:0 6px 16px rgba(0,0,0,.35)}
html.iwk-theme-dark .user-panel .meta,
html[data-theme='dark'] .user-panel .meta{color:var(--pay-dark-text)}
html.iwk-theme-dark .user-panel .meta .greeting,
html[data-theme='dark'] .user-panel .meta .greeting{color:var(--pay-dark-text-strong)}
html.iwk-theme-dark .status-item,
html[data-theme='dark'] .status-item{background:rgba(255,255,255,.04);border-color:var(--pay-dark-border-1);box-shadow:0 6px 16px rgba(0,0,0,.18)}
html.iwk-theme-dark .status-label,
html[data-theme='dark'] .status-label{color:var(--pay-dark-muted)}
html.iwk-theme-dark .status-details,
html[data-theme='dark'] .status-details{color:var(--pay-dark-text)}
html.iwk-theme-dark .field-label,
html[data-theme='dark'] .field-label{color:var(--pay-dark-text-strong)}
html.iwk-theme-dark .currency-pill,
html[data-theme='dark'] .currency-pill{background:#2b2f36;border-color:var(--pay-dark-border-1);color:var(--pay-dark-text)}
html.iwk-theme-dark .currency-pill.active,
html[data-theme='dark'] .currency-pill.active{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .terminal-input,
html[data-theme='dark'] .terminal-input{background:#2b2f36;border-color:var(--pay-dark-border-1);color:var(--pay-dark-text)}
html.iwk-theme-dark .terminal-input::placeholder,
html[data-theme='dark'] .terminal-input::placeholder{color:var(--pay-dark-muted)}
html.iwk-theme-dark .notice,
html[data-theme='dark'] .notice{background:rgba(37,99,235,.10);border-color:rgba(37,99,235,.25);color:var(--pay-dark-text)}
html.iwk-theme-dark .payment-title,
html[data-theme='dark'] .payment-title{color:var(--pay-dark-text-strong)}
html.iwk-theme-dark .payment-amount,
html[data-theme='dark'] .payment-amount{color:var(--pay-dark-text-strong)}
html.iwk-theme-dark .payment-radio-label,
html[data-theme='dark'] .payment-radio-label{background:#2b2f36;border-color:var(--pay-dark-border-1)}
html.iwk-theme-dark .payment-option,
html[data-theme='dark'] .payment-option{color:var(--pay-dark-text)}
html.iwk-theme-dark .layui-layer.layui-bg-gray,
html[data-theme='dark'] .layui-layer.layui-bg-gray{background:var(--pay-dark-surface)!important;border:1px solid var(--pay-dark-border-1)!important}
html.iwk-theme-dark .layui-layer.layui-bg-gray .layui-layer-title,
html[data-theme='dark'] .layui-layer.layui-bg-gray .layui-layer-title{background:var(--pay-dark-surface-2)!important;color:var(--pay-dark-text-strong)!important;border-bottom:1px solid var(--pay-dark-border-1)!important}
html.iwk-theme-dark .layui-layer.layui-bg-gray .layui-layer-content,
html[data-theme='dark'] .layui-layer.layui-bg-gray .layui-layer-content{background:var(--pay-dark-surface)!important;color:var(--pay-dark-text)!important}
html.iwk-theme-dark .layui-layer.layui-bg-gray .payment-options,
html[data-theme='dark'] .layui-layer.layui-bg-gray .payment-options{color:var(--pay-dark-text)}
html.iwk-theme-dark .table-section,
html[data-theme='dark'] .table-section{background:rgba(255,255,255,.04);border-color:var(--pay-dark-border-1);box-shadow:0 4px 14px rgba(0,0,0,.22)}
html.iwk-theme-dark .table-title,
html[data-theme='dark'] .table-title{color:var(--pay-dark-text-strong)}
html.iwk-theme-dark .terminal-table th,
html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--pay-dark-border-1);color:var(--pay-dark-muted)}
html.iwk-theme-dark .terminal-table td,
html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--pay-dark-border-2);color:var(--pay-dark-text)}
html.iwk-theme-dark .badge.bg-success,
html[data-theme='dark'] .badge.bg-success{background:rgba(34,197,94,.35);color:#ffffff}
html.iwk-theme-dark .badge.bg-danger,
html[data-theme='dark'] .badge.bg-danger{background:rgba(239,68,68,.35);color:#ffffff}
html.iwk-theme-dark .primary-btn,
html[data-theme='dark'] .primary-btn{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .primary-btn:hover,
html[data-theme='dark'] .primary-btn:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .user-panel{flex-direction:column;text-align:center}
    .currency-options{flex-direction:column}
    .inline-form{flex-wrap:nowrap}
    .terminal-input{flex:1 1 65%}
    .primary-btn{flex:0 0 35%;width:auto}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="onlineRecharge">
            <div class="section-card">
                <div class="user-panel">
                    <img src="http://q2.qlogo.cn/headimg_dl?dst_uin=<?=$userrow['user'];?>&spec=100" alt="用户头像">
                    <div class="meta">
                        <div class="greeting"><?=$conf['sitename'];?> 欢迎您！</div>
                        <div>账号：<span class="accent accent-red"><?=$userrow['user'];?></span></div>
                        <div>积分余额：<span class="accent accent-green"><?=$userrow['money'];?></span></div>
                        <div>金币余额：<span class="accent accent-amber"><?=isset($userrow['coin']) ? $userrow['coin'] : '0.00';?></span></div>
                    </div>
                </div>
            </div>
            <div class="status-board">
                <?php
                $activitySwitch = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_switch'")['k'];
                $activityDays = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_days'")['k'];
                $activityRate = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_rate'")['k'];
                $activityMinMoney = $DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_activity_min_money'")['k'];
                $normalRules = json_decode($DB->get_row("SELECT k FROM qingka_wangke_config WHERE v = 'recharge_normal_rules'")['k'], true);
                $activityDaysArr = $activityDays ? explode(',', $activityDays) : [];
                $activityRateArr = $activityRate ? explode(',', $activityRate) : [1.1, 1.7];
                $currentDay = date('w');
                $isActivityDay = $activitySwitch == 1 && in_array($currentDay, $activityDaysArr);
                $weekMap = ['0'=>'周日','1'=>'周一','2'=>'周二','3'=>'周三','4'=>'周四','5'=>'周五','6'=>'周六'];
                $activityDaysText = implode('、', array_map(function($day) use ($weekMap) {return $weekMap[$day];}, $activityDaysArr));
                $activityStatusClass = $activitySwitch == 1 ? ($isActivityDay ? 'status-active' : 'status-inactive') : 'status-inactive';
                $activityStatusText = $activitySwitch == 1 ? ($isActivityDay ? '【开启中】' : '【今日未开启】') : '【全局关闭】';
                ?>
                <div class="status-item">
                    <div>
                        <span class="status-label">充值活动状态：</span>
                        <span class="status-badge <?=$activityStatusClass;?>"><?=$activityStatusText;?></span>
                    </div>
                    <div class="status-details">
                        <?php if ($activitySwitch == 1) {
                            echo "活动开启日：{$activityDaysText}<br>活动倍率：{$activityRateArr[0]}~{$activityRateArr[1]}倍（最低充值{$activityMinMoney}元参与）";
                        } else {
                            echo "当前未开启活动";
                        } ?>
                    </div>
                </div>
                <?php
                $normalStatusClass = ($activitySwitch == 1 && $isActivityDay) ? 'status-inactive' : 'status-active';
                $normalStatusText = ($activitySwitch == 1 && $isActivityDay) ? '【活动日关闭】' : '【开启中】';
                ?>
                <div class="status-item">
                    <div>
                        <span class="status-label">普通充值状态：</span>
                        <span class="status-badge <?=$normalStatusClass;?>"><?=$normalStatusText;?></span>
                    </div>
                    <div class="status-details">
                        <?php
                        krsort($normalRules);
                        foreach ($normalRules as $money => $rate) {
                            $giveMoney = $money * $rate;
                            $totalMoney = $money + $giveMoney;
                            echo "充值{$money}元以上送".($rate*100)."%，到账{$totalMoney}元<br>";
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="section-card form-section">
                <div>
                    <div class="field-label">选择充值类型：</div>
                    <div class="currency-options">
                        <label class="currency-pill" :class="{ 'active': currencyType === 'points' }">
                            <input type="radio" name="currency_type" value="points" v-model="currencyType">
                            <span>积分充值（有赠送）</span>
                        </label>
                        <label class="currency-pill" :class="{ 'active': currencyType === 'coin' }">
                            <input type="radio" name="currency_type" value="coin" v-model="currencyType">
                            <span>金币充值（1:1 无赠送）</span>
                        </label>
                    </div>
                </div>
                <div class="inline-form">
                    <input type="text" class="terminal-input" placeholder="请输入充值金额" v-model="money">
                    <button class="primary-btn" @click="pay">立即充值</button>
                </div>
                <div class="notice">
                    1. 正常情况下请联系上家进行充值；<br>
                    2. 上家被封禁的情况下可选择在线充值；<br>
                    3. 上家若连续 7 天未登录平台可选择在线充值；<br>
                    4. 站长直属下级可直接使用，无上述限制。
                </div>
                <div class="payment-modal" id="pay2">
                    <form action="/epay/epay.php" method="post">
                        <div class="payment-options">
                            <div class="payment-title">请选择支付方式</div>
                            <div class="payment-amount">￥{{money}}</div>
                            <input type="hidden" name="out_trade_no" v-model="out_trade_no">
                            <div class="payment-radio-group">
                                <?php if($conf['is_alipay']==1){ ?>
                                    <label class="payment-radio-label">
                                        <input type="radio" name="type" value="alipay" class="payment-radio" checked>
                                        <span class="payment-option">支付宝</span>
                                    </label>
                                <?php } ?>
                                <?php if($conf['is_qqpay']==1){ ?>
                                    <label class="payment-radio-label">
                                        <input type="radio" name="type" value="usdt" class="payment-radio">
                                        <span class="payment-option">USDT-TRC20</span>
                                    </label>
                                <?php } ?>
                                <?php if($conf['is_wxpay']==1){ ?>
                                    <label class="payment-radio-label">
                                        <input type="radio" name="type" value="wxpay" class="payment-radio">
                                        <span class="payment-option">微信</span>
                                    </label>
                                <?php } ?>
                            </div>
                            <button type="submit" class="primary-btn submit-btn">确认支付</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-section">
                <div class="table-title">充值记录</div>
                <div class="table-scroll">
                    <table class="terminal-table">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>订单号</th>
                            <th>支付类型</th>
                            <th>货币类型</th>
                            <th>用户UID</th>
                            <th>名称</th>
                            <th>金额</th>
                            <th>创建时间</th>
                            <th>支付时间</th>
                            <th>状态</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $a = $DB->query("select * from qingka_wangke_pay where uid='$uid' and status='1' ");
                        while($rs = $DB->fetch($a)){
                            $zt = $rs['status'] == 1 ? '<span class="badge bg-success">已支付</span>' : '<span class="badge bg-danger">未支付</span>';
                            $currencyType = isset($rs['currency_type']) ? $rs['currency_type'] : 'points';
                            $currencyText = $currencyType == 'coin' ? '<span class="accent accent-amber">金币</span>' : '<span class="accent accent-green">积分</span>';
                            echo "<tr>
                            <td>".$rs['oid']."</td>
                            <td>".$rs['out_trade_no']."</td>
                            <td>".$rs['type']."</td>
                            <td>".$currencyText."</td>
                            <td>".$rs['uid']."</td>
                            <td>".$rs['name']."</td>
                            <td>".$rs['money']."</td>
                            <td>".$rs['addtime']."</td>
                            <td>".$rs['endtime']."</td>
                            <td>".$zt."</td>
                            </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script type="text/javascript" src="../assets/js/pay.js"></script>