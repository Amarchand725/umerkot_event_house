<?php

namespace App\Modules\Gallery\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\Gallery\Repositories\Contracts\GalleryContract;
use App\Modules\Gallery\Http\Requests\GalleryRequest;
use App\Modules\Gallery\Models\Gallery;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Status;

class GalleryController extends BaseModuleController
{
    protected $status;

    public function __construct(
        protected GalleryContract $galleryRepo
    ){
        $this->status = new Status();
        // Initialize common module variables automatically
        $this->autoInit();
    }

    public function index(Request $request)
    {
        $columns = [
            'images_display' => ['label' => 'Images', 'html' => true, 'orderable' => false, 'searchable' => false],
            'title'      => ['label' => 'title', 'searchable' => 'title'],
            'status_display' => ['label' => 'Status', 'html' => true, 'searchable' => false],
            'author_id'     => ['label' => 'Author', 'html' => true, 'searchable' => false],
            'created_at' => ['label' => 'Created At', 'searchable' => 'created_at'],
            'action'     => ['label' => 'Action', 'html' => true, 'searchable' => false],
        ];

        $query = $this->galleryRepo->getAll()->with(['attachments', 'status', 'author']);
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
        $status = $row->status?->name ?? 'draft';
        $row->status_display = '<span class="badge rounded-pill px-3 py-2 '. badgeClass($status) .'">'
                    . strtoupper($status) .
                    '</span>';

        $row->author_id = $row->author
                ? view('back-office.partials.avatar', ['user' => $row->author])->render()
                : '-';

        $firstImage = $row->attachments->first();
        $row->images_display = $firstImage
            ? '<img src="'.e(asset('storage/' . $firstImage->path)).'" alt="Gallery image" class="img-thumbnail" style="width:72px;height:48px;object-fit:cover;">'
            : '-';

        $row->action = view('back-office.partials.actions', [
            'model'            => $row,
            'permissionPrefix' => $this->permissionPrefix,
            'routeInitialize'  => $this->routePrefix,
            'singularLabel'    => $this->singularLabel,
        ])->render();

        return $row;
    }

    public function create()
    {
        $events = \App\Modules\Event\Models\Event::with(['customer', 'eventCategory'])->latest('start_date')->get();
        $statuses = $this->status->where('model', 'Gallery')->get();
        return (string) view($this->pathInitialize.'.create_content', get_defined_vars());
    }

    public function store(GalleryRequest $request)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload) {
                $this->galleryRepo->storeModel($payload);
            });
            return successResponse($response, module_message('created', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function edit(Gallery $gallery)
    {
        $statuses = $this->status->where('model', 'Gallery')->get();
        $events = \App\Modules\Event\Models\Event::with(['customer', 'eventCategory'])->latest('start_date')->get();
        $model = $this->galleryRepo->showModel($gallery, ['event', 'status', 'attachments']);
        return (string) view($this->pathInitialize.'.edit_content', get_defined_vars());
    }

    public function update(GalleryRequest $request, Gallery $gallery)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $gallery) {
                $this->galleryRepo->updateModel($gallery, $payload);
            });
            return successResponse($response, module_message('updated', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Gallery $gallery)
    {
        $model = $this->galleryRepo->showModel($gallery, ['event', 'status', 'author.avatar', 'attachments']);
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }

    public function destroy(Gallery $gallery)
    {
        try {
            if($this->galleryRepo->softDeleteModel($gallery)) {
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

    public function restore(Gallery $gallery)
    {
        try {
            if($this->galleryRepo->restoreModel($gallery)) {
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

    public function forceDelete(Gallery $gallery)
    {
        try {
            if ($this->galleryRepo->permanentlyDeleteModel($gallery)) {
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
            $this->galleryRepo->bulkDelete();
            return redirect()->route('back-office.galleries.index')->with('success', value: module_message('bulk-deleted', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkRestore()
    {
        try {
            $this->galleryRepo->bulkRestore();
            return redirect()->route('back-office.galleries.index')->with('success', module_message('bulk-restored', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
