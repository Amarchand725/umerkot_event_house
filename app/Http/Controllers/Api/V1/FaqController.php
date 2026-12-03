<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\FaqResource;
use App\Modules\FrequentlyAskedQuestion\Models\FrequentlyAskedQuestion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FaqController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = FrequentlyAskedQuestion::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->orderBy('id');

        return $this->collection($request, $query, FaqResource::class);
    }

    public function show(string $ulid)
    {
        $faq = FrequentlyAskedQuestion::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->firstOrFail();

        return $this->item($faq, FaqResource::class);
    }
}
