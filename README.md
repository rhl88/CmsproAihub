# AI中转 应用文档

> 应用ID：`cmspro.aihub` | 文档版本：1.0.0 | 应用版本：1.1.3 | 依赖：PHP ≥ 8.3, CmsPro ≥ 5.0.0

- 官方地址：https://www.cmspro.cn/apps/cmspro.aihub
- 本应用AI中转，基于 CMSPRO 运行，请先安装 [CMSPRO](https://www.cmspro.cn/help/2)

## 1. 应用概述

支持 OpenAI Compatible / Gemini / Anthropic 协议的流式 1:1 转发服务，无认证、无管理界面、无日志

## 2. 目录结构

```
CmsproAihub/
├── Controllers/                  # 控制器
├── doc/                          # 应用文档
├── Routes/                       # 路由（admin / home / user / 各 API）
├── Tests/                        # 应用功能测试
├── .exportignore                 # 应用文件
├── icon.svg                      # 应用图标
├── Install.php                   # 安装/卸载/升级逻辑
├── manifest.json                 # 应用元数据唯一声明源
└── ServiceProvider.php           # 路由/视图等注册
```

## 3. 应用文档

| 文档 | 说明 |
|------|------|
| [CmsPro-AI中转-扩展指南.md](doc/CmsPro-AI中转-扩展指南.md) | 应用文档 |
| [CmsPro-AI中转-特性清单.md](doc/CmsPro-AI中转-特性清单.md) | 应用文档 |
| [CmsPro-极简AI中转应用使用文档.md](doc/CmsPro-极简AI中转应用使用文档.md) | 应用文档 |