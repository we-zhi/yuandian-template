<?php
include('head.php');
// 2026-11-25 安全修复：移除已冗余的 SG16 加密文件 menuiwk.php（菜单由 confing/menu_helper.php 渲染，此引用为死代码）
$unreadNoticeCount = 0;
$unreadNotices = [];
if ($userrow['uid'] == 1) {
    $noticeSql = "SELECT * FROM qingka_admin_notice WHERE uid=1 AND status='unread' ORDER BY create_time DESC LIMIT 10";
    $noticeResult = $DB->query($noticeSql);
    while ($notice = $DB->fetch($noticeResult)) {
        $unreadNotices[] = $notice;
        $unreadNoticeCount++;
    }
}
$dynamicMenuHtml = renderFullMenu($userrow);
if ($dynamicMenuHtml === false) {
    $dynamicMenuHtml = '<li class="nav-item"><a href="javascript:void(0)" style="color: #999;"><span>菜单未配置，请先导入数据库并配置菜单</span></a></li>';
}
?>
<script>document.body.classList.add('mg-shell-page');</script>
<div class="mg-shell">
<aside class="lyear-layout-sidebar">
    <div class="sidebar-header">
        <img src="<?=$conf['logo']?>" class="admin-logo sidebar-logo">
        <span class="logo-text sidebar-text"><?=$conf['sitename']?></span>
    </div>
    <div class="lyear-layout-sidebar-scroll">
        <nav class="sidebar-main">
            <ul class="nav nav-drawer">
                <?php echo $dynamicMenuHtml; ?>
            </ul>
        </nav>
    </div>
    <div class="sidebar-footer">
        <span class="sidebar-footer-badge">v1.3.5</span>
    </div>
</aside>
<header class="lyear-layout-header">
    <nav class="navbar navbar-default">
        <div class="topbar" style="display: flex; justify-content: space-between; align-items: center; padding: 0 15px;">
            <div class="topbar-left" style="display: flex; align-items: center; gap: 8px;">
                <div class="lyear-aside-toggler" id="sidebarToggler" role="button" tabindex="0" aria-label="切换侧边栏">
                    <i class="mdi mdi-menu"></i>
                </div>
                <div class="lyear-refresh-btn" id="refresh-page" title="刷新页面">
                    <i class="mdi mdi-refresh"></i>
                </div>
                <div class="topbar-context">
                    <span class="topbar-heading"><?=htmlspecialchars($conf['sitename'], ENT_QUOTES, 'UTF-8')?></span>
                </div>
            </div>
            <ul class="topbar-right">
                <li>
                    <a href="javascript:void(0)" class="topbar-notice-card" id="topNoticeCard" title="站长通知">
                        <i class="mdi mdi-bell-ring"></i>
                        <?php if ($userrow['uid'] == 1 && $unreadNoticeCount > 0): ?>
                        <span class="notice-badge" title="您有<?=$unreadNoticeCount;?>条未读通知"><?=$unreadNoticeCount;?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="dropdown dropdown-profile">
                    <a href="javascript:void(0)" data-toggle="dropdown" id="user-name-link">
                        <img src="http://q2.qlogo.cn/headimg_dl?dst_uin=<?=$userrow['user'];?>&spec=100" class="user-avatar">
                        <span id="user-name"><?=$userrow['name'];?></span>
                        <span class="caret" style="border-top-color: white;"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li><a class="multitabs user-dropdown-item" data-url="passwd" href="javascript:void(0)"><i class="mdi mdi-lock-outline"></i> 修改密码</a></li>
                        <li><a class="user-dropdown-item" href="javascript:void(0)" id="theme-config-btn"><i class="mdi mdi-palette"></i> 主题配置</a></li>
                        <?php if ($conf['sjqykg'] == 1) { ?>
                        <li><a class="user-dropdown-item" href="javascript:void(0)" id="sjqy"><i class="mdi mdi-account-multiple"></i> 上级迁移</a></li>
                        <?php } ?>
                        <li class="divider"></li>
                        <li><a class="user-dropdown-item user-dropdown-danger" href="../apisub.php?act=logout"><i class="mdi mdi-logout-variant"></i> 退出登录</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
<div class="top-notice-panel" id="topNoticePanel" aria-hidden="true">
    <div class="top-notice-panel-inner">
        <div class="top-notice-panel-head">
            <div class="top-notice-panel-title">公告</div>
            <div class="top-notice-panel-actions">
                <input type="text" class="top-notice-panel-search-input" id="topNoticeSearchInput" placeholder="搜索公告..." />
                <button type="button" class="top-notice-panel-search-btn" id="topNoticeSearchBtn" title="搜索">搜索</button>
                <button type="button" class="top-notice-panel-close" id="topNoticeClose" title="收起">
                    <i class="mdi mdi-close"></i>
                </button>
            </div>
        </div>
        <div class="top-notice-panel-body">
            <div id="topNoticeLoading" class="top-notice-status">加载中...</div>
            <div id="topNoticeEmpty" class="top-notice-status" style="display:none;">暂无公告</div>
            <div id="topNoticeList"></div>
            <button type="button" id="topNoticeLoadMore" class="top-notice-more" style="display:none;">加载更多</button>
        </div>
    </div>
</div>
<div class="theme-config-panel" id="themeConfigPanel" aria-hidden="true">
    <div class="theme-config-panel-overlay" id="themeConfigOverlay"></div>
    <div class="theme-config-panel-inner">
        <div class="theme-config-panel-head">
            <div class="theme-config-panel-title">主题配置</div>
            <button type="button" class="theme-config-panel-close" id="themeConfigClose" title="关闭">
                <i class="mdi mdi-close"></i>
            </button>
        </div>
        <div class="theme-config-panel-body">
            <div class="theme-config-section">
                <div class="theme-config-section-title">日间/夜间模式</div>
                <div class="theme-config-row" id="themeModeRow">
                    <button type="button" class="theme-config-chip" data-theme-mode="light">日间</button>
                    <button type="button" class="theme-config-chip" data-theme-mode="dark">夜间</button>
                </div>
            </div>
            <div class="theme-config-section">
                <div class="theme-config-section-title">标签页导航</div>
                <div class="theme-config-row" id="themeTabNavRow">
                    <button type="button" class="theme-config-chip" data-tabnav="on">开启</button>
                    <button type="button" class="theme-config-chip" data-tabnav="off">关闭</button>
                </div>
            </div>
            <div class="theme-config-section">
                <div class="theme-config-section-title">加载图标</div>
                <div class="theme-config-row" id="themeLoadingStyleRow">
                    <button type="button" class="theme-config-chip" data-loading-style="pattern">几何闪光</button>
                    <button type="button" class="theme-config-chip" data-loading-style="spinner">旋转圆环</button>
                </div>
            </div>
            <div class="theme-config-section">
                <div class="theme-config-section-title">进度条样式</div>
                <div class="theme-config-row" id="themeProgressStyleRow">
                    <button type="button" class="theme-config-chip" data-progress-style="bar">长方形</button>
                    <button type="button" class="theme-config-chip" data-progress-style="ring">圆环</button>
                </div>
            </div>
        </div>
        <div class="theme-config-panel-foot">
            <button type="button" class="theme-config-btn" id="themeConfigSave">保存</button>
            <button type="button" class="theme-config-btn secondary" id="themeConfigCancel">取消</button>
        </div>
    </div>
</div>
<main class="lyear-layout-content">
    <div id="iframe-content"></div>
</main>
</div>

