<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\ReviewResource;
use App\Modules\Review\Models\Review;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReviewController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Review::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with(['customer', 'event.eventCategory'])
            ->orderByDesc('id');

        return $this->collection($request, $query, ReviewResource::class);
    }

    public function show(string $ulid)
    {
        $review = Review::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with(['customer', 'event.eventCategory'])
            ->firstOrFail();

        return $this->item($review, ReviewResource::class);
    }
}
