@extends('layouts.frontend')

@section('content')


<!-- Hero area Start-->

<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>{{ $job->name ?? 'Job Seeker' }}</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home.jobs') }}">Jobs List</a></li>
                            <li class="breadcrumb-item"><a href="#">{{ $job->name }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Hero area End -->
  
<!-- job post company Start -->
<div class="job-post-company pt-5 pb-120">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-10 col-lg-10">
                <h2 class="contact-title">{{ $job->name }}</h2>
            </div>
            <!-- Left Content -->
            <div class="col-xl-7 col-lg-8">

                <!-- Job Header -->
                <div class="single-job-items mb-50 border-none shadow-none">
                    <div class="job-tittlew-100">
                        {{-- {{ dd($job->expectingArea) }} --}}
                        <h3>{{ $job->name ?? 'Job Seeker' }}</h3>
                    </div>
                    <div class="job-items mt-4">

                        <div class="company-img company-img-details">
                            @php
                                $defaultImage = 'user_profile.png';
                                $profileImage = !empty($job->detail?->profile_img) 
                                    ? $job->detail->profile_img 
                                    : 'user_profile.png';

                                $image = (
                                    $profileImage &&
                                    file_exists(public_path('assets/frontend/candidates/' . $profileImage))
                                ) ? $profileImage : $defaultImage;
                            @endphp
                            <img src="{{ asset('public/assets/frontend/candidates/' .$image) }}"/>
                        </div>

                        <div class="job-tittle">
                            <h4>{{ $job->expectingArea?->empDesignation?->name ?? 'Job Seeker' }}</h4>
                            

                            <ul>
                                <li>
                                    {{ $job->latestPastEmployment?->company_name ?? 'Company Not Available' }}
                                </li>

                                <li>
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $job->detail?->city?->name ?? 'Sri Lanka' }}
                                </li>

                                <li>
                                    @php
                                        $salary = str_replace(',', '', $job->expectingArea?->expected_salary ?? 0);
                                    @endphp
                                    
                                    @if(is_numeric($salary) && $salary > 0)
                                        Rs {{ number_format((float)$salary) }}
                                    @else
                                        Salary Negotiable
                                    @endif
                                </li>

                            </ul>
                        </div>

                    </div>
                </div>
                <!-- Job Header End -->


                <div class="job-post-details">

                    <!-- About Candidate -->
                    <div class="post-details1 mb-50">
                        <div class="small-section-tittle">
                            <h4>About Candidate</h4>
                        </div>

                        <p>
                            {{ $job->professionalDetail?->about_yourself ?? 'No description available' }}
                        </p>
                    </div>


                    <!-- Skills -->
                    <div class="post-details2 mb-50 tag_cloud_widget">
                        <div class="small-section-tittle">
                            <h4>Skills</h4>
                        </div>

                        @if(!empty($job->professionalDetail?->skills_summary))
                            <ul class="list">
                                @foreach(explode(',', $job->professionalDetail->skills_summary) as $skill)
                                    <li>
                                        <a href="#">{{ trim($skill) }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>No skills added</p>
                        @endif
                    </div>


                    <!-- Education -->
                    <div class="post-details2 mb-50">

                        <div class="small-section-tittle">
                            <h4>Education</h4>
                        </div>

                        <ul>

                            @if($job->schoolLevel)
                            <li>
                                O/L - {{ $job->schoolLevel->ol_school }} ({{ $job->schoolLevel->ol_year }})
                            </li>

                            <li>
                                A/L - {{ $job->schoolLevel->al_school }} ({{ $job->schoolLevel->al_year }})
                            </li>
                            @endif


                            @if($job->userEducation)
                            <li>
                                {{ $job->userEducation->highest_education_level }} -
                                {{ $job->userEducation->educational_specialization }}

                                ({{ $job->userEducation->institute_university }})
                            </li>
                            @endif

                        </ul>

                    </div>


                </div>

            </div>



            <!-- Right Content -->
            <div class="col-xl-4 col-lg-4">

                <div class="post-details3 mb-50">

                    <div class="small-section-tittle">
                        <h4>Job Overview</h4>
                    </div>

                    <table class="table table-borderless job_overview_table">
                        <tbody>

                            @if(!empty($job->created_at))
                                <tr>
                                    <th>Posted Date</th>
                                    <td>{{ $job->created_at->format('d M Y') }}</td>
                                </tr>
                            @endif

                            @if(!empty($job->detail?->city?->name))
                                <tr>
                                    <th>Location</th>
                                    <td>{{ $job->detail?->city?->name ?? 'Sri Lanka' }}</td>
                                </tr>
                            @endif

                            @if(!empty($job->professionalDetail?->total_years_experience))
                                <tr>
                                    <th>Experience</th>
                                    <td>
                                        {{ $job->professionalDetail?->total_years_experience ?? '0' }} Years
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->expectingArea?->job_type))
                                <tr>
                                    <th>Job Nature</th>
                                    <td>
                                        {{ $job->expectingArea?->job_type ?? 'Full Time' }}
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->professionalDetail?->current_salary))
                                <tr>
                                    <th>Salary</th>
                                    <td>
                                        Rs {{ number_format($job->professionalDetail?->current_salary ?? 0) }}
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->professionalDetail?->notice_period_days))
                                <tr>
                                    <th>Notice Period</th>
                                    <td>
                                        {{ $job->professionalDetail?->notice_period_days ?? 'N/A' }} Days
                                    </td>
                                </tr>
                            @endif

                        </tbody>

                    </table>

                    {{-- <div class="apply-btn2">
                        <a href="#" class="btn">Contact Candidate</a>
                    </div> --}}

                </div>



                <!-- Company / Candidate Info -->
                <div class="post-details3 mb-50">

                    <div class="small-section-tittle">
                        <h4>Contact Information</h4>
                    </div>

                    {{-- <span>{{ $job->name }}</span> --}}

                    <p>
                        {{ $job->professionalDetail?->about_current_role ?? '' }}
                    </p>

                    <table class="table table-borderless job_contact_table">
                        <tbody>
                            @if(!empty($job->email))
                                <tr>
                                    <th>Email</th>
                                    <td>
                                        <a href="mailto:{{ $job->email }}" rel="noopener noreferrer">{{ $job->email }}</a>
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->phone))
                                <tr>
                                    <th>Phone</th>
                                    <td>
                                        <a href="tel:{{ $job->phone }}" rel="noopener noreferrer">{{ $job->phone }}</a>
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->socialLinks?->facebook_link))
                                <tr>
                                    <th>Facebook</th>
                                    <td>
                                        <a href="{{ $job->socialLinks?->facebook_link }}" target="_blank" rel="noopener noreferrer">
                                            {{ $job->socialLinks?->facebook_link }}
                                        </a>
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->socialLinks?->linkedin_link))
                                <tr>
                                    <th>LinkedIn</th>
                                    <td>
                                        <a href="{{ $job->socialLinks?->linkedin_link }}" target="_blank" rel="noopener noreferrer">
                                            {{ $job->socialLinks?->linkedin_link }}
                                        </a>
                                    </td>
                                </tr>
                            @endif

                            @if(!empty($job->socialLinks?->github_link))
                                <tr>
                                    <th>GitHub</th>
                                    <td>
                                        <a href="{{ $job->socialLinks?->github_link }}" target="_blank" rel="noopener noreferrer">
                                            {{ $job->socialLinks?->github_link }}
                                        </a>
                                    </td>
                                </tr>
                            @endif

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="col-12 col-md-12 col-lg-12">
                <div class="small-section-tittle">
                    <h4>Past Employments</h4>
                </div>
                @if($job->pastEmployments && $job->pastEmployments->count())
                <div id="accordion">

                    @foreach($job->pastEmployments as $index => $employment)
                        <div class="card">

                            <div class="card-header">
                                <a class="card-link {{ $index != 0 ? 'collapsed' : '' }}"
                                data-toggle="collapse"
                                href="#collapse{{ $index }}">

                                    {{ $employment->company_name ?? 'Company' }}
                                    - {{ $employment->designation?->name ?? 'N/A' }}
                                </a>
                            </div>

                            <div id="collapse{{ $index }}"
                                class="collapse {{ $index == 0 ? 'show' : '' }}"
                                data-parent="#accordion">

                                <div class="card-body">

                                    <p><strong>Company:</strong> {{ $employment->company_name }}</p>

                                    {{-- <p><strong>Role:</strong> {{ $employment->role }}</p>

                                    <p><strong>Industry:</strong> {{ $employment->industry }}</p>

                                    <p><strong>Category:</strong> {{ $employment->employee_category }}</p> --}}
                                    <p>
                                        <strong>Industry:</strong>
                                        {{ $employment->industry?->name ?? 'N/A' }}
                                    </p>
                                    
                                    <p>
                                        <strong>Category:</strong>
                                        {{ $employment->category?->name ?? 'N/A' }}
                                    </p>
                                    
                                    <p>
                                        <strong>Role:</strong>
                                        {{ $employment->designation?->name ?? 'N/A' }}
                                    </p>

                                    <p>
                                        <strong>Duration:</strong>
                                    
                                        {{ \Carbon\Carbon::parse($employment->start_date)->format('d M, Y') }}
                                        -
                                        {{ $employment->end_date
                                            ? \Carbon\Carbon::parse($employment->end_date)->format('d M, Y')
                                            : 'Present' }}
                                    </p>

                                    <p><strong>About Role:</strong></p>
                                    <p>{{ $employment->about_role }}</p>

                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>
                @else
                    <p>No past employments found</p>
                @endif            
            </div>

        </div>
    </div>
