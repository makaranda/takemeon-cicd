<?php

namespace App\Http\Controllers\frontend;

use App\Helpers\VisitorHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MainSlider;
use App\Models\MusicTrack;
use App\Models\Page;
use App\Models\ContactUs;
use App\Models\Setting;
use App\Models\Career;
use App\Models\GalleryHome;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\According;
use App\Models\Programme;
use App\Models\University;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Size;
use App\Models\User;
use App\Models\Color;
use App\Models\ProgramCategory;
use App\Models\ProgramSubCategory;
use App\Models\ProgramSubCategoryItem;
use App\Models\Partner;
use App\Models\Blog;
use App\Models\Country;
use App\Models\Link;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
//use App\Observers\VisitorCountObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\UserSocialLink;
use App\Models\UserExpectingArea;
use App\Models\UserEducation;
use App\Models\UserDetail;
use App\Models\UserSchoolLevel;
use App\Models\UserProfessionalDetail;
use App\Models\UserPastEmployment;
use App\Models\EmpDesignation;
use App\Models\EmpIndustry;
use App\Models\EmpMainCategory;
use App\Models\EmpSubCategory;
use App\Models\Province;
use App\Models\District;
use App\Models\DistrictCity;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

use App\Helpers\SmsHelper;
use App\Helpers\EmailHelper;


class CandidateController extends Controller
{
    public function index()
    {
        VisitorHelper::updateVisitorCount();
        //$user = Auth::user();
        //$user = Auth::user()->load(['socialLinks', 'expectingArea']);
        $user = User::with(['detail', 'socialLinks','expectingArea','UserEducation','schoolLevel','professionalDetail','pastEmployments'])->find(Auth::id());
        if (!$user) {
            return redirect()->route('frontend.userlogin')
                ->with('error', 'You must be logged in to access this page.');
        }
        $main_slider = MainSlider::where('status',1)->get(); // Assuming there's only one main slider
        //$music_tracks = MusicTrack::where('status', 1)->where('type','audio')->orderBy('order', 'asc')->orderBy('created_at', 'desc')->take(7)->get();
        //$banner_music_tracks = MusicTrack::where('status', 1)->where('type','audio')->where('order',0)->first();
        //$music_beats = MusicTrack::where('status', 1)->where('type','beat')->orderBy('order', 'asc')->orderBy('created_at', 'desc')->take(7)->get();
        //$video_tracks = MusicTrack::where('status', 1)->where('type','video')->orderBy('order', 'asc')->orderBy('created_at', 'desc')->take(8)->get();
        $about_info = Page::where('slug','LIKE', 'about-us')->where('status', 1)->first(); // Assuming a single about section
        $gallery_home = GalleryHome::where('status', 1)->get();
        $according_home = According::where('status', 1)->where('type', 'home')->orderBy('order','asc')->get();
        $partners_home = Partner::where('status', 1)->orderBy('order','asc')->get();
        $home_sec_video = Page::where('status',1)->where('id',34)->first();
        $random_products = Product::where('status', 1)->inRandomOrder()->take(6)->get();
        $random_blogs = Blog::where('status', 1)->inRandomOrder()->take(3)->get();

        $pending_orders = Order::where('user_id', $user->id)->where('confirmation',1)->where('status', 'pending')->latest()->get();
        $cancel_orders = Order::where('user_id', $user->id)->where('confirmation',1)->where('status', 'cancelled')->latest()->get();
        $complete_orders = Order::where('user_id', $user->id)->where('confirmation',1)->where('status', 'completed')->latest()->get();

        $emp_designations = EmpDesignation::where('status',1)->get(); 
        $emp_industries = EmpIndustry::where('status',1)->get();  
        $emp_main_categories = EmpMainCategory::where('status',1)->get();  
        $emp_sub_categories = EmpSubCategory::where('status',1)->get();  
        $emp_provinces = Province::where('status',1)->get();  
        $emp_districts = District::where('status',1)->get();  
        $emp_district_cities = DistrictCity::where('status',1)->get(); 
        $provinces = Province::where('status',1)->get();  
        $districts = District::where('status',1)->get();  
        $districtCities = DistrictCity::where('status',1)->get(); 
        
        $jobRole = optional($user->expectingArea)->job_role;
        
        $allow_menu = $emp_sub_categories->contains(function ($subCategory) use ($jobRole) {
            return $subCategory->slug === $jobRole
                && (int) $subCategory->allow === 0;
        }) ? 1 : 2;
        
        //dd($allow_menu);
        
        //$admin = Auth::guard('admin')->user();
        //dd($admin);
        // if (!empty($admin->role) && $admin->role > 0) {
        //     return redirect()->route('admin.dashboard');
        // } else {
            return view('pages.frontend.candidatedashboard.index',compact('gallery_home','user','about_info','main_slider','according_home','partners_home','random_products','random_blogs','pending_orders','cancel_orders','complete_orders','emp_designations','emp_industries','emp_main_categories','emp_sub_categories','emp_provinces','provinces','districts','districtCities','allow_menu'));
        //}
    }

    public function getSubscriptions(Request $request, $user_id){
        $user = User::where('status', 1)->where('id', $user_id)->first();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        if (auth()->id() != $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }
        
        $bankDetails = [
            'bank_name'         => 'Nations Trust Bank PLC',
            'bank_account_name' => 'SHENSHANS PVT LTD',
            'bank_account'      => '100380010900',
            'bank_branch'       => 'Malabe',
        ];

        $subscription_plans = SubscriptionPlan::where('status', 1)->get();
        $small_id = SubscriptionPlan::where('status', 1)->min('id');
        return response()->json([
            'status' => 'success',
            'data' => [
                    "user_id" => $user_id,
                    "subscription_plans" => $subscription_plans,
                    "small_id" => $small_id,
                    'bank_details' => $bankDetails
            ]
        ]);

    }
    
