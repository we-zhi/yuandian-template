<?php
require_once(__DIR__ . '/shopHead.php');
?>

<div class="app-content-body">
  <div class="help-card">
    <div class="real-content-wrapper" id="app">
    <el-card class="box-card">
        <div slot="header" class="clearfix">
            <span>文档</span>
        </div>
        
        <!-- 导航菜单 -->
        <el-menu :default-active="activeIndex" mode="horizontal" @select="handleSelect">
            <el-menu-item index="1">获取商城信息</el-menu-item>
            <el-menu-item index="2">查询课程信息</el-menu-item>
            <el-menu-item index="3">创建支付订单</el-menu-item>
            <el-menu-item index="4">查询支付状态</el-menu-item>
        </el-menu>

        <!-- 获取商城信息 -->
        <div class="doc-content" v-show="activeIndex === '1'">
            <h4>1. 获取商城信息</h4>
            
            <h5>基本信息</h5>
            <el-card class="info-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item label="接口路径">/shopapi.php?act=getShopInfo</el-descriptions-item>
                    <el-descriptions-item label="请求方式">POST</el-descriptions-item>
                    <el-descriptions-item label="Content-Type">application/json</el-descriptions-item>
                </el-descriptions>
            </el-card>

            <h5>请求参数</h5>
            <el-collapse accordion>
                <el-collapse-item v-for="(item, index) in getShopInfoParams" :key="index" :name="index">
                    <template slot="title">
                        <span class="param-title">{{item.param}}</span>
                    </template>
                    <el-descriptions :column="1" border>
                        <el-descriptions-item label="类型">{{item.type}}</el-descriptions-item>
                        <el-descriptions-item label="必填">{{item.required}}</el-descriptions-item>
                        <el-descriptions-item label="说明">{{item.desc}}</el-descriptions-item>
                    </el-descriptions>
                </el-collapse-item>
            </el-collapse>

            <h5>响应示例</h5>
            <el-card class="code-card" shadow="hover">
                <pre><code class="language-json">{{getShopInfoResponse}}</code></pre>
            </el-card>

            <h5>状态码说明</h5>
            <el-card class="status-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item v-for="(item, index) in getShopInfoStatusCodes" 
                        :key="index" 
                        :label="'状态码：' + item.code">
                        {{item.desc}}
                    </el-descriptions-item>
                </el-descriptions>
            </el-card>
        </div>

        <!-- 查询课程信息 -->
        <div class="doc-content" v-show="activeIndex === '2'">
            <h4>2. 查询课程信息</h4>
            
            <h5>基本信息</h5>
            <el-card class="info-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item label="接口路径">/shopapi.php?act=queryCourse</el-descriptions-item>
                    <el-descriptions-item label="请求方式">POST</el-descriptions-item>
                    <el-descriptions-item label="Content-Type">application/json</el-descriptions-item>
                </el-descriptions>
            </el-card>

            <h5>请求参数</h5>
            <el-collapse accordion>
                <el-collapse-item v-for="(item, index) in queryCourseParams" :key="index" :name="index">
                    <template slot="title">
                        <span class="param-title">{{item.param}}</span>
                    </template>
                    <el-descriptions :column="1" border>
                        <el-descriptions-item label="类型">{{item.type}}</el-descriptions-item>
                        <el-descriptions-item label="必填">{{item.required}}</el-descriptions-item>
                        <el-descriptions-item label="说明">{{item.desc}}</el-descriptions-item>
                    </el-descriptions>
                </el-collapse-item>
            </el-collapse>

            <h5>响应示例</h5>
            <el-card class="code-card" shadow="hover">
                <pre><code class="language-json">{{queryCourseResponse}}</code></pre>
            </el-card>

            <h5>状态码说明</h5>
            <el-card class="status-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item v-for="(item, index) in queryCourseStatusCodes" 
                        :key="index" 
                        :label="'状态码：' + item.code">
                        {{item.desc}}
                    </el-descriptions-item>
                </el-descriptions>
            </el-card>
        </div>

        <!-- 创建支付订单 -->
        <div class="doc-content" v-show="activeIndex === '3'">
            <h4>3. 创建支付订单</h4>
            
            <h5>基本信息</h5>
            <el-card class="info-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item label="接口路径">/shopapi.php?act=pay</el-descriptions-item>
                    <el-descriptions-item label="请求方式">POST</el-descriptions-item>
                    <el-descriptions-item label="Content-Type">application/json</el-descriptions-item>
                </el-descriptions>
            </el-card>

            <h5>请求参数</h5>
            <el-collapse accordion>
                <el-collapse-item v-for="(item, index) in payParams" :key="index" :name="index">
                    <template slot="title">
                        <span class="param-title">{{item.param}}</span>
                    </template>
                    <el-descriptions :column="1" border>
                        <el-descriptions-item label="类型">{{item.type}}</el-descriptions-item>
                        <el-descriptions-item label="必填">{{item.required}}</el-descriptions-item>
                        <el-descriptions-item label="说明">{{item.desc}}</el-descriptions-item>
                    </el-descriptions>
                </el-collapse-item>
            </el-collapse>

            <h5>响应示例</h5>
            <el-card class="code-card" shadow="hover">
                <pre><code class="language-json">{{payResponse}}</code></pre>
            </el-card>

            <h5>状态码说明</h5>
            <el-card class="status-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item v-for="(item, index) in payStatusCodes" 
                        :key="index" 
                        :label="'状态码：' + item.code">
                        {{item.desc}}
                    </el-descriptions-item>
                </el-descriptions>
            </el-card>
        </div>

        <!-- 查询支付状态 -->
        <div class="doc-content" v-show="activeIndex === '4'">
            <h4>4. 查询支付状态</h4>
            
            <h5>基本信息</h5>
            <el-card class="info-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item label="接口路径">/shopapi.php?act=serve</el-descriptions-item>
                    <el-descriptions-item label="请求方式">POST</el-descriptions-item>
                    <el-descriptions-item label="Content-Type">application/json</el-descriptions-item>
                </el-descriptions>
            </el-card>

            <h5>请求参数</h5>
            <el-collapse accordion>
                <el-collapse-item v-for="(item, index) in serveParams" :key="index" :title="item.param">
                    <template slot="title">
                        <span>{{item.param}}</span>
                        <el-tag v-if="item.required === '是'" size="mini" type="danger" style="margin-left: 8px;">必填</el-tag>
                    </template>
                    <el-descriptions :column="1" border>
                        <el-descriptions-item label="类型">{{item.type}}</el-descriptions-item>
                        <el-descriptions-item label="必填">{{item.required}}</el-descriptions-item>
                        <el-descriptions-item label="说明">{{item.desc}}</el-descriptions-item>
                    </el-descriptions>
                </el-collapse-item>
            </el-collapse>

            <h5>响应示例</h5>
            <el-card class="code-card" shadow="hover">
                <pre><code class="language-json">{{serveResponse}}</code></pre>
            </el-card>

            <h5>状态码说明</h5>
            <el-card class="status-card" shadow="hover">
                <el-descriptions :column="1" border>
                    <el-descriptions-item v-for="(item, index) in serveStatusCodes" 
                        :key="index" 
                        :label="'状态码：' + item.code">
                        {{item.desc}}
                    </el-descriptions-item>
                </el-descriptions>
            </el-card>
        </div>
    </el-card>
