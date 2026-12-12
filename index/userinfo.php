<?php
include('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{width:0;height:0;display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.terminal-title{font-size:22px;font-weight:600;margin:0 0 18px;color:#111827;padding-bottom:12px;border-bottom:1px solid #eceff3}
.site-form{display:flex;flex-direction:column;gap:18px}
.form-group{display:flex;flex-direction:column}
.form-group label{color:#6b7280;font-size:14px;margin-bottom:8px;font-weight:600}
.terminal-input{width:100%;padding:12px 16px;border:1px solid rgba(255,255,255,.35);border-radius:3px;font-size:15px;background:rgba(99,102,241,.12);color:#1f2a37;backdrop-filter:blur(6px);cursor:not-allowed;transition:border .2s,transform .2s;white-space:nowrap}
.terminal-input.pastel{background:rgba(99,102,241,.12)}
.terminal-input.pastel.green{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.25)}
.terminal-input.pastel.blue{background:rgba(59,130,246,.12);border-color:rgba(59,130,246,.25)}
.terminal-input.pastel.purple{background:rgba(168,85,247,.12);border-color:rgba(168,85,247,.25)}
.terminal-input.pastel.orange{background:rgba(249,115,22,.12);border-color:rgba(249,115,22,.25)}
.terminal-input.pastel.teal{background:rgba(45,212,191,.12);border-color:rgba(45,212,191,.25)}
.terminal-input:focus{outline:none;border-color:rgba(37,99,235,.45);transform:translateY(-1px)}

.terminal-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 20px;border-radius:3px;font-weight:600;font-size:14px;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none;background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:#606266}
.terminal-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
.terminal-btn.default{background:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--ui-primary)}
.terminal-btn.default:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.terminal-btn.secondary{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.35);color:var(--ui-secondary)}
.terminal-btn.secondary:hover{background:rgba(16,185,129,.18);border-color:rgba(16,185,129,.5)}
.terminal-btn.success{background:rgba(34,197,94,.12);border-color:rgba(34,197,94,.35);color:var(--ui-success)}
.terminal-btn.success:hover{background:rgba(34,197,94,.18);border-color:rgba(34,197,94,.5)}

.button-area{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}

