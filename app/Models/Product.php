<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function ugcCreator()
    {
        return $this->belongsTo(UGCProfile::class, 'ugc_creator_id');
    }

    public function videoLength()
    {
        return $this->belongsTo(VideoLength::class, 'video_length_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'product_id');
    }
}
