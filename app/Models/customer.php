<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class customer extends Authenticatable
{
    //
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    protected $primaryKey = 'cust_id';

    public function order()
    {
        return $this->hasMany(Order::class, 'cust_id');
    }
}

