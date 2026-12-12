<?php
require_once('headiwk.php');
$mod = 'blank';
$title = '质押中心';
if ($userrow['uuid'] != 1) {
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#333}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.section-divider{height:1px;background:#eceff3;margin:24px 0}
.terminal-content{padding:0 0 28px;background:transparent;border:none;box-shadow:none}
.terminal-content + .terminal-content{margin-top:10px}
.terminal-title{font-size:20px;font-weight:600;margin:0 0 18px;color:#1f2d3d;padding-bottom:12px;border-bottom:1px solid #eceff3}
.zhiya-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px}
.zhiya-card{background:#fdfdfd;border:1px solid #e5e7eb;border-radius:3px;overflow:hidden;transition:.25s}
.zhiya-card:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(15,23,42,.08)}
.zhiya-card.disabled{opacity:.7;cursor:not-allowed}
.zhiya-card-header{padding:14px 18px;background:#f8fafc;border-bottom:1px solid #eef2f7;font-weight:600;color:#1e293b}
.zhiya-card-body{padding:16px 18px}
.zhiya-info{display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:#4b5563;gap:12px;white-space:nowrap}
.info-value{font-weight:700;color:#2563eb}
.zhiya-action{text-align:center;margin-top:16px}
:root{--zh-primary:#2563eb;--zh-success:#10b981;--zh-danger:#ef4444;--zh-muted:#606266}
.terminal-btn{padding:10px 20px;border-radius:3px;font-size:14px;font-weight:600;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none;background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--zh-primary)}
.terminal-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);opacity:1}
.terminal-btn:disabled{opacity:.5;cursor:not-allowed}
.small-btn{padding:6px 12px;font-size:13px;margin-right:8px;box-shadow:none}
.confirm-btn{background:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--zh-primary)}
.confirm-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
.extend-btn{background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.35);color:var(--zh-success)}
.extend-btn:hover{background:rgba(16,185,129,.18);border-color:rgba(16,185,129,.5)}
.cancel-btn{background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.35);color:var(--zh-danger)}
.cancel-btn:hover{background:rgba(239,68,68,.18);border-color:rgba(239,68,68,.5)}
.terminal-table-container{margin-bottom:15px;overflow-x:auto;border-radius:3px;border:1px solid #e5e7eb;background:#fff;box-shadow:0 4px 16px rgba(15,23,42,.04)}
.terminal-table{width:100%;border-collapse:collapse;background:#fff;min-width:720px}
.terminal-table th{background:#f8fafc;font-weight:600;color:#1f2937;text-align:left;padding:14px;border-bottom:1px solid #e5e7eb;font-size:14px;white-space:nowrap}
.terminal-table td{padding:14px;border-bottom:1px solid #f1f5f9;color:#374151;font-size:14px;white-space:nowrap}
.terminal-table tr:hover{background:#f9fafb}
.expired-row{background:#fff5f5}
.warning-row{background:#fffbea}
.status-tag{display:inline-flex;align-items:center;justify-content:center;padding:4px 10px;border-radius:3px;font-size:12px;font-weight:600}
.status-tag.status-0{background:rgba(248,113,113,.15);color:#b91c1c}
.status-tag.status-1{background:rgba(52,211,153,.15);color:#047857}
.status-tag.status-2{background:rgba(251,191,36,.18);color:#b45309}
.operation-cell{white-space:nowrap}
.empty-cell{text-align:center;padding:30px 0;color:#9ca3af;font-size:14px}
.pagination-container{display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:10px;border-top:1px solid #eceff3}
.pagination-info{color:#6b7280;font-size:14px}
.pagination-controls{display:flex;align-items:center;gap:10px}
.pagination-btn{padding:6px 14px;border-radius:3px;cursor:pointer;font-weight:600;background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--zh-muted)}
.pagination-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
.pagination-btn:disabled{opacity:.5;cursor:not-allowed}
.page-number{font-weight:600;color:#1f2937}
.terminal-popup{position:fixed;z-index:1000;top:50%;left:50%;transform:translate(-50%,-50%);width:90%;max-width:420px;background:#fff;border-radius:3px;box-shadow:0 20px 45px rgba(15,23,42,.18);overflow:hidden}
.popup-header{padding:16px 20px;border-bottom:1px solid #eef2f7;background:#f8fafc;font-weight:600;color:#1f2937}
.popup-content{padding:20px}
.popup-footer{padding:16px 20px;border-top:1px solid #eef2f7;display:flex;justify-content:flex-end;gap:12px}
.zhiya-confirm p{margin:8px 0;font-size:14px;color:#374151}
.confirm-label{display:inline-block;width:90px;color:#6b7280}
.warning{color:#dc2626;font-weight:600}
.extend-input-group{display:flex;align-items:center;gap:10px;margin:14px 0}
.terminal-input{padding:8px 12px;border:1px solid #e5e7eb;border-radius:3px;font-size:14px;width:140px;white-space:nowrap}
.terminal-input:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 2px rgba(37,99,235,.15)}
.empty-text{border:1px dashed #e5e7eb;border-radius:3px;padding:40px 0;text-align:center;color:#94a3b8;font-size:15px}
.terminal-table-container::-webkit-scrollbar{height:6px}
.terminal-table-container::-webkit-scrollbar-thumb{background:#d1d5db;border-radius:3px}
.terminal-table-container::-webkit-scrollbar-track{background:transparent}

:root{--zh-dark-bg:#2f343c;--zh-dark-surface:#3a404a;--zh-dark-surface-2:#414957;--zh-dark-border-1:rgba(255,255,255,.10);--zh-dark-border-2:rgba(255,255,255,.08);--zh-dark-text:#e5e7eb;--zh-dark-text-strong:#ffffff;--zh-dark-muted:rgba(229,231,235,.65)}
html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--zh-dark-bg);color:var(--zh-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--zh-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--zh-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .section-divider,
html[data-theme='dark'] .section-divider{background:var(--zh-dark-border-2)}
html.iwk-theme-dark .terminal-title,
html[data-theme='dark'] .terminal-title{color:var(--zh-dark-text-strong);border-bottom:1px solid var(--zh-dark-border-1)}
html.iwk-theme-dark .zhiya-card,
html[data-theme='dark'] .zhiya-card{background:rgba(255,255,255,.04);border-color:var(--zh-dark-border-1)}
html.iwk-theme-dark .zhiya-card-header,
html[data-theme='dark'] .zhiya-card-header{background:rgba(255,255,255,.05);border-bottom:1px solid var(--zh-dark-border-2);color:var(--zh-dark-text-strong)}
html.iwk-theme-dark .zhiya-info,
html[data-theme='dark'] .zhiya-info{color:var(--zh-dark-text)}
html.iwk-theme-dark .info-value,
html[data-theme='dark'] .info-value{color:#93c5fd}
html.iwk-theme-dark .terminal-table-container,
html[data-theme='dark'] .terminal-table-container{background:rgba(255,255,255,.04);border-color:var(--zh-dark-border-1);box-shadow:0 4px 16px rgba(0,0,0,.18)}
html.iwk-theme-dark .terminal-table,
html[data-theme='dark'] .terminal-table{background:transparent}
html.iwk-theme-dark .terminal-table th,
html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--zh-dark-border-1);color:var(--zh-dark-text-strong)}
html.iwk-theme-dark .terminal-table td,
html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--zh-dark-border-2);color:var(--zh-dark-text)}
html.iwk-theme-dark .terminal-table tr:hover,
html[data-theme='dark'] .terminal-table tr:hover{background:rgba(255,255,255,.04)}
html.iwk-theme-dark .expired-row,
html[data-theme='dark'] .expired-row{background:rgba(239,68,68,.12)}
html.iwk-theme-dark .warning-row,
html[data-theme='dark'] .warning-row{background:rgba(245,158,11,.12)}
html.iwk-theme-dark .empty-cell,
html[data-theme='dark'] .empty-cell{color:var(--zh-dark-muted)}
html.iwk-theme-dark .pagination-container,
html[data-theme='dark'] .pagination-container{border-top:1px solid var(--zh-dark-border-2)}
html.iwk-theme-dark .pagination-info,
html[data-theme='dark'] .pagination-info{color:var(--zh-dark-muted)}
html.iwk-theme-dark .page-number,
html[data-theme='dark'] .page-number{color:var(--zh-dark-text-strong)}
html.iwk-theme-dark .terminal-popup,
html[data-theme='dark'] .terminal-popup{background:var(--zh-dark-surface);border:1px solid var(--zh-dark-border-1);box-shadow:0 20px 45px rgba(0,0,0,.35)}
html.iwk-theme-dark .popup-header,
html[data-theme='dark'] .popup-header{background:var(--zh-dark-surface-2);border-bottom:1px solid var(--zh-dark-border-1);color:var(--zh-dark-text-strong)}
html.iwk-theme-dark .popup-footer,
html[data-theme='dark'] .popup-footer{border-top:1px solid var(--zh-dark-border-1);background:var(--zh-dark-surface-2)}
html.iwk-theme-dark .zhiya-confirm p,
html[data-theme='dark'] .zhiya-confirm p{color:var(--zh-dark-text)}
html.iwk-theme-dark .confirm-label,
html[data-theme='dark'] .confirm-label{color:var(--zh-dark-muted)}
html.iwk-theme-dark .terminal-input,
html[data-theme='dark'] .terminal-input{background:#2b2f36;border-color:var(--zh-dark-border-1);color:var(--zh-dark-text)}
html.iwk-theme-dark .terminal-input:focus,
html[data-theme='dark'] .terminal-input:focus{border-color:rgba(37,99,235,.45);box-shadow:0 0 0 2px rgba(37,99,235,.18)}
html.iwk-theme-dark .empty-text,
html[data-theme='dark'] .empty-text{background:rgba(255,255,255,.04);border-color:var(--zh-dark-border-2);color:var(--zh-dark-muted)}
@media (max-width:1024px){
    .terminal-table{min-width:860px}
}
@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .terminal-content{padding:16px}
    .terminal-table-container{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .terminal-table{min-width:720px}
    .pagination-container{flex-direction:column;align-items:flex-start;gap:8px}
    .terminal-btn{width:100%;text-align:center}
    .operation-cell{white-space:normal}
    .zhiya-card{border-radius:3px}
}
</style>
<div class="app-content-body" id="app">
    <div class="help-card">
        <div class="real-content-wrapper">
            <div class="terminal-content">
                <h3 class="terminal-title">直属质押方案</h3>
                
                <div v-if="zhiyaList.length === 0" class="empty-text">
                    暂无可用的质押方案
                </div>
                
                <div class="zhiya-grid">
                    <div class="zhiya-card" v-for="item in zhiyaList" :key="item.id" :class="{'disabled': hasZhiya(item.id)}">
                        <div class="zhiya-card-header">{{item.type == 1 ? item.category_name : item.product_name}}</div>
                        <div class="zhiya-card-body">
                            <div class="zhiya-info">
                                <span class="info-label">质押类型</span>
                                <span class="info-value">{{item.type == 1 ? '按分类' : '按商品'}}</span>
                            </div>
                            <div class="zhiya-info">
                                <span class="info-label">质押金额</span>
                                <span class="info-value">{{item.amount}}元</span>
                            </div>
                            <div class="zhiya-info">
                                <span class="info-label">可享折扣</span>
                                <span class="info-value" v-if="item.discount_type == 1">{{(item.discount_rate * 10).toFixed(1)}}折</span>
                                <span class="info-value" v-else>扣除{{item.discount_rate}}元</span>
                            </div>
                            <div class="zhiya-info">
                                <span class="info-label">质押期限</span>
                                <span class="info-value">{{item.days}}天</span>
                            </div>
                            <div class="zhiya-action">
                                <button 
                                    class="terminal-btn" 
                                    @click="handleZhiya(item)"
                                    :disabled="hasZhiya(item.id)">
                                    {{hasZhiya(item.id) ? '已质押' : '立即质押'}}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-divider"></div>
            <div class="terminal-content">
                <h3 class="terminal-title">我的质押</h3>
                
                <div class="terminal-table-container" v-loading="loading">
                    <table class="terminal-table">
                        <thead>
                            <tr>
                                <th>分类名称</th>
                                <th>质押金额</th>
                                <th>折扣率</th>
                                <th>质押时间</th>
                                <th>到期时间</th>
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in myZhiya.data" :key="row.id" :class="{'expired-row': row.status === 0, 'warning-row': row.status === 2}">
                                <td>{{row.type == 1 ? row.category_name : row.product_name}}</td>
                                <td>{{row.amount}}元</td>
                                <td>
                                    <span v-if="row.discount_type == 1">{{(row.discount_rate * 10).toFixed(1)}}折</span>
                                    <span v-else>扣除{{row.discount_rate}}元</span>
                                </td>
                                <td>{{row.addtime}}</td>
                                <td>{{row.endtime}}</td>
                                <td>
                                    <span class="status-tag" :class="getStatusClass(row.status)">
                                        {{getStatusText(row)}}
                                    </span>
                                </td>
                                <td class="operation-cell">
                                    <button class="terminal-btn small-btn extend-btn" @click="handleExtendZhiya(row)">续期</button>
                                    <button class="terminal-btn small-btn cancel-btn" @click="handleCancelZhiya(row)">退押</button>
                                </td>
                            </tr>
                            <tr v-if="myZhiya.data.length === 0">
                                <td colspan="7" class="empty-cell">暂无质押记录</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-container" v-if="myZhiya.total > 0">
                    <div class="pagination-info">
                        共 {{myZhiya.total}} 条记录
                    </div>
                    <div class="pagination-controls">
                        <button class="pagination-btn" @click="currentPage > 1 && handleCurrentChange(currentPage - 1)" :disabled="currentPage <= 1">上一页</button>
                        <span class="page-number">{{currentPage}} / {{myZhiya.last_page || 1}}</span>
                        <button class="pagination-btn" @click="currentPage < (myZhiya.last_page || 1) && handleCurrentChange(currentPage + 1)" :disabled="currentPage >= (myZhiya.last_page || 1)">下一页</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="terminal-popup" v-if="dialogVisible">
        <div class="popup-header">
            <div class="window-controls popup-controls">
                <span class="control-dot dot-red"></span>
                <span class="control-dot dot-yellow"></span>
                <span class="control-dot dot-green"></span>
            </div>
            <div class="popup-title">确认质押</div>
        </div>
        <div class="popup-content">
            <div class="zhiya-confirm">
                <p><span class="confirm-label">质押类型：</span>{{currentZhiya.type == 1 ? '按分类' : '按商品'}}</p>
                <p><span class="confirm-label">关联名称：</span>{{currentZhiya.type == 1 ? currentZhiya.category_name : currentZhiya.product_name}}</p>
                <p><span class="confirm-label">质押金额：</span>{{currentZhiya.amount}}元</p>
                <p><span class="confirm-label">可享折扣：</span>
                    <span v-if="currentZhiya.discount_type == 1">{{(currentZhiya.discount_rate * 10).toFixed(1)}}折</span>
                    <span v-else>扣除{{currentZhiya.discount_rate}}元</span>
                </p>
                <p><span class="confirm-label">质押期限：</span>{{currentZhiya.days}}天</p>
                <p>质押无法提前取消，提前退押请联系站长</p>
                <p class="warning">确认质押后将从您的账户扣除相应金额</p>
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="dialogVisible = false">取消</button>
            <button class="terminal-btn confirm-btn" @click="confirmZhiya">确定</button>
        </div>
    </div>
    <div class="terminal-popup extend-popup" v-if="extendDialogVisible">
        <div class="popup-header">
            <div class="popup-title">续期质押</div>
        </div>
        <div class="popup-content">
            <div class="zhiya-confirm">
                <p><span class="confirm-label">关联名称：</span>{{currentZhiya.type == 1 ? currentZhiya.category_name : currentZhiya.product_name}}</p>
                <p><span class="confirm-label">当前到期时间：</span>{{currentZhiya.endtime}}</p>
                <div class="extend-input-group">
                    <span class="confirm-label">续期天数：</span>
                    <input 
                        type="number" 
                        v-model="extendDays" 
                        min="1" 
                        max="365" 
                        class="terminal-input"
                        placeholder="请输入续期天数">
                </div>
                <p class="warning">单位（天）续期将延长质押的到期时间</p>
                <p class="cost-info">
                    <span class="confirm-label">预计扣费：</span>
                    <strong>{{ extendCost > 0 ? extendCost : '0.00' }} 元</strong>
                    <small>（依据质押金额 ÷ 质押天数 × 续期天数）</small>
                </p>
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="extendDialogVisible = false">取消</button>
            <button class="terminal-btn confirm-btn" @click="confirmExtendZhiya">确定</button>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
<script>
new Vue({
    el: '#app',
    data() {
        return {
            zhiyaList: [],
            myZhiya: { data: [], total: 0, last_page: 1 },
            loading: false,
            currentPage: 1,
            pageSize: 10,
            dialogVisible: false,
            extendDialogVisible: false,
            currentZhiya: {},
            extendDays: 1,
            extendCost: 0,
            zhiyaMap: new Map()
        }
    },
    watch: {
        extendDays() {
            this.updateExtendCost();
        }
    },
    methods: {
        // 获取质押方案列表
        getZhiyaList() {
            this.$http.post("/apisub.php?act=zhiyalist", {
                need_page: 0,
                status: 1
            }).then(res => {
                if (res.data.code === 1) {
                    this.zhiyaList = res.data.data;
                    this.zhiyaList.forEach(item => {
                        this.zhiyaMap.set(item.id, item);
                    });
                }
            });
        },
        // 计算续期扣费
        calculateExtendCost(record, days) {
            if (!record || !record.amount || !record.days || days <= 0) {
                return 0;
            }
            const perDay = Number(record.amount) / Number(record.days);
            const total = perDay * Number(days);
            return total > 0 ? total.toFixed(2) : 0;
        },
        updateExtendCost() {
            this.extendCost = this.calculateExtendCost(this.currentZhiya, this.extendDays);
        },
        // 获取我的质押记录
        getMyZhiya() {
            this.loading = true;
            this.$http.post("/apisub.php?act=my_zhiya", {
                page: this.currentPage,
                limit: this.pageSize
            }).then(res => {
                if (res.data.code === 1) {
                    this.myZhiya = {
                        data: (res.data.data || []).map(item => ({
                            ...item,
                            status: parseInt(item.status)
                        })),
                        total: res.data.total || 0,
                        current_page: res.data.current_page || 1,
                        last_page: res.data.last_page || 1
                    };
                }
            }).finally(() => {
                this.loading = false;
            });
        },
        // 获取状态样式类名
        getStatusClass(status) {
            return `status-${status}`;
        },
        // 获取状态文本
        getStatusText(row) {
            return row.status === 0 ? '已到期' : row.status === 2 ? '待审核' : '生效中';
        },
        // 检查是否已质押某配置
        hasZhiya(config_id) {
            return this.myZhiya.data.some(item => item.config_id === config_id);
        },
        // 处理质押操作
        handleZhiya(item) {
            this.currentZhiya = item;
            this.dialogVisible = true;
        },
        // 确认质押
        confirmZhiya() {
            this.$http.post("/apisub.php?act=user_zhiya", {
                config_id: this.currentZhiya.id
            }).then(res => {
                if (res.data.code === 1) {
                    this.$message.success(res.data.msg);
                    this.dialogVisible = false;
                    this.getMyZhiya();
                } else {
                    this.$message.error(res.data.msg);
                }
            });
        },
        // 处理续期操作
        handleExtendZhiya(row) {
            this.currentZhiya = row;
            this.extendDays = 1;
            this.extendDialogVisible = true;
            this.updateExtendCost();
        },
        // 确认续期
        confirmExtendZhiya() {
            this.$http.post("/apisub.php?act=my_zhiya_addtime", {
                record_id: this.currentZhiya.id,
                date: this.extendDays
            }).then(res => {
                if (res.data.code === 1) {
                    this.$message.success(res.data.msg);
                    this.extendDialogVisible = false;
                    this.getMyZhiya();
                    this.extendCost = 0;
                } else {
                    this.$message.error(res.data.msg);
                }
            });
        },
        // 处理退押操作
        handleCancelZhiya(row) {
            if (confirm('确认取消质押？退还金额将返还至您的账户余额。')) {
                this.$http.post("/apisub.php?act=my_zhiya_del", {
                    record_id: row.id
                }).then(res => {
                    if (res.data.code === 1) {
                        this.$message.success(res.data.msg);
                        this.getMyZhiya();
                    } else {
                        this.$message.error(res.data.msg);
                    }
                });
            } else {
                this.$message.info('已取消操作');
            }
        },
        // 处理分页
        handleCurrentChange(val) {
            this.currentPage = val;
            this.getMyZhiya();
        }
    },
    mounted() {
        this.getZhiyaList();
        this.getMyZhiya();
    }
});
</script>