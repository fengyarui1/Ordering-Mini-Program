@echo off
chcp 65001 >nul
echo ========================================
echo 点单系统后台服务启动脚本
echo ========================================
echo.

cd /d "%~dp0"

echo 正在启动PHP内置服务器...
echo 后台管理地址: http://localhost:8000/admin/
echo API接口地址: http://localhost:8000/wechat.php
echo.
echo 请确保已执行以下步骤:
echo 1. 已安装MySQL数据库
echo 2. 已导入database.sql到数据库
echo 3. 数据库用户名root,密码123456
echo.
echo 按 Ctrl+C 停止服务器
echo ========================================

php -S localhost:8000
