<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraVideoLength extends Model
{
    protected $guarded =  [];

    public function videoQuantity(){
        return $this->belongsTo(VideoQuantity::class,'video_quantity_id');
    }
}
