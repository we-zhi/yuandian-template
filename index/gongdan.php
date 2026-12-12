<?php
$title = '工单系统';
require_once('headiwk.php');
?>
<style>
 body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d}
 .app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
 .help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
 .real-content-wrapper{padding:24px}
 .control-bar{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:20px}
 .terminal-input,.terminal-select{padding:10px 16px;border:1px solid #e5e7eb;border-radius:3px;font-size:14px;background:#fff;transition:border .2s;white-space:nowrap}
 .terminal-input:focus,.terminal-select:focus{outline:none;border-color:#2563eb}
 :root{--gd-primary:#2563eb;--gd-success:#22c55e;--gd-danger:#ef4444;--gd-muted:#606266}
 .terminal-btn{padding:10px 18px;border-radius:3px;font-weight:600;cursor:pointer;transition:.2s;box-shadow:none;text-shadow:none;background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--gd-muted)}
 .terminal-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5);opacity:1;transform:none}
 .primary-btn{background:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--gd-primary)}
 .primary-btn:hover{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
 .confirm-btn{background:rgba(34,197,94,.12);border-color:rgba(34,197,94,.35);color:var(--gd-success)}
 .confirm-btn:hover{background:rgba(34,197,94,.18);border-color:rgba(34,197,94,.5)}
 .danger-btn{background:rgba(239,68,68,.12);border-color:rgba(239,68,68,.35);color:var(--gd-danger)}
 .danger-btn:hover{background:rgba(239,68,68,.18);border-color:rgba(239,68,68,.5)}
 .cancel-btn{background:rgba(96,98,102,.12);border-color:rgba(96,98,102,.35);color:var(--gd-muted)}
 .cancel-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
 .small-btn{padding:6px 12px;font-size:13px;box-shadow:none}
 .table-scroll-container{overflow-x:auto;border-radius:3px;border:1px solid #e5e7eb;background:#fff;box-shadow:0 4px 16px rgba(15,23,42,.05);scrollbar-width:none;-ms-overflow-style:none}
 .table-scroll-container::-webkit-scrollbar{display:none}
 .terminal-table{width:100%;border-collapse:collapse;min-width:960px}
 .terminal-table th{background:#f8fafc;padding:14px;font-size:13px;font-weight:600;color:#6b7280;text-align:left;border-bottom:1px solid #e5e7eb;white-space:nowrap}
 .terminal-table td{padding:14px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#1f2937;vertical-align:top;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.status-tag{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:3px;font-size:12px;font-weight:600}
.status-tag.pending{background:rgba(245,158,11,.15);color:#b45309}
.status-tag.replied{background:rgba(59,130,246,.15);color:#1d4ed8}
.status-tag.completed{background:rgba(34,197,94,.15);color:#15803d}
.status-tag.other{background:rgba(148,163,184,.2);color:#475569}
.pagination-container{display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:12px;border-top:1px solid #eceff3}
 .pagination-info{font-size:13px;color:#6b7280}
 .pagination-controls{display:flex;align-items:center;gap:8px}
 .pagination-btn{padding:6px 14px;border-radius:3px;font-weight:600;background:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--gd-muted)}
 .pagination-btn:hover{background:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
 .pagination-btn:disabled{opacity:.5;cursor:not-allowed}
 .page-number{font-weight:600;color:#1f2937}
 .modal-backdrop{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);z-index:90;opacity:0;pointer-events:none;transition:.2s}
 .modal-backdrop.active{opacity:1;pointer-events:auto}
 .terminal-popup{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);width:90%;max-width:420px;background:#fff;border-radius:3px;box-shadow:0 30px 60px rgba(15,23,42,.35);z-index:100;overflow:hidden}
 .popup-header-simple{padding:18px 22px;font-size:18px;font-weight:600;color:#111827;border-bottom:1px solid #eceff3;background:#f8fafc}
.popup-content{padding:20px;max-height:60vh;overflow:auto;scrollbar-width:none;-ms-overflow-style:none}
.popup-content::-webkit-scrollbar{display:none}
.popup-message{font-size:14px;color:#4b5563;line-height:1.7}
.terminal-textarea{width:100%;min-height:120px;border:1px solid #d1d5db;border-radius:3px;padding:12px 14px;font-size:14px;background:#f8fafc;resize:vertical;white-space:nowrap}
.popup-footer{padding:16px 20px;border-top:1px solid #eceff3;display:flex;justify-content:flex-end;gap:12px;background:#fff}
.null{padding:60px 0;text-align:center;color:#94a3b8;font-size:14px}
.operation-cell{display:flex;flex-wrap:nowrap;gap:8px}
.history-content{display:flex;flex-direction:column;gap:14px}
.history-card{padding:14px 16px;border:1px solid #e5e7eb;border-radius:3px;background:#f8fafc}
.history-card h4{margin:0 0 6px;font-size:14px;color:#111827}
.history-card p{margin:0;font-size:13px;color:#4b5563;line-height:1.7;white-space:pre-line}
.history-card.note{background:linear-gradient(135deg,#fff7ed,#fffbeb);border-color:#fed7aa;color:#9a3412}
 .append-guide{padding:14px 16px;border:1px solid #c7d2fe;border-radius:3px;background:#eef2ff;color:#3730a3;font-size:13px;line-height:1.8;margin-bottom:12px}
 
 :root{--gd-dark-bg:#2f343c;--gd-dark-surface:#3a404a;--gd-dark-surface-2:#414957;--gd-dark-border-1:rgba(255,255,255,.10);--gd-dark-border-2:rgba(255,255,255,.08);--gd-dark-text:#e5e7eb;--gd-dark-text-strong:#ffffff;--gd-dark-muted:rgba(229,231,235,.65)}
 html.iwk-theme-dark body,
 html.iwk-theme-dark html,
 html[data-theme='dark'] body,
 html[data-theme='dark'] html{background:var(--gd-dark-bg);color:var(--gd-dark-text)}
 html.iwk-theme-dark .app-content-body,
 html[data-theme='dark'] .app-content-body{background:var(--gd-dark-bg)}
 html.iwk-theme-dark .help-card,
 html[data-theme='dark'] .help-card{background:var(--gd-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
 html.iwk-theme-dark .terminal-input,
 html.iwk-theme-dark .terminal-select,
 html[data-theme='dark'] .terminal-input,
 html[data-theme='dark'] .terminal-select{background:#2b2f36;border-color:var(--gd-dark-border-1);color:var(--gd-dark-text)}
 html.iwk-theme-dark .terminal-input::placeholder,
 html[data-theme='dark'] .terminal-input::placeholder{color:var(--gd-dark-muted)}
 html.iwk-theme-dark .table-scroll-container,
 html[data-theme='dark'] .table-scroll-container{background:rgba(255,255,255,.04);border-color:var(--gd-dark-border-1);box-shadow:0 4px 16px rgba(0,0,0,.18)}
 html.iwk-theme-dark .terminal-table th,
 html[data-theme='dark'] .terminal-table th{background:rgba(255,255,255,.05);border-bottom:1px solid var(--gd-dark-border-1);color:var(--gd-dark-muted)}
 html.iwk-theme-dark .terminal-table td,
 html[data-theme='dark'] .terminal-table td{border-bottom:1px solid var(--gd-dark-border-2);color:var(--gd-dark-text)}
 html.iwk-theme-dark .pagination-container,
 html[data-theme='dark'] .pagination-container{border-top:1px solid var(--gd-dark-border-2)}
 html.iwk-theme-dark .pagination-info,
 html[data-theme='dark'] .pagination-info{color:var(--gd-dark-muted)}
 html.iwk-theme-dark .page-number,
 html[data-theme='dark'] .page-number{color:var(--gd-dark-text-strong)}
 html.iwk-theme-dark .terminal-popup,
 html[data-theme='dark'] .terminal-popup{background:var(--gd-dark-surface);border:1px solid var(--gd-dark-border-1);box-shadow:0 30px 60px rgba(0,0,0,.45)}
 html.iwk-theme-dark .popup-header-simple,
 html[data-theme='dark'] .popup-header-simple{background:var(--gd-dark-surface-2);border-bottom:1px solid var(--gd-dark-border-1);color:var(--gd-dark-text-strong)}
 html.iwk-theme-dark .popup-message,
 html[data-theme='dark'] .popup-message{color:var(--gd-dark-text)}
 html.iwk-theme-dark .popup-footer,
 html[data-theme='dark'] .popup-footer{background:var(--gd-dark-surface-2);border-top:1px solid var(--gd-dark-border-1)}
 html.iwk-theme-dark .terminal-textarea,
 html[data-theme='dark'] .terminal-textarea{background:#2b2f36;border-color:var(--gd-dark-border-1);color:var(--gd-dark-text)}
 html.iwk-theme-dark .history-card,
 html[data-theme='dark'] .history-card{background:rgba(255,255,255,.04);border-color:var(--gd-dark-border-1)}
 html.iwk-theme-dark .history-card h4,
 html[data-theme='dark'] .history-card h4{color:var(--gd-dark-text-strong)}
 html.iwk-theme-dark .history-card p,
 html[data-theme='dark'] .history-card p{color:var(--gd-dark-text)}
 html.iwk-theme-dark .history-card.note,
 html[data-theme='dark'] .history-card.note{background:rgba(245,158,11,.10);border-color:rgba(245,158,11,.25);color:#fbbf24}
 html.iwk-theme-dark .append-guide,
 html[data-theme='dark'] .append-guide{background:rgba(37,99,235,.10);border-color:rgba(37,99,235,.25);color:#a5b4fc}
 html.iwk-theme-dark .cancel-btn,
 html[data-theme='dark'] .cancel-btn{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.18);color:#ffffff}
 html.iwk-theme-dark .cancel-btn:hover,
 html[data-theme='dark'] .cancel-btn:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.28)}
 html.iwk-theme-dark .status-tag,
 html[data-theme='dark'] .status-tag{color:#ffffff}
 html.iwk-theme-dark .status-tag.pending,
 html[data-theme='dark'] .status-tag.pending{background:rgba(245,158,11,.35)}
 html.iwk-theme-dark .status-tag.replied,
 html[data-theme='dark'] .status-tag.replied{background:rgba(59,130,246,.35)}
 html.iwk-theme-dark .status-tag.completed,
 html[data-theme='dark'] .status-tag.completed{background:rgba(34,197,94,.35)}
 html.iwk-theme-dark .status-tag.other,
 html[data-theme='dark'] .status-tag.other{background:rgba(148,163,184,.32)}
@media (max-width:768px){
    .real-content-wrapper{padding:16px}
    .control-bar{flex-direction:column}
    .terminal-btn,.terminal-select,.terminal-input{width:100%}
    .terminal-table{min-width:100%}
    .terminal-popup{width:94%}
}
</style>
<div class="app-content-body">
    <div class="modal-backdrop" :class="{ 'active': addTicketFormVisible || historyDialogVisible || replyDialogVisible || confirmDialogVisible || appendQuestionVisible }"></div>
    
    <div class="help-card">
        <div class="real-content-wrapper">
            <div class="control-bar">
                <button class="terminal-btn primary-btn" @click="showAddTicketForm">新增工单</button>
                <select v-model="statusFilter" class="terminal-select">
                    <option value="">选择处理状态</option>
                    <option value="待回复">待回复</option>
                    <option value="已回复">已回复</option>
                    <option value="已完成">已完成</option>
                </select>
                <input type="text" v-model="searchQuery" class="terminal-input" placeholder="可搜索订单ID/账号/密码/商品名">
                <button class="terminal-btn confirm-btn" @click="get">搜索</button>
            </div>
            
            <div v-if="order.length === 0" class="null">
                暂无工单内容
            </div>
            <div class="table-scroll-container" v-else>
                <div class="terminal-table-container">
                    <table class="terminal-table">
                        <thead>
                            <tr>
                                <?php if ($userrow['uid'] == 1) { ?>
                                    <th>提交者</th>
                                <?php } ?>
                                <th>工单状态</th>
                                <th>订单ID</th>
                                <th>商品信息</th>
                                <th>问题内容</th>
                                <th>提交时间</th>
                                <?php if ($userrow['uid'] == 1) { ?>
                                    <th>操作</th>
                                <?php } ?>
                                <th>历史对话</th>
                                <th>追加提问</th>
                                <th>删除</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in order" :key="row.gid">
                                <?php if ($userrow['uid'] == 1) { ?>
                                    <td>{{ row.uid }}</td>
                                <?php } ?>
                                <td>
                                    <span class="status-tag" 
                                          :class="row.state == '待处理' ? 'pending' : 
                                                  row.state == '已完成' ? 'completed' : 
                                                  row.state == '已回复' ? 'replied' : 'other'">
                                        {{ row.state }}
                                    </span>
                                </td>
                                <td>{{ row.region }}</td>
                                <td class="short-text">
                                    {{ row.title }}
                                </td>
                                <td class="short-text">
                                    {{ row.content }}
                                </td>
                                <td>{{ row.addtime }}</td>
                                <?php if ($userrow['uid'] == 1) { ?>
                                    <td class="operation-cell">
                                        <button class="terminal-btn small-btn primary-btn" @click="handleReply(row.gid)">回复</button>
                                        <button class="terminal-btn small-btn confirm-btn" @click="handleComplete(row.gid)">完成</button>
                                    </td>
                                <?php } ?>
                                <td>
                                    <button class="terminal-btn small-btn primary-btn" @click="showHistoryDialog(row)">查看</button>
                                </td>
                                <td>
                                    <button class="terminal-btn small-btn confirm-btn" @click="showAppendQuestionDialog(row.gid)">追加</button>
                                </td>
                                <td>
                                    <button class="terminal-btn small-btn danger-btn" @click="showDeleteConfirmDialog(row.gid)">删除</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="pagination-container" v-if="total > 0">
                <div class="pagination-info">
                    共 {{ total }} 条记录
                </div>
                <div class="pagination-controls">
                    <button class="pagination-btn" @click="currentPage > 1 && handleCurrentChange(currentPage - 1)" :disabled="currentPage <= 1">上一页</button>
                    <span class="page-number">{{ currentPage }} / {{ Math.ceil(total / pageSize) }}</span>
                    <button class="pagination-btn" @click="currentPage < Math.ceil(total / pageSize) && handleCurrentChange(currentPage + 1)" :disabled="currentPage >= Math.ceil(total / pageSize)">下一页</button>
                </div>
            </div>
    <div class="terminal-popup" v-if="addTicketFormVisible">
        <div class="popup-header-simple">
            新增工单
        </div>
        <div class="popup-content">
            <div>
                <p style="margin-bottom: 10px;">请输入你遇到的“其它”问题（非已有订单的问题）</p>
                <textarea 
                    v-model="newTicketForm.content" 
                    class="terminal-textarea"
                    placeholder="请详细描述你的问题..."></textarea>
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="addTicketFormVisible = false">取消</button>
            <button class="terminal-btn confirm-btn" @click="submitNewTicket">确定</button>
        </div>
    </div>
    <div class="terminal-popup" v-if="historyDialogVisible">
        <div class="popup-header-simple">
            历史对话
        </div>
        <div class="popup-content">
            <div class="history-content">
                <div class="note-section">
                    胡乱反馈/无效问题扣服务费1.5/单
                </div>
                
                <div class="history-section" v-if="selectedTicket.title">
                    <h4>商品信息</h4>
                    <p>{{ selectedTicket.title }}</p>
                </div>
                
                <div class="history-section" v-if="selectedTicket.content">
                    <h4>问题描述</h4>
                    <p>{{ selectedTicket.content }}</p>
                </div>
                
                <div class="history-section" v-if="selectedTicket.answer">
                    <h4>管理员回复</h4>
                    <p>{{ selectedTicket.answer }}</p>
                </div>
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="historyDialogVisible = false">关闭</button>
        </div>
    </div>
    <div class="terminal-popup" v-if="replyDialogVisible">
        <div class="popup-header-simple">
            {{ replyType === 'reply' ? '回复工单' : '完成工单' }}
        </div>
        <div class="popup-content">
            <div>
                <p style="margin-bottom: 10px;">{{ replyType === 'reply' ? '请输入回复内容' : '请输入完成信息' }}</p>
                <textarea 
                    v-model="replyContent" 
                    class="terminal-textarea"
                    placeholder="请输入内容..."></textarea>
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="replyDialogVisible = false">取消</button>
            <button class="terminal-btn confirm-btn" @click="submitReply">确定</button>
        </div>
    </div>
    <div class="terminal-popup" v-if="appendQuestionVisible">
        <div class="popup-header-simple">
            追加提问
        </div>
        <div class="popup-content">
            <div class="popup-message">
                提交二次提问后<br>
                工单处理状态会更新为待回复<br>
                管理员会立即接收您的信息并尽快为您解答
            </div>
            <textarea 
                v-model="appendQuestionContent" 
                class="terminal-textarea"
                placeholder="请仔细描述您遇到的问题，我们会尽快为您处理..."></textarea>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="appendQuestionVisible = false">取消</button>
            <button class="terminal-btn confirm-btn" @click="submitAppendQuestion">确定</button>
        </div>
    </div>
    <div class="terminal-popup" v-if="confirmDialogVisible">
        <div class="popup-header-simple">
            确认删除
        </div>
        <div class="popup-content">
            <div class="popup-message">
                确定要删除这个工单吗？<br>
                此操作不可撤销，请谨慎操作。
            </div>
        </div>
        <div class="popup-footer">
            <button class="terminal-btn cancel-btn" @click="confirmDialogVisible = false">取消</button>
            <button class="terminal-btn danger-btn" @click="confirmDelete">确定删除</button>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script>
    Vue.filter('truncate', function(value, length) {
        if (!value) return '';
        length = length || 20;
        if (value.length <= length) {
            return value;
        }
        return value.substring(0, length) + '...';
    });

    var vm = new Vue({
        el: ".app-content-body",
        data: {
            row: null,
            show: false,
            ddsize: 'small',
            order: [],
            list: {
                region: '',
                title: '',
                content: '',
                answer: ''
            },
            form: {
                title: '',
                content: '',
                region: '',
            },
            rules: {
                region: [{
                    required: true,
                    message: '必填！',
                    trigger: 'blur'
                }],
                title: [{
                    required: true,
                    message: '必填！',
                    trigger: 'blur'
                }],
                content: [{
                    required: true,
                    message: '必填！',
                    trigger: 'blur'
                }]
            },
            searchQuery: '',
            statusFilter: '',
            isSearch: false,
            addTicketFormVisible: false,
            newTicketForm: {
                content: ''
            },
            pushToken: '',
            historyDialogVisible: false,
            selectedTicket: {},
            replyDialogVisible: false,
            replyContent: '',
            replyType: 'reply', // 'reply' 或 'complete'
            currentReplyGid: '',
            // 新增弹窗状态变量
            confirmDialogVisible: false, // 删除确认弹窗
            currentDeleteGid: '',
            appendQuestionVisible: false, // 追加提问弹窗
            appendQuestionContent: '',
            currentAppendGid: '',
            loading: true,
            currentPage: 1,
            pageSize: 10,
            total: 0,
        },
        methods: {
            showHistoryDialog(row) {
                this.selectedTicket = row;
                this.historyDialogVisible = true;
            },
            showAddTicketForm() {
                this.addTicketFormVisible = true;
            },
            submitNewTicket() {
                var content = this.newTicketForm.content;
                if (!content.trim()) {
                    layer.msg('请输入问题内容', {icon: 2});
                    return;
                }
                
                var load = layer.load(2);
                this.$http.get("/mqgd.php?act=addTicket&content=" + encodeURIComponent(content)).then(function(response) {
                    layer.close(load);
                    if (response.data.code == 1) {
                        this.addTicketFormVisible = false;
                        this.get();
                        layer.msg('工单新增成功', {icon: 1});
                        this.newTicketForm.content = '';
                    } else {
                        layer.msg('工单新增失败: ' + (response.data.msg || '未知错误'), {icon: 2});
                    }
                }).catch(function(error) {
                    layer.close(load);
                    console.error(error);
                    layer.msg('工单新增失败', {icon: 2});
                });
            },
            getPushToken() {
                this.$http.get("/mqgd.php?act=getPushToken").then(function(response) {
                    if (response.data.code == 1) {
                        this.pushToken = response.data.token;
                        if (!this.pushToken) {
                            layer.confirm('系统检测到您未绑定推送token！<br>为了您正常使用本功能，请先进行绑定！<br>敬请放心，我们不会向您推送任何敏感内容。', {
                                icon: 3,
                                title: '推送Token提示'
                            }, function(index) {
                                layer.close(index);
                                layer.msg('请前往推送设置中绑定', {icon: 1});
                            });
                        }
                    } else {
                        layer.msg('获取推送Token失败', {icon: 2});
                    }
                }).catch(function(error) {
                    console.error(error);
                    layer.msg('获取推送Token失败', {icon: 2});
                });
            },
            handleReply(gid) {
                this.currentReplyGid = gid;
                this.replyType = 'reply';
                this.replyContent = '';
                this.replyDialogVisible = true;
            },
            handleComplete(gid) {
                this.currentReplyGid = gid;
                this.replyType = 'complete';
                this.replyContent = '';
                this.replyDialogVisible = true;
            },
            submitReply() {
                if (!this.replyContent.trim()) {
                    layer.msg('内容不能为空', {icon: 2});
                    return;
                }
                
                var action = this.replyType === 'reply' ? 'answer' : 'bohui';
                var load = layer.load(2);
                
                $.post("/mqgd.php?act=" + action, {
                    gid: this.currentReplyGid,
                    answer: this.replyContent
                }, function(data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.replyDialogVisible = false;
                        layer.msg(data.msg, {icon: 1});
                        vm.get();
                    } else {
                        layer.msg(data.msg, {icon: 2});
                    }
                });
            },
            // 追加提问相关方法
            showAppendQuestionDialog(gid) {
                this.currentAppendGid = gid;
                this.appendQuestionContent = '';
                this.appendQuestionVisible = true;
            },
            submitAppendQuestion() {
                if (!this.appendQuestionContent.trim()) {
                    layer.msg('提问内容不能为空', {icon: 2});
                    return;
                }
                
                var load = layer.load(2);
                $.post("/mqgd.php?act=toanswer", {
                    gid: this.currentAppendGid,
                    toanswer: this.appendQuestionContent
                }, function(data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.appendQuestionVisible = false;
                        layer.msg(data.msg, {icon: 1});
                        setTimeout(function() {
                            vm.get();
                        }, 2000);
                    } else {
                        layer.msg(data.msg, {icon: 2});
                    }
                });
            },
            // 删除相关方法
            showDeleteConfirmDialog(gid) {
                this.currentDeleteGid = gid;
                this.confirmDialogVisible = true;
            },
            confirmDelete() {
                var load = layer.load(2);
                $.post("/mqgd.php?act=shan", {
                    gid: this.currentDeleteGid
                }, function(data) {
                    layer.close(load);
                    if (data.code == 1) {
                        vm.confirmDialogVisible = false;
                        layer.msg(data.msg, {icon: 1});
                        setTimeout(function() {
                            vm.get();
                        }, 500);
                    } else {
                        layer.msg(data.msg, {icon: 2});
                    }
                });
            },
            handleSizeChange(val) {
                this.pageSize = val;
                this.get();
            },
            handleCurrentChange(val) {
                this.currentPage = val;
                this.get();
            },
            get: function() {
                var load = layer.load(2);
                var data = {
                    searchQuery: this.searchQuery,
                    statusFilter: this.statusFilter,
                    page: this.currentPage,
                    limit: this.pageSize
                };
                this.$http.post("/mqgd.php?act=gdlist", data, {
                    emulateJSON: true
                }).then(function(data) {
                    layer.close(load);
                    if (data.data.code == 1) {
                        this.row = data.body;
                        this.order = data.body.data || [];
                        this.total = parseInt(data.body.total || 0);
                        this.isSearch = false;
                    } else {
                        layer.msg(data.data.msg, {icon: 2});
                    }
                });
            }
        },
        mounted() {
            this.get();
            this.getPushToken();
        }
    });
</script>
