<?php
include('headiwk.php'); 
$today_orders = 0;
$total_orders = 0;
$online_agents = 0;
$total_agents = 0;
$yesterday_orders = 0;
$week_orders = 0;
$month_orders = 0;
$week_chart_data = [];
$month_chart_data = [];
 $yesterday_rank_data = [];
 $yesterday_rank_total = 0;

$cache_version = 2;
$stats_cache_key = 'main_dashboard_' . ($userrow['uid'] ?? 'guest');
$redis_enabled = isset($redis) && $redis instanceof Redis;
$stats_cache_data = null;
$stats_cache_valid = false;

if ($redis_enabled) {
    try {
        $cached_payload = $redis->get($stats_cache_key);
        if ($cached_payload) {
            $stats_cache_data = json_decode($cached_payload, true);
        }

    if (!empty($stats_cache_data['yesterday_rank_data']) && is_array($stats_cache_data['yesterday_rank_data'])) {
        foreach ($stats_cache_data['yesterday_rank_data'] as $item) {
            $yesterday_rank_data[] = [
                'name' => $item['name'] ?? '已下架商品',
                'value' => (int)($item['value'] ?? 0)
            ];
        }
    }
    $yesterday_rank_total = (int)($stats_cache_data['yesterday_rank_total'] ?? 0);
    } catch (Exception $e) {
        $redis_enabled = false;
    }
}

if (is_array($stats_cache_data) && ($stats_cache_data['version'] ?? 0) === $cache_version) {
    $today_orders = (int)($stats_cache_data['today_orders'] ?? 0);
    $total_orders = (int)($stats_cache_data['total_orders'] ?? 0);
    $online_agents = (int)($stats_cache_data['online_agents'] ?? 0);
    $total_agents = (int)($stats_cache_data['total_agents'] ?? 0);
    $yesterday_orders = (int)($stats_cache_data['yesterday_orders'] ?? 0);
    $week_orders = (int)($stats_cache_data['week_orders'] ?? 0);
    $month_orders = (int)($stats_cache_data['month_orders'] ?? 0);

    if (!empty($stats_cache_data['week_chart_data']) && is_array($stats_cache_data['week_chart_data'])) {
        foreach ($stats_cache_data['week_chart_data'] as $point) {
            $week_chart_data[] = [
                'date' => $point['date'] ?? '',
                'count' => (int)($point['count'] ?? 0)
            ];
        }
    }

    if (!empty($stats_cache_data['month_chart_data']) && is_array($stats_cache_data['month_chart_data'])) {
        foreach ($stats_cache_data['month_chart_data'] as $point) {
            $month_chart_data[] = [
                'date' => $point['date'] ?? '',
                'count' => (int)($point['count'] ?? 0)
            ];
        }
    }

    $stats_cache_valid = true;
}

$yesterday = date('Y-m-d 00:00:00', strtotime('-1 day'));
$week_ago = date('Y-m-d 00:00:00', strtotime('-7 days'));
$month_ago = date('Y-m-d 00:00:00', strtotime('-30 days'));

if (!$stats_cache_valid) {
    $order_stats_defaults = [
        'today' => 0,
        'yesterday' => 0,
        'week' => 0,
        'month' => 0,
        'total' => 0,
    ];
    if ($userrow['uid'] != "1") {
        $order_stats_sql = "SELECT 
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS today,
                SUM(CASE WHEN addtime >= ? AND addtime < ? THEN 1 ELSE 0 END) AS yesterday,
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS week,
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS month,
                COUNT(*) AS total
            FROM qingka_wangke_order
            WHERE uid = ?";
        $order_params = [$jtdate, $yesterday, $jtdate, $week_ago, $month_ago, $userrow['uid']];
        $agent_stats_sql = "SELECT 
                SUM(CASE WHEN endtime > ? THEN 1 ELSE 0 END) AS online,
                COUNT(*) AS total
            FROM qingka_wangke_user
            WHERE uid = ?";
        $agent_params = [$jtdate, $userrow['uid']];
    } else {
        $order_stats_sql = "SELECT 
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS today,
                SUM(CASE WHEN addtime >= ? AND addtime < ? THEN 1 ELSE 0 END) AS yesterday,
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS week,
                SUM(CASE WHEN addtime > ? THEN 1 ELSE 0 END) AS month,
                COUNT(*) AS total
            FROM qingka_wangke_order";
        $order_params = [$jtdate, $yesterday, $jtdate, $week_ago, $month_ago];
        $agent_stats_sql = "SELECT 
                SUM(CASE WHEN endtime > ? THEN 1 ELSE 0 END) AS online,
                COUNT(*) AS total
            FROM qingka_wangke_user";
        $agent_params = [$jtdate];
    }

    $order_stats_stmt = $DB->prepare_query($order_stats_sql, $order_params);
    $order_stats = $order_stats_defaults;
    if ($order_stats_stmt instanceof mysqli_stmt) {
        $order_result = $order_stats_stmt->get_result();
        if ($order_result) {
            $order_stats = $order_result->fetch_assoc() ?: $order_stats_defaults;
            $order_result->free();
        }
        $order_stats_stmt->close();
    }

    $today_orders = (int)($order_stats['today'] ?? 0);
    $yesterday_orders = (int)($order_stats['yesterday'] ?? 0);
    $week_orders = (int)($order_stats['week'] ?? 0);
    $month_orders = (int)($order_stats['month'] ?? 0);
    $total_orders = (int)($order_stats['total'] ?? 0);

    $agent_stats_stmt = $DB->prepare_query($agent_stats_sql, $agent_params);
    $agent_stats = ['online' => 0, 'total' => 0];
    if ($agent_stats_stmt instanceof mysqli_stmt) {
        $agent_result = $agent_stats_stmt->get_result();
        if ($agent_result) {
            $agent_stats = $agent_result->fetch_assoc() ?: $agent_stats;
            $agent_result->free();
        }
        $agent_stats_stmt->close();
    }

    $online_agents = (int)($agent_stats['online'] ?? 0);
    $total_agents = (int)($agent_stats['total'] ?? 0);

    // 优化：使用GROUP BY一次性查询周数据，避免循环查询
    $week_start = date('Y-m-d 00:00:00', strtotime('-6 days'));
    $week_end = date('Y-m-d 23:59:59', strtotime('today'));
    if ($userrow['uid'] != "1") {
        $sql = "SELECT DATE(addtime) as order_date, COUNT(*) as cnt 
                FROM qingka_wangke_order 
                WHERE addtime >= ? AND addtime <= ? AND uid = ?
                GROUP BY DATE(addtime)";
        $week_results = $DB->prepare_query($sql, [$week_start, $week_end, $userrow['uid']]);
    } else {
        $sql = "SELECT DATE(addtime) as order_date, COUNT(*) as cnt 
                FROM qingka_wangke_order 
                WHERE addtime >= ? AND addtime <= ?
                GROUP BY DATE(addtime)";
        $week_results = $DB->prepare_query($sql, [$week_start, $week_end]);
    }

    $week_data_map = [];
    if ($week_results instanceof mysqli_stmt) {
        $week_result_set = $week_results->get_result();
        if ($week_result_set) {
            while ($row = $week_result_set->fetch_assoc()) {
                $week_data_map[$row['order_date']] = intval($row['cnt']);
            }
            $week_result_set->free();
        }
        $week_results->close();
    }

    $week_chart_data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date_key = date('Y-m-d', strtotime("-$i days"));
        $week_chart_data[] = [
            'date' => date('m-d', strtotime("-$i days")),
            'count' => $week_data_map[$date_key] ?? 0
        ];
    }

    // 优化：使用GROUP BY一次性查询月数据，避免循环查询
    $month_start = date('Y-m-d 00:00:00', strtotime('-30 days'));
    if ($userrow['uid'] != "1") {
        $sql = "SELECT DATE(addtime) as order_date, COUNT(*) as cnt 
                FROM qingka_wangke_order 
                WHERE addtime >= ? AND uid = ?
                GROUP BY DATE(addtime)";
        $month_results = $DB->prepare_query($sql, [$month_start, $userrow['uid']]);
    } else {
        $sql = "SELECT DATE(addtime) as order_date, COUNT(*) as cnt 
                FROM qingka_wangke_order 
                WHERE addtime >= ?
                GROUP BY DATE(addtime)";
        $month_results = $DB->prepare_query($sql, [$month_start]);
    }

    $month_data_map = [];
    if ($month_results instanceof mysqli_stmt) {
        $month_result_set = $month_results->get_result();
        if ($month_result_set) {
            while ($row = $month_result_set->fetch_assoc()) {
                $month_data_map[$row['order_date']] = intval($row['cnt']);
            }
            $month_result_set->free();
        }
        $month_results->close();
    }

    $month_chart_data = [];
    for ($i = 27; $i >= 0; $i -= 3) {
        $count = 0;
        for ($j = 0; $j < 3; $j++) {
            $offset = $i - $j;
            if ($offset < 0) {
                break;
            }
            $date_key = date('Y-m-d', strtotime("-$offset days"));
            $count += $month_data_map[$date_key] ?? 0;
        }
        $month_chart_data[] = [
            'date' => date('m-d', strtotime("-$i days")),
            'count' => $count
        ];
    }

    // 昨日销量排行榜（按商品聚合）
    $rank_where = "TO_DAYS(o.addtime) = TO_DAYS(NOW()) - 1";
    $rank_params = [];
    if ($userrow['uid'] != "1") {
        $rank_where .= " AND o.uid = ?";
        $rank_params[] = $userrow['uid'];
    }
    $rank_sql = "SELECT o.cid AS cid, COUNT(*) AS cnt, COALESCE(c.name, '已下架商品') AS name
                FROM qingka_wangke_order o
                LEFT JOIN qingka_wangke_class c ON c.cid = o.cid
                WHERE {$rank_where}
                GROUP BY o.cid, c.name
                ORDER BY cnt DESC
                LIMIT 8";
    $rank_stmt = $DB->prepare_query($rank_sql, $rank_params);
    $yesterday_rank_data = [];
    $yesterday_rank_total = 0;
    if ($rank_stmt instanceof mysqli_stmt) {
        $rank_rs = $rank_stmt->get_result();
        if ($rank_rs) {
            while ($row = $rank_rs->fetch_assoc()) {
                $cnt = (int)($row['cnt'] ?? 0);
                $yesterday_rank_total += $cnt;
                $yesterday_rank_data[] = [
                    'name' => (string)($row['name'] ?? '已下架商品'),
                    'value' => $cnt,
                ];
            }
            $rank_rs->free();
        }
        $rank_stmt->close();
    }

    $stats_cache_data = [
        'version' => $cache_version,
        'today_orders' => $today_orders,
        'total_orders' => $total_orders,
        'online_agents' => $online_agents,
        'total_agents' => $total_agents,
        'yesterday_orders' => $yesterday_orders,
        'week_orders' => $week_orders,
        'month_orders' => $month_orders,
        'week_chart_data' => $week_chart_data,
        'month_chart_data' => $month_chart_data,
        'yesterday_rank_total' => $yesterday_rank_total,
        'yesterday_rank_data' => $yesterday_rank_data,
    ];

    if ($redis_enabled) {
        try {
            $redis->setex($stats_cache_key, 60, json_encode($stats_cache_data, JSON_UNESCAPED_UNICODE));
        } catch (Exception $e) {
            // 忽略缓存写入失败，避免影响主流程
        }
    }
}

