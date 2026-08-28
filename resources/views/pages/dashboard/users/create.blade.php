@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row">
        <div class="col-12 col-md-12">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <form action="{{ route('admin.saveuser') }}" id="formSubmit" method="POST" enctype="multipart/form-data">
        @csrf <!-- CSRF token for security -->
        <div class="row">
          <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        User Details
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Name *</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email Address *</label>
                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>DOB *</label>
                                <input type="date"
                                    name="dob"
                                    class="form-control"
                                    value="{{ old('dob') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>NIC *</label>
                                <input type="text"
                                    name="nic"
                                    class="form-control"
                                    value="{{ old('nic') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>Sex *</label> 
                                 <select name="sex" class="form-control">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>
                                        Male
                                    </option>
                                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>
                                        Female
                                    </option>
                                    <option value="Other" {{ old('sex') == 'Other' ? 'selected' : '' }}>
                                        Other
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Address *</label>
                                <input type="text"
                                    name="address"
                                    class="form-control"
                                    value="{{ old('address') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone Number *</label>
                                <input type="text"
                                    name="mobile"
                                    class="form-control"
                                    value="{{ old('mobile') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone Number (Home)</label>
                                <input type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>District *</label>
                                <select name="district" id="district" class="select form-control">
                                    <option value="">Select District</option>
                                    @if($districts)
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}"
                                            {{ (isset($user->detail) && $user->detail->state == $district->id) ? 'selected' : '' }}>
                                            {{ $district->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                {{-- <input type="text"
                                    name="state"
                                    class="form-control"
                                    value="{{ old('state',optional($user->detail)->state) }}"> --}}
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>City *</label>
                                <select name="district_cities" id="district_cities" class="select select2 form-control">
                                    <option value="">Select City</option>
                                </select>
                                {{-- <input type="text"
                                    name="city"
                                    class="form-control"
                                    value="{{ old('city',optional($user->detail)->city) }}"> --}}
                            </div>
                            
                            

                            <div class="col-md-6 mb-3">
                                <label for="password">
                                    Password 
                                    <small class="text-muted">(leave empty to auto-generate)</small>
                                </label>
                                <input type="text"
                                    name="password"
                                    class="form-control"
                                    id="password"
                                    autocomplete="new-password"
                                    >
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password">Confirm Password </label>
                                <input type="text"
                                    name="confirm_password"
                                    class="form-control"
                                    id="confirm_password"
                                    autocomplete="new-password"
                                    >
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        <div class="col-md-4">

            {{-- Save --}}
            <div class="card">
                <div class="card-header">
                    Publish
                </div>

                <div class="card-body">
                    <div class="row justify-content-center">
                       <div class="col-12 col-md-12 mt-3">
                          <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="switch_publish" id="switch_publish" checked/>
                            <label class="form-check-label" for="switch_publish">Default switch to Publish Page</label>
                          </div>
                       </div>
                    </div>
                </div>
                <div class="card-footer">  
                    <button type="submit"
                            class="btn btn-primary w-100">
                        Publish
                    </button>
                </div>
            </div>
		
		    <div class="card mt-3">
                <div class="card-header">User Role</div>
                <div class="card-body">
                  <div class="row justify-content-center">
                     <div class="col-12 col-md-12 mt-3">
                        <label class="fw-bold">Role</label>
                        <select class="form-select mt-3" placeholder="Select Parent" name="role" id="role">
                           @if($user_role)
                                @foreach ($user_role as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                @endforeach
                           @endif
                        </select>
                        @error('role')
                          <div class="text-danger">{{ $message }}</div>
                        @enderror
                     </div>
                  </div>
                </div>
             </div>

            {{-- Profile Image --}}
            <div class="card mt-3">
                <div class="card-header">
                    Profile Image
                </div>
                <div class="card-body">
                    <input type="file"
                        name="profile_img"
                        id="profile_img"
                        class="form-control" accept="image/png, image/jpeg, image/jpg">
                     <div id="blob_profile" class="mt-3"></div>  
                </div>
            </div>

            {{-- CV --}}
            {{-- <div class="card mt-3">
                <div class="card-header">
                    CV
                </div>
                <div class="card-body">
                    <input type="file"
                        name="cv_file"
                        class="form-control" accept=".pdf,.doc,.docx">
                </div>
            </div> --}}

            {{-- NIC FRONT --}}
            {{-- <div class="card mt-3">
                <div class="card-header">
                    NIC Front
                </div>
                <div class="card-body">
                    <input type="file"
                        name="nic_front"
                        class="form-control" accept="image/png, image/jpeg, image/jpg">
                </div>
            </div> --}}

            {{-- NIC BACK --}}
            {{-- <div class="card mt-3">
                <div class="card-header">
                    NIC Back
                </div>
                <div class="card-body">
                    <input type="file"
                        name="nic_back"
                        class="form-control" accept="image/png, image/jpeg, image/jpg">
                </div>
            </div> --}}

        </div>
        </div>
    </form>
  </div>

@endsection

@push('css')
    <style>

    </style>
@endpush

@push('scripts')
<script>

    $(document).ready(function () {

        $('#profile_img').on('change', function (e) {

            let file = e.target.files[0];

            if (!file) {
                $('#blob_profile').html('');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/jpg',
                'image/png'
            ];

            // Validate image type
            if (!allowedTypes.includes(file.type)) {

                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File',
                    text: 'Please select a JPG, JPEG or PNG image.',
                    confirmButtonText: 'OK'
                });

                $(this).val('');
                $('#blob_profile').html('');
                return;
            }

            // Validate file size (2MB)
            let maxSize = 2 * 1024 * 1024;

            if (file.size > maxSize) {

                Swal.fire({
                    icon: 'warning',
                    title: 'File Too Large',
                    text: 'Image size must be less than 2MB.',
                    confirmButtonText: 'OK'
                });

                $(this).val('');
                $('#blob_profile').html('');
                return;
            }

            let reader = new FileReader();

            reader.onload = function (event) {

                $('#blob_profile').html(`
                    <div class="card" style="width:220px;">
                        <div class="card-body text-center">
                            <img src="${event.target.result}"
                                class="img-fluid img-thumbnail mb-2"
                                style="max-height:200px;">

                            <button type="button"
                                    id="remove_profile_image"
                                    class="btn btn-danger btn-sm">
                                Remove Image
                            </button>
                        </div>
                    </div>
                `);
            };

            reader.readAsDataURL(file);
        });

            // Remove Preview
        $(document).on('click', '#remove_profile_image', function () {

            Swal.fire({
                title: 'Remove Image?',
                text: 'The selected image will be removed.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    $('#profile_img').val('');
                    $('#blob_profile').html('');

                    Swal.fire({
                        icon: 'success',
                        title: 'Removed',
                        text: 'Image removed successfully.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        });

        // Click on "Set Featured Image"
        $("#feature_image").click(function () {
            $("#file_input").click(); // Open file input dialog
        });

        // When user selects an image
        $("#file_input").change(function (event) {
            let file = event.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    $("#image_show").attr("src", e.target.result).removeClass("d-none");
                    $("#img_description, #remove_image").removeClass("d-none");
                    $("#feature_image").addClass("d-none");
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove Image
        $("#remove_image").click(function () {
            $("#image_show").attr("src", "").addClass("d-none");
            $("#img_description, #remove_image").addClass("d-none");
            $("#feature_image").removeClass("d-none");
            $("#file_input").val(""); // Clear file input
        });

        let selected_city = "{{ $user->detail->city ?? '' }}";

        function loadCities(district_id, selected_city = null) {

            if (!district_id) {
                $('#district_cities').html('<option value="">Select City</option>').trigger('change');
                return;
            }

            let url = "{{ route('get.cities', ':district_id') }}";
            url = url.replace(':district_id', district_id);

            $.ajax({
                url: url,
                type: "GET",
                success: function (data) {

                    let options = '<option value="">Select City</option>';

                    $.each(data, function (key, value) {

                        let selected = (value.id == selected_city) ? 'selected' : '';

                        options += `<option value="${value.id}" ${selected}>${value.name}</option>`;
                    });

                    $('#district_cities').html(options).trigger('change');
                }
            });
        }

        // Load on page load
        let district_id = $('#district').val();
        if (district_id) {
            loadCities(district_id, selected_city);
        }

        // On district change
        $('#district').on('change', function () {
            let district_id = $(this).val();
            loadCities(district_id);
        });


    });
    </script>
@endpush
