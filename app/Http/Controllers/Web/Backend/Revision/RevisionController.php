<?php

namespace App\Http\Controllers\Web\Backend\Revision;

use App\Http\Controllers\Controller;
use App\Models\Revision;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class RevisionController extends Controller
{
      public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = Revision::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('length', function ($data) {
                    return "{$data->length} seconds";
                })
                 ->addColumn('percentage',function($data){
                    return "$data->percentage %";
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
                              <a href="'.route('admin.revision.edit', ['revision' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['icon', 'length', 'action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.revision.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.revision.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate( [
            'revision' => 'required|numeric|max:255',
            'percentage' => 'required|numeric',
        ]);
        // if ($validator->fails()) {
        //     return redirect()->back()->with('t-error',$validator->errors()->first())->withInput();
        // }




        $revision = Revision::create([
            'revision' => $request->revision,
            'percentage' => $request->percentage,
        ]);

        return to_route('admin.revision.index')->with('t-success', 'video length created successfully!');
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
        $data = Revision::findOrFail($id);

        return view('backend.layouts.revision.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);
          $request->validate( [
            'revision' => 'required|numeric|max:255',
            'percentage' => 'required|numeric',
        ]);
        // if ($validator->fails()) {
        //     return redirect()->back()->with('t-error',$validator->errors());
        // }

        // dd($request->hasFile('icon'));

        $revision = Revision::findOrFail($id);


        $revision->revision = $request->revision;
        $revision->percentage = $request->percentage;
        $revision->save();

        return to_route('admin.revision.index')->with('t-success', 'video length updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $revision = Revision::findOrFail($id);

        $revision->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = Revision::findOrFail($id);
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
