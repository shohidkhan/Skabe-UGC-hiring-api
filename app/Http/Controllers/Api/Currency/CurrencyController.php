<?php

namespace App\Http\Controllers\Api\Currency;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
     use ApiResponse;


    public function index(){
        $currencies=Currency::select('id','name')->latest()->get();

        if($currencies->isEmpty()){
            return $this->error([],'currencies Not Found.',422);
        }


        return $this->success($currencies,"All currencies .",200);
    }
}
