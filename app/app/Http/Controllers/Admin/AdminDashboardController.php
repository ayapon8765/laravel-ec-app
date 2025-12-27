<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use App\Item;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ユーザー数
        $userCount = User::count();

        // 利用停止ユーザー数
        $stoppedUserCount = User::where('stop_flg', 1)->count();

        // 商品数
        $itemCount = Item::count();

        // 非公開・非表示商品数
        $hiddenItemCount = Item::whereIn('status', [1, 2])->count();

        return view('admin.dashboard', compact(
            'userCount',
            'stoppedUserCount',
            'itemCount',
            'hiddenItemCount'
        ));
    }
}
