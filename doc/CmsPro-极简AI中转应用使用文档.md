# CmsPro 极简 AI 中转应用使用文档

> 版本：1.1.2 | 更新日期：2026-08-18
> 适用系统：CmsPro v5.0.0+
> 应用ID：`cmspro.aihub`
> 依赖应用：无

***

## 一、应用概述

极简 AI 中转应用提供纯 OpenAI 接口转发服务，无认证、无管理界面、无日志统计。适用于需要快速将国内无法直接访问的 OpenAI 兼容接口中转回国内的场景。

### 核心特性

- **纯代理转发**：接收客户端请求，转发到上游 OpenAI 兼容接口，原样返回响应
- **多协议支持**：支持 OpenAI Compatible / Gemini / Anthropic 协议的流式 1:1 转发
- **流式透传**：原始字节透传请求体，流式输出响应，确保 SSE 实时性
- **无认证**：客户端无需携带任何密钥，直接访问代理地址即可
- **无管理界面**：不提供后台管理页面，无需配置
- **无日志**：不记录调用明细和统计数据
- **标准 OpenAI 格式**：保持 OpenAI API 的请求/响应格式完全不变

### 与 AI 模型聚合代理应用的区别

| 特性 | 极简 AI 中转 | AI 模型聚合代理 |
|------|-------------|----------------|
| 认证 | 无 | 支持 API 密钥 |
| 管理界面 | 无 | 完整后台管理 |
| 日志统计 | 无 | 完整日志和统计 |
| 多上游支持 | 客户端指定 | 服务端配置 |
| 额度管理 | 无 | 支持多种额度规则 |
| 降级策略 | 无 | 自动故障转移 |

***

## 二、安装与启用

### 2.1 安装应用

通过 CmsPro 后台「应用市场」安装「AI 中转」应用，或使用 Artisan 命令安装：

```bash
cd /path/to/cmspro/code
php artisan app:install cmspro.aihub
```

安装后需手动启用应用。

### 2.2 启用应用

在 CmsPro 后台「应用 → 已装应用」中找到「AI 中转」，点击「启用」。

或使用 Tinker 启用：

```bash
cd /path/to/cmspro/code
php artisan tinker --execute="app(\App\Services\AppManagerService::class)->enableApp('cmspro.aihub');"
```

***

## 三、使用方法

### 3.1 路由格式

```
http://your-site.com/api/aiproxy/{上游完整URL}
```

**说明**：
- `{上游完整URL}`：需要转发的上游接口完整地址，需进行 URL 编码
- 支持所有 HTTP 方法：`GET`、`POST`、`PUT`、`DELETE`、`PATCH` 等
- 请求路径、请求头、请求体、查询参数均原样转发

### 3.2 使用示例

**示例 1：中转 OpenAI Chat Completions 接口**

原上游地址：
```
https://api.openai.com/v1/chat/completions
```

通过代理访问：
```bash
curl -X POST http://your-site.com/api/aiproxy/https://api.openai.com/v1/chat/completions \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_OPENAI_KEY" \
  -d '{
    "model": "gpt-4",
    "messages": [{"role": "user", "content": "Hello"}]
  }'
```

**示例 2：中转其他 OpenAI 兼容接口**

原上游地址：
```
https://api.deepseek.com/v1/chat/completions
```

通过代理访问：
```bash
curl -X POST http://your-site.com/api/aiproxy/https://api.deepseek.com/v1/chat/completions \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_DEEPSEEK_KEY" \
  -d '{
    "model": "deepseek-chat",
    "messages": [{"role": "user", "content": "Hello"}]
  }'
```

**示例 3：GET 请求转发**

原上游地址：
```
https://api.example.com/v1/models
```

通过代理访问：
```bash
curl http://your-site.com/api/aiproxy/https://api.example.com/v1/models
```

### 3.3 Python 客户端示例

```python
import openai

# 原配置
# openai.api_base = "https://api.openai.com/v1"

# 通过代理访问
openai.api_base = "http://your-site.com/api/aiproxy/https://api.openai.com/v1"
openai.api_key = "YOUR_OPENAI_KEY"

response = openai.ChatCompletion.create(
    model="gpt-4",
    messages=[{"role": "user", "content": "Hello"}]
)
print(response.choices[0].message.content)
```

### 3.4 Node.js 客户端示例

```javascript
import OpenAI from 'openai';

const openai = new OpenAI({
  baseURL: 'http://your-site.com/api/aiproxy/https://api.openai.com/v1',
  apiKey: 'YOUR_OPENAI_KEY',
});

const completion = await openai.chat.completions.create({
  model: 'gpt-4',
  messages: [{ role: 'user', content: 'Hello' }],
});

console.log(completion.choices[0].message.content);
```

***

## 四、注意事项

### 4.1 URL 编码

如果上游地址包含特殊字符，需要进行 URL 编码。例如：

```
https://api.example.com/v1/chat/completions
```

编码后：
```
https%3A//api.example.com/v1/chat/completions
```

代理地址：
```
http://your-site.com/api/aiproxy/https%3A//api.example.com/v1/chat/completions
```

### 4.2 请求超时

本应用对请求体读取不设置超时上限（`timeout => 0`），以支持长耗时/流式响应；连接建立超时为 10 秒（`connect_timeout => 10`）。如需调整，请修改控制器中的 Guzzle 客户端配置。

### 4.3 安全提示

- 本应用无认证机制，任何知道代理地址的人均可使用
- 建议配合 Nginx 或防火墙限制访问 IP
- 转发过程中不修改请求内容，请确保上游接口的安全性

### 4.4 流式响应

本应用支持流式响应（stream），客户端可通过 `stream: true` 参数启用。

### 4.5 SSL 证书验证

本应用在请求上游时关闭了 SSL 证书验证（`verify => false`），如上游使用自签名证书可正常访问。如需要验证证书，请修改控制器中的配置。

***

## 五、常见问题

### Q1：提示 500 错误？

可能原因：
- 上游地址无法访问
- 上游接口返回错误
- 网络连接超时

解决方法：
- 确认上游地址可以直接访问
- 检查上游接口是否需要特殊请求头
- 查看 Nginx 错误日志定位具体原因

### Q2：流式响应不生效？

请确保客户端请求中设置了 `"stream": true`，并且上游接口支持流式返回。

### Q3：如何限制使用人数？

本应用无认证机制，如需限制使用，建议：
- 在 Nginx 层面配置 IP 白名单
- 使用 CmsPro 的 IP 黑白名单功能
- 在代理地址前增加一层认证网关

***

## 六、卸载应用

如需卸载，在 CmsPro 后台「应用 → 已装应用」中找到「AI 中转」，点击「卸载」。

卸载后路由 `/api/aiproxy/*` 将自动失效。

***

## 七、版本历史

| 版本 | 日期 | 更新内容 |
|------|------|----------|
| 1.1.2 | 2026-08-18 | 稳健性增强：响应头添加 `Connection: keep-alive` 保证长连接；流式读取 `read()` 包裹 try-catch，上游连接中断时优雅退出而非 PHP 崩溃 |
| 1.1.0 | 2026-08-12 | 文档审查更新：补充多协议支持（OpenAI Compatible / Gemini / Anthropic）与流式透传特性说明；修正请求超时描述（timeout 不设上限、连接超时 10 秒）；新增版本历史章节 |
| 1.0.0 | 2026-06-25 | 初始版本：应用概述、安装与启用、使用方法、注意事项、常见问题、卸载说明 |
