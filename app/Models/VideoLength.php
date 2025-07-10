<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoLength extends Model
{
    protected $guarded = [];

    public function products()
    {
        return $this->hasMany(Product::class, 'video_length_id');
    }

    public function productType(){
        return $this->belongsTo(ProductType::class,'product_type_id');
    }
}
