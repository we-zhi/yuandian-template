<?php
$title='代理列表';
require_once('headiwk.php');
if($userrow['uid']<'1'){exit("<script language='javascript'>window.location.href='/login.php';</script>");}

?>
<style>
.el-dropdown{z-index:1000!important}.el-dropdown-menu{z-index:10000!important}.el-popper{z-index:10000!important}#userlist-page .el-dropdown{position:relative;z-index:1000}#userlist-page .el-dropdown-menu{z-index:10000!important}
#userlist-page,html,body{scrollbar-width:none;-ms-overflow-style:none}
html::-webkit-scrollbar,body::-webkit-scrollbar,#userlist-page::-webkit-scrollbar,#userlist-page .table-responsive::-webkit-scrollbar{width:0;height:0;display:none}
#userlist-page{background:#f5f5f5;padding:12px;min-height:100vh}
#userlist-page .help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
#userlist{padding:24px}
#userlist-page{
     --iwk-tint:#2563eb;
 }
 
 #userlist-page .modal .modal-footer .el-button,
 .userlist-msgbox .el-button,
 #userlist-page #modal-czgz .modal-footer .layui-btn{
     border-radius:3px;
     background:rgba(37,99,235,.12) !important;
     border:1px solid rgba(37,99,235,.35) !important;
     color:var(--iwk-tint) !important;
     box-shadow:none !important;
 }
 #userlist-page .modal .modal-footer .el-button:hover,
 .userlist-msgbox .el-button:hover,
 #userlist-page #modal-czgz .modal-footer .layui-btn:hover{
     background:rgba(37,99,235,.18) !important;
     border-color:rgba(37,99,235,.5) !important;
 }
 
 html.iwk-theme-dark .userlist-msgbox.el-message-box,
 html[data-theme='dark'] .userlist-msgbox.el-message-box{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .userlist-msgbox .el-message-box__title,
 html[data-theme='dark'] .userlist-msgbox .el-message-box__title{color:#ffffff}
 html.iwk-theme-dark .userlist-msgbox .el-message-box__content,
 html[data-theme='dark'] .userlist-msgbox .el-message-box__content{color:#e5e7eb}
 html.iwk-theme-dark .userlist-msgbox .el-message-box__input input,
 html[data-theme='dark'] .userlist-msgbox .el-message-box__input input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
 html.iwk-theme-dark .userlist-msgbox .el-message-box__input input::placeholder,
 html[data-theme='dark'] .userlist-msgbox .el-message-box__input input::placeholder{color:rgba(229,231,235,.65)}
 #userlist .page-actions{display:flex;gap:12px;flex-wrap:nowrap;align-items:center}
 #userlist .page-actions .el-input{flex:1}
 #userlist .page-actions .action-buttons{flex:0 0 auto;display:flex;align-items:stretch}
 #userlist .page-actions .action-buttons .el-button{
     height:42px;
    padding:0 18px;
    display:flex;
    align-items:center;
    gap:4px;
    border-radius:3px;
    background:rgba(37,99,235,.12);
    border:1px solid rgba(37,99,235,.35);
    color:#2563eb;
    box-shadow:0 4px 12px rgba(37,99,235,.12);
}
#userlist .page-actions .action-buttons .el-button:hover{
    background:rgba(37,99,235,.18);
}
#userlist .table-card{background:transparent;margin-top:20px}
#userlist .table-heading{display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #eceff3}
#userlist .table-hint{font-size:13px;color:#6b7280}
#userlist .custom-table{width:100%;border-collapse:separate;border-spacing:0}
#userlist .custom-table thead th{background:#f8f9fb;padding:14px 10px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap;border-right:1px solid #e5e7eb}
#userlist .custom-table tbody td{padding:14px 10px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle;white-space:nowrap;border-right:1px solid #eef0f4}
#userlist .custom-table thead th:last-child,#userlist .custom-table tbody td:last-child{border-right:none}
#userlist .custom-table tbody tr:hover{background:#f8fbff}
#userlist .number-cell{font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace}
#userlist .status-pill{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:3px;font-size:12px;font-weight:600}
#userlist .status-pill.success{background:rgba(34,197,94,.15);color:#16a34a}
#userlist .status-pill.danger{background:rgba(248,113,113,.15);color:#dc2626}
#userlist .status-pill.warning{background:rgba(234,179,8,.15);color:#b45309}
#userlist .status-pill.clickable{cursor:pointer}
#userlist .tag-link{color:#4f46e5;cursor:pointer;font-weight:600}
#userlist .tag-link.disabled{cursor:not-allowed;color:#9ca3af}
#userlist .status-toggle{cursor:pointer}
#userlist .operation-cell .el-button{
    border-radius:3px;
    background:rgba(37,99,235,.12);
    border:1px solid rgba(37,99,235,.35);
    color:#2563eb;
    box-shadow:0 4px 10px rgba(37,99,235,.12);
    display:flex;
    align-items:center;
    gap:4px;
    padding:0 14px;
    height:36px;
}
#userlist .operation-cell .el-button:hover{
    background:rgba(37,99,235,.2);
}
#userlist .btn-success{background:#16a34a;border-color:#16a34a;color:#fff}
#userlist .btn-success:hover{background:#22c55e;border-color:#22c55e}
#userlist .btn-warning{background:#d97706;border-color:#d97706;color:#fff}
#userlist .btn-warning:hover{background:#f59e0b;border-color:#f59e0b}
#userlist .btn-danger{background:#dc2626;border-color:#dc2626;color:#fff}
#userlist .btn-danger:hover{background:#ef4444;border-color:#ef4444}
#userlist .page-actions .el-button,
#userlist .table-actions .el-button{
    border-radius:3px;
    font-weight:600;
}
#userlist .page-actions .el-button[type="primary"]{
    background:#4f46e5;
    border-color:#4f46e5;
}
#userlist .page-actions .el-button[type="primary"]:hover{
    background:#6366f1;
    border-color:#6366f1;
}
#userlist .action-dropdown .el-dropdown-menu__item{
    display:flex;
    align-items:center;
    gap:6px;
}
#userlist .action-dropdown .el-dropdown-menu__item:nth-child(1){color:#16a34a}
#userlist .action-dropdown .el-dropdown-menu__item:nth-child(2){color:#d97706}
#userlist .action-dropdown .el-dropdown-menu__item:nth-child(3){color:#2563eb}
#userlist .modal .modal-footer{background:#f7f9fc;border-top:1px solid #e5e7eb;padding:16px;display:flex;gap:12px;justify-content:flex-end}
#userlist .modal .modal-footer .el-button{min-width:90px}
#userlist .empty-state{padding:32px 0;text-align:center;color:#9ca3af;font-size:13px}
#userlist .avatar-cell{width:60px}
#userlist .avatar-box{width:36px;height:36px;border-radius:3px;border:2px solid #eef2ff;background:#e0e7ff;overflow:hidden;margin:0 auto;display:flex;align-items:center;justify-content:center;box-sizing:border-box}
#userlist .avatar-cell .user-avatar{width:100%!important;height:100%!important;object-fit:cover!important;object-position:center;display:block;max-width:none!important}
#userlist .nickname-cell{text-align:left}
#userlist .nickname-wrapper{display:flex;align-items:center;gap:10px;min-width:0}
#userlist .nickname-avatar{width:36px;height:36px;border-radius:3px;border:2px solid #eef2ff;object-fit:cover;background:#e0e7ff}
#userlist .nickname-text{min-width:0;overflow:hidden}
#userlist .nickname-text .nickname{font-weight:600;color:#1f2937;display:block;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

