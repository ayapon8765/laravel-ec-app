<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Like; 

class Item extends Model
{
    protected $table = 'items';

    protected $fillable = [
        'user_id',
        'name',
        'price',
        'description',
        'condition',
        'image_path',
        'status',
    ];

    /**
     * 出品者（ユーザー）
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 購入情報（1対1）
     */
    public function purchase()
    {
        return $this->hasOne(Purchase::class, 'item_id');
    }

    /**
     * いいね（1対多）
     */
    public function likes()
    {
        return $this->hasMany(Like::class, 'item_id');
    }
}    
