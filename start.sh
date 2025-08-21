#!/bin/bash

echo "🚀 啟動 Laravel Reverb 開發環境..."

# 檢查是否已安裝依賴
if [ ! -d "vendor" ]; then
    echo "📦 安裝 Composer 依賴..."
    composer install
fi

# 檢查環境配置
if [ ! -f ".env" ]; then
    echo "⚙️  複製環境配置..."
    cp .env.example .env
    php artisan key:generate
fi

# 檢查資料庫
if [ ! -f "database/database.sqlite" ]; then
    echo "🗄️  建立資料庫..."
    touch database/database.sqlite
    php artisan migrate
fi

# 清除快取
echo "🧹 清除快取..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear

echo "✅ 環境準備完成！"
echo ""
echo "📋 請在兩個終端機中分別執行以下命令："
echo ""
echo "終端機 1 (Laravel 應用):"
echo "  php artisan serve"
echo ""
echo "終端機 2 (Reverb WebSocket):"
echo "  php artisan reverb:start"
echo ""
echo "🌐 然後開啟瀏覽器訪問："
echo "  - Laravel 應用：http://localhost:8000"
echo "  - WebSocket 測試：http://localhost:8000"
echo ""
echo "🔧 或者使用 Docker Compose："
echo "  docker-compose up --build"
