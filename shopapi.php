<?php
/**
 * 接单商城 · 对外接口（与目标站同构）
 * ------------------------------------------------------------
 * 入口：/shopapi.php?act=xxx   请求体：application/json
 *
 * 无需登录的 act：getShopInfo / queryCourse / pay / serve / updateCourseTime
 * 需要登录的 act（店主）：getShopConfig / saveShopConfig / addShopCourse /
 *   getCourseList / getMyProducts / shopUpdatePrice / shopToggleStatus /
 *   deleteProduct / getPaymentOrders / compensateOrder
 *
 * 状态码：200 已完成 / 201 处理中 / 202 待支付 / -1 业务错误 / 0 参数缺失
 */
date_default_timezone_set('Asia/Shanghai');

/**
 * 轮询类接口以「只读 session」加载，避免排他锁阻塞
 * ------------------------------------------------------------
 * confing/common.php 默认 session_start() 会持有排他锁直到脚本结束。
 * serve 是前端每 3 秒一次的轮询接口，同一用户并发轮询会互相排队
 * （实测被锁时直接超时 5s+）。
 *
 * 在 include common.php 之前声明 IWK_SESSION_READONLY，common.php 会改用
 * read_and_close，只读会话内容、立刻释放锁，多个轮询请求可并发执行。
 * pay 需要写 $_SESSION['gid']，因此不在此列。
 */
$__act = isset($_GET['act']) ? (string)$_GET['act'] : '';
$__readOnlySessionActs = array('serve', 'getShopInfo', 'queryCourse', 'updateCourseTime');
if (in_array($__act, $__readOnlySessionActs, true)) {
    if (!defined('IWK_SESSION_READONLY')) {
        define('IWK_SESSION_READONLY', true);
    }
}

include('confing/common.php');
require_once __DIR__ . '/shop/lib/CommonPayService.class.php';

/**
 * 按商品名称匹配平台图标（沿用原站规则）
 */
if (!function_exists('getPlatformImage')) {
    function getPlatformImage($name)
    {
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $domain = $scheme . '://' . $host . '/shop/images/';
        $name = strtolower((string)$name);
        if (strpos($name, '学习通') !== false || strpos($name, '超星') !== false) return $domain . 'xxt.png';
        if (strpos($name, '智慧树') !== false) return $domain . 'zd.png';
        if (strpos($name, 'u校园') !== false && strpos($name, 'ai') === false) return $domain . 'u.png';
        if (strpos($name, 'u校园') !== false && strpos($name, 'ai') !== false) return $domain . 'uai.png';
        if (strpos($name, 'utalk') !== false && strpos($name, '2021') !== false) return $domain . 'utalk2021.png';
        if (strpos($name, 'utalk') !== false && strpos($name, '2019') !== false) return $domain . 'utalk2019.png';
        if (strpos($name, '智慧职教') !== false) return $domain . 'zhzj.png';
        if (strpos($name, '慕课') !== false) return $domain . 'mooc.png';
        if (strpos($name, 'i学') !== false) return $domain . 'ix.png';
        if (strpos($name, '重庆高校') !== false) return $domain . 'cqgx.png';
        if (strpos($name, 'fif') !== false) return $domain . 'fif.png';
        return $domain . 'default.png';
    }
}

/**
 * 同源校验：防止接口被外部站点盗用
 */
if (!function_exists('checkRefererHost')) {
    function checkRefererHost()
    {
        if (empty($_SERVER['HTTP_REFERER'])) {
            return true; // 服务端调用放行（浏览器跨站请求同时受 SameSite=Lax cookie 约束）
        }
        $refHost = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
        if (!is_string($refHost) || $refHost === '') {
            return false;
        }
        // 安全修复 2026-11-25：host 比较大小写不敏感（域名不区分大小写，杜绝变体绕过）
        $refHost = strtolower($refHost);
        $selfHost = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
        $selfHost = preg_replace('/:\d+$/', '', $selfHost);
        return $refHost === $selfHost;
    }
}

$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;
@header('Content-Type: application/json; charset=UTF-8');

if (!checkRefererHost()) {
    exit('{"code":403}');
}

$json_data = file_get_contents('php://input');
$array = json_decode($json_data, true);
if (!is_array($array)) {
    $array = $_POST;
}

$noLoginActions = array('getShopInfo', 'queryCourse', 'pay', 'serve', 'updateCourseTime');
$isLoginOk = (isset($islogin) && $islogin == 1 && !empty($userrow));

