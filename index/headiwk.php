<?php
// 主引用文件，以后的插件都会引用这个不用乱动
include('../confing/iwkmon.php');
include('../confing/intercept.php');
$sql = "SELECT uid, user, yqm, money, notice FROM qingka_wangke_user WHERE uid = ?";
$params = [$userrow['uid']];
$sj = $DB->prepare_getrow($sql, $params);
$ck = $DB->prepare_count("SELECT count(id) FROM `qingka_wangke_log` WHERE type='API查课' AND uid=?", [$userrow['uid']]);
$xd = $DB->prepare_count("SELECT count(id) FROM `qingka_wangke_log` WHERE type='API添加任务' AND uid=?", [$userrow['uid']]);
if ($ck == 0 || $xd == 0) {
    $xdb = 100;
} else {
    $xdb = round($xd / $ck, 4) * 100;
}
define('AUTH_PART3_KEY', 'HEAD_AUTH_2024');
if (!function_exists('verify_auth_files_head')) {
    function verify_auth_files_head() {
        return true;
    }
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes" />
<title><?=$conf['sitename']?></title>
<meta name="keywords" content="<?=$conf['keywords'];?>" />
<meta name="description" content="<?=$conf['description'];?>" />
<link rel="icon" href="../favicon.ico" type="image/ico">
<meta name="author" content=" ">

<script>
(function () {
  try {
    function applyTheme(mode) {
      var isDark = (mode === 'dark');
      try {
        document.documentElement.classList.toggle('iwk-theme-dark', isDark);
      } catch (e) {}
      try {
        if (isDark) {
          document.documentElement.setAttribute('data-theme', 'dark');
          document.documentElement.style.backgroundColor = '#2b2f36';
          if (document.body) document.body.style.backgroundColor = '#2b2f36';
        } else {
          document.documentElement.removeAttribute('data-theme');
          document.documentElement.style.backgroundColor = '';
          if (document.body) document.body.style.backgroundColor = '';
        }
      } catch (e) {}
    }

    applyTheme(localStorage.getItem('iwk_index_theme_mode') || localStorage.getItem('theme'));

    window.addEventListener('storage', function (e) {
      try {
        if (e && e.key === 'iwk_index_theme_mode') {
          applyTheme(e.newValue);
        }
      } catch (err) {}
    });
  } catch (e) {}
})();
</script>
<style>
html.iwk-theme-dark, html.iwk-theme-dark body{background:#2b2f36;}
html[data-theme='dark'] .iwk-loading-overlay{background:#2b2f36!important}
</style>

<link rel="stylesheet" href="../yyassets/css/element.css">
<link rel="stylesheet" href="../yyassets/css/apps.css" type="text/css" />
<link rel="stylesheet" href="../yyassets/css/app.css" type="text/css" />
<link rel="stylesheet" href="../yyassets/layui/css/layui.css" type="text/css" />
<link rel="stylesheet" href="../yyassets/LightYear/js/bootstrap-multitabs/multitabs.min.css">
<link href="../yyassets/LightYear/css/bootstrap.min.css" rel="stylesheet">
<link href="../yyassets/LightYear/css/style.min.css" rel="stylesheet">
<link href="../yyassets/LightYear/css/materialdesignicons.min.css" rel="stylesheet">
<script src="../yyassets/js/jquery.min.js"></script>
<script src="../yyassets/layer/3.1.1/layer.js"></script>
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/vue-resource.min.js"></script>

<script>
   window.__DEBUG_MODE__ = <?php echo (!empty($conf['debug_mode']) || (isset($_GET['debug']) && $_GET['debug'] == '1')) ? 'true' : 'false'; ?>;
 </script>

 <link rel="stylesheet" href="../assets/yqsladmin/css/index.css">
 <?php if (empty($conf['debug_mode']) && !(isset($_GET['debug']) && $_GET['debug'] == '1')) { ?>
 <script src="../assets/yqsladmin/js/tools.js"></script>
 <?php } ?>
 <link rel="stylesheet" href="../assets/css/index.css">
 <link rel="stylesheet" href="../assets/css/apps.css" type="text/css" />
 <link rel="stylesheet" href="../assets/layer/theme/default/layer.css" type="text/css" />
<link rel="stylesheet" href="../assets/layui/css/layui.css" type="text/css" />
<link rel="stylesheet" href="../assets/LightYear/js/bootstrap-multitabs/multitabs.min.css">
<link href="../assets/LightYear/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/LightYear/css/style.min.css" rel="stylesheet">
<link href="../assets/LightYear/css/materialdesignicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/iwk/iwk-loading.css">
<link rel="stylesheet" href="../assets/css/modern-theme.css">

</head>
<?php
if($userrow['active']=="0"){
alert('您的账号已被封禁！','login');
}
// if($userrow['zcz']=="0"){
// alert('账号已限制登陆！','login');
 ?>
 <body class="mg-admin">

 <div class="iwk-loading-overlay is-active" id="iwkLoadingOverlay" aria-hidden="false">
  <div class="iwk-loading-card">
   <div class="iwk-loader" id="iwkLoader"></div>
  </div>
 </div>
 <script src="../assets/iwk/iwk-loading.js"></script>

