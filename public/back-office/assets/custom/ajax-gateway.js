function initializeDataTable(pageUrl, columns, disableSearch = false) {
    const tableClass = '.data_table';

    if ($.fn.DataTable.isDataTable(tableClass)) {
        $(tableClass).DataTable().clear().destroy();
    }

    $(tableClass).DataTable({
        processing: true,
        serverSide: true,
        ordering: true,
        searching: !disableSearch,
        language: {
            processing: `
                <div class="d-flex justify-content-center p-3">
                    <div class="spinner-border text-primary"></div>
                </div>
            `
        },
        ajax: {
            url: pageUrl + "?loaddata=yes",
            type: "GET",
            data: function (d) {
                d.agent_id = $('#agentFilter').val();
                d.status_id = $('#statusFilter').val();
            }
        },
        columns: columns
    });
}

$('#agentFilter, #statusFilter').on('change', function () {
    $('.data_table').DataTable().ajax.reload();
});

$(document).on('click', '.show', function () {
    //used for read notification after success
    var targeted_modal = $(this).attr('data-bs-target');
    let clicked = $(this);
    // Declare dropdown outside so it's accessible later
    let dropdown = null;
    if(targeted_modal=='#'){
        dropdown = clicked.closest('.dropdown-menu');
    }else{
        var modal_label = clicked.attr('title');
        $(targeted_modal).find('#modal-label').html(modal_label);
        var html = `
        <div class="d-flex justify-content-center align-items-center" style="height: 20vw;">
            <div class="spinner-border spinner-border-lg text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>`;
        $(targeted_modal).find('#show-content').html(html);
    }

    var show_url = clicked.attr('data-show-url');
    $.ajax({
        url: show_url,
        method: 'GET',
        success: function (response) {
            if (response.hasOwnProperty('flag') && response.flag) { //used for read single notification
                if(response.status && response.show){
                    // Remove notification from dropdown
                    clicked.closest('.dropdown-notifications-item').remove();

                    // Decrease unread count
                    let badge = $('.badge-notifications');
                    let count = parseInt(badge.text());

                    if (count > 0) {
                        count--;
                        badge.text(count);
                    }
                }else if(response.status && response.index){
                    // Remove all notification items
                    if (!dropdown) {
                        // fallback in case dropdown wasn't set
                        dropdown = clicked.closest('.dropdown-menu');
                    }
                    dropdown.find('.dropdown-notifications-item').remove();

                    // Update badge
                    $('.badge-notifications').text(0);
                }
            }else{
                $(targeted_modal).find('#show-content').html(response);
                var show_tab = clicked.attr('data-show-tab');
                if (show_tab) {
                    var tabTrigger = $(targeted_modal).find('[data-bs-target="' + show_tab + '"]')[0];
                    if (tabTrigger) {
                        bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
                    }
                }
            }
        }
    });
});

$(document).on('click', '.delete', function () {
    var delete_url = $(this).attr('data-del-url');
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: delete_url,
                type: 'DELETE',
                success: function (response) {
                    if (response.status==true) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            timer: 1000,
                            showConfirmButton: false
                        });
                        var oTable = $('.data_table').dataTable();
                        oTable.fnDraw(false);
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.error || 'An unexpected error occurred.',
                            icon: 'error'
                        });
                    }
                },
                error: function (xhr) {
                    let errorMessage = "An unexpected error occurred. Please try again.";

                    if (xhr.status === 403 && xhr.responseJSON) {
                        errorMessage = xhr.responseJSON.message || "You do not have permission to perform this action.";
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        title: 'Permission Denied!',
                        text: errorMessage,
                        icon: 'error'
                    });
                }
            });
        }
    })
});

$(document).on('click', '.advance-request-decision', function (event) {
    event.preventDefault();
    const button = $(this);
    const decision = button.attr('data-decision');
    const approve = decision === 'approve';

    Swal.fire({
        title: approve ? 'Approve advance request?' : 'Disapprove advance request?',
        text: approve
            ? 'The approved request can then be disbursed for payroll repayment.'
            : 'The request will be marked as rejected.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: approve ? 'Approve' : 'Disapprove',
        confirmButtonColor: approve ? '#28a745' : '#d33',
    }).then((result) => {
        if (!result.isConfirmed) return;

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
        $.ajax({
            url: button.attr('data-url'),
            type: 'POST',
            success: function (response) {
                if (response.status) {
                    Swal.fire({
                        title: 'Done',
                        text: response.message,
                        icon: 'success',
                        timer: 1200,
                        showConfirmButton: false,
                    });
                    if ($.fn.DataTable.isDataTable('.data_table')) {
                        $('.data_table').DataTable().ajax.reload(null, false);
                    }
                } else {
                    Swal.fire('Error', response.error || 'Could not update the advance request.', 'error');
                }
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.error || 'Could not update the advance request.';
                Swal.fire('Error', message, 'error');
            }
        });
    });
});

