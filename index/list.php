<?php
$mod='blank';
$title='订单列表';
$nsgsb='123';
require_once('headiwk.php');
?>
<style>
:root{
  --radius-base:3px;
  --primary:#2563eb;
  --primary-rgb:37,99,235;
  --text-dark:#1f2d3d;
  --text-muted:#6b7280;
  --bg:#f5f5f5;
  --card:#fff;
  --shadow:0 25px 65px rgba(15,23,42,.08);
}

 html.iwk-theme-dark .order-page,
 html[data-theme='dark'] .order-page{
   --bg:#2b2f36;
   --card:#313640;
   --text-dark:#e5e7eb;
   --text-muted:#9ca3af;
 }

 html.iwk-theme-dark .order-page,
 html[data-theme='dark'] .order-page{
   color: rgba(255,255,255,.92);
 }
 html.iwk-theme-dark .order-page p,
 html[data-theme='dark'] .order-page p,
 html.iwk-theme-dark .order-page span,
 html[data-theme='dark'] .order-page span,
 html.iwk-theme-dark .order-page div,
 html[data-theme='dark'] .order-page div,
 html.iwk-theme-dark .order-page td,
 html[data-theme='dark'] .order-page td,
 html.iwk-theme-dark .order-page th,
 html[data-theme='dark'] .order-page th,
 html.iwk-theme-dark .order-page li,
 html[data-theme='dark'] .order-page li,
 html.iwk-theme-dark .order-page label,
 html[data-theme='dark'] .order-page label,
 html.iwk-theme-dark .order-page strong,
 html[data-theme='dark'] .order-page strong,
 html.iwk-theme-dark .order-page b,
 html[data-theme='dark'] .order-page b,
 html.iwk-theme-dark .order-page em,
 html[data-theme='dark'] .order-page em{
   color: rgba(255,255,255,.92);
 }
 html.iwk-theme-dark .order-page .el-button,
 html[data-theme='dark'] .order-page .el-button,
 html.iwk-theme-dark .order-page .el-button *,
 html[data-theme='dark'] .order-page .el-button *,
 html.iwk-theme-dark .order-page span.el-button,
 html[data-theme='dark'] .order-page span.el-button{
   color: inherit;
 }
 html.iwk-theme-dark .order-page a,
 html[data-theme='dark'] .order-page a{
   color: rgba(255,255,255,.92);
 }
 html.iwk-theme-dark .order-page .order-progress__value,
 html[data-theme='dark'] .order-page .order-progress__value{
   color:#000 !important;
 }

 html.iwk-theme-dark .layui-layer,
 html[data-theme='dark'] .layui-layer{
   background:#2f3540 !important;
   color:rgba(255,255,255,.92) !important;
 }
 html.iwk-theme-dark .layui-layer-title,
 html[data-theme='dark'] .layui-layer-title{
   background:#2b2f36 !important;
   color:rgba(255,255,255,.92) !important;
   border-bottom:1px solid rgba(148,163,184,.18) !important;
 }
 html.iwk-theme-dark .layui-layer-content,
 html[data-theme='dark'] .layui-layer-content{
   background:#2f3540 !important;
   color:rgba(255,255,255,.92) !important;
 }
 html.iwk-theme-dark .layui-layer-setwin a,
 html[data-theme='dark'] .layui-layer-setwin a{
   filter: invert(1) hue-rotate(180deg);
 }
 html.iwk-theme-dark .layui-layer-btn,
 html[data-theme='dark'] .layui-layer-btn{
   background:#2f3540 !important;
   border-top:1px solid rgba(148,163,184,.18) !important;
 }

 .order-page .el-button,
 .order-page .el-button.el-button--default,
 .order-page .el-button.el-button--text,
 .order-page span.el-button{
   --btn-rgb: var(--primary-rgb);
   background: rgba(var(--btn-rgb), .12) !important;
   border: 1px solid rgba(var(--btn-rgb), .35) !important;
   color: rgb(var(--btn-rgb)) !important;
   border-radius: 3px !important;
   box-shadow: none !important;
 }
 .order-page span.el-button{
   cursor:pointer;
   display:inline-flex;
   align-items:center;
   justify-content:center;
 }
 .order-page .el-button:not(.is-disabled):hover,
 .order-page .el-button:not(.is-disabled):focus,
 .order-page span.el-button:hover,
 .order-page span.el-button:focus{
   background: rgba(var(--btn-rgb), .18) !important;
   border-color: rgba(var(--btn-rgb), .50) !important;
 }
 .order-page .el-button:active,
 .order-page span.el-button:active{
   box-shadow: none !important;
 }
 .order-page .el-button.is-disabled,
 .order-page span.el-button.is-disabled{
   opacity: .6;
 }

 .order-page .el-button--primary{ --btn-rgb: 37,99,235; }
 .order-page .el-button--success{ --btn-rgb: 22,163,74; }
 .order-page .el-button--warning{ --btn-rgb: 245,158,11; }
 .order-page .el-button--danger{ --btn-rgb: 239,68,68; }
 .order-page .el-button--info{ --btn-rgb: 107,114,128; }
 .order-page .el-button--default{ --btn-rgb: 100,116,139; }

 .order-page .table-pagination .pagination > li > a,
 .order-page .table-pagination .pagination > li > span{
   background: rgba(var(--primary-rgb), .12) !important;
   border: 1px solid rgba(var(--primary-rgb), .35) !important;
   color: rgb(var(--primary-rgb)) !important;
   border-radius: 3px !important;
   box-shadow: none !important;
 }
 .order-page .table-pagination .pagination > li > a:hover,
 .order-page .table-pagination .pagination > li > span:hover{
   background: rgba(var(--primary-rgb), .18) !important;
   border-color: rgba(var(--primary-rgb), .50) !important;
 }
 .order-page .table-pagination .pagination > li.active > a,
 .order-page .table-pagination .pagination > li.active > span{
   background: rgba(var(--primary-rgb), .18) !important;
   border-color: rgba(var(--primary-rgb), .50) !important;
   color: rgb(var(--primary-rgb)) !important;
 }
body,html{
  margin:0;
  padding:0;
  background:var(--bg);
  font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;
  color:var(--text-dark);
  overflow-x:hidden;
  scrollbar-width:none;
  -ms-overflow-style:none;
}
body::-webkit-scrollbar,
html::-webkit-scrollbar{display:none}
*::-webkit-scrollbar{
  width:0;
  height:0;
}
.order-panel,
.order-panel *{
  scrollbar-width:none;
}
.order-panel::-webkit-scrollbar,
.order-panel *::-webkit-scrollbar{
  width:0;
  height:0;
}
.order-page{
  padding:12px;
  background:var(--bg);
  min-height:100vh;
  overflow-x:hidden;
}
.order-panel{
  border:none;
  border-radius:0;
  box-shadow:0 1px 6px rgba(0,0,0,.07);
  background:var(--card);
  min-height:calc(100vh - 24px);
}
.hero-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:nowrap;
  gap:12px;
  background:#f8f9fb;
  border-radius:0;
  border-bottom:1px solid #eceff3;
  padding:16px 20px;
}
 .hero-main{
   display:flex;
   align-items:center;
   gap:10px;
   flex:1 1 auto;
   min-width:0;
 }
 .hero-main .quick-search{
   flex:1 1 auto;
   min-width:140px;
 }
 .hero-main .quick-search .el-input__inner{
   height:38px;
   line-height:38px;
 }
 html.iwk-theme-dark .hero-header,
 html[data-theme='dark'] .hero-header{
   background:#2f3540;
   border-bottom-color:rgba(148,163,184,.18);
 }
.hero-header h1{
  margin:0;
  font-size:22px;
  font-weight:600;
  color:var(--text-dark);
  white-space:nowrap;
}
.hero-actions{
  display:flex;
  gap:8px;
  flex-wrap:nowrap;
  flex-shrink:0;
}
.hero-actions .el-button{
  border-radius:3px;
  font-weight:600;
  font-size:14px;
  padding:6px 14px;
  min-height:38px;
  line-height:22px;
  display:flex;
  align-items:center;
  justify-content:center;
}
.filters-wrapper{
  margin-top:20px;
  display:flex;
  flex-direction:column;
  gap:14px;
}
.filters-card{
  margin:0;
  background:#f9fafb;
  border:1px solid #e5e7eb;
  border-radius:3px;
  padding:14px 16px;
  box-shadow:0 18px 38px rgba(15,23,42,.05);
}
 html.iwk-theme-dark .filters-card,
 html[data-theme='dark'] .filters-card{
   background:#2f3540;
   border-color:rgba(148,163,184,.18);
   box-shadow:none;
 }
