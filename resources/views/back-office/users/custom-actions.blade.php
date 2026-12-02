@can($permissionPrefix.'-change_password')
    <x-action-button
        type="button"
        id="assign-btn"
        btn-class="dropdown-item edit-btn"
        title="Password"
        label="Password"
        icon="ti ti-key"
        data-bs-toggle="modal"
        data-bs-target="#create-pop-up-modal-for-file"
        :data-attributes="[
            'data-url' => route($routeInitialize.'.action.update-password', $model->ulid),
            'data-edit-url' => route($routeInitialize.'.action.edit', $model->ulid)
        ]"
    >Password</x-action-button>
@endcan
