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
					<th class="tbl_col2">User Name</th>
					<th class="tbl_col3">Subscription Plan</th>
					<th class="tbl_col3">Amount</th>
					<th class="tbl_col3">Start Date</th>
					<th class="tbl_col3">End Date</th>
					<th class="tbl_col3">Status</th>
					<th class="tbl_col5">Date</th>
				</tr>
			</thead>
			<tbody>
                @if($usersubscription->count())
                    @foreach($usersubscription as $subscription)
                        <tr class="action_area">

                            <td>
                                <input type="checkbox"
                                    class="form-check-input"
                                    name="check_single"
                                    value="{{ $subscription->id }}">
                            </td>

                            <td>
                                <span>
                                    {{ $subscription->user->name ?? 'N/A' }}
                                </span>

                                <div class="btn_action_area">
                                    <a href="#"
                                    class="text-danger subscription_trash"
                                    data-id="{{ $subscription->id }}">
                                        Deactivate
                                    </a>
                                </div>
                            </td>
                            <td>
                                @php
                                    if ($subscription->plan?->type === 'starter') {
                                        $badge_color = 'text-bg-success';
                                    } elseif ($subscription->plan?->type === 'pro') {
                                        $badge_color = 'text-bg-warning';
                                    } else {
                                        $badge_color = 'text-bg-primary';
                                    }
                                @endphp

                                <span class="badge text-capitalize p-2 {{ $badge_color }}">
                                    {{ $subscription->plan->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                Rs. {{ number_format($subscription->amount, 2) }}
                            </td>

                            <td>
                                {{ $subscription->start_date ? \Carbon\Carbon::parse($subscription->start_date)->format('Y-m-d') : '-' }}
                            </td>

                            <td>
                                {{ $subscription->end_date ? \Carbon\Carbon::parse($subscription->end_date)->format('Y-m-d') : '-' }}
                            </td>
                            <td><span class="badge bg-{{ $subscription->status == 1 ? 'success' : 'danger' }}">{{ $subscription->status == 1 ? 'Active' : 'Inactive' }}</span></td>

                            <td>
                                {{-- <div class="publish_badge">
                                    {{ $subscription->status ? 'Active' : 'Inactive' }}
                                </div> --}}

                                <div class="date_time">
                                    {{ $subscription->updated_at->format('Y/m/d \a\t g:i a') }}
                                </div>
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center">
                            No subscriptions found.
                        </td>
                    </tr>
                @endif
                </tbody>
			<tfoot>
				<tr class="action_area">
					<th class="tbl_col1"><input type="checkbox" class="form-check-input" id="check_all_footer" name="check_all"/></th>
					<th class="tbl_col2">User Name</th>
					<th class="tbl_col3">Subscription Plan</th>
					<th class="tbl_col3">Amount</th>
					<th class="tbl_col3">Start Date</th>
					<th class="tbl_col3">End Date</th>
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

    $('#export_excel').on('click', function (e) {
        e.preventDefault();
        $('#loading_response').removeClass('d-none');
        var search = $('#pages_list').DataTable().search();

        if (!search) {
            search = 'all';
        }

        window.location.href =
            "{{ route('admin.reportsubscriptions', ['search' => '__SEARCH__']) }}"
            .replace('__SEARCH__', encodeURIComponent(search));
        $('#loading_response').addClass('d-none');    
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

    //subscription_trash
    $('.subscription_trash').on('click', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');

        let ajax_url = "{{ route('admin.deactivateusersubscription', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        AlertModelDetails(
            'Confirm Deactivation',
            'Are you sure you want to deactivate this subscription?',
            'Cancel',
            'Deactivate',
            page_id,
            ajax_url,
            'POST'
        );

        $('#alertModelBtnOk')
            .off('click')
            .on('click', function (e) {
                e.preventDefault();

                let form = $('#frmAlertModel');

                $.ajax({
                    url: form.attr('action'),
                    type: form.attr('method'),
                    data: form.serialize(),

                    beforeSend: function () {
                        $('#alertModelBtnOk').prop('disabled', true);
                    },

                    success: function (response) {

                        $('#alertModel').modal('hide');

                        $('#alertModelBtnOk').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message
                        }).then(() => {
                            location.reload();
                        });
                    },

                    error: function (xhr) {

                        $('#alertModelBtnOk').prop('disabled', false);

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
            });
    });

    $('.page_trash').on('click', function () {
        let page_id = $(this).data('id'); // Use .data() instead of .attr()
        console.log("Selected Page ID: ", page_id);

        var ajax_url = "{{ route('admin.deletesubscription', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        // Call the AlertModelDetails function
        AlertModelDetails(
            'Confirm Deletion',
            'Are you sure you want to delete this Subscription?',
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
