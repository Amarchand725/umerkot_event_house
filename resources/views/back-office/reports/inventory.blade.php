<x-app-layout>
    @section('title', ($title ?? '').' Reports - '. config('app.name', '-'))
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
            <div>
                <h4 class="mb-1">{{ $title }} Reports</h4>
                <p class="text-muted mb-0">Inventory items, stock levels, and pricing.</p>
            </div>

            <a href="{{ route('back-office.reports.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i> Back to Reports
            </a>
        </div>

        @include('back-office.reports.partials.filters')

        <div class="card border shadow-none">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Inventory Items</h5>
                <span class="text-muted">Total: {{ $items->total() }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Unit</th>
                            <th>Price / Unit</th>
                            <th>Total Qty</th>
                            <th>Minimum Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->name ?? '-' }}</td>
                                <td>{{ $item->sku ?? '-' }}</td>
                                <td>{{ $item->inventoryCategory->name ?? '-' }}</td>
                                <td>{{ $item->unit->name ?? '-' }}</td>
                                <td>{{ number_format((float) $item->price_per_unit, 2) }}</td>
                                <td>{{ $item->total_quantity ?? '-' }}</td>
                                <td>{{ $item->minimum_quantity ?? '-' }}</td>
                                @php($status = $item->status->name ?? 'de-active')
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ badgeClass($status) }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">No inventory items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>
