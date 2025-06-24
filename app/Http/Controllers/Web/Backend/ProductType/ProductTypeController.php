<?php

namespace App\Http\Controllers\Web\Backend\ProductType;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class ProductTypeController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = ProductType::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($data) {
                    if ($data->icon) {
                        $url = asset($data->icon);
                        return '<img src="' . $url . '" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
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
                              <a href="' . route('admin.product-types.edit', ['product_type' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['icon', 'action', 'status'])
                ->make(true);
        }
        return view('backend.layouts.product_type.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.product_type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator=Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $iconName = null;
        if ($request->hasFile('icon')) {
                $icon                        = $request->file('icon');
                $iconName                    = uploadImage($icon, 'icons');
        }

        $product_type=ProductType::create([
            'name' => $request->name,
            'icon' => $iconName,
        ]);

        return to_route('admin.product-types.index')->with('t-success', 'product type created successfully!');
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
        $data = ProductType::findOrFail($id);
        return view('backend.layouts.product_type.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);
        $validator=Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            // 'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('t-error',$validator->errors());
        }

        // dd($request->hasFile('icon'));

        $product_type = ProductType::findOrFail($id);


        if ($request->hasFile('icon')) {
            // Delete old icon if it exists
            if ($product_type->icon) {
                $previousImagePath = public_path($product_type->icon);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Upload new image
            $image = $request->file('icon');
            $imageName = uploadImage($image, 'icons'); // Should return relative path like 'icons/filename.png'

        } else {
            // Keep existing icon
            $imageName = $product_type->icon; // ✅ Fixed typo: was `$product_type->icons`
        }

        $product_type->update([
            'name' => $request->name,
            'icon' =>  $imageName,
        ]);

        return to_route('admin.product-types.index')->with('t-success', 'product type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product_type= ProductType::findOrFail($id);
        if ($product_type->icon) {
            $previousImagePath = public_path($product_type->icon);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $product_type->delete();
        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function  status($id){
        $data = ProductType::findOrFail($id);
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
}
