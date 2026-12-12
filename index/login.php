<?php
include '../confing/iwkmon.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no" />
    <title><?php 
echo $conf['sitename'];
?></title>
    <meta name="keywords" content="<?php 
echo $conf['keywords'];
?>"/>
    <meta name="description" content="<?php 
echo $conf['description'];
?>"/>
    <link rel="stylesheet" href="../assets/css/element.css" media="all">
    <link rel="stylesheet" href="../assets/layer/theme/default/layer.css" media="all">
    <style id="theme-optimization-styles">
        :root { --tt: 280ms; --ttf: cubic-bezier(.4, 0, .2, 1); }
        html.theme-transition * { transition: none !important; }
        html.theme-transition .celestial-scene * { transition: none !important; }
        .theme-transition-element {
            transition: background-color var(--tt) var(--ttf), color var(--tt) var(--ttf),
                border-color var(--tt) var(--ttf), box-shadow var(--tt) var(--ttf);
            will-change: background-color, color, border-color, box-shadow;
        }
        html.theme-transition::after { display: none; }
    </style>
    <style>*{margin:0;padding:0;box-sizing:border-box}
body,html{overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
body{font-family:'Helvetica Neue',Arial,sans-serif;background:#fff;margin:0;padding:0;min-height:100vh}
:root{--login-left-bg:#dce6ff;--theme-transition-overlay:linear-gradient(135deg, rgba(240,245,255,0.94), rgba(220,230,255,0.88));--theme-transition-overlay-dark:linear-gradient(135deg, rgba(16,20,30,0.88), rgba(36,44,64,0.82))}
html.theme-transition::after{display:none}
.login-left{flex:1.25;display:flex;flex-direction:column;justify-content:flex-start;align-items:flex-start;padding:20px 24px 30px;color:#fff;position:relative;background-color:var(--login-left-bg,#dce6ff);overflow:hidden;transition:background-color .3s ease}
.login-left--simple{justify-content:center;align-items:center}
.login-left--simple{padding:0}
.login-left--simple{background:#fff}
.login-left--simple .login-left-illustration{width:min(520px,72%);max-width:72%;max-height:72vh;height:auto;display:block;position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);z-index:2;filter:none;transition:filter .25s ease,opacity .25s ease}
.login-left--simple .login-left-decor{position:absolute;inset:0;pointer-events:none;z-index:1}
.login-left--simple .login-left-decor .decor-tr{position:absolute;top:-190px;right:-190px;width:440px;height:440px;border-radius:50%;background:rgba(110,168,255,.22);border:none}
.login-left--simple .login-left-decor .decor-bl{position:absolute;bottom:96px;left:72px;width:92px;height:92px;border-radius:18px;background:rgba(255,255,255,.62);border:1px solid rgba(110,168,255,.14)}
.login-left--simple .login-left-decor .decor-br{position:absolute;bottom:110px;right:84px;width:46px;height:46px;background:rgba(110,168,255,.16);border:1px solid rgba(110,168,255,.16);border-radius:10px}
.login-left--simple .login-left-decor .decor-e1{position:absolute;top:150px;left:70px;width:52px;height:52px;border-radius:50%;background:rgba(110,168,255,.1);border:1px solid rgba(110,168,255,.12)}
.login-left--simple .login-left-decor .decor-e2{position:absolute;top:280px;right:46px;width:76px;height:76px;border-radius:50%;border:3px solid rgba(110,168,255,.14);background:0 0}
.login-left--simple .login-left-decor .decor-e3{position:absolute;top:240px;left:50%;transform:translateX(-50%);width:60px;height:60px;border-radius:18px;background:rgba(255,255,255,.6);border:1px solid rgba(110,168,255,.12)}
.login-left--simple .login-left-decor .decor-e4{position:absolute;bottom:300px;right:62px;width:68px;height:68px;border-radius:50%;background:rgba(110,168,255,.06);border:2px solid rgba(110,168,255,.1)}
.login-left--simple .login-left-decor .decor-e5{position:absolute;bottom:250px;left:120px;width:54px;height:54px;border-radius:14px;background:rgba(110,168,255,.08);border:1px solid rgba(110,168,255,.12)}
.login-left--simple .login-left-decor .decor-e6{position:absolute;top:440px;right:210px;width:66px;height:66px;border-radius:18px;background:rgba(255,255,255,.52);border:1px solid rgba(110,168,255,.12)}
.login-left--simple .login-left-copy{position:absolute;left:0;right:0;bottom:28px;padding:0 24px;text-align:center;z-index:2}
.login-left--simple .login-left-copy-title{margin:0;font-size:18px;font-weight:700;line-height:1.55;color:#2c3a61;letter-spacing:.4px}
.login-left--simple .login-left-copy-subtitle{margin:10px 0 0;font-size:13px;font-weight:500;line-height:1.6;color:#4f5d7a}
[data-theme=dark] .login-left--simple{background:#0f1a2c}
[data-theme=dark] .login-left--simple .login-left-decor .decor-tr{background:rgba(132,169,255,.14)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-bl{background:rgba(16,20,30,.42);border-color:rgba(132,169,255,.1)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-br{background:rgba(132,169,255,.1);border-color:rgba(132,169,255,.1)}
[data-theme=dark] .login-left--simple .login-left-illustration{filter:invert(1) hue-rotate(180deg) brightness(1.05) contrast(1.05);opacity:.95}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e1{background:rgba(132,169,255,.06);border-color:rgba(132,169,255,.08)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e2{border-color:rgba(132,169,255,.1)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e3{background:rgba(16,20,30,.24);border-color:rgba(132,169,255,.08)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e4{background:rgba(132,169,255,.04);border-color:rgba(132,169,255,.06)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e5{background:rgba(132,169,255,.06);border-color:rgba(132,169,255,.08)}
[data-theme=dark] .login-left--simple .login-left-decor .decor-e6{background:rgba(16,20,30,.24);border-color:rgba(132,169,255,.08)}
[data-theme=dark] .login-left--simple .login-left-copy-title{color:#e8edff}
[data-theme=dark] .login-left--simple .login-left-copy-subtitle{color:#b8c3ff}
.login-topbar{position:absolute;top:0;left:0;right:0;height:64px;display:flex;align-items:center;justify-content:space-between;padding:0 22px;z-index:30;pointer-events:none}
.login-topbar .topbar-brand{display:flex;align-items:center;gap:10px;font-size:16px;font-weight:700;letter-spacing:.2px;color:#2c3a61;user-select:none}
.login-topbar .topbar-logo{width:26px;height:26px;display:block;object-fit:contain}
.login-topbar .topbar-tools{display:flex;align-items:center;gap:10px;pointer-events:auto}
[data-theme=dark] .login-topbar .topbar-brand{color:#e8edff}
[data-theme=dark] .login-left{--login-left-bg:#1f2533}
.login-container{width:100%;min-height:100vh;display:flex;background:#f3f6ff;will-change:transform;transform:translateZ(0);position:relative}
.login-left{flex:1.55;display:flex;flex-direction:column;justify-content:flex-start;align-items:flex-start;padding:20px 24px 30px;color:#fff;position:relative;background-color:var(--login-left-bg,#dce6ff);overflow:hidden;transition:background-color .3s ease}
.login-left::before{content:'';position:absolute;top:0;left:0;right:0;bottom:0;background:0 0;z-index:1}
.login-left::after{content:'';position:absolute;top:0;left:0;right:0;bottom:0;z-index:1;opacity:0;background:0 0;animation:none}
.celestial-scene{position:absolute;inset:0;overflow:hidden;z-index:0;background:linear-gradient(150deg,#dceeff 0,#f2f6ff 40%,#ffece0 100%);transition:background 1s ease,filter 1s ease;pointer-events:none}
[data-theme=dark] .celestial-scene{background:linear-gradient(155deg,#050911 0,#0f1a2c 55%,#1d314d 100%)}
.celestial-scene::after{content:"";position:absolute;inset:0;background:radial-gradient(circle at 20% 25%,rgba(255,255,255,.45),rgba(255,255,255,0) 55%),radial-gradient(circle at 80% 10%,rgba(255,255,255,.12),rgba(255,255,255,0) 45%);opacity:.8;mix-blend-mode:screen}
[data-theme=dark] .celestial-scene::after{background:radial-gradient(circle at 18% 25%,rgba(96,140,255,.35),rgba(96,140,255,0) 55%),radial-gradient(circle at 78% 8%,rgba(255,255,255,.1),rgba(255,255,255,0) 45%)}
.scene-haze{position:absolute;border-radius:50%;filter:blur(30px);opacity:.55;mix-blend-mode:screen;animation:hazeDrift 24s ease-in-out infinite alternate}
.scene-haze.layer-primary{width:420px;height:420px;top:-60px;left:-80px;background:radial-gradient(circle,#ffe0c8,#ffbfa2,#ff9e92)}
.scene-haze.layer-secondary{width:360px;height:360px;bottom:-40px;right:-60px;background:radial-gradient(circle,#dce7ff,#b7c9ff,#9ab3ff);animation-duration:28s}
[data-theme=dark] .scene-haze.layer-primary{background:radial-gradient(circle,#ffb89f,#ff8a87,#ff6f96)}
[data-theme=dark] .scene-haze.layer-secondary{background:radial-gradient(circle,#8aa8ff,#5f7cff,#3853bb)}
.scene-ring{position:absolute;border-radius:999px;border:1px solid rgba(255,255,255,.45);mix-blend-mode:screen;opacity:.6;animation:ringDrift 20s linear infinite}
.scene-ring.ring-primary{width:520px;height:520px;top:-120px;left:-60px}
.scene-ring.ring-secondary{width:360px;height:360px;bottom:-40px;right:-20px;animation-duration:26s}
[data-theme=dark] .scene-ring{border-color:rgba(165,188,255,.4)}
.scene-orb{position:absolute;border-radius:50%;box-shadow:0 20px 50px rgba(0,0,0,.08);animation:orbPulse 14s ease-in-out infinite}
.scene-orb.orb-primary{width:180px;height:180px;top:18%;left:12%;background:radial-gradient(circle at 30% 30%,#fff6de,#ffd695,#ffb673)}
.scene-orb.orb-secondary{width:130px;height:130px;top:6%;right:10%;background:radial-gradient(circle at 30% 30%,#fff,#dde7ff,#b8cbff);animation-duration:12s}
.scene-orb.orb-tertiary{width:110px;height:110px;bottom:22%;left:32%;background:radial-gradient(circle at 40% 30%,#fff3f6,#ffc5d6,#ffa4c0);animation-duration:16s}
[data-theme=dark] .scene-orb{box-shadow:0 25px 55px rgba(0,0,0,.3)}
[data-theme=dark] .scene-orb.orb-primary{background:radial-gradient(circle at 30% 30%,#ffd6b8,#ff9b74,#ff7c6f)}
[data-theme=dark] .scene-orb.orb-secondary{background:radial-gradient(circle at 30% 30%,#eef2ff,#aabfff,#7a93ff)}
[data-theme=dark] .scene-orb.orb-tertiary{background:radial-gradient(circle at 40% 30%,#ffd9f0,#ff9ed6,#ff71b7)}
.scene-sparkles{position:absolute;inset:0;pointer-events:none}
.scene-sparkles .spark{position:absolute;width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.9);box-shadow:0 0 12px rgba(255,255,255,.7);animation:sparkleBlink 5s ease-in-out infinite}
.spark-1{top:18%;right:18%}
.spark-2{top:32%;left:20%;animation-delay:1s}
.spark-3{top:8%;right:45%;animation-delay:1.6s}
.spark-4{top:52%;left:8%;animation-delay:2.2s}
.spark-5{top:40%;right:28%;animation-delay:2.8s}
.spark-6{top:65%;left:30%;animation-delay:3.4s}
[data-theme=dark] .scene-sparkles .spark{background:rgba(179,203,255,.95);box-shadow:0 0 16px rgba(179,203,255,.85)}
.scene-particles{position:absolute;inset:0;pointer-events:none}
.scene-particles .particle{position:absolute;width:2px;height:30px;border-radius:999px;background:linear-gradient(rgba(255,255,255,.65),rgba(255,255,255,0));animation:particleFloat 11s ease-in-out infinite;opacity:.7}
.particle-1{top:12%;left:55%}
.particle-2{top:30%;left:72%;animation-delay:-2s}
.particle-3{top:48%;left:40%;animation-delay:-4s}
.particle-4{top:60%;left:20%;animation-delay:-6s}
.particle-5{top:26%;left:8%;animation-delay:-8s}
[data-theme=dark] .scene-particles .particle{background:linear-gradient(rgba(150,182,255,.8),rgba(150,182,255,0))}
.celestial-scene.scene-switch{animation:sceneBloom 1s ease}
@keyframes hazeDrift{0%{transform:translate3d(0,0,0) scale(1)}
100%{transform:translate3d(20px,-18px,0) scale(1.06)}
}
@keyframes orbPulse{0%{transform:translate3d(0,0,0) scale(1)}
50%{transform:translate3d(10px,-8px,0) scale(1.04)}
100%{transform:translate3d(0,0,0) scale(1)}
}
@keyframes sparkleBlink{0%,100%{opacity:.25;transform:scale(.8)}
50%{opacity:1;transform:scale(1)}
}
@keyframes particleFloat{0%{transform:translate3d(0,0,0);opacity:.2}
40%{opacity:.9}
50%{transform:translate3d(-6px,-20px,0)}
100%{transform:translate3d(0,0,0);opacity:.2}
}
@keyframes sceneBloom{0%{filter:brightness(1)}
50%{filter:brightness(1.05)}
100%{filter:brightness(1)}
}
.login-left-content{position:relative;z-index:2;text-align:left;display:flex;flex-direction:column;align-items:flex-start;gap:16px;height:100%;width:100%}
.login-left h1{font-size:1.9rem;font-weight:500;margin:0;color:#1c1c1c;transition:color .3s ease}
.site-brand{display:flex;align-items:center;gap:10px;position:relative;z-index:3}
.site-brand-text{display:flex;flex-direction:column;gap:6px}
.site-badge{display:inline-flex;align-items:center;padding:4px 12px;font-size:.8rem;background:rgba(255,255,255,.85);color:#42558e;border-radius:3px;font-weight:600;box-shadow:0 6px 18px rgba(0,0,0,.08);width:fit-content}
.login-left-subtitle{font-size:1rem;color:#2f3d66;line-height:1.7;max-width:420px;opacity:.95}
.login-highlights{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;width:100%;margin-top:10px}
.highlight-card{background:rgba(255,255,255,.7);border-radius:3px;padding:16px 18px;box-shadow:0 18px 32px rgba(49,79,124,.1);border:1px solid rgba(255,255,255,.4);backdrop-filter:blur(8px);position:relative;overflow:hidden;min-height:120px}
.highlight-card::after{content:"";position:absolute;inset:0;border-radius:inherit;background:radial-gradient(circle at 30% 20%,rgba(255,255,255,.28),transparent 60%);opacity:.65;pointer-events:none}
.highlight-card h3{margin:0 0 8px;font-size:1rem;color:#2c3a61;font-weight:600}
.highlight-card p{margin:0;font-size:.88rem;color:#4f5d7a;line-height:1.55}
.metric-list{width:100%;display:flex;flex-wrap:wrap;gap:18px;margin-top:6px}
.metric-item{flex:1 1 150px;background:rgba(255,255,255,.22);border:1px dashed rgba(255,255,255,.5);border-radius:3px;padding:14px 18px;color:#21315a;backdrop-filter:blur(6px);min-width:140px}
.metric-value{font-size:1.55rem;font-weight:700;color:#2340c5;display:block;margin-bottom:4px}
.metric-label{font-size:.85rem;color:#4a5b7a}
.login-left-footer{margin-top:auto;width:100%;font-size:.95rem;color:#1c1c1c;position:relative;z-index:3;transition:color .3s ease;background:rgba(255,255,255,.82);border-radius:3px;padding:18px;box-shadow:0 16px 35px rgba(24,60,130,.12);border:1px solid rgba(255,255,255,.65);text-align:center}
.login-right{flex:.85;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:32px 28px;background:#fff;position:relative}
.theme-toggle-container{position:absolute;top:20px;right:22px;z-index:10;display:block}
.theme-icon-btn{width:auto;height:auto;border-radius:0;border:none;background:0 0;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;color:#2c3a61;transition:color .2s ease,transform .2s ease;box-shadow:none;padding:0;line-height:0}
.theme-icon-btn:hover{background:0 0;border-color:transparent;box-shadow:none;transform:none}
.theme-icon-btn:active{transform:none;box-shadow:none}
.theme-icon{display:inline-flex;align-items:center;justify-content:center;line-height:1}
.theme-icon--moon{display:none}
[data-theme=dark] .theme-icon-btn{background:0 0;border-color:transparent;color:#e8edff;box-shadow:none}
[data-theme=dark] .theme-icon-btn:hover{background:0 0;border-color:transparent;box-shadow:none}
[data-theme=dark] .theme-icon--sun{display:none}
[data-theme=dark] .theme-icon--moon{display:inline-flex}
@media (max-width:768px){.login-topbar{padding:0 20px}
.theme-toggle-container{display:block;right:20px}
.login-left--simple .login-left-illustration{display:none}
}
.switch{font-size:17px;position:relative;display:inline-block;width:4em;height:2.2em;border-radius:3px;box-shadow:0 0 10px rgba(0,0,0,.1)}
.switch input{opacity:0;width:0;height:0}
.slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background-color:#2a2a2a;transition:.4s;border-radius:3px;overflow:hidden}
.slider:before{position:absolute;content:"";height:1.2em;width:1.2em;border-radius:3px;left:.5em;bottom:.5em;transition:.4s;transition-timing-function:cubic-bezier(0.81,-0.04,0.38,1.5);box-shadow:inset 8px -4px 0 0 #fff}
.switch input:checked+.slider{background-color:#00a6ff}
.switch input:checked+.slider:before{transform:translateX(1.8em);box-shadow:inset 15px -4px 0 15px #ffcf48}
.star{background-color:#fff;border-radius:50%;position:absolute;width:5px;transition:all .4s;height:5px}
.star_1{left:2.5em;top:.5em}
.star_2{left:2.2em;top:1.2em}
.star_3{left:3em;top:.9em}
.switch input:checked~.slider .star{opacity:0}
.cloud{width:3.5em;position:absolute;bottom:-1.4em;left:-1.1em;opacity:0;transition:all .4s}
.switch input:checked~.slider .cloud{opacity:1}
[data-theme=dark]{--el-bg-color:#1a1a1a;--el-text-color-primary:#e6e6e6;--el-border-color:#404040;--login-left-bg:#1f2533}
[data-theme=dark] .login-left h1{color:#f4f6ff}
[data-theme=dark] .login-left-footer{color:#e0e5f5}
[data-theme=dark] .decorative-shape{background:rgba(255,255,255,.12);box-shadow:0 18px 40px rgba(0,0,0,.35),inset 0 0 0 1px rgba(255,255,255,.08)}
[data-theme=dark] .shape-1{background:linear-gradient(135deg,rgba(90,120,200,.35),rgba(30,40,70,.3))}
[data-theme=dark] .shape-2{background:linear-gradient(-30deg,rgba(100,130,205,.3),rgba(35,45,75,.3))}
[data-theme=dark] .shape-3{background:linear-gradient(60deg,rgba(110,140,210,.32),rgba(35,45,75,.3))}
[data-theme=dark] .shape-4{background:linear-gradient(-15deg,rgba(90,120,195,.28),rgba(30,40,70,.28))}
[data-theme=dark] .shape-5{background:linear-gradient(15deg,rgba(95,125,200,.3),rgba(32,42,72,.28))}
[data-theme=dark] .decorative-dot{background:rgba(255,255,255,.85);box-shadow:0 0 10px rgba(80,120,200,.5)}
[data-theme=dark] .site-icon{filter:drop-shadow(0 4px 12px rgba(0,0,0,.45))}
[data-theme=dark] .site-badge{background:rgba(33,39,66,.9);color:#e3e8ff;border:1px solid rgba(255,255,255,.08)}
[data-theme=dark] .login-left-subtitle{color:#d5dcff;opacity:.95}
[data-theme=dark] .highlight-card{background:rgba(23,32,59,.88);border:1px solid rgba(255,255,255,.06);box-shadow:0 25px 45px rgba(0,0,0,.55)}
[data-theme=dark] .highlight-card::after{background:radial-gradient(circle at 30% 20%,rgba(255,255,255,.12),transparent 65%)}
[data-theme=dark] .highlight-card h3{color:#eff3ff}
[data-theme=dark] .highlight-card p{color:#c8d2ff}
[data-theme=dark] .metric-item{background:rgba(30,38,70,.7);border-color:rgba(255,255,255,.08);color:#dbe2ff}
[data-theme=dark] .metric-value{color:#84a9ff}
[data-theme=dark] .metric-label{color:#b8c3ff}
[data-theme=dark] .login-left-footer{background:rgba(22,28,48,.92);color:#e8edff;border-color:rgba(255,255,255,.08);box-shadow:0 18px 40px rgba(0,0,0,.55)}
[data-theme=dark] .login-right{background:linear-gradient(135deg,#1a1a1a 0,#2a2a2a 50%,#1a1a1a 100%);color:#e6e6e6}
[data-theme=dark] .login-header h2{color:#e6e6e6}
[data-theme=dark] .login-header p{color:#a0a0a0}
[data-theme=dark] .el-input__inner{background-color:#2a2a2a;border-color:#404040;color:#e6e6e6}
[data-theme=dark] .el-input__inner:focus{border-color:#409eff}
[data-theme=dark] .el-button--default{background-color:#2a2a2a;border-color:#404040;color:#e6e6e6}
[data-theme=dark] .el-button--default:hover{background-color:#333;border-color:#666}
[data-theme=dark] .el-button--primary{background-color:#409eff;border-color:#409eff}
[data-theme=dark] .el-button--primary:hover{background-color:#66b1ff;border-color:#66b1ff}
.login-right-content{width:100%;display:flex;flex-direction:column;align-items:center;justify-content:flex-start}
.login-card{width:100%;max-width:560px;background:0 0;border-radius:0;border:none;box-shadow:none;padding:0}
.login-form-container{max-width:520px;margin:0 auto;width:100%;padding:16px 10px 14px 10px}
.login-right::after{content:'';position:absolute;top:0;left:-200px;right:0;bottom:0;background:linear-gradient(90deg,rgba(255,255,255,.18) 0,rgba(255,255,255,.28) 30%,rgba(255,255,255,.35) 60%,rgba(255,255,255,.4) 80%,rgba(255,255,255,.45) 100%);z-index:-2}
.login-right::before{content:'';position:absolute;top:0;left:-400px;right:0;bottom:0;background:linear-gradient(90deg,rgba(255,255,255,0) 0,rgba(255,255,255,.05) 10%,rgba(255,255,255,.12) 20%,rgba(255,255,255,.18) 30%,rgba(255,255,255,.22) 40%,rgba(255,255,255,.26) 50%,rgba(255,255,255,.3) 60%,rgba(255,255,255,.32) 70%,rgba(255,255,255,.34) 80%,rgba(255,255,255,.35) 90%,#fdfdff 100%);z-index:-1}
.login-header{text-align:left;margin-bottom:22px}
.login-header h2{font-size:2rem;font-weight:300;color:#333;margin-bottom:10px}
.login-header p{color:#666;font-size:.9rem}
.login-mode-toggle{display:flex;margin-bottom:18px;background:rgba(230,240,255,.65);border-radius:3px;padding:4px;border:1px solid rgba(255,255,255,.6);backdrop-filter:blur(6px)}
.toggle-btn{flex:1;padding:12px 20px;border:none;background:0 0;color:#7d9edf;font-size:14px;cursor:pointer;transition:all .3s ease;border-radius:3px}
[data-theme=dark] .login-mode-toggle{background:rgba(32,40,60,.82);border:1px solid rgba(255,255,255,.05);box-shadow:0 6px 20px rgba(0,0,0,.45)}
.toggle-btn.active{background:#6ea8ff;color:#fff;box-shadow:0 2px 8px rgba(110,168,255,.3)}
[data-theme=dark] .toggle-btn{color:#b3c3ff}
[data-theme=dark] .toggle-btn.active{background:#4c7cd8;color:#fff;box-shadow:0 2px 12px rgba(76,124,216,.4)}
.form-section{margin-bottom:20px}
.el-input{margin-bottom:18px}
.account-input-row{display:flex;align-items:center;margin-bottom:14px}
.account-input-row .el-input{margin-bottom:0;flex:1}
.account-input-row .el-input .el-input__suffix,.account-input-row .el-input .el-input__suffix-inner{display:flex;align-items:center;gap:8px}
.qq-avatar-inline{width:38px;height:38px;border-radius:3px;background:linear-gradient(135deg,rgba(255,255,255,.95),rgba(236,242,255,.9));border:1px solid #d0dfff;display:inline-flex;align-items:center;justify-content:center;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,.08);transition:all .3s ease;pointer-events:none}
.qq-avatar-inline img{width:100%;height:100%;object-fit:cover;display:block;border-radius:3px}
.qq-avatar-inline.has-avatar{box-shadow:0 8px 20px rgba(110,168,255,.25);border-color:#6ea8ff}
[data-theme=dark] .qq-avatar-inline{background:rgba(32,40,60,.9);border:1px solid rgba(255,255,255,.08);box-shadow:0 8px 22px rgba(0,0,0,.4)}
[data-theme=dark] .qq-avatar-inline.has-avatar{border-color:#4c7cd8;box-shadow:0 10px 26px rgba(76,124,216,.35)}
.el-input__inner{height:48px;border-radius:3px;border:1px solid #d0dfff;font-size:14px;background-color:#f8fbff}
.el-input__inner:focus{border-color:#6ea8ff;box-shadow:0 0 0 2px rgba(110,168,255,.2)}
.verify-code-group{display:flex;gap:10px;margin-bottom:20px}
.verify-code-group .el-input{flex:1;margin-bottom:0}
.verify-btn{background:#5d9cff;color:#fff;border:none;border-radius:3px;padding:0 20px;font-size:14px;cursor:pointer;transition:all .3s ease;white-space:nowrap}
.verify-btn:hover{background:#4c8eff}
.verify-btn:disabled{background:#c0c4cc;cursor:not-allowed}
.login-btn{width:100%;height:48px;background:#5d9cff;color:#fff;border:none;border-radius:3px;font-size:16px;font-weight:500;cursor:pointer;transition:all .3s ease;margin-bottom:20px;will-change:background-color,transform,box-shadow}
.login-btn:hover{background:#4c8eff;transform:translateY(-1px);box-shadow:0 4px 12px rgba(93,156,255,.4)}
.login-btn:disabled{background:#c0c4cc;cursor:not-allowed;transform:none;box-shadow:none}
.slider-verify{margin:14px 0 18px}
.slider-verify__track{position:relative;height:44px;border-radius:3px;border:1px solid rgba(208,223,255,.9);background:rgba(248,251,255,.9);overflow:hidden;display:flex;align-items:center;justify-content:center}
.slider-verify__fill{position:absolute;left:0;top:0;bottom:0;width:0;background:linear-gradient(90deg,#6ea8ff,#5d9cff);transition:width .25s ease}
.slider-verify__text{position:relative;z-index:1;font-size:13px;color:#52607a;font-weight:600;user-select:none;pointer-events:none;letter-spacing:.2px}
.slider-verify__handle{position:absolute;left:0;top:0;height:44px;width:44px;background:#fff;border-radius:3px;display:flex;align-items:center;justify-content:center;z-index:2;cursor:grab;box-shadow:0 10px 22px rgba(15,23,42,.12);transition:transform .25s ease;touch-action:none;user-select:none}
.slider-verify__handle svg{display:block}
.slider-verify.dragging .slider-verify__handle{transition:none;cursor:grabbing}
.slider-verify.dragging .slider-verify__fill{transition:none}
.slider-verify.verified .slider-verify__handle{cursor:default}
.slider-verify.verified .slider-verify__text{color:#fff}
.slider-verify.verified .slider-verify__track{border-color:rgba(110,168,255,.95)}
.register-btn{width:100%;height:48px;background:#67c23a;color:#fff;border:none;border-radius:3px;font-size:16px;font-weight:500;cursor:pointer;transition:all .3s ease;margin-bottom:20px}
.register-btn:hover{background:#5daf34;transform:translateY(-1px);box-shadow:0 4px 12px rgba(103,194,58,.3)}
.reset-btn{width:100%;height:48px;background:#e6a23c;color:#fff;border:none;border-radius:3px;font-size:16px;font-weight:500;cursor:pointer;transition:all .3s ease;margin-bottom:20px}
.reset-btn:hover{background:#d4941e;transform:translateY(-1px);box-shadow:0 4px 12px rgba(230,162,60,.3)}
.toast-container{position:fixed;top:20px;right:20px;display:flex;flex-direction:column;gap:12px;z-index:10000;pointer-events:none}
.toast-card{min-width:260px;max-width:340px;background:rgba(255,255,255,.95);border-radius:3px;box-shadow:0 18px 40px rgba(15,23,42,.15);padding:14px 18px;display:flex;align-items:flex-start;gap:12px;border:1px solid rgba(226,232,240,.8);animation:toastEnter .3s ease forwards;pointer-events:auto;position:relative;overflow:hidden}
.toast-card.toast-success{border-color:#c6f6d5;background:rgba(237,247,238,.95)}
.toast-card.toast-error{border-color:#feb2b2;background:rgba(254,235,235,.95)}
.toast-card.toast-info{border-color:#bee3f8;background:rgba(235,248,255,.95)}
.toast-card .toast-icon{font-size:18px;font-weight:600;color:#2d3748;line-height:1}
.toast-card.toast-success .toast-icon{color:#2f855a}
.toast-card.toast-error .toast-icon{color:#c53030}
.toast-card.toast-info .toast-icon{color:#2b6cb0}
.toast-card .toast-content{flex:1;color:#2d3748;font-size:14px;line-height:1.5}
.toast-card .toast-message{margin:0}
.toast-card .toast-close{background:0 0;border:none;color:#718096;font-size:16px;cursor:pointer;padding:0;margin:0}
.toast-card .toast-close:hover{color:#1a202c}
.toast-card.toast-no-icon{padding-left:18px}
.toast-card.toast-no-icon .toast-icon{display:none}
.toast-card.toast-leave{opacity:0;transform:translateX(20px);transition:opacity .25s ease,transform .25s ease}
@keyframes toastEnter{from{opacity:0;transform:translateX(20px)}
to{opacity:1;transform:translateX(0)}
}
.link-group{display:flex;justify-content:flex-start;align-items:center;gap:12px;margin:12px 0;padding:0 2px}
.login-link-group{margin:16px 0 12px}
.link-gap-target{margin-bottom:0!important}
.link-group a{color:#4c8eff;text-decoration:none;font-size:14px;transition:all .3s ease;position:relative;padding:6px 10px;border-radius:3px;font-weight:500}
.link-group--split{justify-content:space-between;gap:0}
.link-group a.link-highlight{color:#3a7ae6;background:rgba(76,142,255,.1)}
.link-group a:hover{color:#3a7ae6;background:rgba(76,142,255,.1)}
.link-group a:active{transform:scale(.98)}
.disclaimer{display:block;margin-top:15px;color:#999;font-size:12px}
.agreement-notice{text-align:left;margin-top:15px;color:#666;font-size:13px;line-height:1.6;display:flex;align-items:center;justify-content:flex-start;gap:6px}
.agreement-notice input[type=checkbox]{width:16px;height:16px;cursor:pointer;margin:0;flex-shrink:0}
.agreement-notice label{cursor:pointer;margin:0;display:flex;align-items:center}
.agreement-notice a{color:#409eff;text-decoration:none}
.agreement-notice a:hover{color:#337ecc;text-decoration:underline}
.loading-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:#fff;display:flex;align-items:center;justify-content:center;z-index:9999;opacity:0;visibility:hidden;transition:opacity .25s ease,visibility .25s ease}
.loading-overlay.active{opacity:1;visibility:visible}
.spinner{width:40px;height:40px;border:4px solid #f3f3f3;border-top:4px solid #409eff;border-radius:50%;animation:spin 1s linear infinite}
@keyframes spin{0%{transform:rotate(0)}
100%{transform:rotate(360deg)}
}
[data-theme=dark] .loading-overlay{background:#0f1a2c}
[data-theme=dark] .spinner{border-color:rgba(255,255,255,.16);border-top-color:#7aa7ff}
.notice-board{opacity:0;transform:translateY(-20px);transition:all .6s ease;will-change:opacity,transform}
.notice-board.loaded{opacity:1;transform:translateY(0)}
.device-info{opacity:0;transform:translateY(20px);transition:all .6s ease;will-change:opacity,transform}
.device-info.loaded{opacity:1;transform:translateY(0)}
[data-theme=dark] .notice-board{background:rgba(18,24,42,.92);box-shadow:0 6px 24px rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.08);backdrop-filter:blur(14px)}
.notice-board{background:rgba(255,255,255,.8);backdrop-filter:blur(10px);border-radius:3px;padding:12px 15px;box-shadow:0 4px 18px rgba(0,0,0,.08);margin:0 auto 30px auto;width:100%;max-width:400px;height:45px;overflow:hidden;position:relative;border:1px solid rgba(255,255,255,.65)}
.notice-scroll{color:#111;font-size:14px;font-weight:700;line-height:1.5;white-space:nowrap;animation:scrollText 20s linear infinite;display:inline-block;padding-left:100%;will-change:transform}
.notice-scroll *{color:inherit!important}
[data-theme=dark] .notice-scroll{color:#fff}
[data-theme=dark] .notice-scroll *{color:inherit!important}
@keyframes scrollText{0%{transform:translateX(0)}
100%{transform:translateX(-100%)}
}
.device-info{position:fixed;bottom:20px;right:20px;background:rgba(0,0,0,.7);color:#fff;padding:8px 12px;border-radius:3px;font-size:12px;z-index:1000}
@media (max-width:768px){.login-container{flex-direction:column;min-height:100vh}
.login-left{display:none}
.login-right{padding:120px 20px 40px 20px;flex:1;width:100%;justify-content:flex-start;align-items:center}
.login-right::before{left:0;background:linear-gradient(90deg,rgba(255,255,255,0) 0,rgba(255,255,255,.1) 10%,rgba(255,255,255,.2) 20%,rgba(255,255,255,.3) 30%,rgba(255,255,255,.4) 40%,rgba(255,255,255,.5) 50%,rgba(255,255,255,.6) 60%,rgba(255,255,255,.7) 70%,rgba(255,255,255,.8) 80%,rgba(255,255,255,.9) 90%,#fff 100%)}
.login-right::after{left:0;background:linear-gradient(90deg,rgba(255,255,255,.3) 0,rgba(255,255,255,.4) 30%,rgba(255,255,255,.5) 60%,rgba(255,255,255,.6) 80%,rgba(255,255,255,.7) 100%)}
.login-header h2{font-size:1.5rem}
.notice-board{margin:0 auto 20px auto;padding:8px 10px;height:35px;max-width:100%}
.device-info{bottom:10px;right:10px;padding:6px 10px;font-size:11px}
}
.bg-placeholder,.container{display:none}
</style>
<link rel="stylesheet" href="../assets/css/modern-theme.css">
<link rel="stylesheet" href="../assets/css/modern-login.css">
</head>
<body class="mg-login">

    <div class="loading-overlay active" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    <div class="toast-container" id="toastContainer"></div>

    <div class="device-info" id="deviceInfo">正在检测设备...</div>

    <div class="login-container" ref="container">
        <div class="login-topbar">
            <div class="topbar-brand">
                <img class="topbar-logo" src="<?php echo !empty($conf['logo']) ? $conf['logo'] : '../favicon.ico'; ?>" alt="Logo" />
                <span><?php echo $conf['sitename']; ?></span>
            </div>
            <div class="topbar-tools">
                <button type="button" id="themeToggle" class="theme-icon-btn" aria-label="切换主题" title="切换主题">
                    <span class="theme-icon theme-icon--sun" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M12 20v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M4.93 4.93l1.41 1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M17.66 17.66l1.41 1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M2 12h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M20 12h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M4.93 19.07l1.41-1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M17.66 6.34l1.41-1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="theme-icon theme-icon--moon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
            </div>
        </div>
        <div class="login-left login-left--simple">
            <div class="login-left-copy">
                <p class="login-left-copy-title">把复杂的管理，<br>做得简单。</p>
                <p class="login-left-copy-subtitle">订单、课程、用户与账户，集中在一个工作台。</p>
            </div>
            <p class="login-left-meta">源点模板 · v1.3.5</p>
        </div>
        <div class="login-right">
            <div class="login-right-content">
            <div class="login-card">
                <div class="login-form-container">
                <form v-show="currentForm === 'login'" class="form-section" @submit.prevent>
                    <div class="login-header">
                        <h2>登录</h2>
                        <p>使用账号或邮箱验证码登录。</p>
                    </div>
                    <div class="login-mode-toggle">
                        <button type="button" class="toggle-btn" :class="{ active: loginMode === 'password' }" @click="switchLoginMode('password')">
                            账号密码
                        </button>
                        <button type="button" class="toggle-btn" :class="{ active: loginMode === 'email' }" @click="switchLoginMode('email')">
                            邮箱验证码
                        </button>
                    </div>
                    <div v-show="loginMode === 'password'">
                            <div class="account-input-row">
                                <el-input
                                    v-model="dl.user"
                                    placeholder="请输入帐号"
                                    size="large"
                                    clearable
                                    ref="usernameInput"
                                    @keyup.enter.native="login">
                                    <template slot="suffix">
                                        <div class="qq-avatar-inline" :class="{ 'has-avatar': hasQQAvatar }" title="QQ头像预览">
                                            <img :src="qqAvatarUrl" alt="QQ头像预览">
                                        </div>
                                    </template>
                                </el-input>
                            </div>
                        <el-input
                            v-model="dl.pass"
                            type="password"
                            placeholder="请输入密码"
                            size="large"
                            show-password
                            clearable
                            ref="passwordInput"
                            class="link-gap-target"
                            @keyup.enter.native="login">
                        </el-input>
                        <div class="slider-verify" :class="{ verified: passwordSliderVerified, dragging: passwordSliderDragging }">
                            <div class="slider-verify__track" ref="passwordSliderTrack">
                                <div class="slider-verify__fill" :style="{ width: passwordSliderValue + '%' }"></div>
                                <span class="slider-verify__text">{{ passwordSliderVerified ? '验证通过' : '请按住滑块拖动完成验证' }}</span>
                                <div
                                    class="slider-verify__handle"
                                    :style="{ transform: 'translateX(' + passwordSliderOffset + 'px)' }"
                                    @mousedown="startPasswordSliderDrag"
                                    @touchstart="startPasswordSliderDrag"
                                    role="button"
                                    aria-label="滑块验证">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M9 18l6-6-6-6" stroke="#2c3a61" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="link-group link-group--split">
                            <a href="#" class="link-highlight" @click="showSignUp($event)">注册账号</a>
                            <a href="#" class="link-highlight" @click="showReset($event)">忘记密码</a>
                        </div>
                        <button type="button" class="login-btn" @click="login" :disabled="!passwordSliderVerified">登录</button>
                        <div class="agreement-notice">
                            <input type="checkbox" v-model="agreedToTerms" id="agreementLogin">
                            <label for="agreementLogin">登录即表示同意<a href="mzsm">《免责说明使用条款》</a></label>
                        </div>
                    </div>
                    <div v-show="loginMode === 'email'">
                        <el-input
                            v-model="dl.email"
                            placeholder="请输入邮箱"
                            size="large"
                            clearable
                            @keyup.enter.native="loginWithEmail">
                        </el-input>
                        <div class="verify-code-group link-gap-target">
                            <el-input
                                v-model="dl.emailCode"
                                placeholder="邮箱验证码"
                                size="large"
                                clearable
                                @keyup.enter.native="loginWithEmail">
                            </el-input>
                            <button type="button" class="verify-btn" @click="sendEmailCode('login', dl.email)" :disabled="loginCodeCountdown > 0">
                                {{ loginCodeCountdown > 0 ? loginCodeCountdown + 's' : '发送验证码' }}
                            </button>
                        </div>
                        <div class="link-group link-group--split">
                            <a href="#" class="link-highlight" @click="showSignUp($event)">注册账号</a>
                            <a href="#" class="link-highlight" @click="showReset($event)">忘记密码</a>
                        </div>
                        <button type="button" class="login-btn" @click="loginWithEmail">登录</button>
                        <div class="agreement-notice">
                            <input type="checkbox" v-model="agreedToTerms" id="agreementEmailLogin">
                            <label for="agreementEmailLogin">登录即表示同意<a href="mzsm">《免责说明使用条款》</a></label>
                        </div>
                    </div>
                </form>
                <form v-show="currentForm === 'register'" class="form-section" @submit.prevent>
                    <div class="login-header">
                        <h2>注册</h2>
                        <p>创建新账户，开始您的旅程</p>
                    </div>
                    <el-input
                        v-model="reg.name"
                        placeholder="昵称"
                        size="large"
                        clearable
                        @keyup.enter.native="registerUnified">
                    </el-input>
                    <el-input
                        v-model="reg.user"
                        placeholder="账号（邮箱）"
                        size="large"
                        clearable
                        @keyup.enter.native="registerUnified">
                    </el-input>
                    <el-input
                        v-model="reg.pass"
                        type="password"
                        placeholder="密码（至少6位）"
                        size="large"
                        show-password
                        clearable
                        @keyup.enter.native="registerUnified">
                    </el-input>
                    <el-input
                        v-model="reg.yqm"
                        placeholder="邀请码"
                        size="large"
                        clearable
                        @keyup.enter.native="registerUnified">
                    </el-input>
                    <div class="verify-code-group">
                        <el-input
                            v-model="reg.code"
                            placeholder="邮箱验证码"
                            size="large"
                            clearable
                            @keyup.enter.native="registerUnified">
                        </el-input>
                        <button type="button" class="verify-btn" @click="sendEmailCode('register', reg.user)" :disabled="regCodeCountdown > 0">
                            {{ regCodeCountdown > 0 ? regCodeCountdown + 's' : '发送验证码' }}
                        </button>
                    </div>
                    <button type="button" class="register-btn" @click="registerUnified">立即注册</button>
                    <div class="link-group">
                        <a href="#" @click="showSignIn($event)">返回登录</a>
                    </div>
                </form>
                <form v-show="currentForm === 'reset'" class="form-section" @submit.prevent>
                    <div class="login-header">
                        <h2>找回密码</h2>
                        <p>通过邮箱验证码重置您的密码</p>
                    </div>
                    <el-input
                        v-model="reset.user"
                        placeholder="请输入账号"
                        size="large"
                        clearable
                        @keyup.enter.native="resetPassword">
                    </el-input>
                    <div class="verify-code-group">
                        <el-input
                            v-model="reset.code"
                            placeholder="邮箱验证码"
                            size="large"
                            clearable
                            @keyup.enter.native="resetPassword">
                        </el-input>
                        <button type="button" class="verify-btn" @click="sendEmailCode('reset', reset.user)" :disabled="resetCodeCountdown > 0">
                            {{ resetCodeCountdown > 0 ? resetCodeCountdown + 's' : '发送验证码' }}
                        </button>
                    </div>
                    <el-input
                        v-model="reset.pass"
                        type="password"
                        placeholder="新密码（至少6位）"
                        size="large"
                        show-password
                        clearable
                        @keyup.enter.native="resetPassword">
                    </el-input>
                    <button type="button" class="reset-btn" @click="resetPassword">重置密码</button>
                    <div class="link-group">
                        <a href="#" @click="showSignIn($event)">返回登录</a>
                    </div>
                </form>
                </div>
            </div>
            </div>
        </div>
    </div>
    <script src="../assets/layer/layer.js" defer></script>
    <script src="../assets/js/vue.min.js" defer></script>
    <script src="../assets/js/element.js" defer></script>
    <script src="../assets/js/vue-resource.min.js" defer></script>
    <script src="../assets/js/axios.js" defer></script>

<?php 
require_once "lightyearfooter.php";
?>	
<?php 
require_once "footer.php";
?>
<script>
// 主题切换功能
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const docEl = document.documentElement;
    const rootClassList = docEl.classList;
    const celestialScene = document.querySelector('.celestial-scene');
    const noticeScroll = document.querySelector('.notice-scroll');
    const NOTICE_COLORS = ['#f66', '#fc5', '#4df', '#52c', '#1da', '#f9f', '#5af', '#f94'];
    let transitionTimer = null;

    if (!themeToggle) {
        return;
    }

    const colorizeNoticeText = () => {
        if (!noticeScroll || noticeScroll.dataset.colored === 'true') return;
        const text = noticeScroll.textContent || '', len = text.length;
        if (!len) return;
        const frag = document.createDocumentFragment();
        for (let i = 0; i < len; i++) {
            const span = document.createElement('span');
            span.style.color = NOTICE_COLORS[i % NOTICE_COLORS.length];
            const char = text[i];
            span[char === '\u00a0' || char === ' ' ? 'innerHTML' : 'textContent'] = char === ' ' ? '&nbsp;' : char;
            frag.appendChild(span);
        }
        noticeScroll.textContent = '';
        noticeScroll.appendChild(frag);
        noticeScroll.dataset.colored = 'true';
    };

    const applyTheme = (theme, options = {}) => {
        const animate = options.animate !== false;
        if (docEl.getAttribute('data-theme') === theme) {
            return;
        }

        docEl.setAttribute('data-theme', theme);
        if (!animate) return;

        rootClassList.add('theme-transition');
        requestAnimationFrame(() => {
            const themeFlag = theme === 'dark' ? 'theme-transition-dark' : 'theme-transition-light';
            rootClassList.add(themeFlag, 'theme-transition-active');
            clearTimeout(transitionTimer);
            transitionTimer = setTimeout(() => {
                rootClassList.remove('theme-transition', 'theme-transition-active', 'theme-transition-dark', 'theme-transition-light');
            }, 280);
        });

        if (celestialScene) celestialScene.classList.add('scene-switch');

        try {
            localStorage.setItem('iwk_index_theme_mode', theme);
            localStorage.setItem('theme', theme);
        } catch (e) {}
    };

    // 初始化主题（无动画）
    const currentTheme = localStorage.getItem('iwk_index_theme_mode') || localStorage.getItem('theme') || 'light';
    applyTheme(currentTheme, { animate: false });

    colorizeNoticeText();

    window.addEventListener('storage', function(event) {
        if (!event || event.key !== 'iwk_index_theme_mode') return;
        applyTheme(event.newValue === 'dark' ? 'dark' : 'light', { animate: true });
    });

    // 切换主题（带动画）
    themeToggle.addEventListener('click', function() {
        const current = docEl.getAttribute('data-theme') || 'light';
        const newTheme = current === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme, { animate: true });
    });
});
</script>

<script>
// 登录/注册主逻辑
if (self !== top) {
    top.location.href = window.location.href;
}

if (window.layer && typeof layer.config === 'function') {
    layer.config({
        offset: 'rt',
        anim: 5
    });
}

const DEFAULT_QQ_AVATAR = 'https://q1.qlogo.cn/g?b=qq&nk=0&s=100';
const HOME_ROUTE = 'index';

function serializeForm(data) {
    let ret = '';
    for (const key in data) {
        if (Object.prototype.hasOwnProperty.call(data, key)) {
            const value = data[key] == null ? '' : data[key];
            ret += encodeURIComponent(key) + '=' + encodeURIComponent(value) + '&';
        }
    }
    return ret;
}

function buildAxiosConfig() {
    return {
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        transformRequest: [serializeForm],
        validateStatus: () => true
    };
}

function appendQQEmail(account) {
    if (!account) return '';
    const trimmed = account.trim();
    if (!trimmed) return '';
    if (trimmed.includes('@')) {
        return trimmed;
    }
    if (trimmed.length >= 5 && trimmed.length <= 15) {
        return `${trimmed}@qq.com`;
    }
    return trimmed;
}

function preventEventDefault(event) {
    if (event && typeof event.preventDefault === 'function') {
        event.preventDefault();
    }
}

const ToastManager=(function(){
    const container=document.getElementById('toastContainer');
    const icons={success:'✓',error:'✕',info:'ℹ'};
    const defaultDuration=2600;
    const activeTimers=new WeakMap();
    function removeToast(toast){
        if(!toast||!toast.parentNode)return;
        toast.classList.add('toast-leave');
        const timer=activeTimers.get(toast);
        if(timer){
            clearTimeout(timer);
            activeTimers.delete(toast);
        }
        setTimeout(()=>{
            if(toast.parentNode){
                toast.parentNode.removeChild(toast);
            }
        },250);
    }
    function createToastShell(type){
        const toast=document.createElement('div');
        toast.className=`toast-card toast-${type}`;
        const iconSpan=document.createElement('span');
        iconSpan.className='toast-icon';
        iconSpan.textContent=icons[type]||icons.info;
        const content=document.createElement('div');
        content.className='toast-content';
        const closeBtn=document.createElement('button');
        closeBtn.className='toast-close';
        closeBtn.innerHTML='&times;';
        closeBtn.addEventListener('click',()=>removeToast(toast));
        toast.appendChild(iconSpan);
        toast.appendChild(content);
        toast.appendChild(closeBtn);
        return {toast,content};
    }
    function show(message,type='info',options={}){
        if(!container)return null;
        const {toast,content}=createToastShell(type);
        const text=document.createElement('p');
        text.className='toast-message';
        text.textContent=message||'';
        content.appendChild(text);
        container.appendChild(toast);
        const duration=typeof options.duration==='number'?options.duration:defaultDuration;
        if(duration!==0){
            const timer=setTimeout(()=>removeToast(toast),duration);
            activeTimers.set(toast,timer);
        }
        return {close:()=>removeToast(toast),element:toast};
    }
    function showCustom(type='info',options={}){
        if(!container)return null;
        const {toast,content}=createToastShell(type);
        if(options.hideIcon){
            toast.classList.add('toast-no-icon');
        }
        if(typeof options.builder==='function'){
            options.builder(content,()=>removeToast(toast),toast);
        }
        container.appendChild(toast);
        const duration=typeof options.duration==='number'?options.duration:defaultDuration;
        if(duration!==0){
            const timer=setTimeout(()=>removeToast(toast),duration);
            activeTimers.set(toast,timer);
        }
        return {close:()=>removeToast(toast),element:toast,content};
    }
    return {show,showCustom};
})();

function showToast(message,type='info',options={}){
    return ToastManager.show(message,type,options);
}

function showCustomToast(type,options){
    return ToastManager.showCustom(type,options);
}

function safeParseJSON(value) {
    if (typeof value !== 'string') {
        return null;
    }
    try {
        return JSON.parse(value);
    } catch (err) {
        console.warn('JSON parse failed:', err);
        return null;
    }
}

function resolveResponseData(response) {
    if (!response) return null;
    if (typeof response.data === 'object') {
        return response.data;
    }
    return safeParseJSON(response.data);
}

function handleAxiosError(error, fallbackMsg) {
    console.error('Request error:', error);
    const responseMsg = error && error.response && error.response.data && error.response.data.msg;
    const message = responseMsg || (error && error.message) || fallbackMsg || '网络异常，请稍后再试';
    showToast(message, 'error');
}

var vm = new Vue({
    el: ".login-container",
    data: function () {
        return {
            dl: {
                user: '',
                pass: '',
                email: '',
                emailCode: ''
            },
            reg: {
                name: '',
                user: '',
                pass: '',
                yqm: '',
                code: ''
            },
            reset: {
                user: '',
                pass: '',
                code: ''
            },
            regCodeCountdown: 0,
            resetCodeCountdown: 0,
            loginCodeCountdown: 0,
            loginMode: 'password',
            currentForm: 'login',
            agreedToTerms: true,
            hasQQAvatar: false,
            qqAvatarUrl: DEFAULT_QQ_AVATAR,
            isRegistering: false,
            passwordSliderValue: 0,
            passwordSliderVerified: false,
            passwordSliderOffset: 0,
            passwordSliderDragging: false,
            passwordSliderDragOffsetX: 0
        };
    },
    created: function () {
        const urlParams = new URLSearchParams(window.location.search);
        const inviteCode = urlParams.get('invite');
        if (inviteCode) {
            this.reg.yqm = inviteCode;
            this.currentForm = 'register';
        }
        this.updateQQAvatar(this.dl.user);
    },
    watch: {
        'dl.user': function (newVal) {
            this.updateQQAvatar(newVal);
        },
        'dl.pass': function () {
            if (this.loginMode === 'password') {
                this.resetPasswordSlider();
            }
        }
    },
    methods: {
        resetPasswordSlider: function () {
            this.passwordSliderValue = 0;
            this.passwordSliderVerified = false;
            this.passwordSliderOffset = 0;
            this.passwordSliderDragging = false;
            this.passwordSliderDragOffsetX = 0;
        },
        startPasswordSliderDrag: function (event) {
            if (this.passwordSliderVerified) {
                return;
            }
            preventEventDefault(event);
            const track = this.$refs.passwordSliderTrack;
            if (!track) {
                return;
            }
            const trackRect = track.getBoundingClientRect();
            const handleWidth = 44;
            const maxOffset = Math.max(0, trackRect.width - handleWidth);

            const clientX = event.touches && event.touches.length ? event.touches[0].clientX : event.clientX;
            const currentLeft = trackRect.left + this.passwordSliderOffset;
            this.passwordSliderDragOffsetX = clientX - currentLeft;

            this.passwordSliderDragging = true;

            const moveHandler = (e) => {
                if (!this.passwordSliderDragging) return;
                const moveX = e.touches && e.touches.length ? e.touches[0].clientX : e.clientX;
                const rawOffset = moveX - trackRect.left - this.passwordSliderDragOffsetX;
                const nextOffset = Math.max(0, Math.min(maxOffset, rawOffset));
                this.passwordSliderOffset = nextOffset;
                this.passwordSliderValue = maxOffset === 0 ? 0 : Math.round((nextOffset / maxOffset) * 100);
            };

            const endHandler = () => {
                this.passwordSliderDragging = false;
                const reached = this.passwordSliderValue >= 100;
                if (reached) {
                    this.passwordSliderValue = 100;
                    this.passwordSliderOffset = maxOffset;
                    this.passwordSliderVerified = true;
                } else {
                    this.passwordSliderValue = 0;
                    this.passwordSliderOffset = 0;
                }
                document.removeEventListener('mousemove', moveHandler);
                document.removeEventListener('mouseup', endHandler);
                document.removeEventListener('touchmove', moveHandler);
                document.removeEventListener('touchend', endHandler);
                document.removeEventListener('touchcancel', endHandler);
            };

            document.addEventListener('mousemove', moveHandler);
            document.addEventListener('mouseup', endHandler);
            document.addEventListener('touchmove', moveHandler, { passive: false });
            document.addEventListener('touchend', endHandler);
            document.addEventListener('touchcancel', endHandler);
        },
        extractQQAccount: function (account) {
            if (!account) {
                return '';
            }
            const cleaned = account.trim();
            if (!cleaned) {
                return '';
            }
            if (cleaned.includes('@')) {
                const local = cleaned.split('@')[0];
                if (/^\d{5,12}$/.test(local)) {
                    return local;
                }
            }
            if (/^\d{5,12}$/.test(cleaned)) {
                return cleaned;
            }
            return '';
        },
        updateQQAvatar: function (account) {
            const qq = this.extractQQAccount(account);
            if (qq) {
                this.qqAvatarUrl = `https://q1.qlogo.cn/g?b=qq&nk=${qq}&s=100`;
                this.hasQQAvatar = true;
            } else {
                this.qqAvatarUrl = DEFAULT_QQ_AVATAR;
                this.hasQQAvatar = false;
            }
        },
        ensureAgreement: function () {
            if (!this.agreedToTerms) {
                showToast('需要同意条款', 'error');
                return false;
            }
            return true;
        },
        login: function (event) {
            preventEventDefault(event);
            if (!this.ensureAgreement()) {
                return;
            }
            if (!this.dl.user || !this.dl.pass) {
                showToast('账号密码不能为空', 'error');
                return;
            }
            if (this.loginMode === 'password' && !this.passwordSliderVerified) {
                showToast('请先滑动完成验证', 'error');
                return;
            }
            const loginUser = appendQQEmail(this.dl.user);
            showLoading(true);
            axios.post("../apisub.php?act=login", {
                user: loginUser,
                pass: this.dl.pass
            }, buildAxiosConfig()).then((response) => {
                showLoading(false);
                if (response.data.code == 1) {
                    window.location.href = HOME_ROUTE;
                } else {
                    showToast(response.data.msg, 'error');
                }
            }).catch(() => {
                showLoading(false);
                showToast('网络错误，请重试', 'error');
            });
        },
        registerUnified: function (event) {
            preventEventDefault(event);
            if (!this.reg.name || !this.reg.user || !this.reg.pass || !this.reg.yqm || !this.reg.code) {
                showToast('所有字段都不能为空', 'error');
                return;
            }
            if (this.isRegistering) {
                showToast('正在提交注册，请稍候...', 'info');
                return;
            }
            const regUser = appendQQEmail(this.reg.user);
            this.isRegistering = true;
            showLoading(true);
            const finishRequest = () => {
                showLoading(false);
                this.isRegistering = false;
            };
            axios.post("../apisub.php?act=register_email", {
                name: this.reg.name,
                user: regUser,
                pass: this.reg.pass,
                code: this.reg.code,
                yqm: this.reg.yqm || ''
            }, buildAxiosConfig()).then((response) => {
                const data = resolveResponseData(response);
                if (data && data.code == 1) {
                    finishRequest();
                    this.showRegisterSuccessDialog(() => {
                        window.location.href = HOME_ROUTE;
                    });
                } else {
                    const fallback = (data && data.msg) || `注册失败，状态码 ${response && response.status}`;
                    this.confirmRegistrationResult(regUser, this.reg.pass, fallback, finishRequest);
                }
            }).catch((error) => {
                handleAxiosError(error, '注册失败，请重试');
                finishRequest();
            });
        },
        confirmRegistrationResult: function(user, pass, fallbackMsg, finishRequest){
            axios.post("../apisub.php?act=login", {
                user: user,
                pass: pass
            }, buildAxiosConfig()).then((loginResponse) => {
                const loginData = resolveResponseData(loginResponse);
                if (loginData && loginData.code == 1) {
                    finishRequest();
                    this.showRegisterSuccessDialog(() => {
                        window.location.href = HOME_ROUTE;
                    });
                } else {
                    showToast(fallbackMsg, 'error');
                    finishRequest();
                }
            }).catch((err) => {
                handleAxiosError(err, fallbackMsg);
                finishRequest();
            });
        },
        showRegisterSuccessDialog: function(onComplete){
            let countdown = 3;
            let timer = null;
            const baseText = () => `注册成功，${countdown}秒后跳转主页`;
            const toastHandle = showToast(baseText(), 'success', { duration: 0 });
            const toastMessageEl = toastHandle && toastHandle.element
                ? toastHandle.element.querySelector('.toast-message')
                : null;
            const stopTimer = () => {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            };
            const finish = () => {
                stopTimer();
                toastHandle && toastHandle.close();
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            };
            if (toastHandle && toastHandle.element) {
                const closeBtn = toastHandle.element.querySelector('.toast-close');
                if (closeBtn) {
                    closeBtn.addEventListener('click', stopTimer);
                }
            }
            timer = setInterval(() => {
                countdown -= 1;
                if (toastMessageEl) {
                    toastMessageEl.textContent = countdown > 0
                        ? baseText()
                        : '注册成功，正在跳转主页';
                }
                if (countdown <= 0) {
                    finish();
                }
            }, 1000);
        },
        sendEmailCode: function (scene, user) {
            if (!user) {
                showToast('请输入账号', 'error');
                return;
            }
            if (scene === 'register' && this.regCodeCountdown > 0) {
                showToast(`请等待${this.regCodeCountdown}秒后再试`, 'error');
                return;
            }
            if (scene === 'reset' && this.resetCodeCountdown > 0) {
                showToast(`请等待${this.resetCodeCountdown}秒后再试`, 'error');
                return;
            }
            if (scene === 'login' && this.loginCodeCountdown > 0) {
                showToast(`请等待${this.loginCodeCountdown}秒后再试`, 'error');
                return;
            }
            const emailUser = appendQQEmail(user);
            showLoading(true);
            axios.post("../apisub.php?act=send_email_code", {
                user: emailUser,
                scene: scene
            }, buildAxiosConfig()).then((response) => {
                showLoading(false);
                if (response.data.code == 1) {
                    showToast(response.data.msg, 'success');
                    this.startCountdown(scene);
                } else {
                    showToast(response.data.msg || '发送失败', 'error');
                }
            }).catch(() => {
                showLoading(false);
                showToast('网络错误，请重试', 'error');
            });
        },
        startCountdown: function (scene) {
            const fieldMap = {
                register: 'regCodeCountdown',
                reset: 'resetCodeCountdown',
                login: 'loginCodeCountdown'
            };
            const field = fieldMap[scene];
            if (!field) {
                return;
            }
            this[field] = 60;
            const timer = setInterval(() => {
                this[field] -= 1;
                if (this[field] <= 0) {
                    this[field] = 0;
                    clearInterval(timer);
                }
            }, 1000);
        },
        showSignUp: function (event) {
            preventEventDefault(event);
            this.currentForm = 'register';
            this.loginMode = 'password';
            this.agreedToTerms = true;
        },
        showSignIn: function (event) {
            preventEventDefault(event);
            this.currentForm = 'login';
            this.loginMode = 'password';
            this.agreedToTerms = true;
        },
        showReset: function (event) {
            preventEventDefault(event);
            this.currentForm = 'reset';
            this.loginMode = 'password';
            this.agreedToTerms = true;
        },
        switchLoginMode: function (mode) {
            this.loginMode = mode;
            if (mode === 'password') {
                this.dl.email = '';
                this.dl.emailCode = '';
                this.resetPasswordSlider();
            } else {
                this.dl.user = '';
                this.dl.pass = '';
                this.resetPasswordSlider();
            }
        },
        loginWithEmail: function (event) {
            preventEventDefault(event);
            if (!this.ensureAgreement()) {
                return;
            }
            if (!this.dl.email || !this.dl.emailCode) {
                showToast('邮箱和验证码不能为空', 'error');
                return;
            }
            const emailUser = appendQQEmail(this.dl.email);
            showLoading(true);
            axios.post("../apisub.php?act=login_email", {
                user: emailUser,
                code: this.dl.emailCode
            }, buildAxiosConfig()).then((response) => {
                showLoading(false);
                if (response.data.code == 1) {
                    window.location.href = HOME_ROUTE;
                } else {
                    showToast(response.data.msg, 'error');
                }
            }).catch(() => {
                showLoading(false);
                showToast('网络错误，请重试', 'error');
            });
        },
        resetPassword: function (event) {
            preventEventDefault(event);
            if (!this.reset.user || !this.reset.code || !this.reset.pass) {
                showToast('请填写完整信息', 'error');
                return;
            }
            if (this.reset.pass.length < 6) {
                showToast('密码至少6位', 'error');
                return;
            }
            const resetUser = appendQQEmail(this.reset.user);
            showLoading(true);
            axios.post('../apisub.php?act=reset_password', {
                user: resetUser,
                code: this.reset.code,
                pass: this.reset.pass
            }, buildAxiosConfig()).then((response) => {
                showLoading(false);
                if (response.data.code == 1) {
                    showToast(response.data.msg, 'success');
                    this.reset = { user: '', pass: '', code: '' };
                    this.showSignIn(event);
                } else {
                    showToast(response.data.msg || '重置失败', 'error');
                }
            }).catch(() => {
                showLoading(false);
                showToast('网络错误，请重试', 'error');
            });
        }
    }
});

function showLoading(show) {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.toggle('active', show);
}

function initPageLoading() {
    const pageLoading = document.getElementById('pageLoading');
    const loginLeft = document.querySelector('.login-left');
    const loginFormContainer = document.querySelector('.login-form-container');
    const deviceInfo = document.getElementById('deviceInfo');

    setTimeout(() => {
        if (pageLoading) pageLoading.classList.add('hidden');
        setTimeout(() => { if (loginLeft) loginLeft.classList.add('loaded'); }, 50);
        setTimeout(() => { if (loginFormContainer) loginFormContainer.classList.add('loaded'); }, 100);
        setTimeout(() => { if (deviceInfo) deviceInfo.classList.add('loaded'); }, 200);
    }, 300);
}

window.addEventListener('load', function () {
    initPageLoading();
    showLoading(false);
    setTimeout(initBackgroundAndDeviceDetect, 200);
});

function initBackgroundAndDeviceDetect() {
    function detectDeviceType() {
        const width = window.innerWidth;
        const height = window.innerHeight;
        const userAgent = navigator.userAgent.toLowerCase();
        const isTablet = (width >= 768 && width <= 1024) || (width >= 1024 && width <= 1366 && height >= 768 && height <= 1024) || /ipad|tablet|kindle|silk|playbook|bb10|rim|android(?!.*mobile)/i.test(userAgent);
        const isMobile = width < 768 || /android.*mobile|iphone|ipod|blackberry|iemobile|opera mini/i.test(userAgent);
        if (isTablet) {
            return '平板设备';
        }
        if (isMobile) {
            return '移动设备';
        }
        return '电脑设备';
    }

    function setRandomWallpaper() {
         const deviceType = detectDeviceType();
         const placeholder = document.querySelector('.bg-placeholder');
         if (placeholder) {
             placeholder.style.opacity = '0';
             setTimeout(() => { placeholder.style.display = 'none'; }, 150);
         }
         return deviceType;
     }

    function detectDeviceAndSetWallpaper() {
        const deviceType = setRandomWallpaper();
        const infoEl = document.getElementById('deviceInfo');
        if (infoEl) {
            infoEl.textContent = deviceType;
        }
    }

    function getScrollNotice() {
        fetch('../apisub.php?act=get_scroll_notice')
            .then((response) => response.json())
            .then((data) => {
                if (data.code === 1) {
                    const noticeScroll = document.querySelector('.notice-scroll');
                    if (noticeScroll) {
                        noticeScroll.innerHTML = data.data.replace(/\n/g, '&nbsp;&nbsp;&nbsp;&nbsp;');
                    }
                }
            })
            .catch(() => {});
    }

    detectDeviceAndSetWallpaper();
    getScrollNotice();

    window.addEventListener('resize', function () {
        clearTimeout(this.resizeTimeout);
        this.resizeTimeout = setTimeout(() => {
            const deviceType = setRandomWallpaper();
            const infoEl = document.getElementById('deviceInfo');
            if (infoEl) {
                infoEl.textContent = deviceType;
            }
        }, 500);
    });
}
</script>
</body>
</html><?php
