<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\QuoteRequestMail;
use App\Mail\WelcomeMail;

class QuoteController extends Controller
{
    /**
     * 見積依頼画面を表示
     */
    public function index(Request $request)
    {
        // セッションから見積データを取得
        $quoteData = $request->session()->get('quoteData', []);
        
        // 見積データに画像データが含まれている場合はそれを使用
        $afterImageData = $quoteData['afterImageData'] ?? $request->session()->get('afterImageData', null);
        $beforeAfterImageData = $quoteData['beforeAfterImageData'] ?? $request->session()->get('beforeAfterImageData', null);
        $beforeImageData = $quoteData['beforeImageData'] ?? null;
        $modelImageData = $quoteData['modelImageData'] ?? null;
        
        \Log::info('見積依頼ページ表示', [
            'hasQuoteData' => !empty($quoteData),
            'hasAfterImageData' => !empty($afterImageData),
            'hasBeforeAfterImageData' => !empty($beforeAfterImageData),
            'hasBeforeImageData' => !empty($beforeImageData),
            'hasModelImageData' => !empty($modelImageData),
            'quoteDataKeys' => array_keys($quoteData)
        ]);
        
        // WelcomeMailを送信
        try {
            Mail::to('admin@example.com')->send(new WelcomeMail($quoteData));
        } catch (\Exception $e) {
            \Log::error('WelcomeMail送信エラー: ' . $e->getMessage());
        }
        
        return view('quote', compact('quoteData', 'afterImageData', 'beforeAfterImageData', 'beforeImageData', 'modelImageData'));
    }
    
    /**
     * 見積データをセッションに保存
     */
    public function store(Request $request)
    {
        $quoteData = $request->validate([
            'changes' => 'array',
            'subtotal' => 'numeric',
            'tax' => 'numeric',
            'total' => 'numeric',
            'timestamp' => 'string'
        ]);
        
        // セッションに見積データを保存
        $request->session()->put('quoteData', $quoteData);
        
        // 画像データがある場合は保存
        if ($request->has('afterImageData')) {
            $request->session()->put('afterImageData', $request->afterImageData);
        }
        
        // Before+After結合画像データがある場合は保存
        if ($request->has('beforeAfterImageData')) {
            $request->session()->put('beforeAfterImageData', $request->beforeAfterImageData);
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * 見積依頼を送信
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000'
        ]);
        
        // セッションから見積データを取得、またはリクエストから取得
        $quoteData = $request->session()->get('quoteData', []);
        
        // Ajaxリクエストの場合は、リクエストから見積データを取得
        if ($request->has('quoteData')) {
            $requestQuoteData = json_decode($request->quoteData, true);
            if ($requestQuoteData) {
                $quoteData = array_merge($quoteData, $requestQuoteData);
            }
        }
        
        try {
            // メール設定をmailpit用に設定（Dockerコンテナ内からはmailpitホスト名を使用）
            config(['mail.mailers.smtp.host' => 'mailpit']);
            config(['mail.mailers.smtp.port' => 1025]);
            config(['mail.mailers.smtp.encryption' => null]);
            config(['mail.mailers.smtp.username' => null]);
            config(['mail.mailers.smtp.password' => null]);
            
            // メール送信を同期的に実行（リアルタイム性を確保）
            Mail::to('admin@example.com', '管理者')
                ->send(new QuoteRequestMail($validated, $quoteData, now()));
            
            // メール送信完了をログに記録
            \Log::info('見積依頼メール送信完了', [
                'customer' => $validated['name'],
                'email' => $validated['email'],
                'quote_total' => $quoteData['total'] ?? 0
            ]);
            
            // セッションに保存
            $request->session()->put('quote_submitted', [
                'customer_info' => $validated,
                'quote_data' => $quoteData,
                'submitted_at' => now()
            ]);
            
            // Ajaxリクエストの場合はJSONレスポンスを返す
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '見積依頼を送信しました。'
                ]);
            }
            
            return redirect()->route('quote.success')->with('success', '見積依頼を送信しました。');
            
        } catch (\Exception $e) {
            \Log::error('見積依頼メール送信エラー: ' . $e->getMessage());
            
            // Ajaxリクエストの場合はJSONレスポンスを返す
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'メール送信に失敗しました。しばらく時間をおいて再度お試しください。'
                ], 500);
            }
            
            return redirect()->back()->with('error', 'メール送信に失敗しました。しばらく時間をおいて再度お試しください。');
        }
    }
    
    /**
     * 見積依頼完了画面
     */
    public function success()
    {
        return view('quote-success');
    }
}
