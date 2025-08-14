@echo off
echo ========================================
echo 赛事管理系统开发服务器启动脚本
echo ========================================
echo.

REM 检查是否在正确的目录
if not exist "public\index.php" (
    echo 错误: 请在admin目录下运行此脚本
    echo 当前目录: %cd%
    echo.
    pause
    exit /b 1
)

echo 启动PHP内置开发服务器...
echo 访问地址: http://localhost:8000
echo 后台管理地址: http://localhost:8000/admin
echo 默认管理员账号: admin / admin123
echo 按 Ctrl+C 停止服务器
echo.

cd public
php -S localhost:8000

pause