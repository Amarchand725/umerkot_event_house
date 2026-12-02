@can($permissionPrefix.'-edit')
    <a href="#"
       class="dropdown-item advance-request-decision"
       data-url="{{ route($routeInitialize.'.approve', $model->ulid) }}"
       data-decision="approve">
        Approve
    </a>
    <a href="#"
       class="dropdown-item advance-request-decision"
       data-url="{{ route($routeInitialize.'.disapprove', $model->ulid) }}"
       data-decision="disapprove">
        Disapprove
    </a>
@endcan
