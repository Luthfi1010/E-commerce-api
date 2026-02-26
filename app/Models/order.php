<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable = ['user_id', 'invoice','total_price','status','addres'];

    public function items(){
        return $this->hasMany(orderItem::class);
    }

    public function user(){
        return $this->belongTo(User::class);
    }
}
