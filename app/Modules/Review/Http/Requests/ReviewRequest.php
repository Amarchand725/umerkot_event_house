<?php

namespace App\Modules\Review\Http\Requests;

use App\Models\Status;
use App\Modules\Event\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_id' => ['nullable', 'exists:statuses,id'],
            'event_id' => ['required', 'exists:events,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function prepareForValidation()
    {
        if ($this->has('status_id')) {
            $this->merge([
                'status_id' => Status::where('ulid', $this->input('status_id'))->value('id')
            ]);
        }
        if ($this->has('event_id')) {
            $event = Event::where('ulid', $this->input('event_id'))->first();
            $this->merge([
                'event_id' => $event?->id,
                'customer_id' => $event?->customer_id,
            ]);
        }
    }
}
