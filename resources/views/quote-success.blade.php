<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>見積依頼完了 - ジーンズリペア</title>
    <style>
        :root {
            --bg: #0d1117;
            --panel: #0b1220;
            --card: #0f172a;
            --line: #1f2937;
            --ink: #e5e7eb;
            --text2: #9ca3af;
            --btn: #2563eb;
            --btn2: #0ea5e9;
            --accent: #22c55e;
        }
        
        * {
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 14px/1.4 system-ui, -apple-system, "Hiragino Kaku Gothic ProN", "Segoe UI", Roboto, sans-serif;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100vh;
        }
        
        .success-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 40px;
            text-align: center;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            color: white;
        }
        
        .success-card h1 {
            color: var(--accent);
            margin: 0 0 20px 0;
            font-size: 24px;
        }
        
        .success-card p {
            color: var(--text2);
            margin: 0 0 30px 0;
            line-height: 1.6;
        }
        
        .btn {
            appearance: none;
            border: 1px solid var(--line);
            background: #111827;
            color: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.2s;
            margin: 0 10px;
        }
        
        .btn:hover {
            background: #1f2937;
        }
        
        .btn.primary {
            background: linear-gradient(135deg, var(--btn), var(--btn2));
            border: 0;
        }
        
        .btn.primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-card">
            <div class="success-icon">✓</div>
            <h1>見積依頼を送信しました</h1>
            <p>
                ご依頼いただきありがとうございます。<br>
                担当者より24時間以内にご連絡いたします。<br>
                しばらくお待ちください。
            </p>
            <div>
                <a href="{{ route('repair') }}" class="btn primary">リペア画面に戻る</a>
                <a href="{{ route('quote') }}" class="btn">見積画面に戻る</a>
            </div>
        </div>
    </div>

    <script>
        // ページ読み込み時にmailpitを自動で開く
        window.addEventListener('load', function() {
            setTimeout(() => {
                openMailpit();
            }, 1000); // 1秒後にmailpitを開く
        });
        
        // mailpitを自動で開く関数
        function openMailpit() {
            try {
                // mailpitのダッシュボードを新しいタブで開く
                const mailpitUrl = 'http://localhost:8025';
                const mailpitWindow = window.open(mailpitUrl, '_blank');
                
                if (mailpitWindow) {
                    console.log('mailpitを開きました:', mailpitUrl);
                    
                    // 成功メッセージを表示
                    showNotification('メール送信完了！mailpitで内容を確認できます。', 'success');
                } else {
                    console.warn('mailpitのポップアップがブロックされました');
                    showNotification('メール送信完了！手動でmailpitを開いてください: ' + mailpitUrl, 'info');
                }
            } catch (error) {
                console.error('mailpitを開く際にエラーが発生:', error);
                showNotification('メール送信完了！mailpitを手動で開いてください: http://localhost:8025', 'info');
            }
        }
        
        // 通知表示関数
        function showNotification(message, type = 'info') {
            // 既存の通知があれば削除
            const existingNotification = document.getElementById('notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            // 通知要素を作成
            const notification = document.createElement('div');
            notification.id = 'notification';
            notification.textContent = message;
            
            // 通知タイプに応じた色を設定
            let backgroundColor;
            switch(type) {
                case 'success':
                    backgroundColor = '#22c55e'; // 緑
                    break;
                case 'error':
                    backgroundColor = '#ef4444'; // 赤
                    break;
                case 'info':
                    backgroundColor = '#3b82f6'; // 青
                    break;
                default:
                    backgroundColor = '#6b7280'; // グレー
            }
            
            // スタイルを設定
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${backgroundColor};
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                z-index: 10000;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
                max-width: 400px;
                word-wrap: break-word;
            `;
            
            document.body.appendChild(notification);
            
            // アニメーション表示
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // 5秒後に自動削除
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>
