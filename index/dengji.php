<?php
$title='等级设置';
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
*{scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:20px}
.level-table-card{background:transparent;border-radius:0;box-shadow:none;padding:0}
.level-table-wrapper{width:100%;overflow-x:auto}
.level-table{width:100%;border-collapse:separate;border-spacing:0}
.level-table thead th{background:#f8f9fb;color:#4b5563;font-size:13px;font-weight:600;padding:14px 12px;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.level-table tbody td{padding:14px 12px;border-bottom:1px solid #f1f2f6;text-align:center;font-size:13px;color:#374151}
.level-table tbody tr:last-child td{border-bottom:none}
.level-table tbody tr:hover{background:#f8fbff}
.page-title{text-align:center;padding:32px 0 20px;border-bottom:1px solid #eceff3;margin-bottom:20px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#636e72;font-size:14px}
.info-section{background:#f8f9fa;color:#333;padding:18px 20px;border-radius:var(--radius-base);margin-bottom:20px;border:1px solid #e9ecef}
.info-section h3{margin:0 0 10px;font-size:18px;font-weight:600;color:#1f2d3d}
.info-section p{margin:0;line-height:1.6;color:#606266}
.settings-toolbar{display:flex;align-items:center;gap:16px;justify-content:flex-start;flex-wrap:nowrap;background:transparent;border:none;border-radius:0;padding:0;margin-bottom:20px;box-shadow:none;overflow-x:auto}
.toolbar-info{display:flex;align-items:center;font-size:18px;font-weight:600;color:#1f2d3d;flex:1 1 auto;min-width:0}
.toolbar-info h2{margin:0;font-size:18px;font-weight:600;color:#1f2d3d;white-space:nowrap}
.toolbar-actions{display:flex;gap:12px;flex-wrap:nowrap;align-items:center;flex:0 0 auto;overflow:visible;padding-bottom:0;margin-left:auto}
.toolbar-actions .el-button{min-width:88px;flex:0 0 auto;white-space:nowrap;height:32px;padding:0 12px;line-height:30px}
.table-card{border:none!important;border-radius:var(--radius-base)!important;box-shadow:0 10px 30px rgba(15,23,42,.05)!important}
.status-tag{min-width:88px;text-align:center;border-radius:var(--radius-base);display:inline-flex;align-items:center;justify-content:center;height:32px}
.tag-chip{display:inline-flex;align-items:center;justify-content:center;min-width:88px;height:32px;border-radius:var(--radius-base)}
.ops-column{display:flex;gap:8px;flex-wrap:nowrap;justify-content:center;align-items:center}
.ops-column .el-button{flex:0 0 auto;white-space:nowrap;min-width:88px;border-radius:var(--radius-base);height:32px;padding:0 12px;line-height:30px}
.toolbar-actions .el-button{border-radius:var(--radius-base)}
.dialog-form .el-form-item{margin-bottom:16px}
.dialog-form .el-select,.dialog-form .el-input{width:100%}

.el-button{border-radius:var(--radius-base);box-shadow:none;transition:background-color .2s ease,border-color .2s ease,color .2s ease}
.el-button--primary{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important;color:#000!important}
.el-button--primary:hover,.el-button--primary:focus{background:rgba(64,158,255,.18)!important;border-color:rgba(64,158,255,.5)!important;color:#000!important}
.el-button--success{background:rgba(103,194,58,.12)!important;border-color:rgba(103,194,58,.35)!important;color:#000!important}
.el-button--success:hover,.el-button--success:focus{background:rgba(103,194,58,.18)!important;border-color:rgba(103,194,58,.5)!important;color:#000!important}
.el-button--danger{background:rgba(245,108,108,.12)!important;border-color:rgba(245,108,108,.35)!important;color:#000!important}
.el-button--danger:hover,.el-button--danger:focus{background:rgba(245,108,108,.18)!important;border-color:rgba(245,108,108,.5)!important;color:#000!important}
.el-button--default{background:rgba(144,147,153,.12)!important;border-color:rgba(144,147,153,.35)!important;color:#000!important}
.el-button--default:hover,.el-button--default:focus{background:rgba(144,147,153,.18)!important;border-color:rgba(144,147,153,.5)!important;color:#000!important}
.el-button--text{color:#000!important}

.el-tag{border-radius:var(--radius-base)}
.el-tag.el-tag--info{background:rgba(144,147,153,.12)!important;border:1px solid rgba(144,147,153,.35)!important;color:#000!important}
.el-tag.el-tag--warning{background:rgba(230,162,60,.12)!important;border:1px solid rgba(230,162,60,.35)!important;color:#000!important}
.el-tag.el-tag--success{background:rgba(103,194,58,.12)!important;border:1px solid rgba(103,194,58,.35)!important;color:#000!important}
.el-tag.el-tag--danger{background:rgba(245,108,108,.12)!important;border:1px solid rgba(245,108,108,.35)!important;color:#000!important}

.btn{box-shadow:none;transition:background-color .2s ease,border-color .2s ease,color .2s ease;border-radius:var(--radius-base)}
.btn-success{background:rgba(103,194,58,.12)!important;border-color:rgba(103,194,58,.35)!important;color:#000!important}
.btn-success:hover,.btn-success:focus{background:rgba(103,194,58,.18)!important;border-color:rgba(103,194,58,.5)!important;color:#000!important}
.btn-danger{background:rgba(245,108,108,.12)!important;border-color:rgba(245,108,108,.35)!important;color:#000!important}
.btn-danger:hover,.btn-danger:focus{background:rgba(245,108,108,.18)!important;border-color:rgba(245,108,108,.5)!important;color:#000!important}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}

html.iwk-theme-dark .toolbar-info,html.iwk-theme-dark .toolbar-info h2{color:#ffffff}

html.iwk-theme-dark .level-table{background:#343a43}
html.iwk-theme-dark .level-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .level-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
html.iwk-theme-dark .level-table tbody tr:hover{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .level-table tbody tr:hover td{color:#e5e7eb}
html.iwk-theme-dark .level-table tbody tr:last-child td{border-bottom:none}
html.iwk-theme-dark .tag-chip{color:#ffffff!important}

html.iwk-theme-dark .modal-backdrop{opacity:.55!important}
html.iwk-theme-dark .modal-content{background:#343a43;border:1px solid rgba(255,255,255,.10);box-shadow:0 18px 40px rgba(0,0,0,.45)}
html.iwk-theme-dark .modal-header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-footer{border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .modal-title{color:#ffffff}
html.iwk-theme-dark .close{color:#ffffff;opacity:.8}
html.iwk-theme-dark .close:hover{opacity:1}

html.iwk-theme-dark .form-group label{color:#ffffff}
html.iwk-theme-dark .form-control{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
html.iwk-theme-dark .form-control:focus{border-color:rgba(96,165,250,.65);box-shadow:0 0 0 2px rgba(96,165,250,.18)}
html.iwk-theme-dark .layui-select{background-color:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#ffffff!important}

html.iwk-theme-dark .el-pagination.is-background .el-pager li,
html.iwk-theme-dark .el-pagination.is-background .btn-prev,
html.iwk-theme-dark .el-pagination.is-background .btn-next{background:rgba(255,255,255,.08)!important;color:#e5e7eb!important;border:1px solid rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-pagination.is-background .el-pager li:not(.disabled):hover{background:rgba(255,255,255,.12)!important}
html.iwk-theme-dark .el-pagination.is-background .el-pager li.active{background:rgba(96,165,250,.22)!important;border-color:rgba(96,165,250,.55)!important;color:#ffffff!important}

/* 夜间模式下按钮/标签文字不应被强制为黑色（本页多处用了 !important） */
html.iwk-theme-dark .el-button--primary,
html.iwk-theme-dark .el-button--success,
html.iwk-theme-dark .el-button--danger,
html.iwk-theme-dark .el-button--default,
html.iwk-theme-dark .el-button--text,
html.iwk-theme-dark .el-tag.el-tag--info,
html.iwk-theme-dark .el-tag.el-tag--warning,
html.iwk-theme-dark .el-tag.el-tag--success,
html.iwk-theme-dark .el-tag.el-tag--danger,
html.iwk-theme-dark .btn-success,
html.iwk-theme-dark .btn-danger{color:#ffffff!important}

html.iwk-theme-dark .el-tag.el-tag--info{background:rgba(255,255,255,.10)!important;border-color:rgba(255,255,255,.14)!important;color:#e5e7eb!important}
html.iwk-theme-dark .el-tag.el-tag--warning{background:rgba(230,162,60,.16)!important;border-color:rgba(230,162,60,.35)!important}
html.iwk-theme-dark .el-tag.el-tag--success{background:rgba(103,194,58,.16)!important;border-color:rgba(103,194,58,.35)!important}
html.iwk-theme-dark .el-tag.el-tag--danger{background:rgba(245,108,108,.16)!important;border-color:rgba(245,108,108,.35)!important}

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

@media (max-width:768px){
    .settings-toolbar{flex-wrap:nowrap;padding:16px 18px}

    .level-admin-dialog{width:calc(100% - 24px)!important;margin:12px auto!important}
    .level-admin-dialog .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
    .level-admin-dialog .el-dialog__footer{padding-top:10px}
}
</style>
     <div class="app-content-body">
        <div class="help-card">
            <div id="orderlist">
                <div class="real-content-wrapper">

                    <div class="settings-toolbar">
                        <div class="toolbar-info">
                            <h2>等级列表</h2>
                        </div>
                        <div class="toolbar-actions">
                            <el-button type="primary" icon="el-icon-plus" @click="prepareAdd">添加等级</el-button>
                        </div>
                    </div>

                    <div class="level-table-card">
                        <div class="level-table-wrapper">
                            <table class="level-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>排序</th>
                                        <th>等级名称</th>
                                        <th>等级费率</th>
                                        <th>开通价格</th>
                                        <th>添加扣费</th>
                                        <th>改价扣费</th>
                                        <th>状态</th>
                                        <th>添加时间</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="res in row ? row.data : []" :key="res.id">
                                        <td>{{res.id}}</td>
                                        <td>{{res.sort}}</td>
                                        <td style="text-align:left;padding-left:20px;">{{res.name}}</td>
                                        <td><el-tag type="info" effect="plain" class="tag-chip">{{res.rate}}</el-tag></td>
                                        <td><el-tag type="warning" effect="plain" class="tag-chip">{{res.money}}</el-tag></td>
                                        <td>
                                            <el-tag :type="res.addkf==1?'success':'danger'" effect="dark" class="tag-chip">
                                                {{ res.addkf==1 ? '打开' : '关闭' }}
                                            </el-tag>
                                        </td>
                                        <td>
                                            <el-tag :type="res.gjkf==1?'success':'danger'" effect="dark" class="tag-chip">
                                                {{ res.gjkf==1 ? '打开' : '关闭' }}
                                            </el-tag>
                                        </td>
                                        <td>
                                            <el-tag :type="res.status==1?'success':'info'" effect="dark" class="tag-chip">
                                                {{ res.status==1 ? '已启用' : '未启用' }}
                                            </el-tag>
                                        </td>
                                        <td>{{res.time}}</td>
                                        <td>
                                            <div class="ops-column">
                                                <el-button type="primary" size="mini" @click="prepareEdit(res)">编辑</el-button>
                                                <el-button type="danger" size="mini" @click="showDeleteConfirm(res.id)">删除</el-button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="!row || !row.data || row.data.length===0">
                                        <td colspan="10" style="text-align:center;color:#9ca3af;padding:30px 0;">暂无等级数据</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="margin-top:15px;text-align:center" v-if="row && row.last_page>1">
                            <el-pagination
                                background
                                layout="prev, pager, next"
                                :page-count="row.last_page"
                                :current-page.sync="currentPage"
                                @current-change="handlePageChange"
                            />
                        </div>
                    </div>

                    <el-dialog title="等级修改" :visible.sync="editDialogVisible" width="620px" :close-on-click-modal="false" append-to-body custom-class="level-admin-dialog">
                        <form class="form-horizontal" id="form-update">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">排序</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="upm.sort" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">等级名称</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="upm.name" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">等级费率</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="upm.rate" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">开通价格</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="upm.money" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">添加用户扣费</label>
                                <div class="col-sm-9">
                                    <select v-model="upm.addkf" class="layui-select" style="background:url('../index/arrow.png') no-repeat scroll 99%;width:100%">
                                        <option value="1">打开</option>
                                        <option value="0">关闭</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">修改费率扣费</label>
                                <div class="col-sm-9">
                                    <select v-model="upm.gjkf" class="layui-select" style="background:url('../index/arrow.png') no-repeat scroll 99%;width:100%">
                                        <option value="1">打开</option>
                                        <option value="0">关闭</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">状态</label>
                                <div class="col-sm-9">
                                    <select v-model="upm.status" class="layui-select" style="background:url('../index/arrow.png') no-repeat scroll 99%;width:100%">
                                        <option value="1">启用</option>
                                        <option value="0">关闭</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                        <span slot="footer" class="dialog-footer">
                            <el-button @click="editDialogVisible=false">取消</el-button>
                            <el-button type="primary" @click="up_m">确定</el-button>
                        </span>
                    </el-dialog>

                    <el-dialog title="等级添加" :visible.sync="addDialogVisible" width="620px" :close-on-click-modal="false" append-to-body custom-class="level-admin-dialog">
                        <form class="form-horizontal" id="form-add">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">排序</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="addm.sort" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">等级名称</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="addm.name" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">等级费率</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="addm.rate" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">开通价格</label>
                                <div class="col-sm-9">
                                    <input type="text" v-model="addm.money" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">添加用户扣费</label>
                                <div class="col-sm-9">
                                    <select v-model="addm.addkf" class="layui-select" style="background:url('../index/arrow.png') no-repeat scroll 99%;width:100%">
                                        <option value="1">打开</option>
                                        <option value="0">关闭</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">修改费率扣费</label>
                                <div class="col-sm-9">
                                    <select v-model="addm.gjkf" class="layui-select" style="background:url('../index/arrow.png') no-repeat scroll 99%;width:100%">
                                        <option value="1">打开</option>
                                        <option value="0">关闭</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                        <span slot="footer" class="dialog-footer">
                            <el-button @click="addDialogVisible=false">取消</el-button>
                            <el-button type="primary" @click="add_m">确定</el-button>
                        </span>
                    </el-dialog>

                    <el-dialog title="安全风险警告" :visible.sync="deleteDialogVisible" width="520px" :close-on-click-modal="false" append-to-body custom-class="level-admin-dialog">
                        <form class="form-horizontal" id="form-delete">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">管理二次验证</label>
                                <div class="col-sm-9">
                                    <input type="password" v-model="deleteAuthcode" class="form-control" placeholder="请输入验证码">
                                </div>
                            </div>
                        </form>
                        <span slot="footer" class="dialog-footer">
                            <el-button @click="deleteDialogVisible=false">取消</el-button>
                            <el-button type="primary" @click="confirmDelete">确定</el-button>
                        </span>
                    </el-dialog>
                </div>
            </div>
        </div>
   </div>
</div>
<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script>
vm=new Vue({
el:"#orderlist",
data:{
row:null,
uid:"<?php echo $uid ?>",
storeInfo:{},
tableLoading:false,
currentPage:1,
latestTime:'--',
addDialogVisible:false,
editDialogVisible:false,
deleteDialogVisible:false,
addm:{
    uid:"<?php echo $uid ?>",
    sort:'',
    name:'',
    rate:'',
    money:'',
    addkf:'1',
    gjkf:'1'
},
upm:{},
deleteId:null,
deleteAuthcode:''
},
methods:{
get:function(page){
  if(page){ this.currentPage = page; }
  this.tableLoading=true;
  var _this = this;
  this.$http.post("/apiadmin.php?act=djlist",{uid:this.uid,page:this.currentPage},{emulateJSON:true}).then(function(data){
           if(data.data.code==1){
           _this.row=data.body;
           if(_this.row && _this.row.data && _this.row.data.length>0){
                _this.latestTime=_this.row.data[0].time||'--';
           }else{
                _this.latestTime='--';
           }
           }else{
                _this.$message.error(data.data.msg);
           }
           _this.tableLoading=false;
        });
},
prepareAdd:function(){
    var nextSort=1;
    if(this.row && this.row.data && this.row.data.length>0){
        var maxSort=this.row.data.reduce(function(max,item){
            var val=parseInt(item.sort,10);
            if(isNaN(val)){ val=0; }
            return val>max?val:max;
        },0);
        nextSort=maxSort+1;
    }
    this.addm={
        uid:"<?php echo $uid ?>",
        sort:String(nextSort),
        name:'',
        rate:'',
        money:'',
        addkf:'1',
        gjkf:'1'
    };
    this.addDialogVisible = true;
},
prepareEdit:function(row){
    this.upm=Object.assign({},row);
    this.editDialogVisible = true;
},
add_m:function(){
    var _this = this;
    var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
    this.$http.post("/apiadmin.php?act=dj",{data:this.addm,active:1},{emulateJSON:true}).then(function(data){
        try { loading.close(); } catch(e) {}
        if(data.data.code==1){
            _this.get(1);
            _this.$message.success({message:data.data.msg, duration: 1600});
            _this.addDialogVisible = false;
        }else{
            _this.$message.error({message:data.data.msg, duration: 1800});
        }
    }).catch(function(){
        try { loading.close(); } catch(e) {}
        _this.$message.error({message:'操作失败', duration: 1800});
    });
},
up_m:function(){
    var _this = this;
    var loading = this.$loading({lock:true, text:'正在提交...', background:'rgba(0,0,0,.35)'});
    this.$http.post("/apiadmin.php?act=dj",{data:this.upm,active:2},{emulateJSON:true}).then(function(data){
        try { loading.close(); } catch(e) {}
        if(data.data.code==1){
            _this.get(1);
            _this.$message.success({message:data.data.msg, duration: 1600});
            _this.editDialogVisible = false;
        }else{
            _this.$message.error({message:data.data.msg, duration: 1800});
        }
    }).catch(function(){
        try { loading.close(); } catch(e) {}
        _this.$message.error({message:'操作失败', duration: 1800});
    });
},
showDeleteConfirm:function(id){
    this.deleteId = id;
    this.deleteAuthcode = '';
    this.deleteDialogVisible = true;
},
confirmDelete:function(){
    if(!this.deleteAuthcode){
        this.$message.error('请输入验证码');
        return;
    }
    var _this = this;
    var loading = this.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
    this.$http.post("/apiadmin.php?act=dj_del",{id:this.deleteId,authcode:this.deleteAuthcode},{emulateJSON:true}).then(function(data){
        try { loading.close(); } catch(e) {}
        if(data.data.code==1){
            _this.get(1);
            _this.$message.success({message:data.data.msg, duration: 1600});
            _this.deleteDialogVisible = false;
            _this.deleteId=null;
            _this.deleteAuthcode='';
        }else{
            _this.$message.error({message:data.data.msg, duration: 1800});
        }
    }).catch(function(){
        try { loading.close(); } catch(e) {}
        _this.$message.error({message:'操作失败', duration: 1800});
    });
},
handlePageChange:function(page){
    this.currentPage=page;
    this.get(page);
}
},
mounted(){
    this.get(1);
}
});
</script>
<script src="../assets/js/element.js"></script>