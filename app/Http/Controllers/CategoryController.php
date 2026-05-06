<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $categories = Category::where('parent_id', null)->with('children')->get();
        return $this->success($categories);
    }

}
