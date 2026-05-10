<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer_payment extends Model
{
    protected $table = 'customer_payments';
    protected $fillable = ['customer_id', 'payment_id', 'amount_paid'];

    public function customer() {
        return $this->belongsTo(customer::class);
    }

    public function payment() {
        return $this->belongsTo(payment::class);
    }

}
