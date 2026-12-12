<?php
$title = '菜单管理';
require_once('headiwk.php');
if ($userrow['uid'] != 1) {
    setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}
?>
<link rel="stylesheet" href="../assets/css/element.css">
<style>
:root{--radius-base:3px;}
body,html{
    margin:0;
    padding:0;
    background:#f5f5f5;
    font-family:'Helvetica Neue','PingFang SC',Arial,sans-serif;
    color:#303133;
    overflow-y:auto;
    overflow-x:hidden;
    scrollbar-width:none;
    -ms-overflow-style:none;
}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
*{box-sizing:border-box;scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none}

.app-content-body{
    padding:12px;
    min-height:100vh;
    background:#f5f5f5;
}

.menu-card{
    background:#fff;
    border-radius:0;
    border:1px solid #e8e8e8;
    box-shadow:0 1px 6px rgba(0,0,0,.07);
    min-height:calc(100vh - 24px);
}

.menu-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    padding:20px;
    border-bottom:1px solid #e8e8e8;
    gap:16px;
    flex-wrap:wrap;
}
.menu-title{
    margin:0;
    font-size:20px;
    font-weight:600;
    color:#333;
}
.menu-desc{
    margin:4px 0 0;
    color:#666;
    font-size:13px;
}
.menu-header-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.menu-header .btn{
    padding:10px 18px;
    border-radius:var(--radius-base);
}

.menu-list-container{
    padding:20px;
    overflow:auto;
    max-height:calc(100vh - 180px);
    scrollbar-width:thin;
}
.menu-list-container::-webkit-scrollbar{
    width:6px;
}
.menu-list-container::-webkit-scrollbar-thumb{
    background:rgba(64,158,255,.4);
    border-radius:var(--radius-base);
}

.menu-tree,
.menu-tree ul{
    list-style:none;
    margin:0;
    padding-left:0;
}

