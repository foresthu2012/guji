# 移动端店铺管理插件 (shop_mobile_mgr)

## 概述

移动端店铺管理插件，允许商家在手机（UniApp）上随时随地管理店铺。核心功能包括数据概览、订单处理和商品管理，同时提供后台管理端用于开关插件功能。

| 项目 | 内容 |
|------|------|
| 插件标识 | `shop_mobile_mgr` |
| 插件名称 | 移动端店铺管理 |
| 版本 | 1.0.0 |
| 最低框架版本 | 1.6.0 |
| 类型 | addon |

---

## 目录结构

```
niucloud/addon/shop_mobile_mgr/
├── Addon.php                                    # 插件主类（安装/卸载/升级）
├── info.json                                    # 插件信息清单
├── README.md                                    # 本文档
│
├── app/                                         # 后端 PHP 逻辑层
│   ├── event.php                                # 事件/监听器注册
│   ├── adminapi/
│   │   ├── route/route.php                      # 后台管理路由
│   │   └── controller/
│   │       └── config/Config.php                # 配置控制器
│   ├── api/
│   │   ├── route/route.php                      # 前台/移动端 API 路由
│   │   ├── controller/Dashboard.php             # 数据概览控制器
│   │   ├── controller/Order.php                 # 订单管理控制器
│   │   └── controller/Goods.php                 # 商品管理控制器
│   ├── listener/
│   │   └── WapIndexListener.php                 # WapIndex 事件监听器（首页入口）
│   ├── dict/
│   │   ├── MobileMgrDict.php                    # 字典/权限常量类
│   │   └── menu/admin.php                       # 后台菜单配置
│   ├── model/
│   │   └── Config.php                           # 配置数据模型
│   ├── validate/
│   │   └── ConfigValidate.php                   # 配置验证器
│   ├── service/
│   │   ├── admin/
│   │   │   └── config/ConfigService.php         # 后台配置 Service
│   │   └── api/
│   │       ├── DashboardService.php             # 数据概览 Service
│   │       ├── OrderService.php                 # 订单管理 Service
│   │       └── GoodsService.php                 # 商品管理 Service
│   └── lang/
│       └── zh-cn/dict.php                       # 后端语言包
│
├── admin/                                       # 后台管理前端（Vue3 + Element Plus）
│   ├── api/config.ts                            # 配置 API 封装
│   ├── views/config/index.vue                   # 配置页面
│   └── lang/zh-cn/config.json                   # 前端语言包
│
├── uni-app/                                     # 移动端（UniApp + Vue3）
│   ├── api/index.ts                             # 全部 API 封装
│   ├── pages/
│   │   ├── dashboard/index.vue                  # 数据概览首页
│   │   ├── order/
│   │   │   ├── list.vue                         # 订单列表
│   │   │   └── detail.vue                       # 订单详情
│   │   └── goods/
│   │       └── list.vue                         # 商品列表
│   └── locale/zh-Hans.json                      # 移动端语言包
│
├── package/
│   └── uni-app-pages.php                        # UniApp 页面路由注册
│
├── resource/                                    # 静态资源
│   ├── icon.png                                 # 插件图标
│   └── cover.png                                # 插件封面
│
└── sql/
    ├── install.sql                              # 安装 SQL
    └── uninstall.sql                            # 卸载 SQL
```

---

## 功能模块

### 1. 数据概览 (Dashboard)

商家在手机端第一时间了解店铺运营概况。

**后端 API 路由：**

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | `shop_mobile_mgr/dashboard/stat` | 核心统计数据 |
| GET | `shop_mobile_mgr/dashboard/today` | 今日明细 |
| GET | `shop_mobile_mgr/dashboard/trend` | 近期趋势（默认近7天） |

**stat 接口返回：**

```json
{
  "member_count": 128,
  "today_member": 3,
  "today_order_amount": 2580.00,
  "today_order_count": 15,
  "total_order_count": 1024,
  "total_sale_money": 128000.00
}
```

**trend 接口返回：**

```json
[
  { "date": "06-06", "order_count": 12, "order_amount": 2400.00 },
  { "date": "06-07", "order_count": 18, "order_amount": 3600.00 }
]
```

**移动端页面 (`uni-app/pages/dashboard/index.vue`)：**