</div>
  </div>
</div>

<script>
new Vue({
    el: '#app',
    data() {
        return {
            activeIndex: '1',
            getShopInfoParams: [{
                param: 'uid',
                type: 'string',
                required: '是',
                desc: '商家用户ID'
            }],
            getShopInfoResponse: JSON.stringify({
                code: 1,
                msg: {
                    shopmsg: "商城公告信息",
                    shopregister: "0"
                },
                class: [{
                    cid: "1",
                    name: "商品名称",
                    price: 10.00,
                    content: "商品描述"
                }]
            }, null, 4),
            getShopInfoStatusCodes: [{
                code: '1',
                desc: '获取成功'
            }, {
                code: '-1',
                desc: '参数错误/余额不足/密钥未开通/支付配置未生效'
            }],
            queryCourseParams: [{
                param: 'uid',
                type: 'string',
                required: '是',
                desc: '用户ID'
            }, {
                param: 'ptid',
                type: 'string',
                required: '是',
                desc: '平台ID'
            }, {
                param: 'user',
                type: 'string',
                required: '是',
                desc: '账号'
            }, {
                param: 'pass',
                type: 'string',
                required: '是',
                desc: '密码'
            }, {
                param: 'school',
                type: 'string',
                required: '否',
                desc: '学校名称'
            }],
            queryCourseResponse: JSON.stringify({
                code: 200,
                userinfo: "账号 密码",
                info: "丸子丸子丸子丸子",
                data: "课程信息"
            }, null, 4),
            queryCourseStatusCodes: [{
                code: '200',
                desc: '查询成功'
            }, {
                code: '-1',
                desc: '用户不存在/账号被封禁/接口未开通'
            }, {
                code: '-2',
                desc: '平台项目不存在'
            }, {
                code: '0',
                desc: 'uid、平台ID、账号和密码不能为空'
            }],
            payParams: [{
                param: 'uid/yqm',
                type: 'string',
                required: '是',
                desc: '用户ID或邀请码(二选一)'
            }, {
                param: 'ptid',
                type: 'string',
                required: '是',
                desc: '课程ID'
            }, {
                param: 'money',
                type: 'number',
                required: '是',
                desc: '支付金额'
            }, {
                param: 'payment_method',
                type: 'string',
                required: '是',
                desc: '支付方式(wxpay/alipay)'
            }, {
                param: 'user',
                type: 'string',
                required: '是',
                desc: '账号'
            }, {
                param: 'pass',
                type: 'string',
                required: '是',
                desc: '密码'
            }, {
                param: 'school',
                type: 'string',
                required: '否',
                desc: '学校名称'
            }, {
                param: 'kcnames',
                type: 'array',
                required: '是',
                desc: '课程名称列表'
            }],
            payResponse: JSON.stringify({
                code: 200,
                msg: "success",
                pay_url: "https://支付网关/submit.php?pid=xxx&type=alipay&...",
                order_no: "2026110100012345"
            }, null, 4),
            payStatusCodes: [{
                code: '200',
                desc: '下单成功，跳转 pay_url 完成支付'
            }, {
                code: '-1',
                desc: '用户无效/密钥未开通/支付配置不完整/课程不存在/支付方式不支持'
            }],
            serveParams: [{
                param: 'gid',
                type: 'string',
                required: '是',
                desc: '下单时返回的支付流水号（同 session 下可省略）'
            }],
            serveResponse: JSON.stringify({
                code: 200,
                msg: "status update"
            }, null, 4),
            serveStatusCodes: [{
                code: '200',
                desc: '订单已处理完成'
            }, {
                code: '201',
                desc: '订单正在处理中'
            }, {
                code: '202',
                desc: '支付未完成'
            }, {
                code: '-1',
                desc: '订单不存在/状态异常'
            }]
        }
    },
    methods: {
        handleSelect(key) {
            this.activeIndex = key;
        }
    }
})
</script>