.filters-card__header{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:12px;
}
.filters-card.soft-card{
  background:#fff;
}
.filters-card h3{
  margin:0 0 6px;
  font-size:16px;
  font-weight:600;
}
 html.iwk-theme-dark .filters-card h3,
 html[data-theme='dark'] .filters-card h3{
   color:rgba(255,255,255,.92);
 }
.filters-card p{
  margin:0 0 16px;
  font-size:13px;
  color:#64748b;
}
 html.iwk-theme-dark .filters-card p,
 html[data-theme='dark'] .filters-card p{
   color:rgba(255,255,255,.92);
 }
.filters-card .layui-row{
  margin:0!important;
}
.filters-card .layui-col-md2,
.filters-card .layui-col-md3,
.filters-card .layui-col-sm3,
.filters-card .layui-col-xs6,
.filters-card .layui-col-xs9{
  padding:6px 8px;
}
.filters-card .filters-actions{
  margin-top:8px;
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}
.filters-collapse{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  padding:12px 18px;
  background:#f8f9fb;
  border:1px dashed #dbe3f4;
  border-radius:3px;
  color:#64748b;
  font-size:13px;
}
 html.iwk-theme-dark .filters-collapse,
 html[data-theme='dark'] .filters-collapse{
   background:#2f3540;
   border-color:rgba(148,163,184,.25);
 }
.filters-collapse .collapse-text{
  display:flex;
  flex-direction:column;
  line-height:1.4;
}
.filters-collapse strong{
  font-size:14px;
  color:#1f2d3d;
}
 html.iwk-theme-dark .filters-collapse strong,
 html[data-theme='dark'] .filters-collapse strong{
   color:rgba(255,255,255,.92);
 }
.filters-card .filters-actions .el-button{
  border-radius:3px;
}
.filters-card .bulk-actions{
  margin-top:12px;
  border:none;
  background:transparent;
  padding:0;
}
.bulk-actions p{
  margin:0;
  font-size:12px;
  color:#94a3b8;
}
 html.iwk-theme-dark .bulk-actions p,
 html[data-theme='dark'] .bulk-actions p{
   color:rgba(255,255,255,.92);
 }
.status-panels{
  margin-top:16px;
  border:1px dashed #d7deee;
  border-radius:3px;
  padding:16px 18px;
  background:#fff;
}
 html.iwk-theme-dark .status-panels,
 html[data-theme='dark'] .status-panels{
   background:#313640;
   border-color:rgba(148,163,184,.25);
 }
.status-panels .panel-actions{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  padding:8px 0;
}
.bulk-actions{
  margin-top:20px;
  border:1px dashed #e5e7eb;
  background:#fff;
  padding:16px;
  border-radius:3px;
  display:flex;
  gap:12px;
  flex-wrap:wrap;
  align-items:center;
}
.filters-fade-enter-active,
.filters-fade-leave-active{
  transition:all .3s ease;
}
.filters-fade-enter-from,
.filters-fade-leave-to{
  opacity:0;
  transform:translateY(-6px);
}
.table-card{
  margin-top:16px;
  border:1px solid #eef1f5;
  border-radius:3px;
  overflow:hidden;
  box-shadow:0 18px 40px rgba(15,23,42,.05);
  background:#fff;
}
 html.iwk-theme-dark .table-card,
 html[data-theme='dark'] .table-card{
   background:#313640;
   border-color:rgba(148,163,184,.18);
   box-shadow:none;
 }
.el-table-column-fixed{
  width:100%;
  overflow-x:auto;
  -webkit-overflow-scrolling:touch;
}
.el-table-column-fixed table{
  min-width:960px;
}
.table-heading{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:8px;
  padding:12px 16px;
  border-bottom:1px solid #eceff3;
  flex-wrap:wrap;
}
.table-heading h3{
  margin:0;
  font-size:18px;
  font-weight:600;
}
.table-heading span{
  color:#94a3b8;
  font-size:13px;
}
 html.iwk-theme-dark .table-heading span,
 html[data-theme='dark'] .table-heading span{
   color:rgba(255,255,255,.92);
 }
.table-heading .table-actions{
  display:flex;
  gap:8px;
  flex-wrap:wrap;
  align-items:center;
}
.table-card .table{
  margin:0;
}
.table-card thead{
  background:#f8f9fb;
}
 html.iwk-theme-dark .table-card thead,
 html[data-theme='dark'] .table-card thead{
   background:#2f3540;
 }
.table-card thead th{
  border-bottom:1px solid #e5e7eb!important;
  font-weight:600;
  color:#4b5563;
  padding:10px 8px!important;
  text-align:center;
  vertical-align:middle!important;
}
 html.iwk-theme-dark .table-card thead th,
 html[data-theme='dark'] .table-card thead th{
   border-bottom-color:rgba(148,163,184,.18)!important;
   color:rgba(255,255,255,.92);
 }
.table-card tbody td{
  border-top:none!important;
  border-bottom:1px solid #f1f2f6!important;
  padding:10px 8px!important;
  text-align:center;
  vertical-align:middle!important;
  color:var(--text-dark);
}
 html.iwk-theme-dark .table-card tbody td,
 html[data-theme='dark'] .table-card tbody td{
   border-bottom-color:rgba(148,163,184,.12)!important;
   color:rgba(255,255,255,.92);
 }
.table-card tbody tr:hover{
  background:#f8fbff;
}
 html.iwk-theme-dark .table-card tbody tr:hover,
 html[data-theme='dark'] .table-card tbody tr:hover{
   background:rgba(37,99,235,.08);
 }

 html.iwk-theme-dark .table-card .empty-state,
 html[data-theme='dark'] .table-card .empty-state{
   color:rgba(255,255,255,.92);
 }

 html.iwk-theme-dark .table-striped > tbody > tr:nth-of-type(odd),
 html[data-theme='dark'] .table-striped > tbody > tr:nth-of-type(odd){
   background-color:#2c313a !important;
 }
 html.iwk-theme-dark .table-striped > tbody > tr:nth-of-type(even),
 html[data-theme='dark'] .table-striped > tbody > tr:nth-of-type(even){
   background-color:#313640 !important;
 }
 html.iwk-theme-dark .table-striped > tbody > tr:hover,
 html[data-theme='dark'] .table-striped > tbody > tr:hover{
   background-color:rgba(37,99,235,.08) !important;
 }
 html.iwk-theme-dark .table-striped > tbody > tr > td,
 html[data-theme='dark'] .table-striped > tbody > tr > td{
   background-color:transparent !important;
 }
.table-card .checkbox-cell{
  text-align:center!important;
}
.table-card .checkbox-cell label{
  display:flex;
  justify-content:center;
  align-items:center;
}
.order-ops-cell .el-button{
  border-radius:3px;
  border:1px solid rgba(var(--primary-rgb), .35);
  color: rgb(var(--primary-rgb));
  background: rgba(var(--primary-rgb), .12);
}
.account-cell{
  white-space:normal!important;
  min-width:200px;
}
.account-cell .account-info{
  display:flex;
  flex-direction:column;
  gap:4px;
  align-items:flex-start;
}
.account-cell .account-info .account-line{
  display:flex;
  align-items:center;
  flex-wrap:wrap;
  gap:6px;
  justify-content:flex-start;
}
.account-cell .account-info .account-line .value{
  color:#1f2937;
  font-size:13px;
  flex:1;
  text-align:left;
}
 html.iwk-theme-dark .account-cell .account-info .account-line:not(.copy-line) .value,
 html[data-theme='dark'] .account-cell .account-info .account-line:not(.copy-line) .value{
   color:rgba(255,255,255,.92) !important;
 }
.account-cell .account-info .account-line .value em{
  color:#94a3b8;
  font-style:normal;
  font-size:12px;
}
 html.iwk-theme-dark .account-cell .account-info .account-line:not(.copy-line) .value em,
 html[data-theme='dark'] .account-cell .account-info .account-line:not(.copy-line) .value em{
   color:rgba(255,255,255,.92) !important;
 }
