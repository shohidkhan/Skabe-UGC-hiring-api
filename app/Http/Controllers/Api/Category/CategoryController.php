<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponse;


    public function index(){
        $categories=Category::select('id','name')->latest()->get();

        if($categories->isEmpty()){
            return $this->error([],'Categories Not Found.',422);
        }


        return $this->success($categories,"All recent categories.",200);
    }
}
