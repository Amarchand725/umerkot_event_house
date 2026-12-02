<?php

namespace App\Modules\EmployeeAttendance\Http\Requests;

use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;
use App\Modules\Employee\Models\Employee;

class EmployeeAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_id' => ['nullable', 'exists:statuses,id'],
            'employee_id' => ['required', 'exists:employees,id'],
            'payable_units' => ['required', 'numeric', 'in:0,0.5,1'],
            'worked_hours' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
            'overtime_hours' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
            'notes' => ['nullable', 'string', 'max:255'],
            'date_time' => ['nullable', 'date_format:Y-m-d H:i:s'],
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'worked_hours' => $this->input('worked_hours') ?? 0,
            'overtime_hours' => $this->input('overtime_hours') ?? 0,
        ]);

        if ($this->filled('status_id') && !is_numeric($this->input('status_id'))) {
            $statusId = Status::where('ulid', $this->input('status_id'))->value('id');
            if ($statusId) {
                $this->merge(['status_id' => $statusId]);
            }
        }
        if ($this->filled('employee_id') && !is_numeric($this->input('employee_id'))) {
            $employeeId = Employee::where('ulid', $this->input('employee_id'))->value('id');
            if ($employeeId) {
                $this->merge(['employee_id' => $employeeId]);
            }
        }
    }
}
