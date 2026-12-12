<?php
include 'headiwk.php';
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d;-ms-overflow-style:none;scrollbar-width:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.terminal-card{background:#fff;border:1px solid #edf0f5;border-radius:3px;box-shadow:0 10px 30px rgba(15,23,42,.08);padding:28px}
.terminal-title{font-size:22px;font-weight:600;margin:0 0 20px;color:#111827}
.setting-section{margin-bottom:24px}
.setting-label{display:block;font-size:14px;color:#6b7280;margin-bottom:10px}
.button-group{display:flex;flex-wrap:wrap;gap:12px}
:root{--api-primary:#2563eb;--api-success:#10b981;--api-warning:#f97316;--api-danger:#ef4444;--api-default:#606266}

.terminal-btn{padding:10px 20px;border-radius:3px;font-weight:600;font-size:14px;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none}
.terminal-btn:disabled{opacity:.5;cursor:not-allowed}

.terminal-btn{background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--api-default)}
.terminal-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}

.confirm-btn{background:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--api-primary)}
.confirm-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.test-btn{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.35);color:var(--api-success)}
.test-btn:hover{background:rgba(16,185,129,.18);border-color:rgba(16,185,129,.5)}
.warning-btn{background:rgba(249,115,22,.12);border-color:rgba(249,115,22,.35);color:var(--api-warning)}
.warning-btn:hover{background:rgba(249,115,22,.18);border-color:rgba(249,115,22,.5)}
.danger-btn{background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.35);color:var(--api-danger)}
.danger-btn:hover{background:rgba(239,68,68,.18);border-color:rgba(239,68,68,.5)}
.cancel-btn{background:rgba(96,98,102,.12);border-color:rgba(96,98,102,.35);color:var(--api-default)}
.cancel-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
.terminal-divider{height:1px;background:#e5e7eb;margin:24px 0}
.section-title{font-size:18px;font-weight:600;color:#111827;margin-bottom:15px}
.ip-list{border:1px solid #e5e7eb;border-radius:3px;background:#f8fafc;overflow:hidden}
.ip-item{padding:20px;border-bottom:1px solid #e5e7eb;display:flex;flex-direction:column;gap:12px}
.ip-item:last-child{border-bottom:none}
.ip-item:hover{background:#eef2ff}
.ip-address{font-size:18px;font-weight:700;color:#1d4ed8;font-family:'Consolas','Monaco',monospace}
.ip-details{display:flex;flex-direction:column;gap:8px}
.detail-row{display:flex;justify-content:space-between;font-size:14px;color:#475569;gap:12px;white-space:nowrap}
.detail-label{color:#94a3b8}
.detail-value{font-weight:600;color:#0f172a}
.empty-state{border:1px dashed #e5e7eb;border-radius:3px;padding:40px 0;text-align:center;background:#fff}
.empty-text{color:#94a3b8;font-size:15px}

:root{--api-dark-bg:#2f343c;--api-dark-surface:#3a404a;--api-dark-surface-2:#414957;--api-dark-border-1:rgba(255,255,255,.10);--api-dark-border-2:rgba(255,255,255,.08);--api-dark-hover:rgba(255,255,255,.06);--api-dark-text:#e5e7eb;--api-dark-text-strong:#ffffff;--api-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--api-dark-bg);color:var(--api-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--api-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--api-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .terminal-card,
html[data-theme='dark'] .terminal-card{background:var(--api-dark-surface);border-color:var(--api-dark-border-1);box-shadow:0 10px 30px rgba(0,0,0,.30)}
html.iwk-theme-dark .terminal-title,
html[data-theme='dark'] .terminal-title{color:var(--api-dark-text-strong)}
html.iwk-theme-dark .setting-label,
html[data-theme='dark'] .setting-label{color:var(--api-dark-text)}
html.iwk-theme-dark .terminal-divider,
html[data-theme='dark'] .terminal-divider{background:var(--api-dark-border-2)}
html.iwk-theme-dark .section-title,
html[data-theme='dark'] .section-title{color:var(--api-dark-text-strong)}
html.iwk-theme-dark .ip-list,
html[data-theme='dark'] .ip-list{background:rgba(255,255,255,.05);border-color:var(--api-dark-border-1)}
html.iwk-theme-dark .ip-item,
html[data-theme='dark'] .ip-item{border-bottom:1px solid var(--api-dark-border-2)}
html.iwk-theme-dark .ip-item:hover,
html[data-theme='dark'] .ip-item:hover{background:var(--api-dark-hover)}
html.iwk-theme-dark .ip-address,
html[data-theme='dark'] .ip-address{color:#93c5fd}
html.iwk-theme-dark .detail-row,
html[data-theme='dark'] .detail-row{color:var(--api-dark-text)}
html.iwk-theme-dark .detail-label,
html[data-theme='dark'] .detail-label{color:var(--api-dark-muted)}
html.iwk-theme-dark .detail-value,
html[data-theme='dark'] .detail-value{color:var(--api-dark-text-strong)}
html.iwk-theme-dark .empty-state,
html[data-theme='dark'] .empty-state{background:rgba(255,255,255,.04);border-color:var(--api-dark-border-2)}
html.iwk-theme-dark .empty-text,
html[data-theme='dark'] .empty-text{color:var(--api-dark-muted)}

html.iwk-theme-dark .apiinfo-message.el-message,
html[data-theme='dark'] .apiinfo-message.el-message{background:var(--api-dark-surface)!important;border-color:var(--api-dark-border-1)!important}
html.iwk-theme-dark .apiinfo-message.el-message .el-message__content,
html[data-theme='dark'] .apiinfo-message.el-message .el-message__content{color:var(--api-dark-text)!important}

.apiinfo-msgbox .el-message-box__status{display:none!important}
html.iwk-theme-dark .apiinfo-msgbox.el-message-box,
html[data-theme='dark'] .apiinfo-msgbox.el-message-box{background:var(--api-dark-surface)!important;border-color:var(--api-dark-border-1)!important}
html.iwk-theme-dark .apiinfo-msgbox .el-message-box__title,
html[data-theme='dark'] .apiinfo-msgbox .el-message-box__title{color:var(--api-dark-text-strong)!important}
html.iwk-theme-dark .apiinfo-msgbox .el-message-box__content,
html[data-theme='dark'] .apiinfo-msgbox .el-message-box__content{color:var(--api-dark-text)!important}
html.iwk-theme-dark .apiinfo-msgbox .el-message-box__btns .el-button,
html[data-theme='dark'] .apiinfo-msgbox .el-message-box__btns .el-button{border-radius:3px!important;box-shadow:none!important;text-shadow:none!important}

@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .terminal-card{padding:20px}
    .button-group{flex-direction:column}
    .terminal-btn{width:100%;text-align:center}
    .detail-row{flex-direction:column;align-items:flex-start;gap:4px}
}
</style>

<div id="apiInfo" class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">
            
                <h3 class="terminal-title">API管理</h3>
                <div class="setting-section">
                    <div class="setting-label">对接账号(UID)：{{ row.uid }}</div>
                    
                    <div class="button-group">
                        <button v-if="row.key == 0" @click="ktapi" class="terminal-btn confirm-btn">
                            开通API KEY
                        </button>
                        <button v-else class="terminal-btn test-btn" @click="fetchApiKey">
                            获取API KEY
                        </button>
                        <button v-if="row.key != 0" @click="gbapi" class="terminal-btn warning-btn">
                            关闭KEY
                        </button>
                    </div>
                </div>
                
                <div class="terminal-divider"></div>
                <div class="setting-section">
                    <h4 class="section-title">最近使用的IP</h4>
                    
                    <div v-if="userIps.length === 0" class="empty-state">
                        <div class="empty-text">暂无IP记录</div>
                    </div>
                    <div v-else class="ip-list">
                        <div v-for="ip in userIps" :key="ip.ip" class="ip-item">
                            <div class="ip-info">
                                <div class="ip-address">{{ ip.ip }}</div>
                                <div class="ip-details">
                                    <div class="detail-row">
                                        <span class="detail-label">最后使用时间：</span>
                                        <span class="detail-value">{{ ip.最后使用时间 }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">操作内容：</span>
                                        <span class="detail-value">{{ ip.操作内容 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
        </div>
    </div>
</div>

<?php 
require_once "footer.php";
require_once "lightyearfooter.php";
?>

<script type="text/javascript">
var vm=new Vue({
    el:"#apiInfo",
    data:{
        row:{uid:'',key:0,tuisongtoken:''},
        userIps:[]
    },
    methods:{
        showMsg:function(type,text){
            try{this.$message({type:type,message:String(text||''),showClose:true,duration:2500,customClass:'apiinfo-message'});}catch(e){}
        },
        showAlert:function(title,html){
            try{
                return this.$alert(String(html||''), String(title||'提示'), {confirmButtonText:'确定',dangerouslyUseHTMLString:true,customClass:'apiinfo-msgbox'});
            }catch(e){}
        },
        showConfirm:function(text,title){
            try{
                return this.$confirm(String(text||''), String(title||'提示'), {confirmButtonText:'确定',cancelButtonText:'取消',customClass:'apiinfo-msgbox',showClose:false,closeOnClickModal:false});
            }catch(e){}
            return Promise.reject();
        },
        userinfo:function(){
            var load=layer.load(2);
            this.$http.post("/apisub.php?act=userinfo").then(function(data){
                layer.close(load);
                if(data.data.code==1){
                    this.row=data.data
                }else{
                    vm.showMsg('error',data.data.msg)
                }
            })
        },
        getUserIps:function(){
            var load=layer.load(2);
            axios.get("/apisub.php?act=get_user_ips").then(function(data){
                layer.close(load);
                if(data.data.code==1){
                    vm.userIps=data.data.ips
                }else{
                    vm.showMsg('error',data.data.msg)
                }
            })
        },
        ktapi:function(){
            this.showConfirm('后台余额满200免费开通 未满200扣除10积分','温馨提示').then(function(){
                var load=layer.load(2);
                axios.get("/apisub.php?act=ktapi&type=1").then(function(data){
                    layer.close(load);
                    if(data.data.code==1){
                        vm.showAlert('温馨提示',data.data.msg);
                        vm.userinfo()
                    }else{
                        vm.showMsg('error',data.data.msg)
                    }
                })
            }).catch(function(){});
        },
        gbapi:function(){
            this.showConfirm('确定关闭KEY吗，关闭之后无法使用对接功能！','温馨提示').then(function(){
                var load=layer.load(2);
                axios.get("/apisub.php?act=ktapi&type=4").then(function(data){
                    layer.close(load);
                    if(data.data.code==1){
                        vm.showAlert('温馨提示',data.data.msg);
                        vm.userinfo()
                    }else{
                        vm.showMsg('error',data.data.msg)
                    }
                })
            }).catch(function(){});
        },
        fetchApiKey:function(){
            var load=layer.load(2);
            axios.get("/apisub.php?act=ktapi&type=3").then(function(data){
                layer.close(load);
                if(data.data.code==1&&data.data.key){
                    var html=''
                        + '<div style="font-size:14px;line-height:1.7;">'
                        + '  <div style="margin-bottom:10px;"><strong>您的 API KEY：</strong><span style="word-break:break-all;">' + data.data.key + '</span></div>'
                        + '  <div style="margin-bottom:10px;color:#94a3b8;">本站不存储明文秘钥，秘钥一次性生成，请立即保存。</div>'
                        + '  <div style="height:1px;background:rgba(148,163,184,.25);margin:10px 0;"></div>'
                        + '  <div style="margin-bottom:6px;"><strong>您的秘钥 MD5：</strong><span style="word-break:break-all;">' + data.data.keymd5 + '</span></div>'
                        + '  <div style="margin-top:6px;color:#ef4444;font-weight:800;">MD5仅用于套娃单页对接</div>'
                        + '</div>';
                    vm.showAlert('API KEY',html);
                }else{
                    vm.showMsg('error',data.data.msg)
                }
            })
        }
    },
    mounted(){
        this.userinfo();
        this.getUserIps();
        $('.preloader').fadeOut('slow')
    }
});
</script>
</body>
</html><?php 