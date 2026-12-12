<?php
require_once(__DIR__ . '/shopHead.php');
?>

<style>
/* --- 全局 UI 规范重构 --- */
:root {
  --bg-page: #f8fafc;
  --card-white: #ffffff;
  --text-main: #1e293b;
  --text-sub: #64748b;
  --blue-main: #0284c7;
  --blue-glow: 0 10px 25px -5px rgba(56,189,248,0.14);
  --radius-card: 16px;
  --radius-btn: 10px;
  --radius-inner: 12px;
  --elastic: cubic-bezier(0.34, 1.56, 0.64, 1);
}

body { background: var(--bg-page); font-family: "PingFang SC", system-ui; color: var(--text-main); }

/* 玻璃态卡片容器 */
.glass-card {
  background: var(--card-white);
  border-radius: var(--radius-card);
  border: 1px solid rgba(255,255,255,0.8);
  box-shadow: 0 4px 20px -5px rgba(0,0,0,0.05);
  margin: 15px;
  overflow: hidden;
}

/* 顶部标题栏 */
.card-header-custom {
  display: flex;
  align-items: center;
  padding: 16px 20px;
  border-bottom: 1px solid #f1f5f9;
}
.header-title { display: flex; align-items: center; font-weight: 700; font-size: 16px; color: var(--text-main); }
.header-indicator { width: 4px; height: 16px; border-radius: 4px; margin-right: 10px; background: var(--blue-main); }

/* 搜索栏：紧凑且响应式 */
.search-wrapper {
  padding: 15px 20px;
  background: #fcfdfe;
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  align-items: flex-end;
}
.search-wrapper .el-form-item { margin-bottom: 0; margin-right: 0; }
.search-wrapper .el-form-item__label { 
  font-size: 12px; font-weight: 600; color: var(--text-sub); padding: 0 0 4px 0 !important; line-height: 1 !important;
}

@media screen and (max-width: 768px) {
  .search-wrapper { flex-direction: column; align-items: stretch; }
  .search-wrapper .el-form-item { width: 100%; }
  .search-btn-group { display: flex; gap: 10px; width: 100%; margin-top: 5px; }
  .search-btn-group button { flex: 1; border-radius: var(--radius-btn) !important; }
}

