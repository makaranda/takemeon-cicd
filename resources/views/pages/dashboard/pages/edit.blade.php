@extends('layouts.app')

@section('content')
@php
    $attributes = $page->attributes ?? [];
    $section4 = $attributes['section_4'] ?? [];
@endphp
<div class="container mt-5">
    <form action="{{ route('admin.updatepage', $page->id) }}" id="formSubmit" method="POST" enctype="multipart/form-data">
        @csrf <!-- CSRF token for security -->
        @method('POST') <!-- Change from POST to PUT for updating -->

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Page Content</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12">
                                <label class="fw-bold">Add Title</label>
                                <input type="text" class="form-control mt-3" placeholder="Add Title" name="title" id="title" value="{{ old('title', $page->title) }}">
                                @error('title')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">Short Description</label>
                                <textarea rows="4" class="form-control mt-3" placeholder="Short Description" name="sub_description" id="sub_description">{{ old('sub_description', $page->sub_description) }}</textarea>
                                @error('sub_description')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">Description</label>
                                <textarea rows="4" class="form-control mt-3" placeholder="Description" name="description" id="description">{{ old('description', $page->description) }}</textarea>
                                @error('description')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                @if ($page->slug == 'about-us')
                    <!-- SECTION 4 -->
                    <div class="card mb-3 mt-3">
                        <div class="card-header">About Section</div>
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
                                                        <img src="{{ !empty($section4['image']) ? asset('public/assets/uploads/pages/'.$section4['image']) : '' }}"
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
                @endif
                <div class="card mt-3">
                    <div class="card-header">SEO Content</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">SEO Keywords <span class="text-danger">{10-15 highly relevant keywords}</span></label>
                                <textarea rows="4" class="form-control mt-3" placeholder="SEO Keywords" name="seo_keywords" id="seo_keywords">{{ old('seo_keywords', $page->seo_keywords) }}</textarea>
                                @error('seo_keywords')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">SEO Description <span class="text-danger">{150-160 characters}</span></label>
                                <textarea rows="4" class="form-control mt-3" placeholder="SEO Description" name="seo_description" id="seo_description">{{ old('seo_description', $page->seo_description) }}</textarea>
                                @error('seo_description')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Publish</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="switch_publish" id="switch_publish" {{ old('switch_publish', $page->status) ? 'checked' : '' }}/>
                                    <label class="form-check-label" for="switch_publish">Default switch to Publish Page</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="form-control btn btn-primary" type="submit" name="switch_submit" id="switch_submit">Update</button>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">Page Attributes</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">Parent</label>
                                <select class="form-select mt-3" placeholder="Select Parent" name="parent" id="parent">
                                    <option value="">None</option>
                                    @foreach ($pages as $parent)
                                        <option value="{{ $parent->id }}" {{ old('parent', $page->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->title }}</option>
                                    @endforeach
                                </select>
                                @error('parent')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-12 mt-3">
                                <label class="fw-bold">Order</label>
                                <input type="number" class="form-control mt-3" max="100" min="0" placeholder="Order" value="{{ old('order', $page->order) }}" name="order" id="order">
                                @error('order')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">Feature Image</div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-12 mt-3">
                                <!-- Display image if it exists -->
                                @if($page->feature_image)
                                    <img src="{{ asset('public/assets/uploads/pages/' . $page->feature_image) }}" class="img-fluid" id="image_show"/>
                                    <p class="btn mb-0" id="img_description">Click the image to edit or update</p>
                                    <button type="button" class="btn btn-link text-danger" name="remove_image" id="remove_image">Remove featured image</button>
                                @else
                                    <p>No featured image uploaded yet.</p>
                                @endif
                            </div>

                            <div class="col-12 col-md-12 mt-3">
                                <input type="file" name="file_input" id="file_input" accept="image/*" class="d-none">
                                <button type="button" class="btn btn-link" name="feature_image" id="feature_image">Set featured image</button>
                                @error('feature_image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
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
    CKEDITOR.replace('sub_description');
    CKEDITOR.replace('description');


    $(document).ready(function () {
        // Click on "Set Featured Image"
        $("#feature_image").click(function () {
            $("#file_input").click(); // Open file input dialog
        });

        $("#video_image").click(function () {
            $("#file_input2").click(); // Open file input dialog
        });

        $("#banner_image").click(function () {
            $("#file_input3").click(); // Open file input dialog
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

        // When user selects an image
        $("#file_input2").change(function (event) {
            let file = event.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    $("#image_show2").attr("src", e.target.result).removeClass("d-none");
                    $("#img_description2, #remove_image2").removeClass("d-none");
                    $("#video_image").addClass("d-none");
                };
                reader.readAsDataURL(file);
            }
        });

        // When user selects an image
        $("#file_input3").change(function (event) {
            let file3 = event.target.files[0];
            if (file3) {
                let reader3 = new FileReader();
                reader3.onload = function (e) {
                    $("#image_show3").attr("src", e.target.result).removeClass("d-none");
                    $("#img_description3, #remove_image3").removeClass("d-none");
                    $("#banner_image").addClass("d-none");
                };
                reader3.readAsDataURL(file3);
            }
        });

        // Remove Image
        $("#remove_image").click(function () {
            $("#image_show").attr("src", "").addClass("d-none");
            $("#img_description, #remove_image").addClass("d-none");
            $("#feature_image").removeClass("d-none");
            $("#file_input").val(""); // Clear file input
        });

        // Remove Image
        $("#remove_image2").click(function () {
            $("#image_show2").attr("src", "").addClass("d-none");
            $("#img_description2, #remove_image2").addClass("d-none");
            $("#video_image").removeClass("d-none");
            $("#file_input2").val(""); // Clear file input
        });
        
        // Remove Image
        $("#remove_image3").click(function () {
            $("#image_show3").attr("src", "").addClass("d-none");
            $("#img_description3, #remove_image3").addClass("d-none");
            $("#banner_image").removeClass("d-none");
            $("#file_input3").val(""); // Clear file input
        });

    });
    </script>

<script>
    $(document).ready(function () {
        //console.log('File changed');
        $('#fileup').change(function () {
            // Get the file extension and check if it's valid
            console.log('File changed');
            var res = $('#fileup').val();
            var arr = res.split("\\");
            var filename = arr.slice(-1)[0];
            var fileExtension = filename.split(".");
            var fileExt = "." + fileExtension.slice(-1)[0];
            var validExtensions = [".mp4", ".mpeg", ".webm"];

            if (validExtensions.indexOf(fileExt.toLowerCase()) === -1) {
                // Show error icons and hide submit button if the file is invalid
                $(".imgupload").hide("slow");
                $(".imgupload.ok").hide("slow");
                $(".imgupload.stop").show("slow");

                $('#namefile').css({ "color": "red", "font-weight": 700 });
                $('#namefile').html("File " + filename + " is not a valid image!");

                $("#submitbtn").hide();
                $("#fakebtn").show();
            } else {
                // Show success icons and enable submit button if the file is valid
                $(".imgupload").hide("slow");
                $(".imgupload.stop").hide("slow");
                $(".imgupload.ok").show("slow");

                $('#namefile').css({ "color": "green", "font-weight": 700 });
                $('#namefile').html(filename);

                $("#submitbtn").show();
                $("#fakebtn").hide();
            }
        });

        // Trigger file input click on custom button click
        $('#btnup').click(function () {
            $('#fileup').click();
        });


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
