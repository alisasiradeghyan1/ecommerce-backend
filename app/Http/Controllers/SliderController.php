<?php

namespace App\Http\Controllers;

use App\Http\Requests\Slide\SlideStoreRequest;
use App\Http\Resources\SlideResource;
use App\Models\Slide;
use App\Traits\ApiResponse;

class SliderController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = Slide::all();

        return $this->success(SlideResource::collection($data));
    }

    public function create(SlideStoreRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('slides', 'public');
        }
        $slide = Slide::create($data);

        return $this->success($slide, 'Slide created successfully');

    }
}