/* 表格样式覆盖 */
.el-table { border-radius: var(--radius-inner); overflow: hidden; }
.el-table th { background-color: #f8fafc !important; color: #475569; font-weight: 600; font-size: 13px; }
.el-table td { padding: 10px 0 !important; }

/* 订单状态标签美化 */
.status-tag { border-radius: 6px; font-weight: 600; border: none; }
.price-text { color: #ea580c; font-family: "Inter", system-ui; font-weight: 700; }
.course-node {
  background: #f1f5f9;
  border-radius: 4px;
  padding: 2px 8px;
  margin-bottom: 4px;
  font-size: 12px;
  display: inline-block;
  max-width: 100%;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* 分页 */
.pagination-container {
  padding: 20px;
  display: flex;
  justify-content: flex-end;
}
@media screen and (max-width: 768px) {
  .pagination-container { justify-content: center; }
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
                <span>订单列表</span>
            </div>
        </div>

        <div class="search-wrapper">
            <el-form :inline="true" :model="searchForm" size="small" label-position="top">
                <el-form-item label="订单号">
                    <el-input v-model="searchForm.order_no" placeholder="输入订单号..." style="width: 200px;"></el-input>
                </el-form-item>
                <el-form-item label="支付状态">
                    <el-select v-model="searchForm.status" placeholder="选择状态" style="width: 130px;">
                        <el-option label="全部" value=""></el-option>
                        <el-option label="待支付" value="pending"></el-option>
                        <el-option label="处理中" value="processing"></el-option>
                        <el-option label="已完成" value="completed"></el-option>
                    </el-select>
                </el-form-item>
                <el-form-item class="search-btn-group">
                    <el-button type="primary" @click="getOrders" icon="el-icon-search" style="border-radius: 8px;">查询</el-button>
                    <el-button @click="resetSearch" icon="el-icon-refresh-right" style="border-radius: 8px;">重置</el-button>
                </el-form-item>
            </el-form>
        </div>

        <div style="padding: 0 15px;">
            <el-table :data="orders" v-loading="loading" style="width: 100%" size="small">
                <el-table-column prop="order_no" label="订单号" min-width="160"></el-table-column>
                
                <el-table-column prop="amount" label="金额" width="90">
                    <template slot-scope="scope">
                        <span class="price-text">¥{{ scope.row.amount }}</span>
                    </template>
                </el-table-column>
                
                <el-table-column prop="payment_method" label="方式" width="90">
                    <template slot-scope="scope">
                        <i :class="scope.row.payment_method === 'wxpay' ? 'el-icon-chat-dot-round' : 'el-icon-wallet'" 
                           :style="{color: scope.row.payment_method === 'wxpay' ? '#07c160' : '#1677ff'}"></i>
                        <span style="font-size: 12px; margin-left: 4px;">{{ scope.row.payment_method === 'wxpay' ? '微信' : '支付宝' }}</span>
                    </template>
                </el-table-column>
                
                <el-table-column prop="status" label="状态" width="90" align="center">
                    <template slot-scope="scope">
                        <el-tag :type="getStatusType(scope.row.status)" size="mini" effect="dark" class="status-tag">
                            {{ getStatusText(scope.row.status) }}
                        </el-tag>
                    </template>
                </el-table-column>

                <el-table-column label="购买信息" min-width="150">
                    <template slot-scope="scope">
                        <div style="font-size: 11px; color: var(--text-sub);">账号: <span style="color:var(--text-main)">{{scope.row.user_account}}</span></div>
                        <div style="font-size: 11px; color: var(--text-sub);">密码: <span style="color:var(--text-main)">{{scope.row.user_password}}</span></div>
                    </template>
                </el-table-column>

                <el-table-column prop="courses" label="课程内容" min-width="150" show-overflow-tooltip>
                    <template slot-scope="scope">
                        <template v-if="scope.row.courses">
                            <div v-for="(course, index) in parseCourses(scope.row.courses)" :key="index" class="course-node">
                                {{ course.name }}
                            </div>
                        </template>
                    </template>
                </el-table-column>

                <el-table-column prop="seller" label="卖家" v-if="isAdmin" width="100"></el-table-column>
                
                <el-table-column prop="create_time" label="创建时间" width="150"></el-table-column>
                
                <el-table-column label="操作" width="90" fixed="right" align="center">
                    <template slot-scope="scope">
                        <el-button 
                            v-if="scope.row.status === 'pending'"
                            size="mini" 
                            type="success" 
                            plain
                            style="border-radius: 6px; padding: 4px 8px;"
                            @click="handleCompensate(scope.row)">
                            补单
                        </el-button>
                        <el-button 
                            v-else
                            size="mini" 
                            type="info" 
                            disabled
                            style="border-radius: 6px; padding: 4px 8px;"
                            plain>
                            补单
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>
        </div>

        <div class="pagination-container">
            <el-pagination
                @size-change="handleSizeChange"
                @current-change="handleCurrentChange"
                :current-page="page"
                :page-sizes="[10, 20, 50]"
                :page-size="limit"
                layout="total, prev, pager, next"
                :total="total"
                small>
            </el-pagination>
        </div>
    </div>
</div>
  </div>
</div>

<?php require_once(__DIR__ . '/shopFooter.php');?>

<script>
new Vue({
    el: '#app',
    data() {
        return {
            loading: false,
            orders: [],
            page: 1,
            limit: 10,
            total: 0,
            isAdmin: false,
            searchForm: {
                order_no: '',
                status: ''
            }
        }
    },
    mounted() {
        this.getOrders()
    },
    methods: {
        getOrders() {
            this.loading = true
            axios.post('/shopapi.php?act=getPaymentOrders', {
                page: this.page,
                limit: this.limit,
                ...this.searchForm
            }).then(res => {
                if(res.data.code === 1) {
                    this.orders = res.data.data.orders
                    this.total = res.data.data.total
                    this.isAdmin = res.data.data.isAdmin
                } else {
                    this.$message.error(res.data.msg)
                }
            }).finally(() => {
                this.loading = false
            })
        },
        handleSizeChange(val) {
            this.limit = val
            this.getOrders()
        },
        handleCurrentChange(val) {
            this.page = val
            this.getOrders()
        },
        resetSearch() {
            this.searchForm = { order_no: '', status: '' }
            this.page = 1
            this.getOrders()
        },
        getStatusType(status) {
            const types = { 'pending': 'warning', 'processing': 'primary', 'completed': 'success' }
            return types[status] || 'info'
        },
        getStatusText(status) {
            const texts = { 'pending': '待支付', 'processing': '处理中', 'completed': '已完成' }
            return texts[status] || status
        },
        parseCourses(coursesStr) {
            try {
                const data = JSON.parse(coursesStr);
                return Array.isArray(data) ? data : [];
            } catch (e) {
                return [];
            }
        },
        handleCompensate(row) {
            this.$confirm('确认手动为此订单补单吗？', '补单确认', {
                confirmButtonText: '确定补单',
                cancelButtonText: '取消',
                type: 'warning',
                roundButton: true
            }).then(() => {
                axios.post('/shopapi.php?act=compensateOrder', {
                    order_no: row.order_no
                }).then(res => {
                    if(res.data.code === 1) {
                        this.$message.success('补单操作成功');
                        this.getOrders();
                    } else {
                        this.$message.error(res.data.msg);
                    }
                })
            }).catch(() => {})
        }
    }
})
</script>
