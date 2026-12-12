# 源点模板

一套基于 PHP + MySQL 的站点管理模板，包含后台管理、订单与商品、代理与费率、卡密、支付对接、邮件通知和多标签页框架。

> 本文档为完整包的唯一说明文档，已合并原先的 `docs/安装配置教程.md`、`docs/架构说明.md`、`readme.txt` 与 `更新说明.txt`。

## 导航

- [版本与兼容](#1-版本与兼容)
- [环境要求](#2-环境要求)
- [部署与安装](#3-部署与安装)
- [配置与运行](#4-配置与运行)
- [系统架构](#5-系统架构)
- [数据迁移](#6-数据迁移)
- [更新记录](#7-更新记录)
- [支持](#8-支持)

---

## 1. 版本与兼容

**v1.3.5**（源点模板）—— 在 v1.3.4.2 基础上完成后台与登录页视觉升级：新增现代中性浅色/深色主题、响应式侧栏与移动端抽屉；业务接口、菜单权限和 iframe 多标签机制保持不变，并完成发布前安全审计。

- v1.3.5 = v1.3.4.2 + 现代中性主题，详见「7. 更新记录」。
- v1.3 起已移除全部 SourceGuardian SG16 加密文件（`index/menuiwk.php`、`index/jiaozhun.php`），**不再依赖 SG 扩展**。
- 当前平台标识统一为 `yd => 源点`，下单兼容 `29` 与 `yd`，查课 / 撤档 / 补刷使用 `yd`。

---

## 2. 环境要求

| 组件 | 最低版本 | 说明 |
|---|---|---|
| Nginx | 1.21+ | 建议使用；Apache 亦可，需等价配置伪静态 |
| PHP | 7.3+（推荐 7.4） | 需启用 `mysqli`、`curl`、`json`、`session` 等常用扩展 |
| MySQL | 5.6+ | 建议 utf8mb4 |
| Redis | 7.4+ | 队列与缓存依赖 |
| 进程守护（宝塔） | 3.0+ | 运行 `cronein/` 常驻进程时使用 |

必装 PHP 扩展：`opcache`、`redis`。

> 安装器会在 `install/index.php` 中自动检测 PHP 版本、MySQL 连接、Redis 扩展、opcache / redis 扩展。

---

## 3. 部署与安装

### 3.1 上传代码

将完整包所有文件上传到网站根目录，目录结构保持一致。

系统检测规则：

- 无 `confing/db.php`：访问域名自动跳转 `/install/`。
- 已有 `confing/db.php`：正常进入系统登录页。

### 3.2 配置伪静态

宝塔：网站 → 设置 → 伪静态，粘贴：

```nginx
location / {
    try_files $uri $uri/ $uri.php$is_args$args;
}
```

Apache 需配置等价的重写规则。

### 3.3 安装流程

浏览器访问域名，自动跳转 `/install/`：

1. 环境检测（PHP / MySQL / Redis / 扩展）。
2. 填写数据库信息（主机、端口、用户名、密码、数据库名）。
3. 设置管理员账号密码。
4. 完成安装。

安装程序自动执行 `install/database.sql` 建表与初始化默认菜单，**无需手动导入 SQL**。

安装产物：

- `confing/db.php` —— 数据库连接配置，内含随机 `$verification` 密钥（`SYS_KEY`）。
- `install/install.lock` —— 安装锁，防止重复安装。

### 3.4 SSL / HTTPS

宝塔：网站 → 设置 → SSL → Let's Encrypt → 申请证书。

> 证书申请成功后，必须开启「强制 HTTPS」才算配置生效。

### 3.5 重新安装 / 升级

#### 重装

物理删除以下文件后重新访问 `/install/`：

```text
confing/db.php
install/install.lock
```

> 安装器已移除 `?force` 旁路，重装必须删除上述两个文件。

#### 已上线站点升级到 v1.3.5

1. 备份数据库与关键文件。
2. 覆盖部署新版本文件。
3. 旧库若缺少高级选项字段，按安装初始 SQL `install/database.sql` 中的字段定义补齐 `config`、`remarks`、`city`、`advanced_remarks`、`advanced_mode`。
4. 清理 `getclass` 的 Redis 缓存并重新同步商品。
5. 到「分类设置」为需要高级选项的分类开启 `advanced_mode`：`1=龙龙`，`2=PUP`，`0=关闭`。
6. 升级后强制刷新一次浏览器缓存，使新的主题样式表生效。

### 3.6 上线前检查

1. 物理删除 `install/` 目录（双重防护）。
2. 开启 WAF：`confing/360safe/webscan_cache.php`，或使用其他 WAF；默认关闭。
3. 开启强制 HTTPS。
4. 确认回调日志位于 `data/logs/`，且 `data/.htaccess` 禁止 web 访问。

已知事项：

- 重装必须删除 `confing/db.php` 与 `install/install.lock`（已移除 `?force` 旁路）。
- 上线前请物理删除 `install/` 目录。
- 360 WAF 默认关闭，建议上线前开启或使用其他 WAF。

---

## 4. 配置与运行

### 4.1 平台对接

入口：`/api/get.php?act=<action>`，转发至根目录 `api.php`。

后台路径：代理系统 → 平台对接（`index/docking.php`），查看参数文档与个人 UID / KEY。

当前平台标识统一为 `yd => 源点`：

- 下单兼容 `29` 与 `yd`；查课、撤档、补刷使用 `yd`。
- 下单透传高级选项 `config` / `remarks` / `city`。
- 对接文档包含「可选请求参数（高级选项）」说明与请求示例。

### 4.2 接单商城

- 买家侧：`/shop/?uid=<商户UID>`（Vant 五步流程）。
- 商户侧：后台「接单商城」菜单。

| 页面 | 文件 | 功能 |
|---|---|---|
| 基础配置 | `index/shopConfig.php` | 商城开关、名称、公告、支付参数 |
| 网课配置 | `index/shopClass.php` | 上架课程、定价 |
| 订单列表 | `index/shopOrder.php` | 查看本商户订单 |
| 文档 | `index/shopDoc.php` | 对接说明 |

接口：`/shopapi.php?act=<action>`，JSON 请求体。

- 免登录接口：`getShopInfo`、`queryCourse`、`pay`、`serve`、`updateCourseTime`。
- 其余接口需登录态，并按 `uid` 隔离数据（管理员 `uid=1` 可见全部）。

支付：易支付 / 码支付（epay），跳转式支付。回调 `/shop/lib/notify_url.php`，含**签名验证 + 金额核对**双重校验。

### 4.3 邮件配置

- SMTP 配置页面：后台 `index/smtp.php`。
- 邮件模板：`mail/`（登录 / 注册 / 重置），`PHPMailer/` 提供发送能力。

### 4.4 定时任务（HTTP，需 key 鉴权）

v1.3 起以下入口需要携带数据库中对应的独立私密 key，不再由 `SYS_KEY` 派生：

| 入口 | 用途 | 数据库字段 |
|---|---|---|
| `push.php` | 每日数据 / 余额预警推送 | `cron_key_push` |
| `delete.php` | 自动封禁 / 删除零余额账号 | `cron_key_delete` |
| `daily.php` | 每日数据推送 | `cron_key_daily` |
| `upyid.php` | 批量回填订单远程 ID | `cron_key_upyid` |

完整带 key 链接可在后台「站长帮助」页复制，并支持单独重置密钥；重置后旧链接立即失效。

示例：

```bash
0 9 * * * curl -s "https://你的域名/push.php?key=KEY" > /dev/null
*/30 * * * * curl -s "https://你的域名/delete.php?key=KEY" > /dev/null
```

### 4.5 常驻进程（Redis 队列）

在宝塔「进程守护管理器」中配置 `cronein/` 下的脚本：

| 脚本 | 用途 |
|---|---|
| `cronein/ein_add.php` | 新增订单处理进程 |
| `cronein/ein_push.php` | 订单推送进程 |
| `cronein/ein_worker.php` | 订单工作进程（多队列） |

---

## 5. 系统架构

本章按「入口路由 → 基础设施 → 接口层 → 业务页面层 → 课程对接适配层 → 货源同步 → 商城 / 支付 → 计划任务 / 辅助组件」分层说明整站结构，仅描述当前完整包内实际存在的文件与目录。

### 5.1 总体分层

```text
┌──────────────────────────────────────────────────────────┐
│ 入口路由层  index.php / welcome/ / install/               │
├──────────────────────────────────────────────────────────┤
│ 基础设施层  confing/（引导、数据库、会话、权限、WAF、菜单） │
├───────────────┬──────────────────────┬───────────────────┤
│ 接口层        │ 业务页面层            │ 商城/支付         │
│ api*.php      │ index/*.php           │ shop/ + shopapi.php│
│ api/ get/     │ （LightYear/Element/  │ epay/             │
│ mqkm.php      │  Vue 后台渲染）        │                   │
│ mqgd.php      │                       │                   │
├───────────────┴──────────┬────────────┴───────────────────┤
│ 课程对接适配层 Checkorder/│ 货源同步 jkjg/                  │
├──────────────────────────┴────────────────────────────────┤
│ 计划任务 / 常驻进程 / 辅助组件                              │
│ daily delete push upyid / cronein/ / mail/ / PHPMailer/    │
├───────────────────────────────────────────────────────────┤
│ 数据层  MySQL（qingka_wangke_*）+ Redis（队列/缓存）        │
└───────────────────────────────────────────────────────────┘
```

顶层目录速查：

```text
confing/          全局配置与引导（common.php / iwkmon.php / config.php）
Checkorder/       全局函数库与课程对接适配层
index/            后台页面
shop/             买家商城前端
install/          安装程序与 database.sql
epay/             易支付 / 码支付 SDK
api/              对接接口
cronein/          计划任务 / 常驻进程脚本
jkjg/             货源同步 / 监控
data/             运行期数据（回调日志等，已用 .htaccess 禁止 web 访问）
index/已归档功能/  历史功能（无外部引用，可删除）
```

### 5.2 入口路由层

| 文件 / 目录 | 职责 |
|---|---|
| `index.php` | 全站根入口：无 `confing/db.php` 跳 `/install/`；已安装时按 `welcome_enabled` 跳 `/welcome/`，否则跳 `/index/index` |
| `install/index.php` | 安装器（环境检测、数据库测试、建库写配置、生成 `install.lock`） |
| `welcome/index.php` | 欢迎页入口（模板选择由后台「系统设置 → 网站配置」控制） |
| `authpage.php` | 系统配置提示页 |
| `captcha.php` | 图形验证码（算式验证码，一次性消费） |

### 5.3 基础设施层（confing/）

#### 引导与运行环境

| 文件 | 职责 |
|---|---|
| `common.php` | 常规页面引导：`IN_CRONLITE`、`ROOT`、时区、会话、数据库初始化；支持 `IWK_SESSION_READONLY` 只读会话模式（供轮询接口避免排他锁） |
| `iwkmon.php` | 业务接口通用引导：初始化 `$userrow`、`$islogin`、站点路径、数据库连接，供 `api*.php`、`mqkm/mqgd` 等复用 |
| `config.php` | `DB` 数据库类（`mysqli`，含 `prepare_getrow` / `prepare_query` 等参数化方法） |

#### 权限与拦截

| 文件 | 职责 |
|---|---|
| `permission.php` | 登录校验、权限边界与页面访问辅助 |
| `intercept.php` | 未登录 / 越权拦截（Ajax 返回 JSON，页面跳登录） |
| `menu_helper.php` | 动态菜单渲染 `renderFullMenu()` |

#### 安全组件

| 目录 | 职责 |
|---|---|
| `360safe/` | 360 Web 防火墙（WAF），默认关闭，上线前建议开启 |

#### 数据库配置

- 安装成功后生成 `confing/db.php`（数据库连接信息 + 随机 `$verification` 密钥）。
- `$verification` 在 `common.php` / `iwkmon.php` 中被定义为 `SYS_KEY`，供通用加密等使用；**定时任务不由此密钥派生**，而是使用数据库独立 `cron_key_*`。

### 5.4 接口层

#### 对外 / 平台对接 API

| 文件 | 职责 |
|---|---|
| `api.php` | 对外主接口，上游平台对接与商户计费（`?act=add/get/chadan/...`），Redis `db 11` |
| `api/get.php` | `/api/get.php?act=xxx` 对外入口，兼容 JSON body / form / GET，转发至根 `api.php` |
| `api/index.php` | 站点内 API 入口（如 `getmoney` 余额查询） |

#### 管理端 / 用户端接口

| 文件 | 职责 |
|---|---|
| `apiadmin.php` | 管理员接口（仅 `uid=1`，登录态校验） |
| `apisub.php` | 用户 / 站内接口（登录态 + 权限，支持 JSON body） |

#### 商城接口

| 文件 | 职责 |
|---|---|
| `shopapi.php` | 接单商城对外接口（`?act=xxx`，JSON 请求体；含免登录与登录态两类 act） |

#### 卡密 / 工单接口

| 文件 | 职责 |
|---|---|
| `mqkm.php` | 卡密 CRUD 与兑换（`paykm` 事务 + 行锁防并发重复兑换） |
| `mqgd.php` | 工单提交 / 查询（对接第三方工单） |

### 5.5 业务页面层（index/）

后台页面统一由 `head.php` / `headiwk.php` / `footer.php` / `lightyearfooter.php` 等拼装，前端为 LightYear + Element UI + Vue，静态资源位于 `assets/`、`yyassets/`。

#### 总览 / 首页

| 文件 | 职责 |
|---|---|
| `index.php` | 后台首页（菜单、通知、数据总览） |
| `home.php` | 首页 / 数据面板 |
| `data.php` | 数据统计 |

#### 用户 / 代理 / 等级

| 文件 | 职责 |
|---|---|
| `userlist.php` | 用户列表 |
| `userinfo.php` | 用户详情 |
| `dengji.php` | 代理等级 |
| `downadmin.php` | 下级 / 代理管理 |
| `zhiya.php` | 直押管理 |
| `zhiyapeizhi.php` | 直押配置 |

#### 商品 / 分类 / 货源

| 文件 | 职责 |
|---|---|
| `class.php` | 商品管理 |
| `addiwk.php` | 添加 / 编辑网课（含高级选项配置） |
| `addwc.php` | 添加 / 编辑网课（分类内快速添加） |
| `fenlei.php` | 分类设置（含 `advanced_mode` 高级选项开关） |
| `huoyuan.php` | 货源管理 |
| `jkjg.php` | 价格监控页面 |
| `list.php` | 商品 / 分类列表展示 |
| `price.php` | 价格设置 |
| `myprice.php` | 我的价格 / 改价 |
| `tuijianpd.php` | 推荐排序 |
| `flash_sdxy.php` / `flashconfig.php` | 闪购 / 秒杀与配置 |

#### 对接 / 下单配置

| 文件 | 职责 |
|---|---|
| `docking.php` | 平台对接文档与个人 UID / KEY（含高级选项参数说明） |
| `apiinfo.php` | API 信息 |
| `getconfig.php` | 查询 / 进度接口配置 |
| `pgconfig.php` | 平台相关配置 |
| `pglp.php` / `pglp2.php` / `pgsdxy.php` / `pgtsn.php` / `pgxbd.php` / `pgydsj.php` / `pgyoma.php` / `pgyyd.php` | 各平台对接页面 |
| `pgkeep.php` | 平台保留 / 维护 |

#### 订单 / 补单 / 财务

| 文件 | 职责 |
|---|---|
| `pay.php` | 订单支付 / 充值 |
| `paylist.php` | 支付 / 订单列表 |
| `fkgl.php` | 付款管理 |
| `yjdj.php` | 一键对接 |
| `zxsj.php` | 在线时间 |
| `zzbz.php` | 增值备注 / 站长帮助 |

#### 卡密 / 工单 / 公告

| 文件 | 职责 |
|---|---|
| `kmguanli.php` | 卡密管理 |
| `paykm.php` | 卡密支付 |
| `gongdan.php` | 工单管理 |
| `gonggao.php` | 公告管理 |
| `mzsm.php` | 免责说明 |

#### 系统 / 邮件 / 日志

| 文件 | 职责 |
|---|---|
| `getconfig.php` | 系统配置 |
| `webest.php` | 网站设置（含欢迎页开关） |
| `welcomeconfig.php` | 欢迎页模板配置 |
| `smtp.php` | SMTP 邮件配置 |
| `email_mass.php` | 群发邮件 |
| `tuisong.php` | 推送配置 |
| `log.php` | 日志 |
| `passwd.php` | 密码修改 |
| `login.php` | 登录页 |
| `menu.php` | 菜单页 / 菜单管理 |

#### 接单商城后台

| 文件 | 职责 |
|---|---|
| `shopConfig.php` | 商城基础配置 |
| `shopClass.php` | 商城网课配置 |
| `shopOrder.php` | 商城订单 |
| `shopDoc.php` | 商城对接文档 |

### 5.6 课程对接适配层（Checkorder/）

这是「下单 / 查课 / 进度 / 补刷」等课程操作的核心适配层，向上游平台发起请求并把结果写回订单表。

| 文件 | 职责 |
|---|---|
| `configuration.php` | 通用函数：`daddslashes`、`filter_sql_injection`、`real_ip` 等 |
| `xdjk.php` | 下单适配（当前标识 `yd => 源点`，`addWk()` 组装参数并请求上游 `api.php?act=add`） |
| `ckjk.php` | 查课适配 |
| `jdjk.php` | 进度查询适配 |
| `bsjk.php` | 课程补刷适配 |
| `msjk.php` | 秒刷相关适配 |
| `xgjk.php` | 修改密码适配 |
| `ztjk.php` | 状态同步适配 |

### 5.7 货源同步 / 监控（jkjg/）

| 文件 | 职责 |
|---|---|
| `jkjg.php` | 货源价格监控 / 同步 |
| `jkjgts.php` | 货源同步推送 / 同步任务（含平台标识与高级选项同步逻辑） |

### 5.8 商城 / 支付层

#### 买家商城（shop/）

| 文件 | 职责 |
|---|---|
| `shop/index.php` | 买家下单页（Vant 五步流程，`/shop/?uid=<商户UID>`） |
| `shop/lib/CommonPayService.class.php` | 通用支付服务类 |
| `shop/lib/notify_url.php` | 支付回调（签名验证 + 金额核对） |
| `shop/lib/return_url.php` | 支付返回页 |
| `shop/static/` | 本地化前端资源（Vant / Vue / Element / axios 等） |
| `shop/images/` | 课程图标 |

#### 易支付 / 码支付（epay/）

| 文件 | 职责 |
|---|---|
| `epay/epay.php` | 易支付发起 |
| `epay/notify_url.php` | 支付回调（参数化 + 金额校验） |
| `epay/return_url.php` | 支付返回页 |

### 5.9 计划任务 / 常驻进程 / 辅助组件

#### 定时任务（HTTP 触发，需 key 鉴权）

| 文件 | 职责 | 鉴权 key |
|---|---|---|
| `daily.php` | 每日数据推送 | `cron_key_daily` |
| `delete.php` | 自动封禁 / 删除零余额僵尸账号 | `cron_key_delete` |
| `push.php` | 推送任务（每日数据 / 余额预警 / 货源预警 / API 余额预警） | `cron_key_push` |
| `upyid.php` | 批量查单并回填远程订单号 `yid` | `cron_key_upyid` |

#### 常驻进程（Redis 队列）

| 文件 | 职责 |
|---|---|
| `cronein/ein_add.php` | 新增订单处理进程（Redis `db 10`，队列 `addoid`） |
| `cronein/ein_push.php` | 订单推送进程（Redis `db 6`，队列 `oidblpt`） |
| `cronein/ein_worker.php` | 订单工作进程（多队列：`plztoid`/`oidsydcl`/`oidjxz`/`oidblpt`/`oidstdks`/`oidsjxz`） |

#### 邮件与第三方库

| 目录 / 文件 | 职责 |
|---|---|
| `mail/` | 邮件 HTML 模板（登录 / 注册 / 重置）与 `loader.php` 模板加载 |
| `PHPMailer/` | PHPMailer 邮件发送库 |

### 5.10 数据层

#### MySQL（`install/database.sql` 初始化）

核心表前缀 `qingka_wangke_*`，常见：

| 表 | 用途 |
|---|---|
| `qingka_wangke_user` | 用户 / 代理 / 站长账号 |
| `qingka_wangke_class` | 商品（含 `config`、`remarks` 高级选项字段） |
| `qingka_wangke_fenlei` | 分类（含 `advanced_mode` 高级选项开关） |
| `qingka_wangke_order` | 订单（含 `config`、`city`、`advanced_remarks`） |
| `qingka_wangke_huoyuan` | 货源 / 平台账号（含 `pt` 平台标识） |
| `qingka_wangke_config` | 站点配置（含 `cron_key_*` 私密 key） |
| `qingka_wangke_km` | 卡密 |
| `qingka_wangke_gongdan` | 工单 |
| `qingka_wangke_log` | 操作 / 推送日志 |

#### Redis

| DB | 用途 |
|---|---|
| `0` | 队列 `plztoid`（订单处理） |
| `6` | 队列 `oidblpt`（推送） |
| `7` | 队列 `oidsydcl` |
| `8` | 队列 `oidsjxz` |
| `9` | 队列 `oidjxz` |
| `10` | 队列 `addoid` / `oidstdks` |
| `11` | `api.php` 对接接口缓存 |

### 5.11 平台对接标识

当前完整包已统一为：

```php
$data = array(
    "yd"   => "源点",
    "week" => "week",
);
```

- 下单兼容 `29` 与 `yd`；查课、撤档、补刷分支同步使用 `yd`。
- 下单透传高级选项 `config` / `remarks` / `city`。

### 5.12 常见定位索引

| 想找… | 先看… |
|---|---|
| 页面打不开 / 自动跳安装 | `index.php`、`confing/db.php`、`install/install.lock` |
| 后台接口报错 | `apiadmin.php`、`apisub.php`、`confing/iwkmon.php` |
| 下单 / 查课逻辑 | `Checkorder/xdjk.php`、`ckjk.php`、`bsjk.php` |
| 上游对接文档 | `index/docking.php` |
| 货源同步 | `jkjg/jkjg.php`、`jkjg/jkjgts.php` |
| 商城下单 / 支付 | `shop/index.php`、`shopapi.php`、`shop/lib/`、`epay/` |
| 卡密兑换并发 | `mqkm.php` 的 `paykm` |
| 定时任务链接 | 后台「站长帮助」，或 `daily/delete/push/upyid.php` 的 key 鉴权逻辑 |

---

## 6. 数据迁移

从其他模板迁入数据库，操作较复杂且加密不可逆，**务必先备份**。

核心流程：

1. 导出旧库 `qingka_wangke_user` 表（单独导出）。
2. 删除当前系统同名表并导入旧表。
3. 在 `qingka_wangke_user` 表执行以下 SQL，给未带 `@qq.com` 后缀的账号补后缀：

```sql
UPDATE qingka_wangke_user
SET `user` = CONCAT(`user`, '@qq.com')
WHERE `user` NOT LIKE '%@qq.com';
```

4. 若旧库缺少当前版本字段，请依据 `install/database.sql` 的标准表结构手动补齐。
5. 订单表 `qingka_wangke_order` 同理：删除当前表、导入旧表，再补齐缺失字段。
6. 确认无误后正常登录。

> 数据迁移可能不可逆，操作前务必备份数据库。

---

## 7. 更新记录

> 记录范围：仅记录影响程序行为、兼容性、安全性、部署方式、运维操作或界面主题的变更；局部文案与说明文档调整不记录。

### 7.0 v1.3.5 现代中性主题

#### 后台与登录页

- 新增 `assets/css/modern-theme.css`、`modern-shell.css`、`modern-login.css`，采用系统字体、系统蓝强调色、扁平面板与细边框；取消渐变背景、大面积玻璃卡片和装饰插画。
- 重做后台侧栏、顶栏、用户菜单、通知面板、主题配置面板及 iframe 多标签导航。
- 侧栏支持桌面折叠轨道模式和移动端抽屉模式；小屏自动隐藏标题信息并保留主要操作。
- 登录页改为左侧标题、右侧表单的双栏布局，保留原账号密码、邮箱验证码、注册与重置密码流程。
- 保留现有 Vue / Element / Layui / Bootstrap 依赖，不替换业务框架，不修改接口和权限逻辑。

#### 主题同步与兼容

- 内页通过 `iwk_index_theme_mode` 同步后台深色模式；已打开和后续加载的同源 iframe 会立即同步，未加载主题存储时默认使用浅色。
- 登录页复用 `iwk_index_theme_mode`，与后台共享深浅色偏好，并补齐深色背景和移动端显示。
- 导航区域保留轻量透光效果，内容面板使用实色；浏览器不支持 `backdrop-filter` 时自动回退为实色。
- 按钮、输入框、表格和通用卡片统一为中性视觉，业务页面可逐步细化。

#### 安全与发布

- 清空安装 SQL 中预置的上游平台 `akcookie`、`dklcookie`、`nanatoken` 凭证，部署后需在后台重新填写。
- 将原“系统授权验证”页改为中性的系统配置提示，安装 SQL 默认滚动公告改为“欢迎使用本模板”。
- 项目许可证采用 MIT，品牌文案统一为“模板”。
- 修复 `apisub.php` 滚动公告写库 SQL 注入；充值活动配置、邮件模板写入改为预处理语句。
- 修复 `confing/permission.php` 调用未定义 `prepare_exec()` 的致命错误，并为 `duijie.php` 增加仅管理员可访问校验。
- `epay/epay.php`、`epay/return_url.php` 的订单查询与状态更新改用预处理语句。
- 新增主题说明后版本号更新为 `v1.3.5`。

### 7.1 v1.3.4.2 安装包整理

- 版本号在 v1.3.4.1 基础上递增 `0.0.0.1` 至 `v1.3.4.2`。
- 安装 SQL 统一为 `install/database.sql`；移除内容已并入初始 SQL 的 `1.3.4_高级选项分类开关_升级SQL.sql` 与 `install/upgrade_v1.1.sql`。
- 移除一次性 PHP 补丁脚本 `_yd_patch.py`；其平台标识兼容改动已包含在现行 PHP 文件中。

### 7.2 v1.3.4.1 更新

#### 平台对接

- 平台对接标识统一改为 `yd => 源点`，移除旧 `skyriver => 天河` 标识。
- 下单接口同时兼容 `29` 与 `yd`；查课、撤档、补刷分支同步切换为 `yd`。
- 下单透传 `config / remarks / city` 三个高级选项参数至源点 `api.php?act=add`。

#### 高级选项

- 商品表新增 `config`、`remarks`；订单表新增 `config`、`city`、`advanced_remarks`；分类表新增 `advanced_mode`。
- `getclass` 接口下发 `docking / advanced_mode / config / remarks`，供下单页动态渲染高级选项。
- 下单页新增「龙龙备注 / 龙龙代理IP」与 PUP 高级选项，按分类 `advanced_mode` 开关控制：
  - `advanced_mode = 0`：关闭
  - `advanced_mode = 1`：龙龙（渠道 37，透传 `config/remarks/city`）
  - `advanced_mode = 2`：PUP（渠道 11，选项合并至账号密码前缀）
- 后台「分类设置」新增高级选项模式下拉开关。
- 高级选项字段已并入安装初始 SQL `install/database.sql`。

#### 涉及文件

`api.php`、`apiadmin.php`、`apisub.php`、`duijie.php`、`Checkorder/bsjk.php`、`Checkorder/ckjk.php`、`Checkorder/jdjk.php`、`Checkorder/xdjk.php`、`index/addiwk.php`、`index/docking.php`、`index/fenlei.php`、`jkjg/jkjgts.php`、`install/database.sql`。

### 7.3 v1.3.4 更新

#### 代理与费率

- 开户与改价费率统一按整数分校验，支持 `0.05` 步进的 `0.05–1.00`，修复 `0.9`/`0.95` 被判「费率不合法」。
- 给下级充值改为等额扣款：充多少扣多少，不再按费率比例加价；事务 + 行锁防止并发错账。
- 普通上级改价手续费由 3 积分调整为 **1 积分**；站长（UID=1）改价只更新费率，不扣费、不调整任何余额、不自动充值。
- 新增「删除代理」：仅允许删除直属代理，保护站长与自身账号，代理名下仍有下级时拒绝删除；删除后回收尾部自增 UID。
- 移除登录与请求流程中按 `money`/`zcz` 差额自动封禁的逻辑，避免调费后误封。

#### 欢迎页

- 欢迎页开关与模板选择并入「系统设置 → 网站配置」，开启前必须选择存在的模板。
- 欢迎页「查单」按钮固定跳转站内 `/get/`，不再指向 `/Checkorder/` 或外部域名。

#### 定时任务

- `daily.php`、`delete.php`、`push.php`、`upyid.php` 改为校验数据库中的独立私密 key（`cron_key_*`）。
- 站长帮助页展示带 key 的可复制完整任务链接，并支持单独重置密钥；旧链接重置后立即失效。

### 7.4 v1.3 安全修复

在 v1.2（v1.1.2）基础上完成的安全加固，全部经源码级回归验证：

| 项 | 内容 |
|---|---|
| SQL 注入 | `api.php` 全文 46 处改参数化；`shop/lib/notify_url.php`、`epay/notify_url.php` 回调全参数化；`mqkm.php` 卡密 CRUD 参数化；`apisub.php` 两处 LIMIT 数字注入用 `intval` 堵死 |
| 支付安全 | `shopapi.php pay` 服务端重算金额（客户端 money 作废）；回调 `floatval` 严格比较 + `FOR UPDATE` 行锁 + 状态机原子更新 + 事务回滚 |
| 卡密竞态 | `mqkm.php paykm` 事务 + 行锁 + 条件更新，杜绝并发重复兑换 |
| 安装器 | 移除 `?force` 重装旁路 |
| 密码 | 注册改 `password_hash`，登录仅接受 `password_verify` |
| 验证码 | 邮箱验证码发送频控（60s/邮箱、日5/IP、日20）+ 验证 5 次上限；图形验证码加强 + 过期 + 失败锁定 + 一次性消费 |
| CSRF | 登录 cookie 改 `SameSite=Lax` + `HttpOnly`；`checkRefererHost` 加固 |
| 权限边界 | cron 入口（daily/delete/push/upyid）加 key 鉴权；iwkmon/common token 解码容错 |
| 信息泄露 | 回调日志移入 `data/logs/` 并配 `.htaccess` 禁 web 访问；修复 Host 头开放重定向 |
| 冗余清理 | 删除 SG16 加密死文件 `index/menuiwk.php`、`index/jiaozhun.php` |

### 7.5 wk1.1 历史补丁

#### 快速对接功能（已从本地完整包移除）

- 加价计算简化为乘法（成本 × 倍率）与加法（成本 + 加价金额）两种；删除「倍率 × 费率 × 5」档，后端 `duijie.php` 的 `calc=2` 一并移除，默认改为乘法 `calc=1`。
- 预览表增加「成本价 / 加价后售价 / 单条利润」三列，成本价列黄色高亮；表头上方新增调价对照条，滚动查看成本价时仍可调整倍率 / 加价并实时重算。
- 新增「上游总成本 / 加价后总售价 / 总利润 / 平均单条利润」四连统计卡。
- 手机自适应：表格横向滚动，调价条 / 统计卡窄屏堆叠。
- 兜底校验：倍率 / 加价为空或 ≤0 时红色警告并禁止上架。

#### 商品设置

- 删除顶部红色「批量」按钮（原功能为按分类批量删除该分类下全部商品）；「操作」下拉中的查询 / 一键上下架 / 批量删除 / 批量移动保留。
- 后端 `apiadmin.php` 的 `batchdeletecategorygoods` 接口保留（无前端引用，无害）。
- 修复批量功能失效：根因是前端用 vue-resource 的 `emulateJSON` 提交数组，服务端 `$_POST` 收到 JSON 字符串而非原生数组，原 `is_array()` 判断失败导致静默无效；前端统一 `JSON.stringify` 后提交，后端新增 `wk_parse_array_param()` 兼容「原生数组 / JSON 字符串」两种入参。
- 商品 ID 复用：删除商品（单个 / 批量 / 按分类清空）后自动执行 `ALTER TABLE qingka_wangke_class AUTO_INCREMENT = MAX(cid)+1`，回收尾部空号。

#### CDN 资源本地化 / 国内化

- `index/myprice.php`：staticfile 的 vue / vue-resource / axios 全部改用本地 `assets/js/`。
- `index/addiwk.php`：cdnjs 的 layer.js 改用本地 `assets/layer/layer.js`。
- `index/home.php`：jsdelivr 的 `@mdi/font` 改用本地 `materialdesignicons.min.css`。
- `index/jkjg.php`：cdnjs 的 vue3 / element-plus / axios 改用 bootcdn，失败回退 cdnjs。
- `install/index.php`：unpkg 回退改为 staticfile 回退。
- `shop/index.php`：unpkg 的 vant 改用 bootcdn；本地 `vant.min.js` / `vant.min.css` 已补全。
- 新增本地资源：`assets/js/axios.min.js`、`shop/static/js/vant.min.js`、`shop/static/css/vant.min.css`。

#### 对接文档样式

#### 涉及文件

`apiadmin.php`、`duijie.php`、`index/quickdock.php`（已删除，不再随包分发）、`index/class.php`、`index/docking.php`、`index/shopDoc.php`、`index/myprice.php`、`index/addiwk.php`、`index/home.php`、`index/jkjg.php`、`install/index.php`、`shop/index.php`、`assets/js/axios.min.js`、`shop/static/js/vant.min.js`、`shop/static/css/vant.min.css`。

> 该补丁 PHP 文件已通过 `php -l` 语法校验，全部无语法错误。

---

## 8. 支持

问题反馈与后续更新请通过 GitHub Issues 提交。
