@method('PUT')
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <label for="event_id" class="form-label fw-semibold">Event <span class="text-danger">*</span></label>
        <select id="event_id" name="event_id" class="form-select form-select-lg">
            <option value="">Select event</option>
            @foreach ($events as $event)
                <option value="{{ $event->ulid }}" @selected(old('event_id', $model->event?->ulid) == $event->ulid)>
                    {{ $event->eventCategory?->name ?? 'Event' }} — {{ $event->customer?->name ?? $event->event_number }} — {{ $event->start_date ? \Illuminate\Support\Carbon::parse($event->start_date)->format('d M Y') : '' }}
                </option>
            @endforeach
        </select>
        <span id="event_id_error" class="text-danger error">{{ $errors->first('event_id') }}</span>
    </div>
    @foreach (['grand_total' => 'Grand Total', 'discount' => 'Discount', 'payable_amount' => 'Payable Amount', 'security_deposit' => 'Security Deposit'] as $field => $label)
        <div class="col-12 col-md-6">
            <label for="{{ $field }}" class="form-label fw-semibold">{{ $label }}</label>
            <input type="number" min="0" step="0.01" id="{{ $field }}" name="{{ $field }}" class="form-control form-control-lg" value="{{ old($field, $model->$field ?? 0) }}">
            <span id="{{ $field }}_error" class="text-danger error">{{ $errors->first($field) }}</span>
        </div>
    @endforeach
    <div class="col-12">
        <label for="note" class="form-label fw-semibold">Important Note</label>
        <textarea id="note" name="note" class="form-control" rows="3">{{ old('note', $model->note) }}</textarea>
    </div>
    <div class="col-12">
        <label for="status_id" class="form-label fw-semibold">Status</label>
        <select id="status_id" name="status_id" class="form-select">
            <option value="">Keep current status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->ulid }}" @selected(old('status_id', $model->status?->ulid) == $status->ulid)>{{ ucfirst($status->name) }}</option>
            @endforeach
        </select>
    </div>
</div>
<script>$('select').each(function () { $(this).select2({dropdownParent: $(this).parent()}); });</script>
