<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\GalleryResource;
use App\Modules\Gallery\Models\Gallery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class GalleryController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Gallery::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'published'))
            ->with('attachments')
            ->orderByDesc('id');

        return $this->collection($request, $query, GalleryResource::class);
    }

    public function show(string $ulid)
    {
        $gallery = Gallery::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'published'))
            ->with('attachments')
            ->firstOrFail();

        return $this->item($gallery, GalleryResource::class);
    }
}