.account-cell .account-info .copy-line{
  justify-content:flex-start;
}
.account-cell .account-info .copy-line .el-button{
  border-radius:3px;
}
.task-cell{
  min-width:180px;
  text-align:left;
}
.task-cell .task-title{
  font-weight:600;
  color:#111827;
  margin-bottom:4px;
  text-align:left;
}
.task-cell .task-tags{
  display:flex;
  flex-wrap:wrap;
  gap:4px;
  justify-content:flex-start;
}
.platform-badge{
  display:inline-flex;
  align-items:center;
  padding:3px 8px;
  border-radius:3px;
  background:#eef2ff;
  color:#3730a3;
  font-size:12px;
}
 html.iwk-theme-dark .platform-badge,
 html[data-theme='dark'] .platform-badge{
   background:rgba(37,99,235,.14);
   color:rgba(255,255,255,.92);
 }
.platform-badge.danger{
  background:#fee2e2;
  color:#b91c1c;
}
 html.iwk-theme-dark .platform-badge.danger,
 html[data-theme='dark'] .platform-badge.danger{
   background:rgba(239,68,68,.18);
   color:rgba(255,255,255,.92);
 }
.order-detail-cell{
  min-width:220px;
  white-space:normal!important;
  color:#4b5563;
  font-size:13px;
}
.order-detail-cell .detail-line{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin-bottom:6px;
  justify-content:flex-start;
  text-align:left;
}
.order-detail-cell .detail-line .label{
  font-weight:600;
  color:#94a3b8;
  min-width:60px;
  text-align:left;
}
.order-detail-cell .detail-line .value{
  flex:1;
  text-align:left;
}
.order-detail-cell .detail-line .muted{
  color:#cbd5f5;
}
.progress-cell{
  min-width:140px;
  text-align:center;
}
.order-progress{
  position:relative;
  width:100%;
  height:28px;
  background:#e3e8f3;
  border-radius:3px;
  overflow:hidden;
}
.order-progress__bar{
  position:absolute;
  top:0;
  left:0;
  height:100%;
  border-radius:3px;
  background:#3b82f6;
  box-shadow:0 0 12px rgba(59,130,246,.35);
  transition:width .3s ease;
}
.order-progress__value{
  position:absolute;
  inset:0;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:11px;
  font-weight:600;
  color:#fff;
  text-shadow:0 1px 2px rgba(0,0,0,.25);
  pointer-events:none;
}

.order-progress-ring{
  --p: 0;
  width:56px;
  height:56px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  margin:0 auto;
  background:conic-gradient(#3b82f6 calc(var(--p) * 1%), #e3e8f3 0);
  box-shadow:0 6px 16px rgba(15,23,42,.10);
}
.order-progress-ring__inner{
  width:44px;
  height:44px;
  border-radius:50%;
  background:#fff;
  border:1px solid rgba(15,23,42,.10);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:14px;
  font-weight:800;
  color:#1d4ed8;
  line-height:1;
  white-space:nowrap;
  font-variant-numeric:tabular-nums;
}
 html.iwk-theme-dark .order-progress-ring__inner,
 html[data-theme='dark'] .order-progress-ring__inner{
   background:#2f3540;
   border-color:rgba(148,163,184,.18);
   color:rgba(255,255,255,.92);
 }
.table-card .empty-state{
  padding:24px;
  text-align:center;
  color:#94a3b8;
}
 html.iwk-theme-dark .table-card .empty-state,
 html[data-theme='dark'] .table-card .empty-state{
   color:rgba(255,255,255,.92);
 }
.table-pagination{
  display:flex;
  justify-content:center;
  padding:16px 0;
}
.table-pagination .pagination{
  margin:0;
}
 html.iwk-theme-dark .table-pagination .pagination > li > span,
 html[data-theme='dark'] .table-pagination .pagination > li > span{
   color:rgba(255,255,255,.88) !important;
 }
#exportDialog{
  min-width:360px;
}
#exportDialog label{
  font-weight:600;
  font-size:13px;
  color:#1f2d3d;
}
 html.iwk-theme-dark #exportDialog label,
 html[data-theme='dark'] #exportDialog label{
   color:rgba(229,231,235,.9);
 }

 html.iwk-theme-dark .el-input__inner,
 html[data-theme='dark'] .el-input__inner,
 html.iwk-theme-dark .el-textarea__inner,
 html[data-theme='dark'] .el-textarea__inner{
   background:#2f3540 !important;
   border-color:rgba(148,163,184,.25) !important;
   color:rgba(229,231,235,.9) !important;
 }
 html.iwk-theme-dark .el-input__inner::placeholder,
 html[data-theme='dark'] .el-input__inner::placeholder,
 html.iwk-theme-dark .el-textarea__inner::placeholder,
 html[data-theme='dark'] .el-textarea__inner::placeholder{
   color:rgba(229,231,235,.45) !important;
 }
 html.iwk-theme-dark .el-select .el-input.is-focus .el-input__inner,
 html[data-theme='dark'] .el-select .el-input.is-focus .el-input__inner,
 html.iwk-theme-dark .el-date-editor .el-range-input,
 html[data-theme='dark'] .el-date-editor .el-range-input{
   color:rgba(229,231,235,.9) !important;
 }
 html.iwk-theme-dark .el-select-dropdown,
 html[data-theme='dark'] .el-select-dropdown,
 html.iwk-theme-dark .el-picker-panel,
 html[data-theme='dark'] .el-picker-panel,
 html.iwk-theme-dark .el-dropdown-menu,
 html[data-theme='dark'] .el-dropdown-menu{
   background:#2f3540 !important;
   border-color:rgba(148,163,184,.18) !important;
 }
 html.iwk-theme-dark .el-select-dropdown__item,
 html[data-theme='dark'] .el-select-dropdown__item,
 html.iwk-theme-dark .el-dropdown-menu__item,
 html[data-theme='dark'] .el-dropdown-menu__item{
   color:rgba(229,231,235,.85) !important;
 }
 html.iwk-theme-dark .el-select-dropdown__item.hover,
 html[data-theme='dark'] .el-select-dropdown__item.hover,
 html.iwk-theme-dark .el-dropdown-menu__item:hover,
 html[data-theme='dark'] .el-dropdown-menu__item:hover{
   background:rgba(37,99,235,.12) !important;
 }

 html.iwk-theme-dark .list-group-item,
 html[data-theme='dark'] .list-group-item{
   background:#2f3540 !important;
   border-color:rgba(148,163,184,.18) !important;
   color:rgba(229,231,235,.88) !important;
 }
 html.iwk-theme-dark .list-group-item b,
 html[data-theme='dark'] .list-group-item b{
   color:rgba(229,231,235,.92) !important;
 }
 html.iwk-theme-dark .list-group-item span[style],
 html[data-theme='dark'] .list-group-item span[style]{
   color:rgba(239,68,68,.95) !important;
 }

 html.iwk-theme-dark .progress,
 html[data-theme='dark'] .progress{
   background:rgba(148,163,184,.16) !important;
 }
 html.iwk-theme-dark .progress-bar,
 html[data-theme='dark'] .progress-bar{
   box-shadow:none !important;
 }
