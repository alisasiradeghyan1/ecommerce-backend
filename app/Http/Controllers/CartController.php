<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\CartStoreRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $cart = Cart::with('product')->get();
        return response()->json(["items" => CartResource::collection($cart)]);
    }
    public function store(CartStoreRequest $request){
        $data = $request->validated();
        Cart::create($data);
        $cart = Cart::all();

        return response()->json(["items" => CartResource::collection($cart)]);

    }
    public function delete($id){
        Cart::where([
            'product_id' => $id,
        ])->delete();
        $cart = Cart::all();

        return response()->json(["items" => CartResource::collection($cart)]);
    }
    public function merge(Request $request)
    {
        $cartItems = $request->post('cart', []);

        foreach ($cartItems as $productId => $item) {
            $quantity = $item['quantity'] ?? 1;

            $exists = Cart::where([
                'product_id' => $productId,
            ])->first();

            if ($exists) {
                $exists->quantity += $quantity;
                $exists->save();
            } else {
                Cart::create([
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }
        }

        return response()->json([
            "message" => 'Data merged successfully'
        ]);
    }
}
