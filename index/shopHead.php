<?php
// 用绝对路径引入，避免不同工作目录/被其它入口包含时相对路径失效
require_once(__DIR__ . '/../confing/common.php');

// 登录态容错：$islogin 由 common.php 在 admin_token 校验通过后置 1，
// 未定义时视为未登录（避免 PHP 7.x 下的 notice 或意外分支）
if (!isset($islogin) || $islogin != 1 || empty($userrow)) {
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

// --- 仅美化拦截页面：账户余额不足 10 元 ---
if (isset($userrow['money']) && $userrow['money'] < 10) {
    exit('
    <!DOCTYPE html>
    <html lang="zh">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
        <title>访问受限</title>
        <style>
            body, html { margin: 0; padding: 0; height: 100%; width: 100%; background: #f8fafc; font-family: -apple-system, sans-serif; }
            .container { display: flex; align-items: center; justify-content: center; height: 100vh; width: 100vw; }
            .card { 
                width: 88%; max-width: 360px; padding: 45px 25px; 
                background: #ffffff; border-radius: 28px; text-align: center;
                box-shadow: 0 15px 35px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.02);
            }
            .icon { font-size: 50px; margin-bottom: 20px; }
            .title { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
            .content { font-size: 14px; color: #64748b; line-height: 1.7; margin-bottom: 30px; }
            .money-tag { color: #ef4444; font-weight: bold; font-family: "Monaco", monospace; }
            .btn-pay { 
                display: block; text-decoration: none; background: #3b82f6; color: #fff; 
                padding: 15px; border-radius: 16px; font-weight: 600; font-size: 15px;
                box-shadow: 0 8px 15px rgba(59, 130, 246, 0.2); transition: 0.2s ease;
            }
            .btn-pay:active { transform: scale(0.96); opacity: 0.9; }
            .btn-home { display: block; margin-top: 20px; font-size: 13px; color: #94a3b8; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
                <div class="icon">🎟️</div>
                <div class="title">由于余额不足无法进入</div>
                <div class="content">
                    进入商城需账户余额满 <b>10.00</b> 元<br>
                    您当前账户余额：<span class="money-tag">￥'.number_format($userrow['money'], 2).'</span>
                </div>
                <a href="pay.php" class="btn-pay">立即前往充值</a>
                <a href="home.php" class="btn-home">返回首页</a>
            </div>
        </div>
    </body>
    </html>
    ');
}
// --- 拦截页面结束 ---

?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <style>
        html {
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        html.ready {
            visibility: visible;
            opacity: 1;
        }
        
        /* 添加全局loading样式 */
        .page-loading {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: none;
        }
        .page-loading.active {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
    
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="../shop/static/css/element.css">
    <script src="../shop/static/js/vue.min.js"></script>
    <script src="../shop/static/js/vue-resource.min.js"></script>
    <script src="../shop/static/js/axios.min.js"></script>
    <script src="../shop/static/js/element.js"></script>
    <div class="page-loading">
        <div class="el-loading-spinner">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none"/>
            </svg>
            <p class="el-loading-text">加载中...</p>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            document.documentElement.classList.add('ready');
        });
        
        // 添加全局loading控制函数
        window.showLoading = function() {
            document.querySelector('.page-loading').classList.add('active');
        }
        window.hideLoading = function() {
            document.querySelector('.page-loading').classList.remove('active');
        }
        
        // 修改路由变化监听逻辑
        window.addEventListener('beforeunload', function(event) {
            if (event.currentTarget.performance.navigation.type !== 1) {
                showLoading();
            }
        });
    </script>

<style>
/* 调整选择器样式 */
.el-pagination .el-select .el-input {
    width: 110px;
}

/* 确保页码按钮显示正常 */
.el-pagination .el-pager li {
    min-width: 30px;
}

/* 其他公共样式 */
.el-main {
    background: #f0f2f5;
}

.box-card {
    margin-bottom: 20px;
}

.el-card__header {
    padding: 15px 20px;
    border-bottom: 1px solid #ebeef5;
    box-sizing: border-box;
}

.el-card__header .el-button {
    float: right;
    margin-top: -5px;
}

.el-table {
    margin-bottom: 20px;
}

.el-dialog__body {
    padding: 20px 20px 0;
}

.el-dialog__footer {
    padding: 10px 20px 20px;
}
/* 响应式样式 */
@media screen and (max-width: 768px) {
  .el-main {
    padding: 0 !important;
  }
  .el-card__header {
    padding: 10px 15px;
  }
  .el-card__body {
    padding: 15px !important;
  }
  .el-form-item__label {
    float: none !important;
    text-align: left !important;
    padding: 0 0 8px !important;
    line-height: 1.4 !important;
  }
  .el-form-item__content {
    margin-left: 0 !important;
  }
  .el-dialog__body {
        padding: 15px 15px 0;
  }
  .el-form-item {
      margin-bottom: 15px;
  }
  .el-dialog__footer {
      padding: 10px 15px 15px;
  }
  .el-button {
      padding: 9px 15px;
  }
  .el-input__inner {
      height: 36px;
      line-height: 36px;
  }
  .table-header {
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
  }
  .table-actions {
    flex-wrap: wrap;
    gap: 8px;
  }  
  .el-dialog {
    width: 90% !important;
    margin: 5vh auto !important;
  }
  .el-descriptions-item__label {
    width: 100px;
  }
  .el-descriptions-item__content .el-button {
    margin: 4px;
  }
  .el-button-group {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    width: 100%;
  }
  .el-button-group .el-button {
    flex: 1;
    min-width: auto;
    margin: 0 !important;
  }
  .header-btns {
    float: none;
    width: 100%;
    margin-top: 10px;
    display: flex;
    justify-content: flex-start;
  }
  .el-table .el-button-group {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
  }
  .el-table .el-button-group .el-button {
    padding: 5px 8px;
    font-size: 12px;
  }
  .search-bar .el-form-item {
    margin-right: 0;
    margin-bottom: 10px;
    width: 100%;
  }
  .search-bar .el-select,
  .search-bar .el-input {
    width: 100%;
  }
  .el-message-box {
    width: 90% !important;
    max-width: 420px;
    margin: 0 auto;
  }
  .el-message-box__header { padding: 15px; }
  .el-message-box__content { padding: 15px; font-size: 14px; }
  .el-message-box__btns { padding: 10px 15px 15px; }
  .el-message-box__btns .el-button { min-width: 80px; padding: 8px 15px; font-size: 14px; }
}

.table-container { height: 600px; }
.el-table { height: auto !important; }
.el-table__header-wrapper { position: sticky !important; top: 0; z-index: 2; background: #fff; }
.el-table__row { height: 45px; }
.el-table .cell { line-height: 20px; padding: 8px 12px; }
.el-table__body-wrapper::-webkit-scrollbar { width: 6px; }
.el-table__body-wrapper::-webkit-scrollbar-thumb { background: #ddd; border-radius: 3px; }
.el-table__body-wrapper::-webkit-scrollbar-track { background: #f5f5f5; }

@media screen and (max-width: 768px) {
    .table-container {
        height: calc(100vh - 200px);
    }
    .el-table__row {
        height: 40px;
    }
}
</style>
</head>
<?php
if($userrow['active']=="0"){
    alert('您的账号已被封禁！','login');
}
?>
<body>
</body>
</html>
