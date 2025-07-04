<?php

namespace App\Http\Controllers\Api\UGCCreator;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\UGCProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $ugcCreator = UGCProfile::where('user_id', auth()->user()->id)->first();
        $products = Product::select('id', 'ad_name', 'video_type', 'video_length_id', 'quantity', 'revision', 'language_id', 'delivery_length', 'price')->with('language:id,name', 'videoLength:id,length')->where('ugc_creator_id', $ugcCreator->id)->get();

        if ($products->isEmpty()) {
            return $this->error([], 'Price not found', 404);
        }

        return $this->success($products, 'Ugc Creator Prices.', 200);
    }

    public function store(Request $request)
    {

        $ugcCreator = UGCProfile::where('user_id', auth()->user()->id)->first();
        if (! $ugcCreator) {
            return $this->error([], 'Please Complete your profile before you set price.', 422);
        }

        $products = Product::where('ugc_creator_id', $ugcCreator->id)->get();

        if ($products->count() >= 3) {
            return $this->error([], 'You can not set price more than three.', 422);
        }

        $validator = Validator::make($request->all(), [
            'ad_name' => 'required|not_regex:/[^A-Za-z0-9 ]/',
            'video_type' => 'required|string',
            'video_length_id' => 'required|exists:video_lengths,id',
            'price' => 'required|numeric',
            'delivery_length' => 'required|numeric',
            'language_id' => 'required|exists:languages,id',
            'revision' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $product = Product::create([
            'ugc_creator_id' => $ugcCreator->id,
            'ad_name' => $request->ad_name,
            'video_type' => $request->video_type,
            'video_length_id' => $request->video_length_id,
            'price' => $request->price,
            'language_id' => $request->language_id,
            'delivery_length' => $request->delivery_length,
            'revision' => $request->revision,
            'quantity' => $request->quantity,
        ]);

        return $this->success($product, 'UGC Set Price created successfully.', 200);
    }

    public function show($id)
    {
        $ugcCreator = UGCProfile::where('user_id', auth()->user()->id)->first();
        $product = Product::where('id', $id)->where('ugc_creator_id', $ugcCreator->id)->first();

        if (! $product) {
            return $this->error([], 'Price not found', 404);
        }

        return $this->success($product, 'Ugc Creator Prices.', 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'ad_name' => 'required|not_regex:/[^A-Za-z0-9 ]/',
            'video_type' => 'required|string',
            'video_length_id' => 'required|exists:video_lengths,id',
            'price' => 'required|numeric',
            'delivery_length' => 'required|numeric',
            'language_id' => 'required|exists:languages,id',
            'revision' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $ugcCreator = UGCProfile::where('user_id', auth()->user()->id)->first();
        $product = Product::where('id', $id)->where('ugc_creator_id', $ugcCreator->id)->first();

        if (! $product) {
            return $this->error([], 'Price not found', 404);
        }

        $product->update([
            'ugc_creator_id' => $ugcCreator->id,
            'ad_name' => $request->ad_name,
            'video_type' => $request->video_type,
            'video_length_id' => $request->video_length_id,
            'price' => $request->price,
            'language_id' => $request->language_id,
            'delivery_length' => $request->delivery_length,
            'revision' => $request->revision,
            'quantity' => $request->quantity,
        ]);

        return $this->success($product,'Ugc Creator Price updated.',200);
    }
}
