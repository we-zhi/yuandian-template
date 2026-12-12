<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>加载中...</title>
    <!-- Vant 样式：本地优先，失败回退国内镜像（bootcdn），境外 CDN 仅作最后兜底 -->
    <link rel="stylesheet" href="static/css/vant.min.css" onerror="this.onerror=null;this.href='https://cdn.bootcdn.net/ajax/libs/vant/2.12.54/index.min.css';"/>
    <style>
        :root {
            --alipay-color: #00A3EE;
            --wechat-color: #07C160;
            --primary-bg: #f7f8fa;
        }
        body { background-color: var(--primary-bg); font-family: -apple-system, BlinkMacSystemFont, "Helvetica Neue", sans-serif; margin: 0; }
        [v-cloak] { display: none; }

        /* 顶部导航与公告 */
        .van-nav-bar { background: #fff; }
        .van-nav-bar__title { font-weight: 800; color: #323233; }
        .custom-notice { margin: 10px 16px !important; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }

        /* 步骤条美化 */
        .steps-wrap { padding: 12px 16px; background: transparent; }
        .steps-container { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .step-item { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; }
        .step-dot { width: 10px; height: 10px; border-radius: 50%; background: #ebedf0; margin-bottom: 6px; border: 2px solid #fff; box-shadow: 0 0 0 1px #ebedf0; transition: 0.3s; }
        .step-label { font-size: 11px; color: #969799; font-weight: 500; }
        .step-item.active .step-dot { background: #1989fa; box-shadow: 0 0 0 3px rgba(25,137,250,0.2); }
        .step-item.active .step-label { color: #1989fa; font-weight: bold; }
        .step-item.completed .step-dot { background: #07c160; }

        /* 课程列表卡片美化 - 深度优化区 */
        .main-content { padding: 0 16px 100px; }
        .course-card { 
            background: #ffffff; border-radius: 12px; overflow: hidden; 
            margin-bottom: 12px; display: flex; padding: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.02);
            transition: all 0.2s ease;
            align-items: stretch; /* 让高度对齐 */
        }
        .course-card:active { transform: scale(0.98); background: #f9f9f9; }
        
        .course-image-container { 
            width: 80px; height: 80px; flex: 0 0 80px; 
            border-radius: 8px; overflow: hidden; background: #f0f0f0; 
        }
        .course-image { width: 100%; height: 100%; object-fit: cover; }
        
        .course-info { padding: 2px 0 2px 12px; flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; }
        .course-name { 
            font-size: 14px; font-weight: 600; color: #333; 
            line-height: 1.3; margin-bottom: 4px;
            display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden;
        }
        .course-desc { 
            font-size: 11px; color: #a0a0a0; margin-bottom: 4px; 
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .course-footer { display: flex; justify-content: space-between; align-items: flex-end; }
        .course-price { font-size: 16px; color: #ee0a24; font-weight: 700; line-height: 1; }
        .course-price::before { content: '¥'; font-size: 11px; margin-right: 1px; }

        /* 选购按钮小调整 */
        .buy-btn { height: 26px !important; line-height: 24px !important; font-size: 11px !important; padding: 0 10px !important; border-radius: 6px !important; }

        /* 表单与内容区 */
        .step-content { background: #ffffff; border-radius: 16px; padding: 20px 16px; margin-top: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .van-button--round { border-radius: 10px !important; font-weight: bold; }
        
        .btn-alipay { background: var(--alipay-color) !important; border-color: var(--alipay-color) !important; }
        .btn-wechat { background: var(--wechat-color) !important; border-color: var(--wechat-color) !important; }
        
        .bottom-button { 
            position: fixed; bottom: 0; left: 0; right: 0; padding: 16px 20px calc(16px + env(safe-area-inset-bottom)); 
            background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05); display: flex; gap: 12px; z-index: 100; 
        }

        .payment-qr-container { padding: 30px 20px; text-align: center; }
        .qr-border { width: 220px; height: 220px; margin: 0 auto 15px; border: 2px solid #f0f0f0; border-radius: 16px; padding: 10px; background: #fff; }
    </style>
</head>
<body>
    <div id="app" v-cloak>
        <van-nav-bar :title="shopInfo.msg.shopname || '在线教育商城'" fixed placeholder border></van-nav-bar>

        <van-notice-bar 
            left-icon="volume-o" 
            class="custom-notice" 
            :scrollable="true" 
            :text="shopInfo.msg.shopmsg" 
            color="#1989fa" 
            background="#ecf9ff">
        </van-notice-bar>
        
        <div class="steps-wrap">
            <div class="steps-container">
                <div class="step-item" v-for="(step, index) in steps" :key="index" :class="{'active': currentStep === index, 'completed': currentStep > index}">
                    <div class="step-dot"></div><div class="step-label">{{step}}</div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div v-show="currentStep === 0">
                <van-search v-model="searchKey" placeholder="搜索您需要的课程..." shape="round" background="transparent"></van-search>
                <div v-if="loading" style="text-align: center; padding: 40px;"><van-loading size="24px" vertical>正在获取课表...</van-loading></div>
                <div v-else class="course-list">
                    <div v-for="item in filteredShopList" :key="item.cid" class="course-card" @click="selectCourse(item)">
                        <div class="course-image-container">
                            <img :src="item.image" class="course-image">
                        </div>
                        <div class="course-info">
                            <div>
                                <div class="course-name">{{item.name}}</div>
                                <div class="course-desc">查课格式：{{item.content || '请点击选购查看详情'}}</div>
                            </div>
                            <div class="course-footer">
                                <div class="course-price">{{(item.price || 0).toFixed(2)}}</div>
                                <van-button round type="info" class="buy-btn">选购</van-button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-show="currentStep === 1" class="step-content">
                <div style="margin-bottom: 20px; border-left: 4px solid #1989fa; padding-left: 10px; font-weight: bold;">填写学习账号</div>
                <van-form @submit="onSubmitAccount">
                    <van-field v-model="orderForm.school" label="就读学校" placeholder="请输入完整学校名称" :rules="[{ required: true }]" label-width="70px"></van-field>
                    <van-field v-model="orderForm.username" label="登录账号" placeholder="手机号/学号/ID" :rules="[{ required: true }]" label-width="70px"></van-field>
                    <van-field v-model="orderForm.password" label="登录密码" type="password" placeholder="请输入查询密码" :rules="[{ required: true}]" label-width="70px"></van-field>
                    <div style="margin: 30px 16px 10px; display: flex; gap: 12px;">
                        <van-button round block @click="prevStep">上一步</van-button>
                        <van-button round block type="info" native-type="submit" :loading="querying">立即查询</van-button>
                    </div>
                </van-form>
            </div>

            <div v-show="currentStep === 2" class="step-content">
                <van-search v-model="searchKey" placeholder="在查询结果中搜索..." shape="round"></van-search>
                <div style="max-height: 400px; overflow-y: auto;">
                    <van-checkbox-group v-model="selectedCourseIds">
                        <van-cell-group inset>
                            <van-cell v-for="course in filteredCourses" :key="course.id" :title="course.name" clickable @click="toggleSelection(course.name)" title-style="font-size:14px;">
                                <template #right-icon><van-checkbox :name="course.name" ref="checkboxes" /></template>
                            </van-cell>
                        </van-cell-group>
                    </van-checkbox-group>
                </div>
                <div class="bottom-button">
                    <van-button round block @click="prevStep">重填账号</van-button>
                    <van-button round block type="info" @click="confirmCourseSelection">确认勾选 ({{selectedCourseIds.length}})</van-button>
                </div>
            </div>

            <div v-show="currentStep === 3" class="step-content">
                <van-cell-group inset title="结算清单" style="margin: 0;">
                    <van-cell title="学习账号" :value="orderForm.username"></van-cell>
                    <van-cell title="下单数量" :value="selectedCourseIds.length + ' 门'"></van-cell>
                    <van-cell title="应付总额" :value="'¥' + selectedCourse.price" value-class="course-price"></van-cell>
                </van-cell-group>
                <div style="margin: 30px 10px 10px;">
                    <div style="display: flex; gap: 12px; margin-bottom: 15px;">
                        <van-button round block type="primary" class="btn-alipay" icon="alipay" @click="startWithAlipay" :loading="submitting">支付宝支付</van-button>
                        <van-button round block type="info" class="btn-wechat" icon="wechat" @click="startWithWechat" :loading="submitting">微信支付</van-button>
                    </div>
                    <van-button round block plain @click="prevStep">返回修改</van-button>
                </div>
            </div>

            <div v-show="currentStep === 4" class="step-content" style="text-align: center; padding: 50px 20px;">
                <van-icon name="checked" color="#07c160" size="80" />
                <h2 style="margin: 20px 0 10px;">订单提交成功</h2>
                <p style="color: #999; font-size: 14px; line-height: 1.6;">我们已收到您的订单，系统正在排队为您安排导师，请注意查看进度。</p>
                <van-button round type="info" block style="margin-top: 40px;" @click="backToHome">返回首页</van-button>
            </div>
        </div>
    </div>

    <!-- 脚本：本地优先 + 多级回退，彻底摆脱对单一 CDN 的依赖 -->
    <script src="static/js/vue.min.js"></script>
    <script>
    // Vue 兜底：本地缺失时回退国内 CDN（bootcdn），再回退境外
    if (typeof Vue === 'undefined') {
        document.write('<script src="https://cdn.bootcdn.net/ajax/libs/vue/2.6.12/vue.min.js"><\/script>');
    }
    </script>
    <script src="static/js/vant.min.js" onerror="var s=document.createElement('script');s.src='https://cdn.bootcdn.net/ajax/libs/vant/2.12.54/vant.min.js';document.head.appendChild(s);"></script>
    <script src="static/js/axios.min.js"></script>
    <script>
    // axios 兜底（Vant 内部依赖 Vue，Vue 未就绪时稍后重试）
    (function(){
        var tries = 0;
        var t = setInterval(function(){
            tries++;
            if (typeof Vue !== 'undefined' && typeof vant !== 'undefined') {
                clearInterval(t);
                return;
            }
            if (tries > 40) { clearInterval(t); return; }
            if (typeof Vue === 'undefined') {
                var s = document.createElement('script');
                s.src = 'https://cdn.bootcdn.net/ajax/libs/vue/2.6.12/vue.min.js';
                document.head.appendChild(s);
            }
            if (typeof vant === 'undefined') {
                var s2 = document.createElement('script');
                s2.src = 'https://cdn.bootcdn.net/ajax/libs/vant/2.12.54/vant.min.js';
                document.head.appendChild(s2);
            }
        }, 500);
    })();
    </script>
    <script>
        // 等 Vue 与 Vant 都就绪再挂载，避免 CDN 兜底注入尚未完成时
        // new Vue 因未知组件 van-* 而中断，导致 v-cloak 不解除白屏
        (function mountApp() {
            var waited = 0;
            var timer = setInterval(function () {
                waited += 100;
                var ready = (typeof Vue !== 'undefined') &&
                            (typeof vant !== 'undefined' || typeof Vant !== 'undefined');
                if (!ready && waited < 15000) return;
                clearInterval(timer);
                if (typeof Vue === 'undefined') {
                    document.body.innerHTML = '<div style="padding:60px 20px;text-align:center;font-size:14px;color:#666;line-height:1.9">'
                        + '页面资源加载失败，请检查网络后刷新重试。<br>'
                        + '<span style="font-size:12px;color:#999">若持续失败，请联系站点管理员</span></div>';
                    return;
                }
                new Vue({
                    el: '#app',
            data: {
                currentStep: 0, searchKey: '', loading: false, submitting: false,
                shopInfo: { msg: { shopmsg: '', shopname: '' }, class: [] },
                selectedCourse: { name: '', price: 0, cid: '' },
                orderForm: { school: '', username: '', password: '' },
                courseList: [], selectedCourseInfo: null, querying: false, selectedCourseIds: [],
                paymentPollingInterval: null,
                pageSize: 20, steps: ['选类别', '填账号', '选课程', '去支付', '完成']
            },
            computed: {
                filteredShopList() {
                    let result = this.shopInfo.class || [];
                    if (this.searchKey) {
                        return result.filter(item => item.name.toLowerCase().includes(this.searchKey.toLowerCase()));
                    }
                    return result.slice(0, this.pageSize);
                },
                filteredCourses() {
                    if (!this.searchKey) return this.courseList;
                    return this.courseList.filter(c => c.name.toLowerCase().includes(this.searchKey.toLowerCase()));
                }
            },
            created() { this.loadShopInfo(); },
            methods: {
                loadShopInfo() {
                    const urlParams = new URLSearchParams(window.location.search);
                    this.loading = true;
                    axios.post(`../shopapi.php?act=getShopInfo`, { yqm: urlParams.get('yqm'), uid: urlParams.get('uid') })
                        .then(res => { 
                            if(res.data.code === 1) {
                                this.shopInfo = res.data;
                                if(res.data.msg.shopname) document.title = res.data.msg.shopname;
                            }
                        }).finally(() => { this.loading = false; });
                },
                selectCourse(course) { this.selectedCourse = { ...course, originalPrice: Number(course.price) }; this.currentStep = 1; window.scrollTo(0,0); },
                onSubmitAccount() {
                    const urlParams = new URLSearchParams(window.location.search);
                    this.querying = true;
                    this.$toast.loading({ message: '云端查课中...', forbidClick: true });
                    axios.post("../shopapi.php?act=queryCourse", { 
                        yqm: urlParams.get('yqm'), uid: urlParams.get('uid'), cid: this.selectedCourse.cid, 
                        school: this.orderForm.school, user: this.orderForm.username, pass: this.orderForm.password 
                    }).then(res => {
                        this.$toast.clear();
                        if (res.data.code === 200 || (res.data.data && res.data.data.length > 0)) {
                            this.courseList = res.data.data || [];
                            if(this.courseList.length > 0) { this.currentStep = 2; this.selectedCourseIds = []; }
                            else this.$toast('该账号下未发现可选课程');
                        } else this.$toast(res.data.msg || '查询失败，请检查账号密码');
                    }).finally(() => { this.querying = false; });
                },
                prevStep() { if(this.currentStep > 0) this.currentStep--; },
                toggleSelection(name) {
                    const i = this.selectedCourseIds.indexOf(name);
                    i === -1 ? this.selectedCourseIds.push(name) : this.selectedCourseIds.splice(i, 1);
                },
                confirmCourseSelection() {
                    if (this.selectedCourseIds.length === 0) return this.$toast('请至少勾选一门课程');
                    this.selectedCourseInfo = this.courseList.filter(c => this.selectedCourseIds.includes(c.name));
                    this.selectedCourse.price = (this.selectedCourse.originalPrice * this.selectedCourseIds.length).toFixed(2);
                    this.currentStep = 3;
                },
                startWithAlipay() { this.processPayment('alipay'); },
                startWithWechat() { this.processPayment('wxpay'); },
                processPayment(method) {
                    const urlParams = new URLSearchParams(window.location.search);
                    const payData = {
                        yqm: urlParams.get('yqm'), uid: urlParams.get('uid'), cid: this.selectedCourse.cid,
                        school: this.orderForm.school, user: this.orderForm.username, pass: this.orderForm.password,
                        kcname: this.selectedCourseInfo, money: this.selectedCourse.price, payment_method: method
                    };
                    this.submitting = true;
                    this.$toast.loading({ message: '正在创建订单...', forbidClick: true });
                    axios.post("../shopapi.php?act=pay", payData)
                        .then(res => {
                            this.$toast.clear();
                            // 全站统一走易支付收银台跳转，不再生成二维码
                            const targetUrl = res.data.pay_url || res.data.payurl || res.data.url;
                            if (targetUrl) {
                                if (res.data.gid) {
                                    payData.gid = res.data.gid;
                                }
                                this.startPaymentPolling(payData);
                                window.location.href = targetUrl;
                            } else {
                                this.$toast(res.data.msg || '下单失败，请稍后重试');
                            }
                        }).finally(() => { this.submitting = false; });
                },
                startPaymentPolling(payData) {
                    if (this.paymentPollingInterval) clearInterval(this.paymentPollingInterval);
                    this.paymentPollingInterval = setInterval(() => {
                        axios.post("../shopapi.php?act=serve", payData).then(res => {
                            const rawData = JSON.stringify(res.data).toLowerCase();
                            if (res.data.code === 200 || rawData.includes('success')) {
                                clearInterval(this.paymentPollingInterval);
                                this.currentStep = 4;
                            }
                        });
                    }, 3000);
                },
                backToHome() { location.reload(); }
            }
                });
            }, 100);
        })();
    </script>
</body>
</html>
