<?php
include 'confing/iwkmon.php';
$ckxz = $DB->get_row("select settings,api_ck,api_xd,api_tongbc,api_tongb,api_proportion from qingka_wangke_config");
$redis = new Redis();
$redis->connect("127.0.0.1", "6379");
$redis->select(11);
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;
@header('Content-Type: application/json; charset=UTF-8');
if ($conf['settings'] != 1) {
    exit('{"code":-1,"msg":"API功能已关闭，请联系管理员！"}');
} else {
    switch ($act) {
        case 'getmoney':
            $uid = trim($_POST['uid']);
            $key = trim($_POST['key']);
            $key = md5($key);
            if ($uid == '' || $key == '') {
                exit('{"code":0,"msg":"所有项目不能为空"}');
            }
            if (!ctype_digit($uid)) {
                exit('{"code":0,"msg":"UID 必须是纯数字"}');
            }
            $sql = "SELECT * FROM qingka_wangke_user WHERE uid = ? LIMIT 1";
            $row = $DB->prepare_getrow($sql, [$uid]);
            if (!$row) {
                $result = ["code" => -3, "msg" => "用户不存在"];
                exit(json_encode($result));
            }
            if ($row['key'] == '0') {
                $result = ["code" => -1, "msg" => "你还没有开通接口哦"];
                exit(json_encode($result));
            } elseif ($row['key'] != $key) {
                $result = ["code" => -2, "msg" => "密匙错误"];
                exit(json_encode($result));
            } else {
                $result = ['code' => 1, 'msg' => '查询成功', 'money' => $row['money']];
                exit(json_encode($result));
            }
            break;
        case 'get':
            //订单查询
            $ckmoney = $conf['api_ck'];
            $uid = daddslashes($_POST['uid']);
            $key = daddslashes($_POST['key']);
            $platform = daddslashes($_POST['platform']);
            $school = daddslashes($_POST['school']);
            $user = daddslashes($_POST['user']);
            $pass = daddslashes($_POST['pass']);
            $type = daddslashes($_POST['type']);
            $money = daddslashes($_POST['money']);
            $ck = $DB->prepare_count("SELECT count(id) FROM `qingka_wangke_log` WHERE type='API查课' AND uid=?", [$uid]);
            $xd = $DB->prepare_count("SELECT count(id) FROM `qingka_wangke_log` WHERE type='API添加任务' AND uid=?", [$uid]);
            $xdb = $ck > 0 ? (round($xd / $ck, 4) * 100) : 0;
            $key = md5($key);
            if ($uid == '' || $key == '' || $platform == '' || $school == '' || $user == '' || $pass == '') {
                exit('{"code":0,"msg":"所有项目不能为空"}');
            }
            $row = $DB->prepare_getrow("select * from qingka_wangke_user where uid=? limit 1", [$uid]);
            $rs = $DB->prepare_getrow("select * from qingka_wangke_class where cid=? limit 1 ", [$platform]);
            if ($row['key'] == '0') {
                $result = array("code" => -1, "msg" => "你还没有开通接口哦");
                exit(json_encode($result));
            } elseif ($row['key'] != $key) {
                $result = array("code" => -2, "msg" => "密匙错误");
                exit(json_encode($result));
            } elseif ($row['money'] < $ckmoney) {
                $result = array("code" => -2, "msg" => "余额小于{$ckmoney}禁止调用查课");
                exit(json_encode($result));
            } elseif ($rs['status'] == 0) {
                $result = array("code" => -2, "msg" => "网课已下架禁止查课！");
                exit(json_encode($result));
            } else {
                if ($xdb < $conf['api_proportion']) {
                    $ckkf = $row['money'] - 0;
                    $DB->prepare_query("update qingka_wangke_user set money=? where uid=? ", [$ckkf, $uid]);
                    $rs = $DB->prepare_getrow("select * from qingka_wangke_class where cid=? limit 1 ", [$platform]);
                    $result = getWk($rs['queryplat'], $rs['getnoun'], $school, $user, $pass, $rs['name']);
                    $result['userinfo'] = $school . " " . $user . " " . $pass;
                    wlog($uid, "API查课", "{$rs['name']}-查课信息：{$school} {$user} {$pass}", 0);
                    if ($type == "xiaochu") {
                        $value = '';
                        foreach ($result['data'] as $row) {
                            if ($value == '') {
                                $value = $row['name'];
                            } else {
                                $value = $value . ',' . $row['name'];
                            }
                        }
                        $v[0] = $rs['name'];
                        $v[1] = $user;
                        $v[2] = $pass;
                        $v[3] = $school;
                        $v[4] = $value;
                        $data = array('code' => $result['code'], 'msg' => $result['msg'], 'data' => $v, 'js' => '', 'info' => '昔日之苦，安知异日不在尝之? 共勉');
                        exit(json_encode($data));
                    } else {
                        exit(json_encode($result));
                    }
                } else {
                    $rs = $DB->prepare_getrow("select * from qingka_wangke_class where cid=? limit 1 ", [$platform]);
                    $result = getWk($rs['queryplat'], $rs['getnoun'], $school, $user, $pass, $rs['name']);
                    $result['userinfo'] = $school . " " . $user . " " . $pass;
                    wlog($uid, "API查课", "{$rs['name']}-查课信息：{$school} {$user} {$pass}", 0);
                    if ($type == "xiaochu") {
                        $value = '';
                        foreach ($result['data'] as $row) {
                            if ($value == '') {
                                $value = $row['name'];
                            } else {
                                $value = $value . ',' . $row['name'];
                            }
                        }
                        $v[0] = $rs['name'];
                        $v[1] = $user;
                        $v[2] = $pass;
                        $v[3] = $school;
                        $v[4] = $value;
                        $data = array('code' => $result['code'], 'msg' => $result['msg'], 'data' => $v, 'js' => '', 'info' => '昔日之苦，安知异日不在尝之? 共勉');
                        exit(json_encode($data));
                    } else {
                        exit(json_encode($result));
                    }
                }
            }
            break;
        case 'add':
            $api_price = $conf['api_xd'];
            $uid = daddslashes($_POST['uid']);
            $api_key = daddslashes($_POST['key']);
            $platform_id = daddslashes($_POST['platform']);
            $school = daddslashes($_POST['school']);
            $username = daddslashes($_POST['user']);
            $password = daddslashes($_POST['pass']);
            $course_id = daddslashes($_POST['kcid']);
            $course_name = daddslashes($_POST['kcname']);
            $score = daddslashes($_POST['score']);
            $duration = daddslashes($_POST['shichang']);
            $post_config = isset($_POST['config']) ? trim((string)$_POST['config']) : '';
            $post_city = trim(strip_tags(isset($_POST['city']) ? (string)$_POST['city'] : ''));
            $post_advanced_remarks = trim(strip_tags(isset($_POST['remarks']) ? (string)$_POST['remarks'] : ''));
            $client_ip = real_ip();
            $hashed_key = md5($api_key);
            $date = date('Y-m-d H:i:s');
            // Input validation
            if (empty($uid) || empty($api_key) || empty($platform_id) || empty($school) || empty($username) || empty($password) || empty($course_name)) {
                exit('{"code":-1,"msg":"所有项目不能为空"}');
            }
            // Fetch user and platform data
            $user_data = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
            $platform_data = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1", [$platform_id]);
            // Validate user and platform
            if ($user_data['key'] == '0') {
                exit('{"code":-1,"msg":"你还没有开通接口哦"}');
            }
            if ($user_data['key'] != $hashed_key) {
                exit('{"code":-2,"msg":"密匙错误"}');
            }
            if ($user_data['money'] < $api_price) {
                exit('{"code":-2,"msg":"余额不足"}');
            }
            if ($platform_data['status'] == 0) {
                exit('{"code":-2,"msg":"小老弟，商品都下架了你还下什么单呢！"}');
            }
            // Fetch docking data
            $docking_data = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=? LIMIT 1", [$platform_data['docking']]);
            $miaoshua = isset($platform_data['miaoshua']) ? $platform_data['miaoshua'] : 0;
            // Calculate base price
            $base_price = $platform_data['price'];
            $user_add_price = $user_data['addprice'];
            if ($platform_data['yunsuan'] == '*') {
                $final_price = round($base_price * $user_add_price, 2);
            } elseif ($platform_data['yunsuan'] == '+') {
                $final_price = round($base_price + $user_add_price, 2);
            } else {
                $final_price = round($base_price * $user_add_price, 2);
            }
            $original_price = $final_price;
            // Store original calculated price
            // Calculate special price (mijia)
            $special_price = $final_price;
            $special_price_data = $DB->prepare_getrow("SELECT * FROM qingka_wangke_mijia WHERE uid=? AND cid=?", [$uid, $platform_id]);
            if ($special_price_data) {
                if ($special_price_data['mode'] == 0) {
                    $special_price = round($final_price - $special_price_data['price'], 2);
                } elseif ($special_price_data['mode'] == 1) {
                    $special_price = round(($base_price - $special_price_data['price']) * $user_add_price, 2);
                } elseif ($special_price_data['mode'] == 2) {
                    $special_price = round($special_price_data['price'], 2);
                }
                $special_price = max(0, $special_price);
                // Ensure non-negative price
            }
            // Calculate pledge price (zhiya) - 支持按分类和按商品两种方式
            $pledge_price = $final_price;
            // 优先查找按商品的质押配置
            $pledge_data = $DB->prepare_getrow("SELECT zr.*, zc.discount_rate, zc.discount_type, zc.type
        FROM qingka_wangke_zhiya_records zr
        LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id
        WHERE zr.uid=?
        AND zc.type=2
        AND zc.product_id=?
        AND zr.status=1
        ORDER BY zr.id DESC LIMIT 1", [$uid, $platform_data['cid']]);
            // 如果没有按商品的质押，查找按分类的质押
            if (!$pledge_data) {
                $pledge_data = $DB->prepare_getrow("SELECT zr.*, zc.discount_rate, zc.discount_type, zc.type
        FROM qingka_wangke_zhiya_records zr
        LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id
        WHERE zr.uid=?
        AND zc.type=1
        AND zc.category_id=?
        AND zr.status=1
        ORDER BY zr.id DESC LIMIT 1", [$uid, $platform_data['fenlei']]);
            }
            if ($pledge_data && $pledge_data['discount_rate'] > 0) {
                $discount_type = intval($pledge_data['discount_type'] ?? 1);
                if ($discount_type == 1) {
                    // 乘法折扣
                    $pledge_price = round($final_price * $pledge_data['discount_rate'], 2);
                } else {
                    // 减法折扣（扣除固定金额）
                    $pledge_price = round($final_price - $pledge_data['discount_rate'], 2);
                }
                $pledge_price = max(0, $pledge_price); // 确保价格不为负
            }
            // Select the lowest price among original, special, and pledge prices - 密价优先
            if ($special_price_data) {
                // 有密价时，优先使用密价，不使用质押优惠
                $final_price = $special_price;
            } elseif ($pledge_data && $pledge_data['discount_rate'] > 0) {
                // 没有密价时，才使用质押优惠
                $final_price = $pledge_price;
            }
            // Validate final price and user add price
            if ($final_price <= 0 || $user_add_price < 0.1) {
                exit('{"code":-1,"msg":"大佬，我得罪不起您，我小本生意，有哪里得罪之处，还望多多包涵"}');
            }
            // Process multiple courses
            $course_names = explode(",", $course_name);
            $course_ids = explode(",", $course_id);
            $success = false;
            for ($i = 0; $i < count($course_names); $i++) {
                // Check balance for all courses
                if ($user_data['money'] < $final_price * count($course_names)) {
                    exit('{"code":-1,"msg":"余额不足以本次提交"}');
                }
                // Check for duplicate order
                $existing_order = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order \r\n            WHERE ptname=? \r\n            AND school=? \r\n            AND user=? \r\n            AND pass=? \r\n            AND kcid=? \r\n            AND kcname=? \r\n            AND score=? \r\n            AND shichang=? \r\n            AND dockstatus!=4", [$platform_data['name'], $school, $username, $password, $course_ids[$i], $course_names[$i], $score, $duration]);
                if ($existing_order) {
                    wlog($uid, "API重复下单", "{$username} {$password} 未扣费，为您节省了{$final_price}元", 0);
                    exit('{"code":0,"msg":"订单已存在，系统未扣费！","status":0,"message":"订单已存在，系统未扣费！"}');
                }
                // Insert new order
                $dock_status = '0';
                $insert_success = $DB->prepare_query("INSERT INTO qingka_wangke_order (uid, cid, hid, ptname, school, user, pass, kcid, kcname, fees, noun, miaoshua, config, city, advanced_remarks, addtime, ip, dockstatus, score, shichang) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$uid, $platform_data['cid'], $platform_data['docking'], $platform_data['name'], $school, $username, $password, $course_ids[$i], $course_names[$i], $final_price, $platform_data['noun'], $miaoshua, $post_config, $post_city, $post_advanced_remarks, $date, $client_ip, $dock_status, $score, $duration]);
                if ($insert_success) {
                    $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? WHERE uid=? LIMIT 1", [$final_price, $uid]);
                    wlog($uid, "API添加任务", "{$username} {$password} {$course_names[$i]} 扣除{$final_price}元！", -$final_price);
                    $success = true;
                }
            }
            // Final response
            if ($success) {
                $latest_user = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
                $current_balance = $latest_user['money'];
                if ($current_balance < 20) {
                    tuisong($uid, "balance", "余额告警", "当前可用剩余{$current_balance}，避免影响API调用，请及时查看。");
                    exit('{"code":0,"msg":"提交成功，但你的余额不多了","status":0,"message":"提交成功"}');
                }
                exit('{"code":0,"msg":"提交成功，ID可以显示但我就是不显示","status":0,"message":"提交成功"}');
            } else {
                exit('{"code":-1,"msg":"请完整输入课程名字","status":-1,"message":"请完整输入课程名字"}');
            }
            break;
        case 'addweek':
            $xdmoney = $conf['api_xd'];
            $uid = daddslashes($_POST['uid']);
            $key = daddslashes($_POST['key']);
            $platform = daddslashes($_POST['platform']);
            $school = daddslashes($_POST['school']);
            $user = daddslashes($_POST['user']);
            $pass = daddslashes($_POST['pass']);
            $kcid = daddslashes($_POST['kcid']);
            $kcname = daddslashes($_POST['kcname']);
            $score = daddslashes($_POST['score']);
            $shichang = daddslashes($_POST['shichang']);
            $clientip = real_ip();
            $date = date('Y-m-d H:i:s');
            $key = md5($key);
            // Input validation
            if (empty($uid) || empty($key) || empty($platform) || empty($school) || empty($user) || empty($pass) || empty($kcname)) {
                exit('{"code":-1,"msg":"不能为空"}');
            }
            // Fetch user and platform data
            $user_row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
            $platform_row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1", [$platform]);
            // Validate user and platform
            if ($user_row['key'] === '0') {
                exit('{"code":-1,"msg":"你还没有开通接口哦"}');
            }
            if ($user_row['key'] !== $key) {
                exit('{"code":-2,"msg":"密匙错误"}');
            }
            if ($user_row['money'] < $xdmoney) {
                exit('{"code":-2,"msg":"余额不足"}');
            }
            if ($platform_row['status'] == 0) {
                exit('{"code":-2,"msg":"小老弟，商品都下架了你还下什么单呢！"}');
            }
            // Fetch docking data
            $docking_row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=? LIMIT 1", [$platform_row['docking']]);
            $miaoshua = isset($platform_row['miaoshua']) ? $platform_row['miaoshua'] : 0;
            // Calculate base price
            $base_price = $platform_row['price'];
            $user_add_price = $user_row['addprice'];
            if ($platform_row['yunsuan'] == '*') {
                $calculated_price = round($base_price * $user_add_price, 2);
            } elseif ($platform_row['yunsuan'] == '+') {
                $calculated_price = round($base_price + $user_add_price, 2);
            } else {
                $calculated_price = round($base_price * $user_add_price, 2);
                // Default to multiplication
            }
            $original_price = $calculated_price;
            // Calculate secret price (mijia)
            $secret_price = $calculated_price;
            $mijia_row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_mijia WHERE uid=? AND cid=?", [$uid, $platform]);
            if ($mijia_row) {
                if ($mijia_row['mode'] == 0) {
                    $secret_price = round($calculated_price - $mijia_row['price'], 2);
                } elseif ($mijia_row['mode'] == 1) {
                    $secret_price = round(($base_price - $mijia_row['price']) * $user_add_price, 2);
                } elseif ($mijia_row['mode'] == 2) {
                    $secret_price = round($mijia_row['price'], 2);
                }
                $secret_price = max(0, $secret_price);
                // Ensure non-negative
            }
            // Calculate pledge price (zhiya)
            $pledge_price = $calculated_price;
            $sql = "SELECT zr.*, zc.discount_rate FROM qingka_wangke_zhiya_records zr \r\n            LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id \r\n            WHERE zr.uid=? AND zc.category_id=? AND zr.status=1 \r\n            ORDER BY zr.id DESC LIMIT 1";
            $zhiya_row = $DB->prepare_getrow($sql, [$user_row['uid'], $platform_row['fenlei']]);
            if ($zhiya_row && $zhiya_row['discount_rate'] > 0) {
                $pledge_price = round($calculated_price * $zhiya_row['discount_rate'], 2);
            }
            // Determine final price - 密价优先，如果有密价就不使用质押优惠
            $final_price = $calculated_price;
            if ($mijia_row) {
                // 有密价时，优先使用密价，不使用质押优惠
                $final_price = $secret_price;
            } elseif ($zhiya_row && $zhiya_row['discount_rate'] > 0) {
                // 没有密价时，才使用质押优惠
                $final_price = $pledge_price;
            }
            // Ensure final price doesn't exceed original calculated price (but allow secret prices and discounts to be lower)
            if (!$mijia_row && !($zhiya_row && $zhiya_row['discount_rate'] > 0)) {
                $final_price = min($final_price, $original_price);
            }
            // Validate final price
            if ($final_price <= 0 || $user_add_price < 0.1) {
                exit('{"code":-1,"msg":"大佬，我得罪不起您，我小本生意，有哪里得罪之处，还望多多包涵"}');
            }
            if ($user_row['money'] < $final_price) {
                exit('{"code":-1,"msg":"余额不足以本次提交"}');
            }
            // Check for duplicate order
            $existing_order = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order \r\n        WHERE ptname=? \r\n        AND school=? \r\n        AND user=? \r\n        AND pass=? \r\n        AND kcid=? \r\n        AND kcname=? \r\n        AND score=? \r\n        AND shichang=? \r\n        AND dockstatus!=4", [$platform_row['name'], $school, $user, $pass, $kcid, $kcname, $score, $shichang]);
            if ($existing_order) {
                wlog($user_row['uid'], "API重复下单", "{$user} {$pass}未扣费，为您节省了{$final_price}元", 0);
                exit('{"code":0,"msg":"下单成功，订单已存在，系统未扣费！","status":0,"message":"下单成功，订单已存在，系统未扣费！"}');
            }
            // Insert new order
            $dockstatus = '0';
            $insert_success = $DB->prepare_query("INSERT INTO qingka_wangke_order \r\n        (uid, cid, hid, ptname, school, user, pass, kcid, kcname, fees, noun, miaoshua, addtime, ip, dockstatus, score, shichang) \r\n        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$uid, $platform_row['cid'], $platform_row['docking'], $platform_row['name'], $school, $user, $pass, $kcid, $kcname, $final_price, $platform_row['noun'], $miaoshua, $date, $clientip, $dockstatus, $score, $shichang]);
            if ($insert_success) {
                $DB->prepare_query("UPDATE qingka_wangke_user SET money=money-? WHERE uid=? LIMIT 1", [$final_price, $user_row['uid']]);
                wlog($user_row['uid'], "API添加任务", "{$user} {$pass} {$kcname} 扣除{$final_price}元！", -$final_price);
                $latest_user = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
                $current_balance = $latest_user['money'];
                if ($current_balance > 20) {
                    exit('{"code":0,"msg":"提交成功，ID可以显示但我就是不显示","status":0,"message":"提交成功"}');
                } else {
                    tuisong($user_row['uid'], "balance", "余额告警", "当前可用剩余{$current_balance}，避免影响API调用，请及时查看。");
                    exit('{"code":0,"msg":"提交成功，但你的余额不多了","status":0,"message":"提交成功"}');
                }
            } else {
                exit('{"code":-1,"msg":"请完整输入课程名字","status":-1,"message":"请完整输入课程名字"}');
            }
            break;
        case 'chadan':
            $username = trim($_POST['username']);
            $id = trim($_REQUEST['yid']);
            if (empty($username) && empty($id)) {
                $data = array('code' => -1, 'msg' => "账号和订单ID不能同时为空");
                exit(json_encode($data));
            }
            if (!empty($username)) {
                $sql = "SELECT * FROM qingka_wangke_order WHERE user = ? ORDER BY oid DESC";
                $params = [$username];
            } else {
                $sql = "SELECT * FROM qingka_wangke_order WHERE oid = ?";
                $params = [$id];
            }
            $stmt = $DB->prepare_query($sql, $params);
            if ($stmt) {
                $result = $stmt->get_result();
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $data[] = array('id' => $row['oid'], 'ptname' => $row['ptname'], 'school' => $row['school'], 'name' => $row['name'], 'user' => $row['user'], 'kcname' => $row['kcname'], 'addtime' => $row['addtime'], 'courseStartTime' => $row['courseStartTime'], 'courseEndTime' => $row['courseEndTime'], 'examStartTime' => $row['examStartTime'], 'examEndTime' => $row['examEndTime'], 'status' => $row['status'], 'process' => $row['process'], 'remarks' => $row['remarks']);
                }
                $stmt->close();
                if (empty($data)) {
                    $data = array('code' => -1, 'msg' => "未查到该账号的下单信息");
                    exit(json_encode($data));
                }
                $data = array('code' => 1, 'data' => $data);
                exit(json_encode($data));
            } else {
                $data = array('code' => -1, 'msg' => "查询失败");
                exit(json_encode($data));
            }
            break;
        case 'chadan2':
            $id = trim(strip_tags($_POST['yid']));
            if (empty($id)) {
                $data = ['code' => -1, 'msg' => "订单ID不能为空"];
                exit(json_encode($data));
            }
            $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order WHERE oid = ?", [$id]);
            if ($a) {
                $oid = $id;
                $gailv = $conf['api_tongb'];
                $shouldProcess = rand(1, $gailv);
                $orderhid = $a['hid'];
                if ($shouldProcess == '1' && $orderhid != '0') {
                    $result = processCx($oid);
                    foreach ($result as $row) {
                        $db_row = $DB->prepare_getrow("SELECT * FROM qingka_wangke_order WHERE user = ? AND kcname = ? AND oid = ?", [$row['user'], $row['kcname'], $oid]);
                        if ($db_row) {
                            $update_query = "UPDATE qingka_wangke_order SET\r\n                        yid = ?,\r\n                        status = ?,\r\n                        courseStartTime = ?,\r\n                        courseEndTime = ?,\r\n                        examStartTime = ?,\r\n                        examEndTime = ?,\r\n                        process = ?,\r\n                        remarks = ?\r\n                        WHERE user = ? AND kcname = ? AND oid = ?";
                            $DB->prepare_query($update_query, [$row['yid'], $row['status_text'], $row['kcks'], $row['kcjs'], $row['ksks'], $row['ksjs'], $row['process'], $row['remarks'], $row['user'], $row['kcname'], $oid]);
                        }
                    }
                }
                $data = [];
                $latest_data = $DB->prepare_query("SELECT * FROM qingka_wangke_order WHERE oid = ?", [$oid]);
                $result = $latest_data->get_result();
                while ($row = $result->fetch_assoc()) {
                    $data[] = ['id' => $row['oid'], 'ptname' => $row['ptname'], 'school' => $row['school'], 'name' => $row['name'], 'user' => $row['user'], 'kcname' => $row['kcname'], 'addtime' => $row['addtime'], 'courseStartTime' => $row['courseStartTime'], 'courseEndTime' => $row['courseEndTime'], 'examStartTime' => $row['examStartTime'], 'examEndTime' => $row['examEndTime'], 'status' => $row['status'], 'process' => $row['process'], 'remarks' => $row['remarks']];
                }
                $dataResponse = ['code' => 1, 'data' => $data];
                exit(json_encode($dataResponse));
            } else {
                $data = ['code' => -1, 'msg' => "未查到该账号的下单信息"];
                exit(json_encode($data));
            }
            break;
        case 'plchadan':
            $uid = daddslashes($_POST['uid']);
            $key = daddslashes($_POST['key']);
            $key = md5($key);
            $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
            $timestamp = isset($_POST['timestamp']) ? intval($_POST['timestamp']) : 0;
            $userrow = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", [$uid]);
            if ($userrow['key'] == '0') {
                exit('{"code":-1,"msg":"你还没有开通接口哦"}');
            }
            if ($userrow['key'] != $key) {
                exit('{"code":-2,"msg":"密匙错误"}');
            }
            if ($uid == "" || $key == "") {
                exit(json_encode(array('code' => -1, 'msg' => "uid和key不能为空")));
            }
            // 连接到Redis
            $redis = new Redis();
            $redis->connect('127.0.0.1', 6379);
            // 请根据您的Redis配置修改
            // 检查请求频率
            $last_request_time = $redis->get("plchadan_last_request:{$uid}");
            $current_time = time();
            if ($last_request_time && $current_time - $last_request_time < 60) {
                exit(json_encode(array('code' => -3, 'msg' => "请求过于频繁，请1分钟后再试")));
            }
            // 更新最后请求时间
            $redis->set("plchadan_last_request:{$uid}", $current_time);
            // 将时间戳转换为MySQL datetime格式
            $datetime = date('Y-m-d H:i:s', $timestamp);
            $query = "SELECT * FROM qingka_wangke_order WHERE uid = ? AND updatetime > ? ORDER BY updatetime ASC LIMIT {$offset}, 10000";
            $stmt = $DB->prepare_query($query, [$uid, $datetime]);
            if ($stmt) {
                $result = $stmt->get_result();
                $data = array();
                while ($row = $result->fetch_assoc()) {
                    $data[] = array('id' => $row['oid'], 'status' => $row['status'], 'remarks' => $row['remarks'], 'process' => $row['process'], 'kcks' => $row['courseStartTime'], 'kcjs' => $row['courseEndTime'], 'ksks' => $row['examStartTime'], 'ksjs' => $row['examEndTime'], 'user' => $row['user'], 'pass' => $row['pass'], 'kcname' => $row['kcname'], 'cid' => $row['cid']);
                }
                $response = array('code' => 1, 'data' => $data);
            } else {
                $response = array('code' => -1, 'msg' => "未查到更新的订单信息");
            }
            exit(json_encode($response));
            break;
        case 'budan':
            $uid = daddslashes($_POST['uid']);
            $oid = daddslashes($_POST['id']);
            $b = $DB->prepare_getrow("select * from qingka_wangke_order where oid=?", [$oid]);
            if ($b) {
                if ($b['bsnum'] > 15) {
                    exit('{"code":-1,"msg":"该订单补刷已超过15次，年轻人，你做个人吧！"}');
                }
                $c = budanWk($oid);
                wlog($uid, "API补刷", "补刷了订单 {$oid}", -0.0);
                if ($c['code'] == 1) {
                    if ($b['status'] == "退款已完成" || $b['status'] == "已取消") {
                        jsonReturn(1, "订单已无法补刷！");
                    } else {
                        $DB->prepare_query("update qingka_wangke_order set status='补刷中',`bsnum`=bsnum+1 where oid=?", [$oid]);
                        jsonReturn(1, $c['msg']);
                    }
                } else {
                    jsonReturn(-1, $c['msg']);
                }
            } else {
                jsonReturn(-1, "oid无效");
            }
            break;
        case 'zt':
            $oid = daddslashes($_POST['id']);
            $b = $DB->prepare_getrow("select * from qingka_wangke_order where oid=?", [$oid]);
            $c = ztWk($oid);
            if ($c['code'] == 1) {
                if ($b['status'] == "已退款") {
                    jsonReturn(1, "给你退款了还想暂停？");
                } else {
                    $DB->prepare_query("update qingka_wangke_order set status='已停止',`bsnum`=bsnum+1 where oid=?", [$oid]);
                    jsonReturn(1, $c['msg']);
                }
            } else {
                jsonReturn(-1, $c['msg']);
            }
            break;
        case 'ms':
            $oid = daddslashes($_POST['id']);
            $b = $DB->prepare_getrow("select * from qingka_wangke_order where oid=?", [$oid]);
            $c = msWk($oid);
            if ($c['code'] == 1) {
                if ($b['status'] == "已退款") {
                    jsonReturn(1, "订单已退款无法操作");
                } else {
                    $DB->prepare_query("update qingka_wangke_order set status='转换中',`bsnum`=bsnum+1 where oid=?", [$oid]);
                    jsonReturn(1, $c['msg']);
                }
            } else {
                jsonReturn(-1, $c['msg']);
            }
            break;
        case 'xgmm':
            $oid = daddslashes($_POST['id']);
            $xgmm = strip_tags(daddslashes($_POST['xgmm']));
            if (empty($xgmm)) {
                jsonReturn(-1, "密码不能为空");
            }
            if (strlen($xgmm) < 3) {
                jsonReturn(-1, "密码长度至少为3位");
            } else {
                $b = xgmm($oid, $xgmm);
                if ($b['code'] == 1) {
                    $DB->prepare_query("UPDATE qingka_wangke_order SET pass = ? WHERE oid = ?", [$xgmm, $oid]);
                    $DB->prepare_query("update qingka_wangke_user set money=money-0.05 where uid=? limit 1 ", [$userrow['uid']]);
                    wlog($userrow['uid'], "修改密码", "订单{$oid}修改密码成功扣除0.05", -0.05);
                    jsonReturn(1, $b['msg']);
                } else {
                    jsonReturn(-1, $b['msg']);
                }
            }
            break;
        case 'getclass':
            $uid = trim(strip_tags(daddslashes($_POST['uid'])));
            $key = trim(strip_tags(daddslashes($_POST['key'])));
            $key = md5($key);
            if ($uid == '' || $key == '') {
                exit('{"code":0,"msg":"所有项目不能为空"}');
            }
            $userrow = $DB->prepare_getrow("select * from qingka_wangke_user where uid=? limit 1", [$uid]);
            if ($userrow['key'] == '0') {
                $result = array("code" => -1, "msg" => "你还没有开通接口哦");
                exit(json_encode($result));
            } elseif ($userrow['key'] != $key) {
                $result = array("code" => -2, "msg" => "密匙错误");
                exit(json_encode($result));
            }
            if ($_REQUEST['cid']) {
                $stmt = $DB->prepare_query("select * from qingka_wangke_class where status=1 and cid = ? order by sort desc", [$_REQUEST['cid']]);
            } else {
                $stmt = $DB->prepare_query("select * from qingka_wangke_class where status=1 order by sort desc", []);
            }
            $a = $stmt ? $stmt->get_result() : false;
            $data = [];
            while ($row = $DB->fetch($a)) {
                // Calculate initial price based on yunsuan
                if ($row['yunsuan'] == "*") {
                    $price1 = round($row['price'] * $userrow['addprice'], 2);
                } elseif ($row['yunsuan'] == "+") {
                    $price1 = round($row['price'] + $userrow['addprice'], 2);
                } else {
                    $price1 = round($row['price'] * $userrow['addprice'], 2);
                }
                // Get category name
                $fenlei = $DB->prepare_getrow("select * from qingka_wangke_fenlei where id=?", [$row['fenlei']]);
                $fenleiname = $fenlei['name'];
                // Handle mijia (secret price)
                $mijia = $DB->prepare_getrow("select * from qingka_wangke_mijia where uid=? and cid=?", [$userrow['uid'], $row['cid']]);
                $price2 = $price1;
                // Default to original price
                if ($mijia) {
                    if ($mijia['mode'] == 0) {
                        $price2 = round($price1 - $mijia['price'], 2);
                    } elseif ($mijia['mode'] == 1) {
                        $price2 = round(($row['price'] - $mijia['price']) * $userrow['addprice'], 2);
                    } elseif ($mijia['mode'] == 2) {
                        $price2 = round($mijia['price'], 2);
                    }
                    if ($price2 <= 0) {
                        $price2 = 0;
                    }
                }
                // Handle zhiya (pledge price)
                $price3 = $price1;
                // Default to original price
                $zhiya = $DB->prepare_getrow("SELECT zr.*, zc.discount_rate\r\n            FROM qingka_wangke_zhiya_records zr\r\n            LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id=zr.config_id\r\n            WHERE zr.uid=?\r\n            AND zc.category_id=?\r\n            AND zr.status=1\r\n            ORDER BY zr.id DESC LIMIT 1", [$userrow['uid'], $row['fenlei']]);
                if ($zhiya && $zhiya['discount_rate'] > 0) {
                    $price3 = round($price1 * $zhiya['discount_rate'], 2);
                }
                // Compare prices, select the best one - 密价优先
                $price = $price1;
                $price_type = '';
                $final_name = $row['name'];
                $miaoshua = isset($row['miaoshua']) ? $row['miaoshua'] : 0;
                if ($mijia) {
                    // 有密价时，优先使用密价，不使用质押优惠
                    $price = $price2;
                    $price_type = '密价';
                    $final_name = "【密价】{$row['name']}";
                } elseif ($zhiya && $zhiya['discount_rate'] > 0) {
                    // 没有密价时，才使用质押优惠
                    $price = $price3;
                    $price_type = '质押';
                    $final_name = "【质押优惠】{$row['name']}";
                }
                // Final check to revert to original price if the best price is higher
                if ($price >= $price1) {
                    $price = $price1;
                    $price_type = '';
                    $final_name = str_replace(['【密价】', '【质押优惠】'], '', $row['name']);
                }
                // Collect data for output
                $data[] = array(
                    'sort' => $row['sort'],
                    'cid' => $row['cid'],
                    'kcid' => $row['kcid'],
                    'name' => $final_name,
                    // Use the modified name
                    'noun' => $row['noun'],
                    'price' => $price,
                    // Use the selected price
                    'fenlei' => $row['fenlei'],
                    'content' => $row['content'],
                    'status' => $row['status'],
                    'miaoshua' => $miaoshua,
                    'fenleiname' => $fenleiname,
                    'docking' => isset($row['docking']) ? $row['docking'] : '',
                    'config' => isset($row['config']) ? $row['config'] : '',
                    'remarks' => isset($row['remarks']) ? $row['remarks'] : '',
                );
            }
            // Sort data
            $sort = array_column($data, 'sort');
            $cid = array_column($data, 'cid');
            array_multisort($sort, SORT_ASC, $cid, SORT_DESC, $data);
            // Output JSON
            $data = array('code' => 1, 'data' => $data);
            exit(json_encode($data));
            break;
    }
}
