@props([
    'size' => 'modal-lg',
])

<div class="dropdown">
    <a class="dropdown-toggle text-body cursor-pointer" data-bs-toggle="dropdown" style="--bs-dropdown-item-padding-y:0;">
        <i class="ti ti-dots-vertical ti-sm"></i>
    </a>

    <div class="dropdown-menu dropdown-menu-end">
        {{-- EXTRA ACTIONS FOR SPECIFIC MODULES --}}
        @if(!empty($extraActions))
            @foreach($extraActions as $action)
                {!! $action !!}
            @endforeach
        @endif
        @can($permissionPrefix.'-view')
            @if($permissionPrefix=='notification')
                <x-action-button
                    type="link"
                    href="#"
                    btn-class="dropdown-item show"
                    title="Show"
                    label="Show"
                    icon="ti ti-eye"
                    data-bs-toggle="modal"
                    data-bs-target="#details-modal"
                    :data-attributes="[
                        'data-show-url' => $model->data['url']
                    ]"
                >Show</x-action-button>
            @else
                <x-action-button
                    type="link"
                    href="#"
                    btn-class="dropdown-item show"
                    title="Show"
                    label="Show"
                    icon="ti ti-eye"
                    data-bs-toggle="modal"
                    data-bs-target="#details-modal"
                    :data-attributes="[
                        'data-show-url' => route($routeInitialize.'.show', $model->ulid)
                    ]"
                >Show</x-action-button>
            @endif
        @endcan
        @can($permissionPrefix.'-edit')
            @if($permissionPrefix=='role')
                <x-action-button
                    type="link"
                    href="{{ route($routeInitialize.'.edit', $model->ulid) }}"
                    btn-class="dropdown-item"
                    title="Edit"
                    label="Edit"
                    icon="ti ti-pencil"
                >Edit</x-action-button>
            @else
                <x-action-button
                    type="button"
                    id="edit-btn"
                    btn-class="dropdown-item edit-btn"
                    title="Edit"
                    label="Edit"
                    icon="ti ti-pencil"
                    data-bs-toggle="modal"
                    data-bs-target="#create-pop-up-modal-for-file"
                    :data-attributes="[
                        'data-url' => route($routeInitialize. '.update', $model->ulid),
                        'data-edit-url' => route($routeInitialize. '.edit', $model->ulid)
                    ]"
                >Edit</x-action-button>
            @endif
        @endcan
        @if($permissionPrefix=='user')
            @can($permissionPrefix.'-impersonate')
                <x-action-button
                    type="link"
                    href="{{ route('impersonate', ['id' => $model->id]) }}"
                    btn-class="dropdown-item"
                    title="Impersonate"
                    label="Impersonate"
                    icon="ti ti-user-check"
                >Impersonate</x-action-button>
            @endcan
        @endif
        @can($permissionPrefix.'-delete')
            <x-action-button
                type="link"
                href="javascript:;"
                btn-class="dropdown-item delete"
                title="Delete"
                label="Delete"
                icon="ti ti-trash"
                :data-attributes="[
                    'data-del-url' => route($routeInitialize.'.destroy', $model->ulid)
                ]"
            >Delete</x-action-button>
        @endcan
    </div>
</div>
