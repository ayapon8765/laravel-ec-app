<?php

namespace App\Http\Controllers;

use App\Item;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    // トップ・全商品一覧（公開）
    public function index(Request $request)
    {
        $keyword   = $request->query('keyword');
        $min_price = $request->query('min_price');
        $max_price = $request->query('max_price');

        $query = Item::query();

        // ✅ 公開中のみ
        $query->where('status', 0);

        // ✅ キーワード（商品名・説明）
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // ✅ 価格帯（最低）
        if ($min_price !== null && $min_price !== '') {
            $query->where('price', '>=', (int)$min_price);
        }

        // ✅ 価格帯（最高）
        if ($max_price !== null && $max_price !== '') {
            $query->where('price', '<=', (int)$max_price);
        }

        $items = $query->latest()
            ->paginate(8)
            ->appends($request->query()); // ←ページ移動しても条件維持

        return view('items.index', compact('items', 'keyword', 'min_price', 'max_price'));
    }

    // 公開商品詳細
    public function show($id)
    {
        $item = Item::where('status', 0)->findOrFail($id);
        return view('items.show', compact('item'));
    }
}
