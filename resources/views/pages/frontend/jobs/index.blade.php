@extends('layouts.frontend')

@section('content')



<!-- Hero area Start-->

<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>Find an Employee</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Find an Employee</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Hero area End -->

<!-- listing Area Start -->
        <input type="hidden" id="initial_category" value="{{ $category->id ?? '' }}">
        <input type="hidden" id="initial_subcategory" value="{{ $subCategory->id ?? '' }}">
        <div class="job-listing-area pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-10 col-lg-10">
                        <h2 class="contact-title">Find an Employee</h2>
                    </div>
                    <!--? Left content -->
                    <div class="col-xl-3 col-lg-3 col-md-4">
                        <div class="row">
                            <!--<div class="col-12">
                                    <div class="small-section-tittle2 mb-45">
                                    <div class="ion"> <svg 
                                        xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="20px" height="12px">
                                    <path fill-rule="evenodd"  fill="rgb(27, 207, 107)"
                                        d="M7.778,12.000 L12.222,12.000 L12.222,10.000 L7.778,10.000 L7.778,12.000 ZM-0.000,-0.000 L-0.000,2.000 L20.000,2.000 L20.000,-0.000 L-0.000,-0.000 ZM3.333,7.000 L16.667,7.000 L16.667,5.000 L3.333,5.000 L3.333,7.000 Z"/>
                                    </svg>
                                    </div>
                                    <h4>Filter Jobs</h4>
                                </div>
                            </div>-->
                            @if (auth()->check() && auth()->user()->role === 'company')
                                <div class="col-12 mb-2">
                                    <button type="button" id="download_work_sheet" class="btn btn-outline-dark d-flex align-items-center gap-2 pt-2 pb-2">
                                        
                                        <svg width="24" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="none">
                                            <path d="M56 30c0-1.662 1.338-3 3-3h108c1.662 0 3 1.338 3 3v132c0 1.662-1.338 3-3 3H59c-1.662 0-3-1.338-3-3v-32m0-68V30"
                                                stroke="#000" stroke-width="10" stroke-linecap="round"/>
                                            
                                            <rect width="68" height="68" x="22" y="62" rx="3"
                                                stroke="#000" stroke-width="10"/>
                                            
                                            <path d="M138 165V27M56 59H170M170 96H90M169 133H56M44.5 82l23 28m0-28-23 28"
                                                stroke="#000" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>

                                        <span> Download Work Sheet</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                        <!-- Job Category Listing start -->
                        <div class="job-category-listing mb-50">
                            <!-- single one -->
                            <div class="single-listing">
                                <!-- select-Categories  -->
                                <div class="select-Categories pb-10 select-form1">
                                    <div class="small-section-tittle2">
                                        <h4>Job Industry</h4>
                                    </div>
                                    <!-- Select job items start -->
                                    <div class="select-job-items2 ">
                                        <select name="job_industry" class="select" id="job_industry">
                                            {{-- @if ($jobIndustry->name == '') --}}
                                                <option value="">Select Industry</option>
                                            {{-- @endif --}}
                                            
                                            @if($industries)
                                                @foreach ($industries as $industry)
                                                    <option value="{{ $industry->slug }}" {{ (!empty($jobIndustry?->slug) && $jobIndustry->slug == $industry->slug) ? 'selected' : '' }}>{{ $industry->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="small-section-tittle2">
                                        <h4>Job Role</h4>
                                    </div>
                                    <div class="select-job-items2">
                                        <select name="job_role" id="job_role" class="select">
                                            {{-- @if ($jobRole->name == '') --}}
                                                <option value="">Select Role</option>
                                            {{-- @endif     --}}
                                            
                                            @if($subCategories)
                                                @foreach ($subCategories as $subCategory)
                                                    <option value="{{ $subCategory->slug }}" {{ (!empty($jobRole?->slug) && $jobRole->slug == $subCategory->slug) ? 'selected' : '' }}>
                                                    {{ $subCategory->name }}
                                                </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    
                                    <div class="small-section-tittle2">
                                        <h4>District</h4>
                                    </div>
                                    <div class="select-job-items2">
                                        <select name="district" id="district" class="select">
                                            <option value="">Select District</option>
                                            @if($districts)
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district->id }}">
                                                    {{ $district->name }}
                                                </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    
                                    <div class="small-section-tittle2">
                                        <h4>Cities</h4>
                                    </div>
                                    <div class="select-job-items2">
                                        <select name="district_cities" id="district_cities" class="select">
                                            <option value="">Select City</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- select-Categories End -->
                                <!-- Range Slider Start -->
                                <aside class="left_widgets p_filter_widgets price_rangs_aside sidebar_box_shadow mb-40">
                                    <div class="small-section-tittle2">
                                        <h4>Filter by Expected Salary</h4>
                                    </div>
                                    <select id="salary_range" class="form-control">
                                        <option value="">Select Expected Salary</option>

                                        @php
                                            $salaries = [
                                                "0-50" => "0-50000",
                                                "50-100" => "50000-100000",
                                                "100-150" => "100000-150000",
                                                "150-200" => "150000-200000",
                                                "200-400" => "200000-400000",
                                                "400+" => "400000 Above"
                                            ];
                                        @endphp

                                        @foreach($salaries as $key => $salary)
                                            <option value="{{ $key }}">{{ $salary }}</option>
                                        @endforeach
                                    </select>
                                    {{-- <div class="widgets_inner">
                                        <div class="range_item">
                                            <div id="price_display">Rs 0 - Rs 50000</div>
                                           <div id="price-slider" class="pb-2 font-weight-bold text-danger"></div>
                                            <input type="hidden" id="amount_from">
                                            <input type="hidden" id="amount_to">
                                        </div>
                                    </div> --}}
                                </aside>
                                <!-- range end -->
                                <div class="select-Categories pb-20">
                                    <div class="small-section-tittle2 mb-20">
                                        <h4>Sort by Sex</h4>
                                    </div>

                                    <label class="container category-item">
                                        <input type="checkbox"
                                            id="sex_male"
                                            name="sex[]"
                                            value="male">
                                        <span class="checkmark"></span>
                                        Male
                                    </label>

                                    <label class="container category-item">
                                        <input type="checkbox"
                                            id="sex_female"
                                            name="sex[]"
                                            value="female">
                                        <span class="checkmark"></span>
                                        Female
                                    </label>
                                </div>

                                <!-- select-Categories start -->
                                <div class="select-Categories pb-20">
                                    <div class="small-section-tittle2 mb-20">
                                        <h4>Job Types</h4>
                                    </div>

                                    @if($categories)
                                        @foreach ($categories as $index => $category)
                                            <label class="container category-item {{ $index >= 10 ? 'd-none extra-category' : '' }}">
                                                {{ $category->name }}

                                                @if ($mainCategory)
                                                    <input type="checkbox"
                                                        id="cat_{{ $category->id }}"
                                                        name="category_id[]"
                                                        value="{{ $category->id }}"
                                                        {{ $category->id == $mainCategory->id ? 'checked' : '' }}>
                                                @else
                                                    <input type="checkbox"
                                                        id="cat_{{ $category->id }}"
                                                        name="category_id[]"
                                                        value="{{ $category->id }}"
                                                        {{ in_array($category->id, old('category_id', [])) ? 'checked' : '' }}>
                                                @endif

                                                <span class="checkmark"></span>
                                            </label>
                                        @endforeach

                                        @if(count($categories) > 10)
                                            <div class="text-center mt-2">
                                                <button type="button" id="readMoreBtn" class="btn btn-sm btn-info">
                                                    Read More
                                                </button>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                <!-- select-Categories End -->
                                <div class="select-Categories pb-20 text-center">
                                    <button type="button" id="clear_filter" class="btn btn-2">
                                        Clear Filters
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Job Category Listing End -->
                    </div>
                    <!--?  Right content -->
                    <div class="col-xl-9 col-lg-8 col-md-8">
                        <section class="featured-job-area">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="count-job mb-35">
                                            <span class="total_candidate_count">{{ number_format($jobsCount) }} Employees found</span>
                                            <!-- Select job items start -->
                                            <div class="select-job-items">
                                                <span>Sort by</span>
                                                <select name="select" style="display: none;" id="sort_by">
                                                    <option value="DESC">Date: Newest on top</option>
                                                    <option value="ASC">Date: Oldest on top</option>
                                                </select>
                                            </div>
                                            <!--  Select job items End-->
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="jobs_list">


                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        <!-- listing-area Area End -->

