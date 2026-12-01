<?php

namespace App\Modules\Employee\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\Employee\Repositories\Contracts\EmployeeContract;
use App\Modules\Employee\Http\Requests\EmployeeRequest;
use App\Http\Requests\EmployeeStatusRequest;
use App\Modules\Employee\Models\Employee;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Status;
use App\Modules\Designation\Models\Designation;

use App\Enum\CommissionTypeEnum;
use App\Enum\PayTypeEnum;
use App\Enum\CommissionBasisEnum;

class EmployeeController extends BaseModuleController
{
    protected $status;
    protected $designationModel;

    public function __construct(
        protected EmployeeContract $employeeRepo
    ){
        $this->status = new Status();
        $this->designationModel = new Designation();
        // Initialize common module variables automatically
        $this->autoInit();
    }

    public function index(Request $request)
    {
        $columns = [
            'employee_display_name' => ['label' => 'Employee', 'html' => true, 'searchable' => 'name'],
            'designation_name' => ['label' => 'Designation', 'searchable' => false],
            'status_name'     => ['label' => 'Status', 'html' => true, 'searchable' => false],
            'author_id'     => ['label' => 'Author', 'html' => true, 'searchable' => false],
            'created_at' => ['label' => 'Created At', 'searchable' => 'created_at'],
            'action'     => ['label' => 'Action', 'html' => true, 'searchable' => false],
        ];

        $query = $this->employeeRepo->getAll()->with(['compensation.designation', 'avatar']);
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
        $designation = $row->compensation?->designation?->name;
        $avatarPath = $row->avatar?->path
            ? asset('storage/' . $row->avatar->path)
            : asset('back-office/assets/img/avatars/default-avatar.png');
        $row->employee_display_name = '<div class="d-flex align-items-center gap-2">'
            . '<img src="'.e($avatarPath).'" width="36" height="36" class="rounded-circle" alt="Employee profile">'
            . '<div class="d-flex flex-column"><span>'.e(ucfirst($row->name ?? '-')).'</span>'
            . '<small class="text-muted">'.e($row->phone ?? '-').'</small></div></div>';
        $row->designation_name = e($designation ?? '-');

        $status = $row->status?->name ?? 'de-active';
        $row->status_name = '<span class="badge rounded-pill px-3 py-2 '. badgeClass($status) .'">'
                    . strtoupper($status) .
                    '</span>';

        $row->author_id = $row->author
                ? view('back-office.partials.avatar', ['user' => $row->author])->render()
                : '-';

        $salaryHistoryAction = view('back-office.employees.partials.salary_history_action', [
            'showUrl' => route($this->routePrefix.'.show', $row->ulid),
            'permissionPrefix' => $this->permissionPrefix,
        ])->render();

        $row->action = view('back-office.partials.actions', [
            'model'            => $row,
            'permissionPrefix' => $this->permissionPrefix,
            'routeInitialize'  => $this->routePrefix,
            'singularLabel'    => $this->singularLabel,
            'extraActions'     => [$salaryHistoryAction],
        ])->render();

        return $row;
    }

    public function create()
    {
        $formData = $this->getFormData();

        return (string) view(
            $this->pathInitialize.'.create_content',
            array_merge($formData, get_defined_vars())
        );
    }

    public function store(EmployeeRequest $request)
    {
        $payload = $request->validated();

        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload) {
                $this->employeeRepo->storeModel($payload);
            });
            return successResponse($response, module_message('created', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function edit(Employee $employee)
    {
        $formData = $this->getFormData();
        $statuses = $this->status->where('model', 'Employee')->get();
        $model = $this->employeeRepo->showModel($employee);

        return (string) view(
            $this->pathInitialize.'.edit_content',
            array_merge($formData, get_defined_vars())
        );
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $employee) {
                $response = $this->employeeRepo->updateModel($employee, $payload);
            });
            return successResponse($response, module_message('updated', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Employee $employee)
    {
        $model = $this->employeeRepo->showModel($employee, [
            'compensation.designation', 'compensation.status', 'compensations.designation',
            'compensations.status', 'status', 'avatar',
            'cnicFront', 'cnicBack', 'refrence', 'author.avatar',
        ]);
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }

    public function destroy(Employee $employee)
    {
        try {
            if($this->employeeRepo->softDeleteModel($employee)) {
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

    public function restore(Employee $employee)
    {
        try {
            if($this->employeeRepo->restoreModel($employee)) {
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

    public function forceDelete(Employee $employee)
    {
        try {
            if ($this->employeeRepo->permanentlyDeleteModel($employee)) {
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
            $this->employeeRepo->bulkDelete();
            return redirect()->route('back-office.employees.index')->with('success', value: module_message('bulk-deleted', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkRestore()
    {
        try {
            $this->employeeRepo->bulkRestore();
            return redirect()->route('back-office.employees.index')->with('success', module_message('bulk-restored', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function status(Employee $employee)
    {
        $formData = $this->getFormData();
        $statuses = $this->status->where('model', 'Employee')->get();
        $model = $this->employeeRepo->showModel($employee);

        return (string) view(
            $this->pathInitialize . '.status_content',
            array_merge($formData, get_defined_vars())
        );
    }

    public function updateStatus(EmployeeStatusRequest $request, Employee $employee)
    {
        $payload = $request->validated();

        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $employee) {
                $response = $this->employeeRepo->updateStatus($employee, $payload);
            });
            $response = $response->toArray();
            $response['route'] = route($this->routePrefix . '.index');

            return successResponse($response, module_message('status_changed', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500); // optional HTTP 500
        }
    }

    private function getFormData(): array
    {
        return [
            'compensation_types' => CommissionTypeEnum::cases(),
            'pay_types' => array_values(array_filter(
                PayTypeEnum::cases(),
                fn (PayTypeEnum $type) => in_array($type->value, ['monthly', 'daily', 'hourly'], true)
            )),
            'commission_basises' => CommissionBasisEnum::cases(),
            'designations' => $this->designationModel->where('status_id', statusId('Designation', 'active'))->get(),
        ];
    }
}
