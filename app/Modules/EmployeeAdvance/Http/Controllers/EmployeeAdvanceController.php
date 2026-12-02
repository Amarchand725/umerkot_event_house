<?php

namespace App\Modules\EmployeeAdvance\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\EmployeeAdvance\Repositories\Contracts\EmployeeAdvanceContract;
use App\Modules\EmployeeAdvance\Http\Requests\EmployeeAdvanceRequest;
use App\Modules\EmployeeAdvance\Models\EmployeeAdvance;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Status;
use App\Modules\Employee\Models\Employee;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

class EmployeeAdvanceController extends BaseModuleController
{
    protected $status;

    public function __construct(
        protected EmployeeAdvanceContract $employeeAdvanceRepo
    ){
        $this->status = new Status();
        // Initialize common module variables automatically
        $this->autoInit();
    }

    public function index(Request $request)
    {
        $columns = [
            'employee_display' => ['label' => 'Employee', 'html' => true, 'searchable' => 'employee.name'],
            'advance_type_label' => ['label' => 'Type', 'searchable' => false],
            'amount_display' => ['label' => 'Advance Amount', 'searchable' => false],
            'installment_display' => ['label' => 'Installment', 'searchable' => false],
            'balance_display' => ['label' => 'Balance', 'searchable' => false],
            'advance_date_display' => ['label' => 'Advance Date', 'searchable' => false],
            'status_display' => ['label' => 'Status', 'html' => true, 'searchable' => false],
            'action_display' => ['label' => 'Action', 'html' => true, 'searchable' => false],
        ];

        $query = $this->employeeAdvanceRepo->getAll(['employee_advances.*'])
            ->reorder('employee_advances.id', 'desc')
            ->with(['employee.avatar', 'status'])
            ->withSum('repayments as repaid_amount', 'amount');
        $total_count = $query->count();

        $dataTable = new \App\Services\DataTableService(
            model: $query,
            columns: $columns,
            rowFormatter: [$this, 'formatRow']
        );

        if ($request->ajax() && $request->loaddata == "yes") {
            return $dataTable->ajax();
        }

        return view(strtolower($this->pathInitialize.'.index'), $this->viewWithVars(get_defined_vars()));
    }

    public function formatRow($row)
    {
        $employee = $row->employee;
        $avatarPath = $employee?->avatar?->path
            ? asset('storage/' . $employee->avatar->path)
            : asset('back-office/assets/img/avatars/default-avatar.png');
        $row->employee_display = '<div class="d-flex align-items-center gap-2">'
            . '<img src="'.e($avatarPath).'" width="36" height="36" class="rounded-circle" alt="Employee profile">'
            . '<span>'.e($employee?->name ?? '-').'</span></div>';
        $row->advance_type_label = $row->advance_type === 'salary_advance' ? 'Salary Advance' : ucfirst($row->advance_type ?? '-');
        $row->amount_display = 'Rs. '.number_format((float) $row->amount, 2);
        $row->installment_display = 'Rs. '.number_format((float) $row->installment_amount, 2);
        $balance = max(0, (float) $row->amount - (float) ($row->repaid_amount ?? 0));
        $row->balance_display = 'Rs. '.number_format($balance, 2);
        $row->advance_date_display = $row->advance_date ? strtolower(Carbon::parse($row->advance_date)->format('d M Y')) : '-';
        $status = $row->status?->name ?? 'pending';
        $row->status_display = '<span class="badge rounded-pill px-3 py-2 '. badgeClass($status) .'">'
                    . strtoupper($status) .
                    '</span>';

        $extraActions = [];
        if (strtolower($status) === 'pending') {
            $extraActions[] = view('back-office.employee-advances.partials.decision_actions', [
                'model' => $row,
                'routeInitialize' => $this->routePrefix,
                'permissionPrefix' => $this->permissionPrefix,
            ])->render();
        }

        $row->action_display = view('back-office.partials.actions', [
            'model'            => $row,
            'permissionPrefix' => $this->permissionPrefix,
            'routeInitialize'  => $this->routePrefix,
            'singularLabel'    => $this->singularLabel,
            'extraActions'     => $extraActions,
        ])->render();

        return $row;
    }

    public function create()
    {
        $employees = Employee::query()->where('status_id', statusId('Employee', 'active'))->orderBy('name')->get();
        return (string) view($this->pathInitialize.'.create_content', get_defined_vars());
    }

