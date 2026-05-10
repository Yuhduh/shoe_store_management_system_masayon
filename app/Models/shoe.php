<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shoe extends Model
{
    protected $table = 'shoes';
    protected $fillable = ['shoe_name', 'brand', 'category', 'size', 'color', 'stock_quantity', 'price', 'description'];
    
    public function order_items(){
        return $this->hasMany(order_item::class);
    }
}
