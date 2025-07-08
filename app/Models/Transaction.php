<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $guarded = [];

    public function ugcCreator(){
        return $this->belongsTo(UGCProfile::class,'ugc_creator_id');
    }

    public function order(){
        return $this->belongsTo(Order::class,'order_id');
    }
}
