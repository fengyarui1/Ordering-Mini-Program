/*
 Navicat Premium Data Transfer

 Source Server         : mall
 Source Server Type    : MySQL
 Source Server Version : 80044
 Source Host           : localhost:3306
 Source Schema         : ordering_system

 Target Server Type    : MySQL
 Target Server Version : 80044
 File Encoding         : 65001

 Date: 23/03/2026 13:23:30
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for categories
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '分类名称',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '分类图片',
  `sort_order` int NULL DEFAULT 0 COMMENT '排序',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '菜品分类表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of categories
-- ----------------------------
INSERT INTO `categories` VALUES (1, '川味麻辣风', '/static/menu/menutab/cwmlf.png', 1, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `categories` VALUES (2, '家常小炒', '/static/menu/menutab/jcxc.png', 2, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `categories` VALUES (3, '时蔬素菜', '/static/menu/menutab/sssc.png', 3, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `categories` VALUES (4, '汤品 主食', '/static/menu/menutab/tpzs.png', 4, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `categories` VALUES (6, '饮料', '', 0, '2026-03-20 15:41:22', '2026-03-20 15:41:22');

-- ----------------------------
-- Table structure for coupons
-- ----------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '优惠券名称',
  `amount` decimal(10, 2) NOT NULL COMMENT '优惠金额',
  `points_required` int NOT NULL COMMENT '所需积分',
  `min_amount` decimal(10, 2) NOT NULL DEFAULT 0.00 COMMENT '最低消费金额',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态: 1-启用 0-禁用',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '优惠券表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of coupons
-- ----------------------------
INSERT INTO `coupons` VALUES (1, '5元优惠券', 5.00, 100, 0.00, 1, '2026-03-12 20:00:00');
INSERT INTO `coupons` VALUES (2, '10元优惠券', 10.00, 500, 0.00, 1, '2026-03-12 20:00:00');
INSERT INTO `coupons` VALUES (3, '20元优惠券', 20.00, 1000, 0.00, 1, '2026-03-12 20:00:00');

-- ----------------------------
-- Table structure for dishes
-- ----------------------------
DROP TABLE IF EXISTS `dishes`;
CREATE TABLE `dishes`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL COMMENT '分类ID',
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '菜品名称',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL COMMENT '菜品描述',
  `price` decimal(10, 2) NOT NULL DEFAULT 0.00 COMMENT '价格',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '菜品图片',
  `status` tinyint NULL DEFAULT 1 COMMENT '状态: 1-上架 0-下架',
  `sort_order` int NULL DEFAULT 0 COMMENT '排序',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `category_id`(`category_id` ASC) USING BTREE,
  CONSTRAINT `dishes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 18 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '菜品表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of dishes
-- ----------------------------
INSERT INTO `dishes` VALUES (1, 1, '干煸芸豆', '芸豆+麻椒+老干妈+芝麻+辣椒', 16.00, '/static/menu/menulist/gbyd.png', 1, 1, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (2, 1, '麻婆豆腐', '豆腐+大葱+豆瓣酱+麻椒+干辣椒+葱', 12.00, '/static/menu/menulist/mpdf.png', 1, 2, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (3, 1, '鱼香肉丝', '猪肉+土豆丝+胡萝卜+青椒丝+大葱+木耳', 20.00, '/static/menu/menulist/yxrs.png', 1, 3, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (4, 2, '糖醋里脊', '猪肉+醋+糖', 28.00, '/static/menu/menulist/tclj.png', 1, 1, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (5, 2, '京酱肉丝', '猪肉+香菜+豆腐皮+葱+糖+甜面酱', 26.00, '/static/menu/menulist/jjrs.png', 1, 2, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (7, 3, '酸辣土豆丝', '土豆+青椒+辣椒', 11.00, '/static/menu/menulist/sltds.png', 1, 1, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (8, 3, '西红柿炒鸡蛋', '西红柿+高筋面粉+鸡蛋+淀粉', 14.00, '/static/menu/menulist/xhscjd.png', 1, 2, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (9, 3, '红烧茄子', '茄子+鸡蛋+辣椒+盐+青红椒', 19.00, '/static/menu/menulist/hsqz.png', 1, 3, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (10, 4, '米饭', '五常大米+水', 2.50, '/static/menu/menulist/mf.png', 1, 1, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (11, 4, '馒头', '高筋面粉+水', 1.20, '/static/menu/menulist/mt.png', 1, 2, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (12, 4, '酸辣汤', '猪肝+鸡蛋+豆腐+海参+芥菜+木耳+胡椒+醋', 12.00, '/static/menu/menulist/slt.png', 1, 3, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (13, 4, '疙瘩汤', '面粉+鸡蛋+海米', 16.00, '/static/menu/menulist/gdt.png', 1, 4, '2026-03-12 19:43:52', '2026-03-12 19:43:52');
INSERT INTO `dishes` VALUES (17, 2, '红烧肉', '', 30.00, '/static/menu/menulist/hsr.png', 1, 0, '2026-03-15 08:38:07', '2026-03-15 08:41:03');
INSERT INTO `dishes` VALUES (18, 6, '雪碧', '', 3.00, '/static/menu/menulist/xb.png', 1, 0, '2026-03-20 15:42:04', '2026-03-20 15:57:14');

-- ----------------------------
-- Table structure for order_items
-- ----------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL COMMENT '订单ID',
  `dish_id` int NOT NULL COMMENT '菜品ID',
  `dish_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '菜品名称',
  `dish_price` decimal(10, 2) NOT NULL COMMENT '菜品单价',
  `quantity` int NOT NULL DEFAULT 1 COMMENT '数量',
  `subtotal` decimal(10, 2) NOT NULL COMMENT '小计',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `order_id`(`order_id` ASC) USING BTREE,
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 12 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '订单详情表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of order_items
-- ----------------------------
INSERT INTO `order_items` VALUES (1, 1, 15, '青椒肉丝', 50.00, 1, 50.00, '2026-03-12 20:25:31');
INSERT INTO `order_items` VALUES (2, 2, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-12 20:27:58');
INSERT INTO `order_items` VALUES (3, 3, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-14 17:13:13');
INSERT INTO `order_items` VALUES (4, 3, 3, '鱼香肉丝', 20.00, 1, 20.00, '2026-03-14 17:13:13');
INSERT INTO `order_items` VALUES (5, 3, 10, '米饭', 2.50, 1, 2.50, '2026-03-14 17:13:13');
INSERT INTO `order_items` VALUES (6, 4, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-15 10:22:12');
INSERT INTO `order_items` VALUES (7, 5, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-15 11:41:09');
INSERT INTO `order_items` VALUES (8, 6, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-20 15:38:09');
INSERT INTO `order_items` VALUES (9, 6, 17, '红烧肉', 30.00, 1, 30.00, '2026-03-20 15:38:09');
INSERT INTO `order_items` VALUES (10, 7, 1, '干煸芸豆', 16.00, 1, 16.00, '2026-03-20 15:39:57');
INSERT INTO `order_items` VALUES (11, 7, 17, '红烧肉', 30.00, 1, 30.00, '2026-03-20 15:39:57');
INSERT INTO `order_items` VALUES (12, 8, 18, '雪碧', 3.00, 1, 3.00, '2026-03-20 15:52:52');

-- ----------------------------
-- Table structure for orders
-- ----------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_no` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '订单号',
  `total_amount` decimal(10, 2) NOT NULL DEFAULT 0.00 COMMENT '订单总金额',
  `total_quantity` int NOT NULL DEFAULT 0 COMMENT '商品总数量',
  `order_type` tinyint NULL DEFAULT 0 COMMENT '订单类型: 0-堂食 1-外卖',
  `status` tinyint NULL DEFAULT 0 COMMENT '订单状态: 0-待处理 1-制作中 2-已完成 3-已取消',
  `user_id` int NULL DEFAULT NULL COMMENT '用户ID',
  `customer_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '顾客姓名',
  `customer_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '顾客电话',
  `customer_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '顾客地址',
  `remark` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL COMMENT '备注',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `order_no`(`order_no` ASC) USING BTREE,
  INDEX `idx_user_id`(`user_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '订单表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of orders
-- ----------------------------
INSERT INTO `orders` VALUES (1, 'ORD202603121325317791', 50.00, 1, 0, 2, NULL, '', '', '', '', '2026-03-12 20:25:31', '2026-03-12 20:25:57');
INSERT INTO `orders` VALUES (2, 'ORD202603121327587166', 16.00, 1, 0, 1, NULL, '', '', '', '', '2026-03-12 20:27:58', '2026-03-12 20:28:23');
INSERT INTO `orders` VALUES (3, 'ORD202603141013139973', 38.50, 3, 0, 0, NULL, '', '', '', '', '2026-03-14 17:13:13', '2026-03-14 17:13:13');
INSERT INTO `orders` VALUES (4, 'ORD202603150322122489', 16.00, 1, 0, 0, NULL, '', '', '', '', '2026-03-15 10:22:12', '2026-03-15 10:22:12');
INSERT INTO `orders` VALUES (5, 'ORD202603150441097936', 16.00, 1, 0, 2, NULL, '', '', '', '', '2026-03-15 11:41:09', '2026-03-15 11:41:24');
INSERT INTO `orders` VALUES (6, 'ORD202603200838091676', 46.00, 2, 0, 2, NULL, '', '', '', '', '2026-03-20 15:38:09', '2026-03-20 15:38:41');
INSERT INTO `orders` VALUES (7, 'ORD202603200839572117', 41.00, 2, 0, 0, NULL, '', '', '', '', '2026-03-20 15:39:57', '2026-03-20 15:39:57');
INSERT INTO `orders` VALUES (8, 'ORD202603200852522956', 0.00, 1, 0, 0, NULL, '', '', '', '不放辣', '2026-03-20 15:52:52', '2026-03-20 15:52:52');

-- ----------------------------
-- Table structure for user_coupons
-- ----------------------------
DROP TABLE IF EXISTS `user_coupons`;
CREATE TABLE `user_coupons`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT '用户ID',
  `coupon_id` int NOT NULL COMMENT '优惠券ID',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '状态: 0-未使用 1-已使用 2-已过期',
  `order_id` int NULL DEFAULT NULL COMMENT '使用的订单ID',
  `expired_at` datetime NULL DEFAULT NULL COMMENT '过期时间',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  INDEX `coupon_id`(`coupon_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '用户优惠券表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of user_coupons
-- ----------------------------
INSERT INTO `user_coupons` VALUES (1, 1, 1, 0, NULL, '2026-04-13 09:36:40', '2026-03-14 16:36:40');
INSERT INTO `user_coupons` VALUES (2, 1, 1, 1, 8, '2026-04-14 04:41:44', '2026-03-15 11:41:44');
INSERT INTO `user_coupons` VALUES (3, 1, 1, 1, 7, '2026-04-19 08:39:06', '2026-03-20 15:39:06');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '用户名',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '手机号(登录用)',
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '密码哈希',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT '' COMMENT '住址',
  `points` int NOT NULL DEFAULT 0 COMMENT '积分',
  `last_signin_date` date NULL DEFAULT NULL COMMENT '上次签到日期',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态: 1-启用 0-禁用',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uniq_phone`(`phone` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '用户表' ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, '测试用户', '18888888888', 'e10adc3949ba59abbe56e057f20f883e', '', 992, '2026-03-20', 1, '2026-03-12 20:00:00', '2026-03-20 15:40:22');
INSERT INTO `users` VALUES (3, 'user', '12345678900', 'e10adc3949ba59abbe56e057f20f883e', '', 0, NULL, 1, '2026-03-20 15:36:51', '2026-03-20 15:36:51');

SET FOREIGN_KEY_CHECKS = 1;
