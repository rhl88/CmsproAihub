# CmsPro-AI中转-扩展指南

> 版本：1.1.2 | 更新日期：2026-08-18
> 应用版本：1.1.2 | 应用 ID：cmspro.aihub

---

## 一、概述

极简 AI 中转（CmsproAihub）提供纯 OpenAI 接口转发服务，无认证、无管理界面、无日志统计。本指南面向需要将 AI 中转能力集成到其他应用/客户端的开发者，说明如何通过代理 API 进行调用。

本应用提供**单一扩展入口**：代理 API `/api/aiproxy/{上游URL}`。

---

## 二、前置检查

在调用 AI 中转代理接口前，请确认：

1. 应用已安装并启用。
2. 代理地址可访问（`http://your-site.com/api/aiproxy/...`）。
3. 上游接口可正常访问。

---

## 三、代理 API 调用

### 3.1 接口格式

```
http://your-site.com/api/aiproxy/{上游完整URL}
```

- `{上游完整URL}`：需要转发的上游接口完整地址，需进行 URL 编码。
- 支持所有 HTTP 方法（GET/POST/PUT/DELETE/PATCH 等）。
- 请求路径、请求头、请求体、查询参数均原样转发。

### 3.2 调用示例

**中转 OpenAI Chat Completions 接口：**

```bash
curl -X POST http://your-site.com/api/aiproxy/https://api.openai.com/v1/chat/completions \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_OPENAI_KEY" \
  -d '{
    "model": "gpt-4",
    "messages": [{"role": "user", "content": "Hello"}]
  }'
```

**Python 客户端：**

```python
import openai

openai.api_base = "http://your-site.com/api/aiproxy/https://api.openai.com/v1"
openai.api_key = "YOUR_OPENAI_KEY"

response = openai.ChatCompletion.create(
    model="gpt-4",
    messages=[{"role": "user", "content": "Hello"}]
)
print(response.choices[0].message.content)
```

**Node.js 客户端：**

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
```

---

## 四、钩子扩展点

本应用**未注册自定义钩子**（`manifest.json` 未声明 `hooks` 字段，无 `Hooks.php` 文件）。

---

## 五、辅助函数

本应用**未提供全局辅助函数**（无 `helpers.php`）。

---

## 六、模型引用

本应用**无 Eloquent 模型**（无 `Models/` 目录，无数据库表）。

---

## 七、注意事项

1. **无认证**：代理接口无认证机制，任何知道代理地址的人均可使用。建议配合 Nginx 或防火墙限制访问 IP。
2. **URL 编码**：上游地址包含特殊字符时需进行 URL 编码（如 `https%3A//api.example.com/v1/chat/completions`）。
3. **请求超时**：请求体读取不设超时上限（`timeout => 0`），连接建立超时 10 秒（`connect_timeout => 10`）。
4. **SSL 验证**：请求上游时关闭 SSL 证书验证（`verify => false`），如上游使用自签名证书可正常访问。
5. **流式响应**：支持流式响应（`stream: true`），客户端需正确处理 SSE 流式数据。
6. **无日志**：本应用不记录调用明细和统计数据，无法通过本应用排查调用问题。

---

## 八、版本与更新日志

| 版本 | 日期 | 变更内容 |
|------|------|----------|
| 1.1.2 | 2026-08-18 | 稳健性增强：流式读取异常捕获、响应头 keep-alive |
| 1.1.1 | 2026-08-13 | 当前版本（AI中转） |
