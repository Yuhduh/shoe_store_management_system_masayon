<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
    protected $table = 'payments';
    protected $fillable = ['customer_id', 'order_id', 'status'];

    public function customer()
    {
        return $this->belongsTo(customer::class);
    }

    public function order()
    {
        return $this->belongsTo(order::class);
    }

    public function customer_payments()
    {
        return $this->hasMany(customer_payment::class);
    }
}
