<table class="table table-flush-spacing">
    <tr>
        <td class="text-nowrap fw-semibold">Event</td>
        <td>{{ $model?->event?->eventCategory?->name ?? 'Event' }} — {{ $model?->event?->customer?->name ?? $model?->event?->event_number ?? '-' }}</td>
    </tr>
    <tr>
        <td class="text-nowrap fw-semibold">Order Number</td>
        <td>{{ ucfirst($model?->order_number ?? '-') }}</td>
    </tr>
    <tr>
        <td class="text-nowrap fw-semibold">Payable Amount</td>
        <td>
            <span class="badge rounded-pill px-3 py-2 {{ badgeClass('confirmed') }}">Rs.
                {{ $model?->payable_amount ?? 0 }}
            </span>
        </td>
    </tr>
    <tr>
        <td class="text-nowrap fw-semibold">Paid</td>
        <td>
            <span class="badge rounded-pill px-3 py-2 {{ badgeClass('paid') }}">Rs.
                {{ $model?->invoice?->payments->sum('amount') ?? 0 }}
            </span>
        </td>
    </tr>

    <tr>
        <td class="text-nowrap fw-semibold">Security Deposit</td>
        <td>
            <span class="badge rounded-pill px-3 py-2 {{ badgeClass('inspecting') }}">Rs.
                {{ $model?->security_deposit ?? 0 }}
            </span>
        </td>
    </tr>
    <tr>
        <td class="text-nowrap fw-semibold">Status</td>
        <td>
            @php
                $status = $model?->status;
            @endphp
            <span class="badge rounded-pill px-3 py-2 {{ badgeClass(strtolower($status?->name ?? '')) ?? 'bg-light text-dark' }}">
                {{ strtoupper($status?->name ?? '-') }}
            </span>
        </td>
    </tr>
    <tr>
        <td class="text-nowrap fw-semibold">Important Note</td>
        <td>{{ $model->note ?? '-' }}</td>
    </tr>
    @if($author = $model->author)
    <tr>
        <td class="text-nowrap fw-semibold">Author</td>
        <td>
            @php
                $avatarPath = optional($author->avatar)->path
                        ? asset('storage/' . $author->avatar->path)
                        : asset('back-office/assets/img/avatars/default-avatar.png');
            @endphp
            <div class="d-flex align-items-center gap-2">
                <img src="{{ $avatarPath }}" width="36" height="36" class="rounded-circle" alt="Avatar">
                <div class="d-flex flex-column">
                    <span class="fw-bold">{{ $author->name ?? '-' }}</span>
                    <small class="text-muted">{{ $author->email ?? '-' }}</small>
                </div>
            </div>
        </td>
    </tr>
    @endif
    <tr>
        <td class="text-nowrap fw-semibold">Created At</td>
        <td>{{ $model->created_at ? $model->created_at->format('d, M Y | h:i A') : '-' }}</td>
    </tr>
</table>