if (!in_array($act, $noLoginActions, true) && !$isLoginOk) {
    exit(json_encode(array('code' => -10, 'msg' => '请先登录')));
}

$money          = isset($array['money']) ? $array['money'] : 0;
$uid            = isset($array['uid']) ? $array['uid'] : '';
$yqm            = isset($array['yqm']) ? $array['yqm'] : '';
$ptid           = isset($array['cid']) ? $array['cid'] : (isset($array['ptid']) ? $array['ptid'] : '');
$school         = isset($array['school']) ? trim((string)$array['school']) : '';
$user           = isset($array['user']) ? trim((string)$array['user']) : '';
$pass           = isset($array['pass']) ? trim((string)$array['pass']) : '';
$kcnames        = isset($array['kcname']) ? $array['kcname'] : (isset($array['kcnames']) ? $array['kcnames'] : '');
$count          = isset($array['count']) ? $array['count'] : 0;
$unit_price     = isset($array['unit_price']) ? $array['unit_price'] : 0;
$textarea       = isset($array['textarea']) ? $array['textarea'] : '';
$payment_method = isset($array['payment_method']) ? $array['payment_method'] : '';
$shichang       = isset($array['shichang']) ? $array['shichang'] : 30;
$score          = isset($array['score']) ? $array['score'] : 100;

