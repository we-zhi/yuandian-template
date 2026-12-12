<?php
$title = '组件总览';
?>
<!doctype html>
<html lang="zh">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?=$title?></title>
  <link rel="stylesheet" href="../assets/css/components_showcase.css" />
</head>
<body>
  <header class="cs-topbar">
    <div class="cs-container cs-topbar__inner">
      <div class="cs-topbar__title">
        <div class="cs-title">组件总览</div>
      </div>
      <div class="cs-topbar__actions">
        <a class="cs-btn cs-btn--ghost" href="./">返回首页</a>
        <button class="cs-btn" type="button" data-theme-toggle="1">页剪模式</button>
        <button class="cs-btn" type="button" data-toast="welcome">欢迎回来提示</button>
        <button class="cs-btn cs-btn--primary" type="button" data-open="#demoModal">打开示例弹窗</button>
      </div>
    </div>
  </header>

  <div class="cs-toast-container" id="csToastContainer" aria-live="polite" aria-atomic="true"></div>

  <main class="cs-container cs-main">
    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">导航 / 面包屑 / 标签</h2>
        <p class="cs-card__desc">常见信息展示组件</p>
      </div>
      <div class="cs-card__body">
        <nav class="cs-breadcrumb" aria-label="breadcrumb">
          <span class="cs-breadcrumb__item"><a href="#">首页</a></span>
          <span class="cs-breadcrumb__sep">/</span>
          <span class="cs-breadcrumb__item"><a href="#">系统</a></span>
          <span class="cs-breadcrumb__sep">/</span>
          <span class="cs-breadcrumb__item" aria-current="page">组件总览</span>
        </nav>

        <div class="cs-row">
          <span class="cs-badge cs-badge--neutral">默认</span>
          <span class="cs-badge cs-badge--primary">Primary</span>
          <span class="cs-badge cs-badge--success">Success</span>
          <span class="cs-badge cs-badge--warning">Warning</span>
          <span class="cs-badge cs-badge--danger">Danger</span>
        </div>

        <div class="cs-tabs" role="tablist" aria-label="demo tabs">
          <button class="cs-tab is-active" type="button" data-tab="tab-a">Tab A</button>
          <button class="cs-tab" type="button" data-tab="tab-b">Tab B</button>
          <button class="cs-tab" type="button" data-tab="tab-c">Tab C</button>
        </div>
        <div class="cs-tabpanels">
          <div class="cs-tabpanel is-active" id="tab-a">这是 Tab A 内容。</div>
          <div class="cs-tabpanel" id="tab-b">这是 Tab B 内容。</div>
          <div class="cs-tabpanel" id="tab-c">这是 Tab C 内容。</div>
        </div>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">侧边栏 / 滚动条</h2>
        <p class="cs-card__desc">模拟后台左侧菜单，展示滚动条样式</p>
      </div>
      <div class="cs-card__body">
        <div class="cs-sidebar-demo">
          <aside class="cs-sidebar">
            <div class="cs-sidebar__header">菜单</div>
            <div class="cs-sidebar__body">
              <div class="cs-menu">
                <div class="cs-menu__item is-active" role="button" tabindex="0"><span>仪表盘</span><span class="cs-menu__badge">99+</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>订单管理</span><span class="cs-menu__badge">12</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>用户列表</span><span class="cs-menu__badge">3</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>工单系统</span><span class="cs-menu__badge">7</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>菜单管理</span><span class="cs-menu__badge">1</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>分类管理</span><span class="cs-menu__badge">0</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>日志中心</span><span class="cs-menu__badge">18</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>接口配置</span><span class="cs-menu__badge">2</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>系统设置</span><span class="cs-menu__badge">5</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>公告管理</span><span class="cs-menu__badge">1</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>支付配置</span><span class="cs-menu__badge">4</span></div>
                <div class="cs-menu__item" role="button" tabindex="0"><span>更多功能</span><span class="cs-menu__badge">6</span></div>
              </div>
            </div>
          </aside>
          <div class="cs-content-box">
            <p class="cs-p">右侧内容区域示例。侧边栏固定高度可滚动，用来观察滚动条样式是否符合你的预期。</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">提示 / 警告 / 空状态</h2>
        <p class="cs-card__desc">alert、notice、empty</p>
      </div>
      <div class="cs-card__body">
        <div class="cs-alert cs-alert--info">
          <div class="cs-alert__title">信息提示</div>
          <div class="cs-alert__content">这是一个信息提示，用来展示普通说明。</div>
        </div>
        <div class="cs-alert cs-alert--success">
          <div class="cs-alert__title">成功提示</div>
          <div class="cs-alert__content">操作成功后的反馈。</div>
        </div>
        <div class="cs-alert cs-alert--warning">
          <div class="cs-alert__title">警告提示</div>
          <div class="cs-alert__content">需要用户注意的内容。</div>
        </div>
        <div class="cs-alert cs-alert--danger">
          <div class="cs-alert__title">危险提示</div>
          <div class="cs-alert__content">错误/高风险操作提醒。</div>
        </div>

        <div class="cs-empty">
          <div class="cs-empty__title">暂无数据</div>
          <div class="cs-empty__desc">当列表为空时的展示样式。</div>
          <div class="cs-empty__actions">
            <button class="cs-btn cs-btn--primary" type="button">新增</button>
            <button class="cs-btn" type="button">刷新</button>
          </div>
        </div>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">按钮</h2>
        <p class="cs-card__desc">不同语义、尺寸、禁用、图标按钮</p>
      </div>
      <div class="cs-card__body">
        <div class="cs-row cs-row--wrap">
          <button class="cs-btn" type="button">默认</button>
          <button class="cs-btn cs-btn--primary" type="button">Primary</button>
          <button class="cs-btn cs-btn--success" type="button">Success</button>
          <button class="cs-btn cs-btn--warning" type="button">Warning</button>
          <button class="cs-btn cs-btn--danger" type="button">Danger</button>
          <button class="cs-btn cs-btn--ghost" type="button">Ghost</button>
          <button class="cs-btn" type="button" disabled>Disabled</button>
        </div>

        <div class="cs-row cs-row--wrap">
          <button class="cs-btn cs-btn--sm" type="button">Small</button>
          <button class="cs-btn" type="button">Medium</button>
          <button class="cs-btn cs-btn--lg" type="button">Large</button>
          <button class="cs-btn cs-btn--icon" type="button" aria-label="icon">
            <span class="cs-icon" aria-hidden="true">＋</span>
          </button>
        </div>

        <div class="cs-row cs-row--wrap">
          <div class="cs-btn-group" role="group" aria-label="button group">
            <button class="cs-btn" type="button">左</button>
            <button class="cs-btn" type="button">中</button>
            <button class="cs-btn" type="button">右</button>
          </div>
        </div>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">表单</h2>
        <p class="cs-card__desc">输入框、下拉、开关、单选/多选、textarea、校验提示</p>
      </div>
      <div class="cs-card__body">
        <form class="cs-form" action="#" method="post" onsubmit="return false;">
          <div class="cs-grid">
            <div class="cs-field">
              <label class="cs-label" for="f_text">文本</label>
              <input class="cs-input" id="f_text" type="text" placeholder="请输入..." />
              <div class="cs-help">帮助文本：说明输入规则</div>
            </div>

            <div class="cs-field">
              <label class="cs-label" for="f_number">数字</label>
              <input class="cs-input" id="f_number" type="number" placeholder="0" />
              <div class="cs-help cs-help--danger">错误提示：数字不合法</div>
            </div>

            <div class="cs-field">
              <label class="cs-label" for="f_select">下拉选择</label>
              <select class="cs-select" id="f_select">
                <option value="">请选择</option>
                <option value="a">选项 A</option>
                <option value="b">选项 B</option>
              </select>
            </div>

            <div class="cs-field">
              <label class="cs-label" for="f_search">搜索框（带按钮）</label>
              <div class="cs-input-group">
                <input class="cs-input" id="f_search" type="text" placeholder="关键词..." />
                <button class="cs-btn cs-btn--primary" type="button">搜索</button>
              </div>
            </div>

            <div class="cs-field">
              <div class="cs-label">单选</div>
              <label class="cs-check">
                <input type="radio" name="r" checked />
                <span>选项 1</span>
              </label>
              <label class="cs-check">
                <input type="radio" name="r" />
                <span>选项 2</span>
              </label>
            </div>

            <div class="cs-field">
              <div class="cs-label">多选</div>
              <label class="cs-check">
                <input type="checkbox" checked />
                <span>功能 A</span>
              </label>
              <label class="cs-check">
                <input type="checkbox" />
                <span>功能 B</span>
              </label>
            </div>

            <div class="cs-field cs-field--full">
              <label class="cs-label" for="f_textarea">多行文本</label>
              <textarea class="cs-textarea" id="f_textarea" rows="4" placeholder="请输入...\n支持换行"></textarea>
            </div>

            <div class="cs-field cs-field--full">
              <div class="cs-row cs-row--wrap">
                <button class="cs-btn cs-btn--primary" type="button">提交</button>
                <button class="cs-btn" type="button">重置</button>
                <button class="cs-btn cs-btn--danger" type="button">删除</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">表格 / 列表</h2>
        <p class="cs-card__desc">含操作列、状态、hover、滚动容器</p>
      </div>
      <div class="cs-card__body">
        <div class="cs-table-scroll" role="region" aria-label="table scroll">
          <table class="cs-table">
            <thead>
              <tr>
                <th style="width:52px;"><input type="checkbox" aria-label="select all" /></th>
                <th>订单ID</th>
                <th>用户</th>
                <th>状态</th>
                <th>金额</th>
                <th>时间</th>
                <th style="width:220px;">操作</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><input type="checkbox" aria-label="select row" /></td>
                <td class="cs-mono">#10001</td>
                <td>user_a</td>
                <td><span class="cs-badge cs-badge--success">已完成</span></td>
                <td class="cs-mono">9.99</td>
                <td class="cs-mono">2025-12-30 23:10</td>
                <td>
                  <div class="cs-row">
                    <button class="cs-btn cs-btn--sm" type="button">详情</button>
                    <button class="cs-btn cs-btn--sm cs-btn--primary" type="button">编辑</button>
                    <button class="cs-btn cs-btn--sm cs-btn--danger" type="button">删除</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><input type="checkbox" aria-label="select row" /></td>
                <td class="cs-mono">#10002</td>
                <td>user_b</td>
                <td><span class="cs-badge cs-badge--warning">待处理</span></td>
                <td class="cs-mono">19.90</td>
                <td class="cs-mono">2025-12-30 23:11</td>
                <td>
                  <div class="cs-row">
                    <button class="cs-btn cs-btn--sm" type="button">详情</button>
                    <button class="cs-btn cs-btn--sm cs-btn--primary" type="button">编辑</button>
                    <button class="cs-btn cs-btn--sm cs-btn--danger" type="button">删除</button>
                  </div>
                </td>
              </tr>
              <tr>
                <td><input type="checkbox" aria-label="select row" /></td>
                <td class="cs-mono">#10003</td>
                <td>user_c</td>
                <td><span class="cs-badge cs-badge--danger">异常</span></td>
                <td class="cs-mono">0.00</td>
                <td class="cs-mono">2025-12-30 23:12</td>
                <td>
                  <div class="cs-row">
                    <button class="cs-btn cs-btn--sm" type="button">详情</button>
                    <button class="cs-btn cs-btn--sm cs-btn--primary" type="button">编辑</button>
                    <button class="cs-btn cs-btn--sm cs-btn--danger" type="button">删除</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="cs-pagination">
          <div class="cs-pagination__info">共 123 条</div>
          <div class="cs-pagination__controls">
            <button class="cs-btn cs-btn--sm" type="button" disabled>上一页</button>
            <button class="cs-btn cs-btn--sm is-active" type="button">1</button>
            <button class="cs-btn cs-btn--sm" type="button">2</button>
            <button class="cs-btn cs-btn--sm" type="button">3</button>
            <span class="cs-pagination__ellipsis">…</span>
            <button class="cs-btn cs-btn--sm" type="button">13</button>
            <button class="cs-btn cs-btn--sm" type="button">下一页</button>
          </div>
        </div>
      </div>
    </section>

    <section class="cs-card">
      <div class="cs-card__header">
        <h2 class="cs-card__title">弹窗 / 对话框</h2>
        <p class="cs-card__desc">用于替代 layer / el-dialog 的基础demo（纯HTML+CSS+JS）</p>
      </div>
      <div class="cs-card__body">
        <div class="cs-row cs-row--wrap">
          <button class="cs-btn cs-btn--primary" type="button" data-open="#demoModal">打开弹窗</button>
          <button class="cs-btn" type="button" data-open="#confirmModal">打开确认弹窗</button>
        </div>
      </div>
    </section>
  </main>

  <div class="cs-modal" id="demoModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="demo modal">
    <div class="cs-modal__backdrop" data-close="#demoModal"></div>
    <div class="cs-modal__panel">
      <div class="cs-modal__header">
        <div class="cs-modal__title">示例弹窗</div>
        <button class="cs-btn cs-btn--icon" type="button" aria-label="close" data-close="#demoModal">
          <span class="cs-icon" aria-hidden="true">×</span>
        </button>
      </div>
      <div class="cs-modal__body">
        <p class="cs-p">这是一个最小可用的弹窗组件（不依赖 ElementUI / layer）。</p>
        <div class="cs-field">
          <label class="cs-label" for="m_input">输入框</label>
          <input class="cs-input" id="m_input" type="text" placeholder="在弹窗里输入..." />
        </div>
      </div>
      <div class="cs-modal__footer">
        <button class="cs-btn" type="button" data-close="#demoModal">取消</button>
        <button class="cs-btn" type="button" data-close="#demoModal">确定</button>
      </div>
    </div>
  </div>

  <div class="cs-modal" id="confirmModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="confirm modal">
    <div class="cs-modal__backdrop" data-close="#confirmModal"></div>
    <div class="cs-modal__panel">
      <div class="cs-modal__header">
        <div class="cs-modal__title">确认操作</div>
        <button class="cs-btn cs-btn--icon" type="button" aria-label="close" data-close="#confirmModal">
          <span class="cs-icon" aria-hidden="true">×</span>
        </button>
      </div>
      <div class="cs-modal__body">
        <p class="cs-p">确定要执行此操作吗？该操作不可恢复。</p>
      </div>
      <div class="cs-modal__footer">
        <button class="cs-btn" type="button" data-close="#confirmModal">取消</button>
        <button class="cs-btn" type="button" data-close="#confirmModal">确定删除</button>
      </div>
    </div>
  </div>

  <script>
    (function(){
      function qs(sel, root){ return (root||document).querySelector(sel); }
      function qsa(sel, root){ return Array.prototype.slice.call((root||document).querySelectorAll(sel)); }

      function applyTheme(mode){
        var isDark = (mode === 'dark');
        try {
          if(isDark){
            document.documentElement.setAttribute('data-theme','dark');
          } else {
            document.documentElement.removeAttribute('data-theme');
          }
        } catch(e){}
      }

      function getThemeMode(){
        try {
          return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        } catch(e) {
          return 'light';
        }
      }

      function createThemeWipeOverlay(nextMode){
        var el = document.createElement('div');
        el.className = 'cs-theme-wipe is-enter';
        el.style.background = (nextMode === 'dark') ? '#2b2f36' : '#f5f6f8';
        document.body.appendChild(el);
        return el;
      }

      try {
        applyTheme(localStorage.getItem('cs_theme_mode'));
      } catch(e) {}

      function openModal(sel){
        var el = qs(sel);
        if(!el) return;
        el.classList.add('is-open');
        el.setAttribute('aria-hidden','false');
        var first = el.querySelector('.cs-modal__body input, .cs-modal__body select, .cs-modal__body textarea, .cs-modal__footer button');
        if(!first) first = el.querySelector('input,select,textarea,button');
        if(first) { try { first.focus(); } catch(e){} }
      }
      function closeModal(sel){
        var el = qs(sel);
        if(!el) return;
        el.classList.remove('is-open');
        el.setAttribute('aria-hidden','true');
      }

      document.addEventListener('click', function(e){
        var openBtn = e.target.closest('[data-open]');
        if(openBtn){
          e.preventDefault();
          openModal(openBtn.getAttribute('data-open'));
          return;
        }
        var closeBtn = e.target.closest('[data-close]');
        if(closeBtn){
          e.preventDefault();
          closeModal(closeBtn.getAttribute('data-close'));
        }
      });

      document.addEventListener('keydown', function(e){
        if(e.key !== 'Escape') return;
        qsa('.cs-modal.is-open').forEach(function(m){
          closeModal('#' + m.id);
        });
      });

      document.addEventListener('click', function(e){
        var btn = e.target.closest('[data-theme-toggle]');
        if(!btn) return;
        var cur = getThemeMode();
        var next = (cur === 'dark') ? 'light' : 'dark';

        var overlay = createThemeWipeOverlay(next);

        window.setTimeout(function(){
          applyTheme(next);
          try { localStorage.setItem('cs_theme_mode', next); } catch(e3) {}
        }, 180);

        window.setTimeout(function(){
          try { overlay.classList.add('is-exit'); } catch(e4) {}
          window.setTimeout(function(){
            try { overlay.remove(); } catch(e5) { try { document.body.removeChild(overlay); } catch(e6) {} }
          }, 180);
        }, 520);
      });

      function toastHtml(type, title, desc){
        var t = String(type || 'info');
        var safeTitle = String(title || '提示');
        var safeDesc = String(desc || '');
        return (
          '<div class="cs-toast cs-toast--' + t + '" role="status">' +
            '<div class="cs-toast__dot" aria-hidden="true"></div>' +
            '<div class="cs-toast__content">' +
              '<p class="cs-toast__title">' + safeTitle + '</p>' +
              (safeDesc ? '<p class="cs-toast__desc">' + safeDesc + '</p>' : '') +
            '</div>' +
            '<div class="cs-toast__close">' +
              '<button class="cs-btn cs-btn--icon cs-btn--sm" type="button" aria-label="close toast" data-toast-close="1">' +
                '<span class="cs-icon" aria-hidden="true">×</span>' +
              '</button>' +
            '</div>' +
          '</div>'
        );
      }

      function showToast(opts){
        var c = qs('#csToastContainer');
        if(!c) return;
        var type = (opts && opts.type) || 'info';
        var title = (opts && opts.title) || '提示';
        var desc = (opts && opts.desc) || '';
        var duration = (opts && typeof opts.duration === 'number') ? opts.duration : 2200;

        var wrap = document.createElement('div');
        wrap.innerHTML = toastHtml(type, title, desc);
        var toast = wrap.firstChild;
        c.appendChild(toast);

        var timer = null;
        function remove(){
          if(timer) { clearTimeout(timer); timer = null; }
          try { toast.remove(); } catch(e){ try{ c.removeChild(toast); }catch(e2){} }
        }

        toast.addEventListener('click', function(e){
          var btn = e.target.closest('[data-toast-close]');
          if(btn){
            e.preventDefault();
            remove();
          }
        });

        if(duration > 0){
          timer = setTimeout(remove, duration);
        }
      }

      document.addEventListener('click', function(e){
        var tab = e.target.closest('.cs-tab');
        if(!tab) return;
        var id = tab.getAttribute('data-tab');
        if(!id) return;
        qsa('.cs-tab').forEach(function(t){ t.classList.remove('is-active'); });
        tab.classList.add('is-active');
        qsa('.cs-tabpanel').forEach(function(p){ p.classList.remove('is-active'); });
        var panel = qs('#'+id);
        if(panel) panel.classList.add('is-active');
      });

      document.addEventListener('click', function(e){
        var btn = e.target.closest('[data-toast]');
        if(!btn) return;
        var kind = btn.getAttribute('data-toast');
        if(kind === 'welcome'){
          showToast({type:'success', title:'欢迎回来', desc:'登录状态正常，可以开始操作。', duration: 2400});
        } else {
          showToast({type:'info', title:'提示', desc:'这是一条页面提示。', duration: 2200});
        }
      });

      showToast({type:'success', title:'欢迎回来', desc:'这是页面级提示弹窗（Toast）示例。', duration: 2400});
    })();
  </script>
</body>
</html>
