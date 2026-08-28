@extends('layouts.app')

@section('content')


<div class="container mt-5">
    <!-- Display success message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
	<div class="row g-3 align-items-center">
	  <div class="col-12 col-md-2">
		<select class="form-select" name="bulk_action" id="bulk_action">
			<option value="">Bulk Action</option>
			<option value="1">Move to Trash</option>
		</select>
	  </div>
	  <div class="col-12 col-md-10">
		<button type="button" id="bulk_submit" name="bulk_submit" class="btn btn-light border">Apply</button>
		<button type="button" id="export_excel" name="export_excel" class="float-right btn btn-success border"><i class="fa fa-file-excel-o"></i> Export Excel</button>
	  </div>
	</div>
  <div class="row">
    <div class="col-12 col-md-12">
		<table id="pages_list" class="table table-striped table-bordered" style="width:100%">
			<thead>
				<tr class="action_area">
					<th class="tbl_col1"><input type="checkbox" class="form-check-input" id="check_all" name="check_all"/></th>
					<th class="tbl_col2">Name</th>
					<th class="tbl_col3">Mobile</th>
					<th class="tbl_col3">DOB</th>
					<th class="tbl_col3">District</th>
					<th class="tbl_col3">City</th>
					<th class="tbl_col3">Status</th>
					<th class="tbl_col5">Date</th>
				</tr>
			</thead>
			<tbody>
                @if($users)
                    @foreach ($users as $user)
                        <tr class="action_area">
                            <td><input type="checkbox" class="form-check-input" name="check_single"/></td>
                            <td>
                                <span>{{ $user->name }}</span>
                                <div class="btn_action_area">
                                    <a href="{{ route('admin.editcompany',$user->id) }}" target="_new">Edit</a>
                                    <a href="#" class="text-danger page_trash" data-id="{{ $user->id }}">Trash</a>
                                    <a href="#" class="text-success page_sms" data-id="{{ $user->id }}">Send SMS</a>
                                    <a href="#" class="text-info page_email" data-id="{{ $user->id }}">Send Email</a>
                                    {{-- <a href="{{ route('frontend.page',$musicTrack->id) }}" target="_new">View</a> --}}
                                    <a href="#" class="text-{{ $user->status == 1 ? 'danger' : 'success' }} page_status" data-id="{{ $user->id }}">{{ $user->status == 1 ? 'Inactive' : 'Active' }}</a>                               
                                </div>
                            </td>
                            <td>{{ $user->detail->mobile ?? '' }}</td>
                            <td>{{ !empty($user->detail->dob) ? \Carbon\Carbon::parse($user->detail->dob)->format('Y-m-d') : '' }}</td>
                            <td>{{ $user->detail?->district?->name ?? '' }}</td>
                            <td>{{ $user->detail?->cities?->name ?? '' }}</td>
                            <td><span class="badge bg-{{ $user->status == 1 ? 'success' : 'danger' }}">{{ $user->status == 1 ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="publish_badge">Published</div>
                                <div class="date_time">{{ \Carbon\Carbon::parse($user->updated_at)->format('Y/m/d \a\t g:i a') }}</div>
                            </td>
                        </tr>
                    @endforeach
                @endif
			</tbody>
			<tfoot>
				<tr class="action_area">
					<th class="tbl_col1"><input type="checkbox" class="form-check-input" id="check_all_footer" name="check_all"/></th>
					<th class="tbl_col2">Name</th>
					<th class="tbl_col3">Mobile</th>
					<th class="tbl_col3">DOB</th>
					<th class="tbl_col3">District</th>
					<th class="tbl_col3">City</th>
					<th class="tbl_col3">Status</th>
					<th class="tbl_col5">Date</th>
				</tr>
			</tfoot>
		</table>
    </div>
  </div>
</div>

@endsection

@push('css')
    <style>

    </style>
@endpush

@push('scripts')
    <script>

$(document).on('click', '.page_status', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');

        let ajax_url = "{{ route('admin.companychangestatus', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        AlertModelDetails(
            'Confirm Status Change',
            'Are you sure you want to change the status of this Company?',
            'Cancel',
            'Change Status',
            page_id,
            ajax_url,
            'POST'
        );

        $('#alertModelBtnOk').off('click').on('click', function (e) {
            e.preventDefault();

            $.ajax({
                url: ajax_url,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    alertPageId: page_id
                },
                success: function (response) {
                    $('#alertModel').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    $('#alertModel').modal('hide');

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Something went wrong'
                    });
                }
            });
        });
    });


        $('.page_sms').on('click', function (e) {
            e.preventDefault();

            let page_id = $(this).data('id');

            let ajax_url = "{{ route('admin.companysendsms', ':id') }}";
            ajax_url = ajax_url.replace(':id', page_id);

            let email_layout = `
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control"
                            name="sms_message"
                            id="sms_message"
                            required
                            data-parsley-required-message="Message is required"></textarea>
                </div>
            `;

            AlertModelDetails(
                'Feedback SMS From Admin',
                email_layout,
                'Cancel',
                'Send SMS',
                page_id,
                ajax_url,
                'POST',
                '',
                'modal-lg'
            );

        setTimeout(function () {

            if (CKEDITOR.instances.email_message) {
                CKEDITOR.instances.email_message.destroy(true);
            }

            CKEDITOR.replace('sms_message', {
                height: 250
            });

            $('#frmAlertModel').parsley();

        }, 300);


        $('#alertModelBtnOk').off('click').on('click', function (e) {
            e.preventDefault();

            if (CKEDITOR.instances.sms_message) {
                let plainText = $('<div>')
                    .html(CKEDITOR.instances.sms_message.getData())
                    .text()
                    .trim();
                $('#sms_message').val(plainText);
            }
            let form = $('#frmAlertModel');
            if (form.parsley().validate()) {
                $.ajax({
                    url: form.attr('action'),
                    type: form.attr('method'),
                    data: form.serialize(),
                    beforeSend: function() {
                        $('#alertModelBtnOk').prop('disabled', true);
                        $('#loading_response').removeClass('d-none');
                    },
                    success: function (response) {
                        $('#alertModel').modal('hide');
                        $('#alertModelBtnOk').prop('disabled', false);
                        $('#loading_response').addClass('d-none');

                        if (CKEDITOR.instances.sms_message) {
                            //CKEDITOR.instances.email_message.destroy(true);
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message
                        });
                    },
                    error: function (xhr) {
                        let errorMessage = 'Something went wrong';

                        if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });
                    }
                });

            }
        });
    }); 

    $('.page_email').on('click', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');

        let ajax_url = "{{ route('admin.companysendemail', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        let email_layout = `
            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text"
                    class="form-control"
                    name="email_subject"
                    id="email_subject"
                    required
                    data-parsley-required-message="Subject is required">
            </div>

            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control"
                    name="email_message"
                    id="email_message"
                    required
                    data-parsley-required-message="Message is required"></textarea>
            </div>
        `;

        AlertModelDetails(
            'Feedback Email From Admin',
            email_layout,
            'Cancel',
            'Send Email',
            page_id,
            ajax_url,
            'POST',
            '',
            'modal-lg'
        );

        setTimeout(function () {

            if (CKEDITOR.instances.email_message) {
                CKEDITOR.instances.email_message.destroy(true);
            }

            CKEDITOR.replace('email_message', {
                height: 250
            });

            $('#frmAlertModel').parsley();

        }, 300);

        $('#alertModelBtnOk').off('click').on('click', function (e) {
            e.preventDefault();

            if (CKEDITOR.instances.email_message) {
                CKEDITOR.instances.email_message.updateElement();
            }

            let form = $('#frmAlertModel');

            if (form.parsley().validate()) {

                $.ajax({
                    url: form.attr('action'),
                    type: form.attr('method'),
                    data: form.serialize(),

                    beforeSend: function () {
                        $('#alertModelBtnOk').prop('disabled', true);
                        $('#loading_response').removeClass('d-none');
                    },

                    success: function (response) {

                        $('#alertModel').modal('hide');

                        if (CKEDITOR.instances.email_message) {
                            CKEDITOR.instances.email_message.destroy(true);
                        }

                        $('#frmAlertModel')[0].reset();

                        $('#alertModelBtnOk').prop('disabled', false);
                        $('#loading_response').addClass('d-none');

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message
                        });
                    },

                    error: function (xhr) {

                        $('#alertModelBtnOk').prop('disabled', false);
                        $('#loading_response').addClass('d-none');

                        let errorMessage = 'Something went wrong';

                        if (xhr.responseJSON?.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });
                    }
                });

            }
        });
    });

    $('#export_excel').on('click', function (e) {
        e.preventDefault();

        var search = $('#pages_list').DataTable().search();

        if (!search) {
            search = 'all';
        }

        window.location.href =
            "{{ route('admin.reportcompanies', ['search' => '__SEARCH__']) }}"
            .replace('__SEARCH__', encodeURIComponent(search));
    });
            
    $('#check_all').on('click', function() {
      const isChecked = $(this).prop('checked');
	  $('#check_all_footer').prop('checked', isChecked);
      $('input[name="check_single"]').prop('checked', isChecked);
    });

	$('#check_all_footer').on('click', function() {
      const isChecked = $(this).prop('checked');
	  $('#check_all').prop('checked', isChecked);
      $('input[name="check_single"]').prop('checked', isChecked);
    });

    $('.page_trash').on('click', function () {
        let page_id = $(this).data('id'); // Use .data() instead of .attr()
        console.log("Selected Page ID: ", page_id);

        var ajax_url = "{{ route('admin.deletecompany', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        // Call the AlertModelDetails function
        AlertModelDetails(
            'Confirm Deletion',
            'Are you sure you want to delete this Company?',
            'Cancel',
            'Delete',
            page_id,
            ajax_url,
            'POST'
        );

        // Ensure the delete confirmation button works correctly
        $('#alertModelBtnOk')
            .off('click') // Remove previous bindings to prevent duplicate event triggers
            .on('click', function () {
                if ($('#alertModel form input[name="_method"]').length === 0) {
                    $('#alertModel form').append('<input type="hidden" name="_method" value="DELETE">');
                }
                $('#alertModel form').submit();
            });
    });
    </script>
@endpush