.menu-item{
    position:relative;
    padding:16px 18px 16px 32px;
    border-radius:var(--radius-base);
    border:2px solid #e0e0e0;
    background:#fff;
    margin-bottom:12px;
    box-shadow:0 1px 2px rgba(0,0,0,.04);
    transition:box-shadow .2s ease,transform .2s ease;
}
.menu-item:hover{
    transform:translateY(-2px);
    box-shadow:0 2px 8px rgba(0,0,0,.12);
}
.menu-item::before{
    content:'';
    position:absolute;
    left:12px;
    top:14px;
    bottom:14px;
    width:8px;
    border-radius:var(--radius-base);
    background:var(--menu-primary);
}
.menu-item.level-2::before{background:#67c23a}
.menu-item.level-3::before{background:#e6a23c}
.menu-item.level-4::before{background:#f56c6c}
.menu-item.level-5::before{background:#9c27b0}
.menu-item.level-6::before{background:#009688}
.menu-item.level-other::before{background:#909399}

.menu-item.level-1{border-color:#409eff;background:rgba(64,158,255,.06);box-shadow:0 0 0 2px rgba(64,158,255,.18)}
.menu-item.level-2{border-color:#67c23a;background:rgba(103,194,58,.07);box-shadow:0 0 0 2px rgba(103,194,58,.18)}
.menu-item.level-3{border-color:#e6a23c;background:rgba(230,162,60,.08);box-shadow:0 0 0 2px rgba(230,162,60,.18)}
.menu-item.level-4{border-color:#f56c6c;background:rgba(245,108,108,.08);box-shadow:0 0 0 2px rgba(245,108,108,.18)}
.menu-item.level-5{border-color:#9c27b0;background:rgba(156,39,176,.08);box-shadow:0 0 0 2px rgba(156,39,176,.18)}
.menu-item.level-6{border-color:#009688;background:rgba(0,150,136,.08);box-shadow:0 0 0 2px rgba(0,150,136,.18)}

.menu-item.level-1::before{background:#409eff}
.menu-item.level-2::before{background:#67c23a}
.menu-item.level-3::before{background:#e6a23c}
.menu-item.level-4::before{background:#f56c6c}
.menu-item.level-5::before{background:#9c27b0}
.menu-item.level-6::before{background:#009688}

.menu-item.level-1:hover{box-shadow:0 8px 18px rgba(64,158,255,.18),0 0 0 2px rgba(64,158,255,.26)}
.menu-item.level-2:hover{box-shadow:0 8px 18px rgba(103,194,58,.18),0 0 0 2px rgba(103,194,58,.26)}
.menu-item.level-3:hover{box-shadow:0 8px 18px rgba(230,162,60,.18),0 0 0 2px rgba(230,162,60,.26)}
.menu-item.level-4:hover{box-shadow:0 8px 18px rgba(245,108,108,.18),0 0 0 2px rgba(245,108,108,.26)}
.menu-item.level-5:hover{box-shadow:0 8px 18px rgba(156,39,176,.18),0 0 0 2px rgba(156,39,176,.26)}
.menu-item.level-6:hover{box-shadow:0 8px 18px rgba(0,150,136,.18),0 0 0 2px rgba(0,150,136,.26)}

.menu-item-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}
.menu-item-info{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:8px;
    font-weight:500;
    color:#303133;
}
.menu-item-info strong{
    font-size:15px;
}
.menu-item-info i{
    font-size:18px;
}
.menu-item-actions{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}
.menu-item-actions .btn{
    padding:4px 12px;
    border-radius:var(--radius-base);
    font-size:12px;
}

.label{
    padding:3px 8px;
    border-radius:var(--radius-base);
    font-size:12px;
    font-weight:500;
    display:inline-flex;
    align-items:center;
    background:rgba(64,158,255,.12);
    color:#1a75d1;
}
.label-default{background:rgba(144,147,153,.18);color:#565a63}
.label-success{background:rgba(71,196,121,.18);color:#24995c}
.label-danger{background:rgba(255,123,123,.18);color:#cb3c3c}
.label-warning{background:rgba(240,165,0,.18);color:#b07600}
.text-muted{color:#909399;font-size:12px}

.modal.fixed-modal{
    position:fixed;
    inset:0;
    display:none;
    z-index:1050;
    background:rgba(0,0,0,.45);
    align-items:center;
    justify-content:center;
    padding:20px;
}
.modal.fixed-modal.show{display:flex}
.modal.dialog.fixed-dialog{
    max-width:680px;
    width:100%;
    margin:0;
}
.modal-content.fixed-content{
    border-radius:var(--radius-base);
    border:1px solid var(--menu-border);
    box-shadow:0 18px 40px rgba(31,45,61,.3);
    background:#fff;
    overflow:hidden;
}
.modal-header.fixed-header{
    padding:16px 22px;
    border-bottom:1px solid var(--menu-border);
    background:#f7f9fc;
}
.modal-title{
    margin:0;
    font-size:17px;
    font-weight:600;
    color:var(--menu-text);
}
.modal-body.fixed-body{
    padding:20px 24px;
    max-height:60vh;
    overflow:auto;
    scrollbar-width:none;
}
.modal-body.fixed-body::-webkit-scrollbar{display:none}
.modal-footer.fixed-footer{
    padding:16px 22px;
    border-top:1px solid var(--menu-border);
    background:#fafbfd;
    display:flex;
    justify-content:flex-end;
    gap:10px;
}

.form-group{
    margin-bottom:16px;
    width:100%;
}
.form-group label{
    font-weight:600;
    margin-bottom:6px;
    display:block;
    color:var(--menu-text);
}
.form-control{
    width:100%;
    border:1px solid var(--menu-border);
    border-radius:var(--radius-base);
    padding:9px 12px;
    font-size:14px;
    transition:border-color .2s ease,box-shadow .2s ease;
    background:#fff;
}
.form-control:focus{
    border-color:var(--menu-primary);
    outline:none;
    box-shadow:0 0 0 2px rgba(64,158,255,.15);
}
.input-group{
    display:flex;
    gap:8px;
    align-items:center;
}
.input-group-btn{
    position:relative;
}
.btn-icon-selector{
    border:none;
    background:transparent;
    cursor:pointer;
    color:var(--menu-muted);
    font-size:18px;
    width:34px;
    height:34px;
}
.btn-icon-selector:hover{color:var(--menu-primary)}
.color-picker-input{
    border:1px solid var(--menu-border);
    border-radius:var(--radius-base);
    height:40px;
    cursor:pointer;
    padding:2px;
}
#icon_preview{
    margin-top:8px;
    padding:8px 12px;
    background:#f4f6fb;
    border-radius:var(--radius-base);
    font-size:16px;
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--menu-text);
}

.btn{
    border:1px solid transparent;
    cursor:pointer;
    border-radius:var(--radius-base);
    font-weight:500;
    font-size:13px;
    padding:8px 14px;
    transition:background-color .2s ease,border-color .2s ease,color .2s ease;
}
.btn-primary{
    background:rgba(64,158,255,.12);
    color:#000;
    border-color:rgba(64,158,255,.35);
    box-shadow:none;
}
.btn-primary:hover{background:rgba(64,158,255,.18);border-color:rgba(64,158,255,.5);color:#000}
.btn-default{
    background:rgba(144,147,153,.12);
    border:1px solid rgba(144,147,153,.35);
    color:#000;
}
.btn-default:hover{background:rgba(144,147,153,.18);border-color:rgba(144,147,153,.5);color:#000}
.btn-success{
    background:rgba(103,194,58,.12);
    color:#000;
    border-color:rgba(103,194,58,.35);
    box-shadow:none;
}
.btn-success:hover{background:rgba(103,194,58,.18);border-color:rgba(103,194,58,.5);color:#000}
.btn-danger{
    background:rgba(245,108,108,.12);
    color:#000;
    border-color:rgba(245,108,108,.35);
    box-shadow:none;
}
.btn-danger:hover{background:rgba(245,108,108,.18);border-color:rgba(245,108,108,.5);color:#000}
.btn-info{
    background:rgba(144,147,153,.12);
    color:#000;
    border-color:rgba(144,147,153,.35);
    box-shadow:none;
}
.btn-info:hover{background:rgba(144,147,153,.18);border-color:rgba(144,147,153,.5);color:#000}
.btn-warning{
    background:rgba(230,162,60,.12);
    color:#000;
    border-color:rgba(230,162,60,.35);
    box-shadow:none;
}
.btn-warning:hover{background:rgba(230,162,60,.18);border-color:rgba(230,162,60,.5);color:#000}
.btn-xs{
    border-radius:var(--radius-base);
    padding:3px 10px;
    font-size:12px;
}

.icon-selector{
    max-height:320px;
    overflow:auto;
    border:1px solid var(--menu-border);
    border-radius:var(--radius-base);
    padding:14px;
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(60px,1fr));
    gap:10px;
    background:#fafbff;
}
.icon-selector::-webkit-scrollbar{
    width:6px;
}
.icon-selector::-webkit-scrollbar-thumb{
    background:rgba(64,158,255,.3);
    border-radius:var(--radius-base);
}
.icon-item{
    background:#fff;
    border:1px solid var(--menu-border);
    border-radius:var(--radius-base);
    padding:8px 4px;
    text-align:center;
    cursor:pointer;
    transition:all .2s ease;
    font-size:10px;
}
.icon-item i{
    font-size:18px;
    margin-bottom:4px;
    display:block;
}
.icon-item:hover{
    border-color:var(--menu-primary);
    color:var(--menu-primary);
    box-shadow:0 6px 14px rgba(64,158,255,.15);
}
.icon-item.selected{
    background:var(--menu-primary);
    color:#fff;
}

@media (max-width:768px){
    .app-content-body{padding:12px}
    .menu-header{flex-direction:column;align-items:flex-start}
    .menu-header-actions{width:100%;justify-content:flex-start}
    .menu-header .btn{width:100%}
    .menu-list-box{max-height:none;padding:16px}
    .menu-item{padding-left:28px}

    .menu-admin-dialog,.menu-icon-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    .menu-admin-dialog .el-dialog__body,.menu-icon-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    .menu-admin-dialog .el-dialog__footer,.menu-icon-dialog .el-dialog__footer{padding-top:10px}

    .menu-admin-dialog .dialog-footer{display:flex;gap:10px}
    .menu-admin-dialog .dialog-footer .btn{flex:1 1 0;min-width:0}

    .el-message-box{width:calc(100% - 24px)!important}
    .el-message-box__btns{display:flex;gap:10px}
    .el-message-box__btns button{flex:1 1 0;min-width:0}
}

.menu-card .btn,
.menu-card .btn:hover,
.menu-card .btn:focus{
    color:#000 !important;
}

.menu-card *,
.menu-card *::before,
.menu-card *::after{
    scrollbar-width:none;
    -ms-overflow-style:none;
}
.menu-card *::-webkit-scrollbar{
    width:0 !important;
    height:0 !important;
    display:none;
}

/* 夜间模式适配（不改布局与功能） */
html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .menu-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 1px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .menu-header{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .menu-title{color:#ffffff}
html.iwk-theme-dark .menu-desc{color:#e5e7eb}

html.iwk-theme-dark .menu-list-container::-webkit-scrollbar-thumb{background:rgba(255,255,255,.18)}

html.iwk-theme-dark .menu-item{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.12);box-shadow:0 1px 2px rgba(0,0,0,.20)}
html.iwk-theme-dark .menu-item:hover{box-shadow:0 6px 16px rgba(0,0,0,.30)}
html.iwk-theme-dark .menu-item-info{color:#f3f4f6}
html.iwk-theme-dark .menu-item-info strong{color:#ffffff}

html.iwk-theme-dark .label{color:#dbeafe}
html.iwk-theme-dark .label-default{background:rgba(255,255,255,.10);color:#e5e7eb}
html.iwk-theme-dark .label-success{background:rgba(103,194,58,.16);color:#bbf7d0}
html.iwk-theme-dark .label-danger{background:rgba(245,108,108,.16);color:#fecaca}
html.iwk-theme-dark .label-warning{background:rgba(230,162,60,.16);color:#fde68a}
html.iwk-theme-dark .text-muted{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .modal.fixed-modal{background:rgba(0,0,0,.55)}
html.iwk-theme-dark .modal-content.fixed-content{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.45)}
html.iwk-theme-dark .modal-header.fixed-header{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-footer.fixed-footer{background:#3a404a;border-top-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-title{color:#ffffff}

html.iwk-theme-dark .form-group label{color:#ffffff}
html.iwk-theme-dark .form-control{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .form-control:focus{border-color:rgba(96,165,250,.65);box-shadow:0 0 0 2px rgba(96,165,250,.18)}
html.iwk-theme-dark .btn-icon-selector{color:rgba(255,255,255,.70)}
html.iwk-theme-dark .btn-icon-selector:hover{color:#ffffff}
html.iwk-theme-dark .color-picker-input{background:#2b2f36;border-color:rgba(255,255,255,.14)}
html.iwk-theme-dark #icon_preview{background:#2b2f36;color:#ffffff}
html.iwk-theme-dark .icon-selector{background:#2b2f36;border-color:rgba(255,255,255,.12)}
html.iwk-theme-dark .icon-item{background:#343a43;border-color:rgba(255,255,255,.12)}
html.iwk-theme-dark .icon-item:hover{box-shadow:0 6px 14px rgba(0,0,0,.35)}

/* 夜间模式下按钮文字不应被强制为黑色 */
html.iwk-theme-dark .menu-card .btn,html.iwk-theme-dark .menu-card .btn:hover,html.iwk-theme-dark .menu-card .btn:focus{color:inherit!important}

html.iwk-theme-dark .el-dialog{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__title{color:#ffffff}
html.iwk-theme-dark .el-dialog__body{color:rgba(255,255,255,.80)}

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
</style>

<div id="menuApp">
  <div class="app-content-body">
      <div class="menu-card">
          <div class="menu-header">
              <div>
                  <h4 class="menu-title">菜单管理</h4>
              </div>
              <div class="menu-header-actions">
                  <button type="button" class="btn btn-primary" onclick="addMenu(0, 1)">
                      <i class="mdi mdi-plus"></i> 添加一级菜单
                  </button>
              </div>
          </div>
          <div class="menu-list-container">
              <div id="menu-list"></div>
          </div>
      </div>
  </div>

  <el-dialog :title="menuDialogTitle" :visible.sync="menuDialogVisible" width="680px" :close-on-click-modal="false" :close-on-press-escape="true" custom-class="menu-admin-dialog">
      <div class="modal-body fixed-body" style="padding:0;max-height:60vh;overflow:auto;">
          <form id="menuForm">
              <input type="hidden" id="menu_id" name="id" value="0">
              <input type="hidden" id="parent_id" name="parent_id" value="0">
              
              <div class="form-group">
                  <label>菜单名称 <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="menu_name" name="menu_name" required>
              </div>
              
              <div class="form-group">
                  <label>父级菜单</label>
                  <select class="form-control" id="parent_menu" name="parent_menu">
                      <option value="0">无（一级菜单）</option>
                  </select>
              </div>
              
              <div class="form-group">
                  <label>菜单类型</label>
                  <select class="form-control" id="menu_type" name="menu_type">
                      <option value="1">链接菜单（可点击跳转）</option>
                      <option value="2">展开菜单（仅展开子菜单）</option>
                  </select>
              </div>
              
              <div class="form-group" id="link_url_group">
                  <label>链接地址</label>
                  <input type="text" class="form-control" id="link_url" name="link_url" placeholder="如：home、../chat、zzbz">
                  <small class="text-muted">填写相对路径，如：home、../chat、zzbz</small>
              </div>
              
              <div class="form-group">
                  <label>MDI图标名称</label>
                  <div class="input-group" style="position: relative;">
                      <input type="text" class="form-control" id="icon_name" name="icon_name" placeholder="如：view-dashboard">
                      <span class="input-group-btn">
                          <button type="button" class="btn-icon-selector" onclick="showIconSelector()" title="选择图标">
                              <i class="mdi mdi-palette"></i>
                          </button>
                      </span>
                  </div>
                  <div id="icon_preview" style="margin-top: 8px;"></div>
              </div>
              
              <div class="form-group">
                  <label>图标颜色</label>
                  <div class="input-group">
                      <input type="color" class="form-control color-picker-input" id="icon_color" name="icon_color" value="#666666" style="width: 80px; min-width: 80px; flex-shrink: 0;">
                      <input type="text" class="form-control" id="icon_color_text" value="#666666" style="flex: 1; min-width: 0;">
                  </div>
              </div>
              
              <div class="form-group">
                  <label>排序序号</label>
                  <input type="number" class="form-control" id="sort_order" name="sort_order" value="0">
                  <small class="text-muted">数字越小越靠前</small>
              </div>
              
              <div class="form-group">
                  <label>权限类型</label>
                  <select class="form-control" id="permission_type" name="permission_type">
                      <option value="0">所有用户可见</option>
                      <option value="1">仅站长(uid=1)可见</option>
                      <option value="2">仅站长(uuid=1)可见</option>
                  </select>
              </div>
              
              <div class="form-group">
                  <label>是否显示</label>
                  <select class="form-control" id="is_show" name="is_show">
                      <option value="1">显示</option>
                      <option value="0">隐藏</option>
                  </select>
              </div>
          </form>
      </div>
      <span slot="footer" class="dialog-footer">
          <button type="button" class="btn btn-default" onclick="closeMenuModal()">取消</button>
          <button type="button" class="btn btn-primary" onclick="saveMenu()">保存</button>
      </span>
  </el-dialog>

  <el-dialog title="选择图标" :visible.sync="iconDialogVisible" width="520px" :close-on-click-modal="false" :close-on-press-escape="true" custom-class="menu-icon-dialog">
      <div class="icon-selector" id="iconSelector"></div>
      <span slot="footer" class="dialog-footer">
          <button type="button" class="btn btn-default" onclick="closeIconModal()">关闭</button>
      </span>
  </el-dialog>
</div>

<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>

<script>
var menuVm = null;
function ensureMenuVm() {
    if (menuVm) return menuVm;
    menuVm = new Vue({
        el: '#menuApp',
        data: function(){
            return {
                menuDialogVisible: false,
                iconDialogVisible: false,
                menuDialogTitle: '添加菜单'
            };
        }
    });
    return menuVm;
}

function menuToast(type, message) {
    try {
        var vm = ensureMenuVm();
        vm.$message({type: type, message: message, duration: 1600});
    } catch (e) {
        try { alert(message); } catch (e2) {}
    }
}

function menuConfirm(message) {
    var vm = ensureMenuVm();
    return vm.$confirm(message, '操作提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning',
        closeOnClickModal: false
    });
}

function menuLoading(text) {
    var vm = ensureMenuVm();
    return vm.$loading({lock:true, text: text || '加载中...', background:'rgba(0,0,0,.35)'});
}

let menuTree = [];
let iconList = [];

function captureUiState() {
    const expandedIds = [];
    $('[id^="sub-menu-"]').each(function() {
        const $sub = $(this);
        const id = String($sub.attr('id') || '').replace('sub-menu-', '');
        if (!$sub.is(':hidden')) {
            expandedIds.push(id);
        }
    });
    const scrollTop = $('.menu-list-container').scrollTop() || 0;
    return { expandedIds, scrollTop };
}

function restoreUiState(state) {
    if (!state) return;
    const expandedSet = new Set((state.expandedIds || []).map(String));

    $('[id^="sub-menu-"]').each(function() {
        const $sub = $(this);
        const id = String($sub.attr('id') || '').replace('sub-menu-', '');
        if (expandedSet.has(id)) {
            $sub.show();
            const $btn = $('.menu-item[data-id="' + id + '"]').find('button[onclick^="toggleMenu("]');
            if ($btn.length) {
                $btn.text('折叠').removeClass('btn-info').addClass('btn-warning');
            }
        } else {
            $sub.hide();
            const $btn = $('.menu-item[data-id="' + id + '"]').find('button[onclick^="toggleMenu("]');
            if ($btn.length) {
                $btn.text('展开').removeClass('btn-warning').addClass('btn-info');
            }
        }
    });

    if (typeof state.scrollTop === 'number') {
        $('.menu-list-container').scrollTop(state.scrollTop);
    }
}

function sortMenusInPlace(items) {
    if (!Array.isArray(items)) return;
    items.sort((a, b) => (parseInt(a.sort_order, 10) - parseInt(b.sort_order, 10)) || (parseInt(a.id, 10) - parseInt(b.id, 10)));
    for (let i = 0; i < items.length; i++) {
        const it = items[i];
        if (it && Array.isArray(it.children) && it.children.length) {
            sortMenusInPlace(it.children);
        }
    }
}

function rerenderAllPreserveState() {
    const state = captureUiState();
    updateMenuTree();
    restoreUiState(state);
}

function rerenderParentChildren(parentId) {
    const pid = parseInt(parentId, 10) || 0;
    if (!pid) {
        sortMenusInPlace(menuTree);
        rerenderAllPreserveState();
        return;
    }

    const parent = findMenuById(menuTree, pid);
    if (!parent) {
        sortMenusInPlace(menuTree);
        rerenderAllPreserveState();
        return;
    }

    if (!Array.isArray(parent.children)) parent.children = [];
    parent.children.sort((a, b) => (parseInt(a.sort_order, 10) - parseInt(b.sort_order, 10)) || (parseInt(a.id, 10) - parseInt(b.id, 10)));

    const state = captureUiState();
    ensureParentToggleButton(pid);
    const $sub = ensureParentSubContainer(pid);
    if ($sub && $sub.length) {
        $sub.empty();
        parent.children.forEach(function(child) {
            $sub.append(buildSingleMenuItemHtml(child, parseInt(child.level, 10) || 2));
        });
    } else {
        rerenderAllPreserveState();
        return;
    }
    restoreUiState(state);
}

function buildSingleMenuItemHtml(item, level) {
    const indent = '&nbsp;&nbsp;&nbsp;&nbsp;'.repeat(Math.max(0, level - 1));
    const iconHtml = item.icon_name ? `<i class="mdi mdi-${item.icon_name}" style="color: ${item.icon_color || '#666'};"></i> ` : '';
    const linkHtml = item.link_url ? `<span class="text-muted">(${item.link_url})</span>` : '';
    const hasChildren = item.children && item.children.length > 0;
    let isExpanded = item.menu_name.indexOf('资产') !== -1;
    let toggleBtnHtml = '';
    if (hasChildren) {
        const btnText = isExpanded ? '折叠' : '展开';
        const btnClass = isExpanded ? 'btn-warning' : 'btn-info';
        toggleBtnHtml = `<button class="btn btn-xs ${btnClass}" onclick="toggleMenu(this, ${item.id})">${btnText}</button>`;
    }

    const levelClass = (level <= 6) ? 'level-' + level : 'level-other';
    const canAddChild = (parseInt(item.level, 10) || 0) < 6;

    return `
        <li class="menu-item ${levelClass}" data-id="${item.id}">
            <div class="menu-item-header">
                <div class="menu-item-info">
                    ${indent}
                    ${iconHtml}
                    <strong>${item.menu_name}</strong>
                    ${linkHtml}
                    <span class="label label-info">${getMenuTypeText(item.menu_type)}</span>
                    <span class="label label-default">${getLevelText(item.level)}</span>
                    <span class="label ${item.is_show ? 'label-success' : 'label-danger'}">${item.is_show ? '显示' : '隐藏'}</span>
                    <span class="label label-warning">排序: ${item.sort_order}</span>
                </div>
                <div class="menu-item-actions">
                    <button class="btn btn-xs btn-primary" onclick="editMenu(${item.id})">编辑</button>
                    ${canAddChild ? `<button class="btn btn-xs btn-success" onclick="addMenu(${item.id}, ${item.level + 1})">添加子菜单</button>` : ''}
                    <button class="btn btn-xs btn-danger" onclick="deleteMenu(${item.id})">删除</button>
                    ${toggleBtnHtml}
                </div>
            </div>
        </li>
    `;
}

function findMenuAndParent(items, id, parent = null) {
    if (!Array.isArray(items) || items.length === 0) return null;
    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        if (String(item.id) === String(id)) {
            return { item, parent };
        }
        if (item.children && item.children.length) {
            const found = findMenuAndParent(item.children, id, item);
            if (found) return found;
        }
    }
    return null;
}

function ensureParentToggleButton(parentId) {
    const $parentItem = $('.menu-item[data-id="' + parentId + '"]');
    if (!$parentItem.length) return;
    const $actions = $parentItem.find('.menu-item-actions');
    if (!$actions.length) return;
    const $toggleBtn = $actions.find('button[onclick^="toggleMenu("]');
    if ($toggleBtn.length) return;

    const btnHtml = `<button class="btn btn-xs btn-warning" onclick="toggleMenu(this, ${parentId})">折叠</button>`;
    $actions.append(btnHtml);
}

function ensureParentSubContainer(parentId) {
    let $sub = $('#sub-menu-' + parentId);
    if ($sub.length) return $sub;

    const parent = findMenuById(menuTree, parentId);
    const hasChildren = !!(parent && parent.children && parent.children.length);
    if (!hasChildren) return null;

    const html = `<ul class="menu-tree" id="sub-menu-${parentId}" style="display: block"></ul>`;
    const $parentLi = $('.menu-item[data-id="' + parentId + '"]');
    if ($parentLi.length) {
        $parentLi.after(html);
        $sub = $('#sub-menu-' + parentId);
        return $sub;
    }
    return null;
}

function insertMenuItem(newItem) {
    if (!newItem.id) {
        newItem.id = Date.now();
    }

    if (!newItem.parent_id) {
        menuTree.push(newItem);
        sortMenusInPlace(menuTree);
        rerenderAllPreserveState();
        return;
    }

    const parent = findMenuById(menuTree, newItem.parent_id);
    if (!parent) {
        menuTree.push(newItem);
        updateMenuTree();
        return;
    }

    if (!Array.isArray(parent.children)) parent.children = [];
    parent.children.push(newItem);
    rerenderParentChildren(newItem.parent_id);
}

function updateMenuItem(updated) {
    const found = findMenuAndParent(menuTree, updated.id);
    if (!found || !found.item) {
        rerenderAllPreserveState();
        return;
    }

    const oldParentId = parseInt(found.item.parent_id, 10) || 0;
    const newParentId = parseInt(updated.parent_id, 10) || 0;

    if (oldParentId === newParentId) {
        Object.assign(found.item, updated);
        rerenderParentChildren(oldParentId);
        return;
    }

    const moving = Object.assign({}, found.item, updated);
    removeMenuById(menuTree, updated.id);
    removeMenuDom(updated.id);
    if (oldParentId) {
        updateParentAfterChildChange(oldParentId);
        rerenderParentChildren(oldParentId);
    }

    let newLevel = 1;
    if (newParentId) {
        const p = findMenuById(menuTree, newParentId);
        newLevel = (p && p.level) ? (parseInt(p.level, 10) + 1) : 2;
    }
    moving.parent_id = newParentId;
    moving.level = newLevel;
    moving.children = moving.children || [];
    insertMenuItem(moving);
    rerenderParentChildren(newParentId);
}

// 页面加载时初始化
$(document).ready(function() {
    ensureMenuVm();
    loadMenus();
    loadIcons();
    
    // 颜色选择器同步
    $('#icon_color').on('input', function() {
        $('#icon_color_text').val($(this).val());
    });
    $('#icon_color_text').on('input', function() {
        $('#icon_color').val($(this).val());
    });
    
    // 菜单类型变化
    $('#menu_type').on('change', function() {
        if ($(this).val() == '2') {
            $('#link_url_group').hide();
        } else {
            $('#link_url_group').show();
        }
    });
    
    // 图标名称变化时预览
    $('#icon_name').on('input', function() {
        updateIconPreview();
    });
    $('#icon_color').on('input', function() {
        updateIconPreview();
    });
    
    // 点击模态框背景关闭
    // 禁用点击遮罩关闭弹窗
    $(document).on('click', '.el-dialog__wrapper', function(e) {
        if (e.target === this) {
            menuToast('info', '请使用底部按钮关闭弹窗');
        }
    });
});

// 关闭菜单弹窗
function closeMenuModal() {
    ensureMenuVm().menuDialogVisible = false;
}

// 关闭图标弹窗
function closeIconModal() {
    ensureMenuVm().iconDialogVisible = false;
}

// 加载菜单列表
function loadMenus() {
    $.ajax({
        url: '../api/menu.php?act=list',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code == 1) {
                menuTree = res.data;
                updateMenuTree();
            } else {
                menuToast('error', res.msg);
            }
        },
        error: function() {
            menuToast('error', '加载失败');
        }
    });
}

// 加载图标列表
function loadIcons() {
    $.ajax({
        url: '../api/menu.php?act=icons',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code == 1) {
                iconList = res.data;
            }
        }
    });
}

// 渲染菜单树 (修改重点：添加了 1-6 级样式)
function renderMenuTree(items = null, level = 1) {
    items = items || menuTree;
    let html = '<ul class="menu-tree">';
    
    items.forEach(function(item) {
        const indent = '&nbsp;&nbsp;&nbsp;&nbsp;'.repeat(level - 1);
        const iconHtml = item.icon_name ? `<i class="mdi mdi-${item.icon_name}" style="color: ${item.icon_color || '#666'};"></i> ` : '';
        const linkHtml = item.link_url ? `<span class="text-muted">(${item.link_url})</span>` : '';
        
        // 判断是否有子菜单
        const hasChildren = item.children && item.children.length > 0;
        
        // 默认状态逻辑：如果菜单名称包含 "资产"，则展开(true)，否则折叠(false)
        let isExpanded = item.menu_name.indexOf('资产') !== -1;
        
        // 如果没有子菜单，不需要展开折叠按钮
        let toggleBtnHtml = '';
        if (hasChildren) {
            const btnText = isExpanded ? '折叠' : '展开';
            const btnClass = isExpanded ? 'btn-warning' : 'btn-info';
            toggleBtnHtml = `<button class="btn btn-xs ${btnClass}" onclick="toggleMenu(this, ${item.id})">${btnText}</button>`;
        }
        
        // --- 核心修改：动态添加 level-x 类，支持到6级 ---
        const levelClass = (level <= 6) ? 'level-' + level : 'level-other';
        // ---------------------------------

        const canAddChild = (parseInt(item.level, 10) || 0) < 6;
        
        html += `
            <li class="menu-item ${levelClass}" data-id="${item.id}">
                <div class="menu-item-header">
                    <div class="menu-item-info">
                        ${indent}
                        ${iconHtml}
                        <strong>${item.menu_name}</strong>
                        ${linkHtml}
                        <span class="label label-info">${getMenuTypeText(item.menu_type)}</span>
                        <span class="label label-default">${getLevelText(item.level)}</span>
                        <span class="label ${item.is_show ? 'label-success' : 'label-danger'}">${item.is_show ? '显示' : '隐藏'}</span>
                        <span class="label label-warning">排序: ${item.sort_order}</span>
                    </div>
                    <div class="menu-item-actions">
                        <button class="btn btn-xs btn-primary" onclick="editMenu(${item.id})">编辑</button>
                        ${canAddChild ? `<button class="btn btn-xs btn-success" onclick="addMenu(${item.id}, ${item.level + 1})">添加子菜单</button>` : ''}
                        <button class="btn btn-xs btn-danger" onclick="deleteMenu(${item.id})">删除</button>
                        ${toggleBtnHtml}
                    </div>
                </div>
            </li>
        `;
        
        if (hasChildren) {
            // 递归渲染子菜单
            let childrenHtml = renderMenuTree(item.children, level + 1);
            
            // 给子菜单容器添加 ID 和显示状态
            const displayStyle = isExpanded ? 'block' : 'none';
            childrenHtml = childrenHtml.replace('<ul class="menu-tree">', `<ul class="menu-tree" id="sub-menu-${item.id}" style="display: ${displayStyle}">`);
            
            html += childrenHtml;
        }
    });
    
    html += '</ul>';
    return html;
}

// 切换菜单折叠/展开状态
function toggleMenu(btn, id) {
    const $subMenu = $('#sub-menu-' + id);
    const isHidden = $subMenu.is(':hidden');
    
    $subMenu.slideToggle();
    
    if (isHidden) {
        $(btn).text('折叠').removeClass('btn-info').addClass('btn-warning');
    } else {
        $(btn).text('展开').removeClass('btn-warning').addClass('btn-info');
    }
}

// 更新渲染
function updateMenuTree() {
    $('#menu-list').html(renderMenuTree());
}

// 获取菜单类型文本
function getMenuTypeText(type) {
    return type == 1 ? '链接' : '展开';
}

// 获取层级文本 (修改：支持到6级)
function getLevelText(level) {
    const texts = ['', '一级', '二级', '三级', '四级', '五级', '六级'];
    return texts[level] || level + '级';
}

// 添加菜单
function addMenu(parentId, level) {
    if (level > 6) {
        menuToast('error', '菜单层级不能超过6级');
        return;
    }
    var vm = ensureMenuVm();
    vm.menuDialogTitle = '添加菜单';
    vm.menuDialogVisible = true;
    vm.$nextTick(function() {
        var formEl = document.getElementById('menuForm');
        if (formEl && typeof formEl.reset === 'function') {
            formEl.reset();
        }
        $('#menu_id').val('0');
        $('#parent_id').val(parentId);

        // 加载父级菜单选项
        loadParentMenus(parentId);

        // 设置默认层级限制 (修改：放宽到6级)
        if (level >= 6) {
            $('#menu_type').val(1).trigger('change');
            $('#menu_type').prop('disabled', true); // 最后一级强制为链接
        } else {
            $('#menu_type').prop('disabled', false);
        }

        updateIconPreview();
    });
}

// 编辑菜单
function editMenu(id) {
    $.ajax({
        url: '../api/menu.php?act=get&id=' + id,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.code == 1) {
                const menu = res.data;
                $('#menu_id').val(menu.id);
                $('#parent_id').val(menu.parent_id);
                $('#menu_name').val(menu.menu_name);
                $('#menu_type').val(menu.menu_type).trigger('change');
                $('#link_url').val(menu.link_url || '');
                $('#icon_name').val(menu.icon_name || '');
                $('#icon_color').val(menu.icon_color || '#666666');
                $('#icon_color_text').val(menu.icon_color || '#666666');
                $('#sort_order').val(menu.sort_order);
                $('#permission_type').val(menu.permission_type);
                $('#is_show').val(menu.is_show);
                
                loadParentMenus(menu.parent_id, menu.id);

                ensureMenuVm().menuDialogTitle = '编辑菜单';
                ensureMenuVm().menuDialogVisible = true;
                updateIconPreview();
            } else {
                menuToast('error', res.msg);
            }
        }
    });
}

// 加载父级菜单选项
function loadParentMenus(selectedId = 0, excludeId = 0) {
    function buildOptions(items, level = 0, prefix = '') {
        let options = '';
        items.forEach(function(item) {
            if (item.id != excludeId) {
                const indent = prefix + (level > 0 ? '├─ ' : '');
                options += `<option value="${item.id}" ${item.id == selectedId ? 'selected' : ''}>${indent}${item.menu_name}</option>`;
                if (item.children && item.children.length > 0) {
                    options += buildOptions(item.children, level + 1, prefix + '&nbsp;&nbsp;&nbsp;&nbsp;');
                }
            }
        });
        return options;
    }
    
    $('#parent_menu').html('<option value="0">无（一级菜单）</option>' + buildOptions(menuTree));
}

// 保存菜单
function saveMenu() {
    const formData = {
        id: $('#menu_id').val(),
        parent_id: $('#parent_menu').val(),
        menu_name: $('#menu_name').val(),
        menu_type: $('#menu_type').val(),
        link_url: $('#link_url').val(),
        icon_name: $('#icon_name').val(),
        icon_color: $('#icon_color').val(),
        sort_order: $('#sort_order').val(),
        permission_type: $('#permission_type').val(),
        is_show: $('#is_show').val()
    };
    
    if (!formData.menu_name) {
        menuToast('error', '请输入菜单名称');
        return;
    }
    
    if (formData.menu_type == 1 && !formData.link_url) {
        menuToast('error', '链接菜单必须填写链接地址');
        return;
    }
    
    const act = formData.id == '0' ? 'add' : 'edit';
    const loadInst = menuLoading('正在保存...');
    
    $.ajax({
        url: '../api/menu.php?act=' + act,
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            try { loadInst.close(); } catch (e) {}
            if (res.code == 1) {
                menuToast('success', res.msg);
                closeMenuModal();
                if (act === 'add') {
                    const newId = res.data && res.data.id ? res.data.id : 0;
                    const newLevel = res.data && res.data.level ? res.data.level : (parseInt(formData.parent_id, 10) > 0 ? 2 : 1);
                    const newItem = {
                        id: newId,
                        parent_id: parseInt(formData.parent_id, 10) || 0,
                        menu_name: formData.menu_name,
                        icon_name: formData.icon_name || null,
                        icon_color: formData.icon_color || '#666666',
                        link_url: (parseInt(formData.menu_type, 10) === 2) ? null : formData.link_url,
                        menu_type: parseInt(formData.menu_type, 10) || 1,
                        sort_order: parseInt(formData.sort_order, 10) || 0,
                        permission_type: parseInt(formData.permission_type, 10) || 0,
                        is_show: parseInt(formData.is_show, 10) || 0,
                        level: parseInt(newLevel, 10) || 1,
                        children: []
                    };
                    insertMenuItem(newItem);
                } else {
                    const updated = {
                        id: parseInt(formData.id, 10) || 0,
                        parent_id: parseInt(formData.parent_id, 10) || 0,
                        menu_name: formData.menu_name,
                        icon_name: formData.icon_name || null,
                        icon_color: formData.icon_color || '#666666',
                        link_url: (parseInt(formData.menu_type, 10) === 2) ? null : formData.link_url,
                        menu_type: parseInt(formData.menu_type, 10) || 1,
                        sort_order: parseInt(formData.sort_order, 10) || 0,
                        permission_type: parseInt(formData.permission_type, 10) || 0,
                        is_show: parseInt(formData.is_show, 10) || 0
                    };
                    updateMenuItem(updated);
                }
            } else {
                menuToast('error', res.msg);
            }
        },
        error: function() {
            try { loadInst.close(); } catch (e) {}
            menuToast('error', '操作失败');
        }
    });
}

// 删除菜单
function deleteMenu(id) {
    menuConfirm('确定要删除这个菜单吗？如果菜单有子菜单，请先删除子菜单。').then(function() {
        $.ajax({
            url: '../api/menu.php?act=delete&id=' + id,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.code == 1) {
                    menuToast('success', res.msg);
                    const parentId = findParentIdById(menuTree, id);
                    removeMenuById(menuTree, id);
                    removeMenuDom(id);
                    if (parentId) {
                        updateParentAfterChildChange(parentId);
                    }
                } else {
                    menuToast('error', res.msg);
                }
            }
        });
    }).catch(function(){});
}

function removeMenuDom(id) {
    const $item = $('.menu-item[data-id="' + id + '"]');
    if ($item && $item.length) {
        $item.remove();
    }
    const $sub = $('#sub-menu-' + id);
    if ($sub && $sub.length) {
        $sub.remove();
    }
}

function removeMenuById(items, id) {
    if (!Array.isArray(items) || items.length === 0) return false;
    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        if (String(item.id) === String(id)) {
            items.splice(i, 1);
            return true;
        }
        if (item.children && item.children.length) {
            const removed = removeMenuById(item.children, id);
            if (removed) {
                if (item.children.length === 0) {
                    delete item.children;
                }
                return true;
            }
        }
    }
    return false;
}

function findParentIdById(items, id, parentId = 0) {
    if (!Array.isArray(items) || items.length === 0) return 0;
    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        if (String(item.id) === String(id)) {
            return parentId;
        }
        if (item.children && item.children.length) {
            const found = findParentIdById(item.children, id, item.id);
            if (found) return found;
        }
    }
    return 0;
}

function findMenuById(items, id) {
    if (!Array.isArray(items) || items.length === 0) return null;
    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        if (String(item.id) === String(id)) return item;
        if (item.children && item.children.length) {
            const found = findMenuById(item.children, id);
            if (found) return found;
        }
    }
    return null;
}

function updateParentAfterChildChange(parentId) {
    const parent = findMenuById(menuTree, parentId);
    const hasChildren = !!(parent && parent.children && parent.children.length);

    if (!hasChildren) {
        $('#sub-menu-' + parentId).remove();
        const $parentItem = $('.menu-item[data-id="' + parentId + '"]');
        const $toggleBtn = $parentItem.find('button[onclick^="toggleMenu("]');
        if ($toggleBtn && $toggleBtn.length) {
            $toggleBtn.remove();
        }
    }
}

// 显示图标选择器
function showIconSelector() {
    let html = '';
    iconList.forEach(function(icon) {
        html += `
            <div class="icon-item" onclick="selectIcon('${icon}')">
                <i class="mdi mdi-${icon}"></i>
                <div>${icon}</div>
            </div>
        `;
    });
    $('#iconSelector').html(html);
    ensureMenuVm().iconDialogVisible = true;
}

// 选择图标
function selectIcon(iconName) {
    $('#icon_name').val(iconName);
    closeIconModal();
    updateIconPreview();
}

// 更新图标预览
function updateIconPreview() {
    const iconName = $('#icon_name').val();
    const iconColor = $('#icon_color').val();
    if (iconName) {
        $('#icon_preview').html(`<i class="mdi mdi-${iconName}" style="color: ${iconColor};"></i> ${iconName}`);
    } else {
        $('#icon_preview').html('');
    }
}
</script>
</body>
</html>