#exportDialog .el-checkbox-group{
  display:flex;
  flex-direction:column;
  gap:6px;
  margin-top:8px;
}
@media(max-width:768px){
  .order-page{
    padding:10px;
  }
  .hero-header{
    flex-direction:row;
    align-items:center;
    padding:12px 12px;
    gap:8px;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
    flex-wrap:wrap;
  }
  .hero-header h1{
    font-size:18px;
    flex:0 0 auto;
  }
  .hero-main{
    flex:1 1 100%;
    width:100%;
  }
  .hero-main .quick-search{
    min-width:0;
  }
  .hero-actions{
    width:100%;
    flex:1 1 100%;
    flex-wrap:wrap;
    gap:6px;
  }
  .hero-actions .el-button{
    flex:1 1 100%;
    width:100%;
    min-width:100%;
  }
  .hero-main .quick-search .el-input__suffix,
  .hero-main .quick-search .el-input__suffix-inner{
    display:flex;
    align-items:center;
    height:100%;
  }
  .hero-main .quick-search .el-input__clear{
    line-height:1;
  }
  .filters-card{
    padding:12px;
  }
  .filters-card .layui-col-md2,
  .filters-card .layui-col-md3,
  .filters-card .layui-col-sm3,
  .filters-card .layui-col-xs6,
  .filters-card .layui-col-xs9{
    width:100%;
    padding:4px 0;
  }
  .status-panels .panel-actions,
  .bulk-actions .panel-actions{
    display:grid !important;
    grid-template-columns:repeat(2, minmax(0, 1fr)) !important;
    gap:8px !important;
    width:100% !important;
    align-items:stretch;
    justify-items:stretch;
  }
  .status-panels .panel-actions .el-button,
  .bulk-actions .panel-actions .el-button{
    width:100% !important;
    justify-content:center;
    box-sizing:border-box;
    margin:0 !important;
  }
  .bulk-actions{
    flex-direction:column;
    align-items:flex-start;
    gap:10px;
  }
  .bulk-actions .panel-actions{
    flex-direction:unset !important;
    width:100%;
  }
  .table-heading{
    flex-direction:column;
    align-items:flex-start;
    gap:6px;
  }
  .el-table-column-fixed table{
    min-width:820px;
  }
  .account-cell,
  .task-cell,
  .order-detail-cell,
  .progress-cell{
    min-width:220px;
  }
}
@media(max-width:520px){
  .hero-main .quick-search .el-input__inner{
    height:32px;
    line-height:32px;
  }
  .hero-actions .el-button{
    flex:1 1 100%;
    width:100%;
    min-width:100%;
  }
  .filters-card__header{
    flex-direction:column;
    gap:8px;
  }
  .status-panels .panel-actions{
    grid-template-columns:1fr;
  }
  .status-panels .panel-actions .el-button{
    width:100%;
  }
  .bulk-actions .panel-actions{
    grid-template-columns:1fr;
  }
  .el-table-column-fixed table{
    min-width:720px;
  }
}

 html.iwk-theme-dark .el-date-editor--datetimerange.el-input__inner,
 html[data-theme='dark'] .el-date-editor--datetimerange.el-input__inner,
 html.iwk-theme-dark .el-range-editor.el-input__inner,
 html[data-theme='dark'] .el-range-editor.el-input__inner{
   background:#2f3540 !important;
   border-color:rgba(148,163,184,.25) !important;
 }
 html.iwk-theme-dark .el-date-editor--datetimerange .el-range-input,
 html[data-theme='dark'] .el-date-editor--datetimerange .el-range-input,
 html.iwk-theme-dark .el-date-editor--datetimerange .el-range-separator,
 html[data-theme='dark'] .el-date-editor--datetimerange .el-range-separator,
 html.iwk-theme-dark .el-date-editor--datetimerange .el-range__icon,
 html[data-theme='dark'] .el-date-editor--datetimerange .el-range__icon,
 html.iwk-theme-dark .el-date-editor--datetimerange .el-range__close-icon,
 html[data-theme='dark'] .el-date-editor--datetimerange .el-range__close-icon{
   color:rgba(255,255,255,.92) !important;
 }
</style>
     <div class="app-content-body order-page">
        <div class="order-panel" id="orderlist">
            <div class="hero-header">
                <div class="hero-main">
                    <h1>订单列表</h1>
                    <el-input class="quick-search" v-model="cx.qq" placeholder="下单账号" clearable @keyup.enter.native="get(1)"></el-input>
                </div>
                <div class="hero-actions">
                    <el-button type="primary" :icon="filtersExpanded ? 'el-icon-arrow-up' : 'el-icon-arrow-down'" @click="toggleFilters">
                        {{ filtersExpanded ? '收起筛选' : '展开筛选' }}
                    </el-button>
                </div>
            </div>
            <div class="panel-body">
                <transition name="filters-fade">
                    <div class="filters-wrapper" v-show="filtersExpanded">
                        <div class="filters-card soft-card">
                            <div class="filters-card__header">
                                <div>
                                    <h3>基础筛选</h3>
                                    <p>快速选择常用条件，缩小查询范围</p>
                                </div>
                            </div>
                            <div class="form-horizontal devform">
                                <div class="el-form layui-row layui-col-space10">
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-select id="select" v-model="cx.cid" filterable placeholder="项目名称" style="width:100%">
                                            <el-option label="项目名称" value=""></el-option>
                                            <?php
                                                $a = $DB->query("select cid,name from qingka_wangke_class where status!=2 ");
                                                while ($row = $DB->fetch($a)) {
                                                    $shortName = mb_strlen($row['name']) > 25 ? mb_substr($row['name'], 0, 25) . '...' : $row['name'];
                                                    echo '<el-option label="' . $shortName . '" value="' . $row['cid'] . '"></el-option>';
                                                }
                                            ?>
                                        </el-select>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-select id="select" v-model="cx.status_text" filterable placeholder="订单状态" style="width:100%">
                                            <el-option label="订单状态" value=""></el-option>
                                            <el-option label="待处理" value="待处理"></el-option>
                                            <el-option label="进行中" value="进行中"></el-option>
                                            <el-option label="已完成" value="已完成"></el-option>
                                            <el-option label="补刷中" value="补刷中"></el-option>
                                            <el-option label="异常" value="异常"></el-option>
                                        </el-select>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-select id="select" v-model="cx.dock" filterable placeholder="处理状态" style="width:100%">
                                            <el-option label="提交状态" value=""></el-option>
                                            <el-option label="提交成功" value="1"></el-option>
                                            <el-option label="等待提交" value="0"></el-option>
                                            <el-option label="提交失败" value="2"></el-option>
                                            <el-option label="重复提交" value="3"></el-option>
                                            <el-option label="已经取消" value="4"></el-option>
                                            <el-option label="提交中断" value="5"></el-option>
                                        </el-select>
                                    </div>
                                    <div class="layui-col-md3 layui-col-sm3 layui-col-xs9">
                                        <el-date-picker
                                            v-model="cx.dateRange"
                                            type="datetimerange"
                                            range-separator="~"
                                            start-placeholder="开始日期"
                                            end-placeholder="结束日期"
                                            format="yyyy-MM-dd HH:mm:ss"
                                            value-format="yyyy-MM-dd HH:mm:ss"
                                            style="width:100%"
                                        ></el-date-picker>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-select id="select" v-model="cx.pagesize" filterable placeholder="50条/页" style="width:100%">
                                            <el-option label="50条/页" value="50"></el-option>
                                            <el-option label="100条/页" value="100"></el-option>
                                            <el-option label="200条/页" value="200"></el-option>
                                            <el-option label="300条/页" value="300"></el-option>
                                            <el-option label="400条/页" value="400"></el-option>
                                            <el-option label="1000条/页（慎用）" value="1000"></el-option>
                                            <el-option v-if="row.uid==1" label="5000条/页" value="5000"></el-option>
                                        </el-select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="filters-card soft-card">
                            <div class="filters-card__header">
                                <div>
                                    <h3>高级筛选</h3>
                                    <p>组合条件精准锁定订单</p>
                                </div>
                            </div>
                            <div class="form-horizontal devform">
                                <div class="layui-row layui-col-space10">
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6" v-if="row.uid==1">
                                        <el-select id="select" v-model="cx.hid" filterable placeholder="所属渠道" style="width:100%">
                                            <el-option label="所属渠道" value=""></el-option>
                                            <?php
                                                $a = $DB->query("select hid,name from qingka_wangke_huoyuan where status=1 ");
                                                 while ($row = $DB->fetch($a)) {
                                                     $shortName = strlen($row['name']) > 50 ? substr($row['name'], 0, 50) . '...' : $row['name'];
                                                     echo '<el-option label="' . $shortName . '" value="' . $row['hid'] . '"></el-option>';
                                                 }
                                             ?>
                                        </el-select>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-input v-model="cx.school" placeholder="请输入学校关键字"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-input v-model="cx.qq" placeholder="请输入下单账号"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-input v-model="cx.status_text" placeholder="请输入状态关键字"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6">
                                        <el-input v-model="cx.kcname" placeholder="请输入下单课程名称"></el-input>
                                    </div>
                                </div>
                                <div class="layui-row layui-col-space10">
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6" v-if="row.uid==1">
                                        <el-input v-model="cx.oid" placeholder="请输入订单ID"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6" v-if="row.uid==1">
                                        <el-input v-model="cx.mima" placeholder="请输入密码"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6" v-if="row.uid==1">
                                        <el-input v-model="cx.remarks" placeholder="请输入进度"></el-input>
                                    </div>
                                    <div class="layui-col-md2 layui-col-sm3 layui-col-xs6" v-if="row.uid==1">
                                        <el-input v-model="cx.uid" placeholder="请输入用户UID"></el-input>
                                    </div>
                                </div>
                            </div>
                            <div class="filters-actions">
                                <el-button type="primary" size="medium" icon="el-icon-search" @click="get(1)">查询</el-button>
                                <el-button size="medium" icon="el-icon-printer" @click="showExportDialog">导出</el-button>
                            </div>
                        </div>
                        <div class="filters-card">
                            <div class="filters-card__header">
                                <div>
                                    <h3>状态快捷操作</h3>
                                    <p>一键筛选常见状态或切换提交状态</p>
                                </div>
                            </div>
                            <div class="status-panels">
                                <div class="panel-actions">
                                    <el-button type="warning" size="mini" icon="el-icon-time" @click="status_text('待处理')">待处理</el-button>
                                    <el-button type="success" size="mini" icon="el-icon-circle-check" @click="status_text('已完成')">已完成</el-button>
                                    <el-button type="primary" size="mini" icon="el-icon-loading" @click="status_text('进行中')">进行中</el-button>
                                    <el-button type="danger" size="mini" icon="el-icon-warning-outline" @click="status_text('异常')">异常</el-button>
                                    <el-button size="mini" icon="el-icon-circle-close" @click="status_text('已取消')">已取消</el-button>
                                </div>
                                <div class="panel-actions" v-if="row.uid==1">
                                    <el-button type="warning" size="mini" @click="dock(0)">待处理</el-button>
                                    <el-button type="success" size="mini" @click="dock(1)">处理成功</el-button>
                                    <el-button type="danger" size="mini" @click="dock(2)">处理失败</el-button>
                                    <el-button type="info" size="mini" @click="dock(3)">重复下单</el-button>
                                    <el-button size="mini" @click="dock(4)">已取消</el-button>
                                    <el-button size="mini" @click="dock(99)">自营订单</el-button>
                                    <el-button type="danger" size="mini" @click="tk(sex)">订单退款</el-button>
                                    <el-button type="danger" size="mini" @click="sc(sex)">订单删除</el-button>
                                </div>
                            </div>
                        </div>
                        <div class="filters-card soft-card">
                            <div class="filters-card__header">
                                <div>
                                    <h3>批量操作</h3>
                                    <p>对已选择订单进行批量处理</p>
                                </div>
                            </div>
                            <div class="bulk-actions">
                                <div class="panel-actions">
                                    <el-button size="mini" type="primary" @click="plzt(sex)" icon="el-icon-sort">批量更新</el-button>
                                    <el-button size="mini" type="warning" @click="plbs(sex)" icon="el-icon-edit-outline">批量补单</el-button>
                                    <el-button size="mini" type="info" @click="pltx(sex)" icon="el-icon-close">批量停止</el-button>
                                    <el-button size="mini" type="danger" @click="plms(sex)" icon="el-icon-lightning">批量转秒</el-button>
                                </div>
                                <p>温馨提示：请先核实订单信息，避免重复提交相同任务</p>
                            </div>
                        </div>
                    </div>
                </transition>
              
                <div class="el-table-column-fixed  table-responsive table-condensed" lay-size="sm" >
                <table class="table table-striped">
                  <thead style="white-space:nowrap"><tr>
                  	<th class="checkbox-cell">
                        <label class="lyear-checkbox checkbox-inline checkbox-info">
                           <input type="checkbox" id="checkboxAll"  @click="selectAll()"><span></span>
                       </label>
                    </th>
                    <th>ID</th>
                    <th v-if="row.uid==1">UID</th>
                    <th>操作</th>
                  	<th>账号信息</th>
                  	<th>任务信息</th>
                  	<th>状态</th>
                  	<th>百分比进度</th>
                  	<th>订单详细信息</th>
                  	<th>时间</th>
                  	<th v-if="row.uid==1">状态</th>
                  	<th v-if="row.uid==1">扣费</th>
                  	</tr></thead>
                  <tbody>
                    <!--<a class="btn btn-xs btn-dark purplek"@click="plbs('待重刷')" >批量重刷</a>-->
                    <tr v-for="res in row.data">		            					
                                  <!--<td>
                                  	<span class="checkbox checkbox-success">
                          <input type="checkbox" id="checkboxAll" :value="res.oid" v-model="sex"><label for="checkbox1"></label></span>
                                  </td>-->
                 <td class="checkbox-cell" style="white-space:nowrap" >
                    <label class="lyear-checkbox checkbox-inline checkbox-info">
                    <input type="checkbox" id="checkboxAll" :value="res.oid" v-model="sex"><span v-if="row.uid==1"></span><span v-else>-</span>
                            </label>
                       </td>	
