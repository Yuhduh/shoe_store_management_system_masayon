<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $table = 'orders';
    protected $fillable = ['customer_id', 'status', 'total_cost'];

    public function customer(){
        return $this->belongsTo(customer::class);
    }

    public function order_items()
    {
        return $this->hasMany(order_item::class);
    }

    public function payments()
    {
        return $this->hasMany(payment::class);
    }
}
