<?php

namespace App\Http\Controllers\admin;

use App\Helpers\SmsHelper;
use App\Helpers\EmailHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Contracts\Provider;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        //dd($admin);
         if (!empty($admin->role) && $admin->id > 0) {
               //dd($admin);
             return redirect()->route('admin.dashboard');
         } else {
            return view('pages.frontend.login.index');
        }
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function userLogin()
    {
        return view('pages.frontend.userlogin.index');
    }

    // public function userResetPassword(Request $request)
    // {
    //     $request->validate([
    //         'formResetPwd' => 'required|string|max:255',
    //     ]);

    //     $input = $request->input('formResetPwd');
    //     $user = User::where('email', $input)
    //                 ->orWhere('username', $input)
    //                 ->first();

    //     if (!$user) {
    //         return response()->json(['status' => 'error', 'message' => 'User not found.']);
    //     }
    //     // Generate 6-digit OTP
    //     $otp = rand(100000, 999999);
    //     SmsHelper::sendOtp($user->phone, $otp);

    //     // Save OTP in cache or DB
    //     $user->otp = $otp;
    //     $user->otp_expires_at = now()->addMinutes(5);
    //     $user->save();

    //     // Simulate SMS sending (replace with actual SMS gateway)
    //     // You should replace this with your SMS API (e.g. Twilio, Nexmo, etc.)
    //     Log::info("OTP for {$user->phone}: $otp");

    //     return response()->json([
    //         'status' => 'otp_sent',
    //         'message' => 'OTP sent to registered phone number.',
    //         'user_id' => $user->id
    //     ]);
    // }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($request->user_id);

        if (!$user || $user->otp != $request->otp || now()->gt($user->otp_expires_at)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        }

        // Generate new random password
        $newPassword = Str::random(8);
        SmsHelper::send($user->phone, "Hi,\nyour new password is: {$newPassword}\n\nThanks,\nTakemeon.LK Team");
        $user->password = Hash::make($newPassword);
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        // Simulate SMS sending of new password (replace with actual gateway)
        Log::info("New password for {$user->phone}: $newPassword");

        return response()->json(['status' => 'success', 'message' => 'New password has been sent to your phone.']);
    }


    public function userResetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|email'
        ], [
            'username.required' => 'Email is required',
            'username.email' => 'Please enter a valid email address'
        ]);

        $input = $request->username;

        $user = User::where('email',$input)
                    ->orWhere('username',$input)
                    ->first();

        if(!$user){
            return response()->json([
                'status'=>'error',
                'message'=>'User not found'
            ]);
        }

        Session::put('forget_user_id' , $user->id);

        $otp = rand(100000,999999);

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        SmsHelper::sendOtp($user->phone,$otp);

        return response()->json([
            'status'=>'otp_sent',
            'user_id'=>$user->id
        ]);
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'otp'=>'required',
            'user_id'=>'required'
        ]);

        $user = User::find($request->user_id);

        if(!$user || $user->otp != $request->otp){
            return response()->json([
                'status'=>'error',
                'message'=>'Invalid OTP'
            ]);
        }

        if(now()->gt($user->otp_expires_at)){
            return response()->json([
                'status'=>'error',
                'message'=>'OTP expired'
            ]);
        }

        Session::forget('forget_user_id');

        return response()->json([
            'status'=>'verified'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'user_id'=>'required',
            'newpassword'=>'required|min:6'
        ]);

        $user = User::find($request->user_id);

        if(!$user){
            return response()->json([
                'status'=>'error',
                'message'=>'User not found'
            ]);
        }

        $user->password = Hash::make($request->newpassword);
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json([
            'status'=>'success',
            'message'=>'Password reset successful'
        ]);
    }

    public function userLoginSubmit(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Email, phone number, or username is required.',
            'password.required' => 'Password is required.',
        ]);
    
        $login = trim($request->input('username'));
        $password = $request->input('password');
    
        // Search email, phone, or username.
        $user = User::where(function ($query) use ($login) {
            $query->where('email', $login)
                  ->orWhere('phone', $login)
                  ->orWhere('username', $login);
        })->first();
    
        if (!$user) {
            return response()->json([
                'status'   => 'error',
                'title'    => 'User Not Found',
                'message'  => 'No account was found with this email, phone number, or username.',
                'redirect' => '',
                'user_id'  => '',
            ]);
        }
    
        if (!Hash::check($password, $user->password)) {
            return response()->json([
                'status'   => 'error',
                'title'    => 'Incorrect Password',
                'message'  => 'The password you entered is incorrect. Please try again.',
                'redirect' => '',
                'user_id'  => $user->id,
            ]);
        }
    
        // User has not completed OTP verification.
        if ((int) $user->status === 0 && !empty($user->otp)) {
            return response()->json([
                'status'   => 'error',
                'title'    => 'User Not Verified',
                'message'  => 'Your account is not verified. Please complete OTP verification.',
                'redirect' => route('frontend.verifyOtpForm', $user->id),
                'user_id'  => $user->id,
            ]);
        }
    
        // Account is not activated.
        if ((int) $user->status === 0 && empty($user->otp)) {
            return response()->json([
                'status'   => 'error',
                'title'    => 'Account Not Activated',
                'message'  => 'Your account has not been activated. Please contact the site administrator.',
                'redirect' => '',
                'user_id'  => $user->id,
            ]);
        }
    
        // Password was already checked above.
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
    
        switch ($user->role) {
            case 'admin':
                $redirect = route('admin.dashboard');
                break;
    
            case 'candidate':
                $redirect = route('candidate.dashboard');
                break;
    
            case 'company':
                $redirect = route('company.dashboard');
                break;
    
            default:
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
    
                return response()->json([
                    'status'   => 'error',
                    'title'    => 'Invalid User Role',
                    'message'  => 'Your account does not have a valid user role.',
                    'redirect' => '',
                    'user_id'  => $user->id,
                ]);
        }
    
        return response()->json([
            'status'   => 'success',
            'title'    => 'Login Successful',
            'message'  => 'You have successfully logged in.',
            'redirect' => $redirect,
            'user_id'  => $user->id,
        ]);
    }
