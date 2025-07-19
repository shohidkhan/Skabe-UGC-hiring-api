<?php

namespace App\Http\Controllers\Api\ProductType;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use App\Models\VideoType;
use App\Models\VideoTypeLength;
use App\Traits\ApiResponse;

class ProductTypeController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $productTypes = VideoType::select('id', 'name')->latest()->get();
        if ($productTypes->isEmpty()) {
            return $this->error([], 'Product Types Not Found.', 422);
        }

        return $this->success($productTypes, 'All recent product types.', 422);
    }

    public function videoTypeWiseVideoLength($id)  {
        $videoTypeLengths =  VideoTypeLength::with('videoType')->where('video_type_id',$id)->get();

        if($videoTypeLengths->isEmpty()){
            return $this->error([],'Video type length not found.',400);
        }
        return $this->success($videoTypeLengths,'Video type length.',200);
    }
}
