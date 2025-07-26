<?php

namespace App\Http\Controllers\Api\OurVideo;

use App\Http\Controllers\Controller;
use App\Models\OurVideo;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class OurVideoController extends Controller
{
    use ApiResponse;


    public function index(){
        $ourVideos = OurVideo::latest()->take(2)->get();

        if($ourVideos->isEmpty()){
            return $this->error([],'video not found',201);
        }

        return $this->success($ourVideos,'Our Videos',200);
    }
}
