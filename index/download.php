<?php
$title = '插件下载中心';
require_once('headiwk.php');
?>
<style>
body,html{margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif;color:#0f172a;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
.app-content-body{background:#f5f5f5;padding:12px;min-height:100vh}
.help-card{background:#fff;border-radius:0;box-shadow:0 1px 6px rgba(0,0,0,.08);min-height:calc(100vh - 24px)}
.real-content-wrapper{padding:24px;display:flex;flex-direction:column;gap:24px}
.section-card{border:1px solid #e5e7eb;border-radius:3px;padding:20px;background:linear-gradient(135deg,rgba(241,245,249,.95),#fff)}
.section-header{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center}
.section-title{font-size:22px;font-weight:600;margin:0;color:#0f172a}
.section-desc{font-size:14px;color:#64748b;margin:6px 0 0}
.points-badge{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:3px;background:rgba(59,130,246,.12);color:#1d4ed8;font-weight:600}
.warning-banner{border-radius:3px;border:1px solid rgba(249,115,22,.35);background:linear-gradient(135deg,rgba(254,243,199,.85),#fffaf0);padding:16px 20px;font-size:14px;color:#92400e;line-height:1.8;display:flex;flex-direction:column;gap:6px}
.warning-title{font-weight:600;font-size:15px;color:#b45309}
.resource-list{display:flex;flex-direction:column;gap:18px}
.plugin-card{border:1px solid #e5e7eb;border-radius:3px;background:#fff;box-shadow:0 6px 18px rgba(15,23,42,.06);overflow:hidden}
.plugin-header{display:flex;align-items:center;gap:12px;justify-content:space-between;background:#f3f4f6;padding:16px 20px}
.plugin-title{font-size:15px;font-weight:600;color:#0f172a}
.toggle-btn{border:none;background:rgba(15,23,42,.08);color:#0f172a;padding:6px;border-radius:3px;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center}
.toggle-btn:hover{background:rgba(37,99,235,.18);color:#2563eb}
.toggle-icon{font-size:16px;transition:transform .2s ease;color:inherit}
.toggle-icon.expanded{transform:rotate(180deg)}
.plugin-body{background:#fff;padding:18px 20px;border-top:1px solid #e2e8f0;display:flex;flex-direction:column;gap:12px;color:#475569}
.resource-desc{text-align:left;line-height:1.7}
.points-chip{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:3px;background:rgba(251,191,36,.2);color:#b45309;font-weight:600;font-size:13px}
.action-row{display:flex;gap:10px;flex-wrap:wrap}
:root{--dl-primary:#2563eb;--dl-dark-bg:#2f343c;--dl-dark-surface:#3a404a;--dl-dark-surface-2:#414957;--dl-dark-border-1:rgba(255,255,255,.10);--dl-dark-border-2:rgba(255,255,255,.08);--dl-dark-text:#e5e7eb;--dl-dark-text-strong:#ffffff;--dl-dark-muted:rgba(229,231,235,.65)}
.action-row .el-button{border-radius:3px;box-shadow:none;text-shadow:none}
.action-row .el-button--primary{background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--dl-primary)}
.action-row .el-button--primary:hover,.action-row .el-button--primary:focus{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:var(--dl-primary)}
.action-row .el-button--danger.is-plain{background:rgba(37,99,235,.12);border:1px solid rgba(37,99,235,.35);color:var(--dl-primary)}
.action-row .el-button--danger.is-plain:hover,.action-row .el-button--danger.is-plain:focus{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:var(--dl-primary)}
.action-row .el-button.is-disabled,.action-row .el-button.is-disabled:hover{opacity:.55;cursor:not-allowed}

html.iwk-theme-dark body,
html.iwk-theme-dark html,
html[data-theme='dark'] body,
html[data-theme='dark'] html{background:var(--dl-dark-bg);color:var(--dl-dark-text)}
html.iwk-theme-dark .app-content-body,
html[data-theme='dark'] .app-content-body{background:var(--dl-dark-bg)}
html.iwk-theme-dark .help-card,
html[data-theme='dark'] .help-card{background:var(--dl-dark-surface);box-shadow:0 1px 10px rgba(0,0,0,.30)}
html.iwk-theme-dark .warning-banner,
html[data-theme='dark'] .warning-banner{background:rgba(245,158,11,.10);border-color:rgba(245,158,11,.25);color:#fbbf24}
html.iwk-theme-dark .warning-title,
html[data-theme='dark'] .warning-title{color:#fbbf24}
html.iwk-theme-dark .plugin-card,
html[data-theme='dark'] .plugin-card{background:rgba(255,255,255,.04);border-color:var(--dl-dark-border-1);box-shadow:0 6px 18px rgba(0,0,0,.18)}
html.iwk-theme-dark .plugin-header,
html[data-theme='dark'] .plugin-header{background:rgba(255,255,255,.05)}
html.iwk-theme-dark .plugin-title,
html[data-theme='dark'] .plugin-title{color:var(--dl-dark-text-strong)}
html.iwk-theme-dark .toggle-btn,
html[data-theme='dark'] .toggle-btn{background:rgba(226,232,240,.10);color:var(--dl-dark-text-strong)}
html.iwk-theme-dark .toggle-btn:hover,
html[data-theme='dark'] .toggle-btn:hover{background:rgba(37,99,235,.22);color:#bfdbfe}
html.iwk-theme-dark .plugin-body,
html[data-theme='dark'] .plugin-body{background:rgba(255,255,255,.03);border-top:1px solid var(--dl-dark-border-2);color:var(--dl-dark-text)}
html.iwk-theme-dark .resource-desc,
html[data-theme='dark'] .resource-desc{color:var(--dl-dark-text)}
html.iwk-theme-dark .points-chip,
html[data-theme='dark'] .points-chip{background:rgba(245,158,11,.18);color:#fbbf24}
html.iwk-theme-dark .action-row .el-button--primary,
html[data-theme='dark'] .action-row .el-button--primary{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .action-row .el-button--primary:hover,
html[data-theme='dark'] .action-row .el-button--primary:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}
html.iwk-theme-dark .action-row .el-button--danger.is-plain,
html[data-theme='dark'] .action-row .el-button--danger.is-plain{background:rgba(37,99,235,.18);border-color:rgba(37,99,235,.5);color:#ffffff}
html.iwk-theme-dark .action-row .el-button--danger.is-plain:hover,
html[data-theme='dark'] .action-row .el-button--danger.is-plain:hover{background:rgba(37,99,235,.22);border-color:rgba(37,99,235,.6)}
@media(max-width:768px){
    .real-content-wrapper{padding:16px}
    .section-header{flex-direction:column;align-items:flex-start}
    .points-badge{width:100%;justify-content:flex-start}
}
</style>

<div class="app-content-body">
    <div class="help-card">
        <div class="real-content-wrapper" id="downloadApp">
            <div class="warning-banner">
                <span class="warning-title">下载文件前请关闭：</span>
                <span>电脑/手机：杀毒软件；金山毒霸；电脑管家；火绒；鲁大师；360 等等杀毒软件，以防下载文件不全！</span>
            </div>
            <div class="resource-list">
                <div class="plugin-card" v-for="item in resourceList" :key="item.id">
                    <div class="plugin-header">
                        <div class="plugin-title">{{ item.title }}</div>
                        <button class="toggle-btn" @click="toggleCard(item.id)" :aria-label="expandedIds.includes(item.id) ? '收起详情' : '查看详情'">
                            <i class="el-icon-arrow-down toggle-icon" :class="{'expanded': expandedIds.includes(item.id)}"></i>
                        </button>
                    </div>
                    <transition name="el-fade-in">
                        <div class="plugin-body" v-show="expandedIds.includes(item.id)">
                            <div class="resource-desc">{{ item.description || '暂无描述' }}</div>
                            <div class="action-row">
                                <template v-if="userPoints >= item.required_points">
                                    <el-button
                                        type="primary"
                                        size="mini"
                                        :loading="downloadLoading && currentDownloadId === item.id"
                                        @click="handleDownload(item)"
                                    >
                                        下载
                                    </el-button>
                                </template>
                                <template v-else>
                                    <el-button type="danger" size="mini" plain disabled>
                                        所需积分：{{ item.required_points.toFixed(2) }}
                                    </el-button>
                                </template>
                            </div>
                        </div>
                    </transition>
                </div>
                <div v-if="!resourceList.length" style="text-align:center;color:#94a3b8;font-size:14px;padding:40px 0;">暂无可下载插件</div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
<script>
new Vue({
    el: '#downloadApp',
    data() {
        return {
            loading: false,
            downloadLoading: false,
            currentDownloadId: null,
            resourceList: [],
            userPoints: 0,
            expandedIds: []
        };
    },
    mounted() {
        this.fetchResources();
    },
    methods: {
        fetchResources() {
            this.loading = true;
            axios.post('/apisub.php?act=download_resource_list')
                .then(({ data }) => {
                    if (data.code === 1) {
                        this.resourceList = data.data || [];
                        this.userPoints = data.user_points || 0;
                    } else {
                        layer.msg(data.msg || '插件加载失败', { icon: 2 });
                    }
                })
                .catch(() => {
                    layer.msg('插件加载失败，请稍后重试', { icon: 2 });
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        toggleCard(id) {
            const idx = this.expandedIds.indexOf(id);
            if (idx > -1) {
                this.expandedIds.splice(idx,1);
            } else {
                this.expandedIds.push(id);
            }
        },
        handleDownload(item) {
            if (this.downloadLoading) return;
            this.downloadLoading = true;
            this.currentDownloadId = item.id;
            const params = new URLSearchParams();
            params.append('id', item.id);
            axios.post('/apisub.php?act=download_resource_download', params)
                .then(({ data }) => {
                    if (data.code === 1 && data.download_url) {
                        layer.msg('开始下载：' + item.title, { icon: 1 });
                        window.open(data.download_url, '_blank');
                    } else {
                        layer.msg(data.msg || '下载失败，请稍后重试', { icon: 2 });
                    }
                })
                .catch(() => {
                    layer.msg('下载请求失败，请稍后重试', { icon: 2 });
                })
                .finally(() => {
                    this.downloadLoading = false;
                    this.currentDownloadId = null;
                });
        }
    }
});
</script>
