<?php

namespace App\Http\Controllers\Web\Backend\VideoQuantity;

use App\Http\Controllers\Controller;
use App\Models\VideoQuantity;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class VideoQuantityController extends Controller
{
     public function index(Request $request){
        if ($request->ajax()) {

            $data = VideoQuantity::all();

            return DataTables::of($data)
                ->addIndexColumn()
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
                              <a href="'.route('admin.video_quantity.edit', ['video_quantity' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns([ 'action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.video_quantity.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        return view('backend.layouts.video_quantity.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate([
            'quantity' => 'numeric|required',
        ]);
        $video_quantity = VideoQuantity::create([
            'quantity' => $request->quantity,
        ]);

        return to_route('admin.video_quantity.index')->with('t-success', 'Video files created successfully!');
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
        $data = VideoQuantity::findOrFail($id);

        return view('backend.layouts.video_quantity.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){

        // dd($request->icon);
        $request->validate([
            'quantity' => 'numeric|required',
        ]);

        // dd($request->hasFile('icon'));

        $video_quantity = VideoQuantity::findOrFail($id);



        $video_quantity->quantity = $request->quantity;
        $video_quantity->save();

        return to_route('admin.video_quantity.index')->with('t-success', 'video files updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
        $video_quantity = VideoQuantity::findOrFail($id);

        $video_quantity->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id){
        $data = VideoQuantity::findOrFail($id);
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