    public function profileActivate(Request $request, $user_id)
    {
        $user = User::where('status', 1)->where('id', $user_id)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        if (auth()->id() != $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }
        $subscription_plan = explode('|',$request->subscription_plan); 
        // Payment data
        $merchant_id = env('PAYHERE_MERCHANT_ID');
        $merchant_secret = env('PAYHERE_SECRET');

        $order_id = 'PROFILE_' . time() . '_' . $user->id;
        // $amount = number_format(1000, 2, '.', '');
        // $amount = $subscription_plan[2]; 
        $plan_id  = $subscription_plan[0];
        $duration = $subscription_plan[1];
        
        $plan = SubscriptionPlan::findOrFail($plan_id);

        if ($duration == 'monthly') {
            $amount = $plan->monthly_price;
        } elseif ($duration == 'quarterly') {
            $amount = $plan->quarterly_price;
        } elseif ($duration == 'yearly') {
            $amount = $plan->yearly_price;
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid duration'
            ]);
        }
        // PROFILE_84851616_53_2_monthly_360
        // session([
        //     'subscription_plan' => [
        //         'user_id'   => $user->id,
        //         'plan_id'   => $plan_id,
        //         'duration'  => $duration,
        //         'amount'    => $amount
        //     ]
        // ]);
        
        /*
        UserSubscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan_id,
            'plan_duration' => $duration,
            'amount' => $amount,
            'order_id' => $order_id,
            'status' => 0
        ]);
        */
        $paymentOrderId = 
                  $order_id . '_' .
                  $plan_id . '_' .
                  $duration . '_' .
                  $amount;
                  
        $currency = "LKR";

        // Generate HASH (IMPORTANT)
        $hash = strtoupper(
                    md5(
                        $merchant_id .
                        $order_id .
                        $amount .
                        $currency .
                        strtoupper(md5($merchant_secret))
                    )
                );

        return response()->json([
            'status' => 'success',
            'route' => route('frontend.profileactivate',Auth::user()->id),
            'data' => [
                "live" => true,
                "merchant_id" => $merchant_id,
                "return_url" => route('frontend.profileactivatereturn'),
                "cancel_url" => route('frontend.profileactivatecancel'),
                "notify_url" => route('frontend.payhere.notify'),
                //"notify_url" => route('frontend.payhere.notify'), // create this route
                //"notify_url" => url('/payhere/notify'), 
                "order_id" => $paymentOrderId,
                "items" => "Profile Activation",
                "amount" => $amount,
                "currency" => $currency,
                "hash" => $hash,
                "first_name" => $user->name,
                "last_name" => "",
                "email" => $user->email,
                "phone" => $user->phone ?? '',
                "address" => "",
                "city" => "Colombo",
                "country" => "Sri Lanka"
            ]
        ]);
    }

    public function notify(Request $request)
    {
        Log::info('PayHere Notify HIT', $request->all());

        $setting = Setting::first();
        
        $merchant_id      = $request->merchant_id;
        $order_id         = $request->order_id;
        $amount           = $request->payhere_amount;
        $currency         = $request->payhere_currency;
        $status_code      = $request->status_code;
        $md5sig           = $request->md5sig;

        $merchant_secret = env('PAYHERE_SECRET');

        $local_md5sig = strtoupper(
            md5(
                $merchant_id .
                $order_id .
                $amount .
                $currency .
                $status_code .
                strtoupper(md5($merchant_secret))
            )
        );
        
        Log::info('Notify Data Parsed', compact(
            'merchant_id', 'order_id', 'amount', 'currency', 'status_code', 'md5sig'
        ));

        //  if this fails → NOTHING SAVES
        if ($local_md5sig !== $md5sig) {
            Log::error('Hash mismatch');
            return;
        }

        if ($status_code != 2) {
            Log::error('Payment not successful');
            return;
        }
        
        $paymentOrderId = $request->order_id;
        
        $parts = explode('_', $paymentOrderId);
        
        //PROFILE_84851616_53_2_monthly_360;
        //Array ( [0] => PROFILE [1] => 84851616 [2] => 53 [3] => 2 [4] => monthly [5] => 360
        
        if (count($parts) !== 6) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid order ID format.',
            ], 422);
        }
        
        $userID   = $parts[2];
        $orderID  = 'PROFILE_'.$parts[1].'_'.$userID;
        $planID   = $parts[3];
        $duration = $parts[4];
        $amount   = $parts[5];
        
        UserSubscription::create([
            'user_id'              => $userID,
            'subscription_plan_id' => $planID,
            'plan_duration'        => $duration,
            'amount'               => $amount,
            'order_id'             => $orderID,
            'status'               => 1,
        ]);

        $subscription = UserSubscription::where('order_id', $orderID)->first();

        if (!$subscription) {
            Log::error('Subscription not found');
            return;
        }

        $start = now();

        if ($subscription->plan_duration == 'monthly') {
            $end = now()->addMonth();
        } elseif ($subscription->plan_duration == 'quarterly') {
            $end = now()->addMonths(3);
        } elseif ($subscription->plan_duration == 'yearly') {
            $end = now()->addYear();
        }

        //  UPDATE SUBSCRIPTION
        $subscription->update([
            'status' => 1,
            'start_date' => $start,
            'end_date' => $end
        ]);

        //$user = auth()->user();

        $user = $subscription->user;
        
        //  ACTIVATE USER
        /*User::where('id', $subscription->user_id)->update([
            'active' => 1
        ]);*/
        //$user = User::find($subscription->user_id);
        if ($user) {
            $user->active = 1;
            $user->save();
        }

        $message = "Hi {$user->name},
        Your subscription payment was successful.
        Order ID: {$orderID}
        Plan: {$subscription->subscriptionPlan->name}
        Duration: {$subscription->plan_duration}
        Amount: Rs. {$amount}
        Start Date: {$start->format('Y-m-d')}
        End Date: {$end->format('Y-m-d')}
        Your account has been activated.
        Thank you for choosing us.
        Regards,
        " . env('APP_NAME');

        if($user->phone){
            SmsHelper::send($user->phone, $message);
        }
        
        // Send Email to User
        if($user->email){
            $userEmailSent = EmailHelper::sendMail(
                $subscription->user->email,
                'Your Subscription is Activated - ' . env('APP_NAME'),
                'templates.email.user_subscription_message',
                [
                    'user' => $subscription->user,
                    'plan' => $subscription->subscriptionPlan,
                    'start_date' => $start,
                    'end_date' => $end,
                    'amount' => $amount,
                    'setting' => $setting
                ]
            );
        }

        // Send Email to admin
        $adminEmailSent = EmailHelper::sendMail(
            $setting->email_address,
            'New User Subscription Activated - ' . env('APP_NAME'),
            'templates.email.user_subscription_message_admin',
            [
                'user' => $subscription->user,
                'plan' => $subscription->subscriptionPlan,
                'start_date' => $start,
                'end_date' => $end,
                'amount' => $amount,
                'setting' => $setting
            ]
        );

        if (!$userEmailSent) {
            return response()->json([
                'status' => 'error',
                'message' => 'if you have not received the email, please check your spam folder or sms, if not contact website admin.'
            ], 500);
        }

        //Log::info('Payment success, subscription updated');
        
        /*$merchant_id      = $request->merchant_id;
        $order_id         = $request->order_id;
        $amount           = $request->payhere_amount;
        $currency         = $request->payhere_currency;
        $status_code      = $request->status_code;
        $md5sig           = $request->md5sig;

        $merchant_secret = env('PAYHERE_SECRET');

        $local_md5sig = strtoupper(
            md5(
                $merchant_id .
                $order_id .
                $amount .
                $currency .
                $status_code .
                strtoupper(md5($merchant_secret))
            )
        );

        //  if this fails → NOTHING SAVES
        if ($local_md5sig !== $md5sig) {
            Log::error('Hash mismatch');
            return;
        }

        if ($status_code != 2) {
            Log::error('Payment not successful');
            return;
        }

        $subscription = UserSubscription::where('order_id', $order_id)->first();

        if (!$subscription) {
            Log::error('Subscription not found');
            return;
        }

        $start = now();

        if ($subscription->plan_duration == 'monthly') {
            $end = now()->addMonth();
        } elseif ($subscription->plan_duration == 'quarterly') {
            $end = now()->addMonths(3);
        } elseif ($subscription->plan_duration == 'yearly') {
            $end = now()->addYear();
        }

        //  UPDATE SUBSCRIPTION
        $subscription->update([
            'status' => 1,
            'start_date' => $start,
            'end_date' => $end
        ]);

        //  ACTIVATE USER
        User::where('id', $subscription->user_id)->update([
            'active' => 1
        ]);

        Log::info('Payment success, subscription updated');
        */
        //if ($local_md5sig === $md5sig && $status_code == 2) {

            // Payment success → Activate profile
            //$userId = explode('_', $order_id)[2];

            // User::where('id', $userId)->update([
            //     'active' => 1
            // ]);

            // $subscription = UserSubscription::where('order_id', $order_id)->first();
            // if ($subscription) {

            //     // Calculate dates
            //     $start = now();

            //     if ($subscription->plan_duration == 'monthly') {
            //         $end = now()->addMonth();
            //     } elseif ($subscription->plan_duration == 'quarterly') {
            //         $end = now()->addMonths(3);
            //     } elseif ($subscription->plan_duration == 'yearly') {
            //         $end = now()->addYear();
            //     }

            //     // Update subscription
            //     $subscription->update([
            //         'status'     => 1,
            //         'start_date' => $start,
            //         'end_date'   => $end,
            //         'amount'     => $amount // optional (PayHere amount)
            //     ]);

            // } else {

            //     // fallback (if not created before payment)
            //     UserSubscription::create([
            //         'user_id' => $userId,
            //         'subscription_plan_id' => null, // you may not know here
            //         'plan_duration' => null,
            //         'amount' => $amount,
            //         'order_id' => $order_id,
            //         'start_date' => now(),
            //         'end_date' => now()->addMonth(), // default fallback
            //         'status' => 1
            //     ]);
            // }
        //}
    }

    public function profileActivateReturn(Request $request)
    {
        // Optional: you can read PayHere params
        $order_id = $request->get('order_id');
    
        // DO NOT trust return URL for activation
        // Activation must already be done in notify()
    
        if (session()->has('subscription_plan')) {
    
            $data = session('subscription_plan');
    
            // (Optional) clear session
            session()->forget('subscription_plan');
    
            return redirect()->route('candidate.dashboard')->with([
                'success' => 'Payment successful! Your profile has been activated.'
            ]);
        }
    
        return redirect()->route('candidate.dashboard')->with([
            'error' => 'Payment completed, but no session data found.'
        ]);
    }
    
    public function profileActivateCancel()
    {
        // Clear session if needed
        session()->forget('subscription_plan');
    
        return redirect()->route('candidate.dashboard')->with([
            'error' => 'Payment was cancelled.'
        ]);
    }

    public function checkSubscriptionAlert(Request $request,$user_id)
    {
        $user = User::where('status', 1)->where('id', $user_id)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        if (auth()->id() != $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 1)
            ->latest()
            ->first();

        if (!$subscription) {
            return response()->json(['status' => 'no_subscription']);
        }

        $today = now();
        $end   = Carbon::parse($subscription->end_date);

        $daysLeft = $today->diffInDays($end, false); // negative if expired

        $showAlert = false;

        // Monthly → alert before 7 days
        if ($subscription->plan_duration == 'monthly' && $daysLeft <= 7 && $daysLeft >= 0) {
            $showAlert = true;
        }

        // Quarterly / Yearly → alert before 30 days
        if (in_array($subscription->plan_duration, ['quarterly', 'yearly']) && $daysLeft <= 30 && $daysLeft >= 0) {
            $showAlert = true;
        }

        // Expired
        if ($daysLeft < 0) {
            $subscription->update(['status' => 0]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'success',
            'showAlert' => $showAlert,
            'daysLeft' => $daysLeft,
            'end_date' => $end->format('Y-m-d')
        ]);
    }

    public function userProfileUpdate(Request $request, $user_id)
    {
        //$user = auth()->user(); // secure (ignore passed ID)
        $user = User::where('status',1)->where('id',$user_id)->first();
        $defaultImage = 'user_profile.png';

        if (auth()->id() != $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }

            $user_details = UserDetail::where('user_id',$user_id)->first();

            $profileImgPath  = public_path('assets/frontend/candidates');

            // Create folders if not exist
            if (!File::exists($profileImgPath)) {
                File::makeDirectory($profileImgPath, 0755, true);
            }

            // =========================
            // Profile Upload
            // =========================
            if ($request->hasFile('profile_img') && $request->file('profile_img')->isValid()) {

                $file = $request->file('profile_img');
                $filename = 'profile_img_' . $user_id . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Delete old file
                // if ($user_details && $user_details->profile_img && File::exists($profileImgPath . $user_details->profile_img)) {
                //     File::delete($profileImgPath . $user_details->profile_img);
                // }

                if ($user_details && $user_details->profile_img && $user_details->profile_img !== $defaultImage &&
                    File::exists($profileImgPath . '/' . $user_details->profile_img)
                ) {
                    File::delete($profileImgPath . '/' . $user_details->profile_img);
                }

                $file->move($profileImgPath, $filename);
                //$data['profile_img'] = $filename;
                $user_details->profile_img = $filename;
                $user_details->save();

                return response()->json(['status' => 'success']);
            }
        

        return response()->json(['status' => 'error'], 400);
    }

    public function checkProfileCompleteness(Request $request, $user_id)
    {
        $message = '';
        $user = User::where('status', 1)
            ->where('id', $user_id)
            ->with([
                'detail',
                'expectingArea',
                'pastEmployments',
                'professionalDetail'
            ])
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        if (auth()->id() != $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $totalFields = 0;
        $completedFields = 0;
        
        $emp_sub_categories = EmpSubCategory::where('status',1)->get();
        $jobRole = optional($user->expectingArea)->job_role;
    
        $allow_menu = $emp_sub_categories->contains(function ($subCategory) use ($jobRole) {
            return $subCategory->slug === $jobRole
                && (int) $subCategory->allow === 0;
        }) ? 1 : 2;

        // ----------------------
        // USERS TABLE
        // ----------------------
        $userFields = ['name', 'email', 'phone'];
        foreach ($userFields as $field) {
            $totalFields++;
            if (!empty($user->$field)) {
                $completedFields++;
            }
        }

        // ----------------------
        // USER DETAILS
        // ----------------------
        if ($user->detail) {
            $detailFields = [
                'mobile','state','city',
                'address','dob','nic','sex','profile_img'
            ];

            foreach ($detailFields as $field) {
                $totalFields++;
                if (!empty($user->detail->$field)) {
                    $completedFields++;
                }
            }
        }

        // ----------------------
        // EXPECTING AREAS
        // ----------------------
        if ($user->expectingArea) {
            $expectFields = [
                'job_industry','job_type',
                'job_role','expected_salary'
            ];

            foreach ($expectFields as $field) {
                $totalFields++;
                if (!empty($user->expectingArea->$field)) {
                    $completedFields++;
                }
            }
        }

        // ----------------------
        // PROFESSIONAL DETAILS
        // ----------------------
        if($allow_menu === 2){
            if ($user->professionalDetail) {
                $professionalFields = [
                    'total_years_experience',
                    'skills_summary',
                    'about_yourself',
                    'designation',
                    'current_salary',
                    'notice_period_days'
                ];
    
                foreach ($professionalFields as $field) {
                    $totalFields++;
                    if (!empty($user->professionalDetail->$field)) {
                        $completedFields++;
                    }
                }
            }
        }

        // ----------------------
        // PAST EMPLOYMENTS (at least 1 record)
        // ----------------------
        
        if($allow_menu === 2){
            $totalFields++;
        
            if ($user->pastEmployments && $user->pastEmployments->count() > 0) {
                $completedFields++;
            }
        }

        $percentage = $totalFields > 0
            ? round(($completedFields / $totalFields) * 100)
            : 0;

        if ($percentage < 80 || $user->active == 0) {

            $message .= '<div class="row justify-content-end profile_details">';
            
            $message .= '<div class="col-12 col-md-12">
                            <h6>
                                Your profile is incomplete. Please fill all required fields and activate your subscription to proceed.
                            </h6>
                        </div>';

            // Show activate button only if not active
            if ($user->active == 0) {
                $message .= '<div class="col-12 col-md-4 text-right">
                                <button type="button" class="btn btn-primary cursor-pointer active_profile">
                                    Activate Profile
                                </button>
                            </div>';
            }

            $message .= '</div>';

        }
        // if($percentage < 80){
        //     $message .= '<div class="row justify-content-end profile_details">';
        //         $message .= '<div class="col-12 col-md-12">
        //                         <h6>Your profile is incomplete and cannot be published at this time. Please complete all required fields to proceed.</h6>
        //                     </div>';
                            
        //      if($user->active == 0){  
        //         $message .= '<div class="col-12 col-md-12">
        //                         <h6 class="line-height-17">Please activate your subscription to make your profile visible on the platform.</h6>
        //                     </div>'; 
        //         $message .= '<div class="col-12 col-md-4 text-right">
        //                         <button type="button" class="btn btn-primary cursor-pointer active_profile">Active Profile</button>
        //                     </div>';
        //      }    
        //         $message .= '<div class="col-12 col-md-3 text-right">
        //                         <button type="button" class="logout_btn cursor-pointer" id="logout" >Logout</button>
        //                     </div>';             

        //     $message .= '</div>';
        // }else{
        //     $message .= '<div class="row justify-content-end profile_details">';
        //         $message .= '<div class="col-12 col-md-12">
        //                         <h6>Your profile is incomplete and cannot be published at this time. Please complete all required fields to proceed.</h6>
        //                     </div>';
                          
                
                           

        //      if($user->active == 0){   
        //         $message .= '<div class="col-12 col-md-12">
        //                         <h6 class="line-height-17">Please activate your subscription to make your profile visible on the platform.</h6>
        //                     </div>';
        //         $message .= '<div class="col-12 col-md-4 text-right">
        //                         <button type="button" class="btn btn-primary cursor-pointer active_profile">Active Profile</button>
        //                     </div>';
        //      }   
        //         $message .= '<div class="col-12 col-md-3 text-right">
        //                         <button type="button" class="logout_btn cursor-pointer" id="logout" >Logout</button>
        //                     </div>';             

        //     $message .= '</div>';
        // }    

        return response()->json([
            'status' => true,
            'percentage' => $percentage,
            'message' => $message
        ]);
    }

    public function userProfileDetailsUpdate(Request $request, $user_id)
    {
        $user = User::findOrFail($user_id);
        /*$rules = [
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,required_without:phone_number' . $user->id,
            'phone_number' => 'nullable|string|max:20,required_without:email',
            //'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'dob' => 'required|date',
            'nic' => 'required|string|max:14',
            'sex' => 'required|string',
            'address' => 'required|string|max:255',
            //'password' => 'nullable|string|min:6',
            //'confirm_password' => 'nullable|string|same:password',

            'facebook_link' => 'nullable|url',
            'linkedin_link' => 'nullable|url',
            'github_link' => 'nullable|url',  
            'cv_file' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'nic_front' => 'nullable|image|max:2048',
            'nic_back' => 'nullable|image|max:2048',

            'district' => 'required|string|max:100',          // state
            'district_cities' => 'required|string|max:100',   // city
        ];

        if ($request->has('update_credentials')) {
            $rules['username'] = 'required|string|max:255|unique:users,username,' . $user->id;
            $rules['password'] = 'nullable|string|min:6';
            $rules['confirm_password'] = 'nullable|string|same:password';
        }*/
        
        $rules = [
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],
    
            'email' => [
                'nullable',
                'email',
                'max:255',
                'required_without:phone_number',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
    
            'phone_number' => [
                'nullable',
                'string',
                'max:20',
                'required_without:email',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
    
            'phone_number2' => [
                'nullable',
                'string',
                'max:20',
            ],
    
            'dob' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
    
            'nic' => [
                'required',
                'string',
                'max:14',
            ],
    
            'sex' => [
                'required',
                'string',
            ],
    
            'address' => [
                'required',
                'string',
                'max:255',
            ],
    
            'facebook_link' => [
                'nullable',
                'url',
                'max:500',
            ],
    
            'linkedin_link' => [
                'nullable',
                'url',
                'max:500',
            ],
    
            'github_link' => [
                'nullable',
                'url',
                'max:500',
            ],
    
            'instagrame_link' => [
                'nullable',
                'url',
                'max:500',
            ],
    
            'twitter_link' => [
                'nullable',
                'url',
                'max:500',
            ],
    
            /*
             * These names must match the actual file input names:
             * profileCv, nicFront and nicBack.
             */
            'profileCv' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:2048',
            ],
    
            'nicFront' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
    
            'nicBack' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
    
            'district' => [
                'required',
                'string',
                'max:100',
            ],
    
            'district_cities' => [
                'required',
                'string',
                'max:100',
            ],
    
            'update_credentials' => [
                'nullable',
                'boolean',
            ],
        ];
    
        if ($request->boolean('update_credentials')) {
            $rules['username'] = [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->id),
            ];
    
            $rules['password'] = [
                'nullable',
                'string',
                'min:6',
            ];
    
            $rules['confirm_password'] = [
                'nullable',
                'required_with:password',
                'same:password',
            ];
        }
    
        $validator = Validator::make($request->all(), $rules, [
            'email.required_without' =>
                'Please enter either an email address or a phone number.',
    
            'phone_number.required_without' =>
                'Please enter either a phone number or an email address.',
    
            'confirm_password.required_with' =>
                'Please confirm the new password.',
    
            'confirm_password.same' =>
                'The password confirmation does not match.',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Please correct the validation errors.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        /*$validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }*/

        $request->validate($rules);

        DB::beginTransaction();
        try {
            $user->name = $request->full_name;
            $user->email = $request->email;
            //$user->username = $request->username;
            $user->phone = $request->phone_number;
            //$user->dob = $request->dob;
            //$user->nic = $request->nic;
            //$user->address = $request->address;

            if ($request->has('update_credentials')) {
                $user->username = $request->username;
            }

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            $profilecvPath = public_path('assets/frontend/candidates/cv');
            $profilenicPath = public_path('assets/frontend/candidates/nic');

            $user_details = UserProfessionalDetail::where('user_id',$user_id)->first();
            
            
            if (!File::exists($profilecvPath)) {
                File::makeDirectory($profilecvPath,0755,true);
            }

            if (!File::exists($profilenicPath)) {
                File::makeDirectory($profilenicPath,0755,true);
            }

            if ($request->hasFile('profileCv')) {
                $file = $request->file('profileCv');
                $filename = 'cv_'.$user_id.'_'.time().'.'.$file->getClientOriginalExtension();
                if ($user_details && $user_details->cv_file &&
                    File::exists($profilecvPath.'/'.$user_details->cv_file)) {
                    File::delete($profilecvPath.'/'.$user_details->cv_file);
                }
                $file->move($profilecvPath,$filename);
                $cv_file = $filename;
            } else {
                $cv_file = $user_details->cv_file ?? null;
            }

            if ($request->hasFile('nicFront')) {
                $file = $request->file('nicFront');
                $filename = 'nic_front_'.$user_id.'_'.time().'.'.$file->getClientOriginalExtension();
                if ($user_details && $user_details->nic_front &&
                    File::exists($profilenicPath.'/'.$user_details->nic_front)) {
                    File::delete($profilenicPath.'/'.$user_details->nic_front);
                }
                $file->move($profilenicPath,$filename);
                $nic_front = $filename;
            } else {
                $nic_front = $user_details->nic_front ?? null;
            }

            if ($request->hasFile('nicBack')) {
                $file = $request->file('nicBack');
                $filename = 'nic_back_'.$user_id.'_'.time().'.'.$file->getClientOriginalExtension();
                if ($user_details && $user_details->nic_back &&
                    File::exists($profilenicPath.'/'.$user_details->nic_back)) {
                    File::delete($profilenicPath.'/'.$user_details->nic_back);
                }
                $file->move($profilenicPath,$filename);
                $nic_back = $filename;
            } else {
                $nic_back = $user_details->nic_back ?? null;
            }

            UserDetail::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nic'   => $request->nic ?: null,
                    'mobile'   => $request->phone_number ?: null,
                    'phone'   => $request->phone_number2 ?: null,
                    'state' => $request->district ?: null,
                    'city' => $request->district_cities ?: null,
                    // 'dob'   => $request->dob ? Carbon::createFromFormat('d M Y', $request->dob)->format('Y-m-d') : null,
                    'dob' => $request->dob ? Carbon::parse($request->dob)->format('Y-m-d') : null,
                    'address'     => $request->address ?: null,
                    'sex'     => $request->sex ?: null,
                ]
            );

            UserProfessionalDetail::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'cv_file' => $cv_file ? : null,
                    'nic_front' => $nic_front ? : null,
                    'nic_back' => $nic_back ? : null,
                ]

            );

            UserSocialLink::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'facebook_link'   => $request->facebook_link ?: null,
                    'linkedin_link'   => $request->linkedin_link ?: null,
                    'github_link'     => $request->github_link ?: null,
                    'instagrame_link' => $request->instagrame_link ?: null,
                    'twitter_link'    => $request->twitter_link ?: null,
                ]
            );

            $user->load(['detail','socialLinks']);

            DB::commit();

            $cv_size = null;

            if ($cv_file) {
                $cv_path = public_path('assets/frontend/candidates/cv/'.$cv_file);
                if (file_exists($cv_path)) {
                    $cv_size = round(filesize($cv_path) / 1024, 2) . ' KB';
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully!',
                'data' => $user,
                'files' => [
                    'cv_file' => $cv_file ? asset('public/assets/frontend/candidates/cv/'.$cv_file) : null,
                    'nic_front' => $nic_front ? asset('public/assets/frontend/candidates/nic/'.$nic_front) : null,
                    'nic_back' => $nic_back ? asset('public/assets/frontend/candidates/nic/'.$nic_back) : null
                ]
            ]);
            
        }catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!'.$e
            ], 500);
        }    


    }

    public function userProfileExpectingUpdate(Request $request, $user_id){
        
        $user = User::findOrFail($user_id);
        
        $request->validate([
            'job_industry' => 'required',
            'job_type' => 'required',
            'designation' => 'nullable',
            'job_role' => 'required',
            'expected_salary' => 'required',
        ]);

        DB::beginTransaction();

        try {
            
            $expectingArea = UserExpectingArea::updateOrCreate(
    ['user_id' => $user->id],
                [
                    'job_industry'   => $request->job_industry ?: null,
                    'job_type'   => $request->job_type ?: null,
                    'job_role'     => $request->job_role ?: null,
                    'designation' => $request->designation ?: null,
                    'expected_salary' => $request->expected_salary ?: null,
                ]
            );
            
            $emp_sub_categories = EmpSubCategory::where('status',1)->get();
            $jobRole = $request->job_role;
        
            $allow_menu = $emp_sub_categories->contains(function ($subCategory) use ($jobRole) {
                return $subCategory->slug === $jobRole
                    && (int) $subCategory->allow === 0;
            }) ? 1 : 2;
            
            

            // $user->job_industry = $request->job_industry;
            // $user->job_type = $request->job_type;
            // $user->job_role = $request->job_role;
            // $user->designation = $request->designation;

            // $user->save();
            DB::commit();


            return response()->json([
                'status' => true,
                'message' => 'Profile Expecting Area updated successfully!',
                'data' => $expectingArea,
                'allow_menu' => $allow_menu
            ]);
            
        }catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'allow_menu' => '',
                'message' => 'Something went wrong!'. $e
            ], 500);
        }
    }

    public function userEducationUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $request->validate([
            'highest_education_level' => 'nullable|string|max:255',
            'educational_specialization' => 'nullable|string|max:255',
            'institute_university' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $education = UserEducation::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'highest_education_level'   => $request->highest_education_level ?? null,
                    'educational_specialization'=> $request->educational_specialization ?? null,
                    'institute_university'      => $request->institute_university ?? null,
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Education details updated successfully!',
                'data' => $education
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function userSchoolLevelUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $request->validate([
            'specialization' => 'nullable|string|max:255',
            'ol_school' => 'nullable|string|max:255',
            'ol_year'   => 'nullable|digits:4|integer',
            'al_school' => 'nullable|string|max:255',
            'al_year'   => 'nullable|digits:4|integer',
        ]);

        DB::beginTransaction();

        try {

            $schoolLevel = UserSchoolLevel::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'specialization' => $request->specialization ?? null,
                    'ol_school' => $request->ol_school ?? null,
                    'ol_year'   => $request->ol_year ?? null,
                    'al_school' => $request->al_school ?? null,
                    'al_year'   => $request->al_year ?? null,
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'School level details updated successfully!',
                'data' => $schoolLevel
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function userSettingUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $validated = Validator::make($request->all(), [
            'password' => 'required|string|min:6',
            'confirm_password' => 'required_with:password|same:password',
        ]);


        if ($validated->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validated->errors(), // field-wise errors
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = User::findOrFail($user_id);

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'User password updated successfully!'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function userProfessionalUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $validated = $request->validate([
            'total_years_experience' => 'required|integer|min:0',
            'skills_summary' => 'required',
            'about_yourself' => 'required|string',
            'current_employer' => 'nullable|string|max:255',
            'current_industry' => 'nullable|string|max:255',
            'current_business_function' => 'nullable|string|max:255',
            'designation' => 'required|string|max:255',
            'started_in' => 'nullable|date',
            'notice_period_days' => 'required|integer|min:0',
            'about_current_role' => 'nullable|string',
            'current_salary' => 'required|numeric|min:0',

            // 'cv_file' => 'nullable|mimes:pdf,doc,docx|max:2048',
            // 'nic_front' => 'nullable|image|max:2048',
            // 'nic_back' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();

        try {

            $professional = UserProfessionalDetail::where('user_id', $user_id)->first();
            $data = $validated;
            if ($request->filled('skills_summary')) {

                $skillsInput = $request->skills_summary;

                // Check if it's JSON (Tagify)
                $decoded = json_decode($skillsInput, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    // Convert Tagify JSON → string
                    $data['skills_summary'] = collect($decoded)
                        ->pluck('value')
                        ->implode(',');
                } else {
                    // Already normal string (manual input fallback)
                    $data['skills_summary'] = $skillsInput;
                }

            } else {
                $data['skills_summary'] = null;
            }
            // =========================
            // FOLDER PATHS
            // =========================
            // $nicPath = public_path('assets/frontend/candidates/nic/');
            // $cvPath  = public_path('assets/frontend/candidates/cv/');

            // // Create folders if not exist
            // if (!File::exists($nicPath)) {
            //     File::makeDirectory($nicPath, 0755, true);
            // }

            // if (!File::exists($cvPath)) {
            //     File::makeDirectory($cvPath, 0755, true);
            // }

            // =========================
            // CV Upload
            // =========================
            // if ($request->hasFile('cv_file') && $request->file('cv_file')->isValid()) {

            //     $file = $request->file('cv_file');
            //     $filename = 'cv_' . $user_id . '_' . time() . '.' . $file->getClientOriginalExtension();

            //     // Delete old file
            //     if ($professional && $professional->cv_file && File::exists($cvPath . $professional->cv_file)) {
            //         File::delete($cvPath . $professional->cv_file);
            //     }

            //     $file->move($cvPath, $filename);
            //     $data['cv_file'] = $filename;
            // }

            // =========================
            // NIC Front Upload
            // =========================
            // if ($request->hasFile('nic_front') && $request->file('nic_front')->isValid()) {

            //     $file = $request->file('nic_front');
            //     $filename = 'nic_front_' . $user_id . '_' . time() . '.' . $file->getClientOriginalExtension();

            //     if ($professional && $professional->nic_front && File::exists($nicPath . $professional->nic_front)) {
            //         File::delete($nicPath . $professional->nic_front);
            //     }

            //     $file->move($nicPath, $filename);
            //     $data['nic_front'] = $filename;
            // }

            // =========================
            // NIC Back Upload
            // =========================
            // if ($request->hasFile('nic_back') && $request->file('nic_back')->isValid()) {

            //     $file = $request->file('nic_back');
            //     $filename = 'nic_back_' . $user_id . '_' . time() . '.' . $file->getClientOriginalExtension();

            //     if ($professional && $professional->nic_back && File::exists($nicPath . $professional->nic_back)) {
            //         File::delete($nicPath . $professional->nic_back);
            //     }

            //     $file->move($nicPath, $filename);
            //     $data['nic_back'] = $filename;
            // }

            $data['user_id'] = $user_id;

            $professional = UserProfessionalDetail::updateOrCreate(
                ['user_id' => $user_id],
                $data
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Professional details updated successfully!',
                'data' => $professional
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePastEmploymentUpdate(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $request->validate([
            'company_name'      => 'required|string|max:255',
            'role'              => 'required|string|max:255',
            'employee_category' => 'required|string|max:255',
            'industry'          => 'nullable|string|max:255',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'about_role'        => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            $schoolLevel = UserPastEmployment::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'company_name' => $request->company_name,
                    'role'   => $request->role,
                    'employee_category' => $request->employee_category,
                    'industry'   => $request->industry ?? null,
                    'start_date'   => $request->start_date,
                    'end_date'   => $request->end_date ?? null,
                    'about_role'   => $request->about_role ?? null,
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Past Employment details updated successfully!',
                'data' => $schoolLevel
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function fetchPastEmployement($user_id)
    {
        // Security check
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        // $employments = UserPastEmployment::where('user_id', $user_id)
        //                 ->latest()
        //                 ->get();
        $employments = UserPastEmployment::with(['designation', 'industry', 'category'])
                ->where('user_id', $user_id)
                ->latest()
                ->get();                

        return response()->json([
            'status' => true,
            'data' => $employments
        ]);
    }

    public function detailsPastEmployement(Request $request,$user_id)
    {
        // Security check
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        // $employments = UserPastEmployment::where('user_id', $user_id)
        //                 ->where('id',$request->emp_id)
        //                 ->latest()
        //                 ->first();

        $employments = UserPastEmployment::with([
                    'industry',
                    'designation',
                    'category'
                ])
                ->where('user_id', $user_id)
                ->where('id', $request->emp_id)
                ->latest()
                ->first();                

        return response()->json([
            'status' => true,
            'data' => $employments
        ]);
    }

    public function addPastEmployement(Request $request)
    {
        $user_id = $request->user_id;
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'.$user_id.' - '.Auth::id()
            ], 403);
        }

        $request->validate([
            'company_name'      => 'required|string|max:255',
            'designation_id'    => 'required|string|max:255',
            'category_id'       => 'required|string|max:255',
            'industry_id'       => 'nullable|string|max:255',
            'add_start_date'    => 'required|date',
            'add_end_date'      => 'required|date|after_or_equal:add_start_date',
            'about_role'        => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            $employment = UserPastEmployment::create([
                'user_id'           => $user_id,
                'company_name'      => $request->company_name,
                'role'              => $request->designation_id,
                'employee_category' => $request->category_id,
                'industry'          => $request->industry_id,
                'start_date'        => $request->add_start_date,
                'end_date'          => $request->add_end_date,
                'about_role'        => $request->about_role,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Past Employment details added successfully!',
                'data' => $employment
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePastEmployement(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $request->validate([
            'emp_id'            => 'required|exists:user_past_employments,id',
            'company_name'      => 'required|string|max:255',
            'designation_id'    => 'required|integer|exists:emp_designations,id',
            'category_id'       => 'required|integer|exists:emp_main_categories,id',
            'industry_id'       => 'nullable|integer|exists:emp_industries,id',
            'add_start_date'    => 'required|date',
            'add_end_date'      => 'required|date|after_or_equal:add_start_date',
            'about_role'        => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {

            $employment = UserPastEmployment::where('id', $request->emp_id)
                            ->where('user_id', $user_id)
                            ->first();

            if (!$employment) {
                return response()->json([
                    'status' => false,
                    'message' => 'Employment record not found.'
                ], 404);
            }

            $employment->update([
                'company_name'      => $request->company_name,
                'role'              => $request->designation_id,
                'employee_category' => $request->category_id,
                'industry'          => $request->industry_id,
                'start_date'        => $request->add_start_date,
                'end_date'          => $request->add_end_date,
                'about_role'        => $request->about_role,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Past Employment details updated successfully!',
                'data' => $employment
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deletePastEmployement(Request $request,$user_id){
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access '
            ], 403);
        }

        $emp_id = $request->emp_id;

            $employment = UserPastEmployment::where('id', $emp_id)
                            ->where('user_id', $user_id)
                            ->first();

            if (!$employment) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized access or record not found.'
                ], 403);
            }

            $employment->delete();

        return response()->json([
            'status' => true,
            'message' => 'Past employment deleted successfully!',
            'data' => $employment
        ]);

    }

    public function checkPastEmployement(Request $request, $user_id)
    {
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access '
            ], 403);
        }

        // $empId = $request->empId ?? '';
        $empId = $request->input('empId', '');
        $employment = null;

        if (!empty($empId)) {
            $employment = UserPastEmployment::where('id', $empId)
                            ->where('user_id', $user_id)
                            ->first();
        }

        $company_name = $employment->company_name ?? '';
        $start_date   = $employment->start_date ?? '';
        $end_date     = $employment->end_date ?? '';
        $about_role   = $employment->about_role ?? '';

        $selectedRole     = $employment->role ?? '';
        $selectedCategory = $employment->employee_category ?? '';
        $selectedIndustry = $employment->industry ?? '';

        $empDesignations = EmpDesignation::where('status', 1)->orderBy('order')->get();
        $empIndustries   = EmpIndustry::where('status', 1)->orderBy('order')->get();
        $empMainCategory = EmpMainCategory::where('status', 1)->orderBy('order')->get();

        //Build Designation Dropdown
        $designationList = '<option value="">--- Select ---</option>';
        foreach ($empDesignations as $designation) {
            $selected = ($selectedRole == $designation->id) ? 'selected' : '';
            $designationList .= '<option value="'.$designation->id.'" '.$selected.'>'.$designation->name.'</option>';
        }

        //Build Industry Dropdown
        $industryList = '<option value="">--- Select ---</option>';
        foreach ($empIndustries as $industry) {
            $selected = ($selectedIndustry == $industry->id) ? 'selected' : '';
            $industryList .= '<option value="'.$industry->id.'" '.$selected.'>'.$industry->name.'</option>';
        }

        //Build Main Category Dropdown
        $categoryList = '<option value="">--- Select ---</option>';
        foreach ($empMainCategory as $category) {
            $selected = ($selectedCategory == $category->id) ? 'selected' : '';
            $categoryList .= '<option value="'.$category->id.'" '.$selected.'>'.$category->name.'</option>';
        }

        $html = '
            <div class="row">

                <div class="col-12 col-md-6 mb-3"> 
                    <label>Company / Employer <span class="text-danger font-weight-bold">*</span></label>
                    <input type="text"
                        name="company_name"
                        value="'.$company_name.'"
                        placeholder="Type Company / Employer"
                        class="form-control"/>
                    <small class="text-danger error-text company_name_error"></small>
                </div>

                <div class="col-12 col-md-6 mb-3"> 
                    <label>Role / Designation <span class="text-danger font-weight-bold">*</span></label>
                    <select name="designation_id" class="form-control select3">
                        '.$designationList.'
                    </select>
                    <small class="text-danger error-text designation_id_error"></small>
                </div>

                <div class="col-12 col-md-6 mb-3"> 
                    <label>Employee Category <span class="text-danger font-weight-bold">*</span></label>
                    <select name="category_id" class="form-control select3">
                        '.$categoryList.'
                    </select>
                    <small class="text-danger error-text category_id_error"></small>
                </div>

                <div class="col-12 col-md-6 mb-3"> 
                    <label>Industry (optional)</label>
                    <select name="industry_id" class="form-control select3">
                        '.$industryList.'
                    </select>
                </div>
                <div class="col-12 col-md-6 mb-3"> 
                    <label>Start Date <span class="text-danger font-weight-bold">*</span></label>
                    <div class="input-group">
                        <input type="text"
                            name="add_start_date"
                            id="add_start_date"
                            class="form-control custom-input"
                            value="'.$start_date.'"
                            placeholder="Select Start Date"
                            autocomplete="off">
                        <div class="input-group-append">
                            <span class="input-group-text bg-white">
                                <i class="fa fa-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <small class="text-danger error-text add_start_date_error"></small>
                </div>
                <div class="col-12 col-md-6 mb-3"> 
                    <label>End Date <span class="text-danger font-weight-bold">*</span></label>
                    <div class="input-group">
                        <input type="text"
                            name="add_end_date"
                            id="add_end_date"
                            class="form-control custom-input"
                            value="'.$end_date.'"
                            placeholder="Select End Date"
                            autocomplete="off">
                        <div class="input-group-append">
                            <span class="input-group-text bg-white">
                                <i class="fa fa-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <small class="text-danger error-text add_end_date_error"></small>
                </div>

                <div class="col-12 col-md-12 mb-3"> 
                    <label>About the role (optional)</label>
                    <textarea name="about_role" class="form-control" rows="5">'.$about_role.'</textarea>
                </div>
            </div>
        ';

        return response()->json([
            'status' => true,
            'data' => $html,
            'page_id' => $empId
        ]);
    }


    public function updateUserEducations(Request $request, $user_id)
    {
        // Authorization check
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        // Validation (FIXED)
        $request->validate([
            'education_id' => 'required|exists:user_educations,id',
            'highest_education_level' => 'required|string|max:255',
            'educational_specialization' => 'required|string|max:255',
            'institute_university' => 'required|string|max:255',
            'add_edu_start_date' => 'required|date',
            'add_edu_end_date' => 'required|date|after_or_equal:add_edu_start_date',
        ]);

        DB::beginTransaction();

        try {

            // Find the record (important for update)
            $education = UserEducation::where('id', $request->education_id)
                ->where('user_id', $user_id)
                ->first();

            if (!$education) {
                return response()->json([
                    'status' => false,
                    'message' => 'Education record not found.'
                ], 404);
            }

            // Update
            $education->update([
                'highest_education_level' => $request->highest_education_level,
                'educational_specialization' => $request->educational_specialization,
                'institute_university' => $request->institute_university,
                'start_date' => $request->add_edu_start_date,
                'end_date' => $request->add_edu_end_date,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'User Education updated successfully!',
                'data' => $education
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function fetchUserEducations($user_id)
    {
        // Security check
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $educations = userEducation::with(['user'])
                ->where('user_id', $user_id)
                ->get();                

        return response()->json([
            'status' => true,
            'data' => $educations
        ]);
    }

    public function detailsUserEducations(Request $request,$user_id)
    {
        // Security check
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $educations = userEducation::with([
                    'user'
                ])
                ->where('user_id', $user_id)
                ->where('id', $request->emp_id)
                ->latest()
                ->first();                

        return response()->json([
            'status' => true,
            'data' => $educations
        ]);
    }

    public function addUserEducation(Request $request)
    {
        $user_id = $request->user_id;
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'.$user_id.' - '.Auth::id()
            ], 403);
        }

        $request->validate([
            'highest_education_level' => 'required|string|max:255',
            'educational_specialization' => 'required|string|max:255',
            'institute_university' => 'required|string|max:255',
            'add_edu_start_date' => 'required|date',
            'add_edu_end_date' =>'required|date|after_or_equal:add_start_date',
        ]);

        DB::beginTransaction();

        try {

            $education = userEducation::create([
                'user_id'           => $user_id,
				'highest_education_level' => $request->highest_education_level ?? null,
				'educational_specialization'   => $request->educational_specialization ?? null,
				'institute_university' => $request->institute_university ?? null,
				'start_date' => $request->add_edu_start_date ?? null,
				'end_date' => $request->add_edu_end_date ?? null,
            ]);
			
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Past Employment details added successfully!',
                'data' => $education
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUserEducation(Request $request, $user_id)
    {
        if (auth()->id() != $user_id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $request->validate([
            'highest_education_level' => 'required|string|max:255',
            'educational_specialization' => 'required|string|max:255',
            'institute_university' => 'required|string|max:255',
            'add_edu_start_date' => 'required|date',
            'add_edu_end_date' => 'required|date|after_or_equal:add_edu_start_date',
        ]);

        DB::beginTransaction();

        try {

            $education = userEducation::where('id', $request->emp_id)
                            ->where('user_id', $user_id)
                            ->first();

            if (!$education) {
                return response()->json([
                    'status' => false,
                    'message' => 'Education record is not found.'
                ], 404);
            }

            $education->update([
				'highest_education_level' => $request->highest_education_level ?? null,
				'educational_specialization'   => $request->educational_specialization ?? null,
				'institute_university' => $request->institute_university ?? null,
				'start_date' => $request->add_edu_start_date ?? null,
				'end_date' => $request->add_edu_end_date ?? null,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Education details updated successfully!',
                'data' => $education
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteUserEducation(Request $request,$user_id){
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access '
            ], 403);
        }

        $emp_id = $request->emp_id;

            $education = userEducation::where('id', $emp_id)
                            ->where('user_id', $user_id)
                            ->first();

            if (!$education) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized access or record not found.'
                ], 403);
            }

            $education->delete();

        return response()->json([
            'status' => true,
            'message' => 'Education record is deleted successfully!',
            'data' => $education
        ]);

    }

    public function checkUserEducations(Request $request, $user_id)
    {
        if ($user_id != Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access '
            ], 403);
        }

        // $empId = $request->empId ?? '';
        $empId = $request->input('empId', '');
        $employment = null;

        if (!empty($empId)) {
            $employment = userEducation::where('id', $empId)
                            ->where('user_id', $user_id)
                            ->first();
        }

        $highest_education_level = $employment->highest_education_level ?? '';
        $educational_specialization = $employment->educational_specialization ?? '';
        $institute_university = $employment->institute_university ?? '';
        $start_date   = $employment->start_date ?? '';
        $end_date     = $employment->end_date ?? '';

        $html = '
				<div class="row">
					<div class="form-group col-12 col-md-6">
						<label>Highest Education Level <span class="text-danger font-weight-bold">*</span></label>
						<input type="text" placeholder="Highest Education Level" value="'.$highest_education_level.'" name="highest_education_level" class="form-control custom-input">
						<small class="text-danger error-text highest_education_level_error"></small>
					</div>
					<div class="form-group col-12 col-md-6">
						<label>Educational Specialization <span class="text-danger font-weight-bold">*</span></label>
						<input type="text" placeholder="Educational Specialization" value="'.$educational_specialization.'" name="educational_specialization" class="form-control custom-input">
						<small class="text-danger error-text educational_specialization_error"></small>
					</div>
					<div class="form-group col-12 col-md-6">
						<label>Institute / University <span class="text-danger font-weight-bold">*</span></label>
						<input type="text" placeholder="Institute / University" value="'.$institute_university.'" name="institute_university" class="form-control custom-input">
						<small class="text-danger error-text institute_university_error"></small>
					</div> 
                    <div class="form-group col-12 col-md-6"></div>   
                    <div class="col-12 col-md-6 mb-3"> 
                        <label>Start Date <span class="text-danger font-weight-bold">*</span></label>
                        <div class="input-group">
                            <input type="text"
                                name="add_edu_start_date"
                                id="add_edu_start_date"
                                class="form-control custom-input"
                                value="'.$start_date.'"
                                placeholder="Select Start Date"
                                autocomplete="off">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <small class="text-danger error-text add_edu_start_date_error"></small>
                    </div>
                    <div class="col-12 col-md-6 mb-3"> 
                        <label>End Date <span class="text-danger font-weight-bold">*</span></label>
                        <div class="input-group">
                            <input type="text"
                                name="add_edu_end_date"
                                id="add_edu_end_date"
                                class="form-control custom-input"
                                value="'.$end_date.'"
                                placeholder="Select End Date"
                                autocomplete="off">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <small class="text-danger error-text add_edu_end_date_error"></small>
                    </div>
				</div>
		';

        return response()->json([
            'status' => true,
            'data' => $html,
            'page_id' => $empId
        ]);
    }
    

    

}
