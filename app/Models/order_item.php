<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order_item extends Model
{
    protected $table = 'order_items';
    protected $fillable = ['order_id', 'shoe_id', 'quantity'];

    public function order(){
        return $this->belongsTo(order::class);
    }

    public function shoe(){
        return $this->belongsTo(shoe::class);
    }
}
