<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UGCProfile extends Model
{
    protected $guarded=[];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function ugcInterests(){
        return $this->hasMany(UGCInterest::class,'ugc_profile_id');
    }

}
