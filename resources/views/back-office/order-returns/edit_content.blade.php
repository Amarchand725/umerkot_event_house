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
    <div class="col-12 col-md-6">
        <label for="returned_at" class="form-label fw-semibold">Return Date <span class="text-danger">*</span></label>
        <input type="date" id="returned_at" name="returned_at" class="form-control form-control-lg" value="{{ old('returned_at', $model->returned_at ? \Illuminate\Support\Carbon::parse($model->returned_at)->toDateString() : '') }}">
        <span id="returned_at_error" class="text-danger error">{{ $errors->first('returned_at') }}</span>
    </div>
    <div class="col-12 col-md-6">
        <label for="status_id" class="form-label fw-semibold">Inspection Status <span class="text-danger">*</span></label>
        <select id="status_id" name="status_id" class="form-select form-select-lg">
            <option value="">Select status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->ulid }}" @selected(old('status_id', $model->status?->ulid) == $status->ulid)>{{ ucfirst($status->name) }}</option>
            @endforeach
        </select>
        <span id="status_id_error" class="text-danger error">{{ $errors->first('status_id') }}</span>
    </div>
    <div class="col-12">
        <label for="notes" class="form-label fw-semibold">Notes</label>
        <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes', $model->notes) }}</textarea>
    </div>
    <div class="col-12"><small class="text-muted">Choose an event to link this return to its event record.</small></div>
</div>
<script>$('select').each(function () { $(this).select2({dropdownParent: $(this).parent()}); });</script>
