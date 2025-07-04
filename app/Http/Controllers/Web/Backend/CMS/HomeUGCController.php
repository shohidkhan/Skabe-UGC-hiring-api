<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeUGCController extends Controller
{
    public function index()
    {
        $data = CMS::where('page_name', PageEnum::HOME)
            ->where('section_name', SectionEnum::HOME_UGC)
            ->first();

        return view('backend.layouts.cms.home.ugc.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'creators' => 'nullable|string',
            'brands' => 'nullable|string',
            'satisfaction' => 'nullable|numeric|min:0|max:100',
            'projects' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = CMS::where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_UGC)->first();

        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_UGC],
            [
                'title' => $request->title,
                'description' => $request->description,
                'creators' => $request->creators,
                'brands' => $request->brands,
                'satisfaction' => $request->satisfaction,
                'projects' => $request->projects,
            ]
        );

        if ($data) {
            return redirect()->back()->with('t-success', 'Home UGC updated successfully.');
        } else {
            return redirect()->back()->with('t-success', 'Home UGC created successfully.');
        }
    }
}
