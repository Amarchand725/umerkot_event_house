<?php

namespace App\Modules\Order\Http\Requests;

use App\Models\Status;
use App\Modules\Event\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', 'exists:events,id'],
            'status_id' => ['nullable', 'exists:statuses,id'],
            'grand_total' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payable_amount' => ['nullable', 'numeric', 'min:0'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:5000'],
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
            $this->merge([
                'event_id' => Event::where('ulid', $this->input('event_id'))->value('id')
            ]);
        }
    }
}
