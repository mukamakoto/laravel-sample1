<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>見積依頼</title>
    <style>
        body {
            font-family: 'Hiragino Kaku Gothic ProN', 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #2563eb;
            color: white;
            padding: 30px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 24px;
            font-weight: bold;
        }
        .header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .customer-info {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-left: 4px solid #22c55e;
        }
        .quote-summary {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-left: 4px solid #2563eb;
        }
        .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #e5e7eb;
        }
        .price-table th,
        .price-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
        }
        .price-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #374151;
        }
        .price-table td {
            background: white;
        }
        .total-row {
            font-weight: 600;
            background: #f0f9ff;
            color: #1e40af;
        }
        .total-row td {
            background: #f0f9ff;
            border-top: 2px solid #2563eb;
        }
        .footer {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>見積依頼が届きました</h1>
        <p>新しい見積依頼が送信されました。</p>
    </div>

    <div class="content">
        <h2>お客様情報</h2>
        <div class="customer-info">
            <p><strong>お名前:</strong> {{ $customer_info['name'] }}</p>
            <p><strong>メールアドレス:</strong> {{ $customer_info['email'] }}</p>
            @if(isset($customer_info['phone']) && $customer_info['phone'])
                <p><strong>電話番号:</strong> {{ $customer_info['phone'] }}</p>
            @endif
            @if(isset($customer_info['message']) && $customer_info['message'])
                <p><strong>ご要望・備考:</strong><br>{{ $customer_info['message'] }}</p>
            @endif
        </div>

        @if(!empty($quote_data['changes']))
        <h2>見積内容</h2>
        <div class="quote-summary">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>加工内容</th>
                        <th>数量</th>
                        <th>単価</th>
                        <th>金額</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($quote_data['changes']['color']) && $quote_data['changes']['color'] > 0)
                    <tr>
                        <td>カラー変更</td>
                        <td>{{ $quote_data['changes']['color'] }}</td>
                        <td>¥15,000</td>
                        <td>¥{{ number_format($quote_data['changes']['color'] * 15000) }}</td>
                    </tr>
                    @endif
                    @if(isset($quote_data['changes']['hole']) && $quote_data['changes']['hole'] > 0)
                    <tr>
                        <td>穴加工</td>
                        <td>{{ $quote_data['changes']['hole'] }}</td>
                        <td>¥5,000</td>
                        <td>¥{{ number_format($quote_data['changes']['hole'] * 5000) }}</td>
                    </tr>
                    @endif
                    @if(isset($quote_data['changes']['wrinkle']) && $quote_data['changes']['wrinkle'] > 0)
                    <tr>
                        <td>シワ加工</td>
                        <td>{{ $quote_data['changes']['wrinkle'] }}</td>
                        <td>¥4,000</td>
                        <td>¥{{ number_format($quote_data['changes']['wrinkle'] * 4000) }}</td>
                    </tr>
                    @endif
                    @if(isset($quote_data['changes']['patch']) && $quote_data['changes']['patch'] > 0)
                    <tr>
                        <td>リペア布</td>
                        <td>{{ $quote_data['changes']['patch'] }}</td>
                        <td>¥3,000</td>
                        <td>¥{{ number_format($quote_data['changes']['patch'] * 3000) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td colspan="3"><strong>小計</strong></td>
                        <td><strong>¥{{ number_format($quote_data['subtotal'] ?? 0) }}</strong></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3"><strong>税</strong></td>
                        <td><strong>¥{{ number_format($quote_data['tax'] ?? 0) }}</strong></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3"><strong>合計</strong></td>
                        <td><strong>¥{{ number_format($quote_data['total'] ?? 0) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

    </div>

    <div class="footer">
        <p><strong>送信日時:</strong> {{ $submitted_at->format('Y年m月d日 H:i') }}</p>
    </div>
</body>
</html>
