<?php

namespace App\Http\Controllers\Api\VideoFile;

use App\Http\Controllers\Controller;
use App\Models\VideoFile;
use App\Traits\ApiResponse;

class VideoFileController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $video_files = VideoFile::select('id', 'title', 'description','percentage')->latest()->get();

        if ($video_files->isEmpty()) {
            return $this->error([], 'video files Not Found.', 422);
        }

        return $this->success($video_files, 'All video files.', 200);
    }
}
