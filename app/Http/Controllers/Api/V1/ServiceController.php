<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\ServiceResource;
use App\Modules\Service\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ServiceController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Service::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with('unit')
            ->orderBy('name');

        return $this->collection($request, $query, ServiceResource::class);
    }

    public function show(string $ulid)
    {
        $service = Service::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with('unit')
            ->firstOrFail();

        return $this->item($service, ServiceResource::class);
    }
}
