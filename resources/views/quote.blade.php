<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>見積依頼 - ジーンズリペア</title>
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
            --danger: #ef4444;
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border-bottom: 1px solid var(--line);
            background: var(--panel);
            margin-bottom: 20px;
            border-radius: 12px;
        }
        
        header h1 {
            margin: 0;
            font-size: 20px;
            color: var(--accent);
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
        
        .btn.danger {
            background: var(--danger);
            border: 0;
        }
        
        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .card h2 {
            margin: 0 0 15px 0;
            color: var(--accent);
            font-size: 18px;
        }
        
        .grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
        }
        
        @media (max-width: 1000px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--ink);
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--card);
            color: var(--ink);
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--btn);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .quote-summary {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .quote-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
        }
        
        .quote-item:last-child {
            border-bottom: none;
            font-weight: 600;
            color: var(--accent);
            font-size: 16px;
        }
        
        .image-preview {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid var(--line);
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert.success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid var(--accent);
            color: var(--accent);
        }
        
        .alert.error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--danger);
            color: var(--danger);
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            color: var(--text2);
        }
        
        .work-content {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .work-content h3 {
            margin: 0 0 20px 0;
            color: var(--accent);
            font-size: 18px;
        }
        
        .work-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
            padding: 0 10px;
        }
        
        @media (max-width: 600px) {
            .work-grid {
                grid-template-columns: 1fr;
                padding: 0 5px;
            }
            
            .work-item {
                padding: 12px;
            }
            
            .quantity-control {
                gap: 6px;
            }
            
            .quantity-btn {
                width: 26px;
                height: 26px;
                font-size: 12px;
            }
            
            .quantity-input {
                width: 45px;
                padding: 5px;
            }
        }
        
        .work-item {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 15px;
            box-sizing: border-box;
            width: 100%;
            max-width: 100%;
        }
        
        .work-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .work-item-title {
            font-weight: 600;
            color: var(--ink);
        }
        
        .work-item-price {
            color: var(--text2);
            font-size: 13px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }
        
        .quantity-btn {
            width: 28px;
            height: 28px;
            border: 1px solid var(--line);
            background: var(--card);
            color: var(--ink);
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .quantity-btn:hover {
            background: var(--line);
        }
        
        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
            padding: 6px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--card);
            color: var(--ink);
        }
        
        .price-summary {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
        }
        
        .price-row:last-child {
            border-bottom: none;
            font-weight: 600;
            color: var(--accent);
            font-size: 16px;
            margin-top: 8px;
            padding-top: 12px;
            border-top: 2px solid var(--line);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>見積依頼</h1>
            <a href="{{ route('repair') }}" class="btn">← リペア画面に戻る</a>
        </header>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid">
            <!-- 左側：お客様情報入力フォーム -->
            <div>
                <div class="card">
                    <h2>お客様情報</h2>
                    <form id="quoteForm" action="{{ route('quote.submit') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">お名前 <span style="color: var(--danger);">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">メールアドレス <span style="color: var(--danger);">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">電話番号</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
                        </div>

                        <div class="form-group">
                            <label for="message">ご要望・備考</label>
                            <textarea id="message" name="message" placeholder="その他のご要望やご質問がございましたらご記入ください">{{ old('message') }}</textarea>
                        </div>

                        <div class="loading" id="loading">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                                <div style="width: 20px; height: 20px; border: 2px solid #22c55e; border-top: 2px solid transparent; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                                メール送信中...
                            </div>
                        </div>
                        
                        <style>
                            @keyframes spin {
                                0% { transform: rotate(0deg); }
                                100% { transform: rotate(360deg); }
                            }
                        </style>

                        <button type="submit" class="btn primary" style="width: 100%; font-size: 16px; padding: 16px;">
                            見積依頼を送信
                        </button>
                    </form>
                </div>
            </div>

            <!-- 右側：見積内容確認 -->
            <div>
                <div class="card">
                    <h2>見積内容</h2>
                    
                    <!-- 加工内容詳細 -->
                    <div class="work-content">
                        <h3>加工内容</h3>
                        <div id="debugInfo" style="background: rgba(255,255,0,0.1); padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 12px; color: #888;">
                            デバッグ情報: 読み込み中...
                        </div>
                        <div style="margin-bottom: 15px; text-align: center;">
                            <button onclick="loadQuoteData()" class="btn" style="margin-right: 10px; padding: 8px 16px; font-size: 12px;">データ再読み込み</button>
                            <button onclick="clearSessionData()" class="btn" style="margin-right: 10px; padding: 8px 16px; font-size: 12px;">セッションクリア</button>
                            <button onclick="forceLoadRepairData()" class="btn" style="margin-right: 10px; padding: 8px 16px; font-size: 12px; background: #22c55e; color: white;">修理画面データ強制読み込み</button>
                            <button onclick="setTestData()" class="btn" style="padding: 8px 16px; font-size: 12px; background: #3b82f6; color: white;">テストデータ設定</button>
                        </div>
                        <div class="work-grid">
                            <!-- カラー変更 -->
                            <div class="work-item">
                                <div class="work-item-header">
                                    <span class="work-item-title">カラー</span>
                                    <span class="work-item-price">(¥15,000)</span>
                                </div>
                                <div class="quantity-control">
                                    <button class="quantity-btn" onclick="updateQuantity('color', -1)">−</button>
                                    <input type="number" class="quantity-input" id="colorQuantity" value="0" min="0" max="1" readonly>
                                    <button class="quantity-btn" onclick="updateQuantity('color', 1)">+</button>
                                </div>
                            </div>

                            <!-- 穴加工 -->
                            <div class="work-item">
                                <div class="work-item-header">
                                    <span class="work-item-title">穴</span>
                                    <span class="work-item-price">(¥5,000)</span>
                                </div>
                                <div class="quantity-control">
                                    <button class="quantity-btn" onclick="updateQuantity('hole', -1)">−</button>
                                    <input type="number" class="quantity-input" id="holeQuantity" value="0" min="0" readonly>
                                    <button class="quantity-btn" onclick="updateQuantity('hole', 1)">+</button>
                                </div>
                            </div>

                            <!-- シワ加工 -->
                            <div class="work-item">
                                <div class="work-item-header">
                                    <span class="work-item-title">シワ</span>
                                    <span class="work-item-price">(¥4,000)</span>
                                </div>
                                <div class="quantity-control">
                                    <button class="quantity-btn" onclick="updateQuantity('wrinkle', -1)">−</button>
                                    <input type="number" class="quantity-input" id="wrinkleQuantity" value="0" min="0" readonly>
                                    <button class="quantity-btn" onclick="updateQuantity('wrinkle', 1)">+</button>
                                </div>
                            </div>

                            <!-- リペア布 -->
                            <div class="work-item">
                                <div class="work-item-header">
                                    <span class="work-item-title">リペア布</span>
                                    <span class="work-item-price">(¥3,000)</span>
                                </div>
                                <div class="quantity-control">
                                    <button class="quantity-btn" onclick="updateQuantity('patch', -1)">−</button>
                                    <input type="number" class="quantity-input" id="patchQuantity" value="0" min="0" readonly>
                                    <button class="quantity-btn" onclick="updateQuantity('patch', 1)">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- 価格サマリー -->
                        <div class="price-summary">
                            <div class="price-row">
                                <span>小計</span>
                                <span id="subtotalAmount">¥0</span>
                            </div>
                            <div class="price-row">
                                <span>税</span>
                                <span id="taxAmount">¥0</span>
                            </div>
                            <div class="price-row">
                                <span>合計</span>
                                <span id="totalAmount">¥0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Before+After結合画像 -->
                @if($beforeAfterImageData)
                <div class="card">
                    <h2>Before / After 比較</h2>
                    <img src="{{ $beforeAfterImageData }}" alt="Before/After比較" class="image-preview" style="max-width: 100%; height: auto;">
                </div>
                @else
                <div class="card" id="beforeAfterCard" style="display: none;">
                    <h2>Before / After 比較</h2>
                    <img id="beforeAfterImage" alt="Before/After比較" class="image-preview" style="max-width: 100%; height: auto;">
                </div>
                @endif

                @if($afterImageData)
                <div class="card">
                    <h2>加工後プレビュー</h2>
                    <img src="{{ $afterImageData }}" alt="加工後プレビュー" class="image-preview">
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // CSRFトークンの設定
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // 価格設定
        const PRICES = {
            color: 15000,
            hole: 5000,
            wrinkle: 4000,
            patch: 3000
        };
        
        // 現在の数量
        let quantities = {
            color: 0,
            hole: 0,
            wrinkle: 0,
            patch: 0
        };

        // 見積データの読み込み
        function loadQuoteData() {
            // sessionStorageから見積データを取得
            const quoteDataStr = sessionStorage.getItem('quoteData');
            
            console.log('=== 見積データ読み込み開始 ===');
            console.log('sessionStorage.quoteData:', quoteDataStr);
            
            // sessionStorageの全キーを確認
            console.log('sessionStorage全キー:', Object.keys(sessionStorage));
            
            if (quoteDataStr && quoteDataStr.trim() !== '') {
                try {
                    const quoteData = JSON.parse(quoteDataStr);
                    console.log('解析された見積データ:', quoteData);
                    
                    const changes = quoteData.changes || {};
                    console.log('変更内容オブジェクト:', changes);
                    console.log('変更内容の型:', typeof changes);
                    
                    // 数量を設定（より安全な方法で）
                    quantities.color = parseInt(changes.color) || 0;
                    quantities.hole = parseInt(changes.hole) || 0;
                    quantities.wrinkle = parseInt(changes.wrinkle) || 0;
                    quantities.patch = parseInt(changes.patch) || 0;
                    
                    console.log('設定された数量:', quantities);
                    
                    // UIを更新
                    updateQuantityDisplays();
                    updatePriceSummary();
                    
                    // サーバーにも送信してセッションに保存
                    saveQuoteToServer(quoteData);
                    
                    console.log('見積データの読み込み完了');
                } catch (error) {
                    console.error('見積データの解析に失敗:', error);
                    console.error('エラー詳細:', error.message);
                    console.error('問題のあるデータ:', quoteDataStr);
                    
                    // デフォルト値で初期化
                    resetToDefaults();
                }
            } else {
                console.log('見積データが見つかりません。デフォルト値で初期化します。');
                resetToDefaults();
            }
        }
        
        // デフォルト値にリセット
        function resetToDefaults() {
            quantities.color = 0;
            quantities.hole = 0;
            quantities.wrinkle = 0;
            quantities.patch = 0;
            
            updateQuantityDisplays();
            updatePriceSummary();
            
            console.log('デフォルト値で初期化完了:', quantities);
        }

        // 数量更新
        function updateQuantity(type, delta) {
            const newValue = quantities[type] + delta;
            
            // カラーは0-1の範囲、その他は0以上
            if (type === 'color') {
                if (newValue >= 0 && newValue <= 1) {
                    quantities[type] = newValue;
                }
            } else {
                if (newValue >= 0) {
                    quantities[type] = newValue;
                }
            }
            
            // UIを更新
            updateQuantityDisplays();
            updatePriceSummary();
            
            // セッションに保存
            saveCurrentQuoteData();
        }

        // 数量表示を更新
        function updateQuantityDisplays() {
            document.getElementById('colorQuantity').value = quantities.color;
            document.getElementById('holeQuantity').value = quantities.hole;
            document.getElementById('wrinkleQuantity').value = quantities.wrinkle;
            document.getElementById('patchQuantity').value = quantities.patch;
            
            // デバッグ情報を更新
            updateDebugInfo();
        }
        
        // デバッグ情報を更新
        function updateDebugInfo() {
            const debugInfo = document.getElementById('debugInfo');
            if (debugInfo) {
                const sessionData = sessionStorage.getItem('quoteData');
                const beforeAfterData = sessionStorage.getItem('beforeAfterImageData');
                
                let sessionDetails = 'なし';
                if (sessionData) {
                    try {
                        const parsed = JSON.parse(sessionData);
                        sessionDetails = `カラー:${parsed.changes?.color || 0}, 穴:${parsed.changes?.hole || 0}, シワ:${parsed.changes?.wrinkle || 0}, リペア布:${parsed.changes?.patch || 0}`;
                    } catch (e) {
                        sessionDetails = 'エラー';
                    }
                }
                
                debugInfo.innerHTML = `
                    <strong>現在の数量:</strong> カラー:${quantities.color}, 穴:${quantities.hole}, シワ:${quantities.wrinkle}, リペア布:${quantities.patch}<br>
                    <strong>見積データ:</strong> ${sessionData ? 'あり' : 'なし'}<br>
                    <strong>セッション詳細:</strong> ${sessionDetails}<br>
                    <strong>Before+After画像:</strong> ${beforeAfterData ? 'あり' : 'なし'}<br>
                    <strong>合計:</strong> ${quantities.color + quantities.hole + quantities.wrinkle + quantities.patch}個の加工<br>
                    <strong>最終更新:</strong> ${new Date().toLocaleTimeString()}<br>
                    <div style="margin-top: 5px;">
                        <button onclick="showSessionData()" style="padding: 2px 8px; font-size: 11px; margin-right: 5px;">セッションデータを表示</button>
                        <button onclick="forceReloadFromRepair()" style="padding: 2px 8px; font-size: 11px;">リペア画面データ強制読み込み</button>
                    </div>
                `;
            }
        }
        
        // セッションデータを詳細表示
        function showSessionData() {
            const quoteData = sessionStorage.getItem('quoteData');
            const beforeAfterData = sessionStorage.getItem('beforeAfterImageData');
            const afterData = sessionStorage.getItem('afterImageData');
            
            console.log('=== セッションデータ詳細 ===');
            console.log('quoteData:', quoteData);
            console.log('beforeAfterImageData:', beforeAfterData ? 'あり（' + beforeAfterData.length + '文字）' : 'なし');
            console.log('afterImageData:', afterData ? 'あり（' + afterData.length + '文字）' : 'なし');
            
            if (quoteData) {
                try {
                    const parsed = JSON.parse(quoteData);
                    console.log('解析された見積データ:', parsed);
                } catch (e) {
                    console.error('見積データの解析エラー:', e);
                }
            }
            
            alert('セッションデータの詳細をコンソールに出力しました。F12キーを押してコンソールタブを確認してください。');
        }
        
        // セッションデータをクリア
        function clearSessionData() {
            if (confirm('セッションデータをクリアしますか？')) {
                sessionStorage.removeItem('quoteData');
                sessionStorage.removeItem('beforeAfterImageData');
                sessionStorage.removeItem('afterImageData');
                
                console.log('セッションデータをクリアしました');
                
                // デフォルト値にリセット
                resetToDefaults();
                
                alert('セッションデータをクリアしました。');
            }
        }
        
        // テストデータを設定
        function setTestData() {
            console.log('=== テストデータ設定 ===');
            
            // テスト用の数量を設定（画像の内容に合わせる）
            quantities.color = 1;
            quantities.hole = 2;
            quantities.wrinkle = 1;
            quantities.patch = 0;
            
            // 表示を更新
            updateQuantityDisplays();
            updatePriceSummary();
            updateDebugInfo();
            
            // フォームにテストデータを設定
            document.getElementById('name').value = 'テストユーザー';
            document.getElementById('email').value = 'test@example.com';
            document.getElementById('phone').value = '090-1234-5678';
            document.getElementById('message').value = 'テストメッセージです。';
            
            alert(`テストデータを設定しました！\n\nカラー: ${quantities.color}\n穴: ${quantities.hole}\nシワ: ${quantities.wrinkle}\nリペア布: ${quantities.patch}\n\n合計: ¥${(quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch + Math.round((quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch) * 0.1)).toLocaleString()}`);
        }
        
        // リペア画面データを強制読み込み
        function forceLoadRepairData() {
            console.log('=== 修理画面データ強制読み込み ===');
            
            // sessionStorageからquoteDataを取得
            const quoteDataStr = sessionStorage.getItem('quoteData');
            console.log('sessionStorage quoteData:', quoteDataStr);
            
            if (quoteDataStr) {
                try {
                    const quoteData = JSON.parse(quoteDataStr);
                    console.log('パースされたquoteData:', quoteData);
                    
                    // 数量を更新
                    if (quoteData.changes) {
                        // 各数量を設定
                        quantities.color = parseInt(quoteData.changes.color) || 0;
                        quantities.hole = parseInt(quoteData.changes.hole) || 0;
                        quantities.wrinkle = parseInt(quoteData.changes.wrinkle) || 0;
                        quantities.patch = parseInt(quoteData.changes.patch) || 0;
                        
                        console.log('強制読み込み後の数量:', quantities);
                        
                        // 表示を更新
                        updateQuantityDisplays();
                        updatePriceSummary();
                        updateDebugInfo();
                        
                        alert(`修理画面データを強制読み込みしました！\n\nカラー: ${quantities.color}\n穴: ${quantities.hole}\nシワ: ${quantities.wrinkle}\nリペア布: ${quantities.patch}`);
                    } else {
                        alert('修理画面データの形式が正しくありません。');
                    }
                } catch (error) {
                    console.error('データのパースに失敗:', error);
                    alert('修理画面データの読み込みに失敗しました。');
                }
            } else {
                alert('修理画面データが見つかりません。\n\n修理画面で「直接DOM更新」ボタンを押してからお試しください。');
            }
        }

        // 価格サマリーを更新
        function updatePriceSummary() {
            const subtotal = 
                quantities.color * PRICES.color +
                quantities.hole * PRICES.hole +
                quantities.wrinkle * PRICES.wrinkle +
                quantities.patch * PRICES.patch;
            
            const tax = Math.round(subtotal * 0.1);
            const total = subtotal + tax;
            
            document.getElementById('subtotalAmount').textContent = `¥${subtotal.toLocaleString()}`;
            document.getElementById('taxAmount').textContent = `¥${tax.toLocaleString()}`;
            document.getElementById('totalAmount').textContent = `¥${total.toLocaleString()}`;
        }

        // 現在の見積データを保存
        function saveCurrentQuoteData() {
            const subtotal = 
                quantities.color * PRICES.color +
                quantities.hole * PRICES.hole +
                quantities.wrinkle * PRICES.wrinkle +
                quantities.patch * PRICES.patch;
            
            const tax = Math.round(subtotal * 0.1);
            const total = subtotal + tax;
            
            const quoteData = {
                changes: quantities,
                subtotal: subtotal,
                tax: tax,
                total: total,
                timestamp: new Date().toISOString()
            };
            
            // sessionStorageに保存
            sessionStorage.setItem('quoteData', JSON.stringify(quoteData));
            
            // サーバーにも保存
            saveQuoteToServer(quoteData);
        }

        // 見積データをサーバーに保存
        async function saveQuoteToServer(quoteData) {
            try {
                const response = await fetch('{{ route("quote.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(quoteData)
                });
                
                if (!response.ok) {
                    console.error('見積データの保存に失敗:', response.statusText);
                }
            } catch (error) {
                console.error('見積データの保存エラー:', error);
            }
        }

        // フォーム送信処理（Ajax使用）
        document.getElementById('quoteForm').addEventListener('submit', async function(e) {
            e.preventDefault(); // デフォルトのフォーム送信を防止
            
            const loading = document.getElementById('loading');
            const submitBtn = this.querySelector('button[type="submit"]');
            const formData = new FormData(this);
            
            // 最新の画像データを取得
            const sessionQuoteData = sessionStorage.getItem('quoteData');
            let latestImageData = {};
            
            if (sessionQuoteData) {
                try {
                    const parsedData = JSON.parse(sessionQuoteData);
                    latestImageData = {
                        afterImageData: parsedData.afterImageData,
                        beforeAfterImageData: parsedData.beforeAfterImageData,
                        modelImageData: parsedData.modelImageData
                    };
                    console.log('最新の画像データを取得:', {
                        hasAfterImageData: !!latestImageData.afterImageData,
                        hasBeforeAfterImageData: !!latestImageData.beforeAfterImageData,
                        hasModelImageData: !!latestImageData.modelImageData
                    });
                } catch (error) {
                    console.error('セッションデータの解析エラー:', error);
                }
            }
            
            // 見積データを追加（最新の画像データを含める）
            const quoteData = {
                changes: quantities,
                subtotal: quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch,
                tax: Math.round((quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch) * 0.1),
                total: quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch + Math.round((quantities.color * PRICES.color + quantities.hole * PRICES.hole + quantities.wrinkle * PRICES.wrinkle + quantities.patch * PRICES.patch) * 0.1),
                // 最新の画像データを含める
                ...latestImageData
            };
            
            formData.append('quoteData', JSON.stringify(quoteData));
            
            loading.style.display = 'block';
            submitBtn.disabled = true;
            submitBtn.textContent = '送信中...';
            
            try {
                const response = await fetch('{{ route("quote.submit") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                
                if (response.ok) {
                    // メール送信成功
                    showNotification('メール送信完了！mailpitを開いています...', 'success');
                    
                    // 即座にmailpitを開く（リアルタイム性を最大化）
                    setTimeout(async () => {
                        await openMailpit();
                    }, 200);
                    
                    // フォームをリセット
                    this.reset();
                    
                } else {
                    // エラーレスポンスを処理
                    const errorData = await response.json();
                    showNotification('メール送信に失敗しました: ' + (errorData.message || '不明なエラー'), 'error');
                }
                
            } catch (error) {
                console.error('メール送信エラー:', error);
                showNotification('メール送信に失敗しました。ネットワークエラーを確認してください。', 'error');
            } finally {
                loading.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.textContent = '見積依頼を送信';
            }
        });
        
        // mailpitを自動で開く関数
        async function openMailpit() {
            try {
                // 少し待ってからメッセージ数を確認（メール送信の完了を待つ）
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // mailpitのメッセージ数を確認
                const messageCount = await checkMailpitMessages();
                
                // mailpitのダッシュボードを新しいタブで開く
                const mailpitUrl = 'http://localhost:8025';
                const mailpitWindow = window.open(mailpitUrl, '_blank');
                
                if (mailpitWindow) {
                    console.log('mailpitを開きました:', mailpitUrl);
                    
                    // 成功メッセージを表示（メッセージ数を含む）
                    const message = messageCount > 0 
                        ? `メール送信完了！mailpitに${messageCount}件のメールが届いています。`
                        : 'メール送信完了！mailpitで内容を確認できます。';
                    showNotification(message, 'success');
                    
                    // メールが表示されるまで少し待つ
                    setTimeout(() => {
                        mailpitWindow.focus();
                    }, 500);
                } else {
                    console.warn('mailpitのポップアップがブロックされました');
                    showNotification('メール送信完了！手動でmailpitを開いてください: ' + mailpitUrl, 'info');
                }
            } catch (error) {
                console.error('mailpitを開く際にエラーが発生:', error);
                showNotification('メール送信完了！mailpitを手動で開いてください: http://localhost:8025', 'info');
            }
        }
        
        // mailpitのメッセージ数を確認する関数
        async function checkMailpitMessages() {
            try {
                const response = await fetch('http://localhost:8025/api/v1/messages');
                if (response.ok) {
                    const data = await response.json();
                    return data.total || 0;
                }
            } catch (error) {
                console.warn('mailpitのメッセージ数確認に失敗:', error);
            }
            return 0;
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

        // Before+After結合画像を読み込み
        function loadBeforeAfterImage() {
            const beforeAfterImageData = sessionStorage.getItem('beforeAfterImageData');
            const beforeAfterCard = document.getElementById('beforeAfterCard');
            const beforeAfterImage = document.getElementById('beforeAfterImage');
            
            if (beforeAfterImageData && beforeAfterCard && beforeAfterImage) {
                beforeAfterImage.src = beforeAfterImageData;
                beforeAfterCard.style.display = 'block';
                console.log('Before+After結合画像を表示しました');
                
                // サーバーにも送信してセッションに保存
                saveBeforeAfterImageToServer(beforeAfterImageData);
            } else {
                console.log('Before+After結合画像が見つかりません');
            }
        }
        
        // Before+After画像をサーバーに保存
        async function saveBeforeAfterImageToServer(imageData) {
            try {
                const response = await fetch('{{ route("quote.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        beforeAfterImageData: imageData
                    })
                });
                
                if (response.ok) {
                    console.log('Before+After画像をサーバーに保存しました');
                } else {
                    console.error('Before+After画像の保存に失敗:', response.statusText);
                }
            } catch (error) {
                console.error('Before+After画像の保存エラー:', error);
            }
        }

        // ページ読み込み時に見積データとBefore+After画像を読み込み
        document.addEventListener('DOMContentLoaded', function() {
            loadQuoteData();
            loadBeforeAfterImage();
            
            // 最新の画像データを強制的に更新
            setTimeout(() => {
                const quoteData = sessionStorage.getItem('quoteData');
                if (quoteData) {
                    try {
                        const parsedQuoteData = JSON.parse(quoteData);
                        
                        // 最新の画像データで強制更新
                        if (parsedQuoteData.beforeAfterImageData) {
                            const beforeAfterImageElement = document.querySelector('img[alt="Before/After比較"]');
                            if (beforeAfterImageElement) {
                                beforeAfterImageElement.src = parsedQuoteData.beforeAfterImageData;
                                console.log('ページ読み込み後、最新のBefore/After画像を強制更新しました');
                            }
                        }
                        
                        if (parsedQuoteData.afterImageData) {
                            const afterImageElement = document.querySelector('img[alt="加工後プレビュー"]');
                            if (afterImageElement) {
                                afterImageElement.src = parsedQuoteData.afterImageData;
                                console.log('ページ読み込み後、最新の加工後画像を強制更新しました');
                            }
                        }
                    } catch (error) {
                        console.error('画像データの強制更新エラー:', error);
                    }
                }
            }, 500); // 500ms後に実行
        });

        // 最新の画像データの処理
        const quoteData = sessionStorage.getItem('quoteData');
        if (quoteData) {
            try {
                const parsedQuoteData = JSON.parse(quoteData);
                console.log('見積データから画像データを確認:', {
                    hasAfterImageData: !!parsedQuoteData.afterImageData,
                    hasBeforeAfterImageData: !!parsedQuoteData.beforeAfterImageData,
                    hasModelImageData: !!parsedQuoteData.modelImageData
                });
                
                // 最新の画像データを表示（サーバーデータより優先）
                if (parsedQuoteData.afterImageData) {
                    const afterImageElement = document.querySelector('img[alt="加工後プレビュー"]');
                    if (afterImageElement) {
                        afterImageElement.src = parsedQuoteData.afterImageData;
                        console.log('最新の加工後画像を表示しました（セッションデータ優先）');
                    }
                }
                
                if (parsedQuoteData.beforeAfterImageData) {
                    const beforeAfterImageElement = document.querySelector('img[alt="Before/After比較"]');
                    if (beforeAfterImageElement) {
                        beforeAfterImageElement.src = parsedQuoteData.beforeAfterImageData;
                        console.log('最新のBefore/After画像を表示しました（セッションデータ優先）');
                    }
                }
                
                // サーバーに最新データを送信
                fetch('{{ route("quote.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        afterImageData: parsedQuoteData.afterImageData,
                        beforeAfterImageData: parsedQuoteData.beforeAfterImageData,
                        modelImageData: parsedQuoteData.modelImageData
                    })
                }).catch(error => {
                    console.error('最新画像データの保存エラー:', error);
                });
                
            } catch (error) {
                console.error('見積データの解析エラー:', error);
            }
        }
    </script>
</body>
</html>
