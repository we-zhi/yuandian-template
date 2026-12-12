<?php
$title = '欢迎页配置';
require_once 'headiwk.php';
if ($userrow['uid'] != 1) {
    setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

$tplDir = realpath(__DIR__ . '/../welcome/templates');
if ($tplDir === false) {
    $tplDir = __DIR__ . '/../welcome/templates';
    @mkdir($tplDir, 0755, true);
    $tplDir = realpath($tplDir);
}

function wk_get_conf_value($key, $default = '') {
    global $conf, $DB;
    if (isset($conf) && is_array($conf) && array_key_exists($key, $conf)) {
        return (string)$conf[$key];
    }
    $row = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", [$key]);
    if ($row && array_key_exists('k', $row)) {
        return (string)$row['k'];
    }
    return (string)$default;
}

function wk_set_conf_value($key, $value) {
    global $DB;
    $checkSql = "SELECT COUNT(*) as count FROM `qingka_wangke_config` WHERE v=?";
    $checkResult = $DB->prepare_getrow($checkSql, [$key]);
    $exists = $checkResult && isset($checkResult['count']) && intval($checkResult['count']) > 0;
    if ($exists) {
        $DB->prepare_query("UPDATE `qingka_wangke_config` SET k=? WHERE v=?", [$value, $key]);
    } else {
        $DB->prepare_query("INSERT INTO `qingka_wangke_config` (v, k) VALUES (?, ?)", [$key, $value]);
    }

    // Keep in-request reads consistent with writes
    try {
        if (isset($GLOBALS['conf']) && is_array($GLOBALS['conf'])) {
            $GLOBALS['conf'][$key] = (string)$value;
        }
    } catch (Throwable $e) {
        // ignore
    }
}

function wk_safe_filename($name) {
    $name = basename((string)$name);
    $name = preg_replace('/[^a-zA-Z0-9._-]+/', '_', $name);
    $name = trim($name, '._-');
    if ($name === '') {
        $name = 'welcome_' . date('Ymd_His') . '.html';
    }
    if (!preg_match('/\.html?$/i', $name)) {
        $name .= '.html';
    }
    return $name;
}

function wk_list_templates($tplDir) {
    $list = [];
    if (!$tplDir || !is_dir($tplDir)) return $list;
    $files = scandir($tplDir);
    if (!$files) return $list;
    foreach ($files as $f) {
        if ($f === '.' || $f === '..') continue;
        $path = $tplDir . DIRECTORY_SEPARATOR . $f;
        if (!is_file($path)) continue;
        if (!preg_match('/\.html?$/i', $f)) continue;
        $list[] = [
            'name' => $f,
            'size' => filesize($path),
            'mtime' => filemtime($path),
        ];
    }
    usort($list, function($a, $b) {
        return ($b['mtime'] ?? 0) <=> ($a['mtime'] ?? 0);
    });
    return $list;
}

function wk_real_join($dir, $file) {
    $dirReal = realpath($dir);
    if ($dirReal === false) return false;
    $full = $dirReal . DIRECTORY_SEPARATOR . basename($file);
    $fullReal = realpath($full);
    if ($fullReal === false) return false;
    if (strpos($fullReal, $dirReal) !== 0) return false;
    return $fullReal;
}

$keys = [
    'welcome_enabled' => '0',
    'welcome_enter_url' => '/index/index',
    'welcome_order_url' => '/Checkorder/',
    'welcome_active_template' => '',
];

$success = '';
$error = '';

if ($_POST) {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_welcome_config') {
        $enabled = isset($_POST['welcome_enabled']) ? trim((string)$_POST['welcome_enabled']) : '0';
        $enterUrl = isset($_POST['welcome_enter_url']) ? trim((string)$_POST['welcome_enter_url']) : '';
        $orderUrl = isset($_POST['welcome_order_url']) ? trim((string)$_POST['welcome_order_url']) : '';

        if ($enterUrl === '') {
            $enterUrl = '/index/index';
        }
        if ($orderUrl === '') {
            $orderUrl = '/Checkorder/';
        }
        if ($enabled !== '1') $enabled = '0';

        wk_set_conf_value('welcome_enabled', $enabled);
        wk_set_conf_value('welcome_enter_url', $enterUrl);
        wk_set_conf_value('welcome_order_url', $orderUrl);

        $success = '配置已保存';
    }

    if ($action === 'upload_template') {
        if (!isset($_FILES['template_file'])) {
            $error = '未选择文件';
        } else {
            $file = $_FILES['template_file'];
            if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
                $error = '上传失败';
            } else {
                $orig = $file['name'] ?? '';
                $name = wk_safe_filename($orig);

                $size = intval($file['size'] ?? 0);
                if ($size <= 0) {
                    $error = '文件为空';
                } elseif ($size > 1024 * 1024 * 2) {
                    $error = '文件过大（最大2MB）';
                } else {
                    $extOk = preg_match('/\.html?$/i', $name);
                    if (!$extOk) {
                        $error = '只允许上传 .html/.htm 文件';
                    } else {
                        $target = $tplDir . DIRECTORY_SEPARATOR . $name;
                        if (file_exists($target)) {
                            $name = preg_replace('/\.html?$/i', '', $name) . '_' . date('Ymd_His') . '.html';
                            $target = $tplDir . DIRECTORY_SEPARATOR . $name;
                        }

                        $ok = @move_uploaded_file($file['tmp_name'], $target);
                        if (!$ok) {
                            $error = '保存文件失败，请检查目录权限';
                        } else {
                            if (wk_get_conf_value('welcome_active_template', '') === '') {
                                wk_set_conf_value('welcome_active_template', $name);
                            }
                            $success = '模板上传成功';
                        }
                    }
                }
            }
        }
    }

    if ($action === 'set_active') {
        $name = isset($_POST['template_name']) ? basename((string)$_POST['template_name']) : '';
        if ($name === '') {
            $error = '模板名不能为空';
        } else {
            $full = wk_real_join($tplDir, $name);
            if ($full === false || !is_file($full)) {
                $error = '模板不存在';
            } else {
                wk_set_conf_value('welcome_active_template', $name);
                $success = '已切换为当前模板';
            }
        }
    }

    if ($action === 'delete_template') {
        $name = isset($_POST['template_name']) ? basename((string)$_POST['template_name']) : '';
        if ($name === '') {
            $error = '模板名不能为空';
        } else {
            $full = wk_real_join($tplDir, $name);
            if ($full === false || !is_file($full)) {
                $error = '模板不存在';
            } else {
                @unlink($full);
                $active = wk_get_conf_value('welcome_active_template', '');
                if ($active === $name) {
                    wk_set_conf_value('welcome_active_template', '');
                }
                $success = '模板已删除';
            }
        }
    }
}

