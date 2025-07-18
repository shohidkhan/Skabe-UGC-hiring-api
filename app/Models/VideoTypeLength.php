<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoTypeLength extends Model
{
    protected $guarded = [];


    public function videoType(){
        return $this->belongsTo(VideoType::class,'video_type_id');
    }
}
