/*
 * IWK 全站 Loading（加载图标）组件
 *
 * 【用途】
 * - 进入页面时先显示一个全屏 Loading 覆盖层。
 * - 当页面资源加载完成（window.load）后自动隐藏。
 * - 支持在主题配置里切换 Loading 样式（localStorage: iwk_loading_style）。
 *
 * 【格式规范 / 扩展规范】
 * 1) 样式名（style）必须是字符串，建议小写字母：例如 "spinner"、"dots"。
 * 2) 每个样式需要在 applyStyle() 内处理：
 *    - 当 style 命中时，为 #iwkLoader 设置对应 class，并填充对应 DOM 结构（如需要）。
 * 3) 你新增样式时，需要同时做三件事：
 *    - (A) 在 applyStyle() 中新增一个分支（if/else），并设置 loader 的 className/innerHTML。
 *    - (B) 在 CSS（iwk-loading.css 或者你的主题 CSS）里补齐该样式用到的 class。
 *    - (C) 在主题配置面板的按钮上加 data-loading-style="你的样式名"。
 *
 * 【对外接口】
 * - window.iwkSetLoadingStyle(style)
 *   保存 style 到 localStorage，并立即重新渲染 Loading 图标。
 *
 * 【注意】
 * - 本文件不依赖 jQuery。
 * - 若你把 overlay 的 HTML 结构改名，请同步修改 init() 里的元素 ID。
 */

(function () {
  function safeGetStyle() {
    try {
      var v = localStorage.getItem('iwk_loading_style');
      return v ? String(v) : 'spinner';
    } catch (e) {
      return 'spinner';
    }
  }

  function safeSetStyle(style) {
    try {
      localStorage.setItem('iwk_loading_style', style);
    } catch (e) {}
  }

  function init() {
    var overlay = document.getElementById('iwkLoadingOverlay');
    var loader = document.getElementById('iwkLoader');
    if (!overlay || !loader) return;

    function applyStyle() {
      var s = safeGetStyle() || 'pattern';
      if (s !== 'pattern' && s !== 'spinner') s = 'pattern';

      document.documentElement.setAttribute('data-loading-style', s);
      overlay.setAttribute('data-loading-style', s);
      loader.innerHTML = '';

      if (s === 'spinner') {
        loader.className = 'iwk-loader iwk-loader--spinner';
      } else {
        loader.className = 'iwk-loader iwk-loader--pattern';
        loader.innerHTML = ''
          + '<div class="loader">'
          + '  <div class="pattern-1"><div class="pattern-1-shade"></div></div>'
          + '  <div class="pattern-2"></div>'
          + '</div>';
      }
    }

    function hideOverlay() {
      if (!overlay.classList.contains('is-active')) return;
      overlay.classList.remove('is-active');
      overlay.setAttribute('aria-hidden', 'true');
    }

    applyStyle();

    window.iwkSetLoadingStyle = function (style) {
      var s = (style === 'spinner') ? 'spinner' : 'pattern';
      safeSetStyle(s);
      applyStyle();
    };

    if (document.readyState === 'complete') {
      setTimeout(hideOverlay, 0);
    } else {
      window.addEventListener('load', function () {
        setTimeout(hideOverlay, 60);
      }, { once: true });

      // 兜底：避免资源卡死导致一直遮住页面
      setTimeout(hideOverlay, 8000);
    }
  }

  // 尽量早初始化
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
