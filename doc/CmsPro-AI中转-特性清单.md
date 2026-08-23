# CmsPro-AI中转-特性清单

> 版本：1.1.2 | 更新日期：2026-08-18
> 应用版本：1.1.2 | 应用 ID：cmspro.aihub

---

## 一、应用体系架构

| 特性 | 说明 | 实现位置 |
|------|------|----------|
| 目录与命名空间 | 应用目录 `app/Apps/CmsproAihub/`，命名空间 `App\Apps\CmsproAihub\` | `app/Apps/CmsproAihub/` |
| 数据库隔离 | 无数据库表（纯转发服务，不落库） | `Install.php`（install 无操作） |
| 服务提供者 | 注册代理 API 路由 | `ServiceProvider.php` |
| 安装/卸载 | 无迁移、无种子、无清理 | `Install.php` |
| 代理控制器 | 流式 1:1 转发核心逻辑 | `Controllers/Proxy/SimpleProxyController.php` |
| 代理路由 | 通配路由转发到上游 | `Routes/proxy.php` |

### 特性总览

| 特性 | 说明 | 实现位置 |
|------|------|----------|
| 目录/命名空间 | 应用目录与命名空间遵循 CmsPro 规范 | `app/Apps/CmsproAihub/` |
| 数据库隔离 | 无业务表，不占用数据库 | `Install.php` |
| 路由系统 | 代理 API 路由（`api/aiproxy`） | `ServiceProvider.php`、`Routes/proxy.php` |
| 数据层 | 无模型、无迁移 | 无 |
| 钩子系统 | 未注册钩子 | 无 `Hooks.php` |
| 配置系统 | 无配置组 | `manifest.json`（无 config_groups） |
| 权限系统 | 无权限声明 | `manifest.json`（无 permissions） |
| 安装卸载升级 | 空实现（无操作） | `Install.php` |
| 视图规范 | 无视图（无管理界面） | 无 `Views/` |
| 菜单系统 | 无菜单 | `manifest.json`（无 menus） |

---

## 二、三终端全覆盖

本应用**不提供**后台（admin）、用户端（user）、前端（home）三终端界面，属于纯服务型应用，仅提供对外代理 API。

| 终端 | 是否覆盖 | 说明 |
|------|----------|------|
| 后台（admin） | 否 | 无管理界面 |
| 用户端（user） | 否 | 无用户界面 |
| 前端（home） | 否 | 无前端页面 |
| 对外 API | 是 | `api/aiproxy/{上游URL}` 代理转发 |

---

## 三、路由系统

| 路由 | 方法 | 控制器方法 | 说明 |
|------|------|-----------|------|
| `/api/aiproxy/{path}` | ANY | `SimpleProxyController@handle` | 通配路由，`{path}` 为上游完整 URL（需 URL 编码），原样转发请求并流式返回响应 |

- 路由前缀：`api/aiproxy`，中间件 `['api']`。
- 通配符 `where('path', '.*')` 匹配任意路径。

---

## 四、数据层

本应用**无数据层**（无模型、无迁移、无数据库表）。`Install::install()` 为空实现，不创建任何表。

---

## 五、钩子系统

本应用**未注册钩子**（`manifest.json` 未声明 `hooks` 字段，无 `Hooks.php` 文件）。

---

## 六、配置系统

本应用**无配置组**（`manifest.json` 无 `config_groups` 字段），无需配置即可使用。

---

## 七、权限系统

本应用**无权限声明**（`manifest.json` 无 `permissions` 字段），代理接口无认证、无权限控制。

---

## 八、安装卸载升级

| 操作 | 行为 | 实现位置 |
|------|------|----------|
| 安装 | 无操作（无需数据库表） | `Install::install()` |
| 卸载 | 无操作（无清理） | `Install::uninstall()` |
| 升级 | 无操作（暂无需升级） | `Install::upgrade()` |

---

## 九、视图规范

本应用**无视图**（无 `Views/` 目录），不提供任何管理界面或前端页面。

---

## 十、菜单系统

本应用**无菜单**（`manifest.json` 无 `menus`/`user_menus`/`home_menus` 字段），后台与前端均无菜单入口。

---

## 十一、版本历史

| 版本 | 日期 | 变更内容 |
|------|------|----------|
| 1.1.2 | 2026-08-18 | 稳健性增强：流式读取异常捕获、响应头 keep-alive |
| 1.1.1 | 2026-08-13 | 当前版本（AI中转） |
