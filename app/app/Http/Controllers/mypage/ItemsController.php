<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use App\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 公開：全商品一覧（未ログインOK）
    |--------------------------------------------------------------------------
    */
    public function publicIndex(Request $request)
    {
        $query = Item::where('status', 0); // 公開中のみ

        $keyword = null;

        // キーワード検索
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $items = $query->latest()->paginate(8)->withQueryString();

        // keywordをビューに渡す（入力欄保持したい場合に必要）
        return view('items.index', compact('items', 'keyword'));
    }

    /*
    |--------------------------------------------------------------------------
    | 公開：商品詳細
    |--------------------------------------------------------------------------
    */
    public function publicShow($id)
    {
        $item = Item::where('id', $id)
            ->where('status', 0)
            ->firstOrFail();

        return view('items.show', compact('item'));
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：自分の出品一覧
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $items = Item::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mypage.items.index', compact('items'));
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：出品作成
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('mypage.items.create');
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：出品保存（画像必須）
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'condition'   => ['required', 'in:0,1,2'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => '商品名は必須です',
            'name.max'      => '商品名は50文字以内で入力してください',
            'price.required'=> '価格は必須です',
            'price.numeric' => '価格は数値で入力してください',
            'price.min'     => '価格は0以上で入力してください',
            'condition.required' => '状態を選択してください',
            'condition.in'  => '状態の値が不正です',
            'description.max'=> '商品説明は1000文字以内で入力してください',
            'image.required'=> '画像は必須です',
            'image.image'   => '画像ファイルを選択してください',
            'image.mimes'   => '画像は jpg/jpeg/png/webp のみ対応です',
            'image.max'     => '画像サイズは2MB以内にしてください',
        ]);

        $path = $request->file('image')->store('items', 'public');

        Item::create([
            'user_id'     => Auth::id(),
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'condition'   => $validated['condition'],
            'description' => $validated['description'] ?? null,
            'image_path'  => $path,
            'status'      => 0,
        ]);

        return redirect()->route('mypage.items.index')->with('success', '商品を出品しました');
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：詳細・編集・更新・削除
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('mypage.items.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('mypage.items.edit', compact('item'));
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：更新（画像は任意：差し替え時のみ）
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'condition'   => ['required', 'in:0,1,2'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => '商品名は必須です',
            'name.max'      => '商品名は50文字以内で入力してください',
            'price.required'=> '価格は必須です',
            'price.numeric' => '価格は数値で入力してください',
            'price.min'     => '価格は0以上で入力してください',
            'condition.required' => '状態を選択してください',
            'condition.in'  => '状態の値が不正です',
            'description.max'=> '商品説明は1000文字以内で入力してください',
            'image.image'   => '画像ファイルを選択してください',
            'image.mimes'   => '画像は jpg/jpeg/png/webp のみ対応です',
            'image.max'     => '画像サイズは2MB以内にしてください',
        ]);

        // ✅ 画像が来た時だけ差し替え（古い画像も削除）
        if ($request->hasFile('image')) {
            if (!empty($item->image_path) && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }
            $path = $request->file('image')->store('items', 'public');
            $item->image_path = $path;
        }

        $item->update([
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'condition'   => $validated['condition'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('mypage.items.show', $item->id)->with('success', '商品を更新しました');
    }

    /*
    |--------------------------------------------------------------------------
    | マイページ：削除（画像も削除）
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $item = Item::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!empty($item->image_path) && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('mypage.items.index')->with('success', '商品を削除しました');
    }
}
