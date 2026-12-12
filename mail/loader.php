<?php
function loadEmailTemplate($template_name, $variables = [])
{
    $template_name = preg_replace('/[^a-zA-Z0-9_]/', '', $template_name);
    if (empty($template_name)) {
        error_log('模板名称无效: ' . $template_name);
        return false;
    }
    $template_dir = __DIR__;
    $template_file = $template_dir . '/' . $template_name . '.html';
    if (!file_exists($template_file)) {
        error_log('模板文件不存在: ' . $template_file);
        return false;
    }
    $template_content = file_get_contents($template_file);
    if ($template_content === false) {
        error_log('无法读取模板文件: ' . $template_file);
        return false;
    }
    foreach ($variables as $key => $value) {
        $template_content = str_replace('{{' . $key . '}}', $value, $template_content);
    }
    if (!isset($variables['TIME'])) {
        $template_content = str_replace('{{TIME}}', date('Y年m月d日 H:i'), $template_content);
    }
    
    return $template_content;
}
function getEmailSubject($template_name)
{
    $subjects = [
        'register' => '账户安全确认 - 请验证您的邮箱',
        'login' => '账户安全确认 - 登录验证码',
        'reset' => '账户安全提醒 - 密码重置申请'
    ];
    
    return isset($subjects[$template_name]) ? $subjects[$template_name] : '系统通知';
}
function templateExists($template_name)
{
    $template_name = preg_replace('/[^a-zA-Z0-9_]/', '', $template_name);
    return file_exists(__DIR__ . '/' . $template_name . '.html');
}
?>
