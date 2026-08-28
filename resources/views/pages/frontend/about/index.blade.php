@extends('layouts.frontend')

@section('content')

@php
    $attributes = $about_info->attributes ?? [];
    $section4 = $attributes['section_4'] ?? [];
@endphp

<!-- Hero area Start-->

<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>About us</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">About Us</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Hero area End -->

<!-- about_area  -->

        <!-- Support Company Start-->
        <div class="support-company-area support-padding2 fix mt-4 mb-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-10 col-lg-10">
                        <h2 class="contact-title">{{ $about_info['title'] }}</h2>
                    </div>
                    <div class="col-12 col-md-12 col-xl-12 col-lg-12">
                        <div class="about_short_description pl-0">
                            {!! $about_info['sub_description'] !!}
                        </div>
                    </div>
                    <div class="col-12 col-md-12 col-xl-12 col-lg-12">
                        <div class="about_description pl-0">
                            {!! $about_info['sub_description'] !!}
                        </div>
                    </div>
                    <!--
                    <div class="col-xl-6 col-lg-6">
                        <div class="right-caption">
                            <div class="section-tittle section-tittle2">
                                <span>What we are doing</span>
                                <h2>{{ $section4['title'] }}</h2>
                            </div>
                            <div class="support-caption">
                                <p class="pera-top">{{ $section4['paragraph_1'] }}</p>
                                <p>{{ $section4['paragraph_2'] }}</p>
                                <a href="{{ route('frontend.about') }}" class="btn post-btn">{{ $section4['button_name'] }}</a>
                            </div>
                        </div>
                    </div> -->
                    <!--
                    <div class="col-xl-6 col-lg-6">
                        <div class="support-location-img">
                            <img src="{{ url('public/assets/uploads/pages/'.$section4['image']) }}" alt="{{ $section4['title'] }}">
                            <div class="support-img-cap text-center">
                                <p>{{ $section4['section_title_1'] }}</p>
                                <span>{{ $section4['section_title_2'] }}</span>
                            </div>
                        </div>
                    </div>
                    -->
                </div>
            </div>
        </div>
        <!-- Support Company End-->
{{-- <div class="about_area pb-5 mt-25">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-12">
                <div class="about_info pl-0">
                    <h3>About Us</h3>
                    <div class="pt-0 mb-0 about_sub_description">{!! $about_info['sub_description'] !!}</div>
                </div>
            </div>
            <!--<div class="col-xl-5 col-md-6">
                <div class="about_thumb">
                    <img class="img-fluid" src="{{ asset('public/assets/uploads/pages/' . $about_info['feature_image']) }}" alt="About King Viking"/>
                </div>
            </div>-->
            <div class="col-xl-12 col-md-12">
                <div class="about_info">
                    <div class="pt-0 mb-0 about_description">{!! $about_info['description'] !!}</div>
                    <!--<div class="signature">
                        <img src="{{ url('public/assets/frontend/img/about/signature.png') }}" alt="">
                    </div>-->
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!--/ about_area  -->


    <!-- gallery -->

    <!--/ gallery -->

@endsection

@push('css')
    <style>
        img.img-fluid.login-logo{
            width: 120px !important;
        }
        .billing-title {
            color: rgb(81 72 17);
            text-transform: uppercase;
        }
        .breadcam_bg_2{
            background-image: url('{{ asset('public/assets/frontend/img/banner/'.$about_info['banner_image']) }}') !important;
            background-size: cover;
            background-position: center;
        }
        .border-box{
            padding: 15px;
            border 2px solid #f79b20;
        }
        .about_sub_description{
            p{

            }
        }
        .about_description{
            p{
               
            }
        }
        @media (max-width: 2040px) {
            .about_description{
                p{
                 
                }
            }
        }

        @media (max-width: 1440px) {
            .about_description{
                p{
                
                }
            }
        }

        @media (max-width: 720px) {
            .about_description{
                p{
                   
                }
            }
        }

        @media (max-width: 540px) {
            .about_description{
                p{
                
                }
            }
        }

        @media (max-width: 200px) {
            .about_description{
                p{
              
                }
            }
        }
    </style>
@endpush

@push('scripts')
    <script>

    </script>
@endpush
