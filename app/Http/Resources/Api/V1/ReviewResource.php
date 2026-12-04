<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ulid,
            'customer_name' => $this->customer?->name,
            'event' => $this->event ? [
                'id' => $this->event->ulid,
                'name' => $this->event->eventCategory?->name,
                'event_number' => $this->event->event_number,
                'start_date' => $this->event->start_date,
                'end_date' => $this->event->end_date,
            ] : null,
            'rating' => (int) $this->rating,
            'message' => $this->message,
            'created_at' => $this->created_at,
        ];
    }
}
