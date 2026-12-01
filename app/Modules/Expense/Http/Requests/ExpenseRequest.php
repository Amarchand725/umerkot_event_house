<?php

namespace App\Modules\Expense\Http\Requests;

use App\Models\Status;
use App\Models\Attachment;
use App\Modules\Event\Models\Event;
use App\Modules\ExpenseCategory\Models\ExpenseCategory;
use App\Modules\PaymentMethod\Models\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['nullable', 'exists:events,id'],
            'expense_category_id' => ['nullable', 'exists:expense_categories,id'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'attachment_id' => ['nullable', 'exists:attachments,id'],

            'amount' => ['required', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:255'],
            'expense_date' => ['nullable', 'required_with:event_id', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('status_id')) {
            $data['status_id'] = Status::where(
                'ulid',
                $this->input('status_id')
            )->value('id');
        }

        if ($this->has('event_id')) {
            $data['event_id'] = Event::where(
                'ulid',
                $this->input('event_id')
            )->value('id');
        }

        if ($this->has('expense_category_id')) {
            $data['expense_category_id'] = ExpenseCategory::where(
                'ulid',
                $this->input('expense_category_id')
            )->value('id');
        }

        if ($this->has('payment_method_id')) {
            $data['payment_method_id'] = PaymentMethod::where(
                'ulid',
                $this->input('payment_method_id')
            )->value('id');
        }

        if ($this->has('attachment_id')) {
            $data['attachment_id'] = Attachment::where(
                'ulid',
                $this->input('attachment_id')
            )->value('id');
        }

        $this->merge($data);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (
                !$this->filled('event_id') ||
                !$this->filled('expense_date') ||
                $validator->errors()->has('event_id') ||
                $validator->errors()->has('expense_date')
            ) {
                return;
            }

            $event = Event::query()->find($this->input('event_id'));
            if (!$event || !$event->start_date || !$event->end_date) {
                $validator->errors()->add(
                    'expense_date',
                    'The selected event must have both a start date and an end date before an expense can be linked.'
                );
                return;
            }

            $eventStart = Carbon::parse($event->start_date)->toDateString();
            $eventEnd = Carbon::parse($event->end_date)->toDateString();
            $expenseDate = Carbon::parse($this->input('expense_date'))->toDateString();

            if ($eventStart > $eventEnd) {
                $validator->errors()->add(
                    'expense_date',
                    'The selected event has an invalid date range. Correct the event dates before linking an expense.'
                );
            } elseif ($expenseDate < $eventStart) {
                $validator->errors()->add(
                    'expense_date',
                    'The expense date must be on or after the event start date ('.$eventStart.').'
                );
            } elseif ($expenseDate > $eventEnd) {
                $validator->errors()->add(
                    'expense_date',
                    'The expense date must be on or before the event end date ('.$eventEnd.').'
                );
            }
        });
    }
}
