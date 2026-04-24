# PHP 图文单页系统（Step 2）

这是一个可运行的 PHP 图文单页模板，已经包含：

- 内容从 `content.json` 读取；
- 锚点导航与平滑滚动；
- 基础 SEO（description / canonical / Open Graph）；
- 移动端优先的响应式图文布局。

## 运行方式

```bash
php -S 127.0.0.1:8080
```

访问：<http://127.0.0.1:8080/index.php>

## 快速预览（命令行）

```bash
./scripts/preview.sh
```

持续预览模式：

```bash
./scripts/preview.sh 127.0.0.1 8080 serve
```

说明：
- 脚本会启动本地 PHP 服务；
- 默认会请求 `/index.php` 并输出前 30 行 HTML，然后自动退出；
- 传入 `serve` 后会持续运行，使用 `Ctrl+C` 停止。

## 内容配置说明

在 `content.json` 中可配置：

- `title` / `subtitle` / `description`
- `base_url`（用于生成 canonical 与 OG URL）
- `og_image`
- `sections[]`（支持 `id`、`heading`、`text`、`image`、`alt`）

## 下一步建议（Step 3）

1. 增加联系表单（含服务端校验 + CSRF）；
2. 增加简单后台登录与内容编辑；
3. 加入结构化数据（JSON-LD）和 sitemap。
