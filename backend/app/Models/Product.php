<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    
    protected $fillable = [
    'title', 'price', 'category_id', 'sku', 'status',
    'compare_price', 'description', 'short_description',
    'is_feat', 'brand_id', 'barcode', 'qty', 'image'
];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(){
        if($this->image == ""){
            return "";
        }

        return asset('/upload/products/small/'.$this->image);
    }

     function product_images(){
        return $this->hasMany(ProductImage::class);
    }

public function product_sizes()
{
    return $this->hasMany(ProductSize::class, 'product_id')->with('size');
}


public function sizes()
{
    return $this->belongsToMany(Size::class, 'product_sizes');
}



 
    

}
