<?php

namespace App\Http\Controllers\Api\VideoLength;

use App\Http\Controllers\Controller;
use App\Models\VideoLength;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class VideoLengthController extends Controller
{
    use ApiResponse;


    public function index(){
        $video_length=VideoLength::select('id','length','icon')->latest()->get();

        if($video_length->isEmpty()){
            return $this->error([],'video lengths Not Found.',422);
        }


        return $this->success($video_length,"All video lengths.",422);
    }
}
