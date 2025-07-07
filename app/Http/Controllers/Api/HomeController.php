<?php

namespace App\Http\Controllers\Api;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;

    public function index(){
        $homeBanner = CMS::select('title','sub_title','description')->where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_BANNER)->first();

        $homeUGC = CMS::select('creators','brands','description','satisfaction','projects')->where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_UGC)->first();
        $homeAdvantage = CMS::select('description')->where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_ADVANTAGE)->get();

        $homeSkabeUgc =  CMS::where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_SKABE)->where('type','ugc')->get();
        $homeSkabeCompany =  CMS::where('page_name',PageEnum::HOME)->where('section_name',SectionEnum::HOME_SKABE)->where('type','company')->get();

        $data = [
            'homeBanner' => $homeBanner,
            'homeUGC' => $homeUGC,
            'homeAdvantage' => $homeAdvantage,
            'sakabeWorks' => [
                'homeSkabeUgc' =>$homeSkabeUgc,
                'homeSkabeCompany' =>$homeSkabeCompany,
            ]
            ];
        return $this->success($data,'Home page cms.',200);
    }
}
