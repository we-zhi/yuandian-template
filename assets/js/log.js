
new Vue({
    el: "#loglist",
    data: {
        row: null,
        sex: [],
        type: '',
        types: '',
        qq: ''
    },
    methods: {
        get: function(page) {
            const params = new URLSearchParams();
            params.append('page', page);
            params.append('type', this.type);
            params.append('types', this.types);
            params.append('qq', this.qq);
            axios.post("/apisub.php?act=loglist", params).then(response => {	
                if (response.data.code === 1) {			                     	
                    this.row = response.data;			             			                     
                } else {
                    layer.msg(response.data.msg, { icon: 2 });
                    this.row = { data: [], last_page: 0, current_page: 1 }; // 初始化空数据
                }
            }).catch(error => {
                layer.msg('请求失败', { icon: 2 });
                this.row = { data: [], last_page: 0, current_page: 1 };
            });
        },
        getTypeClass: function(type) {
            // 根据操作类型返回不同样式类
            const typeMap = {
                '批量提交': 'success',
                '添加任务': 'success',
                'API添加任务': 'success',
                '删除订单信息': 'danger',
                '查课': 'warning',
                'API查课': 'warning',
                '代理充值': 'warning',
                '上级充值': 'success',
                '添加商户': 'primary',
                '修改费率': 'info',
                '登录': 'info',
                '登录失败': 'danger',
                '卡密充值': 'success',
                '实习提交扣费': 'warning',
                '病例提交扣费': 'warning',
                '实习订单退款': 'success',
                '病例订单退款': 'success',
                '订单退款': 'success',
                '暂停': 'warning',
                '批量同步状态': 'info',
                '批量补刷': 'info',
                '批量转秒': 'info',
                '批量停止': 'warning',
                '秒刷': 'success',
                '修改密码': 'info',
                '设置邀请码': 'info',
                '开通邀请码': 'success',
                '修改邀请码': 'info',
                '重置密码': 'warning',
                '质押状态': 'info',
                '每日数据通知': 'info',
                '实习订单状态更新': 'info',
                '病例订单状态更新': 'info'
            };
            return typeMap[type] || 'default';
        }
    },
    mounted() {
        this.get(1);
        $('.preloader').fadeOut('slow');
    }
});
