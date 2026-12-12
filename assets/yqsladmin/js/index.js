var homePage = {
    id: 'home',
    name: '系统主页',
    url: 'home.php',
    hide_close: true
};
// Vue Instance
var sp = new Vue({
    el: '.app',
    data: {
        version: 'v29.5',
        title: 'yqsladmin',
        default_active: 'home',
        pageList: [homePage],
        nativePage: homePage,
        // 移除 scrollX
        is_fold: false,
        is_mobile: false,
        is_menu_hidden: false,
        is_full_screen: false,
        user: {},
        themeV: localStorage.getItem('themeV') || '3',
        themeList: [
            { name: '光年风格', value: '3' },
            { name: '小月风格', value: '1' },
            { name: '琳琅风格', value: '2' }
        ],
        noMultiOpen: ['home', 'userinfo', 'passwd','apiinfo'],
        middle: null,  // 新增：引用 towards-middle
        scrollbarTimeout: null  // 新增：滚动条定时器
    },
    watch: {
        // Fullscreen Toggle
        is_full_screen: function(newValue) {
            if (newValue) {
                fullScreen();
            } else {
                fullScreenNormal();
            }
        },
        // Title Update
        title: function(newValue) {
            document.querySelector('title').innerHTML = newValue;
        }
    },
    methods: {
        fullScreen: function() {
            if(document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            }
            // 兼容火狐
            if(document.documentElement.mozRequestFullScreen) {
                document.documentElement.mozRequestFullScreen();
            }
            // 兼容谷歌等
            if(document.documentElement.webkitRequestFullScreen) {
                document.documentElement.webkitRequestFullScreen();
            }
            // 兼容IE
            if(document.documentElement.msRequestFullscreen) {
                document.documentElement.msRequestFullscreen();
            }
        },
        // Exit fullscreen function
        fullScreenNormal: function() {
            if(document.exitFullscreen) {
                document.exitFullscreen();
            }
            // 兼容火狐
            if(document.mozCancelFullScreen) {
                document.mozCancelFullScreen();
            }
            // 兼容谷歌等
            if(document.webkitExitFullscreen) {
                document.webkitExitFullscreen();
            }
            // 兼容IE
            if(document.msExitFullscreen) {
                document.msExitFullscreen();
            }
        },
        updateScreen: function() {
            this.is_mobile = window.innerWidth < 800;
            if (this.is_mobile) {
                this.is_menu_hidden = true;
                this.is_fold = true;
            } else {
                this.is_menu_hidden = false;
                this.is_fold = false;
            }
        },
        arrayDelete: function (arr, item){
        	var index = arr.indexOf(item);
         	if (index > -1) {
    		arr.splice(index, 1);
        	}
       },
        urlAppendArg: function(url, arg_str) {
	if(arg_str == null || arg_str.length == 0) {
		return url;
	}
	var index = url.indexOf('?');
	// ? 不存在
	if(index == -1) {
		return url + '?' + arg_str;
	}
	// ? 是最后一位
	if(index == url.length - 1) {
		return url + arg_str;
	}
	// ? 是其中一位
	if(index > -1 && index < url.length - 1) {
		// 如果最后一位是 不是&, 且 arg_str 第一位不是 &, 就增送一个 &
		if(url.lastIndexOf('&') != url.length - 1 && arg_str.indexOf('&') != 0) {
			return url + '&' + arg_str;
		} else {
			return url + arg_str;
		}
	}
},
        showTab: function(page) {
           if (!page || !page.name || !page.url) {
                console.error('Invalid page object for showTab. Requires name and url.', page);
                return;
            }
            // 直接复用内部的 showPage 逻辑
            this.showPage(page);
        }, // Theme Switching
        addTab: function(page) {
            if (!page || !page.name || !page.url) {
                console.error('Invalid page object for addTab. Requires name and url.', page);
                return;
            }
            // 确保 ID 存在
            if (!page.id) {
                page.id = 'ext_' + new Date().getTime() + '_' + Math.floor(Math.random() * 10000);
            }
            // 直接复用内部的 addPage 逻辑
            this.addPage(page);
        },
        toggleTheme: function(command) {
            this.themeV = command + "";
            localStorage.setItem('themeV', command);
            for (var i = 0; i < this.themeList.length; i++) {
                if (this.themeList[i].value + '' == command + '') {
                    this.$message({
                        message: '切换成功，' + this.themeList[i].name,
                        type: 'success'
                    });
                }
            }
        },
        // Dropdown Menu Handling
        handleCommand: function(command) {
            if (command === 'userinfo' || command === 'passwd') {
                var sameTypePages = this.getPagesByBaseId(command);
                if (sameTypePages.length >= 1) {
                    this.showPage(sameTypePages[0]);
                    return;
                }
                var uniqueId = this.generateUniqueId(command);
                var page = {
                    id: uniqueId,
                    name: command === 'userinfo' ? '个人中心' : '修改密码',
                    url: `${command}.php`
                };
                this.addPage(page);
                this.showPage(page);
            } else if (command === 'sjqy') {
                this.handleSjqy();
            } else if (command === 'logout') {
                this.loginOut();
            }
        },
        // Superior Migration
        handleSjqy: function() {
            this.$prompt('请输入要转移的上级UID', '上级迁移', {
                confirmButtonText: '下一步',
                cancelButtonText: '取消',
                inputPattern: /^\d+$/,
                inputErrorMessage: 'UID 必须为数字'
            }).then(({ value: uid }) => {
                this.$prompt('请输入要转移的上级邀请码', '上级迁移', {
                    confirmButtonText: '确认',
                    cancelButtonText: '取消',
                    inputPattern: /.+/,
                    inputErrorMessage: '邀请码不能为空'
                }).then(({ value: yqm }) => {
                    const loading = this.$loading({
                        lock: true,
                        text: '正在提交...',
                        spinner: 'el-icon-loading',
                        background: 'rgba(0, 0, 0, 0.7)'
                    });
                    axios.post('../apisub.php?act=sjqy', {
                        uid: uid,
                        yqm: yqm
                    }, {
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        transformRequest: [function(data) {
                            let ret = '';
                            for (let it in data) {
                                ret += encodeURIComponent(it) + '=' + encodeURIComponent(data[it]) + '&';
                            }
                            return ret.slice(0, -1);
                        }]
                    }).then(response => {
                        loading.close();
                        const data = response.data;
                        this.$message({
                            message: data.msg,
                            type: data.code == 1 ? 'success' : 'error',
                            iconClass: data.code == 1 ? 'el-icon-success' : 'el-icon-error'
                        });
                    }).catch(error => {
                        loading.close();
                        this.$message({
                            message: '请求失败，请稍后重试',
                            type: 'error'
                        });
                        console.error('上级迁移请求失败:', error);
                    });
                }).catch(() => {});
            }).catch(() => {});
        },
        // Logout
        loginOut: function() {
            axios.get('../apisub.php?act=logout').then(() => {
                this.$message({
                    message: '已退出登录',
                    type: 'success'
                });
                window.location.href = 'login.php';
            }).catch(error => {
                this.$message({
                    message: '退出登录失败，请稍后重试',
                    type: 'error'
                });
                console.error('退出登录请求失败:', error);
            });
        },
        // Right-Click Menu
        right_click: function(page, event) {
            var e = event || window.event;
            this.rightZB.x = e.clientX;
            this.rightZB.y = e.clientY;
            this.rightPage = page;
            this.rightShow = true;
        },
        right_menu_close: function() {
            this.rightShow = false;
        },
        right_f5: function() {
            this.showPage(this.rightPage);
            var cs = '.iframe' + this.rightPage.id;
            var iframe = document.querySelector(cs);
            iframe.setAttribute('src', iframe.getAttribute('src'));
            this.rightShow = false;
        },
        right_close: function() {
            if (this.rightPage.id == homePage.id + '') {
                this.$message({
                    message: '这个不能关闭哦',
                    type: 'warning'
                });
                return this.rightShow = false;
            }
            this.closePage(this.rightPage);
            this.rightShow = false;
        },
        right_close_other: function() {
            for (var i = 0; i < this.pageList.length; i++) {
                var page = this.pageList[i];
                if (page.id + '' == homePage.id + '' || page.id + '' == this.rightPage.id) {
                    continue;
                }
                this.closePage(page);
                i--;
            }
            this.rightShow = false;
        },
        right_close_all: function() {
            for (var i = 0; i < this.pageList.length; i++) {
                var page = this.pageList[i];
                if (page.id + '' == homePage.id + '') {
                    continue;
                }
                this.closePage(page);
                i--;
            }
            this.rightShow = false;
        },
        right_window_open: function() {
            var cs = '.iframe' + this.rightPage.id;
            var iframe = document.querySelector(cs);
            open(iframe.src);
            this.rightShow = false;
        },
        // Multi Open Page
        multiOpenPage: function(page) {
            var baseId = page.id.includes('_') ? page.id.split('_')[0] : page.id;
            if (this.noMultiOpen.includes(baseId)) {
                this.$message({
                    message: '此页面不允许多开',
                    type: 'warning'
                });
                return;
            }
            var sameTypePages = this.getPagesByBaseId(baseId);
            if (sameTypePages.length >= 10) {
                this.$message({
                    message: 'HOME页面标签多开数量达到总上限',
                    type: 'warning'
                });
                return;
            }
            this.$confirm('是否要多开当前页面？', '页面多开', {
                confirmButtonText: '确定',
                cancelButtonText: '取消',
                type: 'info'
            }).then(() => {
                var uniqueId = this.generateUniqueId(baseId);
                var newPage = {
                    id: uniqueId,
                    name: page.name,
                    url: page.url
                };
                this.addPage(newPage);
                this.showPage(newPage);
            }).catch(() => {});
        },
        // Menu Selection
        getPagesByBaseId: function(baseId) {
            return this.pageList.filter(page => page.id.startsWith(baseId + '_') || page.id === baseId);
        },
        generateUniqueId: function(baseId) {
            return baseId + '_' + Date.now() + '_' + Math.floor(Math.random() * 10000);
        },
        selectMenu: function(index, indexArray, event) {
            if (index === 'home') {
                // Check if home page is already open
                const homePage = this.pageList.find(page => page.id.startsWith('home'));
                if (homePage) {
                    this.$message({
                        message: '主页',
                        type: 'info'
                    });
                    this.showPage(homePage);
                    return;
                }
            }
            if (!index) {
                console.error("菜单项 index 为空");
                this.$message({
                    message: '菜单项配置错误',
                    type: 'error'
                });
                return;
            }
            var baseId = index;
            var sameTypePages = this.getPagesByBaseId(baseId);
            if (sameTypePages.length > 0) {
                this.showPage(sameTypePages[0]);
                return;
            }
            var url = index + '.php';
            var name = index;
            var clickedMenuItem = null;
            if (event && event.currentTarget && event.currentTarget instanceof HTMLElement) {
                clickedMenuItem = event.currentTarget;
            }
            this.$nextTick(() => {
                if (!clickedMenuItem) {
                    console.warn("event.currentTarget 无效，尝试查找活跃菜单项");
                    clickedMenuItem = document.querySelector('.el-menu-item.is-active');
                }
                if (clickedMenuItem && clickedMenuItem instanceof HTMLElement) {
                    const menuText = clickedMenuItem.querySelector('.menu-text');
                    if (menuText) {
                        name = menuText.textContent || menuText.innerText || index;
                    } else {
                        const textNodes = Array.from(clickedMenuItem.childNodes)
                            .filter(node => node.nodeType === Node.TEXT_NODE && node.nodeValue.trim());
                        if (textNodes.length > 0) {
                            name = textNodes.map(node => node.nodeValue.trim()).join(' ').trim();
                        } else {
                            name = clickedMenuItem.innerText?.trim() || index;
                        }
                    }
                } else {
                    console.error("未找到菜单项，index:", index);
                }
                var uniqueId = this.generateUniqueId(baseId);
                var page = {
                    id: uniqueId,
                    name: name,
                    url: url
                };
                this.addPage(page);
                this.showPage(page);
            });
        },
        closePage: function(page) {
            if (page == this.nativePage) {
                var index = this.pageList.indexOf(page);
                var prePage = this.pageList[index - 1];
                this.showPage(prePage);
            }
            arrayDelete(this.pageList, page);
        },
        addPage: function(page) {
            // --- 添加 ID 生成逻辑 ---
            if (!page.id) {
                page.id = 'ext_' + new Date().getTime() + '_' + Math.floor(Math.random() * 10000);
            }
            // -------------------------
            this.pageList.push(page);
        },
        showPage: function(page) {
            if (page.is_blank) {
                return open(page.url);
            }
            if (this.getPageById(page.id) == null) {
                this.addPage(page);
            }
            this.nativePage = page;
            var baseMenuIndex = page.id.includes('_') ? page.id.split('_')[0] : page.id;
            this.default_active = baseMenuIndex + '';
            this.$nextTick(function() {
                this.scrollToAuto();
            }.bind(this));
        },
        getPageById: function(id) {
            for (var i = 0; i < this.pageList.length; i++) {
                if (this.pageList[i].id + '' == id + '') {
                    return this.pageList[i];
                }
            }
            return null;
        },
        // Scroll Navigation
scrollToLeft: function() {
            var width = document.querySelector('.nav-right-2').clientWidth;
            this.middle.scrollLeft -= width / 10;  // 用 scrollLeft 替换 scrollX
            this.showScrollbar();  // 显示滚动条
        },
        // 修改 scrollToRight
        scrollToRight: function() {
            var width = document.querySelector('.nav-right-2').clientWidth;
            this.middle.scrollLeft += width / 10;  // 用 scrollLeft 替换
            this.showScrollbar();  // 显示滚动条
        },
        // 修改 scrollToAuto
        scrollToAuto: function() {
            if (this.nativePage == this.pageList[this.pageList.length - 1]) {
                return;
            }
            var activeTab = document.querySelector('.page-native');
            if (activeTab) {
                var left = activeTab.offsetLeft;
                var width = this.middle.clientWidth;
                if (left > this.middle.scrollLeft + width - 200) {
                    this.middle.scrollLeft = left - width + 200;
                } else if (left < this.middle.scrollLeft) {
                    this.middle.scrollLeft = left;
                }
            }
        },
        // 新增：显示滚动条并自动隐藏
        showScrollbar: function() {
            if (this.middle) {
                this.middle.style.overflowX = 'scroll';  // 强制显示滚动条
                clearTimeout(this.scrollbarTimeout);
                this.scrollbarTimeout = setTimeout(() => {
                    this.middle.style.overflowX = 'auto';  // 恢复 auto
                }, 2000);  // 2秒后隐藏（可调整）
            }
        }

    },
    created: function() {
        this.updateScreen();  // 替换原有 created 逻辑
    },
    mounted: function() {
        window.addEventListener('resize', this.updateScreen);  // 替换原有 window.onresize
        this.middle = document.querySelector('.towards-middle');  // 获取引用
    }
});
window.sp = sp;