<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ulid,
            'category' => $this->category,
            'key' => $this->key,
            'value' => $this->value,
            'status' => $this->status==1? true:false,
            'created_at' => $this->created_at,
        ];
    }
}
