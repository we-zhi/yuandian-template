<?php
include 'confing/iwkmon.php';
$act = isset($_GET['act']) ? daddslashes($_GET['act']) : null;
@header('Content-Type: application/json; charset=UTF-8');
switch ($act) {
    case 'kmlist':
        // 卡密列表
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "您暂无此权限");
        }
        $a = $DB->query("select * from qingka_wangke_km order by id desc");
        while ($row = $DB->fetch($a)) {
            $data[] = array('id' => $row['id'], 'content' => $row['content'], 'money' => $row['money'], 'status' => $row['status'], 'uid' => $row['uid'], 'addtime' => $row['addtime'], 'usedtime' => $row['usedtime']);
        }
        $data = array('code' => 1, 'msg' => '获取成功', 'data' => $data);
        exit(json_encode($data));
        break;
    case 'addkm':
        // 添加卡密
        $content = trim(strip_tags(daddslashes($_POST['content'])));
        $money = trim(strip_tags(daddslashes($_POST['money'])));
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "您暂无此权限");
        }
        if ($content == '') {
            exit('{"code":-1,"msg":"卡密不能为空"}');
        }
        if ($money == '') {
            exit('{"code":-1,"msg":"卡密的余额不能为空"}');
        }
        // 安全修复 2026-11-25：addkm 查询/写入参数化
        $ishas = $DB->prepare_getrow("select * from qingka_wangke_km where content=? limit 1", [$content]);
        if ($ishas) {
            exit('{"code":-1,"msg":"该卡密已存在"}');
        }
        $DB->prepare_query("insert into qingka_wangke_km (content,money,status,addtime) values (?,?,0,NOW())", [$content, $money]);
        $data = array('code' => 1, 'msg' => '添加成功', 'content' => $content);
        exit(json_encode($data));
        break;
    case 'querykm':
        // 查询卡密
        $content = trim(strip_tags(daddslashes($_POST['content'])));
        if ($userrow['uuid'] != 1) {
            exit('{"code":-1,"msg":"无权限使用请联系上级充值"}');
        }
        if ($content == '') {
            exit('{"code":-1,"msg":"卡密不能为空"}');
        }
        // 安全修复 2026-11-25：参数化查询，保留 fetch 循环
        $stmt = $DB->prepare_query("select * from qingka_wangke_km where content=? ", [$content]);
        $a = $stmt ? $stmt->get_result() : false;
        while ($row = $DB->fetch($a)) {
            $data[] = array('id' => $row['id'], 'content' => $row['content'], 'money' => $row['money'], 'status' => $row['status'], 'uid' => $row['uid'], 'addtime' => $row['addtime'], 'usedtime' => $row['usedtime']);
        }
        if ($data == null) {
            exit('{"code":-1,"msg":"卡密不存在"}');
        }
        $data = array('code' => 1, 'msg' => '查询成功', 'data' => $data);
        exit(json_encode($data));
        break;
    case 'paykm':
        // 使用卡密
        $content = trim(strip_tags(daddslashes($_POST['content'])));
        $uid = trim(strip_tags(daddslashes($_POST['uid']))) ? trim(strip_tags(daddslashes($_POST['uid']))) : $userrow['uid'];
        if ($userrow['uuid'] != 1) {
            exit('{"code":-1,"msg":"无权限使用请联系上级充值"}');
        }
        //   if ($userrow['money'] <= 1) {
        //    exit('{"code":-1,"msg":"余额过低无权使用福利卡密"}');
        //   }
        if ($content == '') {
            exit('{"code":-1,"msg":"卡密不能为空"}');
        }
        if ($uid == '') {
            exit('{"code":-1,"msg":"给谁充值啊？"}');
        }
        // 安全修复 2026-11-25：事务 + 行锁 + 原子 SQL，防注入、防并发双花、防丢更新
        $link = $DB->link;
        mysqli_begin_transaction($link);
        try {
            // 卡密行加锁（FOR UPDATE），并发请求串行化
            $km = $DB->prepare_getrow("select * from qingka_wangke_km where content=? limit 1 for update", [$content]);
            if (!$km) {
                throw new Exception('卡密不存在');
            }
            if ($km['status'] != 0) {
                throw new Exception('该卡密已被使用过了');
            }
            $user = $DB->prepare_getrow("select * from qingka_wangke_user where uid=? limit 1", [$uid]);
            if (!$user) {
                throw new Exception('充值用户不存在');
            }
            if ($user['active'] != '1') {
                throw new Exception('该用户账户状态异常，无法进行充值');
            }
            $kmmoney = round($km['money'], 2);
            // 原子加减，余额正确性交给数据库，不在 PHP 端先读后写
            $DB->prepare_query("update qingka_wangke_user set money=money-? where uid='1' ", [$kmmoney]);
            $DB->prepare_query("update qingka_wangke_user set money=money+?, zcz=zcz+? where uid=? ", [$kmmoney, $kmmoney, $uid]);
            // 卡密状态原子变更：仅当仍为 status=0 时置为已用
            $DB->prepare_query("update qingka_wangke_km set `status`=1, `uid`=?, `usedtime`=NOW() where id=? and status=0", [$uid, $km['id']]);
            if (mysqli_affected_rows($link) !== 1) {
                throw new Exception('该卡密已被使用过了');
            }
            wlog(1, "卡密充值", "使用卡密成功给uid为{$uid}的靓仔充值{$kmmoney}元,扣除{$kmmoney}元", -$kmmoney);
            wlog($uid, "卡密充值", "您使用站长的卡密成功充值{$kmmoney}元", +$kmmoney);
            mysqli_commit($link);
            // 提交后重新读取最新余额用于回显，避免用事务前快照
            $finalUser = $DB->prepare_getrow("select money from qingka_wangke_user where uid=? limit 1", [$uid]);
            $useradd = round(floatval($finalUser['money']), 2);
            $data = array('code' => 1, 'msg' => '使用成功', 'uid' => $uid, 'name' => $user['name'], 'usermoney' => $useradd, 'kmmoney' => $km['money']);
            exit(json_encode($data));
        } catch (Exception $e) {
            mysqli_rollback($link);
            $msg = $e->getMessage();
            exit(json_encode(array('code' => -1, 'msg' => $msg)));
        }
        break;
    case 'batchdeletekm':
        if ($userrow['uid'] == 1) {
            if (isset($_POST['ids']) && is_array($_POST['ids'])) {
                $ids = array_map('intval', $_POST['ids']);
                foreach ($ids as $id) {
                    $DB->prepare_query("DELETE FROM qingka_wangke_km where id=?", [$id]);
                }
                exit('{"code":1,"msg":"操作成功"}');
            } else {
                exit('{"code":-1,"msg":"无效的参数"}');
            }
        } else {
            exit('{"code":-2,"msg":"无权限"}');
        }
        break;
    case 'deletekm':
        // 删除卡密
        $id = trim(strip_tags(daddslashes($_POST['id'])));
        if ($userrow['uid'] != 1) {
            jsonReturn(-1, "您暂无此权限");
        }
        if ($id == '') {
            exit('{"code":-1,"msg":"卡密不能为空"}');
        }
        // 安全修复 2026-11-25：参数化删除
        $DB->prepare_query("delete from qingka_wangke_km where id=?", [$id]);
        $data = array('code' => 1, 'msg' => '删除成功');
        exit(json_encode($data));
        break;
}