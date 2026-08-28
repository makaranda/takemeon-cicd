@extends('layouts.frontend')

@section('content')


<!-- Hero area Start-->
<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>User Login</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">User Login</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Hero area End -->
<!-- login Area Start -->


<section class="login-section d-flex align-items-center mt-5 mb-5">
    <div class="container">
        <div class="row no-gutters overflow-hidden justify-content-center">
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
            <!-- Left Side -->
            {{-- <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-start p-5 login-info">
                <h3 class="font-weight-bold mb-4">Login to takemeon.lk</h3>
                <p class="text-muted mb-4">
                    To view your ads and account details, please login to your takemeon.lk account.
                </p>

                <div class="info-item d-flex align-items-start mb-4">
                    <div class="icon mr-3">
                        <img src="{{ url('public/assets/frontend/images/icons/1-1x-a2fc1800.png') }}" alt=""/>
                    </div>
                    <div class="align-self-center">
                        <h6 class="font-weight-semibold mb-1">
                            Start posting your own ads.
                        </h6>
                    </div>
                </div>

                <div class="info-item d-flex align-items-start mb-4">
                    <div class="icon mr-3">
                        <img src="{{ url('public/assets/frontend/images/icons/2-1x-3efcbe32.png') }}" alt=""/>
                    </div>
                    <div class="align-self-center">
                        <h6 class="mb-1">
                            Mark ads as favorite and view later.
                        </h6>
                    </div>
                </div>

                <div class="info-item d-flex align-items-start">
                    <div class="icon mr-3">
                        <img src="{{ url('public/assets/frontend/images/icons/3-1x-b04d6b82.png') }}" alt=""/>
                    </div>
                    <div class="align-self-center">
                        <h6 class="mb-1">
                            Manage your ads anytime.
                        </h6>
                    </div>
                </div>
            </div> --}}

            <!-- Right Side -->
            <div class="col-lg-6 p-5 login-form-wrapper shadow-lg rounded bg-white">

                <div class="text-center mb-2">
                    <h4 class="font-weight-bold">Welcome Back</h4>
                </div>
                <div class="text-left mb-4">
                    <p><span class="text-danger">*</span> All Fields are Required</p>
                </div>

                <form action="{{ route('frontend.userloginform') }}" id="userLoginForm" method="post">
                    @csrf
                    <div class="form-group">
                        <input type="text"
                               class="form-control custom-input"
                               placeholder="Email, Phone Number or Username" name="username" value="{{ old('username') }}" autocomplete="username" required data-parsley-required-message="Email, phone number, or username is required.">
                    </div>

                    <div class="form-group position-relative">
                        <input type="password"
                            class="form-control custom-input pr-5"
                            placeholder="Password"
                            autocomplete="current-password"
                            name="password"
                            id="password" required data-parsley-required-message="Password is required.">

                        <!-- Eye Icon -->
                        <span toggle="#password"
                            class="fa fa-eye toggle-password"
                            style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;">
                        </span>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-12 text-center d-ruby">
                            <button type="submit"
                                    class="btn head-btn1 mb-3 float-right">
                                Login
                            </button>
                            
                        </div>
                        <div class="col-12 col-md-12">
                            <hr class="mt-2 mb-4">
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="text-center">
                                <a href="javascript:void(0)" class="btn-link cursor-pointer" id="btn_forgetpwd">
                                    <i class="fas fa-lock"></i> Forgot password?
                                </a>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="text-center">
                                <p class="mb-2">or Login with</p>
                            </div>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('google.login') }}" class="d-flex align-items-center justify-content-center">
                                    <svg viewBox="-3 0 262 262" width="25px" class="ml-5" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622 38.755 30.023 2.685.268c24.659-22.774 38.875-56.282 38.875-96.027" fill="#4285F4"></path><path d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055-34.523 0-63.824-22.773-74.269-54.25l-1.531.13-40.298 31.187-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1" fill="#34A853"></path><path d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82 0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602l42.356-32.782" fill="#FBBC05"></path><path d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0 79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251" fill="#EB4335"></path></g></svg>
                                Google
                                </a>
                                {{-- <a href="{{ route('facebook.login') }}" class="d-flex align-items-center justify-content-center">
                                    <svg viewBox="0 0 48 48" width="25px" class="ml-5" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>Facebook-color</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Color-" transform="translate(-200.000000, -160.000000)" fill="#4460A0"> <path d="M225.638355,208 L202.649232,208 C201.185673,208 200,206.813592 200,205.350603 L200,162.649211 C200,161.18585 201.185859,160 202.649232,160 L245.350955,160 C246.813955,160 248,161.18585 248,162.649211 L248,205.350603 C248,206.813778 246.813769,208 245.350955,208 L233.119305,208 L233.119305,189.411755 L239.358521,189.411755 L240.292755,182.167586 L233.119305,182.167586 L233.119305,177.542641 C233.119305,175.445287 233.701712,174.01601 236.70929,174.01601 L240.545311,174.014333 L240.545311,167.535091 C239.881886,167.446808 237.604784,167.24957 234.955552,167.24957 C229.424834,167.24957 225.638355,170.625526 225.638355,176.825209 L225.638355,182.167586 L219.383122,182.167586 L219.383122,189.411755 L225.638355,189.411755 L225.638355,208 L225.638355,208 Z" id="Facebook"> </path> </g> </g> </g></svg>
                                Facebook
                                </a> --}}
                                
                                {{-- <a href="{{ route('linkedin.login') }}" class="d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25px" viewBox="0 0 24 24" fill="#0A66C2" class="ml-5">
                                        <path d="M20.447 20.452H17.21V14.88c0-1.33-.026-3.042-1.854-3.042-1.856 0-2.14 1.45-2.14 2.948v5.666H9.08V9h3.112v1.561h.045c.434-.82 1.494-1.685 3.074-1.685 3.29 0 3.894 2.165 3.894 4.981v6.595zM5.337 7.433a1.812 1.812 0 110-3.624 1.812 1.812 0 010 3.624zM6.98 20.452H3.69V9h3.29v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.728v20.544C0 23.226.792 24 1.771 24h20.451C23.2 24 24 23.226 24 22.272V1.728C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                Linkedin
                                </a> --}}
                            </div>  
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <p class="mb-2">Don't have an account?</p>
                        <a href="{{ route('frontend.userregister') }}" class="btn head-btn2 px-4">
                            Signup
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</section>

