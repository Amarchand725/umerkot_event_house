
@method('PUT')

<div class="row g-3 mb-4">

    <!-- Event Select -->
    <div class="col-12 col-md-6">
        <label for="event_id" class="form-label fw-semibold">
            Event <span class="text-danger">*</span>
        </label>
        <select
            id="event_id"
            name="event_id"
            class="form-select form-select-lg"
        >
            <option value="">Select Event</option>
            @foreach($events as $event)
                <option value="{{ $event->ulid }}" data-customer-name="{{ $event->customer?->name }}"
                    @selected(old('event_id', $model->event?->ulid) == $event->ulid)>
                    {{ $event->eventCategory?->name ?? 'Event' }} — {{ $event->customer?->name ?? 'No customer' }} — {{ $event->start_date ? \Illuminate\Support\Carbon::parse($event->start_date)->format('d M Y') : $event->event_number }}
                </option>
            @endforeach
        </select>
        <span id="event_id_error" class="text-danger error">{{ $errors->first('event_id') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="review_customer_name" class="form-label fw-semibold">Customer</label>
        <input type="text" id="review_customer_name" class="form-control form-control-lg" value="{{ old('event_id') ? '' : ($model->customer?->name ?? '') }}" readonly placeholder="Customer is linked to the selected event">
    </div>

    <!-- Rating Select -->
    <div class="col-12 col-md-6">
        <label for="rating" class="form-label fw-semibold">
            Rating <span class="text-danger">*</span>
        </label>
        <select
            id="rating"
            name="rating"
            class="form-select form-select-lg"
        >
            <option value="">Select Rating</option>
            @foreach(range(1, 5) as $rating)
                <option value="{{ $rating }}"
                    {{ old('rating', $model->rating) == $rating ? 'selected' : '' }}>
                    {{ $rating }} Star{{ $rating > 1 ? 's' : '' }}
                </option>
            @endforeach
        </select>
        <span id="rating_error" class="text-danger error">{{ $errors->first('rating') }}</span>
    </div>

    <!-- Message Input -->
    <div class="col-12">
        <label for="message" class="form-label fw-semibold">
            Message
        </label>
        <textarea
            id="message"
            name="message"
            class="form-control form-control-lg"
            rows="4"
            placeholder="Enter review message"
        >{{ old('message', $model->message) }}</textarea>
        <span id="message_error" class="text-danger error">{{ $errors->first('message') }}</span>
    </div>

    <!-- Status Select -->
    <div class="col-12 col-md-6">
        <label for="status_id" class="form-label fw-semibold">
            Status
        </label>
        <select
            id="status_id"
            name="status_id"
            class="form-select form-select-lg"
        >
            <option value="">Select Status</option>
            @foreach($statuses as $status)
                <option value="{{ $status->ulid }}"
                    {{ old('status_id', $model->status?->ulid) == $status->ulid ? 'selected' : '' }}>
                    {{ ucfirst($status->name) }}
                </option>
            @endforeach
        </select>
        <span id="status_id_error" class="text-danger error">{{ $errors->first('status_id') }}</span>
    </div>

</div>

<script>
    $(document).ready(function () {
        $('select').each(function () {
            $(this).select2({
                dropdownParent: $(this).parent(),
                width: '100%'
            });
        });

        $('#event_id').on('change', function () {
            $('#review_customer_name').val($(this).find(':selected').data('customer-name') || '');
        }).trigger('change');
    });
</script>
