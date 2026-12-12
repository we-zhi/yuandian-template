<?php
$title='站长帮助';
require_once('headiwk.php');
$currentDomain = isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] ? $_SERVER['HTTP_HOST'] : $_SERVER['SERVER_NAME'];
$cronProcessDir = realpath(__DIR__ . '/../cronein');
if ($cronProcessDir === false) { $cronProcessDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'cronein'; }
$cronAddCommand = 'php ' . escapeshellarg($cronProcessDir . DIRECTORY_SEPARATOR . 'ein_add.php');
$cronWorkerCommand = 'php ' . escapeshellarg($cronProcessDir . DIRECTORY_SEPARATOR . 'ein_worker.php');
$cronBaseUrl = 'http://' . $currentDomain . '/cronein';
if($userrow['uid']!=1){exit("<script language='javascript'>window.location.href='login.php';</script>");}
$cronKeyMap = array('daily'=>'cron_key_daily','delete'=>'cron_key_delete','push'=>'cron_key_push','upyid'=>'cron_key_upyid');
$cronKeys = array();
foreach ($cronKeyMap as $shortName=>$configName) {
    $keyRow = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", array($configName));
    if (!$keyRow || !isset($keyRow['k']) || $keyRow['k'] === '') {
        $freshKey = md5(SYS_KEY . $configName . microtime(true) . mt_rand() . uniqid('', true));
        if (!$keyRow) $DB->prepare_query("INSERT INTO qingka_wangke_config (v,k) VALUES (?,?)", array($configName, $freshKey));
        else $DB->prepare_query("UPDATE qingka_wangke_config SET k=? WHERE v=?", array($freshKey, $configName));
        $cronKeys[$shortName] = $freshKey;
    } else {
        $cronKeys[$shortName] = (string)$keyRow['k'];
    }
}
if (isset($_POST['rotate_cron_key']) && isset($cronKeyMap[$_POST['rotate_cron_key']])) {
    $rotateName = (string)$_POST['rotate_cron_key'];
    $freshKey = md5(SYS_KEY . $cronKeyMap[$rotateName] . microtime(true) . mt_rand() . uniqid('', true));
    $DB->prepare_query("UPDATE qingka_wangke_config SET k=? WHERE v=?", array($freshKey, $cronKeyMap[$rotateName]));
    $_SESSION['cron_key_rotated'] = $rotateName;
    header('Location: zzbz');
    exit;
}
$cronKeyRotated = isset($_SESSION['cron_key_rotated']) ? (string)$_SESSION['cron_key_rotated'] : '';
unset($_SESSION['cron_key_rotated']);
$cronScheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$cronTaskUrls = array(
    'daily' => $cronScheme . '://' . $currentDomain . '/daily.php?key=' . rawurlencode($cronKeys['daily']),
    'delete' => $cronScheme . '://' . $currentDomain . '/delete.php?key=' . rawurlencode($cronKeys['delete']),
    'upyid' => $cronScheme . '://' . $currentDomain . '/upyid.php?key=' . rawurlencode($cronKeys['upyid'])
);
$pushActions = array('push_daily'=>'daily_push','push_balance'=>'balance_warning','push_supply'=>'supply_warning','push_api'=>'api_balance_warning','push_test'=>'test');
foreach ($pushActions as $task=>$action) $cronTaskUrls[$task] = $cronScheme . '://' . $currentDomain . '/push.php?act=' . rawurlencode($action) . '&key=' . rawurlencode($cronKeys['push']);
?>
<link rel="stylesheet" href="../assets/css/element.css">
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue',Arial,sans-serif;overflow-y:auto;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}*{scrollbar-width:none;-ms-overflow-style:none}*::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-container{background:#f5f5f5;padding:0}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);margin:0;min-height:calc(100vh - 24px)}
.swipe-tabs{position:relative;touch-action:pan-y}
.el-tabs{min-height:calc(100vh - 24px)}
.el-tabs__header{margin:0;background:#fff;border-bottom:1px solid #e8e8e8;padding:0 20px}
.el-tabs__nav-wrap{background:0 0;border-radius:0;padding:0}
.el-tabs__item{color:#666!important;font-weight:500;padding:0 20px;height:50px;line-height:50px;border:none}
.el-tabs__item.is-active{color:#409eff!important;background:0 0;border-bottom:2px solid #409eff}
.el-tabs__nav-next,.el-tabs__nav-prev{display:none}
.el-tabs__content{background:#fff;border-radius:0;padding:20px;min-height:calc(100vh - 120px);scrollbar-width:none;-ms-overflow-style:none}
.el-tabs__content::-webkit-scrollbar{display:none}
.info-section{background:#f8f9fa;color:#333;padding:20px;border-radius:var(--radius-base);margin-bottom:20px;border:1px solid #e9ecef}
.info-section h3{margin:0 0 15px 0;font-size:18px;font-weight:600;color:#333}
.info-section p{margin:0;line-height:1.6;color:#666}
.config-card{margin:15px 0;border-radius:var(--radius-base);box-shadow:0 2px 8px rgba(0,0,0,.1)}
.config-card .el-card__header{background:#f8f9fa;border-bottom:1px solid #e9ecef;padding:12px 16px}
.config-card .el-card__header span{color:#333;font-weight:600;font-size:14px}
.config-card .el-card__body{padding:16px}
.code-block{background:#f8f9fa;border:1px solid #e9ecef;border-radius:var(--radius-base);padding:12px;margin-bottom:12px;font-family:Monaco,Menlo,'Ubuntu Mono',monospace;font-size:13px;line-height:1.4;color:#333;word-break:break-all;white-space:pre-wrap}
.copy-list{display:flex;flex-direction:column;gap:10px}
.copy-item{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.copy-item-label{font-weight:600;color:#555;min-width:70px}
.copy-item-value{flex:1;background:#fff;border:1px dashed #e1e1e1;border-radius:var(--radius-base);padding:6px 10px;font-family:Monaco,Menlo,'Ubuntu Mono',monospace;color:#333}
.copy-item-value.long-text{word-break:break-all}
.copy-item .el-button{white-space:nowrap}
.cron-collapse{margin-top:12px;border:1px solid #e9ecef;border-radius:var(--radius-base)}
.cron-collapse__header{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 12px;background:#f8f9fa;cursor:pointer;user-select:none;font-weight:600;color:#555;font-size:14px}
.cron-collapse__header:hover{background:#eef1f5}
.cron-collapse__header i{font-size:14px;color:#909399}
.cron-collapse .copy-list{padding:12px;background:#fff}
.button-container{display:flex;justify-content:flex-end;margin-top:12px}
.config-tag{margin-right:8px;margin-bottom:8px}
.step-list{margin:0;padding-left:20px}
.step-list li{margin-bottom:8px;line-height:1.5}
.el-card{border:none;box-shadow:none;background:0 0}
.el-card__body{padding:0}
.page-title{text-align:center;color:#333;margin-bottom:20px;padding:20px 0;background:#fff;border-bottom:1px solid #e8e8e8}
.page-title h1{font-size:24px;font-weight:600;margin:0;color:#333}
.page-title p{font-size:14px;margin:8px 0 0 0;color:#666}

/* 按钮统一：tinted outline（不改高度/字号/padding） */
.help-card .el-button{border-radius:3px!important;box-shadow:none!important;background-image:none!important;filter:none!important;text-shadow:none!important}
.help-card .el-button--primary,.help-card .el-button--success,.help-card .el-button--warning,.help-card .el-button--danger,.help-card .el-button--info,.help-card .el-button--default{
  background:rgba(64,158,255,.12)!important;
  border-color:rgba(64,158,255,.35)!important;
  color:#409eff!important;
}
.help-card .el-button--primary:hover,.help-card .el-button--primary:focus,
.help-card .el-button--success:hover,.help-card .el-button--success:focus,
.help-card .el-button--warning:hover,.help-card .el-button--warning:focus,
.help-card .el-button--danger:hover,.help-card .el-button--danger:focus,
.help-card .el-button--info:hover,.help-card .el-button--info:focus,
.help-card .el-button--default:hover,.help-card .el-button--default:focus{
  background:rgba(64,158,255,.18)!important;
  border-color:rgba(64,158,255,.50)!important;
  color:#409eff!important;
}
.help-card .el-button.is-disabled,.help-card .el-button.is-disabled:hover,.help-card .el-button.is-disabled:focus{
  background:rgba(64,158,255,.08)!important;
  border-color:rgba(64,158,255,.22)!important;
  color:rgba(64,158,255,.70)!important;
}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36}
html.iwk-theme-dark .app-content-body{background:#2b2f36}
html.iwk-theme-dark .help-container{background:#2b2f36}
html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}

html.iwk-theme-dark .el-tabs__header{background:#3a404a;border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-tabs__item{color:#e5e7eb!important}
html.iwk-theme-dark .el-tabs__item:hover{color:#ffffff!important}
html.iwk-theme-dark .el-tabs__item.is-active{color:#ffffff!important}
html.iwk-theme-dark .el-tabs__active-bar{background-color:#60a5fa}
html.iwk-theme-dark .el-tabs__nav-wrap::after{background-color:rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-tabs__nav-wrap{border-bottom-color:rgba(255,255,255,.10)!important}
html.iwk-theme-dark .el-tabs--border-card{background:#343a43;border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .el-tabs--border-card>.el-tabs__header{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .el-tabs--border-card>.el-tabs__content{background:#343a43}

html.iwk-theme-dark .el-tabs__content{background:#343a43;color:#f3f4f6}
html.iwk-theme-dark .el-tabs__content{border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .el-tabs__content *{border-color:rgba(255,255,255,.10)}

html.iwk-theme-dark .info-section{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10);color:#f3f4f6}
html.iwk-theme-dark .info-section h3{color:#ffffff}
html.iwk-theme-dark .info-section p{color:#e5e7eb}
html.iwk-theme-dark .info-section ul,html.iwk-theme-dark .info-section ol{color:#e5e7eb}

html.iwk-theme-dark .config-card{box-shadow:0 2px 10px rgba(0,0,0,.28)}
html.iwk-theme-dark .config-card .el-card__header{background:#3a404a;border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .config-card .el-card__header span{color:#ffffff}

html.iwk-theme-dark .code-block{background:#2b2f36;border-color:rgba(255,255,255,.12);color:#ffffff}
html.iwk-theme-dark .copy-item-label{color:#e5e7eb}
html.iwk-theme-dark .copy-item-value{background:#2b2f36;border-color:rgba(255,255,255,.18);color:#ffffff}

html.iwk-theme-dark .el-message{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-message .el-message__content{color:#e5e7eb}
html.iwk-theme-dark .el-message .el-icon-success{color:#34d399}
html.iwk-theme-dark .el-message .el-icon-error{color:#fca5a5}
html.iwk-theme-dark .el-message .el-icon-warning{color:#fbbf24}
html.iwk-theme-dark .el-message .el-icon-info{color:#93c5fd}

html.iwk-theme-dark .el-notification{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-notification__title{color:#ffffff}
html.iwk-theme-dark .el-notification__content{color:rgba(255,255,255,.80)}
html.iwk-theme-dark .el-notification__closeBtn{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .el-notification__closeBtn:hover{color:#ffffff}

html.iwk-theme-dark .el-message-box{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-message-box__title{color:#ffffff}
html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.80)}
html.iwk-theme-dark .el-message-box__headerbtn .el-message-box__close{color:rgba(255,255,255,.72)}
html.iwk-theme-dark .el-message-box__headerbtn:hover .el-message-box__close{color:#ffffff}
html.iwk-theme-dark .el-message-box__btns button{border-radius:3px!important;box-shadow:none!important}

html.iwk-theme-dark .el-dialog{background:#343a43;border:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .el-dialog__title{color:#ffffff}
html.iwk-theme-dark .el-dialog__body{color:rgba(255,255,255,.80)}

html.iwk-theme-dark .help-card [style*="color: #666"],
html.iwk-theme-dark .help-card [style*="color:#666"]{color:#e5e7eb!important}
html.iwk-theme-dark .help-card [style*="color: #333"],
html.iwk-theme-dark .help-card [style*="color:#333"]{color:#ffffff!important}
html.iwk-theme-dark .help-card [style*="color: #555"],
html.iwk-theme-dark .help-card [style*="color:#555"]{color:#e5e7eb!important}
html.iwk-theme-dark .help-card [style*="background: #f8f9fa"],
html.iwk-theme-dark .help-card [style*="background:#f8f9fa"],
html.iwk-theme-dark .help-card [style*="background: #fff"],
html.iwk-theme-dark .help-card [style*="background:#fff"]{background:#2b2f36!important}

html.iwk-theme-dark .help-card{color:#e5e7eb}
html.iwk-theme-dark .help-card strong{color:#ffffff}

/* 参考“网站配置(webest.php)”写法：移动端只让顶部 header 横向滚动，内容区不横滑 */
@media (max-width: 768px){
  .el-tabs__header{touch-action:pan-x;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:none;-ms-overflow-style:none}
  .el-tabs__header::-webkit-scrollbar{display:none;width:0;height:0}
  .el-tabs__nav-wrap{overflow:visible}
  .el-tabs__nav-scroll{overflow:visible}
  .el-tabs__nav{display:inline-flex;flex-wrap:nowrap;white-space:nowrap}
  .el-tabs__item{flex:0 0 auto;white-space:nowrap}
  .el-tabs__content{touch-action:pan-y}
}

html.iwk-theme-dark .page-title{background:#3a404a;border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .page-title h1{color:#ffffff}
html.iwk-theme-dark .page-title p{color:#e5e7eb}
</style>

<div class="app-content-body">
    <div class="help-card">
        <div id="helpApp">
            <div class="real-content-wrapper">
            <?php if ($cronKeyRotated !== ''): ?><div class="info-section" style="border-color:#67c23a">已重新生成任务密钥，旧URL已经失效，请更新计划任务。</div><?php endif; ?>
            <el-card class="config-card" shadow="never">
                <div slot="header"><span>定时任务安全链接（复制到宝塔计划任务）</span></div>
                <div class="copy-list">
                    <?php foreach (array('daily'=>'每日数据推送','delete'=>'自动封禁/删除用户','upyid'=>'订单上游ID更新') as $task=>$label): $url = isset($cronTaskUrls[$task]) ? $cronTaskUrls[$task] : ''; ?>
                    <div class="copy-item">
                        <span class="copy-item-label"><?=htmlspecialchars($label, ENT_QUOTES, 'UTF-8')?></span>
                        <span class="copy-item-value long-text"><?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?></span>
                        <button type="button" class="el-button el-button--primary el-button--mini" data-cron-url="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>" onclick="copyCronUrl(this.getAttribute('data-cron-url'))">复制</button>
                        <form method="post" style="display:inline" onsubmit="return confirm('重置后旧URL立即失效，确认继续？')"><input type="hidden" name="rotate_cron_key" value="<?=htmlspecialchars($task, ENT_QUOTES, 'UTF-8')?>"><button class="el-button el-button--warning el-button--mini" type="submit">重置密钥</button></form>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="cron-collapse">
                    <div class="cron-collapse__header" @click="cronPushExpanded = !cronPushExpanded">
                        <span>推送任务</span>
                        <i :class="cronPushExpanded ? 'el-icon-arrow-up' : 'el-icon-arrow-down'"></i>
                    </div>
                    <div class="copy-list" v-show="cronPushExpanded">
                        <?php foreach (array('push_daily'=>'推送任务：每日数据','push_balance'=>'推送任务：余额预警','push_supply'=>'推送任务：货源余额预警','push_api'=>'推送任务：API余额预警','push_test'=>'推送功能测试') as $task=>$label): $url = isset($cronTaskUrls[$task]) ? $cronTaskUrls[$task] : ''; ?>
                        <div class="copy-item">
                            <span class="copy-item-label"><?=htmlspecialchars($label, ENT_QUOTES, 'UTF-8')?></span>
                            <span class="copy-item-value long-text"><?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?></span>
                            <button type="button" class="el-button el-button--primary el-button--mini" data-cron-url="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>" onclick="copyCronUrl(this.getAttribute('data-cron-url'))">复制</button>
                            <form method="post" style="display:inline" onsubmit="return confirm('重置后旧URL立即失效，确认继续？')"><input type="hidden" name="rotate_cron_key" value="<?=htmlspecialchars($task, ENT_QUOTES, 'UTF-8')?>"><button class="el-button el-button--warning el-button--mini" type="submit">重置密钥</button></form>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <small>链接中的key是私密访问密钥，只粘贴到服务器计划任务，不要公开分享。</small>
            </el-card>
            <el-tabs v-model="activeTab" @tab-click="handleTabClick" class="swipe-tabs">
                <el-tab-pane label="对接设置" name="basic">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>一、定时任务（访问 URL）配置教程</h3>
                            <ol class="step-list">
                                <li>进入宝塔「计划任务」界面，点击新增任务。</li>
                                <li>任务类型选择 <strong>访问 URL - GET</strong>。</li>
                                <li>在目标 URL 中填写：<code>http://<?php echo $currentDomain;?>/cronein/ein_push.php</code>。</li>
                                <li>时间单位选择 <strong>N 分钟</strong>，间隔填写 <strong>5</strong>，即每小时第 0 分钟开始，每隔 5 分钟执行一次。</li>
                                <li>勾选「开启」以启用任务；如需校验，可点击「测试 URL」。</li>
                            </ol>
                        </div>

                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>定时任务示例</span>
                            </div>
                            <div class="code-block">
                                <div class="copy-list">
                                    <div class="copy-item">
                                        <span class="copy-item-label">目标地址</span>
                                        <span class="copy-item-value long-text">http://<?php echo $currentDomain;?>/cronein/ein_push.php</span>
                                        <el-button type="primary" size="mini" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo $currentDomain;?>/cronein/ein_push.php')">复制</el-button>
                                    </div>
                                </div>
                            </div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>提示：</strong> 建议配合服务器告警通知，确保任务异常时能及时处理。
                            </div>
                        </el-card>

                        <div class="info-section" style="margin-top: 30px;">
                            <h3>二、守护进程（add）配置教程</h3>
                            <ol class="step-list">
                                <li>进入宝塔「守护进程」-「修改守护进程」。</li>
                                <li>填写名称 <strong>add</strong>，启动用户选择 <strong>root</strong>，进程数量 <strong>1</strong>，启动优先级 <strong>999</strong>（数值越小优先级越高）。</li>
                                <li>执行参数：启动命令 <code>php ein_add.php</code>，进程目录 <code><?=htmlspecialchars($cronProcessDir, ENT_QUOTES, 'UTF-8')?></code>。</li>
                                <li>备注填写 <strong>add</strong>，确认无误后点击「确定」保存。</li>
                            </ol>
                        </div>

                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>add 守护进程示例</span>
                            </div>
                            <div class="code-block">
                                <div class="copy-list">
                                    <div class="copy-item">
                                        <span class="copy-item-label">启动命令</span>
                                        <span class="copy-item-value"><?=htmlspecialchars($cronAddCommand, ENT_QUOTES, 'UTF-8')?></span>
                                        <el-button type="primary" size="mini" icon="el-icon-document-copy" @click="copyToClip(<?=htmlspecialchars(json_encode($cronAddCommand), ENT_QUOTES, 'UTF-8')?>)">复制</el-button>
                                    </div>
                                    <div class="copy-item">
                                        <span class="copy-item-label">进程目录（自动获取）</span>
                                        <span class="copy-item-value long-text"><?=htmlspecialchars($cronProcessDir, ENT_QUOTES, 'UTF-8')?></span>
                                    </div>
                                </div>
                            </div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>说明：</strong> add 守护进程负责 add 核心任务，确保订单拉取不中断。
                            </div>
                        </el-card>

                        <div class="info-section" style="margin-top: 30px;">
                            <h3>三、守护进程（worker）配置教程</h3>
                            <ol class="step-list">
                                <li>同样在「修改守护进程」界面新增一条配置。</li>
                                <li>名称填写 <strong>worker</strong>，启动用户 <strong>root</strong>，进程数量 <strong>1</strong>，启动优先级 <strong>999</strong>。</li>
                                <li>执行参数：启动命令 <code>php ein_worker.php</code>，进程目录 <code><?=htmlspecialchars($cronProcessDir, ENT_QUOTES, 'UTF-8')?></code>。</li>
                                <li>备注填写 <strong>worker</strong>，点击「确定」保存即可。</li>
                            </ol>
                        </div>

                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>worker 守护进程示例</span>
                            </div>
                            <div class="code-block">
                                <div class="copy-list">
                                    <div class="copy-item">
                                        <span class="copy-item-label">启动命令</span>
                                        <span class="copy-item-value"><?=htmlspecialchars($cronWorkerCommand, ENT_QUOTES, 'UTF-8')?></span>
                                        <el-button type="primary" size="mini" icon="el-icon-document-copy" @click="copyToClip(<?=htmlspecialchars(json_encode($cronWorkerCommand), ENT_QUOTES, 'UTF-8')?>)">复制</el-button>
                                    </div>
                                    <div class="copy-item">
                                        <span class="copy-item-label">进程目录（自动获取）</span>
                                        <span class="copy-item-value long-text"><?=htmlspecialchars($cronProcessDir, ENT_QUOTES, 'UTF-8')?></span>
                                    </div>
                                </div>
                            </div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>说明：</strong> worker 负责异步任务消费与队列处理，建议与 add 守护进程一同启用。
                            </div>
                        </el-card>

                        <div class="info-section" style="margin-top: 30px;">
                            <h3>温馨提示</h3>
                            <ul style="margin: 0; padding-left: 20px; color: #666;">
                                <li>进程目录和启动命令均从当前站点实际安装路径自动生成；若站点迁移，请重新打开本页复制新命令和目录并更新守护进程。</li>
                                <li>守护进程更新后记得重启服务，确保参数立即生效。</li>
                                <li>建议通过「测试 URL」与「日志」功能定期确认任务执行情况。</li>
                            </ul>
                        </div>
                    </el-card>
                </el-tab-pane>
                
                                <el-tab-pane label="窜进度修" name="upyid">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>一、定时任务（访问 URL）配置教程</h3>
                            <ol class="step-list">
                                <li>进入宝塔「计划任务」界面，点击新增任务。</li>
                                <li>任务类型选择 <strong>访问 URL - GET</strong>。</li>
                                <li>目标 URL 请复制本页上方“订单上游ID更新”的完整安全链接（包含key）。</li>
                                <li>时间单位选择 <strong>N 分钟</strong>，间隔填写 <strong>5</strong>，即每小时第 0 分钟开始，每隔 5 分钟执行一次。</li>
                                <li>勾选「开启」以启用任务；如需校验，可点击「测试 URL」。</li>
                            </ol>
                        </div>

                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>定时任务示例</span>
                            </div>
                            <div class="code-block">
                                <div class="copy-list">
                                    <div class="copy-item">
                                        <span class="copy-item-label">目标地址</span>
                                        <span class="copy-item-value long-text">http://<?php echo $currentDomain;?>/upyid.php</span>
                                        <el-button type="primary" size="mini" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo $currentDomain;?>/upyid.php')">复制</el-button>
                                    </div>
                                </div>
                            </div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>提示：</strong> 建议配合服务器告警通知，确保任务异常时能及时处理。
                            </div>
                        </el-card>
                    </el-card>
                </el-tab-pane>

                
                <el-tab-pane label="货源监控" name="monitor">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>货源监控功能</h3>
                            <p>系统提供货源监控功能，用于监控货源状态。<br>
                            <strong>配置要求：服务器2H2G起步</strong><br>
                            请在宝塔面板的「计划任务-访问URL」中添加以下监控地址</p>
                        </div>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>货源监控</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/jkjg/jkjgts</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 监控货源状态，执行货源监控任务<br>
                                <strong>请求方式:</strong> GET方式访问<br>
                                <strong>推荐频率:</strong> 每5小时
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/jkjg/jkjgts')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        

                        <div class="info-section">
                            <h3>功能说明</h3>
                            <ul style="margin: 0; padding-left: 20px; color: #666;">
                                <li>货源监控任务用于定期检查货源状态</li>
                                <li>建议每5小时执行一次，确保货源信息及时更新</li>
                                <li>可通过宝塔面板的「计划任务-访问URL」功能配置</li>
                                <li>支持GET方式访问，无需传递额外参数</li>
                            </ul>
                        </div>
                    </el-card>
                </el-tab-pane>
                
                
                <el-tab-pane label="删除用户" name="deleteuser">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>自动用户管理功能</h3>
                            <p>系统提供智能的用户管理功能，自动处理不活跃用户，包括封禁、删除和解封操作。<br>
                            <strong>配置要求：服务器2H2G起步</strong><br>
                            请在宝塔面板的「计划任务-访问URL」中添加以下监控地址</p>
                        </div>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>删除用户（自动封禁/删除/解封）</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/delete.php</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 自动管理用户状态，包含封禁、删除和解封功能<br>
                                <strong>处理逻辑:</strong><br>
                                • 自动封禁：注册超过指定时间且余额低于阈值的用户<br>
                                • 自动删除：封禁超过指定时间且余额低于阈值的用户<br>
                                • 自动解封：余额和总充值均超过阈值的封禁用户<br>
                                <strong>时间限制:</strong> 仅在配置的时间段内执行（默认0:00-5:59）<br>
                                <strong>推荐频率:</strong> 每3-6小时
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/delete.php')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <div class="info-section">
                            <h3>功能说明</h3>
                            <ul style="margin: 0; padding-left: 20px; color: #666;">
                                <li><strong>自动封禁</strong>：针对注册超过配置时间且余额低于阈值的用户进行封禁</li>
                                <li><strong>自动删除</strong>：针对封禁超过配置时间且余额低于阈值的用户进行删除</li>
                                <li><strong>自动解封</strong>：针对余额和总充值均超过阈值的封禁用户进行解封</li>
                                <li><strong>时间限制</strong>：任务仅在配置的时间段内执行，避免影响正常业务</li>
                                <li><strong>日志记录</strong>：所有操作都会记录到用户上级的日志中</li>
                                <li><strong>配置灵活</strong>：支持通过配置文件调整各种参数</li>
                            </ul>
                        </div>
                        
                        <div class="info-section">
                            <h3>配置参数说明</h3>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin: 10px 0;">
                                <h4 style="margin: 0 0 10px 0; color: #333;">主要配置项</h4>
                                <div class="code-block" style="margin: 5px 0;">auto_ban_enabled: 自动封禁功能开关（默认开启）
auto_delete_enabled: 自动删除功能开关（默认开启）
auto_unban_enabled: 自动解封功能开关（默认关闭）
ban_hours: 封禁时间阈值（默认24小时）
delete_hours: 删除时间阈值（默认72小时）
balance_threshold: 余额阈值（默认1）
auto_start_hour: 执行开始时间（默认0点）
auto_end_hour: 执行结束时间（默认5点）
auto_execute_interval: 执行间隔（默认180分钟）</div>
                            </div>
                        </div>
                    </el-card>
                </el-tab-pane>
                
                <el-tab-pane label="推送设置" name="push">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>推送通知系统 - 计划任务配置</h3>
                            <p>系统提供完整的推送通知功能，支持多种类型的消息推送。<br>
                            <strong>推送平台：</strong>基于ShowDoc推送服务<br>
                            <strong>配置要求：</strong>用户需要先设置推送Token<br>
                            请在宝塔面板的「计划任务-访问URL」中添加以下推送任务地址</p>
                        </div>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>每日数据推送任务</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=daily_push</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 每日定时发送昨日数据统计通知<br>
                                <strong>推送内容:</strong> 订单数量、订单消费、余额消费等统计信息<br>
                                <strong>推荐频率:</strong> 每天凌晨1点执行一次
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=daily_push')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>用户余额预警推送</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=balance_warning</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 检测用户余额不足时发送预警通知<br>
                                <strong>预警阈值:</strong> 余额低于10元时触发<br>
                                <strong>推荐频率:</strong> 每2小时执行一次
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=balance_warning')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>货源余额预警推送（仅站长）</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=supply_warning</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 检测货源余额不足时向站长发送预警<br>
                                <strong>预警阈值:</strong> 货源余额低于50元时触发<br>
                                <strong>推荐频率:</strong> 每4小时执行一次
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=supply_warning')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>API余额预警推送</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=api_balance_warning</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 检测API余额不足时发送预警通知<br>
                                <strong>预警阈值:</strong> API余额低于20元时触发<br>
                                <strong>推荐频率:</strong> 每3小时执行一次
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=api_balance_warning')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <el-card class="config-card" shadow="hover">
                            <div slot="header">
                                <span>推送功能测试</span>
                            </div>
                            <div class="code-block">http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=test</div>
                            <div style="margin: 10px 0; color: #666; font-size: 13px;">
                                <strong>功能:</strong> 测试推送功能是否正常工作<br>
                                <strong>用途:</strong> 配置完成后验证推送设置<br>
                                <strong>执行方式:</strong> 手动执行或定期测试
                            </div>
                            <div class="button-container">
                                <el-button type="primary" size="small" icon="el-icon-document-copy" @click="copyToClip('http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/push.php?act=test')">
                                    复制链接
                                </el-button>
                            </div>
                        </el-card>
                        
                        <div class="info-section">
                            <h3>推送设置说明</h3>
                            <p><strong>推送Token获取方法：</strong><br>
                            1. 微信搜索关注"showdoc"公众号<br>
                            2. 在公众号内获取推送链接<br>
                            3. 提取链接中/push/后的token部分<br>
                            4. 在推送设置页面填入token<br><br>
                            
                            <strong>推送类型说明：</strong><br>
                            • <strong>登录通知：</strong>用户登录时推送<br>
                            • <strong>工单提醒：</strong>工单状态变化时推送<br>
                            • <strong>公告通知：</strong>系统公告发布时推送<br>
                            • <strong>订单完成/失败：</strong>订单状态变化时推送<br>
                            • <strong>余额预警：</strong>余额不足时推送<br>
                            • <strong>每日数据：</strong>每日数据统计推送<br><br>
                            
                            <strong>注意事项：</strong><br>
                            • 推送功能需要用户主动开启<br>
                            • 避免重复推送，系统会自动去重<br>
                            • 建议合理设置推送频率，避免骚扰用户</p>
                        </div>
                    </el-card>
                </el-tab-pane>
                
                <el-tab-pane label="自带get配置" name="get">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>用户售后查单功能</h3>
                            <p>本模板内置get配置，无需额外设置即可使用<br><br>
                            <strong>使用方法：</strong><br>
                            访问地址：<strong>http://<?php echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8'); ?>/get</strong><br>
                            用途：供用户查询订单状态、提交售后申请等<br><br>
                            <strong>功能特点：</strong><br>
                            - 无需手动配置，开箱即用<br>
                            - 界面简洁，操作便捷<br>
                            - 支持订单号、手机号等多维度查询<br>
                            - 多站点支持自行在API文件里面配置</p>
                        </div>
                    </el-card>
                </el-tab-pane>
                
                <el-tab-pane label="关于本模板" name="about">
                    <el-card shadow="never">
                        <div class="info-section">
                            <h3>模板介绍</h3>
                            <p>基于经典网课下单模板重构的现代化后台模板<br><br>
                            <strong>本模板特点：</strong><br>
                            延续二九模板"简单易用、扩展性高、稳定性强"的核心优势，在此基础上进行深度优化：<br>
                            - 重写核心逻辑，提升运行效率<br>
                            - 全面美化UI设计，优化视觉体验<br>
                            - 整合各大热门实用插件，丰富功能场景<br>
                            - 全页面性能优化，加载速度提升<br>
                            - 包含自研特色小插件（通知插件、邮箱注册插件等）<br>
                            - 后续将持续更新迭代，完善功能体系<br><br>
                            <strong>版本说明：</strong><br>
                            本模板以 MIT 许可证开源，欢迎通过 GitHub Issues 反馈问题。</p>
                        </div>
                    </el-card>
                </el-tab-pane>
            </el-tabs>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>

<script>
function copyCronUrl(url){
    var input=document.createElement('textarea');
    input.value=url; input.style.position='fixed'; input.style.opacity='0';
    document.body.appendChild(input); input.select();
    try { document.execCommand('copy'); alert('已复制完整任务URL'); }
    catch(e) { alert('复制失败，请手动选中链接'); }
    document.body.removeChild(input);
}
</script>
<script>
new Vue({
    el: '#helpApp',
    data() {
        return {
            isLoading: true,
            activeTab: 'basic',
            cronPushExpanded: false,
            tabOrder: ['basic','monitor','deleteuser','updatepush','push','get','about'],
            swipeCtx: null
        }
    },
    methods: {
        handleTabClick(tab) {
            console.log('切换到标签页:', tab.name);
        },
        initSwipeTabs() {
            return;
            if(this.swipeCtx || this.isLoading) return;
            const swipeEl = this.$el.querySelector('.swipe-tabs');
            if(!swipeEl) return;
            let startX = null;
            const threshold = 60;
            const handleSwipe = (diff) => {
                if(Math.abs(diff) < threshold) return;
                this.changeTabByStep(diff < 0 ? 1 : -1);
            };
            const listeners = [];
            const addListener = (target, type, handler, options) => {
                target.addEventListener(type, handler, options);
                listeners.push({target, type, handler, options});
            };
            if(window.PointerEvent){
                const onPointerDown = (e) => {
                    if(e.pointerType === 'mouse' && e.button !== 0) return;
                    startX = e.clientX;
                };
                const onPointerUp = (e) => {
                    if(startX === null) return;
                    const diff = e.clientX - startX;
                    startX = null;
                    handleSwipe(diff);
                };
                const onPointerCancel = () => {
                    startX = null;
                };
                addListener(swipeEl, 'pointerdown', onPointerDown);
                addListener(window, 'pointerup', onPointerUp);
                addListener(window, 'pointercancel', onPointerCancel);
            }else{
                const onTouchStart = (e) => {
                    if(e.touches.length !== 1) return;
                    startX = e.touches[0].clientX;
                };
                const onTouchEnd = (e) => {
                    if(startX === null) return;
                    const diff = e.changedTouches[0].clientX - startX;
                    startX = null;
                    handleSwipe(diff);
                };
                addListener(swipeEl, 'touchstart', onTouchStart, {passive:true});
                addListener(window, 'touchend', onTouchEnd);
                addListener(window, 'touchcancel', onTouchEnd);
            }
            this.swipeCtx = {listeners};
        },
        destroySwipeTabs() {
            if(!this.swipeCtx) return;
            this.swipeCtx.listeners.forEach(({target, type, handler, options}) => {
                target.removeEventListener(type, handler, options);
            });
            this.swipeCtx = null;
        },
        changeTabByStep(step) {
            const index = this.tabOrder.indexOf(this.activeTab);
            if(index === -1) return;
            const nextIndex = index + step;
            if(nextIndex < 0 || nextIndex >= this.tabOrder.length) return;
            this.activeTab = this.tabOrder[nextIndex];
        },
        copyToClip(content) {
            const textarea = document.createElement('textarea');
            textarea.value = content;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(content).then(() => {
                        this.$message.success('复制成功！');
                    }).catch(() => {
                        document.execCommand('copy');
                        this.$message.success('复制成功！');
                    });
                } else {
                    document.execCommand('copy');
                    this.$message.success('复制成功！');
                }
            } catch (err) {
                this.$message.error('复制失败，请手动复制');
            }
            
            document.body.removeChild(textarea);
        },
        copyConfigCode() {
            const configCode = '<' + '?php\ninclude(\'../confing/common.php\');\n$redis=new Redis();\n$redis->connect("127.0.0.1","6379");';
            this.copyToClip(configCode);
        }
    },
    mounted() {
        const startTime = Date.now();
        const minDisplayTime = 500;
        
        this.$nextTick(() => {
            requestAnimationFrame(() => {
                const elapsedTime = Date.now() - startTime;
                const remainingTime = Math.max(0, minDisplayTime - elapsedTime);
                
                setTimeout(() => {
                    this.isLoading = false;
                }, remainingTime);
            });
        });
        
        console.log('站长帮助中心已加载');
    },
    beforeDestroy() {
        this.destroySwipeTabs();
    }
});
</script>