<!-- login Area End -->

@endsection

@push('css')
    <style>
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
    </style>
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.toggle-password', function () {
            $(this).toggleClass('fa-eye fa-eye-slash');

            let input = $($(this).attr('toggle'));

            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }
        });
        function FormModelDetails(title, body, cancel, ok = '', page_id = 0, action = null, method = 'POST',model_size='modal-lg') {
            
            $('#formModel .modal-dialog').removeClass('modal-lg');
            $('#formModel .modal-dialog').addClass(model_size);

            $('#formModelLabel').text(title);
            $('#formModelBody').html(body);
            $('#formModelBtnCalcel').text(cancel);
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

        $(document).ready(function() {
            const form = $('#userLoginForm');
        
            form.parsley();
            
            // Submit by pressing Enter in any login input.
            form.find('input').on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    form.trigger('submit');
                }
            });
        
            form.on('submit', function (e) {
                e.preventDefault();
        
                if (!form.parsley().isValid()) {
                    return;
                }
        
                const submitButton = form.find('button[type="submit"]');
        
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
        
                    beforeSend: function () {
                        submitButton.prop('disabled', true);
        
                        $('#loading_response')
                            .removeClass('d-none')
                            .addClass('d-block');
                    },
        
                    success: function (res) {
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: res.title || 'Login Successful',
                                text: res.message || 'Redirecting...',
                                timer: 1500,
                                showConfirmButton: false
                            });
        
                            setTimeout(function () {
                                window.location.href = res.redirect;
                            }, 1500);
        
                            return;
                        }
        
                        Swal.fire({
                            icon: 'error',
                            title: res.title || 'Login Failed',
                            text: res.message || 'Unable to log in.',
                            confirmButtonColor: '#d33'
                        }).then(function () {
                            if (res.redirect) {
                                window.location.href = res.redirect;
                            }
                        });
                    },
        
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            const messages = [];
        
                            $.each(xhr.responseJSON.errors, function (key, errors) {
                                messages.push(errors[0]);
                            });
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: messages.join('\n')
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    },
        
                    complete: function () {
                        submitButton.prop('disabled', false);
        
                        $('#loading_response')
                            .removeClass('d-block')
                            .addClass('d-none');
                    }
                });
            });

            /*$('#userLoginForm').parsley();
            $('#userLoginForm').submit(function (e) {
                e.preventDefault();
                let form = $(this);
                let formData = form.serialize();

                form.parsley();

                form.submit(function (e) {
                    // Validate first
                    if (!form.parsley().isValid()) {
                        return; // stop if validation fails
                    }

                    e.preventDefault();

                    $.ajax({
                        url: form.attr('action'),
                        method: 'POST',
                        data: formData,
                        beforeSend:function(){ 
                            $('#loading_response').addClass('d-block');
                            $('#loading_response').removeClass('d-none');
                        },
                        success: function (res) {
                            $('#loading_response').addClass('d-none');
                            $('#loading_response').removeClass('d-block');
                            if (res.status === 'success') {
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Login Successful',
                                    text: 'Redirecting...',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                setTimeout(() => {
                                    window.location.href = res.redirect;
                                }, 1500);

                            } else {
                                if(res.redirect != ''){
                                    Swal.fire({
                                        icon: 'error',
                                        title: res.title,
                                        text: res.message,
                                        timer: 3500,
                                        showConfirmButton: false
                                    });

                                    setTimeout(() => {
                                        window.location.href = res.redirect;
                                    }, 3500);

                                }else{
                                    Swal.fire({
                                        icon: 'error',
                                        title: res.title,
                                        text: res.message,
                                        confirmButtonColor: '#d33'
                                    });
                                }
                                
                            }
                        },
                        error: function (xhr) {
                            console.log("Error : "+xhr);
                            $('#loading_response').addClass('d-none');
                            $('#loading_response').removeClass('d-block');

                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let errorText = '';

                                $.each(errors, function (key, value) {
                                    errorText += value[0] + '\n';
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorText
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
            });
            
            */

            let step = 1;
            $('#btn_forgetpwd').on('click',function(){
                console.log('Click Button');
               
                let htmlElement = `
                                    <div class="row">
                                      <div class="col-12 col-md-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control custom-input" placeholder="Enter Your Email Address" name="username">
                                        </div>
                                      </div>
                                   </div>`;                                    
                                   
                //startOtpTimer();                    
                FormModelDetails('Forget Password', htmlElement, 'Cancel', 'Next', 0, '', 'POST','modal-md');
                            
            });
                       

            $('#formModalRooute').submit(function(e){

                e.preventDefault();

                var formData = $(this).serialize();
                var user_id = $('#formPageId').val();
                //alert();
                if(step === 1){

                    $.ajax({

                        url: '{{ route("forgot.password") }}',
                        method: 'POST',
                        data: formData,

                        success: function (res) {

                            if(res.status === 'otp_sent'){

                                $('.modal-backdrop').remove();
                                $('body').removeClass('modal-open');
                                $('body').css('padding-right', '');

                                let htmlElement = `<div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control custom-input"
                                            placeholder="Enter OTP" name="otp">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6"></div>
                                    <div class="col-12 col-md-6 text-right">
                                        <button type="button" id="resendOtpBtn" class="btn head-btn2 mb-3 d-none">
                                            Resend OTP
                                        </button>
                                    </div>
                                    <div class="col-12 col-md-12 text-center mt-2">
                                        <span id="otp_timer" class="text-danger fw-bold"></span>
                                    </div>

                                </div>`;

                                $('#formPageId').val(res.user_id);
                                step = 2;

                                Swal.fire({
                                    title: 'Success',
                                    text: "OTP sent successfully!",
                                    icon: 'success',
                                    showCancelButton: false,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'Ok'
                                }).then((result) => {

                                    FormModelDetails(
                                        'OTP Verification',
                                        htmlElement,
                                        'Cancel',
                                        'Next',
                                        res.user_id,
                                        '',
                                        'POST',
                                        'modal-md'
                                    );

                                    startOtpTimer(300);

                                });

                            }else{
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    //position: "bottom-end",
                                    text: res.message
                                });

                            }

                        },

                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                //position: "bottom-end",
                                text: xhr.responseJSON?.message || 'Step 1 - Something went wrong!'
                            });
                            //alert(xhr.responseJSON?.message || 'Step 1 - Something went wrong!');

                        }

                    });

                }


                /*
                STEP 2
                */

                else if(step === 2){
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                    $('body').css('padding-right', '');
                    $.ajax({

                        url: '{{ route("verify.resetotp") }}',
                        method: 'POST',
                        data: formData + '&user_id=' + user_id,

                        success: function (res) {

                            if(res.status === 'verified'){

                                let htmlElement2 = `<div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="form-group position-relative">
                                                <input type="password" 
                                                    class="form-control custom-input pr-5" 
                                                    placeholder="Enter New Password" 
                                                    name="newpassword" 
                                                    id="newpassword">

                                                <span toggle="#newpassword"
                                                    class="fa fa-eye toggle-password"
                                                    style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;">
                                                </span>
                                            </div>
                                        </div>
                                    </div>`;

                                step = 3;

                                Swal.fire({
                                    title: 'Success',
                                    text: "Please enter your new password!",
                                    icon: 'success',
                                    showCancelButton: false,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'Ok'
                                }).then((result) => {

                                    FormModelDetails(
                                        'New Password',
                                        htmlElement2,
                                        'Cancel',
                                        'Submit',
                                        user_id,
                                        '',
                                        'POST',
                                        'modal-md'
                                    );

                                });

                            }else{

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    //position: "bottom-end",
                                    text: res.message
                                });

                            }

                        },

                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                //position: "bottom-end",
                                text: xhr.responseJSON?.message || 'Step 2 - Something went wrong!'
                            });
                            //alert(xhr.responseJSON?.message || 'Step 2 - Something went wrong!');

                        }

                    });

                }


                /*
                STEP 3
                */

                else if(step === 3){
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open');
                    $('body').css('padding-right', '');
                    $.ajax({

                        url: '{{ route("reset.password") }}',
                        method: 'POST',
                        data: formData + '&user_id=' + user_id,

                        success: function (res) {

                            if(res.status === 'success'){

                                $('#formPageId').val('');

                                Swal.fire({
                                    title: 'Success',
                                    text: "Password reset successfully!",
                                    icon: 'success',
                                    showCancelButton: false,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'Ok'
                                }).then((result) => {

                                    location.reload();

                                });

                            }else{

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    //position: "bottom-end",
                                    text: res.message
                                });

                            }

                        },

                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                //position: "bottom-end",
                                text: xhr.responseJSON?.message || 'Step 3 - Something went wrong!'
                            });
                            //alert(xhr.responseJSON?.message || 'Step 3 - Something went wrong!');

                        }

                    });

                }

            }); 


            let timer = null;
            let timeLeft = 0;
            function startOtpTimer(duration = 300) {
                // clear previous timer
                if (timer) {
                    clearInterval(timer);
                }
                timeLeft = duration;
                timer = setInterval(function () {
                    let minutes = Math.floor(timeLeft / 60);
                    let seconds = timeLeft % 60;
                    seconds = seconds < 10 ? '0' + seconds : seconds;
                    $('#otp_timer').text('OTP expires in ' + minutes + ':' + seconds);
                    timeLeft--;
                    if (timeLeft < 0) {
                        clearInterval(timer);
                        $('#otp_timer').text('OTP expired');
                        $('#resendOtpBtn').removeClass('d-none');
                    }
                }, 1000);
            }


            //startOtpTimer();
            $('#resendOtpBtn').click(function(){

                let userId = $('input[name="user_id"]').val();
                $.ajax({
                    url: "{{ route('frontend.resendOtpFp') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        user_id: userId
                    },
                    beforeSend:function(){ 
                        $('#loading_response').addClass('d-block');
                        $('#loading_response').removeClass('d-none');
                    },
                    success:function(res){
                        
                        $('#loading_response').addClass('d-none');
                        $('#loading_response').removeClass('d-block');

                        if(res.status === 'success'){

                            Swal.fire({
                                icon:'success',
                                title:'OTP Sent',
                                text:'New OTP has been sent to your phone..!!'
                            });

                            $('#resendOtpBtn').addClass('d-none');

                            timeLeft = 300;
                            startOtpTimer();
                        }
                    }
                });

            });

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
        });

    </script>
@endpush
