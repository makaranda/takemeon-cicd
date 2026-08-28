@extends('layouts.app')

@section('content')

<div class="container mt-5">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('admin.updatetestimonial',$testimonial->id) }}"
      method="POST"
      enctype="multipart/form-data"
      id="formSubmit">

    @csrf

    <div class="row">

        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    Edit Testimonial
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-12">
                            <label class="fw-bold">Name</label>
                            <input type="text"
                                   class="form-control mt-1"
                                   name="name"
                                   id="name"
                                   value="{{ old('name',$testimonial->name) }}">
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mt-3">
                            <label class="fw-bold">Designation</label>
                            <input type="text"
                                   class="form-control mt-1"
                                   name="designation"
                                   id="designation"
                                   value="{{ old('designation',$testimonial->designation) }}">
                            @error('designation')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mt-3">
                            <label class="fw-bold">Description</label>
                            <textarea rows="5"
                                      class="form-control mt-1"
                                      name="description"
                                      id="description">{{ old('description',$testimonial->description) }}</textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    Testimonial Image
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-12">

                            <img
                                src="{{ $testimonial->image ? asset('public/assets/frontend/testimonials/'.$testimonial->image) : '' }}"
                                class="img-fluid {{ $testimonial->image ? '' : 'd-none' }}"
                                id="image_show"
                                style="max-height:250px;">

                            <p class="btn mb-0 {{ $testimonial->image ? '' : 'd-none' }}"
                               id="img_description">
                                Click the image to edit or update
                            </p>

                            <button type="button"
                                    class="btn btn-link text-danger {{ $testimonial->image ? '' : 'd-none' }}"
                                    id="remove_image">
                                Remove featured image
                            </button>

                        </div>

                        <div class="col-md-12">

                            <input type="file"
                                   name="file_input"
                                   id="file_input"
                                   class="d-none"
                                   accept="image/*">

                            <button type="button"
                                    class="btn btn-link {{ $testimonial->image ? 'd-none' : '' }}"
                                    id="image">
                                Set featured image
                            </button>

                            @error('file_input')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>
            </div>

        </div>

        <div class="col-md-4">

            <div class="card">

                <div class="card-header">
                    Publish
                </div>

                <div class="card-body">

                    <div class="form-check form-switch">
                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               name="status"
                               id="status"
                               value="1"
                               {{ old('status',$testimonial->status) == 1 ? 'checked' : '' }}>

                        <label class="form-check-label" for="status">
                            Publish Testimonial
                        </label>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        Update Testimonial
                    </button>
                </div>

            </div>

            <div class="card mt-3">

                <div class="card-header">
                    Page Attributes
                </div>

                <div class="card-body">

                    <label class="fw-bold">Order</label>

                    <input type="number"
                           class="form-control mt-2"
                           min="0"
                           max="100"
                           name="order"
                           id="order"
                           value="{{ old('order',$testimonial->order) }}">

                    @error('order')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                </div>

            </div>

        </div>

    </div>

</form>


</div>

@endsection

@push('scripts')

<script>

$(document).ready(function () {

    $("#image").click(function () {
        $("#file_input").click();
    });

    $("#image_show").click(function () {
        $("#file_input").click();
    });

    $("#file_input").change(function (event) {

        let file = event.target.files[0];

        if (file) {

            let reader = new FileReader();

            reader.onload = function (e) {

                $("#image_show")
                    .attr("src", e.target.result)
                    .removeClass("d-none");

                $("#img_description").removeClass("d-none");
                $("#remove_image").removeClass("d-none");
                $("#image").addClass("d-none");
            };

            reader.readAsDataURL(file);
        }
    });

    $("#remove_image").click(function () {

        $("#image_show")
            .attr("src", "")
            .addClass("d-none");

        $("#img_description").addClass("d-none");
        $("#remove_image").addClass("d-none");
        $("#image").removeClass("d-none");

        $("#file_input").val("");
    });

});

</script>

@endpush
