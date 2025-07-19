<?php

namespace App\Http\Controllers\Api\VideoLength;

use App\Http\Controllers\Controller;
use App\Models\Buyout;
use App\Models\Revision;
use App\Models\VideoFile;
use App\Models\VideoLength;
use App\Traits\ApiResponse;

class VideoLengthController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $video_lengths = VideoLength::select('id', 'length', 'percentage','icon')->latest()->get();
        $buyOut = Buyout::first();
        $videoRevisions = Revision::all();
        $videoFile  = VideoFile::all();

        // if ($video_length->isEmpty()) {
        //     return $this->error([], 'video lengths Not Found.', 422);
        // }
        $data = [
            'video_lengths' => $video_lengths,
            'buyOut' => $buyOut,
            'videoRevisions' => $videoRevisions,
            'videoFile' => $videoFile,
        ];

        return $this->success($data, 'All video lengths.', 200);
    }

    // public function typeWiseVideoLength($id){
    //     $videoLengths =  VideoLength::select('id', 'length')->where('product_type_id',$id)->get();

    //     if($videoLengths->isEmpty()){
    //         return $this->error([],'Data not found', 422);
    //     }

    //     return $this->success($videoLengths,'Video Lengths type wise.',200);
    // }
}
