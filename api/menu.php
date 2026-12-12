<?php
/**
 * 菜单管理API接口
 */
include('../confing/iwkmon.php');

// 检查登录状态
if ($islogin != 1) {
    jsonShow(-1, '未登录');
}

// 检查权限（仅站长可管理菜单）
if ($userrow['uid'] != 1) {
    jsonShow(-1, '权限不足');
}

$act = $_REQUEST['act'] ?? '';

switch ($act) {
    case 'list':
        // 获取菜单列表（树形结构）
        $menus = getMenuTree();
        jsonShow(1, '获取成功', $menus);
        break;
    
    case 'get':
        // 获取单个菜单详情
        $id = intval($_REQUEST['id'] ?? 0);
        if ($id <= 0) {
            jsonShow(-1, '参数错误');
        }
        $menu = $DB->prepare_getrow("SELECT * FROM qingka_wangke_menu WHERE id = ?", [$id]);
        if (!$menu) {
            jsonShow(-1, '菜单不存在');
        }
        jsonShow(1, '获取成功', $menu);
        break;
    
    case 'add':
        // 添加菜单
        $parent_id = intval($_REQUEST['parent_id'] ?? 0);
        $menu_name = trim($_REQUEST['menu_name'] ?? '');
        $icon_name = trim($_REQUEST['icon_name'] ?? '');
        $icon_color = trim($_REQUEST['icon_color'] ?? '#666666');
        $link_url = trim($_REQUEST['link_url'] ?? '');
        $menu_type = intval($_REQUEST['menu_type'] ?? 1);
        $sort_order = intval($_REQUEST['sort_order'] ?? 0);
        $is_show = intval($_REQUEST['is_show'] ?? 1);
        $permission_type = intval($_REQUEST['permission_type'] ?? 0);
        
        if (empty($menu_name)) {
            jsonShow(-1, '菜单名称不能为空');
        }
        
        // 计算层级
        $level = 1;
        if ($parent_id > 0) {
            $parent = $DB->prepare_getrow("SELECT level FROM qingka_wangke_menu WHERE id = ?", [$parent_id]);
            if (!$parent) {
                jsonShow(-1, '父级菜单不存在');
            }
            $level = $parent['level'] + 1;
            if ($level > 6) {
                jsonShow(-1, '菜单层级不能超过6级');
            }
        }
        
        // 如果是展开菜单，不需要链接
        if ($menu_type == 2) {
            $link_url = NULL;
        }
        
        $sql = "INSERT INTO qingka_wangke_menu (parent_id, menu_name, icon_name, icon_color, link_url, menu_type, sort_order, is_show, permission_type, level) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $DB->prepare_query($sql, [$parent_id, $menu_name, $icon_name ?: NULL, $icon_color, $link_url ?: NULL, $menu_type, $sort_order, $is_show, $permission_type, $level]);
        
        if ($stmt) {
            $insert_id = 0;
            if (isset($stmt->insert_id)) {
                $insert_id = intval($stmt->insert_id);
            } elseif (isset($DB->link) && $DB->link) {
                $insert_id = intval(mysqli_insert_id($DB->link));
            }
            $stmt->close();
            jsonShow(1, '添加成功', ['id' => $insert_id, 'level' => $level]);
        } else {
            jsonShow(-1, '添加失败：' . $DB->error());
        }
        break;
    
    case 'edit':
        // 编辑菜单
        $id = intval($_REQUEST['id'] ?? 0);
        $parent_id = intval($_REQUEST['parent_id'] ?? 0);
        $menu_name = trim($_REQUEST['menu_name'] ?? '');
        $icon_name = trim($_REQUEST['icon_name'] ?? '');
        $icon_color = trim($_REQUEST['icon_color'] ?? '#666666');
        $link_url = trim($_REQUEST['link_url'] ?? '');
        $menu_type = intval($_REQUEST['menu_type'] ?? 1);
        $sort_order = intval($_REQUEST['sort_order'] ?? 0);
        $is_show = intval($_REQUEST['is_show'] ?? 1);
        $permission_type = intval($_REQUEST['permission_type'] ?? 0);
        
        if ($id <= 0) {
            jsonShow(-1, '参数错误');
        }
        
        if (empty($menu_name)) {
            jsonShow(-1, '菜单名称不能为空');
        }
        
        // 检查菜单是否存在
        $menu = $DB->prepare_getrow("SELECT * FROM qingka_wangke_menu WHERE id = ?", [$id]);
        if (!$menu) {
            jsonShow(-1, '菜单不存在');
        }
        
        // 不能将菜单设置为自己的子菜单
        if ($parent_id == $id) {
            jsonShow(-1, '不能将菜单设置为自己的子菜单');
        }
        
        // 检查是否会将父级菜单设为子级菜单的子菜单（循环引用）
        if ($parent_id > 0) {
            $parent = $DB->prepare_getrow("SELECT id FROM qingka_wangke_menu WHERE id = ?", [$parent_id]);
            if (!$parent) {
                jsonShow(-1, '父级菜单不存在');
            }
            
            // 递归检查循环引用
            if (checkCircularReference($id, $parent_id)) {
                jsonShow(-1, '不能设置循环引用');
            }
        }
        
        // 计算层级
        $level = 1;
        if ($parent_id > 0) {
            $parent = $DB->prepare_getrow("SELECT level FROM qingka_wangke_menu WHERE id = ?", [$parent_id]);
            $level = $parent['level'] + 1;
            if ($level > 6) {
                jsonShow(-1, '菜单层级不能超过6级');
            }
        }
        
        // 如果是展开菜单，不需要链接
        if ($menu_type == 2) {
            $link_url = NULL;
        }
        
        $sql = "UPDATE qingka_wangke_menu SET parent_id = ?, menu_name = ?, icon_name = ?, icon_color = ?, link_url = ?, menu_type = ?, sort_order = ?, is_show = ?, permission_type = ?, level = ? 
                WHERE id = ?";
        
        $stmt = $DB->prepare_query($sql, [$parent_id, $menu_name, $icon_name ?: NULL, $icon_color, $link_url ?: NULL, $menu_type, $sort_order, $is_show, $permission_type, $level, $id]);
        
        if ($stmt) {
            $stmt->close();
            jsonShow(1, '更新成功', ['id' => $id, 'level' => $level]);
        } else {
            jsonShow(-1, '更新失败：' . $DB->error());
        }
        break;
    
    case 'delete':
        // 删除菜单
        $id = intval($_REQUEST['id'] ?? 0);
        if ($id <= 0) {
            jsonShow(-1, '参数错误');
        }
        
        // 检查是否有子菜单
        $children = $DB->prepare_count("SELECT COUNT(*) FROM qingka_wangke_menu WHERE parent_id = ?", [$id]);
        if ($children > 0) {
            jsonShow(-1, '请先删除子菜单');
        }
        
        $sql = "DELETE FROM qingka_wangke_menu WHERE id = ?";
        $stmt = $DB->prepare_query($sql, [$id]);
        
        if ($stmt) {
            jsonShow(1, '删除成功');
        } else {
            jsonShow(-1, '删除失败：' . $DB->error());
        }
        break;
    
    case 'sort':
        // 批量更新排序
        $sorts = $_REQUEST['sorts'] ?? [];
        if (!is_array($sorts) || empty($sorts)) {
            jsonShow(-1, '参数错误');
        }
        
        $sql = "UPDATE qingka_wangke_menu SET sort_order = ? WHERE id = ?";
        foreach ($sorts as $item) {
            $id = intval($item['id'] ?? 0);
            $sort = intval($item['sort'] ?? 0);
            if ($id > 0) {
                $DB->prepare_query($sql, [$sort, $id]);
            }
        }
        
        jsonShow(1, '排序更新成功');
        break;
    
    case 'icons':
        // 获取常用MDI图标列表（返回常用图标名称数组）
        $icons = [
            'view-dashboard', 'settings', 'group', 'book-open-page-variant', 'folder-remove',
            'account-multiple', 'bell', 'account-box', 'cash', 'link-variant',
            'refresh', 'lock-outline', 'fullscreen', 'account-switch', 'logout-variant',
            'cart-plus', 'bell-ring', 'home', 'menu', 'close',
            'check', 'alert', 'information', 'question', 'plus',
            'minus', 'pencil', 'delete', 'eye', 'eye-off',
            'key', 'user', 'users', 'database', 'server',
            'cloud', 'download', 'upload', 'file', 'folder',
            'image', 'video', 'music', 'star', 'heart',
            'tag', 'flag', 'bookmark', 'calendar', 'clock',
            'chart-line', 'chart-bar', 'chart-pie', 'trending-up', 'trending-down'
        ];
        jsonShow(1, '获取成功', $icons);
        break;
    
    default:
        jsonShow(-1, '无效的操作');
        break;
}

/**
 * 获取菜单树形结构
 */
function getMenuTree($parent_id = 0) {
    global $DB;
    
    $sql = "SELECT * FROM qingka_wangke_menu WHERE parent_id = ? ORDER BY sort_order ASC, id ASC";
    $stmt = $DB->prepare_query($sql, [$parent_id]);
    $result = $stmt->get_result();
    
    $menus = [];
    while ($row = $DB->fetch($result)) {
        $children = getMenuTree($row['id']);
        if (!empty($children)) {
            $row['children'] = $children;
        }
        $menus[] = $row;
    }
    
    return $menus;
}

/**
 * 检查循环引用
 */
function checkCircularReference($menu_id, $parent_id) {
    global $DB;
    
    if ($parent_id == $menu_id) {
        return true;
    }
    
    $parent = $DB->prepare_getrow("SELECT parent_id FROM qingka_wangke_menu WHERE id = ?", [$parent_id]);
    if (!$parent || $parent['parent_id'] == 0) {
        return false;
    }
    
    return checkCircularReference($menu_id, $parent['parent_id']);
}

/**
 * JSON输出函数
 */
function jsonShow($code, $msg, $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['code' => $code, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

