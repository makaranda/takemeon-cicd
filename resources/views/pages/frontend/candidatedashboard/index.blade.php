@extends('layouts.frontend')

@section('content')


<!-- Hero area Start-->
<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>User Information</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">User Information</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!--  Hero area End -->
<!-- Customer Dashboard  -->



<section class="login-section d-flex align-items-center mt-5 mb-5">
    <div class="container">
        <div class="row no-gutters shadow-lg rounded overflow-hidden bg-white">
            <div class="col-12 col-md-12 col-lg-12 {{ $errors->any() || session('success') ? 'pt-4 pl-4 pr-4' : '' }}">
                @if ($errors->any())
                    <div>
                        @foreach ($errors->all() as $error)
                        <div class="alert alert-danger d-block align-items-center mb-2" role="alert">
                            <div class="row">
                                <div class="col-12 col-md-2">
                                    <div><i class="fa fa-ban mr-2"></i>Error</div>
                                </div>
                                <div class="col-12 col-md-10 text-left">
                                    <p style="color: red;" class="mb-0">{{ $error }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success d-block align-items-center mb-0" role="alert">
                        <div class="row">
                            <div class="col-12 col-md-2">
                                <div><i class="fa fa-check-circle mr-2"></i>Success</div>
                            </div>
                            <div class="col-12 col-md-10 text-left">
                                <p style="color: green;" class="mb-0">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-12 col-12 mt-1 mb-1 pt-4 pr-4 pl-4">
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="profile-wrapper">
                                    @php
                                        if(optional($user->detail)->profile_img){
                                            $profileImg = optional($user->detail)->profile_img;
                                        }else{
                                            $profileImg = 'user_profile.png';
                                        }
                                          
                                    @endphp
                                    <img class="align-self-start mr-3 profile-pic" id="profilePreview" src="{{ asset('public/assets/frontend/candidates/' . $profileImg) }}" alt="{{ Auth::user()->name }}"/>

                                   <div class="profile-overlay">
                                        Click to Change
                                    </div>
                                </div> 
                                <input type="file" id="profileInput" accept="image/*" style="display:none;">   
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-9">
                        <div class="row">
                            <div class="col-md-12 col-12 mt-1 mb-1 pt-4 pr-4 pl-4">
                                <h5 class="candidate_name mb-0">{{ Auth::user()->name }}</h5>
                            </div>

                            <div class="col-md-12 col-12 mt-1 mb-1 pr-4 pl-4">
                                <p class="profile-progress-txt mb-0">Profile completeness</p>
                            </div>

                            <div class="col-md-12 col-12 mb-2 pr-4 pl-4">
                                <div class="progress mt-0">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">100%</div>
                                </div>
                            </div>  
                            
                            <div class="col-12 col-md-12 pr-4 pl-4 mt-2">
                                <div class="profile_message"></div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>           

            <div class="col-xl-12 col-md-12">
                <div class="candidate_info mb-35 pl-5 pr-5 pb-5 pt-3">
                    <div class="row d-flex align-items-start">

                        <!-- LEFT SIDE NAV -->
                        <div class="col-12 col-md-3 nav flex-column nav-pills" 
                            id="v-pills-tab" 
                            role="tablist" 
                            aria-orientation="vertical"> 

                            <a class="nav-link rounded-0 active"
                            id="personal-tab"
                            data-toggle="pill"
                            href="#personal"
                            role="tab">
                            Personal Details
                            </a>

                            <a class="nav-link rounded-0"
                            id="expecting-tab"
                            data-toggle="pill"
                            href="#expecting"
                            role="tab">
                            Expecting Area
                            </a>

                            <a class="nav-link rounded-0 {{ ($allow_menu == '' || $allow_menu == 1) ? 'd-none' : '' }}"
                            id="education-tab"
                            data-toggle="pill"
                            href="#education"
                            role="tab">
                            Education
                            </a>

                            <a class="nav-link rounded-0 {{ ($allow_menu == '' || $allow_menu == 1) ? 'd-none' : '' }}"
                            id="school-tab"
                            data-toggle="pill"
                            href="#school"
                            role="tab">
                            School Level
                            </a>

                            <a class="nav-link rounded-0 {{ ($allow_menu == '' || $allow_menu == 1) ? 'd-none' : '' }}"
                            id="professional-tab"
                            data-toggle="pill"
                            href="#professional"
                            role="tab">
                            Professional Details
                            </a>

                            <a class="nav-link rounded-0 {{ ($allow_menu == '' || $allow_menu == 1) ? 'd-none' : '' }}"
                            id="employment-tab"
                            data-toggle="pill"
                            href="#employment"
                            role="tab">
                            Past Employments
                            </a>

                            {{-- <a class="nav-link rounded-0 logout_btn"
                            id="logout"
                            data-toggle="pill"
                            href="#"
                            role="tab">
                            logout
                            </a> --}}

                            {{-- <h6 class="mt-3">
                                <span class="text-danger">* Required Fields</span> 
                            </h6> --}}

                        </div>

                        <!-- RIGHT SIDE CONTENT -->
                        <div class="col-12 col-md-9 tab-content" id="v-pills-tabContent">

                            <!-- PERSONAL DETAILS -->
                            <div class="tab-pane fade show active"
                                id="personal"
                                role="tabpanel">

                                <h4 class="mb-3">Personal Details</h4>
                                <p>Add your personal information here.</p>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <form action="{{ route('frontend.userprofiledetails.update',Auth::user()->id) }}" method="POST" id="profileUpdateForm">
                                            @csrf
                                            <div class="row">
                                            <div class="form-group col-12 col-md-6">
                                                <label>Full name <span class="text-danger font-weight-bold">*</span></label>
                                                <input type="text" placeholder="Enter full name" value="{{ old('full_name',Auth::user()->name) }}" name="full_name" class="form-control custom-input">
                                                <small class="text-danger error-text full_name_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-6">
                                                <label>Email Address <span class="text-danger font-weight-bold d-none">*</span></label>
                                                <input type="email" placeholder="Enter email address" value="{{ old('email',Auth::user()->email) }}" name="email" class="form-control custom-input">
                                                <small class="text-danger error-text email_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-4">
                                                <label>DOB <span class="text-danger font-weight-bold">*</span></label>
                                                <div class="input-group">
                                                    <input type="text"
                                                        name="dob"
                                                        id="dob"
                                                        class="form-control custom-input"
                                                        value="{{ old('dob', isset($user->detail->dob) ? \Carbon\Carbon::parse($user->detail->dob)->format('d M Y') : '') }}"
                                                        placeholder="Select DOB"
                                                        autocomplete="off">

                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-white">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <small class="text-danger error-text dob_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-4">
                                                <label>NIC <span class="text-danger font-weight-bold">*</span></label>
                                                <input type="text" placeholder="Enter NIC" value="{{ old('nic',$user->detail->nic) }}" name="nic" class="form-control custom-input"> 
                                                <small class="text-danger error-text nic_error"></small>
                                            </div>
                                            <div class="form-group select-form col-12 col-md-4">
                                                <label class="w-100">Sex <span class="text-danger font-weight-bold">*</span></label>
                                                <select id="sex" name="sex" class="form-control select">
                                                    @if(empty(optional($user->detail)->sex))
                                                        <option value="" > Sex </option>
                                                    @endif
                                                    <option value="male"
                                                        {{ old('sex', optional($user->detail)->sex) == 'male' ? 'selected' : '' }}>
                                                        Male
                                                    </option>

                                                    <option value="female"
                                                        {{ old('sex', optional($user->detail)->sex) == 'female' ? 'selected' : '' }}>
                                                        Female
                                                    </option>
                                                </select>
                                                <small class="text-danger error-text sex_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-12">
                                                <label>Address <span class="text-danger font-weight-bold">*</span></label>
                                                <input type="text" placeholder="Enter Address" value="{{ old('address',$user->detail->address) }}" name="address" class="form-control custom-input">
                                                <small class="text-danger error-text address_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-6">
                                                <label>Phone Number <span class="text-danger font-weight-bold d-none">*</span></label>
                                                <input type="number" placeholder="Enter Phone Number" value="{{ old('phone_number',Auth::user()->phone) }}" name="phone_number" class="form-control custom-input">
                                                <small class="text-danger error-text phone_number_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-6">
                                                <label>Phone Number (Home)</label>
                                                <input type="number" placeholder="Enter Phone Number" value="{{ old('phone_number2',$user->detail->phone) }}" name="phone_number2" class="form-control custom-input">
                                                <small class="text-danger error-text phone_number2_error"></small>
                                            </div>
                                            <div class="form-group select-form col-12 col-md-6">
                                               <label class="w-100">District <span class="text-danger font-weight-bold">*</span></label> 
                                                <select name="district" id="district" class="select">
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
                                            </div>
                                            <div class="form-group select-form col-12 col-md-6">
                                                <label class="w-100">City <span class="text-danger font-weight-bold">*</span></label> 
                                                <select name="district_cities" id="district_cities" class="select select2">
                                                    <option value="">Select City</option>
                                                </select>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <div class="container mt-4">
                                                    <div class="file-upload-wrapper">
                                                        <!-- Upload Box -->
                                                        <div class="upload-box text-center" id="uploadBox3">
                                                            <label for="profileCv" class="w-100 m-0" style="cursor:pointer;">
                                                                <div class="upload-content">
                                                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                                                    <h5>CV</h5>
                                                                    <p>Drag and drop files here</p>
                                                                </div>
                                                            </label>

                                                            <input type="file" id="profileCv" name="profileCv" accept=".pdf,.doc,.docx" hidden>

                                                        </div>
                                                        <!-- File Preview -->
                                                        <div id="filePreview3">
                                                        @if(optional($user->professionalDetail)->cv_file)
                                                            <div class="file-item file-upload-sec mt-2">
                                                                <div class="file-left">

                                                                    <a href="{{ asset('public/assets/frontend/candidates/cv/'.optional($user->professionalDetail)->cv_file) }}" target="_blank">
                                                                        <i class="fas fa-file-pdf fa-2x text-danger mr-2"></i>
                                                                    </a>

                                                                    <div class="file-info">
                                                                        <div class="file-name">
                                                                            <a class="text-dark" href="{{ asset('public/assets/frontend/candidates/cv/'.optional($user->professionalDetail)->cv_file) }}" target="_blank">
                                                                                View Uploaded CV
                                                                            </a>
                                                                        </div>

                                                                        <div class="file-size">
                                                                            {{ round(filesize(public_path('assets/frontend/candidates/cv/'.optional($user->professionalDetail)->cv_file))/1024,2) }} KB
                                                                        </div>

                                                                    </div>

                                                                </div>
                                                            </div>
                                                        @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <div class="container mt-4">
                                                    <div class="file-upload-wrapper">
                                                        <!-- Upload Box -->
                                                        <div class="upload-box text-center" id="uploadBox">
                                                            <label for="nicFront" class="w-100 m-0" style="cursor:pointer;">
                                                                <div class="upload-content">
                                                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                                                    <h5>NIC Front</h5>
                                                                    <p>Drag and drop files here</p>
                                                                </div>
                                                            </label>

                                                            <input type="file" id="nicFront" name="nicFront" accept="image/png, image/jpeg, image/jpg" hidden>

                                                        </div>
                                                        <!-- File Preview -->
                                                        <div id="filePreview">
                                                        @if(optional($user->professionalDetail)->nic_front)
                                                            <div class="file-item file-upload-sec mt-2">
                                                                <div class="file-left">

                                                                    <a href="{{ asset('public/assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_front) }}" target="_blank">
                                                                        <img src="{{ asset('public/assets/frontend/candidates/nic/'.$user->professionalDetail->nic_front) }}" class=""/>
                                                                    </a>

                                                                    <div class="file-info">
                                                                        <div class="file-name">
                                                                            <a class="text-dark" href="{{ asset('public/assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_front) }}" target="_blank">
                                                                                View Uploaded NIC Front
                                                                            </a>
                                                                        </div>

                                                                        <div class="file-size">
                                                                            {{ round(filesize(public_path('assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_front))/1024,2) }} KB
                                                                        </div>

                                                                    </div>

                                                                </div>
                                                            </div>
                                                        @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <div class="container mt-4">
                                                    <div class="file-upload-wrapper">
                                                        <!-- Upload Box -->
                                                        <div class="upload-box text-center" id="uploadBox2">
                                                            <label for="nicBack" class="w-100 m-0" style="cursor:pointer;">
                                                                <div class="upload-content">
                                                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                                                    <h5>NIC Back</h5>
                                                                    <p>Drag and drop files here</p>
                                                                </div>
                                                            </label>

                                                            <input type="file" id="nicBack" id="nicBack" accept="image/png, image/jpeg, image/jpg" hidden>

                                                        </div>
                                                        <!-- File Preview -->
                                            
                                                        <div id="filePreview2">
                                                        @if(optional($user->professionalDetail)->nic_back)
                                                            <div class="file-item file-upload-sec mt-2">
                                                                <div class="file-left">

                                                                    <a href="{{ asset('public/assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_back) }}" target="_blank">
                                                                        <img src="{{ asset('public/assets/frontend/candidates/nic/'.$user->professionalDetail->nic_back) }}" class=""/>
                                                                    </a>

                                                                    <div class="file-info">
                                                                        <div class="file-name">
                                                                            <a class="text-dark" href="{{ asset('public/assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_back) }}" target="_blank">
                                                                                View Uploaded NIC Back
                                                                            </a>
                                                                        </div>

                                                                        <div class="file-size">
                                                                            {{ round(filesize(public_path('assets/frontend/candidates/nic/'.optional($user->professionalDetail)->nic_back))/1024,2) }} KB
                                                                        </div>

                                                                    </div>

                                                                </div>
                                                            </div>
                                                        @endif
                                                       </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-12"></div>

                                            {{-- <div class="form-group col-12 col-md-12">
                                                <div class="mb-3 text-danger">Need to change password then click this</div>
                                                <input type="checkbox" name="update_credentials" data-toggle="toggle" data-size="sm" data-on="Yes" data-off="No" data-toggle="toggle" id="checkToggle" data-size="sm">
                                            </div> --}}

                                            {{-- <div class="form-group col-12 col-md-6 d-none checkForm">
                                                <label>Username</label> --}}
                                                {{-- <input type="hidden" placeholder="Enter Username" value="{{ old('username',Auth::user()->username) }}" name="username" class="form-control custom-input"> --}}
                                                {{-- <small class="text-danger error-text username_error"></small>
                                            </div> --}}
                                            {{-- <div class="form-group col-12 col-md-6 d-none checkForm"></div> --}}
                                            {{-- <div class="form-group col-12 col-md-6 d-none checkForm">
                                                <label>New Password</label>
                                                <input type="password" placeholder="Enter New Password" name="password" class="form-control custom-input">
                                                <small class="text-danger error-text password_error"></small>
                                            </div>
                                            <div class="form-group col-12 col-md-6 d-none checkForm">
                                                <label>Confirm Password</label>
                                                <input type="password" placeholder="Confirm Password" name="confirm_password" class="form-control custom-input">
                                                <small class="text-danger error-text confirm_password_error"></small>
                                            </div> --}}

                                            </div>
                                    </div>
                                </div>

                                <h4 class="mb-3">Social Links</h4>
                                {{-- <p>Add your Social Links to here.</p> --}}

                                <div class="row">
                                    <div class="form-group col-12 col-md-12">
                                        <label>Facebook Link</label>
                                        <input type="text" placeholder="Enter Facebook Link" value="{{ old('facebook_link',optional($user->socialLinks)->facebook_link) }}" name="facebook_link" class="form-control custom-input">
                                        <small class="text-danger error-text facebook_link_error"></small>
                                    </div>
                                    <div class="form-group col-12 col-md-12">
                                        <label>LinkedIn Link</label>
                                        <input type="text" placeholder="Enter LinkedIn Link" value="{{ old('linkedin_link',optional($user->socialLinks)->linkedin_link) }}" name="linkedin_link" class="form-control custom-input">
                                        <small class="text-danger error-text linkedin_link_error"></small>
                                    </div>
                                    <div class="form-group col-12 col-md-12">
                                        <label>Github Link</label>
                                        <input type="text" placeholder="Enter Github Link" value="{{ old('github_link',optional($user->socialLinks)->github_link) }}" name="github_link" class="form-control custom-input">
                                        <small class="text-danger error-text github_link_error"></small>
                                    </div>
                                    <div class="form-group col-12 col-md-12 text-right mt-3">
                                        <button type="submit" class="btn btn-login mb-3" id="updateProfileBtn">Update Profile</button>
                                        <a data-toggle="pill" href="#expecting" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a>
                                    </div>
                                        </form>
                                </div>

                            </div>


                            <!-- EXPECTING AREA -->
                            <div class="tab-pane fade"
                                id="expecting"
                                role="tabpanel">

                                <h4 class="mb-3">Expecting Area</h4>
                                <p>Add your preferred job locations and salary expectations.</p>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <form action="{{ route('frontend.userexpectingdetails.update',Auth::user()->id) }}" method="POST" id="expectingUpdateForm">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Job Industry <span class="text-danger font-weight-bold">*</span></label>
                                                            <select class="select2" name="job_industry" id="job_industry">
                                                                <option value="">Select Industry</option>
                                                                @if($emp_industries)
                                                                    @foreach ($emp_industries as $industry)
                                                                        <option value="{{ $industry->slug }}" {{ old('job_industry', optional($user->expectingArea)->job_industry) == $industry->slug ? 'selected' : '' }}> {{ $industry->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text job_industry_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Job Type <span class="text-danger font-weight-bold">*</span></label>
                                                            <select class="select2" name="job_type" id="job_type">
                                                                <option value="">Select Job Type</option>
                                                                @if($emp_main_categories)
                                                                    @foreach ($emp_main_categories as $job_type)
                                                                        <option value="{{ $job_type->slug }}" {{ old('job_type', optional($user->expectingArea)->job_type) == $job_type->slug ? 'selected' : '' }}> {{ $job_type->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text job_type_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Job Role <span class="text-danger font-weight-bold">*</span></label>
                                                            <select class="select2" name="job_role" id="job_role">
                                                                <option value="">Select Job Role</option>
                                                                @if($emp_sub_categories)
                                                                    @foreach ($emp_sub_categories as $job_role)
                                                                        <option value="{{ $job_role->slug }}" {{ old('job_role', optional($user->expectingArea)->job_role) == $job_role->slug ? 'selected' : '' }}> {{ $job_role->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text job_role_error"></small>
                                                        </div>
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
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <input type="hidden" name="designation" value="">
                                                            <label>Expected Salary <span class="text-danger font-weight-bold">*</span></label>
                                                            <select name="expected_salary" id="expected_salary" class="select2">
                                                                <option value="">Select Expected Salary</option>

                                                                @foreach($salaries as $value => $label)
                                                                    <option value="{{ $value }}"
                                                                        {{ old('expected_salary', optional($user->expectingArea)->expected_salary) == $value ? 'selected' : '' }}>
                                                                        {{ $label }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <small class="text-danger error-text expected_salary_error"></small>
                                                            {{-- <label>Designation <span class="text-danger font-weight-bold">*</span></label>
                                                            <select class="" name="designation" id="designation">
                                                                <option value="">Select Designation</option>
                                                                @if($emp_designations)
                                                                    @foreach ($emp_designations as $designation)
                                                                        <option value="{{ $designation->slug }}" {{ old('designation', optional($user->expectingArea)->designation) == $designation->slug ? 'selected' : '' }}> {{ $designation->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text username_error"></small> --}}
                                                        </div>
                                                        <div class="form-group col-12 col-md-12 text-right mt-3">
                                                            <button type="submit" class="btn btn-login mb-3" id="updateExpectingBtn">Update Now</button>
                                                            <a data-toggle="pill" href="#education" role="tab" class="btn head-btn2 mb-3 next-tab {{ ($allow_menu == '' || $allow_menu == 1) ? 'd-none' : '' }}" id="">Next</a>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                                                            
                                                            
                            <!-- EDUCATION -->
                            <div class="tab-pane fade"
                                id="education"
                                role="tabpanel">

                                {{-- <h4 class="mb-3">Education</h4>
                                <p>Add university or diploma information.</p> --}}
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        {{-- <div class="row">
                                            <div class="col-12 col-md-12">
                                                <form action="{{ route('frontend.usereducation.update',Auth::user()->id) }}" method="POST" id="educationUpdateForm">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Highest Education Level</label>
                                                            <input type="text" placeholder="Highest Education Level" value="{{ old('highest_education_level',optional($user->UserEducation)->highest_education_level) }}" name="highest_education_level" class="form-control custom-input">
                                                            <small class="text-danger error-text highest_education_level_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Educational Specialization</label>
                                                            <input type="text" placeholder="Educational Specialization" value="{{ old('educational_specialization',optional($user->UserEducation)->educational_specialization) }}" name="educational_specialization" class="form-control custom-input">
                                                            <small class="text-danger error-text educational_specialization_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Institute / University</label>
                                                            <input type="text" placeholder="Institute / University" value="{{ old('institute_university',optional($user->UserEducation)->institute_university) }}" name="institute_university" class="form-control custom-input">
                                                            <small class="text-danger error-text institute_university_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-12 text-right mt-3">
                                                            <button type="submit" class="btn btn-login mb-3" id="updateEducationBtn">Update Now</button>
                                                            <a data-toggle="pill" href="#school" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            
                                        </div> --}}
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <h4 class="mb-3">Education</h4>
                                                <p>Add university or diploma information.</p>
                                            </div>
                                            <div class="col-12 col-md-6 align-content-center text-center">
                                                <button type="button" class="add_user_education cursor-pointer" data-id="{{ Auth::user()->id }}"><i class="fa fa-plus-circle"></i> Add User Education</button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-12" id="fetch_user_education">
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <!-- SCHOOL LEVEL -->
                            <div class="tab-pane fade"
                                id="school"
                                role="tabpanel">

                                <h4 class="mb-3">School Level</h4>
                                <p>Add O/L, A/L or other school details.</p>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <form action="{{ route('frontend.userschoollevel.update',Auth::user()->id) }}" method="POST" id="schoolUpdateForm">
                                                    @csrf
                                                    <div class="row">
                                                        
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Specialization/ Stream</label>
                                                            <select name="specialization" id="specialization" class="form-control select2">
                                                                <option value="">Select Stream</option>

                                                                <option value="maths"
                                                                    {{ old('specialization', optional($user->schoolLevel)->specialization) == 'maths' ? 'selected' : '' }}>
                                                                    Physical Science (Maths)
                                                                </option>

                                                                <option value="biology"
                                                                    {{ old('specialization', optional($user->schoolLevel)->specialization) == 'biology' ? 'selected' : '' }}>
                                                                    Biological Science (Bio)
                                                                </option>

                                                                <option value="commerce"
                                                                    {{ old('specialization', optional($user->schoolLevel)->specialization) == 'commerce' ? 'selected' : '' }}>
                                                                    Commerce
                                                                </option>

                                                                <option value="technology"
                                                                    {{ old('specialization', optional($user->schoolLevel)->specialization) == 'technology' ? 'selected' : '' }}>
                                                                    Technology
                                                                </option>

                                                                <option value="art"
                                                                    {{ old('specialization', optional($user->schoolLevel)->specialization) == 'art' ? 'selected' : '' }}>
                                                                    Art
                                                                </option>
                                                            </select>
                                                        </div>    
                                                        <div class="form-group col-12 col-md-6"></div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>GCE O/L School</label>
                                                            <input type="text" placeholder="Enter GCE O/L School" value="{{ old('ol_school',optional($user->schoolLevel)->ol_school) }}" name="ol_school" class="form-control custom-input">
                                                            <small class="text-danger error-text ol_school_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>GCE O/L Year</label>
                                                            <div class="input-group">
                                                                <input type="text"
                                                                    name="ol_year"
                                                                    id="ol_year"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('ol_year', optional($user->schoolLevel)->ol_year) }}"
                                                                    placeholder="Select GCE O/L Year"
                                                                    autocomplete="off">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-calendar"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <small class="text-danger error-text ol_year_error"></small>
                                                        </div>

                                                        <div class="form-group col-12 col-md-6">
                                                            <label>GCE A/L School</label>
                                                            <input type="text" placeholder="Enter GCE A/L School" value="{{ old('al_school',optional($user->schoolLevel)->al_school) }}" name="al_school" class="form-control custom-input">
                                                            <small class="text-danger error-text al_school_error"></small>
                                                        </div>
                                                        
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>GCE A/L Year</label>
                                                            <div class="input-group">
                                                                <input type="text"
                                                                    name="al_year"
                                                                    id="al_year"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('al_year', optional($user->schoolLevel)->al_year) }}"
                                                                    placeholder="Select GCE A/L Year"
                                                                    autocomplete="off">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-calendar"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <small class="text-danger error-text al_year_error"></small>
                                                        </div>
                                                        
                                                        <div class="form-group col-12 col-md-12 text-right mt-3">
                                                            <button type="submit" class="btn btn-login mb-3" id="updateSchoolBtn">Update Now</button>
                                                            <a data-toggle="pill" href="#professional" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <!-- PROFESSIONAL DETAILS -->
                            <div class="tab-pane fade"
                                id="professional"
                                role="tabpanel">

                                <h4 class="mb-3">Professional Details</h4>
                                <p>Add skills, certifications and experience summary.</p>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <form action="{{ route('frontend.userprofessional.update',Auth::user()->id) }}" method="POST" id="professionalUpdateForm">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Total Years Experience <span class="text-danger font-weight-bold">*</span></label>
                                                            <input type="number" min="0" max="35" placeholder="Enter Total Years Experience" value="{{ old('total_years_experience',optional($user->professionalDetail)->total_years_experience) }}" name="total_years_experience" class="form-control custom-input">
                                                            <small class="text-danger error-text total_years_experience_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-12">
                                                            <label>Skills Summary <span class="text-danger font-weight-bold">*</span></label>
                                                            <input type="text"
                                                                id="skills_summary"
                                                                name="skills_summary"
                                                                class="form-control custom-input"
                                                                placeholder="Enter Skills Summary"
                                                                value="{{ old('skills_summary', 
                                                                    optional($user->professionalDetail)->skills_summary 
                                                                    ? collect(explode(',', optional($user->professionalDetail)->skills_summary))
                                                                        ->map(fn($item) => ['value' => $item])
                                                                        ->toJson()
                                                                    : ''
                                                                ) }}">
                                                            <label><span class="font-weight-bold text-danger"><small>Use this format : information,technology</small></span></label>
                                                            <small class="text-danger error-text skills_summary_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-12">
                                                            <label>About yourself <span class="text-danger font-weight-bold">*</span></label>
                                                            <textarea rows="4" placeholder="Enter About yourself"  name="about_yourself" class="form-control custom-input">{{ old('about_yourself',optional($user->professionalDetail)->about_yourself) }}</textarea>
                                                            <small class="text-danger error-text about_yourself_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Current Employer</label>
                                                            <input type="text" placeholder="Enter Current Employer" value="{{ old('current_employer',optional($user->professionalDetail)->current_employer) }}" name="current_employer" class="form-control custom-input">
                                                            <small class="text-danger error-text current_employer_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Current Industry</label>
                                                            <select class="select2" name="current_industry" id="current_industry">
                                                                <option value="">Current Industry</option>
                                                                @if($emp_industries)
                                                                    @foreach ($emp_industries as $industry)
                                                                        <option value="{{ $industry->slug }}" {{ old('current_industry', optional($user->professionalDetail)->current_industry) == $industry->slug ? 'selected' : '' }}> {{ $industry->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text current_industry_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Job Type</label>
                                                            <select class="select2" name="current_business_function" id="current_business_function">
                                                                <option value="">Job Type</option>
                                                                @if($emp_main_categories)
                                                                    @foreach ($emp_main_categories as $job_type)
                                                                        <option value="{{ $job_type->slug }}" {{ old('current_business_function', optional($user->professionalDetail)->current_business_function) == $job_type->slug ? 'selected' : '' }}> {{ $job_type->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text current_business_function_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Role / Designation <span class="text-danger font-weight-bold">*</span></label>
                                                             <select class="select2" name="designation" id="role_designation">
                                                                <option value="">Role / Designation</option>
                                                                @if($emp_designations)
                                                                    @foreach ($emp_designations as $designation)
                                                                        <option value="{{ $designation->slug }}" {{ old('designation', optional($user->professionalDetail)->designation) == $designation->slug ? 'selected' : '' }}> {{ $designation->name }} </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            <small class="text-danger error-text designation_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Started in</label>

                                                            <div class="input-group">
                                                                <input type="text"
                                                                    name="started_in"
                                                                    id="started_in"
                                                                    class="form-control custom-input"
                                                                    value="{{ old('started_in', optional($user->professionalDetail)->started_in) }}"
                                                                    placeholder="Select start date"
                                                                    autocomplete="off">

                                                                <div class="input-group-append">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-calendar"></i>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <small class="text-danger error-text started_in_error"></small>
                                                        </div>
                                                        <div class="select-form form-group col-12 col-md-6">
                                                            <label>Notice period (in days) <span class="text-danger font-weight-bold">*</span></label>

                                                            <select class="form-control custom-input select2" name="notice_period_days" id="notice_period_days">
                                                                <option value="">Select Notice Period</option>
                                                                <option value="0" {{ old('notice_period_days', optional($user->professionalDetail)->notice_period_days) == 0 ? 'selected' : '' }}>Immediately</option>
                                                                <option value="15" {{ old('notice_period_days', optional($user->professionalDetail)->notice_period_days) == 15 ? 'selected' : '' }}>15 Days</option>
                                                                <option value="30" {{ old('notice_period_days', optional($user->professionalDetail)->notice_period_days) == 30 ? 'selected' : '' }}>1 Month</option>
                                                                <option value="60" {{ old('notice_period_days', optional($user->professionalDetail)->notice_period_days) == 60 ? 'selected' : '' }}>2 Months</option>
                                                                <option value="90" {{ old('notice_period_days', optional($user->professionalDetail)->notice_period_days) == 90 ? 'selected' : '' }}>3 Months</option>
                                                            </select>

                                                            <small class="text-danger error-text notice_period_days_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-12">
                                                            <label>About the current role</label>
                                                            <textarea rows="4" placeholder="Enter About the current role"  name="about_current_role" class="form-control custom-input">{{ old('about_current_role',optional($user->professionalDetail)->about_current_role) }}</textarea>
                                                            <small class="text-danger error-text about_current_role_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-6">
                                                            <label>Current salary (per month) (Rs) <span class="text-danger font-weight-bold">*</span></label>
                                                            <input type="number" min="0" max="1500000" placeholder="Enter Current salary (per month) (Rs)" value="{{ old('current_salary',optional($user->professionalDetail)->current_salary) }}" name="current_salary" class="form-control custom-input">
                                                            <small class="text-danger error-text current_salary_error"></small>
                                                        </div>
                                                        <div class="form-group col-12 col-md-12 text-right mt-3">
                                                            <button type="submit" class="btn btn-login mb-3" id="updateProfessionalBtn">Update Now</button>
                                                            <a data-toggle="pill" href="#employment" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <!-- PAST EMPLOYMENTS -->
                            <div class="tab-pane fade"
                                id="employment"
                                role="tabpanel">
                                <div class="row">

                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <h4 class="mb-3">Past Employments</h4>
                                        <p>Add previous job history here.</p>
                                    </div>
                                    <div class="col-12 col-md-6 align-content-center text-center">
                                        <button type="button" class="add_past_employment cursor-pointer" data-id="{{ Auth::user()->id }}"><i class="fa fa-plus-circle"></i> Add past employment</button>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-12 col-md-12" id="fetch_past_employment">
                                        
                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane fade"
                                id="settings"
                                role="tabpanel">

                                <h4 class="mb-3">Settings</h4>
                                <p>Change user Settings</p>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <form action="{{ route('frontend.setting.update',Auth::user()->id) }}" method="POST" id="settingUpdateForm">
                                                     @csrf
                                                <div class="form-group col-12 col-md-6 d-none checkForm">
                                                    <label>New Password</label>
                                                    <input type="password" placeholder="Enter New Password" id="password"  name="password" class="form-control custom-input">
                                                    <small class="text-danger error-text password_error"></small>
                                                </div>
                                                <div class="form-group col-12 col-md-6 d-none checkForm">
                                                    <label>Confirm Password</label>
                                                    <input type="password" placeholder="Confirm Password" id="confirm_password" name="confirm_password" class="form-control custom-input">
                                                    <small class="text-danger error-text confirm_password_error"></small>
                                                </div>
                                                <div class="form-group col-12 col-md-6">
                                                    <button type="submit" class="btn btn-login mb-3" id="updateSettingBtn">Update Now</button>
                                                    {{-- <a data-toggle="pill" href="#personal" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a>
                                                    <a data-toggle="pill" href="#professional" role="tab" class="btn head-btn2 mb-3 next-tab" id="">Next</a> --}} 
                                                </div>
                                                </form>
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
</section>    

<!--/ Customer Dashboard  -->

@endsection

@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
   


    <style>
        tags.tagify.form-control.custom-input {
            height: auto !important;
        }
        .toggle.btn.btn-primary.btn-sm {
            border: 1px solid #000;
        }
        .toggle.btn.btn-sm.btn-light.off{
           border: 1px solid #000; 
        }

        #v-pills-tabContent {
            border-top: 1px solid #ad8bb7;
            padding-top: 14px;
        }
        .select2-container--default .select2-selection--single {
            background-color: #fff;
            border: 1px solid #aaa;
            border-radius: 4px;
            height: 35px;
        }
        .add_past_employment,.add_user_education{
            color:#421c4e;
            border: none;
            background: #fff;
            &:hover{
                color:#8f50a2;
                border: none;
                background: #fff;
            }
        }
        .past_emp_details{
            .past_emp_row{
                padding:8px;
                box-shadow:0px 3px 10px 2px #ddd;
                &:hover{
                   box-shadow:0px 3px 15px 5px #ddd; 
                }
                .head-text-past-emp {
                    color: #707676;
                }
                .sub-text-past-emp {
                    color: #afb7ad;
                }
                .right-arrow i {
                    color: #afb7ad;
                    font-size: 35px;
                }
            }
        }
        .profile-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
            img {
                width: 235px;
                height: auto;
                /* border-radius: 50%; */
                object-fit: cover;
                transition: 0.3s;
            }
            .profile-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 235px;
                height: 100%;
                /* border-radius: 50%; */
                background: rgba(0,0,0,0.6);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: 0.3s;
                font-size: 14px;
                font-weight: 600;
            }
            &:hover{
                .profile-overlay {
                    opacity: 1;
                }
            }
        }

        .candidate_info{
            .nav{
                .nav-link{
                    color: #635c5c;
                    &:hover{
                        background-color: #d3a7e0;
                        border-radius: 20px !important;
                    }
                }
                .nav-link.active{
                    color: #ffffff;
                    background-color: #8f50a2;
                    border-radius: 20px !important;
                }
            }
        }

        .past_emp_details111 {
            padding: 10px;
            box-shadow: 0px 2px 10px #cccc;
            margin-top: 7px;
        }

        .p_star .placeholder{
            background-color: transparent !important;
        }

        img.img-fluid.login-logo{
            width: 120px !important;
        }
        .billing-title {
            color: rgb(81 72 17);
            text-transform: uppercase;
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
                border: 2px solid #e6b127;
                padding: 24px 20px;
                display: inline-block;
                height: 100%;
                vertical-align: top;
            }
        }
        @media (max-width: 2040px) {
            .about_description{
                p{
                    width: 49%;
                    height: 260px;
                }
            }
        }

        @media (max-width: 1440px) {
            .about_description{
                p{
                    width: 49%;
                    height: 350px;
                }
            }
        }

        @media (max-width: 720px) {
            .about_description{
                p{
                    width: 100%;
                    height: auto;
                }
            }
        }

        @media (max-width: 540px) {
            .about_description{
                p{
                    width: 100%;
                    height: auto;
                }
            }
        }

        @media (max-width: 200px) {
            .about_description{
                p{
                    width: 100%;
                    height: auto;
                }
            }
        }

        .btn4{
            padding: 15px 20px;
            background-color: #ababab;
            border: 1px solid #706f6f;
        }

        .btn5 {
            padding: 15px 20px;
            background-color: #930000;
            border: 1px solid #460000;
        }

        .profile_details{
            .logout_btn {
                background-color: red;
                color: #fff !important;
                text-transform: capitalize;
                cursor: pointer;
                display: inline-block;
                font-size: 14px;
                font-weight: 500;
                letter-spacing: 1px;
                line-height: 0;
                /* padding: 27px 44px; */
                padding: 22px 30px;
                border-radius: 0px;
                cursor: pointer;
                transition: color 0.4s linear;
                position: relative;
                z-index: 1;
                border: 0;
                overflow: hidden;
                margin: 0;
                border-radius: 30px;
                &:hover{
                background-color: #460000;     
                }
            }
        }

        .select-form {
            .nice-select{
                display: none;
            }
            .select2-container{
                .selection{
                    .select2-selection--single {
                        .select2-selection__rendered{
                            align-content: center;
                        }
                        .select2-selection__arrow{
                        }
                    }
                }
            }
        }

        .file-upload-wrapper {
            .upload-box {
                border: 2px dashed #ccc;
                border-radius: 8px;
                padding: 40px;
                cursor: pointer;
                transition: 0.3s;
                background: #f9f9f9;

                &:hover {
                    background: #f1f1f1;
                    border-color: #007bff;
                }

                &.dragover {
                    background: #e9f5ff;
                    border-color: #007bff;
                }

                .upload-icon {
                    font-size: 40px;
                    color: #aaa;
                    margin-bottom: 10px;
                }

                h5 {
                    font-weight: 600;
                }

                p {
                    color: #888;
                    margin-bottom: 0;
                }
            }

            #filePreview,#filePreview2 ,#filePreview3{
                margin-top: 15px;

                .file-item {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    background: #eef1f7;
                    padding: 10px 15px;
                    border-radius: 6px;
                    margin-bottom: 10px;

                    .file-left {
                        display: flex;
                        align-items: center;

                        img {
                            width: 40px;
                            height: 40px;
                            object-fit: cover;
                            border-radius: 4px;
                            margin-right: 10px;
                        }

                        .file-info {
                            font-size: 14px;

                            .file-name {
                                font-weight: 500;
                            }

                            .file-size {
                                font-size: 12px;
                                color: #666;
                            }
                        }
                    }

                    .remove-btn {
                        color: #dc3545;
                        cursor: pointer;
                    }
                }
            }
        }
        .file-upload-sec {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #eef1f7;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 10px;

            .file-left {
                display: flex;
                align-items: center;

                img {
                    width: 40px;
                    height: 40px;
                    object-fit: cover;
                    border-radius: 4px;
                    margin-right: 10px;
                }

                .file-info {
                    font-size: 14px;

                    .file-name {
                        font-weight: 500;
                    }

                    .file-size {
                        font-size: 12px;
                        color: #666;
                    }
                }
            }

            .remove-btn {
                color: #dc3545;
                cursor: pointer;
            }
        }

        .tagify__tag>div>[contenteditable]{
            max-width: 100% !important;
        }
        .tagify__input:last-child {
            flex-grow: 1;
            min-width: 100% !important;
        }
        /* Fix tag alignment when editing */
        .tagify__tag {
            display: inline-flex !important;
            align-items: center;
        }

        /* Fix text position inside tag */
        .tagify__tag > div {
            display: flex;
            align-items: center;
        }

        /* Fix edit input alignment */
        .tagify__tag--editing {
            padding: 0 !important;
        }

        .tagify__tag--editing .tagify__tag-text {
            display: inline-block;
            vertical-align: middle;
        }
        
        .company_bank_account_details{
            background-color: #c57bdf !important;
            tr{
                th{
                    padding: 4px 18px;
                    align-self: center;
                }
                td{
                    padding: 4px 18px;
                    align-self: center;
                }
            }
        }
        
    </style>

    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">

     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">

@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <!-- Tagify JS -->
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var input = document.querySelector('#skills_summary');

            new Tagify(input, {
                delimiters: ",",   
                trim: true,
                duplicates: false,
                maxTags: 20,
                dropdown: {
                    enabled: 0
                }
            });
        });
    </script>

    <script>

        $(document).ready(function () {


            // ─── SELECT2: Initialize all by ID (ONE time only) ───────────────
            function initAllSelect2() {
                $('#current_industry').select2({ placeholder: "Current Industry", allowClear: true, width: '100%' });
                $('#job_industry').select2({ placeholder: "Job Industry", allowClear: true, width: '100%' });
                $('#role_designation').select2({ placeholder: "Select Designation", allowClear: true, width: '100%' });
                $('#notice_period_days').select2({ placeholder: "Select Notice Period", allowClear: true, width: '100%' });
                $('#expected_salary').select2({ placeholder: "Select Expected Salary", allowClear: true, width: '100%' });
                $('#job_role').select2({ placeholder: "Select Job Role", allowClear: true, width: '100%' });
                $('#specialization').select2({ placeholder: "Select Specialization / Stream", allowClear: true, width: '100%' });
                $('#current_business_function').select2({ placeholder: "Job Type", allowClear: true, width: '100%' });
                $('#job_type').select2({ placeholder: "Select Job Type", allowClear: true, width: '100%' });
                $('#district').select2({ placeholder: "Select District", allowClear: true, width: '100%' });
                $('#sex').select2({ placeholder: "Sex", allowClear: true, width: '100%' });
                $('#district_cities').select2({ placeholder: "Select District City", allowClear: true, width: '100%' });
                $('#designation_id').select2({ width: '100%' });
                $('#category_id').select2({ width: '100%' });
                $('#industry_id').select2({ width: '100%' });
            }

            // ─── Destroy only specific outside selects ────────────────────────
            function destroyAllPageSelect2() {
                ['#current_industry','#job_industry','#role_designation','#notice_period_days',
                '#expected_salary','#job_role','#specialization','#current_business_function',
                '#job_type','#district','#sex','#district_cities','#designation_id',
                '#category_id','#industry_id'].forEach(function(id) {
                    let el = $(id);
                    if (el.length && el.hasClass('select2-hidden-accessible')) {
                        el.select2('destroy');
                    }
                });
            }

            // ─── Init select2 inside modal only ──────────────────────────────
            function initModalSelect2() {
                $('#formModel').find('select.select2:not(.select2-hidden-accessible)').each(function () {
                    $(this).select2({
                        dropdownParent: $('#formModel'),
                        width: '100%',
                        allowClear: true
                    });
                });
            }

            function destroyModalSelect2() {
                $('#formModel').find('select.select2-hidden-accessible').each(function () {
                    $(this).select2('destroy');
                });
            }

            // ─── Page load: init outside selects ONCE ────────────────────────
            initAllSelect2();

            // ─── Modal events ─────────────────────────────────────────────────
            // NOTE: modal shown.bs.modal for datepickers etc is handled per-action below
            // This handles the general case only
            $('#formModel').on('show.bs.modal', function () {
                destroyModalSelect2();
            });

            $('#formModel').on('shown.bs.modal', function () {
                initModalSelect2();
            });

            $('#formModel').on('hidden.bs.modal', function () {
                destroyModalSelect2();
                // Re-init outside selects in case they were affected
                destroyAllPageSelect2();
                initAllSelect2();
            });
            // $('#current_industry').select2({
            //     placeholder: "Current Industry",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#job_industry').select2({
            //     placeholder: "Job Industry",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#role_designation').select2({
            //     placeholder: "Select Designation",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#notice_period_days').select2({
            //     placeholder: "Select Notice Period",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#designation').select2({
            //     placeholder: "Select Designation",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#expected_salary').select2({
            //     placeholder: "Select Expected Salary",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#job_role').select2({
            //     placeholder: "Select Job Role",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#specialization').select2({
            //     placeholder: "Select Specialization / Stream",
            //     allowClear: true,
            //     width: '100%'
            // });
            

            // $('#current_business_function').select2({
            //     placeholder: "Job Type",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#job_type').select2({
            //     placeholder: "Select Job Type",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#district').select2({
            //     placeholder: "Select District",
            //     allowClear: true,
            //     width: '100%'
            // });

            // $('#sex').select2({
            //     placeholder: "Sex",
            //     allowClear: true,
            //     // width: '100%'
            // });

            // $('#district_cities').select2({
            //     placeholder: "Select District City",
            //     allowClear: true,
            //     width: '100%'
            // });

            $('.next-tab').on('click', function(e){
                e.preventDefault();

                var target = $(this).attr('href');

                $('#v-pills-tab a[href="'+target+'"]').tab('show');
                $('html, body').animate({
                    scrollTop: 200
                }, 500);
            });

            $('.next-tab').on('click', function(e){
                e.preventDefault();

                var target = $(this).attr('href');

                $('#v-pills-tab a[href="'+target+'"]').tab('show');
                $('html, body').animate({
                    scrollTop: 200
                }, 500);
            });

            
 //destroyAllSelect2();
 //initSelect2();

// function destroyAllSelect2() {

//     // Remove select2 containers
//     $('.select2-container').remove();

//     // Reset all selects
//     $('select').each(function () {
//         $(this)
//             .removeClass('select2-hidden-accessible')
//             .removeAttr('data-select2-id')
//             .removeAttr('aria-hidden')
//             .removeAttr('tabindex');
//     });

// }

// function initSelect2(scope = document) {
//     $(scope).find('.select2').each(function () {

//         $(this).select2({
//             width: '100%'
//         });

//     });
// }

// $('#formModel').on('shown.bs.modal', function () {
//      destroyAllSelect2();
//      initSelect2();

// });

// $('#formModel').on('hidden.bs.modal', function () {
//     destroyAllSelect2();
//     initSelect2();

// });

           

            function initUploader(uploadBoxId, inputId, previewId, type) {

                let uploadBox = $(uploadBoxId);
                let input = $(inputId);
                let preview = $(previewId);

                // uploadBox.on('click', function () {
                //     input[0].click();
                // });
                uploadBox.on('click', function (e) {
                    e.stopPropagation();
                    if (!input.is(':focus')) {
                        input.trigger('click');
                    }
                });

                // input.on('change', function () {
                //     handleFiles(this.files, preview, input, type);
                // });
                input.on('change', function () {
                    if (this.files.length > 0) {
                        handleFiles(this.files, preview, input, type);
                    }
                });

                uploadBox.on('dragover', function (e) {
                    e.preventDefault();
                    uploadBox.addClass('dragover');
                });

                uploadBox.on('dragleave', function () {
                    uploadBox.removeClass('dragover');
                });

                uploadBox.on('drop', function (e) {
                    e.preventDefault();
                    uploadBox.removeClass('dragover');

                    let files = e.originalEvent.dataTransfer.files;
                    input[0].files = files;

                    handleFiles(files, preview, input, type);
                });
            }

            function handleFiles(files, preview, input, type) {

                preview.html('');

                $.each(files, function (i, file) {

                    let fileType = file.type;
                    let fileName = file.name;
                    let fileSize = (file.size / 1024).toFixed(2);

                    // VALIDATION
                    if (type === 'image') {
                        if (!fileType.match('image/jpeg') && !fileType.match('image/png')) {
                            alert('Only JPG, JPEG, PNG files allowed');
                            input.val('');
                            return false;
                        }
                    }

                    if (type === 'cv') {
                        let ext = fileName.split('.').pop().toLowerCase();
                        if (!['pdf', 'doc', 'docx'].includes(ext)) {
                            alert('Only PDF, DOC, DOCX files allowed');
                            input.val('');
                            return false;
                        }
                    }

                    // PREVIEW
                    if (type === 'image') {

                        let reader = new FileReader();

                        reader.onload = function (e) {
                            preview.append(`
                                <div class="file-item">
                                    <div class="file-left">
                                        <img src="${e.target.result}">
                                        <div class="file-info">
                                            <div class="file-name">${fileName}</div>
                                            <div class="file-size">${fileSize} KB</div>
                                        </div>
                                    </div>
                                    <i class="fa fa-trash remove-btn"
                                    data-input="${input.attr('id')}"
                                    data-preview="${preview.attr('id')}"></i>
                                </div>
                            `);
                        };

                        reader.readAsDataURL(file);

                    } else {

                        // CV preview (icon based)
                        let icon = 'fa-file';

                        if (fileName.endsWith('.pdf')) icon = 'fa-file-pdf';
                        if (fileName.endsWith('.doc') || fileName.endsWith('.docx')) icon = 'fa-file-word';

                        preview.append(`
                            <div class="file-item">
                                <div class="file-left">
                                    <i class="fas ${icon} fa-2x text-primary mr-2"></i>
                                    <div class="file-info">
                                        <div class="file-name">${fileName}</div>
                                        <div class="file-size">${fileSize} KB</div>
                                    </div>
                                </div>
                                <i class="fa fa-trash remove-btn"
                                data-input="${input.attr('id')}"
                                data-preview="${preview.attr('id')}"></i>
                            </div>
                        `);
                    }
                });
            }

            // Remove file
            $(document).on('click', '.remove-btn', function () {
                let inputId = $(this).data('input');
                let previewId = $(this).data('preview');

                $('#' + inputId).val('');
                $('#' + previewId).html('');
            });

            // Init uploaders
            initUploader('#uploadBox', '#nicFront', '#filePreview', 'image');
            initUploader('#uploadBox2', '#nicBack', '#filePreview2', 'image');
            initUploader('#uploadBox3', '#profileCv', '#filePreview3', 'cv');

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

            /*
            $(document).on('click', '.active_profile', function (e) {
                e.preventDefault();
                console.log('activated the profile');
            });
            */
            /*
            $(document).on('click', '.active_profile', function (e) {
                e.preventDefault();
                $('#formModelBtnOk').addClass('activate_profile');
                $.ajax({
                    url: "{{ route('frontend.getsubscription', Auth::user()->id) }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            let plans = response.data.subscription_plans;
                            let activePackage = '';
                            let subscriptionpackages = `
                            <div class="container">
                            <div class="row mt-4">
                            `;
                            plans.forEach(function(plan){
                                if(response.data.small_id == plan.id){
                                    activePackage = 'checked';
                                }else{
                                    activePackage = '';
                                }
                                cash_deposit = ``;
                                subscriptionpackages += `
                                <div class="col-sm-4">
                                    <div class="border p-4 shadow-lg mb-3">
                                        <h4>${plan.name}</h4>
                                        <h4>
                                            <span class="text-uppercase badge badge-primary">
                                                ${plan.type}
                                            </span>
                                        </h4>
                                        <p>${plan.description ?? ''}</p>

                                        <div class="form-check mb-2">
                                            <input type="radio"
                                                class="form-check-input plan_option"
                                                name="subscription_plan"
                                                value="${plan.id}|monthly|${plan.monthly_price}" ${activePackage}>
                                            Rs ${plan.monthly_price} <span class="badge badge-warning">Monthly</span>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input type="radio"
                                                class="form-check-input plan_option"
                                                name="subscription_plan"
                                                value="${plan.id}|quarterly|${plan.quarterly_price}">
                                            Rs ${plan.quarterly_price} <span class="badge badge-info">3 Months</span>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio"
                                                class="form-check-input plan_option"
                                                name="subscription_plan"
                                                value="${plan.id}|yearly|${plan.yearly_price}">
                                            Rs ${plan.yearly_price} <span class="badge badge-danger">Yearly</span>
                                        </div>
                                    </div>
                                </div>
                                `;
                            });
                            subscriptionpackages += `
                            </div>
                            </div>
                            `;
                            //console.log('Packages : '+ subscriptionpackages);
                            FormModelDetails('Choose Subscription Plan', subscriptionpackages, 'Cancel', 'Activate', 0, '{{ route('frontend.profileactivate',Auth::user()->id) }}', 'POST');


                        }

                    }

                });

            });
            
            */
            
            $(document).on('click', '.active_profile', function (e) {
                e.preventDefault();
            
                $('#formModelBtnOk').addClass('activate_profile');
            
                $.ajax({
                    url: "{{ route('frontend.getsubscription', Auth::user()->id) }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
            
                    success: function (response) {
                        if (response.status !== 'success') {
                            return;
                        }
            
                        let plans = response.data.subscription_plans;
                        let bank_details = response.data.bank_details || {};
            
                        let subscriptionpackages = `
                            <div class="container">
            
                                <div class="row mt-4 mb-4">
                                    <div class="col-12">
                                        <h5 class="mb-3">Choose Payment Method</h5>
            
                                        <div class="border rounded p-3">
                                            <div class="custom-control custom-radio mb-2">
                                                <input type="radio"
                                                       id="payment_method_online"
                                                       name="payment_method"
                                                       value="online"
                                                       class="custom-control-input payment_method"
                                                       checked>
            
                                                <label class="custom-control-label"
                                                       for="payment_method_online">
                                                    Online Payment
                                                </label>
                                            </div>
            
                                            <div class="custom-control custom-radio">
                                                <input type="radio"
                                                       id="payment_method_bank"
                                                       name="payment_method"
                                                       value="bank_deposit"
                                                       class="custom-control-input payment_method">
            
                                                <label class="custom-control-label"
                                                       for="payment_method_bank">
                                                    Bank Deposit
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
            
                                <!-- Online payment plans -->
                                <div id="online_payment_section">
                                    <div class="row justify-content-center">
                        `;
            
                        plans.forEach(function (plan) {
                            let activePackage =
                                response.data.small_id == plan.id ? 'checked' : '';
            
                            subscriptionpackages += `
                                <div class="col-sm-8">
                                    <div class="border p-4 shadow-lg mb-3">
                                        <h4>${plan.name}</h4>
            
                                        <h4>
                                            <span class="text-uppercase badge badge-primary">
                                                ${plan.type}
                                            </span>
                                        </h4>
            
                                        <p>${plan.description ?? ''}</p>
            
                                        <div class="form-check mb-2">
                                            <input type="radio"
                                                   class="form-check-input plan_option"
                                                   name="subscription_plan"
                                                   value="${plan.id}|monthly|${plan.monthly_price}"
                                                   ${activePackage}>
            
                                            Rs ${plan.monthly_price}
                                            <span class="badge badge-warning">
                                                Monthly
                                            </span>
                                        </div>
            
                                        <div class="form-check mb-2">
                                            <input type="radio"
                                                   class="form-check-input plan_option"
                                                   name="subscription_plan"
                                                   value="${plan.id}|quarterly|${plan.quarterly_price}">
            
                                            Rs ${plan.quarterly_price}
                                            <span class="badge badge-info">
                                                3 Months
                                            </span>
                                        </div>
            
                                        <div class="form-check">
                                            <input type="radio"
                                                   class="form-check-input plan_option"
                                                   name="subscription_plan"
                                                   value="${plan.id}|yearly|${plan.yearly_price}">
            
                                            Rs ${plan.yearly_price}
                                            <span class="badge badge-danger">
                                                Yearly
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
            
                        subscriptionpackages += `
                                    </div>
                                </div>
            
                                <!-- Bank-deposit information -->
                                <div id="bank_deposit_section"
                                     class="border rounded bg-light p-4 mb-3"
                                     style="display:none;">
            
                                    <h5 class="mb-4">Bank Deposit Details</h5>
            
                                    <div class="table-responsive">
                                        <table class="table table-bordered bg-white mb-4 company_bank_account_details">
                                            <tbody>
                                                <tr>
                                                    <th style="width:40%;">Bank</th>
                                                    <td>${bank_details.bank_name}</td>
                                                </tr>
            
                                                <tr>
                                                    <th>Account Name</th>
                                                    <td>${bank_details.bank_account_name}</td>
                                                </tr>
            
                                                <tr>
                                                    <th>Branch</th>
                                                    <td>${bank_details.bank_branch}</td>
                                                </tr>
            
                                                <tr>
                                                    <th>Account Number</th>
                                                    <td>
                                                        <strong>${bank_details.bank_account}</strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    

            
                                    <div class="form-group mb-0">
                                        <label for="bank_deposit_receipt">
                                            Upload the Bank Deposit Receipt
                                        </label>
                                    
                                        <div class="custom-file mb-3">
                                            <input type="file"
                                                   class="custom-file-input cursor-pointer"
                                                   id="bank_deposit_receipt"
                                                   name="bank_deposit_receipt"
                                                   accept=".jpg,.jpeg,.png,.pdf"
                                                   >
                                    
                                            <label class="custom-file-label"
                                                   for="bank_deposit_receipt">
                                                Choose file...
                                            </label>
                                    
                                            <div class="invalid-feedback">
                                                Please upload the bank deposit receipt.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
            
                        FormModelDetails(
                            'Choose Subscription Plan',
                            subscriptionpackages,
                            'Cancel',
                            'Activate',
                            0,
                            '{{ route('frontend.profileactivate', Auth::user()->id) }}',
                            'POST',
                            'modal-md'
                        );
                    }
                });
            });
            
            $(document).on('change', '#bank_deposit_receipt', function () {
                const file = this.files[0];
                const label = $(this).next('.custom-file-label');
            
                if (!file) {
                    label.text('Choose file...');
                    return;
                }
            
                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'application/pdf'
                ];
            
                const maximumSize = 5 * 1024 * 1024; // 5 MB
            
                if (!allowedTypes.includes(file.type)) {
                    this.value = '';
                    label.text('Choose file...');
            
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Please select a JPG, JPEG, PNG, or PDF file.',
                        confirmButtonText: 'OK'
                    });
            
                    return;
                }
            
                if (file.size > maximumSize) {
                    this.value = '';
                    label.text('Choose file...');
            
                    Swal.fire({
                        icon: 'warning',
                        title: 'File Is Too Large',
                        text: 'The file size must not exceed 5 MB.',
                        confirmButtonText: 'OK'
                    });
            
                    return;
                }
            
                label.text(file.name);
            
                Swal.fire({
                    icon: 'success',
                    title: 'File Selected',
                    text: file.name,
                    timer: 1500,
                    showConfirmButton: false
                });
            });
            
            $(document).on('change', 'input[name="payment_method"]', function () {
                const paymentMethod = $(this).val();
            
                if (paymentMethod === 'bank_deposit') {
                    // Hide all subscription plan cards.
                    
                    $('#formModelBtnOk').text('Submit');
                    $('#online_payment_section').stop(true, true).slideUp(250);
            
                    // Show BOC account details.
                    $('#bank_deposit_section').stop(true, true).slideDown(250);
            
                    // Prevent hidden plan inputs from being submitted.
                    $('.plan_option').prop('disabled', true);
                    $('#bank_deposit_receipt').prop('required', true);
                    
                } else {
                    // Show subscription plan cards.
                    
                    $('#formModelBtnOk').text('Activate');
                    $('#online_payment_section').stop(true, true).slideDown(250);
                    
                    $('#bank_deposit_receipt').prop('required', false);
            
                    // Hide bank details.
                    $('#bank_deposit_section').stop(true, true).slideUp(250);
                    
                    $('.plan_option').prop('disabled', false);
                    if (!$('.plan_option:checked').length) {
                        $('.plan_option').first().prop('checked', true);
                    }

                }
            });

            // $(document).on('click', '.active_profile', function (e) {
            //     e.preventDefault();
            //     console.log('Get Subscriptions');
            //     $.ajax({
            //         url: "{{ route('frontend.getsubscription', Auth::user()->id) }}",
            //         type: "POST",
            //         data: {
            //             _token: "{{ csrf_token() }}"
            //         },

            //         success: function (response) {
            //             console.log('Subscriptions Package : '+response);
            //             if (response.status === 'success') {

            //                 let payment = response.data;
            //                 let subscriptionpackages = ``;

            //                 FormModelDetails(title, body, cancel, ok = '', page_id = 0, action = null, method = 'POST')

            //                 // Start PayHere
            //                 //payhere.startPayment(payment);

            //             } else {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Error Message..!!',
            //                     //text: response.message,
            //                     timer: 2000,
            //                     //position: "bottom-end",
            //                     //showConfirmButton: false
            //                 });
            //                 //alert(response.message);
            //             }
            //         },

            //         error: function (xhr) {
            //             console.log(xhr.responseText);
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error Message..!!',
            //                 text: 'Something went wrong',
            //                 timer: 2000,
            //                 //position: "bottom-end",
            //                 //showConfirmButton: false
            //             });
            //             //alert('Something went wrong');
            //         }
            //     });
                // $.ajax({
                //     url: "{{ route('frontend.profileactivate', Auth::user()->id) }}",
                //     type: "POST",
                //     data: {
                //         _token: "{{ csrf_token() }}"
                //     },

                //     success: function (response) {

                //         if (response.status === 'success') {

                //             let payment = response.data;

                //             // Start PayHere
                //             payhere.startPayment(payment);

                //         } else {
                //             Swal.fire({
                //                 icon: 'error',
                //                 title: 'Error Message..!!',
                //                 text: response.message,
                //                 timer: 2000,
                //                 //position: "bottom-end",
                //                 //showConfirmButton: false
                //             });
                //             //alert(response.message);
                //         }
                //     },

                //     error: function (xhr) {
                //         console.log(xhr.responseText);
                //         Swal.fire({
                //             icon: 'error',
                //             title: 'Error Message..!!',
                //             text: 'Something went wrong',
                //             timer: 2000,
                //             //position: "bottom-end",
                //             //showConfirmButton: false
                //         });
                //         //alert('Something went wrong');
                //     }
                // });
            //});

            payhere.onCompleted = function (orderId) {
                console.log("Payment completed: " + orderId);

                // Redirect or reload
                window.location.href = "{{ route('frontend.profileactivatereturn') }}";
            };

            payhere.onDismissed = function () {
                console.log("Payment dismissed");
            };

            payhere.onError = function (error) {
                console.log("Error: " + error);
            };

            $('#checkToggle').change(function(){
                if($(this).prop('checked')){
                    $('.checkForm').removeClass('d-none');
                }else{
                    $('.checkForm').addClass('d-none');
                }
            });


            $('.profile-wrapper').click(function () {
                $('#profileInput').click();
            });

             

             $('#profileInput').change(function () {

                let file = this.files[0];
                if (!file) return;

                let formData = new FormData();
                formData.append('profile_img', file);
                formData.append('_token', '{{ csrf_token() }}');

                // Loading alert
                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                $.ajax({
                    url: "{{ route('frontend.userprofile.update', Auth::user()->id) }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Profile Updated!',
                            text: 'Your profile image has been updated.',
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        // Instant preview
                        let reader = new FileReader();
                        reader.onload = function (e) {
                            $('#profilePreview').attr('src', e.target.result);
                        }
                        reader.readAsDataURL(file);

                    },
                    error: function (xhr) {

                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed!',
                            //position: "bottom-end",
                            text: 'Please try again.'
                        });

                    }
                });

            });

            $('#updateProfileBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#profileUpdateForm');
                let url = form.attr('action');
                let sex_field = $('#sex').val();
                //let formData = form.serialize();

                let formData = new FormData(form[0]);

                 // append files manually
                if ($('#profileCv')[0].files.length > 0) {
                    formData.append('profileCv', $('#profileCv')[0].files[0]);
                }

                if ($('#nicFront')[0].files.length > 0) {
                    formData.append('nicFront', $('#nicFront')[0].files[0]);
                }

                if ($('#nicBack')[0].files.length > 0) {
                    formData.append('nicBack', $('#nicBack')[0].files[0]);
                }

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('#updateProfileBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updateProfileBtn').prop('disabled', false);

                        let files = response.files;
                        console.log('Response File : '+files);
                        // CV
                        if($('#profileCv')[0].files.length > 0 && files.cv_file){
                            $('#filePreview3').html('');
                            $('#filePreview3').html(`
                                <div class="file-item">
                                    <div class="file-left">

                                        <a href="${files.cv_file}" target="_blank">
                                            <i class="fas fa-file-pdf fa-2x text-danger mr-2"></i>
                                        </a>

                                        <div class="file-info">
                                            <div class="file-name">
                                                <a href="${files.cv_file}" target="_blank">
                                                    View Uploaded CV
                                                </a>
                                            </div>
                                            <div class="file-size">316.74 KB</div>
                                        </div>

                                    </div>
                                </div>
                            `);
                        }


                        // NIC FRONT
                        if($('#nicFront')[0].files.length > 0 && files.nic_front){
                            $('#filePreview').html('');
                            $('#filePreview').html(`
                                <div class="file-item">
                                    <div class="file-left">

                                        <a href="${files.nic_front}" target="_blank">
                                            <img src="${files.nic_front}" style="width:70px;cursor:pointer;">
                                        </a>

                                        <div class="file-info">
                                            <div class="file-name">
                                                <a href="${files.nic_front}" target="_blank">
                                                    View NIC Front
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            `);
                        }


                        // NIC BACK
                        if($('#nicBack')[0].files.length > 0 && files.nic_back){
                            $('#filePreview2').html('');
                            $('#filePreview2').html(`
                                <div class="file-item">
                                    <div class="file-left">

                                        <a href="${files.nic_back}" target="_blank">
                                            <img src="${files.nic_back}" style="width:70px;cursor:pointer;">
                                        </a>

                                        <div class="file-info">
                                            <div class="file-name">
                                                <a href="${files.nic_back}" target="_blank">
                                                    View NIC Back
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            `);
                        }

                    

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        if (sex_field != '') {
                            // Remove the placeholder option completely
                            $('#sex option[value=""]').remove();
                            // Set value first
                            $('#sex').val(response.data.detail.sex);
                            // Update nice-select UI
                            $('#sex').niceSelect('update');
                        }
                        // Update values dynamically
                        $('input[name="full_name"]').val(response.data.name);
                        $('input[name="email"]').val(response.data.email);
                        $('input[name="address"]').val(response.data.detail.address);
                        $('input[name="dob"]').val(response.data.detail.dob);
                        $('input[name="nic"]').val(response.data.detail.nic);
                        $('select[name="sex"]').val(response.data.detail.sex).change();
                        $('input[name="username"]').val(response.data.username);
                        $('input[name="phone_number"]').val(response.data.phone);
                        $('input[name="phone_number2"]').val(response.data.detail.phone);

                        // Clear password fields
                        $('input[name="password"]').val('');
                        $('input[name="confirm_password"]').val('');
                    },
                    error: function (xhr) {
                        $('#updateProfileBtn').prop('disabled', false);
                        // if (xhr.status === 422) {
                        //     let errors = xhr.responseJSON.errors;
                        //     $.each(errors, function (key, value) {
                        //         $('.' + key + '_error').text(value[0]);
                        //         $('[name="' + key + '"]').addClass('is-invalid');

                        //     });
                        //     Swal.fire({
                        //         icon: 'error',
                        //         title: 'Validation Error',
                        //         //position: "bottom-end",
                        //         text: 'Please fix the highlighted fields.'
                        //     });
                        // }
                        if (xhr.status === 422) {

                            let response = xhr.responseJSON;
                            let errorText = '';

                            // Build error message list
                            if (response.errors) {
                                $.each(response.errors, function (key, value) {
                                    errorText += value[0] + '\n';

                                    // show below field
                                    $('.' + key + '_error').text(value[0]);
                                    $('[name="' + key + '"]').addClass('is-invalid');
                                });
                            }

                            // Show real validation messages
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorText || 'Please fix the errors'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!'
                            });
                        }
                    }
                });
            });

            $('#dob').datepicker({
                format: 'dd M yyyy',
                autoclose: true,
                endDate: new Date(),
                todayHighlight: true,
                startView: 2
            });
            // Click icon to open
            $('#dob').siblings('.input-group-append').click(function () {
                $('#dob').datepicker('show');
            });
        

            $('#updateExpectingBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#expectingUpdateForm');
                let url = form.attr('action');
                let formData = form.serialize();

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');
                console.log('Expecting Form Data : ',formData);
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    beforeSend: function () {
                        $('#updateExpectingBtn').prop('disabled', true);
                    },
                    success: function (response) {
                        console.log('Expecting Errors : ',response);
                        $('#updateExpectingBtn').prop('disabled', false);
                        
                        const allowMenu = response.allow_menu ?? '';

                        const tabSelectors = [
                            '#education-tab',
                            '#school-tab',
                            '#professional-tab',
                            '#employment-tab'
                        ].join(', ');
                        
                        if (String(allowMenu) === '1' || allowMenu === '') {
                            $(tabSelectors).addClass('d-none');
                            $('#expectingUpdateForm .next-tab').addClass('d-none');
                        } else {
                            $(tabSelectors).removeClass('d-none');
                            $('#expectingUpdateForm .next-tab').removeClass('d-none');
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        // Update values dynamically
                        $('input[name="job_industry"]').val(response.data.job_industry);
                        $('input[name="job_type"]').val(response.data.job_type);
                        $('input[name="job_role"]').val(response.data.job_role);
                        $('input[name="designation"]').val(response.data.designation);
                        $('input[name="expected_salary"]').val(response.data.expected_salary);

                    },
                    error: function (xhr) {

                        $('#updateExpectingBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });

            $('#updateEducationBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#educationUpdateForm');
                let url = form.attr('action');
                let formData = form.serialize();

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    beforeSend: function () {
                        $('#updateEducationBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updateEducationBtn').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        // Update values dynamically
                        $('input[name="highest_education_level"]').val(response.data.highest_education_level);
                        $('input[name="educational_specialization"]').val(response.data.educational_specialization);
                        $('input[name="institute_university"]').val(response.data.institute_university);

                    },
                    error: function (xhr) {

                        $('#updateEducationBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });
            //settingUpdateForm updateSettingBtn
           $('#updateSettingBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#settingUpdateForm');
                let url = form.attr('action');
                let formData = form.serialize();

                console.log(form.serialize());

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        $('#updateSettingBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updateSettingBtn').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Clear fields
                        $('input[name="password"]').val('');
                        $('input[name="confirm_password"]').val('');
                    },
                    error: function (xhr) {

                        $('#updateSettingBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let response = xhr.responseJSON;
                            let errorText = '';

                            // ✅ Build error message list
                            if (response.errors) {
                                $.each(response.errors, function (key, value) {
                                    errorText += value[0] + '\n';

                                    // show below field
                                    $('.' + key + '_error').text(value[0]);
                                    $('[name="' + key + '"]').addClass('is-invalid');
                                });
                            }

                            // ✅ Show real validation messages
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorText || 'Please fix the errors'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!'
                            });
                        }
                    }
                });
            });


            $('#updateSchoolBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#schoolUpdateForm');
                let url = form.attr('action');
                let formData = form.serialize();

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    beforeSend: function () {
                        $('#updateSchoolBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updateSchoolBtn').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        // Update values dynamically
                        $('input[name="al_school"]').val(response.data.al_school);
                        $('input[name="educational_specialization"]').val(response.data.al_year);
                        $('input[name="ol_school"]').val(response.data.ol_school);
                        $('input[name="ol_year"]').val(response.data.ol_year);

                    },
                    error: function (xhr) {

                        $('#updateSchoolBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });

            $('#ol_year').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true,
                endDate: new Date() // prevent future years
            });

            // Click icon to open
            $('#ol_year').siblings('.input-group-append').click(function () {
                $('#ol_year').datepicker('show');
            });

            // Click icon to open
            $('#al_year').siblings('.input-group-append').click(function () {
                $('#al_year').datepicker('show');
            });

            $('#al_year').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true,
                endDate: new Date() // prevent future years
            });

            // Click icon to open
            $('#al_year').siblings('.input-group-append').click(function () {
                $('#al_year').datepicker('show');
            });

            $('#updateProfessionalBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#professionalUpdateForm');
                let url = form.attr('action');
                //let formData = form.serialize();
                let formData = new FormData(form[0]);
                var tagify;
                document.addEventListener('DOMContentLoaded', function () {
                    var input = document.querySelector('#skills_summary');

                    tagify = new Tagify(input, {
                        delimiters: ",",
                        trim: true,
                        duplicates: false,
                        maxTags: 20
                    });
                });

                if (tagify && tagify.value) {
                    formData.set('skills_summary', JSON.stringify(tagify.value));
                }

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('#updateProfessionalBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updateProfessionalBtn').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        // Update values dynamically
                        $('input[name="total_years_experience"]').val(response.data.total_years_experience);
                        //$('input[name="skills_summary"]').val(response.data.skills_summary);
                        $('textarea[name="about_yourself"]').val(response.data.about_yourself);
                        $('input[name="current_employer"]').val(response.data.current_employer);
                        $('input[name="current_industry"]').val(response.data.current_industry);
                        $('input[name="current_business_function"]').val(response.data.current_business_function);
                        $('input[name="designation"]').val(response.data.designation);
                        $('input[name="started_in"]').val(response.data.started_in);
                        $('input[name="notice_period_days"]').val(response.data.notice_period_days);
                        $('textarea[name="about_current_role"]').val(response.data.about_current_role);
                        $('input[name="current_salary"]').val(response.data.current_salary);

                        if (tagify) {
                            if (response.data.skills_summary) {
                                let skillsArray = response.data.skills_summary
                                    .split(',')
                                    .map(item => ({ value: item.trim() }));

                                tagify.removeAllTags();
                                tagify.addTags(skillsArray);
                            } else {
                                tagify.removeAllTags();
                            }
                        }

                    },
                    error: function (xhr) {

                        $('#updateProfessionalBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });

            $('#started_in').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                endDate: new Date(),
                todayHighlight: true,
                startView: 2
            });

            // Click icon to open
            $('#started_in').siblings('.input-group-append').click(function () {
                $('#started_in').datepicker('show');
            });

            checksubscriptionalert();

            function checksubscriptionalert(){
                $.ajax({
                    url: "{{ route('frontend.checksubscription.alert', Auth::id()) }}",
                    type: "GET",
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: {{ Auth::id() }}
                    },
                    success: function(response){
                        if(response.status === 'success'){
                            // Expiring alert
                            if(response.showAlert){
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Subscription Expiring Soon',
                                    text: `Your package will be deactivated on ${response.end_date} (${response.daysLeft} days left)`,
                                    //confirmButtonText: 'Renew Now'
                                });
                                // .then((result) => {
                                //     if (result.isConfirmed) {
                                //         // redirect to subscription page
                                //         window.location.href = "/subscription";
                                //     }
                                // });
                            }
                            // Expired alert (separate condition)
                            else if(response.daysLeft < 0){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Subscription Expired',
                                    text: 'Your subscription has expired. Please renew.',
                                    //confirmButtonText: 'Renew Now'
                                });
                                // .then(() => {
                                //     window.location.href = "/subscription";
                                // });
                            }
                        }else if(response.status === 'no_subscription'){
                           Swal.fire({
                                icon: 'error',
                                title: 'No Subscription Found',
                                html: `
                                    <p>Need to activate a subscription plan to continue.</p>
                                    <p>To activate, click the <b>Activate Profile</b> button.</p>
                                `
                            });
                        }
                    },

                    error: function(){
                        console.log('Subscription alert check failed');
                    }

                });
            }

            
            $(document).on('click','#delete_pastemp',function(){
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This record will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {

                    if (result.isConfirmed) {
                        let empId  = $(this).data('empid');
                        let userId = $(this).data('userid');
                        console.log('Emp ID '+empId+' User ID '+userId);
                        let deleteUrl = "{{ route('frontend.deletepastemployement', ':id') }}";
                        deleteUrl = deleteUrl.replace(':id', userId);
                        //{{ route('frontend.deletepastemployement','empId') }}

                        $.ajax({
                            url: deleteUrl, 
                            type: 'GET',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                user_id: userId,
                                emp_id: empId
                            },
                            success: function (response) {
                                let form = $('#formModalRooute');
                                $('#formModelBtnOk').prop('disabled', false);

                                fetchPastEmployement();
                                checkProfileCompleteness();

                                // Proper reset
                                form[0].reset();

                                // Hide modal properly
                                $('#formModel').modal('hide');
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    //position: "bottom-end",
                                    text: 'Past Employement Record has been deleted.'
                                });

                                // remove row from UI (optional)
                                // $('#row_'+empId).remove();
                            },
                            error: function () {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    //position: "bottom-end",
                                    text: 'Something went wrong.'
                                });
                            }
                        });

                    }
                });
            });

            $('#formModelBtnOk').on('click', function (e) {
                e.preventDefault();

                let form = $('#formModalRooute');
                let url = form.attr('action');
                let user_id = '{{ Auth::id() }}';
                let emp_id = $('#formPageId').val() ?? 0;

                // serialize form
                let formData = form.serialize()+'&user_id='+user_id+'&_token={{ csrf_token() }}&emp_id='+emp_id+'';
                console.log('user_id: '+user_id+' | Emp ID: '+emp_id);
                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    beforeSend: function () {
                        $('#formModelBtnOk').prop('disabled', true);
                    },
                    success: function (response) {
                        console.log('Message: '+response.message);

                        $('#formModelBtnOk').prop('disabled', false);

                        fetchPastEmployement();
                        fetchUserEducation();
                        checkProfileCompleteness();

                        // Hide modal properly
                        $('#formModel').modal('hide');

                       if(response.status === 'success' && response.route === "{{ route('frontend.profileactivate',Auth::user()->id) }}"){
                            payhere.startPayment(response.data);
                        }else{
                        // Proper reset
                            form[0].reset();

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 2000,
                                //position: "bottom-end",
                                showConfirmButton: false
                            });
                        }

                    },
                    error: function (xhr) {

                        $('#formModelBtnOk').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });

            $('#updatePastEmpBtn').on('click', function (e) {
                e.preventDefault();

                let form = $('#pastEmpUpdateForm');
                let url = form.attr('action');
                let formData = form.serialize();

                // Clear old errors
                $('.error-text').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    beforeSend: function () {
                        $('#updatePastEmpBtn').prop('disabled', true);
                    },
                    success: function (response) {

                        $('#updatePastEmpBtn').prop('disabled', false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            //position: "bottom-end",
                            showConfirmButton: false
                        });

                        checkProfileCompleteness();

                        // Update values dynamically
                        $('input[name="total_years_experience"]').val(response.data.total_years_experience);
                        $('input[name="skills_summary"]').val(response.data.skills_summary);
                        $('textarea[name="about_yourself"]').val(response.data.about_yourself);
                        $('input[name="current_employer"]').val(response.data.current_employer);
                        $('input[name="current_industry"]').val(response.data.current_industry);
                        $('input[name="current_business_function"]').val(response.data.current_business_function);
                        $('input[name="designation"]').val(response.data.designation);
                        $('input[name="started_in"]').val(response.data.started_in);
                        $('input[name="notice_period_days"]').val(response.data.notice_period_days);
                        $('textarea[name="about_current_role"]').val(response.data.about_current_role);
                        $('input[name="current_salary"]').val(response.data.current_salary);

                    },
                    error: function (xhr) {

                        $('#updatePastEmpBtn').prop('disabled', false);

                        if (xhr.status === 422) {

                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function (key, value) {

                                $('.' + key + '_error').text(value[0]);
                                $('[name="' + key + '"]').addClass('is-invalid');

                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                //position: "bottom-end",
                                text: 'Please fix the highlighted fields.'
                            });
                        }
                    }
                });
            });

            $('#started_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                endDate: new Date(), // prevent future dates
                todayHighlight: true
            });

            // Click icon to open
            $('#started_date').siblings('.input-group-append').click(function () {
                $('#started_date').datepicker('show');
            });

            $('#resigned_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                endDate: new Date(), // prevent future dates
                todayHighlight: true
            });

             $(document).on('click', '#employment-tab', function () {
                fetchPastEmployement();
                checkProfileCompleteness();
            });

            checkProfileCompleteness();
            function checkProfileCompleteness() {
                $.ajax({
                    url: '{{ route("frontend.checkprofilecompleteness", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        if (response.status) {

                            let percentage = response.percentage;

                            $('.profile_message').html(response.message);

                            $('.progress-bar')
                                .css('width', percentage + '%')
                                .attr('aria-valuenow', percentage)
                                .text(percentage + '%');

                            // Optional: Change color dynamically
                            $('.progress-bar')
                                .removeClass('bg-danger bg-warning bg-success');

                            if (percentage < 40) {
                                $('.progress-bar').addClass('bg-danger');
                            } else if (percentage < 70) {
                                $('.progress-bar').addClass('bg-warning');
                            } else {
                                $('.progress-bar').addClass('bg-success');
                            }
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });
            }

            

            fetchUserEducation();
            function fetchUserEducation(user_id = '{{ Auth::id() }}') {

                $.ajax({
                    url: '{{ route("frontend.fetchusereducations", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        if (response.status) {

                            let html = '';

                            if (response.data.length === 0) {
                                html = '<p class="text-muted">No Education Record found</p>';
                            } else {

                                response.data.forEach(function(item) {

                                    let startDate = formatDate(item.start_date);
                                    let endDate   = item.end_date ? formatDate(item.end_date) : 'Present';

                                    html += `
                                    <div class="past_emp_details111 cursor-pointer" data-id="${item.id}" data-userid="${item.user_id}">
                                        <div class="row mb-2 past_emp_row">
                                            <div class="col-md-8 col-6">
                                                <div class="form-group row">
                                                    <span class="col-md-12 mb-0 head-text-past-emp">
                                                        <b>${item.institute_university}</b>
                                                    </span>
                                                    <div class="col-md-6">
                                                        <span class="add-emp-history sub-text-past-emp font-weight-bold text-dark">
                                                            ${item.educational_specialization}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="add-emp-history sub-text-past-emp font-weight-bold text-dark">
                                                            ${item.highest_education_level}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <span class="add-emp-history sub-text-past-emp">
                                                            ${startDate} to ${endDate}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-6 right-arrow align-content-center">
                                                <div class="row">
                                                <!--<i class="fa fa-angle-right"></i>-->
                                                    <div class="col-12 col-md-12">
                                                        <div class="form-group row">
                                                            <div class="col-12 col-md-12 text-right">
                                                                <button type="button" id="edit_eduemp" data-userid="${item.user_id}" data-empid="${item.id}" class="btn btn4"><i class="fas fa-pencil-alt"></i> Edit</button>
                                                                <button type="button" id="delete_eduemp" data-userid="${item.user_id}" data-empid="${item.id}" class="btn btn5"><i class="fas fa-trash"></i> Delete</button>
                                                            </div>
                                                        </div>    
                                                    </div> 
                                                </div> 
                                            </div>
                                        </div>
                                    </div>`;
                                });

                            }

                            $('#fetch_user_education').html(html);

                        }

                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });

            }

            
            $(document).on('click','.add_user_education',function(){
                var user_id = $(this).data('id'); 
                console.log('Edu USER ID : '+user_id);    
                $.ajax({
                    url: '{{ route("frontend.checkusereducations", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: user_id
                    },
                    success: function (response) {
                        console.log('Response : '+response.status); 
                        if (response.status) {
                            let htmladdemform = '';
                            if (response.data.length === 0) {
                                htmladdemform = '<p class="text-muted">No User Education Details found</p>';
                            } else {
                                    let data = response.data;
                                    htmladdemform = data;
                            }
                            FormModelDetails('Add User Education', htmladdemform, 'Cancel', 'Add', 0, '{{ route('frontend.addusereducation') }}', 'POST');
                            $('#formModel').off('shown.bs.modal').on('shown.bs.modal', function () {

                                // START DATE PICKER
                                $('#add_edu_start_date').datepicker({
                                    format: 'yyyy-mm-dd',
                                    autoclose: true,
                                    endDate: new Date(),
                                    todayHighlight: true
                                });

                                // END DATE PICKER
                                $('#add_edu_end_date').datepicker({
                                    format: 'yyyy-mm-dd',
                                    autoclose: true,
                                    endDate: new Date(),
                                    todayHighlight: true
                                });

                                // Click icon to open
                                $('#add_edu_start_date').siblings('.input-group-append').click(function () {
                                    $('#add_edu_start_date').datepicker('show');
                                });

                                $('#add_edu_end_date').siblings('.input-group-append').click(function () {
                                    $('#add_edu_end_date').datepicker('show');
                                });

                            });

                        }

                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });
            });  

            $(document).on('click','#edit_eduemp',function(){

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to edit this record!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#563061',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, edit it!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        let empId  = $(this).data('empid');
                        let userId = $(this).data('userid');
                        console.log('Emp ID '+empId+' User ID '+userId);
                        let editUrl = "{{ route('frontend.deletepastemployement', ':id') }}";
                        editUrl = editUrl.replace(':id', empId);

                        $('#formModel').modal('hide');

                        $.ajax({
                            url: '{{ route("frontend.checkusereducations", Auth::id()) }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                user_id: userId,
                                empId: empId
                            },
                            success: function (response) {
                                console.log('Response : '+response.page_id); 
                                if (response.status) {
                                    let htmladdemform = '';
                                    if (response.data.length === 0) {
                                        htmladdemform = '<p class="text-muted">No User Education Details found</p>';
                                    } else {
                                            let data = response.data;
                                            htmladdemform = data;
                                    }
                                    
                                    //$('#formPageId').val(response.page_id);

                                    FormModelDetails('Edit User Education', htmladdemform, 'Cancel', 'Update', response.page_id, '{{ route("frontend.updateusereducation", Auth::id()) }}', 'POST');

                                    $('#formModel').off('shown.bs.modal').on('shown.bs.modal', function () {

                                        // START DATE PICKER
                                        $('#add_edu_start_date').datepicker({
                                            format: 'yyyy-mm-dd',
                                            autoclose: true,
                                            endDate: new Date(),
                                            todayHighlight: true
                                        });

                                        // END DATE PICKER
                                        $('#add_edu_end_date').datepicker({
                                            format: 'yyyy-mm-dd',
                                            autoclose: true,
                                            endDate: new Date(),
                                            todayHighlight: true
                                        });

                                        // Click icon to open
                                        $('#add_edu_start_date').siblings('.input-group-append').click(function () {
                                            $('#add_edu_start_date').datepicker('show');
                                        });

                                        $('#add_edu_end_date').siblings('.input-group-append').click(function () {
                                            $('#add_edu_end_date').datepicker('show');
                                        });

                                    });

                                }

                            },
                            error: function (xhr) {
                                console.log(xhr.responseJSON?.message || 'Something went wrong!');
                            }
                        });

                    }
                });

            });


            $(document).on('click','#delete_eduemp',function(){
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This record will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {

                    if (result.isConfirmed) {
                        let empId  = $(this).data('empid');
                        let userId = $(this).data('userid');
                        console.log('Emp ID '+empId+' User ID '+userId);
                        let deleteUrl = "{{ route('frontend.deleteusereducation', ':id') }}";
                        deleteUrl = deleteUrl.replace(':id', userId);
                        //{{ route('frontend.deletepastemployement','empId') }}

                        $.ajax({
                            url: deleteUrl, 
                            type: 'GET',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                user_id: userId,
                                emp_id: empId
                            },
                            success: function (response) {
                                let form = $('#formModalRooute');
                                $('#formModelBtnOk').prop('disabled', false);

                                fetchUserEducation();
                                checkProfileCompleteness();

                                // Proper reset
                                form[0].reset();

                                // Hide modal properly
                                $('#formModel').modal('hide');
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    //position: "bottom-end",
                                    text: 'User Education Record has been deleted.'
                                });

                                // remove row from UI (optional)
                                // $('#row_'+empId).remove();
                            },
                            error: function () {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    //position: "bottom-end",
                                    text: 'Something went wrong.'
                                });
                            }
                        });

                    }
                });
            });

            fetchPastEmployement();
            function fetchPastEmployement(user_id = '{{ Auth::id() }}') {

                $.ajax({
                    url: '{{ route("frontend.fetchpastemployement", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {

                        if (response.status) {

                            let html = '';

                            if (response.data.length === 0) {
                                html = '<p class="text-muted">No past employment found</p>';
                            } else {

                                response.data.forEach(function(item) {

                                    let startDate = formatDate(item.start_date);
                                    let endDate   = item.end_date ? formatDate(item.end_date) : 'Present';

                                    html += `
                                    <div class="past_emp_details111 cursor-pointer" data-id="${item.id}" data-userid="${item.user_id}">
                                        <div class="row mb-2 past_emp_row">
                                            <div class="col-md-8 col-6">
                                                <div class="form-group row">
                                                    <span class="col-md-12 mb-0 head-text-past-emp">
                                                        <b>${item.company_name}</b>
                                                    </span>
                                                    <div class="col-md-6">
                                                        <span class="add-emp-history sub-text-past-emp font-weight-bold text-dark">
                                                            ${item.designation ? item.designation.name : ''}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <span class="add-emp-history sub-text-past-emp">
                                                            ${startDate} to ${endDate}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-6 right-arrow align-content-center">
                                                <div class="row">
                                                <!--<i class="fa fa-angle-right"></i>-->
                                                    <div class="col-12 col-md-12">
                                                        <div class="form-group row">
                                                            <div class="col-12 col-md-12 text-right">
                                                                <button type="button" id="edit_pastemp" data-userid="${item.user_id}" data-empid="${item.id}" class="btn btn4"><i class="fas fa-pencil-alt"></i> Edit</button>
                                                                <button type="button" id="delete_pastemp" data-userid="${item.user_id}" data-empid="${item.id}" class="btn btn5"><i class="fas fa-trash"></i> Delete</button>
                                                            </div>
                                                        </div>    
                                                    </div> 
                                                </div> 
                                            </div>
                                        </div>
                                    </div>`;
                                });

                            }

                            $('#fetch_past_employment').html(html);

                        }

                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });

            }

            function formatDate(dateString) {
                if (!dateString) return '';

                const date = new Date(dateString);

                const day = date.getDate().toString().padStart(2, '0');
                const month = date.toLocaleString('en-US', { month: 'short' });
                const year = date.getFullYear();

                return `${day}-${month}, ${year}`;
            }

            // Click icon to open
            $('#resigned_date').siblings('.input-group-append').click(function () {
                $('#resigned_date').datepicker('show');
            });

            // Init cancelTable and completeTable if present and visible
            if ($('#cancelTable').length && $('#cancelTable').is(':visible')) {
                $('#cancelTable').DataTable();
            }

            if ($('#completeTable').length && $('#completeTable').is(':visible')) {
                $('#completeTable').DataTable();
            }

            // Handle tab-based table initialization
            $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                const targetId = e.target.id;

                if (targetId === 'v-pills-pending-tab') {
                    if (!$.fn.dataTable.isDataTable('#pendingTable')) {
                        $('#pendingTable').DataTable();
                    }
                }

                if (targetId === 'v-pills-cancel-tab') {
                    if (!$.fn.dataTable.isDataTable('#cancelTable')) {
                        $('#cancelTable').DataTable();
                    }
                }

                if (targetId === 'v-pills-complete-tab') {
                    if (!$.fn.dataTable.isDataTable('#completeTable')) {
                        $('#completeTable').DataTable();
                    }
                }
            });
        });


        
            $(document).on('click', '.past_emp_details', function () {   
                var user_id = $(this).data('userid'); 
                var emp_id = $(this).data('id');
                $.ajax({
                    url: '{{ route("frontend.detailspastemployement", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        emp_id: emp_id,
                        user_id: user_id
                    },
                    success: function (response) {
                        if (response.status) {
                            let html = '';
                            if (response.data.length === 0) {
                                html = '<p class="text-muted">No past employment Details found</p>';
                            } else {

                                    let data = response.data;
                                    let startDate = formatDate(data.start_date);
                                    let endDate   = data.end_date ? formatDate(data.end_date) : 'Present';

                                    html += `
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12 text-right">
                                                    <button type="button" id="edit_pastemp" data-userid="${user_id}" data-empid="${emp_id}" class="btn btn4"><i class="fas fa-pencil-alt"></i> Edit</button>
                                                    <button type="button" id="delete_pastemp" data-userid="${user_id}" data-empid="${emp_id}" class="btn btn5"><i class="fas fa-trash"></i> Delete</button>
                                                </div>
                                            </div>    
                                        </div>    
                                        <div class="col-12 col-md-12">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12">
                                                    <b>${data.company_name ?? ''}</b>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    ${startDate} to ${endDate}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12">
                                                    <b>Industry</b>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    ${data.industry.name ?? '-'}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12">
                                                    <b>Business Function</b>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    ${data.category.name	 ?? ''}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12">
                                                    <b>Role / Designation</b>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    ${data.designation.name ?? ''}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="form-group row">
                                                <div class="col-12 col-md-12">
                                                    <b>About the role</b>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    ${data.about_role ?? ''}
                                                </div>
                                            </div>
                                        </div>
                                    </div>`;

                                    FormModelDetails('Past Employment Details', html, 'Cancel', '', 0, '', 'GET');
                            
                            }

                        }

                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                }); 
            });

            $(document).on('click','#edit_pastemp',function(){

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to edit this record!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#563061',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, edit it!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        let empId  = $(this).data('empid');
                        let userId = $(this).data('userid');
                        console.log('Emp ID '+empId+' User ID '+userId);
                        let editUrl = "{{ route('frontend.deletepastemployement', ':id') }}";
                        editUrl = editUrl.replace(':id', empId);

                        $('#formModel').modal('hide');

                        $.ajax({
                            url: '{{ route("frontend.checkpastemployement", Auth::id()) }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                user_id: userId,
                                empId: empId
                            },
                            success: function (response) {
                                console.log('Response : '+response.page_id); 
                                if (response.status) {
                                    let htmladdemform = '';
                                    if (response.data.length === 0) {
                                        htmladdemform = '<p class="text-muted">No past employment Details found</p>';
                                    } else {
                                            let data = response.data;
                                            htmladdemform = data;
                                    }
                                    
                                    //$('#formPageId').val(response.page_id);

                                    FormModelDetails('Edit Past Employment', htmladdemform, 'Cancel', 'Update', response.page_id, '{{ route("frontend.updatepastemployement", Auth::id()) }}', 'POST');

                                    $('#formModel').off('shown.bs.modal').on('shown.bs.modal', function () {

                                        // SELECT2 designation_id
                                        $('.select3').select2({
                                            dropdownParent: $('#formModel'),
                                            width: '100%',
                                            minimumResultsForSearch: 0,
                                            allowClear: true
                                        });
                                        // $('#category_id').select2({
                                        //     allowClear: true,
                                        //     width: '100%'
                                        // });
                                        // $('#industry_id').select2({
                                        //     allowClear: true,
                                        //     width: '100%'
                                        // });

                                        // START DATE PICKER
                                        $('#add_start_date').datepicker({
                                            format: 'yyyy-mm-dd',
                                            autoclose: true,
                                            endDate: new Date(),
                                            todayHighlight: true
                                        });

                                        // END DATE PICKER
                                        $('#add_end_date').datepicker({
                                            format: 'yyyy-mm-dd',
                                            autoclose: true,
                                            endDate: new Date(),
                                            todayHighlight: true
                                        });

                                        // Click icon to open
                                        $('#add_start_date').siblings('.input-group-append').click(function () {
                                            $('#add_start_date').datepicker('show');
                                        });

                                        $('#add_end_date').siblings('.input-group-append').click(function () {
                                            $('#add_end_date').datepicker('show');
                                        });

                                    });

                                }

                            },
                            error: function (xhr) {
                                console.log(xhr.responseJSON?.message || 'Something went wrong!');
                            }
                        });

                    }
                });

            });


            $(document).on('click','.add_past_employment',function(){
                var user_id = $(this).data('id'); 
                console.log('USER ID : '+user_id);    
                $.ajax({
                    url: '{{ route("frontend.checkpastemployement", Auth::id()) }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: user_id
                    },
                    success: function (response) {
                        console.log('Response : '+response.status); 
                        if (response.status) {
                            let htmladdemform = '';
                            if (response.data.length === 0) {
                                htmladdemform = '<p class="text-muted">No past employment Details found</p>';
                            } else {
                                    let data = response.data;
                                    htmladdemform = data;
                            }
                            FormModelDetails('Add Past Employment', htmladdemform, 'Cancel', 'Add', 0, '{{ route('frontend.addpastemployement') }}', 'POST');
                            $('#formModel').off('shown.bs.modal').on('shown.bs.modal', function () {

                                // SELECT2
                                $('.select3').select2({
                                    dropdownParent: $('#formModel'),
                                    width: '100%',
                                    minimumResultsForSearch: 0
                                });

                                // START DATE PICKER
                                $('#add_start_date').datepicker({
                                    format: 'yyyy-mm-dd',
                                    autoclose: true,
                                    endDate: new Date(),
                                    todayHighlight: true
                                });

                                // END DATE PICKER
                                $('#add_end_date').datepicker({
                                    format: 'yyyy-mm-dd',
                                    autoclose: true,
                                    endDate: new Date(),
                                    todayHighlight: true
                                });

                                // Click icon to open
                                $('#add_start_date').siblings('.input-group-append').click(function () {
                                    $('#add_start_date').datepicker('show');
                                });

                                $('#add_end_date').siblings('.input-group-append').click(function () {
                                    $('#add_end_date').datepicker('show');
                                });

                            });

                        }

                    },
                    error: function (xhr) {
                        console.log(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });
            });   


            $('#add_start_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                endDate: new Date(), // prevent future dates
                todayHighlight: true
            });

            // Click icon to open
            $('#add_start_date').siblings('.input-group-append').click(function () {
                $('#add_start_date').datepicker('show');
            });
            
                      
            

            function formatDate(dateString) {
                if (!dateString) return '';

                const date = new Date(dateString);

                const day = date.getDate().toString().padStart(2, '0');
                const month = date.toLocaleString('en-US', { month: 'short' });
                const year = date.getFullYear();

                return `${day}-${month}, ${year}`;
            }

            
            //FormModelDetails('Title', 'This is a test', 'cancel', 'ok', 0, null,'POST');
            function FormModelDetails(title, body, cancel, ok = '', page_id = 0, action = null, method = 'POST',modelsize = 'modal-lg') {
                $('#formModelLabel').text(title);
                $('#formModelBody').html(body);
                $('#formModelBtnCalcel').text(cancel);
                
                if(modelsize !== 'modal-lg'){
                    $('#formModel .modal-dialog').removeClass('modal-lg');
                    $('#formModel .modal-dialog').addClass(modelsize);
                }else{
                    $('#formModel .modal-dialog').removeClass(modelsize);
                    $('#formModel .modal-dialog').addClass('modal-lg');
                }
                
                if (ok !== '') {
                    $('#formModelBtnOk').text(ok).show();
                } else {
                    $('#formModelBtnOk').hide();
                }
                $('#formPageId').val(page_id);
                $('#formModel form').attr('action', action);
                $('#formModel form').attr('method', method);
                console.log("Form Modal Open");
                var myFormModal = new bootstrap.Modal(document.getElementById('formModel'));
                myFormModal.show();
            }
            // Increase quantity
            $('.input-number-increment').click(function () {
                let id = $(this).data('id');
                updateCartQuantity(id, 'increment');
            });

            // Decrease quantity
            $('.input-number-decrement').click(function () {
                let id = $(this).data('id');
                updateCartQuantity(id, 'decrement');
            });

            $('#v-pills-tab button').click(function () {
                $('#v-pills-tab button').removeClass('primary default');
                $(this).addClass('genric-btn primary rounded-0');
                //$(this).addClass('active');
            });

            function updateCartQuantity(productId, action) {
                $.ajax({
                    url: '{{ route("frontend.cart.update") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId,
                        action: action
                    },
                    success: function (response) {
                        // Reload the cart view area
                        location.reload();
                    },
                    error: function (xhr) {
                        alert(xhr.responseJSON.message || 'Something went wrong!');
                    }
                });
            }

            /*$('#designation_id').select2({
                //dropdownParent: $('#formModel'),
                width: '100%'
            });
            $('#category_id').select2({
                width: '100%'
            });
            $('#industry_id').select2({
                width: '100%'
            });*/
            // $('#designation').select2({
            //     placeholder: "Select Designation",
            //     allowClear: true,
            //     width: '100%'
            // });
        

    </script>

@endpush
