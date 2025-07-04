<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UGCInterest extends Model
{
    protected $guarded = [];

    public function ugcProfile()
    {
        return $this->belongsTo(UGCProfile::class, 'ugc_profile_id');
    }

    public function interest()
    {
        return $this->belongsTo(Interest::class, 'interest_id');
    }
}
