<?php
$isAjax = isset($_GET['ajax']) && intval($_GET['ajax']) === 1;
if ($isAjax) {
    ob_start();
}
if (!defined('IN_CRONLITE')) {
    define('IN_CRONLITE', true);
}
include 'confing/common.php';
if (!isset($islogin) || intval($islogin) !== 1 || !isset($userrow['uid']) || intval($userrow['uid']) !== 1) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode(array('code' => -1, 'msg' => '无权限访问'), JSON_UNESCAPED_UNICODE));
}
$ajaxJsonReturn = function ($code, $msg, $data = null) use (&$isAjax) {
    if ($isAjax) {
        if (ob_get_length() !== false) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        $payload = array('code' => intval($code), 'msg' => strval($msg));
        if ($data !== null) {
            $payload['data'] = $data;
        }
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (function_exists('jsonReturn')) {
        jsonReturn($code, $msg, $data);
        return;
    }
    echo $msg;
};
$hid = isset($_GET['hid']) ? intval($_GET['hid']) : 1;
//对接本站的货源id，一般在货源页面查看，填错了会有问题请自行检查
$pricee = isset($_GET['pricee']) ? floatval($_GET['pricee']) : 1.5;
//5代表29系统如果你的顶级费率是0.2，填5=跟源站价格完全相同，其他自行倍数计算
$dockcro = isset($_GET['dockcro']) ? intval($_GET['dockcro']) : 1;
//是否新建分类填1会克隆源站的所有分类，填0只会上架商品
$skipCategories = array();
// 替换成您实际要跳过的上游分类 ID 格式以此类推，填了代表不上架也不更新这几个分类的项目
$calc = isset($_GET['calc']) ? intval($_GET['calc']) : 2;
// 计算方式统一为三档：calc=1 成本×倍率（默认，1.5=加价50%） / calc=0 成本+固定加价 / calc=2 成本×倍率×5(29系统费率)
if ($calc !== 0 && $calc !== 1 && $calc !== 2) {
    $calc = 1;
}
$skipExisting = isset($_GET['skipExisting']) ? intval($_GET['skipExisting']) : 0;
if ($skipExisting !== 0 && $skipExisting !== 1) {
    $skipExisting = 0;
}
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;

// 统一价格计算函数：与前台「加价计算模板」一一对应，保证预览与实际上架完全一致
$calcPrice = function ($basePrice, $pricee, $calc) {
    $basePrice = floatval($basePrice);
    $pricee = floatval($pricee);
    if ($calc === 0) {
        return number_format($basePrice + $pricee, 2, '.', '');
    } elseif ($calc === 1) {
        return number_format($basePrice * $pricee, 2, '.', '');
    }
    return number_format($basePrice * $pricee * 5, 2, '.', '');
};

// ============ 预览：拉取上游商品列表 + 成本价 + 本地是否已存在 ============
if ($act == 'preview') {
    if (!$isAjax) {
        $ajaxJsonReturn(-1, '仅支持 ajax=1 调用');
    }
    if ($hid <= 0) {
        $ajaxJsonReturn(-1, '请选择货源');
    }
    $a = $DB->prepare_getrow("SELECT * FROM qingka_wangke_huoyuan WHERE hid=? LIMIT 1", array($hid));
    if (!$a) {
        $ajaxJsonReturn(-1, '货源信息不存在');
    }
    $data = array("uid" => $a["user"], "key" => $a["pass"]);
    $er_url = "{$a["url"]}/api.php?act=getclass";
    $result = get_url($er_url, $data);
    $result1 = json_decode($result, true);
    if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"]) || !is_array($result1["data"])) {
        $ajaxJsonReturn(-1, '上游 API 返回格式错误或缺失');
    }

    // 本地已存在的商品（按 noun = 上游 cid）
    $existsMap = array();
    $rsEx = $DB->prepare_query("SELECT noun FROM qingka_wangke_class WHERE docking=?", array($hid));
    if ($rsEx) {
        $rsExData = $rsEx->get_result();
        while ($r = $rsExData->fetch_assoc()) {
            $existsMap[strval($r['noun'])] = 1;
        }
        $rsEx->close();
    }

    $items = array();
    $limit = 500;
    $n = 0;
    foreach ($result1["data"] as $v) {
        if ($n >= $limit) break;
        $cid = isset($v['cid']) ? strval($v['cid']) : '';
        if ($cid === '') continue;
        $cost = isset($v['price']) ? floatval($v['price']) : 0;
        $final = $calcPrice($cost, $pricee, $calc);
        $items[] = array(
            'cid'        => $cid,
            'name'       => isset($v['name']) ? strval($v['name']) : '',
            'fenlei'     => isset($v['fenlei']) ? strval($v['fenlei']) : '',
            'fenleiname' => isset($v['fenleiname']) ? strval($v['fenleiname']) : '',
            'price'      => $cost,
            'final'      => floatval($final),
            'calc'       => $calc,
            'exists'     => isset($existsMap[$cid]) ? 1 : 0,
        );
        $n++;
    }

    $ajaxJsonReturn(1, 'ok', array(
        'total' => count($result1["data"]),
        'shown' => count($items),
        'calc'  => $calc,
        'items' => $items,
    ));
}

