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
	  <div class="col-auto">
		<select class="form-select" name="bulk_action" id="bulk_action">
			<option value="">Bulk Action</option>
			<option value="1">Move to Trash</option>
		</select>
	  </div>
	  <div class="col-auto">
		<button type="button" id="bulk_submit" name="bulk_submit" class="btn btn-light border">Apply</button>
	  </div>
	</div>
  <div class="row">
    <div class="col-12 col-md-12">
		<table id="pages_list" class="table table-striped table-bordered" style="width:100%">
			<thead>
				<tr class="action_area">
					<th class="tbl_col1"><input type="checkbox" class="form-check-input" id="check_all" name="check_all"/></th>
					<th class="tbl_col2">Name</th>
					<th class="tbl_col3">Subject</th>
					<th class="tbl_col4"><i class="fa fa-comment"></i></th>
					<th class="tbl_col5">Date</th>
				</tr>
			</thead>
			<tbody>
                @if($contacts)
                    @foreach ($contacts as $contact)
                        <tr class="action_area">
                            <td><input type="checkbox" class="form-check-input" name="check_single"/></td>
                            <td>
                                <span>{{ $contact->name }}</span>
                                <div class="btn_action_area">
                                    {{-- <a href="{{ route('admin.editcontact',$contact->id) }}" target="_self">Edit</a> --}}
                                    {{-- <a href="#" class="text-danger page_trash" data-id="{{ $contact->id }}">Trash</a> --}}
                                    <a href="{{ route('admin.viewcontact',$contact->id) }}" target="_self">View</a>
                                    <a href="#" class="text-danger page_email" data-id="{{ $contact->id }}">Send Email</a>
                                </div>
                            </td>
                            <td>{{ $contact->subject ? $contact->subject : 'No Subject' }}</td>
                            <td>{{ $contact->message ? $contact->message : 'No Message' }}</td>
                            <td>
                                <div class="publish_badge">Published</div>
                                <div class="date_time">{{ \Carbon\Carbon::parse($contact->updated_at)->format('Y/m/d \a\t g:i a') }}</div>
                            </td>
                        </tr>
                    @endforeach
                @endif
			</tbody>
			<tfoot>
				<tr class="action_area">
					<th class="tbl_col1"><input type="checkbox" class="form-check-input" id="check_all_footer" name="check_all"/></th>
					<th class="tbl_col2">Title</th>
					<th class="tbl_col3">Author</th>
					<th class="tbl_col4"><i class="fa fa-comment"></i></th>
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
	$(document).ready(function() {
    // Select all checkboxes when clicking on "Select All" checkbox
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

    // Apply bulk action button functionality (optional)
    $('#bulk_submit').on('click', function() {
      const selectedAction = $('#bulk_action').val();
      const selectedItems = $('input[name="check_single"]:checked');

      if (selectedItems.length > 0 && selectedAction !== '') {
        // Handle bulk action (Move to Trash or other actions)
        alert(`Applying "${selectedAction}" to ${selectedItems.length} items.`);
      } else {
        alert('Please select items and choose an action.');
      }
    });

    $('.page_email').on('click', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');

        let ajax_url = "{{ route('admin.sendemail', ':id') }}";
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
                form.submit();
            }
        });
    });

    $('.page_trash').on('click', function () {
        let page_id = $(this).data('id'); // Use .data() instead of .attr()
        console.log("Selected Page ID: ", page_id);

        var ajax_url = "{{ route('admin.deletecontact', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        // Call the AlertModelDetails function
        AlertModelDetails(
            'Confirm Deletion',
            'Are you sure you want to delete this Contact?',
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

        //$('#alertModelBtnOk').on('submit', function(e) {
            //e.preventDefault();
            //$.redirect(""+ajax_url+"", {page_id: page_id}, "DELETE", "_self");

            // var csrf_token = $('meta[name="csrf-token"]').attr('content');
            // $.ajax({
            //     url: ajax_url,
            //     method: 'DELETE',
            //     data: {
            //         _token: csrf_token // Include CSRF token in the data
            //     },
            //     success: function(response) {
            //         myModal.hide(); // Hide the modal
            //         Swal.fire({
            //             position: 'top-end',
            //             icon: 'success',
            //             title: 'Page is deleted!',
            //             showConfirmButton: false,
            //             timer: 3500
            //         });
            //         // Optionally, you can remove the row from the table here.
            //         $('#page_row_' + page_id).remove(); // This is assuming each page has a row with an id `page_row_X`
            //     },
            //     error: function(err) {
            //         myModal.hide(); // Hide the modal
            //         Swal.fire({
            //             position: 'top-end',
            //             icon: 'error',
            //             title: 'Something went wrong!',
            //             showConfirmButton: false,
            //             timer: 3500
            //         });
            //     }
            // });
        //});

  });
</script>
@endpush
