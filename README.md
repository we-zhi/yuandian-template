<div align="center">
  <img src="docs/assets/logo.png" width="76" alt="源点模板 Logo">
</div>

<div align="center">
  <img src="docs/assets/banner.svg" alt="源点模板" width="100%">
</div>

<div align="center">

![Version](https://img.shields.io/badge/version-v1.3.5-0A84FF?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-7.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.6%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-2EA44F?style=for-the-badge)
![QQ](https://img.shields.io/badge/QQ%20Group-1004590605-12B7F5?style=for-the-badge)

</div>

> **源点模板** 是一套基于 PHP + MySQL 的站点管理模板，在 **周末模板** 基础上完成二次开发。
>
> 当前版本由 **源点** 提供后续开发、维护与更新。交流群：**QQ 1004590605**。

## 项目简介

源点模板面向订单、课程、用户与代理等站点管理场景，提供统一的后台壳层、登录页和多标签页框架。项目保留原有业务能力，同时重做界面视觉、响应式布局与浅色 / 深色主题。

它适合用于学习、二次开发和自有站点部署，不包含任何付费授权逻辑。

## 核心特性

| 模块 | 说明 |
|---|---|
| 现代中性视觉 | 系统字体、系统蓝强调色、扁平面板与细边框，减少多余装饰 |
| 浅色 / 深色模式 | 后台、登录页与内页共享主题偏好，切换后即时同步 |
| 响应式后台 | 桌面端侧栏折叠，移动端自动切换为抽屉式导航 |
| 多标签页框架 | 保留 iframe 多标签机制，适合模块较多的后台系统 |
| 业务完整性 | 订单、商品、课程、代理、费率、卡密、支付和邮件通知保持可用 |
| 安全加固 | 关键查询使用预处理语句，补充支付回调幂等与权限边界处理 |

## 界面预览

<table>
  <tr>
    <td width="50%"><img src="docs/assets/dashboard-light.png" alt="后台浅色模式" width="100%"></td>
    <td width="50%"><img src="docs/assets/dashboard-dark.png" alt="后台深色模式" width="100%"></td>
  </tr>
  <tr>
    <td align="center"><sub>后台工作台 · 浅色</sub></td>
    <td align="center"><sub>后台工作台 · 深色</sub></td>
  </tr>
</table>

<table>
  <tr>
    <td width="72%"><img src="docs/assets/login-light.png" alt="登录页浅色模式" width="100%"></td>
    <td width="28%"><img src="docs/assets/dashboard-mobile.png" alt="移动端工作台" width="100%"></td>
  </tr>
  <tr>
    <td align="center"><sub>登录页 · 双栏布局</sub></td>
    <td align="center"><sub>移动端 · 自适应布局</sub></td>
  </tr>
</table>

## 环境要求

| 组件 | 建议版本 | 说明 |
|---|---|---|
| PHP | 7.3+（推荐 7.4） | 需要 `mysqli`、`curl`、`json`、`session`、`opcache`、`redis` 扩展 |
| MySQL | 5.6+ | 建议使用 `utf8mb4` |
| Redis | 7.4+ | 队列、缓存与部分运行期功能依赖 |
| Web 服务器 | Nginx 1.21+ / Apache | Nginx 需配置伪静态，Apache 需等价重写规则 |

## 快速开始

```bash
git clone https://github.com/we-zhi/yuandian-template.git
cd yuandian-template
```

1. 将项目文件上传到网站根目录。
2. 配置伪静态，规则见 [VERSION.md](VERSION.md) 的「3.2 配置伪静态」。
3. 浏览器访问站点，按照 `/install/` 向导填写数据库和管理员账号。
4. 安装完成后删除或保护 `install/` 目录，并开启 HTTPS。

完整部署、升级和目录结构说明见 [VERSION.md](VERSION.md)。

## 项目结构

```text
assets/     主题样式、前端依赖与通用资源
confing/    配置、数据库封装、权限与公共逻辑
index/      后台页面、登录页与工作台
install/    安装向导与初始化 SQL
epay/       支付对接与回调
shop/       商城相关页面与接口
api*.php    后台接口与业务 API
VERSION.md  完整安装、架构和更新记录
```

## 安全与部署

- 不要提交 `confing/db.php`、`install/install.lock` 或任何实际数据库凭证。
- 部署后请设置强管理员密码，并在后台重新填写支付、邮件和上游平台配置。
- 建议强制 HTTPS，限制 `/install/`、`/data/` 等目录的公开访问。
- 如需启用内置 WAF，请按 `confing/360safe/` 的说明配置，并在上线前进行验证。
- 生产环境升级前请先备份数据库和关键文件，并保留回滚路径。

## 二开与交流

> 本项目是 **周末模板** 的二次开发版本，不是周末模板官方仓库。当前由 **源点** 提供后续开发、维护与更新。

- 交流群：**QQ 1004590605**
- 问题反馈：[GitHub Issues](https://github.com/we-zhi/yuandian-template/issues)
- 更新记录：[VERSION.md](VERSION.md)

## 许可证

本项目使用 [MIT License](LICENSE)，可自由使用、修改和分发。

<div align="center">
  <sub>源点模板 · 让站点管理更简单</sub>
</div>
