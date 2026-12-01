<x-app-layout>
    @section('title', ($title ?? '').' Reports - '. config('app.name', '-'))
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <div>
                <h4 class="mb-1">{{ $title }} Reports</h4>
                <p class="text-muted mb-0">Customer contact details and event history.</p>
            </div>

            <a href="{{ route('back-office.reports.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i> Back to Reports
            </a>
        </div>

        @include('back-office.reports.partials.filters')

        <div class="card border shadow-none">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Customer Records</h5>
                <span class="text-muted">Total: {{ $customers->total() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>CNIC</th>
                            <th>Events</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            @php($status = $customer->status->name ?? 'de-active')
                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>
                                <td>{{ $customer->name ?? '-' }}</td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td>{{ $customer->email ?? '-' }}</td>
                                <td>{{ $customer->cnic_no ?? '-' }}</td>
                                <td>{{ $customer->events->count() }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ badgeClass($status) }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">No customer records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>
