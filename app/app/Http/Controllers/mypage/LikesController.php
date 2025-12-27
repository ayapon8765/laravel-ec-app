<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Item;
use App\Like;

class LikesController extends Controller
{
    /**
     * いいね一覧
     */
    public function index()
    {
        $user = Auth::user();

        $items = Item::with('likes')
            ->whereIn('id', $user->likes()->pluck('item_id'))
            ->where('status', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mypage.likes.index', compact('items'));
    }

    /**
     * いいねON / OFF（Ajax）
     */
    public function toggle($id)
    {
        $userId = Auth::id();
        $item = Item::findOrFail($id);

        $like = Like::where('user_id', $userId)
            ->where('item_id', $item->id)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $userId,
                'item_id' => $item->id,
            ]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'count' => $item->likes()->count(),
        ]);
    }
}
