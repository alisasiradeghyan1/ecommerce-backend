<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $sortBy = $request->sortBy;
        $search = $request->search;
        $filter = $request->filter;
        $ids = $request->ids;
        $category_id = $request->category_id;

        $products = Product::withExists([
            'favorites as is_favorite' => function ($q) {
                $q->where('user_id', auth()->id());
            }
        ])->withExists([
            'cart as is_added' => function ($q) {
                $q->where('user_id', auth()->id());
            }
        ])->when($ids, function ($q) use ($ids) {
            $q->whereIn('id', $ids);
        })->when($category_id, function ($q) use ($category_id) {
            $q->where('category_id', $category_id);
        })->when($filter === 'favorites', function ($q) {
            $q->whereHas('favorites', function ($q) {
                $q->where('user_id', auth()->id());
            });
        })->when($sortBy && $sortBy != '-price', fn($q) => $q->orderBy($sortBy))
            ->when($request->filled('search'), function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%");
            })->when($sortBy === '-price', fn($q) => $q->orderByDesc('price'))->paginate(12);
        return $this->success(ProductResource::collection($products));
    }

    public function show($id)
    {
        $product = Product::find($id);
        return $this->success(new ProductResource($product));
    }

    public function relatedItems(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::find($productId);
        $items = Product::where('category_id', $product->category_id)->where('id', '!=', $productId)->get();
        return $this->success(ProductResource::collection($items));
    }
    public function bestSellers()
    {
        $items = Product::take(10)->get();
        return $this->success(ProductResource::collection($items));
    }
    public function newArrivals()
    {
        $items = Product::take(5)->get();
        return $this->success(ProductResource::collection($items));
    }
}