/*
    public function userLoginSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $login = $request->input('username');
        $password = $request->input('password');

        //$fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Check user exists
        $user = User::where($fieldType, $login)->first();


        if (!$user) {
            return response()->json([
                'status' => 'error',
                'title' => 'User Not Found',
                'message' => 'User not found. Please check your email or username.',
                'redirect' => '',
                'user_id' => $user->id ?? ''
            ]);
        }

        // Check password
        if (!Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'title' => 'Incorrect password',
                'message' => 'Incorrect password. Please try again.',
                'redirect' => '',
                'user_id' => $user->id ?? ''
            ]);
        }

        if ($user->status == 0 && $user->otp != '') {
            $redirect = route('frontend.verifyOtpForm',$user->id);
            return response()->json([
                'status' => 'error',
                'title' => 'User Not Verified',
                'message' => 'Your account is not verified. Please complete OTP verification.',
                'redirect' => $redirect,
                'user_id' => $user->id
            ]);
        }

        if($user->status == 0 && $user->otp == ''){
            return response()->json([
                'status' => 'error',
                'title' => 'User Not Activate',
                'message' => 'Your account is not verified. But Not Activated, Please Contact Site Admin',
                'redirect' => '',
                'user_id' => $user->id
            ]);
        }

        // Attempt login
        if (Auth::attempt([$fieldType => $login, 'password' => $password])) {
            
            if(Auth::user()->role === 'admin'){
                $redirect = route('admin.dashboard');
            }elseif(Auth::user()->role === 'candidate'){
                $redirect = route('candidate.dashboard');
            }else{
                $redirect = route('company.dashboard');
            }

            //  $redirect = (Auth::user()->role === 'admin')
            // ? route('admin.dashboard')
            // : route('candidate.dashboard');

            // if (Auth::user()->role === 'admin') {
            //     return redirect()->route('admin.dashboard');
            // }

            //return redirect()->route('candidate.dashboard');
            return response()->json([
                'status' => 'success',
                'redirect' => $redirect,
                'user_id' => $user->id
            ]);
        }

        
    }
    */

    // public function userLoginSubmit(Request $request)
    // {
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required'
    //     ]);

    //     $login = $request->input('username');
    //     $password = $request->input('password');

    //     $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    //     if (Auth::attempt([$fieldType => $login, 'password' => $password])) {

    //         if (Auth::user()->role === 'admin') {
    //             return response()->json([
    //                 'status' => 'success',
    //                 'redirect' => route('admin.dashboard')
    //             ]);
    //         } elseif (Auth::user()->role === 'candidate') {
    //             return response()->json([
    //                 'status' => 'success',
    //                 'redirect' => route('candidate.dashboard')
    //             ]);
    //         }

    //         return response()->json([
    //             'status' => 'success',
    //             'redirect' => url('/')
    //         ]);
    //     }

    //     return response()->json([
    //         'status' => 'error',
    //         'message' => 'Invalid Credentials'
    //     ]);

    // }

    public function userRegister()
    {
        return view('pages.frontend.userregister.index');
    }

    public function userRegisterSubmit(Request $request)
    {
        $otp = rand(100000, 999999);
        $loginURL = route('frontend.userlogin');

        $setting = Setting::first();

        try {
            /*
            $validator = Validator::make($request->all(), [
                'full_name' => 'required|string|max:255',
                //'username' => 'required|string|max:255|unique:users',
                'username' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email|required_without:phone_number',
                'phone_number' => 'nullable|max:20|unique:users,phone',
                'address' => 'nullable|max:150',
                'password' => 'required|string|min:8',
                'confirm_password' => 'required|same:password',
            ]);
            */
            $validator = Validator::make($request->all(), [
                            'full_name' => [
                                'required',
                                'string',
                                'max:255',
                            ],
                        
                            'username' => [
                                'required',
                                'string',
                                'max:255',
                                'unique:users,username',
                            ],
                        
                            'email' => [
                                'nullable',
                                'required_without:phone_number',
                                'email',
                                'max:255',
                                'unique:users,email',
                            ],
                        
                            'phone_number' => [
                                'nullable',
                                'required_without:email',
                                'regex:/^[0-9]{10}$/',
                                'unique:users,phone',
                            ],
                        
                            'address' => [
                                'nullable',
                                'string',
                                'max:150',
                            ],
                        
                            'password' => [
                                'required',
                                'string',
                                'min:8',
                            ],
                        
                            'confirm_password' => [
                                'required',
                                'same:password',
                            ],
                        ], [
                            'email.required_without' =>
                                'Please enter either an email address or phone number.',
                        
                            'phone_number.required_without' =>
                                'Please enter either a phone number or email address.',
                        
                            'phone_number.regex' =>
                                'The phone number must contain exactly 10 digits.',
                        ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'validation_error',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $email = $request->filled('email')
                ? strtolower(trim($request->email))
                : null;
            
            $phoneNumber = $request->filled('phone_number')
                ? preg_replace('/\D+/', '', $request->phone_number)
                : null;

            /*
            $user = DB::transaction(function () use ($request, $otp) {

                $slug = $this->generateUniqueSlug($request->full_name);

                $user = User::create([
                    'name' => $request->full_name,
                    'username' => $request->username,
                    'email' => $email,
                    'phone' => $phoneNumber,
                    'password' => Hash::make($request->password),
                    'slug' => $slug,
                    'role' => 'candidate',
                    'status' => 0,
                    'otp' => $otp,
                    'otp_expires_at' => now()->addMinutes(5),
                ]);

                $user->detail()->create([
                    'mobile'  => $request->phone_number,
                    'address' => $request->address ?? '',
                ]);
                Session::put('register_password_'.$user->id, $request->password);

                return $user;
            });
            */
            $user = DB::transaction(function () use (
                $request,
                $otp,
                $email,
                $phoneNumber
            ) {
                $slug = $this->generateUniqueSlug($request->full_name);
    
                $user = User::create([
                    'name' => trim($request->full_name),
                    'username' => trim($request->username),
                    'email' => $email,
                    'phone' => $phoneNumber,
                    'password' => Hash::make($request->password),
                    'slug' => $slug,
                    'role' => 'candidate',
                    'status' => 0,
                    'otp' => $otp,
                    'otp_expires_at' => now()->addMinutes(5),
                ]);
    
                $user->detail()->create([
                    'mobile' => $phoneNumber,
                    'address' => $request->address ?? '',
                ]);
    
                Session::put(
                    'register_password_' . $user->id,
                    $request->password
                );
    
                return $user;
            });
            
            $smsSent = null;
            $userEmailSent = null;
            $adminEmailSent = null;

            if ($phoneNumber) {
                // Send SMS to user
                SmsHelper::send($request->phone_number, "Hi {$request->full_name},\nYou have successfully registered here,
            \nYour OTP is: {$otp}\nValid for 5 minutes.
    \nUsername: {$request->username}\nEmail: {$request->email}\nPassword: {$request->password}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");
            
            }
            
            if ($email) {
                // Send Email to User
                $userEmailSent = EmailHelper::sendMail(
                    $request->email,
                    'Welcome to ' . env('APP_NAME'),
                    'templates.email.user_registration_message',
                    [
                        'user' => $user,
                        'otp' => $otp,
                        'password' => $request->password,
                        'loginURL' => $loginURL,
                        'setting' => $setting
                    ]
                );
            }

            // Send Email to Admin
            $adminEmailSent = EmailHelper::sendMail(
                $setting->email_address,
                'New User Registration - ' . env('APP_NAME'),
                'templates.email.user_registration_message_admin',
                [
                    'user' => $user,
                    'otp' => $otp,
                    'password' => $request->password,
                    'loginURL' => $loginURL,
                    'setting' => $setting
                ]
            );

            /*if (!$userEmailSent) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'if you have not received the email, please check your spam folder or sms, if not contact website admin.'
                ], 500);
            }*/
            
            $extraMsg = '';
            
            if ($email && $userEmailSent) {
                $extraMsg = '<br>Please check your email inbox and spam folder. '
                          . 'If you have not received the email, please contact the website administrator.';
            } elseif ($phoneNumber && $smsSent) {
                $extraMsg = '<br>Please check your SMS messages. '
                          . 'If you have not received the OTP, please contact the website administrator.';
            } elseif ($email == '' || $phoneNumber == '') {
                $extraMsg = '<br>We could not confirm OTP delivery. '
                          . 'Please contact the website administrator.';
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Registration successful! OTP sent.'.$extraMsg,
                'redirect' => route('frontend.verifyOtpForm', $user->id)
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }
//     public function userRegisterSubmit(Request $request)
//     {
//         $loginURL = route('frontend.userlogin');
//         $otp = rand(100000, 999999);

//         $request->validate([
//             'full_name' => 'required|string|max:255',
//             'username' => 'required|string|max:255|unique:users',
//             'email' => 'required|string|email|max:255|unique:users',
//             'phone_number' => 'nullable|max:20',
//             'address' => 'nullable|max:150',
//             'password' => 'required|string|min:8',
//             'confirm_password' => 'required|same:password',
//         ]);
//         //dd($request->all());
//         if (User::where('username', $request->username)->exists()) {
//             return redirect()->back()->withErrors(['username' => 'Username already exists.']);
//         }

//         $user = null;
//         $user = DB::transaction(function () use ($request, $otp) {
//         $slug = $this->generateUniqueSlug($request->full_name);
//             $user = User::create([
//                 'name' => $request->full_name ?? 'User',
//                 'username' => $request->username,
//                 'email' => $request->email ?? '',
//                 'phone' => $request->phone_number,
//                 'password' => Hash::make($request->password),
//                 'slug' => $slug,
//                 'role' => 'candidate',
//                 'status' => 0,
//                 'otp' => $otp,
//                 'otp_expires_at' => Carbon::now()->addMinutes(5), // 5 min expiry
//             ]);

//             $user->detail()->create([
//                 'mobile'  => $request->phone_number,
//                 'address' => $request->address ?? '',
//             ]);

//             return $user;

//         });

//         SmsHelper::send($request->phone_number, "Hi {$request->full_name},\nYou have successfully registered here,
//         \nYour OTP is: {$otp}\nValid for 5 minutes.
// \nUsername: {$request->username}\nEmail: {$request->email}\nPassword: {$request->password}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");


//         return redirect()->route('frontend.verifyOtpForm', $user->id)->with('success', 'OTP sent to your phone.');
//     }

    private function generateUniqueSlug($username)
    {
        $slug = Str::slug($username);
        $originalSlug = $slug;
        $count = 1;

        while (User::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    public function verifyOtpForm(Request $request,$id)
    {
        $user = User::findOrFail($id);
        //dd($user);
        $remainingSeconds = 0;

        if ($user->otp_expires_at) {
            $remainingSeconds = Carbon::now()->diffInSeconds($user->otp_expires_at, false);
        }

        

        $remainingSeconds = max(0, $remainingSeconds);

        return view('pages.frontend.userregister.verify', compact('id','remainingSeconds'));
    }

    public function resendOtp(Request $request)
    {
        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ]);
        }

        $otp = rand(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(5);
        $user->save();

        $loginURL = route('frontend.userlogin');
        // Get password from session
        $password = Session::get('register_password_'.$user->id) ?? '';
        // Send SMS
        SmsHelper::send($user->phone, "Hi {$user->name},\nYou have successfully registered here,
        \nYour OTP is: {$otp}\nValid for 5 minutes.
\nUsername: {$user->username}\nEmail: {$user->email}\nPassword: {$password}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");


        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent successfully'
        ]);
    }

    
    public function resendOtpFp(Request $request)
    {

        $user_id = Session::get('forget_user_id') ?? '';
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ]);
        }

        $otp = rand(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(5);
        $user->save();

        //$loginURL = route('frontend.userlogin');
        // Get password from session
        //$password = Session::get('register_password_'.$user->id) ?? '';
        // Send SMS

        SmsHelper::sendOtp($user->phone,$otp);
//         SmsHelper::send($user->phone, "Hi {$user->name},\nYou have successfully registered here,
//         \nYour OTP is: {$otp}\nValid for 5 minutes.
// \nUsername: {$user->username}\nEmail: {$user->email}\nPassword: {$password}\nLogin URL: {$loginURL}\n\nPlease login to your account.\n\nIf you have any questions, feel free to contact us.\n\nThanks,\nTakemeon Team");

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent successfully'
        ]);
    }
    

    public function verifyOtpSubmit(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'otp' => 'required|digits:6'
        ]);

        $user = User::find($request->user_id);

        // Check OTP expiry
        if (Carbon::now()->gt($user->otp_expires_at)) {

            return response()->json([
                'status' => 'error',
                'message' => 'OTP expired. Please click Resend OTP.'
            ]);

        }

        if ($user->otp_attempts >= 5) {
            return response()->json([
                'status' => 'error',
                'message' => 'Too many attempts. Please request a new OTP.'
            ]);
        }

        // Check OTP match
        if ($user->otp != $request->otp) {

            return response()->json([
                'status' => 'error',
                'message' => 'Invalid OTP entered.'
            ]);

        }

        // OTP verified successfully
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->status = 1;
        $user->save();

        // Remove session password
        Session::forget('register_password_'.$user->id);

        $redirect = '';
        Auth::login($user);
       
        $redirect = ($user->role === 'admin')
            ? route('admin.dashboard')
            : route('candidate.dashboard');

        

        return response()->json([
            'status' => 'success',
            'message' => 'Registration completed successfully.',
            'redirect' => $redirect ?? ''
        ]);
    }


    // public function login(Request $request)
    // {
    //     //userLoginSubmit
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required'
    //     ]);

    //     $login = $request->input('username');
    //     $password = $request->input('password');

    //     $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
    //     // Find user first
    //     $user = User::where($fieldType, $login)->first();

    //     if (!$user) {
    //         $redirect = route('admin.login');
    //         return response()->json([
    //             'status' => 'error',
    //             'title' => 'User Not Found',
    //             'message' => 'This User is not found in out system,please register as a new user',
    //             'redirect' => $redirect,
    //             'user_id' => $user->id ?? ''
    //         ]);
    //     }

    //     if ($user->status == 0 && $user->otp != '') {
    //         $redirect = route('frontend.verifyOtpForm',$user->id);
    //         return response()->json([
    //             'status' => 'error',
    //             'title' => 'User Not Verified',
    //             'message' => 'Your account is not verified. Please complete OTP verification.',
    //             'redirect' => $redirect,
    //             'user_id' => $user->id
    //         ]);
    //     }

    //     if($user->status == 0 && $user->otp == ''){
    //         return response()->json([
    //             'status' => 'error',
    //             'title' => 'User Not Activate',
    //             'message' => 'Your account is not verified. But Not Activated, Please Contact Site Admin',
    //             'redirect' => '',
    //             'user_id' => $user->id
    //         ]);
    //     }

    //     // Attempt login
    //     //dd($fieldType);
        
    //     if (Auth::attempt([$fieldType => $login, 'password' => $password])) {
    //         if (Auth::user()->role === 'admin') {
    //             return redirect()->route('admin.dashboard');
    //         }
    //         //return redirect()->route('customer.dashboard');
    //     }

    //     return back()->withErrors(['username' => 'Invalid Credentials']);

    //     // if (Auth::attempt([$fieldType => $login, 'password' => $password])) {
    //     //      $redirect = (Auth::user()->role === 'admin')
    //     //     ? route('admin.dashboard')
    //     //     : route('candidate.dashboard');
    //         // if (Auth::user()->role === 'admin') {
    //         //     return redirect()->route('admin.dashboard');
    //         // }

    //         //return redirect()->route('candidate.dashboard');
    //         // return response()->json([
    //         //     'status' => 'success',
    //         //     'redirect' => $redirect,
    //         //     'user_id' => $user->id
    //         // ]);
    //     //}

    //     // return response()->json([
    //     //     'status' => 'error',
    //     //     'message' => 'Have Something Error, Please contact site admin.'
    //     // ]);
    //     //return back()->withErrors(['username' => 'Invalid Credentials']);
    // }

    public function login(Request $request)
    {
        try {

            // Validation
            $request->validate([
                'username' => 'required',
                'password' => 'required'
            ]);

            $login = $request->username;
            $password = $request->password;

            // Detect login field
            $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL)
                ? 'email'
                : 'username';

            // Find user
            $user = User::where($fieldType, $login)->first();

            /*
            |--------------------------------------------------------------------------
            | User Not Found
            |--------------------------------------------------------------------------
            */
            if (!$user) {

                return response()->json([
                    'status' => 'error',
                    'title' => 'User Not Found',
                    'message' => 'This user is not found in our system. Please register as a new user.',
                    'redirect' => route('admin.login'),
                    'user_id' => ''
                ], 404);
            }

            /*
            |--------------------------------------------------------------------------
            | User Not Verified (OTP Pending)
            |--------------------------------------------------------------------------
            */
            if ($user->status == 0 && !empty($user->otp)) {

                return response()->json([
                    'status' => 'error',
                    'title' => 'User Not Verified',
                    'message' => 'Your account is not verified. Please complete OTP verification.',
                    'redirect' => route('frontend.verifyOtpForm', $user->id),
                    'user_id' => $user->id
                ], 403);
            }

            /*
            |--------------------------------------------------------------------------
            | User Not Activated
            |--------------------------------------------------------------------------
            */
            if ($user->status == 0 && empty($user->otp)) {

                return response()->json([
                    'status' => 'error',
                    'title' => 'User Not Activated',
                    'message' => 'Your account is inactive. Please contact site administrator.',
                    'redirect' => '',
                    'user_id' => $user->id
                ], 403);
            }

            /*
            |--------------------------------------------------------------------------
            | Login Attempt
            |--------------------------------------------------------------------------
            */
            if (Auth::attempt([
                $fieldType => $login,
                'password' => $password
            ])) {

                // Regenerate session
                $request->session()->regenerate();

                /*
                |--------------------------------------------------------------------------
                | Redirect By Role
                |--------------------------------------------------------------------------
                */
                if (Auth::user()->role === 'admin') {

                    $redirect = route('admin.dashboard');

                } elseif (Auth::user()->role === 'customer') {

                    $redirect = route('customer.dashboard');

                } elseif (Auth::user()->role === 'candidate') {

                    $redirect = route('candidate.dashboard');

                } else {

                    $redirect = url('/');
                }

                return response()->json([
                    'status' => 'success',
                    'title' => 'Login Successful',
                    'message' => 'Login successful. Redirecting...',
                    'redirect' => $redirect,
                    'user_id' => $user->id
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Invalid Credentials
            |--------------------------------------------------------------------------
            */
            return response()->json([
                'status' => 'error',
                'title' => 'Login Failed',
                'message' => 'Invalid username/email or password.',
                'redirect' => '',
                'user_id' => ''
            ], 401);

        } catch (\Illuminate\Validation\ValidationException $e) {

            /*
            |--------------------------------------------------------------------------
            | Validation Errors
            |--------------------------------------------------------------------------
            */
            return response()->json([
                'status' => 'error',
                'title' => 'Validation Error',
                'message' => 'Please fill all required fields.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            /*
            |--------------------------------------------------------------------------
            | General Errors
            |--------------------------------------------------------------------------
            */
            return response()->json([
                'status' => 'error',
                'title' => 'Server Error',
                'message' => $e->getMessage(),
                'redirect' => ''
            ], 500);
        }
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {

            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email',$googleUser->email)->first();

            if(!$user){

                $user = User::create([
                    'name'=>$googleUser->name,
                    'email'=>$googleUser->email,
                    'username'=>Str::slug($googleUser->name).rand(100,999),
                    'password'=>Hash::make(Str::random(16)),
                    'role'=>'candidate',
                    'status'=>1
                ]);

                UserDetail::create([
                    'user_id'=>$user->id
                ]);

            }

            Auth::login($user);

            return redirect()->route('candidate.dashboard');

        } catch (\Exception $e) {

            return redirect()->route('frontend.userlogin');

        }
    }

    public function redirectToLinkedin()
    {
        return Socialite::driver('linkedin')->redirect();
        // return Socialite::driver('linkedin')
        // ->scopes(['r_liteprofile']) 
        // ->redirect();
        
        // return Socialite::driver('linkedin')
        // ->setScopes(['openid', 'profile', 'email']) 
        // ->redirect();
    }

    public function handleLinkedinCallback(Request $request)
    {
        dd($request->all());
        try {

            $linkedinUser = Socialite::driver('linkedin')->user();
            
            //$provider = Socialite::driver('linkedin');
            //$linkedinUser = $provider->stateless()->user();

            //$provider = Socialite::driver('linkedin');
            //$linkedinUser = $provider->stateless()->user();
            //$linkedinUser = Socialite::driver('linkedin')->stateless()->user();

            $user = User::where('email',$linkedinUser->email)->first();

            if(!$user){

                $user = User::create([
                    'name'=>$linkedinUser->name,
                    'email'=>$linkedinUser->email,
                    'username'=>Str::slug($linkedinUser->name).rand(100,999),
                    'password'=>Hash::make(Str::random(16)),
                    'role'=>'candidate',
                    'status'=>1
                ]);

                UserDetail::create([
                    'user_id'=>$user->id
                ]);

            }

            Auth::login($user);

            return redirect()->route('candidate.dashboard');

        } catch (\Exception $e) {
             dd($e->getMessage());     
            return redirect()->route('frontend.userlogin');

        }
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {

            $facebookUser = Socialite::driver('facebook')->user();

            $user = User::where('email',$facebookUser->email)->first();

            if(!$user){

                $user = User::create([
                    'name'=>$facebookUser->name,
                    'email'=>$facebookUser->email,
                    'username'=>Str::slug($facebookUser->name).rand(100,999),
                    'password'=>Hash::make(Str::random(16)),
                    'role'=>'candidate',
                    'status'=>1
                ]);

                UserDetail::create([
                    'user_id'=>$user->id
                ]);

            }

            Auth::login($user);

            return redirect()->route('candidate.dashboard');

        } catch (\Exception $e) {

            return redirect()->route('frontend.userlogin');

        }
    }

    public function logoutdashboard(){
        Auth::logout();
        return redirect()->route('admin.login');        
    }

    public function logout()
    {
        Auth::logout();
    
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
            'type' => 'admin_logout',
            'redirect' => route('admin.login')
        ]);
    }

    public function userLogout()
    {
        Auth::logout();
        return redirect()->route('frontend.userlogin');
    }

}
