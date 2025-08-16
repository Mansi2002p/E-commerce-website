<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
   

    protected $table = 'cart'; // Explicitly reference the singular table name
    protected $primaryKey = 'cart_id';
    protected $fillable = ['prod_id', 'cust_id', 'quantity'];

    public function product()
{
    return $this->belongsTo(Product::class, 'prod_id'); // Adjust the foreign key as necessary
}


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id');
    }

}
