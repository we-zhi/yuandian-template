<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>课程进度查询</title>
    <style>
*{box-sizing:border-box}
body{margin:0;padding:16px;background:#f8f8f8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Oxygen,Ubuntu,Cantarell,'Open Sans','Helvetica Neue',sans-serif}
#app{max-width:1200px;margin:0 auto;padding:0 16px}
@media screen and (max-width:767px){#app{padding:0 12px;width:100%}
.page-title{font-size:20px;margin-bottom:20px}
.search-box{padding:16px;margin-bottom:16px}
.card-header{padding:12px}
.card-body{padding:12px}
.card-title{flex-direction:column;align-items:flex-start;gap:8px}
.course-name-status{width:100%;justify-content:space-between}
.course-name{font-size:15px}
.info-label{min-width:70px;font-size:12px}
}
@media screen and (min-width:768px) and (max-width:1199px){#app{padding:0 20px}
}
@media screen and (min-width:1200px){#app{padding:0 24px}
}
.page-title{text-align:center;margin-bottom:24px;font-size:22px;font-weight:600;color:#323233}
.search-box{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px;box-shadow:0 2px 12px rgba(0,0,0,.04)}
.form-group{margin-bottom:16px}
.form-label{display:block;margin-bottom:8px;font-size:14px;color:#323233;font-weight:500}
.form-input{width:100%;padding:12px 16px;border:1px solid #ebedf0;border-radius:6px;font-size:14px;color:#323233;background:#fff;transition:border-color .3s}
.form-input:focus{outline:0;border-color:#1989fa}
.form-input:disabled{background:#f7f8fa;color:#c8c9cc}
.btn{display:inline-block;padding:12px 24px;border:none;border-radius:6px;font-size:14px;font-weight:500;text-align:center;cursor:pointer;transition:all .3s;text-decoration:none;user-select:none}
.btn-primary{background:#1989fa;color:#fff}
.btn-primary:hover:not(:disabled){background:#0570d9}
.btn-primary:disabled{background:#c8c9cc;cursor:not-allowed}
.btn-small{padding:8px 16px;font-size:12px}
.btn-outline{background:0 0;border:1px solid #1989fa;color:#1989fa}
.btn-outline:hover:not(:disabled){background:#1989fa;color:#fff}
.btn-info{background:#07c160;color:#fff}
.btn-info:hover:not(:disabled){background:#06ad56}
.btn-info-outline{background:0 0;border:1px solid #07c160;color:#07c160}
.btn-info-outline:hover:not(:disabled){background:#07c160;color:#fff}
.btn-block{width:100%}
.search-button{margin-top:20px}
.loading{text-align:center;padding:40px 0;color:#969799}
.loading-spinner{display:inline-block;width:20px;height:20px;border:2px solid #f3f3f3;border-top:2px solid #1989fa;border-radius:50%;animation:spin 1s linear infinite;margin-right:8px}
@keyframes spin{0%{transform:rotate(0)}
100%{transform:rotate(360deg)}
}
.course-list{display:grid;grid-template-columns:1fr;gap:16px}
.course-card{background-color:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.04);transition:transform .2s ease,box-shadow .2s ease}
.course-card:hover{transform:translateY(-2px);box-shadow:0 4px 20px rgba(0,0,0,.08)}
@media screen and (min-width:768px){.course-list{grid-template-columns:repeat(2,1fr);gap:20px}
}
@media screen and (min-width:1200px){.course-list{grid-template-columns:repeat(2,1fr);gap:24px}
}
.card-header{padding:16px;border-bottom:1px solid #f5f5f5}
.card-title{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;flex-wrap:wrap;gap:8px}
.course-name{font-size:16px;font-weight:600;color:#323233;flex:1;min-width:0}
.course-name-status{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
.course-status{padding:3px 10px;border-radius:20px;font-size:12px;margin-left:10px;font-weight:500}
.status-pending{background:#e8f3ff;color:#1989fa}
.status-completed{background:#e8f8f0;color:#07c160}
.course-id{font-size:13px;color:#969799;background:#f5f5f7;padding:2px 8px;border-radius:4px}
.card-body{padding:16px}
.course-info{font-size:14px;color:#323233;line-height:1.6}
.info-row{margin-bottom:6px;display:flex}
.info-label{color:#969799;min-width:80px;font-size:13px;flex-shrink:0}
.progress-info{display:flex;align-items:center;margin-top:12px;padding-top:12px;border-top:1px solid #f5f5f5}
.progress-bar{flex:1;height:6px;background:#f5f5f5;border-radius:3px;overflow:hidden;margin-right:8px}
.progress-fill{height:100%;background:#1989fa;border-radius:3px;transition:width .3s}
.progress-text{font-size:12px;color:#969799;min-width:40px}
.empty-state{text-align:center;padding:60px 20px;color:#969799}
.empty-icon{font-size:48px;margin-bottom:16px;opacity:.5}
.empty-text{font-size:14px}
.toast{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,.7);color:#fff;padding:12px 20px;border-radius:6px;font-size:14px;z-index:1000;opacity:0;transition:opacity .3s}
.toast.show{opacity:1}
.toast.success{background:#07c160}
.toast.fail{background:#ee0a24}
.dialog-overlay{position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:1000;display:none;align-items:center;justify-content:center}
.dialog-overlay.show{display:flex}
.dialog{background:#fff;border-radius:12px;padding:24px;max-width:320px;width:90%;text-align:center}
.dialog-title{font-size:16px;font-weight:600;color:#323233;margin-bottom:12px}
.dialog-message{font-size:14px;color:#646566;line-height:1.5;margin-bottom:24px;white-space:pre-line}
.dialog-buttons{display:flex;gap:12px}
.dialog-btn{flex:1;padding:10px 16px;border:none;border-radius:6px;font-size:14px;cursor:pointer;transition:all .3s}
.dialog-btn-cancel{background:#f7f8fa;color:#646566}
.dialog-btn-cancel:hover{background:#ebedf0}
.dialog-btn-confirm{background:#1989fa;color:#fff}
.dialog-btn-confirm:hover{background:#0570d9}
    </style>
</head>
<body>
    <div id="app">
        <div class="page-title">课程进度查询</div>
        
        <div class="search-box">
            <div class="form-group">
                <label class="form-label">账号</label>
                <input 
                    type="text" 
                    class="form-input" 
                    id="accountInput"
                    placeholder="请输入账号"
                />
            </div>
            
            <div class="search-button">
                <button 
                    type="button" 
                    class="btn btn-primary btn-block" 
                    id="searchBtn"
                    onclick="onSubmit()"
                >查询</button>
            </div>
        </div>

        <div id="loadingDiv" class="loading" style="display: none;">
            <div class="loading-spinner"></div>
            加载中...
        </div>
        <div id="courseList" class="course-list"></div>

        <div id="emptyState" class="empty-state" style="display: none;">
            <div class="empty-icon">📚</div>
            <div class="empty-text">暂无课程信息</div>
        </div>
    </div>
    <div id="toast" class="toast"></div>
    <div id="dialogOverlay" class="dialog-overlay">
        <div class="dialog">
            <div id="dialogTitle" class="dialog-title"></div>
            <div id="dialogMessage" class="dialog-message"></div>
            <div class="dialog-buttons">
                <button id="dialogCancel" class="dialog-btn dialog-btn-cancel">取消</button>
                <button id="dialogConfirm" class="dialog-btn dialog-btn-confirm">确定</button>
            </div>
        </div>
    </div>

    <script>
               let courses=[];let loading=false;let searched=false;const accountInput=document.getElementById('accountInput');const searchBtn=document.getElementById('searchBtn');const loadingDiv=document.getElementById('loadingDiv');const courseList=document.getElementById('courseList');const emptyState=document.getElementById('emptyState');const toast=document.getElementById('toast');const dialogOverlay=document.getElementById('dialogOverlay');const dialogTitle=document.getElementById('dialogTitle');const dialogMessage=document.getElementById('dialogMessage');const dialogCancel=document.getElementById('dialogCancel');const dialogConfirm=document.getElementById('dialogConfirm');function getProgressColor(process){const percentage=Number(process.replace('%',''))||0;if(percentage>=100)return'#07c160';if(percentage>=60)return'#1989fa';return'#ee0a24'}function showToast(message,type='default'){toast.textContent=message;toast.className=`toast ${type}`;toast.classList.add('show');setTimeout(()=>{toast.classList.remove('show')},2000)}function showDialog(title,message,onConfirm,onCancel){dialogTitle.textContent=title;dialogMessage.textContent=message;dialogOverlay.classList.add('show');dialogConfirm.onclick=()=>{dialogOverlay.classList.remove('show');if(onConfirm)onConfirm()};dialogCancel.onclick=()=>{dialogOverlay.classList.remove('show');if(onCancel)onCancel()}}function setLoading(isLoading){loading=isLoading;loadingDiv.style.display=isLoading?'block':'none';searchBtn.disabled=isLoading;accountInput.disabled=isLoading;searchBtn.textContent=isLoading?'查询中...':'查询'}function renderCourses(){if(courses.length===0){courseList.innerHTML='';emptyState.style.display=searched?'block':'none';return}emptyState.style.display='none';courseList.innerHTML=courses.map(course=>`<div class="course-card"><div class="card-header"><div class="card-title"><div class="course-name-status"><span class="course-name">${course.kcname}</span><span class="course-status ${course.status === '已完成' ? 'status-completed' : 'status-pending'}">${course.status}</span></div><span class="course-id">ID:${course.id}</span></div></div><div class="card-body"><div class="course-info"><div class="info-row"><span class="info-label">平台：</span><span>${course.ptname}</span></div><div class="info-row"><span class="info-label">账号：</span><span>${course.account}</span></div><div class="info-row"><span class="info-label">下单时间：</span><span>${course.addtime||'未设置'}</span></div><div class="info-row"><span class="info-label">开课时间：</span><span>${course.courseStartTime||'未设置'}</span></div><div class="info-row"><span class="info-label">结课时间：</span><span>${course.courseEndTime||'未设置'}</span></div>${course.examStartTime?`<div class="info-row"><span class="info-label">考试时间：</span><span>${course.examStartTime}至${course.examEndTime}</span></div>`:''}${course.remarks?`<div class="info-row"><span class="info-label">备注：</span><span>${course.remarks}</span></div>`:''}<div class="progress-info"><span class="info-label">学习进度：</span><div class="progress-bar"><div class="progress-fill"style="width: ${Number(course.process.replace('%', '')) || 0}%; background: ${getProgressColor(course.process)};"></div></div><span class="progress-text">${course.process}</span></div></div></div></div>`).join('')}async function onSubmit(){const account=accountInput.value.trim();if(!account){showToast('请输入账号');return}setLoading(true);courses=[];searched=false;renderCourses();try{const response=await fetch(`./api.php?act=jindu&account=${account}`);const result=await response.json();console.log('查询结果：',result);if(result.code===1||result.code===2){courses=result.data;searched=true;renderCourses();if(courses.length===0){showToast('暂无课程信息')}else{if(result.code===2){showDialog('温馨提示','抱歉，部分平台暂时无法连接，但您可以查看已获取到的课程信息。\n如有疑问，请联系客服。')}else{showToast('查询成功','success')}}}else{showToast(result.msg||'查询失败','fail')}}catch(error){console.error('查询错误：',error);showToast('查询失败，请稍后重试','fail')}finally{setLoading(false)}}document.addEventListener('DOMContentLoaded',function(){accountInput.addEventListener('keypress',function(e){if(e.key==='Enter'){onSubmit()}})});
    </script>
</body>
</html>
