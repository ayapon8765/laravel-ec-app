<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemsController;

use App\Http\Controllers\Mypage\ProfileController;
use App\Http\Controllers\Mypage\LikesController;
use App\Http\Controllers\Mypage\ItemsController as MypageItemsController;
use App\Http\Controllers\Mypage\PurchasesController as MypagePurchasesController;
use App\Http\Controllers\Mypage\SalesController;
use App\Http\Controllers\Mypage\FollowController;

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminItemController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| 認証
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| 公開（未ログイン可）
|--------------------------------------------------------------------------
*/
Route::get('/', [ItemsController::class, 'index'])->name('top');
Route::get('/items/all', [ItemsController::class, 'index'])->name('items.all');
Route::get('/items/{item}', [ItemsController::class, 'show'])->name('items.show');

/*
|--------------------------------------------------------------------------
| 購入（ログイン必須）
|--------------------------------------------------------------------------
*/
//Route::post('/items/{item}/purchase', [MypagePurchasesController::class, 'store'])
//    ->middleware(['auth', 'user.stopped'])
//    ->name('items.purchase');

/*
|--------------------------------------------------------------------------
| 一般ユーザー（ログイン必須）
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user.stopped'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('mypage')->name('mypage.')->group(function () {
        Route::get('/purchases/{purchase}', [MypagePurchasesController::class, 'show'])
    ->name('purchases.show');

        // 出品管理
        Route::prefix('items')->name('items.')->group(function () {
            Route::get('/', [MypageItemsController::class, 'index'])->name('index');
            Route::get('/create', [MypageItemsController::class, 'create'])->name('create');
            Route::post('/', [MypageItemsController::class, 'store'])->name('store');
            Route::get('/{item}', [MypageItemsController::class, 'show'])->name('show');
            Route::get('/{item}/edit', [MypageItemsController::class, 'edit'])->name('edit');
            Route::put('/{item}', [MypageItemsController::class, 'update'])->name('update');
            Route::delete('/{item}', [MypageItemsController::class, 'destroy'])->name('destroy');
        });

        // いいね
        Route::get('/likes', [LikesController::class, 'index'])->name('likes');
        Route::post('/items/{item}/like', [LikesController::class, 'toggle'])->name('items.like');

        // フォロー
        Route::get('/follows', [FollowController::class, 'index'])->name('follows.index');
        Route::post('/follow/{user}', [FollowController::class, 'store'])->name('follow');
        Route::delete('/unfollow/{user}', [FollowController::class, 'destroy'])->name('unfollow');

        // プロフィール
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/withdraw', [ProfileController::class, 'withdraw'])->name('profile.withdraw');

        // 購入・売上
        Route::get('/purchases', [MypagePurchasesController::class, 'index'])->name('purchases');
        Route::get('/sales', [SalesController::class, 'index'])->name('sales');

        // ✅ 購入フォーム表示（GET）
Route::get('/purchases/{item}/create', [MypagePurchasesController::class, 'create'])
->name('purchases.create');

// ✅ 購入処理（POST）
Route::post('/purchases/{item}', [MypagePurchasesController::class, 'store'])
->name('purchases.store');

    });
});

/*
|--------------------------------------------------------------------------
| 管理者（auth + admin）
|--------------------------------------------------------------------------
| ★ Blade / LoginController / layout 全てと名前を一致させている
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // 商品管理（layout が admin.item.list を使っている）
        Route::get('/items', [AdminItemController::class, 'index'])->name('item.list');
        Route::post('/items/{id}/toggle', [AdminItemController::class, 'toggle'])->name('item.toggle');

        // ユーザー管理
        Route::get('/users', [AdminUserController::class, 'index'])->name('user.list');
        Route::get('/users/{id}', [AdminUserController::class, 'detail'])->name('user.detail');

        Route::get('/users/{id}/stop/confirm', [AdminUserController::class, 'stopConfirm'])
        ->name('user.stop.confirm');
    

        Route::post('/users/{id}/stop', [AdminUserController::class, 'stop'])->name('user.stop');
        Route::post('/users/{id}/resume', [AdminUserController::class, 'resume'])->name('user.resume');

        Route::post('/items/{id}/hide', [AdminItemController::class, 'hide'])->name('item.hide');

    });

/*
|--------------------------------------------------------------------------
| 利用停止ユーザー
|--------------------------------------------------------------------------
*/
Route::get('/user_stop', function () {
    return view('admin.user_stop');
})->name('user.stop.view');


