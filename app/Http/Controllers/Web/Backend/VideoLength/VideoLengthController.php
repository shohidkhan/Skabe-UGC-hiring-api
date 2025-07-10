<?php

namespace App\Http\Controllers\Web\Backend\VideoLength;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use App\Models\VideoLength;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class VideoLengthController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = VideoLength::with('productType')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('length', function ($data) {
                    return "{$data->length}";
                })
                ->addColumn('product_type_id', function ($data) {
                    $product_type = $data->productType;
                    return "{$product_type->name}";
                })
                ->addColumn('icon', function ($data) {
                    if ($data->icon) {
                        $url = asset($data->icon);

                        return '<img src="'.$url.'" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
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
                              <a href="'.route('admin.video-lengths.edit', ['video_length' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.video_length.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product_types =  ProductType::all();
        return view('backend.layouts.video_length.create',compact('product_types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_type_id' => 'required|exists:product_types,id',
            'length' => 'required|numeric|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // if ($validator->fails()) {
        //     return redirect()->back()->with('t-error',$validator->errors()->first())->withInput();
        // }

        $iconName = null;
        if ($request->hasFile('icon')) {
            $icon = $request->file('icon');
            $iconName = uploadImage($icon, 'video_length');
        }

        $video_length = VideoLength::create([
            'product_type_id' => $request->product_type_id,
            'length' => $request->length,
            'icon' => $iconName,
        ]);

        return to_route('admin.video-lengths.index')->with('t-success', 'product type created successfully!');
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
        $data = VideoLength::findOrFail($id);
        $product_types =  ProductType::all();

        return view('backend.layouts.video_length.edit', compact('data','product_types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);
        $request->validate([
            'product_type_id' => 'required|exists:product_types,id',
            'length' => 'required|numeric|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // if ($validator->fails()) {
        //     return redirect()->back()->with('t-error',$validator->errors());
        // }

        // dd($request->hasFile('icon'));

        $video_length = VideoLength::findOrFail($id);

        if ($request->hasFile('icon')) {
            // Delete old icon if it exists
            if ($video_length->icon) {
                $previousImagePath = public_path($video_length->icon);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Upload new image
            $image = $request->file('icon');
            $imageName = uploadImage($image, 'video_length'); // Should return relative path like 'icons/filename.png'

        } else {
            // Keep existing icon
            $imageName = $video_length->icon; // ✅ Fixed typo: was `$video_length->icons`
        }

        $video_length->length = $request->length;
        $video_length->icon = $imageName;
        $video_length->save();

        return to_route('admin.video-lengths.index')->with('t-success', 'product type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video_length = VideoLength::findOrFail($id);
        if ($video_length->icon) {
            $previousImagePath = public_path($video_length->icon);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $video_length->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = VideoLength::findOrFail($id);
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
