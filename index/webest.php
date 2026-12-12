<?php
$title='系统设置';
require_once('headiwk.php');
$welcomeTemplateDir = __DIR__ . '/../welcome/templates';
$welcomeTemplates = [];
if (is_dir($welcomeTemplateDir)) {
    foreach (glob($welcomeTemplateDir . '/*.html') ?: [] as $welcomeTemplateFile) {
        $welcomeTemplates[] = basename($welcomeTemplateFile);
    }
    sort($welcomeTemplates, SORT_NATURAL | SORT_FLAG_CASE);
}
$welcomeEnabled = isset($conf['welcome_enabled']) ? (string)$conf['welcome_enabled'] : '0';
$welcomeActiveTemplate = isset($conf['welcome_active_template']) ? basename((string)$conf['welcome_active_template']) : '';
$welcomeOrderUrl = '/get/';
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
?>
<link rel="stylesheet" type="text/css" href="../assets/css/web.css">
<link rel="stylesheet" href="../assets/css/element.css">
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/vue-resource.min.js"></script>
<script src="../assets/js/element.js"></script>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue',Arial,sans-serif;overflow-y:auto;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
*{scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none}
[v-cloak]{display:none!important}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px);overflow:hidden}
.settings-toolbar{display:flex;align-items:center;justify-content:space-between;background:#fff;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:18px 24px;margin:0 0 20px 0;box-shadow:0 10px 30px rgba(15,23,42,.04)}
.real-content-wrapper{padding:0}
.swipe-tabs{position:relative;touch-action:auto}
.page-title{text-align:center;padding:32px 0 20px;border-bottom:1px solid #eceff3;margin-bottom:20px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#636e72;font-size:14px}
.info-section{background:#f8f9fa;color:#333;padding:20px;border-radius:var(--radius-base);margin-bottom:20px;border:1px solid #e9ecef}
.info-section h3{margin:0 0 10px;font-size:18px;font-weight:600;color:#1f2d3d}
.info-section p{margin:0;line-height:1.6;color:#606266}
.config-card{margin-bottom:20px;border-radius:var(--radius-base);box-shadow:0 2px 8px rgba(0,0,0,.1)}
.config-card .el-card__header{background:#f8f9fa;border-bottom:1px solid #e9ecef;padding:14px 20px}
.config-card .el-card__body{padding:0 24px 24px}
.config-tag{margin-left:12px}
.classic-form{padding:4px 0}
.form-group{display:flex;align-items:flex-start;gap:20px;margin:0;padding:18px 0;border-bottom:1px dashed #eff2f7}
.form-group:last-child{border-bottom:none}
.form-group>label{flex:0 0 150px;margin:0;font-size:14px;font-weight:600;color:#303133;text-align:left}
.form-group .col-sm-9{flex:1;padding:0}
.form-group>label,.form-group .col-sm-9{float:none!important}
.form-group input,.form-group textarea,.form-group select{width:100%;border:1px solid #e4e7ed;border-radius:var(--radius-base);padding:10px 12px;font-size:14px;color:#303133;background:#fff;box-shadow:none}
.form-group .layui-textarea{min-height:120px}
.form-group .el-select-mock select{width:100%;height:42px;border-radius:var(--radius-base);border:1px solid #e4e7ed;padding:0 10px}
.weekday-selector{display:flex;flex-wrap:wrap;gap:10px;padding-top:6px}
.weekday-item{cursor:pointer;padding:6px 12px;border-radius:var(--radius-base);border:1px solid #e6e6e6;font-size:13px;display:flex;align-items:center;justify-content:center;min-width:48px;background:#fff;color:#333;transition:all .2s ease}
.weekday-item:hover{border-color:#409eff;background:#f0f7ff}
.weekday-item.active{background:#409eff;border-color:#409eff;color:#fff;box-shadow:0 8px 18px rgba(64,158,255,.25)}
.ai-test-result{background-color:#f8f9fa;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:12px;margin-top:5px}
.test-result-header{color:#495057;margin-bottom:8px;font-size:14px;font-weight:600}
.test-result-content{color:#333;line-height:1.6;white-space:pre-wrap;word-wrap:break-word;background-color:#fff;border:1px solid #dee2e6;border-radius:var(--radius-base);padding:10px;margin-top:5px}
:root{
    --settings-primary:#409eff;
    --settings-success:#67c23a;
    --settings-danger:#f56c6c;
    --settings-warning:#e6a23c;
    --settings-border:#e4e7ed;
    --radius-base:3px;
}
.action-bar{display:flex;align-items:center;justify-content:center;background:#fff;border-top:1px solid #eceff3;padding:20px 0;margin-top:10px}
.el-button{border-radius:var(--radius-base);font-weight:500;box-shadow:0 2px 4px rgba(64,158,255,.08);transition:all .2s ease}
.el-button+.el-button{margin-left:8px}
.el-button{box-shadow:none}
.el-button--primary{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important;color:#000!important}
.el-button--primary:hover,.el-button--primary:focus{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.5)!important;color:#000!important}
.el-button--success{background:rgba(103,194,58,.12)!important;border-color:rgba(103,194,58,.35)!important;color:#000!important}
.el-button--success:hover,.el-button--success:focus{background:rgba(103,194,58,.18)!important;border-color:rgba(103,194,58,.5)!important;color:#000!important}
.el-button--danger{background:rgba(245,108,108,.12)!important;border-color:rgba(245,108,108,.35)!important;color:#000!important}
.el-button--danger:hover,.el-button--danger:focus{background:rgba(245,108,108,.18)!important;border-color:rgba(245,108,108,.5)!important;color:#000!important}
.el-button--warning{background:rgba(230,162,60,.12)!important;border-color:rgba(230,162,60,.35)!important;color:#000!important}
.el-button--warning:hover,.el-button--warning:focus{background:rgba(230,162,60,.18)!important;border-color:rgba(230,162,60,.5)!important;color:#000!important}
.el-button.is-plain{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important;color:#000!important}
.el-button.is-plain:hover,.el-button.is-plain:focus{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.5)!important;color:#000!important}
.el-button--mini{padding:4px 12px;font-size:12px}
.el-button--medium{padding:10px 18px;font-size:14px}
.settings-toolbar{display:flex;align-items:center;justify-content:space-between;background:#fff;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:18px 24px;margin:0 0 20px 0;box-shadow:0 10px 30px rgba(15,23,42,.04)}
.toolbar-info h2{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.toolbar-info p{margin:6px 0 0 0;font-size:13px;color:#6b7280}
.toolbar-actions{display:flex;gap:12px;flex-wrap:wrap}
.toolbar-actions .el-button{min-width:120px}
.tabs-card{display:none}
.floating-save-btn{display:none}
.skeleton-wrapper{display:block;background:#f5f5f5;padding-bottom:40px}
.skeleton-wrapper.is-absolute{position:relative}
.skeleton-wrapper .skeleton-inner{padding:20px}
.skeleton-item{background:#fff;border-radius:var(--radius-base);overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.1)}
.skeleton-wave{position:relative;overflow:hidden;background:#f0f0f0}
.skeleton-wave::after{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.6),transparent);animation:skeleton-loading 1.5s infinite}
@keyframes skeleton-loading{0%{left:-100%}100%{left:100%}}
.skeleton-tabs{height:50px;background:#fff;border-bottom:1px solid #e8e8e8;padding:0 20px;display:flex;align-items:center;gap:20px;margin-bottom:20px}
.skeleton-tab{width:110px;height:20px;border-radius:var(--radius-base)}
.skeleton-form-group{display:flex;align-items:center;margin-bottom:20px;padding:0 20px}
.skeleton-label{width:150px;height:20px;border-radius:var(--radius-base);margin-right:20px;background:#f0f0f0}
.skeleton-input{flex:1;height:36px;border-radius:var(--radius-base);background:#f0f0f0}
.skeleton-textarea{flex:1;height:100px;border-radius:var(--radius-base);background:#f0f0f0}
.skeleton-button{width:160px;height:44px;border-radius:var(--radius-base);background:#409eff;margin:20px 20px 0 auto}
.real-content-wrapper .el-tabs{min-height:calc(100vh - 24px)}
.real-content-wrapper .el-tabs__header{margin:0;background:#fff;border-bottom:1px solid #e8e8e8;padding:0 20px;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:none;-ms-overflow-style:none}
.real-content-wrapper .el-tabs__header::-webkit-scrollbar{display:none;width:0;height:0}
.real-content-wrapper .el-tabs__nav-wrap{background:0 0;border-radius:0;padding:0;overflow:visible}
.real-content-wrapper .el-tabs__nav-scroll{overflow:visible}
.real-content-wrapper .el-tabs__nav{border:none}
.real-content-wrapper .el-tabs__item{color:#666!important;font-weight:500;padding:0 20px;height:50px;line-height:50px;border:none;border-radius:0;transition:color .2s ease}
.real-content-wrapper .el-tabs__item.is-active{color:#409eff!important;background:0 0;border-bottom:2px solid #409eff}
.real-content-wrapper .el-tabs__nav-next,
.real-content-wrapper .el-tabs__nav-prev{display:none}
.real-content-wrapper .el-tabs__content{background:#fff;border-radius:0;padding:20px;min-height:calc(100vh - 120px)}
.real-content-wrapper .el-tab-pane[name="wzpz"] .classic-form{background:#f8f9fa;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:24px;margin-bottom:24px}
.card-muted-text{color:#909399;font-size:13px;margin-top:6px}
.advanced-panel{background:#f8f9fa;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:20px}
.advanced-panel h4{margin:0 0 16px;font-size:16px;font-weight:600;color:#1f2d3d}
.settings-form .input-group{display:flex;align-items:center;gap:10px;width:100%;flex-wrap:wrap}
.settings-form .input-group input{flex:1;min-width:120px}
.settings-form .input-group .input-group-addon{padding:0 12px;background:#f5f7fa;border:1px solid #e4e7ed;border-radius:var(--radius-base);color:#606266;font-size:13px;height:42px;display:flex;align-items:center}
.rule-group{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:10px}
.rule-addon{color:#909399;font-size:13px}
.form-group{flex-wrap:wrap}
.el-select-mock{position:relative;width:100%}
.el-select-mock select{appearance:none;width:100%;border:1px solid var(--settings-border);border-radius:6px;padding:10px 38px 10px 12px;font-size:14px;color:#303133;background:#fff url('data:image/svg+xml;utf8,<svg fill=\"%23666\" height=\"20\" viewBox=\"0 0 24 24\" width=\"20\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M7 10l5 5 5-5z\"/></svg>') no-repeat right 10px center;background-size:16px}
.el-select-mock select:focus{border-color:var(--settings-primary);box-shadow:0 0 0 2px rgba(64,158,255,.12);outline:none}
.rules-table{border:1px solid #eef1f6;border-radius:14px;background:#fff;margin-bottom:16px;padding:18px}
.rules-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}
.rule-card{border:1px solid #ebeff5;border-radius:12px;padding:16px;display:flex;flex-direction:column;gap:14px;box-shadow:0 6px 18px rgba(31,45,61,.03)}
.rule-card-fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.rule-field{display:flex;flex-direction:column;gap:6px}
.rule-field label,.rule-field-title{font-size:12px;color:#909399}
.rule-card-footer{display:flex;align-items:stretch;justify-content:space-between;gap:12px;flex-wrap:wrap}
.rule-summary{flex:1;min-width:160px;background:#f6f9ff;border:1px dashed rgba(64,158,255,.35);border-radius:var(--radius-base);padding:10px 14px;display:flex;flex-direction:column;justify-content:center}
.rule-summary-title{font-size:12px;color:#6b7280;margin:0}
.rule-summary-value{font-size:20px;font-weight:700;color:var(--settings-success);display:flex;align-items:baseline;gap:6px;margin-top:4px}
.rule-summary-value small{font-size:12px;color:#909399;font-weight:400}
.rule-delete{flex-shrink:0;display:flex;align-items:stretch;min-width:120px}
.rule-delete .el-button,
.rule-delete .el-button:focus,
.rule-delete .el-button:active{flex:1;border-radius:var(--radius-base);border:0;background:#ffe7e7;color:#d93025;font-weight:600;height:100%}
.rule-delete .el-button:hover{background:#ffd3d3;color:#c5221f}
.rule-tip{margin:12px 0 0;color:#909399;font-size:12px}
.auto-manage-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}
.auto-panel{border:1px solid #eef1f6;border-radius:var(--radius-base);padding:18px;background:#fff;display:flex;flex-direction:column;min-height:100%}
.auto-panel h4{margin:0 0 14px;font-size:15px;color:#303133}
.auto-fields{display:flex;flex-direction:column;gap:14px;flex:1}
.auto-field{display:flex;flex-direction:column;gap:6px}
.auto-field-label{font-weight:600;font-size:13px;color:#303133;margin-bottom:6px}
.time-range{display:flex;gap:12px;flex-wrap:wrap}
.time-range-item{flex:1;min-width:120px}
.time-range-item label{display:block;font-size:12px;color:#909399;margin-bottom:4px}
.time-range-item .layui-input{width:100%}
.auto-buttons{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px;width:100%;overflow-x:hidden;padding-bottom:4px}
.auto-buttons .el-button{flex:1 0 0;min-width:0;text-align:center;white-space:nowrap}
.form-inline-note{font-size:12px;color:#909399;margin-top:4px}
.auto-log-dialog{background:#0f172a;border-radius:10px;padding:16px;color:#e2e8f0;box-shadow:inset 0 0 0 1px rgba(255,255,255,.05);max-height:60vh;overflow:auto}
.auto-log-dialog pre{margin:0;font-family:'SFMono-Regular','JetBrains Mono',monospace;font-size:13px;line-height:1.6;white-space:pre-wrap}
@media (max-width:768px){
    .settings-toolbar{flex-direction:column;align-items:flex-start;gap:12px}
    .toolbar-actions{width:100%;justify-content:flex-start}
    .form-group{flex-direction:column;gap:12px;padding:16px 0}
    .form-group>label{flex:1 1 auto;width:100%;font-size:13px;text-align:left}
    .form-group .col-sm-9{width:100%}
    .settings-form .input-group{flex-direction:column;align-items:stretch}
    .settings-form .input-group .input-group-addon{width:100%;justify-content:center;height:auto;min-height:38px}
    .rules-table__head,.rules-table__body{grid-template-columns:1fr}
    .rule-cell::before{display:block}
    .rule-actions .el-button{max-width:none}
    .action-bar{padding:16px 0}
}
@media (max-width:1200px){
    .rules-table__head,.rules-table__body{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media (min-width:992px){
    .auto-buttons{justify-content:flex-start}
}

/* 夜间模式适配（不改布局与功能） */
html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}

html.iwk-theme-dark .settings-toolbar{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 10px 30px rgba(0,0,0,.22)}
html.iwk-theme-dark .toolbar-info h2{color:#ffffff}
html.iwk-theme-dark .toolbar-info p{color:#e5e7eb}

html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .page-title h1{color:#ffffff}
html.iwk-theme-dark .page-title p{color:#e5e7eb}

html.iwk-theme-dark .info-section{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10);color:#f3f4f6}
html.iwk-theme-dark .info-section h3{color:#ffffff}
html.iwk-theme-dark .info-section p{color:#e5e7eb}

html.iwk-theme-dark .config-card{box-shadow:0 2px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .config-card .el-card__header{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .config-card .el-card__header span{color:#ffffff}

html.iwk-theme-dark .real-content-wrapper .el-tabs__header{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .real-content-wrapper .el-tabs__item{color:#e5e7eb!important}
html.iwk-theme-dark .real-content-wrapper .el-tabs__item.is-active{color:#ffffff!important;border-bottom-color:rgba(96,165,250,.75)}
html.iwk-theme-dark .real-content-wrapper .el-tabs__content{background:#343a43}

html.iwk-theme-dark .real-content-wrapper .el-tab-pane[name="wzpz"] .classic-form{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .advanced-panel{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .advanced-panel h4{color:#ffffff}

html.iwk-theme-dark .form-group{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .form-group>label{color:#ffffff}
html.iwk-theme-dark .form-group input,html.iwk-theme-dark .form-group textarea,html.iwk-theme-dark .form-group select{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .settings-form .input-group .input-group-addon{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#e5e7eb}
html.iwk-theme-dark .rule-addon,html.iwk-theme-dark .form-inline-note{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .weekday-item{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#e5e7eb}
html.iwk-theme-dark .weekday-item:hover{border-color:rgba(96,165,250,.75);background:rgba(96,165,250,.14)}
html.iwk-theme-dark .weekday-item.active{background:rgba(96,165,250,.22);border-color:rgba(96,165,250,.75);color:#ffffff;box-shadow:none}

html.iwk-theme-dark .ai-test-result{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .test-result-header{color:#ffffff}
html.iwk-theme-dark .test-result-content{background:#2b2f36;border-color:rgba(255,255,255,.12);color:#ffffff}

html.iwk-theme-dark .action-bar{background:#3a404a;border-top-color:rgba(255,255,255,.10)}

/* 夜间模式下按钮文字不应强制为黑色（本页多处用了 !important） */
html.iwk-theme-dark .el-button--primary,
html.iwk-theme-dark .el-button--primary:hover,
html.iwk-theme-dark .el-button--primary:focus,
html.iwk-theme-dark .el-button--success,
html.iwk-theme-dark .el-button--success:hover,
html.iwk-theme-dark .el-button--success:focus,
html.iwk-theme-dark .el-button--danger,
html.iwk-theme-dark .el-button--danger:hover,
html.iwk-theme-dark .el-button--danger:focus,
html.iwk-theme-dark .el-button--warning,
html.iwk-theme-dark .el-button--warning:hover,
html.iwk-theme-dark .el-button--warning:focus,
html.iwk-theme-dark .el-button.is-plain,
html.iwk-theme-dark .el-button.is-plain:hover,
html.iwk-theme-dark .el-button.is-plain:focus{color:#ffffff!important}

html.iwk-theme-dark .el-radio-button__inner{background:rgba(96,165,250,.12)!important;border-color:rgba(96,165,250,.35)!important;color:#ffffff!important;border-radius:var(--radius-base)!important;box-shadow:none!important}
html.iwk-theme-dark .el-radio-button__inner:hover{background:rgba(96,165,250,.18)!important;border-color:rgba(96,165,250,.55)!important}
html.iwk-theme-dark .el-radio-button__orig-radio:checked+.el-radio-button__inner{background:rgba(96,165,250,.22)!important;border-color:rgba(96,165,250,.75)!important;color:#ffffff!important;box-shadow:none!important}
html.iwk-theme-dark .el-radio-group .el-radio-button:first-child .el-radio-button__inner{border-left:1px solid rgba(96,165,250,.35)!important}

html.iwk-theme-dark .smtp-action-btn{background:rgba(96,165,250,.12)!important;border:1px solid rgba(96,165,250,.35)!important;color:#ffffff!important;border-radius:var(--radius-base)!important;box-shadow:none!important;height:auto;line-height:normal;padding:10px 18px}
html.iwk-theme-dark .smtp-action-btn:hover{background:rgba(96,165,250,.18)!important;border-color:rgba(96,165,250,.55)!important;color:#ffffff!important}
html.iwk-theme-dark .smtp-action-btn.smtp-warm{background:rgba(230,162,60,.12)!important;border-color:rgba(230,162,60,.35)!important}
html.iwk-theme-dark .smtp-action-btn.smtp-warm:hover{background:rgba(230,162,60,.18)!important;border-color:rgba(230,162,60,.55)!important}

html.iwk-theme-dark .el-select-mock select{background-color:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;background-image:url('data:image/svg+xml;utf8,<svg fill="%23cbd5e1" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');background-repeat:no-repeat;background-position:right 10px center;background-size:16px}
html.iwk-theme-dark .form-group select{background-repeat:no-repeat;background-position:right 10px center;background-size:16px}
html.iwk-theme-dark .el-select .el-input__inner{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .el-select .el-input__inner:focus{border-color:rgba(96,165,250,.65)}
html.iwk-theme-dark .el-select .el-input__suffix,html.iwk-theme-dark .el-select .el-select__caret{color:rgba(255,255,255,.75)}
html.iwk-theme-dark .el-select-dropdown{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-select-dropdown__item{color:#e5e7eb}
html.iwk-theme-dark .el-select-dropdown__item.hover,html.iwk-theme-dark .el-select-dropdown__item:hover{background:rgba(255,255,255,.08)}

/* 圆角统一为 3px（本页内） */
html.iwk-theme-dark .settings-toolbar,
html.iwk-theme-dark .info-section,
html.iwk-theme-dark .config-card,
html.iwk-theme-dark .real-content-wrapper .el-tabs__header,
html.iwk-theme-dark .real-content-wrapper .el-tabs__content,
html.iwk-theme-dark .real-content-wrapper .el-tab-pane[name="wzpz"] .classic-form,
html.iwk-theme-dark .advanced-panel,
html.iwk-theme-dark .rules-table,
html.iwk-theme-dark .rule-card,
html.iwk-theme-dark .rule-summary,
html.iwk-theme-dark .auto-panel,
html.iwk-theme-dark .ai-test-result,
html.iwk-theme-dark .test-result-content,
html.iwk-theme-dark .weekday-item{border-radius:3px!important}

/* 普通充值赠送规则：夜间泛白修复 */
html.iwk-theme-dark .rules-table{background:#343a43;border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .rule-card{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10);box-shadow:0 6px 18px rgba(0,0,0,.22)}
html.iwk-theme-dark .rule-field label,html.iwk-theme-dark .rule-field-title{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .rule-tip{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .rule-summary{background:rgba(255,255,255,.06);border-color:rgba(96,165,250,.40)}
html.iwk-theme-dark .rule-summary-title{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .rule-summary-value{color:#bbf7d0}
html.iwk-theme-dark .rule-summary-value small{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .rule-delete .el-button,
html.iwk-theme-dark .rule-delete .el-button:focus,
html.iwk-theme-dark .rule-delete .el-button:active{background:rgba(245,108,108,.16);color:#fecaca}
html.iwk-theme-dark .rule-delete .el-button:hover{background:rgba(245,108,108,.22);color:#fecaca}

/* 自动管理配置：夜间白底修复 */
html.iwk-theme-dark .auto-panel{background:#343a43;border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .auto-panel h4{color:#ffffff}
html.iwk-theme-dark .auto-field-label{color:#ffffff}
html.iwk-theme-dark .time-range-item label{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .auto-buttons .el-button{color:#ffffff!important}
html.iwk-theme-dark .auto-log-dialog{background:#2b2f36;color:#e5e7eb;box-shadow:inset 0 0 0 1px rgba(255,255,255,.08)}
html.iwk-theme-dark .auto-panel .layui-input,
html.iwk-theme-dark .auto-panel input,
html.iwk-theme-dark .auto-panel textarea,
html.iwk-theme-dark .auto-panel select{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}
html.iwk-theme-dark .auto-panel .layui-input::placeholder,
html.iwk-theme-dark .auto-panel input::placeholder,
html.iwk-theme-dark .auto-panel textarea::placeholder{color:rgba(255,255,255,.55)!important}
html.iwk-theme-dark .auto-panel .layui-input:focus,
html.iwk-theme-dark .auto-panel input:focus,
html.iwk-theme-dark .auto-panel textarea:focus,
html.iwk-theme-dark .auto-panel select:focus{border-color:rgba(96,165,250,.65)!important;box-shadow:0 0 0 2px rgba(96,165,250,.12)!important;outline:none}
html.iwk-theme-dark .auto-panel .el-select-mock select{background-color:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}

html.iwk-theme-dark .el-message{background:#343a43;border-color:rgba(255,255,255,.10)}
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
</style>
<div class="app-content-body">
    <div class="help-card">
        <div id="settingsApp">
            <div class="real-content-wrapper">
                <form class="settings-form devform" id="form-web" @submit.prevent>
                    <input type="hidden" name="welcome_order_url" value="/get/">
                    <el-tabs v-model="activeTab" @tab-click="handleTabClick" class="swipe-tabs">
                        <el-tab-pane label="网站配置" name="wzpz">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">站点名字</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="sitename" value="<?=$conf['sitename']?>" placeholder="请输入站点名字" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SEO关键词</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="keywords" value="<?=$conf['keywords']?>" placeholder="请输入SEO关键词" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SEO介绍</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="description" value="<?=$conf['description']?>" placeholder="请输入SEO介绍" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">主页LOGO地址</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="logo" value="<?=$conf['logo']?>" placeholder="请输入logo地址" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否开启水印</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="sykg" lay-verify="required">
                                                <option value="1" <?php if($conf['sykg']==1){ echo 'selected';}?>>允许</option>
                                                <option value="0" <?php if($conf['sykg']==0){ echo 'selected';}?>>拒绝</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">调试模式</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="debug_mode" lay-verify="required">
                                                <option value="1" <?php if(!empty($conf['debug_mode'])){ echo 'selected';}?>>开启（允许F12）</option>
                                                <option value="0" <?php if(empty($conf['debug_mode'])){ echo 'selected';}?>>关闭（禁止F12）</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">欢迎页</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="welcome_enabled">
                                                <option value="1" <?php echo $welcomeEnabled === '1' ? 'selected' : ''; ?>>开启</option>
                                                <option value="0" <?php echo $welcomeEnabled === '1' ? '' : 'selected'; ?>>关闭</option>
                                            </select>
                                        </div>
                                        <small class="text-muted">开启后访问网站根地址时显示欢迎页。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">欢迎页模板</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="welcome_active_template">
                                                <option value="" <?php echo $welcomeActiveTemplate === '' ? 'selected' : ''; ?>>请选择模板</option>
                                                <?php foreach ($welcomeTemplates as $welcomeTemplate): ?>
                                                <option value="<?=htmlspecialchars($welcomeTemplate, ENT_QUOTES, 'UTF-8')?>" <?php echo $welcomeActiveTemplate === $welcomeTemplate ? 'selected' : ''; ?>><?=htmlspecialchars($welcomeTemplate, ENT_QUOTES, 'UTF-8')?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <small class="text-muted">模板目录：welcome/templates/。需先开启欢迎页才会显示。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">滚动公告</label>
                                    <div class="col-sm-9">
                                        <textarea name="scroll_notice" class="layui-textarea" rows="5" placeholder="每行一条滚动公告，用换行分隔（显示时自动转换为空格间隔）"><?=$conf['scroll_notice']?></textarea>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="赠送活动" name="zshd">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">活动总开关</label>
                                    <div class="col-sm-9">
                                        <el-radio-group v-model="config.recharge_activity_switch" size="small">
                                            <el-radio-button :label="1">开启</el-radio-button>
                                            <el-radio-button :label="0">关闭</el-radio-button>
                                        </el-radio-group>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">活动开启星期</label>
                                    <div class="col-sm-9">
                                        <div class="weekday-selector">
                                            <label v-for="(dayName, dayVal) in weekList"
                                                   class="weekday-item"
                                                   :class="config.recharge_activity_days_arr.includes(dayVal.toString()) ? 'active' : ''">
                                                <input type="checkbox" :value="dayVal" v-model="config.recharge_activity_days_arr" style="display:none;">
                                                <span>{{dayName}}</span>
                                                <i class="layui-icon" :class="config.recharge_activity_days_arr.includes(dayVal.toString()) ? 'layui-icon-ok' : ''" style="margin-left:6px;font-size:12px;"></i>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">活动倍率范围</label>
                                    <div class="col-sm-9">
                                        <el-input-number v-model="config.rate_min" :min="1" :step="0.1" controls-position="right" :precision="1"></el-input-number>
                                        <span style="margin:0 8px;color:#909399;">至</span>
                                        <el-input-number v-model="config.rate_max" :min="1" :step="0.1" controls-position="right" :precision="1"></el-input-number>
                                        <small class="text-muted">活动期间按此范围随机倍率赠送（例：1.1~1.7倍，充值100元可能送10~70元）</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">活动最低参与金额</label>
                                    <div class="col-sm-9">
                                        <el-input-number v-model="config.recharge_activity_min_money" :min="1" :step="1" controls-position="right"></el-input-number>
                                        <small class="text-muted">充值金额需大于等于此值才参与活动赠送</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">普通充值赠送规则</label>
                                    <div class="col-sm-9">
                                        <div class="rules-table">
                                            <div class="rules-list">
                                                <div class="rule-card" v-for="(rule, idx) in config.normal_rules_list" :key="'normal-'+idx">
                                                    <div class="rule-card-fields">
                                                        <div class="rule-field">
                                                            <label>充值档位（元）</label>
                                                            <el-input-number v-model="rule.money" :min="1" :step="1" controls-position="right"></el-input-number>
                                                        </div>
                                                        <div class="rule-field">
                                                            <label>赠送比例（%）</label>
                                                            <el-input-number v-model="rule.rate" :min="0" :step="0.01" :precision="2" controls-position="right"></el-input-number>
                                                        </div>
                                                    </div>
                                                    <div class="rule-card-footer">
                                                        <div class="rule-summary">
                                                            <p class="rule-summary-title">预估赠送</p>
                                                            <div class="rule-summary-value">
                                                                {{ (rule.money * rule.rate).toFixed(2) }}
                                                                <small>元</small>
                                                            </div>
                                                        </div>
                                                        <div class="rule-delete">
                                                            <el-button type="danger" size="mini" plain @click="removeNormalRule(idx)">删除</el-button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <el-button type="success" size="mini" plain icon="el-icon-plus" @click="addNormalRule">新增规则</el-button>
                                        <p class="rule-tip">非活动日按“充值满X元送Y%”规则计算赠送（例：充值50元，赠送15%=7.5元）。</p>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="代理配置" name="dlpz">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否开启上级迁移功能</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="sjqykg" lay-verify="required">
                                                <option value="1" <?php if($conf['sjqykg']==1){ echo 'selected';}?>>开启</option>
                                                <option value="0" <?php if($conf['sjqykg']==0){ echo 'selected';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否允许邀请码注册</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="user_yqzc" lay-verify="required">
                                                <option value="1" <?php if($conf['user_yqzc']==1){ echo 'selected';}?>>允许</option>
                                                <option value="0" <?php if($conf['user_yqzc']==0){ echo 'selected';}?>>拒绝</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否允许后台开户</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="user_htkh" lay-verify="required">
                                                <option value="1" <?php if($conf['user_htkh']==1){ echo 'selected';}?>>允许</option>
                                                <option value="0" <?php if($conf['user_htkh']==0){ echo 'selected';}?>>拒绝</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">后台开户开户费用</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="user_ktmoney" value="<?=$conf['user_ktmoney']?>" placeholder="" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">跨户充值最低余额要求</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="0.01" min="0" class="layui-input" name="khcz_min_money" value="<?=$conf['khcz_min_money'] ?? 450?>" placeholder="设置跨户充值功能的最低余额要求" required>
                                        <small class="text-muted">代理余额需达到此金额才能使用跨户充值功能（单位：元）。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">跨户充值最低金额</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="0.01" min="1" class="layui-input" name="khcz_min_amount" value="<?=$conf['khcz_min_amount'] ?? 20?>" placeholder="设置单次跨户充值的最低金额" required>
                                        <small class="text-muted">单次跨户充值的最低金额限制（单位：元）。</small>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="支付配置" name="zfpz">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">最低充值</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="zdpay" value="<?=$conf['zdpay']?>" placeholder="请输入最低充值金额" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否开启微信支付</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="is_wxpay" lay-verify="required">
                                                <option value="1" <?php if($conf['is_wxpay']==1){ echo 'selected';}?>>开启</option>
                                                <option value="0" <?php if($conf['is_wxpay']==0){ echo 'selected';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否开启支付宝支付</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="is_alipay" lay-verify="required">
                                                <option value="1" <?php if($conf['is_alipay']==1){ echo 'selected';}?>>开启</option>
                                                <option value="0" <?php if($conf['is_alipay']==0){ echo 'selected';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">易支付API</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="epay_api" value="<?=$conf['epay_api']?>" placeholder="推荐支付：www.euzhifu.com" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">商户ID</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui输入" name="epay_pid" value="<?=$conf['epay_pid']?>" placeholder="请输入你的商户ID" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">商户KEY</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui输入" name="epay_key" value="<?=$conf['epay_key']?>" placeholder="请输入你的商户KEY" required>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="api调用本站配置" name="ckpz">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">是否开启API调用功能</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="settings" lay-verify="required">
                                                <option value="1" <?php if($conf['settings']==1){ echo 'selected';}?>>开启API调用</option>
                                                <option value="0" <?php if($conf['settings']==0){ echo 'selected';}?>>关闭API调用</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">chadan2接口请求自动同步概率</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="api_tongb" value="<?=$conf['api_tongb']?>" placeholder="输入1代表每次都请求上游一次，10代表同步概率为1/10，推荐2、3" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">API调用扣费限制(单位:%)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="api_proportion" value="<?=$conf['api_proportion']?>" placeholder="请输入API调用比例扣费限制比例（单位：%）" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">API查课余额限制(单位:元)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="api_ck" value="<?=$conf['api_ck']?>" placeholder="请输入API查课余额限制金额" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">API下单余额限制(单位:元)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="api_xd" value="<?=$conf['api_xd']?>" placeholder="请输入API下单余额限制金额" required>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="SMTP邮件配置" name="smtppz">
                            <div class="classic-form">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SMTP主机</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="smtp_host" value="<?=$conf['smtp_host']?>" placeholder="例如：smtp.qq.com">
                                        <small class="text-muted">邮件服务商的SMTP服务器地址。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SMTP端口</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="layui-input" name="smtp_port" value="<?=$conf['smtp_port']?>" placeholder="465">
                                        <small class="text-muted">通常SSL使用465，TLS使用587。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">加密方式</label>
                                    <div class="col-sm-9">
                                        <div class="el-select-mock">
                                            <select name="smtp_secure" lay-verify="required">
                                                <option value="ssl" <?php if($conf['smtp_secure']=='ssl'){ echo 'selected';}?>>SSL</option>
                                                <option value="tls" <?php if($conf['smtp_secure']=='tls'){ echo 'selected';}?>>TLS</option>
                                            </select>
                                        </div>
                                        <small class="text-muted">选择与端口号对应的加密方式。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SMTP用户名</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="smtp_user" value="<?=$conf['smtp_user']?>" placeholder="发送邮件的邮箱地址">
                                        <small class="text-muted">用于SMTP认证的邮箱地址。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">SMTP密码</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="layui-input" name="smtp_pass" value="<?=$conf['smtp_pass']?>" placeholder="邮箱密码或授权码">
                                        <small class="text-muted">邮箱密码或第三方应用授权码（推荐使用授权码）。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">发件人邮箱</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="layui-input" name="smtp_from" value="<?=$conf['smtp_from']?>" placeholder="发件人邮箱地址">
                                        <small class="text-muted">收件人看到的发件人邮箱地址。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">发件人名称</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="layui-input" name="smtp_from_name" value="<?=$conf['smtp_from_name']?>" placeholder="发件人显示名称">
                                        <small class="text-muted">收件人看到的发件人名称。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">测试邮箱</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="layui-input" id="smtpTestEmail" placeholder="输入用于测试的邮箱地址">
                                        <small class="text-muted">发送测试邮件到此邮箱以验证配置是否正确。</small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">测试操作</label>
                                    <div class="col-sm-9">
                                        <button type="button" class="layui-btn layui-btn-normal smtp-action-btn" onclick="testSMTP()">
                                            <i class="layui-icon layui-icon-email"></i> 发送测试邮件
                                        </button>
                                        <button type="button" class="layui-btn layui-btn-warm smtp-action-btn smtp-warm" onclick="clearSMTPTest()">
                                            <i class="layui-icon layui-icon-refresh"></i> 清空结果
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">测试结果</label>
                                    <div class="col-sm-9">
                                        <div id="smtpTestResult" class="ai-test-result" style="display:none;">
                                            <div class="test-result-header">
                                                <strong>SMTP测试结果：</strong>
                                            </div>
                                            <div class="test-result-content"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>

                        <el-tab-pane label="自动管理配置" name="autopz">
                            <div class="classic-form">
                                <div class="auto-manage-grid">
                                    <div class="auto-panel">
                                        <h4>自动功能开关</h4>
                                        <div class="auto-fields">
                                            <div class="auto-field">
                                                <span class="auto-field-label">自动封禁功能</span>
                                                <div class="el-select-mock">
                                                    <select name="auto_ban_enabled" lay-verify="required">
                                                        <option value="1" <?php if(($conf['auto_ban_enabled'] ?? 1) == 1){ echo 'selected';}?>>开启</option>
                                                        <option value="0" <?php if(($conf['auto_ban_enabled'] ?? 1) == 0){ echo 'selected';}?>>关闭</option>
                                                    </select>
                                                </div>
                                                <p class="form-inline-note">注册超过24小时且余额≤1的用户将被自动封禁。</p>
                                            </div>
                                            <div class="auto-field">
                                                <span class="auto-field-label">自动删除功能</span>
                                                <div class="el-select-mock">
                                                    <select name="auto_delete_enabled" lay-verify="required">
                                                        <option value="1" <?php if(($conf['auto_delete_enabled'] ?? 1) == 1){ echo 'selected';}?>>开启</option>
                                                        <option value="0" <?php if(($conf['auto_delete_enabled'] ?? 1) == 0){ echo 'selected';}?>>关闭</option>
                                                    </select>
                                                </div>
                                                <p class="form-inline-note">封禁超过72小时且余额≤1的用户会被自动清理。</p>
                                            </div>
                                            <div class="auto-field">
                                                <span class="auto-field-label">自动解封功能</span>
                                                <div class="el-select-mock">
                                                    <select name="auto_unban_enabled" lay-verify="required">
                                                        <option value="1" <?php if(($conf['auto_unban_enabled'] ?? 0) == 1){ echo 'selected';}?>>开启</option>
                                                        <option value="0" <?php if(($conf['auto_unban_enabled'] ?? 0) == 0){ echo 'selected';}?>>关闭</option>
                                                    </select>
                                                </div>
                                                <p class="form-inline-note">余额与总充值均 &gt; 1 的封禁用户将被自动解封。</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="auto-panel">
                                        <h4>执行节奏</h4>
                                        <div class="auto-fields">
                                            <div class="auto-field">
                                                <span class="auto-field-label">执行时间限制（24小时制）</span>
                                                <div class="time-range">
                                                    <div class="time-range-item">
                                                        <label>开始小时</label>
                                                        <input type="number" min="0" max="23" class="layui-input" name="auto_start_hour" value="<?=$conf['auto_start_hour'] ?? 0?>" placeholder="开始小时">
                                                    </div>
                                                    <div class="time-range-item">
                                                        <label>结束小时</label>
                                                        <input type="number" min="0" max="23" class="layui-input" name="auto_end_hour" value="<?=$conf['auto_end_hour'] ?? 5?>" placeholder="结束小时">
                                                    </div>
                                                </div>
                                                <p class="form-inline-note">仅在上述时间段执行自动管理任务。</p>
                                            </div>
                                            <div class="auto-field">
                                                <span class="auto-field-label">执行频率限制</span>
                                                <div class="time-range">
                                                    <div class="time-range-item">
                                                        <label>最小执行间隔（分钟）</label>
                                                        <input type="number" min="1" class="layui-input" name="auto_execute_interval" value="<?=$conf['auto_execute_interval'] ?? 180?>" placeholder="间隔分钟">
                                                    </div>
                                                </div>
                                                <p class="form-inline-note">用于避免频繁执行，建议≥180分钟。</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="auto-panel">
                                        <h4>封禁 / 删除规则</h4>
                                        <div class="auto-fields">
                                            <div class="time-range">
                                                <div class="time-range-item">
                                                    <label>封禁阈值（小时）</label>
                                                    <input type="number" min="1" class="layui-input" name="ban_hours" value="<?=$conf['ban_hours'] ?? 24?>" placeholder="小时">
                                                </div>
                                                <div class="time-range-item">
                                                    <label>删除阈值（小时）</label>
                                                    <input type="number" min="1" class="layui-input" name="delete_hours" value="<?=$conf['delete_hours'] ?? 72?>" placeholder="小时">
                                                </div>
                                            </div>
                                            <div class="auto-field">
                                                <span class="auto-field-label">余额阈值设置</span>
                                                <div class="time-range">
                                                    <div class="time-range-item">
                                                        <label>余额阈值（元）</label>
                                                        <input type="number" step="0.01" min="0" class="layui-input" name="balance_threshold" value="<?=$conf['balance_threshold'] ?? 1?>" placeholder="阈值">
                                                    </div>
                                                </div>
                                                <p class="form-inline-note">余额低于此值的用户将被视为需要封禁或删除。</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="auto-panel">
                                        <h4>高级规则 & 操作</h4>
                                        <div class="auto-fields">
                                            <div class="auto-field">
                                                <span class="auto-field-label">下级代理总充值限制</span>
                                                <div class="time-range">
                                                    <div class="time-range-item">
                                                        <label>最小充值（元）</label>
                                                        <input type="number" step="0.01" min="0" class="layui-input" name="agent_min_recharge" value="<?=$conf['agent_min_recharge'] ?? 0?>" placeholder="最小充值">
                                                    </div>
                                                </div>
                                                <p class="form-inline-note">下级代理总充值低于此金额将被封禁。</p>
                                            </div>
                                            <div class="time-range">
                                                <div class="time-range-item">
                                                    <label>最后上线限制（天）</label>
                                                    <input type="number" min="1" class="layui-input" name="offline_days_limit" value="<?=$conf['offline_days_limit'] ?? 10?>" placeholder="天数">
                                                </div>
                                                <div class="time-range-item">
                                                    <label>注册时长限制（天）</label>
                                                    <input type="number" min="1" class="layui-input" name="register_days_limit" value="<?=$conf['register_days_limit'] ?? 7?>" placeholder="天数">
                                                </div>
                                            </div>
                                            <p class="form-inline-note">超过限制且余额为0的用户会根据规则执行封禁/删除。</p>
                                            <div class="auto-field">
                            <span class="auto-field-label">快捷操作</span>
                            <div class="auto-buttons">
                                <el-button type="primary" @click="openAutoLogsDialog">查看</el-button>
                                <el-button :type="clearConfirm ? 'warning' : 'info'" plain @click="handleClearClick">{{ clearConfirm ? '确认' : '清空' }}</el-button>
                                <el-button :type="executeConfirm ? 'danger' : 'info'" @click="handleExecuteClick">{{ executeConfirm ? '确认' : '执行' }}</el-button>
                            </div>
                            <p class="form-inline-note">“执行”将忽略时间限制，手动运行一次完整流程。</p>
                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </el-tab-pane>
                    </el-tabs>
                    <div class="action-bar">
                        <el-button type="primary" size="medium" icon="el-icon-check" @click="saveAllConfig">保存配置</el-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script>
// 页面加载时记录开始时间
window.pageLoadStartTime = Date.now();

let layuiForm;
layui.use('form', function(){
    layuiForm = layui.form;
    layuiForm.render();
});

new Vue({
    el: "#settingsApp",
        data() {
            return {
                isLoading: true,
                activeTab: 'wzpz',
                executeConfirm: false,
                executeConfirmTimer: null,
                clearConfirm: false,
                clearConfirmTimer: null,
            weekList: {
                '0': '周日',
                '1': '周一',
                '2': '周二',
                '3': '周三',
                '4': '周四',
                '5': '周五',
                '6': '周六'
            },
            config: {
                recharge_activity_switch: 0,
                recharge_activity_days_arr: [],
                rate_min: 1.1,
                rate_max: 1.7,
                recharge_activity_min_money: 10,
                normal_rules_list: [
                    {money: 50, rate: 0.15},
                    {money: 100, rate: 0.3},
                    {money: 500, rate: 0.6},
                    {money: 1000, rate: 0.7}
                ]
            },
            tabOrder: ['wzpz','zshd','dlpz','zfpz','ckpz','smtppz','autopz'],
            swipeCtx: null
        };
    },
    mounted() {
        const minDisplayTime = 500;
        const startTime = Date.now();
        this.getRechargeConfig().finally(() => {
            const elapsedTime = Date.now() - startTime;
            const remainingTime = Math.max(0, minDisplayTime - elapsedTime);
            setTimeout(() => {
                this.isLoading = false;
                this.$nextTick(() => {
                    if(layuiForm) layuiForm.render();
                });
            }, remainingTime);
        });
    },
    methods: {
        openAutoLogsDialog() {
            this.viewAutoLogs(true);
        },
        showLogDialog(content, title = '自动管理日志') {
            this.$alert(
                `<div class="auto-log-dialog"><pre>${content}</pre></div>`,
                title,
                {
                    dangerouslyUseHTMLString: true,
                    confirmButtonText: '关闭',
                    customClass: 'auto-log-alert'
                }
            );
        },
        handleExecuteClick() {
            if (!this.executeConfirm) {
                this.executeConfirm = true;
                if (this.executeConfirmTimer) clearTimeout(this.executeConfirmTimer);
                this.executeConfirmTimer = setTimeout(() => {
                    this.executeConfirm = false;
                    this.executeConfirmTimer = null;
                }, 5000);
            } else {
                if (this.executeConfirmTimer) {
                    clearTimeout(this.executeConfirmTimer);
                    this.executeConfirmTimer = null;
                }
                this.executeConfirm = false;
                this.executeAutoManagement();
            }
        },
        handleClearClick() {
            if (!this.clearConfirm) {
                this.clearConfirm = true;
                if (this.clearConfirmTimer) clearTimeout(this.clearConfirmTimer);
                this.clearConfirmTimer = setTimeout(() => {
                    this.clearConfirm = false;
                    this.clearConfirmTimer = null;
                }, 5000);
            } else {
                if (this.clearConfirmTimer) {
                    clearTimeout(this.clearConfirmTimer);
                    this.clearConfirmTimer = null;
                }
                this.clearConfirm = false;
                this.clearAutoLogs();
            }
        },
        handleTabClick(tab) {
            console.log('切换到标签页:', tab.name);
        },
        initSwipeTabs() {
            if(this.swipeCtx || this.isLoading) return;
            const swipeEl = this.$el.querySelector('.swipe-tabs');
            if(!swipeEl) return;
            let startX = null;
            const threshold = 60;
            const handleSwipe = (diff) => {
                if(Math.abs(diff) < threshold) return;
                this.changeTabByStep(diff < 0 ? 1 : -1);
            };
            const listeners = [];
            const addListener = (target, type, handler, options) => {
                target.addEventListener(type, handler, options);
                listeners.push({target, type, handler, options});
            };
            if(window.PointerEvent){
                const onPointerDown = (e) => {
                    if(e.pointerType === 'mouse' && e.button !== 0) return;
                    startX = e.clientX;
                };
                const onPointerUp = (e) => {
                    if(startX === null) return;
                    const diff = e.clientX - startX;
                    startX = null;
                    handleSwipe(diff);
                };
                const onPointerCancel = () => {
                    startX = null;
                };
                addListener(swipeEl, 'pointerdown', onPointerDown);
                addListener(window, 'pointerup', onPointerUp);
                addListener(window, 'pointercancel', onPointerCancel);
            }else{
                const onTouchStart = (e) => {
                    if(e.touches.length !== 1) return;
                    startX = e.touches[0].clientX;
                };
                const onTouchEnd = (e) => {
                    if(startX === null) return;
                    const diff = e.changedTouches[0].clientX - startX;
                    startX = null;
                    handleSwipe(diff);
                };
                addListener(swipeEl, 'touchstart', onTouchStart, {passive:true});
                addListener(window, 'touchend', onTouchEnd);
                addListener(window, 'touchcancel', onTouchEnd);
            }
            this.swipeCtx = {listeners};
        },
        destroySwipeTabs() {
            if(!this.swipeCtx) return;
            this.swipeCtx.listeners.forEach(({target, type, handler, options}) => {
                target.removeEventListener(type, handler, options);
            });
            this.swipeCtx = null;
        },
        changeTabByStep(step) {
            const index = this.tabOrder.indexOf(this.activeTab);
            if(index === -1) return;
            const nextIndex = index + step;
            if(nextIndex < 0 || nextIndex >= this.tabOrder.length) return;
            this.activeTab = this.tabOrder[nextIndex];
        },
        getRechargeConfig() {
            var _this = this;
            return new Promise((resolve) => {
                _this.$http.post('/apisub.php?act=get_recharge_config', {}, {emulateJSON: true})
                    .then(function(res) {
                        if (res.data.code === 1) {
                            var data = res.data.data;
                            _this.config.recharge_activity_switch = Number(data.recharge_activity_switch) || 0;
                            _this.config.recharge_activity_days_arr = data.recharge_activity_days ? data.recharge_activity_days.split(',') : [];
                            var rateArr = data.recharge_activity_rate ? data.recharge_activity_rate.split(',') : [1.1, 1.7];
                            _this.config.rate_min = parseFloat(rateArr[0]);
                            _this.config.rate_max = parseFloat(rateArr[1]);
                            _this.config.recharge_activity_min_money = parseInt(data.recharge_activity_min_money) || 10;
                            var normalRulesArr = data.recharge_normal_rules_arr || [];
                            _this.config.normal_rules_list = Object.keys(normalRulesArr).map(money => ({
                                money: parseInt(money),
                                rate: parseFloat(normalRulesArr[money])
                            }));
                        }
                    })
                    .catch(function(error) {
                        console.error('获取充值配置失败:', error);
                    })
                    .then(() => {
                        _this.$nextTick(() => {
                            if(layuiForm) layuiForm.render('select');
                        });
                        resolve();
                    });
            });
        },
        addNormalRule() {
            this.config.normal_rules_list.push({money: '', rate: ''});
        },
        removeNormalRule(idx) {
            this.config.normal_rules_list.splice(idx, 1);
        },
        saveRechargeConfig() {
            var _this = this;
            var params = {
                recharge_activity_switch: _this.config.recharge_activity_switch,
                recharge_activity_days: _this.config.recharge_activity_days_arr.join(','),
                recharge_activity_rate: `${_this.config.rate_min},${_this.config.rate_max}`,
                recharge_activity_min_money: _this.config.recharge_activity_min_money,
                recharge_normal_rules: JSON.stringify(
                    _this.config.normal_rules_list.reduce((obj, item) => {
                        obj[item.money] = item.rate;
                        return obj;
                    }, {})
                )
            };
            return this.$http.post('/apisub.php?act=update_recharge_config', params, {emulateJSON: true});
        },
        saveAllConfig() {
            var _this = this;
            var loading = this.$loading({lock:true, text:'正在保存...', background:'rgba(0,0,0,.35)'});
            
            this.saveRechargeConfig()
                .then(() => {
                    return this.$http.post("/apiadmin.php?act=webset", { data: $("#form-web").serialize() }, { emulateJSON: true });
                })
                .then(function(response) {
                    try { loading.close(); } catch(e) {}
                    _this.$message.success({message:'配置修改成功！', duration: 1400});
                    setTimeout(function(){ window.location.reload(); }, 900);
                })
                .catch(function(error) {
                    console.error('保存配置失败:', error);
                    try { loading.close(); } catch(e) {}
                    _this.$message.error({message:'保存失败，请重试', duration: 1800});
                });
        },
        
        // SMTP测试功能
        testSMTP() {
            var testEmail = document.getElementById('smtpTestEmail').value.trim();
            var testResult = document.getElementById('smtpTestResult');
            var testContent = testResult.querySelector('.test-result-content');
            
            if (!testEmail) {
                this.$message.error('请输入测试邮箱地址');
                return;
            }
            
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(testEmail)) {
                this.$message.error('请输入有效的邮箱地址');
                return;
            }
            
            testContent.textContent = '正在测试SMTP，请稍候...';
            testResult.style.display = 'block';
            
            var formData = new FormData();
            formData.append('action', 'test_smtp');
            formData.append('test_email', testEmail);
            
            fetch('smtp.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.code === 1) {
                    testContent.textContent = data.msg || '测试成功，但未收到回复';
                } else {
                    let errorMsg = data.msg;
                    if (data.error) {
                        errorMsg += '\n错误详情：' + data.error;
                    }
                    testContent.textContent = '测试失败：' + errorMsg;
                }
            })
            .catch(error => {
                console.error('SMTP测试失败:', error);
                testContent.textContent = '测试失败：网络错误或服务器异常';
            });
        },
        
        clearSMTPTest() {
            document.getElementById('smtpTestResult').style.display = 'none';
            document.getElementById('smtpTestEmail').value = '';
        },
        
        // 自动管理相关方法
        viewAutoLogs(openDialog = false) {
            fetch('../apisub.php?act=get_auto_logs', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'limit=50'
            })
            .then(response => response.json())
            .then(data => {
                let content = '';
                if (data.code === 1) {
                    const logs = data.data || [];
                    content = logs.length === 0 ? '暂无自动管理日志' : logs.map(log => `[${log.addtime}] ${log.type}: ${log.text}`).join('\n');
                } else {
                    content = '获取日志失败：' + (data.message || '未知错误');
                }
                if (openDialog) {
                    this.showLogDialog(content);
                }
            })
            .catch(error => {
                console.error('获取日志失败:', error);
                if (openDialog) {
                    this.showLogDialog('获取日志失败：网络错误或服务器异常');
                }
            });
        },
        
        clearAutoLogs() {
            if (this.clearConfirmTimer) {
                clearTimeout(this.clearConfirmTimer);
                this.clearConfirmTimer = null;
            }
            this.clearConfirm = false;
            const loadingToast = this.$loading({lock:true, text:'正在清空日志...', background:'rgba(0,0,0,.35)'});
            
            fetch('../apisub.php?act=clear_auto_logs', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.json())
            .then(data => {
                try { loadingToast.close(); } catch(e) {}
                const success = data.code === 1;
                const content = success ? '日志清空成功！' : '清空日志失败：' + (data.message || '未知错误');
                this.showLogDialog(content, '清空日志结果');
                if (success) {
                    this.$message.success({message:'日志清空成功', duration: 1600});
                } else {
                    this.$message.error({message:'清空日志失败', duration: 1800});
                }
            })
            .catch(error => {
                try { loadingToast.close(); } catch(e) {}
                console.error('清空日志失败:', error);
                this.showLogDialog('清空日志失败：网络错误或服务器异常', '清空日志结果');
                this.$message.error({message:'清空日志失败', duration: 1800});
            });
        },
        
        executeAutoManagement() {
            if (this.executeConfirmTimer) {
                clearTimeout(this.executeConfirmTimer);
                this.executeConfirmTimer = null;
            }
            this.executeConfirm = false;
            const loadingToast = this.$loading({lock:true, text:'正在执行自动管理任务...', background:'rgba(0,0,0,.35)'});
            
            fetch('../apisub.php?act=execute_auto_management', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.json())
            .then(data => {
                try { loadingToast.close(); } catch(e) {}
                if (data.code === 1) {
                    var result = data.data || {};
                    var resultText = `自动管理任务执行完成！\n`;
                    resultText += `封禁用户：${result.bannedCount || 0} 个\n`;
                    resultText += `删除用户：${result.deletedCount || 0} 个\n`;
                    resultText += `解封用户：${result.unbannedCount || 0} 个\n`;
                    resultText += `执行时间：${new Date().toLocaleString()}`;
                    
                    this.showLogDialog(resultText, '自动管理结果');
                    this.$message.success({message:'自动管理任务执行完成', duration: 1600});
                } else {
                    const msg = '执行自动管理任务失败：' + (data.message || '未知错误');
                    this.showLogDialog(msg, '自动管理结果');
                    this.$message.error({message:'执行失败', duration: 1800});
                }
            })
            .catch(error => {
                try { loadingToast.close(); } catch(e) {}
                console.error('执行自动管理任务失败:', error);
                this.showLogDialog('执行自动管理任务失败：网络错误或服务器异常', '自动管理结果');
                this.$message.error({message:'执行失败', duration: 1800});
            });
        }
        
    },
    beforeDestroy() {
        this.destroySwipeTabs();
    }
});

// 全局函数，供HTML调用
function getSettingsVue() {
    return document.querySelector('#settingsApp')?.__vue__;
}

function testAI() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.testAI();
    }
}

function clearAITest() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.clearAITest();
    }
}

function testSMTP() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.testSMTP();
    }
}

function clearSMTPTest() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.clearSMTPTest();
    }
}

function viewAutoLogs() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.viewAutoLogs();
    }
}

function clearAutoLogs() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.clearAutoLogs();
    }
}

function executeAutoManagement() {
    var vueInstance = getSettingsVue();
    if (vueInstance) {
        vueInstance.executeAutoManagement();
    }
}
</script>
