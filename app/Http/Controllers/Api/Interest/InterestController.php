<?php

namespace App\Http\Controllers\Api\Interest;

use App\Http\Controllers\Controller;
use App\Models\Interest;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class InterestController extends Controller
{
    use ApiResponse;


    public function index(){
        $interests=Interest::select('id','name')->latest()->get();

        if($interests->isEmpty()){
            return $this->error([],'Interests Not Found.',422);
        }


        return $this->success($interests,"All Interest .",200);
    }
}
