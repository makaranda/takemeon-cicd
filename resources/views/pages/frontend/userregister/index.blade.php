@extends('layouts.frontend')

@section('content')


<!-- Hero area Start-->
<div class="slider-area ">
    <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{ url('public/assets/frontend/img/hero/about.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>User Register</h2>
                    </div>
                </div>
                <div class="col-xl-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">User Register</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Hero area End -->

<!-- Register Area Start -->

<section class="login-section d-flex align-items-center mt-5 mb-5">
    <div class="container">
        <div class="row no-gutters justify-content-center overflow-hidden ">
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
                <h3 class="font-weight-bold mb-4">Sign up to takemeon.lk</h3>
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

                <form action="{{ route('frontend.userregisterform') }}" id="userRegisterForm" method="POST" class="register-form-box">
                        @csrf
                    <input type="hidden" placeholder="Enter Address" value="{{ old('address','') }}" name="address" class="form-control custom-input"/>    
                    <!-- Single Input Fields -->
                    <div class="input-box">
                        <div class="form-group">
                            <input type="text" placeholder="Enter full name" value="{{ old('full_name') }}" name="full_name" class="form-control custom-input" required>
                        </div>
                        <div class="form-group">
                            <input type="email"
                            id="email"
                            placeholder="Enter Email Address" 
                            value="{{ old('email') }}" 
                            name="email" 
                            class="form-control custom-input" 
                            data-parsley-type="email"
                            data-parsley-required-if-empty="#phone_number"
                            data-parsley-validate-if-empty="true"
                            >
                        </div>
                        <div class="form-group">
                            <input type="number" 
                                placeholder="Enter Phone Number" 
                                id="phone_number"
                                value="{{ old('phone_number') }}" 
                                name="phone_number" 
                                class="form-control custom-input" 
                                minlength="10" 
                                data-parsley-minlength="10" 
                                maxlength="10" 
                                data-parsley-maxlength="10"
                                inputmode="numeric"
                                data-parsley-pattern="^[0-9]{10}$"
                                data-parsley-pattern-message="Phone number must contain exactly 10 digits"
                                data-parsley-required-if-empty="#email"
                                data-parsley-validate-if-empty="true"
                                >
                        </div>
                        <div class="form-group">
                            <input type="text" 
                                placeholder="Enter Username" 
                                value="{{ old('username') }}" 
                                name="username" 
                                class="form-control custom-input" 
                                required 
                                data-parsley-required-message="Username is required">
                        </div>
                        <div class="form-group position-relative">
                            <input type="password"
                                id="password"
                                placeholder="Enter Password"
                                name="password"
                                class="form-control custom-input pr-5"
                                required
                                minlength="6"
                                data-parsley-minlength="6"
                                data-parsley-pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).+$"
                                data-parsley-pattern-message="Password must contain letters, numbers, and symbols">

                            <span toggle="#password" class="fa fa-eye toggle-password"></span>
                        </div>

                        <div class="form-group position-relative">
                            <input type="password"
                                id="confirm_password"
                                placeholder="Confirm Password"
                                name="confirm_password"
                                class="form-control custom-input pr-5"
                                required
                                data-parsley-equalto="#password"
                                data-parsley-equalto-message="Passwords do not match">

                            <span toggle="#confirm_password" class="fa fa-eye toggle-password"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-12 d-ruby text-center">
                            <button type="submit"
                                    class="btn head-btn1 mb-3 float-right">
                                Signup
                            </button>

                        </div>
                        <div class="col-12 col-md-12">
                            <div class="text-center">
                                <p class="mb-2">or Register with</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('google.login') }}" class="d-flex align-items-center justify-content-center">
                                    <svg viewBox="-3 0 262 262" width="25px" class="ml-5" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622 38.755 30.023 2.685.268c24.659-22.774 38.875-56.282 38.875-96.027" fill="#4285F4"></path><path d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055-34.523 0-63.824-22.773-74.269-54.25l-1.531.13-40.298 31.187-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1" fill="#34A853"></path><path d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82 0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602l42.356-32.782" fill="#FBBC05"></path><path d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0 79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251" fill="#EB4335"></path></g></svg>
                                Google
                                </a>
                                <a href="{{ route('linkedin.login') }}" class="d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25px" viewBox="0 0 24 24" fill="#0A66C2" class="ml-5">
                                        <path d="M20.447 20.452H17.21V14.88c0-1.33-.026-3.042-1.854-3.042-1.856 0-2.14 1.45-2.14 2.948v5.666H9.08V9h3.112v1.561h.045c.434-.82 1.494-1.685 3.074-1.685 3.29 0 3.894 2.165 3.894 4.981v6.595zM5.337 7.433a1.812 1.812 0 110-3.624 1.812 1.812 0 010 3.624zM6.98 20.452H3.69V9h3.29v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.728v20.544C0 23.226.792 24 1.771 24h20.451C23.2 24 24 23.226 24 22.272V1.728C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                Linkedin
                                </a>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <hr>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="mb-2">Already have an account..?</p>
                        <a href="{{ route('frontend.userlogin') }}" class="btn head-btn2 px-4">
                            Login
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</section>

<!-- Register Area End -->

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

        /* Default position */
        #password ~ .toggle-password,
        #confirm_password ~ .toggle-password{
            top:50%;
            position:absolute; 
            right:15px; 
            transform:translateY(-50%); 
            cursor:pointer;
        }

        /* When Parsley validation error appears */
        #password.parsley-error ~ .toggle-password,
        #confirm_password.parsley-error ~ .toggle-password{
            top:36%;
            position:absolute; 
            right:15px; 
            transform:translateY(-50%); 
            cursor:pointer;
        }

    </style>
