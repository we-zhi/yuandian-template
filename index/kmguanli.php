<?php
$title='卡密管理';
require_once('headiwk.php');
if($userrow['uid']!=1){
setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
exit("<script language='javascript'>window.location.href='login.php';</script>");}
$uid=$_GET['uid'];
?>
<style>
:root{--radius-base:3px;}
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body,.help-card,.real-content-wrapper,.custom-table-wrapper{scrollbar-width:none;-ms-overflow-style:none}
.app-content-body::-webkit-scrollbar,
.help-card::-webkit-scrollbar,
.real-content-wrapper::-webkit-scrollbar,
.custom-table-wrapper::-webkit-scrollbar{width:0;height:0}
.card-code{display:inline-flex;align-items:center;justify-content:center;font-weight:600;color:#2563eb;text-decoration:underline;cursor:pointer;transition:color .2s;width:100%}
.card-code:hover{color:#1d4ed8}
.card-cell{text-align:center}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:20px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:12px 0 4px;font-size:28px;font-weight:600;color:#1f2d3d}
.stat-card span{color:#9ca3af;font-size:12px}
.filters-card{background:transparent;border:0;padding:0;margin-bottom:16px}
.filters-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
.filter-item label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.filter-item input{width:100%;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:10px 12px;font-size:13px}
.custom-select{position:relative;width:100%}
.custom-select-trigger{width:100%;background:#fff;border:1px solid #dcdfe6;border-radius:var(--radius-base);padding:10px 14px;font-size:13px;font-weight:600;color:#374151;display:flex;align-items:center;justify-content:space-between;cursor:pointer;transition:all .2s}
.custom-select-trigger:hover{border-color:#409eff;color:#1f2d3d;box-shadow:0 4px 12px rgba(64,158,255,.15)}
.custom-select .trigger-arrow{border:solid #9ca3af;border-width:0 2px 2px 0;display:inline-block;padding:3px;transform:rotate(45deg);transition:transform .2s}
.custom-select.open .trigger-arrow{transform:rotate(-135deg)}
.custom-select-options{position:absolute;top:calc(100% + 4px);left:0;right:0;background:#fff;border:1px solid #e5e7eb;border-radius:var(--radius-base);box-shadow:0 16px 35px rgba(15,23,42,.1);max-height:220px;overflow:auto;z-index:5;padding:6px 0;animation:fadeIn .2s ease;scrollbar-width:none;-ms-overflow-style:none}
.custom-select-options::-webkit-scrollbar{width:0;height:0}
.custom-select-option{padding:10px 14px;font-size:13px;color:#4b5563;cursor:pointer;display:flex;align-items:center;justify-content:space-between;transition:.2s}
.custom-select-option:hover{background:#f5f8ff;color:#1f2d3d}
.custom-select-option.active{background:#eef2ff;color:#4338ca;font-weight:600}
.table-card{background:transparent;border-radius:0;box-shadow:none;padding:0;margin-bottom:20px}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding:0 0 12px;border-bottom:1px solid #eceff3}
.table-heading h3{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.table-actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.table-actions .el-button{border-radius:var(--radius-base);padding:9px 18px;font-weight:600}
.table-actions .el-button + .el-button{margin-left:0}
.table-actions .el-button--success{background:#10b981;border-color:#10b981}
.table-actions .el-button--danger{background:#ef4444;border-color:#ef4444}
.table-actions .el-button--primary{background:#2563eb;border-color:#2563eb}
.table-actions .el-button--info{background:#334155;border-color:#334155}
.table-actions .el-button--success:hover,.table-actions .el-button--primary:hover,.table-actions .el-button--info:hover,.table-actions .el-button--danger:hover{opacity:.9}
.custom-table-wrapper{padding:0}
.custom-table{width:100%;border-collapse:separate;border-spacing:0}
.custom-table thead th{background:#f8f9fb;padding:14px 10px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.custom-table tbody td{padding:14px 10px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle}
.custom-table tbody tr:hover{background:#f8fbff}
.status-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:var(--radius-base);font-size:12px;font-weight:600;white-space:nowrap}
.status-badge.online{background:rgba(16,185,129,.12);color:#059669}
.status-badge.offline{background:rgba(248,113,113,.12);color:#dc2626}
.empty-state{padding:30px 0;text-align:center;color:#9ca3af;font-size:13px}
.loading-state{padding:30px 0;text-align:center;color:#6b7280;font-size:13px}
@media(max-width:768px){
    .table-heading{flex-direction:column;align-items:flex-start;gap:12px}
    .table-actions{width:100%;gap:8px}
    .table-actions>*{flex:1 1 calc(50% - 6px)}
    .table-actions .el-button{min-width:0;text-align:center}
    .stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:480px){
    .table-actions>*{flex:1 1 100%}
    .stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))}
}

@media(max-width:768px){
    .el-dialog{width:calc(100vw - 24px)!important;margin:12px auto 0!important}
    .el-dialog__body{max-height:calc(100vh - 220px);overflow:auto;-webkit-overflow-scrolling:touch}
}

 :root{
     --tint-primary:#409eff;
     --tint-success:#67c23a;
     --tint-danger:#f56c6c;
     --tint-warning:#e6a23c;
     --tint-info:#909399;
 }
 .el-button,
 .btn,
 .layui-btn{border-radius:3px!important;box-shadow:none!important}

 .el-button--primary,
 .btn-primary,
 .layui-btn-normal,
 .layui-btn{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 .el-button--primary:hover,.el-button--primary:focus,
 .btn-primary:hover,.btn-primary:focus,
 .layui-btn:hover,.layui-btn:focus,
 .layui-btn-normal:hover,.layui-btn-normal:focus{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
     color:var(--tint-primary)!important;
 }

 .el-button--success,
 .btn-success{
     background:rgba(103,194,58,.12)!important;
     border:1px solid rgba(103,194,58,.35)!important;
     color:var(--tint-success)!important;
 }
 .el-button--success:hover,.el-button--success:focus,
 .btn-success:hover,.btn-success:focus{
     background:rgba(103,194,58,.18)!important;
     border-color:rgba(103,194,58,.5)!important;
     color:var(--tint-success)!important;
 }

 .el-button--danger,
 .btn-danger,
 .layui-btn-danger{
     background:rgba(245,108,108,.12)!important;
     border:1px solid rgba(245,108,108,.35)!important;
     color:var(--tint-danger)!important;
 }
 .el-button--danger:hover,.el-button--danger:focus,
 .btn-danger:hover,.btn-danger:focus,
 .layui-btn-danger:hover,.layui-btn-danger:focus{
     background:rgba(245,108,108,.18)!important;
     border-color:rgba(245,108,108,.5)!important;
     color:var(--tint-danger)!important;
 }

 .el-button--info,
 .btn-info,
 .layui-btn-warm{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--info:hover,.el-button--info:focus,
 .btn-info:hover,.btn-info:focus,
 .layui-btn-warm:hover,.layui-btn-warm:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 .el-button--default,
 .btn-default{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--default:hover,.el-button--default:focus,
 .btn-default:hover,.btn-default:focus{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 .el-button--text{background:transparent!important;border-color:transparent!important;color:var(--tint-primary)!important}
 .el-button--text:hover,.el-button--text:focus{background:rgba(64,158,255,.12)!important;border-color:rgba(64,158,255,.35)!important}

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1,
 html.iwk-theme-dark .table-heading h3{color:#ffffff}
 html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .stat-card p,
 html.iwk-theme-dark .stat-card span{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .stat-card h3{color:#ffffff}

 html.iwk-theme-dark .filter-item label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .filter-item input{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .filter-item input::placeholder{color:rgba(255,255,255,.45)}

 html.iwk-theme-dark .table-card{background:transparent}
 html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .table-responsive{background:#343a43}
 html.iwk-theme-dark .custom-table-wrapper{background:#343a43;border:1px solid rgba(255,255,255,.10);border-radius:3px}
 html.iwk-theme-dark .custom-table{background:#343a43}

 html.iwk-theme-dark .custom-select-trigger{background:#2b2f36;border-color:rgba(255,255,255,.14);color:rgba(255,255,255,.85)}
 html.iwk-theme-dark .custom-select-trigger:hover{border-color:rgba(96,165,250,.65);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .custom-select .trigger-arrow{border-color:rgba(255,255,255,.55)}
 html.iwk-theme-dark .custom-select-options{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .custom-select-option{color:rgba(255,255,255,.78)}
 html.iwk-theme-dark .custom-select-option:hover{background:rgba(255,255,255,.08);color:#ffffff}
 html.iwk-theme-dark .custom-select-option.active{background:rgba(64,158,255,.14);color:#ffffff}

 html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .custom-table tbody td{background:#343a43;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}

 html.iwk-theme-dark .status-badge.online{background:rgba(16,185,129,.16);color:#bbf7d0}
 html.iwk-theme-dark .status-badge.offline{background:rgba(248,113,113,.18);color:#fecaca}
 html.iwk-theme-dark .card-code{color:#93c5fd}
 html.iwk-theme-dark .card-code:hover{color:#bfdbfe}

 html.iwk-theme-dark .custom-select-options{-ms-overflow-style:none;scrollbar-width:none}
 html.iwk-theme-dark .custom-select-options::-webkit-scrollbar{width:0;height:0}

 html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .custom-table tbody td{color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}

 html.iwk-theme-dark .v-modal{background:rgba(0,0,0,.55)!important}

 html.iwk-theme-dark .el-dialog{background:#343a43}
 html.iwk-theme-dark .el-dialog__title{color:#ffffff}
 html.iwk-theme-dark .el-dialog__body{color:#e5e7eb}
 html.iwk-theme-dark .el-dialog__header{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-dialog__footer{border-top:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-form-item__label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .el-input__inner{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .el-input__inner:focus{border-color:rgba(96,165,250,.65)}
 html.iwk-theme-dark .el-input__inner::placeholder{color:rgba(255,255,255,.45)}

 html.iwk-theme-dark .el-message-box{background:#343a43;border:1px solid rgba(255,255,255,.12)}
 html.iwk-theme-dark .el-message-box__header{border-bottom:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .el-message-box__title{color:#ffffff}
 html.iwk-theme-dark .el-message-box__content{color:rgba(255,255,255,.82)}
 html.iwk-theme-dark .el-message-box__message{color:rgba(255,255,255,.82)}
 html.iwk-theme-dark .el-message-box__close{color:rgba(255,255,255,.65)}
 html.iwk-theme-dark .el-message-box__close:hover{color:#ffffff}
 html.iwk-theme-dark .el-message-box__btns{border-top:1px solid rgba(255,255,255,.10)}

 html.iwk-theme-dark .el-message{background:#343a43;border:1px solid rgba(255,255,255,.10);box-shadow:0 10px 28px rgba(0,0,0,.35)}
 html.iwk-theme-dark .el-message__content{color:rgba(255,255,255,.86)}
 html.iwk-theme-dark .el-message .el-icon-success{color:#67c23a}
 html.iwk-theme-dark .el-message .el-icon-error{color:#f56c6c}
 html.iwk-theme-dark .el-message .el-icon-warning{color:#e6a23c}
 html.iwk-theme-dark .el-message .el-icon-info{color:#909399}

 html.iwk-theme-dark .el-button--primary,
 html.iwk-theme-dark .el-button--danger,
 html.iwk-theme-dark .el-button--info,
 html.iwk-theme-dark .el-button--default,
 html.iwk-theme-dark .el-button--text,
 html.iwk-theme-dark .btn,
 html.iwk-theme-dark .btn-primary,
 html.iwk-theme-dark .btn-success,
 html.iwk-theme-dark .btn-danger,
 html.iwk-theme-dark .btn-info,
 html.iwk-theme-dark .layui-btn{color:#ffffff!important}
</style>
<div class="app-content-body">
  <div class="help-card">
    <div id="kmManager" class="real-content-wrapper">


      <div class="filters-card">
        <div class="filters-grid">
          <div class="filter-item">
            <label>关键词</label>
            <input type="text" v-model.trim="search.keyword" placeholder="输入卡号或ID关键字">
          </div>
          <div class="filter-item">
            <label>状态</label>
            <div class="custom-select" :class="{'open': openSelect==='status'}">
              <div class="custom-select-trigger" @click.stop="toggleSelect('status')">
                <span>{{ selectedLabels.status }}</span>
                <i class="trigger-arrow"></i>
              </div>
              <div class="custom-select-options" v-if="openSelect==='status'" @click.stop>
                <div class="custom-select-option" :class="{active: search.status===''}" @click="selectOption('status','', '全部状态')">全部状态</div>
                <div class="custom-select-option" :class="{active: search.status==='1'}" @click="selectOption('status','1','已使用')">已使用</div>
                <div class="custom-select-option" :class="{active: search.status==='0'}" @click="selectOption('status','0','未使用')">未使用</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="table-card">
        <div class="table-heading">
          <h3>卡密列表</h3>
          <div class="table-actions">
            <button class="el-button el-button--info" @click="get">刷新</button>
            <button class="el-button el-button--success" @click="addDialogVisible = true">新增卡密</button>
            <button class="el-button el-button--danger" @click="batchDelete" :disabled="selectedIds.length === 0">批量删除</button>
          </div>
        </div>

        <div class="loading-state" v-if="isLoading">
          数据加载中，请稍候…
        </div>

        <div class="table-responsive custom-table-wrapper" v-else>
          <table class="table custom-table">
            <thead>
              <tr>
                <th><input type="checkbox" :checked="isAllSelected" @change="toggleSelectAll"></th>
                <th>ID</th>
                <th>卡号</th>
                <th>卡密金额</th>
                <th>使用者ID</th>
                <th>添加时间</th>
                <th>使用时间</th>
                <th>状态</th>
                <th>操作</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="res in filteredRecords" :key="res.id">
                <td><input type="checkbox" v-model="selectedIds" :value="res.id"></td>
                <td>{{ res.id }}</td>
                <td class="card-cell"><span class="card-code" @click="copyContent(res.content)">{{ res.content }}</span></td>
                <td>{{ Number(res.money).toFixed(2) }}</td>
                <td>{{ res.uid || '—' }}</td>
                <td>{{ res.addtime || '—' }}</td>
                <td>{{ res.usedtime || '—' }}</td>
                <td>
                  <span class="status-badge" :class="res.status==1 ? 'online' : 'offline'">
                    {{ res.status==1 ? '已使用' : '未使用' }}
                  </span>
                </td>
                <td>
                  <button class="el-button el-button--danger" style="padding:6px 12px" @click="del(res.id)">删除</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="empty-state" v-if="!isLoading && filteredRecords.length === 0">
          暂无符合条件的卡密数据
        </div>
      </div>

      <el-dialog title="批量生成卡密" :visible.sync="addDialogVisible" width="520px" :close-on-click-modal="false" append-to-body>
        <el-form label-width="90px">
          <el-form-item label="生成数量">
            <el-input-number v-model="addm.num" :min="1" :controls="true" style="width:100%"></el-input-number>
          </el-form-item>
          <el-form-item label="卡密金额">
            <el-input v-model="addm.money" placeholder="请输入卡密金额"></el-input>
          </el-form-item>
        </el-form>
        <div slot="footer">
          <el-button @click="addDialogVisible=false">取消</el-button>
          <el-button type="primary" @click="add">确定</el-button>
        </div>
      </el-dialog>
    </div>
  </div>
</div>

<?php require_once("lightyearfooter.php");?>
<?php require_once("footer.php");?>
<script src="../assets/js/element.js"></script>
<script>
new Vue({
  el: '#kmManager',
  data: {
    isLoading: true,
    row: null,
    addDialogVisible: false,
    addm: {
      num: '',
      money: '',
    },
    selectedIds: [],
    search: {
      keyword: '',
      status: ''
    },
    openSelect: '',
    selectedLabels: {
      status: '全部状态'
    },
    outsideClickHandler: null
  },
  computed: {
    filteredRecords() {
      if (!this.row || !this.row.data) return [];
      const keyword = (this.search.keyword || '').toString().trim().toLowerCase();
      return this.row.data.filter(item => {
        const content = (item.content || '').toString().toLowerCase();
        const idStr = (item.id || '').toString();
        const matchKeyword = keyword === '' || content.includes(keyword) || idStr.includes(keyword);
        const matchStatus = this.search.status === '' || String(item.status) === this.search.status;
        return matchKeyword && matchStatus;
      });
    },
    stats() {
      const list = this.row && this.row.data ? this.row.data : [];
      const used = list.filter(item => Number(item.status) === 1).length;
      const unused = list.filter(item => Number(item.status) === 0).length;
      const totalMoney = list.reduce((sum, item) => sum + (parseFloat(item.money) || 0), 0);
      return {
        total: list.length,
        used,
        unused,
        totalMoney: totalMoney.toFixed(2)
      };
    },
    isAllSelected() {
      const displayed = this.filteredRecords;
      if (displayed.length === 0) return false;
      return displayed.every(item => this.selectedIds.includes(item.id));
    }
  },
  methods: {
    get() {
      this.isLoading = true;
      this.$http.post('/mqkm.php?act=kmlist').then(function (data) {
        if (data.data.code == 1) {
          this.row = data.body;
        } else {
          this.$message.error(data.data.msg || '获取卡密数据失败');
        }
        this.isLoading = false;
      }.bind(this), function () {
        this.isLoading = false;
        this.$message.error('获取卡密数据失败，请稍后再试');
      }.bind(this));
    },
    generateRandomKey() {
      const length = 16;
      const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      let key = '';
      for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        key += characters.charAt(randomIndex);
      }
      return key;
    },
    add() {
      if (!this.addm.num || this.addm.num <= 0) {
        this.$message.error('请输入正确的生成数量');
        return;
      }
      if (!this.addm.money) {
        this.$message.error('请输入卡密金额');
        return;
      }
      this.addDialogVisible = false;
      for (let i = 0; i < this.addm.num; i++) {
        const content = this.generateRandomKey();
        this.$http.post('/mqkm.php?act=addkm', {content: content, money: this.addm.money}, {emulateJSON: true})
          .then(function (data) {
            if (data.data.code == 1) {
              this.get();
              this.$message.success(data.data.msg);
            } else {
              this.$message.error(data.data.msg);
            }
          }.bind(this));
      }
    },
    copyContent(content) {
      if (!content) return;
      const tempInput = document.createElement('input');
      tempInput.value = content;
      document.body.appendChild(tempInput);
      tempInput.select();
      tempInput.setSelectionRange(0, tempInput.value.length);
      try {
        document.execCommand('copy');
        this.$message.success('卡号已复制');
      } catch (e) {
        this.$message.error('复制失败，请手动复制');
      }
      document.body.removeChild(tempInput);
    },
    del(id) {
      var that = this;
      this.$confirm('您确定要删除该卡密吗？', '提示', {
        confirmButtonText: '确认',
        cancelButtonText: '关闭',
        type: 'warning'
      }).then(function () {
        that.$http.post('/mqkm.php?act=deletekm', {id: id}, {emulateJSON: true}).then(function (data) {
          if (data.data.code == 1) {
            that.get();
            const idx = that.selectedIds.indexOf(id);
            if (idx > -1) that.selectedIds.splice(idx, 1);
            that.$message.success(data.data.msg);
          } else {
            that.$message.error(data.data.msg);
          }
        });
      }).catch(function () {});
    },
    batchDelete() {
      if (this.selectedIds.length === 0) {
        this.$message.error('请先选择要删除的卡密');
        return;
      }
      var that = this;
      this.$confirm('确定要删除选中的 ' + this.selectedIds.length + ' 项卡密吗？', '提示', {
        confirmButtonText: '确认',
        cancelButtonText: '关闭',
        type: 'warning'
      }).then(function () {
        that.$http.post('/mqkm.php?act=batchdeletekm', {ids: that.selectedIds}, {emulateJSON: true}).then(function (data) {
          if (data.data.code == 1) {
            that.selectedIds = [];
            that.get();
            that.$message.success(data.data.msg);
          } else {
            that.$message.error(data.data.msg);
          }
        });
      }).catch(function () {});
    },
    toggleSelectAll() {
      if (this.isAllSelected) {
        const filteredIds = this.filteredRecords.map(item => item.id);
        this.selectedIds = this.selectedIds.filter(id => !filteredIds.includes(id));
      } else {
        const filteredIds = this.filteredRecords.map(item => item.id);
        this.selectedIds = Array.from(new Set([...this.selectedIds, ...filteredIds]));
      }
    },
    toggleSelect(type) {
      this.openSelect = this.openSelect === type ? '' : type;
    },
    selectOption(type, value, label) {
      if (type === 'status') {
        this.search.status = value;
        this.selectedLabels.status = label;
      }
      this.openSelect = '';
    },
    handleOutsideClick() {
      if (this.openSelect) {
        this.openSelect = '';
      }
    }
  },
  watch: {
    row() {
      this.selectedIds = [];
    }
  },
  mounted() {
    this.get();
    this.outsideClickHandler = this.handleOutsideClick;
    document.addEventListener('click', this.outsideClickHandler);
  },
  beforeDestroy() {
    if (this.outsideClickHandler) {
      document.removeEventListener('click', this.outsideClickHandler);
    }
  }
});
</script>