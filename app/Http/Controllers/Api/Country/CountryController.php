<?php

namespace App\Http\Controllers\Api\Country;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
     use ApiResponse;


    public function index(){
        $countries=Country::select('id','name')->latest()->get();

        if($countries->isEmpty()){
            return $this->error([],'countries Not Found.',422);
        }


        return $this->success($countries,"All countries .",200);
    }
}