switch ($act) {

    // ---------------- 店主：读取商城配置 ----------------
    case 'getShopConfig':
        $uid = $userrow['uid'];
        $config = $DB->prepare_getrow("SELECT * FROM wanzi_payment_configs WHERE uid=? LIMIT 1", array($uid));
        $result = array(
            'shop_status' => isset($config['status']) ? (int)$config['status'] : 1,
            'shop_name'   => isset($config['shop_name']) ? $config['shop_name'] : '我的商城',
            'shop_notice' => isset($config['announcement']) ? $config['announcement'] : '',
            'pay_pid'     => isset($config['pay_pid']) ? $config['pay_pid'] : '',
            'pay_key'     => isset($config['pay_key']) ? $config['pay_key'] : '',
            'pay_url'     => isset($config['pay_url']) ? $config['pay_url'] : '',
        );
        exit(json_encode(array('code' => 1, 'msg' => '获取成功', 'data' => $result)));

    // ---------------- 店主：保存商城配置 ----------------
    case 'saveShopConfig':
        $uid = $userrow['uid'];
        $shop_status = intval($array['shop_status']);
        $shop_name = trim((string)$array['shop_name']);
        $shop_notice = isset($array['shop_notice']) ? trim((string)$array['shop_notice']) : '';
        $pay_pid = isset($array['pay_pid']) ? trim((string)$array['pay_pid']) : '';
        $pay_key = isset($array['pay_key']) ? trim((string)$array['pay_key']) : '';
        $pay_url = isset($array['pay_url']) ? trim((string)$array['pay_url']) : '';
        if ($shop_name === '') {
            exit(json_encode(array('code' => -1, 'msg' => '请填写商城名称')));
        }
        $exists = $DB->prepare_getrow("SELECT id FROM wanzi_payment_configs WHERE uid=? LIMIT 1", array($uid));
        if ($exists) {
            $ok = $DB->prepare_query(
                "UPDATE wanzi_payment_configs SET status=?, shop_name=?, announcement=?, pay_pid=?, pay_key=?, pay_url=?, updated_at=? WHERE uid=?",
                array($shop_status, $shop_name, $shop_notice, $pay_pid, $pay_key, $pay_url, $date, $uid)
            );
        } else {
            $ok = $DB->prepare_query(
                "INSERT INTO wanzi_payment_configs (uid, status, shop_name, announcement, pay_pid, pay_key, pay_url, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                array($uid, $shop_status, $shop_name, $shop_notice, $pay_pid, $pay_key, $pay_url, $date, $date)
            );
        }
        exit(json_encode($ok
            ? array('code' => 1, 'msg' => '保存成功')
            : array('code' => -1, 'msg' => '保存失败')));

    // ---------------- 店主：上架课程（从主站商品复制） ----------------
    case 'addShopCourse':
        $courseIds = isset($array['course_ids']) && is_array($array['course_ids']) ? $array['course_ids'] : array();
        if (empty($courseIds)) {
            jsonReturn(-1, '请选择要添加的课程');
        }
        $current_count = $DB->prepare_count("SELECT COUNT(*) FROM wanzi_products WHERE uid=?", array($userrow['uid']));
        if ($current_count + count($courseIds) > 20) {
            jsonReturn(-1, '商品数量已达上限（最多20个）');
        }
        $courseIdStr = implode(',', array_map('intval', $courseIds));
        $courses = $DB->query("SELECT * FROM qingka_wangke_class WHERE cid IN ($courseIdStr)");
        while ($course = $DB->fetch($courses)) {
            $exists = $DB->prepare_getrow(
                "SELECT id FROM wanzi_products WHERE uid=? AND cid=? LIMIT 1",
                array($userrow['uid'], $course['cid'])
            );
            if ($exists) {
                continue;
            }
            $DB->prepare_query(
                "INSERT INTO wanzi_products (uid, cid, name, description, price, status, sort, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 1, 0, ?, ?)",
                array($userrow['uid'], $course['cid'], $course['name'], $course['content'], $course['price'], $date, $date)
            );
        }
        jsonReturn(1, '添加成功');

    // ---------------- 店主：可选课程列表（主站商品） ----------------
    case 'getCourseList':
        $page = max(1, intval(isset($array['page']) ? $array['page'] : 1));
        $limit = intval(isset($array['limit']) ? $array['limit'] : 10);
        if ($limit <= 0 || $limit > 100) $limit = 10;
        $keyword = isset($array['keyword']) ? trim((string)$array['keyword']) : '';
        $where = "WHERE status=1";
        $params = array();
        if ($keyword !== '') {
            $where .= " AND name LIKE ?";
            $params[] = '%' . $keyword . '%';
        }
        $total = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_class $where", $params);
        $offset = ($page - 1) * $limit;
        $res = $DB->prepare_query(
            "SELECT * FROM qingka_wangke_class $where ORDER BY sort DESC, cid DESC LIMIT {$offset},{$limit}",
            $params
        );
        $courses = array();
        if ($res) {
            $result = $res->get_result();
            while ($row = $result->fetch_assoc()) {
                $courses[] = array(
                    'cid'   => $row['cid'],
                    'name'  => $row['name'],
                    'price' => $row['price'],
                    'sort'  => $row['sort'],
                );
            }
            $res->close();
        }
        exit(json_encode(array('code' => 1, 'msg' => 'success', 'data' => array('total' => intval($total), 'courses' => $courses))));

    // ---------------- 店主：我的上架商品 ----------------
    case 'getMyProducts':
        $page = max(1, intval(isset($array['page']) ? $array['page'] : 1));
        $limit = intval(isset($array['limit']) ? $array['limit'] : 10);
        if ($limit <= 0 || $limit > 100) $limit = 10;
        $search = isset($array['search']) ? $array['search'] : '';
        $keyword = isset($array['keyword']) ? trim((string)$array['keyword']) : '';
        $where = "WHERE uid=?";
        $params = array($userrow['uid']);
        if ($keyword !== '') {
            if ($search == '1') {
                $where .= " AND id=?";
                $params[] = intval($keyword);
            } else {
                $where .= " AND name LIKE ?";
                $params[] = '%' . $keyword . '%';
            }
        }
        $total = $DB->prepare_count("SELECT COUNT(*) FROM wanzi_products $where", $params);
        $offset = ($page - 1) * $limit;
        $res = $DB->prepare_query(
            "SELECT * FROM wanzi_products $where ORDER BY sort DESC, id DESC LIMIT {$offset},{$limit}",
            $params
        );
        $products = array();
        if ($res) {
            $result = $res->get_result();
            while ($row = $result->fetch_assoc()) {
                // 查询主站课程成本价（供店主参考加价）
                $costRow = $DB->prepare_getrow(
                    "SELECT price FROM qingka_wangke_class WHERE cid=? LIMIT 1",
                    array($row['cid'])
                );
                $costPrice = $costRow ? floatval($costRow['price']) : 0;
                $products[] = array(
                    'id'          => $row['id'],
                    'cid'         => $row['cid'],
                    'name'        => $row['name'],
                    'description' => $row['description'],
                    'price'       => $row['price'],
                    'cost_price'  => $costPrice,
                    'status'      => $row['status'],
                    'sort'        => $row['sort'],
                );
            }
            $res->close();
        }
        exit(json_encode(array('code' => 1, 'msg' => 'success', 'data' => array('products' => $products, 'total' => intval($total)))));

    // ---------------- 店主：改价 / 改名 ----------------
    case 'shopUpdatePrice':
        $id = intval($array['id']);
        $price = floatval($array['price']);
        $name = isset($array['name']) ? trim((string)$array['name']) : '';
        $description = isset($array['description']) ? trim((string)$array['description']) : '';
        $sort = intval(isset($array['sort']) ? $array['sort'] : 0);
        if ($price <= 0) {
            jsonReturn(-1, '价格必须大于0');
        }
        $affected = $DB->prepare_query(
            "UPDATE wanzi_products SET price=?, name=?, description=?, sort=?, updated_at=? WHERE id=? AND uid=?",
            array($price, $name, $description, $sort, $date, $id, $userrow['uid'])
        );
        jsonReturn($affected !== false ? 1 : -1, $affected !== false ? '修改成功' : '修改失败');

    // ---------------- 店主：上下架 ----------------
    case 'shopToggleStatus':
        $id = intval($array['id']);
        $product = $DB->prepare_getrow("SELECT status FROM wanzi_products WHERE id=? AND uid=? LIMIT 1", array($id, $userrow['uid']));
        if (!$product) {
            jsonReturn(-1, '商品不存在');
        }
        $new_status = $product['status'] == 1 ? 0 : 1;
        $DB->prepare_query("UPDATE wanzi_products SET status=?, updated_at=? WHERE id=? AND uid=?", array($new_status, $date, $id, $userrow['uid']));
        jsonReturn(1, '操作成功');

    // ---------------- 店主：删除商品 ----------------
    case 'deleteProduct':
        $id = intval($array['id']);
        $affected = $DB->prepare_query("DELETE FROM wanzi_products WHERE id=? AND uid=?", array($id, $userrow['uid']));
        jsonReturn($affected !== false ? 1 : -1, $affected !== false ? '删除成功' : '删除失败');

    // ---------------- 买家：商城信息（无需登录） ----------------
    case 'getShopInfo':
        if (empty($uid) && !empty($yqm)) {
            $inviter = $DB->prepare_getrow("SELECT uid FROM qingka_wangke_user WHERE yqm=? LIMIT 1", array($yqm));
            $uid = $inviter ? $inviter['uid'] : '';
        }
        if (empty($uid)) {
            exit(json_encode(array('code' => -1, 'msg' => '参数错误')));
        }
        $userinfo = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", array($uid));
        if (!$userinfo || $userinfo['money'] < 10) {
            exit(json_encode(array('code' => -1, 'msg' => '余额不足10')));
        }
        $shop_config = $DB->prepare_getrow("SELECT * FROM wanzi_payment_configs WHERE uid=? LIMIT 1", array($uid));
        if (!$shop_config || $shop_config['status'] == 0) {
            exit(json_encode(array('code' => -1, 'msg' => '商城未开站')));
        }
        $class = array();
        $stmt = $DB->prepare_query("SELECT * FROM wanzi_products WHERE uid=? AND status=1 ORDER BY sort DESC, id DESC", array($uid));
        if ($stmt) {
            $rst = $stmt->get_result();
            while ($row = $rst->fetch_assoc()) {
                $class[] = array(
                    'cid'     => (string)$row['cid'],
                    'name'    => $row['name'],
                    'price'   => floatval($row['price']),
                    'content' => isset($row['description']) ? $row['description'] : '',
                    'image'   => getPlatformImage($row['name']),
                );
            }
            $stmt->close();
        }
        exit(json_encode(array(
            'code'  => 1,
            'msg'   => array(
                'shopmsg'      => isset($shop_config['announcement']) ? $shop_config['announcement'] : '',
                'shopname'     => $shop_config['shop_name'],
                'shopregister' => isset($shop_config['register_status']) ? $shop_config['register_status'] : '0',
            ),
            'class' => $class,
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    // ---------------- 买家：查课（无需登录） ----------------
    case 'queryCourse':
        if (empty($uid) || empty($ptid) || empty($user) || empty($pass)) {
            exit('{"code":0,"msg":"参数缺失"}');
        }
        $owner = $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", array($uid));
        if (!$owner || $owner['active'] != 1) {
            exit('{"code":-1,"msg":"账号异常"}');
        }
        $class = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1", array($ptid));
        if (!$class) {
            exit('{"code":-2,"msg":"平台不存在"}');
        }
        $result = getWk($class['queryplat'], $class['getnoun'], $school, $user, $pass, $class['name']);
        $result['userinfo'] = ($school === '') ? ($user . ' ' . $pass) : ($school . ' ' . $user . ' ' . $pass);
        wlog($owner['uid'], 'API查课', $class['name'] . '-查课：' . $user, 0);
        if (isset($result['code']) && $result['code'] != -1) {
            $result['code'] = 200;
        }
        exit(json_encode($result, JSON_UNESCAPED_UNICODE));

    // ---------------- 买家：下单支付（无需登录） ----------------
    case 'pay':
        $inviter = !empty($uid)
            ? $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE uid=? LIMIT 1", array($uid))
            : $DB->prepare_getrow("SELECT * FROM qingka_wangke_user WHERE yqm=? LIMIT 1", array($yqm));
        if (!$inviter || empty($inviter['key'])) {
            jsonReturn(-1, '无效用户或未开通密钥');
        }
        $payConfig = $DB->prepare_getrow("SELECT * FROM wanzi_payment_configs WHERE uid=? LIMIT 1", array($inviter['uid']));
        if (!$payConfig || empty($payConfig['pay_url'])) {
            jsonReturn(-1, '支付配置不完整');
        }
        $rs = $DB->prepare_getrow("SELECT * FROM qingka_wangke_class WHERE cid=? LIMIT 1", array($ptid));
        if (!$rs) {
            jsonReturn(-1, '课程不存在');
        }
        if ($payment_method !== 'wxpay' && $payment_method !== 'alipay') {
            jsonReturn(-1, '不支持的支付方式');
        }
        // 安全修复 2026-11-25：服务端重算价格，不信任客户端传的 money/kcname 数量
        // 归一化课程列表（兼容数组或 JSON 字符串入参）
        if (!is_array($kcnames)) {
            $decoded = json_decode($kcnames, true);
            $kcnamesArr = is_array($decoded) ? $decoded : array();
        } else {
            $kcnamesArr = $kcnames;
        }
        $kcnamesArr = array_values(array_filter($kcnamesArr, function($v) { return is_array($v) && isset($v['name']); }));
        if (empty($kcnamesArr)) {
            jsonReturn(-1, '课程不能为空');
        }
        // 单价 = 课程底价 × 商户加成，总额 = 单价 × 课程数（与 notify_url.php 回调侧逻辑一致）
        $unitCost = round(floatval($rs['price']) * floatval($inviter['addprice']), 2);
        if ($unitCost < 0.01) {
            jsonReturn(-1, '价格计算错误');
        }
        $money = round($unitCost * count($kcnamesArr), 2);
        $kcnames = $kcnamesArr;
        $gid = uniqid();
        $_SESSION['gid'] = $gid;

        $payService = new CommonPayService();
        $payService->setPid($payConfig['pay_pid']);
        $payService->setKey($payConfig['pay_key']);
        $payService->setApiUrl($payConfig['pay_url']);
        $payService->setNotifyUrl(rtrim($siteurl, '/') . '/shop/lib/notify_url.php');
        $payService->setReturnUrl(rtrim($siteurl, '/') . '/shop/lib/return_url.php');
        $payService->setOutTradeNo($gid);
        $payService->setTotalFee($money);
        $payService->setOrderName('商城支付');
        $payUrl = $payService->getPayUrl($payment_method);

        $courses_json = json_encode($kcnames, JSON_UNESCAPED_UNICODE);
        $order_no = date('YmdHis') . mt_rand(1000, 9999);
        $DB->prepare_query(
            "INSERT INTO wanzi_payment_orders (order_no, gid, yqm, uid, ptid, school, user_account, user_password, amount, payment_method, courses, status, create_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)",
            array($order_no, $gid, $yqm, $inviter['uid'], $ptid, $school, $user, $pass, $money, $payment_method, $courses_json, $date)
        );
        exit(json_encode(array(
            'code'      => 200,
            'msg'       => 'success',
            'pay_url'   => $payUrl,
            'order_no'  => $order_no,
            'gid'       => $gid,
            'money'     => number_format((float)$money, 2, '.', ''),
        )));

    // ---------------- 买家：查询支付状态（无需登录） ----------------
    case 'serve':
        // 优先用前端回传的 gid；无 gid 时才回退到 session（兼容旧版前端）
        // 同时兼容 order_no，方便对接方直接用订单号查询
        $gid = '';
        if (!empty($array['gid'])) {
            $gid = (string)$array['gid'];
        } elseif (!empty($array['order_no'])) {
            $gid = (string)$array['order_no'];
        } elseif (isset($_SESSION['gid']) && $_SESSION['gid'] !== '') {
            $gid = (string)$_SESSION['gid'];
        }
        if ($gid === '') {
            exit(json_encode(array('code' => -1, 'msg' => '订单不存在')));
        }

        // gid 或 order_no 都可命中
        $order = $DB->prepare_getrow(
            "SELECT status FROM wanzi_payment_orders WHERE gid=? OR order_no=? LIMIT 1",
            array($gid, $gid)
        );
        if (!$order) {
            exit(json_encode(array('code' => -1, 'msg' => '订单不存在')));
        }
        $status_map = array('completed' => 200, 'processing' => 201, 'pending' => 202);
        exit(json_encode(array(
            'code' => isset($status_map[$order['status']]) ? $status_map[$order['status']] : -1,
            'msg'  => 'status update',
        )));

    // ---------------- 店主 / 站长：支付订单列表 ----------------
    case 'getPaymentOrders':
        $page = max(1, intval(isset($array['page']) ? $array['page'] : 1));
        $limit = intval(isset($array['limit']) ? $array['limit'] : 10);
        if ($limit <= 0 || $limit > 100) $limit = 10;
        $isAdmin = ((int)$userrow['uid'] === 1);
        $where = $isAdmin ? "WHERE 1=1" : "WHERE o.uid=?";
        $params = $isAdmin ? array() : array($userrow['uid']);

        $order_no = isset($array['order_no']) ? trim((string)$array['order_no']) : '';
        $status = isset($array['status']) ? trim((string)$array['status']) : '';
        if ($order_no !== '') {
            $where .= " AND (o.order_no LIKE ? OR o.gid LIKE ?)";
            $params[] = '%' . $order_no . '%';
            $params[] = '%' . $order_no . '%';
        }
        if ($status !== '') {
            $where .= " AND o.status=?";
            $params[] = $status;
        }
        $total = $DB->prepare_count("SELECT COUNT(*) FROM wanzi_payment_orders o $where", $params);
        $offset = ($page - 1) * $limit;
        $sql = "SELECT o.*, c.name as course_name FROM wanzi_payment_orders o LEFT JOIN qingka_wangke_class c ON o.ptid = c.cid $where ORDER BY o.create_time DESC LIMIT {$offset},{$limit}";
        $orders = array();
        $stmt = $DB->prepare_query($sql, $params);
        if ($stmt) {
            $rst = $stmt->get_result();
            while ($row = $rst->fetch_assoc()) {
                $orders[] = array(
                    'order_no'       => $row['order_no'],
                    'gid'            => $row['gid'],
                    'amount'         => $row['amount'],
                    'status'         => $row['status'],
                    'payment_method' => $row['payment_method'],
                    'user_account'   => $row['user_account'],
                    'user_password'  => $row['user_password'],
                    'school'         => $row['school'],
                    'courses'        => $row['courses'],
                    'course_name'    => $row['course_name'],
                    'create_time'    => $row['create_time'],
                );
            }
            $stmt->close();
        }
        exit(json_encode(array(
            'code' => 1,
            'msg'  => 'success',
            'data' => array('orders' => $orders, 'total' => intval($total), 'isAdmin' => $isAdmin),
        ), JSON_UNESCAPED_UNICODE));

    // ---------------- 店主：手动补单 ----------------
    case 'compensateOrder':
        $order_no = isset($array['order_no']) ? trim((string)$array['order_no']) : '';
        if ($order_no === '') {
            exit(json_encode(array('code' => -1, 'msg' => '参数错误')));
        }
        $order = $DB->prepare_getrow("SELECT * FROM wanzi_payment_orders WHERE order_no=? LIMIT 1", array($order_no));
        if (!$order) {
            exit(json_encode(array('code' => -1, 'msg' => '订单不存在')));
        }
        if ((int)$userrow['uid'] !== 1 && (int)$order['uid'] !== (int)$userrow['uid']) {
            exit(json_encode(array('code' => -1, 'msg' => '无权限')));
        }
        if ($order['status'] !== 'pending') {
            exit(json_encode(array('code' => -1, 'msg' => '状态错误')));
        }
        $DB->prepare_query("UPDATE wanzi_payment_orders SET status='completed', complete_time=? WHERE order_no=?", array($date, $order_no));
        exit(json_encode(array('code' => 1, 'msg' => '补单成功')));

    default:
        exit(json_encode(array('code' => -1, 'msg' => '未知接口')));
}
