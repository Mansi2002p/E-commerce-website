<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $primaryKey = 'order_id';
    protected $fillable = [
        'name',
        'email',
        'address',
        'cust_id',
        'payment_method',
        'total_amount',
        'status'
    ];


    // Define the fillable fields
    public function customer()
    {
        return $this->belongsTo(customer::class, 'cust_id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id')->with('product');
    }
    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id', 'order_id');
    }
}
