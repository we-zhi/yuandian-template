<?php
$title = '对接管理';
 require_once('headiwk.php');
 if ($userrow['uid'] != 1) {
     exit("<script language='javascript'>window.location.href='login.php';</script>");
 }
 ?>

 <script src="../assets/js/element.js"></script>
 <style>
 :root{--radius-base:3px;}
 body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-y:auto;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}*{scrollbar-width:none!important;-ms-overflow-style:none!important}
 ::-webkit-scrollbar{display:none!important}
 .app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
 .wrapper-md.control{padding:0;margin:0}
 .help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px);width:100%}
 .real-content-wrapper{padding:24px}
 .page-title{text-align:center;margin-bottom:20px;border-bottom:1px solid #eceff3;padding-bottom:16px}
 .page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
 .page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
 *{box-sizing:border-box}
 .section-divider{height:1px;background:#e5e7eb;margin:16px 0 20px}
 .panel-body{overflow:visible!important;height:auto;padding:0}
 .panel{height:auto;overflow:visible;border:0;box-shadow:none;margin:0;background:transparent}
 .panel-heading{display:none}
 .main-layout{display:flex;flex-direction:column;gap:16px;position:relative;overflow:visible;align-items:stretch;max-width:1400px;margin:0 auto}
 .left-panel{width:100%;min-width:0;overflow:visible;padding:0;display:flex;flex-direction:column}
 .right-panel{width:100%;min-width:0;overflow:visible;padding:0;display:flex;flex-direction:column}
 .layout-divider{display:none}
 .topbar-card{background:transparent;border:0;box-shadow:none;padding:0}
 .topbar-row{display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap}
 .topbar-row .topbar-source{flex:2 1 320px;min-width:240px}
 .topbar-row .topbar-balance{flex:1 1 180px;min-width:160px}
 .topbar-row .topbar-deployed{flex:1 1 200px;min-width:160px}
 .topbar-row .topbar-clone{flex:1 1 180px;min-width:160px}
 .topbar-row .topbar-update{flex:1 1 180px;min-width:160px}
 .topbar-row .topbar-fetch{flex:1 1 180px;min-width:160px}
 .ops-row{display:flex;gap:16px;align-items:flex-start}
 .ops-card{flex:1 1 100%}
 .clone-btn{background:#10b981!important;border-color:#10b981!important;color:#fff!important}
 .clone-btn:hover{opacity:.9}
 .control-panel{padding:0;overflow:visible;scrollbar-width:none;-ms-overflow-style:none;background:transparent;border:0;border-radius:0;box-shadow:none}
 .control-panel::-webkit-scrollbar{display:none}
 .product-panel{padding:0;overflow:visible;scrollbar-width:none;-ms-overflow-style:none;background:transparent;border:0;border-radius:0;box-shadow:none;width:100%;max-width:100%}
 .product-panel::-webkit-scrollbar{display:none}
 .control-section{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);box-shadow:0 8px 24px rgba(15,23,42,.04);padding:16px}
 .control-section{background:transparent;border:0;box-shadow:none;padding:0;margin-top:14px;margin-bottom:16px}
 .product-panel-header{margin-bottom:16px}
 .control-section:last-child{margin-bottom:0}
 .section-title{font-size:16px;font-weight:700;color:#333;margin-bottom:15px;padding-left:10px;border-left:4px solid #409eff}
 .product-panel-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:15px;border-bottom:2px solid #f0f0f0}
 .product-panel-title{font-size:18px;font-weight:700;color:#333}
 .product-stats{display:flex;gap:15px;font-size:14px;color:#666;align-items:center;flex-wrap:wrap}
 .stat-item{background:transparent;padding:0;border-radius:0;display:flex;align-items:center}
 .stat-item .el-pagination{margin-left:10px}
 .selected-count-number{color:#e53935;font-weight:700}
 .section-divider{height:1px;background:#e5e7eb;margin:14px 0}
 .product-panel{background:transparent;border:none;box-shadow:none;padding:0}
 .form-row{display:flex;flex-wrap:wrap;align-items:flex-end;margin-bottom:15px}
 .form-group{flex:1;margin-right:10px;min-width:200px}
 .form-group:last-child{margin-right:0}
 .category-panel-header{display:flex;align-items:center;justify-content:space-between;width:100%;gap:10px}
 .category-title{flex-grow:1;margin-left:10px}
 .category-search{flex-shrink:0;width:200px;margin-left:10px}
 .category-actions{flex-shrink:0;margin-left:10px}
 .selected-count-badge{background:transparent;border-radius:0;color:#e53935;padding:0;font-size:12px;margin-left:10px;font-weight:700}
 .el-table td,.el-table th{white-space:nowrap}
 .el-card{margin-bottom:20px;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,.1)}
 .el-collapse-item__header{font-weight:700}
 .main-layout::before{display:none}
 .yjdj-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}

 .yjdj-product-table{width:100%;border-collapse:separate;border-spacing:0;background:#fff;min-width:520px}
 .yjdj-product-table thead th{background:#f8fafc;color:#475569;font-weight:700;font-size:12px;padding:10px 12px;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;white-space:nowrap}
 .yjdj-product-table thead th:first-child{border-left:1px solid #e5e7eb}
 .yjdj-product-table tbody td{padding:10px 12px;border-bottom:1px solid #eef2f7;border-right:1px solid #eef2f7;color:#0f172a;font-size:12px;background:#fff;white-space:nowrap}
 .yjdj-product-table tbody td:first-child{border-left:1px solid #eef2f7}
 .yjdj-product-table tbody tr.is-striped td{background:#fafbfc}
 .yjdj-product-table tbody tr:hover td{background:#f3f4f6}
 .yjdj-product-checkbox{display:flex;align-items:center;justify-content:center}
 .yjdj-product-checkbox input{width:14px;height:14px;cursor:pointer}
 .yjdj-table-scroll-inner{max-height:300px;overflow:auto;border-radius:3px}

 /* tinted outline buttons (本页统一按钮风格) */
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
 .btn-success,
 .clone-btn{
     background:rgba(103,194,58,.12)!important;
     border:1px solid rgba(103,194,58,.35)!important;
     color:var(--tint-success)!important;
 }
 .el-button--success:hover,.el-button--success:focus,
 .btn-success:hover,.btn-success:focus,
 .clone-btn:hover,.clone-btn:focus{
     background:rgba(103,194,58,.18)!important;
     border-color:rgba(103,194,58,.5)!important;
     color:var(--tint-success)!important;
     opacity:1!important;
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

 .el-button--warning,
 .btn-warning{
     background:rgba(230,162,60,.12)!important;
     border:1px solid rgba(230,162,60,.35)!important;
     color:var(--tint-warning)!important;
 }
 .el-button--warning:hover,.el-button--warning:focus,
 .btn-warning:hover,.btn-warning:focus{
     background:rgba(230,162,60,.18)!important;
     border-color:rgba(230,162,60,.5)!important;
     color:var(--tint-warning)!important;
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

 .el-button--default,
 .btn-default{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--default:hover,.el-button--default:focus,
 .btn-default:hover,.btn-default:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 .el-button--text{background:transparent!important;border-color:transparent!important;color:var(--tint-primary)!important}
 .el-button--text:hover,.el-button--text:focus{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important}

 /* 夜间模式适配（不改布局与功能） */
 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark #orderlist .panel,
 html.iwk-theme-dark #orderlist .panel-body,
 html.iwk-theme-dark #orderlist .panel.panel-default,
 html.iwk-theme-dark #orderlist .right-panel,
 html.iwk-theme-dark #orderlist .product-panel{background:transparent!important}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1{color:#ffffff}
 html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .section-divider{background:rgba(255,255,255,.10)}
 html.iwk-theme-dark .product-panel-title{color:#ffffff}
 html.iwk-theme-dark .product-stats{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .selected-count-number{color:#fecaca}

 /* 行内 label 颜色兜底（本页大量写死 #374151） */
 html.iwk-theme-dark label[style*="color:#374151"],
 html.iwk-theme-dark label[style*="color: #374151"],
 html.iwk-theme-dark label[style*="color:#1f2d3d"],
 html.iwk-theme-dark label[style*="color: #1f2d3d"]{color:#ffffff!important}

 html.iwk-theme-dark .topbar-source > label,
 [data-theme='dark'] .topbar-source > label{color:#ffffff!important}

 html.iwk-theme-dark label[style*="color:#374151"],
 html.iwk-theme-dark label[style*="color: #374151"],
 [data-theme='dark'] label[style*="color:#374151"],
 [data-theme='dark'] label[style*="color: #374151"]{color:#ffffff!important}

 html.iwk-theme-dark .section-title{color:#ffffff}
 html.iwk-theme-dark .product-panel-header{border-bottom-color:rgba(255,255,255,.10)}

 html.iwk-theme-dark .el-select .el-input__inner,
 html.iwk-theme-dark .el-input__inner,
 html.iwk-theme-dark .el-textarea__inner,
 html.iwk-theme-dark .form-control{background:#343a43!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}
 html.iwk-theme-dark .el-select .el-input__suffix,
 html.iwk-theme-dark .el-select .el-select__caret{color:rgba(255,255,255,.75)!important}

 html.iwk-theme-dark .el-collapse-item__header{background:#3a404a!important;color:#ffffff!important;border-bottom-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-collapse-item__wrap{background:#343a43!important;border-bottom-color:rgba(255,255,255,.10)!important}

 html.iwk-theme-dark .el-table{background:#343a43!important;color:#e5e7eb!important}
 html.iwk-theme-dark .el-table th.el-table__cell{background:#3a404a!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-table td.el-table__cell{background:#343a43!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.08)!important}
 html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped td.el-table__cell{background:rgba(255,255,255,.06)!important}
 html.iwk-theme-dark .el-table--enable-row-hover .el-table__body tr:hover>td.el-table__cell{background:rgba(255,255,255,.08)!important}

 html.iwk-theme-dark .yjdj-table-scroll{background:#343a43}
 html.iwk-theme-dark .el-table,
 html.iwk-theme-dark .el-table__body-wrapper,
 html.iwk-theme-dark .el-table__header-wrapper,
 html.iwk-theme-dark .el-table__footer-wrapper{background:#343a43!important}

 html.iwk-theme-dark .el-table--border,
 html.iwk-theme-dark .el-table--group{border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-table--border::after,
 html.iwk-theme-dark .el-table--group::after,
 html.iwk-theme-dark .el-table::before{background-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-table td.el-table__cell,
 html.iwk-theme-dark .el-table th.el-table__cell{border-right-color:rgba(255,255,255,.10)!important}

 html.iwk-theme-dark .el-table th.gutter,
 html.iwk-theme-dark .el-table td.gutter{background:#3a404a!important;border-bottom-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-table__border-left-patch{background:#3a404a!important}
 html.iwk-theme-dark .el-table__fixed-right-patch{background:#3a404a!important;border-bottom-color:rgba(255,255,255,.10)!important}

 html.iwk-theme-dark .el-table__fixed,
 html.iwk-theme-dark .el-table__fixed-right,
 html.iwk-theme-dark .el-table__fixed-header-wrapper,
 html.iwk-theme-dark .el-table__fixed-body-wrapper{background:#343a43!important}
 html.iwk-theme-dark .el-table__fixed-header-wrapper th.el-table__cell{background:#3a404a!important}
 html.iwk-theme-dark .el-table__fixed-body-wrapper td.el-table__cell{background:#343a43!important}
 html.iwk-theme-dark .el-table__fixed-right::before,
 html.iwk-theme-dark .el-table__fixed::before{background-color:rgba(255,255,255,.10)!important}

 html.iwk-theme-dark .yjdj-table-scroll-inner{background:#343a43}
 html.iwk-theme-dark .yjdj-product-table{background:#343a43}
 html.iwk-theme-dark .yjdj-product-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10);border-right-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .yjdj-product-table thead th:first-child{border-left-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .yjdj-product-table tbody td{background:#343a43;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08);border-right-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .yjdj-product-table tbody td:first-child{border-left-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .yjdj-product-table tbody tr.is-striped td{background:rgba(255,255,255,.06)}
 html.iwk-theme-dark .yjdj-product-table tbody tr:hover td{background:rgba(255,255,255,.08)}

 /* 夜间：ElementUI 下拉面板（选择会员/选择货源等） */
 html.iwk-theme-dark .el-select-dropdown{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-select-dropdown__item{color:#e5e7eb}
 html.iwk-theme-dark .el-select-dropdown__item.hover,
 html.iwk-theme-dark .el-select-dropdown__item:hover{background:rgba(255,255,255,.08)}
 html.iwk-theme-dark .el-select-dropdown__item.selected{color:#ffffff;font-weight:700}
 html.iwk-theme-dark .el-select-dropdown__empty{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .el-select-dropdown__wrap::-webkit-scrollbar{width:6px}
 html.iwk-theme-dark .el-select-dropdown__wrap::-webkit-scrollbar-thumb{background:rgba(255,255,255,.18);border-radius:3px}

 /* 夜间：layer 弹窗（本页大量使用 layer.open） */
 html.iwk-theme-dark .layui-layer{background:#343a43!important;color:#e5e7eb!important;border:1px solid rgba(255,255,255,.10)!important;box-shadow:0 18px 40px rgba(0,0,0,.45)!important}
 html.iwk-theme-dark .layui-layer-title{background:#3a404a!important;color:#ffffff!important;border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-setwin .layui-layer-close1,
 html.iwk-theme-dark .layui-layer-setwin .layui-layer-close2{filter:invert(1) grayscale(1);opacity:.85}
 html.iwk-theme-dark .layui-layer-content{background:#343a43!important;color:#e5e7eb!important}
 html.iwk-theme-dark .layui-layer-content .form-control{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}
 html.iwk-theme-dark .layui-layer-btn{background:#3a404a!important;border-top:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-btn a{border-radius:3px!important;box-shadow:none!important}
 html.iwk-theme-dark .layui-layer-btn .layui-layer-btn0{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 html.iwk-theme-dark .layui-layer-btn .layui-layer-btn0:hover{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
 }
 html.iwk-theme-dark .layui-layer-btn .layui-layer-btn1{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 html.iwk-theme-dark .layui-layer-btn .layui-layer-btn1:hover{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
 }

 /* 夜间：ElementUI Dialog/Message/Loading（本页改为 ElementUI 弹窗） */
 html.iwk-theme-dark .v-modal{background:rgba(0,0,0,.55)!important}
 html.iwk-theme-dark .el-dialog__wrapper{background:transparent!important}
 html.iwk-theme-dark .el-dialog__wrapper .el-dialog{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important;box-shadow:0 18px 40px rgba(0,0,0,.45)!important}
 html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-dialog__title{color:#ffffff!important}
 html.iwk-theme-dark .el-dialog__body{color:rgba(255,255,255,.84)!important}
 html.iwk-theme-dark .el-dialog__headerbtn .el-dialog__close{color:rgba(255,255,255,.72)!important}
 html.iwk-theme-dark .el-dialog__headerbtn:hover .el-dialog__close{color:#ffffff!important}
 html.iwk-theme-dark .el-message{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-message .el-message__content{color:#e5e7eb!important}
 html.iwk-theme-dark .el-message-box{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .el-message-box__title{color:#ffffff!important}
 html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.80)!important}
 html.iwk-theme-dark .el-message-box__headerbtn .el-message-box__close{color:rgba(255,255,255,.72)!important}
 html.iwk-theme-dark .el-message-box__headerbtn:hover .el-message-box__close{color:#ffffff!important}
 html.iwk-theme-dark .el-loading-mask{background-color:rgba(0,0,0,.45)!important}
  @media (max-width:768px){.panel-body{height:auto!important;overflow:visible!important}
   .panel{height:auto;overflow:visible}
   .main-layout{flex-direction:column;height:auto;overflow:visible}
  .main-layout::before{display:none}
  .left-panel,.right-panel{flex:none;width:100%;padding:0;height:auto;overflow:visible}
  .layout-divider{display:none}
  .control-panel,.product-panel{height:auto;overflow:visible;padding:0}
  .right-panel{margin-top:20px}
  .topbar-row{flex-wrap:wrap}
   .topbar-row .topbar-source{flex:1 1 100%;min-width:auto}
   .topbar-row .topbar-balance{flex:1 1 100%}
   .topbar-row .topbar-deployed{flex:1 1 100%}
   .topbar-row .topbar-clone{flex:1 1 100%}
   .topbar-row .topbar-update{flex:1 1 100%}
   .topbar-row .topbar-fetch{flex:1 1 100%}
   .topbar-row .el-button{width:100%;min-height:44px;font-size:15px;line-height:1.2}
   .topbar-row .el-button--mini{font-size:15px}
   .ops-row{flex-direction:column}
   .ops-card{flex:1 1 100%}
 .form-group{flex:100%;margin-right:0;margin-bottom:10px;min-width:auto}
 .real-content-wrapper{padding:16px}
 .product-panel-header{flex-direction:column;align-items:flex-start;gap:10px}
 .el-collapse-item__header{height:auto!important;line-height:1.35!important;align-items:flex-start!important;padding:10px 12px!important;white-space:normal!important}
 .el-collapse-item__header .el-collapse-item__arrow{margin-top:2px}
 .category-panel-header{flex-wrap:wrap;justify-content:flex-start;align-items:flex-start;row-gap:8px}
 .category-panel-header .el-checkbox{flex:0 0 auto;margin-top:2px}
 .category-title{flex:1 1 calc(100% - 28px);margin-left:10px;white-space:normal;word-break:break-word;line-height:1.35}
 .selected-count-badge{flex:0 0 auto;margin-left:10px;margin-top:2px;display:inline-block}
 .category-search{flex:1 1 100%;width:100%;margin-left:0}
 .category-actions{flex:1 1 100%;margin-left:0;display:flex;gap:8px}
 .category-actions .btn{flex:1 1 0;min-height:36px}
  .stat-item{flex:1 1 auto}
  .yjdj-table-scroll .el-table{min-width:520px}
  .yjdj-table-scroll .el-table__body-wrapper{overflow-x:auto}
  .yjdj-table-scroll .el-table__header-wrapper{overflow-x:auto}
 }
  </style> 
  <div class="app-content-body"> 
   <div class="wrapper-md control" id="orderlist">
    <div class="help-card">
    <div class="real-content-wrapper">
     <div class="panel panel-default"> 
      <div class="panel-body"> 
       <div class="main-layout">
        <div class="left-panel">
         <div class="topbar-card">
          <div class="topbar-row">
           <div class="topbar-source">
            <label for="keyword" style="margin:0 0 6px;display:block;font-weight:700;color:#374151">选择货源</label>
            <el-select id="select" v-model="cx.hid" filterable="" placeholder="选择货源" style="width:100%" @change="onSourceChange"> 
                               <el-option label="输入关键词搜索并选择货源" value=""></el-option>
                               <?php
                               $a = $DB->query("select * from qingka_wangke_huoyuan");
                               while ($row = $DB->fetch($a)) {
                                   echo '<el-option label="' .'hid '.$row['hid'] .' '. $row['name'] . '" value="' . $row['hid'] . '"></el-option>';
                               }
                               ?>
                           </el-select>
           </div>
           <div class="topbar-balance">
            <label style="margin:0 0 6px;display:block;font-weight:700;color:#374151">&nbsp;</label>
            <el-button type="success" plain disabled style="width:100%;text-align:left">
             账户余额：{{ sourceBalance || '--' }}
            </el-button>
           </div>
           <div class="topbar-deployed">
            <label style="margin:0 0 6px;display:block;font-weight:700;color:#374151">&nbsp;</label>
            <el-button type="info" plain disabled style="width:100%;text-align:left">
             已上架：{{ sourceDeployedCount || '--' }}
            </el-button>
           </div>
           <div class="topbar-clone">
            <label style="margin:0 0 6px;display:block;font-weight:700;color:#374151">&nbsp;</label>
            <el-button class="clone-btn" @click="startOneKeyClone" :disabled="!cx.hid || isFetchingProducts" style="width:100%">
             一键克隆
            </el-button>
           </div>
           <div class="topbar-update">
            <label style="margin:0 0 6px;display:block;font-weight:700;color:#374151">&nbsp;</label>
            <el-button type="danger" @click="openUpdateDialog" :disabled="!cx.hid" style="width:100%">
             更新商品信息
            </el-button>
           </div>
           <div class="topbar-fetch">
            <label style="margin:0 0 6px;display:block;font-weight:700;color:#374151">&nbsp;</label>
            <el-button type="warning" @click="fetchAllProducts" :disabled="!cx.hid || isFetchingProducts" style="width:100%">
             {{ isFetchingProducts ? (fetchProgressText || '正在获取...') : '获取商品' }}
            </el-button>
           </div>
          </div>

          <!-- 加价计算模板：成本价实时可见，调价后整表联动 -->
          <div class="markup-bar">
            <div class="markup-field">
              <label class="markup-label">加价计算方式</label>
              <select class="form-control" v-model="multiplyByFive" @change="onMarkupChange">
                <option value="1">倍率加价：成本 × 倍率（1.5 = 加价50%，2 = 翻倍）</option>
                <option value="2">倍率 × 费率：成本 × 倍率 × 5（29系统费率，填5 = 跟源站价完全相同）</option>
                <option value="0">固定加价：成本 + 加价金额</option>
              </select>
            </div>
            <div class="markup-field">
              <label class="markup-label">{{ String(multiplyByFive) === '0' ? '加价金额（元）' : '加价倍率' }}</label>
              <input type="number" step="0.01" min="0" class="form-control" v-model="markupMultiplier" @input="onMarkupChange" placeholder="例：1.5 / 2 / 5" />
            </div>
            <div class="markup-field markup-formula">
              <label class="markup-label">当前公式（实时）</label>
              <div class="markup-formula-text">
                <template v-if="String(multiplyByFive) === '0'">最终售价 = 成本 + {{ markNum(markupMultiplier) }}</template>
                <template v-else-if="String(multiplyByFive) === '2'">最终售价 = 成本 × {{ markNum(markupMultiplier) }} × 5</template>
                <template v-else>最终售价 = 成本 × {{ markNum(markupMultiplier) }}</template>
                <span class="markup-example">例：成本 10.00 元 → 售价 <b class="c-sell">{{ markExampleFinal }}</b> 元 → 利润 <b class="c-profit">{{ markExampleProfit }}</b> 元</span>
              </div>
            </div>
            <div class="markup-field markup-tip">
              <label class="markup-label">&nbsp;</label>
              <div class="markup-tip-text">商品列表已同步显示<b>成本价 / 加价后售价 / 单条利润</b>，下方弹窗也会带入此设置。</div>
            </div>
          </div>
        </div>

        <div class="section-divider"></div>

        <div class="right-panel">
         <div class="product-panel">
         <div class="product-panel-header">
          <div class="product-panel-title">对接商品列表</div>
          <div class="product-stats">
           <div class="stat-item">总商品: {{ products.length }}</div>
           <div class="stat-item">已选中: <span class="selected-count-number">{{ totalSelectedCount }}</span></div>
           <div class="stat-item">分类数: {{ groupedProducts.length }}</div>
           <div class="stat-item">
            <el-button type="primary" size="mini" @click="openBaseOpsDialog('selected')" :disabled="totalSelectedCount === 0">上架选中商品</el-button>
           </div>
          </div>
         </div>

         <div v-if="groupedProducts.length > 0" style="margin-bottom: 20px;">
              <div class="form-row"> 
                <div class="form-group col-md-6"> 
                 <label>全局搜索商品名称</label> 
                 <div class="input-group"> 
                  <input type="text" class="form-control" v-model="tempGlobalSearchName" placeholder="输入关键词后点击搜索" /> 
                  <span class="input-group-btn"> <button class="btn btn-default" @click="applyGlobalSearch" :disabled="isSearching"> <span v-if="isSearching"><i class="fa fa-spinner fa-spin"></i> 搜索中...</span> <span v-else="">搜索</span> </button> </span> 
                 </div> 
                </div> 
                <div class="form-group col-md-6"> 
                 <label>全局过滤分类ID</label> 
                 <div class="input-group"> 
                  <input type="text" class="form-control" v-model="tempGlobalSearchFenlei" placeholder="输入分类ID后点击搜索" /> 
                  <span class="input-group-btn"> <button class="btn btn-default" @click="applyGlobalSearch" :disabled="isSearching"> <span v-if="isSearching"><i class="fa fa-spinner fa-spin"></i> 搜索中...</span> <span v-else="">搜索</span> </button> </span> 
                 </div> 
                </div> 
               </div>
            </div>
            <div v-if="groupedProducts.length > 0" style="height: calc(100% - 200px); overflow-y: auto;">
                <el-collapse v-model="activeCategoryPanels" accordion=""> 
                  <el-collapse-item v-for="group in filteredGroupedProducts" :key="group.fenlei" :name="group.fenlei"> 
                   <template slot="title"> 
                    <div class="category-panel-header"> 
                     <el-checkbox :indeterminate="isCategoryPartiallySelected(group.fenlei)" v-model="selectedCategories[group.fenlei]" @change="(val) => toggleCategorySelection(group.fenlei, val)"></el-checkbox> 
                     <span class="category-title">分类: {{ group.fenleiName || '未知' }} (ID: {{ group.fenlei }}) (共 {{ group.products.length }} 个商品)</span> 
                     <span v-if="getCategorySelectedCount(group.fenlei) > 0" class="selected-count-badge"> 已选 {{ getCategorySelectedCount(group.fenlei) }} </span> 
                     <div class="category-search"> 
                      <input type="text" class="form-control input-sm" :placeholder="`搜索分类 ${group.fenlei} 商品`" v-model="categorySearchTerms[group.fenlei]" @input="(e) => updateCategorySearch(group.fenlei, e.target.value)" /> 
                     </div> 
                     <div class="category-actions"> 
                      <button class="btn btn-primary btn-xs" @click.stop="openBaseOpsDialog('category', group.fenlei)" style="margin-right:6px;">对接该分类</button>
                     </div> 
                    </div> 
                   </template> 
                   <div class="yjdj-table-scroll">
                    <div class="yjdj-table-scroll-inner">
                     <table class="yjdj-product-table">
                      <thead>
                       <tr>
                        <th style="width:50px;text-align:center;">
                         <span class="yjdj-product-checkbox">
                          <input type="checkbox"
                            :checked="!!selectedCategories[group.fenlei]"
                            :indeterminate.prop="isCategoryPartiallySelected(group.fenlei)"
                            @change="onToggleAllInCategory(group.fenlei, $event.target.checked)" />
                         </span>
                        </th>
                        <th>商品名</th>
                        <th style="width:90px;">CID</th>
                        <th style="width:90px;">成本价</th>
                        <th style="width:100px;">加价后售价</th>
                        <th style="width:90px;">单条利润</th>
                       </tr>
                      </thead>
                      <tbody>
                       <tr v-for="(p, idx2) in getFilteredProductsForCategory(group)" :key="p.cid" :class="idx2 % 2 === 1 ? 'is-striped' : ''">
                        <td style="text-align:center;">
                         <span class="yjdj-product-checkbox">
                          <input type="checkbox"
                            :checked="isProductSelected(group.fenlei, p.cid)"
                            @change="onProductToggle(group.fenlei, p, $event.target.checked)" />
                         </span>
                        </td>
                        <td>{{ p.name }}</td>
                        <td>{{ p.cid }}</td>
                        <td class="yjdj-cost">¥{{ markNum(p.price) }}</td>
                        <td class="yjdj-sell">¥{{ markFinal(p.price) }}</td>
                        <td class="yjdj-profit" :class="markProfit(p.price) < 0 ? 'neg' : ''">¥{{ markProfit(p.price) }}</td>
                       </tr>
                      </tbody>
                     </table>
                    </div>
                   </div>
                  </el-collapse-item> 
                 </el-collapse>
            </div>
            
            <div v-else-if="products.length > 0" style="text-align: center; padding: 50px;">
              <p>正在按分类组织商品，请稍候...</p>
            </div>
            <div v-else style="text-align: center; padding: 50px; color: #999;">
              <p>请先选择货源并获取商品</p>
            </div>
          </div>
         </div>
        </div>
       </div>
      </div>
 
     </div> 
    </div> 

     <el-dialog :title="baseOpsTitle" :visible.sync="baseOpsDialogVisible" :width="dialogWidth" :close-on-click-modal="false" append-to-body>
        <div style="padding:4px 2px;">
            <div class="form-group" style="margin-bottom:10px;">
                <label style="display:block;margin-bottom:6px;">是否新建分类</label>
                <select class="form-control" v-model="baseOpsForm.createNewCategory">
                    <option value="0">否</option>
                    <option value="1">是</option>
                </select>
            </div>

            <div class="form-group" v-show="String(baseOpsForm.createNewCategory) !== '1'" style="margin-bottom:10px;">
                <label style="display:block;margin-bottom:6px;">上架分类ID</label>
                <input class="form-control" placeholder="请输入本地分类ID" v-model="baseOpsForm.localCategoryId" />
            </div>

            <div class="form-group" v-show="String(baseOpsForm.createNewCategory) === '1'" style="margin-bottom:10px;">
                <label style="display:block;margin-bottom:6px;">新建分类名称</label>
                <input class="form-control" placeholder="请输入新建分类名称" v-model="baseOpsForm.newCategoryName" />
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <div class="form-group" style="flex:1 1 160px;min-width:160px;margin-bottom:10px;">
                    <label style="display:block;margin-bottom:6px;">{{ String(baseOpsForm.calc) === '0' ? '加价金额（元）' : '加价倍率' }}</label>
                    <input class="form-control" placeholder="例：1.5 / 2 / 5" v-model="baseOpsForm.markup" />
                </div>
                <div class="form-group" style="flex:1 1 260px;min-width:240px;margin-bottom:10px;">
                    <label style="display:block;margin-bottom:6px;">加价计算方式</label>
                    <select class="form-control" v-model="baseOpsForm.calc">
                        <option value="1">倍率加价：成本 × 倍率（1.5 = 加价50%）</option>
                        <option value="2">倍率 × 费率：成本 × 倍率 × 5（29系统费率，填5=跟源站价）</option>
                        <option value="0">固定加价：成本 + 加价金额</option>
                    </select>
                </div>
                <div class="form-group" style="flex:1 1 200px;min-width:200px;margin-bottom:10px;">
                    <label style="display:block;margin-bottom:6px;">处理已有商品</label>
                    <select class="form-control" v-model="baseOpsForm.skipExisting">
                        <option value="1">跳过已有商品</option>
                        <option value="0">不跳过</option>
                    </select>
                </div>
            </div>

            <div class="price-preview">
                <span class="price-preview-label">加价公式（实时）：</span>
                <template v-if="String(baseOpsForm.calc) === '0'">最终售价 = 成本 + {{ markNum(baseOpsForm.markup) }}</template>
                <template v-else-if="String(baseOpsForm.calc) === '2'">最终售价 = 成本 × {{ markNum(baseOpsForm.markup) }} × 5</template>
                <template v-else>最终售价 = 成本 × {{ markNum(baseOpsForm.markup) }}</template>
                <span class="price-preview-example">　例：成本 10.00 元 → 售价 <b style="color:#f56c6c">{{ previewBy(baseOpsForm.markup, baseOpsForm.calc, 10) }}</b> 元 → 利润 <b style="color:#67c23a">{{ previewProfitBy(baseOpsForm.markup, baseOpsForm.calc, 10) }}</b> 元</span>
            </div>

            <div style="margin-top:6px;color:#6b7280;font-size:12px;line-height:1.5;">
                确认后将立即开始执行对接/上架。
            </div>
        </div>
        <span slot="footer" class="dialog-footer">
            <el-button @click="baseOpsDialogVisible=false">取消</el-button>
            <el-button type="primary" @click="confirmBaseOpsDialog">确认并执行</el-button>
        </span>
     </el-dialog>

     <el-dialog title="一键克隆确认" :visible.sync="cloneDialogVisible" :width="dialogWidth" :close-on-click-modal="false" append-to-body>
        <div style="padding:4px 2px;">
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1 1 180px;min-width:180px;">
                    <label style="display:block;margin-bottom:6px;">{{ String(cloneForm.calc) === '0' ? '加价金额（元）' : '加价倍率' }}</label>
                    <input class="form-control" v-model="cloneForm.price" placeholder="例：1.5 / 2 / 5" />
                </div>
                <div style="flex:1 1 260px;min-width:240px;">
                    <label style="display:block;margin-bottom:6px;">加价计算方式</label>
                    <select class="form-control" v-model="cloneForm.calc">
                        <option value="1">倍率加价：成本 × 倍率（1.5 = 加价50%）</option>
                        <option value="2">倍率 × 费率：成本 × 倍率 × 5（29系统费率，填5=跟源站价）</option>
                        <option value="0">固定加价：成本 + 加价金额</option>
                    </select>
                </div>
                <div style="flex:1 1 200px;min-width:200px;">
                    <label style="display:block;margin-bottom:6px;">处理已有商品</label>
                    <select class="form-control" v-model="cloneForm.skipExisting">
                        <option value="1">跳过已有商品</option>
                        <option value="0">不跳过(更新价格/内容)</option>
                    </select>
                </div>
            </div>

            <div class="price-preview">
                <span class="price-preview-label">加价公式（实时）：</span>
                <template v-if="String(cloneForm.calc) === '0'">最终售价 = 成本 + {{ markNum(cloneForm.price) }}</template>
                <template v-else-if="String(cloneForm.calc) === '2'">最终售价 = 成本 × {{ markNum(cloneForm.price) }} × 5</template>
                <template v-else>最终售价 = 成本 × {{ markNum(cloneForm.price) }}</template>
                <span class="price-preview-example">　例：成本 10.00 元 → 售价 <b style="color:#f56c6c">{{ previewBy(cloneForm.price, cloneForm.calc, 10) }}</b> 元 → 利润 <b style="color:#67c23a">{{ previewProfitBy(cloneForm.price, cloneForm.calc, 10) }}</b> 元</span>
            </div>

            <div style="margin-top:12px;color:#6b7280;font-size:12px;line-height:1.5;">
                确认后开始对接，将按每50个分批执行并实时输出进度。
            </div>

            <div style="margin-top:12px;height:280px;overflow:auto;background:#0b1220;color:#e5e7eb;border-radius:6px;padding:10px;font-family:monospace;font-size:12px;white-space:pre-wrap;" ref="cloneLog">
                {{ cloneLogText }}
            </div>
        </div>
        <span slot="footer" class="dialog-footer">
            <el-button @click="cloneDialogVisible=false" :disabled="cloneRunning">关闭</el-button>
            <el-button type="primary" @click="confirmCloneStart" :loading="cloneRunning">确认并开始</el-button>
        </span>
     </el-dialog>

     <el-dialog title="更新商品信息" :visible.sync="updateDialogVisible" :width="dialogWidth" :close-on-click-modal="false" append-to-body>
        <div style="padding:4px 2px;">
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:1 1 220px;min-width:220px;">
                    <label style="display:block;margin-bottom:6px;">上游分类(默认全部)</label>
                    <select class="form-control" v-model="updateForm.upstreamCategoryId">
                        <option v-for="opt in updateCategoryOptions" :key="String(opt.value)" :value="String(opt.value)">{{ opt.label }}</option>
                    </select>
                </div>
                <div style="flex:1 1 160px;min-width:160px;">
                    <label style="display:block;margin-bottom:6px;">{{ ['0'].indexOf(String(updateForm.calc)) !== -1 ? '加价金额（元）' : '加价倍率' }}</label>
                    <input class="form-control" v-model="updateForm.priceRatio" placeholder="加价" />
                </div>
                <div style="flex:1 1 280px;min-width:260px;">
                    <label style="display:block;margin-bottom:6px;">计算方式</label>
                    <select class="form-control" v-model="updateForm.calc">
                        <option value="1">倍率加价：成本 × 倍率（1.5 = 加价50%）</option>
                        <option value="2">倍率 × 费率：成本 × 倍率 × 5（29系统费率，填5=跟源站价）</option>
                        <option value="0">固定加价：成本 + 加价金额</option>
                        <option value="3">不更新价格只更新介绍</option>
                        <option value="4">不更新价格只更新介绍和商品名</option>
                        <option value="5">同步上游下架商品（不会删除）</option>
                    </select>
                </div>
            </div>

            <div class="price-preview" v-if="['0','1','2'].indexOf(String(updateForm.calc)) !== -1">
                <span class="price-preview-label">加价公式（实时）：</span>
                <template v-if="String(updateForm.calc) === '0'">最终售价 = 成本 + {{ markNum(updateForm.priceRatio) }}</template>
                <template v-else-if="String(updateForm.calc) === '2'">最终售价 = 成本 × {{ markNum(updateForm.priceRatio) }} × 5</template>
                <template v-else>最终售价 = 成本 × {{ markNum(updateForm.priceRatio) }}</template>
                <span class="price-preview-example">　例：成本 10.00 元 → 售价 <b style="color:#f56c6c">{{ previewBy(updateForm.priceRatio, updateForm.calc, 10) }}</b> 元 → 利润 <b style="color:#67c23a">{{ previewProfitBy(updateForm.priceRatio, updateForm.calc, 10) }}</b> 元</span>
            </div>

            <div style="margin-top:12px;height:220px;overflow:auto;background:#0b1220;color:#e5e7eb;border-radius:6px;padding:10px;font-family:monospace;font-size:12px;white-space:pre-wrap;" ref="updateLog">
                {{ updateLogText }}
            </div>
        </div>
        <span slot="footer" class="dialog-footer">
            <el-button @click="updateDialogVisible=false" :disabled="updateRunning">关闭</el-button>
            <el-button type="primary" @click="confirmUpdateStart" :loading="updateRunning">确认并开始</el-button>
        </span>
     </el-dialog>

    <?php require_once("footer.php");?>
  <script>
new Vue({
  el: "#orderlist",
  data: {
    cx: { hid: "" },
    isFetchingProducts: false,
    fetchProgressTotal: 0,
    fetchProgressDone: 0,
    loadingInstance: null,
    baseOpsDialogVisible: false,
    baseOpsTitle: '',
    baseOpsActionType: '',
    baseOpsFenlei: '',
    baseOpsForm: {
        createNewCategory: '0',
        localCategoryId: '',
        newCategoryName: '',
        markup: '',
        calc: '1',
        skipExisting: '1'
    },
    cloneDialogVisible: false,
    cloneRunning: false,
    cloneForm: {
        price: '',
        calc: '1',
        skipExisting: '1'
    },
    cloneLogText: '等待开始...',
    updateDialogVisible: false,
    updateRunning: false,
    updateForm: {
        upstreamCategoryId: 'all',
        priceRatio: '',
        calc: '1'
    },
    updateCategoryOptions: [{value:'all',label:'全部更新'}],
    updateLogText: '等待开始...',
    updateTaskToken: '',
    updateTaskOffset: 0,
    updateTaskTotal: 0,
    createNewCategory: '0',
    newCategoryName: '',
    products: [],
    groupedProducts: [],
    selectedCidsPerCategory: {},
    selectedCategories: {},
    localCategoryId: '',
    markupMultiplier: '',
    multiplyByFive: '2',
    skipExisting: '1',
    upstreamCategoryIdForPrice: '',
    upstreamCategoryId: 'all',
    upstreamCategoryOptions: [],
    priceRatio: '',
    multiplyByFiveForPrice: '2',
    oldKeyword: '',
    newKeyword: '',
    effectScope: 'all',
    scopeId: '',
    prefix: '',
    prefixEffectScope: 'category',
    prefixScopeId: '',
    deleteDuplicateScope: 'all',
    deleteDuplicateScopeId: '',
    deleteDuplicateStrategy: 'keep_larger',
    globalSearchName: '',
    globalSearchFenlei: '',
    categorySearchTerms: {},
    activeCategoryPanels: '',
    filteredProductsCache: {},
    tempGlobalSearchName: '',
    tempGlobalSearchFenlei: '',
    appliedGlobalSearchName: '',
    appliedGlobalSearchFenlei: '',
    isSearching: false,
    advancedActiveNames: ['0'],
    sourceBalance: '',
    sourceDeployedCount: '',
    loadedAllData: false
  },
  computed: {
    dialogWidth() {
        try {
            return (window && window.innerWidth && window.innerWidth <= 768) ? '94vw' : '760px';
        } catch (e) {
            return '760px';
        }
    },
    fetchProgressText() {
        if (!this.isFetchingProducts) return '';
        if (!this.fetchProgressTotal) return '正在获取...';
        return `正在处理 ${this.fetchProgressDone}/${this.fetchProgressTotal}`;
    },
    filteredGroupedProducts() {
        if (this.groupedProducts.length === 0) return [];
        return this.groupedProducts.filter(group => {
            const globalFenleiMatch = this.appliedGlobalSearchFenlei === '' || group.fenlei.toString() === this.appliedGlobalSearchFenlei.trim();
            if (!globalFenleiMatch) return false;
            if (this.appliedGlobalSearchName.trim() !== '') {
                const hasMatchingProduct = group.products.some(p =>
                    p.name.toLowerCase().includes(this.appliedGlobalSearchName.toLowerCase().trim())
                );
                if (!hasMatchingProduct) return false;
            }
            return true;
        }).map(group => {
            const searchTerm = this.categorySearchTerms[group.fenlei] || '';
            let filteredProducts = group.products;
            if (searchTerm.trim() !== '') {
                filteredProducts = filteredProducts.filter(p =>
                    p.name.toLowerCase().includes(searchTerm.toLowerCase().trim())
                );
            }
            if (this.appliedGlobalSearchName.trim() !== '' && (searchTerm.trim() === '' || this.appliedGlobalSearchName.toLowerCase().trim() !== searchTerm.toLowerCase().trim())) {
                filteredProducts = filteredProducts.filter(p =>
                    p.name.toLowerCase().includes(this.appliedGlobalSearchName.toLowerCase().trim())
                );
            }
            return {
                ...group,
                products: filteredProducts
            };
        });
    },
    totalSelectedCount() {
        let count = 0;
        for (const fenlei in this.selectedCidsPerCategory) {
            count += this.selectedCidsPerCategory[fenlei].length;
        }
        return count;
    }
  },
  methods: {
    markNum(v) {
        const n = parseFloat(v);
        return isNaN(n) ? '0.00' : n.toFixed(2);
    },
    calcPriceBy(base, ratio, calc) {
        const b = parseFloat(base) || 0;
        const r = parseFloat(ratio);
        if (isNaN(r)) return 0;
        const c = String(calc);
        if (c === '0') return b + r;
        if (c === '2') return b * r * 5;
        return b * r;
    },
    markFinal(base) {
        return this.markNum(this.calcPriceBy(base, this.markupMultiplier, this.multiplyByFive));
    },
    markProfit(base) {
        const b = parseFloat(base) || 0;
        return this.calcPriceBy(base, this.markupMultiplier, this.multiplyByFive) - b;
    },
    markExampleFinal() {
        return this.markNum(this.calcPriceBy(10, this.markupMultiplier, this.multiplyByFive));
    },
    markExampleProfit() {
        return this.markNum(this.calcPriceBy(10, this.markupMultiplier, this.multiplyByFive) - 10);
    },
    previewBy(ratio, calc, base) {
        return this.markNum(this.calcPriceBy(base, ratio, calc));
    },
    previewProfitBy(ratio, calc, base) {
        return this.markNum(this.calcPriceBy(base, ratio, calc) - (parseFloat(base) || 0));
    },
    onMarkupChange() {
        // 乘法/×5/加法共用 markupMultiplier，切换计算方式后按新规则实时重算
        const v = String(this.multiplyByFive);
        const num = parseFloat(this.markupMultiplier);
        if (v === '0') {
            if (isNaN(num) || num < 0) this.markupMultiplier = '5';
        } else if (v === '2') {
            if (isNaN(num) || num <= 0) this.markupMultiplier = '1';
        } else {
            if (isNaN(num) || num <= 0) this.markupMultiplier = '1.5';
        }
    },
    isMobileView() {
        try {
            return window && window.innerWidth && window.innerWidth <= 768;
        } catch (e) {
            return false;
        }
    },
    openBaseOpsDialog(actionType, fenlei) {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }

        this.baseOpsActionType = String(actionType || '');
        this.baseOpsFenlei = (fenlei !== undefined && fenlei !== null) ? String(fenlei) : '';
        this.baseOpsTitle = (this.baseOpsActionType === 'category') ? ('对接分类 ' + this.baseOpsFenlei) : '上架选中商品';

        this.baseOpsForm.createNewCategory = (this.createNewCategory !== '' && this.createNewCategory != null) ? String(this.createNewCategory) : '0';
        this.baseOpsForm.localCategoryId = (this.localCategoryId !== '' && this.localCategoryId != null) ? String(this.localCategoryId) : '';
        this.baseOpsForm.newCategoryName = (this.newCategoryName !== '' && this.newCategoryName != null) ? String(this.newCategoryName) : '';
        this.baseOpsForm.markup = (this.markupMultiplier !== '' && this.markupMultiplier != null) ? String(this.markupMultiplier) : '';
        this.baseOpsForm.calc = (this.multiplyByFive !== '' && this.multiplyByFive != null) ? String(this.multiplyByFive) : '2';
        this.baseOpsForm.skipExisting = (this.skipExisting !== '' && this.skipExisting != null) ? String(this.skipExisting) : '1';

        this.baseOpsDialogVisible = true;
    },
    confirmBaseOpsDialog() {
        const createNewCategory = String(this.baseOpsForm.createNewCategory || '0');
        const localCategoryId = String(this.baseOpsForm.localCategoryId || '').trim();
        const newCategoryName = String(this.baseOpsForm.newCategoryName || '').trim();
        const markup = String(this.baseOpsForm.markup || '').trim();
        const calc = String(this.baseOpsForm.calc || '2');
        const skipExisting = String(this.baseOpsForm.skipExisting || '1');

        if (createNewCategory === '1') {
            if (!newCategoryName) {
                this.$message.error({message: '请输入新建分类的名称', duration: 1800});
                return;
            }
        } else {
            if (!localCategoryId) {
                this.$message.error({message: '请输入上架分类ID', duration: 1800});
                return;
            }
        }
        if (!markup) {
            this.$message.error({message: '请输入加价', duration: 1800});
            return;
        }

        this.createNewCategory = createNewCategory;
        this.localCategoryId = createNewCategory === '1' ? '' : localCategoryId;
        this.newCategoryName = createNewCategory === '1' ? newCategoryName : '';
        this.markupMultiplier = markup;
        this.multiplyByFive = calc;
        this.skipExisting = skipExisting;

        this.baseOpsDialogVisible = false;

        if (this.baseOpsActionType === 'category') {
            this.upstreamCategoryId = String(this.baseOpsFenlei);
            this.startIntegrationByCategory();
        } else {
            this.startIntegrationSelected();
        }
    },
    startOneKeyClone() {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }

        this.cloneForm.price = (this.markupMultiplier !== '' && this.markupMultiplier !== null) ? String(this.markupMultiplier) : '';
        this.cloneForm.calc = (this.multiplyByFive !== '' && this.multiplyByFive !== null) ? String(this.multiplyByFive) : '2';
        this.cloneForm.skipExisting = (this.skipExisting !== '' && this.skipExisting !== null) ? String(this.skipExisting) : '1';
        this.cloneLogText = '等待开始...';
        this.cloneRunning = false;
        this.cloneDialogVisible = true;
    },
    appendCloneLog(text) {
        const line = String(text);
        const prev = (this.cloneLogText === '等待开始...') ? '' : (this.cloneLogText + "\n");
        this.cloneLogText = prev + line;
        this.$nextTick(function(){
            try {
                const el = this.$refs && this.$refs.cloneLog ? this.$refs.cloneLog : null;
                if (el) el.scrollTop = el.scrollHeight;
            } catch (e) {}
        }.bind(this));
    },
    confirmCloneStart() {
        const priceStr = String(this.cloneForm.price || '').trim();
        const calcStr = String(this.cloneForm.calc || '2');
        const skipStr = String(this.cloneForm.skipExisting || '1');
        const price = parseFloat(priceStr);
        if (!isFinite(price) || priceStr === '') {
            this.$message.error({message: '请填写正确的上架价格/加价值', duration: 1800});
            return;
        }

        this.markupMultiplier = String(priceStr);
        this.multiplyByFive = String(calcStr);
        this.skipExisting = String(skipStr);

        this.cloneRunning = true;
        this.appendCloneLog('开始请求...');

        const hid = encodeURIComponent(this.cx.hid);
        const batchSize = 50;
        let token = '';
        let offset = 0;

        const step = () => {
            const url = `/duijie.php?ajax=1&act=yijiankelong_step&hid=${hid}&pricee=${encodeURIComponent(String(priceStr))}&calc=${encodeURIComponent(String(calcStr))}&skipExisting=${encodeURIComponent(String(skipStr))}&dockcro=1&batchSize=${batchSize}&offset=${offset}&token=${encodeURIComponent(token)}`;
            this.$http.get(url).then(function(res) {
                const d = res.data;
                if (!d || d.code != 1) {
                    this.appendCloneLog('执行失败：' + ((d && d.msg) ? d.msg : '未知错误'));
                    this.cloneRunning = false;
                    return;
                }
                const payload = d.data || {};
                token = payload.token || token;
                offset = payload.offset || offset;
                const lines = payload.lines || [];
                if (Array.isArray(lines) && lines.length) {
                    lines.forEach(l => this.appendCloneLog(String(l)));
                }
                if (payload.done == 1) {
                    this.appendCloneLog('完成：新增 ' + payload.inserted + '，更新 ' + payload.updated + '，跳过 ' + payload.skipped);
                    this.$message.success({message: '一键克隆完成', duration: 1600});
                    this.cloneRunning = false;
                    return;
                }
                setTimeout(step, 80);
            }.bind(this)).catch(function() {
                this.appendCloneLog('请求失败：网络或服务器错误');
                this.cloneRunning = false;
            }.bind(this));
        };
        step();
    },
    showLoadingMsg(text) {
        if (this.loadingInstance) {
            try { this.loadingInstance.close(); } catch (e) {}
            this.loadingInstance = null;
        }
        this.loadingInstance = this.$loading({lock:true, text: String(text || '处理中...'), background:'rgba(0,0,0,.35)'});
    },
    hideLoadingMsg() {
        if (this.loadingInstance) {
            try { this.loadingInstance.close(); } catch (e) {}
            this.loadingInstance = null;
        }
    },
    startChunkedProductLoad(allProducts) {
        const list = Array.isArray(allProducts) ? allProducts : [];
        const total = list.length;
        this.fetchProgressTotal = total;
        this.fetchProgressDone = 0;

        this.products = [];
        this.groupedProducts = [];
        this.selectedCidsPerCategory = {};
        this.selectedCategories = {};
        this.categorySearchTerms = {};
        this.activeCategoryPanels = '';
        this.filteredProductsCache = {};

        const batchSize = 50;
        let index = 0;
        const step = () => {
            const slice = list.slice(index, index + batchSize);
            if (slice.length > 0) {
                this.products = this.products.concat(slice);
                index += slice.length;
                this.fetchProgressDone = index;
                this.groupProductsByCategory();
                // 获取商品时也改为不展示 loading 图标，只更新按钮上的进度文本
                setTimeout(step, 20);
                return;
            }

            this.isFetchingProducts = false;
            this.$message.success({message: `获取完成，共 ${total} 条商品`, duration: 1600});
        };

        if (total === 0) {
            this.isFetchingProducts = false;
            this.$message.error({message: '未获取到商品', duration: 1800});
            return;
        }

        step();
    },
    onSourceChange() {
      if (this.cx.hid) {
        this.checkBalance();
        this.checkDeployedCount();
      } else {
        this.sourceBalance = '';
        this.sourceDeployedCount = '';
      }
    },

          applyGlobalSearch() {
        this.isSearching = true;
        setTimeout(() => {
            this.appliedGlobalSearchName = this.tempGlobalSearchName;
            this.appliedGlobalSearchFenlei = this.tempGlobalSearchFenlei;
            this.isSearching = false;
        }, 100);
    },
    fetchAllProducts: function() {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }
        if (this.isFetchingProducts) {
            return;
        }
        this.isFetchingProducts = true;
        this.fetchProgressTotal = 0;
        this.fetchProgressDone = 0;
        this.$http.post("/apiadmin.php?act=fetchAllProducts", {
            hid: this.cx.hid
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.startChunkedProductLoad(data.data.products);
            } else {
                this.isFetchingProducts = false;
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        }.bind(this)).catch(function(error) {
            this.isFetchingProducts = false;
            this.$message.error({message: '获取商品失败', duration: 1800});
        });
    },
    groupProductsByCategory: function() {
        const pickCategoryName = (p) => {
            if (!p || typeof p !== 'object') return '';
            const candidates = [
                p.fenlei_name,
                p.fenleiName,
                p.fenleiname,
                p.category_name,
                p.categoryName,
                p.class_name,
                p.className,
                p.fname,
                p.cname
            ];
            for (let i = 0; i < candidates.length; i++) {
                const v = candidates[i];
                if (v !== undefined && v !== null) {
                    const s = String(v).trim();
                    if (s) return s;
                }
            }
            return '';
        };

        const groups = {};
        this.products.forEach(product => {
            const fenlei = product.fenlei;
            if (!groups[fenlei]) {
                groups[fenlei] = {
                    fenlei: fenlei,
                    fenleiName: '',
                    products: []
                };
            }
            if (!groups[fenlei].fenleiName) {
                groups[fenlei].fenleiName = pickCategoryName(product);
            }
            groups[fenlei].products.push(product);
        });
        this.groupedProducts = Object.values(groups);
        this.upstreamCategoryOptions = this.groupedProducts.map(g => ({
            value: g.fenlei,
            label: `分类: ${g.fenleiName || '未知'} (ID: ${g.fenlei}) (共 ${g.products.length} 个商品)`
        }));
    },
    getFilteredProductsForCategory(group) {
        return group.products;
    },
    isProductSelected(fenlei, cid) {
        const list = this.selectedCidsPerCategory && this.selectedCidsPerCategory[fenlei] ? this.selectedCidsPerCategory[fenlei] : [];
        return list.indexOf(cid) !== -1;
    },
    onProductToggle(fenlei, product, checked) {
        const current = this.selectedCidsPerCategory && this.selectedCidsPerCategory[fenlei] ? [...this.selectedCidsPerCategory[fenlei]] : [];
        const cid = product ? product.cid : null;
        if (cid === null || cid === undefined) return;
        const idx = current.indexOf(cid);
        if (checked) {
            if (idx === -1) current.push(cid);
        } else {
            if (idx !== -1) current.splice(idx, 1);
        }
        this.$set(this.selectedCidsPerCategory, fenlei, current);
        const group = this.groupedProducts.find(g => g.fenlei === fenlei);
        if (group) {
            const selectionObjects = group.products.filter(p => current.indexOf(p.cid) !== -1);
            this.handleTableSelectionChange(fenlei, selectionObjects);
        } else {
            this.handleTableSelectionChange(fenlei, []);
        }
    },
    onToggleAllInCategory(fenlei, checked) {
        this.toggleCategorySelection(fenlei, checked);
    },
    handleTableSelectionChange(fenlei, selection) {
        this.$set(this.selectedCidsPerCategory, fenlei, selection.map(s => s.cid));
        const group = this.groupedProducts.find(g => g.fenlei === fenlei);
        if (group) {
            const totalInCategory = group.products.length;
            const selectedInCategory = selection.length;
            this.$set(this.selectedCategories, fenlei, selectedInCategory === totalInCategory);
        }
    },
    toggleCategorySelection(fenlei, isChecked) {
        const group = this.groupedProducts.find(g => g.fenlei === fenlei);
        if (!group) return;
        if (isChecked) {
            this.$set(this.selectedCidsPerCategory, fenlei, [...group.products.map(p => p.cid)]);
        } else {
            this.$set(this.selectedCidsPerCategory, fenlei, []);
        }
        const selectionObjects = isChecked ? group.products.slice() : [];
        this.handleTableSelectionChange(fenlei, selectionObjects);
    },
    isCategoryPartiallySelected(fenlei) {
        const selectedCids = this.selectedCidsPerCategory[fenlei] || [];
        const group = this.groupedProducts.find(g => g.fenlei === fenlei);
        if (!group) return false;
        const totalInCategory = group.products.length;
        const selectedInCategory = selectedCids.length;
        return selectedInCategory > 0 && selectedInCategory < totalInCategory;
    },
    getCategorySelectedCount(fenlei) {
        return (this.selectedCidsPerCategory[fenlei] || []).length;
    },
    updateCategorySearch(fenlei, value) {
        this.$set(this.categorySearchTerms, fenlei, value);
    },
    expandAllPanels() {
        this.activeCategoryPanels = this.filteredGroupedProducts.map(g => g.fenlei);
    },
    collapseAllPanels() {
        this.activeCategoryPanels = '';
    },
    clearAllSelections() {
        this.selectedCidsPerCategory = {};
        for (const fenlei in this.selectedCategories) {
            this.$set(this.selectedCategories, fenlei, false);
        }
    },
    toggleCategoryOptions: function() {
        if (this.createNewCategory === '1') {
            this.localCategoryId = '';
        }
    },
    startIntegrationSelected: function() {
        if (this.createNewCategory === '1' && !this.newCategoryName) {
            this.$message.error({message: '请输入新建分类的名称', duration: 1800});
            return;
        }
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }
        if (this.createNewCategory === '0' && !this.localCategoryId) {
            this.$message.error({message: '请选择上架分类', duration: 1800});
            return;
        }
        let allSelectedCids = [];
        for (const fenlei in this.selectedCidsPerCategory) {
            allSelectedCids = [...allSelectedCids, ...this.selectedCidsPerCategory[fenlei]];
            }
        allSelectedCids = [...new Set(allSelectedCids)];
        if (allSelectedCids.length === 0) {
            this.$message.error({message: '请选择要上架的商品', duration: 1800});
            return;
        }
        if (!this.markupMultiplier) {
            this.$message.error({message: '请输入加价', duration: 1800});
            return;
        }
        this.$http.post("/apiadmin.php?act=startIntegrationSelected", {
            hid: this.cx.hid,
            localCategoryId: this.createNewCategory === '1' ? '' : this.localCategoryId,
            cids: JSON.stringify(allSelectedCids),
            markupMultiplier: this.markupMultiplier,
            multiplyByFive: this.multiplyByFive,
            skipExisting: this.skipExisting,
            createNewCategory: this.createNewCategory,
            newCategoryName: this.newCategoryName
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.$message.success({message: data.data.msg, duration: 1600});
            } else {
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        }).catch(function(error) {
            this.$message.error({message: '上架请求失败', duration: 1800});
        });
    },
    startIntegrationByCategory: function() {
    if (this.createNewCategory === '1' && !this.newCategoryName) {
        this.$message.error({message: '请输入新建分类的名称', duration: 1800});
        return;
    }
    if (!this.cx.hid) {
        this.$message.error({message: '请选择货源接口', duration: 1800});
        return;
    }
    if (this.createNewCategory === '0' && !this.localCategoryId) {
        this.$message.error({message: '请选择上架分类', duration: 1800});
        return;
    }
    if (!this.upstreamCategoryId) {
        this.$message.error({message: '请选择上游分类', duration: 1800});
        return;
    }
    if (!this.markupMultiplier) {
        this.$message.error({message: '请输入加价', duration: 1800});
        return;
    }
    this.$http.post("/apiadmin.php?act=startintegration", {
        hid: this.cx.hid,
        upstreamCategoryId: this.upstreamCategoryId,
        localCategoryId: this.createNewCategory === '1' ? '' : this.localCategoryId,
        markupMultiplier: this.markupMultiplier,
        multiplyByFive: this.multiplyByFive,
        skipExisting: this.skipExisting,
        createNewCategory: this.createNewCategory,
        newCategoryName: this.newCategoryName
    }, {emulateJSON: true}).then(function(data) {
        if (data.data.code == 1) {
            this.$message.success({message: data.data.msg, duration: 1600});
        } else {
            this.$message.error({message: data.data.msg, duration: 1800});
        }
    }).catch(function(error) {
        this.$message.error({message: '上架请求失败', duration: 1800});
    });
},
    checkBalance: function() {
        if (!this.cx.hid) {
            this.sourceBalance = '';
            return;
        }
        this.$http.post("/apiadmin.php?act=checkbalance", {
            hid: this.cx.hid
        }, { emulateJSON: true }).then(function(data) {
            if (data.data.code == 1) {
                this.sourceBalance = data.data.msg;
            } else {
                this.sourceBalance = '获取失败';
            }
        }.bind(this)).catch(function(error) {
            this.sourceBalance = '获取失败';
        }.bind(this));
    },
    checkDeployedCount: function() {
        if (!this.cx.hid) {
            this.sourceDeployedCount = '';
            return;
        }
        this.$http.post("/apiadmin.php?act=checkdeployedcount", {
            hid: this.cx.hid
        }, { emulateJSON: true }).then(function(data) {
            if (data.data.code == 1) {
                this.sourceDeployedCount = data.data.msg;
            } else {
                this.sourceDeployedCount = '获取失败';
            }
        }.bind(this)).catch(function(error) {
            this.sourceDeployedCount = '获取失败';
        }.bind(this));
    },
    openUpdateDialog() {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }
        this.updateForm.upstreamCategoryId = (this.upstreamCategoryIdForPrice !== '' && this.upstreamCategoryIdForPrice !== null) ? String(this.upstreamCategoryIdForPrice) : 'all';
        this.updateForm.priceRatio = (this.priceRatio !== '' && this.priceRatio !== null) ? String(this.priceRatio) : '';
        this.updateForm.calc = (this.multiplyByFiveForPrice !== '' && this.multiplyByFiveForPrice !== null) ? String(this.multiplyByFiveForPrice) : '2';
        this.updateLogText = '等待开始...';
        this.updateRunning = false;
        this.updateTaskToken = '';
        this.updateTaskOffset = 0;
        this.updateTaskTotal = 0;

        this.$http.post("/apiadmin.php?act=updateprice_meta", {
            hid: this.cx.hid
        }, {emulateJSON: true}).then(function(res) {
            const d = res && res.data ? res.data : {};
            if (d.code == 1 && Array.isArray(d.options)) {
                this.updateCategoryOptions = d.options;
                const values = d.options.map(o => String(o.value));
                if (!values.includes(String(this.updateForm.upstreamCategoryId))) {
                    this.updateForm.upstreamCategoryId = 'all';
                }
            } else {
                this.updateCategoryOptions = [{value:'all',label:'全部更新'}];
                this.updateForm.upstreamCategoryId = 'all';
            }
        }.bind(this)).catch(function(){
            this.updateCategoryOptions = [{value:'all',label:'全部更新'}];
            this.updateForm.upstreamCategoryId = 'all';
        }.bind(this));

        this.updateDialogVisible = true;
    },
    appendUpdateLog(text) {
        const line = String(text);
        const prev = (this.updateLogText === '等待开始...') ? '' : (this.updateLogText + "\n");
        this.updateLogText = prev + line;
        this.$nextTick(function(){
            try {
                const el = this.$refs && this.$refs.updateLog ? this.$refs.updateLog : null;
                if (el) el.scrollTop = el.scrollHeight;
            } catch (e) {}
        }.bind(this));
    },
    confirmUpdateStart() {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }
        this.updateRunning = true;
        this.appendUpdateLog('开始请求...');

        // 默认全量：all
        const upstreamCategoryId = String(this.updateForm.upstreamCategoryId || 'all').trim() || 'all';
        const priceRatio = String(this.updateForm.priceRatio || '').trim();
        const calc = String(this.updateForm.calc || '2');

        this.upstreamCategoryIdForPrice = upstreamCategoryId;
        this.priceRatio = priceRatio;
        this.multiplyByFiveForPrice = calc;

        this.updateTaskToken = '';
        this.updateTaskOffset = 0;
        this.updateTaskTotal = 0;

        const batchSize = 50;
        const step = () => {
            this.$http.post("/apiadmin.php?act=updateprice_step", {
                hid: this.cx.hid,
                upstreamCategoryId: upstreamCategoryId,
                priceRatio: priceRatio,
                multiplyByFive: calc,
                batchSize: batchSize,
                offset: this.updateTaskOffset,
                token: this.updateTaskToken
            }, {emulateJSON: true}).then(function(res) {
                const d = res && res.data ? res.data : {};
                if (d.code != 1) {
                    this.appendUpdateLog('失败：' + (d.msg || '更新失败'));
                    this.$message.error({message: d.msg || '更新失败', duration: 1800});
                    this.updateRunning = false;
                    return;
                }
                const payload = d.data || {};
                this.updateTaskToken = payload.token || this.updateTaskToken;
                this.updateTaskOffset = payload.offset || this.updateTaskOffset;
                this.updateTaskTotal = payload.total || this.updateTaskTotal;
                const lines = payload.lines || [];
                if (Array.isArray(lines) && lines.length) {
                    lines.forEach(l => this.appendUpdateLog(String(l)));
                }
                if (payload.done == 1) {
                    this.appendUpdateLog('完成：更新 ' + (payload.updated || 0) + ' / ' + (payload.total || 0));
                    this.$message.success({message: '更新完成', duration: 1600});
                    this.updateRunning = false;
                    return;
                }
                step();
            }.bind(this)).catch(function() {
                this.appendUpdateLog('失败：请求异常');
                this.$message.error({message: '更新请求失败', duration: 1800});
                this.updateRunning = false;
            }.bind(this));
        };

        step();
    },
    updatePrice: function() {
        if (!this.cx.hid) {
            this.$message.error({message: '请选择货源接口', duration: 1800});
            return;
        }
        this.$http.post("/apiadmin.php?act=updateprice", {
            hid: this.cx.hid,
            upstreamCategoryId: this.upstreamCategoryIdForPrice,
            priceRatio: this.priceRatio,
            multiplyByFive: this.multiplyByFiveForPrice
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.$message.success({message: data.data.msg, duration: 1600});
            } else {
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        });
    },
    updateKeywords: function() {
        if (!this.oldKeyword) {
            this.$message.error({message: '请输入要替换的关键词', duration: 1800});
            return;
        }
        if (this.effectScope !== 'all' && !this.scopeId) {
            this.$message.error({message: '请输入分类ID或对接平台ID', duration: 1800});
            return;
        }
        this.$http.post("/apiadmin.php?act=updatekeywords", {
            oldKeyword: this.oldKeyword,
            newKeyword: this.newKeyword,
            effectScope: this.effectScope,
            scopeId: this.scopeId
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.$message.success({message: data.data.msg, duration: 1600});
            } else {
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        });
    },
    addPrefix: function() {
        if (!this.prefix) {
            this.$message.error({message: '请输入要新增的前缀', duration: 1800});
            return;
        }
        if (!this.prefixScopeId) {
            this.$message.error({message: '请输入分类ID或对接平台ID', duration: 1800});
            return;
        }
        this.$http.post("/apiadmin.php?act=addprefix", {
            prefix: this.prefix,
            prefixEffectScope: this.prefixEffectScope,
            prefixScopeId: this.prefixScopeId
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.$message.success({message: data.data.msg, duration: 1600});
            } else {
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        });
    },
    deleteDuplicates: function() {
        if (this.deleteDuplicateScope !== 'all' && !this.deleteDuplicateScopeId) {
            this.$message.error({message: '请输入分类ID或对接接口ID', duration: 1800});
            return;
        }
        this.$http.post("/apiadmin.php?act=deleteDuplicates", {
            scope: this.deleteDuplicateScope,
            scopeId: this.deleteDuplicateScopeId,
            strategy: this.deleteDuplicateStrategy
        }, {emulateJSON: true}).then(function(data) {
            if (data.data.code == 1) {
                this.$message.success({message: data.data.msg, duration: 1600});
            } else {
                this.$message.error({message: data.data.msg, duration: 1800});
            }
        });
    }
  },
  mounted() {
    
  }
});
</script>
 </body>
</html>