<?php
$title='编辑分类';
require_once('headiwk.php');
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
$uid=$_GET['uid'];
?>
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
.settings-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:nowrap;background:#fff;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:18px 24px;margin-bottom:20px;box-shadow:0 10px 30px rgba(15,23,42,.05)}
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
    min-width:140px;
}
.toolbar-actions-dropdown .el-dropdown-menu__item{
    display:flex;
    align-items:center;
    gap:6px;
}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:20px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card h3{margin:0;font-size:13px;color:#6b7280;font-weight:500}
.stat-card .value{margin:10px 0 4px;font-size:26px;font-weight:600;color:#1f2d3d}
.stat-card p{margin:0;font-size:12px;color:#9ca3af}
.category-table-card{background:#fff;border-radius:var(--radius-base);box-shadow:0 12px 32px rgba(15,23,42,.08);padding:6px 6px 20px}
.category-table-wrapper{width:100%;overflow-x:auto;position:relative}
.category-table{width:100%;border-collapse:separate;border-spacing:0;min-width:960px}
.category-table thead th{background:#f8f9fb;padding:14px 12px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.category-table tbody td{padding:14px 12px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;white-space:nowrap}
.category-table tbody tr:last-child td{border-bottom:none}
.category-table tbody tr:hover{background:#f8fbff}
.category-name{text-align:left;padding-left:12px;font-weight:600;color:#1f2937}
.category-desc{text-align:left;color:#6b7280;max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.status-tag{display:inline-flex;align-items:center;justify-content:center;padding:0 10px;height:28px;border-radius:var(--radius-base);font-size:12px;font-weight:500}
.status-tag.toggleable{cursor:pointer;user-select:none;transition:transform .15s ease}
.status-tag.toggleable:active{transform:scale(.95)}
.status-on{background:rgba(16,185,129,.14);color:#10b981}
.status-off{background:rgba(248,113,113,.16);color:#f87171}
.status-pin{background:rgba(245,158,11,.15);color:#d97706}
.status-unpin{background:rgba(156,163,175,.18);color:#6b7280}
.table-empty{text-align:center;padding:40px 0;color:#9ca3af;font-size:14px}
.table-pagination{margin-top:18px;text-align:center}
.table-loading{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(255,255,255,.65);display:flex;align-items:center;justify-content:center;border-radius:var(--radius-base);font-size:14px;color:#606266;z-index:2}
.ops-column{display:flex;gap:8px;justify-content:center;align-items:center;flex-wrap:nowrap}
.ops-column .el-button{flex:0 0 auto;white-space:nowrap}
.ops-column .el-button+.el-button{margin-left:0}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}

html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .page-title h1{color:#ffffff}
html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .settings-toolbar{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 10px 30px rgba(0,0,0,.22)}
html.iwk-theme-dark .toolbar-info h2{color:#ffffff}
html.iwk-theme-dark .toolbar-info p{color:rgba(255,255,255,.72)}

html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:0 8px 24px rgba(0,0,0,.22)}
html.iwk-theme-dark .stat-card h3{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .stat-card .value{color:#ffffff}
html.iwk-theme-dark .stat-card p{color:rgba(255,255,255,.60)}

html.iwk-theme-dark .category-table-card{background:#343a43;box-shadow:0 12px 32px rgba(0,0,0,.30)}
html.iwk-theme-dark .category-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .category-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
html.iwk-theme-dark .category-table tbody tr:hover{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .category-name{color:#ffffff}
html.iwk-theme-dark .category-desc{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .table-empty{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .table-loading{background:rgba(0,0,0,.25);color:rgba(255,255,255,.80)}

html.iwk-theme-dark .status-on{background:rgba(16,185,129,.16);color:#bbf7d0}
html.iwk-theme-dark .status-off{background:rgba(248,113,113,.18);color:#fecaca}
html.iwk-theme-dark .status-pin{background:rgba(245,158,11,.18);color:#fde68a}
html.iwk-theme-dark .status-unpin{background:rgba(255,255,255,.10);color:rgba(255,255,255,.72)}

html.iwk-theme-dark .el-dropdown-menu{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dropdown-menu__item{color:#e5e7eb}
html.iwk-theme-dark .el-dropdown-menu__item:hover{background:rgba(255,255,255,.08)}

html.iwk-theme-dark .el-pagination.is-background .el-pager li,
html.iwk-theme-dark .el-pagination.is-background .btn-prev,
html.iwk-theme-dark .el-pagination.is-background .btn-next{background:rgba(255,255,255,.08)!important;color:#e5e7eb!important;border:1px solid rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-pagination.is-background .el-pager li:not(.disabled):hover{background:rgba(255,255,255,.12)!important}
html.iwk-theme-dark .el-pagination.is-background .el-pager li.active{background:rgba(96,165,250,.22)!important;border-color:rgba(96,165,250,.55)!important;color:#ffffff!important}

html.iwk-theme-dark .modal-backdrop{opacity:.55!important}
html.iwk-theme-dark .modal-content{background:#343a43;border:1px solid rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.45)}
html.iwk-theme-dark .modal-header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-footer{border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-title{color:#ffffff}
html.iwk-theme-dark .close{color:#ffffff;opacity:.8}
html.iwk-theme-dark .close:hover{opacity:1}
html.iwk-theme-dark .form-group label{color:#ffffff}

html.iwk-theme-dark .el-dialog{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-dialog__title{color:#ffffff!important}
html.iwk-theme-dark .el-dialog__body{color:#e5e7eb!important}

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
html.iwk-theme-dark .form-control{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
html.iwk-theme-dark .form-control:focus{border-color:rgba(96,165,250,.65);box-shadow:0 0 0 2px rgba(96,165,250,.18)}
html.iwk-theme-dark .layui-select{background-color:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}

/* 夜间模式下按钮/标签文字不应被强制为黑色（本页大量使用 !important） */
html.iwk-theme-dark .el-button--primary,
html.iwk-theme-dark .el-button--warning,
html.iwk-theme-dark .el-button--danger,
html.iwk-theme-dark .el-button--info,
html.iwk-theme-dark .el-button--default,
html.iwk-theme-dark .el-button--text,
html.iwk-theme-dark .btn,
html.iwk-theme-dark .btn-primary,
html.iwk-theme-dark .btn-success,
html.iwk-theme-dark .btn-danger,
html.iwk-theme-dark .btn-info{color:inherit!important}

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

@media (max-width:768px){
    .settings-toolbar{flex-wrap:nowrap;align-items:center;padding:14px 16px}
    .toolbar-info h2{font-size:18px}
    .toolbar-actions-dropdown .el-dropdown-link{
        font-size:14px;
        padding:10px 14px;
        border-radius:4px;
    }
    .category-table{min-width:100%}

    .category-edit-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    .category-edit-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    .category-edit-dialog .el-dialog__footer{padding-top:10px}

    .category-auth-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    .category-auth-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    .category-auth-dialog .el-dialog__footer{padding-top:10px}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div id="orderlist">
            <div class="real-content-wrapper">

                <div class="settings-toolbar">
                    <div class="toolbar-info">
                        <h2>分类列表</h2>
                    </div>
                    <div class="toolbar-actions">
                        <el-dropdown trigger="click" class="toolbar-actions-dropdown">
                            <span class="el-dropdown-link">
                                操作
                                <i class="el-icon-arrow-down el-icon--right"></i>
                            </span>
                            <el-dropdown-menu slot="dropdown">
                                <el-dropdown-item>
                                    <el-button type="primary" icon="el-icon-plus" @click="handleToolbarAction('add')" size="mini" style="width:100%;">添加分类</el-button>
                                </el-dropdown-item>
                                <el-dropdown-item>
                                    <el-button type="warning" icon="el-icon-edit" @click="handleToolbarAction('replace')" size="mini" style="width:100%;">批量替换</el-button>
                                </el-dropdown-item>
                            </el-dropdown-menu>
                        </el-dropdown>
                    </div>
                </div>

                <div class="stat-cards">
                    <div class="stat-card">
                        <h3>启用中</h3>
                        <div class="value">{{ enabledCategories }}</div>
                        <p>当前处于启用状态</p>
                    </div>
                    <div class="stat-card">
                        <h3>置顶分类</h3>
                        <div class="value">{{ pinnedCategories }}</div>
                        <p>在前台优先展示</p>
                    </div>
                </div>

                <div class="category-table-card">
                    <div class="category-table-wrapper">
                        <div class="table-loading" v-if="tableLoading">
                            <i class="el-icon-loading" style="margin-right:6px;"></i> 数据加载中...
                        </div>
                        <table class="category-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>排序</th>
                                    <th>分类名称</th>
                                    <th>分类介绍</th>
                                    <th>状态</th>
                                    <th>是否置顶</th>
                                    <th>高级选项</th>
                                    <th>添加时间</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="res in row && row.data ? row.data : []" :key="res.id">
                                    <td>{{ res.id }}</td>
                                    <td>{{ res.sort }}</td>
                                    <td class="category-name">{{ res.name }}</td>
                                    <td class="category-desc" :title="res.text || '-'">{{ res.text || '-' }}</td>
                                    <td>
                                        <span class="status-tag toggleable" :class="res.status==1 ? 'status-on' : 'status-off'" @click="toggleCategoryState(res,'status')">
                                            {{ res.status==1 ? '已启用' : '未启用' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-tag toggleable" :class="res.pinned==1 ? 'status-pin' : 'status-unpin'" @click="toggleCategoryState(res,'pinned')">
                                            {{ res.pinned==1 ? '已置顶' : '未置顶' }}
                                        </span>
                                    </td>
                                    <td>{{ advancedModeText(res.advanced_mode) }}</td>
                                    <td>{{ res.time }}</td>
                                    <td class="ops-column">
                                        <el-button type="primary" size="mini" @click="prepareEdit(res)">编辑</el-button>
                                        <el-button type="danger" size="mini" @click="del(res.id)">删除</el-button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="table-empty" v-if="!tableLoading && (!row || !row.data || row.data.length===0)">
                            暂无分类数据
                        </div>
                    </div>
                    <div class="table-pagination" v-if="row && row.last_page>1">
                        <el-pagination
                            background
                            layout="prev, pager, next"
                            :page-count="row.last_page"
                            :current-page.sync="currentPage"
                            @current-change="handlePageChange"
                        />
                    </div>
                </div>

                <el-dialog title="安全风险警告" :visible.sync="captchaDialogVisible" width="520px" :close-on-click-modal="false" append-to-body custom-class="category-auth-dialog">
                    <div class="form-group" style="margin:0;">
                        <label for="captcha">管理员密码</label>
                        <input type="password" class="form-control" id="captcha" v-model="captcha" placeholder="请输入管理员密码">
                    </div>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-default" @click="captchaDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-danger" @click="confirmDelete">确定</button>
                    </span>
                </el-dialog>

                <el-dialog title="分类修改" :visible.sync="updateDialogVisible" width="620px" :close-on-click-modal="false" append-to-body custom-class="category-edit-dialog">
                    <form class="form-horizontal" id="form-update">
                        <input type="hidden" name="action" value="update"/>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">排序</label>
                            <div class="col-sm-9">
                              <input type="text" v-model="upm.sort" class="form-control" :value="upm.sort">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">分类名称</label>
                            <div class="col-sm-9">
                              <input type="text" v-model="upm.name" class="form-control" :value="upm.name" >
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="col-sm-3 control-label">分类介绍</label>
                            <div class="col-sm-9">
                              <input type="text" v-model="upm.text" class="form-control">
                           </div>
                        </div>
                        <div class="form-group">
                         <label class="col-sm-3 control-label">状态</label>
                         <div class="col-sm-9">
                        <select v-model="upm.status" :value="upm.status" class="layui-select" style="background: url('../index/arrow.png')no-repeat scroll 99%;width:100%">
                            <option value="1">启用</option>
                            <option value="0">关闭</option>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                         <label class="col-sm-3 control-label">是否置顶</label>
                         <div class="col-sm-9">
                        <select v-model="upm.pinned" :value="upm.pinned" class="layui-select" style="background: url('../index/arrow.png')no-repeat scroll 99%;width:100%">
                            <option value="1">置顶</option>
                            <option value="0">不置顶</option>
                        </select>
                        </div>
                        </div>
                        <div class="form-group">
                         <label class="col-sm-3 control-label">高级选项</label>
                         <div class="col-sm-9">
                        <select v-model="upm.advanced_mode" :value="upm.advanced_mode" class="layui-select" style="background: url('../index/arrow.png')no-repeat scroll 99%;width:100%">
                            <option value="0">关闭</option>
                            <option value="1">龙龙高级选项（config/remarks/city）</option>
                            <option value="2">PUP高级选项（拼账号前缀）</option>
                        </select>
                        </div>
                        </div>
                     </form>
                    <span slot="footer" class="dialog-footer">
                        <button type="button" class="btn btn-danger" @click="updateDialogVisible=false">取消</button>
                        <button type="button" class="btn btn-success" @click="up_m">确定</button>
                    </span>
                </el-dialog>

        <div class="modal fade primary" id="modal-update">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">分类修改</h4>
                    </div>
          
                    <div class="modal-body">
                        <form class="form-horizontal" id="form-update">
                            <input type="hidden" name="action" value="update"/>
                            <div class="form-group">
                               <label class="col-sm-3 control-label">排序</label>
                                <div class="col-sm-9">
                                  <input type="text" v-model="upm.sort" class="form-control" :value="upm.sort">
                               </div>
                            </div>
                            <div class="form-group">
                               <label class="col-sm-3 control-label">分类名称</label>
                                <div class="col-sm-9">
                                  <input type="text" v-model="upm.name" class="form-control" :value="upm.name" >
                               </div>
                            </div>
                            <div class="form-group">
                               <label class="col-sm-3 control-label">分类介绍</label>
                                <div class="col-sm-9">
                                  <input type="text" v-model="upm.text" class="form-control">
                               </div>
                            </div>
                            <div class="form-group">
                             <label class="col-sm-3 control-label">状态</label>
                             <div class="col-sm-9">
                            <select v-model="upm.status" :value="upm.status" class="layui-select" style="background: url('../index/arrow.png')no-repeat scroll 99%;width:100%">
                                <option value="1">启用</option>
                                <option value="0">关闭</option>
                            </select>
                            </div>
                            </div>
                            <div class="form-group">
                             <label class="col-sm-3 control-label">是否置顶</label>
                             <div class="col-sm-9">
                            <select v-model="upm.pinned" :value="upm.pinned" class="layui-select" style="background: url('../index/arrow.png')no-repeat scroll 99%;width:100%">
                                <option value="1">置顶</option>
                                <option value="0">不置顶</option>
                            </select>
                            </div>
                            </div>
                         </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">取消</button>
                        <button type="button" class="btn btn-success" data-dismiss="modal" @click="up_m">确定</button>
                    </div>
                </div>
            </div>
        </div>
 
 
        <div class="modal fade primary" id="modal-add">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">分类添加</h4>
                    </div>
          
                    <div class="modal-body">
                        <form class="form-horizontal" id="form-add">
                            <input type="hidden" name="action" value="add"/>
                            <div v-for="(category, index) in addm.categories" :key="index" class="form-group">
                                <div class="col-sm-12">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label">排序</label>
                                            <input type="text" v-model="category.sort" class="form-control" placeholder="请输入排序">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="control-label">分类名称</label>
                                            <input type="text" v-model="category.name" class="form-control" placeholder="请输入分类名称">
                                        </div>
                                        <div class="col-sm-3">
                                            <label class="control-label">分类介绍</label>
                                            <input type="text" v-model="category.text" class="form-control" placeholder="请输入分类介绍">
                                        </div>
                                        <div class="col-sm-1">
                                            <button type="button" class="btn btn-xs btn-danger" @click="removeCategory(index)" v-if="addm.categories.length > 1">删除</button>
                                        </div>
                        <div class="col-sm-3">
                            <label class="control-label">高级选项</label>
                            <select v-model="category.advanced_mode" class="form-control">
                                <option value="0">关闭</option>
                                <option value="1">龙龙高级选项</option>
                                <option value="2">PUP高级选项</option>
                            </select>
                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-xs btn-primary" @click="addCategory">添加一行</button>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">取消</button>
                        <button type="button" class="btn btn-success" data-dismiss="modal" @click="add_m">确定</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade primary" id="modal-replace">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">批量替换关键词</h4>
                    </div>
          
                    <div class="modal-body">
                        <form class="form-horizontal" id="form-replace">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">查找关键词</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="replaceForm.searchText" class="form-control" placeholder="请输入要查找的关键词">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">替换为</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="replaceForm.replaceText" class="form-control" placeholder="请输入替换后的关键词（留空则直接删除）">
                                    <small class="help-block text-muted">留空则直接删除查找的关键词</small>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">替换范围</label>
                                <div class="col-sm-9">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" v-model="replaceForm.replaceNameField" checked> 分类名称
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" v-model="replaceForm.replaceTextField" checked> 分类介绍
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">预览结果</label>
                                <div class="col-sm-9">
                                    <div class="alert alert-info" v-if="previewResults.length > 0">
                                        <strong>预览结果：</strong>
                                        <ul style="margin-bottom: 0;">
                                            <li v-for="result in previewResults" :key="result.id">
                                                <strong>{{ result.name }}</strong> → <strong>{{ result.newName }}</strong>
                                                <br><small>{{ result.text }} → {{ result.newText }}</small>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="alert alert-warning" v-else-if="replaceForm.searchText">
                                        请输入要查找的关键词
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" @click="previewReplace">预览</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">取消</button>
                        <button type="button" class="btn btn-success" @click="confirmReplace" :disabled="!canReplace">确定替换</button>
                    </div>
                </div>
            </div>
        </div>
<div class="modal fade" id="modal-captcha" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">安全风险警告</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="captcha">管理二次验证</label>
                    <input type="text" class="form-control" id="captcha" v-model="captcha" placeholder="请输入验证码">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-danger" @click="confirmDelete">确定</button>
            </div>
        </div>
    </div>
</div>
 
 
 
            </div>
    </div>
   </div>
 </div>
<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script>
vm = new Vue({
    el: "#orderlist",
    data: {
        isLoading: true,
        row: null,
        uid: "<?php echo $uid ?>",
        storeInfo: {},
        currentPage: 1,
        tableLoading: false,
        captchaDialogVisible: false,
        updateDialogVisible: false,
        totalCategories: 0,
        enabledCategories: 0,
        pinnedCategories: 0,
        addm: {
            uid: "<?php echo $uid ?>",
            categories: []
        },
        upm: {},
        captcha: '',
        deleteId: null,
        replaceForm: {
            searchText: '',
            replaceText: '',
            replaceNameField: true,
            replaceTextField: true
        },
        previewResults: []
    },
    methods: {
        advancedModeText: function(value){
            var mode = String(value || '0');
            if (mode === '1') return '龙龙';
            if (mode === '2') return 'PUP';
            return '关闭';
        },
        toggleCategoryState(res, field){
            const newVal = field === 'status' ? (res.status==1 ? 0 : 1) : (res.pinned==1 ? 0 : 1);
            const payload = Object.assign({}, res, { [field]: newVal });
            this.$http.post("/apiadmin.php?act=fl",{data:payload,active:2},{emulateJSON:true}).then(function(data){
                if(data.data.code==1){
                    if(field === 'status'){
                        res.status = newVal;
                    }else{
                        res.pinned = newVal;
                    }
                    this.$message.success({message: field==='status'?'状态已更新':'置顶状态已更新', duration: 1200});
                }else{
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
            }.bind(this));
        },
        get: function(page) {
            if (page) {
                this.currentPage = page;
            }
            this.tableLoading = true;
            this.$http.post("/apiadmin.php?act=fllist", { uid: this.uid, page: this.currentPage }, { emulateJSON: true }).then(function(data) {
                if (data.data.code == 1) {
                    this.row = data.body;
                    this.refreshStats();
                    this.isLoading = false;
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
                this.tableLoading = false;
            }.bind(this), function() {
                this.tableLoading = false;
                this.isLoading = false;
                this.$message.error({message:'获取分类数据失败，请稍后再试', duration: 1800});
            });
        },
        refreshStats: function() {
            var list = (this.row && this.row.data) ? this.row.data : [];
            this.totalCategories = list.length;
            this.enabledCategories = list.filter(function(item){ return item.status == 1; }).length;
            this.pinnedCategories = list.filter(function(item){ return item.pinned == 1; }).length;
        },
        handlePageChange:function(page){
            this.get(page);
        },
        handleToolbarAction: function(action) {
            if (action === 'add') {
                this.openAddModal();
            } else if (action === 'replace') {
                this.openReplaceModal();
            }
        },
        prepareEdit:function(res){
            this.upm = Object.assign({}, res);
            this.updateDialogVisible = true;
        },
        openAddModal: function() {
            this.addm.categories = [{ sort: '', name: '', text: '', advanced_mode: '0' }];
            $('#modal-add').modal('show');
            this.$http.post("/apiadmin.php?act=fl_max_sort", {}, { emulateJSON: true }).then(function(data) {
                if (data.data.code == 1) {
                    var sortValue = data.data.data || 1;
                    if (this.addm.categories.length === 0) {
    this.addm.categories = [{ sort: sortValue, name: '', text: '', advanced_mode: '0' }];
                    } else {
    this.addm.categories[0].sort = sortValue;
                    }
                } else {
            this.addm.categories = [{ sort: '', name: '', text: '', advanced_mode: '0' }];
                    this.$message.error({message: data.data.msg || '获取排序值失败', duration: 1800});
                }
            }.bind(this), function(error) {
            this.addm.categories = [{ sort: '', name: '', text: '', advanced_mode: '0' }];
                console.error('获取排序值请求失败:', error);
            }.bind(this));
        },
        openReplaceModal: function() {
            this.resetReplaceForm();
            this.previewResults = [];
            $('#modal-replace').modal('show');
        },
        addCategory: function() {
            this.$http.post("/apiadmin.php?act=fl_max_sort", {}, { emulateJSON: true }).then(function(data) {
                if (data.data.code == 1) {
                    var newSortValue = data.data.data || 1;
                    var maxSortInForm = 0;
                    for (var i = 0; i < this.addm.categories.length; i++) {
                        if (parseInt(this.addm.categories[i].sort) > maxSortInForm) {
                            maxSortInForm = parseInt(this.addm.categories[i].sort);
                        }
                    }
                    var finalSortValue = Math.max(newSortValue, maxSortInForm + 1);
            this.addm.categories.push({ sort: finalSortValue, name: '', text: '', advanced_mode: '0' });
                } else {
            this.addm.categories.push({ sort: '', name: '', text: '', advanced_mode: '0' });
                    this.$message.error({message: data.data.msg || '获取排序值失败', duration: 1800});
                }
            }.bind(this), function(error) {
            this.addm.categories.push({ sort: '', name: '', text: '', advanced_mode: '0' });
                console.error('获取排序值请求失败:', error);
            }.bind(this));
        },
        removeCategory: function(index) {
            this.addm.categories.splice(index, 1);
        },
        add_m: function() {
            var validCategories = this.addm.categories.filter(function(category) {
                return category.name && category.name.trim() !== '';
            });
            
            if (validCategories.length === 0) {
                this.$message.error({message:'请至少填写一个分类名称', duration: 1800});
                return;
            }

            var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
            this.$http.post("/apiadmin.php?act=fl", { data: validCategories, active: 1 }, { emulateJSON: true }).then(function(data) {
                try { loading.close(); } catch(e) {}
                if (data.data.code == 1) {
                    vm.get(1);
                    this.$message.success({message: data.data.msg, duration: 1600});
                    this.addm.categories = [];
                    $('#modal-add').modal('hide');
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
            }.bind(this), function(error) {
                try { loading.close(); } catch(e) {}
                this.$message.error({message:'提交失败，请重试', duration: 1800});
            }.bind(this));
        },
        up_m: function() {
            var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
            this.$http.post("/apiadmin.php?act=fl", { data: this.upm, active: 2 }, { emulateJSON: true }).then(function(data) {
                try { loading.close(); } catch(e) {}
                if (data.data.code == 1) {
                    vm.get(1);
                    this.$message.success({message: data.data.msg, duration: 1600});
                    this.updateDialogVisible = false;
                } else {
                    this.$message.error({message: data.data.msg, duration: 1800});
                }
            }.bind(this), function() {
                try { loading.close(); } catch(e) {}
                this.$message.error({message:'操作失败', duration: 1800});
            }.bind(this));
        },
        del: function(id) {
            this.deleteId = id;
            this.$confirm('确定删除该分类？', '提示', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning',
                closeOnClickModal: false
            }).then(function() {
                this.confirmDelete();
            }.bind(this)).catch(function(){});
        },
        confirmDelete: function() {
            var loading = this.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
            this.$http.post("/apiadmin.php?act=fl_del", { id: this.deleteId }, { emulateJSON: true }).then(function(data) {
                try { loading.close(); } catch(e) {}
                if (data.data.code == 1) {
                    vm.get(1);
                    this.$message.success({message:data.data.msg, duration: 1600});
                    this.captchaDialogVisible = false;
                    this.captcha = '';
                } else {
                    this.$message.error({message:data.data.msg, duration: 1800});
                }
            }.bind(this), function() {
                try { loading.close(); } catch(e) {}
                this.$message.error({message:'删除失败，请稍后再试', duration: 1800});
            }.bind(this));
        },
        previewReplace: function() {
            if (!this.replaceForm.searchText) {
                this.$message.error({message:'请输入要查找的关键词', duration: 1800});
                return;
            }
            
            this.previewResults = [];
            if (this.row && this.row.data) {
                this.row.data.forEach(item => {
                    let newName = item.name;
                    let newText = item.text;
                    
                    if (this.replaceForm.replaceNameField && item.name.includes(this.replaceForm.searchText)) {
                        newName = item.name.replace(new RegExp(this.replaceForm.searchText, 'g'), this.replaceForm.replaceText || '');
                    }
                    
                    if (this.replaceForm.replaceTextField && item.text && item.text.includes(this.replaceForm.searchText)) {
                        newText = item.text.replace(new RegExp(this.replaceForm.searchText, 'g'), this.replaceForm.replaceText || '');
                    }
                    
                    if (newName !== item.name || newText !== item.text) {
                        this.previewResults.push({
                            id: item.id,
                            name: item.name,
                            newName: newName,
                            text: item.text,
                            newText: newText
                        });
                    }
                });
            }
            
            if (this.previewResults.length === 0) {
                this.$message.warning({message:'没有找到匹配的关键词', duration: 1800});
            }
        },
        confirmReplace: function() {
            if (!this.replaceForm.searchText) {
                this.$message.error({message:'请输入要查找的关键词', duration: 1800});
                return;
            }
            
            if (this.previewResults.length === 0) {
                this.$message.warning({message:'没有需要替换的内容', duration: 1800});
                return;
            }
            
            var actionText = this.replaceForm.replaceText ? '替换' : '删除';
            var confirmText = this.replaceForm.replaceText ? 
                '确定要替换 ' + this.previewResults.length + ' 个分类的关键词吗？' :
                '确定要删除 ' + this.previewResults.length + ' 个分类中的关键词吗？';
            
            this.$confirm(confirmText, '确认' + actionText, {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning',
                closeOnClickModal: false
            }).then(function() {
                var loading = this.$loading({lock:true, text:'正在处理...', background:'rgba(0,0,0,.35)'});
                this.$http.post("/apiadmin.php?act=fl_replace", {
                    searchText: this.replaceForm.searchText,
                    replaceText: this.replaceForm.replaceText,
                    replaceNameField: this.replaceForm.replaceNameField,
                    replaceTextField: this.replaceForm.replaceTextField
                }, { emulateJSON: true }).then(function(data) {
                    try { loading.close(); } catch(e) {}
                    if (data.data.code == 1) {
                        vm.get(1);
                        this.$message.success({message: data.data.msg, duration: 1600});
                        $('#modal-replace').modal('hide');
                        vm.resetReplaceForm();
                    } else {
                        this.$message.error({message: data.data.msg, duration: 1800});
                    }
                }.bind(this), function() {
                    try { loading.close(); } catch(e) {}
                    this.$message.error({message:'操作失败，请稍后再试', duration: 1800});
                }.bind(this));
            }.bind(this)).catch(function(){});
        },
        resetReplaceForm: function() {
            this.replaceForm = {
                searchText: '',
                replaceText: '',
                replaceNameField: true,
                replaceTextField: true
            };
            this.previewResults = [];
        }
    },
    computed: {
        canReplace: function() {
            return this.replaceForm.searchText && this.previewResults.length > 0;
        }
    },
    mounted() {
        const startTime = Date.now();
        const minDisplayTime = 500;
        
        this.get(1);
        
        this.$nextTick(() => {
            requestAnimationFrame(() => {
                const elapsedTime = Date.now() - startTime;
                const remainingTime = Math.max(0, minDisplayTime - elapsedTime);
                
                setTimeout(() => {
                    this.isLoading = false;
                }, remainingTime);
            });
        });
    }
});
</script>
