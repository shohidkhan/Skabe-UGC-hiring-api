<?php

namespace App\Http\Controllers\Api\Language;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    use ApiResponse;


    public function index(){
        $languages=Language::select('id','name')->latest()->get();

        if($languages->isEmpty()){
            return $this->error([],'languages Not Found.',422);
        }


        return $this->success($languages,"All languages .",200);
    }
}