<style>
.doc-content {
    margin-top: 20px;
    padding: 15px;
}

/* 导航菜单样式 */
.el-menu--horizontal {
    border: none !important;
    background: transparent;
    margin-bottom: 20px;
    border-bottom: 2px solid #f0f2f5 !important;
}

.el-menu--horizontal>.el-menu-item {
    height: 40px;
    line-height: 40px;
    font-size: 14px;
    padding: 0 20px;
    margin: 0;
    border-bottom: 2px solid transparent;
}

.el-menu--horizontal>.el-menu-item.is-active {
    border-bottom: 2px solid #409eff !important;
    color: #409eff !important;
    background: transparent !important;
}

.el-menu--horizontal>.el-menu-item:hover {
    background: transparent;
    color: #409eff;
}

/* 卡片样式 */
.info-card, .code-card, .status-card {
    margin-bottom: 15px;
}

/* 代码卡片：深色代码区（解决浅底浅字看不清） */
.code-card {
    background: #0f172a !important;
    border: 1px solid #1e293b !important;
    border-radius: 4px;
}
.code-card .el-card__body {
    background: #0f172a !important;
    padding: 0 !important;
}

/* 参数标题样式 */
.param-title {
    font-weight: 500;
    color: #303133;
}

/* 代码块样式：深底亮字，强制覆盖全局 pre/code 配色 */
pre {
    margin: 0;
    padding: 15px;
    border-radius: 4px;
    overflow-x: auto;
    background: #0f172a !important;
    background-color: #0f172a !important;
    color: #f1f5f9 !important;
    text-shadow: none !important;
}

pre code,
.code-card code {
    font-family: 'Fira Code', Monaco, Consolas, 'Courier New', monospace;
    font-size: 13px;
    color: #f1f5f9 !important;
    background: transparent !important;
    background-color: transparent !important;
    text-shadow: none !important;
}

/* 标题样式 */
h4 {
    font-size: 18px;
    font-weight: 500;
    color: #303133;
    margin: 25px 0 15px;
}

h5 {
    font-size: 15px;
    font-weight: 500;
    color: #606266;
    margin: 20px 0 12px;
}

/* 移动端适配 */
@media screen and (max-width: 768px) {
    .doc-content {
        padding: 10px 5px;
    }
    
    .el-menu--horizontal {
        display: flex;
        padding: 0;
        border-bottom: none !important;
    }
    
    .el-menu--horizontal>.el-menu-item {
        flex: 1;
        padding: 0;
        font-size: 13px;
        text-align: center;
        border-bottom: 2px solid transparent;
    }
    
    .el-menu--horizontal>.el-menu-item.is-active {
        border-bottom: 2px solid #409eff !important;
    }
    
    pre {
        font-size: 12px;
        padding: 10px;
    }
    
    .el-descriptions-item__label {
        width: 100px;
    }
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
