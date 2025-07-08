<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = [];

    public function ugcCreator(){
        return $this->belongsTo(UGCProfile::class,'ugc_creator_id');
    }
    public function company(){
        return $this->belongsTo(UGCProfile::class,'company_id');
    }
}
