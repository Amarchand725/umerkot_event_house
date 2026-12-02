<div class="row g-3 mb-4">
    <div class="col-12">
        <label for="employee_id" class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
        <select id="employee_id" name="employee_id" class="form-select" required>
            <option value="">Select employee</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->ulid }}" @selected(old('employee_id', $model?->employee?->ulid) == $employee->ulid)>
                    {{ $employee->name }}{{ $employee->phone ? ' — '.$employee->phone : '' }}
                </option>
            @endforeach
        </select>
        <span class="text-danger error">{{ $errors->first('employee_id') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="advance_type" class="form-label fw-semibold">Advance Type <span class="text-danger">*</span></label>
        <select id="advance_type" name="advance_type" class="form-select" required>
            <option value="">Select type</option>
            <option value="salary_advance" @selected(old('advance_type', $model?->advance_type) === 'salary_advance')>Salary Advance</option>
            <option value="loan" @selected(old('advance_type', $model?->advance_type) === 'loan')>Loan</option>
        </select>
        <span class="text-danger error">{{ $errors->first('advance_type') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="amount" class="form-label fw-semibold">Advance Amount (PKR) <span class="text-danger">*</span></label>
        <input type="number" id="amount" name="amount" class="form-control" min="0.01" step="0.01" required value="{{ old('amount', $model?->amount) }}">
        <span class="text-danger error">{{ $errors->first('amount') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="installment_amount" class="form-label fw-semibold">Per-Payroll Deduction (PKR) <span class="text-danger">*</span></label>
        <input type="number" id="installment_amount" name="installment_amount" class="form-control" min="0.01" step="0.01" required value="{{ old('installment_amount', $model?->installment_amount) }}">
        <span class="text-muted small">Each payroll deduction is capped at this amount and the remaining balance.</span>
        <span class="text-danger error d-block">{{ $errors->first('installment_amount') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="advance_date" class="form-label fw-semibold">Advance Date <span class="text-danger">*</span></label>
        <input type="date" id="advance_date" name="advance_date" class="form-control" required value="{{ old('advance_date', $model?->advance_date?->format('Y-m-d')) }}">
        <span class="text-danger error">{{ $errors->first('advance_date') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="repayment_start_date" class="form-label fw-semibold">Repayment Starts</label>
        <input type="date" id="repayment_start_date" name="repayment_start_date" class="form-control" value="{{ old('repayment_start_date', $model?->repayment_start_date?->format('Y-m-d')) }}">
        <span class="text-danger error">{{ $errors->first('repayment_start_date') }}</span>
    </div>

    @if($model)
        <div class="col-12 col-md-6">
            <label for="status_id" class="form-label fw-semibold">Workflow Status</label>
            <select id="status_id" name="status_id" class="form-select" required>
                @foreach($statuses as $status)
                    <option value="{{ $status->ulid }}" @selected(old('status_id', $model->status?->ulid) == $status->ulid)>{{ ucfirst($status->name) }}</option>
                @endforeach
            </select>
            <span class="text-muted small">Pending advances must be approved before they can be disbursed. Payroll deductions start after disbursement.</span>
            <span class="text-danger error d-block">{{ $errors->first('status_id') }}</span>
        </div>
    @endif

    <div class="col-12">
        <label for="reason" class="form-label fw-semibold">Reason / Notes</label>
        <textarea id="reason" name="reason" class="form-control" rows="3">{{ old('reason', $model?->reason) }}</textarea>
        <span class="text-danger error">{{ $errors->first('reason') }}</span>
    </div>
</div>

<script>
    $('#employee_id, #advance_type, #status_id').each(function () {
        if ($(this).length) {
            $(this).select2({ dropdownParent: $(this).parent() });
        }
    });
</script>
