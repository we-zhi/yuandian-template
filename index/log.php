<?php
$mod = 'blank';
$title = '日志列表';
require_once('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-header{display:flex;flex-direction:column;gap:8px;margin-bottom:20px;border-bottom:1px solid #eceff3;padding-bottom:14px}
.page-header h3{margin:0;font-size:24px;font-weight:600;color:#111827}
.page-header p{margin:0;font-size:14px;color:#6b7280}
.filter-bar{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:18px}
.filter-bar > *{flex:1 1 200px;min-width:180px}
.terminal-input,.terminal-select{width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:3px;background:#fff;font-size:14px;transition:border .2s;white-space:nowrap}
.terminal-input:focus,.terminal-select:focus{outline:none;border-color:#2563eb}
:root{--lg-primary:#2563eb;--lg-muted:#606266;--lg-success:#22c55e;--lg-warning:#f59e0b;--lg-danger:#ef4444}

.terminal-btn{padding:10px 18px;border-radius:3px;font-weight:600;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--lg-primary)}
.terminal-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);transform:none;opacity:1}

#loglist .filter-bar .el-input.terminal-input,
#loglist .filter-bar .el-select.terminal-select{background:transparent;border:none;padding:0}
#loglist .filter-bar .el-input.terminal-input .el-input__inner,
#loglist .filter-bar .el-select.terminal-select .el-input__inner{height:40px;line-height:40px;border-radius:3px;border:1px solid #e5e7eb;background:#fff;color:#1f2d3d}
#loglist .filter-bar .el-input.terminal-input .el-input__inner::placeholder{color:#9ca3af}
#loglist .filter-bar .el-select.terminal-select .el-select__caret{color:#6b7280}
#loglist .filter-bar .el-button.terminal-btn{height:40px;line-height:38px;padding:0 18px}

.table-scroll-container{overflow-x:auto;border-radius:3px;border:1px solid #e5e7eb;background:#fff;box-shadow:0 4px 16px rgba(15,23,42,.05);scrollbar-width:none;-ms-overflow-style:none}
.table-scroll-container::-webkit-scrollbar{display:none}
.terminal-table{width:100%;border-collapse:collapse;min-width:960px}
.terminal-table th{background:#f8fafc;padding:14px;font-size:13px;font-weight:600;color:#6b7280;text-align:left;border-bottom:1px solid #e5e7eb;white-space:nowrap}
.terminal-table td{padding:14px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#1f2937;vertical-align:top}
.checkbox-label{display:flex;align-items:center;justify-content:center}
.terminal-checkbox{width:16px;height:16px;border:1px solid #d1d5db;border-radius:3px;appearance:none;outline:none;cursor:pointer;background:#fff;position:relative}
.terminal-checkbox:checked{background:#2563eb;border-color:#2563eb}
.terminal-checkbox:checked::after{content:'';position:absolute;top:3px;left:5px;width:4px;height:8px;border:2px solid #fff;border-top:none;border-left:none;transform:rotate(45deg)}
.type-tag{display:inline-flex;align-items:center;padding:4px 12px;border-radius:3px;font-size:12px;font-weight:600;white-space:nowrap}
.type-tag.success{background:rgba(34,197,94,.16);color:#15803d}
.type-tag.danger{background:rgba(248,113,113,.18);color:#b91c1c}
.type-tag.warning{background:rgba(251,146,60,.2);color:#b45309}
.type-tag.primary{background:rgba(59,130,246,.14);color:#1d4ed8}
.type-tag.info{background:rgba(125,211,252,.2);color:#0369a1}
.type-tag.default{background:rgba(148,163,184,.25);color:#334155}
.empty-tip{padding:60px 0;text-align:center;color:#94a3b8;font-size:14px}
.pagination-container{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:20px}
.pagination-btn{padding:8px 14px;border:1px solid #e5e7eb;border-radius:3px;background:#fff;color:#1f2937;font-weight:600;cursor:pointer;transition:.2s}
.pagination-btn[disabled]{opacity:.5;cursor:not-allowed}
.pagination-btn.active{background:#2563eb;color:#fff;border-color:#2563eb}

:root{--lg-dark-bg:#2f343c;--lg-dark-surface:#3a404a;--lg-dark-surface-2:#414957;--lg-dark-border-1:rgba(255,255,255,.10);--lg-dark-border-2:rgba(255,255,255,.08);--lg-dark-text:#e5e7eb;--lg-dark-text-strong:#ffffff;--lg-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--lg-dark-bg);color:var(--lg-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--lg-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--lg-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .page-header,
html[data-theme='dark'] .page-header{border-bottom:1px solid var(--lg-dark-border-1)}
html.iwk-theme-dark .page-header h3,
html[data-theme='dark'] .page-header h3{color:var(--lg-dark-text-strong)}
html.iwk-theme-dark .page-header p,
html[data-theme='dark'] .page-header p{color:var(--lg-dark-muted)}
html.iwk-theme-dark .table-scroll-container,
html[data-theme='dark'] .table-scroll-container{background:rgba(255,255,255,.04);border-color:var(--lg-dark-border-1);box-shadow:0 4px 16px rgba(0,0,0,.18)}
html.iwk-theme-dark .terminal-table th,
html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--lg-dark-border-1);color:var(--lg-dark-muted)}
html.iwk-theme-dark .terminal-table td,
html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--lg-dark-border-2);color:var(--lg-dark-text)}
html.iwk-theme-dark .empty-tip,
html[data-theme='dark'] .empty-tip{color:var(--lg-dark-muted)}
html.iwk-theme-dark .pagination-btn,
html[data-theme='dark'] .pagination-btn{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .pagination-btn.active,
html[data-theme='dark'] .pagination-btn.active{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark #loglist .filter-bar .el-input.terminal-input .el-input__inner,
html.iwk-theme-dark #loglist .filter-bar .el-select.terminal-select .el-input__inner,
html[data-theme='dark'] #loglist .filter-bar .el-input.terminal-input .el-input__inner,
html[data-theme='dark'] #loglist .filter-bar .el-select.terminal-select .el-input__inner{background:#2b2f36;border-color:var(--lg-dark-border-1);color:#ffffff}
html.iwk-theme-dark #loglist .filter-bar .el-input.terminal-input .el-input__inner::placeholder,
html[data-theme='dark'] #loglist .filter-bar .el-input.terminal-input .el-input__inner::placeholder{color:rgba(255,255,255,.70)}
html.iwk-theme-dark #loglist .filter-bar .el-select.terminal-select .el-select__caret,
html[data-theme='dark'] #loglist .filter-bar .el-select.terminal-select .el-select__caret{color:rgba(255,255,255,.85)}
html.iwk-theme-dark .type-tag,
html[data-theme='dark'] .type-tag{color:#ffffff}
html.iwk-theme-dark .type-tag.success,
html[data-theme='dark'] .type-tag.success{background:rgba(34,197,94,.35)}
html.iwk-theme-dark .type-tag.danger,
html[data-theme='dark'] .type-tag.danger{background:rgba(239,68,68,.35)}
html.iwk-theme-dark .type-tag.warning,
html[data-theme='dark'] .type-tag.warning{background:rgba(245,158,11,.35)}
html.iwk-theme-dark .type-tag.primary,
html[data-theme='dark'] .type-tag.primary{background:rgba(59,130,246,.35)}
html.iwk-theme-dark .type-tag.info,
html[data-theme='dark'] .type-tag.info{background:rgba(14,165,233,.35)}
html.iwk-theme-dark .type-tag.default,
html[data-theme='dark'] .type-tag.default{background:rgba(148,163,184,.30)}

@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .terminal-btn{width:100%}
}
</style>
<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="loglist">
            <div class="filter-bar">
                <el-input v-model="type" placeholder="请输入类型" class="terminal-input"></el-input>
                <el-select v-model="types" placeholder="请选择查询条件" class="terminal-select">
                    <el-option label="请选择查询条件" value=""></el-option>
                    <el-option label="用户UID" value="1"></el-option>
                    <el-option label="操作内容" value="2"></el-option>
                    <el-option label="积分变动" value="3"></el-option>
                    <el-option label="操作时间" value="4"></el-option>
                </el-select>
                <el-input v-model="qq" placeholder="请输入查询内容" class="terminal-input"></el-input>
                <el-button type="primary" @click="get(1)" class="terminal-btn">查询</el-button>
            </div>
            <div class="table-scroll-container">
                <table class="terminal-table" v-if="row && row.data">
                    <thead>
                        <tr>
                            <th>
                                <label class="checkbox-label">
                                    <input type="checkbox" id="check-all" class="terminal-checkbox">
                                </label>
                            </th>
                            <th>用户ID</th>
                            <th>类型</th>
                            <th>积分变动</th>
                            <th>积分</th>
                            <th>操作内容</th>
                            <th>操作时间</th>
                            <th>操作IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="res in row.data" :key="res.id" class="table-row">
                            <td>
                                <label class="checkbox-label">
                                    <input type="checkbox" class="terminal-checkbox">
                                </label>
                            </td>
                            <td>{{ res.uid }}</td>
                            <td>
                                <span class="type-tag" :class="getTypeClass(res.type)">
                                    {{ res.type }}
                                </span>
                            </td>
                            <td>{{ res.money }}</td>
                            <td>{{ res.smoney }}</td>
                            <td>{{ res.text }}</td>
                            <td>{{ res.addtime }}</td>
                            <td>{{ res.ip }}</td>
                        </tr>
                    </tbody>
                </table>
                <div v-else class="empty-tip">暂无日志数据</div>
            </div>
            <div class="pagination-container" v-if="row && row.last_page > 0">
                <button class="pagination-btn" @click="get(1)">首页</button>
                <button class="pagination-btn" @click="row.current_page > 1 ? get(row.current_page - 1) : ''" :disabled="row.current_page <= 1">上一页</button>
                <button class="pagination-btn" @click="get(row.current_page - 3)" v-if="row.current_page - 3 >= 1">
                    {{ row.current_page - 3 }}
                </button>
                <button class="pagination-btn" @click="get(row.current_page - 2)" v-if="row.current_page - 2 >= 1">
                    {{ row.current_page - 2 }}
                </button>
                <button class="pagination-btn" @click="get(row.current_page - 1)" v-if="row.current_page - 1 >= 1">
                    {{ row.current_page - 1 }}
                </button>
                <button class="pagination-btn active" @click="get(row.current_page)" v-if="row.current_page">
                    {{ row.current_page }}
                </button>
                <button class="pagination-btn" @click="get(row.current_page + 1)" v-if="row.current_page + 1 <= row.last_page">
                    {{ row.current_page + 1 }}
                </button>
                <button class="pagination-btn" @click="get(row.current_page + 2)" v-if="row.current_page + 2 <= row.last_page">
                    {{ row.current_page + 2 }}
                </button>
                <button class="pagination-btn" @click="get(row.current_page + 3)" v-if="row.current_page + 3 <= row.last_page">
                    {{ row.current_page + 3 }}
                </button>
                <button class="pagination-btn" @click="row.last_page > row.current_page ? get(row.current_page + 1) : ''" :disabled="row.current_page >= row.last_page">下一页</button>
                <button class="pagination-btn" @click="get(row.last_page)">尾页</button>
            </div>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script type="text/javascript" src="../assets/js/log.js"></script>