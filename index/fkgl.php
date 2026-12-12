<?php
include('headiwk.php');
if($userrow['uid']!=1){
    setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}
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
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px}
.page-title{text-align:center;margin-bottom:24px;border-bottom:1px solid #eceff3;padding-bottom:16px}
.page-title h1{margin:0;font-size:26px;font-weight:600;color:#1f2d3d}
.page-title p{margin:8px 0 0;color:#6b7280;font-size:14px}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border:1px solid #edf0f5;border-radius:var(--radius-base);padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04)}
.stat-card p{margin:0;font-size:13px;color:#6b7280}
.stat-card h3{margin:12px 0 4px;font-size:30px;font-weight:600;color:#1f2d3d}
.stat-card span{color:#9ca3af;font-size:12px}
.tabs-card{background:#f8f9fb;border-radius:var(--radius-base);border:1px solid #e5e7eb;box-shadow:0 8px 30px rgba(15,23,42,.05)}
.tab-nav{display:flex;border-bottom:1px solid #e5e7eb}
.tab-btn{flex:1;padding:16px;border:none;background:transparent;font-size:14px;font-weight:600;color:#6b7280;cursor:pointer;transition:all .2s}
.tab-btn.active{color:#2563eb;background:#eef2ff}
.tab-content{padding:24px}
.tab-panel{display:none}
.tab-panel.active-panel{display:block}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #eceff3}
.table-heading h3{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.table-actions{display:flex;gap:12px;flex-wrap:wrap}
.table-actions .el-button{border-radius:var(--radius-base);padding:9px 18px;font-weight:600}
.table-actions .el-button--success{background:#10b981;color:#fff;border-color:#10b981}
.table-actions .el-button--info{background:#334155;color:#fff;border-color:#334155}
.table-actions .el-button--success:hover,
.table-actions .el-button--info:hover{opacity:.9}
.custom-table-wrapper{background:transparent;border-radius:0;border:none;box-shadow:none;padding:0;margin:0}
.custom-table{width:100%;border-collapse:separate;border-spacing:0}
.custom-table thead th{background:#f8f9fb;padding:14px 10px;font-size:13px;font-weight:600;color:#4b5563;border-bottom:1px solid #e5e7eb;text-align:center;white-space:nowrap}
.custom-table tbody td{padding:14px 10px;border-bottom:1px solid #f1f2f6;font-size:13px;color:#374151;text-align:center;vertical-align:middle}
.custom-table tbody tr:hover{background:#f8fbff}
.goods-image{width:60px;height:60px;border-radius:var(--radius-base);object-fit:cover;border:1px solid #e5e7eb}
.status-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 12px;border-radius:var(--radius-base);font-size:12px;font-weight:600}
.status-active{background:rgba(37,99,235,.12);color:#2563eb}
.status-inactive{background:rgba(248,113,113,.12);color:#dc2626}
.action-btn{padding:6px 12px;border-radius:6px;font-size:12px;font-weight:600;border:none;cursor:pointer;margin:0 2px}
.btn-edit{background:#ecfdf5;color:#059669}
.btn-delete{background:#fef2f2;color:#dc2626}
.btn-edit:hover{background:#059669;color:#fff}
.btn-delete:hover{background:#dc2626;color:#fff}
.no-data{padding:40px 0;text-align:center;color:#9ca3af;font-size:13px}
.orders-list{display:flex;flex-direction:column;gap:16px}
.order-card{background:#fff;border-radius:var(--radius-base);border:1px solid #edf0f5;padding:18px;box-shadow:0 8px 24px rgba(15,23,42,.04);display:flex;justify-content:space-between;align-items:flex-start;gap:16px}
.order-title{margin:0;font-size:16px;font-weight:600;color:#1f2d3d}
.order-details{font-size:13px;color:#6b7280;line-height:1.6}
.order-status-pill{padding:6px 14px;border-radius:var(--radius-base);font-size:12px;font-weight:600}
.status-pending{background:#fff7ed;color:#d97706}
.status-delivered{background:#ecfdf5;color:#059669}
.status-completed{background:#f3f4f6;color:#4b5563}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,.5);z-index:1200;align-items:center;justify-content:center;padding:16px}
.modal.open{display:flex}
.modal-dialog{background:#fff;border-radius:var(--radius-base);max-width:640px;width:100%;box-shadow:0 30px 70px rgba(30,41,59,.25);overflow:hidden}
.modal-header{display:flex;justify-content:space-between;align-items:center;padding:20px 24px;border-bottom:1px solid #f1f5f9}
.modal-header h3{margin:0;font-size:18px;font-weight:600;color:#1f2d3d}
.modal-close{border:none;background:transparent;font-size:22px;color:#94a3b8;cursor:pointer}
.modal-body{padding:24px;background:#f8fafc}
.modal-footer{padding:16px 24px;background:#fff;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;gap:12px}
.form-group{margin-bottom:18px}
.form-group label{display:block;margin-bottom:6px;font-size:13px;font-weight:600;color:#475569}
.form-group input,.form-group select,.form-group textarea{width:100%;border:1px solid #d7dbe7;border-radius:var(--radius-base);padding:10px 12px;font-size:14px;color:#334155;transition:border .2s}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#2563eb;box-shadow:0 0 0 2px rgba(37,99,235,.1)}
.image-preview{position:relative;margin-top:10px;display:none}
.image-preview img{max-width:100%;border-radius:var(--radius-base);border:1px solid #e2e8f0}
.remove-image{position:absolute;top:-10px;right:-10px;background:#dc2626;color:#fff;border:none;border-radius:999px;width:28px;height:28px;font-size:16px;cursor:pointer}
.modal-btn{padding:10px 20px;border-radius:var(--radius-base);font-weight:600;border:none;cursor:pointer}
.modal-btn.secondary{background:#e2e8f0;color:#475569}
.modal-btn.primary{background:#2563eb;color:#fff}
.modal-btn.primary:hover{background:#1d4ed8}
.modal-btn.secondary:hover{background:#cbd5f5}
.orders-empty{padding:40px 0;text-align:center;color:#94a3b8;font-size:14px}
@media(max-width:768px){
    .table-heading{flex-direction:column;align-items:flex-start;gap:12px}
    .table-actions{width:100%}
    .table-actions .el-button{flex:1;text-align:center}
    .stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:480px){
    .stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))}
    .tab-content{padding:16px}
    .custom-table-wrapper{overflow-x:auto}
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
 .layui-btn,
 .action-btn,
 .modal-btn{border-radius:3px!important;box-shadow:none!important}

 .el-button--primary,
 .btn-primary,
 .layui-btn-normal,
 .layui-btn,
 .modal-btn.primary{
     background:rgba(64,158,255,.12)!important;
     border:1px solid rgba(64,158,255,.35)!important;
     color:var(--tint-primary)!important;
 }
 .el-button--primary:hover,.el-button--primary:focus,
 .btn-primary:hover,.btn-primary:focus,
 .layui-btn:hover,.layui-btn:focus,
 .layui-btn-normal:hover,.layui-btn-normal:focus,
 .modal-btn.primary:hover{
     background:rgba(64,158,255,.18)!important;
     border-color:rgba(64,158,255,.5)!important;
     color:var(--tint-primary)!important;
 }

 .el-button--success,
 .btn-success,
 .modal-btn.secondary{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--success:hover,.el-button--success:focus,
 .btn-success:hover,.btn-success:focus,
 .modal-btn.secondary:hover{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 .el-button--danger,
 .btn-danger,
 .layui-btn-danger,
 .action-btn.btn-delete{
     background:rgba(245,108,108,.12)!important;
     border:1px solid rgba(245,108,108,.35)!important;
     color:var(--tint-danger)!important;
 }
 .el-button--danger:hover,.el-button--danger:focus,
 .btn-danger:hover,.btn-danger:focus,
 .layui-btn-danger:hover,.layui-btn-danger:focus,
 .action-btn.btn-delete:hover{
     background:rgba(245,108,108,.18)!important;
     border-color:rgba(245,108,108,.5)!important;
     color:var(--tint-danger)!important;
 }

 .el-button--info,
 .btn-info,
 .action-btn.btn-edit{
     background:rgba(144,147,153,.12)!important;
     border:1px solid rgba(144,147,153,.35)!important;
     color:var(--tint-info)!important;
 }
 .el-button--info:hover,.el-button--info:focus,
 .btn-info:hover,.btn-info:focus,
 .action-btn.btn-edit:hover{
     background:rgba(144,147,153,.18)!important;
     border-color:rgba(144,147,153,.5)!important;
     color:var(--tint-info)!important;
 }

 html.iwk-theme-dark body,html.iwk-theme-dark html{background:#2b2f36;color:#f3f4f6}
 html.iwk-theme-dark .app-content-body{background:#2b2f36}
 html.iwk-theme-dark .help-card{background:#343a43;box-shadow:0 1px 10px rgba(0,0,0,.28)}
 html.iwk-theme-dark .page-title{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .page-title h1{color:#ffffff}
 html.iwk-theme-dark .page-title p{color:rgba(255,255,255,.72)}

 html.iwk-theme-dark .stat-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .stat-card p,
 html.iwk-theme-dark .stat-card span{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .stat-card h3{color:#ffffff}

 html.iwk-theme-dark .tabs-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .tab-nav{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .tab-btn{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .tab-btn.active{color:#ffffff;background:rgba(64,158,255,.14)}
 html.iwk-theme-dark .tab-content{color:#e5e7eb}

 html.iwk-theme-dark .table-heading{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .table-heading h3{color:#ffffff}
 html.iwk-theme-dark .table-responsive{background:#343a43}
 html.iwk-theme-dark .custom-table-wrapper{background:#343a43;border:1px solid rgba(255,255,255,.10);border-radius:3px}
 html.iwk-theme-dark .custom-table thead th{background:#3a404a;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .custom-table tbody td{background:#343a43;color:#e5e7eb;border-bottom-color:rgba(255,255,255,.08)}
 html.iwk-theme-dark .custom-table tbody tr:hover{background:rgba(255,255,255,.06)}
 html.iwk-theme-dark .goods-image{border-color:rgba(255,255,255,.10)}

 html.iwk-theme-dark .status-active{background:rgba(64,158,255,.14);color:#ffffff}
 html.iwk-theme-dark .status-inactive{background:rgba(245,108,108,.18);color:#fecaca}

 html.iwk-theme-dark .order-card{background:#343a43;border-color:rgba(255,255,255,.10);box-shadow:none}
 html.iwk-theme-dark .order-title{color:#ffffff}
 html.iwk-theme-dark .order-details{color:rgba(255,255,255,.72)}
 html.iwk-theme-dark .status-pending{background:rgba(230,162,60,.18);color:#fde68a}
 html.iwk-theme-dark .status-delivered{background:rgba(16,185,129,.16);color:#bbf7d0}
 html.iwk-theme-dark .status-completed{background:rgba(255,255,255,.10);color:rgba(255,255,255,.78)}

 html.iwk-theme-dark .modal-dialog{background:#343a43}
 html.iwk-theme-dark .modal-header{border-bottom-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .modal-header h3{color:#ffffff}
 html.iwk-theme-dark .modal-body{background:#2b2f36;color:#e5e7eb}
 html.iwk-theme-dark .modal-footer{background:#343a43;border-top-color:rgba(255,255,255,.10)}
 html.iwk-theme-dark .modal-close{color:rgba(255,255,255,.70)}
 html.iwk-theme-dark .modal-close:hover{color:#ffffff}
 html.iwk-theme-dark .form-group label{color:rgba(255,255,255,.80)}
 html.iwk-theme-dark .form-group input,
 html.iwk-theme-dark .form-group select,
 html.iwk-theme-dark .form-group textarea{background:#2b2f36;border-color:rgba(255,255,255,.14);color:#ffffff;box-shadow:none}
 html.iwk-theme-dark .form-group input:focus,
 html.iwk-theme-dark .form-group select:focus,
 html.iwk-theme-dark .form-group textarea:focus{border-color:rgba(96,165,250,.65);box-shadow:none}
 html.iwk-theme-dark .form-group input::placeholder,
 html.iwk-theme-dark .form-group textarea::placeholder{color:rgba(255,255,255,.45)}
 html.iwk-theme-dark .image-preview img{border-color:rgba(255,255,255,.10)}

 html.iwk-theme-dark .layui-layer{background:#343a43!important;color:#e5e7eb!important;border:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-title{background:#3a404a!important;color:#ffffff!important;border-bottom:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-content{background:#343a43!important;color:#e5e7eb!important}
 html.iwk-theme-dark .layui-layer-btn{border-top:1px solid rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .layui-layer-btn a{border-radius:3px!important;box-shadow:none!important}
 html.iwk-theme-dark .layui-layer-btn a.layui-layer-btn0{background:rgba(64,158,255,.18)!important;border:1px solid rgba(64,158,255,.45)!important;color:#ffffff!important}
 html.iwk-theme-dark .layui-layer-btn a.layui-layer-btn1{background:rgba(144,147,153,.12)!important;border:1px solid rgba(144,147,153,.35)!important;color:#ffffff!important}

 html,body{-ms-overflow-style:none;scrollbar-width:none}
 html::-webkit-scrollbar,body::-webkit-scrollbar{width:0;height:0}
 .custom-table-wrapper{-ms-overflow-style:none;scrollbar-width:none}
 .custom-table-wrapper::-webkit-scrollbar{width:0;height:0}
 .modal-body{-ms-overflow-style:none;scrollbar-width:none}
 .modal-body::-webkit-scrollbar{width:0;height:0}
</style>

<div class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper" id="fakaAdmin">

      <div class="stat-cards">
        <div class="stat-card">
          <p>商品总数</p>
          <h3 id="stat-total-goods">0</h3>
          <span>全部发卡商品</span>
        </div>
        <div class="stat-card">
          <p>启用中</p>
          <h3 id="stat-active-goods">0</h3>
          <span>展示/可售商品</span>
        </div>
        <div class="stat-card">
          <p>库存总量</p>
          <h3 id="stat-total-stock">0</h3>
          <span>所有商品剩余</span>
        </div>
        <div class="stat-card">
          <p>订单总数</p>
          <h3 id="stat-total-orders">0</h3>
          <span>系统累计订单</span>
        </div>
      </div>

      <div class="tabs-card">
        <div class="tab-nav">
          <button class="tab-btn active" data-tab="goods" onclick="switchTab('goods')">商品管理</button>
          <button class="tab-btn" data-tab="orders" onclick="switchTab('orders')">订单管理</button>
        </div>
        <div class="tab-content">
          <div id="goods-tab" class="tab-panel active-panel">
            <div class="table-heading">
              <h3>发卡商品列表</h3>
              <div class="table-actions">
                <button class="el-button el-button--info" onclick="loadGoods()">刷新</button>
                <button class="el-button el-button--success" onclick="showAddGoodsModal()">新增商品</button>
              </div>
            </div>
            <div class="table-responsive custom-table-wrapper">
              <table class="table custom-table">
                <thead>
                  <tr>
                    <th>图片</th>
                    <th>商品名称</th>
                    <th>价格</th>
                    <th>库存</th>
                    <th>状态</th>
                    <th>排序</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody id="goodsTableBody">
                </tbody>
              </table>
            </div>
          </div>
          <div id="orders-tab" class="tab-panel">
            <div class="table-heading">
              <h3>订单时间线</h3>
              <div class="table-actions">
                <button class="el-button el-button--info" onclick="loadOrders()">刷新订单</button>
              </div>
            </div>
            <div class="orders-list" id="ordersList"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="goodsModal">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="modal-title">添加商品</h3>
      <button class="modal-close" onclick="closeGoodsModal()">×</button>
    </div>
    <div class="modal-body">
      <form id="goodsForm">
        <input type="hidden" id="goods_id" name="id">
        <div class="form-group">
          <label for="goods_name">商品名称 *</label>
          <input type="text" id="goods_name" name="name" required>
        </div>
        <div class="form-group">
          <label for="goods_image">商品图片 URL</label>
          <input type="url" id="goods_image" name="image" placeholder="https://example.com/image.jpg">
          <div class="image-preview" id="imagePreview">
            <img id="previewImg" src="" alt="预览图片">
            <button type="button" class="remove-image" onclick="removeImage()">×</button>
          </div>
        </div>
        <div class="form-group">
          <label for="goods_description">商品介绍</label>
          <textarea id="goods_description" name="description" placeholder="请输入商品详细介绍..."></textarea>
        </div>
        <div class="form-group">
          <label for="goods_price">价格 (金币) *</label>
          <input type="number" id="goods_price" name="price" step="0.01" min="0" required>
        </div>
        <div class="form-group">
          <label for="goods_stock">库存数量 *</label>
          <input type="number" id="goods_stock" name="stock" min="0" required>
        </div>
        <div class="form-group">
          <label for="goods_delivery">发货内容 *</label>
          <textarea id="goods_delivery" name="delivery_content" required placeholder="请输入发货内容，如卡号/卡密等..."></textarea>
        </div>
        <div class="form-group">
          <label for="goods_status">状态</label>
          <select id="goods_status" name="status">
            <option value="1">启用</option>
            <option value="0">禁用</option>
          </select>
        </div>
        <div class="form-group">
          <label for="goods_sort">排序</label>
          <input type="number" id="goods_sort" name="sort" value="0" min="0">
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="modal-btn secondary" onclick="closeGoodsModal()">取消</button>
      <button type="button" class="modal-btn primary" onclick="saveGoods()">保存</button>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  loadGoods();
  loadOrders();
  initImagePreview();
  $(document).on('click', function(e) {
    if ($(e.target).attr('id') === 'goodsModal') {
      closeGoodsModal();
    }
  });
});

function initImagePreview() {
  const imageInput = $('#goods_image');
  const preview = $('#imagePreview');
  const previewImg = $('#previewImg');
  imageInput.on('input', function() {
    const url = $(this).val().trim();
    if (url && isValidImageUrl(url)) {
      previewImg.attr('src', url);
      preview.show();
    } else {
      preview.hide();
    }
  });
  previewImg.on('error', function() {
    preview.hide();
  });
}

function isValidImageUrl(url) {
  const pattern = /^https?:\/\/.+\.(jpg|jpeg|png|gif|webp)(\?.*)?$/i;
  return pattern.test(url);
}

function removeImage() {
  $('#goods_image').val('');
  $('#imagePreview').hide();
}

function switchTab(tab) {
  $('.tab-btn').removeClass('active');
  $('.tab-panel').removeClass('active-panel');
  const targetBtn = $(`.tab-btn[data-tab="${tab}"]`);
  const targetPanel = $(`#${tab}-tab`);
  targetBtn.addClass('active');
  targetPanel.addClass('active-panel');
}

function loadGoods() {
  $.ajax({
    url: '../apisub.php?act=get_admin_faka_goods',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        displayGoods(data.data);
        updateGoodsStats(data.data);
      }
    },
    error: function() {
      layer.msg('加载商品失败', {icon: 2});
    }
  });
}

function updateGoodsStats(goods){
  const total = goods.length;
  const active = goods.filter(item => Number(item.status) === 1).length;
  const stock = goods.reduce((sum,item)=>sum + (parseInt(item.stock,10)||0),0);
  const totalValue = goods.reduce((sum,item)=>{
    const price = parseFloat(item.price) || 0;
    const itemStock = parseInt(item.stock,10) || 0;
    return sum + price * itemStock;
  },0);
  $('#stat-total-goods').text(total);
  $('#stat-active-goods').text(active);
  $('#stat-total-stock').text(stock);
  $('#stat-total-value').text(totalValue.toFixed(2));
}

function displayGoods(goods) {
  const tbody = $('#goodsTableBody');
  tbody.empty();
  if (goods.length === 0) {
    tbody.append('<tr><td colspan="7" class="no-data">暂无商品</td></tr>');
    return;
  }
  goods.forEach(function(item) {
    const row = $(`
      <tr>
        <td>
          ${item.image ? `<img src="${item.image}" class="goods-image" alt="${item.name}">` : '<div class="goods-image" style="background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:12px;">无图</div>'}
        </td>
        <td style="text-align:left;font-weight:600">${item.name}</td>
        <td>${Number(item.price).toFixed(2)} 金币</td>
        <td>${item.stock}</td>
        <td><span class="status-badge ${item.status == 1 ? 'status-active' : 'status-inactive'}">${item.status == 1 ? '启用' : '禁用'}</span></td>
        <td>${item.sort}</td>
        <td>
          <button class="action-btn btn-edit" onclick="editGoods(${item.id})">编辑</button>
          <button class="action-btn btn-delete" onclick="deleteGoods(${item.id})">删除</button>
        </td>
      </tr>
    `);
    tbody.append(row);
  });
}

function loadOrders() {
  $.ajax({
    url: '../apisub.php?act=get_admin_faka_orders',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.code == 1) {
        displayOrders(data.data);
        updateOrderStats(data.data);
      }
    },
    error: function() {
      layer.msg('加载订单失败', {icon: 2});
    }
  });
}

function updateOrderStats(orders){
  $('#stat-total-orders').text(orders.length);
}

function displayOrders(orders) {
  const container = $('#ordersList');
  container.empty();
  if (orders.length === 0) {
    container.append('<div class="orders-empty">暂无订单记录</div>');
    return;
  }
  orders.forEach(function(order) {
    const statusText = order.status == 0 ? '待发货' : order.status == 1 ? '已发货' : '已完成';
    const statusClass = order.status == 0 ? 'status-pending' : order.status == 1 ? 'status-delivered' : 'status-completed';
    const orderItem = $(`
      <div class="order-card">
        <div>
          <p class="order-title">${order.goods_name}</p>
          <p class="order-details">
            订单号：${order.order_no} ｜ 用户ID：${order.uid} ｜ 价格：${order.price} 金币<br>
            下单时间：${new Date(order.addtime * 1000).toLocaleString()}
            ${order.delivery_time ? '<br>发货时间：' + new Date(order.delivery_time * 1000).toLocaleString() : ''}
          </p>
        </div>
        <span class="order-status-pill ${statusClass}">${statusText}</span>
      </div>
    `);
    container.append(orderItem);
  });
}

function saveGoods() {
  const formData = new FormData($('#goodsForm')[0]);
  const data = Object.fromEntries(formData);
  const load = layer.load(2);
  $.ajax({
    url: '../apisub.php?act=save_faka_goods',
    type: 'POST',
    data: data,
    dataType: 'json',
    success: function(result) {
      layer.close(load);
      if (result.code == 1) {
        layer.msg(result.msg, {icon: 1});
        closeGoodsModal();
        loadGoods();
      } else {
        layer.msg(result.msg, {icon: 2});
      }
    },
    error: function() {
      layer.close(load);
      layer.msg('保存失败，请重试', {icon: 2});
    }
  });
}

function editGoods(id) {
  const load = layer.load(2);
  $.ajax({
    url: '../apisub.php?act=get_faka_goods_detail&id=' + id,
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      layer.close(load);
      if (data.code == 1) {
        const goods = data.data;
        $('#goods_id').val(goods.id);
        $('#goods_name').val(goods.name);
        $('#goods_image').val(goods.image);
        $('#goods_description').val(goods.description);
        $('#goods_price').val(goods.price);
        $('#goods_stock').val(goods.stock);
        $('#goods_delivery').val(goods.delivery_content);
        $('#goods_status').val(goods.status);
        $('#goods_sort').val(goods.sort);
        $('#modal-title').text('编辑商品');
        if (goods.image) {
          $('#previewImg').attr('src', goods.image);
          $('#imagePreview').show();
        } else {
          $('#imagePreview').hide();
        }
        $('#goodsModal').addClass('open');
      } else {
        layer.msg(data.msg || '加载商品信息失败', {icon: 2});
      }
    },
    error: function() {
      layer.close(load);
      layer.msg('网络错误，请重试', {icon: 2});
    }
  });
}

function deleteGoods(id) {
  layer.confirm('确认删除此商品？', {
    icon: 3,
    title: '确认删除'
  }, function(index) {
    layer.close(index);
    const load = layer.load(2);
    $.ajax({
      url: '../apisub.php?act=delete_faka_goods',
      type: 'POST',
      data: {id: id},
      dataType: 'json',
      success: function(result) {
        layer.close(load);
        if (result.code == 1) {
          layer.msg(result.msg, {icon: 1});
          loadGoods();
        } else {
          layer.msg(result.msg, {icon: 2});
        }
      },
      error: function() {
        layer.close(load);
        layer.msg('删除失败，请重试', {icon: 2});
      }
    });
  });
}

function showAddGoodsModal() {
  resetForm();
  $('#modal-title').text('添加商品');
  $('#goodsModal').addClass('open');
}

function closeGoodsModal() {
  $('#goodsModal').removeClass('open');
  resetForm();
}

function resetForm() {
  $('#goodsForm')[0].reset();
  $('#goods_id').val('');
  $('#imagePreview').hide();
  $('#goods_image').val('');
}
</script>
</body>
</html>
