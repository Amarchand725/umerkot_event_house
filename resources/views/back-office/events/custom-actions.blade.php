@can($permissionPrefix . '-invoice')
    <x-action-button
        type="link"
        btn-class="dropdown-item"
        title="Invoice"
        label="Invoice"
        icon="ti ti-file-invoice"
        :href="route($routeInitialize.'.action.invoice', ['event' => $model->ulid])"
    />
@endcan

@can($permissionPrefix.'-status')
    <x-action-button
        type="button"
        id="edit-btn"
        btn-class="dropdown-item edit-btn"
        title="Status"
        label="Status"
        icon="ti ti-refresh"
        data-bs-toggle="modal"
        data-bs-target="#create-pop-up-modal-for-file"
        :data-attributes="[
            'data-url' => route($routeInitialize.'.update-status', $model->ulid),
            'data-edit-url' => route($routeInitialize.'.action.status', ['event' => $model->ulid])
        ]"
    >Status</x-action-button>
@endif

@can($permissionPrefix.'-payment')
    <x-action-button
        type="button"
        id="edit-btn"
        btn-class="dropdown-item edit-btn"
        title="Payment"
        label="Payment"
        icon="ti ti-cash"
        data-bs-toggle="modal"
        data-bs-target="#create-pop-up-modal-for-file"
        :data-attributes="[
            'data-url' => route($routeInitialize.'.store-payment', $model->ulid),
            'data-edit-url' => route($routeInitialize.'.action.payment', ['event' => $model->ulid])
        ]"
    >Payment</x-action-button>
@endif

@can($permissionPrefix.'-order')
    <x-action-button
        type="button"
        id="edit-btn"
        btn-class="dropdown-item edit-btn"
        title="Order"
        label="Order"
        icon="ti ti-shopping-cart"
        data-bs-toggle="modal"
        data-bs-target="#create-pop-up-modal-for-file"
        :data-attributes="[
            'data-url' => route($routeInitialize.'.store-order', $model->ulid),
            'data-edit-url' => route($routeInitialize.'.action.order', ['event' => $model->ulid])
        ]"
    >Order</x-action-button>
@endif
@can($permissionPrefix.'-return-order')
    <x-action-button
        type="button"
        id="edit-btn"
        btn-class="dropdown-item edit-btn"
        title="Return"
        label="Return"
        icon="ti ti-arrow-back-up"
        data-bs-toggle="modal"
        data-bs-target="#create-pop-up-modal-for-file"
        :data-attributes="[
            'data-url' => route($routeInitialize.'.store-return-order', $model->ulid),
            'data-edit-url' => route($routeInitialize.'.action.return-order', ['event' => $model->ulid])
        ]"
    >Return</x-action-button>
@endif
