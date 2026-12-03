<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ulid,
            'title' => $this->title,
            'description' => $this->description,
            'images' => $this->attachments->map(fn ($attachment) => [
                'id' => $attachment->ulid,
                'title' => $attachment->title,
                'url' => asset('storage/'.$attachment->path),
            ])->values(),
            'created_at' => $this->created_at,
        ];
    }
}
