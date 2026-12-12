<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统提示</title>
    <style>
        /* 基础重置 */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "微软雅黑", sans-serif;
        }
        /* 动态背景容器 - 提高透明度让粒子更明显 */
        #bg-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            pointer-events: none;
            opacity: 0.3; /* 从0.15提高到0.3，粒子更清晰 */
        }
        /* 页面主体布局 */
        body {
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        /* 错误图标样式 */
        .error-icon {
            font-size: 60px;
            color: #ff4d4f;
            margin-bottom: 20px;
        }
        /* 标题样式 */
        h1 {
            font-size: 24px;
            color: #303133;
            margin-bottom: 15px;
            text-shadow: 0 1px 2px rgba(255,255,255,0.8); /* 增强文字可读性 */
        }
        /* 描述文本样式 */
        .desc {
            line-height: 1.8;
            font-size: 14px;
            color: #606266;
            margin-bottom: 20px;
            text-shadow: 0 1px 2px rgba(255,255,255,0.8);
        }
        /* 域名信息样式 - 移除卡片，仅保留醒目文字 */
        .domain-info {
            font-size: 18px; /* 放大字号更醒目 */
            font-weight: bold;
            color: #e6a23c; /* 保留醒目橙黄色 */
            text-shadow: 0 1px 3px rgba(0,0,0,0.15); /* 文字阴影增强辨识度 */
            margin-bottom: 0;
            padding: 8px 0; /* 仅保留上下内边距，无左右和背景 */
            max-width: 100%;
            width: 100%;
        }
        /* 跳转提示样式 */
        .redirect-tip {
            font-size: 14px;
            color: #409eff;
            margin-top: 20px;
            text-shadow: 0 1px 2px rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>
    <!-- 动态背景Canvas -->
    <canvas id="bg-canvas"></canvas>
    
    <!-- 错误图标 -->
    <div class="error-icon">✕</div>
    
    <!-- 标题 -->
    <h1>系统暂不可用</h1>
    
    <!-- 描述文本 -->
    <div class="desc">
        当前域名的站点配置不完整，或系统正在维护。<br>请检查站点配置后重试。
    </div>
    
    <!-- 域名信息 -->
    <div class="domain-info" id="currentDomain">当前域名：加载中...</div>
    
    <!-- 跳转倒计时提示 -->
    <div class="redirect-tip" id="redirectTip"></div>

    <script>
        // 1. 自动获取当前域名 + 初始化功能
        window.onload = function() {
            const domainElement = document.getElementById('currentDomain');
            const currentDomain = window.location.hostname;
            domainElement.textContent = `当前域名：${currentDomain}`;
            
            // 初始化动态背景
            initBgAnimation();
            
            // 启动5秒跳转倒计时
            startRedirectCountdown();
        }

        // 2. 5秒自动跳转功能（带倒计时提示）
        function startRedirectCountdown() {
            let countdown = 5; // 倒计时5秒
            const tipElement = document.getElementById('redirectTip');
            
            // 更新倒计时显示
            function updateCountdown() {
                tipElement.textContent = `即将跳转到首页，剩余 ${countdown} 秒...`;
                
                // 倒计时结束则跳转
                if (countdown <= 0) {
                    window.location.href = '../index.php';
                } else {
                    countdown--;
                    setTimeout(updateCountdown, 1000); // 每秒更新一次
                }
            }
            
            // 启动倒计时
            updateCountdown();
        }

        // 3. 优化后的轻量粒子效果（更明显但不耗性能）
        function initBgAnimation() {
            const canvas = document.getElementById('bg-canvas');
            const ctx = canvas.getContext('2d');
            
            // 适配窗口大小
            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            // 优化粒子配置（更明显且低性能消耗）
            const particles = [];
            const particleCount = 40; // 从20增至40，效果更丰富
            const colors = ['#ff4d4f', '#409eff', '#e6a23c'];
            const particleMinSize = 2;
            const particleMaxSize = 6; // 尺寸从1-4px增至2-6px
            const speedRange = 0.3; // 速度从0.1增至0.3，移动更易感知

            // 创建粒子
            class Particle {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * (particleMaxSize - particleMinSize) + particleMinSize;
                    this.color = colors[Math.floor(Math.random() * colors.length)];
                    this.speedX = Math.random() * speedRange * 2 - speedRange;
                    this.speedY = Math.random() * speedRange * 2 - speedRange;
                    this.alpha = Math.random() * 0.5 + 0.5; // 粒子透明度0.5-1，更实
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    // 边界回弹+轻微随机偏移，避免轨迹单调
                    if (this.x < 0 || this.x > canvas.width) {
                        this.speedX *= -1;
                        this.x += this.speedX * 2; // 避免卡在边界
                    }
                    if (this.y < 0 || this.y > canvas.height) {
                        this.speedY *= -1;
                        this.y += this.speedY * 2;
                    }
                }
                draw() {
                    ctx.fillStyle = this.color;
                    ctx.globalAlpha = this.alpha; // 粒子透明度
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.globalAlpha = 1; // 重置透明度，不影响其他粒子
                }
            }

            // 初始化粒子
            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle());
            }

            // 动画循环
            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(particle => {
                    particle.update();
                    particle.draw();
                });
                requestAnimationFrame(animate);
            }
            animate();
        }
    </script>
</body>
</html>
