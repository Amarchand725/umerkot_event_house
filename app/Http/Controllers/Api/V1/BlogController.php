<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\BlogResource;
use App\Modules\Blog\Models\Blog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BlogController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Blog::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'published'))
            ->with('attachment')
            ->orderByDesc('id');

        return $this->collection($request, $query, BlogResource::class);
    }

    public function show(string $ulid)
    {
        $blog = Blog::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'published'))
            ->with('attachment')
            ->firstOrFail();

        return $this->item($blog, BlogResource::class);
    }
}
