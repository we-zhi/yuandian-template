<?php
/**
 * 侧边栏动态菜单渲染
 * ------------------------------------------------------------
 * 修复：index/index.php 第 14 行调用 renderFullMenu()，但项目内原本没有该函数，
 *      导致 PHP 致命错误被 error_reporting(0) 吞掉，侧边栏菜单完全空白。
 *
 * 数据来源：qingka_wangke_menu 表
 *   menu_type        1=链接菜单  2=展开菜单（有子项）
 *   permission_type  0=所有用户  1=仅站长(uid=1)  2=仅站长
 *   link_url         相对 index/ 的页面名，如 home / shopConfig
 */

if (!function_exists('renderFullMenu')) {

    function renderFullMenu($userrow = null, $useCache = true)
    {
        global $DB;

        static $cache = null;
        if ($useCache && $cache !== null) {
            return $cache === '' ? false : $cache;
        }
        if (!is_object($DB)) {
            $cache = '';
            return false;
        }

        $rows = array();
        $res = $DB->query("SELECT * FROM qingka_wangke_menu WHERE is_show=1 ORDER BY sort_order ASC, id ASC");
        if ($res) {
            while ($row = $DB->fetch($res)) {
                $rows[] = $row;
            }
        }
        if (empty($rows)) {
            $cache = '';
            return false;
        }

        $uid = (is_array($userrow) && isset($userrow['uid'])) ? (int)$userrow['uid'] : 0;
        $allowed = array();
        foreach ($rows as $row) {
            $ptype = isset($row['permission_type']) ? (int)$row['permission_type'] : 0;
            if (($ptype === 1 || $ptype === 2) && $uid !== 1) {
                continue;
            }
            $allowed[] = $row;
        }
        if (empty($allowed)) {
            $cache = '';
            return false;
        }

        $byId = array();
        $children = array();
        foreach ($allowed as $row) {
            $id = (int)$row['id'];
            $pid = isset($row['parent_id']) ? (int)$row['parent_id'] : 0;
            $byId[$id] = $row;
            $children[$pid][] = $id;
        }

        $current = '';
        if (isset($_SERVER['SCRIPT_NAME'])) {
            $current = preg_replace('/\.php$/i', '', basename(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'])));
        }

        $render = function ($id, $depth) use (&$render, &$byId, &$children, $current) {
            if (!isset($byId[$id])) {
                return '';
            }
            $node = $byId[$id];

            $name = htmlspecialchars(isset($node['menu_name']) ? $node['menu_name'] : '', ENT_QUOTES, 'UTF-8');
            $icon = isset($node['icon_name']) ? preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)$node['icon_name']) : '';
            $color = isset($node['icon_color']) ? (string)$node['icon_color'] : '';
            if (!preg_match('/^#([0-9a-fA-F]{3,8})$/', $color)) {
                $color = '#666666';
            }
            $link = isset($node['link_url']) ? trim((string)$node['link_url']) : '';
            $type = isset($node['menu_type']) ? (int)$node['menu_type'] : 1;

            $iconHtml = $icon !== ''
                ? '<i class="mdi mdi-' . $icon . '" style="color:' . $color . ';"></i>'
                : '<i class="mdi mdi-circle-small" style="color:' . $color . ';"></i>';

            $childIds = isset($children[$id]) ? $children[$id] : array();
            $hasChild = !empty($childIds);

            $isActive = false;
            if ($link !== '') {
                $base = preg_replace('/\.php$/i', '', basename(parse_url($link, PHP_URL_PATH) ?: $link));
                if ($base !== '' && $current !== '' && strcasecmp($base, $current) === 0) {
                    $isActive = true;
                }
            }

            if (!$hasChild || $type === 1) {
                if ($link === '' && !$hasChild) {
                    return '';
                }
                // 关键：必须带 class="multitabs" 与 data-url，才会被外框的
                // multitabs 接住并在 iframe 内打开；否则整页跳转后外层框架消失
                $cls = 'nav-item' . ($isActive ? ' active' : '');
                if ($link === '') {
                    return '<li class="' . $cls . '"><a href="javascript:void(0);">' . $iconHtml
                        . '<span>' . $name . '</span></a></li>';
                }
                $dataUrl = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
                return '<li class="' . $cls . '"><a class="multitabs" data-url="' . $dataUrl
                    . '" href="javascript:void(0);">' . $iconHtml
                    . '<span>' . $name . '</span></a></li>';
            }

            $inner = '';
            foreach ($childIds as $cid) {
                $inner .= $render($cid, $depth + 1);
            }
            if ($inner === '') {
                return '';
            }
            $cls = 'nav-item nav-item-has-subnav' . ($isActive ? ' active' : '');
            return '<li class="' . $cls . '"><a href="javascript:void(0);">' . $iconHtml
                . '<span>' . $name . '</span></a><ul class="nav nav-subnav">' . $inner . '</ul></li>';
        };

        $html = '';
        $rootIds = isset($children[0]) ? $children[0] : array();
        foreach ($rootIds as $rootId) {
            $html .= $render($rootId, 1);
        }

        if ($html === '') {
            $cache = '';
            return false;
        }
        $cache = $html;
        return $html;
    }
}