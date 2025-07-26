<?php

namespace App\Http\Controllers\Web\Backend\OurVideo;

use App\Http\Controllers\Controller;
use App\Models\OurVideo;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class OurVideoController extends Controller
{
   public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = OurVideo::all();

            return DataTables::of($data)
                ->addIndexColumn()


                ->addColumn('video_url', function ($data) {
                    if ($data->video_url) {
                        $url = asset($data->video_url);
                        return '<video width="200" height="80" controls>
                                    <source src="' . $url . '" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>';
                    } else {
                        return '<span>No Video Available</span>';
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
                              <a href="'.route('admin.our_video.edit', ['our_video' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['icon', 'action', 'status','video_url'])
                ->make(true);
        }

        return view('backend.layouts.our_video.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {



        return view('backend.layouts.our_video.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $request->validate([
            'title' => 'required|string',
            'video_url' => 'required'
        ]);

        $videoUrlName = null;
        if ($request->hasFile('video_url')) {
            $video_url = $request->file('video_url');
            $videoUrlName = uploadImage($video_url, 'home_video');
        }

        $our_video = OurVideo::create([
            'title' => $request->title,
            'video_url' => $videoUrlName,
        ]);

        return to_route('admin.our_video.index')->with('t-success', 'product type created successfully!');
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
        $data = OurVideo::findOrFail($id);
        return view('backend.layouts.our_video.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request->icon);

         $request->validate([
            'title' => 'required|string',
            'video_url' => 'required'
        ]);

        $our_video = OurVideo::findOrFail($id);

         if ($request->hasFile('video_url')) {
            // Delete old icon if it exists
            if ($our_video->icon) {
                $previousImagePath = public_path($our_video->video_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Upload new image
            $image = $request->file('video_url');
            $imageName = uploadImage($image, 'home_video'); // Should return relative path like 'icons/filename.png'

        } else {
            // Keep existing icon
            $imageName = $our_video->video_url; // ✅ Fixed typo: was `$video_file->icons`
        }


        $our_video->update([
            'title' => $request->title,
            'video_url' => $imageName,
        ]);

        return to_route('admin.our_video.index')->with('t-success', 'product type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $our_video = OurVideo::findOrFail($id);

        $our_video->delete();

        return response()->json([
            'success' => true,
            'message' => 'product type deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = OurVideo::findOrFail($id);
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
