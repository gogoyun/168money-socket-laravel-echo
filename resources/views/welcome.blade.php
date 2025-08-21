<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel Reverb Test</title>
        <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            .status {
                padding: 10px;
                margin: 10px 0;
                border-radius: 5px;
            }
            .connected { background-color: #d4edda; color: #155724; }
            .disconnected { background-color: #f8d7da; color: #721c24; }
            .message { background-color: #d1ecf1; color: #0c5460; margin: 10px 0; padding: 10px; border-radius: 5px; }
            button {
                background-color: #007bff;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 5px;
                cursor: pointer;
                margin: 5px;
            }
            button:hover {
                background-color: #0056b3;
            }
            #messages {
                max-height: 400px;
                overflow-y: auto;
                border: 1px solid #ddd;
                padding: 10px;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <h1>Laravel Reverb WebSocket 測試</h1>
        
        <div id="status" class="status disconnected">未連接</div>
        
        <div>
            <button onclick="testEvent()">觸發測試事件</button>
            <button onclick="clearMessages()">清除訊息</button>
        </div>
        
        <div id="messages"></div>

        <script>
            // 配置 Pusher 客戶端
            const pusher = new Pusher('{{ env("REVERB_APP_KEY") }}', {
                wsHost: '{{ env("REVERB_HOST") }}',
                wsPort: '{{ env("REVERB_PORT") }}',
                wssPort: '{{ env("REVERB_PORT") }}',
                forceTLS: false,
                encrypted: false,
                enabledTransports: ['ws', 'wss'],
                cluster: 'mt1'
            });

            // 監聽連接狀態
            pusher.connection.bind('connected', () => {
                updateStatus('已連接', true);
                addMessage('WebSocket 連接成功！');
            });

            pusher.connection.bind('disconnected', () => {
                updateStatus('未連接', false);
                addMessage('WebSocket 連接斷開');
            });

            pusher.connection.bind('error', (error) => {
                updateStatus('連接錯誤', false);
                addMessage('連接錯誤: ' + error.message);
            });

            // 訂閱測試頻道
            const channel = pusher.subscribe('test-channel');
            
            channel.bind('App\\Events\\TestEvent', (data) => {
                addMessage('收到事件: ' + JSON.stringify(data));
            });

            // 更新狀態顯示
            function updateStatus(text, connected) {
                const statusEl = document.getElementById('status');
                statusEl.textContent = text;
                statusEl.className = 'status ' + (connected ? 'connected' : 'disconnected');
            }

            // 添加訊息到顯示區域
            function addMessage(message) {
                const messagesEl = document.getElementById('messages');
                const messageEl = document.createElement('div');
                messageEl.className = 'message';
                messageEl.textContent = new Date().toLocaleTimeString() + ': ' + message;
                messagesEl.appendChild(messageEl);
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }

            // 觸發測試事件
            function testEvent() {
                fetch('/test-event')
                    .then(response => response.text())
                    .then(data => {
                        addMessage('事件已觸發: ' + data);
                    })
                    .catch(error => {
                        addMessage('觸發事件失敗: ' + error.message);
                    });
            }

            // 清除訊息
            function clearMessages() {
                document.getElementById('messages').innerHTML = '';
            }

            // 頁面載入時顯示初始狀態
            updateStatus('正在連接...', false);
        </script>
    </body>
</html>