.terminal-popup-content{padding:10px 5px;display:flex;flex-direction:column;gap:14px;max-height:70vh;overflow-y:auto;scrollbar-width:none;-ms-overflow-style:none}
.terminal-popup-content::-webkit-scrollbar{display:none}
.popup-label{font-size:13px;font-weight:600;color:#4b5563}
.popup-inline-group{display:flex;flex-direction:column;gap:6px}
.popup-input{background:#f3f4f6!important;border:1px solid #d1d5db!important;border-radius:3px;color:#1f2937!important;white-space:nowrap}
.popup-checkbox-group{display:flex;align-items:center;gap:8px;padding:0}
.terminal-checkbox{width:16px;height:16px;border-radius:3px;border:1px solid #cbd5f5;cursor:pointer}
.checkbox-label{font-size:13px;color:#6b7280}
.popup-btn{border-radius:3px;padding:8px 18px;font-weight:600;box-shadow:none;text-shadow:none}
.popup-btn.confirm-btn{background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--ui-primary)}
.popup-btn.confirm-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.popup-btn.cancel-btn{background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:#606266}
.popup-btn.cancel-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}

.terminal-popup .layui-layer-content{overflow:hidden!important;scrollbar-width:none;-ms-overflow-style:none}
.terminal-popup .layui-layer-content::-webkit-scrollbar{display:none}
.terminal-popup .terminal-popup-content{max-height:none!important;overflow:hidden!important}

.coin-exchange-box{display:flex;flex-direction:column;gap:12px}
.coin-exchange-meta{display:flex;gap:10px;flex-wrap:wrap}
.coin-exchange-pill{flex:1;min-width:140px;padding:10px 12px;border-radius:3px;border:1px solid rgba(15,23,42,.08);background:#f8fafc}
.coin-exchange-pill .k{font-size:12px;color:#64748b;font-weight:700;margin-bottom:4px}
.coin-exchange-pill .v{font-size:16px;color:#0f172a;font-weight:900;letter-spacing:.2px}
.coin-exchange-note{font-size:12px;color:#64748b;line-height:1.45}
.coin-exchange-actions{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
.coin-exchange-actions .terminal-btn{box-shadow:none}

:root{--ui-dark-bg:#2f343c;--ui-dark-surface:#3a404a;--ui-dark-surface-2:#414957;--ui-dark-border-1:rgba(255,255,255,.10);--ui-dark-border-2:rgba(255,255,255,.08);--ui-dark-text:#e5e7eb;--ui-dark-text-strong:#ffffff;--ui-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--ui-dark-bg);color:var(--ui-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--ui-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--ui-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .terminal-title,
html[data-theme='dark'] .terminal-title{color:var(--ui-dark-text-strong);border-bottom:1px solid var(--ui-dark-border-1)}
html.iwk-theme-dark .form-group label,
html[data-theme='dark'] .form-group label{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .terminal-input,
html[data-theme='dark'] .terminal-input{background:#2b2f36;border-color:var(--ui-dark-border-1);color:var(--ui-dark-text)}
html.iwk-theme-dark .terminal-input.pastel,
html[data-theme='dark'] .terminal-input.pastel{background:#2b2f36}
html.iwk-theme-dark .terminal-input.pastel.green,
html[data-theme='dark'] .terminal-input.pastel.green{border-color:rgba(16,185,129,.28)}
html.iwk-theme-dark .terminal-input.pastel.blue,
html[data-theme='dark'] .terminal-input.pastel.blue{border-color:rgba(59,130,246,.28)}
html.iwk-theme-dark .terminal-input.pastel.purple,
html[data-theme='dark'] .terminal-input.pastel.purple{border-color:rgba(168,85,247,.28)}
html.iwk-theme-dark .terminal-input.pastel.orange,
html[data-theme='dark'] .terminal-input.pastel.orange{border-color:rgba(249,115,22,.28)}
html.iwk-theme-dark .terminal-input.pastel.teal,
html[data-theme='dark'] .terminal-input.pastel.teal{border-color:rgba(45,212,191,.28)}

html.iwk-theme-dark .terminal-popup.layui-layer,
html[data-theme='dark'] .terminal-popup.layui-layer{background:var(--ui-dark-surface) !important;color:var(--ui-dark-text) !important;border:1px solid var(--ui-dark-border-1) !important}
html.iwk-theme-dark .terminal-popup .layui-layer-title,
html[data-theme='dark'] .terminal-popup .layui-layer-title{background:var(--ui-dark-surface-2) !important;color:var(--ui-dark-text-strong) !important;border-bottom:1px solid var(--ui-dark-border-1) !important}
html.iwk-theme-dark .terminal-popup .layui-layer-content,
html[data-theme='dark'] .terminal-popup .layui-layer-content{color:var(--ui-dark-text) !important}
html.iwk-theme-dark .terminal-popup .popup-label,
html[data-theme='dark'] .terminal-popup .popup-label{color:var(--ui-dark-text-strong) !important}
html.iwk-theme-dark .terminal-popup .checkbox-label,
html[data-theme='dark'] .terminal-popup .checkbox-label{color:var(--ui-dark-muted) !important}
html.iwk-theme-dark .terminal-popup .popup-input,
html[data-theme='dark'] .terminal-popup .popup-input{background:#2b2f36 !important;border-color:var(--ui-dark-border-1) !important;color:var(--ui-dark-text) !important}
html.iwk-theme-dark .coin-exchange-pill,
html[data-theme='dark'] .coin-exchange-pill{background:rgba(255,255,255,.05);border-color:var(--ui-dark-border-2)}
html.iwk-theme-dark .coin-exchange-pill .k,
html[data-theme='dark'] .coin-exchange-pill .k{color:var(--ui-dark-muted)}
html.iwk-theme-dark .coin-exchange-pill .v,
html[data-theme='dark'] .coin-exchange-pill .v{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .coin-exchange-note,
html[data-theme='dark'] .coin-exchange-note{color:var(--ui-dark-muted)}

html.iwk-theme-dark .userinfo-dialog.el-dialog,
html[data-theme='dark'] .userinfo-dialog.el-dialog{background:var(--ui-dark-surface);border:1px solid var(--ui-dark-border-1)}
html.iwk-theme-dark .userinfo-dialog .el-dialog__header,
html[data-theme='dark'] .userinfo-dialog .el-dialog__header{border-bottom:1px solid var(--ui-dark-border-1)}
html.iwk-theme-dark .userinfo-dialog .el-dialog__title,
html[data-theme='dark'] .userinfo-dialog .el-dialog__title{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .userinfo-dialog .el-dialog__headerbtn .el-dialog__close,
html[data-theme='dark'] .userinfo-dialog .el-dialog__headerbtn .el-dialog__close{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .userinfo-dialog .el-dialog__body,
html[data-theme='dark'] .userinfo-dialog .el-dialog__body{color:var(--ui-dark-text)}
html.iwk-theme-dark .userinfo-dialog .el-dialog__footer,
html[data-theme='dark'] .userinfo-dialog .el-dialog__footer{background:var(--ui-dark-surface-2);border-top:1px solid var(--ui-dark-border-1)}
html.iwk-theme-dark .userinfo-dialog .el-form-item__label,
html[data-theme='dark'] .userinfo-dialog .el-form-item__label{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .userinfo-dialog .el-input__inner,
html[data-theme='dark'] .userinfo-dialog .el-input__inner{background:#2b2f36;border-color:var(--ui-dark-border-1);color:var(--ui-dark-text)}
html.iwk-theme-dark .userinfo-dialog .el-input__inner::placeholder,
html[data-theme='dark'] .userinfo-dialog .el-input__inner::placeholder{color:var(--ui-dark-muted)}
html.iwk-theme-dark .userinfo-dialog .el-checkbox__label,
html[data-theme='dark'] .userinfo-dialog .el-checkbox__label{color:var(--ui-dark-text)}
html.iwk-theme-dark .userinfo-dialog .el-radio,
html.iwk-theme-dark .userinfo-dialog .el-radio__label,
html[data-theme='dark'] .userinfo-dialog .el-radio,
html[data-theme='dark'] .userinfo-dialog .el-radio__label{color:var(--ui-dark-text)}

html.iwk-theme-dark .userinfo-message.el-message,
html[data-theme='dark'] .userinfo-message.el-message{background:var(--ui-dark-surface);border-color:var(--ui-dark-border-1)}
html.iwk-theme-dark .userinfo-message.el-message .el-message__content,
html[data-theme='dark'] .userinfo-message.el-message .el-message__content{color:var(--ui-dark-text)}

html.iwk-theme-dark .userinfo-msgbox.el-message-box,
html[data-theme='dark'] .userinfo-msgbox.el-message-box{background:var(--ui-dark-surface);border-color:var(--ui-dark-border-1)}
html.iwk-theme-dark .userinfo-msgbox .el-message-box__title,
html[data-theme='dark'] .userinfo-msgbox .el-message-box__title{color:var(--ui-dark-text-strong)}
html.iwk-theme-dark .userinfo-msgbox .el-message-box__content,
html[data-theme='dark'] .userinfo-msgbox .el-message-box__content{color:var(--ui-dark-text)}
html.iwk-theme-dark .userinfo-msgbox .el-message-box__btns .el-button,
html[data-theme='dark'] .userinfo-msgbox .el-message-box__btns .el-button{border-radius:3px;box-shadow:none;text-shadow:none}

@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .button-area{flex-direction:column}
    .button-area .terminal-btn{width:100%;text-align:center}
}
</style>

<div id="userindex" class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper">
        <el-dialog
            title="金币转积分"
            :visible.sync="coinDialogVisible"
            width="520px"
            custom-class="userinfo-dialog"
            :close-on-click-modal="false"
        >
            <div class="coin-exchange-box">
                <div class="coin-exchange-meta">
                    <div class="coin-exchange-pill">
                        <div class="k">当前金币</div>
                        <div class="v">{{ Number(currentCoin||0).toFixed(2) }}</div>
                    </div>
                    <div class="coin-exchange-pill">
                        <div class="k">当前积分</div>
                        <div class="v">{{ Number(currentMoney||0).toFixed(2) }}</div>
                    </div>
                </div>
                <div class="coin-exchange-note">转换比例：<strong>1金币 = 1积分</strong>，转换后金币减少、积分增加。</div>
                <el-form label-position="top">
                    <el-form-item label="转换数量">
                        <el-input v-model="coinToPointsAmount" placeholder="请输入转换数量" type="number"></el-input>
                    </el-form-item>
                </el-form>
            </div>
            <div slot="footer" class="dialog-footer">
                <button type="button" class="terminal-btn default" @click="submitCoinToPoints">确定</button>
                <button type="button" class="terminal-btn secondary" @click="coinDialogVisible=false">取消</button>
            </div>
        </el-dialog>

        <el-dialog
            title="设置邀请信息"
            :visible.sync="inviteSettingDialogVisible"
            width="520px"
            custom-class="userinfo-dialog"
            :close-on-click-modal="false"
        >
            <el-form label-position="top">
                <el-form-item label="默认费率">
                    <el-input v-model="inviteForm.yqprice" placeholder="请输入费率" type="number"></el-input>
                </el-form-item>
                <el-form-item>
                    <el-checkbox v-model="inviteForm.useCustomYqm">自定义邀请码（需额外扣费5积分）</el-checkbox>
                </el-form-item>
                <el-form-item label="邀请码" v-if="inviteForm.useCustomYqm">
                    <el-input v-model="inviteForm.customYqm" placeholder="4-8位字母或数字" maxlength="8"></el-input>
                </el-form-item>
            </el-form>
            <div slot="footer" class="dialog-footer">
                <button type="button" class="terminal-btn default" @click="submitInviteSetting">确定</button>
                <button type="button" class="terminal-btn secondary" @click="inviteSettingDialogVisible=false">取消</button>
            </div>
        </el-dialog>

        <h3 class="terminal-title">个人资料</h3>
        <form class="site-form">
            <div class="form-group">
                <label>昵称</label>
                <input type="text" class="terminal-input pastel" :value="row.name" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>账号</label>
                <input type="text" class="terminal-input pastel blue" :value="row.user" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>剩余积分</label>
                <input type="text" class="terminal-input pastel green" :value="row.money" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>金币余额</label>
                <input type="text" class="terminal-input pastel teal" :value="row.coin || '0.00'" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>总充值</label>
                <input type="text" class="terminal-input pastel orange" :value="row.zcz" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>费率</label>
                <input type="text" class="terminal-input pastel purple" :value="row.addprice" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>等级名</label>
                <input type="text" class="terminal-input pastel" :value="row.djname == '' ? '无' : row.djname" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>邀请码</label>
                <input type="text" class="terminal-input pastel blue" :value="row.yqm == '' ? '无' : row.yqm" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>邀请费率</label>
                <input type="text" class="terminal-input pastel green" :value="row.yqprice == '' ? '无' : row.yqprice" disabled="disabled" />
            </div>
            <div class="form-group">
                <label>加入时间</label>
                <input type="text" class="terminal-input pastel orange" :value="row.addtime" disabled="disabled" />
            </div>
        </form>
        <div class="button-area">
            <button v-if="row.yqm == 0" @click="szyqprice" class="terminal-btn default">开通邀请码</button>
            <button v-else class="terminal-btn secondary" @click="szyqprice">重设邀请码</button>
            <button v-if="row.yqm != '' && row.yqm != '0'" @click="copyInviteLink" class="terminal-btn success">复制邀请链接</button>
            <button @click="coinToPoints" class="terminal-btn default">金币转积分</button>
        </div>
    </div>
  </div>
</div>

<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script type="text/javascript">
    var vm = new Vue({
        el: "#userindex",
        data: {
            row: null,
            inte: '',
            useCustomYqm: false,
            customYqm: '',
            coinDialogVisible: false,
            inviteSettingDialogVisible: false,
            currentCoin: 0,
            currentMoney: 0,
            coinToPointsAmount: 0,
            inviteForm: {
                yqprice: '',
                useCustomYqm: false,
                customYqm: ''
            }
        },
        methods: {
            getTerminalModalArea: function(desktopWidthPx, desktopHeightPx) {
                const w = window.innerWidth || document.documentElement.clientWidth || 375;
                if (w <= 520) {
                    return ['92vw', 'auto'];
                }
                return [desktopWidthPx, desktopHeightPx];
            },

            userinfo: function() {
                var load = layer.load(2);
                axios.post("/apisub.php?act=userinfo")
                    .then(response => {
                        layer.close(load);
                        const data = response.data;
                        if (data.code == 1) {
                            this.row = data;
                        } else {
                            this.$message.error({message: data.msg, customClass: 'userinfo-message'});
                        }
                    })
                    .catch(error => {
                        layer.close(load);
                        console.error(error);
                        this.$message.error({message: '请求失败，请检查网络', customClass: 'userinfo-message'});
                    });
            },

            coinToPoints: function() {
                if (!this.row) {
                    this.$message.info({message: '用户信息加载中', customClass: 'userinfo-message'});
                    return;
                }
                const currentCoin = parseFloat(this.row.coin || 0) || 0;

                const currentMoney = parseFloat(this.row.money || 0) || 0;

                this.currentCoin = currentCoin;
                this.currentMoney = currentMoney;
                this.coinDialogVisible = true;
            },

            submitCoinToPoints: function() {
                const val = this.coinToPointsAmount;
                if (!val || !String(val).trim()) {
                    this.$message.error({message: '请输入转换数量', customClass: 'userinfo-message'});
                    return;
                }
                const amount = parseFloat(val);
                if (!(amount > 0)) {
                    this.$message.error({message: '转换数量必须大于0', customClass: 'userinfo-message'});
                    return;
                }
                if (amount > this.currentCoin) {
                    this.$message.error({message: '金币余额不足', customClass: 'userinfo-message'});
                    return;
                }

                var load = layer.load(2);
                const params = new URLSearchParams();
                params.append('amount', amount);
                axios.post('/apisub.php?act=coin_to_points', params)
                    .then(response => {
                        layer.close(load);
                        const data = response.data;
                        if (data.code == 1) {
                            this.userinfo();
                            this.$message.success({message: data.msg, customClass: 'userinfo-message'});
                            this.coinDialogVisible = false;
                        } else {
                            this.$message.error({message: (data.msg || '转换失败'), customClass: 'userinfo-message'});
                        }
                    })
                    .catch(error => {
                        layer.close(load);
                        console.error(error);
                        this.$message.error({message: '请求失败，请检查网络', customClass: 'userinfo-message'});
                    });
            },

            szyqprice: function() {
                this.inviteForm.yqprice = '';
                this.inviteForm.useCustomYqm = false;
                this.inviteForm.customYqm = '';
                this.inviteSettingDialogVisible = true;
            },

            submitInviteSetting: function() {
                const yqprice = this.inviteForm.yqprice;
                const useCustomYqm = this.inviteForm.useCustomYqm;
                const customYqm = this.inviteForm.customYqm;

                if (!yqprice || yqprice < 0.2) {
                    this.$message.error({message: "费率不能小于0.2", customClass: 'userinfo-message'});
                    return;
                }
                if (useCustomYqm && (!customYqm || !/^[a-zA-Z0-9]{4,8}$/.test(customYqm))) {
                    this.$message.error({message: "邀请码必须是4-8位字母或数字", customClass: 'userinfo-message'});
                    return;
                }

                var load = layer.load(2);
                const params = new URLSearchParams();
                params.append('yqprice', yqprice);
                if (useCustomYqm && customYqm) {
                    params.append('yqm', customYqm);
                }

                axios.post("/apisub.php?act=yqprice", params)
                    .then(response => {
                        layer.close(load);
                        const data = response.data;
                        if (data.code == 1) {
                            this.userinfo();
                            this.$message.success({message: data.msg, customClass: 'userinfo-message'});
                        } else {
                            this.$message.error({message: data.msg, customClass: 'userinfo-message'});
                        }
                    })
                    .catch(error => {
                        layer.close(load);
                        console.error(error);
                        this.$message.error({message: '请求失败，请检查网络', customClass: 'userinfo-message'});
                    });
            },

            copyInviteLink: function() {
                if (!this.row || !this.row.yqm) {
                    this.$message.error({message: '邀请码不存在', customClass: 'userinfo-message'});
                    return;
                }

                var inviteLink = window.location.origin + '/index/login.php?invite=' + this.row.yqm;
                var self = this;

                var fallbackCopy = function(text){
                    try{
                        var tempTextArea = document.createElement('textarea');
                        tempTextArea.value = text;
                        document.body.appendChild(tempTextArea);
                        tempTextArea.select();
                        var ok = document.execCommand('copy');
                        document.body.removeChild(tempTextArea);
                        return ok;
                    }catch(e){
                        try{document.body.removeChild(tempTextArea);}catch(e2){}
                        return false;
                    }
                };

                if(navigator.clipboard && navigator.clipboard.writeText){
                    navigator.clipboard.writeText(inviteLink).then(function(){
                        self.$message.success({message:'邀请链接已复制到剪贴板',customClass:'userinfo-message'});
                    }).catch(function(){
                        var ok=fallbackCopy(inviteLink);
                        if(ok){
                            self.$message.success({message:'邀请链接已复制到剪贴板',customClass:'userinfo-message'});
                        }else{
                            self.$alert('请手动复制以下链接：' + inviteLink, '邀请链接', {confirmButtonText:'确定',customClass:'userinfo-msgbox'});
                        }
                    });
                    return;
                }

                var ok = fallbackCopy(inviteLink);
                if(ok){
                    this.$message.success({message:'邀请链接已复制到剪贴板',customClass:'userinfo-message'});
                }else{
                    this.$alert('请手动复制以下链接：' + inviteLink, '邀请链接', {confirmButtonText:'确定',customClass:'userinfo-msgbox'});
                }
            },
        },
        mounted() {
            this.userinfo();
            $('.preloader').fadeOut('slow');
        }
    });
</script>