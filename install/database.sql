-- MySQL dump 10.13  Distrib 5.7.44, for Linux (x86_64)
--
-- Host: localhost    Database: 2222
-- ------------------------------------------------------
-- Server version	5.7.44-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `qingka_admin_notice`
--

DROP TABLE IF EXISTS `qingka_admin_notice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_admin_notice` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '通知ID',
  `uid` int(11) NOT NULL DEFAULT '1' COMMENT '用户ID（默认1为站长）',
  `type` varchar(50) NOT NULL DEFAULT 'update' COMMENT '通知类型：update=系统更新',
  `title` varchar(255) NOT NULL COMMENT '通知标题',
  `content` text NOT NULL COMMENT '通知内容',
  `update_id` int(11) DEFAULT '0' COMMENT '更新包ID',
  `update_version` varchar(50) DEFAULT '' COMMENT '更新版本号',
  `update_name` varchar(255) DEFAULT '' COMMENT '更新包名称',
  `status` varchar(20) NOT NULL DEFAULT 'unread' COMMENT '状态：unread=未读, read=已读',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `read_time` datetime DEFAULT NULL COMMENT '阅读时间',
  PRIMARY KEY (`id`),
  KEY `uid` (`uid`),
  KEY `type` (`type`),
  KEY `status` (`status`),
  KEY `update_id` (`update_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='站长通知表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_admin_notice`
--

LOCK TABLES `qingka_admin_notice` WRITE;
/*!40000 ALTER TABLE `qingka_admin_notice` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_admin_notice` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_faka_goods`
--

DROP TABLE IF EXISTS `qingka_faka_goods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_faka_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '商品ID',
  `name` varchar(255) NOT NULL COMMENT '商品名称',
  `image` varchar(500) DEFAULT NULL COMMENT '商品图片',
  `description` text COMMENT '商品介绍',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '价格',
  `stock` int(11) NOT NULL DEFAULT '0' COMMENT '库存数量',
  `delivery_content` text COMMENT '发货内容',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态：1启用 0禁用',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序',
  `addtime` int(11) NOT NULL COMMENT '添加时间',
  `updatetime` int(11) NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='发卡商品表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_faka_goods`
--

LOCK TABLES `qingka_faka_goods` WRITE;
/*!40000 ALTER TABLE `qingka_faka_goods` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_faka_goods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_faka_orders`
--

DROP TABLE IF EXISTS `qingka_faka_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_faka_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '订单ID',
  `order_no` varchar(50) NOT NULL COMMENT '订单号',
  `uid` int(11) NOT NULL COMMENT '用户ID',
  `goods_id` int(11) NOT NULL COMMENT '商品ID',
  `goods_name` varchar(255) NOT NULL COMMENT '商品名称',
  `price` decimal(10,2) NOT NULL COMMENT '价格',
  `delivery_content` text COMMENT '发货内容',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '状态：0待发货 1已发货 2已完成',
  `addtime` int(11) NOT NULL COMMENT '下单时间',
  `delivery_time` int(11) DEFAULT NULL COMMENT '发货时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_no` (`order_no`),
  KEY `uid` (`uid`),
  KEY `goods_id` (`goods_id`),
  KEY `status` (`status`),
  KEY `addtime` (`addtime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='发卡订单表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_faka_orders`
--

LOCK TABLES `qingka_faka_orders` WRITE;
/*!40000 ALTER TABLE `qingka_faka_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_faka_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_get_config`
--

DROP TABLE IF EXISTS `qingka_get_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_get_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform_name` varchar(100) NOT NULL COMMENT '平台名称',
  `platform_url` varchar(255) NOT NULL COMMENT '平台URL地址',
  `platform_token` varchar(255) DEFAULT NULL COMMENT '平台Token',
  `platform_uid` varchar(100) DEFAULT NULL COMMENT '平台UID',
  `platform_key` varchar(255) DEFAULT NULL COMMENT '平台Key',
  `create_time` datetime NOT NULL COMMENT '创建时间',
  `update_time` datetime NOT NULL COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `platform_name` (`platform_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Get API 平台配置表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_get_config`
--

LOCK TABLES `qingka_get_config` WRITE;
/*!40000 ALTER TABLE `qingka_get_config` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_get_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_class`
--

DROP TABLE IF EXISTS `qingka_wangke_class`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_class` (
  `cid` int(11) NOT NULL AUTO_INCREMENT,
  `sort` int(11) NOT NULL DEFAULT '10',
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '网课平台名字',
  `getnoun` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '查询参数',
  `noun` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '对接参数',
  `price` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '定价',
  `queryplat` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '查询平台',
  `docking` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '对接平台',
  `config` text COLLATE utf8_unicode_ci COMMENT '高级选项配置JSON',
  `remarks` text COLLATE utf8_unicode_ci COMMENT '高级备注选项JSON',
  `yunsuan` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '*' COMMENT '代理费率运算',
  `content` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '说明',
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '添加时间',
  `status` int(11) NOT NULL DEFAULT '1' COMMENT '状态0为下架。1为上架',
  `fenlei` varchar(11) COLLATE utf8_unicode_ci NOT NULL COMMENT '分类',
  `uptime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`cid`),
  KEY `name` (`name`),
  KEY `fenlei` (`fenlei`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_class`
--

LOCK TABLES `qingka_wangke_class` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_class` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_class` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_class_config`
--

DROP TABLE IF EXISTS `qingka_wangke_class_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_class_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `hyid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '监听的货源ID，逗号分隔，如9013,9023,9024',
  `huoyuan_price_rate` text COLLATE utf8mb4_unicode_ci COMMENT '各货源价格倍数json，如{"9013":7,"9023":6.5,"9024":5.9}',
  `huoyuan_category_price` text COLLATE utf8mb4_unicode_ci COMMENT '每货源下各分类单独价格倍数json，如{"9013":{"3":7,"4":5.5}}',
  `skip_rule` text COLLATE utf8mb4_unicode_ci COMMENT '跳过规则json（每货源可独立配置cid、区间、分类）',
  `replace_rule` text COLLATE utf8mb4_unicode_ci COMMENT '每货源名称前缀替换规则JSON（如{"9013":[{"from":"[上游]","to":"[前台]"}]}）',
  `klsjkg` tinyint(1) DEFAULT '0' COMMENT '克隆上架自动启用 1=开 0=关',
  `qzkg` tinyint(1) DEFAULT '1' COMMENT '前缀规则启用开关',
  `tgkg` tinyint(1) DEFAULT '1' COMMENT '跳过规则启用开关',
  `tbms` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'full' COMMENT '同步模式 full/incremental',
  `ltxgjg` int(11) DEFAULT '300' COMMENT '同步轮询间隔（秒）',
  `tskg` tinyint(1) DEFAULT '1' COMMENT '推送变更开关 1=开，0=关',
  `sdurl` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Showdoc推送地址',
  `zmsjkg` tinyint(1) DEFAULT '0' COMMENT '6个月未上架自动删除开关',
  `tbjgkg` tinyint(1) DEFAULT '1' COMMENT '同步价格开关，1=开，0=关',
  `tbsmkg` tinyint(1) DEFAULT '1' COMMENT '同步说明开关',
  `tbsjmc` tinyint(1) DEFAULT '0' COMMENT '同步商品名称开关',
  `tbztkg` tinyint(1) DEFAULT '1' COMMENT '同步状态（上下架）开关',
  `qzdqjg` tinyint(1) DEFAULT '0' COMMENT '强制价格对齐，0只涨不降，1强制对齐',
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '备注',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='商品同步参数及控制配置表（拼音缩写变量版）';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_class_config`
--

LOCK TABLES `qingka_wangke_class_config` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_class_config` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_class_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_class_log`
--

DROP TABLE IF EXISTS `qingka_wangke_class_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_class_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键，自增ID，日志流水号',
  `product_id` int(11) DEFAULT '0' COMMENT '商品ID（本地商品表cid）',
  `huoyuan_id` int(11) DEFAULT '0' COMMENT '货源ID',
  `huoyuan_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '货源名称',
  `platform_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '本地商品名',
  `fenlei_id` int(11) DEFAULT '0' COMMENT '本地分类ID',
  `fenlei_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '本地分类名',
  `action` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '操作类型（如:更新价格/上架/下架/删除/克隆上架等）',
  `data_before` text COLLATE utf8mb4_unicode_ci COMMENT '变更前数据，JSON字符串',
  `data_after` text COLLATE utf8mb4_unicode_ci COMMENT '变更后数据，JSON字符串',
  `operator` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT '' COMMENT '操作人（自动识别，或auto）',
  `op_time` datetime DEFAULT NULL COMMENT '操作时间',
  `remark` text COLLATE utf8mb4_unicode_ci COMMENT '备注，记录所有操作与来源',
  `push_status` tinyint(1) DEFAULT '0' COMMENT '推送结果 1=成功 0=失败',
  PRIMARY KEY (`id`),
  KEY `idx_op_time` (`op_time`),
  KEY `idx_action` (`action`),
  KEY `idx_product` (`product_id`),
  KEY `idx_huoyuan` (`huoyuan_id`),
  KEY `idx_operator` (`operator`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='商品同步变更日志表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_class_log`
--

LOCK TABLES `qingka_wangke_class_log` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_class_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_class_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_config`
--

DROP TABLE IF EXISTS `qingka_wangke_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_config` (
  `v` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `k` text COLLATE utf8_unicode_ci NOT NULL,
  UNIQUE KEY `v` (`v`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_config`
--

LOCK TABLES `qingka_wangke_config` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_config` DISABLE KEYS */;
INSERT INTO `qingka_wangke_config` VALUES ('achievement_enabled_1','1'),('achievement_enabled_2','1'),('achievement_enabled_3','1'),('achievement_enabled_4','1'),('achievement_enabled_5','1'),('achievement_threshold_1','1'),('achievement_threshold_2','10'),('achievement_threshold_3','10'),('achievement_threshold_4','30'),('achievement_threshold_5','1000'),('agent_min_recharge','0'),('ai_chat_enabled','1'),('ai_chat_mode','group'),('ai_max_messages_per_session','100'),('ai_message_retention_days','30'),('akcookie',''),('api_ck',''),('api_ip_whitelist_enabled','0'),('api_ip_whitelist_mode','strict'),('api_proportion',''),('api_tongb',''),('api_xd',''),('auto_ban_enabled','0'),('auto_delete_enabled','1'),('auto_end_hour','13'),('auto_execute_interval','180'),('auto_start_hour','0'),('auto_unban_enabled','0'),('balance_threshold','1'),('ban_hours','24'),('delete_hours','72'),('description','源点'),('dklcookie',''),('epay_api',''),('epay_key',''),('epay_pid',''),('flkg','1'),('fllx','2'),('header_bg','color_2'),('is_alipay','1'),('is_qqpay','0'),('is_wxpay','0'),('keywords','源点'),('khcz_min_amount','20'),('khcz_min_money','450'),('login_bg_images',''),('logo','/favicon.ico'),('logo_bg','color_6'),('nanatoken',''),('notice','演示站'),('offline_days_limit','10'),('recharge_activity_days','0,1,2,3,4,5,6'),('recharge_activity_min_money','10'),('recharge_activity_rate','1.4,1'),('recharge_activity_switch','0'),('recharge_normal_rules','{\"30\":0.2,\"50\":0.4,\"100\":0.45}'),('register_days_limit','7'),('scroll_notice','欢迎使用本模板'),('settings','1'),('sidebar_bg','color_2'),('sitename','源点模板'),('sjqykg','1'),('smtp_from',''),('smtp_from_name','源点'),('smtp_host','smtp.qq.com'),('smtp_pass',''),('smtp_port','465'),('smtp_secure','ssl'),('smtp_user',''),('sykg','0'),('user_htkh','1'),('user_ktmoney','1'),('user_yqzc','1'),('zdpay','1');
/*!40000 ALTER TABLE `qingka_wangke_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_czk`
--

DROP TABLE IF EXISTS `qingka_wangke_czk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_czk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `card` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `money` decimal(10,2) NOT NULL,
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `endtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `usetime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `uid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_czk`
--

LOCK TABLES `qingka_wangke_czk` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_czk` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_czk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_dengji`
--

DROP TABLE IF EXISTS `qingka_wangke_dengji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_dengji` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sort` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `rate` decimal(10,2) NOT NULL,
  `money` decimal(10,2) NOT NULL,
  `addkf` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `gjkf` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `time` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_dengji`
--

LOCK TABLES `qingka_wangke_dengji` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_dengji` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_dengji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_download_resource`
--

DROP TABLE IF EXISTS `qingka_wangke_download_resource`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_download_resource` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '资源ID',
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '资源名称',
  `description` text COLLATE utf8_unicode_ci COMMENT '资源简介',
  `file_url` varchar(500) COLLATE utf8_unicode_ci NOT NULL COMMENT '下载链接',
  `required_points` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '下载所需积分',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '资源状态：1启用 0禁用',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='下载资源配置表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_download_resource`
--

LOCK TABLES `qingka_wangke_download_resource` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_download_resource` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_download_resource` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_email_log`
--

DROP TABLE IF EXISTS `qingka_wangke_email_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_email_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '日志ID',
  `uid` int(11) NOT NULL COMMENT '用户ID',
  `email` varchar(255) NOT NULL COMMENT '收件人邮箱',
  `subject` varchar(500) NOT NULL COMMENT '邮件主题',
  `type` varchar(50) NOT NULL DEFAULT 'notification' COMMENT '邮件类型',
  `status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '发送状态：1成功 0失败',
  `error_msg` text COMMENT '错误信息',
  `addtime` datetime NOT NULL COMMENT '发送时间',
  PRIMARY KEY (`id`),
  KEY `uid` (`uid`),
  KEY `email` (`email`(191)),
  KEY `status` (`status`),
  KEY `addtime` (`addtime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='邮件发送日志表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_email_log`
--

LOCK TABLES `qingka_wangke_email_log` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_email_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_email_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_fenlei`
--

DROP TABLE IF EXISTS `qingka_wangke_fenlei`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_fenlei` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sort` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `name` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pinned` tinyint(1) NOT NULL DEFAULT '0' COMMENT '是否置顶：0-不置顶，1-置顶',
  `advanced_mode` tinyint(1) NOT NULL DEFAULT '0' COMMENT '高级选项模式：0-关闭，1-龙龙，2-PUP',
  `time` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_fenlei`
--

LOCK TABLES `qingka_wangke_fenlei` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_fenlei` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_fenlei` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_gongdan`
--

DROP TABLE IF EXISTS `qingka_wangke_gongdan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_gongdan` (
  `gid` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL,
  `region` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '工单类型',
  `title` text COLLATE utf8_unicode_ci NOT NULL COMMENT '工单标题',
  `content` text COLLATE utf8_unicode_ci NOT NULL COMMENT '工单内容',
  `answer` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '工单回复',
  `state` varchar(11) COLLATE utf8_unicode_ci NOT NULL COMMENT '工单状态',
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '添加时间',
  PRIMARY KEY (`gid`),
  KEY `region` (`region`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_gongdan`
--

LOCK TABLES `qingka_wangke_gongdan` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_gongdan` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_gongdan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_gonggao`
--

DROP TABLE IF EXISTS `qingka_wangke_gonggao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_gonggao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `time` varchar(255) NOT NULL,
  `uid` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '状态',
  `zhiding` int(11) NOT NULL,
  `notice_type` varchar(20) DEFAULT 'all' COMMENT '公告类型：all=全站公告，agent=直属代理公告',
  PRIMARY KEY (`id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_gonggao`
--

LOCK TABLES `qingka_wangke_gonggao` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_gonggao` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_gonggao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_huodong`
--

DROP TABLE IF EXISTS `qingka_wangke_huodong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_huodong` (
  `hid` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '活动名字',
  `yaoqiu` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '要求',
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '1为邀人活动 2为订单活动',
  `num` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '要求数量',
  `money` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '奖励',
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '活动开始时间',
  `endtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '活动结束时间',
  `status_ok` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '1' COMMENT '1为正常 2为结束',
  `status` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '1' COMMENT '1为进行中 2为待领取 3为已完成',
  PRIMARY KEY (`hid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_huodong`
--

LOCK TABLES `qingka_wangke_huodong` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_huodong` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_huodong` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_huoyuan`
--

DROP TABLE IF EXISTS `qingka_wangke_huoyuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_huoyuan` (
  `hid` int(11) NOT NULL AUTO_INCREMENT,
  `pt` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '不带http 顶级',
  `user` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `pass` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `cookie` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `money` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `endtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`hid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_huoyuan`
--

LOCK TABLES `qingka_wangke_huoyuan` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_huoyuan` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_huoyuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_km`
--

DROP TABLE IF EXISTS `qingka_wangke_km`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_km` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '卡密id',
  `content` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '卡密内容',
  `money` int(11) NOT NULL COMMENT '卡密金额',
  `status` int(11) DEFAULT NULL COMMENT '卡密状态',
  `uid` int(11) DEFAULT NULL COMMENT '使用者id',
  `addtime` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT '添加时间',
  `usedtime` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT '使用时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_km`
--

LOCK TABLES `qingka_wangke_km` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_km` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_km` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_log`
--

DROP TABLE IF EXISTS `qingka_wangke_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `text` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `money` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `smoney` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `addtime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '添加时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_log`
--

LOCK TABLES `qingka_wangke_log` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_menu`
--

DROP TABLE IF EXISTS `qingka_wangke_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '菜单ID',
  `parent_id` int(11) NOT NULL DEFAULT '0' COMMENT '父级菜单ID，0表示一级菜单',
  `menu_name` varchar(100) NOT NULL COMMENT '菜单名称',
  `icon_name` varchar(50) DEFAULT NULL COMMENT 'MDI图标名称（如：view-dashboard）',
  `icon_color` varchar(20) DEFAULT '#666666' COMMENT '图标颜色（如：#4CAF50）',
  `link_url` varchar(255) DEFAULT NULL COMMENT '链接地址（如：home、../chat等）',
  `menu_type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '菜单类型：1链接菜单 2展开菜单',
  `sort_order` int(11) NOT NULL DEFAULT '0' COMMENT '排序序号',
  `is_show` tinyint(1) NOT NULL DEFAULT '1' COMMENT '是否显示：1显示 0隐藏',
  `permission_type` tinyint(1) NOT NULL DEFAULT '0' COMMENT '权限类型：0所有用户 1仅站长(uid=1) 2仅站长(uuid=1)',
  `level` tinyint(1) NOT NULL DEFAULT '1' COMMENT '菜单层级：1一级 2二级 3三级',
  `addtime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '添加时间',
  `updatetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `sort_order` (`sort_order`),
  KEY `is_show` (`is_show`),
  KEY `level` (`level`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COMMENT='菜单管理表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_menu`
--

LOCK TABLES `qingka_wangke_menu` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_menu` DISABLE KEYS */;
INSERT INTO `qingka_wangke_menu` VALUES (1,0,'系统主页','view-dashboard','#4caf50','home',1,10,1,0,1,'2025-11-02 23:33:21','2025-12-14 13:10:36'),(2,0,'站点管理','settings','#2196f3',NULL,2,1,1,1,1,'2025-11-02 23:33:21','2025-12-14 13:10:45'),(4,0,'学习中心','book-open-page-variant','#FF9800',NULL,2,40,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(6,0,'代理系统','account-multiple','#FFEB3B',NULL,2,60,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(7,0,'推送管理','bell','#FF5722',NULL,2,70,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(8,0,'个人中心','account-box','#795548',NULL,2,80,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(9,0,'充值中心','cash','#4CAF50',NULL,2,90,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(10,0,'对接帮助','link-variant','#FFC107',NULL,2,100,1,0,1,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(11,2,'基础配置',NULL,'#666666',NULL,2,1,1,1,2,'2025-11-02 23:33:21','2025-12-15 04:41:25'),(12,2,'商品与货源',NULL,NULL,NULL,2,2,1,1,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(13,2,'交易与数据',NULL,NULL,NULL,2,3,1,1,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(14,2,'系统更新',NULL,'#4caf50','../zmud/login',1,4,0,1,2,'2025-11-02 23:33:21','2025-11-29 23:39:26'),(15,11,'站长帮助',NULL,NULL,'zzbz',1,1,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(16,11,'菜单管理',NULL,NULL,'menu',1,2,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(18,11,'网站设置',NULL,NULL,'webest',1,4,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(20,11,'用户等级',NULL,NULL,'dengji',1,6,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(21,12,'分类设置',NULL,NULL,'fenlei',1,1,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(22,12,'货源设置',NULL,NULL,'huoyuan',1,2,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(24,12,'商品设置',NULL,NULL,'class',1,4,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(26,12,'货源监控',NULL,NULL,'jkjg',1,6,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(27,12,'质押配置',NULL,NULL,'zhiyapeizhi',1,7,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(28,12,'Get 配置',NULL,NULL,'getconfig',1,8,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(29,13,'卡密管理',NULL,NULL,'kmguanli',1,1,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(30,13,'发卡管理',NULL,NULL,'fkgl',1,2,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(31,13,'充值记录',NULL,NULL,'paylist',1,3,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(32,13,'数据统计',NULL,NULL,'data',1,4,1,1,3,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(33,4,'查询提交',NULL,NULL,'addiwk',1,1,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(34,4,'无查提交',NULL,NULL,'addwc',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(35,4,'订单列表',NULL,NULL,'list',1,3,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(36,4,'畅销排行',NULL,NULL,'tuijianpd',1,4,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(42,6,'我的代理',NULL,NULL,'userlist',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(43,6,'公告设置',NULL,NULL,'gonggao',1,3,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(44,6,'发卡商城',NULL,NULL,'iwkfk',1,4,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(45,7,'群发邮箱',NULL,NULL,'email_mass',1,1,1,1,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(46,7,'推送设置',NULL,NULL,'tuisong',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(48,8,'我的信息',NULL,NULL,'userinfo',1,1,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(49,8,'对接KEY',NULL,NULL,'apiinfo',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(50,8,'质押优惠',NULL,NULL,'zhiya',1,3,1,2,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(51,8,'工单反馈',NULL,NULL,'gongdan',1,4,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(52,8,'价格说明',NULL,NULL,'price',1,5,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(53,8,'操作日志',NULL,NULL,'log',1,6,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(54,9,'直属充值',NULL,NULL,'pay',1,1,1,2,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(55,9,'卡密充值',NULL,NULL,'paykm',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(57,10,'对接文档',NULL,NULL,'docking',1,2,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(60,10,'最新上架',NULL,NULL,'zxsj',1,5,1,0,2,'2025-11-02 23:33:21','2025-11-02 23:33:21'),(67,8,'上级信息',NULL,'#666666','charge',1,0,1,0,2,'2025-11-03 02:27:56','2025-11-03 02:27:56'),(70,10,'插件下载',NULL,'#666666','download.php',1,6,1,0,2,'2025-11-30 12:20:25','2025-11-30 12:20:38'),(71,11,'插件上传',NULL,'#666666','downadmin',1,5,1,0,3,'2025-12-15 04:41:53','2025-12-15 04:41:53');
/*!40000 ALTER TABLE `qingka_wangke_menu` ENABLE KEYS */;
UNLOCK TABLES;

UPDATE `qingka_wangke_menu` SET `is_show`=0 WHERE `link_url`='../zmud/login' OR `id`=14;

--
-- Table structure for table `qingka_wangke_mijia`
--

DROP TABLE IF EXISTS `qingka_wangke_mijia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_mijia` (
  `mid` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL,
  `cid` int(11) NOT NULL,
  `mode` int(11) NOT NULL COMMENT '0.价格的基础上扣除 1.倍数的基础上扣除 2.直接定价',
  `price` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `addtime` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`mid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_mijia`
--

LOCK TABLES `qingka_wangke_mijia` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_mijia` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_mijia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_order`
--

DROP TABLE IF EXISTS `qingka_wangke_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_order` (
  `oid` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL,
  `cid` int(11) NOT NULL COMMENT '平台ID',
  `hid` int(11) NOT NULL COMMENT '接口ID',
  `yid` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '对接站ID',
  `ptname` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '平台名字',
  `school` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '学校',
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '姓名',
  `user` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '账号',
  `pass` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '密码',
  `phone` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '手机号',
  `kcid` text COLLATE utf8_unicode_ci NOT NULL COMMENT '课程ID',
  `kcname` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '课程名字',
  `courseStartTime` text COLLATE utf8_unicode_ci,
  `courseEndTime` text COLLATE utf8_unicode_ci,
  `examStartTime` text COLLATE utf8_unicode_ci,
  `examEndTime` text COLLATE utf8_unicode_ci,
  `chapterCount` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '总章数',
  `unfinishedChapterCount` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '剩余章数',
  `cookie` text COLLATE utf8_unicode_ci NOT NULL COMMENT 'cookie',
  `fees` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '扣费',
  `noun` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '对接标识',
  `miaoshua` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0' COMMENT '0不秒 1秒',
  `config` text COLLATE utf8_unicode_ci COMMENT '高级选项JSON',
  `city` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '' COMMENT '代理城市',
  `advanced_remarks` text COLLATE utf8_unicode_ci COMMENT '高级备注选项',
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '添加时间',
  `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '下单ip',
  `dockstatus` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0' COMMENT '对接状态 0待 1成 2失 3重复 4取消',
  `loginstatus` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '待处理',
  `process` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `bsnum` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0' COMMENT '补刷次数',
  `remarks` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '备注',
  `score` varchar(11) COLLATE utf8_unicode_ci NOT NULL COMMENT '分数',
  `shichang` varchar(11) COLLATE utf8_unicode_ci NOT NULL COMMENT '时长',
  `updatetime` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `yid_updated` tinyint(1) NOT NULL DEFAULT '0' COMMENT '已更新yid标记',
  PRIMARY KEY (`oid`),
  KEY `uid` (`uid`),
  KEY `cid` (`cid`),
  KEY `yid` (`yid`),
  KEY `hid` (`hid`),
  KEY `ptname` (`ptname`),
  KEY `school` (`school`),
  KEY `name` (`name`),
  KEY `user` (`user`),
  KEY `pass` (`pass`),
  KEY `phone` (`phone`),
  KEY `kcname` (`kcname`),
  KEY `courseStartTime` (`courseStartTime`(255)),
  KEY `courseEndTime` (`courseEndTime`(255)),
  KEY `examStartTime` (`examStartTime`(255)),
  KEY `examEndTime` (`examEndTime`(255))
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_order`
--

LOCK TABLES `qingka_wangke_order` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_order` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_pay`
--

DROP TABLE IF EXISTS `qingka_wangke_pay`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_pay` (
  `oid` int(11) NOT NULL AUTO_INCREMENT,
  `out_trade_no` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `trade_no` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `uid` int(11) NOT NULL,
  `num` int(11) NOT NULL DEFAULT '1',
  `addtime` datetime DEFAULT NULL,
  `endtime` datetime DEFAULT NULL,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `money` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `currency_type` varchar(10) COLLATE utf8_unicode_ci DEFAULT 'points' COMMENT '货币类型：points=积分，coin=金币',
  `ip` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `domain` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`oid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_pay`
--

LOCK TABLES `qingka_wangke_pay` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_pay` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_pay` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_push_log`
--

DROP TABLE IF EXISTS `qingka_wangke_push_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_push_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `uid` int(11) NOT NULL COMMENT '用户ID',
  `type` varchar(50) NOT NULL COMMENT '推送类型',
  `title` varchar(255) NOT NULL COMMENT '推送标题',
  `content` text NOT NULL COMMENT '推送内容',
  `status` enum('success','failed') NOT NULL DEFAULT 'failed' COMMENT '推送状态',
  `response` text COMMENT '推送响应内容',
  `retry_count` int(11) NOT NULL DEFAULT '0' COMMENT '重试次数',
  `addtime` datetime NOT NULL COMMENT '添加时间',
  PRIMARY KEY (`id`),
  KEY `idx_uid` (`uid`),
  KEY `idx_type` (`type`),
  KEY `idx_status` (`status`),
  KEY `idx_addtime` (`addtime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='推送日志表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_push_log`
--

LOCK TABLES `qingka_wangke_push_log` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_push_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_push_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_user`
--

DROP TABLE IF EXISTS `qingka_wangke_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_user` (
  `uid` int(11) NOT NULL AUTO_INCREMENT,
  `uuid` int(11) NOT NULL,
  `user` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `pass` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `qq_openid` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'QQuid',
  `nickname` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'QQ昵称',
  `faceimg` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'QQ头像',
  `money` decimal(10,2) NOT NULL DEFAULT '0.00',
  `coin` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '金币余额',
  `zcz` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
  `addprice` decimal(10,2) NOT NULL DEFAULT '1.00' COMMENT '加价',
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
  `yqm` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '邀请码',
  `yqprice` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '邀请单价',
  `notice` text COLLATE utf8_unicode_ci NOT NULL,
  `tuisongtoken` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `addtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT '添加时间',
  `endtime` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `grade` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `active` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '1',
  `khqx` int(11) NOT NULL,
  `user_settings` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`uid`),
  KEY `user` (`user`),
  KEY `uuid` (`uuid`),
  KEY `pass` (`pass`),
  KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_user`
--

LOCK TABLES `qingka_wangke_user` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_zhiya_config`
--

DROP TABLE IF EXISTS `qingka_wangke_zhiya_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_zhiya_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL COMMENT '分类ID',
  `amount` decimal(10,2) NOT NULL COMMENT '质押金额',
  `discount_rate` decimal(10,2) NOT NULL COMMENT '折扣率',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态：1生效 0禁用',
  `addtime` datetime NOT NULL COMMENT '添加时间',
  `days` int(11) NOT NULL DEFAULT '30' COMMENT '质押天数',
  `cancel_fee` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '提前取消扣费比例(0-1)',
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='质押配置表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_zhiya_config`
--

LOCK TABLES `qingka_wangke_zhiya_config` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_zhiya_config` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_zhiya_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qingka_wangke_zhiya_records`
--

DROP TABLE IF EXISTS `qingka_wangke_zhiya_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qingka_wangke_zhiya_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL COMMENT '用户ID',
  `config_id` int(11) NOT NULL COMMENT '质押配置ID',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态：1生效 0已退还',
  `money` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `addtime` datetime NOT NULL COMMENT '质押时间',
  `endtime` datetime DEFAULT NULL COMMENT '退还时间',
  PRIMARY KEY (`id`),
  KEY `idx_uid` (`uid`),
  KEY `idx_config` (`config_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='质押记录表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qingka_wangke_zhiya_records`
--

LOCK TABLES `qingka_wangke_zhiya_records` WRITE;
/*!40000 ALTER TABLE `qingka_wangke_zhiya_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `qingka_wangke_zhiya_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database '2222'
--

--
-- Dumping routines for database '2222'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- =====================================================================
--  接单商城模块（shopapi.php / shop/lib/* 依赖）
--  由 install/index.php 按分号切分逐条执行，故此处不写 DELIMITER 与存储过程
-- =====================================================================

DROP TABLE IF EXISTS `wanzi_payment_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wanzi_payment_configs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL COMMENT '店主UID',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '商城状态：1营业 0关停',
  `shop_name` varchar(100) NOT NULL DEFAULT '我的商城' COMMENT '商城名称',
  `announcement` text COMMENT '商城公告',
  `pay_pid` varchar(100) NOT NULL DEFAULT '' COMMENT '码支付PID',
  `pay_key` varchar(200) NOT NULL DEFAULT '' COMMENT '码支付密钥',
  `pay_url` varchar(255) NOT NULL DEFAULT '' COMMENT '码支付网关地址',
  `register_status` varchar(8) NOT NULL DEFAULT '0' COMMENT '注册开关（接口 shopregister）',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_uid` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='接单商城配置表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `wanzi_products`
--

DROP TABLE IF EXISTS `wanzi_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wanzi_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) NOT NULL COMMENT '店主UID',
  `cid` int(11) NOT NULL COMMENT '关联主站课程ID qingka_wangke_class.cid',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '商品名称',
  `description` text COMMENT '商品描述（查课格式）',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '售价',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1上架 0下架',
  `sort` int(11) NOT NULL DEFAULT '0' COMMENT '排序，越大越靠前',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_uid` (`uid`),
  KEY `idx_cid` (`cid`),
  KEY `idx_status` (`status`),
  KEY `idx_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='接单商城商品表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `wanzi_payment_orders`
--

DROP TABLE IF EXISTS `wanzi_payment_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wanzi_payment_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_no` varchar(50) NOT NULL COMMENT '展示用订单号',
  `gid` varchar(64) NOT NULL COMMENT '支付网关流水号（uniqid）',
  `yqm` varchar(100) NOT NULL DEFAULT '' COMMENT '邀请码',
  `uid` int(11) NOT NULL COMMENT '店主UID（收款方/扣费方）',
  `ptid` int(11) NOT NULL DEFAULT '0' COMMENT '课程ID',
  `school` varchar(255) NOT NULL DEFAULT '' COMMENT '学校',
  `user_account` varchar(255) NOT NULL DEFAULT '' COMMENT '购买账号',
  `user_password` varchar(255) NOT NULL DEFAULT '' COMMENT '购买密码',
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '支付金额',
  `payment_method` varchar(20) NOT NULL DEFAULT '' COMMENT 'alipay / wxpay',
  `courses` text COMMENT '勾选课程 JSON',
  `status` varchar(20) NOT NULL DEFAULT 'pending' COMMENT 'pending/processing/completed',
  `trade_no` varchar(64) NOT NULL DEFAULT '' COMMENT '支付平台流水号',
  `payment_info` text COMMENT '支付信息 JSON（total_cost）',
  `error_msg` varchar(255) NOT NULL DEFAULT '' COMMENT '失败原因',
  `create_time` datetime DEFAULT NULL,
  `payment_time` datetime DEFAULT NULL,
  `complete_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gid` (`gid`),
  KEY `idx_order_no` (`order_no`),
  KEY `idx_uid` (`uid`),
  KEY `idx_status` (`status`),
  KEY `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='接单商城支付订单表';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- 接单商城后台菜单（901~905）
--

DELETE FROM `qingka_wangke_menu` WHERE `id` IN (901,902,903,904,905,906);
INSERT INTO `qingka_wangke_menu` (`id`, `parent_id`, `menu_name`, `icon_name`, `icon_color`, `link_url`, `menu_type`, `sort_order`, `is_show`, `permission_type`, `level`, `addtime`, `updatetime`) VALUES
(901, 0,   '接单商城', 'store',          '#2563eb', NULL,         2, 65, 1, 0, 1, '2025-12-15 05:30:47', '2025-12-15 05:30:47'),
(902, 901, '基础配置', 'cog-outline',    '#2563eb', 'shopConfig', 1, 66, 1, 0, 2, '2025-12-15 05:30:47', '2025-12-15 05:30:47'),
(903, 901, '网课配置', 'book-plus',      '#10b981', 'shopClass',  1, 67, 1, 0, 2, '2025-12-15 05:30:47', '2025-12-15 05:30:47'),
(904, 901, '订单列表', 'clipboard-text', '#f59e0b', 'shopOrder',  1, 68, 1, 0, 2, '2025-12-15 05:30:47', '2025-12-15 05:30:47'),
(905, 901, '文档',     'api',            '#6366f1', 'shopDoc',    1, 69, 1, 0, 2, '2025-12-15 05:30:47', '2025-12-15 05:30:47'),

-- Dump completed on 2025-12-15  5:30:47
