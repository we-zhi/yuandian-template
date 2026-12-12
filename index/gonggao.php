<?php
$title = '公告管理系统';
require_once('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 6px 16px rgba(15,23,42,.05);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:22px 20px 28px}
.filter-card{display:flex;gap:14px;align-items:flex-end;flex-wrap:nowrap;overflow-x:auto;padding:0;margin:16px 0 18px;background:transparent;border:none;box-shadow:none}
.filter-card::-webkit-scrollbar{height:4px}
.filter-card::-webkit-scrollbar-thumb{background:rgba(148,163,184,.5);border-radius:3px}
.filter-input{flex:1 1 auto;min-width:220px}
.filter-input label{display:block;margin-bottom:6px;font-size:13px;font-weight:600;color:#374151}
.filter-input .el-input{width:100%}
.filter-btns{display:flex;gap:8px;flex-wrap:nowrap;white-space:nowrap}
.filter-btns .el-button{min-width:110px;height:36px;border-radius:3px;font-weight:600}
.table-heading{display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;padding:0 2px}
.table-heading h3{margin:0;font-size:18px;font-weight:600;color:#111827}
.table-subtitle{margin:6px 0 0;font-size:13px;color:#6b7280}
.table-heading-divider{flex:1;height:1px;background:#eceff3;margin-left:12px}
.table-wrapper{width:100%;border-radius:3px;overflow:hidden;border:1px solid #e5e7eb;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.05)}
.table-wrapper .el-table{width:100%;border:none}
.table-wrapper .el-table th{background:#f8fafc;color:#475569;font-weight:600;font-size:13px;white-space:nowrap}
.table-wrapper .el-table td{font-size:13px;color:#1f2937;white-space:nowrap}
.table-wrapper .el-table__body-wrapper{scrollbar-width:none;-ms-overflow-style:none}
.table-wrapper .el-table__body-wrapper::-webkit-scrollbar{display:none}
.pagination-block{margin-top:20px;display:flex;justify-content:center}
.short-title{max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.fixed-dialog{position:fixed !important;top:50% !important;left:50% !important;transform:translate(-50%,-50%) !important;margin:0 !important}
.fixed-dialog .el-dialog__body{max-height:60vh;overflow-y:auto;padding:20px;scrollbar-width:none;-ms-overflow-style:none}
.fixed-dialog .el-dialog__body::-webkit-scrollbar{display:none}
.dialog-content-wrapper{max-height:50vh;overflow-y:auto;scrollbar-width:none;-ms-overflow-style:none}
.dialog-content-wrapper::-webkit-scrollbar{display:none}
.liclass{font-size:14px;text-indent:2em;margin:5px}
.null{text-align:center;font-size:18px}

:root{--gg-primary:#2563eb;--gg-danger:#F56C6C;--gg-default:#606266}
html.iwk-theme-dark,html[data-theme='dark']{--gg-dark-bg:#2f343c;--gg-dark-surface:#3a404a;--gg-dark-surface-2:#414957;--gg-dark-border-1:rgba(255,255,255,.10);--gg-dark-border-2:rgba(255,255,255,.08);--gg-dark-hover:rgba(255,255,255,.06);--gg-dark-text:#e5e7eb;--gg-dark-text-strong:#ffffff;--gg-dark-muted:rgba(229,231,235,.65)}

/* 本页按钮统一：半透明浅色按钮（tinted outline） */
#gonggaolist .el-button{--gg-btn-color:var(--gg-default);background-color:rgba(96,98,102,.12);border:1px solid rgba(96,98,102,.35);color:var(--gg-btn-color);border-radius:3px;box-shadow:none;text-shadow:none}
#gonggaolist .el-button:focus,#gonggaolist .el-button:hover{background-color:rgba(96,98,102,.18);border-color:rgba(96,98,102,.5)}
#gonggaolist .el-button--primary{--gg-btn-color:var(--gg-primary);background-color:rgba(37,99,235,.12);border-color:rgba(37,99,235,.35);color:var(--gg-btn-color)}
#gonggaolist .el-button--primary:focus,#gonggaolist .el-button--primary:hover{background-color:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5)}
#gonggaolist .el-button--danger{--gg-btn-color:var(--gg-danger);background-color:rgba(245,108,108,.12);border-color:rgba(245,108,108,.35);color:var(--gg-btn-color)}
#gonggaolist .el-button--danger:focus,#gonggaolist .el-button--danger:hover{background-color:rgba(245,108,108,.18);border-color:rgba(245,108,108,.5)}
#gonggaolist .el-button.is-plain{background-color:inherit}

/* 夜间模式：页面主体/输入/表格/分页/弹窗 */
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--gg-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--gg-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .filter-input label,
html[data-theme='dark'] .filter-input label{color:var(--gg-dark-text-strong)}
html.iwk-theme-dark .el-input__inner,
html[data-theme='dark'] .el-input__inner{background:var(--gg-dark-bg);border-color:var(--gg-dark-border-1);color:var(--gg-dark-text)}
html.iwk-theme-dark .el-input__inner::placeholder,
html[data-theme='dark'] .el-input__inner::placeholder{color:var(--gg-dark-muted)}
html.iwk-theme-dark .table-heading h3,
html[data-theme='dark'] .table-heading h3{color:var(--gg-dark-text-strong)}
html.iwk-theme-dark .table-subtitle,
html[data-theme='dark'] .table-subtitle{color:rgba(229,231,235,.72)}
html.iwk-theme-dark .table-heading-divider,
html[data-theme='dark'] .table-heading-divider{background:rgba(255,255,255,.10)}
html.iwk-theme-dark .table-wrapper,
html[data-theme='dark'] .table-wrapper{background:var(--gg-dark-surface);border-color:var(--gg-dark-border-1);box-shadow:0 4px 14px rgba(0,0,0,.24)}
html.iwk-theme-dark .table-wrapper .el-table,
html[data-theme='dark'] .table-wrapper .el-table{background:var(--gg-dark-surface) !important}
html.iwk-theme-dark .table-wrapper .el-table__header-wrapper,
html[data-theme='dark'] .table-wrapper .el-table__header-wrapper,
html.iwk-theme-dark .table-wrapper .el-table__body-wrapper,
html[data-theme='dark'] .table-wrapper .el-table__body-wrapper,
html.iwk-theme-dark .table-wrapper .el-table__fixed-body-wrapper,
html[data-theme='dark'] .table-wrapper .el-table__fixed-body-wrapper,
html.iwk-theme-dark .table-wrapper .el-table__fixed-header-wrapper,
html[data-theme='dark'] .table-wrapper .el-table__fixed-header-wrapper{background:var(--gg-dark-surface) !important}
html.iwk-theme-dark .table-wrapper .el-table th,
html[data-theme='dark'] .table-wrapper .el-table th{background:var(--gg-dark-surface-2) !important;color:var(--gg-dark-text) !important;border-bottom:1px solid var(--gg-dark-border-2) !important}
html.iwk-theme-dark .table-wrapper .el-table td,
html[data-theme='dark'] .table-wrapper .el-table td{background:var(--gg-dark-surface) !important;color:var(--gg-dark-text) !important;border-bottom:1px solid var(--gg-dark-border-2) !important}
html.iwk-theme-dark .table-wrapper .el-table tr,
html[data-theme='dark'] .table-wrapper .el-table tr{background:var(--gg-dark-surface) !important}
html.iwk-theme-dark .table-wrapper .el-table--enable-row-hover .el-table__body tr:hover>td,
html[data-theme='dark'] .table-wrapper .el-table--enable-row-hover .el-table__body tr:hover>td{background:rgba(255,255,255,.06) !important}
html.iwk-theme-dark .el-table--border,
html[data-theme='dark'] .el-table--border{border-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table--border::after,
html[data-theme='dark'] .el-table--border::after{background-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table--border th,
html.iwk-theme-dark .el-table--border td,
html[data-theme='dark'] .el-table--border th,
html[data-theme='dark'] .el-table--border td{border-right:1px solid var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table__fixed::before,
html[data-theme='dark'] .el-table__fixed::before{background-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table::before,
html[data-theme='dark'] .el-table::before{background-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table__fixed-right::before,
html[data-theme='dark'] .el-table__fixed-right::before{background-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .el-table__fixed-left::before,
html[data-theme='dark'] .el-table__fixed-left::before{background-color:var(--gg-dark-border-2) !important}
html.iwk-theme-dark .table-wrapper .el-table th.gutter,
html[data-theme='dark'] .table-wrapper .el-table th.gutter{background:var(--gg-dark-surface-2) !important;border-bottom:1px solid var(--gg-dark-border-2) !important}
html.iwk-theme-dark .table-wrapper .el-table td.gutter,
html[data-theme='dark'] .table-wrapper .el-table td.gutter{background:var(--gg-dark-surface) !important}
html.iwk-theme-dark .el-table__border-left-patch,
html[data-theme='dark'] .el-table__border-left-patch{background:var(--gg-dark-surface-2) !important}
html.iwk-theme-dark .el-table__fixed-right-patch,
html[data-theme='dark'] .el-table__fixed-right-patch{background:var(--gg-dark-surface-2) !important}

html.iwk-theme-dark .fixed-dialog.el-dialog,
html[data-theme='dark'] .fixed-dialog.el-dialog{background:var(--gg-dark-surface);border:1px solid var(--gg-dark-border-1)}
html.iwk-theme-dark .fixed-dialog .el-dialog__header,
html[data-theme='dark'] .fixed-dialog .el-dialog__header{border-bottom:1px solid var(--gg-dark-border-1)}
html.iwk-theme-dark .fixed-dialog .el-dialog__title,
html[data-theme='dark'] .fixed-dialog .el-dialog__title{color:var(--gg-dark-text-strong)}
html.iwk-theme-dark .fixed-dialog .el-dialog__body,
html[data-theme='dark'] .fixed-dialog .el-dialog__body{color:var(--gg-dark-text)}
html.iwk-theme-dark .fixed-dialog .el-dialog__footer,
html[data-theme='dark'] .fixed-dialog .el-dialog__footer{background:var(--gg-dark-surface-2);border-top:1px solid var(--gg-dark-border-1)}
html.iwk-theme-dark .fixed-dialog .el-dialog__headerbtn .el-dialog__close,
html[data-theme='dark'] .fixed-dialog .el-dialog__headerbtn .el-dialog__close{color:var(--gg-dark-text-strong)}

html.iwk-theme-dark .fixed-dialog .el-form-item__label,
html[data-theme='dark'] .fixed-dialog .el-form-item__label{color:var(--gg-dark-text-strong) !important}
html.iwk-theme-dark .fixed-dialog .el-form-item__content,
html[data-theme='dark'] .fixed-dialog .el-form-item__content{color:var(--gg-dark-text) !important}

html.iwk-theme-dark .fixed-dialog .el-textarea__inner,
html[data-theme='dark'] .fixed-dialog .el-textarea__inner{background:var(--gg-dark-bg) !important;border-color:var(--gg-dark-border-1) !important;color:var(--gg-dark-text) !important}
html.iwk-theme-dark .fixed-dialog .el-textarea__inner::placeholder,
html[data-theme='dark'] .fixed-dialog .el-textarea__inner::placeholder{color:var(--gg-dark-muted) !important}

html.iwk-theme-dark .fixed-dialog .el-radio,
html.iwk-theme-dark .fixed-dialog .el-radio__label,
html[data-theme='dark'] .fixed-dialog .el-radio,
html[data-theme='dark'] .fixed-dialog .el-radio__label{color:var(--gg-dark-text) !important}
html.iwk-theme-dark .fixed-dialog .el-switch__label,
html[data-theme='dark'] .fixed-dialog .el-switch__label{color:var(--gg-dark-text) !important}

html.iwk-theme-dark .fixed-dialog .el-input__count,
html[data-theme='dark'] .fixed-dialog .el-input__count{color:var(--gg-dark-muted) !important;background:transparent !important}
html.iwk-theme-dark .fixed-dialog .el-input__count-inner,
html[data-theme='dark'] .fixed-dialog .el-input__count-inner{color:var(--gg-dark-muted) !important;background:transparent !important}
html.iwk-theme-dark .fixed-dialog .el-dialog__body div[style*="color: #909399"],
html[data-theme='dark'] .fixed-dialog .el-dialog__body div[style*="color: #909399"]{color:var(--gg-dark-muted) !important}

html.iwk-theme-dark .el-pagination,
html[data-theme='dark'] .el-pagination{color:var(--gg-dark-text)}
html.iwk-theme-dark .el-pagination .el-input__inner,
html[data-theme='dark'] .el-pagination .el-input__inner{background:var(--gg-dark-bg);border-color:var(--gg-dark-border-1);color:var(--gg-dark-text)}
html.iwk-theme-dark .el-pagination button,
html[data-theme='dark'] .el-pagination button{background:transparent;color:var(--gg-dark-text)}

/* 夜间模式：本页弹出层（popover/popconfirm） */
html.iwk-theme-dark .gonggao-popper.el-popover,
html[data-theme='dark'] .gonggao-popper.el-popover{background:var(--gg-dark-surface);border-color:var(--gg-dark-border-1);color:var(--gg-dark-text)}
html.iwk-theme-dark .gonggao-popper[x-placement^=top] .popper__arrow::after,
html[data-theme='dark'] .gonggao-popper[x-placement^=top] .popper__arrow::after{border-top-color:var(--gg-dark-surface)}
html.iwk-theme-dark .gonggao-popper[x-placement^=bottom] .popper__arrow::after,
html[data-theme='dark'] .gonggao-popper[x-placement^=bottom] .popper__arrow::after{border-bottom-color:var(--gg-dark-surface)}
html.iwk-theme-dark .gonggao-popper .el-popconfirm__main,
html[data-theme='dark'] .gonggao-popper .el-popconfirm__main{color:var(--gg-dark-text)}
html.iwk-theme-dark .gonggao-popper .el-popconfirm__action,
html[data-theme='dark'] .gonggao-popper .el-popconfirm__action{color:var(--gg-dark-text)}
html.iwk-theme-dark .gonggao-popper .el-button,
html[data-theme='dark'] .gonggao-popper .el-button{border-radius:3px;box-shadow:none;text-shadow:none}

/* 移动端：搜索/添加区域可换行，避免左右滑动 */
@media(max-width:768px){
    .filter-card{flex-wrap:wrap;overflow-x:visible}
    .filter-input{min-width:100%;flex:1 1 100%}
    .filter-btns{width:100%;flex-wrap:nowrap;white-space:nowrap}
    .filter-btns .el-button{min-width:0;flex:1 1 0}
    .pagination-block{justify-content:flex-start}
    #gonggaolist .el-pagination{white-space:normal}
    #gonggaolist .el-pagination__rightwrapper{float:none}
}
@media(max-width:992px){
    .real-content-wrapper{padding:18px 14px 24px}
    .table-heading{flex-direction:column;align-items:flex-start;gap:6px}
}
</style>
<div class="app-content-body">
    <div class="help-card" id="gonggaolist" v-cloak>
        <div class="real-content-wrapper">
            <el-dialog 
                :title="editMode ? '编辑公告' : '添加公告'" 
                :visible.sync="addNoticeFormVisible" 
                width="90%"
                :modal="true"
                :close-on-click-modal="false"
                :close-on-press-escape="false"
                custom-class="fixed-dialog"
            >
                <div class="dialog-content-wrapper">
                    <el-form :model="newNoticeForm">
                        <el-form-item label="公告标题">
                            <el-input v-model="newNoticeForm.title" placeholder="请输入公告标题" maxlength="200" show-word-limit></el-input>
                        </el-form-item>
                        <el-form-item label="内容格式">
                            <el-radio-group v-model="newNoticeForm.content_format">
                                <el-radio label="html">HTML格式</el-radio>
                                <el-radio label="markdown">Markdown格式</el-radio>
                            </el-radio-group>
                        </el-form-item>
                        <el-form-item label="公告内容">
                            <el-input 
                                type="textarea" 
                                v-model="newNoticeForm.content" 
                                :rows="10" 
                                placeholder="请输入公告内容（3000字以内）"
                                maxlength="30000"
                                show-word-limit
                            ></el-input>
                            <div style="font-size: 12px; color: #909399; margin-top: 5px;">
                                当前字数：{{ getContentLength() }} / 3000
                            </div>
                        </el-form-item>
                        <el-form-item label="是否置顶">
                            <el-switch v-model="newNoticeForm.zhiding" active-value="1" inactive-value="0"></el-switch>
                        </el-form-item>
                        <el-form-item label="状态">
                            <el-switch v-model="newNoticeForm.status" active-value="1" inactive-value="0" active-text="启用" inactive-text="禁用"></el-switch>
                        </el-form-item>
                    </el-form>
                </div>
                <div slot="footer" class="dialog-footer">
                    <el-button @click="addNoticeFormVisible = false">取 消</el-button>
                    <el-button type="primary" @click="submitNotice">确 定</el-button>
                </div>
            </el-dialog>

            <div class="filter-card">
                <div class="filter-input">
                    <label>标题 / 内容</label>
                    <el-input v-model="searchQuery" placeholder="可输入标题、正文关键词"></el-input>
                </div>
                <div class="filter-btns">
                    <el-button type="primary" @click="get">搜索</el-button>
                    <el-button type="primary" plain @click="showAddNoticeForm">添加公告</el-button>
                </div>
            </div>

            <div class="table-wrapper">
                <el-table
                    :data="notices"
                    size="small"
                    header-cell-style="text-align:center;font-weight:1500"
                    cell-style="text-align:center"
                    empty-text="暂无数据"
                    highlight-current-row
                    border
                    @selection-change="handleSelectionChange"
                >
                    <el-table-column type="selection" width="55"></el-table-column>
                    <el-table-column property="id" label="ID" width="60"></el-table-column>
                    <el-table-column property="uid" label="上传者" width="90"></el-table-column>
                    <el-table-column property="title" label="标题" min-width="220">
                        <template slot-scope="scope">
                            <el-popover
                                placement="top-start"
                                trigger="hover"
                                width="350"
                                popper-class="gonggao-popper"
                                :content="scope.row.title"
                            >
                                <span slot="reference" class="short-title">{{ scope.row.title | truncate(25) }}</span>
                            </el-popover>
                        </template>
                    </el-table-column>
                    <el-table-column property="content" label="内容" min-width="320">
                        <template slot-scope="scope">
                            <el-popover
                                placement="top-start"
                                trigger="hover"
                                width="350"
                                popper-class="gonggao-popper"
                                :content="scope.row.content"
                            >
                                <span slot="reference" class="short-title">{{ scope.row.content | truncate(25) }}</span>
                            </el-popover>
                        </template>
                    </el-table-column>
                    <el-table-column property="status" label="状态" width="110">
                        <template slot-scope="scope">
                            <el-tag type="success" size="small" v-if="scope.row.status == '1'" effect="plain">生效中</el-tag>
                            <el-tag type="danger" size="small" v-else-if="scope.row.status == '0'" effect="plain">已禁用</el-tag>
                        </template>
                    </el-table-column>
                    <el-table-column property="zhiding" label="置顶" width="90">
                        <template slot-scope="scope">
                            <el-tag type="primary" size="small" v-if="scope.row.zhiding == '1'" effect="plain">是</el-tag>
                            <el-tag type="info" size="small" v-else effect="plain">否</el-tag>
                        </template>
                    </el-table-column>
                    <el-table-column property="time" label="添加时间" min-width="160" sortable></el-table-column>
                    <el-table-column label="操作" width="160">
                        <template slot-scope="scope">
                            <el-button type="primary" size="mini" @click="editNotice(scope.row)">编辑</el-button>
                            <el-popconfirm
                                placement="top-start"
                                popper-class="gonggao-popper"
                                confirm-button-text='确定删除'
                                cancel-button-text='取消'
                                cancel-button-type="danger" 
                                icon="el-icon-info"
                                icon-color="red"
                                title="是否删除该公告？"
                                @confirm="deleteNotice(scope.row.id)"
                            >
                                <el-button type="danger" size="mini" slot="reference" plain>删除</el-button>
                            </el-popconfirm>
                        </template>
                    </el-table-column>
                </el-table>
            </div>

            <div class="pagination-block">
                <el-pagination
                    @size-change="handleSizeChange"
                    @current-change="handleCurrentChange"
                    :current-page.sync="currentPage"
                    :page-size="pageSize"
                    :page-sizes="[10, 20, 50, 100, 200]"
                    :total="total"
                    layout="prev, pager, next"
                >
                </el-pagination>
            </div>
        </div>
    </div>
</div>
<?php require_once("footer.php");?>
<script>
Vue.filter('truncate', function(value, length) {
    if (!value) return '';
    length = length || 20;
    if (value.length <= length) {
        return value;
    }
    return value.substring(0, length) + '...';
});

var vm = new Vue({
    el: "#gonggaolist",
    data: {
        notices: [],
        searchQuery: '',
        statusFilter: '',
        addtimeRange: [],
        currentPage: 1,
        pageSize: 10,
        total: 0,
        addNoticeFormVisible: false,
        editMode: false,
        selectedNotices: [],
        newNoticeForm: {
            id: null,
            title: '',
            content: '',
            content_format: 'html', // html 或 markdown
            zhiding: '0',
            status: '1' // 默认启用
        }
    },
    methods: {
        handleSelectionChange(selection) {
            this.selectedNotices = selection.map(row => row.id);
        },
        showAddNoticeForm() {
            this.editMode = false;
            this.newNoticeForm = { id: null, title: '', content: '', content_format: 'html', zhiding: '0', status: '1' };
            this.addNoticeFormVisible = true;
        },
        editNotice(row) {
            this.editMode = true;
            this.newNoticeForm = {
                id: row.id,
                title: row.title,
                content: row.content,
                content_format: (row.content_format || 'html'),
                zhiding: String(row.zhiding),
                status: String(row.status)
            };
            this.addNoticeFormVisible = true;
        },
        // 计算内容纯文本长度（去除HTML/Markdown标记）- 安全版本
        getContentLength() {
            if (!this.newNoticeForm.content) return 0;
            let text = this.newNoticeForm.content;
            // 如果是HTML，使用正则表达式去除标签（不使用DOM，避免XSS风险）
            if (this.newNoticeForm.content_format === 'html') {
                // 去除HTML注释
                text = text.replace(/<!--[\s\S]*?-->/g, '');
                // 去除所有HTML标签
                text = text.replace(/<[^>]+>/g, '');
                // 解码HTML实体（简单的几个常见实体）
                text = text.replace(/&nbsp;/g, ' ');
                text = text.replace(/&amp;/g, '&');
                text = text.replace(/&lt;/g, '<');
                text = text.replace(/&gt;/g, '>');
                text = text.replace(/&quot;/g, '"');
                text = text.replace(/&#39;/g, "'");
            } else {
                // 如果是Markdown，去除Markdown标记符号（保留内容）
                // 去除标题标记
                text = text.replace(/^#{1,6}\s+/gm, '');
                // 去除粗体和斜体标记
                text = text.replace(/\*\*\*(.*?)\*\*\*/g, '$1');
                text = text.replace(/\*\*(.*?)\*\*/g, '$1');
                text = text.replace(/\*(.*?)\*/g, '$1');
                // 去除链接和图片的标记，但保留文本内容
                text = text.replace(/\[([^\]]+)\]\([^\)]+\)/g, '$1');
                text = text.replace(/!\[([^\]]*)\]\([^\)]+\)/g, '$1');
                // 去除行内代码标记
                text = text.replace(/`([^`]+)`/g, '$1');
                // 去除列表标记
                text = text.replace(/^\s*[\*\-\+]\s+/gm, '');
                text = text.replace(/^\s*\d+\.\s+/gm, '');
            }
            // 返回去除多余空白后的字符长度
            return text.trim().length;
        },
        submitNotice() {
            if (!this.newNoticeForm.title) {
                this.$message.error('请输入公告标题');
                return;
            }
            if (this.newNoticeForm.title.length > 200) {
                this.$message.error('标题不能超过200字');
                return;
            }
            if (!this.newNoticeForm.content) {
                this.$message.error('请输入公告内容');
                return;
            }
            const contentLength = this.getContentLength();
            if (contentLength > 3000) {
                this.$message.error('公告内容超过3000字限制（当前：' + contentLength + '字）');
                return;
            }
            const load = layer.load(2);
            const type = this.editMode ? 'edit' : 'add';
            this.$http.post("/apisub.php?act=gonggao", {
                id: this.newNoticeForm.id,
                title: this.newNoticeForm.title,
                content: this.newNoticeForm.content,
                content_format: this.newNoticeForm.content_format,
                zhiding: this.newNoticeForm.zhiding,
                status: this.newNoticeForm.status,
                type: type
            }, { emulateJSON: true }).then(response => {
                layer.close(load);
                if (response.data.code == 1) {
                    this.addNoticeFormVisible = false;
                    this.get();
                    this.$message.success(`公告${type == 'add' ? '新增' : '修改'}成功`);
                } else {
                    this.$message.error(response.data.msg || `公告${type == 'add' ? '新增' : '修改'}失败`);
                }
            }).catch(error => {
                console.error(error);
                layer.close(load);
                this.$message.error(`公告${type == 'add' ? '新增' : '修改'}失败`);
            });
        },
        deleteNotice(id) {
            this.$http.post("/apisub.php?act=gonggaoshan", { id }, { emulateJSON: true }).then(response => {
                if (response.data.code == 1) {
                    this.get();
                    this.$message.success('删除成功');
                } else {
                    this.$message.error(response.data.msg || '删除失败');
                }
            }).catch(error => {
                console.error(error);
                this.$message.error('删除失败');
            });
        },
        handleSizeChange(val) {
            this.pageSize = val;
            this.get();
        },
        handleCurrentChange(val) {
            this.currentPage = val;
            this.get();
        },
        get() {
            const data = {
                searchQuery: this.searchQuery,
                statusFilter: this.statusFilter,
                addtime: this.addtimeRange ? this.addtimeRange.join(',') : '',
                page: this.currentPage,
                limit: this.pageSize
            };
            this.$http.post("/apisub.php?act=gonggaolist", data, { emulateJSON: true }).then(response => {
                if (response.data.code == 1) {
                    this.notices = (response.data.data || []).map(row => {
                        return Object.assign({}, row, {
                            status: String(row.status),
                            zhiding: String(row.zhiding)
                        });
                    });
                    this.total = parseInt(response.data.total);
                } else {
                    layer.msg(response.data.msg || '获取数据失败', { icon: 2 });
                }
            }).catch(error => {
                console.error(error);
                layer.msg('获取数据失败', { icon: 2 });
            });
        }
    },
    mounted() {
        this.get();
    }
});
</script>