$current = [];
foreach ($keys as $k => $d) {
    $current[$k] = wk_get_conf_value($k, $d);
}

$templates = wk_list_templates($tplDir);
$active = $current['welcome_active_template'];
?>

<link rel="stylesheet" href="../assets/css/element.css">
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>

<style>
  :root{--wk-radius:3px}
  /* hide scrollbars but keep scrollability (page-scope) */
  html,body{-ms-overflow-style:none;scrollbar-width:none}
  html::-webkit-scrollbar,body::-webkit-scrollbar{width:0;height:0}
  body *{-ms-overflow-style:none;scrollbar-width:none}
  body *::-webkit-scrollbar{width:0;height:0}
  .wk-card-header{font-weight:700;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
  .wk-muted{color:#909399;font-size:12px}
  .wk-status-active{color:#67c23a;font-weight:700}
  .wk-status-inactive{color:#909399}
  .wk-file{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
  .wk-file-input{position:absolute;left:-99999px;width:1px;height:1px;opacity:0}
  .wk-file-trigger{display:inline-flex;align-items:center;min-width:240px;max-width:520px;padding:6px 10px;border:1px solid #dcdfe6;border-radius:4px;background:#fff;color:#606266;font-size:12px;line-height:1;cursor:pointer;user-select:none}
  .wk-file-trigger:focus{outline:none;box-shadow:0 0 0 2px rgba(64,158,255,.20)}
  .wk-file-name{display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;width:100%}
  .wk-modal{position:fixed;inset:0;z-index:99999;display:none}
  .wk-modal.is-open{display:block}
  .wk-modal__backdrop{position:absolute;inset:0;background:rgba(0,0,0,.45)}
  .wk-modal__panel{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:560px;max-width:calc(100vw - 28px);background:#fff;border-radius:12px;box-shadow:0 18px 50px rgba(0,0,0,.25);overflow:hidden;border:1px solid rgba(15,23,42,.12)}
  .wk-modal__head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 16px;border-bottom:1px solid rgba(15,23,42,.10)}
  .wk-modal__title{font-size:15px;font-weight:800;color:#0f172a}
  .wk-modal__close{border:none;background:rgba(15,23,42,.06);color:#0f172a;border-radius:8px;width:34px;height:34px;cursor:pointer;display:flex;align-items:center;justify-content:center}
  .wk-modal__close:hover{background:rgba(15,23,42,.10)}
  .wk-modal__body{padding:16px}
  .wk-drop{border:1px dashed rgba(15,23,42,.28);border-radius:12px;padding:18px;min-height:160px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:#f8fafc;cursor:pointer;user-select:none}
  .wk-drop.is-dragover{background:#eef2ff;border-color:rgba(37,99,235,.55)}
  .wk-drop__title{font-size:14px;font-weight:800;color:#0f172a;text-align:center}
  .wk-drop__desc{font-size:12px;color:#64748b;text-align:center}
  .wk-drop__name{font-size:12px;color:#334155;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .wk-modal__foot{padding:12px 16px;border-top:1px solid rgba(15,23,42,.10);display:flex;gap:10px;justify-content:flex-end}
  .wk-table-wrap{overflow:auto;border:1px solid #edf0f5;border-radius:var(--wk-radius);background:#fff}
  .wk-table{width:100%;border-collapse:collapse;table-layout:fixed}
  .wk-table th,.wk-table td{padding:10px;border-bottom:1px solid #f1f2f6;vertical-align:middle;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .wk-table thead th{background:#f8f9fb;border-bottom:1px solid #e5e7eb;font-weight:700;color:#4b5563}
  .wk-table td.name-cell{white-space:normal;word-break:break-all}
  .wk-table th.align-left,.wk-table td.align-left{text-align:left}
  .wk-table th.align-center,.wk-table td.align-center{text-align:center}
  .wk-actions{display:flex;gap:8px;justify-content:center;flex-wrap:wrap}
  .wk-spec-pre{margin:0;white-space:pre-wrap;word-break:break-word;line-height:1.65;font-size:13px;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace}
  .wk-spec-box{background:#0b1220;color:#e5e7eb;border-radius:12px;padding:14px;border:1px solid rgba(255,255,255,.10);overflow:auto}

  .wk-dialog-actions{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;margin-bottom:10px}

  html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
  html.iwk-theme-dark .app-content-body{background:#2b2f36!important}
  html.iwk-theme-dark .help-card{background:#343a43!important;box-shadow:0 1px 10px rgba(0,0,0,.28)!important}
  html.iwk-theme-dark .wk-table-wrap{background:#343a43;border-color:rgba(255,255,255,.10)}
  html.iwk-theme-dark .wk-table thead th{background:#3a404a;border-bottom-color:rgba(255,255,255,.10);color:#e5e7eb}
  html.iwk-theme-dark .wk-table th,html.iwk-theme-dark .wk-table td{border-bottom-color:rgba(255,255,255,.08);color:#e5e7eb}
  html.iwk-theme-dark .wk-muted{color:rgba(255,255,255,.72)}
  html.iwk-theme-dark .wk-status-inactive{color:rgba(255,255,255,.72)}
  html.iwk-theme-dark .wk-spec-box{background:#2b2f36;border-color:rgba(255,255,255,.12)}
  html.iwk-theme-dark .wk-file-trigger{background:#2b2f36;border-color:rgba(255,255,255,.14);color:rgba(255,255,255,.86)}
  html.iwk-theme-dark .wk-modal__panel{background:#343a43;border-color:rgba(255,255,255,.12)}
  html.iwk-theme-dark .wk-modal__head{border-bottom-color:rgba(255,255,255,.10)}
  html.iwk-theme-dark .wk-modal__title{color:#ffffff}
  html.iwk-theme-dark .wk-modal__close{background:rgba(255,255,255,.08);color:#ffffff}
  html.iwk-theme-dark .wk-modal__close:hover{background:rgba(255,255,255,.12)}
  html.iwk-theme-dark .wk-drop{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.22)}
  html.iwk-theme-dark .wk-drop.is-dragover{background:rgba(96,165,250,.16);border-color:rgba(96,165,250,.55)}
  html.iwk-theme-dark .wk-drop__title{color:#ffffff}
  html.iwk-theme-dark .wk-drop__desc{color:rgba(255,255,255,.72)}
  html.iwk-theme-dark .wk-drop__name{color:rgba(255,255,255,.86)}

  html.iwk-theme-dark a{color:#93c5fd}
  html.iwk-theme-dark a:hover{color:#bfdbfe}
  html.iwk-theme-dark code{color:#e5e7eb;background:rgba(255,255,255,.06);padding:2px 6px;border-radius:6px}

  html.iwk-theme-dark .el-form-item__label{color:rgba(255,255,255,.82)!important}
  html.iwk-theme-dark .el-input__inner,html.iwk-theme-dark .el-textarea__inner{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:#e5e7eb!important}
  html.iwk-theme-dark .el-input__inner::placeholder,html.iwk-theme-dark .el-textarea__inner::placeholder{color:rgba(255,255,255,.45)!important}
  html.iwk-theme-dark .el-input.is-disabled .el-input__inner{background:rgba(255,255,255,.05)!important;color:rgba(255,255,255,.55)!important}

  html.iwk-theme-dark .el-radio-button__inner{background:#2b2f36!important;border-color:rgba(255,255,255,.14)!important;color:rgba(255,255,255,.82)!important}
  html.iwk-theme-dark .el-radio-button__orig-radio:checked+.el-radio-button__inner{background:#409eff!important;border-color:#409eff!important;color:#fff!important;box-shadow:none!important}

  html.iwk-theme-dark .el-button--primary.is-plain,html.iwk-theme-dark .el-button--info.is-plain{background:transparent!important;border-color:rgba(255,255,255,.18)!important;color:rgba(255,255,255,.86)!important}
  html.iwk-theme-dark .el-button--info.is-plain:hover,html.iwk-theme-dark .el-button--primary.is-plain:hover{border-color:rgba(255,255,255,.28)!important}

  html.iwk-theme-dark .el-alert{background:rgba(255,255,255,.04)!important;border:1px solid rgba(255,255,255,.10)!important}
  html.iwk-theme-dark .el-alert__title,html.iwk-theme-dark .el-alert__description{color:#e5e7eb!important}

  html.iwk-theme-dark .el-card{background:#343a43;border-color:rgba(255,255,255,.10)}
  html.iwk-theme-dark .el-card__header{border-bottom-color:rgba(255,255,255,.10);color:#ffffff!important}
  html.iwk-theme-dark .el-card__header *{color:inherit!important}
  html.iwk-theme-dark .el-card__body{color:#e5e7eb}

  html.iwk-theme-dark .el-dialog{background:#343a43!important;border:1px solid rgba(255,255,255,.10)!important}
  html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)!important}
  html.iwk-theme-dark .el-dialog__title{color:#ffffff!important}
  html.iwk-theme-dark .el-dialog__body{color:#e5e7eb!important}
  html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)!important}
</style>

<div class="app-content-body" style="padding:12px;background:#f5f5f5;min-height:100vh;">
  <div class="help-card" style="background:#fff;min-height:calc(100vh - 24px);box-shadow:0 1px 6px rgba(0,0,0,.07);">
    <div class="real-content-wrapper" style="padding:20px;" id="welcomeConfigApp">

      <?php if ($success !== ''): ?>
        <el-alert title="<?php echo htmlspecialchars($success); ?>" type="success" show-icon :closable="false" style="margin-bottom:16px;"></el-alert>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <el-alert title="<?php echo htmlspecialchars($error); ?>" type="error" show-icon :closable="false" style="margin-bottom:16px;"></el-alert>
      <?php endif; ?>

      <el-card shadow="never" style="margin-bottom:16px;">
        <div slot="header" class="wk-card-header">
          <span>欢迎页基础配置</span>
        </div>

        <el-form label-width="160px" size="small">
          <el-form-item label="启用欢迎页">
            <el-radio-group v-model="form.welcome_enabled" size="small">
              <el-radio-button label="1">开启</el-radio-button>
              <el-radio-button label="0">关闭</el-radio-button>
            </el-radio-group>
            <div style="margin-top:8px;" class="wk-muted">开启后访问根域名会先进入欢迎页</div>
          </el-form-item>

          <el-form-item label="进入按钮跳转">
            <el-input v-model="form.welcome_enter_url" placeholder="例如：/index/index"></el-input>
          </el-form-item>

          <el-form-item label="查单按钮跳转">
            <el-input v-model="form.welcome_order_url" placeholder="例如：/Checkorder/"></el-input>
          </el-form-item>

          <el-form-item label="当前启用模板">
            <el-input v-model="form.welcome_active_template" placeholder="未选择" disabled></el-input>
            <div style="margin-top:8px;" class="wk-muted">模板目录：/welcome/templates/</div>
          </el-form-item>

          <div style="display:flex;justify-content:flex-end;gap:10px;">
            <el-button type="primary" @click="submitSave" :loading="saving">保存配置</el-button>
          </div>
        </el-form>
      </el-card>

      <el-card shadow="never" style="margin-bottom:16px;">
        <div slot="header" style="font-weight:700;">上传欢迎页模板（HTML）</div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
          <button type="button" class="el-button el-button--primary el-button--small" id="wkUploadOpen">上传模板</button>
          <div class="wk-muted">仅支持 .html/.htm，最大2MB</div>
        </div>

        <form method="post" enctype="multipart/form-data" id="wkUploadForm" style="display:none;">
          <input type="hidden" name="action" value="upload_template">
          <input id="wkUploadFile" type="file" name="template_file" accept=".html,.htm" required>
        </form>
      </el-card>

      <el-card shadow="never">
        <div slot="header" class="wk-card-header">
          <span>模板列表（可切换）</span>
        </div>

        <?php if (empty($templates)): ?>
          <div style="padding:20px;" class="wk-muted">暂无模板，请先上传</div>
        <?php else: ?>
          <div class="wk-table-wrap">
            <table class="wk-table">
              <colgroup>
                <col style="width:44%">
                <col style="width:12%">
                <col style="width:20%">
                <col style="width:10%">
                <col style="width:14%">
              </colgroup>
              <thead>
                <tr>
                  <th class="align-left">文件名</th>
                  <th class="align-center">大小</th>
                  <th class="align-center">更新时间</th>
                  <th class="align-center">状态</th>
                  <th class="align-center">操作</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($templates as $t): ?>
                <?php $isActive = ($active !== '' && $active === $t['name']); ?>
                <tr>
                  <td class="align-left name-cell">
                    <?php echo htmlspecialchars($t['name']); ?>
                  </td>
                  <td class="align-center">
                    <?php echo intval($t['size']); ?>
                  </td>
                  <td class="align-center">
                    <?php echo date('Y-m-d H:i:s', intval($t['mtime'])); ?>
                  </td>
                  <td class="align-center">
                    <?php echo $isActive ? '<span class="wk-status-active">启用中</span>' : '<span class="wk-status-inactive">未启用</span>'; ?>
                  </td>
                  <td class="align-center">
                    <div class="wk-actions">
                      <form method="post" style="margin:0;">
                        <input type="hidden" name="action" value="set_active">
                        <input type="hidden" name="template_name" value="<?php echo htmlspecialchars($t['name']); ?>">
                        <input type="submit" class="el-button el-button--success el-button--mini" value="启用" <?php echo $isActive ? 'disabled' : ''; ?> onclick="this.disabled=true; try{this.form.submit();}catch(e){} return false;">
                      </form>
                      <form method="post" style="margin:0;" onsubmit="return confirm('确定删除该模板吗？删除后不可恢复');">
                        <input type="hidden" name="action" value="delete_template">
                        <input type="hidden" name="template_name" value="<?php echo htmlspecialchars($t['name']); ?>">
                        <button type="submit" class="el-button el-button--danger el-button--mini">删除</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>

        <div style="margin-top:12px;" class="wk-muted">
          预览地址：<a href="/welcome/" target="_blank">/welcome/</a>
        </div>
      </el-card>

    </div>
  </div>
</div>

<div class="wk-modal" id="wkUploadModal" aria-hidden="true">
  <div class="wk-modal__backdrop" id="wkUploadBackdrop"></div>
  <div class="wk-modal__panel" role="dialog" aria-modal="true" aria-label="上传欢迎页模板">
    <div class="wk-modal__head">
      <div class="wk-modal__title">上传欢迎页模板（HTML）</div>
      <button type="button" class="wk-modal__close" id="wkUploadClose">×</button>
    </div>
    <div class="wk-modal__body">
      <div class="wk-drop" id="wkUploadDrop" tabindex="0" role="button">
        <div class="wk-drop__title">拖拽文件到这里上传</div>
        <div class="wk-drop__desc">或点击打开文件夹选择（仅支持 .html/.htm，最大2MB）</div>
        <div class="wk-drop__name" id="wkUploadPickedName">未选择文件</div>
      </div>
    </div>
    <div class="wk-modal__foot">
      <button type="button" class="el-button el-button--default el-button--small" id="wkUploadCancel">取消</button>
    </div>
  </div>
</div>

<script>
new Vue({
  el: '#welcomeConfigApp',
  data: function(){
    return {
      saving: false,
      form: <?php echo json_encode($current, JSON_UNESCAPED_UNICODE); ?>
    };
  },
  methods: {
    submitSave: function(){
      var self = this;
      self.saving = true;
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
      addHidden('action', 'save_welcome_config');
      addHidden('welcome_enabled', self.form.welcome_enabled);
      addHidden('welcome_enter_url', self.form.welcome_enter_url);
      addHidden('welcome_order_url', self.form.welcome_order_url);
      document.body.appendChild(form);
      form.submit();
    },
    
  }
});

(function(){
  var openBtn = document.getElementById('wkUploadOpen');
  var modal = document.getElementById('wkUploadModal');
  var backdrop = document.getElementById('wkUploadBackdrop');
  var closeBtn = document.getElementById('wkUploadClose');
  var cancelBtn = document.getElementById('wkUploadCancel');
  var drop = document.getElementById('wkUploadDrop');
  var pickedName = document.getElementById('wkUploadPickedName');
  var form = document.getElementById('wkUploadForm');
  var fileInput = document.getElementById('wkUploadFile');
  if (!openBtn || !modal || !drop || !form || !fileInput || !pickedName) return;

  var showMsg = function(msg, type){
    try {
      if (window.Vue && Vue.prototype && Vue.prototype.$message) {
        if (type === 'error') Vue.prototype.$message.error({message: msg, duration: 1600});
        else Vue.prototype.$message.success({message: msg, duration: 1200});
        return;
      }
    } catch(e) {}
    try { alert(msg); } catch(e) {}
  };

  var openModal = function(){
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
  };
  var closeModal = function(){
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    drop.classList.remove('is-dragover');
  };

  var validateFile = function(file){
    if (!file) return '未选择文件';
    var name = String(file.name || '');
    var lower = name.toLowerCase();
    if (!(lower.endsWith('.html') || lower.endsWith('.htm'))) return '只允许上传 .html/.htm 文件';
    if (file.size > 1024 * 1024 * 2) return '文件过大（最大2MB）';
    if (file.size <= 0) return '文件为空';
    return '';
  };

  var submitWithFile = function(file){
    var err = validateFile(file);
    if (err) {
      showMsg(err, 'error');
      return;
    }
    pickedName.textContent = file.name;
    pickedName.title = file.name;
    try { form.submit(); } catch(e) {}
  };

  openBtn.addEventListener('click', function(){
    openModal();
    try { fileInput.value = ''; } catch(e) {}
    pickedName.textContent = '未选择文件';
    pickedName.title = '';
  });
  if (backdrop) backdrop.addEventListener('click', closeModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
  document.addEventListener('keydown', function(e){
    if (!modal.classList.contains('is-open')) return;
    if ((e.key || e.keyCode) === 'Escape' || (e.key || e.keyCode) === 27) closeModal();
  });

  var openPicker = function(){
    try { fileInput.click(); } catch (e) {}
  };
  drop.addEventListener('click', function(){
    openPicker();
  });
  drop.addEventListener('keydown', function(e){
    var k = e.key || e.keyCode;
    if (k === 'Enter' || k === ' ' || k === 13 || k === 32) {
      e.preventDefault();
      openPicker();
    }
  });

  fileInput.addEventListener('change', function(){
    var file = fileInput.files && fileInput.files[0];
    if (!file) return;
    submitWithFile(file);
  });

  drop.addEventListener('dragenter', function(e){
    e.preventDefault();
    drop.classList.add('is-dragover');
  });
  drop.addEventListener('dragover', function(e){
    e.preventDefault();
    drop.classList.add('is-dragover');
  });
  drop.addEventListener('dragleave', function(){
    drop.classList.remove('is-dragover');
  });
  drop.addEventListener('drop', function(e){
    e.preventDefault();
    drop.classList.remove('is-dragover');
    var dt = e.dataTransfer;
    var file = dt && dt.files && dt.files[0];
    if (!file) return;
    try {
      if (dt && dt.files) fileInput.files = dt.files;
    } catch (err) {}
    submitWithFile(file);
  });
})();
</script>

<?php require_once 'lightyearfooter.php'; ?>
