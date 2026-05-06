<?php

namespace App\Http\Controllers;

use App\Http\Resources\OutfitResource;
use App\Models\Outfit\Outfit;
use App\Traits\ApiResponse;

class OutfitController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $outfits = Outfit::with('items.product')->get();

        return $this->success(OutfitResource::collection($outfits));
    }
}
