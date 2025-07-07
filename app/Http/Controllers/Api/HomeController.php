<?php

namespace App\Http\Controllers\Api;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\DynamicPage;
use App\Models\Faq;
use App\Models\Portfolio;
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
        $portfolios =  Portfolio::select('id','title','video_url')->get();
        // return $portfolios;
        $data = [
            'homeBanner' => $homeBanner,
            'homeUGC' => $homeUGC,
            'homeAdvantage' => $homeAdvantage,
            'portfolios' =>$portfolios,
            'sakabeWorks' => [
                'homeSkabeUgc' =>$homeSkabeUgc,
                'homeSkabeCompany' =>$homeSkabeCompany,
            ]
            ];
        return $this->success($data,'Home page cms.',200);
    }


    // public function privacyPolicy(){


    //     return $this->success($privacyPolicy,"privacy and policy",200);
    // }
    public function faqs(){
        // Get all FAQs
        $faqs = Faq::select('id', 'question', 'answer')->get();

        return $this->success($faqs, "faqs data ", 200);
    }
    public function dynamicPages(){
        $dynamicPages = DynamicPage::select('page_title', 'page_content', 'page_slug')->get();
        if($dynamicPages->isEmpty()){
            return $this->error([],'Dynamic pages not found.',400);
        }
        return $this->success($dynamicPages, "Dynamic pages ", 200);
    }
    public function dynamicPage($slug){
        $dynamicPage = DynamicPage::where('page_slug',$slug)->first();
        if(!$dynamicPage){
            return $this->error([],'Dynamic pages not found.',400);
        }
        return $this->success($dynamicPage, "Dynamic pages", 200);
    }



}
