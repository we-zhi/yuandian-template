<?php
require_once('headiwk.php');
$mod='blank';
$title='质押配置';
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
?>
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px);display:flex;flex-direction:column}
.real-content-wrapper{padding:24px;flex:1 1 auto;display:flex;flex-direction:column}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.table-card{background:transparent;border-radius:0;padding:0}
.table-card{flex:1 1 auto;display:flex;flex-direction:column;min-height:0}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding:0 0 16px;border-bottom:1px solid #eceff3;gap:12px;flex-wrap:wrap}
.table-heading h3{margin:0;font-size:20px;font-weight:600;color:#1f2d3d}
.table-heading .filters-note{margin:4px 0 0;color:#6b7280;font-size:13px}
.table-actions{display:flex;gap:12px;flex-wrap:wrap;margin-left:auto}
.table-actions .el-button{border-radius:var(--radius-base);padding:9px 18px;font-weight:600}
.custom-table-wrapper{margin-top:16px;background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);box-shadow:0 8px 24px rgba(15,23,42,.04);padding:4px;overflow-x:auto;-webkit-overflow-scrolling:touch;position:relative}
.custom-table-wrapper{flex:1 1 auto;min-height:0}
.custom-table-wrapper::-webkit-scrollbar{width:0;height:0}
.custom-table-wrapper{-ms-overflow-style:none;scrollbar-width:none}
.custom-table-wrapper .el-table{min-width:960px}
.custom-table-wrapper .el-table__body-wrapper::-webkit-scrollbar,
.custom-table-wrapper .el-table__fixed-right::-webkit-scrollbar{width:0;height:0}
.custom-table-wrapper .el-table__body-wrapper,
.custom-table-wrapper .el-table__fixed-right{-ms-overflow-style:none;scrollbar-width:none}
.el-table th{background:#f8f9fb;color:#4b5563;font-weight:600;font-size:13px}
.el-table td{color:#374151;font-size:13px}
.el-table .cell{white-space:nowrap}
.operation-cell{display:flex;align-items:center;gap:8px}
.operation-actions{display:flex;gap:8px}
.operation-dropdown{display:none}
.el-switch{line-height:1;display:inline-flex;align-items:center;vertical-align:middle;height:20px}
.el-switch__core{box-sizing:border-box;line-height:1;height:20px!important;min-width:40px}
.el-switch__core:after{top:50%!important;transform:translateY(-50%)!important;width:16px!important;height:16px!important}
.el-switch.is-checked .el-switch__core:after{left:100%!important;transform:translate(-100%,-50%)!important}
.table-pagination{display:flex;justify-content:center;margin-top:20px}
.table-pagination{margin-top:auto;padding-top:16px;padding-bottom:8px}
.empty-state{text-align:center;color:#9ca3af;padding:30px 0;font-size:13px}
.zhiya-info{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:16px;padding:12px;border:1px solid #e5e7eb;border-radius:var(--radius-base);background:#f8f9fb}
.zhiya-info .label{font-size:13px;color:#6b7280;margin-right:4px}
.zhiya-info .value{font-weight:600;color:#1f2937;font-size:14px}
.pagination-container{display:flex;justify-content:space-between;align-items:center;margin-top:20px}
.pagination-info{color:#6b7280;font-size:13px}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .table-heading{align-items:center;flex-wrap:nowrap}
    .table-heading h3{font-size:18px}
    .table-actions{gap:8px;margin-left:auto;flex-wrap:nowrap}
    .table-actions .el-button{flex:0 0 auto;padding:8px 12px}
    .operation-actions{display:none}
    .operation-dropdown{display:inline-flex}
    .custom-table-wrapper{margin-left:-8px;margin-right:-8px;padding:0 8px 12px;overflow-x:auto}
    .custom-table-wrapper .el-table{min-width:720px}
    .custom-table-wrapper::after{display:none!important;content:none!important}

    .responsive-dialog .el-dialog{max-height:88vh!important;display:flex;flex-direction:column}
    .responsive-dialog .el-dialog__body{flex:1 1 auto;overflow:auto!important;min-height:0}

    .responsive-dialog .el-form{width:100%}
    .responsive-dialog .el-form-item__label{float:none!important;display:block!important;width:100%!important;text-align:left!important;line-height:1.4!important;padding:0 0 6px!important}
    .responsive-dialog .el-form-item__content{margin-left:0!important;width:100%!important}
    .responsive-dialog .el-input,
    .responsive-dialog .el-select,
    .responsive-dialog .el-input-number,
    .responsive-dialog .el-textarea{width:100%!important}
    .responsive-dialog .el-input-group__append,
    .responsive-dialog .el-input-group__prepend{white-space:nowrap}

    .responsive-dialog [slot="footer"],
    .responsive-dialog .el-dialog__footer{padding:12px 14px!important}
    .responsive-dialog .el-dialog__footer>div,
    .responsive-dialog .el-dialog__footer .dialog-footer{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end}
    .responsive-dialog .el-dialog__footer .el-button{flex:1 1 calc(50% - 5px);min-width:0}

    .el-message-box{width:calc(100% - 24px)!important}
    .el-message-box__btns{display:flex;gap:10px}
    .el-message-box__btns button{flex:1 1 0;min-width:0}
}
@media(max-width:480px){
    .custom-table-wrapper{margin-left:-12px;margin-right:-12px;padding:0 12px 16px}
    .custom-table-wrapper .el-table{min-width:680px}
    .table-heading h3{font-size:16px}
    .table-actions .el-button{padding:6px 10px;font-size:12px}
}
.responsive-dialog,
.responsive-users-dialog{border-radius:var(--radius-base);overflow:hidden}
.responsive-users-dialog .zhiya-info{grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:8px;padding:10px}
.responsive-users-dialog .zhiya-info .label{font-size:12px}
.responsive-users-dialog .zhiya-info .value{font-size:13px}
.responsive-users-table{overflow-x:auto;-webkit-overflow-scrolling:touch}
.responsive-users-table::-webkit-scrollbar{width:0;height:0}
.responsive-users-table{-ms-overflow-style:none;scrollbar-width:none}
.responsive-users-table .el-table{min-width:520px}
 .responsive-users-dialog .el-dialog__body{-ms-overflow-style:none;scrollbar-width:none}
 .responsive-users-dialog .el-dialog__body::-webkit-scrollbar{width:0;height:0}
 .responsive-users-dialog .responsive-users-table{-ms-overflow-style:none;scrollbar-width:none}
 .responsive-users-dialog .responsive-users-table::-webkit-scrollbar{width:0;height:0}
 .responsive-users-dialog .responsive-users-table .el-table__body-wrapper{-ms-overflow-style:none;scrollbar-width:none}
 .responsive-users-dialog .responsive-users-table .el-table__body-wrapper::-webkit-scrollbar{width:0;height:0}
@media(max-width:768px){
    .responsive-dialog,
    .responsive-users-dialog{width:92%!important;margin:0 auto!important;border-radius:var(--radius-base)}
    .responsive-dialog .el-dialog__body,
    .responsive-users-dialog .el-dialog__body{padding:16px 14px!important}
    .responsive-users-dialog .zhiya-info{grid-template-columns:repeat(auto-fit,minmax(120px,1fr))}
     .responsive-users-dialog .el-dialog{width:92%!important;max-height:88vh!important;display:flex;flex-direction:column}
     .responsive-users-dialog .el-dialog__body{flex:1 1 auto;overflow:auto!important;min-height:0}
     .responsive-users-dialog .responsive-users-table{max-height:56vh;overflow:auto}

     .zhiya-config-dialog.is-fullscreen{width:100%!important;margin:0!important;max-height:100vh!important;height:100vh!important;border-radius:0!important}
     .zhiya-config-dialog.is-fullscreen .el-dialog__header{padding:14px 14px!important}
     .zhiya-config-dialog.is-fullscreen .el-dialog__body{padding:16px 14px!important;flex:1 1 auto;overflow:auto!important;min-height:0}
     .zhiya-config-dialog.is-fullscreen .el-dialog__footer{padding:12px 14px!important}
 }
@media(max-width:480px){
    .responsive-users-dialog{width:94%!important}
    .responsive-users-dialog .zhiya-info{grid-template-columns:repeat(auto-fit,minmax(100px,1fr));padding:8px}
    .responsive-users-table{margin:0 -4px;padding:0 4px 8px}
     .responsive-users-dialog .el-dialog{width:94%!important;max-height:90vh!important}
     .responsive-users-dialog .responsive-users-table{max-height:58vh}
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

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1,
 html.iwk-theme-dark .table-heading h3{color:#ffffff}
 html.iwk-theme-dark .page-title p,
 html.iwk-theme-dark .table-heading .filters-note,
 html.iwk-theme-dark .pagination-info{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .custom-table-wrapper{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .el-table{background:#343a43;color:#e5e7eb}
 html.iwk-theme-dark .el-table th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-table td{background:#343a43;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .el-table--border,
 html.iwk-theme-dark .el-table--group{border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-table--border::after,
 html.iwk-theme-dark .el-table--group::after,
 html.iwk-theme-dark .el-table::before{background-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-table--border th,
 html.iwk-theme-dark .el-table--border td{border-right-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .zhiya-info{background:#3a404a;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .zhiya-info .label{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .zhiya-info .value{color:#ffffff}
 html.iwk-theme-dark .empty-state{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .custom-table-wrapper::after{background:linear-gradient(270deg,#343a43,rgba(52,58,67,0))}

 html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped td{
     background-color:rgba(255,255,255,.04)!important;
 }
 html.iwk-theme-dark .el-table__body tr.hover-row>td,
 html.iwk-theme-dark .el-table__body tr:hover>td{
     background-color:rgba(255,255,255,.06)!important;
 }
 html.iwk-theme-dark .el-table__body tr.current-row>td{
     background-color:rgba(64,158,255,.10)!important;
 }
 html.iwk-theme-dark #app .el-table__body-wrapper td{background-color:#343a43!important}
 html.iwk-theme-dark #app .el-table__body-wrapper td.el-table__cell{background-color:#343a43!important}
 html.iwk-theme-dark #app .el-table--striped .el-table__body tr.el-table__row--striped td,
 html.iwk-theme-dark #app .el-table--striped .el-table__body tr.el-table__row--striped td.el-table__cell{background-color:rgba(255,255,255,.04)!important}
 html.iwk-theme-dark #app .el-table--enable-row-hover .el-table__body tr:hover>td,
 html.iwk-theme-dark #app .el-table__body tr.hover-row>td,
 html.iwk-theme-dark #app .el-table--enable-row-hover .el-table__body tr:hover>td.el-table__cell,
 html.iwk-theme-dark #app .el-table__body tr.hover-row td.el-table__cell{background-color:rgba(255,255,255,.06)!important}
 html.iwk-theme-dark #app .el-table__body tr.current-row>td,
 html.iwk-theme-dark #app .el-table__body tr.current-row td.el-table__cell{background-color:rgba(64,158,255,.10)!important}
 html.iwk-theme-dark #app .el-table__body tr.el-table__row--striped,
 html.iwk-theme-dark #app .el-table__body tr.el-table__row--striped:hover{background-color:transparent!important}
 html.iwk-theme-dark #app .el-table__body tr:hover{background-color:transparent!important}
 html.iwk-theme-dark #app .el-table__body tr.el-table__row{background-color:#343a43!important}
 html.iwk-theme-dark #app .el-table--striped .el-table__body tr.el-table__row--striped{background-color:rgba(255,255,255,.04)!important}
 html.iwk-theme-dark #app .el-table--enable-row-hover .el-table__body tr.el-table__row:hover{background-color:rgba(255,255,255,.06)!important}
 html.iwk-theme-dark #app .el-table__body tr.el-table__row td{background-color:inherit!important}
 html.iwk-theme-dark #app .el-table__body tr.el-table__row:hover td{background-color:inherit!important}
 html.iwk-theme-dark .el-table__fixed,
 html.iwk-theme-dark .el-table__fixed-right{background:#343a43}
 html.iwk-theme-dark .el-table__fixed::before,
 html.iwk-theme-dark .el-table__fixed-right::before{background-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-table__fixed-right-patch{background:#343a43}
 html.iwk-theme-dark .el-table__fixed-body-wrapper{background:#343a43}
 html.iwk-theme-dark .el-table__body-wrapper{background:#343a43}

 html.iwk-theme-dark .el-pagination button,
 html.iwk-theme-dark .el-pagination span:not([class*=suffix]),
 html.iwk-theme-dark .el-pagination__jump,
 html.iwk-theme-dark .el-pagination__total{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .el-pager li{background:transparent;border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .el-pager li:hover{color:#ffffff;border-color:rgba(255,255,255,.22)}
 html.iwk-theme-dark .el-pager li.active{background:rgba(64,158,255,.14);border-color:rgba(64,158,255,.35);color:#ffffff}
 html.iwk-theme-dark .el-pagination button{background:transparent;border:1px solid rgba(255,255,255,.12)}
 html.iwk-theme-dark .el-pagination button:hover{border-color:rgba(255,255,255,.22)}
 html.iwk-theme-dark .el-pagination button:disabled{background:transparent;border-color:rgba(255,255,255,.08)}

 html.iwk-theme-dark .el-dialog{background:#343a43}
 html.iwk-theme-dark .el-dialog__title{color:#ffffff}
 html.iwk-theme-dark .el-dialog__body{color:#e5e7eb}
 html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-form-item__label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .el-input__inner,
 html.iwk-theme-dark .el-textarea__inner{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .el-input__inner:focus,
 html.iwk-theme-dark .el-textarea__inner:focus{border-color:rgba(96,165,250,.65)}
 html.iwk-theme-dark .el-input-group__append,
 html.iwk-theme-dark .el-input-group__prepend{background:#3a404a;border-color:rgba(255,255,255,.14);color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .el-input-group__append button,
 html.iwk-theme-dark .el-input-group__prepend button{background:transparent;border-color:transparent;color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .el-input__inner::placeholder,
 html.iwk-theme-dark .el-textarea__inner::placeholder{color:rgba(255,255,255,.45)}
 html.iwk-theme-dark .el-select-dropdown{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-select-dropdown__item{color:#e5e7eb}
 html.iwk-theme-dark .el-select-dropdown__item.hover,
 html.iwk-theme-dark .el-select-dropdown__item:hover{background:rgba(255,255,255,.08)}
 html.iwk-theme-dark .el-dropdown-menu{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dropdown-menu__item{color:#e5e7eb}
 html.iwk-theme-dark .el-dropdown-menu__item:hover,
 html.iwk-theme-dark .el-dropdown-menu__item:focus{background:rgba(255,255,255,.08);color:#ffffff}
 html.iwk-theme-dark .el-dropdown-menu__item--divided:before{background-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dropdown-menu__item--divided{border-top-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dropdown-menu__item.is-disabled{color:rgba(255,255,255,.35)}
 html.iwk-theme-dark .el-popper[x-placement^=bottom] .popper__arrow,
 html.iwk-theme-dark .el-popper[x-placement^=bottom] .popper__arrow::after{border-bottom-color:#343a43}
 html.iwk-theme-dark .el-popper[x-placement^=top] .popper__arrow,
 html.iwk-theme-dark .el-popper[x-placement^=top] .popper__arrow::after{border-top-color:#343a43}
 html.iwk-theme-dark .el-popper[x-placement^=left] .popper__arrow,
 html.iwk-theme-dark .el-popper[x-placement^=left] .popper__arrow::after{border-left-color:#343a43}
 html.iwk-theme-dark .el-popper[x-placement^=right] .popper__arrow,
 html.iwk-theme-dark .el-popper[x-placement^=right] .popper__arrow::after{border-right-color:#343a43}

 html.iwk-theme-dark .v-modal{background:rgba(0,0,0,.55)!important}
 html.iwk-theme-dark .el-overlay{background:rgba(0,0,0,.55)!important}

 html.iwk-theme-dark .el-message-box{background:#343a43;border:1px solid rgba(255,255,255,.12)}
 html.iwk-theme-dark .el-message-box__header{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-message-box__title{color:#ffffff}
 html.iwk-theme-dark .el-message-box__content{color:rgba(255,255,255,.82)}
 html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.82)}
 html.iwk-theme-dark .el-message-box__close{color:rgba(255,255,255,.65)}
 html.iwk-theme-dark .el-message-box__close:hover{color:#ffffff}
 html.iwk-theme-dark .el-message-box__btns{border-top:1px solid rgba(255,255,255,.10)}

 html.iwk-theme-dark .el-message{background:#343a43;border:1px solid rgba(255,255,255,.10);box-shadow:0 10px 28px rgba(0,0,0,.35)}
 html.iwk-theme-dark .el-message__content{color:rgba(255,255,255,.86)}
 html.iwk-theme-dark .el-message .el-icon-success{color:#67c23a}
 html.iwk-theme-dark .el-message .el-icon-error{color:#f56c6c}
 html.iwk-theme-dark .el-message .el-icon-warning{color:#e6a23c}
 html.iwk-theme-dark .el-message .el-icon-info{color:#909399}

 html.iwk-theme-dark .el-button--primary,
 html.iwk-theme-dark .el-button--danger,
 html.iwk-theme-dark .el-button--info,
 html.iwk-theme-dark .el-button--default,
 html.iwk-theme-dark .el-button--text,
 html.iwk-theme-dark .btn,
 html.iwk-theme-dark .btn-primary,
 html.iwk-theme-dark .btn-success,
 html.iwk-theme-dark .btn-danger,
 html.iwk-theme-dark .btn-info,
 html.iwk-theme-dark .layui-btn{color:#ffffff!important}
</style>

<div class="app-content-body" id="app">
    <div class="help-card">
        <div class="real-content-wrapper">

            <div class="table-card">
                <div class="table-heading">
                    <div>
                        <h3>质押配置列表</h3>
                        <p class="filters-note">共 {{row.total || 0}} 条配置</p>
                    </div>
                    <div class="table-actions">
                        <el-button type="primary" icon="el-icon-plus" @click="handleAdd">添加配置</el-button>
                    </div>
                </div>

                <div class="custom-table-wrapper">
                    <el-table 
                        :data="row.data || []" 
                        stripe 
                        v-loading="loading"
                        border
                        style="width: 100%">
                        <el-table-column prop="id" label="ID" width="80"></el-table-column>
                        <el-table-column prop="type" label="类型" width="100">
                            <template slot-scope="scope">
                                <el-tag :type="scope.row.type == 1 ? 'primary' : 'success'" size="small">
                                    {{scope.row.type == 1 ? '按分类' : '按商品'}}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="关联名称" width="150">
                            <template slot-scope="scope">
                                {{scope.row.type == 1 ? scope.row.category_name : scope.row.product_name}}
                            </template>
                        </el-table-column>
                        <el-table-column prop="amount" label="质押金额" width="120">
                            <template slot-scope="scope">
                                {{scope.row.amount}}元
                            </template>
                        </el-table-column>
                        <el-table-column label="折扣方式" width="140">
                            <template slot-scope="scope">
                                <span v-if="scope.row.discount_type == 1">{{(scope.row.discount_rate * 10).toFixed(1)}}折</span>
                                <span v-else>扣除{{scope.row.discount_rate}}元</span>
                            </template>
                        </el-table-column>
                        <el-table-column prop="days" label="质押天数">
                            <template slot-scope="scope">
                                {{scope.row.days}}天
                            </template>
                        </el-table-column>
                        <el-table-column prop="status" label="状态" >
                            <template slot-scope="scope">
                                <el-switch
                                    v-model="scope.row.status"
                                    :active-value="1"
                                    :inactive-value="0"
                                    @change="handleStatusChange(scope.row)"
                                    active-color="#13ce66"
                                    inactive-color="#ff4949">
                                </el-switch>
                            </template>
                        </el-table-column>
                        <el-table-column label="指定UID" width="100">
                            <template slot-scope="scope">
                                <el-tag v-if="!scope.row.allowed_uids" type="info" size="small">全部</el-tag>
                                <el-tag v-else type="warning" size="small">指定</el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="奸商模式" width="100">
                            <template slot-scope="scope">
                                <el-tag :type="scope.row.no_refund == 1 ? 'danger' : 'success'" size="small">
                                    {{scope.row.no_refund == 1 ? '不返还' : '返还'}}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column prop="addtime" label="添加时间" width="160"  show-overflow-tooltip></el-table-column>
                        <el-table-column label="操作" :fixed="isMobile ? false : 'right'" width="150">
                            <template slot-scope="scope">
                                <div class="operation-cell">
                                    <div class="operation-actions">
                                        <el-button 
                                            type="text" 
                                            size="small" 
                                            @click="handleViewUsers(scope.row)">
                                            用户
                                        </el-button>
                                        <el-button 
                                            type="text" 
                                            size="small" 
                                            @click="handleEdit(scope.row)">
                                            编辑
                                        </el-button>
                                        <el-button 
                                            type="text" 
                                            size="small" 
                                            @click="handleDelete(scope.row)"
                                            :disabled="scope.row.status === 1">
                                            删除
                                        </el-button>
                                    </div>
                                    <el-dropdown class="operation-dropdown" trigger="click">
                                        <span class="el-dropdown-link">
                                            <el-button type="primary" size="mini" plain icon="el-icon-more"></el-button>
                                        </span>
                                        <el-dropdown-menu slot="dropdown">
                                            <el-dropdown-item @click.native="handleViewUsers(scope.row)">用户</el-dropdown-item>
                                            <el-dropdown-item @click.native="handleEdit(scope.row)">编辑</el-dropdown-item>
                                            <el-dropdown-item 
                                                :disabled="scope.row.status === 1" 
                                                @click.native="handleDelete(scope.row)">
                                                删除
                                            </el-dropdown-item>
                                        </el-dropdown-menu>
                                    </el-dropdown>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>

                <div class="table-pagination" v-if="row.total > 0">
                    <el-pagination
                        @current-change="handleCurrentChange"
                        :current-page="currentPage"
                        :page-size="pageSize"
                        layout="prev, pager, next"
                        :total="row.total">
                    </el-pagination>
                </div>
                <div class="empty-state" v-else>
                    暂无质押配置
                </div>
            </div>
        </div>
    </div>

    <el-dialog :title="dialogTitle" :visible.sync="dialogVisible" :fullscreen="false" :width="isMobile ? '94%' : '560px'" :top="isMobile ? '8vh' : '10vh'" :close-on-click-modal="false" append-to-body class="responsive-dialog" custom-class="zhiya-config-dialog">
        <el-form :model="form" :label-position="isMobile ? 'top' : 'right'" :label-width="isMobile ? 'auto' : '100px'" :rules="rules" ref="form">
            <el-form-item label="质押类型" prop="type">
                <el-radio-group v-model="form.type" @change="handleTypeChange">
                    <el-radio :label="1">按分类</el-radio>
                    <el-radio :label="2">按商品</el-radio>
                </el-radio-group>
            </el-form-item>
            <el-form-item label="分类" prop="category_id" v-if="form.type == 1">
                <el-select v-model="form.category_id" placeholder="请选择分类" style="width:100%">
                    <el-option
                        v-for="item in categories"
                        :key="item.id"
                        :label="item.name"
                        :value="item.id">
                    </el-option>
                </el-select>
            </el-form-item>
            <el-form-item label="商品" prop="product_id" v-if="form.type == 2">
                <el-select v-model="form.product_id" placeholder="请选择商品" filterable style="width:100%">
                    <el-option
                        v-for="item in products"
                        :key="item.cid"
                        :label="item.name"
                        :value="item.cid">
                    </el-option>
                </el-select>
            </el-form-item>
            <el-form-item label="质押金额" prop="amount">
                <el-input v-model="form.amount" type="number">
                    <template slot="append">元</template>
                </el-input>
            </el-form-item>
            <el-form-item label="折扣类型" prop="discount_type">
                <el-radio-group v-model="form.discount_type">
                    <el-radio :label="1">乘法(打折)</el-radio>
                    <el-radio :label="2">减法(扣除固定金额)</el-radio>
                </el-radio-group>
            </el-form-item>
            <el-form-item label="折扣值" prop="discount_rate">
                <el-input v-model.number="form.discount_rate" type="number" :min="form.discount_type == 1 ? 0 : 0" :max="form.discount_type == 1 ? 1 : 9999" :step="form.discount_type == 1 ? 0.1 : 1">
                    <template slot="append">{{form.discount_type == 1 ? '乘法(0-1)' : '元'}}</template>
                </el-input>
                <div style="font-size:12px;color:#909399;margin-top:4px;" v-if="form.discount_type == 1">提示：0.8表示8折，0.5表示5折</div>
                <div style="font-size:12px;color:#909399;margin-top:4px;" v-else>提示：输入1表示在价格基础上扣除1元</div>
            </el-form-item>
            <el-form-item label="质押天数" prop="days">
                <el-input v-model.number="form.days" type="number" min="1">
                    <template slot="append">天</template>
                </el-input>
            </el-form-item>
            <el-form-item label="指定UID">
                <el-input v-model="form.allowed_uids" placeholder="留空表示全部用户可用，多个UID用英文逗号分隔">
                    <template slot="append">UID</template>
                </el-input>
                <div style="font-size:12px;color:#909399;margin-top:4px;">留空=全部用户可用，填写则只有指定UID可以使用该质押</div>
            </el-form-item>
            <el-form-item label="奸商模式">
                <el-switch v-model="form.no_refund" :active-value="1" :inactive-value="0" active-text="到期不返还" inactive-text="到期返还"></el-switch>
                <div style="font-size:12px;color:#f56c6c;margin-top:4px;" v-if="form.no_refund == 1">警告：开启后质押到期不会返还金额！</div>
            </el-form-item>
        </el-form>
        <div slot="footer">
            <el-button @click="dialogVisible = false">取 消</el-button>
            <el-button type="primary" @click="submitForm">确 定</el-button>
        </div>
    </el-dialog>

    <el-dialog 
        title="质押用户列表" 
        :visible.sync="userListVisible" 
        width="800px"
        class="responsive-users-dialog">
        <div v-if="currentZhiya" class="zhiya-info">
            <div class="info-item">
                <span class="label">分类：</span>
                <span class="value">{{currentZhiya.category_name}}</span>
            </div>
            <div class="info-item">
                <span class="label">质押金额：</span>
                <span class="value">{{currentZhiya.amount}}元</span>
            </div>
            <div class="info-item">
                <span class="label">折扣率：</span>
                <span class="value">{{(currentZhiya.discount_rate * 10).toFixed(1)}}乘法</span>
            </div>
            <div class="info-item">
                <span class="label">质押天数：</span>
                <span class="value">{{currentZhiya.days}}天</span>
            </div>
        </div>
        <div class="responsive-users-table">
            <el-table 
                :data="zhiyaUsers" 
                stripe 
                v-loading="userLoading"
                border
                style="width: 100%">
                <el-table-column prop="id" label="ID" width="80"></el-table-column>
                <el-table-column prop="user" label="用户名" width="150"></el-table-column>
                <el-table-column prop="addtime" label="质押时间" width="160"></el-table-column>
                <el-table-column prop="endtime" label="到期时间" width="160"></el-table-column>
                <el-table-column label="状态">
                    <template slot-scope="scope">
                        <el-tag :type="scope.row.status == 2 ? 'info' : 'success'">
                            {{scope.row.status == 2 ? '已到期' : '生效中'}}
                        </el-tag>
                    </template>
                </el-table-column>
                <el-table-column label="操作" width="100">
                    <template slot-scope="scope">
                        <el-button 
                            v-if="scope.row.status == 1" 
                            type="danger" 
                            size="mini" 
                            @click="handleCancelZhiya(scope.row)">
                            取消质押
                        </el-button>
                        <span v-else style="color:#aaa;">已到期</span>
                    </template>
                </el-table-column>
            </el-table>
        </div>
    </el-dialog>
</div>

<?php require_once('footer.php');?>

<script>
new Vue({
    el: '#app',
    data() {
        const validateDiscount = (rule, value, callback) => {
            if (value === '' || value === null || value === undefined) {
                callback(new Error('请输入折扣值'));
            } else if (this.form.discount_type == 1 && (value <= 0 || value > 1)) {
                callback(new Error('乘法折扣率必须在0-1之间'));
            } else if (this.form.discount_type == 2 && value < 0) {
                callback(new Error('扣除金额不能为负数'));
            } else {
                callback();
            }
        };
        return {
            row: {},
            loading: false,
            isMobile: (typeof window !== 'undefined') ? window.innerWidth <= 768 : false,
            currentPage: 1,
            pageSize: 10,
            dialogVisible: false,
            dialogTitle: '添加配置',
            categories: [],
            products: [],
            form: {
                id: '',
                type: 1,
                category_id: '',
                product_id: '',
                amount: '',
                discount_rate: '',
                discount_type: 1,
                days: 30,
                cancel_fee: 0,
                allowed_uids: '',
                no_refund: 0
            },
            rules: {
                type: [
                    { required: true, message: '请选择质押类型', trigger: 'change' }
                ],
                category_id: [
                    { required: true, message: '请选择分类', trigger: 'change' }
                ],
                product_id: [
                    { required: true, message: '请选择商品', trigger: 'change' }
                ],
                amount: [
                    { required: true, message: '请输入质押金额', trigger: 'blur' }
                ],
                discount_type: [
                    { required: true, message: '请选择折扣类型', trigger: 'change' }
                ],
                discount_rate: [
                    { required: true, message: '请输入折扣值', trigger: 'blur' },
                    { validator: validateDiscount, trigger: 'blur' }
                ],
                days: [
                    { required: true, message: '请输入质押天数', trigger: 'blur' },
                    { type: 'number', min: 1, message: '天数必须大于0', trigger: 'blur' }
                ],
            },
            userListVisible: false,
            zhiyaUsers: [],
            userLoading: false,
            currentZhiya: null
        }
    },
    methods: {
        getList() {
            this.loading = true;
            this.$http.post("/apisub.php?act=zhiyalist", {
                page: this.currentPage,
                limit: this.pageSize
            }).then(res => {
                if(res.data.code === 1) {
                    if(res.data.data && res.data.data.length) {
                        res.data.data = res.data.data.map(item => ({
                            ...item,
                            status: parseInt(item.status) // Convert string to number
                        }));
                    }
                    this.row = res.data;
                }
            }).finally(() => {
                this.loading = false;
            });
        },
        handleAdd() {
            this.dialogTitle = '添加配置';
            this.form = {
                id: '',
                type: 1,
                category_id: '',
                product_id: '',
                amount: '',
                discount_rate: '',
                discount_type: 1,
                days: 30,
                cancel_fee: 0,
                allowed_uids: '',
                no_refund: 0
            };
            this.dialogVisible = true;
        },
        handleEdit(row) {
            this.dialogTitle = '编辑配置';
            this.form = {
                ...row,
                type: parseInt(row.type) || 1,
                discount_type: parseInt(row.discount_type) || 1,
                no_refund: parseInt(row.no_refund) || 0,
                allowed_uids: row.allowed_uids || ''
            };
            this.dialogVisible = true;
        },
        handleTypeChange(val) {
            // 切换类型时清空对应的选择
            if (val == 1) {
                this.form.product_id = '';
            } else {
                this.form.category_id = '';
            }
        },
        submitForm() {
            this.$refs.form.validate(valid => {
                if(valid) {
                    const action = this.form.id ? '2' : '1';
                    this.$http.post("/apisub.php?act=zhiya_config", {
                        active: action,
                        data: this.form
                    }).then(res => {
                        if(res.data.code === 1) {
                            this.$message.success(res.data.msg);
                            this.dialogVisible = false;
                            this.getList();
                        } else {
                            this.$message.error(res.data.msg);
                        }
                    });
                }
            });
        },
        handleCurrentChange(val) {
            this.currentPage = val;
            this.getList();
        },
        handleStatusChange(row) {
            this.$http.post("/apisub.php?act=zhiya_config", {
                active: '4',
                data: {
                    id: row.id,
                    status: row.status
                }
            }).then(res => {
                if(res.data.code === 1) {
                    this.$message.success(res.data.msg);
                } else {
                    this.$message.error(res.data.msg);
                    // Revert status on error
                    row.status = row.status === 1 ? 0 : 1;
                }
            }).catch(() => {
                // Revert status on error
                row.status = row.status === 1 ? 0 : 1;
            });
        },
        handleDelete(row) {
            this.$confirm('确认要删除该质押配置吗？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning'
            }).then(() => {
                this.$http.post("/apisub.php?act=zhiya_config", {
                    active: '3',
                    data: {
                        id: row.id
                    }
                }).then(res => {
                    if(res.data.code === 1) {
                        this.$message.success(res.data.msg);
                        this.getList();
                    } else {
                        this.$message.error(res.data.msg);
                    }
                });
            }).catch(() => {});
        },
        handleViewUsers(row) {
            this.currentZhiya = row;
            this.userListVisible = true;
            this.getZhiyaUsers(row);
        },
        getZhiyaUsers(row) {
            this.userLoading = true;
            this.$http.post("/apisub.php?act=get_zhiya_users", {
                config_id: row.id
            }).then(res => {
                if(res.data.code === 1) {
                    this.zhiyaUsers = res.data.data;
                }
            }).finally(() => {
                this.userLoading = false;
            });
        },
        handleCancelZhiya(row) {
            this.$confirm('确认要取消该质押记录吗？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning'
            }).then(() => {
                this.userLoading = true;
                this.$http.post("/apisub.php?act=cancel_zhiya_record", {
                    record_id: row.id
                }).then(res => {
                    if(res.data.code === 1) {
                        this.$message.success(res.data.msg);
                        this.getZhiyaUsers(this.currentZhiya); // Refresh user list
                    } else {
                        this.$message.error(res.data.msg);
                    }
                }).finally(() => {
                    this.userLoading = false;
                });
            }).catch(() => {});
        }
    },
    mounted() {
        this.getList();
        try {
            var self = this;
            window.addEventListener('resize', function() {
                self.isMobile = window.innerWidth <= 768;
            });
        } catch (e) {}
        // 获取分类列表
        this.$http.post("/apisub.php?act=get_categories").then(res => {
            if(res.data.code === 1) {
                this.categories = res.data.data;
            }
        });
        // 获取商品列表
        this.$http.post("/apisub.php?act=get_products").then(res => {
            if(res.data.code === 1) {
                this.products = res.data.data;
            }
        });
    }
});
</script>

