<?php
require_once('headiwk.php');

function getStatSummary($condition)
{
    global $DB;
    $row = $DB->get_row("SELECT COUNT(*) AS total_orders, IFNULL(SUM(fees),0) AS total_fees FROM qingka_wangke_order WHERE {$condition}");
    return [
        'orders' => (int)($row['total_orders'] ?? 0),
        'fees' => (float)($row['total_fees'] ?? 0)
    ];
}

function getRankingData($condition)
{
    global $DB;
    $data = [];
    $sql = "SELECT cid, COUNT(*) AS total_orders, MAX(addtime) AS latest_order_time
            FROM qingka_wangke_order
            WHERE {$condition}
            GROUP BY cid
            ORDER BY total_orders DESC
            LIMIT 30";
    $query = $DB->query($sql);
    $rank = 1;
    while ($row = $DB->fetch($query)) {
        $classInfo = $DB->get_row("SELECT name FROM qingka_wangke_class WHERE cid='{$row['cid']}' LIMIT 1");
        $data[] = [
            'rank' => $rank,
            'name' => $classInfo['name'] ?? '已下架商品',
            'orders' => (int)$row['total_orders'],
            'heat' => number_format($row['total_orders'] / 100, 2),
            'latest' => $row['latest_order_time'] ? date('Y-m-d H:i:s', strtotime($row['latest_order_time'])) : '-'
        ];
        $rank++;
    }
    return $data;
}

$todaySummary = getStatSummary("TO_DAYS(addtime) = TO_DAYS(NOW())");
$yesterdaySummary = getStatSummary("TO_DAYS(addtime) = TO_DAYS(NOW()) - 1");
$weekSummary = getStatSummary("YEARWEEK(addtime, 1) = YEARWEEK(CURDATE(), 1)");

