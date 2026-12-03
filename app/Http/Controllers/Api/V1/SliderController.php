<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\SliderResource;
use App\Modules\Slider\Models\Slider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SliderController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Slider::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with('attachment')
            ->orderByDesc('id');

        return $this->collection($request, $query, SliderResource::class);
    }

    public function show(string $ulid)
    {
        $slider = Slider::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with('attachment')
            ->firstOrFail();

        return $this->item($slider, SliderResource::class);
    }
}
