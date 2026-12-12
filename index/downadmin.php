<?php
$title = '插件下载管理';
require_once('headiwk.php');
if ($userrow['uid'] != 1) {
    setcookie('admin_token', '', time() - 90000, '/', '', $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}
?>
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#0f172a;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:18px 24px 24px;display:flex;flex-direction:column;gap:18px;overflow:hidden}
.page-header{display:flex;justify-content:space-between;align-items:center;gap:12px;border-bottom:1px solid #e5e7eb;padding-bottom:12px}
.page-header h3{margin:0;font-size:22px;font-weight:600;color:#0f172a}
.page-header span{font-size:14px;color:#94a3b8}
.primary-btn{background:rgba(37,99,235,.12);color:#000;border:1px solid rgba(37,99,235,.35);padding:10px 18px;border-radius:var(--radius-base);font-weight:600;font-size:14px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background-color .2s ease,border-color .2s ease,color .2s ease;box-shadow:none}
.primary-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#000}
.outline-btn{background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:#000;padding:10px 18px;border-radius:var(--radius-base);font-weight:600;font-size:14px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:background-color .2s ease,border-color .2s ease,color .2s ease;box-shadow:none}
.outline-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#000}
.el-button{border-radius:var(--radius-base);font-weight:600;box-shadow:none;transition:background-color .2s ease,border-color .2s ease,color .2s ease}
.el-button--primary{background:rgba(37,99,235,.12)!important;border-color:rgba(37,99,235,.35)!important;color:#000!important}
.el-button--primary:focus,.el-button--primary:hover{background:rgba(37,99,235,.18)!important;border-color:rgba(37,99,235,.5)!important;color:#000!important}
.el-button--default{background:rgba(15,23,42,.06)!important;border-color:rgba(15,23,42,.22)!important;color:#000!important}
.el-button--default:hover,.el-button--default:focus{background:rgba(15,23,42,.12)!important;border-color:rgba(15,23,42,.35)!important;color:#000!important}
.el-button--text{color:#000!important}
.el-button--danger{background:rgba(239,68,68,.12)!important;border-color:rgba(239,68,68,.35)!important;color:#000!important}
.el-button--danger:hover,.el-button--danger:focus{background:rgba(239,68,68,.18)!important;border-color:rgba(239,68,68,.5)!important;color:#000!important}
.el-tag{border-radius:var(--radius-base)}
.el-tag.el-tag--warning{background:rgba(230,162,60,.12)!important;border:1px solid rgba(230,162,60,.35)!important;color:#000!important}
.filter-panel{display:flex;flex-wrap:wrap;gap:12px;padding:0;margin-bottom:4px}
.floating-action{position:fixed;bottom:32px;right:32px;z-index:999}
.floating-action .primary-btn{border-radius:var(--radius-base);padding:14px 22px;box-shadow:none}
.filter-item{flex:1 1 220px;min-width:200px;display:flex;flex-direction:column;gap:6px}
.filter-item{flex:1 1 220px;min-width:200px;display:flex;flex-direction:column;gap:6px}
.filter-inline-group{display:flex;flex:1 1 260px;gap:12px;align-items:flex-end;min-width:220px}
.filter-actions{flex:0 0 auto;display:flex;gap:10px;align-items:flex-end}
.secondary-actions{flex:0 0 auto}
.ghost-btn{background:rgba(15,23,42,.06);color:#000;border:1px solid rgba(15,23,42,.22);padding:10px 18px;border-radius:var(--radius-base);font-weight:600;font-size:14px;cursor:pointer;transition:background-color .2s ease,border-color .2s ease,color .2s ease;box-shadow:none}
.ghost-btn:hover{background:rgba(15,23,42,.12);border-color:rgba(15,23,42,.35);color:#000}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.stat-card{border:1px solid #e5e7eb;border-radius:var(--radius-base);padding:14px 16px;background:linear-gradient(135deg,rgba(241,245,249,.9),#fff)}
.stat-label{font-size:13px;color:#64748b;margin-bottom:6px}
.stat-value{font-size:22px;font-weight:700;color:#1d4ed8}
.table-card{border:1px solid #e5e7eb;border-radius:var(--radius-base);background:#fff;box-shadow:0 12px 30px rgba(15,23,42,.08);padding:0}
.table-wrapper{overflow-x:auto;border-radius:var(--radius-base);scrollbar-width:none;-ms-overflow-style:none}
.table-wrapper::-webkit-scrollbar{display:none}

.custom-table{width:100%;border-collapse:separate;border-spacing:0;background:#fff}
.custom-table thead th{background:#f8fafc;color:#475569;font-weight:600;font-size:13px;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;padding:12px 12px;text-align:left;white-space:nowrap}
.custom-table thead th:first-child{border-left:1px solid #e5e7eb}
.custom-table tbody td{padding:12px 12px;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;color:#0f172a;font-size:13px;vertical-align:middle;background:#fff}
.custom-table tbody tr td:first-child{border-left:1px solid #e5e7eb}
.custom-table tbody tr.is-striped td{background:#fafbfc}
.custom-table tbody tr:hover td{background:#f3f4f6}
.table-empty{padding:18px 16px;text-align:center;color:#94a3b8;background:#fff}
.table-link{color:#2563eb;text-decoration:none;word-break:break-all}
.table-link:hover{color:#1d4ed8;text-decoration:underline}
.points-badge{display:inline-flex;align-items:center;justify-content:center;min-width:64px;padding:6px 10px;border-radius:var(--radius-base);background:rgba(230,162,60,.12);border:1px solid rgba(230,162,60,.35);color:#000;font-weight:600;font-size:12px}
.table-action{border:none;background:transparent;color:#2563eb;font-weight:600;font-size:12px;cursor:pointer;padding:0 6px}
.table-action:hover{color:#1d4ed8}
.table-action-divider{display:inline-block;width:1px;height:12px;background:#e5e7eb;vertical-align:middle;margin:0 6px}
.table-action-danger{color:#f56c6c}
.table-action-danger:hover{color:#ef4444}

.mini-switch{display:inline-flex;align-items:center;gap:8px;cursor:pointer;user-select:none}
.mini-switch input{position:absolute;opacity:0;width:0;height:0}
.mini-switch-track{width:40px;height:20px;border-radius:999px;position:relative;background:rgba(15,23,42,.18);border:1px solid rgba(15,23,42,.22);transition:all .2s ease}
.mini-switch-track::after{content:'';position:absolute;top:2px;left:2px;width:16px;height:16px;border-radius:999px;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.2);transition:all .2s ease}
.mini-switch input:checked + .mini-switch-track{background:rgba(37,99,235,.35);border-color:rgba(37,99,235,.55)}
.mini-switch input:checked + .mini-switch-track::after{transform:translateX(20px)}
.mini-switch-text{font-size:12px;color:#475569}

.el-table__body-wrapper::-webkit-scrollbar,
.el-table__header-wrapper::-webkit-scrollbar,
.el-scrollbar__wrap::-webkit-scrollbar{display:none}
.el-table__body-wrapper,
.el-table__header-wrapper,
.el-scrollbar__wrap{scrollbar-width:none;-ms-overflow-style:none}
.el-table{--el-table-border-color:#e5e7eb;--el-table-header-text-color:#475569;--el-table-header-bg-color:#f8fafc}
.el-switch__label{font-size:12px;color:#475569}
.el-button--text{font-weight:600}
.form-tip{color:#94a3b8;font-size:12px;margin-top:4px;display:inline-block}
.dialog-footer{display:flex;justify-content:flex-end;gap:12px;margin-top:12px}
.dialog-footer .el-button{min-width:96px;border-radius:var(--radius-base)}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .page-header{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .page-header h3{color:#ffffff}
html.iwk-theme-dark .page-header span{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .table-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 12px 30px rgba(0,0,0,.35)}
html.iwk-theme-dark .table-loading{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .custom-table{background:#343a43}
html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10);border-right-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .custom-table thead th:first-child{border-left-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .custom-table tbody td{background:#343a43;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08);border-right-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .custom-table tbody tr td:first-child{border-left-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .custom-table tbody tr.is-striped td{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .custom-table tbody tr:hover td{background:rgba(255,255,255,.08)}
html.iwk-theme-dark .table-empty{background:#343a43;color:rgba(255,255,255,.72)}
html.iwk-theme-dark .table-link{color:#93c5fd}
html.iwk-theme-dark .table-link:hover{color:#bfdbfe}
html.iwk-theme-dark .points-badge{color:#ffffff;background:rgba(230,162,60,.16);border-color:rgba(230,162,60,.35)}
html.iwk-theme-dark .table-action{color:#93c5fd}
html.iwk-theme-dark .table-action:hover{color:#bfdbfe}
html.iwk-theme-dark .table-action-divider{background:rgba(255,255,255,.18)}
html.iwk-theme-dark .table-action-danger{color:#fecaca}
html.iwk-theme-dark .table-action-danger:hover{color:#fca5a5}
html.iwk-theme-dark .mini-switch-track{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.16)}
html.iwk-theme-dark .mini-switch input:checked + .mini-switch-track{background:rgba(96,165,250,.22);border-color:rgba(96,165,250,.55)}
html.iwk-theme-dark .mini-switch-track::after{background:#e5e7eb}
html.iwk-theme-dark .mini-switch-text{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .el-table{--el-table-border-color:rgba(255,255,255,.10);--el-table-header-text-color:#e5e7eb;--el-table-header-bg-color:#3a404a}
html.iwk-theme-dark .el-table th.el-table__cell{background:#3a404a!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-table td.el-table__cell{background:#343a43!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped td.el-table__cell{background:rgba(255,255,255,.06)!important}
html.iwk-theme-dark .el-table--enable-row-hover .el-table__body tr:hover>td.el-table__cell{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table__body tr.el-table__row>td.el-table__cell{background:#343a43!important}
html.iwk-theme-dark .el-table__body tr.hover-row>td.el-table__cell{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table__body tr.current-row>td.el-table__cell{background:rgba(96,165,250,.16)!important}
html.iwk-theme-dark .el-table__body tr.current-row.hover-row>td.el-table__cell{background:rgba(96,165,250,.20)!important}
html.iwk-theme-dark .el-table--enable-row-hover .el-table__body tr:hover>td{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table__body tr:hover>td.el-table__cell{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark #downloadAdminApp .el-table--enable-row-hover .el-table__body tr:hover>td,
html.iwk-theme-dark #downloadAdminApp .el-table__body tr.hover-row>td{background:rgba(255,255,255,.08)!important}

html.iwk-theme-dark .el-table__expanded-cell{background:#2b2f36!important;color:#e5e7eb!important}
html.iwk-theme-dark .el-table__append-wrapper{background:#343a43!important}
html.iwk-theme-dark .el-table th.gutter,
html.iwk-theme-dark .el-table td.gutter{background:#3a404a!important;border-bottom-color:rgba(255,255,255,.10)!important}

html.iwk-theme-dark .table-wrapper{background:#343a43}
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
html.iwk-theme-dark .el-table--border td.el-table__cell,
html.iwk-theme-dark .el-table--border th.el-table__cell,
html.iwk-theme-dark .el-table__fixed-right-patch{border-bottom-color:rgba(255,255,255,.10)!important}

html.iwk-theme-dark .el-table__fixed,
html.iwk-theme-dark .el-table__fixed-right,
html.iwk-theme-dark .el-table__fixed-header-wrapper,
html.iwk-theme-dark .el-table__fixed-body-wrapper{background:#343a43!important}
html.iwk-theme-dark .el-table__fixed-header-wrapper th.el-table__cell{background:#3a404a!important}
html.iwk-theme-dark .el-table__fixed-body-wrapper td.el-table__cell{background:#343a43!important}
html.iwk-theme-dark .el-table__fixed-right::before,
html.iwk-theme-dark .el-table__fixed::before{background-color:rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-table__fixed-body-wrapper tr.hover-row>td.el-table__cell{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table__fixed-body-wrapper tr.current-row>td.el-table__cell{background:rgba(96,165,250,.16)!important}
html.iwk-theme-dark .el-table--enable-row-hover .el-table__fixed-body-wrapper tr:hover>td{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table__fixed-body-wrapper tr:hover>td{background:rgba(255,255,255,.08)!important}
html.iwk-theme-dark .el-table--enable-row-hover .el-table__fixed-body-wrapper tr:hover>td{background:rgba(255,255,255,.08)!important}

html.iwk-theme-dark .el-input__inner,
html.iwk-theme-dark .el-textarea__inner,
html.iwk-theme-dark .el-input-number__decrease,
html.iwk-theme-dark .el-input-number__increase{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}
html.iwk-theme-dark .el-input__inner::placeholder,
html.iwk-theme-dark .el-textarea__inner::placeholder{color:rgba(255,255,255,.55)!important}
html.iwk-theme-dark .el-input__prefix,
html.iwk-theme-dark .el-input__suffix,
html.iwk-theme-dark .el-input__icon{color:rgba(255,255,255,.70)!important}
html.iwk-theme-dark .el-input-number__decrease,
html.iwk-theme-dark .el-input-number__increase{border-color:rgba(255,255,255,.14)!important}

html.iwk-theme-dark .el-input__count,
html.iwk-theme-dark .el-textarea__count{background:#2b2f36!important;color:rgba(255,255,255,.72)!important;border-radius:2px}
html.iwk-theme-dark .el-input__count-inner{background:transparent!important;color:rgba(255,255,255,.72)!important}

html.iwk-theme-dark .el-switch__label{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .form-tip{color:rgba(255,255,255,.65)}

html.iwk-theme-dark .el-dialog{background:#343a43!important}
html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__title{color:#ffffff}
html.iwk-theme-dark .el-dialog__body{color:#e5e7eb}
html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}

html.iwk-theme-dark .el-popconfirm__main{color:#e5e7eb}
html.iwk-theme-dark .el-popover{background:#343a43;border-color:rgba(255,255,255,.10)}

html.iwk-theme-dark .el-message{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-message .el-message__content{color:#e5e7eb}
html.iwk-theme-dark .el-message .el-icon-success{color:#34d399}
html.iwk-theme-dark .el-message .el-icon-error{color:#fca5a5}
html.iwk-theme-dark .el-message .el-icon-warning{color:#fbbf24}
html.iwk-theme-dark .el-message .el-icon-info{color:#93c5fd}

html.iwk-theme-dark .el-message-box{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-message-box__title{color:#ffffff}
html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.80)}
html.iwk-theme-dark .el-message-box__headerbtn .el-message-box__close{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .el-message-box__headerbtn:hover .el-message-box__close{color:#ffffff}

html.iwk-theme-dark .el-loading-mask{background-color:rgba(0,0,0,.45)!important}

html.iwk-theme-dark .el-divider{background-color:rgba(255,255,255,.18)}
html.iwk-theme-dark .el-divider--vertical{background-color:rgba(255,255,255,.18)}
html.iwk-theme-dark .el-table__border-left-patch{background:#3a404a!important}
html.iwk-theme-dark .el-table__fixed-right::before,
html.iwk-theme-dark .el-table__fixed::before{background-color:rgba(255,255,255,.10)}

html.iwk-theme-dark .el-link.el-link--primary{color:#93c5fd}
html.iwk-theme-dark .el-link.el-link--primary:hover{color:#bfdbfe}

/* 夜间模式下按钮/标签文字不应被强制为黑色（本页多处用了 !important） */
html.iwk-theme-dark .primary-btn,
html.iwk-theme-dark .outline-btn,
html.iwk-theme-dark .ghost-btn,
html.iwk-theme-dark .el-button--primary,
html.iwk-theme-dark .el-button--default,
html.iwk-theme-dark .el-button--danger,
html.iwk-theme-dark .el-button--text,
html.iwk-theme-dark .el-tag.el-tag--warning{color:#ffffff!important}
html.iwk-theme-dark .ghost-btn{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.14)}
html.iwk-theme-dark .ghost-btn:hover{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.20)}

@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .page-header{flex-direction:column;align-items:flex-start}
    .filter-item{flex:1 1 100%}
    .filter-inline-group{flex:1 1 100%;flex-wrap:nowrap}
    .filter-inline-group .filter-item{flex:1 1 auto}
    .filter-inline-group .filter-actions{flex:0 0 auto}
    .filter-inline-group .primary-btn{width:100%;justify-content:center}
    .secondary-actions{width:100%;justify-content:space-between}
    .secondary-actions .ghost-btn,
    .secondary-actions .outline-btn{flex:1 1 calc(50% - 6px);justify-content:center}

    #downloadAdminApp .el-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    #downloadAdminApp .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    #downloadAdminApp .el-dialog__footer{padding-top:10px}
    #downloadAdminApp .el-form-item__content{min-width:0}
    #downloadAdminApp .el-input-number{width:100%}

    #downloadAdminApp .el-message-box{width:calc(100% - 24px)!important}
    #downloadAdminApp .el-message-box__btns{display:flex;gap:10px}
    #downloadAdminApp .el-message-box__btns button{flex:1 1 0;min-width:0}

    #downloadAdminApp td.status-cell{white-space:normal}
    #downloadAdminApp td.status-cell .mini-switch{justify-content:center;flex-wrap:wrap;gap:6px}

    #downloadAdminApp td.action-cell{white-space:normal}
    #downloadAdminApp td.action-cell{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:10px}
    #downloadAdminApp td.action-cell .table-action{padding:2px 8px}
    #downloadAdminApp td.action-cell .table-action-divider{display:none}
}

</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="downloadAdminApp">
            <div class="filter-panel">
                <div class="filter-item">
                    <el-input
                        v-model="filters.keyword"
                        placeholder="输入插件名称或简介"
                        clearable
                        prefix-icon="el-icon-search"
                    ></el-input>
                </div>
                <div class="filter-actions secondary-actions">
                    <el-button icon="el-icon-refresh" class="ghost-btn" @click="resetFilters">重置</el-button>
                    <el-button type="primary" icon="el-icon-search" class="primary-btn" @click="fetchResources">搜索</el-button>
                </div>
            </div>

            <div class="table-card">
                <div class="table-wrapper">
                    <div class="table-loading" v-if="loading">加载中...</div>
                    <table class="custom-table" v-else>
                        <thead>
                            <tr>
                                <th style="width:80px;text-align:center;">ID</th>
                                <th style="min-width:160px;">插件名称</th>
                                <th style="min-width:220px;">插件简介</th>
                                <th style="min-width:220px;">下载链接</th>
                                <th style="width:120px;text-align:center;">所需积分</th>
                                <th style="width:140px;text-align:center;">状态</th>
                                <th style="width:180px;text-align:center;">最近更新</th>
                                <th style="width:200px;text-align:center;">操作</th>
                            </tr>
                        </thead>
                        <tbody v-if="resourceList && resourceList.length">
                            <tr v-for="(row, idx) in resourceList" :key="row.id" :class="idx % 2 === 1 ? 'is-striped' : ''">
                                <td style="text-align:center;">{{ row.id }}</td>
                                <td>{{ row.title }}</td>
                                <td>{{ row.description || '无' }}</td>
                                <td>
                                    <a class="table-link" :href="row.file_url" target="_blank">{{ row.file_url }}</a>
                                </td>
                                <td style="text-align:center;">
                                    <span class="points-badge">{{ Number(row.required_points).toFixed(2) }}</span>
                                </td>
                                <td style="text-align:center;" class="status-cell">
                                    <label class="mini-switch">
                                        <input
                                            type="checkbox"
                                            :checked="Number(row.status) === 1"
                                            @change="row.status = $event.target.checked ? 1 : 0; updateStatus(row)"
                                        />
                                        <span class="mini-switch-track"></span>
                                        <span class="mini-switch-text">{{ Number(row.status) === 1 ? '启用' : '禁用' }}</span>
                                    </label>
                                </td>
                                <td style="text-align:center;">{{ row.updated_at }}</td>
                                <td style="text-align:center;" class="action-cell">
                                    <button type="button" class="table-action" @click="openDialog('edit', row)">编辑</button>
                                    <span class="table-action-divider"></span>
                                    <button type="button" class="table-action table-action-danger" @click="confirmDelete(row)">删除</button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td class="table-empty" colspan="8">暂无插件，请点击悬浮按钮新增</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <el-dialog
                :title="dialogMode === 'create' ? '新增插件' : '编辑插件'"
                :visible.sync="dialogVisible"
                width="520px"
                :close-on-click-modal="false"
                destroy-on-close
            >
                <el-form :model="formData" :rules="formRules" ref="resourceForm" label-width="100px">
                    <el-form-item label="插件名称" prop="title">
                        <el-input v-model="formData.title" placeholder="请输入插件名称" maxlength="255" show-word-limit></el-input>
                    </el-form-item>
                    <el-form-item label="插件简介" prop="description">
                        <el-input
                            type="textarea"
                            v-model="formData.description"
                            placeholder="请输入插件简介，支持换行"
                            :rows="3"
                            maxlength="500"
                            show-word-limit
                        ></el-input>
                    </el-form-item>
                    <el-form-item label="下载链接" prop="file_url">
                        <el-input v-model="formData.file_url" placeholder="请输入可访问的下载链接"></el-input>
                        <span class="form-tip">示例： https://example.com/file.zip</span>
                    </el-form-item>
                    <el-form-item label="所需积分" prop="required_points">
                        <el-input-number
                            v-model="formData.required_points"
                            :min="0"
                            :step="1"
                            :precision="2"
                            controls-position="right"
                        ></el-input-number>
                    </el-form-item>
                    <el-form-item label="状态" prop="status">
                        <el-switch
                            v-model="formData.status"
                            :active-value="1"
                            :inactive-value="0"
                            active-text="启用"
                            inactive-text="禁用"
                        ></el-switch>
                    </el-form-item>
                </el-form>
                <div slot="footer" class="dialog-footer dialog-footer-center">
                    <el-button @click="dialogVisible = false">取 消</el-button>
                    <el-button type="primary" :loading="submitLoading" @click="submitForm">保 存</el-button>
                </div>
            </el-dialog>
            <div class="floating-action">
                <button class="primary-btn" @click="openDialog('create')">
                    <i class="el-icon-plus"></i> 新增插件
                </button>
            </div>
</div>

<?php require_once('footer.php'); ?>
<script>
new Vue({
    el: '#downloadAdminApp',
    data() {
        return {
            loading: false,
            submitLoading: false,
            dialogVisible: false,
            dialogMode: 'create',
            resourceList: [],
            filters: {
                keyword: '',
                status: ''
            },
            formData: {
                id: null,
                title: '',
                description: '',
                file_url: '',
                required_points: 0,
                status: 1
            },
            formRules: {
                title: [
                    { required: true, message: '请输入插件名称', trigger: 'blur' }
                ],
                file_url: [
                    { required: true, message: '请输入下载链接', trigger: 'blur' },
                    { type: 'url', message: '请输入正确的URL地址', trigger: ['blur', 'change'] }
                ],
                required_points: [
                    { required: true, message: '请输入所需积分', trigger: 'change' }
                ]
            }
        };
    },
    mounted() {
        this.fetchResources();
    },
    methods: {
        fetchResources() {
            this.loading = true;
            const params = new URLSearchParams();
            params.append('keyword', this.filters.keyword || '');
            params.append('status', this.filters.status !== '' ? this.filters.status : '');
            axios.post('/apisub.php?act=download_resource_admin_list', params)
                .then(({ data }) => {
                    if (Number(data.code) === 1) {
                        const rawList = (data && data.data)
                            ? (Array.isArray(data.data) ? data.data : (Array.isArray(data.data.list) ? data.data.list : []))
                            : [];
                        this.resourceList = rawList.map(item => ({
                            id: Number(item.id),
                            title: item.title || '',
                            description: item.description || '',
                            file_url: item.file_url || '',
                            required_points: Number(item.required_points || 0),
                            status: Number(item.status),
                            updated_at: item.updated_at || item.created_at || ''
                        }));
                    } else {
                        this.$message.error(data.msg || '插件加载失败');
                    }
                })
                .catch(() => {
                    this.$message.error('插件加载失败，请稍后重试');
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        resetFilters() {
            this.filters = { keyword: '', status: '' };
            this.fetchResources();
        },
        openDialog(mode, row = null) {
            this.dialogMode = mode;
            this.dialogVisible = true;
            this.$nextTick(() => {
                if (this.$refs.resourceForm) {
                    this.$refs.resourceForm.resetFields();
                }
                if (mode === 'edit' && row) {
                    this.formData = {
                        id: row.id,
                        title: row.title,
                        description: row.description,
                        file_url: row.file_url,
                        required_points: Number(row.required_points),
                        status: Number(row.status)
                    };
                } else {
                    this.formData = {
                        id: null,
                        title: '',
                        description: '',
                        file_url: '',
                        required_points: 0,
                        status: 1
                    };
                }
            });
        },
        submitForm() {
            if (!this.$refs.resourceForm) return;
            this.$refs.resourceForm.validate((valid) => {
                if (!valid) return;
                this.submitLoading = true;
                const params = new URLSearchParams();
                params.append('title', this.formData.title);
                params.append('description', this.formData.description);
                params.append('file_url', this.formData.file_url);
                params.append('required_points', this.formData.required_points);
                params.append('status', this.formData.status);
                let request;
                if (this.dialogMode === 'create') {
                    request = axios.post('/apisub.php?act=download_resource_create', params);
                } else {
                    params.append('id', this.formData.id);
                    request = axios.post('/apisub.php?act=download_resource_update', params);
                }
                request.then(({ data }) => {
                    if (Number(data.code) === 1) {
                        this.$message.success({ message: (data.msg || '操作成功'), duration: 1600 });
                        this.dialogVisible = false;
                        this.fetchResources();
                    } else {
                        this.$message.error(data.msg || '操作失败，请重试');
                    }
                }).catch(() => {
                    this.$message.error('请求失败，请稍后重试');
                }).finally(() => {
                    this.submitLoading = false;
                });
            });
        },
        updateStatus(row) {
            const params = new URLSearchParams();
            params.append('id', row.id);
            params.append('title', row.title);
            params.append('description', row.description || '');
            params.append('file_url', row.file_url);
            params.append('required_points', row.required_points);
            params.append('status', row.status);
            axios.post('/apisub.php?act=download_resource_update', params)
                .then(({ data }) => {
                    if (Number(data.code) === 1) {
                        this.$message.success({ message: '状态更新成功', duration: 1600 });
                        this.fetchResources();
                    } else {
                        this.$message.error(data.msg || '状态更新失败');
                        row.status = row.status === 1 ? 0 : 1;
                    }
                })
                .catch(() => {
                    this.$message.error('状态更新失败，请稍后重试');
                    row.status = row.status === 1 ? 0 : 1;
                });
        },
        deleteResource(row) {
            const params = new URLSearchParams();
            params.append('id', row.id);
            axios.post('/apisub.php?act=download_resource_delete', params)
                .then(({ data }) => {
                    if (Number(data.code) === 1) {
                        this.$message.success({ message: '删除成功', duration: 1600 });
                        this.fetchResources();
                    } else {
                        this.$message.error(data.msg || '删除失败，请稍后重试');
                    }
                })
                .catch(() => {
                    this.$message.error('删除失败，请稍后重试');
                });
        }
        ,
        confirmDelete(row) {
            this.$confirm('确定删除该插件？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning',
                closeOnClickModal: false
            }).then(() => {
                this.deleteResource(row);
            }).catch(() => {});
        }
    }
});
</script>