<td style="white-space:nowrap">{{ res.oid }}</td>
<td v-if="row.uid==1" style="white-space:nowrap">{{ res.uid }}</td>
<td class="order-ops-cell" style="white-space:nowrap">
  <el-dropdown @command="handleCommand($event, res.oid, res)">
    <el-button type="primary" size="small">
      操作<i class="el-icon-arrow-down el-icon--right"></i>
    </el-button>
    <el-dropdown-menu slot="dropdown">
      <el-dropdown-item command="up">刷新</el-dropdown-item>
      <el-dropdown-item command="bs">补单</el-dropdown-item>
      <el-dropdown-item command="zt">停止</el-dropdown-item>
      <el-dropdown-item command="feedback">一键反馈</el-dropdown-item>
      <el-dropdown-item command="detail">查看详情</el-dropdown-item>
      <el-dropdown-item v-if="res.cid==12624" command="shot">截图</el-dropdown-item>
      <el-dropdown-item v-if="res.cid==12624" command="cert">证书</el-dropdown-item>
    </el-dropdown-menu>
  </el-dropdown>
</td>
<td class="account-cell">
  <div class="account-info">
    <div class="account-line">
      <span class="value">{{ res.school || '暂无学校信息' }}</span>
    </div>
    <div class="account-line">
      <span class="value">{{ res.user || '暂无账号信息' }}</span>
    </div>
    <div class="account-line">
      <span class="value">{{ res.pass || '暂无密码信息' }}</span>
    </div>
    <div class="account-line copy-line">
      <el-button size="mini" type="primary" plain @click="copyAllToClipboard(res)">全部复制</el-button>
    </div>
  </div>
</td>
<td class="task-cell">
  <div class="task-title">
    <span>{{res.kcname}}</span>
  </div>
  <div class="task-tags">
    <span v-if="res.miaoshua=='1'" class="platform-badge danger">&nbsp;秒单</span>
    <span class="platform-badge">{{ res.name || '暂无' }}</span>
  </div>
