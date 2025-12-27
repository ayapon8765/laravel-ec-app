<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user)
    {
        if (Auth::id() === $user->id) {
            return back();
        }

        Auth::user()->followings()->syncWithoutDetaching([$user->id]);
        return back();
    }

    public function destroy(User $user)
    {
        Auth::user()->followings()->detach($user->id);
        return back();
    }
    public function index()
    {
        $user = Auth::user();

        // フォロー・フォロワー取得
        $followings = $user->followings()->get();
        $followers  = $user->followers()->get();

        return view('mypage.follows.index', compact(
            'user',
            'followings',
            'followers'
        ));
    }
}
