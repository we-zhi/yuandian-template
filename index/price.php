<?php
$title = '商品列表';
require_once('headiwk.php');
@$userRate = floatval($userrow['addprice']);
$feeOptions = [
    ['value' => $userRate, 'label' => '当前费率 (' . $userRate . ')'],
    ['value' => 0.2, 'label' => '0.2'],
    ['value' => 0.25, 'label' => '0.25'],
    ['value' => 0.3, 'label' => '0.3'],
    ['value' => 0.35, 'label' => '0.35'],
    ['value' => 0.4, 'label' => '0.4'],
    ['value' => 0.45, 'label' => '0.45'],
    ['value' => 0.5, 'label' => '0.5'],
    ['value' => 0.55, 'label' => '0.55'],
    ['value' => 0.6, 'label' => '0.6'],
    ['value' => 0.65, 'label' => '0.65'],
    ['value' => 0.7, 'label' => '0.7'],
    ['value' => 0.75, 'label' => '0.75'],
    ['value' => 0.8, 'label' => '0.8'],
];

$limit = 20;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

$total = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_class WHERE status=1");
$totalPages = max(1, ceil($total / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

$categories = [];
$categoryMap = [];
$catQuery = $DB->query("SELECT id,name FROM qingka_wangke_fenlei ORDER BY sort ASC");
while ($catRow = $DB->fetch($catQuery)) {
    $categories[] = $catRow['name'];
    $categoryMap[$catRow['id']] = $catRow['name'];
}

$classData = [];
$classQuery = $DB->query("SELECT * FROM qingka_wangke_class WHERE status=1 ORDER BY fenlei ASC LIMIT {$limit} OFFSET {$offset}");
while ($row = $DB->fetch($classQuery)) {
    $classData[] = $row;
}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-header{display:flex;flex-direction:column;gap:8px;margin-bottom:20px;border-bottom:1px solid #eceff3;padding-bottom:14px}
.page-header h3{margin:0;font-size:24px;font-weight:600;color:#111827}
.page-header p{margin:0;font-size:14px;color:#6b7280}
.control-bar{display:flex;flex-wrap:nowrap;gap:12px;margin-bottom:16px;align-items:center}
.search-group{flex:1 1 auto;min-width:220px}
#priceApp{flex:0 0 auto;min-width:200px}
.action-group{flex:0 0 auto}
.terminal-input,.terminal-select{width:100%;padding:10px 16px;border:1px solid #e5e7eb;border-radius:3px;font-size:14px;background:#fff;transition:border .2s;white-space:nowrap}
.terminal-input:focus,.terminal-select:focus{outline:none;border-color:#2563eb}
#priceApp .el-select.terminal-select{background:transparent;border:none;padding:0}
.terminal-btn{padding:10px 18px;border:none;border-radius:3px;font-weight:600;color:#fff;cursor:pointer;box-shadow:0 8px 18px rgba(37,99,235,.15);transition:.2s}
.terminal-btn.export-btn{background:#2563eb}
.terminal-btn.export-btn:hover{transform:translateY(-1px);opacity:.95}
.category-tags{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
.category-tag{padding:6px 14px;border-radius:3px;background:#eef2ff;color:#3730a3;font-size:13px;font-weight:600}
.table-scroll-container{overflow-x:auto;border-radius:3px;border:1px solid #e5e7eb;background:#fff;box-shadow:0 4px 16px rgba(15,23,42,.05);scrollbar-width:none;-ms-overflow-style:none}
.table-scroll-container::-webkit-scrollbar{display:none}
.terminal-table{width:100%;border-collapse:collapse;min-width:800px}
.terminal-table th{background:#f8fafc;padding:14px;font-size:13px;font-weight:600;color:#6b7280;text-align:left;border-bottom:1px solid #e5e7eb;white-space:nowrap}
.terminal-table td{padding:14px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#1f2937;vertical-align:top}
.terminal-table .price{color:#e11d48;font-weight:600}
.table-empty{padding:60px 0;text-align:center;color:#94a3b8}
.pagination-container{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:16px;border-top:1px solid #eceff3}
.pagination-info{font-size:13px;color:#6b7280}
.pagination-controls{display:flex;align-items:center;gap:8px}
.pagination-btn{padding:6px 14px;border:1px solid #e5e7eb;border-radius:3px;background:#fff;color:#1f2937;font-weight:600}
.pagination-btn:disabled{opacity:.5;cursor:not-allowed}
.page-number{font-weight:600;color:#111827}

:root{--pr-dark-bg:#2f343c;--pr-dark-surface:#3a404a;--pr-dark-surface-2:#414957;--pr-dark-border-1:rgba(255,255,255,.10);--pr-dark-border-2:rgba(255,255,255,.08);--pr-dark-text:#e5e7eb;--pr-dark-text-strong:#ffffff;--pr-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--pr-dark-bg);color:var(--pr-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--pr-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--pr-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .page-header,
html[data-theme='dark'] .page-header{border-bottom:1px solid var(--pr-dark-border-1)}
html.iwk-theme-dark .page-header h3,
html[data-theme='dark'] .page-header h3{color:var(--pr-dark-text-strong)}
html.iwk-theme-dark .page-header p,
html[data-theme='dark'] .page-header p{color:var(--pr-dark-muted)}
html.iwk-theme-dark .terminal-input,
html.iwk-theme-dark .terminal-select,
html[data-theme='dark'] .terminal-input,
html[data-theme='dark'] .terminal-select{background:#2b2f36;border-color:var(--pr-dark-border-1);color:var(--pr-dark-text)}
html.iwk-theme-dark .terminal-input::placeholder,
html[data-theme='dark'] .terminal-input::placeholder{color:var(--pr-dark-muted)}
html.iwk-theme-dark #priceApp .el-select.terminal-select,
html[data-theme='dark'] #priceApp .el-select.terminal-select{background:transparent;border:none;padding:0}
html.iwk-theme-dark #priceApp .el-select.terminal-select .el-input__inner,
html[data-theme='dark'] #priceApp .el-select.terminal-select .el-input__inner{background:#2b2f36;border-color:var(--pr-dark-border-1);color:#ffffff}
html.iwk-theme-dark #priceApp .el-select.terminal-select .el-input__inner::placeholder,
html[data-theme='dark'] #priceApp .el-select.terminal-select .el-input__inner::placeholder{color:rgba(255,255,255,.75)}
html.iwk-theme-dark #priceApp .el-select.terminal-select .el-input__suffix,
html[data-theme='dark'] #priceApp .el-select.terminal-select .el-input__suffix{color:rgba(255,255,255,.85)}
html.iwk-theme-dark #priceApp .el-select.terminal-select .el-select__caret,
html[data-theme='dark'] #priceApp .el-select.terminal-select .el-select__caret{color:rgba(255,255,255,.85)}
html.iwk-theme-dark #priceApp .el-select.terminal-select .el-input.is-focus .el-input__inner,
html[data-theme='dark'] #priceApp .el-select.terminal-select .el-input.is-focus .el-input__inner{border-color:rgba(37,99,235,.45)}
html.iwk-theme-dark .terminal-btn.export-btn,
html[data-theme='dark'] .terminal-btn.export-btn{background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:#93c5fd;box-shadow:none}
html.iwk-theme-dark .terminal-btn.export-btn:hover,
html[data-theme='dark'] .terminal-btn.export-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);transform:none;opacity:1}
html.iwk-theme-dark .category-tag,
html[data-theme='dark'] .category-tag{background:rgba(37,99,235,.12);color:#a5b4fc;border:1px solid rgba(37,99,235,.25)}
html.iwk-theme-dark .table-scroll-container,
html[data-theme='dark'] .table-scroll-container{background:rgba(255,255,255,.04);border-color:var(--pr-dark-border-1);box-shadow:0 4px 16px rgba(0,0,0,.18)}
html.iwk-theme-dark .terminal-table th,
html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--pr-dark-border-1);color:var(--pr-dark-muted)}
html.iwk-theme-dark .terminal-table td,
html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--pr-dark-border-2);color:var(--pr-dark-text)}
html.iwk-theme-dark .terminal-table .price,
html[data-theme='dark'] .terminal-table .price{color:#fb7185}
html.iwk-theme-dark .table-empty,
html[data-theme='dark'] .table-empty{color:var(--pr-dark-muted)}
html.iwk-theme-dark .pagination-container,
html[data-theme='dark'] .pagination-container{border-top:1px solid var(--pr-dark-border-2)}
html.iwk-theme-dark .pagination-info,
html[data-theme='dark'] .pagination-info{color:var(--pr-dark-muted)}
html.iwk-theme-dark .page-number,
html[data-theme='dark'] .page-number{color:var(--pr-dark-text-strong)}
html.iwk-theme-dark .pagination-btn,
html[data-theme='dark'] .pagination-btn{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .pagination-btn:disabled,
html[data-theme='dark'] .pagination-btn:disabled{opacity:.45}

html.iwk-theme-dark .price-select-dropdown.el-select-dropdown,
html[data-theme='dark'] .price-select-dropdown.el-select-dropdown{background:var(--pr-dark-surface);border-color:var(--pr-dark-border-1)}
html.iwk-theme-dark .price-select-dropdown .el-select-dropdown__item,
html[data-theme='dark'] .price-select-dropdown .el-select-dropdown__item{color:var(--pr-dark-text)}
html.iwk-theme-dark .price-select-dropdown .el-select-dropdown__item.hover,
html.iwk-theme-dark .price-select-dropdown .el-select-dropdown__item:hover,
html[data-theme='dark'] .price-select-dropdown .el-select-dropdown__item.hover,
html[data-theme='dark'] .price-select-dropdown .el-select-dropdown__item:hover{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .price-select-dropdown .el-select-dropdown__item.selected,
html[data-theme='dark'] .price-select-dropdown .el-select-dropdown__item.selected{color:#93c5fd}
html.iwk-theme-dark .price-select-dropdown .popper__arrow,
html.iwk-theme-dark .price-select-dropdown .popper__arrow::after,
html[data-theme='dark'] .price-select-dropdown .popper__arrow,
html[data-theme='dark'] .price-select-dropdown .popper__arrow::after{border-bottom-color:var(--pr-dark-surface)!important;border-top-color:var(--pr-dark-surface)!important}
@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .control-bar{flex-direction:column}
    .search-group,#priceApp,.action-group{width:100%}
    .terminal-btn{width:100%}
    .category-tag{flex:1 1 calc(50% - 10px);text-align:center}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">
            <div class="control-bar">
                <div class="search-group">
                    <input type="text" id="searchkeyword" class="terminal-input" placeholder="输入关键词进行筛选">
                </div>
                <div id="priceApp">
                    <el-select v-model="selectedRate" filterable placeholder="选择费率" @change="updatePrices" class="terminal-select" popper-class="price-select-dropdown">
                        <el-option
                            v-for="item in feeRates"
                            :key="item.value"
                            :label="item.label"
                            :value="item.value">
                        </el-option>
                    </el-select>
                </div>
                <div class="action-group">
                    <button id="daochubtn" class="terminal-btn export-btn">导出当前价格表</button>
                </div>
            </div>
            <div class="table-scroll-container">
                <?php if (empty($classData)) { ?>
                    <div class="table-empty">暂无商品数据</div>
                <?php } else { ?>
                    <table class="terminal-table" id="priceTable">
                        <thead>
                            <tr>
                                <th scope="col">所在分类</th>
                                <th scope="col">课程名称</th>
                                <th scope="col">价格</th>
                                <th scope="col">课程说明</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($classData as $item) {
                            $fenleiName = $categoryMap[$item['fenlei']] ?? '未知分类';
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fenleiName); ?></td>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td class="price" data-base-price="<?php echo $item['price']; ?>"><?php echo number_format($item['price'] * $userrow['addprice'], 2); ?></td>
                                <td><?php echo htmlspecialchars($item['content']); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
            <div class="pagination-container" <?php if ($total <= $limit) echo 'style="display:none"';?>>
                <div class="pagination-info">
                    共 <?php echo $total; ?> 条记录
                </div>
                <div class="pagination-controls">
                    <button class="pagination-btn" <?php if ($page<=1) echo 'disabled';?> onclick="location.href='?page=<?php echo max(1, $page-1); ?>'">上一页</button>
                    <span class="page-number"><?php echo $page; ?> / <?php echo $totalPages; ?></span>
                    <button class="pagination-btn" <?php if ($page>=$totalPages) echo 'disabled';?> onclick="location.href='?page=<?php echo min($totalPages, $page+1); ?>'">下一页</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once("lightyearfooter.php");
require_once("footer.php");
?>
<script src="../assets/js/xlsx.full.min.js"></script>
<script>
$(document).ready(function() {
    $("#searchkeyword").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#priceTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    $('#daochubtn').click(function() {
        var keyword = $("#searchkeyword").val() || "全部";
        var fileName = keyword + "项目价格表.xlsx";
        var wb = XLSX.utils.table_to_book(document.getElementById('priceTable'), {sheet:"商品价格表"});
        XLSX.writeFile(wb, fileName);
    });
});

new Vue({
    el: '#priceApp',
    data: {
        selectedRate: <?php echo $userrow['addprice']; ?>,
        feeRates: [
            { value: <?php echo $userrow['addprice']; ?>, label: '当前费率 (<?php echo $userrow['addprice']; ?>)' },
            { value: 0.2, label: '0.2' },
            { value: 0.25, label: '0.25' },
            { value: 0.3, label: '0.3' },
            { value: 0.35, label: '0.35' },
            { value: 0.4, label: '0.4' },
            { value: 0.45, label: '0.45' },
            { value: 0.5, label: '0.5' },
            { value: 0.55, label: '0.55' },
            { value: 0.6, label: '0.6' },
            { value: 0.65, label: '0.65' },
            { value: 0.7, label: '0.7' },
            { value: 0.75, label: '0.75' },
            { value: 0.8, label: '0.8' }
        ]
    },
    methods: {
        updatePrices() {
            var rate = parseFloat(this.selectedRate);
            $('#priceTable tbody tr').each(function() {
                var basePrice = parseFloat($(this).find('.price').data('base-price'));
                var newPrice = (basePrice * rate).toFixed(2);
                $(this).find('.price').text(newPrice);
            });
        }
    }
});
</script>