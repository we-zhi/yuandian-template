<?php
require_once(__DIR__ . '/shopHead.php');
?>

<style>
/* --- 深度优化布局规范 --- */
:root {
  --bg-page: #f8fafc;
  --card-white: #ffffff;
  --text-main: #1e293b;
  --blue-main: #0284c7;
  --radius-card: 16px;
  --radius-inner: 10px;
  --elastic: cubic-bezier(0.34, 1.56, 0.64, 1);
}

body { background: var(--bg-page); font-family: "PingFang SC", system-ui; }

/* 玻璃态卡片容器 */
.glass-card {
  background: var(--card-white);
  border-radius: var(--radius-card);
  box-shadow: 0 4px 20px -5px rgba(0,0,0,0.05);
  margin: 12px;
  overflow: hidden;
}

.card-header-custom {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 16px;
  border-bottom: 1px solid #f1f5f9;
}
.header-title { display: flex; align-items: center; font-weight: 700; font-size: 15px; }
.header-indicator { width: 4px; height: 14px; border-radius: 4px; margin-right: 8px; background: var(--blue-main); }

/* 搜索栏优化：紧凑型 */
.search-wrapper {
  padding: 12px 16px;
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
@media screen and (max-width: 768px) {
  .search-wrapper .el-input { flex: 1; min-width: 150px; }
  .search-btn-group { display: flex; gap: 8px; }
}

/* --- 表格操作列优化 (解决你反馈的布局浪费) --- */
.action-container {
  display: flex;
  flex-wrap: nowrap; /* 强制不换行，除非空间实在不足 */
  gap: 4px;
  justify-content: flex-start;
  align-items: center;
}

/* 针对移动端缩小按钮间距和文字 */
@media screen and (max-width: 768px) {
  .el-table__fixed-right { box-shadow: -2px 0 8px rgba(0,0,0,0.05); }
  .action-container { gap: 2px; }
  .btn-mini-compact {
    padding: 6px 8px !important;
    font-size: 11px !important;
    margin-left: 0 !important;
  }
}

.el-table th { background-color: #f8fafc !important; font-size: 13px; }
.el-table td { padding: 8px 0 !important; }

.pagination-container {
  padding: 15px;
  display: flex;
  justify-content: flex-end;
}

/* 成本价面板 */
.cost-panel{background:#f8f9fb;border:1px solid #e6eaf2;border-radius:3px;padding:14px;margin-bottom:16px}
.cost-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;font-size:13px;border-bottom:1px dashed #e9ecef}
.cost-row:last-of-type{border-bottom:none}
.cost-label{color:#6b7280;font-weight:600}
.cost-value{font-weight:700;font-variant-numeric:tabular-nums}
.cost-value.cost{color:#e6a23c}
.cost-value.sell{color:#f56c6c}
.cost-value.profit{color:#67c23a}
.cost-value.loss{color:#f56c6c}
.cost-value.ratio{color:#409eff}
.cost-hint{margin-top:10px;padding-top:10px;border-top:1px solid #e9ecef;font-size:12px;color:#909399;line-height:1.6}
.cost-hint b{color:#409eff}

@media (max-width:768px){
  .cost-panel{padding:11px}
  .cost-row{font-size:12.5px;padding:6px 0}
}

/* ===== 统一为后台标准布局（与 kmguanli/class/fenlei 一致） ===== */
:root{--bg-page:#f5f5f5;--radius-card:0;--radius-inner:3px;--radius-btn:3px;}
body{background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#1f2d3d;}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh;}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.07);min-height:calc(100vh - 24px);}
.real-content-wrapper{padding:24px;}
.glass-card{background:transparent!important;border-radius:0!important;box-shadow:none!important;margin:0!important;overflow:visible!important;}
.card-header-custom{display:flex;align-items:center;justify-content:space-between;padding:0 0 16px!important;border-bottom:1px solid #eceff3!important;margin-bottom:20px!important;}
.header-title,.card-header-custom>span,.card-header-custom>div:first-child{font-weight:600!important;font-size:18px!important;color:#1f2d3d!important;display:flex;align-items:center;gap:10px;}
.header-indicator{width:4px!important;height:18px!important;border-radius:2px!important;margin-right:0!important;background:#409eff!important;}
.el-table th{background-color:#f8f9fb!important;color:#4b5563!important;font-weight:600!important;font-size:13px!important;}
.el-table td{font-size:13px!important;}
.el-button{border-radius:3px!important;}
.el-input__inner{border-radius:3px!important;border-color:#dcdfe6!important;height:36px!important;line-height:36px!important;}
.pagination-container{display:flex;justify-content:flex-end;padding:16px 0 0!important;}
html.iwk-theme-dark body,html.iwk-theme-dark .app-content-body{background:#2b2f36!important;}
html.iwk-theme-dark .help-card{background:#343a43!important;box-shadow:0 1px 10px rgba(0,0,0,.28)!important;}
html.iwk-theme-dark .card-header-custom{border-bottom-color:rgba(255,255,255,.10)!important;}
html.iwk-theme-dark .header-title,html.iwk-theme-dark .card-header-custom>span{color:#fff!important;}
@media(max-width:768px){.real-content-wrapper{padding:14px;}}
</style>

<div class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper" id="app">
    <div class="glass-card">
        <div class="card-header-custom">
            <div class="header-title">
                <div class="header-indicator"></div>
                <span>网课配置</span>
            </div>
            <el-button type="primary" size="mini" icon="el-icon-plus" @click="showAddDialog" style="border-radius: 8px;">添加课程</el-button>
        </div>
        
        <div class="search-wrapper">
            <el-input 
                v-model="keyword" 
                placeholder="名称搜索..." 
                size="small"
                prefix-icon="el-icon-search"
                @keyup.enter.native="search">
            </el-input>
            <div class="search-btn-group">
                <el-button type="primary" size="small" @click="search" style="border-radius: 8px;">查询</el-button>
                <el-button size="small" @click="resetSearch" icon="el-icon-refresh" style="border-radius: 8px;"></el-button>
            </div>
        </div>

        <el-table :data="tableData" v-loading="loading" style="width: 100%" size="small">
            <el-table-column prop="id" label="ID" width="55"></el-table-column>
            <el-table-column prop="name" label="课程名称" min-width="120" show-overflow-tooltip></el-table-column>
            <el-table-column prop="price" label="价格" width="70">
                <template slot-scope="scope">
                    <span style="color: #ef4444; font-weight: bold;">{{scope.row.price}}</span>
                </template>
            </el-table-column>
            <el-table-column label="操作" width="165" fixed="right">
                <template slot-scope="scope">
                    <div class="action-container">
                        <el-button class="btn-mini-compact" type="primary" size="mini" plain @click="editPrice(scope.row)">改价</el-button>
                        <el-button class="btn-mini-compact" :type="scope.row.status == 1 ? 'warning' : 'success'" size="mini" plain
                            @click="toggleStatus(scope.row)">
                            {{scope.row.status == 1 ? '下架' : '上架'}}
                        </el-button>
                        <el-button class="btn-mini-compact" type="danger" size="mini" plain @click="deleteItem(scope.row)">删除</el-button>
                    </div>
                </template>
            </el-table-column>
        </el-table>

        <div class="pagination-container">
            <el-pagination
                @current-change="handleCurrentChange"
                :current-page="currentPage"
                :page-size="pageSize"
                layout="total, prev, pager, next"
                :total="total"
                small>
            </el-pagination>
        </div>
    </div>

    <el-dialog title="添加课程" :visible.sync="dialogVisible" width="95%" top="5vh" custom-class="glass-dialog">
        <div class="search-wrapper" style="padding: 0 0 10px 0;">
            <el-input v-model="addCourseKeyword" placeholder="输入名称..." size="small" style="width: 150px;"></el-input>
            <el-button type="primary" size="small" @click="searchCourse">搜索</el-button>
        </div>
        
        <el-table :data="courseList" v-loading="courseLoading" @selection-change="handleSelectionChange" max-height="350" size="mini">
            <el-table-column type="selection" width="40"></el-table-column>
            <el-table-column prop="name" label="课程名称"></el-table-column>
            <el-table-column prop="price" label="价格" width="60"></el-table-column>
        </el-table>
        
        <div slot="footer">
            <el-button @click="dialogVisible = false" size="small">取消</el-button>
            <el-button type="primary" @click="addCourse" size="small">确认添加</el-button>
        </div>
    </el-dialog>

    <el-dialog title="编辑商品" :visible.sync="priceDialogVisible" width="90%" top="10vh" max-width="480px">
        <el-form :model="priceForm" label-position="top" size="small">
            <el-form-item label="名称"><el-input v-model="priceForm.name"></el-input></el-form-item>

            <!-- 成本价参考：让店主清楚自己买多少钱、卖多少钱、赚多少 -->
            <div class="cost-panel">
                <div class="cost-row">
                    <span class="cost-label">上游成本价</span>
                    <span class="cost-value cost">¥{{ formatMoney(priceForm.cost_price) }}</span>
                </div>
                <div class="cost-row">
                    <span class="cost-label">我的售价</span>
                    <span class="cost-value sell">¥{{ formatMoney(priceForm.price) }}</span>
                </div>
                <div class="cost-row">
                    <span class="cost-label">单笔利润</span>
                    <span class="cost-value" :class="profit >= 0 ? 'profit' : 'loss'">
                        ¥{{ formatMoney(profit) }}
                    </span>
                </div>
                <div class="cost-row">
                    <span class="cost-label">加价倍率</span>
                    <span class="cost-value ratio">{{ costRatio }}</span>
                </div>
                <div class="cost-hint">
                    加价倍率 = 我的售价 ÷ 上游成本价。<b>1.5</b> 表示加价 50%，<b>2</b> 表示翻倍。
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <el-form-item label="价格" style="flex: 1;"><el-input v-model="priceForm.price" type="number"></el-input></el-form-item>
                <el-form-item label="排序" style="flex: 1;"><el-input-number v-model="priceForm.sort" style="width: 100%;"></el-input-number></el-form-item>
            </div>
        </el-form>
        <div slot="footer">
            <el-button type="primary" @click="updatePrice" size="small" style="width: 100%;">保存修改</el-button>
        </div>
    </el-dialog>
</div>
  </div>
</div>

<script>
new Vue({
    el: '#app',
    data() {
        return {
            loading: false, courseLoading: false,
            keyword: '', tableData: [], currentPage: 1, pageSize: 10, total: 0,
            dialogVisible: false, priceDialogVisible: false,
            priceForm: { id: '', price: '', name: '', description: '', sort: 0, cost_price: 0 },
            addCourseKeyword: '', courseList: [], coursePage: 1, coursePageSize: 10, courseTotal: 0,
            multipleSelection: []
        }
    },
    mounted() { this.fetchData() },
    computed: {
        // 单笔利润 = 售价 - 成本
        profit() {
            var sell = parseFloat(this.priceForm.price) || 0;
            var cost = parseFloat(this.priceForm.cost_price) || 0;
            return sell - cost;
        },
        // 加价倍率 = 售价 / 成本
        costRatio() {
            var sell = parseFloat(this.priceForm.price) || 0;
            var cost = parseFloat(this.priceForm.cost_price) || 0;
            if (cost <= 0) return '—';
            return (sell / cost).toFixed(2) + ' 倍';
        }
    },
    methods: {
        formatMoney(v) {
            var n = parseFloat(v);
            return isNaN(n) ? '0.00' : n.toFixed(2);
        },
        fetchData() {
            this.loading = true
            axios.post('/shopapi.php?act=getMyProducts', {
                page: this.currentPage, limit: this.pageSize, keyword: this.keyword
            }).then(res => {
                if(res.data.code === 1) {
                    this.tableData = res.data.data.products;
                    this.total = res.data.data.total;
                }
            }).finally(() => { this.loading = false });
        },
        showAddDialog() { this.dialogVisible = true; this.fetchCourseList(); },
        handleSelectionChange(val) { this.multipleSelection = val; },
        handleCurrentChange(val) { this.currentPage = val; this.fetchData(); },
        search() { this.currentPage = 1; this.fetchData(); },
        resetSearch() { this.keyword = ''; this.search(); },
        editPrice(row) { this.priceForm = { ...row }; this.priceDialogVisible = true; },
        updatePrice() {
            axios.post('/shopapi.php?act=shopUpdatePrice', this.priceForm).then(res => {
                if(res.data.code === 1) { this.$message.success('已更新'); this.priceDialogVisible = false; this.fetchData(); }
            });
        },
        toggleStatus(row) {
            axios.post('/shopapi.php?act=shopToggleStatus', { id: row.id }).then(res => {
                if(res.data.code === 1) { this.fetchData(); }
            });
        },
        deleteItem(row) {
            this.$confirm('确定删除？').then(() => {
                axios.post('/shopapi.php?act=deleteProduct', { id: row.id }).then(res => { this.fetchData(); });
            });
        },
        fetchCourseList() {
            this.courseLoading = true;
            axios.post('/shopapi.php?act=getCourseList', {
                page: this.coursePage, limit: this.coursePageSize, keyword: this.addCourseKeyword
            }).then(res => {
                this.courseList = res.data.data.courses;
                this.courseTotal = res.data.data.total;
            }).finally(() => { this.courseLoading = false });
        },
        searchCourse() { this.fetchCourseList(); },
        addCourse() {
            const ids = this.multipleSelection.map(i => i.cid);
            axios.post('/shopapi.php?act=addShopCourse', { course_ids: ids }).then(res => {
                if(res.data.code === 1) { this.dialogVisible = false; this.fetchData(); }
            });
        }
    }
})
</script>