$rankingConfigs = [
    [
        'title' => '今日销量排行榜',
        'subtitle' => '实时捕捉今日热门商品走势',
        'data' => getRankingData("TO_DAYS(addtime) = TO_DAYS(NOW())"),
        'showHeat' => true
    ],
    [
        'title' => '昨日销量排行榜',
        'subtitle' => '复盘昨日销量表现，辅助补货决策',
        'data' => getRankingData("TO_DAYS(addtime) = TO_DAYS(NOW()) - 1"),
        'showHeat' => true
    ],
    [
        'title' => '本周销量排行榜',
        'subtitle' => '聚焦本周持续热卖的课程和项目',
        'data' => getRankingData("YEARWEEK(addtime, 1) = YEARWEEK(CURDATE(), 1)"),
        'showHeat' => false
    ]
];
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:3px;padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:12px 0 4px;font-size:30px;font-weight:600;color:#111827}
.stat-card span{color:#9ca3af;font-size:12px}
.info-section{background:#f8f9fa;border:1px solid #e9ecef;border-radius:3px;padding:18px;margin-bottom:24px;color:#4b4f56;line-height:1.6}
.ranking-grid{display:flex;flex-direction:column;gap:20px}
.ranking-card{background:#ffffff;border-radius:3px;border:1px solid #e5e7eb;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,.08);transition:transform .2s ease,box-shadow .2s ease}
.ranking-card:hover{transform:translateY(-2px);box-shadow:0 16px 40px rgba(15,23,42,.1)}
.ranking-header{padding:18px;border-bottom:1px solid #eceff3}
.ranking-title{font-size:18px;font-weight:600;color:#1f2937;margin-bottom:4px}
.ranking-subtitle{font-size:13px;color:#6b7280}
.ranking-table{width:100%;border-collapse:collapse}
.ranking-table thead th{background:#f8f9fb;padding:12px;font-size:13px;font-weight:600;color:#4b5563;text-align:center;border-bottom:1px solid #e5e7eb}
.ranking-table tbody td{padding:12px;font-size:13px;color:#374151;border-bottom:1px solid #f1f2f6;text-align:center}
.ranking-table tbody tr:nth-child(odd){background:#fcfdff}
.ranking-table tbody tr:hover{background:#f5f8ff}
.rank-number{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:3px;background:#d1d5db;color:#1f2937;font-weight:600}
.ranking-table tbody tr:nth-child(1) .rank-number{background:#fde68a;color:#92400e}
.ranking-table tbody tr:nth-child(2) .rank-number{background:#e5e7eb;color:#374151}
.ranking-table tbody tr:nth-child(3) .rank-number{background:#d9f99d;color:#365314}
.heat-badge{display:inline-flex;align-items:center;justify-content:center;min-width:64px;padding:6px 10px;border-radius:3px;background:#eff6ff;color:#1d4ed8;font-weight:600;font-size:12px}
.empty-state{padding:40px;text-align:center;color:#9ca3af;font-size:13px}
@media(max-width:768px){
    .real-content-wrapper{padding:18px}
    .ranking-table thead{display:none}
    .ranking-table tbody td{display:flex;justify-content:space-between;padding:8px 12px;font-size:12px;text-align:left}
    .ranking-table tbody td::before{content:attr(data-label);font-weight:600;color:#6b7280}
    .ranking-table tbody tr{display:block;margin-bottom:12px;border:1px solid #eceff3;border-radius:3px;overflow:hidden}
}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .page-title{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .page-title h1{color:#ffffff}
html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.70)}

html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.30)}
html.iwk-theme-dark .stat-card p{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .stat-card h3{color:#ffffff}
html.iwk-theme-dark .stat-card span{color:rgba(255,255,255,.58)}

html.iwk-theme-dark .ranking-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.30)}
html.iwk-theme-dark .ranking-header{border-bottom-color:rgba(255,255,255,.10);background:#3a404a}
html.iwk-theme-dark .ranking-title{color:#ffffff}
html.iwk-theme-dark .ranking-subtitle{color:rgba(255,255,255,.70)}

html.iwk-theme-dark .ranking-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .ranking-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
html.iwk-theme-dark .ranking-table tbody tr:nth-child(odd){background:rgba(255,255,255,.04)}
html.iwk-theme-dark .ranking-table tbody tr:hover{background:rgba(255,255,255,.06)}

html.iwk-theme-dark .rank-number{background:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .ranking-table tbody tr:nth-child(1) .rank-number{background:rgba(245,158,11,.22);color:#fbbf24}
html.iwk-theme-dark .ranking-table tbody tr:nth-child(2) .rank-number{background:rgba(148,163,184,.20);color:#e5e7eb}
html.iwk-theme-dark .ranking-table tbody tr:nth-child(3) .rank-number{background:rgba(34,197,94,.20);color:#86efac}

html.iwk-theme-dark .heat-badge{background:rgba(59,130,246,.16);color:#93c5fd}
html.iwk-theme-dark .empty-state{color:rgba(255,255,255,.60)}

html[data-theme='dark'] body,html[data-theme='dark'] html{background:#2b2f36;color:#f3f4f6}
html[data-theme='dark'] .app-content-body{background:#2b2f36}
html[data-theme='dark'] .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
html[data-theme='dark'] .page-title{border-bottom:1px solid rgba(255,255,255,.10)}
html[data-theme='dark'] .page-title h1{color:#ffffff}
html[data-theme='dark'] .page-title p{color:rgba(255,255,255,.70)}
html[data-theme='dark'] .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.30)}
html[data-theme='dark'] .stat-card p{color:rgba(255,255,255,.72)}
html[data-theme='dark'] .stat-card h3{color:#ffffff}
html[data-theme='dark'] .stat-card span{color:rgba(255,255,255,.58)}
html[data-theme='dark'] .ranking-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.30)}
html[data-theme='dark'] .ranking-header{border-bottom-color:rgba(255,255,255,.10);background:#3a404a}
html[data-theme='dark'] .ranking-title{color:#ffffff}
html[data-theme='dark'] .ranking-subtitle{color:rgba(255,255,255,.70)}
html[data-theme='dark'] .ranking-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
html[data-theme='dark'] .ranking-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
html[data-theme='dark'] .ranking-table tbody tr:nth-child(odd){background:rgba(255,255,255,.04)}
html[data-theme='dark'] .ranking-table tbody tr:hover{background:rgba(255,255,255,.06)}
html[data-theme='dark'] .rank-number{background:rgba(255,255,255,.14);color:#ffffff}
html[data-theme='dark'] .ranking-table tbody tr:nth-child(1) .rank-number{background:rgba(245,158,11,.22);color:#fbbf24}
html[data-theme='dark'] .ranking-table tbody tr:nth-child(2) .rank-number{background:rgba(148,163,184,.20);color:#e5e7eb}
html[data-theme='dark'] .ranking-table tbody tr:nth-child(3) .rank-number{background:rgba(34,197,94,.20);color:#86efac}
html[data-theme='dark'] .heat-badge{background:rgba(59,130,246,.16);color:#93c5fd}
html[data-theme='dark'] .empty-state{color:rgba(255,255,255,.60)}
</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">

            <div class="stat-cards">
                <div class="stat-card">
                    <p>今日订单</p>
                    <h3><?= number_format($todaySummary['orders']); ?></h3>
                    <span>今日扣费：<?= number_format($todaySummary['fees'], 2); ?> 积分</span>
                </div>
                <div class="stat-card">
                    <p>昨日订单</p>
                    <h3><?= number_format($yesterdaySummary['orders']); ?></h3>
                    <span>昨日扣费：<?= number_format($yesterdaySummary['fees'], 2); ?> 积分</span>
                </div>
            </div>

            <div class="ranking-grid">
                <?php foreach ($rankingConfigs as $config): ?>
                    <div class="ranking-card">
                        <div class="ranking-header">
                            <div class="ranking-title"><?= htmlspecialchars($config['title']); ?></div>
                            <div class="ranking-subtitle"><?= htmlspecialchars($config['subtitle']); ?></div>
                        </div>

                        <?php if (empty($config['data'])): ?>
                            <div class="empty-state">暂无数据</div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="ranking-table">
                                    <thead>
                                        <tr>
                                            <th>排名</th>
                                            <th>商品名称</th>
                                            <th>订单量</th>
                                            <?php if ($config['showHeat']): ?>
                                                <th>热度指数</th>
                                            <?php endif; ?>
                                            <th>最新下单时间</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($config['data'] as $item): ?>
                                            <tr>
                                                <td data-label="排名"><span class="rank-number"><?= $item['rank']; ?></span></td>
                                                <td data-label="商品名称"><?= htmlspecialchars($item['name']); ?></td>
                                                <td data-label="订单量"><?= number_format($item['orders']); ?></td>
                                                <?php if ($config['showHeat']): ?>
                                                    <td data-label="热度指数"><span class="heat-badge"><?= $item['heat']; ?></span></td>
                                                <?php endif; ?>
                                                <td data-label="最新下单时间"><?= htmlspecialchars($item['latest']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once("lightyearfooter.php");
require_once("footer.php");
?>