<?php

namespace App\Http\Controllers\Api\VideoQuantity;

use App\Http\Controllers\Controller;
use App\Models\ExtraVideoLength;
use App\Models\VideoQuantity;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class VideoQuantityController extends Controller
{
    use ApiResponse;

    public function index(){
        $videoQuantities = VideoQuantity::all();

        if($videoQuantities->isEmpty()){
            return $this->error([],'Video Quantity Not found.',400);
        }

         return $this->success($videoQuantities,'Video Quantity  found.',200);
    }

    public function videoQuantityWiseExtraLength($id)  {
        $extraVideoLengths = ExtraVideoLength::where('video_quantity_id',$id)->get();

        if($extraVideoLengths->isEmpty()){
            return $this->error([],'Extra video lengths Not found.',400);
        }

         return $this->success($extraVideoLengths,'Extra video lengths  found.',200);

    }
}
