<?php

namespace App\Modules\Blog\Http\Controllers;

use App\Http\Controllers\BackOffice\BaseModuleController;
use App\Modules\Blog\Repositories\Contracts\BlogContract;
use App\Modules\Blog\Http\Requests\BlogRequest;
use App\Modules\Blog\Models\Blog;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Status;

class BlogController extends BaseModuleController
{
    protected $status;

    public function __construct(
        protected BlogContract $blogRepo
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
            'status_display'     => ['label' => 'Status', 'html' => true, 'searchable' => false],
            'author_display'     => ['label' => 'Author', 'html' => true, 'searchable' => false],
            'created_at' => ['label' => 'Created At', 'searchable' => 'created_at'],
            'action'     => ['label' => 'Action', 'html' => true, 'searchable' => false],
        ];

        $query = $this->blogRepo->getAll()->with(['status', 'author', 'attachment']);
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
            ? '<img src="'.e(asset('storage/' . $row->attachment->path)).'" alt="Blog image" class="img-thumbnail" style="width:72px;height:48px;object-fit:cover;">'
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
        $statuses = $this->blogStatuses();
        return (string) view($this->pathInitialize.'.create_content', get_defined_vars());
    }

    public function store(BlogRequest $request)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload) {
                $this->blogRepo->storeModel($payload);
            });
            return successResponse($response, module_message('created', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function edit(Blog $blog)
    {
        $statuses = $this->blogStatuses();
        $model = $this->blogRepo->showModel($blog, ['status', 'attachment']);
        return (string) view($this->pathInitialize.'.edit_content', get_defined_vars());
    }

    private function blogStatuses()
    {
        $statusOrder = ['draft', 'pending review', 'scheduled', 'published', 'archived'];

        return $this->status->where('model', 'Blog')
            ->get()
            ->sortBy(fn ($status) => array_search(strtolower($status->name), $statusOrder, true) ?: 0)
            ->values();
    }

    public function update(BlogRequest $request, Blog $blog)
    {
        $payload = $request->validated();
        try {
            $response = null;
            DB::transaction(function () use (&$response, $payload, $blog) {
                $this->blogRepo->updateModel($blog, $payload);
            });
            return successResponse($response, module_message('updated', $this->singularLabel));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Blog $blog)
    {
        $model = $this->blogRepo->showModel($blog, ['status', 'author.avatar', 'attachment']);
        return (string) view($this->pathInitialize.'.show_content', get_defined_vars());
    }

    public function destroy(Blog $blog)
    {
        try {
            if($this->blogRepo->softDeleteModel($blog)) {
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

    public function restore(Blog $blog)
    {
        try {
            if($this->blogRepo->restoreModel($blog)) {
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

    public function forceDelete(Blog $blog)
    {
        try {
            if ($this->blogRepo->permanentlyDeleteModel($blog)) {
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
            $this->blogRepo->bulkDelete();
            return redirect()->route('back-office.blogs.index')->with('success', value: module_message('bulk-deleted', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bulkRestore()
    {
        try {
            $this->blogRepo->bulkRestore();
            return redirect()->route('back-office.blogs.index')->with('success', module_message('bulk-restored', $this->singularLabel));
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
