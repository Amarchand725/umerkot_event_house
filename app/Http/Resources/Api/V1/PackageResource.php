<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ulid,
            'name' => $this->name,
            'subtitle' => $this->subtitle,
            'featured' => (bool) $this->featured,
            'description' => $this->description,
            'features' => $this->features ?? [],
            'price' => $this->price,
            'price_label' => (float) $this->price > 0 ? number_format((float) $this->price, 2) : 'Custom quote',
            'discount' => $this->discount,
            'items' => $this->inventoryItems->map(function ($item) {
                $service = $item->service;
                $inventoryItem = $item->inventoryItem;

                return [
                    'type' => $service ? 'service' : 'inventory_item',
                    'id' => $service?->ulid ?? $inventoryItem?->ulid,
                    'name' => $service?->name ?? $inventoryItem?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                ];
            })->values(),
        ];
    }
}
