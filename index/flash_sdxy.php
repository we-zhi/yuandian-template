<?php
$title = '闪电闪动校园';
?>
<script>
 (function () {
   try {
     function applyTheme(mode) {
       var isDark = (String(mode) === 'dark');
       try {
         document.documentElement.classList.toggle('iwk-theme-dark', isDark);
       } catch (e) {}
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

     applyTheme((function () {
       try {
         return localStorage.getItem('iwk_index_theme_mode') || 'light';
       } catch (e) {
         return 'light';
       }
     })());

     window.addEventListener('storage', function (e) {
       try {
         if (e && e.key === 'iwk_index_theme_mode') applyTheme(e.newValue);
       } catch (err) {}
     });
   } catch (e) {}
 })();
</script>
 <link rel="stylesheet" href="/flash/static/element-plus.css" />
 <link rel="stylesheet" href="/flash/static/oneui.min.css" />
 <link rel="stylesheet" href="../assets/iwk/iwk-loading.css">
 <style>
  #pgkeep-page{
    --pg-bg:#f5f5f5;
    --pg-card:#ffffff;
    --pg-card-2:#f6f8fb;
    --pg-border:rgba(15,23,42,.10);
    --pg-text:rgba(15,23,42,.92);
    --pg-muted:rgba(15,23,42,.62);
    --pg-shadow:0 1px 6px rgba(0,0,0,.07);
    --pg-primary:#409eff;
    --pg-success:#67c23a;
    --pg-danger:#f56c6c;
    --pg-warning:#e6a23c;
    --pg-info:#909399;
    --pg-focus:rgba(64,158,255,.18);
  }

  html.iwk-theme-dark #pgkeep-page{
    --pg-bg:#2b2f36;
    --pg-card:#343a43;
    --pg-card-2:#3a404a;
    --pg-border:rgba(255,255,255,.12);
    --pg-text:rgba(255,255,255,.90);
    --pg-muted:rgba(255,255,255,.66);
    --pg-shadow:0 18px 40px rgba(0,0,0,.45);
    --pg-focus:rgba(255,255,255,.10);
  }

  html.iwk-theme-dark{
    --pg-bg:#2b2f36;
    --pg-card:#343a43;
    --pg-card-2:#3a404a;
    --pg-border:rgba(255,255,255,.12);
    --pg-text:rgba(255,255,255,.90);
    --pg-muted:rgba(255,255,255,.66);
    --el-bg-color:#343a43;
    --el-bg-color-overlay:#343a43;
    --el-fill-color-blank:#343a43;
    --el-fill-color-light:#3a404a;
    --el-border-color:rgba(255,255,255,.12);
    --el-border-color-light:rgba(255,255,255,.10);
    --el-text-color-primary:rgba(255,255,255,.90);
    --el-text-color-regular:rgba(255,255,255,.82);
    --el-text-color-secondary:rgba(255,255,255,.66);
    --el-mask-color:rgba(0,0,0,.55);
    --el-mask-color-extra-light:rgba(0,0,0,.45);
  }

  html.iwk-theme-dark body{background:var(--pg-bg)!important}
  html.iwk-theme-dark #content{background:transparent!important}

  #pgkeep-page.app-content-body{background:var(--pg-bg)!important;padding:12px!important;min-height:100vh}
  #pgkeep-page .help-card{background:var(--pg-card)!important;border-radius:0!important;box-shadow:var(--pg-shadow)!important;min-height:calc(100vh - 24px)!important;border:0!important}
  #pgkeep-page .real-content-wrapper{padding:24px!important}
  #pgkeep-page #app{max-width:100%!important;width:100%!important}

  #pgkeep-page .page-title{text-align:center!important;margin-bottom:24px!important;border-bottom:1px solid var(--pg-border)!important;padding-bottom:16px!important}
  #pgkeep-page .page-title h1{margin:0!important;font-size:26px!important;font-weight:600!important;color:var(--pg-text)!important}
  #pgkeep-page .page-title p{margin:8px 0 0!important;color:var(--pg-muted)!important;font-size:14px!important}
  #pgkeep-page .section-divider{height:1px!important;background:var(--pg-border)!important;margin:16px 0 24px!important}

  #pgkeep-page .table-card{background:transparent!important;border-radius:0!important;box-shadow:none!important;padding:0!important;margin-bottom:20px!important}
  #pgkeep-page .table-heading{display:flex!important;align-items:center!important;justify-content:space-between!important;flex-wrap:wrap!important;padding:0 0 12px!important;border-bottom:1px solid var(--pg-border)!important;gap:12px!important}
  #pgkeep-page .table-heading h3{display:none!important}

  #pgkeep-page .table-actions{display:flex!important;gap:10px 12px!important;flex-wrap:wrap!important;align-items:center!important;justify-content:flex-start!important}
  #pgkeep-page .table-actions > .el-button{flex:0 0 auto!important;white-space:nowrap!important;margin-right:10px!important}
  #pgkeep-page .table-actions > .el-button:last-of-type{margin-right:0!important}
  #pgkeep-page .table-actions .el-button{border-radius:3px!important;padding:9px 18px!important;font-weight:600!important}
  #pgkeep-page .table-actions .el-button + .el-button{margin-left:0!important}
  #pgkeep-page .table-search{min-width:280px!important;flex:1 1 520px!important;max-width:680px!important}

  #pgkeep-page .table-actions > .el-button:nth-of-type(1),
  #pgkeep-page .table-actions > .el-button:nth-of-type(1).is-plain{background:#409eff!important}
  #pgkeep-page .table-actions > .el-button:nth-of-type(2),
  #pgkeep-page .table-actions > .el-button:nth-of-type(2).is-plain{background:#67c23a!important}
  #pgkeep-page .table-actions > .el-button:nth-of-type(3),
  #pgkeep-page .table-actions > .el-button:nth-of-type(3).is-plain{background:#13c2c2!important}

  #pgkeep-page .table-actions > .table-search{display:none!important}

  #pgkeep-page .table-card{position:relative}
  #pgkeep-page .table-card .table-search{display:block!important;margin-top:12px}

  #pgkeep-page #app .table-card .table-search{max-width:760px}

  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group{
    width:100%!important;
    max-width:100%!important;
    height:auto!important;
    display:flex!important;
    align-items:stretch!important;
    gap:10px!important;
    flex-wrap:wrap!important;
    background:transparent!important;
    border:0!important;
    box-shadow:none!important;
    overflow:visible!important;
  }

  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__prepend{
    flex:0 0 auto!important;
    padding:0!important;
    background:transparent!important;
    border:0!important;
  }

  #pgkeep-page #app .table-card .table-search .search-type-select{display:block!important}
  #pgkeep-page #app .table-card .table-search .search-type-dropdown{display:none!important}

  #pgkeep-page #app .table-card .table-search .search-type-select .el-select{width:140px!important}
  #pgkeep-page #app .table-card .table-search .search-type-select .el-input__wrapper{
    height:42px!important;
    border-radius:3px!important;
    background:var(--pg-card)!important;
    border:1px solid var(--pg-border)!important;
    box-shadow:none!important;
  }
  #pgkeep-page #app .table-card .table-search .search-type-select .el-input__inner{
    height:42px!important;
    line-height:42px!important;
    color:var(--pg-text)!important;
  }

  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__wrapper{
    flex:1 1 320px!important;
    min-width:180px!important;
    height:42px!important;
    border-radius:3px!important;
    background:var(--pg-card)!important;
    border:1px solid var(--pg-border)!important;
    box-shadow:none!important;
  }
  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__inner{
    height:42px!important;
    line-height:42px!important;
    color:var(--pg-text)!important;
  }
  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__inner::placeholder{color:var(--pg-muted)!important}

  #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__append{
    flex:0 0 auto!important;
    padding:0!important;
    background:transparent!important;
    border:0!important;
  }

  #pgkeep-page #app .table-card .table-search .search-btn{
    height:42px!important;
    min-width:110px!important;
    padding:0 16px!important;
    border-radius:3px!important;
  }

  #pgkeep-page #app .el-card{background:transparent!important;border:0!important;border-radius:0!important;box-shadow:none!important}
  #pgkeep-page #app .el-card__header{background:transparent!important;border:0!important;padding:0!important}
  #pgkeep-page #app .el-card__body{background:transparent!important;padding:0!important}

  #pgkeep-page #app .el-pagination{--el-pagination-bg-color:transparent;--el-pagination-button-bg-color:rgba(0,0,0,0);--el-pagination-button-color:var(--pg-text);--el-pagination-hover-color:var(--pg-primary)}
  #pgkeep-page #app .el-pagination button,#pgkeep-page #app .el-pager li{background:transparent!important;color:var(--pg-text)!important;border:0!important}
  #pgkeep-page #app .el-pager li.is-active{background:rgba(64,158,255,.22)!important;color:#fff!important;border:0!important}

  #pgkeep-page #app .el-table{border:0!important;background:transparent!important}
  #pgkeep-page #app .el-table__inner-wrapper,#pgkeep-page #app .el-table__header-wrapper,#pgkeep-page #app .el-table__body-wrapper{background:transparent!important}
  #pgkeep-page #app .el-table th{background:rgba(0,0,0,.04)!important;border-bottom-color:transparent!important}
  #pgkeep-page #app .el-table td{border-bottom-color:rgba(0,0,0,.06)!important}
  #pgkeep-page #app .el-table--border td,#pgkeep-page #app .el-table--border th{border-right-color:transparent!important}
  #pgkeep-page #app .el-table__border-left-patch{background:transparent!important}
  #pgkeep-page #app .el-table::before{display:none!important}

  #pgkeep-page #app .el-table{border:0!important;outline:0!important;box-shadow:none!important}
  #pgkeep-page #app .el-table__inner-wrapper{border:0!important}
  #pgkeep-page #app .el-table__border-right-patch{background:transparent!important}
  #pgkeep-page #app .el-table__border-bottom-patch{background:transparent!important}
  #pgkeep-page #app .el-table__header-wrapper{border-bottom:0!important}
  #pgkeep-page #app .el-table--border::after{display:none!important}
  #pgkeep-page #app .el-table td.el-table__cell,
  #pgkeep-page #app .el-table th.el-table__cell{border-right:0!important}

  #pgkeep-page #app .el-table--border,
  #pgkeep-page #app .el-table--group{border:0!important}

  html.iwk-theme-dark #pgkeep-page #app .el-table td.el-table__cell,
  html.iwk-theme-dark #pgkeep-page #app .el-table th.el-table__cell{border-right:0!important}

  html.iwk-theme-dark #pgkeep-page #app .el-table th{background:rgba(255,255,255,.06)!important}
  html.iwk-theme-dark #pgkeep-page #app .el-table td{border-bottom-color:rgba(255,255,255,.08)!important}

  /* 仅保留 table-search 内部的搜索组件样式，避免全局 input-with-select/search-type 规则造成移动端挤压遮挡 */

  #pgkeep-page .el-button,
  #pgkeep-page .el-button.is-plain,
  #pgkeep-page .el-button--primary.is-plain,
  #pgkeep-page .el-button--success.is-plain,
  #pgkeep-page .el-button--warning.is-plain,
  #pgkeep-page .el-button--danger.is-plain,
  #pgkeep-page .el-button--info.is-plain,
  #pgkeep-page .el-button--default.is-plain{
    border:0!important;
    border-radius:3px!important;
    box-shadow:none!important;
    font-weight:600!important;
    color:#ffffff!important;
    opacity:1!important;
  }

  #pgkeep-page .el-button{
    min-height:42px!important;
    padding:0 16px!important;
  }

  #pgkeep-page .el-button:focus,
  #pgkeep-page .el-button:hover{filter:brightness(1.06)}

  #pgkeep-page .el-button--default,
  #pgkeep-page .el-button--default.is-plain{background:#606266!important}
  #pgkeep-page .el-button--primary,
  #pgkeep-page .el-button--primary.is-plain{background:#409eff!important}
  #pgkeep-page .el-button--success,
  #pgkeep-page .el-button--success.is-plain{background:#67c23a!important}
  #pgkeep-page .el-button--warning,
  #pgkeep-page .el-button--warning.is-plain{background:#e6a23c!important}
  #pgkeep-page .el-button--danger,
  #pgkeep-page .el-button--danger.is-plain{background:#f56c6c!important}
  #pgkeep-page .el-button--info,
  #pgkeep-page .el-button--info.is-plain{background:#909399!important}

  #pgkeep-page #app .search-btn{min-width:44px!important;width:44px!important;height:42px!important;padding:0!important}

  #pgkeep-page #app .search-btn,
  #pgkeep-page #app .search-btn.is-plain{
    background:#606266!important;
    color:#ffffff!important;
    border:0!important;
    box-shadow:none!important;
    filter:none!important;
  }

  #pgkeep-page #app .search-btn:hover,
  #pgkeep-page #app .search-btn:focus{background:#409eff!important;filter:none!important}

  html.iwk-theme-dark #pgkeep-page #app .search-btn,
  html.iwk-theme-dark #pgkeep-page #app .search-btn.is-plain{background:#4b5563!important;color:#ffffff!important}

  #pgkeep-page #app .el-alert{background:var(--pg-card-2)!important;border:1px solid var(--pg-border)!important}
  #pgkeep-page #app .el-alert__title,#pgkeep-page #app .el-alert__description{color:var(--pg-text)!important}

  #pgkeep-page #app .el-input__wrapper,#pgkeep-page #app .el-textarea__inner{background:var(--pg-card)!important;border:1px solid var(--pg-border)!important;box-shadow:none!important}
  #pgkeep-page #app .el-input__inner{background:transparent!important;color:var(--pg-text)!important}
  #pgkeep-page #app .el-input__inner::placeholder{color:var(--pg-muted)!important}

  #pgkeep-page #app .el-table, #pgkeep-page #app .el-table__inner-wrapper,#pgkeep-page #app .el-table__header-wrapper,#pgkeep-page #app .el-table__body-wrapper{background:var(--pg-card)!important}
  #pgkeep-page #app .el-table{border:1px solid var(--pg-border)!important}
  #pgkeep-page #app .el-table th{background:var(--pg-card-2)!important;color:var(--pg-text)!important;border-bottom-color:var(--pg-border)!important}
  #pgkeep-page #app .el-table td{color:var(--pg-text)!important;border-bottom-color:var(--pg-border)!important;background:transparent!important}
  #pgkeep-page #app .el-table--border td,#pgkeep-page #app .el-table--border th{border-right-color:var(--pg-border)!important}
  #pgkeep-page #app .el-table__empty-block{background:var(--pg-card)!important}
  #pgkeep-page #app .el-table__empty-text{color:var(--pg-muted)!important}

  .el-overlay-dialog{padding:0!important}
  #addDialog.el-dialog{width:100vw!important;max-width:100vw!important;height:100vh!important;margin:0!important;top:0!important;border-radius:0!important;display:flex!important;flex-direction:column!important}
  #addDialog.el-dialog{background:var(--pg-bg)!important}
  #addDialog.el-dialog .el-dialog__header{flex:0 0 auto!important;padding:16px 20px!important;border-bottom:1px solid var(--pg-border)!important;background:var(--pg-card)!important}
  #addDialog.el-dialog .el-dialog__title{color:var(--pg-text)!important;font-weight:700!important}
  #addDialog.el-dialog .el-dialog__headerbtn{top:16px!important;right:16px!important}
  #addDialog.el-dialog .el-dialog__body{flex:1 1 auto!important;max-height:none!important;overflow:auto!important;padding:18px 20px!important}
  #addDialog.el-dialog .el-dialog__footer{flex:0 0 auto!important;padding:14px 20px!important;border-top:1px solid var(--pg-border)!important;background:var(--pg-card)!important}

  #addDialog.el-dialog .add-form{max-width:980px!important;margin:0 auto!important}
  #addDialog.el-dialog .el-form-item__label{color:var(--pg-muted)!important}
  #addDialog.el-dialog .el-radio-group{flex-wrap:wrap!important;gap:10px!important}

  #addDialog.el-dialog .el-input__wrapper,
  #addDialog.el-dialog .el-textarea__inner,
  #addDialog.el-dialog .el-select .el-input__wrapper,
  #addDialog.el-dialog .el-select__wrapper{background:var(--pg-card)!important;border:1px solid var(--pg-border)!important;box-shadow:none!important}
  #addDialog.el-dialog .el-input__inner{color:var(--pg-text)!important}

  #addDialog.el-dialog .add-form{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;gap:12px 16px!important}
  #addDialog.el-dialog .add-form > div{grid-column:1 / -1!important}
  #addDialog.el-dialog .add-form .el-form-item{margin-bottom:0!important}

  #addDialog.el-dialog .el-dialog__footer .el-button{min-height:42px!important}
  #addDialog.el-dialog .el-dialog__footer .el-button + .el-button{margin-left:10px!important}

  @media(max-width:768px){
    #addDialog.el-dialog .el-dialog__header{padding:14px 14px!important}
    #addDialog.el-dialog .el-dialog__body{padding:14px 14px!important}
    #addDialog.el-dialog .el-dialog__footer{padding:12px 14px!important;display:flex!important;gap:10px!important}
    #addDialog.el-dialog .add-form{max-width:100%!important;grid-template-columns:minmax(0,1fr)!important;gap:12px!important}
    #addDialog.el-dialog .el-dialog__footer .el-button{flex:1 1 0!important;width:100%!important}
    #addDialog.el-dialog .el-dialog__footer .el-button + .el-button{margin-left:0!important}
  }

  #addDialog.el-dialog .el-dialog__body,
  #addDialog.el-dialog .el-dialog__body *{
    scrollbar-width:none!important;
    -ms-overflow-style:none!important;
  }

  #addDialog.el-dialog .el-dialog__body::-webkit-scrollbar,
  #addDialog.el-dialog .el-dialog__body *::-webkit-scrollbar{
    width:0!important;
    height:0!important;
  }

  #pgkeep-page #app #addDialog .el-form-item{margin-bottom:14px!important}
  #pgkeep-page #app #addDialog .el-form-item__label{color:var(--pg-muted)!important}
  #pgkeep-page #app #addDialog .el-form-item__content{flex-wrap:wrap!important;gap:10px!important}
  #pgkeep-page #app #addDialog .d-flex.align-items-center{flex-wrap:wrap!important;gap:10px!important}
  #pgkeep-page #app #addDialog .d-flex.align-items-center > .el-select{flex:1 1 260px!important;min-width:220px!important}
  #pgkeep-page #app #addDialog .d-flex.align-items-center > .el-button{flex:0 0 auto!important}
  #pgkeep-page #app #addDialog .d-flex.align-items-center > .el-popconfirm{flex:0 0 auto!important}

  html.iwk-theme-dark #pgkeep-page #app .el-loading-mask{background-color:rgba(0,0,0,.45)!important}

  html.iwk-theme-dark .el-overlay{background-color:rgba(0,0,0,.55)!important}
  html.iwk-theme-dark .el-dialog{background:var(--pg-card)!important;border:1px solid var(--pg-border)!important;box-shadow:var(--pg-shadow)!important}
  html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid var(--pg-border)!important}
  html.iwk-theme-dark .el-dialog__footer{border-top:1px solid var(--pg-border)!important}
  html.iwk-theme-dark .el-dialog__title{color:var(--pg-text)!important}
  html.iwk-theme-dark .el-dialog__body{background:var(--pg-card)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .el-message-box{background:var(--pg-card)!important;border-color:var(--pg-border)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .el-message-box__title,html.iwk-theme-dark .el-message-box__message{color:var(--pg-text)!important}
  html.iwk-theme-dark .el-popper,html.iwk-theme-dark .el-select-dropdown,html.iwk-theme-dark .el-tooltip__popper,html.iwk-theme-dark .el-popover{background:var(--pg-card)!important;border-color:var(--pg-border)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .el-popper .el-popper__arrow::before{background:var(--pg-card)!important;border-color:var(--pg-border)!important}
  html.iwk-theme-dark .el-select-dropdown__item{color:var(--pg-text)!important}
  html.iwk-theme-dark .el-select-dropdown__item.hover,html.iwk-theme-dark .el-select-dropdown__item:hover{background:rgba(255,255,255,.08)!important;color:#ffffff!important}
  html.iwk-theme-dark .el-picker-panel,html.iwk-theme-dark .el-date-picker,html.iwk-theme-dark .el-time-panel{background:var(--pg-card)!important;border-color:var(--pg-border)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .el-picker-panel__content,html.iwk-theme-dark .el-picker-panel__footer{background:var(--pg-card)!important}
  html.iwk-theme-dark .el-date-table th,html.iwk-theme-dark .el-date-table td,html.iwk-theme-dark .el-picker-panel__icon-btn{color:var(--pg-text)!important}
  html.iwk-theme-dark .el-time-spinner__item{color:rgba(255,255,255,.72)!important}
  html.iwk-theme-dark .el-time-spinner__item.is-active{color:#ffffff!important}
  html.iwk-theme-dark .el-picker-panel__footer,html.iwk-theme-dark .el-time-panel__footer{border-top-color:var(--pg-border)!important}
  html.iwk-theme-dark .el-input__wrapper,html.iwk-theme-dark .el-textarea__inner{background:rgba(0,0,0,.10)!important;border-color:var(--pg-border)!important}
  html.iwk-theme-dark .el-input__inner{color:var(--pg-text)!important}
  html.iwk-theme-dark .el-radio-button__inner{background:rgba(0,0,0,.14)!important;border-color:var(--pg-border)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .is-active .el-radio-button__inner{background:rgba(64,158,255,.22)!important;border-color:rgba(64,158,255,.45)!important;color:#ffffff!important}
  html.iwk-theme-dark .el-input-number__decrease,html.iwk-theme-dark .el-input-number__increase{background:rgba(0,0,0,.14)!important;border-color:var(--pg-border)!important;color:var(--pg-text)!important}
  html.iwk-theme-dark .el-divider__text{background:var(--pg-card)!important;color:var(--pg-muted)!important}

  html.iwk-theme-dark #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__wrapper,
  html.iwk-theme-dark #pgkeep-page #app .table-card .table-search .pc-search-type .el-input__wrapper{
    background:var(--pg-card)!important;
    border-color:var(--pg-border)!important;
  }

  html.iwk-theme-dark #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__placeholder,
  html.iwk-theme-dark #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__selected-item,
  html.iwk-theme-dark #pgkeep-page #app .table-card .table-search .pc-search-type .el-input__inner{
    color:#ffffff!important;
  }

  html.iwk-theme-dark .el-select-dropdown,
  html.iwk-theme-dark .el-select__popper,
  html.iwk-theme-dark .el-dropdown__popper,
  html.iwk-theme-dark .el-popper{
    background:var(--pg-card)!important;
    background-color:var(--pg-card)!important;
    border-color:var(--pg-border)!important;
    opacity:1!important;
    backdrop-filter:none!important;
    -webkit-backdrop-filter:none!important;
  }

  html.iwk-theme-dark .el-select__popper .el-popper__content,
  html.iwk-theme-dark .el-dropdown__popper .el-popper__content,
  html.iwk-theme-dark .el-popper .el-popper__content{
    background:var(--pg-card)!important;
    background-color:var(--pg-card)!important;
    opacity:1!important;
    backdrop-filter:none!important;
    -webkit-backdrop-filter:none!important;
  }

  html.iwk-theme-dark .el-popper .el-popper__arrow::before{
    background:var(--pg-card)!important;
    border-color:var(--pg-border)!important;
    opacity:1!important;
  }

  html.iwk-theme-dark .el-select-dropdown__item,
  html.iwk-theme-dark .el-dropdown-menu__item,
  html.iwk-theme-dark .el-select__placeholder,
  html.iwk-theme-dark .el-select__selected-item{
    color:#ffffff!important;
  }

  html.iwk-theme-dark .el-select-dropdown__item.hover,
  html.iwk-theme-dark .el-select-dropdown__item:hover,
  html.iwk-theme-dark .el-dropdown-menu__item:hover{
    background:rgba(255,255,255,.08)!important;
    color:#ffffff!important;
  }

  html.iwk-theme-dark .el-select-dropdown__wrap,
  html.iwk-theme-dark .el-select-dropdown__list,
  html.iwk-theme-dark .el-select-dropdown__item,
  html.iwk-theme-dark .el-scrollbar__wrap,
  html.iwk-theme-dark .el-dropdown-menu{
    background:var(--pg-card)!important;
    background-color:var(--pg-card)!important;
    opacity:1!important;
    backdrop-filter:none!important;
    -webkit-backdrop-filter:none!important;
  }

  html.iwk-theme-dark .el-select-dropdown__item{
    color:#ffffff!important;
  }

  html.iwk-theme-dark .el-popper.is-light,
  html.iwk-theme-dark .el-popper.is-pure,
  html.iwk-theme-dark .el-select__popper.is-light,
  html.iwk-theme-dark .el-select__popper.is-pure,
  html.iwk-theme-dark .el-select-dropdown.is-light,
  html.iwk-theme-dark .el-select-dropdown.is-pure{
    --el-bg-color-overlay:var(--pg-card)!important;
    --el-bg-color:var(--pg-card)!important;
    --el-fill-color-blank:var(--pg-card)!important;
    --el-border-color-light:var(--pg-border)!important;
    --el-border-color:var(--pg-border)!important;
    background:var(--pg-card)!important;
    background-color:var(--pg-card)!important;
    opacity:1!important;
    backdrop-filter:none!important;
    -webkit-backdrop-filter:none!important;
  }

  #pgkeep-page .el-select__popper,
  #pgkeep-page .el-select-dropdown,
  #pgkeep-page .el-dropdown__popper,
  #pgkeep-page .el-popper,
  #pgkeep-page .el-popper .el-popper__content,
  #pgkeep-page .el-select-dropdown__wrap,
  #pgkeep-page .el-select-dropdown__list,
  #pgkeep-page .el-dropdown-menu{
    background:var(--pg-card)!important;
    background-color:var(--pg-card)!important;
    background-image:none!important;
    opacity:1!important;
    backdrop-filter:none!important;
    -webkit-backdrop-filter:none!important;
  }

  #pgkeep-page #app .table-card .table-search .mobile-search-type{display:none!important;margin-bottom:10px}
  #pgkeep-page #app .table-card .table-search .pc-search-type{display:none!important}
  #pgkeep-page #app .table-card .table-search .mobile-search-type .el-select{width:100%!important}
  #pgkeep-page #app .table-card .table-search .mobile-search-type .el-input__wrapper{height:42px!important}

  @media(min-width:769px){
    #pgkeep-page .table-card,
    #pgkeep-page .table-heading,
    #pgkeep-page .table-actions,
    #pgkeep-page .table-search{overflow:visible!important}

    #pgkeep-page #app .table-card .table-search{display:flex!important;gap:10px!important;align-items:center!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type{display:block!important;flex:0 0 140px!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type{--el-input-height:42px}
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select{width:140px!important;box-sizing:border-box!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__wrapper{height:42px!important;min-height:42px!important;box-sizing:border-box!important;align-items:center!important;padding-top:0!important;padding-bottom:0!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__selection,
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__selected-item,
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select__placeholder{line-height:42px!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-select,
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-input,
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-input__wrapper,
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-input__inner{height:42px!important;min-height:42px!important;line-height:42px!important;box-sizing:border-box!important}
    #pgkeep-page #app .table-card .table-search .pc-search-type .el-input__wrapper{padding-top:0!important;padding-bottom:0!important;align-items:center!important}

    #pgkeep-page #app .table-card .table-search .mobile-search-type{display:none!important}
    #pgkeep-page #app .table-card .table-search .search-type-select{display:none!important}
    #pgkeep-page #app .table-card .table-search .search-type-dropdown{display:none!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__prepend{display:none!important}

    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group{--el-input-height:42px;flex:1 1 auto!important;min-width:0!important;align-items:stretch!important;flex-wrap:nowrap!important;gap:10px!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input,
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__wrapper,
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__inner{height:42px!important;min-height:42px!important;line-height:42px!important;box-sizing:border-box!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__wrapper{align-items:center!important;padding-top:0!important;padding-bottom:0!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__append{height:42px!important;display:flex!important;align-items:stretch!important;margin-left:0!important}
    #pgkeep-page #app .table-card .table-search .search-btn{height:42px!important;min-width:110px!important;padding:0 16px!important;display:flex!important;align-items:center!important;justify-content:center!important;gap:8px!important}

    .el-popper,
    .el-select__popper,
    .el-dropdown__popper,
    .el-tooltip__popper,
    .el-select-dropdown{z-index:99999!important}
  }

  @media(max-width:768px){
    #pgkeep-page .real-content-wrapper{padding:16px!important}
    #pgkeep-page .page-title{margin-bottom:16px!important;padding-bottom:12px!important}
    #pgkeep-page .page-title h1{font-size:20px!important}
    #pgkeep-page .table-heading{flex-direction:column!important;align-items:flex-start!important;gap:12px!important}
    #pgkeep-page .table-actions{width:100%!important;gap:8px!important}
    #pgkeep-page .table-actions > .el-button{margin-right:0!important}
    #pgkeep-page .table-actions{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;align-items:stretch!important}
    #pgkeep-page .table-actions > .el-button{width:100%!important;justify-content:center!important}
    #pgkeep-page .table-actions > .table-search{grid-column:1 / -1!important;width:100%!important;min-width:0!important;max-width:100%!important}
    #pgkeep-page .table-search{min-width:0!important;max-width:100%!important;flex:1 1 100%!important}

    #pgkeep-page .table-card,
    #pgkeep-page .table-actions,
    #pgkeep-page .table-search{overflow:visible!important}

    #pgkeep-page #app .table-card .table-search .mobile-search-type{display:block!important}
    #pgkeep-page #app .table-card .table-search .search-type-select{display:none!important}
    #pgkeep-page #app .table-card .table-search .search-type-dropdown{display:none!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__prepend{display:none!important}

    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group{gap:8px!important;flex-wrap:wrap!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__wrapper{min-width:0!important;flex:1 1 auto!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input-group__append{flex:1 1 100%!important;width:100%!important;height:auto!important;align-self:stretch!important;display:flex!important;align-items:stretch!important;overflow:visible!important;position:relative!important;z-index:6!important}
    #pgkeep-page #app .table-card .table-search .input-with-select.el-input-group .el-input__wrapper{position:relative!important;z-index:1!important}
    #pgkeep-page #app .table-card .table-search .search-btn{width:100%!important;min-width:0!important;height:42px!important;line-height:42px!important;padding:0 14px!important;font-size:14px!important;display:flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;box-sizing:border-box!important;position:relative!important;z-index:7!important}
    #pgkeep-page #app .table-card .table-search .search-btn .el-icon{font-size:16px!important}
    #pgkeep-page #app .table-card .table-search .search-btn span{display:inline!important}

    #pgkeep-page #app #addDialog .d-flex.align-items-center > .el-select{flex:1 1 100%!important;min-width:0!important}
  }

  .plan-time-container{border:1px solid var(--pg-border);border-radius:8px;margin-bottom:10px;background:var(--pg-card)!important}
  .plan-time-container .header{display:flex;align-items:center;justify-content:space-between;padding:10px;border-bottom:1px solid var(--pg-border)}
  .plan-time-container .header .title{font-weight:700;color:var(--pg-text)}
  .plan-time-container .footer{margin-bottom:10px;display:flex;flex-wrap:wrap}
  .plan-time-container .footer .task-item{background-color:rgba(64,158,255,.14);border-color:rgba(64,158,255,.30);color:var(--pg-primary);display:inline-flex;justify-content:center;align-items:center;vertical-align:middle;height:24px;padding:0 9px;font-size:12px;line-height:1;border-width:1px;border-style:solid;border-radius:6px;box-sizing:border-box;white-space:nowrap;margin:5px}
  </style>

 <div class="iwk-loading-overlay is-active" id="iwkLoadingOverlay" aria-hidden="false">
  <div class="iwk-loading-card">
   <div class="iwk-loader" id="iwkLoader"></div>
  </div>
 </div>

 <script src="../assets/iwk/iwk-loading.js"></script>

<div id="content" role="main">
  <div class="app-content-body" id="pgkeep-page">
    <div class="help-card">
      <div class="real-content-wrapper wrapper-md control" id="app">

      <!-- 列表 - 开始 -->
      <el-card class="box-card mb-4">
        <div class="card-body">

          <el-alert
            title="闪动客户短信登录和人脸管理页面地址：https://dsabc.sbs/#/auth/sdxy 和 https://sdnb.one/#/auth/sdxy"
            type="success">
          </el-alert>

          <div class="section-divider"></div>

          <div class="table-card">
            <div class="table-heading">
              <h3>订单列表</h3>
              <div class="table-actions">
                <el-button type="primary" size="default" plain @click="addDialogVisible = true">添加订单</el-button>
                <el-button type="success" onclick="javascript:void(0);window.open('https://dsabc.sbs/#/auth/sdxy');" size="default" plain>自助接短信验证链接</el-button>
                <el-button type="success" onclick="javascript:void(0);window.open('https://sdnb.one/#/auth/sdxy');" size="default" plain>自助上传人脸链接</el-button>
                <el-button type="warning" size="default">价格：{{ price }} / 次</el-button>
                <div class="table-search">
                  <div class="pc-search-type">
                    <el-select v-model="search.type" size="default" placeholder="条件">
                      <el-option label="订单ID" value="1"></el-option>
                      <el-option label="下单账号" value="2"></el-option>
                      <el-option label="下单密码" value="3"></el-option>
                      <?php if (isset($userrow) && isset($userrow['uid']) && $userrow['uid'] == 1) { ?>
                        <el-option label="用户UID" value="4"></el-option>
                      <?php } ?>
                    </el-select>
                  </div>
                  <div class="mobile-search-type">
                    <el-select v-model="search.type" size="default" placeholder="条件">
                      <el-option label="订单ID" value="1"></el-option>
                      <el-option label="下单账号" value="2"></el-option>
                      <el-option label="下单密码" value="3"></el-option>
                      <?php if (isset($userrow) && isset($userrow['uid']) && $userrow['uid'] == 1) { ?>
                        <el-option label="用户UID" value="4"></el-option>
                      <?php } ?>
                    </el-select>
                  </div>
                  <el-input size="default" placeholder="关键词" v-model="search.keywords" class="input-with-select">
                    <template #prepend>
                      <div class="search-type-select">
                        <el-select v-model="search.type" size="default" style="width: 100px" placeholder="条件"
                          slot="prepend">
                          <el-option label="订单ID" value="1"></el-option>
                          <el-option label="下单账号" value="2"></el-option>
                          <el-option label="下单密码" value="3"></el-option>
                          <?php if ($userrow['uid'] == 1) { ?>
                            <el-option label="用户UID" value="4"></el-option>
                          <?php } ?>
                        </el-select>
                      </div>
                      <el-dropdown class="search-type-dropdown" trigger="click" @command="(v) => (search.type = v)">
                        <span class="el-dropdown-link">
                          <el-icon><arrow-down /></el-icon>
                        </span>
                        <template #dropdown>
                          <el-dropdown-menu>
                            <el-dropdown-item command="1">订单ID</el-dropdown-item>
                            <el-dropdown-item command="2">下单账号</el-dropdown-item>
                            <el-dropdown-item command="3">下单密码</el-dropdown-item>
                            <?php if ($userrow['uid'] == 1) { ?>
                              <el-dropdown-item command="4">用户UID</el-dropdown-item>
                            <?php } ?>
                          </el-dropdown-menu>
                        </template>
                      </el-dropdown>
                    </template>
                    <template #append>
                      <el-button size="default" class="search-btn" @click="loadData">
                        <el-icon style="vertical-align: middle">
                          <Search />
                        </el-icon>
                        <span style="vertical-align: middle"> 搜索 </span>
                      </el-button>
                    </template>
                  </el-input>
                </div>
              </div>
            </div>
          </div>
          <el-table :data="tableData" style="width: 100%" v-loading="tableLoading" highlight-current-row border>
            <el-table-column align="center" prop="id" label="ID" width="80"></el-table-column>
            <?php if (isset($userrow) && isset($userrow['uid']) && $userrow['uid'] == 1) { ?>
              <el-table-column align="center" prop="uid" label="UID" width="80"></el-table-column>
            <?php } ?>
            <el-table-column align="center" label="学校" width="200">
              <template v-slot:default="scope">
                <div>{{ scope.row.school }}</div>
              </template>
            </el-table-column>
            <el-table-column align="center" label="账号信息" width="150">
              <template v-slot:default="scope">
                <div>{{ scope.row.user }}</div>
                <div>{{ scope.row.pass }}</div>
              </template>
            </el-table-column>
            <el-table-column align="center" label="跑步类型" width="100">
              <template v-slot:default="scope">
                <el-tag type="primary" v-if="scope.row.run_type == 'SUN'">阳光跑</el-tag>
                <el-tag type="success" v-else>自由跑</el-tag>
              </template>
            </el-table-column>
            <el-table-column align="center" label="公里数" width="100">
              <template v-slot:default="scope">{{ scope.row.distance }}</template>
            </el-table-column>
            <el-table-column align="center" label="次数" width="100">
              <template v-slot:default="scope">{{ scope.row.num }}</template>
            </el-table-column>
            <el-table-column align="center" prop="run_rule" label="跑步计划"></el-table-column>
            <el-table-column label="跑步状态" width="90" align="center">
              <template v-slot:default="{ row }">
                <el-switch
                  v-model="row.pause"
                  @change="changePause(row)"
                  active-value="1"
                  inactive-value="0">
                </el-switch>
              </template>
            </el-table-column>
            <el-table-column align="center" label="订单状态" width="100">
              <template v-slot:default="scope">
                <el-tag type="primary" v-if="scope.row.status == 1">进行中</el-tag>
                <el-tag type="success" v-else-if="scope.row.status == 2">已完成</el-tag>
                <el-tag type="danger" v-else-if="scope.row.status == 3">异常</el-tag>
                <el-tag type="warning" v-else-if="scope.row.status == 4">需短信</el-tag>
                <el-tag type="info" v-else-if="scope.row.status == 5">已退款</el-tag>
              </template>
            </el-table-column>
            <el-table-column align="center" prop="created_at" label="下单时间" width="120"></el-table-column>
            <el-table-column align="center" label="用户操作" width="120">
              <template v-slot:default="scope">
                <el-dropdown @command="handleMenu" trigger="click">
                  <el-button type="primary">
                    操作<el-icon class="el-icon--right"><arrow-down /></el-icon>
                  </el-button>
                  <template #dropdown>
                    <el-dropdown-menu>
                      <!-- 订单状态-1:进行中-2:完成-3:异常-4:需短信-5:已退款 -->
                      <el-dropdown-item :command="{ type: 'log', item: scope.row }">查看日志</el-dropdown-item>
                      <el-dropdown-item v-if="scope.row.status == 3 || scope.row.status == 4" :command="{ type: 'delay', item: scope.row }">延期跑步</el-dropdown-item>
                      <el-dropdown-item v-if="scope.row.status != 2 && scope.row.status != 5" :command="{ type: 'refund', item: scope.row }">退款订单</el-dropdown-item>
                    </el-dropdown-menu>
                  </template>
                </el-dropdown>
              </template>
            </el-table-column>
          </el-table>

          <!-- 分页 -->
          <div class="d-none d-md-flex" style="display: flex;justify-content: center;margin-top: 20px;">
            <el-pagination background @size-change="handleSizeChange" @current-change="handleCurrentChange" :current-page.sync="pagination.page"
              :page-sizes="[20, 50, 100, 200, 300]" :page-size="pagination.limit"
              layout="total, sizes, prev, pager, next" :total="pagination.total">
            </el-pagination>
          </div>

          <div class="d-md-flex d-md-none" style="display: flex;justify-content: center;margin-top: 20px;">
            <el-pagination background pager-count="3" @size-change="handleSizeChange" @current-change="handleCurrentChange" :current-page.sync="pagination.page" :page-sizes="[20, 50, 100, 200, 300]" :page-size="pagination.limit" layout="prev, pager, next" :total="pagination.total">
            </el-pagination>
          </div>
        </div>
      </el-card>
      <!-- 列表 - 结束 -->

      <!-- 添加弹窗 - 开始 -->
      <el-dialog title="添加订单" id="addDialog" v-model="addDialogVisible" top="30px">
        <el-form label-width="80px" class="add-form">
          <div style="display: flex;justify-content: center;margin-bottom: 20px; width: 100%;">
            <el-radio-group v-model="userInfoForm.loginType">
              <el-radio-button value="password">账号密码登录</el-radio-button>
              <el-radio-button value="code">验证码登录</el-radio-button>
            </el-radio-group>
          </div>
          <el-form-item label="手机号">
            <el-input v-model="userInfoForm.phone" size="default" placeholder="请输入手机号">
              <template #append v-if="userInfoForm.loginType == 'code'">
                <el-button type="primary" size="default" @click="sendCode">发送验证码</el-button>
              </template>
            </el-input>
          </el-form-item>
          <el-form-item label="验证码" v-if="userInfoForm.loginType == 'code'">
            <el-input v-model="userInfoForm.code" size="default" placeholder="请输入验证码">
              <template #append>
                <el-button type="primary" size="default" @click="getUserInfoByCode">点击查询</el-button>
              </template>
            </el-input>
          </el-form-item>
          <el-form-item label="密码" v-if="userInfoForm.loginType == 'password'">
            <el-input v-model="userInfoForm.password" size="default" placeholder="老单可不用密码">
              <template #append>
                <el-button type="primary" size="default" @click="getUserInfoByPassword">点击查询</el-button>
              </template>
            </el-input>
          </el-form-item>
          <el-form-item label="跑步类型">
            <el-radio-group v-model="addForm.run_type">
              <el-radio value="SUN">阳光跑</el-radio>
              <el-radio value="FREE">自由跑</el-radio>
            </el-radio-group>
          </el-form-item>
          <el-form-item label="跑步计划">
            <div class="d-flex align-items-center" style="width: 100%;">
              <el-select v-model="addForm.run_rule_id" size="default" placeholder="请选择跑步计划">
                <el-option
                  v-for="item in runRuleList"
                  :key="item.run_rule_id"
                  :label="item.label"
                  :value="item.run_rule_id">
                </el-option>
              </el-select>
              <el-popconfirm
                title="确认当前跑步计划有误？请勿频繁重复提交！"
                placement="top-end"
                @confirm="updateRunRule">
                <template #reference>
                  <el-button style="margin-left: 10px;" type="success" v-if="userInfo?.student?.student_id">更新计划</el-button>
                </template>
              </el-popconfirm>
            </div>
          </el-form-item>
          <el-form-item label="跑步区域">
            <el-select v-model="addForm.zone_id" size="default" placeholder="请选择跑步区域">
              <el-option
                v-for="item in zoneList"
                :key="item.zone_id"
                :label="`${item.sub_school.school.name}${item.name}`"
                :value="item.zone_id">
              </el-option>
            </el-select>
          </el-form-item>
          <el-form-item label="公里数">
            <el-input-number v-model="addForm.dis" size="default" :min="0.1" :max="15.0" :step="0.1" :precision="1" label="公里数"></el-input-number>
          </el-form-item>

          <el-divider>设置时间</el-divider>

          <div v-for="(item, index) in planTimeConfig" :key="index" class="plan-time-container">
            <div class="header">
              <div class="title">时段 {{ index + 1 }} {{ planTimeShow(index) }}</div>
              <div>
                <el-button type="danger" size="small" icon="Delete" @click="removePlanTime(index)">删除时段</el-button>
              </div>
            </div>
            <div class="content">
              <el-form-item label="跑步时段">
                <el-time-picker
                  v-model="planTimeConfig[index].time_range"
                  is-range
                  format="HH:mm"
                  value-format="HH:mm"
                  range-separator="至"
                  start-placeholder="开始时间"
                  end-placeholder="结束时间" />
              </el-form-item>
              <el-form-item label="开始日期">
                <el-date-picker
                  v-model="planTimeConfig[index].start_date"
                  type="date"
                  format="YYYY-MM-DD"
                  value-format="YYYY-MM-DD"
                  placeholder="选择开始日期" />
              </el-form-item>
              <el-form-item label="跑步天数">
                <el-input-number v-model="planTimeConfig[index].num" size="default" :min="1" :max="365" :step="1" :precision="0" label="跑步天数"></el-input-number>
              </el-form-item>
              <el-form-item label="跑步周期">
                <el-select
                  v-model="planTimeConfig[index].week"
                  multiple
                  placeholder="选择跑步周期">
                  <el-option
                    v-for="item in weekOptions"
                    :key="item.value"
                    :label="item.label"
                    :value="item.value" />
                </el-select>
              </el-form-item>
              <div class="footer">
                <div class="task-item" v-for="item in planTimeList[index].task_list" :key="item.start_time">{{ item.start_time }}</div>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-center align-items-center">
            <div style="margin-right: 10px;">{{ taskTotal }} 次 x {{ price }} 元 = {{ (price * taskTotal).toFixed(4) }}元</div>
            <el-button type="primary" size="small" @click="addPlanTime">新增时段</el-button>
          </div>

        </el-form>
        <template #footer>
          <el-button @click="addDialogVisible = false">取 消</el-button>
          <el-button type="primary" @click="handleAdd" :loading="addLoading">确认下单</el-button>
        </template>
      </el-dialog>
      <!-- 添加弹窗 - 结束 -->

      <!-- 查看日志弹窗 - 开始 -->
      <el-dialog title="查看日志" v-model="logDialogVisible" top="30px">
        <el-table :data="logData.list" border style="width: 100%">
          <el-table-column align="center" label="状态" width="120">
            <template #default="scope">
              <el-tag type="success" v-if="scope.row.status_display == '成功'">已完成</el-tag>
              <el-tag type="primary" v-else-if="scope.row.status_display == '未开始'">等待跑步</el-tag>
              <el-tag type="danger" v-else-if="scope.row.status_display == '失败'">失败</el-tag>
              <el-tag type="info" v-else-if="scope.row.status_display == '退款'">已退款</el-tag>
              <el-tag type="warning" v-else>{{ scope.row.status_display }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column align="center" label="跑步时间" width="350">
            <template #default="scope">
              <div v-if="changeTaskTimeForm.run_task_id == scope.row.run_task_id" class="d-flex">
                <div>
                  <el-date-picker
                    v-model="changeTaskTimeForm.start_time"
                    type="datetime"
                    size="small"
                    format="YYYY-MM-DD HH:mm:ss"
                    value-format="YYYY-MM-DD HH:mm:ss"
                    placeholder="请选择跑步时间" />
                </div>
                <div class="d-flex justify-content-center">
                  <div class="mx-2"><el-button size="small" type="success" icon="Check" @click="handleSaveTaskTime" /></div>
                  <div><el-button size="small" type="danger" icon="Close" @click="handleCancelChangeTaskTime" /></div>
                </div>
              </div>
              <div v-else>{{ scope.row.start_time }}</div>
            </template>
          </el-table-column>
          <el-table-column align="center" label="操作" width="120">
            <template #default="scope">
              <el-button v-if="scope.row.status != 'SUCCESS' && scope.row.status != 'REFUND'" type="primary" size="small" @click="handleChangeTaskTime(scope.row)">修改时间</el-button>
            </template>
          </el-table-column>
          <el-table-column align="center" label="信息" prop="info"></el-table-column>
        </el-table>

        <template #footer>
          <!-- 分页 -->
          <div class="d-none d-md-flex" style="display: flex;justify-content: center;margin-top: 20px;">
            <el-pagination background @size-change="handleLogSizeChange" @current-change="handleLogCurrentChange" :current-page.sync="logData.pagination.page"
              :page-sizes="[10, 20, 50, 100, 200]" :page-size="logData.pagination.limit"
              layout="total, sizes, prev, pager, next" :total="logData.pagination.total">
            </el-pagination>
          </div>

          <div class="d-md-flex d-md-none" style="display: flex;justify-content: center;margin-top: 20px;">
            <el-pagination background pager-count="3" @size-change="handleLogSizeChange" @current-change="handleLogCurrentChange" :current-page.sync="logData.pagination.page" :page-sizes="[10, 20, 50, 100, 200]" :page-size="logData.pagination.limit" layout="prev, pager, next" :total="logData.pagination.total">
            </el-pagination>
          </div>
        </template>
      </el-dialog>
      <!-- 查看日志弹窗 - 结束 -->

      </div>
    </div>
  </div>
</div>

<?php require_once("footer.php"); ?>
<script src="/flash/static/axios.min.js"></script>
<script src="/flash/static/vue.global.min.js"></script>
<script src="/flash/static/zh-cn.min.js"></script>
<script src="/flash/static/element-plus.js"></script>
<script src="/flash/static/element-plus-icons.min.js"></script>
<script src="/flash/static/sdxy.js"></script>