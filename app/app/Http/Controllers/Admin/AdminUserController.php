<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'asc')->get();
        return view('admin.user_list', compact('users'));
    }

    public function detail($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_detail', compact('user'));
    }

    /**
     * 利用停止 確認画面（GETで表示）
     */
    public function stopConfirm($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_stop_confirm', compact('user'));
    }

    /**
     * 利用停止 実行（POST）
     */
    public function stop($id)
    {
        $user = User::findOrFail($id);

        if ((int)$user->stop_flg === 1) {
            return redirect()->route('admin.user.list')->with('error', 'このユーザーはすでに利用停止です');
        }

        $user->stop_flg = 1;
        $user->save();

        return redirect()->route('admin.user.list')->with('success', 'ユーザーを利用停止にしました');
    }

    /**
     * 利用再開（POST）
     */
    public function resume($id)
    {
        $user = User::findOrFail($id);

        if ((int)$user->stop_flg === 0) {
            return redirect()->route('admin.user.list')->with('error', 'このユーザーはすでに利用中です');
        }

        $user->stop_flg = 0;
        $user->save();

        return redirect()->route('admin.user.list')->with('success', 'ユーザーの利用を再開しました');
    }
}
