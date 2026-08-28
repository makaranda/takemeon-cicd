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
					<th class="tbl_col3">Subscription</th>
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
                                    <a href="{{ route('admin.editcandidate',$user->id) }}" target="_new">Edit</a>
                                    <a href="#" class="text-success page_education" data-id="{{ $user->id }}">Education</a>
                                    <a href="#" class="text-dark page_expecting" data-id="{{ $user->id }}">Expecting Area</a>
                                    <a href="#" class="text-info page_past_emp" data-id="{{ $user->id }}">Past Employement</a>
                                    <a href="#" class="text-secondary page_professional" data-id="{{ $user->id }}">Professional Details</a>
                                    <a href="#" class="text-warning page_school" data-id="{{ $user->id }}">School Level</a>
                                    <a href="#" class="text-primary page_social" data-id="{{ $user->id }}">Social Media</a>
                                    <a href="#" class="text-muted page_subscription" data-id="{{ $user->id }}">Subscription</a>
                                    <a href="#" class="text-info page_email" data-id="{{ $user->id }}">Send Email</a>
                                    <a href="#" class="text-success page_sms" data-id="{{ $user->id }}">Send SMS</a>
                                    <a href="#" class="text-danger page_trash" data-id="{{ $user->id }}">Trash</a> - 
                                    <a href="#" class="text-{{ $user->status == 1 ? 'danger' : 'success' }} page_status" data-id="{{ $user->id }}">{{ $user->status == 1 ? 'Inactive' : 'Active' }}</a>
                                    {{-- <a href="{{ route('frontend.page',$musicTrack->id) }}" target="_new">View</a> --}}
                                </div>
                            </td>
                            <td>{{ $user->detail->mobile ?? '' }}</td>
                            <td>{{ !empty($user->detail->dob) ? \Carbon\Carbon::parse($user->detail->dob)->format('Y-m-d') : '' }}</td>
                            <td>{{ $user->detail?->district?->name ?? '' }}</td>
                            <td>{{ $user->detail?->cities?->name ?? '' }}</td>
                            <td><span class="badge bg-{{ $user->active == 1 ? 'success' : 'danger' }}">{{ $user->active == 1 ? 'Active' : 'Inactive' }}</span></td>
                            <td><span class="badge bg-{{ $user->status == 1 ? 'success' : 'danger' }}">{{ $user->status == 1 ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="publish_badge">Published</div>
                                <div class="date_time">{{ \Carbon\Carbon::parse($user->updated_at)->format('Y/m/d \a\t g:i a') }}</div>
                            </td>
                        </tr>
                        {{-- <tr>    
                            <td colspan="4"> --}}
                                
                            {{-- </td>
                        </tr> --}}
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
					<th class="tbl_col3">Subscription</th>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <style>
        .subscription-card{
            border:1px solid #ddd;
            transition:0.3s;
            cursor:pointer;
        }

        .subscription-card:hover{
            box-shadow:0 0 15px rgba(0,0,0,.15);
            transform:translateY(-3px);
        }

        .subscription-card.active{
            border:2px solid #0d6efd;
        }

        .subscription-card h3{
            font-size:28px;
            font-weight:700;
        }

        .subscription-card .badge{
            font-size:12px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
    <script>
    $('#export_excel').on('click', function (e) {
        e.preventDefault();
        $('#loading_response').removeClass('d-none');
        var search = $('#pages_list').DataTable().search();

        if (!search) {
            search = 'all';
        }

        window.location.href =
            "{{ route('admin.reportcandidate', ['search' => '__SEARCH__']) }}"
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

    function fetchPastEmployemnts(user_id = '', url = '') {
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let html = '';
                html += `
                    <div class="mb-3 text-end">
                        <a href="#"
                        class="btn btn-sm btn-primary add_user_past_emp"
                        data-id="${user_id}">
                            <i class="fa fa-plus"></i> Add Past Employment
                        </a>
                    </div>
                `;

                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(element) {

                        let role = element.designation
                            ? element.designation.name
                            : '';

                        html += `
                            <div class="card mb-3 shadow-sm">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 class="mb-1 fw-bold">
                                                ${element.company_name ?? ''}
                                            </h5>
                                            <div class="mb-1">
                                                ${role}
                                            </div>
                                            <small class="text-muted">
                                                ${element.start_date ?? ''} to ${element.end_date ?? 'Present'}
                                            </small>
                                        </div>

                                        <div class="col-md-4 text-end">
                                            <button type="button"
                                                class="btn btn-secondary btn-sm edit_past_employment"
                                                data-id="${element.id}"
                                                data-userid="${user_id}">
                                                <i class="fa fa-pencil"></i> Edit
                                            </button>
                                            <button type="button"
                                                class="btn btn-danger btn-sm delete_past_employment"
                                                data-id="${element.id}"
                                                data-userid="${user_id}">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                } else {

                    html += `
                        <div class="alert alert-warning">
                            No past employment records found.
                        </div>
                    `;
                }
                ViewModelDetails(
                    'Past Employments',
                    html,
                    'Close',
                    '',
                    user_id,
                    url,
                    'POST'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

     $('.page_sms').on('click', function (e) {
            e.preventDefault();

            let page_id = $(this).data('id');

            let ajax_url = "{{ route('admin.candidatesendsms', ':id') }}";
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

        // $('#alertModelBtnOk').off('click').on('click', function (e) {
        //     e.preventDefault();

        //     if (CKEDITOR.instances.sms_message) {
        //         let plainText = $('<div>').html(CKEDITOR.instances.sms_message.getData()).text();
        //         $('#sms_message').val(plainText);
        //     }

        //     let form = $('#frmAlertModel');

        //     if (form.parsley().validate()) {
        //         form.submit();
        //     }
        // });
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

        let ajax_url = "{{ route('admin.candidatesendemail', ':id') }}";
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

    $(document).on('click','.add_user_past_emp',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        //console.log('User Edu Add: ',user_id);
        let addUrl = "{{ route('admin.pastemployment.form', ':id') }}";
        addUrl = addUrl.replace(':id', user_id);
        //console.log('User Edu URL: ',addUrl);
        $.ajax({
            url: addUrl,
            type: 'POST',
            data:{
                _token:$('meta[name="csrf-token"]').attr('content')
            },
            success:function(response){
                $('#viewModel').modal('hide');

                AlertModelDetails(
                    'Add Past Employment',
                    response.html,
                    'Cancel',
                    'Save',
                    0,
                    "{{ route('admin.pastemployment.save', ':id') }}"
                        .replace(':id', user_id),
                    'POST'
                );

                setTimeout(function(){
                    $('.select2').select2({
                        width:'100%',
                        dropdownParent: $('#alertModel')
                    });
                }, 300);
            }
        });
    });

    $(document).on('click','.edit_past_employment',function(e){
        e.preventDefault();
        let employment_id = $(this).data('id');
        let user_id = $(this).data('userid');
        console.log(employment_id,user_id);
        $.ajax({
            url: "{{ route('admin.pastemployment.form', ':id') }}"
                    .replace(':id', user_id),
            type:'POST',
            data:{
                _token:$('meta[name="csrf-token"]').attr('content'),
                employment_id:employment_id
            },
            success:function(response){
                $('#viewModel').modal('hide');
                AlertModelDetails(
                    'Edit Past Employement',
                    response.html,
                    'Cancel',
                    'Update',
                    employment_id,
                    "{{ route('admin.pastemployment.update', ':id') }}"
                        .replace(':id', employment_id),
                    'POST'
                );
            }
        });

    });

    function fetchProfessional(user_id = '', url = '') {
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },

            success: function(response) {

                let saveUrl = "{{ route('admin.professional.save', ':id') }}";
                saveUrl = saveUrl.replace(':id', user_id);

                let html = response.html ?? `
                    <div class="alert alert-warning">
                        No Professional Details records found.
                    </div>
                `;

                ViewModelDetails(
                    'Professional Details',
                    html,
                    'Close',
                    'Update',
                    user_id,
                    saveUrl,
                    'POST'
                );

                setTimeout(function () {

                    if ($('#skills_summary').length) {

                        let tagify = new Tagify(
                            document.querySelector('#skills_summary')
                        );

                        if (response.tagify) {
                            tagify.addTags(response.tagify);
                        }
                    }

                }, 300);

            },

            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function fetchSchools(user_id = '', url = ''){
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let saveUrl = "{{ route('admin.schools.save', ':id') }}";
                saveUrl = saveUrl.replace(':id', user_id);
                let html = '';
                if(response.html){
                    html += response.html;
                } else {
                    html += `
                    <div class="alert alert-warning">
                        No Schools records found.
                    </div>
                    `;
                }
                ViewModelDetails(
                    'School Level',
                    html,
                    'Close',
                    'Update',
                    user_id,
                    saveUrl,
                    'POST'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function fetchSubscription(user_id = '', url = ''){
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let saveUrl = "{{ route('admin.subscriptionplan.save', ':id') }}";
                saveUrl = saveUrl.replace(':id', user_id);
                let html = '';
                if(response.html){
                    html += response.html;
                } else {
                    html += `
                    <div class="alert alert-warning">
                        No Subscription records found.
                    </div>
                    `;
                }
                ViewModelDetails(
                    'Subscription',
                    html,
                    'Close',
                    'Update',
                    user_id,
                    saveUrl,
                    'POST',
                    'subscription'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function fetchExpecting(user_id = '', url = ''){
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let saveUrl = "{{ route('admin.expecting.save', ':id') }}";
                saveUrl = saveUrl.replace(':id', user_id);
                let html = '';
                if(response.html){
                    html += response.html;
                } else {
                    html += `
                    <div class="alert alert-warning">
                        No Expecting Area records found.
                    </div>
                    `;
                }
                ViewModelDetails(
                    'Expecting Area',
                    html,
                    'Close',
                    'Update',
                    user_id,
                    saveUrl,
                    'POST'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function fetchSocialLinks(user_id = '', url = ''){
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let saveUrl = "{{ route('admin.sociallinks.save', ':id') }}";
                saveUrl = saveUrl.replace(':id', user_id);
                let html = '';
                if(response.html){
                    html += response.html;
                } else {
                    html += `
                    <div class="alert alert-warning">
                        No Social Links records found.
                    </div>
                    `;
                }
                ViewModelDetails(
                    'Social Links',
                    html,
                    'Close',
                    'Update',
                    user_id,
                    saveUrl,
                    'POST'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function fetchEducations(user_id = '', url = '') {
        $.ajax({
            url: url,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                user_id: user_id
            },
            success: function(response) {
                let html = '';
                html += `
                    <div class="mb-3 text-end">
                        <a href="#"
                        class="btn btn-sm btn-primary add_user_education"
                        data-id="${user_id}">
                        <i class="fa fa-plus"></i> Add User Education
                        </a>
                    </div>
                    `;
                if(response.data.length > 0){
                   
                    response.data.forEach(function(element){
                        html += `
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold mb-1">
                                            ${element.highest_education_level ?? ''}
                                        </h6>
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                ${element.educational_specialization ?? ''}
                                            </div>
                                            <div class="col-12 col-md-6">
                                                ${element.institute_university ?? ''}
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            ${element.start_date ?? ''} to ${element.end_date ?? ''}
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-end">

                                        <button
                                            class="btn btn-secondary btn-sm edit_education"
                                            data-id="${element.id}"
                                            data-userid="${user_id}">
                                            Edit
                                        </button>

                                        <button
                                            class="btn btn-danger btn-sm delete_education"
                                            data-id="${element.id}"
                                            data-userid="${user_id}">
                                            Delete
                                        </button>

                                    </div>

                                </div>
                            </div>
                        </div>
                        `;
                    });
                } else {
                    html += `
                    <div class="alert alert-warning">
                        No education records found.
                    </div>
                    `;
                }
                ViewModelDetails(
                    'View Educations',
                    html,
                    'Close',
                    '',
                    user_id,
                    url,
                    'POST'
                );
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    $(document).on('click','.add_user_education',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        //console.log('User Edu Add: ',user_id);
        let addUrl = "{{ route('admin.education.form', ':id') }}";
        addUrl = addUrl.replace(':id', user_id);
        //console.log('User Edu URL: ',addUrl);
        $.ajax({
            url: addUrl,
            type: 'POST',
            data:{
                _token:$('meta[name="csrf-token"]').attr('content')
            },
            success:function(response){
                //console.log('User Edu Response: ',response);
                $('#viewModel').modal('hide');
                AlertModelDetails(
                    'Add Education',
                    response.html,
                    'Cancel',
                    'Save',
                    0,
                    "{{ route('admin.education.save', ':id') }}"
                        .replace(':id', user_id),
                    'POST'
                );
            }
        });
    });


    $(document).on('click','.edit_education',function(e){
        e.preventDefault();
        let education_id = $(this).data('id');
        let user_id = $(this).data('userid');
        console.log(education_id,user_id);
        $.ajax({
            url: "{{ route('admin.education.form', ':id') }}"
                    .replace(':id', user_id),
            type:'POST',
            data:{
                _token:$('meta[name="csrf-token"]').attr('content'),
                education_id:education_id
            },
            success:function(response){
                $('#viewModel').modal('hide');
                AlertModelDetails(
                    'Edit Education',
                    response.html,
                    'Cancel',
                    'Update',
                    education_id,
                    "{{ route('admin.education.update', ':id') }}"
                        .replace(':id', education_id),
                    'POST'
                );
            }
        });

    });

    $(document).on('click','.delete_education',function(e){
        e.preventDefault();
        let education_id = $(this).data('id');
        Swal.fire({
            title:'Delete?',
            text:'This education record will be deleted.',
            icon:'warning',
            showCancelButton:true
        }).then((result)=>{
            if(result.isConfirmed){
                $.ajax({
                    url:"{{ route('admin.education.delete', ':id') }}"
                            .replace(':id', education_id),
                    type:'DELETE',
                    data:{
                        _token:$('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(response){

                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        );

                        $('.page_education[data-id="'+
                            $('.delete_education').data('userid')
                        +'"]').trigger('click');
                    }
                });
            }
        });

    });

    $(document).on('change','input[name="subscription_selection"]',function(){
        let selected = $(this).val().split('|');
        $('#subscription_plan_id').val(selected[0]);
        $('#plan_duration').val(selected[1]);

    });

    $('#frmViewModel').parsley();
    $(document).on('submit','#frmViewModel', function(e){
        e.preventDefault();
        let form = $(this);
        let viewPageType = $('#viewPageType').val();
        let formData = '';
        if(viewPageType === 'subscription'){
            let selected = $('input[name="subscription_selection"]:checked').val();

            if(!selected){
                Swal.fire('Error','Please select a plan','error');
                return;
            }

            let parts = selected.split('|');

            formData = {
                subscription_plan_id : parts[0],
                plan_duration : parts[1],
                user_id : $('input[name="user_id"]').val(),
                _token : $('meta[name="csrf-token"]').attr('content')
            };
        }else{
            formData = form.serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
        }
        form.parsley();
        //console.log(form);
        form.parsley().validate();

        if (!form.parsley().isValid()) {
            return false;
        }

        $.ajax({
            url:form.attr('action'),
            type:'POST',
            data: formData,
            success:function(response){
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.title,
                        text: response.message
                    });

                    $('#viewModel').modal('hide');

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.title,
                        text: response.message
                    });
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Something went wrong'
                });
            }
        });
    });

    $('#frmAlertModel').parsley();
    $(document).on('submit','#frmAlertModel', function(e){
        e.preventDefault();
        //console.log('submitted the add education');
        let form = $(this);
        let formData = form.serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
        form.parsley();
        //console.log(form);
        form.parsley().validate();

        if (!form.parsley().isValid()) {
            return false;
        }
        $.ajax({
            url:form.attr('action'),
            type:'POST',
            data: formData,
            success:function(response){
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: response.title,
                        text: response.message
                    });

                    $('#alertModel').modal('hide');

                    let user_id = $('#frm_user_id').val();
                    if(response.form === 'education'){
                        let fetchUrl = "{{ route('admin.fetcheducations', ':id') }}";
                        fetchUrl = fetchUrl.replace(':id', user_id);
                        fetchEducations(user_id, fetchUrl);
                    }else if(response.form === 'pastemp'){
                        let fetchUrl = "{{ route('admin.fetchpastemployements', ':id') }}";
                        fetchUrl = fetchUrl.replace(':id', user_id);
                        fetchPastEmployemnts(user_id, fetchUrl);
                    }


                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.title,
                        text: response.message
                    });
                }
            }
        });
    });

    $(document).on('click', '.page_education', function(e) {
        e.preventDefault();
        let user_id = $(this).data('id');
        let fetchUrl = "{{ route('admin.fetcheducations', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchEducations(user_id, fetchUrl);
    });


    $('.page_expecting').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        console.log('Expecting User ID: ',user_id);
        let fetchUrl = "{{ route('admin.getexpecting', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchExpecting(user_id, fetchUrl);
    });

    $('.page_past_emp').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        console.log('Past Emp User ID: ',user_id);
        let fetchUrl = "{{ route('admin.fetchpastemployements', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchPastEmployemnts(user_id, fetchUrl);
        
    });

    $('.page_professional').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        console.log('Professional User ID: ',user_id);
        let fetchUrl = "{{ route('admin.getprofessional', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchProfessional(user_id, fetchUrl);
    });


    $('.page_school').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');  

        console.log('School User ID: ',user_id);
        let fetchUrl = "{{ route('admin.getschools', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchSchools(user_id, fetchUrl);
    });

    $('.page_social').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        console.log('Social User ID: ',user_id);
        let fetchUrl = "{{ route('admin.getsociallinks', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchSocialLinks(user_id, fetchUrl);
    });

    $('.page_subscription').on('click',function(e){
        e.preventDefault();
        let user_id = $(this).data('id');
        console.log('Subscription User ID: ',user_id);
        let fetchUrl = "{{ route('admin.getsubscriptions', ':id') }}";
        fetchUrl = fetchUrl.replace(':id', user_id);
        fetchSubscription(user_id, fetchUrl);
    });

    $(document).on('click', '.delete_past_employment', function(e){
        e.preventDefault();
        let employment_id = $(this).data('id');
        let user_id = $(this).data('userid');
        let deleteUrl = "{{ route('admin.pastemployment.delete', ':id') }}";
        deleteUrl = deleteUrl.replace(':id', employment_id);

        console.log('Delete Employment ID: ', employment_id);
        console.log('Delete Employment User ID: ', user_id);

        Swal.fire({
            title:'Delete?',
            text:'This past employment record will be deleted.',
            icon:'warning',
            showCancelButton:true
        }).then((result)=>{
            if(result.isConfirmed){
                $.ajax({
                    url: deleteUrl,
                    type:'DELETE',
                    data:{
                        _token:$('meta[name="csrf-token"]').attr('content')
                    },
                    success:function(response){
                        let userURL = "{{ route('admin.fetchpastemployements', ':id') }}";
                        userURL = userURL.replace(':id', user_id);
                        fetchPastEmployemnts(user_id, userURL);
                        Swal.fire(
                            'Deleted!',
                            response.message,
                            'success'
                        );

                        $('.page_past_emp[data-id="'+
                            user_id
                        +'"]').trigger('click');
                    }
                });
            }
        });

    });

   $(document).on('click', '.page_status', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');

        let ajax_url = "{{ route('admin.candidatechangestatus', ':id') }}";
        ajax_url = ajax_url.replace(':id', page_id);

        AlertModelDetails(
            'Confirm Status Change',
            'Are you sure you want to change the status of this Candidate?',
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

    $(document).on('click', '.page_trash', function (e) {
        e.preventDefault();

        let page_id = $(this).data('id');
        console.log("Selected Page ID:", page_id);

        let ajax_url = "{{ route('admin.deletecandidate', ':id') }}"
            .replace(':id', page_id);

        AlertModelDetails(
            'Confirm Deletion',
            'Are you sure you want to delete this Candidate?',
            'Cancel',
            'Delete',
            page_id,
            ajax_url,
            'DELETE' // directly use DELETE
        );

        $('#alertModelBtnOk')
            .off('click')
            .on('click', function () {

                $.ajax({
                    url: ajax_url,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response){

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message
                        }).then(() => {
                            if(response.redirect){
                                window.location.href = response.redirect;
                            } else {
                                location.reload();
                            }
                        });

                        $('#alertModel').modal('hide');
                    },
                    error: function(xhr){
                        Swal.fire(
                            'Error',
                            xhr.responseJSON?.message || 'Something went wrong',
                            'error'
                        );
                    }
                });

            });
    });
    // $('.page_trash').on('click', function () {
    //     let page_id = $(this).data('id'); // Use .data() instead of .attr()
    //     console.log("Selected Page ID: ", page_id);

    //     var ajax_url = "{{ route('admin.deletecandidate', ':id') }}";
    //     ajax_url = ajax_url.replace(':id', page_id);

    //     // Call the AlertModelDetails function
    //     AlertModelDetails(
    //         'Confirm Deletion',
    //         'Are you sure you want to delete this Candidate?',
    //         'Cancel',
    //         'Delete',
    //         page_id,
    //         ajax_url,
    //         'DELETE'
    //     );

    //     // Ensure the delete confirmation button works correctly
    //     $('#alertModelBtnOk')
    //     .off('click') // Remove previous bindings to prevent duplicate event triggers
    //     .on('click', function () {
    //         if ($('#alertModel form input[name="_method"]').length === 0) {
    //             $('#alertModel form').append('<input type="hidden" name="_method" value="DELETE">');
    //         }
    //         $('#alertModel form').submit();
    //     });

        
        // $('#viewModelBtnOk')
        // .off('click') // Remove previous bindings to prevent duplicate event triggers
        // .on('click', function () {
        //     if ($('#viewModel form input[name="_method"]').length === 0) {
        //         $('#viewModel form').append('<input type="hidden" name="_method" value="DELETE">');
        //     }
        //     $('#viewModel form').submit();
        // });
    //});
    </script>
@endpush
