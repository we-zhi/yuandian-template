<?php
$mod = 'blank';
$title = '支付列表';
require_once('headiwk.php');
if ($userrow['uid'] != 1) {
    alert("你来错地方了", "index.php");
}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body,.help-card,.real-content-wrapper{scrollbar-width:none;-ms-overflow-style:none}
.app-content-body::-webkit-scrollbar,
.help-card::-webkit-scrollbar,
.real-content-wrapper::-webkit-scrollbar{width:0;height:0}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:3px;padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:12px 0 4px;font-size:28px;font-weight:600;color:#1f2d3d}
.stat-card span{color:#9ca3af;font-size:12px}
.filters-card{background:transparent;border:0;padding:0;margin-bottom:16px}
.filters-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.filter-item label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.filter-item input,.filter-item select{width:100%;border:1px solid #dcdfe6;border-radius:3px;padding:10px 12px;font-size:13px}
.table-card{background:transparent;border:none;border-radius:3px;box-shadow:none;padding:0;margin:0}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #eceff3}
.table-heading h3{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.table-actions{display:flex;gap:12px;flex-wrap:wrap}
.table-actions .el-button{border-radius:3px;padding:9px 18px;font-weight:600}
.table-actions .el-button--success{background:#10b981;border-color:#10b981;color:#fff}
.table-actions .el-button--info{background:#334155;border-color:#334155;color:#fff}
.table-actions .el-button--success:hover,
.table-actions .el-button--info:hover{opacity:.9}
.table-wrapper{background:transparent;border:none;border-radius:3px;padding:0;margin:0;overflow-x:auto;scrollbar-width:none;-ms-overflow-style:none}
.table-wrapper::-webkit-scrollbar{display:none}
.table-wrapper .layui-table-view{min-width:720px;scrollbar-width:none;-ms-overflow-style:none}
.table-wrapper .layui-table-view::-webkit-scrollbar{display:none}
.layui-table-view{border:none}
.layui-table-header{border-bottom:1px solid #e5e7eb}
.layui-table th{background:#f8f9fb;font-weight:600;color:#4b5563}
.layui-table td{color:#374151}
.empty-placeholder{padding:30px 0;text-align:center;color:#9ca3af;font-size:13px}
@media(max-width:768px){
    .table-heading{flex-direction:column;align-items:flex-start;gap:12px}
    .table-actions{width:100%}
    .table-actions .el-button{flex:1;text-align:center}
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
 html.iwk-theme-dark .table-heading h3{color:#ffffff}
 html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .filter-item label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .filter-item input,
 html.iwk-theme-dark .filter-item select{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .filter-item input::placeholder{color:rgba(255,255,255,.45)}

 html.iwk-theme-dark .table-wrapper{background:#343a43;border:1px solid rgba(255,255,255,.10);border-radius:3px}
 html.iwk-theme-dark .layui-table-view{background:#343a43;color:#e5e7eb}
 html.iwk-theme-dark .layui-table-header{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .layui-table th{background:#3a404a!important;color:#e5e7eb!important}
 html.iwk-theme-dark .layui-table td{background:#343a43!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.08)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-main .layui-table tr:hover>td,
 html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr:hover>td,
 html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table-hover>td{background:rgba(255,255,255,.06)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-main .layui-table tr.layui-table-even>td,
 html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr.layui-table-even>td{background:rgba(255,255,255,.04)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-main .layui-table tbody tr:nth-child(even)>td{background:rgba(255,255,255,.04)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-main .layui-table tbody tr:nth-child(even):hover>td{background:rgba(255,255,255,.06)!important}
 html.iwk-theme-dark .layui-table-page{background:#343a43;border-top:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .layui-table-page a,
 html.iwk-theme-dark .layui-table-page span{color:rgba(255,255,255,.75)}
 html.iwk-theme-dark .layui-laypage a,
 html.iwk-theme-dark .layui-laypage span{background:transparent!important;border-color:rgba(255,255,255,.12)!important;color:rgba(255,255,255,.75)!important}
 html.iwk-theme-dark .layui-laypage .layui-laypage-curr .layui-laypage-em{background:rgba(64,158,255,.14)!important}
 html.iwk-theme-dark .layui-laypage a:hover{border-color:rgba(255,255,255,.22)!important;color:#ffffff!important}

 html.iwk-theme-dark .el-button--primary,
 html.iwk-theme-dark .el-button--success,
 html.iwk-theme-dark .el-button--danger,
 html.iwk-theme-dark .el-button--info,
 html.iwk-theme-dark .btn,
 html.iwk-theme-dark .layui-btn{color:#ffffff!important}

 html.iwk-theme-dark .table-wrapper .layui-table-patch{background:#343a43!important;border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-fixed,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r{background:#343a43!important}
 html.iwk-theme-dark .table-wrapper .layui-table-fixed .layui-table-header,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l .layui-table-header,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r .layui-table-header{background:#3a404a!important;border-bottom-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-fixed .layui-table-body,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l .layui-table-body,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r .layui-table-body{background:#343a43!important}
 html.iwk-theme-dark .table-wrapper .layui-table-fixed .layui-table td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l .layui-table td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r .layui-table td{background:#343a43!important}
 html.iwk-theme-dark .table-wrapper .layui-table-fixed .layui-table-hover>td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l .layui-table-hover>td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r .layui-table-hover>td{background:rgba(255,255,255,.06)!important}

 html.iwk-theme-dark .table-wrapper .layui-table-box,
 html.iwk-theme-dark .table-wrapper .layui-table-header,
 html.iwk-theme-dark .table-wrapper .layui-table-body,
 html.iwk-theme-dark .table-wrapper .layui-table-main,
 html.iwk-theme-dark .table-wrapper .layui-table-view,
 html.iwk-theme-dark .table-wrapper .layui-table-page{background:#343a43!important}

 html.iwk-theme-dark .table-wrapper .layui-table-header th,
 html.iwk-theme-dark .table-wrapper .layui-table-header th *{background:#3a404a!important;color:#e5e7eb!important}

 html.iwk-theme-dark .table-wrapper .layui-table td,
 html.iwk-theme-dark .table-wrapper .layui-table td *,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed td *,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-l td *,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r td,
 html.iwk-theme-dark .table-wrapper .layui-table-fixed-r td *{color:#e5e7eb!important}

 html.iwk-theme-dark .table-wrapper .layui-table tbody tr,
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr td{background:#343a43!important}
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr.layui-table-even,
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr.layui-table-even td{background:rgba(255,255,255,.04)!important}
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr:hover,
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr:hover td,
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr.layui-table-hover,
 html.iwk-theme-dark .table-wrapper .layui-table tbody tr.layui-table-hover td{background:rgba(255,255,255,.06)!important}

 html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage a,
 html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage span{background:transparent!important}
 html.iwk-theme-dark .table-wrapper .layui-table-page input,
 html.iwk-theme-dark .table-wrapper .layui-table-page select{
     background:#2b2f36!important;
     border-color:rgba(255,255,255,.14)!important;
     color:#ffffff!important;
 }

 html.iwk-theme-dark .table-wrapper .layui-form-checkbox,
 html.iwk-theme-dark .table-wrapper .layui-form-checkbox i{
     border-color:rgba(255,255,255,.22)!important;
     background:transparent!important;
 }
 html.iwk-theme-dark .table-wrapper .layui-form-checked i,
 html.iwk-theme-dark .table-wrapper .layui-form-checked span{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.45)!important;color:#ffffff!important}

 html.iwk-theme-dark .layui-laydate,
 html.iwk-theme-dark .layui-laydate-main,
 html.iwk-theme-dark .layui-laydate-content,
 html.iwk-theme-dark .layui-laydate-list{background:#343a43!important;color:#e5e7eb!important;border-color:rgba(255,255,255,.12)!important}
 html.iwk-theme-dark .layui-laydate-header{border-bottom-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-laydate-header i,
 html.iwk-theme-dark .layui-laydate-header span{color:#e5e7eb!important}
 html.iwk-theme-dark .layui-laydate-content th{color:rgba(255,255,255,.72)!important}
 html.iwk-theme-dark .layui-laydate-content td{color:#e5e7eb!important}
 html.iwk-theme-dark .layui-laydate-content td.laydate-disabled{color:rgba(255,255,255,.28)!important}
 html.iwk-theme-dark .layui-laydate-content td:hover,
 html.iwk-theme-dark .layui-laydate-list li:hover,
 html.iwk-theme-dark .layui-laydate-content td.laydate-selected,
 html.iwk-theme-dark .layui-laydate-content td.laydate-selected:hover{background:rgba(255,255,255,.08)!important;color:#ffffff!important}
 html.iwk-theme-dark .layui-laydate-content td.laydate-day-mark::after{background:rgba(64,158,255,.35)!important}
 html.iwk-theme-dark .layui-laydate-content td.laydate-selected .laydate-day-mark::after{background:rgba(64,158,255,.45)!important}
 html.iwk-theme-dark .layui-laydate-content td.layui-this{background:rgba(64,158,255,.18)!important;color:#ffffff!important}
 html.iwk-theme-dark .layui-laydate-footer{border-top-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .laydate-footer-btns span,
 html.iwk-theme-dark .layui-laydate-footer span[lay-type]{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:#ffffff!important;
 }
 html.iwk-theme-dark .laydate-footer-btns span:hover,
 html.iwk-theme-dark .layui-laydate-footer span[lay-type]:hover{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
 }
 html.iwk-theme-dark .laydate-footer-btns .laydate-btns-clear,
 html.iwk-theme-dark .laydate-footer-btns .laydate-btns-now{
     background:rgba(144,147,153,.12)!important;
     border-color:rgba(144,147,153,.35)!important;
 }

 html.iwk-theme-dark .laydate-footer-btns .laydate-btns-confirm,
 html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns .laydate-btns-confirm,
 html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns span.laydate-btns-confirm{
     background:rgba(64,158,255,.18)!important;
     border:1px solid rgba(64,158,255,.5)!important;
     color:#ffffff!important;
 }

 html.iwk-theme-dark .table-wrapper .layui-table-view{border:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-header{border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .table-wrapper .layui-table th,
 html.iwk-theme-dark .table-wrapper .layui-table td{
     border-color:rgba(255,255,255,.08)!important;
 }
 html.iwk-theme-dark .table-wrapper .layui-table-grid-down{border-top-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .table-wrapper .layui-table-body .layui-table-cell{border-color:rgba(255,255,255,.08)!important}

 html.iwk-theme-dark .table-wrapper .layui-table tr[style*="background"],
 html.iwk-theme-dark .table-wrapper .layui-table td[style*="background"],
 html.iwk-theme-dark .table-wrapper .layui-table th[style*="background"]{background:#343a43!important}
 html.iwk-theme-dark .table-wrapper .layui-table tr.layui-table-hover[style*="background"],
 html.iwk-theme-dark .table-wrapper .layui-table tr:hover[style*="background"],
 html.iwk-theme-dark .table-wrapper .layui-table tr.layui-table-hover td[style*="background"],
 html.iwk-theme-dark .table-wrapper .layui-table tr:hover td[style*="background"]{background:rgba(255,255,255,.06)!important}

 .table-wrapper .layui-table-body{-ms-overflow-style:none;scrollbar-width:none}
 .table-wrapper .layui-table-body::-webkit-scrollbar{width:0;height:0}
</style>

<div class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper">

      <div class="filters-card">
        <div class="filters-grid">
          <div class="filter-item">
            <label>关键词（订单 / 商品 / IP）</label>
            <input type="text" id="filterKeyword" placeholder="输入订单号、商品名称或 IP">
          </div>
          <div class="filter-item">
            <label>支付状态</label>
            <select id="filterStatus">
              <option value="">全部</option>
              <option value="已支付">已支付</option>
              <option value="未支付">未支付</option>
            </select>
          </div>
        </div>
      </div>

      <div class="table-card">
        <div class="table-heading">
          <h3>支付流水列表</h3>
          <div class="table-actions">
            <button class="el-button el-button--success" id="searchBtn">检索</button>
            <button class="el-button el-button--info" id="resetBtn">重置</button>
          </div>
        </div>
        <div class="table-wrapper">
          <table class="layui-hide" id="paylist" lay-filter="paylistFilter"></table>
        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script>
layui.use(['table'], function(){
  var table = layui.table;
  var currentFilters = {
    keyword: '',
    paystatus: ''
  };

  function ensureDarkForceCss(){
    try {
      var isDark = document.documentElement && document.documentElement.classList && document.documentElement.classList.contains('iwk-theme-dark');
      var id = 'iwk-paylist-dark-force';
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
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr:hover>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table .layui-table-hover>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr.layui-table-hover>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table td .layui-table-cell{background:transparent!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr:hover td .layui-table-cell{background:transparent!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table .layui-table-hover td .layui-table-cell{background:transparent!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr.layui-bg-gray>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tbody tr:nth-child(even)>td{background-color:#363c45!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tbody tr:nth-child(even):hover>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table td{border-right-color:rgba(255,255,255,.08)!important;border-left-color:rgba(255,255,255,.08)!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table th{border-right-color:rgba(255,255,255,.10)!important;border-left-color:rgba(255,255,255,.10)!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table td,html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table th{background-color:#343a43!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr:hover>td,html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table .layui-table-hover>td,html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr.layui-table-hover>td{background-color:#3a404a!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table tr:hover td .layui-table-cell,html.iwk-theme-dark .table-wrapper .layui-table-view .layui-table .layui-table-hover td .layui-table-cell{background-color:transparent!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage-btn{background-color:rgba(64,158,255,.18)!important;border:1px solid rgba(64,158,255,.5)!important;color:#ffffff!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage-btn:hover{background-color:rgba(64,158,255,.24)!important;border-color:rgba(64,158,255,.65)!important;color:#ffffff!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage-btn:active{background-color:rgba(64,158,255,.30)!important;border-color:rgba(64,158,255,.75)!important;color:#ffffff!important;}',
        'html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage-btn[disabled],html.iwk-theme-dark .table-wrapper .layui-table-page .layui-laypage-btn.layui-disabled{background-color:rgba(255,255,255,.06)!important;border-color:rgba(255,255,255,.10)!important;color:rgba(255,255,255,.35)!important;}',
        'html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns span,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns a,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns button{background-color:rgba(144,147,153,.12)!important;border:1px solid rgba(144,147,153,.35)!important;color:#fff!important;}',
        'html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns span:hover,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns a:hover,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns button:hover{background-color:rgba(144,147,153,.18)!important;border-color:rgba(144,147,153,.5)!important;color:#fff!important;}',
        'html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns .laydate-btns-confirm,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns span.laydate-btns-confirm,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns a.laydate-btns-confirm,html.iwk-theme-dark .layui-laydate-footer .laydate-footer-btns button.laydate-btns-confirm{background-color:rgba(64,158,255,.18)!important;border:1px solid rgba(64,158,255,.5)!important;color:#fff!important;}',
        'html.iwk-theme-dark .layui-laydate-footer span[lay-type="confirm"],html.iwk-theme-dark .layui-laydate-footer a[lay-type="confirm"],html.iwk-theme-dark .layui-laydate-footer button[lay-type="confirm"],html.iwk-theme-dark .layui-laydate-footer span[lay-type="confirm"]:hover,html.iwk-theme-dark .layui-laydate-footer a[lay-type="confirm"]:hover,html.iwk-theme-dark .layui-laydate-footer button[lay-type="confirm"]:hover{background-color:rgba(64,158,255,.18)!important;border:1px solid rgba(64,158,255,.5)!important;color:#fff!important;}'
      ].join('\n');
    } catch (e) {}
  }

  function applyFilters(){
    currentFilters.keyword = document.getElementById('filterKeyword').value.trim();
    currentFilters.paystatus = document.getElementById('filterStatus').value;
    table.reload('paylistTable', {
      where: currentFilters,
      page: {curr: 1}
    });
  }

  document.getElementById('searchBtn').addEventListener('click', applyFilters);
  document.getElementById('resetBtn').addEventListener('click', function(){
    document.getElementById('filterKeyword').value = '';
    document.getElementById('filterStatus').value = '';
    applyFilters();
  });

  var inst = table.render({
    elem: '#paylist',
    id: 'paylistTable',
    url:'../apisub.php?act=paylist',
    where: currentFilters,
    response: {
      statusCode: 1
    },
    parseData: function(res){
      updateStats(res);
      return {
        "code": "1",
        "msg": "",
        "count": res.count,
        "data": res.data
      };
    },
    cols: [[
      {type: 'checkbox', fixed: 'left'},
      {field: 'oid', title: 'ID', width: 80, sort: true},
      {field: 'out_trade_no', title: '订单ID', width: 200},
      {field: 'uid', title: '用户UID', width: 100},
      {field: 'name', title: '商品名称', width: 180},
      {field: 'type', title: '支付方式', width: 120},
      {field: 'addtime', title: '订单创建时间', width: 200},
      {field: 'endtime', title: '支付时间', width: 200},
      {field: 'ip', title: '操作IP', width: 150},
      {field: 'status', title: '支付状态', width: 120, sort: true}
    ]],
    theme: '#2563eb',
    even: true,
    page: true,
    limits: [30, 50, 100],
    limit: 15,
    done: function(){
      try { setTimeout(ensureDarkForceCss, 0); } catch (e) {}
    }
  });

  ensureDarkForceCss();
  try {
    var mo = new MutationObserver(function(){
      ensureDarkForceCss();
    });
    mo.observe(document.documentElement, {attributes:true, attributeFilter:['class']});
  } catch (e) {}

  function updateStats(res){
    var totalEl = document.getElementById('stat-total-orders');
    var amountEl = document.getElementById('stat-total-amount');
    if(!res || !Array.isArray(res.data)) {
      if (totalEl) totalEl.innerText = 0;
      if (amountEl) amountEl.innerText = '0.00';
      return;
    }
    var total = res.count || res.data.length;
    var amount = res.data.reduce(function(sum, item){
      var price = parseFloat(item.money || item.price || 0);
      return sum + (isNaN(price) ? 0 : price);
    }, 0);
    if (totalEl) totalEl.innerText = total;
    if (amountEl) amountEl.innerText = amount.toFixed(2);
  }
});
</script>