<?php

namespace App\Http\Controllers\Api\UGCCreator;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PortfolioController extends Controller
{
    use ApiResponse;

    public function index()
    {
        // return 'ok';
        $user = auth()->user();
        $portfolios = Portfolio::select('id', 'title', 'video_url')->where('user_id', $user->id)->latest()->get();

        if ($portfolios->isEmpty()) {
            return $this->error([], 'Portfolios not found.', 200);
        }

        return $this->success($portfolios, 'Fetched all portfolios.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'video_url' => 'required|file|mimes:mp4,mov,ogg,qt,webm,avi|max:102400',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        // $request
        if ($request->hasFile('video_url')) {
            $fileName = storeFile($request->file('video_url'), 'portfolio');
        }

        $portfolio = Portfolio::create([
            'user_id' => auth()->user()->id,
            'title' => $request->title,
            'video_url' => $fileName,
        ]);

        return $this->success($portfolio, 'Portfolio created successfully.', 200);
    }

    public function show($id)
    {
        // return 'ok';
        $user = auth()->user();
        $portfolio = Portfolio::select('id', 'user_id', 'title', 'video_url')->where('id', $id)->where('user_id', $user->id)->first();

        if (! $portfolio) {
            return $this->error([], 'Portfolio not found', 200);
        }

        return $this->success($portfolio, 'Fetched the portfolio.', 200);
    }

    public function update(Request $request, $id)
    {
        // dd($request->title);
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'video_url' => 'nullable|file|mimes:mp4,mov,ogg,qt,webm,avi|max:102400',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();
        $portfolio = Portfolio::find($id);
        if (! $portfolio) {
            return $this->error([], 'Portfolio not found', 422);
        }

        if ($request->hasFile('video_url')) {
            $videoUrlPath = public_path($portfolio->video_url);

            if (file_exists($videoUrlPath)) {
                unlink($videoUrlPath);
            }

            $fileName = storeFile($request->file('video_url'), 'portfolio');
        } else {
            $fileName = $portfolio->video_url;
        }

        $portfolio->update([
            'title' => $request->title,
            'video_url' => $fileName,
        ]);

        return $this->success($portfolio, ' The portfolio updated successfully.', 200);
    }

    public function destroy($id)
    {
        $user = auth()->user();
        $portfolio = Portfolio::find($id);

        if (! $portfolio) {
            return $this->error([], 'Portfolio not found', 200);
        }

        if ($portfolio->video_url) {
            $videoUrlPath = public_path($portfolio->video_url);
            if (file_exists($videoUrlPath)) {
                unlink($videoUrlPath);
            }
        }

        $portfolio->delete();

        return $this->success($portfolio, 'Deleted the portfolio.', 200);
    }

    public function download($id)
    {
        $user = auth()->user();
        $portfolio = Portfolio::where('id', $id)->where('user_id', $user->id)->first();
        // return $portfolio;
        if (! $portfolio) {
            return $this->error([], 'Portfolio not found', 422);
        }

        $storagePath = str_replace('storage/', '', $portfolio->video_url);
        if ($portfolio->video_url) {
            // return $storagePath;
            if (! Storage::disk('public')->exists($storagePath)) {
                return response()->json(['message' => 'Video not found.'],200);
            }
        }

        return response()->json([
            'download_url' => asset($portfolio->video_url), // returns full URL like http://yourdomain.com/storage/portfolio/filename.mp4
        ]);
    }

    public function allPortfolios()
    {
        $portfolios = Portfolio::select('id', 'title', 'video_url')->latest()->get();

        if ($portfolios->isEmpty()) {
            return $this->error([], 'Portfolios not found.', 200);
        }

        return $this->success($portfolios, 'Fetched all portfolios.');
    }
}