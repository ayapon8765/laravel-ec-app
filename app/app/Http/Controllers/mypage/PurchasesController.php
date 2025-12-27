<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Purchase;
use App\Item;

class PurchasesController extends Controller
{
    /**
     * 購入履歴一覧
     */
    public function index()
    {
        $purchases = Purchase::with('item')
            ->where('user_id', Auth::id())
            ->orderBy('purchased_at', 'desc')
            ->get();

        return view('mypage.purchases.index', compact('purchases'));
    }

    /**
     * 購入フォーム表示
     */
    public function create(Item $item)
    {
        // 自分の商品は購入不可
        if ($item->user_id === Auth::id()) {
            abort(403);
        }

        // 公開(販売中=0)のみ購入可
        if ((int)$item->status !== 0) {
            return redirect()->back()->with('error', 'この商品は購入できません');
        }

        return view('mypage.purchases.form', compact('item'));
    }

    /**
     * 購入処理
     */
    public function store(Request $request, Item $item)
    {
        // 自分の商品は購入不可
        if ($item->user_id === Auth::id()) {
            abort(403);
        }

        // バリデーション（フォーム側の name と一致必須）
        $validated = $request->validate([
            'quantity'       => 'required|integer|min:1|max:99',
            'payment_method' => 'required|string|in:card,cash,bank',
            'address'        => 'required|string|max:255',
            'note'           => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($item, $validated) {

            // 二重購入防止：対象商品をロック
            $lockedItem = Item::where('id', $item->id)->lockForUpdate()->firstOrFail();

            // 公開(販売中=0)のみ購入可（途中で売り切れ等になってたら弾く）
            if ((int)$lockedItem->status !== 0) {
                return redirect()->back()->with('error', 'この商品は購入できません');
            }

            // purchases に購入履歴を保存
            Purchase::create([
                'user_id'        => Auth::id(),
                'item_id'        => $lockedItem->id,
                'price'          => $lockedItem->price * (int)$validated['quantity'],
                'quantity'       => (int)$validated['quantity'],
                'payment_method' => $validated['payment_method'],
                'address'        => $validated['address'],
                'note'           => $validated['note'] ?? null,
                'purchased_at'   => now(),
            ]);

            // 商品を売り切れにする
            // ※ 管理者側で 0=公開 / 1=非公開 / 2=管理者非表示 を使ってるので、
            //    売り切れは 3 にして衝突を避ける
            $lockedItem->status = 3;
            $lockedItem->save();

            return redirect()
                ->route('mypage.purchases')
                ->with('success', '購入が完了しました');
        });
    }
    public function show(Purchase $purchase)
    {
        // 購入者 or 出品者だけ閲覧可
        if (
            $purchase->user_id !== Auth::id() &&
            $purchase->item->user_id !== Auth::id()
        ) {
            abort(403);
        }
    
        $purchase->load('item');
    
        return view('mypage.purchases.show', compact('purchase'));
    }
    
}
