# 点单小程序项目文档

<img width="1097" height="577" alt="image" src="https://github.com/user-attachments/assets/5daacc5d-c7b9-412b-beec-28f9db5011a1" />

<img width="1165" height="592" alt="image" src="https://github.com/user-attachments/assets/ba0cae2d-d10a-49ad-9f1b-9cc3d8f548de" />

<img width="1118" height="587" alt="image" src="https://github.com/user-attachments/assets/a345f0dc-65d1-4be2-879d-7e057eeafb34" />

<img width="1117" height="525" alt="image" src="https://github.com/user-attachments/assets/a5954732-bacc-429b-9aee-b0003eed7141" />

<img width="1175" height="430" alt="image" src="https://github.com/user-attachments/assets/1a9e39e9-4286-429c-a8e2-d59e7853bb4b" />

<img width="1113" height="573" alt="image" src="https://github.com/user-attachments/assets/50fc2a07-8db2-473c-a820-aa95b513897c" />

## 项目概述

本项目是一个基于 uni-app 框架开发的点单小程序，结合 PHP 后端和 MySQL 数据库，实现了完整的点餐、订单管理、用户管理、积分系统和优惠券系统。

## 目录结构

### 前端项目结构

```
OrderingProgram/
├── common/              # 公共模块
│   └── menu.js          # 菜单数据管理
├── pages/               # 页面
│   ├── auth/            # 认证相关
│   │   ├── login.vue    # 登录页面
│   │   └── register.vue # 注册页面
│   ├── coupon/          # 优惠券相关
│   │   └── myCoupon.vue # 我的优惠券页面
│   ├── index/           # 首页
│   │   └── index.vue    # 首页主页面
│   ├── integral/        # 积分相关
│   │   └── integral.vue # 积分商城页面
│   ├── menu/            # 菜单相关
│   │   └── menu.vue     # 菜单页面
│   ├── my/              # 个人中心
│   │   └── my.vue       # 个人中心页面
│   └── order/           # 订单相关
│       └── order.vue    # 订单页面
├── static/              # 静态资源
│   ├── index/           # 首页相关图片
│   ├── menu/            # 菜单相关图片
│   │   ├── menulist/    # 菜品图片
│   │   └── menutab/     # 分类图片
│   ├── my/              # 个人中心相关图片
│   └── tabbar/          # 底部导航栏图片
├── subPack/             # 分包
│   ├── index/           # 首页相关分包
│   │   ├── indexPaysuccess.vue  # 支付成功页面
│   │   └── indexSettlement.vue  # 结算页面
│   └── order/           # 订单相关分包
│       └── orderDetail.vue      # 订单详情页面
├── App.vue              # 应用入口组件
├── main.js              # 应用入口文件
├── manifest.json        # 应用配置文件
├── pages.json           # 页面配置文件
└── uni.scss             # 全局样式文件
```

### 后端项目结构

```
server/
├── admin/              # 后台管理界面
│   └── index.html      # 后台管理首页
├── admin.php           # 后台管理API
├── api.php             # API接口
├── ordering_system.sql # 数据库结构
├── start.bat           # 启动脚本
└── wechat.php          # 微信小程序API
```

## 系统功能

### 前端功能

1. **用户管理**
   - 用户注册
   - 用户登录
   - 个人中心

2. **点餐功能**
   - 菜品浏览
   - 菜品分类
   - 购物车管理
   - 订单提交

3. **订单管理**
   - 订单列表
   - 订单详情

4. **积分系统**
   - 每日签到（5积分/天）
   - 积分商城
   - 积分兑换优惠券

5. **优惠券系统**
   - 优惠券列表
   - 优惠券使用

### 后端功能

1. **菜品管理**
   - 菜品分类管理
   - 菜品信息管理

2. **订单管理**
   - 订单列表
   - 订单详情
   - 订单状态更新

3. **用户管理**
   - 用户列表
   - 用户信息管理
   - 用户积分管理
   - 用户优惠券管理

4. **数据统计**
   - 订单统计
   - 用户统计

## 技术栈

### 前端
- **框架**：uni-app
- **UI库**：uView UI
- **开发语言**：Vue.js
- **构建工具**：HBuilderX

