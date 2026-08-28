@extends('layouts.app')


@section('content')
@php
    $attributes = $homepage->attributes ?? [];

    $section1 = $attributes['section_1'] ?? [];
    $section2 = $attributes['section_2'] ?? [];
    $section3 = $attributes['section_3'] ?? [];
    $section4 = $attributes['section_4'] ?? [];
@endphp
<div class="container mt-5">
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

    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<form action="{{ route('admin.updatehomepage',$homepage->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-8">
    <!-- SECTION 1 -->

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">
                Section 1 - Hero Banner
            </h5>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Title</label>

                <input type="text"
                       class="form-control"
                       name="section_1[title]"
                       value="{{ old('section_1.title',$section1['title'] ?? '') }}">
            </div>

            <div class="mb-3">
                <div class="card mt-3">
                  <div class="card-header">Image</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <img src="{{ !empty($section1['image']) ? asset('public/assets/frontend/home-page/'.$section1['image']) : '' }}"
                                    id="section1_image_show"
                                    class="img-fluid {{ empty($section1['image']) ? 'd-none' : '' }}">

                                <button type="button" id="section1_image_btn" class="btn btn-link">
                                    Set About Image
                                </button>
                            </div>
                            <div class="col-12 col-md-12 mt-0">
                                <input type="file" name="section_1_image" id="section1_file_input" accept="image/*" class="d-none">
                                <button type="button"
                                        id="section1_remove_image"
                                        class="btn btn-link text-danger {{ empty($section1['image']) ? 'd-none' : '' }}">
                                    Remove Image
                                </button>
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
               </div>
            </div>

        </div>
    </div>


    <!-- SECTION 2 -->

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">
                Section 2 - Resume Section
            </h5>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label>Title</label>

                <input type="text"
                       class="form-control"
                       name="section_2[title]"
                       value="{{ old('section_2.title',$section2['title'] ?? '') }}">
            </div>

            <div class="mb-3">
                <div class="card mt-3">
                  <div class="card-header">Background Image</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <img src="{{ !empty($section2['image']) ? asset('public/assets/frontend/home-page/'.$section2['image']) : '' }}"
                                    id="section2_image_show"
                                    class="img-fluid {{ empty($section2['image']) ? 'd-none' : '' }}">

                                <button type="button" id="section2_image_btn" class="btn btn-link">
                                    Set About Image
                                </button>
                            </div>
                            <div class="col-12 col-md-12 mt-0">
                                <input type="file" name="section_2_image" id="section2_file_input" accept="image/*" class="d-none">
                                <button type="button"
                                        id="section2_remove_image"
                                        class="btn btn-link text-danger {{ empty($section2['image']) ? 'd-none' : '' }}">
                                    Remove Image
                                </button>
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
               </div>
            </div>

        </div>
    </div>

    </div>
    <div class="col-12 col-md-4">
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
                            {{ old('status',$homepage->status) == 1 ? 'checked' : '' }}>

                    <label class="form-check-label" for="status">
                        Publish Home Page
                    </label>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit"
                        class="btn btn-primary w-100">
                    Update Home Page
                </button>
            </div>

        </div>
    </div>

    </div>
    <div class="row">
    
    <!-- SECTION 3 -->
    <div class="col-12 col-md-12">    
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    Section 3 - Features
                </h5>
            </div>

            <div class="card-body">
                <div class="row">
                @for($i=0;$i<3;$i++)

                    <div class="col-12 col-md-4 border rounded p-3 mb-3">

                        <h6>Feature {{ $i+1 }}</h6>

                        <div class="mb-2">
                            <label>Title</label>

                            <input type="text"
                                class="form-control"
                                name="section_3[{{ $i }}][title]"
                                value="{{ $section3[$i]['title'] ?? '' }}">
                        </div>

                        <div class="mb-2">
                            <label>Description</label>

                            <textarea class="form-control"
                                    rows="3"
                                    name="section_3[{{ $i }}][description]">{{ $section3[$i]['description'] ?? '' }}</textarea>
                        </div>

                    </div>

                @endfor
                </div>    
            </div>
        </div>


        <!-- SECTION 4 -->

        <div class="card mb-3">

            <div class="card-header">
                <h5 class="mb-0">
                    Section 4 - About Section
                </h5>
            </div>

            <div class="card-body">
              <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="section_4[title]"
                                    value="{{ $section4['title'] ?? '' }}">
                            </div>

                            <div class="col-md-3">
                                <label>Since Text</label>

                                <input type="text"
                                    class="form-control"
                                    name="section_4[section_title_1]"
                                    value="{{ $section4['section_title_1'] ?? '' }}">
                            </div>

                            <div class="col-md-3">
                                <label>Year</label>

                                <input type="text"
                                    class="form-control"
                                    name="section_4[section_title_2]"
                                    value="{{ $section4['section_title_2'] ?? '' }}">
                            </div>

                        </div>

                        <div class="mt-3">
                            <label>Paragraph 1</label>

                            <textarea class="form-control"
                                    rows="4"
                                    name="section_4[paragraph_1]">{{ $section4['paragraph_1'] ?? '' }}</textarea>
                        </div>

                        <div class="mt-3">
                            <label>Paragraph 2</label>

                            <textarea class="form-control"
                                    rows="4"
                                    name="section_4[paragraph_2]">{{ $section4['paragraph_2'] ?? '' }}</textarea>
                        </div>

                        <div class="row mt-3">

                            <div class="col-md-6">
                                <label>Button Name</label>

                                <input type="text"
                                    class="form-control"
                                    name="section_4[button_name]"
                                    value="{{ $section4['button_name'] ?? '' }}">
                            </div>

                            <div class="col-md-6">
                                <label>Button Link</label>

                                <input type="text"
                                    class="form-control"
                                    name="section_4[button_link]"
                                    value="{{ $section4['button_link'] ?? '' }}">
                            </div>

                        </div>
                        </div>

                        <div class="col-12 col-md-4">  
                            <div class="mb-3">
                                <div class="card mt-3">
                                <div class="card-header">Image</div>
                                <div class="card-body">
                                    <div class="row justify-content-center">
                                        <div class="col-12 col-md-12 mt-3">
                                            <img src="{{ !empty($section4['image']) ? asset('public/assets/frontend/home-page/'.$section4['image']) : '' }}"
                                                id="section4_image_show"
                                                class="img-fluid {{ empty($section4['image']) ? 'd-none' : '' }}">

                                            <button type="button" id="section4_image_btn" class="btn btn-link">
                                                Set About Image
                                            </button>
                                        </div>
                                        <div class="col-12 col-md-12 mt-0">
                                            <input type="file" name="section_4_image" id="section4_file_input" accept="image/*" class="d-none">
                                            <button type="button"
                                                    id="section4_remove_image"
                                                    class="btn btn-link text-danger {{ empty($section4['image']) ? 'd-none' : '' }}">
                                                Remove Image
                                            </button>
                                            @error('image')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  
                    </div>
                </div>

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

    // $("#image").click(function () {
    //     $("#file_input").click();
    // });

    // $("#image_show").click(function () {
    //     $("#file_input").click();
    // });

    // $("#file_input").change(function (event) {

    //     let file = event.target.files[0];

    //     if (file) {

    //         let reader = new FileReader();

    //         reader.onload = function (e) {

    //             $("#image_show")
    //                 .attr("src", e.target.result)
    //                 .removeClass("d-none");

    //             $("#img_description").removeClass("d-none");
    //             $("#remove_image").removeClass("d-none");
    //             $("#image").addClass("d-none");
    //         };

    //         reader.readAsDataURL(file);
    //     }
    // });

    // $("#remove_image").click(function () {

    //     $("#image_show")
    //         .attr("src", "")
    //         .addClass("d-none");

    //     $("#img_description").addClass("d-none");
    //     $("#remove_image").addClass("d-none");
    //     $("#image").removeClass("d-none");

    //     $("#file_input").val("");
    // });

    function initImageUploader(prefix) {

        $('#' + prefix + '_image_btn').click(function () {
            $('#' + prefix + '_file_input').click();
        });

        $('#' + prefix + '_image_show').click(function () {
            $('#' + prefix + '_file_input').click();
        });

        $('#' + prefix + '_file_input').change(function (e) {

            let file = e.target.files[0];

            if (!file) return;

            let reader = new FileReader();

            reader.onload = function (event) {

                $('#' + prefix + '_image_show')
                    .attr('src', event.target.result)
                    .removeClass('d-none');

                $('#' + prefix + '_remove_image')
                    .removeClass('d-none');
            };

            reader.readAsDataURL(file);
        });

        $('#' + prefix + '_remove_image').click(function () {

            $('#' + prefix + '_image_show')
                .attr('src', '')
                .addClass('d-none');

            $('#' + prefix + '_file_input').val('');

            $(this).addClass('d-none');
        });
    }

    $(document).ready(function () {

        initImageUploader('section1');
        initImageUploader('section2');
        initImageUploader('section4');

    });

});

</script>

@endpush
