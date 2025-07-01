<?php

namespace App\Http\Controllers\Api\VideoFile;

use App\Http\Controllers\Controller;
use App\Models\VideoFile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class VideoFileController extends Controller
{
    use ApiResponse;


    public function index(){
        $video_files=VideoFile::select('id','title','description')->latest()->get();

        if($video_files->isEmpty()){
            return $this->error([],'video files Not Found.',422);
        }


        return $this->success($video_files,"All video files.",422);
    }
}
