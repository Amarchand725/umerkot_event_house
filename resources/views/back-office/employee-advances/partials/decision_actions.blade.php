@can($permissionPrefix.'-edit')
    <a href="#"
       class="dropdown-item advance-request-decision"
       title="Approve"
       data-url="{{ route($routeInitialize.'.approve', $model->ulid) }}"
       data-decision="approve">
        <i class="ti ti-check me-1"></i><span>Approve</span>
    </a>
    <a href="#"
       class="dropdown-item advance-request-decision"
       title="Disapprove"
       data-url="{{ route($routeInitialize.'.disapprove', $model->ulid) }}"
       data-decision="disapprove">
        <i class="ti ti-x me-1"></i><span>Disapprove</span>
    </a>
@endcan
