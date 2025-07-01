<?php

namespace App\Http\Controllers\Api\ProductType;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    use ApiResponse;


    public function index(){
        $productTypes = ProductType::select('id','name','icon')->latest()->get();
         if($productTypes->isEmpty()){
            return $this->error([],'Product Types Not Found.',422);
        }
         return $this->success($productTypes,"All recent product types.",422);
    }
}
