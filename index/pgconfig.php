<?php
require_once('headiwk.php');

if (!isset($userrow['uid']) || intval($userrow['uid']) !== 1) {
    if (isset($secure)) {
        setcookie("admin_token", "", time() - 90000, "/", "", $secure, true);
    } else {
        setcookie("admin_token", "", time() - 90000, "/");
    }
    exit("<script language='javascript'>window.location.href='login.php';</script>");
}

$configKeys = [
    'pangu_lp_price' => '',
    'pangu_tsn_price' => '',
    'pangu_yyd_price' => '',
    'pangu_keep_price' => '',
    'pangu_sdxy_price' => '',
    'pangu_yoma_price' => '',
    'pangu_xbd_price' => '',
    'pangu_ydsj_price' => '',
    'pangu_docking_api' => '',
    'pangu_docking_uid' => '',
    'pangu_docking_key' => '',
];

if ($_POST) {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_pangu_config') {
        foreach ($configKeys as $key => $default) {
            $value = isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
            if (strpos($key, '_price') !== false) {
                if ($value === '') {
                    echo "<script>alert('价格字段不能为空');history.back();</script>";
                    exit;
                }
                if (!is_numeric($value)) {
                    echo "<script>alert('价格字段必须为数字');history.back();</script>";
                    exit;
                }
            }

            if ($key === 'pangu_docking_api') {
                if ($value === '') {
                    echo "<script>alert('接口地址不能为空');history.back();</script>";
                    exit;
                }
            }

            $checkSql = "SELECT COUNT(*) as count FROM `qingka_wangke_config` WHERE v=?";
            $checkResult = $DB->prepare_getrow($checkSql, [$key]);
            $exists = $checkResult && isset($checkResult['count']) && intval($checkResult['count']) > 0;
            if ($exists) {
                $DB->prepare_query("UPDATE `qingka_wangke_config` SET k=? WHERE v=?", [$value, $key]);
            } else {
                $DB->prepare_query("INSERT INTO `qingka_wangke_config` (v, k) VALUES (?, ?)", [$key, $value]);
            }
        }
        echo "<script>window.location.href='pgconfig.php?success=1';</script>";
        exit;
    }
}

$current = [];
foreach ($configKeys as $key => $default) {
    $value = '';
    if (isset($conf) && is_array($conf) && array_key_exists($key, $conf)) {
        $value = (string)$conf[$key];
    } else {
        $row = $DB->prepare_getrow("SELECT k FROM qingka_wangke_config WHERE v=? LIMIT 1", [$key]);
        if ($row && array_key_exists('k', $row)) {
            $value = (string)$row['k'];
        }
    }
    $current[$key] = $value;
}

$success = isset($_GET['success']) && $_GET['success'] == '1';
?>

<link rel="stylesheet" href="/assets/css/pgkeep-page.css" />

<link rel="stylesheet" href="../assets/css/element.css">
<script src="../assets/js/vue.min.js"></script>
<script src="../assets/js/element.js"></script>

<div id="content" role="main">
    <div class="app-content-body" id="pgkeep-page">
        <div class="help-card">
            <div class="real-content-wrapper" id="panguConfigApp">

            <el-alert v-if="success" title="保存成功" type="success" show-icon :closable="false" style="margin-bottom:16px;"></el-alert>

            <el-form label-width="160px" size="small">
                <el-card shadow="never" style="margin-bottom:16px;">
                    <el-form-item label="自由乐跑单价">
                        <el-input v-model="form.pangu_lp_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="体适能单价">
                        <el-input v-model="form.pangu_tsn_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="云运动单价">
                        <el-input v-model="form.pangu_yyd_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="Keep 单价">
                        <el-input v-model="form.pangu_keep_price"><template slot="append">元/公里</template></el-input>
                    </el-form-item>
                    <el-form-item label="闪动校园单价">
                        <el-input v-model="form.pangu_sdxy_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="宥马健身单价">
                        <el-input v-model="form.pangu_yoma_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="小步点单价">
                        <el-input v-model="form.pangu_xbd_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                    <el-form-item label="运动世界单价">
                        <el-input v-model="form.pangu_ydsj_price"><template slot="append">元/次</template></el-input>
                    </el-form-item>
                </el-card>

                <el-card shadow="never" style="margin-bottom:16px;">
                    <el-form-item label="接口地址">
                        <el-input v-model="form.pangu_docking_api" placeholder="https://example.com"></el-input>
                    </el-form-item>
                    <el-form-item label="对接站 UID">
                        <el-input v-model="form.pangu_docking_uid"></el-input>
                    </el-form-item>
                    <el-form-item label="对接站 Key">
                        <el-input v-model="form.pangu_docking_key"></el-input>
                    </el-form-item>
                </el-card>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <el-button type="primary" @click="submit" :loading="submitting">保存</el-button>
                </div>
            </el-form>
            </div>
        </div>
    </div>
</div>

<script>
new Vue({
    el: '#panguConfigApp',
    data: function() {
        return {
            success: <?php echo $success ? 'true' : 'false'; ?>,
            submitting: false,
            form: <?php echo json_encode($current, JSON_UNESCAPED_UNICODE); ?>
        };
    },
    methods: {
        submit: function() {
            var self = this;
            self.submitting = true;

            var form = document.createElement('form');
            form.method = 'post';
            form.action = '';

            function addHidden(name, value) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value == null ? '' : String(value);
                form.appendChild(input);
            }

            addHidden('action', 'save_pangu_config');

            Object.keys(self.form || {}).forEach(function(key) {
                addHidden(key, self.form[key]);
            });

            document.body.appendChild(form);
            form.submit();
        }
    }
});
</script>

<?php require_once("lightyearfooter.php"); ?>
