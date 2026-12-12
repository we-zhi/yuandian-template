<?php
$mod = 'blank';
$title = '平台对接';
require_once('headiwk.php');

// 对接凭证
$dockUid = isset($userrow['uid']) ? $userrow['uid'] : '';
$dockKey = isset($userrow['key']) ? $userrow['key'] : '';
if ($dockKey === '0' || $dockKey === null) {
    $dockKey = '';
}
$shopRate = (isset($userrow['addprice']) && $userrow['addprice'] > 0) ? (float)$userrow['addprice'] : 1;

// 接口根地址
$scheme = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
$apiBase = $scheme . '://' . $host . '/api/get.php';
$platformMark = 'yd';
$platformName = '源点';
?>
<style>
:root{
  --dk-blue:#2f6bf3;--dk-bg:#f5f7fb;--dk-card:#fff;--dk-text:#1e293b;
  --dk-sub:#64748b;--dk-border:#e6eaf2;--dk-code:#1e2430;--dk-code-sub:#8b98ad;
  --dk-radius:10px;
}
body,html{margin:0;padding:0;background:var(--dk-bg);font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:var(--dk-text);overflow-x:hidden}
.app-content-body{background:var(--dk-bg);padding:12px;min-height:100vh}
.dk-wrap{max-width:1180px;margin:0 auto}
.dk-card{background:var(--dk-card);border-radius:var(--dk-radius);box-shadow:0 1px 4px rgba(15,23,42,.06);overflow:hidden}

