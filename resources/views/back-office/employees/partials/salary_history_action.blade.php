@can($permissionPrefix.'-view')
    <a href="#"
       class="dropdown-item show"
       title="Employee Salary History"
       data-bs-toggle="modal"
       data-bs-target="#details-modal"
       data-show-url="{{ $showUrl }}"
       data-show-tab="#employee-salary-history-tab">
        <i class="ti ti-history me-1"></i><span>Salary History</span>
    </a>
@endcan
