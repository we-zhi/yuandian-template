<?php
$mod='blank';
$title='修改密码';
require_once('headiwk.php');
?> 
<link rel="stylesheet" type="text/css" href="../assets/css/passwd.css">

<div id="passwdindex" class="fullscreen-container">
    <div class="content-wrapper">
        
        <form class="password-form">
            <div class="form-group">
                <label class="form-label">旧密码</label>
                <div class="input-group">
                    <span class="input-icon">
                        <i class="mdi mdi-lock-outline"></i>
                    </span>
                    <input type="password" v-model="oldpass" placeholder="请输入当前密码" required class="form-input">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">新密码</label>
                <div class="input-group">
                    <span class="input-icon">
                        <i class="mdi mdi-lock-plus"></i>
                    </span>
                    <input type="password" v-model="newpass" @input="checkStrength" placeholder="8位以上，含英文和数字" required class="form-input">
                </div>
                <div class="password-strength">
                    <div class="strength-bar">
                        <div :style="{
                            width: strengthWidth,
                            backgroundColor: strengthColor,
                            transition: 'width 0.3s ease'
                        }" class="strength-fill"></div>
                    </div>
                    <div class="strength-text">
                        <span v-if="strength === 'empty'">请输入新密码</span>
                        <span v-if="strength === 'short'">密码需至少8位</span>
                        <span v-if="strength === 'weak'">强度：弱（需包含英文和数字）</span>
                        <span v-if="strength === 'medium'">强度：中</span>
                        <span v-if="strength === 'strong'">强度：强</span>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">确认新密码</label>
                <div class="input-group">
                    <span class="input-icon">
                        <i class="mdi mdi-check-circle"></i>
                    </span>
                    <input type="password" v-model="confirmpass" @input="checkConfirm" placeholder="请再次输入新密码" required class="form-input">
                </div>
                <div class="confirm-status">
                    <span v-if="confirmpass && newpass !== confirmpass" class="status-error">两次输入不一致</span>
                    <span v-if="confirmpass && newpass === confirmpass" class="status-success">✓ 密码一致</span>
                </div>
            </div>
            
            <div class="button-area">
                <button type="button" @click="passwd" class="submit-btn">
                    <i class="mdi mdi-check"></i> 确认修改
                </button>
            </div>
        </form>
    </div>
</div>
</div>
<?php require_once("lightyearfooter.php");?>	
<?php require_once("footer.php");?>
<script>
new Vue({
    el: "#passwdindex",
    data: {
        oldpass: '',
        newpass: '',
        confirmpass: '',
        strength: 'empty',
        strengthWidth: '0%',
        strengthColor: '#f5f5f5'
    },
    methods: {
        checkStrength() {
            const pass = this.newpass;
            
            if (!pass) {
                this.strength = 'empty';
                this.strengthWidth = '0%';
                this.strengthColor = '#f5f5f5';
                return;
            }

            if (pass.length < 8) {
                this.strength = 'short';
                this.strengthWidth = '30%';
                this.strengthColor = '#ff4d4f';
                return;
            }

            const hasLetter = /[a-zA-Z]/.test(pass);
            const hasNumber = /\d/.test(pass);
            const hasSpecial = /[^a-zA-Z0-9]/.test(pass);

            if (!hasLetter || !hasNumber) {
                this.strength = 'weak';
                this.strengthWidth = '30%';
                this.strengthColor = '#ff4d4f';
            } else if (hasSpecial) {
                this.strength = 'strong';
                this.strengthWidth = '100%';
                this.strengthColor = '#52c41a';
            } else {
                this.strength = 'medium';
                this.strengthWidth = '60%';
                this.strengthColor = '#faad14';
            }
        },
        checkConfirm() {},
        passwd() {
            if (!this.oldpass) {
                layer.msg('请输入旧密码', {icon: 2, time: 1500});
                return;
            }

            if (this.newpass.length < 8) {
                layer.msg('新密码需至少8位', {icon: 2, time: 1500});
                return;
            }

            const hasLetter = /[a-zA-Z]/.test(this.newpass);
            const hasNumber = /\d/.test(this.newpass);
            if (!hasLetter || !hasNumber) {
                layer.msg('新密码需包含英文和数字', {icon: 2, time: 1500});
                return;
            }

            if (this.newpass !== this.confirmpass) {
                layer.msg('两次输入的密码不一致', {icon: 2, time: 1500});
                return;
            }

            const load = layer.load(2);
            $.post("/apisub.php?act=passwd", {
                oldpass: this.oldpass,
                newpass: this.newpass
            }, (data) => {
                layer.close(load);
                if (data.code === 1) {
                    layer.alert(data.msg, {icon: 1});
                } else {
                    layer.msg(data.msg, {icon: 2, time: 2000});
                }
            }).fail(() => {
                layer.close(load);
                layer.msg('网络异常，请重试', {icon: 2});
            });
        }
    }
});
</script>