<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $product_id = $request->input('product_id');
        Favorite::create([
            'product_id' => $product_id,
        ]);

        return response()->noContent();

    }
    public function delete($id)
    {
        Favorite::where([
            'product_id' => $id,
        ])->delete();

        return response()->noContent();

    }
    public function merge(Request $request)
    {
        $items = $request->post('favorites', []);

        foreach ($items as $productId) {

            $exists = Favorite::where([
                'product_id' => $productId,
            ])->first();

            if (!$exists) {
                Favorite::create([
                    'product_id' => $productId,
                ]);
            }
        }

        return response()->json([
            "message" => 'Data merged successfully'
        ]);
    }
}
