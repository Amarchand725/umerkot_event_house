<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Database\Eloquent\Model;

abstract class PublicContentController extends Controller
{
    protected function collection(
        Request $request,
        Builder $query,
        string $resourceClass
    ): AnonymousResourceCollection {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = (int) ($validated['per_page'] ?? 15);

        return $resourceClass::collection($query->paginate($perPage))
            ->additional(['success' => true]);
    }

    protected function item(Model $model, string $resourceClass): JsonResource
    {
        return (new $resourceClass($model))->additional(['success' => true]);
    }
}
