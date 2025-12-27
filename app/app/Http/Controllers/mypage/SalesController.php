<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Purchase;

class SalesController extends Controller
{
    public function index()
    {
        // 売上一覧（ページネーション）
        $sales = Purchase::with('item', 'user')
            ->whereHas('item', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->orderBy('purchased_at', 'desc')
            ->paginate(8);

        // ✅ 売上合計（全体）
        $totalSales = Purchase::whereHas('item', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->sum('price');

        return view('mypage.sales.index', compact('sales', 'totalSales'));
    }
}
