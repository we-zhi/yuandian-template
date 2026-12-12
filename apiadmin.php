<?php
include 'confing/iwkmon.php';
if ($islogin != 1) {
    exit(json_encode(['code' => -1, 'msg' => '登录过期请重新登录', 'redirect' => '/index/login']));
}
$php_Self = substr($_SERVER['PHP_SELF'], strripos($_SERVER['PHP_SELF'], "/") + 1);
if ($php_Self != "apiadmin.php") {
    $msg = '%E6%96%87%E4%BB%B6%E9%94%99%E8%AF%AF';
    $msg = urldecode($msg);
    exit(json_encode(['code' => -1, 'msg' => $msg]));
}
if ($userrow['uid'] != 1) {
    $msg = '%E6%96%87%E4%BB%B6%E9%94%99%E8%AF%AF';
    $msg = urldecode($msg);
    exit(json_encode(['code' => -1, 'msg' => $msg]));
}
$act = isset($_GET["act"]) ? daddslashes($_GET["act"]) : null;
@header("Content-Type: application/json; charset=UTF-8");

// ==================== 批量参数解析（修复批量功能失效） ====================
// 前端 vue-resource 以 emulateJSON 提交数组时，服务端 $_POST 收到的可能是
// JSON 字符串而非原生数组，导致 is_array 判断失败、批量操作静默无效。
// 这里统一兼容：字符串先 json_decode，数组原样返回，其余返回 null。
if (!function_exists('wk_parse_array_param')) {
    function wk_parse_array_param($raw, $type = 'int')
    {
        if (is_array($raw)) {
            $arr = $raw;
        } elseif (is_string($raw)) {
            $arr = json_decode($raw, true);
        } else {
            return null;
        }
        if (!is_array($arr)) {
            return null;
        }
        $out = array();
        foreach ($arr as $v) {
            if (is_array($v)) {
                $out[] = $v; // updates 等嵌套结构
            } elseif ($type === 'int') {
                $out[] = intval($v);
            } else {
                $out[] = (string)$v;
            }
        }
        return $out;
    }
}

// 商品表 cid 复用：删除商品后把 AUTO_INCREMENT 回落到 MAX(cid)+1，
// 回收被删除的尾部空号，避免「商品 id 一直叠加、前面的空 id 搁置」。
if (!function_exists('wk_reset_class_auto_increment')) {
    function wk_reset_class_auto_increment($DB)
    {
        $max = $DB->count("SELECT COALESCE(MAX(cid), 0) FROM qingka_wangke_class");
        $next = intval($max) + 1;
        $DB->query("ALTER TABLE qingka_wangke_class AUTO_INCREMENT = {$next}");
        return $next;
    }
}

// 分类表 id 复用：删除分类后把 AUTO_INCREMENT 回落到 MAX(id)+1，
// 回收被删除的尾部空号，避免「分类 id 一直往后叠加、前面的空 id 搁置」。
if (!function_exists('wk_reset_fenlei_auto_increment')) {
    function wk_reset_fenlei_auto_increment($DB)
    {
        $max = $DB->count("SELECT COALESCE(MAX(id), 0) FROM qingka_wangke_fenlei");
        $next = intval($max) + 1;
        $DB->query("ALTER TABLE qingka_wangke_fenlei AUTO_INCREMENT = {$next}");
        return $next;
    }
}

// 分类表 id 复用（彻底版）：返回最小可用空号，删除中间的分类后也能复用前面的 id。
// 遍历现有 id，从 1 开始找第一个缺失的空号；无空号则返回 MAX(id)+1。
if (!function_exists('wk_next_fenlei_id')) {
    function wk_next_fenlei_id($DB)
    {
        $result = $DB->query("SELECT id FROM qingka_wangke_fenlei ORDER BY id ASC");
        $expected = 1;
        if ($result) {
            while ($row = $DB->fetch($result)) {
                $cur = intval($row['id']);
                if ($cur > $expected) {
                    return $expected; // 找到中间空号
                }
                $expected = $cur + 1;
            }
        }
        return $expected; // 无空号，返回 MAX(id)+1
    }
}

