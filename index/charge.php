<?php
include('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d}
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

:root{--ch-dark-bg:#2f343c;--ch-dark-surface:#3a404a;--ch-dark-border-1:rgba(255,255,255,.10);--ch-dark-border-2:rgba(255,255,255,.08);--ch-dark-text:#e5e7eb;--ch-dark-text-strong:#ffffff;--ch-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--ch-dark-bg);color:var(--ch-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--ch-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--ch-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .terminal-title,
html[data-theme='dark'] .terminal-title{color:var(--ch-dark-text-strong);border-bottom:1px solid var(--ch-dark-border-1)}
html.iwk-theme-dark .form-group label,
html[data-theme='dark'] .form-group label{color:var(--ch-dark-text-strong)}
html.iwk-theme-dark .terminal-input,
html[data-theme='dark'] .terminal-input{background:#2b2f36;border-color:var(--ch-dark-border-1);color:var(--ch-dark-text)}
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
@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .site-form{gap:14px}
}
</style>
<div id="uuidindex" class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper">
            <h3 class="terminal-title">上级资料</h3>
            
            <form class="site-form">
                <div class="form-group">
                    <label>上级邀请码</label>
                    <input type="text" class="terminal-input pastel" :value="row.yqm==''?'无':row.yqm" disabled />
                </div>
                <div class="form-group">
                    <label>上级剩余积分</label>
                    <input type="text" class="terminal-input pastel green" :value="row.money" disabled />
                </div>
                <div class="form-group">
                    <label>上级费率</label>
                    <input type="text" class="terminal-input pastel blue" :value="row.addprice" disabled />
                </div>
                <div class="form-group">
                    <label>上级代理数量</label>
                    <input type="text" class="terminal-input pastel purple" :value="row.dailishu==''?'无':row.dailishu" disabled />
                </div>
                <div class="form-group">
                    <label>上级加入时间</label>
                    <input type="text" class="terminal-input pastel orange" :value="row.addtime==''?'无':row.addtime" disabled />
                </div>
                <div class="form-group">
                    <label>上级最后操作时间</label>
                    <input type="text" class="terminal-input pastel teal" :value="row.endtime==''?'无':row.endtime" disabled />
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script type="text/javascript" src="../assets/js/charge.js"></script>
</body>
</html>