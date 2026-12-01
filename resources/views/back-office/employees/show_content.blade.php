@php
    $employeeAvatarPath = $model?->avatar?->path
        ? asset('storage/' . $model->avatar->path)
        : asset('back-office/assets/img/avatars/default-avatar.png');
    $statusName = $model?->status?->name ?? 'de-active';
    $compensation = $model?->compensation;
    $reference = $model?->refrence;
    $compensationHistory = $model?->compensations?->sortBy(fn ($record) => $record->effective_from?->timestamp ?? 0)->values() ?? collect();
@endphp

<div class="card border shadow-none">
    <div class="card-header border-bottom">
        <ul class="nav nav-tabs card-header-tabs" id="employeeDetailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#employee-info-tab" type="button" role="tab">
                    <i class="ti ti-user me-1"></i> Employee Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#employee-compensation-tab" type="button" role="tab">
                    <i class="ti ti-coin me-1"></i> Salary Compensation
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#employee-salary-history-tab" type="button" role="tab">
                    <i class="ti ti-history me-1"></i> Salary History
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#employee-reference-tab" type="button" role="tab">
                    <i class="ti ti-users me-1"></i> Reference
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content" id="employeeDetailTabContent">
            <div class="tab-pane fade show active" id="employee-info-tab" role="tabpanel">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ $employeeAvatarPath }}" width="72" height="72" class="rounded-circle" alt="Employee profile">
                    <div>
                        <h5 class="mb-1">{{ $model?->name ?? '-' }}</h5>
                        <div class="text-muted">{{ $model?->phone ?? '-' }}</div>
                        <span class="badge rounded-pill px-3 py-2 {{ badgeClass($statusName) }}">{{ strtoupper($statusName) }}</span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Employee Code</small><div class="fw-semibold">{{ $model?->employee_code ?? '-' }}</div></div>
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Father Name</small><div class="fw-semibold">{{ $model?->father_name ?? '-' }}</div></div>
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Caste</small><div class="fw-semibold">{{ $model?->caste ?? '-' }}</div></div>
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Email</small><div class="fw-semibold">{{ $model?->email ?? '-' }}</div></div>
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Joining Date</small><div class="fw-semibold">{{ $model?->joining_date ? \Carbon\Carbon::parse($model->joining_date)->format('d M Y') : '-' }}</div></div>
                    <div class="col-12 col-md-4"><small class="text-muted d-block">Leaving Date</small><div class="fw-semibold">{{ $model?->leaving_date ? \Carbon\Carbon::parse($model->leaving_date)->format('d M Y') : '-' }}</div></div>
                    <div class="col-12"><small class="text-muted d-block">Address</small><div class="fw-semibold">{{ $model?->address ?? '-' }}</div></div>
                    <div class="col-12"><small class="text-muted d-block">Note</small><div class="fw-semibold">{{ $model?->note ?? '-' }}</div></div>
                    @if($model?->cnicFront?->path)
                        <div class="col-12 col-md-6"><small class="text-muted d-block">CNIC Front</small><a href="{{ asset('storage/' . $model->cnicFront->path) }}" target="_blank" rel="noopener">View document</a></div>
                    @endif
                    @if($model?->cnicBack?->path)
                        <div class="col-12 col-md-6"><small class="text-muted d-block">CNIC Back</small><a href="{{ asset('storage/' . $model->cnicBack->path) }}" target="_blank" rel="noopener">View document</a></div>
                    @endif
                    @if($author = $model?->author)
                        <div class="col-12"><small class="text-muted d-block mb-1">Created By</small>
                            <div class="d-flex align-items-center gap-2">
                                @php
                                    $authorAvatarPath = $author->avatar?->path
                                        ? asset('storage/' . $author->avatar->path)
                                        : asset('back-office/assets/img/avatars/default-avatar.png');
                                @endphp
                                <img src="{{ $authorAvatarPath }}" width="36" height="36" class="rounded-circle" alt="Author avatar">
                                <div class="d-flex flex-column"><span class="fw-bold">{{ $author->name ?? '-' }}</span><small class="text-muted">{{ $author->email ?? '-' }}</small></div>
                            </div>
                        </div>
                    @endif
                    <div class="col-12"><small class="text-muted d-block">Created At</small><div class="fw-semibold">{{ $model?->created_at?->format('d M Y | h:i A') ?? '-' }}</div></div>
                </div>
            </div>

            <div class="tab-pane fade" id="employee-compensation-tab" role="tabpanel">
                @if($compensation)
                    <div class="row g-3">
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Designation</small><div class="fw-semibold">{{ $compensation->designation?->name ?? '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Pay Type</small><div class="fw-semibold">{{ $compensation->pay_type ? \Illuminate\Support\Str::headline($compensation->pay_type) : '-' }}</div></div>
                        @php
                            $compensationStatus = $compensation->status?->name ?? 'de-active';
                        @endphp
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Compensation Status</small><div><span class="badge rounded-pill px-3 py-2 {{ badgeClass($compensationStatus) }}">{{ strtoupper($compensationStatus) }}</span></div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Monthly / Basic Pay</small><div class="fw-semibold">{{ number_format((float) $compensation->basic_pay, 2) }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Daily Rate</small><div class="fw-semibold">{{ $compensation->daily_rate !== null ? number_format((float) $compensation->daily_rate, 2) : '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Hourly Rate</small><div class="fw-semibold">{{ $compensation->hourly_rate !== null ? number_format((float) $compensation->hourly_rate, 2) : '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Effective From</small><div class="fw-semibold">{{ $compensation->effective_from?->format('d M Y') ?? '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Effective To</small><div class="fw-semibold">{{ $compensation->effective_to?->format('d M Y') ?? '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Commission</small><div class="fw-semibold">{{ $compensation->commission_rate !== null ? number_format((float) $compensation->commission_rate, 2) : '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Commission Type</small><div class="fw-semibold">{{ $compensation->commission_type ? \Illuminate\Support\Str::headline($compensation->commission_type) : '-' }}</div></div>
                        <div class="col-12 col-md-4"><small class="text-muted d-block">Commission Basis</small><div class="fw-semibold">{{ $compensation->commission_basis ? \Illuminate\Support\Str::headline($compensation->commission_basis) : '-' }}</div></div>
                        <div class="col-12"><small class="text-muted d-block">Compensation Note</small><div class="fw-semibold">{{ $compensation->note ?? '-' }}</div></div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">No salary compensation record found.</div>
                @endif

            </div>

            <div class="tab-pane fade" id="employee-salary-history-tab" role="tabpanel">
                <div class="card border shadow-none">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Effective From</th>
                                    <th>Effective To</th>
                                    <th>Designation</th>
                                    <th>Pay Type</th>
                                    <th>Amount / Rate</th>
                                    <th>Change</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($compensationHistory as $index => $record)
                                    @php
                                        $recordAmount = match ($record->pay_type) {
                                            'daily' => (float) $record->daily_rate,
                                            'hourly' => (float) $record->hourly_rate,
                                            'commission' => (float) $record->commission_rate,
                                            default => (float) $record->basic_pay,
                                        };
                                        $previousRecord = $compensationHistory->get($index - 1);
                                        $previousAmount = $previousRecord ? match ($previousRecord->pay_type) {
                                            'daily' => (float) $previousRecord->daily_rate,
                                            'hourly' => (float) $previousRecord->hourly_rate,
                                            'commission' => (float) $previousRecord->commission_rate,
                                            default => (float) $previousRecord->basic_pay,
                                        } : null;
                                        $amountChange = $previousAmount === null ? null : $recordAmount - $previousAmount;
                                    @endphp
                                    <tr>
                                        <td>{{ $record->effective_from?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $record->effective_to?->format('d M Y') ?? 'Current' }}</td>
                                        <td>{{ $record->designation?->name ?? '-' }}</td>
                                        <td>{{ $record->pay_type ? \Illuminate\Support\Str::headline($record->pay_type) : '-' }}</td>
                                        <td>{{ number_format($recordAmount, 2) }}{{ $record->pay_type === 'daily' ? ' / day' : ($record->pay_type === 'hourly' ? ' / hour' : ($record->pay_type === 'commission' ? ' commission' : '')) }}</td>
                                        <td>
                                            @if($amountChange === null)
                                                <span class="text-muted">Initial</span>
                                            @elseif($record->pay_type !== $previousRecord->pay_type)
                                                <span class="text-muted">Pay type changed</span>
                                            @elseif($amountChange > 0)
                                                <span class="text-success">+{{ number_format($amountChange, 2) }} increase</span>
                                            @elseif($amountChange < 0)
                                                <span class="text-danger">{{ number_format($amountChange, 2) }} decrease</span>
                                            @else
                                                <span class="text-muted">No change</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No compensation history found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="employee-reference-tab" role="tabpanel">
                @if($reference)
                    <div class="row g-3">
                        <div class="col-12 col-md-6"><small class="text-muted d-block">Reference Name</small><div class="fw-semibold">{{ $reference->full_name ?? '-' }}</div></div>
                        <div class="col-12 col-md-6"><small class="text-muted d-block">Reference Phone</small><div class="fw-semibold">{{ $reference->phone ?? '-' }}</div></div>
                        <div class="col-12"><small class="text-muted d-block">Reference Address</small><div class="fw-semibold">{{ $reference->address ?? '-' }}</div></div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">No reference information found.</div>
                @endif
            </div>
        </div>
    </div>
</div>
