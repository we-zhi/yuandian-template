<?php
include('headiwk.php');
$uid=$userrow['uid'];
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#111827;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px;display:flex;flex-direction:column;gap:24px}
.section-card{border:1px solid #e5e7eb;border-radius:3px;padding:20px;background:linear-gradient(135deg,rgba(241,245,249,.95),#fff)}
.user-panel{display:flex;align-items:center;gap:18px}
.user-panel img{width:72px;height:72px;border-radius:3px;box-shadow:0 6px 16px rgba(15,23,42,.15)}
.user-panel .meta{display:flex;flex-direction:column;gap:6px;font-size:14px;color:#475569}
.user-panel .greeting{font-size:18px;font-weight:600;color:#0f172a}
.accent-red{color:#ef4444;font-weight:600}
.accent-green{color:#10b981;font-weight:600}
.form-section{display:flex;flex-direction:column;gap:20px}
.field-label{font-size:14px;font-weight:600;margin-bottom:6px;color:#1f2937}
.inline-form{display:flex;gap:10px;flex-wrap:nowrap;align-items:center}
.terminal-input{flex:1 1 auto;min-width:180px;padding:12px 16px;border:1px solid #d1d5db;border-radius:3px;background:rgba(248,250,252,.8);font-size:15px;transition:border .2s;white-space:nowrap}
.terminal-input:focus{outline:none;border-color:#2563eb;background:#fff}
:root{--km-primary:#2563eb;--km-muted:#606266;--km-success:#22c55e;--km-danger:#ef4444}
.primary-btn{padding:12px 20px;border-radius:3px;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--km-primary);font-weight:600;box-shadow:none;text-shadow:none;cursor:pointer;transition:.2s}
.primary-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);transform:none;opacity:1}
.primary-btn:disabled{opacity:.5;cursor:not-allowed}
.notice{font-size:13px;line-height:1.8;color:#475569;background:rgba(59,130,246,.08);border-radius:3px;padding:16px;border:1px solid rgba(59,130,246,.2)}
.query-panel{border:1px solid #e5e7eb;border-radius:3px;padding:18px;background:#fff;box-shadow:0 6px 18px rgba(15,23,42,.06)}
.query-panel p{margin:6px 0;font-size:14px;color:#334155}
.status-flag{font-weight:600;padding:2px 10px;border-radius:3px}
.text-success{color:#15803d;background:rgba(34,197,94,.16)}
.text-danger{color:#b91c1c;background:rgba(248,113,113,.18)}

:root{--km-dark-bg:#2f343c;--km-dark-surface:#3a404a;--km-dark-surface-2:#414957;--km-dark-border-1:rgba(255,255,255,.10);--km-dark-border-2:rgba(255,255,255,.08);--km-dark-text:#e5e7eb;--km-dark-text-strong:#ffffff;--km-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--km-dark-bg);color:var(--km-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--km-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--km-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .section-card,
html[data-theme='dark'] .section-card{background:rgba(255,255,255,.04);border-color:var(--km-dark-border-1)}
html.iwk-theme-dark .user-panel img,
html[data-theme='dark'] .user-panel img{box-shadow:0 6px 16px rgba(0,0,0,.35)}
html.iwk-theme-dark .user-panel .meta,
html[data-theme='dark'] .user-panel .meta{color:var(--km-dark-text)}
html.iwk-theme-dark .user-panel .greeting,
html[data-theme='dark'] .user-panel .greeting{color:var(--km-dark-text-strong)}
html.iwk-theme-dark .field-label,
html[data-theme='dark'] .field-label{color:var(--km-dark-text-strong)}
html.iwk-theme-dark .terminal-input,
html[data-theme='dark'] .terminal-input{background:#2b2f36;border-color:var(--km-dark-border-1);color:var(--km-dark-text)}
html.iwk-theme-dark .terminal-input::placeholder,
html[data-theme='dark'] .terminal-input::placeholder{color:var(--km-dark-muted)}
html.iwk-theme-dark .notice,
html[data-theme='dark'] .notice{background:rgba(37,99,235,.10);border-color:rgba(37,99,235,.25);color:var(--km-dark-text)}
html.iwk-theme-dark .query-panel,
html[data-theme='dark'] .query-panel{background:rgba(255,255,255,.04);border-color:var(--km-dark-border-1);box-shadow:0 6px 18px rgba(0,0,0,.18)}
html.iwk-theme-dark .query-panel p,
html[data-theme='dark'] .query-panel p{color:var(--km-dark-text)}
html.iwk-theme-dark .status-flag,
html[data-theme='dark'] .status-flag{color:#ffffff}
html.iwk-theme-dark .text-success,
html[data-theme='dark'] .text-success{background:rgba(34,197,94,.35);color:#ffffff}
html.iwk-theme-dark .text-danger,
html[data-theme='dark'] .text-danger{background:rgba(239,68,68,.35);color:#ffffff}
html.iwk-theme-dark .primary-btn,
html[data-theme='dark'] .primary-btn{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .primary-btn:hover,
html[data-theme='dark'] .primary-btn:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}

html.iwk-theme-dark .layui-layer-msg,
html[data-theme='dark'] .layui-layer-msg{background:var(--km-dark-surface)!important;border:1px solid var(--km-dark-border-1)!important;color:var(--km-dark-text)!important}
html.iwk-theme-dark .layui-layer-msg .layui-layer-content,
html[data-theme='dark'] .layui-layer-msg .layui-layer-content{color:var(--km-dark-text)!important}
html.iwk-theme-dark .layui-layer-prompt,
html[data-theme='dark'] .layui-layer-prompt{background:var(--km-dark-surface)!important;border:1px solid var(--km-dark-border-1)!important;color:var(--km-dark-text)!important}
html.iwk-theme-dark .layui-layer-prompt .layui-layer-title,
html[data-theme='dark'] .layui-layer-prompt .layui-layer-title{background:var(--km-dark-surface-2)!important;color:var(--km-dark-text-strong)!important;border-bottom:1px solid var(--km-dark-border-1)!important}
html.iwk-theme-dark .layui-layer-prompt .layui-layer-input,
html[data-theme='dark'] .layui-layer-prompt .layui-layer-input{background:#2b2f36!important;border-color:var(--km-dark-border-1)!important;color:var(--km-dark-text)!important}
html.iwk-theme-dark .layui-layer-prompt .layui-layer-btn a,
html[data-theme='dark'] .layui-layer-prompt .layui-layer-btn a{border-radius:3px!important;box-shadow:none!important;text-shadow:none!important}

html.iwk-theme-dark .paykm-message.el-message,
html[data-theme='dark'] .paykm-message.el-message{background:var(--km-dark-surface)!important;border-color:var(--km-dark-border-1)!important}
html.iwk-theme-dark .paykm-message.el-message .el-message__content,
html[data-theme='dark'] .paykm-message.el-message .el-message__content{color:var(--km-dark-text)!important}
html.iwk-theme-dark .paykm-msgbox.el-message-box,
html[data-theme='dark'] .paykm-msgbox.el-message-box{background:var(--km-dark-surface)!important;border-color:var(--km-dark-border-1)!important}
html.iwk-theme-dark .paykm-msgbox .el-message-box__title,
html[data-theme='dark'] .paykm-msgbox .el-message-box__title{color:var(--km-dark-text-strong)!important}
html.iwk-theme-dark .paykm-msgbox .el-message-box__content,
html[data-theme='dark'] .paykm-msgbox .el-message-box__content{color:var(--km-dark-text)!important}
html.iwk-theme-dark .paykm-msgbox .el-message-box__btns .el-button,
html[data-theme='dark'] .paykm-msgbox .el-message-box__btns .el-button{border-radius:3px!important;box-shadow:none!important;text-shadow:none!important}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .user-panel{flex-direction:column;text-align:center}
    .inline-form{flex-wrap:nowrap}
    .terminal-input{flex:1 1 65%}
    .primary-btn{flex:0 0 35%;width:auto}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="cardRecharge">
            <div class="section-card">
                <div class="user-panel">
                    <img src="http://q2.qlogo.cn/headimg_dl?dst_uin=<?=$userrow['user'];?>&spec=100" alt="用户头像">
                    <div class="meta">
                        <div class="greeting"><?=$conf['sitename'];?> 欢迎您！</div>
                        <div>账号：<span class="accent-red"><?=$userrow['user'];?></span></div>
                        <div>余额：<span class="accent-green"><?=$userrow['money'];?></span></div>
                    </div>
                </div>
            </div>
            <div class="section-card form-section">
                <div>
                    <div class="field-label">卡密充值</div>
                    <div class="inline-form">
                        <input type="text" class="terminal-input" placeholder="请输入充值卡密" v-model="km">
                        <button class="primary-btn" @click="paycard">立即充值</button>
                    </div>
                </div>
                <div class="notice">
                    1. 正常情况下请联系上家进行充值；<br>
                    2. 充值卡不定时作为福利发放；<br>
                    3. 鼓励伙伴们，发展业务大展宏图。
                </div>
            </div>
            <div class="section-card form-section">
                <div>
                    <div class="field-label">充值卡查询</div>
                    <div class="inline-form">
                        <input type="text" class="terminal-input" placeholder="请输入查询卡密" v-model="querykm">
                        <button class="primary-btn" @click="querycard">立即查询</button>
                    </div>
                </div>
                <div class="query-panel">
                    <p>充值卡号：{{kminfo.content}}</p>
                    <p>卡密金额：¥ {{kminfo.money}}</p>
                    <p>卡密状态：
                        <span class="status-flag" :class="{'text-success':kminfo.status == 0,'text-danger':kminfo.status == 1}">
                            {{kminfo.status == 1 ?"已使用":"未使用"}}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script>
const cardRechargeVm = new Vue({
  el: '#cardRecharge',
  data: {
    km: '',          // 充值卡密
    querykm: '',     // 查询卡密
    kminfo: {        // 卡密查询结果
      content: '请先查询',
      money: '0',
      status: '',
    },
  },
  methods: {
    showMsg: function(type, text){
      try{this.$message({type:type,message:String(text||''),duration:2200,showClose:true,customClass:'paykm-message'});}catch(e){}
    },
    openLoading: function(){
      try{
        if(this.$loading){
          return this.$loading({lock:true,background:'rgba(0,0,0,.35)'});
        }
      }catch(e){}
      try{return {close:function(){try{layer.close(load);}catch(e){}}};}catch(e){}
      return null;
    },
    // 卡密充值
    paycard: function () {
      var loadHandle = null;
      try{loadHandle = this.$loading ? this.$loading({lock:true,background:'rgba(0,0,0,.35)'}) : null;}catch(e){}
      var load = null;
      if(!loadHandle){
        load = layer.load(2);
      }
      const params = new URLSearchParams();
      params.append('content', this.km);

      axios
        .post('/mqkm.php?act=paykm', params)
        .then((response) => {
          if(loadHandle){loadHandle.close();}else{layer.close(load);}
          const data = response.data;
          if (data.code == -1) {
            this.showMsg('error', data.msg);
          } else {
            this.showMsg('success', data.msg);
            setTimeout(function () {
              location.reload();
            }, 1000);
          }
        })
        .catch(() => {
          if(loadHandle){loadHandle.close();}else{layer.close(load);}
          this.showMsg('error', '请求失败，请重试');
        });
    },

    // 卡密查询
    querycard: function () {
      var loadHandle = null;
      try{loadHandle = this.$loading ? this.$loading({lock:true,background:'rgba(0,0,0,.35)'}) : null;}catch(e){}
      var load = null;
      if(!loadHandle){
        load = layer.load(2);
      }
      const params = new URLSearchParams();
      params.append('content', this.querykm);

      axios
        .post('/mqkm.php?act=querykm', params)
        .then((response) => {
          if(loadHandle){loadHandle.close();}else{layer.close(load);}
          const data = response.data;
          if (data.code == 1) {
            this.kminfo = data.data[0];
            this.showMsg('success', data.msg);
          } else {
            this.showMsg('error', data.msg);
          }
        })
        .catch(() => {
          if(loadHandle){loadHandle.close();}else{layer.close(load);}
          this.showMsg('error', '请求失败，请重试');
        });
    },

    // 公告设置（保留原有功能）
    szgg: function () {
      this.$prompt('设置伙伴公告，您的伙伴可看到', '公告设置', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        inputType: 'textarea',
        customClass: 'paykm-msgbox'
      }).then(({ value }) => {
        var loadHandle = null;
        try{loadHandle = this.$loading ? this.$loading({lock:true,background:'rgba(0,0,0,.35)'}) : null;}catch(e){}
        var load = null;
        if(!loadHandle){
          load = layer.load(2);
        }
        const params = new URLSearchParams();
        params.append('notice', value);

        axios
          .post('/apisub.php?act=user_notice', params)
          .then((response) => {
            if(loadHandle){loadHandle.close();}else{layer.close(load);}
            const data = response.data;
            if (data.code == 1) {
              this.showMsg('success', data.msg);
              window.location.href = '';
            } else {
              this.showMsg('error', data.msg);
            }
          })
          .catch(() => {
            if(loadHandle){loadHandle.close();}else{layer.close(load);}
            this.showMsg('error', '请求失败，请重试');
          });
      }).catch(() => {});
    },
  },
  mounted() {
    $('.preloader').fadeOut('slow');
  },
});
</script>