</td>
                    	<td style="white-space:nowrap" @click="ddinfo(res)">
                    		<el-button v-if="res.status=='待处理'" type="warning" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='待上号'" type="warning" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='排队中'" type="warning" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='已暂停'" type="warning" size="mini" icon="el-icon-video-pause">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='已停止'" type="warning" size="mini" icon="el-icon-error">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='已完成'" type="success" size="mini" icon="el-icon-circle-check">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='待更新'" type="warning" size="mini" icon="el-icon-download">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='异常'" type="danger" size="mini" icon="el-icon-warning-outline">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='失败'" type="danger" size="mini" icon="el-icon-warning-outline">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='密码错误'" type="danger" size="mini" icon="el-icon-warning-outline">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='已提取'" type="primary" size="mini" icon="el-icon-upload">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='已提交'" type="primary" size="mini" icon="el-icon-upload">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='进行中'" type="primary" size="mini" icon="el-icon-loading">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='上号中'" type="primary" size="mini" icon="el-icon-monitor">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='考试中'" type="primary" size="mini" icon="el-icon-edit-outline">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='队列中'" type="warning" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='待考试'" type="primary" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='待重启'" type="primary" size="mini" icon="el-icon-time">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='等待下周'" type="primary" size="mini" icon="el-icon-alarm-clock">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='请自行处理'" type="success" size="mini" icon="el-icon-question">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='平时分'" type="primary" size="mini" icon="el-icon-loading">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='平时分中'" type="primary" size="mini" icon="el-icon-loading">{{res.status}}</el-button>
                    		<el-button v-else-if="res.status=='补刷中'" type="info" size="mini" icon="el-icon-loading">{{res.status}}</el-button>
                    		<el-button  v-else style="color: white;"  type="info" size="mini" >{{res.status || '暂无状态'}}</el-button>
                    	</td>
                    	<td class="progress-cell">
                    	    <div v-if="progressStyle==='bar'" class="order-progress">
                    	        <div class="order-progress__bar" :style="{ width: formatProcessWidth(res.process) }"></div>
                    	        <span class="order-progress__value">{{ formatProcessLabel(res.process) }}</span>
                    	    </div>
                    	    <div v-else class="order-progress-ring" :style="{ '--p': normalizeProcess(res.process) }">
                    	        <div class="order-progress-ring__inner">{{ formatProcessLabel(res.process) }}</div>
                    	    </div>
                    	</td>
                    	<td class="order-detail-cell">
                    	    <div class="detail-line">
                    	        <span class="value">{{ res.remarks || '当前订单暂无详细信息' }}</span>
                    	    </div>
                    	</td>         	
                    	<td style="white-space:nowrap, width: 180">{{res.addtime}}</td>
                    	<td style="white-space:nowrap" v-if="row.uid==1">
                    		<span v-if="dockStatusValue(res.dockstatus)===0" @click="duijie(res.oid)" class="el-button el-button--warning el-button--mini">等待处理</span>
                    		<span v-else-if="dockStatusValue(res.dockstatus)===1" class="el-button el-button--success el-button--mini">处理成功</span>
                    		<span v-else-if="dockStatusValue(res.dockstatus)===2" @click="duijie(res.oid)" class="el-button el-button--danger el-button--mini">处理失败</span>
                    		<span v-else-if="dockStatusValue(res.dockstatus)===3" class="el-button el-button--info el-button--mini">重复下单</span>
                    		<span v-else-if="dockStatusValue(res.dockstatus)===4" class="el-button el-button--default is-plain el-button--mini">已取消</span>
                    		<span v-else-if="dockStatusValue(res.dockstatus)===99" class="el-button el-button--default is-plain el-button--mini">自营订单</span>
                    		<span v-else class="el-button el-button--info is-plain el-button--mini">暂无状态</span>
                    	</td>
                    	<td style="white-space:nowrap" v-if="row.uid==1">{{res.fees}}</td>
                        </tr>
                  </tbody>
                </table>
                </div>
                <div class="table-pagination" v-if="row.last_page>0">
                 <ul class="pagination no-border" > 
                     <li><span>共 {{ row.total_count }} 条</span></li>
                     <li><a @click="get(1)">首页</a></li>
                     <li><a @click="row.current_page>1?get(row.current_page-1):''">&laquo;</a></li>
                     <li  @click="get(row.current_page-3)" v-if="row.current_page-3>=1"><a>{{ row.current_page-3 }}</a></li>
                     <li  @click="get(row.current_page-2)" v-if="row.current_page-2>=1"><a>{{ row.current_page-2 }}</a></li>
                     <li  @click="get(row.current_page-1)" v-if="row.current_page-1>=1"><a>{{ row.current_page-1 }}</a></li>
                     <li :class="{'active':row.current_page==row.current_page}" @click="get(row.current_page)" v-if="row.current_page"><a>{{ row.current_page }}</a></li>
                     <li  @click="get(row.current_page+1)" v-if="row.current_page+1<=row.last_page"><a>{{ row.current_page+1 }}</a></li>
                     <li  @click="get(row.current_page+2)" v-if="row.current_page+2<=row.last_page"><a>{{ row.current_page+2 }}</a></li>
                     <li  @click="get(row.current_page+3)" v-if="row.current_page+3<=row.last_page"><a>{{ row.current_page+3 }}</a></li>		       			     
                     <li><a @click="row.last_page>row.current_page?get(row.current_page+1):''">&raquo;</a></li>
                     <li><a @click="get(row.last_page)">尾页</a></li>
                 </ul>
                </div>
                <div v-if="row.data && row.data.length===0" class="empty-state">
                    暂无订单数据
                </div>
                

<div id="exportDialog" style="display: none; padding: 20px;">
    <div style="margin-bottom: 15px;">
        <label>导出格式：</label>
        <el-radio-group v-model="exportFormat">
            <el-radio label="txt">TXT文本</el-radio>
            <el-radio label="excel">Excel文件</el-radio>
        </el-radio-group>
    </div>
    <div style="margin-bottom: 15px;">
        <label>选择字段：</label>
        <el-checkbox-group v-model="exportFields">
            <el-checkbox label="school">学校</el-checkbox>
            <el-checkbox label="user">账号</el-checkbox>
            <el-checkbox label="pass">密码</el-checkbox>
            <el-checkbox label="kcname">课程名</el-checkbox>
            <el-checkbox label="status">状态</el-checkbox>
            <el-checkbox label="process">进度</el-checkbox>
            <el-checkbox label="remarks">备注</el-checkbox>
            <el-checkbox label="fees" v-if="row.uid==1">扣费</el-checkbox>
        </el-checkbox-group>
    </div>
    <div style="text-align: center; margin-top: 20px;">
        <el-button type="primary" @click="doExport" :disabled="exportFields.length === 0">确认导出</el-button>
        <el-button @click="closeExportDialog">取消</el-button>
    </div>
</div>
                <div id="ddinfo2" style="display: none;"><!--订单详情-->                    
                   	<li class="list-group-item" style="word-break:break-all;"><b>账号信息：</b>{{ddinfo3.info.school}}&nbsp;{{ddinfo3.info.user}}&nbsp;{{ddinfo3.info.pass}}</li>
                   	<li class="list-group-item"><b>课程名字：</b>{{ddinfo3.info.kcname}}</li>
                   	<li class="list-group-item" v-if="ddinfo3.info.name!='null'"><b>下单平台：</b>{{ddinfo3.info.name}}</li>
                   	<li class="list-group-item"><b>KCID：</b>{{ddinfo3.info.kcid}}</li>
                   	<li class="list-group-item"><b>站内反馈id：</b>{{ddinfo3.info.oid}}</li>
                   	<li class="list-group-item"><b>上游返回YID：</b>{{ddinfo3.info.yid}}</li>
                   	<li class="list-group-item"><b>下单时间：</b>{{ddinfo3.info.addtime}}</li>
                   	<li class="list-group-item"><b>上次同步时间：</b>{{ddinfo3.info.lastuptime}}</li>
                   	<li class="list-group-item" v-if="ddinfo3.info.courseStartTime"><b>课程开始时间：</b>{{ddinfo3.info.courseStartTime}}</li>
                   	<li class="list-group-item" v-if="ddinfo3.info.courseEndTime"><b>课程结束时间：</b>{{ddinfo3.info.courseEndTime}}</li>
                   	<li class="list-group-item" v-if="ddinfo3.info.examStartTime"><b>考试开始时间：</b>{{ddinfo3.info.examStartTime}}</li>
                   	<li class="list-group-item" v-if="ddinfo3.info.examEndTime"><b>考试结束时间：</b>{{ddinfo3.info.examEndTime}}</li>
                   	<li class="list-group-item">
						<b>订单状态：</b><span style="color: red;">{{ddinfo3.info.status}}</span>
						&nbsp;
						<el-button v-if="ddinfo3.info.dockstatus!='99'" @click.stop="up(ddinfo3.info.oid)" type="success" plain size="mini" icon="el-icon-refresh">刷新</el-button>
					</li>
					<li class="list-group-item" v-if="ddinfo3.info.dockstatus!='4'">
						<b>操作：</b>
						<el-button @click.stop="ms(ddinfo3.info.oid)" type="danger" size="mini">秒刷</el-button>
						<el-button @click.stop="xgmm(ddinfo3.info.oid)" type="info" size="mini">改密码</el-button>
						<el-button @click.stop="bs(ddinfo3.info.oid)" type="primary" size="mini">补单</el-button>
						<el-button @click.stop="quxiao(ddinfo3.info.oid)" size="mini">取消</el-button>
					</li>
					<li class="list-group-item"><b>进度：</b>{{ddinfo3.info.process}}<div class="progress">
			        	<div aria-valuemax="100" aria-valuemin="0" aria-valuenow="60" class="progress-bar progress-bar-info progress-bar-striped" role="progressbar" v-bind:style="'width:'+(ddinfo3.info.process)+';' ">
			        	</div>
			    	</div></li>
					<li class="list-group-item" v-if="ddinfo3.info.remarks"><b>备注：</b>{{ddinfo3.info.remarks}}</li>
			  </div>
            </div>
        </div>
    </div>
