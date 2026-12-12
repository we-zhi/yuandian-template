<?php
$title = '商品管理';
require_once 'headiwk.php';
if ($userrow['uid'] != 1) {
    setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

$categoryOptions = [];
$categoryQuery = $DB->query("select * from qingka_wangke_fenlei ORDER BY `sort` ASC");
while ($categoryRow = $DB->fetch($categoryQuery)) {
    $categoryOptions[] = [
        'value' => (string)$categoryRow['id'],
        'label' => $categoryRow['name']
    ];
}

$huoyuanOptions = [];
$huoyuanQuery = $DB->query("select * from qingka_wangke_huoyuan");
while ($huoyuanRow = $DB->fetch($huoyuanQuery)) {
    $huoyuanOptions[] = [
        'value' => (string)$huoyuanRow['hid'],
        'label' => $huoyuanRow['name']
    ];
}
?>

<script src="../assets/js/element.js"></script>
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:20px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:12px 0 4px;font-size:28px;font-weight:600;color:#1f2d3d}
.stat-card span{color:#9ca3af;font-size:12px}
.info-section{background:#f8f9fa;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:18px;margin-bottom:20px;color:#4b4f56}
.filters-card{background:transparent;border:0;padding:0;margin-bottom:16px}
.filters-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.filter-item label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.filter-item input{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:8px 10px;font-size:13px}
.custom-select{position:relative;width:100%}
.custom-select-trigger{width:100%;background:#fff;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:10px 14px;font-size:13px;font-weight:600;color:#374151;display:flex;align-items:center;justify-content:space-between;cursor:pointer;transition:all .2s}
.custom-select-trigger:hover{border-color:#409eff;color:#1f2d3d;box-shadow:0 4px 12px rgba(64,158,255,.15)}
.custom-select .trigger-arrow{border:solid #9ca3af;border-width:0 2px 2px 0;display:inline-block;padding:3px;transform:rotate(45deg);transition:transform .2s}
.custom-select.open .trigger-arrow{transform:rotate(-135deg)}
.custom-select-options{position:absolute;top:calc(100% + 4px);left:0;right:0;background:#fff;border:1px solid #e5e7eb;border-radius:var(--radius-base);box-shadow:0 16px 35px rgba(15,23,42,.1);max-height:220px;overflow:auto;z-index:5;padding:6px 0;animation:fadeIn .2s ease}
.custom-select-options{scrollbar-width:none;-ms-overflow-style:none}
.custom-select-options::-webkit-scrollbar{width:0;height:0}
.custom-select-option{padding:10px 14px;font-size:13px;color:#4b5563;cursor:pointer;display:flex;align-items:center;justify-content:space-between;transition:.2s}
.custom-select-option:hover{background:#f5f8ff;color:#1f2d3d}
.custom-select-option.active{background:#eef2ff;color:#4338ca;font-weight:600}
.action-dropdown{position:relative}
.action-dropdown-menu{position:absolute;top:calc(100% + 8px);right:0;background:#fff;border:1px solid #e5e7eb;border-radius:var(--radius-base);box-shadow:0 18px 38px rgba(15,23,42,.14);width:220px;padding:10px;display:none;z-index:999;max-height:260px;overflow:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;touch-action:pan-y;animation:fadeIn .2s ease}
.action-dropdown.open .action-dropdown-menu{display:block}
.dropdown-action{width:100%;border:none;background:#f6f8fc;border-radius:var(--radius-base);padding:10px 12px;margin-bottom:8px;font-size:13px;font-weight:600;color:#1f2d3d;text-align:left;display:flex;align-items:center;justify-content:space-between}
.dropdown-action:last-child{margin-bottom:0}
.dropdown-action:hover{background:#2563eb;color:#fff}
.action-dropdown-menu{scrollbar-width:none;-ms-overflow-style:none}
.action-dropdown-menu::-webkit-scrollbar{width:0;height:0}
.table-actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.table-actions .el-button{border-radius:var(--radius-base);padding:9px 18px;font-weight:600}
.table-actions .el-button + .el-button{margin-left:0}
.table-actions .el-button--success{background:#10b981;border-color:#10b981}
.table-actions .el-button--danger{background:#ef4444;border-color:#ef4444}
.table-actions .el-button--primary{background:#2563eb;border-color:#2563eb}
.table-actions .el-button--info{background:#334155;border-color:#334155}
.table-actions .el-button--success:hover,.table-actions .el-button--primary:hover,.table-actions .el-button--info:hover,.table-actions .el-button--danger:hover{opacity:.9}
.batch-move-container{padding:12px 4px}
.batch-move-container label{font-weight:600;color:#374151;font-size:13px}
.batch-move-container select{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:10px 12px;margin-top:8px;font-size:13px}
.batch-move-tip{margin-top:16px;background:#f5f8ff;border-radius:var(--radius-base);padding:12px;font-size:12px;color:#4b5563}
@keyframes fadeIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.table-card{background:transparent;border-radius:0;box-shadow:none;padding:0;margin-bottom:20px}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding:0 0 12px;border-bottom:1px solid #eceff3}
.table-heading h3{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.custom-table-wrapper{padding:0}
.custom-table{width:100%;border-collapse:separate;border-spacing:0}
.custom-table thead th{background:#f8f9fb;padding:14px 10px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.custom-table tbody td{padding:14px 10px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle}
.custom-table tbody tr:hover{background:#f8fbff}
.status-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:var(--radius-base);font-size:12px;font-weight:600;white-space:nowrap}
.status-cell{white-space:nowrap}
.status-badge.online{background:rgba(16,185,129,.12);color:#059669}
.status-badge.offline{background:rgba(248,113,113,.12);color:#dc2626}
.tag-pill{display:inline-flex;padding:4px 10px;border-radius:var(--radius-base);background:#eef2ff;color:#4338ca;font-size:12px;font-weight:600}
.empty-state{padding:30px 0;text-align:center;color:#9ca3af;font-size:13px}
.table-pagination{display:flex;justify-content:center;margin-top:10px}
.filters-note{margin:0;font-size:13px;color:#6b7280}
.table-input{width:120px;margin:0 auto}
.table-input input{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:6px 8px;font-size:12px;text-align:center}
.table-input.table-name{width:100%;min-width:580px;margin:0}
.table-input.table-name input{text-align:left;font-weight:600;color:#1f2937;padding:8px 12px;font-size:13px}
.wide-cell{text-align:left}
.table-select{width:120px;margin:0 auto}
.table-select.select-wide{width:100%;min-width:300px;margin:0;text-align:left}
.table-select select{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:8px 36px 8px 16px;font-size:13px;font-weight:600;appearance:none;background:#fff url('../assets/img/arrow.png') no-repeat right 14px center/10px;color:#1f2937;text-align:left;box-shadow:0 4px 12px rgba(31,45,61,.06)}
.table-select select:hover{border-color:#2563eb}
.table-select select:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 2px rgba(37,99,235,.12)}
.table-checkbox{width:16px;height:16px}
.table-tag-input input{min-width:120px}
.desc-editor{width:260px;margin:0 auto}
.desc-editor textarea{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:6px 10px;font-size:12px;color:#374151;resize:vertical;min-height:60px;max-height:140px}
.desc-editor textarea:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 2px rgba(37,99,235,.12)}
.save-indicator{font-size:11px;margin-top:6px;text-align:left;color:#9ca3af}
.save-indicator.pending{color:#f59e0b}
.save-indicator.saving{color:#2563eb}
.save-indicator.success{color:#10b981}
.save-indicator.error{color:#dc2626}
.section-divider{height:1px;background:#e5e7eb;margin:16px 0 24px}
@media(max-width:768px){
    .table-heading{flex-direction:column;align-items:flex-start;gap:12px}
    .table-actions{width:100%;gap:8px;overflow-x:auto;scrollbar-width:none}
    .table-actions::-webkit-scrollbar{display:none}
    .table-actions>*{flex:1 1 calc(50% - 6px);min-width:max-content}
    .table-actions .action-dropdown{width:100%}
    .table-actions .action-dropdown .el-button{width:100%}
    .table-actions .el-button{min-width:0;text-align:center}
    .custom-table-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .custom-table{min-width:1280px}

    /* 手机端「操作」二级菜单：跟随按钮展开（坐标由 JS 按按钮位置计算），
       滚动仍不带动页面位移（body 锁定在 JS 中处理） */
    .action-dropdown-menu{
        position:fixed;top:0;left:0;bottom:auto;
        width:auto;max-height:min(260px, 55vh);z-index:9999;
        margin:0;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;touch-action:pan-y;
    }
    .action-dropdown.open .action-dropdown-menu{display:block}
    .dropdown-action{padding:12px 14px}

    /* 手机端打开操作菜单时锁定整页滚动：菜单内滑动不再带动下方页面 */
    body.action-menu-lock{
        position:fixed;left:0;right:0;top:0;width:100%;
        overflow:hidden;overscroll-behavior:none;
    }

    .class-edit-dialog,.class-add-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    .class-edit-dialog .el-dialog__body,.class-add-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    .class-edit-dialog .el-dialog__footer,.class-add-dialog .el-dialog__footer{padding-top:10px}

    .el-message-box{width:calc(100% - 24px)!important}
    .el-message-box__btns{display:flex;gap:10px}
    .el-message-box__btns button{flex:1 1 0;min-width:0}
}
@media(max-width:480px){
    .table-actions>*{flex:1 1 100%}
    .table-actions .action-dropdown{flex:1 1 100%}
}

/* 连续序号列 */
.seq-col{color:#909399;font-size:12.5px;text-align:center;font-variant-numeric:tabular-nums}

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

/* 夜间模式适配（不改布局与功能） */
html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .page-title h1{color:#ffffff}
html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 8px 24px rgba(0,0,0,.22)}
html.iwk-theme-dark .stat-card p{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .stat-card h3{color:#ffffff}
html.iwk-theme-dark .stat-card span{color:rgba(255,255,255,.60)}

html.iwk-theme-dark .info-section{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10);color:#e5e7eb}
html.iwk-theme-dark .filter-item label{color:#ffffff}
html.iwk-theme-dark .filter-item input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}

html.iwk-theme-dark .custom-select-trigger{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#e5e7eb;box-shadow:none}
html.iwk-theme-dark .custom-select-trigger:hover{border-color:rgba(96,165,250,.65);color:#ffffff;box-shadow:none}
html.iwk-theme-dark .custom-select .trigger-arrow{border-color:rgba(255,255,255,.55)}
html.iwk-theme-dark .custom-select-options{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 16px 35px rgba(0,0,0,.35)}
html.iwk-theme-dark .custom-select-option{color:#e5e7eb}
html.iwk-theme-dark .custom-select-option:hover{background:rgba(255,255,255,.08);color:#ffffff}
html.iwk-theme-dark .custom-select-option.active{background:rgba(96,165,250,.18);color:#ffffff}

html.iwk-theme-dark .action-dropdown-menu{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 38px rgba(0,0,0,.45)}
html.iwk-theme-dark .dropdown-action{background:rgba(255,255,255,.08);color:#e5e7eb}
html.iwk-theme-dark .dropdown-action:hover{background:rgba(96,165,250,.18);color:#ffffff}

html.iwk-theme-dark .batch-move-container select,
html.iwk-theme-dark .table-select select{background-color:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .batch-move-container label{color:#ffffff}
html.iwk-theme-dark .batch-move-tip{background:rgba(255,255,255,.06);color:rgba(255,255,255,.72)}

html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .table-heading h3{color:#ffffff}
html.iwk-theme-dark .filters-note{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .custom-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
html.iwk-theme-dark .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}

html.iwk-theme-dark .table-input input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .table-input.table-name input{color:#ffffff}
html.iwk-theme-dark .desc-editor textarea{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}

html.iwk-theme-dark .tag-pill{background:rgba(96,165,250,.18);color:#ffffff}
html.iwk-theme-dark .status-badge.online{background:rgba(16,185,129,.16);color:#bbf7d0}
html.iwk-theme-dark .status-badge.offline{background:rgba(248,113,113,.18);color:#fecaca}

html.iwk-theme-dark .empty-state{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .modal-backdrop{opacity:.55!important}
html.iwk-theme-dark .modal-content{background:#343a43;border:1px solid rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.45)}
html.iwk-theme-dark .modal-header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-footer{border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-title{color:#ffffff}
html.iwk-theme-dark .close{color:#ffffff;opacity:.8}
html.iwk-theme-dark .close:hover{opacity:1}
html.iwk-theme-dark .form-group label{color:#ffffff}
html.iwk-theme-dark .form-control,
html.iwk-theme-dark .layui-input,
html.iwk-theme-dark .layui-textarea{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
html.iwk-theme-dark .form-control:focus,
html.iwk-theme-dark .layui-input:focus,
html.iwk-theme-dark .layui-textarea:focus{border-color:rgba(96,165,250,.65);box-shadow:0 0 0 2px rgba(96,165,250,.18)}

html.iwk-theme-dark .layui-select,
html.iwk-theme-dark select.form-control,
html.iwk-theme-dark .layui-select option,
html.iwk-theme-dark select.form-control option{background-color:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}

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
</style>
<div class="app-content-body">
    <div class="help-card">
        <div id="orderlist">
            <div class="real-content-wrapper">

                <div class="filters-card">
                    <div class="filters-grid">
                        <div class="filter-item">
                            <label>模糊搜索</label>
                            <input type="text" class="form-control" v-model="search.keyword" placeholder="输入关键词">
                        </div>
                        <div class="filter-item">
                            <label>分类</label>
                            <div class="custom-select" :class="{'open': openSelect==='category'}">
                                <div class="custom-select-trigger" @click.stop="toggleSelect('category')">
                                    <span>{{ selectedLabels.category }}</span>
                                    <i class="trigger-arrow"></i>
                                </div>
                                <div class="custom-select-options" v-if="openSelect==='category'" @click.stop>
                                    <div class="custom-select-option" :class="{active: search.fenlei===''}" @click.stop="selectOption('category','', '全部')">全部</div>
                                    <div class="custom-select-option" v-for="item in options.categories" :key="'category-'+item.value" :class="{active: search.fenlei===item.value}" @click.stop="selectOption('category', item.value, item.label)">
                                        {{ item.label }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="filter-item">
                            <label>对接平台</label>
                            <div class="custom-select" :class="{'open': openSelect==='platform'}">
                                <div class="custom-select-trigger" @click.stop="toggleSelect('platform')">
                                    <span>{{ selectedLabels.platform }}</span>
                                    <i class="trigger-arrow"></i>
                                </div>
                                <div class="custom-select-options" v-if="openSelect==='platform'" @click.stop>
                                    <div class="custom-select-option" :class="{active: search.huoyuan===''}" @click.stop="selectOption('platform','', '全部')">全部</div>
                                    <div class="custom-select-option" v-for="item in options.platforms" :key="'platform-'+item.value" :class="{active: search.huoyuan===item.value}" @click.stop="selectOption('platform', item.value, item.label)">
                                        {{ item.label }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="filter-item">
                            <label>状态</label>
                            <div class="custom-select" :class="{'open': openSelect==='status'}">
                                <div class="custom-select-trigger" @click.stop="toggleSelect('status')">
                                    <span>{{ selectedLabels.status }}</span>
                                    <i class="trigger-arrow"></i>
                                </div>
                                <div class="custom-select-options" v-if="openSelect==='status'" @click.stop>
                                    <div class="custom-select-option" v-for="item in options.status" :key="'status-'+item.value" :class="{active: search.shangjiastatus===item.value}" @click.stop="selectOption('status', item.value, item.label)">
                                        {{ item.label }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-divider"></div>

                <div class="table-card">
                    <div class="table-heading">
                        <h3>商品列表</h3>
                        <div class="table-actions">
                            <div class="action-dropdown table-action-dropdown" :class="{'open': actionDropdownOpen}" @click.stop>
                                <button class="el-button el-button--info" @click.stop="toggleActionDropdown">
                                    操作
                                </button>
                                <div class="action-dropdown-menu" v-if="actionDropdownOpen">
                                    <button class="dropdown-action" @click="handleAction('search')">
                                        查询
                                    </button>
                                    <button class="dropdown-action" @click="handleAction('offline')">
                                        一键下架
                                    </button>
                                    <button class="dropdown-action" @click="handleAction('online')">
                                        一键上架
                                    </button>
                                    <button class="dropdown-action" @click="handleAction('delete')">
                                        批量删除
                                    </button>
                                    <button class="dropdown-action" @click="handleAction('move')">
                                        批量移动
                                    </button>
                                </div>
                            </div>
                            <button class="el-button el-button--success" @click.stop="openAdd">
                                新增
                            </button>
                            <button class="el-button el-button--primary" @click="applyBatchChanges">
                                应用
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive custom-table-wrapper">
                        <table class="table custom-table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="table-checkbox" @change="toggleSelectAll" v-model="allSelected"></th>
                                    <th>操作</th>
                                    <th>序号</th>
                                    <th>ID</th>
                                    <th>便捷排序</th>
                                    <th>产品名称</th>
                                    <th>便捷改价</th>
                                    <th>顶级价格</th>
                                    <th>查询接口</th>
                                    <th>交单接口</th>
                                    <th>查询参数</th>
                                    <th>对接参数</th>
                                    <th>商品说明</th>
                                    <th>下单计算</th>
                                    <th>所在分类</th>
                                    <th>状态</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(res, rowIndex) in (row && row.data ? row.data : [])" :key="res.cid">
                                    <td><input type="checkbox" class="table-checkbox" v-model="selectedItems" :value="res.cid"></td>
                                     <td>
                                         <button class="btn btn-xs btn-primary" @click="openUpdate(res)">编辑</button>
                                         <button class="btn btn-xs btn-danger" @click="confirmDelete(res.cid)">删除</button>
                                     </td>
                                    <td class="seq-col">{{ seqNo(rowIndex) }}</td>
                                    <td>{{res.cid}}</td>
                                    <td class="table-input"><input type="text" v-model="res.newSort" class="form-control" placeholder="新排序" @input="debouncedAutoSave(res)"></td>
                                    <td class="table-input table-name">
                                        <input type="text" v-model="res.newName" class="form-control" placeholder="输入产品名称" @input="debouncedAutoSave(res)">
                                        <div class="save-indicator" :class="res.saveState" v-if="res.saveState && res.saveState!=='idle'">
                                            {{ getSaveIndicatorText(res.saveState) }}
                                        </div>
                                    </td>
                                    <td class="table-input"><input type="text" v-model="res.newPrice" class="form-control" placeholder="新价格" @input="debouncedAutoSave(res)"></td>
                                    <td>{{ formattedPrices[res.cid] }}</td>
                                    <td class="table-select select-wide">
                                        <select v-model="res.newQueryInterface" class="form-control" @change="debouncedAutoSave(res)">
                                            <option value="0">自营</option>
                                            <option v-for="item in options.platforms" :key="'query-'+item.value" :value="item.value">
                                                {{ item.label }}
                                            </option>
                                        </select>
                                    </td>
                                    <td class="table-select select-wide">
                                        <select v-model="res.newDockingInterface" class="form-control" @change="debouncedAutoSave(res)">
                                            <option value="0">自营</option>
                                            <option v-for="item in options.platforms" :key="'dock-'+item.value" :value="item.value">
                                                {{ item.label }}
                                            </option>
                                        </select>
                                    </td>
                                    <td class="table-input table-tag-input"><input type="text" v-model="res.newQueryPlat" class="form-control" placeholder="查询参数" @input="debouncedAutoSave(res)"></td>
                                    <td class="table-input table-tag-input"><input type="text" v-model="res.newDocking" class="form-control" placeholder="对接参数" @input="debouncedAutoSave(res)"></td>
                                    <td>
                                        <div class="desc-editor">
                                            <textarea v-model="res.newDescription" placeholder="输入商品说明" @input="debouncedAutoSave(res)"></textarea>
                                        </div>
                                    </td>
                                    <td>{{res.yunsuan=='*' ? '乘法' : '加法'}}</td>
                                    <td><span class="tag-pill">{{res.fenlei || '未分类'}}</span></td>
                                    <td class="status-cell">
                                        <span class="status-badge" :class="res.status==1 ? 'online' : 'offline'">
                                            {{ res.status==1 ? '上架中' : '已下架' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="empty-state" v-if="row && row.data && row.data.length===0">
                        暂无商品数据
                    </div>
                </div>

                <div class="table-pagination" v-if="row && row.last_page>0">
                    <ul class="pagination">
                        <li class="disabled"><a @click="get(1)">首页</a></li>
                        <li class="disabled"><a @click="row.current_page>1?get(row.current_page-1):''">&laquo;</a></li>
                        <li @click="get(row.current_page-3)" v-if="row.current_page-3>=1"><a>{{ row.current_page-3 }}</a></li>
                        <li @click="get(row.current_page-2)" v-if="row.current_page-2>=1"><a>{{ row.current_page-2 }}</a></li>
                        <li @click="get(row.current_page-1)" v-if="row.current_page-1>=1"><a>{{ row.current_page-1 }}</a></li>
                        <li :class="{'active':row.current_page==row.current_page}" @click="get(row.current_page)" v-if="row.current_page"><a>{{ row.current_page }}</a></li>
                        <li @click="get(row.current_page+1)" v-if="row.current_page+1<=row.last_page"><a>{{ row.current_page+1 }}</a></li>
                        <li @click="get(row.current_page+2)" v-if="row.current_page+2<=row.last_page"><a>{{ row.current_page+2 }}</a></li>
                        <li @click="get(row.current_page+3)" v-if="row.current_page+3<=row.last_page"><a>{{ row.current_page+3 }}</a></li>
                        <li class="disabled"><a @click="row.last_page>row.current_page?get(row.current_page+1):''">&raquo;</a></li>
                        <li class="disabled"><a @click="get(row.last_page)">尾页</a></li>
                    </ul>
                </div>

                <el-dialog title="平台修改" :visible.sync="updateDialogVisible" width="720px" :close-on-click-modal="false" append-to-body custom-class="class-edit-dialog">
                    <form class="form-horizontal" id="form-update">
                        <input type="hidden" name="action" value="update"/>
                        <input type="hidden" name="cid" :value="storeInfo.cid"/>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">排序</label>
                            <div class="col-sm-9">
                              <input type="text" name="sort" class="layui-input" :value="storeInfo.sort" placeholder="输入数字,商品排序从小到大">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">平台名字</label>
                            <div class="col-sm-9">
                              <input type="text" name="name" class="layui-input" :value="storeInfo.name" placeholder="输入平台名字">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">定价</label>
                            <div class="col-sm-9">
                              <input type="text" name="price" class="layui-input" :value="storeInfo.price" placeholder="输入价格">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">查询参数</label>
                            <div class="col-sm-9">
                              <input type="text" name="getnoun" class="layui-input" :value="storeInfo.getnoun" placeholder="输入标识">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">对接参数</label>
                            <div class="col-sm-9">
                              <input type="text" name="noun" class="layui-input" :value="storeInfo.noun" placeholder="输入标识">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">说明</label>
                            <div class="col-sm-9">
                              <textarea name="content" class="layui-textarea" rows="3" :value="storeInfo.content"></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">查询平台</label>
                          <div class="col-sm-9">
                        <select name="queryplat" :value="storeInfo.queryplat" class="layui-select" style=" background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                         <option value="0">自营</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_huoyuan");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['hid'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                        </div>
                        </div>
                       <div class="form-group">
                          <label class="col-sm-3 control-label">交单平台</label>
                          <div class="col-sm-9">
                        <select name="docking" :value="storeInfo.docking" class="layui-select" style=" background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                         <option value="0">自营</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_huoyuan");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['hid'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">代理下单算法</label>
                          <div class="col-sm-9">
                        <select name="yunsuan" :value="storeInfo.yunsuan" class="layui-select" style=" background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                           <option value="*">乘法</option>
                           <option value="+">加法</option>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                         <label class="col-sm-3 control-label">状态</label>
                         <div class="col-sm-9">
                        <select name="status" :value="storeInfo.status" class="layui-select" style=" background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                            <option value="1">上架</option>
                            <option value="0">下架</option>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">分类</label>
                          <div class="col-sm-9">
                        <select name="fenlei" :value="storeInfo.fenlei" class="layui-select" style=" background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                         <option value="">无</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_fenlei ORDER BY `sort` ASC");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['id'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                        </div>
                        </div>
                     </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="layui-btn layui-btn-danger" @click="updateDialogVisible=false">取消</button>
                        <button type="button" class="layui-btn" @click="form('update')">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="平台添加" :visible.sync="addDialogVisible" width="720px" :close-on-click-modal="false" append-to-body custom-class="class-add-dialog">
                    <form class="form-horizontal" id="form-add">
                        <input type="hidden" name="action" value="add"/>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">排序</label>
                            <div class="col-sm-9">
                              <input type="text" name="sort" class="form-control" placeholder="输入数字,不填默认10,商品排序从小到大">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">平台名字</label>
                            <div class="col-sm-9">
                              <input type="text" name="name" class="form-control" placeholder="输入平台名字">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">定价</label>
                            <div class="col-sm-9">
                              <input type="text" name="price" class="form-control" placeholder="输入价格">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">查询参数</label>
                            <div class="col-sm-9">
                              <input type="text" name="getnoun" class="form-control" placeholder="输入标识">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">对接参数</label>
                            <div class="col-sm-9">
                              <input type="text" name="noun" class="form-control" placeholder="输入标识">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">说明</label>
                            <div class="col-sm-9">
                              <textarea name="content" class="form-control" rows="3"></textarea>
                           </div>
                        </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">查询平台</label>
                        <div class="col-sm-9">
                        <select name="queryplat" class="form-control">
                         <option value="0">自营</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_huoyuan");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['hid'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                   </div>
                   </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">对接平台</label>
                          <div class="col-sm-9">
                        <select name="docking" class="form-control">
                         <option value="0">自营</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_huoyuan");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['hid'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                         <label class="col-sm-3 control-label">状态</label>
                         <div class="col-sm-9">
                        <select name="status" class="form-control">
                            <option value="1">上架</option>
                            <option value="0">下架</option>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                          <label class="col-sm-3 control-label">分类</label>
                          <div class="col-sm-9">
                        <select name="fenlei" class="form-control">
                         <option value="">无</option>
                         <?php 
    $a = $DB->query("select * from qingka_wangke_fenlei ORDER BY `sort` ASC");
    while ($b = $DB->fetch($a)) {
        echo '<option value="' . $b['id'] . '">' . $b['name'] . '</option>';
    }
    ?>
                        </select>
                        </div>
                        </div>
                    </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-danger" @click="addDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-success" @click="form('add')">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="批量移动商品" :visible.sync="batchMoveDialogVisible" width="520px" :close-on-click-modal="false" append-to-body>
                    <div class="batch-move-container">
                        <label>选择目标分类</label>
                        <select v-model="batchMoveCategory" class="form-control" style="margin-top:8px;">
                            <option value="">无分类</option>
                            <option v-for="item in options.categories" :key="'bm-'+item.value" :value="item.value">{{ item.label }}</option>
                        </select>
                        <div class="batch-move-tip"><strong>提示：</strong>将移动选中的 {{ selectedItems.length }} 个商品到指定分类</div>
                    </div>
                    <span slot="footer" class="dialog-footer">
                        <el-button @click="batchMoveDialogVisible=false">取消</el-button>
                        <el-button type="primary" @click="confirmBatchMove">确定移动</el-button>
                    </span>
                </el-dialog>
            </div>
        </div>
    </div>
</div>
<?php 
require_once "lightyearfooter.php";
require_once "footer.php";
?>
<script>
new Vue({
  el: "#orderlist",
  data: {
    isLoading: true,
    row: null,
    storeInfo: {},
    addDialogVisible: false,
    updateDialogVisible: false,
    batchMoveDialogVisible: false,
    batchMoveCategory: '',
    loadingInstance: null,
    search: {
      keyword: '',
      fenlei: '',
      huoyuan: '',
      shangjiastatus: ''
    },
    selectedItems: [],
    allSelected: false,
    batchAdd: {
      uid: ''
    },
    options: {
      categories: <?php echo json_encode($categoryOptions, JSON_UNESCAPED_UNICODE); ?>,
      platforms: <?php echo json_encode($huoyuanOptions, JSON_UNESCAPED_UNICODE); ?>,
      status: [
        {value: '', label: '全部'},
        {value: '1', label: '上架中'},
        {value: '0', label: '已下架'}
      ]
    },
    selectedLabels: {
      category: '全部',
      platform: '全部',
      status: '全部'
    },
    openSelect: '',
    actionDropdownOpen: false,
    outsideClickHandler: null,
    autoSaveTimers: {}
  },
  computed: {
    formattedPrices() {
      if (!this.row || !this.row.data) return {};
      return this.row.data.reduce((acc, res) => {
        acc[res.cid] = (res.price * 0.2).toFixed(2);
        return acc;
      }, {});
    }
  },
  watch: {
    actionDropdownOpen(v) {
      // 无论从哪个入口关闭（点菜单项/点外部/开其他弹窗），统一解绑滚动链拦截
      if (!v) {
        this._unbindMenuScrollTrap();
      }
    },
    selectedItems(newVal) {
      if (!this.row || !this.row.data || this.row.data.length === 0) {
        this.allSelected = false;
        return;
      }
      const ids = this.row.data.map(item => item.cid);
      this.allSelected = ids.length > 0 && ids.every(id => newVal.includes(id));
    },
    row() {
      this.selectedItems = [];
      this.allSelected = false;
      this.autoSaveTimers = {};
    }
  },
  methods: {
    openAdd: function() {
      this.updateDialogVisible = false;
      this.batchMoveDialogVisible = false;
      this.actionDropdownOpen = false;
      this.addDialogVisible = true;
    },
    openUpdate(res) {
      if (!res) {
        this.storeInfo = {};
        return;
      }
      const next = Object.assign({}, res);
      if (next.queryplat === null || next.queryplat === undefined || next.queryplat === '') next.queryplat = '0';
      if (next.docking === null || next.docking === undefined || next.docking === '') next.docking = '0';
      if (next.status === null || next.status === undefined || next.status === '') next.status = '1';
      if (next.fenlei === null || next.fenlei === undefined) next.fenlei = '';
      if (next.yunsuan === null || next.yunsuan === undefined || next.yunsuan === '') next.yunsuan = '*';

      next.queryplat = String(next.queryplat);
      next.docking = String(next.docking);
      next.status = String(next.status);
      next.fenlei = String(next.fenlei);
      next.yunsuan = String(next.yunsuan);

      this.storeInfo = next;
      this.addDialogVisible = false;
      this.batchMoveDialogVisible = false;
      this.actionDropdownOpen = false;
      this.updateDialogVisible = true;
    },
    getSaveIndicatorText(state) {
      const map = {
        pending: '待保存…',
        saving: '保存中…',
        success: '已保存',
        error: '保存失败'
      };
      return map[state] || '';
    },
    debouncedAutoSave(item) {
      if (!item || !item.cid) return;
      if (item.saveState !== 'saving') {
        item.saveState = 'pending';
      }
      if (this.autoSaveTimers[item.cid]) {
        clearTimeout(this.autoSaveTimers[item.cid]);
      }
      this.autoSaveTimers[item.cid] = setTimeout(() => {
        this.autoSave(item);
      }, 600);
    },
    autoSave(item) {
      if (!item || !item.cid) return;
      item.saveState = 'saving';
      const payload = {
        cid: item.cid,
        newName: item.newName,
        newPrice: item.newPrice,
        newSort: item.newSort,
        newQueryPlat: item.newQueryPlat,
        newDocking: item.newDocking,
        newQueryInterface: item.newQueryInterface,
        newDockingInterface: item.newDockingInterface,
        newDescription: item.newDescription
      };
      this.$http.post("/apiadmin.php?act=singleupdateclass", payload, {emulateJSON: true}).then(data => {
        if (data.data.code == 1) {
          item.saveState = 'success';
        } else {
          item.saveState = 'error';
          this.$message.error({message: data.data.msg || '保存失败，请重试', duration: 1800});
        }
        setTimeout(() => {
          item.saveState = 'idle';
        }, 1500);
      }, () => {
        item.saveState = 'error';
        this.$message.error({message: '自动保存失败，请检查网络', duration: 1800});
        setTimeout(() => {
          item.saveState = 'idle';
        }, 1500);
      });
    },
    // 连续序号：不受数据库 cid 空号影响，视觉上始终连续
    seqNo: function (rowIndex) {
      var page = (this.row && this.row.current_page) ? parseInt(this.row.current_page) : 1;
      var size = (this.row && this.row.per_page) ? parseInt(this.row.per_page) : 10;
      if (!size || size <= 0) size = 10;
      return (page - 1) * size + rowIndex + 1;
    },
    get: function(page) {
      this.$http.post("/apiadmin.php?act=classlist", {
        page: page,
        keyword: this.search.keyword,
        fenlei: this.search.fenlei,
        huoyuan: this.search.huoyuan,
        shangjiastatus: this.search.shangjiastatus
      }, {emulateJSON: true}).then(function(data) {
        if (data.data.code == 1) {
          this.row = data.body;
          this.row.data.forEach(item => {
            item.newName = item.name;
            item.newPrice = item.price;
            item.newSort = item.sort;
            item.newQueryPlat = item.getnoun;
            item.newDocking = item.noun;
            item.newQueryInterface = (item.queryplat !== null && item.queryplat !== undefined) ? String(item.queryplat) : '0';
            item.newDockingInterface = (item.docking !== null && item.docking !== undefined) ? String(item.docking) : '0';
            item.newDescription = item.content || '';
            item.secretPrice = '';
            item.saveState = 'idle';
          });
          this.isLoading = false;
        } else {
          this.$message.error({message: data.data.msg, duration: 1800});
          this.isLoading = false;
        }
      }.bind(this), function() {
        this.isLoading = false;
        this.$message.error({message: '获取商品数据失败，请稍后再试', duration: 1800});
      });
    },
    form: function(form) {
      this.loadingInstance = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
      this.$http.post("/apiadmin.php?act=upclass", {data: $("#form-" + form).serialize()}, {emulateJSON: true}).then(function(data) {
        try { this.loadingInstance.close(); } catch(e) {}
        this.loadingInstance = null;
        if (data.data.code == 1) {
          var targetPage = 1;
          if (this.row && this.row.current_page) {
            targetPage = this.row.current_page;
          }
          this.get(targetPage);
          if (form === 'add') this.addDialogVisible = false;
          if (form === 'update') this.updateDialogVisible = false;
          this.$message.success({message: data.data.msg, duration: 1600});
        } else {
          this.$message.error({message: data.data.msg, duration: 1800});
        }
      }.bind(this), function(){
        try { this.loadingInstance.close(); } catch(e) {}
        this.loadingInstance = null;
        this.$message.error({message: '提交失败，请稍后再试', duration: 1800});
      }.bind(this));
    },
    toggleSelect: function(type) {
      this.openSelect = this.openSelect === type ? '' : type;
    },
    selectOption: function(type, value, label) {
      if (type === 'category') {
        this.search.fenlei = value;
        this.selectedLabels.category = label;
      } else if (type === 'platform') {
        this.search.huoyuan = value;
        this.selectedLabels.platform = label;
      } else if (type === 'status') {
        this.search.shangjiastatus = value;
        this.selectedLabels.status = label;
      }
      this.openSelect = '';
    },
    toggleActionDropdown: function() {
      this.openSelect = '';
      this.actionDropdownOpen = !this.actionDropdownOpen;
      var self = this;
      if (this.actionDropdownOpen) {
        this.$nextTick(function () {
          self._bindMenuScrollTrap();
        });
      } else {
        self._unbindMenuScrollTrap();
      }
    },
    _bindMenuScrollTrap: function() {
      this._unbindMenuScrollTrap();
      var self = this;
      var body = document.body;
      var menu = document.querySelector('.action-dropdown-menu');
      this._menuScrollEl = menu;
      // 菜单跟随「操作」按钮展开：取按钮在视口中的位置，下方不足时上翻（仅手机端）
      if (window.innerWidth <= 768) {
        var trigger = document.querySelector('.action-dropdown .el-button');
        if (trigger && menu) {
          var r = trigger.getBoundingClientRect();
          var vw = window.innerWidth || document.documentElement.clientWidth;
          var vh = window.innerHeight || document.documentElement.clientHeight;
          var mw = Math.min(220, vw - 24);
          var mh = Math.min(260, parseInt(window.getComputedStyle(menu).maxHeight) || 260, vh * 0.55);
          var left = Math.max(12, Math.min(r.left, vw - mw - 12));
          var top = r.bottom + 8;
          if (top + mh > vh - 12) {
            // 下方空间不足：翻转到按钮上方
            top = Math.max(12, r.top - mh - 8);
            menu.style.maxHeight = Math.min(mh, r.top - 12) + 'px';
          } else {
            menu.style.maxHeight = '';
          }
          menu.style.left = left + 'px';
          menu.style.top = top + 'px';
          menu.style.width = mw + 'px';
        }
      }
      // 锁定页面滚动：菜单内滑动不再带动整个下方页面（body 转 fixed 并补偿滚动位置，关闭时恢复）
      var doc = document.documentElement;
      this._menuScrollY = window.pageYOffset || doc.scrollTop || 0;
      body.classList.add('action-menu-lock');
      body.style.top = (-this._menuScrollY) + 'px';
      var lastY = undefined;
      this._menuTouchPrevent = function (e) {
        var el = self._menuScrollEl;
        if (!el) return;
        // 只拦截手指在菜单区域内的纵向滚动（防页面平移）
        if (e.target !== el && !el.contains(e.target)) return;
        var st = el.scrollTop;
        var max = el.scrollHeight - el.clientHeight;
        var d = (e.touches && e.touches[0]) ? e.touches[0].clientY : 0;
        if (lastY !== undefined) {
          var delta = d - lastY;
          // 顶部继续上拉 / 底部继续下拉 → 阻止滚动链传递
          if ((st <= 0 && delta > 0) || (st >= max && delta < 0)) {
            e.preventDefault();
          }
        }
        lastY = d;
      };
      this._menuTouchEnd = function () {
        lastY = undefined;
      };
      // passive:false 才能 preventDefault
      body.addEventListener('touchmove', this._menuTouchPrevent, {passive:false});
      body.addEventListener('touchend', this._menuTouchEnd, {passive:true});
      body.addEventListener('touchcancel', this._menuTouchEnd, {passive:true});
    },
    _unbindMenuScrollTrap: function() {
      if (this._menuTouchPrevent) {
        document.body.removeEventListener('touchmove', this._menuTouchPrevent);
      }
      if (this._menuTouchEnd) {
        document.body.removeEventListener('touchend', this._menuTouchEnd);
        document.body.removeEventListener('touchcancel', this._menuTouchEnd);
      }
      // 解锁页面滚动并恢复原滚动位置
      if (document.body) {
        document.body.classList.remove('action-menu-lock');
        document.body.style.top = '';
      }
      if (this._menuScrollY !== undefined && this._menuScrollY !== null) {
        var y = this._menuScrollY;
        this._menuScrollY = undefined;
        window.scrollTo(0, y);
      }
      // 清理菜单定位内联样式，下次打开时重新按按钮位置计算
      var menu = document.querySelector('.action-dropdown-menu');
      if (menu) {
        menu.style.left = '';
        menu.style.top = '';
        menu.style.width = '';
        menu.style.maxHeight = '';
      }
      this._menuScrollEl = null;
      this._menuTouchPrevent = null;
      this._menuTouchEnd = null;
    },
    handleAction: function(action) {
      this.actionDropdownOpen = false;
      if (action === 'search') {
        this.get(1);
      } else if (action === 'offline') {
        this.batchUpdateStatus(0);
      } else if (action === 'online') {
        this.batchUpdateStatus(1);
      } else if (action === 'delete') {
        this.batchDelete();
      } else if (action === 'move') {
        this.showBatchMoveModal();
      }
    },
    handleOutsideClick: function() {
      if (this.openSelect) {
        this.openSelect = '';
      }
      if (this.actionDropdownOpen) {
        this.actionDropdownOpen = false;
      }
    },
    toggleSelectAll: function() {
      if (!this.row || !this.row.data) {
        this.selectedItems = [];
        this.allSelected = false;
        return;
      }
      if (this.allSelected) {
        this.selectedItems = this.row.data.map(item => item.cid);
      } else {
        this.selectedItems = [];
      }
    },
    confirmDelete: function(cid) {
      this.$confirm('确定要删除该商品吗？此操作不可撤销！', '删除确认', {
        type: 'warning',
        confirmButtonText: '确定',
        cancelButtonText: '取消'
      }).then(function() {
        this.deleteItem(cid);
      }.bind(this)).catch(function(){});
    },
    deleteItem: function(cid) {
      var loading = this.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
      this.$http.post("/apiadmin.php?act=deleteclass", {cid: cid}, {emulateJSON: true}).then(function(data) {
        try { loading.close(); } catch(e) {}
        if (data.data.code == 1) {
          this.get(this.row.current_page);
          this.$message.success({message: data.data.msg, duration: 1600});
        } else {
          this.$message.error({message: data.data.msg, duration: 1800});
        }
      }.bind(this), function(){
        try { loading.close(); } catch(e) {}
        this.$message.error({message: '删除失败，请稍后再试', duration: 1800});
      }.bind(this));
    },
    batchDelete: function() {
      if (this.selectedItems.length === 0) {
        this.$message.error({message: '请选择要删除的商品', duration: 1800});
        return;
      }
      this.$confirm('确定要批量删除选中的 ' + this.selectedItems.length + ' 个商品吗？此操作不可撤销！', '批量删除确认', {
        type: 'warning',
        confirmButtonText: '确定',
        cancelButtonText: '取消'
      }).then(function() {
        var loading = this.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
        this.$http.post("/apiadmin.php?act=batchdeleteclass", {cids: JSON.stringify(this.selectedItems)}, {emulateJSON: true}).then(function(data) {
          try { loading.close(); } catch(e) {}
          if (data.data.code == 1) {
            this.get(this.row.current_page);
            this.$message.success({message: data.data.msg, duration: 1600});
          } else {
            this.$message.error({message: data.data.msg, duration: 1800});
          }
        }.bind(this), function(){
          try { loading.close(); } catch(e) {}
          this.$message.error({message: '操作失败，请稍后再试', duration: 1800});
        }.bind(this));
      }.bind(this)).catch(function(){});
    },
    batchUpdateStatus: function(status) {
      if (this.selectedItems.length === 0) {
        this.$message.error({message: '请选择要修改状态的商品', duration: 1800});
        return;
      }
      var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
      this.$http.post("/apiadmin.php?act=batchupdatestatus", {cids: JSON.stringify(this.selectedItems), status: status}, {emulateJSON: true}).then(function(data) {
        try { loading.close(); } catch(e) {}
        if (data.data.code == 1) {
          this.get(this.row.current_page);
          this.$message.success({message: data.data.msg, duration: 1600});
        } else {
          this.$message.error({message: data.data.msg, duration: 1800});
        }
      }.bind(this), function(){
        try { loading.close(); } catch(e) {}
        this.$message.error({message: '操作失败，请稍后再试', duration: 1800});
      }.bind(this));
    },
    applyBatchChanges: function() {
      if (this.selectedItems.length === 0) {
        this.$message.error({message: '请选择要修改的商品', duration: 1800});
        return;
      }
      var updates = this.row.data.filter(item => this.selectedItems.includes(item.cid)).map(item => {
        return {
          cid: item.cid,
          newName: item.newName,
          newPrice: item.newPrice,
          newSort: item.newSort,
          newQueryPlat: item.newQueryPlat,
          newDocking: item.newDocking,
          newQueryInterface: item.newQueryInterface,
          newDockingInterface: item.newDockingInterface,
          newDescription: item.newDescription
        };
      });
      var loading = this.$loading({lock:true, text:'正在应用...', background:'rgba(0,0,0,.35)'});
      this.$http.post("/apiadmin.php?act=batchupdatepricesort", {updates: JSON.stringify(updates)}, {emulateJSON: true}).then(function(data) {
        try { loading.close(); } catch(e) {}
        if (data.data.code == 1) {
          this.get(this.row.current_page);
          this.$message.success({message: data.data.msg, duration: 1600});
        } else {
          this.$message.error({message: data.data.msg, duration: 1800});
        }
      }.bind(this), function(){
        try { loading.close(); } catch(e) {}
        this.$message.error({message: '操作失败，请稍后再试', duration: 1800});
      }.bind(this));
    },
    showBatchMoveModal: function() {
      if (this.selectedItems.length === 0) {
        this.$message.error({message: '请选择要移动的商品', duration: 1800});
        return;
      }
      this.updateDialogVisible = false;
      this.addDialogVisible = false;
      this.actionDropdownOpen = false;
      this.batchMoveCategory = '';
      this.batchMoveDialogVisible = true;
    },
    confirmBatchMove: function() {
      var targetCategory = (this.batchMoveCategory !== null && this.batchMoveCategory !== undefined) ? String(this.batchMoveCategory) : '';
      var categoryName = targetCategory === '' ? '无分类' : ((this.options.categories.find(i => String(i.value) === String(targetCategory)) || {}).label || '未知分类');
      this.$confirm('确定要将选中的 ' + this.selectedItems.length + ' 个商品移动到"' + categoryName + '"吗？', '批量移动确认', {
        type: 'warning',
        confirmButtonText: '确定',
        cancelButtonText: '取消'
      }).then(function() {
        var loading = this.$loading({lock:true, text:'正在移动...', background:'rgba(0,0,0,.35)'});
        this.$http.post("/apiadmin.php?act=batchmoveclass", {
          cids: JSON.stringify(this.selectedItems),
          targetCategory: targetCategory
        }, {emulateJSON: true}).then(function(data) {
          try { loading.close(); } catch(e) {}
          if (data.data.code == 1) {
            this.get(this.row.current_page);
            this.batchMoveDialogVisible = false;
            this.$message.success({message: data.data.msg, duration: 1600});
          } else {
            this.$message.error({message: data.data.msg, duration: 1800});
          }
        }.bind(this), function(){
          try { loading.close(); } catch(e) {}
          this.$message.error({message: '操作失败，请稍后再试', duration: 1800});
        }.bind(this));
      }.bind(this)).catch(function(){});
    }
  },
  mounted() {
    this.get(1);
    this.outsideClickHandler = this.handleOutsideClick;
    document.addEventListener('click', this.outsideClickHandler);
  },
  beforeDestroy() {
    if (this.outsideClickHandler) {
      document.removeEventListener('click', this.outsideClickHandler);
    }
    Object.values(this.autoSaveTimers || {}).forEach(timer => clearTimeout(timer));
  }
});
</script><?php 