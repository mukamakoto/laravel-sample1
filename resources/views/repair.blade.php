<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ジーンズリペア（4-3＋4-1 フル統合UI）</title>

  <!-- 必要ライブラリ（4-3/4-1共通） -->
  <script src="https://cdn.jsdelivr.net/npm/konva@9/konva.min.js"></script>
  <script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
  <script src="https://unpkg.com/three@0.160.0/examples/js/controls/OrbitControls.js"></script>

  <style>
    :root{
      --bg:#0d1117; --panel:#0b1220; --card:#0f172a; --line:#1f2937; --ink:#e5e7eb;
      --btn:#2563eb; --btn2:#0ea5e9; --accent:#22c55e;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0; background:var(--bg); color:var(--ink); font:14px/1.4 system-ui,-apple-system,"Hiragino Kaku Gothic ProN","Segoe UI",Roboto,sans-serif}

    /* ヘッダー（4-3由来） */
    header{
      display:flex; align-items:center; justify-content:space-between; gap:12px;
      padding:10px 14px; border-bottom:1px solid var(--line); background:#0b1220; position:sticky; top:0; z-index:5
    }
    header h1{margin:0; font-size:16px}
    .btn{appearance:none; border:1px solid var(--line); background:#111827; color:#fff; padding:8px 12px; border-radius:10px; cursor:pointer}
    .btn.primary{background:linear-gradient(135deg,var(--btn),var(--btn2)); border:0}

    /* レイアウト（4-3由来） */
    .layout{display:grid; grid-template-columns:minmax(520px,1fr) 380px; gap:12px; height:calc(100vh - 54px); padding:12px}
    @media (max-width:1100px){ .layout{grid-template-columns:1fr; grid-auto-rows:minmax(0,auto)} }

    /* 左：中央領域共通カード */
    .preview,.section-card{
      background:var(--panel); border:1px solid var(--line); border-radius:12px; padding:10px; margin-bottom:12px
    }
    .preview-top{display:flex; align-items:center; justify-content:space-between; gap:10px}

    .stage-wrap{position:relative; min-height:0; display:grid; place-items:center; overflow:hidden; border-radius:10px; border:1px solid var(--line); background:#0b1220; margin-top:8px}
    #mainStage{width:100%; height:100%}
    .thumbs{display:flex; gap:10px; align-items:center; margin-top:8px}
    .thumb{display:grid; place-items:center; width:120px; height:90px; border:1px solid var(--line); border-radius:8px; overflow:hidden; background:#0b1220}

    /* 右：サイドバー（4-3由来） */
    .sidebar{background:var(--panel); border:1px solid var(--line); border-radius:12px; display:flex; flex-direction:column; min-height:0}
    .pane{border-top:1px solid var(--line)}
    .pane:first-child{border-top:0}
    .pane summary{cursor:pointer; padding:12px 14px; list-style:none; font-weight:600}
    .pane summary::-webkit-details-marker{display:none}
    .pane[open] summary{background:#0f172a; border-bottom:1px solid var(--line); border-radius:12px 12px 0 0}
    .pane .content{padding:10px 14px; display:grid; gap:8px}
    .pane summary::after{content:'▾'; float:right; opacity:.7}
    .pane[open] summary::after{content:'▴'}

    .toolbar{display:flex; gap:8px; flex-wrap:wrap; align-items:center}
    input[type="file"], select, input[type="number"], input[type="text"], input[type="email"], textarea{
      background:#0b1220; color:#fff; border:1px solid var(--line); border-radius:10px; padding:8px
    }
    input[type="range"]{width:180px}
    .badge{display:inline-block; padding:4px 8px; border-radius:999px; background:#0b1220; border:1px solid var(--line); font-size:12px}
    .gallery{display:flex; gap:8px; flex-wrap:wrap}
    .gallery img{width:64px; height:64px; object-fit:contain; background:#fff; border-radius:8px; border:1px solid #334155; cursor:grab}
    .gallery img.sticker{width:100px; height:auto; margin:5px; cursor:grab; border:1px solid #ccc; background:#fff; border-radius:6px}
    .stack{display:flex; gap:8px; flex-wrap:wrap; align-items:center}
    .note{opacity:.8; font-size:12px}
    .mono{font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace}
    .sb-scroll{overflow:auto; padding-bottom:10px}

    /* 4-1: セクション用の追加スタイル */
    .wrap-grid{display:grid; gap:14px}
    .cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
    @media (max-width:980px){.cols-2{grid-template-columns:1fr}}
    .stage{background:#0b1220; border:1px solid var(--line); border-radius:12px; min-height:360px; display:grid; place-items:center; overflow:hidden; position:relative}
    .list{border:1px solid var(--line); border-radius:10px; background:#0b1220; padding:8px; min-width:240px; max-height:200px; overflow:auto}
    .list-item{display:flex; align-items:center; justify-content:space-between; padding:6px 8px; border-bottom:1px solid #0f172a}
    .list-item:last-child{border-bottom:0}
    #threeContainer{height:440px; background:#0b1220; border:1px solid var(--line); border-radius:12px; overflow:hidden}
    .sec-title{display:flex; align-items:center; justify-content:space-between; gap:10px}
    .muted{opacity:.8; font-size:12px}
    .pill{padding:6px 10px; border-radius:999px; background:#0b1220; border:1px dashed #334155}
    .val{font-variant-numeric:tabular-nums; opacity:.85}
  </style>
</head>
<body>
  <!-- ヘッダー：アップロード、色変更、保存機能 -->
  <header>
    <h1>ジーンズリペア（統合フルUI）</h1>
    <div class="toolbar" style="gap:16px">
      <div style="flex:1"></div>
    </div>
  </header>

  <main class="layout">
    <!-- 中央エリア（既存プレビュー＋4-1の4セクション切替表示） -->
    <div id="centerArea">
      <!-- 既存：4-3のプレビュー（UI保持。必要に応じて簡易動作） -->
      <section class="preview" id="previewMain">
        <div class="preview-top">
          <div class="stack">
            <span class="badge mono" id="imgInfo">-</span>
            <label class="stack"><input type="checkbox" id="whiteBG" /> 白背景で保存</label>
          </div>
          <div class="stack">
            <!-- 色変更ボタン -->
            <button class="btn" data-color="black">Blue→Black</button>
            <button class="btn" data-color="green">Blue→Green</button>
            <button class="btn" data-color="yellow">Blue→Yellow</button>
            <button class="btn" id="resetColor">色リセット</button>
          </div>
        </div>
        <div class="stack" style="margin-top:6px; justify-content:space-between">
          <label class="stack"><input type="checkbox" id="cmpEnable" checked /> Before/After比較</label>
          <label>スライダー <input type="range" id="cmpRange" min="0" max="1" step="0.01" value="0.5" /></label>
        </div>
        <div class="stage-wrap" id="stageWrap">
          <!-- メインステージ：商品デザインのAfterを表示 -->
          <div id="mainStage"></div>
          <div
            id="dropHint"
            style="position:absolute;inset:0;display:grid;place-items:center;border:2px dashed #334155;border-radius:10px;color:#94a3b8"
          >
            <div>
              <div style="text-align:center; font-weight:600; margin-bottom:6px">ここに画像をドラッグ＆ドロップ</div>
              <div style="text-align:center">または上部の「画像を選択」をクリック</div>
            </div>
          </div>
        </div>
        <div class="thumbs">
          <div class="thumb"><canvas id="beforeThumb" width="120" height="90"></canvas></div>
          <span class="note">左: Beforeサムネイル（常時表示） / 右: Afterプレビュー</span>
        </div>
      </section>

      <!-- ========= 商品デザイン・染色・VR・見積の4セクション ========= -->

      <!-- 商品デザイン（Before/After + ステッカー + 調整 + 抽出） -->
      <section id="design" class="section-card" style="display:none">
        <div class="sec-title">
          <h2>染色＆デザイン</h2>
          <span class="muted">Before / After 比較・ステッカー調整・色抽出</span>
        </div>

        <!-- 使用方法 -->
        <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
          <h4 style="margin: 0 0 10px 0; color: #22c55e;">使用方法</h4>
          <ol style="margin: 0; padding-left: 20px; color: #e2e8f0; line-height: 1.6;">
            <li>ジーンズ写真をアップロード → Before/Afterプレビューが表示されます</li>
            <li>色変更ボタンでジーンズの色を変更（Blue→Black/Green/Yellow）</li>
            <li>ステッカーをドラッグ＆ドロップで配置（穴、シワ、リペア布など）</li>
            <li>ステッカーの位置・サイズ・透明度を調整</li>
            <li>「After PNG保存」で加工後の画像を保存</li>
          </ol>
          <div style="margin-top: 10px; padding: 8px; background: rgba(34, 197, 94, 0.2); border-radius: 4px; font-size: 13px; color: #22c55e;">
            <strong>注意:</strong> 保存した画像は「VR試着」セクションで使用できます。
          </div>
        </div>

        <div class="toolbar" style="margin:6px 0 12px">
          <label>ジーンズ写真をアップロード <input type="file" id="uploadDesign" accept="image/*"></label>
          <span class="pill">ドラッグ＆ドロップでも配置できます</span>
          <span class="badge mono" id="beforeInfo">-</span>
        </div>

        <div class="wrap-grid cols-2">
          <div class="section-card">
            <div class="sec-title">
              <h3>Before</h3>
            </div>
            <div id="before" class="stage"></div>
          </div>
          <div class="section-card">
            <div class="sec-title">
              <h3>After</h3>
              <div class="stack">
                <button class="btn" id="btnSaveAfter">After PNG保存</button>
                <button class="btn" id="btnSaveCompare">Before+After 結合保存</button>
                <label class="stack" style="align-items:center; gap:6px">
                  <input type="checkbox" id="whiteBGDesign" /> 白背景で保存
                </label>
              </div>
            </div>
            <div id="after" class="stage"></div>
          </div>
        </div>

        <div class="section-card">
          <h3 style="margin-bottom:8px">色変更（After画像に適用）</h3>
          <div class="toolbar">
            <button class="btn" onclick="applyColor('black')">ブルー→ブラック</button>
            <button class="btn" onclick="applyColor('green')">ブルー→グリーン</button>
            <button class="btn" onclick="applyColor('yellow')">ブルー→イエロー</button>
            <button class="btn" onclick="resetColor()">リセット</button>
          </div>
        </div>

        <div class="wrap-grid cols-2">
          <div class="section-card">
          <h3>リペア素材ギャラリー（クリック / ドラッグして After にドロップ）</h3>
            <div class="gallery" id="stickerGallery">
              <!-- 素材は環境に応じて差し替え -->
            
            <img src="{{ asset('/images/hole.png') }}" alt="hole" class="sticker" />
            <img src="{{ asset('/images/wrinkle.png') }}" alt="wrinkle" class="sticker" />
            <img src="{{ asset('/images/patch.png') }}" alt="patch" class="sticker" />
            
            </div>
          <p class="muted">※ クリックまたはドラッグ&ドロップで配置。配置後はハンドルで拡大縮小・回転できます。</p>
          </div>
          <div class="section-card">
            <h3>配置済みステッカー管理</h3>
            
            <!-- リアルタイムカウンター表示 -->
            <div class="section-card" style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; margin-bottom: 15px;">
              <h4 style="margin: 0 0 10px 0; color: #22c55e;">加工内容カウント</h4>
              <div class="stack" style="gap: 15px; font-size: 14px;">
                <span>カラー: <strong id="colorCount" style="background: #333; padding: 2px 6px; border-radius: 3px;">0</strong></span>
                <span>穴: <strong id="holeCount" style="background: #333; padding: 2px 6px; border-radius: 3px;">0</strong></span>
                <span>シワ: <strong id="wrinkleCount" style="background: #333; padding: 2px 6px; border-radius: 3px;">0</strong></span>
                <span>リペア布: <strong id="patchCount" style="background: #333; padding: 2px 6px; border-radius: 3px;">0</strong></span>
              </div>
              <div style="margin-top: 10px; font-size: 12px; color: #666;">
                <span>合計: <strong id="totalCount" style="background: #333; padding: 2px 6px; border-radius: 3px; color: #22c55e;">0</strong>個の加工</span>
              </div>
              <div style="margin-top: 10px; display: none;">
                <button class="btn" onclick="debugStickerData()" style="padding: 4px 8px; font-size: 11px; margin-right: 5px;">デバッグ情報</button>
                <button class="btn" onclick="forceUpdateCounters()" style="padding: 4px 8px; font-size: 11px; margin-right: 5px;">強制更新</button>
                <button class="btn" onclick="testColorChange()" style="padding: 4px 8px; font-size: 11px; margin-right: 5px;">色変更テスト</button>
                <button class="btn" onclick="testStickerAdd()" style="padding: 4px 8px; font-size: 11px; margin-right: 5px;">ステッカーテスト</button>
                <button class="btn" onclick="directDOMTest()" style="padding: 4px 8px; font-size: 11px; margin-right: 5px;">直接DOM更新</button>
                <button class="btn" onclick="setTestValues()" style="padding: 4px 8px; font-size: 11px;">テスト値設定</button>
              </div>
            </div>
            
            <div class="toolbar">
              <button class="btn" id="btnBringF">最前面へ</button>
              <button class="btn" id="btnSendB">最背面へ</button>
              <button class="btn" id="btnDelete">選択を削除</button>
            </div>
            <div class="list" id="stickerList"></div>
            <p class="muted">クリックで選択切替。Afterの空白クリックで選択解除。</p>
          </div>
        </div>

        <div class="section-card">
          <h3>ステッカーの馴染ませ調整</h3>
          <div class="stack" style="align-items:center">
            <label>不透明度 <input id="stOpacity" type="range" min="0" max="1" step="0.01" value="0.95" /></label>
            <label>ブレンド
              <select id="stBlend">
                <option value="source-over">通常</option>
                <option value="multiply">乗算</option>
                <option value="overlay">オーバーレイ</option>
                <option value="screen">スクリーン</option>
                <option value="soft-light">ソフトライト</option>
              </select>
            </label>
            <label>色相(H) <input id="stHue" type="range" min="-180" max="180" step="1" value="0" /></label>
            <label>彩度(S) <input id="stSat" type="range" min="-1" max="1" step="0.01" value="0" /></label>
            <label>明度(V) <input id="stVal" type="range" min="-1" max="1" step="0.01" value="0" /></label>
            <label>ぼかし <input id="stBlur" type="range" min="0" max="12" step="0.1" value="0" /></label>
            <button class="btn" id="stReset">調整リセット</button>
            <button class="btn" id="stFinish">調整終了</button>
          </div>
        </div>

        <div class="section-card" style="display: none;">
          <h3>染色パターン</h3>
          <div class="stack" style="align-items:center">
              <label>パターン
                <select id="route">
                  <option value="black">Blue → Black</option>
                  <option value="khaki">Blue → Khaki</option>
                  <option value="brown">Blue → Brown</option>
                </select>
              </label>
              <label>染色強度 <input id="dyeStrength" type="range" min="0" max="1" step="0.01" value="0.55" /></label>
              <label>名産地
                <select id="localePreset">
                  <option value="awa">阿波藍</option>
                  <option value="kojima">児島</option>
                  <option value="kurume">久留米</option>
                  <option value="arimatsu">有松絞</option>
                  <option value="ryukyu">琉球藍</option>
                </select>
              </label>
              <label>プリセット強度 <input id="presetStrength" type="range" min="0" max="1" step="0.01" value="0.40" /></label>
            <button class="btn" id="exportDye">染色後PNG保存</button>
          </div>
        </div>
      </section>


      <!-- VR試着 -->
      <section id="vr" class="section-card" style="display:none; position: relative;">
        <!-- セクションタイトル（左上配置） -->
        <div class="sec-title" style="position: absolute; top: 20px; left: 20px; z-index: 1000; background: rgba(11, 18, 32, 0.9); padding: 10px 15px; border-radius: 8px; border: 1px solid var(--line);">
          <h2 style="margin: 0; color: var(--accent);">VR試着</h2>
          <span class="muted" style="font-size: 12px; color: var(--text2);">3D空間でのジーンズ試着プレビュー</span>
        </div>
        
        <!-- リペア画面に戻るボタン（右上配置） -->
        <div style="position: absolute; top: 20px; right: 20px; z-index: 1000;">
          <button id="backToRepair" class="btn" style="background: #1a1a2e; border: 1px solid #2a2a3e; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
            <span style="font-size: 16px;">←</span>
            <span>リペア画面に戻る</span>
          </button>
        </div>
        
        <style>
          #backToRepair:hover {
            background: #2a2a3e !important;
            border-color: #3a3a4e !important;
            transform: translateX(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.4) !important;
          }
          
          .sec-title {
            transition: all 0.3s ease;
          }
          
          .sec-title:hover {
            background: rgba(11, 18, 32, 0.95) !important;
            transform: translateX(2px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
          }
        </style>
        
        <div class="section-card" style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; margin-bottom: 15px; margin-top: 80px;">
          <h4 style="margin: 0 0 10px 0; color: #22c55e;">使用方法</h4>
          <div style="font-size: 14px; line-height: 1.8; padding: 5px 0;">
            <p style="margin: 0 0 12px 0; padding: 0;"><strong>1.</strong> 全身画像をアップロード（人物の写真）→ プレビューが表示されます</p>
            <p style="margin: 0 0 12px 0; padding: 0;"><strong>2.</strong> 「染色＆デザイン」セクションでジーンズを加工し「After PNG保存」を実行</p>
            <p style="margin: 0 0 12px 0; padding: 0;"><strong>3.</strong> 「画像を合成」ボタンで最新の加工済みジーンズ画像を合成</p>
            <p style="margin: 0 0 12px 0; padding: 0;"><strong>4.</strong> スライダーで位置・サイズ・透明度をリアルタイム調整</p>
            <p style="margin: 0; padding: 0;"><strong>5.</strong> 「合成画像をダウンロード」で試着画像を保存</p>
          </div>
          <div style="font-size: 12px; color: var(--text2); margin-top: 15px; padding: 10px; background: rgba(0,0,0,0.2); border-radius: 4px; line-height: 1.5;">
            <strong>注意:</strong> 合成には最新の画像データが使用されます。「染色＆デザイン」セクションで加工後、「After PNG保存」を実行してから合成してください。
          </div>
        </div>
        <div class="wrap-grid cols-2">
          <div class="section-card">
            <div class="stack" style="align-items:center">
              <label>全身画像アップロード <input id="modelUpload" type="file" accept="image/*" /></label>
              <button class="btn" id="loadJeansFromDye">着色後ジーンズを読み込む（なければ加工後）</button>
              <button class="btn" id="exportVR">現在ビューをPNG保存</button>
            </div>
            
            <!-- 全身画像プレビュー -->
            <div id="modelPreview" style="display: none; margin-bottom: 15px;">
              <h4 style="margin: 0 0 10px 0; color: var(--accent);">アップロードした画像</h4>
              <div style="background: var(--card); border: 1px solid var(--line); border-radius: 8px; padding: 15px; text-align: center;">
                <img id="modelPreviewImg" style="max-width: 100%; max-height: 300px; height: auto; border-radius: 6px; margin-bottom: 10px; border: 1px solid var(--line);" />
                <div id="modelInfo" style="font-size: 12px; color: var(--text2); text-align: center; background: var(--panel); padding: 8px; border-radius: 4px;"></div>
              </div>
            </div>
            
            <!-- ジーンズ画像プレビュー -->
            <div id="jeansPreview" style="display: none; margin-bottom: 15px;">
              <h4 style="margin: 0 0 10px 0; color: var(--accent);">読み込んだジーンズ画像</h4>
              <div style="background: var(--card); border: 1px solid var(--line); border-radius: 8px; padding: 15px; text-align: center;">
                <img id="jeansPreviewImg" style="max-width: 100%; max-height: 200px; height: auto; border-radius: 6px; margin-bottom: 10px; border: 1px solid var(--line);" />
                <div id="jeansInfo" style="font-size: 12px; color: var(--text2); text-align: center; background: var(--panel); padding: 8px; border-radius: 4px;"></div>
              </div>
            </div>
            
            <div id="threeContainer"></div>
          </div>
          <div class="section-card">
            <h3>合成パラメータ</h3>
            <div class="stack" style="align-items:center">
              <label>位置X <input id="jx" type="range" min="-1" max="1" step="0.01" value="0" /></label>
              <label>位置Y <input id="jy" type="range" min="-1" max="1" step="0.01" value="-0.1" /></label>
              <label>スケール <input id="js" type="range" min="0.2" max="2" step="0.01" value="0.8" /></label>
              <label>透明度 <input id="jo" type="range" min="0" max="1" step="0.01" value="1" /></label>
              <label>合成モード 
                <select id="blendMode">
                  <option value="normal">通常</option>
                  <option value="multiply">乗算</option>
                  <option value="screen">スクリーン</option>
                  <option value="overlay">オーバーレイ</option>
                  <option value="soft-light">ソフトライト</option>
                </select>
              </label>
              <button class="btn" id="compositeImages">画像を合成</button>
              <span class="muted">※ 縦横比は自動維持</span>
            </div>
            
            <!-- 合成結果表示エリア（画像を合成ボタン下） -->
            <div style="margin-top: 20px; min-height: 400px; background: #1a1a2e; border: 1px solid #2a2a3e; border-radius: 8px; padding: 20px; text-align: center; display: flex; flex-direction: column; justify-content: center;">
              <h3 style="color: white; margin-bottom: 15px; font-size: 18px;">合成結果</h3>
              <div id="compositeResult" style="display: none;">
                <canvas id="compositeCanvas" style="max-width: 100%; max-height: 350px; height: auto; border-radius: 6px; border: 1px solid #2a2a3e; background: #2a2a3e;"></canvas>
                <div style="margin-top: 15px;">
                  <button class="btn" id="downloadComposite" style="background: #2a2a3e; color: white; border: 1px solid #3a3a4e; padding: 10px 20px; border-radius: 6px; font-size: 14px; cursor: pointer; transition: background 0.2s;">合成画像をダウンロード</button>
          </div>
        </div>
           <div id="compositeMessage" style="text-align: center; color: #888; padding: 40px;">
             <div>
               <p style="margin: 0; font-size: 14px;">全身画像をアップロードし、</p>
               <p style="margin: 5px 0 0 0; font-size: 14px;">「染色＆デザイン」で加工後「After PNG保存」を実行してから</p>
               <p style="margin: 5px 0 0 0; font-size: 14px;">「画像を合成」ボタンをクリックしてください</p>
        </div>
           </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ========= セクション統合ここまで ========= -->
    </div>

    <!-- 右サイドバー（見出し→中央切替） -->
    <aside class="sidebar sb-scroll">
      <!-- 見出しパネル（押すと中央で該当セクションを表示） -->
      <details class="pane">
        <summary data-show="design">染色＆デザイン</summary>
        <div class="content">
          <!-- ボタンを削除 -->
        </div>
      </details>
      <details class="pane">
        <summary data-show="vr">VR試着</summary>
        <div class="content">
          <!-- ボタンを削除 -->
        </div>
      </details>
      <details class="pane">
        <summary id="quoteSummary">見積依頼</summary>
      </details>
    </aside>
  </main>

  <script>
    // ========== 最初に重要な変数を初期化 ==========
    
    // 変更箇所の追跡（最優先で初期化）
    let changeTracker = {
      colorChange: false,
      holes: 0,
      wrinkles: 0,
      patches: 0
    };
    
    // グローバルに変数を宣言（他の関数からアクセス可能にする）
    window.changeTracker = changeTracker;
    
    console.log('changeTracker最優先初期化完了:', changeTracker);
    
    // ========== グローバル関数を最初に定義 ==========
    
    // テスト値設定
    window.setTestValues = function() {
      console.log('=== テスト値設定 ===');
      console.log('changeTracker設定前:', window.changeTracker);
      
      // changeTrackerに直接値を設定
      window.changeTracker.colorChange = true;
      window.changeTracker.holes = 2;
      window.changeTracker.wrinkles = 3;
      window.changeTracker.patches = 1;
      
      console.log('changeTracker設定後:', window.changeTracker);
      
      // カウンターを更新
      if (typeof window.updateVisualCounters === 'function') {
        window.updateVisualCounters();
      } else {
        console.warn('updateVisualCounters関数がまだ定義されていません');
      }
      
      alert('テスト値を設定しました（カラー:1, 穴:2, シワ:3, リペア布:1）');
    };
    
    // 直接DOM更新テスト
    window.directDOMTest = function() {
      console.log('=== 直接DOM更新テスト ===');
      console.log('changeTracker状態:', window.changeTracker);
      
      // 現在のchangeTrackerの値を使用
      const colorCount = window.changeTracker.colorChange ? 1 : 0;
      const holeCount = window.changeTracker.holes || 0;
      const wrinkleCount = window.changeTracker.wrinkles || 0;
      const patchCount = window.changeTracker.patches || 0;
      const totalCount = colorCount + holeCount + wrinkleCount + patchCount;
      
      console.log('表示する数値:', { colorCount, holeCount, wrinkleCount, patchCount, totalCount });
      
      // DOM要素を直接取得して更新
      const testElements = [
        { id: 'colorCount', value: colorCount },
        { id: 'holeCount', value: holeCount },
        { id: 'wrinkleCount', value: wrinkleCount },
        { id: 'patchCount', value: patchCount },
        { id: 'totalCount', value: totalCount }
      ];
      
      testElements.forEach(({ id, value }) => {
        const element = document.getElementById(id);
        if (element) {
          element.textContent = value;
          // 値に応じて背景色を設定
          if (value > 0) {
            element.style.backgroundColor = '#22c55e';
            element.style.color = 'white';
          } else {
            element.style.backgroundColor = '#333';
            element.style.color = '#e5e7eb';
          }
          element.style.padding = '2px 6px';
          element.style.borderRadius = '3px';
          console.log(`${id} を ${value} に直接更新しました`);
        } else {
          console.error(`${id} 要素が見つかりません`);
        }
      });
      
      // 見積データをsessionStorageに保存
      const quoteData = {
        changes: {
          color: colorCount,
          hole: holeCount,
          wrinkle: wrinkleCount,
          patch: patchCount
        },
        subtotal: (colorCount * 15000) + (holeCount * 5000) + (wrinkleCount * 4000) + (patchCount * 3000),
        tax: 0,
        total: 0,
        timestamp: new Date().toISOString()
      };
      
      // 税金と合計を計算
      quoteData.tax = Math.floor(quoteData.subtotal * 0.1);
      quoteData.total = quoteData.subtotal + quoteData.tax;
      
      // sessionStorageに保存
      sessionStorage.setItem('quoteData', JSON.stringify(quoteData));
      console.log('見積データをsessionStorageに保存:', quoteData);
      
      alert('現在の実際の数値でDOM更新しました。\n見積データも保存されました。\n\n数値を確認してください。');
    };
    
    // その他のグローバル関数も定義
    window.debugStickerData = function() {
      console.log('=== ステッカーデバッグ情報 ===');
      console.log('changeTracker:', window.changeTracker);
      alert('デバッグ情報をコンソールに出力しました。F12キーを押してコンソールタブを確認してください。');
    };
    
    window.forceUpdateCounters = function() {
      console.log('=== カウンター強制更新 ===');
      console.log('現在のchangeTracker:', window.changeTracker);
      
      if (typeof updateChangeTracker === 'function') {
        updateChangeTracker();
      }
      
      if (typeof window.updateVisualCounters === 'function') {
        window.updateVisualCounters();
      }
      
      alert('カウンターを強制更新しました。コンソールで詳細を確認してください。');
    };
    
    window.testColorChange = function() {
      console.log('=== 色変更テスト ===');
      
      window.changeTracker.colorChange = true;
      console.log('changeTracker.colorChange を true に設定');
      
      if (typeof window.updateVisualCounters === 'function') {
        window.updateVisualCounters();
      }
      
      alert('色変更テストを実行しました。カラーカウントが1になっているか確認してください。');
    };
    
    window.testStickerAdd = function() {
      console.log('=== ステッカー追加テスト ===');
      
      window.changeTracker.holes = 1;
      window.changeTracker.wrinkles = 1;
      window.changeTracker.patches = 1;
      console.log('ステッカーカウントを設定:', window.changeTracker);
      
      if (typeof window.updateVisualCounters === 'function') {
        window.updateVisualCounters();
      }
      
      alert('ステッカーテストを実行しました。各カウントが1になっているか確認してください。');
    };
    
    // ========== メイン処理開始 ==========
    /* ============================
       セクション切替（サイドバー）
    ============================ */
    const centerSections = ["previewMain","design","vr","quote"];
    
    // VR試着用の変数を先に宣言
    let renderer, scene, camera, controls, modelMesh, jeansMesh;
    function showSection(id){
      console.log('showSection called with id:', id);
      centerSections.forEach(secId=>{
        const el = document.getElementById(secId);
        if(el) {
          el.style.display = (secId===id) ? "block" : "none";
          console.log(`Section ${secId}: display = ${el.style.display}`);
        } else {
          console.log(`Section ${secId}: element not found`);
        }
      });
      
      // VR試着セクションが表示された時にThree.jsを初期化
      if(id === 'vr' && !renderer) {
        setTimeout(() => {
          initThree();
        }, 100);
      }
      
      window.scrollTo({top:0, behavior:"smooth"});
    }
    document.querySelectorAll("[data-show]").forEach(btn=>{
      btn.addEventListener("click", ()=>{
        const targetId = btn.getAttribute("data-show");
        console.log('Button clicked, targetId:', targetId);
        showSection(targetId);
      });
    });
    // 初期は染色＆デザイン表示
    showSection("design");
    
    // ページ読み込み完了後の確認
    window.addEventListener('load', () => {
      const btnSaveAfter = document.getElementById('btnSaveAfter');
      
      if (!btnSaveAfter) {
        alert('エラー: 保存ボタンが正しく読み込まれていません。\n\nページを再読み込みしてください。');
      }
      
      // VR試着のプレビュー機能の初期化確認
      const modelUpload = document.getElementById('modelUpload');
      const modelPreview = document.getElementById('modelPreview');
      const modelPreviewImg = document.getElementById('modelPreviewImg');
      
      console.log('VR試着プレビュー機能の初期化確認:', {
        modelUpload: !!modelUpload,
        modelPreview: !!modelPreview,
        modelPreviewImg: !!modelPreviewImg
      });
      
      if (!modelUpload) {
        console.error('modelUpload要素が見つかりません');
      }
      if (!modelPreview) {
        console.error('modelPreview要素が見つかりません');
      }
      if (!modelPreviewImg) {
        console.error('modelPreviewImg要素が見つかりません');
      }
    });

    /* ===============================================
       商品デザイン・染色・VR・見積の機能
    =============================================== */

    /* --- 共通ユーティリティ --- */
    function $(id){ return document.getElementById(id); }
    function downloadDataURL(dataURL, filename){ 
      try {
        // より確実なダウンロード実装
        const a = document.createElement('a');
        a.href = dataURL;
        a.download = filename;
        a.style.display = 'none';
        
        // DOMに追加
        document.body.appendChild(a);
        
        // ユーザー操作として認識されるよう、少し遅延してからクリック
        setTimeout(() => {
          // クリックイベントを手動で発火
          const clickEvent = new MouseEvent('click', {
            view: window,
            bubbles: true,
            cancelable: true
          });
          a.dispatchEvent(clickEvent);
          
          // リンクをクリック
          a.click();
          
          // 少し遅延してから削除
          setTimeout(() => {
            if (document.body.contains(a)) {
              document.body.removeChild(a);
            }
          }, 1000);
          
          // 成功メッセージを表示
          alert(`ファイルの保存ダイアログが表示されました！\n\nファイル名: ${filename}\n保存場所を選択して保存してください。`);
        }, 100);
        
      } catch (error) {
        alert(`ファイルの保存に失敗しました。\n\nブラウザの設定を確認してください:\n1. ダウンロードが許可されているか\n2. ポップアップがブロックされていないか\n\nエラー: ${error.message}`);
      }
    }
    function loadImage(src){ 
      return new Promise(r=>{ 
        const im=new Image(); 
        im.crossOrigin='anonymous'; 
        im.onload=()=>{
          // 元画像のアスペクト比を保持するための処理
          const aspectRatio = im.width / im.height;
          console.log(`元画像読み込み完了: ${im.width}x${im.height} (アスペクト比: ${aspectRatio.toFixed(3)})`);
          console.log(`このアスペクト比を完全に保持して表示します`);
          r(im); 
        }; 
        im.src=src; 
      }); 
    }
    function fitToStage(stage, node){
      const W = stage.width(), H = stage.height();
      const iw = node.image().width, ih = node.image().height;
      
      // 元画像のアスペクト比を完全に保持
      const imageAspect = iw / ih;
      
      // ステージ内に収まる最大サイズを計算（アスペクト比を保持）
      const maxWidth = W;
      const maxHeight = H;
      
      let newWidth, newHeight;
      
      // 元画像のアスペクト比を維持したまま、ステージ内に収まる最大サイズを計算
      if (iw > ih) {
        // 横長画像の場合：幅を基準にする
        newWidth = Math.min(iw, maxWidth);
        newHeight = newWidth / imageAspect;
        
        // 高さがステージを超える場合は高さを基準に再計算
        if (newHeight > maxHeight) {
          newHeight = maxHeight;
          newWidth = newHeight * imageAspect;
        }
      } else {
        // 縦長画像の場合：高さを基準にする
        newHeight = Math.min(ih, maxHeight);
        newWidth = newHeight * imageAspect;
        
        // 幅がステージを超える場合は幅を基準に再計算
        if (newWidth > maxWidth) {
          newWidth = maxWidth;
          newHeight = newWidth / imageAspect;
        }
      }
      
      // 元画像のアスペクト比を完全に保持してサイズを設定
      node.width(newWidth);
      node.height(newHeight);
      node.scale({x:1, y:1}); // スケールを1にリセット
      
      // 中央に配置
      node.x((W - newWidth) / 2);
      node.y((H - newHeight) / 2);
      
      // デバッグ情報を出力
      console.log(`fitToStage: 元画像 ${iw}x${ih} (アスペクト比: ${imageAspect.toFixed(3)}) → ステージ ${W}x${H} → 新サイズ ${newWidth.toFixed(0)}x${newHeight.toFixed(0)} (アスペクト比: ${(newWidth/newHeight).toFixed(3)})`);
    }

    /* =========================================================
       商品デザイン（Before/After + ステッカー + 調整 + 抽出）
    ========================================================= */
    const stageBefore = new Konva.Stage({container:'before', width:520, height:520});
    const stageAfter  = new Konva.Stage({container:'after',  width:520, height:520});
    const beforeL = new Konva.Layer(); stageBefore.add(beforeL);
    const afterBaseL = new Konva.Layer(), afterTintL = new Konva.Layer(), afterOverL = new Konva.Layer();
    stageAfter.add(afterBaseL, afterTintL, afterOverL);

    const tr = new Konva.Transformer({rotateEnabled:true, enabledAnchors:['top-left','top-right','bottom-left','bottom-right']});
    afterOverL.add(tr);

    let baseBefore=null, baseAfter=null, tintRect=null;
    let activeOverlay=null;
    let stickerSeq=0;
    const stickerIndex = new Map();
    let selectedSticker = null;

    // ヘッダーと商品デザインのアップロードを共用
    const uploads = [ $("upload"), $("uploadDesign") ].filter(Boolean);
    uploads.forEach(input=>{
      input.addEventListener('change', async (ev)=>{
        const file = ev.target.files?.[0]; if(!file) return;
        await handleImageFile(file);
      });
    });

    // ドラッグ&ドロップ（メインステージとAfterステージで受け付け）
    const stageWrap = $("stageWrap");
    if(stageWrap){
      stageWrap.addEventListener("dragover", e=>{ e.preventDefault(); });
      stageWrap.addEventListener("drop", async e=>{
        e.preventDefault();
        const file = e.dataTransfer?.files?.[0];
        if(file && file.type.startsWith("image/")){
          await handleImageFile(file);
        }
      });
    }
    async function handleImageFile(file){
      const url = URL.createObjectURL(file);
      const img = await loadImage(url);

      // Before
      beforeL.destroyChildren();
      baseBefore = new Konva.Image({image:img});
      fitToStage(stageBefore, baseBefore);
      beforeL.add(baseBefore); 
      stageBefore.batchDraw();
      $("beforeInfo").textContent = `${img.width}x${img.height}`;
      $("imgInfo").textContent = `${img.width}x${img.height}`; // ヘッダーバッジにも反映
      
      // 加工前のジーンズデータをセッションストレージに保存（After処理の前に実行）
      setTimeout(() => {
        const beforeDataURL = stageBefore.toDataURL('image/png');
        sessionStorage.setItem('beforeImageData', beforeDataURL);
        console.log('加工前のジーンズデータをセッションストレージに保存しました');
      }, 100);

      // After
      afterBaseL.destroyChildren(); 
      afterTintL.destroyChildren(); 
      afterOverL.children?.forEach(()=>{});
      baseAfter = new Konva.Image({image:img});
      fitToStage(stageAfter, baseAfter);
      baseAfter.cache();
      afterBaseL.add(baseAfter); 
      stageAfter.batchDraw();
      
      // 染色グループを初期化
      initDyeGroup();

      // ティント矩形
      setupTintRect();

      // メインステージのドロップヒントを隠す
      const hint = $("dropHint"); if(hint) hint.style.display="none";

      // サムネイルを更新
      try{
        const c = $("beforeThumb");
        const ctx = c.getContext('2d');
        // サムネ用縮小描画
        const scale = Math.min(c.width/img.width, c.height/img.height);
        const dw = img.width*scale, dh = img.height*scale;
        ctx.clearRect(0,0,c.width,c.height);
        ctx.drawImage(img, (c.width-dw)/2, (c.height-dh)/2, dw, dh);
      }catch(e){}
    }

    // ステッカーギャラリー（商品デザイン内）- repair.htmlの完全移植版
    document.querySelectorAll('#stickerGallery img.sticker').forEach(img=>{
      img.addEventListener('click', ()=> addSticker(img.src));
      img.addEventListener('dragstart', (e)=>{ e.dataTransfer.setData('text/plain', img.src); });
    });
    const afterContainer = document.getElementById('after');
    afterContainer.addEventListener('dragover', e => {
      e.preventDefault();
      // ドラッグ中の視覚的フィードバック
      afterContainer.style.border = '2px dashed #22c55e';
      afterContainer.style.backgroundColor = 'rgba(34, 197, 94, 0.1)';
      
      // マウス位置にカーソルを表示
      afterContainer.style.cursor = 'copy';
    });
    afterContainer.addEventListener('dragleave', e => {
      // ドラッグが離れた時の視覚的フィードバックをリセット
      afterContainer.style.border = '';
      afterContainer.style.backgroundColor = '';
      afterContainer.style.cursor = '';
    });
    afterContainer.addEventListener('drop', (e)=>{
      e.preventDefault();
      // ドロップ時の視覚的フィードバックをリセット
      afterContainer.style.border = '';
      afterContainer.style.backgroundColor = '';
      afterContainer.style.cursor = '';
      
      const src = e.dataTransfer.getData('text/plain');
      if (!src) return;
      
      // より正確な座標を取得
      const rect = afterContainer.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      // ステージの座標系に変換
      const stageX = (x / rect.width) * stageAfter.width();
      const stageY = (y / rect.height) * stageAfter.height();
      
      // ジーンズ画像内かどうかチェック
      const inside = baseAfter && 
        stageX >= baseAfter.x() && 
        stageX <= baseAfter.x() + baseAfter.width() && 
        stageY >= baseAfter.y() && 
        stageY <= baseAfter.y() + baseAfter.height();
      
      if (inside) {
        // ジーンズ画像内の場合は正確な位置に配置
        addStickerAt(src, stageX, stageY);
      } else {
        // ジーンズ画像外の場合はジーンズの中央に配置
        if (baseAfter) {
          const centerX = baseAfter.x() + baseAfter.width() / 2;
          const centerY = baseAfter.y() + baseAfter.height() / 2;
          addStickerAt(src, centerX, centerY);
        } else {
          addStickerAt(src, stageX, stageY);
        }
      }
    });

    function addSticker(src){ 
      // ジーンズ画像の中央に配置
      if (baseAfter) {
        const centerX = baseAfter.x() + baseAfter.width() / 2;
        const centerY = baseAfter.y() + baseAfter.height() / 2;
        addStickerAt(src, centerX, centerY);
      } else {
        addStickerAt(src, stageAfter.width()/2, stageAfter.height()/2);
      }
    }
    function addStickerAt(src, x, y){
      let imgObj = new window.Image();
      imgObj.onload = function(){
        // ステッカーのサイズ（80x80px）
        const stickerSize = 80;
        const halfSize = stickerSize / 2;
        
        // ステッカーに一意のIDを付与
        stickerSeq++;
        const stickerId = stickerSeq;
        
        const sticker = new Konva.Image({
          image: imgObj, 
          x: x - halfSize, // 中央に配置するため半分のサイズを引く
          y: y - halfSize, 
          width: stickerSize, 
          height: stickerSize,
          draggable: true, 
          opacity: 0.95, 
          globalCompositeOperation: 'multiply',
          // ステッカーにIDを付与して管理しやすくする
          id: 'sticker_' + stickerId,
          // フィルター用のプロパティを初期化
          hue: 0,
          saturation: 0,
          value: 0,
          blurRadius: 0
        });
        
        // _sidプロパティを設定（既存のコードとの互換性のため）
        sticker._sid = stickerId;
        
        const tr = new Konva.Transformer({
          nodes:[sticker], 
          enabledAnchors:['top-left','top-right','bottom-left','bottom-right'], 
          rotateEnabled:true
        });
        
        afterOverL.add(sticker); 
        afterOverL.add(tr);
        
        // 初期キャッシュを作成
        sticker.cache();
        
        sticker.on('mousedown touchstart', () => {
          selectedSticker = sticker; 
          tr.nodes([sticker]); 
          tr.visible(true);
          sticker.moveToTop(); 
          afterOverL.batchDraw(); 
          syncBlendUIFromSticker(sticker);
        });
        
        selectedSticker = sticker; 
        tr.nodes([sticker]); 
        tr.visible(true);
        sticker.moveToTop(); 
        afterOverL.batchDraw(); 
        syncBlendUIFromSticker(sticker);
        addStickerListItem(sticker);
        
        // ステッカータイプを判定して通知表示
        const stickerType = getStickerType(src);
        if (stickerType) {
          showStickerAddNotification(stickerType);
        }
        
        // 変更箇所を更新
        updateChangeTracker();
      };
      imgObj.src = src;
    }
    function selectOverlay(node){
      activeOverlay = node;
      tr.nodes([node]);
      node.moveToTop(); afterOverL.batchDraw();
      syncBlendUIFromSticker(node);
      highlightStickerList(node._sid);
    }
    // 空白クリックで選択解除
    stageAfter.on('mousedown', (e)=>{
      if(e.target === stageAfter || e.target === stageAfter.getContent()) {
        tr.nodes([]); activeOverlay=null; highlightStickerList(null);
      }
    });

    // ステッカー管理UI
    const listEl = document.getElementById('stickerList');
    function addStickerListItem(node){
      stickerIndex.set(node._sid, node);
      const row = document.createElement('div');
      row.className='list-item'; row.id = 'strow-'+node._sid;
      row.innerHTML = `<span>#${node._sid} ${node.image().src.split('/').pop()}</span>
        <span class="stack">
          <button class="btn" data-action="sel" data-id="${node._sid}">選択</button>
          <button class="btn" data-action="del" data-id="${node._sid}">削除</button>
        </span>`;
      listEl.appendChild(row);
    }
    function highlightStickerList(id){
      listEl.querySelectorAll('.list-item').forEach(li=> li.style.background='transparent');
      if(id!=null){
        const li = document.getElementById('strow-'+id);
        if(li) li.style.background = 'rgba(34,197,94,.12)';
      }
    }
    listEl.addEventListener('click', (e)=>{
      const btn = e.target.closest('button'); if(!btn) return;
      const id = +btn.dataset.id; const action = btn.dataset.action;
      const node = stickerIndex.get(id); if(!node) return;
      if(action==='sel'){ selectOverlay(node);}
      if(action==='del'){ 
        console.log('ステッカー削除:', id);
        
        // 削除前にステッカータイプを取得
        const stickerType = getStickerType(node.image().src);
        
        node.destroy(); 
        stickerIndex.delete(id); 
        document.getElementById('strow-'+id)?.remove(); 
        tr.nodes([]); 
        activeOverlay=null; 
        selectedSticker=null;
        afterOverL.batchDraw(); 
        
        console.log('削除後のstickerIndex.size:', stickerIndex.size);
        
        // 削除通知を表示
        if (stickerType) {
          const stickerNames = {
            'hole': '穴',
            'wrinkle': 'シワ',
            'patch': 'リペア布'
          };
          const stickerName = stickerNames[stickerType] || stickerType;
          showNotification(`${stickerName}を削除しました`, 'reset');
        }
        
        // 変更箇所を更新
        updateChangeTracker();
      }
    });
    // 前面/背面/削除（商品デザイン内のボタンのみ）
    const mapBtn = (id, fn)=>{ const b=$(id); if(b) b.addEventListener('click', fn); };
    mapBtn('btnBringF', ()=>{ if(activeOverlay){ activeOverlay.moveToTop(); afterOverL.batchDraw(); }});
    mapBtn('btnSendB', ()=>{ if(activeOverlay){ activeOverlay.moveToBottom(); afterOverL.batchDraw(); }});
    mapBtn('btnDelete', ()=>{ 
      if(activeOverlay){ 
        const id=activeOverlay._sid; 
        console.log('削除ボタンでステッカー削除:', id);
        
        // 削除前にステッカータイプを取得
        const stickerType = getStickerType(activeOverlay.image().src);
        
        activeOverlay.destroy(); 
        stickerIndex.delete(id); 
        document.getElementById('strow-'+id)?.remove(); 
        tr.nodes([]); 
        activeOverlay=null; 
        selectedSticker=null;
        afterOverL.batchDraw(); 
        
        console.log('削除後のstickerIndex.size:', stickerIndex.size);
        
        // 削除通知を表示
        if (stickerType) {
          const stickerNames = {
            'hole': '穴',
            'wrinkle': 'シワ',
            'patch': 'リペア布'
          };
          const stickerName = stickerNames[stickerType] || stickerType;
          showNotification(`${stickerName}を削除しました`, 'reset');
        }
        
        // 変更箇所を更新
        updateChangeTracker();
      }
    });

    ['stOpacity','stBlend','stHue','stSat','stVal','stBlur'].forEach(id=>{
      document.getElementById(id).addEventListener('input', applyBlendAdjust); 
      document.getElementById(id).addEventListener('change', applyBlendAdjust); 
    });
    document.getElementById('stReset').addEventListener('click', ()=>{ 
      if(!selectedSticker)return; 
      document.getElementById('stOpacity').value=0.95; 
      document.getElementById('stBlend').value='source-over'; 
      document.getElementById('stHue').value=0; 
      document.getElementById('stSat').value=0; 
      document.getElementById('stVal').value=0; 
      document.getElementById('stBlur').value=0; 
      selectedSticker.opacity(0.95); 
      selectedSticker.globalCompositeOperation('source-over'); 
      selectedSticker.filters([]); 
      selectedSticker.clearCache(); 
      selectedSticker.getLayer().draw(); 
    });
    
    document.getElementById('stFinish').addEventListener('click', ()=>{ 
      if(!selectedSticker)return; 
      // Transformerを完全に非表示にする
      tr.nodes([]);
      tr.visible(false);
      afterOverL.batchDraw();
      // 選択を解除
      selectedSticker = null;
    });

    function applyBlendAdjust(){
      if (!selectedSticker) return;
      const op=parseFloat(document.getElementById('stOpacity').value);
      const bm=document.getElementById('stBlend').value;
      const hue=parseFloat(document.getElementById('stHue').value);
      const sat=parseFloat(document.getElementById('stSat').value);
      const val=parseFloat(document.getElementById('stVal').value);
      const blr=parseFloat(document.getElementById('stBlur').value);
      
      // 基本プロパティを設定
      selectedSticker.opacity(op); 
      selectedSticker.globalCompositeOperation(bm);
      
      // フィルターを設定
      const filters = [];
      if (hue !== 0 || sat !== 0 || val !== 0) {
        filters.push(Konva.Filters.HSV);
      }
      if (blr > 0) {
        filters.push(Konva.Filters.Blur);
      }
      
      selectedSticker.filters(filters);
      
      // フィルタープロパティを設定
      if (filters.includes(Konva.Filters.HSV)) {
        selectedSticker.hue(hue); 
        selectedSticker.saturation(sat); 
        selectedSticker.value(val);
      }
      if (filters.includes(Konva.Filters.Blur)) {
        selectedSticker.blurRadius(blr);
      }
      
      // キャッシュをクリアして再描画
      selectedSticker.cache();
      selectedSticker.getLayer().batchDraw();
    }
    function syncBlendUIFromSticker(st){
      if(!st)return; 
      document.getElementById('stOpacity').value=st.opacity()??1; 
      document.getElementById('stBlend').value=st.globalCompositeOperation()??'source-over'; 
      document.getElementById('stHue').value=st.hue()??0; 
      document.getElementById('stSat').value=st.saturation()??0; 
      document.getElementById('stVal').value=st.value()??0; 
      document.getElementById('stBlur').value=st.blurRadius()??0; 
    }
    function setSlider(id, v){
      const el=$(id); if(!el) return;
      el.tagName==='SELECT' ? el.value=v : el.value = v;
    }
    function val(id){ const el=$(id); return el ? el.value : ''; }

    // ティント（色抽出）
    function setupTintRect(){
      if(tintRect) tintRect.destroy();
      tintRect = new Konva.Rect({x:0,y:0,width:stageAfter.width(),height:stageAfter.height(), fill:'rgba(0,0,0,0)', opacity:0, globalCompositeOperation:'multiply'});
      afterTintL.add(tintRect); afterTintL.batchDraw();
    }
    function computeAverageColor(image){
      const off = document.createElement('canvas'); 
      off.width=image.naturalWidth||image.width; 
      off.height=image.naturalHeight||image.height;
      const ctx=off.getContext('2d'); 
      ctx.drawImage(image,0,0,off.width,off.height); 
      const data=ctx.getImageData(0,0,off.width,off.height).data;
      let r=0,g=0,b=0,count=0; 
      const step=Math.max(1,Math.floor((off.width*off.height)/50000));
      for (let i=0;i<data.length;i+=4*step){ 
        const R=data[i],G=data[i+1],B=data[i+2],A=data[i+3];
        if(A<200)continue; 
        if(R>240&&G>240&&B>240)continue; 
        r+=R; g+=G; b+=B; count++; 
      }
      if(count===0) return {r:200,g:200,b:200}; 
      return {r:Math.round(r/count), g:Math.round(g/count), b:Math.round(b/count)};
    }
    function rgbToHex({r,g,b}){return '#'+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');}
    function applySwatchColor(rgb){
      if(!tintRect)setupTintRect(); 
      tintRect.fill(`rgb(${rgb.r},${rgb.g},${rgb.b})`);
      tintRect.opacity(0.6);
      afterTintL.batchDraw();
      const readout = $('colorReadout'); 
      if(readout) readout.textContent = `RGB ${rgb.r}, ${rgb.g}, ${rgb.b} / HEX ${rgbToHex(rgb)}`;
    }
    const swatchUpload = document.getElementById('swatchUpload');
    if(swatchUpload) {
      swatchUpload.addEventListener('change', function(e){ 
      const file=e.target.files[0]; 
      if(!file)return; 
      const reader=new FileReader(); 
      reader.onload=function(evt){ 
        const img=new Image(); 
        img.onload=function(){ 
          const avg=computeAverageColor(img); 
          applySwatchColor(avg); 
        }; 
        img.src=evt.target.result; 
      }; 
      reader.readAsDataURL(file); 
    });
    }
    const presetSwatches = document.getElementById('presetSwatches');
    if(presetSwatches) {
      Array.from(presetSwatches.querySelectorAll('img.swatch')).forEach(el=>{ 
      el.addEventListener('click', ()=> applySwatchFromURL(el.src)); 
    });
    }
    function applySwatchFromURL(url){ 
      const img=new Image(); 
      img.crossOrigin="anonymous"; 
      img.onload=function(){ 
        const avg=computeAverageColor(img); 
        applySwatchColor(avg); 
      }; 
      img.src=url; 
    }
    (function applyFromQuery(){ 
      const params=new URLSearchParams(location.search); 
      const swatch=params.get('swatch'); 
      if(swatch) applySwatchFromURL(swatch); 
    })();

    // 色変更（After画像へ）
    function applyColor(color) {
      if (!baseAfter) {
        alert('画像をアップロードしてから色変更を行ってください。');
        return;
      }
      
      console.log('色変更を適用:', color);
      
      baseAfter.cache();
      baseAfter.filters([Konva.Filters.HSL]);
      if (color === 'black') { 
        baseAfter.hue(200); 
        baseAfter.saturation(-1); 
        baseAfter.value(-0.5); // valueを使用（明度調整）
        console.log('ブルー→ブラック変更を適用');
      }
      else if (color === 'green') { 
        baseAfter.hue(100); 
        baseAfter.saturation(0.5); 
        console.log('ブルー→グリーン変更を適用');
      }
      else if (color === 'yellow'){ 
        baseAfter.hue(50);  
        baseAfter.saturation(0.5); 
        console.log('ブルー→イエロー変更を適用');
      }
      afterBaseL.batchDraw();
      
      // changeTrackerを手動で設定（確実にするため）
      changeTracker.colorChange = true;
      console.log('changeTracker.colorChange を true に強制設定');
      
      // 変更箇所を更新（カウンターも更新される）
      updateChangeTracker();
      
      // 視覚的フィードバック
      showColorChangeNotification(color);
    }
    function resetColor(){
      if (!baseAfter) return;
      
      console.log('色変更をリセット');
      
      baseAfter.filters([]); 
      afterBaseL.batchDraw();
      if (tintRect){ 
        tintRect.fill('rgba(0,0,0,0)'); 
        tintRect.opacity(0); 
        afterTintL.batchDraw(); 
      }
      
      // changeTrackerの色変更フラグをリセット
      changeTracker.colorChange = false;
      console.log('changeTracker.colorChange を false に設定');
      
      // 変更箇所を更新
      updateChangeTracker();
      
      // リセット通知を表示
      showNotification('色変更をリセットしました', 'reset');
      
      // カラーカウンターをリセット表示
      const colorCountEl = document.getElementById('colorCount');
      if (colorCountEl) {
        colorCountEl.style.backgroundColor = '#ef4444';
        colorCountEl.style.color = 'white';
        colorCountEl.style.padding = '2px 6px';
        colorCountEl.style.borderRadius = '4px';
        colorCountEl.style.transition = 'all 0.3s';
        
        setTimeout(() => {
          colorCountEl.style.backgroundColor = '#333';
          colorCountEl.style.color = '#e5e7eb';
          colorCountEl.style.padding = '2px 6px';
          colorCountEl.style.borderRadius = '3px';
        }, 1500);
      }
    }

    // 保存機能
    const btnSaveAfter = $('btnSaveAfter');
    
    if(btnSaveAfter) {
      btnSaveAfter.addEventListener('click', ()=>{
        alert('After PNG保存ボタンがクリックされました');
      
      // baseAfterが存在するかチェック
      if (!baseAfter) {
        alert('画像をアップロードしてから保存してください。\n\n手順:\n1. 右側の「染色＆デザイン」をクリック\n2. 画像をアップロード\n3. 再度「After PNG保存」をクリック');
        return;
      }
      
      alert('画像の保存処理を開始します...');
      
      console.log('レイヤーを描画中...');
      afterBaseL.draw(); 
      afterTintL.draw(); 
      afterOverL.draw();
      
      // After画像をレイヤー合成
      console.log('画像を合成中...');
      let jeansImg = new Image(); 
      jeansImg.src = afterBaseL.toDataURL();
      let tintImg = new Image(); 
      tintImg.src = afterTintL.toDataURL();
      let stickerImg = new Image(); 
      stickerImg.src = afterOverL.toDataURL();

      jeansImg.onload = function() {
        console.log('jeansImgが読み込まれました');
        // After canvas合成
        let afterCanvas = document.createElement('canvas');
        afterCanvas.width = stageAfter.width();
        afterCanvas.height = stageAfter.height();
        let ctxA = afterCanvas.getContext('2d');
        
        // 白背景で保存のチェックボックスを確認
        const whiteBGDesign = document.getElementById('whiteBGDesign');
        const useWhiteBackground = whiteBGDesign && whiteBGDesign.checked;
        
        if (useWhiteBackground) {
          console.log('白背景で保存します');
          // 白背景を設定
          ctxA.fillStyle = '#ffffff';
          ctxA.fillRect(0, 0, afterCanvas.width, afterCanvas.height);
        }
        
        ctxA.drawImage(jeansImg, 0, 0);

        tintImg.onload = function() {
          console.log('tintImgが読み込まれました');
          ctxA.drawImage(tintImg, 0, 0);
          stickerImg.onload = function() {
            console.log('stickerImgが読み込まれました');
            ctxA.drawImage(stickerImg, 0, 0);
            const afterDataURL = afterCanvas.toDataURL('image/png');
            console.log('画像の合成が完了しました。ファイル保存ダイアログを表示します。');
            
            // ファイル保存ダイアログを表示
            try {
              // より確実な保存ダイアログ表示方法
              const link = document.createElement('a');
              link.href = afterDataURL;
              link.download = 'after.png';
              link.style.display = 'none';
              
              // DOMに追加
              document.body.appendChild(link);
              
              // ユーザー操作として認識されるよう、少し遅延してからクリック
              setTimeout(() => {
                // クリックイベントを手動で発火
                const clickEvent = new MouseEvent('click', {
                  view: window,
                  bubbles: true,
                  cancelable: true
                });
                link.dispatchEvent(clickEvent);
                
                // リンクをクリック
                link.click();
                
                // 少し遅延してから削除
                setTimeout(() => {
                  if (document.body.contains(link)) {
                    document.body.removeChild(link);
                  }
                }, 1000);
                
                alert('保存ダイアログが表示されました！\n\nファイル名: after.png\n保存場所を選択して保存してください。\n\n保存後、見積依頼ページが開きます...');
              }, 100);
              
            } catch (error) {
              alert('画像の保存に失敗しました。\n\nブラウザの設定を確認してください:\n1. ダウンロードが許可されているか\n2. ポップアップがブロックされていないか\n\nエラー: ' + error.message);
            }
            
            // 見積依頼ページに画像データを渡して自動で開く
            sessionStorage.setItem('afterImageData', afterDataURL);
            
            // 見積データも自動更新
            saveQuoteToSession();
            console.log('見積データを自動更新しました（After画像更新）');
            
            // 見積依頼ページを新しいタブで開く（保存ダイアログ表示後に遅延）
            setTimeout(() => {
              const newWindow = window.open('{{ route("quote") }}', '_blank');
              if (newWindow) {
                // 成功時は何もしない（アラートは既に表示済み）
              } else {
                // ポップアップがブロックされた場合
                showSection('quote');
                alert('見積依頼ページを開くには、左側の「見積依頼」セクションをクリックしてください。');
              }
            }, 2000); // 保存ダイアログが表示される時間を考慮して2秒遅延
          };
          stickerImg.src = afterOverL.toDataURL();
        };
        tintImg.src = afterTintL.toDataURL();
      };
      jeansImg.src = afterBaseL.toDataURL();
      
      // エラーハンドリング
      jeansImg.onerror = function() {
        console.error('jeansImgの読み込みに失敗しました');
        alert('画像の読み込みに失敗しました。');
      };
      tintImg.onerror = function() {
        console.error('tintImgの読み込みに失敗しました');
        alert('画像の読み込みに失敗しました。');
      };
      stickerImg.onerror = function() {
        console.error('stickerImgの読み込みに失敗しました');
        alert('画像の読み込みに失敗しました。');
      };
    });
    } else {
      alert('エラー: 保存ボタンが見つかりません。\n\nページを再読み込みしてください。');
    }
    
    const btnSaveCompare = $('btnSaveCompare');
    if(btnSaveCompare) btnSaveCompare.addEventListener('click', ()=>{
      // baseAfterが存在するかチェック
      if (!baseAfter) {
        alert('画像をアップロードしてから保存してください。\n\n手順:\n1. 右側の「染色＆デザイン」をクリック\n2. 画像をアップロード\n3. 再度「Before+After 結合保存」をクリック');
        return;
      }
      
      console.log('Before+After結合保存を開始します...');
      
      // レイヤーを描画
      beforeL.draw(); 
      afterBaseL.draw(); 
      afterTintL.draw(); 
      afterOverL.draw();
      
      // Before+After結合画像を作成
      // 加工前のジーンズデータを優先的に使用
      const beforeImageData = sessionStorage.getItem('beforeImageData');
      const beforeImageSrc = beforeImageData || stageBefore.toDataURL();
      
      let imgBefore = new Image();
      imgBefore.onload = function(){
        let imgAfter = new Image();
        imgAfter.onload = function(){
          let merged = document.createElement('canvas');
          merged.width = stageBefore.width() + stageAfter.width() + 40;
          merged.height = stageBefore.height();
          let ctx = merged.getContext('2d');
          
          // 白背景オプションの確認
          const whiteBG = $('whiteBGDesign') && $('whiteBGDesign').checked;
          if (whiteBG) {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, merged.width, merged.height);
          }
          
          // Before画像を描画（加工前のジーンズデータを使用）
          ctx.drawImage(imgBefore, 0, 0);
          
          // 中央に「Before」「After」のラベルを追加
          ctx.fillStyle = '#000000';
          ctx.font = 'bold 16px Arial';
          ctx.textAlign = 'center';
          ctx.fillText('Before', stageBefore.width() / 2, 30);
          ctx.fillText('After', stageBefore.width() + 40 + stageAfter.width() / 2, 30);
          
          // After画像を描画
          ctx.drawImage(imgAfter, stageBefore.width() + 40, 0);
          
          // 画像データを取得
          const mergedDataURL = merged.toDataURL('image/png');
          
          // sessionStorageに保存（見積依頼画面で使用）
          sessionStorage.setItem('beforeAfterImageData', mergedDataURL);
          console.log('Before+After結合画像をsessionStorageに保存しました');
          
          // 見積データも自動更新
          saveQuoteToSession();
          console.log('見積データを自動更新しました（Before+After画像更新）');
          
          // ファイルダウンロード
          let link = document.createElement('a');
          link.href = mergedDataURL;
          link.download = "jeans_comparison.png";
          link.click();
          
          // 成功メッセージ
          alert('Before+After結合画像を保存しました。\n見積依頼画面でも確認できます。');
        };
        imgAfter.src = stageAfter.toDataURL();
      };
      imgBefore.src = beforeImageSrc;
      console.log('Before+After結合保存: 加工前のジーンズデータを使用', {
        hasBeforeImageData: !!beforeImageData,
        usingSavedData: !!beforeImageData
      });
    });

    // ヘッダーの色ボタン/保存ボタン → 商品デザイン実装へ委譲
    document.querySelectorAll('header [data-color]').forEach(b=>{
      b.addEventListener('click', ()=> applyColor(b.getAttribute('data-color')));
    });
    const resetBtn = $('resetColor'); if(resetBtn) resetBtn.addEventListener('click', resetColor);
    const saveAfterHdr = $('saveAfter'); if(saveAfterHdr && btnSaveAfter) saveAfterHdr.addEventListener('click', ()=> btnSaveAfter.click());
    const saveCompareHdr = $('saveCompare'); if(saveCompareHdr && btnSaveCompare) saveCompareHdr.addEventListener('click', ()=> btnSaveCompare.click());

    /* =========================================================
       染色パターン（商品デザインに統合）
    ========================================================= */
    let dyeGroup = null;

    // 染色パターン関数
    function routeHex(route){
      return route==='black' ? '#111111' : route==='khaki' ? '#6b705c' : '#7b4b2a';
    }
    function localeHex(id){
      return {awa:'#1e3a8a', kojima:'#2c5282', kurume:'#1d4d4f', arimatsu:'#0f4c81', ryukyu:'#0b3d2e'}[id] || '#1e3a8a';
    }
    function applyTint(group, hex, strength){
      const rect = new Konva.Rect({x:0,y:0,width:stageAfter.width(),height:stageAfter.height(), fill:hex, opacity:strength, globalCompositeOperation:'color'});
      group.add(rect);
    }
    function rerenderDye(){
      if(!dyeGroup || !baseAfter) return;
      dyeGroup.getChildren().each((n,i)=>{ if(i>0) n.destroy(); }); // base以外削除
      applyTint(dyeGroup, routeHex(val('route')), +val('dyeStrength'));
      applyTint(dyeGroup, localeHex(val('localePreset')), +val('presetStrength'));
      afterBaseL.batchDraw();
    }
    
    // 染色パターンのイベントリスナー
    ['route','dyeStrength','localePreset','presetStrength'].forEach(id=>{
      const el=$(id); if(el) el.addEventListener('input', rerenderDye);
    });
    
    // 染色後PNG保存
    const exportDye = $('exportDye');
    if(exportDye) exportDye.addEventListener('click', ()=>{
      // baseAfterが存在するかチェック
      if (!baseAfter) {
        alert('画像をアップロードしてから保存してください。\n\n手順:\n1. 右側の「染色＆デザイン」をクリック\n2. 画像をアップロード\n3. 再度「染色後PNG保存」をクリック');
        return;
      }
      
      alert('染色後PNG保存ボタンがクリックされました\n\n画像の保存処理を開始します...');
      
      // レイヤーを描画してから保存
      afterBaseL.draw();
      afterTintL.draw();
      afterOverL.draw();
      
      downloadDataURL(stageAfter.toDataURL({pixelRatio:2}), 'dye-after.png');
    });
    
    // 画像アップロード時に染色グループを初期化
    function initDyeGroup() {
      if (typeof baseAfter !== 'undefined' && baseAfter && typeof dyeGroup === 'undefined') {
        dyeGroup = new Konva.Group();
        dyeGroup.add(baseAfter);
        afterBaseL.add(dyeGroup);
        afterBaseL.batchDraw();
        console.log('dyeGroup初期化完了');
      }
    }

    /* =========================================================
       VR試着（three.js）
    ========================================================= */
    const threeEl = $('threeContainer');
    let jeansAR = 1;

    function initThree(){
      if(!threeEl) return;
      renderer = new THREE.WebGLRenderer({antialias:true, preserveDrawingBuffer:true});
      renderer.setPixelRatio(window.devicePixelRatio);
      renderer.setSize(threeEl.clientWidth, threeEl.clientHeight);
      threeEl.innerHTML=''; threeEl.appendChild(renderer.domElement);

      scene = new THREE.Scene(); scene.background = new THREE.Color(0x0b1220);
      camera = new THREE.PerspectiveCamera(45, threeEl.clientWidth/threeEl.clientHeight, 0.1, 100);
      camera.position.set(0,0,2.2);
      controls = new THREE.OrbitControls(camera, renderer.domElement);
      controls.enableDamping = true; controls.dampingFactor = 0.08;
      scene.add(new THREE.AmbientLight(0xffffff, 1.0));
      window.addEventListener('resize', ()=>{
        camera.aspect = threeEl.clientWidth/threeEl.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(threeEl.clientWidth, threeEl.clientHeight);
      });
      animate();
    }
    function animate(){ requestAnimationFrame(animate); controls && controls.update(); renderer && renderer.render(scene,camera); }
    function texFrom(src){ return new Promise(res=>{ new THREE.TextureLoader().load(src, (tex)=>{ tex.colorSpace = THREE.SRGBColorSpace; res(tex); }); }); }
    function makePlane(tex, targetWidth=1){
      const ar = tex.image.height / tex.image.width;
      const geo = new THREE.PlaneGeometry(1,1);
      const mat = new THREE.MeshBasicMaterial({map:tex, transparent:true});
      const m = new THREE.Mesh(geo, mat);
      m.scale.set(targetWidth, targetWidth*ar, 1);
      return {mesh:m, ar};
    }
    const modelUp = $('modelUpload');
    if(modelUp) {
      console.log('modelUpload要素が見つかりました');
      modelUp.addEventListener('change', async (e)=>{
        console.log('ファイル選択イベントが発生しました');
        const f=e.target.files?.[0]; 
        if(!f) {
          console.log('ファイルが選択されていません');
          return;
        }
        
        console.log('選択されたファイル:', f.name, f.size, f.type);
        
        // プレビュー表示
        const previewDiv = document.getElementById('modelPreview');
        const previewImg = document.getElementById('modelPreviewImg');
        const modelInfo = document.getElementById('modelInfo');
        
        console.log('プレビュー要素の確認:', {
          previewDiv: !!previewDiv,
          previewImg: !!previewImg,
          modelInfo: !!modelInfo
        });
        
        if(previewDiv && previewImg) {
          try {
            const url = URL.createObjectURL(f);
            console.log('ObjectURLを作成しました:', url);
            
            previewImg.src = url;
            previewDiv.style.display = 'block';
            
            // 画像読み込み完了時の処理
            previewImg.onload = function() {
              console.log('全身画像プレビュー表示完了:', f.name);
              
              // 画像情報を表示
              if(modelInfo) {
                const fileSizeKB = Math.round(f.size / 1024);
                modelInfo.innerHTML = `
                  <strong>${f.name}</strong><br>
                  ${previewImg.naturalWidth} × ${previewImg.naturalHeight}px<br>
                  ${fileSizeKB}KB
                `;
                console.log('画像情報を表示しました');
              }
              
              // セッションストレージに最新の全身画像データを保存
              const canvas = document.createElement('canvas');
              const ctx = canvas.getContext('2d');
              canvas.width = previewImg.naturalWidth;
              canvas.height = previewImg.naturalHeight;
              ctx.drawImage(previewImg, 0, 0);
              const modelImageData = canvas.toDataURL('image/png');
              sessionStorage.setItem('modelImageData', modelImageData);
              console.log('最新の全身画像データをセッションストレージに保存しました');
            };
            
            // 画像読み込みエラー時の処理
            previewImg.onerror = function() {
              console.error('画像の読み込みに失敗しました');
              alert('画像の読み込みに失敗しました。ファイル形式を確認してください。');
            };
            
          } catch (error) {
            console.error('プレビュー表示エラー:', error);
            alert('プレビュー表示に失敗しました: ' + error.message);
          }
        } else {
          console.error('プレビュー要素が見つかりません');
          alert('プレビュー要素が見つかりません。ページを再読み込みしてください。');
        }
        
        // Three.jsでの3D表示
        if(!renderer) {
          console.log('Three.jsを初期化します');
          initThree();
        }
        
        try {
      const url = URL.createObjectURL(f);
      const tex = await texFrom(url);
      if(modelMesh) scene.remove(modelMesh);
      const {mesh} = makePlane(tex, 1.4);
      modelMesh = mesh; scene.add(modelMesh);
          
          console.log('全身画像を3D空間に読み込み完了');
        } catch (error) {
          console.error('全身画像の読み込みエラー:', error);
          alert('全身画像の読み込みに失敗しました。');
        }
      });
    } else {
      console.error('modelUpload要素が見つかりません');
    }
    const loadJeansFromDye = $('loadJeansFromDye');
    if(loadJeansFromDye) loadJeansFromDye.addEventListener('click', async ()=>{
      if(!renderer) initThree();
      
      // 染色後の画像を取得（複数のソースから試行）
      let src = null;
      let imageSource = '';
      
      // 1. sessionStorageからAfter画像を取得
      const afterImageData = sessionStorage.getItem('afterImageData');
      console.log('sessionStorage確認:', {
        hasAfterImageData: !!afterImageData,
        afterImageDataLength: afterImageData ? afterImageData.length : 0
      });
      
      if(afterImageData) {
        src = afterImageData;
        imageSource = 'sessionStorage (After画像)';
        console.log('sessionStorageからAfter画像を取得しました');
      }
      // 2. stageAfterから直接取得（染色＆デザインセクションが表示されている場合）
      else if(typeof stageAfter !== 'undefined' && stageAfter) {
        console.log('stageAfter確認:', {
          stageAfterExists: !!stageAfter,
          stageAfterType: typeof stageAfter
        });
        src = stageAfter.toDataURL({pixelRatio:2});
        imageSource = 'stageAfter (直接取得)';
        console.log('stageAfterから直接画像を取得しました');
      }
      // 3. 画像が見つからない場合
      else {
        console.log('画像ソースが見つかりません');
        alert('染色後の画像が見つかりません。\n\n手順:\n1. 染色＆デザインセクションで画像をアップロード\n2. 色変更やステッカーを追加\n3. 「After PNG保存」ボタンをクリックして画像を保存\n4. 再度このボタンをクリック');
        return;
      }
      
      console.log('画像ソース決定:', {
        src: src ? src.substring(0, 50) + '...' : 'null',
        imageSource: imageSource
      });
      
      try {
        console.log('ジーンズ画像を読み込み中... ソース:', imageSource);
        
        // ジーンズ画像のプレビューを表示
        const jeansPreviewDiv = document.getElementById('jeansPreview');
        const jeansPreviewImg = document.getElementById('jeansPreviewImg');
        const jeansInfo = document.getElementById('jeansInfo');
        
        if(jeansPreviewDiv && jeansPreviewImg) {
          console.log('プレビュー要素が見つかりました');
          jeansPreviewDiv.style.display = 'block';
          
          // 画像の読み込み処理を改善
          const img = new Image();
          img.onload = function() {
            jeansPreviewImg.src = src;
            if(jeansInfo) {
              jeansInfo.innerHTML = `
                <strong>ジーンズ画像</strong><br>
                ${img.naturalWidth} × ${img.naturalHeight}px<br>
                ソース: ${imageSource}
              `;
            }
            console.log('ジーンズ画像プレビュー表示完了:', img.naturalWidth, 'x', img.naturalHeight);
            
            // 最新のジーンズ画像データをセッションストレージに保存
            sessionStorage.setItem('afterImageData', src);
            console.log('最新のジーンズ画像データをセッションストレージに保存しました');
            
            // 見積データも自動更新
            saveQuoteToSession();
            console.log('見積データを自動更新しました（VR試着画像読み込み）');
          };
          img.onerror = function() {
            console.error('画像の読み込みに失敗しました');
            alert('画像の読み込みに失敗しました。画像データが正しくありません。');
          };
          img.src = src;
        } else {
          console.error('プレビュー要素が見つかりません:', {
            jeansPreviewDiv: !!jeansPreviewDiv,
            jeansPreviewImg: !!jeansPreviewImg
          });
        }
        
      const tex = await texFrom(src);
      if(jeansMesh) scene.remove(jeansMesh);
      const made = makePlane(tex, 0.8);
      jeansMesh = made.mesh; jeansAR = made.ar;
      jeansMesh.position.set(0,-0.1,0.05);
      scene.add(jeansMesh);
      bindJeansSliders();
        
        alert(`ジーンズ画像をVR試着に読み込みました！\n\nソース: ${imageSource}\n右側のスライダーで位置やサイズを調整できます。`);
        console.log('ジーンズ画像の読み込み完了');
      } catch (error) {
        console.error('ジーンズ画像の読み込みエラー:', error);
        alert('ジーンズ画像の読み込みに失敗しました。\n\nエラー: ' + error.message);
      }
    });
    
    // 画像合成機能
    const compositeImagesBtn = document.getElementById('compositeImages');
    if(compositeImagesBtn) {
      compositeImagesBtn.addEventListener('click', async () => {
        console.log('画像合成開始');
        
        // 最新の画像データを取得
        const modelImageData = sessionStorage.getItem('modelImageData');
        const afterImageData = sessionStorage.getItem('afterImageData');
        
        console.log('画像データの確認:', {
          hasModelImageData: !!modelImageData,
          modelImageDataLength: modelImageData ? modelImageData.length : 0,
          hasAfterImageData: !!afterImageData,
          afterImageDataLength: afterImageData ? afterImageData.length : 0
        });
        
        if(!modelImageData) {
          alert('全身画像がアップロードされていません。');
          return;
        }
        
        if(!afterImageData) {
          alert('ジーンズ画像が読み込まれていません。\n\n先に「染色＆デザイン」セクションで画像を加工し、「After PNG保存」を実行してください。');
          return;
        }
        
        try {
          // 合成パラメータを取得
          const posX = parseFloat(document.getElementById('jx').value);
          const posY = parseFloat(document.getElementById('jy').value);
          const scale = parseFloat(document.getElementById('js').value);
          const opacity = parseFloat(document.getElementById('jo').value);
          const blendMode = document.getElementById('blendMode').value;
          
          console.log('合成パラメータ:', { posX, posY, scale, opacity, blendMode });
          
          // Canvasを作成
          const canvas = document.getElementById('compositeCanvas');
          const ctx = canvas.getContext('2d');
          
          // 最新の全身画像データを使用
          const modelImg = new Image();
          modelImg.onload = () => {
            canvas.width = modelImg.naturalWidth;
            canvas.height = modelImg.naturalHeight;
            
            // 全身画像を描画
            ctx.drawImage(modelImg, 0, 0);
            
            // 最新のジーンズ画像データを使用
            const jeansImg = new Image();
            jeansImg.onload = () => {
              // ジーンズ画像の右半分のサイズを計算
              const sourceWidth = jeansImg.naturalWidth / 2; // 右半分の幅
              const sourceHeight = jeansImg.naturalHeight;
              const sourceX = jeansImg.naturalWidth / 2; // 右半分の開始位置
              const sourceY = 0;
              
              // 表示サイズを計算
              const displayWidth = sourceWidth * scale;
              const displayHeight = sourceHeight * scale;
              
              // 位置を計算（Canvas座標系に変換）
              const x = (canvas.width / 2) + (posX * canvas.width / 2) - (displayWidth / 2);
              const y = (canvas.height / 2) + (posY * canvas.height / 2) - (displayHeight / 2);
              
              // 合成モードを設定
              ctx.globalCompositeOperation = blendMode;
              ctx.globalAlpha = opacity;
              
              // ジーンズ画像の右半分のみを描画
              // drawImage(image, sx, sy, sWidth, sHeight, dx, dy, dWidth, dHeight)
              ctx.drawImage(jeansImg, sourceX, sourceY, sourceWidth, sourceHeight, x, y, displayWidth, displayHeight);
              
              // 合成結果を表示
              const compositeResult = document.getElementById('compositeResult');
              const compositeMessage = document.getElementById('compositeMessage');
              
              if(compositeResult && compositeMessage) {
                compositeResult.style.display = 'block';
                compositeMessage.style.display = 'none';
              }
              
              console.log('最新画像データでの合成完了');
              console.log('使用された画像データ:', {
                modelImageDataLength: modelImageData.length,
                afterImageDataLength: afterImageData.length,
                modelImageDataPreview: modelImageData.substring(0, 50) + '...',
                afterImageDataPreview: afterImageData.substring(0, 50) + '...'
              });
              alert('最新の画像データで合成が完了しました！\n\n使用されたデータ:\n- 全身画像: ' + (modelImageData.length / 1024).toFixed(1) + 'KB\n- ジーンズ画像: ' + (afterImageData.length / 1024).toFixed(1) + 'KB');
            };
            jeansImg.src = afterImageData; // セッションストレージから最新のジーンズ画像データを取得
          };
          modelImg.src = modelImageData; // セッションストレージから最新の全身画像データを取得
          
        } catch (error) {
          console.error('画像合成エラー:', error);
          alert('画像の合成に失敗しました。\n\nエラー: ' + error.message);
        }
      });
    }
    
    // スライダーのリアルタイム更新機能
    const sliders = ['jx', 'jy', 'js', 'jo'];
    sliders.forEach(sliderId => {
      const slider = document.getElementById(sliderId);
      if(slider) {
        slider.addEventListener('input', () => {
          // 合成結果が表示されている場合のみ更新
          const compositeResult = document.getElementById('compositeResult');
          if(compositeResult && compositeResult.style.display !== 'none') {
            // 少し遅延させて連続した変更を効率化
            clearTimeout(window.sliderUpdateTimeout);
            window.sliderUpdateTimeout = setTimeout(() => {
              // 画像合成ボタンのクリックイベントを自動実行
              const compositeBtn = document.getElementById('compositeImages');
              if(compositeBtn) {
                compositeBtn.click();
              }
            }, 100);
          }
        });
      }
    });
    
    // 合成モードの変更時もリアルタイム更新
    const blendModeSelect = document.getElementById('blendMode');
    if(blendModeSelect) {
      blendModeSelect.addEventListener('change', () => {
        const compositeResult = document.getElementById('compositeResult');
        if(compositeResult && compositeResult.style.display !== 'none') {
          const compositeBtn = document.getElementById('compositeImages');
          if(compositeBtn) {
            compositeBtn.click();
          }
        }
      });
    }
    
    // 合成画像ダウンロード機能
    const downloadCompositeBtn = document.getElementById('downloadComposite');
    if(downloadCompositeBtn) {
      // ホバー効果を追加
      downloadCompositeBtn.addEventListener('mouseenter', () => {
        downloadCompositeBtn.style.background = '#3a3a4e';
        downloadCompositeBtn.style.borderColor = '#4a4a5e';
      });
      
      downloadCompositeBtn.addEventListener('mouseleave', () => {
        downloadCompositeBtn.style.background = '#2a2a3e';
        downloadCompositeBtn.style.borderColor = '#3a3a4e';
      });
      
      downloadCompositeBtn.addEventListener('click', () => {
        const canvas = document.getElementById('compositeCanvas');
        if(!canvas) {
          alert('合成画像が見つかりません。');
          return;
        }
        
        // ダウンロード用のリンクを作成
        const link = document.createElement('a');
        link.download = 'composite_image_' + new Date().getTime() + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        
        console.log('合成画像をダウンロードしました');
        showNotification('合成画像をダウンロードしました！', 'success');
      });
    }
    function bindJeansSliders(){
      const jx=$('jx'), jy=$('jy'), js=$('js'), jo=$('jo');
      const apply=()=>{
        if(!jeansMesh) return;
        jeansMesh.position.x=parseFloat(jx.value);
        jeansMesh.position.y=parseFloat(jy.value);
        const s=parseFloat(js.value);
        jeansMesh.scale.set(s, s*jeansAR, 1);
        jeansMesh.material.opacity=parseFloat(jo.value);
        jeansMesh.material.transparent = true;
      };
      [jx,jy,js,jo].forEach(el=> el && (el.oninput=apply));
      apply();
    }
    const exportVR = $('exportVR');
    if(exportVR) exportVR.addEventListener('click', ()=>{
      if(!renderer) {
        alert('VR試着機能が初期化されていません。\n\n手順:\n1. 全身画像をアップロードする\n2. または「着色後ジーンズを読み込む」ボタンをクリック\n3. 再度「現在ビューをPNG保存」をクリック');
        return;
      }
      
      alert('現在ビューをPNG保存ボタンがクリックされました\n\nVR試着ビューの保存処理を開始します...');
      
      downloadDataURL(renderer.domElement.toDataURL('image/png'),'tryon.png');
    });

    /* =========================================================
       見積（自動更新 & 変更箇所カウント）
    ========================================================= */
    const PRICE = {color:15000, hole:5000, wrinkle:4000, patch:3000};
    
    // changeTrackerは既に最初に初期化済み
    console.log('見積セクションでchangeTracker確認:', window.changeTracker);
    
    // ========== グローバル関数定義（changeTracker初期化後） ==========
    
    // リアルタイムカウンター表示を更新
    window.updateVisualCounters = function() {
      const colorCount = window.changeTracker.colorChange ? 1 : 0;
      const holeCount = window.changeTracker.holes;
      const wrinkleCount = window.changeTracker.wrinkles;
      const patchCount = window.changeTracker.patches;
      const totalCount = colorCount + holeCount + wrinkleCount + patchCount;
      
      console.log('=== updateVisualCounters 実行 ===');
      console.log('計算された数量:', {
        color: colorCount,
        hole: holeCount,
        wrinkle: wrinkleCount,
        patch: patchCount,
        total: totalCount
      });
      
      // より確実なDOM要素取得方法
      const updateCounter = (id, value, name) => {
        const element = document.getElementById(id);
        if (element) {
          element.textContent = value;
          element.style.backgroundColor = value > 0 ? '#22c55e' : '#333';
          element.style.color = value > 0 ? 'white' : '#e5e7eb';
          element.style.padding = '2px 6px';
          element.style.borderRadius = '3px';
          console.log(`${name}カウンター更新: ${value}`);
          return true;
        } else {
          console.error(`${name}カウンター要素(${id})が見つかりません`);
          return false;
        }
      };
      
      // 各カウンターを更新
      updateCounter('colorCount', colorCount, 'カラー');
      updateCounter('holeCount', holeCount, '穴');
      updateCounter('wrinkleCount', wrinkleCount, 'シワ');
      updateCounter('patchCount', patchCount, 'リペア布');
      updateCounter('totalCount', totalCount, '合計');
      
      console.log('=== updateVisualCounters 完了 ===');
    };
    
    // テスト値設定
    window.setTestValues = function() {
      console.log('=== テスト値設定 ===');
      console.log('changeTracker設定前:', window.changeTracker);
      
      // changeTrackerに直接値を設定
      window.changeTracker.colorChange = true;
      window.changeTracker.holes = 2;
      window.changeTracker.wrinkles = 3;
      window.changeTracker.patches = 1;
      
      console.log('changeTracker設定後:', window.changeTracker);
      
      // カウンターを更新
      window.updateVisualCounters();
      
      alert('テスト値を設定しました（カラー:1, 穴:2, シワ:3, リペア布:1）');
    };
    
    // 直接DOM更新テスト
    window.directDOMTest = function() {
      console.log('=== 直接DOM更新テスト ===');
      console.log('changeTracker状態:', window.changeTracker);
      
      // 現在のchangeTrackerの値を使用
      const colorCount = window.changeTracker.colorChange ? 1 : 0;
      const holeCount = window.changeTracker.holes || 0;
      const wrinkleCount = window.changeTracker.wrinkles || 0;
      const patchCount = window.changeTracker.patches || 0;
      const totalCount = colorCount + holeCount + wrinkleCount + patchCount;
      
      console.log('表示する数値:', { colorCount, holeCount, wrinkleCount, patchCount, totalCount });
      
      // DOM要素を直接取得して更新
      const testElements = [
        { id: 'colorCount', value: colorCount },
        { id: 'holeCount', value: holeCount },
        { id: 'wrinkleCount', value: wrinkleCount },
        { id: 'patchCount', value: patchCount },
        { id: 'totalCount', value: totalCount }
      ];
      
      testElements.forEach(({ id, value }) => {
        const element = document.getElementById(id);
        if (element) {
          element.textContent = value;
          // 値に応じて背景色を設定
          if (value > 0) {
            element.style.backgroundColor = '#22c55e';
            element.style.color = 'white';
          } else {
            element.style.backgroundColor = '#333';
            element.style.color = '#e5e7eb';
          }
          element.style.padding = '2px 6px';
          element.style.borderRadius = '3px';
          console.log(`${id} を ${value} に直接更新しました`);
        } else {
          console.error(`${id} 要素が見つかりません`);
        }
      });
      
      alert('現在の実際の数値でDOM更新しました。数値を確認してください。');
    };
    
    // 色変更テスト
    window.testColorChange = function() {
      console.log('=== 色変更テスト ===');
      
      // changeTrackerを手動で設定
      window.changeTracker.colorChange = true;
      console.log('changeTracker.colorChange を true に設定');
      
      // カウンターを更新
      window.updateVisualCounters();
      
      alert('色変更テストを実行しました。カラーカウントが1になっているか確認してください。');
    };
    
    // ステッカー追加テスト
    window.testStickerAdd = function() {
      console.log('=== ステッカー追加テスト ===');
      
      // changeTrackerを手動で設定
      window.changeTracker.holes = 1;
      window.changeTracker.wrinkles = 1;
      window.changeTracker.patches = 1;
      console.log('ステッカーカウントを設定:', window.changeTracker);
      
      // カウンターを更新
      window.updateVisualCounters();
      
      alert('ステッカーテストを実行しました。各カウントが1になっているか確認してください。');
    };
    
    // カウンターを強制更新
    window.forceUpdateCounters = function() {
      console.log('=== カウンター強制更新 ===');
      console.log('現在のchangeTracker:', window.changeTracker);
      
      // 手動でupdateChangeTrackerを実行
      updateChangeTracker();
      
      // さらに手動でupdateVisualCountersを実行
      window.updateVisualCounters();
      
      alert('カウンターを強制更新しました。コンソールで詳細を確認してください。');
    };
    
    // デバッグ情報表示
    window.debugStickerData = function() {
      console.log('=== ステッカーデバッグ情報 ===');
      console.log('stickerIndex:', stickerIndex);
      console.log('stickerIndex.size:', stickerIndex ? stickerIndex.size : 'undefined');
      console.log('changeTracker:', window.changeTracker);
      
      // DOM要素の詳細確認
      console.log('=== DOM要素詳細確認 ===');
      const elements = ['colorCount', 'holeCount', 'wrinkleCount', 'patchCount', 'totalCount'];
      elements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
          console.log(`${id}:`, {
            element: element,
            textContent: element.textContent,
            innerHTML: element.innerHTML,
            style: element.style.cssText,
            parentElement: element.parentElement
          });
        } else {
          console.error(`${id} 要素が見つかりません`);
        }
      });
      
      // 関数の存在確認
      console.log('=== 関数存在確認 ===');
      console.log('updateVisualCounters:', typeof window.updateVisualCounters);
      console.log('updateChangeTracker:', typeof updateChangeTracker);
      
      if (stickerIndex && stickerIndex.size > 0) {
        console.log('個別ステッカー情報:');
        stickerIndex.forEach((sticker, id) => {
          console.log(`  ID: ${id}, src: ${sticker.image().src}, visible: ${sticker.visible()}`);
        });
      }
      
      // sessionStorageの内容も確認
      const quoteData = sessionStorage.getItem('quoteData');
      console.log('sessionStorage quoteData:', quoteData);
      
      // 現在のセクションが表示されているか確認
      const designSection = document.getElementById('design');
      console.log('designセクション表示状態:', designSection ? designSection.style.display : 'セクションが見つかりません');
      
      alert('デバッグ情報をコンソールに出力しました。F12キーを押してコンソールタブを確認してください。');
    };
    
    // ========== グローバル関数定義終了 ==========
    
    function updateChangeTracker() {
      console.log('変更追跡を更新中...');
      
      // 色変更の検出
      changeTracker.colorChange = baseAfter && baseAfter.filters && baseAfter.filters().length > 0;
      
      // ステッカーのカウント
      changeTracker.holes = 0;
      changeTracker.wrinkles = 0;
      changeTracker.patches = 0;
      
      if (stickerIndex && stickerIndex.size > 0) {
        console.log('stickerIndex サイズ:', stickerIndex.size);
        stickerIndex.forEach((sticker, id) => {
          const src = sticker.image().src;
          console.log('ステッカー ID:', id, 'src:', src);
          if (src.includes('hole')) changeTracker.holes++;
          else if (src.includes('wrinkle')) changeTracker.wrinkles++;
          else if (src.includes('patch')) changeTracker.patches++;
        });
      } else {
        console.log('stickerIndex が空または未定義です');
      }
      
      console.log('更新後の変更追跡:', changeTracker);
      
      // リアルタイムカウンターを更新（確実に実行）
      setTimeout(() => {
        window.updateVisualCounters();
      }, 10);
      
      updateChangeDisplay();
      computeQuote();
      
      // 変更内容をsessionStorageに保存
      saveQuoteToSession();
    }
    
    // 色変更の視覚的フィードバック
    function showColorChangeNotification(color) {
      const colorNames = {
        'black': 'ブラック',
        'green': 'グリーン', 
        'yellow': 'イエロー'
      };
      
      const colorName = colorNames[color] || color;
      showNotification(`色変更: ブルー→${colorName}`, 'color-change');
      
      // カラーカウンターを一時的にハイライト
      const colorCountEl = document.getElementById('colorCount');
      if (colorCountEl) {
        colorCountEl.style.backgroundColor = '#22c55e';
        colorCountEl.style.color = 'white';
        colorCountEl.style.padding = '2px 6px';
        colorCountEl.style.borderRadius = '4px';
        colorCountEl.style.transition = 'all 0.3s';
        
        setTimeout(() => {
          colorCountEl.style.backgroundColor = '';
          colorCountEl.style.color = '';
          colorCountEl.style.padding = '';
          colorCountEl.style.borderRadius = '';
        }, 1500);
      }
    }
    
    // ステッカー追加の視覚的フィードバック
    function showStickerAddNotification(stickerType) {
      const stickerNames = {
        'hole': '穴',
        'wrinkle': 'シワ',
        'patch': 'リペア布'
      };
      
      const stickerName = stickerNames[stickerType] || stickerType;
      showNotification(`${stickerName}を追加しました`, 'sticker-add');
      
      // 対応するカウンターをハイライト
      const counterId = stickerType + 'Count';
      const counterEl = document.getElementById(counterId);
      if (counterEl) {
        counterEl.style.backgroundColor = '#3b82f6';
        counterEl.style.color = 'white';
        counterEl.style.padding = '2px 6px';
        counterEl.style.borderRadius = '4px';
        counterEl.style.transition = 'all 0.3s';
        
        setTimeout(() => {
          counterEl.style.backgroundColor = '';
          counterEl.style.color = '';
          counterEl.style.padding = '';
          counterEl.style.borderRadius = '';
        }, 1500);
      }
    }
    
    // ステッカータイプを判定
    function getStickerType(src) {
      if (src.includes('hole')) return 'hole';
      if (src.includes('wrinkle')) return 'wrinkle';
      if (src.includes('patch')) return 'patch';
      return null;
    }
    
    // 汎用通知表示機能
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
        case 'color-change':
          backgroundColor = '#22c55e'; // 緑
          break;
        case 'sticker-add':
          backgroundColor = '#3b82f6'; // 青
          break;
        case 'reset':
          backgroundColor = '#ef4444'; // 赤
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
      `;
      
      document.body.appendChild(notification);
      
      // アニメーション表示
      setTimeout(() => {
        notification.style.opacity = '1';
        notification.style.transform = 'translateX(0)';
      }, 10);
      
      // 3秒後に自動削除
      setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
          if (notification.parentNode) {
            notification.remove();
          }
        }, 300);
      }, 3000);
    }
    
    function updateChangeDisplay() {
      const changeList = $('changeList');
      const changeCount = $('changeCount');
      
      if (!changeList || !changeCount) return;
      
      const changes = [];
      
      if (changeTracker.colorChange) {
        changes.push({type: 'カラー変更', count: 1, price: PRICE.color});
      }
      if (changeTracker.holes > 0) {
        changes.push({type: '穴加工', count: changeTracker.holes, price: PRICE.hole});
      }
      if (changeTracker.wrinkles > 0) {
        changes.push({type: 'シワ加工', count: changeTracker.wrinkles, price: PRICE.wrinkle});
      }
      if (changeTracker.patches > 0) {
        changes.push({type: 'パッチ加工', count: changeTracker.patches, price: PRICE.patch});
      }
      
      if (changes.length === 0) {
        changeList.innerHTML = '<div class="list-item">変更なし</div>';
        changeCount.textContent = '変更なし';
      } else {
        changeList.innerHTML = changes.map(change => 
          `<div class="list-item">
            <span>${change.type} × ${change.count}</span>
            <span class="val">¥${(change.count * change.price).toLocaleString()}</span>
          </div>`
        ).join('');
        changeCount.textContent = `${changes.length}種類の変更`;
      }
    }
    
    function computeQuote(){
      const q = {
        color: changeTracker.colorChange ? 1 : 0,
        hole: changeTracker.holes,
        wrinkle: changeTracker.wrinkles,
        patch: changeTracker.patches,
      };
      const subtotal = q.color*PRICE.color + q.hole*PRICE.hole + q.wrinkle*PRICE.wrinkle + q.patch*PRICE.patch;
      const tax = Math.round(subtotal*0.1);
      const total = subtotal + tax;
      const out = $('quoteOut'); 
      if(out) out.textContent = `小計¥${subtotal.toLocaleString()} / 税¥${tax.toLocaleString()} / 合計¥${total.toLocaleString()}`;
      return {q, subtotal, tax, total};
    }
    
    
    // 変更内容をsessionStorageに保存（見積依頼ページで使用）
    function saveQuoteToSession() {
      const {q, subtotal, tax, total} = computeQuote();
      
      // 最新の画像データを取得
      const beforeAfterImageData = sessionStorage.getItem('beforeAfterImageData');
      const beforeImageData = sessionStorage.getItem('beforeImageData');
      const afterImageData = sessionStorage.getItem('afterImageData');
      const modelImageData = sessionStorage.getItem('modelImageData');
      
      console.log('保存時の画像データ確認:', {
        hasBeforeAfterImageData: !!beforeAfterImageData,
        hasBeforeImageData: !!beforeImageData,
        hasAfterImageData: !!afterImageData,
        hasModelImageData: !!modelImageData
      });
      
      const quoteData = {
        changes: q,
        subtotal: subtotal,
        tax: tax,
        total: total,
        timestamp: new Date().toISOString(),
        // 最新の画像データを含める
        beforeAfterImageData: beforeAfterImageData,
        beforeImageData: beforeImageData,
        afterImageData: afterImageData,
        modelImageData: modelImageData
      };
      sessionStorage.setItem('quoteData', JSON.stringify(quoteData));
      console.log('見積データを保存（画像データ含む）:', {
        changes: q,
        subtotal: subtotal,
        tax: tax,
        total: total,
        hasImages: {
          beforeAfter: !!beforeAfterImageData,
          before: !!beforeImageData,
          after: !!afterImageData,
          model: !!modelImageData
        }
      });
      console.log('変更追跡データ:', changeTracker);
      console.log('計算された変更内容:', q);
    }
    
    // 見積依頼セクションの処理
    const quoteSummary = document.getElementById('quoteSummary');
    if(quoteSummary) {
      quoteSummary.addEventListener('click', (e) => {
        // 現在の見積データを保存してからページ移動
        console.log('見積依頼セクションがクリックされました');
        saveQuoteToSession();
        
        // データ保存を確実にするため少し待つ
        setTimeout(() => {
          console.log('見積依頼ページに移動します');
          // 見積依頼ページに直接遷移
          window.location.href = '{{ route("quote") }}';
        }, 100);
      });
    }
    
    // リペア画面に戻るボタンの処理
    const backToRepairBtn = document.getElementById('backToRepair');
    if(backToRepairBtn) {
      backToRepairBtn.addEventListener('click', (e) => {
        console.log('リペア画面に戻るボタンがクリックされました');
        // メインのプレビューセクションに戻る
        showSection('previewMain');
        
        // ページの上部にスクロール
        window.scrollTo({top: 0, behavior: 'smooth'});
      });
    }
    
    // ページを離れる前にデータを保存
    window.addEventListener('beforeunload', function(e) {
      console.log('ページを離れる前にデータを保存します');
      saveQuoteToSession();
    });
    
    // 見積依頼セクションがクリックされた時の処理
    document.addEventListener('click', function(e) {
      // 見積依頼のsummary要素がクリックされた場合
      if (e.target && e.target.textContent && e.target.textContent.includes('見積依頼')) {
        console.log('見積依頼セクションがクリックされました');
        saveQuoteToSession();
      }
    });
    
    // 初期化
    updateChangeTracker();
    
    // DOM読み込み完了後にカウンターを初期化
    document.addEventListener('DOMContentLoaded', function() {
      console.log('DOM読み込み完了 - カウンター初期化');
      
      // カウンター要素の存在確認
      const checkCounterElements = () => {
        const elements = {
          colorCount: document.getElementById('colorCount'),
          holeCount: document.getElementById('holeCount'),
          wrinkleCount: document.getElementById('wrinkleCount'),
          patchCount: document.getElementById('patchCount'),
          totalCount: document.getElementById('totalCount')
        };
        
        console.log('カウンター要素の存在確認:', {
          colorCount: !!elements.colorCount,
          holeCount: !!elements.holeCount,
          wrinkleCount: !!elements.wrinkleCount,
          patchCount: !!elements.patchCount,
          totalCount: !!elements.totalCount
        });
        
        // 見つからない要素があれば警告
        Object.keys(elements).forEach(key => {
          if (!elements[key]) {
            console.error(`${key} 要素が見つかりません`);
          }
        });
        
        return elements;
      };
      
      setTimeout(() => {
        checkCounterElements();
        updateVisualCounters();
        console.log('カウンター初期化完了');
      }, 500); // より長い遅延で確実にDOM構築を待つ
    });

    /* =========================================================
       比較スライダーUI：現在は表示切替のみに利用
       詳細な半分表示マスク等は、今後 mainStage と stageAfter を重ねる形で拡張可能
    ========================================================= */
    const cmpEnable = $('cmpEnable'), cmpRange = $('cmpRange');
    if(cmpEnable && cmpRange){
      const applyCmp = ()=>{
        // 現状：designセクションの表示でBefore/Afterを比較。将来は mainStage 内キャンバスでマスク表示に拡張可。
        if(cmpEnable.checked){
          // 比較の意図を強調：designセクションを見せる
          showSection('design');
        }
      };
      cmpEnable.addEventListener('change', applyCmp);
      cmpRange.addEventListener('input', applyCmp);
    }

  </script>
<!-- <img src="{{ asset('/images/hole.png') }}" alt="hole" class="sticker" /> -->
</body>
</html>