<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script src="../assets/js/xlsx.full.min.js"></script>
<script>
vm = new Vue({
    el: "#orderlist",
    data: {
        currentOid: '',
        row: [],
        timer: null,
        phone: '',
        list: '',
        sex: [],
        progressStyle: 'bar',
        ddinfo3: {
            status: false,
            info: []
        },
        cx: {
            school: '',
            status_text: '',
            dock: '',
            qq: '',
            oid: '',
            uid: '',
            cid: '',
            kcname: '',
            pagesize: '50',
            remarks: '',
            mima: '',
            hid: '',
            dateRange: []
        },
        logData: [],
        exportScope: 'current',
        exportFormat: 'txt',
        exportFields: [],
        filtersExpanded: false
    },
    mounted: function () {
        this.progressStyle = this.getProgressStyle();
        const self = this;
        try {
            window.addEventListener('message', function (e) {
                if (!e || !e.data) return;
                if (e.origin !== window.location.origin) return;
                if (e.data.type === 'iwk_progress_style') {
                    self.progressStyle = (e.data.value === 'ring') ? 'ring' : 'bar';
                }
            });
        } catch (e) {}

        try {
            window.addEventListener('iwkProgressStyleChanged', function (e) {
                const v = e && e.detail;
                self.progressStyle = (v === 'ring') ? 'ring' : 'bar';
            });
        } catch (e) {}

        this.get(1, false);
    },
    methods: {
        getProgressStyle() {
            try {
                const v = localStorage.getItem('iwk_progress_style');
                return (String(v) === 'ring') ? 'ring' : 'bar';
            } catch (e) {
                return 'bar';
            }
        },
        toggleFilters() {
            this.filtersExpanded = !this.filtersExpanded;
        },
        handleCommand(command, oid, record) {
            switch (command) {
                case 'up':
                    this.up(oid);
                    break;
                case 'zt':
                    this.zt(oid);
                    break;
                case 'bs':
                    this.bs(oid);
                    break;
                case 'feedback':
                    this.feedback(oid);
                    break;
                case 'detail':
                    this.ddinfo(record);
                    break;
                default:
                    break;
            }
        },
        normalizeProcess(value) {
            if (value === null || value === undefined) return 0;
            const numeric = parseFloat(String(value).replace('%', ''));
            if (isNaN(numeric)) return 0;
            return Math.max(0, Math.min(100, numeric));
        },
        formatProcessWidth(value) {
            return this.normalizeProcess(value) + '%';
        },
        formatProcessLabel(value) {
            const normalized = this.normalizeProcess(value);
            return normalized + '%';
        },
        dockStatusValue(value) {
            if (value === undefined || value === null || value === '') return null;
            const numeric = parseInt(value, 10);
            return isNaN(numeric) ? null : numeric;
        },
        async get(page, showLoading = true) {
            try {
                let data = { cx: this.cx, page };
                var load = null;
                if (showLoading) {
                    load = layer.load(2);
                }
                const response = await this.$http.post("/apisub.php?act=orderlist", data, { emulateJSON: true });
                if (load !== null) {
                    layer.close(load);
                }
                if (response.data.code === 1) {
                    this.row = response.body;
                } else {
                    layer.msg(response.data.msg, { icon: 2 });
                }
            } catch (error) {
                console.error(error);
            }
        },
        removepercent: function (text) {
            function isNumeric(value) {
                return !isNaN(parseFloat(value)) && isFinite(value) && typeof value !== 'boolean';
            }
            if (isNumeric(text.split('%').join(""))) {
                return text.split('%').join("");
            }
            return false;
        },
        showExportDialog: function () {
            if (this.row.data.length === 0 && this.exportScope === 'current') {
                layer.msg('当前页面没有数据可导出', { icon: 2 });
                return;
            }
            layer.open({
                type: 1,
                title: '导出选项',
                area: ['500px', '400px'],
                content: $('#exportDialog'),
                cancel: () => {
                    this.exportFields = []; // 清空字段选择
                }
            });
        },
        closeExportDialog: function () {
            layer.closeAll();
            this.exportFields = []; // 清空字段选择
        },
        doExport: function () {
            if (this.exportFields.length === 0) {
                layer.msg('请选择至少一个导出字段', { icon: 2 });
                return;
            }
                this.exportCurrentPage();
        },
        exportCurrentPage: function () {
            let headers = [];
            let data = [];

            // 根据选择的字段生成表头
            if (this.exportFields.includes('school')) headers.push('学校');
            if (this.exportFields.includes('user')) headers.push('账号');
            if (this.exportFields.includes('pass')) headers.push('密码');
            if (this.exportFields.includes('kcname')) headers.push('课程名');
            if (this.exportFields.includes('status')) headers.push('状态');
            if (this.exportFields.includes('process')) headers.push('进度');
            if (this.exportFields.includes('remarks')) headers.push('备注');
            if (this.exportFields.includes('fees')) headers.push('扣费');

            // 准备数据
            this.row.data.forEach(item => {
                let row = [];
                if (this.exportFields.includes('school')) row.push(item.school || '');
                if (this.exportFields.includes('user')) row.push(item.user || '');
                if (this.exportFields.includes('pass')) row.push(item.pass || '');
                if (this.exportFields.includes('kcname')) row.push(item.kcname || '');
                if (this.exportFields.includes('status')) row.push(item.status || '');
                if (this.exportFields.includes('process')) row.push(item.process || '');
                if (this.exportFields.includes('remarks')) row.push(item.remarks || '');
                if (this.exportFields.includes('fees')) row.push(item.fees || '');
                data.push(row);
            });

            this.generateExportFile(headers, data);
        },
        generateExportFile: function (headers, data) {
            if (this.exportFormat === 'txt') {
                this.exportAsTxt(headers, data);
            } else {
                this.exportAsExcel(headers, data);
            }
            layer.closeAll();
            this.exportFields = []; // 清空字段选择
        },
        exportAsTxt: function (headers, data) {
            let content = headers.join('\t') + '\n';
            data.forEach(row => {
                content += row.join('\t') + '\n';
            });

            const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = '订单数据_' + new Date().toLocaleDateString() + '.txt';
            link.click();
            URL.revokeObjectURL(url);
        },
        exportAsExcel: function (headers, data) {
            const wb = XLSX.utils.book_new();
            const wsData = [headers, ...data]; // 表头作为第一行，数据随后
            const ws = XLSX.utils.aoa_to_sheet(wsData);
            XLSX.utils.book_append_sheet(wb, ws, '订单数据');
            XLSX.writeFile(wb, '订单数据_' + new Date().toLocaleDateString() + '.xlsx');
        },
        bs: function (oid) {
            layer.confirm('必须在订单出现异常的情况下使用<br>补刷不能提高订单进行速度<br>不正确补刷会造成不可预测的严重后果！<br>请问是否补刷所选的任务？', {
                title: '温馨提示',
                icon: 3,
                title: '安全警告',
                btn: ['确定', '取消'] //按钮
            }, function () {
                var load = layer.load(2);
                $.get("/apisub.php?act=bs&oid=" + oid, function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.get(vm.row.current_page);
                        layer.alert(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, { icon: 2 });
                    }
                });
            });
        },
        zt: function (oid) {
            layer.confirm('确定停止任务？<br>停止后可根据需要补单即可启动', {
                title: '温馨提示',
                icon: 3,
                title: '警告',
                btn: ['确定', '取消'] //按钮
            }, function () {
                var load = layer.load(2);
                $.get("/apisub.php?act=zt&oid=" + oid, function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.get(vm.row.current_page);
                        layer.alert(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, { icon: 2 });
                    }
                });
            });
        },
        up: function (oid) {
            var load = layer.load(2);
            $.get("/apisub.php?act=uporder&oid=" + oid, function (data) {
                layer.close(load);
                if (data.code == 1) {
                    vm.get(vm.row.current_page);
                    setTimeout(function () {
                        for (i = 0; i < vm.row.data.length; i++) {
                            if (vm.row.data[i].oid == oid) {
                                vm.ddinfo3.info = vm.row.data[i];
                                console.log(vm.row.data[i].oid);
                                console.log(vm.row.data[i].status);
                                console.log(vm.ddinfo3.info.status);
                                return true;
                            }
                        }
                    }, 1);
                    layer.msg(data.msg, { icon: 1 });
                } else {
                    layer.msg(data.msg, { icon: 2 });
                }
            });
        },
        plzt: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要批量刷新？<br>新订单批量刷新没有作用，不要做傻事', {
                title: '温馨提示',
                icon: 3,
                btn: ['确认', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=plzt", {
                    sex: sex
                }, {
                    emulateJSON: true
                }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, {
                            icon: 1
                        });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        plbs: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要入队补刷？<br>请先点击检查订单，未提交到上游的订单补刷后不退', {
                title: '温馨提示',
                icon: 3,
                btn: ['确认', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=plbs", {
                    sex: sex
                }, {
                    emulateJSON: true
                }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, {
                            icon: 1
                        });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        plms: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要批量转秒？ ', {
                title: '温馨提示',
                icon: 3,
                btn: ['确认', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=plmiaoshua", {
                    sex: sex
                }, {
                    emulateJSON: true
                }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, {
                            icon: 1
                        });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        pltx: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要批量停止？', {
                title: '温馨提示',
                icon: 3,
                btn: ['确认', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=pltx", {
                    sex: sex
                }, {
                    emulateJSON: true
                }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, {
                            icon: 1
                        });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        duijie: function (oid) {
            layer.confirm('确定处理么?', {
                title: '温馨提示',
                icon: 3,
                btn: ['确定', '取消'] //按钮
            }, function () {
                var load = layer.load(2);
                $.get("/apisub.php?act=duijie&oid=" + oid, function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.get(vm.row.current_page);
                        layer.alert(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, { icon: 2 });
                    }
                });
            });
        },
        ms: function (oid) {
            layer.confirm('确定要执行该操作吗？需要扣除0.01费用。', {
                title: '温馨提示',
                icon: 3,
                title: '警告',
                btn: ['确定', '取消'] //按钮
            }, function () {
                var load = layer.load(2);
                $.get("/apisub.php?act=ms&oid=" + oid, function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.get(vm.row.current_page);
                        layer.alert(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, { icon: 2 });
                    }
                });
            });
        },
        xgmm: function (oid) {
            layer.prompt(
                { title: "修改密码（会扣除0.05积分）", formType: 3 },
                function (xgmm, index) {
                    layer.close(index);
                    var load = layer.load();
                    $.get("/apisub.php?act=xgmm&oid=" + oid, { xgmm }, function (data) {
                        layer.close(load);
                        if (data.code == 1) {
                            vm.get(vm.row.current_page);
                            layer.msg(data.msg, { icon: 1 })
                        } else {
                            layer.msg(data.msg, { icon: 2 });
                        }
                    });
                }
            );
        },
        quxiao: function (oid) {
            layer.confirm('你确定要取消订单吗？', {
                title: '警告：',
                icon: 3,
                btn: ['确定取消', '不用了'] //按钮
            }, function () {
                var load = layer.load(2);
                $.get("/apisub.php?act=qx_order&oid=" + oid, function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.get(vm.row.current_page);
                        layer.alert(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, { icon: 2 });
                    }
                });
            });
        },
        status_text: function (a) {
            var load = layer.load(2);
            $.post("/apisub.php?act=status_order&a=" + a, { sex: this.sex, type: 1 }, { emulateJSON: true }).then(function (data) {
                layer.close(load);
                if (data.code == 1) {
                    vm.selectAll();
                    vm.get(vm.row.current_page);
                    layer.msg(data.msg, { icon: 1 });
                } else {
                    layer.msg(data.msg, { icon: 2 });
                }
            });
        },
        dock: function (a) {
            var load = layer.load(2);
            $.post("/apisub.php?act=status_order&a=" + a, { sex: this.sex, type: 2 }, { emulateJSON: true }).then(function (data) {
                layer.close(load);
                if (data.code == 1) {
                    vm.selectAll();
                    vm.get(vm.row.current_page);
                    layer.msg(data.msg, { icon: 1 });
                } else {
                    layer.msg(data.msg, { icon: 2 });
                }
            });
        },
        selectAll: function () {
            if (this.sex.length == 0) {
                for (i = 0; i < vm.row.data.length; i++) {
                    vm.sex.push(this.row.data[i].oid)
                }
            } else {
                this.sex = []
            }
        },
        ddinfo: function (a) {
            this.ddinfo3.info = a;
            var load = layer.load(2, { time: 300 });
            setTimeout(function () {
                layer.close(load);
                layer.open({
                    type: 1,
                    title: '订单详情操作',
                    skin: 'layui-layer-demo',
                    closeBtn: 1,
                    anim: 2,
                    shadeClose: true,
                    content: $('#ddinfo2'),
                    end: function () {
                        $("#ddinfo2").hide();
                    }
                });
            }, 100);
        },
        tk: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要退款吗？陛下，三思三思！！！', {
                title: '温馨提示',
                icon: 3,
                btn: ['确定', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=tk", { sex: sex }, { emulateJSON: true }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        sc: function (sex) {
            if (this.sex == '') {
                layer.msg("请先选择订单！");
                return false;
            }
            layer.confirm('确定要删除此订单信息？', {
                title: '温馨提示',
                icon: 3,
                btn: ['确定', '取消']
            }, function () {
                var load = layer.load();
                $.post("/apisub.php?act=sc", { sex: sex }, { emulateJSON: true }).then(function (data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.selectAll();
                        vm.get(vm.row.current_page);
                        layer.msg(data.msg, { icon: 1 });
                    } else {
                        layer.msg(data.msg, {
                            icon: 2
                        });
                    }
                });
            });
        },
        feedback: function (oid) {
            var self = this;
            layer.prompt({
                title: '（当前：' + oid + ') 无效反馈扣服务费1.5/单',
                formType: 2,
                area: ['350px', '250px'],
                btn: ['确定', '取消']
            }, function (feedbackText, index) {
                layer.close(index);
                feedbackText = feedbackText.trim();

                if (feedbackText === '') {
                    layer.msg('反馈内容不能为空', { icon: 2 });
                    return;
                }
                layer.confirm('承诺:全天多次不定时处理，数分钟至数小时内回复' + '<br>我确实遇到了订单上存在的难题√' + '<br>我已定位到该问题并非我个人原因造成√' + '<br>我已初步核查问题，保证反馈的问题绝对真实√' + '<br>若反馈无效问题，我自愿被扣除服务费1.5/单√' + '<br>我希望反馈的问题能尽快解决，请尽快处理。', {
                    icon: 3,
                    title: '二次确认',
                    btn: ['确定并提交反馈', '取消']
                }, function (index) {
                    layer.close(index);

                    var load = layer.load();
                    $.get("/mqgd.php?act=feedback&oid=" + oid, { feedback: feedbackText }, function (data) {
                        layer.close(load);
                        if (data.code === 1) {
                            layer.msg('反馈成功：' + data.msg, { icon: 1 });
                        } else {
                            layer.msg('ERROR' + data.msg, { icon: 2 });
                        }
                    });
                }, function (index) {
                    layer.close(index);
                });
            });
        },
        copyToClipboard(text) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    layer.msg('已复制:' + text, { icon: 1 });
                }, (err) => {
                    layer.msg('复制失败: ' + err, { icon: 2 });
                });
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                layer.msg('已复制:' + text, { icon: 1 });
            }
        },
        copyAllToClipboard(res) {
            const combinedText = `${res.school} ${res.user} ${res.pass}`;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(combinedText).then(() => {
                    layer.msg('已复制全部信息: ' + combinedText, { icon: 1 });
                }, (err) => {
                    layer.msg('复制失败: ' + err, { icon: 2 });
                });
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = combinedText;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                layer.msg('已复制全部信息: ' + combinedText, { icon: 1 });
            }
        }
    },
});
</script>