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
    <form action="{{ route('admin.storesubscription') }}" id="formSubmit" method="POST" enctype="multipart/form-data">
        @csrf <!-- CSRF token for security -->
        <div class="row">
          <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        Subscription Details
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Name *</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Type *</label>
                                <input type="text"
                                    name="type"
                                    class="form-control"
                                    value="{{ old('type') }}">
                            </div>
                            <div class="col-md-6 mb-3"></div>

                            <div class="col-md-4 mb-3">
                                <label>Monthly Price *</label>
                                <input type="number"
                                    name="monthly_price"
                                    class="form-control"
                                    value="{{ old('monthly_price') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>Quarterly Price *</label>
                                <input type="number"
                                    name="quarterly_price"
                                    class="form-control"
                                    value="{{ old('quarterly_price') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label>Yearly Price *</label>
                                <input type="number"
                                    name="yearly_price"
                                    class="form-control"
                                    value="{{ old('yearly_price') }}">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Description *</label>
                                <textarea rows="4"
                                    name="description"
                                    class="form-control"
                                    value="{{ old('description') }}"></textarea>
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