    public function store(EmployeeAdvanceRequest $request)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload) {
                $response = $this->employeeAdvanceRepo->storeModel($payload);
            });
            return successResponse($response, module_message('created', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function edit(EmployeeAdvance $employeeAdvance)
    {
        $employees = Employee::query()->orderBy('name')->get();
        $currentStatus = strtolower($employeeAdvance->status?->name ?? 'pending');
        $allowedStatuses = match ($currentStatus) {
            'pending' => ['pending', 'approved', 'rejected'],
            'approved' => ['approved', 'disbursed', 'rejected'],
            default => [$currentStatus],
        };
        $statuses = $this->status->where('model', 'EmployeeAdvance')->whereIn('name', $allowedStatuses)->get();
        $model = $this->employeeAdvanceRepo->showModel($employeeAdvance, ['employee', 'status']);
        return (string) view($this->pathInitialize.'.edit_content', get_defined_vars());
    }

    public function update(EmployeeAdvanceRequest $request, EmployeeAdvance $employeeAdvance)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, &$payload, $employeeAdvance) {
                $currentStatus = strtolower($employeeAdvance->status?->name ?? 'pending');
                $requestedStatus = isset($payload['status_id'])
                    ? strtolower(Status::find($payload['status_id'])?->name ?? $currentStatus)
                    : $currentStatus;
                if (in_array($currentStatus, ['disbursed', 'settled'], true)) {
                    $dateValue = static fn ($value) => $value ? Carbon::parse($value)->toDateString() : null;
                    $financialFieldsChanged = (int) $payload['employee_id'] !== (int) $employeeAdvance->employee_id
                        || $payload['advance_type'] !== $employeeAdvance->advance_type
                        || (float) $payload['amount'] !== (float) $employeeAdvance->amount
                        || (float) $payload['installment_amount'] !== (float) $employeeAdvance->installment_amount
                        || $dateValue($payload['advance_date']) !== $dateValue($employeeAdvance->advance_date)
                        || $dateValue($payload['repayment_start_date'] ?? null) !== $dateValue($employeeAdvance->repayment_start_date);
                    if ($financialFieldsChanged) {
                        throw ValidationException::withMessages(['amount' => 'Employee, amount, and repayment terms cannot be changed after disbursement.']);
                    }
                }
                $allowedStatuses = match ($currentStatus) {
                    'pending' => ['pending', 'approved', 'rejected'],
                    'approved' => ['approved', 'disbursed', 'rejected'],
                    default => [$currentStatus],
                };
                if (!in_array($requestedStatus, $allowedStatuses, true)) {
                    throw ValidationException::withMessages(['status_id' => 'This advance status transition is not allowed.']);
                }

                if ($requestedStatus === 'approved' && $currentStatus !== 'approved') {
                    $payload['approved_by'] = auth()->id();
                    $payload['approved_at'] = now();
                }
                if ($requestedStatus === 'disbursed' && $currentStatus !== 'disbursed') {
                    if ($currentStatus !== 'approved') {
                        throw ValidationException::withMessages(['status_id' => 'Approve the advance before disbursing it.']);
                    }
                    $payload['disbursed_at'] = now();
                }

                $response = $this->employeeAdvanceRepo->updateModel($employeeAdvance, $payload);
            });
            return successResponse($response, module_message('updated', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(EmployeeAdvance $employeeAdvance)
    {
        $model = $this->employeeAdvanceRepo->showModel($employeeAdvance, ['employee.avatar', 'status', 'approver', 'repayments']);
        $model->setAttribute('repaid_amount', $model->repayments->sum('amount'));
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }

    public function approve(EmployeeAdvance $employeeAdvance)
    {
        return $this->decide($employeeAdvance, 'approved');
    }

    public function disapprove(EmployeeAdvance $employeeAdvance)
    {
        return $this->decide($employeeAdvance, 'rejected');
    }

    private function decide(EmployeeAdvance $employeeAdvance, string $decision)
    {
        return DB::transaction(function () use ($employeeAdvance, $decision) {
            $advance = EmployeeAdvance::query()->lockForUpdate()->findOrFail($employeeAdvance->id);
            if (strtolower($advance->status?->name ?? '') !== 'pending') {
                return response()->json([
                    'status' => false,
                    'error' => 'Only pending advance requests can be approved or disapproved.',
                ], 422);
            }

            $statusId = Status::where('model', 'EmployeeAdvance')->where('name', $decision)->value('id');
            if (!$statusId) {
                return response()->json([
                    'status' => false,
                    'error' => 'The requested advance status is not configured.',
                ], 422);
            }

            $advance->status_id = $statusId;
            if ($decision === 'approved') {
                $advance->approved_by = auth()->id();
                $advance->approved_at = now();
            }
            $advance->save();

            return response()->json([
                'status' => true,
                'message' => 'Advance request '.($decision === 'approved' ? 'approved.' : 'disapproved.'),
            ]);
        });
    }

    public function destroy(EmployeeAdvance $employeeAdvance)
    {
        try {
            if($this->employeeAdvanceRepo->softDeleteModel($employeeAdvance)) {
                return response()->json([
                    'status' => true,
                    'message' => module_message('deleted', $this->singularLabel)
                ]);
            } else{
                return response()->json([
                    'status' => false,
                    'error' => $this->singularLabel.' not deleted try again.'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function restore(EmployeeAdvance $employeeAdvance)
    {
        try {
            if($this->employeeAdvanceRepo->restoreModel($employeeAdvance)) {
                return redirect()->back()->with('message', module_message('restored', $this->singularLabel));
            } else {
                return false;
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function forceDelete(EmployeeAdvance $employeeAdvance)
    {
        try {
            if ($this->employeeAdvanceRepo->permanentlyDeleteModel($employeeAdvance)) {
                return response()->json([
                    'status' => true,
                    'message' => module_message('permanently-deleted', $this->singularLabel)
                ]);
            } else{
                return response()->json([
                    'status' => true,
                    'error' => $this->singularLabel.' not deleted try again.'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function bulkDelete()
    {
        try {
            $this->employeeAdvanceRepo->bulkDelete();
            return redirect()->route('back-office.employee_advances.index')->with('success', value: module_message('bulk-deleted', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkRestore()
    {
        try {
            $this->employeeAdvanceRepo->bulkRestore();
            return redirect()->route('back-office.employee_advances.index')->with('success', module_message('bulk-restored', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
