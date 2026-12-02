<?php

use App\Models\Permission;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use PhpParser\Node\Scalar\MagicConst\Dir;

function exceptionErrors($exception)
{
    $code = (int) $exception->getCode();
    $httpCode = ($code >= 500 || $code < 200) ? 500 : (int)$code;
    switch (class_basename($exception)) {
        case 'UnauthorizedException':
            $response = errorResponse('You do not have required authorization.', 403);
            break;

        case 'AuthenticationException':
            return errorResponse('You are not authenticated. Please login.', 401);

        case 'ValidationException':
            $response = errorResponse($exception->getMessage(), 422, $exception->errors());
            break;

        case 'ModelNotFoundException':
            $modelBaseName = basename($exception->getModel());
            $ids  = $exception->getIds();
            $ids = implode(',', $ids);
            $response = errorResponse("No record found for model {$modelBaseName}"
                . ($ids != null ? " with ID {$ids}." : '.'), 404);
            break;

        case 'NotFoundHttpException':
            $response = errorResponse('The specified URL cannot be found.', 404);
            break;

        case 'AuthorizationException':
            $response = errorResponse($exception->getMessage(), 403);
            break;

        case 'MethodNotAllowedHttpException':
            $response = errorResponse($exception->getMessage(), 405);
            break;

        case 'ErrorException':
            $response = errorResponse($exception->getMessage(), $code);
            break;
        case 'Error':

            $message = $exception->getMessage();
            $twillioFind = str_contains($message, "Unable to create record: Authenticate",);
            preg_match('/\b\d{3}\b/', $message, $matches);
            $statusCode = @$matches[0] ? 400 : $code;
            $message = $twillioFind != '' ?
                "Unable to send message due to insufficient Twillio balance" : $message;
            $response = errorResponse($message,  $statusCode);
            break;


        default:
            $errors = [];
            if(config('app.debug')) {
                $errors =$exception->getTrace()?? $exception->getError();
            }
            $response = errorResponse($exception->getMessage(),  $httpCode, $errors);
            break;
    }


    return $response;
}

function generateOtp($otpLength = 6)
{
    return str_pad(mt_rand(0, pow(10, $otpLength) - 1), $otpLength, '0', STR_PAD_LEFT);
}

function getDateTimeFormat($dateTime){
    if (!$dateTime) {
        return '-';
    }

    try {
        return Carbon::parse($dateTime)->format('d, M Y | h:i A');
    } catch (\Exception $e) {
        return $dateTime; // fallback to raw value if parse fails
    }
}

function getDateFormat($date){
    return Carbon::parse($date)->format('d, M Y');
}


function SubPermissions($label)
{
    return Permission::where('label', $label)->get();
}

// Function to group permissions by their common prefix
function groupPermissions($permissions) {
    $groups = [];

    foreach ($permissions as $permission) {
        // Extract group name before the hyphen
        $groupName = strtok($permission, '-');

        // Add permission to the group
        $groups[$groupName][] = $permission;
    }

    return $groups;
}

function subPermissionFields(){
    return $sub_permission_fields = [
        'list' => 'list',
        'create' => 'create',
        'show' => 'show',
        'edit' => 'edit',
        'delete' => 'delete',
        'status' => 'status',
        'trashed' => 'trashed',
        'restore' => 'restore',
    ];
}

function badgeClass(string $status): string
{
    $statusColors = [
        'inspecting'             => 'bg-primary text-white',
        'finalized'        => 'bg-secondary text-white',
        'draft'        => 'bg-secondary text-white',
        'pending review' => 'bg-warning text-dark',
        'scheduled'    => 'bg-info text-white',
        'published'    => 'bg-success text-white',
        'archived'     => 'bg-dark text-white',
        'in_progress' => 'bg-warning text-white',
        'cancelled'                => 'bg-danger text-white',
        'unpaid'          => 'bg-danger text-white',
        'partial'          => 'bg-info text-white',
        'paid'           => 'bg-success text-white',
        'unpaid'         => 'bg-warning text-dark',
        'completed'           => 'bg-success text-white',
        'active'           => 'bg-success text-white',
        'pending'          => 'bg-danger text-white',
        'approved'         => 'bg-info text-white',
        'rejected'         => 'bg-danger text-white',
        'disbursed'        => 'bg-primary text-white',
        'settled'          => 'bg-success text-white',
        'de-active'          => 'bg-danger text-white',
        'confirmed'                => 'bg-info text-white',
        'present'                => 'bg-success text-white',
        'absent'                => 'bg-danger text-white',
        'half day'                => 'bg-warning text-white',
        'leave'                => 'bg-info text-white',
        'holiday'                => 'bg-primary text-white',
    ];

    return $statusColors[strtolower($status)] ?? 'bg-secondary text-white';
}

