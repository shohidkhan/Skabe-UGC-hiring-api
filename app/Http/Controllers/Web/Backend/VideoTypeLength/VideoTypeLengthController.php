<?php

namespace App\Http\Controllers\Web\Backend\VideoTypeLength;

use App\Http\Controllers\Controller;
use App\Models\VideoType;
use App\Models\VideoTypeLength;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class VideoTypeLengthController extends Controller
{
   public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = VideoTypeLength::with('videoType')->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('video_type_id',function($data){
                    $videoType = $data->videoType;

                    return "$videoType->name";
                })
                ->addColumn('percentage',function($data){
                    $percentage = $data->percentage;

                    return "$percentage %";
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert('.$data->id.')" type="checkbox" class="form-check-input" id="customSwitch'.$data->id.'" getAreaid="'.$data->id.'" name="status"';
                    if ($data->status == 'active') {
                        $status .= 'checked';
                    }
                    $status .= '><label for="customSwitch'.$data->id.'" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="'.route('admin.video_type_length.edit', ['video_type_length' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['icon', 'action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.video_type_length.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $videoTypes = VideoType::all();


        return view('backend.layouts.video_type_length.create',compact('videoTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $request->validate([
            'video_type_id' => 'required|exists:video_types,id',
            'title' => 'required|string',
            'percentage' => 'required|numeric',
        ]);



        $video_type_length = VideoTypeLength::create([
            'title' => $request->title,
            'video_type_id' => $request->video_type_id,
            'percentage' => $request->percentage,
        ]);

        return to_route('admin.video_type_length.index')->with('t-success', 'product type created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = VideoTypeLength::findOrFail($id);
        $videoTypes = VideoType::all();
        return view('backend.layouts.video_type_length.edit', compact('data','videoTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);
       $request->validate([
            'video_type_id' => 'required|exists:video_types,id',
            'title' => 'required|string',
            'percentage' => 'required|numeric',
        ]);

        $video_type_length = VideoTypeLength::findOrFail($id);


        $video_type_length->update([
            'video_type_id' => $request->video_type_id,
            'title' => $request->title,
            'percentage' => $request->percentage,
        ]);

        return to_route('admin.video_type_length.index')->with('t-success', 'product type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video_type_length = VideoTypeLength::findOrFail($id);

        $video_type_length->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = VideoTypeLength::findOrFail($id);
        if ($data->status == 'inactive') {

            // return $data;
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        }
    }
}
