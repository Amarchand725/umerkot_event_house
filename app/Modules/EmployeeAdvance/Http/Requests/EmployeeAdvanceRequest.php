<?php

namespace App\Modules\EmployeeAdvance\Http\Requests;

use App\Models\Status;
use App\Models\User;
use App\Modules\Employee\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeAdvanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_id' => ['nullable', Rule::exists('statuses', 'id')->where('model', 'EmployeeAdvance')],
            'employee_id' => ['required', 'exists:employees,id'],
            'advance_type' => ['required', Rule::in(['salary_advance', 'loan'])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'installment_amount' => ['required', 'numeric', 'gt:0', 'lte:amount'],
            'advance_date' => ['required', 'date'],
            'repayment_start_date' => ['nullable', 'date', 'after_or_equal:advance_date'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function prepareForValidation()
    {
        if ($this->filled('approved_by') && !is_numeric($this->input('approved_by'))) {
            $this->merge([
                'approved_by' => User::where('ulid', $this->input('approved_by'))->value('id')
            ]);
        }
        if ($this->filled('status_id') && !is_numeric($this->input('status_id'))) {
            $this->merge([
                'status_id' => Status::where('ulid', $this->input('status_id'))->value('id')
            ]);
        }
        if ($this->filled('employee_id') && !is_numeric($this->input('employee_id'))) {
            $this->merge([
                'employee_id' => Employee::where('ulid', $this->input('employee_id'))->value('id')
            ]);
        }
        if ($this->filled('status_id') && !is_numeric($this->input('status_id'))) {
            $id = Status::where('model', 'EmployeeAdvance')->where('ulid', $this->input('status_id'))->value('id');
            if ($id) {
                $this->merge(['status_id' => $id]);
            }
        }
    }
}
