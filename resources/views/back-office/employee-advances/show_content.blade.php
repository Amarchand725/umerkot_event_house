@php
    $statusName = $model->status?->name ?? 'pending';
    $avatarPath = $model->employee?->avatar?->path
        ? asset('storage/' . $model->employee->avatar->path)
        : asset('back-office/assets/img/avatars/default-avatar.png');
    $balance = max(0, (float) $model->amount - (float) $model->repaid_amount);
@endphp

<div class="card border shadow-none">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ $avatarPath }}" width="56" height="56" class="rounded-circle" alt="Employee profile">
            <div>
                <h5 class="mb-1">{{ $model->employee?->name ?? '-' }}</h5>
                <small class="text-muted">{{ $model->employee?->phone ?? '-' }}
                    @if($model->employee?->joining_date)
                        · Joined {{ strtolower(\Illuminate\Support\Carbon::parse($model->employee->joining_date)->format('d M Y')) }}
                    @endif
                </small>
            </div>
            <span class="badge rounded-pill px-3 py-2 ms-auto {{ badgeClass($statusName) }}">{{ strtoupper($statusName) }}</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3"><small class="text-muted d-block">Advance Type</small><strong>{{ $model->advance_type === 'salary_advance' ? 'Salary Advance' : 'Loan' }}</strong></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Amount</small><strong>Rs. {{ number_format((float) $model->amount, 2) }}</strong></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Per-Payroll Deduction</small><strong>Rs. {{ number_format((float) $model->installment_amount, 2) }}</strong></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Remaining Balance</small><strong>Rs. {{ number_format($balance, 2) }}</strong></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Advance Date</small><span>{{ $model->advance_date?->format('d M Y') ?? '-' }}</span></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Repayment Starts</small><span>{{ $model->repayment_start_date?->format('d M Y') ?? 'Next payroll' }}</span></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Approved By</small><span>{{ $model->approver?->name ?? '-' }}</span></div>
            <div class="col-6 col-md-3"><small class="text-muted d-block">Disbursed At</small><span>{{ $model->disbursed_at?->format('d M Y') ?? '-' }}</span></div>
            <div class="col-12"><small class="text-muted d-block">Reason / Notes</small><span>{{ $model->reason ?: '-' }}</span></div>
        </div>

        <div class="card border shadow-none">
            <div class="card-header"><h6 class="mb-0">Repayment History</h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Date</th><th>Amount</th><th>Payroll</th><th>Notes</th></tr></thead>
                    <tbody>
                        @forelse($model->repayments->sortBy('repayment_date') as $repayment)
                            <tr>
                                <td>{{ $repayment->repayment_date ? \Illuminate\Support\Carbon::parse($repayment->repayment_date)->format('d M Y') : '-' }}</td>
                                <td>Rs. {{ number_format((float) $repayment->amount, 2) }}</td>
                                <td>{{ $repayment->payroll_id ? '#'.$repayment->payroll_id : 'Manual' }}</td>
                                <td>{{ $repayment->notes ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No repayments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
