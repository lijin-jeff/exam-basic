# exam-basic

单租户开源版在线答题系统，覆盖「题库管理 → 组卷考试 → 答题判分 → 错题笔记 → 排行榜」完整学习链路，附带租户管理后台与微信小程序客户端。

本项目以 [AGPL-3.0](LICENSE) 协议开源。

## 特性

- **题库管理**：题型分类、题目编辑（单选/多选/判断等）、题库资源管理
- **考试系统**：试卷编辑、在线答题、自动判分、考试记录
- **错题笔记**：答题笔记、错题回顾
- **排行榜**：答题排行、积分历史
- **内容装修**：小程序首页装修、底部导航（tabbar）配置
- **小程序发布链路**：微信小程序通道配置、H5、公众号（wxoa）设置开箱即用
- **字典管理**：系统字典 + 租户级字典，支持跨字典关联配置
- **基础内容模块**：文章分类/文章管理、消息通知记录、热门搜索

## 技术栈

| 模块 | 目录 | 技术 |
|---|---|---|
| 服务端 | `server/` | PHP >= 8.0、ThinkPHP 8、think-orm、MySQL 5.7+、EasyWechat 6 |
| 租户后台 | `tenant/` | Vue 3.5、Element Plus 2.8、Vite 5、Pinia、TypeScript |
| 小程序端 | `my_client1/` | uni-app（Vue 2）、TuniaoUI，编译至微信小程序 / H5 |

## 目录结构

```
exam-basic/
├── server/          # ThinkPHP 后端（含安装向导 public/install、建库脚本 basic.sql）
├── tenant/          # 租户管理后台（Vue3 + Element Plus）
├── my_client1/      # uni-app 客户端（微信小程序 / H5）
└── LICENSE          # AGPL-3.0
```

## 快速开始

### 环境要求

- PHP >= 8.0（需扩展：iconv、curl、zip、fileinfo、pdo_mysql）
- MySQL >= 5.7
- Composer、Node.js >= 18

### 1. 安装服务端

```bash
cd server
composer install
```

将站点根目录指向 `server/public`，浏览器访问 `/install` 进入安装向导：

- 按向导填写数据库连接，向导会导入 `public/install/db/basic.sql`（表结构 + 菜单/字典/装修种子数据）
- 设置管理员账号，完成后删除或改名 `public/install/install.php` 以锁定安装

安装向导会自动生成 `server/.env`，后续可按需手动调整数据库、缓存等参数。

### 2. 租户管理后台

```bash
cd tenant
cp .env.development.example .env.development   # 按需修改接口地址
npm install
npm run dev        # 本地开发
npm run build      # 生产构建，产物部署到服务端 public 目录
```

### 3. 小程序端

```bash
cd my_client1
npm install
```

使用 HBuilderX 导入 `my_client1` 目录，修改 `util/appConfig.js` 中的接口地址 `_baseUrl` 指向你的服务端，运行到微信开发者工具即可预览；H5 端可直接编译发布。

> 小程序端静态图片位于 `my_client1/static/`；后台上传的图片域名由「存储配置」中的域名字段下发（接口 `api/index/config` 的 `domain`），无需改代码。

## 许可协议

本项目采用 **GNU Affero General Public License v3.0**（AGPL-3.0）。

- 你可以自由使用、修改、分发本软件
- 任何基于本项目的修改版本，若通过网络提供服务，必须向服务使用者公开完整源码
- 分发或修改后的版本必须保留版权声明与本协议

完整条款见 [LICENSE](LICENSE) 文件。

## 免责声明

- 本项目按「现状」提供，不含任何明示或暗示的担保
- 生产环境部署前请自行完成安全加固（修改默认密钥、关闭调试、HTTPS、数据库账号最小权限等）