function statuses(){
    return [
        'open',
        'lost',
        'won',
        'abandoned'
    ];
}

function pipelines(){
    return [
        'paid social - leads',
        'sales pipeline',
    ];
}

function campaignTypes(): array
{
    return [
        'Email',
        'Social',
        'Call',
    ];
}

if (!function_exists('activityEventBadgeClass')) {
    function activityEventBadgeClass(string $event): string
    {
        $classes = [
            'created'  => 'bg-success text-white',
            'updated'  => 'bg-warning text-white',
            'deleted'  => 'bg-danger text-white',
            'restored' => 'bg-info text-white',
        ];

        return $classes[strtolower($event)] ?? 'bg-secondary text-white';
    }
}

if (!function_exists('module_label')) {
    function module_label(string $action, string $module, string $field = null)
    {
        $moduleName = __($module);

        switch ($action) {
            case 'add':
                return __('ui.add_item', ['module' => $moduleName]);
            case 'edit':
                return __('ui.edit_item', ['module' => $moduleName]);
            case 'show':
                return __('ui.show_item', ['module' => $moduleName]);
            case 'list':
                return __('ui.list_item', ['module' => $moduleName]);
            case 'status':
                return __('ui.status_item', ['module' => $moduleName]);
            case 'reschedule':
                return __('ui.reschedule_item', ['module' => $moduleName]);
            case 'password':
                return __('ui.change_password_item', ['module' => $moduleName]);
            case 'save':
                return __('ui.save', ['module' => $moduleName]);
            case 'cancel':
                return __('ui.cancel', ['module' => $moduleName]);
            case 'loading':
                return __('ui.loading', ['module' => $moduleName]);
            case 'delete':
                return __('ui.delete', ['module' => $moduleName]);
            case 'module_title':
                return __('ui.module_title', ['module' => $moduleName]);
            case 'notification':
                return __('ui.notification', ['module' => $moduleName]);
            case 'no_new_notification':
                return __('ui.no_new_notification', ['module' => $moduleName]);
            case 'view_all_notifications':
                return __('ui.view_all_notifications', ['module' => $moduleName]);
            case 'my_profile':
                return __('ui.my_profile', ['module' => $moduleName]);
            case 'log_out':
                return __('ui.log_out', ['module' => $moduleName]);
            case 'stop_impersonate':
                return __('ui.stop_impersonate', ['module' => $moduleName]);
            case 'impersonate':
                return __('ui.impersonate', ['module' => $moduleName]);
            case 'assign':
                return __('ui.assign_item', ['module' => $moduleName]);
            case 'schedule':
                return __('ui.schedule_item', ['module' => $moduleName]);

            case 'placeholder':
                if ($field) {
                    $fieldName = __($field);
                    return __('ui.enter_field', ['field' => $fieldName]);
                }
                return '';
            case 'tooltip_add':
                return __('Add');
            case 'tooltip_refresh':
                return __('ui.tooltip_refresh', ['module' => $moduleName]);
            case 'tooltip_edit':
                return __('ui.tooltip_edit', ['module' => $moduleName]);
            case 'tooltip_delete':
                return __('ui.tooltip_delete', ['module' => $moduleName]);
            case 'tooltip_impersonate':
                return __('ui.tooltip_impersonate', ['module' => $moduleName]);
            default:
                return '';
        }
    }
}

if (!function_exists('module_message')) {
    function module_message(string $type, string $module, string $user = null)
    {
        $moduleName = __($module);
        $params = ['module' => $moduleName];
        if ($user) {
            $params['user'] = $user;
        }
        return __('messages.' . $type, $params);
    }
}

function statusId($model, $name){
    $status = Status::where('model', $model)->where('name', $name)->first();
    return $status ? $status->id : null;
}

if (!function_exists('formatAmount')) {
    function formatAmount($value)
    {
        if ($value >= 1000000000) {
            return number_format($value / 1000000000, 1) . 'B';
        }

        if ($value >= 1000000) {
            return number_format($value / 1000000, 1) . 'M';
        }

        if ($value >= 1000) {
            return number_format($value / 1000, 1) . 'K';
        }

        return (string) $value;
    }
}
