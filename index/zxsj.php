<?php
$mod='blank';
$title='最新上架';
require_once('headiwk.php');
$limit = 20;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;
$total = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_class WHERE status=1");
$totalPages = max(1, ceil($total / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}
$items = [];
$query = $DB->query("SELECT * FROM qingka_wangke_class WHERE status=1 ORDER BY addtime DESC LIMIT {$limit} OFFSET {$offset}");
while ($row = $DB->fetch($query)) {
    $items[] = $row;
}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#0f172a;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px;display:flex;flex-direction:column;gap:24px}
.section-card{border:1px solid #e5e7eb;border-radius:3px;padding:20px;background:linear-gradient(135deg,rgba(241,245,249,.9),#fff)}
.section-title{font-size:20px;font-weight:600;margin:0;color:#0f172a}
.notice{font-size:14px;line-height:1.8;color:#475569;background:rgba(59,130,246,.08);border-radius:3px;padding:18px;border:1px solid rgba(59,130,246,.2)}
.action-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
:root{--zxsj-primary:#2563eb;--zxsj-dark-bg:#2f343c;--zxsj-dark-surface:#3a404a;--zxsj-dark-border-1:rgba(255,255,255,.10);--zxsj-dark-border-2:rgba(255,255,255,.08);--zxsj-dark-text:#e5e7eb;--zxsj-dark-text-strong:#ffffff;--zxsj-dark-muted:rgba(229,231,235,.65)}
.primary-btn{padding:10px 18px;border-radius:3px;font-weight:600;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--zxsj-primary)}
.primary-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);transform:none;opacity:1}
.table-section{border:none;border-radius:0;background:transparent;box-shadow:none;padding:0}
.table-scroll{overflow-x:auto;scrollbar-width:none;-ms-overflow-style:none}
.table-scroll::-webkit-scrollbar{display:none}
.terminal-table{width:100%;border-collapse:collapse;min-width:800px}
.terminal-table th{background:#f8fafc;padding:12px;font-size:13px;font-weight:600;color:#475569;text-align:left;border-bottom:1px solid #e5e7eb}
.terminal-table td{padding:12px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#1f2937}
.pagination-container{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:18px}
.pagination-info{font-size:13px;color:#6b7280}
.pagination-controls{display:flex;gap:8px}
.pagination-btn{padding:6px 14px;border-radius:3px;font-weight:600;cursor:pointer;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--zxsj-primary);box-shadow:none;text-shadow:none;transition:.2s}
.pagination-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.pagination-btn:disabled{opacity:.5;cursor:not-allowed}

html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--zxsj-dark-bg);color:var(--zxsj-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--zxsj-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--zxsj-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .table-section,
html[data-theme='dark'] .table-section{background:transparent;border:none;box-shadow:none}
html.iwk-theme-dark .terminal-table th,
html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--zxsj-dark-border-1);color:var(--zxsj-dark-muted)}
html.iwk-theme-dark .terminal-table td,
html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--zxsj-dark-border-2);color:var(--zxsj-dark-text)}
html.iwk-theme-dark .pagination-info,
html[data-theme='dark'] .pagination-info{color:var(--zxsj-dark-muted)}
html.iwk-theme-dark .pagination-controls span,
html[data-theme='dark'] .pagination-controls span{color:var(--zxsj-dark-text-strong)}
html.iwk-theme-dark .pagination-btn,
html[data-theme='dark'] .pagination-btn{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .pagination-btn:hover,
html[data-theme='dark'] .pagination-btn:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}
html.iwk-theme-dark .primary-btn,
html[data-theme='dark'] .primary-btn{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .primary-btn:hover,
html[data-theme='dark'] .primary-btn:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .action-bar{flex-direction:column}
    .primary-btn{width:100%}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">
            <div class="table-section">
                <div class="table-scroll">
                    <table class="terminal-table" id="latestTable">
                        <thead>
                            <tr>
                                <th>上架时间</th>
                                <th>分类ID</th>
                                <th>CID</th>
                                <th>课程名称</th>
                                <th>我的价格</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)) { ?>
                                <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:30px 0;">暂无上架记录</td></tr>
                            <?php } else { foreach ($items as $rs) { ?>
                                <tr>
                                    <td><?=htmlspecialchars($rs['addtime']);?></td>
                                    <td><?=htmlspecialchars($rs['fenlei']);?></td>
                                    <td><?=htmlspecialchars($rs['cid']);?></td>
                                    <td><?=htmlspecialchars($rs['name']);?></td>
                                    <td><?=number_format($rs['price']*$userrow['addprice'],2);?></td>
                                </tr>
                            <?php }} ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-container" <?php if ($total <= $limit) echo 'style="display:none"';?>>
                    <div class="pagination-info">共 <?=$total;?> 条记录</div>
                    <div class="pagination-controls">
                        <button class="pagination-btn" onclick="location.href='?page=1'" <?=$page<=1?'disabled':'';?>>首页</button>
                        <button class="pagination-btn" onclick="location.href='?page=<?=max(1,$page-1);?>'" <?=$page<=1?'disabled':'';?>>上一页</button>
                        <span style="align-self:center;font-weight:600;"><?=$page;?> / <?=$totalPages;?></span>
                        <button class="pagination-btn" onclick="location.href='?page=<?=min($totalPages,$page+1);?>'" <?=$page>=$totalPages?'disabled':'';?>>下一页</button>
                        <button class="pagination-btn" onclick="location.href='?page=<?=$totalPages;?>'" <?=$page>=$totalPages?'disabled':'';?>>尾页</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once("lightyearfooter.php");?> 
<?php require_once("footer.php");?>
<script src="../assets/js/xlsx.full.min.js"></script>
<script>
var exportBtn = document.getElementById('exportBtn');
if (exportBtn) {
    exportBtn.addEventListener('click', function() {
        var fileName = "最新上架项目.xlsx";
        var table = document.getElementById('latestTable');
        var wb = XLSX.utils.table_to_book(table, {sheet:"最新上架"});
        XLSX.writeFile(wb, fileName);
    });
}
</script>