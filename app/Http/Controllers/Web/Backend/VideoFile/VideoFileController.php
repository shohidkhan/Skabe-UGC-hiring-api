<?php

namespace App\Http\Controllers\Web\Backend\VideoFile;

use App\Http\Controllers\Controller;
use App\Models\VideoFile;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VideoFileController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = VideoFile::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($data) {
                    if ($data->icon) {
                        $url = asset($data->icon);

                        return '<img src="'.$url.'" alt="image" width="50px" height="50px" style="margin-left:20px;">';
                    } else {
                        return '<span>No Image Available</span>';
                    }
                })
                ->addColumn('percentage',function($data){
                    return "$data->percentage %";
                })

                ->addColumn('description',function($data){
                    $des = $data->description;

                    return strlen($des) > 40 ? substr($des, 0, 40) . '...' : $des;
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
                              <a href="'.route('admin.video-files.edit', ['video_file' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.video_file.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.video_file.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'percentage' => 'required|numeric',
            'description' => 'nullable|string|max:1000',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $iconName = null;
        if ($request->hasFile('icon')) {
            $icon = $request->file('icon');
            $iconName = uploadImage($icon, 'video_files');
        }

        $video_file = VideoFile::create([
            'title' => $request->title,
            'percentage' => $request->percentage,
            'description' => $request->description,
            'icon' => $iconName,
        ]);

        return to_route('admin.video-files.index')->with('t-success', 'Video files created successfully!');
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
        $data = VideoFile::findOrFail($id);

        return view('backend.layouts.video_file.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);
        $request->validate([
            'title' => 'required|string|max:255',
            'percentage' => 'required|numeric',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // dd($request->hasFile('icon'));

        $video_file = VideoFile::findOrFail($id);

        if ($request->hasFile('icon')) {
            // Delete old icon if it exists
            if ($video_file->icon) {
                $previousImagePath = public_path($video_file->icon);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Upload new image
            $image = $request->file('icon');
            $imageName = uploadImage($image, 'video_files'); // Should return relative path like 'icons/filename.png'

        } else {
            // Keep existing icon
            $imageName = $video_file->icon; // ✅ Fixed typo: was `$video_file->icons`
        }

        $video_file->title = $request->title;
        $video_file->percentage = $request->percentage;
        $video_file->description = $request->description;
        $video_file->icon = $imageName;
        $video_file->save();

        return to_route('admin.video-files.index')->with('t-success', 'video files updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video_file = VideoFile::findOrFail($id);
        if ($video_file->icon) {
            $previousImagePath = public_path($video_file->icon);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $video_file->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = VideoFile::findOrFail($id);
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