<style>
.lyear-layout-sidebar{display:flex;flex-direction:column}
.sidebar-header{background:#fff;padding:33px 15px;position:relative;text-align:center}
.lyear-layout-sidebar-scroll{display:flex;flex-direction:column;flex:1;min-height:0;overflow-y:auto;-webkit-overflow-scrolling:touch}
.sidebar-main{flex:1;min-height:0}
.sidebar-footer{padding:14px 12px;text-align:center}
.sidebar-footer-badge{display:inline-flex;align-items:center;justify-content:center;min-height:28px;padding:0 12px;border-radius:999px;font-size:12px;font-weight:800;letter-spacing:.5px;background:rgba(15,23,42,.06);border:1px solid rgba(15,23,42,.10);color:#334155;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.logo-text{font:900 3rem 'Segoe UI',sans-serif;color:#333;text-shadow:1px 1px 0 rgba(255,255,255,.8)}
:root{--radius-3:3px}
#user-name-link{display:inline-block;background-color:#E91E63;color:#fff;padding:12px 25px;border-radius:6px;font-size:18px;font-weight:800;text-align:center;text-decoration:none;box-shadow:0 3px 6px rgba(0,0,0,.15);text-shadow:0 0 8px rgba(0,0,0,.3),0 0 12px rgba(0,0,0,.2);transition:all .3s ease;margin-right:20px;letter-spacing:1px;position:relative}
#user-name-link:hover{background-color:#C2185B;box-shadow:0 5px 10px rgba(0,0,0,.2)}
.topbar-right li{display:inline-block;vertical-align:middle;margin-left:5px;margin-right:5px}
.topbar-right{padding:10px}
@media (max-width:768px){#user-name-link{padding:8px 15px;font-size:14px}
.topbar-right li{margin-left:3px;margin-right:3px}
.topbar-right{padding:5px}
}
.lyear-aside-toggler{display:flex;align-items:center;justify-content:center;background-color:#e0f2fe;color:#0369a1;width:48px;height:48px;padding:0;margin:0;border-radius:var(--radius-3);font-size:20px;font-weight:800;text-align:center;text-decoration:none;box-shadow:0 3px 6px rgba(0,0,0,.10);text-shadow:none;transition:background-color .2s ease,box-shadow .2s ease,color .2s ease;letter-spacing:1px;box-sizing:border-box;border:1px solid rgba(3,105,161,.18)}
.lyear-aside-toggler:hover{background-color:#bae6fd;box-shadow:0 5px 10px rgba(0,0,0,.14);color:#075985}
.lyear-aside-toggler i{display:block;line-height:1;color:inherit}
@media (max-width:768px){.lyear-aside-toggler{width:40px;height:40px;font-size:18px}
}
.lyear-refresh-btn{display:flex;align-items:center;justify-content:center;background-color:#ede9fe;color:#6d28d9;width:48px;height:48px;padding:0;border-radius:var(--radius-3);font-size:18px;margin-left:0;cursor:pointer;box-shadow:0 3px 6px rgba(0,0,0,.10);transition:background-color .2s ease,box-shadow .2s ease,color .2s ease;box-sizing:border-box;border:1px solid rgba(109,40,217,.18)}
.lyear-refresh-btn i{display:block;line-height:1;color:inherit}
.lyear-refresh-btn:hover{background-color:#ddd6fe;box-shadow:0 5px 10px rgba(0,0,0,.14);color:#5b21b6}
@media (max-width:768px){.lyear-refresh-btn{width:40px;height:40px;padding:0;font-size:16px;margin-left:0}
}
.topbar-notice-card{display:flex;align-items:center;justify-content:center;background:#ffe4e6;color:#be123c!important;width:48px;height:48px;padding:0;margin:0;border-radius:var(--radius-3);font-size:20px;cursor:pointer;box-shadow:0 3px 6px rgba(0,0,0,.10);transition:background-color .2s ease,box-shadow .2s ease,color .2s ease;text-decoration:none;position:relative;line-height:0;box-sizing:border-box;border:1px solid rgba(190,18,60,.18)}
.topbar-notice-card i{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);display:block;line-height:1;color:inherit!important;margin:0;padding:0}
.topbar-notice-card:hover{background:#fecdd3;box-shadow:0 5px 10px rgba(0,0,0,.14);color:#9f1239!important}
.topbar-notice-card:focus,.topbar-notice-card:active{color:#fff!important}
.topbar-notice-card .notice-badge{top:-6px;right:-6px}
@media (max-width:768px){.topbar-notice-card{width:40px;height:40px;font-size:18px}}

.top-notice-panel{display:none;position:fixed;z-index:9999;background:transparent}
.top-notice-panel.open{display:block}
.top-notice-panel-inner{width:380px;max-width:calc(100vw - 24px);background:#fff;border:1px solid rgba(15,23,42,.12);border-radius:var(--radius-3);box-shadow:0 10px 30px rgba(0,0,0,.12);overflow:hidden}
.top-notice-panel-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid rgba(15,23,42,.08);background:#f1f5f9}
.top-notice-panel-title{font-size:16px;font-weight:800;color:#0f172a;letter-spacing:.5px}
.top-notice-panel-actions{display:flex;align-items:center;gap:10px}
.top-notice-panel-search-input{height:34px;min-width:160px;max-width:220px;padding:0 10px;border-radius:var(--radius-3);border:1px solid rgba(15,23,42,.14);background:#fff;color:#0f172a;font-size:13px;font-weight:700;outline:none;box-sizing:border-box}
.top-notice-panel-search-input:focus{border-color:rgba(37,99,235,.55);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.top-notice-panel-search-btn{height:34px;padding:0 12px;border:none;border-radius:var(--radius-3);background:rgba(37,99,235,.10);color:#2563eb;font-size:13px;font-weight:800;cursor:pointer;white-space:nowrap}
.top-notice-panel-search-btn:hover{background:rgba(37,99,235,.16)}
.top-notice-panel-close{width:34px;height:34px;border:none;border-radius:var(--radius-3);background:rgba(15,23,42,.06);color:#0f172a;cursor:pointer;display:flex;align-items:center;justify-content:center}
.top-notice-panel-close:hover{background:rgba(15,23,42,.12)}
.top-notice-panel-body{padding:14px 16px;max-height:360px;overflow:auto;scrollbar-width:none;-ms-overflow-style:none}
.top-notice-panel-body::-webkit-scrollbar{display:none}
.top-notice-status{text-align:center;padding:18px 10px;color:#64748b;font-size:14px;font-weight:600}
.top-notice-item{padding:12px 12px;margin-bottom:10px;background:#fafafa;border-radius:var(--radius-3);border:1px solid rgba(15,23,42,.08);transition:box-shadow .2s ease,transform .2s ease}
.top-notice-item.sticky{background:#fff1f2;border:1px solid rgba(244,63,94,.35);position:relative}
.top-notice-item.sticky::after{content:"置顶";position:absolute;top:10px;right:10px;font-size:12px;font-weight:900;color:#be123c;background:rgba(244,63,94,.12);border:1px solid rgba(244,63,94,.28);padding:2px 8px;border-radius:999px;line-height:1}
.top-notice-item:last-child{margin-bottom:0}
.top-notice-item:hover{transform:translateY(-1px);box-shadow:0 8px 18px rgba(0,0,0,.08)}
.top-notice-title{font-size:15px;font-weight:800;line-height:1.35;margin-bottom:8px}
.color-1{color:#e63946}
.color-2{color:#1d3b53}
.color-3{color:#2d6a4f}
.color-4{color:#7209b7}
.color-5{color:#fb8500}
.color-6{color:#0077b6}
.color-7{color:#d9376e}
.color-8{color:#588157}
.top-notice-content{font-size:14px;color:#334155;line-height:1.65;margin-bottom:10px;word-break:break-word}
.top-notice-content strong{font-weight:800;color:#0f172a}
.top-notice-meta{display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#64748b;font-weight:600;gap:10px}
.top-notice-type{padding:3px 8px;border-radius:999px;font-size:12px;font-weight:800;white-space:nowrap}
.top-notice-type.type-global{background:rgba(37,99,235,.10);color:#2563eb}
.top-notice-type.type-superior{background:rgba(124,58,237,.10);color:#7c3aed}
.top-notice-section{margin-bottom:12px}
.top-notice-section:last-child{margin-bottom:0}
.top-notice-section-title{display:flex;align-items:center;justify-content:space-between;margin:0 0 8px 0;font-size:13px;font-weight:900;color:#0f172a}
.top-notice-section-title .count{font-size:12px;font-weight:900;color:#64748b}
.top-notice-actions{display:flex;justify-content:center;gap:8px;margin-top:12px}
.top-notice-mark-btn{height:32px;min-width:180px;padding:0 18px;border-radius:var(--radius-3);border:1px solid rgba(185,28,28,.35);background:rgba(185,28,28,.10);color:#b91c1c;font-size:13px;font-weight:900;cursor:pointer}
.top-notice-mark-btn:hover{background:rgba(185,28,28,.16)}
.top-notice-mark-btn[disabled]{opacity:.6;cursor:not-allowed}
.top-notice-more{display:block;width:100%;margin-top:12px;padding:10px 12px;border-radius:var(--radius-3);border:1px solid rgba(37,99,235,.35);background:#fff;color:#2563eb;font-size:14px;font-weight:800;cursor:pointer}
.top-notice-more:hover{background:rgba(37,99,235,.06)}
@media (max-width:768px){.top-notice-panel-head{padding:12px 12px}.top-notice-panel-body{padding:12px 12px;max-height:50vh}.top-notice-title{font-size:14px}.top-notice-content{font-size:13px}.top-notice-panel-actions{gap:8px}.top-notice-panel-search-input{height:32px;min-width:120px;max-width:160px;font-size:12px}.top-notice-panel-search-btn{height:32px;padding:0 10px;font-size:12px}}

.theme-config-panel{display:none;position:fixed;inset:0;z-index:9998}
.theme-config-panel.open{display:block}
.theme-config-panel-overlay{position:absolute;inset:0;background:rgba(15,23,42,.35)}
.theme-config-panel-inner{position:absolute;top:12px;right:12px;bottom:12px;width:360px;max-width:calc(100vw - 24px);background:#fff;border:1px solid rgba(15,23,42,.12);border-radius:var(--radius-3);box-shadow:0 10px 30px rgba(0,0,0,.18);display:flex;flex-direction:column;overflow:hidden}
.theme-config-panel-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid rgba(15,23,42,.08);background:#f8fafc}
.theme-config-panel-title{font-size:16px;font-weight:900;color:#0f172a;letter-spacing:.5px}
.theme-config-panel-close{width:34px;height:34px;border:none;border-radius:var(--radius-3);background:rgba(15,23,42,.06);color:#0f172a;cursor:pointer;display:flex;align-items:center;justify-content:center}
.theme-config-panel-close:hover{background:rgba(15,23,42,.12)}
.theme-config-panel-body{padding:14px 16px;overflow:auto;flex:1}
.theme-config-panel-foot{padding:12px 16px;border-top:1px solid rgba(15,23,42,.08);display:flex;gap:10px;justify-content:flex-end;background:#fff}
.theme-config-btn{height:34px;padding:0 14px;border:none;border-radius:var(--radius-3);background:rgba(37,99,235,.10);color:#2563eb;font-size:13px;font-weight:900;cursor:pointer}
.theme-config-btn:hover{background:rgba(37,99,235,.16)}
.theme-config-btn.secondary{background:rgba(15,23,42,.06);color:#0f172a}
.theme-config-btn.secondary:hover{background:rgba(15,23,42,.12)}
.theme-config-section{padding:12px;border:1px solid rgba(15,23,42,.08);border-radius:var(--radius-3);background:#fafafa;margin-bottom:12px}
.theme-config-section:last-child{margin-bottom:0}
.theme-config-section-title{font-size:14px;font-weight:900;color:#0f172a;margin-bottom:6px}
.theme-config-section-desc{font-size:12px;font-weight:700;color:#64748b;line-height:1.5}
.theme-config-row{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px}
.theme-config-chip{height:30px;padding:0 12px;border-radius:var(--radius-3);border:1px solid rgba(15,23,42,.14);background:#fff;color:#0f172a;font-size:12px;font-weight:900;cursor:pointer}
.theme-config-chip.active{border-color:rgba(37,99,235,.45);background:rgba(37,99,235,.08);color:#2563eb}
.theme-config-color{width:24px;height:24px;border-radius:var(--radius-3);border:1px solid rgba(15,23,42,.18);display:inline-block}

@media (max-width:768px){
    .theme-config-panel-inner{width:50vw;max-width:50vw;min-width:280px}
}
.fab-button{display:inline-block;padding:12px;border-radius:6px;font-size:18px;margin-left:10px;cursor:pointer;box-shadow:0 3px 6px rgba(0,0,0,.15);transition:all .3s ease}
.service-btn{background:#2196f3;color:#fff}
.order-btn{background:#2196f3;color:#fff}
.order-btn:hover{background:#1976d2}
.fab-button:hover{box-shadow:0 5px 10px rgba(0,0,0,.2)}
@media (max-width:768px){.fab-button{padding:8px;font-size:16px;margin-left:5px}
}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(33,150,243,.3)}
70%{box-shadow:0 0 0 8px rgba(33,150,243,0)}
100%{box-shadow:0 0 0 0 rgba(33,150,243,0)}
}
.theme-card{background:#6c757d;color:#fff;display:inline-block;margin-left:10px;padding:8px 12px;border-radius:6px;box-shadow:0 3px 6px rgba(0,0,0,.15);transition:all .3s ease;position:relative;overflow:hidden}
.theme-card:hover{background:#5a6268;transform:translateY(-2px);box-shadow:0 5px 10px rgba(0,0,0,.2)}
.theme-switch-btn{background:0 0;border:none;padding:0;cursor:pointer;outline:0;position:relative;display:inline-block}
.theme-switch-track{display:block;width:50px;height:25px;background:linear-gradient(135deg,#667eea 0,#764ba2 100%);border-radius:12px;position:relative;transition:all .4s cubic-bezier(.4,0,.2,1);box-shadow:0 2px 8px rgba(102,126,234,.4);overflow:hidden}
.theme-switch-thumb{position:absolute;top:1px;left:1px;width:21px;height:21px;background:#fff;border-radius:50%;transition:all .4s cubic-bezier(.4,0,.2,1);box-shadow:0 2px 6px rgba(0,0,0,.2);display:flex;align-items:center;justify-content:center;z-index:2}
.theme-switch-thumb i{font-size:10px;color:#667eea;transition:all .3s ease;position:absolute}
#sun-icon{opacity:1;transform:scale(1) rotate(0);color:#667eea}
#moon-icon{opacity:0;transform:scale(.8) rotate(180deg);color:#2c3e50}
.theme-switch-btn.active .theme-switch-track{background:linear-gradient(135deg,#2c3e50 0,#34495e 100%);box-shadow:0 2px 8px rgba(44,62,80,.4)}
.theme-switch-btn.active .theme-switch-thumb{transform:translateX(25px);background:#f8f9fa;box-shadow:0 2px 6px rgba(0,0,0,.3)}
.theme-switch-btn.active #sun-icon{opacity:0;transform:scale(.8) rotate(-180deg);color:#667eea}
.theme-switch-btn.active #moon-icon{opacity:1;transform:scale(1) rotate(0);color:#2c3e50}
.theme-switch-btn:hover .theme-switch-track{transform:translateY(-1px);box-shadow:0 4px 12px rgba(102,126,234,.5)}
.theme-switch-btn.active:hover .theme-switch-track{box-shadow:0 4px 12px rgba(44,62,80,.5)}
.theme-switch-btn:active .theme-switch-track{transform:translateY(0)}
.theme-switch-btn:active .theme-switch-thumb{transform:scale(.95)}
.theme-switch-btn.active:active .theme-switch-thumb{transform:translateX(25px) scale(.95)}
@media (max-width:768px){.theme-card{margin-left:5px;padding:6px 10px}
.theme-switch-track{width:45px;height:22px}
.theme-switch-thumb{width:18px;height:18px}
.theme-switch-btn.active .theme-switch-thumb{transform:translateX(23px)}
.theme-switch-thumb i{font-size:9px}
}
body{transition:background-color .3s ease,color .3s ease}
.lyear-layout-sidebar{transition:all .3s ease}
.lyear-layout-sidebar .sidebar-header{padding:32px 0}
.lyear-layout-sidebar:not(.sidebar-folded) .sidebar-logo{display:none}
.lyear-layout-sidebar.sidebar-folded .sidebar-text{display:none}
.lyear-layout-sidebar.sidebar-folded .sidebar-logo{display:inline-block;margin:0 auto}
.lyear-layout-sidebar:not(.sidebar-folded) .sidebar-text{display:inline-block;white-space:nowrap}
.sidebar-logo{max-height:30px;margin:0 auto}
.nav-subnav .mdi{display:none!important}
.topbar-right{margin:0;padding:0;display:flex;align-items:center;list-style:none}
.dropdown-profile{position:relative}
.user-avatar{width:30px!important;height:30px!important;border-radius:4px!important;object-fit:cover;margin-right:8px!important;border:none!important}
#user-name-link{display:flex;align-items:center;padding:6px 10px;color:#fff;text-decoration:none;border-radius:4px}
#user-name{margin-right:8px;color:#fff!important;white-space:nowrap;font-size:14px}
.dropdown-menu-right{right:0;left:auto;margin-top:4px;border-radius:4px;box-shadow:0 2px 8px rgba(0,0,0,.12);min-width:unset!important;width:auto!important;padding:2px 0}
.dropdown-menu-right li a{padding:8px 12px;display:flex;align-items:center;gap:8px;font-size:14px;width:100%;box-sizing:border-box}
.dropdown-menu-right .divider{margin:2px 0}

.dropdown-menu-right{
    border-radius:var(--radius-3)!important;
    border:1px solid rgba(15,23,42,.12)!important;
    box-shadow:0 10px 30px rgba(0,0,0,.12)!important;
    padding:10px!important;
    width:auto!important;
    min-width:unset!important;
    background:#fff!important;
}
.dropdown-menu-right li a{
    justify-content:flex-start!important;
    text-align:left!important;
    border-radius:var(--radius-3)!important;
    font-weight:800!important;
    background:transparent!important;
}
.dropdown-menu-right li a:hover{color:#2563eb!important;background:transparent!important}
.dropdown-menu-right .user-dropdown-header{padding:6px 6px 8px 6px}
.dropdown-menu-right .user-dropdown-header-inner{display:flex;align-items:center;gap:10px}
.dropdown-menu-right .user-dropdown-avatar{width:36px;height:36px;border-radius:var(--radius-3);object-fit:cover;flex-shrink:0}
.dropdown-menu-right .user-dropdown-meta{min-width:0;display:flex;flex-direction:column}
.dropdown-menu-right .user-dropdown-name{font-size:14px;font-weight:900;color:#0f172a;line-height:1.2;max-width:240px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.dropdown-menu-right .user-dropdown-account{font-size:12px;font-weight:700;color:#64748b;line-height:1.2;max-width:240px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.dropdown-menu-right .user-dropdown-item{padding:9px 10px;gap:10px}
.dropdown-menu-right .user-dropdown-item i{font-size:18px;opacity:.9}
.dropdown-menu-right .user-dropdown-item:hover{color:#2563eb!important}
.dropdown-menu-right .user-dropdown-danger{color:#b91c1c!important}
.dropdown-menu-right .user-dropdown-danger:hover{color:#991b1b!important;background:transparent!important}

#user-name-link{background:#fef3c7!important;border-radius:var(--radius-3)!important;display:flex!important;align-items:center!important;justify-content:center!important;height:48px!important;min-height:48px!important;padding:0 16px!important;box-shadow:0 3px 6px rgba(0,0,0,.10)!important;transition:background-color .2s ease,box-shadow .2s ease,color .2s ease!important;color:#92400e!important;border:1px solid rgba(146,64,14,.18)!important}
#user-name-link:hover{background:#fde68a!important;box-shadow:0 5px 10px rgba(0,0,0,.14)!important;color:#78350f!important}
#user-name-link{margin-right:0!important}
#user-name{font-size:14px!important;line-height:1!important;color:inherit!important}
#user-name-link .caret{border-top-color:currentColor!important}

.topbar-right{gap:8px!important}
.topbar-right li{margin-left:0!important;margin-right:0!important}

@media (max-width:768px){#user-name-link{height:40px!important;min-height:40px!important;padding:0 12px!important}#user-name{font-size:13px!important}}

html.iwk-theme-dark body{background:#2b2f36;color:#f3f4f6}
html.iwk-theme-dark .lyear-layout-sidebar{background:#2a2e35;border-right:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .lyear-layout-sidebar-scroll{background:#2a2e35}
html.iwk-theme-dark .sidebar-header{background:#2a2e35}
html.iwk-theme-dark .sidebar-footer{background:#2a2e35}
html.iwk-theme-dark .sidebar-footer-badge{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .logo-text{color:#f3f4f6;text-shadow:none}

html.iwk-theme-dark .sidebar-main .nav-drawer>li>a{color:#f3f4f6!important}
html.iwk-theme-dark .sidebar-main .nav-drawer>li>a:hover{background:rgba(255,255,255,.06)!important;color:#ffffff!important}
html.iwk-theme-dark .sidebar-main .nav-subnav{background:rgba(0,0,0,.08)!important}
html.iwk-theme-dark .sidebar-main .nav-subnav>li>a{color:#e5e7eb!important}
html.iwk-theme-dark .sidebar-main .nav-subnav>li>a:hover{background:rgba(255,255,255,.06)!important;color:#ffffff!important}

html.iwk-theme-dark .lyear-layout-header{background:#2a2e35;border-bottom:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .navbar{background:transparent!important}

html.iwk-theme-dark .top-notice-panel-inner{background:#343a43;border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .top-notice-panel-head{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .top-notice-panel-title{color:#ffffff}
html.iwk-theme-dark .top-notice-panel-search-input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .top-notice-panel-close{background:rgba(255,255,255,.12);color:#ffffff}
html.iwk-theme-dark .top-notice-item{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .top-notice-content{color:#f3f4f6}
html.iwk-theme-dark .top-notice-meta{color:#e5e7eb}

html.iwk-theme-dark .theme-config-panel-inner{background:#343a43;border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .theme-config-panel-head{background:#3a404a;border-bottom-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .theme-config-panel-title{color:#ffffff}
html.iwk-theme-dark .theme-config-panel-foot{background:#3a404a;border-top:1px solid rgba(255,255,255,.10)}
html.iwk-theme-dark .theme-config-panel-close{background:rgba(255,255,255,.12);color:#ffffff}
html.iwk-theme-dark .theme-config-panel-overlay{background:rgba(0,0,0,.40)}
html.iwk-theme-dark .theme-config-section{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.10)}
html.iwk-theme-dark .theme-config-section-title{color:#ffffff}
html.iwk-theme-dark .theme-config-chip{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff}
html.iwk-theme-dark .theme-config-chip.active{border-color:rgba(96,165,250,.65);background:rgba(96,165,250,.18);color:#dbeafe}
html.iwk-theme-dark .theme-config-btn{background:rgba(96,165,250,.22);color:#ffffff}
html.iwk-theme-dark .theme-config-btn:hover{background:rgba(96,165,250,.30)}
html.iwk-theme-dark .theme-config-btn.secondary{background:rgba(255,255,255,.12);color:#ffffff}
html.iwk-theme-dark .theme-config-btn.secondary:hover{background:rgba(255,255,255,.18)}

html.iwk-theme-dark .dropdown-menu-right{background:#343a43!important;border-color:rgba(255,255,255,.10)!important}
html.iwk-theme-dark .dropdown-menu-right li a{color:#ffffff!important}
html.iwk-theme-dark .dropdown-menu-right li a i{color:#ffffff!important;opacity:1!important}
html.iwk-theme-dark .dropdown-menu-right .user-dropdown-name{color:#ffffff!important}
html.iwk-theme-dark .dropdown-menu-right .user-dropdown-account{color:#e5e7eb!important}
html.iwk-theme-dark .dropdown-menu-right .divider{border-top:1px solid rgba(255,255,255,.12)!important}

html.iwk-theme-dark .color-1,
html.iwk-theme-dark .color-2,
html.iwk-theme-dark .color-3,
html.iwk-theme-dark .color-4,
html.iwk-theme-dark .color-5,
html.iwk-theme-dark .color-6,
html.iwk-theme-dark .color-7,
html.iwk-theme-dark .color-8{color:#ffffff!important}

 html.iwk-theme-dark .mt-nav-bar{background:#3a404a!important;border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .mt-wrapper{background:#2b2f36!important}
 html.iwk-theme-dark .mt-nav{background:transparent!important}
 html.iwk-theme-dark .mt-nav-panel{background:transparent!important}
 html.iwk-theme-dark .mt-nav-tools-left{background:transparent!important}
 html.iwk-theme-dark .mt-nav-tools-right{background:transparent!important}
 html.iwk-theme-dark .mt-nav-bar .mt-nav{background:#3a404a!important}
 html.iwk-theme-dark .mt-nav-bar .nav{background:transparent!important}
 html.iwk-theme-dark .mt-nav-bar .mt-nav .nav-tabs{border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .mt-nav-bar .nav>li>a{color:#ffffff!important}
 html.iwk-theme-dark .mt-nav-bar .nav>li>a:hover{background:rgba(255,255,255,.08)!important;color:#ffffff!important}
 html.iwk-theme-dark .mt-nav-bar .nav>li.active>a,
 html.iwk-theme-dark .mt-nav-bar .nav>li.active>a:focus,
 html.iwk-theme-dark .mt-nav-bar .nav>li.active>a:hover{background:#343a43!important;color:#ffffff!important;border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .mt-nav-bar .dropdown-menu{background:#343a43!important;border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .mt-nav-bar .dropdown-menu>li>a{color:#ffffff!important}
 html.iwk-theme-dark .mt-nav-bar .dropdown-menu>li>a:hover{background:rgba(255,255,255,.08)!important}
 html.iwk-theme-dark .mt-nav-bar .dropdown-menu .divider{background-color:rgba(255,255,255,.12)!important}

 html.iwk-tabnav-off .mt-nav-bar{display:none!important;height:0!important;min-height:0!important;padding:0!important;margin:0!important;border:0!important;overflow:hidden!important}
 html.iwk-tabnav-off .mt-tab-content{padding-top:0!important;margin-top:0!important}
 html.iwk-tabnav-off .mt-wrapper{padding-top:0!important;margin-top:0!important}
</style>
<link rel="stylesheet" href="../assets/css/modern-shell.css">
<script type="text/javascript" src="../assets/LightYear/js/jquery.min.js"></script>
<script type="text/javascript" src="../assets/LightYear/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../assets/LightYear/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="../assets/LightYear/js/bootstrap-multitabs/multitabs.js"></script>
<script type="text/javascript" src="../assets/LightYear/js/index.min.js"></script>
<script src="../assets/js/sy.js"></script>
<script src="../assets/js/axios.js"></script>
<?php if ($conf['sykg'] == 1) { ?>
<script type="text/javascript">
    watermark('禁止截图，截图封户', '昵称 : <?=$userrow['name'];?>', '账号:<?=$userrow['user'];?>');
</script>
<?php } ?>

<script>
$(document).ready(function() {
    $(document).off('click', '.lyear-aside-toggler');
    $('#sidebarToggler').on('click', function(event) {
        event.preventDefault();
        const isMobile = window.matchMedia('(max-width: 1024px)').matches;
        const $sidebar = $('.lyear-layout-sidebar');

        $sidebar.toggleClass('lyear-aside-open');
        $('body').toggleClass('lyear-layout-sidebar-close');

        if (!isMobile) {
            $sidebar.toggleClass('sidebar-folded');
            $('.lyear-mask-modal').remove();
            return;
        }

        if ($('.lyear-mask-modal').length === 0) {
            $('<div class="lyear-mask-modal"></div>').prependTo('.mg-shell');
        } else {
            $('.lyear-mask-modal').remove();
        }
    });
    $('#sidebarToggler').on('keydown', function(event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            $(this).trigger('click');
        }
    });

if (self !== top) {
    top.location.href = window.location.href;
}

    $('#fullscreen-btn').click(function() {
        const docEl = document.documentElement;
        const isFullscreen = document.fullscreenElement || 
                            document.webkitFullscreenElement || 
                            document.msFullscreenElement;
        
        if (!isFullscreen) {
            if (docEl.requestFullscreen) {
                docEl.requestFullscreen();
            } else if (docEl.webkitRequestFullscreen) {
                docEl.webkitRequestFullscreen();
            } else if (docEl.msRequestFullscreen) {
                docEl.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) {
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) {
                document.msExitFullscreen();
            }
        }
    });
});

(function () {
    let page = 1;
    const pageSize = 5;
    let hasMore = true;
    let allNoticesCache = null;
    let isSearching = false;
    let unreadCount = 0;

    const titleColors = [
        'color-1', 'color-2', 'color-3', 'color-4',
        'color-5', 'color-6', 'color-7', 'color-8'
    ];

    function ensurePanelOpen() {
        const $panel = $('#topNoticePanel');
        if (!$panel.hasClass('open')) {
            $panel.addClass('open').attr('aria-hidden', 'false');
        }
    }

    function closeUserDropdown() {
        const $dropdown = $('.dropdown-profile');
        if ($dropdown.length) {
            $dropdown.removeClass('open');
            $('#user-name-link').attr('aria-expanded', 'false');
        }
    }

    function openThemePanel() {
        const $panel = $('#themeConfigPanel');
        $panel.addClass('open').attr('aria-hidden', 'false');
    }

    function closeThemePanel() {
        const $panel = $('#themeConfigPanel');
        $panel.removeClass('open').attr('aria-hidden', 'true');
    }

    function closePanel() {
        $('#topNoticePanel').removeClass('open').attr('aria-hidden', 'true');
    }

    function getLoadingStyle() {
        try {
            const v = localStorage.getItem('iwk_loading_style');
            return v ? String(v) : 'pattern';
        } catch (e) {
            return 'pattern';
        }
    }

    function getProgressStyle() {
        try {
            const v = localStorage.getItem('iwk_progress_style');
            return v ? String(v) : 'bar';
        } catch (e) {
            return 'bar';
        }
    }

    function setLoadingStyle(style) {
        const s = (style === 'spinner') ? 'spinner' : 'pattern';
        try { localStorage.setItem('iwk_loading_style', s); } catch (e) {}
        if (typeof window.iwkSetLoadingStyle === 'function') {
            window.iwkSetLoadingStyle(s);
        }
    }

    function setProgressStyle(style) {
        const s = (style === 'ring') ? 'ring' : 'bar';
        try { localStorage.setItem('iwk_progress_style', s); } catch (e) {}

        try {
            window.dispatchEvent(new CustomEvent('iwkProgressStyleChanged', { detail: s }));
        } catch (e) {
            // ignore
        }

        try {
            const iframes = document.querySelectorAll('iframe');
            for (let i = 0; i < iframes.length; i++) {
                const w = iframes[i] && iframes[i].contentWindow;
                if (w && w.postMessage) {
                    w.postMessage({ type: 'iwk_progress_style', value: s }, window.location.origin);
                }
            }
        } catch (e) {
            // ignore
        }
    }

    function getThemeMode() {
        try {
            const v = localStorage.getItem('iwk_index_theme_mode');
            return v ? String(v) : 'light';
        } catch (e) {
            return 'light';
        }
    }

    function applyThemeToFrame(frame, isDark) {
        if (!frame) return;
        try {
            const doc = frame.contentDocument;
            if (doc && doc.documentElement) {
                doc.documentElement.classList.toggle('iwk-theme-dark', isDark);
                if (isDark) {
                    doc.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    doc.documentElement.removeAttribute('data-theme');
                }
                doc.documentElement.style.backgroundColor = isDark ? '#0d1421' : '';
                if (doc.body) {
                    doc.body.style.backgroundColor = isDark ? '#0d1421' : '';
                }
            }
        } catch (e) {
            // cross-origin iframe: ignore
        }
        try {
            if (frame.contentWindow && frame.contentWindow.postMessage) {
                frame.contentWindow.postMessage(
                    { type: 'iwk_theme_mode', mode: isDark ? 'dark' : 'light' },
                    window.location.origin
                );
            }
        } catch (e) {
            // ignore
        }
    }

    function bindThemeFrame(frame) {
        if (!frame || frame.__mgThemeBound) return;
        frame.__mgThemeBound = true;
        frame.addEventListener('load', function () {
            applyThemeToFrame(frame, getThemeMode() === 'dark');
        });
    }

    function syncThemeModeToFrames(mode) {
        const isDark = mode === 'dark';
        document.querySelectorAll('iframe').forEach(function (frame) {
            bindThemeFrame(frame);
            applyThemeToFrame(frame, isDark);
        });
    }

    function observeThemeFrames() {
        const host = document.getElementById('iframe-content') || document.body;
        if (!host || !window.MutationObserver) return;
        const observer = new MutationObserver(function () {
            syncThemeModeToFrames(getThemeMode());
        });
        observer.observe(host, { childList: true, subtree: true });
    }

    function applyThemeMode(mode) {
        const m = (mode === 'dark') ? 'dark' : 'light';
        try {
            document.documentElement.classList.toggle('iwk-theme-dark', m === 'dark');
            if (m === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
        } catch (e) {
            // ignore
        }
        syncThemeModeToFrames(m);
    }

    function setThemeMode(mode) {
        const m = (mode === 'dark') ? 'dark' : 'light';
        try { localStorage.setItem('iwk_index_theme_mode', m); } catch (e) {}
        applyThemeMode(m);
    }

    function getTabNavMode() {
        try {
            const v = localStorage.getItem('iwk_index_tabnav');
            return v ? String(v) : 'on';
        } catch (e) {
            return 'on';
        }
    }

    function applyTabNavMode(mode) {
        const m = (mode === 'off') ? 'off' : 'on';
        try {
            document.documentElement.classList.toggle('iwk-tabnav-off', m === 'off');
        } catch (e) {
            // ignore
        }

        // 兼容 multitabs 的绝对定位导航条：用 JS 立即隐藏/显示，避免残留覆盖
        try {
            const $bar = $('.mt-nav-bar');
            if ($bar && $bar.length) {
                $bar.toggle(m !== 'off');
            }

            const $wrap = $('.mt-wrapper');
            if ($wrap && $wrap.length) {
                $wrap.css({ paddingTop: '', marginTop: '' });
                if (m === 'off') {
                    $wrap.css({ paddingTop: '0', marginTop: '0' });
                }
            }

            const $content = $('.mt-tab-content');
            if ($content && $content.length) {
                $content.css({ paddingTop: '', marginTop: '' });
                if (m === 'off') {
                    $content.css({ paddingTop: '0', marginTop: '0' });
                } else {
                    // 关闭后再开启：multitabs 初始化时只计算一次 navHeight，这里需要重新计算恢复自适应
                    window.setTimeout(function () {
                        try {
                            const $b = $('.mt-nav-bar:visible');
                            if ($b && $b.length) {
                                const h = $b.outerHeight() || 0;
                                if (h > 0) {
                                    $('.mt-tab-content').css('paddingTop', h + 'px');
                                }
                            }

                            // 触发一次重排/resize，保证 iframe 容器高度更新
                            window.dispatchEvent(new Event('resize'));
                        } catch (e) {
                            // ignore
                        }
                    }, 0);
                }
            }
        } catch (e) {
            // ignore
        }
    }

    function setTabNavMode(mode) {
        const m = (mode === 'off') ? 'off' : 'on';
        try { localStorage.setItem('iwk_index_tabnav', m); } catch (e) {}
        applyTabNavMode(m);
    }

    function syncLoadingStyleUI() {
        const cur = getLoadingStyle();
        $('#themeLoadingStyleRow .theme-config-chip').each(function () {
            const s = $(this).data('loading-style');
            $(this).toggleClass('active', String(s) === String(cur));
        });
    }

    function syncProgressStyleUI() {
        const cur = getProgressStyle();
        $('#themeProgressStyleRow .theme-config-chip').each(function () {
            const s = $(this).data('progress-style');
            $(this).toggleClass('active', String(s) === String(cur));
        });
    }

    function syncThemeModeUI() {
        const cur = getThemeMode();
        $('#themeModeRow .theme-config-chip').each(function () {
            const s = $(this).data('theme-mode');
            $(this).toggleClass('active', String(s) === String(cur));
        });
    }

    function syncTabNavUI() {
        const cur = getTabNavMode();
        $('#themeTabNavRow .theme-config-chip').each(function () {
            const s = $(this).data('tabnav');
            $(this).toggleClass('active', String(s) === String(cur));
        });
    }

    function setLoading(loading) {
        $('#topNoticeLoading').toggle(!!loading);
    }

    function setEmpty(show, text) {
        if (typeof text === 'string') {
            $('#topNoticeEmpty').text(text);
        }
        $('#topNoticeEmpty').toggle(!!show);
    }

    function setMore(show) {
        $('#topNoticeLoadMore').toggle(!!show);
    }

    function formatContent(content) {
        let s = String(content || '');

        // 兼容：如果后端/历史数据把 HTML 存成了实体（例如 &lt;p&gt;），这里先解码再渲染
        // 注意：解码只会把实体还原为字符，不会执行脚本；后端已做 sanitize_html 过滤。
        try {
            if (s.indexOf('&lt;') !== -1 || s.indexOf('&gt;') !== -1 || s.indexOf('&amp;') !== -1 || s.indexOf('&#') !== -1) {
                const t = document.createElement('textarea');
                t.innerHTML = s;
                s = t.value;
            }
        } catch (e) {
            // ignore
        }

        s = s.replace(/【(.*?)】/g, '<strong>【$1】</strong>');
        s = s.replace(/重要提示：/g, '<strong>重要提示：</strong>');
        return s;
    }

    function renderNotices(notices) {
        const $list = $('#topNoticeList');
        $list.empty();

        // 只要进入渲染流程，就应关闭“加载中”提示
        setLoading(false);

        if (!notices || notices.length === 0) {
            setEmpty(true, '暂无公告');
            return;
        }

        setEmpty(false);

        const unread = [];
        const read = [];
        (notices || []).forEach(function (n) {
            if (n && (String(n.is_read) === '1' || n.is_read === 1)) {
                read.push(n);
            } else {
                unread.push(n);
            }
        });

        function renderSection(title, items, isReadSection) {
            const $sec = $('<div class="top-notice-section"></div>');
            const $title = $('<div class="top-notice-section-title"><span>' + title + '</span><span class="count">' + items.length + '</span></div>');
            $sec.append($title);
            if (!items.length) {
                $sec.append('<div class="top-notice-status" style="padding:10px 0;">暂无</div>');
                $list.append($sec);
                return;
            }
            items.forEach(function (notice, index) {
                const colorClass = titleColors[index % titleColors.length];
                const content = formatContent(notice && notice.content);
                const typeCls = (notice && notice.shenfen === '全站通知') ? 'type-global' : 'type-superior';
                const stickyCls = (notice && notice.zhiding) ? ' sticky' : '';
                const id = (notice && notice.id) ? notice.id : '';
                const $item = $(
                    '<div class="top-notice-item' + stickyCls + '">' 
                    + '<div class="top-notice-title ' + colorClass + '">' + (notice && notice.title ? notice.title : '') + '</div>'
                    + '<div class="top-notice-content">' + content + '</div>'
                    + '<div class="top-notice-meta">'
                    + '<span>' + (notice && notice.time ? notice.time : '') + '</span>'
                    + '<span class="top-notice-type ' + typeCls + '">' + (notice && notice.shenfen ? notice.shenfen : '') + '</span>'
                    + '</div>'
                    + (!isReadSection ? ('<div class="top-notice-actions"><button type="button" class="top-notice-mark-btn" data-id="' + id + '">已读</button></div>') : '')
                    + '</div>'
                );
                $sec.append($item);
            });
            $list.append($sec);
        }

        renderSection('未读', unread, false);
        renderSection('已读', read, true);
    }

    function applyPaging(all) {
        const endIndex = page * pageSize;
        const current = (all || []).slice(0, endIndex);
        hasMore = (all || []).length > endIndex;
        renderNotices(current);
        setMore(!isSearching && hasMore);
    }

    function fetchNotices() {
        isSearching = false;
        setLoading(true);
        setEmpty(false);
        setMore(false);

        axios.get('/apisub.php?act=showgonggao')
            .then(function (response) {
                setLoading(false);

                if (response.data && response.data.code === 1 && response.data.data) {
                    const all = response.data.data;
                    unreadCount = Number(response.data.unread_count || 0) || 0;
                    updateNoticeBadges(unreadCount);
                    all.sort(function (a, b) {
                        return ((b && b.zhiding) ? 1 : 0) - ((a && a.zhiding) ? 1 : 0);
                    });
                    allNoticesCache = all;
                    applyPaging(allNoticesCache);
                } else {
                    allNoticesCache = [];
                    renderNotices([]);
                    unreadCount = 0;
                    updateNoticeBadges(0);
                }
            })
            .catch(function () {
                setLoading(false);
                setEmpty(true, '加载失败，请刷新页面重试');
            });
    }

    function prefetchNoticeBadge() {
        axios.get('/apisub.php?act=showgonggao')
            .then(function (response) {
                if (response.data && response.data.code === 1 && response.data.data) {
                    const all = response.data.data;
                    unreadCount = Number(response.data.unread_count || 0) || 0;
                    updateNoticeBadges(unreadCount);
                    maybeShowUnreadToast(unreadCount);
                    all.sort(function (a, b) {
                        return ((b && b.zhiding) ? 1 : 0) - ((a && a.zhiding) ? 1 : 0);
                    });
                    allNoticesCache = all;
                } else {
                    unreadCount = 0;
                    updateNoticeBadges(0);
                }
            })
            .catch(function () {
                // 忽略：不影响页面使用
            });
    }

    function maybeShowUnreadToast(count) {
        const c = Number(count || 0) || 0;
        if (c <= 0) return;

        // 每个会话只弹出一次
        try {
            const key = 'iwk_unread_notice_toast_shown';
            if (sessionStorage.getItem(key) === '1') return;
            sessionStorage.setItem(key, '1');
        } catch (e) {
            // ignore
        }

        const text = '你好，你有' + c + '条未读的公告，请及时阅读';
        showTopToast(text);
    }

    function showTopToast(text) {
        try { $('#iwkTopToast').remove(); } catch (e) {}

        const $toast = $(
            '<div id="iwkTopToast" style="position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;padding:12px;">'
            + '<div id="iwkTopToastOverlay" style="position:absolute;inset:0;background:rgba(15,23,42,.35);"></div>'
            + '<div style="position:relative;max-width:520px;width:100%;background:rgba(254,242,242,1);border:1px solid rgba(185,28,28,.22);box-shadow:0 18px 60px rgba(0,0,0,.22);border-radius:14px;padding:16px 16px;">'
            + '<div style="min-width:0;">'
            + '<div style="font-size:15px;font-weight:900;color:#991b1b;line-height:1.35;word-break:break-word;text-align:center;">' + String(text || '') + '</div>'
            + '<div style="margin-top:12px;display:flex;justify-content:center;gap:10px;">'
            + '<button type="button" id="iwkTopToastView" style="height:34px;min-width:120px;padding:0 14px;border-radius:10px;border:1px solid rgba(185,28,28,.28);background:rgba(185,28,28,.12);color:#991b1b;font-size:13px;font-weight:900;cursor:pointer;">去查看</button>'
            + '<button type="button" id="iwkTopToastClose" style="height:34px;min-width:120px;padding:0 14px;border-radius:10px;border:1px solid rgba(185,28,28,.22);background:rgba(185,28,28,.06);color:#991b1b;font-size:13px;font-weight:900;cursor:pointer;">关闭</button>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
        );

        $('body').append($toast);

        $('#iwkTopToastClose').off('click').on('click', function () {
            $('#iwkTopToast').remove();
        });
        $('#iwkTopToastOverlay').off('click').on('click', function () {
            $('#iwkTopToast').remove();
        });
        $('#iwkTopToastView').off('click').on('click', function () {
            $('#iwkTopToast').remove();
            // 触发打开公告面板
            try { $('#topNoticeCard').trigger('click'); } catch (e) {}
        });

        // 自动消失（8秒）
        window.setTimeout(function () {
            try { $('#iwkTopToast').remove(); } catch (e) {}
        }, 8000);
    }

    function performSearch(keyword) {
        const kw = String(keyword || '').trim();
        if (!kw) {
            // 输入为空时：恢复全部公告
            page = 1;
            hasMore = true;
            fetchNotices();
            return;
        }

        isSearching = true;
        setLoading(true);
        setEmpty(false);
        setMore(false);

        axios.get('/apisub.php?act=searchgonggao&keyword=' + encodeURIComponent(kw))
            .then(function (response) {
                setLoading(false);

                if (response.data && response.data.code === 1 && response.data.data) {
                    const list = response.data.data;
                    unreadCount = Number(response.data.unread_count || 0) || 0;
                    updateNoticeBadges(unreadCount);
                    if (!list || list.length === 0) {
                        setEmpty(true, '未找到匹配的公告');
                        $('#topNoticeList').empty();
                    } else {
                        renderNotices(list);
                    }
                } else {
                    setEmpty(true, '搜索失败，请重试');
                }
            })
            .catch(function () {
                setLoading(false);
                setEmpty(true, '搜索失败，请重试');
            });
    }

    function updateNoticeBadges(count) {
        const c = Number(count || 0) || 0;
        const $bell = $('#topNoticeCard .notice-badge');
        if (c > 0) {
            if ($bell.length) {
                $bell.text(c).attr('title', '您有' + c + '条未读通知');
            }
            if (!$bell.length) {
                $('#topNoticeCard').append('<span class="notice-badge" title="您有' + c + '条未读通知">' + c + '</span>');
            }
        } else {
            $('#topNoticeCard .notice-badge').remove();
        }
    }

    function bindInlineSearch() {
        $('#topNoticeSearchBtn').off('click').on('click', function () {
            const kw = $('#topNoticeSearchInput').val();
            ensurePanelOpen();
            performSearch(kw);
        });

        $('#topNoticeSearchInput').off('keypress').on('keypress', function (e) {
            if (e.key === 'Enter') {
                $('#topNoticeSearchBtn').click();
            }
        });
    }

    $('#topNoticeCard').off('click').on('click', function () {
        const $panel = $('#topNoticePanel');
        if ($panel.hasClass('open')) {
            closePanel();
            return;
        }

        // 与顶部用户下拉互斥：展开公告时先收起用户下拉
        closeUserDropdown();
        ensurePanelOpen();
        // 让面板从铃铛按钮下方“下拉”出来，不占用页面布局
        const rect = document.getElementById('topNoticeCard').getBoundingClientRect();
        const viewportW = window.innerWidth || document.documentElement.clientWidth;
        const panelW = Math.min(380, viewportW - 24);
        const left = Math.max(12, Math.min(rect.right - panelW, viewportW - panelW - 12));
        const top = rect.bottom + 8;
        $panel.css({left: left + 'px', top: top + 'px'});

        page = 1;
        hasMore = true;
        if (!allNoticesCache) {
            fetchNotices();
        } else {
            // 已预取缓存：直接渲染
            isSearching = false;
            setEmpty(false);
            setLoading(false);
            applyPaging(allNoticesCache);
        }
    });

    $('#topNoticeClose').on('click', function () {
        closePanel();
    });

    // 主题配置：与公告面板/用户下拉互斥
    $(document).off('click.themePanel', '#theme-config-btn').on('click.themePanel', '#theme-config-btn', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        if (e && e.stopImmediatePropagation) e.stopImmediatePropagation();
        closePanel();
        closeUserDropdown();
        openThemePanel();
        syncThemeModeUI();
        syncTabNavUI();
        syncLoadingStyleUI();
        syncProgressStyleUI();
    });

    $(document).off('click.themePanel', '#themeConfigClose, #themeConfigCancel, #themeConfigOverlay').on('click.themePanel', '#themeConfigClose, #themeConfigCancel, #themeConfigOverlay', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        closeThemePanel();
    });

    $(document).off('keydown.themePanel').on('keydown.themePanel', function (e) {
        if (e.key === 'Escape') {
            closeThemePanel();
        }
    });

    $(document).off('click.loadingStyle', '#themeLoadingStyleRow .theme-config-chip').on('click.loadingStyle', '#themeLoadingStyleRow .theme-config-chip', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const style = $(this).data('loading-style');
        setLoadingStyle(style);
        syncLoadingStyleUI();
    });

    $(document).off('click.progressStyle', '#themeProgressStyleRow .theme-config-chip').on('click.progressStyle', '#themeProgressStyleRow .theme-config-chip', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const style = $(this).data('progress-style');
        setProgressStyle(style);
        syncProgressStyleUI();
    });

    $(document).off('click.themeMode', '#themeModeRow .theme-config-chip').on('click.themeMode', '#themeModeRow .theme-config-chip', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const mode = $(this).data('theme-mode');
        setThemeMode(mode);
        syncThemeModeUI();
    });

    $(document).off('click.tabNavMode', '#themeTabNavRow .theme-config-chip').on('click.tabNavMode', '#themeTabNavRow .theme-config-chip', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const mode = $(this).data('tabnav');
        setTabNavMode(mode);
        syncTabNavUI();
    });

    $(document).off('click.themeSave', '#themeConfigSave').on('click.themeSave', '#themeConfigSave', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        // 保存时也广播一次，确保已打开的页面立即更新
        try { setProgressStyle(getProgressStyle()); } catch (e) {}
        closeThemePanel();
    });

    // 与公告面板互斥：展开用户下拉时先收起公告
    $('#user-name-link').off('click.topNotice').on('click.topNotice', function () {
        const $panel = $('#topNoticePanel');
        if ($panel.hasClass('open')) {
            closePanel();
        }

        // 与主题配置面板互斥
        closeThemePanel();

        // 下拉菜单宽度与个人卡片一致
        const $trigger = $(this);
        window.setTimeout(function () {
            const w = $trigger.outerWidth();
            const $menu = $('.dropdown-profile.open .dropdown-menu-right');
            if ($menu.length && w) {
                $menu.css({ width: w + 'px', minWidth: w + 'px' });
            }
        }, 0);
    });

    $('#topNoticeLoadMore').on('click', function () {
        if (isSearching) return;
        if (!hasMore) return;
        page++;
        applyPaging(allNoticesCache || []);
    });

    $(document).off('click.noticeRead', '.top-notice-mark-btn').on('click.noticeRead', '.top-notice-mark-btn', function (e) {
        if (e && e.preventDefault) e.preventDefault();
        const $btn = $(this);
        const id = $btn.data('id');
        if (!id) return;
        $btn.prop('disabled', true).text('处理中');
        axios.post('/apisub.php?act=markgonggao_read', {id: String(id)})
            .then(function (resp) {
                if (resp && resp.data && resp.data.code === 1) {
                    page = 1;
                    hasMore = true;
                    allNoticesCache = null;
                    fetchNotices();
                } else {
                    $btn.prop('disabled', false).text('已读');
                }
            })
            .catch(function () {
                $btn.prop('disabled', false).text('已读');
            });
    });

    bindInlineSearch();
    // 页面进入时就展示未读红点（不自动弹出公告面板）
    prefetchNoticeBadge();

    // 初始化：进入页面立即应用主题（仅 index 生效）
    try { observeThemeFrames(); } catch (e) {}
    try { applyThemeMode(getThemeMode()); } catch (e) {}

    // 初始化：标签页导航显示/隐藏（仅 index 生效）
    try { applyTabNavMode(getTabNavMode()); } catch (e) {}
})();
</script>
<script type="text/javascript" src="../assets/js/id.js"></script>
</body>
</html>