if ($act == 'cookie') {
    qcookie();
} elseif ($act == 'yijiankelong_step') {
    if (!$isAjax) {
        $ajaxJsonReturn(-1, '仅支持 ajax=1 调用');
    }
    if (session_status() !== PHP_SESSION_ACTIVE) {
        @session_start();
    }
    $token = isset($_GET['token']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$_GET['token']) : '';
    $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
    $batchSize = isset($_GET['batchSize']) ? intval($_GET['batchSize']) : 50;
    if ($batchSize <= 0 || $batchSize > 200) {
        $batchSize = 50;
    }

    if (!isset($_SESSION['yijiankelong_state'])) {
        $_SESSION['yijiankelong_state'] = array();
    }

    $lines = array();

    if ($token === '' || !isset($_SESSION['yijiankelong_state'][$token])) {
        $token = 'yjk_' . bin2hex(random_bytes(8));
        $a = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$hid}'");
        if (!$a) {
            $ajaxJsonReturn(-1, '货源信息不存在');
        }
        $data = array("uid" => $a["user"], "key" => $a["pass"]);
        $er_url = "{$a["url"]}/api.php?act=getclass";
        $result = get_url($er_url, $data);
        $result1 = json_decode($result, true);
        if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"]) || !is_array($result1["data"])) {
            $ajaxJsonReturn(-1, 'API 返回数据格式错误或缺失');
        }
        $categories = $result1["data"];

        $fenleiIds = array();
        foreach ($categories as $v0) {
            if (isset($v0['fenlei'])) $fenleiIds[] = intval($v0['fenlei']);
        }
        $fenleiIds = array_values(array_unique($fenleiIds));

        $existFenlei = array();
        if (count($fenleiIds) > 0) {
            $inFenlei = implode(',', array_map('intval', $fenleiIds));
            $rsFenlei = $DB->query("SELECT id FROM qingka_wangke_fenlei WHERE id IN ({$inFenlei})");
            if ($rsFenlei) {
                while ($r = $DB->fetch($rsFenlei)) {
                    $existFenlei[intval($r['id'])] = 1;
                }
            }
        }

        $existProduct = array();
        $rsProd = $DB->query("SELECT noun FROM qingka_wangke_class WHERE docking='{$hid}'");
        if ($rsProd) {
            while ($r = $DB->fetch($rsProd)) {
                $existProduct[strval($r['noun'])] = 1;
            }
        }

        $_SESSION['yijiankelong_state'][$token] = array(
            'categories' => $categories,
            'existFenlei' => $existFenlei,
            'existProduct' => $existProduct,
            'inserted' => 0,
            'updated' => 0,
            'skipped' => 0,
            'processed' => 0,
            'hid' => $hid,
            'pricee' => $pricee,
            'dockcro' => $dockcro,
            'calc' => $calc,
            'skipExisting' => $skipExisting,
        );

        $lines[] = '开始执行：hid=' . $hid . ' price=' . $pricee . ' calc=' . $calc . ' skipExisting=' . $skipExisting . ' dockcro=' . $dockcro;
        $lines[] = '上游返回条数: ' . count($categories);
    }

    $state = &$_SESSION['yijiankelong_state'][$token];
    $categories = $state['categories'];
    $total = count($categories);
    $offset = max(0, $offset);

    if ($state['dockcro'] == 1) {
        $sliceForCategory = array_slice($categories, $offset, $batchSize);
        foreach ($sliceForCategory as $value) {
            if (!isset($value['fenlei'])) continue;
            if (in_array($value['fenlei'], $skipCategories)) {
                continue;
            }
            $fid = intval($value['fenlei']);
            if (!isset($state['existFenlei'][$fid])) {
                $fenleiname = isset($value['fenleiname']) ? $value['fenleiname'] : '';
                $fenleiname = $DB->escape($fenleiname);
                $DB->query("INSERT INTO qingka_wangke_fenlei (id, sort, name, status, time) VALUES ('{$fid}', '0', '{$fenleiname}', '1', NOW())");
                $state['existFenlei'][$fid] = 1;
            }
        }
    }

    $slice = array_slice($categories, $offset, $batchSize);
    foreach ($slice as $value) {
        if (in_array($value['fenlei'], $skipCategories)) {
            $state['processed']++;
            continue;
        }
        $basePrice = isset($value['price']) ? floatval($value['price']) : 0;
        if ($state['calc'] === 0) {
            $price = $basePrice + floatval($state['pricee']);
        } elseif ($state['calc'] === 1) {
            $price = $basePrice * floatval($state['pricee']);
        } else {
            $price = $basePrice * floatval($state['pricee']) * 5;
        }

        $sort = $state['inserted'] + $state['updated'] + 1;
        $cid = isset($value['cid']) ? strval($value['cid']) : '';
        $content = isset($value['content']) ? $value['content'] : '';
        $name = isset($value['name']) ? $value['name'] : '';
        $fenlei = isset($value['fenlei']) ? intval($value['fenlei']) : 0;
        $upConfig = isset($value['config']) ? (is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE)) : '';
        $upRemarks = isset($value['remarks']) ? (is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE)) : '';
        if ($cid === '') {
            $state['processed']++;
            continue;
        }

        if (isset($state['existProduct'][$cid])) {
            if ($state['skipExisting'] == 1) {
                $state['skipped']++;
            } else {
                $contentEsc = $DB->escape($content);
                $setSql = "price='{$price}', content='{$contentEsc}'";
                if (array_key_exists('config', $value)) {
                    $setSql .= ", config='{$DB->escape($upConfig)}'";
                }
                if (array_key_exists('remarks', $value)) {
                    $setSql .= ", remarks='{$DB->escape($upRemarks)}'";
                }
                $DB->query("UPDATE qingka_wangke_class SET {$setSql} WHERE docking='{$hid}' AND noun='{$cid}'");
                $state['updated']++;
            }
        } else {
            $nameEsc = $DB->escape($name);
            $contentEsc = $DB->escape($content);
            $DB->query("INSERT INTO qingka_wangke_class (name, getnoun, noun, fenlei, queryplat, docking, price, sort, content, config, remarks, addtime, status) VALUES ('{$nameEsc}', '{$cid}', '{$cid}', '{$fenlei}', '{$hid}', '{$hid}', '{$price}', '{$sort}', '{$contentEsc}', '{$DB->escape($upConfig)}', '{$DB->escape($upRemarks)}', NOW(), '1')");
            $state['inserted']++;
            $state['existProduct'][$cid] = 1;
        }

        $state['processed']++;
    }

    $done = $state['processed'] >= $total;
    $lines[] = '已处理商品: ' . $state['processed'] . ' / ' . $total . '（新增 ' . $state['inserted'] . '，更新 ' . $state['updated'] . '，跳过 ' . $state['skipped'] . '）';

    $payload = array(
        'token' => $token,
        'offset' => $state['processed'],
        'batchSize' => $batchSize,
        'total' => $total,
        'processed' => $state['processed'],
        'inserted' => $state['inserted'],
        'updated' => $state['updated'],
        'skipped' => $state['skipped'],
        'done' => $done ? 1 : 0,
        'lines' => $lines,
    );

    if ($done) {
        unset($_SESSION['yijiankelong_state'][$token]);
    }

    $ajaxJsonReturn(1, 'ok', $payload);
} elseif ($act == 'yijiankelong') {
    if (!$isAjax) {
        @set_time_limit(0);
        @ini_set('output_buffering', 'off');
        @ini_set('zlib.output_compression', '0');
        while (ob_get_level() > 0) {
            @ob_end_flush();
        }
        @ob_implicit_flush(1);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>一键克龙执行中</title>';
        echo '<style>html,body{height:100%}body{font-family:monospace;background:#0b1220;color:#e5e7eb;padding:14px;overflow:auto;scrollbar-width:none;-ms-overflow-style:none}body::-webkit-scrollbar{display:none;width:0;height:0}*::-webkit-scrollbar{display:none;width:0;height:0}.line{margin:2px 0;white-space:pre-wrap;word-break:break-all}.ok{color:#34d399}.warn{color:#fbbf24}.err{color:#fb7185}</style>';
        echo '</head><body><div class="line">开始执行：hid=' . htmlspecialchars((string)$hid) . ' pricee=' . htmlspecialchars((string)$pricee) . ' dockcro=' . htmlspecialchars((string)$dockcro) . '</div>';
        echo '<script>setInterval(function(){try{window.scrollTo(0,document.body.scrollHeight);}catch(e){}},600);</script>';
        echo str_repeat(' ', 1024);
        flush();
    }
    $out = function ($msg, $cls = '') use (&$isAjax) {
        if ($isAjax) return;
        $c = $cls ? (' ' . $cls) : '';
        echo '<div class="line' . $c . '">' . htmlspecialchars((string)$msg) . '</div>';
        echo str_repeat(' ', 256);
        flush();
    };
    $out('读取货源信息...');
    $a = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$hid}'");
    if (!$a) {
        $ajaxJsonReturn(-1, "货源信息不存在");
    }
    $data = array("uid" => $a["user"], "key" => $a["pass"]);
    $er_url = "{$a["url"]}/api.php?act=getclass";
    $out('请求上游分类/商品列表: ' . $er_url);
    $result = get_url($er_url, $data);
    $result1 = json_decode($result, true);
    if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
        $ajaxJsonReturn(-1, "API 返回数据格式错误或缺失");
    }
    $categories = $result1["data"];
    $out('上游返回条数: ' . count($categories), 'ok');
    $numItemsInserted = 0;
    $numItemsUpdated = 0;
    $fenleiIds = array();
    $cidList = array();
    foreach ($categories as $v0) {
        if (isset($v0['fenlei'])) $fenleiIds[] = intval($v0['fenlei']);
        if (isset($v0['cid'])) $cidList[] = strval($v0['cid']);
    }
    $fenleiIds = array_values(array_unique($fenleiIds));
    $cidList = array_values(array_unique($cidList));
    $out('预加载本地分类/商品索引...');
    $existFenlei = array();
    if (count($fenleiIds) > 0) {
        $inFenlei = implode(',', array_map('intval', $fenleiIds));
        $rsFenlei = $DB->query("SELECT id FROM qingka_wangke_fenlei WHERE id IN ({$inFenlei})");
        if ($rsFenlei) {
            while ($r = $DB->fetch($rsFenlei)) {
                $existFenlei[intval($r['id'])] = 1;
            }
        }
    }
    $existProduct = array();
    $rsProd = $DB->query("SELECT noun FROM qingka_wangke_class WHERE docking='{$hid}'");
    if ($rsProd) {
        while ($r = $DB->fetch($rsProd)) {
            $existProduct[strval($r['noun'])] = 1;
        }
    }
    $out('索引完成：本地已存在分类=' . count($existFenlei) . ' 商品=' . count($existProduct), 'ok');
    if ($dockcro == 1) {
        $out('开始同步分类...');
        foreach ($categories as $value) {
            if (in_array($value['fenlei'], $skipCategories)) {
                continue;
            }
            if (empty($category) || $value['fenlei'] == $category) {
                $fid = intval($value['fenlei']);
                if (!isset($existFenlei[$fid])) {
                    $DB->query("INSERT INTO qingka_wangke_fenlei (id, sort, name, status, time) VALUES ('{$value['fenlei']}', '0', '{$value['fenleiname']}', '1', NOW())");
                    $existFenlei[$fid] = 1;
                }
            }
        }
        $out('分类同步完成', 'ok');
    }
    $out('开始同步商品...');
    $processed = 0;
    foreach ($categories as $value) {
        if (in_array($value['fenlei'], $skipCategories)) {
            continue;
        }
        if (empty($category) || $value['fenlei'] == $category) {
            $price = $calcPrice($value['price'], $pricee, $calc);
            $sort = $numItemsInserted + $numItemsUpdated + 1;
            $cid = strval($value['cid']);
            $upConfig = isset($value['config']) ? (is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE)) : '';
            $upRemarks = isset($value['remarks']) ? (is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE)) : '';
            if (isset($existProduct[$cid])) {
                $setSql = "price='{$price}', content='{$value['content']}'";
                if (array_key_exists('config', $value)) {
                    $setSql .= ", config='{$DB->escape($upConfig)}'";
                }
                if (array_key_exists('remarks', $value)) {
                    $setSql .= ", remarks='{$DB->escape($upRemarks)}'";
                }
                $DB->query("UPDATE qingka_wangke_class SET {$setSql} WHERE docking='{$hid}' AND noun='{$value['cid']}'");
                $numItemsUpdated++;
            } else {
                $DB->query("INSERT INTO qingka_wangke_class (name, getnoun, noun, fenlei, queryplat, docking, price, sort, content, config, remarks, addtime, status) \r\n                            VALUES ('{$value['name']}', '{$value['cid']}', '{$value['cid']}', '{$value['fenlei']}', '{$hid}', '{$hid}', '{$price}', '{$sort}', '{$value['content']}', '{$DB->escape($upConfig)}', '{$DB->escape($upRemarks)}', NOW(), '1')");
                $numItemsInserted++;
                $existProduct[$cid] = 1;
            }
            $processed++;
            if ($processed % 50 === 0) {
                $out('已处理商品: ' . $processed . ' / ' . count($categories) . ' （新增 ' . $numItemsInserted . '，更新 ' . $numItemsUpdated . '）');
            }
        }
    }
    $msg = "本次对接上架了{$numItemsInserted}个新商品，更新了{$numItemsUpdated}个商品的价格" . ($dockcro == 1 ? "，分类信息已更新" : "");
    if ($isAjax) {
        $ajaxJsonReturn(1, $msg, array(
            'inserted' => $numItemsInserted,
            'updated' => $numItemsUpdated,
            'dockcro' => $dockcro,
            'hid' => $hid,
            'pricee' => $pricee,
        ));
    }
    $out($msg, 'ok');
    echo '</body></html>';
} elseif ($act == 'gengxinjiage') {
    $a = $DB->get_row("SELECT * FROM qingka_wangke_huoyuan WHERE hid='{$hid}'");
    if (!$a) {
        $ajaxJsonReturn(-1, "货源信息不存在");
    }
    $data = array("uid" => $a["user"], "key" => $a["pass"]);
    $er_url = "{$a["url"]}/api.php?act=getclass";
    $result = get_url($er_url, $data);
    $result1 = json_decode($result, true);
    if (json_last_error() !== JSON_ERROR_NONE || !isset($result1["data"])) {
        $ajaxJsonReturn(-1, "API 返回数据格式错误或缺失");
    }
    $categories = $result1["data"];
    $numItemsUpdated = 0;
    foreach ($categories as $value) {
        if (in_array($value['fenlei'], $skipCategories)) {
            continue;
        }
        $price = $calcPrice($value['price'], $pricee, $calc);
        $upConfig = isset($value['config']) ? (is_string($value['config']) ? $value['config'] : json_encode($value['config'], JSON_UNESCAPED_UNICODE)) : '';
        $upRemarks = isset($value['remarks']) ? (is_string($value['remarks']) ? $value['remarks'] : json_encode($value['remarks'], JSON_UNESCAPED_UNICODE)) : '';
        $existingProduct = $DB->get_row("SELECT * FROM qingka_wangke_class WHERE docking='{$hid}' AND noun='{$value['cid']}'");
        if ($existingProduct) {
            $setSql = "price='{$price}', content='{$value['content']}'";
            if (array_key_exists('config', $value)) {
                $setSql .= ", config='{$DB->escape($upConfig)}'";
            }
            if (array_key_exists('remarks', $value)) {
                $setSql .= ", remarks='{$DB->escape($upRemarks)}'";
            }
            $DB->query("UPDATE qingka_wangke_class SET {$setSql} WHERE docking='{$hid}' AND noun='{$value['cid']}'");
            $numItemsUpdated++;
        }
    }
    $ajaxJsonReturn(1, "本次更新了{$numItemsUpdated}个商品的价格", array(
        'updated' => $numItemsUpdated,
        'hid' => $hid,
        'pricee' => $pricee,
    ));
}
