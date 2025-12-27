<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // プロフィール表示
    public function show()
    {
        $user = Auth::user();
        return view('mypage.profile.show', compact('user'));
    }

    // プロフィール編集
    public function edit()
    {
        $user = Auth::user();
        return view('mypage.profile.edit', compact('user'));
    }

    // プロフィール更新
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'bio'   => 'nullable|string|max:500',
            'avatar'=> 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // アバター画像を保存（あれば）
        if ($request->hasFile('avatar')) {
            // 古いアバターがあれば削除
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->bio = $request->bio;
        $user->save();

        return redirect()->route('mypage.profile.show')
                         ->with('success', 'プロフィールを更新しました');
    }

    // 退会
    public function withdraw(Request $request)
    {
        $user = Auth::user();
        Auth::logout();

        $user->delete();

        return redirect('/')->with('success', '退会しました');
    }

    public function showUser(User $user)
{
    return view('users.show', compact('user'));
}

}
