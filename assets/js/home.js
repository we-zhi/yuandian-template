
        // 基础变量
        let page = 1;
        const pageSize = 5;
        let hasMore = true;
        // 标题颜色数组
        const titleColors = [
            'color-1', 'color-2', 'color-3', 'color-4', 
            'color-5', 'color-6', 'color-7', 'color-8'
        ];
        
        // 页面加载完成后获取公告
        window.onload = function() {
            fetchNotices();
        };
        
        // 获取公告数据
        function fetchNotices() {
            // 显示加载状态
            document.getElementById('loading').style.display = 'block';
            document.getElementById('empty').style.display = 'none';
            document.getElementById('loadMoreBtn').style.display = 'none';
            
            // 请求公告数据
            axios.get('/apisub.php?act=showgonggao')
                .then(function(response) {
                    // 隐藏加载状态
                    document.getElementById('loading').style.display = 'none';
                    
                    if (response.data && response.data.code === 1 && response.data.data) {
                        const allNotices = response.data.data;
                        // 排序：置顶公告在前
                        allNotices.sort((a, b) => (b.zhiding ? 1 : 0) - (a.zhiding ? 1 : 0));
                        
                        // 分页处理
                        const endIndex = page * pageSize;
                        const currentNotices = allNotices.slice(0, endIndex);
                        hasMore = allNotices.length > endIndex;
                        
                        // 渲染公告
                        renderNotices(currentNotices);
                        
                        // 显示/隐藏加载更多按钮
                        document.getElementById('loadMoreBtn').style.display = hasMore ? 'block' : 'none';
                    } else {
                        // 无数据
                        document.getElementById('empty').style.display = 'block';
                    }
                })
                .catch(function(error) {
                    // 错误处理
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('empty').innerHTML = '加载失败，请刷新页面重试';
                    document.getElementById('empty').style.display = 'block';
                    console.error('获取公告失败:', error);
                });
        }
        
        // 渲染公告列表
        function renderNotices(notices) {
            const noticeList = document.getElementById('noticeList');
            noticeList.innerHTML = '';
            
            if (notices.length === 0) {
                document.getElementById('empty').style.display = 'block';
                return;
            }
            
            // 遍历渲染每个公告
            notices.forEach((notice, index) => {
                const noticeItem = document.createElement('div');
                noticeItem.className = 'notice-item' + (notice.zhiding ? ' sticky' : '');
                
                // 循环使用不同的标题颜色
                const colorIndex = index % titleColors.length;
                const colorClass = titleColors[colorIndex];
                
                // 处理内容加粗
                let content = notice.content;
                content = content.replace(/【(.*?)】/g, '<strong>【$1】</strong>');
                content = content.replace(/重要提示：/g, '<strong>重要提示：</strong>');
                
                // 构建公告HTML - 已删除左侧置顶标签
                noticeItem.innerHTML = `
                    <div class="notice-header ${colorClass}">
                        ${notice.title}
                    </div>
                    <div class="notice-content">${content}</div>
                    <div class="notice-meta">
                        <span>${notice.time}</span>
                        <span class="notice-type ${notice.shenfen === '全站通知' ? 'type-global' : 'type-superior'}">
                            ${notice.shenfen}
                        </span>
                    </div>
                `;
                
                noticeList.appendChild(noticeItem);
            });
        }
        
        // 加载更多
        function loadMore() {
            if (!hasMore) return;
            page++;
            fetchNotices();
        }
        
        // 打开搜索弹窗
        function openSearchDialog() {
            if (typeof layer === 'undefined') {
                alert('弹窗组件未加载，请刷新页面');
                return;
            }
            
            layer.open({
                type: 1,
                title: '搜索公告',
                area: ['500px', 'auto'],
                content: `
                    <div style="padding: 20px;">
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">输入关键词：</label>
                            <input type="text" id="searchKeyword" placeholder="请输入公告标题或内容关键词" 
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;"
                                   onkeypress="if(event.key==='Enter') { performSearch(); }">
                        </div>
                        <div style="text-align: right;">
                            <button onclick="performSearch()" 
                                    style="padding: 8px 20px; background: #1d7bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; margin-right: 10px;">
                                搜索
                            </button>
                            <button onclick="resetSearch()" 
                                    style="padding: 8px 20px; background: #fff; color: #666; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; font-size: 14px;">
                                显示全部
                            </button>
                        </div>
                    </div>
                `,
                btn: false,
                success: function(layero) {
                    // 聚焦到输入框
                    setTimeout(function() {
                        document.getElementById('searchKeyword').focus();
                    }, 100);
                }
            });
        }
        
        // 执行搜索
        window.performSearch = function() {
            const keyword = document.getElementById('searchKeyword').value.trim();
            
            if (!keyword) {
                if (typeof layer !== 'undefined') {
                    layer.msg('请输入搜索关键词', {icon: 0});
                } else {
                    alert('请输入搜索关键词');
                }
                return;
            }
            
            // 关闭弹窗
            layer.closeAll();
            
            // 显示加载状态
            document.getElementById('loading').style.display = 'block';
            document.getElementById('empty').style.display = 'none';
            document.getElementById('loadMoreBtn').style.display = 'none';
            
            // 执行搜索
            axios.get('/apisub.php?act=searchgonggao&keyword=' + encodeURIComponent(keyword))
                .then(function(response) {
                    document.getElementById('loading').style.display = 'none';
                    
                    if (response.data && response.data.code === 1 && response.data.data) {
                        const searchResults = response.data.data;
                        if (searchResults.length === 0) {
                            document.getElementById('empty').innerHTML = '未找到匹配的公告';
                            document.getElementById('empty').style.display = 'block';
                            document.getElementById('noticeList').innerHTML = '';
                        } else {
                            // 渲染搜索结果
                            renderNotices(searchResults);
                            document.getElementById('empty').style.display = 'none';
                        }
                        // 搜索结果不显示加载更多按钮
                        document.getElementById('loadMoreBtn').style.display = 'none';
                    } else {
                        document.getElementById('empty').innerHTML = '未找到匹配的公告';
                        document.getElementById('empty').style.display = 'block';
                        document.getElementById('noticeList').innerHTML = '';
                    }
                })
                .catch(function(error) {
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('empty').innerHTML = '搜索失败，请重试';
                    document.getElementById('empty').style.display = 'block';
                    console.error('搜索公告失败:', error);
                });
        };
        
        // 重置搜索，显示全部公告
        window.resetSearch = function() {
            // 关闭弹窗
            layer.closeAll();
            
            // 重置分页
            page = 1;
            hasMore = true;
            
            // 重新加载所有公告
            fetchNotices();
        };
    