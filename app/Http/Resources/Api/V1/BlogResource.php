<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $path = $this->attachment?->path;
        $isRemoteImage = $path && filter_var($path, FILTER_VALIDATE_URL)
            && in_array(parse_url($path, PHP_URL_SCHEME), ['http', 'https'], true);

        return [
            'id' => $this->ulid,
            'title' => $this->title,
            'description' => $this->description,
            'image_url' => $path ? ($isRemoteImage ? $path : asset('storage/'.$path)) : null,
            'created_at' => $this->created_at,
        ];
    }
}