@endpush

@push('scripts')
    <script>
        $(document).on('click', '.toggle-password', function () {

            // toggle icon
            $(this).toggleClass('fa-eye fa-eye-slash');

            // get related input
            let input = $($(this).attr('toggle'));

            // toggle type
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }
        });
        
        /*window.Parsley.addValidator('requiredIfEmpty', {
            requirementType: 'string',
        
            validateString: function (value, requirement) {
                const otherValue = $(requirement).val();
        
                return $.trim(value) !== '' || $.trim(otherValue) !== '';
            },
        
            messages: {
                en: 'Please enter either an email address or phone number.'
            }
        });

       
        let form = $('#userRegisterForm');
        //form.parsley();
        form.parsley().on('field:error field:success', function () {

            // Password field
            if ($('#password').hasClass('parsley-error')) {
                $('#password').closest('.form-group').find('.toggle-password').css('top', '36%');
            } else {
                $('#password').closest('.form-group').find('.toggle-password').css('top', '50%');
            }

            // Confirm password field
            if ($('#confirm_password').hasClass('parsley-error')) {
                $('#confirm_password').closest('.form-group').find('.toggle-password').css('top', '36%');
            } else {
                $('#confirm_password').closest('.form-group').find('.toggle-password').css('top', '50%');
            }

        });
        */
        $(document).ready(function() {
            
            
            // Register this before calling form.parsley()
            window.Parsley.addValidator('requiredIfEmpty', {
                requirementType: 'string',
        
                validateString: function (value, requirement) {
                    const currentValue = $.trim(value || '');
                    const otherValue = $.trim($(requirement).val() || '');
        
                    return currentValue !== '' || otherValue !== '';
                },
        
                messages: {
                    en: 'Please enter either an email address or phone number.'
                }
            });
        
            const form = $('#userRegisterForm');
            const parsleyForm = form.parsley();
        
            // Revalidate both fields when either value changes
            $('#email, #phone_number').on('input change', function () {
                $('#email').parsley().validate();
                $('#phone_number').parsley().validate();
            });
            
            form.find('input').on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    form.trigger('submit');
                }
            });
        
            form.on('submit', function (e) {
                e.preventDefault();
        
                parsleyForm.validate();
        
                if (!parsleyForm.isValid()) {
                    console.log('Parsley validation error');
                    return;
                }
        
                console.log('User Reg Form Submit');
        
                const formData = form.serialize();
                const btn = form.find('button[type="submit"]');
        
                btn.prop('disabled', true).text('Processing...');
        
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: formData,
        
                    beforeSend: function () {
                        $('#loading_response')
                            .removeClass('d-none')
                            .addClass('d-block');
                    },
                    success: function (res) {
                        $('#loading_response')
                            .removeClass('d-block')
                            .addClass('d-none');
                            
                        console.log('reg success status: ',res.status);  
                        console.log('reg success message: ',res.message);     
        
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                html: res.message,
                                confirmButtonColor: '#3085d6'
                            }).then(function () {
                                window.location.href = res.redirect;
                            });
                        } else {
                            btn.prop('disabled', false).text('Signup');
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message || 'Something went wrong!',
                                confirmButtonColor: '#d33'
                            });
                        }
                    },
        
                    error: function (xhr) {
                        $('#loading_response')
                            .removeClass('d-block')
                            .addClass('d-none');
        
                        btn.prop('disabled', false).text('Signup');
        
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            let errorText = '';
        
                            $.each(errors, function (key, messages) {
                                errorText += messages[0] + '\n';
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
                                text: xhr.responseJSON?.message ||
                                      'Server error. Please try again!'
                            });
                        }
                    }
                });
            });
            
            
            
            /*form.on('submit', function (e) {
                e.preventDefault();

                // Validate first
                if (!form.parsley().isValid()) {
                    console.log('Parsley js Error');
                    return; // stop if validation fails
                }
                
                console.log('User Reg Form Submit');

                let formData = form.serialize();
                let btn = form.find('button[type="submit"]');
        
                btn.prop('disabled', true).text('Processing...');

                $.ajax({
                    //url: form.attr('action'),
                    url: "{{ route('frontend.userregisterform') }}",
                    method: 'POST',
                    data: formData,
                    beforeSend:function(){ 
                        $('#loading_response').addClass('d-block');
                        $('#loading_response').removeClass('d-none');
                    },
                    success: function (res) {
                        console.log('User Reg Success');
                        
                        $('#loading_response').addClass('d-none');
                        $('#loading_response').removeClass('d-block');
                        
                        if (res.status === 'success') {

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message,
                                confirmButtonColor: '#3085d6'
                            }).then(() => {
                                window.location.href = res.redirect;
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message || 'Something went wrong!',
                                confirmButtonColor: '#d33'
                            });

                            btn.prop('disabled', false).text('Signup');
                        }
                    },

                    error: function (xhr) {
                        
                        $('#loading_response').addClass('d-none');
                        $('#loading_response').removeClass('d-block');

                        btn.prop('disabled', false).text('Signup');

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
                                text: xhr.responseJSON.message || 'Server error. Please try again! 500'
                            });

                        }
                    }
                });
            
            });*/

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
