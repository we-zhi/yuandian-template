<?php
$title = 'Get 配置';
require_once 'headiwk.php';
if ($userrow['uid'] != 1) {
    setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_config') {
        $platform_name = trim($_POST['platform_name']);
        $platform_url = trim($_POST['platform_url']);
        $platform_token = trim($_POST['platform_token']);
        $platform_uid = trim($_POST['platform_uid']);
        $platform_key = trim($_POST['platform_key']);
        
        if (empty($platform_name) || empty($platform_url)) {
            echo "<script>alert('平台名称和URL不能为空');history.back();</script>";
            exit;
        }
        
        $check_sql = "SELECT id FROM qingka_get_config WHERE platform_name = ?";
        $check_result = $DB->prepare_getrow($check_sql, [$platform_name]);
        
        if ($check_result && !isset($_POST['edit_id'])) {
            echo "<script>alert('平台名称已存在');history.back();</script>";
            exit;
        }
        
        if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
            $edit_id = intval($_POST['edit_id']);
            $check_sql2 = "SELECT id FROM qingka_get_config WHERE platform_name = ? AND id != ?";
            $check_result2 = $DB->prepare_getrow($check_sql2, [$platform_name, $edit_id]);
            if ($check_result2) {
                echo "<script>alert('平台名称已存在，无法更新');history.back();</script>";
                exit;
            }
            
            $update_sql = "UPDATE qingka_get_config SET platform_name = ?, platform_url = ?, platform_token = ?, platform_uid = ?, platform_key = ?, update_time = NOW() WHERE id = ?";
            $stmt = $DB->prepare_query($update_sql, [$platform_name, $platform_url, $platform_token, $platform_uid, $platform_key, $edit_id]);
            if ($stmt === false) {
                $error_msg = $DB->error();
                echo "<script>alert('更新失败：" . addslashes($error_msg) . "');history.back();</script>";
            } else {
                if ($stmt->errno !== 0) {
                    $error_msg = $stmt->error;
                    $stmt->close();
                    echo "<script>alert('更新失败：" . addslashes($error_msg) . "');history.back();</script>";
                } else {
                    $affected = $stmt->affected_rows;
                    $stmt->close();
                    if ($affected > 0) {
                        echo "<script>window.location.href='getconfig.php?success=update';</script>";
                    } else {
                        echo "<script>alert('更新失败：未找到要更新的记录（ID: {$edit_id}）或数据未变化');history.back();</script>";
                    }
                }
            }
        } else {
            $insert_sql = "INSERT INTO qingka_get_config (platform_name, platform_url, platform_token, platform_uid, platform_key, create_time, update_time) VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
            $stmt = $DB->prepare_query($insert_sql, [$platform_name, $platform_url, $platform_token, $platform_uid, $platform_key]);
            if ($stmt === false) {
                $error_msg = $DB->error();
                if (strpos($error_msg, 'Duplicate entry') !== false || strpos($error_msg, '1062') !== false) {
                    echo "<script>alert('保存失败：平台名称已存在');history.back();</script>";
                } else {
                    echo "<script>alert('保存失败：" . addslashes($error_msg) . "');history.back();</script>";
                }
            } else {
                if ($stmt->errno !== 0) {
                    $error_msg = $stmt->error;
                    $stmt->close();
                    if (strpos($error_msg, 'Duplicate entry') !== false || strpos($error_msg, '1062') !== false) {
                        echo "<script>alert('保存失败：平台名称已存在');history.back();</script>";
                    } else {
                        echo "<script>alert('保存失败：" . addslashes($error_msg) . "');history.back();</script>";
                    }
                } else {
                    $affected = $stmt->affected_rows;
                    $insert_id = $stmt->insert_id;
                    $stmt->close();
                    if ($affected > 0 || $insert_id > 0) {
                        echo "<script>window.location.href='getconfig.php?success=add';</script>";
                    } else {
                        echo "<script>alert('保存失败：数据未插入（受影响行数: {$affected}, 插入ID: {$insert_id}），请检查是否违反唯一约束或其他限制');history.back();</script>";
                    }
                }
            }
        }
        exit;
    }
    
    if ($action === 'delete_config') {
        $config_id = intval($_POST['config_id']);
        $delete_sql = "DELETE FROM qingka_get_config WHERE id = ?";
        $stmt = $DB->prepare_query($delete_sql, [$config_id]);
        if ($stmt === false) {
            echo "<script>alert('删除失败：" . addslashes($DB->error()) . "');history.back();</script>";
        } else {
            $affected = $stmt->affected_rows;
            $stmt->close();
            if ($affected > 0) {
                echo "<script>window.location.href='getconfig.php?success=delete';</script>";
            } else {
                echo "<script>alert('删除失败：未找到要删除的记录（ID: {$config_id}）');history.back();</script>";
            }
        }
        exit;
    }
}

