<?php

namespace App\Http\Controllers\Web\Backend\ExtraVideoLength;

use App\Http\Controllers\Controller;
use App\Models\ExtraVideoLength;
use App\Models\VideoQuantity;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ExtraVideoLengthController extends Controller
{

     public function index(Request $request){
        if ($request->ajax()) {

            $data = ExtraVideoLength::with('videoQuantity')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('video_quantity_id',function($data){
                    $videoQty = $data->videoQuantity;

                    return "$videoQty->quantity";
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
                              <a href="'.route('admin.extra_video_length.edit', ['extra_video_length' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns([ 'action', 'status','video_quantity_id','percentage'])
                ->make(true);
        }

        return view('backend.layouts.extra_video_length.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        $videoQuantities = VideoQuantity::all();
        return view('backend.layouts.extra_video_length.create',compact('videoQuantities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate([
            'video_quantity_id' => 'required|exists:video_quantities,id',
            'title' => 'required|string',
            'percentage' => 'required|numeric',
        ]);
        $extra_video_length = ExtraVideoLength::create([
            'video_quantity_id' => $request->video_quantity_id,
            'title' => $request->title,
            'percentage' => $request->percentage,
        ]);

        return to_route('admin.extra_video_length.index')->with('t-success', 'Extra video length created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id){
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id){
        $data = ExtraVideoLength::findOrFail($id);
        $videoQuantities = VideoQuantity::all();
        return view('backend.layouts.extra_video_length.edit', compact('data','videoQuantities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){

        // dd($request->icon);
         $request->validate([
            'video_quantity_id' => 'required|exists:video_quantities,id',
            'title' => 'required|string',
            'percentage' => 'required|numeric',
        ]);

        // dd($request->hasFile('icon'));

        $extra_video_length = ExtraVideoLength::findOrFail($id);



        $extra_video_length->video_quantity_id = $request->video_quantity_id;
        $extra_video_length->title = $request->title;
        $extra_video_length->percentage = $request->percentage;
        $extra_video_length->save();

        return to_route('admin.extra_video_length.index')->with('t-success', 'Extra video length  updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
        $extra_video_length = ExtraVideoLength::findOrFail($id);

        $extra_video_length->delete();

        return response()->json([
            'success' => true,
            'message' => 'Extra video length deleted successfully.',
        ]);
    }

    public function status($id){
        $data = ExtraVideoLength::findOrFail($id);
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
