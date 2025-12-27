<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected function redirectTo()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return route('admin.item.list'); // ←あなたの routes に合わせる
        }
        

        return route('top');
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->stop_flg === 1) {
            Auth::logout();
            return redirect('/user_stop');
        }
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
