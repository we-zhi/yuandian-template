
const onlineRechargeVm = new Vue({
    el: '#onlineRecharge',
    data: {
        money: '',
        out_trade_no: '',
        currencyType: 'points', // 默认选择积分
    },
    methods: {
        pay: function () {
            var load = layer.load(2);
            const params = new URLSearchParams();
            params.append('money', this.money);
            params.append('currency_type', this.currencyType);

            axios
                .post('/apisub.php?act=pay', params)
                .then((response) => {
                    layer.close(load);
                    const data = response.data;
                    if (data.code == 1) {
                        $('#pay2').show();
                        this.out_trade_no = data.out_trade_no;
                        layer.msg(data.msg, { icon: 1, time: 2000, anim: 0 });
                        layer.open({
                            type: 1,
                            title: '请选择支付方式',
                            closeBtn: 0,
                            area: ['280px', '380px'],
                            skin: 'layui-bg-gray',
                            shadeClose: true,
                            content: $('#pay2'),
                            end: function () {
                                $('#pay2').hide();
                            },
                        });
                    } else {
                        layer.msg(data.msg, { icon: 2, time: 2000, anim: 6 });
                    }
                })
                .catch((error) => {
                    layer.close(load);
                    layer.msg('请求失败，请重试', { icon: 2 });
                });
        },
        szgg: function () {
            layer.prompt(
                { title: '设置代理公告，您的代理可看到', formType: 2 },
                function (notice, index) {
                    layer.close(index);
                    var load = layer.load(2);

                    const params = new URLSearchParams();
                    params.append('notice', notice);

                    axios
                        .post('/apisub.php?act=user_notice', params)
                        .then((response) => {
                            layer.close(load);
                            const data = response.data;
                            if (data.code == 1) {
                                iziToast.success({
                                    title: data.msg,
                                    position: 'topRight',
                                });
                                window.location.href = '';
                            } else {
                                iziToast.error({
                                    title: data.msg,
                                    position: 'topRight',
                                });
                            }
                        })
                        .catch(() => {
                            layer.close(load);
                            layer.msg('请求失败，请重试', { icon: 2 });
                        });
                }
            );
        },
    },
    mounted() {
        $('.preloader').fadeOut('slow');
    },
});
