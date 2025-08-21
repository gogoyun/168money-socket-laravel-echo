# Laravel Reverb WebSocket 伺服器

這是一個配置好的 Laravel 專案，使用 Laravel Reverb 來提供 WebSocket 功能，支援 Vue.js 專案的即時通訊需求。

## 🚀 功能特色

- ✅ Laravel 12 + PHP 8.2
- ✅ Laravel Reverb WebSocket 伺服器
- ✅ 支援事件廣播
- ✅ Docker 容器化部署
- ✅ Render 雲端部署支援
- ✅ 即時通訊測試頁面

## 📋 系統需求

- PHP 8.2+
- Composer
- Docker (可選，用於容器化)
- Node.js (可選，用於前端資源編譯)

## 🛠️ 本地開發

### 1. 安裝依賴

```bash
composer install
```

### 2. 環境配置

複製環境變數檔案並配置：

```bash
cp .env.example .env
```

編輯 `.env` 檔案，設定以下變數：

```env
APP_KEY=your-app-key
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=973390
REVERB_APP_KEY=f7gha4mv2juuajhadpxv
REVERB_APP_SECRET=ewa1nomc61wcrcetc4ex
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

### 3. 生成應用金鑰

```bash
php artisan key:generate
```

### 4. 資料庫遷移

```bash
php artisan migrate
```

### 5. 啟動服務

#### 方式一：分別啟動

```bash
# 終端機 1：啟動 Laravel 應用
php artisan serve

# 終端機 2：啟動 Reverb WebSocket 伺服器
php artisan reverb:start
```

#### 方式二：使用 Docker Compose

```bash
docker-compose up --build
```

### 6. 測試功能

開啟瀏覽器訪問：
- Laravel 應用：http://localhost:8000
- WebSocket 測試頁面：http://localhost:8000

## 🌐 部署到 Render

### 1. 安裝 Render CLI

```bash
# macOS
brew install render

# 其他系統請參考官方文檔
```

### 2. 登入 Render

```bash
render login
```

### 3. 部署

```bash
# 使用部署腳本
chmod +x deploy.sh
./deploy.sh

# 或手動部署
render deploy
```

### 4. 設定環境變數

在 Render 控制台中設定以下環境變數：

- `REVERB_APP_ID` (自動生成)
- `REVERB_APP_KEY` (自動生成)
- `REVERB_APP_SECRET` (自動生成)
- `APP_KEY` (使用 `php artisan key:generate --show` 生成)

## 🔧 配置說明

### 廣播配置

主要配置檔案位於 `config/broadcasting.php` 和 `config/reverb.php`：

- 支援多種廣播驅動：reverb、pusher、ably、redis 等
- 可配置 TLS/SSL 加密
- 支援 Redis 叢集擴展

### 事件廣播

建立支援廣播的事件：

```php
<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TestEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $message = 'Hello from Laravel Reverb!'
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('test-channel'),
        ];
    }
}
```

### 前端連接

使用 Pusher 客戶端連接：

```javascript
import Pusher from 'pusher-js';

const pusher = new Pusher('your-app-key', {
    wsHost: 'your-reverb-host',
    wsPort: 8080,
    forceTLS: false,
    encrypted: false,
    enabledTransports: ['ws', 'wss']
});

const channel = pusher.subscribe('test-channel');
channel.bind('App\\Events\\TestEvent', (data) => {
    console.log('收到事件:', data);
});
```

## 📁 專案結構

```
socket-laravel/
├── app/
│   └── Events/          # 事件類別
├── config/
│   ├── broadcasting.php # 廣播配置
│   └── reverb.php      # Reverb 配置
├── docker/              # Docker 配置
├── routes/
│   └── web.php         # Web 路由
├── resources/views/     # 視圖檔案
├── Dockerfile          # Docker 映像檔
├── docker-compose.yml  # Docker Compose 配置
├── render.yaml         # Render 部署配置
└── deploy.sh           # 部署腳本
```

## 🧪 測試

### 測試事件廣播

1. 訪問 http://localhost:8000/test-event 觸發測試事件
2. 在測試頁面查看 WebSocket 連接狀態
3. 檢查瀏覽器控制台的訊息

### 測試 WebSocket 連接

1. 開啟測試頁面
2. 檢查連接狀態指示器
3. 觸發測試事件
4. 查看即時訊息顯示

## 🔍 故障排除

### 常見問題

1. **WebSocket 連接失敗**
   - 檢查 Reverb 伺服器是否啟動
   - 確認端口 8080 未被佔用
   - 檢查防火牆設定

2. **事件廣播失敗**
   - 確認 `BROADCAST_CONNECTION=reverb`
   - 檢查事件類別是否實作 `ShouldBroadcast`
   - 查看 Laravel 日誌

3. **Docker 部署問題**
   - 確認 Docker 和 Docker Compose 已安裝
   - 檢查端口映射設定
   - 查看容器日誌

### 日誌位置

- Laravel 日誌：`storage/logs/laravel.log`
- Supervisor 日誌：`/var/log/supervisor/` (Docker 環境)

## 📚 參考資源

- [Laravel Reverb 官方文檔](https://laravel.com/docs/reverb)
- [Laravel 廣播文檔](https://laravel.com/docs/broadcasting)
- [Render 部署文檔](https://render.com/docs)
- [Docker 官方文檔](https://docs.docker.com/)

## 🤝 貢獻

歡迎提交 Issue 和 Pull Request！

## 📄 授權

此專案採用 MIT 授權條款。