/* 顶部标题 */
.dk-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;border-bottom:1px solid var(--dk-border);flex-wrap:wrap}
.dk-head-left{display:flex;align-items:center;gap:10px;font-size:16px;font-weight:700}
.dk-head-left .dot{width:4px;height:18px;border-radius:3px;background:var(--dk-blue)}
.dk-head-right{display:flex;align-items:center;gap:10px;font-size:12px;color:var(--dk-sub)}
.dk-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600}
.dk-badge.warn{background:rgba(239,68,68,.10);color:#dc2626}
.dk-badge.ok{background:rgba(16,185,129,.12);color:#059669}

/* Tab 导航 */
.dk-tabs{display:flex;gap:4px;padding:0 14px;border-bottom:1px solid var(--dk-border);overflow-x:auto;scrollbar-width:none}
.dk-tabs::-webkit-scrollbar{display:none}
.dk-tab{position:relative;padding:13px 14px;font-size:13.5px;color:var(--dk-sub);cursor:pointer;white-space:nowrap;border-bottom:2px solid transparent;transition:.2s;display:flex;align-items:center;gap:6px}
.dk-tab:hover{color:var(--dk-blue)}
.dk-tab.active{color:var(--dk-blue);font-weight:600;border-bottom-color:var(--dk-blue)}
.dk-tab .tb-dot{width:6px;height:6px;border-radius:50%;background:#cbd5e1}
.dk-tab.active .tb-dot{background:var(--dk-blue)}

.dk-body{padding:20px}
.dk-pane{display:none}
.dk-pane.active{display:block}

/* 基础信息表 */
.dk-info{border:1px solid var(--dk-border);border-radius:var(--dk-radius);overflow:hidden;margin-bottom:18px}
.dk-row{display:flex;align-items:flex-start;gap:0;border-bottom:1px solid var(--dk-border);font-size:13.5px}
.dk-row:last-child{border-bottom:0}
.dk-row .k{flex:0 0 132px;padding:12px 16px;color:var(--dk-sub);background:#fafbfd;font-weight:600;display:flex;align-items:center;gap:6px}
.dk-row .v{padding:12px 16px;flex:1 1 auto;min-width:0;word-break:break-all}
.dk-row .v code{background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:13px;color:#0f172a}

/* 参数折叠 */
.dk-acc{border:1px solid var(--dk-border);border-radius:var(--dk-radius);margin-bottom:16px;overflow:hidden}
.dk-acc-head{display:flex;align-items:center;gap:8px;padding:12px 16px;background:#fafbfd;cursor:pointer;font-weight:600;font-size:13.5px;user-select:none}
.dk-acc-head .arrow{margin-left:auto;transition:transform .2s;color:#94a3b8;font-size:12px}
.dk-acc.open .dk-acc-head .arrow{transform:rotate(90deg)}
.dk-acc-body{display:none;padding:0 16px 14px}
.dk-acc.open .dk-acc-body{display:block}
.dk-acc-body p{margin:6px 0;font-size:13px;color:var(--dk-sub);line-height:1.8}
.dk-acc-body p b{color:var(--dk-text)}

/* 代码块：深底亮字，加 !important 防止被全局 pre/code 覆盖 */
.dk-code{border-radius:var(--dk-radius);overflow:hidden;background:#0f172a !important;margin-bottom:16px;border:1px solid #1e293b !important}
.dk-code-head{display:flex;align-items:center;justify-content:space-between;padding:8px 14px;background:#1e293b;color:#e2e8f0;font-size:12px}
.dk-code-head .t{display:flex;align-items:center;gap:6px;color:#e2e8f0 !important}
.dk-code-head button{background:rgba(148,163,184,.20);border:0;color:#f1f5f9;padding:4px 10px;border-radius:4px;font-size:12px;cursor:pointer;transition:.2s}
.dk-code-head button:hover{background:rgba(47,107,243,.45);color:#fff}
.dk-code pre{margin:0;padding:16px;font-family:ui-monospace,Consolas,Monaco,monospace;font-size:12.5px;line-height:1.75;color:#f1f5f9 !important;background:#0f172a !important;background-color:#0f172a !important;white-space:pre-wrap;word-break:break-all;overflow-x:auto;text-shadow:none !important}
.dk-code pre code{color:#f1f5f9 !important;background:transparent !important;text-shadow:none !important}

/* 凭证卡 */
.dk-cred{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;margin-bottom:18px}
.dk-cred-item{border:1px solid var(--dk-border);border-radius:var(--dk-radius);padding:14px 16px;background:#fafbfd}
.dk-cred-item .lb{font-size:12px;color:var(--dk-sub);font-weight:600;margin-bottom:8px;letter-spacing:.3px}
.dk-cred-item .vl{font-family:ui-monospace,Consolas,monospace;font-size:15px;font-weight:700;color:var(--dk-blue);word-break:break-all}
.dk-cred-item .vl.empty{color:#ef4444}

/* 提示条 */
.dk-tip{display:flex;gap:8px;align-items:flex-start;background:#fff8e6;border:1px solid #ffe1a6;color:#92600a;border-radius:var(--dk-radius);padding:12px 14px;font-size:13px;line-height:1.7;margin-bottom:16px}

@media(max-width:768px){
  .dk-row{flex-direction:column}
  .dk-row .k{flex:none;width:100%;background:#f6f8fc;padding:8px 14px;border-bottom:1px dashed var(--dk-border)}
  .dk-row .v{padding:10px 14px}
  .dk-body{padding:14px}
  .dk-tab{padding:11px 10px;font-size:13px}
}
</style>

<div class="app-content-body">
  <div class="dk-wrap">
    <div class="dk-card" id="dockingApp">

      <div class="dk-head">
        <div class="dk-head-left"><span class="dot"></span>平台对接</div>
        <div class="dk-head-right">
          <span class="dk-badge" :class="hasKey ? 'ok' : 'warn'">
            {{ hasKey ? '接口已开通' : '接口未开通' }}
          </span>
          <span class="dk-badge ok">标识：<?php echo $platformMark . '（' . $platformName . '）'; ?></span>
          <button id="btnApiInfo" style="background:rgba(47,107,243,.10);border:1px solid rgba(47,107,243,.30);color:#2f6bf3;padding:5px 12px;border-radius:6px;font-size:12px;cursor:pointer">API 对接文档</button>
        </div>
      </div>

      <!-- Tab 导航 -->
      <div class="dk-tabs">
        <div class="dk-tab" :class="{active: tab==='add'}" @click="tab='add'"><span class="tb-dot"></span>下单对接参数</div>
        <div class="dk-tab" :class="{active: tab==='get'}" @click="tab='get'"><span class="tb-dot"></span>查课对接参数</div>
        <div class="dk-tab" :class="{active: tab==='chadan'}" @click="tab='chadan'"><span class="tb-dot"></span>查单对接参数</div>
        <div class="dk-tab" :class="{active: tab==='jindu'}" @click="tab='jindu'"><span class="tb-dot"></span>查询进度</div>
        <div class="dk-tab" :class="{active: tab==='bs'}" @click="tab='bs'"><span class="tb-dot"></span>课程补刷</div>
        <div class="dk-tab" :class="{active: tab==='getclass'}" @click="tab='getclass'"><span class="tb-dot"></span>获取课程ID</div>
      </div>

      <div class="dk-body">

        <!-- 凭证 -->
        <div class="dk-cred">
          <div class="dk-cred-item">
            <div class="lb">对接 UID</div>
            <div class="vl" :class="{empty: !uid}">{{ uid || '未开通' }}</div>
          </div>
          <div class="dk-cred-item">
            <div class="lb">对接 KEY</div>
            <div class="vl" :class="{empty: !hasKey}">{{ hasKey ? '已开通（请到「个人中心 → 对接KEY」获取）' : '未开通（请到「个人中心 → 对接KEY」开通并获取）' }}</div>
          </div>
        </div>

        <div class="dk-tip">
          <span>⚠</span>
          <span>UID 与 KEY 是您对接的唯一凭证，请勿泄露。KEY 已加密存储，请到 <code>个人中心 → 对接KEY</code> 获取（明文仅一次性展示，请立即保存）。所有接口统一使用 <code>POST</code> + <code>Content-Type: application/json;charset=UTF-8</code>，参数名区分大小写。</span>
        </div>

        <div class="dk-acc open" @click="toggleAcc($event)">
          <div class="dk-acc-head"><i>🏷️</i>本站标识<span class="arrow">▶</span></div>
          <div class="dk-acc-body">
            <div class="dk-code">
              <div class="dk-code-head"><span class="t">🔗 /Checkorder/xdjk.php</span><button @click="copy(markDemo)">复制</button></div>
              <pre>{{ markDemo }}</pre>
            </div>
          </div>
        </div>

        <!-- ============ 下单 ============ -->
        <div class="dk-pane" :class="{active: tab==='add'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=add</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
            <div class="dk-row"><div class="k">对接 UID</div><div class="v">{{ uid || '—' }}</div></div>
            <div class="dk-row"><div class="k">对接 KEY</div><div class="v">{{ hasKey ? '请到「个人中心 → 对接KEY」获取' : '—（未开通）' }}</div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>uid</b> 你的 UID</p>
              <p><b>key</b> 你的 KEY（注意大小写）</p>
              <p><b>platform</b> 平台 ID（课程 CID）</p>
              <p><b>school</b> 学校名称</p>
              <p><b>user</b> 账号</p>
              <p><b>pass</b> 密码</p>
              <p><b>kcid</b> 课程 ID</p>
              <p><b>kcname</b> 课程名称</p>
            </div>
          </div>

          <div class="dk-acc" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>➕</i>可选请求参数（高级选项）<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>config</b> 高级选项 JSON，仅“龙龙/PUP”分类启用时使用</p>
              <p><b>remarks</b> 龙龙备注，多个备注用英文逗号连接</p>
              <p><b>city</b> 代理城市，仅“龙龙”分类启用时使用</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(addDemo)">复制</button></div>
            <pre>{{ addDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(addResp)">复制</button></div>
            <pre>{{ addResp }}</pre>
          </div>
        </div>

        <!-- ============ 查课 ============ -->
        <div class="dk-pane" :class="{active: tab==='get'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=get</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>uid</b> 你的 UID</p>
              <p><b>key</b> 你的 KEY</p>
              <p><b>platform</b> 平台 ID（课程 CID）</p>
              <p><b>school</b> 学校名称</p>
              <p><b>user</b> 账号</p>
              <p><b>pass</b> 密码</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(getDemo)">复制</button></div>
            <pre>{{ getDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(getResp)">复制</button></div>
            <pre>{{ getResp }}</pre>
          </div>
        </div>

        <!-- ============ 查单 ============ -->
        <div class="dk-pane" :class="{active: tab==='chadan'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=chadan</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>username</b> 账号（与 yid 二选一，不可同时为空）</p>
              <p><b>yid</b> 订单 ID（与 username 二选一）</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(chadanDemo)">复制</button></div>
            <pre>{{ chadanDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(chadanResp)">复制</button></div>
            <pre>{{ chadanResp }}</pre>
          </div>
        </div>

        <!-- ============ 查询进度 ============ -->
        <div class="dk-pane" :class="{active: tab==='jindu'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=jindu</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>uid</b> 你的 UID</p>
              <p><b>key</b> 你的 KEY</p>
              <p><b>user</b> 账号</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(jinduDemo)">复制</button></div>
            <pre>{{ jinduDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(jinduResp)">复制</button></div>
            <pre>{{ jinduResp }}</pre>
          </div>
        </div>

        <!-- ============ 课程补刷 ============ -->
        <div class="dk-pane" :class="{active: tab==='bs'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=bs</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>uid</b> 你的 UID</p>
              <p><b>key</b> 你的 KEY</p>
              <p><b>id</b> 订单号（本站订单 oid）</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(bsDemo)">复制</button></div>
            <pre>{{ bsDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(bsResp)">复制</button></div>
            <pre>{{ bsResp }}</pre>
          </div>
        </div>

        <!-- ============ 获取课程ID ============ -->
        <div class="dk-pane" :class="{active: tab==='getclass'}">
          <div class="dk-info">
            <div class="dk-row"><div class="k">接口地址</div><div class="v"><code>{{ apiBase }}?act=getclass</code></div></div>
            <div class="dk-row"><div class="k">请求方式</div><div class="v">POST</div></div>
            <div class="dk-row"><div class="k">请求头部</div><div class="v"><code>Content-Type: application/json;charset=UTF-8</code></div></div>
          </div>

          <div class="dk-acc open" @click="toggleAcc($event)">
            <div class="dk-acc-head"><i>📋</i>必填请求参数<span class="arrow">▶</span></div>
            <div class="dk-acc-body">
              <p><b>uid</b> 你的 UID</p>
              <p><b>key</b> 你的 KEY</p>
            </div>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">🔗 示例请求参数</span><button @click="copy(classDemo)">复制</button></div>
            <pre>{{ classDemo }}</pre>
          </div>

          <div class="dk-code">
            <div class="dk-code-head"><span class="t">✅ 返回参数</span><button @click="copy(classResp)">复制</button></div>
            <pre>{{ classResp }}</pre>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<?php require_once("lightyearfooter.php"); ?>
<?php require_once("footer.php"); ?>
<script src="../assets/js/element.js"></script>
<script>
new Vue({
  el: '#dockingApp',
  data: {
    tab: 'add',
    apiBase: <?php echo json_encode($apiBase); ?>,
    uid: <?php echo json_encode((string)$dockUid); ?>,
    hasKey: <?php echo $dockKey !== '' ? 'true' : 'false'; ?>,
    markDemo: '//本站标识\n"<?php echo $platformMark; ?>" => "<?php echo $platformName; ?>",',

    addDemo: '',
    addResp: '',
    getDemo: '',
    getResp: '',
    chadanDemo: '',
    chadanResp: '',
    jinduDemo: '',
    jinduResp: '',
    bsDemo: '',
    bsResp: '',
    classDemo: '',
    classResp: ''
  },
  mounted: function () {
    var u = this.uid;
    var k = '你的KEY';
    var base = this.apiBase;

    this.addDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '",\n' +
      '    "platform": "课程CID",\n' +
      '    "school": "学校名称",\n' +
      '    "user": "账号",\n' +
      '    "pass": "密码",\n' +
      '    "kcid": "课程ID",\n' +
      '    "kcname": "课程名字",\n' +
      '    "config": "{\\"label\\":\\"考试设置\\",\\"type\\":\\"select\\"}",\n' +
      '    "remarks": "备注一,备注二",\n' +
      '    "city": "北京"\n' +
      '}';

    this.addResp = '{\n' +
      '    "code": 0,\n' +
      '    "msg": "提交成功",\n' +
      '    "status": 0,\n' +
      '    "message": "提交成功"\n' +
      '}';

    this.getDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '",\n' +
      '    "platform": "课程CID",\n' +
      '    "school": "学校名称",\n' +
      '    "user": "账号",\n' +
      '    "pass": "密码"\n' +
      '}';

    this.getResp = '{\n' +
      '    "code": 1,\n' +
      '    "msg": "查课成功",\n' +
      '    "data": [\n' +
      '        {\n' +
      '            "id": "课程ID",\n' +
      '            "name": "课程名字",\n' +
      '            "status": "未完成"\n' +
      '        }\n' +
      '    ],\n' +
      '    "userinfo": "学校 账号 密码"\n' +
      '}';

    this.chadanDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '",\n' +
      '    "username": "账号"\n' +
      '}';

    this.chadanResp = '{\n' +
      '    "code": 1,\n' +
      '    "msg": "查询成功",\n' +
      '    "data": [\n' +
      '        {\n' +
      '            "oid": "订单号",\n' +
      '            "kcname": "课程名字",\n' +
      '            "status": "进行中",\n' +
      '            "process": "进度描述",\n' +
      '            "addtime": "下单时间"\n' +
      '        }\n' +
      '    ]\n' +
      '}';

    this.jinduDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '",\n' +
      '    "username": "账号"\n' +
      '}';

    this.jinduResp = '{\n' +
      '    "code": 1,\n' +
      '    "msg": "查询成功",\n' +
      '    "data": [\n' +
      '        {\n' +
      '            "kcname": "课程名字",\n' +
      '            "status": "进行中",\n' +
      '            "process": "已完成 30%",\n' +
      '            "remarks": "备注信息"\n' +
      '        }\n' +
      '    ]\n' +
      '}';

    this.bsDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '",\n' +
      '    "id": "订单号"\n' +
      '}';

    this.bsResp = '{\n' +
      '    "code": 1,\n' +
      '    "msg": "补刷提交成功"\n' +
      '}';

    this.classDemo = '{\n' +
      '    "uid": "' + u + '",\n' +
      '    "key": "' + k + '"\n' +
      '}';

    this.classResp = '{\n' +
      '    "code": 1,\n' +
      '    "data": [\n' +
      '        {\n' +
      '            "cid": "课程CID",\n' +
      '            "name": "平台名称",\n' +
      '            "price": "价格",\n' +
      '            "jiage": "你的价格",\n' +
      '            "docking": "渠道ID",\n' +
      '            "config": "高级选项JSON",\n' +
      '            "remarks": "龙龙备注JSON"\n' +
      '        }\n' +
      '    ]\n' +
      '}';

    var btn = document.getElementById('btnApiInfo');
    if (btn) {
      btn.addEventListener('click', function () {
        if (window.layer) { layer.msg('当前页已包含全部对接参数，可直接复制使用'); }
      });
    }
  },
  methods: {
    toggleAcc: function (e) {
      var acc = e.currentTarget;
      if (acc.classList.contains('dk-acc')) {
        acc.classList.toggle('open');
      }
    },
    copy: function (text) {
      var done = function (ok) {
        if (window.layer) { layer.msg(ok ? '复制成功' : '复制失败', { icon: ok ? 1 : 2 }); }
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(false); });
        return;
      }
      try {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        var ok = document.execCommand('copy');
        document.body.removeChild(ta);
        done(ok);
      } catch (err) { done(false); }
    }
  }
});
</script>