$system_notices = [];
$user_notices = [];

$scroll_notice = $conf['scroll_notice'] ?? '';

if ($userrow['uid'] != "1") {
    $superior_cache_key = 'home_superior_notice_' . ($userrow['uuid'] ?? '');
    $cached_superior_notice = null;
    if ($redis_enabled && !empty($superior_cache_key)) {
        try {
            $cached_superior_notice = $redis->get($superior_cache_key);
        } catch (Exception $e) {
            $cached_superior_notice = null;
        }
    }
    if (is_string($cached_superior_notice) && $cached_superior_notice !== '') {
        $user_notices = $cached_superior_notice;
    } else {
        $superior_sql = "SELECT notice FROM qingka_wangke_user WHERE uid = ?";
        $superior_result = $DB->prepare_getrow($superior_sql, [$userrow['uuid']]);
        $user_notices = $superior_result['notice'] ?? '';
        if ($redis_enabled && !empty($superior_cache_key)) {
            try {
                $redis->setex($superior_cache_key, 60, (string)$user_notices);
            } catch (Exception $e) {
                // 忽略缓存写入失败
            }
        }
    }
}

$zhiya_info = [];
$has_zhiya = false;
$zhiya_cache_key = 'home_zhiya_' . ($userrow['uid'] ?? '0');
$cached_zhiya_payload = null;
if ($redis_enabled && !empty($zhiya_cache_key)) {
    try {
        $cached_zhiya_payload = $redis->get($zhiya_cache_key);
    } catch (Exception $e) {
        $cached_zhiya_payload = null;
    }
}
if (is_string($cached_zhiya_payload) && $cached_zhiya_payload !== '') {
    $cached_zhiya_data = json_decode($cached_zhiya_payload, true);
    if (is_array($cached_zhiya_data)) {
        $zhiya_info = $cached_zhiya_data['zhiya_info'] ?? [];
        $has_zhiya = !empty($cached_zhiya_data['has_zhiya']);
    }
} else {
    try {
        $sql = "SELECT zr.*, zc.discount_rate, zc.days, zc.category_id, f.name as category_name, zr.endtime, zr.money
                FROM qingka_wangke_zhiya_records zr
                LEFT JOIN qingka_wangke_zhiya_config zc ON zc.id = zr.config_id
                LEFT JOIN qingka_wangke_fenlei f ON f.id = zc.category_id
                WHERE zr.uid = ? AND zr.status = 1
                ORDER BY zr.id DESC";
        $zhiya_records = $DB->prepare_query($sql, [$userrow['uid']]);
        
        if ($zhiya_records) {
            while ($row = $DB->fetch($zhiya_records)) {
                if (!empty($row['endtime'])) {
                    $endtime = strtotime($row['endtime']);
                    $now = time();
                    $days_left = ceil(($endtime - $now) / 86400);
                    
                    if ($days_left > 0) {
                        $has_zhiya = true;
                        $zhiya_info[] = [
                            'category_name' => $row['category_name'] ?? '未知分类',
                            'discount_rate' => floatval($row['discount_rate'] ?? 1),
                            'days_left' => $days_left,
                            'endtime' => $row['endtime'],
                            'amount' => floatval($row['money'] ?? 0)
                        ];
                    }
                }
            }
        }
        if ($redis_enabled && !empty($zhiya_cache_key)) {
            try {
                $redis->setex($zhiya_cache_key, 60, json_encode([
                    'has_zhiya' => $has_zhiya,
                    'zhiya_info' => $zhiya_info,
                ], JSON_UNESCAPED_UNICODE));
            } catch (Exception $e) {
                // 忽略缓存写入失败
            }
        }
    } catch (Exception $e) {
        $zhiya_info = [];
    }
}

$achievements = [];
$has_recharge = false;
$total_recharge = floatval($userrow['zcz'] ?? 0);
if ($total_recharge > 0) {
    $has_recharge = true;
}
$achievements['first_recharge'] = ['completed' => $has_recharge,'progress' => $has_recharge ? 100 : 0,'current' => $has_recharge ? 1 : 0,'target' => 1,'icon' => 'mdi-cash-multiple','color' => '#f56c6c'];
$achievements['order_master'] = ['completed' => $total_orders >= 100,'progress' => min(100, ($total_orders / 100) * 100),'current' => $total_orders,'target' => 100,'icon' => 'mdi-file-document-multiple','color' => '#409eff'];
$achievements['promotion_star'] = ['completed' => $total_agents >= 10,'progress' => min(100, ($total_agents / 10) * 100),'current' => $total_agents,'target' => 10,'icon' => 'mdi-account-multiple-plus','color' => '#e6a23c'];
$register_time = strtotime($userrow['addtime'] ?? date('Y-m-d H:i:s'));
$days_since_register = floor((time() - $register_time) / 86400);
$achievements['loyal_user'] = ['completed' => $days_since_register >= 30,'progress' => min(100, ($days_since_register / 30) * 100),'current' => $days_since_register,'target' => 30,'icon' => 'mdi-heart','color' => '#f56c6c'];
$vip_target = 1000;
$achievements['super_vip'] = ['completed' => $total_recharge >= $vip_target,'progress' => min(100, ($total_recharge / $vip_target) * 100),'current' => $total_recharge,'target' => $vip_target,'icon' => 'mdi-crown','color' => '#e6a23c'];

