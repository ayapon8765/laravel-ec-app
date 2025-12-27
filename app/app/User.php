<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    const ROLE_USER  = 0;
    const ROLE_ADMIN = 1;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'age',
        'job',
        'hobby',
        'icon_path',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    // 管理者判定
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    // 出品商品
    public function items()
    {
        return $this->hasMany(Item::class, 'user_id');
    }

    // 購入
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    // いいね
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // フォローしているユーザー
public function followings(): BelongsToMany
{
    return $this->belongsToMany(
        User::class,
        'follows',
        'follower_id',
        'followed_id'
    );
}

// フォローされているユーザー
public function followers(): BelongsToMany
{
    return $this->belongsToMany(
        User::class,
        'follows',
        'followed_id',
        'follower_id'
    );
}

// フォローしているか判定
public function isFollowing(int $userId): bool
{
    return $this->followings()
        ->where('followed_id', $userId)
        ->exists();
}

}
