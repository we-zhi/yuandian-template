<style>
  /* 卡片基础样式 */
    .box-card {
      border: none !important;
      border-radius: 12px !important;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04) !important;
    }
/* 分页容器样式优化 */
.pagination-container {
    padding: 15px 0;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.pagination-info {
    color: #606266;
    font-size: 13px;
}

/* 移动端适配 */
@media screen and (max-width: 768px) {
    .pagination-container {
        justify-content: center;
        flex-direction: column;
        gap: 10px;
    }
    
    .pagination-info {
        order: 2;
    }
    
    .el-pagination {
        order: 1;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
    }
    
    /* 移动端隐藏部分元素 */
    .el-pagination .el-pagination__sizes {
        display: none !important;
    }
    
    .el-pagination .el-pagination__jump {
        display: none !important;
    }
    
    /* 优化移动端按钮大小和间距 */
    .el-pagination .el-pager li {
        min-width: 30px;
        margin: 0 2px;
    }
    
    .el-pagination .btn-prev,
    .el-pagination .btn-next {
        padding: 0 8px;
        min-width: 30px;
    }
    
    /* 调整移动端字体大小 */
    .el-pagination {
        font-size: 13px;
    }
    
    .el-pagination button {
        font-size: 13px;
    }
}

/* 表格响应式处理 */
@media screen and (max-width: 768px) {
    .el-table {
        width: 100%;
        overflow-x: auto;
    }
    
    /* 确保表格内容在移动端也能完整显示 */
    .el-table__body-wrapper {
        overflow-x: auto;
    }
}
</style>