### 后端
- **语言**：PHP
- **数据库**：MySQL
- **Web服务器**：Apache/Nginx

## 数据库设计

### 数据库表结构

1. **用户表 (users)**
   - `id`：用户ID
   - `username`：用户名
   - `password`：密码
   - `phone`：手机号
   - `avatar`：头像
   - `points`：积分
   - `last_signin_date`：最后签到日期
   - `created_at`：创建时间

2. **菜品分类表 (categories)**
   - `id`：分类ID
   - `name`：分类名称
   - `sort`：排序

3. **菜品表 (dishes)**
   - `id`：菜品ID
   - `name`：菜品名称
   - `category_id`：分类ID
   - `price`：价格
   - `description`：描述
   - `image`：图片
   - `status`：状态
   - `sort`：排序

4. **订单表 (orders)**
   - `id`：订单ID
   - `user_id`：用户ID
   - `total_price`：总价
   - `status`：状态
   - `address`：地址
   - `phone`：联系电话
   - `created_at`：创建时间

5. **订单详情表 (order_items)**
   - `id`：详情ID
   - `order_id`：订单ID
   - `dish_id`：菜品ID
   - `quantity`：数量
   - `price`：单价

6. **优惠券表 (coupons)**
   - `id`：优惠券ID
   - `name`：优惠券名称
   - `value`：优惠金额
   - `points_needed`：所需积分
   - `status`：状态

7. **用户优惠券表 (user_coupons)**
   - `id`：记录ID
   - `user_id`：用户ID
   - `coupon_id`：优惠券ID
   - `status`：状态
   - `created_at`：获取时间

## 核心API

### 微信小程序API (wechat.php)

1. **getDishes**：获取菜品列表
2. **createOrder**：创建订单
3. **getOrders**：获取用户订单
4. **getUserInfo**：获取用户信息
5. **signIn**：用户签到
6. **getCoupons**：获取优惠券列表
7. **exchangeCoupon**：兑换优惠券
8. **getUserCoupons**：获取用户优惠券
9. **loginUser**：用户登录
10. **registerUser**：用户注册

### 后台管理API (admin.php)

1. **getCategories**：获取分类列表
2. **addCategory**：添加分类
3. **updateCategory**：更新分类
4. **deleteCategory**：删除分类
5. **getDishes**：获取菜品列表
6. **addDish**：添加菜品
7. **updateDish**：更新菜品
8. **deleteDish**：删除菜品
9. **getOrders**：获取订单列表
10. **getOrderDetail**：获取订单详情
11. **updateOrderStatus**：更新订单状态
12. **getStatistics**：获取统计数据
13. **getUsers**：获取用户列表
14. **addUser**：添加用户
15. **updateUser**：更新用户
16. **deleteUser**：删除用户

## 项目特色

1. **完整的点餐流程**：从浏览菜单到提交订单的全流程
2. **积分系统**：每日签到获得积分，积分可兑换优惠券
3. **优惠券系统**：多种面额优惠券，订单结算时可使用
4. **后台管理**：完整的后台管理功能，包括菜品、订单、用户管理
5. **响应式设计**：适配不同设备屏幕
6. **用户友好界面**：简洁美观的UI设计

## 部署说明

### 前端部署
1. 使用 HBuilderX 打开项目
2. 选择 "发行" -> "小程序-微信" 进行打包
3. 在微信开发者工具中导入生成的代码包
4. 提交审核并发布

### 后端部署
1. 配置 PHP 环境（建议 PHP 7.0+）
2. 配置 MySQL 数据库（用户名：root，密码：123456）
3. 导入 `ordering_system.sql` 到数据库
4. 将 `server` 目录上传到 Web 服务器
5. 配置 Web 服务器指向 `server` 目录
6. 访问 `http://服务器地址/admin/` 进入后台管理界面

## 注意事项

1. 确保数据库连接配置正确
2. 确保图片资源路径正确
3. 确保 API 接口路径配置正确
4. 建议使用 HTTPS 协议部署
5. 定期备份数据库

## 总结

本项目实现了一个功能完整的点单小程序，包括前端点餐功能和后端管理功能。通过积分和优惠券系统，提高了用户粘性和活跃度。项目采用了现代化的技术栈，具有良好的可扩展性和维护性。
