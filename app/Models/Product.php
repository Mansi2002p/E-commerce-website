<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $primaryKey = 'prod_id'; 
    protected $fillable = [
        "name", 
        "cate_id",    
        "subcat_id",
        "price",
        "discount",
        "descreption",
        "features",
        "stock",
        "image",  
    ];
    // Product Model
    public function category()
    {
        return $this->belongsTo(Category::class, 'cate_id', 'cate_id'); 
    }
    
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcate_id', 'subcate_id'); 
    }





}
