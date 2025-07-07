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
    public function pages(){
        // Get all dynamic pages
        $privacyPolicyPages = DynamicPage::select('page_title', 'page_content', 'page_slug')->get();

        // Get all FAQs
        $faqs = Faq::select('id', 'question', 'answer')->get();
        // var
        // return $faqs;

        // Create the FAQ page structure
        $faqPage = [
            'page_title' => 'Frequently Asked Questions (FAQ)',
            'page_content' => null,
            'page_slug' => 'faqs',
            'faqs' => $faqs,
        ];

        // Convert dynamic pages collection to array
        $pages = $privacyPolicyPages->toArray();
        // return $privacyPolicyPages;
        // dd(var_dump($pages));
        // Append the FAQ page to the array
        $pages[] = $faqPage;

        // Build response
        $data = [
            'dynamic_pages' => $pages,
        ];

        return $this->success($data, "Pages ", 200);
    }

}