$invite_rate_value = (isset($userrow['yqprice']) && $userrow['yqprice'] !== '') ? $userrow['yqprice'] : '';
$default_invite_rate = (isset($userrow['yqprice']) && $userrow['yqprice'] !== '') ? floatval($userrow['yqprice']) : floatval($userrow['addprice']);
$invite_code_value = $userrow['yqm'] ?? '';
$user_avatar_url = 'http://q2.qlogo.cn/headimg_dl?dst_uin=' . urlencode($userrow['user']) . '&spec=100';
$user_name_first_char = mb_substr($userrow['name'] ?? '', 0, 1);
?>
<link rel="stylesheet" href="../assets/css/element.css"><link rel="stylesheet" href="../assets/LightYear/css/materialdesignicons.min.css">
<script>
document.addEventListener('DOMContentLoaded', function () {
    try {
        var mode = localStorage.getItem('iwk_index_theme_mode') || localStorage.getItem('theme') || 'light';
        document.documentElement.classList.toggle('iwk-theme-dark', String(mode) === 'dark');
    } catch (e) {
        // ignore
    }
});
</script>
<style>:root{--bg-primary:#fff;--bg-secondary:#fff;--text-primary:#303133;--text-secondary:#606266;--border-color:#ebeef5;--shadow-sm:0 2px 12px rgba(0,0,0,0.08);--shadow-md:0 4px 20px rgba(0,0,0,0.12);--shadow-lg:0 6px 30px rgba(0,0,0,0.15);--radius-global:3px}
body,html{font-family:'Helvetica Neue',Helvetica,'PingFang SC','Hiragino Sans GB','Microsoft YaHei','微软雅黑',Arial,sans-serif;background:var(--bg-primary);font-size:14px;overflow-y:auto;overflow-x:hidden;scrollbar-width:none;-ms-overflow-style:none;box-sizing:border-box}
body::-webkit-scrollbar,html::-webkit-scrollbar{display:none}
*,::after,::before{box-sizing:border-box}
.main-container{max-width:100%;width:100%;margin:0;padding:20px 24px;box-sizing:border-box;overflow-x:hidden}
.el-dialog,.el-dialog *,.main-container *,.main-container ::after,.main-container ::before{border-radius:var(--radius-global)!important}
.welcome-header{background:#e3f2fd;border-radius:6px;padding:16px 24px;margin-bottom:20px;color:#1976d2;box-shadow:var(--shadow-sm);position:relative;overflow:hidden;border:1px solid #bbdefb}
.welcome-content{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:20px}
.welcome-text{display:flex;flex-direction:column;gap:6px;flex:1;min-width:0}
.welcome-text h2{font-size:22px;margin:0;font-weight:600;color:#1565c0}
.welcome-text p{font-size:14px;margin:0;color:#1976d2}
.notice-button{background:rgba(21,101,192,.08);border:1px solid #90caf9;color:#1565c0;padding:8px;border-radius:var(--radius-global);cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;line-height:1;width:36px;height:36px}
.notice-button:hover{background:rgba(21,101,192,.15)}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:24px}
.stat-card{background:var(--bg-secondary);border-radius:6px;padding:14px 56px 14px 14px;min-height:110px;box-shadow:var(--shadow-sm);cursor:pointer;position:relative;overflow:hidden;border:1px solid var(--border-color);display:flex;flex-direction:column;justify-content:center}
.stat-card::before{display:none}
.stat-card:hover{box-shadow:var(--shadow-md)}
.stat-card-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px}
.stat-icon{width:36px;height:36px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--icon-color);background:var(--icon-bg);position:absolute;right:14px;top:50%;transform:translateY(-50%)}
.stat-trend{font-size:12px;padding:4px 8px;border-radius:12px;font-weight:600}
.stat-trend.up{color:#67c23a;background:rgba(103,194,58,.1)}
.stat-trend.down{color:#f56c6c;background:rgba(245,108,108,.1)}
.stat-title{font-size:13px;color:var(--text-secondary);margin-bottom:4px;font-weight:500}
.stat-value{font-size:22px;font-weight:700;color:var(--text-primary);margin-bottom:2px}
.stat-subtitle{font-size:12px;color:var(--text-secondary);margin-top:6px;min-height:16px;line-height:16px}
.stat-subtitle-row{display:flex;align-items:center;justify-content:flex-start;gap:6px}
.stat-subtitle-row .stat-trend{margin-left:0}
.stat-card:first-child{--card-color:#90caf9;--icon-bg:#e3f2fd;--icon-color:#1976d2}
.stat-card:nth-child(2){--card-color:#ce93d8;--icon-bg:#f3e5f5;--icon-color:#7b1fa2}
.stat-card:nth-child(3){--card-color:#81c784;--icon-bg:#e8f5e9;--icon-color:#388e3c}
.stat-card:nth-child(4){--card-color:#ffb74d;--icon-bg:#fff3e0;--icon-color:#f57c00}
.stat-card:nth-child(5){--card-color:#ef5350;--icon-bg:#ffebee;--icon-color:#c62828}
.stat-card:nth-child(6){--card-color:#4db6ac;--icon-bg:#e0f2f1;--icon-color:#00796b}
.content-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px}
.info-card{background:var(--bg-secondary);border-radius:6px;box-shadow:var(--shadow-sm);overflow:hidden;border:1px solid var(--border-color)}
.card-header{padding:20px 24px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;background:#fff}
.card-title{font-size:18px;font-weight:600;color:var(--text-primary);margin:0;display:flex;align-items:center;gap:10px}
.card-content{padding:24px}
.user-profile{display:flex;align-items:center;gap:16px;margin-bottom:20px}
.user-avatar{width:80px;height:80px;border-radius:6px;object-fit:cover;border:2px solid #90caf9;box-shadow:0 2px 8px rgba(144,202,249,.3)}
.user-info-text h3{font-size:20px;font-weight:700;margin:0 0 8px 0;color:var(--text-primary)}
.user-info-text p{font-size:14px;margin:4px 0;color:var(--text-secondary)}
.user-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
.user-stat-item{padding:16px;background:#f5f7fa;border-radius:6px;text-align:center}
.user-stat-item:hover{box-shadow:var(--shadow-sm)}
.user-stat-value{font-size:24px;font-weight:700;color:var(--text-primary);margin-bottom:4px}
.user-stat-label{font-size:12px;color:var(--text-secondary)}
.quick-actions{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:16px}
.action-btn{padding:16px;background:var(--btn-bg);color:var(--btn-color);border:1px solid var(--btn-border);border-radius:6px;cursor:pointer;font-size:14px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 2px 4px rgba(0,0,0,.05)}
.action-btn:hover{box-shadow:0 4px 8px rgba(0,0,0,.1);background:var(--btn-hover)}
.action-btn:first-child{--btn-bg:#e3f2fd;--btn-color:#1976d2;--btn-border:#90caf9;--btn-hover:#bbdefb}
.action-btn:nth-child(2){--btn-bg:#f3e5f5;--btn-color:#7b1fa2;--btn-border:#ce93d8;--btn-hover:#e1bee7}
.action-btn:nth-child(3){--btn-bg:#e8f5e9;--btn-color:#388e3c;--btn-border:#81c784;--btn-hover:#c8e6c9}
.action-btn:nth-child(4){--btn-bg:#fff3e0;--btn-color:#f57c00;--btn-border:#ffb74d;--btn-hover:#ffe0b2}
.achievements-container{display:flex;flex-direction:column;gap:16px;max-height:500px;overflow-y:auto;padding-right:8px;scrollbar-width:none;-ms-overflow-style:none}
.achievements-container::-webkit-scrollbar{display:none}
.achievement-item{background:#f5f7fa;border-radius:8px;padding:14px 16px;position:relative;overflow:hidden}
.achievement-item:hover{box-shadow:var(--shadow-sm)}
.achievement-item.completed{background:linear-gradient(135deg,#e8f5e9 0,#f1f8f4 100%)}
.achievement-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.achievement-left{display:flex;align-items:center;gap:12px;flex:1}
.achievement-icon{width:42px;height:42px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;background:var(--achievement-color);box-shadow:0 2px 8px rgba(0,0,0,.15)}
.achievement-item.completed .achievement-icon{background:#67c23a}
.achievement-info{flex:1}
.achievement-name{font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:3px;display:flex;align-items:center;gap:6px}
.achievement-desc{font-size:12px;color:var(--text-secondary)}
.achievement-status{text-align:right}
.achievement-badge{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:12px;font-size:12px;font-weight:600;margin-bottom:4px}
.achievement-badge.completed{background:#67c23a;color:#fff}
.achievement-badge.in-progress{background:#409eff;color:#fff}
.achievement-progress-text{font-size:14px;font-weight:600;color:var(--text-primary)}
.achievement-progress-bar{width:100%;height:6px;background:#e4e7ed;border-radius:3px;overflow:hidden;position:relative}
.achievement-progress-fill{height:100%;background:var(--achievement-color);border-radius:4px;position:relative;overflow:hidden}
.achievement-item.completed .achievement-progress-fill{background:linear-gradient(90deg,#67c23a 0,#85ce61 100%)}
.achievement-stats{display:flex;justify-content:space-between;align-items:center;padding:14px;background:linear-gradient(135deg,#e3f2fd 0,#f5f7fa 100%);border-radius:8px;margin-bottom:14px}
.achievement-stat-item{text-align:center;flex:1}
.achievement-stat-value{font-size:24px;font-weight:700;color:#1976d2;margin-bottom:4px}
.achievement-stat-label{font-size:12px;color:var(--text-secondary)}
.empty-state{text-align:center;padding:40px 20px;color:var(--text-secondary)}
.empty-state i{font-size:48px;margin-bottom:16px;opacity:.5}
.zhiya-list{display:flex;flex-direction:column;gap:12px}
.zhiya-item{padding:16px;background:#f5f7fa;border-radius:6px;border-left:4px solid #e6a23c;display:flex;justify-content:space-between;align-items:center}
.zhiya-item:hover{box-shadow:var(--shadow-sm)}
.zhiya-info h4{font-size:16px;margin:0 0 8px 0;color:var(--text-primary)}
.zhiya-info p{font-size:13px;margin:0;color:var(--text-secondary)}
.zhiya-discount{font-size:24px;font-weight:700;color:#e6a23c}
.el-dialog__header{background:#e3f2fd;padding:20px;border-bottom:1px solid #90caf9}
.el-dialog__title{color:#1565c0!important;font-weight:600}
.el-dialog__headerbtn .el-dialog__close{color:#1976d2}
.el-dialog__headerbtn .el-dialog__close:hover{color:#0d47a1}
.invite-tips{font-size:12px;color:#909399;margin-top:6px;line-height:1.5}
.fee-warning{background:#fef0f0;border:1px solid #fde2e2;padding:12px;border-radius:4px;color:#f56c6c;font-size:13px;margin-top:12px}

@media (max-width:480px){
.invite-rate-dialog{width:calc(100vw - 20px)!important;margin:10px auto!important}
.invite-rate-dialog .el-dialog__body{max-height:calc(100vh - 180px);overflow-y:auto;padding:12px 14px}
.invite-rate-dialog .el-form-item__label{float:none!important;display:block;width:100%!important;text-align:left!important;line-height:20px;padding:0 0 6px 0}
.invite-rate-dialog .el-form-item__content{margin-left:0!important}
.invite-rate-dialog .dialog-footer{display:flex;flex-direction:column-reverse;gap:10px}
.invite-rate-dialog .dialog-footer .el-button{width:100%;margin-left:0}
.invite-rate-dialog .el-input-number{width:100%!important}
.invite-rate-dialog .fee-warning{padding:10px;font-size:12px}
}

@media (max-width:360px){
.invite-rate-dialog{width:calc(100vw - 16px)!important;margin:8px auto!important}
.invite-rate-dialog .el-dialog__body{max-height:calc(100vh - 170px);padding:10px 12px}
}
@media (max-width:1200px){.content-grid{grid-template-columns:1fr}
}
@media (max-width:1200px){.main-container{max-width:100%;padding:18px}
.content-grid{grid-template-columns:1.6fr 1fr}
.stats-grid{grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
.charts-grid{grid-template-columns:1fr 1fr;gap:18px}
}
@media (max-width:992px){.main-container{max-width:100%;padding:16px}
.content-grid{grid-template-columns:1fr}
.charts-grid{grid-template-columns:1fr}
.welcome-content{flex-wrap:wrap}
.welcome-text{min-width:260px}
.card-header{padding:16px 18px}
.card-content{padding:16px 18px}
}
@media (max-width:768px){.main-container{padding:12px}
.welcome-header{padding:12px 16px}
.welcome-content{flex-direction:row;align-items:center;gap:12px;flex-wrap:nowrap}
.welcome-text h2{font-size:18px}
.welcome-text p{font-size:13px}
.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.stat-value{font-size:22px}
.stat-card{padding:10px 56px 10px 14px}
.stat-icon{right:14px;top:50%}
.user-profile{flex-direction:row;align-items:center}
.user-avatar{width:60px;height:60px}
.user-info-text h3{font-size:16px}
.user-info-text p{font-size:12px}
.quick-actions{grid-template-columns:1fr}
.charts-grid{grid-template-columns:1fr!important;gap:12px;margin-bottom:16px;width:100%;padding:0}
.chart-container{padding:16px 12px;width:100%;max-width:100%;box-sizing:border-box;overflow:hidden}
.chart-header{margin-bottom:12px;flex-wrap:wrap;gap:8px}
.chart-title{font-size:14px}
.chart-value{font-size:20px}
.achievement-item{padding:10px 12px}
.achievement-icon{width:36px;height:36px;font-size:18px}
.achievement-name{font-size:13px}
.achievement-desc{font-size:11px}
.achievement-badge{font-size:10px;padding:2px 6px}
.achievement-progress-text{font-size:11px}
.achievement-stats{padding:10px;flex-wrap:wrap}
.achievement-stat-item{min-width:80px}
.achievement-stat-value{font-size:18px}
.achievement-stat-label{font-size:11px}
.achievements-container{max-height:none;padding-right:0}
}
@media (max-width:480px){
.main-container{padding:10px}
.welcome-content{gap:10px}
.welcome-text h2{font-size:16px}
.stats-grid{grid-template-columns:1fr;gap:10px}
.stat-card{padding:10px 52px 10px 12px}
.stat-icon{right:12px;top:50%}
.stat-value{font-size:20px}
.chart-container{padding:14px 10px}
.chart-canvas{height:150px}
}
.chart-container{background:var(--bg-secondary);border-radius:6px;padding:20px;box-shadow:var(--shadow-sm);border:1px solid var(--border-color);box-sizing:border-box;overflow:hidden}
.chart-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.chart-title{font-size:16px;font-weight:600;color:var(--text-primary)}
.chart-value{font-size:24px;font-weight:700;color:#1976d2}
.chart-canvas{width:100%;height:200px;display:block;max-width:100%}
.charts-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;box-sizing:border-box}
.skeleton-wrapper{position:relative;display:block!important}
.skeleton-wrapper[style*="display: none"]{display:none!important}
.skeleton-item{background:var(--bg-secondary);border-radius:6px;overflow:hidden;border:1px solid var(--border-color);box-shadow:var(--shadow-sm)}
.skeleton-wave{position:relative;overflow:hidden;background:#f0f0f0}
.skeleton-wave::after{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.6),transparent);animation:skeleton-loading 1.5s infinite}
@keyframes skeleton-loading{0%{left:-100%}
100%{left:100%}
}
.skeleton-header{height:80px;border-radius:6px;margin-bottom:20px;background:#e3f2fd}
.skeleton-card{height:130px;margin-bottom:24px;padding:16px 20px}
.skeleton-card-small{height:100px}
.skeleton-chart{height:280px;margin-bottom:24px;padding:20px;box-sizing:border-box}
.skeleton-avatar{width:80px;height:80px;border-radius:6px;display:inline-block}
.skeleton-text{height:16px;border-radius:4px;margin-bottom:8px;background:#f0f0f0}
.skeleton-text-lg{height:24px;width:60%}
.skeleton-text-md{height:18px;width:40%}
.skeleton-text-sm{height:14px;width:30%}
.skeleton-button{height:44px;border-radius:6px;width:100%}
.skeleton-circle{width:45px;height:45px;border-radius:6px;display:inline-block}
.skeleton-grid-item{height:80px;border-radius:6px;background:#f5f7fa}
.skeleton-chart-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.skeleton-chart-title{width:120px;height:18px}
.skeleton-chart-value{width:60px;height:24px}
.skeleton-chart-canvas{height:200px;margin:20px;border-radius:4px}

html.iwk-theme-dark{color-scheme:dark;--bg-primary:#2b2f36;--bg-secondary:#343a43;--text-primary:#f3f4f6;--text-secondary:#e5e7eb;--border-color:rgba(255,255,255,.12);--shadow-sm:0 2px 12px rgba(0,0,0,0.22);--shadow-md:0 4px 20px rgba(0,0,0,0.28);--shadow-lg:0 6px 30px rgba(0,0,0,0.34)}

html.iwk-theme-dark body,html.iwk-theme-dark html{background:var(--bg-primary)}

html.iwk-theme-dark .main-container{background:transparent}
html.iwk-theme-dark .welcome-header{background:#3a404a;border-color:rgba(255,255,255,.10);color:#ffffff}
html.iwk-theme-dark .welcome-text h2{color:#ffffff}
html.iwk-theme-dark .welcome-text p{color:#e5e7eb}
html.iwk-theme-dark .notice-button{background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.12);color:#ffffff}
html.iwk-theme-dark .notice-button:hover{background:rgba(255,255,255,.16)}

html.iwk-theme-dark .stat-card{background:var(--bg-secondary);border-color:var(--border-color)}
html.iwk-theme-dark .stat-title,html.iwk-theme-dark .stat-subtitle{color:var(--text-secondary)}
html.iwk-theme-dark .stat-value{color:var(--text-primary)}

html.iwk-theme-dark .info-card{background:var(--bg-secondary);border-color:var(--border-color)}
html.iwk-theme-dark .card-header{background:#3a404a;border-bottom-color:var(--border-color)}
html.iwk-theme-dark .card-title{color:var(--text-primary)}

html.iwk-theme-dark .user-stat-item{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .achievement-item{background:rgba(255,255,255,.06)}
html.iwk-theme-dark .achievement-progress-bar{background:rgba(255,255,255,.10)}
html.iwk-theme-dark .zhiya-item{background:rgba(255,255,255,.06)}

 html.iwk-theme-dark .achievement-stats{background:#3a404a;border:1px solid rgba(255,255,255,.10)}
 html.iwk-theme-dark .achievement-stat-value{color:#ffffff}
 html.iwk-theme-dark .achievement-stat-label{color:#e5e7eb}

 html.iwk-theme-dark .invite-code-card{background:#3a404a!important;border-color:rgba(255,255,255,.10)!important}
 html.iwk-theme-dark .invite-code-value{color:#ffffff!important}
 html.iwk-theme-dark .invite-code-meta{color:#e5e7eb!important}
 html.iwk-theme-dark .invite-code-meta a{color:#ffffff!important;text-decoration:underline}
 html.iwk-theme-dark .invite-code-btn{filter:brightness(1.02)}

 .invite-code-btn-card{background:rgba(255,255,255,.85);border-radius:3px;padding:4px;display:inline-flex;align-items:center}
 html.iwk-theme-dark .invite-code-btn-card{background:rgba(255,255,255,.10)}
 html.iwk-theme-dark .invite-code-btn{color:#fff!important}

html.iwk-theme-dark .chart-container{background:var(--bg-secondary);border-color:var(--border-color)}
html.iwk-theme-dark .chart-title{color:var(--text-primary)}

html.iwk-theme-dark .skeleton-item{background:var(--bg-secondary);border-color:var(--border-color)}
html.iwk-theme-dark .skeleton-wave{background:rgba(255,255,255,.08)}
html.iwk-theme-dark .skeleton-wave::after{background:linear-gradient(90deg,transparent,rgba(255,255,255,.20),transparent)}
html.iwk-theme-dark .skeleton-header{background:#3a404a}
html.iwk-theme-dark .skeleton-text,html.iwk-theme-dark .skeleton-grid-item{background:rgba(255,255,255,.10)}
</style>

<div id="app" class="main-container">
    <div class="skeleton-wrapper" v-show="isLoading" style="display:block;">
        <div class="skeleton-item skeleton-wave skeleton-header"></div>
        <div class="stats-grid">
            <div class="skeleton-item skeleton-wave skeleton-card" v-for="n in 4" :key="n"></div>
        </div>
        <div class="charts-grid">
            <div class="skeleton-item skeleton-wave skeleton-chart" v-for="n in 2" :key="n">
                <div class="skeleton-chart-header">
                    <div class="skeleton-wave skeleton-chart-title"></div>
                    <div class="skeleton-wave skeleton-chart-value"></div>
                </div>
                <div class="skeleton-wave skeleton-chart-canvas"></div>
            </div>
        </div>
        <div class="content-grid">
            <div class="info-card skeleton-item">
                <div class="card-header skeleton-wave" style="height: 60px; border-bottom: 1px solid var(--border-color);"></div>
                <div class="card-content">
                    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                        <div class="skeleton-wave skeleton-avatar"></div>
                        <div style="flex: 1;">
                            <div class="skeleton-wave skeleton-text skeleton-text-lg" style="margin-bottom: 12px;"></div>
                            <div class="skeleton-wave skeleton-text skeleton-text-md" style="margin-bottom: 8px;"></div>
                            <div class="skeleton-wave skeleton-text skeleton-text-sm"></div>
                        </div>
                    </div>
                    <div class="user-stats">
                        <div class="skeleton-wave skeleton-grid-item" v-for="n in 4" :key="n"></div>
                    </div>
                    <div class="quick-actions">
                        <div class="skeleton-wave skeleton-button" v-for="n in 4" :key="n" style="margin-top: 16px;"></div>
                    </div>
                </div>
            </div>
            <div class="info-card skeleton-item">
                <div class="card-header skeleton-wave" style="height: 60px; border-bottom: 1px solid var(--border-color);"></div>
                <div class="card-content">
                    <div class="skeleton-wave" style="height: 60px; border-radius: 8px; margin-bottom: 16px;"></div>
                    <div v-for="n in 5" :key="n" class="skeleton-wave" style="height: 100px; border-radius: 8px; margin-bottom: 12px;"></div>
                </div>
            </div>
        </div>
    </div>
    <div v-show="!isLoading" class="real-content-wrapper" style="display: none;">
    <div class="welcome-header" v-if="showWelcome">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2>{{ greeting }}，<?=$userrow['name'];?></h2>
                <p>今天是 {{ currentDate }}</p>
            </div>
            <button class="notice-button" @click="showWelcome = false" aria-label="关闭欢迎提示">
                <i class="mdi mdi-close"></i>
            </button>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card" @click="viewOrders('today')">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="mdi mdi-plus-circle"></i>
                </div>
            </div>
            <div class="stat-title">今日新增订单</div>
            <div class="stat-value"><?php echo $today_orders; ?></div>
            <div class="stat-subtitle stat-subtitle-row">
                <span>昨日：<?php echo $yesterday_orders; ?> 条</span>
                <span class="stat-trend" :class="getTrendClass(<?php echo $today_orders; ?>, <?php echo $yesterday_orders; ?>)">
                    <i :class="getTrendIcon(<?php echo $today_orders; ?>, <?php echo $yesterday_orders; ?>)"></i>
                    {{ getTrendPercent(<?php echo $today_orders; ?>, <?php echo $yesterday_orders; ?>) }}
                </span>
            </div>
        </div>
        
        
        <div class="stat-card" @click="goToCharge">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="mdi mdi-wallet"></i>
                </div>
            </div>
            <div class="stat-title">积分余额</div>
            <div class="stat-value"><?php echo $userrow['money']; ?></div>
            <div class="stat-subtitle">总充值：¥<?php echo $userrow['zcz'] ?? '0'; ?></div>
        </div>
        
        <div class="stat-card" @click="viewAgents">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="mdi mdi-account-check"></i>
                </div>
            </div>
            <div class="stat-title">在线代理</div>
            <div class="stat-value"><?php echo $online_agents; ?></div>
            <div class="stat-subtitle">总代理：<?php echo $total_agents; ?> 人</div>
        </div>
        
        <div class="stat-card" @click="setInviteRate">
            <div class="stat-card-header">
                <div class="stat-icon">
                    <i class="mdi mdi-star"></i>
                </div>
            </div>
            <div class="stat-title">当前费率</div>
            <div class="stat-value"><?php echo $userrow['addprice']; ?></div>
            <div class="stat-subtitle">邀请费率：{{ inviteRate || '未设置' }}</div>
        </div>
    </div>
    
    <div class="charts-grid">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <div class="chart-title">近7天订单趋势</div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">
                        平均每天：<?php echo round($week_orders / 7, 1); ?> 条
                    </div>
                </div>
                <div class="chart-value"><?php echo $week_orders; ?></div>
            </div>
            <canvas ref="weekChart" class="chart-canvas"></canvas>
        </div>
        
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <div class="chart-title">昨日销量排行榜</div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">
                        TOP商品榜单
                    </div>
                </div>
                <div class="chart-value"><?php echo (int)$yesterday_rank_total; ?></div>
            </div>
            <canvas ref="monthChart" class="chart-canvas"></canvas>
        </div>
    </div>
    
    <div class="content-grid">
        <div class="info-card">
            <div class="card-header">
                <h3 class="card-title">我的账户</h3>
            </div>
            <div class="card-content">
                <div class="user-profile">
                    <img :src="userAvatar"
                         class="user-avatar" alt="用户头像" 
                         @error="handleAvatarError" />
                    <div class="user-info-text">
                        <h3><?=$userrow['name'];?></h3>
                        <p><strong style="color: #f56c6c;">UID: <?=$userrow['uid'];?></strong></p>
                        <p><?=$userrow['user'];?></p>
                    </div>
                </div>
                
                <div class="user-stats">
                    <div class="user-stat-item" @click="goToCharge" style="cursor: pointer;">
                        <div class="user-stat-value" style="color: #409eff;"><?php echo $userrow['money']; ?></div>
                        <div class="user-stat-label">积分余额</div>
                    </div>
                    <div class="user-stat-item" @click="viewOrders('all')" style="cursor: pointer;">
                        <div class="user-stat-value" style="color: #67c23a;"><?php echo $total_orders; ?></div>
                        <div class="user-stat-label">总订单数</div>
                    </div>
                    <div class="user-stat-item">
                        <div class="user-stat-value" style="color: #e6a23c;">¥<?php echo $userrow['zcz'] ?? '0'; ?></div>
                        <div class="user-stat-label">总充值</div>
                    </div>
                    <div class="user-stat-item" @click="viewAgents" style="cursor: pointer;">
                        <div class="user-stat-value" style="color: #f56c6c;"><?php echo $online_agents; ?>/<?php echo $total_agents; ?></div>
                        <div class="user-stat-label">代理数量</div>
                    </div>
                </div>
                
                <div class="quick-actions">
                    <button class="action-btn" @click="goToCharge">
                        <i class="mdi mdi-wallet"></i>
                        充值积分
                    </button>
                    <button class="action-btn" @click="viewOrders('all')">
                        <i class="mdi mdi-file-document"></i>
                        查看订单
                    </button>
                    <button class="action-btn" @click="goToZhiya">
                        <i class="mdi mdi-lock"></i>
                        质押管理
                    </button>
                    <button class="action-btn" @click="setInviteRate">
                        <i class="mdi mdi-account-plus"></i>
                        邀请设置
                    </button>
                </div>
                <div v-if="zhiyaList.length > 0" style="margin-top: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; margin-bottom: 12px; color: var(--text-primary); display: flex; align-items: center; gap: 8px;">
                        <i class="mdi mdi-wallet" style="color: #e6a23c;"></i>
                        我的质押方案
                    </h4>
                    <div class="zhiya-list">
                        <div v-for="(item, index) in zhiyaList" :key="index" class="zhiya-item">
                            <div class="zhiya-info">
                                <h4>{{ item.category_name }}</h4>
                                <p>剩余 {{ item.days_left }} 天 · 金额：¥{{ item.amount }}</p>
                            </div>
                            <div class="zhiya-discount">{{ (item.discount_rate * 10).toFixed(1) }}折</div>
                        </div>
                    </div>
                </div>
                <div v-if="inviteCode" class="invite-code-card" style="margin-top: 20px; padding: 16px; background: #e3f2fd; border-radius: 6px; border: 1px solid #90caf9;">
                    <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 12px; color: var(--text-primary);">
                        <i class="mdi mdi-star" style="color: #f57c00;"></i>
                        我的邀请码
                    </h4>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div class="invite-code-value" style="font-size: 24px; font-weight: 700; color: #1976d2; letter-spacing: 2px;">{{ inviteCode }}</div>
                        <div class="invite-code-btn-card">
                            <el按钮 class="invite-code-btn" type="primary" size="small" icon="el-icon-link" @click="copyInviteCode">复制邀请链接</el按钮>
                        </div>
                    </div>
                    <div class="invite-code-meta" style="margin-top: 8px; font-size: 12px; color: var(--text-secondary);">
                        邀请费率：{{ inviteRate || '未设置' }} · 
                        <a @click="setInviteRate" style="color: #1976d2; cursor: pointer;">修改设置</a>
                    </div>
                </div>
                <div v-else style="margin-top: 20px; padding: 16px; background: #fff8e1; border-radius: 6px; border: 1px dashed #ffc107; display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="mdi mdi-bell-alert" style="color: #ff9800; font-size: 20px;"></i>
                        <div>
                            <div style="font-size: 15px; font-weight: 600; color: #ff9800;">暂未开通邀请码</div>
                            <div style="font-size: 12px; color: var(--text-secondary);">设置专属邀请码即可邀请下级，赚取推广收益</div>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <el-button type="warning" size="mini" icon="el-icon-star-on" @click="setInviteRate">立即开通</el-button>
                        <el-button size="mini" plain @click="goToZhiya">了解质押</el-button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="info-card">
            <div class="card-header">
                <h3 class="card-title">成就系统</h3>
            </div>
            <div class="card-content">
                <div class="achievement-stats">
                    <div class="achievement-stat-item">
                        <div class="achievement-stat-value">{{ completedCount }}</div>
                        <div class="achievement-stat-label">已完成</div>
                    </div>
                    <div class="achievement-stat-item">
                        <div class="achievement-stat-value">{{ totalCount }}</div>
                        <div class="achievement-stat-label">总成就</div>
                    </div>
                    <div class="achievement-stat-item">
                        <div class="achievement-stat-value">{{ completionRate }}%</div>
                        <div class="achievement-stat-label">完成率</div>
                    </div>
                </div>
<div class="achievements-container">
                    <div class="achievement-item" 
                         :class="{ completed: achievements.first_recharge.completed }"
                         :style="{ '--achievement-color': achievements.first_recharge.color }">
                        <div class="achievement-header">
                            <div class="achievement-left">
                                <div class="achievement-icon">
                                    <i :class="'mdi ' + achievements.first_recharge.icon"></i>
                                </div>
                                <div class="achievement-info">
                                    <div class="achievement-name">
                                        首次充值
                                        <i v-if="achievements.first_recharge.completed" class="mdi mdi-check-circle" style="color: #67c23a;"></i>
                                    </div>
                                    <div class="achievement-desc">完成首次充值，开启精彩旅程</div>
                                </div>
                            </div>
                            <div class="achievement-status">
                                <div class="achievement-badge" :class="achievements.first_recharge.completed ? 'completed' : 'in-progress'">
                                    {{ achievements.first_recharge.completed ? '已完成' : '未完成' }}
                                </div>
                                <div class="achievement-progress-text">
                                    {{ achievements.first_recharge.current }}/{{ achievements.first_recharge.target }}
                                </div>
                            </div>
                        </div>
                        <div class="achievement-progress-bar">
                            <div class="achievement-progress-fill" :style="{ width: achievements.first_recharge.progress + '%' }"></div>
                        </div>
                    </div>
                    <div class="achievement-item" 
                         :class="{ completed: achievements.order_master.completed }"
                         :style="{ '--achievement-color': achievements.order_master.color }">
                        <div class="achievement-header">
                            <div class="achievement-left">
                                <div class="achievement-icon">
                                    <i :class="'mdi ' + achievements.order_master.icon"></i>
                                </div>
                                <div class="achievement-info">
                                    <div class="achievement-name">
                                        订单达人
                                        <i v-if="achievements.order_master.completed" class="mdi mdi-check-circle" style="color: #67c23a;"></i>
                                    </div>
                                    <div class="achievement-desc">累计完成100个订单</div>
                                </div>
                            </div>
                            <div class="achievement-status">
                                <div class="achievement-badge" :class="achievements.order_master.completed ? 'completed' : 'in-progress'">
                                    {{ achievements.order_master.completed ? '已完成' : '进行中' }}
                                </div>
                                <div class="achievement-progress-text">
                                    {{ achievements.order_master.current }}/{{ achievements.order_master.target }}
                                </div>
                            </div>
                        </div>
                        <div class="achievement-progress-bar">
                            <div class="achievement-progress-fill" :style="{ width: achievements.order_master.progress + '%' }"></div>
                        </div>
                    </div>
                    <div class="achievement-item" 
                         :class="{ completed: achievements.promotion_star.completed }"
                         :style="{ '--achievement-color': achievements.promotion_star.color }">
                        <div class="achievement-header">
                            <div class="achievement-left">
                                <div class="achievement-icon">
                                    <i :class="'mdi ' + achievements.promotion_star.icon"></i>
                                </div>
                                <div class="achievement-info">
                                    <div class="achievement-name">
                                        推广之星
                                        <i v-if="achievements.promotion_star.completed" class="mdi mdi-check-circle" style="color: #67c23a;"></i>
                                    </div>
                                    <div class="achievement-desc">成功邀请10位代理加入</div>
                                </div>
                            </div>
                            <div class="achievement-status">
                                <div class="achievement-badge" :class="achievements.promotion_star.completed ? 'completed' : 'in-progress'">
                                    {{ achievements.promotion_star.completed ? '已完成' : '进行中' }}
                                </div>
                                <div class="achievement-progress-text">
                                    {{ achievements.promotion_star.current }}/{{ achievements.promotion_star.target }}
                                </div>
                            </div>
                        </div>
                        <div class="achievement-progress-bar">
                            <div class="achievement-progress-fill" :style="{ width: achievements.promotion_star.progress + '%' }"></div>
                        </div>
                    </div>
                    <div class="achievement-item" 
                         :class="{ completed: achievements.loyal_user.completed }"
                         :style="{ '--achievement-color': achievements.loyal_user.color }">
                        <div class="achievement-header">
                            <div class="achievement-left">
                                <div class="achievement-icon">
                                    <i :class="'mdi ' + achievements.loyal_user.icon"></i>
                                </div>
                                <div class="achievement-info">
                                    <div class="achievement-name">
                                        忠实用户
                                        <i v-if="achievements.loyal_user.completed" class="mdi mdi-check-circle" style="color: #67c23a;"></i>
                                    </div>
                                    <div class="achievement-desc">注册满30天，感谢一路相伴</div>
                                </div>
                            </div>
                            <div class="achievement-status">
                                <div class="achievement-badge" :class="achievements.loyal_user.completed ? 'completed' : 'in-progress'">
                                    {{ achievements.loyal_user.completed ? '已完成' : '进行中' }}
                                </div>
                                <div class="achievement-progress-text">
                                    {{ achievements.loyal_user.current }}/{{ achievements.loyal_user.target }} 天
                                </div>
                            </div>
                        </div>
                        <div class="achievement-progress-bar">
                            <div class="achievement-progress-fill" :style="{ width: achievements.loyal_user.progress + '%' }"></div>
                        </div>
                    </div>
                    <div class="achievement-item" 
                         :class="{ completed: achievements.super_vip.completed }"
                         :style="{ '--achievement-color': achievements.super_vip.color }">
                        <div class="achievement-header">
                            <div class="achievement-left">
                                <div class="achievement-icon">
                                    <i :class="'mdi ' + achievements.super_vip.icon"></i>
                                </div>
                                <div class="achievement-info">
                                    <div class="achievement-name">
                                        超级会员
                                        <i v-if="achievements.super_vip.completed" class="mdi mdi-check-circle" style="color: #67c23a;"></i>
                                    </div>
                                    <div class="achievement-desc">累计充值达到1000元</div>
                                </div>
                            </div>
                            <div class="achievement-status">
                                <div class="achievement-badge" :class="achievements.super_vip.completed ? 'completed' : 'in-progress'">
                                    {{ achievements.super_vip.completed ? '已完成' : '进行中' }}
                                </div>
                                <div class="achievement-progress-text">
                                    ¥{{ achievements.super_vip.current }}/¥{{ achievements.super_vip.target }}
                                </div>
                            </div>
                        </div>
                        <div class="achievement-progress-bar">
                            <div class="achievement-progress-fill" :style="{ width: achievements.super_vip.progress + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <el-dialog
        title="设置邀请费率"
        :visible.sync="inviteDialog"
        width="500px"
        :close-on-click-modal="false"
        custom-class="invite-rate-dialog"
    >
        <el-form :model="inviteForm" :rules="inviteRules" ref="inviteForm" label-width="120px">
            <el-form-item label="默认费率" prop="yqprice">
                <el-input-number 
                    v-model="inviteForm.yqprice" 
                    :precision="2"
                    :step="0.05"
                    :min="0.2"
                    :max="10"
                    placeholder="请输入费率"
                    style="width: 100%;"
                ></el-input-number>
                <div class="invite-tips">
                    费率必须为0.05的倍数，最低为0.2，不能低于您的当前费率(<?php echo $userrow['addprice']; ?>)
                </div>
            </el-form-item>
            
            <el-form-item>
                <el-checkbox v-model="inviteForm.useCustomCode">
                    自定义邀请码
                    <span style="color: #f56c6c; font-size: 12px;">
                        <?php echo $userrow['yqm'] ? '(修改需扣费5积分)' : '(开通需扣费6积分，不自定义扣费1积分)'; ?>
                    </span>
                </el-checkbox>
            </el-form-item>
            
            <el-form-item 
                v-if="inviteForm.useCustomCode" 
                label="邀请码" 
                prop="yqm"
            >
                <el-input 
                    v-model="inviteForm.yqm" 
                    placeholder="4-8位字母或数字"
                    maxlength="8"
                    show-word-limit
                ></el-input>
                <div class="invite-tips">
                    只能包含字母和数字，长度4-8位
                </div>
            </el-form-item>
            
            <div class="fee-warning">
                <div style="font-weight: bold; margin-bottom: 4px;">费用说明：</div>
                <div v-if="!currentInviteCode">
                    首次开通邀请码：{{ inviteForm.useCustomCode ? '6' : '1' }} 积分
                </div>
                <div v-else>
                    修改邀请费率：{{ inviteForm.useCustomCode && inviteForm.yqm !== currentInviteCode ? '5' : '0' }} 积分
                </div>
                <div style="margin-top: 4px;">当前余额：<?php echo $userrow['money']; ?> 积分</div>
            </div>
        </el-form>
        
        <div slot="footer" class="dialog-footer">
            <el-button @click="inviteDialog = false">取 消</el-button>
            <el-button type="primary" @click="submitInviteRate" :loading="submitting">确 定</el-button>
        </div>
    </el-dialog>
    </div>
    <!-- 真实内容结束 -->
</div>

<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>
<script src="../assets/js/axios.js"></script>

<script>
new Vue({
    el: '#app',
    data: {
        isLoading: true,
        showWelcome: true,
        greeting: '',
        currentDate: '',
        activeTab: 'info',
        inviteDialog: false,
        submitting: false,
        currentMoney: <?php echo floatval($userrow['money']); ?>,
        inviteRate: <?php echo json_encode($invite_rate_value); ?>,
        inviteCode: <?php echo json_encode($invite_code_value); ?>,
        currentInviteCode: <?php echo json_encode($invite_code_value); ?>,
        currentUserRate: <?php echo $userrow['addprice']; ?>,
        userAvatar: <?php echo json_encode($user_avatar_url); ?>,
        userName: <?php echo json_encode($user_name_first_char); ?>,
        zhiyaList: <?php echo json_encode($zhiya_info); ?>,
        weekChartData: <?php echo json_encode($week_chart_data); ?>,
        monthChartData: <?php echo json_encode($month_chart_data); ?>,
        yesterdayRankData: <?php echo json_encode($yesterday_rank_data, JSON_UNESCAPED_UNICODE); ?>,
        chartsRendered: false,
        achievements: <?php echo json_encode($achievements); ?>,
        inviteForm: {
            yqprice: <?php echo $default_invite_rate; ?>,
            yqm: '',
            useCustomCode: false
        },
        inviteRules: {
            yqprice: [
                { required: true, message: '请输入邀请费率', trigger: 'blur' },
                { 
                    validator: (rule, value, callback) => {
                        if (value < 0.2) {
                            callback(new Error('邀请费率最低为0.2'));
                        } else if (value < this.currentUserRate) {
                            callback(new Error('下级默认费率不能比您低(<?php echo $userrow['addprice']; ?>)'));
                        } else if ((value * 100) % 5 !== 0) {
                            callback(new Error('费率必须为0.05的倍数'));
                        } else {
                            callback();
                        }
                    }, 
                    trigger: 'blur' 
                }
            ],
            yqm: [
                { 
                    validator: (rule, value, callback) => {
                        if (this.inviteForm.useCustomCode) {
                            if (!value) {
                                callback(new Error('请输入邀请码'));
                            } else if (value.length < 4 || value.length > 8) {
                                callback(new Error('邀请码长度必须为4-8位'));
                            } else if (!/^[a-zA-Z0-9]+$/.test(value)) {
                                callback(new Error('邀请码只能包含字母和数字'));
                            } else {
                                callback();
                            }
                        } else {
                            callback();
                        }
                    }, 
                    trigger: 'blur' 
                }
            ]
        }
    },
    computed: {
        completedCount() {
            let count = 0;
            for (let key in this.achievements) {
                if (this.achievements[key].completed) {
                    count++;
                }
            }
            return count;
        },
        totalCount() {
            return Object.keys(this.achievements).length;
        },
        completionRate() {
            if (this.totalCount === 0) return 0;
            return Math.round((this.completedCount / this.totalCount) * 100);
        }
    },
    methods: {
        calculateHolidays_disabled() {
            const now = new Date();
            const currentYear = now.getFullYear();
            const nowTime = now.getTime();
            
            const holidays = [
                { name: '元旦', date: `${currentYear + 1}-01-01`, emoji: '🎉', greeting: '新的一年，新的开始！' },
                { name: '春节', date: `${currentYear + 1}-01-29`, emoji: '🧧', greeting: '恭喜发财，万事如意！' },
                { name: '元宵节', date: `${currentYear + 1}-02-12`, emoji: '🏮', greeting: '花好月圆，团团圆圆！' },
                { name: '清明节', date: `${currentYear + 1}-04-04`, emoji: '🍃', greeting: '慎终追远，缅怀先人！' },
                { name: '劳动节', date: `${currentYear + 1}-05-01`, emoji: '💪', greeting: '劳动最光荣！' },
                { name: '端午节', date: `${currentYear + 1}-06-01`, emoji: '🐲', greeting: '粽叶飘香，端午安康！' },
                { name: '中秋节', date: `${currentYear + 1}-09-07`, emoji: '🥮', greeting: '月圆人团圆，阖家幸福！' },
                { name: '国庆节', date: `${currentYear + 1}-10-01`, emoji: '🇨🇳', greeting: '祝福祖国繁荣昌盛！' },
                { name: '圣诞节', date: `${currentYear}-12-25`, emoji: '🎄', greeting: 'Merry Christmas!' },
            ];
            
            const upcomingHolidays = [];
            const oneDayMs = 86400000;
            
            for (let i = 0; i < holidays.length; i++) {
                const holiday = holidays[i];
                const holidayDate = new Date(holiday.date);
                const diffTime = holidayDate.getTime() - nowTime;
                
                if (diffTime >= 0) {
                    const days = Math.ceil(diffTime / oneDayMs);
                    upcomingHolidays.push({
                        ...holiday,
                        days: days,
                        date: this.formatHolidayDate(holidayDate)
                    });
                }
            }
            
            upcomingHolidays.sort((a, b) => a.days - b.days);
            
            if (upcomingHolidays.length > 0) {
                this.nearestHoliday = upcomingHolidays[0];
                this.upcomingHolidays = upcomingHolidays.slice(1, 5);
            }
        },
        
        formatHolidayDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}年${month}月${day}日`;
        },
        
        initGreeting() {
            const hour = new Date().getHours();
            if (hour < 6) {
                this.greeting = '夜深了';
            } else if (hour < 9) {
                this.greeting = '早上好';
            } else if (hour < 12) {
                this.greeting = '上午好';
            } else if (hour < 14) {
                this.greeting = '中午好';
            } else if (hour < 18) {
                this.greeting = '下午好';
            } else if (hour < 22) {
                this.greeting = '晚上好';
            } else {
                this.greeting = '夜深了';
            }
            
            const weekDays = ['星期日', '星期一', '星期二', '星期三', '星期四', '星期五', '星期六'];
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const weekDay = weekDays[now.getDay()];
            this.currentDate = `${year}年${month}月${day}日 ${weekDay}`;
        },
        
        getTrendClass(current, previous) {
            if (previous === 0) return '';
            return current > previous ? 'up' : (current < previous ? 'down' : '');
        },
        
        getTrendIcon(current, previous) {
            if (previous === 0) return 'mdi mdi-minus';
            return current > previous ? 'mdi mdi-arrow-up' : (current < previous ? 'mdi mdi-arrow-down' : 'mdi mdi-minus');
        },
        
        getTrendPercent(current, previous) {
            if (previous === 0) return current > 0 ? '+100%' : '0%';
            const percent = ((current - previous) / previous * 100).toFixed(1);
            return (percent > 0 ? '+' : '') + percent + '%';
        },
        
        formatTime(timeStr) {
            if (!timeStr) return '未知时间';
            try {
                const time = new Date(timeStr);
                const now = new Date();
                const diff = now - time;
                const seconds = Math.floor(diff / 1000);
                const minutes = Math.floor(seconds / 60);
                const hours = Math.floor(minutes / 60);
                const days = Math.floor(hours / 24);
                
                if (seconds < 60) return '刚刚';
                if (minutes < 60) return `${minutes}分钟前`;
                if (hours < 24) return `${hours}小时前`;
                if (days < 7) return `${days}天前`;
                
                const month = String(time.getMonth() + 1).padStart(2, '0');
                const day = String(time.getDate()).padStart(2, '0');
                const hour = String(time.getHours()).padStart(2, '0');
                const minute = String(time.getMinutes()).padStart(2, '0');
                return `${month}-${day} ${hour}:${minute}`;
            } catch (e) {
                return timeStr;
            }
        },
        
        getOrderStatusClass(endtime) {
            if (!endtime) return 'pending';
            try {
                const end = new Date(endtime);
                const now = new Date();
                if (end > now) {
                    return 'success';
                } else {
                    return 'failed';
                }
            } catch (e) {
                return 'pending';
            }
        },
        
        getOrderStatusText(endtime) {
            if (!endtime) return '处理中';
            try {
                const end = new Date(endtime);
                const now = new Date();
                if (end > now) {
                    return '进行中';
                } else {
                    return '已完成';
                }
            } catch (e) {
                return '处理中';
            }
        },
        handleAvatarError(e) {
            const firstChar = this.userName;
            const svg = `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100'%3E%3Crect fill='%23409eff' width='100' height='100'/%3E%3Ctext fill='%23fff' font-size='40' x='50%25' y='50%25' text-anchor='middle' dominant-baseline='middle'%3E${firstChar}%3C/text%3E%3C/svg%3E`;
            e.target.src = svg;
        },
        switchTab() {
            this.activeTab = this.activeTab === 'info' ? 'stats' : 'info';
        },
        goToCharge() {
            window.location.href = 'charge.php';
        },
        goToZhiya() {
            window.location.href = 'zhiya.php';
        },
        viewOrders(type) {
            if (type === 'today') {
                window.location.href = 'list.php?date=today';
            } else if (type === 'week') {
                window.location.href = 'list.php?date=week';
            } else if (type === 'month') {
                window.location.href = 'list.php?date=month';
            } else {
                window.location.href = 'list.php';
            }
        },
        viewAgents() {
            window.location.href = 'userlist.php';
        },
        drawRankingBarChart(canvas, items) {
            if (!canvas) return;

            const ctx = canvas.getContext('2d');

            const isDark = (function () {
                try { return document.documentElement.classList.contains('iwk-theme-dark'); } catch (e) { return false; }
            })();

            const dpr = window.devicePixelRatio || 1;
            const rect = canvas.getBoundingClientRect();
            const cssWidth = rect.width;
            const cssHeight = rect.height;

            canvas.width = cssWidth * dpr;
            canvas.height = cssHeight * dpr;
            canvas.style.width = cssWidth + 'px';
            canvas.style.height = cssHeight + 'px';
            ctx.scale(dpr, dpr);

            const width = cssWidth;
            const height = cssHeight;
            ctx.clearRect(0, 0, width, height);

            const data = Array.isArray(items) ? items.filter(i => i && (parseInt(i.value, 10) || 0) > 0) : [];
            if (data.length === 0) {
                ctx.fillStyle = isDark ? 'rgba(255,255,255,.85)' : '#666';
                ctx.font = `12px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                ctx.textAlign = 'center';
                ctx.fillText('昨日暂无排行数据', Math.round(width / 2), Math.round(height / 2));
                return;
            }

            const total = data.reduce((sum, i) => sum + (parseInt(i.value, 10) || 0), 0);
            const maxValue = Math.max(...data.map(i => (parseInt(i.value, 10) || 0)), 1);

            const isMobile = width < 420;
            const paddingX = isMobile ? 10 : 14;
            const paddingY = isMobile ? 10 : 12;
            const rowGap = isMobile ? 8 : 10;
            const barHeight = isMobile ? 12 : 14;

            const titleFont = isMobile ? 11 : 12;
            const valueFont = isMobile ? 11 : 12;

            const nameColWidth = Math.min(Math.max(110, width * 0.44), 180);
            const valueColWidth = Math.min(60, width * 0.22);
            const barColWidth = Math.max(60, width - paddingX * 2 - nameColWidth - valueColWidth);

            const startX = paddingX;
            let y = paddingY;

            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';

            const textColor = isDark ? 'rgba(255,255,255,.88)' : '#333';
            const subTextColor = isDark ? 'rgba(255,255,255,.70)' : '#666';
            const bgBar = isDark ? 'rgba(255,255,255,.10)' : 'rgba(25,118,210,.10)';
            const barColor = '#1976d2';

            const maxRows = Math.max(1, Math.floor((height - paddingY * 2 + rowGap) / (barHeight + rowGap)));
            const rows = data.slice(0, maxRows);

            rows.forEach((item, idx) => {
                const name = String(item.name || '未知商品');
                const value = (parseInt(item.value, 10) || 0);
                const percent = total > 0 ? Math.round((value / total) * 100) : 0;

                const rowY = y + barHeight / 2;

                // 商品名
                ctx.fillStyle = textColor;
                ctx.font = `bold ${titleFont}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                const nameText = name.length > (isMobile ? 10 : 12) ? name.slice(0, (isMobile ? 10 : 12)) + '…' : name;
                ctx.fillText(`${idx + 1}. ${nameText}`, startX, rowY);

                // 右侧数值
                ctx.fillStyle = subTextColor;
                ctx.font = `${valueFont}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                ctx.textAlign = 'right';
                ctx.fillText(`${value} (${percent}%)`, startX + nameColWidth + barColWidth + valueColWidth, rowY);
                ctx.textAlign = 'left';

                // 背景条
                const barX = startX + nameColWidth;
                const barY = y;
                ctx.fillStyle = bgBar;
                ctx.fillRect(barX, barY, barColWidth, barHeight);

                // 数值条
                const w = Math.max(2, Math.round((value / maxValue) * barColWidth));
                ctx.fillStyle = barColor;
                ctx.fillRect(barX, barY, w, barHeight);

                y += barHeight + rowGap;
            });
        },
        drawRankingDonutChart(canvas, items) {
            if (!canvas) return;

            const ctx = canvas.getContext('2d');

            const isDark = (function () {
                try { return document.documentElement.classList.contains('iwk-theme-dark'); } catch (e) { return false; }
            })();

            const dpr = window.devicePixelRatio || 1;

            const rect = canvas.getBoundingClientRect();
            const cssWidth = rect.width;
            const cssHeight = rect.height;

            canvas.width = cssWidth * dpr;
            canvas.height = cssHeight * dpr;

            canvas.style.width = cssWidth + 'px';
            canvas.style.height = cssHeight + 'px';

            ctx.scale(dpr, dpr);

            const width = cssWidth;
            const height = cssHeight;

            ctx.clearRect(0, 0, width, height);

            const data = Array.isArray(items) ? items.filter(i => i && (parseInt(i.value, 10) || 0) > 0) : [];
            const total = data.reduce((sum, i) => sum + (parseInt(i.value, 10) || 0), 0);

            const isMobile = width < 400;
            const padding = isMobile ? 14 : 18;

            const cx = Math.round(width / 2);
            const cy = Math.round(height / 2) + (isMobile ? 0 : 2);

            const maxRadius = Math.min(width, height) / 2 - padding;
            const outerRadius = Math.max(40, maxRadius);
            const ringWidth = isMobile ? Math.max(10, outerRadius * 0.22) : Math.max(12, outerRadius * 0.20);
            const innerRadius = Math.max(12, outerRadius - ringWidth);

            const labelFontSize = isMobile ? 10 : 12;
            const valueFontSize = isMobile ? 18 : 22;

            const colors = ['#1976d2', '#388e3c', '#f57c00', '#7b1fa2', '#ef5350', '#4db6ac', '#ce93d8', '#ffb74d'];

            if (total <= 0) {
                ctx.strokeStyle = isDark ? 'rgba(255,255,255,.16)' : '#e6e6e6';
                ctx.lineWidth = ringWidth;
                ctx.beginPath();
                ctx.arc(cx, cy, (outerRadius + innerRadius) / 2, 0, Math.PI * 2);
                ctx.stroke();

                ctx.fillStyle = isDark ? 'rgba(255,255,255,.85)' : '#666';
                ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                ctx.textAlign = 'center';
                ctx.fillText('暂无排行数据', cx, cy + 4);
                return;
            }

            let startAngle = -Math.PI / 2;
            data.forEach((item, idx) => {
                const value = (parseInt(item.value, 10) || 0);
                const angle = (value / total) * Math.PI * 2;
                const endAngle = startAngle + angle;
                ctx.strokeStyle = colors[idx % colors.length];
                ctx.lineWidth = ringWidth;
                ctx.lineCap = 'butt';
                ctx.beginPath();
                ctx.arc(cx, cy, (outerRadius + innerRadius) / 2, startAngle, endAngle);
                ctx.stroke();
                startAngle = endAngle;
            });

            ctx.beginPath();
            ctx.fillStyle = isDark ? '#343a43' : '#fff';
            ctx.arc(cx, cy, innerRadius - 1, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = isDark ? 'rgba(255,255,255,.80)' : '#666';
            ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.textAlign = 'center';
            ctx.fillText('昨日订单', cx, cy - 10);

            ctx.fillStyle = isDark ? '#ffffff' : '#333';
            ctx.font = `bold ${valueFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.fillText(String(total), cx, cy + 16);

            const legendX = isMobile ? padding : padding + 2;
            let legendY = isMobile ? padding : padding + 2;
            const itemGap = isMobile ? 16 : 18;
            const dotR = isMobile ? 4 : 5;
            const textOffset = isMobile ? 10 : 12;

            ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.textAlign = 'left';
            data.forEach((item, idx) => {
                const name = (item.name || '未知商品');
                const value = (parseInt(item.value, 10) || 0);
                ctx.fillStyle = colors[idx % colors.length];
                ctx.beginPath();
                ctx.arc(legendX, legendY, dotR, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = isDark ? 'rgba(255,255,255,.85)' : '#666';
                const text = `${name}：${value}`;
                ctx.fillText(text.length > 18 ? text.slice(0, 18) + '…' : text, legendX + textOffset, legendY + 4);
                legendY += itemGap;
            });
        },
        drawDonutChart(canvas, data) {
            if (!canvas) return;

            const ctx = canvas.getContext('2d');

            const isDark = (function () {
                try { return document.documentElement.classList.contains('iwk-theme-dark'); } catch (e) { return false; }
            })();

            const dpr = window.devicePixelRatio || 1;

            const rect = canvas.getBoundingClientRect();
            const cssWidth = rect.width;
            const cssHeight = rect.height;

            canvas.width = cssWidth * dpr;
            canvas.height = cssHeight * dpr;

            canvas.style.width = cssWidth + 'px';
            canvas.style.height = cssHeight + 'px';

            ctx.scale(dpr, dpr);

            const width = cssWidth;
            const height = cssHeight;

            ctx.clearRect(0, 0, width, height);

            const total = (Array.isArray(data) ? data : []).reduce((sum, p) => sum + (parseInt(p && p.count, 10) || 0), 0);

            const isMobile = width < 400;
            const padding = isMobile ? 14 : 18;

            const cx = Math.round(width / 2);
            const cy = Math.round(height / 2) + (isMobile ? 0 : 2);

            const maxRadius = Math.min(width, height) / 2 - padding;
            const outerRadius = Math.max(40, maxRadius);
            const ringWidth = isMobile ? Math.max(10, outerRadius * 0.22) : Math.max(12, outerRadius * 0.20);
            const innerRadius = Math.max(12, outerRadius - ringWidth);

            const labelFontSize = isMobile ? 10 : 12;
            const valueFontSize = isMobile ? 18 : 22;

            const colors = ['#1976d2', '#388e3c', '#f57c00', '#7b1fa2'];
            const labels = ['近7天', '8-14天', '15-21天', '22-30天'];

            const points = Array.isArray(data) ? data.slice() : [];
            const buckets = [0, 0, 0, 0];
            const bucketSize = Math.max(1, Math.ceil(points.length / 4));
            points.forEach((p, idx) => {
                const bi = Math.min(3, Math.floor(idx / bucketSize));
                buckets[bi] += (parseInt(p && p.count, 10) || 0);
            });

            if (total <= 0) {
                ctx.strokeStyle = isDark ? 'rgba(255,255,255,.16)' : '#e6e6e6';
                ctx.lineWidth = ringWidth;
                ctx.beginPath();
                ctx.arc(cx, cy, (outerRadius + innerRadius) / 2, 0, Math.PI * 2);
                ctx.stroke();

                ctx.fillStyle = isDark ? 'rgba(255,255,255,.85)' : '#666';
                ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                ctx.textAlign = 'center';
                ctx.fillText('暂无数据', cx, cy + 4);
                return;
            }

            let startAngle = -Math.PI / 2;
            buckets.forEach((value, i) => {
                if (value <= 0) return;
                const angle = (value / total) * Math.PI * 2;
                const endAngle = startAngle + angle;
                ctx.strokeStyle = colors[i % colors.length];
                ctx.lineWidth = ringWidth;
                ctx.lineCap = 'butt';
                ctx.beginPath();
                ctx.arc(cx, cy, (outerRadius + innerRadius) / 2, startAngle, endAngle);
                ctx.stroke();
                startAngle = endAngle;
            });

            ctx.beginPath();
            ctx.fillStyle = isDark ? '#343a43' : '#fff';
            ctx.arc(cx, cy, innerRadius - 1, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = isDark ? 'rgba(255,255,255,.80)' : '#666';
            ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.textAlign = 'center';
            ctx.fillText('近30天', cx, cy - 10);

            ctx.fillStyle = isDark ? '#ffffff' : '#333';
            ctx.font = `bold ${valueFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.fillText(String(total), cx, cy + 16);

            const legendX = isMobile ? padding : padding + 2;
            let legendY = isMobile ? padding : padding + 2;
            const itemGap = isMobile ? 16 : 18;
            const dotR = isMobile ? 4 : 5;
            const textOffset = isMobile ? 10 : 12;

            ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.textAlign = 'left';
            labels.forEach((label, i) => {
                const v = buckets[i] || 0;
                if (v <= 0) return;
                ctx.fillStyle = colors[i % colors.length];
                ctx.beginPath();
                ctx.arc(legendX, legendY, dotR, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = isDark ? 'rgba(255,255,255,.85)' : '#666';
                ctx.fillText(`${label}：${v}`, legendX + textOffset, legendY + 4);
                legendY += itemGap;
            });
        },
        drawLineChart(canvas, data, color) {
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');

            const isDark = (function () {
                try { return document.documentElement.classList.contains('iwk-theme-dark'); } catch (e) { return false; }
            })();
            
            const dpr = window.devicePixelRatio || 1;
            
            const rect = canvas.getBoundingClientRect();
            const cssWidth = rect.width;
            const cssHeight = rect.height;
            
            canvas.width = cssWidth * dpr;
            canvas.height = cssHeight * dpr;
            
            canvas.style.width = cssWidth + 'px';
            canvas.style.height = cssHeight + 'px';
            
            ctx.scale(dpr, dpr);
            
            const width = cssWidth;
            const height = cssHeight;
            
            ctx.clearRect(0, 0, width, height);
            
            const isMobile = width < 400;
            const padding = isMobile ? 30 : 40;
            const dotRadius = isMobile ? 3.5 : 4.5;
            const dotOuterRadius = isMobile ? 5 : 6;
            const lineWidth = isMobile ? 2.5 : 3;
            const valueFontSize = isMobile ? 11 : 14;
            const labelFontSize = isMobile ? 10 : 12;
            const valueOffset = isMobile ? 10 : 12;
            const labelOffset = isMobile ? 8 : 12;
            
            const maxValue = Math.max(...data.map(d => d.count), 1);
            const chartWidth = width - padding * 2;
            const chartHeight = height - padding * 2;
            
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            
            ctx.strokeStyle = isDark ? 'rgba(255,255,255,.14)' : '#e0e0e0';
            ctx.lineWidth = 1;
            for (let i = 0; i <= 4; i++) {
                const y = padding + (chartHeight / 4) * i;
                ctx.beginPath();
                ctx.moveTo(padding, y);
                ctx.lineTo(width - padding, y);
                ctx.stroke();
            }
            
            ctx.strokeStyle = color;
            ctx.lineWidth = lineWidth;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.beginPath();
            
            data.forEach((point, index) => {
                const x = padding + (chartWidth / (data.length - 1)) * index;
                const y = padding + chartHeight - (point.count / maxValue) * chartHeight;
                
                if (index === 0) {
                    ctx.moveTo(x, y);
                } else {
                    ctx.lineTo(x, y);
                }
            });
            
            ctx.stroke();
            
            data.forEach((point, index) => {
                const x = padding + (chartWidth / (data.length - 1)) * index;
                const y = padding + chartHeight - (point.count / maxValue) * chartHeight;
                
                ctx.fillStyle = '#fff';
                ctx.beginPath();
                ctx.arc(x, y, dotOuterRadius, 0, Math.PI * 2);
                ctx.fill();
                
                ctx.fillStyle = color;
                ctx.beginPath();
                ctx.arc(x, y, dotRadius, 0, Math.PI * 2);
                ctx.fill();
                
                ctx.fillStyle = isDark ? '#ffffff' : '#333';
                ctx.font = `bold ${valueFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
                ctx.textAlign = 'center';
                ctx.fillText(point.count, x, y - valueOffset);
            });
            
            ctx.fillStyle = isDark ? 'rgba(255,255,255,.80)' : '#666';
            ctx.font = `${labelFontSize}px -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif`;
            ctx.textAlign = 'center';
            data.forEach((point, index) => {
                const x = padding + (chartWidth / (data.length - 1)) * index;
                ctx.fillText(point.date, x, height - labelOffset);
            });
        },
        setInviteRate() {
            this.inviteForm.yqprice = this.inviteRate ? parseFloat(this.inviteRate) : this.currentUserRate;
            this.inviteForm.yqm = '';
            this.inviteForm.useCustomCode = false;
            this.inviteDialog = true;
        },
        submitInviteRate() {
            this.$refs.inviteForm.validate((valid) => {
                if (valid) {
                    this.submitting = true;
                    
                    const formData = new URLSearchParams();
                    formData.append('yqprice', this.inviteForm.yqprice);
                    
                    if (this.inviteForm.useCustomCode && this.inviteForm.yqm) {
                        formData.append('yqm', this.inviteForm.yqm);
                    }
                    
                    axios.post('/apisub.php?act=yqprice', formData)
                        .then(response => {
                            this.submitting = false;
                            const data = response.data;
                            
                            if (data.code === 1) {
                                this.$message.success(data.msg);
                                this.inviteDialog = false;
                    
                    this.inviteRate = this.inviteForm.yqprice;
                                if (this.inviteForm.useCustomCode && this.inviteForm.yqm) {
                                    this.inviteCode = this.inviteForm.yqm;
                        this.currentInviteCode = this.inviteForm.yqm;
                    }
                    
                    setTimeout(() => {
                                    window.location.reload();
                                }, 1500);
                            } else {
                                this.$message.error(data.msg || '设置失败');
                            }
                        })
                        .catch(error => {
                            this.submitting = false;
                            this.$message.error('网络错误，请稍后重试');
                        });
                } else {
                    return false;
                }
            });
        },
        copyInviteCode() {
            const code = this.inviteCode;
            
            const protocol = window.location.protocol;
            const host = window.location.host;
            const inviteLink = `${protocol}//${host}/index/login.php?yqm=${code}`;
            
            const input = document.createElement('input');
            input.value = inviteLink;
            document.body.appendChild(input);
            input.select();
            
            try {
                document.execCommand('copy');
                this.$message.success('邀请链接已复制！');
            } catch (err) {
                this.$message.error('复制失败，请手动复制');
            }
            
            document.body.removeChild(input);
        }
    },
    mounted() {
        // 初始化问候语
        this.initGreeting();
        
        // 优化：立即显示内容，不需要等待骨架屏
        this.isLoading = false;
        
        // 异步渲染图表，不阻塞页面显示
        this.$nextTick(() => {
            // 使用requestIdleCallback或setTimeout异步渲染图表
            const renderCharts = () => {
                if (this.$refs.weekChart && this.$refs.monthChart) {
                    try {
                        this.drawLineChart(this.$refs.weekChart, this.weekChartData, '#1976d2');
                        this.drawRankingBarChart(this.$refs.monthChart, this.yesterdayRankData);
                        this.chartsRendered = true;
                    } catch (e) {
                        console.error('图表渲染错误:', e);
                        // 如果渲染失败，延迟重试
                        setTimeout(renderCharts, 200);
                    }
                } else {
                    // 如果refs还没准备好，延迟重试
                    setTimeout(renderCharts, 50);
                }
            };
            
            // 优先使用requestIdleCallback，否则使用setTimeout
            if (window.requestIdleCallback) {
                requestIdleCallback(renderCharts, { timeout: 1000 });
            } else {
                setTimeout(renderCharts, 100);
            }
        });
    }
});
</script>

</body>
</html>
