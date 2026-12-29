@props(['permissions', 'role' => null])

@php
    $permissionColors = [
        'list' => 'primary',
        'view' => 'primary',
        'show' => 'primary',
        'create' => 'success',
        'edit' => 'warning',
        'update' => 'warning',
        'status' => 'info',
        'delete' => 'danger',
        'force-delete' => 'danger',
        'bulk-delete' => 'danger',
        'restore' => 'info',
        'bulk-restore' => 'info',
    ];
@endphp

<div class="table-responsive">
    <h5>Assign Permissions</h5>
    <table class="table table-bordered align-middle permission-table">
        <thead class="table-light">
            <tr>
                <th style="width: 120px;">
                    <div class="form-check mb-0">
                        <input class="form-check-input permission-select-all" type="checkbox" id="selectAllPermissions">
                        <label class="form-check-label" for="selectAllPermissions">Check All</label>
                    </div>
                </th>
                <th style="width: 220px;">Module</th>
                <th>Permissions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($permissions as $group => $groupPermissions)
                @php
                    $groupId = 'permission-group-' . \Illuminate\Support\Str::slug($group);
                    $groupSelected = isset($role) && $groupPermissions->every(fn ($permission) => $role->hasPermissionTo($permission->name));
                @endphp
                <tr>
                    <td>
                        <div class="form-check mb-0">
                            <input class="form-check-input permission-group-select" type="checkbox" id="{{ $groupId }}" data-group="{{ $group }}" {{ $groupSelected ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $groupId }}">Select</label>
                        </div>
                    </td>
                    <td class="fw-semibold">{{ \Illuminate\Support\Str::headline($group) }}</td>
                    <td>
                        <div class="permission-options">
                            @foreach ($groupPermissions as $permission)
                                @php
                                    $permissionId = 'permission-' . $permission->id;
                                    $action = \Illuminate\Support\Str::after($permission->name, '-');
                                    $color = $permissionColors[$action] ?? 'secondary';
                                @endphp
                                <label class="permission-option bg-label-{{ $color }}" for="{{ $permissionId }}" title="{{ $permission->name }}">
                                    <input
                                        class="form-check-input permission-item"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="{{ $permissionId }}"
                                        data-group="{{ $group }}"
                                        {{ isset($role) && $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                    >
                                    <span>{{ \Illuminate\Support\Str::headline($action) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
    .permission-options {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .permission-option {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem .65rem;
        border-radius: .375rem;
        cursor: pointer;
        white-space: nowrap;
    }

    .permission-option .form-check-input {
        margin: 0;
    }
</style>

@push('js')
<script>
    $(function () {
        const permissionItems = $('.permission-item');
        const groupCheckboxes = $('.permission-group-select');
        const allCheckbox = $('.permission-select-all');

        function refreshPermissionChecks() {
            groupCheckboxes.each(function () {
                const group = $(this).data('group');
                const items = permissionItems.filter(function () {
                    return $(this).data('group') === group;
                });
                const checkedCount = items.filter(':checked').length;

                this.checked = items.length > 0 && checkedCount === items.length;
                this.indeterminate = checkedCount > 0 && checkedCount < items.length;
            });

            const checkedCount = permissionItems.filter(':checked').length;
            allCheckbox.prop('checked', permissionItems.length > 0 && checkedCount === permissionItems.length);
            allCheckbox.prop('indeterminate', checkedCount > 0 && checkedCount < permissionItems.length);
        }

        allCheckbox.on('change', function () {
            permissionItems.prop('checked', this.checked);
            refreshPermissionChecks();
        });

        groupCheckboxes.on('change', function () {
            const group = $(this).data('group');
            permissionItems.filter(function () {
                return $(this).data('group') === group;
            }).prop('checked', this.checked);
            refreshPermissionChecks();
        });

        permissionItems.on('change', refreshPermissionChecks);
        refreshPermissionChecks();
    });
</script>
@endpush