- 顶部 4 个统计卡片：今日订单、今日销售额、今日新增会员、会员总数
- 订单概览区域：全部订单、待付款、待发货、已完成数量（点击切换至订单列表）
- 近 7 天销售趋势柱状图

---

### 2. 订单管理 (Order)

商家在手机端查看和处理订单。

**后端 API 路由：**

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | `shop_mobile_mgr/order` | 订单列表（分页、状态/订单号筛选） |
| GET | `shop_mobile_mgr/order/status` | 订单状态列表 |
| GET | `shop_mobile_mgr/order/stat` | 订单统计 |
| GET | `shop_mobile_mgr/order/:order_id` | 订单详情 |
| POST | `shop_mobile_mgr/order/delivery` | 订单发货 |
| POST | `shop_mobile_mgr/order/close` | 关闭订单 |

**请求参数示例：**

```
GET  shop_mobile_mgr/order?page=1&limit=10&order_status=10&search=202406
POST shop_mobile_mgr/order/delivery  { "order_id": 1, "delivery_type": "express", "express_no": "SF123456" }
POST shop_mobile_mgr/order/close     { "order_id": 1, "close_reason": "商家关闭订单" }
```

**订单状态映射：**

| 状态值 | 名称 |
|--------|------|
| `all` | 全部 |
| `0` | 待支付 |
| `10` | 已支付/待发货 |
| `20` | 已发货 |
| `30` | 已完成 |
| `-1` | 已关闭 |

**统计接口返回：**

```json
{
  "total": 1024,
  "wait_pay": 23,
  "wait_delivery": 5,
  "finish": 980,
  "closed": 16
}
```

**移动端页面：**

- **订单列表** (`uni-app/pages/order/list.vue`)：
  - 顶部状态选项卡切换（全部/待付款/待发货/已发货/已完成）
  - 搜索栏（按订单号搜索）
  - 订单卡片列表，上拉加载更多

- **订单详情** (`uni-app/pages/order/detail.vue`)：
  - 订单信息、商品信息、买家信息
  - 待发货状态可「立即发货」或「关闭订单」

---

### 3. 商品管理 (Goods)

商家在手机端查看商品和管理上下架状态。

**后端 API 路由：**

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | `shop_mobile_mgr/goods` | 商品列表（分页、名称/分类/状态筛选） |
| GET | `shop_mobile_mgr/goods/:goods_id` | 商品详情（含 SKU、分类） |
| PUT | `shop_mobile_mgr/goods/state` | 修改商品上下架状态 |

**移动端页面 (`uni-app/pages/goods/list.vue`)：**

- 搜索栏 + 状态筛选（全部/上架/下架）
- 商品卡片列表（图片、名称、价格、销量、库存）
- 上下架状态标签，点击即可切换

---

### 4. 后台配置管理 (Config)

管理员在后台控制插件的启用开关和各功能权限。

**后端 API 路由：**

| 方法 | 路由 | 控制器 | 说明 |
|------|------|--------|------|
| GET | `shop_mobile_mgr/config` | `config\Config@getConfig` | 获取配置 |
| POST | `shop_mobile_mgr/config` | `config\Config@setConfig` | 保存配置 |

配置数据持久化到 `shop_mobile_mgr_config` 表，通过 `Config` Model 操作。

**后台管理页面 (`admin/views/config/index.vue`)：**

| 配置项 | 键名 | 说明 |
|--------|------|------|
| 启用插件 | `is_enable` | 开启后商家可在手机端访问管理功能 |
| 允许订单处理 | `allow_order_process` | 允许在手机上发货、关闭订单 |
| 允许商品编辑 | `allow_goods_edit` | 允许在手机上修改商品上下架状态 |

---

### 5. 事件钩子

**注册文件：** `app/event.php`

| 事件 | 监听器 | 说明 |
|------|--------|------|
| `WapIndex` | `WapIndexListener` | 在手机端首页显示"移动端店铺管理"入口 |

---

## 数据库

### 安装 SQL (`sql/install.sql`)

```sql
CREATE TABLE `{{prefix}}shop_mobile_mgr_config` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `config_key` VARCHAR(100) NOT NULL DEFAULT '' COMMENT '配置键',
  `config_value` TEXT DEFAULT NULL COMMENT '配置值',
  `create_time` INT(11) NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` INT(11) NOT NULL DEFAULT 0 COMMENT '修改时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_config_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='移动端店铺管理插件配置';
