<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class HomeUGCAdvantageController extends Controller
{
    public function index(Request $request) {
        $data = CMS::where('page_name', PageEnum::HOME)
            ->where('section_name', SectionEnum::HOME_ADVANTAGE)
            ->get();

        if ($request->ajax()) {
            $data = CMS::where('page_name', PageEnum::HOME)
                ->where('section_name', SectionEnum::HOME_ADVANTAGE)
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('description', function ($data) {
                    $page_content       = $data->description;
                    $short_page_content = strlen($page_content) > 160 ? substr($page_content, 0, 160) . '...' : $page_content;
                    return '<p>' . $short_page_content . '</p>';
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.home.advantage.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['description', 'action', 'status'])
                ->make(true);
        }


        return view('backend.layouts.cms.home.advantage.index', compact('data'));
    }

    public function create() {
        return view('backend.layouts.cms.home.advantage.create');
    }

    public function store(Request $request) {

        $validator = Validator::make($request->all(),[
            'description' => 'required|string',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {

            CMS::create([
                'page_name' => PageEnum::HOME,
                'section_name' => SectionEnum::HOME_ADVANTAGE,
                'description'=> $request->input('description'),
            ]);

            return to_route('admin.cms.home.advantage.index')->with('t-success', 'CMS Created');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $data = CMS::findOrFail($id);
        return view('backend.layouts.cms.home.advantage.edit', compact('data'));
    }

    public function update(Request $request, $id) {
          $validator = Validator::make($request->all(),[
            'description' => 'required|string',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $CMS = CMS::findOrFail($id);
            $CMS->update([
                'description'=> $request->input('description'),
            ]);

            return to_route('admin.cms.home.advantage.index')->with('t-success', 'CMS Updated');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function change_status(int $id) {
        $data = CMS::findOrFail($id);
        if ($data->status == 'inactive') {

            // return $data;
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }

    public function destroy(int $id) {
        $data = CMS::findOrFail($id);
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
