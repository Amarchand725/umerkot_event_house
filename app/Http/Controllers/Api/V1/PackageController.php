<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\PackageResource;
use App\Modules\Package\Models\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PackageController extends PublicContentController
{
    public function index(Request $request)
    {
        $query = Package::query()
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with(['inventoryItems.inventoryItem', 'inventoryItems.service'])
            ->orderBy('name');

        return $this->collection($request, $query, PackageResource::class);
    }

    public function show(string $ulid)
    {
        $package = Package::query()
            ->where('ulid', $ulid)
            ->whereHas('status', fn (Builder $status) => $status->where('name', 'active'))
            ->with(['inventoryItems.inventoryItem', 'inventoryItems.service'])
            ->firstOrFail();

        return $this->item($package, PackageResource::class);
    }
}
