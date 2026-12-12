(function () {
  var globalObj = typeof window !== 'undefined' ? window : null;
  if (!globalObj) return;

  var state = {
    enabled: false,
    timers: [],
    handlers: {}
  };

  function isDebugMode() {
    return !!globalObj.__DEBUG_MODE__;
  }

  function onContextMenu(e) {
    if (!state.enabled) return;
    if (isDebugMode()) return;
    if (!e) e = globalObj.event;
    if (e && typeof e.preventDefault === 'function') e.preventDefault();
    if (e) e.returnValue = false;
    return false;
  }

  function onKeyDown(e) {
    if (!state.enabled) return;
    if (isDebugMode()) return;
    e = e || globalObj.event;
    if (!e) return;

    var key = e.key || '';
    var code = e.keyCode || e.which;

    if (code === 123 || key === 'F12') {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      e.returnValue = false;
      return false;
    }

    if (e.ctrlKey && e.shiftKey && (key === 'I' || key === 'i' || code === 73)) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      e.returnValue = false;
      return false;
    }

    if (e.ctrlKey && e.shiftKey && (key === 'J' || key === 'j' || code === 74)) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      e.returnValue = false;
      return false;
    }

    if (e.ctrlKey && (key === 'U' || key === 'u' || code === 85)) {
      if (typeof e.preventDefault === 'function') e.preventDefault();
      e.returnValue = false;
      return false;
    }
  }

  function safeRedirectBlank() {
    try {
      globalObj.open('about:blank', '_self');
    } catch (err) {
      try {
        var a = document.createElement('button');
        a.onclick = function () {
          globalObj.open('about:blank', '_self');
        };
        a.click();
      } catch (e) {
      }
    }
  }

  function startDevtoolsDetect() {
    if (isDebugMode()) return;

    var userAgent = navigator.userAgent || '';
    if (userAgent.indexOf('Firefox') > -1) {
      var checkStatus;
      var devtools = /./;
      devtools.toString = function () {
        checkStatus = 'on';
      };
      state.timers.push(
        globalObj.setInterval(function () {
          if (!state.enabled) return;
          if (isDebugMode()) return;
          checkStatus = 'off';
          try {
            console.log(devtools);
            console.log(checkStatus);
            console.clear();
          } catch (e) {
          }
          if (checkStatus === 'on') {
            safeRedirectBlank();
          }
        }, 200)
      );
    } else {
      var ConsoleManager = {
        init: function () {
          var x = document.createElement('div');
          var isOpening = false;
          var isOpened = false;
          Object.defineProperty(x, 'id', {
            get: function () {
              if (!isOpening) {
                isOpening = true;
              }
              isOpened = true;
              return true;
            }
          });

          state.timers.push(
            globalObj.setInterval(function () {
              if (!state.enabled) return;
              if (isDebugMode()) return;
              isOpened = false;
              try {
                console.info(x);
                console.clear();
              } catch (e) {
              }
              if (!isOpened && isOpening) {
                isOpening = false;
              }
              if (!isOpened && !isOpening) {
                return;
              }
              if (isOpening && !isOpened) {
                safeRedirectBlank();
              }
            }, 200)
          );
        }
      };

      ConsoleManager.init();
    }
  }

  function addListeners() {
    state.handlers.contextmenu = onContextMenu;
    state.handlers.keydown = onKeyDown;

    document.addEventListener('contextmenu', state.handlers.contextmenu, true);
    document.addEventListener('keydown', state.handlers.keydown, true);
  }

  function removeListeners() {
    if (state.handlers.contextmenu) {
      document.removeEventListener('contextmenu', state.handlers.contextmenu, true);
    }
    if (state.handlers.keydown) {
      document.removeEventListener('keydown', state.handlers.keydown, true);
    }
    state.handlers = {};
  }

  function clearTimers() {
    for (var i = 0; i < state.timers.length; i++) {
      try {
        globalObj.clearInterval(state.timers[i]);
      } catch (e) {
      }
    }
    state.timers = [];
  }

  function enable() {
    state.enabled = true;
    removeListeners();
    clearTimers();
    addListeners();
    startDevtoolsDetect();
  }

  function disable() {
    state.enabled = false;
    removeListeners();
    clearTimers();
  }

  globalObj.AntiDebug = {
    enable: enable,
    disable: disable
  };

  if (!isDebugMode()) {
    enable();
  }
})();
