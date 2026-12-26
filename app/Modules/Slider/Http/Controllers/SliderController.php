<?php

namespace App\Modules\Slider\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\Slider\Repositories\Contracts\SliderContract;
use App\Modules\Slider\Http\Requests\SliderRequest;
use App\Modules\Slider\Models\Slider;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Status;

class SliderController extends BaseModuleController
{
    protected $status;

    public function __construct(
        protected SliderContract $sliderRepo
    ){
        $this->status = new Status();
        // Initialize common module variables automatically
        $this->autoInit();
    }

    public function index(Request $request)
    {
        $columns = [
            'image_display' => ['label' => 'Image', 'html' => true, 'orderable' => false, 'searchable' => false],
            'title'      => ['label' => 'Title', 'searchable' => 'title'],
            'sub_title'      => ['label' => 'Sub Title', 'html' => true, 'searchable' => 'sub_title'],
            'status_display' => ['label' => 'Status', 'html' => true, 'searchable' => false],
            // 'author_display' => ['label' => 'Author', 'html' => true, 'searchable' => false],
            'created_at' => ['label' => 'Created At', 'searchable' => 'created_at'],
            'action_display' => ['label' => 'Action', 'html' => true, 'searchable' => false],
        ];

        $query = $this->sliderRepo->getAll()->with(['attachment', 'status', 'author']);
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
        $status = $row->status?->name ?? 'de-active';
        $row->status_display = '<span class="badge rounded-pill px-3 py-2 '. badgeClass($status) .'">'
                    . strtoupper($status) .
                    '</span>';

        $row->author_display = $row->author
                ? view('back-office.partials.avatar', ['user' => $row->author])->render()
                : '-';

        $row->image_display = $row->attachment?->path
            ? '<img src="'.e(asset('storage/' . $row->attachment->path)).'" alt="Slider image" class="img-thumbnail" style="width:72px;height:48px;object-fit:cover;">'
            : '-';

        $row->action_display = view('back-office.partials.actions', [
            'model'            => $row,
            'permissionPrefix' => $this->permissionPrefix,
            'routeInitialize'  => $this->routePrefix,
            'singularLabel'    => $this->singularLabel,
        ])->render();

        return $row;
    }

    public function create()
    {
        return (string) view($this->pathInitialize.'.create_content', get_defined_vars());
    }

    public function store(SliderRequest $request)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload) {
                $this->sliderRepo->storeModel($payload);
            });
            return successResponse($response, module_message('created', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function edit(Slider $slider)
    {
        $statuses = $this->status->where('model', 'Slider')->get();
        $model = $this->sliderRepo->showModel($slider);
        return (string) view($this->pathInitialize.'.edit_content', get_defined_vars());
    }

    public function update(SliderRequest $request, Slider $slider)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $slider) {
                $this->sliderRepo->updateModel($slider, $payload);
            });
            return successResponse($response, module_message('updated', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Slider $slider)
    {
        $model = $this->sliderRepo->showModel($slider, ['attachment', 'status', 'author']);
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }

    public function destroy(Slider $slider)
    {
        try {
            if($this->sliderRepo->softDeleteModel($slider)) {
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

    public function restore(Slider $slider)
    {
        try {
            if($this->sliderRepo->restoreModel($slider)) {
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

    public function forceDelete(Slider $slider)
    {
        try {
            if ($this->sliderRepo->permanentlyDeleteModel($slider)) {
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
            $this->sliderRepo->bulkDelete();
            return redirect()->route('back-office.sliders.index')->with('success', value: module_message('bulk-deleted', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkRestore()
    {
        try {
            $this->sliderRepo->bulkRestore();
            return redirect()->route('back-office.sliders.index')->with('success', module_message('bulk-restored', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateStatus(SliderStatusRequest $request, Slider $slider)
    {
        $payload = $request->validated();

        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $slider) {
                $response = $this->sliderRepo->updateStatus($event, $payload);
            });
            $response['route'] = route($this->routePrefix . '.index');

            return successResponse($response, module_message('status_changed', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500); // optional HTTP 500
        }
    }
}