$config_list = [];
$sql = "SELECT * FROM qingka_get_config ORDER BY create_time DESC";
$result = $DB->query($sql);
while ($row = $DB->fetch($result)) {
    $config_list[] = $row;
}

$edit_config = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_sql = "SELECT * FROM qingka_get_config WHERE id = ?";
    $edit_config = $DB->prepare_getrow($edit_sql, [$edit_id]);
}
?>

<link rel="stylesheet" href="../assets/css/element.css">
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>

<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.info-banner{background:#f8f9fb;border:1px solid #e5e7eb;border-radius:var(--radius-base);padding:16px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:12px;align-items:center}
.info-banner strong{color:#2563eb}
.table-card{background:transparent;border-radius:0;padding:0}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding:0 0 16px;border-bottom:1px solid #eceff3;gap:12px;flex-wrap:wrap}
.table-heading h3{margin:0;font-size:20px;font-weight:600;color:#1f2d3d}
.table-heading .filters-note{margin:4px 0 0;color:#6b7280;font-size:13px}
.table-actions{display:flex;gap:12px;flex-wrap:wrap;margin-left:auto}
.table-actions .el-button,.table-actions .btn{border-radius:var(--radius-base);padding:9px 18px;font-weight:600}
.custom-table-wrapper{margin-top:16px;background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);box-shadow:0 8px 24px rgba(15,23,42,.04);padding:0}
.custom-table{width:100%;border-collapse:separate;border-spacing:0}
.custom-table thead th{background:#f8f9fb;padding:14px 10px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.custom-table tbody td{padding:14px 10px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle}
.custom-table tbody tr:hover{background:#f8fbff}
.table-actions-inline{display:flex;justify-content:center;gap:8px;flex-wrap:wrap}
.table-actions-inline .btn{border-radius:var(--radius-base);padding:4px 10px;font-size:12px}
.empty-state{padding:30px 0;text-align:center;color:#9ca3af;font-size:13px}
.alert-success.custom-alert{border:none;border-radius:var(--radius-base);background:#ecfdf5;color:#065f46;display:none;margin-bottom:16px}
.alert-success .close{color:#059669;opacity:0.8}
.modal-modern .modal-content{border:none;border-radius:0}
.modal-modern .modal-header{border-bottom:1px solid #f3f4f6;padding:16px 22px}
.modal-modern .modal-body{padding:20px 22px}
.modal-modern .modal-footer{border-top:1px solid #f3f4f6;padding:14px 22px}
.modal-modern .form-group label{font-weight:600;color:#374151}
.modal-modern .form-control{border-radius:var(--radius-base);border:1px solid #d1d5db;box-shadow:none}
.modal-modern .btn{border-radius:var(--radius-base);padding:8px 20px}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .table-heading{align-items:center;flex-wrap:nowrap}
    .table-heading h3{font-size:18px}
    .table-actions{gap:8px;margin-left:auto;flex-wrap:nowrap}
    .table-actions .btn{flex:0 0 auto;padding:8px 12px}
    .custom-table-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .custom-table{min-width:900px}
    .table-actions-inline{flex-wrap:nowrap}
}
@media(max-width:480px){
    .table-heading{flex-direction:column;align-items:flex-start}
    .table-actions{width:100%;justify-content:flex-start}
    .table-actions .btn{flex:1 1 auto;text-align:center;padding:10px 12px}
    .custom-table{min-width:760px}
    .modal-modern .modal-dialog{width:92%;margin:30px auto}
    .filters-note{display:none}
    .el-dialog{width:92vw!important;max-width:92vw!important;margin:0 auto!important}
    .el-dialog__wrapper{display:flex;align-items:flex-start;justify-content:center;padding:12px;box-sizing:border-box}
    .el-dialog{max-height:calc(100vh - 24px)}
    .el-dialog__body{max-height:calc(100vh - 24px - 54px - 56px);overflow:auto;-webkit-overflow-scrolling:touch}
    .el-dialog__footer{position:sticky;bottom:0;background:inherit;z-index:1}
}

 :root{
     --tint-primary:#409eff;
     --tint-success:#67c23a;
     --tint-danger:#f56c6c;
     --tint-warning:#e6a23c;
     --tint-info:#909399;
 }
 .btn,
 .layui-btn,
 .el-button{border-radius:3px!important;box-shadow:none!important}

 .btn-primary,
 .layui-btn-normal,
 .layui-btn{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 .btn-primary:hover,.btn-primary:focus,
 .layui-btn:hover,.layui-btn:focus,
 .layui-btn-normal:hover,.layui-btn-normal:focus{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
     color:var(--tint-primary)!important;
 }

 .btn-danger,
 .layui-btn-danger{
     background:rgba(245,108,108,.12)!important;
     border:1px solid rgba(245,108,108,.35)!important;
     color:var(--tint-danger)!important;
 }
 .btn-danger:hover,.btn-danger:focus,
 .layui-btn-danger:hover,.layui-btn-danger:focus{
     background:rgba(245,108,108,.18)!important;
     border-color:rgba(245,108,108,.5)!important;
     color:var(--tint-danger)!important;
 }

 .btn-info,
 .layui-btn-warm{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .btn-info:hover,.btn-info:focus,
 .layui-btn-warm:hover,.layui-btn-warm:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 .btn-default{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .btn-default:hover,.btn-default:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1,
 html.iwk-theme-dark .table-heading h3{color:#ffffff}
 html.iwk-theme-dark .page-title p,
 html.iwk-theme-dark .table-heading .filters-note{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .info-banner{background:#3a404a;border-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .info-banner strong{color:#60a5fa}
 html.iwk-theme-dark .custom-table-wrapper{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .custom-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}
 html.iwk-theme-dark .empty-state{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .alert-success.custom-alert{background:rgba(16,185,129,.12);color:#bbf7d0}
 html.iwk-theme-dark .alert-success .close{color:#bbf7d0}

 html.iwk-theme-dark .modal-content{background:#343a43;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .modal-modern .modal-header{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .modal-modern .modal-footer{border-top-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .modal-title{color:#ffffff}
 html.iwk-theme-dark .modal-modern .form-group label{color:rgba(255,255,255,.85)}
 html.iwk-theme-dark .modal-modern .form-control{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .modal-modern .form-control:focus{border-color:rgba(96,165,250,.65)}
 html.iwk-theme-dark .modal-modern .modal-body p{color:rgba(255,255,255,.78)!important}

 html.iwk-theme-dark .btn,
 html.iwk-theme-dark .btn-primary,
 html.iwk-theme-dark .btn-danger,
 html.iwk-theme-dark .btn-info,
 html.iwk-theme-dark .btn-default,
 html.iwk-theme-dark .layui-btn{color:#ffffff!important}

 html,body{-ms-overflow-style:none;scrollbar-width:none}
 html::-webkit-scrollbar,body::-webkit-scrollbar{width:0;height:0}
 .custom-table-wrapper{-ms-overflow-style:none;scrollbar-width:none}
 .custom-table-wrapper::-webkit-scrollbar{width:0;height:0}
 .modal-modern .modal-body{-ms-overflow-style:none;scrollbar-width:none}
 .modal-modern .modal-body::-webkit-scrollbar{width:0;height:0}
 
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
</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="getConfigApp">

            <div class="table-card">
                <div class="table-heading">
                    <div>
                        <h3>配置列表</h3>
                        <p class="filters-note">创建时间倒序展示</p>
                    </div>
                    <div class="table-actions">
                        <button class="btn btn-primary" @click="openAdd()">
                            <i class="fa fa-plus"></i> 添加平台
                        </button>
                    </div>
                </div>

                <div class="custom-table-wrapper">
                    <?php if (empty($config_list)): ?>
                        <div class="empty-state">暂无配置数据</div>
                    <?php else: ?>
                        <table class="table custom-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>平台名称</th>
                                    <th>平台URL</th>
                                    <th>Token</th>
                                    <th>UID</th>
                                    <th>Key</th>
                                    <th>创建时间</th>
                                    <th>更新时间</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($config_list as $config): ?>
                                <tr>
                                    <td><?php echo $config['id']; ?></td>
                                    <td style="font-weight:600;"><?php echo htmlspecialchars($config['platform_name']); ?></td>
                                    <td style="text-align:left"><?php echo htmlspecialchars($config['platform_url']); ?></td>
                                    <td><?php echo htmlspecialchars($config['platform_token']); ?></td>
                                    <td><?php echo htmlspecialchars($config['platform_uid']); ?></td>
                                    <td><?php echo htmlspecialchars($config['platform_key']); ?></td>
                                    <td><?php echo $config['create_time']; ?></td>
                                    <td><?php echo $config['update_time']; ?></td>
                                    <td>
                                        <div class="table-actions-inline">
                                            <button class="btn btn-info btn-xs" onclick="editConfig(<?php echo $config['id']; ?>)">
                                                编辑
                                            </button>
                                            <button class="btn btn-danger btn-xs" onclick="deleteConfig(<?php echo $config['id']; ?>)">
                                                删除
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

            <el-dialog :title="dialogTitle" :visible.sync="dialogVisible" width="520px" :close-on-click-modal="false" append-to-body>
                <div class="modal-body" style="padding:0;">
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>平台名称（必填）</label>
                        <input type="text" class="form-control" v-model.trim="form.platform_name" placeholder="请输入平台名称">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>平台URL（必填）</label>
                        <input type="url" class="form-control" v-model.trim="form.platform_url" placeholder="请输入平台URL地址">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>Token（选填）</label>
                        <input type="text" class="form-control" v-model.trim="form.platform_token" placeholder="可不填，如需请填写 Token">
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label>UID（选填）</label>
                        <input type="text" class="form-control" v-model.trim="form.platform_uid" placeholder="可不填，如需请填写 UID">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Key（选填）</label>
                        <input type="text" class="form-control" v-model.trim="form.platform_key" placeholder="可不填，如需请填写 Key">
                    </div>
                </div>
                <span slot="footer" class="dialog-footer">
                    <button type="button" class="btn btn-default" @click="dialogVisible=false">取消</button>
                    <button type="button" class="btn btn-primary" @click="submitSave">保存</button>
                </span>
            </el-dialog>
        </div>
    </div>
</div>
<script>
var getConfigVm = null;
function ensureGetConfigVm() {
    if (getConfigVm) return getConfigVm;
    getConfigVm = new Vue({
        el: '#getConfigApp',
        data: function() {
            return {
                dialogVisible: false,
                dialogTitle: '添加平台配置',
                form: {
                    edit_id: '',
                    platform_name: '',
                    platform_url: '',
                    platform_token: '',
                    platform_uid: '',
                    platform_key: ''
                }
            };
        },
        methods: {
            openAdd: function() {
                this.dialogTitle = '添加平台配置';
                this.form = {
                    edit_id: '',
                    platform_name: '',
                    platform_url: '',
                    platform_token: '',
                    platform_uid: '',
                    platform_key: ''
                };
                this.dialogVisible = true;
            },
            openEdit: function(payload) {
                this.dialogTitle = '编辑平台配置';
                this.form = Object.assign({
                    edit_id: '',
                    platform_name: '',
                    platform_url: '',
                    platform_token: '',
                    platform_uid: '',
                    platform_key: ''
                }, payload || {});
                this.dialogVisible = true;
            },
            submitSave: function() {
                if (!this.form.platform_name || !this.form.platform_url) {
                    this.$message.error('平台名称和URL不能为空');
                    return;
                }
                var loading = this.$loading({lock:true, text:'正在保存...', background:'rgba(0,0,0,.35)'});
                var form = document.createElement('form');
                form.method = 'post';
                form.action = '';

                function addHidden(name, value) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = value == null ? '' : String(value);
                    form.appendChild(input);
                }

                addHidden('action', 'save_config');
                if (this.form.edit_id) addHidden('edit_id', this.form.edit_id);
                addHidden('platform_name', this.form.platform_name);
                addHidden('platform_url', this.form.platform_url);
                addHidden('platform_token', this.form.platform_token);
                addHidden('platform_uid', this.form.platform_uid);
                addHidden('platform_key', this.form.platform_key);

                document.body.appendChild(form);
                try { loading.close(); } catch(e) {}
                form.submit();
            }
        },
        mounted: function() {
            var urlParams = new URLSearchParams(window.location.search);
            var success = urlParams.get('success');
            if (success) {
                var message = '';
                switch(success) {
                    case 'add':
                        message = '配置添加成功！';
                        break;
                    case 'update':
                        message = '配置更新成功！';
                        break;
                    case 'delete':
                        message = '配置删除成功！';
                        break;
                }
                if (message) {
                    this.$message.success({message: message, duration: 1600});
                    window.history.replaceState({}, document.title, window.location.pathname);
                }
            }

            var editPayload = window.__GETCONFIG_EDIT__;
            if (editPayload && editPayload.edit_id) {
                this.openEdit(editPayload);
            }
        }
    });
    return getConfigVm;
}

function openAdd() {
    ensureGetConfigVm().openAdd();
}

function editConfig(id) {
    window.location.href = 'getconfig.php?edit=' + id;
}

function deleteConfig(id) {
    var vm = ensureGetConfigVm();
    vm.$confirm('确定要删除这个平台配置吗？删除后无法恢复！', '确认删除', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning',
        closeOnClickModal: false
    }).then(function() {
        var loading = vm.$loading({lock:true, text:'正在删除...', background:'rgba(0,0,0,.35)'});
        var form = document.createElement('form');
        form.method = 'post';
        form.action = '';

        var actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete_config';
        form.appendChild(actionInput);

        var configIdInput = document.createElement('input');
        configIdInput.type = 'hidden';
        configIdInput.name = 'config_id';
        configIdInput.value = id;
        form.appendChild(configIdInput);

        document.body.appendChild(form);
        try { loading.close(); } catch(e) {}
        form.submit();
    }).catch(function(){});
}

window.__GETCONFIG_EDIT__ = <?php
    if ($edit_config) {
        echo json_encode([
            'edit_id' => (string)$edit_config['id'],
            'platform_name' => (string)$edit_config['platform_name'],
            'platform_url' => (string)$edit_config['platform_url'],
            'platform_token' => (string)$edit_config['platform_token'],
            'platform_uid' => (string)$edit_config['platform_uid'],
            'platform_key' => (string)$edit_config['platform_key'],
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo 'null';
    }
?>;

var skeletonHidden = false;

function hideSkeleton() {
    if (skeletonHidden) return;
    skeletonHidden = true;
    
    var skeleton = document.getElementById('skeleton');
    var wrapper = document.querySelector('.wrapper-md');
    
    if (skeleton && !skeleton.classList.contains('hidden')) {
        skeleton.classList.add('hidden');
        setTimeout(function() {
            if (skeleton && skeleton.parentNode) {
                skeleton.parentNode.removeChild(skeleton);
            }
        }, 400);
    }
    
    if (wrapper) {
        wrapper.classList.add('loaded');
    }
}

if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(function() {
        hideSkeleton();
    }, 600);
} else {
    window.addEventListener('load', function() {
        setTimeout(function() {
            hideSkeleton();
        }, 500);
    });
}

$(document).ready(function() {
    try { ensureGetConfigVm(); } catch(e) {}
});
</script>

<?php require_once 'lightyearfooter.php'; ?>
