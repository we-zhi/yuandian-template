
    var vm = new Vue({
        el: "#uuidindex",
        data: {
            row: null,
        },
        methods: {
            userinfo: function() {
                var load = layer.load(2);
                axios.post("/apisub.php?act=uuidinfo")
                    .then(response => {
                        layer.close(load);
                        const data = response.data;
                        if (data.code == 1) {
                            this.row = data;
                        } else {
                            layer.alert(data.msg, {
                                icon: 2
                            });
                        }
                    })
                    .catch(error => {
                        layer.close(load);
                        console.error(error);
                        layer.alert('请求失败，请检查网络', {
                            icon: 2
                        });
                    });
            }
        },
        mounted() {
            this.userinfo();
        }
    });
