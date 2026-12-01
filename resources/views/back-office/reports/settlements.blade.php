<x-app-layout>
    @section('title', ($title ?? '').' Reports - '. config('app.name', '-'))
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <div>
                <h4 class="mb-1">{{ $title }} Reports</h4>
                <p class="text-muted mb-0">Order return inspections and settlement deductions.</p>
            </div>

            <a href="{{ route('back-office.reports.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i> Back to Reports
            </a>
        </div>

        @include('back-office.reports.partials.filters')

        <div class="card border shadow-none">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Settlement Records</h5>
                <span class="text-muted">Total: {{ $settlements->total() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Return Number</th>
                            <th>Event</th>
                            <th>Customer</th>
                            <th>Returned At</th>
                            <th>Items</th>
                            <th>Deduction</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($settlements as $settlement)
                            @php
                                $status = $settlement->status->name ?? 'pending';
                                $deduction = $settlement->items->sum('deduction_amount');
                            @endphp
                            <tr>
                                <td>{{ $settlements->firstItem() + $loop->index }}</td>
                                <td>{{ $settlement->return_number ?? '-' }}</td>
                                <td>{{ $settlement->event->event_number ?? '-' }}</td>
                                <td>{{ $settlement->event->customer->name ?? '-' }}</td>
                                <td>{{ $settlement->returned_at ? \Carbon\Carbon::parse($settlement->returned_at)->format('d M Y') : '-' }}</td>
                                <td>{{ $settlement->items->count() }}</td>
                                <td>{{ number_format((float) $deduction, 2) }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ badgeClass($status) }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">No settlement records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">{{ $settlements->links() }}</div>
        </div>
    </div>
</x-app-layout>
