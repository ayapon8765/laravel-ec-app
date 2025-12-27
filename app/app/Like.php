<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Item; // ← これでItemにアクセス可能
use App\User; // ← これでUserにアクセス可能

class Like extends Model
{
    protected $fillable = ['user_id', 'item_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function item() {
        return $this->belongsTo(Item::class);
    }
}
