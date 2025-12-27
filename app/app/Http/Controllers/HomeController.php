<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // コンストラクタで auth ミドルウェア
    public function __construct()
    {
        $this->middleware('auth');
    }

    // マイページ表示
    public function index()
    {
        $user = Auth::user(); // ログイン中ユーザー情報を取得
        return view('home', compact('user')); // home.blade.php に渡す
    }
}
