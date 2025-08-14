# 赛事管理系统安装说明

## 安装前准备

1. 确保已安装 PHP 7.2.5 或更高版本
2. 确保已安装 MySQL 5.7 或更高版本
3. 确保已安装 Composer

## 安装步骤

### 1. 安装依赖包

```bash
composer install
```

### 2. 配置数据库

数据库配置已设置为：
- 主机名: localhost
- 端口: 3308
- 用户名: root
- 密码: lianke_007
- 数据库名: zixing_sports

请确保数据库服务已启动，并且该数据库已创建。

### 3. 执行安装脚本

在项目根目录执行安装脚本：

```bash
php install.php
```

该脚本将自动完成以下操作：
- 创建所有数据表
- 初始化管理员账户
- 创建安装锁文件

## 运行系统

### 方法一：使用PHP内置服务器（推荐用于开发环境）

PHP内置Web服务器是运行系统的最简单方法，特别适合开发和测试环境。

在 [admin](file:///d:/0729/zixing/admin) 目录下执行以下命令：

```bash
cd public
php -S localhost:8080
```

或者在 [admin](file:///d:/0729/zixing/admin) 目录下直接运行：

```bash
php think run
```

这将启动一个开发服务器，通常在 `http://localhost:8000` 上运行。

### 方法二：使用Apache或Nginx（推荐用于生产环境）

#### Apache 配置

在 Apache 虚拟主机配置中添加以下重写规则：

```apache
<IfModule mod_rewrite.c>
  Options +FollowSymlinks -Multiviews
  RewriteEngine On

  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteRule ^(.*)$ index.php/$1 [QSA,PT,L]
</IfModule>
```

#### Nginx 配置

在 Nginx 配置中添加以下内容：

```nginx
location / {
    if (!-e $request_filename) {
        rewrite ^(.*)$ /index.php?s=$1 last;
        break;
    }
}
```

## 访问后台

安装完成后，可通过以下地址访问后台管理系统：

```
http://localhost:8000/admin
```

或如果您使用自定义端口：

```
http://localhost:8080/admin
```

默认管理员账户：
- 用户名：admin
- 密码：admin123

**安全提醒：请在首次登录后立即修改默认密码！**

## 目录权限设置

确保以下目录具有写权限：
- `runtime/` - 运行时目录
- `public/upload/` - 上传文件目录（如果不存在请创建）

## 缓存配置

系统默认使用文件缓存，缓存文件存储在 `runtime/cache/` 目录中。如果需要使用其他缓存驱动（如Redis），请修改 `config/cache.php` 配置文件。

## 日志查看

系统会自动记录日志到 `runtime/log/` 目录中。当遇到问题时，可以查看对应日期的日志文件来排查问题。

在开发环境中，日志会记录详细的认证和重定向信息，有助于排查重定向循环等问题。

## 故障排除

### 1. PHP 8.1+ 兼容性问题

如果遇到类似以下错误：
```
htmlentities(): Passing null to parameter #1 ($string) of type string is deprecated
```

这是由于PHP 8.1对类型检查更加严格导致的。系统已包含修复此问题的代码，确保您已更新所有文件。

### 2. 数据库连接问题

如果遇到数据库连接问题，请检查：
- MySQL服务是否正在运行
- 端口是否正确（默认3308）
- 用户名和密码是否正确
- 数据库是否已创建

### 3. 权限问题

如果遇到权限问题，请确保以下目录具有写权限：
- `runtime/`
- `public/upload/`

### 4. 缓存驱动问题

如果遇到以下错误：
```
Unable to resolve NULL driver for [think\Cache]
```

请检查 `config/cache.php` 配置文件是否正确，并确保 `runtime/` 目录具有写权限。

### 5. 重定向循环问题

如果遇到重定向循环问题（ERR_TOO_MANY_REDIRECTS），请检查：
- `runtime/log/` 目录中的日志文件，查看具体的重定向过程
- 确保 `runtime/` 目录具有写权限
- 清除浏览器缓存和Cookie
- 检查中间件逻辑是否正确

### 6. 查看日志

日志文件位于 `runtime/log/` 目录中，按日期分文件存储。可以通过以下方式查看：

```bash
# 查看最新日志
tail -f runtime/log/202508/14.log

# 查找特定关键词
grep "Auth middleware" runtime/log/202508/14.log
```

## 完成安装

执行完以上步骤后，系统即可正常使用。如需重新安装，请删除 `install.lock` 文件后再执行安装脚本。