<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $primaryKey = 'cate_id'; 
    protected $fillable = [
        "name", 
        "slug",
        "image",        
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'cate_id', 'cate_id'); 
    }
}
