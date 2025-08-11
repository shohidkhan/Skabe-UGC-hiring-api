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
        return $this->belongsTo(VideoLength::class,'video_length_id');
    }
    public function videoFile(){
        return $this->belongsTo(VideoFile::class,'video_file_id');
    }

    public function revision(){
        return $this->belongsTo(Revision::class,'revision_id');
    }

    public function videoQuantity(){
        return $this->belongsTo(VideoQuantity::class,'video_quantity_id');
    }
    public function videoType(){
        return $this->belongsTo(VideoType::class,'video_type_id');
    }
    public function extraVideoLength(){
        return $this->belongsTo(VideoType::class,'extra_video_length_id');
    }
    public function buyout(){
        return $this->belongsTo(Buyout::class,'buyout_id');
    }
    public function videoTypeLength(){
        return $this->belongsTo(VideoTypeLength::class,'video_type_length_id');
    }


    public function transaction(){
        return $this->hasOne(Transaction::class,'order_id');
    }
}