$("form.submitBtnWithFileUpload").on('submit', function (e) {
    e.preventDefault();
    var thi = $(this);
    var url = $(this).attr('action');
    var method = $(this).attr('method');
    var modal_id = $(this).attr('data-modal-id');
    // Get the form data
    var formElement = $('#' + modal_id).find('#create-form');

    prepareFormDataBeforeSubmit(formElement);
    var formData = new FormData(formElement[0]);

    thi.find('.sub-btn').hide();
    thi.find('.loading-btn').show();

    $.ajax({
        url: url,
        type: method,
        data: formData,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {
            thi.find('.sub-btn').show();
            thi.find('.loading-btn').hide();
            if (response.success == true) {
                toastr.success(response.message, 'Success', { timeOut: 1000 });

                const route =
                    response?.data?.route ??
                    response?.route ??
                    null;

                if (route) {
                    window.location.href = route;
                } else {
                    var oTable = $('.data_table').dataTable();
                    oTable.fnDraw(false);

                    $('#' + modal_id).modal('hide');
                    $('#' + modal_id).removeClass('show');
                    $('#' + modal_id).parents('.card').find('.offcanvas-backdrop').removeClass('show');
                }
            }else if (response.error) {
                toastr.error(response.error);
            } else if (response.error == false) {
                toastr.error(response.message);
            }
        },
        error: function (xhr) {
            thi.find('.sub-btn').show();
            thi.find('.loading-btn').hide();
            // Parse the JSON response to get the error messages
            var errors = JSON.parse(xhr.responseText);

            // Reset the form errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').empty();
            $('.error').empty();

            // Loop through the errors and display them
            $.each(errors.errors, function (key, value) {
                const message = value[0];

                // Show a Toastr alert
                toastr.error(message);

                $('#' + key).addClass('is-invalid'); // Add the is-invalid class to the input element
                $('#' + key + '_error').text(value[0]); // Add the error message to the error element
            });
        }
    });
});

$(document).on('submit', '.ajax-form', function(e) {
    e.preventDefault();

    const form = $(this);
    const action = form.attr('action');
    const method = form.data('method') || 'POST';

    // Clear previous errors
    form.find('.error').text('');
    form.find('.is-invalid').removeClass('is-invalid');

    form.find('.sub-btn').hide();
    form.find('.loading-btn').show();

    $.ajax({
        url: action,
        method: method,
        data: new FormData(this),
        contentType: false,
        processData: false,
        beforeSend: () => {
            form.find('button[type="submit"]').prop('disabled', true);
        },
        success: (res) => {
            form.find('.sub-btn').show();
            form.find('.loading-btn').hide();
            form.find('button[type="submit"]').prop('disabled', false);

            // Show success message
            toastr.success(res.message || 'Saved successfully');

            if(form.data('mode') === 'redirect' && res.route){
                window.location.href = res.route;
            }
        },
        error: (xhr) => {
            form.find('.sub-btn').show();
            form.find('.loading-btn').hide();
            form.find('button[type="submit"]').prop('disabled', false);

            // Check if it's a validation error
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                const errors = xhr.responseJSON.errors;

                Object.keys(errors).forEach((field) => {
                    const fieldInput = form.find(`[name="${field}"]`);
                    fieldInput.addClass('is-invalid');
                    form.find(`#${field}_error`).text(errors[field][0]);
                });
            } else {
                // Fallback for other errors
                const message = xhr.responseJSON?.message || 'Something went wrong';
                toastr.error(message);
            }
        }
    });
});

function prepareFormDataBeforeSubmit(formElement) {
    $(formElement).find('.summernote').each(function () {
        var content = $(this).summernote('code');
        $(this).val(content);
    });
}

// Open modal for adding
$('#add-btn, .add-btn').on('click', function () {
    var targeted_modal = $(this).attr('data-bs-target');
    var store_url = $(this).attr('data-url');
    var modal_label = $(this).attr('data-title');
    var content_url = $(this).attr('data-create-url');

    loadForm(targeted_modal, store_url, modal_label, content_url, 'create');
});

// Open modal for editing
$(document).on('click', '.edit-btn', function () {
    var targeted_modal = $(this).attr('data-bs-target');
    var store_url = $(this).attr('data-url');
    var modal_label = $(this).attr('data-title');
    var content_url = $(this).attr('data-edit-url');

    loadForm(targeted_modal, store_url, modal_label, content_url, 'edit');
});

