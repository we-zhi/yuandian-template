<?php
$title='货源监控';
include('../confing/iwkmon.php');
if($userrow['uid']!=1){
  setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
  exit("<script language='javascript'>window.location.href='login.php';</script>");
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
  <title>商品监控同步配置</title>
  <link rel="stylesheet" href="../assets/elementplus/element-plus.min.css">
  <script>
  (function () {
    try {
      function applyTheme(mode) {
        var isDark = (mode === 'dark');
        try { document.documentElement.classList.toggle('iwk-theme-dark', isDark); } catch (e) {}
        try {
          if (isDark) {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.documentElement.style.backgroundColor = '#2b2f36';
            if (document.body) document.body.style.backgroundColor = '#2b2f36';
          } else {
            document.documentElement.removeAttribute('data-theme');
            document.documentElement.style.backgroundColor = '';
            if (document.body) document.body.style.backgroundColor = '';
          }
        } catch (e) {}
      }
      applyTheme(localStorage.getItem('iwk_index_theme_mode'));
      window.addEventListener('storage', function (e) {
        try {
          if (e && e.key === 'iwk_index_theme_mode') applyTheme(e.newValue);
        } catch (err) {}
      });
    } catch (e) {}
  })();
  </script>
  <style>
    *::-webkit-scrollbar{
      width:0;
      height:0;
    }
    *{scrollbar-width:none;-ms-overflow-style:none}
    .el-dialog__body,.el-table__body-wrapper,.el-table__fixed-body-wrapper,.el-scrollbar__wrap,.el-select-dropdown__wrap,.el-popover{scrollbar-width:none;-ms-overflow-style:none}
    .el-dialog__body::-webkit-scrollbar,
    .el-table__body-wrapper::-webkit-scrollbar,
    .el-table__fixed-body-wrapper::-webkit-scrollbar,
    .el-scrollbar__wrap::-webkit-scrollbar,
    .el-select-dropdown__wrap::-webkit-scrollbar,
    .el-popover::-webkit-scrollbar{display:none;width:0;height:0}

    body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
    body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}

    .app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
    .help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
    .real-content-wrapper{padding:24px}
    .hero-header{display:flex;justify-content:space-between;align-items:center;gap:12px;background:#f8f9fb;border-bottom:1px solid #eceff3;padding:16px 20px}
    .hero-header h1{margin:0;font-size:22px;font-weight:600;color:#1f2d3d;white-space:nowrap}

    .section-card{margin-top:16px;background:#fff;border:1px solid #eef1f5;border-radius:3px;box-shadow:0 18px 40px rgba(15,23,42,.05);padding:16px}
    .section-title{margin:0 0 12px;font-size:16px;font-weight:600;color:#1f2d3d;display:flex;align-items:center;gap:10px}
    .section-title::before{content:"";display:inline-block;width:4px;height:16px;background:#2563eb;border-radius:2px}

    .switch-group{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
    .switch-item{display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:3px}
    .switch-label{font-size:13px;font-weight:600;color:#374151}

    .input-item{display:flex;align-items:center;gap:10px;margin-top:12px;flex-wrap:wrap}
    .input-label{min-width:120px;font-size:13px;color:#6b7280;font-weight:600}

    .action-buttons{margin-top:14px;display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-end}
    .tips{font-size:12px;color:#94a3b8;margin-top:12px;text-align:center}

    .log-card{margin-top:16px}
    .card-title{font-size:16px;font-weight:600;margin-bottom:12px;color:#2563eb}
    .json-viewer {background:#23272e;color:#eee;font-family:monospace;font-size:13px;line-height:1.7;border-radius:4px;padding:12px;word-break:break-all}
    .json-viewer .key { color:#36c6d3 }
    .json-viewer .string { color:#b6e876 }
    .json-viewer .number { color:#d798e0 }
    .json-viewer .boolean { color:#f6cd46 }
    .json-viewer .null { color:#f6747a }
    .log-remark {color:#999;font-size:12px}
    @media (max-width:900px){.real-content-wrapper{padding:14px}}
    @media (max-width:600px){.real-content-wrapper{padding:10px}.hero-header{padding:14px 16px}.hero-header h1{font-size:18px}.el-table .cell{font-size:12px}}
    .rule-dialog .el-dialog {max-width:95vw;min-width:270px !important;border-radius:10px;}
    @media (max-width:600px){.rule-dialog .el-dialog {width:98vw!important;min-width:0!important;padding:0;}}
    .rule-dialog .el-dialog__body {padding:20px 6px 10px 6px;overflow-x:auto;}
    .skip-rule-table{width:100%;max-width:100%;table-layout:fixed;border-collapse:separate;border-spacing:0 5px}
    .skip-rule-table th{width:96px;text-align:right;vertical-align:middle;font-weight:400;color:#666;padding:4px 8px}
    .skip-rule-table td{padding:4px 6px;}
    .skip-rule-table .el-input-number, .skip-rule-table .el-input, .skip-rule-table .el-select{width:98%;}
    .prefix-rule-tips{color:#999;font-size:13px;margin-bottom:10px}
    .prefix-rule-input-row{display:flex;align-items:center;gap:5px;margin-bottom:6px}
    .replace-link{margin:0 3px;color:#bbb}
    @media (max-width:600px){.skip-rule-table th{font-size:12px;}.prefix-rule-input-row .el-input{font-size:12px;}}
    .rule-dialog .el-dialog__footer{display:flex;justify-content:flex-end;gap:10px;}
    @media (max-width:600px){.rule-dialog .el-dialog__footer{justify-content:center;}}

     :root{
       --tint-primary:#409eff;
       --tint-success:#67c23a;
       --tint-danger:#f56c6c;
       --tint-warning:#e6a23c;
       --tint-info:#909399;
     }

     .el-button{border-radius:3px!important;box-shadow:none!important}
     .el-button--primary{
       background:rgba(64,158,255,.12)!important;
       border:1px solid rgba(64,158,255,.35)!important;
       color:var(--tint-primary)!important;
     }
     .el-button--primary:hover,.el-button--primary:focus{
       background:rgba(64,158,255,.18)!important;
       border-color:rgba(64,158,255,.5)!important;
       color:var(--tint-primary)!important;
     }
     .el-button--success{
       background:rgba(103,194,58,.12)!important;
       border:1px solid rgba(103,194,58,.35)!important;
       color:var(--tint-success)!important;
     }
     .el-button--success:hover,.el-button--success:focus{
       background:rgba(103,194,58,.18)!important;
       border-color:rgba(103,194,58,.5)!important;
       color:var(--tint-success)!important;
     }
     .el-button--danger{
       background:rgba(245,108,108,.12)!important;
       border:1px solid rgba(245,108,108,.35)!important;
       color:var(--tint-danger)!important;
     }
     .el-button--danger:hover,.el-button--danger:focus{
       background:rgba(245,108,108,.18)!important;
       border-color:rgba(245,108,108,.5)!important;
       color:var(--tint-danger)!important;
     }
     .el-button--warning{
       background:rgba(230,162,60,.12)!important;
       border:1px solid rgba(230,162,60,.35)!important;
       color:var(--tint-warning)!important;
     }
     .el-button--warning:hover,.el-button--warning:focus{
       background:rgba(230,162,60,.18)!important;
       border-color:rgba(230,162,60,.5)!important;
       color:var(--tint-warning)!important;
     }
     .el-button--info{
       background:rgba(144,147,153,.12)!important;
       border:1px solid rgba(144,147,153,.35)!important;
       color:var(--tint-info)!important;
     }
     .el-button--info:hover,.el-button--info:focus{
       background:rgba(144,147,153,.18)!important;
       border-color:rgba(144,147,153,.5)!important;
       color:var(--tint-info)!important;
     }
     .el-button--default{
       background:rgba(144,147,153,.12)!important;
       border:1px solid rgba(144,147,153,.35)!important;
       color:var(--tint-info)!important;
     }
     .el-button--default:hover,.el-button--default:focus{
       background:rgba(144,147,153,.18)!important;
       border-color:rgba(144,147,153,.5)!important;
       color:var(--tint-info)!important;
     }
     .el-button--text{background:transparent!important;border-color:transparent!important;color:var(--tint-primary)!important}
     .el-button--text:hover,.el-button--text:focus{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important}

     html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
     html.iwk-theme-dark .app-content-body{background:#2b2f36}
     html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
     html.iwk-theme-dark .hero-header{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
     html.iwk-theme-dark .hero-header h1{color:#ffffff}

     html.iwk-theme-dark .section-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.30)}
     html.iwk-theme-dark .section-title{color:#ffffff}
     html.iwk-theme-dark .switch-item{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
     html.iwk-theme-dark .switch-label{color:#ffffff}
     html.iwk-theme-dark .input-label{color:rgba(255,255,255,.72)}
     html.iwk-theme-dark .tips{color:rgba(255,255,255,.60)}

     html.iwk-theme-dark .el-input__inner,
     html.iwk-theme-dark .el-textarea__inner,
     html.iwk-theme-dark .el-input-number__decrease,
     html.iwk-theme-dark .el-input-number__increase{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}
     html.iwk-theme-dark .el-input__inner::placeholder,
     html.iwk-theme-dark .el-textarea__inner::placeholder{color:rgba(255,255,255,.55)!important}
     html.iwk-theme-dark .el-input__prefix,
     html.iwk-theme-dark .el-input__suffix,
     html.iwk-theme-dark .el-input__icon{color:rgba(255,255,255,.70)!important}

     html.iwk-theme-dark .el-table{background:#343a43!important;color:#e5e7eb!important}
     html.iwk-theme-dark .el-table th.el-table__cell{background:#3a404a!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table td.el-table__cell{background:#343a43!important;color:#e5e7eb!important;border-bottom-color:rgba(255,255,255,.08)!important}
     html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped td.el-table__cell{background:rgba(255,255,255,.06)!important}
     html.iwk-theme-dark .el-table--enable-row-hover .el-table__body tr:hover>td.el-table__cell{background:rgba(255,255,255,.08)!important}
     html.iwk-theme-dark .el-table--border,
     html.iwk-theme-dark .el-table--group{border-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table--border::after,
     html.iwk-theme-dark .el-table--group::after,
     html.iwk-theme-dark .el-table::before{background-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table td.el-table__cell,
     html.iwk-theme-dark .el-table th.el-table__cell{border-right-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table th.gutter,
     html.iwk-theme-dark .el-table td.gutter{background:#3a404a!important;border-bottom-color:rgba(255,255,255,.10)!important}

     html.iwk-theme-dark .el-dialog{background:#343a43!important}
     html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
     html.iwk-theme-dark .el-dialog__title{color:#ffffff}
     html.iwk-theme-dark .el-dialog__body{color:#e5e7eb}
     html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}

     html.iwk-theme-dark .el-select-dropdown{background:#343a43;border:1px solid rgba(255,255,255,.10)}
     html.iwk-theme-dark .el-select-dropdown__item{color:#e5e7eb}
     html.iwk-theme-dark .el-select-dropdown__item.hover,
     html.iwk-theme-dark .el-select-dropdown__item:hover{background:rgba(255,255,255,.08)}
     html.iwk-theme-dark .el-select-dropdown__item.selected{color:#ffffff;font-weight:700}

     html.iwk-theme-dark .el-popover{background:#343a43;border:1px solid rgba(255,255,255,.10);color:#e5e7eb}

     /* 夜间泛白兜底：Element Plus 表格 stripe/hover/空白补丁层 */
     html.iwk-theme-dark .el-table__body-wrapper,
     html.iwk-theme-dark .el-table__header-wrapper,
     html.iwk-theme-dark .el-table__footer-wrapper{background:#343a43!important}
     html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped>td.el-table__cell,
     html.iwk-theme-dark .el-table--striped .el-table__body tr.el-table__row--striped td.el-table__cell{background:rgba(255,255,255,.06)!important}
     html.iwk-theme-dark .el-table__body tr.hover-row>td.el-table__cell,
     html.iwk-theme-dark .el-table--enable-row-hover .el-table__body tr:hover>td.el-table__cell{background:rgba(255,255,255,.08)!important}
     html.iwk-theme-dark .el-table__empty-block{background:#343a43!important}
     html.iwk-theme-dark .el-table__empty-text{color:rgba(255,255,255,.72)!important}
     html.iwk-theme-dark .el-table__border-left-patch,
     html.iwk-theme-dark .el-table__fixed-right-patch{background:#3a404a!important}

     html.iwk-theme-dark .el-table__inner-wrapper,
     html.iwk-theme-dark .el-table__body,
     html.iwk-theme-dark .el-table__header,
     html.iwk-theme-dark .el-table__body-wrapper table,
     html.iwk-theme-dark .el-table__header-wrapper table{background:#343a43!important}

     html.iwk-theme-dark .el-table__fixed,
     html.iwk-theme-dark .el-table__fixed-right,
     html.iwk-theme-dark .el-table__fixed-header-wrapper,
     html.iwk-theme-dark .el-table__fixed-body-wrapper{background:#343a43!important}
     html.iwk-theme-dark .el-table__fixed-right::before,
     html.iwk-theme-dark .el-table__fixed::before{background-color:rgba(255,255,255,.10)!important}

     /* 夜间：输入数字(加减)控件泛白修复 */
     html.iwk-theme-dark .el-input-number,
     html.iwk-theme-dark .el-input-number .el-input__wrapper{background:#2b2f36!important}
     html.iwk-theme-dark .el-input-number__decrease,
     html.iwk-theme-dark .el-input-number__increase{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:rgba(255,255,255,.80)!important}
     html.iwk-theme-dark .el-input-number__decrease:hover,
     html.iwk-theme-dark .el-input-number__increase:hover{background:rgba(255,255,255,.06)!important;color:#ffffff!important}
     html.iwk-theme-dark .el-input-number .el-input__inner{background:transparent!important;color:#ffffff!important}
     html.iwk-theme-dark .el-input-number .el-input__wrapper{box-shadow:0 0 0 1px rgba(255,255,255,.14) inset!important}

     /* 夜间：日志区搜索/下拉/分页控件泛白修复（Element Plus v2） */
     html.iwk-theme-dark .el-select__wrapper,
     html.iwk-theme-dark .el-input__wrapper{background:#2b2f36!important;box-shadow:0 0 0 1px rgba(255,255,255,.14) inset!important}
     html.iwk-theme-dark .el-select__placeholder,
     html.iwk-theme-dark .el-input__inner{color:#ffffff!important}
     html.iwk-theme-dark .el-input-group__append{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important}
     html.iwk-theme-dark .el-pagination__jump,
     html.iwk-theme-dark .el-pagination__total,
     html.iwk-theme-dark .el-pagination__sizes{color:rgba(255,255,255,.72)!important}
     html.iwk-theme-dark .el-pagination__editor,
     html.iwk-theme-dark .el-pagination__editor .el-input__wrapper{background:#2b2f36!important;box-shadow:0 0 0 1px rgba(255,255,255,.14) inset!important}
     html.iwk-theme-dark .el-select-dropdown__wrap{background:#343a43}
     html.iwk-theme-dark .el-popper.is-light{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}

     /* 夜间：表格顶部/底部外框白边兜底 */
     html.iwk-theme-dark .el-table--border,
     html.iwk-theme-dark .el-table--border .el-table__inner-wrapper{border-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table--border .el-table__inner-wrapper{box-shadow:0 0 0 1px rgba(255,255,255,.10) inset!important}
     html.iwk-theme-dark .el-table__header-wrapper{border-bottom:1px solid rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table__body-wrapper{border-bottom:1px solid rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table::before{background-color:rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-table--border::after{background-color:rgba(255,255,255,.10)!important}

     /* 夜间：变更日志搜索框 append 按钮边框白边修复 */
     html.iwk-theme-dark .el-input-group__append .el-button{
       border-radius:3px!important;
       box-shadow:none!important;
       background:rgba(64,158,255,.12)!important;
       border:1px solid rgba(64,158,255,.35)!important;
       color:var(--tint-primary)!important;
     }
     html.iwk-theme-dark .el-input-group__append .el-button:hover,
     html.iwk-theme-dark .el-input-group__append .el-button:focus{
       background:rgba(64,158,255,.18)!important;
       border-color:rgba(64,158,255,.5)!important;
       color:var(--tint-primary)!important;
     }

     /* 夜间：日志区 el-card 白底修复 */
     html.iwk-theme-dark .el-card{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important;box-shadow:0 2px 10px rgba(0,0,0,.28)!important}
     html.iwk-theme-dark .el-card__header{background:#3a404a!important;border-bottom:1px solid rgba(255,255,255,.10)!important;color:#ffffff!important}
     html.iwk-theme-dark .el-card__body{background:#343a43!important;color:#e5e7eb!important}

     /* 夜间：分页背景按钮 */
     html.iwk-theme-dark .el-pagination.is-background .el-pager li,
     html.iwk-theme-dark .el-pagination.is-background .btn-prev,
     html.iwk-theme-dark .el-pagination.is-background .btn-next{background:rgba(255,255,255,.08)!important;color:#e5e7eb!important;border:1px solid rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-pagination.is-background .el-pager li:not(.disabled):hover{background:rgba(255,255,255,.12)!important}
     html.iwk-theme-dark .el-pagination.is-background .el-pager li.active{background:rgba(96,165,250,.22)!important;border-color:rgba(96,165,250,.55)!important;color:#ffffff!important}

     /* 夜间：标签背景 */
     html.iwk-theme-dark .el-tag{border-color:rgba(255,255,255,.12)!important}
     html.iwk-theme-dark .el-tag.el-tag--success{background:rgba(16,185,129,.16)!important;color:#bbf7d0!important;border-color:rgba(16,185,129,.25)!important}
     html.iwk-theme-dark .el-tag.el-tag--danger{background:rgba(248,113,113,.18)!important;color:#fecaca!important;border-color:rgba(248,113,113,.25)!important}
     html.iwk-theme-dark .el-tag.el-tag--warning{background:rgba(245,158,11,.18)!important;color:#fde68a!important;border-color:rgba(245,158,11,.30)!important}
     html.iwk-theme-dark .el-tag.el-tag--info,
     html.iwk-theme-dark .el-tag.el-tag--default{background:rgba(255,255,255,.10)!important;color:rgba(255,255,255,.85)!important;border-color:rgba(255,255,255,.14)!important}

     /* 夜间：页面上下边缘/控件白边/hover 发白 终极兜底 */
     html.iwk-theme-dark,
     html.iwk-theme-dark body{background:#2b2f36!important}
     html.iwk-theme-dark .app-content-body,
     html.iwk-theme-dark .help-card,
     html.iwk-theme-dark .real-content-wrapper{background:#2b2f36!important}

     /* 夜间：Element Plus 全局变量（让默认 hover/active 不再偏白） */
     html.iwk-theme-dark{
       --el-bg-color:#2b2f36;
       --el-bg-color-overlay:#343a43;
       --el-fill-color:#343a43;
       --el-fill-color-light:rgba(255,255,255,.06);
       --el-fill-color-lighter:rgba(255,255,255,.08);
       --el-fill-color-extra-light:rgba(255,255,255,.10);
       --el-border-color:rgba(255,255,255,.14);
       --el-border-color-light:rgba(255,255,255,.12);
       --el-border-color-lighter:rgba(255,255,255,.10);
       --el-text-color-primary:rgba(255,255,255,.92);
       --el-text-color-regular:rgba(255,255,255,.80);
       --el-text-color-secondary:rgba(255,255,255,.66);
       --el-mask-color:rgba(0,0,0,.55);
       --el-color-primary-light-9:rgba(96,165,250,.12);
       --el-color-primary-light-8:rgba(96,165,250,.18);
       --el-color-primary-light-7:rgba(96,165,250,.24);
     }

     /* 夜间：表格最上沿白线（Element Plus 内层 wrapper/伪元素） */
     html.iwk-theme-dark .el-table__inner-wrapper{background:#343a43!important}
     html.iwk-theme-dark .el-table__inner-wrapper::before,
     html.iwk-theme-dark .el-table__inner-wrapper::after{background-color:rgba(255,255,255,.10)!important}

     /* 夜间：Message / MessageBox / Overlay（避免提示框白底） */
     html.iwk-theme-dark .el-overlay{background:rgba(0,0,0,.55)!important}
     html.iwk-theme-dark .el-message{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-message .el-message__content{color:#e5e7eb!important}
     html.iwk-theme-dark .el-message .el-icon-success{color:#34d399!important}
     html.iwk-theme-dark .el-message .el-icon-error{color:#fca5a5!important}
     html.iwk-theme-dark .el-message .el-icon-warning{color:#fbbf24!important}
     html.iwk-theme-dark .el-message .el-icon-info{color:#93c5fd!important}

     html.iwk-theme-dark .el-message-box{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
     html.iwk-theme-dark .el-message-box__title{color:#ffffff!important}
     html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.80)!important}
     html.iwk-theme-dark .el-message-box__headerbtn .el-message-box__close{color:rgba(255,255,255,.72)!important}
     html.iwk-theme-dark .el-message-box__headerbtn:hover .el-message-box__close{color:#ffffff!important}

     /* 夜间：弹窗取消按钮（默认按钮）白底修复 */
     html.iwk-theme-dark .el-button--default,
     html.iwk-theme-dark .el-button--default.is-plain,
     html.iwk-theme-dark .el-message-box__btns .el-button--default{
       background:rgba(255,255,255,.08)!important;
       border-color:rgba(255,255,255,.18)!important;
       color:rgba(255,255,255,.88)!important;
     }
     html.iwk-theme-dark .el-button--default:hover,
     html.iwk-theme-dark .el-button--default:focus,
     html.iwk-theme-dark .el-button--default.is-plain:hover,
     html.iwk-theme-dark .el-button--default.is-plain:focus,
     html.iwk-theme-dark .el-message-box__btns .el-button--default:hover,
     html.iwk-theme-dark .el-message-box__btns .el-button--default:focus{
       background:rgba(255,255,255,.12)!important;
       border-color:rgba(255,255,255,.22)!important;
       color:#ffffff!important;
     }

     /* 夜间：更通用的“取消/默认”按钮兜底（有些场景按钮不带 el-button--default） */
     html.iwk-theme-dark .el-dialog__footer .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info),
     html.iwk-theme-dark .el-message-box__btns .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info){
       background:rgba(255,255,255,.08)!important;
       border-color:rgba(255,255,255,.18)!important;
       color:rgba(255,255,255,.88)!important;
     }
     html.iwk-theme-dark .el-dialog__footer .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info):hover,
     html.iwk-theme-dark .el-dialog__footer .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info):focus,
     html.iwk-theme-dark .el-message-box__btns .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info):hover,
     html.iwk-theme-dark .el-message-box__btns .el-button:not(.el-button--primary):not(.el-button--success):not(.el-button--warning):not(.el-button--danger):not(.el-button--info):focus{
       background:rgba(255,255,255,.12)!important;
       border-color:rgba(255,255,255,.22)!important;
       color:#ffffff!important;
     }

     /* 夜间：输入框/搜索框/append 按钮白边与 focus 白圈 */
     html.iwk-theme-dark .el-input__wrapper,
     html.iwk-theme-dark .el-select__wrapper{
       background:#2b2f36!important;
       box-shadow:0 0 0 1px rgba(255,255,255,.14) inset!important;
     }
     html.iwk-theme-dark .el-input__wrapper.is-focus,
     html.iwk-theme-dark .el-select__wrapper.is-focus{
       box-shadow:0 0 0 1px rgba(96,165,250,.45) inset!important;
     }
     html.iwk-theme-dark .el-input-group__append{
       background:#2b2f36!important;
       border-color:rgba(255,255,255,.14)!important;
       box-shadow:none!important;
     }
     html.iwk-theme-dark .el-input-group__append .el-button{
       box-shadow:none!important;
       outline:none!important;
     }
     html.iwk-theme-dark .el-button:focus,
     html.iwk-theme-dark .el-button:focus-visible{outline:none!important;box-shadow:none!important}

     /* 夜间：plain 按钮 hover 仍发白（含表格内按钮、搜索按钮等） */
     html.iwk-theme-dark .el-button.is-plain:hover,
     html.iwk-theme-dark .el-button.is-plain:focus{
       background:rgba(255,255,255,.08)!important;
       border-color:rgba(255,255,255,.18)!important;
       color:#ffffff!important;
     }
     html.iwk-theme-dark .el-button--info.is-plain:hover,
     html.iwk-theme-dark .el-button--info.is-plain:focus,
     html.iwk-theme-dark .el-button--primary.is-plain:hover,
     html.iwk-theme-dark .el-button--primary.is-plain:focus,
     html.iwk-theme-dark .el-button--warning.is-plain:hover,
     html.iwk-theme-dark .el-button--warning.is-plain:focus,
     html.iwk-theme-dark .el-button--danger.is-plain:hover,
     html.iwk-theme-dark .el-button--danger.is-plain:focus{
       background:rgba(255,255,255,.08)!important;
     }

     /* 夜间：更通用 hover 兜底（避免某些组件走默认浅色 hover） */
     html.iwk-theme-dark .el-table__body tr:hover>td.el-table__cell,
     html.iwk-theme-dark .el-table__body tr.el-table__row:hover>td.el-table__cell,
     html.iwk-theme-dark .el-table__body tr.hover-row>td.el-table__cell{background:rgba(255,255,255,.08)!important}
     html.iwk-theme-dark .el-table__header-wrapper th.el-table__cell:hover{background:#3a404a!important}

     html.iwk-theme-dark .el-button:hover,
     html.iwk-theme-dark .el-button:focus{
       box-shadow:none!important;
       filter:none!important;
     }
     html.iwk-theme-dark .el-button--default:hover,
     html.iwk-theme-dark .el-button--default:focus,
     html.iwk-theme-dark .el-button--info:hover,
     html.iwk-theme-dark .el-button--info:focus{
       background:rgba(255,255,255,.08)!important;
       border-color:rgba(255,255,255,.18)!important;
       color:#ffffff!important;
     }

     html.iwk-theme-dark .el-input__wrapper:hover,
     html.iwk-theme-dark .el-select__wrapper:hover{box-shadow:0 0 0 1px rgba(255,255,255,.18) inset!important}

     /* 夜间：下拉/菜单/弹出层条目 hover（常见“功能选项”发白来源） */
     html.iwk-theme-dark .el-dropdown-menu,
     html.iwk-theme-dark .el-dropdown-menu__item,
     html.iwk-theme-dark .el-menu,
     html.iwk-theme-dark .el-menu-item,
     html.iwk-theme-dark .el-sub-menu__title{background:#343a43!important;color:rgba(255,255,255,.85)!important}
     html.iwk-theme-dark .el-dropdown-menu__item:hover,
     html.iwk-theme-dark .el-dropdown-menu__item:focus,
     html.iwk-theme-dark .el-menu-item:hover,
     html.iwk-theme-dark .el-menu-item:focus,
     html.iwk-theme-dark .el-sub-menu__title:hover,
     html.iwk-theme-dark .el-sub-menu__title:focus{background:rgba(255,255,255,.08)!important;color:#ffffff!important}

     html.iwk-theme-dark .el-popper.is-light,
     html.iwk-theme-dark .el-popper.is-light .el-popper__arrow::before{background:#343a43!important;border-color:rgba(255,255,255,.10)!important}
  </style>
</head>
<body>
<div class="app-content-body">
  <div class="help-card">
    <div id="app" class="real-content-wrapper"></div>
  </div>
</div>
<script src="../assets/elementplus/vue.global.prod.min.js"></script>
<script src="../assets/elementplus/element-plus.full.js"></script>
<script src="../assets/elementplus/axios.min.js"></script>
<script>
const { reactive, createApp, ref, onMounted, computed, watch, nextTick } = Vue;

createApp({
setup() {

const toastSuccess = (msg) => ElementPlus.ElMessage({ type:'success', message: msg || '操作成功', duration: 1600 });
const toastError = (msg) => ElementPlus.ElMessage({ type:'error', message: msg || '操作失败', duration: 1800 });
const toastWarning = (msg) => ElementPlus.ElMessage({ type:'warning', message: msg || '提示', duration: 1800 });
const confirmBox = (message, title) => ElementPlus.ElMessageBox.confirm(
  message,
  title || '确认',
  { confirmButtonText:'确定', cancelButtonText:'取消', type:'warning' }
);

const huoyuans = ref([]);
const config = reactive({
  tskg: 0, sdurl: '', zmsjkg: 0, tbjgkg: 0, tbsmkg: 0, tbsjmc: 0,
  tbztkg: 0, qzdqjg: 0, klsjkg: 0, ltxgjg: 300, hyid: '', qzkg: 0, tgkg: 0
});
const loading=ref(false),saveLoading=ref(false);
const hyListenMap=reactive({}),jgbsMap=reactive({}),
      tggzMap=reactive({}),qzgzMap=reactive({});
const categoryPriceMap = reactive({});
const catPriceDialogVisible = ref(false);
const catPriceDialogHid = ref('');
const catPriceDialogName = ref('');
const catPriceDialogData = ref([]);

// 改造：跳过规则弹窗相关
const skipRuleDialogVisible = ref(false);
const skipRuleDialogHid = ref('');
const skipRuleDialogName = ref('');
const skipRuleDialogTemp = reactive({
  cidListStr:'', cidRangeStart:'', cidRangeEnd:'', fenleiList:[]
});

// 改造：前缀规则弹窗相关
const prefixRuleDialogVisible = ref(false);
const prefixRuleDialogHid = ref('');
const prefixRuleDialogName = ref('');
const prefixRuleDialogTemp = ref([{from:'',to:''}]);

const logLoading=ref(false),logDialog=ref(false),
      logDialogTitle=ref(''),logDialogContent=ref('');
const allLogsRaw=ref([]),logPage=ref(1),logPageSize=ref(15),logTotal=ref(0);
const searchField=ref(''),searchKeyword=ref('');
const searchFieldOptions=[
  {label:'全部',value:''},{label:'货源名称',value:'huoyuan_name'},
  {label:'分类名称',value:'fenlei_name'},
  {label:'商品名称',value:'platform_name'},
  {label:'动作',value:'action'},
  {label:'变更前内容',value:'data_before'},
  {label:'变更后内容',value:'data_after'}
];

const showdocTestLoading = ref(false);

// 前缀替换执行按钮 loading
const prefixExecLoading = ref(false);
function executePrefixReplace() {
  prefixExecLoading.value = true;
  axios.post('/jkjg/jkjg.php?act=execute_prefix_replace', {})
    .then(res => {
      if(res.data.code === 1) {
        toastSuccess(res.data.msg || '前缀替换执行完成');
        fetchLogs();
      } else {
        toastError(res.data.msg || '执行失败');
      }
    })
    .catch(()=>toastError('请求出错'))
    .finally(()=>{ prefixExecLoading.value = false; });
}

function testShowdocUrl(){
  if(!config.sdurl){
    toastWarning('请输入Showdoc推送地址');
    return;
  }
  showdocTestLoading.value = true;
  axios.post('/jkjg/jkjg.php?act=test_showdoc_push', {
    url: config.sdurl
  }).then(res=>{
    if(res.data.code===1){
      toastSuccess('推送成功，请到Showdoc查看通知');
    }else{
      toastError(res.data.msg||'推送失败');
    }
  }).catch(()=>{
    toastError('请求出错');
  }).finally(()=>{
    showdocTestLoading.value = false;
  });
}

function getDialogWidth(){
  const w=window.innerWidth;
  if(w<430)return'96vw';
  if(w<800)return'88vw';
  if(w<1000)return'600px';
  return'440px';
}

function fetchData(){
  loading.value=true;
  axios.get('/jkjg/jkjg.php?act=get_huoyuan_with_fenlei').then(res=>{
    if(res.data.code!==1){toastError(res.data.msg||'获取数据失败');huoyuans.value=[]}
    else{huoyuans.value=res.data.data||[]}
  }).then(()=>axios.get('/jkjg/jkjg.php?act=get_config'))
    .then(res=>{
      if(res?.data?.code===1&&res.data.data){
        config.tskg = +res.data.data.tskg||0;
        config.sdurl = res.data.data.sdurl||'';
        config.zmsjkg = +res.data.data.zmsjkg||0;
        config.tbjgkg = +res.data.data.tbjgkg||0;
        config.tbsmkg = +res.data.data.tbsmkg||0;
        config.tbsjmc = +res.data.data.tbsjmc||0;
        config.tbztkg = +res.data.data.tbztkg||0;
        config.qzdqjg = +res.data.data.qzdqjg||0;
        config.klsjkg = +res.data.data.klsjkg||0;
        config.ltxgjg = +res.data.data.ltxgjg||300;
        config.hyid = res.data.data.hyid||'';
        config.qzkg = +res.data.data.qzkg||0;
        config.tgkg = +res.data.data.tgkg||0;

        const enabled=(config.hyid||'').split(',').filter(Boolean);
        Object.keys(hyListenMap).forEach(k=>delete hyListenMap[k]);
        huoyuans.value.forEach(h=>hyListenMap[h.hid]=enabled.includes(String(h.hid))?1:0);

        const rateObj=res.data.data.huoyuan_price_rate?JSON.parse(res.data.data.huoyuan_price_rate):{};
        Object.keys(jgbsMap).forEach(k=>delete jgbsMap[k]);
        huoyuans.value.forEach(h=>jgbsMap[h.hid]=rateObj[h.hid]!==undefined?rateObj[h.hid]:5);

        // 分类价格配置
        const categoryRateObj = res.data.data.huoyuan_category_price?JSON.parse(res.data.data.huoyuan_category_price):{};
        Object.keys(categoryPriceMap).forEach(k=>delete categoryPriceMap[k]);
        huoyuans.value.forEach(h=>{
          categoryPriceMap[h.hid]=categoryRateObj[h.hid] ? {...categoryRateObj[h.hid]} : {};
        });

        const tgObj=res.data.data.skip_rule?JSON.parse(res.data.data.skip_rule):{};
        Object.keys(tggzMap).forEach(k=>delete tggzMap[k]);
        huoyuans.value.forEach(h=>tggzMap[h.hid]=tgObj[h.hid]||{cidList:[],cidRange:[],fenleiList:[]});

        const qzObj=res.data.data.replace_rule?JSON.parse(res.data.data.replace_rule):{};
        Object.keys(qzgzMap).forEach(k=>delete qzgzMap[k]);
        huoyuans.value.forEach(h=>qzgzMap[h.hid]=Array.isArray(qzObj[h.hid])?qzObj[h.hid]:[]);
      }
    }).finally(()=>loading.value=false);
}

// 分类价格弹窗
function openCatPriceDialog(row) {
  catPriceDialogHid.value = row.hid;
  catPriceDialogName.value = row.name;
  const map = categoryPriceMap[row.hid] || {};
  catPriceDialogData.value = (row.fenlei_list || []).map(f => ({
    fenlei_id: f.fenlei_id,
    fenlei_name: f.fenlei_name,
    rate: map[f.fenlei_id] !== undefined ? map[f.fenlei_id] : (jgbsMap[row.hid] || 1)
  }));
  catPriceDialogVisible.value = true;
}
function saveCatPriceDialog() {
  const hid = catPriceDialogHid.value;
  const list = catPriceDialogData.value;
  const obj = {};
  list.forEach(item => {
    const mainRate = jgbsMap[hid] || 1;
    if (Number(item.rate) !== Number(mainRate)) {
      obj[item.fenlei_id] = Number(item.rate) || 1;
    }
  });
  categoryPriceMap[hid] = obj;
  catPriceDialogVisible.value = false;
}
function hasCategoryCustomPrice(row) {
  const map = categoryPriceMap[row.hid] || {};
  const main = Number(jgbsMap[row.hid] || 1);
  const catArr = (row.fenlei_list || []);
  for (let i=0;i<catArr.length;i++) {
    const f=catArr[i], v=map[f.fenlei_id];
    if (v !== undefined && Number(v)!==main) return true;
  }
  return false;
}

// 跳过规则弹窗
function openSkipRuleDialog(hid) {
  skipRuleDialogHid.value = hid;
  const row = huoyuans.value.find(r=>r.hid==hid);
  skipRuleDialogName.value = row ? row.name : hid;
  // 跳过规则
  const r = tggzMap[hid] || {cidList:[],cidRange:[],fenleiList:[]};
  skipRuleDialogTemp.cidListStr = (r.cidList||[]).join(',');
  skipRuleDialogTemp.cidRangeStart = r.cidRange?.[0] || '';
  skipRuleDialogTemp.cidRangeEnd = r.cidRange?.[1] || '';
  skipRuleDialogTemp.fenleiList = (r.fenleiList || []).map(String);
  skipRuleDialogVisible.value = true;
}
function saveSkipRuleDialog() {
  const hid = skipRuleDialogHid.value;
  const list = (skipRuleDialogTemp.cidListStr || '').split(',')
    .map(s=>s.trim()).filter(v=>v).map(Number).filter(n=>!isNaN(n));
  const start = parseInt(skipRuleDialogTemp.cidRangeStart), end = parseInt(skipRuleDialogTemp.cidRangeEnd);
  const fenlei = skipRuleDialogTemp.fenleiList.map(Number).filter(n=>!isNaN(n));
  tggzMap[hid] = {
    cidList: list,
    cidRange: (!isNaN(start)&&!isNaN(end)&&start<=end)?[start,end]:[],
    fenleiList: fenlei
  };
  skipRuleDialogVisible.value = false;
}
function closeSkipRuleDialog() {
  skipRuleDialogVisible.value = false;
}

// 前缀规则弹窗
function openPrefixRuleDialog(hid) {
  prefixRuleDialogHid.value = hid;
  const row = huoyuans.value.find(r=>r.hid==hid);
  prefixRuleDialogName.value = row ? row.name : hid;
  // 前缀规则
  prefixRuleDialogTemp.value = qzgzMap[hid]?.length ? qzgzMap[hid].map(r=>({...r})) : [{from:'',to:''}];
  prefixRuleDialogVisible.value = true;
}
function addPrefixRuleRow() {
  prefixRuleDialogTemp.value.push({from:'',to:''});
}
function removePrefixRuleRow(idx) {
  if(prefixRuleDialogTemp.value.length === 1) prefixRuleDialogTemp.value = [{from:'',to:''}];
  else prefixRuleDialogTemp.value.splice(idx,1);
}
function savePrefixRuleDialog() {
  const hid = prefixRuleDialogHid.value;
  qzgzMap[hid] = prefixRuleDialogTemp.value.filter(r=>r.from||r.to);
  prefixRuleDialogVisible.value = false;
}
function closePrefixRuleDialog() {
  prefixRuleDialogVisible.value = false;
}

function onClearAllConfig(){
  confirmBox('确定要清空所有配置吗？此操作不可恢复！', '清空确认')
    .then(()=>{
      return axios.post('/jkjg/jkjg.php?act=clear_all_config');
    })
    .then(res=>{
      if(res.data.code==1){
        toastSuccess('已清空所有配置！');
        fetchData();
      }else{
        toastError(res.data.msg||'清空失败');
      }
    })
    .catch(()=>{});
}

function saveConf(){
  const allOff=(
    !config.tskg && !config.tbjgkg && !config.tbsmkg &&
    !config.tbsjmc && !config.tbztkg && !config.qzdqjg &&
    !config.klsjkg && !config.qzkg && !config.tgkg
  );
  saveConfigDo();
}

function buildSaveJSON(){
  const enabled=huoyuans.value.filter(h=>hyListenMap[h.hid]==1).map(h=>h.hid);
  const priceRate={},skip_rule={},replace_rule={},listen={},categoryRate={};
  enabled.forEach(hid=>{
    const rate=Number(jgbsMap[hid]);priceRate[hid]=!isNaN(rate)&&rate>0?rate:1;
    skip_rule[hid]=tggzMap[hid]||{cidList:[],cidRange:[],fenleiList:[]};
    replace_rule[hid]=qzgzMap[hid]?.filter(r=>r.from||r.to)||[];
    categoryRate[hid]=categoryPriceMap[hid]||{};
  });
  huoyuans.value.forEach(h=>listen[h.hid]=hyListenMap[h.hid]||0);
  return{
    hyid: enabled.join(','),
    huoyuan_price_rate: JSON.stringify(priceRate),
    skip_rule: JSON.stringify(skip_rule),
    replace_rule: JSON.stringify(replace_rule),
    huoyuan_listen: JSON.stringify(listen),
    huoyuan_category_price: JSON.stringify(categoryRate),
    tskg: config.tskg,
    sdurl: config.sdurl,
    zmsjkg: config.zmsjkg,
    tbjgkg: config.tbjgkg,
    tbsmkg: config.tbsmkg,
    tbsjmc: config.tbsjmc,
    tbztkg: config.tbztkg,
    qzdqjg: config.qzdqjg,
    klsjkg: config.klsjkg,
    ltxgjg: config.ltxgjg,
    qzkg: config.qzkg,
    tgkg: config.tgkg
  };
}
function saveConfigDo(){
  saveLoading.value=true;
  axios.post('/jkjg/jkjg.php?act=save_config',buildSaveJSON()).then(res=>{
    if(res.data.code==1){toastSuccess('配置保存成功');fetchData()}
    else{toastError(res.data.msg||'保存失败')}
  }).catch(()=>toastError('保存出错')).finally(()=>saveLoading.value=false);
}

function fetchLogs(){
  logLoading.value=true;
  axios.get('/jkjg/jkjg.php?act=get_logs').then(res=>{
    allLogsRaw.value=res.data.code===1?res.data.data||[]:[];
    logPage.value=1;
  }).finally(()=>logLoading.value=false);
}
const logsPaged=computed(()=>{
  let arr=[...allLogsRaw.value];
  if(searchKeyword.value){
    const kw=searchKeyword.value.toLowerCase();
    if(searchField.value){
      arr=arr.filter(r=>String(r[searchField.value]||'').toLowerCase().includes(kw));
    }else{
      arr=arr.filter(r=>['huoyuan_name','fenlei_name','platform_name','action','data_before','data_after']
        .some(k=>String(r[k]||'').toLowerCase().includes(kw)));
    }
  }
  logTotal.value=arr.length;
  const start=(logPage.value-1)*logPageSize.value;
  return arr.slice(start,start+logPageSize.value);
});
function onLogPageChange(p){logPage.value=p}
function onLogPageSizeChange(ps){logPageSize.value=ps;logPage.value=1}
function syntaxHighlight(json){
  if(!json)return'';
  if(typeof json!=='string')json=JSON.stringify(json,null,2);
  return json.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
    .replace(/("(\\u[\da-fA-F]{4}|\\[^u]|[^\\"])*"(?:\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,
      match=>{
        let cls='number';
        if(/^"/.test(match)){cls=/:$/.test(match)?'key':'string'}
        else if(/true|false/.test(match))cls='boolean';
        else if(/null/.test(match))cls='null';
        return`<span class="${cls}">${match}</span>`;
      });
}
function openLogDialog(t,c){logDialogTitle.value=t;logDialogContent.value=c;logDialog.value=true}
function getFenleiListForHid(hid){
  const h=huoyuans.value.find(r=>r.hid==hid);
  return h?(h.fenlei_list||[]).map(f=>({value:String(f.fenlei_id),label:f.fenlei_name})):[];
}
function getFenleiNameById(hid,id){
  const list=getFenleiListForHid(hid);
  const f=list.find(i=>i.value==id);
  return f?f.label:id;
}
onMounted(()=>{fetchData();fetchLogs()});
watch([searchField,searchKeyword],()=>logPage.value=1);

return{
  config,huoyuans,loading,saveLoading,hyListenMap,jgbsMap,tggzMap,qzgzMap,
  catPriceDialogVisible, catPriceDialogHid, catPriceDialogName, catPriceDialogData, openCatPriceDialog, saveCatPriceDialog, hasCategoryCustomPrice,
  categoryPriceMap,
  saveConf,getDialogWidth,logLoading,logDialog,logDialogTitle,logDialogContent,
  logsPaged,logPage,logPageSize,logTotal,searchField,searchKeyword,searchFieldOptions,onLogPageChange,onLogPageSizeChange,syntaxHighlight,openLogDialog,
  getFenleiListForHid,getFenleiNameById,onClearAllConfig,
  showdocTestLoading, testShowdocUrl,
  prefixExecLoading, executePrefixReplace,
  // 新增
  skipRuleDialogVisible, skipRuleDialogHid, skipRuleDialogName, skipRuleDialogTemp,
  openSkipRuleDialog, saveSkipRuleDialog, closeSkipRuleDialog,
  prefixRuleDialogVisible, prefixRuleDialogHid, prefixRuleDialogName, prefixRuleDialogTemp,
  openPrefixRuleDialog, savePrefixRuleDialog, closePrefixRuleDialog, addPrefixRuleRow, removePrefixRuleRow,
};
},
template:`
<div>
    <div class="hero-header"><h1>货源监控</h1></div>

    <div class="section-card">
      <div class="section-title">全局同步参数</div>
      <div class="switch-group">
        <div class="switch-item"><span class="switch-label">推送变更</span>
          <el-switch v-model="config.tskg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">下架180天删除开关</span>
          <el-switch v-model="config.zmsjkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">同步价格开关</span>
          <el-switch v-model="config.tbjgkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">同步说明</span>
          <el-switch v-model="config.tbsmkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">同步商品名称</span>
          <el-switch v-model="config.tbsjmc" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">同步上下架</span>
          <el-switch v-model="config.tbztkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">奸商模式</span>
          <el-switch v-model="config.qzdqjg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item"><span class="switch-label">克隆上架开关</span>
          <el-switch v-model="config.klsjkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item">
          <span class="switch-label">启用前缀替换</span>
          <el-switch v-model="config.qzkg" :active-value="1" :inactive-value="0" />
        </div>
        <div class="switch-item">
          <span class="switch-label">替换前缀</span>
          <el-button
            type="warning"
            :loading="prefixExecLoading"
            @click="executePrefixReplace"
            size="small"
            style="width:50px"
          >执行</el-button>
        </div>
        <div class="switch-item"><span class="switch-label">启用跳过规则</span>
          <el-switch v-model="config.tgkg" :active-value="1" :inactive-value="0" />
        </div>
      </div>
      <div class="input-item" style="margin-top:16px">
        <span class="input-label">监听轮询间隔</span>
        <el-input-number v-model="config.ltxgjg" :step="10" :controls="true"/>
        <span style="margin-left:8px;font-size:13px;color:#909399">秒</span>
      </div>
    </div>

    <div class="section-card">
      <div class="section-title">货源配置</div>
      <el-table :data="huoyuans" border size="medium" row-key="hid" v-loading="loading">
        <el-table-column label="货源ID" prop="hid" width="80" align="center" />
        <el-table-column label="货源名称" prop="name" min-width="60" align="center" />
        <el-table-column label="监听" width="90" align="center">
          <template #default="{row}">
            <el-switch v-model="hyListenMap[row.hid]" :active-value="1" :inactive-value="0"/>
          </template>
        </el-table-column>
        <el-table-column label="价格倍数" width="160" align="center">
          <template #default="{row}">
            <el-input-number v-model="jgbsMap[row.hid]" :step="0.01" :controls="true"
              :disabled="hyListenMap[row.hid]!=1" style="width:120px"/>
          </template>
        </el-table-column>
        <el-table-column label="分类价格" width="110" align="center">
          <template #default="{row}">
            <el-button size="small"
              :type="hasCategoryCustomPrice(row)?'danger':'info'"
              plain
              @click.stop="openCatPriceDialog(row)">
              分类价格
            </el-button>
          </template>
        </el-table-column>
        <!-- 变更部分：两列规则弹窗 -->
        <el-table-column label="跳过规则" width="100" align="center">
          <template #default="{row}">
            <el-button
              size="small"
              type="primary"
              plain
              @click.stop="openSkipRuleDialog(row.hid)"
              :disabled="hyListenMap[row.hid]!=1"
            >跳过规则</el-button>
          </template>
        </el-table-column>
        <el-table-column label="前缀规则" width="100" align="center">
          <template #default="{row}">
            <el-button
              size="small"
              type="warning"
              plain
              @click.stop="openPrefixRuleDialog(row.hid)"
              :disabled="hyListenMap[row.hid]!=1"
            >前缀规则</el-button>
          </template>
        </el-table-column>
        <!-- 原有“跳过分类”和“本地分类”不变 -->
        <el-table-column label="跳过分类" width="120" align="center">
          <template #default="{row}">
            <el-popover placement="bottom" width="220" trigger="click">
              <template #reference><el-button size="small" type="info">查看</el-button></template>
              <div style="max-height:180px;overflow:auto">
                <div v-if="(tggzMap[row.hid]?.fenleiList||[]).length">
                  <div v-for="fid in tggzMap[row.hid].fenleiList" :key="fid">{{getFenleiNameById(row.hid,fid)}}</div>
                </div><div v-else style="color:#bbb">暂无跳过分类</div>
              </div>
            </el-popover>
          </template>
        </el-table-column>
        <el-table-column label="本地分类" width="120" align="center">
          <template #default="{row}">
            <el-popover placement="bottom" width="220" trigger="click">
              <template #reference><el-button size="small" type="info">查看</el-button></template>
              <div style="max-height:180px;overflow:auto">
                <div v-if="(row.fenlei_list||[]).length">
                  <div v-for="f in row.fenlei_list" :key="f.fenlei_id">{{f.fenlei_name}}</div>
                </div><div v-else style="color:#bbb">无</div>
              </div>
            </el-popover>
          </template>
        </el-table-column>
      </el-table>
      <div class="action-buttons">
        <el-button type="primary" size="medium" :loading="saveLoading" @click="saveConf">保存全部配置</el-button>
        <el-button type="danger" size="medium" plain @click="onClearAllConfig">一键清空所有配置</el-button>
      </div>
      <div class="tips">每个货源配置可单独控制监听与参数，监听开关关闭则不会上传配置到同步。</div>
    </div>
  <!-- 分类价格配置弹窗 -->
  <el-dialog
    class="rule-dialog"
    v-model="catPriceDialogVisible"
    :width="getDialogWidth()"
    :title="catPriceDialogName + ' 分类价格配置'"
    append-to-body
    destroy-on-close
    :lock-scroll="false"
  >
    <table class="skip-rule-table">
      <tr v-for="row in catPriceDialogData" :key="row.fenlei_id">
        <th>{{row.fenlei_name}}</th>
        <td>
          <el-input-number v-model="row.rate" :step="0.01" :controls="true" style="width:150px"/>
        </td>
      </tr>
    </table>
    <template #footer>
      <el-button @click="catPriceDialogVisible=false">取消</el-button>
      <el-button type="primary" @click="saveCatPriceDialog">保存</el-button>
    </template>
  </el-dialog>
  <!-- 跳过规则弹窗 -->
  <el-dialog
    class="rule-dialog"
    v-model="skipRuleDialogVisible"
    :width="getDialogWidth()"
    :title="skipRuleDialogName + ' 跳过规则配置'"
    append-to-body
    destroy-on-close
    :lock-scroll="false"
  >
    <div class="section-title" style="margin-top:0">跳过规则</div>
    <table class="skip-rule-table">
      <tr>
        <th>跳过cid</th>
        <td>
          <el-input
            v-model="skipRuleDialogTemp.cidListStr"
            placeholder="如 101,105,110 (逗号分隔)"
            clearable
          />
        </td>
      </tr>
      <tr>
        <th>跳过cid区间</th>
        <td style="display:flex;align-items:center;gap:4px;">
          <el-input-number v-model="skipRuleDialogTemp.cidRangeStart" size="small" :controls="true" style="width:90px" />
          <span style="color:#aaa;font-size:14px;padding:0 4px;">~</span>
          <el-input-number v-model="skipRuleDialogTemp.cidRangeEnd" size="small" :controls="true" style="width:90px" />
          <span style="color:#bbb;font-size:12px;margin-left:6px;">(可留空)</span>
        </td>
      </tr>
      <tr>
        <th>跳过本地分类</th>
        <td>
          <el-select
            v-model="skipRuleDialogTemp.fenleiList"
            multiple
            clearable
            size="small"
            style="width:99%"
            placeholder="选择分类"
          >
            <el-option
              v-for="item in getFenleiListForHid(skipRuleDialogHid)"
              :key="item.value"
              :label="item.label"
              :value="item.value"
            />
          </el-select>
        </td>
      </tr>
    </table>
    <template #footer>
      <el-button @click="closeSkipRuleDialog">取消</el-button>
      <el-button type="primary" @click="saveSkipRuleDialog">保存</el-button>
    </template>
  </el-dialog>
  <!-- 前缀规则弹窗 -->
  <el-dialog
    class="rule-dialog"
    v-model="prefixRuleDialogVisible"
    :width="getDialogWidth()"
    :title="prefixRuleDialogName + ' 前缀规则配置'"
    append-to-body
    destroy-on-close
    :lock-scroll="false"
  >
    <div class="section-title" style="margin-top:0">前缀规则</div>
    <div class="prefix-rule-tips">
      例如：上游名称如“【上游】xxx”，需批量替换为“【本地】xxx”，请填写 <b>【上游】 —— 【本地】</b>
    </div>
    <div>
      <div class="prefix-rule-input-row" v-for="(row,idx) in prefixRuleDialogTemp" :key="idx">
        <el-input v-model="row.from" placeholder="上游前缀" size="small" clearable />
        <span class="replace-link">——</span>
        <el-input v-model="row.to" placeholder="替换为(可留空)" size="small" clearable />
        <el-button icon="el-icon-delete" size="small" type="danger" circle @click="removePrefixRuleRow(idx)" v-if="prefixRuleDialogTemp.length>1"/>
      </div>
      <el-button size="small" icon="el-icon-plus" type="primary" @click="addPrefixRuleRow" style="margin-top:4px">新增规则</el-button>
    </div>
    <template #footer>
      <el-button @click="closePrefixRuleDialog">取消</el-button>
      <el-button type="primary" @click="savePrefixRuleDialog">保存</el-button>
    </template>
  </el-dialog>
<!-- 日志 -->
<div class="log-card">
  <el-card>
    <div class="card-title">变更日志</div>
    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:10px">
      <el-select v-model="searchField" placeholder="选择字段" clearable style="width:130px">
        <el-option v-for="opt in searchFieldOptions" :key="opt.value" :label="opt.label" :value="opt.value"/>
      </el-select>
      <el-input v-model="searchKeyword" placeholder="输入内容搜索" clearable style="width:220px" @keyup.enter.native="logPage=1">
        <template #append><el-button icon="el-icon-search" @click="logPage=1">搜索</el-button></template>
      </el-input>
    </div>
    <el-table :data="logsPaged" border size="small" v-loading="logLoading">
      <el-table-column label="ID" prop="id" width="60" align="center"/>
      <el-table-column label="商品ID" prop="product_id" width="80" align="center"/>
      <el-table-column label="货源名称" prop="huoyuan_name" min-width="120" align="center"/>
      <el-table-column label="分类名称" prop="fenlei_name" min-width="120" align="center"/>
      <el-table-column label="商品名称" prop="platform_name" min-width="120" align="center"/>
      <el-table-column label="动作" prop="action" width="80" align="center"/>
      <el-table-column label="变更前" prop="data_before" min-width="100" align="center" show-overflow-tooltip />
      <el-table-column label="变更后" prop="data_after" min-width="100" align="center" show-overflow-tooltip />
      <el-table-column label="时间" prop="op_time" min-width="150" align="center"/>
      <el-table-column label="备注" width="90" align="center">
        <template #default="{row}">
          <el-button type="primary" link size="small" @click.stop="openLogDialog('备注',row.remark)">查看</el-button>
        </template>
      </el-table-column>
<el-table-column label="推送状态" prop="push_status" width="90" align="center">
  <template #default="{row}">
    <el-tag v-if="row.push_status == 1" type="success" size="small">成功</el-tag>
    <el-tag v-else-if="row.push_status == 0" type="danger" size="small">失败</el-tag>
    <el-tag v-else-if="row.push_status == 2" type="warning" size="small">跳过</el-tag>
    <el-tag v-else-if="row.push_status == 3" type="info" size="small">手动</el-tag>
    <el-tag v-else type="default" size="small">未知</el-tag>
  </template>
</el-table-column>
      <el-table-column label="操作人" prop="operator" min-width="100" align="center"/>
    </el-table>
    <div style="margin-top:14px;text-align:right">
      <el-pagination background layout="prev, pager, next, jumper, ->, total, sizes"
        :total="logTotal" :page-size="logPageSize" :current-page="logPage"
        @current-change="onLogPageChange" @size-change="onLogPageSizeChange"
        :page-sizes="[10,15,20,30,50]"/>
    </div>
  </el-card>
  <el-dialog v-model="logDialog" :title="logDialogTitle" width="350px" append-to-body :lock-scroll="false">
    <div class="json-viewer" v-html="syntaxHighlight(logDialogContent)"></div>
  </el-dialog>
</div>
</div>
`
}).use(ElementPlus).mount('#app');
</script>
</body>
</html>