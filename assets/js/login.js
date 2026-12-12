(function(){
    // 防止页面被嵌套在iframe中
    if (self !== top) {
        top.location.href = window.location.href;
    }

    // 初始化Vue实例
    var vm = new Vue({
        el: ".container",
        data: {
            dl: {},  // 登录表单数据
            reg: {}  // 注册表单数据
        },
        methods: {
            // 登录功能
            login: function(event) {
                event.preventDefault();
                // 验证账号密码不为空
                if (!this.dl.user || !this.dl.pass) {
                    layer.msg('账号密码不能为空', {icon: 2});
                    return;
                }
                // 显示加载状态
                showLoading(true);
                // 发送登录请求
                axios.post("/apisub.php?act=login", {
                    user: this.dl.user,
                    pass: this.dl.pass
                }, {
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    transformRequest: [function (data) {
                        let ret = '';
                        for (let it in data) {
                            ret += encodeURIComponent(it) + '=' + encodeURIComponent(data[it]) + '&';
                        }
                        return ret;
                    }]
                }).then(function(response) {
                    showLoading(false);
                    // 登录成功处理
                    if (response.data.code == 1) {
                        layer.msg(response.data.msg, {icon: 1});
                        // 根据uid判断跳转地址（uid=1跳index，否则跳mzsm）
                        const targetUrl = response.data.uid === 1 
                            ? ROUTE_CONFIG.loginSuccess 
                            : ROUTE_CONFIG.disclaimer;
                        setTimeout(function() {
                            window.location.href = targetUrl;
                        }, 1000);
                    } 
                    // 需要二次验证
                    else if (response.data.code == 5) {
                        vm.login2();
                    } 
                    // 登录失败
                    else {
                        layer.msg(response.data.msg, {icon: 2});
                    }
                }).catch(() => {
                    showLoading(false);
                });
            },

            // 注册功能
            register: function(event) {
                event.preventDefault();
                // 验证所有字段不为空
                if (!this.reg.user || !this.reg.pass || !this.reg.name || !this.reg.yqm) {
                    layer.msg('所有项不能为空', {icon: 2});
                    return;
                }
                // 显示加载状态
                showLoading(true);
                // 发送注册请求
                axios.post("/apisub.php?act=register", {
                    name: this.reg.name,
                    user: this.reg.user,
                    pass: this.reg.pass,
                    yqm: this.reg.yqm
                }, {
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    transformRequest: [function (data) {
                        let ret = '';
                        for (let it in data) {
                            ret += encodeURIComponent(it) + '=' + encodeURIComponent(data[it]) + '&';
                        }
                        return ret;
                    }]
                }).then(function(response) {
                    showLoading(false);
                    // 注册成功处理
                    if (response.data.code == 1) {
                        // 自动填充登录表单
                        this.dl.user = this.reg.user;
                        this.dl.pass = this.reg.pass;
                        // 切换到登录面板
                        this.showSignIn(event);
                        layer.msg(response.data.msg, {icon: 1});
                    } 
                    // 注册失败
                    else {
                        layer.msg(response.data.msg, {icon: 2});
                    }
                }.bind(this)).catch(() => {
                    showLoading(false);
                });
            },

            // 切换到注册面板
            showSignUp: function(event) {
                event.preventDefault();
                this.$refs.container.classList.add("right-panel-active");
            },

            // 切换到登录面板
            showSignIn: function(event) {
                event.preventDefault();
                this.$refs.container.classList.remove("right-panel-active");
            },

            // 二次验证功能
            login2: function() {
                const verifyLayer = layer.open({
                    type: 1,
                    title: '',
                    closeBtn: 0,
                    area: ['300px', 'auto'],
                    shade: 0.5,
                    content: `
                        <div style="padding: 12px;">
                            <div class="text-box">
                                <i class="layui-icon layui-icon-lock"></i>
                                <input type="password" id="verifyCode" class="input" placeholder="请输入二次验证密码" autocomplete="one-time-code" />
                            </div>
                            <div class="verify-btn-group">
                                <button type="button" class="verify-btn verify-cancel">取消</button>
                                <button type="button" class="verify-btn verify-confirm">确认</button>
                            </div>
                        </div>
                    `,
                    success: function(layero) {
                        // 自动聚焦输入框
                        layero.find('#verifyCode').focus();

                        // 确认按钮点击事件
                        layero.find('.verify-confirm').on('click', function() {
                            const pass2 = layero.find('#verifyCode').val();
                            if (!pass2) {
                                layer.msg('请输入二次验证密码', {icon: 2});
                                return;
                            }
                            
                            // 显示加载状态
                            showLoading(true);
                            // 发送二次验证请求
                            vm.$http.post("/apisub.php?act=login", {
                                user: vm.dl.user,
                                pass: vm.dl.pass,
                                pass2: pass2
                            }, {emulateJSON: true}).then(function (data) {
                                showLoading(false);
                                // 验证成功
                                if (data.data.code == 1) {
                                    layer.close(verifyLayer);
                                    layer.msg(data.data.msg, {icon: 1});
                                    // 根据uid判断跳转地址
                                    const targetUrl = data.data.uid === 1 
                                        ? ROUTE_CONFIG.loginSuccess 
                                        : ROUTE_CONFIG.disclaimer;
                                    setTimeout(function () {
                                        window.location.href = targetUrl;
                                    }, 1000);
                                } 
                                // 验证失败
                                else {
                                    layer.msg(data.data.msg, {icon: 2});
                                }
                            }).catch(() => {
                                showLoading(false);
                            });
                        });
                        
                        // 取消按钮点击事件
                        layero.find('.verify-cancel').on('click', function() {
                            layer.close(verifyLayer);
                        });
                        
                        // 回车键触发确认
                        layero.find('#verifyCode').on('keydown', function(e) {
                            if (e.keyCode === 13) {
                                layero.find('.verify-confirm').click();
                            }
                        });
                    }
                });
            }
        }
    });

    // 加载状态控制函数
    function showLoading(show) {
        const overlay = document.getElementById('loadingOverlay');
        overlay.classList.toggle('active', show);
    }

    // 页面加载完成后初始化
    window.addEventListener('load', function() {
        // 延迟初始化非核心功能（避免阻塞登录）
        setTimeout(function() {
            // 设置随机壁纸并返回设备类型
            function setRandomWallpaper() {
                const isMobile = window.innerWidth < 768;
                const wallpapers = WALLPAPER_CONFIG; // 使用全局壁纸配置
                const randomIndex = Math.floor(Math.random() * wallpapers.length);
                const selectedWallpaper = wallpapers[randomIndex];
                
                const img = new Image();
                img.src = selectedWallpaper;
                img.referrerPolicy = 'no-referrer';
                
                // 壁纸加载成功
                img.onload = function() {
                    document.body.style.backgroundImage = `url('${selectedWallpaper}')`;
                    document.querySelector('.bg-placeholder').style.opacity = '0';
                    setTimeout(() => {
                        document.querySelector('.bg-placeholder').style.display = 'none';
                    }, 300);
                };
                
                // 壁纸加载失败
                img.onerror = function() {
                    console.error('壁纸加载失败，使用默认背景');
                    document.querySelector('.bg-placeholder').style.opacity = '0';
                };
                
                return isMobile ? '移动设备' : '电脑设备';
            }

            // 检测设备并设置壁纸
            function detectDeviceAndSetWallpaper() {
                const deviceType = setRandomWallpaper();
                document.getElementById('deviceInfo').textContent = deviceType;
            }

            // 获取滚动公告
            function getScrollNotice() {
                axios.get('/apisub.php?act=get_scroll_notice')
                  .then(function (response) {
                        if (response.data.code === 1) {
                            const noticeScroll = document.querySelector('.notice-scroll');
                            noticeScroll.innerHTML = response.data.data.replace(/\n/g, '&nbsp;&nbsp;&nbsp;&nbsp;');
                        } else {
                            console.error(response.data.msg);
                        }
                    })
                  .catch(function (error) {
                        console.error('请求滚动公告时出错:', error);
                    });
            }

            // 执行初始化
            detectDeviceAndSetWallpaper();
            getScrollNotice();

            // 窗口大小变化时重新检测设备
            window.addEventListener('resize', function() {
                clearTimeout(this.resizeTimeout);
                this.resizeTimeout = setTimeout(() => {
                    const deviceType = setRandomWallpaper();
                    document.getElementById('deviceInfo').textContent = deviceType;
                }, 500);
            });
        }, 500);
    });
})();