switch ($act) {
    case 'webset':
        parse_str(daddslashes($_POST['data']), $row);
        if ($userrow['uid'] != 1) {
            exit('{"code":-1,"msg":"滚，傻逼！你没妈了？"}');
        } else {
            if ($userrow['uid'] == 1) {
                $ai_config_fields = ['ai_name', 'ai_enabled', 'ai_use_deepseek', 'ai_deepseek_api_key', 'ai_system_prompt', 'chat_mode'];
                $ai_config = [];
                foreach ($ai_config_fields as $field) {
                    if (isset($row[$field])) {
                        $ai_config[str_replace('ai_', '', $field)] = $row[$field];
                        unset($row[$field]);
                        // 从主配置中移除
                    }
                }
                if (!empty($ai_config)) {
                    $ai_config_file = 'chat/ai.json';
                    $existing_config = [];
                    if (file_exists($ai_config_file)) {
                        $existing_config = json_decode(file_get_contents($ai_config_file), true) ?: [];
                    }
                    // 合并配置
                    $final_config = array_merge($existing_config, [
                        'ai_name' => $ai_config['name'] ?? '周末小助手',
                        'enabled' => ($ai_config['enabled'] ?? '1') === '1',
                        'use_deepseek' => ($ai_config['use_deepseek'] ?? '1') === '1',
                        'deepseek_api_key' => $ai_config['deepseek_api_key'] ?? '',
                        'system_prompt' => $ai_config['system_prompt'] ?? '',
                        'chat_mode' => $ai_config['chat_mode'] ?? 'group',
                        'use_trigger' => true,
                        // 固定启用
                        'trigger_words' => ['AI', '助手', 'ai', '小助手'],
                    ]);
                    file_put_contents($ai_config_file, json_encode($final_config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
                }
                // 欢迎页开关和模板选择由网站设置表单统一管理。
                $welcomeConfig = [];
                if (isset($row['welcome_enabled'])) {
                    $welcomeConfig['welcome_enabled'] = trim((string)$row['welcome_enabled']) === '1' ? '1' : '0';
                    unset($row['welcome_enabled']);
                }
                if (isset($row['welcome_order_url'])) {
                    $welcomeConfig['welcome_order_url'] = '/get/';
                    unset($row['welcome_order_url']);
                }
                if (isset($row['welcome_active_template'])) {
                    $templateName = basename(trim((string)$row['welcome_active_template']));
                    if ($templateName !== '' && !preg_match('/^[a-zA-Z0-9._-]+\.html$/i', $templateName)) {
                        jsonReturn(-1, "欢迎页模板名称不合法");
                    }
                    if ($templateName !== '' && !is_file(__DIR__ . '/welcome/templates/' . $templateName)) {
                        jsonReturn(-1, "所选欢迎页模板不存在");
                    }
                    $welcomeConfig['welcome_active_template'] = $templateName;
                    unset($row['welcome_active_template']);
                }
                $effectiveWelcomeEnabled = $welcomeConfig['welcome_enabled'] ?? (string)($conf['welcome_enabled'] ?? '0');
                $effectiveWelcomeTemplate = $welcomeConfig['welcome_active_template'] ?? (string)($conf['welcome_active_template'] ?? '');
                if ($effectiveWelcomeEnabled === '1' && $effectiveWelcomeTemplate === '') {
                    jsonReturn(-1, "开启欢迎页前请先选择模板");
                }
                // 处理其他配置
                foreach ($row as $k => $value) {
                    if ($k == 'dklcookie' || $k == 'nanatoken' || $k == 'akcookie' || $k == 'vpercookie') {
                        $value = authcode($value, 'ENCODE', 'qingka');
                    }
                    // 检查配置是否存在，不存在则插入 - 使用参数化查询防止SQL注入
                    $checkSql = "SELECT COUNT(*) as count FROM `qingka_wangke_config` WHERE v=?";
                    $checkResult = $DB->prepare_getrow($checkSql, [$k]);
                    if ($checkResult['count'] > 0) {
                        $updateSql = "UPDATE `qingka_wangke_config` SET k=? WHERE v=?";
                        $DB->prepare_query($updateSql, [$value, $k]);
                    } else {
                        $insertSql = "INSERT INTO `qingka_wangke_config` (v, k) VALUES (?, ?)";
                        $DB->prepare_query($insertSql, [$k, $value]);
                    }
                }
                foreach ($welcomeConfig as $welcomeKey => $welcomeValue) {
                    $exists = $DB->prepare_getrow("SELECT COUNT(*) AS count FROM qingka_wangke_config WHERE v=?", [$welcomeKey]);
                    if ($exists && (int)$exists['count'] > 0) {
                        $DB->prepare_query("UPDATE qingka_wangke_config SET k=? WHERE v=?", [$welcomeValue, $welcomeKey]);
                    } else {
                        $DB->prepare_query("INSERT INTO qingka_wangke_config (v,k) VALUES (?,?)", [$welcomeKey, $welcomeValue]);
                    }
                }
                // 记录系统配置修改日志
                wlog($userrow['uid'], "系统配置", "批量修改网站配置", 0);
                exit('{"code":1,"msg":"修改成功"}');
            }
        }
        break;
    //等级模块
    case 'djlist':
        $page = trim(strip_tags(daddslashes($_POST['page'])));
        $pagesize = 500;
        $pageu = ($page - 1) * $pagesize;
        //当前界面
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "滚");
        }
        $a = $DB->query("select * from qingka_wangke_dengji");
        $count1 = $DB->count("select count(*) from qingka_wangke_dengji");
        while ($row = $DB->fetch($a)) {
            $data[] = array('id' => $row['id'], 'sort' => $row['sort'], 'name' => $row['name'], 'rate' => $row['rate'], 'money' => $row['money'], 'addkf' => $row['addkf'], 'gjkf' => $row['gjkf'], 'status' => $row['status'], 'time' => $row['time']);
        }
        foreach ($data as $key => $row) {
            $id[$key] = $row['id'];
            $sort[$key] = $row['sort'];
            $name[$key] = $row['name'];
            $rate[$key] = $row['rate'];
            $money[$key] = $row['money'];
            $addkf[$key] = $row['addkf'];
            $gjkf[$key] = $row['gjkf'];
            $status[$key] = $row['status'];
            $time[$key] = $row['time'];
        }
        array_multisort($sort, SORT_ASC, $rate, SORT_ASC, $data);
        $last_page = ceil($count1 / $pagesize);
        //取最大页数
        $data = array('code' => 1, 'data' => $data, "current_page" => (int) $page, "last_page" => $last_page);
        exit(json_encode($data));
        break;
    case 'dj':
        $data = $_POST['data'];
        $active = trim($_POST['active']);
        $id = trim($data['id']);
        $sort = trim($data['sort']);
        $name = trim($data['name']);
        $rate = trim($data['rate']);
        $money = trim($data['money']);
        $status = trim($data['status']);
        $addkf = trim($data['addkf']);
        $gjkf = trim($data['gjkf']);
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "滚！");
        }
        if ($active == '1') {
            $sql = "insert into qingka_wangke_dengji (sort,name,rate,money,addkf,gjkf,status,time) values (?,?,?,?,?,?,?,NOW())";
            $params = [$sort, $name, $rate, $money, $addkf, $gjkf, 1];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                jsonReturn(1, "添加成功");
            } else {
                jsonReturn(-1, "添加失败");
            }
        } elseif ($active == '2') {
            $sql = "update qingka_wangke_dengji set `sort`=?,`name`=?,`rate`=?,`money`=?,`addkf`=?,`gjkf`=?,`status`=? where id=?";
            $params = [$sort, $name, $rate, $money, $addkf, $gjkf, $status, $id];
            $result = $DB->prepare_query($sql, $params);
            if ($result) {
                jsonReturn(1, "修改成功");
            } else {
                jsonReturn(-1, "修改失败");
            }
        } else {
            jsonReturn(-1, "不知道你在干什么");
        }
        break;
    case 'dj_del':
        $id = $_POST['id'];
        $authcode = $_POST['authcode'];
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "无权限");
        }
        if (empty($authcode)) {
            jsonReturn(-1, "验证码不能为空");
        }
        if ($authcode != $verification) {
            jsonReturn(-1, "验证码错误");
        }
        $sql = "DELETE FROM qingka_wangke_dengji WHERE id=?";
        $params = [$id];
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt) {
            jsonReturn(1, "删除成功");
        } else {
            jsonReturn(-1, "删除失败");
        }
        break;
    //货源模块
    case 'huoyuanlist':
        if ($userrow['uid'] == '1') {
            $a = $DB->query("select * from qingka_wangke_huoyuan");
            while ($row = $DB->fetch($a)) {
                // 添加显示状态字段，默认都隐藏
                $row['showUser'] = false;
                $row['showPass'] = false;
                $row['showUrl'] = false;
                $row['showToken'] = false;
                $data[] = $row;
            }
            $data = array('code' => 1, 'data' => $data);
            exit(json_encode($data));
        } else {
            exit('{"code":-2,"msg":"你在干啥"}');
        }
        break;
    case 'uphuoyuan':
        if ($userrow['uid'] == 1) {
            parse_str(daddslashes($_POST['data']), $row);
            // 获取客户端IP
            $clientip = isset($row['ip']) && !empty($row['ip']) ? $row['ip'] : (function_exists('real_ip') ? real_ip() : ($_SERVER['REMOTE_ADDR'] ?? ''));
            // 时间格式化为字符串（因为addtime字段是varchar类型）
            $addtime = date('Y-m-d H:i:s');
            
            if ($row['action'] == 'add') {
                // 使用参数化查询防止SQL注入
                $sql = "INSERT INTO qingka_wangke_huoyuan (pt,name,url,user,pass,token,ip,cookie,addtime,status,money) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
                $params = [
                    $row['pt'] ?? '', 
                    $row['name'] ?? '', 
                    $row['url'] ?? '', 
                    $row['user'] ?? '', 
                    $row['pass'] ?? '', 
                    $row['token'] ?? '', 
                    $clientip, 
                    $row['cookie'] ?? '',
                    $addtime,
                    '1', // 默认状态
                    '0'  // 默认金额
                ];
                $stmt = $DB->prepare_query($sql, $params);
                if ($stmt) {
                    // 记录操作日志
                    wlog($userrow['uid'], "货源管理", "添加货源：{$row['name']}", 0);
                    exit('{"code":1,"msg":"操作成功"}');
                } else {
                    exit('{"code":-1,"msg":"保存失败：' . $DB->error() . '"}');
                }
            } else {
                // 使用参数化查询防止SQL注入
                $sql = "UPDATE `qingka_wangke_huoyuan` SET `pt`=?,`name`=?,`url`=?,`user`=?,`pass`=?,`token`=?,`ip`=?,`cookie`=? WHERE hid=?";
                $params = [
                    $row['pt'] ?? '', 
                    $row['name'] ?? '', 
                    $row['url'] ?? '', 
                    $row['user'] ?? '', 
                    $row['pass'] ?? '', 
                    $row['token'] ?? '', 
                    $clientip, 
                    $row['cookie'] ?? '',
                    $row['hid']
                ];
                $stmt = $DB->prepare_query($sql, $params);
                if ($stmt) {
                    // 记录操作日志
                    wlog($userrow['uid'], "货源管理", "修改货源：{$row['name']}", 0);
                    exit('{"code":1,"msg":"操作成功"}');
                } else {
                    exit('{"code":-1,"msg":"更新失败：' . $DB->error() . '"}');
                }
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'huoyuandel':
        parse_str(daddslashes($_POST['data']), $row);
        $hid = $row['hid'];
        $authcode = $row['authcode'];
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "无权限");
        }
        if (empty($authcode)) {
            jsonReturn(-1, "验证码不能为空");
        }
        if ($authcode != $verification) {
            jsonReturn(-1, "验证码错误");
        }
        $sql = "DELETE FROM qingka_wangke_huoyuan WHERE hid=?";
        $params = [$hid];
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt) {
            jsonReturn(1, "删除成功");
        } else {
            jsonReturn(-1, "删除失败");
        }
        break;
    case 'verify_secondary_password':
        // 验证管理员密码
        $authcode = isset($_POST['authcode']) ? trim($_POST['authcode']) : '';
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "无权限");
        }
        if ($authcode === '') {
            jsonReturn(-1, "管理员密码不能为空");
        }
        $adminRow = $DB->get_row("SELECT pass FROM qingka_wangke_user WHERE uid='1' LIMIT 1");
        if (!$adminRow || empty($adminRow['pass'])) {
            jsonReturn(-1, "无法获取管理员信息");
        }
        if (!password_verify($authcode, $adminRow['pass'])) {
            jsonReturn(-1, "管理员密码错误");
        }
        jsonReturn(1, "验证成功");
        break;
    //分类模块
    case 'fllist':
        $page = (int) $_POST['page'];
        $pagesize = 500;
        $pageu = ($page - 1) * $pagesize;
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "滚");
        }
        $sql = "SELECT * FROM qingka_wangke_fenlei";
        $data = [];
        $stmt = $DB->prepare_query($sql);
        if ($stmt) {
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $data[] = ['id' => $row['id'], 'sort' => $row['sort'], 'name' => $row['name'], 'rate' => $row['rate'], 'money' => $row['money'], 'addkf' => $row['addkf'], 'gjkf' => $row['gjkf'], 'status' => $row['status'], 'pinned' => isset($row['pinned']) ? $row['pinned'] : '0', 'advanced_mode' => isset($row['advanced_mode']) ? $row['advanced_mode'] : '0', 'time' => $row['time'], 'text' => $row['text']];
            }
            $stmt->close();
        }
        $count_sql = "SELECT COUNT(*) FROM qingka_wangke_fenlei";
        $count1 = $DB->prepare_count($count_sql);
        foreach ($data as $key => $row) {
            $id[$key] = $row['id'];
            $sort[$key] = $row['sort'];
            $name[$key] = $row['name'];
            $rate[$key] = $row['rate'];
            $money[$key] = $row['money'];
            $addkf[$key] = $row['addkf'];
            $gjkf[$key] = $row['gjkf'];
            $status[$key] = $row['status'];
            $time[$key] = $row['time'];
            $text[$key] = $row['text'];
        }
        array_multisort($sort, SORT_ASC, $rate, SORT_ASC, $data);
        $last_page = ceil($count1 / $pagesize);
        $data = ['code' => 1, 'data' => $data, "current_page" => (int) $page, "last_page" => $last_page];
        exit(json_encode($data));
        break;
    case 'fl':
        $data = $_POST['data'];
        $active = trim($_POST['active']);
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "滚！");
        }
        if ($active == '1') {
            $success = true;
            $insertedCount = 0;
            foreach ($data as $category) {
                $sort = trim($category['sort']);
                $name = trim($category['name']);
                $text = trim($category['text']);
                $advanced_mode = isset($category['advanced_mode']) ? intval($category['advanced_mode']) : 0;
                if (empty($name)) {
                    continue;
                }
                // 显式复用最小空号：删除中间分类后也能回收前面的 id，不再往后叠加
                $nextId = wk_next_fenlei_id($DB);
                $sql = "INSERT INTO qingka_wangke_fenlei (id, sort, name, text, status, pinned, advanced_mode, time) VALUES (?, ?, ?, ?, '1', '0', ?, NOW())";
                $params = [$nextId, $sort, $name, $text, $advanced_mode];
                $stmt = $DB->prepare_query($sql, $params);
                if (!$stmt) {
                    $success = false;
                } else {
                    $insertedCount++;
                }
            }
            if ($success) {
                if ($insertedCount > 0) {
                    jsonReturn(1, "添加成功");
                } else {
                    jsonReturn(-1, "没有有效的分类数据");
                }
            } else {
                jsonReturn(-1, "部分或全部添加失败");
            }
        } elseif ($active == '2') {
            $id = trim($data['id']);
            $sort = trim($data['sort']);
            $name = trim($data['name']);
            $text = trim($data['text']);
            $status = trim($data['status']);
            $pinned = isset($data['pinned']) ? trim($data['pinned']) : '0';
            $advanced_mode = isset($data['advanced_mode']) ? intval($data['advanced_mode']) : 0;
            $sql = "UPDATE qingka_wangke_fenlei SET `sort`=?, `name`=?, `text`=?, `status`=?, `pinned`=?, `advanced_mode`=? WHERE id=?";
            $params = [$sort, $name, $text, $status, $pinned, $advanced_mode, $id];
            $stmt = $DB->prepare_query($sql, $params);
            if ($stmt) {
                jsonReturn(1, "修改成功");
            } else {
                jsonReturn(-1, "修改失败");
            }
        } else {
            jsonReturn(-1, "不知道你在干什么");
        }
        break;
    case 'fl_max_sort':
        if ($userrow['uid'] != '1') {
                
            exit(json_encode(['code' => -1, 'msg' => "滚！"]));
        }
        $sql = "SELECT COALESCE(MAX(sort), 0) as max_sort FROM qingka_wangke_fenlei";
        $stmt = $DB->prepare_query($sql);
        if ($stmt) {
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $max_sort = intval($row['max_sort']);
            $next_sort = $max_sort + 1;
            $data = array("code" => 1, "msg" => "获取成功", "data" => $next_sort);
            exit(json_encode($data));
        } else {
            exit(json_encode(['code' => -1, 'msg' => "数据库查询失败"]));
        }
        break;
    case 'fl_del':
        $id = $_POST['id'];
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "无权限");
        }
        $sql = "DELETE FROM qingka_wangke_fenlei WHERE id=?";
        $params = [$id];
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt) {
            wk_reset_fenlei_auto_increment($DB);
            jsonReturn(1, "删除成功");
        } else {
            jsonReturn(-1, "删除失败");
        }
        break;
    case 'fl_replace':
        $searchText = trim($_POST['searchText']);
        $replaceText = trim($_POST['replaceText']);
        // 可以为空，空则删除
        $replaceNameField = $_POST['replaceNameField'] == 'true';
        $replaceTextField = $_POST['replaceTextField'] == 'true';
        if ($userrow['uid'] != '1') {
            jsonReturn(-1, "无权限");
        }
        if (empty($searchText)) {
            jsonReturn(-1, "查找关键词不能为空");
        }
        $updatedCount = 0;
        $errors = [];
        $action = empty($replaceText) ? '删除' : '替换';
        // 获取所有分类
        $sql = "SELECT id, name, text FROM qingka_wangke_fenlei";
        $result = $DB->query($sql);
        while ($row = $DB->fetch($result)) {
            $id = $row['id'];
            $name = $row['name'];
            $text = $row['text'];
            $newName = $name;
            $newText = $text;
            $needUpdate = false;
            // 替换/删除分类名称
            if ($replaceNameField && strpos($name, $searchText) !== false) {
                $newName = str_replace($searchText, $replaceText, $name);
                $needUpdate = true;
            }
            // 替换/删除分类介绍
            if ($replaceTextField && strpos($text, $searchText) !== false) {
                $newText = str_replace($searchText, $replaceText, $text);
                $needUpdate = true;
            }
            // 如果有变化，更新数据库
            if ($needUpdate) {
                $updateSql = "UPDATE qingka_wangke_fenlei SET name=?, text=? WHERE id=?";
                $updateParams = [$newName, $newText, $id];
                $updateStmt = $DB->prepare_query($updateSql, $updateParams);
                if ($updateStmt) {
                    $updatedCount++;
                } else {
                    $errors[] = "ID {$id} 更新失败";
                }
            }
        }
        if ($updatedCount > 0) {
            $message = "成功{$action} {$updatedCount} 个分类的关键词";
            if (!empty($errors)) {
                $message .= "，但有 " . count($errors) . " 个分类更新失败";
            }
            jsonReturn(1, $message);
        } else {
            jsonReturn(-1, "没有找到匹配的关键词或更新失败");
        }
        break;
    //商品管理模块
    case 'classlist':
        $page = trim(strip_tags(daddslashes($_POST['page'])));
        $keyword = trim(strip_tags(daddslashes($_POST['keyword'])));
        $fenlei = trim(strip_tags(daddslashes($_POST['fenlei'])));
        $huoyuan = trim(strip_tags(daddslashes($_POST['huoyuan'])));
        $shangjiastatus = trim(strip_tags(daddslashes($_POST['shangjiastatus'])));
        $pagesize = 100;
        $pageu = ($page - 1) * $pagesize;
        //当前界面
        $where = [];
        if (!empty($keyword)) {
            $where[] = "name LIKE '%{$keyword}%'";
        }
        if (!empty($fenlei)) {
            $where[] = "fenlei = '{$fenlei}'";
        }
        if (!empty($huoyuan)) {
            $where[] = "docking = '{$huoyuan}'";
        }
        if ($shangjiastatus !== '') {
            $where[] = "status = '{$shangjiastatus}'";
        }
        $where = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $count1 = $DB->count("SELECT COUNT(*) FROM qingka_wangke_class {$where}");
        $last_page = ceil($count1 / $pagesize);
        //取最大页数
        if ($userrow['uid'] == '1') {
            $a = $DB->query("SELECT * FROM qingka_wangke_class {$where} LIMIT {$pageu}, {$pagesize}");
            while ($row = $DB->fetch($a)) {
                $c = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$row['queryplat']}'");
                $d = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$row['docking']}'");
                $row['cx_name'] = $c['name'];
                $row['add_name'] = $d['name'];
                if ($row['queryplat'] == '0') {
                    $row['cx_name'] = '自营';
                }
                if ($row['docking'] == '0') {
                    $row['add_name'] = '自营';
                }
                $row['newPrice'] = $row['price'];
                $row['newSort'] = $row['sort'];
                $data[] = $row;
            }
            foreach ($data as $key => $rows) {
                $sort[$key] = $rows['sort'];
                $cid[$key] = $rows['cid'];
                $name[$key] = $rows['name'];
                $getnoun[$key] = $rows['getnoun'];
                $noun[$key] = $rows['noun'];
                $price[$key] = $rows['price'];
                $queryplat[$key] = $rows['queryplat'];
                $yunsuan[$key] = $rows['yunsuan'];
                $content[$key] = $rows['content'];
                $addtime[$key] = $rows['addtime'];
                $status[$key] = $rows['status'];
                $cx_names[$key] = $rows['cx_names'];
                $add_name[$key] = $rows['add_name'];
            }
            array_multisort($sort, SORT_ASC, $cid, SORT_DESC, $data);
            $data = array('code' => 1, 'data' => $data, "current_page" => (int) $page, "last_page" => $last_page);
            exit(json_encode($data));
        } else {
            exit('{"code":-2,"msg":"你在干啥"}');
        }
        break;
    case 'deleteclass':
        $cid = intval($_POST['cid']);
        if ($userrow['uid'] == 1) {
            $sql = "DELETE FROM qingka_wangke_class WHERE cid = ?";
            $result = $DB->prepare_query($sql, [$cid]);
            if ($result) {
                wk_reset_class_auto_increment($DB);
                exit('{"code":1,"msg":"操作成功"}');
            } else {
                exit('{"code":-1,"msg":"操作失败"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'batchdeleteclass':
        if ($userrow['uid'] == 1) {
            $cids = wk_parse_array_param(isset($_POST['cids']) ? $_POST['cids'] : null, 'int');
            if (is_array($cids) && count($cids) > 0) {
                foreach ($cids as $cid) {
                    $sql = "DELETE FROM qingka_wangke_class WHERE cid = ?";
                    $DB->prepare_query($sql, [$cid]);
                }
                wk_reset_class_auto_increment($DB);
                exit('{"code":1,"msg":"操作成功"}');
            } else {
                exit('{"code":-1,"msg":"无效的参数"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'batchmoveclass':
        if ($userrow['uid'] == 1) {
            $cids = wk_parse_array_param(isset($_POST['cids']) ? $_POST['cids'] : null, 'int');
            if (is_array($cids) && count($cids) > 0 && isset($_POST['targetCategory'])) {
                $targetCategory = trim($_POST['targetCategory']);
                
                // 验证目标分类是否存在（如果不为空）
                if ($targetCategory !== '') {
                    $checkSql = "SELECT id FROM qingka_wangke_fenlei WHERE id = ?";
                    $checkResult = $DB->prepare_query($checkSql, [$targetCategory]);
                    if (!$checkResult) {
                        exit('{"code":-1,"msg":"目标分类不存在"}');
                    }
                }
                
                // 批量更新商品分类
                foreach ($cids as $cid) {
                    $sql = "UPDATE qingka_wangke_class SET fenlei = ? WHERE cid = ?";
                    $DB->prepare_query($sql, [$targetCategory, $cid]);
                }
                exit('{"code":1,"msg":"批量移动成功，共移动了' . count($cids) . '个商品"}');
            } else {
                exit('{"code":-1,"msg":"无效的参数"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'batchdeletecategorygoods':
        if ($userrow['uid'] == 1) {
            $category = isset($_POST['category']) ? intval($_POST['category']) : 0;
            if ($category <= 0) {
                exit('{"code":-1,"msg":"请选择要清空的分类"}');
            }
            $check = $DB->get_row("SELECT id,name FROM qingka_wangke_fenlei WHERE id='{$category}' LIMIT 1");
            if (!$check) {
                exit('{"code":-1,"msg":"分类不存在"}');
            }
            $count = $DB->count("SELECT COUNT(*) FROM qingka_wangke_class WHERE fenlei='{$category}'");
            $sql = "DELETE FROM qingka_wangke_class WHERE fenlei = ?";
            $result = $DB->prepare_query($sql, [$category]);
            if ($result !== false) {
                wk_reset_class_auto_increment($DB);
                exit('{"code":1,"msg":"已删除' . $count . '个商品"}');
            } else {
                exit('{"code":-1,"msg":"操作失败"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'batchupdatestatus':
        $status = $_POST['status'];
        if ($userrow['uid'] == 1) {
            $cids = wk_parse_array_param(isset($_POST['cids']) ? $_POST['cids'] : null, 'int');
            if (is_array($cids) && count($cids) > 0) {
                foreach ($cids as $cid) {
                    $sql = "UPDATE qingka_wangke_class SET status = ? WHERE cid = ?";
                    $DB->prepare_query($sql, [$status, $cid]);
                }
                exit('{"code":1,"msg":"操作成功"}');
            } else {
                exit('{"code":-1,"msg":"无效的参数"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'batchupdatepricesort':
        if ($userrow['uid'] == 1) {
            $updates = wk_parse_array_param(isset($_POST['updates']) ? $_POST['updates'] : null, 'array');
            if (is_array($updates) && count($updates) > 0) {
                foreach ($updates as $update) {
                    $cid = intval($update['cid']);
                    $newName = isset($update['newName']) ? trim($update['newName']) : '';
                    $newPrice = isset($update['newPrice']) ? floatval($update['newPrice']) : 0;
                    $newSort = isset($update['newSort']) ? intval($update['newSort']) : 0;
                    $newQueryPlat = $update['newQueryPlat'] ?? '';
                    $newDocking = $update['newDocking'] ?? '';
                    $newQueryInterface = isset($update['newQueryInterface']) ? trim($update['newQueryInterface']) : '0';
                    $newDockingInterface = isset($update['newDockingInterface']) ? trim($update['newDockingInterface']) : '0';
                    // 修复：批量「应用」原来漏了 content（商品说明），导致前端改的说明被丢弃
                    $newDescription = isset($update['newDescription']) ? (string)$update['newDescription'] : null;
                    if ($newQueryInterface === '') $newQueryInterface = '0';
                    if ($newDockingInterface === '') $newDockingInterface = '0';
                    if ($newDescription !== null) {
                        $sql = "UPDATE qingka_wangke_class SET name = ?, price = ?, sort = ?, getnoun = ?, noun = ?, queryplat = ?, docking = ?, content = ? WHERE cid = ?";
                        $params = [$newName, $newPrice, $newSort, $newQueryPlat, $newDocking, $newQueryInterface, $newDockingInterface, $newDescription, $cid];
                    } else {
                        $sql = "UPDATE qingka_wangke_class SET name = ?, price = ?, sort = ?, getnoun = ?, noun = ?, queryplat = ?, docking = ? WHERE cid = ?";
                        $params = [$newName, $newPrice, $newSort, $newQueryPlat, $newDocking, $newQueryInterface, $newDockingInterface, $cid];
                    }
                    $DB->prepare_query($sql, $params);
                }
                echo '{"code":1,"msg":"操作成功"}';
            } else {
                echo '{"code":-1,"msg":"无效的参数"}';
            }
        } else {
            echo '{"code":-2,"msg":"无权限"}';
        }
        break;
    case 'singleupdateclass':
        if ($userrow['uid'] != 1) {
            jsonReturn(-2, "无权限");
            break;
        }
        $cid = intval($_POST['cid'] ?? 0);
        if ($cid <= 0) {
            jsonReturn(-1, "参数无效");
            break;
        }
        $newName = trim($_POST['newName'] ?? '');
        $newPrice = isset($_POST['newPrice']) ? floatval($_POST['newPrice']) : 0;
        $newSort = isset($_POST['newSort']) ? intval($_POST['newSort']) : 0;
        $newQueryPlat = trim($_POST['newQueryPlat'] ?? '');
        $newDocking = trim($_POST['newDocking'] ?? '');
        $newQueryInterface = trim($_POST['newQueryInterface'] ?? '0');
        $newDockingInterface = trim($_POST['newDockingInterface'] ?? '0');
        $newDescription = trim($_POST['newDescription'] ?? '');
        if ($newQueryInterface === '') $newQueryInterface = '0';
        if ($newDockingInterface === '') $newDockingInterface = '0';
        $sql = "UPDATE qingka_wangke_class SET name = ?, price = ?, sort = ?, getnoun = ?, noun = ?, queryplat = ?, docking = ?, content = ? WHERE cid = ?";
        $params = [$newName, $newPrice, $newSort, $newQueryPlat, $newDocking, $newQueryInterface, $newDockingInterface, $newDescription, $cid];
        $result = $DB->prepare_query($sql, $params);
        if ($result) {
            jsonReturn(1, "保存成功");
        } else {
            jsonReturn(-1, "保存失败，请重试");
        }
        break;
    case 'upclass':
        parse_str($_POST['data'], $row);
        if ($userrow['uid'] == 1) {
            if ($row['action'] == 'add') {
                $sql = "INSERT INTO qingka_wangke_class (sort, name, getnoun, noun, price, queryplat, docking, content, addtime, status, fenlei) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $params = [$row['sort'], $row['name'], $row['getnoun'], $row['noun'], $row['price'], $row['queryplat'], $row['docking'], $row['content'], $date, $row['status'], $row['fenlei']];
                $DB->prepare_query($sql, $params);
                exit('{"code":1,"msg":"操作成功"}');
            } else {
                $sql = "UPDATE qingka_wangke_class SET sort = ?, name = ?, getnoun = ?, noun = ?, price = ?, queryplat = ?, docking = ?, yunsuan = ?, content = ?, status = ?, fenlei = ? WHERE cid = ?";
                $params = [$row['sort'], $row['name'], $row['getnoun'], $row['noun'], $row['price'], $row['queryplat'], $row['docking'], $row['yunsuan'], $row['content'], $row['status'], $row['fenlei'], $row['cid']];
                $DB->prepare_query($sql, $params);
                exit('{"code":1,"msg":"操作成功"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    //一键对接模块
    case 'updatekeywords':
        if ($userrow['uid'] == 1) {
            $oldKeyword = $_POST['oldKeyword'];
            $newKeyword = $_POST['newKeyword'];
            $effectScope = $_POST['effectScope'];
            $scopeId = $_POST['scopeId'];
            $where = "1";
            if ($effectScope == 'category') {
                $where = "`fenlei` = ?";
                $params = [$scopeId];
            } elseif ($effectScope == 'docking') {
                $where = "`docking` = ?";
                $params = [$scopeId];
            } else {
                $params = [];
            }
            $sql = "UPDATE `qingka_wangke_class` SET `name` = REPLACE(`name`, ?, ?) WHERE {$where}";
            $params = array_merge([$oldKeyword, $newKeyword], $params);
            $stmt = $DB->prepare_query($sql, $params);
            $result = $stmt !== false;
            $stmt->close();
            if ($result) {
                echo json_encode(['code' => 1, 'msg' => '关键词替换成功']);
            } else {
                echo json_encode(['code' => 0, 'msg' => '关键词替换失败']);
            }
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'addprefix':
        if ($userrow['uid'] == 1) {
            $prefix = $_POST['prefix'];
            $prefixEffectScope = $_POST['prefixEffectScope'];
            $prefixScopeId = $_POST['prefixScopeId'];
            $where = "1";
            if ($prefixEffectScope == 'category') {
                $where = "`fenlei` = ?";
                $params = [$prefixScopeId];
            } elseif ($prefixEffectScope == 'docking') {
                $where = "`docking` = ?";
                $params = [$prefixScopeId];
            } else {
                $params = [];
            }
            $sql = "UPDATE `qingka_wangke_class` SET `name` = CONCAT(?, `name`) WHERE {$where}";
            array_unshift($params, $prefix);
            $stmt = $DB->prepare_query($sql, $params);
            $result = $stmt !== false;
            $stmt->close();
            if ($result) {
                echo json_encode(['code' => 1, 'msg' => '前缀添加成功']);
            } else {
                echo json_encode(['code' => 0, 'msg' => '前缀添加失败']);
            }
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'checkbalance':
        if ($userrow['uid'] == 1) {
            $hid = intval($_POST['hid']);
            if (!$hid) {
                jsonReturn(0, '请选择货源');
            }
            $row = $DB->get_row("SELECT * FROM `qingka_wangke_huoyuan` WHERE hid = '{$hid}' LIMIT 1");
            if (!$row) {
                jsonReturn(0, '未找到该货源');
            }
            $url = $row['url'];
            $user = $row['user'];
            $pass = $row['pass'];
            $name = $row['name'];
            $er_url = $url . "/api.php?act=getmoney";
            $data = array("uid" => $user, "key" => $pass);
            $result = get_url($er_url, $data);
            $result_array = json_decode($result, true);
            if (isset($result_array['money'])) {
                $balance = $result_array['money'];
                $message = "{$balance}";
                //$DB->query("UPDATE qingka_wangke_huoyuan SET money='{$balance}' WHERE hid='{$hid}'");
                jsonReturn(1, $message);
            } else {
                jsonReturn(0, '查询余额失败');
            }
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'checkdeployedcount':
        if ($userrow['uid'] == 1) {
            $hid = intval($_POST['hid']);
            if (!$hid) {
                jsonReturn(0, '请选择货源');
            }
            $count1 = $DB->count("select count(*) from qingka_wangke_class where docking = '{$hid}' ");
            $message = "{$count1}";
            jsonReturn(1, $message);
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'fetchAllProducts':
        if ($userrow['uid'] == 1) {
            $hid = intval($_POST['hid']);
            if (!$hid) {
                jsonReturn(0, '请选择货源');
            }
            $a = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$hid}'");
            if (!$a) {
                jsonReturn(-1, "货源信息不存在");
            }
            $data = array("uid" => $a["user"], "key" => $a["pass"]);
            $er_url = "{$a["url"]}/api.php?act=getclass";
            $result = get_url($er_url, $data);
            $result1 = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                jsonReturn(-1, "API 返回数据格式错误或缺失");
            }
            $products = $result1["data"];
            exit(json_encode(['code' => 1, 'products' => $products]));
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'getAllSources':
        if ($userrow['uid'] == 1) {
            $sources = [];
            $a = $DB->query("select * from qingka_wangke_huoyuan");
            while ($row = $DB->fetch($a)) {
                $sources[] = $row;
            }
            exit(json_encode(['code' => 1, 'sources' => $sources]));
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'updateSourcePlatform':
        if ($userrow['uid'] == 1) {
            $hid = intval($_POST['hid']);
            $platform = trim($_POST['platform']);
            if (!$hid) {
                jsonReturn(0, '请选择货源');
            }
            if (!$platform) {
                jsonReturn(0, '请选择平台');
            }
            // 更新货源的平台类型
            $result = $DB->query("UPDATE qingka_wangke_huoyuan SET pt='{$platform}' WHERE hid='{$hid}'");
            if ($result) {
                jsonReturn(1, '货源平台更新成功');
            } else {
                jsonReturn(0, '更新失败');
            }
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'startIntegrationSelected':
        if ($userrow['uid'] == 1) {
            $hid = trim($_POST['hid']);
            $localCategoryId = trim($_POST['localCategoryId']);
            $cids = json_decode($_POST['cids'], true);
            $markupMultiplier = floatval($_POST['markupMultiplier']);
            $multiplyByFive = intval($_POST['multiplyByFive']);
            $skipExisting = intval($_POST['skipExisting']);
            $createNewCategory = intval($_POST['createNewCategory']);
            $newCategoryName = trim($_POST['newCategoryName']);
            $sql = "SELECT * FROM qingka_wangke_huoyuan WHERE hid = ?";
            $a = $DB->prepare_getrow($sql, [$hid]);
            if (!$a) {
                jsonReturn(-1, "货源信息不存在");
            }
            if ($createNewCategory === 1) {
                if (empty($newCategoryName)) {
                    jsonReturn(-1, "请输入新建分类的名称");
                }
                // 显式复用最小空号，避免删除中间分类后 id 一直往后叠加
                $newCategoryId = wk_next_fenlei_id($DB);
                $sql = "INSERT INTO qingka_wangke_fenlei (id, sort, name, status, pinned, time) VALUES (?, '0', ?, '1', '0', NOW())";
                $DB->prepare_query($sql, [$newCategoryId, $newCategoryName]);
                $sql = "SELECT * FROM qingka_wangke_fenlei WHERE id = ? LIMIT 1";
                $b = $DB->prepare_getrow($sql, [$newCategoryId]);
                if (!$b) {
                    jsonReturn(-1, "新建分类失败");
                }
                $localCategoryId = $b['id'];
            } elseif (empty($localCategoryId)) {
                jsonReturn(-1, "请选择上架分类");
            }
            $data = array("uid" => $a["user"], "key" => $a["pass"]);
            $er_url = "{$a["url"]}/api.php?act=getclass";
            $result = get_url($er_url, $data);
            $result1 = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                jsonReturn(-1, "API 返回数据格式错误或缺失");
            }
            $categories = $result1["data"];
            $numItemsInserted = 0;
            $sql = "SELECT MAX(sort) AS max_sort FROM qingka_wangke_class WHERE fenlei = ?";
            $maxSortRow = $DB->prepare_getrow($sql, [$localCategoryId]);
            $maxSort = $maxSortRow ? $maxSortRow['max_sort'] : 0;
            foreach ($categories as $value) {
                if (!in_array($value['cid'], $cids)) {
                    continue;
                }
                switch ($multiplyByFive) {
                    case 2:
                        $price = $value['price'] * $markupMultiplier * 5;
                        break;
                    case 1:
                        $price = $value['price'] * $markupMultiplier;
                        break;
                    case 0:
                        $price = $value['price'] + $markupMultiplier;
                        break;
                    default:
                        $price = $value['price'];
                        break;
                }
                if ($skipExisting) {
                    $sql = "SELECT * FROM qingka_wangke_class WHERE docking = ? AND noun = ?";
                    $existingProduct = $DB->prepare_getrow($sql, [$hid, $value['cid']]);
                    if ($existingProduct) {
                        continue;
                    }
                }
                $sort = $maxSort + 1;
                $upConfig = isset($value['config']) ? (is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE)) : '';
                $upRemarks = isset($value['remarks']) ? (is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE)) : '';
                $sql = "INSERT INTO qingka_wangke_class (name, getnoun, noun, fenlei, queryplat, docking, price, sort, content, config, remarks, addtime, status)\r\n                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), '1')";
                $DB->prepare_query($sql, [$value['name'], $value['cid'], $value['cid'], $localCategoryId, $hid, $hid, $price, $sort, $value['content'], $upConfig, $upRemarks]);
                $maxSort++;
                $numItemsInserted++;
            }
            jsonReturn(1, "本次对接上架了{$numItemsInserted}个商品");
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'startintegration':
        if ($userrow['uid'] == 1) {
            $hid = trim(strip_tags(daddslashes($_POST['hid'])));
            $upstreamCategoryId = trim(strip_tags(daddslashes($_POST['upstreamCategoryId'])));
            $localCategoryId = trim(strip_tags(daddslashes($_POST['localCategoryId'])));
            $markupMultiplier = trim(strip_tags(daddslashes($_POST['markupMultiplier'])));
            $multiplyByFive = (int) daddslashes($_POST['multiplyByFive']);
            $skipExisting = (int) daddslashes($_POST['skipExisting']);
            $createNewCategory = intval($_POST['createNewCategory']);
            $newCategoryName = trim($_POST['newCategoryName']);
            $sql = "SELECT * FROM qingka_wangke_huoyuan WHERE hid = ?";
            $a = $DB->prepare_getrow($sql, [$hid]);
            if (!$a) {
                jsonReturn(-1, "货源信息不存在");
            }
            if ($createNewCategory === 1) {
                if (empty($newCategoryName)) {
                    jsonReturn(-1, "请输入新建分类的名称");
                }
                // 显式复用最小空号，避免删除中间分类后 id 一直往后叠加
                $newCategoryId = wk_next_fenlei_id($DB);
                $sql = "INSERT INTO qingka_wangke_fenlei (id, sort, name, status, pinned, time) VALUES (?, '0', ?, '1', '0', NOW())";
                $DB->prepare_query($sql, [$newCategoryId, $newCategoryName]);
                $sql = "SELECT * FROM qingka_wangke_fenlei WHERE id = ? LIMIT 1";
                $b = $DB->prepare_getrow($sql, [$newCategoryId]);
                if (!$b) {
                    jsonReturn(-1, "新建分类失败");
                }
                $localCategoryId = $b['id'];
            } elseif (empty($localCategoryId)) {
                jsonReturn(-1, "请选择上架分类");
            }
            $data = array("uid" => $a["user"], "key" => $a["pass"]);
            $er_url = "{$a["url"]}/api.php?act=getclass";
            $result = get_url($er_url, $data);
            $result1 = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                jsonReturn(-1, "API 返回数据格式错误或缺失");
            }
            $categories = $result1["data"];
            $numItemsInserted = 0;
            $maxSortRow = $DB->get_row("SELECT MAX(sort) AS max_sort FROM qingka_wangke_class WHERE fenlei='{$localCategoryId}'");
            $maxSort = $maxSortRow ? $maxSortRow['max_sort'] : 0;
            foreach ($categories as $value) {
                if ($upstreamCategoryId !== 'all' && $value['fenlei'] != $upstreamCategoryId) {
                    continue;
                }
                switch ($multiplyByFive) {
                    case 2:
                        $price = $value['price'] * $markupMultiplier * 5;
                        break;
                    case 1:
                        $price = $value['price'] * $markupMultiplier;
                        break;
                    case 0:
                        $price = $value['price'] + $markupMultiplier;
                        break;
                    default:
                        $price = $value['price'];
                        break;
                }
                if ($skipExisting) {
                    $existingProduct = $DB->get_row("SELECT * FROM qingka_wangke_class WHERE docking='{$hid}' AND noun='{$value['cid']}'");
                    if ($existingProduct) {
                        continue;
                    }
                }
                $sort = $maxSort + 1;
                $upConfig = isset($value['config']) ? (is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE)) : '';
                $upRemarks = isset($value['remarks']) ? (is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE)) : '';
                $DB->query("INSERT INTO qingka_wangke_class (name, getnoun, noun, fenlei, queryplat, docking, price, sort, content, config, remarks, addtime, status)\r\n                        VALUES ('{$value['name']}', '{$value['cid']}', '{$value['cid']}', '{$localCategoryId}', '{$hid}', '{$hid}', '{$price}', '{$sort}', '{$value['content']}', '{$DB->escape($upConfig)}', '{$DB->escape($upRemarks)}', NOW(), '1')");
                $maxSort++;
                $numItemsInserted++;
            }
            jsonReturn(1, "本次对接上架了{$numItemsInserted}个商品");
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'deleteDuplicates':
        if ($userrow['uid'] == 1) {
            $scope = $_POST['scope'];
            $scopeId = $_POST['scopeId'];
            $strategy = $_POST['strategy'];
            $where = '';
            $params = [];
            if ($scope == 'category') {
                $where = "AND t1.fenlei = ?";
                $params = [$scopeId];
            } elseif ($scope == 'docking') {
                $where = "AND t1.docking = ?";
                $params = [$scopeId];
            }
            if ($strategy == 'delall') {
                // 删除分类内所有商品
                $sql = "DELETE t1 FROM qingka_wangke_class t1 \r\n                        WHERE 1=1 {$where}";
                $result = $DB->prepare_query($sql, $params);
            } else {
                // 原有的删除重复逻辑
                $order = $strategy == 'keep_larger' ? 't1.cid < t2.cid' : 't1.cid > t2.cid';
                $sql = "DELETE t1 FROM qingka_wangke_class t1\r\n                        JOIN qingka_wangke_class t2\r\n                        ON t1.noun = t2.noun AND t1.docking = t2.docking AND t1.fenlei = t2.fenlei {$where}\r\n                        WHERE {$order}";
                $result = $DB->prepare_query($sql, $params);
            }
            if ($result) {
                echo json_encode(['code' => 1, 'msg' => '操作成功']);
            } else {
                echo json_encode(['code' => 0, 'msg' => '操作失败']);
            }
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;
    case 'updateprice_meta':
        if ($userrow['uid'] == 1) {
            $hid = trim($_POST['hid'] ?? '');
            if ($hid === '') {
                jsonReturn(-1, '请选择货源');
            }

            $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=?", [$hid]);
            if (!$a) {
                jsonReturn(-1, "货源信息不存在");
            }

            $data = ["uid" => $a["user"], "key" => $a["pass"]];
            $er_url = "{$a["url"]}/api.php?act=getclass";
            $result = get_url($er_url, $data);
            $result1 = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                jsonReturn(-1, "API 返回数据格式错误或缺失");
            }

            $upstreamItems = $result1["data"];
            $cidToUpFenlei = [];
            $upFenleiCounts = [];
            foreach ($upstreamItems as $it) {
                $cid = (string)($it['cid'] ?? '');
                $fenlei = (string)($it['fenlei'] ?? '');
                if ($cid !== '' && $fenlei !== '') {
                    $cidToUpFenlei[$cid] = $fenlei;
                }
                if ($fenlei !== '') {
                    $upFenleiCounts[$fenlei] = ($upFenleiCounts[$fenlei] ?? 0) + 1;
                }
            }

            $options = [];
            $options[] = ['value' => 'all', 'label' => '全部更新'];

            // 本地分类 -> 上游分类 自动对应
            $localGroups = $DB->query("SELECT fenlei, COUNT(*) AS cnt FROM qingka_wangke_class WHERE docking='{$hid}' GROUP BY fenlei ORDER BY cnt DESC");
            while ($g = $DB->fetch($localGroups)) {
                $localFenlei = (string)($g['fenlei'] ?? '');
                if ($localFenlei === '') continue;
                $localNameRow = $DB->prepare_getrow("SELECT name FROM qingka_wangke_fenlei WHERE id=?", [$localFenlei]);
                $localName = $localNameRow ? (string)$localNameRow['name'] : '';

                $rows = $DB->query("SELECT noun FROM qingka_wangke_class WHERE docking='{$hid}' AND fenlei='{$localFenlei}' LIMIT 500");
                $score = [];
                while ($r = $DB->fetch($rows)) {
                    $cid = (string)($r['noun'] ?? '');
                    if ($cid === '') continue;
                    $upFenlei = $cidToUpFenlei[$cid] ?? '';
                    if ($upFenlei === '') continue;
                    $score[$upFenlei] = ($score[$upFenlei] ?? 0) + 1;
                }
                arsort($score);
                $bestUp = '';
                foreach ($score as $k => $v) { $bestUp = (string)$k; break; }

                if ($bestUp !== '') {
                    $label = '本地: ' . $localFenlei;
                    if ($localName !== '') $label .= ' ' . $localName;
                    $label .= ' -> 上游: ' . $bestUp;
                    $options[] = ['value' => $bestUp, 'label' => $label, 'local_fenlei' => $localFenlei, 'local_name' => $localName];
                }
            }

            // 补齐上游分类（避免没有本地映射时没得选）
            foreach ($upFenleiCounts as $upFenlei => $cnt) {
                $exists = false;
                foreach ($options as $op) {
                    if ((string)$op['value'] === (string)$upFenlei) { $exists = true; break; }
                }
                if (!$exists) {
                    $options[] = ['value' => (string)$upFenlei, 'label' => '上游分类: ' . (string)$upFenlei];
                }
            }

            exit(json_encode(['code' => 1, 'msg' => 'ok', 'options' => $options], JSON_UNESCAPED_UNICODE));
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;

    case 'updateprice_step':
        if ($userrow['uid'] == 1) {
            $hid = trim($_POST['hid'] ?? '');
            $upstreamCategoryId = trim($_POST['upstreamCategoryId'] ?? '');
            $priceRatio = $_POST['priceRatio'] ?? '';
            $multiplyByFive = (string)($_POST['multiplyByFive'] ?? '2');
            $batchSize = intval($_POST['batchSize'] ?? 50);
            if ($batchSize <= 0) $batchSize = 50;
            if ($batchSize > 200) $batchSize = 200;
            $offset = intval($_POST['offset'] ?? 0);
            if ($offset < 0) $offset = 0;
            $token = trim($_POST['token'] ?? '');

            if ($hid === '') {
                jsonReturn(-1, '请选择货源');
            }

            $cacheDir = sys_get_temp_dir();
            $cacheFile = '';
            $payload = null;

            if ($token !== '') {
                $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . 'iwk_updateprice_' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $token) . '.json';
                if (file_exists($cacheFile)) {
                    $payload = json_decode(@file_get_contents($cacheFile), true);
                    if (!is_array($payload)) $payload = null;
                }
            }

            if (!$payload) {
                // 初始化任务：拉取上游商品列表并缓存，避免每步都请求上游
                $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=?", [$hid]);
                if (!$a) {
                    jsonReturn(-1, "货源信息不存在");
                }
                $data = ["uid" => $a["user"], "key" => $a["pass"]];
                $er_url = "{$a["url"]}/api.php?act=getclass";
                $result = get_url($er_url, $data);
                $result1 = json_decode($result, true);
                if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                    jsonReturn(-1, "API 返回数据格式错误或缺失");
                }
                $items = $result1["data"];

                // 如果 multiplyByFive=5，先全量下架（与原 updateprice 一致）
                if ($multiplyByFive === '5') {
                    $DB->prepare_query("UPDATE qingka_wangke_class SET status=0 WHERE docking=?", [$hid]);
                }

                // 只缓存本地已存在的商品（避免无意义循环）
                $existsRows = $DB->query("SELECT noun FROM qingka_wangke_class WHERE docking='{$hid}'");
                $existsMap = [];
                while ($r = $DB->fetch($existsRows)) {
                    $cid = (string)($r['noun'] ?? '');
                    if ($cid !== '') $existsMap[$cid] = 1;
                }

                $filtered = [];
                foreach ($items as $it) {
                    $cid = (string)($it['cid'] ?? '');
                    if ($cid === '' || !isset($existsMap[$cid])) continue;
                    if ($upstreamCategoryId !== '' && $upstreamCategoryId !== 'all') {
                        if ((string)($it['fenlei'] ?? '') !== (string)$upstreamCategoryId) continue;
                    }
                    $filtered[] = $it;
                }

                $token = 't' . uniqid('', true);
                $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . 'iwk_updateprice_' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $token) . '.json';
                $payload = [
                    'hid' => $hid,
                    'upstreamCategoryId' => $upstreamCategoryId,
                    'priceRatio' => $priceRatio,
                    'multiplyByFive' => $multiplyByFive,
                    'items' => $filtered,
                    'total' => count($filtered),
                    'updated' => 0,
                    'started_at' => time()
                ];
                @file_put_contents($cacheFile, json_encode($payload, JSON_UNESCAPED_UNICODE));
                $offset = 0;
            }

            // 基础校验：避免 token 被串用
            if ((string)($payload['hid'] ?? '') !== (string)$hid) {
                jsonReturn(-1, '任务 token 无效，请重新开始');
            }

            $items = $payload['items'] ?? [];
            $total = intval($payload['total'] ?? (is_array($items) ? count($items) : 0));
            if (!is_array($items)) $items = [];

            $end = min($offset + $batchSize, $total);
            $lines = [];
            $updatedNow = 0;

            for ($i = $offset; $i < $end; $i++) {
                $value = $items[$i] ?? null;
                if (!is_array($value)) continue;

                $cid = (string)($value['cid'] ?? '');
                if ($cid === '') continue;

                // 计算价格
                $basePrice = $value['price'] ?? 0;
                $ratio = is_numeric($payload['priceRatio'] ?? null) ? floatval($payload['priceRatio']) : floatval($priceRatio);
                $price = $basePrice;
                switch ((string)($payload['multiplyByFive'] ?? $multiplyByFive)) {
                    case '2':
                        $price = $basePrice * $ratio * 5;
                        break;
                    case '1':
                        $price = $basePrice * $ratio;
                        break;
                    case '0':
                        $price = $basePrice + $ratio;
                        break;
                    default:
                        $price = $basePrice;
                        break;
                }

                $existingProduct = $DB->prepare_getrow("SELECT cid FROM qingka_wangke_class WHERE docking=? AND noun=?", [$hid, $cid]);
                if (!$existingProduct) {
                    $lines[] = "CID {$cid} 跳过(本地不存在)";
                    continue;
                }

                $updateFields = [];
                $mode = (string)($payload['multiplyByFive'] ?? $multiplyByFive);
                if ($mode !== '3' && $mode !== '4' && $mode !== '5') {
                    $updateFields['price'] = $price;
                }
                if ($mode === '3' || $mode === '4') {
                    $updateFields['content'] = $value['content'] ?? '';
                }
                if ($mode === '4') {
                    $updateFields['name'] = $value['name'] ?? '';
                }
                if ($mode === '5') {
                    $updateFields['status'] = 1;
                }
                if (array_key_exists('config', $value)) {
                    $updateFields['config'] = is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE);
                }
                if (array_key_exists('remarks', $value)) {
                    $updateFields['remarks'] = is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE);
                }

                $updateParams = [];
                $updates = [];
                foreach ($updateFields as $k => $v) {
                    $updates[] = "{$k}=?";
                    $updateParams[] = $v;
                }
                if (!count($updates)) {
                    $lines[] = "CID {$cid} 跳过(无更新字段)";
                    continue;
                }

                $updateQuery = "UPDATE qingka_wangke_class SET " . implode(", ", $updates) . " WHERE docking=? AND noun=?";
                $updateParams[] = $hid;
                $updateParams[] = $cid;
                $DB->prepare_query($updateQuery, $updateParams);

                $updatedNow++;
                $lines[] = "CID {$cid} 已更新";
            }

            $payload['updated'] = intval($payload['updated'] ?? 0) + $updatedNow;
            @file_put_contents($cacheFile, json_encode($payload, JSON_UNESCAPED_UNICODE));

            $done = ($end >= $total) ? 1 : 0;
            if ($done == 1) {
                @unlink($cacheFile);
            }

            exit(json_encode([
                'code' => 1,
                'msg' => 'ok',
                'data' => [
                    'token' => $token,
                    'offset' => $end,
                    'batchSize' => $batchSize,
                    'total' => $total,
                    'updated' => intval($payload['updated'] ?? 0),
                    'done' => $done,
                    'lines' => $lines
                ]
            ], JSON_UNESCAPED_UNICODE));
        } else {
            exit('{"code":-1,"msg":"无权限"}');
        }
        break;

    case 'updateprice':
        if ($userrow['uid'] == 1) {
            $hid = $_POST['hid'];
            $upstreamCategoryId = $_POST['upstreamCategoryId'];
            $priceRatio = $_POST['priceRatio'];
            $multiplyByFive = $_POST['multiplyByFive'];
            $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=?", [$hid]);
            if (!$a) {
                jsonReturn(-1, "货源信息不存在");
            }
            $data = ["uid" => $a["user"], "key" => $a["pass"]];
            $er_url = "{$a["url"]}/api.php?act=getclass";
            $result = get_url($er_url, $data);
            $result1 = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
                jsonReturn(-1, "API 返回数据格式错误或缺失");
            }
            $categories = $result1["data"];
            $numItemsUpdated = 0;
            if ($multiplyByFive == '5') {
                $sql = "UPDATE qingka_wangke_class SET status=0 WHERE docking=?";
                $DB->prepare_query($sql, [$hid]);
            }
            foreach ($categories as $value) {
                if ($upstreamCategoryId && $value['fenlei'] != $upstreamCategoryId) {
                    continue;
                }
                switch ($multiplyByFive) {
                    case '2':
                        $price = $value['price'] * $priceRatio * 5;
                        break;
                    case '1':
                        $price = $value['price'] * $priceRatio;
                        break;
                    case '0':
                        $price = $value['price'] + $priceRatio;
                        break;
                    default:
                        $price = $value['price'];
                        break;
                }
                $existingProduct = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE docking=? AND noun=?", [$hid, $value['cid']]);
                if ($existingProduct) {
                    $updateFields = [];
                    if ($multiplyByFive != '3' && $multiplyByFive != '4' && $multiplyByFive != '5') {
                        $updateFields['price'] = $price;
                    }
                    if ($multiplyByFive == '3' || $multiplyByFive == '4') {
                        $updateFields['content'] = $value['content'];
                    }
                    if ($multiplyByFive == '4') {
                        $updateFields['name'] = $value['name'];
                    }
                    if ($multiplyByFive == '5') {
                        $updateFields['status'] = 1;
                    }
                    if (array_key_exists('config', $value)) {
                        $updateFields['config'] = is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE);
                    }
                    if (array_key_exists('remarks', $value)) {
                        $updateFields['remarks'] = is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE);
                    }
                    $updateParams = [];
                    $updateQuery = "UPDATE qingka_wangke_class SET ";
                    $updates = [];
                    foreach ($updateFields as $key => $val) {
                        $updates[] = "{$key}=?";
                        $updateParams[] = $val;
                    }
                    $updateQuery .= implode(", ", $updates);
                    $updateQuery .= " WHERE docking=? AND noun=?";
                    $updateParams[] = $hid;
                    $updateParams[] = $value['cid'];
                    $DB->prepare_query($updateQuery, $updateParams);
                    $numItemsUpdated++;
                }
            }
            jsonReturn(1, "本次更新了{$numItemsUpdated}个商品的价格或内容");
        }
        break;
}
