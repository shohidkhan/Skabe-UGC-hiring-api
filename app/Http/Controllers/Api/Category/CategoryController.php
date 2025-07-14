<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $categories = Category::select('id', 'name','type')->where('type','company')->latest()->get();

        if ($categories->isEmpty()) {
            return $this->error([], 'Categories Not Found.', 422);
        }

        return $this->success($categories, 'All recent categories.', 200);
    }
    public function show()
    {
        $categories = Category::select('id', 'name','type')->where('type','ugc')->latest()->get();

        if ($categories->isEmpty()) {
            return $this->error([], 'Categories Not Found.', 422);
        }

        return $this->success($categories, 'All recent categories.', 200);
    }
}
