<?php
require_once(__DIR__ . '/shopHead.php');
?>

<style>
/* --- 与其他后台页保持一致的布局规范 --- */
* { -webkit-tap-highlight-color: transparent; }

:root {
  --bg-page: #f5f5f5;
  --card-white: #ffffff;
  --text-main: #1f2d3d;
  --text-sub: #6b7280;
  --radius-card: 0;
  --radius-btn: 3px;
  --radius-inner: 3px;
  --blue-main: #0284c7;
  --blue-glow: 0 1px 6px rgba(0,0,0,.07);
}

body { background: var(--bg-page); font-family: 'Helvetica Neue','PingFang SC','Microsoft YaHei',sans-serif; color: var(--text-main); }

/* 满宽铺开，与 kmguanli / class / fenlei 一致 */
.app-content-body { background: var(--bg-page); padding: 12px; min-height: 100vh; }
.help-card { background: #fff; border-radius: 0; box-shadow: 0 1px 6px rgba(0,0,0,.07); min-height: calc(100vh - 24px); }
.real-content-wrapper { padding: 24px; }
#app { width: 100%; }

/* 卡片标题，与其它页的 table-heading 视觉统一 */
.card-header-custom {
  display: flex; align-items: center;
  margin-bottom: 20px; padding-bottom: 16px;
  font-weight: 600; font-size: 18px; color: #1f2d3d;
  border-bottom: 1px solid #eceff3;
}
.header-indicator { width: 4px; height: 18px; border-radius: 2px; margin-right: 10px; background: #409eff; }

/* 表单区域做双列，宽屏不浪费横向空间 */
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 32px; }
.form-grid .span-2 { grid-column: 1 / -1; }

/* 分隔线 */
.el-divider__text.is-left { background: #fff !important; font-weight: 600; color: #374151; font-size: 14px; }
.el-divider--horizontal { margin: 8px 0 22px 0 !important; background-color: #eceff3 !important; }

/* 表单控件与其它页保持一致 */
.el-form-item__label { font-size: 13px; font-weight: 600; color: #374151; padding-bottom: 6px !important; line-height: 1.4 !important; }
.el-input__inner, .el-textarea__inner {
    border-radius: 3px !important;
    border: 1px solid #dcdfe6 !important;
    background: #fff !important;
    padding: 0 12px !important;
    height: 38px !important;
    line-height: 38px !important;
    font-size: 13px !important;
    color: #374151 !important;
}
.el-textarea__inner { padding: 8px 12px !important; height: auto !important; line-height: 1.7 !important; }
.el-input__inner:focus, .el-textarea__inner:focus { border-color: #409eff !important; }

/* 复制按钮 */
.el-input-group__append {
    background: #f8f9fb !important;
    border-radius: 0 3px 3px 0 !important;
    border: 1px solid #dcdfe6 !important;
    border-left: none !important;
}
.el-input-group__append .el-button { color: #409eff; font-weight: 600; font-size: 13px; }

/* 开关 */
.el-switch__label * { font-weight: 600; font-size: 13px; }

/* 提交按钮：与全站 primary 按钮风格一致 */
.btn-main {
    border-radius: 3px !important;
    height: 40px;
    padding: 0 28px;
    width: auto;
    min-width: 140px;
    font-weight: 600;
    font-size: 14px;
    border: 1px solid #409eff !important;
    background: #409eff !important;
    color: #fff !important;
    box-shadow: none !important;
    transition: opacity .2s !important;
}
.btn-main:hover { opacity: .88; }
.btn-elastic:active { opacity: .8; }

/* 提示条 */
.alert-tip {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 3px;
    padding: 10px 14px;
    font-size: 12px;
    color: #0369a1;
    margin-bottom: 18px;
}

/* 深色主题适配 */
html.iwk-theme-dark body,
html.iwk-theme-dark .app-content-body { background: #2b2f36 !important; }
html.iwk-theme-dark .help-card { background: #343a43 !important; box-shadow: 0 1px 10px rgba(0,0,0,.28) !important; }
html.iwk-theme-dark .card-header-custom { color: #fff !important; border-bottom-color: rgba(255,255,255,.10) !important; }
html.iwk-theme-dark .el-form-item__label { color: rgba(255,255,255,.78) !important; }
html.iwk-theme-dark .el-input__inner,
html.iwk-theme-dark .el-textarea__inner { background: #2b2f36 !important; border-color: rgba(255,255,255,.14) !important; color: #fff !important; }

@media (max-width: 900px) {
  .form-grid { grid-template-columns: 1fr; }
  .real-content-wrapper { padding: 16px; }
  .btn-main { width: 100%; }
}
</style>

<div class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper" id="app">
        <div class="card-header-custom">
            <div class="header-indicator"></div>
            <span>基础配置</span>
        </div>

        <el-form ref="configForm" :model="config" label-position="top" v-loading="loading">

            <el-divider content-position="left"><i class="el-icon-setting"></i> 基础运营配置</el-divider>

            <div class="form-grid">
                <el-form-item label="商城运行状态" class="span-2">
                    <el-switch
                        v-model="config.shop_status"
                        :active-value="1"
                        :inactive-value="0"
                        active-text="正常营业"
                        inactive-text="维护关停">
                    </el-switch>
                </el-form-item>

                <el-form-item label="商城显示名称" prop="shop_name"
                    :rules="[{required: true, message: '请输入商城名称', trigger: 'blur'}]">
                    <el-input v-model="config.shop_name" placeholder="例如：XX 官方旗舰店"></el-input>
                </el-form-item>

                <el-form-item label="专属商城链接">
                    <el-input v-model="shopUrl" readonly>
                        <el-button slot="append" icon="el-icon-document-copy" @click="copyShopUrl">复制</el-button>
                    </el-input>
                </el-form-item>

                <el-form-item label="商城公告内容" class="span-2">
                    <el-input type="textarea" v-model="config.shop_notice"
                        :rows="3" placeholder="支持 HTML 或纯文本公告..."></el-input>
                    <div style="font-size:12px;color:#9ca3af;margin-top:6px;">
                        <i class="el-icon-info"></i> 展示在买家商城首页顶部。
                    </div>
                </el-form-item>
            </div>

            <el-divider content-position="left"><i class="el-icon-wallet"></i> 支付结算配置</el-divider>

            <div class="alert-tip">
                <i class="el-icon-warning"></i> 请确保支付参数准确无误，否则客户将无法完成支付流程。
            </div>

            <div class="form-grid">
                <el-form-item label="码支付 PID" prop="pay_pid"
                    :rules="[{required: true, message: '请输入商户PID', trigger: 'blur'}]">
                    <el-input v-model="config.pay_pid" placeholder="商户编号 (Partner ID)"></el-input>
                </el-form-item>

                <el-form-item label="码支付 KEY（密钥）" prop="pay_key"
                    :rules="[{required: true, message: '请输入通信密钥', trigger: 'blur'}]">
                    <el-input v-model="config.pay_key" placeholder="安全通信密钥 (Security Key)" show-password></el-input>
                </el-form-item>

                <el-form-item label="码支付网关地址" prop="pay_url" class="span-2"
                    :rules="[{required: true, message: '请输入支付接口地址', trigger: 'blur'}]">
                    <el-input v-model="config.pay_url" placeholder="例如：https://pay.example.com/"></el-input>
                </el-form-item>
            </div>

            <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #eceff3;">
                <el-button type="primary" class="btn-main btn-elastic" @click="saveConfig" :loading="loading">
                    <i class="el-icon-circle-check"></i> 保存并应用配置
                </el-button>
            </div>
        </el-form>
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
            config: {
                shop_status: 1,
                shop_name: '',
                shop_notice: '',
                pay_pid: '',
                pay_key: '',
                pay_url: ''
            },
            shopUrl: ''
        }
    },
    mounted() {
        this.getConfig()
        // 获取当前用户ID并设置商城链接
        this.shopUrl = window.location.origin + '/shop/?uid=<?php echo $userrow['uid']; ?>'
    },
    methods: {
        getConfig() {
            this.loading = true
            axios.get('/shopapi.php?act=getShopConfig').then(res => {
                if(res.data.code === 1) {
                    this.config = {
                        ...res.data.data,
                        shop_status: Number(res.data.data.shop_status)
                    }
                } else {
                    this.$message.error(res.data.msg)
                }
            }).finally(() => {
                this.loading = false
            })
        },
        saveConfig() {
            this.$refs.configForm.validate(valid => {
                if(valid) {
                    this.loading = true
                    axios.post('/shopapi.php?act=saveShopConfig', this.config).then(res => {
                        if(res.data.code === 1) {
                            this.$message({
                                message: res.data.msg,
                                type: 'success',
                                offset: 40,
                                customClass: 'glass-message'
                            })
                            this.getConfig()
                        } else {
                            this.$message.error(res.data.msg)
                        }
                    }).finally(() => {
                        this.loading = false
                    })
                }
            })
        },
        copyShopUrl() {
            navigator.clipboard.writeText(this.shopUrl).then(() => {
                this.$message.success('链接已复制到剪贴板')
            }).catch(() => {
                this.$message.error('复制失败，请手动复制')
            })
        }
    }
})
</script>