function loadForm(
    targeted_modal,
    store_url,
    modal_label,
    content_url,
    form_mode = 'create'
) {
    const modal = $(targeted_modal);
    const form = modal.find('#create-form');

    // Cancel any previous request for this modal
    const previousRequest = modal.data('form-request');

    if (previousRequest && previousRequest.readyState !== 4) {
        previousRequest.abort();
    }

    // Reset the old form and its UI state
    form[0]?.reset();

    modal.find('#modal-label').text(modal_label);

    form.attr('action', store_url);
    form.attr('method', 'POST');

    // Store which mode is being opened
    modal.data('form-mode', form_mode);

    // Clear stale content immediately
    modal.find('#edit-content').html(
        '<div class="text-center py-4">' +
            '<i class="fas fa-spinner fa-spin fa-2x"></i>' +
            '<div class="mt-2">Loading...</div>' +
        '</div>'
    );

    // Show a clean modal shell
    modal.find('.is-invalid').removeClass('is-invalid');
    modal.find('.invalid-feedback, .text-danger.error').empty();

    const request = $.ajax({
        url: content_url,
        method: 'GET',

        success: function (response) {
            // Ignore a response if another request has since replaced it
            if (modal.data('form-request') !== request) {
                return;
            }

            if (
                typeof response.flag !== 'undefined'
            ) {
                modal.find('#edit-content').html(response.html);
            } else {
                modal.find('#edit-content').html(response);
            }

            // Initialize Select2 only inside the current modal
            modal.find('#fields-wrapper select').each(function () {
                const select = $(this);

                if (select.hasClass('select2-hidden-accessible')) {
                    select.select2('destroy');
                }

                select.select2({
                    dropdownParent: select.closest('.field-item').length
                        ? select.closest('.field-item')
                        : modal,
                    width: '100%'
                });
            });

            // Lead Capture form initialization
            if (
                modal.find('#fields-wrapper').length &&
                typeof response.flag !== 'undefined' &&
                response.flag === true
            ) {
                fieldIndex = 0;
                modal.find('#fields-wrapper').empty();

                if (
                    typeof existingFields !== 'undefined' &&
                    Array.isArray(existingFields)
                ) {
                    existingFields.forEach(function (field, index) {
                        renderField(field, index);
                    });

                    fieldIndex = existingFields.length;
                }
            }

            // Reset wizard to the first step after fresh HTML is loaded
            modal.find('.wizard-step').addClass('d-none');
            modal.find('[data-step-content="1"]').removeClass('d-none');

            modal.find('[data-step]').removeClass('active');
            modal.find('[data-step="1"]').addClass('active');

            // Initialize form-specific calculations, if available
            if (typeof window.initializeEventForm === 'function') {
                window.initializeEventForm(modal, form_mode);
            }
        },

        error: function (xhr, status) {
            if (status === 'abort') {
                return;
            }

            if (xhr.status === 403) {
                modal.find('#edit-content').html(
                    '<div class="alert alert-danger text-center">' +
                    'You do not have permission to access this resource.' +
                    '</div>'
                );
            } else {
                modal.find('#edit-content').html(
                    '<div class="alert alert-danger text-center">' +
                    'An error occurred. Please try again later.' +
                    '</div>'
                );
            }
        },

        complete: function () {
            if (modal.data('form-request') === request) {
                modal.removeData('form-request');
            }
        }
    });

    modal.data('form-request', request);
}

// Clear temporary state when a modal is closed
$(document).on('hidden.bs.modal', '.modal', function () {
    const modal = $(this);
    const request = modal.data('form-request');

    if (request && request.readyState !== 4) {
        request.abort();
    }

    modal.removeData('form-request');
    modal.removeData('form-mode');

    // Remove dynamically loaded content so it cannot leak into the next opening
    modal.find('#edit-content').empty();
});

// function loadForm(targeted_modal, store_url, modal_label, content_url){
//     $(targeted_modal).find('#modal-label').html(modal_label);
//     $(targeted_modal).find("#create-form").attr("action", store_url);
//     $(targeted_modal).find("#create-form").attr("method", 'POST');

//     $.ajax({
//         url: content_url,
//         method: 'GET',
//         beforeSend: function () {
//             // Show a loading spinner or text before the response is loaded
//             $(targeted_modal).find('#edit-content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i> Loading...</div>');
//         },
//         success: function (response) {
//             const modal = $(targeted_modal);

//             if (typeof response.flag !== 'undefined') {
//                 // For THIS module only (create = false, edit = true)
//                 modal.find('#edit-content').html(response.html);
//             } else {
//                 // All other modules
//                 modal.find('#edit-content').html(response);
//             }

//             // ----- Initialize Select2 for all selects inside fields-wrapper -----
//             $('#fields-wrapper select').each(function () {
//                 $(this).select2({
//                     dropdownParent: $(this).closest('.field-item'),
//                     width: '100%',
//                 });
//             });

//             // ---------- Lead Capture form initialization ----------
//            if (
//                 modal.find('#fields-wrapper').length &&
//                 (typeof response.flag !== 'undefined' && response.flag === true)
//             ) {
//                 // Reset wrapper and index
//                 fieldIndex = 0;
//                 $('#fields-wrapper').html('');

//                 // Check if existingFields variable is passed from controller
//                 if (typeof existingFields !== 'undefined' && Array.isArray(existingFields)) {
//                     existingFields.forEach((field, i) => renderField(field, i));
//                     fieldIndex = existingFields.length;
//                 }
//             }
//             // ------------------------------------------------------
//         },
//         error: function (xhr) {
//             if (xhr.status === 403) {
//                 // Handle permission error
//                 $(targeted_modal).find('#edit-content').html('<div class="alert alert-danger text-center">You do not have permission to access this resource.</div>');
//             } else {
//                 // Handle other errors
//                 $(targeted_modal).find('#edit-content').html('<div class="alert alert-danger text-center">An error occurred. Please try again later.</div>');
//             }
//         }
//     });
// }