@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">

    <style>
        img.img-fluid.login-logo{
            width: 120px !important;
        }
        .billing-title {
            color: rgb(81 72 17);
            text-transform: uppercase;
        }

        
        /* .select-form1 {
            .nice-select{
                display: none;
            }
            .select2-container{
                .selection{
                    .select2-selection--single {
                        height: 50px;
                        .select2-selection__rendered{
                            height: 50px;
                            align-content: center;
                        }
                        .select2-selection__arrow{
                            height: 50px;
                        }
                    }
                }
            }
        } */

        .programme_section{
            .programme_section_sub{
                p{
                    margin-bottom: 6px;
                    font-size: 16px;
                    line-height: 1.4;
                }
                h2{
                    margin-bottom: 8px;
                    font-size: 20px;
                    line-height: 1.8;
                    margin-top: 15px;
                }
                h3{
                    margin-bottom: 8px;
                    font-size: 19px;
                    line-height: 1.8;
                    margin-top: 15px;
                }
                h4{
                    margin-bottom: 8px;
                    font-size: 18px;
                    line-height: 1.8;
                    margin-top: 15px;
                }

                table{
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                    th, td{
                        padding: 10px;
                        border: 1px solid #ddd;
                        text-align: left;
                        border-right: 1px solid #ccc !important;
                    }
                    tr{
                        border: 1px solid #ccc;
                    }
                    th{
                        background-color: #f2f2f2;
                        font-weight: bold;
                    }
                }
            }
            .programme_section_description{
                p{
                    margin-bottom: 6px;
                    font-size: 16px;
                    line-height: 1.4;
                }
                h2{
                    margin-bottom: 8px;
                    font-size: 20px;
                    line-height: 1.8;
                    margin-top: 15px;
                }
                h3{
                    margin-bottom: 8px;
                    font-size: 19px;
                    line-height: 1.8;
                    margin-top: 15px;
                }
                h4{
                    margin-bottom: 8px;
                    font-size: 18px;
                    line-height: 1.8;
                    margin-top: 15px;
                }

                table{
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                    th, td{
                        padding: 10px;
                        border: 1px solid #ddd;
                        text-align: left;
                        border-right: 1px solid #ccc !important;
                    }
                    tr{
                        border: 1px solid #ccc;
                    }
                    th{
                        background-color: #f2f2f2;
                        font-weight: bold;
                    }
                }
            }
        }
        .programme_cat{
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;

            .programme_cat_btn {
                width: 100%;
                text-align: left;
                font-size: 18px;
                .programme_cat_title {
                    width: 95%;
                    text-align: left;
                    font-size: 18px;
                    position: absolute;
                    height: 60px;
                    z-index: 9;
                    bottom: 0px;
                    text-align: center;
                    color: #fff;
                    align-content: center;
                    background-color: #00000075;
                    margin-bottom: 0px;
                }
                .programme_cat_img {
                    width: 100%;
                    height: auto;
                    transition: all 0.3s ease;
                }
            }
        }

        .single-job-items 
        {
            .company-img 
            {
                img {
                    overflow: hidden;
                    float: left;
                    margin-right: 32px;
                    z-index: 999;
                    width: 150px;
                }
            }
        }

      .select2-container {
            width: 100% !important;
        }

        .select2-selection--single {
            height: 50px !important;
            display: block !important;
            align-items: center;
            border: 1px solid #ced4da !important;
            border-radius: 4px !important;
        }

        .select2-selection__rendered {
            line-height: 50px !important;
        }

        .select2-selection__arrow {
            height: 50px !important;
        }

        .nice-select {
            display: none !important;
        }

        .select {
            display: block !important;
        }

        select {
            display: block !important;
            visibility: visible !important;
        }

        .small-section-tittle2{
            h4{
                margin-bottom: 0px;
                padding: 10px 0;
            }
        }
        #sort_by {
            padding: 5px;
            border: 1px solid #6f3d78;
            border-radius: 20px;
            cursor: pointer;
        }
        button.select2-selection__clear {
            display: block;
        }
    </style>
    