</div>
<!-- job post company End -->





@endsection

@push('css')
  <style>
      .post-details3 {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }
        
        .job_contact_table {
            width: 100%;
            table-layout: fixed;
        }
        
        .job_contact_table th {
            width: 100px;
            vertical-align: top;
            white-space: nowrap;
        }
        
        .job_contact_table td {
            min-width: 0;
            vertical-align: top;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        
        .job_contact_table td a {
            display: block;
            width: 100%;
            max-width: 100%;
            color: inherit;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
  
      @media (max-width: 575px) {
        .post-details3 {
            padding: 25px 20px;
        }
    
        .job_contact_table tr {
            display: block;
            margin-bottom: 18px;
        }
    
        .job_contact_table th,
        .job_contact_table td {
            display: block;
            width: 100%;
            padding: 2px 0;
        }
    
        .job_contact_table th {
            margin-bottom: 4px;
        }
    }

    .job_contact_table{
        a{
            color: #000;
        }
    }
    #accordion{
        .card{
            .card-header{
                background-color: #8f50a2;
            }
        }
    }
    
    .single-job-items{
      .company-img-details{
          img{
              width: 150px;
          }
      }  
    } 
    .tag_cloud_widget{ 
        ul {
            padding-left: 0px;
            li {
                display: inline-block;
                a {
                    display: inline-block;
                    border: 1px solid #c3c3c3;
                    background: #e5e5e5;
                    padding: 4px 20px;
                    margin-bottom: 8px;
                    margin-right: 3px;
                    transition: all 0.3s ease 0s;
                    color: #888888;
                    font-size: 13px;

                    &:hover{
                        background: #8f50a2;
                        color: #fff !important;
                        -webkit-text-fill-color: #fff;
                        text-decoration: none;
                        -webkit-transition: 0.5s;
                        transition: 0.5s;
                    }
                }
            }
        }
    }
    .post-details3{
        ul{
            li{
                span{
                    a{
                        color: #8f50a2;
                    }
                }
            }
            li:last-child{
                margin-bottom: 0px;
            }
        }
    }
    img.img-fluid.login-logo {
    width: 120px !important;
    }

    .billing-title {
    color: rgb(81 72 17);
    text-transform: uppercase;
    }

    #carouselExampleAutoplaying {
    width: 400px;
    }

    .services-area2 .single-services {
    display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex;
    background-color: #6a0000;
    padding: 29px 20px 29px 80px;
    }

    .share-dropdown {
    position: relative;
    }

    .share-dropdown .dropdown-share-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px 0;
    display: none;
    min-width: 200px;
    z-index: 999;
    }

    .share-dropdown:hover .dropdown-share-menu {
    display: block;
    }

    .dropdown-share-menu .dropdown-item {
    display: flex;
    align-items: center;
    padding: 6px 15px;
    font-size: 14px;
    color: #333;
    white-space: nowrap;
    }

    .dropdown-share-menu .dropdown-item i {
    margin-right: 8px;
    font-size: 16px;
    }

    .border-btn.share-btn {
    border: 1px solid #ccc;
    padding: 8px 12px;
    /* border-radius: 4px;
    background: #f9f9f9;
    color: #333; */
    cursor: pointer;
    }

    .border-btn.share-btn:hover {
    background: #eee;
    }
  </style>
@endpush

@push('css')
  <style>

  </style>
@endpush