<?php
$mod = 'blank';
$title='邮件群发管理';
require_once('headiwk.php');
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.filters-card{background:transparent;border:0;padding:0;margin-bottom:16px}
.filters-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}
.filter-item label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.filter-item button{width:100%;border:1px solid #dcdfe6;border-radius:3px;padding:10px 12px;font-size:13px;font-weight:600;color:#1f2d3d;background:#fff}
.filter-actions{display:flex;gap:12px;flex-wrap:nowrap}
.filter-actions .btn{flex:1 1 0;min-width:0}
.filters-card .btn-success,
.filters-card .btn-success:focus{background:#22c55e;border-color:#1faa5a;color:#fff;box-shadow:none}
.filters-card .btn-success:hover{background:#16a34a;border-color:#148a3f;color:#fff}
.user-list-container{border:1px solid #e5e7eb;border-radius:3px;background:#fff;max-height:480px;overflow-y:auto;margin-top:16px;padding:0;scrollbar-width:none;-ms-overflow-style:none}
.user-list-container::-webkit-scrollbar{display:none}
.user-item{display:flex;align-items:center;padding:12px 16px;border-bottom:1px solid #f1f2f6;cursor:pointer;gap:12px;flex-wrap:nowrap}
.user-item:last-child{border-bottom:none}
.user-checkbox{margin-right:16px}
.user-checkbox input[type="checkbox"]{width:16px;height:16px}
.user-info{display:flex;justify-content:space-between;align-items:center;width:100%;gap:12px;flex-wrap:nowrap;white-space:nowrap}
.user-details{display:flex;flex-direction:row;align-items:center;gap:12px;white-space:nowrap}
.user-name{font-weight:600;color:#1f2937;margin-bottom:0;white-space:nowrap}
.user-email{color:#6b7280;font-size:13px;white-space:nowrap}
.user-uuid{color:#9ca3af;font-size:12px;white-space:nowrap}
.user-id{color:#374151;font-size:13px;font-family:monospace;white-space:nowrap}
.selected-count{font-size:14px;color:#2563eb;font-weight:600;margin-top:12px}
#pagination{display:flex;justify-content:center;align-items:center;gap:12px;margin-top:16px;flex-wrap:nowrap;white-space:nowrap}
#pagination .btn{min-width:60px;padding:8px 12px;font-size:14px}
#pagination .pagination-info{flex:0 1 auto;font-weight:600;color:#374151}
.progress-container{margin-top:24px}
.progress-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.progress-bar{width:100%;height:20px;background:#e5e7eb;border-radius:3px;overflow:hidden}
.progress-fill{height:100%;background:linear-gradient(90deg,#2563eb,#10b981);width:0%;transition:width .3s ease}
.send-log{margin-top:16px;border:1px solid #e5e7eb;border-radius:3px;padding:16px;background:#f9fafb;max-height:320px;overflow-y:auto}
.log-title{margin:0 0 12px;font-size:14px;font-weight:600;color:#1f2d3d}
.log-item{padding:8px 0;border-bottom:1px solid #eceff3;font-size:13px}
.log-item:last-child{border-bottom:none}
.log-success{color:#10b981}
.log-error{color:#ef4444}
.log-info{color:#2563eb}
.skeleton-container{position:absolute;top:0;left:0;right:0;background:#fff;border-radius:3px;box-shadow:0 2px 12px rgba(0,0,0,.08);padding:20px;z-index:10}
.skeleton-container.hidden{opacity:0;visibility:hidden;transition:opacity .3s ease,visibility .3s ease}
.skeleton-item{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:skeleton-loading 1.5s ease-in-out infinite;border-radius:3px;margin-bottom:12px;height:50px}
.skeleton-header{height:60px;width:100%}
.skeleton-user-item{height:70px;width:100%}
.terminal-btn{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:3px;padding:8px 18px;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s ease}
.terminal-btn.secondary-btn{background:#f3f4f6;color:#1f2937}
.terminal-btn.secondary-btn:hover{background:#e5e7eb}
.terminal-btn.test-btn{background:#fff;border:1px solid #d1d5db;color:#2563eb}
.terminal-btn.test-btn:hover{background:#f3f8ff;border-color:#2563eb}
.terminal-btn.confirm-btn{background:#2563eb;color:#fff;box-shadow:0 6px 14px rgba(37,99,235,.25)}
.terminal-btn.confirm-btn:hover{background:#1d4ed8}
.terminal-btn:disabled{opacity:.5;cursor:not-allowed;box-shadow:none}
.layui-layer-content,
.el-dialog__body{scrollbar-width:auto;-ms-overflow-style:auto}
.layui-layer-content::-webkit-scrollbar,
.el-dialog__body::-webkit-scrollbar{width:6px;height:6px;display:block}
.layui-layer-content::-webkit-scrollbar-track,
.el-dialog__body::-webkit-scrollbar-track{background:rgba(148,163,184,.2);border-radius:3px}
.layui-layer-content::-webkit-scrollbar-thumb,
.el-dialog__body::-webkit-scrollbar-thumb{background:rgba(100,116,139,.6);border-radius:3px}
@keyframes skeleton-loading{0%{background-position:200% 0}100%{background-position:-200% 0}}
@media(max-width:768px){
    .real-content-wrapper{padding:18px}
    .filters-grid{grid-template-columns:repeat(auto-fit,minmax(180px,1fr))}
    .filter-actions{gap:8px}
    .filter-actions .btn{font-size:12px;padding:8px 10px}
    .selected-count{text-align:left;margin-top:16px}
    .user-item{flex-direction:column;align-items:flex-start}
    .user-info{flex-direction:column;align-items:flex-start;width:100%}
    #pagination{gap:6px;font-size:12px}
    #pagination .btn{min-width:40px;font-size:12px;padding:6px 8px}
    #pagination .pagination-info{font-size:12px}
}
@media(max-width:480px){
    .filters-grid{grid-template-columns:1fr}
    .filter-item button{font-size:14px}
    .filter-item label{font-size:12px}
    .user-name{font-size:15px}
    .user-email,.user-id{font-size:12px}
    .send-log{padding:12px}
}
</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="email-bulk-app">

            <div class="filters-card">
                <div class="filters-grid">
                    <div class="filter-item">
                        <label>批量操作</label>
                        <div class="filter-actions">
                            <button class="btn btn-success" style="color:#fff" onclick="selectAllUsers()">全选用户</button>
                            <button class="btn btn-default" onclick="clearSelection()">清空选择</button>
                            <button class="btn btn-success" style="color:#fff" id="sendEmailBtn" onclick="openEmailContentDialog()">发送邮件</button>
                        </div>
                    </div>
                </div>
                <div class="selected-count" id="selectedCount">已选择 0 个用户</div>
            </div>

            <div class="user-list-container">
                <div id="userList" style="max-height:480px;overflow-y:auto;scrollbar-width:none;-ms-overflow-style:none;">
                    <div style="text-align: center; padding: 40px; color: #9ca3af;">
                        正在加载用户列表...
                    </div>
                </div>
            </div>

            <div id="pagination" style="display:none;text-align:center;padding:16px;">
                <button class="btn btn-default" id="prevPageBtn" onclick="changePage(-1)" aria-label="上一页">&lsaquo;</button>
                <span id="pageInfo" class="pagination-info">第 1 页 / 共 1 页</span>
                <button class="btn btn-default" id="nextPageBtn" onclick="changePage(1)" aria-label="下一页">&rsaquo;</button>
            </div>

            <div class="progress-container" id="progressContainer" style="display:none;">
                <div class="progress-header">
                    <h3 style="margin:0;font-size:16px;font-weight:600;color:#1f2d3d;">发送进度</h3>
                    <span id="progressText" style="font-weight:600;color:#2563eb;">0%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="send-log" id="sendLog">
                    <h5 class="log-title">发送日志</h5>
                    <div id="logContent"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>

<script>
let allUsers = [];
let selectedUsers = new Set();
let currentPage = 1;
let pageSize = 20; // 每页显示20个用户
let filteredUsers = []; // 当前筛选后的用户列表

function hideSkeleton() {
    var skeleton = document.getElementById('skeleton');
    var app = document.getElementById('email-bulk-app');
    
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

// 页面加载完成后获取用户列表
document.addEventListener('DOMContentLoaded', function() {
    loadUserList();
});

// 加载用户列表
function loadUserList() {
    // 先尝试获取真实用户数据
    fetch('../apisub.php?act=simple_user_list')
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status + ': ' + response.statusText);
            }
            
            return response.text();
        })
        .then(text => {
            try {
                const data = JSON.parse(text);
                
                if (data.code === 1 && data.data && data.data.length > 0) {
                    allUsers = data.data;
                    filteredUsers = allUsers;
                    currentPage = 1;
                    renderUserList();
                    hideSkeleton();
                } else {
                    return fetch('../apisub.php?act=get_user_list_for_email');
                }
            } catch (e) {
                throw new Error('JSON解析失败: ' + e.message + '\n原始响应: ' + text);
            }
        })
        .then(response => {
            if (response) {
                return response.text();
            }
        })
        .then(text => {
            if (text) {
                try {
                    const data = JSON.parse(text);
                    if (data && data.code === 1) {
                        allUsers = data.data;
                        filteredUsers = allUsers;
                        currentPage = 1;
                        renderUserList();
                        hideSkeleton();
                    } else {
                        document.getElementById('userList').innerHTML = 
                            '<div style="text-align: center; padding: 20px; color: #dc3545;">加载用户列表失败：' + (data ? data.msg : '未知错误') + '</div>';
                        hideSkeleton();
                    }
                } catch (e) {
                    throw new Error('备用接口JSON解析失败: ' + e.message + '\n原始响应: ' + text);
                }
            }
        })
        .catch(error => {
            document.getElementById('userList').innerHTML = 
                '<div style="text-align: center; padding: 20px; color: #dc3545;">加载用户列表失败，请刷新页面重试<br>错误信息: ' + error.message + '</div>';
            hideSkeleton();
        });
}

// 渲染用户列表（带分页）
function renderUserList() {
    const userListContainer = document.getElementById('userList');
    const paginationDiv = document.getElementById('pagination');
    
    if (allUsers.length === 0) {
        userListContainer.innerHTML = '<div style="text-align: center; padding: 40px; color: #9ca3af;">暂无用户数据</div>';
        paginationDiv.style.display = 'none';
        return;
    }

    filteredUsers = allUsers;

    // 计算分页
    const totalPages = Math.ceil(filteredUsers.length / pageSize);
    
    // 如果当前页超过总页数，重置到第一页
    if (currentPage > totalPages && totalPages > 0) {
        currentPage = 1;
    }
    const startIndex = (currentPage - 1) * pageSize;
    const endIndex = Math.min(startIndex + pageSize, filteredUsers.length);
    const currentPageUsers = filteredUsers.slice(startIndex, endIndex);

    // 渲染当前页用户
    let html = '';
    currentPageUsers.forEach(user => {
        const isSelected = selectedUsers.has(user.uid);
        html += `
            <div class="user-item" onclick="toggleUser(${user.uid})">
                <div class="user-checkbox">
                    <input type="checkbox" id="user_${user.uid}" ${isSelected ? 'checked' : ''} onchange="toggleUser(${user.uid})">
                    <label for="user_${user.uid}"></label>
                </div>
                <div class="user-info">
                    <div class="user-details">
                        <div class="user-name">${user.name || '未设置'}</div>
                        <div class="user-email">${user.user}</div>
                        <div class="user-uuid">UUID: ${user.uuid || ''}</div>
                    </div>
                    <div class="user-id">
                        UID: ${user.uid}
                    </div>
                </div>
            </div>
        `;
    });
    
    userListContainer.innerHTML = html;
    updateSelectedCount();
    
    // 更新分页控件
    if (totalPages > 1) {
        paginationDiv.style.display = 'block';
        document.getElementById('pageInfo').textContent = `第 ${currentPage} 页 / 共 ${totalPages} 页（共 ${filteredUsers.length} 个用户）`;
        document.getElementById('prevPageBtn').disabled = currentPage === 1;
        document.getElementById('nextPageBtn').disabled = currentPage === totalPages;
    } else {
        paginationDiv.style.display = 'none';
    }
}

// 切换页面
function changePage(direction) {
    const totalPages = Math.ceil(filteredUsers.length / pageSize);
    const newPage = currentPage + direction;
    if (newPage >= 1 && newPage <= totalPages) {
        currentPage = newPage;
        renderUserList();
        // 滚动到用户列表顶部
        document.getElementById('userList').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// 切换用户选择状态
function toggleUser(uid) {
    if (selectedUsers.has(uid)) {
        selectedUsers.delete(uid);
    } else {
        selectedUsers.add(uid);
    }
    renderUserList();
}

// 全选用户
function selectAllUsers() {
    // 全选当前筛选后的所有用户（不仅仅是当前页）
    filteredUsers.forEach(user => {
        selectedUsers.add(user.uid);
    });
    renderUserList();
}

// 清空选择
function clearSelection() {
    selectedUsers.clear();
    renderUserList();
}

// 更新选择计数
function updateSelectedCount() {
    const count = selectedUsers.size;
    document.getElementById('selectedCount').textContent = `已选择 ${count} 个用户`;
}

// 打开邮件内容设置弹窗
function openEmailContentDialog() {
    if (selectedUsers.size === 0) {
        layer.msg('请至少选择一个用户', {icon: 2});
        return;
    }

    const dialogContent = `
        <div style="padding: 20px;">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; color: #666; font-weight: 500;">邮件类型</label>
                <select id="emailType" style="width: 100%; padding: 8px 12px; border: 1px solid #e0e0e0; border-radius: 3px; font-size: 14px; background-color: #fff; box-sizing: border-box;">
                    <option value="notification">系统通知</option>
                    <option value="announcement">公告通知</option>
                    <option value="promotion">活动推广</option>
                    <option value="maintenance">维护通知</option>
                    <option value="other">其他</option>
                </select>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; color: #666; font-weight: 500;">邮件主题</label>
                <input type="text" id="emailSubject" placeholder="请输入邮件主题" style="width: 100%; padding: 8px 12px; border: 1px solid #e0e0e0; border-radius: 3px; font-size: 14px; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; color: #666; font-weight: 500;">邮件内容（支持HTML格式）</label>
                <textarea id="emailContent" placeholder="请输入邮件内容，支持HTML格式，如：&lt;h1&gt;标题&lt;/h1&gt;&lt;p&gt;段落内容&lt;/p&gt;&lt;a href='#'&gt;链接&lt;/a&gt;" style="width: 100%; padding: 8px 12px; border: 1px solid #e0e0e0; border-radius: 3px; font-size: 14px; min-height: 150px; resize: vertical; box-sizing: border-box; font-family: inherit;"></textarea>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button class="terminal-btn secondary-btn" onclick="layer.closeAll()" style="margin-right: 10px;">取消</button>
                <button class="terminal-btn test-btn" onclick="previewEmailFromDialog()" style="margin-right: 10px;">预览</button>
                <button class="terminal-btn confirm-btn" onclick="sendBulkEmailFromDialog()">发送邮件</button>
            </div>
        </div>
    `;

    layer.open({
        type: 1,
        title: '编辑邮件内容',
        area: ['600px', 'auto'],
        content: dialogContent,
        maxmin: false,
        resize: true,
        scrollbar: false
    });
}

// 从弹窗中发送群发邮件
function sendBulkEmailFromDialog() {
    const subject = document.getElementById('emailSubject').value.trim();
    const content = document.getElementById('emailContent').value.trim();
    const type = document.getElementById('emailType').value;

    if (!subject || !content) {
        layer.msg('请填写邮件主题和内容', {icon: 2});
        return;
    }

    if (selectedUsers.size === 0) {
        layer.msg('请至少选择一个用户', {icon: 2});
        return;
    }

    // 关闭弹窗
    layer.closeAll();
    
    // 直接发送群发邮件
    confirmAndSend(subject, content, type);
}

// 从弹窗中预览邮件
function previewEmailFromDialog() {
    const subject = document.getElementById('emailSubject').value.trim();
    const content = document.getElementById('emailContent').value.trim();
    const type = document.getElementById('emailType').value;
    
    if (!subject || !content) {
        layer.msg('请填写邮件主题和内容', {icon: 2});
        return;
    }
    
    previewEmail(subject, content, type);
}

// 发送测试邮件
function sendTestEmail(subject, content, type) {
    layer.msg('正在发送测试邮件...', {icon: 16, time: 0});
    
    const formData = new FormData();
    formData.append('action', 'send_test_email');
    formData.append('subject', subject);
    formData.append('content', content);
    formData.append('type', type);

    fetch('../apisub.php?act=send_test_email', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status + ': ' + response.statusText);
        }
        return response.text();
    })
    .then(text => {
        try {
            const data = JSON.parse(text);
            
            layer.closeAll();
            if (data.code === 1) {
                layer.confirm('测试邮件发送成功！是否继续发送群发邮件？', {
                    icon: 1,
                    title: '确认发送'
                }, function(index) {
                    layer.close(index);
                    confirmAndSend(subject, content, type);
                });
            } else {
                layer.msg('测试邮件发送失败：' + data.msg, {icon: 2});
            }
        } catch (e) {
            layer.closeAll();
            layer.msg('测试邮件发送失败：JSON解析错误 - ' + e.message, {icon: 2});
        }
    })
    .catch(error => {
        layer.closeAll();
        layer.msg('测试邮件发送失败：' + error.message, {icon: 2});
    });
}

// 确认并发送群发邮件
function confirmAndSend(subject, content, type) {
    const userCount = selectedUsers.size;
    layer.confirm(`确定要向 ${userCount} 个用户发送邮件吗？`, {
        icon: 3,
        title: '确认群发'
    }, function(index) {
        layer.close(index);
        executeBulkSend(subject, content, type);
    });
}

// 执行群发邮件
function executeBulkSend(subject, content, type) {
    const selectedUserIds = Array.from(selectedUsers);
    
    // 显示进度容器
    document.getElementById('progressContainer').style.display = 'block';
    // 日志已经包含在进度容器中，不需要单独显示
    
    const progressFill = document.getElementById('progressFill');
    
    let completed = 0;
    let successCount = 0;
    let errorCount = 0;
    
    // 清空日志
    const logContent = document.getElementById('logContent');
    logContent.innerHTML = '';
    
    // 添加开始日志
    addLogItem('开始发送群发邮件...', 'info');
    
    // 批量发送邮件
    selectedUserIds.forEach((uid, index) => {
        setTimeout(() => {
            const user = allUsers.find(u => u.uid == uid);
            if (!user) return;
            
            const formData = new FormData();
            formData.append('action', 'send_single_email');
            formData.append('uid', uid);
            formData.append('email', user.user);
            formData.append('subject', subject);
            formData.append('content', content);
            formData.append('type', type);

            fetch('../apisub.php?act=send_single_email', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status + ': ' + response.statusText);
                }
                return response.text();
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    
                    completed++;
                    const progress = Math.round((completed / selectedUserIds.length) * 100);
                    progressFill.style.width = progress + '%';
                    document.getElementById('progressText').textContent = progress + '%';
                    
                    if (data.code === 1) {
                        successCount++;
                        addLogItem(`✓ ${user.name} (${user.user}) - 发送成功`, 'success');
                    } else {
                        errorCount++;
                        addLogItem(`✗ ${user.name} (${user.user}) - 发送失败: ${data.msg}`, 'error');
                    }
                    
                    if (completed === selectedUserIds.length) {
                        addLogItem(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, 'info');
                        layer.msg(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, {icon: 1, time: 5000});
                    }
                } catch (e) {
                    completed++;
                    errorCount++;
                    const progress = Math.round((completed / selectedUserIds.length) * 100);
                    progressFill.style.width = progress + '%';
                    document.getElementById('progressText').textContent = progress + '%';
                    
                    addLogItem(`✗ ${user.name} (${user.user}) - 发送失败: JSON解析错误 - ${e.message}`, 'error');
                    
                    if (completed === selectedUserIds.length) {
                        addLogItem(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, 'info');
                        layer.msg(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, {icon: 1, time: 5000});
                    }
                }
            })
            .catch(error => {
                completed++;
                errorCount++;
                const progress = Math.round((completed / selectedUserIds.length) * 100);
                progressFill.style.width = progress + '%';
                document.getElementById('progressText').textContent = progress + '%';
                
                addLogItem(`✗ ${user.name} (${user.user}) - 发送失败: ${error.message}`, 'error');
                
                if (completed === selectedUserIds.length) {
                    addLogItem(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, 'info');
                    layer.msg(`群发完成！成功: ${successCount}, 失败: ${errorCount}`, {icon: 1, time: 5000});
                }
            });
        }, index * 1000); // 每秒发送一封邮件，避免被限制
    });
}

// 添加日志项
function addLogItem(message, type) {
    const logContent = document.getElementById('logContent');
    const sendLog = document.getElementById('sendLog');
    const logItem = document.createElement('div');
    logItem.className = `log-item log-${type}`;
    logItem.textContent = new Date().toLocaleTimeString() + ' - ' + message;
    logContent.appendChild(logItem);
    // 滚动到底部
    sendLog.scrollTop = sendLog.scrollHeight;
}

// 预览邮件（支持从参数传入）
function previewEmail(subject, content, type) {
    // 如果参数为空，尝试从弹窗获取
    if (!subject) {
        const subjectEl = document.getElementById('emailSubject');
        const contentEl = document.getElementById('emailContent');
        const typeEl = document.getElementById('emailType');
        if (subjectEl && contentEl && typeEl) {
            subject = subjectEl.value.trim();
            content = contentEl.value.trim();
            type = typeEl.value;
        } else {
            layer.msg('请填写邮件主题和内容', {icon: 2});
            return;
        }
    }
    
    if (!subject || !content) {
        layer.msg('请填写邮件主题和内容', {icon: 2});
        return;
    }
    
    const previewContent = `
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 3px; margin-bottom: 20px;">
                <h2 style="color: #333; margin: 0 0 10px 0;">${escapeHtml(subject)}</h2>
                <p style="color: #666; margin: 0; font-size: 14px;">邮件类型：${getEmailTypeName(type)}</p>
            </div>
            <div style="line-height: 1.6; color: #333;">
                ${content}
            </div>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #999; font-size: 12px;">
                此邮件由系统自动发送，请勿回复。
            </div>
        </div>
    `;
    
    layer.open({
        type: 1,
        title: '邮件预览',
        area: ['80%', '80%'],
        content: previewContent,
        maxmin: true,
        resize: true
    });
}

// HTML转义函数（用于安全显示）
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// 获取邮件类型中文名称
function getEmailTypeName(type) {
    const typeNames = {
        'notification': '系统通知',
        'announcement': '公告通知', 
        'promotion': '活动推广',
        'maintenance': '维护通知',
        'other': '其他'
    };
    return typeNames[type] || '未知类型';
}

</script>