@endpush

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/nouislider@15.7.1/dist/nouislider.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
    <script>
        $(document).ready(function() {
            $('#clear_filter').click(function () {

                // 1. Clear Select2 properly
                $('#job_industry').val(null);
                $('#job_role').val(null);
                $('#district').val(null);
                $('#district_cities').val(null);
                $('#salary_range').val(null);

                $('.select2').trigger('change.select2');

                // 2. Clear checkboxes safely
                $('input[name="sex[]"]').prop('checked', false);
                $('input[name="category_id[]"]').prop('checked', false);
                $('input[name="brand_id[]"]').prop('checked', false);

                // 3. Reset dropdown
                $('#sort_by').prop('selectedIndex', 0);

                // 4. Clear hidden fields
                $('#initial_subcategory').val('');

                // 5. IMPORTANT: delay fetch AFTER DOM fully updates
                requestAnimationFrame(() => {
                    setTimeout(() => {
                        fetchJobs();
                    }, 50);
                });

            });

            // $("#price-slider").slider({
            //     range: true,
            //     min: 0,
            //     max: 500000,
            //     values: [0, 50000],

            //     slide: function (event, ui) {
            //         $("#amount_from").val(ui.values[0]);
            //         $("#amount_to").val(ui.values[1]);

            //         // optional combined display
            //         $("#price_display").text(
            //             "Rs " + ui.values[0] + " - Rs " + ui.values[1]
            //         );
            //     },

            //     change: function (event, ui) {
            //         fetchJobs();
            //     }
            // });

           

            $('select').niceSelect();
            $('.select').niceSelect();

            $('.select').each(function () {
                if ($(this).next().hasClass('nice-select')) {
                    $(this).next().remove();
                }
            });
            $('#job_industry').select2({
                width: '100%',
                placeholder: 'Select Industry',
                minimumResultsForSearch: 0,
                allowClear: true
            });

            $('#salary_range').select2({
                width: '100%',
                placeholder: 'Select Expected Salary',
                minimumResultsForSearch: 0,
                allowClear: true
            });

            $('#download_work_sheet').on('click', function (e) {
                e.preventDefault();
                console.log('ExcelImport');
                $('#loading_response').removeClass('d-none');
                let params = {
                    district_id: $('#district').val(),
                    city_id: $('#district_cities').val(),
                    job_industry: $('#job_industry').val(),
                    job_role: $('#job_role').val(),
                    salary_range: $('#salary_range').val(),
                    category_id: $('input[name="category_id[]"]:checked').map(function() {
                        return this.value;
                    }).get(),
                    sex: $('input[name="sex[]"]:checked').map(function(){
                        return this.value;
                    }).get(),
                    sort_by: $('#sort_by').val()
                };
                
                // Convert params to query string
                let query = $.param(params);

                // Redirect to download
                window.location.href = "{{ route('export.filtered.users') }}?" + query;
                setTimeout(function () {
                    $('#loading_response').addClass('d-none');
                }, 1500);
            });

            $('#job_industry').select2({
                placeholder: "Select Industry",
                allowClear: true,
                width: '100%'
            });

            $('#job_role').select2({
                placeholder: "Select Role",
                allowClear: true,
                width: '100%'
            });

            $('#district').select2({
                placeholder: "Select district",
                allowClear: true,
                width: '100%'
            });

            $('#district_cities').select2({
                placeholder: "Select City",
                allowClear: true,
                width: '100%'
            });

            let itemsToShow = 10;
            let totalItems = $(".category-item").length;
            let currentlyVisible = 10;

            $("#readMoreBtn").click(function() {

                let hiddenItems = $(".category-item.d-none").slice(0, itemsToShow);
                hiddenItems.removeClass("d-none");
                currentlyVisible += itemsToShow;
                if (currentlyVisible >= totalItems) {
                    $("#readMoreBtn").hide();
                }
            });
            // $('#color').select2({
            //     templateResult: formatColor,
            //     templateSelection: formatColor,
            //     width: '100%'
            // });
            $('.form_dropdown').select2({
                width: '100%'
            });

            let initialCat = $('#initial_category').val();
            let initialSubCat = $('#initial_subcategory').val();

            if (initialCat) {
                $(`input[name="category_id[]"][value="${initialCat}"]`).prop('checked', true);
            }
            // if (initialSubCat) {
            //     // Optional: if you're handling subcategories too
            //     $(`input[name="subcategory_id[]"][value="${initialSubCat}"]`).prop('checked', true);
            // }

                // Initial load
            fetchJobs();
            // Re-fetch on filter change
            // $('#size, #color, input[name="category_id[]"], input[name="brand_id[]"], #price_range').on('change', function() {
            //     fetchJobs();
            // });

            $('#district, #district_cities').change(function(){
                fetchJobs();
            });

            $('input[name="sex[]"]').change(function(){
                //console.log('SEX: '+$(this).val());
                fetchJobs();
            });

            $('#job_role').change(function(){
                fetchJobs();
            });

            $('#job_industry').change(function(){
                fetchJobs();
            });

            $('#sort_by').change(function(){
                fetchJobs();
            });
            
            $('#salary_range').change(function(){
                fetchJobs();
            });

            // $("#price_range").ionRangeSlider({
            //     type: "double",
            //     min: 0,
            //     max: 1000000,
            //     from: 0,
            //     to: 50000,
            //     prefix: "Rs ",
            //     onStart: updateInputs,
            //     onChange: updateInputs,
            //     onFinish: function (data) {
            //         console.log("Price Range Test");
            //         fetchJobs();
            //     }
            // });

            // function updateInputs(data) {
            //     $("#amount_from").val(data.from);
            //     $("#amount_to").val(data.to);
            // }
            
            $(document).on('change', 'input[name="category_id[]"]', function() {

                let categories = $('input[name="category_id[]"]:checked')
                    .map(function () {
                        return $(this).val();
                    }).get();
            
                //console.log('Selected Categories:', categories);
            
                fetchJobs();
            });


            /*function fetchJobs() {
                // console.log('Jobs Test: '+$('#job_industry').val());
                // console.log('Jobs Role Test: '+$('#job_role').val());

                //let range = $("#price_range").data("ionRangeSlider");
                //console.log('Price Range From: '+$('#amount_from').val()+'  Price Range From: '+$('#amount_to').val());
                //console.log('Category ID',$('input[name="category_id[]"]:checked').map(function() { return this.value; }).get());
                //console.log('Sex ID',$('input[name="sex[]"]:checked').map(function() { return this.value; }).get());
                //console.log('All category checkboxes:',$('input[name="category_id[]"]').length);
                
                //console.log('Checked category checkboxes:',$('input[name="category_id[]"]:checked').length);
                let categories = $('input[name="category_id[]"]:checked')
                    .map(function () {
                        return $(this).val();
                    }).get();
                
                //console.log('Category IDs Sent:', categories); 
                
                $.ajax({
                    url: "{{ route('frontend.jobs.fetch') }}",
                    type: "GET",
                    data: {
                        district_id: $('#district').val(),
                        city_id: $('#district_cities').val(),
                        job_industry: $('#job_industry').val(),
                        job_role: $('#job_role').val(),
                        //category_id: $('input[name="category_id[]"]:checked').map(function() { return this.value; }).get(),
                        category_id: categories,
                        brand_id: $('input[name="brand_id[]"]:checked').map(function() { return this.value; }).get(),
                        //price_range: $('#price_range').val(),
                        sex: $('input[name="sex[]"]:checked').map(function(){
                            return this.value;
                        }).get(),
                        salary_range: $('#salary_range').val(),
                        // amount_from: $('#amount_from').val(),
                        // amount_to: $('#amount_to').val(),
                        //subcategory_id: $('input[name="subcategory_id[]"]:checked').map(function() { return this.value; }).get()
                        //subcategory_id: $('#initial_subcategory').val() || '',
                        sort_by: $('#sort_by').val()
                    },
                    dataType: "json",
                    success: function(data) {
                        $('.total_candidate_count').text(data.total_candidate_count);
                        $('#jobs_list').html(data.html);
                    },
                    error: function(xhr, status, error) {
                        $('#jobs_list').html('<p>Error loading jobs.</p>');
                    }
                });
            }

            */
            
            var fetchJobsRequest = null;


            function fetchJobs() {
                const filters = {
                    district_id: $('#district').val() || '',
                    city_id: $('#district_cities').val() || '',
                    job_industry: $('#job_industry').val() || '',
                    job_role: $('#job_role').val() || '',
                    salary_range: $('#salary_range').val() || '',
                    sort_by: $('#sort_by').val() || 'DESC',
        
                    category_id: $('input[name="category_id[]"]:checked')
                        .map(function () {
                            return this.value;
                        })
                        .get(),
        
                    sex: $('input[name="sex[]"]:checked')
                        .map(function () {
                            return this.value;
                        })
                        .get()
                };
        
                if (fetchJobsRequest && fetchJobsRequest.readyState !== 4) {
                    fetchJobsRequest.abort();
                }
        
                fetchJobsRequest = $.ajax({
                    url: "{{ route('frontend.jobs.fetch') }}",
                    type: "GET",
                    data: filters,
                    dataType: "json",
        
                    beforeSend: function () {
                        $('#jobs_list').html(`
                            <div class="col-12 text-center py-5">
                                <span class="spinner-border text-primary"></span>
                                <p class="mt-2">Loading employees...</p>
                            </div>
                        `);
                    },
        
                    success: function (response) {
                        const total = Number(
                            response.total_candidate_count || 0
                        );
        
                        $('#jobs_list').html(response.html || '');
                        
                        $('.total_candidate_count').text(
                            total.toLocaleString() +
                            (total === 1
                                ? ' Employee found'
                                : ' Employees found')
                        );
                    },
        
                    error: function (xhr, status) {
                        if (status === 'abort') {
                            return;
                        }
        
                        $('#jobs_list').html(`
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    Unable to load employees. Please try again.
                                </div>
                            </div>
                        `);
        
                        console.error(xhr.responseText);
                    },
        
                    complete: function () {
                        fetchJobsRequest = null;
                    }
                });
            }
            

            $('#district').on('change', function(){
                let district_id = $(this).val();
                var url = "{{ route('get.cities', ':district_id') }}";
                url = url.replace(':district_id', district_id);
                console.log('URL: '+url);
                if(district_id){
                    $.ajax({
                        url: url,
                        type: "GET",
                        success:function(data){
                            $('#district_cities').html('<option value="">Select City</option>');
                            $.each(data, function(key,value){
                                $("#district_cities").append(
                                    '<option value="'+value.id+'">'+value.name+'</option>'
                                );
                            });
                            //$('#district_cities').niceSelect('update');
                        }
                    });
                }else{
                    $('#district_cities').html('<option value="">Select City</option>');
                    //$('#district_cities').niceSelect('update');
                }

            });


            $('#download_work_sheet').on('click',function(e){
                e.preventDefault();

                

            });

        });
    </script>
@endpush
