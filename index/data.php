<?php
$title = '数据统计与巅峰排行榜';
include('headiwk.php');

if ($userrow['uid'] != 1) {
    setcookie("admin_token", "", time() - 90000, "/", "", true, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

$jtdate = date('Y-m-d 00:00:00');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
$lastUpdated = date('Y-m-d H:i');

$totalUsers = (int)$DB->count("SELECT COUNT(*) FROM qingka_wangke_user");
$todayNewUsers = (int)$DB->count("SELECT COUNT(*) FROM qingka_wangke_user WHERE addtime > '$jtdate'");
$todayOrders = (int)$DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE addtime > '$jtdate'");
$todaySales = (float)$DB->count("SELECT COALESCE(SUM(fees),0) FROM qingka_wangke_order WHERE addtime > '$jtdate'");
$agentBalance = (float)$DB->count("SELECT COALESCE(SUM(money),0) FROM qingka_wangke_user WHERE uid != 1");
$todayOnlineRecharge = (float)$DB->count("SELECT COALESCE(SUM(money),0) FROM qingka_wangke_log WHERE type='在线充值' AND addtime > '$jtdate'");
$todayTotalRecharge = (float)$DB->count("SELECT COALESCE(SUM(money),0) FROM qingka_wangke_log WHERE type='上级充值' AND addtime > '$jtdate'");
$yesterdayOrders = (int)$DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE DATE(addtime) = '$yesterday'");
$last7DaysOrders = (int)$DB->count("SELECT COUNT(*) FROM qingka_wangke_order WHERE DATE(addtime) >= '$sevenDaysAgo'");

$statCards = [
    ['label' => '总用户', 'value' => $totalUsers . ' 人', 'desc' => '平台累计注册'],
    ['label' => '今日新增用户', 'value' => $todayNewUsers . ' 人', 'desc' => '今日新增会员'],
    ['label' => '今日订单', 'value' => $todayOrders . ' 条', 'desc' => '实时订单量'],
    ['label' => '今日销售', 'value' => number_format($todaySales, 2) . ' 元', 'desc' => '今日销售额'],
    ['label' => '今日在线充值', 'value' => number_format($todayOnlineRecharge, 2) . ' 元', 'desc' => '在线支付'],
    ['label' => '今日总充值', 'value' => number_format($todayTotalRecharge, 2) . ' 元', 'desc' => '上级 + 在线'],
];

$detailStats = [
    ['label' => '代理余额总和', 'value' => number_format($agentBalance, 2) . ' 元'],
    ['label' => '昨日订单', 'value' => $yesterdayOrders . ' 条'],
    ['label' => '最近7天订单', 'value' => $last7DaysOrders . ' 条'],
];

$rankingQuery = "SELECT u.uid AS uid, COUNT(o.uid) AS order_count 
                 FROM qingka_wangke_order AS o 
                 JOIN qingka_wangke_user AS u ON o.uid = u.uid 
                 WHERE YEARWEEK(o.addtime, 1) = YEARWEEK(NOW(), 1) 
                 GROUP BY o.uid 
                 ORDER BY order_count DESC 
                 LIMIT 10";
$rankingResult = $DB->query($rankingQuery);
$rankingData = [];
$rank = 1;
while ($row = $DB->fetch($rankingResult)) {
    $rankingData[] = [
        'rank' => $rank,
        'uid' => $row['uid'],
        'order_count' => $row['order_count']
    ];
    $rank++;
}
?>

<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body,.help-card,.real-content-wrapper,.info-section{scrollbar-width:none;-ms-overflow-style:none}
.app-content-body::-webkit-scrollbar,.help-card::-webkit-scrollbar,.real-content-wrapper::-webkit-scrollbar,.info-section::-webkit-scrollbar{width:0;height:0}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:10px 0 6px;font-size:28px;font-weight:600;color:#1f2d3d}
.stat-card span{color:#9ca3af;font-size:12px}
.section-divider{height:1px;background:#e5e7eb;margin:10px 0 24px}
.insight-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px}
.info-section{background:#f8f9fa;border:1px solid #e5e7eb;border-radius:var(--radius-base);padding:20px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.section-header h2{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.section-header p{margin:6px 0 0;font-size:13px;color:#6b7280}
.metrics-list{list-style:none;padding:0;margin:18px 0 0;display:flex;flex-direction:column;gap:12px}
.metrics-item{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #eceff3}
.metrics-item:last-child{border-bottom:none}
.metric-label{font-size:14px;font-weight:600;color:#374151}
.metric-value{font-size:16px;font-weight:600;color:#2563eb}
.rank-list{list-style:none;padding:0;margin:18px 0 0;display:flex;flex-direction:column;gap:12px}
.rank-item{display:flex;align-items:center;gap:14px;background:#fff;border-radius:var(--radius-base);padding:12px 16px;border:1px solid #e5e7eb;box-shadow:0 4px 18px rgba(15,23,42,.06)}
.rank-number{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;background:#eef2ff;color:#4338ca}
.rank-info{flex:1}
.rank-info p{margin:0;font-size:14px;color:#111827;font-weight:600}
.rank-info span{font-size:12px;color:#6b7280}
.empty-state{padding:24px;text-align:center;color:#9ca3af;font-size:13px;background:#fff;border-radius:var(--radius-base);border:1px dashed #e5e7eb}
@media(max-width:768px){
  .real-content-wrapper{padding:16px}
  .page-title h1{font-size:22px}
  .stat-card h3{font-size:24px}
}

 :root{
     --tint-primary:#409eff;
     --tint-success:#67c23a;
     --tint-danger:#f56c6c;
     --tint-warning:#e6a23c;
     --tint-info:#909399;
 }
 .el-button,
 .btn,
 .layui-btn{border-radius:3px!important;box-shadow:none!important}

 .el-button--primary,
 .btn-primary,
 .layui-btn-normal,
 .layui-btn{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 .el-button--primary:hover,.el-button--primary:focus,
 .btn-primary:hover,.btn-primary:focus,
 .layui-btn:hover,.layui-btn:focus,
 .layui-btn-normal:hover,.layui-btn-normal:focus{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
     color:var(--tint-primary)!important;
 }

 .el-button--success,
 .btn-success{
     background:rgba(103,194,58,.12)!important;
     border:1px solid rgba(103,194,58,.35)!important;
     color:var(--tint-success)!important;
 }
 .el-button--success:hover,.el-button--success:focus,
 .btn-success:hover,.btn-success:focus{
     background:rgba(103,194,58,.18)!important;
     border-color:rgba(103,194,58,.5)!important;
     color:var(--tint-success)!important;
 }

 .el-button--danger,
 .btn-danger,
 .layui-btn-danger{
     background:rgba(245,108,108,.12)!important;
     border:1px solid rgba(245,108,108,.35)!important;
     color:var(--tint-danger)!important;
 }
 .el-button--danger:hover,.el-button--danger:focus,
 .btn-danger:hover,.btn-danger:focus,
 .layui-btn-danger:hover,.layui-btn-danger:focus{
     background:rgba(245,108,108,.18)!important;
     border-color:rgba(245,108,108,.5)!important;
     color:var(--tint-danger)!important;
 }

 .el-button--info,
 .btn-info,
 .layui-btn-warm{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--info:hover,.el-button--info:focus,
 .btn-info:hover,.btn-info:focus,
 .layui-btn-warm:hover,.layui-btn-warm:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1,
 html.iwk-theme-dark .section-header h2{color:#ffffff}
 html.iwk-theme-dark .page-title p,
 html.iwk-theme-dark .section-header p{color:rgba(255,255,255,.72)}

 html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .stat-card p{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .stat-card h3{color:#ffffff}
 html.iwk-theme-dark .stat-card span{color:rgba(255,255,255,.55)}
 html.iwk-theme-dark .section-divider{background:rgba(255,255,255,.10)}

 html.iwk-theme-dark .info-section{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .metrics-item{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .metric-label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .metric-value{color:#7dd3fc}

 html.iwk-theme-dark .rank-item{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .rank-item:hover{background:#3a404a}
 html.iwk-theme-dark .rank-info p{color:#ffffff}
 html.iwk-theme-dark .rank-info span{color:rgba(255,255,255,.65)}
 html.iwk-theme-dark .rank-number{background:rgba(64,158,255,.18);color:#ffffff}

 html.iwk-theme-dark .empty-state{background:#343a43;border-color:rgba(255,255,255,.18);color:rgba(255,255,255,.65)}

 html.iwk-theme-dark .el-button--primary,
 html.iwk-theme-dark .el-button--success,
 html.iwk-theme-dark .el-button--danger,
 html.iwk-theme-dark .el-button--info,
 html.iwk-theme-dark .btn,
 html.iwk-theme-dark .layui-btn{color:#ffffff!important}
</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">

            <div class="stat-cards">
                <?php foreach ($statCards as $card): ?>
                    <div class="stat-card">
                        <p><?php echo $card['label']; ?></p>
                        <h3><?php echo $card['value']; ?></h3>
                        <span><?php echo $card['desc']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="section-divider"></div>

            <div class="insight-grid">
                <div class="info-section">
                    <div class="section-header">
                        <h2>数据明细</h2>
                        <p>延续 class 页面视觉规范的统计列表</p>
                    </div>
                    <ul class="metrics-list">
                        <?php foreach ($statCards as $card): ?>
                            <li class="metrics-item">
                                <div class="metric-label"><?php echo $card['label']; ?></div>
                                <div class="metric-value"><?php echo $card['value']; ?></div>
                            </li>
                        <?php endforeach; ?>
                        <?php foreach ($detailStats as $detail): ?>
                            <li class="metrics-item">
                                <div class="metric-label"><?php echo $detail['label']; ?></div>
                                <div class="metric-value"><?php echo $detail['value']; ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="info-section">
                    <div class="section-header">
                        <h2>本周巅峰排行</h2>
                        <p>按订单数量排列的前十名 UID</p>
                    </div>
                    <?php if (empty($rankingData)): ?>
                        <div class="empty-state">本周暂未产生排行数据</div>
                    <?php else: ?>
                        <ul class="rank-list">
                            <?php foreach ($rankingData as $item): ?>
                                <li class="rank-item">
                                    <div class="rank-number">#<?php echo $item['rank']; ?></div>
                                    <div class="rank-info">
                                        <p>UID <?php echo $item['uid']; ?></p>
                                        <span>订单数量：<?php echo $item['order_count']; ?> 单</span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("footer.php"); ?>

<script>
(function(){
  function ensureDarkForceCss(){
    try {
      var isDark = document.documentElement && document.documentElement.classList && document.documentElement.classList.contains('iwk-theme-dark');
      var id = 'iwk-data-dark-force';
      var el = document.getElementById(id);
      if (!isDark) {
        if (el && el.parentNode) el.parentNode.removeChild(el);
        return;
      }
      if (!el) {
        el = document.createElement('style');
        el.id = id;
        document.body.appendChild(el);
      }
      el.textContent = [
        'html.iwk-theme-dark .layui-layer,html.iwk-theme-dark .layui-layer-content{background:#343a43!important;color:#e5e7eb!important;}',
        'html.iwk-theme-dark .layui-layer-title{background:#3a404a!important;color:#fff!important;border-bottom:1px solid rgba(255,255,255,.10)!important;}',
        'html.iwk-theme-dark .layui-layer-btn{background:#343a43!important;border-top:1px solid rgba(255,255,255,.10)!important;}',
        'html.iwk-theme-dark .layui-layer-btn a{background:rgba(64,158,255,.12)!important;border:1px solid rgba(64,158,255,.35)!important;color:#fff!important;border-radius:3px!important;box-shadow:none!important;}',
        'html.iwk-theme-dark .layui-layer-btn a:hover{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.5)!important;color:#fff!important;}',
        'html.iwk-theme-dark .layui-layer-btn .layui-layer-btn1{background:rgba(144,147,153,.12)!important;border-color:rgba(144,147,153,.35)!important;}',
        'html.iwk-theme-dark .layui-layer-btn .layui-layer-btn1:hover{background:rgba(144,147,153,.18)!important;border-color:rgba(144,147,153,.5)!important;}',
        'html.iwk-theme-dark .layui-laydate,html.iwk-theme-dark .layui-laydate-main,html.iwk-theme-dark .layui-laydate-content,html.iwk-theme-dark .layui-laydate-list{background:#343a43!important;color:#e5e7eb!important;border-color:rgba(255,255,255,.12)!important;}',
        'html.iwk-theme-dark .layui-laydate-header{border-bottom-color:rgba(255,255,255,.10)!important;}',
        'html.iwk-theme-dark .layui-laydate-header i,html.iwk-theme-dark .layui-laydate-header span{color:#e5e7eb!important;}',
        'html.iwk-theme-dark .layui-laydate-footer{border-top-color:rgba(255,255,255,.10)!important;}',
        'html.iwk-theme-dark .layui-laydate-footer span[lay-type]{background:rgba(64,158,255,.12)!important;border:1px solid rgba(64,158,255,.35)!important;color:#fff!important;border-radius:3px!important;}',
        'html.iwk-theme-dark .layui-laydate-footer span[lay-type]:hover{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.5)!important;}',
        'html.iwk-theme-dark ::-webkit-scrollbar{width:0!important;height:0!important;}',
        'html.iwk-theme-dark *{scrollbar-width:none!important;-ms-overflow-style:none!important;}'
      ].join('\n');
    } catch (e) {}
  }

  ensureDarkForceCss();
  try {
    var mo = new MutationObserver(function(){
      ensureDarkForceCss();
    });
    mo.observe(document.documentElement, {attributes:true, attributeFilter:['class']});
  } catch (e) {}
})();
</script>

</body>
</html>