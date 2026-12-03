<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ulid,
            'title' => $this->title,
            'description' => $this->description,
            'image_url' => $this->attachment?->path ? asset('storage/'.$this->attachment->path) : null,
            'created_at' => $this->created_at,
        ];
    }
}
