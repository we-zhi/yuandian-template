<?php
$title = '批量交单';
require_once('headiwk.php');
$addsalt = md5(mt_rand(0, 999) . time());
$_SESSION['addsalt'] = $addsalt;
?>
<style>
html,body{scrollbar-width:none;-ms-overflow-style:none}
html::-webkit-scrollbar,body::-webkit-scrollbar{display:none}
.page-container{padding:20px;background-color:#f5f7fa;min-height:100vh}
.page-container{scrollbar-width:none;-ms-overflow-style:none}
.page-container::-webkit-scrollbar{display:none}
.card-container{margin-bottom:20px}
.responsive-select-dropdown .el-select-dropdown__item{display:flex;justify-content:space-between;align-items:center;white-space:normal;padding:0 20px}
.responsive-select-dropdown .option-container{display:flex;justify-content:space-between;align-items:center;width:100%}
.responsive-select-dropdown .option-name{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-right:8px}
.responsive-select-dropdown .option-price{max-width:100px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#8492a6;flex-shrink:0}
@media (max-width:767.98px){.responsive-select-dropdown .el-select-dropdown__item{white-space:nowrap}
.responsive-select-dropdown .option-name{max-width:200px}
}
@media (min-width:768px){.responsive-select-dropdown .el-select-dropdown{width:auto!important}
.responsive-select-dropdown .option-name{max-width:none}
}
.form-section{margin-bottom:20px}
.button-group{margin-top:20px;text-align:center}
.button-group .el-button{margin:0 10px}
.result-table{margin-top:20px}
.pagination-container{margin-top:20px;text-align:center}
.warning-text{color:#f56c6c;font-size:14px;margin-top:10px}
</style>
<div class="page-container" id="add" v-cloak>
    <el-card class="card-container" shadow="hover">
        <div slot="header" class="clearfix">
            <span style="font-size: 18px; font-weight: bold;">
                批量交单
            </span>
        </div>
        
        <el-form :model="form" label-position="top" class="form-section">
            <el-form-item label="选择项目:">
                <el-select 
                    id="select" 
                    v-model="cid" 
                    @change="tips(cid)" 
                    filterable 
                    placeholder="直接输入名称即可搜索" 
                    popper-class="responsive-select-dropdown" 
                    style="width:100%"
                    size="large"
                >
                    <el-option 
                        v-for="class2 in class1" 
                        :key="class2.cid" 
                        :label="class2.name" 
                        :value="class2.cid"
                    >
                        <div class="option-container">
                            <span class="option-name">{{ class2.name }}</span>
                            <span class="option-price">{{ class2.price }}积分</span>
                        </div>
                    </el-option>
                </el-select>
            </el-form-item>
            
            <el-form-item label="账号信息:">
                <el-input
                    type="textarea"
                    v-model="userinfo"
                    :rows="12"
                    placeholder="填写格式：&#10例： 手机号 密码 课程 &#10或： 学校 账号 密码 课程 &#10多账号下单必须换行！ &#10务必一行一条信息且账号密码正确！"
                    style="width: 100%"
                ></el-input>
                <div class="warning-text" id="warning" v-if="content">
                    <span v-html="content"></span>
                </div>
            </el-form-item>
            
            
            <div class="button-group">
                <el-button type="danger" @click="checkUserinfo" icon="el-icon-check">
                    检查数据
                </el-button>
                <el-button type="primary" @click="add" icon="el-icon-upload2">
                    立即提交
                </el-button>
                <el-button @click="resetForm" icon="el-icon-refresh">
                    重置
                </el-button>
            </div>
        </el-form>
    </el-card>
</div>

<div class="page-container" id="loglist" v-cloak>
    <el-card class="card-container" shadow="hover">
        <div slot="header" class="clearfix">
            <span style="font-size: 18px; font-weight: bold;">
                <i class="el-icon-document"></i> 提交结果
            </span>
        </div>
        
        <el-table 
            :data="row.data" 
            stripe 
            border 
            style="width: 100%"
            class="result-table"
            v-loading="loading"
        >
            <el-table-column prop="id" label="ID" width="80" align="center"></el-table-column>
            <el-table-column prop="text" label="平台 学校 账号 密码 课程名称" min-width="300"></el-table-column>
            <el-table-column prop="money" label="预计扣费" width="120" align="center">
                <template slot-scope="scope">
                    <el-tag type="warning" size="small">{{ scope.row.money }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column prop="smoney" label="余额" width="120" align="center">
                <template slot-scope="scope">
                    <el-tag type="success" size="small">{{ scope.row.smoney }}</el-tag>
                </template>
            </el-table-column>
            <el-table-column prop="addtime" label="操作时间" width="180" align="center"></el-table-column>
        </el-table>
        
        <div class="pagination-container" v-if="row && row.last_page > 1">
            <el-pagination
                @current-change="get"
                :current-page="row.current_page"
                :page-size="row.per_page"
                :total="row.total"
                layout="total, prev, pager, next, jumper"
                background
            >
            </el-pagination>
        </div>
    </el-card>
</div>

<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>

<script>
var vm = new Vue({
    el: "#add",
    data: {
        row: [],
        check_row: [],
        userinfo: '',
        cid: '',
        class1: '',
        class3: '',
        activems: false,
        content: '',
        form: {
            cid: '',
            userinfo: ''
        }
    },
    methods: {
        resetForm: function() {
            this.cid = '';
            this.userinfo = '';
            this.content = '';
            this.$message.success('表单已重置');
        },
        add: function () {
            if (!this.cid) {
                this.$message.error("请先选择平台");
                return false;
            }
            if (!this.userinfo) {
                this.$message.error("请填写信息");
                return false;
            }
            var userinfo = this.userinfo.replace(/\r\n/g, "[br]").replace(/\n/g, "[br]").replace(/\r/g, "[br]");
            userinfo = userinfo.split('[br]'); // 分割

            for (var i = 0; this.class1.length > i; i++) {
                if (this.class1[i].cid == this.cid) {
                    var price = this.class1[i].price;
                    break;
                }
            }

            var kofei = price * userinfo.length;
            var num = userinfo.length;

            this.$confirm("检测到有" + num + "条账号信息，预计扣费" + kofei + "积分，具体扣费以提交结果为准", '温馨提示', {
                confirmButtonText: '确定交单',
                cancelButtonText: '取消',
                type: 'warning'
            }).then(() => {
                const loading = this.$loading({
                    lock: true,
                    text: '正在提交...',
                    spinner: 'el-icon-loading',
                    background: 'rgba(0, 0, 0, 0.7)'
                });
                
                vm.$http.post("/apisub.php?act=add_pl", {
                    cid: vm.cid,
                    userinfo: userinfo,
                    num: num
                }, {
                    emulateJSON: true
                }).then(function (data) {
                    loading.close();
                    if (data.data.code == 1) {
                        vm.$alert(data.data.msg, "提交结果", {
                            confirmButtonText: '确定',
                            type: 'success'
                        }).then(() => {
                            window.location.href = "";
                        });
                    } else {
                        vm.$alert(data.data.msg, "提交结果", {
                            confirmButtonText: '确定',
                            type: 'error'
                        });
                    }
                }, function () {
                    loading.close();
                    vm.$alert("服务器错误", "错误", {
                        confirmButtonText: '确定',
                        type: 'error'
                    });
                });
            }).catch(() => {
                this.$message.info('已取消提交');
            });
        },
        getclass: function () {
            const loading = this.$loading({
                lock: true,
                text: '加载中...',
                spinner: 'el-icon-loading',
                background: 'rgba(0, 0, 0, 0.7)'
            });
            this.$http.post("/apisub.php?act=getclassfl").then(function (data) {
                loading.close();
                if (data.data.code == 1) {
                    this.class1 = data.body.data;
                } else {
                    this.$message.error(data.data.msg);
                }
            });
        },
        checkUserinfo: function () {
            var lines = this.userinfo.split('\n');
            var errors = [];
            var correctedLines = [];
            for (var i = 0; i < lines.length; i++) {
                var line = lines[i].trim(); // 去除行首和行尾的空格
                var correctedLine = line.replace(/ +/g, ' '); // 替换多个空格为单个空格
                correctedLines.push(correctedLine);
                var parts = correctedLine.split(' ');
                if (parts.length < 3 || parts.length > 4) {
                    errors.push('第' + (i+1) + '行数据数量不正确，此行有' + parts.length + '个数据。');
                }
            }
            if (errors.length > 0) {
                this.$alert(errors.join('\n'), '数据检查结果', {
                    confirmButtonText: '确定',
                    type: 'warning'
                });
            } else {
                this.$message.success('数据检查通过！');
            }
            // 修正 userinfo 中的多于空格
            this.userinfo = correctedLines.join('\n');
        },
        tips: function (message) {
            for (var i = 0; this.class1.length > i; i++) {
                if (this.class1[i].cid == message) {
                    this.show = true;
                    this.content = this.class1[i].content;
                    return false;
                }
            }
        },
    },
    mounted() {
        this.getclass();
    }
});
</script>
<script>
new Vue({
    el: "#loglist",
    data: {
        row: null,
        type: '',
        types: '',
        qq: '',
        loading: false
    },
    methods: {
        get: function (page, a) {
            this.loading = true;
            data = {
                page: page,
                type: this.type,
                types: this.types,
                qq: this.qq
            }
            this.$http.post("/apisub.php?act=loglist1", data, {
                emulateJSON: true
            }).then(function (data) {
                this.loading = false;
                if (data.data.code == 1) {
                    this.row = data.body;
                } else {
                    this.$message.error(data.data.msg);
                }
            });
        }
    },
    mounted() {
        this.get(1);
    }
});
</script>