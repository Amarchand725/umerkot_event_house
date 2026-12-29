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
            'images' => $this->attachments->map(function ($attachment) {
                $path = $attachment->path;
                $isRemoteImage = $path && filter_var($path, FILTER_VALIDATE_URL)
                    && in_array(parse_url($path, PHP_URL_SCHEME), ['http', 'https'], true);

                return [
                    'id' => $attachment->ulid,
                    'title' => $attachment->title,
                    'url' => $path ? ($isRemoteImage ? $path : asset('storage/'.$path)) : null,
                ];
            })->filter(fn (array $image) => filled($image['url']))->values(),
            'created_at' => $this->created_at,
        ];
    }
}
