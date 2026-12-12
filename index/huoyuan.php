<?php
$title='货源设置';
require_once('headiwk.php');
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
?>

<link rel="stylesheet" href="../assets/css/element.css">
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
*{box-sizing:border-box;scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 2px 8px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:20px}
.page-title{text-align:center;padding:28px 0 16px;border-bottom:1px solid #eceff3;margin-bottom:20px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.settings-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:nowrap;padding:0 0 12px;margin-bottom:16px;border-bottom:1px solid #e5e7eb}
.toolbar-info{flex:1 1 auto;min-width:0}
.toolbar-info h2{margin:0;font-size:20px;font-weight:600;color:#1f2d3d}
.toolbar-info p{margin:6px 0 0;font-size:13px;color:#6b7280}
.toolbar-actions{display:flex;gap:12px;flex-wrap:nowrap;margin-left:auto}
.toolbar-actions-dropdown .el-dropdown-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#409eff;
    color:#fff;
    padding:10px 18px;
    border-radius:var(--radius-base);
    cursor:pointer;
    font-weight:600;
}
.toolbar-actions-dropdown .el-dropdown-link .el-icon--right{margin-left:6px}
.toolbar-actions-dropdown .el-dropdown-menu{
    min-width:160px;
}
.toolbar-actions-dropdown .el-dropdown-menu__item{
    display:flex;
    align-items:center;
    gap:6px;
}
.stat-chips{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:16px}
.stat-chip{background:#fff;border:1px solid #e5e7eb;border-radius:var(--radius-base);padding:12px 16px;min-width:160px}
.stat-chip p{margin:0;font-size:13px;color:#6b7280}
.stat-chip h3{margin:6px 0 0;font-size:22px;font-weight:600;color:#1f2d3d}
.source-table-card{background:transparent;border-radius:0;box-shadow:none;padding:0;margin-top:10px}
.source-table-wrapper{width:100%;overflow-x:auto;position:relative}
.source-table{width:100%;border-collapse:separate;border-spacing:0;min-width:1000px}
.source-table thead th{background:#f8f9fb;padding:14px 12px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap;vertical-align:middle}
.source-table tbody td{padding:14px 12px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle}
.source-table tbody tr:last-child td{border-bottom:none}
.source-table tbody tr:hover{background:#f8fbff}
.table-empty{text-align:center;padding:40px 0;color:#9ca3af;font-size:14px}
.table-loading{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(255,255,255,.7);display:flex;align-items:center;justify-content:center;border-radius:var(--radius-base);font-size:14px;color:#606266;z-index:2}
.source-table tbody td.ops-column{padding:14px 12px;text-align:center;white-space:nowrap}
.source-table tbody td.ops-column .el-button{margin:0 4px}
.ops-actions{display:flex;align-items:center;justify-content:center;gap:12px;height:100%}
.ops-actions .el-button{min-width:64px;display:inline-flex;align-items:center;justify-content:center}
.masked-text,.unmasked-text{display:inline-flex;align-items:center;padding:4px 10px;border-radius:var(--radius-base);font-family:monospace;font-size:12px;cursor:pointer;transition:all .2s ease;border:1px solid transparent;white-space:nowrap;max-width:260px;overflow:hidden;text-overflow:ellipsis}
.masked-text{background:#f5f5f5;color:#7c818b;border-color:#ebeef5}
.masked-text:hover{border-color:#c7cbd4}
.unmasked-text{background:#fff7e6;color:#b36b00;border-color:#ffd591}
.unmasked-text:hover{border-color:#ffb347}
.masked-text::after{content:" · 点击查看";font-size:11px;color:#9ca3af;margin-left:4px}
.unmasked-text::after{content:" · 点击隐藏";font-size:11px;color:#d97706;margin-left:4px}
 .status-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 10px;border-radius:var(--radius-base);font-size:12px;font-weight:600;white-space:nowrap;border:1px solid transparent}
 .status-badge.checking{background:#f3f4f6;color:#6b7280;border-color:#e5e7eb}
 .status-badge.available{background:rgba(16,185,129,.12);color:#059669;border-color:rgba(16,185,129,.25)}
 .status-badge.unavailable{background:rgba(248,113,113,.12);color:#dc2626;border-color:rgba(248,113,113,.25)}
 .source-table thead th.status-col,.source-table tbody td.status-col{width:90px}

 .source-name{font-weight:600;text-align:left}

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

 .toolbar-actions-dropdown .el-dropdown-link{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 .toolbar-actions-dropdown .el-dropdown-link:hover{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
 }

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}

 html.iwk-theme-dark .settings-toolbar{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .toolbar-info h2{color:#ffffff}
 html.iwk-theme-dark .toolbar-info p{color:rgba(255,255,255,.72)}

 html.iwk-theme-dark .stat-chip{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .stat-chip p{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .stat-chip h3{color:#ffffff}

 html.iwk-theme-dark .source-table{background:#343a43}
 html.iwk-theme-dark .source-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .source-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .source-table tbody tr:hover{background:rgba(255,255,255,.06)}
 html.iwk-theme-dark .source-table tbody tr:hover td{color:#e5e7eb}
 html.iwk-theme-dark .source-name{color:#ffffff!important}
 html.iwk-theme-dark .table-empty{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .table-loading{background:rgba(0,0,0,.25);color:rgba(255,255,255,.80)}

 html.iwk-theme-dark .masked-text{background:rgba(255,255,255,.08);color:rgba(255,255,255,.72);border-color:rgba(255,255,255,.12)}
 html.iwk-theme-dark .masked-text:hover{border-color:rgba(255,255,255,.22)}
 html.iwk-theme-dark .unmasked-text{background:rgba(245,158,11,.16);color:#fde68a;border-color:rgba(245,158,11,.35)}
 html.iwk-theme-dark .unmasked-text:hover{border-color:rgba(245,158,11,.55)}
 html.iwk-theme-dark .masked-text::after,html.iwk-theme-dark .unmasked-text::after{color:rgba(255,255,255,.60)}

 html.iwk-theme-dark .status-badge.checking{background:rgba(255,255,255,.10);color:rgba(255,255,255,.72);border-color:rgba(255,255,255,.12)}
 html.iwk-theme-dark .status-badge.available{background:rgba(16,185,129,.16);color:#bbf7d0;border-color:rgba(16,185,129,.25)}
 html.iwk-theme-dark .status-badge.unavailable{background:rgba(248,113,113,.18);color:#fecaca;border-color:rgba(248,113,113,.25)}

 html.iwk-theme-dark .el-dropdown-menu{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dropdown-menu__item{color:#e5e7eb}
 html.iwk-theme-dark .el-dropdown-menu__item:hover{background:rgba(255,255,255,.08)}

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
 html.iwk-theme-dark select.form-control{background-color:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}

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

 /* 夜间模式下按钮文字不应被强制为黑色（本页多处使用 !important） */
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
 @media (max-width:768px){
     .settings-toolbar{flex-wrap:nowrap;align-items:center;padding:14px 0}
     .toolbar-info h2{font-size:18px}
     .toolbar-actions-dropdown .el-dropdown-link{
         width:auto;
         font-size:14px;
         padding:10px 14px;
         border-radius:var(--radius-base);
     }
     .source-table{min-width:100%}
     .huoyuan-edit-dialog,
     .huoyuan-add-dialog,
     .huoyuan-delete-dialog,
     .huoyuan-auth-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
     .huoyuan-edit-dialog .el-dialog__body,
     .huoyuan-add-dialog .el-dialog__body,
     .huoyuan-delete-dialog .el-dialog__body,
     .huoyuan-auth-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
     .huoyuan-edit-dialog .el-dialog__footer,
     .huoyuan-add-dialog .el-dialog__footer,
     .huoyuan-delete-dialog .el-dialog__footer,
     .huoyuan-auth-dialog .el-dialog__footer{padding-top:10px}

     .el-message-box{width:calc(100% - 24px)!important}
     .el-message-box__btns{display:flex;gap:10px}
     .el-message-box__btns button{flex:1 1 0;min-width:0}
 }
 </style>
<div class="app-content-body">
    <div class="help-card">
        <div id="orderlist">
            <div class="real-content-wrapper">
                <div class="settings-toolbar">
                    <div class="toolbar-info">
                        <h2>货源列表</h2>
                    </div>
                    <div class="toolbar-actions">
                        <el-dropdown trigger="click" class="toolbar-actions-dropdown">
                            <span class="el-dropdown-link">
                                操作
                                <i class="el-icon-arrow-down el-icon--right"></i>
                            </span>
                            <el-dropdown-menu slot="dropdown">
                                <el-dropdown-item>
                                    <el-button type="primary" icon="el-icon-plus" @click="handleToolbarAction('add')" size="mini" style="width:100%;">添加货源</el-button>
                                </el-dropdown-item>
                                <el-dropdown-item>
                                    <el-button type="warning" icon="el-icon-view" @click="toggleAllMask(true)" size="mini" style="width:100%;">显示全部</el-button>
                                </el-dropdown-item>
                                <el-dropdown-item>
                                    <el-button type="info" icon="el-icon-view-off" @click="toggleAllMask(false)" size="mini" style="width:100%;">隐藏全部</el-button>
                                </el-dropdown-item>
                            </el-dropdown-menu>
                        </el-dropdown>
                    </div>
                </div>
                <div class="source-table-card">
                    <div class="source-table-wrapper">
                        <div class="table-loading" v-if="tableLoading">
                            <i class="el-icon-loading" style="margin-right:6px;"></i> 数据加载中...
                        </div>
                        <table class="source-table">
                            <thead>
                                <tr>
                                    <th class="status-col" width="90">状态</th>
                                    <th width="140">操作</th>
                                    <th width="80">ID</th>
                                    <th>名称</th>
                                    <th>平台</th>
                                    <th>账号</th>
                                    <th>密码</th>
                                    <th>网址</th>
                                    <th>密钥 / Token</th>
                                    <th>添加时间</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="res in row && row.data ? row.data : []" :key="res.hid">
                                    <td class="status-col">
                                        <span v-if="getSourceStatus(res.hid) === 'checking'" class="status-badge checking">检测中</span>
                                        <span v-else-if="getSourceStatus(res.hid) === 'available'" class="status-badge available">可用</span>
                                        <span v-else class="status-badge unavailable">不可用</span>
                                    </td>
                                    <td class="ops-column">
                                        <el-button type="primary" size="mini" @click="requestEdit(res)">编辑</el-button>
                                        <el-button type="danger" size="mini" @click="openDelete(res)">删除</el-button>
                                    </td>
                                    <td>{{res.hid}}</td>
                                    <td class="source-name">{{res.name}}</td>
                                    <td>{{res.pt}}</td>
                                    <td>
                                        <span v-if="!res.showUser" class="masked-text" @click="toggleMask(res,'user')">{{maskText(res.user)}}</span>
                                        <span v-else class="unmasked-text" @click="toggleMask(res,'user')">{{res.user}}</span>
                                    </td>
                                    <td>
                                        <span v-if="!res.showPass" class="masked-text" @click="toggleMask(res,'pass')">{{maskText(res.pass)}}</span>
                                        <span v-else class="unmasked-text" @click="toggleMask(res,'pass')">{{res.pass}}</span>
                                    </td>
                                    <td>
                                        <span v-if="!res.showUrl" class="masked-text" @click="toggleMask(res,'url')">{{maskText(res.url)}}</span>
                                        <span v-else class="unmasked-text" @click="toggleMask(res,'url')">{{res.url}}</span>
                                    </td>
                                    <td>
                                        <span v-if="!res.showToken" class="masked-text" @click="toggleMask(res,'token')">{{maskText(res.token)}}</span>
                                        <span v-else class="unmasked-text" @click="toggleMask(res,'token')">{{res.token}}</span>
                                    </td>
                                    <td>{{res.addtime}}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="table-empty" v-if="!tableLoading && (!row || !row.data || row.data.length===0)">
                            暂无货源数据
                        </div>
                    </div>
                </div>

                <el-dialog title="平台修改" :visible.sync="updateDialogVisible" width="720px" :close-on-click-modal="false" append-to-body custom-class="huoyuan-edit-dialog">
                    <form class="form-horizontal" id="form-update">
                        <input type="hidden" name="action" value="update"/>
                        <input type="hidden" name="hid" :value="storeInfo.hid"/>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">名称</label>
                            <div class="col-sm-9">
                                <input type="text" name="name" class="layui-input" :value="storeInfo.name" placeholder="输入自定义名称">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">平台</label>
                            <div class="col-sm-9">
                                <select name="pt" class="layui-select" :value="storeInfo.pt" style="background: url('../index/arrow.png') no-repeat scroll 99%; width:100%">
                                    <?php
                                    $a=wkname();
                                    foreach($a as $key => $value){
                                        echo '<option value="'.$key.'">'.$value.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">域名</label>
                            <div class="col-sm-9">
                                <input type="text" name="url" class="layui-input" :value="storeInfo.url" placeholder="输入域名">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">账号</label>
                            <div class="col-sm-9">
                                <input type="text" name="user" class="layui-input" :value="storeInfo.user" placeholder="输入账号,27对接填uid">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">密码</label>
                            <div class="col-sm-9">
                                <input type="text" name="pass" class="layui-input" :value="storeInfo.pass" placeholder="输入密码,27对接填key">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">密匙/token</label>
                            <div class="col-sm-9">
                                <input type="text" name="token" class="layui-input" :value="storeInfo.token" placeholder="输入密匙/token，没有则不输入">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">cookie</label>
                            <div class="col-sm-9">
                                <textarea name="cookie" placeholder="没必要，不用输入" class="layui-textarea" :value="storeInfo.cookie" rows="4"></textarea>
                            </div>
                        </div>
                    </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="layui-btn layui-btn-danger" @click="updateDialogVisible=false">取消</button>
                        <button type="button" class="layui-btn" @click="form('update')">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="平台添加" :visible.sync="addDialogVisible" width="720px" :close-on-click-modal="false" append-to-body custom-class="huoyuan-add-dialog">
                    <form class="form-horizontal" id="form-add">
                        <input type="hidden" name="action" value="add"/>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">名称</label>
                            <div class="col-sm-9">
                                <input type="text" name="name" class="form-control" placeholder="输入自定义名称">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">平台</label>
                            <div class="col-sm-9">
                                <select name="pt" class="form-control">
                                    <?php
                                    $a=wkname();
                                    foreach($a as $key => $value){
                                        echo '<option value="'.$key.'">'.$value.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">域名</label>
                            <div class="col-sm-9">
                                <input type="text" name="url" class="form-control" placeholder="输入域名">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">账号</label>
                            <div class="col-sm-9">
                                <input type="text" name="user" class="form-control" placeholder="输入账号,27/29对接填uid">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">密码</label>
                            <div class="col-sm-9">
                                <input type="text" name="pass" class="form-control" placeholder="输入密码,27/29对接填key">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">密匙/token</label>
                            <div class="col-sm-9">
                                <input type="text" name="token" class="form-control" placeholder="输入密匙/token，没有则不输入">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">cookie</label>
                            <div class="col-sm-9">
                                <textarea name="cookie" placeholder="没必要，不用输入" class="form-control" rows="4"></textarea>
                            </div>
                        </div>
                    </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-danger" @click="addDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-success" @click="form('add')">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="安全风险警告" :visible.sync="deleteDialogVisible" width="520px" :close-on-click-modal="false" append-to-body custom-class="huoyuan-delete-dialog">
                    <form class="form-horizontal" id="form-delete">
                        <input type="hidden" name="action" value="huoyuandel"/>
                        <input type="hidden" name="hid" :value="storeInfo.hid"/>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">管理二次验证</label>
                            <div class="col-sm-9">
                                <input type="text" name="authcode" class="form-control" placeholder="请输入验证码" v-model="deleteAuthcode">
                            </div>
                        </div>
                    </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-danger" @click="deleteDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-primary" @click="deleteHuoyuan()">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="安全验证" :visible.sync="showAllDialogVisible" width="520px" :close-on-click-modal="false" append-to-body custom-class="huoyuan-auth-dialog">
                    <form class="form-horizontal" id="form-show-all">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">管理员密码</label>
                            <div class="col-sm-9">
                                <input type="password" name="authcode" class="form-control" placeholder="请输入密码" v-model="showAllAuthcode">
                            </div>
                        </div>
                    </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-danger" @click="showAllDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-primary" @click="verifyShowAll()">确定</button>
                    </span>
                </el-dialog>
        </div>
    </div>
</div>
<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script>
new Vue({
    el: "#orderlist",
    data: {
        row: null,
        currentPage: 1,
        tableLoading: false,
        addDialogVisible: false,
        updateDialogVisible: false,
        deleteDialogVisible: false,
        showAllDialogVisible: false,
        deleteAuthcode: '',
        totalSources: 0,
        revealedUser: 0,
        revealedPass: 0,
        revealedToken: 0,
        sourceStatus: {},
        statusMaxConcurrency: 3,
        statusCheckDelayMs: 120,
        storeInfo: {},
        showAllAuthcode: '',
        pendingToggleItem: null,
        pendingToggleField: null,
        pendingEditInfo: null
    },
    methods: {
        getSourceStatus: function(hid) {
            return this.sourceStatus && this.sourceStatus[hid] ? this.sourceStatus[hid] : 'checking';
        },
        getStatusCacheKey: function(hid) {
            return 'huoyuan_status_' + String(hid);
        },
        detectSourceStatus: function(hid) {
            this.$set(this.sourceStatus, hid, 'checking');
            return this.$http.post('/apiadmin.php?act=checkbalance', {
                hid: hid
            }, {emulateJSON: true}).then(function(resp) {
                var status = (resp && resp.data && resp.data.code == 1) ? 'available' : 'unavailable';
                this.$set(this.sourceStatus, hid, status);
                return status;
            }.bind(this)).catch(function() {
                this.$set(this.sourceStatus, hid, 'unavailable');
                return 'unavailable';
            }.bind(this));
        },
        detectAllSourceStatuses: function() {
            var list = (this.row && this.row.data) ? this.row.data : [];
            var queue = list.map(function(item){return item.hid;}).filter(function(h){return h!==undefined && h!==null && String(h).length>0;});

            var self = this;
            var active = 0;
            return new Promise(function(resolve) {
                var next = function() {
                    if (queue.length === 0 && active === 0) {
                        resolve();
                        return;
                    }
                    while (active < self.statusMaxConcurrency && queue.length > 0) {
                        (function(hid){
                            active++;
                            self.detectSourceStatus(hid).finally(function() {
                                active--;
                                setTimeout(next, self.statusCheckDelayMs || 0);
                            });
                        })(queue.shift());
                        if (self.statusCheckDelayMs && self.statusCheckDelayMs > 0) {
                            break;
                        }
                    }
                };
                setTimeout(next, 0);
            });
        },
        getAdminAuthUntil: function() {
            try {
                var raw = sessionStorage.getItem('huoyuan_admin_auth_until');
                var until = raw ? parseInt(raw, 10) : 0;
                return isNaN(until) ? 0 : until;
            } catch (e) {
                return 0;
            }
        },
        isAdminAuthed: function() {
            return Date.now() < this.getAdminAuthUntil();
        },
        setAdminAuthed: function() {
            try {
                sessionStorage.setItem('huoyuan_admin_auth_until', String(Date.now() + 60 * 1000));
            } catch (e) {}
        },
        requestEdit: function(item) {
            if (this.isAdminAuthed()) {
                this.storeInfo = item;
                this.updateDialogVisible = true;
                return;
            }

            this.pendingEditInfo = item;
            this.pendingToggleItem = null;
            this.pendingToggleField = null;
            this.showAllDialogVisible = true;
            this.showAllAuthcode = '';
        },
        handleToolbarAction: function(action) {
            if (action === 'add') {
                this.addDialogVisible = true;
            }
        },

        openDelete: function(item) {
            this.storeInfo = item;
            this.deleteAuthcode = '';
            this.deleteDialogVisible = true;
        },
        get: function(page) {
            if(page){
                this.currentPage = page;
            }
            this.tableLoading = true;
            this.$http.post("/apiadmin.php?act=huoyuanlist", {page: this.currentPage}, {emulateJSON: true}).then(function(data) {
                if (data.data.code == 1) {
                    var list = data.data.data || data.data.body || [];
                    this.row = {data:list, current_page:this.currentPage, last_page:1};
                    this.sourceStatus = {};
                    if (this.row && this.row.data) {
                        this.row.data.forEach(function(item){
                            if (item && item.hid !== undefined && item.hid !== null) {
                                this.$set(item, 'hid', item.hid);
                                this.$set(this.sourceStatus, item.hid, 'checking');
                            }
                        }.bind(this));
                    }
                    this.refreshStats();
                    this.$nextTick(function(){
                        this.detectAllSourceStatuses();
                    }.bind(this));
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
                this.tableLoading = false;
            }.bind(this), function(){
                this.tableLoading = false;
                this.$message.error({message: '获取货源数据失败，请稍后再试', duration: 1800});
            });
        },
        refreshStats:function(){
            var list = (this.row && this.row.data) ? this.row.data : [];
            this.totalSources = list.length;
            this.revealedUser = list.filter(function(item){return item.showUser;}).length;
            this.revealedPass = list.filter(function(item){return item.showPass;}).length;
            this.revealedToken = list.filter(function(item){return item.showToken;}).length;
        },
        form: function(form) {
            var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
            this.$http.post("/apiadmin.php?act=uphuoyuan", {data: $("#form-" + form).serialize()}, {emulateJSON: true}).then(function(data) {
                try { loading.close(); } catch(e) {}
                if (data.data.code == 1) {
                    this.get(this.currentPage);
                    if (form === 'add') this.addDialogVisible = false;
                    if (form === 'update') this.updateDialogVisible = false;
                    this.$message.success({message: data.data.msg, duration: 1600});
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
            }.bind(this), function(){
                try { loading.close(); } catch(e) {}
                this.$message.error({message: '提交失败，请稍后再试', duration: 1800});
            }.bind(this));
        },
        deleteHuoyuan: function() {
            if (!this.deleteAuthcode || this.deleteAuthcode.trim() === '') {
                this.$message.error({message: '请输入验证码', duration: 1800});
                return;
            }
            var loading = this.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
            this.$http.post("/apiadmin.php?act=huoyuandel", {data: $("#form-delete").serialize()}, {emulateJSON: true}).then(function(data) {
                try { loading.close(); } catch(e) {}
                if (data.data.code == 1) {
                    this.get(this.currentPage);
                    this.deleteDialogVisible = false;
                    this.$message.success({message: data.data.msg, duration: 1600});
                    this.deleteAuthcode = '';
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
            }.bind(this), function(){
                try { loading.close(); } catch(e) {}
                this.$message.error({message: '删除失败，请稍后再试', duration: 1800});
            }.bind(this));
        },
        bs: function(oid) {
            this.$message.info({message: String(oid), duration: 1200});
        },
        maskText: function(text) {
            if (!text || text.length === 0) {
                return '****';
            }
            if (text.length <= 2) {
                return '*'.repeat(text.length);
            }
            if (text.length <= 4) {
                return text.substring(0, 1) + '*'.repeat(text.length - 2) + text.substring(text.length - 1);
            }
            // 显示前2位和后2位，中间用*代替
            var start = text.substring(0, 2);
            var end = text.substring(text.length - 2);
            var middle = '*'.repeat(Math.max(4, text.length - 4));
            return start + middle + end;
        },
        toggleMask: function(item, field) {
            var showField = 'show' + field.charAt(0).toUpperCase() + field.slice(1);
            var currentState = item[showField] || false;
            
            // 如果是从隐藏状态变为显示状态，需要验证（每次都需要验证）
            if (!currentState) {
                if (this.isAdminAuthed()) {
                    this.$set(item, showField, true);
                    this.refreshStats();
                    return;
                }
                // 保存待操作的项目和字段
                this.pendingToggleItem = item;
                this.pendingToggleField = field;
                // 弹出验证框
                this.showAllDialogVisible = true;
                this.showAllAuthcode = '';
                return;
            }
            
            // 隐藏操作直接执行，不需要验证
            this.$set(item, showField, false);
            this.refreshStats();
        },
        toggleAllMask: function(show) {
            // 如果是显示全部，需要先验证二级密码（每次都需要验证）
            if (show) {
                if (this.isAdminAuthed()) {
                    if (this.row && this.row.data) {
                        this.row.data.forEach(item => {
                            item.showUser = true;
                            item.showPass = true;
                            item.showUrl = true;
                            item.showToken = true;
                        });
                    }
                    this.refreshStats();
                    return;
                }
                // 清空单个字段的待操作记录
                this.pendingToggleItem = null;
                this.pendingToggleField = null;
                this.showAllDialogVisible = true;
                this.showAllAuthcode = '';
                return;
            }
            
            // 隐藏全部不需要验证，直接执行
            if (this.row && this.row.data) {
                this.row.data.forEach(item => {
                    item.showUser = false;
                    item.showPass = false;
                    item.showUrl = false;
                    item.showToken = false;
                });
                
                // 重置待操作记录
                this.pendingToggleItem = null;
                this.pendingToggleField = null;
            }
            this.refreshStats();
        },
        verifyShowAll: function() {
            if (!this.showAllAuthcode || this.showAllAuthcode.trim() === '') {
                this.$message.error({message: '请输入管理员密码', duration: 1800});
                return;
            }
            
            var self = this;
            this.$http.post("/apiadmin.php?act=verify_secondary_password", {
                authcode: this.showAllAuthcode
            }, {emulateJSON: true}).then(function(data) {
                if (data.data.code == 1) {
                    self.setAdminAuthed();
                    // 验证成功
                    self.showAllDialogVisible = false;
                    self.$message.success({message: data.data.msg, duration: 1600});

                    if (self.pendingEditInfo) {
                        self.storeInfo = self.pendingEditInfo;
                        self.pendingEditInfo = null;
                        self.updateDialogVisible = true;
                        self.showAllAuthcode = '';
                        return;
                    }
                    
                    // 判断是显示全部还是单个字段
                    if (self.pendingToggleItem && self.pendingToggleField) {
                        // 单个字段显示
                        var showField = 'show' + self.pendingToggleField.charAt(0).toUpperCase() + self.pendingToggleField.slice(1);
                        self.$set(self.pendingToggleItem, showField, true);
                        // 清空待操作记录
                        self.pendingToggleItem = null;
                        self.pendingToggleField = null;
                    } else {
                        // 显示全部操作
                        if (self.row && self.row.data) {
                            self.row.data.forEach(item => {
                                item.showUser = true;
                                item.showPass = true;
                                item.showUrl = true;
                                item.showToken = true;
                            });
                        }
                    }
                    self.refreshStats();
                    // 清空密码输入框
                    self.showAllAuthcode = '';
                } else {
                    self.$message.error({message: data.data.msg, duration: 1800});
                    self.showAllAuthcode = '';
                }
            });
        }
    },
    mounted() {
        this.get(1);
    }
});
</script>