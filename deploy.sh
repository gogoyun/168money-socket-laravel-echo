#!/bin/bash

echo "🚀 開始部署 Laravel Reverb 到 Render..."

# 檢查是否安裝了 Render CLI
if ! command -v render &> /dev/null; then
    echo "❌ Render CLI 未安裝，請先安裝："
    echo "   brew install render"
    exit 1
fi

# 檢查是否已登入 Render
if ! render whoami &> /dev/null; then
    echo "❌ 請先登入 Render："
    echo "   render login"
    exit 1
fi

# 建立 .env.production 檔案
echo "📝 建立生產環境配置..."
cat > .env.production << EOF
APP_NAME=Laravel
APP_ENV=production
APP_DEBUG=false
APP_URL=\${RENDER_EXTERNAL_URL}

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

BROADCAST_CONNECTION=reverb
REVERB_HOST=0.0.0.0
REVERB_PORT=8080
REVERB_SCHEME=http
EOF

echo "✅ 生產環境配置已建立"

# 部署到 Render
echo "🌐 部署到 Render..."
render deploy

echo "✅ 部署完成！"
echo "📋 請在 Render 控制台中設定以下環境變數："
echo "   - REVERB_APP_ID (自動生成)"
echo "   - REVERB_APP_KEY (自動生成)"
echo "   - REVERB_APP_SECRET (自動生成)"
echo "   - APP_KEY (使用: php artisan key:generate --show)"
