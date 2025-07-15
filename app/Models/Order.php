<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public function ugcCreator()
    {
        return $this->belongsTo(UGCProfile::class, 'ugc_creator_id');
    }

    public function company()
    {
        return $this->belongsTo(CompanyProfile::class, 'company_id');
    }

    // public function product()
    // {
    //     return $this->belongsTo(Product::class, 'product_id');
    // }


    public function videoLength(){
        return $this->belongsTo(VideoLength::class,'video_length');
    }
    public function videoFile(){
        return $this->belongsTo(VideoFile::class,'video_file_id');
    }
}
