<?php
$mod = 'blank';
$title = '推送设置';
require_once('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 8px 30px rgba(15,23,42,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:28px;position:relative}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#111827}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.info-banner{background:rgba(237,242,255,.7);border:1px solid #dfe7ff;border-radius:3px;padding:14px 16px;margin-bottom:20px;color:#374151;font-size:14px;line-height:1.6}
.token-area{margin-bottom:26px}
.token-area label{display:block;font-size:14px;font-weight:600;color:#1f2937;margin-bottom:10px}
.token-input{display:flex;gap:12px;flex-wrap:wrap}
.token-input input{flex:1 1 280px;border:1px solid #dcdfe6;border-radius:3px;padding:10px 14px;font-size:14px;color:#1f2937}
.button-row{display:flex;gap:12px;flex-wrap:nowrap;margin-top:14px}
:root{--ts-primary:#2563eb;--ts-success:#16a34a;--ts-info:#2563eb;--ts-default:#606266}
html.iwk-theme-dark,html[data-theme='dark']{--ts-dark-bg:#2f343c;--ts-dark-surface:#3a404a;--ts-dark-surface-2:#414957;--ts-dark-border-1:rgba(255,255,255,.10);--ts-dark-border-2:rgba(255,255,255,.08);--ts-dark-hover:rgba(255,255,255,.06);--ts-dark-text:#e5e7eb;--ts-dark-text-strong:#ffffff;--ts-dark-muted:rgba(229,231,235,.65)}

.el-button{display:inline-flex;align-items:center;justify-content:center;border-radius:3px;padding:10px 18px;font-size:14px;font-weight:500;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none}
.el-button{--ts-btn-color:var(--ts-default);background-color:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--ts-btn-color)}
.el-button:hover{background-color:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
.el-button--primary{--ts-btn-color:var(--ts-primary);background-color:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--ts-btn-color)}
.el-button--primary:hover{background-color:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.el-button--success{--ts-btn-color:var(--ts-success);background-color:rgba(22,163,74,.12);border-color:rgba(22,163,74,.35);color:var(--ts-btn-color)}
.el-button--success:hover{background-color:rgba(22,163,74,.18);border-color:rgba(22,163,74,.5)}
.el-button--info{--ts-btn-color:var(--ts-info);background-color:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--ts-btn-color)}
.el-button--info:hover{background-color:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.switch-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px}
.switch-area{margin-bottom:26px}
.switch-area h3{font-size:18px;margin:0 0 12px;color:#111827}
.switch-item{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border:1px dashed #e5e7eb;border-radius:3px;background:rgba(248,249,250,.8);gap:12px;white-space:nowrap}
.switch-label{font-size:14px;font-weight:600;color:#111827;margin-right:12px;white-space:nowrap}
.terminal-switch{transform:scale(.9)}
.button-row .el-button,
.action-inline .el-button{flex:1 1 0;min-width:0}
.action-inline{display:flex;gap:12px;flex-wrap:nowrap;align-items:center;margin-top:18px}
.info-note{display:none}
@keyframes skeleton-loading{0%{background-position:200% 0}100%{background-position:-200% 0}}

html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--ts-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--ts-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .page-title,
html[data-theme='dark'] .page-title{border-bottom:1px solid var(--ts-dark-border-1)}
html.iwk-theme-dark .page-title h1,
html[data-theme='dark'] .page-title h1{color:var(--ts-dark-text-strong)}
html.iwk-theme-dark .page-title p,
html[data-theme='dark'] .page-title p{color:var(--ts-dark-muted)}
html.iwk-theme-dark .info-banner,
html[data-theme='dark'] .info-banner{background:rgba(37,99,235,.12);border-color:rgba(37,99,235,.28);color:var(--ts-dark-text)}
html.iwk-theme-dark .token-area label,
html[data-theme='dark'] .token-area label{color:var(--ts-dark-text-strong)}
html.iwk-theme-dark .token-input input,
html[data-theme='dark'] .token-input input{background:var(--ts-dark-bg);border-color:var(--ts-dark-border-1);color:var(--ts-dark-text)}
html.iwk-theme-dark .token-input input::placeholder,
html[data-theme='dark'] .token-input input::placeholder{color:var(--ts-dark-muted)}
html.iwk-theme-dark .switch-area h3,
html[data-theme='dark'] .switch-area h3{color:var(--ts-dark-text-strong)}
html.iwk-theme-dark .switch-item,
html[data-theme='dark'] .switch-item{background:rgba(255,255,255,.05);border-color:var(--ts-dark-border-2)}
html.iwk-theme-dark .switch-label,
html[data-theme='dark'] .switch-label{color:var(--ts-dark-text-strong)}
html.iwk-theme-dark .terminal-switch .el-switch__label,
html[data-theme='dark'] .terminal-switch .el-switch__label{color:var(--ts-dark-text) !important}
html.iwk-theme-dark .terminal-switch .el-switch__label.is-active,
html[data-theme='dark'] .terminal-switch .el-switch__label.is-active{color:var(--ts-primary) !important}
html.iwk-theme-dark .terminal-switch .el-switch__core,
html[data-theme='dark'] .terminal-switch .el-switch__core{background:rgba(255,255,255,.12) !important;border-color:rgba(255,255,255,.18) !important}
html.iwk-theme-dark .terminal-switch.is-checked .el-switch__core,
html[data-theme='dark'] .terminal-switch.is-checked .el-switch__core{background:rgba(37,99,235,.22) !important;border-color:rgba(37,99,235,.28) !important}

html.iwk-theme-dark .push-msgbox.el-message-box,
html[data-theme='dark'] .push-msgbox.el-message-box{background:var(--ts-dark-surface);border-color:var(--ts-dark-border-1)}
html.iwk-theme-dark .push-msgbox .el-message-box__title,
html[data-theme='dark'] .push-msgbox .el-message-box__title{color:var(--ts-dark-text-strong)}
html.iwk-theme-dark .push-msgbox .el-message-box__content,
html[data-theme='dark'] .push-msgbox .el-message-box__content{color:var(--ts-dark-text)}
html.iwk-theme-dark .push-msgbox .el-message-box__btns .el-button,
html[data-theme='dark'] .push-msgbox .el-message-box__btns .el-button{border-radius:3px;box-shadow:none;text-shadow:none}

html.iwk-theme-dark .push-message.el-message,
html[data-theme='dark'] .push-message.el-message{background:var(--ts-dark-surface) !important;border-color:var(--ts-dark-border-1) !important}
html.iwk-theme-dark .push-message.el-message .el-message__content,
html[data-theme='dark'] .push-message.el-message .el-message__content{color:var(--ts-dark-text) !important}
html.iwk-theme-dark .push-message.el-message .el-icon-success,
html.iwk-theme-dark .push-message.el-message .el-icon-error,
html.iwk-theme-dark .push-message.el-message .el-icon-warning,
html.iwk-theme-dark .push-message.el-message .el-icon-info,
html[data-theme='dark'] .push-message.el-message .el-icon-success,
html[data-theme='dark'] .push-message.el-message .el-icon-error,
html[data-theme='dark'] .push-message.el-message .el-icon-warning,
html[data-theme='dark'] .push-message.el-message .el-icon-info{filter:brightness(1.1)}

@media(max-width:1024px){
    .real-content-wrapper{padding:20px}
    .token-input input{flex:1 1 100%}
}
@media(max-width:640px){
    .button-row,.action-inline{gap:8px}
    .el-button{padding:8px 12px;font-size:13px}
}
</style>
<div class="app-content-body" id="push-setting-app">
    <div class="help-card">
        <div class="real-content-wrapper">

            <div class="info-banner">
                微信搜索并关注 <strong>showdoc</strong> 公众号，推送链接中 <code>/push/</code> 之后的字符串即为 TOKEN。
            </div>

            <div class="token-area">
                <label>推送凭证（用于 showdoc 推送授权）</label>
                <div class="token-input">
                    <input type="text" v-model="pushToken" placeholder="请输入推送TOKEN">
                </div>
                <div class="button-row">
                    <button class="el-button el-button--primary" @click="saveToken">保存</button>
                    <button class="el-button el-button--info" @click="testToken">测试</button>
                </div>
            </div>

            <div class="switch-area">
                <h3>推送通知开关</h3>
                <div class="switch-grid">
                    <div class="switch-item">
                        <span class="switch-label">登录通知</span>
                        <el-switch v-model="settings.login_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">工单提醒</span>
                        <el-switch v-model="settings.work_order_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">公告通知</span>
                        <el-switch v-model="settings.announcement_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">API余额预警</span>
                        <el-switch v-model="settings.balance_warning" class="terminal-switch"></el-switch>
                    </div>
                    <?php if ($userrow['uid'] == 1) { ?>
                    <div class="switch-item">
                        <span class="switch-label">站长货源余额预警</span>
                        <el-switch v-model="settings.supply_balance_warning" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">站长货源更新通知</span>
                        <el-switch v-model="settings.supply_update_notification" class="terminal-switch"></el-switch>
                    </div>
                    <?php } ?>
                    <div class="switch-item">
                        <span class="switch-label">邀请注册通知</span>
                        <el-switch v-model="settings.invite_register_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">修改密码通知</span>
                        <el-switch v-model="settings.password_change_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">登录失败通知</span>
                        <el-switch v-model="settings.login_failed_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">每日数据通知</span>
                        <el-switch v-model="settings.daily_data_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">订单完成通知</span>
                        <el-switch v-model="settings.order_complete_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">订单失败通知</span>
                        <el-switch v-model="settings.order_failed_notification" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">余额不足预警</span>
                        <el-switch v-model="settings.low_balance_warning" class="terminal-switch"></el-switch>
                    </div>
                    <div class="switch-item">
                        <span class="switch-label">充值成功通知</span>
                        <el-switch v-model="settings.recharge_success_notification" class="terminal-switch"></el-switch>
                    </div>
                </div>
                <div class="action-inline">
                    <button class="el-button el-button--success" @click="saveSettings">保存</button>
                    <?php if ($userrow['uid'] == 1) { ?>
                    <button class="el-button el-button--info" @click="triggerDailyNotification">通知</button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once("lightyearfooter.php");
require_once("footer.php");
?>
<script>
new Vue({
    el: "#push-setting-app",
    data: {
        pushToken: '',
        settings: {
            login_notification: false,
            work_order_notification: false,
            announcement_notification: false,
            balance_warning: false,
            supply_balance_warning: false,
            supply_update_notification: false,
            invite_register_notification: false,
            password_change_notification: false,
            login_failed_notification: false,
            daily_data_notification: false,
            order_complete_notification: false,
            order_failed_notification: false,
            low_balance_warning: false,
            recharge_success_notification: false,
            internship_order_notification: false,
            case_order_notification: false,
            internship_status_notification: false,
            case_status_notification: false
        }
    },
    methods: {
        getToken() {
            return axios.get("/apisub.php?act=getPushToken").then(response => {
                if (response.data.code == 1) {
                    this.pushToken = response.data.token || '';
                } else {
                    this.$message.error({message:response.data.msg,customClass:'push-message'});
                }
            }).catch(() => {
                this.$message.error({message:'请求失败',customClass:'push-message'});
            });
        },
        saveToken() {
            if (!this.pushToken.trim()) {
                this.$message.warning({message:'请输入推送TOKEN',customClass:'push-message'});
                return;
            }
            axios.get(`/apisub.php?act=savePushToken&token=${encodeURIComponent(this.pushToken)}`).then(response => {
                if (response.data.code == 1) {
                    this.$message.success({message:response.data.msg,customClass:'push-message'});
                    this.getToken();
                } else {
                    this.$message.error({message:response.data.msg,customClass:'push-message'});
                }
            }).catch(() => {
                this.$message.error({message:'请求失败',customClass:'push-message'});
            });
        },
        testToken() {
            if (!this.pushToken.trim()) {
                this.$message.warning({message:'请输入推送TOKEN',customClass:'push-message'});
                return;
            }
            axios.get(`/apisub.php?act=testPushToken&token=${encodeURIComponent(this.pushToken)}`).then(response => {
                if (response.data.code == 1) {
                    this.$message.success({message:response.data.msg,customClass:'push-message'});
                } else {
                    this.$message.error({message:response.data.msg,customClass:'push-message'});
                }
            }).catch(() => {
                this.$message.error({message:'请求失败',customClass:'push-message'});
            });
        },
        getSettings() {
            return axios.get("/apisub.php?act=getUserSetting").then(response => {
                if (response.data.code == 1) {
                    const backendSettings = response.data.settings;
                    this.settings = {
                        login_notification: !!backendSettings.login_notification,
                        work_order_notification: !!backendSettings.work_order_notification,
                        announcement_notification: !!backendSettings.announcement_notification,
                        balance_warning: !!backendSettings.balance_warning,
                        supply_balance_warning: !!backendSettings.supply_balance_warning,
                        supply_update_notification: !!backendSettings.supply_update_notification,
                        invite_register_notification: !!backendSettings.invite_register_notification,
                        password_change_notification: !!backendSettings.password_change_notification,
                        login_failed_notification: !!backendSettings.login_failed_notification,
                        daily_data_notification: !!backendSettings.daily_data_notification,
                        order_complete_notification: !!backendSettings.order_complete_notification,
                        order_failed_notification: !!backendSettings.order_failed_notification,
                        low_balance_warning: !!backendSettings.low_balance_warning,
                        recharge_success_notification: !!backendSettings.recharge_success_notification,
                        internship_order_notification: !!backendSettings.internship_order_notification,
                        case_order_notification: !!backendSettings.case_order_notification,
                        internship_status_notification: !!backendSettings.internship_status_notification,
                        case_status_notification: !!backendSettings.case_status_notification
                    };
                } else {
                    this.$message.error({message:response.data.msg,customClass:'push-message'});
                }
            }).catch(() => {
                this.$message.error({message:'请求失败',customClass:'push-message'});
            });
        },
        saveSettings() {
            const params = new URLSearchParams();
            params.append('login_notification', this.settings.login_notification ? 1 : 0);
            params.append('work_order_notification', this.settings.work_order_notification ? 1 : 0);
            params.append('announcement_notification', this.settings.announcement_notification ? 1 : 0);
            params.append('balance_warning', this.settings.balance_warning ? 1 : 0);
            params.append('supply_balance_warning', this.settings.supply_balance_warning ? 1 : 0);
            params.append('supply_update_notification', this.settings.supply_update_notification ? 1 : 0);
            params.append('invite_register_notification', this.settings.invite_register_notification ? 1 : 0);
            params.append('password_change_notification', this.settings.password_change_notification ? 1 : 0);
            params.append('login_failed_notification', this.settings.login_failed_notification ? 1 : 0);
            params.append('daily_data_notification', this.settings.daily_data_notification ? 1 : 0);
            params.append('order_complete_notification', this.settings.order_complete_notification ? 1 : 0);
            params.append('order_failed_notification', this.settings.order_failed_notification ? 1 : 0);
            params.append('low_balance_warning', this.settings.low_balance_warning ? 1 : 0);
            params.append('recharge_success_notification', this.settings.recharge_success_notification ? 1 : 0);
            params.append('internship_order_notification', this.settings.internship_order_notification ? 1 : 0);
            params.append('case_order_notification', this.settings.case_order_notification ? 1 : 0);
            params.append('internship_status_notification', this.settings.internship_status_notification ? 1 : 0);
            params.append('case_status_notification', this.settings.case_status_notification ? 1 : 0);
            axios.post("/apisub.php?act=saveUserSetting", params).then(response => {
                if (response.data.code == 1) {
                    this.$message.success({message:response.data.msg,customClass:'push-message'});
                    this.getSettings();
                } else {
                    this.$message.error({message:response.data.msg,customClass:'push-message'});
                }
            }).catch(() => {
                this.$message.error({message:'请求失败',customClass:'push-message'});
            });
        },
        triggerDailyNotification() {
            this.$confirm('确定要手动发送每日数据通知吗？这将向所有开启该功能的用户发送昨日数据统计。', '确认操作', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'warning',
                customClass: 'push-msgbox'
            }).then(() => {
                axios.get("/apisub.php?act=trigger_daily_notification").then(response => {
                    if (response.data.code == 1) {
                        this.$message.success({message:response.data.msg,customClass:'push-message'});
                    } else {
                        this.$message.error({message:response.data.msg,customClass:'push-message'});
                    }
                }).catch(() => {
                    this.$message.error({message:'请求失败',customClass:'push-message'});
                });
            }).catch(() => {
                this.$message.info({message:'已取消操作',customClass:'push-message'});
            });
        },
        hideSkeleton: function() {
            var skeleton = document.getElementById('skeleton');
            var app = document.getElementById('push-setting-app');
            
            if (skeleton && !skeleton.classList.contains('hidden')) {
                skeleton.classList.add('hidden');
                setTimeout(function() {
                    if (skeleton && skeleton.parentNode) {
                        skeleton.parentNode.removeChild(skeleton);
                    }
                }, 400);
            }
            
            if (app) {
                app.classList.add('loaded');
            }
        }
    },
    mounted() {
        var self = this;
        Promise.all([
            this.getToken(),
            this.getSettings()
        ]).then(() => {
            self.hideSkeleton();
        }).catch(() => {
            self.hideSkeleton();
        });
        $('.preloader').fadeOut('slow');
    }
});
</script>