```

**默认数据：**

```sql
INSERT INTO `{{prefix}}shop_mobile_mgr_config` VALUES
('is_enable', '1', UNIX_TIMESTAMP()),
('allow_order_process', '1', UNIX_TIMESTAMP()),
('allow_goods_edit', '1', UNIX_TIMESTAMP());
```

### 卸载 SQL (`sql/uninstall.sql`)

```sql
DROP TABLE IF EXISTS `{{prefix}}shop_mobile_mgr_config`;
```

---

## Model 层

**文件：** `app/model/Config.php`

```php
namespace addon\shop_mobile_mgr\app\model;

use core\base\BaseModel;

class Config extends BaseModel
{
    protected $pk = 'id';
    protected $name = 'shop_mobile_mgr_config';
}
```

---

## Validate 验证器

**文件：** `app/validate/ConfigValidate.php`

```php
namespace addon\shop_mobile_mgr\app\validate;

use core\base\BaseValidate;

class ConfigValidate extends BaseValidate
{
    protected $rule = [
        'is_enable'          => 'number|in:0,1',
        'allow_order_process'=> 'number|in:0,1',
        'allow_goods_edit'   => 'number|in:0,1',
    ];

    protected $scene = [
        'set' => ['is_enable', 'allow_order_process', 'allow_goods_edit'],
    ];
}
```

Controller 中使用：

```php
validate(ConfigValidate::class)->scene('set')->check($data);
```

---

## 后台菜单配置

**文件：** `app/dict/menu/admin.php`

- 目录：**移动端店铺管理**（图标 `icon-cellphone`，排序 80）
- 菜单：**插件配置**（图标 `icon-setup`，路由 `shop_mobile_mgr/config`）

---

## 语言包

| 位置 | 文件 | 用途 |
|------|------|------|
| 后端 | `app/lang/zh-cn/dict.php` | 插件字典、WapIndex 入口标题 |
| Admin 前端 | `admin/lang/zh-cn/config.json` | 配置页面文字 |
| UniApp 移动端 | `uni-app/locale/zh-Hans.json` | 移动端页面文字 |

---

## 开发规范

本插件遵循 NiuShop V6 插件开发规范：

- **命名空间**：admin 端按模块分子目录（`controller\config\`、`service\admin\config\`）
- **Model 层**：使用 `BaseModel` 继承，ORM 方式操作自有表
- **Validate 层**：使用 `BaseValidate` 继承，支持多语言错误消息
- **Controller**：只负责接收参数和返回响应，业务逻辑委托给 Service
- **配置持久化**：通过数据库表 `shop_mobile_mgr_config` 存储，非硬编码
- **语言包**：后端 `get_lang()` + 前端 JSON 语言文件

---

## API 完整接口清单

### 后台管理端

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | `/adminapi/shop_mobile_mgr/config` | 获取配置 |
| POST | `/adminapi/shop_mobile_mgr/config` | 保存配置 |

### 移动端 API

| 方法 | 路由 | 说明 |
|------|------|------|
| GET | `/api/shop_mobile_mgr/dashboard/stat` | 核心统计 |
| GET | `/api/shop_mobile_mgr/dashboard/today` | 今日明细 |
| GET | `/api/shop_mobile_mgr/dashboard/trend` | 趋势数据 |
| GET | `/api/shop_mobile_mgr/order` | 订单列表 |
| GET | `/api/shop_mobile_mgr/order/status` | 订单状态列表 |
| GET | `/api/shop_mobile_mgr/order/stat` | 订单统计 |
| GET | `/api/shop_mobile_mgr/order/{order_id}` | 订单详情 |
| POST | `/api/shop_mobile_mgr/order/delivery` | 订单发货 |
| POST | `/api/shop_mobile_mgr/order/close` | 关闭订单 |
| GET | `/api/shop_mobile_mgr/goods` | 商品列表 |
| GET | `/api/shop_mobile_mgr/goods/{goods_id}` | 商品详情 |
| PUT | `/api/shop_mobile_mgr/goods/state` | 修改商品上下架 |
