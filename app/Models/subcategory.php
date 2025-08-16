<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subcategory extends Model
{
    //
    protected $primaryKey = 'subcate_id'; 
    protected $fillable = [
        "name", 
        "image",  
        "status",
        "cate_id"    
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cate_id', 'cate_id');
    }
 // Primary key in subcategories table
    public $incrementing = true;
    protected $keyType = 'int';

    public function products()
    {
        return $this->hasMany(Product::class, 'subcate_id', 'subcate_id'); 
    }
}
