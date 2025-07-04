<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class HomeBannerController extends Controller
{
    public function index()
    {
        $data = CMS::where('page_name', PageEnum::HOME)
            ->where('section_name', SectionEnum::HOME_BANNER)
            ->first();

        return view('backend.layouts.cms.home.banner.index', compact('data'));
    }

    public function store(Request $request)
    {
        $data = CMS::where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_BANNER)->first();

        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_BANNER],
            [
                'sub_title' => $request->sub_title,
                'title' => $request->title,
                'description' => $request->description,
            ]
        );

        if ($data) {
            return redirect()->back()->with('t-success', 'Home Banner updated successfully.');
        } else {
            return redirect()->back()->with('t-success', 'Home Banner created successfully.');
        }
    }
}
