<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
     public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }


    public function descriptionLanguage(){
        return $this->belongsTo(Language::class,'description_language_id','id');
    }
    public function nativeLanguage(){
        return $this->belongsTo(Language::class,'native_language_id','id');
    }
}