#userlist .account-cell{max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

 html.iwk-theme-dark #userlist-page,
 html[data-theme='dark'] #userlist-page{background:#2b2f36}
 html.iwk-theme-dark #userlist-page .help-card,
 html[data-theme='dark'] #userlist-page .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.35)}
 html.iwk-theme-dark #userlist h3,
 html[data-theme='dark'] #userlist h3{color:#ffffff}
 html.iwk-theme-dark #userlist .table-heading,
 html[data-theme='dark'] #userlist .table-heading{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark #userlist .custom-table thead th,
 html[data-theme='dark'] #userlist .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom:1px solid rgba(255,255,255,.10);border-right:1px solid rgba(255,255,255,.08)}
 html.iwk-theme-dark #userlist .custom-table tbody td,
 html[data-theme='dark'] #userlist .custom-table tbody td{color:#e5e7eb;border-bottom:1px solid rgba(255,255,255,.08);border-right:1px solid rgba(255,255,255,.06)}
 html.iwk-theme-dark #userlist .custom-table tbody tr:hover,
 html[data-theme='dark'] #userlist .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}
 html.iwk-theme-dark #userlist .nickname-text .nickname,
 html[data-theme='dark'] #userlist .nickname-text .nickname{color:#ffffff}

 html.iwk-theme-dark #userlist .tag-link,
 html[data-theme='dark'] #userlist .tag-link{color:#a5b4fc}
 html.iwk-theme-dark #userlist .tag-link.disabled,
 html[data-theme='dark'] #userlist .tag-link.disabled{color:#9ca3af}

 html.iwk-theme-dark #userlist .el-input__inner,
 html[data-theme='dark'] #userlist .el-input__inner{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
 html.iwk-theme-dark #userlist .el-input-group__prepend,
 html[data-theme='dark'] #userlist .el-input-group__prepend,
 html.iwk-theme-dark #userlist .el-input-group__append,
 html[data-theme='dark'] #userlist .el-input-group__append{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#e5e7eb}
 html.iwk-theme-dark #userlist .el-input__inner::placeholder,
 html[data-theme='dark'] #userlist .el-input__inner::placeholder{color:rgba(229,231,235,.65)}

 html.iwk-theme-dark .el-dropdown-menu,
 html[data-theme='dark'] .el-dropdown-menu{background:#343a43;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dropdown-menu__item,
 html[data-theme='dark'] .el-dropdown-menu__item{color:#ffffff}
 html.iwk-theme-dark .el-dropdown-menu__item:hover,
 html.iwk-theme-dark .el-dropdown-menu__item:focus,
 html[data-theme='dark'] .el-dropdown-menu__item:hover,
 html[data-theme='dark'] .el-dropdown-menu__item:focus{background:rgba(255,255,255,.08)}
 html.iwk-theme-dark .el-popper[x-placement^=bottom] .popper__arrow::after,
 html[data-theme='dark'] .el-popper[x-placement^=bottom] .popper__arrow::after{border-bottom-color:#343a43}

 html.iwk-theme-dark #userlist-page .pagination>li>a,
 html[data-theme='dark'] #userlist-page .pagination>li>a{background:#343a43;border-color:rgba(255,255,255,.10);color:#ffffff}
 html.iwk-theme-dark #userlist-page .pagination>li>a:hover,
 html[data-theme='dark'] #userlist-page .pagination>li>a:hover{background:rgba(255,255,255,.08)}
 html.iwk-theme-dark #userlist-page .pagination>.active>a,
 html[data-theme='dark'] #userlist-page .pagination>.active>a{background:rgba(96,165,250,.22);border-color:rgba(96,165,250,.28);color:#ffffff}

 html.iwk-theme-dark #userlist-page .modal-content,
 html[data-theme='dark'] #userlist-page .modal-content{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark #userlist-page .modal-header,
 html[data-theme='dark'] #userlist-page .modal-header{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark #userlist-page .modal-title,
 html[data-theme='dark'] #userlist-page .modal-title{color:#ffffff}
 html.iwk-theme-dark #userlist-page .modal-body,
 html[data-theme='dark'] #userlist-page .modal-body{color:#e5e7eb}
 html.iwk-theme-dark #userlist-page .modal-body .control-label,
 html[data-theme='dark'] #userlist-page .modal-body .control-label{color:#ffffff}
 html.iwk-theme-dark #userlist-page #modal-adduser .modal-body,
 html[data-theme='dark'] #userlist-page #modal-adduser .modal-body{color:#ffffff}
 html.iwk-theme-dark #userlist-page #modal-czgz .modal-body,
 html[data-theme='dark'] #userlist-page #modal-czgz .modal-body{color:#ffffff}
 html.iwk-theme-dark #userlist-page .modal .modal-footer,
 html[data-theme='dark'] #userlist-page .modal .modal-footer{background:#3a404a;border-top:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark #userlist-page .modal .close,
 html.iwk-theme-dark #userlist-page .modal .close span,
 html[data-theme='dark'] #userlist-page .modal .close,
 html[data-theme='dark'] #userlist-page .modal .close span{color:#ffffff;opacity:.85}
 html.iwk-theme-dark #userlist-page .layui-input,
 html[data-theme='dark'] #userlist-page .layui-input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}

 html.iwk-theme-dark #userlist-page #modal-adduser .layui-select,
 html[data-theme='dark'] #userlist-page #modal-adduser .layui-select{background:#2b2f36;color:#ffffff;border-color:rgba(255,255,255,.14)}
 html.iwk-theme-dark #userlist-page #modal-adduser .layui-select option,
 html[data-theme='dark'] #userlist-page #modal-adduser .layui-select option{background:#2b2f36;color:#ffffff}

 html.iwk-theme-dark .layui-layer,
 html[data-theme='dark'] .layui-layer{background:#343a43!important;color:#ffffff!important;border:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-title,
 html[data-theme='dark'] .layui-layer-title{background:#3a404a!important;color:#ffffff!important;border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-content,
 html[data-theme='dark'] .layui-layer-content{color:#e5e7eb!important}
 html.iwk-theme-dark .layui-layer-btn a,
 html[data-theme='dark'] .layui-layer-btn a{background:rgba(255,255,255,.12)!important;border-color:rgba(255,255,255,.18)!important;color:#ffffff!important}
 html.iwk-theme-dark .layui-layer-btn .layui-layer-btn0,
 html[data-theme='dark'] .layui-layer-btn .layui-layer-btn0{background:rgba(96,165,250,.22)!important;border-color:rgba(96,165,250,.28)!important}
 html.iwk-theme-dark .layui-layer-ico,
 html[data-theme='dark'] .layui-layer-ico{filter:invert(1) grayscale(1) opacity(.85)}

@media(max-width:768px){
    #userlist .custom-table{min-width:960px}
    #userlist .table-responsive{overflow-x:auto}
    #userlist .avatar-box{width:32px;height:32px}
    #userlist{padding:14px}
    #userlist .page-actions{flex-wrap:wrap}
    #userlist .page-actions .el-input{flex:1 1 100%}
    #userlist .page-actions .action-buttons{width:100%}
    #userlist .page-actions .action-buttons .el-dropdown{width:100%}
    #userlist .page-actions .action-buttons .el-button{width:100%;justify-content:center}
    #userlist-page .modal-dialog{width:auto;margin:10px}
    #userlist-page .modal-content{border-radius:6px}
    #userlist-page .modal-body{padding:12px}
    #userlist-page .modal .modal-footer{padding:12px;gap:10px;flex-wrap:wrap}
    #userlist-page .modal .modal-footer .el-button{flex:1 1 calc(50% - 10px);min-width:0}
    #userlist-page .form-horizontal .form-group{margin-left:0;margin-right:0}
    #userlist-page .form-horizontal .control-label{float:none;width:100%;text-align:left;margin-bottom:6px}
    #userlist-page .form-horizontal .col-sm-9,
    #userlist-page .form-horizontal .col-sm-3,
    #userlist-page .form-horizontal .col-sm-2{width:100%;float:none}
}
</style>
<div class="app-content-body" id="userlist-page">
    <div class="help-card">
        <div class="real-content-wrapper" id="userlist">
            <div class="page-actions">
                <el-input v-model="keyword" placeholder="快速搜索 UID / 用户名 / 邀请码 / 昵称 / 费率 / 余额 / 上级UID" clearable>
                    <template slot="prepend"><i class="el-icon-search"></i></template>
                    <template slot="append">
                        <el-button type="primary" @click="get(1)">查询</el-button>
                    </template>
                </el-input>
                <div class="action-buttons">
                    <el-dropdown trigger="click" placement="bottom-end" @command="handleTopAction">
                        <el-button type="primary" size="small">
                            操作 <i class="el-icon-arrow-down el-icon--right"></i>
                        </el-button>
                        <el-dropdown-menu slot="dropdown" class="action-dropdown">
                            <el-dropdown-item icon="el-icon-plus" command="add">添加</el-dropdown-item>
                            <el-dropdown-item icon="el-icon-document" command="rule">规则</el-dropdown-item>
                            <?php if($userrow['khqx']==1 && $userrow['money']>=($conf['khcz_min_money'] ?? 450)){ ?>
                            <el-dropdown-item icon="el-icon-connection" command="khcz">跨户</el-dropdown-item>
                            <?php } ?>
                        </el-dropdown-menu>
                    </el-dropdown>
                </div>
            </div>

            <div class="table-card">
                <div class="table-heading">
                    <h3></h3>
                </div>
                <div class="table-responsive custom-table-wrapper">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>头像</th>
                                <th>昵称</th>
                                <th>账号</th>
                                <th>余额</th>
                                <th>费率</th>
                                <th>订单</th>
                                <th>总充值</th>
                                <th>密匙</th>
                                <th>邀请码</th>
                                <?php if ($userrow['uid'] == 1) { ?>
                                <th>封禁状态</th>
                                <th>跨户权限</th>
                                <?php } ?>
                                <th>最后在线时间</th>
                                <th style="min-width:140px;">操作</th>
                                <th>上级UID</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="res in (row && row.data ? row.data : [])" :key="res.uid">
                                <td>{{res.uid}}</td>
                                <td class="avatar-cell">
                                    <div class="avatar-box">
                                        <img :src="getAvatarUrl(res.user)" class="user-avatar" :alt="res.name || '头像'" @error="handleAvatarError($event, res.name)">
                                    </div>
                                </td>
                                <td class="nickname-cell">
                                    <div class="nickname-text">
                                        <span class="nickname" :title="res.name || '未设置昵称'">{{res.name || '未设置昵称'}}</span>
                                    </div>
                                </td>
                                <td class="account-cell" :title="res.user">{{res.user}}</td>
                                <td class="number-cell">{{res.money}}</td>
                                <td class="number-cell">{{res.addprice}}</td>
                                <td class="number-cell">{{res.dd}}</td>
                                <td class="number-cell">{{res.zcz}}</td>
                                <td>
                                    <span class="status-pill success" v-if="res.key==1">已开通</span>
                                    <span class="status-pill warning clickable" v-else-if="res.key==0" @click="ktapi(res.uid)">未开通</span>
                                </td>
                                <td>
                                    <?php if ($userrow['uid'] == 1) { ?>
                                    <span class="tag-link" @click="yqm(res.uid,res.name)">{{res.yqm==''?'未设置':res.yqm}}</span>
                                    <?php } else { ?>
                                    <span class="tag-link disabled">{{res.yqm==''?'未设置':res.yqm}}</span>
                                    <?php } ?>
                                </td>
                                <?php if ($userrow['uid'] == 1) { ?>
                                <td class="status-toggle" @click="ban(res.uid,res.active)">
                                    <span :class="['status-pill', res.active==1 ? 'success' : 'danger']">
                                        {{res.active==1?'正常':'封禁'}}
                                    </span>
                                </td>
                                <td class="status-toggle" @click="khqx(res.uid,res.khqx)">
                                    <span :class="['status-pill', res.khqx==1 ? 'success' : 'danger']">
                                        {{res.khqx==1?'允许跨户':'无权限'}}
                                    </span>
                                </td>
                                <?php } ?>
                                <td>{{res.endtime}}</td>
                                <td class="operation-cell">
                                    <el-dropdown @command="handleCommand" trigger="click" placement="bottom-end">
                                        <el-button type="primary" size="small">
                                            操作<i class="el-icon-arrow-down el-icon--right"></i>
                                        </el-button>
                                        <el-dropdown-menu slot="dropdown">
                                            <el-dropdown-item :command="{action: 'cz', uid: res.uid, name: res.name}">
                                                <i class="el-icon-plus text-success"></i>余额充值
                                            </el-dropdown-item>
                                            <el-dropdown-item :command="{action: 'kc', uid: res.uid, name: res.name}">
                                                <i class="el-icon-minus text-danger"></i>余额扣除
                                            </el-dropdown-item>
                                            <el-dropdown-item :command="{action: 'rate', uid: res.uid, data: res}">
                                                <i class="el-icon-setting text-primary"></i>修改费率
                                            </el-dropdown-item>
                                            <el-dropdown-item :command="{action: 'reset', uid: res.uid}">
                                                <i class="el-icon-key text-warning"></i>重置密码
                                            </el-dropdown-item>
                                            <el-dropdown-item :command="{action: 'delete', uid: res.uid, name: res.name}">
                                                <i class="el-icon-delete text-danger"></i>删除代理
                                            </el-dropdown-item>
                                        </el-dropdown-menu>
                                    </el-dropdown>
                                </td>
                                <td>{{res.uuid}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="empty-state" v-if="row && row.data && row.data.length===0">
                    暂无代理记录
                </div>
                <div class="empty-state" v-if="!row">
                    数据加载中...
                </div>
                <ul class="pagination no-border" v-if="row && row.last_page">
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
        </div>
    </div>

    <div class="modal fade primary" id="modal-khcz">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">跨户充值</h4>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" id="form-czuser">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">请输入用户UID:</label>
                            <div class="col-sm-9">
                                <input type="text" class="layui-input" name="uid" placeholder="uid" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">请输入充值金额:</label>
                            <div class="col-sm-9">
                                <input type="text" class="layui-input" name="rmb" placeholder="金额" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <el-button type="danger" data-dismiss="modal">取消</el-button>
                    <el-button type="primary" @click="khcz()">确定</el-button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade primary" id="modal-gjuser">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">费率修改</h4>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" id="form-gjuser">
                        <input type="hidden" name="uid" :value="ddinfo3.info.uid" />
                        <div class="form-group">
                            <label class="col-sm-2 control-label">选择等级</label>
                            <div class="col-sm-9">
                                <select class="layui-select" name="addprice" v-model="ddinfo3.selectedRate" style="background:url('../assets/img/arrow.png')no-repeat scroll 99%;width:100%">
                                    <option v-if="!rateOptions.length" value="" disabled>暂无可选费率，请先配置等级</option>
                                    <option v-for="row2 in rateOptions" :key="row2.id || row2.rate" :value="String(row2.rate)">
                                        {{row2.name}} [费率:{{row2.rate}}]
                                    </option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <el-button type="danger" data-dismiss="modal">取消</el-button>
                    <el-button type="primary" @click="gj()">确定</el-button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade primary" id="modal-adduser">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">代理添加</h4>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" id="form-adduser">
                        <div class="form-group">
                            <label class="col-sm-2 control-label">代理昵称:</label>
                            <div class="col-sm-9">
                                <input type="text" class="layui-input" name="name" placeholder="昵称" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">代理账号:</label>
                            <div class="col-sm-9">
                                <input type="text" class="layui-input" name="user" id="agent-account" placeholder="必须填代理QQ" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">代理密码:</label>
                            <div class="col-sm-9">
                                <input type="text" class="layui-input" name="pass" placeholder="请填写密码!" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">选择等级</label>
                            <div class="col-sm-9">
                                <select class="layui-select" name="addprice" style="background:url('../assets/img/arrow.png')no-repeat scroll 99%;width:100%">
                                    <option v-for="row2 in row1.data" :value="String(row2.rate)">{{row2.name}} [费率:{{row2.rate}}]</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <el-button type="danger" data-dismiss="modal">取消</el-button>
                    <el-button type="primary" @click="adduser()">确定</el-button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade primary" id="modal-czgz">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">充值规则</h4>
                </div>
                <div class="modal-body">
                    你旗下代理充值的时候页面将显示你的QQ<br>
                    充值扣费：给代理充值多少，上级账户就扣多少；代理费率不影响充值金额。<br>
                    修改费率：不收手续费，也不调整上级或代理余额。<br>
                    费率价格：代理费率必须是0.05的倍数，如：0.4,0.45,0.5 等等，以此类推，但不能高于你的费率
                </div>
                <div class="modal-footer">
                    <button type="button" class="layui-btn layui-btn-danger" data-dismiss="modal">取消</button>
                    <button type="button" class="layui-btn" data-dismiss="modal" @click="toast('success','知道就好！')">知道了</button>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>

<script src="../assets/js/element.js"></script>

<script>
var vm=new Vue({
	el:"#userlist-page",
	data:{
		row:null,
		keyword:'',
		addprice:'',
		ddinfo3:{
		  	status:false,
		  	info:{},
		  	selectedRate:''
		  },
		row1:null,
		storeInfo:{},
        avatarFallbackCache:{}
	},
	computed:{
		rateOptions(){
			if(this.row1){
				if(Array.isArray(this.row1)){
					return this.row1;
				}
				if(Array.isArray(this.row1.data)){
					return this.row1.data;
				}
			}
			return [];
		}
	},
	watch:{
		rateOptions(){
			this.syncRateSelection();
		}
	},
	methods:{
		toast:function(type,text){
			try{
				if(this.$message){
					this.$message({type:type,message:String(text||''),showClose:true,duration:2500});
					return;
				}
			}catch(e){}
			try{layer.msg(String(text||''),{icon:type==='success'?1:2});}catch(e){}
		},
		alertBox:function(text,title,type){
			try{
				if(this.$alert){
					return this.$alert(String(text||''), String(title||'提示'), {type:type||'info',customClass:'userlist-msgbox'});
				}
			}catch(e){}
			try{layer.alert(String(text||''),{icon:type==='success'?1:2,title:String(title||'提示')});}catch(e){}
		},
		confirmBox:function(text,title,type){
			try{
				if(this.$confirm){
					return this.$confirm(String(text||''), String(title||'提示'), {confirmButtonText:'确定',cancelButtonText:'取消',type:type||'warning',customClass:'userlist-msgbox'});
				}
			}catch(e){}
			return new Promise(function(resolve,reject){
				try{
					layer.confirm(String(text||''),{title:String(title||'提示'),icon:1,btn:['确定','取消']},function(idx){layer.close(idx);resolve();},function(){reject();});
				}catch(e){reject(e);}
			});
		},
		promptBox:function(text,title){
			try{
				if(this.$prompt){
					return this.$prompt(String(text||''), String(title||'提示'), {confirmButtonText:'确定',cancelButtonText:'取消',customClass:'userlist-msgbox'});
				}
			}catch(e){}
			return new Promise(function(resolve,reject){
				try{
					layer.prompt({title:String(text||''),formType:3},function(val,idx){layer.close(idx);resolve({value:val});});
				}catch(e){reject(e);}
			});
		},
        getAvatarUrl(user){
            if(!user) return this.generateFallbackAvatar('访');
            var cleanUser=(user||'').replace(/@qq\.com$/i,'');
            return 'http://q2.qlogo.cn/headimg_dl?dst_uin=' + encodeURIComponent(cleanUser) + '&spec=100';
        },
        openKhcz(){
            <?php if($userrow['khqx']==1 && $userrow['money']>=($conf['khcz_min_money'] ?? 450)){ ?>
            $('#modal-khcz').modal('show');
            <?php } else { ?>
            this.toast('error','您没有跨户权限');
            <?php } ?>
        },
        generateFallbackAvatar(name){
            var key=name||'访客';
            if(this.avatarFallbackCache[key]) return this.avatarFallbackCache[key];
            var firstChar=(key||'访客').trim().charAt(0)||'访';
            var svg=`data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100'%3E%3Crect fill='%23409eff' width='100' height='100'/%3E%3Ctext fill='%23fff' font-size='40' x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle'%3E${encodeURIComponent(firstChar)}%3C/text%3E%3C/svg%3E`;
            this.avatarFallbackCache[key]=svg;
            return svg;
        },
        handleAvatarError(event,name){
            event.target.src=this.generateFallbackAvatar(name);
        },
		khcz: function() {  
          var load = layer.load(2);  
          var formData = $("#form-czuser").serializeArray();  
          var uid = formData.find(item => item.name === 'uid').value;  
          var money = formData.find(item => item.name === 'rmb').value;  
          
          if (!uid || !money) {  
            this.toast('error','请填写UID和充值金额');  
            return;  
          }  
          
          $.post("/apisub.php?act=khcz", {uid: uid, money: money}, function (data) {  
            layer.close(load);  
            if (data.code === 1) {  
              vm.toast('success','充值成功');  
              $("#modal-khcz").modal('hide');  
            } else {  
              vm.toast('error',data.msg);  
            }  
          }).fail(function () {  
            layer.close(load);  
            vm.toast('error','充值请求失败，请稍后再试');  
          });  
        },
		get: async function(page) {
            try {
                let response = await this.$http.post("/apisub.php?act=userlist", { keyword: this.keyword, page: page }, { emulateJSON: true });
                if (response.data.code === 1) {
                    this.row = response.body;
                } else {
					this.toast('error',response.data.msg);
                }
            } catch (error) {
                console.error(error);
            }
        },
		dj:function(){
			return this.$http.post("/apisub.php?act=adddjlist", {}, {emulateJSON:true}).then((response)=>{
				var payload = response && response.data ? response.data : {};
				if (payload.code == 1) {
					this.row1 = payload;
					this.syncRateSelection();
				} else {
					this.toast('error', payload.msg || '费率列表加载失败');
				}
				return response;
			}).catch((err)=>{
				console.error('加载等级数据失败', err);
				throw err;
			});
		},
		form:function(form){
		   var load=layer.load(2);
 			this.$http.post("/apisub.php?act="+form,{data:$("#form-"+form).serialize()},{emulateJSON:true}).then(function(data){	
	          	layer.close(load);
	          	if(data.data.code==1){			                     		          					  			
	          		this.get(this.row.current_page);
	          		$("#modal-" + form).modal('hide');
	          		vm.toast('success',data.data.msg);	             									
	          	}else{
	                vm.toast('error',data.data.msg);
	          	}
	        });	
		},ddinfo: function(a){  
      	    this.ddinfo3.info=a||{};
      	    this.ddinfo3.selectedRate=a && a.addprice!=null ? String(a.addprice) : '';
      	    this.syncRateSelection();
        },
		adduser:function(){
			// 确保代理账号有@qq.com后缀
			var userInput = $('#agent-account');
			var userValue = userInput.val();
			if (userValue && !userValue.includes('@qq.com') && /^\d+$/.test(userValue)) {
				userInput.val(userValue + '@qq.com');
			}
	          	   var load=layer.load(2);
               $.post("/apisub.php?act=adduser",{data:$("#form-adduser").serialize()},function (data) {
			     layer.close(load);
	            if (data.code==1){    			
					vm.confirmBox(data.msg,'开通扣费','warning').then(function(){
					    var load=layer.load(2);
					    // 确保代理账号有@qq.com后缀
					    var userInput = $('#agent-account');
					    var userValue = userInput.val();
					    if (userValue && !userValue.includes('@qq.com') && /^\d+$/.test(userValue)) {
					    	userInput.val(userValue + '@qq.com');
					    }
			 			vm.$http.post("/apisub.php?act=adduser",{data:$("#form-adduser").serialize(),type:1},{emulateJSON:true}).then(function(data){	
					          	layer.close(load);
					          	if(data.data.code==1){
					          	    vm.get(this.row.current_page);
	          		            $("#modal-adduser").modal('hide');			                     		          					  			
					          		vm.alertBox(data.data.msg,'提示','success');	             									
					          	}else{
					                vm.toast('error',data.data.msg);
					          	}
					        });	   
					}).catch(function(){});																					
	            }else{
	               vm.toast('error',data.msg);
	            }	              
             });              
		},
		cz:function(uid,name){
			vm.$prompt('你将为 '+(name||'')+' 充值，请输入充值金额', '余额充值', {confirmButtonText:'确定',cancelButtonText:'取消',customClass:'userlist-msgbox'}).then(function(res){
			  var money = res && res.value;
			  var load=layer.load(2);
              $.post("/apisub.php?act=userjk",{uid:uid,money:money},function (data) {
			     layer.close(load);
	             if (data.code==1){
	             	vm.get(vm.row.current_page);	   
	                vm.alertBox(data.msg,'提示','success');
	             }else{
	                vm.toast('error',data.msg);
	             }
              });		    		    
		  }).catch(function(){});
		},
		kc:function(uid,name){
			vm.$prompt('你将为 '+(name||'')+' 扣款，请输入扣除金额', '余额扣除', {confirmButtonText:'确定',cancelButtonText:'取消',customClass:'userlist-msgbox'}).then(function(res){
			  var money = res && res.value;
			  var load=layer.load(2);
              $.post("/apisub.php?act=userkc",{uid:uid,money:money},function (data) {
			     layer.close(load);
	             if (data.code==1){
	             	vm.get(vm.row.current_page);	   
	                vm.alertBox(data.msg,'提示','success');
	             }else{
	                vm.toast('error',data.msg);
	             }
              });		    		    
		  }).catch(function(){});
		},
		gj:function(uid,name){
			if(!this.ddinfo3.info.uid){
				this.toast('error','请选择需要改价的代理');
				return;
			}
			if(!this.ddinfo3.selectedRate){
				this.toast('error','请选择新的费率等级');
				return;
			}
	          	   var load=layer.load(2);
               $.post("/apisub.php?act=usergj",{data:$("#form-gjuser").serialize()},function (data) {
			     layer.close(load);
	            if (data.code==1){    			
					vm.confirmBox(data.msg,'改价扣费','warning').then(function(){
					    var load=layer.load(2);
			 			vm.$http.post("/apisub.php?act=usergj",{data:$("#form-gjuser").serialize(),type:1},{emulateJSON:true}).then(function(data){	
					          	layer.close(load);
					          	if(data.data.code==1){
					          	    vm.get(this.row.current_page);		                     		          					  			
					          		vm.alertBox(data.data.msg,'提示','success');	             									
					          	}else{
					                vm.toast('error',data.data.msg);
					          	}
					        });	   
					}).catch(function(){});																					
	            }else{
	               vm.toast('error',data.msg);
	            }	              
             });              
		},
		czmm:function(uid){
			vm.confirmBox('确定要重置该代理的密码吗？','重置密码确认','warning')
			.then(function(){
				return vm.confirmBox('请再次确认：此操作不可撤销，是否继续？','二次确认','warning');
			})
			.then(function(){
				var load=layer.load(2);
				return vm.$http.post("/apisub.php?act=user_czmm",{uid:uid},{emulateJSON:true}).then(function(data){	
					layer.close(load);
					if(data.data.code==1){
						vm.alertBox(data.data.msg,'提示','success');
					}else{
						vm.toast('error',data.data.msg);
					}
				});
			})
			.catch(function(){});
		},
		deleteAgent:function(uid,name){
			var self=this;
			this.confirmBox('确认删除代理「'+(name||uid)+'」？此操作不可撤销。名下有下级时需先处理下级。','删除代理确认','warning').then(function(){
				var load=layer.load(2);
				$.post('/apisub.php?act=user_delete',{uid:uid},function(data){
					layer.close(load);
					if(data && data.code==1){self.get(self.row && self.row.current_page ? self.row.current_page : 1);self.toast('success',data.msg||'代理已删除');}
					else{self.toast('error',(data&&data.msg)||'删除失败');}
				},'json').fail(function(){layer.close(load);self.toast('error','删除请求失败，请稍后重试');});
			}).catch(function(){});
		},
		ktapi:function(uid){
			vm.confirmBox('给下级开通API，将扣除5元余额','温馨提示','warning').then(function(){
						var load=layer.load(2);
	     				axios.get("/apisub.php?act=ktapi&type=2&uid="+uid)
				          .then(function(data){	
				          	   	layer.close(load);
				          	if(data.data.code==1){
				          		vm.get(vm.row.current_page);		                     	
		                        vm.alertBox(data.data.msg,'温馨提示','success');												
				          	}else{
				                vm.toast('error',data.data.msg);
				          	}
				        });	
			
			    }).catch(function(){});
		},
		yqm:function(uid,name){
			vm.$prompt('你将为 '+(name||'')+' 设置邀请码（最低4位数）', '设置邀请码', {confirmButtonText:'确定',cancelButtonText:'取消',customClass:'userlist-msgbox'}).then(function(res){
			  var yqm = res && res.value;
	          	   var load=layer.load(2);
               $.post("/apisub.php?act=szyqm",{uid,yqm},function (data) {
			     layer.close(load);
	            if (data.code==1){
	            	vm.get(vm.row.current_page);	             	 
	               vm.alertBox(data.msg,'提示','success');	                
	            }else{
	               vm.toast('error',data.msg);
	            }	              
              });            
		  }).catch(function(){});		
		},ban:function(uid,active){
			var load=layer.load(2);
               $.post("/apisub.php?act=user_ban",{uid,active},function (data) {
			     layer.close(load);
	            if (data.code==1){
	            	vm.get(vm.row.current_page);	             	 
	                vm.toast('success',data.msg);	                
	            }else{
	                vm.toast('error',data.msg);
	            }	              
              });  
		},khqx:function(uid,khqx){
			var load=layer.load(2);
               $.post("/apisub.php?act=khqx",{uid,khqx},function (data) {
			     layer.close(load);
	            if (data.code==1){
	            	vm.get(vm.row.current_page);	             	 
	                vm.toast('success',data.msg);	                
	            }else{
	                vm.toast('error',data.msg);
	            }	              
              });  
		},
		handleTopAction:function(action){
			switch(action){
				case 'add':
					$('#modal-adduser').modal('show');
					break;
				case 'rule':
					$('#modal-czgz').modal('show');
					break;
				case 'khcz':
					this.openKhcz();
					break;
				default:
					console.warn('未知顶部操作:',action);
			}
		},
		ensureRateOptionsLoaded:function(){
			if(this.rateOptions.length){
				return Promise.resolve();
			}
			return this.dj();
		},
		syncRateSelection:function(){
			if(!this.ddinfo3.info || !this.ddinfo3.info.uid){
				return;
			}
			if(!this.rateOptions.length){
				return;
			}
			if(this.ddinfo3.selectedRate && this.rateOptions.some(item => String(item.rate) === String(this.ddinfo3.selectedRate))){
				return;
			}
			var fallback=this.ddinfo3.info.addprice;
			if(fallback!=null){
				var fallbackStr=String(fallback);
				if(this.rateOptions.some(item => String(item.rate)===fallbackStr)){
					this.ddinfo3.selectedRate=fallbackStr;
					return;
				}
			}
			this.ddinfo3.selectedRate=String(this.rateOptions[0].rate);
		},
		handleCommand: function(command) {
			console.log('执行命令:', command);
			
			switch(command.action) {
				case 'cz':
					this.cz(command.uid, command.name);
					break;
				case 'kc':
					this.kc(command.uid, command.name);
					break;
				case 'rate':
					this.ensureRateOptionsLoaded().then(()=>{
						this.ddinfo(command.data);
						$('#modal-gjuser').modal('show');
					}).catch(()=>{
						this.toast('error','费率配置加载失败，请稍后再试');
					});
					break;
				case 'reset':
					this.czmm(command.uid);
					break;
				case 'delete':
					this.deleteAgent(command.uid, command.name);
					break;
				default:
					console.log('未知命令:', command.action);
			}
		},
		// 初始化代理账号自动补全功能
		initAgentAccountAutoComplete: function() {
			var self = this;
			// 监听模态框显示事件
			$('#modal-adduser').on('shown.bs.modal', function() {
				var $input = $('#agent-account');
				
				// 绑定输入事件
				$input.on('input', function() {
					var value = $(this).val();
					
					// 如果输入为空，不做任何处理
					if (!value) {
						return;
					}
					
					// 如果已经包含@qq.com，不做处理
					if (value.includes('@qq.com')) {
						return;
					}
					
					// 如果输入的是纯数字（QQ号），自动补全@qq.com
					if (/^\d+$/.test(value)) {
						$(this).val(value + '@qq.com');
					}
					// 如果输入的是数字+@，自动补全qq.com
					else if (/^\d+@$/.test(value)) {
						$(this).val(value + 'qq.com');
					}
					// 如果输入的是数字+@qq，自动补全.com
					else if (/^\d+@qq$/.test(value)) {
						$(this).val(value + '.com');
					}
				});
				
				// 绑定失焦事件，确保最终格式正确
				$input.on('blur', function() {
					var value = $(this).val();
					
					if (value && !value.includes('@qq.com') && /^\d+$/.test(value)) {
						$(this).val(value + '@qq.com');
					}
				});
			});
		}
	},
	mounted(){
		this.get(1);
		this.dj();
		
		// 代理账号自动补全功能
		this.initAgentAccountAutoComplete();
		
		// 调试信息
		console.log('Vue实例已挂载，Element UI下拉菜单功能已初始化');
	}
});
</script>