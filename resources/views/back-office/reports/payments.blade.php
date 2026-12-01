<x-app-layout>
    @section('title', ($title ?? '').' Reports - '. config('app.name', '-'))
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <div>
                <h4 class="mb-1">{{ $title }} Reports</h4>
                <p class="text-muted mb-0">Payment transactions, methods, and amounts received.</p>
            </div>

            <a href="{{ route('back-office.reports.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i> Back to Reports
            </a>
        </div>

        @include('back-office.reports.partials.filters')

        <div class="card border shadow-none">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Payment Records</h5>
                <span class="text-muted">Total: {{ $payments->total() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Payment Number</th>
                            <th>Customer</th>
                            <th>Event</th>
                            <th>Paid At</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Discount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            @php($status = $payment->status->name ?? 'pending')
                            <tr>
                                <td>{{ $payments->firstItem() + $loop->index }}</td>
                                <td>{{ $payment->payment_number ?? '-' }}</td>
                                <td>{{ $payment->invoice->event->customer->name ?? '-' }}</td>
                                <td>{{ $payment->invoice->event->event_number ?? '-' }}</td>
                                <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') : '-' }}</td>
                                <td>{{ $payment->paymentMethod->name ?? '-' }}</td>
                                <td>{{ number_format((float) $payment->amount, 2) }}</td>
                                <td>{{ number_format((float) ($payment->discount ?? 0), 2) }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ badgeClass($status) }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">No payment records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
