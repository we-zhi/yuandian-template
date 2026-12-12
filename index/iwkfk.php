<?php
include('headiwk.php');
?>
<link rel="stylesheet" href="../assets/css/main.css"/>
<style>
.faka-container{padding:24px;background:#f8f9fa;min-height:100vh}
.faka-header{background:#fff;padding:32px;border-radius:8px;margin-bottom:24px;box-shadow:0 2px 12px rgba(0,0,0,.08);border:1px solid #e4e7ed}
.header-content{display:flex;justify-content:space-between;align-items:center}
.header-left h2{margin:0 0 8px 0;font-size:24px;font-weight:500;color:#303133}
.header-left p{margin:0;color:#909399;font-size:14px}
.header-right .balance-info{text-align:right}
.balance-label{font-size:14px;color:#909399;margin-bottom:8px}
.balance-amount{font-size:28px;font-weight:600;color:#e6a23c}
.goods-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:24px;margin-bottom:32px}
.goods-card{background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);transition:all .3s ease;border:1px solid #e4e7ed}
.goods-card:hover{transform:translateY(-4px);box-shadow:0 8px 24px rgba(0,0,0,.12)}
.goods-image{width:100%;height:200px;background:#f5f7fa;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.goods-image img{width:100%;height:100%;object-fit:cover}
.goods-image .no-image{color:#c0c4cc;font-size:48px}
.goods-content{padding:24px}
.goods-title{font-size:16px;font-weight:500;color:#303133;margin-bottom:12px;line-height:1.4}
.goods-description{color:#606266;font-size:14px;line-height:1.6;margin-bottom:16px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.goods-footer{display:flex;justify-content:space-between;align-items:center;margin-top:16px}
.goods-price{font-size:20px;font-weight:600;color:#e6a23c}
.goods-stock{font-size:12px;color:#909399;margin-top:4px}
.buy-btn{background:#409eff;color:#fff;border:none;padding:8px 16px;border-radius:4px;cursor:pointer;font-size:14px;font-weight:500;transition:all .3s ease}
.buy-btn:hover{background:#66b1ff}
.buy-btn:disabled{background:#c0c4cc;cursor:not-allowed}
.no-goods{text-align:center;padding:80px 20px;color:#909399;background:#fff;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,.08);border:1px solid #e4e7ed}
.no-goods h3{font-size:18px;margin-bottom:8px;color:#909399}
.delivery-modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999}
.delivery-content{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;padding:32px;border-radius:8px;max-width:500px;width:90%;max-height:80vh;overflow-y:auto;box-shadow:0 8px 24px rgba(0,0,0,.15)}
.delivery-header{text-align:center;margin-bottom:24px}
.delivery-header h3{margin:0;color:#303133;font-size:18px;font-weight:500}
.delivery-body{margin-bottom:24px}
.delivery-text{background:#f5f7fa;padding:16px;border-radius:4px;border-left:4px solid #409eff;font-size:14px;line-height:1.6;white-space:pre-wrap;color:#606266}
.delivery-footer{text-align:center}
.close-btn{background:#909399;color:#fff;border:none;padding:8px 24px;border-radius:4px;cursor:pointer;font-size:14px;font-weight:500;transition:all .3s ease}
.close-btn:hover{background:#a6a9ad}
::-webkit-scrollbar{display:none}
*{scrollbar-width:none;-ms-overflow-style:none}
@media (max-width:768px){.faka-container{padding:16px}
.faka-header{padding:24px 16px}
.faka-header h2{font-size:20px}
.goods-grid{grid-template-columns:1fr;gap:16px}
.goods-content{padding:16px}
.balance-info{padding:16px}
.balance-amount{font-size:18px}
.delivery-content{padding:24px 16px;width:95%}
}
@media (max-width:480px){.goods-footer{flex-direction:column;align-items:flex-start;gap:12px}
.buy-btn{width:100%}
}
</style>

<div class="faka-container">
    <div class="faka-header">
        <div class="header-content">
            <div class="header-left">
                <h2>发卡商城</h2>
                <p>使用金币余额购买各类发卡商品</p>
            </div>
            <div class="header-right">
                <div class="balance-info">
                    <div class="balance-label">我的金币余额</div>
                    <div class="balance-amount"><?php echo $userrow['coin']; ?> 金币</div>
                </div>
            </div>
        </div>
    </div>

    <div class="goods-grid" id="goodsGrid">
    </div>

    <div class="no-goods" id="noGoods" style="display: none;">
        <h3>暂无商品</h3>
        <p>管理员还未添加任何发卡商品</p>
    </div>
</div>
<div class="delivery-modal" id="deliveryModal">
    <div class="delivery-content">
        <div class="delivery-header">
            <h3>购买成功</h3>
        </div>
        <div class="delivery-body">
            <div class="delivery-text" id="deliveryText"></div>
        </div>
        <div class="delivery-footer">
            <button class="close-btn" onclick="closeDeliveryModal()">关闭</button>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadGoods();
});

function loadGoods() {
    $.ajax({
        url: '../apisub.php?act=get_faka_goods',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.code == 1) {
                displayGoods(data.data);
            } else {
                $('#noGoods').show();
            }
        },
        error: function() {
            layer.msg('加载商品失败', {icon: 2});
        }
    });
}

function displayGoods(goods) {
    const grid = $('#goodsGrid');
    grid.empty();
    
    if (goods.length === 0) {
        $('#noGoods').show();
        return;
    }
    
    $('#noGoods').hide();
    
    goods.forEach(function(item) {
        const card = $(`
            <div class="goods-card">
                <div class="goods-image">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}">` : '<div class="no-image">暂无图片</div>'}
                </div>
                <div class="goods-content">
                    <div class="goods-title">${item.name}</div>
                    <div class="goods-description">${item.description || '暂无介绍'}</div>
                    <div class="goods-footer">
                        <div>
                            <div class="goods-price">${item.price} 金币</div>
                            <div class="goods-stock">库存: ${item.stock}</div>
                        </div>
                        <button class="buy-btn" onclick="buyGoods(${item.id})" ${item.stock <= 0 ? 'disabled' : ''}>
                            ${item.stock <= 0 ? '缺货' : '立即购买'}
                        </button>
                    </div>
                </div>
            </div>
        `);
        grid.append(card);
    });
}

function buyGoods(goodsId) {
    layer.confirm('确认购买此商品？', {
        icon: 3,
        title: '确认购买'
    }, function(index) {
        layer.close(index);
        
        const load = layer.load(2);
        $.ajax({
            url: '../apisub.php?act=buy_faka_goods',
            type: 'POST',
            data: {goods_id: goodsId},
            dataType: 'json',
            success: function(data) {
                layer.close(load);
                if (data.code == 1) {
                    showDeliveryModal(data.data.delivery_content);
                    loadGoods(); // 刷新商品列表
                    // 刷新余额显示
                    $('.balance-amount').text(data.data.new_balance + ' 金币');
                } else {
                    layer.msg(data.msg, {icon: 2});
                }
            },
            error: function() {
                layer.close(load);
                layer.msg('购买失败，请重试', {icon: 2});
            }
        });
    });
}

function showDeliveryModal(content) {
    $('#deliveryText').text(content);
    $('#deliveryModal').show();
}

function closeDeliveryModal() {
    $('#deliveryModal').hide();
}

// 点击模态框外部关闭
$(document).click(function(e) {
    if (e.target.id === 'deliveryModal') {
        closeDeliveryModal();
    }
});
</script>
</body>
</html>
