<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Item;

class AdminItemController extends Controller
{
    /**
     * 管理者 商品一覧
     */
    public function index()
    {
        $items = Item::with('user')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.item_list', compact('items'));
    }

    /**
     * 公開 / 非公開 切替
     * status: 0 = 公開, 1 = 非公開
     */
    public function toggle($id)
    {
        $item = Item::findOrFail($id);

        // 管理者非表示の商品は切替不可
        if ($item->status === 2) {
            return redirect()
                ->route('admin.item.list')
                ->with('error', '非表示の商品は切替できません');
        }

        // 0 ↔ 1 切替
        $item->status = ($item->status === 0) ? 1 : 0;
        $item->save();

        return redirect()
            ->route('admin.item.list')
            ->with('success', '商品ステータスを変更しました');
    }

    /**
     * 管理者非表示
     * status: 2
     */
    public function hide($id)
    {
        $item = Item::findOrFail($id);

        // すでに非表示なら何もしない
        if ($item->status === 2) {
            return redirect()
                ->route('admin.item.list')
                ->with('error', 'すでに非表示の商品です');
        }

        $item->status = 2;
        $item->save();

        return redirect()
            ->route('admin.item.list')
            ->with('success', '商品を非表示にしました');
    }
}
