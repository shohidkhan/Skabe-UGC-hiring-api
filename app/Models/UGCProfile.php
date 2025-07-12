<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UGCProfile extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ugcInterests()
    {
        return $this->hasMany(UGCInterest::class, 'ugc_profile_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'ugc_creator_id');
    }

    public function orders()
    {
        return $this->hasMany(Product::class, 'ugc_creator_id');
    }

    public function review(){
        return $this->hasMany(Review::class,'ugc_creator_id');
    }

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
}
