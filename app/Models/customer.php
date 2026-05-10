<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    protected $table = 'customers';
    protected $fillable = ['first_name', 'last_name', 'email', 'phone'];

    public function orders()
    {
        return $this->hasMany(order::class);
    }
}
